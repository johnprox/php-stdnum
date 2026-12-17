<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

use DateTimeImmutable;
use Stdnum\Algorithm\Weighted;

/**
 * The shared Bulgarian **ЕГН** (EGN, единен граждански номер — the national
 * identity/birth number) decode + checksum.
 *
 * Ten digits: `YYMMDD` + a 3-digit serial + a check digit. The month encodes the
 * period. Validation uses +40 for 2000–2099, +20 for pre-1900 (projected
 * onto 1800–1899), otherwise 1900–1999. The check digit is a weighted mod-11
 * (`Σ wᵢ·dᵢ mod 11 mod 10`, weights `2,4,8,5,10,9,7,3,6`).
 *
 * This is the single source of that logic, shared by the standalone EGN
 * ({@see \Stdnum\BG\Egn}) and the Bulgarian VAT ({@see \Stdnum\BG\Vat}), whose
 * 10-digit form validates when the number matches the EGN scheme *or* the PNF /
 * "other" schemes (docs/reference/bg.md#bg-vat-provenance). It exposes the checksum and the birth-date results
 * **separately** so each caller can apply its own policy — the VAT number folds
 * future-date check into the EGN term only, while a bad EGN checksum there is not fatal
 * (the number may still be a PNF). The calendar + future-date check test is delegated to
 * {@see BirthDate}.
 *
 * Precondition: `$digits` is a 10-digit numeric string. Callers dispatch on
 * length (and reject non-digits) before calling.
 *
 * @internal
 */
final class BulgarianEgn
{
    /** EGN check-digit weights over the first nine digits (docs/reference/bg.md#bg-vat-provenance). */
    private const WEIGHTS = [2, 4, 8, 5, 10, 9, 7, 3, 6];

    private function __construct(
        /** True when the weighted mod-11 check digit matches — independent of the date. */
        public readonly bool $checksumValid,
        /** The decoded birth date + calendar/future-date check result (`->date`, `->violation`, `->reference`). */
        #[\SensitiveParameter] public readonly BirthDate $birthDate,
    ) {
    }

    /**
     * True when the EGN is fully valid: the checksum matches *and* the birth date
     * is a real, non-future calendar date.
     */
    public function isValid(): bool
    {
        return $this->checksumValid && $this->birthDate->violation === null;
    }

    /**
     * @param string             $digits A 10-digit numeric EGN string.
     * @param ?DateTimeImmutable  $now    Reference "today" for future-date check; defaults to the current UTC time.
     */
    public static function check(#[\SensitiveParameter] string $digits, ?DateTimeImmutable $now = null): self
    {
        $checksumValid = (Weighted::sum($digits, self::WEIGHTS) % 11 % 10) === (int) $digits[9];

        [$year, $month, $day] = self::dateParts($digits);

        return new self($checksumValid, BirthDate::check($year, $month, $day, $now));
    }

    /**
     * The validator projects the entire pre-1900 band onto 1800–1899.
     *
     * @return array{int, int, int} Projected year, month and day.
     */
    public static function dateParts(#[\SensitiveParameter] string $digits): array
    {
        $year = 1900 + (int) substr($digits, 0, 2);
        $month = (int) substr($digits, 2, 2);
        $day = (int) substr($digits, 4, 2);
        if ($month > 40) {
            $year += 100;
            $month -= 40;
        } elseif ($month > 20) {
            $year -= 100;
            $month -= 20;
        }

        return [$year, $month, $day];
    }
}
