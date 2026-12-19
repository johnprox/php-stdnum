<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LT;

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
 * Lithuanian VAT number (PVM, PVM mokėtojo kodas) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `LT…` to. PVM codes have a historical
 * nine-digit form and a current twelve-digit form, the last digit a weighted
 * mod-11 check. Generation uses only the current twelve-digit composition.
 *
 * Enforced (docs/reference/lt.md#lt-vat-provenance): the length (9 or 12), the PVM index `1` in the penultimate
 * position, and the check digit. The check is a
 * weighted mod-11 over every digit but the last, with cyclic weights `1 + (i mod
 * 9)`; when that first pass yields 10 the cascade recomputes with the shifted
 * weights `1 + ((i+2) mod 9)`, `mod 11 mod 10`. Both stages apply at **both**
 * lengths. The weighted sums are the shared {@see Weighted} primitive; LT keeps
 * its derivation local (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Provenance: the twelve-digit form is [SOURCED] (VMI order No. 178 as in force,
 * point 23). The nine-digit form, PVM index included, is [SOURCED] for the codes
 * of that form, all issued before 2004-03-14: the same order composed the code of
 * a legal person registered before then from its legal-entity code, the PVM index
 * and the check digit in every version from 2004-03-15 to 2014-06-29; VMI order
 * VA-16, in force, keeps those codes, and every nine-digit code in VMI's taxpayer
 * register carries the index (docs/reference/lt.md#lt-vat-provenance). The two-stage
 * checksum is [CORROBORATED:lt-vat-checksum] (implementations reproduce it, the published anchors
 * recompute, and the construction matches the officially-documented asmens-kodas
 * cascade; lt.vat).
 *
 * Both PVM widths accept a first-pass remainder of 10 and use the second pass.
 * The OECD Lithuanian TIN sheet gives a different rule for the legal-entity
 * code (ja_kodas). VMI records this in a separate field from pvm_kodas.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `LT`
 * prefix; all are normalized to nine or twelve digits.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * legal-entity code (`lt-juridinio-asmens-kodas`), which a code with eighth digit
 * 1 cannot be told from, and the Taxpayers' Register code
 * (`lt-vmi-register-code`), ten digits with no check.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/lt.md#lt-vat-provenance
 *
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.93B038827038/iqRzbVAbDG VMI (Lithuania) — order No. 178 as in force from 2026-04-01: point 23 (the PVM code's composition), point 55.3 (the VAT registration certificate)
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.93B038827038/vViUqOJvjj VMI (Lithuania) — order No. 178 as in force from 2013-10-02 to 2014-06-29, point 37 (the nine-digit code of a legal person registered as a VAT payer before 2004-03-14; the sentence stands in every version from 2004-03-15)
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.47429525A3B9 VMI (Lithuania) — order VA-16 of 2004-02-12, points 3.3–3.4 (the nine-digit codes of legal persons registered before 2004-03-14, kept and prefixed LT)
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.109154457D67/xoqdkEZIru VMI (Lithuania) — order VA-95 as in force from 2022-07-13 (taxpayer identification codes)
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.D73407FBABEC/tmvOWjqBMk VMI (Lithuania) — order VA-1 as in force from 2023-11-30 (VAT refund requests: NVAT and TIN)
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::LT,
    kind: Kind::Vat,
    name: 'Lithuanian VAT',
    localName: 'PVM mokėtojo kodas',
    abbreviation: 'PVM',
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
            if (str_starts_with($normalized, 'LT')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9 && strlen($normalized) !== 12) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[strlen($normalized) - 2] !== '1') {
                throw InvalidVatException::invalidComponent($normalized);
            }
            if (self::checkDigit(substr($normalized, 0, -1)) !== $normalized[strlen($normalized) - 1]) {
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
     * still leading with `LT` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'LT')) {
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
     * Corroboration surface: the two-stage mod-11 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the current twelve-digit PVM form: ten sequence digits, index
     * 1, and the two-pass mod-11 control (docs/reference/lt.md#lt-vat-provenance). Historical nine-digit
     * generation is not exposed. Registration is not established; now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 10; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $body .= '1';

        return new static($body.self::checkDigit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the nine or twelve digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Lithuanian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'LT';
    }

    /**
     * VIES existence-check input: the digits (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::revealTrailing($this->value, 1),
            VatFormat::Separated => 'LT'.$this->value,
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
     * The check digit over the body (all digits but the last): a weighted mod-11
     * with cyclic weights `1 + (i mod 9)`. When that first pass yields 10 the
     * cascade recomputes with the shifted weights `1 + ((i+2) mod 9)`, the check
     * digit being that second sum `mod 11 mod 10`.
     *
     * The second stage applies at **both** lengths. It was briefly withheld from
     * the nine-digit form on the strength of the OECD Lithuania TIN sheet, whose
     * remainder-10 "another code is taken from the unused set" rule is stated of
     * the **legal-entity code** (`ja_kodas`) — a different identifier, published
     * by VMI in a different field from `pvm_kodas`. Live registrations disprove
     * the transplant: `582324414` (first pass 10, second-stage digit 4) is
     * VAT-registered and returns VALID from EU VIES, and its own legal-entity
     * code is the visibly different `158232449`. See lt.vat and the reality
     * corpus at `tests/Reality/corpora/lt-vat-issued.json`.
     */
    private static function checkDigit(#[\SensitiveParameter] string $body): string
    {
        $length = strlen($body);

        $weights = [];
        for ($i = 0; $i < $length; $i++) {
            $weights[] = 1 + $i % 9;
        }
        $check = Weighted::sum($body, $weights) % 11;

        if ($check !== 10) {
            return (string) $check;
        }

        $weights = [];
        for ($i = 0; $i < $length; $i++) {
            $weights[] = 1 + ($i + 2) % 9;
        }

        return (string) (Weighted::sum($body, $weights) % 11 % 10);
    }
}
