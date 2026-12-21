<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * This validator checks only the nine-digit Canadian Business Number format.
 * Checksum formation, allocation, identity and registration status are not verified.
 *
 * Accepts nine ASCII digits with bounded outer SP/HT/LF/CR/VT/FF only.
 * Every zero is significant, including the lexical value 000000000. No prefix,
 * internal grouping, padding, program-account suffix or checksum is accepted
 * or inferred. A BN is distinct from a CRA program account and from GST/HST
 * registration. Tax describes identifier purpose, not the holder's legal form.
 * [UNSOURCED:ca-bn-formation] All 1,000,000,000 lexical strings are accepted;
 * unknown issuer formation and allocation can cause substantial false positives.
 * Explicit type selection is preferred over detection for this broad domain.
 * Generation is LEXICAL_ONLY; unknown issuer controls remain unverified.
 * There is no authority lookup or holder/status extraction.
 * Related CRA program accounts are declared in Registry\UnsupportedIdentifiers.
 *
 * Rules, sources and limitations: docs/reference/ca.md#ca-business-number-provenance
 *
 * @link https://www.canada.ca/en/government/system/digital-government/digital-government-innovations/enabling-interoperability/gc-enterprise-data-reference-standards/data-reference-standard-business-number.html Government BN identity, CRA issuer and nine-digit representation
 * @link https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html CRA separates BN9 from program2/reference4
 */
#[NumberType(
    iso: Iso::CA,
    kind: Kind::Tax,
    name: 'Canadian Business Number (format only)',
    abbreviation: 'BN',
    id: 'ca.business_number',
)]
final readonly class BusinessNumber implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidBusinessNumberException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidBusinessNumberException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidBusinessNumberException::invalidLength($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidBusinessNumberException $exception) {
            throw $exception->forInput($value);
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
        } catch (InvalidBusinessNumberException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value): bool
    {
        return self::tryParse($value) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value): ?InvalidReason
    {
        try {
            new self($value);

            return null;
        } catch (InvalidBusinessNumberException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * LEXICAL_ONLY: one nonzero decimal draw padded to nine ASCII digits.
     * Unknown issuer controls remain unverified; values can coincide with issued
     * identifiers. No assignment, reservation, uniqueness or status guarantee.
     * now is ignored. See docs/guide/generation.md and Deterministic generation and time for exact limits.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('%09d', Fake::rng($seed)->nextInt(1, 999_999_999)));
    }

    /** Construct the full RT account spelling without inferring registration. */
    public function toGstHst(#[\SensitiveParameter] string $referenceNumber): GstHst
    {
        if (preg_match('/\A[0-9]{4}\z/D', $referenceNumber) !== 1) {
            throw new InvalidArgumentException('A GST/HST reference requires exactly four ASCII digits.');
        }

        return new GstHst($this->value.'RT'.$referenceNumber);
    }

    /** Use only for the nine-digit selected listed financial institution profile. */
    public function toSlfiQst(): Qst
    {
        return new Qst($this->value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] BusinessNumberFormat $format = BusinessNumberFormat::Raw): string
    {
        return match ($format) {
            BusinessNumberFormat::Raw => $this->value,
            BusinessNumberFormat::Masked => Mask::window($this->value, 1, 7),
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
