<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RS;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Iso7064Mod11_10;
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
 * Serbian nine-digit tax identification number (docs/reference/rs.md#rs-pib-provenance).
 *
 * @see https://purs.gov.rs/upload/media/2025/2/4/368701/Pravilnikoporeskomidentifikacionombroju-1.pdf
 */
#[NumberType(iso: Iso::RS, kind: Kind::Tax, name: 'Serbian nine-digit tax identification number', localName: 'Poreski identifikacioni broj', abbreviation: 'PIB', additionalKinds: [Kind::Company, Kind::Person], id: 'rs.pib')]
final readonly class Pib implements Detectable, SemanticExtractor, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPibException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidPibException::invalidFormat($value);
        }
        if (strlen($value) !== 9) {
            throw InvalidPibException::invalidLength($value);
        }
        // Article 2 starts the eight-digit registration sequence at 10000001.
        if (substr($value, 0, 8) < '10000001') {
            throw InvalidPibException::invalidComponent($value);
        }
        if (! Iso7064Mod11_10::isValid($value)) {
            throw InvalidPibException::invalidChecksum($value);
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
        } catch (InvalidPibException) {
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
        } catch (InvalidPibException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = (string) Fake::rng($seed)->nextInt(10_000_001, 99_999_999);

        return new static($serial.Iso7064Mod11_10::checkDigit($serial));
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 0, 8);
    }

    public function checkDigit(): string
    {
        return $this->value()[8];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('PIB has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PibFormat $format = PibFormat::Raw): string
    {
        return match ($format) {
            PibFormat::Raw => $this->value(),
            PibFormat::Masked => Mask::window($this->value()),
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
