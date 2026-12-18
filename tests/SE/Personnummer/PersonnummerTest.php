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
use Stdnum\Registry\Registry;
use Stdnum\SE\InvalidPersonnummerException;
use Stdnum\SE\Personnummer;
use Stdnum\SE\PersonnummerFormat;
use Stdnum\Tests\SE\Personnummer\TestVectors;

$now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

it('validates personnummer synthetics (10-digit short form)', function (string $pnr) use ($now): void {
    expect(Personnummer::isValid($pnr, $now))->toBeTrue()
        ->and(Personnummer::check($pnr, $now))->toBeNull();
})->with(TestVectors::VALID);

it('normalizes whitespace/separators and resolves the century to a 12-digit canonical', function (string $input, string $canonical) use ($now): void {
    $pnr = Personnummer::parse($input, $now);

    expect($pnr->value())->toBe($canonical)
        ->and($pnr->compact())->toBe($canonical);
})->with(TestVectors::NORMALIZES);

it('rejects a wrong Luhn check digit as InvalidChecksum', function (string $pnr) use ($now): void {
    expect(Personnummer::check($pnr, $now))->toBe(GenericInvalidReason::InvalidChecksum);
})->with(TestVectors::INVALID_CHECKSUM);

it('rejects a wrong length as InvalidLength', function (string $pnr) use ($now): void {
    expect(Personnummer::check($pnr, $now))->toBe(GenericInvalidReason::InvalidLength);
})->with(TestVectors::INVALID_LENGTH);

it('rejects a misplaced separator, non-digit, bare 11-digit or empty as InvalidFormat', function (string $pnr) use ($now): void {
    expect(Personnummer::check($pnr, $now))->toBe(GenericInvalidReason::InvalidFormat);
})->with(TestVectors::INVALID_FORMAT);

it('rejects an unresolvable or future date as InvalidDate', function (string $pnr) use ($now): void {
    expect(Personnummer::check($pnr, $now))->toBe(GenericInvalidReason::InvalidDate);
})->with(TestVectors::INVALID_DATE);

it('rejects individual number 000 as InvalidComponent, and accepts its neighbour', function () use ($now): void {
    // Skatteverket never allocates individual number 000 (Civil number component and presentation limits).
    expect(Personnummer::check('199001010009', $now))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Personnummer::isValid('199001010017', $now))->toBeTrue();
});

it('accepts the + separator on the explicit twelve-digit form', function () use ($now): void {
    // No Skatteverket document forbids it, so it is not tightened.
    expect(Personnummer::isValid('19900101+0017', $now))->toBeTrue();
});

it('implements the core contracts and exposes value/compact', function () use ($now): void {
    $pnr = new Personnummer('8803208472', $now);

    expect($pnr)->toBeInstanceOf(Validator::class)
        ->and($pnr)->toBeInstanceOf(Formattable::class)
        ->and($pnr)->toBeInstanceOf(Detectable::class)
        ->and($pnr->value())->toBe('198803208472')
        ->and($pnr->compact())->toBe('198803208472')
        ->and((string) $pnr)->toBe('198803208472')
        ->and($pnr->jsonSerialize())->toBe('198803208472');
});

it('corroborates the checksum and the embedded date', function (): void {
    expect(Personnummer::corroboration())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate]);
});

it('formats raw / masked / separated', function () use ($now): void {
    $pnr = new Personnummer('8803208472', $now);

    expect($pnr->format())->toBe('198803208472')
        ->and($pnr->format(PersonnummerFormat::Raw))->toBe('198803208472')
        ->and($pnr->format(PersonnummerFormat::Masked))->toBe('********8472')
        ->and($pnr->format(PersonnummerFormat::Separated))->toBe('19880320-8472');
});

it('resolves the century most-recent-non-future; the + marker reads one century older', function () use ($now): void {
    // Same YYMMDD-serial-check; the separator alone shifts the century.
    expect(Personnummer::parse('880320-8472', $now)->value())->toBe('198803208472')  // 1988
        ->and(Personnummer::parse('880320+8472', $now)->value())->toBe('188803208472'); // 1888
});

it('resolves the + century at calendar-year granularity, stable across the birthday', function (): void {
    // folkbokföringslagen (1991:481) §18: the hyphen becomes a plus "det år en
    // person fyller 100 år" — the calendar YEAR the holder turns 100, not the
    // exact 100th-birthday date. A `+` on YY=26 in the year 2026 therefore denotes
    // someone born 1926 (turning 100 this year), regardless of whether their
    // birthday has passed. The old code subtracted 100 from a *date*-resolved base
    // (which had already fallen to 1926 because 2026-10-01 is still future),
    // yielding an impossible 1826 before the birthday and 1926 after — a 100-year
    // swing. Year granularity makes both readings 1926.
    $beforeBirthday = new DateTimeImmutable('2026-07-13', new DateTimeZone('UTC'));
    $afterBirthday = new DateTimeImmutable('2026-11-01', new DateTimeZone('UTC'));

    expect(Personnummer::parse('261001+2391', $beforeBirthday)->value())->toBe('192610012391')
        ->and(Personnummer::parse('261001+2391', $afterBirthday)->value())->toBe('192610012391');
});

it('resolves a two-digit year that would be future to the previous century', function (): void {
    // now = 2026-06-15: YY=30 as 2030 is future -> most-recent-non-future is 1930.
    $now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));

    expect(Personnummer::parse('3012310011', $now)->value())->toBe('193012310011');
});

it('parse throws the typed reason and tryParse returns null on invalid', function () use ($now): void {
    expect(fn () => Personnummer::parse('8803208474', $now))->toThrow(InvalidPersonnummerException::class);
    expect(Personnummer::tryParse('8803208474', $now))->toBeNull();

    $reason = null;
    try {
        Personnummer::parse('8803208474', $now);
    } catch (InvalidPersonnummerException $e) {
        $reason = $e->reason;
    }
    expect($reason)->toBe(GenericInvalidReason::InvalidChecksum);
});

it('is registered as a dual-facet Person + Tax number', function (): void {
    Registry::flush();

    $person = array_column(Registry::byKind(Kind::Person), 'class');
    $tax = array_column(Registry::byKind(Kind::Tax), 'class');

    expect($person)->toContain(Personnummer::class)
        ->and($tax)->toContain(Personnummer::class);
});

it('is distinct from the SE VAT number', function (): void {
    Registry::flush();

    $se = array_column(Registry::byIso(Stdnum\Iso::SE), 'class');

    expect($se)->toContain(Personnummer::class)
        ->and($se)->toContain(Stdnum\SE\Vat::class);
});

it('requires a resolved centenarian personnummer to fit the twelve-digit storage form', function (): void {
    // The short bodies come from Skatteverket's published testpersonnummer corpus.
    $last = new DateTimeImmutable('2199-12-31', new DateTimeZone('UTC'));
    $firstOutside = new DateTimeImmutable('2200-01-01', new DateTimeZone('UTC'));
    $value = Personnummer::parse('990101+9811', $last)->value();

    expect($value)->toBe('209901019811')
        ->and(Personnummer::tryParse($value, $last)?->value())->toBe($value)
        ->and(Personnummer::check('000101+2384', $firstOutside))->toBe(GenericInvalidReason::InvalidDate)
        ->and(Personnummer::tryParse('000101-2384', $firstOutside)?->value())->toBe('200001012384');
});

it('classifies a broken alphabet before length and never inserts a second separator', function () use ($now): void {
    expect(Personnummer::check('1X', $now))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Personnummer::check('12345+1234', $now))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Personnummer::check('1234567-1234', $now))->toBe(GenericInvalidReason::InvalidLength);
});
