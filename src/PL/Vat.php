<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PL;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\PL\Internal\VatFaker;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Polish VAT number (NIP — Numer Identyfikacji Podatkowej) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `PL…` to. Construction validates the
 * 10-digit number (format → length → check digit).
 *
 * The check digit (10th) is a weighted mod-11 sum over the first nine digits
 * with weights `6,5,7,2,3,4,5,6,7`; the mechanism is the shared
 * {@see Weighted} primitive, the mod-11 comparison PL-local policy (docs/development/architecture.md#portability-and-shared-primitives). A
 * weighted sum of 10 (mod 11) yields no valid check digit, and is rejected
 * automatically — a single digit can never equal 10. Both the algorithm and the
 * 10-digit numeric structure are the sourced rules (EU/TAXUD–MF TIN specification,
 * worked example `2234567895`); no positional/office-code constraint is enforced —
 * the NIP law forbids the number from carrying "significant character", so the
 * historical tax-office prefix is descriptive, not a validity rule (docs/development/architecture.md#vat-and-online-verification).
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `PL`
 * prefix; all are stripped to the canonical 10-digit form.
 *
 * ## Facets (docs/development/architecture.md#registry-and-detection)
 *
 * The NIP (Numer Identyfikacji Podatkowej — the tax identification number,
 * authority tax=T, a fact) is issued to natural persons and to entities alike
 * (authority person=T: a sole trader carrying on business under Prawo
 * przedsiębiorców uses their NIP). The law forbids the number from carrying any
 * "significant character", so there is **no offline discriminator** between holder
 * classes — the value cannot prove it belongs to a natural person. `Kind::Person`
 * is carried in the MAXIMAL facet set so a person-scope search finds the type, but
 * it is a per-value **possibility, not a fact** — recorded as an acceptance-side
 * residual [UNSOURCED:pl-vat-person-possibility] rather than a `BranchFaceted`
 * split. No published field distinguishes those cases.
 *
 * The distinct GUS REGON entity/local-unit identity has its own {@see Regon}
 * validator (docs/reference/pl.md#pl-regon-provenance). Its nine/fourteen-digit values remain outside this NIP
 * validator and are refused here as `InvalidLength`.
 *
 * Rules, sources and grades: docs/reference/pl.md#pl-nip-vat-provenance
 *
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/151/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 13 października 1995 r. o zasadach ewidencji i identyfikacji podatników i pł…
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/1263/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 11 marca 2004 r. o podatku od towarów i usług, tekst jednolity Dz.U. 2026 poz. 1263
 * @link https://api.sejm.gov.pl/eli/acts/DU/2026/199/text.pdf Sejm Rzeczypospolitej Polskiej (ISAP / ELI API) — Ustawa z dnia 13 października 1998 r. o systemie ubezpieczeń społecznych, tekst jednolity…
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/poland-tin.pdf Ministry of Finance of Poland, via the OECD AEOI portal / Eu… — POLAND – Information on Tax Identification Numbers (§1.2, §2.2)
 */
#[NumberType(
    iso: Iso::PL,
    kind: Kind::Vat,
    name: 'Polish VAT',
    localName: 'Numer Identyfikacji Podatkowej',
    abbreviation: 'NIP',
    additionalKinds: [Kind::Company, Kind::Person, Kind::Tax],
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** The NIP check-digit weights over the first nine digits. */
    private const WEIGHTS = [6, 5, 7, 2, 3, 4, 5, 6, 7];

    public string $value;

    public int $checkDigit;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'PL')) {
                $normalized = substr($normalized, 2);
            }

            if (! ctype_digit($normalized)) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 10) {
                throw InvalidVatException::invalidLength($normalized);
            }

            if (Weighted::sum($normalized, self::WEIGHTS) % 11 !== (int) $normalized[9]) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->checkDigit = (int) $normalized[9];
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
     * still leading with `PL` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'PL')) {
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
     * Corroboration surface: the weighted mod-11 check digit only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct a synthetic NIP in national VAT form (docs/reference/pl.md#pl-nip-vat-provenance).
     * The check digit is computed with bounded work; registration and
     * non-allocation are not established. No date is encoded, so now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return VatFaker::build($seed);
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 10 digits, no separators.
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: Poland's country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'PL';
    }

    /**
     * VIES existence-check input: the 10-digit number (identical to the value).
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
                '%s-%s-%s-%s',
                substr($this->value, 0, 3),
                substr($this->value, 3, 3),
                substr($this->value, 6, 2),
                substr($this->value, 8, 2),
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
