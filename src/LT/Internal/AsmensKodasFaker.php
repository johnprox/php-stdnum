<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LT\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\Algorithm\Weighted;
use Stdnum\LT\AsmensKodas;
use Stdnum\Support\Fake;

/** @internal Ordinary1..6 personal codes; no7/8 extrapolation or ILTU generation. */
final class AsmensKodasFaker
{
    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): AsmensKodas {
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('Asmens kodas Faker sex must be male or female.');
        }
        $now = Fake::today($now);
        $first = new DateTimeImmutable('1800-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2099-12-31', new DateTimeZone('UTC'));
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'asmens kodas');
            if ($birthDate < $first || $birthDate > $last) {
                throw new InvalidArgumentException('Asmens kodas Faker carries ordinary births from1800-01-01 to2099-12-31.');
            }
        } elseif ($now < $first) {
            throw new InvalidArgumentException('Asmens kodas Faker has no supported birth date at this reference day.');
        }
        $last = min($last, $now);

        // All impossible requests have been refused before creating the PRNG.
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        $leading = 2 * (intdiv((int) $birthDate->format('Y'), 100) - 18) + ($sex === 'male' ? 1 : 2);
        $body = $leading.$birthDate->format('ymd').sprintf('%03d', $rng->nextInt(1, 999));
        $check = Weighted::sum($body, [1, 2, 3, 4, 5, 6, 7, 8, 9, 1]) % 11;
        if ($check === 10) {
            $check = Weighted::sum($body, [3, 4, 5, 6, 7, 8, 9, 1, 2, 3]) % 11;
        }

        return new AsmensKodas($body.($check % 10), $now);
    }
}
