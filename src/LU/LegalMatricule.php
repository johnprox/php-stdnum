<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LU;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\LU\Internal\LegalMatriculeFaker;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Luxembourg legal-person matricule value object — the 11-digit national
 * identification number of a legal person (company), which also serves as its tax
 * identification number (NIF).
 *
 * Eleven digits `AAAA FF NNNN C` (Règlement grand-ducal du 21 décembre 1987, Art.
 * 1er, as replaced by the RGD of 16 March 1994): a four-digit **year of
 * constitution** (`0000` when unknown, e.g. a foreign entity), a two-digit
 * **legal-form code** in `20..99`, a four-digit **sequence** distinguishing entities
 * constituted the same year, and a single **mod-11 check digit** over the first ten
 * digits with weights `5,4,3,2,7,6,5,4,3,2`.
 *
 * Luxembourg publishes **two** check series for this identifier, and the difference
 * between them is the legal form:
 *
 *   - **ordinary** — `11 − r`, remainder 1 never assigned (*"les numéros engendrant
 *     … un reste de 1 ne sont pas attribués"*). Every legal form.
 *   - **second** — `12 − r`, remainder 2 never assigned, *"lorsque la limite
 *     supérieure pour le numéro d'ordre est atteinte"*: when a year's `0001..9999`
 *     sequence is exhausted it is reissued under a different check digit. Published
 *     by the **Arrêté ministériel du 30 mars 2022**, whose title names its scope —
 *     *"les numéros d'identification à attribuer aux sociétés à responsabilité
 *     limitée"* — so it applies to **legal form 24 only**. No equivalent
 *     order exists for any other form (exhaustive Legilux SPARQL search).
 *
 * A check digit matching neither series is **not** treated as invalid. Art. 1(3)
 * lets the Centre Informatique de l'État allocate *"un numéro d'après des critères
 * alternatifs qu'il détermine et qui sont à approuver par le Ministre"* — approval,
 * not publication. Such criteria have been published once, by the 2022 order above
 * (the second series); the rest have not, and the government's own e-invoicing
 * roster carries two live matricules that satisfy neither series. Those values are
 * accepted with {@see $series} =
 * `Unverified` and **no** checksum corroboration, so the missing evidence is
 * reported rather than converted into a false rejection (docs/reference/lu.md#lu-legal-matricule-check-series).
 * The residual false-positive cost is recorded in `Registry\Provenance`.
 *
 * This is **distinct from** the 13-digit natural-person matricule
 * ({@see Matricule}). Both 11- and 13-digit forms exist; the historical *natural*-
 * person matricule is also 11 digits (`AAAA MM JJ XX C`) and shares this checksum
 * kernel — including a second series of its own, `12 − r`, under the RGD of 16 March
 * 1994 — so the two 11-digit schemes are told apart **only** by positions
 * 5–6: a **legal** person carries a legal-form code `20..99` there, a natural person
 * a birth month `01..12` (or `00`). A `01..12`/`00` legal-form field is therefore
 * rejected as `InvalidComponent` — it is the natural-person form, not a legal person.
 *
 * The matricule **is** the company tax number, so it registers under both
 * {@see Kind::Company} and {@see Kind::Tax} (impotsdirects.public.lu: *"ce
 * « matricule » peut également servir de numéro d'identification fiscale (NIF)"*; the
 * OECD LU TIN sheet: *"The tax file number corresponds to the national
 * identifier."*). It carries **no birth date** (the year is a constitution year, not
 * a person's birth), so there is no date/future-date rule and no `SemanticExtractor`.
 * Input may carry whitespace and `-` separators; both are stripped. Provenance:
 * lu.legal_matricule, Legal-entity matricule check series. Accepting a matricule whose check digit matches no published series is [UNSOURCED:lu-legalmatricule-unverified-series]: Art. 1(3) allows alternative criteria that need not be published (only the 2022 order's have been), and the government roster proves the class is live, but nothing decides membership offline.
 *
 * Rules, sources and grades: docs/reference/lu.md#lu-legal-matricule-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/luxembourg-tin.pdf OECD (jurisdiction-supplied by Luxembourg) — Luxembourg — Information on Tax Identification Numbers
 * @link https://impotsdirects.public.lu/fr/az/n/num__ro_dossier.html Administration des contributions directes (ACD), Luxembourg — Numéro de dossier - Matricule - NIF ou TIN
 * @link https://ccss.public.lu/dam-assets/seculine/ccss-structure-numero-identite-FR.pdf Centre commun de la sécurité sociale (CCSS), Luxembourg — Structure du numéro d'identité (« matricule »), 'Personnes morales - structure 1'
 * @link https://data.legilux.public.lu/eli/etat/leg/rgd/1987/12/21/n1/consolide/20131207/fr/html RGD 21 December 1987, Art1(2), as replaced16 March1994 — ordinary legal-person formation
 * @link https://data.public.lu/fr/datasets/codes-des-formes-juridiques-tels-quutilises-dans-les-matricules-de-personnes-morales/ CTIE — legal-form codes used in legal-person matricules
 * @link https://guichet.public.lu/fr/entreprises/creation-developpement/obligations-fiscales-sociales/impots/inscription-tva.html Guichet.lu (Luxembourg government portal), on behalf of the… — Inscription à la TVA
 */
#[NumberType(
    iso: Iso::LU,
    kind: Kind::Company,
    name: 'legal-person matricule',
    localName: 'matricule d\'une personne morale',
    abbreviation: 'matricule',
    additionalKinds: [Kind::Tax],
)]
final readonly class LegalMatricule implements SemanticExtractor, BranchCorroborated, Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Mod-11 weights over the first ten digits (RGD 21 déc 1987, Art. 1er). */
    private const WEIGHTS = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2];

    /**
     * Legal-form code of the *société à responsabilité limitée* — the only class
     * for which a second check-digit series is published (AM 30 mars 2022; CTIE
     * legal-form list, code 24 = "Société à responsabilité limitée").
     */
    private const SARL_LEGAL_FORM = 24;

    public string $value;

    /**
     * Which published check-digit series this matricule satisfies — or
     * {@see LegalMatriculeSeries::Unverified} when none does.
     */
    public LegalMatriculeSeries $series;

    /** @var list<Corroboration> */
    private array $branchCorroborations;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidLegalMatriculeException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidLegalMatriculeException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 11) {
                throw InvalidLegalMatriculeException::invalidLength($normalized);
            }

            // Positions 5-6 are the legal-form code (20..99). This is the only thing
            // distinguishing a legal-person matricule from the historical natural-person
            // 11-digit form (which carries a birth month 01..12/00 there and shares the
            // same checksum kernel), so it is enforced before the checksum.
            $legalForm = (int) substr($normalized, 4, 2);
            if ($legalForm < 20 || $legalForm > 99) {
                throw InvalidLegalMatriculeException::invalidComponent($normalized);
            }

            // Positions 7-10 are the sequence number distinguishing legal persons
            // constituted in the same year. The regulation states its range in the
            // same breath as its purpose — Art. 1(2)(c): "un numéro d'ordre à 4
            // chiffres distinguant les personnes morales constituées la même année
            // (0001 à 9999)" — so 0000 is outside the ordinary scheme.
            //
            // Art. 1(3) allows minister-approved ALTERNATIVE criteria, so a 0000
            // assignment under that provision cannot be excluded — but nothing links
            // that class to this shape (both live exceptions carry ordinary non-zero
            // sequences), so 0000 is refused as the plain component error it is
            // (docs/reference/lu.md#lu-legal-matricule-check-series).
            if (substr($normalized, 6, 4) === '0000') {
                throw InvalidLegalMatriculeException::invalidComponent($normalized);
            }

            // Mod-11 over the first ten digits, then match the check digit against every
            // series Luxembourg has published for THIS class of matricule.
            $sum = Weighted::sum($normalized, self::WEIGHTS);
            $remainder = $sum % 11;
            $check = (int) $normalized[10];

            // Ordinary series (RGD 21.12.1987 Art. 1er as replaced 16.03.1994): 11 − r,
            // remainder 1 never assigned.
            $ordinary = $remainder !== 1 && $check === ($remainder === 0 ? 0 : 11 - $remainder);

            // Second series (AM 30.03.2022): 12 − r, remainder 2 never assigned — and
            // ONLY for sociétés à responsabilité limitée, whose legal-form code is 24.
            // The Order specifies this second series for that legal form.
            $second = $legalForm === self::SARL_LEGAL_FORM
                && $remainder !== 2
                && $check === match ($remainder) {
                    0 => 1,
                    1 => 0,
                    default => 12 - $remainder,
                };

            // Neither series matches. This is NOT a definitive invalidity verdict, and
            // saying so would be a false negative: Art. 1(3) lets the Centre
            // Informatique de l'État allocate on alternative criteria subject only to
            // *ministerial approval*, not publication, and the Luxembourg government's
            // own e-invoicing roster carries two such live matricules —
            // `19866100882` (Association luxembourgeoise des groupes sportifs pour
            // cardiaques ASBL) and `19906160447` (Nordstad Aktiv+ ASBL).
            // Rejecting them is the error the reality gate exists to catch, so the
            // value is accepted and the missing evidence is reported instead: `series`
            // says Unverified and the branch corroborates no checksum (docs/reference/lu.md#lu-legal-matricule-check-series).
            $this->series = match (true) {
                $ordinary => LegalMatriculeSeries::Ordinary,
                $second => LegalMatriculeSeries::Second,
                default => LegalMatriculeSeries::Unverified,
            };

            $this->value = $normalized;
            $this->branchCorroborations = $this->series === LegalMatriculeSeries::Unverified
                ? []
                : [Corroboration::Checksum];
        } catch (InvalidLegalMatriculeException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level corroboration (docs/development/architecture.md#registry-and-detection): `[Checksum]` when a published check
     * series confirmed the value, `[]` when none did — so a matricule accepted on
     * structure alone never outranks one whose check digit was actually verified.
     *
     * @return list<Corroboration>
     */
    public function corroborations(): array
    {
        return $this->branchCorroborations;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidLegalMatriculeException) {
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
        } catch (InvalidLegalMatriculeException $e) {
            return $e->reason;
        }
    }

    /**
     * Corroboration surface: the mod-11 check digit only — the number carries no
     * embedded date (the year is a constitution year), so a shallow checksum-only
     * match in `detect()` (docs/development/architecture.md#registry-and-detection).
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Constitution or initial Luxembourg roster year. Zero denotes unknown. */
    public function getEncodedYear(): ?int
    {
        return (int) substr($this->value, 0, 4) ?: null;
    }

    public function getLegalFormCode(): string
    {
        return substr($this->value, 4, 2);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Ordinary-series SARL (legal form24) only. Year is the constitution year,
     * defaulting to the reference civil year; explicit0000 means unknown.
     */
    public static function fake(?int $year = null, ?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return LegalMatriculeFaker::build($year, $seed, $now);
    }

    /**
     * Canonical form: the fixed 11 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(LegalMatriculeFormat $format = LegalMatriculeFormat::Raw): string
    {
        return match ($format) {
            LegalMatriculeFormat::Raw => $this->value,
            LegalMatriculeFormat::Masked => Mask::window($this->value, 6, 4),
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
