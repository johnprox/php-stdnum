<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AZ;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Azerbaijani taxpayer identification number (docs/reference/az.md#az-voen-provenance).
 *
 * @see https://www.taxes.gov.az/az/post/370
 */
#[NumberType(iso: Iso::AZ, kind: Kind::Tax, name: 'Azerbaijani taxpayer identification number', localName: 'Vergi ödəyicisinin eyniləşdirmə nömrəsi', abbreviation: 'VÖEN', additionalKinds: [Kind::Company, Kind::Person], id: 'az.voen')]
final readonly class Voen implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidVoenException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidVoenException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length !== 9 && $length !== 10) {
            throw InvalidVoenException::invalidLength($value);
        }
        if ($length === 10 && ! str_ends_with($value, '1') && ! str_ends_with($value, '2')) {
            throw InvalidVoenException::invalidComponent($value);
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
        } catch (InvalidVoenException) {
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
        } catch (InvalidVoenException $exception) {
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
        return new static(sprintf('%09d', Fake::rng($seed)->nextInt(1, 999_999_999)));
    }

    public function territoryCode(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? substr($value, 0, 2) : null;
    }

    public function serialNumber(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? substr($value, 2, 6) : null;
    }

    /** Supplied ninth digit of the modern layout, without algorithmic verification. */
    public function checkDigit(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? $value[8] : null;
    }

    public function holderTypeCode(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? $value[9] : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('VÖEN has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] VoenFormat $format = VoenFormat::Raw): string
    {
        return match ($format) {
            VoenFormat::Raw => $this->value(),
            VoenFormat::Masked => Mask::window($this->value()),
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
