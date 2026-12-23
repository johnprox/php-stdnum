<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IT\CodiceFiscale\Internal;

/**
 * @internal
 *
 * Codice Fiscale control character (D.M. 23/12/1976 art. 7). This is an
 * IT-local algorithm — a position-parity table lookup mod 26, wholly unlike the
 * numeric weighted sums of the RO/PL checksums, so it deliberately does not go
 * through {@see \Stdnum\Algorithm\Weighted}.
 *
 * Each of the first 15 characters contributes a value: characters in odd
 * 1-indexed positions (1, 3, …, 15) via the {@see ODD} table, even positions
 * (2, 4, …, 14) via their plain value (digit face value, or letter index A=0…
 * Z=25). The sum mod 26 maps back to a letter A…Z. Digits and letters share one
 * value space (A↔0 … J↔9) so omocodia-substituted numeric positions score
 * consistently.
 *
 * Verified against DG TAXUD's published sample DMLPRY77D15H501F (check F; FS-TIN v7.00, Italy).
 */
final class CheckChar
{
    private const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    /**
     * Values for characters in odd 1-indexed positions, indexed by the plain
     * value (0–9 for digits, 0–25 for letters A–Z).
     *
     * @var list<int>
     */
    private const ODD = [
        1, 0, 5, 7, 9, 13, 15, 17, 19, 21, 2, 4, 18, 20, 11, 3, 6, 8,
        12, 14, 16, 10, 22, 25, 24, 23,
    ];

    /**
     * Compute the control character for the first 15 characters of a Codice
     * Fiscale. The caller guarantees they are 15 uppercase [A-Z0-9] characters.
     */
    public static function compute(#[\SensitiveParameter] string $first15): string
    {
        $sum = 0;
        for ($i = 0; $i < 15; $i++) {
            $value = self::plainValue($first15[$i]);
            // 0-indexed even ⇒ 1-indexed odd position ⇒ ODD table.
            $sum += $i % 2 === 0 ? self::ODD[$value] : $value;
        }

        return self::ALPHABET[$sum % 26];
    }

    public static function validate(#[\SensitiveParameter] string $cf16): bool
    {
        if (strlen($cf16) !== 16) {
            return false;
        }

        return self::compute(substr($cf16, 0, 15)) === $cf16[15];
    }

    /**
     * Plain value: a digit's face value (0–9) or a letter's alphabet index
     * (A=0 … Z=25).
     */
    private static function plainValue(#[\SensitiveParameter] string $char): int
    {
        // compute() supplies one byte. Preserve the historical first-byte and
        // empty-string values even when a direct probe breaks that precondition.
        $byte = ord($char[0] ?? "\0");

        return $byte - (ctype_digit($char) ? 48 : 65);
    }
}
