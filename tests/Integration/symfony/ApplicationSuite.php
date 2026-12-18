<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Integration\SymfonyApplication;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\ReasonCode;
use Stdnum\Localization\BundledLocales;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Symfony\CnpConstraint;
use Stdnum\RO\Cnp\Symfony\CnpConstraintValidator;
use Stdnum\Symfony\Validator\Identifier;
use Stdnum\Symfony\Validator\IdentifierValidator;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Process\Process;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Validator\Validation;

final class ApplicationSuite extends TestCase
{
    public function testPersonalRequirementsWithBundleValidation(): void
    {
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $policy = new \Stdnum\Semantic\PersonalRequirements(new \DateTimeImmutable('2023-02-28'), minAge: 23);
            $constraint = new Identifier('pl.pesel', requirements: $policy);
            self::assertCount(0, $validator->validate('55030148659', $constraint));
            $violation = $validator->validate('00222901536', $constraint)[0];
            self::assertSame('requirement_mismatch', $violation->getCode());
            self::assertNull($violation->getInvalidValue());
            $optional = new Identifier('fi.hetu', ['allowArtificial' => true], requirements: $policy);
            self::assertSame('requirement_unavailable', $validator->validate('131052-900W', $optional)[0]->getCode());
        } finally {
            $kernel->shutdown();
        }
    }

    #[DataProvider('constraintMappingFormats')]
    public function testNativeFileMappingLoadsBothIdentifierConstraints(string $format): void
    {
        require_once __DIR__.'/mapping/MappedSubmission.php';
        $builder = Validation::createValidatorBuilder();
        $path = __DIR__.'/mapping/identifiers.'.$format;
        if ($format === 'yaml') {
            $builder->addYamlMapping($path);
        } else {
            $builder->addXmlMapping($path);
        }
        $metadata = $builder->getValidator()->getMetadataFor(MappedSubmission::class);
        $vat = $metadata->getPropertyMetadata('vat')[0]->getConstraints()[0];
        $cnp = $metadata->getPropertyMetadata('cnp')[0]->getConstraints()[0];
        self::assertInstanceOf(Identifier::class, $vat);
        self::assertSame('ro.vat', $vat->type);
        self::assertInstanceOf(CnpConstraint::class, $cnp);
        self::assertSame(18, $cnp->minAge);
    }

    public static function constraintMappingFormats(): array
    {
        return [['yaml'], ['xml']];
    }

    public function testEoriConstraintKeepsCustomsAndVatSelectionsSeparate(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'eu.eori');
            foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
                self::assertCount(0, $validator->validate(" \t".$raw."\r\n", $constraint));
            }
            $violations = $validator->validate(\Stdnum\EU\Vat::parse('DE135792460'), $constraint);
            self::assertCount(1, $violations);
            self::assertSame('wrong_identifier_type', $violations[0]->getCode());
            self::assertNull($violations[0]->getInvalidValue());
            $violations = $validator->validate('ZZ123456789000', $constraint);
            self::assertCount(1, $violations);
            self::assertStringNotContainsString('123456789000', (string) $violations[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGlnAndSsccConstraintsKeepBareKeysAndSafeFailures(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            foreach ([
                ['global.gln', '0000000000000', '(414)0000000000000', \Stdnum\Global\Gtin13::class, '0000000000000'],
                ['global.sscc', '000000000000000000', '(00)000000000000000000', \Stdnum\Global\Gln::class, '0000000000000'],
            ] as [$id, $raw, $wrapped, $other, $otherRaw]) {
                $constraint = new Identifier(type: $id);
                foreach ([$raw, " \t".$raw."\r\n"] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                $violations = $validator->validate($other::parse($otherRaw), $constraint);
                self::assertCount(1, $violations);
                self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                self::assertNull($violations[0]->getInvalidValue());
                foreach ([substr($raw, 0, -1).'1' => 'invalid_checksum', $wrapped => 'invalid_format'] as $input => $reason) {
                    $violations = $validator->validate((string) $input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    self::assertStringNotContainsString((string) $input, (string) $violations[0]->getMessage());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testDoiConstraintKeepsUnicodeStructureAndSafeFailures(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.doi');
            foreach (['10.1000/182', 'https://doi.org/10.1000/182', "10.1000/\u{00C4}/0000"] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            $wrong = $validator->validate(\Stdnum\Global\Orcid::parse('000000000000001X'), $constraint);
            self::assertCount(1, $wrong);
            self::assertSame('wrong_identifier_type', $wrong[0]->getCode());
            self::assertNull($wrong[0]->getInvalidValue());
            $invalid = $validator->validate('10.1000/', $constraint);
            self::assertCount(1, $invalid);
            self::assertStringNotContainsString('10.1000/', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsanConstraintsKeepWorkAndVersionSelectionsAndSafeChecksumFailures(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            foreach ([
                ['global.isan', '000000003A8D0000Z', 'ISAN 0000-0000-3A8D-0000-Z', '000000003A8D00000', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006'],
                ['global.visan', '000000003A8D0000Z000000006', 'ISAN 0000-0000-3A8D-0000-Z-0000-0000-6', '000000003A8D0000Z000000000', \Stdnum\Global\Isan::class, '000000003A8D0000Z'],
            ] as [$id, $raw, $printed, $invalid, $other, $otherRaw]) {
                $constraint = new Identifier(type: $id);
                foreach ([$raw, $printed, strtolower($printed)] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                $violations = $validator->validate($other::parse($otherRaw), $constraint);
                self::assertCount(1, $violations);
                self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                self::assertNull($violations[0]->getInvalidValue());
                $violations = $validator->validate($invalid, $constraint);
                self::assertCount(1, $violations);
                self::assertSame('invalid_checksum', $violations[0]->getCode());
                self::assertStringNotContainsString($invalid, (string) $violations[0]->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testOrcidConstraintKeepsPublicIdentityStructureAndRefusesIsniObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.orcid');
            foreach (['000000000000001X', '0000-0000-0000-001x', 'https://orcid.org/0000-0000-0000-001X', '0000000000000001'] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            $violations = $validator->validate(\Stdnum\Global\Isni::parse('000000000000001X'), $constraint);
            self::assertCount(1, $violations);
            self::assertSame('wrong_identifier_type', $violations[0]->getCode());
            self::assertNull($violations[0]->getInvalidValue());
            $invalid = $validator->validate('0000000000000010', $constraint);
            self::assertCount(1, $invalid);
            self::assertSame('invalid_checksum', $invalid[0]->getCode());
            self::assertStringNotContainsString('0000000000000010', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsniConstraintKeepsPublicIdentityStructureAndRefusesRecordingObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.isni');
            foreach (['1422458635730476', 'ISNI 0000 0000 0000 001x', '0000000000000001'] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            $violations = $validator->validate(\Stdnum\Global\Isrc::parse('USX0A0000000'), $constraint);
            self::assertCount(1, $violations);
            self::assertSame('wrong_identifier_type', $violations[0]->getCode());
            self::assertNull($violations[0]->getInvalidValue());
            $invalid = $validator->validate('0000000000000010', $constraint);
            self::assertCount(1, $invalid);
            self::assertSame('invalid_checksum', $invalid[0]->getCode());
            self::assertStringNotContainsString('0000000000000010', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIswcConstraintKeepsMusicalWorkStructureAndRefusesRecordingObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.iswc');
            foreach (['T0345246801', 'ISWC T-034.524.680-1', 't0000000010'] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            $violations = $validator->validate(\Stdnum\Global\Isrc::parse('USX0A0000000'), $constraint);
            self::assertCount(1, $violations);
            self::assertSame('wrong_identifier_type', $violations[0]->getCode());
            self::assertNull($violations[0]->getInvalidValue());
            $invalid = $validator->validate('T0345246802', $constraint);
            self::assertCount(1, $invalid);
            self::assertSame('invalid_checksum', $invalid[0]->getCode());
            self::assertStringNotContainsString('T0345246802', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsrcConstraintKeepsRecordingStructureAndRefusesSelectedIsinObjects(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.isrc');
            foreach (['USX0A0000000', 'ISRC US-X0A-00-00000', 'usx0a9999999'] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            $violations = $validator->validate(\Stdnum\Global\Isin::parse('DE0001234565'), $constraint);
            self::assertCount(1, $violations);
            self::assertSame('wrong_identifier_type', $violations[0]->getCode());
            self::assertNull($violations[0]->getInvalidValue());
            $invalid = $validator->validate('USX0A000000A', $constraint);
            self::assertCount(1, $invalid);
            self::assertSame('invalid_format', $invalid[0]->getCode());
            self::assertStringNotContainsString('USX0A000000A', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsmnConstraintAcceptsLegacyAndModernFormsWithoutGtinCoercion(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $constraint = new Identifier(type: 'global.ismn');
            foreach (['9790000000001', 'M000000001'] as $input) {
                self::assertCount(0, $validator->validate($input, $constraint));
            }
            foreach ([\Stdnum\Global\Gtin13::parse('9790000000001'), \Stdnum\Global\Isbn13::parse('9780000000002')] as $wrong) {
                $violations = $validator->validate($wrong, $constraint);
                self::assertCount(1, $violations);
                self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                self::assertNull($violations[0]->getInvalidValue());
            }
            $invalid = $validator->validate('9790000000002', $constraint);
            self::assertCount(1, $invalid);
            self::assertSame('invalid_checksum', $invalid[0]->getCode());
            self::assertStringNotContainsString('9790000000002', (string) $invalid[0]->getMessage());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGstHstLocalizedReasonsAndSelectedBnRefusal(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'ca.gst_hst');
                foreach ([['123456789RP0001', 'invalid_format'], ['123456789RTABCD', 'invalid_format'], ['123456789', 'invalid_format'], ['123456789RT000', 'invalid_length'], ['12345678RT0001', 'invalid_length']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.']
                        : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.'];
                    self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                    self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                }
                foreach (['123456789RT0001', '123456789RT9999', '012345678RT0001', '000000000RT0000', " \t012345678 rt 0001\r\n", null, ''] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                $account = \Stdnum\CA\GstHst::parse('012345678RT0001');
                self::assertCount(0, $validator->validate($account, $constraint));
                foreach ([[\Stdnum\CA\BusinessNumber::parse('012345678'), $constraint], [$account, new Identifier(type: 'ca.business_number')]] as [$wrong, $selected]) {
                    $violations = $validator->validate($wrong, $selected);
                    self::assertCount(1, $violations);
                    self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                }
                self::assertTrue($account instanceof \Stdnum\Contract\Fakeable);
                self::assertFalse(method_exists($account, 'isRegistered'));
                self::assertSame([], $account->corroboration());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testBusinessNumberFormatOnlyLocalizedReasonsAndSelection(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'ca.business_number');
                foreach ([['123-456-789', 'invalid_format'], ['123456789RT0001', 'invalid_format'], ['12345678', 'invalid_length'], ['1234567890', 'invalid_length']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.']
                        : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.'];
                    self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                    self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                }
                foreach (['123456789', '012345678', '000000000', '999999999', " \t012345678\r\n", '123456780', null, ''] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                $bn = \Stdnum\CA\BusinessNumber::parse('000000018');
                foreach ([$bn] as $object) {
                    self::assertCount(0, $validator->validate($object, $constraint));
                }
                foreach ([[\Stdnum\CA\Sin::parse('000000018'), $constraint], [$bn, new Identifier(type: 'ca.sin')]] as [$wrong, $selected]) {
                    $violations = $validator->validate($wrong, $selected);
                    self::assertCount(1, $violations);
                    self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                }
                self::assertTrue($bn instanceof \Stdnum\Contract\Fakeable);
                self::assertTrue(method_exists($bn, 'fake'));
                self::assertSame([], $bn->corroboration());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testCanadianFormatOnlyTaxNumbersHaveLocalizedReasonsAndExactObjectSelection(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                foreach ([['ca.itn', \Stdnum\CA\Itn::class, '080000000', 'ca.ttn', '010000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, '010000000', 'ca.itn', '080000000']] as [$id, $class, $valid, $otherId, $otherRaw]) {
                    $constraint = new Identifier(type: $id);
                    foreach ([['08 0000000', 'invalid_format'], ['08000000', 'invalid_length'], ['020000000', 'invalid_component']] as [$input, $reason]) {
                        $violations = $validator->validate($input, $constraint);
                        self::assertCount(1, $violations);
                        self::assertSame($reason, $violations[0]->getCode());
                        $messages = $locale === 'en'
                            ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.', 'invalid_component' => 'The identifier has an invalid component.']
                            : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.', 'invalid_component' => 'Identificatorul conține o componentă incorectă.'];
                        self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                        self::assertNull($violations[0]->getInvalidValue());
                        self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                    }
                    foreach ([$valid, " \t".$valid."\r\n", substr($valid, 0, 8).'1', null, ''] as $input) {
                        self::assertCount(0, $validator->validate($input, $constraint));
                    }
                    $object = $class::parse($valid);
                    self::assertCount(0, $validator->validate($object, $constraint));
                    foreach ([(new IdentifierCodec($otherId))->parse($otherRaw), \Stdnum\CA\Sin::parse('000000018')] as $wrong) {
                        $violations = $validator->validate($wrong, $constraint);
                        self::assertCount(1, $violations);
                        self::assertSame('wrong_identifier_type', $violations[0]->getCode());
                    }
                    self::assertCount(1, $validator->validate($object, new Identifier(type: 'ca.sin')));
                    self::assertTrue($object instanceof \Stdnum\Contract\Fakeable);
                    self::assertTrue(method_exists($object, 'fake'));
                    self::assertSame([], $object->corroboration());
                }
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testTfnStructuralReasonsAreLocalizedWithoutIdentityOrRegisterCoercion(): void
    {
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'au.tfn');
                foreach ([['123-456-782', 'invalid_format'], ['1234567', 'invalid_length'], ['000000000', 'invalid_component'], ['123456783', 'invalid_checksum']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.', 'invalid_component' => 'The identifier has an invalid component.', 'invalid_checksum' => 'The identifier has an invalid checksum.']
                        : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.', 'invalid_component' => 'Identificatorul conține o componentă incorectă.', 'invalid_checksum' => 'Suma de control a identificatorului este incorectă.'];
                    self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                    self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                }
                foreach (['000 000 019', '000 000 13', '12345679', '123456782', null, ''] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                foreach ([\Stdnum\US\Ein::parse('123456782'), \Stdnum\US\Ssn::parse('123456782')] as $wrong) {
                    self::assertCount(1, $validator->validate($wrong, $constraint));
                }
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testSinStructuralReasonsAreLocalizedWithoutIdentityOrRegisterCoercion(): void
    {
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'ca.sin');
                foreach ([['123-456 782', 'invalid_format'], ['12345678', 'invalid_length'], ['000000000', 'invalid_component'], ['123456783', 'invalid_checksum']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.', 'invalid_component' => 'The identifier has an invalid component.', 'invalid_checksum' => 'The identifier has an invalid checksum.']
                        : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.', 'invalid_component' => 'Identificatorul conține o componentă incorectă.', 'invalid_checksum' => 'Suma de control a identificatorului este incorectă.'];
                    self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                    self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                }
                foreach (['000-000-018', '800000002', '900000001', null, ''] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                foreach ([\Stdnum\US\Ein::parse('123456782'), \Stdnum\US\Ssn::parse('123456782')] as $wrong) {
                    self::assertCount(1, $validator->validate($wrong, $constraint));
                }
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testNorwegianPersonPoliciesHaveSafeLocalizedErrorsAndNoSiblingCoercion(): void
    {
        $cases = [
            ['no.fodselsnummer', \Stdnum\NO\Fodselsnummer::class, '01010000110', '01010000111', '30108299939', '41010000023'],
            ['no.d_nummer', \Stdnum\NO\DNummer::class, '41010000023', '41010000024', '41010000031', '01010000110'],
        ];
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                foreach ($cases as [$id, $class, $valid, $invalid, $expanded, $sibling]) {
                    $constraint = new Identifier(type: $id);
                    foreach ([['A'.$valid, 'invalid_format'], ['0', 'invalid_length'], [$sibling, 'invalid_component'], [$invalid, 'invalid_checksum']] as [$input, $reason]) {
                        $violations = $validator->validate($input, $constraint);
                        self::assertCount(1, $violations);
                        self::assertSame($reason, $violations[0]->getCode());
                        $messages = $locale === 'en'
                            ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.', 'invalid_component' => 'The identifier has an invalid component.', 'invalid_checksum' => 'The identifier has an invalid checksum.']
                            : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.', 'invalid_component' => 'Identificatorul conține o componentă incorectă.', 'invalid_checksum' => 'Suma de control a identificatorului este incorectă.'];
                        self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                        self::assertNull($violations[0]->getInvalidValue());
                        self::assertStringNotContainsString($input, (string) $violations[0]->getMessage());
                    }
                    foreach ([$valid, $expanded, null, ''] as $input) {
                        self::assertCount(0, $validator->validate($input, $constraint));
                    }
                    $other = (new IdentifierCodec($id === 'no.fodselsnummer' ? 'no.d_nummer' : 'no.fodselsnummer'))->parse($sibling);
                    self::assertCount(1, $validator->validate($other, $constraint));
                    self::assertCount(1, $validator->validate($class::parse($expanded), new Identifier(type: $id, options: ['checksumPolicy' => \Stdnum\NO\PersonalChecksumPolicy::Legacy])));
                }
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testNorwegianVatContextHasLocalizedReasonsAndNoOrganisationCoercion(): void
    {
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'no.vat');
                foreach ([['123456785', 'invalid_format'], ['MVA', 'invalid_length'], ['123456784MVA', 'invalid_checksum']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The identifier has an invalid format.', 'invalid_length' => 'The identifier has an invalid length.', 'invalid_checksum' => 'The identifier has an invalid checksum.']
                        : ['invalid_format' => 'Identificatorul are un format incorect.', 'invalid_length' => 'Identificatorul are o lungime incorectă.', 'invalid_checksum' => 'Suma de control a identificatorului este incorectă.'];
                    self::assertSame($messages[$reason], (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                }
                foreach (['NO 000 000 019 MVA (VAT)', '100000040MVA', '123 456 785 MVA'] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
                self::assertCount(1, $validator->validate(\Stdnum\NO\Organisasjonsnummer::parse('123456785'), $constraint));
                self::assertCount(1, $validator->validate(\Stdnum\NO\Vat::parse('123456785MVA'), new Identifier(type: 'no.organisasjonsnummer')));
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testTrustFormatCodesAndLocaleDoNotImplyIssuedAccounts(): void
    {
        foreach (class_exists(Translator::class) ? ['en', 'ro'] : ['en'] as $locale) {
            $kernel = new Kernel(translation: class_exists(Translator::class), locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new Identifier(type: 'ca.trust_account_number');
                foreach ([['X12345678', 'invalid_format'], ['T', 'invalid_length']] as [$input, $reason]) {
                    $violations = $validator->validate($input, $constraint);
                    self::assertCount(1, $violations);
                    self::assertSame($reason, $violations[0]->getCode());
                    $expected = $locale === 'en'
                        ? ($reason === 'invalid_format' ? 'The identifier has an invalid format.' : 'The identifier has an invalid length.')
                        : ($reason === 'invalid_format' ? 'Identificatorul are un format incorect.' : 'Identificatorul are o lungime incorectă.');
                    self::assertSame($expected, (string) $violations[0]->getMessage());
                    self::assertNull($violations[0]->getInvalidValue());
                }
                foreach (['T00000000', 't01-2345-67', 'T12345679'] as $input) {
                    self::assertCount(0, $validator->validate($input, $constraint));
                }
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testMatchingAsicDigitsKeepTheirExactRegisteredObjectType(): void
    {
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            foreach ([[\Stdnum\AU\Acn::class, \Stdnum\AU\Arbn::class], [\Stdnum\AU\Arbn::class, \Stdnum\AU\Acn::class]] as [$selected, $other]) {
                $constraint = new Identifier(type: $selected);
                self::assertCount(0, $validator->validate($selected::parse('010000003'), $constraint));
                self::assertCount(1, $validator->validate($other::parse('010000003'), $constraint));
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testCommittedAttributePopulationMatchesRegistryAndGenerator(): void
    {
        self::assertSame(AttributeFixtureGenerator::generate(), file_get_contents(__DIR__.'/RegisteredSubmission.generated.php'));
        $ids = [];
        foreach ((new ReflectionClass(RegisteredSubmission::class))->getProperties() as $property) {
            $attributes = $property->getAttributes(Identifier::class);
            self::assertCount(1, $attributes);
            $ids[] = $attributes[0]->newInstance()->type;
        }
        self::assertSame(array_column(Registry::all(), 'id'), $ids);
    }

    public function testAllRegisteredTypesUseCompiledKernelAttributeMetadataAndExactFailureCodes(): void
    {
        $kernel = new Kernel();
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $dto = new RegisteredSubmission();
            self::assertCount(0, $validator->validate($dto));
            foreach (IdentifierSamples::all() as $class => $sample) {
                $property = str_replace('.', '_', Registry::idFor($class));
                $dto->$property = $sample['normalized'];
            }
            self::assertCount(count(IdentifierSamples::all()), get_object_vars($dto));
            self::assertCount(0, $validator->validate($dto));
            foreach (IdentifierSamples::all() as $class => $sample) {
                $property = str_replace('.', '_', Registry::idFor($class));
                $dto->$property = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['valid']);
            }
            self::assertCount(0, $validator->validate($dto));
            $expected = [];
            foreach (IdentifierSamples::all() as $class => $sample) {
                $property = str_replace('.', '_', Registry::idFor($class));
                $dto->$property = $sample['invalid'];
                $expected[$property] = ReasonCode::for((new IdentifierCodec($class, now: IdentifierSamples::now()))->check($sample['invalid']));
            }
            $violations = $validator->validate($dto);
            self::assertCount(count($expected), $violations);
            foreach ($violations as $violation) {
                self::assertSame($expected[$violation->getPropertyPath()], $violation->getCode());
                self::assertNull($violation->getInvalidValue());
                self::assertNull($violation->getCause());
                self::assertSame([], $violation->getParameters());
            }
            foreach (get_object_vars($dto) as $property => $value) {
                $dto->$property = ['private-input' => $value];
            }
            $violations = $validator->validate($dto);
            self::assertCount(count($expected), $violations);
            foreach ($violations as $violation) {
                self::assertSame('invalid_type', $violation->getCode());
                self::assertNull($violation->getInvalidValue());
            }
            $cnp = (new IdentifierCodec('ro.cnp', now: IdentifierSamples::now()))->parse(IdentifierSamples::all()[Cnp::class]['valid']);
            $pesel = (new IdentifierCodec('pl.pesel', now: IdentifierSamples::now()))->parse(IdentifierSamples::all()[\Stdnum\PL\Pesel\Pesel::class]['valid']);
            foreach (get_object_vars($dto) as $property => $value) {
                $dto->$property = $property === 'ro_cnp' ? $pesel : $cnp;
            }
            $violations = $validator->validate($dto);
            self::assertCount(count($expected), $violations);
            foreach ($violations as $violation) {
                self::assertSame('wrong_identifier_type', $violation->getCode());
                self::assertNull($violation->getInvalidValue());
            }
            self::assertDirectoryExists($kernel->getCacheDir());
        } finally {
            $kernel->shutdown();
        }
    }

    public static function bundleModes(): iterable
    {
        foreach (['old', 'new', 'both', 'both-new-first'] as $mode) {
            yield $mode => [$mode];
        }
    }

    #[DataProvider('bundleModes')]
    public function testBundleCoexistenceContainerCompilationAndActualCacheWarmup(string $mode): void
    {
        $kernel = new Kernel($mode);
        try {
            $kernel->boot();
            $expectedTags = [CnpConstraintValidator::class => 1];
            if ($mode !== 'old') {
                $expectedTags[IdentifierValidator::class] = 1;
            }
            ksort($expectedTags);
            self::assertSame($expectedTags, $kernel->getContainer()->getParameter('stdnum_test.validator_tags'));
            $application = new Application($kernel);
            $application->setAutoExit(false);
            $output = new BufferedOutput();
            self::assertSame(0, $application->run(new ArrayInput(['command' => 'cache:warmup', '--no-optional-warmers' => true]), $output), $output->fetch());
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $sample = IdentifierSamples::all()[Cnp::class]['valid'];
            self::assertCount(0, $validator->validate($sample, new CnpConstraint(now: IdentifierSamples::now())));
            $violation = $validator->validate('1850314011233', new CnpConstraint())[0];
            self::assertSame('The value is not a valid CNP: invalid_checksum.', (string) $violation->getMessage());
            if ($mode !== 'old') {
                self::assertCount(0, $validator->validate($sample, new Identifier(type: 'ro.cnp', now: IdentifierSamples::now())));
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testWritableApplicationProjectIsSeparateFromPackageAndCache(): void
    {
        $kernel = new Kernel();
        $project = $kernel->getProjectDir().'/';
        $cache = $kernel->getCacheDir().'/';
        $package = dirname(__DIR__, 3).'/';
        self::assertDirectoryIsWritable($project.'config');
        self::assertStringStartsWith((getenv('STDNUM_SYMFONY_ENV') ?: sys_get_temp_dir()).'/', $project);
        self::assertStringStartsNotWith($package, $project);
        self::assertStringStartsNotWith($cache, $project);
        self::assertStringStartsNotWith($project, $cache);
    }

    #[DataProvider('bundleModes')]
    public function testNativeTranslationResourceOrder(string $mode): void
    {
        $translated = class_exists(Translator::class);
        $sample = IdentifierSamples::all()[Cnp::class];
        foreach ([false, true] as $appFirst) {
            $kernel = new Kernel($mode, translation: $translated, locale: 'ro', overrides: $translated, overrideBundleFirst: $appFirst);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $constraint = new CnpConstraint(maxAge: 1, now: IdentifierSamples::now());
                $age = $validator->validate($sample['valid'], $constraint)[0];
                if (! $translated) {
                    self::assertSame('The CNP must encode an age of at most 1.', (string) $age->getMessage());

                    continue;
                }
                self::assertSame($appFirst ? 'Vârsta maximă admisă (în ani) este 1.' : 'Bundle age 1.', (string) $age->getMessage());
                // Configured paths outrank both bundles, regardless of registration order.
                $invalid = $validator->validate($sample['invalid'], $constraint)[0];
                self::assertSame('Configured path invalid_checksum.', (string) $invalid->getMessage());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    #[DataProvider('bundleModes')]
    public function testFrameworkOwnsDefaultAndDisabledTranslation(string $mode): void
    {
        foreach ([null, false] as $section) {
            $kernel = new Kernel($mode, translation: $section, locale: 'ro');
            try {
                $kernel->boot();
                $container = $kernel->getContainer();
                $active = $section === null && class_exists(Translator::class);
                $files = $container->getParameter('stdnum_test.translation_files');
                $shared = dirname((new ReflectionClass(Identifier::class))->getFileName(), 2).'/translations/validators.ro.xlf';
                self::assertSame($active ? 1 : 0, count(array_keys($files['ro'] ?? [], $shared, true)));
                self::assertSame('ro', $container->getParameter('kernel.default_locale'));
                $validator = $container->get('stdnum_test.validator');
                $violation = $validator->validate('malformed', new CnpConstraint())[0];
                self::assertSame($active ? 'CNP-ul nu a putut fi validat.' : 'The value is not a valid CNP: invalid_format.', (string) $violation->getMessage());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public static function packageScenarios(): iterable
    {
        foreach (['translation-dev', 'both-dev', 'full-stack', 'symfony-root'] as $scenario) {
            yield $scenario => [$scenario];
        }
    }

    #[DataProvider('packageScenarios')]
    public function testTranslationAvailabilityFollowsTheInstalledFramework(string $scenario): void
    {
        $process = new Process([PHP_BINARY, __DIR__.'/translation-availability.php', $scenario]);
        $messages = json_decode($process->mustRun()->getOutput(), true, 512, JSON_THROW_ON_ERROR);
        // The generic bundle is the native reference, including on 8.2
        // where the component's TranslationBundle owns activation.
        self::assertContains($messages['new'], ['CNP-ul nu a putut fi validat.', 'The value is not a valid CNP: invalid_format.']);
        self::assertSame($messages['new'], $messages['old'], $scenario);
    }

    #[DataProvider('bundleModes')]
    public function testDedicatedTranslationsAndNativeApplicationPrecedence(string $mode): void
    {
        $translated = class_exists(Translator::class);
        $kernel = new Kernel($mode, translation: $translated, locale: 'ro_RO', overrides: $translated);
        $large = str_repeat('x', 129);
        $sample = IdentifierSamples::all()[Cnp::class];
        $constraint = new CnpConstraint(minAge: 42, now: IdentifierSamples::now());
        $app = [
            'ro' => "'The value is not a valid CNP: {{ reason }}.': 'Application {{ reason }}.'\n",
            'zz' => "'stdnum.invalid_checksum': 'Application checksum.'\n'The value is not a valid CNP: {{ reason }}.': 'Local CNP.'\n",
        ];
        $translations = $kernel->getProjectDir().'/translations';
        if ($translated) {
            (new \Symfony\Component\Filesystem\Filesystem())->mkdir($translations);
            foreach ($app as $locale => $contents) {
                file_put_contents($translations.'/validators.'.$locale.'.yaml', $contents);
            }
        }
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $refusal = $validator->validate($large, $constraint)[0];
            self::assertSame('input_too_large', $refusal->getCode());
            self::assertNull($refusal->getInvalidValue());
            if (! $translated) {
                self::assertSame('The value is not a valid CNP: input_too_large.', (string) $refusal->getMessage());

                return;
            }
            $translator = $kernel->getContainer()->get('stdnum_test.translator');
            self::assertSame('ro_RO', $translator->getLocale());
            self::assertSame('Application input_too_large.', (string) $refusal->getMessage());
            self::assertSame('Vârsta minimă admisă (în ani) este 42.', (string) $validator->validate($sample['valid'], $constraint)[0]->getMessage());
            $stock = $validator->validate(false, $constraint)[0];
            self::assertSame($translator->trans('This value should be of type {{ type }}.', ['{{ type }}' => 'string'], 'validators'), (string) $stock->getMessage());
            $translator->setLocale('zz');
            self::assertSame('Local CNP.', (string) $validator->validate($large, $constraint)[0]->getMessage());
            if ($mode !== 'old') {
                self::assertSame('Application checksum.', (string) $validator->validate($sample['invalid'], new Identifier(type: 'ro.cnp'))[0]->getMessage());
                // The English type override wins over the active locale's reason override.
                self::assertSame('Application override.', (string) $validator->validate('11111111', new Identifier(type: 'ro.vat'))[0]->getMessage());
            }
            $translator->setLocale('xx');
            self::assertSame('The CNP could not be validated.', (string) $validator->validate($large, $constraint)[0]->getMessage());
            $translator->setLocale('ro_RO');
            self::assertSame('Application invalid_checksum.', (string) $validator->validate($sample['invalid'], $constraint)[0]->getMessage());
            foreach ($app as $locale => $contents) {
                self::assertSame($contents, file_get_contents($translations.'/validators.'.$locale.'.yaml'));
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testTranslationsUseActualKernelLocaleAndPreserveMachineCode(): void
    {
        $installed = class_exists(Translator::class);
        if (! $installed) {
            self::assertFalse(class_exists(\Symfony\Component\Form\FormInterface::class));
            self::assertSame(getenv('STDNUM_SYMFONY_SERIALIZER') === '1', class_exists(\Symfony\Component\Serializer\Serializer::class));
            self::assertFalse(class_exists(\Doctrine\DBAL\Connection::class));
            $kernel = new Kernel();
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                self::assertSame('The identifier has an invalid checksum.', (string) $validator->validate('11111111', new Identifier(type: 'ro.vat'))[0]->getMessage());
            } finally {
                $kernel->shutdown();
            }

            return;
        }

        $kernel = new Kernel(translation: true);
        try {
            $kernel->boot();
            $validator = $kernel->getContainer()->get('stdnum_test.validator');
            $translator = $kernel->getContainer()->get('stdnum_test.translator');
            foreach (BundledLocales::FILES as $locale => $path) {
                $translator->setLocale($locale);
                $catalogue = require $path;
                $generic = $validator->validate('synthetic-canary', new Identifier(type: 'ro.cnp'))[0];
                $dedicated = $validator->validate('synthetic-canary', new CnpConstraint())[0];
                self::assertSame($catalogue['plain_invalid_format'], (string) $generic->getMessage(), $locale);
                self::assertSame($catalogue['plain_cnp_invalid'], (string) $dedicated->getMessage(), $locale);
            }
        } finally {
            $kernel->shutdown();
        }

        $messages = ['en' => 'The identifier has an invalid checksum.', 'ro' => 'Suma de control a identificatorului este incorectă.'];
        foreach ($messages as $locale => $message) {
            $kernel = new Kernel(translation: true, locale: $locale);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                $violations = $validator->validate('11111111', new Identifier(type: 'ro.vat'));
                self::assertSame($message, (string) $violations[0]->getMessage());
                self::assertSame('invalid_checksum', $violations[0]->getCode());
                self::assertNull($violations[0]->getInvalidValue());
                $translator = $kernel->getContainer()->get('stdnum_test.translator');
                $translator->setLocale($locale === 'en' ? 'ro' : 'en');
                $changed = $validator->validate('11111111', new Identifier(type: 'ro.vat'))[0];
                self::assertSame($messages[$locale === 'en' ? 'ro' : 'en'], (string) $changed->getMessage());
                self::assertSame('invalid_checksum', $changed->getCode());
                self::assertSame('Chosen message.', (string) $validator->validate('11111111', new Identifier(type: 'ro.vat', message: 'Chosen message.'))[0]->getMessage());
            } finally {
                $kernel->shutdown();
            }
            $kernel = new Kernel(translation: true, locale: $locale, overrides: true);
            try {
                $kernel->boot();
                $validator = $kernel->getContainer()->get('stdnum_test.validator');
                self::assertSame('Application override.', (string) $validator->validate('11111111', new Identifier(type: 'ro.vat'))[0]->getMessage());
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testStandaloneValidatorUsesRealAttributeMetadataAndOptionalTranslation(): void
    {
        $builder = Validation::createValidatorBuilder()->enableAttributeMapping();
        if (class_exists(Translator::class)) {
            $translator = new Translator('ro');
            $translator->addLoader('xlf', new \Symfony\Component\Translation\Loader\XliffFileLoader());
            $translator->addResource('xlf', dirname((new ReflectionClass(Identifier::class))->getFileName(), 2).'/translations/validators.ro.xlf', 'ro', 'validators');
            $builder->setTranslator($translator);
        }
        $validator = $builder->getValidator();
        $dto = new RegisteredSubmission();
        foreach (IdentifierSamples::all() as $class => $sample) {
            $property = str_replace('.', '_', Registry::idFor($class));
            $dto->$property = $sample['valid'];
        }
        self::assertCount(0, $validator->validate($dto));
        $dto->ro_vat = '11111111';
        $violations = $validator->validate($dto);
        self::assertCount(1, $violations);
        self::assertSame('invalid_checksum', $violations[0]->getCode());
        self::assertSame(class_exists(Translator::class) ? 'Suma de control a identificatorului este incorectă.' : 'The identifier has an invalid checksum.', (string) $violations[0]->getMessage());
    }

    public function testActualAutoloadUsesOnlyThePhysicallyInstalledPackageSources(): void
    {
        $environment = getenv('STDNUM_SYMFONY_ENV') ?: __DIR__;
        $source = realpath($environment.'/vendor/php-stdnum/php-stdnum/src');
        self::assertNotFalse($source);
        $count = 0;
        foreach (Registry::all() as $entry) {
            $file = realpath((new ReflectionClass($entry['class']))->getFileName());
            self::assertStringStartsWith($source.DIRECTORY_SEPARATOR, $file);
            $count++;
        }
        self::assertSame(count(IdentifierSamples::all()), $count);
        self::assertSame(getenv('STDNUM_SYMFONY_FORMS') === '1', interface_exists(\Symfony\Component\Form\FormInterface::class));
        self::assertSame(getenv('STDNUM_SYMFONY_SERIALIZER') === '1', class_exists(\Symfony\Component\Serializer\Serializer::class));
        self::assertFalse(class_exists(\Doctrine\DBAL\Connection::class));
    }

    public function testOptionalFormsAndDoctrineRemainInertAndMissingEnableIsActionable(): void
    {
        $container = new \Symfony\Component\DependencyInjection\ContainerBuilder();
        (new \Stdnum\Symfony\DependencyInjection\StdnumExtension())->load([['validation' => false, 'forms' => false]], $container);
        self::assertSame([], $container->findTaggedServiceIds('form.type'));
        self::assertFalse($container->hasExtension('doctrine'));
        if (! interface_exists(\Symfony\Component\Form\FormTypeInterface::class)) {
            try {
                (new \Stdnum\Symfony\DependencyInjection\StdnumExtension())->load([['validation' => false, 'forms' => true]], $container);
                self::fail('Enabling an absent Form component must fail.');
            } catch (\LogicException $exception) {
                self::assertSame('Install symfony/form before enabling stdnum.forms.', $exception->getMessage());
            }
            self::assertFalse(class_exists(\Stdnum\Symfony\Form\Type\IdentifierType::class, false));
        }
        try {
            (new \Stdnum\Symfony\DependencyInjection\StdnumExtension())->load([['validation' => false, 'doctrine' => ['enabled' => true]]], $container);
            self::fail('Enabling an absent DoctrineBundle must fail.');
        } catch (\LogicException $exception) {
            self::assertStringContainsString('DoctrineBundle', $exception->getMessage());
        }
    }

    public function testOptionalSerializerStaysDisabledAndMissingEnableIsActionable(): void
    {
        $container = new \Symfony\Component\DependencyInjection\ContainerBuilder();
        (new \Stdnum\Symfony\DependencyInjection\StdnumExtension())->load([['validation' => false, 'forms' => false]], $container);
        self::assertSame([], $container->findTaggedServiceIds('serializer.normalizer'));
        if (! interface_exists(\Symfony\Component\Serializer\Normalizer\NormalizerInterface::class)) {
            self::assertFalse(class_exists(\Stdnum\Symfony\Serializer\IdentifierNormalizer::class, false));
            try {
                (new \Stdnum\Symfony\DependencyInjection\StdnumExtension())->load([['validation' => false, 'forms' => false, 'serializer' => ['enabled' => true]]], $container);
                self::fail('Explicitly enabling an absent Serializer must fail.');
            } catch (\LogicException $exception) {
                self::assertSame('Install symfony/serializer before enabling stdnum.serializer.enabled.', $exception->getMessage());
                self::assertNull($exception->getPrevious());
            }
            self::assertFalse(class_exists(\Stdnum\Symfony\Serializer\IdentifierNormalizer::class, false));
        }
    }

}
