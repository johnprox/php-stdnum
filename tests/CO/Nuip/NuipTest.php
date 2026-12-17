<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CO\Nuip;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified Nuip representations and boundaries', function (): void {
    expect(class_exists(Nuip::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/co-nuip.json');
    expect($rows)->toHaveCount(44);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Nuip::check($row['input']))->toBe($reason)
            ->and(Nuip::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Nuip::corroboration())->toBe([])
        ->and(method_exists(Nuip::class, 'fake'))->toBeTrue();
});

it('preserves canonical Nuip text and masks every implicit disclosure surface', function (): void {
    expect(class_exists(Nuip::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Nuip::class, '2000000007', '2.000.000.007', '123456789', GenericInvalidReason::InvalidLength)))->toBeNull();
    $properties = array_values((array) Nuip::parse('2.000.000.007'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('preserves both short cédula values and historical office series without numerical conversion', function (): void {
    expect(class_exists(Nuip::class))->toBeTrue();
    expect(Nuip::parse('007')->compact())->toBe('007')
        ->and(Nuip::parse('0120000001')->compact())->toBe('0120000001')
        ->and(Nuip::parse('a0z0000001')->compact())->toBe('A0Z0000001');
});

it('reproduces independent Nuip Faker anchors including seed wrapping', function (): void {
    expect(class_exists(Nuip::class))->toBeTrue();
    foreach ([0 => '2266429208', 1 => '2627073940', 2 => '2734250944', 7 => '2011704753', 42 => '2601103751', -1 => '2896422614', 268 => '2978561229', 324 => '2212336549'] as $seed => $value) {
        expect(Outcome::of(fn () => Nuip::fake(seed: $seed)->compact()))->toBe($value)
            ->and(Outcome::of(fn () => Nuip::fake(seed: $seed + 4294967296, now: new DateTimeImmutable('2001-01-01'))->compact()))->toBe($value);
    }
});

it('separates historical NUIP office and sequence only for an unambiguous layout', function (string $input, ?string $office, ?string $sequence): void {
    // RNEC Circular Única v9 §§2.2.2–3. The first three positions can be numeric.
    $number = Nuip::parse($input);
    expect($number->getRegistrationOfficeCode())->toBe($office)
        ->and($number->getSequenceNumber())->toBe($sequence)
        ->and($number->__debugInfo())->toBe([]);
})->with([
    ['a1b0000001', 'A1B', '0000001'],
    ['xyz9999999', 'XYZ', '9999999'],
    ['1z00000123', '1Z0', '0000123'],
    ['0120000003', '012', '0000003'],
    ['12345678', null, null],
    ['1.000.000.000', null, null],
    ['1000000001', null, null],
    ['2.000.000.001', null, null],
]);

it('preserves the modern numeric NUIP fixture and the historic nonzero sequence guard', function (): void {
    $generated = Nuip::fake(seed: 42);
    expect($generated->getRegistrationOfficeCode())->toBeNull()
        ->and($generated->getSequenceNumber())->toBeNull()
        ->and(Nuip::check('A1B0000000'))->toBe(GenericInvalidReason::InvalidComponent);
});
