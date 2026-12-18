<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DK;

use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\DK\Internal\CprFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Danish CPR (personnummer) value object — the citizen number recorded in the
 * Civil Registration System (Det Centrale Personregister).
 *
 * Ten digits `DDMMYY` + a 4-digit sequence. The **first digit of the sequence**
 * (the 7th digit overall), together with the two-digit year, selects the century
 * from a fixed table, so the birth date resolves unambiguously and future-date check
 * applies (the documented birth-date policy): a birth date after `now` is rejected.
 *
 * The 4-digit sequence must not be `0000`. CPR-kontoret's *Personnummeret i
 * CPR-systemet* tabulates every allocation interval against the century digit, and
 * the whole space is covered by `0001-0999` and the round thousands `1000-9999`;
 * its worked series likewise begin *"først benyttes 0001"* (men) and *"0002"*
 * (women). `0000` falls in no interval. Note honestly what kind of rule this is:
 * the document **never states a prohibition** — the string `0000` does not appear
 * in it — so the exclusion is derived from an exhaustive allocation table, and
 * python-stdnum imposes no such rule (docs/reference/eu.md#national-civil-number-rules).
 *
 * **No enforced checksum.** The CPR historically ended in a mod-11 check digit,
 * but CPR-kontoret exhausted the sequence and **abandoned the mod-11 in 2007**;
 * many valid modern numbers fail it. The rejection of sequence `0000` is
 * [CORROBORATED:dk-cpr-reject-0000] (docs/reference/eu.md#national-civil-number-rules): it falls in none of the published allocation intervals,
 * but the document states no prohibition. Enforcing mod-11 would false-negative those
 * legitimate numbers (Vat and online verification, dk.cpr), so validity is **structure + a valid,
 * non-future date only**. The number is nonetheless the individual tax number, so
 * it registers under both {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure).
 *
 * Input may carry `-` and whitespace; both are stripped. Pass `now` to override
 * the reference date (default: current UTC time).
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * health service's eCPR replacement number (`dk-ecpr`), recognised by its
 * DDMMYYCAAG format and reported as `unsupported_identifier_class`, and the CPR
 * office's recommended erstatningspersonnummer (`dk-erstatningspersonnummer`),
 * refused as `InvalidDate`.
 *
 * Rules, sources and grades: docs/reference/dk.md#dk-cpr-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/denmark-tin.pdf OECD (jurisdiction-supplied by Denmark) — Jurisdiction's name: Denmark - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Denmark (DK), Version 06/02/2021 (file TI…
 * @link https://cpr.dk/cpr-systemet/opbygning-af-cpr-nummeret CPR-administrationen (CPR Office), Ministry of the Interior… — Opbygning af CPR-nummeret
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 */
#[NumberType(
    iso: Iso::DK,
    kind: Kind::Person,
    name: 'CPR-nummer',
    localName: 'personnummer',
    abbreviation: 'CPR',
    additionalKinds: [Kind::Tax],
)]
final readonly class Cpr implements TemporalDetectable, Formattable, Fakeable, EncodesBirthDate, EncodesSex, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCprException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                // A DDMMYYCAAG value with two letters in eighth and ninth place is a
                // health-service eCPR replacement number — a declared class, not a typo.
                // Its letters are what make it non-digit, so it can only be met here, at
                // the format rejection (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidCprException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidCprException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 10) {
                throw InvalidCprException::invalidLength($normalized);
            }

            // The sequence falls outside every published allocation interval when it is
            // 0000 (CPR-kontoret's century/sequence table; Civil number component and presentation limits).
            if (substr($normalized, 6, 4) === '0000') {
                throw InvalidCprException::invalidComponent($normalized);
            }

            $day = (int) substr($normalized, 0, 2);
            $month = (int) substr($normalized, 2, 2);
            $year = self::resolveYear((int) substr($normalized, 4, 2), $normalized[6]);

            // Structure + a valid, non-future calendar date is the whole check — the
            // mod-11 is deliberately not enforced (see the class docblock).
            if (BirthDate::check($year, $month, $day, $now)->violation !== null) {
                throw InvalidCprException::invalidDate($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidCprException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Resolve the four-digit birth year from the two-digit year and the 7th
     * digit (the sequence's leading digit), per the CPR century table.
     */
    private static function resolveYear(#[\SensitiveParameter] int $yy, #[\SensitiveParameter] string $seventh): int
    {
        if (in_array($seventh, ['5', '6', '7', '8'], true) && $yy >= 58) {
            return 1800 + $yy;
        }
        if (in_array($seventh, ['0', '1', '2', '3'], true)
            || (in_array($seventh, ['4', '9'], true) && $yy >= 37)) {
            return 1900 + $yy;
        }

        return 2000 + $yy;
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidCprException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidCprException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the embedded, century-resolved, non-future birth
     * date only — the CPR enforces no checksum, so `detect()` must not credit it
     * with one (docs/development/architecture.md#registry-and-detection). A middle-depth (embedded-date) match.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::EmbeddedDate];
    }

    /**
     * Generate a complete-date structural CPR (1858-2057), clipped at now.
     *
     * Pass an explicit civil birthDate and/or sex (exactly male or female).
     * Defaults draw a date across the supported interval and a sex. Impossible
     * requests throw InvalidArgumentException before any draw. No allocation,
     * reservation or identity is promised. No mod11 requirement or allocation-era simulation is applied.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return CprFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    /** Encoded CPR date at midnight UTC, independent of the allocation era. */
    public function encodedBirthDate(): DateTimeImmutable
    {
        $year = self::resolveYear((int) substr($this->value, 4, 2), $this->value[6]);

        return (new DateTimeImmutable('1970-01-01', new DateTimeZone('UTC')))
            ->setDate($year, (int) substr($this->value, 2, 2), (int) substr($this->value, 0, 2));
    }

    /** The last digit carries sex even when the sequence has no mod-11 control. */
    public function encodedSex(): EncodedSex
    {
        return (int) $this->value[9] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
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

    public function format(CprFormat $format = CprFormat::Raw): string
    {
        return match ($format) {
            CprFormat::Raw => $this->value,
            CprFormat::Masked => Mask::window($this->value, 0, 6),
            CprFormat::Separated => substr($this->value, 0, 6).'-'.substr($this->value, 6),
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
