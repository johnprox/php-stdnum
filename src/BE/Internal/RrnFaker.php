<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\BE\Rrn;
use Stdnum\Support\Fake;
use Stdnum\Support\Mod97Complement;

/** @internal Complete ordinary dates only; IBZ I.T.000 (15.05.2016). */
final class RrnFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): Rrn {
        $now = Fake::today($now);
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('RRN Faker sex must be male or female.');
        }
        $first = new DateTimeImmutable('1900-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2099-12-31', new DateTimeZone('UTC'));
        if ($now < $last) {
            $last = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'RRN');
        }
        if ($last < $first || ($birthDate !== null && ($birthDate < $first || $birthDate > $last))) {
            throw new InvalidArgumentException('RRN Faker requires a nonfuture complete date in 1900-2099.');
        }

        // Only the 20xx control convention yields a definitive birth century.
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates(new DateTimeImmutable('2000-01-01 UTC'), $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        // Both parities contain 499 counters: male 001..997, female 002..998.
        $counter = 2 * $rng->nextInt(0, 498) + ($sex === 'male' ? 1 : 2);
        $body = $birthDate->format('ymd').sprintf('%03d', $counter);
        $controlled = ((int) $birthDate->format('Y') >= 2000 ? '2' : '').$body;

        return new Rrn($body.sprintf('%02d', Mod97Complement::of($controlled)), $now);
    }
}
