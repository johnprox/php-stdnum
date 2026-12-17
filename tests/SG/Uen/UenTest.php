<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Fakeable;
use Stdnum\GenericInvalidReason;
use Stdnum\SG\Uen;
use Stdnum\SG\UenVariant;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;

it('recognizes sourced Singaporean UEN representations and retains canonical text', function (): void {
    foreach (['T09LL0001B', '12345678A', '199012345X', 'T18PF1111P', '53499999V', '201800800K', 'R00A00000Z', 'S99X90001A', '00000001B', 'T09LL0001Z'] as $value) {
        expect(Uen::check($value))->toBeNull()->and(Uen::parse($value)->value())->toBe($value);
    }
    expect(Uen::corroboration())->toBe([]);
    expect(is_subclass_of(Uen::class, Fakeable::class))->toBeTrue();
});

it('distinguishes Singaporean UEN grammar, width and qualified component failures', function (): void {
    foreach (['', 'T09LL00011', 'A09LL0001B', 'T0XLL0001B', 'T091L0001B', 'T09LL000AB', 't09ll0001b', 'T09-LL0001B', 'T09LL0001Ｂ', ' T09LL0001B', '1234567AQ'] as $value) {
        expect(Uen::check($value))->toBe(GenericInvalidReason::InvalidFormat);
    }
    foreach (['1234567A', 'T09LL00010B'] as $value) {
        expect(Uen::check($value))->toBe(GenericInvalidReason::InvalidLength);
    }
});

it('protects all native Singaporean UEN disclosure surfaces', function (): void {
    Disclosure::verify(Uen::class, 'T09LL0001B', 'T09LL0001B', 'T09LL00011', GenericInvalidReason::InvalidFormat);
});

it('distinguishes existing ACRA business and local-company UENs without inventing a year', function (): void {
    // LTA VRL/02/2020 types A and B. The first four digits coincide.
    $business = Uen::parse('19990001A');
    $company = Uen::parse('199900001B');
    expect($business->getVariant())->toBe(UenVariant::Business)
        ->and($business->getIssueYearDigits())->toBeNull()
        ->and($business->getEntityTypeCode())->toBeNull()
        ->and($business->getControlLetter())->toBe('A')
        ->and($company->getVariant())->toBe(UenVariant::LocalCompany)
        ->and($company->getIssueYearDigits())->toBe('1999')
        ->and($company->getEntityTypeCode())->toBeNull()
        ->and($company->getControlLetter())->toBe('B')
        ->and(Uen::parse('000000009Z')->getIssueYearDigits())->toBe('0000')
        ->and(Uen::fake(seed: 42)->getVariant())->toBe(UenVariant::Business);
});

it('applies the LTA UEN year table only to the other-entity branch', function (string $input, string $year, string $type): void {
    // VRL/02/2020 type C and note 3, including the numeric Q position.
    $number = Uen::parse($input);
    expect($number->getVariant())->toBe(UenVariant::OtherEntity)
        ->and($number->getIssueYearDigits())->toBe($year)
        ->and($number->getEntityTypeCode())->toBe($type)
        ->and($number->getControlLetter())->toBe('X')
        ->and(Uen::check('U09LL0001X'))->toBe(GenericInvalidReason::InvalidFormat);
})->with([
    ['R00A90042X', '1800', 'A9'],
    ['S99BC0001X', '1999', 'BC'],
    ['T00D00123X', '2000', 'D0'],
    ['T09LL0001X', '2009', 'LL'],
]);
