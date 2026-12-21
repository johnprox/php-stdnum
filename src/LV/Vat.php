<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LV;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Contract\TemporalNationalVatNumber;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\BirthDateViolation;
use Stdnum\Support\InputBound;
use Stdnum\Support\LatvianPersonalCode;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Latvian VAT number (PVN, Pievienotās vērtības nodoklis) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `LV…` to. A Latvian PVN is eleven
 * digits in one of three forms, dispatched by the leading digits (docs/reference/lv.md#lv-vat-provenance):
 *
 *  - **legal entity** (first digit > 3): a weighted mod-11 check over all eleven
 *    digits with weights `9,1,4,8,3,10,2,5,7,6,1`, valid when the remainder is
 *    **3** (the unusual acceptance constant).
 *  - **new personal code** (starts `3[2-9]`, issued since July 2017): no birth
 *    date and **no check digit** — the statute makes every digit after the second
 *    random, so it is valid on its eleven-digit structure alone (see lv.vat).
 *  - **old personal code** (otherwise): the first six digits are a `ddmmyy` birth
 *    date (century from the seventh digit: `0/1/2 → 1800/1900/2000`), then a
 *    personal check digit.
 *
 * The two personal forms (the new `3[2-9]` date-less code and the `ddmmyy` old
 * form) are the shared {@see \Stdnum\Support\LatvianPersonalCode} helper, also
 * backing the standalone personas kods ({@see \Stdnum\LV\PersonasKods}); only the
 * legal-entity form is VAT-specific and stays here.
 *
 * Provenance (docs/reference/lv.md#lv-vat-provenance): the structural facts — eleven digits, the new/date-form
 * split, the `ddmmyy`+century decode — are [SOURCED] (Fizisko personu reģistra
 * likums, Art. 6(2) for the new personal code and transitional provision 4 for the
 * `ddmmyy`+century code; EU/OECD TIN sheets; VID). The **legal and old-personal** check digits
 * are [CORROBORATED:lv-vat-legalentity-checksum] only (the personal algorithm is unpublished — MK
 * noteikumi Nr. 98, which made it restricted-access, lost force on 01.06.2017; the implementation rests on
 * independent-implementation agreement plus the published anchors).
 *
 * **New-format correction (docs/reference/lv.md#lv-vat-provenance):** the new `3[2-9]` code has **no check
 * digit** — the statute (Art. 6(2)) makes every digit after the second random. It
 * is therefore validated on structure alone. This is a deliberate **spec-over-
 * oracle** divergence: python-stdnum (and others) enforce the legacy checksum on
 * `32…` codes, which is an untested common-mode error rejecting ~90% of valid new
 * codes; the primary statute governs.
 *
 * **future-date check**: the old personal form embeds a real birth date, so a future-dated
 * one is rejected as `InvalidDate` (`python-stdnum` carries the same unfixed TODO;
 * the other divergence). `now` is injectable and defaults to the current UTC time.
 * The check applies only to the old personal form — the legal and new forms carry
 * no date.
 *
 * This is deliberately **not** a `SemanticExtractor`: a valid PVN may be a legal
 * or new `3[2-9]` number carrying no birth date.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `LV`
 * prefix; all are normalized to eleven digits.
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:lv-vat-century-extrapolation] a century digit 3-9 in the dated personal form is decoded as 2100-2700.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The VAT Act registers natural persons in the VAT payers register (art. 56(1)), so
 * `Kind::Person` is in the maximal set. The personal-code forms are a natural person's;
 * the legal-entity form is not entity-only (an individual merchant's register code, or
 * the VID code of a person without a personal code, MK noteikumi Nr. 537 p. 21.2), so
 * there the facet is a possibility, not a fact [UNSOURCED:lv-vat-person-possibility].
 * `Kind::Tax` is not declared: that the number is LV + the taxpayer code is stated only
 * in a non-binding VID answer.
 *
 * Rules, sources and grades: docs/reference/lv.md#lv-vat-provenance
 *
 * @link https://www.vid.gov.lv/lv/media/31106/download VID — Reģistrācija PVN maksātāju reģistrā2025.gadā,31July2025 p24, personal-code attachment
 * @link https://likumi.lv/ta/id/296185-fizisko-personu-registra-likums Saeima — Fizisko personu reģistra likums, Art6(2), modern personal-code generation
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/latvia-tin.pdf OECD (jurisdiction-supplied by Latvia) — Latvia — Information on Tax Identification Numbers
 * @link https://likumi.lv/ta/id/253451-pievienotas-vertibas-nodokla-likums Saeima (Latvia) — likumi.lv official consolidation — Pievienotās vērtības nodokļa likums
 * @link https://likumi.lv/ta/id/277257-noteikumi-par-nodoklu-maksataju-un-nodoklu-maksataju-strukturvienibu-registraciju-valsts-ienemumu-dienesta Ministru kabinets — MK noteikumi Nr. 537 (22.09.2015), p. 21
 * @link https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf Revenue Commissioners (Ireland) — FOREIGN authority, cross-c… — The VIES Traders Manual, §4.8 Country VAT Number Format
 */
#[NumberType(
    iso: Iso::LV,
    kind: Kind::Vat,
    name: 'Latvian VAT',
    localName: 'Pievienotās vērtības nodoklis',
    abbreviation: 'PVN',
    additionalKinds: [Kind::Person],
)]
final readonly class Vat implements BranchCorroborated, TemporalDetectable, TemporalNationalVatNumber, Fakeable, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** Legal-entity weights over all eleven digits; valid when `Σ mod 11 == 3` (docs/reference/lv.md#lv-vat-provenance). */
    private const LEGAL_WEIGHTS = [9, 1, 4, 8, 3, 10, 2, 5, 7, 6, 1];

    public string $value;

    /** @var list<Corroboration> */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'LV')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidVatException::invalidLength($normalized);
            }

            if ($normalized[0] > '3') {
                // Legal entity.
                if (Weighted::sum($normalized, self::LEGAL_WEIGHTS) % 11 !== 3) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
                $branch = [Corroboration::Checksum];
            } else {
                // Personal code — the shared decode (the date-less new `3[2-9]` form,
                // or the old `ddmmyy` form).
                $code = LatvianPersonalCode::check($normalized, $now);
                if ($code->birthDate === null) {
                    // New personal code (prefix `3[2-9]`, issued since July 2017):
                    // every digit after the second is random, so there is no birth date
                    // and **no check digit** to verify (statute Art. 6(2); lv.vat).
                    // Enforcing one would reject ~90% of legally-issued codes. It
                    // corroborates nothing beyond the eleven-digit structure.
                    $branch = [];
                } else {
                    // Old personal code: the birth date is checked before the check
                    // digit.
                    if ($code->birthDate->violation === BirthDateViolation::NotACalendarDate) {
                        throw InvalidVatException::invalidComponent($normalized);
                    }
                    if ($code->birthDate->violation === BirthDateViolation::InFuture) {
                        throw InvalidVatException::invalidDate($normalized, 'the birth date is in the future relative to the reference date.');
                    }
                    if (! $code->checkDigitValid) {
                        throw InvalidVatException::invalidChecksum($normalized);
                    }
                    // This branch rejects on BOTH date violations (not a calendar date;
                    // in the future) as well as the check digit, so it corroborates the
                    // embedded date as well as the checksum — declaring {checksum} only
                    // would under-report what it cleared.
                    $branch = [Corroboration::Checksum, Corroboration::EmbeddedDate];
                }
            }

            $this->value = $normalized;
            $this->branchCorroborations = $branch;
        } catch (InvalidVatException $e) {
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
        } catch (InvalidVatException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with `LV` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number, ?DateTimeImmutable $now = null): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'LV')) {
                throw InvalidVatException::invalidFormat($number);
            }

            return new self($normalized, $now);
        } catch (InvalidVatException $e) {
            throw $e->forInput($number);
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
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface (MAXIMAL): the union across branches — a check digit
     * (legal or old-personal form) and, on the old dated personal form, the embedded
     * birth date. Each branch corroborates a subset, reported per value by
     * {@see corroborations()} (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum]` for a legal entity,
     * `[Checksum, EmbeddedDate]` for an old dated personal code (it rejects on both
     * date violations and the check digit), and `[]` for the new `3[2-9]` personal
     * code — which has no check digit and no date, so a match on it corroborates
     * only the structure.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Generate the modern personal-code subset of the national VAT number.
     *
     * VID attaches the personal code to general VAT registration with prefix LV;
     * the national value omits it. This form carries no date, sex or checksum,
     * so now is ignored. No registration or allocation is promised. See lv.vat.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new self(PersonasKods::fake(seed: $seed, now: $now)->value(), $now);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the eleven digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Latvian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'LV';
    }

    /**
     * VIES existence-check input: the eleven digits (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 10),
            VatFormat::Separated => 'LV'.$this->value,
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

    /** Check the personal branch against civil rules on the supplied day. */
    public function toPersonasKods(#[\SensitiveParameter] DateTimeImmutable $now): ?PersonasKods
    {
        return $this->value[0] <= '3' ? PersonasKods::tryParse($this->value, $now) : null;
    }
}
