<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CZ;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\CZ\Internal\RcFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\CzechoslovakBirthNumber;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;

use function Stdnum\Support\modDecimalString;

use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Czech rodné číslo (RČ, birth number) value object — the Czech national
 * identifier.
 *
 * Nine or ten digits: `YYMMDD` + a serial. Decoded per the Czech Social Security
 * Administration's *Standardní kontrola rodného čísla*: the month carries `+50`
 * for women and a further `+20` for the Czech **RČ+** serial-overflow band
 * (post-2004), removed by conditional subtraction, after which it must be a real
 * month 1–12; a nine-digit serial `000` is inadmissible; nine-digit numbers were
 * issued only until the 1 January 1954 seam (`YY > 53 → 18YY`); and a ten-digit
 * number's **whole value must be divisible by 11**, except the historical cohort
 * whose first nine digits leave remainder 10 and whose check digit is `0`, which
 * the Czech state documents and still registers ({@see isHistoricalRemainderTenCohort()};
 * Authority and scope, Civil number component and presentation limits). The `+20` band and the `000` rule are Czech policy and live here;
 * only the century seam and the mod-11 check are the shared
 * {@see CzechoslovakBirthNumber} mechanism — the Slovak scheme differs (Portability and shared primitives,
 * cz.rc, sk.rc).
 *
 * The `+20`/`+70` RČ+ overflow band is applied to **ten-digit numbers only**: MZ
 * ČR defines that additional allocation set as *"rodné číslo je desetimístné
 * číslo"* under zákon 133/2000 Sb. § 13 odst. 5, while the nine-digit pre-1954
 * form is defined separately, in § 13 odst. 4, and carries only `+50` (docs/reference/eu.md#national-civil-number-rules).
 *
 * The RČ **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the
 * Czech VAT number ({@see Vat}), which merely *admits* an RČ as one of its
 * individual forms. **the future-date check applies** (the documented birth-date policy / cz.vat): a birth date
 * after `now` is rejected — a deliberate divergence from python-stdnum `cz/rc`,
 * which does not future-check. `now` is injectable.
 *
 * Input may carry `/` and whitespace; both are stripped. Provenance: the RČ
 * structure and mod-11 check are corroborated (cz.vat / cz.rc).
 * The remainder-10 exception carrying no upper year bound is [CORROBORATED:cz-rc-remainder10-no-year-bound] (docs/reference/eu.md#national-civil-number-rules): MZ ČR states the rule and refuses a bound, while ČSSZ's published check would reject the cohort outright.
 *
 * Rules, sources and grades: docs/reference/cz.md#cz-rc-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/czechia-tin.pdf OECD (jurisdiction-supplied by Czechia) — Czechia - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Czech Republic (CZ), Version 09/07/2015 (…
 * @link https://financnisprava.gov.cz/assets/cs/prilohy/d-sprava-dani-a-poplatku/79651_20_MP_ke_zmene_DIC_na_zadost_subjektu.pdf General Financial Directorate (Generalni financni reditelstv… — Metodicky pokyn ke zmene danoveho identifikacniho cisla na zadost danoveho subjektu, c. j.…
 */
#[NumberType(
    iso: Iso::CZ,
    kind: Kind::Person,
    name: 'Rodné číslo',
    localName: 'rodné číslo',
    abbreviation: 'RČ',
    additionalKinds: [Kind::Tax],
)]
final readonly class Rc implements EncodesBirthDate, EncodesSex, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    /** @var list<Corroboration> */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidRcException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\/]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidRcException::invalidFormat($normalized);
            }
            $length = strlen($normalized);
            if ($length !== 9 && $length !== 10) {
                throw InvalidRcException::invalidLength($normalized);
            }

            // ČSSZ test 4: a nine-digit serial of 000 is not assigned (Czech-local).
            // Runs BEFORE the declared-gap classification: a structurally
            // inadmissible serial keeps its own InvalidComponent reason rather than
            // being reported as a real EČP. The EČP matcher's ≥600/≥6000 endings clause
            // already excludes a 000 serial, so this ordering only hardens that
            // guarantee — it makes test 4 structural rather than incidental to the
            // matcher.
            if ($length === 9 && substr($normalized, 6, 3) === '000') {
                throw InvalidRcException::invalidComponent($normalized, 'the nine-digit serial 000 is not assigned.');
            }

            // The declared-gap classification runs HERE — after format and length, so
            // it cannot mask a malformed value, and before the type's own rules, so the
            // constructor, parse() and check() all deliver the same reason. Applied
            // only inside check(), it would leave the exception path reporting an
            // ordinary structural failure where check() reports the runtime
            // distinction (docs/development/architecture.md#validation-and-typed-failures).
            if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                throw InvalidRcException::unsupportedIdentifierClass($normalized);
            }

            // Month (ČSSZ): +50 = female (shared), then +20 = the Czech RČ+ band
            // (post-2004; CZ-only). Conditional subtraction, NOT modulo — the result
            // must be a real month, which the calendar check below enforces (so an
            // impossible encoded month such as 41 → 21 is rejected, not aliased to 1).
            $month = (int) substr($normalized, 2, 2);
            if ($month > 50) {
                $month -= 50;
            }
            // The +20/+70 RČ+ overflow set is defined for TEN-digit numbers only. MZ
            // ČR introduces it inside the sentence *"rodné číslo je desetimístné číslo,
            // které je dělitelné jedenácti beze zbytku … u mužů zvýšené o 20, u žen
            // zvýšené o 70"*, its legal basis is zákon 133/2000 Sb. § 13 odst. 5 (so it
            // postdates the nine-digit form by half a century), and the nine-digit
            // pre-1954 form is defined separately, in § 13 odst. 4, with +50 for women
            // and nothing else. Applying the band to nine digits would accept a
            // checksum-free shape outside the authority's allocation class.
            if ($length === 10 && $month > 20) {
                $month -= 20;
            }

            $year = CzechoslovakBirthNumber::resolveYear((int) substr($normalized, 0, 2), $length);
            $birthDate = BirthDate::check($year, $month, (int) substr($normalized, 4, 2), $now);
            if ($birthDate->violation !== null) {
                // NotACalendarDate (incl. an out-of-range decoded month) or InFuture.
                throw InvalidRcException::invalidDate($normalized);
            }

            // Ten-digit numbers carry a check digit: the whole number must be
            // divisible by 11 (ČSSZ test 12), or belong to the historical
            // remainder-10 cohort the Czech state documents and still registers.
            if ($length === 10
                && ! CzechoslovakBirthNumber::checksumOk($normalized)
                && ! self::isHistoricalRemainderTenCohort($normalized, $year)
            ) {
                throw InvalidRcException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            // A 10-digit RČ validates the mod-11 check digit as well as the date; a
            // 9-digit (pre-1954) RČ carries no check digit, so it corroborates the
            // date only — reported branch-level so detection is not over-credited.
            $this->branchCorroborations = strlen($normalized) === 10
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::EmbeddedDate];
        } catch (InvalidRcException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * The historical remainder-10 cohort — **Czech-local policy, deliberately not
     * shared with Slovakia** (Portability and shared primitives: share mechanism, not policy).
     *
     * When the first nine digits left remainder 10 on division by 11, the check
     * digit assigned was `0`, so the whole number is not divisible by 11. MZ ČR's
     * national data standard (NZIS/DASTA) states the rule and its provenance:
     * *"Je-li zbytek 10, pak kontrolní číslice je také 0 (podle interního předpisu
     * FSÚ ČVK 2898/1985 byly tyto nulové koncovky přidělovány pouze do roku 1985 v
     * počtu cca 1000)"*. The MV ČR register specification requires the register to
     * accept such an assigned number even though it *"neodpovídá zákonem stanovené
     * struktuře … například není dělitelné jedenácti beze zbytku"*.
     *
     * Check digits apply to births from 1954-01-01. Before that the number is nine
     * digits and carries none — so the lower bound is structural. There is no upper
     * bound, because the source refuses to state one: the same sentence continues
     * *"není vyloučeno, že se v minimálním počtu vyskytly **i po tomto roce**"* —
     * occurrence after 1985 cannot be excluded. Turning a statement about bulk
     * assignment practice into an absolute validity boundary was strictness the
     * authority explicitly declines to support, and it made a false-negative machine
     * for the exceptional class.
     *
     * The residual this admits is stated plainly: from 1986 on, a ten-digit number
     * whose first nine digits leave remainder 10 and which ends in `0` is accepted
     * although the ordinary rule would refuse it. That is roughly one in eleven of
     * the values the mod-11 check would otherwise reject, for check digit `0` only.
     * The alternative — keeping a bound the source contradicts — rejects real
     * holders, and MV ČR's register specification is explicit that assigned numbers
     * may violate divisibility *"například není dělitelné jedenácti beze zbytku"*
     * and even *"odpovídá neexistujícímu datu narození jako 29. 2., 31. 4."*, with
     * the register required to accept and service them like standard numbers. No
     * public oracle can size the cohort; Civil number component and presentation limits records that.
     *
     * Statutorily these numbers are non-conforming — zákon 133/2000 Sb. §13(3)
     * admits no such exception, and MV calls them *"nestandardní"*. They are
     * nonetheless **assigned, registered and held by living people**, and a
     * validator that answers "is this a real Czech birth number" must not call
     * them typos. Slovakia is the opposite case and is left untouched: Act
     * 301/1995 §8(1)(a) requires the ministry to *change* a number that does not
     * satisfy §2, and §10(1) preserves pre-1996 numbers only if they do — so the
     * cohort should not persist there (docs/reference/sk.md#sk-rc-provenance).
     */
    private static function isHistoricalRemainderTenCohort(#[\SensitiveParameter] string $tenDigits, #[\SensitiveParameter] int $year): bool
    {
        return $year >= 1954
            && $tenDigits[9] === '0'
            && modDecimalString(substr($tenDigits, 0, 9), 11) === 10;
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    /**
     * Ordinary complete dates1854..2053, female month+50; no overflow, EČP or
     * exceptional remainder10 branch. Does not establish actual allocation.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return RcFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidRcException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidRcException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (maximal): the mod-11 check digit and the embedded,
     * non-future birth date — the deepest (10-digit) branch. The per-value
     * {@see corroborations()} refines this for the checksum-less 9-digit form.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate]` for a
     * 10-digit RČ, `[EmbeddedDate]` for a 9-digit one (no check digit).
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    public function encodedBirthDate(): DateTimeImmutable
    {
        $month = (int) substr($this->value, 2, 2) % 50;

        return CzechoslovakBirthNumber::birthDate($this->value, $month > 20 ? $month - 20 : $month);
    }

    public function encodedSex(): EncodedSex
    {
        return $this->value[2] >= '5' ? EncodedSex::Female : EncodedSex::Male;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the 9 or 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(RcFormat $format = RcFormat::Raw): string
    {
        return match ($format) {
            RcFormat::Raw => $this->value,
            RcFormat::Masked => Mask::window($this->value, 0, 6),
            RcFormat::Separated => substr($this->value, 0, 6).'/'.substr($this->value, 6),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    /** Return a personal VAT number only if the civil number qualifies on the supplied day. */
    public function toVat(#[\SensitiveParameter] DateTimeImmutable $now): ?Vat
    {
        $vat = Vat::tryParse($this->value, $now);

        return $vat?->isNaturalPerson ? $vat : null;
    }
}
