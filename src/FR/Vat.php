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
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `FR…` to. The number is a two-character
 * key followed by the nine-digit SIREN (11 characters).
 *
 * Enforced:
 *   - structure: a 2-character key (`[0-9A-Z]`) + a 9-digit SIREN;
 *   - for an **all-numeric** key, the formula `key == (SIREN·100 + 12) mod 97`
 *     [CORROBORATED:fr-vat-numeric-key]: no competent formation equation was
 *     obtained from the inspected DGFiP/EU texts. Every numeric-key row in the
 *     dated DGFiP exports of 2026-07-21 and 2026-10-25 satisfies it (docs/reference/fr.md#fr-tva-provenance);
 *   - on the **alphanumeric**-key branch only, the SIREN's Luhn check — except for
 *     the `000`-prefixed pseudo-SIRENs issued to Monaco businesses, which are valid
 *     n° TVA but not Luhn-valid SIRENs [UNSOURCED:fr-vat-monaco-000].
 *
 * The SIREN's Luhn check is deliberately **not** a necessary condition on the
 * numeric-key branch (docs/reference/fr.md#fr-vat-key-width-and-siren-luhn) [UNSOURCED:fr-vat-siren-luhn-removed]. It is INSEE's rule for the SIREN, not DGFiP's rule
 * for the VAT number, and reality falsifies it as a VAT validity condition:
 * `61050377419` is DGFiP-active and VIES-VALID with a correct mod-97 key over a
 * SIREN that fails Luhn. python-stdnum and stdnum-js reject it too — perfect
 * three-way agreement on a value the issuing authority publishes as active, which
 * is what a rule copied across a shared lineage looks like. On the alphanumeric
 * branch no competent key equation was obtained, so Luhn remains the body check.
 * None of the 120,247 alpha-key rows in the 2026-07-21 DGFiP export fails it.
 * That finite corroboration does not establish that INSEE's SIREN rule is a
 * necessary VAT condition for every alphanumeric key; the applicability gap
 * remains explicit in fr.vat, French VAT keys and SIREN arithmetic.
 *
 * Deferred to VIES ([UNSOURCED:fr-vat-alphanumeric-key], Vat and online verification): the **alphanumeric** (new-style) key
 * algorithm. Neither competent issuer key computation was obtained (the numeric
 * one has the population corroboration above); for the letter key, libraries carry a
 * reverse-engineered version. Rather
 * than risk a false negative on a valid new-style number, an alphanumeric key is
 * accepted on structure + SIREN Luhn alone; registration/existence is left to
 * VIES, which does not establish the missing formation equation.
 * For the same reason the `I`/`O` key-letter exclusion (unsourced) is not
 * enforced. Both are documented false-positive exposures (docs/reference/fr.md#fr-tva-provenance).
 *
 * BOFiP's illustrated `FR + 31 + 734820078` model differs from the numeric
 * equation's result `28`. Its intended checksum validity is unresolved: the
 * layout context does not declare it fictional or establish an issued-number
 * false rejection. It is recorded as a documentary discrepancy in fr.vat.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `FR`
 * prefix; all are stripped/upper-cased to the canonical 11-character form. The
 * prefix is resolved by **width**, not by a duplicate-prefix ban: 13 characters
 * are one outer `FR` + an 11-character national body, and an 11-character value is
 * the national body itself — whose key may legitimately BE `FR` (`FR218718708`, a
 * live DGFiP registration; BOFiP calls the key a *"clé informatique
 * alpha-numérique"*, so `FR` is a lawful key and cannot be reserved as an
 * impossible duplicate).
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

    /** The nine-digit SIREN embedded in the number. */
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

            // Parse by structural WIDTH, not by a categorical duplicate-prefix ban.
            // A full VAT is 13 characters: one outer `FR` + an 11-character national
            // body. The national body is key(2) + SIREN(9) — and the key may itself be
            // the two letters `FR`, which is why an 11-character value is never
            // prefix-stripped. `FR218718708` is a live DGFiP registration whose key IS
            // `FR`; a strip-then-ban parse reads its key as a doubled country prefix
            // and rejects an active holder.
            if (strlen($normalized) === 13 && str_starts_with($normalized, 'FR')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The VAT
            // body is an alphanumeric key(2) + a 9-digit SIREN, so the alphabet is
            // digits plus A-Z; empty or anything else is InvalidFormat, a wrong-length
            // in-alphabet value is InvalidLength, and the key/SIREN split stays
            // InvalidFormat.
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

            // The SIREN's own Luhn check is INSEE's rule for the SIREN, not DGFiP's
            // rule for the VAT number, and it is NOT a necessary condition for a VAT
            // whose numeric key clears the relation: `61050377419` is DGFiP-active and
            // VIES-VALID with a correct mod-97 key over a non-Luhn VAT body (all three
            // stdnum implementations rejected it, a shared-lineage rule, not an
            // authority rule). So Luhn only runs on the alphanumeric-key branch, where
            // no competent key equation was obtained. The retained VAT applicability
            // of Luhn is inferred, with finite corroboration: 0 of the 120,247
            // alphanumeric-key rows in that dated active population fail it.
            // 000-prefixed Monaco pseudo-SIRENs (8,486 live rows) are exempt — valid
            // n° TVA, not Luhn-valid SIRENs (docs/reference/fr.md#fr-tva-provenance).
            if (! $numericKey && ! str_starts_with($siren, '000') && ! Luhn::isValid($siren)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            // Branch-level corroboration: a checksum is only *cleared* when a
            // checksum dimension actually ran. It did unless BOTH exemptions
            // apply at once — a 000-prefixed Monaco pseudo-SIREN (Luhn skipped) with an
            // alphanumeric key (the mod-97 key formula skipped, deferred to VIES). In
            // that single case the value is accepted on structure alone, so it
            // corroborates no checksum and must not outrank a value that cleared one.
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
     * A national body is exactly 11 characters, so an 11-character value leading
     * with `FR` is a legitimate `FR` key (the live `FR218718708`), not a doubled
     * prefix — the dispatcher has already removed the one outer `FR`. A *longer*
     * value still leading with `FR` is the doubled prefix `FRFRFR…` and is
     * rejected here, which is the guard the constructor's width rule cannot make
     * on its own (Vat and online verification; one prefix policy, Vat and online verification).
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
     * branch (000-prefixed pseudo-SIREN with an alphanumeric key).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum]` when the SIREN
     * Luhn or the numeric-key mod-97 formula was validated, `[]` for a value
     * accepted on structure alone (a 000-prefixed pseudo-SIREN with an alphanumeric
     * key — both checksum dimensions skipped). This keeps `detect()` from crediting
     * a checksum the accepting branch never ran.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    /** Skip ambiguous pseudo-SIRENs and bodies outside the independent INSEE validator. */
    public function toSiren(): ?Siren
    {
        return str_starts_with($this->siren, '000') ? null : Siren::tryParse($this->siren);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Construct a Luhn-valid SIREN and its CORROBORATED numeric VAT key.
     * The nonzero-leading subset excludes Monaco-shaped bodies; now is ignored.
     * Assignment, registration, reservation and non-issuance are not guaranteed.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(VatFaker::build(Fake::rng($seed)));
    }

    /**
     * Canonical form: the fixed 11 characters, no separators .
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
