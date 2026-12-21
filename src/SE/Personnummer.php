<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SE;

use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\SE\Internal\PersonnummerFaker;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\SwedishIdentityNumber;
use Stringable;

/**
 * Swedish personnummer value object — the personal identity number assigned to
 * nationals and to registered residents.
 *
 * Ten or twelve digits: `YYMMDD` (or `YYYYMMDD`) + a 3-digit serial (odd for
 * males, even for females) + a Luhn check digit. A `-`/`+` separator may precede
 * the last four digits; on the short form the `+` marks a person aged 100 or
 * more, reading the century one step older (Folkbokföringslagen 1991:481 §18).
 * The short form's century is otherwise resolved **most-recent-non-future**
 * against `now` (the documented birth-date policy, the IT CF precedent), so the resolved birth date is
 * never in the future; the explicit long form is subject to future-date check directly.
 *
 * The personnummer **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the
 * Swedish organisationsnummer-based VAT number ({@see Vat}).
 *
 * The canonical {@see value()} / {@see compact()} is the resolved twelve-digit
 * form `YYYYMMDDNNNC`. Input may carry whitespace and `:`; pass `now` to override
 * the century / reference date (default: current UTC time).
 * The Luhn check digit is [SOURCED] (se.personnummer, upgraded 2026-07-21): SKV 704's
 * *"Beräkning av kontrollsiffra"* section states *"Kontrollsiffran bestäms enligt
 * den s.k. modulus-10-metoden med vikterna 1 och 2"* and works the example
 * `640823-3234` through in full. The individual-number range `001–999` and the
 * documented storage centuries `18`/`19`/`20` are [SOURCED] from the same document.
 * Only the "most recent non-future century" resolution of a 2-digit year remains
 * [CORROBORATED:se-personnummer-century] — no Skatteverket text states it (docs/reference/se.md#se-coordination-date-domain). The acceptance of a
 * `+`/`-` separator inside the 12-digit form is [UNSOURCED:se-personnummer-separators]: both SKV documents show
 * that form as digits only but neither forbids a separator, so the input relaxation
 * is declared rather than inferred into a prohibition.
 *
 * The distinct organisation identity has its own {@see Orgnr} validator (docs/reference/se.md#se-orgnr-provenance).
 * Healthcare reservnummer remains declared in
 * {@see \Stdnum\Registry\UnsupportedIdentifiers}, without a national format.
 *
 * Rules, sources and grades: docs/reference/se.md#se-personnummer-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/sweden-tin.pdf Skatteverket / Sweden, via the OECD AEOI portal / European T… — Sweden - Information on Tax Identification Numbers, Section I-II
 * @link https://docs.swedenconnect.se/technical-framework/mirror/skv/skv704-8.pdf Skatteverket (the Swedish Tax Agency) — SKV 704 utgåva 8 — Personnummer (utgiven i september 2007)
 * @link https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/folkbokforingslag-1991481_sfs-1991-481/ Sveriges riksdag (Svensk författningssamling) — Folkbokföringslag (1991:481) 18 §
 * @link https://www.skatteverket.se/foretag/moms/saljavarorochtjanster/forsaljningtillandraeulander/kontrolleramomsregistreringsnummervatnummer/momsregistreringsnummer.4.18e1b10334ebe8bc80002649.html Skatteverket (the Swedish Tax Agency) — Momsregistreringsnummer (VAT-nummer) i EU-länderna
 * @link https://www.skatteverket.se/omoss/digitalasamarbeten/omvaraoppnadata/testpersonnummersomoppendata.4.5b35a6251761e6914202df9.html Skatteverket (the Swedish Tax Agency) — Testpersonnummer som öppen data
 */
#[NumberType(
    iso: Iso::SE,
    kind: Kind::Person,
    name: 'Personnummer',
    localName: 'personnummer',
    abbreviation: 'PIN',
    additionalKinds: [Kind::Tax],
)]
final readonly class Personnummer implements EncodesSex, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidPersonnummerException::inputTooLarge($value);
            }

            // Resolve the reference ONCE. The century resolution tries two candidate
            // centuries and the `+` marker reads a reference year; reading the wall
            // clock separately for each would make 2 to 3 reads that a New-Year
            // instant could split across different years, resolving the same
            // short-form number to a different century. One instant, threaded down,
            // makes that impossible; with $now supplied it reads no clock.
            $reference = $now ?? new DateTimeImmutable('now', new DateTimeZone('UTC'));

            // Strip whitespace and colons (the reference oracle's `clean(' :')`); a
            // bare 10-/12-digit form gains the canonical `-` before its last four
            // digits, so the separator position is fixed from here on.
            $normalized = preg_replace('/[\s:]+/', '', $value) ?? $value;

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The
            // personnummer alphabet is digits plus the `-`/`+` separator; an empty,
            // separator-only or out-of-alphabet input is InvalidFormat (nothing to
            // classify), and a wrong-length digit form is the informative InvalidLength.
            if (preg_match('/[^0-9+\-]/', $normalized) === 1 || preg_match('/[0-9]/', $normalized) !== 1) {
                throw InvalidPersonnummerException::invalidFormat($normalized);
            }

            if ((strlen($normalized) === 10 || strlen($normalized) === 12)
                && ! in_array(substr($normalized, -5, 1), ['-', '+'], true)) {
                $normalized = substr($normalized, 0, -4).'-'.substr($normalized, -4);
            }

            if (strlen($normalized) !== 11 && strlen($normalized) !== 13) {
                throw InvalidPersonnummerException::invalidLength($normalized);
            }

            $separator = substr($normalized, -5, 1);
            $digits = substr($normalized, 0, -5).substr($normalized, -4);

            if (($separator !== '-' && $separator !== '+') || ! ctype_digit($digits)) {
                throw InvalidPersonnummerException::invalidFormat($normalized);
            }

            // SKV 704: "Födelsenumret består av tre siffror. Det är något av talen
            // 001-999" — 000 is outside the allocated series. Reality-gated on
            // Skatteverket's published test corpus: 542 distinct individual numbers
            // across 43,895 rows, spanning 002..999, with no 000 (docs/reference/se.md#se-coordination-date-domain).
            if (substr($digits, -4, 3) === '000') {
                throw InvalidPersonnummerException::invalidComponent($normalized);
            }

            // Century resolution shared with the samordningsnummer via
            // Support\SwedishIdentityNumber (docs/reference/se.md#se-personnummer-provenance). The personnummer's date-domain
            // policy — a real, non-future Gregorian date — is the `$usable` predicate;
            // the month/day positions shift by the 2-digit century prefix in the
            // 12-digit form.
            $offset = strlen($digits) === 12 ? 2 : 0;
            $month = (int) substr($digits, $offset + 2, 2);
            $day = (int) substr($digits, $offset + 4, 2);
            // SKV 704 documents exactly which centuries the 12-digit storage form
            // carries: "Siffran för århundrade kan vara 18, 19 eller - efter
            // millennieskiftet - 20." A 17xx value is outside that set, and no living
            // holder can be rejected by refusing it. Same corpus: all 43,895 rows use
            // 18, 19 or 20.
            $year = SwedishIdentityNumber::resolveYear(
                $digits,
                $separator === '+',
                $reference,
                static fn (#[\SensitiveParameter] int $candidate): bool => $candidate >= 1800 && $candidate <= 2099
                    && BirthDate::check($candidate, $month, $day, $reference)->isValid(),
            );
            if ($year === null) {
                throw InvalidPersonnummerException::invalidDate($normalized);
            }

            // Luhn over the ten-digit core (for a 12-digit input this drops the
            // explicit century prefix, matching the reference oracle's `digits[-10:]`).
            $core = substr($digits, -10);
            if (! Luhn::isValid($core)) {
                throw InvalidPersonnummerException::invalidChecksum($normalized);
            }

            $this->value = sprintf('%04d', $year).substr($core, 2);
        } catch (InvalidPersonnummerException $e) {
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
        } catch (InvalidPersonnummerException) {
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
        } catch (InvalidPersonnummerException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the Luhn checksum and the embedded, resolved
     * birth date — a middle-depth match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Generate a complete-date structural twelve-digit personnummer (1800-2099), clipped at now.
     *
     * Pass an explicit civil birthDate and/or sex (exactly male or female).
     * Defaults draw a date across the supported interval and a sex. Impossible
     * requests throw InvalidArgumentException before any draw. No allocation,
     * reservation or identity is promised. Luhn covers only the ten-digit core.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
    ): static {
        return PersonnummerFaker::build($birthDate, $sex, $seed, $now);
    }

    /** YYYYMMDD, using the century fixed by parsing. */
    public function dateCode(): string
    {
        return substr($this->value, 0, 8);
    }

    /** The register permits a nearby day in the same month. */
    public function resolvedDate(): DateTimeImmutable
    {
        return new DateTimeImmutable($this->dateCode().' UTC');
    }

    public function encodedSex(): EncodedSex
    {
        return (int) $this->value[10] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    /** Sole-trader representation. The century is absent from the VAT field. */
    public function toVat(): Vat
    {
        return new Vat(substr($this->value, -10).'01');
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the resolved 12-digit `YYYYMMDDNNNC`, no separators
     *. The short form's century having been resolved against
     * `now`, this is the unambiguous long form.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(PersonnummerFormat $format = PersonnummerFormat::Raw): string
    {
        return match ($format) {
            PersonnummerFormat::Raw => $this->value,
            PersonnummerFormat::Masked => Mask::window($this->value, 0, 8),
            PersonnummerFormat::Separated => substr($this->value, 0, 8).'-'.substr($this->value, 8),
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
