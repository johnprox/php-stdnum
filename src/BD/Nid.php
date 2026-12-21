<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BD;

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
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Bangladeshi National Identity Card number (docs/reference/bd.md#bd-nid-provenance). */
#[NumberType(iso: Iso::BD, kind: Kind::Person, name: 'Bangladeshi National Identity Card number', localName: 'জাতীয় পরিচয়পত্র নম্বর', abbreviation: 'NID', id: 'bd.nid')]
final readonly class Nid implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNidException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidNidException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [10, 13, 17], true)) {
            throw InvalidNidException::invalidLength($value);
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
        } catch (InvalidNidException) {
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
        } catch (InvalidNidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ten-digit smart card profile with an opaque final position. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%09d%d', $rng->nextInt(0, 999_999_999), $rng->nextInt(0, 9)));
    }

    public function birthYearDigits(): ?string
    {
        $value = $this->value();

        return strlen($value) === 17 ? substr($value, 0, 4) : null;
    }

    public function districtCode(): ?string
    {
        return $this->laminatedCode(-13, 2);
    }

    public function rmoCode(): ?string
    {
        return $this->laminatedCode(-11, 1);
    }

    public function thanaOrUpazilaCode(): ?string
    {
        return $this->laminatedCode(-10, 2);
    }

    public function wardOrUnionCode(): ?string
    {
        return $this->laminatedCode(-8, 2);
    }

    public function checkDigit(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? $value[9] : null;
    }

    private function laminatedCode(#[\SensitiveParameter] int $offset, #[\SensitiveParameter] int $length): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? null : substr($value, $offset, $length);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NID has no canonical text.');
        }

        return $value;
    }

    /** Defence Finance input for a thirteen-digit NID, with the supplied four year digits. */
    public function toNid17(#[\SensitiveParameter] string $birthYear): ?self
    {
        if (preg_match('/\A[0-9]{4}\z/', $birthYear) !== 1) {
            throw new InvalidArgumentException('The NID birth year requires four ASCII digits.');
        }

        return strlen($this->value()) === 13 ? new self($birthYear.$this->value()) : null;
    }

    /** Remove the year only for comparison with a known older laminated-card number. */
    public function toNid13Candidate(): ?self
    {
        return strlen($this->value()) === 17 ? new self(substr($this->value(), 4)) : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NidFormat $format = NidFormat::Raw): string
    {
        return match ($format) {
            NidFormat::Raw => $this->value(),
            NidFormat::Masked => Mask::window($this->value()),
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
