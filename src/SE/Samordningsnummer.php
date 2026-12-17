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
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\SE\Internal\SamordningsnummerFaker;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\SwedishIdentityNumber;
use Stringable;

/**
 * Swedish samordningsnummer (coordination number) value object — the identity
 * number Skatteverket assigns to people who are not (or have never been)
 * registered in the Swedish population record: foreign workers, non-residents with
 * Swedish tax obligations, and similar.
 *
 * It is **constructed exactly like a personnummer** ({@see Personnummer}) —
 * `YYMMDD` (or `YYYYMMDD`) + a 3-digit serial (odd male, even female) + a Luhn
 * check digit, with an optional `-`/`+` separator before the last four digits —
 * with **one** structural difference: the **day field is raised by 60**
 * (lag (2022:1697) om samordningsnummer, 2 kap. 8 §: *"Siffrorna för dag ska
 * adderas med 60."*). A `01..31` day field is an ordinary personnummer, rejected
 * here as `InvalidComponent`, exactly as {@see Personnummer} rejects a raised day.
 * The two are therefore **mutually exclusive** — the government bill states the
 * number carries *"sifferkombinationer som inte kan förekomma i ett
 * personnummer"* — so no value is ever both, and neither is a false negative on
 * the other (docs/reference/se.md#se-samordningsnummer-provenance).
 *
 * ## The date domain is the authority's, not the calendar's
 *
 * Skatteverket's production **Navet** XML contract gives this identifier's field
 * domain directly: *"Samordningsnummer ÅÅÅÅMMDDNNNK där **MM = 00 - 12**,
 * **DD = 60 – 91**"*. So `MM = 00` (month unknown) and `DD = 60` (real day 00, day
 * unknown) are both administrative forms the register carries, and the raised day
 * starts at 60, not 61.
 *
 * Calendar dates can be checked when all fields form a date. Of the 4,088
 * test coordination numbers published by Skatteverket, 192 have other fields
 * — 130 with `MM=00`, 38 with day `00`, and 24 impossible day-in-month
 * combinations (1930-02-30, 1920-04-31, 2013-02-29 …) that no unknown-date
 * convention explains. On the administrative branch there is no date to check, so
 * future-date check compares years and the value corroborates the checksum only. A real
 * date that lies in the future is still rejected and never falls back to the year
 * comparison (docs/reference/se.md#se-coordination-date-domain).
 *
 * The individual number is any three digits, `000` included: the statute (lag
 * (2022:1697) 2 kap. 8 §) gives *"ett tresiffrigt individnummer"* and no range, and
 * the *"serie 001–999"* of SKV 707 and SKV M 2010:3 was withdrawn with them —
 * [UNSOURCED:se-samordningsnummer-individnummer-000], an acceptance declared rather
 * than a rejection kept on a withdrawn source (docs/reference/se.md#se-samordningsnummer-provenance).
 *
 * The 12-digit form's century must be `18`, `19` or `20` — [SOURCED] to Skatteverket's
 * SKV 270 (utgåva 14, 2025-11-05), which names the samordningsnummer in the sentence
 * that lists those century digits; anything else is `InvalidDate`, as for the
 * personnummer. A `+` separator (read, as for the personnummer, as one century older)
 * and a `-`/`+` inside the 12-digit form are accepted although no source gives them a
 * meaning — [UNSOURCED:se-samordningsnummer-separators], declared rather than turned
 * into a rejecting rule (docs/reference/se.md#se-samordningsnummer-provenance).
 *
 * The Luhn check digit is computed over the ten-digit core **including** the
 * raised day, i.e. the number's own printed digits (Skatteverket SKV 707,
 * *"modulus 10-metoden med vikterna 1 och 2"*, worked over the +60 day). The birth
 * date is recovered by subtracting 60 from the day field; the short form's century
 * is resolved **most-recent-non-future** against `now` and the `+` marker reads one
 * century older (age 100+), as for the personnummer — so the resolved birth date is
 * never in the future (future-date check, the documented birth-date policy).
 *
 * The samordningsnummer **is** the individual tax number (a TIN for natural persons
 * alongside the personnummer, OECD Sweden TIN sheet), so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax}; it is distinct from the Swedish
 * organisationsnummer-based VAT number ({@see Vat}).
 *
 * The canonical {@see value()} / {@see compact()} is the resolved twelve-digit form
 * `YYYYMMDDNNNC`, the day field keeping its `+60` offset so the value stays a
 * samordningsnummer. Input may carry whitespace and `:`; pass `now` to override the
 * century / reference date (default: current UTC time). Provenance: se.samordningsnummer.
 * The year-granularity future-date check comparison on the administrative (non-calendar) branch is [UNSOURCED:se-samordningsnummer-future-year] (docs/reference/se.md#se-coordination-date-domain): Navet publishes the field ranges and nothing about resolving a number that carries no date.
 *
 * Rules, sources and grades: docs/reference/se.md#se-samordningsnummer-provenance
 *
 * @link https://www.skatteverket.se/download/18.16f588619a39f2c14a563/1762356529965/Digital-ansokan-byraanstand-SKV-270-utgava-14.pdf Skatteverket — Teknisk beskrivning för digital ansökan om byråanstånd (SKV 270, utgåva 14, 2025-11-05)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/sweden-tin.pdf Skatteverket / Sweden, via the OECD AEOI portal / European T… — Sweden - Information on Tax Identification Numbers, Section I (Co-ordination number)
 * @link https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/lag-20221697-om-samordningsnummer_sfs-2022-1697/ Sveriges riksdag (Svensk författningssamling) — Lag (2022:1697) om samordningsnummer, 1 kap. 1 §, 1 kap. 2 §, 2 kap. 8 §
 * @link https://docs.swedenconnect.se/technical-framework/mirror/skv/skv707-2.pdf Skatteverket (the Swedish Tax Agency) — SKV 707 utgåva 2 — Samordningsnummer (Information på svenska och engelska)
 * @link https://www.skatteverket.se/foretag/moms/saljavarorochtjanster/forsaljningtillandraeulander/kontrolleramomsregistreringsnummervatnummer/momsregistreringsnummer.4.18e1b10334ebe8bc80002649.html Skatteverket (the Swedish Tax Agency) — Momsregistreringsnummer (VAT-nummer) i EU-länderna
 */
#[NumberType(
    iso: Iso::SE,
    kind: Kind::Person,
    name: 'Samordningsnummer',
    localName: 'samordningsnummer',
    abbreviation: 'coordination number',
    additionalKinds: [Kind::Tax],
)]
final readonly class Samordningsnummer implements EncodesSex, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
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
                throw InvalidSamordningsnummerException::inputTooLarge($value);
            }

            // Resolve the reference ONCE: the reference year, the per-candidate
            // calendar/future-date check checks and the `+` marker all date this value, and
            // reading the clock separately for each (3 to 4 reads) would let a
            // New-Year instant judge them against different years. One instant threaded
            // through the resolver removes the race; with $now supplied it reads none.
            $reference = $now ?? new DateTimeImmutable('now', new DateTimeZone('UTC'));

            // Strip whitespace and colons (matching Personnummer / the reference
            // oracle's clean); a bare 10-/12-digit form gains the canonical `-` before
            // its last four digits, fixing the separator position.
            $normalized = preg_replace('/[\s:]+/', '', $value) ?? $value;

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The
            // samordningsnummer alphabet is digits plus the `-`/`+` separator; an empty,
            // separator-only or out-of-alphabet input is InvalidFormat (nothing to
            // classify), and a wrong-length digit form is the informative InvalidLength.
            if (preg_match('/[^0-9+\-]/', $normalized) === 1 || preg_match('/[0-9]/', $normalized) !== 1) {
                throw InvalidSamordningsnummerException::invalidFormat($normalized);
            }

            if ((strlen($normalized) === 10 || strlen($normalized) === 12)
                && ! in_array(substr($normalized, -5, 1), ['-', '+'], true)) {
                $normalized = substr($normalized, 0, -4).'-'.substr($normalized, -4);
            }

            if (strlen($normalized) !== 11 && strlen($normalized) !== 13) {
                throw InvalidSamordningsnummerException::invalidLength($normalized);
            }

            $separator = substr($normalized, -5, 1);
            $digits = substr($normalized, 0, -5).substr($normalized, -4);

            if (($separator !== '-' && $separator !== '+') || ! ctype_digit($digits)) {
                throw InvalidSamordningsnummerException::invalidFormat($normalized);
            }

            $offset = strlen($digits) === 12 ? 2 : 0;
            $monthField = (int) substr($digits, $offset + 2, 2);
            $dayField = (int) substr($digits, $offset + 4, 2);

            // The authority's date domain, verbatim from Skatteverket's Navet XML
            // structure (v5.2, 2025-09-10) for the field "Tilldelat personnummer eller
            // samordningsnummer": `Samordningsnummer ÅÅÅÅMMDDNNNK där MM = 00 - 12,
            // DD = 60 - 91`. Note both endpoints: MM may be 00 (month unknown) and the
            // day field starts at 60, not 61 — DD 60 is real day 00 (day unknown).
            // A 01..31 day field is an ordinary personnummer, not a samordningsnummer,
            // and anything else is neither; both are InvalidComponent, keeping
            // Personnummer and Samordningsnummer disjoint.
            if ($dayField < 60 || $dayField > 91) {
                throw InvalidSamordningsnummerException::invalidComponent($normalized);
            }
            if ($monthField > 12) {
                throw InvalidSamordningsnummerException::invalidDate($normalized);
            }

            // The individual number is any three digits, 000 included: lag (2022:1697)
            // om samordningsnummer, 2 kap. 8 §, says only "ett tresiffrigt
            // individnummer", and the "serie 001-999" was SKV 707's and SKV M 2010:3's,
            // both withdrawn. The acceptance is declared (se-samordningsnummer-
            // individnummer-000; se.samordningsnummer).

            // Navet publishes the field ranges. Of 4,088 Skatteverket test
            // numbers, 192 lack a Gregorian date: 130 carry MM=00, 38 a day
            // of 00, and 24 are impossible day-in-month combinations that no
            // unknown-date convention explains (1930-02-30, 1920-04-31, 2013-02-29…).
            // So a value is checked as a calendar date only when it IS one; otherwise
            // it is an administrative form and only its year is compared. See Coordination-number date and personnummer limits.
            // Century resolution shared with the personnummer via
            // Support\SwedishIdentityNumber (docs/reference/se.md#se-personnummer-provenance). The samordningsnummer's
            // date-domain policy is the `$usable` predicate: a real Gregorian date is
            // checked as one (calendar + future-date check), otherwise it is an administrative
            // form and only its year is compared to the reference year (docs/reference/se.md#se-coordination-date-domain). The
            // day is the +60 offset removed.
            $month = $monthField;
            $day = $dayField - 60;
            $refYear = (int) date_format($reference, 'Y');
            // Skatteverket's SKV 270 (utgåva 14, 2025-11-05) names the samordningsnummer
            // in the sentence that lists the 12-digit form's century digits: it "ska
            // skrivas med inledande sekelsiffra, 20 för personer födda på 2000-talet, 19
            // för personer födda på 1900-talet, 18 för personer födda på 1800-talet". A
            // 17xx value is outside that set, as for the personnummer (docs/reference/se.md#se-samordningsnummer-provenance).
            $usable = static function (#[\SensitiveParameter] int $candidate) use ($month, $day, $reference, $refYear): bool {
                if ($candidate < 1800 || $candidate > 2099) {
                    return false;
                }

                if (self::isCalendarDate($candidate, $month, $day)) {
                    return BirthDate::check($candidate, $month, $day, $reference)->isValid();
                }

                return $candidate <= $refYear;
            };
            $year = SwedishIdentityNumber::resolveYear($digits, $separator === '+', $reference, $usable);
            if ($year === null) {
                throw InvalidSamordningsnummerException::invalidDate($normalized);
            }

            $encodesDate = self::isCalendarDate($year, $monthField, $dayField - 60);

            // Luhn over the ten-digit core, including the +60 day exactly as printed
            // (for a 12-digit input this drops the explicit century prefix, matching
            // the reference oracle's `digits[-10:]`).
            $core = substr($digits, -10);
            if (! Luhn::isValid($core)) {
                throw InvalidSamordningsnummerException::invalidChecksum($normalized);
            }

            $this->value = sprintf('%04d', $year).substr($core, 2);
            $this->branchCorroborations = $encodesDate
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::Checksum];
        } catch (InvalidSamordningsnummerException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level corroboration (Registry and detection, Coordination-number date and personnummer limits): the embedded-date dimension is
     * credited only when the number actually carries a complete calendar date. An
     * administrative form with an unknown month or day corroborates the Luhn check
     * alone, so it cannot outrank a value that resolved a real date.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Whether the decoded fields form a real Gregorian date. False for the
     * authority's administrative forms: month 00, day 00, and any in-range but
     * impossible day-in-month combination.
     */
    private static function isCalendarDate(#[\SensitiveParameter] int $year, #[\SensitiveParameter] int $month, #[\SensitiveParameter] int $day): bool
    {
        return $month >= 1 && $day >= 1 && checkdate($month, $day, $year);
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidSamordningsnummerException) {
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
        } catch (InvalidSamordningsnummerException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the Luhn checksum and the embedded, resolved birth
     * date (after the +60 day is stripped) — a middle-depth match in `detect()`
     * (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /** YYYYMMDD with the day offset removed. Zero fields and impossible days survive. */
    public function getDateCode(): string
    {
        return substr($this->value, 0, 6).sprintf('%02d', (int) substr($this->value, 6, 2) - 60);
    }

    /** A calendar reading only. Never normalize an administrative day into another month. */
    public function getResolvedDate(): ?DateTimeImmutable
    {
        $code = $this->getDateCode();
        if (! self::isCalendarDate((int) substr($code, 0, 4), (int) substr($code, 4, 2), (int) substr($code, 6, 2))) {
            return null;
        }

        return new DateTimeImmutable($code.' UTC');
    }

    public function getSex(): ?EncodedSex
    {
        if (substr($this->value, 8, 3) === '000') {
            return null;
        }

        return (int) $this->value[10] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Complete-date, twelve-digit subset with the historical 001..999 serial
     * domain. No administrative date or reserved-test catalogue sampling.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
    ): static {
        return SamordningsnummerFaker::build($birthDate, $sex, $seed, $now);
    }

    /**
     * Canonical form: the resolved 12-digit `YYYYMMDDNNNC`, no separators . The day field keeps its `+60` offset, so the value stays a
     * samordningsnummer (disjoint from any personnummer).
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(SamordningsnummerFormat $format = SamordningsnummerFormat::Raw): string
    {
        return match ($format) {
            SamordningsnummerFormat::Raw => $this->value,
            SamordningsnummerFormat::Masked => Mask::window($this->value, 0, 8),
            SamordningsnummerFormat::Separated => substr($this->value, 0, 8).'-'.substr($this->value, 8),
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
