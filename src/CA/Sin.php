<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\CA\Internal\SinFaker;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Canadian Social Insurance Number: nine ASCII digits with a Luhn control.
 *
 * This is structural validation only. It establishes neither assignment nor
 * Social Insurance Register existence, holder identity, citizenship, location,
 * immigration/work authorization, current status or expiry. All initial digits
 * are accepted when the checksum passes, except the all-zero absence placeholder.
 * Historical program-specific prefix restrictions are not universal SIN rules.
 *
 * Accepts compact text or complete 3-3-3 groups with hyphens or ASCII spaces,
 * surrounded by ASCII SP/HT/LF/CR/VT/FF. Significant zeros remain intact.
 * ITN, TTN, BN and US SSN are distinct identifiers; structural overlap cannot
 * identify a string's issuing register. No personal or generated value is queried.
 *
 * Rules, grades and limitations: docs/reference/ca.md#ca-sin-provenance
 *
 * @link https://www.canada.ca/en/employment-social-development/services/sin.html Exact nine-digit SIN identity
 * @link https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html Modulus 10, absent SIN placeholders and separate CRA-record checks
 * @link https://www.canada.ca/en/employment-social-development/services/student-financial-aid/education-savings/resp/resp-promoters/bulletin/2008-282.html Historical program prefix restrictions and PCG exception
 * @link https://www.canada.ca/en/employment-social-development/services/sin/reports/code-of-practice.html Personal and tax purposes; privacy and register boundaries
 * @link https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/payroll/set-up-new-employee/social-insurance-number.html Temporary-series context requires separate documentation
 */
#[NumberType(
    iso: Iso::CA,
    kind: Kind::Person,
    name: 'Canadian Social Insurance Number (structure only)',
    abbreviation: 'SIN',
    additionalKinds: [Kind::Tax],
    id: 'ca.sin',
)]
final readonly class Sin implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidSinException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) === 1) {
                if (strlen($normalized) !== 9) {
                    throw InvalidSinException::invalidLength($normalized);
                }
            } elseif (preg_match('/\A(?:[0-9]{3}-[0-9]{3}-[0-9]{3}|[0-9]{3} [0-9]{3} [0-9]{3})\z/D', $normalized) === 1) {
                $normalized = str_replace(['-', ' '], '', $normalized);
            } else {
                throw InvalidSinException::invalidFormat($normalized);
            }

            if ($normalized === '000000000') {
                throw InvalidSinException::invalidComponent($normalized);
            }
            if (! Luhn::isValid($normalized)) {
                throw InvalidSinException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidSinException $exception) {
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
        } catch (InvalidSinException) {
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
        } catch (InvalidSinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Two bounded body draws in the declared initial-1–7 subset; now is ignored.
     * Values may coincide with issued numbers. No reservation, non-issuance,
     * uniqueness, fictional holder or employment/tax eligibility is promised.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(SinFaker::build(Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    /** A series marker only. No expiry or work authorization is encoded here. */
    public function usesTemporarySeries(): bool
    {
        return $this->value()[0] === '9';
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] SinFormat $format = SinFormat::Raw): string
    {
        return match ($format) {
            SinFormat::Raw => $this->value,
            SinFormat::Masked => Mask::window($this->value, 1, 7),
            SinFormat::Separated => substr($this->value, 0, 3).'-'.substr($this->value, 3, 3).'-'.substr($this->value, 6, 3),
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
