<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EE;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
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
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\EstonianLithuanianCode;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Estonian isikukood (IK) value object — the personal identification code.
 *
 * Eleven digits `G YYMMDD SSS C`: a leading digit `G` that jointly encodes the
 * **century and sex** (`1,2` → 1800s, `3,4` → 1900s, `5,6` → 2000s; odd = male,
 * even = female), a `YYMMDD` birth date, a 3-digit serial and a two-pass mod-11
 * check digit. The decode + check digit is the shared
 * {@see EstonianLithuanianCode} helper, also backing the Lithuanian asmens kodas
 * ({@see \Stdnum\LT\AsmensKodas}); this class adds the value-object surface and
 * the EE reason mapping. A leading digit outside `1`–`6` names no century and is
 * rejected as `InvalidComponent`: the regulation in force (*Isikukoodide moodustamise
 * ja andmise kord*, RT I, 19.11.2025, 3, § 4) defines the first digit for 1–6 only.
 *
 * The century being explicit, the birth date resolves and **the future-date check applies**
 * (the documented birth-date policy): a date after `now` is rejected — a deliberate divergence from
 * python-stdnum `ee/ik`, which does not future-check. python-stdnum also reads a
 * leading `7`/`8` as the 2100s; the regulation does not, so those are
 * `InvalidComponent` here. The isikukood **is** the
 * individual tax number, so it registers under both {@see Kind::Person} and
 * {@see Kind::Tax} (docs/reference/ee.md#ee-isikukood-provenance); it is distinct from the Estonian VAT ({@see Vat}).
 *
 * Input may carry whitespace, stripped as a library input tolerance; other
 * separators are not accepted. Pass `now` to override the reference date.
 *
 * Provenance: the leading-digit century/sex table and the date are [SOURCED] to the
 * regulation in force, *Isikukoodide moodustamise ja andmise kord* § 4 (terviktekst
 * RT I, 19.11.2025, 3; in force from 02.12.2025); see ee.isikukood.
 * The two-pass mod-11 check digit is [CORROBORATED:ee-isikukood-checkdigit]
 * (docs/reference/ee.md#ee-isikukood-provenance): DG TAXUD FS-TIN v7.00 publishes the exact Estonian algorithm, whose
 * identity is established by the jurisdiction's personal-TIN/isikukood sheet.
 * The competent regulation refers formation to EVS 585 (§ 4 point 6, § 2(1));
 * the applicable EVS 585:2007 control/serial clauses remain unread. The EU
 * 001–710 interval does not establish a complete issuer serial domain; parsing
 * still accepts 000–999. Native generation uses the narrower EU receiving profile.
 *
 * Rules, sources and grades: docs/reference/ee.md#ee-isikukood-provenance
 *
 * @link https://www.riigiteataja.ee/akt/119112025003 Siseminister, Riigi Teataja — Isikukoodide moodustamise ja andmise kord, § 4 (terviktekst RT I, 19.11.2025, 3; in force from 02.12.2025)
 * @link https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en DG TAXUD, Functional Specifications – TIN Algorithms v7.00, Table 14 — official validation corroboration, not competent EVS formation clauses
 * @link https://www.evs.ee/et/evs-585-2007 EVS 585:2007 catalogue — current listed edition; operative control/serial clauses unread
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/estonia-tin.pdf OECD (jurisdiction-supplied) — Estonia - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Estonia (EE), version 23/02/2012 — file TIN_-_country_sheet_EE_en.pdf i…
 * @link https://www.emta.ee/en/business-client/taxes-and-payment/value-added-tax/registration-vat-payer/vat-number-validation Maksu- ja Tolliamet (Estonian Tax and Customs Board) — VAT number validation / Registration as a VAT payer
 */
#[NumberType(
    iso: Iso::EE,
    kind: Kind::Person,
    name: 'Isikukood',
    localName: 'isikukood',
    abbreviation: 'IK',
    additionalKinds: [Kind::Tax],
)]
final readonly class Isikukood implements EncodesBirthDate, EncodesSex, Fakeable, TemporalDetectable, Formattable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    public string $value;

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] ?DateTimeImmutable $birthDate = null,
        #[\SensitiveParameter] ?EncodedSex $sex = null,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): static {
        $today = Fake::today($now);
        $first = new DateTimeImmutable('1800-01-01 UTC');
        if ($today < $first) {
            throw new InvalidArgumentException('The synthetic birth-date range starts on 1800-01-01.');
        }
        $last = min($today, new DateTimeImmutable('2099-12-31 UTC'));
        $date = $birthDate === null ? null : Fake::toUtcMidnight($birthDate);
        if ($date !== null && ($date < $first || $date > $last)) {
            throw new InvalidArgumentException('Birth date outside the synthetic isikukood range.');
        }
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $today, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $date ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sexOffset = match ($sex) {
            EncodedSex::Male => 0,
            EncodedSex::Female => 1,
            null => $rng->nextInt(0, 1),
        };
        $leading = 1 + 2 * (intdiv((int) $date->format('Y'), 100) - 18) + $sexOffset;
        $body = $leading.$date->format('ymd').sprintf('%03d', $rng->nextInt(1, 710));
        $control = Weighted::sum($body, [1, 2, 3, 4, 5, 6, 7, 8, 9, 1]) % 11;
        if ($control === 10) {
            $control = Weighted::sum($body, [3, 4, 5, 6, 7, 8, 9, 1, 2, 3]) % 11;
        }

        return new self($body.($control % 10), $today);
    }

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIsikukoodException::inputTooLarge($value);
            }

            $normalized = preg_replace('/\s+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidIsikukoodException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidIsikukoodException::invalidLength($normalized);
            }

            // The decode + checksum is the shared helper; the birth date (a real,
            // non-future calendar date) is checked before the check digit, matching
            // the oracle's order.
            $code = EstonianLithuanianCode::check($normalized, $now);
            $birthDate = $code->birthDate;
            if ($birthDate === null) {
                // A leading 0, 7, 8 or 9 names no century (§ 4 defines 1-6 only).
                throw InvalidIsikukoodException::invalidComponent($normalized);
            }
            if ($birthDate->violation !== null) {
                throw InvalidIsikukoodException::invalidDate($normalized);
            }
            if (! $code->checkDigitValid) {
                throw InvalidIsikukoodException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidIsikukoodException $e) {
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
        } catch (InvalidIsikukoodException) {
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
        } catch (InvalidIsikukoodException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the two-pass mod-11 check digit and the embedded,
     * century-resolved, non-future birth date — a middle-depth match in
     * `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    public function encodedBirthDate(): DateTimeImmutable
    {
        return EstonianLithuanianCode::ordinaryBirthDate($this->value);
    }

    public function encodedSex(): EncodedSex
    {
        return EstonianLithuanianCode::ordinarySex($this->value);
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

    public function format(IsikukoodFormat $format = IsikukoodFormat::Raw): string
    {
        return match ($format) {
            IsikukoodFormat::Raw => $this->value,
            IsikukoodFormat::Masked => Mask::window($this->value, 1, 6),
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
