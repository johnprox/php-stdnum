<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Doctrine\DBAL\DriverManager;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Doctrine\Types\Generated\GlobalPaymentCardPanType;
use Stdnum\GenericInvalidReason;
use Stdnum\Global\InvalidPaymentCardPanException;
use Stdnum\Global\PaymentCardPan;
use Stdnum\Global\PaymentCardPanFormat;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer;
use Stdnum\Symfony\Serializer\IdentifierNormalizer;

// These strings are arithmetic constructions, never card/customer
// records or a claim of nonassignment. PCI SSC FAQs 1492 and 1146 distinguish
// display masking from unreadable storage; none grants payment authorization.
it('returns canonical PAN through string and JSON while the debug view retains only the last four', function (): void {
    expect(class_exists(PaymentCardPan::class))->toBeTrue();
    $raw = '0000000000000000';
    $masked = '************0000';
    $pan = PaymentCardPan::parse($raw);
    expect($pan)->toBeInstanceOf(SensitiveIdentifier::class)
        ->and($pan->value())->toBe($raw)->and($pan->compact())->toBe($raw)
        ->and($pan->format(PaymentCardPanFormat::Raw))->toBe($raw)
        ->and($pan->format(PaymentCardPanFormat::Masked))->toBe($masked)
        ->and($pan->format())->toBe($raw)->and((string) $pan)->toBe($pan->compact())
        ->and($pan->jsonSerialize())->toBe($pan->compact())
        ->and(json_encode($pan, JSON_THROW_ON_ERROR))->toBe(json_encode($pan->compact(), JSON_THROW_ON_ERROR))
        ->and(json_encode((object) ['pan' => $pan], JSON_THROW_ON_ERROR))->toBe('{"pan":"'.$raw.'"}');
    ob_start();
    var_dump($pan);
    $dump = ob_get_clean();
    foreach ([$dump, print_r($pan, true), var_export($pan, true), json_encode(get_object_vars($pan), JSON_THROW_ON_ERROR)] as $debug) {
        expect($debug)->not->toContain($raw)->not->toContain('000000000000');
    }
    expect($dump)->toContain($masked);
});

it('roundtrips PAN through native serialization and revalidates restored text', function (): void {
    expect(class_exists(PaymentCardPan::class))->toBeTrue();
    $pan = PaymentCardPan::parse('0000000000000000');
    expect(unserialize(serialize($pan))->compact())->toBe($pan->compact());
    $uninitialized = (new ReflectionClass(PaymentCardPan::class))->newInstanceWithoutConstructor();
    expect(fn () => $uninitialized->__unserialize(['value' => '0000000000000001']))->toThrow(InvalidPaymentCardPanException::class);
});

it('redacts PAN errors even through inherited constructors factories and input replacement', function (): void {
    expect(class_exists(PaymentCardPan::class))->toBeTrue();
    // The check digit should be 4. Keep both the input and its prefix out of other PHPUnit data set names.
    $raw = str_repeat('08', 7).'05';
    $oldArgs = ini_set('zend.exception_ignore_args', '0');
    $oldLength = ini_set('zend.exception_string_param_max_len', '200');
    try {
        $errors = [
            new InvalidPaymentCardPanException($raw, GenericInvalidReason::InvalidChecksum, 'Synthetic checksum failure.'),
            InvalidPaymentCardPanException::invalidFormat($raw),
            InvalidPaymentCardPanException::invalidLength($raw),
            InvalidPaymentCardPanException::invalidChecksum($raw),
            InvalidPaymentCardPanException::inputTooLarge(str_repeat($raw, 20)),
        ];
        foreach ([static fn () => new PaymentCardPan($raw), static fn () => PaymentCardPan::parse($raw)] as $parse) {
            try {
                $parse();
                test()->fail('The synthetic final-digit fault must be rejected.');
            } catch (InvalidPaymentCardPanException $error) {
                $errors[] = $error;
            }
        }
        foreach ($errors as $error) {
            foreach ([$error, $error->forInput($raw)] as $copy) {
                expect($copy->value)->toBe('[redacted]')->and($copy->getPrevious())->toBeNull();
                foreach ([$copy->getMessage(), (string) $copy, print_r($copy, true), json_encode(get_object_vars($copy), JSON_THROW_ON_ERROR)] as $rendered) {
                    expect($rendered)->not->toContain($raw)->not->toContain(substr($raw, 0, 12));
                }
                foreach ($copy->getTrace() as $frame) {
                    if (! str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                        continue;
                    }
                    foreach ($frame['args'] ?? [] as $argument) {
                        if (is_string($argument)) {
                            expect($argument)->not->toContain($raw);
                        }
                    }
                }
            }
        }
        expect(PaymentCardPan::tryParse($raw))->toBeNull()
            ->and(PaymentCardPan::isValid($raw))->toBeFalse()
            ->and(PaymentCardPan::check($raw))->toBe(GenericInvalidReason::InvalidChecksum);
    } finally {
        ini_set('zend.exception_ignore_args', $oldArgs);
        ini_set('zend.exception_string_param_max_len', $oldLength);
    }
});

it('selects canonical PAN and last-four masking through the presenter and serializer', function (): void {
    expect(class_exists(PaymentCardPan::class))->toBeTrue();
    $codec = new IdentifierCodec('global.payment_card_pan');
    $pan = $codec->parse('0000000000000000');
    $presenter = new IdentifierPresenter();
    expect($presenter->present($pan))->toBe('0000000000000000')
        ->and($presenter->present($pan, 'masked'))->toBe('************0000')
        ->and($presenter->present($pan, 'canonical'))->toBe('0000000000000000');
    $normalizer = new IdentifierNormalizer();
    expect($normalizer->normalize($pan))->toBe('0000000000000000')
        ->and($normalizer->normalize($pan, context: [IdentifierNormalizer::REPRESENTATION => 'masked']))->toBe('************0000')
        ->and($normalizer->normalize($pan, context: [IdentifierNormalizer::REPRESENTATION => 'canonical']))->toBe('0000000000000000')
        ->and($normalizer->denormalize('0000000000000000', PaymentCardPan::class)->compact())->toBe('0000000000000000');
});

it('edits a PAN and preserves leading zeroes through typed Doctrine conversion', function (): void {
    $text = '0000000000000000';
    $form = new IdentifierToStringTransformer('global.payment_card_pan');
    $pan = $form->reverseTransform($text);
    expect($form->transform($pan))->toBe($text)
        ->and(fn () => new IdentifierToStringTransformer('global.payment_card_pan', format: PaymentCardPanFormat::Masked))->toThrow(InvalidArgumentException::class);
    $type = new GlobalPaymentCardPanType();
    $platform = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true])->getDatabasePlatform();
    expect($type->convertToDatabaseValue($pan, $platform))->toBe($text)
        ->and($type->convertToPHPValue($text, $platform)->compact())->toBe($text)
        ->and($type->convertToPHPValue(null, $platform))->toBeNull()
        ->and($type->convertToDatabaseValue(null, $platform))->toBeNull();
});
