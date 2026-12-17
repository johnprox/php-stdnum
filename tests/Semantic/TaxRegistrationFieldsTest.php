<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AL\Nipt;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\GH\OrganisationalTin;
use Stdnum\SN\Ninea;
use Stdnum\TR\Vkn;

it('keeps NIPT issue codes without inventing a district or calendar date', function (): void {
    // Albania's jurisdiction TIN sheet, §II. The first is its structural
    // illustration with a day field of 45. Others are synthetic boundaries.
    foreach ([
        ['J12345678N', 'J1', 1991, '23', '45', '678', 'N'],
        ['J01301009A', 'J0', 1990, '13', '01', '009', 'A'],
        ['J92602108Z', 'J9', 1999, '26', '02', '108', 'Z'],
        ['K00000000B', 'K0', 2000, '00', '00', '000', 'B'],
        ['K92530010R', 'K9', 2009, '25', '30', '010', 'R'],
        ['L11301001C', 'L1', null, '13', '01', '001', 'C'],
        ['A99999999D', 'A9', null, '99', '99', '999', 'D'],
    ] as [$input, $code, $year, $month, $day, $order, $letter]) {
        $number = Nipt::parse($input);
        expect($number->getIssueYearCode())->toBe($code)
            ->and($number->getIssueYear())->toBe($year)
            ->and($number->getMonthCode())->toBe($month)
            ->and($number->getDayCode())->toBe($day)
            ->and($number->getOrderCode())->toBe($order)
            ->and($number->getControlLetter())->toBe($letter);
    }
    expect(Nipt::fake(seed: 42)->getIssueYear())->toBe(2001)
        ->and(Nipt::check('j12345678N'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('preserves the VKN alpha group and sequence as separate digit strings', function (): void {
    // Türkiye's jurisdiction TIN sheet, §II. Official illustration, then
    // synthetic boundaries, with supplied checks independent of allocation.
    foreach ([
        ['1230005284', '123', '000528', '4'],
        ['0010000070', '001', '000007', '0'],
        ['9999876543', '999', '987654', '3'],
    ] as [$input, $group, $sequence, $check]) {
        $number = Vkn::parse($input);
        expect($number->getAlphaGroupCode())->toBe($group)
            ->and($number->getSequenceNumber())->toBe($sequence)
            ->and($number->getCheckDigit())->toBe($check);
    }
    expect(Vkn::check('0000000070'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('reads the organisational GRA TIN series without treating every prefix as a holder class', function (): void {
    // Ghana's jurisdiction sheet §II and statistical service J1. Synthetic
    // endings exercise the four series, V02 and an unqualified subseries.
    foreach (['c00' => 'C', 'G00' => 'G', 'q00' => 'Q', 'V00' => 'V', 'v02' => 'V', 'qAZ' => 'Q'] as $prefix => $series) {
        expect(OrganisationalTin::parse($prefix.'00000123')->getSeriesCode())->toBe($series);
    }
    expect(OrganisationalTin::check('P0000000123'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(OrganisationalTin::fake(seed: 42)->getSeriesCode())->toBe('C');
});

it('distinguishes the Senegalese NINEA editions without padding the older spelling', function (): void {
    // Articles 8 of decrees 95-364 and 2012-886. The key stays rightmost.
    foreach (['1234000', '0000019'] as $legacy) {
        $old = Ninea::parse($legacy);
        $modern = Ninea::parse('00'.$legacy);
        expect($old->hasModernLayout())->toBeFalse()
            ->and($old->getCheckDigit())->toBe($legacy[6])
            ->and($modern->hasModernLayout())->toBeTrue()
            ->and($modern->getCheckDigit())->toBe($legacy[6])
            ->and($old->compact())->not->toBe($modern->compact());
    }
    expect(Ninea::check('00000000'))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Ninea::fake(seed: 42)->hasModernLayout())->toBeTrue();
});

it('keeps tax registration readings opt-in on restored values', function (): void {
    foreach ([Nipt::class, Vkn::class, OrganisationalTin::class, Ninea::class] as $class) {
        $number = $class::fake(seed: 42);
        $copy = unserialize(serialize($number));
        expect($copy)->toBeInstanceOf(SemanticExtractor::class)
            ->and($copy->compact())->toBe($number->compact())
            ->and($copy->__debugInfo())->toBe([])
            ->and(json_encode($copy))->toBe('"'.$number->compact().'"');
    }
});
