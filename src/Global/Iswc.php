<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Internal\IswcChecksum;
use Stdnum\Global\Internal\IswcFaker;
use Stdnum\Global\Internal\IswcStructure;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Ordinary musical-work structure; significant zeros and a dedicated weighted control.
 * [CORROBORATED:global-iswc-weighted-control] exact arithmetic has not been read in ISO AnnexB.
 * [UNSOURCED:global-iswc-allocation-unchecked] structural acceptance proves no
 * allocation, registered work, creator, copyright, rights or recording relationship.
 * Sources, rules and limitations: docs/reference/publications-and-products.md#global-iswc-provenance.
 *
 * @link https://www.iso.org/standard/83125.html ISO15707:2022 edition2, December2022; public preview sections4/AnnexA
 * @link https://www.iswc.org/iswc Current T structure and dotted printed illustration
 * @link https://www.iswc.org/iswc-usage Qualified unsplit work-body grouping
 * @link https://tarkistusmerkit.teppovuori.fi/tarkmerk.htm Technical control description; not Registration Authority evidence
 */
#[GlobalNumberType(kind: Kind::MusicalWork, name: 'International Standard Musical Work Code', abbreviation: 'ISWC', id: 'global.iswc')]
final readonly class Iswc implements Detectable, Fakeable, Formattable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIswcException::inputTooLarge($value);
            }
            $normalized = IswcStructure::normalize($value);
            if ($normalized[0] !== 'T' || substr($normalized, 1, 9) === '000000000') {
                throw InvalidIswcException::invalidComponent($normalized);
            }
            if (! IswcChecksum::isValid($normalized)) {
                throw InvalidIswcException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIswcException $exception) {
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
        } catch (InvalidIswcException) {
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
        } catch (InvalidIswcException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Control only; never work registration or metadata. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** T, one positive work-number draw and weighted control; now is ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IswcFaker::build(Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    /** Nine work digits with leading zeros preserved. */
    public function getWorkIdentifier(): string
    {
        return substr($this->value, 1, 9);
    }

    public function getCheckDigit(): string
    {
        return $this->value[10];
    }

    public function format(#[\SensitiveParameter] IswcFormat $format = IswcFormat::Raw): string
    {
        return match ($format) {
            IswcFormat::Raw => $this->value,
            IswcFormat::Masked => Mask::window($this->value, 1, 9),
            IswcFormat::Separated => 'T-'.substr($this->value, 1, 3).'.'.substr($this->value, 4, 3).'.'.substr($this->value, 7, 3).'-'.$this->value[10],
            IswcFormat::Printed => 'ISWC '.$this->format(IswcFormat::Separated),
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
