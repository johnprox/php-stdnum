<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Laravel\Resources\IdentifierResourceException;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\Laravel\StdnumServiceProvider;
use Stdnum\Localization\BundledLocales;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Laravel\CnpRule;
use Stdnum\RO\Cnp\Laravel\CnpServiceProvider;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

final class ApplicationSuite extends TestCase
{
    public function testPersonalRequirementsInApplicationValidation(): void
    {
        $app = identifierTestApp('pl.pesel');
        try {
            $validator = $app->make('validator');
            $policy = new \Stdnum\Semantic\PersonalRequirements(new DateTimeImmutable('2023-02-28'), minAge: 23);
            $rule = IdentifierRule::for('pl.pesel', requirements: $policy);
            self::assertTrue($validator->make(['id' => '55030148659'], ['id' => $rule])->passes());
            self::assertSame('id — The identifier does not meet the requirement.', $validator->make(['id' => '00222901536'], ['id' => $rule])->errors()->first('id'));
            $app->make('translator')->addLines(['validation.types.pl.pesel.requirement_mismatch' => 'Review :attribute.'], 'en', 'stdnum');
            self::assertSame('Review id.', $validator->make(['id' => '00222901536'], ['id' => $rule])->errors()->first('id'));
            $optional = IdentifierRule::for('fi.hetu', ['allowArtificial' => true], requirements: $policy);
            self::assertSame('requirement_unavailable', $optional->failureCode('131052-900W'));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testDeclarativeOutcomesGrowInPlaceAndFollowTheValidatorLifetime(): void
    {
        $app = identifierTestApp('ro.vat');
        try {
            $factory = $app->make('validator');
            $extension = (new ReflectionProperty($factory, 'extensions'))->getValue($factory)['stdnum'];
            $bridge = (new ReflectionFunction($extension))->getClosureThis();
            $outcomes = (new ReflectionProperty($bridge, 'outcomes'))->getValue($bridge);

            $validator = $factory->make(['items' => ['a' => '?']], ['items.*' => 'stdnum:ro.vat']);
            self::assertTrue($validator->fails());
            $fields = $outcomes[$validator];
            self::assertCount(1, $fields);

            $validator->setData(['items' => ['a' => '?', 'b' => false]]);
            self::assertTrue($validator->fails());
            // Holding this handle distinguishes in-place growth from copying the previous field table.
            self::assertCount(2, $fields);
            self::assertSame($fields, $outcomes[$validator]);

            $other = $factory->make(['items' => ['a' => false]], ['items.*' => 'stdnum:ro.vat']);
            self::assertTrue($other->fails());
            self::assertCount(1, $outcomes[$other]);
            self::assertNotSame($fields, $outcomes[$other]);

            $validator->setData(['items' => ['a' => '11111110', 'b' => '11111110']]);
            self::assertTrue($validator->passes());
            self::assertCount(0, $fields);
            self::assertCount(1, $outcomes[$other]);

            $weak = WeakReference::create($validator);
            unset($validator);
            gc_collect_cycles();
            self::assertNull($weak->get());
            self::assertCount(1, $outcomes);
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testNestedIdentifierMessagesUseTheHostsArrayPositions(): void
    {
        $app = identifierTestApp('ro.vat');
        try {
            $validator = $app->make('validator');
            $app->make('translator')->addLines(['validation.types.ro.vat.invalid_format' => ':Attribute :position (:index)'], 'en', 'stdnum');
            $data = ['rows' => [['vat' => '?'], ['vat' => '?']]];
            $attributes = ['rows.*.vat' => 'supplier :position'];
            $messages = $validator->make($data, ['rows.*.vat' => 'stdnum:ro.vat'], [], $attributes)->errors();
            self::assertSame('Supplier 2 2 (1)', $messages->first('rows.1.vat'));
            $custom = $validator->make($data, ['rows.*.vat' => 'stdnum:ro.vat'], ['rows.*.vat.stdnum' => 'Invalid row :position']);
            self::assertSame('Invalid row 2', $custom->errors()->first('rows.1.vat'));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testEoriUsesExplicitCustomsSelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        $app = identifierTestApp('eu.eori');
        try {
            $factory = $app->make('validator');
            foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
                self::assertTrue($factory->make(['id' => " \t".$raw."\r\n"], ['id' => ['stdnum:eu.eori']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $raw])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => 'ZZ123456789000'])->getStatusCode());
            $wrong = \Stdnum\EU\Vat::parse('DE135792460');
            $rule = IdentifierRule::for('eu.eori');
            self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testGlnAndSsccSelectionsKeepBareNumericKeysThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        // Synthetic zero bodies/control0; no GS1 licence or assignment claim.
        foreach ([
            ['global.gln', '0000000000000', '(414)0000000000000', \Stdnum\Global\Gtin13::class, '0000000000000'],
            ['global.sscc', '000000000000000000', '(00)000000000000000000', \Stdnum\Global\Gln::class, '0000000000000'],
        ] as [$id, $raw, $wrapped, $other, $otherRaw]) {
            $app = identifierTestApp($id);
            try {
                $factory = $app->make('validator');
                foreach ([$raw, " \t".$raw."\r\n"] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:'.$id]])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                self::assertSame(422, submitIdentifierRequest($app, ['identifier' => substr($raw, 0, -1).'1'])->getStatusCode());
                self::assertSame(422, submitIdentifierRequest($app, ['identifier' => $wrapped])->getStatusCode());
                $wrong = $other::parse($otherRaw);
                $rule = IdentifierRule::for($id);
                self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testDoiUriAndCanonicalFormsKeepExplicitSelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $app = identifierTestApp('global.doi');
        try {
            $factory = $app->make('validator');
            foreach (['10.1000/182', 'https://doi.org/10.1000/182', "10.1000/\u{00C4}/0000"] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.doi']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => '10.1000/'])->getStatusCode());
            $rule = IdentifierRule::for('global.doi');
            $other = \Stdnum\Global\Orcid::parse('000000000000001X');
            self::assertTrue($factory->make(['id' => $other], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($other));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testIsanWorkAndVersionSelectionsPreserveControlsThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        // ISAN User Guide v2.4 p9 illustrations; no assignment or work existence claim.
        foreach ([
            ['global.isan', '000000003A8D0000Z', 'ISAN 0000-0000-3A8D-0000-Z', '000000003A8D00000', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006'],
            ['global.visan', '000000003A8D0000Z000000006', 'ISAN 0000-0000-3A8D-0000-Z-0000-0000-6', '000000003A8D0000Z000000000', \Stdnum\Global\Isan::class, '000000003A8D0000Z'],
        ] as [$id, $raw, $printed, $invalid, $other, $otherRaw]) {
            $app = identifierTestApp($id);
            try {
                $factory = $app->make('validator');
                foreach ([$raw, $printed, strtolower($printed)] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:'.$id]])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                self::assertSame(422, submitIdentifierRequest($app, ['identifier' => $invalid])->getStatusCode());
                $wrong = $other::parse($otherRaw);
                $rule = IdentifierRule::for($id);
                self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testOrcidUriAndCompactFormsKeepPublicIdentitySelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $app = identifierTestApp('global.orcid');
        try {
            $factory = $app->make('validator');
            foreach (['000000000000001X', '0000-0000-0000-001x', 'https://orcid.org/0000-0000-0000-001X', '0000000000000001'] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.orcid']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => '0000000000000010'])->getStatusCode());
            $wrong = \Stdnum\Global\Isni::parse('000000000000001X');
            $rule = IdentifierRule::for('global.orcid');
            self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testIsniPrintedAndCompactFormsKeepPublicIdentitySelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $app = identifierTestApp('global.isni');
        try {
            $factory = $app->make('validator');
            foreach (['1422458635730476', 'ISNI 0000 0000 0000 001x', '0000000000000001'] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.isni']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => '0000000000000010'])->getStatusCode());
            $wrong = \Stdnum\Global\Isrc::parse('USX0A0000000');
            $rule = IdentifierRule::for('global.isni');
            self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testIswcPrintedAndCompactFormsKeepMusicalWorkSelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $app = identifierTestApp('global.iswc');
        try {
            $factory = $app->make('validator');
            foreach (['T0345246801', 'ISWC T-034.524.680-1', 't0000000010'] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.iswc']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => 'T0345246802'])->getStatusCode());
            $wrong = \Stdnum\Global\Isrc::parse('USX0A0000000');
            $rule = IdentifierRule::for('global.iswc');
            self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testIsrcPrintedAndCompactFormsKeepRecordingSelectionThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $app = identifierTestApp('global.isrc');
        try {
            $factory = $app->make('validator');
            foreach (['USX0A0000000', 'ISRC US-X0A-00-00000', 'usx0a9999999'] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.isrc']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => 'USX0A000000A'])->getStatusCode());
            $wrong = \Stdnum\Global\Isin::parse('DE0001234565');
            $rule = IdentifierRule::for('global.isrc');
            self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
            self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testIsmnModernAndLegacyFormsKeepSelectedIdentityThroughHttp(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $app = identifierTestApp('global.ismn');
        try {
            $factory = $app->make('validator');
            foreach (['9790000000001', 'M000000001'] as $input) {
                self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:global.ismn']])->passes());
                self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
            }
            self::assertSame(422, submitIdentifierRequest($app, ['identifier' => '9790000000002'])->getStatusCode());
            foreach ([\Stdnum\Global\Gtin13::parse('9790000000001'), \Stdnum\Global\Isbn13::parse('9780000000002')] as $wrong) {
                $rule = IdentifierRule::for('global.ismn');
                self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testGstHstFormatReasonsAndExactSelectedAccount(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        $app = identifierTestApp('ca.gst_hst');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['123456789RP0001', 'invalid_format'], ['123456789RTABCD', 'invalid_format'], ['123456789', 'invalid_format'], ['123456789RT000', 'invalid_length'], ['12345678RT0001', 'invalid_length']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('ca.gst_hst');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, $rule->failureCode($input));
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.']
                        : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.'];
                    self::assertSame($messages[$reason], $validation->errors()->first('id'));
                    self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                    self::assertSame(422, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                foreach (['123456789RT0001', '123456789RT9999', '012345678RT0001', '000000000RT0000', " \t012345678 rt 0001\r\n"] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:ca.gst_hst']])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                $account = \Stdnum\CA\GstHst::parse('012345678RT0001');
                $bn = \Stdnum\CA\BusinessNumber::parse('012345678');
                foreach ([['ca.gst_hst', $bn], ['ca.business_number', $account]] as [$id, $wrong]) {
                    $rule = IdentifierRule::for($id);
                    self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                    self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
                }
                self::assertTrue($account instanceof \Stdnum\Contract\Fakeable);
                self::assertTrue(method_exists($account, 'fake'));
                self::assertSame([], $account->corroboration());
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testBusinessNumberFormatOnlyReasonsAndHttpSelection(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        $app = identifierTestApp('ca.business_number');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['123-456-789', 'invalid_format'], ['123456789RT0001', 'invalid_format'], ['12345678', 'invalid_length'], ['1234567890', 'invalid_length']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('ca.business_number');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, $rule->failureCode($input));
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.']
                        : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.'];
                    self::assertSame($messages[$reason], $validation->errors()->first('id'));
                    self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                    self::assertSame(422, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                foreach (['123456789', '012345678', '000000000', '999999999', " \t012345678\r\n", '123456780'] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:ca.business_number']])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                $bn = \Stdnum\CA\BusinessNumber::parse('000000018');
                $sin = \Stdnum\CA\Sin::parse('000000018');
                foreach ([['ca.business_number', $sin], ['ca.sin', $bn]] as [$id, $wrong]) {
                    $rule = IdentifierRule::for($id);
                    self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                    self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
                }
                self::assertTrue($bn instanceof \Stdnum\Contract\Fakeable);
                self::assertTrue(method_exists($bn, 'fake'));
                self::assertSame([], $bn->corroboration());
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testCanadianFormatOnlyTaxNumbersHaveLocalizedReasonsAndExactObjectSelection(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        foreach ([['ca.itn', \Stdnum\CA\Itn::class, '080000000', '010000000'], ['ca.ttn', \Stdnum\CA\Ttn::class, '010000000', '080000000']] as [$id, $class, $valid, $sibling]) {
            $app = identifierTestApp($id);
            try {
                foreach (['en', 'ro'] as $locale) {
                    $app->setLocale($locale);
                    $factory = $app->make('validator');
                    foreach ([['08 0000000', 'invalid_format'], ['08000000', 'invalid_length'], ['020000000', 'invalid_component']] as [$input, $reason]) {
                        $rule = IdentifierRule::for($id);
                        $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                        self::assertTrue($validation->fails());
                        self::assertSame($reason, $rule->failureCode($input));
                        $messages = $locale === 'en'
                            ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.', 'invalid_component' => 'The id has an invalid component.']
                            : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.', 'invalid_component' => 'Câmpul id are o componentă incorectă.'];
                        self::assertSame($messages[$reason], $validation->errors()->first('id'));
                        self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                        self::assertSame(422, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                    }
                    foreach ([$valid, " \t".$valid."\r\n", substr($valid, 0, 8).'1'] as $input) {
                        self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:'.$id]])->passes());
                        self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                    }
                    $object = $class::parse($valid);
                    self::assertTrue($factory->make(['id' => $object], ['id' => [IdentifierRule::for($id)]])->passes());
                    $other = (new IdentifierCodec($id === 'ca.itn' ? 'ca.ttn' : 'ca.itn'))->parse($sibling);
                    foreach ([$other, \Stdnum\CA\Sin::parse('000000018')] as $wrong) {
                        $rule = IdentifierRule::for($id);
                        self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                        self::assertSame('wrong_identifier_type', $rule->failureCode($wrong));
                    }
                    self::assertTrue($factory->make(['id' => $object], ['id' => ['stdnum:ca.sin']])->fails());
                    self::assertTrue(is_a($class, \Stdnum\Contract\Fakeable::class, true));
                    self::assertTrue(method_exists($class, 'fake'));
                    self::assertSame([], $object->corroboration());
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testTfnStructuralReasonsAreLocalizedWithoutIdentityOrRegisterCoercion(): void
    {
        $app = identifierTestApp('au.tfn');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['123-456-782', 'invalid_format'], ['1234567', 'invalid_length'], ['000000000', 'invalid_component'], ['123456783', 'invalid_checksum']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('au.tfn');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, $rule->failureCode($input));
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.', 'invalid_component' => 'The id has an invalid component.', 'invalid_checksum' => 'The id has an invalid checksum.']
                        : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.', 'invalid_component' => 'Câmpul id are o componentă incorectă.', 'invalid_checksum' => 'Suma de control pentru câmpul id este incorectă.'];
                    self::assertSame($messages[$reason], $validation->errors()->first('id'));
                    self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                }
                foreach (['000 000 019', '000 000 13', '12345679', '123456782'] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:au.tfn']])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                foreach ([\Stdnum\US\Ein::parse('123456782'), \Stdnum\US\Ssn::parse('123456782')] as $wrong) {
                    self::assertTrue($factory->make(['id' => $wrong], ['id' => ['stdnum:au.tfn']])->fails());
                }
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testSinStructuralReasonsAreLocalizedWithoutIdentityOrRegisterCoercion(): void
    {
        $app = identifierTestApp('ca.sin');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['123-456 782', 'invalid_format'], ['12345678', 'invalid_length'], ['000000000', 'invalid_component'], ['123456783', 'invalid_checksum']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('ca.sin');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, $rule->failureCode($input));
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.', 'invalid_component' => 'The id has an invalid component.', 'invalid_checksum' => 'The id has an invalid checksum.']
                        : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.', 'invalid_component' => 'Câmpul id are o componentă incorectă.', 'invalid_checksum' => 'Suma de control pentru câmpul id este incorectă.'];
                    self::assertSame($messages[$reason], $validation->errors()->first('id'));
                    self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                }
                foreach (['000-000-018', '800000002', '900000001'] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:ca.sin']])->passes());
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                }
                foreach ([\Stdnum\US\Ein::parse('123456782'), \Stdnum\US\Ssn::parse('123456782')] as $wrong) {
                    self::assertTrue($factory->make(['id' => $wrong], ['id' => ['stdnum:ca.sin']])->fails());
                }
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testNorwegianPersonPoliciesHaveSafeLocalizedErrorsAndNoSiblingCoercion(): void
    {
        $cases = [
            ['no.fodselsnummer', \Stdnum\NO\Fodselsnummer::class, '01010000110', '01010000111', '30108299939', '41010000023'],
            ['no.d_nummer', \Stdnum\NO\DNummer::class, '41010000023', '41010000024', '41010000031', '01010000110'],
        ];
        foreach ($cases as [$id, $class, $valid, $invalid, $expanded, $sibling]) {
            $app = identifierTestApp($id);
            try {
                foreach (['en', 'ro'] as $locale) {
                    $app->setLocale($locale);
                    $factory = $app->make('validator');
                    foreach ([['A'.$valid, 'invalid_format'], ['0', 'invalid_length'], [$sibling, 'invalid_component'], [$invalid, 'invalid_checksum']] as [$input, $reason]) {
                        $rule = IdentifierRule::for($id);
                        $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                        self::assertTrue($validation->fails());
                        self::assertSame($reason, $rule->failureCode($input));
                        $messages = $locale === 'en'
                            ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.', 'invalid_component' => 'The id has an invalid component.', 'invalid_checksum' => 'The id has an invalid checksum.']
                            : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.', 'invalid_component' => 'Câmpul id are o componentă incorectă.', 'invalid_checksum' => 'Suma de control pentru câmpul id este incorectă.'];
                        self::assertSame($messages[$reason], $validation->errors()->first('id'));
                        self::assertStringNotContainsString($input, $validation->errors()->first('id'));
                    }
                    foreach ([$valid, $expanded] as $input) {
                        self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:'.$id]])->passes());
                        self::assertSame(200, submitIdentifierRequest($app, ['identifier' => $input])->getStatusCode());
                    }
                    $other = (new IdentifierCodec($id === 'no.fodselsnummer' ? 'no.d_nummer' : 'no.fodselsnummer'))->parse($sibling);
                    self::assertTrue($factory->make(['id' => $other], ['id' => ['stdnum:'.$id]])->fails());
                    $legacy = IdentifierRule::for($id, options: ['checksumPolicy' => \Stdnum\NO\PersonalChecksumPolicy::Legacy]);
                    self::assertTrue($factory->make(['id' => $class::parse($expanded)], ['id' => [$legacy]])->fails());
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testNorwegianVatContextHasLocalizedReasonsAndNoOrganisationCoercion(): void
    {
        $app = identifierTestApp('no.vat');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['123456785', 'invalid_format'], ['MVA', 'invalid_length'], ['123456784MVA', 'invalid_checksum']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('no.vat');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, $rule->failureCode($input));
                    $messages = $locale === 'en'
                        ? ['invalid_format' => 'The id has an invalid format.', 'invalid_length' => 'The id has an invalid length.', 'invalid_checksum' => 'The id has an invalid checksum.']
                        : ['invalid_format' => 'Câmpul id are un format incorect.', 'invalid_length' => 'Câmpul id are o lungime incorectă.', 'invalid_checksum' => 'Suma de control pentru câmpul id este incorectă.'];
                    self::assertSame($messages[$reason], $validation->errors()->first('id'));
                }
                foreach (['NO 000 000 019 MVA (VAT)', '100000040MVA', '123 456 785 MVA'] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:no.vat']])->passes());
                }
                $organisation = \Stdnum\NO\Organisasjonsnummer::parse('123456785');
                $vat = \Stdnum\NO\Vat::parse('123456785MVA');
                self::assertTrue($factory->make(['id' => $organisation], ['id' => ['stdnum:no.vat']])->fails());
                self::assertTrue($factory->make(['id' => $vat], ['id' => ['stdnum:no.organisasjonsnummer']])->fails());
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public function testTrustFormatFailuresHaveIndependentLocalizedReasons(): void
    {
        $app = identifierTestApp('ca.trust_account_number');
        try {
            foreach (['en', 'ro'] as $locale) {
                $app->setLocale($locale);
                $factory = $app->make('validator');
                foreach ([['X12345678', 'invalid_format'], ['T', 'invalid_length']] as [$input, $reason]) {
                    $rule = IdentifierRule::for('ca.trust_account_number');
                    $validation = $factory->make(['id' => $input], ['id' => [$rule]]);
                    self::assertTrue($validation->fails());
                    self::assertSame($reason, \Stdnum\Integration\ReasonCode::for((new IdentifierCodec('ca.trust_account_number'))->check($input)));
                    $expected = $locale === 'en'
                        ? ($reason === 'invalid_format' ? 'The id has an invalid format.' : 'The id has an invalid length.')
                        : ($reason === 'invalid_format' ? 'Câmpul id are un format incorect.' : 'Câmpul id are o lungime incorectă.');
                    self::assertSame($expected, $validation->errors()->first('id'));
                }
                foreach (['T00000000', 't01-2345-67', 'T12345679'] as $input) {
                    self::assertTrue($factory->make(['id' => $input], ['id' => ['stdnum:ca.trust_account_number']])->passes());
                }
            }
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }

    public static function identifiers(): array
    {
        $rows = [];
        foreach (IdentifierSamples::all() as $class => $sample) {
            $rows[$class] = [$class, $sample];
        }
        return $rows;
    }

    #[DataProvider('identifiers')]
    public function testEveryTypeThroughHttpFormRequestAndBothRules(string $class, array $sample): void
    {
        $id = Registry::idFor($class);
        foreach (['declarative', 'object'] as $mode) {
            $app = identifierTestApp($id, $mode);
            try {
                self::assertNotNull($app->getProvider(StdnumServiceProvider::class));
                self::assertNotNull($app->getProvider(CnpServiceProvider::class));
                foreach ([$sample['valid'], $sample['normalized']] as $value) {
                    $response = submitIdentifierRequest($app, ['identifier' => $value]);
                    self::assertSame(200, $response->getStatusCode(), $response->getContent());
                    self::assertSame(['valid' => true], json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR));
                }
                $response = submitIdentifierRequest($app, ['identifier' => $sample['invalid']]);
                self::assertSame(422, $response->getStatusCode());
                $message = json_decode($response->getContent(), true, flags: JSON_THROW_ON_ERROR)['errors']['identifier'][0];
                self::assertStringNotContainsString($sample['invalid'], $message);
                self::assertStringNotContainsString('stdnum::', $message);
                self::assertStringNotContainsString(':stdnum_message', $message);
                $factory = $app->make('validator');
                $object = (new IdentifierCodec($id, now: IdentifierSamples::now()))->parse($sample['valid']);
                $otherClass = $class === \Stdnum\RO\Cnp\Cnp::class ? \Stdnum\PL\Pesel\Pesel::class : \Stdnum\RO\Cnp\Cnp::class;
                $other = (new IdentifierCodec($otherClass, now: IdentifierSamples::now()))->parse(IdentifierSamples::all()[$otherClass]['valid']);
                $rule = $mode === 'object' ? IdentifierRule::for($id, now: IdentifierSamples::now()) : 'stdnum:'.$id;
                self::assertTrue($factory->make(['id' => $object], ['id' => [$rule]])->passes());
                self::assertTrue($factory->make(['id' => $object], ['id' => ['string', $rule]])->fails());
                foreach ([1, false, [], new stdClass(), $other] as $wrong) {
                    self::assertTrue($factory->make(['id' => $wrong], ['id' => [$rule]])->fails());
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testHostFixturePopulationExactlyMatchesRegistry(): void
    {
        $classes = array_column(Registry::all(), 'class');
        $fixtures = array_keys(IdentifierSamples::all());
        sort($classes);
        sort($fixtures);
        self::assertSame($classes, $fixtures);
    }

    public function testDiscoveryOptOutAndManualProviders(): void
    {
        foreach ([false, true] as $manual) {
            $app = identifierTestApp(optOut: true, manual: $manual);
            try {
                self::assertSame($manual, $app->getProvider(StdnumServiceProvider::class) !== null);
                self::assertSame($manual, $app->getProvider(CnpServiceProvider::class) !== null);
                if ($manual) {
                    self::assertSame(200, submitIdentifierRequest($app, ['identifier' => IdentifierSamples::all()[\Stdnum\RO\Cnp\Cnp::class]['valid']])->getStatusCode());
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testFormRequestPresenceTranslationsCustomMessagesAndLegacyCnp(): void
    {
        foreach (['nullable' => 200, 'required' => 422, 'sometimes' => 200] as $presence => $status) {
            $app = identifierTestApp(presence: $presence);
            try {
                foreach ([[], ['identifier' => null], ['identifier' => '']] as $data) {
                    $expected = $presence === 'sometimes' && $data !== [] ? 422 : $status;
                    self::assertSame($expected, submitIdentifierRequest($app, $data)->getStatusCode());
                }
                $app->setLocale('ro');
                $factory = $app->make('validator');
                self::assertSame('Suma de control pentru câmpul id este incorectă.', $factory->make(['id' => '1850314011233'], ['id' => 'stdnum:ro.cnp'])->errors()->first('id'));
                self::assertSame('Custom id.', $factory->make(['id' => '1850314011233'], ['id' => 'stdnum:ro.cnp'], ['id.stdnum' => 'Custom :attribute.'])->errors()->first('id'));
                self::assertSame('Câmpul id trebuie să conțină un CNP valid al unei persoane de sex feminin cu vârsta de cel puțin 18 ani.', $factory->make(['id' => '1850314011233'], ['id' => 'cnp:adult,female,no-nif'])->errors()->first('id'));
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testNativeAppOverlaysAndFallbacksInDefaultAndCustomLanguageRoots(): void
    {
        foreach ([null, 'custom-languages'] as $root) {
            $app = identifierTestApp(languageRoot: $root);
            try {
                self::assertSame($app->basePath($root ?? 'lang'), $app->langPath());
                $catalogues = [
                    'ro' => [
                        'types.ro.cnp.invalid_checksum' => 'Dotted :attribute',
                        'types' => ['ro' => ['cnp' => ['invalid_checksum' => 'Nested'], 'vat' => ['invalid_format' => 'Nested :attribute']]],
                        'invalid_type' => 'Grouped :attribute',
                        'cnp_requirement_any_min' => 'App :min_age',
                        'cnp_invalid' => 'CNP :attribute',
                    ],
                    'en' => ['types.ro.cnp.invalid_format' => 'Fallback type :attribute'],
                    'eo' => ['invalid_checksum' => 'Local :attribute', 'cnp_summary' => ':requirement / :attribute', 'cnp_requirement_any_none' => 'Local CNP'],
                ];
                $files = [];
                foreach ($catalogues as $locale => $catalogue) {
                    $path = $app->langPath("vendor/stdnum/$locale");
                    mkdir($path, 0700, true);
                    $files[$path.'/validation.php'] = '<?php return '.var_export($catalogue, true).';';
                }
                $files[$app->langPath('ro.json')] = '{"stdnum::validation.invalid_type":"JSON :attribute"}';
                foreach ($files as $path => $contents) {
                    file_put_contents($path, $contents);
                }
                $factory = $app->make('validator');
                $message = static fn ($value, $rule): string => $factory->make(['id' => $value], ['id' => [$rule]])->errors()->first();
                $app->setLocale('ro');
                self::assertSame('Dotted id', $message('1850314011233', 'stdnum:ro.cnp'));
                self::assertSame('Nested id', $message('?', IdentifierRule::for('ro.vat')));
                self::assertSame('Fallback type id', $message('?', 'stdnum:ro.cnp'));
                self::assertSame('JSON id', $message(false, 'stdnum:ro.cnp'));
                self::assertSame('JSON identificator', (new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage());
                self::assertSame('CNP id', $message('?', new CnpRule()));
                self::assertSame('Câmpul id trebuie să conțină App 18.', $message('?', 'cnp:adult'));
                self::assertSame('Câmpul id are o lungime incorectă.', $message('DE89', 'stdnum:global.iban'));

                $app->setLocale('eo');
                self::assertSame('Local id', $message('1850314011233', IdentifierRule::for('ro.cnp')));
                self::assertSame('Local CNP / id', $message('?', 'cnp'));
                self::assertSame('The id has an invalid length.', $message('DE89', 'stdnum:global.iban'));
                foreach (['ro_RO', 'ro-RO', 'zz'] as $locale) {
                    $app->setLocale($locale);
                    self::assertSame('The id has an invalid checksum.', $message('1850314011233', 'stdnum:ro.cnp'));
                    self::assertSame('The id must be a valid CNP.', $message('?', 'cnp'));
                }
                $app->setLocale('ro');
                self::assertSame('Dotted id', $message('1850314011233', 'stdnum:ro.cnp'));
                self::assertSame('ro', $app->getLocale());
                foreach ($files as $path => $contents) {
                    self::assertSame($contents, file_get_contents($path));
                }
            } finally {
                removeIdentifierTestApp($app, $this);
            }
        }
    }

    public function testPackageMessagesKeepWildcardInputOutAndUseTrustedLabels(): void
    {
        $app = identifierTestApp();
        try {
            $factory = $app->make('validator');
            foreach (BundledLocales::FILES as $locale => $path) {
                $app->setLocale($locale);
                $catalogue = require $path;
                $label = $catalogue['resource_label'];
                $failure = $factory->make(['id' => 'synthetic-canary'], ['id' => 'stdnum:ro.cnp'])->errors()->first();
                self::assertSame(str_replace(':attribute', 'id', $catalogue['invalid_format']), $failure);
                foreach ([IdentifierRule::for('ro.cnp'), 'stdnum:ro.cnp', new CnpRule(), 'cnp'] as $rule) {
                    $rules = ['rows.*' => [$rule]];
                    foreach ([':input', ':ATTRIBUTEinput:', ':Attributeinput:', ':Attributenput:i'] as $key) {
                        $data = ['rows' => [$key => 'synthetic-canary']];
                        $errors = $factory->make($data, $rules)->errors();
                        self::assertSame(['rows.'.$key], $errors->keys());
                        self::assertStringContainsString($label, $errors->first());
                        self::assertStringNotContainsString('synthetic-canary', $errors->first());
                        $labels = ['rows.*' => 'cod'];
                        self::assertStringContainsString('cod', $factory->make($data, $rules, [], $labels)->errors()->first());
                    }
                }
            }
            $app->setLocale('ro');
            $data = ['rows' => [':requirement' => '?']];
            self::assertSame('Câmpul rows.:requirement trebuie să conțină un CNP valid.', $factory->make($data, ['rows.*' => 'cnp'])->errors()->first());
            $app['translator']->addLines(['validation.invalid_type' => ':Attribute (:ATTRIBUTE)'], 'ro', 'stdnum');
            self::assertSame('Identificator (IDENTIFICATOR)', (new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage());
        } finally {
            removeIdentifierTestApp($app, $this);
        }
    }
}
