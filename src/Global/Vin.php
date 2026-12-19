<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Vehicle Identification Number (ISO 3779 documentary profile). See global.vin for its source and scope. */
#[GlobalNumberType(kind: Kind::Object, name: 'Vehicle Identification Number (ISO 3779 documentary profile)', abbreviation: 'VIN', id: 'global.vin')]
final readonly class Vin implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidVinException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-HJ-NPR-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidVinException::invalidFormat($value);
        }
        if (strlen($value) !== 17) {
            throw InvalidVinException::invalidLength($value);
        }
        if (! ctype_digit(substr($value, -4))) {
            throw InvalidVinException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidVinException) {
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
        } catch (InvalidVinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static('VFR1331AA40'.sprintf('%06d', Fake::rng($seed)->nextInt(0, 999999)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Vin has no canonical text.');
        }

        return $value;
    }

    /** World manufacturer identifier section. */
    public function wmi(): string
    {
        return substr($this->value(), 0, 3);
    }

    /** Low-volume candidate under the NSAI layout, without inferring maker or volume. */
    public function extendedWmi(): ?string
    {
        $wmi = $this->wmi();

        return $wmi[2] === '9' ? $wmi.substr($this->vis(), 2, 3) : null;
    }

    /** Vehicle descriptor section. */
    public function vds(): string
    {
        return substr($this->value(), 3, 6);
    }

    /** Vehicle indicator section. */
    public function vis(): string
    {
        return substr($this->value(), 9, 8);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] VinFormat $format = VinFormat::Raw): string
    {
        return match ($format) {
            VinFormat::Raw => $this->value(),
            VinFormat::Masked => Mask::window($this->value()),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->format();
    }

    public function __toString(): string
    {
        return $this->format();
    }

    /** @return array<never, never> */
    public function __debugInfo(): array
    {
        return [];
    }
}
