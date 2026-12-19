<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HR;

use DateTimeImmutable;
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
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Croatian VAT number (OIB, PDV-ID) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `HR…` to. The VAT id is the eleven-digit
 * OIB (osobni identifikacijski broj) with an `HR` prefix.
 *
 * The OIB identifies natural persons and businesses for tax purposes. Its VAT
 * form carries the HR prefix. The registry records the Vat, Company, Person and Tax facets.
 *
 * ## `Kind::Person` as a possibility, not a fact
 *
 * The OIB is assigned to natural persons too, so the authority marks person=T — but
 * Zakon o OIB-u čl. 3–4 states **by statute** that the digits *"ne sadrže
 * informacije … s obveznikom"* and are *"nekazujući"*: no holder class is derivable
 * from the value. Reporting every OIB as `person` is therefore a **false positive**
 * — a published legal-entity OIB is returned under `Scope::kind(Kind::Person)`.
 * Registry and detection put `Kind::Person` in the maximal set because the authority issues the OIB
 * to natural persons, so that false positive is the declared cost: the facet is a
 * possibility, [UNSOURCED:hr-vat-person-possibility], never a per-value fact and never
 * a discriminator. The statute specifies a random assignment.
 *
 * Enforced (all [SOURCED] — Narodne novine NN 1/09 Art. 3, OECD/EU TIN sheets;
 * hr.vat): eleven digits and the **ISO 7064 MOD 11,10** check digit — named
 * verbatim in the official gazette. The OIB is ten randomly chosen digits plus one
 * control digit and carries **no** personal information (no embedded date, so no
 * future-date check) and no positional constraint (leading zeros are valid). The check is
 * the shared {@see Iso7064Mod11_10} primitive — the same one the German USt-IdNr
 * and Dutch btw-id use (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `HR`
 * prefix; all are normalized to eleven digits.
 *
 * Rules, sources and grades: docs/reference/hr.md#hr-vat-provenance
 *
 * @link https://narodne-novine.nn.hr/clanci/sluzbeni/2009_01_1_6.html Ministry of Finance — Pravilnik o osobnom identifikacijskom broju, NN 1/2009, article 3(1) (generation)
 * @link https://narodne-novine.nn.hr/clanci/sluzbeni/2008_05_60_2033.html Hrvatski sabor / Narodne novine — Zakon o osobnom identifikacijskom broju, NN 60/2008
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Croatia (HR), version 12/07/2023 — file TIN_-_country_sheet_HR_en.pdf i…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/croatia-tin.pdf OECD (jurisdiction-supplied) — Croatia - Information on Personal Identification Number (OIB)
 * @link https://www.zakon.hr/z/1455/zakon-o-porezu-na-dodanu-vrijednost Narodne novine / zakon.hr consolidated text — Zakon o porezu na dodanu vrijednost, članak 77. (NN 73/13, 143/14, 115/16, 106/18, 121/19…
 * @link https://narodne-novine.nn.hr/clanci/sluzbeni/2026_04_37_450.html Hrvatski zavod za zdravstveno osiguranje / Narodne novine — Odluka o iskaznici osigurane osobe Hrvatskog zavoda za zdravstveno osiguranje, NN 37/2026
 */
#[NumberType(
    iso: Iso::HR,
    kind: Kind::Vat,
    name: 'Croatian VAT',
    localName: 'Osobni identifikacijski broj',
    abbreviation: 'OIB',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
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
            if (str_starts_with($normalized, 'HR')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidVatException::invalidLength($normalized);
            }
            if (! Iso7064Mod11_10::isValid($normalized)) {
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
     * still leading with `HR` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'HR')) {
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
     * Corroboration surface: the ISO 7064 Mod 11,10 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic OIB with its ISO 7064 MOD 11,10 check digit (docs/reference/hr.md#hr-vat-provenance).
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: the OIB has no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 10; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static($body.Iso7064Mod11_10::checkDigit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed eleven digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Croatian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'HR';
    }

    /**
     * VIES existence-check input: the eleven-digit number (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 10),
            VatFormat::Separated => 'HR'.$this->value,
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
