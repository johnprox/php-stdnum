<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DK\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\DK\Cpr;
use Stdnum\Support\Fake;

/** @internal Complete-date structural construction from CPR-kontoret's table (docs/reference/dk.md#dk-cpr-provenance). */
final class CprFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): Cpr {
        $now = Fake::today($now);
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('CPR Faker sex must be exactly male or female.');
        }
        $first = new DateTimeImmutable('1858-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2057-12-31', new DateTimeZone('UTC'));
        $last = $now < $last ? $now : $last;
        if ($last < $first) {
            throw new InvalidArgumentException('CPR Faker has no complete birth date on or before now in 1858-2057.');
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'CPR');
            if ($birthDate < $first || $birthDate > $last) {
                throw new InvalidArgumentException('CPR Faker birth date must be in 1858-2057.');
            }
        }

        // Fixed, bounded work: draw an omitted sex/date, a permitted century digit,
        // and a three-digit tail of the requested parity. No mod11 retry/filter.
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->format('%a')).' days');
        $year = (int) $birthDate->format('Y');
        $digits = match (true) {
            $year < 1900 => [5, 6, 7, 8],
            $year < 1937 => [0, 1, 2, 3],
            $year < 2000 => [0, 1, 2, 3, 4, 9],
            $year < 2037 => [4, 5, 6, 7, 8, 9],
            default => [5, 6, 7, 8],
        };
        $seventh = $digits[$rng->nextInt(0, count($digits) - 1)];
        $tail = $sex === 'male'
            ? 2 * $rng->nextInt(0, 499) + 1
            : 2 * $rng->nextInt($seventh === 0 ? 1 : 0, 499);

        return new Cpr($birthDate->format('dmy').$seventh.sprintf('%03d', $tail), $now);
    }
}
