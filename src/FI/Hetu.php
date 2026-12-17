<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FI;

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
use Stdnum\FI\Internal\HetuFaker;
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
 * Finnish henkilötunnus (HETU) value object — the personal identity code
 * assigned by the Digital and Population Data Services Agency (DVV).
 *
 * Eleven characters `DDMMYYcIIIC`: a birth date, a **century marker** `c`
 * (`+` = 1800s; `-`/`Y`/`X`/`W`/`V`/`U` = 1900s; `A`…`F` = 2000s), a 3-digit
 * individual number (odd = male, even = female), and a mod-31 control character.
 * The century being explicit, the birth date resolves and the future-date check applies
 * (the documented birth-date policy): a date after `now` is rejected — a deliberate divergence from
 * python-stdnum, which does not future-check.
 *
 * The HETU **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the
 * Finnish VAT number ({@see Vat}). The individual number must be 002-899;
 * 900-999 is the artificial-identifier (test) range, *keinotunnus* (HE 132/2022),
 * accepted only when `$allowArtificial` is set. Input may carry whitespace and
 * lower case; both are normalized. Pass `now` to override the reference date.
 *
 * Provenance: the format, century markers, individual-number ranges and the
 * mod-31 check character are sourced (DVV); see fi.hetu.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * electronic identification number (`fi-satu`), recognised by its mod-31 check and
 * reported as `unsupported_identifier_class`; the Kanta temporary identifier
 * (`fi-kanta-temporary-identifier`) and the 12-digit veronumero (`fi-veronumero`),
 * refused with ordinary reasons.
 *
 * Rules, sources and grades: docs/reference/fi.md#fi-hetu-provenance
 *
 * @link https://dvv.fi/henkilotunnus Digi- ja väestötietovirasto (Digital and Population Data Ser… — Henkilötunnus / Personal identity code
 * @link https://dvv.fi/en/personal-identity-code Digi- ja väestötietovirasto (Digital and Population Data Ser… — Personal identity code (English)
 * @link https://www.vero.fi/en/About-us/contact-us/forms/filling-instructions/check_the_structure_of_tin_code/ Verohallinto (Finnish Tax Administration) — Check the TIN
 * @link https://www.vero.fi/en/businesses-and-corporations/taxes-and-charges/vat/international-commerce/vat-number/ Verohallinto (Finnish Tax Administration) — VAT number
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Finland (FI), version 30/06/2025 — file TIN_-_country_sheet_FI_en.pdf i…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/finland-tin.pdf OECD (jurisdiction-supplied; document updated February 2025) — Finland - Information on Tax Identification Numbers
 * @link https://www.finlex.fi/fi/lainsaadanto/2010/128 Decree 128/2010 §2, formation of the henkilötunnus
 */
#[NumberType(
    iso: Iso::FI,
    kind: Kind::Person,
    name: 'Henkilötunnus',
    localName: 'henkilötunnus',
    abbreviation: 'HETU',
    additionalKinds: [Kind::Tax],
)]
final readonly class Hetu implements TemporalDetectable, Formattable, Fakeable, EncodesBirthDate, EncodesSex, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** The 31-character mod-31 control alphabet (0-9 then a restricted letter set). */
    private const CONTROL_CHARS = '0123456789ABCDEFHJKLMNPRSTUVWXY';

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null, bool $allowArtificial = false)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidHetuException::inputTooLarge($value);
            }

            $normalized = strtoupper(preg_replace('/\s+/', '', $value) ?? $value);

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class, then an explicit length
            // guard, then the fixed-shape format check. The HETU alphabet is digits, the
            // `+`/`-` century markers, and the marker/control letters. Empty, marker-only
            // (no date digit) or an out-of-alphabet character is InvalidFormat; a
            // wrong-length value containing digits is InvalidLength. A misplaced
            // field in a full-width value is InvalidFormat.
            if (preg_match('/[^0-9+\-ABCDEFHJKLMNPRSTUVWXY]/', $normalized) === 1 || preg_match('/[0-9]/', $normalized) !== 1) {
                throw InvalidHetuException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                // Eight digits and a mod-31 check character is the electronic
                // identification number (sähköinen asiointitunnus) — a declared class,
                // not a typo. Nine characters, so it can only be met here, at the length
                // rejection (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidHetuException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidHetuException::invalidLength($normalized);
            }

            if (! preg_match('/^[0123]\d[01]\d\d\d[-+ABCDEFYXWVU]\d\d\d[0-9ABCDEFHJKLMNPRSTUVWXY]$/', $normalized)) {
                throw InvalidHetuException::invalidFormat($normalized);
            }

            [$year, $month, $day] = self::dateParts($normalized);

            if (BirthDate::check($year, $month, $day, $now)->violation !== null) {
                throw InvalidHetuException::invalidDate($normalized);
            }

            // The individual number is 002-899; 900-999 is the artificial/test range
            // (keinotunnus, HE 132/2022), and 000/001 are reserved.
            $individual = (int) substr($normalized, 7, 3);
            if ($individual < 2 || ($individual >= 900 && ! $allowArtificial)) {
                throw InvalidHetuException::invalidComponent($normalized);
            }

            // mod-31 control character over the nine digits DDMMYYiii.
            $checkable = substr($normalized, 0, 6).substr($normalized, 7, 3);
            if ($normalized[10] !== self::CONTROL_CHARS[(int) $checkable % 31]) {
                throw InvalidHetuException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidHetuException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null, bool $allowArtificial = false): self
    {
        return new self($value, $now, $allowArtificial);
    }

    /**
     * Construct an ordinary HETU with a complete 1800..2099 birth date and
     * individual number 002..899. Uses only the century markers +, - and A.
     * Structural only; see fi.hetu and docs/guide/generation.md for scope and limitations.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return HetuFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null, bool $allowArtificial = false): ?self
    {
        try {
            return new self($value, $now, $allowArtificial);
        } catch (InvalidHetuException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null, bool $allowArtificial = false): bool
    {
        return self::tryParse($value, $now, $allowArtificial) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null, bool $allowArtificial = false): ?InvalidReason
    {
        try {
            new self($value, $now, $allowArtificial);

            return null;
        } catch (InvalidHetuException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-31 control character and the embedded,
     * non-future birth date — a middle-depth match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /** Individual numbers 900–999 require explicit opt-in when parsing. */
    public function isArtificial(): bool
    {
        return $this->value[7] === '9';
    }

    /** Ordinary HETU birth date at midnight UTC, unavailable for artificial codes. */
    public function getBirthDate(): ?DateTimeImmutable
    {
        if ($this->isArtificial()) {
            return null;
        }

        return (new DateTimeImmutable('1970-01-01', new DateTimeZone('UTC')))
            ->setDate(...self::dateParts($this->value));
    }

    public function getSex(): ?EncodedSex
    {
        if ($this->isArtificial()) {
            return null;
        }

        return (int) $this->value[9] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    /** @return array{int, int, int} Year, month and day. */
    private static function dateParts(#[\SensitiveParameter] string $code): array
    {
        $century = match ($code[6]) {
            '+' => 1800,
            '-', 'Y', 'X', 'W', 'V', 'U' => 1900,
            default => 2000,   // A-F
        };
        $year = $century + (int) substr($code, 4, 2);
        $month = (int) substr($code, 2, 2);
        $day = (int) substr($code, 0, 2);

        return [$year, $month, $day];
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 11 characters. The century
     * marker is intrinsic, so — unlike a purely numeric number — the canonical
     * retains it.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(HetuFormat $format = HetuFormat::Raw): string
    {
        return match ($format) {
            HetuFormat::Raw => $this->value,
            HetuFormat::Masked => Mask::window($this->value, 0, 6),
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
     * An artificial number exists only where it was explicitly allowed, so a
     * restored value is validated with artificial numbers allowed.
     *
     * @param array<array-key, mixed> $data
     */
    public function __unserialize(#[\SensitiveParameter] array $data): void
    {
        $this->__construct(self::restoredValue($data), self::restoredReference($data), true);
    }
}
