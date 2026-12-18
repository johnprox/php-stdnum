<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\US;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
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
use Stdnum\US\Internal\Separators;
use Stdnum\US\Internal\TaxNumberFields;
use Stringable;

/**
 * IRS Adoption Taxpayer Identification Number: nine digits, leading9, group93.
 *
 * Pub4164's named ATIN table permits serial0000 structurally. Pending-adoption
 * eligibility, assignment, replacement and expiry are external facts; the string
 * encodes no birth date or sex. ITIN is the separate sibling Itin.
 * Personal formation has no public existence oracle; see the provenance risk.
 *
 * @link https://www.irs.gov/irm/part3/irm_03-013-005 IRS — IRM3.13.5.24, ATIN formation, section dated2022-01-01
 * @link https://www.irs.gov/pub/irs-pdf/p4164.pdf IRS — Pub4164Rev12-2025, Table13-16, printed p.253
 *
 * {@see Ptin} validates the paid preparer’s own identifier. IRSN internal
 * processing references remain outside this type’s scope.
 *
 * Rules, sources and grades: docs/reference/us.md#us-atin-provenance
 */
#[NumberType(
    iso: Iso::US,
    kind: Kind::Person,
    name: 'Adoption Taxpayer Identification Number',
    abbreviation: 'ATIN',
    additionalKinds: [Kind::Tax],
    id: 'us.atin',
)]
final readonly class Atin implements SemanticExtractor, Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;
    use TaxNumberFields;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidAtinException::inputTooLarge($value);
            }

            $normalized = Separators::strip($value);
            if (! ctype_digit($normalized)) {
                throw InvalidAtinException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidAtinException::invalidLength($normalized);
            }

            if ($normalized[0] !== '9' || substr($normalized, 3, 2) !== '93') {
                throw InvalidAtinException::invalidComponent($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidAtinException $e) {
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
        } catch (InvalidAtinException) {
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
        } catch (InvalidAtinException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Generate the ATIN9xx/93 form with positive serial0001–9999 only.
     *
     * The output can coincide with an issued identifier. It proves no allocation,
     * identity, registration, eligibility or uniqueness. now is accepted for the
     * common Faker contract and ignored: this type encodes no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%03d93%04d', $rng->nextInt(900, 999), $rng->nextInt(1, 9999)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(AtinFormat $format = AtinFormat::Raw): string
    {
        return match ($format) {
            AtinFormat::Raw => $this->value,
            AtinFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
            AtinFormat::Separated => substr($this->value, 0, 3).'-'.substr($this->value, 3, 2).'-'.substr($this->value, 5),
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
