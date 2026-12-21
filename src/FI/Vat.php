<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FI;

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
use Stdnum\FI\Internal\VatFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Finnish VAT number (ALV nro, Arvonlisäveronumero) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `FI…` to. The number is the Finnish
 * Business ID (Y-tunnus) without its hyphen: eight digits whose last is a check
 * digit.
 *
 * Enforced (all SOURCED — Verohallinto / PRH Business Information System,
 * fi.vat): the eight-digit structure and the weighted mod-11 check,
 * `Σ wᵢ·dᵢ mod 11 == 0` with weights `7,9,10,5,8,4,2,1` (the last weight covering
 * the check digit). A weighted remainder of 1 has no valid check digit, so such
 * Business IDs are never issued and correctly fail the `mod 11 == 0` test. The
 * weighted sum is computed through the shared {@see Weighted} primitive; FI keeps
 * its own modulus (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `FI`
 * prefix; all are normalized to eight digits.
 *
 * Residual: the Business ID is validated as exactly eight digits and the leading
 * zero is significant (positional weight `7`), so an unpadded seven-digit legacy
 * Y-tunnus (e.g. `1120389` for `01120389`) fails `InvalidLength` — zero-pad to
 * eight before validating.
 *
 * Rules, sources and grades: docs/reference/fi.md#fi-vat-provenance
 *
 * @link https://www.vero.fi/globalassets/tietoa-verohallinnosta/ohjelmistokehittajille/finnish-tax-administration_the-control-character-for-verifying-the-authenticity-of-finnish-business-ids-and-personal-identity-codes.pdf Verohallinto — VH/6207/00.01.00/2022, v2.0, 1 January 2023, section 1.1 (generation)
 * @link https://www.vero.fi/en/businesses-and-corporations/taxes-and-charges/vat/international-commerce/vat-number/ Verohallinto (Finnish Tax Administration) — VAT number
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/finland-tin.pdf OECD (jurisdiction-supplied; document updated February 2025) — Finland - Information on Tax Identification Numbers
 * @link https://www.vero.fi/en/About-us/contact-us/forms/filling-instructions/check_the_structure_of_tin_code/ Verohallinto (Finnish Tax Administration) — Check the TIN
 */
#[NumberType(
    iso: Iso::FI,
    kind: Kind::Vat,
    name: 'Finnish VAT',
    localName: 'Arvonlisäveronumero',
    abbreviation: 'ALV nro',
    additionalKinds: [Kind::Company],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights across all eight digits; the last covers the check digit (docs/reference/fi.md#fi-vat-provenance). */
    private const WEIGHTS = [7, 9, 10, 5, 8, 4, 2, 1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'FI')) {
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
     * still leading with `FI` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'FI')) {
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
     * Construct a synthetic Business ID in national VAT form (docs/reference/fi.md#fi-vat-provenance).
     * The check digit is computed with bounded work; registration and
     * non-allocation are not established. No date is encoded, so now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return VatFaker::build($seed);
    }

    /** Keep all eight business ID digits without the EU country prefix. */
    public function toYtunnus(): Ytunnus
    {
        return new Ytunnus($this->value);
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
     * VIES existence-check input: Finland's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'FI';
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
            VatFormat::Separated => substr($this->value, 0, 7).'-'.substr($this->value, 7),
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
