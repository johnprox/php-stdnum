<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AR\Cuit;
use Stdnum\AR\Dni;
use Stdnum\CA\BusinessNumber;
use Stdnum\CA\GstHst;
use Stdnum\CO\Nit;
use Stdnum\CO\Nuip;
use Stdnum\CR\Cpf;
use Stdnum\CR\Passport as CostaRicanPassport;
use Stdnum\EC\Ci;
use Stdnum\EC\Passport as EcuadorianPassport;
use Stdnum\EC\Ruc as EcuadorianRuc;
use Stdnum\GT\Cui;
use Stdnum\GT\Nit as GuatemalanNit;
use Stdnum\GT\Passport;
use Stdnum\PE\Cui as PeruvianCui;
use Stdnum\PE\Ruc;
use Stdnum\PY\Cedula;
use Stdnum\PY\Ruc as ParaguayanRuc;

// All personal fixtures are synthetic. SUNAT's ten body weights are
// 5,4,3,2,7,6,5,4,3,2. Sums 11 and 23 exercise control digits 1 and 0.
it('builds the Peruvian personal RUC without copying the DNI card verifier', function (string $text, string $expected): void {
    $cui = new PeruvianCui($text);
    $ruc = Ruc::fromCui($cui);
    expect($ruc)->toBeInstanceOf(Ruc::class)
        ->and($ruc->value())->toBe($expected)
        ->and($ruc->toCui())->toBeInstanceOf(PeruvianCui::class)
        ->and($ruc->toCui()->value())->toBe(substr($text, 0, 8))
        ->and(Ruc::fromCui((new Ruc($expected))->toCui())->value())->toBe($expected)
        ->and(json_encode($cui))->toBe('"'.substr($text, 0, 8).'"')
        ->and(unserialize(serialize($ruc))->toCui()->value())->toBe($cui->value());
})->with([
    ['00000000', '10000000006'],
    ['00000003-A', '10000000031'],
    ['00000009-8', '10000000090'],
    ['99999999', '10999999994'],
]);

it('keeps a CUI-shaped body unavailable outside the RUC 10 profile', function (): void {
    foreach (['15000000016', '17000000019', '20000000010', '99000000015'] as $text) {
        expect((new Ruc($text))->toCui())->toBeNull();
    }
    expect(Ruc::tryParse('10000000015'))->toBeNull();
});

it('uses only the documented Argentine personal prefixes with an unambiguous modern DNI', function (string $code): void {
    $dni = new Dni('70.000.001');
    $tax = Cuit::fromDni($dni, typeCode: $code, checkDigit: '0');
    expect($tax)->toBeInstanceOf(Cuit::class)
        ->and($tax->value())->toBe($code.'700000010')
        ->and($tax->toDni())->toBeInstanceOf(Dni::class)
        ->and($tax->toDni()->value())->toBe('70000001');

    $parsed = new Cuit($code.'-10000000-9');
    expect(Cuit::fromDni($parsed->toDni(), $parsed->typeCode(), $parsed->checkDigit())->value())->toBe($parsed->value());
})->with(['20', '23', '24', '27']);

it('never infers an Argentine DNI from an entity, provisional or ambiguous registration', function (): void {
    foreach (['30-70000001-9', '33-70000001-9', '99-70000001-9', '20-60000000-9', '20-09999999-9'] as $text) {
        expect((new Cuit($text))->toDni())->toBeNull();
    }
    foreach (['M9999999', 'F9999999', '123', '09999999'] as $text) {
        expect(Cuit::fromDni(new Dni($text), '20', '9'))->toBeNull();
    }
    foreach ([['30', '9'], ['20', '09'], ['20', ''], ['20', '９'], ['20 ', '9']] as [$type, $digit]) {
        expect(fn () => Cuit::fromDni(new Dni('70000001'), $type, $digit))->toThrow(InvalidArgumentException::class);
    }
});

it('reuses Colombian numeric personal registrations only on the ordinary DIAN route', function (): void {
    foreach (['1', '00000001', '99999999', '1000000000', '2999999999'] as $digits) {
        $nit = (new Nuip($digits))->toNit();
        expect($nit)->toBeInstanceOf(Nit::class)->and($nit->value())->toBe($digits);
    }
    foreach (['00000000', '0', 'A1A0000001', '0120000001'] as $historical) {
        expect((new Nuip($historical))->toNit())->toBeNull();
    }
});

it('keeps Paraguayan civil duplicates distinct from the numerical RUC assignment', function (): void {
    foreach (['123', '00001234', '12345678'] as $digits) {
        $ruc = (new Cedula($digits))->toRuc();
        expect($ruc)->toBeInstanceOf(ParaguayanRuc::class)
            ->and($ruc->value())->toBe($digits)
            ->and($ruc->suppliedCheckDigit())->toBeNull();
    }
    foreach (['12', '123456789', '123-B', '123Z'] as $text) {
        expect((new Cedula($text))->toRuc())->toBeNull();
    }
});

it('preserves the civil field for a traditional Costa Rican passport', function (): void {
    $civil = new Cpf('1-12-34');
    $passport = $civil->toTraditionalPassport();
    expect($passport)->toBeInstanceOf(CostaRicanPassport::class)
        ->and($passport->value())->toBe('100120034')
        ->and($passport->toCpf())->toBeInstanceOf(Cpf::class)
        ->and($passport->toCpf()->value())->toBe($civil->value())
        ->and((new CostaRicanPassport('9 0001 0002'))->toCpf()->toTraditionalPassport()->value())->toBe('900010002')
        ->and((new CostaRicanPassport('0 0001 0002'))->toCpf())->toBeNull();
});

it('keeps Ecuadorian tax and 2003 passport profiles separate from later books and short civil records', function (): void {
    $ci = new Ci('012345678-9');
    $ruc = $ci->toRuc();
    $passport = $ci->toHistoricalPassport();
    expect($ruc)->toBeInstanceOf(EcuadorianRuc::class)
        ->and($ruc->value())->toBe('0123456789001')
        ->and($passport)->toBeInstanceOf(EcuadorianPassport::class)
        ->and($passport->value())->toBe('0123456789')
        ->and($passport->toCi())->toBeInstanceOf(Ci::class)
        ->and($passport->toCi()->value())->toBe($ci->value())
        ->and((new EcuadorianPassport('3000000001'))->toCi()->toHistoricalPassport()->value())->toBe('3000000001')
        ->and((new EcuadorianPassport('A0000001'))->toCi())->toBeNull()
        ->and((new EcuadorianPassport('B0000001'))->toCi())->toBeNull()
        ->and((new Ci('012345678'))->toHistoricalPassport())->toBeNull()
        ->and((new Ci('012345678'))->toRuc())->toBeNull();
});

it('projects the Guatemalan CUI prefix and reconstructs the CUI only with both civil codes', function (): void {
    $cui = new Cui('0012 34567 0102');
    $passport = $cui->toPassport();
    expect($passport)->toBeInstanceOf(Passport::class)
        ->and($passport->value())->toBe('001234567')
        ->and($passport->toCui(departmentCode: '01', municipalityCode: '02'))->toBeInstanceOf(Cui::class)
        ->and($passport->toCui('01', '02')->value())->toBe($cui->value())
        ->and((new Passport('555555001234567'))->toCui('00', '99')->toPassport()->value())->toBe('001234567')
        ->and($cui->toNineDigitNit())->toBeInstanceOf(GuatemalanNit::class)
        ->and($cui->toNineDigitNit()->value())->toBe('001234567');

    foreach ([['0', '001'], ['001', '0'], ['0A', '01'], ['01', '０１'], ['01', "12\n"]] as [$department, $municipality]) {
        expect(fn () => $passport->toCui($department, $municipality))->toThrow(InvalidArgumentException::class);
    }
});

it('composes coherent generated pairs with the original seed', function (): void {
    foreach ([0, 1, 42, -1, 4294967296] as $seed) {
        $account = GstHst::fake(seed: $seed);
        expect($account->toBusinessNumber()->value())->toBe(BusinessNumber::fake(seed: $seed)->value())
            ->and($account->referenceNumber())->toBe('0001')
            ->and(Cui::fake(seed: $seed)->toPassport()->value())->toBe(Passport::fake(seed: $seed)->value());
    }
});
