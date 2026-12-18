<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AE\EmiratesId;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\GenericInvalidReason;
use Stdnum\SV\Nit;
use Stdnum\UA\Rntrc;
use Stdnum\ZA\EnterpriseRegistrationNumber;

it('preserves supported year widths and sequences in both CIPC layouts without converting archives', function (): void {
    // Notice 1762, Schedule §§2–4, synthetic sequences including leading zeroes.
    foreach ([
        ['2005-000042-06', '2005', '000042', '06'],
        ['000000000099', '0000', '000000', '99'],
        ['99/00042/07', '99', '00042', '07'],
        ['ck01/12345/23', null, '12345', '23'],
    ] as [$value, $year, $sequence, $type]) {
        $number = EnterpriseRegistrationNumber::parse($value);
        expect($number->registrationYearDigits())->toBe($year)
            ->and($number->sequenceNumber())->toBe($sequence)
            ->and($number->typeCode())->toBe($type);
    }
    expect(EnterpriseRegistrationNumber::check('1999/123456-07'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('limits the Emirates ID diagram reading to the illustrated country field', function (): void {
    // Historical 3-4-7-1 diagram, deliberately unusable year positions.
    $id = EmiratesId::parse('784-0000-0000042-0');
    expect($id->yearCode())->toBe('0000')
        ->and(EmiratesId::parse('784190012345678')->yearCode())->toBe('1900')
        ->and(EmiratesId::parse('000190012345678')->yearCode())->toBeNull()
        ->and(EmiratesId::parse('000194500000000')->checkDigit())->toBeNull()
        ->and(EmiratesId::parse('000194500000000')->serialNumber())->toBeNull()
        ->and($id)->not->toBeInstanceOf(EncodesBirthDate::class);
});

it('reads the Ukrainian register sequences without interpreting them as a date or sex', function (): void {
    // State Tax Service, Order 822 §XIII XXXXXNNNNK, invented sequences.
    $number = Rntrc::parse('0004200079');
    expect($number->birthDayRegistrationCode())->toBe('00042')
        ->and($number->accountCardSequence())->toBe('0007')
        ->and($number)->not->toBeInstanceOf(EncodesBirthDate::class)
        ->and($number)->not->toBeInstanceOf(EncodesSex::class);
});

it('reports only the Salvadoran NIT filing components on the separately assigned spelling', function (): void {
    // SSF NPB4-12 Annex 5 items 003–005. Even an impossible date field can parse.
    $nit = Nit::parse('0614-000000-004-7');
    expect($nit->placeCode())->toBe('0614')
        ->and($nit->dateCode())->toBe('000000')
        ->and(Nit::parse('0614-290204-137-0')->dateCode())->toBe('290204')
        ->and($nit->sequenceNumber())->toBe('004')
        ->and($nit)->not->toBeInstanceOf(EncodesBirthDate::class)
        ->and(Nit::check('000000000'))->toBe(GenericInvalidReason::InvalidLength);
});
