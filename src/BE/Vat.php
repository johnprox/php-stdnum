<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE;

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
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\Mod97Complement;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Belgian VAT number (ondernemingsnummer / n° d'entreprise) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `BE…` to. The enterprise number is 10
 * digits whose leading digit is 0 or 1; a legacy 9-digit form is zero-padded on
 * the left.
 *
 * Enforced (all SOURCED — FOD Economie / SPF Économie "Cookbook KBO/BCE",
 * be.vat): the `[01][0-9]{9}` structure and the "division by 97" checksum, the
 * last two digits compared literally with `97 - (first 8 digits mod 97)` (range
 * `01..97`; see {@see control()}), so the congruent but impossible controls `00`,
 * `98` and `99` are rejected. The leading `0`/`1` is a
 * validity rule, not cosmetic — an establishment-unit number
 * (vestigingseenheidsnummer) leads with 2–8 (RSZ DmfA zone 00042) and is not a VAT
 * number. One whose "delen door 97" control passes is reported as the declared
 * class `be-establishment-unit` ({@see \Stdnum\Registry\UnsupportedIdentifiers});
 * any other leading 2–9 is rejected as an invalid component.
 *
 * The degenerate all-zero number `0000000000` is rejected (`InvalidChecksum`): a
 * body of 0 requires the control `97`, so it fails the control rule above.
 * python-stdnum rejects it too, but through an `int(number) > 0` guard that is not
 * in the primary source and is not adopted here — `0000000097` is well-formed and
 * accepted (docs/reference/be.md#be-vat-provenance).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace, a leading `BE` prefix
 * and the written `(0)` convention; all are normalized to 10 digits.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:be-vat-zero-body] the zero body (0000000097) is accepted; no allocation floor is published.
 *
 * Rules, sources and grades: docs/reference/be.md#be-vat-provenance
 *
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — Member-State-authorised UID construction rules, November 2020, p. 2 (generation)
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://finance.belgium.be/en/enterprises/vat/declaration/registration-change-cancellation-activity FPS Finance (SPF Finances / FOD Financien), Belgium — VAT - Registration, change and cancellation of activity
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/belgium-tin.pdf OECD (jurisdiction-supplied by Belgium) — Jurisdiction's name: Belgium - Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::BE,
    kind: Kind::Vat,
    name: 'Belgian VAT',
    localName: 'ondernemingsnummer',
    abbreviation: 'BTW',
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
            if (str_starts_with($normalized, 'BE')) {
                $normalized = substr($normalized, 2);
            }
            if (str_starts_with($normalized, '(0)')) {
                $normalized = '0'.substr($normalized, 3);
            }
            if (strlen($normalized) === 9) {
                $normalized = '0'.$normalized; // legacy 9-digit form
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 10) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[0] !== '0' && $normalized[0] !== '1') {
                // A leading 2–8 with a passing "delen door 97" control is a KBO
                // establishment-unit number, a declared class rather than a typo.
                // Classified after the format and length checks so a malformed value
                // keeps its own reason (docs/development/architecture.md#validation-and-typed-failures); any other leading 2–9 stays an
                // ordinary component error.
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidComponent($normalized);
            }
            if ((int) substr($normalized, 8, 2) !== self::control(substr($normalized, 0, 8))) {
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
     * still leading with `BE` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'BE')) {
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
     * Corroboration surface: the mod-97 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic enterprise-number form with a leading 0 or 1 (docs/reference/be.md#be-vat-provenance).
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: it encodes no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = (string) $rng->nextInt(0, 1);
        for ($i = 0; $i < 7; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static($body.sprintf('%02d', self::control($body)));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Belgium's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'BE';
    }

    /**
     * VIES existence-check input: the 10-digit number (identical to the value).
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
                '%s.%s.%s',
                substr($this->value, 0, 4),
                substr($this->value, 4, 3),
                substr($this->value, 7, 3),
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

    /**
     * The producible control field for an eight-digit body: `97 - (body mod 97)`,
     * range `01..97`.
     *
     * Compared literally rather than via `(body + control) mod 97 === 0`, because
     * that congruence has **two** solutions inside a two-digit field whenever the
     * body's remainder is 0, 95 or 96 — admitting the impossible controls `00`,
     * `99` and `98` alongside the real `97`, `02` and `01`. KBO adjudicates each
     * pair directly: the impossible spelling is `ONGELDIG`, its companion merely
     * `NIET TOEGEWEZEN` (docs/reference/be.md#be-vat-provenance).
     */
    private static function control(#[\SensitiveParameter] string $body): int
    {
        return Mod97Complement::of($body);
    }
}
