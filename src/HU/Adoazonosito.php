<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HU;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\HU\Internal\AdoazonositoFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Hungarian adóazonosító jel value object — the personal tax identification
 * number for a natural person, issued by NAV.
 *
 * Ten digits `8 DDDDD SSS C`: a leading `8` marking a natural person, five digits
 * encoding the birth date as the **number of days elapsed since 1867-01-01**, a
 * 3-digit serial for people born the same day, and a mod-11 check digit. The
 * check digit is `Σ (i·dᵢ) mod 11` over the first nine digits (positions
 * `i = 1…9`); a remainder of 10 is **unassignable** — such a serial is never
 * issued (statute), so it is rejected.
 *
 * Because the date is a pure day-count, every value resolves to a real calendar
 * date (there is no impossible-date case), so the only date rule is **future-date check**
 * (the documented birth-date policy): a birth date after `now` is rejected. `now` is injectable. The
 * adóazonosító jel **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/reference/hu.md#hu-adoazonosito-provenance); it is distinct from the
 * Hungarian VAT number ({@see Vat}), which is the community tax (közösségi
 * adószám).
 *
 * Input may carry whitespace and `-` separators; both are stripped.
 *
 * Provenance: the structure, the days-since-1867 date encoding and the mod-11
 * check digit are [SOURCED] (1996. évi XX. törvény, 1. sz. melléklet); the
 * algorithm reproduces every published state-exam example. See hu.adoazonosito.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * act's other two codes, the TAJ number (`hu-taj`) and the személyi azonosító
 * (`hu-szemelyi-azonosito`), recognised by their published check digits and
 * reported as `unsupported_identifier_class`.
 *
 * Rules, sources and grades: docs/reference/hu.md#hu-adoazonosito-provenance
 *
 * @link https://njt.jog.gov.hu/jogszabaly/1996-20-00-00 Primary formation rules for complete-date generation.

 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/hungary-tin.pdf OECD (jurisdiction-supplied) — Hungary - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Hungary (HU) — file TIN_-_country_sheet_HU_en.pdf in TIN_by_country_en.…
 * @link https://nav.gov.hu/Elethelyzetek-adozasa/kezdetek/Adoazonosito-jel-es-adokartya Nemzeti Adó- és Vámhivatal (NAV) — Adóazonosító jel és adókártya igénylése (page dated 2025.06.12.)
 * @link https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2022%2F01.-informacios-fuzet---bejelentkezes-a-nav-hoz-adoszam-es-adoazonosito-jel-kivaltasa Nemzeti Adó- és Vámhivatal (NAV) — Információs füzet 01 — Bejelentkezés a NAV-hoz: adószám és adóazonosító jel kiváltása
 * @link https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2025%2F27.-Tajekoztato-a-kozossegi-adoszamrol-2025.-01.-31 Nemzeti Adó- és Vámhivatal (NAV) — Információs füzet 27 — Tájékoztató a közösségi adószámról (Közzétéve: 2025. 01. 31.)
 * @link https://www.neak.gov.hu/felso_menu/lakossagnak/ellatas_magyarorszagon/jogosultsag_az_ellatasra/ellatasra_jogosultsag_igazolasa/taj_kartya Nemzeti Egészségbiztosítási Alapkezelő (NEAK) — TAJ kártya igénylés, kiadás
 */
#[NumberType(
    iso: Iso::HU,
    kind: Kind::Person,
    name: 'Adóazonosító jel',
    localName: 'adóazonosító jel',
    abbreviation: 'adóazonosító',
    additionalKinds: [Kind::Tax],
)]
final readonly class Adoazonosito implements TemporalDetectable, Formattable, Fakeable, EncodesBirthDate, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** Check-digit weights `1…9` over the first nine digits. */
    private const WEIGHTS = [1, 2, 3, 4, 5, 6, 7, 8, 9];

    /** The day-count epoch: day 0 is 1867-01-01. */
    private const EPOCH = '1867-01-01';

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidAdoazonositoException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidAdoazonositoException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 10) {
                // The same act defines two more codes: the nine-digit TAJ number and the
                // eleven-digit személyi azonosító, each with a published check digit —
                // declared classes, not typos. Their widths differ from this code's ten,
                // so they can only be met here, at the length rejection (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidAdoazonositoException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidAdoazonositoException::invalidLength($normalized);
            }
            if ($normalized[0] !== '8') {
                throw InvalidAdoazonositoException::invalidComponent($normalized);
            }

            // Check digit: Σ (i·dᵢ) mod 11 over the first nine digits; a remainder of
            // 10 is unassignable (never issued).
            $remainder = Weighted::sum($normalized, self::WEIGHTS) % 11;
            if ($remainder === 10 || $remainder !== (int) $normalized[9]) {
                throw InvalidAdoazonositoException::invalidChecksum($normalized);
            }

            // The five date digits are a day-count since 1867-01-01, so they always
            // resolve to a real calendar date; the only date rule is future-date check.
            $dob = self::decodeDate($normalized);
            if (BirthDate::check((int) $dob->format('Y'), (int) $dob->format('n'), (int) $dob->format('j'), $now)->violation !== null) {
                throw InvalidAdoazonositoException::invalidDate($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidAdoazonositoException $e) {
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
        } catch (InvalidAdoazonositoException) {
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
        } catch (InvalidAdoazonositoException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-11 check digit and the embedded,
     * non-future birth date — a middle-depth match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Generate a personal tax code carrying a complete birth date from
     * 1867-01-01 (day zero) through 2140-10-15 (day 99999), clipped at now.
     * An explicit civil birthDate is preserved. The serial has no sex semantics.
     * Impossible requests throw before the first draw; no allocation is promised.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return AdoazonositoFaker::build($birthDate, $seed, $now, $minAge, $maxAge);
    }

    /** Civil date encoded by digits 2–6, at midnight UTC. */
    public function encodedBirthDate(): DateTimeImmutable
    {
        return self::decodeDate($this->value);
    }

    private static function decodeDate(#[\SensitiveParameter] string $digits): DateTimeImmutable
    {
        return (new DateTimeImmutable(self::EPOCH, new DateTimeZone('UTC')))
            ->add(new DateInterval(sprintf('P%dD', (int) substr($digits, 1, 5))));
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

    public function format(AdoazonositoFormat $format = AdoazonositoFormat::Raw): string
    {
        return match ($format) {
            AdoazonositoFormat::Raw => $this->value,
            AdoazonositoFormat::Masked => Mask::window($this->value, 1, 5),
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
