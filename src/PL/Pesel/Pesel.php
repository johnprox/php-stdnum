<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PL\Pesel;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\PL\Pesel\Enum\PeselFormat;
use Stdnum\PL\Pesel\Enum\Sex;
use Stdnum\PL\Pesel\Exception\InvalidPeselException;
use Stdnum\PL\Pesel\Internal\Checksum;
use Stdnum\PL\Pesel\Internal\DateParser;
use Stdnum\PL\Pesel\Internal\Faker;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Polish PESEL (Powszechny Elektroniczny System Ewidencji Ludności) value
 * object.
 *
 * Construction validates the input end-to-end (length → format → birth date →
 * checksum); if a Pesel instance exists, the underlying string is a valid
 * PESEL. The 11 digits encode `YYMMDD` + a 3-digit serial + a sex digit + a
 * check digit, with the birth century folded into the month field.
 *
 * Pass `now` to override the temporal reference for the future-date check
 * (default: current UTC time).
 *
 * Inputs are expected as **strings** (every entry point takes `string $value`).
 * An integer argument such as `isValid(55030148659)` works only via PHP weak-mode
 * int→string coercion at the call site — a `strict_types=1` caller gets a
 * `TypeError`, and a value above 2³¹ needs a 64-bit build to survive as an int.
 * Validation verdicts are platform-independent; only faker determinism (the shared
 * uint32 PRNG) assumes 64-bit.
 *
 * Rules, sources and grades: docs/reference/pl.md#pl-pesel-provenance
 *
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/384/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 24 września 2010 r. o ewidencji ludności, tekst jednolity Dz.U. 2026 poz. 38…
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/151/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 13 października 1995 r. o zasadach ewidencji i identyfikacji podatników i pł…
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/199/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 13 października 1998 r. o systemie ubezpieczeń społecznych, tekst jednolity…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/poland-tin.pdf Ministry of Finance of Poland, via the OECD AEOI portal / Eu… — POLAND – Information on Tax Identification Numbers (§1.1, §2.1)
 */
#[NumberType(
    iso: Iso::PL,
    kind: Kind::Person,
    name: 'PESEL',
    localName: 'Powszechny Elektroniczny System Ewidencji Ludności',
    abbreviation: 'PESEL',
    // The PESEL is the tax identifier for the non-business resident cohort (PL MoF;
    // authority person=T, tax=T), so it registers under Kind::Tax as well
    // (docs/development/architecture.md#registry-and-detection).
    additionalKinds: [Kind::Tax],
)]
final readonly class Pesel implements TemporalDetectable, Formattable, EncodesBirthDate, EncodesSex, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public DateTimeImmutable $birthDate;

    public Sex $sex;

    public int $serialNumber;

    public int $checkDigit;

    public int $century;

    public function __construct(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ) {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        // The caller's argument, for the exception: the body below reassigns
        // $value to the form it examines.
        $input = $value;

        try {
            if (InputBound::exceeds($value)) {
                throw InvalidPeselException::inputTooLarge($value);
            }

            // Accept the space-grouped Separated representation.
            $value = preg_replace('/\s+/', '', $value) ?? $value;

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length, so an
            // empty or non-digit input is InvalidFormat and a too-short digit string is
            // the informative InvalidLength.
            if (!ctype_digit($value)) {
                throw InvalidPeselException::invalidFormat($value);
            }

            if (strlen($value) !== 11) {
                throw InvalidPeselException::invalidLength($value);
            }

            $parsed = DateParser::parse($value, $now);

            if (!Checksum::validate($value)) {
                throw InvalidPeselException::invalidChecksum($value);
            }

            $this->value = $value;
            $this->birthDate = $parsed->date;
            $this->sex = ((int) $value[9]) % 2 === 0 ? Sex::Female : Sex::Male;
            $this->serialNumber = (int) substr($value, 6, 3);
            $this->checkDigit = (int) $value[10];
            $this->century = $parsed->century;
        } catch (InvalidPeselException $e) {
            throw $e->forInput($input);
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
        } catch (InvalidPeselException) {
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
        } catch (InvalidPeselException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-10 check digit and the embedded birth date
     * (valid + non-future). The sex digit is pure parity — it constrains
     * nothing, so it is extraction, not corroboration; hence a middle-depth
     * match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Generate a valid PESEL on the library's shared seeded PRNG.
     *
     * Deterministic for a fixed `(seed, now)` and every supplied option; with no
     * `seed` it draws from `mt_rand`. The birth date is always on or before
     * `now`, so the result never encodes a future date (future-date check by
     * construction). Pass `sex`, an age window (`minAge`/`maxAge`), or an
     * explicit `birthDate` to constrain the output.
     *
     * An explicit `birthDate` **takes precedence** over `minAge`/`maxAge` (the age
     * window is range-validated but not applied to the date). The month bands
     * cover births from 1800 to 2299; a drawn date is taken from the part of the
     * age window inside them, for every seed. Error channel (docs/development/architecture.md#deterministic-generation-and-time): a request
     * no seed can satisfy — an invalid age window, a future `birthDate`, a
     * `birthDate` or an age window outside 1800–2299 — throws
     * `InvalidArgumentException`, before the first draw, exactly as every other
     * `Fakeable` type does. So does a `now` or `birthDate` outside
     * -292277022657-01-28 to 9999-12-31, the dates PHP reads back as themselves.
     *
     * @throws \InvalidArgumentException when no seed can satisfy the request
     */
    public static function fake(
        ?Sex $sex = null,
        ?int $minAge = null,
        ?int $maxAge = null,
        ?DateTimeImmutable $birthDate = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
    ): static {
        return Faker::build(
            sex: $sex,
            minAge: $minAge,
            maxAge: $maxAge,
            birthDate: $birthDate,
            seed: $seed,
            now: $now,
        );
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form. A PESEL is always 11 fixed digits with no separators, so
     * this is the identity of {@see value()}.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function getBirthDate(): DateTimeImmutable
    {
        return $this->birthDate;
    }

    /** Completed years on a supplied civil day, or null before birth. */
    public function ageInYears(DateTimeImmutable $at): ?int
    {
        return CivilAge::years($this, $at);
    }

    public function encodedBirthDate(): DateTimeImmutable
    {
        return $this->getBirthDate();
    }

    public function encodedSex(): EncodedSex
    {
        return match ($this->getSex()) {
            Sex::Female => EncodedSex::Female,
            Sex::Male => EncodedSex::Male,
        };
    }

    public function getSex(): Sex
    {
        return $this->sex;
    }

    public function getSerialNumber(): int
    {
        return $this->serialNumber;
    }

    public function getCheckDigit(): int
    {
        return $this->checkDigit;
    }

    public function getCentury(): int
    {
        return $this->century;
    }

    public function format(PeselFormat $format = PeselFormat::Raw): string
    {
        return match ($format) {
            PeselFormat::Raw => $this->value,
            PeselFormat::Masked => Mask::window($this->value, 2, 7),
            PeselFormat::Separated => sprintf(
                '%s %s %s %s %s %s',
                substr($this->value, 0, 2),
                substr($this->value, 2, 2),
                substr($this->value, 4, 2),
                substr($this->value, 6, 3),
                $this->value[9],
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
