<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CY;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchFaceted;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Cypriot VAT number (Αριθμός Εγγραφής Φ.Π.Α.) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `CY…` to. The number is eight digits
 * followed by an uppercase Latin check **letter** (`CY00112233T`).
 *
 * Enforced (docs/reference/cy.md#cy-vat-provenance): eight digits plus a letter, total nine characters.
 * The exact VAT format is CORROBORATED by foreign official tables; the OECD
 * Cyprus sheet names the TIN and does not prove numerical VAT/TIN identity.
 * BMF's VAT table permits a final letter or digit, while the CfR guide specifies
 * a letter; no issued digit-ending VAT counterexample is established.
 *
 * The check-letter algorithm is [CORROBORATED:cy-vat-check-letter]: odd-position
 * digits use the map `0→1, 1→0, 2→5, 3→7, 4→9, 5→13, 6→15, 7→17, 8→19, 9→21`,
 * even positions are unchanged, and the sum mod 26 selects A-Z. DG TAXUD's
 * FS-TIN publishes this TIN arithmetic; its competent VAT applicability remains
 * unresolved. The dependent implementation lineage counts as one witness,
 * alongside bounded recorded VAT observations, not four independent proofs.
 *
 * No "cannot start with 12" rule is imposed: no competent VAT restriction was
 * obtained, so the parser retains this permissive acceptance (docs/development/architecture.md#vat-and-online-verification).
 * Eight recorded 6-led examples satisfied the same calculation on 2026-07-14;
 * that is finite corroboration, not proof of every TFA number or its formation.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `CY`
 * prefix; all are normalized away.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * **No `Kind::Tax`.** The library does not declare this facet. Separate Tax
 * and VAT registration procedures do not prove different numerical identifiers;
 * the exact VAT/TIN relationship remains an issuer-evidence gap.
 *
 * **`Kind::Person` is a per-value possibility, not a fact.** The current
 * BranchFaceted policy uses the TIN sheet's individual leading-digit condition
 * 0/6/9, whose application to VAT depends on the unresolved attachment. This
 * retains the existing [UNSOURCED:cy-vat-person-possibility] mapping without
 * claiming that either holder inclusion or exclusion is issuer-verified.
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:cy-vat-tin-attachment] the TIN's check letter is applied to the VAT number;
 *  - [UNSOURCED:cy-vat-no-12-rule] a number beginning 12 is accepted.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * identity-card number (`cy-identity-card-number`) and the social-insurance number
 * (`cy-social-insurance-number`), eight-digit upload fields without an obtained
 * issuer control rule, refused here as `InvalidLength`.
 *
 * Rules, sources and grades: docs/reference/cy.md#cy-vat-provenance
 *
 * @link https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf European Commission, DG TAXUD — ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification…
 * @link https://www.businessincyprus.gov.cy/doing-business-in-cyprus/start-your-business/registering-for-income-tax-and-value-added-tax/ Point of Single Contact Cyprus (businessincyprus.gov.cy), Mi… — Registering for income tax and value added tax (VAT)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/cyprus-tin.pdf OECD (jurisdiction-supplied by Cyprus) — Jurisdiction's name: Cyprus - Information on Tax Identification Numbers, Date 28 April 202…
 * @link https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en European Commission, DG TAXUD - European TIN Portal — TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Cyprus (CY), Version 23/11/2023 (file TIN…
 */
#[NumberType(
    iso: Iso::CY,
    kind: Kind::Vat,
    name: 'Cypriot VAT',
    localName: 'Αριθμός Εγγραφής Φ.Π.Α.',
    abbreviation: 'ΦΠΑ',
    additionalKinds: [Kind::Person],
)]
final readonly class Vat implements BranchFaceted, Detectable, Fakeable, NationalVatNumber, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /**
     * Transform applied to each odd-position (1st/3rd/5th/7th) digit, indexed by
     * digit value (docs/reference/cy.md#cy-vat-provenance).
     *
     * @var list<int<0, 21>>
     */
    private const ODD_TRANSFORM = [1, 0, 5, 7, 9, 13, 15, 17, 19, 21];

    /**
     * The check-letter alphabet, indexed directly by `Σ mod 26`.
     *
     * This replaces `chr(ord('A') + $sum % 26)`. PHP 8.5 narrows `chr()`'s
     * parameter to `int<0, 255>`, and static analysis cannot prove the sum is
     * non-negative through an array lookup whose index is a cast string digit —
     * so PHPStan max failed on 8.5 while passing on 8.3 and 8.4. Indexing an
     * explicit alphabet states the intent directly and removes the arithmetic
     * that had to be proven in-range at all.
     */
    private const CHECK_LETTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public string $value;

    /**
     * Whether the leading digit is one an individual's TIC **can** carry.
     *
     * The TIN sheet gives 0/6/9 as a necessary individual condition. Applying
     * that condition to VAT is existing library policy, not proof of a holder
     * class: numerical VAT/TIN attachment is unresolved (docs/reference/cy.md#cy-vat-provenance). A leading 6
     * also cannot prove an individual, since the recorded TFA TIN notice gives
     * that leading digit to new TINs irrespective of holder class.
     */
    public bool $mayBeNaturalPerson;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'CY')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The
            // alphabet is eight digits plus a check letter; empty or anything else is
            // InvalidFormat, a wrong-length in-alphabet value is InvalidLength, and the
            // eight-leading-digits structure stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9A-Z]/', $normalized) === 1) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }
            // The first eight characters must be digits (the ninth is the check letter).
            $body = substr($normalized, 0, -1);
            if (! ctype_digit($body)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ($normalized[8] !== self::checkLetter($body)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->mayBeNaturalPerson = in_array($normalized[0], ['0', '6', '9'], true);
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level facets (Registry and detection, Registry and detection). Person means a possibility, not
     * proven individual ownership. The TIN-derived 0/6/9 mapping and absence of
     * Tax retain existing behavior; neither resolves exact VAT/TIN identity.
     * That applicability remains an evidence gap in cy.vat and the declared
     * UNSOURCED person-possibility residual.
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        return $this->mayBeNaturalPerson
            ? [Kind::Vat, Kind::Person]
            : [Kind::Vat];
    }

    /** Complete the eight-digit body with the unique letter accepted by the local parser. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $body = sprintf('%08d', Fake::rng($seed)->nextInt(0, 99_999_999));

        return new static($body.self::checkLetter($body));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidVatException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with `CY` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'CY')) {
                throw InvalidVatException::invalidFormat($number);
            }

            return new self($normalized);
        } catch (InvalidVatException $e) {
            throw $e->forInput($number);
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
        } catch (InvalidVatException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-26 check letter only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the eight digits plus the check letter.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Cypriot country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'CY';
    }

    /**
     * VIES existence-check input: the digits plus check letter (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 8),
            VatFormat::Separated => 'CY'.$this->value,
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
     * The check letter over the eight leading digits: odd-position digits (0-based
     * even indices 0,2,4,6) are mapped through {@see ODD_TRANSFORM}, the others are
     * summed as-is, and `Σ mod 26` indexes `A…Z` (docs/reference/cy.md#cy-vat-provenance).
     */
    private static function checkLetter(#[\SensitiveParameter] string $body): string
    {
        $sum = 0;
        foreach (str_split($body) as $position => $character) {
            $digit = (int) $character;
            $sum += $position % 2 === 0 ? self::ODD_TRANSFORM[$digit] : $digit;
        }

        return self::CHECK_LETTERS[$sum % 26];
    }
}
