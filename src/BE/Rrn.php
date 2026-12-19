<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\BE\Internal\RrnFaker;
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
 * Belgian Rijksregisternummer (RRN, *Numéro de Registre National* / *NN*) value
 * object — the National Register number of natural persons.
 *
 * Eleven digits: `YYMMDD` + a 3-digit counter (odd for males, even for females)
 * + 2 check digits = `97 − (first9 mod 97)`. Births from 2000 on prepend a `2`
 * to the first nine digits before the mod-97. The check digits distinguish the
 * two conventions. For an unprefixed control, validation uses 19xx for calendar
 * and future-date checks. {@see birthDateCandidates()} retains both 19xx and
 * 18xx for a complete date (docs/reference/be.md#be-rrn-provenance).
 *
 * The RRN **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the BE
 * enterprise VAT number ({@see Vat}).
 *
 * **Scope — RRN only, not the BIS number.** The wider *NISS/INSZ* social-security
 * identifier is a **union**: an RRN *or* a BIS number (Crossroads Bank for Social
 * Security; BIS register, Royal Decree of 8 February 1991). A BIS number is a
 * **distinct identifier** for persons without an RRN, encoding its month field
 * with a `+20` or `+40` birth-date offset or `+60` for creation. This class validates the
 * RRN only; a BIS-shaped value is therefore correctly rejected as
 * `InvalidComponent` (out of scope) — it is **not** a false negative on an RRN.
 * A BIS number is validated by its own type ({@see Bis}), with its own primary
 * sourcing; this class does not weaken its calendar rules to admit BIS.
 *
 * Incomplete-date forms are honoured: an unknown month or day is encoded as
 * `00` (TI000 / CBSS), so `MM=00` and/or `DD=00` are accepted. A *known*
 * (non-zero) month with a *known* (non-zero) day must nonetheless be a real
 * calendar date, so an impossible date such as `02-30` is rejected. The month
 * field must be `00..12`, and the order number must be in the assignable range
 * (`001..998`; `000`/`999` are rejected). Input may carry `.` `-` and
 * whitespace. Pass `now` to override the reference date (default: current
 * UTC time).
 *
 * Declared in Registry\Provenance: [UNSOURCED:be-rrn-known-month-day-00] a known
 * month with day 00 is accepted, though the decree zeroes the month too.
 *
 * Rules, sources and grades: docs/reference/be.md#be-rrn-provenance
 *
 * @link https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT000_Rijksregisternummer.pdf Primary formation rules for complete-date generation.

 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/belgium-tin.pdf OECD (jurisdiction-supplied by Belgium) — Jurisdiction's name: Belgium - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Belgium (BE), Version 03/04/2017 (file TI…
 * @link https://finance.belgium.be/en/enterprises/staff_and_remuneration/international-organisations FPS Finance (SPF Finances / FOD Financien), Belgium — International organisations - staff members' identification data
 * @link https://finance.belgium.be/en/enterprises/vat/declaration/registration-change-cancellation-activity FPS Finance (SPF Finances / FOD Financien), Belgium — VAT - Registration, change and cancellation of activity
 * @link https://sigedis.be/en/our-digital-services/citizens/my-identity/my-identification-number Sigedis (Belgian social-security data institution, vzw/asbl… — My identification number
 */
#[NumberType(
    iso: Iso::BE,
    kind: Kind::Person,
    name: 'Rijksregisternummer',
    localName: 'Rijksregisternummer / Numéro de registre national',
    abbreviation: 'RRN',
    additionalKinds: [Kind::Tax],
)]
final readonly class Rrn implements EncodesBirthDateCandidates, EncodesSex, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    /**
     * The corroboration dimensions the branch that accepted this value actually
     * validated — branch-level, refining the static {@see corroboration()}
     * (docs/development/architecture.md#registry-and-detection).
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidRrnException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s.\-]+/', '', $value) ?? $value;

            if ($normalized === '' || ! ctype_digit($normalized)) {
                throw InvalidRrnException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 11) {
                throw InvalidRrnException::invalidLength($normalized);
            }

            // All-zero guard (python-lineage). Verdict-identical to the natural failure
            // — `00000000000` decodes month 00 / day 00, which the date check below
            // rejects anyway — so this only fixes the *label* as InvalidFormat rather
            // than InvalidDate, for a clearer message. Note the asymmetry with the BE
            // VAT number, which declines the analogous unsourced all-zero rule and
            // accepts it (docs/reference/be.md#be-vat-provenance): there the all-zero passes structure + mod-97 with
            // no date to fall back on, so rejecting it would need a source it lacks.
            if ((int) $normalized === 0) {
                throw InvalidRrnException::invalidFormat($normalized);
            }

            // The check digits select the validation convention (shared with the BIS number via
            // Support\BelgianNationalNumber, be.rrn): the 1900s convention hashes the
            // nine digits, the 2000s convention prepends a 2. The two differ by a fixed
            // non-zero offset mod 97, so at most one matches — never both (proven:
            // prepending `2` adds 2·10⁹ ≡ 68 (mod 97)). Only 1900/2000 branches exist:
            // validation retains its 19xx reading of a no-prefix check. Extraction
            // preserves both possibilities, including 18xx (TI000 p. 3).
            $century = BelgianNationalNumber::resolveCentury($normalized);
            if ($century === null) {
                throw InvalidRrnException::invalidChecksum($normalized);
            }

            // Month field must be 00..12 (00 = unknown). A month above 12 is the BIS
            // register's +20/+40 offset form — a distinct identifier (not an RRN), out
            // of scope for this class, so it is rejected as InvalidComponent. This
            // is a scope boundary, not an RRN false negative.
            $monthField = (int) substr($normalized, 2, 2);
            if ($monthField > 12) {
                throw InvalidRrnException::invalidComponent($normalized);
            }

            // Order number (numéro d'ordre): TI000 / the CBSS manual assign it
            // "de 001 à 997 pour un homme et de 002 à 998 pour une femme", so 000 and
            // 999 are never assignable (docs/reference/be.md#be-rrn-provenance). Parity itself is not a validity
            // predicate without an external sex claim, so only these two
            // never-assignable endpoints are rejected.
            $counter = (int) substr($normalized, 6, 3);
            if ($counter === 0 || $counter === 999) {
                throw InvalidRrnException::invalidCounter($normalized);
            }

            // Date validity. TI000 / the CBSS manual encode an unknown month or day
            // as 00 ("2 of 4 nullen"); they never use an impossible in-range day. So
            // a *known* (non-zero) month with a *known* (non-zero) day must be a real
            // calendar date — 30 February is rejected, not silently read as "day
            // unknown". Month 00 and/or day 00 stay legitimate incomplete forms.
            $year = $century + (int) substr($normalized, 0, 2);
            $day = (int) substr($normalized, 4, 2);
            $dateKnown = $monthField >= 1 && $day >= 1;
            if ($dateKnown && ! checkdate($monthField, $day, $year)) {
                throw InvalidRrnException::invalidDate($normalized);
            }

            // future-date check on the resolved birth date. A full known date is checked
            // exactly; an unknown month (00) or day (00) is lower-bounded at the
            // first of the known month (or January) — the earliest the person could
            // have been born.
            $earliest = BirthDate::check($year, $monthField >= 1 ? $monthField : 1, $dateKnown ? $day : 1, $now);
            if ($earliest->violation === BirthDateViolation::InFuture) {
                throw InvalidRrnException::invalidDate($normalized);
            }

            // Branch-level corroboration: the EmbeddedDate dimension is
            // only *cleared* when a complete calendar date was validated. An incomplete
            // form (unknown month or day, encoded 00) is accepted on the year plus a
            // future lower-bound alone — no full birth date was proven — so it
            // corroborates the checksum only and must not be credited an embedded-date
            // match it never validated.
            $this->value = $normalized;
            $this->branchCorroborations = $dateKnown
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::Checksum];
        } catch (InvalidRrnException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidRrnException) {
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
        } catch (InvalidRrnException $e) {
            return $e->reason;
        }
    }

    /**
     * Detection credits the mod-97 check and a complete, non-future birth date.
     * For incomplete dates, {@see corroborations()} returns only `[Checksum]`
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
     * incomplete-date form (unknown month/day encoded `00`), where no full birth
     * date was proven.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Generate an ordinary complete-date RRN for 1900-01-01..2099-12-31,
     * clipped at now. Age draws use only 20xx. An explicit birthDate takes
     * precedence, but a 19xx input still has two possible readings.
     * Sex is exactly 'male' or 'female'. Impossible requests throw before the first draw.
     * Structural generation promises neither allocation nor reservation.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): static {
        return RrnFaker::build($birthDate, $sex, $seed, $now, $minAge, $maxAge);
    }

    public function encodedSex(): EncodedSex
    {
        return (int) $this->value[8] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    /** YY, withheld when a zero year and month could denote an unknown year. */
    public function birthYearSuffix(): ?string
    {
        return str_starts_with($this->value, '0000') ? null : substr($this->value, 0, 2);
    }

    public function encodedBirthDate(): ?DateTimeImmutable
    {
        $dates = $this->birthDateCandidates();

        return count($dates) === 1 ? $dates[0] : null;
    }

    /** @return list<DateTimeImmutable> Complete readings, newest first. */
    public function birthDateCandidates(): array
    {
        if (substr($this->value, 2, 2) === '00' || substr($this->value, 4, 2) === '00') {
            return [];
        }
        $code = substr($this->value, 0, 6);
        if (BelgianNationalNumber::resolveCentury($this->value) === 2000) {
            return [new DateTimeImmutable('20'.$code.' UTC')];
        }

        // TI000 p. 3. Both centuries use the same control and leap days.
        return [new DateTimeImmutable('19'.$code.' UTC'), new DateTimeImmutable('18'.$code.' UTC')];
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

    public function format(RrnFormat $format = RrnFormat::Raw): string
    {
        return match ($format) {
            RrnFormat::Raw => $this->value,
            RrnFormat::Masked => self::dotted(Mask::window($this->value, 0, 6)),
            RrnFormat::Separated => sprintf(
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
