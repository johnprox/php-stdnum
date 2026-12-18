<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\BE\Bis;
use Stdnum\Support\Fake;
use Stdnum\Support\Mod97Complement;

/** @internal Complete-date, known-sex form: Royal Decree 8 February 1991 arts 1–4. */
final class BisFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): Bis {
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('BIS Faker sex must be male or female.');
        }
        $now = Fake::today($now);
        $first = new DateTimeImmutable('1900-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2099-12-31', new DateTimeZone('UTC'));
        if ($now < $last) {
            $last = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'BIS');
        }
        if ($last < $first || ($birthDate !== null && ($birthDate < $first || $birthDate > $last))) {
            throw new InvalidArgumentException('BIS Faker requires a nonfuture complete date in 1900-2099.');
        }

        // Only the 20xx control convention yields a definitive birth century.
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates(new DateTimeImmutable('2000-01-01 UTC'), $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        // Art. 3 supplies parity over a three-digit counter, with no RRN 000/999 ban.
        $counter = 2 * $rng->nextInt(0, 499) + ($sex === 'male' ? 1 : 0);
        $body = sprintf('%02d%02d%02d%03d', (int) $birthDate->format('y'), (int) $birthDate->format('n') + 40, (int) $birthDate->format('j'), $counter);
        $controlled = ((int) $birthDate->format('Y') >= 2000 ? '2' : '').$body;

        return new Bis($body.sprintf('%02d', Mod97Complement::of($controlled)), $now);
    }
}
