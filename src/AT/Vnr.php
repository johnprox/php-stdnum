<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AT;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\AT\Internal\VnrFaker;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Austrian Versicherungsnummer (SVNR, social security number) value object — the
 * unique, lifelong personal identifier issued by the social-insurance authorities
 * and printed on the e-card.
 *
 * Ten digits `SSS K DDMMYY`: a 3-digit serial (`100`–`999`, so the first digit is
 * never `0`), a check digit in the **fourth** position, and six digits that
 * *usually* encode the birth date `DDMMYY`. The check digit is `Σ wᵢ·dᵢ mod 11`
 * over all ten digits with weights `3,7,9,0,5,8,4,2,1,6` — the `0` sits on the
 * check position, so it does not contribute; a computed remainder of 10 is never
 * issued.
 *
 * The date portion is **not validated**: the issuing authority states it is only
 * *"üblicherweise"* the birth date, and deliberately assigns artificial values
 * (months 13/14/15, placeholder days) when a date's serial pool is exhausted —
 * *"such deviations are not errors"*. Validating it (as stdnum-js does) would
 * reject legitimately-issued numbers, so this validator checks **the check digit
 * only** (docs/reference/at.md#at-vnr-provenance); there is no date and hence no future-date check. The century is
 * unmarked anyway.
 *
 * The SVNR is the **social-security** number — Austria's personal-identifier
 * analogue to the Greek AMKA and French NIR. It is not the tax number (the
 * Steuernummer) or the VAT number (the UID / {@see Vat}), so it registers as
 * {@see Kind::Person} alone. Austria's privacy-protected ZMR-Zahl and bPK are not
 * validated (docs/reference/at.md#at-vnr-provenance); they are declared below.
 *
 * Input may carry whitespace (the conventional `SSSK DDMMYY` grouping); it is
 * stripped.
 *
 * Provenance: the structure and the checksum are [SOURCED] (Dachverband der
 * österreichischen Sozialversicherungsträger, the issuing authority) and
 * corroborated by python-stdnum `at/vnr` plus an independent re-derivation. See
 * at.vnr.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * twelve-digit ZMR-Zahl (`at-zmr-zahl`) and the Base64 bPK (`at-bpk`), refused
 * here with ordinary reasons because neither has a shape that tells it from a
 * malformed value.
 *
 * Rules, sources and grades: docs/reference/at.md#at-vnr-provenance
 *
 * @link https://www.sozialversicherung.gv.at/cdscontent/?contentid=10007.820902 Dachverband — Was ist die Versicherungsnummer?, formation and control arithmetic
 * @link https://www.ris.bka.gv.at/NormDokument.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10008147&Paragraf=30c Bundeskanzleramt Oesterreich - Rechtsinformationssystem des… — Allgemeines Sozialversicherungsgesetz (ASVG) § 30c, Bundesrecht konsolidiert, tagesaktuell…
 * @link https://www.usp.gv.at/themen/steuern-finanzen/steuerliche-rechte-und-pflichten/organisatorische-massnahmen.html Unternehmensserviceportal (USP), content owner Bundesministe… — Organisatorische Massnahmen (Letzte Aktualisierung: 1. Januar 2025)
 * @link https://www.usp.gv.at/themen/steuern-finanzen/umsatzsteuer-ueberblick/weitere-informationen-zur-umsatzsteuer/umsaetze-mit-auslandsbezug/umsatzsteuer-identifikationsnummer.html Unternehmensserviceportal (USP), content owner Bundesministe… — Umsatzsteuer-Identifikationsnummer (Letzte Aktualisierung: 1. Januar 2026)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/austria-tin.pdf OECD (jurisdiction-supplied by Austria) — Jurisdiction's name: AUSTRIA - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Austria (AT), Version 19/01/2017 (file TI…
 */
#[NumberType(
    iso: Iso::AT,
    kind: Kind::Person,
    name: 'Versicherungsnummer',
    localName: 'Versicherungsnummer',
    abbreviation: 'SVNR',
)]
final readonly class Vnr implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Check-digit weights over all ten digits; the `0` sits on the check position. */
    private const WEIGHTS = [3, 7, 9, 0, 5, 8, 4, 2, 1, 6];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVnrException::inputTooLarge($value);
            }

            $normalized = preg_replace('/\s+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidVnrException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 10) {
                throw InvalidVnrException::invalidLength($normalized);
            }
            if ($normalized[0] === '0') {
                throw InvalidVnrException::invalidComponent($normalized);
            }
            // The check digit sits in the fourth position; a remainder of 10 (never
            // issued) can never equal a single digit, so it simply fails here.
            if (Weighted::sum($normalized, self::WEIGHTS) % 11 !== (int) $normalized[3]) {
                throw InvalidVnrException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidVnrException $e) {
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
        } catch (InvalidVnrException) {
            return null;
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
        } catch (InvalidVnrException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-11 check digit only. The date portion is not
     * validated (it may be artificial), so it corroborates nothing — a shallow
     * match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Generate ordinary birth-date-shaped fields for complete dates1800..2099.
     *
     * The field carries DDMMYY only, with no recoverable century or sex. The
     * supplied date is projected unchanged; artificial administrative dates are
     * outside this generator. No allocation or uniqueness is promised. See
     * at.vnr and docs/guide/generation.md.
     */
    public static function fake(?DateTimeImmutable $birthDate = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return VnrFaker::build($birthDate, $seed, $now);
    }

    public function value(): string
    {
        return $this->value;
    }

    /** The last six positions can contain administrative dates. */
    public function dateCode(): string
    {
        return substr($this->value(), 4, 6);
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function checkDigit(): string
    {
        return $this->value()[3];
    }

    /**
     * Canonical form: the fixed 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(VnrFormat $format = VnrFormat::Raw): string
    {
        return match ($format) {
            VnrFormat::Raw => $this->value,
            VnrFormat::Masked => Mask::window($this->value, 4, 6),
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
