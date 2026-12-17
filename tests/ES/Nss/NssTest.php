<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\ES\Nss;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('checks compact and printed NSS spellings against the independent social security fixtures', function (): void {
    expect(class_exists(Nss::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/es-nss.json');
    expect($rows)->toHaveCount(35);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Nss::check($row['input']))->toBe($reason)
            ->and(Nss::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Nss::corroboration())->toBe([])
        ->and(method_exists(Nss::class, 'fake'))->toBeTrue();
});

it('preserves all twelve NSS digits and protects every disclosure surface', function (): void {
    expect(class_exists(Nss::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Nss::class, '010000000099', '01/00000000/99', '01-00000000-99', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Nss::parse('01/00000000/99'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads the BOE NSS fields without assigning region names or periods', function (string $input, string $province, string $assigned, string $control): void {
    // BOE-A-2021-14423 Appendix 1, plus RED and special-series boundaries.
    $nss = Nss::parse($input);
    expect($nss->getProvinceCode())->toBe($province)
        ->and($nss->getAssignedNumber())->toBe($assigned)
        ->and($nss->getCheckDigits())->toBe($control)
        ->and($nss->jsonSerialize())->toBe($province.$assigned.$control);
})->with([
    ['01/00001234/05', '01', '00001234', '05'],
    ['991234567800', '99', '12345678', '00'],
    ['58/90909090/43', '58', '90909090', '43'],
]);
