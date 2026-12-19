<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AE\EmiratesId;
use Stdnum\BE\Bis;
use Stdnum\IS\Kennitala;
use Stdnum\LK\Nic;
use Stdnum\MX\Curp;
use Stdnum\NO\DNummer;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\Tests\PL\Pesel\TestVectors;
use Stdnum\TH\Moa;
use Stdnum\TH\MoaVariant;
use Stdnum\TH\Pin;
use Stdnum\ZA\Tin;

it('separates the seven ICP serial positions from both neighbours', function (): void {
    $id = EmiratesId::parse('784-1983-0246815-7');
    expect($id->serialNumber() === '0246815')->toBeTrue()
        ->and($id->checkDigit() === '7')->toBeTrue();
    $other = EmiratesId::parse('783-1983-0246815-7');
    expect($other->serialNumber())->toBeNull()->and($other->checkDigit())->toBeNull();
});

it('preserves adjacent administrative digits with distinct synthetic boundaries', function (): void {
    // Registers Iceland position 10, ICTA yy/ddd/nnn/c/A, Skatteetaten positions 7–9.
    expect(Kennitala::parse('120387-4569')->centuryCode() === '9')->toBeTrue()
        ->and(Nic::parse('731420569V')->birthYearDigits() === '73')->toBeTrue()
        ->and(DNummer::parse('52038702580')->individualNumber() === '025')->toBeTrue();
    // BORA slide 4, then SARS Appendix D (doubled alternate digits give a sum of 38).
    $pin = Pin::parse('1023456789017');
    expect($pin->groupCode() === '56')->toBeTrue()
        ->and($pin->sequenceNumber() === '78901')->toBeTrue()
        ->and($pin->checkDigit() === '7')->toBeTrue()
        ->and(Tin::parse('0123456782')->checkDigit() === '2')->toBeTrue();
});

it('distinguishes a Thai class from a year digit and a positive ordinal from the control', function (): void {
    // DBD notices §2. The old ordinal occupies positions 9–12, excluding the control.
    foreach (['0 10 4 554 70001 9', '0 10 4 564 70000 9', '0 10 4 564 80000 9'] as $value) {
        $id = Moa::parse($value);
        expect($id->variant())->toBe(MoaVariant::Modern)
            ->and($id->classCode())->toBe('4')
            ->and($id->checkDigit())->toBe('9');
    }
    foreach (['0 10 4 564 70001 9', '0 10 4 564 81000 9'] as $value) {
        $id = Moa::parse($value);
        expect($id->variant())->toBeNull()->and($id->classCode())->toBeNull();
    }
});

it('compares a birth date before the birthday without imposing an age bound', function (): void {
    $birth = new DateTimeImmutable('2000-02-29 UTC');
    $before = $birth->modify('-1 day');
    $value = Pesel::parse(TestVectors::LEAP_2000_FEB29, $birth);
    expect((new PersonalRequirements($before, birthDate: $birth))->failure($value))->toBeNull()
        ->and((new PersonalRequirements($before, birthDate: $before))->failure($value))->toBe(RequirementFailure::Mismatch)
        ->and((new PersonalRequirements($before, minAge: 0, birthDate: $birth))->failure($value))->toBe(RequirementFailure::Unavailable);
});

it('keeps every Belgian candidate and the bounded CURP date at UTC midnight', function (): void {
    $zone = date_default_timezone_get();
    try {
        date_default_timezone_set('Asia/Kathmandu');
        $at = new DateTimeImmutable('2026-03-14 UTC');
        // BIS month +40. Controls use 97 minus the remainder with and without a leading 2.
        foreach (['01451202379' => ['2001-05-12'], '84422931795' => ['1884-02-29', '1984-02-29']] as $text => $dates) {
            $id = Bis::parse((string) $text, $at);
            $candidates = $id->birthDateCandidates();
            expect(count($candidates))->toBe(count($dates));
            foreach ($candidates as $date) {
                expect($date->format('H:i:s e'))->toBe('00:00:00 UTC')
                    ->and(in_array($date->format('Y-m-d'), $dates, true))->toBeTrue();
            }
            expect((new PersonalRequirements($at, minAge: 18))->failure($id))->toBeNull()
                ->and((new PersonalRequirements($at, maxAge: 18))->failure($id))->toBe(RequirementFailure::Mismatch)
                ->and((new PersonalRequirements($at, birthDate: new DateTimeImmutable($dates[0])))->failure($id))
                ->toBe(count($dates) === 1 ? null : RequirementFailure::Unavailable);
        }
        expect(Curp::parse('VERL050315HDFLCNA9', $at)->encodedBirthDate()?->format('H:i:s e'))->toBe('00:00:00 UTC');
    } finally {
        date_default_timezone_set($zone);
    }
});
