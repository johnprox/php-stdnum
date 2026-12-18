<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AZ\Voen;
use Stdnum\DE\LeitwegId;
use Stdnum\ES\Cups;
use Stdnum\ES\CupsProfile;
use Stdnum\EU\Banknote;
use Stdnum\EU\Oss;
use Stdnum\GB\CompanyNumber;
use Stdnum\IN\Cin;
use Stdnum\KR\Brn;
use Stdnum\PY\Ruc;
use Stdnum\RO\Onrc;
use Stdnum\SK\Ico;
use Stdnum\US\Ein;
use Stdnum\VN\Mst;
use Stdnum\ZA\EnterpriseRegistrationNumber;

it('identifies only the 6 or 7 immediately following the EIN prefix', function (): void {
    expect(method_exists(Ein::class, 'usesSixOrSevenMillionSeries'))->toBeTrue();
    foreach (range(0, 9) as $first) {
        $ein = Ein::parse('67-'.$first.'000067');
        expect($ein->usesSixOrSevenMillionSeries())->toBe(in_array($first, [6, 7], true))
            ->and($ein->serialNumber() === $first.'000067')->toBeTrue();
    }
});

it('preserves prefixed and numeric Companies House layouts without inferring legal form', function (): void {
    expect(method_exists(CompanyNumber::class, 'registerPrefix'))->toBeTrue();
    foreach ([['12345', null], ['R0000001', 'R0'], ['R0123456', 'R0'], ['R1234567', 'R'], ['SC00001Z', 'SC'], ['ZZABC001', 'ZZ'], ['NILLP001', 'NILLP'], ['nillpabc', 'NILLP'], ['RA000006', 'RA']] as [$input, $prefix]) {
        $number = CompanyNumber::parse($input);
        expect($number->registerPrefix())->toBe($prefix)
            ->and(CompanyNumber::parse($number->compact())->registerPrefix())->toBe($prefix);
    }
});

it('reports a registrar jurisdiction for PN and TZ', function (): void {
    expect(method_exists(Cin::class, 'registrarCode'))->toBeTrue();
    foreach (['PN', 'TZ', 'MH'] as $jurisdiction) {
        expect(Cin::parse('U00001'.$jurisdiction.'2020PLC000001')->registrarCode())->toBe($jurisdiction);
    }
});

it('does not label the pre-transition allocation blocks as years', function (): void {
    expect(method_exists(EnterpriseRegistrationNumber::class, 'registrationYearDigits'))->toBeTrue();
    foreach (['', 'CK'] as $marker) {
        foreach (['00', '01', '11', '12', '50', '51', '61', '99'] as $code) {
            $number = EnterpriseRegistrationNumber::parse($marker.$code.'/00001/06');
            expect($number->registrationYearDigits())->toBe((int) $code < 51 ? null : $code)
                ->and($number->sequenceNumber())->toBe('00001');
        }
    }
    expect(EnterpriseRegistrationNumber::parse('2001/000001/06')->registrationYearDigits())->toBe('2001');
});

it('keeps the Annex I five and six place serials distinct', function (): void {
    expect(method_exists(Oss::class, 'serialNumber'))->toBeTrue();
    foreach (['EU' => '00001', 'IM' => '000002', 'IN' => '000003'] as $scheme => $serial) {
        $id = Oss::parse($scheme.'040'.$serial.'4');
        expect($id->serialNumber())->toBe($serial)->and($id->checkDigit())->toBe('4');
    }
});

it('reads the electricity extension only where its syntax fits', function (): void {
    expect(method_exists(Cups::class, 'pointIndex'))->toBeTrue();
    foreach (['', '7Z', '0F', '1V', 'AZ'] as $tail) {
        $value = Cups::parse('ES0000000000000000AA'.$tail);
        $applies = in_array($tail, ['7Z', '0F'], true);
        expect($value->pointIndex())->toBe($applies ? $tail[0] : null)
            ->and($value->roleCode())->toBe($applies ? $tail[1] : null);
    }
});

it('preserves electricity positions in either CUPS profile after restoration', function (): void {
    // All-zero supply digits give residue 0, hence TT in P.O. 10.8.
    foreach (str_split('FPRCXYZ') as $role) {
        foreach (CupsProfile::cases() as $profile) {
            $id = Cups::parse('es 0000 0000 0000 0000 tt 0 '.strtolower($role), $profile);
            $copy = unserialize(serialize($id));
            expect($copy->pointIndex())->toBe('0')->and($copy->roleCode())->toBe($role);
        }
    }
});

it('retains the four optional KoSIT elements including both municipal widths', function (): void {
    expect(method_exists(LeitwegId::class, 'regionOrFederalCode'))->toBeTrue();
    // v2 table 1 and §2.2.2-4, independent 98 minus the decimal remainder.
    foreach ([
        ['99-92', null, null, null, null],
        ['997-17', '7', null, null, null],
        ['99661-WEBSERVICEOZG-28', '6', null, null, null],
        ['99661003-92', '6', null, null, null],
        ['996610004-19', '6', null, null, null],
        ['996610004003-47', '6', null, null, null],
        ['01002-02', '0', '02', null, null],
        ['01002003-22', '0', '02', null, '003'],
        ['010020004-95', '0', '02', '0004', null],
        ['010020004003-96', '0', '02', '0004', '003'],
    ] as [$input, $region, $district, $association, $municipality]) {
        $id = LeitwegId::parse($input);
        expect($id->checkDigits())->toBe(substr($input, -2))
            ->and($id->regionOrFederalCode())->toBe($region)->and($id->districtCode())->toBe($district)
            ->and($id->municipalAssociationCode())->toBe($association)->and($id->municipalityCode())->toBe($municipality);
    }
});

it('distinguishes supplied Paraguayan verification from canonical identity', function (): void {
    expect(method_exists(Ruc::class, 'suppliedCheckDigit'))->toBeTrue();
    $value = Ruc::parse('12C-0');
    expect($value->suppliedCheckDigit())->toBe('0')
        ->and(unserialize(serialize($value))->suppliedCheckDigit())->toBe('0')
        ->and(Ruc::parse((string) $value)->suppliedCheckDigit())->toBeNull()
        ->and(Ruc::parse(json_decode(json_encode($value)))->suppliedCheckDigit())->toBeNull();
});

it('preserves both NTS fields across compact and formatted BRNs', function (): void {
    // NTS ten positions. Synthetic controls give 4 and 1 respectively.
    foreach ([['101-01-00014', '101', '4'], ['999-85-00901', '999', '1']] as [$input, $prefix, $control]) {
        foreach ([$input, str_replace('-', '', $input)] as $spelling) {
            $number = Brn::parse($spelling);
            expect($number->prefix() === $prefix)->toBeTrue()
                ->and($number->checkDigit() === $control)->toBeTrue();
        }
    }
});

it('splits the ordinary IČO base before its separate unit reference', function (): void {
    // Financial Statements Register glossary and Slovak financial administration.
    foreach (['000012', '00000012', '00 000 012', '000000120003'] as $input) {
        $number = Ico::parse($input);
        expect($number->sequenceNumber())->toBe('0000001')
            ->and($number->checkDigit())->toBe('2')
            ->and($number->unitReference())->toBe(strlen($input) === 12 ? '0003' : null);
    }
});

it('limits supplied checks to the editions which carry the field', function (): void {
    expect(method_exists(Voen::class, 'checkDigit'))->toBeTrue();
    expect(Voen::parse('123456789')->checkDigit())->toBeNull()
        ->and(Onrc::parse('J01/00019/91')->checkDigit())->toBeNull()
        ->and(Onrc::parse('C2024000001006')->checkDigit())->toBe('6')
        ->and(Mst::parse('0200000097-004')->checkDigit())->toBe('7')
        ->and(Mst::parse('020000009704')->checkDigit())->toBeNull()
        ->and(Banknote::parse('S00000004795')->checkDigit())->toBe('5');
});
