<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IT\CodiceFiscale;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Detection\ImplicitReference;
use Stdnum\Iso;
use Stdnum\IT\CodiceFiscale\Enum\CodiceFiscaleFormat;
use Stdnum\IT\CodiceFiscale\Enum\Sex;
use Stdnum\IT\CodiceFiscale\Exception\InvalidCodiceFiscaleException;
use Stdnum\IT\CodiceFiscale\Internal\Belfiore;
use Stdnum\IT\CodiceFiscale\Internal\CheckChar;
use Stdnum\IT\CodiceFiscale\Internal\DateDecoder;
use Stdnum\IT\CodiceFiscale\Internal\Faker;
use Stdnum\IT\CodiceFiscale\Internal\Omocodia;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\BirthDateViolation;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stringable;

/**
 * Italian Codice Fiscale (personal fiscal code) value object.
 *
 * Construction validates the 16-character personal code end-to-end (length →
 * format → control character → birth date); if a CodiceFiscale instance exists,
 * the underlying string is a valid CF. The Belfiore place code is *resolved*,
 * not gated: a well-formed code absent from the bundled (official, but frozen-
 * at-release) T4/ISTAT snapshot yields an unresolved `placeOfBirth` (null) and a
 * shallower corroboration, never a rejection — see {@see getPlaceOfBirth()},
 * it.codice_fiscale and Vat and online verification. This models the 16-character alphanumeric CF only; the
 * 11-**digit** numeric forms are separate — the company Partita IVA
 * ({@see \Stdnum\IT\PartitaIva}) and the *provisional numeric* CF the Agenzia
 * delle Entrate issues to a natural person when the alphabetic CF cannot be formed
 * (a declared gap, {@see \Stdnum\Registry\UnsupportedIdentifiers}); neither is
 * validated here.
 *
 * The code encodes six name-derived letters, the birth year/month/day (with the
 * day carrying sex), a Belfiore place code, and a control character. Omocodia —
 * where numeric positions are substituted by letters to disambiguate collisions
 * — is accepted for validation and reversed for extraction.
 *
 * Pass `now` to override the temporal reference for the century resolution and
 * the future-date check (default: current UTC time).
 *
 * @link https://def.finanze.it/DocTribFrontend/getAttoNormativoDetail.do?ACTION=getArticolo&id={8D93A450-E5FE-47FC-A6F0-F938769051BF}&codiceOrdinamento=200000300000000&articolo=Articolo%203 MEF D.M.23December1976, arts2–7
 * @link https://www1.agenziaentrate.gov.it/servizi/codici/ricerca/VisualizzaTabella.php?ArcName=00T4 Agenzia delle Entrate T4: H501Roma
 *
 * Rules, sources and grades: docs/reference/it.md#it-codice-fiscale-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/italy-tin.pdf OECD (jurisdiction-supplied by Italy) — Italy — Information on Tax Identification Numbers
 * @link https://www.agenziaentrate.gov.it/portale/schede/istanze/codice-fiscale-modello-aa5_6/scheda-info-cf-aa5_6 Agenzia delle Entrate (Italy) — Schede — Codice fiscale Modello AA5/6 — Che cos'è
 * @link https://www.agenziaentrate.gov.it/portale/documents/20143/228051/Piva_1.2_PartitaIva_31genn2019.pdf/110f3c1c-eaec-7b01-0831-99606feed1ac Agenzia delle Entrate (Italy) — Carta dei servizi — 1 Area identificazione del contribuente, 1.2 Partita IVA
 */
#[NumberType(
    iso: Iso::IT,
    kind: Kind::Person,
    name: 'Codice Fiscale',
    localName: 'Codice Fiscale',
    abbreviation: 'CF',
    // The natural-person codice fiscale IS the Italian tax identifier — the OECD/IT
    // TIN sheet names the CF as the natural-person TIN (authority person=T, tax=T),
    // so it registers under Kind::Tax as well (docs/development/architecture.md#registry-and-detection).
    additionalKinds: [Kind::Tax],
)]
final readonly class CodiceFiscale implements EncodesSex, BranchCorroborated, TemporalDetectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    private const PATTERN = '/\A[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/';

    public string $value;

    public DateTimeImmutable $birthDate;

    /**
     * Whether {@see getBirthDate()} rests on an **inferred** century — for a codice
     * fiscale, always `true`.
     *
     * D.M. 23 December 1976 Art. 5 describes the year positions as *"la cifra delle
     * decine e la cifra delle unità dell'anno stesso"*: two digits, no century. The
     * returned date is therefore the library's most-recent-non-future reading, a
     * documented policy rather than an authority fact, and it can differ from
     * another implementation's equally defensible choice — python-stdnum reads
     * `RSSMRA20A01H501G` as 1920-01-01 where this reads 2020-01-01. The property is
     * a constant, and it is exposed precisely so the constant is visible: an exact
     * `DateTimeImmutable` return type otherwise communicates a certainty the
     * identifier does not carry (docs/development/architecture.md#deterministic-generation-and-time).
     */
    public bool $centuryIsInferred;

    /**
     * The temporal reference the century resolution used, kept so
     * {@see getBirthDateCandidates()} answers about the same instant the
     * constructor decided on.
     */
    private DateTimeImmutable $reference;

    public Sex $sex;

    public string $placeOfBirthCode;

    /** The resolved birthplace name, or null when the code is not in the bundled Belfiore snapshot. */
    public ?string $placeOfBirth;

    /**
     * Branch-level corroboration: `RegionTable` is credited only when the place
     * code resolved in the table (docs/development/architecture.md#registry-and-detection).
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(
        #[\SensitiveParameter] string $value,
        ?DateTimeImmutable $now = null,
    ) {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidCodiceFiscaleException::inputTooLarge($value);
            }

            // Resolve the reference ONCE: the two-digit year has no century marker,
            // so the decoder tries 2000+YY then 1900+YY — two BirthDate checks — and
            // the stored $this->reference dates getBirthDateCandidates(). Reading the
            // clock for each would let a New-Year instant judge the two candidate
            // centuries against different years; one instant, threaded to both,
            // cannot. With $now supplied it reads no clock.
            $reference = $now ?? new DateTimeImmutable('now', new DateTimeZone('UTC'));

            $normalized = strtoupper(preg_replace('/\s+/', '', $value) ?? $value);

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. An empty
            // or non-alphanumeric input is InvalidFormat; a well-formed but wrong-length
            // value is InvalidLength; the positional CF shape stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^A-Z0-9]/', $normalized) === 1) {
                throw InvalidCodiceFiscaleException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 16) {
                throw InvalidCodiceFiscaleException::invalidLength($normalized);
            }

            if (preg_match(self::PATTERN, $normalized) !== 1) {
                throw InvalidCodiceFiscaleException::invalidFormat($normalized);
            }

            if (! CheckChar::validate($normalized)) {
                throw InvalidCodiceFiscaleException::invalidChecksum($normalized);
            }

            // Reverse any omocodia substitution before decoding date and place.
            $canonical = Omocodia::canonicalize($normalized);

            $decoded = DateDecoder::decode($canonical, $reference);
            $date = $decoded->birthDate->date;
            if ($date === null || $decoded->birthDate->violation !== null) {
                throw InvalidCodiceFiscaleException::invalidDate(
                    $normalized,
                    $decoded->birthDate->violation === BirthDateViolation::InFuture
                        ? 'the decoded birth date is in the future relative to the reference date.'
                        : 'the encoded year/month/day is not a valid calendar date.',
                );
            }

            $placeCode = $canonical[11].substr($canonical, 12, 3);
            // Belfiore membership is a RESOLUTION dimension, not a validity gate. The
            // authoritative T4/ISTAT table grows (new comuni codes are minted every
            // year) while a released bundle is frozen, so a well-formed code absent
            // from our snapshot is an unresolved-but-valid place — NOT a reject.
            // Hard-rejecting it turns a data-refresh lag into a categorical false
            // negative for a personal ID with no online existence gate (docs/development/architecture.md#vat-and-online-verification).
            // The place-table dimension is simply not credited below.
            $placeName = Belfiore::name($placeCode);

            $this->value = $normalized;
            $this->birthDate = $date;
            $this->centuryIsInferred = true;
            $this->reference = $reference instanceof ImplicitReference
                ? DateTimeImmutable::createFromInterface($reference)
                : $reference;
            $this->sex = $decoded->sex;
            $this->placeOfBirthCode = $placeCode;
            $this->placeOfBirth = $placeName;
            $this->branchCorroborations = $placeName === null
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::Checksum, Corroboration::EmbeddedDate, Corroboration::RegionTable];
        } catch (InvalidCodiceFiscaleException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    /**
     * Ordinary non-omocodia codes from implicit artificial CVCVCV names, Roma
     * H501 and complete nonfuture dates in 2000-2099. The encoded year has no
     * century; this subset preserves the primary parsed date getter exactly.
     */
    public static function fake(?DateTimeImmutable $birthDate = null, ?string $sex = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return Faker::build($birthDate, $sex, $seed, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidCodiceFiscaleException) {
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
        } catch (InvalidCodiceFiscaleException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (maximal): the mod-26 control character, the embedded
     * birth date, and the Belfiore place table. The day+40 female offset is
     * subsumed by the date check (an out-of-range day fails as a bad date), so
     * sex adds no independent constraint. This is the type's deepest surface; the
     * per-value {@see corroborations()} drops `RegionTable` when the place code
     * did not resolve (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate, Corroboration::RegionTable];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate,
     * RegionTable]` when the Belfiore code resolved in the bundled table, and
     * `[Checksum, EmbeddedDate]` when it did not — so a valid CF carrying an
     * unresolved (e.g. newly-minted) place code is not over-credited with a
     * place-table match it never made.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form. A CF is a fixed 16 uppercase characters with no
     * separators, so this is the identity of {@see value()}.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function getBirthDate(): DateTimeImmutable
    {
        return $this->birthDate;
    }

    /**
     * The parser’s 20YY and 19YY readings, most recent first.
     *
     * The century is never encoded, so these readings omit earlier centuries. Each is a
     * real, non-future calendar date and {@see getBirthDate()} is
     * merely the first of them. A caller that must not guess should present the
     * set, or resolve it against context the number does not carry.
     *
     * @return list<DateTimeImmutable>
     */
    public function getBirthDateCandidates(): array
    {
        $canonical = Omocodia::canonicalize($this->value);
        $yy = (int) substr($canonical, 6, 2);
        $month = (int) strpos(DateDecoder::MONTH_LETTERS, $canonical[8]) + 1;
        $day = (int) substr($canonical, 9, 2);
        if ($day > 40) {
            $day -= 40;   // the female marker
        }

        $candidates = [];
        foreach ([2000 + $yy, 1900 + $yy] as $year) {
            $checked = BirthDate::check($year, $month, $day, $this->reference);
            if ($checked->isValid() && $checked->date !== null) {
                $candidates[] = $checked->date;
            }
        }

        return $candidates === [] ? [$this->birthDate] : $candidates;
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

    /**
     * The birthplace name (municipality or foreign country) resolved from the
     * Belfiore code, or **null** when the code is not present in the bundled
     * (official, snapshot-dated) Belfiore table — a valid CF whose place cannot
     * be named offline, not an invalid one (docs/reference/it.md#it-codice-fiscale-provenance). {@see getPlaceOfBirthCode()}
     * always returns the raw code.
     */
    public function getPlaceOfBirth(): ?string
    {
        return $this->placeOfBirth;
    }

    /**
     * The four-character Belfiore (codice catastale) code, omocodia-reversed.
     */
    public function getPlaceOfBirthCode(): string
    {
        return $this->placeOfBirthCode;
    }

    public function format(CodiceFiscaleFormat $format = CodiceFiscaleFormat::Raw): string
    {
        return match ($format) {
            CodiceFiscaleFormat::Raw => $this->value,
            CodiceFiscaleFormat::Masked => Mask::window($this->value, 0, 6),
            CodiceFiscaleFormat::Separated => sprintf(
                '%s %s %s %s %s %s %s',
                substr($this->value, 0, 3),   // surname
                substr($this->value, 3, 3),   // name
                substr($this->value, 6, 2),   // year
                $this->value[8],              // month
                substr($this->value, 9, 2),   // day
                substr($this->value, 11, 4),  // Belfiore
                $this->value[15],             // check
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
