<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AR;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Argentine national identity document number (docs/reference/ar.md#ar-dni-provenance).
 *
 * @see https://www.argentina.gob.ar/interior/renaper
 */
#[NumberType(iso: Iso::AR, kind: Kind::Person, name: 'Argentine national identity document number', localName: 'Documento Nacional de Identidad', abbreviation: 'DNI', id: 'ar.dni')]
final readonly class Dni implements EncodesSex, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidDniException::inputTooLarge($value);
        }
        if (preg_match('/\A([FM]?)([0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)\z/', $value, $match) !== 1) {
            throw InvalidDniException::invalidFormat($value);
        }
        $prefix = $match[1];
        $digits = str_replace('.', '', $match[2]);
        if (strlen($digits) > 8) {
            throw InvalidDniException::invalidLength($value);
        }
        if ($prefix !== '' && (int) $digits >= 10_000_000) {
            throw InvalidDniException::invalidComponent($value);
        }
        // RENAPER assigned this block exclusively to provisional CUIL/CUIT.
        if (strlen($digits) === 8 && $digits[0] === '6') {
            throw InvalidDniException::invalidComponent($value);
        }
        $this->number = new SensitiveParameterValue($prefix.$digits);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidDniException) {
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
        } catch (InvalidDniException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The documented modern series beginning at seventy million. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('70%06d', Fake::rng($seed)->nextInt(0, 999_999)));
    }

    public function registrationPrefix(): ?string
    {
        $first = $this->value()[0];

        return $first === 'F' || $first === 'M' ? $first : null;
    }

    public function registrationDigits(): string
    {
        return $this->registrationPrefix() === null ? $this->value() : substr($this->value(), 1);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Dni has no canonical text.');
        }

        return $value;
    }

    /** RENAPER field 10 on a prefixed matrícula below ten million. */
    public function encodedSex(): ?EncodedSex
    {
        return match ($this->registrationPrefix()) {
            'F' => EncodedSex::Female,
            'M' => EncodedSex::Male,
            default => null,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] DniFormat $format = DniFormat::Raw): string
    {
        return match ($format) {
            DniFormat::Raw => $this->value(),
            DniFormat::Masked => Mask::window($this->value()),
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
