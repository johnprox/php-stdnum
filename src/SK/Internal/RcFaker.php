<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SK\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\SK\Rc;
use Stdnum\Support\Fake;

/** @internal Slovak Act 301/1995 §2: exact date, +50 for women and strict divisibility. */
final class RcFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): Rc {
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('Faker rodné číslo sex must be male or female.');
        }
        $now = Fake::today($now);
        // Width and YY distinguish exactly these two adjacent hundred-year bands:
        // nine digits1854..1953, ten digits1954..2053.
        $from = new DateTimeImmutable('1854-01-01', new DateTimeZone('UTC'));
        $until = new DateTimeImmutable('2053-12-31', new DateTimeZone('UTC'));
        if ($now < $from) {
            throw new InvalidArgumentException('Faker cannot produce a rodné číslo before 1854-01-01.');
        }
        if ($now < $until) {
            $until = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'rodné číslo');
            if ($birthDate < $from || $birthDate > $until) {
                throw new InvalidArgumentException('Faker rodné číslo birthDate must be in 1854-01-01 through 2053-12-31 and not after now.');
            }
        }

        // Fixed draw order: sex (unless supplied), date (unless supplied), suffix.
        if ($minAge !== null || $maxAge !== null) {
            [$from, $until] = Fake::constrainDates($from, $until, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        $birthDate ??= $from->modify('+'.$rng->nextInt(0, (int) $from->diff($until)->days).' days');
        $prefix = sprintf('%02d%02d%02d', (int) $birthDate->format('y'), (int) $birthDate->format('n') + ($sex === 'female' ? 50 : 0), (int) $birthDate->format('j'));
        if ((int) $birthDate->format('Y') <= 1953) {
            return new Rc($prefix.sprintf('%03d', $rng->nextInt(0, 999)), $now);
        }

        // Select directly from all four-digit suffixes making the whole number
        // divisible by11. Every date has909 or910 choices; no remainder10 fallback.
        $base = (int) $prefix * 10000;
        $first = (11 - $base % 11) % 11;
        $suffix = $first + 11 * $rng->nextInt(0, intdiv(9999 - $first, 11));

        return new Rc($prefix.sprintf('%04d', $suffix), $now);
    }
}
