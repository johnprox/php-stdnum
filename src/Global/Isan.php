<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Internal\IsanChecksum;
use Stdnum\Global\Internal\IsanFaker;
use Stdnum\Global\Internal\IsanStructure;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * ISAN checked text; local structure never proves work/version registration.
 * [UNSOURCED:global-isan-allocation-unchecked] arithmetic accepts unknown allocations.
 * Sources, rules and limitations: docs/reference/publications-and-products.md#global-isan-provenance.
 *
 * @link https://www.iso.org/standard/83123.html Current ISO2023 identity and structure
 * @link https://isan.org/docs/isan_check_digit_calculation_v2.0.pdf Agency v2.0,23February2007,pp4–7:MOD37,36
 * @link https://www.isan.org/docs/isan_user_guide.pdf User Guide v2.4,5September2016,sections2.1–2.2
 */
#[GlobalNumberType(kind: Kind::AudiovisualWork, name: 'International Standard Audiovisual Number', abbreviation: 'ISAN', id: 'global.isan')]
final readonly class Isan implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIsanException::inputTooLarge($value);
            }
            $normalized = IsanStructure::normalize($value);
            if (! IsanChecksum::isValid($normalized)) {
                throw InvalidIsanException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIsanException $exception) {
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
        } catch (InvalidIsanException) {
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
        } catch (InvalidIsanException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Arithmetic only; never allocation or work/version existence. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Synthetic local arithmetic only; no assignment or uniqueness guarantee. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IsanFaker::build(Fake::rng($seed)));
    }

    /** Retain the work check in text, excluding it from the version check calculation. */
    public function toVisan(#[\SensitiveParameter] string $version): Visan
    {
        if (strlen($version) !== 8 || ! ctype_xdigit($version)) {
            throw new InvalidArgumentException('A V-ISAN version requires eight hexadecimal digits.');
        }
        $version = strtoupper($version);
        $control = IsanChecksum::checkDigit(substr($this->value, 0, 16).$version);

        return new Visan($this->value.$version.$control);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function getRoot(): string
    {
        return substr($this->value, 0, 12);
    }

    public function getEpisode(): string
    {
        return substr($this->value, 12, 4);
    }

    public function format(#[\SensitiveParameter] IsanFormat $format = IsanFormat::Raw): string
    {
        return match ($format) {
            IsanFormat::Raw => $this->value,
            IsanFormat::Masked => Mask::window($this->value, 1, 15),
            IsanFormat::Separated => implode('-', str_split(substr($this->value, 0, 16), 4)).'-'.$this->value[16],
            IsanFormat::Printed => 'ISAN '.$this->format(IsanFormat::Separated),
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
