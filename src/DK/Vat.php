<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DK;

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
use Stdnum\DK\Internal\VatFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Danish VAT number (CVR, Momsregistreringsnummer) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `DK…` to. The Danish VAT number is `DK` +
 * the eight-digit CVR- or SE-nummer (momsbekendtgørelsen § 102); the last digit is a
 * check digit.
 *
 * Enforced (docs/reference/dk.md#dk-vat-provenance): the eight-digit structure and the weighted mod-11 check —
 * SOURCED for the CVR-nummer (Erhvervsstyrelsen "Modulus 11 kontrol"), and
 * [CORROBORATED:dk-vat-se-checkdigit] for the SE-nummer. BMF's official
 * cross-country publication states the VAT check, also applied by
 * Skattestyrelsen's own VAT lookup — `Σ wᵢ·dᵢ mod 11 == 0` with
 * weights `2,7,6,5,4,3,2,1` (the last weight covering the check digit itself). A
 * weighted remainder of 1 has no valid check digit, so such numbers are never
 * issued and correctly fail. The weighted sum is computed through the shared
 * {@see Weighted} primitive; DK keeps its own modulus (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * `python-stdnum` additionally rejects a leading-zero number as a format error;
 * BMF also documents that nonzero formation domain; it is not stated in the
 * obtained issuer text (Erhvervsstyrelsen calls the leading digits an
 * information-free sequential number). The validator preserves its broader
 * domain, so — like the Dutch/Belgian
 * all-zero posture — a leading-zero eight-digit number that passes the mod-11
 * check is accepted here and its existence left to VIES (docs/reference/dk.md#dk-vat-provenance), although
 * Skattestyrelsen's lookup refuses one: [UNSOURCED:dk-vat-leading-zero].
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `DK`
 * prefix; all are normalized to eight digits.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * Skatteforvaltningen's Den juridiske vejledning (2026-2, A.B.1.2.8.6.6.2.3.3.3) makes a
 * Danish entity's VAT number its CVR or SE number, which is also its tax registration
 * number, so `Kind::Tax` is in the maximal set. A natural person's tax registration
 * number is the CPR number instead, and nothing in the eight digits tells the two
 * holders apart, so the facet is a per-value possibility, not a fact
 * [UNSOURCED:dk-vat-tax-possibility].
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/dk.md#dk-vat-provenance
 *
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/denmark-tin.pdf OECD (jurisdiction-supplied by Denmark) — Jurisdiction's name: Denmark - Information on Tax Identification Numbers
 * @link https://www.retsinformation.dk/eli/lta/2023/1435 Skatteministeriet — Bekendtgørelse om merværdiafgift (momsbekendtgørelsen), BEK nr 1435 af 29/11/2023, § 102
 * @link https://web.archive.org/web/20160410/https://erhvervsstyrelsen.dk/modulus-11-kontrol Erhvervsstyrelsen — Modulus 11 kontrol (archived; the live page returns 404)
 * @link https://info.skat.dk/data.aspx?oid=2365795 Skatteforvaltningen — Den juridiske vejledning 2026-2, A.B.1.2.8.6.6.2.3.3.3 Identitetsoplysninger om Enheder
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::DK,
    kind: Kind::Vat,
    name: 'Danish VAT',
    localName: 'Momsregistreringsnummer',
    abbreviation: 'CVR',
    additionalKinds: [Kind::Tax],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights across all eight digits; the last covers the check digit (docs/reference/dk.md#dk-vat-provenance). */
    private const WEIGHTS = [2, 7, 6, 5, 4, 3, 2, 1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'DK')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (Weighted::sum($normalized, self::WEIGHTS) % 11 !== 0) {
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
     * still leading with `DK` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'DK')) {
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
     * Corroboration surface: the weighted mod-11 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the documented nonzero-leading eight-digit VAT form (docs/reference/dk.md#dk-vat-provenance).
     * Bounded candidate selection computes the full mod-11 control. Registration
     * and non-allocation are not established; no date is encoded, so now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return VatFaker::build($seed);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed eight digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Denmark's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'DK';
    }

    /**
     * VIES existence-check input: the eight-digit number (identical to the value).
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
                '%s %s %s %s',
                substr($this->value, 0, 2),
                substr($this->value, 2, 2),
                substr($this->value, 4, 2),
                substr($this->value, 6, 2),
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
}
