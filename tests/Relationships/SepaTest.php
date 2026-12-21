<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BE\Vat as BelgianVat;
use Stdnum\BG\Vat as BulgarianVat;
use Stdnum\DK\Vat as DanishVat;
use Stdnum\EE\Isikukood;
use Stdnum\EE\Registrikood;
use Stdnum\ES\Vat as SpanishVat;
use Stdnum\FI\Ytunnus;
use Stdnum\Global\Bic;
use Stdnum\Global\SepaCreditorIdentifier as Ci;
use Stdnum\HR\Vat as CroatianVat;
use Stdnum\HU\Vat as HungarianVat;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\IT\PartitaIva\PartitaIva;
use Stdnum\LV\Vat as LatvianVat;
use Stdnum\MT\IdentityCard;
use Stdnum\NL\Kvk;
use Stdnum\NO\Organisasjonsnummer;
use Stdnum\PL\Vat as PolishVat;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Vat as RomanianVat;
use Stdnum\SE\Orgnr;
use Stdnum\SI\Vat as SlovenianVat;
use Stdnum\SM\Coe;

// Synthetic vectors from EPC262-08 v12 §§3,4,8. The check pairs are
// 98 minus the integer remainder of the expanded national field + ISO + 00.
it('allows a creditor substitution after the ZZZ issuance spelling on selected routes', function (): void {
    $cases = [
        'HR74ZZZ00012345678' => fn (string $code) => Ci::fromCroatianOib(new CroatianVat('00012345678'), $code),
        'SI72ZZZ12345679' => fn (string $code) => Ci::fromSlovenianTaxNumber(new SlovenianVat('12345679'), $code),
        'BG19ZZZ1123400008' => fn (string $code) => Ci::fromBulgarianEik(new BulgarianVat('123400008'), $code),
        'PL61ZZZ2234567895' => fn (string $code) => Ci::fromPolishNip(new PolishVat('2234567895'), $code),
    ];
    foreach ($cases as $text => $factory) {
        $issued = $factory('ZZZ');
        $custom = $factory('K01');
        expect($issued->compact())->toBe($text)
            ->and($issued->businessCode())->toBeNull()
            ->and($custom->compact())->toBe(str_replace('ZZZ', 'K01', $text))
            ->and($custom->businessCode())->toBe('K01')
            ->and($issued->sameCreditorIdentifier($custom))->toBeTrue()
            ->and(fn () => $factory('K0!'))->toThrow(InvalidArgumentException::class);
    }
});

it('constructs only ZZZ on unused-code profiles while allowing distinct import spellings', function (): void {
    $now = new DateTimeImmutable('2025-01-01 UTC');
    $number = new Organisasjonsnummer('123456785');
    $cnp = new Cnp('5000101470013', $now);
    $cui = new RomanianVat('1234565');
    $cases = [
        'NO38ZZZ123456785' => Ci::fromNorwegianOrganisationNumber($number),
        'RO73ZZZ5000101470013' => Ci::fromRomanianCnp($cnp),
        'RO93ZZZ1234565' => Ci::fromRomanianCui($cui),
    ];
    foreach ($cases as $text => $issued) {
        $custom = new Ci(str_replace('ZZZ', 'K01', $text));
        expect($issued->compact())->toBe($text)
            ->and($issued->businessCode())->toBeNull()
            ->and($custom->businessCode())->toBe('K01')
            ->and($issued->sameCreditorIdentifier($custom))->toBeTrue()
            ->and(Ci::tryParse(str_replace('ZZZ', 'K0!', $text)))->toBeNull();
    }
    expect((new Ci('NO38K01123456785'))->toNorwegianOrganisationNumber())->toEqual($number)
        ->and((new Ci('RO73K015000101470013'))->toRomanianCnp($now)?->compact())->toBe($cnp->compact())
        ->and((new Ci('RO93K011234565'))->toRomanianCui())->toEqual($cui);
});

it('distinguishes a Belgian enterprise number from a PSP allocation', function (): void {
    $number = new BelgianVat('0123000057');
    $ci = Ci::fromBelgianEnterpriseNumber($number, 'A01');
    expect($ci->compact())->toBe('BE28A010123000057')
        ->and($ci->toBelgianEnterpriseNumber())->toEqual($number)
        ->and((new Ci('BE30A01123D0001'))->toBelgianEnterpriseNumber())->toBeNull()
        ->and((new Ci('BE97A011234567890'))->toBelgianEnterpriseNumber())->toBeNull();
});

it('checks the embedded Croatian OIB and Slovenian tax number independently of the CI control', function (): void {
    $oib = new CroatianVat('00012345678');
    $hr = Ci::fromCroatianOib($oib, 'A01');
    $tax = new SlovenianVat('12345679');
    $si = Ci::fromSlovenianTaxNumber($tax, 'A01');
    expect($hr->compact())->toBe('HR74A0100012345678')
        ->and($hr->toCroatianOib())->toEqual($oib)
        ->and((new Ci('HR47A0100012345679'))->toCroatianOib())->toBeNull()
        ->and($si->compact())->toBe('SI72A0112345679')
        ->and($si->toSlovenianTaxNumber())->toEqual($tax)
        ->and((new Ci('SI83A0100000000'))->toSlovenianTaxNumber())->toBeNull();
});

it('reads the Estonian issuer inside the CI before interpreting either code', function (): void {
    $now = new DateTimeImmutable('2025-01-01 UTC');
    $registry = new Registrikood('00123456');
    $id = new Isikukood('50001010017', $now);
    $company = Ci::fromEstonianRegistryCode($registry, 'A01');
    $person = Ci::fromEstonianPersonalCode($id, 'A01');
    expect($company->compact())->toBe('EE29A01EE00000123456')
        ->and($company->toEstonianRegistryCode())->toEqual($registry)
        ->and($company->toEstonianPersonalCode($now))->toBeNull()
        ->and($person->compact())->toBe('EE38A01EE50001010017')
        ->and($person->toEstonianPersonalCode($now)?->compact())->toBe($id->compact())
        ->and($person->toEstonianPersonalCode(new DateTimeImmutable('1999-12-31 UTC')))->toBeNull()
        ->and($person->toEstonianRegistryCode())->toBeNull()
        ->and((new Ci('EE49A01LV50001010017'))->toEstonianPersonalCode($now))->toBeNull()
        ->and((new Ci('EE40A01LV00000123456'))->toEstonianRegistryCode())->toBeNull()
        ->and((new Ci('EE73A01EE00100123456'))->toEstonianRegistryCode())->toBeNull();
});

it('retains the undashed Finnish Business ID and rejects display forms in the national field', function (): void {
    $id = new Ytunnus('0123456-2');
    $ci = Ci::fromFinnishBusinessId($id, 'A01');
    expect($ci->compact())->toBe('FI09A0101234562')
        ->and($ci->toFinnishBusinessId())->toEqual($id)
        ->and((new Ci('FI09A010123456-2'))->toFinnishBusinessId())->toBeNull()
        ->and((new Ci('FI65A01FI01234562'))->toFinnishBusinessId())->toBeNull()
        ->and((new Ci('MD58A0101234562'))->toFinnishBusinessId())->toBeNull();
});

it('separates the personal Italian code from the padded numeric field', function (): void {
    $now = new DateTimeImmutable('2025-01-01 UTC');
    $person = new CodiceFiscale('AAAAAA00A01H501Z', $now);
    $ci = Ci::fromItalianCodiceFiscale($person, 'A01');
    $vat = Ci::fromItalianPartitaIva(new PartitaIva('01230002345'), 'A01');
    expect($ci->compact())->toBe('IT71A01AAAAAA00A01H501Z')
        ->and($ci->toItalianCodiceFiscale($now)?->compact())->toBe($person->compact())
        ->and($ci->toItalianCodiceFiscale(new DateTimeImmutable('1999-12-31 UTC'))?->birthDate->format('Y'))->toBe('1900')
        ->and((new Ci('IT98A01AAAAAA00A01H501Y'))->toItalianCodiceFiscale($now))->toBeNull()
        ->and($vat->compact())->toBe('IT67A010000001230002345')
        ->and($vat->toItalianCodiceFiscale($now))->toBeNull()
        ->and($vat->toItalianSedaBic())->toBeNull();
});

it('requires the complete Italian SEDA layout and an explicit BIC11', function (): void {
    $bic = new Bic('ABCDIT0S001');
    $ci = Ci::fromItalianSedaBic($bic);
    expect($ci?->compact())->toBe('IT38SED00000ABCDIT0S001')
        ->and($ci?->toItalianSedaBic())->toEqual($bic)
        ->and(Ci::fromItalianSedaBic(new Bic('ABCDIT0S')))->toBeNull()
        ->and((new Ci('IT38A0100000ABCDIT0S001'))->toItalianSedaBic())->toBeNull()
        ->and((new Ci('IT42SED10000ABCDIT0S001'))->toItalianSedaBic())->toBeNull()
        ->and((new Ci('IT54SED00000ABCDAA0S001'))->toItalianSedaBic())->toBeNull();
});

it('admits Latvian Enterprise Register numbers and excludes personal and revenue service numbers', function (): void {
    $enterprise = new LatvianVat('51000000001');
    $ci = Ci::fromLatvianEnterpriseNumber($enterprise, 'A01');
    expect($ci?->compact())->toBe('LV16A0151000000001')
        ->and($ci?->toLatvianEnterpriseNumber())->toEqual($enterprise)
        ->and((new Ci('LV11A0142000000009'))->toLatvianEnterpriseNumber()?->compact())->toBe('42000000009');
    foreach (['LV25A0132000000000', 'LV37A0191000000009'] as $value) {
        $other = new Ci($value);
        expect($other->toLatvianEnterpriseNumber())->toBeNull()
            ->and(Ci::fromLatvianEnterpriseNumber(new LatvianVat($other->nationalIdentifier()), 'A01'))->toBeNull();
    }
});

it('pads exactly the Maltese identity-card forms specified for the CI', function (): void {
    foreach (['M' => '23', 'G' => '88', 'L' => '50', 'H' => '61'] as $suffix => $check) {
        $card = new IdentityCard('123'.$suffix);
        $ci = Ci::fromMalteseIdentityCard($card, 'A01');
        expect($ci?->compact())->toBe('MT'.$check.'A01000000123'.$suffix)
            ->and($ci?->toMalteseIdentityCard())->toEqual($card);
    }
    expect(Ci::fromMalteseIdentityCard(new IdentityCard('123A'), 'A01'))->toBeNull()
        ->and((new Ci('MT55ZZZ001000001M'))->toMalteseIdentityCard()?->compact())->toBe('1000001M')
        ->and((new Ci('MT75A01010000123M'))->toMalteseIdentityCard())->toBeNull()
        ->and((new Ci('MT28A01000000123T'))->toMalteseIdentityCard())->toBeNull()
        ->and((new Ci('MT56A01000000123A'))->toMalteseIdentityCard())->toBeNull();
});

it('builds the official Dutch KvK route and the Polish resident NIP route', function (): void {
    expect(Ci::fromDutchKvk(new Kvk('01234567'), '0001', 'A01')->compact())->toBe('NL68A01012345670001')
        ->and(Ci::fromPolishNip(new PolishVat('2234567895'), 'A01')->compact())->toBe('PL61A012234567895');
});

it('keeps SM within the San Marino COE and excludes the ISS layout', function (): void {
    $coe = new Coe('SM00123');
    $ci = Ci::fromSanMarinoCoe($coe, 'A01');
    expect($ci->compact())->toBe('SM03A01000000000SM00123')
        ->and($ci->toSanMarinoCoe())->toEqual($coe)
        ->and((new Ci('SM48A010000000000000123'))->toSanMarinoCoe())->toBeNull();
});

it('handles Spanish NIF including NIE and checks its control', function (): void {
    foreach (['00000000T' => '75', 'B12345674' => '11', 'X0000000T' => '45'] as $number => $check) {
        $nif = new SpanishVat($number);
        $ci = Ci::fromSpanishNif($nif, 'A01');
        expect($ci->compact())->toBe('ES'.$check.'A01'.$number)
            ->and($ci->toSpanishNif())->toEqual($nif);
    }
    expect((new Ci('ES54A0112345678A'))->toSpanishNif())->toBeNull();
});

it('requires Bulgarian type 1 and a nine-digit EIK', function (): void {
    $eik = new BulgarianVat('123400008');
    $ci = Ci::fromBulgarianEik($eik, 'A01');
    expect($ci?->compact())->toBe('BG19A011123400008')
        ->and($ci?->toBulgarianEik())->toEqual($eik)
        ->and(Ci::fromBulgarianEik(new BulgarianVat('0000000000'), 'A01'))->toBeNull()
        ->and((new Ci('BG71A012123400008'))->toBulgarianEik())->toBeNull()
        ->and((new Ci('BG49A0111234000080'))->toBulgarianEik())->toBeNull()
        ->and((new Ci('BG46A011123400007'))->toBulgarianEik())->toBeNull();
});

it('preserves the Danish PSP code separately from CVR and the Hungarian tax discriminator', function (): void {
    $cvr = new DanishVat('01234560');
    $dk = Ci::fromDanishCvr($cvr, '0001', 'A01');
    $tax = new HungarianVat('12345009');
    $hu = Ci::fromHungarianTaxNumber($tax, '001');
    expect($dk->compact())->toBe('DK22A01000101234560')
        ->and($dk->toDanishCvr())->toEqual($cvr)
        ->and((new Ci('DK65A01000101234562'))->toDanishCvr())->toBeNull()
        ->and($hu->compact())->toBe('HU41001A12345009')
        ->and($hu->toHungarianTaxNumber())->toEqual($tax)
        ->and((new Ci('HU23A01E12345009'))->toHungarianTaxNumber())->toBeNull()
        ->and((new Ci('HU68A01A12345008'))->toHungarianTaxNumber())->toBeNull();
});

it('retains Norwegian and Swedish organisation numbers without their display punctuation', function (): void {
    $no = new Organisasjonsnummer('123456785');
    $se = new Orgnr('552345-6787');
    $norwegian = Ci::fromNorwegianOrganisationNumber($no);
    $swedish = Ci::fromSwedishOrganisationNumber($se, 'A01');
    expect($norwegian->compact())->toBe('NO38ZZZ123456785')
        ->and($norwegian->toNorwegianOrganisationNumber())->toEqual($no)
        ->and((new Ci('NO27A01123456789'))->toNorwegianOrganisationNumber())->toBeNull()
        ->and($swedish->compact())->toBe('SE17A015523456787')
        ->and($swedish->toSwedishOrganisationNumber())->toEqual($se)
        ->and((new Ci('SE45A010101010007'))->toSwedishOrganisationNumber())->toBeNull();
});

it('keeps Romanian CNP and CUI separate and revalidates the personal reference date', function (): void {
    $now = new DateTimeImmutable('2025-01-01 UTC');
    $cnp = new Cnp('5000101470013', $now);
    $ci = Ci::fromRomanianCnp($cnp);
    expect($ci->compact())->toBe('RO73ZZZ5000101470013')
        ->and($ci->toRomanianCnp($now)?->compact())->toBe($cnp->compact())
        ->and($ci->toRomanianCnp(new DateTimeImmutable('1999-12-31 UTC')))->toBeNull()
        ->and($ci->toRomanianCui())->toBeNull()
        ->and((new Ci('RO46ZZZ5000101470014'))->toRomanianCnp($now))->toBeNull()
        ->and((new Ci('RO93A011234565-'))->toRomanianCui())->toBeNull()
        ->and((new Ci('RO70A01RO1234565'))->toRomanianCui())->toBeNull();
    foreach (['19' => '46', '1234565' => '93', '1234567897' => '25'] as $value => $check) {
        $cui = new RomanianVat((string) $value);
        $legal = Ci::fromRomanianCui($cui);
        expect($legal->compact())->toBe('RO'.$check.'ZZZ'.$value)
            ->and($legal->toRomanianCui())->toEqual($cui)
            ->and($legal->toRomanianCnp($now))->toBeNull();
    }
    expect($ci->__debugInfo())->toBe([])
        ->and(json_encode($ci))->toBe('"RO73ZZZ5000101470013"')
        ->and(unserialize(serialize($ci))->compact())->toBe($ci->compact());
});

it('constructs the UK participant code from only the first four BIC characters', function (): void {
    $bic = new Bic('ABCDIT0S001');
    expect(Ci::fromUkBic($bic, '000000', '', 'A01')->compact())->toBe('GB91A01SDDABCD000000')
        ->and(Ci::fromUkBic(new Bic('ABCDGB0S'), '000000', 'XY0', 'A01')->compact())->toBe('GB69A01SDDABCD000000XY0')
        ->and(Ci::fromUkBic($bic, '000123', 'ABCDE1234567890', 'A01')->compact())->toBe('GB76A01SDDABCD000123ABCDE1234567890');
});

it('rejects invalid explicit fields before normalisation could shift their boundaries', function (): void {
    $nif = new SpanishVat('00000000T');
    foreach (['', '01', 'ABC1', ' A1', 'A 01', "AB\n", 'Ω0', 'A//'] as $code) {
        expect(fn () => Ci::fromSpanishNif($nif, $code))->toThrow(InvalidArgumentException::class);
    }
    $bic = new Bic('ABCDIT0S001');
    expect(fn () => Ci::fromDutchKvk(new Kvk('01234567'), 'A001', 'ZZZ'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Ci::fromDanishCvr(new DanishVat('01234560'), '00 01', 'ZZZ'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Ci::fromMalteseIdentityCard(new IdentityCard('123M'), 'A?1'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Ci::fromUkBic($bic, '12345', '6', 'ZZZ'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Ci::fromUkBic($bic, '000000', '1234567890123456', 'ZZZ'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => Ci::fromUkBic($bic, '000000', 'A.', 'ZZZ'))->toThrow(InvalidArgumentException::class);
});

it('compares the country and exact national field independently of the business code', function (): void {
    $ci = new Ci('fi09 zzz 01234562');
    $other = Ci::fromFinnishBusinessId(new Ytunnus('01234562'), 'A01');
    expect($ci->sameCreditorIdentifier($other))->toBeTrue()
        ->and($other->sameCreditorIdentifier($ci))->toBeTrue()
        ->and($ci->sameCreditorIdentifier(Ci::fromFinnishBusinessId(new Ytunnus('01234562'), 'A?1')))->toBeTrue()
        ->and($ci->sameCreditorIdentifier(new Ci('MD58A0101234562')))->toBeFalse()
        ->and($ci->sameCreditorIdentifier(new Ci('FI09A010123456-2')))->toBeFalse()
        ->and($ci->compact())->toBe('FI09ZZZ01234562')
        ->and($other->compact())->toBe('FI09A0101234562');
});

it('never promotes an unrelated issuer based on an identical national field', function (): void {
    // MD is accepted at scheme level. These synthetic payloads imply no Moldovan convention.
    $now = new DateTimeImmutable('2025-01-01 UTC');
    expect((new Ci('MD29A010123000057'))->toBelgianEnterpriseNumber())->toBeNull()
        ->and((new Ci('MD71A0100012345678'))->toCroatianOib())->toBeNull()
        ->and((new Ci('MD57A01EE00000123456'))->toEstonianRegistryCode())->toBeNull()
        ->and((new Ci('MD66A01EE50001010017'))->toEstonianPersonalCode($now))->toBeNull()
        ->and((new Ci('MD83A01AAAAAA00A01H501Z'))->toItalianCodiceFiscale($now))->toBeNull()
        ->and((new Ci('MD50SED00000ABCDIT0S001'))->toItalianSedaBic())->toBeNull()
        ->and((new Ci('MD61A0151000000001'))->toLatvianEnterpriseNumber())->toBeNull()
        ->and((new Ci('MD71A01000000123M'))->toMalteseIdentityCard())->toBeNull()
        ->and((new Ci('MD84A01000000000SM00123'))->toSanMarinoCoe())->toBeNull()
        ->and((new Ci('MD44A0112345679'))->toSlovenianTaxNumber())->toBeNull()
        ->and((new Ci('MD48A0100000000T'))->toSpanishNif())->toBeNull()
        ->and((new Ci('MD26A011123400008'))->toBulgarianEik())->toBeNull()
        ->and((new Ci('MD59A01000101234560'))->toDanishCvr())->toBeNull()
        ->and((new Ci('MD47001A12345009'))->toHungarianTaxNumber())->toBeNull()
        ->and((new Ci('MD80ZZZ123456785'))->toNorwegianOrganisationNumber())->toBeNull()
        ->and((new Ci('MD54ZZZ5000101470013'))->toRomanianCnp($now))->toBeNull()
        ->and((new Ci('MD74ZZZ1234565'))->toRomanianCui())->toBeNull()
        ->and((new Ci('MD74A015523456787'))->toSwedishOrganisationNumber())->toBeNull();
});
