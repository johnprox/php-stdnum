<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ES;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchFaceted;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\ES\Internal\DniControl;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Spanish VAT number (NIF — Número de Identificación Fiscal) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `ES…` to. The NIF is 9 characters with
 * the middle 7 validated as digits (a K/L/M NIF whose middle carries a letter, which
 * RD 1065/2007 allows, is a declared class, see below); the leading character
 * selects one of four control schemes, resolved internally:
 *
 *   - a **digit** — a DNI (resident natural person): the trailing letter is the
 *     mod-23 check of the leading 8 digits;
 *   - **X/Y/Z** — a NIE (foreign natural person): X/Y/Z map to 0/1/2, then the
 *     mod-23 check of the resulting 8 digits;
 *   - **K/L/M** — special personal NIFs (young Spaniard / abroad / foreigner with
 *     no NIE): the mod-23 check of the middle 7 digits;
 *   - one of **A-H, J, N, P-S, U, V, W** — a CIF (legal entity): a Luhn check
 *     over the middle 7 digits whose control may be presented as EITHER that
 *     digit OR the corresponding letter of `JABCDEFGHI`.
 *
 * The mod-23 (DNI/NIE/KLM) scheme is sourced (Ministerio del Interior / AEAT).
 * The CIF control **arithmetic** is treated as truth (algorithm = truth, like the
 * RO CNP) but is not primary-law-verified; and because the AEAT's per-org-type
 * mapping of "digit vs letter control" carries conflicting public information,
 * EITHER control form is accepted rather than risk a false negative (Vat and online verification,
 * es.vat) — the exact form is left to VIES.
 *
 * The NIF is Spain's **universal fiscal identifier** — one number is a natural
 * person's tax ID, a company's, and the VAT number — so it registers under both
 * {@see Kind::Vat} and {@see Kind::Tax} (docs/development/architecture.md#registry-and-detection). It is the **only** type that
 * accepts the K/L/M personal NIFs ({@see \Stdnum\ES\Dni} rejects them), so this
 * facet lets `Stdnum::detect($value, Scope::kind(Kind::Tax))` find K/L/M tax IDs.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `ES`
 * prefix; all are stripped/upper-cased to the canonical 9-character form.
 * The per-type letter mapping is [UNSOURCED:es-vat-cif-control] and the check-character arithmetic [CORROBORATED:es-vat-klm-control] (docs/reference/es.md#es-nif-provenance).
 *
 * Rules, sources and grades: docs/reference/es.md#es-nif-provenance
 *
 * @link https://www.boe.es/buscar/act.php?id=BOE-A-2007-15984 Agencia Estatal Boletín Oficial del Estado (consolidated tex… — Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gest…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/spain-tin.pdf OECD (jurisdiction-supplied) — Spain - Information on Tax Identification Numbers
 * @link https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip European Commission, TIN on EUROPA (jurisdiction-supplied) — TIN Country Sheet: Spain (ES), version 07/09/2015 — file TIN_-_country_sheet_ES_en.pdf in…
 * @link https://portal.seg-social.gob.es/wps/portal/importass/importass/Categorias/Altas,+bajas+y+modificaciones/Altas+y+afiliacion+de+trabajadores/Solicitar+el+numero+de+la+Seguridad+Social Tesorería General de la Seguridad Social (Import@ss) — Solicitar el Número de la Seguridad Social
 * @link https://www.boe.es/buscar/act.php?id=BOE-A-2008-3580 Agencia Estatal Boletín Oficial del Estado (consolidated tex… — Orden EHA/451/2008, por la que se regula la composición del número de identificación fisca…
 */
#[NumberType(
    iso: Iso::ES,
    kind: Kind::Vat,
    name: 'Spanish VAT',
    localName: 'Número de Identificación Fiscal',
    abbreviation: 'NIF',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements BranchFaceted, Detectable, NationalVatNumber, Formattable, ExistenceVerifiable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** CIF organisation-type leading letters. */
    private const CIF_LETTERS = 'ABCDEFGHJNPQRSUVW';

    /** The letter form of a CIF numeric control digit, indexed by that digit. */
    private const CIF_LETTER_FORM = 'JABCDEFGHI';

    public string $value;

    /**
     * Whether the accepting branch is a natural person's NIF: a DNI (all-digit),
     * a NIE (`X`/`Y`/`Z`) or a special personal NIF (`K`/`L`/`M`).
     */
    public bool $isNaturalPerson;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'ES')) {
                $normalized = substr($normalized, 2);
            }

            // The middle 7 characters are validated as digits. RD 1065/2007 (RGAT
            // art. 19.2 for K and L, art. 20.2 for M) permits the K/L/M personal NIF to
            // carry "siete caracteres alfanuméricos" (a letter-bearing middle), but no
            // authority publishes a check-character algorithm for that form and none
            // appears to have been issued yet; the letter-middle K/L/M is a declared
            // class (UnsupportedIdentifiers, es.vat), recognised by its statutory shape
            // where the middle-digit test fails below — not validated here, as enforcing
            // an invented checksum would violate Vat and online verification.
            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The NIF
            // alphabet is digits, a leading scheme letter (X/Y/Z/K/L/M/CIF) and a
            // trailing control character; empty or anything else is InvalidFormat, a
            // wrong-length in-alphabet value is InvalidLength, and the all-digit middle
            // stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9A-Z]/', $normalized) === 1) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 9) {
                throw InvalidVatException::invalidLength($normalized);
            }

            $middle = substr($normalized, 1, -1);
            if (! ctype_digit($middle)) {
                // A K/L/M initial, a middle that carries a letter and an alphabetic last
                // character is the statutory shape of an AEAT-assigned personal NIF — a
                // declared class, not a typo. Classified after the character-class and
                // length checks, at the middle-digit test itself (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidVatException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidVatException::invalidFormat($normalized);
            }

            $first = $normalized[0];
            $control = $normalized[8];

            if (str_contains('KLM', $first)) {
                // Special personal NIF: mod-23 over the middle 7 digits.
                if ($control !== DniControl::letter($middle)) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
            } elseif (ctype_digit($first)) {
                // DNI: mod-23 over the leading 8 digits.
                if ($control !== DniControl::letter(substr($normalized, 0, 8))) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
            } elseif (str_contains('XYZ', $first)) {
                // NIE: X/Y/Z -> 0/1/2, then the mod-23 DNI control.
                $body = (string) strpos('XYZ', $first).$middle;
                if ($control !== DniControl::letter($body)) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
            } elseif (str_contains(self::CIF_LETTERS, $first)) {
                // CIF: Luhn over the middle 7 digits; control may be the digit OR its
                // letter form (either is accepted — the mapping is under-specified).
                $digit = Luhn::checkDigit($middle);
                if ($control !== (string) $digit && $control !== self::CIF_LETTER_FORM[$digit]) {
                    throw InvalidVatException::invalidChecksum($normalized);
                }
            } else {
                // Any other leading character is not a valid NIF.
                throw InvalidVatException::invalidFormat($normalized);
            }

            $this->value = $normalized;
            $this->isNaturalPerson = ctype_digit($first) || str_contains('XYZKLM', $first);
        } catch (InvalidVatException $e) {
            throw $e->forInput($value);
        }
    }

    /**
     * Branch-level facets (docs/development/architecture.md#registry-and-detection). The NIF is Spain's universal fiscal
     * identifier, so the type is Vat + Tax for every value — but only the DNI, NIE
     * and K/L/M branches identify a **natural person**, and only those get
     * {@see Kind::Person}. RD 1065/2007 arts. 19–20 name K/L/M as the *"número de
     * identificación fiscal de las personas físicas"*, and this class is the only
     * type that accepts them ({@see \Stdnum\ES\Dni} does not), so without this
     * `Scope::kind(Kind::Person)` would miss these Spanish NIFs.
     * Every other leading letter is the NIF *"de las personas
     * jurídicas y entidades sin personalidad jurídica"* (RD 1065/2007 art. 22;
     * Orden EHA/451/2008 art. 2) and gets {@see Kind::Company} — a holder that is
     * not a natural person — so no company is reported as a person.
     *
     * @return list<Kind>
     */
    public function kinds(): array
    {
        return $this->isNaturalPerson
            ? [Kind::Vat, Kind::Tax, Kind::Person]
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
     * still leading with `ES` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'ES')) {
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
     * Generate the personal DNI (default) or explicitly selected NIE subset.
     * RD 1065/2007 arts 19, 20 and 25 attach these national numbers to VAT.
     * `now` is forwarded to Dni, which carries no date and ignores it.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null, ?string $niePrefix = null): static
    {
        return new self(Dni::fake(seed: $seed, now: $now, niePrefix: $niePrefix)->value());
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
     * Corroboration surface: the checksum only.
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
     * Canonical form: the fixed 9 characters, no separators .
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Spain's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'ES';
    }

    /**
     * VIES existence-check input: the 9-character number (identical to the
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
            VatFormat::Masked => Mask::window($this->value, 1, 7),
            VatFormat::Separated => substr($this->value, 0, 8).'-'.substr($this->value, 8),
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

    /** Only the DNI and NIE forms, excluding K/L/M and entity NIFs. */
    public function toDni(): ?Dni
    {
        return Dni::tryParse($this->value);
    }
}
