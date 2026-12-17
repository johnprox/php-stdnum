<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\CivilAge;
use Stdnum\Tests\PL\Pesel\TestVectors;

it('counts completed civil years from the PESEL date, with a March anniversary in common years', function (string $reference, ?int $expected): void {
    // Independent PESEL fixture from the +20 month band, 29 February 2000.
    $value = new Pesel(TestVectors::LEAP_2000_FEB29, now: new DateTimeImmutable('2000-02-29'));
    $at = new DateTimeImmutable($reference);
    expect($value->getAgeInYears($at))->toBe($expected)
        ->and(CivilAge::years(unserialize(serialize($value)), $at))->toBe($expected);
})->with([
    ['2000-02-28 23:59 -12:00', null],
    ['2000-02-29 00:01 +14:00', 0],
    ['2023-02-28 23:59 -12:00', 22],
    ['2023-03-01 00:01 +14:00', 23],
    ['2024-02-28', 23],
    ['2024-02-29', 24],
    ['2100-02-28', 99],
    ['2100-03-01', 100],
    ['+10000-01-01', 7999],
]);

it('uses native date fields and does not infer a date when the scheme withholds it', function (): void {
    $at = new class ('2026-03-01') extends DateTimeImmutable {
        public function format(string $format): string
        {
            return '1970';
        }
    };
    $unknown = new class () implements EncodesBirthDate {
        public function getBirthDate(): ?DateTimeImmutable
        {
            return null;
        }
    };
    expect(CivilAge::years($unknown, $at))->toBeNull()
        ->and((new Pesel(TestVectors::ANCHORS[0][0]))->getAgeInYears($at))->toBe(71);
});
