<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MT;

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
 * Maltese VAT number value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `MT…` to. A Maltese VAT is eight digits
 * whose last two are check digits.
 *
 * Enforced (docs/reference/mt.md#mt-vat-provenance): eight digits and the weighted checksum over all eight with
 * weights `3,4,6,7,8,9,10,1`, valid when `Σ wᵢ·dᵢ mod 37 == 0` (equivalently: the
 * first six weighted `3,4,6,7,8,9` checked mod 37 against the last two). The
 * weighted sum is the shared {@see Weighted} primitive; MT keeps its own modulus
 * (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Residual: the last two digits contribute their face value `10·d₇+d₈` (0–99) to
 * `Σ mod 37`, so pairs separated by 37 can both pass (e.g. `10000034` and
 * `10000071`, since 71 ≡ 34). The least nonnegative representative lies in
 * 0–36 mathematically; no obtained issuer rule establishes that interval, 1–37
 * or another choice as canonical. These acceptances are not proved false positives.
 *
 * Provenance: the recorded issuer-guide, legal and technical sources do not
 * supply the VAT equation. The checksum stays [CORROBORATED:mt-vat-checksum]:
 * dependent implementation agreement and finite issued examples are not the
 * competent issuer formation instruction (mt.vat, Authority and scope). **No
 * leading-digit rule** is imposed: `python-stdnum`/jsvat reject a leading zero
 * but `stdnum-js`/vat-validator do not, no obtained issuer rule forbids it, and enforcing an
 * unsourced rule on which the oracles disagree would risk a false negative
 * (docs/development/architecture.md#vat-and-online-verification).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `MT`
 * prefix; all are normalized to eight digits.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:mt-vat-leading-zero] a leading zero is accepted;
 *  - [UNSOURCED:mt-vat-check-pair-range] check pairs 37-99 congruent mod 37 are accepted.
 *
 * Rules, sources and grades: docs/reference/mt.md#mt-vat-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/malta-tin.pdf OECD (jurisdiction-supplied by Malta) — Malta — Information on Tax Identification Numbers
 * @link https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf Revenue Commissioners (Ireland) — FOREIGN authority, cross-c… — The VIES Traders Manual, §4.8
 */
#[NumberType(
    iso: Iso::MT,
    kind: Kind::Vat,
    name: 'Maltese VAT',
    localName: 'VAT number',
    abbreviation: 'VAT',
)]
final readonly class Vat implements Detectable, Fakeable, NationalVatNumber, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights over all eight digits; the last two are the check digits (docs/reference/mt.md#mt-vat-provenance). */
    private const WEIGHTS = [3, 4, 6, 7, 8, 9, 10, 1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'MT')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (Weighted::sum($normalized, self::WEIGHTS) % 37 !== 0) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /** Select the least of the congruent terminal pairs accepted by the local parser. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $body = sprintf('%06d', Fake::rng($seed)->nextInt(0, 999_999));
        $residue = Weighted::sum($body.'00', self::WEIGHTS) % 37;
        $pair = (37 - $residue) % 37;

        return new static($body.sprintf('%02d', $pair));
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
     * still leading with `MT` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'MT')) {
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
     * Corroboration surface: the weighted mod-37 checksum only.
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
     * Canonical form: the fixed eight digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Maltese country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'MT';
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
            VatFormat::Separated => 'MT'.$this->value,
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
