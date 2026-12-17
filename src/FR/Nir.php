<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FR;

use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\FR\Internal\NirFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\Mod97Complement;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * French NIR (numéro d'inscription au répertoire — the *numéro de sécurité
 * sociale*, also called the INSEE number) value object.
 *
 * Fifteen characters: `S YY MM DD CCC OOO KK` — sex (1 = male, 2 = female per
 * INSEE), year and month of birth (2+2), department (2) and commune (3) of
 * birth, an order number (3), and a 2-digit check key = `97 − (body mod 97)`
 * over the leading 13. The Corsican departments `2A`/`2B` are the only non-digit
 * field; they substitute to `19`/`18` before the mod-97.
 *
 * **Person only** — the French tax number (the *numéro fiscal* / SPI) is a
 * separate number, so unlike the ES/NL/BE/SE personal IDs the NIR is not
 * dual-faceted (docs/development/architecture.md#privacy-and-disclosure).
 *
 * **Scope — the RNIPP NIR, not the NIA.** A leading `7`/`8` value is the
 * *numéro d'identification d'attente* (NIA) — the provisional waiting number
 * Cnav/SANDIA assign to persons born abroad before their definitive NIR. It is a
 * **distinct, real identifier** sharing this structure and check key, so it is a
 * declared **coverage gap** ({@see \Stdnum\Registry\UnsupportedIdentifiers}), not
 * merely an invalid NIR (out-of-scope ≠ invalid, Validation and typed failures) — refused here because
 * this class models the RNIPP NIR (sex digit `1`/`2`) only.
 *
 * The NIR encodes no century and admits administrative non-calendar month codes,
 * so its "date" does not resolve to a strict calendar date; **no calendar or
 * future-date rule is applied** — enforcing one would false-negative legitimate
 * numbers (docs/reference/fr.md#fr-nir-provenance). Input may carry spaces and dots.
 *
 * Also declared, not validated: the DGFiP's 13-digit numéro fiscal
 * (`fr-numero-fiscal`) and the DSN's numéro technique temporaire (`fr-ntt`);
 * neither has a shape that tells it from a malformed NIR.
 *
 * Rules, sources and grades: docs/reference/fr.md#fr-nir-provenance
 *
 * @link https://xml.insee.fr/schema/nir.html INSEE NIR schema, sections3.1 and4.1
 * @link https://www.insee.fr/fr/information/6665188 INSEE RNIPP formation and Coulommiers77131
 * @link https://www.amue.fr/fileadmin/amue/ressources-humaines/veille-reglementaire/2023/JANV/3.pdf DGFiP January2023 Annexe2: ordinary NIR order001..999
 * @link https://www.ameli.fr/assure/droits-demarches/principes/numero-securite-sociale Caisse nationale de l'Assurance Maladie (ameli.fr) — Le numéro de sécurité sociale
 * @link https://www.insee.fr/fr/metadonnees/definition/c1409 Institut national de la statistique et des études économique… — Définition — Numéro d'inscription au répertoire (NIR), last updated 21/05/2019
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/france-tin.pdf OECD (jurisdiction-supplied) — France - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country profile: France (FR), version 07/09/2015 — file TIN_-_country_sheet_FR_en.pdf…
 * @link https://www.impots.gouv.fr/professionnel/les-numeros-didentification Direction générale des Finances publiques (impots.gouv.fr) — Les numéros d'identification — Le numéro de TVA intracommunautaire
 */
#[NumberType(
    iso: Iso::FR,
    kind: Kind::Person,
    name: 'NIR',
    localName: "Numéro d'inscription au répertoire (n° de sécurité sociale)",
    abbreviation: 'NIR',
)]
final readonly class Nir implements EncodesSex, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidNirException::inputTooLarge($value);
            }

            $normalized = strtoupper(preg_replace('/[\s.]+/', '', $value) ?? $value);

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. Every NIR
            // field is digits except the Corsican department 2A/2B, so the alphabet is
            // digits plus A/B; empty or anything else is InvalidFormat, a wrong-length
            // in-alphabet value is InvalidLength, and the field structure stays
            // InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9AB]/', $normalized) === 1) {
                throw InvalidNirException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 15) {
                throw InvalidNirException::invalidLength($normalized);
            }

            // Every field is digits except the department (positions 5-6), which may
            // be a Corsican 2A / 2B.
            $department = substr($normalized, 5, 2);
            if (! ctype_digit(substr($normalized, 0, 5)) || ! ctype_digit(substr($normalized, 7))) {
                throw InvalidNirException::invalidFormat($normalized);
            }
            if (! ctype_digit($department) && $department !== '2A' && $department !== '2B') {
                throw InvalidNirException::invalidFormat($normalized);
            }

            // INSEE fixes the sex digit (position 1) to 1 (male) or 2 (female); no
            // other value is assignable for the RNIPP NIR (docs/reference/fr.md#fr-nir-provenance). A leading 7 (men)
            // or 8 (women) is the provisional NIA — a distinct, real identifier
            // (Cnav/SANDIA, pending the definitive NIR), declared as a coverage gap
            // ({@see \Stdnum\Registry\UnsupportedIdentifiers}, Validation and typed failures), not this
            // RNIPP NIR. A leading 3/4 is out of scope (uncited: a 1941 colonial-era
            // origin is attested only by Wikipedia, which lists 3/4 among today's
            // "en cours d'immatriculation" provisional markers — no primary INSEE/Cnav
            // source located either way; treated as non-RNIPP-NIR).
            if ($normalized[0] !== '1' && $normalized[0] !== '2') {
                throw InvalidNirException::invalidComponent($normalized);
            }

            // Corsica letter -> numeric substitution before the mod-97.
            $body = substr($normalized, 0, 13);
            if ($department === '2A') {
                $body = substr($body, 0, 5).'19'.substr($body, 7);
            } elseif ($department === '2B') {
                $body = substr($body, 0, 5).'18'.substr($body, 7);
            }

            // 32-bit-safe: fold the mod over the 13-digit string rather than casting.
            if ((int) substr($normalized, 13, 2) !== Mod97Complement::of($body)) {
                throw InvalidNirException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidNirException $e) {
            throw $e->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    /**
     * Ordinary Coulommiers NIR with a year/month projection of a civil date in
     * 1900-2099. No day, century, age or allocation can be inferred from it.
     */
    public static function fake(?\DateTimeImmutable $birthDate = null, ?string $sex = null, ?int $seed = null, ?\DateTimeImmutable $now = null): static
    {
        return NirFaker::build($birthDate, $sex, $seed, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNirException) {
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
        } catch (InvalidNirException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-97 check digits only. The embedded date is
     * not validated (no century, admits administrative codes — fr.nir), so it
     * is not corroboration; a shallow (checksum-depth) match in `detect()`.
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

    /** YYMM including administrative month codes. */
    public function getDateCode(): string
    {
        return substr($this->value(), 1, 4);
    }

    /** All five place positions, including any Corsican letter. */
    public function getBirthplaceCode(): string
    {
        return substr($this->value(), 5, 5);
    }

    public function getSex(): EncodedSex
    {
        return $this->value()[0] === '1' ? EncodedSex::Male : EncodedSex::Female;
    }

    /**
     * Canonical form: the fixed 15 characters, no separators .
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * Presentation residual: `Separated` groups the département/commune with the
     * metropolitan 2+3 split (`… 97 101 …`). An overseas département code is three
     * digits (971–976, 984, 986–989), so its natural split is 3+2 — the fixed
     * grouping here does not special-case it. Cosmetic only: `value()`/`compact()`
     * and validity are unaffected, and no primary source fixes the overseas display
     * convention, so it is documented rather than guessed at.
     */
    public function format(NirFormat $format = NirFormat::Raw): string
    {
        return match ($format) {
            NirFormat::Raw => $this->value,
            NirFormat::Masked => Mask::window($this->value, 1, 12),
            NirFormat::Separated => sprintf(
                '%s %s %s %s %s %s %s',
                substr($this->value, 0, 1),
                substr($this->value, 1, 2),
                substr($this->value, 3, 2),
                substr($this->value, 5, 2),
                substr($this->value, 7, 3),
                substr($this->value, 10, 3),
                substr($this->value, 13, 2),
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
