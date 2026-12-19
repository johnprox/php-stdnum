<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\Validator;
use Stdnum\GenericInvalidReason;
use Stdnum\Kind;
use Stdnum\LT\AsmensKodas;
use Stdnum\LT\AsmensKodasFormat;
use Stdnum\LT\InvalidAsmensKodasException;
use Stdnum\Registry\Registry;
use Stdnum\Tests\LT\AsmensKodas\TestVectors;

$now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

it('validates dated asmens kodas synthetics (leading 1-8)', function (string $ak) use ($now): void {
    expect(AsmensKodas::isValid($ak, $now))->toBeTrue()
        ->and(AsmensKodas::check($ak, $now))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes surrounding and internal whitespace', function (string $input, string $canonical): void {
    $ak = AsmensKodas::parse($input);

    expect($ak->value())->toBe($canonical)
        ->and($ak->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong check digit as InvalidChecksum', function (string $ak) use ($now): void {
    expect(AsmensKodas::check($ak, $now))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects a wrong length as InvalidLength', function (string $ak): void {
    expect(AsmensKodas::check($ak))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a non-digit value as InvalidFormat', function (string $ak): void {
    expect(AsmensKodas::check($ak))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects a leading 0 or 9 as InvalidComponent', function (string $ak) use ($now): void {
    // A leading 0 is malformed. A leading 9 is a DECLARED ILTU foreigner code and
    // gets its own reason -- see the Validation and typed failures case below.
    $expected = str_starts_with($ak, '9')
        ? GenericInvalidReason::UnsupportedIdentifierClass
        : GenericInvalidReason::InvalidComponent;

    expect(AsmensKodas::check($ak, $now))->toBe($expected);
})->with(TestVectors::INVALID_COMPONENT);

it('rejects a non-calendar or future date as InvalidDate', function (string $ak) use ($now): void {
    expect(AsmensKodas::check($ak, $now))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('implements the core contracts and exposes value/compact', function () use ($now): void {
    $ak = new AsmensKodas('33309240064', $now);

    expect($ak)->toBeInstanceOf(Validator::class)
        ->and($ak)->toBeInstanceOf(Formattable::class)
        ->and($ak)->toBeInstanceOf(Detectable::class)
        ->and($ak->value())->toBe('33309240064')
        ->and($ak->compact())->toBe('33309240064')
        ->and((string) $ak)->toBe('33309240064')
        ->and($ak->jsonSerialize())->toBe('33309240064');
});

it('corroborates checksum + embedded date (every accepted code is dated)', function (): void {
    expect(AsmensKodas::corroboration())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate]);
});

it('formats raw / masked', function () use ($now): void {
    $ak = new AsmensKodas('33309240064', $now);

    expect($ak->format())->toBe('33309240064')
        ->and($ak->format(AsmensKodasFormat::Raw))->toBe('33309240064')
        ->and($ak->format(AsmensKodasFormat::Masked))->toBe('3******0064');
});

it('reports a 9-led ILTU code as a declared unsupported class (Validation and typed failures)', function () use ($now): void {
    // 99912310997 is a leading-9 ILTU foreigner code — a distinct, REAL identifier
    // (Foreigners Register Regulations §34², Gov. Res. 1236/2022), not an asmens
    // kodas, and one whose check-digit rule this library cannot primary-source.
    //
    // It is still refused, and still diverges from python-stdnum (which copies
    // the ILTU form and accepts it). What changed is the reason: its holder's
    // identifier is a different real number, not a malformed asmens kodas, and
    // `check()` now says which. `isValid()` is unchanged.
    expect(AsmensKodas::check('99912310997', $now))->toBe(GenericInvalidReason::UnsupportedIdentifierClass)
        ->and(AsmensKodas::isValid('99912310997', $now))->toBeFalse();
});

it('reads a leading 7 or 8 as the 2100s, so today it is a future date', function (string $code) use ($now): void {
    // Issuer evidence for leading 7 or 8 is incomplete.
    // The reproduced RST 1185-91 table and the OECD TIN sheet give 1–6.
    // Pin the existing extrapolation once the reference day permits it.
    $after2100 = new DateTimeImmutable('2100-06-01', new DateTimeZone('UTC'));

    expect(AsmensKodas::check($code, $now))->toBe(GenericInvalidReason::InvalidDate)
        ->and(AsmensKodas::check($code, $after2100))->toBeNull();
})->with(['70001010008', '80001010009']);

it('decodes a leading 7 or 8 to the 2100s', function (string $born, string $dayAfter, string $leapDay): void {
    // Issuer evidence for leading 7 or 8 is incomplete.
    // With a reference date in the 22nd century the century shows: a code dated that
    // day is valid and one dated the day after is a future date, and 29 February is a
    // real date in 2104, a leap year. Read one year earlier, the code dated the day
    // after would be valid and 2103 has no 29 February.
    $now = new DateTimeImmutable('2101-06-15', new DateTimeZone('UTC'));
    $later = new DateTimeImmutable('2150-01-01', new DateTimeZone('UTC'));

    expect(AsmensKodas::check($born, $now))->toBeNull()
        ->and(AsmensKodas::check($dayAfter, $now))->toBe(GenericInvalidReason::InvalidDate)
        ->and(AsmensKodas::check($leapDay, $later))->toBeNull();
})->with([
    'leading 7' => ['70106150004', '70106160000', '70402290005'],
    'leading 8' => ['80106150005', '80106160001', '80402290006'],
]);

it('parse throws the typed reason and tryParse returns null on invalid', function () use ($now): void {
    expect(fn () => AsmensKodas::parse('33309240061', $now))->toThrow(InvalidAsmensKodasException::class);
    expect(AsmensKodas::tryParse('33309240061', $now))->toBeNull();

    $reason = null;
    try {
        AsmensKodas::parse('33309240061', $now);
    } catch (InvalidAsmensKodasException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('shares the Estonian/Lithuanian scheme with the EE isikukood (identical dated form)', function () use ($now): void {
    // A leading-1-8 code validates identically under both schemes.
    expect(AsmensKodas::isValid('36805287350', $now))->toBe(Stdnum\EE\Isikukood::isValid('36805287350', $now))
        ->and(AsmensKodas::parse('36805287350', $now)->value())->toBe(Stdnum\EE\Isikukood::parse('36805287350', $now)->value());
});

it('is registered as a dual-facet Person + Tax number', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(AsmensKodas::class)
        ->and($tax)->toContain(AsmensKodas::class);
});

it('is distinct from the LT VAT number', function (): void {
    Registry::flush();

    $lt = array_column(Registry::byIso(Stdnum\Iso::LT), 'class');

    expect($lt)->toContain(AsmensKodas::class)
        ->and($lt)->toContain(Stdnum\LT\Vat::class);
});
