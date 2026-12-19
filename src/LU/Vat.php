<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LU;

use DateTimeImmutable;
use JsonSerializable;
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
 * Luxembourg VAT number (n° TVA, taxe sur la valeur ajoutée) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `LU…` to. A n° TVA is eight digits whose
 * last two are check digits.
 *
 * Enforced (docs/reference/lu.md#lu-vat-provenance): eight digits and the checksum — the first six digits as an
 * integer, `mod 89`, must equal the last two (zero-padded). This is a country-
 * specific derivation (a modulus of a digit block, not a weighted sum), so it
 * stays local; no shared `Algorithm\` primitive fits (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Provenance: the eight-digit format is [SOURCED] (the Luxembourg state eCDF
 * structure sheet and the EUIPO EU-VAT table), which also — by giving positional
 * notes for peer countries but **none** for Luxembourg — sources the *absence* of
 * any leading-digit rule. The `mod 89` checksum is [CORROBORATED:lu-vat-checksum] (python-stdnum,
 * stdnum-js and the braemoor lineage agree; the anchor recomputes). BMF's
 * official cross-country VAT publication now supplies the exact formula;
 * an AED issuing-authority formula remains unlocated (docs/reference/lu.md#lu-vat-provenance).
 *
 * Input may carry `.` `/` `,` `-` `:` separators, whitespace and a leading `LU`
 * prefix; all are normalized to eight digits.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/lu.md#lu-vat-provenance
 *
 * @link https://impotsdirects.public.lu/fr/az/n/num__ro_dossier.html ACD (Luxembourg) — Numéro de dossier - Matricule - NIF ou TIN
 * @link https://ccss.public.lu/dam-assets/seculine/ccss-structure-numero-identite-FR.pdf CCSS (Luxembourg) — Structure du numéro d'identité (« matricule »)
 * @link https://guichet.public.lu/fr/entreprises/creation-developpement/obligations-fiscales-sociales/impots/inscription-tva.html Guichet.lu (Luxembourg government portal) / AED — Inscription à la TVA
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::LU,
    kind: Kind::Vat,
    name: 'Luxembourg VAT',
    localName: 'Numéro d\'identification à la taxe sur la valeur ajoutée',
    abbreviation: 'TVA',
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'LU')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (sprintf('%02d', ((int) substr($normalized, 0, 6)) % 89) !== substr($normalized, -2)) {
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
     * still leading with `LU` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'LU')) {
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
     * Corroboration surface: the mod-89 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct six body digits and the two-digit modulo-89 VAT control
     * (docs/reference/lu.md#lu-vat-provenance), preserving leading zeros. This is not a matricule generator.
     * Registration is not established; no date is encoded, so now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 6; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static($body.sprintf('%02d', (int) $body % 89));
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
     * VIES existence-check input: the Luxembourg country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'LU';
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
            VatFormat::Separated => 'LU'.$this->value,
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
