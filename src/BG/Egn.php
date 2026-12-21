<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BG;

use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\BG\Internal\EgnFaker;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BulgarianEgn;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Bulgarian ЕГН (EGN, единен граждански номер) value object — the national
 * identity / birth number assigned to every Bulgarian citizen (and to foreigners
 * with permanent/long-term residence). A foreigner without an ЕГН instead holds a
 * ЛНЧ (личен номер на чужденец). Use {@see Pnf} for that personal-number
 * field (docs/reference/bg.md#bg-pnf-provenance). A ЛНЧ has no ЕГН birth-date field, although the two
 * identifiers can overlap structurally. {@see Vat} separately checks the
 * applicable personal VAT number branches (docs/reference/bg.md#bg-vat-provenance).
 *
 * Ten digits `YYMMDDSSSC`: a birth date, a 3-digit serial (its last digit's
 * parity gives the sex — even = male, odd = female) and a weighted mod-11 check
 * digit. The month encodes the period (+40 for 2000–2099, +20 for pre-1900
 * and plain for 1900–1999). Validation projects pre-1900 onto 1800–1899 and
 * applies the future-date check. As with other date-bearing identifiers,
 * a date after `now` is rejected, a deliberate divergence from python-stdnum,
 * which carries an explicit unfixed TODO for exactly this future check.
 *
 * The National Statistical Institute's formal-validation annex (НСИ, Приложение 6,
 * RGP/OPAK 2014) prints seven worked examples, three dated in the future:
 * `7552010005` and `7552011038` (01.12.2075) and `8141010016` (01.01.2081). They
 * illustrate the arithmetic; they are not issued numbers, and future-date check rejects
 * them as `InvalidDate` until their date (docs/reference/bg.md#bg-egn-provenance).
 *
 * The EGN **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/reference/bg.md#bg-egn-provenance); it is distinct from the
 * Bulgarian VAT number ({@see Vat}), whose 10-digit personal form validates on
 * the EGN scheme *or* a PNF / "other" scheme. The decode + checksum is the shared
 * {@see BulgarianEgn} helper — the single source of that logic across both types.
 *
 * Input may carry whitespace, `.` and `-` separators; all are normalized away.
 * Pass `now` to override the reference date (defaults to the current UTC
 * time).
 *
 * Provenance: the date + month-offset century encoding and the check digit are
 * [SOURCED] (Наредба № РД-02-20-9 чл. 104); see bg.egn.
 *
 * Also declared, not validated: the ЛН of EU, EEA and Swiss citizens (`bg-ln`),
 * whose formation is delegated to an act of the Council of Ministers that was not
 * located.
 *
 * Rules, sources and grades: docs/reference/bg.md#bg-egn-provenance
 *
 * @link https://www.grao.bg/normact/NaredbaFunkcESGR.pdf Primary formation rules for complete-date generation.

 *
 * @link https://web.archive.org/web/20240421034802id_/https://www.nsi.bg/sites/default/files/konkursi/RGP_OPAK_2014_Annex_6.pdf Национален статистически институт — Приложение 6: Логики за формални валидации на данните от Справката за група предприятия (RGP/OPAK 2014; archived copy)
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/bulgaria%20-%20tin.pdf OECD (jurisdiction-supplied by Bulgaria) — Bulgaria - Information on Tax Identification Numbers
 * @link https://ec.europa.eu/taxation_customs/document/download/5bd914b7-8eb6-4ca8-8f48-bf2ab550367d_en European Commission, DG TAXUD - European TIN Portal — Subject sheet: TIN structure and description, Version 25/02/2021, section 3 BG - Bulgaria…
 * @link https://www.minfin.bg/upload/13418/DANYCNOOSIGURITELEN_PROCESUALEN_KODEKS.pdf Ministry of Finance of the Republic of Bulgaria (minfin.bg)… — ДАНЪЧНО-ОСИГУРИТЕЛЕН ПРОЦЕСУАЛЕН КОДЕКС, чл. 84 'Идентификация на регистрираните лица' (co…
 */
#[NumberType(
    iso: Iso::BG,
    kind: Kind::Person,
    name: 'ЕГН',
    localName: 'единен граждански номер',
    abbreviation: 'ЕГН',
    additionalKinds: [Kind::Tax],
)]
final readonly class Egn implements TemporalDetectable, Formattable, Fakeable, EncodesBirthDate, EncodesSex, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidEgnException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s.\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidEgnException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 10) {
                throw InvalidEgnException::invalidLength($normalized);
            }

            // The decode + checksum is the shared helper; the birth date (a real,
            // non-future calendar date) is checked before the check digit, matching
            // the oracle's order.
            $egn = BulgarianEgn::check($normalized, $now);
            if ($egn->birthDate->violation !== null) {
                throw InvalidEgnException::invalidDate($normalized);
            }
            if (! $egn->checksumValid) {
                throw InvalidEgnException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidEgnException $e) {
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
        } catch (InvalidEgnException) {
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
        } catch (InvalidEgnException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the weighted mod-11 check digit and the embedded,
     * non-future birth date with historical projection — a middle-depth match in
     * `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Generate a complete-date EGN for 1800-01-01..2099-12-31, clipped at now.
     * An explicit civil birthDate is preserved; sex is exactly 'male' or
     * 'female'. No regional allocation is inferred from the random serial.
     * Impossible requests throw before the first draw; no allocation is promised.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return EgnFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    /** The +20 month offset establishes only an upper year bound. */
    public function usesPre1900Code(): bool
    {
        return BulgarianEgn::century((int) substr($this->value, 2, 2)) < 1900;
    }

    /** Midnight UTC for 1900–2099. Withhold the validator's historical projection. */
    public function encodedBirthDate(): ?DateTimeImmutable
    {
        $month = (int) substr($this->value, 2, 2);
        $century = BulgarianEgn::century($month);
        if ($century < 1900) {
            return null;
        }

        return (new DateTimeImmutable('1970-01-01', new DateTimeZone('UTC')))->setDate(
            $century + (int) substr($this->value, 0, 2),
            $month % 20,
            (int) substr($this->value, 4, 2),
        );
    }

    public function encodedSex(): EncodedSex
    {
        return (int) $this->value[8] % 2 === 0 ? EncodedSex::Male : EncodedSex::Female;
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

    public function format(EgnFormat $format = EgnFormat::Raw): string
    {
        return match ($format) {
            EgnFormat::Raw => $this->value,
            EgnFormat::Masked => Mask::window($this->value, 0, 6),
            EgnFormat::Separated => substr($this->value, 0, 6).'-'.substr($this->value, 6),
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

    /** For the personal registration route replaced in 2024. */
    public function toHistoricalVat(#[\SensitiveParameter] DateTimeImmutable $asOf): ?Vat
    {
        return (int) date_format($asOf, 'Y') < 2024 && self::isValid($this->value, $asOf)
            ? Vat::tryParse($this->value(), $asOf)
            : null;
    }
}
