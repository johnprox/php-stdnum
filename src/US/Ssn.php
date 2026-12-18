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
use Stdnum\US\Internal\SsnStructure;
use Stdnum\US\Internal\TaxNumberFields;
use Stringable;

/**
 * SSA Social Security Number: nine digits with nonzero area, group and serial.
 *
 * Areas 666 and 900–999 are excluded. Historical state/highest-group tables do
 * not narrow this domain. No date, sex, assignment or identity is inferred.
 * Personal formation has no public existence oracle; see the provenance risk.
 *
 * @link https://www.ssa.gov/employer/randomizationfaqs.html SSA — SSN randomization, implemented 2011-06-25
 * @link https://www.irs.gov/tin/taxpayer-identification-numbers-tin IRS — SSN personal tax purpose
 *
 * {@see Ptin} validates the paid preparer’s own identifier. IRSN internal
 * processing references remain outside this type’s scope.
 *
 * Rules, sources and grades: docs/reference/us.md#us-ssn-provenance
 */
#[NumberType(
    iso: Iso::US,
    kind: Kind::Person,
    name: 'Social Security Number',
    abbreviation: 'SSN',
    additionalKinds: [Kind::Tax],
    id: 'us.ssn',
)]
final readonly class Ssn implements SemanticExtractor, Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;
    use TaxNumberFields;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidSsnException::inputTooLarge($value);
            }

            $normalized = Separators::strip($value);
            if (! ctype_digit($normalized)) {
                throw InvalidSsnException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidSsnException::invalidLength($normalized);
            }

            if (! SsnStructure::isValid($normalized)) {
                throw InvalidSsnException::invalidComponent($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidSsnException $e) {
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
        } catch (InvalidSsnException) {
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
        } catch (InvalidSsnException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Generate permitted SSA components, without an assignment or reservation promise.
     *
     * The output can coincide with an issued identifier. It proves no allocation,
     * identity, registration, eligibility or uniqueness. now is accepted for the
     * common Faker contract and ignored: this type encodes no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $area = $rng->nextInt(1, 898);
        if ($area >= 666) {
            $area++;
        }

        return new static(sprintf('%03d%02d%04d', $area, $rng->nextInt(1, 99), $rng->nextInt(1, 9999)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(SsnFormat $format = SsnFormat::Raw): string
    {
        return match ($format) {
            SsnFormat::Raw => $this->value,
            SsnFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
            SsnFormat::Separated => substr($this->value, 0, 3).'-'.substr($this->value, 3, 2).'-'.substr($this->value, 5),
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
