<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IT\PartitaIva;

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
use Stdnum\IT\PartitaIva\Enum\PartitaIvaFormat;
use Stdnum\IT\PartitaIva\Exception\InvalidPartitaIvaException;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Italian Partita IVA (VAT number) value object.
 *
 * Construction validates the input end-to-end (length → format → check digit);
 * if a PartitaIva instance exists, the underlying string is a valid Partita IVA.
 * The personal fiscal code (Codice Fiscale) is a separate number type.
 *
 * The 11 digits are a 7-digit sequential taxpayer id, a 3-digit Agenzia office
 * code (historically the province), and a check digit computed by the standard
 * {@see Luhn} (mod-10) over the first ten digits. The office code is **not**
 * range-checked: only the Luhn check and the 11-digit structure gate validity.
 * The governing law (D.M. 23/12/1976) defines the office code only abstractly as
 * "il codice identificativo della provincia" — no authoritative enumeration or
 * range exists (the oracle's set is uncited folklore), so per the format/
 * existence boundary (docs/development/architecture.md#vat-and-online-verification) offline enforces only the sourced format + Luhn
 * and defers a code's actual validity to VIES; range-checking it would risk a
 * CF-century-style false negative (docs/reference/it.md#it-partita-iva-provenance). Semantic extraction (province) is
 * deferred for the same reason — it needs its own sourced table.
 *
 * Input may carry surrounding separators and a leading intracommunity `IT`
 * prefix; both are stripped to the canonical 11-digit form.
 *
 * Known limitation: the eleven-digit structure and its check digit are defined for the
 * codice fiscale of non-natural persons (D.M. 23/12/1976 n. 13813 arts. 8–9) and the
 * provisional codice fiscale of natural persons (art. 10); a Partita IVA shares them
 * where the Agenzia assigns it *"coincidente con il codice fiscale"*. A numeric codice
 * fiscale that is not a VAT number — an association, a public body that holds a
 * separate Partita IVA, a provisional personal code — passes too and is reported as
 * VAT: [UNSOURCED:it-partitaiva-vat-ambiguous]. VIES decides VAT existence (docs/reference/it.md#it-partita-iva-provenance).
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:it-partitaiva-luhn-attachment] the Luhn check applied to every Partita IVA;
 *  - [UNSOURCED:it-partitaiva-office-code-unchecked] any office code and the zero serial are accepted.
 *
 * Rules, sources and grades: docs/reference/it.md#it-partita-iva-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/italy-tin.pdf OECD (jurisdiction-supplied by Italy) — Italy — Information on Tax Identification Numbers
 * @link https://def.finanze.it/DocTribFrontend/getAttoNormativoDetail.do?ACTION=getArticolo&id={8D93A450-E5FE-47FC-A6F0-F938769051BF}&codiceOrdinamento=200000800000000&articolo=Articolo%208 Ministero dell'Economia e delle Finanze (DEF) — Decreto del 23/12/1976 n. 13813, artt. 8–10 (in force since 13/01/1977)
 * @link https://www.agenziaentrate.gov.it/portale/documents/20143/274910/AA7_10+istruzioni_2025.pdf/9505f013-bbfd-c116-397e-6d10a583ed95 Agenzia delle Entrate — Istruzioni per la compilazione, modello AA7/10 (2025), quadro A, casella 1
 * @link https://www.agenziaentrate.gov.it/portale/documents/20143/228051/Piva_1.2_PartitaIva_31genn2019.pdf/110f3c1c-eaec-7b01-0831-99606feed1ac Agenzia delle Entrate (Italy) — Carta dei servizi — 1 Area identificazione del contribuente, 1.2 Partita IVA
 * @link https://www.agenziaentrate.gov.it/portale/schede/istanze/aa7_10/np-aa7_10 Agenzia delle Entrate (Italy) — Schede — Partita Iva Soggetti diversi da persone fisiche (AA7/10) — Normativa e prassi
 */
#[NumberType(
    iso: Iso::IT,
    kind: Kind::Vat,
    name: 'Partita IVA',
    localName: 'Partita IVA',
    abbreviation: 'P.IVA',
)]
final readonly class PartitaIva implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public int $checkDigit;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidPartitaIvaException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'IT')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length, so an
            // empty or non-digit input is InvalidFormat and a too-short digit string is
            // the informative InvalidLength.
            if (! ctype_digit($normalized)) {
                throw InvalidPartitaIvaException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 11) {
                throw InvalidPartitaIvaException::invalidLength($normalized);
            }

            if (! Luhn::isValid($normalized)) {
                throw InvalidPartitaIvaException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->checkDigit = (int) $normalized[10];
        } catch (InvalidPartitaIvaException $e) {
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
        } catch (InvalidPartitaIvaException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with `IT` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidPartitaIvaException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'IT')) {
                throw InvalidPartitaIvaException::invalidFormat($number);
            }

            return new self($normalized);
        } catch (InvalidPartitaIvaException $e) {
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
        } catch (InvalidPartitaIvaException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the Luhn check digit only. No embedded date, no
     * table, no cross-field rule. This gives one check in `detect()`
     * (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a valid Partita IVA on the library's shared seeded PRNG.
     *
     * Deterministic for a fixed `seed` (with none, it draws from `mt_rand`): ten
     * uniform digits form the taxpayer id and office code, and the standard
     * {@see Luhn} check digit completes the number — so the result is always
     * valid.
     *
     * @param ?DateTimeImmutable $now accepted so every `Fakeable` takes the same
     *                                `seed` and `now` (docs/development/architecture.md#deterministic-generation-and-time); a Partita IVA
     *                                encodes no date, so it is unused and the
     *                                value depends on `seed` alone
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        $payload = '';
        for ($i = 0; $i < 10; $i++) {
            $payload .= (string) $rng->nextInt(0, 9);
        }

        return new static($payload.Luhn::checkDigit($payload));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form. A Partita IVA is always 11 fixed digits with no
     * separators, so this is the identity of {@see value()}.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Italy's country code. Pure — no I/O; the
     * {@see \Stdnum\Vies\Vies} verifier consumes this, the value object never
     * calls the network.
     */
    public function existenceCountryCode(): string
    {
        return 'IT';
    }

    /**
     * VIES existence-check input: the 11-digit number (identical to the value,
     * which carries no country prefix).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(PartitaIvaFormat $format = PartitaIvaFormat::Raw): string
    {
        return match ($format) {
            PartitaIvaFormat::Raw => $this->value,
            PartitaIvaFormat::Masked => Mask::window($this->value, 0, 7),
            PartitaIvaFormat::Separated => sprintf(
                '%s %s %s',
                substr($this->value, 0, 7),
                substr($this->value, 7, 3),
                $this->value[10],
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
