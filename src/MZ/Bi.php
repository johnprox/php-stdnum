<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MZ;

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

/** Mozambican civil identification number (docs/reference/mz.md#mz-bi-provenance). */
#[NumberType(iso: Iso::MZ, kind: Kind::Person, name: 'Mozambican civil identification number', localName: 'Número do Bilhete de Identidade', abbreviation: 'BI', id: 'mz.bi')]
final readonly class Bi implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBiException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidBiException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [7, 10, 13], true)) {
            throw InvalidBiException::invalidLength($value);
        }
        if (preg_match('/\A(?:[0-9]{7}|[0-9]{9}[A-Z]|[0-9]{12}[0-9A-Z])\z/D', $value) !== 1) {
            throw InvalidBiException::invalidFormat($value);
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
        } catch (InvalidBiException) {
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
        } catch (InvalidBiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Modern visual field with prefix 1101 and a lexical uppercase final position. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('1101%08d', $rng->nextInt(0, 99_999_999)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Mozambican civil identification number has no canonical text.');
        }

        return $value;
    }

    public function usesModernLayout(): bool
    {
        return strlen($this->value()) === 13;
    }

    /** Positional code only. The edition and place of birth cannot be established. */
    public function provinceCode(): ?string
    {
        return $this->usesModernLayout() ? substr($this->value(), 0, 2) : null;
    }

    /** Positional code only. The edition and place of birth cannot be established. */
    public function districtCode(): ?string
    {
        return $this->usesModernLayout() ? substr($this->value(), 2, 2) : null;
    }

    public function sequenceNumber(): ?string
    {
        return $this->usesModernLayout() ? substr($this->value(), 4, 8) : null;
    }

    public function controlCharacter(): ?string
    {
        return $this->usesModernLayout() ? $this->value()[12] : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BiFormat $format = BiFormat::Raw): string
    {
        return match ($format) {
            BiFormat::Raw => $this->value(),
            BiFormat::Masked => Mask::window($this->value()),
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
