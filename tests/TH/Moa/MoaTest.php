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
    expect($record->provinceCode())->toBe($province)
        ->and($record->variant())->toBe($office === null ? MoaVariant::Modern : MoaVariant::Historical)
        ->and($record->registrationOfficeCode())->toBe($office)
        ->and($record->classCode())->toBe($class)
        ->and($record->registrationYearDigits())->toBe($year)
        ->and($record->sequenceNumber())->toBe($sequence);
})->with([
    ['0 10 83 4 47 0001 0', '10', '83', '4', '47', '0001'],
    ['0110164801239', '11', '01', '6', '48', '0123'],
    ['0 01 4 501 00042 8', '01', null, '4', '501', '00042'],
    ['0026573004219', '02', null, '6', '573', '00421'],
]);

it('retains the same ambiguous DBD reading after canonicalization and storage', function (string $input): void {
    // Positions 4 and 6 both denote eligible but different memorandum classes.
    $record = Moa::parse($input);
    expect($record->compact())->toBe('0094564700428')
        ->and($record->__serialize())->toBe(['value' => '0094564700428']);
    $restored = unserialize(serialize($record));
    expect($restored)->toBeInstanceOf(Moa::class);
    foreach ([$record, $restored] as $copy) {
        expect($copy->provinceCode())->toBe('09')
            ->and($copy->variant())->toBeNull()
            ->and($copy->registrationOfficeCode())->toBeNull()
            ->and($copy->classCode())->toBeNull()
            ->and($copy->registrationYearDigits())->toBeNull()
            ->and($copy->sequenceNumber())->toBeNull();
    }
})->with(['0094564700428', '0 09 4 564 70042 8', '0 09 45 6 47 0042 8']);

it('keeps a shared DBD class when both layouts agree and preserves the historical fixture domain', function (): void {
    $record = Moa::parse('0 08 6 564 80012 3');
    expect($record->classCode())->toBe('6')
        ->and($record->variant())->toBeNull()
        ->and($record->registrationYearDigits())->toBeNull()
        ->and($record->sequenceNumber())->toBeNull()
        ->and(Moa::check('0 09 5 563 00042 8'))->toBe(GenericInvalidReason::InvalidComponent);
    $generated = Moa::fake(seed: 42);
    expect($generated->variant())->toBe(MoaVariant::Historical)
        ->and($generated->classCode())->toBe('4')
        ->and($generated->registrationYearDigits())->toBe('47');
});
