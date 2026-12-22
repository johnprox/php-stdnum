<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HU;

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
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Hungarian VAT number (ANUM, közösségi adószám) value object.
 *
 * Use this validator directly or through the {@see \Stdnum\EU\Vat} dispatcher.
 * A Hungarian EU VAT number consists of `HU` and the eight-digit core (törzsszám)
 * of the tax number or group identification number. The national parser also
 * accepts the core alone. It rejects the eleven-digit domestic tax number
 * (`xxxxxxxx-y-zz`, where `y` is the VAT-area code and `zz` the county).
 *
 * Enforced (docs/reference/hu.md#hu-vat-provenance): the eight-digit structure — [OFFICIAL] (OECD/NAV TIN
 * sheet: *"a block of 8 digits which serves as the unique identifier of the
 * taxpayer"*) — and the weighted mod-10 check, `Σ wᵢ·dᵢ mod 10 == 0` with
 * weights `9,7,3,1,9,7,3,1` (the eighth digit is the check digit) —
 * [SOURCED] (upgraded 2026-07-21: NAV's own developer guidance publishes the
 * weights 9, 7, 3, 1, 9, 7, 3 over the first seven digits and derives *"az adószám
 * nyolcadik számjegye"*; the register's contrary "NAV does not publish the
 * arithmetic" row was false and is removed), reproducing every published worked example (provenance gap
 * recorded). The weighted sum is the shared {@see Weighted} primitive; HU keeps
 * its own modulus (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * NAV does not require a nonzero first digit. The parser accepts `00000000`
 * offline. VIES can report registration for intra-EU transactions at the time
 * of the check (docs/development/architecture.md#vat-and-online-verification).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `HU`
 * prefix; all are normalized to eight digits.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The tax procedure act (2017. évi CL. törvény az adózás rendjéről, 7. § 2.) lists the
 * közösségi adószám among the adóazonosító számok, the tax identification numbers of
 * that Act and of the tax laws, so every value carries `Kind::Tax`, as a fact.
 *
 * Rules, sources and grades: docs/reference/hu.md#hu-vat-provenance
 *
 * @link https://nav.gov.hu/pfile/file?path=/ado/afa/Szamlazo_Fejlesztoi_Ajanlas_v1.0 NAV — Developer guidance v1.0, 1 March 2021, p. 7 footnote 5 (generation)
 * @link https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2025%2F27.-Tajekoztato-a-kozossegi-adoszamrol-2025.-01.-31 Nemzeti Adó- és Vámhivatal (NAV) — Információs füzet 27 — Tájékoztató a közösségi adószámról (Közzétéve: 2025. 01. 31.)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/hungary-tin.pdf OECD (jurisdiction-supplied) — Hungary - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Hungary (HU) — file TIN_-_country_sheet_HU_en.pdf in TIN_by_country_en.…
 * @link https://njt.jog.gov.hu/jogszabaly/2017-150-00-00 Országgyűlés — 2017. évi CL. törvény az adózás rendjéről, 7. § 2. (Nemzeti Jogszabálytár, state in force from 2026-10-01)
 * @link https://www.neak.gov.hu/felso_menu/lakossagnak/ellatas_magyarorszagon/jogosultsag_az_ellatasra/ellatasra_jogosultsag_igazolasa/taj_kartya Nemzeti Egészségbiztosítási Alapkezelő (NEAK) — TAJ kártya igénylés, kiadás
 */
#[NumberType(
    iso: Iso::HU,
    kind: Kind::Vat,
    name: 'Hungarian VAT',
    localName: 'Közösségi adószám',
    abbreviation: 'ANUM',
    additionalKinds: [Kind::Company, Kind::Tax],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights across all eight digits; the last covers the check digit (docs/reference/hu.md#hu-vat-provenance). */
    private const WEIGHTS = [9, 7, 3, 1, 9, 7, 3, 1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'HU')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                // The full 11-digit adószám printed on every Hungarian invoice is a
                // declared class, not a typo: it is this eight-digit core plus a
                // VAT-area digit and two county digits. Classified after the length
                // check so a genuinely malformed value keeps its own reason (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidLength($normalized);
            }
            if (Weighted::sum($normalized, self::WEIGHTS) % 10 !== 0) {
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
     * still leading with `HU` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'HU')) {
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
     * Corroboration surface: the weighted mod-10 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate a synthetic eight-digit community VAT core (docs/reference/hu.md#hu-vat-provenance).
     *
     * The number may coincide with an issued number; no registration is implied.
     * `now` is accepted for the common faker API and ignored: it encodes no date.
     * The domestic VAT-area and county suffixes are not generated.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 7; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $check = (10 - Weighted::sum($body.'0', self::WEIGHTS) % 10) % 10;

        return new static($body.$check);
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
     * VIES existence-check input: Hungary's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'HU';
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
            VatFormat::Separated => 'HU'.$this->value,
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
