<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;
use Stdnum\TH\Moa;
use Stdnum\TH\MoaVariant;

it('validates the qualified Moa field and its boundaries', function (): void {
    expect(class_exists(Moa::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/th-moa.json');
    expect($rows)->toHaveCount(92);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? str_replace(' ', '', $row['input']) : null;
        expect(Outcome::of(fn () => Moa::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Moa::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Moa::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Moa::corroboration())->toBe([])
        ->and(method_exists(Moa::class, 'fake'))->toBeTrue();
});

it('preserves the Moa field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Moa::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Moa::class, '0104569000018', '0 10 4 569 00001 8', '1104569000018', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) Moa::parse('0 10 4 569 00001 8'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads an unambiguous DBD memorandum without expanding the Buddhist year', function (string $input, string $province, ?string $office, string $class, string $year, string $sequence): void {
    // Historical §2 (1/2/2/1/2/4/1) and 2005 notice §2 (1/2/1/3/5/1).
    $record = Moa::parse($input);
    expect($record->getProvinceCode())->toBe($province)
        ->and($record->getVariant())->toBe($office === null ? MoaVariant::Modern : MoaVariant::Historical)
        ->and($record->getRegistrationOfficeCode())->toBe($office)
        ->and($record->getClassCode())->toBe($class)
        ->and($record->getRegistrationYearDigits())->toBe($year)
        ->and($record->getSequenceNumber())->toBe($sequence);
})->with([
    ['0 10 83 4 47 0001 0', '10', '83', '4', '47', '0001'],
    ['0110164801239', '11', '01', '6', '48', '0123'],
    ['0 01 4 501 00042 8', '01', null, '4', '501', '00042'],
    ['0026573004219', '02', null, '6', '573', '00421'],
]);

it('retains the same ambiguous DBD reading after canonicalization and storage', function (string $input): void {
    // Positions 4 and 6 both denote eligible but different memorandum classes.
    $record = Moa::parse($input);
    expect($record->compact())->toBe('0094563000428')
        ->and($record->__serialize())->toBe(['value' => '0094563000428']);
    $restored = unserialize(serialize($record));
    expect($restored)->toBeInstanceOf(Moa::class);
    foreach ([$record, $restored] as $copy) {
        expect($copy->getProvinceCode())->toBe('09')
            ->and($copy->getVariant())->toBeNull()
            ->and($copy->getRegistrationOfficeCode())->toBeNull()
            ->and($copy->getClassCode())->toBeNull()
            ->and($copy->getRegistrationYearDigits())->toBeNull()
            ->and($copy->getSequenceNumber())->toBeNull();
    }
})->with(['0094563000428', '0 09 4 563 00042 8', '0 09 45 6 30 0042 8']);

it('keeps a shared DBD class when both layouts agree and preserves the historical fixture domain', function (): void {
    $record = Moa::parse('0 08 6 561 00012 3');
    expect($record->getClassCode())->toBe('6')
        ->and($record->getVariant())->toBeNull()
        ->and($record->getRegistrationYearDigits())->toBeNull()
        ->and($record->getSequenceNumber())->toBeNull()
        ->and(Moa::check('0 09 5 563 00042 8'))->toBe(GenericInvalidReason::InvalidComponent);
    $generated = Moa::fake(seed: 42);
    expect($generated->getVariant())->toBe(MoaVariant::Historical)
        ->and($generated->getClassCode())->toBe('4')
        ->and($generated->getRegistrationYearDigits())->toBe('47');
});
