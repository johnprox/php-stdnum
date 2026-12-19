<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EE;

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
 * Estonian VAT number (KMKR, käibemaksukohustuslase number) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `EE…` to. The KMKR is nine digits whose
 * last digit is a weighted mod-10 check digit.
 *
 * Enforced (docs/reference/ee.md#ee-vat-provenance): nine digits and the weighted checksum over all nine with
 * weights `3,7,1,3,7,1,3,7,1`, valid when `Σ wᵢ·dᵢ mod 10 == 0` (the ninth weight
 * being 1, this is the usual "the check digit closes the sum to a multiple of
 * ten"). The weighted sum is the shared {@see Weighted} primitive; EE keeps its
 * own modulus (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Residual: the all-zero value `000000000` has weighted sum 0 (≡ 0 mod 10) and is
 * accepted; it is not an issued KMKR, but the checksum alone cannot exclude it
 * (python-stdnum accepts it likewise, and VIES rejects it on existence).
 *
 * Provenance: the structure and the checksum are [SOURCED] to the Maksukohustuslaste
 * registri põhimäärus § 59(3) (RT I, 29.10.2026, 13): the KMKR number is `EE` + an
 * eight-symbol unique code + a check digit *"meetodiga 7-3-1 arvutatud"* — the 7-3-1
 * weights read from the right, which are the `3,7,1,…` above read from the left
 * (docs/reference/ee.md#ee-vat-provenance). **No leading-digit rule** is imposed: although
 * every issued KMKR observed so far begins `10`, that is an allocation pattern,
 * not a sourced validation rule, and enforcing it would risk a false negative on
 * a future range (docs/development/architecture.md#vat-and-online-verification).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `EE`
 * prefix; all are normalized to nine digits.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:ee-vat-no-prefix-rule] a number not beginning 10, 000000000 included, is accepted.
 *
 * Rules, sources and grades: docs/reference/ee.md#ee-vat-provenance
 *
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — Member-State-authorised UID construction rules, November 2020, p. 22 (generation)
 * @link https://www.riigiteataja.ee/akt/129102026013 Vabariigi Valitsus, Riigi Teataja — Maksukohustuslaste registri põhimäärus, § 59(3) (terviktekst RT I, 29.10.2026, 13; in force from 01.11.2026)
 * @link https://www.emta.ee/en/business-client/taxes-and-payment/value-added-tax/registration-vat-payer/vat-number-validation Maksu- ja Tolliamet (Estonian Tax and Customs Board) — VAT number validation / Registration as a VAT payer
 * @link https://maasikas.emta.ee/saqu/public/kmkrnr?lang=en Maksu- ja Tolliamet (e-MTA public inquiry) — Value added tax (VAT) identification number search
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/estonia-tin.pdf OECD (jurisdiction-supplied) — Estonia - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::EE,
    kind: Kind::Vat,
    name: 'Estonian VAT',
    localName: 'Käibemaksukohustuslase number',
    abbreviation: 'KMKR',
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights over all nine digits; the ninth (weight 1) is the check digit (docs/reference/ee.md#ee-vat-provenance). */
    private const WEIGHTS = [3, 7, 1, 3, 7, 1, 3, 7, 1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'EE')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (Weighted::sum($normalized, self::WEIGHTS) % 10 !== 0) {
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
     * still leading with `EE` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'EE')) {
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
     * Corroboration surface: the weighted mod-10 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic KMKR in the observed 10-leading subset (docs/reference/ee.md#ee-vat-provenance).
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: it encodes no date.
     * This generation subset does not narrow the validator's accepted domain.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '10';
        for ($i = 0; $i < 6; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $check = (10 - Weighted::sum($body.'0', self::WEIGHTS) % 10) % 10;

        return new static($body.$check);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed nine digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Estonian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'EE';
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
            VatFormat::Masked => Mask::window($this->value, 0, 8),
            VatFormat::Separated => 'EE'.$this->value,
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
