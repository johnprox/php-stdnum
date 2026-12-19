<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO\Cnp;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Detection\ImplicitReference;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\RO\Cnp\Enum\CnpFormat;
use Stdnum\RO\Cnp\Enum\CountyKind;
use Stdnum\RO\Cnp\Enum\Gender;
use Stdnum\RO\Cnp\Exception\InvalidCnpException;
use Stdnum\RO\Cnp\Internal\Checksum;
use Stdnum\RO\Cnp\Internal\Counties;
use Stdnum\RO\Cnp\Internal\DateParser;
use Stdnum\RO\Cnp\Internal\Faker;
use Stdnum\RO\Cnp\ValueObject\County;
use Stdnum\RO\Cnp\ValueObject\Duration;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\Clock;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stringable;

/**
 * Romanian Personal Numeric Code (CNP) value object.
 *
 * Construction validates the input end-to-end (format → gender → date →
 * county → legacy county-48 date boundary → sequence → checksum); if a Cnp instance exists,
 * the underlying string is guaranteed valid under the chosen options.
 *
 * The CNP's sex/century digit S is `1..8`. A leading `9` is **not** a CNP — it is
 * the ANAF non-resident NIF, a different identifier with a different layout and no
 * checksum; validate it with {@see \Stdnum\RO\Nif}.
 *
 * Pass `now` to override the temporal reference used for the S=7,8
 * sliding-window century resolution (default: current UTC time).
 * The checksum key `279146358279` is [CORROBORATED:ro-cnp-checksum] (docs/reference/ro.md#ro-cnp-provenance): ANAF publishes this calculation in its D112 form. The population-register issuer’s formation specification remains unavailable.
 *
 * Rules, sources and grades: docs/reference/ro.md#ro-cnp-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/romania-tin.pdf Romania (ANAF / Ministerul Finanțelor), via the OECD AEOI po… — Jurisdiction's name: Romania — Information on Tax Identification Numbers (Section I; Annex…
 * @link https://static.anaf.ro/static/10/Anaf/cod_procedura/Cod_Procedura_Fiscala_2023.htm Agenția Națională de Administrare Fiscală (ANAF), consolidat… — Legea nr. 207/2015 privind Codul de procedură fiscală, ART. 82 — Obligația de înregistrare…
 * @link https://static.anaf.ro/static/10/Anaf/legislatie/Cod_fiscal_norme_2023.htm Agenția Națională de Administrare Fiscală (ANAF), consolidat… — Legea nr. 227/2015 privind Codul fiscal, ART. 318 alin. (1) — Prevederi generale referitoa…
 */
#[NumberType(
    iso: Iso::RO,
    kind: Kind::Person,
    name: 'CNP',
    localName: 'Cod Numeric Personal',
    abbreviation: 'CNP',
    // The tax administration uses the CNP as a natural person's TIN (Legea 207/2015
    // art. 82 alin. 2; authority person=T, tax=T), so it registers under Kind::Tax
    // as well (docs/development/architecture.md#registry-and-detection).
    additionalKinds: [Kind::Tax],
)]
final readonly class Cnp implements EncodesSex, EncodesBirthDate, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    public string $value;

    public ?Gender $gender;

    public DateTimeImmutable $birthDate;

    public County $county;

    public int $sequenceNumber;

    public int $checkDigit;

    public int $century;

    public bool $isForeignResident;

    public bool $isHistorical;

    /**
     * Whether {@see getBirthDate()} rests on an **inferred** century.
     *
     * For a CNP this is true exactly when S is 7 or 8. Those digits identify a
     * foreign resident, not a century: the Romanian legislative portal defines 7/8
     * as *"pentru persoanele străine rezidente în România"* and, unlike S=1-6,
     * attaches no century to them.
     *
     * When this is true, the returned date is the library's most-recent-non-future
     * reading — a documented policy, not an authority fact — and the same stored
     * identifier can decode to a different century as the reference date moves past
     * its month/day anniversary. Callers that need certainty must supply external
     * context; callers that can present ambiguity should use
     * {@see getBirthDateCandidates()} (docs/development/architecture.md#deterministic-generation-and-time).
     */
    public bool $centuryIsInferred;

    /**
     * The temporal reference the century resolution used, kept so
     * {@see getBirthDateCandidates()} answers about the same instant the
     * constructor decided on rather than about "now".
     */
    private DateTimeImmutable $reference;

    public function __construct(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ) {
        // The caller's argument, for the exception: the body below reassigns
        // $value to the form it examines.
        $input = $value;

        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCnpException::inputTooLarge($value);
            }

            // Resolve the temporal reference ONCE for the whole construction. The
            // S=7/8 century resolution (inside DateParser) and the stored
            // $this->reference must date this value against a SINGLE instant: reading
            // the clock twice would let a New-Year race resolve the century against
            // one day while getBirthDateCandidates() answered against another
            // (getAge() reads its own instant, Deterministic generation and time). With $now supplied this
            // reads no clock at all.
            $reference = $now ?? new DateTimeImmutable('now', new DateTimeZone('UTC'));

            // Accept the space-grouped presentation emitted by format(Separated).
            $value = preg_replace('/\s+/', '', $value) ?? $value;

            if (strlen($value) !== 13 || !ctype_digit($value)) {
                throw InvalidCnpException::invalidFormat($value);
            }

            $parsed = DateParser::parse($value, $reference);

            $jj = substr($value, 7, 2);
            $county = Counties::find($jj);
            if ($county === null) {
                throw InvalidCnpException::invalidCounty($value, $jj);
            }

            if ($jj === '48') {
                // Keep the legacy date boundary for 48, including the earlier S=7/8 reading.
                $cutoff = new DateTimeImmutable(Counties::DEFUNCT_SECTOR_ABOLISHED_DATE, new DateTimeZone('UTC'));
                if ($parsed->date >= $cutoff) {
                    $earlier = $parsed->isForeignResident ? DateParser::earlierForeignResidentReading($value, $reference) : null;
                    if ($earlier === null || $earlier->date >= $cutoff) {
                        throw InvalidCnpException::defunctCounty($value, $jj);
                    }
                    $parsed = $earlier;
                }
            }

            // Positions 10-12 (NNN) are the ordinal sequence, whose authority domain
            // is 001-999 (HG 255/2024 Art. 153(6)(b): "un număr de secvenţă, între
            // 001 şi 999"). 000 is never assigned, so it is rejected here — python-
            // stdnum performs no such check.
            if (substr($value, 9, 3) === '000') {
                throw InvalidCnpException::invalidSequence($value);
            }

            if (!Checksum::validate($value)) {
                throw InvalidCnpException::invalidChecksum($value);
            }

            $this->value = $value;
            $this->gender = $parsed->gender;
            $this->birthDate = $parsed->date;
            $this->county = $county;
            $this->sequenceNumber = (int) substr($value, 9, 3);
            $this->checkDigit = (int) $value[12];
            $this->century = $parsed->century;
            $this->isForeignResident = $parsed->isForeignResident;
            $this->isHistorical = $parsed->isHistorical;
            $this->centuryIsInferred = $parsed->isForeignResident;
            $this->reference = $reference instanceof ImplicitReference
                ? DateTimeImmutable::createFromInterface($reference)
                : $reference;
        } catch (InvalidCnpException $e) {
            throw $e->forInput($input);
        }
    }

    public static function parse(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ): self {
        return new self($value, $now);
    }

    public static function tryParse(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ): ?self {
        try {
            return new self($value, $now);
        } catch (InvalidCnpException) {
            return null;
        }
    }

    /**
     * Generate a valid CNP on the library's shared seeded PRNG.
     *
     * Deterministic for a fixed `(seed, now)` and every supplied option; with no
     * `seed` it draws from `mt_rand`. The birth date is always on or before `now`
     * (future-date check by construction). Behaviours worth knowing:
     *
     *  - An explicit `birthDate` **takes precedence** over `minAge`/`maxAge`: the
     *    age window is range-validated but not applied to the date, so
     *    `Cnp::fake(birthDate: new \DateTimeImmutable('2000-01-01 UTC'), minAge: 80)`
     *    encodes 1 January 2000 even when the holder would be younger than 80.
     *  - A birth date is produced only if the number built for it reads back as
     *    that date. `foreignResident: true` (sex 7/8, which carries no century
     *    marker, ro.cnp) is read back in the century the validator picks, the
     *    most recent eligible non-future reading. For explicit counties 47 and
     *    48 the generator only constructs births through 3 August 1979. In 47
     *    an earlier-century request must still read back as the requested date.
     *    The century digits cover 1800–2099. A drawn date comes from the part
     *    of the age window that can be carried.
     *  - Error channel (docs/development/architecture.md#deterministic-generation-and-time): a request no seed can satisfy — an invalid age
     *    window, an unknown county, a future `birthDate`, a `birthDate` or an age
     *    window no CNP can carry — throws `InvalidArgumentException`, before the
     *    first draw, exactly as every other `Fakeable` type does. So does a `now` or
     *    `birthDate` outside -292277022657-01-28 to 9999-12-31, the dates PHP reads
     *    back as themselves.
     *
     * @throws \InvalidArgumentException when no seed can satisfy the request
     */
    public static function fake(
        ?Gender $gender = null,
        ?int $minAge = null,
        ?int $maxAge = null,
        ?DateTimeImmutable $birthDate = null,
        ?string $county = null,
        ?bool $foreignResident = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
    ): static {
        return Faker::build(
            gender: $gender,
            minAge: $minAge,
            maxAge: $maxAge,
            birthDate: $birthDate,
            county: $county,
            foreignResident: $foreignResident,
            seed: $seed,
            now: $now,
        );
    }

    public static function isValid(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ): bool {
        return self::tryParse($value, $now) !== null;
    }

    /**
     * Non-throwing reason probe. Returns null when the
     * value is a valid CNP under the given options, otherwise the typed
     * {@see InvalidCnpReason} describing the first failure. The flat, granular
     * complement to the component `isValid*` diagnostics.
     */
    public static function check(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ): ?InvalidReason {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidCnpException $e) {
            return $e->reason;
        }
    }

    public static function isValidFormat(#[\SensitiveParameter] string $value): bool
    {
        return strlen($value) === 13 && ctype_digit($value);
    }

    public static function isValidChecksum(#[\SensitiveParameter] string $value): bool
    {
        return self::isValidFormat($value) && Checksum::validate($value);
    }

    public static function isValidCounty(#[\SensitiveParameter] string $value): bool
    {
        return self::isValidFormat($value) && Counties::find(substr($value, 7, 2)) !== null;
    }

    public static function isValidDate(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ): bool {
        if (!self::isValidFormat($value)) {
            return false;
        }
        try {
            DateParser::parse($value, $now);

            return true;
        } catch (InvalidCnpException) {
            return false;
        }
    }

    /**
     * A CNP can corroborate its checksum, embedded date and published county field.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [
            Corroboration::Checksum,
            Corroboration::EmbeddedDate,
            Corroboration::RegionTable,
        ];
    }

    /**
     * County 48 is accepted for compatibility and is absent from the published
     * CNP field list, so it corroborates only the checksum and embedded date.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        if ($this->county->code === '48') {
            return [Corroboration::Checksum, Corroboration::EmbeddedDate];
        }

        return self::corroboration();
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form. A CNP is always 13 fixed digits with no separators, so
     * this is the identity of {@see value()} — it satisfies the Validator
     * contract and decision canonicalization (additive, non-breaking).
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function encodedBirthDate(): ?DateTimeImmutable
    {
        return $this->centuryIsInferred ? null : $this->getBirthDate();
    }

    public function encodedSex(): ?EncodedSex
    {
        return match ($this->getGender()) {
            Gender::Female => EncodedSex::Female,
            Gender::Male => EncodedSex::Male,
            null => null,
        };
    }

    public function getGender(): ?Gender
    {
        return $this->gender;
    }

    public function getBirthDate(): DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function getCounty(): County
    {
        return $this->county;
    }

    public function getSequenceNumber(): int
    {
        return $this->sequenceNumber;
    }

    public function getCheckDigit(): int
    {
        return $this->checkDigit;
    }

    /**
     * The century of the birth date.
     *
     * For S=7/8 the century is inferred ({@see $centuryIsInferred}), so this value
     * rests on the library's reading of it and can change when the reference date
     * passes the birthday's month and day; {@see getBirthDateCandidates()} lists
     * every reading.
     */
    public function getCentury(): int
    {
        return $this->century;
    }

    /**
     * The age on the local calendar date of `$at`, or the current UTC day when omitted.
     *
     * For S=7/8 this uses the birth date inferred during parsing.
     * {@see getBirthDateCandidates()} lists the possible readings.
     */
    public function getAge(?DateTimeImmutable $at = null): Duration
    {
        $diff = $this->civilInterval(Clock::now($at));

        if ($diff->invert === 1) {
            return new Duration(0, 0, 0);
        }

        return new Duration($diff->y, $diff->m, $diff->d);
    }

    public function getAgeInYears(?DateTimeImmutable $at = null): int
    {
        return $this->getAge($at)->years;
    }

    public function getAgeAt(DateTimeImmutable $at): Duration
    {
        return $this->getAge($at);
    }

    /**
     * Whether the holder is at least `$threshold` years old at `$at` (now when null).
     *
     * For S=7/8 the century is inferred ({@see $centuryIsInferred}), so this value
     * rests on the library's reading of it and can change when the reference date
     * passes the birthday's month and day; {@see getBirthDateCandidates()} lists
     * every reading.
     */
    public function isAdult(int $threshold = 18, ?DateTimeImmutable $at = null): bool
    {
        return $this->getAgeInYears($at) >= $threshold;
    }

    private function civilInterval(DateTimeImmutable $at): DateInterval
    {
        // The birth date supplies midnight UTC. Copy the reference's local date onto it.
        $day = $this->birthDate->setDate(
            (int) date_format($at, 'Y'),
            (int) date_format($at, 'n'),
            (int) date_format($at, 'j'),
        );

        return $this->birthDate->diff($day);
    }

    public function isMinor(?DateTimeImmutable $at = null): bool
    {
        $diff = $this->civilInterval(Clock::now($at));

        return $diff->invert === 0 && $diff->y < 18;
    }

    public function hasIdentityCard(?DateTimeImmutable $at = null): bool
    {
        return $this->isAdult(14, $at);
    }

    public function canVote(?DateTimeImmutable $at = null): bool
    {
        return $this->isAdult(18, $at);
    }

    public function isForeignResident(): bool
    {
        return $this->isForeignResident;
    }

    /**
     * Every birth date this CNP could encode, most recent first.
     *
     * For S=1-6 the century is encoded, so this is exactly one date and
     * {@see getBirthDate()} is an authority fact. For S=7/8 it is the set of
     * readings that form a real, non-future calendar date within the county-48
     * boundary where applicable — normally two, and
     * `getBirthDate()` is merely the first of them. Exposing the set is how a
     * caller can tell the difference; the exact-date return type alone cannot.
     *
     * @return list<DateTimeImmutable>
     */
    public function getBirthDateCandidates(): array
    {
        if (! $this->centuryIsInferred) {
            return [$this->birthDate];
        }

        $yy = (int) substr($this->value, 1, 2);
        $month = (int) substr($this->value, 3, 2);
        $day = (int) substr($this->value, 5, 2);

        // Apply the same county-48 compatibility boundary as the constructor.
        $cutoff = $this->county->code === '48'
            ? new DateTimeImmutable(Counties::DEFUNCT_SECTOR_ABOLISHED_DATE, new DateTimeZone('UTC'))
            : null;

        $candidates = [];
        foreach ([2000 + $yy, 1900 + $yy] as $year) {
            $checked = BirthDate::check($year, $month, $day, $this->reference);
            if ($checked->isValid() && $checked->date !== null && ($cutoff === null || $checked->date < $cutoff)) {
                $candidates[] = $checked->date;
            }
        }

        return $candidates === [] ? [$this->birthDate] : $candidates;
    }

    public function isHistorical(): bool
    {
        return $this->isHistorical;
    }

    public function isUnifiedCounty(): bool
    {
        return $this->county->kind === CountyKind::Unified;
    }

    public function format(CnpFormat $format = CnpFormat::Raw): string
    {
        return match ($format) {
            CnpFormat::Raw => $this->value,
            CnpFormat::Masked => Mask::window($this->value, 1, 9),
            CnpFormat::Separated => sprintf(
                '%s %s %s %s %s %s %s',
                $this->value[0],
                substr($this->value, 1, 2),
                substr($this->value, 3, 2),
                substr($this->value, 5, 2),
                substr($this->value, 7, 2),
                substr($this->value, 9, 3),
                $this->value[12],
            ),
        };
    }

    public function mask(): string
    {
        return $this->format(CnpFormat::Masked);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function toJSON(): string
    {
        return $this->value;
    }

    /**
     * Every derived attribute as plain data.
     *
     * `centuryIsInferred` and `birthDateCandidates` travel with `birthDate`, `age`
     * and `century`: for S=7/8 those three rest on the library's century reading
     * (docs/development/architecture.md#deterministic-generation-and-time), and an export without the flag would hand them on as facts.
     *
     * @return array{
     *     value: string,
     *     gender: string|null,
     *     birthDate: string,
     *     centuryIsInferred: bool,
     *     birthDateCandidates: list<string>,
     *     age: int,
     *     century: int,
     *     sequenceNumber: int,
     *     checkDigit: int,
     *     isForeignResident: bool,
     *     isHistorical: bool,
     *     county: array{code: string, name: string, nameAscii: string, isoCode: string|null, kind: string}
     * }
     */
    public function toArray(?DateTimeImmutable $at = null): array
    {
        return [
            'value' => $this->value,
            'gender' => $this->gender?->value,
            'birthDate' => $this->birthDate->format('Y-m-d'),
            'centuryIsInferred' => $this->centuryIsInferred,
            'birthDateCandidates' => array_map(
                static fn (#[\SensitiveParameter] DateTimeImmutable $candidate): string => $candidate->format('Y-m-d'),
                $this->getBirthDateCandidates(),
            ),
            'age' => $this->getAgeInYears($at),
            'century' => $this->century,
            'sequenceNumber' => $this->sequenceNumber,
            'checkDigit' => $this->checkDigit,
            'isForeignResident' => $this->isForeignResident,
            'isHistorical' => $this->isHistorical,
            'county' => $this->county->toArray(),
        ];
    }

    public function toObject(?DateTimeImmutable $at = null): object
    {
        return (object) $this->toArray($at);
    }

    /**
     * Restores the value by validating it again against the same temporal reference.
     *
     * @return array{value: string, reference: DateTimeImmutable}
     */
    public function __serialize(): array
    {
        return ['value' => $this->value, 'reference' => $this->reference];
    }

    /** @param array<array-key, mixed> $data */
    public function __unserialize(#[\SensitiveParameter] array $data): void
    {
        // Earlier payloads held every property, the private reference among them.
        $reference = $data['reference'] ?? $data["\0".self::class."\0reference"] ?? null;
        if (! is_string($data['value'] ?? null) || ! $reference instanceof DateTimeImmutable) {
            throw new InvalidArgumentException('Serialized identifier requires its value and reference.');
        }
        $this->__construct($data['value'], $reference);
    }
}
