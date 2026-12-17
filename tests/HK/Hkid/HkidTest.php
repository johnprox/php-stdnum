<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\HK\Hkid;
use Stdnum\InputRejection;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;

beforeEach(function (): void {
    expect(class_exists(Hkid::class))->toBeTrue();
});

it('preserves the HKID body and any supplied government processing character', function (): void {
    // Immigration ROP133 card diagram, DPO sample XML and Public Libraries input example (Hong Kong identity card number).
    foreach ([
        'D899336' => 'D899336', 'D899336(6)' => 'D8993366', 'A123456(A)' => 'A123456A',
        'a1234567' => 'A1234567', 'a123456(7)' => 'A1234567', 'zZ000000(a)' => 'ZZ000000A',
        'aa000000' => 'AA000000', 'AA0000000' => 'AA0000000', 'z000000' => 'Z000000',
    ] as $input => $canonical) {
        expect(Hkid::check($input))->toBeNull()
            ->and(Outcome::of(fn () => Hkid::parse($input)->compact()))->toBe($canonical);
        expect(Outcome::of(fn () => Hkid::parse($canonical)->value()))->toBe($canonical);
    }
    foreach (str_split('0123456789A') as $check) {
        expect(Hkid::isValid('AB000000('.$check.')'))->toBeTrue();
    }
    expect(Hkid::corroboration())->toBe([])->and(method_exists(Hkid::class, 'fake'))->toBeTrue();
});

it('distinguishes HKID lexical failures from out-of-range compact widths', function (): void {
    foreach (['', ' A123456', "A123456\n", 'Ａ123456', 'A１２３４５６', 'A123456（0）', 'A123456()',
        'A123456(00)', 'A123456(0', 'A123456A)', 'A123456(0)0', 'A(1)23456', 'A-123456',
        '1234567', '1A23456', 'ABC123456', 'A1B3456', 'A12345B', 'A123456B', 'AB123456Z',
        'AB123456(B)', 'A12345678', 'AB12345Z', 'A123456 A'] as $value) {
        expect(Hkid::check($value))->toBe(GenericInvalidReason::InvalidFormat);
    }
    foreach (['1', 'a12345', 'AB12345600', str_repeat('A', 128)] as $value) {
        expect(Hkid::check($value))->toBe(GenericInvalidReason::InvalidLength);
    }
    expect(Hkid::check(str_repeat('A', 129)))->toBe(InputRejection::TooLarge);
});

it('fully masks each accepted HKID width and protects native inspection and exceptions', function (): void {
    foreach (['A000000' => 'a000000', 'A0000000' => 'A000000(0)', 'AA000000A' => 'aa000000(a)'] as $canonical => $spelling) {
        expect(Outcome::of(fn () => Disclosure::verify(Hkid::class, $canonical, $spelling, 'A123456B', GenericInvalidReason::InvalidFormat)))->toBeNull();
        $storage = array_values((array) Hkid::parse($spelling));
        expect($storage)->toHaveCount(1)->and($storage[0])->toBeInstanceOf(SensitiveParameterValue::class);
    }
});

it('keeps the optional processing character separate from the HKID number', function (string $input, string $civilNumber, ?string $control): void {
    // DPO COM000002 and COM000003. Eight positions can represent either case.
    $hkid = Hkid::parse($input);
    expect($hkid->getCivilNumber())->toBe($civilNumber)
        ->and($hkid->getCheckCharacter())->toBe($control)
        ->and($hkid->jsonSerialize())->toBe($civilNumber.$control);
})->with([
    ['a000123', 'A000123', null],
    ['ab000123', 'AB000123', null],
    ['a0001230', 'A000123', '0'],
    ['ab000123(a)', 'AB000123', 'A'],
    ['ab0001239', 'AB000123', '9'],
]);
