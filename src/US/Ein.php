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
use Stringable;

/**
 * IRS Employer Identification Number: the nine-digit, 2–7 business tax ID.
 *
 * Validation deliberately accepts the full nine-digit lexical domain: current
 * assignment-prefix lists cannot reject historical issues. The maximal Company
 * and Person facets describe possible holders, never a classification of this
 * value. [UNSOURCED:us-ein-allocation-domain] records broad allocation acceptance;
 * [UNSOURCED:us-ein-holder-possibility] records the limits of series-based classification.
 *
 * @link https://www.irs.gov/irm/part21/irm_21-007-013r IRS — EIN assignment and historical prefixes, §§21.7.13.2.4–2.4.1
 * @link https://www.irs.gov/businesses/small-businesses-self-employed/valid-eins IRS — business-entity purpose and current assignment locations
 *
 * {@see Ptin} validates the paid preparer’s own identifier. IRSN internal
 * processing references remain outside this type’s scope.
 *
 * Rules, sources and grades: docs/reference/us.md#us-ein-provenance
 */
#[NumberType(
    iso: Iso::US,
    kind: Kind::Tax,
    name: 'Employer Identification Number',
    abbreviation: 'EIN',
    additionalKinds: [Kind::Company, Kind::Person],
    id: 'us.ein',
)]
final readonly class Ein implements SemanticExtractor, Detectable, Formattable, Fakeable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidEinException::inputTooLarge($value);
            }

            $normalized = Separators::strip($value);
            if (! ctype_digit($normalized)) {
                throw InvalidEinException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidEinException::invalidLength($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidEinException $e) {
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
        } catch (InvalidEinException) {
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
        } catch (InvalidEinException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Generate only prefix 20 and positive ordinary-series first digits 1–5 or 8–9.
     *
     * The output can coincide with an issued identifier. It proves no allocation,
     * identity, registration, eligibility or uniqueness. now is accepted for the
     * common Faker contract and ignored: this type encodes no date.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        // Positive ordinary-series subset, excluding the reserved 6/7 millions.
        $first = [1, 2, 3, 4, 5, 8, 9][$rng->nextInt(0, 6)];

        return new static('20'.$first.sprintf('%06d', $rng->nextInt(0, 999_999)));
    }

    public function prefix(): string
    {
        return substr($this->value, 0, 2);
    }

    public function serialNumber(): string
    {
        return substr($this->value, 2);
    }

    /** IRM 21.7.13.2.4 series marker alone. No assignment or holder is inferred. */
    public function usesSixOrSevenMillionSeries(): bool
    {
        return $this->value[2] === '6' || $this->value[2] === '7';
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(EinFormat $format = EinFormat::Raw): string
    {
        return match ($format) {
            EinFormat::Raw => $this->value,
            EinFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
            EinFormat::Separated => substr($this->value, 0, 2).'-'.substr($this->value, 2),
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
