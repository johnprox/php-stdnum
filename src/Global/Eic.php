<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** ENTSO-E Energy Identification Code. See global.eic for scope and allocation policy. */
#[GlobalNumberType(kind: Kind::Object, name: 'Energy Identification Code', abbreviation: 'EIC', id: 'global.eic')]
final readonly class Eic implements SemanticExtractor, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEicException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9A-Z][0-9A-Z-]*\z/D', $value) !== 1) {
            throw InvalidEicException::invalidFormat($value);
        }
        if (strlen($value) !== 16) {
            throw InvalidEicException::invalidLength($value);
        }
        if (preg_match('/\A[0-9]{2}[ATVWXYZ][0-9A-Z-]{12}[0-9A-Z]\z/D', $value) !== 1) {
            throw InvalidEicException::invalidFormat($value);
        }
        // The complete weighted word, including the verifier, is divisible by 37.
        $sum = 0;
        foreach (str_split($value) as $i => $character) {
            $sum += (int) strpos('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ-', $character) * (16 - $i);
        }
        if ($sum % 37 !== 0) {
            throw InvalidEicException::invalidChecksum($value);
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
        } catch (InvalidEicException) {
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
        } catch (InvalidEicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Eic has no canonical text.');
        }

        return $value;
    }

    public function issuingOfficeCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function objectTypeCode(): string
    {
        return $this->value()[2];
    }

    public function localCode(): string
    {
        return substr($this->value(), 3, 12);
    }

    public function checkCharacter(): string
    {
        return $this->value()[15];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EicFormat $format = EicFormat::Raw): string
    {
        return match ($format) {
            EicFormat::Raw => $this->value(),
            EicFormat::Masked => Mask::window($this->value()),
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
