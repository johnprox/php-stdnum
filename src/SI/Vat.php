<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SI;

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
use Stdnum\SI\Internal\VatFaker;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Slovenian VAT number (ID za DDV, davčna številka) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `SI…` to. The VAT id is the eight-digit
 * tax number (davčna številka) with an `SI` prefix; its last digit is a check
 * digit.
 *
 * Enforced (docs/reference/si.md#si-vat-provenance): eight digits, the **first non-zero** — both [SOURCED]
 * (FURS: *"the first digit cannot be 0"*; OECD: the seven-digit base lies in
 * 1,000,000–9,999,999) — and the weighted mod-11 check over the first seven
 * digits with weights `8,7,6,5,4,3,2`: `check = 11 − (Σ wᵢ·dᵢ mod 11)`, where a
 * remainder of 1 yields check digit `0` and a remainder of 0 leaves no valid
 * check digit (the base was never issued) and is rejected. The weights and the
 * two special cases are [CORROBORATED:si-vat-checksum], explicitly documented by
 * BMF's official cross-country VAT publication rather than an obtained FURS formula. The weighted sum is the shared
 * {@see Weighted} primitive; SI keeps its own modulus (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * The davčna številka is Slovenia's **universal tax number** (FURS/OECD),
 * distinct from the citizen number (EMŠO, {@see \Stdnum\SI\Emso}), so it registers
 * under both {@see Kind::Vat} and {@see Kind::Tax} (docs/development/architecture.md#registry-and-detection).
 *
 * ## The person facet (docs/development/architecture.md#registry-and-detection)
 *
 * FURS states the davčna is *"the identification sign, which defines the taxpayer
 * (individuals and legal entities)"* (authority person=T): one eight-digit form
 * serves both holder classes with **no offline discriminator** between them, so the
 * value cannot prove it belongs to a natural person. `Kind::Person` joins the
 * MAXIMAL facet set so a person-scope search finds the type, but it is a per-value
 * **possibility, not a fact** — recorded as an acceptance-side residual
 * [UNSOURCED:si-vat-person-possibility] rather than a `BranchFaceted` split
 * (the number contains no published discriminator).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `SI`
 * prefix; all are normalized to eight digits.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/si.md#si-vat-provenance
 *
 * @link https://www.fu.gov.si/davki_in_druge_dajatve/poslovanje_z_nami/vpis_v_davcni_register_in_davcna_stevilka Finančna uprava Republike Slovenije (FURS) — Vpis v davčni register in davčna številka
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovenia-tin.pdf Finančna uprava Republike Slovenije, via the OECD AEOI porta… — Jurisdiction's name: SLOVENIA — Information on Tax Identification Numbers, Sections I-II
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::SI,
    kind: Kind::Vat,
    name: 'Slovenian VAT',
    localName: 'Davčna številka',
    abbreviation: 'ID za DDV',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights over the first seven digits; the eighth is the check digit (docs/reference/si.md#si-vat-provenance). */
    private const WEIGHTS = [8, 7, 6, 5, 4, 3, 2];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'SI')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class (digits) before length,
            // then the non-zero-leading rule (FURS: first digit != 0). Empty or
            // non-digit is InvalidFormat, a wrong-length digit string is InvalidLength,
            // and a right-length leading-zero value stays InvalidFormat.
            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[0] === '0') {
                throw InvalidVatException::invalidFormat($normalized);
            }

            // check = 11 − (Σ wᵢ·dᵢ mod 11): remainder 1 → check 0; remainder 0 → 11,
            // which no single digit can match, so the base is rejected.
            $check = 11 - Weighted::sum($normalized, self::WEIGHTS) % 11;
            $expected = $check === 10 ? 0 : $check;
            if ((int) $normalized[7] !== $expected) {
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
     * still leading with `SI` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'SI')) {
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
     * Construct a synthetic seven-digit tax-number body and VAT control (docs/reference/si.md#si-vat-provenance).
     * Bounded selection excludes remainder zero and maps remainder one to zero.
     * No holder class or registration is established; now is ignored.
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
     * VIES existence-check input: the Slovenian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'SI';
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
            VatFormat::Masked => Mask::window($this->value, 0, 7),
            VatFormat::Separated => 'SI'.$this->value,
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
