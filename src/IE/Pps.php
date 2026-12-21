<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IE;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\IrishReferenceCheck;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Irish PPS number (Personal Public Service Number) value object — the personal
 * identifier issued by the Department of Social Protection and used by Revenue as
 * the individual's tax reference.
 *
 * Seven digits, a mod-23 check letter, and an optional second letter:
 *
 *  - **2013 format** — the second letter is any letter other than `W`: the
 *    Department of Social Protection's specification of the range extension (*"an
 *    additional alphabetic character, other than "W", in position 9"*, valued *"A"
 *    = 1, "B" = 2, C = 3, etc.* and weighted 9 — ie.pps). `A` (individual)
 *    has been issued since 2013 and `B` since 2024; the other letters are the
 *    issuer's planned range. These letters are **part of** the checksum. `H` is
 *    **not** accepted: Revenue's Tax Reference Numbers manual
 *    (reviewed February 2025) states that "a number for an individual with H as
 *    the 9th character is not a PPS number" — it is an LPT or company reference,
 *    and this type registers under {@see Kind::Person}.
 *  - **Pre-2013 format** — the second letter, when present, is `W`/`T`/`X`/`Z` and
 *    is **ignored** by the checksum (the check letter covers the seven digits only).
 *    `T`/`X`/`Z` are also letters of the range extension (`20`, `24`, `26`), so a
 *    value carrying one is accepted when either reading's check letter matches.
 *    `T`/`X`/`Z` were discontinued for new issuance on 2018-12-31 (Revenue TDM Part
 *    42-04-35A). `W` is sourced as still held — Revenue TDM Part 37-00-07b says
 *    existing `W` numbers "continue to be used". `T`/`X`/`Z` are **not** as firmly
 *    sourced in either direction: Revenue describes them as employment-related
 *    references rather than separately assigned PPSNs, but no source states that no
 *    individual holds one. They stay accepted, because removing them would be a
 *    rejecting rule that cannot be reality-tested (there is no public PPSN
 *    existence service) and whose failure mode is telling a real person their
 *    identifier is invalid. The residual is recorded rather than resolved by
 *    assumption — see ie.pps.
 *
 * The check letter is the shared {@see IrishReferenceCheck} mod-23 letter, the
 * same one the Irish VAT number ({@see Vat}) uses — python-stdnum's `ie/pps`
 * likewise reuses `ie.vat.calc_check_digit`. The PPS number carries **no embedded
 * date**, so no century/future-date rule applies. It **is** the individual tax
 * reference, so it registers under both {@see Kind::Person} and {@see Kind::Tax}
 * (docs/reference/ie.md#ie-pps-provenance); it is distinct from the Irish VAT number.
 *
 * Enforced (SOURCED/CORROBORATED — Revenue eBrief 03/13 + Revenue TDM Part
 * 42-04-35A + the DSP PPSN spec, ie.pps): the seven-digit body, the mod-23 check
 * letter over the alphabet `WABCDEFGHIJKLMNOPQRSTUV` — which itself contains `H`,
 * `T` and `W`, so the ninth-character rules never reach position eight — and a second
 * letter that is any letter but `H`. Input may carry ` `/`-` separators; both are
 * normalized and upper-cased.
 * The position-9 values are [SOURCED] (docs/reference/ie.md#ie-pps-provenance): the archived DSP
 * range-extension page assigns *"A" = 1, "B" = 2, C = 3, etc.* with weight 9 to *"an
 * additional alphabetic character, other than "W""*. The seven body weights
 * `[8,7,6,5,4,3,2]` are SOURCED to DG TAXUD FS-TIN v7.00 Table21, attached to
 * the personal PPS/TIN by the jurisdiction sheet. Two examples alone would not
 * have established them; the complete published equation now does. The legacy
 * `T`/`X`/`Z` ignored reading remains [CORROBORATED:ie-pps-checkletter-weights]
 * and is accepted beside the sourced range-extension reading of those letters.
 *
 * Known limitation: a company, trust or partnership registered before 2013 holds an
 * eight-character Tax Registration Number with the same shape and check letter as a
 * PPSN, and Revenue says those numbers stay valid; nothing published tells the two
 * apart offline. Such a value is accepted here and reported as a person —
 * [UNSOURCED:ie-pps-person-ambiguous] (857 of the 1,458 issued organisation numbers
 * in the IE reality corpus). Only the 2013+ entity form, ninth letter `H`, is told
 * apart (docs/reference/ie.md#ie-pps-provenance).
 *
 * The Faker generates the ordinary eight-character PPS subset. Its formation
 * source chain separately attaches Ireland's personal TIN to the DSP-issued PPS,
 * then applies DG TAXUD FS-TIN Table21 to that identifier (docs/reference/ie.md#ie-pps-provenance).
 *
 * Rules, sources and grades: docs/reference/ie.md#ie-pps-provenance
 *
 * @link https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en DG TAXUD FS-TIN v7.00 Table21 — Irish personal TIN arithmetic
 * @link https://www.revenue.ie/en/property/documents/lpt/lpt-3rd-party-payment-providers.pdf Revenue January2013 LPT specification p.4 — old and new PPS modulus23
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ireland-tin.pdf OECD (jurisdiction-supplied by Ireland) — Ireland - Information on Tax Identification Numbers
 * @link https://web.archive.org/web/20130127014503/http://www.revenue.ie/en/practitioner/ebrief/2013/no-032013.html Revenue Commissioners (Ireland) — eBrief No. 03/13, Extension of the PPSN and Tax Registration Number range with effect from 1 January 2013 (archived)
 * @link https://www.revenue.ie/en/tax-professionals/tdm/income-tax-capital-gains-tax-corporation-tax/part-37/37-00-07b.pdf Revenue Commissioners (Ireland) — Tax and Duty Manual Part 37-00-07b — Personal Public Service Number – PPSN
 * @link https://www.revenue.ie/en/tax-professionals/tdm/stamp-duty/file-and-pay/chapter-03-tax-reference-numbers/tax-reference-numbers.pdf Revenue Commissioners (Ireland) — Tax and Duty Manual — Filing and paying Stamp Duty on Instruments, Chapter 3: Tax Referenc…
 * @link https://www.revenue.ie/en/starting-a-business/registering-for-tax/what-is-a-tax-registration-number.aspx Revenue Commissioners (Ireland) — What is a Tax Registration Number?
 * @link https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf Revenue Commissioners (Ireland) — Tax and Duty Manual — The VIES Traders Manual
 * @link https://revenue-ie.github.io/paye-employers-documentation/PIT3/data-items/PAYE%20Modernisation%20-%20Payroll%20Submission%20Request%20Data%20Items.pdf Revenue Commissioners (Ireland) — PAYE Modernisation – Payroll Submission Request: Data Items
 */
#[NumberType(
    iso: Iso::IE,
    kind: Kind::Person,
    name: 'PPS number',
    localName: 'Personal Public Service Number',
    abbreviation: 'PPSN',
    additionalKinds: [Kind::Tax],
)]
final readonly class Pps implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Legacy second letters that the pre-2013 check ignores (value 0). */
    private const LEGACY_SECOND = 'TXZ';

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidPpsException::inputTooLarge($value);
            }

            $normalized = strtoupper(preg_replace('/[\s\-]+/', '', $value) ?? $value);

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. An empty
            // or non-alphanumeric input is InvalidFormat; a well-formed but wrong-length
            // value is InvalidLength; the digit-body/check-letter shape is InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9A-Z]/', $normalized) === 1) {
                throw InvalidPpsException::invalidFormat($normalized);
            }
            $length = strlen($normalized);
            if ($length !== 8 && $length !== 9) {
                throw InvalidPpsException::invalidLength($normalized);
            }
            if (! preg_match('/^\d{7}[A-W][A-GI-Z]?$/', $normalized)) {
                throw InvalidPpsException::invalidFormat($normalized);
            }

            // Position 9 is weighted into the checksum by its place in the alphabet
            // (DSP: "A" = 1, "B" = 2, C = 3, etc.); a blank or W is 0. The legacy T/X/Z
            // are ignored (0) by the pre-2013 check, so for them both readings are tried.
            $second = $length === 9 ? $normalized[8] : '';
            $values = match (true) {
                $second === '', $second === 'W' => [0],
                str_contains(self::LEGACY_SECOND, $second) => [0, ord($second) - 64],
                default => [ord($second) - 64],
            };

            $body = substr($normalized, 0, 7);
            $matches = array_filter($values, static fn (#[\SensitiveParameter] int $v): bool => $normalized[7] === IrishReferenceCheck::letterForValue($body, $v));
            if ($matches === []) {
                throw InvalidPpsException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidPpsException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidPpsException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    /**
     * Non-throwing reason probe: null when valid, else the failure reason.
     */
    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidPpsException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-23 check letter only — the PPS number
     * carries no embedded date, so a middle-of-the-road checksum-only match in
     * `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Ordinary eight-character PPS subset; no suffix or allocation-era promise.
     * DG TAXUD FS-TIN v7.00 Table 21 and DSP PPS range extension (docs/reference/ie.md#ie-pps-provenance).
     * The number encodes no date; now is accepted and ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 7; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }

        return new static($body.IrishReferenceCheck::letter($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function body(): string
    {
        return substr($this->value(), 0, 7);
    }

    public function checkLetter(): string
    {
        return $this->value()[7];
    }

    /** Position nine, including the legacy W where supplied. */
    public function extensionLetter(): ?string
    {
        return $this->value()[8] ?? null;
    }

    /**
     * Canonical form: the compacted eight/nine characters.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(PpsFormat $format = PpsFormat::Raw): string
    {
        return match ($format) {
            PpsFormat::Raw => $this->value,
            PpsFormat::Masked => Mask::window($this->value, 0, 7),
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

    /** Try the same text only for an independently confirmed sole-trader VAT record. */
    public function toSoleTraderVat(): ?Vat
    {
        return Vat::tryParse($this->value);
    }
}
