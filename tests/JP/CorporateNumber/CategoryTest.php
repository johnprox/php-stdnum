<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\JP\CorporateNumber;
use Stdnum\JP\CorporateNumberCategory;
use Stdnum\JP\InvoiceRegistrationNumber;

// Synthetic bases from the NTA composition chart. Fix serial 000043,
// then prepend 9 minus the alternating 2/1 weighted sum modulo nine.
it('reads only the fields of the indicated Japanese Corporate Number series', function (string $code, ?string $category, ?string $office, ?string $organization): void {
    $id = CorporateNumber::parse($code);
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect($copy->getBaseNumber())->toBe(substr($code, 1))
            ->and($copy->getCategory()?->name)->toBe($category)
            ->and($copy->getRegistryOfficeCode())->toBe($office)
            ->and($copy->getOrganizationCode())->toBe($organization)
            ->and($copy->__debugInfo())->toBe([])
            ->and(json_encode($copy))->toBe('"'.$code.'"');
    }
})->with([
    ['4000011000043', 'LegislativeBody', null, null],
    ['3000012000043', 'AdministrativeBody', null, null],
    ['2000013000043', 'JudicialBody', null, null],
    ['3000020000043', 'LocalPublicBody', null, null],
    ['1000030000043', 'LocalPublicBody', null, null],
    ['1000014000043', null, null, null],
    ['3009945000043', null, null, null],
    ['2010045000043', 'RegisteredCorporation', '0100', '45'],
    ['8500056000043', 'RegisteredCorporation', '5000', '56'],
    ['2500160000043', null, null, null],
    ['4600000000043', null, null, null],
    ['2700000000043', 'OtherOrganization', null, null],
    ['9800000000043', null, null, null],
    ['7900000000043', null, null, null],
]);

it('keeps generation in the seven series and the invoice registration separate', function (): void {
    expect(CorporateNumber::fake(seed: 42)->getCategory())->toBe(CorporateNumberCategory::OtherOrganization)
        ->and(method_exists(InvoiceRegistrationNumber::class, 'getCategory'))->toBeFalse();
});
