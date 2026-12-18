<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LT;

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
use Stdnum\LT\Internal\AsmensKodasFaker;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\EstonianLithuanianCode;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Lithuanian asmens kodas (AK) value object — the personal identification code.
 *
 * Eleven digits `G YYMMDD SSS C`: a leading digit `G` that jointly encodes the
 * **century and sex** (`1,2` → 1800s, `3,4` → 1900s, `5,6` → 2000s; odd = male,
 * even = female), a `YYMMDD` birth date, a 3-digit serial and a two-pass mod-11
 * check digit. The decode + check digit is the shared
 * {@see EstonianLithuanianCode} helper, also backing the Estonian isikukood
 * ({@see \Stdnum\EE\Isikukood}) — python-stdnum's `lt/asmens` likewise imports
 * `calc_check_digit` and `get_birth_date` from `ee/ik`.
 *
 * The first digit must be `1`–`8`: it names the century (`7,8` → 2100s), so every
 * asmens kodas carries a resolvable birth date and corroborates both the checksum and
 * that embedded date. No Lithuanian legal act lists the first digit's values — the
 * Law on the Population Register (art. 8(2)) says it *"atitinka lytį ir gimimo
 * šimtmetį"* and the Regulations (point 25) defer to the standard LST 1185-91, which
 * is only partly available: its first page, reproduced by the issuer, was read
 * for ordinary1..6 generation (docs/reference/lt.md#lt-asmens-kodas-provenance). The 2100s reading of `7`/`8` remains
 * [UNSOURCED:lt-asmens-century-7-8]; at any real date it is a future date, and only
 * the OECD TIN sheet's "1 to 6" (secondary) argues for rejecting it outright. A leading `0` names no century; a leading `9` is the separately
 * defined **ILTU** foreigner code — a **distinct, real, issued identifier**, not
 * an asmens kodas, whose control-digit rule this library cannot primary-source —
 * so both are rejected as `InvalidComponent` (docs/reference/lt.md#lt-asmens-kodas-provenance). This is a
 * deliberate divergence from python-stdnum, whose `lt/asmens` copies the ILTU form
 * and accepts a `9`-led, checksum-only number.
 *
 * The ILTU code is **not** merely an invalid asmens kodas: it is a declared
 * **coverage gap** — a real identifier we do not yet validate because its control
 * digit is unsourced ({@see \Stdnum\Registry\UnsupportedIdentifiers}, ILTU register scope,
 * out-of-scope ≠ invalid Validation and typed failures) — revisitable if its issuing specification
 * surfaces.
 *
 * For every accepted form the century is explicit, so the birth date resolves and
 * **the future-date check applies** (the documented birth-date policy): a date after `now` is rejected — a
 * deliberate divergence from python-stdnum, which does not future-check. The
 * asmens kodas **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/reference/lt.md#lt-asmens-kodas-provenance); it is distinct from the
 * Lithuanian VAT ({@see Vat}).
 *
 * Input may carry whitespace (the only separator the source recognises); it is
 * stripped. Pass `now` to override the reference date.
 *
 * Provenance: the leading-digit century/sex table, the date and the two-pass
 * check digit are [SOURCED] (shared with EE, ee.isikukood); see lt.asmens_kodas.
 *
 * Rules, sources and grades: docs/reference/lt.md#lt-asmens-kodas-provenance
 *
 * @link https://www.registrucentras.lt/bylos/dokumentai/literatura/01%20Gyventoj%C5%B3%20registro%20raida%20Norkevi%C4%8Dien%C4%97%20Marija%20.pdf Registru centras — reproduced RST1185-91 first page, p10
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/lithuania-tin.pdf OECD (jurisdiction-supplied by Lithuania) — Lithuania — Information on Tax Identification Numbers
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.109154457D67/xoqdkEZIru Valstybinė mokesčių inspekcija prie LR finansų ministerijos… — Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės, patvirtintos VMI…
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.93B038827038/iqRzbVAbDG VMI (Lithuania) — order No. 178 as in force from 2026-04-01 (registration as a VAT payer), point 23
 * @link https://www.e-tar.lt/portal/lt/legalAct/TAR.D73407FBABEC/tmvOWjqBMk VMI (Lithuania) — Elektroninių prašymų grąžinti kitose ES valstybėse narėse sumokėtą PVM teikimo taisyklės (…
 * @link https://www.e-tar.lt/portal/lt/legalAct/0cc82520a67111eab9d9cd0c85e0b745/bpswkFnGrQ Valstybinio socialinio draudimo fondo valdyba prie Socialinė… — Draudėjo kodo ir asmens socialinio draudimo numerio suteikimo ir naudojimo taisyklės (2020…
 */
#[NumberType(
    iso: Iso::LT,
    kind: Kind::Person,
    name: 'Asmens kodas',
    localName: 'asmens kodas',
    abbreviation: 'AK',
    additionalKinds: [Kind::Tax],
)]
final readonly class AsmensKodas implements EncodesBirthDate, EncodesSex, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidAsmensKodasException::inputTooLarge($value);
            }

            $normalized = preg_replace('/\s+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidAsmensKodasException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidAsmensKodasException::invalidLength($normalized);
            }

            // The declared-gap classification runs HERE — after format and length, so
            // it cannot mask a malformed value, and before the type's own rules, so the
            // constructor, parse() and check() all deliver the same reason. As an
            // overlay applied only inside check(), it would let the exception path
            // report an ordinary structural failure while check() reported the
            // runtime distinction (docs/development/architecture.md#validation-and-typed-failures).
            if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                throw InvalidAsmensKodasException::unsupportedIdentifierClass($normalized);
            }

            // The first digit jointly encodes century and sex and must be 1..8 (1,2 →
            // 1800s; 3,4 → 1900s; 5,6 → 2000s; 7,8 → 2100s, unsourced). A
            // leading 0 names no century; 9 is the separately-defined ILTU foreigner
            // code (a distinct identifier whose checksum this library does not
            // primary-source), not an asmens kodas, so it is rejected here (docs/reference/lt.md#lt-asmens-kodas-provenance).
            if ($normalized[0] < '1' || $normalized[0] > '8') {
                throw InvalidAsmensKodasException::invalidComponent($normalized);
            }

            $code = EstonianLithuanianCode::check($normalized, $now, sevenEightAre2100s: true);

            // The date (a real, non-future calendar date) is checked before the check
            // digit, matching the oracle's order.
            $birthDate = $code->birthDate;
            if ($birthDate === null) {
                throw InvalidAsmensKodasException::invalidComponent($normalized);
            }
            if ($birthDate->violation !== null) {
                throw InvalidAsmensKodasException::invalidDate($normalized);
            }

            if (! $code->checkDigitValid) {
                throw InvalidAsmensKodasException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidAsmensKodasException $e) {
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
        } catch (InvalidAsmensKodasException) {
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
        } catch (InvalidAsmensKodasException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the two-pass mod-11 check digit and the embedded,
     * non-future birth date. Every accepted asmens kodas is `1`–`8`-led, so the
     * century — and hence the date — always resolves; there is no date-less branch.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Generate an ordinary1..6 complete-date personal code (1800..2099).
     *
     * Defaults draw a date across that whole domain, clipped at now. An explicit
     * birthDate keeps its civil date; sex is exactly male or female, or randomly
     * chosen when omitted. Impossible requests throw InvalidArgumentException
     * before any random draw. This is structural generation without an allocation,
     * reservation, uniqueness or identity guarantee. See lt.asmens_kodas and docs/guide/generation.md.
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return AsmensKodasFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    /** Withhold the unsupported 7/8 century extrapolation used in validation. */
    public function encodedBirthDate(): ?DateTimeImmutable
    {
        return $this->value[0] > '6' ? null : EstonianLithuanianCode::ordinaryBirthDate($this->value);
    }

    public function encodedSex(): ?EncodedSex
    {
        return $this->value[0] > '6' ? null : EstonianLithuanianCode::ordinarySex($this->value);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 11 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(AsmensKodasFormat $format = AsmensKodasFormat::Raw): string
    {
        return match ($format) {
            AsmensKodasFormat::Raw => $this->value,
            AsmensKodasFormat::Masked => Mask::window($this->value, 1, 6),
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
