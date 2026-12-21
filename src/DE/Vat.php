<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Algorithm\Iso7064Mod11_10;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * German VAT number (Umsatzsteuer-Identifikationsnummer, USt-IdNr.) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `DE…` to. Construction validates the
 * 9-digit number (format → length → check digit); the check digit is the
 * standard {@see Iso7064Mod11_10} (ISO/IEC 7064 MOD 11,10).
 *
 * Validity gates on the 9-digit structure + checksum only. Unlike the reference
 * oracle it does **not** reject a leading-zero number as a format error: the
 * issuing authority (BZSt) specifies the structure as "neun, nur Ziffern" (nine,
 * digits only) with no leading-digit rule — and states such rules where they do
 * apply (Romania "not beginning with 0", Belgium prepends a 0), so their absence
 * for Germany is meaningful. The oracle's rejection is therefore unsourced;
 * enforcing it would invent a false-negative rule. Per the format/existence
 * boundary (docs/development/architecture.md#vat-and-online-verification), we accept the number as structurally valid and leave
 * whether it is *assigned* to VIES ({@see ExistenceVerifiable}).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `DE`
 * prefix; all are stripped to the canonical 9-digit form.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:de-vat-leading-zero] a USt-IdNr. beginning with 0 is accepted when its check digit passes.
 *
 * Rules, sources and grades: docs/reference/eu.md#eu-vat-provenance-and-dispatch
 *
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — Member-State-authorised UID construction rules, November 2020, p. 3 (generation)
 * @link https://www.gesetze-im-internet.de/ustg_1980/__27a.html Bundesministerium der Justiz / Bundesamt fuer Justiz - Geset… — Umsatzsteuergesetz (UStG) § 27a Umsatzsteuer-Identifikationsnummer
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/germany-tin.pdf OECD (jurisdiction-supplied by Germany) — Jurisdiction's name: Germany - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::DE,
    kind: Kind::Vat,
    name: 'German VAT',
    localName: 'Umsatzsteuer-Identifikationsnummer',
    abbreviation: 'USt-IdNr.',
    additionalKinds: [Kind::Company],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public int $checkDigit;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'DE')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 9) {
                // Nine digits plus a five-digit Unterscheidungsmerkmal, the core passing
                // the USt-IdNr check, is a Wirtschafts-Identifikationsnummer — a declared
                // class, not a typo. Classified at the length rejection, after the format
                // check, so a malformed value keeps its own reason (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidLength($normalized);
            }

            if (! Iso7064Mod11_10::isValid($normalized)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->checkDigit = (int) $normalized[8];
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
     * still leading with `DE` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'DE')) {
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
     * Corroboration surface: the ISO 7064 Mod 11,10 check digit only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic USt-IdNr. in the non-zero-leading subset (docs/reference/eu.md#eu-vat-provenance-and-dispatch).
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: it encodes no date.
     * This generation subset does not narrow the validator's accepted domain.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = (string) $rng->nextInt(1, 9);
        for ($i = 0; $i < 7; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static($body.Iso7064Mod11_10::checkDigit($body));
    }

    /** WIdV §1(2) covers VAT numbers issued through 30 November 2024. */
    public function toWIdNr(
        #[\SensitiveParameter] DateTimeImmutable $issuedOn,
        #[\SensitiveParameter] ?string $activityDiscriminator = null,
    ): ?WIdNr {
        if ($activityDiscriminator !== null && (strlen($activityDiscriminator) !== 5 || ! ctype_digit($activityDiscriminator))) {
            throw new InvalidArgumentException('Expected five activity discriminator digits.');
        }

        if ((int) date_format($issuedOn, 'Ymd') > 20241130) {
            return null;
        }

        return new WIdNr('DE'.$this->value.$activityDiscriminator);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 9 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Germany's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'DE';
    }

    /**
     * VIES existence-check input: the 9-digit number (identical to the value).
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
}
