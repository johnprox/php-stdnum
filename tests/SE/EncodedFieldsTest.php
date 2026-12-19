<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\SE\Personnummer;
use Stdnum\SE\Samordningsnummer;
use Stdnum\Semantic\EncodedSex;

// Synthetic Luhn vectors. The 004 and 002 cases use weighted sums 23 and 28.
// SFS 1991:481 §18 and SFS 2022:1697 ch. 2 §8 each allow substitute dates.
it('retains the resolved Swedish year but does not assert a birthday', function (string $class, string $input, string $fields, ?string $calendar, EncodedSex $sex): void {
    $id = $class::parse($input, new DateTimeImmutable('2026-06-15'));
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect($copy)->not->toBeInstanceOf(EncodesBirthDate::class)
            ->and($copy->dateCode())->toBe($fields)
            ->and($copy->resolvedDate()?->format('Y-m-d'))->toBe($calendar)
            ->and($copy->encodedSex())->toBe($sex)
            ->and($copy->compact())->toBe($id->compact());
    }
})->with([
    [Personnummer::class, '880320-8472', '19880320', '1988-03-20', EncodedSex::Male],
    [Personnummer::class, '880320+8472', '18880320', '1888-03-20', EncodedSex::Male],
    [Personnummer::class, '200002290013', '20000229', '2000-02-29', EncodedSex::Male],
    [Personnummer::class, '200002290047', '20000229', '2000-02-29', EncodedSex::Female],
    [Samordningsnummer::class, '202202890022', '20220229', null, EncodedSex::Female],
    [Samordningsnummer::class, '7001912349', '19700131', '1970-01-31', EncodedSex::Female],
    [Samordningsnummer::class, '0002890184', '20000229', '2000-02-29', EncodedSex::Female],
    [Samordningsnummer::class, '8803600017', '19880300', null, EncodedSex::Male],
    [Samordningsnummer::class, '8800800016', '19880020', null, EncodedSex::Male],
    [Samordningsnummer::class, '8802910011', '19880231', null, EncodedSex::Male],
    [Samordningsnummer::class, '8803800005', '19880320', '1988-03-20', EncodedSex::Female],
]);

it('recovers the explicit date and serial parity in both Swedish generation subsets', function (string $class): void {
    $date = new DateTimeImmutable('1912-02-29');
    $zone = date_default_timezone_get();
    try {
        date_default_timezone_set('Europe/Stockholm');
        foreach ([EncodedSex::Male, EncodedSex::Female] as $sex) {
            $id = $class::fake(birthDate: $date, sex: strtolower($sex->name), seed: 7);
            expect($id->encodedSex())->toBe($sex)
                ->and($id->resolvedDate()->format('Y-m-d H:i:s e'))->toBe('1912-02-29 00:00:00 UTC');
        }
    } finally {
        date_default_timezone_set($zone);
    }
})->with([Personnummer::class, Samordningsnummer::class]);

it('separates the first of December from the unknown-day branch at the local cutoff', function (): void {
    // Navet DD=61 records day one. The four synthetic payload sums are 24, 25, 19 and 34.
    $at = new DateTimeImmutable('2024-12-01 00:01 +14:00');
    $calendar = '202412610046';
    $unknown = '202400600041';
    expect(Samordningsnummer::check($calendar, $at))->toBeNull()
        ->and(Samordningsnummer::check('202412620045', $at))->toBe(Stdnum\GenericInvalidReason::InvalidDate)
        ->and(Samordningsnummer::check($unknown, $at))->toBeNull()
        ->and(Samordningsnummer::check('179912610046', $at))->toBe(Stdnum\GenericInvalidReason::InvalidDate)
        ->and(Samordningsnummer::check('1X', $at))->toBe(Stdnum\GenericInvalidReason::InvalidFormat)
        ->and(Samordningsnummer::check('12345+1234', $at))->toBe(Stdnum\GenericInvalidReason::InvalidLength);

    $value = new Samordningsnummer($calendar, $at);
    $partial = new Samordningsnummer($unknown, $at);
    expect($value->resolvedDate()?->format('Y-m-d H:i:s e'))->toBe('2024-12-01 00:00:00 UTC')
        ->and($value->corroborations())->toContain(Stdnum\Contract\Corroboration::EmbeddedDate)
        ->and($partial->dateCode())->toBe('20240000')
        ->and($partial->resolvedDate())->toBeNull()
        ->and($partial->corroborations())->not->toContain(Stdnum\Contract\Corroboration::EmbeddedDate);
});
