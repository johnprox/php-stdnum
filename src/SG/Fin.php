<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SG;

use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Singapore Foreign Identification Number, checked through its public lexical envelope.
 *
 * @see docs/reference/sg.md#sg-fin-provenance
 */
#[NumberType(iso: Iso::SG, kind: Kind::Person, name: 'Singapore Foreign Identification Number', abbreviation: 'FIN', additionalKinds: [Kind::Tax], id: 'sg.fin')]
final readonly class Fin implements SemanticExtractor, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidFinException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidFinException::invalidFormat($value);
        }
        if (strlen($value) !== 9) {
            throw InvalidFinException::invalidLength($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[FGM][0-9]{7}[A-Z]\z/D', $value) !== 1) {
            throw InvalidFinException::invalidFormat($value);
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
        } catch (InvalidFinException) {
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
        } catch (InvalidFinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public function seriesCode(): string
    {
        return $this->value()[0];
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 1, 7);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('FIN has no canonical text.');
        }

        return $value;
    }

    /** Supplied character. The parser does not verify its calculation. */
    public function controlLetter(): string
    {
        return $this->value()[8];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] FinFormat $format = FinFormat::Raw): string
    {
        return match ($format) {
            FinFormat::Raw => $this->value(),
            FinFormat::Masked => Mask::window($this->value()),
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
