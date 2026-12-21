<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\ID\Nik;
use Stdnum\ID\Npwp;
use Stdnum\IN\Gstin;
use Stdnum\IN\Pan;
use Stdnum\IN\Tan;
use Stdnum\JP\CorporateNumber;
use Stdnum\JP\InvoiceRegistrationNumber;
use Stdnum\TR\Mersis;
use Stdnum\TR\TcKimlik;
use Stdnum\TR\Vkn;
use Stdnum\VN\Mst;

// GSTN registration table, Daman & Diu slide 78. Synthetic controls are opaque.
it('reads a PAN only on documented GSTIN registration layouts', function (): void {
    $pan = new Pan('QQQCA0001Q');
    foreach (str_split('123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ') as $ordinal) {
        foreach (str_split('123456789ABEFGHIJZSCDK') as $category) {
            $entity = $ordinal.$category;
            $expected = '07QQQCA0001Q'.$entity.'0';
            $gstin = new Gstin(strtolower($expected));
            expect($gstin->toPan())->toBeInstanceOf(Pan::class)
                ->and($gstin->toPan()?->value())->toBe('QQQCA0001Q')
                ->and($gstin->toTan())->toBeNull()
                ->and(Gstin::fromNationalIdentifier($pan, '07', $entity, '0')->value())->toBe($expected);
        }
    }
});

it('preserves the separate deductor TAN and supplied GSTIN check character', function (): void {
    $expected = '07QQQA00001QZD9';
    $gstin = Gstin::fromNationalIdentifier(new Tan('QQQA00001Q'), stateCode: '07', entityCode: 'ZD', checkCharacter: '9');
    expect($gstin)->toBeInstanceOf(Gstin::class)
        ->and($gstin->value())->toBe($expected)
        ->and($gstin->toTan())->toBeInstanceOf(Tan::class)
        ->and($gstin->toTan()?->value())->toBe('QQQA00001Q')
        ->and($gstin->toPan())->toBeNull()
        ->and((new Gstin($expected))->toTan()?->value())->toBe('QQQA00001Q');
});

it('keeps other GSTIN envelopes available without inventing PAN or TAN links', function (string $number): void {
    $gstin = new Gstin($number);
    expect($gstin->toPan())->toBeNull()->and($gstin->toTan())->toBeNull();
})->with([
    '0717USA12345NFT', '07QQQCA0000Q1Z0', '07QQQA00000Q1D0',
    '07QQQCA0001Q0Z0', '07QQQCA0001Q1X0', '07QQQCA0001Q100',
    '07QQQA00001Q1Z0', '07QQQA00001Q1K0', '07QQQA00001Q0D0',
]);

it('requires explicit compact state, entity and control fields compatible with the national reference', function (): void {
    $pan = new Pan('QQQCA0001Q');
    $tan = new Tan('QQQA00001Q');
    foreach (['7', ' 07', '０７', 'XX', "07\n"] as $state) {
        expect(fn () => Gstin::fromNationalIdentifier($pan, $state, '1Z', '0'))->toThrow(InvalidArgumentException::class);
    }
    foreach (['1', '1z', '1Q', '0Z', '011', '１Z'] as $entity) {
        expect(fn () => Gstin::fromNationalIdentifier($pan, '07', $entity, '0'))->toThrow(InvalidArgumentException::class);
    }
    foreach (['', 'a', '-', '11', '１'] as $control) {
        expect(fn () => Gstin::fromNationalIdentifier($tan, '07', '1D', $control))->toThrow(InvalidArgumentException::class);
    }
    expect(fn () => Gstin::fromNationalIdentifier($tan, '07', '1S', '0'))->toThrow(InvalidArgumentException::class);
});

// NTA Q&A 18, route 1. Synthetic base 700000000000 gives leading 9 - (14 mod 9) = 4.
it('offers only a corporate candidate for a Japanese invoice issuer', function (): void {
    $corporate = new CorporateNumber('4700000000000');
    $invoice = new InvoiceRegistrationNumber('Ｔ－４７０００００００００００');
    expect($corporate->toInvoiceRegistrationNumber())->toBeInstanceOf(InvoiceRegistrationNumber::class)
        ->and($corporate->toInvoiceRegistrationNumber()->value())->toBe('T4700000000000')
        ->and($invoice->toCorporateNumberCandidate())->toBeInstanceOf(CorporateNumber::class)
        ->and($invoice->toCorporateNumberCandidate()?->value())->toBe('4700000000000')
        ->and($invoice->toCorporateNumberCandidate()?->toInvoiceRegistrationNumber()->value())->toBe($invoice->value())
        ->and((new InvoiceRegistrationNumber('T5700000000000'))->toCorporateNumberCandidate())->toBeNull()
        ->and((new InvoiceRegistrationNumber('T0000000000000'))->toCorporateNumberCandidate())->toBeNull();
});

it('keeps the Indonesian resident NIK and tax digits together only as a candidate', function (): void {
    $nik = new Nik('0102030101850001');
    $tax = $nik->toNpwp();
    expect($tax)->toBeInstanceOf(Npwp::class)
        ->and($tax->value())->toBe('0102030101850001')
        ->and($tax->toNikCandidate())->toBeInstanceOf(Nik::class)
        ->and($tax->toNikCandidate()?->value())->toBe($nik->value())
        ->and((new Npwp('0102030101850001'))->toNikCandidate()?->toNpwp()->value())->toBe($tax->value())
        ->and((new Npwp('0102030101850000'))->toNikCandidate())->toBeNull()
        ->and((new Npwp('102030101850001'))->toNikCandidate())->toBeNull();
});

// PER-03/PJ/2019 article 1(6)–(7), PMK 112/2022 articles 7, 9–10.
it('retains the Indonesian taxpayer code and requires each historical office explicitly', function (): void {
    $old = new Npwp('00.123.456.7-072.000');
    $modern = new Npwp('0001234567072000');
    $branch = new Npwp('001234567056001');
    expect($old->toLegacyBranch('056', '001')?->value())->toBe($branch->value())
        ->and($branch->toLegacyHeadOffice('072')?->value())->toBe($old->value())
        ->and($old->toNonNikNpwp16()?->value())->toBe($modern->value())
        ->and($modern->toNonNikNpwp15()?->value())->toBe($old->value())
        ->and($old->toNonNikNpwp15())->toBeNull()
        ->and($modern->toNonNikNpwp16())->toBeNull()
        ->and((new Npwp('1001234567072000'))->toNonNikNpwp15())->toBeNull()
        ->and((new Npwp('0001234567056001'))->toNonNikNpwp15())->toBeNull()
        ->and($branch->toNonNikNpwp16())->toBeNull()
        ->and($old->toLegacyHeadOffice('072'))->toBeNull()
        ->and($modern->toLegacyHeadOffice('072'))->toBeNull()
        ->and($modern->toLegacyBranch('056', '001'))->toBeNull()
        ->and($branch->toLegacyBranch('056', '001'))->toBeNull()
        ->and($modern->toNikCandidate()?->value())->toBe($modern->value()); // Overlapping shapes cannot establish the route.
});

it('rejects malformed or headquarters context for an Indonesian branch', function (): void {
    $old = new Npwp('001234567072000');
    $branch = new Npwp('001234567056001');
    foreach (['', '１23', '01', '0010', "003\n"] as $input) {
        expect(fn () => $old->toLegacyBranch($input, '001'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => $old->toLegacyBranch('001', $input))->toThrow(InvalidArgumentException::class)
            ->and(fn () => $branch->toLegacyHeadOffice($input))->toThrow(InvalidArgumentException::class);
    }
    expect(fn () => $old->toLegacyBranch('056', '000'))->toThrow(InvalidArgumentException::class);
});

// Aydın Chamber of Commerce, 28 August 2014. The last five digits come from the register.
it('distinguishes a Turkish corporate profile from the synthetic limited-company fixture', function (): void {
    $vkn = new Vkn('0010000000');
    $mersis = Mersis::fakeForVkn($vkn);
    expect($mersis->value())->toBe('0001000000000001')
        ->and($mersis->toVknCandidate()?->value())->toBe('0010000000')
        ->and((new Mersis('1001000000000001'))->toVknCandidate())->toBeNull()
        ->and((new Mersis('0001000000000002'))->toVknCandidate()?->value())->toBe('0010000000')
        ->and($mersis->toTcKimlikCandidate())->toBeNull()
        ->and((new Mersis('0000000000000001'))->toVknCandidate())->toBeNull();
});

it('uses the entire explicit company suffix without assigning a sequence', function (): void {
    $company = Mersis::fromVkn(new Vkn('0010000000'), '67890');
    $number = $company->toVknCandidate();
    expect($company->value())->toBe('0001000000067890')
        ->and($number)->toBeInstanceOf(Vkn::class)
        ->and($number?->value())->toBe('0010000000')
        ->and(Mersis::fromVkn($number, '67890')->value())->toBe($company->value())
        ->and($company->toTcKimlikCandidate())->toBeNull();
});

// Sakarya Chamber of Commerce, sole proprietorship. Replace its illustrative TCKN with synthetic digits.
it('requires the Turkish sole-proprietor suffix profile and an independently valid citizen number', function (): void {
    $id = new TcKimlik('30000000014');
    $sole = Mersis::fromTcKimlik($id, '00012');
    $embedded = $sole->toTcKimlikCandidate();
    expect($sole->value())->toBe('3000000001400012')
        ->and($embedded)->toBeInstanceOf(TcKimlik::class)
        ->and($embedded?->value())->toBe($id->value())
        ->and(Mersis::fromTcKimlik($embedded, '00012')->value())->toBe($sole->value())
        ->and($sole->toVknCandidate())->toBeNull()
        ->and((new Mersis('3000000001400099'))->toTcKimlikCandidate()?->value())->toBe('30000000014')
        ->and((new Mersis('3000000001400100'))->toTcKimlikCandidate())->toBeNull()
        ->and((new Mersis('3000000001500012'))->toTcKimlikCandidate())->toBeNull()
        ->and(fn () => Mersis::fromTcKimlik($id, '00100'))->toThrow(InvalidArgumentException::class)
        ->and($sole->__debugInfo())->toBe([])
        ->and(unserialize(serialize($sole))->toTcKimlikCandidate()?->value())->toBe($id->value())
        ->and(json_encode($sole))->toBe('"3000000001400012"');
});

it('rejects malformed or partial MERSİS suffixes before assembly', function (): void {
    foreach (['01', '0001', '000001', '００００１', "00001\n", '000x1'] as $suffix) {
        expect(fn () => Mersis::fromTcKimlik(TcKimlik::fake(seed: 42), $suffix))->toThrow(InvalidArgumentException::class)
            ->and(fn () => Mersis::fromVkn(Vkn::fake(seed: 42), $suffix))->toThrow(InvalidArgumentException::class);
    }
});

// Circular 90/2026/TT-BTC article 5. N10 is supplied, even for an implausible check.
it('keeps the Vietnamese tax-issued base distinct from the twelve-digit personal route', function (): void {
    $base = new Mst('01-0000001-0');
    $extended = new Mst('0100000010-001');
    $personal = new Mst('010000001001');
    expect($extended->toTenDigitBase()?->value())->toBe('0100000010')
        ->and($base->withSuffix('001')?->value())->toBe('0100000010001')
        ->and($base->withSuffix('999')?->toTenDigitBase()?->value())->toBe($base->value())
        ->and($extended->withSuffix('002'))->toBeNull()
        ->and($base->toTenDigitBase())->toBeNull()
        ->and($personal->toTenDigitBase())->toBeNull()
        ->and($personal->withSuffix('001'))->toBeNull();
    foreach (['00', '000', '-123', '１２３', '1000', "001\n"] as $suffix) {
        expect(fn () => $base->withSuffix($suffix))->toThrow(InvalidArgumentException::class);
    }
});

it('keeps related seeded fixtures coherent without changing the source or its serialization', function (): void {
    for ($seed = 0; $seed < 32; $seed++) {
        $gstin = Gstin::fake(seed: $seed);
        $serialized = serialize($gstin);
        expect($gstin->toPan()?->value())->toBe(Pan::fake(seed: $seed)->value())
            ->and(serialize($gstin))->toBe($serialized)
            ->and(unserialize($serialized)->toPan()?->value())->toBe($gstin->toPan()?->value())
            ->and(json_encode($gstin))->toBe(json_encode($gstin->value()))
            ->and(Mersis::fake(seed: $seed)->toVknCandidate()?->value())->toBe(Vkn::fake(seed: $seed)->value())
            ->and(Mersis::fakeForVkn(Vkn::fake(seed: $seed))->value())->toBe(Mersis::fake(seed: $seed)->value());
    }
});
