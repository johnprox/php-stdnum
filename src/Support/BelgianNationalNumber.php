<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

/**
 * The check-number-and-century mechanism shared by the two Belgian national
 * numbers — the Rijksregisternummer ({@see \Stdnum\BE\Rrn}) and the BIS number
 * ({@see \Stdnum\BE\Bis}) — which are constructed identically (Royal Decree of
 * 8 February 1991, Art. 4, and its 13 October 1998 amendment): eleven digits
 * whose last two are the {@see Mod97Complement} control over the first nine, and
 * where the control selects the validation convention. The earlier series
 * uses the nine digits, the series from 2000 prepends a `2`. The two differ
 * by a fixed non-zero offset mod 97 (prepending `2` adds `2·10⁹ ≡ 68 (mod 97)`),
 * so at most one convention matches — never both.
 *
 * The result is a validation base year or `null` when neither convention matches
 * (docs/development/architecture.md#portability-and-shared-primitives).
 * An unprefixed birth date can represent either 18xx or 19xx. The BIS +60
 * creation date accepts either control convention. Everything that differs between the two
 * identifiers stays in each type — the RRN's `00..12` month field versus the
 * BIS's `+20`/`+40`/`+60` bands, their date and
 * corroboration policy, and above all **which exception** a checksum failure
 * raises: the caller maps `null` to its own `invalidChecksum`. This is the
 * `CzechoslovakBirthNumber` shape — a shared unit returns a value and lets each
 * caller decide what it means. be.rrn.
 *
 * @internal
 */
final class BelgianNationalNumber
{
    /**
     * The validation base year (`1900` or `2000`) the control selects, or
     * `null` when the control matches neither convention (a checksum failure the
     * caller reports in its own vocabulary).
     *
     * Precondition: `$normalized` is eleven decimal digits; the caller validates
     * the format and length first.
     */
    public static function resolveCentury(#[\SensitiveParameter] string $normalized): ?int
    {
        $first9 = substr($normalized, 0, 9);
        $check = (int) substr($normalized, 9, 2);

        if (Mod97Complement::of($first9) === $check) {
            return 1900;
        }
        if (Mod97Complement::of('2'.$first9) === $check) {
            return 2000;
        }

        return null;
    }
}
