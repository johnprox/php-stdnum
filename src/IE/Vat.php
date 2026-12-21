<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IE;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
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
use Stdnum\Support\IrishReferenceCheck;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Irish VAT number (VAT / tax reference number) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `IE…` to. It is eight or nine
 * characters in one of two systems, sharing a mod-23 check *letter* in position 8
 * (index 7):
 *
 *  - **New system:** seven digits followed by one check letter, optionally a
 *    second trailing letter (e.g. `1234567T`, `1497955KA`, `1234567TX`).
 *  - **Old system:** a digit, then a letter or a `+`/`*` symbol in second
 *    position, then five digits and the check letter (e.g. `4F00451E`).
 *
 * ## Check letters and suffixes
 *
 * The check position and the optional suffix are governed by **different**
 * character sets. Revenue's
 * ROS *VIES Notes on Elements* schema notes (`viesnot.pdf`) define the field:
 *
 * > `Tradernumber` | AlphaNumeric, required | **"The VAT registered number of the
 * > Trader. Contains a valid Irish VAT Number."**
 *
 * and its 26/06/2012 change log gives that field's validation expression:
 *
 * > Before: `[0-9]{7,8}[A-Wa-w][TWXtwx ]?` · After:
 * > `[0-9]{7,8}[A-Wa-w][A-ITWXZa-itwxz ]?`
 * > Sample Numbers: Existing Format `1234567T` · New Format `1234567FA`
 *
 * So the **check position** is `[A-W]` — equivalently the 23-letter mod-23 output
 * alphabet, in which `X`/`Y`/`Z` can never result — and the **suffix** is
 * `[A-I, T, W, X, Z]`. `Y` appears in neither, and is rejected on that evidence
 * rather than left unresolved. The ` ` alternative is consumed by normalization.
 *
 * ## The arithmetic, and the part of it nobody publishes
 *
 * DG TAXUD's public *Functional Specifications — TIN Algorithms* v7.00, Table 21
 * (Ireland), publishes the whole computation — `LetterToNumber(C9)` as
 * *"A"=1 … "I"=9*, *"A 'W' or absence of character in position 9 is allocated a
 * numeric value of 0"*, C9 weighted 9, the body digits weighted 8…2, and
 * `0="W", 1="A", … 22="V"` on the mod-23 remainder — and its five worked samples
 * (`1234567T`, `1234567TW`, `1234577W`, `1234577WW`, `1234577IA`) all reproduce
 * here. The check letter and the contributions of A–I and W are SOURCED
 * (docs/reference/ie.md#ie-vat-suffix-alphabet-and-contribution).
 *
 * **What it does not publish is what `T`, `X` and `Z` contribute.** Revenue admits
 * them in the field; DG TAXUD's mapping is defined only on `{A…I, W}`. So for a
 * value whose suffix is one of those three the check letter is **not computable**,
 * and it is accepted on structure alone with **no checksum claimed** — see
 * {@see corroborations()}. Reading a value off the 23-letter *output* alphabet
 * instead (which is what gave a `T` suffix the value 20) is the same category
 * error as validating the suffix against the check alphabet: it answers an input
 * question with an output table. The gap is recorded as
 * [UNSOURCED:ie-vat-suffix-contribution] rather than closed by a guess.
 *
 * The `+`/`*` symbols in second position and old-style check reconstruction are
 * also documented by BMF's official cross-country VAT publication. Both remain
 * CORROBORATED pending a Revenue formation text (docs/reference/ie.md#ie-vat-provenance).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `IE`
 * prefix; all are stripped/upper-cased — the same separator set the `EU\Vat`
 * dispatcher and every other national validator use, so a value validates
 * identically through either path (one policy, Vat and online verification).
 *
 * ## Facets: `Tax` and `Person` (Registry and detection, Registry and detection)
 *
 * The Taxes Consolidation Act 1997, s. 885(1), counts among the "tax reference
 * numbers" of an individual (or of a partnership's precedent partner) "the
 * registration number of that person for the purposes of value-added tax", for the
 * purposes of the Tax Acts and the Capital Gains Tax Acts; Revenue's Notes for
 * Guidance (Finance Act 2025 edition) restate it. So the number is issued to natural
 * persons and serves as a tax reference beyond VAT, and both facets are in the
 * maximal set. For other holders, Revenue eBrief 03/13 counts VAT numbers among the
 * Tax Registration Numbers.
 *
 * Per value ({@see kinds()}): eBrief 03/13 gives the numbers of non-individual cases
 * registered from 2013 — limited companies, trusts, partnerships, unincorporated
 * bodies — the second letter `H`, so a ninth-letter-`H` value never reports
 * `Person`. Every other value does, as a possibility: a sole trader's VAT number can
 * match PPSN syntax ({@see Pps}), and a company registered before 2013 can have the same
 * seven-digits-plus-letter surface, so nothing in the value tells the two apart
 * [UNSOURCED:ie-vat-person-possibility].
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:ie-vat-old-style-check] the old-style check letter over the rebuilt body;
 *  - [CORROBORATED:ie-vat-old-style-symbols] `+` or `*` in position 2 of an old-style number is accepted.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}):
 * Revenue's CHY charitable tax exemption number (`ie-chy-number`), refused here as
 * `InvalidFormat`.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/ie.md#ie-vat-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ireland-tin.pdf OECD (jurisdiction-supplied by Ireland) — Ireland - Information on Tax Identification Numbers
 * @link https://www.revenue.ie/en/starting-a-business/registering-for-tax/what-is-a-tax-registration-number.aspx Revenue Commissioners (Ireland) — What is a Tax Registration Number?
 * @link https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf Revenue Commissioners (Ireland) — Tax and Duty Manual — The VIES Traders Manual, §4.8 Country VAT Number Format
 * @link https://www.irishstatutebook.ie/eli/1997/act/39/section/885/enacted/en/html Oireachtas (Irish Statute Book) — Taxes Consolidation Act 1997, s. 885 (Obligation to show tax reference number on receipts)
 * @link https://www.revenue.ie/en/tax-professionals/documents/notes-for-guidance/tca/part38.pdf Revenue Commissioners (Ireland) — Notes for Guidance, Taxes Consolidation Act 1997, Finance Act 2025 edition, Part 38 (December 2025)
 * @link https://web.archive.org/web/20130127014503/http://www.revenue.ie/en/practitioner/ebrief/2013/no-032013.html Revenue Commissioners (Ireland) — eBrief No. 03/13, Extension of the PPSN and Tax Registration Number range with effect from 1 January 2013 (archived)
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::IE,
    kind: Kind::Vat,
    name: 'Irish VAT',
    localName: 'Value Added Tax number',
    abbreviation: 'VAT',
    additionalKinds: [Kind::Tax, Kind::Person],
)]
final readonly class Vat implements BranchCorroborated, BranchFaceted, Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Characters accepted in second position of an old-style number. */
    private const OLD_POS2 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ+*';

    /**
     * The optional SUFFIX alphabet, verbatim from Revenue's published
     * `[A-ITWXZa-itwxz ]?` — case-folded by the normalizer, and the ` `
     * alternative consumed by it. Distinct from {@see IrishReferenceCheck::ALPHABET},
     * which governs the check position.
     */
    private const SUFFIX_ALPHABET = 'ABCDEFGHITWXZ';

    /**
     * The ninth character Revenue eBrief 03/13 gives the numbers of non-individual
     * cases (limited companies, trusts, partnerships, unincorporated bodies)
     * registered from 2013: such a value is never a natural person's.
     */
    private const NON_INDIVIDUAL_SUFFIX = 'H';

    public string $value;

    /**
     * The dimensions the branch that accepted THIS value actually cleared —
     * empty when the suffix has no published numeric contribution, so no check
     * letter could be computed.
     *
     * @var list<Corroboration>
     */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'IE')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): the leading digit rules out empty and a
            // non-digit lead as InvalidFormat, then length is checked (InvalidLength)
            // before the mid/tail structural checks — so a too-short all-digit value is
            // InvalidLength, not InvalidFormat.
            if (! ctype_digit($normalized[0] ?? '')) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8 && strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }

            $mid = substr($normalized, 2, 5);        // positions 3-7 (index 2..6)
            if (! ctype_digit($mid)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            // TWO ALPHABETS, not one. The check position is Revenue's `[A-Wa-w]`
            // (equivalently: the mod-23 output alphabet), and the optional suffix is
            // Revenue's `[A-ITWXZa-itwxz ]` — a different, narrower set that includes
            // X and Z, which the check position can never hold. Running the suffix
            // through the CHECK alphabet would reject the X and Z Revenue publishes,
            // and admit the J–S/U/V it does not. The ` ` alternative needs no clause
            // here: the normalizer has already stripped whitespace, so a trailing
            // space arrives as the eight-character form.
            $check = $normalized[7];
            $suffix = substr($normalized, 8);        // '' or exactly one character
            if (! str_contains(IrishReferenceCheck::ALPHABET, $check)) {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ($suffix !== '' && ! str_contains(self::SUFFIX_ALPHABET, $suffix)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            $body = substr($normalized, 0, 7);
            if (ctype_digit($body)) {
                // New system: check letter at index 7, optional suffix after. The
                // check letter is only COMPUTABLE when the suffix's numeric
                // contribution is published — `{A…I}` = 1…9 and `{W, absent}` = 0
                // (DG TAXUD FS-TIN Table 21). Revenue permits T, X and Z as well, and
                // no authority states what they contribute, so for those the value is
                // accepted on structure without checksum corroboration.
                $checkLetter = IrishReferenceCheck::trailingValueIsPublished($suffix)
                    ? IrishReferenceCheck::letter($body, $suffix)
                    : null;
            } elseif (str_contains(self::OLD_POS2, $normalized[1])) {
                // Old system is exactly eight characters (Revenue VIES Traders Manual
                // §4.8: "six digits and two letters"). A ninth character — a second
                // trailing letter — belongs only to the new system; an old-style body
                // with an extra letter is a chimera whose ninth position never gets
                // validated, so reject it.
                if (strlen($normalized) !== 8) {
                    throw InvalidVatException::invalidFormat($normalized);
                }
                // Old system: rebuild the seven-digit body as 0 + digits[2..6] + digit[0].
                $checkLetter = IrishReferenceCheck::letter('0'.substr($normalized, 2, 5).$normalized[0], '');
            } else {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ($checkLetter !== null && $check !== $checkLetter) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->branchCorroborations = $checkLetter === null ? [] : [Corroboration::Checksum];
        } catch (InvalidVatException $e) {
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
        } catch (InvalidVatException) {
            return null;
        }
    }

    /**
     * National-only parse for the EU dispatcher (no prefix strip): a bare number
     * still leading with `IE` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'IE')) {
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
     * Corroboration surface: the mod-23 check letter only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the modern eight-character VAT form: seven digits and one
     * mod-23 check letter (docs/reference/ie.md#ie-vat-provenance). No old-style or trailing-suffix generation
     * is exposed. Registration is not established; now is ignored.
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

    /**
     * Canonical form: the compacted eight/nine characters.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Ireland's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'IE';
    }

    /**
     * VIES existence-check input: the national number (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 7),
            VatFormat::Separated => 'IE'.$this->value,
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
     * Per-value corroboration (docs/reference/ie.md#ie-vat-suffix-alphabet-and-contribution). A value whose suffix is `T`, `X` or `Z`
     * was accepted on structure alone — no authority publishes what those letters
     * contribute, so no check letter was computed and none was cleared. Reporting
     * the class-level `Checksum` for it would over-credit the match in `detect()`,
     * the same over-declaration `CZ\Vat`'s leading-6 branch avoids.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /**
     * Per-value facets (docs/development/architecture.md#registry-and-detection): `Vat` and `Tax` for every value, and
     * `Person` unless the ninth character is the `H` Revenue eBrief 03/13 reserves
     * for non-individual cases. Without that letter the value may be a sole trader's
     * or an entity's registered before 2013, so
     * `Person` is a possibility, not a fact [UNSOURCED:ie-vat-person-possibility].
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        if (substr($this->value, 8) === self::NON_INDIVIDUAL_SUFFIX) {
            return [Kind::Vat, Kind::Tax];
        }

        return [Kind::Vat, Kind::Tax, Kind::Person];
    }

    /** Requires independent sole-trader context. Organisations can share this syntax. */
    public function toPpsCandidate(): ?Pps
    {
        return Pps::tryParse($this->value);
    }
}
