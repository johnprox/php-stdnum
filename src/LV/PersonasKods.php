<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LV;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\LatvianPersonalCode;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Latvian personas kods (personal code) value object — the citizen identifier
 * issued by the PMLP, which for a natural person **is** their Tax Identification
 * Number (TIN).
 *
 * Eleven digits in one of two forms, the shared {@see LatvianPersonalCode} helper
 * (also backing the personal forms of the Latvian VAT number, {@see Vat}):
 *
 *  - the **old** form `DDMMYY C SSS K`: a `ddmmyy` birth date whose century comes
 *    from the seventh digit (`0 → 1800s, 1 → 1900s, 2 → 2000s`), a serial and a
 *    weighted mod-11 check digit. The date is real, so **the future-date check applies**
 *    (the documented birth-date policy): a future birth date is rejected. `now` is injectable.
 *  - the **new** form (issued since July 2017): the code **starts `3[2-9]`** and
 *    carries no birth date and **no check digit** — the statute makes every digit
 *    after the second random — so it is validated on its eleven-digit structure
 *    alone (docs/reference/lv.md#lv-personas-kods-provenance).
 *
 * The two forms corroborate different depths, reported branch-level
 * ({@see BranchCorroborated}, Registry and detection): the old form clears the checksum and the
 * embedded date; the new form clears neither, so it is a structure-only match. The
 * personas kods **is** the individual TIN, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/reference/lv.md#lv-personas-kods-provenance); it is distinct from the
 * Latvian VAT ({@see Vat}), which additionally accepts the legal-entity form.
 *
 * Input may carry whitespace and the conventional `-` after the sixth digit; both
 * are stripped.
 *
 * Provenance: the structure, the century marker and the new/old split are
 * [SOURCED] (Fizisko personu reģistra likums: Art. 6(2) for the new form, transitional
 * provision 4 for the old form and its century marker); the legacy check digit is
 * [CORROBORATED:lv-personaskods-legacy-checkdigit] (never published; the regulation that made it restricted-access, MK noteikumi Nr. 98, lost force on 01.06.2017). See lv.personas_kods.
 *
 * Rules, sources and grades: docs/reference/lv.md#lv-personas-kods-provenance
 *
 * @link https://likumi.lv/ta/id/296185-fizisko-personu-registra-likums Saeima — current art6(2), modern random-form formation
 * @link https://www.pmlp.gov.lv/en/change-personal-identity-number Pilsonības un migrācijas lietu pārvalde (PMLP), Latvia — Personas koda maiņa / Change of personal identity number
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/latvia-tin.pdf OECD (jurisdiction-supplied by Latvia) — Latvia — Information on Tax Identification Numbers
 */
#[NumberType(
    iso: Iso::LV,
    kind: Kind::Person,
    name: 'personas kods',
    localName: 'personas kods',
    abbreviation: 'PK',
    additionalKinds: [Kind::Tax],
)]
final readonly class PersonasKods implements EncodesBirthDate, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    /** @var list<Corroboration> */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidPersonasKodsException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidPersonasKodsException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidPersonasKodsException::invalidLength($normalized);
            }

            $code = LatvianPersonalCode::check($normalized, $now);

            if ($code->birthDate === null) {
                // New `3[2-9]` form: no birth date and no check digit (statute
                // Art. 6(2)) — valid on the eleven-digit structure alone, so it
                // corroborates nothing beyond it.
                $branch = [];
            } else {
                // Old form. First separate a component out of its domain from a
                // genuine date failure. A
                // day field > 31 marks a legal-entity code (first digit ≥ 4), and a
                // seventh digit > 2 is outside the century-marker domain {0,1,2}. Both
                // mean the string is not a personal code, not a holder with a bad
                // birthday → InvalidComponent, not InvalidDate.
                $day = (int) substr($normalized, 0, 2);
                $centuryDigit = (int) $normalized[6];
                if ($day > 31 || $centuryDigit > 2) {
                    throw InvalidPersonasKodsException::invalidComponent($normalized);
                }

                // A well-formed personal shape whose ddmmyy is an impossible calendar
                // date or a future date (future-date check) is checked before the check digit.
                if ($code->birthDate->violation !== null) {
                    throw InvalidPersonasKodsException::invalidDate($normalized);
                }
                if (! $code->checkDigitValid) {
                    throw InvalidPersonasKodsException::invalidChecksum($normalized);
                }
                $branch = [Corroboration::Checksum, Corroboration::EmbeddedDate];
            }

            $this->value = $normalized;
            $this->branchCorroborations = $branch;
        } catch (InvalidPersonasKodsException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidPersonasKodsException) {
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
        } catch (InvalidPersonasKodsException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (maximal): the weighted mod-11 check digit and the
     * embedded, non-future birth date — the deepest (old-form) branch. The
     * per-value {@see corroborations()} refines this to `[]` for the new `3[2-9]`
     * form, which has neither.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate]` for the old
     * dated form, `[]` for the new `3[2-9]` form (no check digit, no date).
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Generate only the modern post2017 random form:3[2-9] and nine more digits.
     *
     * No birth date, sex or checksum is encoded. now is accepted and ignored; it
     * does not select an allocation era. No uniqueness, reservation, non-allocation
     * or real identity is promised. See lv.personas_kods and docs/guide/generation.md.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new self('3'.$rng->nextInt(2, 9).sprintf('%09d', $rng->nextInt(0, 999_999_999)));
    }

    /** Legacy layout, independent of actual assignment. */
    public function usesLegacyLayout(): bool
    {
        return ! LatvianPersonalCode::isDateless($this->value);
    }

    public function encodedBirthDate(): ?DateTimeImmutable
    {
        if (! $this->usesLegacyLayout()) {
            return null;
        }
        $year = 1800 + (int) $this->value[6] * 100 + (int) substr($this->value, 4, 2);
        $date = (new DateTimeImmutable('1970-01-01 UTC'))->setDate($year, (int) substr($this->value, 2, 2), (int) substr($this->value, 0, 2));

        // The dated format applies only to numbers assigned through June 2017.
        return $date->format('Ymd') <= '20170630' ? $date : null;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the eleven digits, no separators — also
     * the TIN form (the EU TIN sheet notes the dash is dropped when reporting).
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(PersonasKodsFormat $format = PersonasKodsFormat::Raw): string
    {
        return match ($format) {
            PersonasKodsFormat::Raw => $this->value,
            PersonasKodsFormat::Separated => substr($this->value, 0, 6).'-'.substr($this->value, 6),
            PersonasKodsFormat::Masked => Mask::window($this->value, 0, 6),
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

    /** Require a VAT body valid at the supplied civil day. */
    public function toVat(#[\SensitiveParameter] DateTimeImmutable $now): ?Vat
    {
        return Vat::tryParse($this->value, $now);
    }
}
