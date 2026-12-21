<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EE\Isikukood;
use Stdnum\EE\Registrikood;
use Stdnum\EU\Eori;
use Stdnum\EU\Vat;
use Stdnum\FI\Ytunnus;
use Stdnum\FR\Siren;
use Stdnum\FR\Siret;
use Stdnum\GB\Vat as GbVat;
use Stdnum\Iso;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\LV\PersonasKods;
use Stdnum\NL\Rsin;
use Stdnum\PL\Regon;
use Stdnum\PL\Vat as Nip;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\SE\Orgnr;
use Stdnum\SE\Personnummer;
use Stdnum\SI\Vat as SlovenianTaxNumber;
use Stdnum\SK\Ico;

// Synthetic national vectors from IdentifierSamples and the national suites.
// Customs rules and assignment routes are cited separately in the EORI guide.
it('distinguishes the two French registration levels', function (): void {
    $siren = new Siren('001234566');
    $siret = new Siret('00123456600014');
    $entity = Eori::fromSiren($siren);
    $office = Eori::fromSiret($siret);
    expect($entity->value())->toBe('FR001234566')
        ->and($office->value())->toBe('FR00123456600014')
        ->and($entity->toSiren())->toEqual($siren)
        ->and($office->toSiret())->toEqual($siret)
        ->and(Eori::parse('FR00123456600014')->toSiret()?->toSiren())->toEqual($siren)
        ->and($office->toSiren())->toBeNull()
        ->and($entity->toSiret())->toBeNull()
        ->and((new Eori('FR001234567'))->toSiren())->toBeNull()
        ->and((new Eori('FR001.234.566'))->toSiren())->toBeNull()
        ->and((new Eori('FR00123456600015'))->toSiret())->toBeNull()
        ->and((new Eori('DE00123456600014'))->toSiret())->toBeNull()
        ->and((new Eori('FR35600000000001'))->toSiret()?->value())->toBe('35600000000001');
});

it('preserves the Finnish Business ID separator in customs text only', function (): void {
    $id = new Ytunnus('3000000-1');
    $customs = Eori::fromYtunnus($id);
    expect($customs->value())->toBe('FI3000000-1')
        ->and($customs->toYtunnus())->toEqual($id)
        ->and((new Eori('FI30000001'))->toYtunnus())->toBeNull()
        ->and((new Eori('FI3000000-2'))->toYtunnus())->toBeNull()
        ->and((new Eori('SE3000000-1'))->toYtunnus())->toBeNull();
});

it('keeps domestic tax numbers separate from Romanian personal and third-country assignments', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $cnp = new Cnp('1850327414665', $now);
    $customs = Eori::fromCnp($cnp);
    expect($customs->value())->toBe('RO1850327414665')
        ->and($customs->toCnp($now)?->value())->toBe($cnp->value())
        ->and($customs->toCnp(new DateTimeImmutable('1970-01-01')))->toBeNull()
        ->and($customs->toEuVatCandidate($now))->toBeNull()
        ->and((new Eori('RO1850327414660'))->toCnp($now))->toBeNull()
        ->and((new Eori('RO11111110'))->toCnp($now))->toBeNull()
        ->and((new Eori('ROUS1850327414665'))->toCnp($now))->toBeNull()
        ->and((new Eori('ROUS11111110'))->toEuVatCandidate($now))->toBeNull();
});

it('restores the Italian control over the original fifteen positions including omocodia', function (string $code, string $text): void {
    $now = new DateTimeImmutable('2026-06-15');
    $cf = new CodiceFiscale($code, $now);
    $customs = Eori::fromCodiceFiscale($cf);
    expect($customs->value())->toBe($text)
        ->and($customs->toCodiceFiscale($now)?->value())->toBe($code)
        ->and(Eori::fromCodiceFiscale((new Eori($text))->toCodiceFiscale($now)))->toEqual($customs)
        ->and($customs->toEuVatCandidate($now))->toBeNull();
})->with([
    ['XQZKWY91D08F205J', 'ITXQZKWY91D08F205'],
    ['XQZKWY91D08F20RE', 'ITXQZKWY91D08F20R'],
]);

it('does not normalise Italian customs bodies into fiscal identities', function (string $text): void {
    expect((new Eori($text))->toCodiceFiscale(new DateTimeImmutable('2026-06-15')))->toBeNull();
})->with(['IT70000000011', 'ITXQZKWY91D08F20r', 'ITXQZKWY91D08F20!', 'ITXQZKWY91D99F205', 'FRXQZKWY91D08F205']);

it('selects only the supplied national registration category for customs', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    expect(Eori::fromRegistrikood(new Registrikood('00000000'))->value())->toBe('EE00000000')
        ->and(Eori::fromIsikukood(new Isikukood('36805287350', $now))->value())->toBe('EE36805287350')
        ->and(Eori::fromPersonasKods(new PersonasKods('16117512867', $now))->value())->toBe('LV16117512867')
        ->and(Eori::fromPersonasKods(new PersonasKods('32000000000', $now))->value())->toBe('LV32000000000')
        ->and(Eori::fromRsin(new Rsin('001212126'))->value())->toBe('NL001212126')
        ->and(Eori::fromOrgnr(new Orgnr('16002000-0006'))?->value())->toBe('SE0020000006')
        ->and(Eori::fromPersonnummer(new Personnummer('198803208472', $now))->value())->toBe('SE8803208472');
});

it('can read a Swedish assignment explicitly even when the factory declines the series', function (string $number): void {
    expect(Eori::fromOrgnr(new Orgnr($number)))->toBeNull()
        ->and(Eori::parse('SE'.$number)->nationalIdentifier())->toBe($number);
})->with(['4440000000', '5020000005', '5164000001']);

// Slovak Financial Administration, EORI and the 26 November 2020 FAQ, p. 7.
it('requires zero and capital I for the Slovak IČO route while keeping envelope parsing independent', function (): void {
    $ico = new Ico('00135791');
    $entity = Eori::fromSlovakIco($ico, '0I');
    $numeric = Eori::parse('SK0100135791');
    expect($entity->value())->toBe('SK0I00135791')
        ->and($numeric->value())->toBe('SK0100135791')
        ->and(Eori::fromSlovakIco(new Ico('135791'), '0I'))->toEqual($entity)
        ->and($entity->toSlovakIco())->toEqual($ico)
        ->and(Eori::fromSlovakIco(new Ico('001357910001'), '0I'))->toBeNull()
        ->and($numeric->toSlovakIco())->toBeNull()
        ->and(fn () => Eori::fromSlovakIco($ico, '01'))->toThrow(InvalidArgumentException::class)
        ->and((new Eori('SK0I135791'))->toSlovakIco())->toBeNull()
        ->and((new Eori('SK0i00135791'))->toSlovakIco())->toBeNull()
        ->and(fn () => Eori::fromSlovakIco($ico, '0i'))->toThrow(InvalidArgumentException::class);
});

it('reconstructs the exact national tax spelling only on a documented customs route', function (string $input, string $expected): void {
    $now = new DateTimeImmutable('2026-06-15');
    $vat = new Vat($input, $now);
    $source = serialize($vat);
    $customs = Eori::fromEuVat($vat);
    $before = serialize($customs);
    expect($customs)->toBeInstanceOf(Eori::class)
        ->and($customs->value())->toBe($expected)
        ->and($customs->toEuVatCandidate($now))->toBeInstanceOf(Vat::class)
        ->and($customs->toEuVatCandidate($now)->value())->toBe($input)
        ->and(Eori::fromEuVat((new Eori($expected))->toEuVatCandidate($now)))->toEqual($customs)
        ->and(json_encode($customs))->toBe('"'.$expected.'"')
        ->and(unserialize($before))->toEqual($customs)
        ->and(serialize($customs))->toBe($before)
        ->and(serialize($vat))->toBe($source);
})->with([
    ['BE0700000005', 'BE0700000005'],
    ['CY00112233T', 'CY00112233T'],
    ['CY12345678F', 'CY12345678F'],
    ['CY90000000Y', 'CY90000000Y'],
    ['DK31000009', 'DK31000009'],
    ['ES53668586H', 'ES53668586H'],
    ['FI30000001', 'FI3000000-1'],
    ['EL060000009', 'GR060000009'],
    ['HR70000000004', 'HR70000000004'],
    ['LU70000015', 'LU70000015'],
    ['LV52000000000', 'LV52000000000'],
    ['LV16117512867', 'LV16117512867'],
    ['MT01000033', 'MT01000033'],
    ['PT111111110', 'PT111111110'],
    ['RO11111110', 'RO11111110'],
]);

it('constructs the specified VAT-based default without inferring the registration route in reverse', function (string $input): void {
    $now = new DateTimeImmutable('2026-06-15');
    $vat = new Vat($input, $now);
    $customs = Eori::fromEuVat($vat);
    expect($customs?->value())->toBe($input)
        ->and($customs->toEuVatCandidate($now))->toBeNull();
})->with(['CZ81716753', 'IE1234567T', 'IT70000000011', 'SK1122334455']);

it('declines unqualified assignments even where a VAT number fits the envelope', function (string $input): void {
    $now = new DateTimeImmutable('2026-06-15');
    $vat = new Vat($input, $now);
    expect(Eori::fromEuVat($vat))->toBeNull()
        ->and((new Eori($input))->toEuVatCandidate($now))->toBeNull();
})->with([
    'ATU12345675', 'BG700000007', 'CY60000000S', 'CY99000000H', 'CY30000000K', 'CY50000000Q', 'DE135792460', 'EE123456780',
    'FR73700000003', 'HU71000000', 'IE0+00000W', 'LT210000011', 'MT90000010', 'NL000099998B57',
    'PL2234567895', 'SE222222222201',
]);

it('does not reinterpret permissive VAT input syntax, bad checks or a later birth date', function (string $input): void {
    expect((new Eori($input))->toEuVatCandidate(new DateTimeImmutable('1970-01-01')))->toBeNull();
})->with([
    'BE0700.000.005', 'ES53668586h', 'FI30000001', 'GR60000009', 'GR060000008',
    'LV16117512867', 'RO11111111', 'RORO11111110', 'SI30000009o', 'SI300000090',
    'PL22345678951234X', 'PL223456789412347',
]);

it('requires explicit Slovenian person context and strips only a terminal capital O', function (): void {
    $tax = new SlovenianTaxNumber('30000009');
    $now = new DateTimeImmutable('2026-06-15');
    expect(Eori::fromEuVat(new Vat('SI30000009')))->toBeNull();
    foreach ([false, true] as $individual) {
        $customs = Eori::fromSlovenianTaxNumber($tax, individual: $individual);
        expect($customs->value())->toBe($individual ? 'SI30000009O' : 'SI30000009')
            ->and($customs->toEuVatCandidate($now)?->toNational())->toEqual($tax);
    }
});

it('uses all five Polish local-unit positions and requires a separately supplied parent to reconstruct REGON', function (): void {
    $nip = new Nip('2234567895');
    $parent = new Regon('123456785');
    $branch = new Regon('12345678512347');
    $companyEori = Eori::fromPolishRegistration($nip, $parent);
    $branchEori = Eori::fromPolishRegistration($nip, $branch);
    $now = new DateTimeImmutable('2026-06-15');
    expect($companyEori->value())->toBe('PL223456789500000')
        ->and($branchEori->value())->toBe('PL223456789512347')
        ->and($companyEori->toEuVatCandidate($now)?->toNational())->toEqual($nip)
        ->and($branchEori->toEuVatCandidate($now)?->toNational())->toEqual($nip)
        ->and($companyEori->toLocalRegonCandidate($parent))->toBeNull()
        ->and($branchEori->toLocalRegonCandidate($parent))->toEqual($branch)
        ->and($branchEori->toLocalRegonCandidate($branch))->toBeNull()
        ->and((new Eori('PL223456789512348'))->toLocalRegonCandidate($parent))->toBeNull()
        ->and((new Eori('PL223456789412347'))->toLocalRegonCandidate($parent))->toBeNull()
        ->and((new Eori('SK223456789512347'))->toLocalRegonCandidate($parent))->toBeNull();
});

it('cannot recover a Polish parent or distinguish a local zero suffix from the entity route', function (): void {
    // Synthetic GUS MOD11 vectors. Both 123456785 and 100000072 admit the same five-digit tail.
    $nip = new Nip('2234567895');
    $parent = new Regon('100000043');
    $zeroUnit = new Regon('10000004300000');
    $customs = Eori::fromPolishRegistration($nip, $zeroUnit);
    $local = new Eori('PL223456789512347');
    expect($customs->value())->toBe('PL223456789500000')
        ->and($customs)->toEqual(Eori::fromPolishRegistration($nip, $parent))
        ->and($customs->toLocalRegonCandidate($parent))->toBeNull()
        ->and($local->toLocalRegonCandidate($parent))->toBeNull()
        ->and($local->toLocalRegonCandidate(new Regon('100000072'))?->value())->toBe('10000007212347')
        ->and((new Eori('PL22345678951234Z'))->toLocalRegonCandidate($parent))->toBeNull();
});

it('requires the UK customs suffix and retains all twelve digits across GB and XI', function (): void {
    $gb = Eori::fromGbVat(new GbVat('GB012345620'), '007');
    $xi = $gb->withUkPrefix('XI');
    expect($gb->value())->toBe('GB012345620007')
        ->and($xi?->value())->toBe('XI012345620007')
        ->and($xi->withUkPrefix('GB'))->toEqual($gb)
        ->and(Eori::fromGbVat(new GbVat('GBGD123'), '007'))->toBeNull()
        ->and(Eori::fromGbVat(new GbVat('GBHA567'), '007'))->toBeNull()
        ->and(Eori::fromGbVat(new GbVat('GB012345620000'), '007'))->toBeNull()
        ->and((new Eori('GB0123456200070'))->withUkPrefix('XI'))->toBeNull()
        ->and((new Eori('XI012345620007009'))->withUkPrefix('GB'))->toBeNull()
        ->and((new Eori('SE012345620007'))->withUkPrefix('GB'))->toBeNull()
        ->and(fn () => $gb->withUkPrefix('UK'))->toThrow(InvalidArgumentException::class);
    foreach (['7', ' 07', '００７', "007\n"] as $suffix) {
        expect(fn () => Eori::fromGbVat(new GbVat('GB012345620'), $suffix))->toThrow(InvalidArgumentException::class);
    }
});

it('requires a separate country and the chosen foreign reference, retaining only the Latvian tail by rule', function (): void {
    $serial = 'X000000000001';
    expect(Eori::fromRomanianForeignReference(Iso::US, $serial)?->value())->toBe('ROUSX000000000001')
        ->and(Eori::fromRomanianForeignReference(Iso::US, '0'.$serial))->toBeNull()
        ->and(Eori::fromLatvianForeignReference(Iso::US, '0'.$serial)?->value())->toBe('LVUSX000000000001')
        ->and(Eori::fromLatvianForeignReference(Iso::US, '0123a')?->value())->toBe('LVUS0123a')
        ->and(Eori::fromRomanianForeignReference(Iso::GB, '012345620')?->value())->toBe('ROGB012345620');
    foreach ([Iso::EU, Iso::XK, Iso::RO, Iso::FR] as $country) {
        expect(Eori::fromRomanianForeignReference($country, '123'))->toBeNull()
            ->and(Eori::fromLatvianForeignReference($country, '123'))->toBeNull();
    }
    foreach (['', "0\n", '１２３', '1-234', str_repeat('5', 129)] as $text) {
        expect(fn () => Eori::fromRomanianForeignReference(Iso::US, $text))->toThrow(InvalidArgumentException::class)
            ->and(fn () => Eori::fromLatvianForeignReference(Iso::US, $text))->toThrow(InvalidArgumentException::class);
    }
});
