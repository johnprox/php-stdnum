<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BG;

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
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\BirthDateViolation;
use Stdnum\Support\BulgarianEgn;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Bulgarian VAT number (ДДС номер) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `BG…` to. A Bulgarian VAT is 9 or 10
 * digits in one of several forms:
 *
 *  - **9 digits** — a legal entity (ЕИК/БУЛСТАТ), with a two-pass weighted mod-11
 *    check digit.
 *  - **10 digits** — a physical person, foreigner or other, valid when it matches
 *    ANY of three schemes: an **EGN** (ЕГН, the national identity/birth number), a
 *    **PNF** (ЛНЧ, a foreigner's number), or an "other" NRA number, each with its
 *    own weighted checksum.
 *
 * Provenance (docs/reference/bg.md#bg-vat-provenance): the EGN date + checksum is [SOURCED] (Наредба № РД-02-20-9
 * чл. 104); the 9-digit EIK check is [SOURCED] to the archived Registry Agency
 * formation publication. The remaining gaps are the PNF weights
 * [CORROBORATED:bg-vat-lnch-checksum], printed by the NSI's 2014 Приложение 6 though
 * not by the issuer, and the "other" term [CORROBORATED:bg-vat-other-checksum], by
 * python-stdnum alone (the "other" form most weakly —
 * kept regardless, since as an additive OR term dropping it would risk a
 * false-negative, Vat and online verification). No leading-digit rule is imposed (none is sourced).
 *
 * The one divergence from `python-stdnum` is **future-date check**: the EGN embeds a real
 * birth date, so a future-dated EGN is rejected — folded into the EGN term only,
 * so a number rejected as a future EGN but valid as a PNF or "other" number still
 * validates. `python-stdnum` has an explicit unfixed TODO for exactly this future
 * check. `now` is injectable and defaults to the current UTC time.
 *
 * This is deliberately **not** a `SemanticExtractor`: a valid 10-digit VAT may be
 * a PNF or "other" number carrying no birth date.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `BG`
 * prefix; all are normalized away.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The ЗДДС implementing regulation (ППЗДДС, ДР § 1 ал. 2 and ал. 1 т. 4) has natural
 * persons identify themselves with their VAT identification number, so `Kind::Person`
 * is in the maximal set. No form of the number is entity-only: a sole trader's and a
 * BULSTAT-registered natural person's number is BG + their ЕИК (ал. 5 and 6), and since
 * 2024 other natural persons hold BG + an NRA service number. So the facet is reported
 * for every value, as a possibility, not a fact [UNSOURCED:bg-vat-person-possibility].
 * `Kind::Tax` is not declared: the number is BG + the holder's identification number,
 * the ЕИК for an entity but, for a natural person since 2024, a service number issued
 * for the VAT Act only.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * NRA's служебен номер (`bg-nra-official-number`), which no primary source gives a
 * shape.
 *
 * Rules, sources and grades: docs/reference/bg.md#bg-vat-provenance
 *
 * @link https://web.archive.org/web/20160111055052/http://bulstat.registryagency.bg/Fr-about2.html Registry Agency, archived BULSTAT EIK formation and two-pass checksum
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/bulgaria%20-%20tin.pdf OECD (jurisdiction-supplied by Bulgaria) — Bulgaria - Information on Tax Identification Numbers
 * @link https://lex.bg/laws/ldoc/2135534826 Министър на финансите — Правилник за прилагане на Закона за данък върху добавената стойност (ППЗДДС), ДР § 1 (lex.bg consolidation to ДВ бр. 54/2024)
 */
#[NumberType(
    iso: Iso::BG,
    kind: Kind::Vat,
    name: 'Bulgarian VAT',
    localName: 'Идентификационен номер по ДДС',
    abbreviation: 'ДДС номер',
    additionalKinds: [Kind::Person],
)]
final readonly class Vat implements BranchCorroborated, TemporalDetectable, TemporalNationalVatNumber, Formattable, ExistenceVerifiable, Fakeable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    /** First-pass weights for the 9-digit legal (ЕИК) check, over the first eight digits (docs/reference/bg.md#bg-vat-provenance). */
    private const LEGAL_WEIGHTS = [1, 2, 3, 4, 5, 6, 7, 8];

    /** Second-pass weights, used when the first pass yields 10. */
    private const LEGAL_WEIGHTS_2 = [3, 4, 5, 6, 7, 8, 9, 10];

    /** PNF (foreigner number) weights, over the first nine digits. */
    private const PNF_WEIGHTS = [21, 19, 17, 13, 11, 9, 7, 3, 1];

    /** "Other" NRA-number weights, over the first nine digits. */
    private const OTHER_WEIGHTS = [4, 3, 2, 7, 6, 5, 4, 3, 2];

    public string $value;

    /**
     * The corroboration dimensions the accepting branch validated (docs/development/architecture.md#registry-and-detection). The
     * 10-digit EGN branch clears a checksum **and** the embedded birth date; the
     * 9-digit legal branch and the PNF/"other" 10-digit branches clear a checksum
     * only (their acceptance does not depend on the date).
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value, ?DateTimeImmutable $now = null)
    {
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'BG')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            $length = strlen($normalized);
            if ($length === 9) {
                if (self::legalCheckDigit($normalized) !== (int) $normalized[8]) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
                $this->branchCorroborations = [Corroboration::Checksum];
            } elseif ($length === 10) {
                // The EGN disjunct validates the birth date; the PNF/"other" disjuncts
                // do not. Credit EmbeddedDate only when the EGN branch is what accepted
                // this value — declaring a class-wide {checksum} would omit the date
                // the EGN branch does enforce.
                $acceptedAsEgn = $this->validateTenDigit($normalized, $now);
                $this->branchCorroborations = $acceptedAsEgn
                    ? [Corroboration::Checksum, Corroboration::EmbeddedDate]
                    : [Corroboration::Checksum];
            } else {
                // A 13-digit value whose first nine digits are a valid ЕИК and whose
                // 13th digit passes the BULSTAT branch check is the ЕИК of a branch or
                // subdivision — a declared class, not a typo. Classified after the
                // format check and at the length rejection, so a malformed value keeps
                // its own reason (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidLength($normalized);
            }

            $this->value = $normalized;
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
     * still leading with `BG` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number, ?DateTimeImmutable $now = null): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'BG')) {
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
     * Generate only the nine-digit EIK subset (docs/reference/bg.md#bg-vat-provenance).
     * `now` is accepted and ignored; no allocation or holder class is inferred.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 8; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new self($body.self::legalCheckDigit($body));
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
     * Corroboration surface (MAXIMAL): a check digit (legal, EGN, PNF or "other")
     * and — on its deepest branch, the 10-digit EGN — the embedded birth date. Each
     * branch corroborates a subset, reported per value by {@see corroborations()}
     * (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum, EmbeddedDate]` when the
     * value was accepted as an EGN (its birth-date gate ran and cleared), and
     * `[Checksum]` for the 9-digit legal form and the PNF/"other" 10-digit forms —
     * whose acceptance rests on a checksum alone, the date being computed but not
     * enforced on their path.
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
     * Canonical form: the 9 or 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Bulgarian country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'BG';
    }

    /**
     * VIES existence-check input: the digits (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::revealTrailing($this->value, 1),
            VatFormat::Separated => 'BG'.$this->value,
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
     * The 9-digit legal-entity (ЕИК) check digit over the first eight digits:
     * `Σ (i+1)·dᵢ mod 11`, and if that is 10, `Σ (i+3)·dᵢ mod 11`; then `mod 10`
     * (docs/reference/bg.md#bg-vat-provenance).
     */
    private static function legalCheckDigit(#[\SensitiveParameter] string $number): int
    {
        $check = Weighted::sum($number, self::LEGAL_WEIGHTS) % 11;
        if ($check === 10) {
            $check = Weighted::sum($number, self::LEGAL_WEIGHTS_2) % 11;
        }

        return $check % 10;
    }

    /**
     * Validate a 10-digit number: valid when it matches ANY of the EGN (with
     * future-date check), PNF or "other" schemes. Throws otherwise — `InvalidDate` when the
     * only fault is a future EGN birth date, else `InvalidChecksum`.
     *
     * Returns whether the value was accepted **as an EGN** (its birth-date gate ran
     * and cleared), so the constructor can credit `EmbeddedDate` to that branch and
     * only that branch — the PNF/"other" disjuncts accept on a checksum alone.
     */
    private function validateTenDigit(#[\SensitiveParameter] string $number, ?DateTimeImmutable $now): bool
    {
        // The EGN decode + checksum is the shared {@see BulgarianEgn} helper (also
        // the standalone {@see \Stdnum\BG\Egn}); the checksum and the birth date
        // are exposed separately so future-date check folds into the EGN term only.
        $egn = BulgarianEgn::check($number, $now);

        $pnfOk = self::matchesPnf($number);
        $otherOk = ((11 - Weighted::sum($number, self::OTHER_WEIGHTS) % 11) % 11) === (int) $number[9];

        if ($egn->isValid() || $pnfOk || $otherOk) {
            return $egn->isValid();
        }

        // The one future-date check divergence: a checksum-valid EGN with a valid calendar
        // date that is merely in the future, matching no other scheme.
        if ($egn->checksumValid && $egn->birthDate->violation === BirthDateViolation::InFuture) {
            throw InvalidVatException::invalidDate($number, 'the birth date is in the future relative to the reference date.');
        }

        throw InvalidVatException::invalidChecksum($number);
    }

    /** Only for a known EGN registration under the old rules. */
    public function toHistoricalEgn(#[\SensitiveParameter] DateTimeImmutable $asOf): ?Egn
    {
        return (int) date_format($asOf, 'Y') < 2024 ? Egn::tryParse($this->value, $asOf) : null;
    }

    /** Only for a known foreigner registration under the old rules. */
    public function toHistoricalPnf(#[\SensitiveParameter] DateTimeImmutable $asOf): ?Pnf
    {
        if ((int) date_format($asOf, 'Y') >= 2024 || strlen($this->value) !== 10) {
            return null;
        }

        return self::matchesPnf($this->value) ? new Pnf($this->value) : null;
    }

    private static function matchesPnf(#[\SensitiveParameter] string $number): bool
    {
        return (Weighted::sum($number, self::PNF_WEIGHTS) % 10) === (int) $number[9];
    }
}
