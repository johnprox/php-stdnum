<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

use DateTimeImmutable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Semantic\EncodedSex;

/**
 * The shared Estonian / Lithuanian personal-code decode + check digit.
 *
 * Eleven digits `G YYMMDD SSS C`: a leading digit `G` that jointly encodes the
 * **century and sex** (`1,2` → 1800s, `3,4` → 1900s, `5,6` → 2000s; odd = male,
 * even = female), a `YYMMDD` birth date, a 3-digit serial and a two-pass mod-11
 * check digit. The check digit multiplies the first ten digits
 * by the weights `1 2 3 4 5 6 7 8 9 1`; if that residue is 10 it recomputes with
 * `3 4 5 6 7 8 9 1 2 3`; then takes `mod 10`.
 *
 * The two countries differ on `7` and `8`. Estonia's regulation in force (RT I,
 * 19.11.2025, 3, § 4) lists the meanings `1`–`6` itself, so for Estonia `7` and `8`
 * name no century (docs/reference/ee.md#ee-isikukood-provenance). Lithuania's legal acts give no values: the Law on the
 * Population Register says the first digit "corresponds to sex and century of birth"
 * and the Regulations leave the structure to the standard LST 1185-91, which was not
 * read; "1 to 6" is only the OECD TIN sheet's. So for Lithuania `7` and `8` keep the
 * 2100s reading of the century pairs — an unsourced extrapolation, declared as
 * `lt-asmens-century-7-8` (docs/reference/lt.md#lt-asmens-kodas-provenance).
 *
 * This is the single source of that logic, shared by the Estonian isikukood
 * ({@see \Stdnum\EE\Isikukood}) and the Lithuanian asmens kodas
 * ({@see \Stdnum\LT\AsmensKodas}) — python-stdnum's `lt/asmens` likewise imports
 * `calc_check_digit` and `get_birth_date` from `ee/ik`. The two schemes share this
 * mechanism, and neither type accepts a leading `9`: Estonia rejects it as an
 * invalid component, and in Lithuania a `9`-led code is the separately issued ILTU
 * foreigner code, which {@see \Stdnum\LT\AsmensKodas} reports as an unsupported
 * identifier class (lt.asmens_kodas, ILTU register scope). So the helper exposes the
 * resolved century (**null** for a leading `0` or `9`, and for `7`/`8` unless the caller
 * asks for the 2100s reading) and
 * the birth-date result **separately**, letting each caller apply its own policy.
 * The calendar + future-date check test is delegated to {@see BirthDate}.
 *
 * Precondition: `$digits` is an 11-digit numeric string. Callers dispatch on
 * length (and reject non-digits) before calling.
 *
 * @internal
 */
final class EstonianLithuanianCode
{
    /** First-pass check-digit weights over the first ten digits. */
    private const WEIGHTS_1 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 1];

    /** Second-pass weights, used when the first pass yields a residue of 10. */
    private const WEIGHTS_2 = [3, 4, 5, 6, 7, 8, 9, 1, 2, 3];

    private function __construct(
        /** True when the two-pass mod-11 check digit matches — independent of the date. */
        public readonly bool $checkDigitValid,
        /** The century the leading digit names (1800–2100), or null when it names none. */
        #[\SensitiveParameter] public readonly ?int $century,
        /** The decoded birth date + calendar/future-date check result, or null when no century resolves. */
        #[\SensitiveParameter] public readonly ?BirthDate $birthDate,
    ) {
    }

    /**
     * @param string             $digits         An 11-digit numeric code.
     * @param ?DateTimeImmutable  $now            Reference "today" for future-date check; defaults to the current UTC time.
     * @param bool               $sevenEightAre2100s Read a leading `7`/`8` as the 2100s (Lithuania), not as no century (Estonia).
     */
    public static function check(#[\SensitiveParameter] string $digits, ?DateTimeImmutable $now = null, bool $sevenEightAre2100s = false): self
    {
        $checkDigitValid = self::checkDigit($digits) === (int) $digits[10];

        $century = self::centuryFor($digits[0], $sevenEightAre2100s);
        $birthDate = null;
        if ($century !== null) {
            $year = $century + (int) substr($digits, 1, 2);
            $month = (int) substr($digits, 3, 2);
            $day = (int) substr($digits, 5, 2);
            $birthDate = BirthDate::check($year, $month, $day, $now);
        }

        return new self($checkDigitValid, $century, $birthDate);
    }

    /**
     * The century named by the leading digit: `1,2` → 1800, `3,4` → 1900, `5,6` →
     * 2000, and `7,8` → 2100 only when `$sevenEightAre2100s`; null otherwise (`0`
     * and `9` name none).
     */
    public static function centuryFor(#[\SensitiveParameter] string $leadingDigit, bool $sevenEightAre2100s = false): ?int
    {
        return match ($leadingDigit) {
            '1', '2' => 1800,
            '3', '4' => 1900,
            '5', '6' => 2000,
            '7', '8' => $sevenEightAre2100s ? 2100 : null,
            default => null,
        };
    }

    /** Already validated ordinary code (leading digit 1–6). */
    public static function ordinaryBirthDate(#[\SensitiveParameter] string $digits): DateTimeImmutable
    {
        $year = self::centuryFor($digits[0]) + (int) substr($digits, 1, 2);

        return (new DateTimeImmutable('1970-01-01 UTC'))->setDate($year, (int) substr($digits, 3, 2), (int) substr($digits, 5, 2));
    }

    /** Already validated ordinary code (leading digit 1–6). */
    public static function ordinarySex(#[\SensitiveParameter] string $digits): EncodedSex
    {
        return (int) $digits[0] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    /**
     * The two-pass mod-11 check digit over the first ten digits.
     */
    private static function checkDigit(#[\SensitiveParameter] string $digits): int
    {
        $check = Weighted::sum($digits, self::WEIGHTS_1) % 11;
        if ($check === 10) {
            $check = Weighted::sum($digits, self::WEIGHTS_2) % 11;
        }

        return $check % 10;
    }
}
