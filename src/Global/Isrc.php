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
use Stdnum\Global\Internal\IsrcFaker;
use Stdnum\Global\Internal\IsrcPrefixes;
use Stdnum\Global\Internal\IsrcStructure;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Sound/music video recording structure, with no checksum or recoverable date.
 * [UNSOURCED:global-isrc-allocation-unchecked] agency membership does not prove
 * five-character prefix allocation, designation eligibility or recording existence.
 * Rules and limitations: docs/reference/publications-and-products.md#global-isrc-provenance.
 *
 * @link https://www.ifpi.org/wp-content/uploads/2021/02/ISRC_Handbook.pdf Fourth edition2021, sections3.3/5
 * @link https://isrc.ifpi.org/images/downloads/Bulletin_2015-01_-_Validating_ISRC_Codes.pdf Revision3,5December2019
 * @link https://isrc.ifpi.org/images/downloads/Valid-Characters-in-the-ISRC-Prefix.pdf October2026 agency codes and TC restriction
 */
#[GlobalNumberType(kind: Kind::Recording, name: 'International Standard Recording Code', abbreviation: 'ISRC', id: 'global.isrc')]
final readonly class Isrc implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIsrcException::inputTooLarge($value);
            }
            $normalized = IsrcStructure::normalize($value);
            if (! IsrcPrefixes::isValid($normalized)) {
                throw InvalidIsrcException::invalidComponent($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIsrcException $exception) {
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
        } catch (InvalidIsrcException) {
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
        } catch (InvalidIsrcException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> No control, calendar or geographic evidence is inferred. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Local structural construction only: fixed USAAA20, one designation draw; now ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IsrcFaker::build(Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function getPrefixCode(): string
    {
        return substr($this->value(), 0, 5);
    }

    /** Two-digit assignment year, independent of recording date. */
    public function getReferenceYearCode(): string
    {
        return substr($this->value(), 5, 2);
    }

    public function getDesignationCode(): string
    {
        return substr($this->value(), 7, 5);
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] IsrcFormat $format = IsrcFormat::Raw): string
    {
        return match ($format) {
            IsrcFormat::Raw => $this->value,
            IsrcFormat::Masked => Mask::window($this->value, 1, 10),
            IsrcFormat::Separated => substr($this->value, 0, 2).'-'.substr($this->value, 2, 3)
                .'-'.substr($this->value, 5, 2).'-'.substr($this->value, 7),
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
