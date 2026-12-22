<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FR;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\FR\Internal\VatFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;

use function Stdnum\Support\modDecimalString;

use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * French VAT number (n° TVA — numéro de TVA intracommunautaire) value object.
 *
 * Use this validator directly or through the {@see \Stdnum\EU\Vat} dispatcher.
 * The national value has a two-character key (`[0-9A-Z]{2}`) and a nine-digit body.
 *
 * For a two-digit key, the parser verifies `key == (body × 100 + 12) mod 97`,
 * even when the body starts with `000` [CORROBORATED:fr-vat-numeric-key].
 * The inspected DGFiP and EU texts did not supply the formula. Every numeric-key
 * row in the DGFiP exports of 2026-07-21 and 2026-10-25 satisfies it
 * (docs/reference/fr.md#fr-tva-provenance).
 *
 * The numeric branch does not require Luhn [UNSOURCED:fr-vat-siren-luhn-removed].
 * On 21 July 2026, DGFiP listed `61050377419` as active and VIES confirmed its
 * registration. Its key is correct, yet the body fails INSEE’s SIREN check.
 * Earlier implementations, including python-stdnum and stdnum-js, rejected it.
 * Agreement between related implementations cannot establish a VAT rule.
 * See docs/reference/fr.md#fr-vat-key-width-and-siren-luhn.
 *
 * For a key containing a letter, the parser skips key verification
 * [UNSOURCED:fr-vat-alphanumeric-key]. It checks the body with Luhn unless it
 * starts with `000`. In that case the parser checks structure alone
 * [UNSOURCED:fr-vat-monaco-000]. The prefix alone cannot establish jurisdiction
 * or SIREN assignment. All 120,247 bodies with a letter in the key passed Luhn
 * in the 2026-07-21 DGFiP export. This observation does not establish a universal
 * Luhn requirement for VAT numbers.
 *
 * The material reviewed supplied no issuer equation for keys containing letters.
 * Enforcing a reverse-engineered rule could reject valid numbers. The parser
 * accepts `I` and `O` too. As a result, incorrect keys can pass. VIES can report
 * intra-EU registration of a complete number at the time of the check. It cannot
 * establish a key equation (docs/development/architecture.md#vat-and-online-verification).
 *
 * BOFiP's illustrated `FR + 31 + 734820078` model differs from the numeric
 * equation's result `28`. Its intended checksum validity is unresolved: the
 * layout context does not declare it fictional or establish an issued-number
 * false rejection. It is recorded as a documentary discrepancy in fr.vat.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `FR`
 * prefix. After removing separators and converting letters to uppercase, the
 * parser strips `FR` only from a 13-character value. The first two characters
 * of an 11-character value are the key, even when they are `FR`. BOFiP calls
 * the key a *"clé informatique alpha-numérique"*. The DGFiP export of 21 July
 * 2026 included `FR218718708` with the key `FR`.
 *
 * Rules, sources and grades: docs/reference/fr.md#fr-tva-provenance
 *
 * @link https://www.impots.gouv.fr/professionnel/les-numeros-didentification Direction générale des Finances publiques (impots.gouv.fr) — Les numéros d'identification — Le numéro de TVA intracommunautaire
 * @link https://bofip.impots.gouv.fr/bofip/1149-PGP.html/identifiant=BOI-TVA-DECLA-20-10-20-20220216 DGFiP, BOFiP I.B §120 — VAT identification model; unresolved numeric-key discrepancy (docs/reference/fr.md#fr-tva-provenance)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/france-tin.pdf OECD (jurisdiction-supplied) — France - Information on Tax Identification Numbers
 * @link https://www.ameli.fr/assure/droits-demarches/principes/numero-securite-sociale Caisse nationale de l'Assurance Maladie (ameli.fr) — Le numéro de sécurité sociale
 */
#[NumberType(
    iso: Iso::FR,
    kind: Kind::Vat,
    name: 'French VAT',
    localName: 'numéro de TVA intracommunautaire',
    abbreviation: 'n° TVA',
    additionalKinds: [Kind::Company],
)]
final readonly class Vat implements BranchCorroborated, Detectable, Fakeable, NationalVatNumber, Formattable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    /** The two-character check key. */
    public string $key;

    /** The nine-digit VAT body. Use toSiren() for standalone SIREN validation. */
    public string $siren;

    /**
     * The corroboration dimensions the branch that accepted this value actually
     * validated — branch-level, refining the static {@see corroboration()}
     * (docs/development/architecture.md#registry-and-detection).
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

            // Strip only the outer prefix. The eleven national characters
            // comprise a two-character key and a nine-digit body. Stripping FR
            // again would remove the key from the observed value FR218718708.
            if (strlen($normalized) === 13 && str_starts_with($normalized, 'FR')) {
                $normalized = substr($normalized, 2);
            }

            // Check the alphabet before length, then require digits throughout
            // the body (docs/development/architecture.md#validation-and-typed-failures).
            if ($normalized === '' || preg_match('/[^0-9A-Z]/', $normalized) === 1) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 11) {
                throw InvalidVatException::invalidLength($normalized);
            }

            $key = substr($normalized, 0, 2);
            $siren = substr($normalized, 2);
            if (! ctype_digit($siren)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            // Numeric key: the mod-97 formula [CORROBORATED:fr-vat-numeric-key]. No
            // competent formation equation was obtained (docs/reference/fr.md#fr-tva-provenance), but it holds for
            // every numeric-key row of
            // the DGFiP active population — 4,702,460 in the 2026-07-21 export and
            // 4,727,540 in the 2026-10-25 export — with no exception.
            // The mod-97 is folded over the 11-digit string (not an (int) cast, which
            // would overflow a 32-bit int — see Support\modDecimalString).
            $numericKey = ctype_digit($key);
            if ($numericKey && (int) $key !== modDecimalString($siren.'12', 97)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            // The 21 July 2026 export was reported to contain 8,486 rows with
            // VAT bodies starting with 000. For such bodies with a letter in the
            // key, the parser skips both checks (docs/reference/fr.md#fr-tva-provenance).
            if (! $numericKey && ! str_starts_with($siren, '000') && ! Luhn::isValid($siren)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            // Credit a checksum in detect() only if mod 97 or Luhn ran.
            $checksumCleared = $numericKey || ! str_starts_with($siren, '000');

            $this->value = $normalized;
            $this->key = $key;
            $this->siren = $siren;
            $this->branchCorroborations = $checksumCleared ? [Corroboration::Checksum] : [];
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
     * National-only parse for the EU dispatcher (no prefix strip).
     *
     * The dispatcher has already removed the outer `FR`. An eleven-character
     * national value can have `FR` as its key, as in `FR218718708`. Reject a
     * remaining `FR` prefix on an input of any other length.
     * See docs/development/architecture.md#vat-and-online-verification.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (strlen($normalized) !== 11 && str_starts_with($normalized, 'FR')) {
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
     * Corroboration surface (maximal): the checksum.
     * See docs/development/architecture.md#registry-and-detection. The per-value
     * {@see corroborations()} refines this to `[]` for the one structure-only
     * branch (a VAT body starting with `000` and a key containing a letter).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Return `[Checksum]` when the body passed Luhn or the numeric key passed
     * mod 97. Return `[]` for a VAT body starting with `000` and a key containing
     * a letter, so `detect()` credits only checks the parser performed.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /** Return null if the body starts with `000` or fails standalone SIREN validation. */
    public function toSiren(): ?Siren
    {
        return str_starts_with($this->siren, '000') ? null : Siren::tryParse($this->siren);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Construct a body passing the SIREN check and its CORROBORATED numeric VAT key.
     * The first digit of the generated body is 1–9. The generator ignores `$now`.
     * Assignment, registration, reservation and non-issuance are not guaranteed.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(VatFaker::build(Fake::rng($seed)));
    }

    /**
     * The canonical form has eleven characters and no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: France's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'FR';
    }

    /**
     * VIES existence-check input: the 11-character number (identical to the
     * value).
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
            VatFormat::Separated => sprintf(
                '%s %s %s %s',
                $this->key,
                substr($this->siren, 0, 3),
                substr($this->siren, 3, 3),
                substr($this->siren, 6, 3),
            ),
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
