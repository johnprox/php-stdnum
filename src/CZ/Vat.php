<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CZ;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\BranchFaceted;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Contract\TemporalNationalVatNumber;
use Stdnum\CZ\Internal\RcFaker;
use Stdnum\GenericInvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Czech VAT number (DIČ, Daňové identifikační číslo) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `CZ…` to. A DIČ is 8, 9 or 10 digits
 * in one of three forms. § 130 zák. 280/2009 Sb. composes it as `CZ` plus the
 * general identifier (the RČ or the IČO) or the tax administration's own
 * identifier; the digit counts and the leading 6 come from the OECD Czechia TIN
 * sheet (docs/reference/cz.md#cz-vat-provenance):
 *
 *  - **8 digits** — a legal entity, the IČO with a weighted mod-11 check digit.
 *  - **9 digits beginning with 6** — the VČP the tax administration generates for
 *    an individual without a birth number or a legal entity without an IČO.
 *  - **9 or 10 digits** — an individual identified by the RČ (Rodné číslo, the
 *    Czech birth number), embedding a birth date and — for 10-digit numbers — a
 *    mod-11 check digit.
 *
 * Provenance and the two deliberate divergences from `python-stdnum` are recorded
 * in cz.vat; in short (Vat and online verification, never a false-negative):
 *
 *  - The 8-digit **IČO check digit** is enforced and [CORROBORATED:cz-vat-ico-checksum]:
 *    the Ministry of Finance's *Katalog datových prvků* (ISPSP, verze 2026-06), data
 *    element AA0017 *"IDENTIFIKAČNÍ ČÍSLO OSOBY (IČO)"*, prints it — the seven serial
 *    digits are weighted 2…8 from the right, the check digit is 11 − (sum mod 11),
 *    and a remainder of 0 or 10 gives 1 while a remainder of 1 gives 0 — but the
 *    Ministry is not the IČO's issuer, and 2 of the 3,684,790 IČOs in the Registr
 *    osob fail it (docs/reference/cz.md#cz-vat-provenance).
 *    python-stdnum additionally rejects an 8-digit number that begins with 9;
 *    that rule is [UNSOURCED, not enforced], so it is **not** applied here — a checksum-valid
 *    `9…` legal number is accepted, and the Ministry of Finance catalogue's permitted IČO
 *    range, 00000001–99999994, includes such numbers.
 *  - The 9-digit **leading-6 special form** has a [CORROBORATED:cz-vat-vcp-leading-6]
 *    structure (only the OECD Czechia sheet states it) and an
 *    [UNSOURCED, not enforced] (reverse-engineered) check digit, so it is accepted on structure
 *    alone and deferred to VIES — python-stdnum enforces that check digit.
 *  - The RČ form applies **future-date check** (docs/development/architecture.md#deterministic-generation-and-time): a birth date after the
 *    reference `now` is rejected, which python-stdnum does not do. `now` is
 *    injectable for deterministic tests and defaults to the current UTC time.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `CZ`
 * prefix; all are normalized away. The embedded-date + future-date check mechanism is the
 * shared {@see BirthDate}; CZ keeps its own century seam and reason mapping.
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:cz-vat-ico-eight-digits] the IČO form is eight digits (the OECD sheet;
 *    zák. č. 111/2009 Sb. § 24 makes the IČO a numeric code and states no length);
 *  - [CORROBORATED:cz-vat-vcp-leading-6] the VČP is nine digits beginning with 6 (the OECD sheet);
 *  - [UNSOURCED:cz-vat-ico-leading-9] an IČO-form DIČ beginning with 9 is accepted;
 *  - [UNSOURCED:cz-vat-vcp-no-checkdigit] the leading-6 VČP is accepted on structure alone.
 *
 * Rules, sources and grades: docs/reference/cz.md#cz-vat-provenance
 *
 * @link https://web.archive.org/web/20261004201334id_/https://mf.gov.cz/assets/attachments/2026-06-12_Katalog-datovych-prvku-1pol-2026.pdf#page=7 Ministerstvo financí ČR (archived) — Katalog datových prvků a dalších položek používaných v Informačních systémech o platu a služebním příjmu (ISPSP), verze 2026-06, data element AA0017 (IČO)
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://financnisprava.gov.cz/assets/cs/prilohy/d-sprava-dani-a-poplatku/79651_20_MP_ke_zmene_DIC_na_zadost_subjektu.pdf General Financial Directorate (Generalni financni reditelstv… — Metodicky pokyn ke zmene danoveho identifikacniho cisla na zadost danoveho subjektu, c. j.…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/czechia-tin.pdf OECD (jurisdiction-supplied by Czechia) — Czechia - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::CZ,
    kind: Kind::Vat,
    name: 'Czech VAT',
    localName: 'Daňové identifikační číslo',
    abbreviation: 'DIČ',
    // The DIČ is a VAT number that is also a tax id, and — in its RČ form — a natural
    // person's number (§ 130 odst. 3 daňového řádu makes the RČ the natural-person
    // tax-subject identifier; authority person=T, tax=T). The holder class is
    // discriminable from the value (length / leading digit), so this is the MAXIMAL
    // facet set and {@see kinds()} reports the per-value subset (Registry and detection, Registry and detection).
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements BranchCorroborated, BranchFaceted, TemporalDetectable, TemporalNationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** Weights for the 8-digit legal-entity (IČO) check, over the first seven digits (docs/reference/cz.md#cz-vat-provenance). */
    private const LEGAL_WEIGHTS = [8, 7, 6, 5, 4, 3, 2];

    public string $value;

    /**
     * Whether the accepted value is the **RČ (birth-number) form** — a natural
     * person's DIČ — rather than the 8-digit IČO or the 9-digit leading-6 VČP.
     * Only the RČ form proves its holder is a natural person; the VČP may belong
     * to an individual or to a legal entity (see {@see kinds()}).
     */
    public bool $isNaturalPerson;

    /**
     * The corroboration dimensions the branch that accepted this value actually
     * validated — branch-level, refining the static {@see corroboration()} for
     * detection (docs/development/architecture.md#registry-and-detection). Empty for the structure-only leading-6 form.
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'CZ')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            $length = strlen($normalized);
            if ($length === 8) {
                // Legal entity (IČO). The 9-leading rule python-stdnum enforces is
                // [UNSOURCED, not enforced] and deliberately omitted (docs/reference/cz.md#cz-vat-provenance).
                if (self::legalCheckDigit($normalized) !== (int) $normalized[7]) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
                $corroborations = [Corroboration::Checksum];
                $isNaturalPerson = false;
            } elseif ($length === 9 && $normalized[0] === '6') {
                // Individual without an RČ: [CORROBORATED] structure, [UNSOURCED, not enforced] check
                // digit — accepted on structure alone and deferred to VIES (docs/reference/cz.md#cz-vat-provenance).
                // It enforces no checksum, so this branch corroborates nothing.
                // The leading-6 form has no birth number, so it is not the RČ form:
                // its holder may be an individual or a legal entity (kinds()).
                $corroborations = [];
                $isNaturalPerson = false;
            } elseif ($length === 9 || $length === 10) {
                // Individual with an RČ (Czech birth number) — a natural person's DIČ.
                // Both lengths validate the embedded birth date; only the 10-digit form
                // carries a check digit (Rc gates the mod-11 on length===10), so the
                // 9-digit RČ corroborates the date ALONE — crediting a checksum it never
                // computed, or omitting the date it does validate, would misreport what
                // this branch validated.
                $this->validateBirthNumber($normalized, $now);
                $corroborations = $length === 10
                    ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                    : [Corroboration::EmbeddedDate];
                $isNaturalPerson = true;
            } else {
                throw InvalidVatException::invalidLength($normalized);
            }

            $this->value = $normalized;
            $this->branchCorroborations = $corroborations;
            $this->isNaturalPerson = $isNaturalPerson;
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level facets (Registry and detection, Registry and detection). All branches are the VAT number and
     * the tax id, so `{vat, tax}` is universal; the holder class is decided by the
     * value's own length and leading digit (the digit counts and the leading 6 come
     * from the OECD Czechia TIN sheet; whose identifier each form is, from § 130
     * daňového řádu; cz.vat):
     *
     *  - the 9/10-digit RČ form is the natural person's general identifier
     *    (odst. 3) → {@see Kind::Person};
     *  - the 8-digit IČO is the legal person's general identifier (odst. 3) →
     *    {@see Kind::Company} — Company means a holder that is not a natural person;
     *  - the 9-digit leading-6 VČP is assigned to a subject without a general
     *    identifier, or to a natural person on request (odst. 4): the Czech TIN
     *    sheet says it *"is issued to individuals who do not have a Personal
     *    Identification Number and to legal entities that do not have a Business
     *    Identification Number"* → both.
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        if ($this->isNaturalPerson) {
            return [Kind::Vat, Kind::Tax, Kind::Person];
        }

        return strlen($this->value) === 8
            ? [Kind::Vat, Kind::Tax, Kind::Company]
            : [Kind::Vat, Kind::Tax, Kind::Person, Kind::Company];
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    /**
     * Personal RČ-based DIČ only, complete dates1900..2053; no IČO or VČP.
     * Returns the national digits, without CZ. No registration is implied.
     */
    public static function fake(?DateTimeImmutable $birthDate = null, ?string $sex = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new self(RcFaker::build($birthDate, $sex, $seed, $now, forVat: true)->value(), $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidVatException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with `CZ` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number, ?DateTimeImmutable $now = null): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'CZ')) {
                throw InvalidVatException::invalidFormat($number);
            }

            return new self($normalized, $now);
        } catch (InvalidVatException $e) {
            throw $e->forInput($number);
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
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (MAXIMAL): the union of what any branch validates — a
     * check digit (IČO and 10-digit RČ) and an embedded birth date (both RČ forms).
     * Each branch corroborates a subset of these checks, reported per value by
     * {@see corroborations()} (docs/development/architecture.md#registry-and-detection). `EmbeddedDate` is part
     * of the surface because the RČ forms validate the birth date.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): the dimensions the branch that accepted
     * THIS value actually validated —
     *
     *  - `[Checksum]` for the 8-digit IČO (a check digit is enforced, no date),
     *  - `[]` for the leading-6 special form (accepted on structure alone),
     *  - `[EmbeddedDate]` for the 9-digit RČ (a date but no check digit),
     *  - `[Checksum, EmbeddedDate]` for the 10-digit RČ (both).
     *
     * {@see \Stdnum\Detection\Detector} prefers this over the static
     * {@see corroboration()} so a branch is neither over-credited with a checksum it
     * never validated (the 9-digit RČ) nor denied the date it did (both RČ forms).
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the 8, 9 or 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Czech country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'CZ';
    }

    /**
     * VIES existence-check input: the digits (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::revealTrailing($this->value, 1),
            VatFormat::Separated => 'CZ'.$this->value,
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
     * The 8-digit legal-entity (IČO) check digit, computed over the first seven
     * digits: `(11 − Σ wᵢ·dᵢ) mod 11`, mapped so that 0 → 1 and 10 → 0
     * (docs/reference/cz.md#cz-vat-provenance). The shared {@see Weighted} primitive supplies the weighted sum;
     * CZ keeps its own modulus and mapping (docs/development/architecture.md#portability-and-shared-primitives).
     */
    private static function legalCheckDigit(#[\SensitiveParameter] string $number): int
    {
        $check = (11 - Weighted::sum($number, self::LEGAL_WEIGHTS) % 11) % 11;

        return ($check === 0 ? 1 : $check) % 10;
    }

    /**
     * Validate the RČ (birth-number) form by delegating to {@see Rc} — the single
     * source of Czech RČ policy (docs/development/architecture.md#portability-and-shared-primitives), so the DIČ's RČ reading can
     * never drift from the standalone Czech birth number. The generic reason is
     * re-wrapped as a VAT reason. Throws on any failure; returns when valid.
     */
    private function validateBirthNumber(#[\SensitiveParameter] string $number, ?DateTimeImmutable $now): void
    {
        $reason = Rc::check($number, $now);
        if ($reason === null) {
            return;
        }

        throw match ($reason) {
            GenericInvalidReason::InvalidChecksum => InvalidVatException::invalidChecksum($number),
            GenericInvalidReason::InvalidComponent => InvalidVatException::invalidComponent($number, 'the nine-digit serial 000 is not assigned.'),
            default => InvalidVatException::invalidDate(
                $number,
                'the embedded birth date is not a valid, non-future calendar date.',
            ),
        };
    }

    /** Extract the eight-digit company branch only. */
    public function toIco(): ?Ico
    {
        return strlen($this->value) === 8 ? new Ico($this->value) : null;
    }

    /** Return null for non-personal branches or a civil number invalid on the reference day. */
    public function toRc(#[\SensitiveParameter] DateTimeImmutable $now): ?Rc
    {
        return $this->isNaturalPerson ? Rc::tryParse($this->value, $now) : null;
    }
}
