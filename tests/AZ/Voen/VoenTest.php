<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AZ\Voen;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Voen field and its boundaries', function (): void {
    expect(class_exists(Voen::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/az-voen.json');
    expect($rows)->toHaveCount(58);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Outcome::of(fn () => Voen::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Voen::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Voen::tryParse($row['input']) !== null))->toBe($row['valid']);
    }
    expect(Voen::corroboration())->toBe([])
        ->and(method_exists(Voen::class, 'fake'))->toBeTrue();
});

it('preserves the Voen field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Voen::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Voen::class, '0000000421', '0000000421', '0000000423', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) Voen::parse('0000000421'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads only the modern territorial, serial and holder fields of a VÖEN', function (): void {
    // Azerbaijan jurisdiction sheet §II. Synthetic 03 / 000064 / 7 / 1 or 2.
    $registration = Voen::parse('0300006471');
    expect($registration->getTerritoryCode())->toBe('03')
        ->and($registration->getSerialNumber())->toBe('000064')
        ->and($registration->getHolderTypeCode())->toBe('1')
        ->and(Voen::parse('0300006472')->getHolderTypeCode())->toBe('2')
        ->and(Voen::check('0300006473'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('withholds all modern VÖEN fields even on a nine-digit value ending in a class digit', function (): void {
    // Cabinet resolution 222, annex §3.4. No modern field boundaries supplied.
    $historic = Voen::parse('030000642');
    expect($historic->getTerritoryCode())->toBeNull()
        ->and($historic->getSerialNumber())->toBeNull()
        ->and($historic->getHolderTypeCode())->toBeNull()
        ->and(Voen::fake(seed: 42)->getHolderTypeCode())->toBeNull();
});
