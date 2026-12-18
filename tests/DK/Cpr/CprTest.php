<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\Validator;
use Stdnum\DK\Cpr;
use Stdnum\DK\CprFormat;
use Stdnum\DK\InvalidCprException;
use Stdnum\GenericInvalidReason;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Tests\DK\Cpr\TestVectors;

$now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

it('validates CPR synthetics across the century table', function (string $cpr) use ($now): void {
    expect(Cpr::isValid($cpr, $now))->toBeTrue()
        ->and(Cpr::check($cpr, $now))->toBeNull();
})->with(TestVectors::VALID);

it('does not enforce mod-11: numbers with a non-zero mod-11 checksum still validate', function (string $cpr) use ($now): void {
    // Post-2007 CPRs no longer carry a valid mod-11; rejecting these would be a
    // false-negative on legitimate modern numbers (DK CPR provenance, century table, mod-11 NOT mandatory, future-birth-date rule).
    expect(Cpr::isValid($cpr, $now))->toBeTrue();
})->with(TestVectors::MOD11_NONZERO_BUT_VALID);

it('normalizes dashes and whitespace', function (string $input, string $canonical): void {
    $cpr = Cpr::parse($input);

    expect($cpr->value())->toBe($canonical)
        ->and($cpr->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong length as InvalidLength', function (string $cpr): void {
    expect(Cpr::check($cpr))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a non-digit or empty value as InvalidFormat', function (string $cpr): void {
    expect(Cpr::check($cpr))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a non-calendar or future date as InvalidDate', function (string $cpr) use ($now): void {
    expect(Cpr::check($cpr, $now))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('rejects sequence 0000, which the century table never allocates, as InvalidComponent', function (string $cpr) use ($now): void {
    expect(Cpr::check($cpr, $now))->toBe(GenericInvalidReason::InvalidComponent);
})->with(TestVectors::SEQUENCE_ZERO);

it('accepts the neighbouring sequence 0001', function () use ($now): void {
    expect(Cpr::isValid('0101900001', $now))->toBeTrue();
});

it('implements the core contracts and exposes value/compact', function () use ($now): void {
    $cpr = new Cpr('2110620578', $now);

    expect($cpr)->toBeInstanceOf(Validator::class)
        ->and($cpr)->toBeInstanceOf(Formattable::class)
        ->and($cpr)->toBeInstanceOf(Detectable::class)
        ->and($cpr->value())->toBe('2110620578')
        ->and($cpr->compact())->toBe('2110620578')
        ->and((string) $cpr)->toBe('2110620578')
        ->and($cpr->jsonSerialize())->toBe('2110620578');
});

it('corroborates the embedded date only (no enforced checksum)', function (): void {
    expect(Cpr::corroboration())->toBe([Corroboration::EmbeddedDate]);
});

it('formats raw / masked / separated', function () use ($now): void {
    $cpr = new Cpr('2110620578', $now);

    expect($cpr->format())->toBe('2110620578')
        ->and($cpr->format(CprFormat::Raw))->toBe('2110620578')
        ->and($cpr->format(CprFormat::Masked))->toBe('******0578')
        ->and($cpr->format(CprFormat::Separated))->toBe('211062-0578');
});

it('rejects a future resolved birth date as InvalidDate (future-birth-date rule)', function () use ($now): void {
    expect(Cpr::check('0101304000', $now))->toBe(GenericInvalidReason::InvalidDate);  // 2030-01-01
});

it('parse throws the typed reason and tryParse returns null on invalid', function (): void {
    expect(fn () => Cpr::parse('211062557'))->toThrow(InvalidCprException::class);
    expect(Cpr::tryParse('211062557'))->toBeNull();

    $reason = null;
    try {
        Cpr::parse('211062557');
    } catch (InvalidCprException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidLength);
});

it('is registered as a dual-facet Person + Tax number', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Cpr::class)
        ->and($tax)->toContain(Cpr::class);
});

it('reports an eCPR replacement number as a declared unsupported class, not a malformed CPR', function (string $ecpr) use ($now): void {
    // Sundhedsdatastyrelsen's X-eCPR and D-eCPR formats, DDMMYYCAAG: a real date, a
    // century digit 1/7 (X) or 0/5/6 (D), two letters and a sex digit (row dk-ecpr,
    // DK CPR provenance, century table, mod-11 NOT mandatory, future-birth-date rule). The letters make it non-digit, so Cpr meets it at the format rejection.
    $parseReason = null;
    try {
        Cpr::parse($ecpr, $now);
    } catch (InvalidCprException $e) {
        $parseReason = $e->reason;
    }

    expect(Cpr::check($ecpr, $now))->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and($parseReason)->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and(Cpr::isValid($ecpr, $now))->toBeFalse();
})->with([
    // The fictional specimens the format page prints.
    'X-eCPR specimen, born 1929' => ['0203291WQ3'],
    'X-eCPR specimen, born 1978' => ['1308781OS6'],
    'X-eCPR specimen, born 2005' => ['3101057JC9'],
    'D-eCPR specimen, born 1929' => ['0203290WQ3'],
    'D-eCPR specimen, born before 1900' => ['1308785OS6'],
    'D-eCPR specimen, born after 1999' => ['3101056JC9'],
    'written with a hyphen' => ['020329-1WQ3'],
    'D-eCPR on 29 February 2000 (C = 6)' => ['2902006AB1'],
    // 29 February of a leap year in each century C gives: the 1800s for 5, the 1900s for
    // 0 and 1. The years either side are not leap years.
    'D-eCPR on 29 February 1896 (C = 5)' => ['2902965AB1'],
    'D-eCPR on 29 February 1996 (C = 0)' => ['2902960AB1'],
    'X-eCPR on 29 February 1996 (C = 1)' => ['2902961AB1'],
]);

it('keeps InvalidFormat for a letter-bearing value that is not a well-formed eCPR', function (string $value) use ($now): void {
    expect(Cpr::check($value, $now))->toBe(GenericInvalidReason::InvalidFormat);
})->with([
    'century digit 2, in neither format' => ['0203292WQ3'],
    '30 February' => ['3002291WQ3'],
    '29 February 1800 (C = 5 reads the 1800s)' => ['2902005AB1'],
    'lower-case letters' => ['0203291wq3'],
    'one letter' => ['0203291W33'],
    'a letter in the sex position' => ['0203291WQX'],
    'eleven characters' => ['0203291WQ33'],
]);

it('uses the full birth year from the CPR century table for the future-date boundary', function (string $cpr, string $birthDate): void {
    $birthday = new DateTimeImmutable($birthDate);
    expect(Cpr::check($cpr, $birthday))->toBeNull()
        ->and(Cpr::check($cpr, $birthday->modify('-1 day')))->toBe(GenericInvalidReason::InvalidDate);
})->with([
    ['0101575001', '2057-01-01'],
    ['0101585001', '1858-01-01'],
    ['0101364001', '2036-01-01'],
    ['0101374001', '1937-01-01'],
]);

// Synthetic CPR-office allocation table boundaries (July 2008, pp. 5–7).
// The 1900-01-01 row satisfies mod 11. All other rows fail that legacy test.
it('reads CPR centuries and sex with or without a historical control digit', function (string $input, string $date, bool $male): void {
    $reference = new DateTimeImmutable($date.' 00:01 +14:00');
    $number = Cpr::parse($input, $reference);
    $sex = $male ? EncodedSex::Male : EncodedSex::Female;
    $generated = Cpr::fake(birthDate: $reference, sex: $male ? 'male' : 'female', seed: 11, now: $reference);

    expect($number->encodedBirthDate()->format('Y-m-d H:i:s e'))->toBe($date.' 00:00:00 UTC')
        ->and($number)->toBeInstanceOf(EncodesBirthDate::class)
        ->and($number)->toBeInstanceOf(EncodesSex::class)
        ->and($number->encodedSex())->toBe($sex)
        ->and(unserialize(serialize($number))->encodedBirthDate())->toEqual($number->encodedBirthDate())
        ->and($generated->encodedBirthDate())->toEqual($number->encodedBirthDate())
        ->and($generated->encodedSex())->toBe($sex);
})->with([
    ['010100-0001', '1900-01-01', true],
    ['1301633001', '1963-01-13', true],
    ['3112364002', '2036-12-31', false],
    ['0101374001', '1937-01-01', true],
    ['3112369002', '2036-12-31', false],
    ['0101379001', '1937-01-01', true],
    ['3112575001', '2057-12-31', true],
    ['0101588002', '1858-01-01', false],
    ['2902006001', '2000-02-29', true],
]);

it('does not interpret Danish replacement numbers as ordinary CPR', function () use ($now): void {
    expect(Cpr::check('6101374001', $now))->toBe(GenericInvalidReason::InvalidDate)
        ->and(Cpr::check('0101371AA1', $now))->toBe(GenericInvalidReason::UnsupportedIdentifierClass);
});
