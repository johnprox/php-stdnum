<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BD\Nid;
use Stdnum\GenericInvalidReason as Reason;
use Stdnum\InputRejection;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

beforeEach(function (): void {
    expect(class_exists(Nid::class))->toBeTrue();
});

it('applies the source-qualified Nid grammar and typed rejections', function (): void {
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/bd-nid.json');
    expect($rows)->toHaveCount(23);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : Reason::from($row['reason']);
        expect(Nid::check($row['input']))->toBe($reason)
            ->and(Nid::isValid($row['input']))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Nid::tryParse($row['input'])?->compact()))->toBe($row['valid'] ? $row['input'] : null);
    }
    expect(Nid::check(str_repeat('0', 128)))->toBe(Reason::InvalidLength)
        ->and(Nid::check(str_repeat('A', 129)))->toBe(InputRejection::TooLarge)
        ->and(Nid::corroboration())->toBe([])
        ->and(method_exists(Nid::class, 'fake'))->toBeTrue();
});

it('masks Nid and permits explicit canonical disclosure', function (): void {
    expect(Outcome::of(fn () => Disclosure::verify(Nid::class, '0123405678901', '0123405678901', '012340567890X', Reason::InvalidFormat)))->toBeNull();
    $object = Nid::parse('0123405678901');
    expect(array_values((array) $object))->toHaveCount(1)
        ->and(array_values((array) $object)[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('distinguishes paper and smart NID fields without inferring a missing year', function (string $input, ?string $year, ?string $district, ?string $rmo, ?string $thana, ?string $ward, ?string $control): void {
    // Uddin, NDC Journal pp. 44–45, fig. 1. Synthetic codes isolate each field.
    $nid = Nid::parse($input);
    expect($nid->getBirthYearDigits())->toBe($year)
        ->and($nid->getDistrictCode())->toBe($district)
        ->and($nid->getRmoCode())->toBe($rmo)
        ->and($nid->getThanaOrUpazilaCode())->toBe($thana)
        ->and($nid->getWardOrUnionCode())->toBe($ward)
        ->and($nid->getCheckDigit())->toBe($control)
        ->and(unserialize(serialize($nid))->getBirthYearDigits())->toBe($year)
        ->and($nid->jsonSerialize())->toBe($input);
})->with([
    ['2001'.'0140302'.'000067', '2001', '01', '4', '03', '02', null],
    ['0140302'.'000067', null, '01', '4', '03', '02', null],
    ['0000'.'9806745'.'012345', '0000', '98', '0', '67', '45', null],
    ['0123456780', null, null, null, null, null, '0'],
    ['2001014032', null, null, null, null, null, '2'],
]);
