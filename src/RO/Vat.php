<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO;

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
 * Romanian VAT number (CIF/CUI — Cod de Identificare Fiscală / Cod Unic de
 * Înregistrare) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `RO…` to. Romania's second number type
 * (after {@see \Stdnum\RO\Cnp\Cnp}). A CIF/CUI is 2 to 10 digits with a non-zero
 * leading digit and a weighted check digit.
 *
 * The check digit reuses the shared {@see Weighted} primitive with the weights
 * `7,5,3,2,1,7,5,3,2` over the number (left-padded to 9 digits); the
 * `×10 mod 11 mod 10` derivation is RO-local policy (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * A 13-digit CNP is deliberately **not** accepted here: a CNP is a personal tax
 * identifier, not a VAT number (it never appears in VIES), so it is a different
 * number type ({@see \Stdnum\RO\Cnp\Cnp}), not a VAT id. This is stricter than —
 * and a documented divergence from — python-stdnum's `ro/cf`, which conflates the
 * two (docs/reference/ro.md#ro-cif-vat-provenance).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `RO`
 * prefix; all are stripped to the canonical digit form.
 * ANAF publishes the weighted mod-11 rule in its D300 smart form (docs/reference/ro.md#ro-cif-vat-provenance).
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The CIF/CUI is the fiscal identification code (Codul de înregistrare în scopuri
 * de TVA — authority tax=T, a fact), so it registers under {@see Kind::Tax} as well
 * as {@see Kind::Vat}. Romania also assigns a VAT registration code to a natural
 * person carrying on independent activity (PFA; authority person=T), so
 * `Kind::Person` is in the maximal set (docs/development/architecture.md#registry-and-detection). The CUI value has **no offline
 * discriminator** between an entity and such a person, so the facet is a per-value
 * possibility, not a fact — every company CUI surfaces under a person scope too —
 * recorded as [UNSOURCED:ro-vat-person-possibility].
 *
 * Rules, sources and grades: docs/reference/ro.md#ro-cif-vat-provenance
 *
 * @link https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D300_v12.0.2_12022026.pdf ANAF D300 smart form, cif field and valid.isCUI
 * @link https://static.anaf.ro/static/10/Anaf/legislatie/Cod_fiscal_norme_2023.htm Agenția Națională de Administrare Fiscală (ANAF), consolidat… — Legea nr. 227/2015 privind Codul fiscal, ART. 316-318
 * @link https://static.anaf.ro/static/10/Anaf/cod_procedura/Cod_Procedura_Fiscala_2023.htm Agenția Națională de Administrare Fiscală (ANAF), consolidat… — Legea nr. 207/2015 privind Codul de procedură fiscală, ART. 82 alin. (1)
 */
#[NumberType(
    iso: Iso::RO,
    kind: Kind::Vat,
    name: 'Romanian VAT',
    localName: 'Cod de Identificare Fiscală',
    abbreviation: 'CIF',
    additionalKinds: [Kind::Person, Kind::Tax],
)]
final readonly class Vat implements Detectable, Fakeable, NationalVatNumber, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** The CIF/CUI check-digit weights over the number left-padded to 9 digits. */
    private const WEIGHTS = [7, 5, 3, 2, 1, 7, 5, 3, 2];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'RO')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class (digits) before length,
            // then the structural no-leading-zero rule. An empty or non-digit input is
            // InvalidFormat, a value outside 2..10 digits is InvalidLength, and a
            // right-length leading-zero value stays InvalidFormat.
            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            $length = strlen($normalized);
            if ($length < 2 || $length > 10) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[0] === '0') {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ((int) $normalized[$length - 1] !== self::checkDigit($normalized)) {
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

    /**
     * Construct a CUI with ANAF D300's published control rule, without a claim
     * about registration or allocation. The number encodes no date.
     */
    public static function fake(?int $seed = null, ?\DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $width = $rng->nextInt(1, 9);
        $body = (string) $rng->nextInt(1, 9);
        for ($i = 1; $i < $width; $i++) {
            $body .= $rng->nextInt(0, 9);
        }

        return new self($body.self::checkDigit($body.'0'));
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
     * still leading with `RO` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'RO')) {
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
     * Corroboration surface: the checksum only.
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
     * Canonical form: the digit string, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Romania's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'RO';
    }

    /**
     * VIES existence-check input: the digit string (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::revealTrailing($this->value, 2),
            VatFormat::Separated => 'RO '.$this->value,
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
     * The CIF/CUI check digit: `(10 · Σ weightᵢ·digitᵢ) mod 11 mod 10` over the
     * number without its check digit, left-padded to nine digits.
     */
    private static function checkDigit(#[\SensitiveParameter] string $number): int
    {
        $base = str_pad(substr($number, 0, -1), 9, '0', STR_PAD_LEFT);

        return 10 * Weighted::sum($base, self::WEIGHTS) % 11 % 10;
    }
}
