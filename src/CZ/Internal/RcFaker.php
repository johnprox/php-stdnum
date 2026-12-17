<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CZ\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\CZ\Rc;
use Stdnum\Support\Fake;

/** @internal Ordinary complete-date RČ; Act133/2000 §13 and MV formation guidance. */
final class RcFaker
{
    /**
     * The personal DIČ subset starts at1900 to avoid the national VAT parser's
     * nine-digit leading6 VČP branch. The RČ subset itself starts at1854.
     */
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        bool $forVat = false,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): Rc {
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('Czech RČ Faker sex must be male or female.');
        }
        $now = Fake::today($now);
        $from = new DateTimeImmutable($forVat ? '1900-01-01' : '1854-01-01', new DateTimeZone('UTC'));
        $until = new DateTimeImmutable('2053-12-31', new DateTimeZone('UTC'));
        if ($now < $from) {
            throw new InvalidArgumentException('Czech RČ Faker reference day precedes its complete-date generation domain.');
        }
        if ($now < $until) {
            $until = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'Czech RČ');
            if ($birthDate < $from || $birthDate > $until) {
                throw new InvalidArgumentException('Czech RČ Faker birthDate is outside its complete-date generation domain.');
            }
        }

        // Fixed draw order: sex, date, suffix; supplied options skip their draw.
        if ($minAge !== null || $maxAge !== null) {
            [$from, $until] = Fake::constrainDates($from, $until, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        $birthDate ??= $from->modify('+'.$rng->nextInt(0, (int) $from->diff($until)->days).' days');
        $prefix = sprintf('%02d%02d%02d', (int) $birthDate->format('y'), (int) $birthDate->format('n') + ($sex === 'female' ? 50 : 0), (int) $birthDate->format('j'));
        if ((int) $birthDate->format('Y') <= 1953) {
            return new Rc($prefix.sprintf('%03d', $rng->nextInt(1, 999)), $now);
        }

        // Every ordinary ten-digit value is divisible by11. Choose directly from
        // the finite progression of nonzero four-digit suffixes, without the
        // historical remainder10/control0 exception or the retired0000 ending.
        $base = (int) $prefix * 10000;
        $first = 11 - $base % 11;
        $suffix = $first + 11 * $rng->nextInt(0, intdiv(9999 - $first, 11));

        return new Rc($prefix.sprintf('%04d', $suffix), $now);
    }
}
