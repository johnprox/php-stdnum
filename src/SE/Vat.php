<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SE;

use DateTimeImmutable;
use InvalidArgumentException;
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
 * Swedish VAT number (momsregistreringsnummer) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `SE…` to. The number is a 10-digit
 * organisationsnummer (or a sole trader's personnummer) followed by the fixed
 * group suffix `01`, twelve digits in all.
 *
 * Enforced (all SOURCED — Skatteverket / the EU VAT number-format tables,
 * se.vat): the twelve-digit structure, the mandatory `01` group suffix, and the
 * standard Luhn (mod-10) check over the ten-digit organisation number. The `01`
 * suffix is a fixed group number; anything else is not a Swedish VAT number.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `SE`
 * prefix; all are normalized to 12 digits.
 *
 * Rules, sources and grades: docs/reference/se.md#se-vat-provenance
 *
 * @link https://www.skatteverket.se/foretag/moms/saljavarorochtjanster/forsaljningtillandraeulander/kontrolleramomsregistreringsnummervatnummer/momsregistreringsnummer.4.18e1b10334ebe8bc80002649.html Skatteverket (the Swedish Tax Agency) — Momsregistreringsnummer (VAT-nummer) i EU-länderna
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/sweden-tin.pdf Skatteverket / Sweden, via the OECD AEOI portal / European T… — Sweden - Information on Tax Identification Numbers
 * @link https://www.skatteverket.se/foretag/moms/kopavarorochtjanster/inkopfranandraeulander/kopatjansterfranandraeulander Skatteverket — VAT number's organisation/person-number relationship
 * @link https://www.skatteverket.se/download/18.515a6be615c637b9aa49061/1498743902529/atagande_20170628.pdf Skatteverket — OrganisationsnummerTYPE structure (generation subset)
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — VAT construction rules, November 2020, p.19 (Luhn formula)
 */
#[NumberType(
    iso: Iso::SE,
    kind: Kind::Vat,
    name: 'Swedish VAT',
    localName: 'momsregistreringsnummer',
    abbreviation: 'Momsnr',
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
            if (str_starts_with($normalized, 'SE')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class (digits) before length,
            // then the mandatory `01` group suffix. Empty or non-digit is InvalidFormat,
            // a wrong-length digit string is InvalidLength, and a right-length value
            // without the `01` suffix stays InvalidFormat.
            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 12) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (substr($normalized, -2) !== '01') {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (! Luhn::isValid(substr($normalized, 0, 10))) {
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
     * still leading with `SE` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'SE')) {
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
     * Corroboration surface: the Luhn checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the organisation-shaped subset: third digit 2..9, a Luhn
     * control over the ten-digit core, then the fixed 01 suffix (docs/reference/se.md#se-vat-provenance).
     * This establishes neither allocation nor VAT registration. No personal
     * date is generated, and now is accepted without affecting the result.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 9; $i++) {
            $body .= (string) $rng->nextInt($i === 2 ? 2 : 0, 9);
        }

        return new static($body.Luhn::checkDigit($body).'01');
    }

    /** Test the ten positions before the VAT suffix against organisation number rules. */
    public function toOrgnr(): ?Orgnr
    {
        return Orgnr::tryParse(substr($this->value, 0, 10));
    }

    /** Only for a known sole trader. Supply the two leading year digits independently. */
    public function toPersonnummer(#[\SensitiveParameter] string $century, #[\SensitiveParameter] DateTimeImmutable $now): ?Personnummer
    {
        if (strlen($century) !== 2 || ! ctype_digit($century)) {
            throw new InvalidArgumentException('Expected two century digits.');
        }

        return Personnummer::tryParse($century.substr($this->value, 0, 10), $now);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 12 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Sweden's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'SE';
    }

    /**
     * VIES existence-check input: the 12-digit number (identical to the value).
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
            VatFormat::Separated => sprintf(
                '%s-%s %s',
                substr($this->value, 0, 6),
                substr($this->value, 6, 4),
                substr($this->value, 10, 2),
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
