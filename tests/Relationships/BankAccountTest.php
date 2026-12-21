<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CZ\BankAccount;
use Stdnum\ES\Ccc;
use Stdnum\GB\SortCode;
use Stdnum\Global\Iban;
use Stdnum\NO\Kontonummer;

it('builds the exact independently calculated controls across SWIFT 103', function (): void {
    $fixture = json_decode(file_get_contents(__DIR__.'/../Global/Iban/vectors.generated.json'), true, flags: JSON_THROW_ON_ERROR);
    $countries = [];
    foreach ($fixture['rows'] as [$label, $expected]) {
        if (! str_ends_with($label, ' synthetic profile control')) {
            continue;
        }
        $country = substr($expected, 0, 2);
        $countries[] = $country;
        expect(Iban::fromBban($country, substr($expected, 4))->value())->toBe($expected);
    }
    expect(array_unique($countries))->toHaveCount(89);
});

// The domestic fixtures come from IdentifierSamples. Independently expand
// BBAN + country + 00 as decimal and subtract its remainder modulo 97 from 98.
it('round trips domestic accounts including the Czech payment code permutation', function (string $class, string $input, string $iban, string $reverse): void {
    $account = new $class($input);
    $before = serialize($account);
    $international = $account->toIban();
    expect($international)->toBeInstanceOf(Iban::class)
        ->and($international->value())->toBe($iban)
        ->and($international->$reverse())->toBeInstanceOf($class)
        ->and($international->$reverse()->value())->toBe($account->value())
        ->and(Iban::parse($iban)->$reverse()->toIban()->value())->toBe($iban)
        ->and(serialize($account))->toBe($before)
        ->and(Iban::parse('RO03ABCD0000000000000000')->$reverse())->toBeNull();
})->with([
    [BankAccount::class, '19-123457/0710', 'CZ3507100000190000123457', 'toCzechBankAccount'],
    [Ccc::class, '0012 0345 03 0000067890', 'ES0700120345030000067890', 'toCcc'],
    [Kontonummer::class, '1234.10.56789', 'NO5312341056789', 'toKontonummer'],
]);

it('checks the Czech country code even when a Slovak BBAN passes both domestic controls', function (): void {
    // Same synthetic BBAN. The Czech component sums are 0 and 11.
    expect(Iban::parse('CZ5100000000000000000019')->toCzechBankAccount()?->value())->toBe('00000000000000190000')
        ->and(Iban::parse('SK4900000000000000000019')->toCzechBankAccount())->toBeNull();
});

it('does not impose domestic controls on an international account', function (): void {
    expect(Iban::parse('CZ7900000000000000000000')->toCzechBankAccount())->toBeNull()
        ->and(Iban::parse('ES5500000000000000000001')->toCcc())->toBeNull()
        ->and(Iban::parse('NO0512341056780')->toKontonummer())->toBeNull();
});

it('requires the UK bank and account fields separately from the sort code', function (): void {
    $sort = new SortCode('01-23-45');
    $iban = $sort->toIban('ABCD', '00000012');
    expect($iban->value())->toBe('GB06ABCD01234500000012')
        ->and($iban->toUkSortCode())->toEqual($sort)
        ->and(Iban::parse('IE76ABCD01234500000012')->toUkSortCode())->toBeNull()
        ->and(fn () => $sort->toIban('ABCD0', '0000012'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $sort->toIban('ABCD', '0000012'))->toThrow(InvalidArgumentException::class);
});

it('requires a canonical country and exact national grammar before constructing controls', function (string $country, string $bban): void {
    expect(fn () => Iban::fromBban($country, $bban))->toThrow(InvalidArgumentException::class);
})->with([
    ['XX', '1234'], ['ro', 'ABCD0000000000000000'], ['RO', 'abcd0000000000000000'],
    ['RO', '00000000000000000000'], ['NO', ''], ['NO', '123410567890'], ['NO', '１２３41056789'],
    ['GB', str_repeat('0', 129)], ['CZ', "07100000190000123457\n"],
]);
