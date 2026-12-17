<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

use Closure;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

/**
 * Deterministic scaffolding shared by every `Fakeable` number type's generator:
 * seed the PRNG, resolve "today", normalize a date to midnight UTC, resolve an
 * age window, refuse a birth date or an age window no seed could satisfy, and
 * draw a uniform birth date the identifier can carry.
 *
 * These are the mechanism steps RO and PL run identically before diverging on
 * the number-specific field encoding. The per-number policy — which fields to
 * draw, in what order after the birth date, which dates the identifier can
 * carry, and how to assemble the string — stays in each `Internal\Faker`. The
 * date draw selects one inclusive UTC day index with {@see Random::nextInt()}.
 * See docs/development/architecture.md#deterministic-generation-and-time for the fallback draw.
 *
 * **One error contract (docs/development/architecture.md#deterministic-generation-and-time).** A constraint no seed can satisfy — an inverted
 * or negative age window, a birth date after `now`, a birth date or an age window
 * the identifier cannot carry — is an `InvalidArgumentException`, raised before the
 * faker's first draw, so whether a request fails never depends on the seed. So is a
 * reference date or a birth date outside the dates this arithmetic can represent
 * ({@see toUtcMidnight()}).
 *
 * An identifier **carries** a birth date when the number built for it reads back
 * as that date: a CNP's sex digits 7/8 carry no century, so the same digits read
 * back as a different century once its anniversary has passed (docs/reference/ro.md#ro-cnp-provenance); no PESEL
 * band covers the 2300s; no CNP digit covers 1700. The caller decides this by
 * building the number and parsing it with the type's own validator.
 *
 * @internal
 */
final class Fake
{
    /**
     * The first and the last calendar day {@see toUtcMidnight()} can pin, as
     * [year, month, day]: the dates PHP 8.3, 8.4 and 8.5 write as `Y-m-d` and read
     * back as the same day. The first is the first midnight UTC with a 64-bit
     * timestamp — `PHP_INT_MIN` seconds is -292277022657-01-27 08:29:52 — and PHP
     * reads an earlier date back as another one. After the last, `Y` writes a year
     * of five digits or more without the sign PHP's parser requires of one, and the
     * parser refuses it or reads another date (`99999-06-15` as `2009-06-15`).
     */
    private const FIRST_DAY = [-292277022657, 1, 28];

    private const LAST_DAY = [9999, 12, 31];

    /**
     * Seed the shared PRNG, falling back to a random seed when none is given
     * (an unseeded `fake()` is intentionally non-reproducible).
     */
    public static function rng(?int $seed): Random
    {
        return new Random($seed ?? mt_rand(0, 0x7FFFFFFF));
    }

    /**
     * The reference "today" for age math: the given moment, or the current
     * time, pinned to midnight UTC.
     *
     * @throws InvalidArgumentException when the moment's calendar date is outside
     *                                  the dates {@see toUtcMidnight()} can pin
     */
    public static function today(?DateTimeImmutable $now): DateTimeImmutable
    {
        return self::toUtcMidnight($now ?? new DateTimeImmutable('now', new DateTimeZone('UTC')));
    }

    /**
     * Pin a date to midnight UTC, keeping the calendar date the caller wrote and
     * discarding only the time-of-day — the canonical form for a birth date.
     *
     * Preserve the civil date even when the supplied time zone crosses midnight in UTC.
     *
     * The date is written as `Y-m-d` and read back, so only a date PHP reads back as
     * the same day can be pinned: from -292277022657-01-28 to 9999-12-31. Any other
     * date is refused instead of read back: PHP would refuse the string or read it
     * as another date, and every age and birth date after that would be computed
     * from the wrong day.
     *
     * @throws InvalidArgumentException when the date is outside that range
     */
    public static function toUtcMidnight(DateTimeImmutable $date): DateTimeImmutable
    {
        // Read the native local calendar fields even when format() is customized.
        $day = explode(' ', date_format($date, 'Y m d'));
        $written = implode('-', $day);
        // PHP 8.3 writes the year PHP_INT_MIN with two minus signs.
        if (! is_numeric($day[0]) || $day < self::FIRST_DAY || $day > self::LAST_DAY) {
            throw new InvalidArgumentException(sprintf(
                'Faker cannot use the date %s: PHP reads the dates it writes back as the same day only from %d-%02d-%02d to %d-%02d-%02d.',
                $written,
                ...self::FIRST_DAY,
                ...self::LAST_DAY,
            ));
        }

        return new DateTimeImmutable($written, new DateTimeZone('UTC'));
    }

    /**
     * Default an age window to [0, 100] and reject a nonsensical one.
     *
     * @return array{int, int} the resolved [minAge, maxAge]
     */
    public static function resolveAgeRange(?int $minAge, ?int $maxAge): array
    {
        $minAge ??= 0;
        $maxAge ??= 100;

        if ($minAge < 0 || $maxAge < 0 || $minAge > $maxAge) {
            throw new InvalidArgumentException(sprintf(
                'Faker received invalid age range: minAge=%d, maxAge=%d.',
                $minAge,
                $maxAge,
            ));
        }

        return [$minAge, $maxAge];
    }

    /**
     * Clip an existing contiguous synthetic date range only on explicit age selection.
     * Each day of the range must round-trip. Explicit dates retain precedence.
     *
     * @return array{DateTimeImmutable, DateTimeImmutable}
     */
    public static function constrainDates(
        DateTimeImmutable $first,
        DateTimeImmutable $last,
        DateTimeImmutable $now,
        #[\SensitiveParameter] ?DateTimeImmutable $birthDate,
        ?int $minAge,
        ?int $maxAge,
    ): array {
        if ($minAge === null && $maxAge === null) {
            return [$first, $last];
        }
        [$minAge, $maxAge] = self::resolveAgeRange($minAge, $maxAge);
        if ($birthDate !== null) {
            return [$first, $last];
        }

        return self::carriedAgeWindow($now, $minAge, $maxAge, $first, $last, static fn (): bool => true)
            ?? throw new InvalidArgumentException('No supported birth date satisfies the age bounds.');
    }

    /**
     * An explicit birth date as a faker uses it: pinned to midnight UTC (its civil
     * date kept, {@see toUtcMidnight()}) and refused when it is after `$now`. No
     * identifier carries a birth that has not happened (future-date check, Deterministic generation and time), so the
     * request is impossible for every seed.
     *
     * @param DateTimeImmutable $now        the faker's reference day ({@see today()})
     * @param string            $identifier the identifier's name, for the message
     *
     * @throws InvalidArgumentException when the date is after `$now`, or outside the
     *                                  dates {@see toUtcMidnight()} can pin
     */
    public static function explicitBirthDate(DateTimeImmutable $birthDate, DateTimeImmutable $now, string $identifier): DateTimeImmutable
    {
        $date = self::toUtcMidnight($birthDate);

        if ($date > $now) {
            throw new InvalidArgumentException(sprintf(
                'Faker cannot produce a %s for future birth date %s (now=%s).',
                $identifier,
                $date->format('Y-m-d'),
                date_format($now, 'Y-m-d'),
            ));
        }

        return $date;
    }

    /**
     * Draw a uniform birth date whose age at $now lies in [minAge, maxAge],
     * returned at midnight UTC. Consumes one call to {@see Random::nextInt()}.
     *
     * @throws InvalidArgumentException when the full age window has no representable UTC calendar endpoints
     */
    public static function birthDateInAgeRange(Random $rng, DateTimeImmutable $now, int $minAge, int $maxAge): DateTimeImmutable
    {
        $range = self::drawRange($now, $minAge, $maxAge) ?? throw new InvalidArgumentException(sprintf(
            'Faker cannot draw a birth date for the age window [%d, %d] at %s: it has no 64-bit timestamp form.',
            $minAge,
            $maxAge,
            date_format($now, 'Y-m-d'),
        ));

        return self::draw($rng, $range[0], $range[1]);
    }

    /**
     * The part of the age window [minAge, maxAge] at `$now` that an identifier
     * can carry, as its first and last day — or null when it carries none of it.
     *
     * The reference and both bounds keep their written civil dates, pinned
     * to midnight UTC. `[$from, $until]` bounds every date the identifier can
     * carry (its century table), and `$carries` decides each date inside it.
     * The carried dates must form one run ending at `$until` or `$now`, whichever is earlier
     * — true of every encoding here, because the only ambiguity, the century of a
     * foreign-resident CNP, always resolves to the most recent reading. So the
     * window holds a carried date exactly when its last day is one, and that is
     * the only date this tests.
     *
     * Ages are only turned into dates inside `[$from, $until]`: an age reaching
     * past `$from` clips to it without date arithmetic, because `now - N years`
     * wraps the 64-bit timestamp for an N above ~2.9 × 10¹¹ (and `PHP_INT_MAX + 1`
     * is a float).
     *
     * @param Closure(DateTimeImmutable): bool $carries whether the identifier carries a (midnight-UTC) birth date
     *
     * @return array{DateTimeImmutable, DateTimeImmutable}|null
     *
     * @throws InvalidArgumentException for invalid ages or a date outside the supported calendar
     */
    public static function carriedAgeWindow(
        DateTimeImmutable $now,
        int $minAge,
        int $maxAge,
        DateTimeImmutable $from,
        DateTimeImmutable $until,
        Closure $carries,
    ): ?array {
        [$minAge, $maxAge] = self::resolveAgeRange($minAge, $maxAge);
        $now = self::toUtcMidnight($now);
        $from = self::toUtcMidnight($from);
        $until = self::toUtcMidnight($until);
        $reach = self::civilAge($now, (int) $from->format('Y'), (int) $from->format('n'), (int) $from->format('j'));
        if ($minAge > $reach) {
            return null; // even the youngest permitted birth precedes the first carried day
        }

        $latest = self::anniversary($now, $minAge);
        if ($latest > $until) {
            $latest = $until;
        }

        $earliest = $from;
        if ($maxAge < $reach) {
            $oldest = self::anniversary($now, $maxAge + 1)->modify('+1 day');
            if ($oldest > $from) {
                $earliest = $oldest;
            }
        }

        if ($earliest > $latest || ! $carries($latest)) {
            return null;
        }

        return [$earliest, $latest];
    }

    /**
     * Draw a uniform birth date from the carried part of an age window.
     *
     * Keep the first draw when the full age window can be represented and the
     * identifier carries the selected day. Otherwise draw from the carried
     * interval. An unrepresentable full window consumes no preliminary draw.
     *
     * @param array{DateTimeImmutable, DateTimeImmutable} $window  the non-null result of {@see carriedAgeWindow()} for this reference day, age range and predicate
     * @param Closure(DateTimeImmutable): bool            $carries whether the identifier carries a (midnight-UTC) birth date
     */
    public static function carriedBirthDateInAgeRange(
        Random $rng,
        DateTimeImmutable $now,
        int $minAge,
        int $maxAge,
        array $window,
        Closure $carries,
    ): DateTimeImmutable {
        [$earliest, $latest] = $window;

        $range = self::drawRange($now, $minAge, $maxAge);
        if ($range !== null) {
            $date = self::draw($rng, $range[0], $range[1]);
            if ($date >= $earliest && $date <= $latest && $carries($date)) {
                return $date;
            }
        }

        $lastDay = intdiv($latest->getTimestamp(), 86400);
        $firstDay = self::firstCarried(intdiv($earliest->getTimestamp(), 86400), $lastDay, $carries);

        return self::draw($rng, $firstDay, $lastDay);
    }

    /**
     * Both inclusive UTC day numbers, or null when any day of the requested
     * age window falls before the first representable midnight.
     *
     * @return array{int, int}|null
     */
    private static function drawRange(DateTimeImmutable $now, int $minAge, int $maxAge): ?array
    {
        $now = self::toUtcMidnight($now);
        [$year, $month, $day] = self::FIRST_DAY;
        // If the day before FIRST_DAY is still in range, the full window cannot be drawn.
        if ($minAge < 0 || $minAge > $maxAge || $maxAge >= self::civilAge($now, $year, $month, $day - 1)) {
            return null;
        }

        // When the first permitted birthday is FIRST_DAY, its preceding
        // midnight is outside the timestamp domain. Construct that endpoint directly.
        $earliest = $maxAge === self::civilAge($now, $year, $month, $day)
            ? $now->setDate($year, $month, $day)
            : self::anniversary($now, $maxAge + 1)->modify('+1 day');
        $latest = self::anniversary($now, $minAge);

        // Each UTC midnight fits an int. The difference of their timestamps
        // can overflow even though the two day numbers and their difference fit.
        return [intdiv($earliest->getTimestamp(), 86400), intdiv($latest->getTimestamp(), 86400)];
    }

    private static function draw(Random $rng, int $firstDay, int $lastDay): DateTimeImmutable
    {
        return self::utcDay($rng->nextInt($firstDay, $lastDay));
    }

    /**
     * The first carried UTC day. The carried days form one run ending at $high.
     *
     * @param Closure(DateTimeImmutable): bool $carries
     */
    private static function firstCarried(int $low, int $high, Closure $carries): int
    {
        while ($low < $high) {
            $middle = $low + intdiv($high - $low, 2);
            if ($carries(self::utcDay($middle))) {
                $high = $middle;
            } else {
                $low = $middle + 1;
            }
        }

        return $low;
    }

    private static function utcDay(int $day): DateTimeImmutable
    {
        // Parsing an @ timestamp in January or February of year zero can lose a day on PHP 8.3.
        return (new DateTimeImmutable('1970-01-01', new DateTimeZone('UTC')))->setTimestamp($day * 86400);
    }

    /**
     * The calendar date $yearsBack years before $now, at year granularity. When
     * $now is 29 February and the target year is not a leap year — the only
     * (month, day) with no counterpart — it clamps to 28 February rather than
     * letting a `-N years` shift roll it into 1 March.
     */
    private static function anniversary(DateTimeImmutable $now, int $yearsBack): DateTimeImmutable
    {
        $year = (int) $now->format('Y') - $yearsBack;
        $month = (int) $now->format('n');
        $day = (int) $now->format('j');

        if ($month === 2 && $day === 29 && ! self::isLeapYear($year)) {
            $day = 28;
        }

        return $now->setDate($year, $month, $day);
    }

    private static function isLeapYear(int $year): bool
    {
        // Gregorian leap years repeat every 400 years, including year zero and negative years.
        // The equivalent year here is always in 1..799, which checkdate accepts.
        return checkdate(2, 29, 400 + $year % 400);
    }

    private static function civilAge(DateTimeImmutable $now, int $birthYear, int $birthMonth, int $birthDay): int
    {
        $years = (int) $now->format('Y') - $birthYear;
        $beforeBirthday = [(int) $now->format('n'), (int) $now->format('j')] < [$birthMonth, $birthDay];

        return $beforeBirthday ? $years - 1 : $years;
    }
}
