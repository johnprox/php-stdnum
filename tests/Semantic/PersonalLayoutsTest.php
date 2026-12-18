<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AR\Dni;
use Stdnum\CA\Sin;
use Stdnum\CN\Ric;
use Stdnum\CO\Nuip;
use Stdnum\IS\Kennitala;
use Stdnum\LK\Nic;
use Stdnum\LT\AsmensKodas;
use Stdnum\LV\PersonasKods;
use Stdnum\MZ\Bi;
use Stdnum\PK\Cnic;
use Stdnum\SE\Samordningsnummer;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;

it('reads the kennitala check only in the entity day band', function (): void {
    // Registers Iceland weights 3, 2, 7, 6, 5, 4, 3, 2 give sums 20, 22
    // and 29. The personal example also satisfies the old control (8 + 3).
    expect(method_exists(Kennitala::class, 'checkDigit'))->toBeTrue();
    foreach ([
        ['410100-0029', '2'], ['4101000109', '0'], ['7101000049', '4'],
        ['0101000039', null], ['0101000099', null], ['4001000009', null], ['7201000009', null],
    ] as [$text, $check]) {
        $number = Kennitala::parse($text);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->checkDigit() === $check)->toBeTrue();
        }
    }
});

it('reads only the documented days in the ICTA ten-place card layout', function (): void {
    expect(method_exists(Nic::class, 'encodedSex'))->toBeTrue();
    // The discussion paper distinguishes today's NICN from two proposals.
    foreach ([0, 1, 366, 367, 500, 501, 866, 867, 999] as $day) {
        $number = Nic::parse(sprintf('01%03d0058x', $day));
        $expected = match ($day) {
            1, 366 => EncodedSex::Male,
            501, 866 => EncodedSex::Female,
            default => null,
        };
        expect($number instanceof Stdnum\Contract\EncodesSex)->toBeTrue()
            ->and($number->encodedSex() === $expected)->toBeTrue();
    }
    $smart = Nic::parse('200150100058');
    $policy = new PersonalRequirements(new DateTimeImmutable('2026-03-14'), sex: EncodedSex::Female);
    expect($policy->failure($smart))->toBe(RequirementFailure::Unavailable)
        ->and($smart->encodedSex())->toBeNull()->and($smart->birthYearDigits())->toBeNull()
        ->and($smart->dayCode())->toBeNull()->and($smart->serialNumber())->toBeNull()
        ->and($smart->checkDigit())->toBeNull()->and($smart->voterCode())->toBeNull();
});

it('limits the CNIC terminal marker to the FBR list and preserves zero', function (): void {
    expect(method_exists(Cnic::class, 'encodedSex'))->toBeTrue();
    $policy = new PersonalRequirements(new DateTimeImmutable('2026-03-14'), sex: EncodedSex::Male);
    foreach (range(0, 9) as $last) {
        $number = Cnic::parse('000010000002'.$last);
        expect($number->localityCode() === '00001')->toBeTrue()
            ->and($number->familyNumber() === '0000002')->toBeTrue()
            ->and($policy->failure($number))->toBe(match ($last) {
                0 => RequirementFailure::Unavailable,
                2, 4, 6, 8 => RequirementFailure::Mismatch,
                default => null,
            });
    }
});

it('reads Swedish statutory even parity on the all-zero individual number', function (): void {
    expect(method_exists(Samordningsnummer::class, 'encodedSex'))->toBeTrue();
    expect(Samordningsnummer::parse('198803800005')->encodedSex() === EncodedSex::Female)->toBeTrue();
});

it('leaves decimal NUIP prefixes without an office and reads the lettered layout', function (): void {
    expect(method_exists(Nuip::class, 'registrationOfficeCode'))->toBeTrue();
    foreach (['0123456789', '1123456789'] as $value) {
        $nuip = Nuip::parse($value);
        expect($nuip->registrationOfficeCode())->toBeNull()->and($nuip->sequenceNumber())->toBeNull();
    }
    $lettered = Nuip::parse('A1A0000001');
    expect($lettered->registrationOfficeCode() === 'A1A')->toBeTrue()->and($lettered->sequenceNumber() === '0000001')->toBeTrue();
});

it('keeps undated Mozambique card fields positional', function (): void {
    expect(method_exists(Bi::class, 'provinceCode'))->toBeTrue();
    $id = Bi::parse('010200000003A');
    expect($id->provinceCode() === '01')->toBeTrue()
        ->and($id->districtCode() === '02')->toBeTrue()
        ->and(Bi::parse('1234567')->provinceCode())->toBeNull()
        ->and(Bi::parse('123456789B')->districtCode())->toBeNull();
});

it('identifies only the Canadian administrative series marker', function (): void {
    expect(method_exists(Sin::class, 'usesTemporarySeries'))->toBeTrue();
    // Synthetic Luhn controls for 9 and 2 at position 1.
    expect(Sin::parse('900000001')->usesTemporarySeries())->toBeTrue()
        ->and(Sin::parse('200000008')->usesTemporarySeries())->toBeFalse();
});

it('separates the PPS control letter and optional extension without classifying the holder', function (): void {
    // A zero body gives W. Legacy W contributes zero, A contributes nine (I).
    foreach (['' => 'W', 'W' => 'W', 'A' => 'I'] as $suffix => $check) {
        $number = Stdnum\IE\Pps::parse('0000000'.$check.$suffix);
        expect(method_exists($number, 'extensionLetter'))->toBeTrue()
            ->and($number->checkLetter())->toBe($check)
            ->and($number->extensionLetter())->toBe($suffix === '' ? null : $suffix);
    }
});

it('compares only a supplied RENAPER field 10 letter on a small matrícula', function (): void {
    // All-zero synthetic registration. The annex assigns F or M to the prefix.
    $policy = new PersonalRequirements(new DateTimeImmutable('2026-03-14'), sex: EncodedSex::Female);
    foreach (['F' => null, 'M' => RequirementFailure::Mismatch, '' => RequirementFailure::Unavailable] as $letter => $expected) {
        $number = Dni::parse($letter.'0.000.000');
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($policy->failure($copy))->toBe($expected);
        }
    }
});

it('preserves the conventional Baltic century arithmetic for a 00 year suffix', function (): void {
    // RST 1185-91 §2.1 and Latvia transitional provision 4 name centuries.
    // The start years here reflect the existing parser convention. Use
    // January 1, artificial 000 sequences and independently weighted controls.
    foreach (['10001010002', '20001010003', '30001010004', '40001010005', '50001010006', '60001010007'] as $i => $input) {
        $year = 1800 + 100 * intdiv($i, 2);
        expect(AsmensKodas::parse($input)->encodedBirthDate()?->format('Y-m-d') === $year.'-01-01')->toBeTrue();
    }
    foreach (['01010000000', '01010010005', '01010020000'] as $i => $input) {
        $year = 1800 + 100 * $i;
        expect(PersonasKods::parse($input)->encodedBirthDate()?->format('Y-m-d') === $year.'-01-01')->toBeTrue();
    }
});

it('reads the first generation three-place sequence independently of a missing century', function (): void {
    // Beijing Public Security Bureau, 2 October 2024, first generation
    // resident cards. Odd for male, even for female. Synthetic date and rank.
    $at = new DateTimeImmutable('2026-03-14');
    foreach (['001', '002', '111', '998'] as $rank) {
        $id = Ric::parse('000000850315'.$rank);
        $matching = (int) $rank % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
        $different = $matching === EncodedSex::Male ? EncodedSex::Female : EncodedSex::Male;
        foreach ([$id, unserialize(serialize($id))] as $copy) {
            expect((new PersonalRequirements($at, sex: $matching))->failure($copy))->toBeNull()
                ->and((new PersonalRequirements($at, minAge: 0, sex: $matching))->failure($copy))->toBe(RequirementFailure::Unavailable)
                ->and((new PersonalRequirements($at, minAge: 0, sex: $different))->failure($copy))->toBe(RequirementFailure::Mismatch);
        }
    }
});
