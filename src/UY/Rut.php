<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\UY;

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
 * Uruguayan taxpayer registration number.
 *
 * @see https://www.gub.uy/direccion-general-impositiva/comunicacion/noticias/nueva-numeracion-del-rut
 * @see docs/reference/uy.md#uy-rut-provenance
 */
#[NumberType(iso: Iso::UY, kind: Kind::Tax, name: 'Uruguayan taxpayer registration number', localName: 'Registro Único Tributario', abbreviation: 'RUT', additionalKinds: [Kind::Person, Kind::Company], id: 'uy.rut')]
final readonly class Rut implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRutException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidRutException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidRutException::invalidLength($value);
        }
        if (substr($value, 8, 3) !== '001') {
            throw InvalidRutException::invalidComponent($value);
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
        } catch (InvalidRutException) {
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
        } catch (InvalidRutException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Office 22, six synthetic serial digits, fixed 001 and an opaque verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('22%06d001%d', $rng->nextInt(0, 999_999), $rng->nextInt(0, 9)));
    }

    public function getRegistrationPrefix(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getSequenceNumber(): string
    {
        return substr($this->value(), 2, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[11];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('RUT has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RutFormat $format = RutFormat::Raw): string
    {
        return match ($format) {
            RutFormat::Raw => $this->value(),
            RutFormat::Masked => Mask::window($this->value()),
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
