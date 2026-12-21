<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SK;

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

/**
 * Slovak organization identification number, including qualified unit IČOs.
 * [UNSOURCED:sk-ico-control] No cross-period control predicate (docs/reference/sk.md#sk-ico-provenance).
 */
#[NumberType(iso: Iso::SK, kind: Kind::Company, name: 'Slovak organization identification number', localName: 'Identifikačné číslo organizácie', abbreviation: 'IČO', additionalKinds: [Kind::Person], id: 'sk.ico')]
final readonly class Ico implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIcoException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{2}(?:(?:[ \x{a0}][0-9]{3}){2}|(?: [0-9]{2}){3})\z/uD', $value) === 1) {
            $value = str_replace([' ', "\u{a0}"], '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidIcoException::invalidFormat($value);
        }
        $value = match (strlen($value)) {
            6 => '00'.$value,
            8, 12 => $value,
            default => throw InvalidIcoException::invalidLength($value),
        };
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
        } catch (InvalidIcoException) {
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
        } catch (InvalidIcoException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ordinary eight-digit field, including the unqualified terminal digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d', $rng->nextInt(0, 99_999_999)));
    }

    public function baseNumber(): string
    {
        return substr($this->value(), 0, 8);
    }

    /** First seven digits of the normalized eight-digit base, including any padding. */
    public function sequenceNumber(): string
    {
        return substr($this->baseNumber(), 0, 7);
    }

    /** Position eight of the normalized base. No control arithmetic is applied. */
    public function checkDigit(): string
    {
        return $this->baseNumber()[7];
    }

    public function unitReference(): ?string
    {
        $value = $this->value();

        return strlen($value) === 12 ? substr($value, 8) : null;
    }

    /** Discard the optional four-digit unit reference. */
    public function toBaseIco(): self
    {
        return new self($this->baseNumber());
    }

    /** Append or replace the four-digit unit reference without changing the base IČO. */
    public function withUnitReference(#[\SensitiveParameter] string $reference): self
    {
        if (preg_match('/\A[0-9]{4}\z/', $reference) !== 1) {
            throw new InvalidArgumentException('An IČO unit reference requires four ASCII digits.');
        }

        return new self($this->baseNumber().$reference);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('IČO has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] IcoFormat $format = IcoFormat::Raw): string
    {
        return match ($format) {
            IcoFormat::Raw => $this->value(),
            IcoFormat::Masked => Mask::window($this->value()),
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
