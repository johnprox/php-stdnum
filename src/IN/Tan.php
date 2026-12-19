<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IN;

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

/** Indian Tax Deduction and Collection Account Number, current series (docs/reference/in.md#in-tan-provenance). */
#[NumberType(iso: Iso::IN, kind: Kind::Tax, name: 'Indian Tax Deduction and Collection Account Number', abbreviation: 'TAN', id: 'in.tan')]
final readonly class Tan implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTanException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidTanException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidTanException::invalidLength($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[A-Z]{4}[0-9]{5}[A-Z]\z/D', $value) !== 1) {
            throw InvalidTanException::invalidFormat($value);
        }
        if (substr($value, 4, 5) === '00000') {
            throw InvalidTanException::invalidComponent($value);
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
        } catch (InvalidTanException) {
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
        } catch (InvalidTanException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Mumbai MUMN profile with a nonzero serial and opaque terminal letter. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('MUMN%05d', $rng->nextInt(1, 99_999)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function jurisdictionCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function nameInitial(): string
    {
        return $this->value()[3];
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 4, 5);
    }

    public function controlLetter(): string
    {
        return $this->value()[9];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('TAN has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TanFormat $format = TanFormat::Raw): string
    {
        return match ($format) {
            TanFormat::Raw => $this->value(),
            TanFormat::Masked => Mask::window($this->value()),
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
