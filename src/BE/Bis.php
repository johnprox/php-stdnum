<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE;

use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\BE\Internal\BisFaker;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDateCandidates;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BelgianNationalNumber;
use Stdnum\Support\BirthDate;
use Stdnum\Support\BirthDateViolation;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Belgian BIS number (BIS-nummer / Numéro BIS) value object — the identification
 * number the Crossroads Bank for Social Security (KSZ / BCSS) issues to persons
 * **not** recorded in the National Register but tied to Belgian social security:
 * cross-border (frontier) workers, non-residents who own property, people with
 * Belgian social-security rights who live abroad, etc.
 *
 * Constructed like the Rijksregisternummer ({@see Rrn}): 11 digits `YYMMDD` + a
 * 3-digit order number + 2 check digits = `97 − (first9 mod 97)`, with births
 * from 2000 on prepending a `2` to the first nine digits before the mod-97
 * (Royal Decree of 8 February 1991, Art. 4, and its 13 October 1998 amendment).
 * The check number selects the validation convention. For an unprefixed birth
 * date, validation uses 19xx and {@see birthDateCandidates()} retains both
 * 19xx and 18xx for a complete date. The **one** structural difference —
 * the marker that a value is a BIS and not an RRN — is the month field (Art. 2):
 * it is increased by **40** when the person's sex was known at assignment, or by
 * **20** when it was not. So the month field lies in `20..32` (sex-unknown band)
 * or `40..52` (sex-known band); the real month is `field mod 20` in `0..12`
 * (`0` = month unknown). A month field of `00..12` is an ordinary RRN — not a
 * BIS — and is rejected here as `InvalidComponent`, exactly as {@see Rrn} rejects
 * a BIS-shaped month by scope. The *NISS/INSZ* social-security number is the
 * **union** of the two (be.rrn, Validation and typed failures, be.bis).
 *
 * Since 14 July 2010 a third form exists (Art. 5/1, inserted by the Royal Decree
 * of 22 June 2010): when no basic identification element is known, the first six
 * digits are the number's **creation date**, with the month increased by **60**
 * (`61..72`). Its order number is the registration rank — no sex, so no parity —
 * and its check number follows Art. 4; the decree ties Art. 4's 2000s convention to
 * a birth year this form does not carry, so either convention is accepted. The
 * creation date must be a real date, not after `now` and not before the article
 * came into force (docs/reference/be.md#be-bis-provenance).
 *
 * `Bis` and `Rrn` are **mutually exclusive** by that month field, so no value is
 * ever both: a real BIS holder validates here, a real RRN holder in {@see Rrn} —
 * neither is a false negative on the other (docs/development/architecture.md#validation-and-typed-failures).
 *
 * Date semantics follow **Art. 5**, which is disjunctive: *"Si le jour **ou** le
 * mois de naissance … ne sont pas connus … les quatrième, cinquième et sixième
 * chiffres sont représentés par le chiffre zéro"*. One unknown component zeroes the
 * month field to `20`/`40` **and** the day to `00`, so the incomplete forms are
 * whole-date forms — there is no known month with an unknown day, and a known month
 * with day `00` is `InvalidDate` (docs/reference/be.md#be-bis-partial-date-and-counter-parity). A known month with a known
 * day must be a real calendar date. The same article also provides for order-number
 * exhaustion (*"le sixième chiffre … augmenté d'une unité"*, giving `YY 40 01`,
 * `YY 40 02`, …) and for an unknown year (`00 40 01`); both are accepted.
 * **future-date check** (the documented birth-date policy) rejects a resolved birth date after `now` — here not
 * only a posture but the issuing authority's own rule: the BCSS manual states
 * *"De geboortedatum mag niet in de toekomst liggen"* (docs/reference/be.md#be-bis-provenance).
 *
 * The **order number** is accepted across its full `000..999` range, in both
 * bands. The decree fixes the odd=male / even=female parity only *"si le sexe de la
 * personne est connu"* (Art. 3) and prescribes for the sex-unknown case merely the
 * *"rang d'inscription"* — a sequential rank, which produces both parities. BCSS's
 * current register page does say the counter is *"oneven … als het geslacht niet
 * gekend is"*, but that sentence is undated, describes present creation practice,
 * and would reject roughly half of all `+20` numbers issued since 1991 with no
 * oracle able to check it. Enforcing a summary over the instrument it summarises,
 * with no reality test, risks rejecting real holders; the risk is
 * declared instead (docs/reference/be.md#be-bis-partial-date-and-counter-parity). The concrete `001..998` bound is likewise sourced
 * for the RRN and only inherited to the BIS "same structure", so it is not
 * enforced either — Vat and online verification / be.bis.
 *
 * Input may carry `.` `-` and whitespace; pass `now` to override the future-date check
 * reference (default: current UTC time). Provenance: be.bis.
 * The non-enforcement of an odd creation counter in the `+20` band is [UNSOURCED:be-bis-counter-parity] (docs/reference/be.md#be-bis-partial-date-and-counter-parity): the decree conditions parity on the sex being known, BCSS's contrary sentence is undated current practice, and no oracle can settle it.
 *
 * ## The `Kind::Tax` facet is AMBIGUOUS, not decided (docs/development/architecture.md#registry-and-detection)
 *
 * OECD/BE names the *National Register number* (the RRN) as the Belgian TIN, while
 * an FPS Finance page mentions the *"bis number"* alongside it — so whether the BIS
 * is itself a tax identifier is genuinely **AMBIGUOUS** in the authority record.
 * Registry and detection adds only what the authority states true, so `Kind::Tax` is **not** added
 * (the BIS stays Person-only), but the ambiguity — a claim about the world, in both
 * directions — is recorded rather than asserted away as a definite "not a TIN"
 * [UNSOURCED:be-bis-tax-ambiguous].
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:be-bis-counter-range] every counter 000-999 is accepted;
 *  - [UNSOURCED:be-bis-month-unknown-day-tail] with the month unknown, any day tail
 *    00-99 is accepted, though the decree produces 00-09.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * KSZ's TER register number (`be-ter-register-number`), the third INSZ base, whose
 * shape no source obtained states.
 *
 * Rules, sources and grades: docs/reference/be.md#be-bis-provenance
 *
 * @link https://www.ejustice.just.fgov.be/eli/arrete/1991/02/08/1991022467/justel Royal Decree of 8 February 1991, consolidated through 14 July 2010, arts 1-4
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/belgium-tin.pdf OECD (jurisdiction-supplied by Belgium) — Jurisdiction's name: Belgium - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Belgium (BE), Version 03/04/2017 (file TI…
 * @link https://sigedis.be/en/our-digital-services/citizens/my-identity/my-identification-number Sigedis (Belgian social-security data institution, vzw/asbl… — My identification number
 * @link https://finance.belgium.be/en/private-individuals/tax-return/non-resident/help-with-completing-the-tax-return FPS Finance (SPF Finances / FOD Financien), Belgium — Help with completing the non-resident income tax return
 * @link https://finance.belgium.be/en/enterprises/vat/declaration/registration-change-cancellation-activity FPS Finance (SPF Finances / FOD Financien), Belgium — VAT - Registration, change and cancellation of activity
 */
#[NumberType(
    iso: Iso::BE,
    kind: Kind::Person,
    name: 'BIS number',
    localName: 'BIS-nummer / Numéro BIS',
    abbreviation: 'BIS',
)]
final readonly class Bis implements EncodesBirthDateCandidates, EncodesSex, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** Art. 5/1, the creation-date form, came into force with its publication (MB 14-07-2010). */
    private const CREATION_DATE_FORM_SINCE = '2010-07-14';

    public string $value;

    /**
     * The corroboration dimensions the accepting branch actually validated —
     * branch-level, refining the static {@see corroboration()} (docs/development/architecture.md#registry-and-detection): an
     * incomplete-date form corroborates the checksum only.
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidBisException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s.\-]+/', '', $value) ?? $value;

            if ($normalized === '' || ! ctype_digit($normalized)) {
                throw InvalidBisException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 11) {
                throw InvalidBisException::invalidLength($normalized);
            }

            // All-zero guard (python-lineage) — verdict-identical to the natural date
            // failure (00-00-00 is no calendar date), so it only labels the reject
            // InvalidFormat rather than InvalidDate. Cf. the BE VAT number, which
            // declines the analogous unsourced all-zero rule (docs/reference/be.md#be-vat-provenance).
            if ((int) $normalized === 0) {
                throw InvalidBisException::invalidFormat($normalized);
            }

            // Art. 4: the same mod-97 check number as the RRN. The unprefixed
            // convention uses the first nine digits, the 2000s
            // convention prepends a 2 (13 Oct 1998 amendment). Mutually exclusive, so
            // at most one matches. Shared with the RRN via
            // Support\BelgianNationalNumber (docs/reference/be.md#be-rrn-provenance).
            $century = BelgianNationalNumber::resolveCentury($normalized);
            if ($century === null) {
                throw InvalidBisException::invalidChecksum($normalized);
            }

            $monthField = (int) substr($normalized, 2, 2);

            // Art. 5/1 (Royal Decree of 22 June 2010): with no basic identification
            // element known, the first group is the number's CREATION date, month + 60.
            // The order number is a rank with no parity, and either Art. 4 convention
            // may have produced the check number, which `resolveCentury()` has already
            // accepted. A creation date is real, not after `now`, and no earlier than
            // the article's entry into force (docs/reference/be.md#be-bis-provenance).
            if ($monthField >= 61 && $monthField <= 72) {
                $created = BirthDate::check(2000 + (int) substr($normalized, 0, 2), $monthField - 60, (int) substr($normalized, 4, 2), $now);
                if ($created->date === null
                    || $created->violation === BirthDateViolation::InFuture
                    || $created->date < new DateTimeImmutable(self::CREATION_DATE_FORM_SINCE, new DateTimeZone('UTC'))) {
                    throw InvalidBisException::invalidDate($normalized);
                }

                $this->value = $normalized;
                $this->branchCorroborations = [Corroboration::Checksum, Corroboration::EmbeddedDate];

                return;
            }

            // Art. 2 — the BIS marker: the month field carries a +40 (sex known at
            // assignment) or +20 (sex unknown) offset, so it lies in 40..52 or
            // 20..32. A field of 00..12 is an ordinary RRN — not a BIS — and any
            // other value is neither; both are InvalidComponent (this type models the
            // BIS only). The real month is `field mod 20` in 0..12 (0 = unknown).
            $inSexUnknownBand = $monthField >= 20 && $monthField <= 32;
            $inSexKnownBand = $monthField >= 40 && $monthField <= 52;
            if (! $inSexUnknownBand && ! $inSexKnownBand) {
                throw InvalidBisException::invalidComponent($normalized);
            }
            $month = $monthField % 20;

            // Date validity. A *known* month with a *known* day must be a real calendar
            // date. The incomplete form is NOT free-standing per field: Art. 5 of the
            // Royal Decree of 8 February 1991 makes it a single disjunctive rule —
            // *"Si le jour **ou** le mois de naissance d'une personne ne sont pas
            // connus, … le troisième chiffre est représenté par le chiffre 4 ou le
            // chiffre 2 … et les quatrième, cinquième et sixième chiffres sont
            // représentés par le chiffre zéro"*. One unknown component zeroes BOTH, so
            // the decree provides no path to a known month with day 00, and the current
            // BCSS data manual independently says an incomplete birth date replaces
            // *"le mois et le jour"* with zeros. So `88470004595` (July, day 00) is
            // InvalidDate (docs/reference/be.md#be-bis-partial-date-and-counter-parity).
            //
            // The unknown-month forms keep their full latitude, because the decree
            // gives them more than day 00: Art. 5 also provides that when the order
            // numbers are exhausted *"le sixième chiffre de la date de naissance est …
            // augmenté d'une unité"*, so `YY 40 01`, `YY 40 02` … are decree-mandated;
            // and the year-unknown form is `00 40 01` / `00 20 01`. Requiring day == 00
            // whenever the month is 20/40 would false-negative all of those.
            $year = $century + (int) substr($normalized, 0, 2);
            $day = (int) substr($normalized, 4, 2);
            $monthKnown = $month >= 1;
            $dateKnown = $monthKnown && $day >= 1;
            if ($monthKnown && $day === 0) {
                throw InvalidBisException::invalidDate($normalized);
            }
            if ($dateKnown && ! checkdate($month, $day, $year)) {
                throw InvalidBisException::invalidDate($normalized);
            }

            // future-date check on the resolved birth date (the issuing authority's own rule).
            // A full known date is checked exactly; an unknown month/day is
            // lower-bounded at the first of the known month (or January) — the
            // earliest the person could have been born.
            $earliest = BirthDate::check($year, $month >= 1 ? $month : 1, $dateKnown ? $day : 1, $now);
            if ($earliest->violation === BirthDateViolation::InFuture) {
                throw InvalidBisException::invalidDate($normalized);
            }

            // Branch-level corroboration (docs/development/architecture.md#registry-and-detection): the EmbeddedDate
            // dimension is cleared only when a complete calendar date was validated;
            // an incomplete form corroborates the checksum alone.
            $this->value = $normalized;
            $this->branchCorroborations = $dateKnown
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::Checksum];
        } catch (InvalidBisException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    /**
     * Construct a complete-date, known-sex BIS (month+40), dated 1900..2099.
     * Age draws use only 20xx. An explicit birthDate takes precedence, but a
     * 19xx input still has two possible readings.
     * Structural only: no allocation, identity or reserved-test-number promise.
     * See be.bis and docs/guide/generation.md for the narrower generation domain.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): static {
        return BisFaker::build($birthDate, $sex, $seed, $now, $minAge, $maxAge);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidBisException) {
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
        } catch (InvalidBisException $e) {
            return $e->reason;
        }
    }

    /**
     * Detection credits the mod-97 check and a complete, non-future date.
     * This is the creation date on the +60 branch. For incomplete birth dates,
     * {@see corroborations()} returns only `[Checksum]`
     * (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate]`
     * when a complete calendar date was validated, `[Checksum]` for an
     * incomplete birth-date form (month field `20` or `40`).
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /** The counter carries sex only in the +40 month band. */
    public function encodedSex(): ?EncodedSex
    {
        $field = (int) substr($this->value, 2, 2);
        if ($field < 40 || $field > 52) {
            return null;
        }

        return (int) $this->value[8] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    public function birthYearSuffix(): ?string
    {
        $field = (int) substr($this->value, 2, 2);
        $year = substr($this->value, 0, 2);

        return $field >= 61 || ($year === '00' && $field % 20 === 0) ? null : $year;
    }

    /** Only the complete 20xx birth-date branch. */
    public function encodedBirthDate(): ?DateTimeImmutable
    {
        $dates = $this->birthDateCandidates();

        return count($dates) === 1 ? $dates[0] : null;
    }

    public function birthDateCandidates(): array
    {
        $field = (int) substr($this->value, 2, 2);
        if ($field >= 61 || $field % 20 === 0) {
            return [];
        }

        $date = sprintf('%s%02d%s', substr($this->value, 0, 2), $field % 20, substr($this->value, 4, 2));
        if (BelgianNationalNumber::resolveCentury($this->value) === 2000) {
            return [new DateTimeImmutable('20'.$date.' UTC')];
        }

        return [new DateTimeImmutable('19'.$date.' UTC'), new DateTimeImmutable('18'.$date.' UTC')];
    }

    /** Article 5/1 permits either control convention for this separate date. */
    public function creationDate(): ?DateTimeImmutable
    {
        $field = (int) substr($this->value, 2, 2);
        if ($field < 61) {
            return null;
        }

        return (new DateTimeImmutable('1970-01-01 UTC'))->setDate(2000 + (int) substr($this->value, 0, 2), $field - 60, (int) substr($this->value, 4, 2));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 11 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(BisFormat $format = BisFormat::Raw): string
    {
        return match ($format) {
            BisFormat::Raw => $this->value,
            BisFormat::Masked => self::dotted(Mask::window($this->value, 0, 6)),
            BisFormat::Separated => sprintf(
                '%s.%s.%s-%s.%s',
                substr($this->value, 0, 2),
                substr($this->value, 2, 2),
                substr($this->value, 4, 2),
                substr($this->value, 6, 3),
                substr($this->value, 9, 2),
            ),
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

    /**
     * Re-insert the register's own `xxxxxx xxx.xx` dot into an already-masked
     * value. Kept separate from the masking so {@see Mask::window()} can keep its
     * same-length guarantee — the separator is presentation, applied after.
     */
    private static function dotted(#[\SensitiveParameter] string $masked): string
    {
        return substr($masked, 0, 9).'.'.substr($masked, 9, 2);
    }

}
