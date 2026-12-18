<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BE\Bis;
use Stdnum\BE\Rrn;
use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason;
use Stdnum\Semantic\EncodedSex;

// Synthetic day and counter pairs. Complement the nine-digit integer
// modulo 97, prepending 2 for the post-1999 convention (both decrees art. 4).
it('retains the RRN century ambiguity and incomplete dates', function (string $code, array $dates, ?string $year, EncodedSex $sex): void {
    $id = Rrn::parse($code, new DateTimeImmutable('2026-06-15'));
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect(array_map(fn ($d) => $d->format('Y-m-d'), $copy->birthDateCandidates()))->toBe($dates)
            ->and($copy->encodedBirthDate()?->format('Y-m-d'))->toBe(count($dates) === 1 ? $dates[0] : null)
            ->and($copy->birthYearSuffix())->toBe($year)
            ->and($copy->encodedSex())->toBe($sex);
    }
})->with([
    ['00100911307', ['2000-10-09'], '00', EncodedSex::Male],
    ['00022911726', ['2000-02-29'], '00', EncodedSex::Male],
    ['84022911814', ['1984-02-29', '1884-02-29'], '84', EncodedSex::Female],
    ['94022811761', ['1994-02-28', '1894-02-28'], '94', EncodedSex::Male],
    ['20040011769', [], '20', EncodedSex::Male],
    ['99000011821', [], '99', EncodedSex::Female],
    ['00000111747', [], null, EncodedSex::Male],
]);

it('separates birth, incomplete, sex-unknown and creation-date BIS readings', function (string $code, ?string $date, ?string $year, ?EncodedSex $sex, ?string $created): void {
    $id = Bis::parse($code, new DateTimeImmutable('2026-06-15'));
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect($copy->encodedBirthDate()?->format('Y-m-d'))->toBe($date)
            ->and($copy->birthYearSuffix())->toBe($year)
            ->and($copy->encodedSex())->toBe($sex)
            ->and($copy->creationDate()?->format('Y-m-d'))->toBe($created)
            ->and(json_encode($copy))->toBe('"'.$code.'"');
    }
})->with([
    ['00410111376', '2000-01-01', '00', EncodedSex::Male, null],
    ['01410111793', '2001-01-01', '01', EncodedSex::Male, null],
    ['01523111845', '2001-12-31', '01', EncodedSex::Female, null],
    ['01210111750', '2001-01-01', '01', null, null],
    ['14222811804', '2014-02-28', '14', null, null],
    ['84422911803', null, '84', EncodedSex::Female, null],
    ['00400111736', null, null, EncodedSex::Male, null],
    ['01400111885', null, '01', EncodedSex::Female, null],
    ['02400011740', null, '02', EncodedSex::Male, null],
    ['01200011872', null, '01', null, null],
    ['11610111359', null, null, null, '2011-01-01'],
    ['10671411745', null, null, null, '2010-07-14'],
    ['10671411873', null, null, null, '2010-07-14'],
]);

it('returns every RRN calendar candidate at UTC midnight in a non-UTC process', function (): void {
    $zone = date_default_timezone_get();
    try {
        date_default_timezone_set('Pacific/Kiritimati');
        foreach (['00100911307', '84022911814'] as $code) {
            foreach (Rrn::parse($code)->birthDateCandidates() as $date) {
                expect($date->format('H:i:s e'))->toBe('00:00:00 UTC');
            }
        }
    } finally {
        date_default_timezone_set($zone);
    }
});

it('reads back the complete modern dates supported by both Belgian generators', function (string $class): void {
    $id = $class::fake(birthDate: new DateTimeImmutable('2000-02-29'), sex: 'female', seed: 1);
    expect($id->encodedSex())->toBe(EncodedSex::Female)
        ->and($id->encodedBirthDate()->format('Y-m-d H:i:s e'))->toBe('2000-02-29 00:00:00 UTC');
})->with([Rrn::class, Bis::class]);

it('keeps the first January day distinct from the January lower bound of an incomplete year', function (string $class, string $complete, string $partial): void {
    // The 20xx control covers both 01-01 and 00-00. Only a complete
    // calendar date contributes an embedded date to detection.
    $day = new DateTimeImmutable('2024-01-01T00:01+14:00');
    foreach ([$complete, $partial] as $code) {
        expect($class::check($code, $day->modify('-1 day')))->toBe(GenericInvalidReason::InvalidDate)
            ->and($class::check($code, $day))->toBeNull();
    }
    expect($class::parse($complete, $day)->corroborations())->toBe([Corroboration::Checksum, Corroboration::EmbeddedDate])
        ->and($class::parse($partial, $day)->corroborations())->toBe([Corroboration::Checksum])
        ->and($class::parse($partial, $day)->encodedBirthDate())->toBeNull();
})->with([
    [Rrn::class, '24010111705', '24000011728'],
    [Bis::class, '24410111791', '24400011717'],
]);

it('distinguishes December BIS birth and creation fields at the top of each offset band', function (): void {
    // December 31 with +20 and +60. Complement 2243231114 and 2247231113 modulo 97.
    $day = new DateTimeImmutable('2024-12-31');
    foreach (['24323111404', '24723111391'] as $code) {
        expect(Bis::check($code, $day->modify('-1 day')))->toBe(GenericInvalidReason::InvalidDate)
            ->and(Bis::check($code, $day))->toBeNull();
    }

    $birth = Bis::parse('24323111404', $day);
    $created = Bis::parse('24723111391', $day);
    expect($birth->encodedBirthDate()?->format('Y-m-d'))->toBe('2024-12-31')
        ->and($birth->encodedSex())->toBeNull()
        ->and($birth->creationDate())->toBeNull()
        ->and($created->creationDate()?->format('Y-m-d'))->toBe('2024-12-31')
        ->and($created->encodedSex())->toBeNull()
        ->and($created->encodedBirthDate())->toBeNull();
});
