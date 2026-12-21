<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PK;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Pakistani FBR-issued national tax number (docs/reference/pk.md#pk-ntn-provenance). */
#[NumberType(iso: Iso::PK, kind: Kind::Tax, name: 'Pakistani FBR-issued national tax number', localName: 'National Tax Number', abbreviation: 'NTN', additionalKinds: [Kind::Person, Kind::Company], id: 'pk.ntn')]
final readonly class Ntn implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNtnException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]{7}(?:-?[0-9])?\z/D', $value) !== 1) {
            if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) === 1 && strlen($value) !== 8) {
                throw InvalidNtnException::invalidLength($value);
            }
            throw InvalidNtnException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(substr($value, 0, 7));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNtnException) {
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
        } catch (InvalidNtnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The numeric FBR company/AOP base without its reporting suffix. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('%07d', Fake::rng($seed)->nextInt(0, 9_999_999)));
    }

    /** SBP eight-digit ITRS field. The reporting check is supplied externally and remains unverified. */
    public function toNumericItrs(#[\SensitiveParameter] string $checkDigit): ?string
    {
        if (preg_match('/\A[0-9]\z/D', $checkDigit) !== 1) {
            throw new InvalidArgumentException('The NTN reporting check requires a single ASCII digit.');
        }
        $base = $this->value();

        return ctype_digit($base) ? $base.$checkDigit : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NTN number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NtnFormat $format = NtnFormat::Raw): string
    {
        return match ($format) {
            NtnFormat::Raw => $this->value(),
            NtnFormat::Masked => Mask::window($this->value()),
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
