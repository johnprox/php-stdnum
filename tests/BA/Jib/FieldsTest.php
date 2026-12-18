<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BA\Jib;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;

it('reads only common unit fields of overlapping JIB series', function (): void {
    // FBiH 39/02 arts. 11, 14 and 69/17 as amended arts. 7, 10.
    // RS 4/13 arts. 11, 13–14 and 31/21 arts. 14, 16–17. Synthetic.
    foreach (['42', '43', '44', '45', '48'] as $series) {
        $number = Jib::parse($series.'00123450078');
        expect($number->registrationSeries())->toBe($series)
            ->and($number->unitCode())->toBe('007')
            ->and($number->sequenceNumber())->toBe($series === '45' ? '001234' : null)
            ->and($number->countryCode())->toBeNull()
            ->and($number->checkDigit())->toBe('8');
    }
    $main = Jib::fake(seed: 42);
    $district = Jib::parse('4600123450078');
    expect($main->registrationSeries())->toBe('42')
        ->and($main->unitCode())->toBe('000')
        ->and($district->registrationSeries())->toBe('46')
        ->and($district->unitCode())->toBeNull()
        ->and($district->sequenceNumber())->toBeNull()
        ->and($district->countryCode())->toBeNull()
        ->and($district->checkDigit())->toBeNull();
});

it('distinguishes fixed zero fields from actual unit codes on special JIB layouts', function (): void {
    // RS 4/13 arts. 12, 15–18 (including the historical 498) and
    // RS 31/21 arts. 15, 18–20. Position nine can be part of the sequence.
    foreach ([
        ['4940012349990', '494', '001234', '999', '0'],
        ['4940012340001', '494', '001234', '000', '1'],
        ['4950000010002', '495', '000001', null, '2'],
        ['4960000120003', '496', '000012', null, '3'],
        ['4970001230004', '497', '000123', null, '4'],
        ['4980123490075', '498', '01234', '007', '5'],
    ] as [$text, $series, $sequence, $unit, $check]) {
        $number = Jib::parse($text);
        expect($number->registrationSeries())->toBe($series)
            ->and($number->unitCode())->toBe($unit)
            ->and($number->sequenceNumber())->toBe($sequence)
            ->and($number->countryCode())->toBeNull()
            ->and($number->checkDigit())->toBe($check);
    }
});

it('distinguishes the two country fields on Federation JIBs without mapping their codes', function (): void {
    // FBiH arts. 8–9. The country digits occur at 6–8 or 4–6.
    foreach (['61', '62', '63'] as $series) {
        $number = Jib::parse($series.'12300400009');
        expect($number->registrationSeries())->toBe($series)
            ->and($number->countryCode())->toBe('004')
            ->and($number->checkDigit())->toBe('9')
            ->and($number->unitCode())->toBeNull()
            ->and($number->sequenceNumber())->toBeNull();
    }
    foreach (['500', '501', '502', '503', '504'] as $series) {
        $number = Jib::parse($series.'0091234508');
        expect($number->registrationSeries())->toBe($series)
            ->and($number->countryCode())->toBe('009')
            ->and($number->checkDigit())->toBe('8')
            ->and($number->unitCode())->toBeNull()
            ->and($number->sequenceNumber())->toBeNull();
    }
});

it('leaves unqualified JIB layouts valid and opaque', function (): void {
    // Unknown, date-shaped or outside a specified fixed-zero layout.
    foreach ([
        '0000000000000', '0199999099901', '4100123450078', '4700123450078',
        '4930012340001', '4950012340011', '4960012340101', '4970012341001',
        '4990012340001', '5000091234518', '5050091234508', '6012300400009',
        '6112300410009', '6212300401009', '6312300400109', '6112300400019',
        '6412300400009',
    ] as $text) {
        $number = Jib::parse($text);
        expect($number->registrationSeries())->toBeNull()
            ->and($number->unitCode())->toBeNull()
            ->and($number->countryCode())->toBeNull()
            ->and($number->sequenceNumber())->toBeNull()
            ->and($number->checkDigit())->toBeNull();
    }
    $number = unserialize(serialize(Jib::parse('4200123450078')));
    expect($number)->toBeInstanceOf(SemanticExtractor::class)
        ->and($number->unitCode())->toBe('007')
        ->and($number->__debugInfo())->toBe([])
        ->and(json_encode($number))->toBe('"4200123450078"')
        ->and(Jib::check('420012345007'))->toBe(GenericInvalidReason::InvalidLength);
});
