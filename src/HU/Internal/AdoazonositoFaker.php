<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HU\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\Algorithm\Weighted;
use Stdnum\HU\Adoazonosito;
use Stdnum\Support\Fake;

/** @internal Act XX of 1996, Annex 1: elapsed days, random serial, mod 11. */
final class AdoazonositoFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?int $seed,
        ?DateTimeImmutable $now,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): Adoazonosito {
        $now = Fake::today($now);
        $first = new DateTimeImmutable('1867-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2140-10-15', new DateTimeZone('UTC'));
        if ($now < $last) {
            $last = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'adoazonosito');
        }
        if ($last < $first || ($birthDate !== null && ($birthDate < $first || $birthDate > $last))) {
            throw new InvalidArgumentException('Hungarian tax-code Faker requires a nonfuture birth date from 1867-01-01 through 2140-10-15.');
        }

        $epoch = $first;
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        // Day zero is the epoch itself: no inclusive-day adjustment.
        $prefix = '8'.sprintf('%05d%02d', (int) $epoch->diff($birthDate)->days, $rng->nextInt(0, 99));
        $candidates = [];
        for ($lastSerial = 0; $lastSerial <= 9; $lastSerial++) {
            $body = $prefix.$lastSerial;
            $check = Weighted::sum($body, [1, 2, 3, 4, 5, 6, 7, 8, 9]) % 11;
            if ($check !== 10) {
                $candidates[] = $body.$check;
            }
        }
        // Weight 9 is invertible modulo 11: at most one of ten serials has
        // unavailable remainder 10, so the finite list always has >=9 members.

        return new Adoazonosito($candidates[$rng->nextInt(0, count($candidates) - 1)], $now);
    }
}
