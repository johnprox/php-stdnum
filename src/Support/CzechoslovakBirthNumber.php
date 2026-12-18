<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

use DateTimeImmutable;

/**
 * The **genuinely shared mechanism** of the Czech and Slovak rodné číslo (RČ) —
 * and nothing else. Until the 1993 split Czechoslovakia issued one scheme, so two
 * things are provably identical in both current primary texts and are shared
 * here; everything that *differs* (month bands, serial rules, reason mapping)
 * stays in {@see \Stdnum\CZ\Rc} / {@see \Stdnum\SK\Rc} respectively (Portability and shared primitives,
 * "share mechanism, not policy"). This class deliberately carries **no policy**:
 * it does not decode the month, does not know about the Czech `+20` extension or
 * the Czech `000`-serial rule, and never validates a whole number.
 *
 * The prior version blended both countries' policies into one `check()` and was
 * wrong for both (it modulo-normalised impossible months, applied the Czech `+20`
 * band to Slovakia, permitted the Czech-forbidden `000` serial, mis-decoded the
 * `18YY` branch, and kept an ungated `mod-11 mod-10` checksum exception). That
 * method is gone.
 *
 * @internal
 */
final class CzechoslovakBirthNumber
{
    /**
     * Resolve the four-digit birth year from the two-digit prefix and the number
     * length. The `YY = 53/54` century seam is derived identically from each
     * authority's own 1 January 1954 nine-/ten-digit boundary — Czech ČSSZ
     * *Standardní kontrola* ("délka koncovky = 3 … ROK > 53 → 18RR jinak 19RR;
     * délka koncovky = 4 … ROK > 53 → 19RR jinak 20RR") and Slovak Act 301/1995
     * §2(4)–(5) (nine-digit ⇔ born ≤ 31 Dec 1953, ten-digit ⇔ born ≥ 1 Jan 1954):
     *
     *   9-digit  (born ≤ 1953):  YY > 53 → 1800 + YY, else 1900 + YY
     *   10-digit (born ≥ 1954):  YY > 53 → 1900 + YY, else 2000 + YY
     */
    public static function resolveYear(#[\SensitiveParameter] int $yy, #[\SensitiveParameter] int $length): int
    {
        if ($length === 9) {
            return $yy > 53 ? 1800 + $yy : 1900 + $yy;
        }

        return $yy > 53 ? 1900 + $yy : 2000 + $yy;
    }

    /** Already validated RČ with its country-specific month offsets removed. */
    public static function birthDate(#[\SensitiveParameter] string $digits, #[\SensitiveParameter] int $month): DateTimeImmutable
    {
        $year = self::resolveYear((int) substr($digits, 0, 2), strlen($digits));

        return (new DateTimeImmutable('1970-01-01 UTC'))->setDate($year, $month, (int) substr($digits, 4, 2));
    }

    /**
     * The ten-digit checksum: the **whole** ten-digit number must be divisible by
     * 11 with no remainder — Czech ČSSZ *Standardní kontrola* test 12 ("délka RČ =
     * 10 a zároveň RČ není dělitelné 11 → chyba") and Slovak Act 301/1995 §2(5)
     * ("celé desaťmiestne rodné číslo musí byť bezo zvyšku deliteľné číslom 11").
     * This shared mechanism stays **strict**, and the historical `mod-11 == 10 →
     * check-digit 0` cohort is handled as *policy* by the country that documents
     * it — {@see \Stdnum\CZ\Rc::isHistoricalRemainderTenCohort()} — rather than
     * here (Portability and shared primitives: share mechanism, not policy). That split is the whole point:
     * the two countries genuinely differ.
     *
     * On the **Czech** side the cohort is real and still registered. MZ ČR's DASTA
     * data standard states the assignment rule, citing FSÚ ČVK 2898/1985 (~1000
     * numbers through 1985), and the MV ČR register specification *requires* the
     * register to accept an assigned number that *"není dělitelné jedenácti beze
     * zbytku"*. Treating it as a declared coverage gap — the previous posture —
     * did not change the `invalid_checksum` the API returned to applications, so
     * living holders were still told their identifier was a typo.
     *
     * On the **Slovak** side such a number is actively renumbered: Act 301/1995
     * §8(1)(a) requires the ministry to change a number that does not satisfy §2,
     * and §10(1) preserves pre-1996 numbers only if they do. So it must NOT be
     * accepted there (cz.rc/sk.rc).
     *
     * Folded over the decimal string so it is exact on 32-bit builds.
     */
    public static function checksumOk(#[\SensitiveParameter] string $tenDigits): bool
    {
        return modDecimalString($tenDigits, 11) === 0;
    }
}
