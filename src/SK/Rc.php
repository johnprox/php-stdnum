<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SK;

use DateTimeImmutable;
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
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\SK\Internal\RcFaker;
use Stdnum\Support\BirthDate;
use Stdnum\Support\CzechoslovakBirthNumber;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Slovak rodné číslo (RČ, birth number) value object — the Slovak national
 * identifier.
 *
 * Nine or ten digits: `YYMMDD` + a serial, decoded per **Act No. 301/1995 Coll.
 * §2**. The month carries `+50` for women and **nothing else** — Slovakia does
 * **not** authorise the Czech `+20` serial-overflow band (§2(3) names only the
 * female `+50`), so a month outside `1–12 / 51–62` is rejected. Nine-digit
 * numbers are for births ≤ 31 Dec 1953 (`YY > 53 → 18YY`); a ten-digit number's
 * whole value must be divisible by 11 (§2(5)). Only the century seam and the
 * mod-11 check are the shared {@see CzechoslovakBirthNumber} mechanism — the
 * Czech scheme's extra bands and serial rules are **not** shared (Portability and shared primitives,
 * sk.rc). The statute is silent on a `000` serial, so (docs/development/architecture.md#vat-and-online-verification) it
 * is not rejected here.
 *
 * The RČ **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the
 * Slovak VAT number ({@see Vat}). **the future-date check applies** (the documented birth-date policy / sk.rc): a
 * birth date after `now` is rejected — a deliberate divergence from
 * python-stdnum `sk/rc`, which does not future-check. `now` is injectable.
 *
 * Input may carry `/` and whitespace; both are stripped.
 *
 * Rules, sources and grades: docs/reference/sk.md#sk-rc-provenance
 *
 * @link https://www.slov-lex.sk/static/SK/ZZ/1995/301/20240715.html Národná rada Slovenskej republiky, via Slov-Lex (Ministerstv… — Zákon Národnej rady Slovenskej republiky č. 301/1995 Z. z. o rodnom čísle, § 1-§ 5, § 10 —…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovak-republic-tin.pdf Finančné riaditeľstvo SR / Slovak Republic, via the OECD AEO… — Jurisdiction's name: Slovak Republic — Information on Tax Identification Numbers, Sections…
 * @link https://www.slov-lex.sk/static/SK/ZZ/2003/461/20260701.html Národná rada Slovenskej republiky, via Slov-Lex — Zákon č. 461/2003 Z. z. o sociálnom poistení, § 235 ods. 1 (posledná veta)
 * @link https://www.slov-lex.sk/static/SK/ZZ/2004/222/20260101.html Národná rada Slovenskej republiky, via Slov-Lex — Zákon č. 222/2004 Z. z. o dani z pridanej hodnoty, § 4
 */
#[NumberType(
    iso: Iso::SK,
    kind: Kind::Person,
    name: 'Rodné číslo',
    localName: 'rodné číslo',
    abbreviation: 'RČ',
    additionalKinds: [Kind::Tax],
)]
final readonly class Rc implements EncodesBirthDate, EncodesSex, BranchCorroborated, TemporalDetectable, Formattable, Fakeable, JsonSerializable, Stringable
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
                throw InvalidRcException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\/]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidRcException::invalidFormat($normalized);
            }
            $length = strlen($normalized);
            if ($length !== 9 && $length !== 10) {
                throw InvalidRcException::invalidLength($normalized);
            }

            // Month (Act 301/1995 §2(3)): +50 = female, and NOTHING else — no Czech
            // +20 band. The decoded month must be a real month, which the calendar
            // check enforces (so an encoded 21–32 / 71–82 is rejected here, unlike CZ).
            $month = (int) substr($normalized, 2, 2);
            if ($month > 50) {
                $month -= 50;
            }

            $year = CzechoslovakBirthNumber::resolveYear((int) substr($normalized, 0, 2), $length);
            $birthDate = BirthDate::check($year, $month, (int) substr($normalized, 4, 2), $now);
            if ($birthDate->violation !== null) {
                throw InvalidRcException::invalidDate($normalized);
            }

            // §2(5): the whole ten-digit number must be divisible by 11 (no exception).
            if ($length === 10 && ! CzechoslovakBirthNumber::checksumOk($normalized)) {
                throw InvalidRcException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            // A 10-digit RČ validates the mod-11 check digit as well as the date; a
            // 9-digit (pre-1954) RČ carries no check digit, so it corroborates the
            // date only — reported branch-level so detection is not over-credited.
            $this->branchCorroborations = strlen($normalized) === 10
                ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                : [Corroboration::EmbeddedDate];
        } catch (InvalidRcException $e) {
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
        } catch (InvalidRcException) {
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
        } catch (InvalidRcException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (maximal): the mod-11 check digit and the embedded,
     * non-future birth date — the deepest (10-digit) branch. The per-value
     * {@see corroborations()} refines this for the checksum-less 9-digit form.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate]` for a
     * 10-digit RČ, `[EmbeddedDate]` for a 9-digit one (no check digit).
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Generate exact dates in 1854-01-01..2053-12-31, clipped at now. Births
     * through 1953 use nine digits; later births use ten and strict mod11.
     * sex is exactly male or female; null draws either. An explicit birthDate
     * keeps its civil day. No Czech overflow or exceptional check-digit mode.
     *
     * @throws \InvalidArgumentException for an impossible request, before drawing
     */
    public static function fake(
        ?DateTimeImmutable $birthDate = null,
        ?string $sex = null,
        ?int $seed = null,
        ?DateTimeImmutable $now = null,
        ?int $minAge = null,
        ?int $maxAge = null,
    ): static {
        return RcFaker::build($birthDate, $sex, $seed, $now, minAge: $minAge, maxAge: $maxAge);
    }

    public function encodedBirthDate(): DateTimeImmutable
    {
        return CzechoslovakBirthNumber::birthDate($this->value, (int) substr($this->value, 2, 2) % 50);
    }

    public function encodedSex(): EncodedSex
    {
        return $this->value[2] >= '5' ? EncodedSex::Female : EncodedSex::Male;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the 9 or 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(RcFormat $format = RcFormat::Raw): string
    {
        return match ($format) {
            RcFormat::Raw => $this->value,
            RcFormat::Masked => Mask::window($this->value, 0, 6),
            RcFormat::Separated => substr($this->value, 0, 6).'/'.substr($this->value, 6),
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
