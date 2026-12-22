<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LU;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Algorithm\Verhoeff;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\LU\Internal\MatriculeFaker;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Luxembourg matricule (numéro d'identification national) value object — the
 * unique national identifier issued by the CTIE, which also serves as the
 * personal tax identification number.
 *
 * Thirteen digits `YYYYMMDD SSS C1 C2` (RGD 28 novembre 2013, Art. 1er): an
 * eight-digit birth date, a three-digit serial, and **two** independent check
 * digits computed over the same first eleven digits — `C1` is a Luhn (mod-10)
 * check, `C2` is a Verhoeff (dihedral D₅) check ({@see Luhn}, {@see Verhoeff}). Two
 * schemes over one payload catch disjoint error classes: Luhn is the familiar
 * mod-10, while Verhoeff additionally detects every adjacent transposition. Both
 * must hold.
 *
 * The year is a full four digits, so the date resolves without any century rule.
 * The same Art. 1er: *"lorsque l'année de naissance est inconnue, la composante a)
 * indique l'année de saisie, lorsque le mois de naissance est inconnu, la composante
 * b) indique deux zéros et lorsque le jour de naissance est inconnu, la composante c)
 * indique deux zéros"*. So the year is the year of birth **or the year the person was
 * entered**, and the library cannot tell which; the month and day are the birth month
 * and day, or 00. A known month and day must be a day that month has in some year
 * (29 February is one, whatever the year); a month above 12 or a day above 31 is
 * `InvalidDate`. **future-date check** (the documented birth-date policy) rejects what cannot exist yet: a year
 * after the current one. Any other year passes, a date later in the current year
 * included. `now` is injectable. Only a value whose date reads as a complete birth
 * date — both fields known, a calendar date in its year, not after `now` — earns the
 * embedded-date corroboration in `detect()`; one with a field written 00, or one valid
 * only with a year of entry, earns the checksum alone. The matricule **is** the national tax number, so it registers
 * under both {@see Kind::Person} and {@see Kind::Tax} (docs/reference/lu.md#lu-matricule-provenance); it is distinct
 * from the Luxembourg VAT number ({@see Vat}).
 *
 * Only the modern 13-digit **natural-person** form (introduced by the loi du
 * 19 juin 2013, in use since 2014) is in scope; any other length is
 * `InvalidLength`, save one declared class. Two different 11-digit forms fall
 * outside it: the *historical* personal matricule (loi du 30 mars 1979;
 * RGD 16 mars 1994 Art. 1er, which applied to natural persons until 2013-12-06
 * (RGD 28 novembre 2013, Art. 8), gives it a birth month and day and a mod-11 check
 * digit in two series), reported as the declared class `lu-historical-matricule`
 * ({@see \Stdnum\Registry\UnsupportedIdentifiers}) when its date fields and check
 * digit fit; and — distinctly — the current **legal-person** matricule, validated
 * by {@see LegalMatricule}. Input may carry whitespace and `-` separators; both are
 * stripped.
 *
 * CCSS’s “Structure du numéro d’identité (« matricule »)” defines the personal
 * field AAAAMMJJXXXC1C2, its embedded date, and both check digits. C1 uses
 * Luhn and C2 uses Verhoeff. The publication includes both computations.
 *
 * Also declared, not validated: the ACD's eleven-digit numéro de dossier
 * (`lu-numero-dossier`), whose only published feature is the 00/01 pair in
 * positions 5-6.
 *
 * Rules, sources and grades: docs/reference/lu.md#lu-matricule-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/luxembourg-tin.pdf OECD (jurisdiction-supplied by Luxembourg) — Luxembourg — Information on Tax Identification Numbers
 * @link https://impotsdirects.public.lu/fr/az/n/num__ro_dossier.html Administration des contributions directes (ACD), Luxembourg — Numéro de dossier - Matricule - NIF ou TIN
 * @link https://ccss.public.lu/dam-assets/seculine/ccss-structure-numero-identite-FR.pdf Centre commun de la sécurité sociale (CCSS), Luxembourg — Structure du numéro d'identité (« matricule »)
 * @link https://guichet.public.lu/fr/entreprises/creation-developpement/obligations-fiscales-sociales/impots/inscription-tva.html Guichet.lu (Luxembourg government portal), on behalf of the… — Inscription à la TVA
 */
#[NumberType(
    iso: Iso::LU,
    kind: Kind::Person,
    name: 'matricule',
    localName: 'numéro d\'identification national',
    abbreviation: 'matricule',
    additionalKinds: [Kind::Tax],
)]
final readonly class Matricule implements SemanticExtractor, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    /**
     * Whether the encoded date reads as a complete birth date: neither field is 00, the
     * date exists in its year, and it is not after the reference date.
     */
    private bool $dateKnown;

    /**
     * A leap year, for the one month and day whose existence depends on the year: a known
     * month and day must be a day of that month in SOME year, and 29 February is one.
     */
    private const A_LEAP_YEAR = 2000;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidMatriculeException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidMatriculeException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 13) {
                // An 11-digit value with month 00–12, day 00–31 and a check digit
                // in either series of RGD 16 mars 1994 Art. 1er (which applied to
                // natural persons until 2013-12-06: RGD 28 novembre 2013, Art. 8) matches
                // the historical personal matricule rules. A tax dossier number can match too.
                // Classified at the length rejection, after the format check (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidMatriculeException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidMatriculeException::invalidLength($normalized);
            }

            // Two independent check digits over the same first eleven digits: a Luhn
            // (mod-10) then a Verhoeff (D₅). Both cover the date digits, so the
            // structural integrity check runs before the semantic date guard.
            $base = substr($normalized, 0, 11);
            if (Luhn::checkDigit($base) !== (int) $normalized[11]) {
                throw InvalidMatriculeException::invalidChecksum($normalized);
            }
            if (Verhoeff::checkDigit($base) !== (int) $normalized[12]) {
                throw InvalidMatriculeException::invalidChecksum($normalized);
            }

            // Full four-digit year -> no century rule. Règlement grand-ducal du 28 novembre
            // 2013, Art. 1er: when the year of birth is unknown the year is «l'année de
            // saisie», and an unknown month or day is written 00. The month and day are the
            // birth month and day: a known pair must be a day that month has in some year
            // (29 February, whatever the year). The year may be the year of entry, so it is
            // checked alone: a year after the current one cannot exist yet (future-date check), and
            // year 0000 is in no calendar (Art. 3: the Gregorian).
            $year = (int) substr($normalized, 0, 4);
            $month = (int) substr($normalized, 4, 2);
            $day = (int) substr($normalized, 6, 2);
            if ($month > 12 || $day > 31) {
                throw InvalidMatriculeException::invalidDate($normalized);
            }
            if ($month >= 1 && $day >= 1 && ! checkdate($month, $day, self::A_LEAP_YEAR)) {
                throw InvalidMatriculeException::invalidDate($normalized);
            }
            $yearCheck = BirthDate::check($year, 1, 1, $now);
            if ($yearCheck->violation !== null) {
                throw InvalidMatriculeException::invalidDate($normalized);
            }

            $this->value = $normalized;
            // Credited as an embedded date only when the value reads as a complete birth
            // date at the same reference date: a value valid only with a year of entry (a
            // day still ahead this year, 29 February of a common year) is not one.
            $this->dateKnown = $month >= 1 && $day >= 1
                && BirthDate::check($year, $month, $day, $yearCheck->reference)->violation === null;
        } catch (InvalidMatriculeException $e) {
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
        } catch (InvalidMatriculeException) {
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
        } catch (InvalidMatriculeException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the dual Luhn+Verhoeff check digits and the embedded,
     * non-future birth date — a middle-depth match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): the embedded date is credited only when
     * the value reads as a complete birth date — both fields known, a calendar date in
     * its year, not after the reference date. A value with an unknown month or day
     * (00), or one valid only with a year of entry (RGD 28 novembre 2013, Art. 1er),
     * corroborates the check digits alone.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->dateKnown ? [Corroboration::Checksum, Corroboration::EmbeddedDate] : [Corroboration::Checksum];
    }

    /**
     * Generate the complete Gregorian birth-date subset, 0001-01-01..9999-12-31,
     * clipped at now; an explicit birthDate keeps its civil day. This describes
     * the generated fields, not a holder or an actual birth/entry/issuance date.
     * Both controls cover the same eleven-digit base. No partial-date mode.
     *
     * @throws \InvalidArgumentException for an impossible request, before drawing
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
    ): static {
        return MatriculeFaker::build($birthDate, $seed, $now);
    }

    /** Birth year or year of entry. The number cannot distinguish them. */
    public function encodedYear(): int
    {
        return (int) substr($this->value, 0, 4);
    }

    public function birthMonth(): ?int
    {
        return (int) substr($this->value, 4, 2) ?: null;
    }

    public function birthDay(): ?int
    {
        return (int) substr($this->value, 6, 2) ?: null;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 8, 3);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 11, 2);
    }

    /**
     * Canonical form: the fixed 13 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(MatriculeFormat $format = MatriculeFormat::Raw): string
    {
        return match ($format) {
            MatriculeFormat::Raw => $this->value,
            MatriculeFormat::Masked => Mask::window($this->value, 0, 8),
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
