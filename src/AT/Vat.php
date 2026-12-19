<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AT;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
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
 * Austrian VAT number (UID, Umsatzsteuer-Identifikationsnummer) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `AT…` to. The UID is the letter `U`
 * followed by eight digits; the last of those is a check digit.
 *
 * Enforced (all SOURCED — Bundesministerium für Finanzen, at.vat): the
 * `U########` structure and the check digit, `(6 - Luhn residue of the seven
 * identifier digits) mod 10`. The check reuses the shared Luhn residue primitive
 * {@see Luhn::checksum()}; the leading `U` is a fixed literal, not part of the
 * checksum input.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `AT`
 * prefix; all are normalized to the nine-character `U########` form.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * nine-digit Steuernummer a Finanzamt assigns (`at-steuernummer`), refused here as
 * an ordinary malformed UID because its check digit is unpublished.
 *
 * Rules, sources and grades: docs/reference/at.md#at-vat-provenance
 *
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — Member-State-authorised UID construction rules, November 2020, p. 1 (generation)
 * @link https://www.usp.gv.at/themen/steuern-finanzen/umsatzsteuer-ueberblick/weitere-informationen-zur-umsatzsteuer/umsaetze-mit-auslandsbezug/umsatzsteuer-identifikationsnummer.html Unternehmensserviceportal (USP), content owner Bundesministe… — Umsatzsteuer-Identifikationsnummer (Letzte Aktualisierung: 1. Januar 2026)
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://www.ris.bka.gv.at/NormDokument.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10008147&Paragraf=30c Bundeskanzleramt Oesterreich - Rechtsinformationssystem des… — Allgemeines Sozialversicherungsgesetz (ASVG) § 30c, Bundesrecht konsolidiert, tagesaktuell…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/austria-tin.pdf OECD (jurisdiction-supplied by Austria) — Jurisdiction's name: AUSTRIA - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::AT,
    kind: Kind::Vat,
    name: 'Austrian VAT',
    localName: 'Umsatzsteuer-Identifikationsnummer',
    abbreviation: 'UID',
    additionalKinds: [Kind::Company],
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
            if (str_starts_with($normalized, 'AT')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The UID
            // alphabet is the letter U and digits; empty or anything else is
            // InvalidFormat, a wrong-length in-alphabet value is InvalidLength, and the
            // U-prefix structure stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^U0-9]/', $normalized) === 1) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[0] !== 'U' || ! ctype_digit(substr($normalized, 1))) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ((int) $normalized[8] !== self::checkDigit(substr($normalized, 1, 7))) {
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
     * still leading with `AT` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'AT')) {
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
     * Corroboration surface: the check digit only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic UID using the formation rule in at.vat.
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: the UID has no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 7; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static('U'.$body.self::checkDigit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed `U` + 8 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Austria's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'AT';
    }

    /**
     * VIES existence-check input: the `U########` number (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 1, 6),
            VatFormat::Separated => 'AT'.$this->value,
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
     * The UID check digit: `(6 - Luhn residue of the seven identifier digits) mod
     * 10`. The `+ 10` keeps the intermediate non-negative under PHP's modulo.
     */
    private static function checkDigit(#[\SensitiveParameter] string $identifier): int
    {
        return (6 - Luhn::checksum($identifier) + 10) % 10;
    }
}
