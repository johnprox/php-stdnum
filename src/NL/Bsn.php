<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NL;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\NL\Internal\BsnFaker;
use Stdnum\Registry\UnsupportedIdentifiers;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Dutch BSN (Burgerservicenummer) value object — the citizen identification
 * number, successor to the sofinummer.
 *
 * Nine digits verified by the **elfproof** (11-test):
 * `Σ (9−i)·dᵢ − d₈ ≡ 0 (mod 11)` — i.e. weights `9,8,7,6,5,4,3,2,−1` over the
 * nine digits, reusing {@see Weighted} (docs/development/architecture.md#portability-and-shared-primitives). The all-zero value passes the
 * test arithmetically but is not an issued number and is rejected.
 *
 * RvIG publishes an exact test-number catalogue, including an intentional
 * checksum failure. Checksum-valid listed values are accepted here; reservation
 * is not inferred from a numeric range or prefix (docs/reference/nl.md#nl-bsn-provenance).
 *
 * The BSN **is** the individual tax number, so it registers under both
 * {@see Kind::Person} and {@see Kind::Tax} (docs/development/architecture.md#privacy-and-disclosure); it is distinct from the
 * NL BTW-id VAT number ({@see Vat}).
 *
 * The BSN is canonically 9 digits, but RvIG's *Logisch Ontwerp BSN* defines the
 * data element as numeric `Lengte 8..9` and directs that *"indien het nummer
 * 8-cijferig is, dan moet in de elfproef een voorloopnul toegevoegd worden"* — so
 * an 8-digit representation is explicitly provided for, and 8 is the floor. A
 * 1-7-digit input is `InvalidLength`: the issuer's interface does not admit it,
 * and every issued number is 9 digits (*"ieder gegenereerd nummer moet 9-cijferig
 * zijn"*), so nothing real is refused (docs/reference/eu.md#national-civil-number-rules). An 8-9 digit input is
 * left-padded to 9 — never
 * false-negating an integer-form BSN (docs/reference/nl.md#nl-bsn-provenance). Input may carry `.` `-` and
 * whitespace separators.
 *
 * Declared in Registry\Provenance:
 *  - [CORROBORATED:nl-bsn-reject-all-zero] 000000000 is rejected although it passes the elfproef.
 *
 * Declared, not validated ({@see \Stdnum\Registry\UnsupportedIdentifiers}): the
 * BRP's A-nummer (`nl-a-nummer`), recognised by its published conditions and
 * reported as `unsupported_identifier_class`, and the IND's V-nummer
 * (`nl-v-nummer`), ten digits with no check, refused as `InvalidLength`.
 *
 * Rules, sources and grades: docs/reference/nl.md#nl-bsn-provenance
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/netherlands-tin.pdf OECD (jurisdiction-supplied by the Netherlands) — Netherlands - Information on Tax Identification Numbers
 * @link https://www.belastingdienst.nl/wps/wcm/connect/bldcontentnl/belastingdienst/prive/aangifte_doen/praktische_informatie/burgerservicenummer/burgerservicenummer Belastingdienst (Netherlands Tax Administration) — Burgerservicenummer - wat is het, waar vind ik het en hoe vraag ik het aan?
 * @link https://wetten.overheid.nl/BWBR0002320/2026-10-01 Staat der Nederlanden — wetten.overheid.nl official consolid… — Algemene wet inzake rijksbelastingen (AWR), consolidated text in force from 2026-10-01
 * @link https://ondernemersplein.overheid.nl/geldzaken-en-belastingen/omzetbelasting-btw/nummers-voor-de-btw/ Ondernemersplein (overheid.nl — official Dutch government bu… — Nummers voor de btw
 * @link https://www.rvig.nl/media/799/download RvIG — Logisch Ontwerp BSN 2025.Q4
 * @link https://www.rvig.nl/testbestanden-bvbsn RvIG — test-number catalogue guidance
 */
#[NumberType(
    iso: Iso::NL,
    kind: Kind::Person,
    name: 'BSN',
    localName: 'Burgerservicenummer',
    abbreviation: 'BSN',
    additionalKinds: [Kind::Tax],
)]
final readonly class Bsn implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** The elfproof weights over the nine digits (the 9th is the check digit). */
    private const WEIGHTS = [9, 8, 7, 6, 5, 4, 3, 2, -1];

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidBsnException::inputTooLarge($value);
            }

            $normalized = preg_replace('/[\s.\-]+/', '', $value) ?? $value;

            if ($normalized === '' || ! ctype_digit($normalized)) {
                throw InvalidBsnException::invalidFormat($normalized);
            }

            if (strlen($normalized) > 9 || strlen($normalized) < 8) {
                // Ten digits meeting the BRP's A-nummer conditions is the administration
                // number — a declared class, not a typo. Its width differs from the BSN's,
                // so it can only be met here, at the length rejection (docs/development/architecture.md#validation-and-typed-failures).
                if (UnsupportedIdentifiers::isDeclaredClass(self::class, $normalized)) {
                    throw InvalidBsnException::unsupportedIdentifierClass($normalized);
                }

                throw InvalidBsnException::invalidLength($normalized);
            }

            // Restore any dropped leading zeros (the integer form) to canonical 9.
            $normalized = str_pad($normalized, 9, '0', STR_PAD_LEFT);

            if ((int) $normalized === 0) {
                throw InvalidBsnException::invalidFormat($normalized);
            }

            if (Weighted::sum($normalized, self::WEIGHTS) % 11 !== 0) {
                throw InvalidBsnException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidBsnException $e) {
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
        } catch (InvalidBsnException) {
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
        } catch (InvalidBsnException $e) {
            return $e->reason;
        }
    }

    /**
     * Generate a nine-digit structural BSN with the elfproef, never all zero.
     * This does not select from RvIG's reserved test-number catalogue and may
     * coincide with an allocated number. No date is encoded; $now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return BsnFaker::build($seed);
    }

    /**
     * Corroboration surface: the elfproof check digit only — no embedded date, so
     * a shallow (checksum-depth) match in `detect()` (docs/development/architecture.md#registry-and-detection).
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
     * Canonical form: the 9-digit representation, leading zeros restored
     *.
     */
    public function compact(): string
    {
        return $this->value;
    }

    public function format(BsnFormat $format = BsnFormat::Raw): string
    {
        return match ($format) {
            BsnFormat::Raw => $this->value,
            BsnFormat::Masked => Mask::window($this->value, 1, 7),
            BsnFormat::Separated => substr($this->value, 0, 4).'.'.substr($this->value, 4, 2).'.'.substr($this->value, 6, 3),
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

    /** For a known pre-2020 sole trader. */
    public function toHistoricalVat(#[\SensitiveParameter] string $suffix, #[\SensitiveParameter] DateTimeImmutable $asOf): ?Vat
    {
        if (strlen($suffix) !== 2 || ! ctype_digit($suffix)) {
            throw new InvalidArgumentException('Expected two Dutch VAT suffix digits.');
        }

        return (int) date_format($asOf, 'Y') < 2020 ? new Vat($this->value().'B'.$suffix) : null;
    }
}
