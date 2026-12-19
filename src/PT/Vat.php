<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PT;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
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
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Portuguese VAT number (NIF, Número de Identificação Fiscal) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `PT…` to. The NIF is nine digits whose
 * last is a check digit; the first digit is non-zero.
 *
 * The Portuguese NIF is the **universal** personal + tax + VAT number: one number
 * serves as a person's civil tax identifier and, for a business, its VAT number.
 * The registry exposes this class through the Vat, Company, Person and Tax facets.
 *
 * Enforced: the nine-digit non-zero-leading structure — [SOURCED] to Decreto-Lei
 * n.º 14/2013 art. 4(1) for the nine digits and to the first-digit allocations
 * for the non-zero lead (art. 4.º n.º 2, art. 11.º n.º 3 and art. 16.º n.º 2 of
 * that decree; art. 13.º n.º 2 of the RNPC regime annexed to Decreto-Lei
 * n.º 129/98; pt.vat) — and the weighted mod-11 check digit,
 * `(11 - (Σ wᵢ·dᵢ mod 11)) mod 11 mod 10` with weights `9,8,7,6,5,4,3,2` over the
 * first eight digits. The formula remains [CORROBORATED:pt-vat-nif-checkdigit]:
 * BMF's official cross-country VAT publication explicitly states it, but an AT
 * issuing-authority formula has not been obtained. The older Madeira guide is
 * a copy of Portuguese Wikipedia, not a separate witness (docs/reference/pt.md#pt-vat-provenance).
 * The weighted sum is computed through
 * the shared {@see Weighted} primitive; PT keeps its own modulus and check-digit
 * derivation (docs/development/architecture.md#portability-and-shared-primitives).
 *
 * The first digit encodes the NIF category. It is **not** a validation rule here —
 * only the non-zero constraint is enforced, matching the primary source and the
 * oracle, and category-prefix existence is left to VIES — but it does decide the
 * `Kind::Person` facet, on the strength of Decreto-Lei 14/2013 Art. 4.º(2)
 * (*"o primeiro dígito ... pode variar entre os algarismos 1 a 4"* for a pessoa
 * singular). See {@see kinds()}.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `PT`
 * prefix; all are normalized to nine digits.
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:pt-vat-nif-checkdigit] the NIF check digit;
 *  - [UNSOURCED:pt-vat-no-category-whitelist] no category whitelist is applied.
 *
 * {@see CitizenCard} validates the independent Cartão de Cidadão document number.
 * This VAT parser retains its own historical neighbour classification and input
 * normalisation (`pt-cc-document-number`). The civil number, NISS and SNS user
 * number receive their existing VAT rejection reasons.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/pt.md#pt-vat-provenance
 *
 * @link https://files.diariodarepublica.pt/1s/2013/01/01900/0054200548.pdf Diário da República, 1.ª série — N.º 19 — 28 de janeiro de 2… — Decreto-Lei n.º 14/2013, de 28 de janeiro (arts. 2.º, 3.º, 4.º, 11.º)
 * @link https://info.portaldasfinancas.gov.pt/pt/destaques/Paginas/Nota_Informativa_20190704_NIF_Gama.aspx Autoridade Tributária e Aduaneira (Portal das Finanças) — Nota informativa — Atribuição de Nova Gama de NIF a Pessoas Singulares (4 de julho de 2019…
 * @link https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/1992-34554675 Diário da República, consolidated legislation (Ministério das Finanças) — Regime do IVA nas Transações Intracomunitárias (RITI), the annex to Decreto-Lei n.º 290/92, artigo 27.º n.º 5 — consolidated text, version of 24-3-2025
 * @link https://proderam2020.madeira.gov.pt/images/documentos/Candidaturas/ACAPORAMA/Guia_de_validacao_M19.2.1.iii_bc85f.pdf Governo Regional da Madeira — PRODERAM 2020 — Modelo de formulário / Guia de validação — Ação 19.2.1, Sub-Ação iii (campo 1.2 NIF/NIPC)
 * @link https://www.gov.pt/servicos/pedir-o-numero-de-identificacao-da-seguranca-social-niss- Governo de Portugal (gov.pt) / Instituto da Segurança Social — Pedir o Número de Identificação da Segurança Social (NISS)
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/portugal-tin.pdf Portugal (Direção de Serviços de Registo de Contribuintes)… — Portugal - Information on Tax Identification Numbers
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::PT,
    kind: Kind::Vat,
    name: 'Portuguese VAT',
    localName: 'Número de Identificação Fiscal',
    abbreviation: 'NIF',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements BranchFaceted, Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Positional weights for the first eight digits (docs/reference/pt.md#pt-vat-provenance). */
    private const WEIGHTS = [9, 8, 7, 6, 5, 4, 3, 2];

    public string $value;

    /**
     * Whether the leading digit places this NIF in the **natural-person** range.
     *
     * Decreto-Lei 14/2013, Art. 4.º(2), of the NIF issued to a *pessoa singular*:
     * *"O primeiro dígito da esquerda pode variar entre os algarismos **1 a 4**"*
     * (with `45x` the non-resident sub-block, Art. 4.º(3)). Everything above is
     * entity space by law — Art. 11.º(3) and Art. 16.º(2) give AT-assigned entities
     * and undivided estates a leading `7`, and Art. 13.º(2) of the RNPC regime
     * annexed to Decreto-Lei 129/98 puts the NIPC first digit in `5, 6, 8, 9`.
     */
    public bool $isNaturalPerson;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'PT')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class (digits) before length,
            // then the non-zero-leading rule. Empty or non-digit is InvalidFormat, a
            // wrong-length digit string is InvalidLength, and a right-length leading-zero
            // value stays InvalidFormat.
            if (! ctype_digit($normalized)) {
                // Twelve characters passing AMA's check is a Cartão de Cidadão document
                // number — a declared class, not a typo. A letter in its version meets
                // this rejection, an all-digit version the length rejection below; both
                // come after this type has refused the value (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidLength($normalized);
            }
            if ($normalized[0] === '0') {
                throw InvalidVatException::invalidFormat($normalized);
            }
            if ((int) $normalized[8] !== self::checkDigit($normalized)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->isNaturalPerson = $normalized[0] >= '1' && $normalized[0] <= '4';
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level facets (docs/development/architecture.md#registry-and-detection). The NIF/NIPC is one family covering natural
     * persons and entities, so a class-wide `Person` facet would report an
     * entity-category `500000000` as a person, while removing it would lose
     * every natural-person NIF the type models. The leading digit
     * decides, and it decides on **primary law** rather than on the circulating
     * category folklore: `1..4` is the statute's natural-person range.
     *
     * Note what is deliberately NOT claimed. Digit `8` is often said to mark an
     * *empresário em nome individual* and therefore a natural person; no authority
     * says so, and Art. 4.º(5) cuts against it — holding an *estabelecimento
     * individual de responsabilidade limitada* *"não determina a atribuição de novo
     * NIF"*, so such a trader keeps their personal `1..4` number. The complete
     * per-digit table is delegated by Art. 13.º(3) of the RNPC regime annexed to
     * DL 129/98 to a Ministry of Justice portaria that is not locatable in any
     * official channel, so the finer-grained ranges (`70x`, `90x`, `98x` …) are not
     * modelled at all. Every value above `4` is entity space — the NIPC of a pessoa
     * coletiva, an AT-assigned entity or an undivided estate — and gets
     * {@see Kind::Company}: a holder that is not a natural person.
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        return $this->isNaturalPerson
            ? [Kind::Vat, Kind::Person, Kind::Tax]
            : [Kind::Vat, Kind::Tax, Kind::Company];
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
     * still leading with `PT` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'PT')) {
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
     * Corroboration surface: the weighted mod-11 checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the documented nonzero-leading nine-digit NIF form (docs/reference/pt.md#pt-vat-provenance).
     * Random leading digits make no holder-category or allocation claim.
     * No date is encoded, so now is accepted and ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = (string) $rng->nextInt(1, 9);
        for ($i = 1; $i < 8; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $control = 11 - Weighted::sum($body, self::WEIGHTS) % 11;

        return new static($body.($control >= 10 ? 0 : $control));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed nine digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Portugal's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'PT';
    }

    /**
     * VIES existence-check input: the nine-digit number (identical to the value).
     */
    public function existenceNationalNumber(): string
    {
        return $this->value;
    }

    public function format(VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value,
            VatFormat::Masked => Mask::window($this->value, 0, 6),
            VatFormat::Separated => sprintf(
                '%s %s %s',
                substr($this->value, 0, 3),
                substr($this->value, 3, 3),
                substr($this->value, 6, 3),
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

    /**
     * The NIF check digit: `(11 - (Σ wᵢ·dᵢ mod 11)) mod 11 mod 10` over the first
     * eight digits. The inner `mod 11` keeps the subtraction non-negative; the
     * trailing `mod 10` maps an 11-complement of 10 back to 0.
     */
    private static function checkDigit(#[\SensitiveParameter] string $number): int
    {
        return (11 - Weighted::sum($number, self::WEIGHTS) % 11) % 11 % 10;
    }
}
