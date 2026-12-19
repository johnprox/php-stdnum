<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FI\Internal;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use Stdnum\FI\Hetu;
use Stdnum\Support\Fake;

/** @internal Ordinary range 002..899; DVV guidance and Decree 128/2010 §2. */
final class HetuFaker
{
    private const CONTROL_CHARS = '0123456789ABCDEFHJKLMNPRSTUVWXY';

    public static function build(
        ?DateTimeImmutable $birthDate,
        ?string $sex,
        ?int $seed,
        ?DateTimeImmutable $now,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): Hetu {
        if ($sex !== null && $sex !== 'male' && $sex !== 'female') {
            throw new InvalidArgumentException('HETU Faker sex must be male or female.');
        }
        $now = Fake::today($now);
        $first = new DateTimeImmutable('1800-01-01', new DateTimeZone('UTC'));
        $last = new DateTimeImmutable('2099-12-31', new DateTimeZone('UTC'));
        if ($now < $last) {
            $last = $now;
        }
        if ($birthDate !== null) {
            $birthDate = Fake::explicitBirthDate($birthDate, $now, 'HETU');
        }
        if ($last < $first || ($birthDate !== null && ($birthDate < $first || $birthDate > $last))) {
            throw new InvalidArgumentException('HETU Faker requires a nonfuture complete date in 1800-2099.');
        }

        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $now, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $birthDate ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sex ??= $rng->nextInt(0, 1) === 0 ? 'male' : 'female';
        // Each parity has 449 ordinary individual numbers: 002..898 or 003..899.
        $individual = sprintf('%03d', 2 * $rng->nextInt(0, 448) + ($sex === 'male' ? 3 : 2));
        $date = $birthDate->format('dmy');
        $marker = match (true) {
            (int) $birthDate->format('Y') < 1900 => '+',
            (int) $birthDate->format('Y') < 2000 => '-',
            default => 'A',
        };
        $check = self::CONTROL_CHARS[(int) ($date.$individual) % 31];

        return new Hetu($date.$marker.$individual.$check, $now);
    }
}
