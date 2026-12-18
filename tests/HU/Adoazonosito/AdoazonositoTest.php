<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\Validator;
use Stdnum\GenericInvalidReason;
use Stdnum\HU\Adoazonosito;
use Stdnum\HU\AdoazonositoFormat;
use Stdnum\HU\InvalidAdoazonositoException;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Tests\HU\Adoazonosito\TestVectors;

$now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

it('validates adóazonosító jel synthetics', function (string $id) use ($now): void {
    expect(Adoazonosito::isValid($id, $now))->toBeTrue()
        ->and(Adoazonosito::check($id, $now))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes whitespace and dashes', function (string $input, string $canonical): void {
    $id = Adoazonosito::parse($input);

    expect($id->value())->toBe($canonical)
        ->and($id->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong or unassignable check digit as InvalidChecksum', function (string $id) use ($now): void {
    expect(Adoazonosito::check($id, $now))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects a wrong length as InvalidLength', function (string $id): void {
    expect(Adoazonosito::check($id))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a non-digit value as InvalidFormat', function (string $id): void {
    expect(Adoazonosito::check($id))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a leading digit other than 8 as InvalidComponent', function (string $id) use ($now): void {
    expect(Adoazonosito::check($id, $now))->toBe(GenericInvalidReason::InvalidComponent);
})->with(TestVectors::INVALID_COMPONENT);

it('rejects a future birth date as InvalidDate (future-birth-date rule)', function (string $id) use ($now): void {
    expect(Adoazonosito::check($id, $now))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('implements the core contracts and exposes value/compact', function () use ($now): void {
    $id = new Adoazonosito('8347566259', $now);

    expect($id)->toBeInstanceOf(Validator::class)
        ->and($id)->toBeInstanceOf(Formattable::class)
        ->and($id)->toBeInstanceOf(Detectable::class)
        ->and($id->value())->toBe('8347566259')
        ->and($id->compact())->toBe('8347566259')
        ->and((string) $id)->toBe('8347566259')
        ->and($id->jsonSerialize())->toBe('8347566259');
});

it('corroborates the checksum and the embedded date', function (): void {
    expect(Adoazonosito::corroboration())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate]);
});

it('formats raw / masked', function () use ($now): void {
    $id = new Adoazonosito('8347566259', $now);

    expect($id->format())->toBe('8347566259')
        ->and($id->format(AdoazonositoFormat::Raw))->toBe('8347566259')
        ->and($id->format(AdoazonositoFormat::Masked))->toBe('8*****6259');
});

it('parse throws the typed reason and tryParse returns null on invalid', function () use ($now): void {
    expect(fn () => Adoazonosito::parse('8513288153', $now))->toThrow(InvalidAdoazonositoException::class);
    expect(Adoazonosito::tryParse('8513288153', $now))->toBeNull();

    $reason = null;
    try {
        Adoazonosito::parse('8513288153', $now);
    } catch (InvalidAdoazonositoException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('is registered as a dual-facet Person + Tax number', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Adoazonosito::class)
        ->and($tax)->toContain(Adoazonosito::class);
});

it('is distinct from the HU VAT number', function (): void {
    Registry::flush();

    $hu = array_column(Registry::byIso(Stdnum\Iso::HU), 'class');

    expect($hu)->toContain(Adoazonosito::class)
        ->and($hu)->toContain(Stdnum\HU\Vat::class);
});

it('reports a TAJ number as a declared unsupported class, not a short adóazonosító jel', function (string $taj) use ($now): void {
    // 1996. évi XX. törvény, 2. számú melléklet: nine digits, the ninth a CDV over the
    // first eight weighted 3 and 7 (row hu-taj, docs/reference/hu.md#hu-adoazonosito-provenance). Nine digits, so Adoazonosito
    // meets it at the length rejection.
    $parseReason = null;
    try {
        Adoazonosito::parse($taj, $now);
    } catch (InvalidAdoazonositoException $e) {
        $parseReason = $e->reason;
    }

    expect(Adoazonosito::check($taj, $now))->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and($parseReason)->toBe(GenericInvalidReason::UnsupportedIdentifierClass);
})->with([
    'synthetic serial 12345678' => ['123456788'],
    'synthetic serial 99999999' => ['999999990'],
    'written in groups of three' => ['123 456 788'],
]);

it('reports a személyi azonosító as a declared unsupported class, not a long adóazonosító jel', function (string $id) use ($now): void {
    // The same act, 3. számú melléklet: eleven digits — sex/century/nationality, YYMMDD,
    // a birth serial and a mod-11 check digit, with ascending weights for people born
    // before 1997 (part I) and descending weights after (part II) (row
    // hu-szemelyi-azonosito, docs/reference/hu.md#hu-adoazonosito-provenance).
    $parseReason = null;
    try {
        Adoazonosito::parse($id, $now);
    } catch (InvalidAdoazonositoException $e) {
        $parseReason = $e->reason;
    }

    expect(Adoazonosito::check($id, $now))->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and($parseReason)->toBe(GenericInvalidReason::UnsupportedIdentifierClass);
})->with([
    'part I, Hungarian man born 1962-02-28' => ['16202281249'],
    'part I, Hungarian man born 1850-01-01' => ['35001010012'],
    'part I, non-Hungarian man born 1850-01-01' => ['75001010016'],
    'part I, non-Hungarian woman born 1975-12-31' => ['67512312002'],
    'part II, man born 1998-07-04' => ['19807040456'],
    'part II, man born 2005-03-15' => ['30503150127'],
    'part II, woman born 2005-03-15' => ['40503150126'],
    // 29 February of 2000 and 2004: the years either side are not leap years, and 1900,
    // the 1800s reading of first digit 3, is not one either.
    'part II, man born 2000-02-29' => ['30002291251'],
    'part II, woman born 2004-02-29' => ['40402294564'],
    // Non-zero digits in places 4 and 8, so every weight of part II counts.
    'part II, man born 2005-11-15, serial 123' => ['30511151238'],
    // The first year of part II.
    'part II, man born 1997-07-04' => ['19707040459'],
    // 29 February of 1996, the last year of part I, and of 1896: the years either side
    // are not leap years.
    'part I, Hungarian man born 1996-02-29' => ['19602291232'],
    'part I, Hungarian man born 1896-02-29' => ['39602291234'],
]);

it('keeps InvalidLength for a nine- or eleven-digit value that fits neither class', function (string $value) use ($now): void {
    expect(Adoazonosito::check($value, $now))->toBe(GenericInvalidReason::InvalidLength);
})->with([
    'nine digits, wrong CDV' => ['123456789'],
    'nine digits, a truncated adóazonosító jel whose ninth digit is not the CDV' => ['839323370'],
    'eleven digits, wrong check digit' => ['75001010017'],
    // A 1998 birth falls under part II, whose weights run the other way.
    'eleven digits, part I weights on a 1998 birth' => ['19807040455'],
    'eleven digits, first digit 9' => ['95001010018'],
    'eleven digits, month 13' => ['16213010010'],
    // Digits 5-8 carry nationality, which only codes formed before 1997 carry.
    'eleven digits, non-Hungarian born 1998' => ['59807040459'],
    // Part II's check digit is right here, but part II has no first digit 5.
    'eleven digits, first digit 5 with part II weights' => ['59807040452'],
    // Part II's check digit is right, but 1997 and 1999 have no 29 February.
    'eleven digits, part II, 1997-02-29' => ['19702291236'],
    'eleven digits, part II, 1999-02-29' => ['19902291230'],
    // Part I's check digit, on a date that part I does not cover: 1997 and 1998 births
    // are part II, and first digits 2 and 6 read a year of the 1900s, not the 1800s.
    'eleven digits, part I weights on a 1997 birth' => ['19707040452'],
    'eleven digits, first digit 2, part I weights on a 1998 birth' => ['29807040456'],
    'eleven digits, first digit 6, part I weights on a 1998 birth' => ['69807040469'],
    // Part II's check digit, on a date that part II does not cover: 1995 and 1996 are part I.
    'eleven digits, first digit 2, part II weights on a 1995 birth' => ['29507040453'],
    'eleven digits, first digit 1, part II weights on a 1996 birth' => ['19607040451'],
    // Part I's check digit, but 31 April is no date.
    'eleven digits, part I, 1962-04-31' => ['16204311249'],
]);

// Synthetic Act XX of 1996, Annex 1, points 2(b) and 3. Count Gregorian
// days from the epoch and weight positions 1..9, skipping remainder 10.
it('reads the elapsed civil days of the Hungarian tax mark', function (string $input, string $date): void {
    $reference = new DateTimeImmutable($date.' 00:01 +14:00');
    $number = Adoazonosito::parse($input, $reference);
    $generated = Adoazonosito::fake(birthDate: $reference, seed: 11, now: $reference);

    expect($number->encodedBirthDate()->format('Y-m-d H:i:s e'))->toBe($date.' 00:00:00 UTC')
        ->and($number)->toBeInstanceOf(EncodesBirthDate::class)
        ->and($generated->encodedBirthDate())->toEqual($number->encodedBirthDate())
        ->and(unserialize(serialize($number))->encodedBirthDate())->toEqual($number->encodedBirthDate())
        ->and(Adoazonosito::check($input, $reference->modify('-1 day')))->toBe(GenericInvalidReason::InvalidDate);
})->with([
    ['8-00000-999-4', '1867-01-01'],
    ['8000019981', '1867-01-02'],
    ['8004249981', '1868-02-29'],
    ['8121129990', '1900-03-01'],
    ['8486369991', '2000-02-29'],
    ['8999999998', '2140-10-15'],
]);
