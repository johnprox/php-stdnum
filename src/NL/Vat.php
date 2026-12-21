<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NL;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Iso7064Mod97_10;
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
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stdnum\Support\VatSeparators;
use Stdnum\Verification\ExistenceVerifiable;
use Stringable;

/**
 * Dutch VAT number (btw-identificatienummer) value object.
 *
 * A standalone national VAT validator — usable directly, and the node the
 * {@see \Stdnum\EU\Vat} dispatcher routes `NL…` to. Construction validates the
 * fixed structure `NNNNNNNNN` + `B` + `NN` (9 digits, the literal `B`, 2 digits;
 * 12 characters) and then the checksum.
 *
 * A Dutch VAT number is valid when **either** check succeeds:
 *   1. the 9-digit identifier passes the Dutch "11-test" (elfproof) — a weighted
 *      mod-11 sum reusing the shared {@see Weighted} primitive (docs/development/architecture.md#portability-and-shared-primitives); this
 *      accepts the older RSIN/BSN-derived identifiers issued before 2020; or
 *   2. `NL` + the 12-character number passes ISO 7064 Mod 97,10
 *      ({@see Iso7064Mod97_10}); this covers the numbers issued since the 2020
 *      reform, which are not derived from the BSN.
 * BMF's official cross-country VAT publication documents both checks and the
 * parallel schemes after 2020. The Belastingdienst's own algorithm text remains
 * unlocated; both checks are [CORROBORATED:nl-vat-checks], also reproducing the
 * government's worked example. The boundary is structure + these checks, existence deferred to
 * VIES (Vat and online verification, nl.vat). The unsourced "identifier/subnumber must be nonzero"
 * convention is **not** enforced — it is an issuance property, not a published
 * format rule — so all-zero edges validate structurally and are left to VIES.
 *
 * Input may carry `.` `/` `,` `-` separators, whitespace and a leading `NL`
 * prefix; all are stripped to the canonical 12-character form.
 * The 11-proof check is [CORROBORATED:nl-vat-checks] (docs/reference/nl.md#nl-btw-provenance).
 *
 * Declared in Registry\Provenance:
 *  - [UNSOURCED:nl-vat-zero-parts] an all-zero identifier and the subnumber 00 are accepted;
 *  - [UNSOURCED:nl-vat-mod97-noncanonical] the MOD 97-10 branch accepts the final pairs 00, 01 and 99.
 *
 * Formation is also documented in BMF's official cross-country VAT
 * publication (November 2020); its evidentiary grade is recorded in the source reference.
 *
 * Rules, sources and grades: docs/reference/nl.md#nl-btw-provenance
 *
 * @link https://ondernemersplein.overheid.nl/geldzaken-en-belastingen/omzetbelasting-btw/nummers-voor-de-btw/ Ondernemersplein (overheid.nl — official Dutch government bu… — Nummers voor de btw
 * @link https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf BMF — UID construction rules, November 2020 (generation)
 */
#[NumberType(
    iso: Iso::NL,
    kind: Kind::Vat,
    name: 'Dutch VAT',
    localName: 'btw-identificatienummer',
    abbreviation: 'btw-id',
)]
final readonly class Vat implements Detectable, NationalVatNumber, Formattable, Fakeable, ExistenceVerifiable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** The elfproof weights over the first eight digits of the identifier. */
    private const WEIGHTS = [9, 8, 7, 6, 5, 4, 3, 2];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidVatException::inputTooLarge($value);
            }

            $normalized = VatSeparators::strip($value);
            if (str_starts_with($normalized, 'NL')) {
                $normalized = substr($normalized, 2);
            }

            // Canonical guard order (docs/development/architecture.md#validation-and-typed-failures): character class before length. The
            // alphabet is digits plus the literal B; empty or anything else is
            // InvalidFormat, a wrong-length in-alphabet value is InvalidLength, and the
            // digits-B-digits structure (B at index 9) stays InvalidFormat.
            if ($normalized === '' || preg_match('/[^0-9B]/', $normalized) === 1) {
                throw InvalidVatException::invalidFormat($normalized);
            }

            if (strlen($normalized) !== 12) {
                throw InvalidVatException::invalidLength($normalized);
            }

            // Shape: 9 digits, one literal B pinned to index 9, 2 digits — the
            // canonical 9-digit identifier + B + 2-digit subnumber layout.
            if (preg_match('/^\d+B\d+$/', $normalized) !== 1 || $normalized[9] !== 'B') {
                throw InvalidVatException::invalidFormat($normalized);
            }

            $identifier = substr($normalized, 0, 9);
            if (! self::elevenProof($identifier) && ! Iso7064Mod97_10::isValid('NL'.$normalized)) {
                throw InvalidVatException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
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
     * still leading with `NL` is a doubled prefix and is rejected.
     */
    public static function fromNationalNumber(#[\SensitiveParameter] string $number): self
    {
        try {
            if (InputBound::exceeds($number)) {
                throw InvalidVatException::inputTooLarge($number);
            }

            $normalized = VatSeparators::strip($number);
            if (str_starts_with($normalized, 'NL')) {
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
     * Corroboration surface: the checksum only.
     * See docs/development/architecture.md#registry-and-detection.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Construct the numeric+B subset of the modern VAT form (docs/reference/nl.md#nl-btw-provenance).
     * The complete NL-prefixed payload determines the final pair 02..98;
     * the nine drawn digits are not generated with the historical elfproef.
     * Registration is not established; no date is encoded, so now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 9; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $payload = $body.'B';

        return new static($payload.Iso7064Mod97_10::checkDigits('NL'.$payload));
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * Canonical form: the fixed 12 characters, no separators .
     */
    public function compact(): string
    {
        return $this->value;
    }

    /**
     * VIES existence-check input: the Netherlands' country code (pure — no I/O).
     */
    public function existenceCountryCode(): string
    {
        return 'NL';
    }

    /**
     * VIES existence-check input: the 12-character number (identical to the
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
            VatFormat::Masked => Mask::window($this->value, 0, 9),
            VatFormat::Separated => sprintf(
                '%s B %s',
                substr($this->value, 0, 9),
                substr($this->value, 10, 2),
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
     * The Dutch 11-test (elfproof) over the 9-digit identifier: the weighted
     * mod-11 sum of the first eight digits equals the ninth. Reuses the shared
     * {@see Weighted} mechanism; the mod-11 comparison is NL-local policy.
     */
    private static function elevenProof(#[\SensitiveParameter] string $identifier): bool
    {
        return Weighted::sum($identifier, self::WEIGHTS) % 11 === (int) $identifier[8];
    }

    /** Use only for an independently established RSIN route. */
    public function toRsinCandidate(): ?Rsin
    {
        return Rsin::tryParse(substr($this->value, 0, 9));
    }

    /** Only for a known historical sole trader. Never use a modern VAT ID to infer a BSN. */
    public function toHistoricalBsn(#[\SensitiveParameter] DateTimeImmutable $asOf): ?Bsn
    {
        return (int) date_format($asOf, 'Y') < 2020 ? Bsn::tryParse(substr($this->value, 0, 9)) : null;
    }
}
