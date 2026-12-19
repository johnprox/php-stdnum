<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GR;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\GR\Internal\VatFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Greek VAT number (ΑΦΜ, Αριθμός Φορολογικού Μητρώου / ΦΠΑ) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `EL…` (Greece's VIES prefix) or `GR…`
 * to. The ΑΦΜ is nine digits whose last is a check digit (the nine digits are
 * stated by ΑΑΔΕ decision Α.1181/2025, art. 1 par. 4); an older eight-digit form is
 * left-zero-padded to nine, as the 1998 decision 1027411/842/ΔΜ (Art. 1 par. 2)
 * wrote the numbers already issued; repealed from 2014-01-01, it remains the
 * source for those numbers (docs/reference/gr.md#gr-vat-provenance).
 *
 * Enforced (docs/reference/gr.md#gr-vat-provenance): the nine-digit structure (SOURCED, ΑΑΔΕ decision
 * Α.1181/2025) and the check digit (CORROBORATED), a powers-of-two weighted sum taken
 * `mod 11 mod 10`. Each of the first eight digits is weighted by a descending
 * power of two (`2⁸,2⁷,…,2¹`) — equivalently the classic doubling recurrence
 * `c = c·2 + dᵢ` followed by a final doubling — and the check digit is
 * `(Σ 2^(9−i)·dᵢ) mod 11 mod 10`. The weighted sum is computed through the shared
 * {@see Weighted} primitive; GR keeps its own modulus and derivation (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `EL`/`GR`
 * prefix; all are normalized to nine digits.
 * The weighted mod-11 check digit is [CORROBORATED:gr-vat-checksum] (docs/reference/gr.md#gr-vat-provenance):
 * the inspected AADE texts name an "ΑΦΜ algorithm" but did not supply its
 * coefficients or residue rules. Dependent library agreement and finite issued
 * examples corroborate the equation; they do not source issuer formation. VIES
 * confirms registration/existence, not the correctness of an offline checksum.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The ΑΦΜ is the Greek tax number (Αριθμός Φορολογικού Μητρώου — authority tax=T, a
 * fact for every value) as well as the VAT number, and AADE issues it to natural and
 * non-natural persons alike (authority person=T). No exhaustive offline
 * discriminator covers all accepted historical/current holder classes, so the value cannot
 * prove it belongs to a natural person. `Kind::Person` is therefore carried in the
 * MAXIMAL facet set so a person-scope search finds the type, but it is a per-value
 * **possibility, not a fact** — recorded as an acceptance-side residual
 * [UNSOURCED:gr-vat-person-possibility] rather than modelled as a `BranchFaceted`
 * split, since that discriminator would have to be invented.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:gr-vat-no-allocation-rule] any first digit, 6 and 000000000 included, is accepted.
 *
 * Rules, sources and grades: docs/reference/gr.md#gr-vat-provenance
 *
 * @link https://www.aade.gr/sites/default/files/2026-01/a1181_2025_0.pdf AADE decision A.1181/2025, art. 1 — current AFM structure and allocation; no control arithmetic in the retrieved provisions
 * @link https://docs.govhub.gr/ipiresies/gsisregistry/pliroforiesforologikoumitroouv1.pdf Υπουργείο Οικονομικών, Κέντρο Διαλειτουργικότητας — Γ.Γ.Π.Σ.… — Πληροφορίες Φορολογικού Μητρώου (Α.Α.Δ.Ε.), έκδοση 1.0
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/greece-tin.pdf OECD (jurisdiction-supplied) — Greece - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Greece (EL), version 07/09/2015 — file TIN_-_country_sheet_EL_en.pdf in…
 * @link https://diavgeia.gov.gr/doc/%CE%A8%CE%92%CE%A6%CE%A046%CE%9D%CE%9B%CE%94%CE%93-%CE%A0%CE%A7%CE%96?inline=true Υπουργείο Εργασίας και Κοινωνικής Ασφάλισης, Γενική Γραμματε… — Εγκύκλιος «Οδηγίες για την απόδοση και τη λειτουργία του Αριθμού Μητρώου Κοινωνικής Ασφάλι…
 */
#[NumberType(
    iso: Iso::GR,
    kind: Kind::Vat,
    name: 'Greek VAT',
    localName: 'Αριθμός Φορολογικού Μητρώου',
    abbreviation: 'ΑΦΜ',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements Detectable, Fakeable, NationalVatNumber, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Descending powers of two 2⁸…2¹ over the first eight digits (docs/reference/gr.md#gr-vat-provenance). */
    private const WEIGHTS = [256, 128, 64, 32, 16, 8, 4, 2];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'EL') || str_starts_with($normalized, 'GR')) {
                $normalized = substr($normalized, 2);
            }
            if (strlen($normalized) === 8) {
                $normalized = '0'.$normalized; // old eight-digit form
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ((int) $normalized[8] !== self::checkDigit($normalized)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidVatException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with the Greek VAT prefix `EL` (or the ISO `GR`) is a doubled
     * prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'EL') || str_starts_with($normalized, 'GR')) {
                throw InvalidVatException::invalidFormat($number);
            }

            return new self($normalized);
        } catch (InvalidVatException $e) {
            throw $e->forInput($number);
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-11 check digit only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Construct within the current entity-shaped7/8/9 subset, ignoring now.
     * The control equation remains CORROBORATED (docs/reference/gr.md#gr-vat-provenance). No actual legal form,
     * assignment, registration, reservation or non-issuance is guaranteed.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(VatFaker::build(Fake::rng($seed)));
    }

    /**
     * Canonical form: the fixed nine digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Greece's VIES country code, `EL` (not the ISO
     * `GR`) — the one place the two diverge (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'EL';
    }

    /**
     * VIES existence-check input: the nine-digit number (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 6),
            VatFormat::Separated => sprintf(
                '%s %s %s',
                substr($this->value, 0, 3),
                substr($this->value, 3, 3),
                substr($this->value, 6, 3),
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
     * The ΑΦΜ check digit: `(Σ 2^(9−i)·dᵢ over the first eight digits) mod 11 mod
     * 10`. The trailing `mod 10` maps a mod-11 result of 10 back to 0.
     */
    private static function checkDigit(#[\SensitiveParameter] string $number): int
    {
        return Weighted::sum($number, self::WEIGHTS) % 11 % 10;
    }
}
