<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AT\Vnr;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\DE\Svnr;
use Stdnum\EG\NationalId;
use Stdnum\FR\Nir;
use Stdnum\GenericInvalidReason;
use Stdnum\GR\Amka;
use Stdnum\ID\Nik;
use Stdnum\IS\Kennitala;
use Stdnum\MY\Nric;
use Stdnum\Semantic\EncodedSex;
use Stdnum\ZA\Idnr;

it('preserves the NIR administrative month and complete place code including Corsica', function (): void {
    // INSEE body with 2A replaced by 19 for the key alone. Modulo 97 complements 44 and 27.
    $corsica = Nir::parse('1.00.00.2a.001.042.44');
    $foreign = Nir::parse('201209910000027');
    expect($corsica->dateCode())->toBe('0000')
        ->and($corsica->encodedSex())->toBe(EncodedSex::Male)
        ->and($corsica->birthplaceCode())->toBe('2A001')
        ->and($foreign->dateCode())->toBe('0120')
        ->and($foreign->encodedSex())->toBe(EncodedSex::Female)
        ->and($foreign->birthplaceCode())->toBe('99100')
        ->and(Nir::fake(birthDate: new DateTimeImmutable('2000-02-29'), seed: 1)->dateCode())->toBe('0002');
});

it('keeps German insurance date fields opaque on administrative cases', function (): void {
    // Synthetic VKVV §2 digit sum 9.
    $german = Svnr::parse('02 000000 B 05 9');
    expect($german->areaCode())->toBe('02')
        ->and($german->dateCode())->toBe('000000')
        ->and(Svnr::parse('13010180A602')->dateCode())->toBe('010180');
});

it('preserves an Austrian placeholder day and artificial month', function (): void {
    // Austrian 101 / 001399 weighted sum mod 11 is 8.
    expect(Vnr::parse('1018001399')->dateCode())->toBe('001399')
        ->and(Vnr::check('1019001399'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('preserves the AMKA suffix year on a leap day without assigning a century', function (): void {
    // Decision 24/2013 §11. DDMMYY and serial 0042 need Luhn digit 7.
    expect(Amka::parse('29020000427')->dateCode())->toBe('290200')
        ->and(Amka::check('29020000428'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('reads the South African gender position on both sides of the SARS boundary', function (): void {
    // Synthetic Appendix L payloads 000229 / 4999 / 08 and 000229 / 5000 / 18.
    $lower = Idnr::parse('000229 4999 087');
    $upper = Idnr::parse('0002295000182');
    expect($lower->dateCode())->toBe('000229')
        ->and($lower->encodedSex())->toBe(EncodedSex::Female)
        ->and($upper->encodedSex())->toBe(EncodedSex::Male)
        ->and(Idnr::check('0002295000181'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('preserves Malaysian birth and place components independently of terminal parity', function (): void {
    // IRBM YYMMDD-PB-###G, synthetic suffixes with both parities.
    foreach (['000229-01-0001', '000229010000'] as $value) {
        $nric = Nric::parse($value);
        expect($nric->birthplaceCode())->toBe('01')
            ->and($nric->dateCode())->toBe('000229')
            ->and($nric)->not->toBeInstanceOf(EncodesSex::class);
    }
});

it('separates NIK initial registration codes from migrated and offset date digits', function (): void {
    // PP 40/2019 arts. 31–32. A synthetic domestic 01 + 40 and a 99/001/2 mission prefix.
    $domestic = Nik::parse('3276054101850001');
    $consular = Nik::parse('9900120000000002');
    expect($domestic->registrationCode())->toBe('327605')
        ->and($domestic->dateCode())->toBe('410185')
        ->and($consular->registrationCode())->toBe('990012')
        ->and($consular->dateCode())->toBe('000000')
        ->and($domestic)->not->toBeInstanceOf(EncodesSex::class);
});

it('reports only the Icelandic entity day band with its raw registration date positions', function (): void {
    // Iceland TIN §II. Entity day offsets at +40, weights 3 2 7 6 5 4 3 2 give controls 0 and 2.
    foreach (['410180-2009', '7101802029'] as $value) {
        $entity = Kennitala::parse($value);
        expect($entity->usesEntityDayOffset())->toBeTrue()
            ->and($entity->dateCode())->toBe(substr($value, 0, 6));
    }
    foreach (['4000000000', '7200000000', '0101802009'] as $value) {
        expect(Kennitala::parse($value)->usesEntityDayOffset())->toBeFalse();
    }
    expect(Kennitala::check('4101802019'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('preserves the Egyptian century, date and governorate codes without mapping them', function (): void {
    // Article 3 fields 1 + 6 + 2 + 4 + 1. Intentionally impossible calendar digits.
    $number = NationalId::parse('79999990123456');
    expect($number->centuryCode())->toBe('7')
        ->and($number->dateCode())->toBe('999999')
        ->and($number->governorateCode())->toBe('01')
        ->and($number)->not->toBeInstanceOf(EncodesSex::class);
});

it('does not make incomplete or administrative fields eligible for civil age', function (): void {
    foreach ([Vnr::class, Svnr::class, NationalId::class, Nir::class, Amka::class, Nik::class, Kennitala::class, Nric::class, Idnr::class] as $class) {
        expect(is_a($class, EncodesBirthDate::class, true))->toBeFalse();
    }
});
