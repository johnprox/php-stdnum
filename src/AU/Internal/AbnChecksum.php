<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AU\Internal;

use Stdnum\Algorithm\Weighted;

/** @internal ABR's eleven-digit ABN verification equation (docs/reference/au.md#au-abn-provenance). */
final class AbnChecksum
{
    private const WEIGHTS = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];

    /** The caller supplies exactly nine body digits. */
    public static function uniquePair(#[\SensitiveParameter] string $body): ?string
    {
        // For a leading pair p and body sum b, p - 10 + b must be
        // divisible by 89. Residues 0..10 yield two pairs 89 apart.
        $residue = Weighted::sum('00'.$body, self::WEIGHTS) % 89;

        return $residue <= 10 ? null : (string) (99 - $residue);
    }

    /** The caller has checked the eleven ASCII digits. */
    public static function passes(#[\SensitiveParameter] string $value): bool
    {
        // Subtracting the first position's weight is exactly the issuer's
        // first-digit decrement, including when that digit is zero.
        return (Weighted::sum($value, self::WEIGHTS) - 10) % 89 === 0;
    }
}
