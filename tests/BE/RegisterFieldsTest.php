<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BE\Bis;
use Stdnum\BE\Rrn;
use Stdnum\Semantic\EncodedSex;

// Synthetic day and counter pairs. Complement the nine-digit integer
// modulo 97, prepending 2 for the post-1999 convention (both decrees art. 4).
it('retains the RRN century ambiguity and incomplete dates', function (string $code, array $dates, ?string $year, EncodedSex $sex): void {
    $id = Rrn::parse($code, new DateTimeImmutable('2026-06-15'));
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect(array_map(fn ($d) => $d->format('Y-m-d'), $copy->getBirthDateCandidates()))->toBe($dates)
            ->and($copy->getBirthDate()?->format('Y-m-d'))->toBe(count($dates) === 1 ? $dates[0] : null)
            ->and($copy->getBirthYearSuffix())->toBe($year)
            ->and($copy->getSex())->toBe($sex);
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
        expect($copy->getBirthDate()?->format('Y-m-d'))->toBe($date)
            ->and($copy->getBirthYearSuffix())->toBe($year)
            ->and($copy->getSex())->toBe($sex)
            ->and($copy->getCreationDate()?->format('Y-m-d'))->toBe($created)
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
            foreach (Rrn::parse($code)->getBirthDateCandidates() as $date) {
                expect($date->format('H:i:s e'))->toBe('00:00:00 UTC');
            }
        }
    } finally {
        date_default_timezone_set($zone);
    }
});

it('reads back the complete modern dates supported by both Belgian generators', function (string $class): void {
    $id = $class::fake(birthDate: new DateTimeImmutable('2000-02-29'), sex: 'female', seed: 1);
    expect($id->getSex())->toBe(EncodedSex::Female)
        ->and($id->getBirthDate()->format('Y-m-d H:i:s e'))->toBe('2000-02-29 00:00:00 UTC');
})->with([Rrn::class, Bis::class]);
