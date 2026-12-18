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
use Stdnum\FI\Hetu;
use Stdnum\FI\HetuFormat;
use Stdnum\FI\InvalidHetuException;
use Stdnum\GenericInvalidReason;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Tests\FI\Hetu\TestVectors;

$now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

it('validates HETU synthetics across the century markers', function (string $hetu) use ($now): void {
    expect(Hetu::isValid($hetu, $now))->toBeTrue()
        ->and(Hetu::check($hetu, $now))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes whitespace and upper-cases to the 11-character canonical', function (string $input, string $canonical): void {
    $hetu = Hetu::parse($input);

    expect($hetu->value())->toBe($canonical)
        ->and($hetu->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a format failure as InvalidFormat', function (string $hetu): void {
    expect(Hetu::check($hetu))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a wrong length as InvalidLength', function (string $hetu): void {
    // Validation and typed failures: the length guard now raises the previously unreachable InvalidLength.
    expect(Hetu::check($hetu))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a wrong mod-31 control character as InvalidChecksum', function (string $hetu): void {
    expect(Hetu::check($hetu))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects an out-of-range individual number as InvalidComponent', function (string $hetu): void {
    expect(Hetu::check($hetu))->toBe(GenericInvalidReason::InvalidComponent);
})->with(TestVectors::INVALID_COMPONENT);

it('rejects a non-calendar or future date as InvalidDate', function (string $hetu) use ($now): void {
    expect(Hetu::check($hetu, $now))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('accepts the temporary individual range only when allowArtificial is set, and still enforces the control character there', function () use ($now): void {
    expect(Hetu::isValid(TestVectors::TEMPORARY, $now))->toBeFalse()
        ->and(Hetu::isValid(TestVectors::TEMPORARY, $now, allowArtificial: true))->toBeTrue()
        ->and(Hetu::check(TestVectors::TEMPORARY, $now))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Hetu::check(TestVectors::TEMPORARY, $now, allowArtificial: true))->toBeNull()
        // A wrong control character inside the artificial range is still wrong.
        ->and(Hetu::check('150600A905R', $now, allowArtificial: true))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('implements the core contracts and exposes value/compact', function (): void {
    $hetu = new Hetu('131052-308T');

    expect($hetu)->toBeInstanceOf(Validator::class)
        ->and($hetu)->toBeInstanceOf(Formattable::class)
        ->and($hetu)->toBeInstanceOf(Detectable::class)
        ->and($hetu->value())->toBe('131052-308T')
        ->and($hetu->compact())->toBe('131052-308T')
        ->and((string) $hetu)->toBe('131052-308T')
        ->and($hetu->jsonSerialize())->toBe('131052-308T');
});

it('corroborates the checksum and the embedded date', function (): void {
    expect(Hetu::corroboration())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate]);
});

it('formats raw / masked', function (): void {
    $hetu = new Hetu('131052-308T');

    expect($hetu->format())->toBe('131052-308T')
        ->and($hetu->format(HetuFormat::Raw))->toBe('131052-308T')
        ->and($hetu->format(HetuFormat::Masked))->toBe('******-308T');
});

it('parse throws the typed reason and tryParse returns null on invalid', function (): void {
    expect(fn () => Hetu::parse('131052-308U'))->toThrow(InvalidHetuException::class);
    expect(Hetu::tryParse('131052-308U'))->toBeNull();

    $reason = null;
    try {
        Hetu::parse('131052-308U');
    } catch (InvalidHetuException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('is registered as a dual-facet Person + Tax number', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Hetu::class)
        ->and($tax)->toContain(Hetu::class);
});

it('is distinct from the FI VAT number', function (): void {
    Registry::flush();

    $fi = array_column(Registry::byIso(Stdnum\Iso::FI), 'class');

    expect($fi)->toContain(Hetu::class)
        ->and($fi)->toContain(Stdnum\FI\Vat::class);
});

it('reports an electronic identification number as a declared unsupported class, not a short HETU', function (string $id): void {
    // Act 661/2009 63 § and Decree 128/2010 3 §: eight digits and a check character,
    // the eight-digit number mod 31 read through the HETU table (row fi-satu,
    // FI henkilötunnus (HETU) provenance, explicit century, future-birth-date rule). Nine characters, so Hetu meets it at the length rejection.
    $parseReason = null;
    try {
        Hetu::parse($id);
    } catch (InvalidHetuException $e) {
        $parseReason = $e->reason;
    }

    expect(Hetu::check($id))->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and($parseReason)->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and(Hetu::isValid($id))->toBeFalse();
})->with([
    'remainder 21, check N' => ['12345678N'],
    'remainder 14, check E' => ['20000005E'],
    'remainder 0, check 0' => ['100000110'],
    // A digit check character other than 0: read with its check character, the nine
    // digits would give another remainder.
    'remainder 9, check 9' => ['123456669'],
    'remainder 1, check 1' => ['000000011'],
    'a lower-case check character' => ['12345678n'],
]);

it('keeps InvalidLength for a nine-character value whose check character is wrong or misplaced', function (string $value): void {
    expect(Hetu::check($value))->toBe(GenericInvalidReason::InvalidLength);
})->with([
    'wrong check character' => ['12345678P'],
    'a letter among the eight digits' => ['1234567AN'],
    'eight characters' => ['1234567N'],
    'ten characters' => ['123456780N'],
]);

// Synthetic, Decree 128/2010 §2, amended by 690/2022. The remainder
// excludes the century marker, so each row can span a whole marker group.
it('reads HETU birth dates and parity across the complete marker set', function (string $digits, string $markers, string $tail, string $date, bool $male): void {
    $reference = new DateTimeImmutable($date.' 00:01 +14:00');
    $sex = $male ? EncodedSex::Male : EncodedSex::Female;
    foreach (str_split($markers) as $marker) {
        $number = Hetu::parse(strtolower($digits.$marker.$tail), $reference);
        expect($number->encodedBirthDate()?->format('Y-m-d H:i:s e'))->toBe($date.' 00:00:00 UTC')
            ->and($number)->toBeInstanceOf(EncodesBirthDate::class)
            ->and($number)->toBeInstanceOf(EncodesSex::class)
            ->and($number->encodedSex())->toBe($sex)
            ->and($number->usesArtificialSeries())->toBeFalse();
    }

    $generated = Hetu::fake(birthDate: $reference, sex: $male ? 'male' : 'female', seed: 11, now: $reference);
    expect($generated->encodedBirthDate()?->format('Y-m-d'))->toBe($date)
        ->and($generated->encodedSex())->toBe($sex);
})->with([
    ['130163', '+', '899E', '1863-01-13', true],
    ['130163', '-YXWVU', '002H', '1963-01-13', false],
    ['290200', 'ABCDEF', '733Y', '2000-02-29', true],
    ['130163', 'F', '899E', '2063-01-13', true],
]);

it('withholds both HETU readings throughout artificial range after opt-in and restoration', function (string $input) use ($now): void {
    expect(Hetu::check($input, $now))->toBe(GenericInvalidReason::InvalidComponent);
    $number = Hetu::parse($input, $now, allowArtificial: true);
    foreach ([$number, unserialize(serialize($number))] as $copy) {
        expect($copy->usesArtificialSeries())->toBeTrue()
            ->and($copy->encodedBirthDate())->toBeNull()
            ->and($copy->encodedSex())->toBeNull()
            ->and($copy->jsonSerialize())->toBe($input);
    }
})->with(['011299-900W', '011299-9993']);
