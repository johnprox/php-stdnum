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
use Stdnum\US\Internal\ItinStructure;
use Stdnum\US\Internal\Separators;
use Stdnum\US\Internal\TaxNumberFields;
use Stringable;

/**
 * IRS Individual Taxpayer Identification Number: nine digits beginning with9.
 *
 * Groups are 50–65, 70–88, 90–92 and 94–99; Pub4164's named ITIN table permits
 * serial0000 structurally. Expiry, eligibility and assignment are external facts.
 * ATIN group93 belongs to the sibling Atin. No date or sex is inferred.
 * Personal formation has no public existence oracle; see the provenance risk.
 *
 * @link https://www.irs.gov/irm/part21/irm_21-002-004r IRS — IRM21.2.4.3.30(3), ITIN identity and groups
 * @link https://www.irs.gov/pub/irs-pdf/p4164.pdf IRS — Pub4164Rev12-2025, Table13-16, printed p.253
 *
 * {@see Ptin} validates the paid preparer’s own identifier. IRSN internal
 * processing references remain outside this type’s scope.
 *
 * Rules, sources and grades: docs/reference/us.md#us-itin-provenance
 */
#[NumberType(
    iso: Iso::US,
    kind: Kind::Person,
    name: 'Individual Taxpayer Identification Number',
    abbreviation: 'ITIN',
    additionalKinds: [Kind::Tax],
    id: 'us.itin',
)]
final readonly class Itin implements SemanticExtractor, Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;
    use TaxNumberFields;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidItinException::inputTooLarge($value);
            }

            $normalized = Separators::strip($value);
            if (! ctype_digit($normalized)) {
                throw InvalidItinException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidItinException::invalidLength($normalized);
            }

            if (! ItinStructure::isValid($normalized)) {
                throw InvalidItinException::invalidComponent($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidItinException $e) {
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
        } catch (InvalidItinException) {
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
        } catch (InvalidItinException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Generate the named ITIN ranges with positive serial0001–9999 only.
     *
     * The output can coincide with an issued identifier. It proves no allocation,
     * identity, registration, eligibility or uniqueness. now is accepted for the
     * common Faker contract and ignored: this type encodes no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $area = $rng->nextInt(900, 999);
        $group = ItinStructure::GROUPS[$rng->nextInt(0, count(ItinStructure::GROUPS) - 1)];

        return new static(sprintf('%03d%02d%04d', $area, $group, $rng->nextInt(1, 9999)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(ItinFormat $format = ItinFormat::Raw): string
    {
        return match ($format) {
            ItinFormat::Raw => $this->value,
            ItinFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
            ItinFormat::Separated => substr($this->value, 0, 3).'-'.substr($this->value, 3, 2).'-'.substr($this->value, 5),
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
