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

/**
 * Indian Elector Photo Identity Card number (standard FUSN series) (docs/reference/in.md#in-epic-provenance).
 *
 * @see https://ceotripura.nic.in/sites/default/files/2024-01/MANUAL20ELECTORAL%2520ROLLS.pdf
 * @see docs/reference/in.md#in-epic-provenance
 */
#[NumberType(iso: Iso::IN, kind: Kind::Person, name: 'Indian Elector Photo Identity Card number (standard FUSN series)', abbreviation: 'EPIC', additionalKinds: [Kind::Document], id: 'in.epic')]
final readonly class Epic implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEpicException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidEpicException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidEpicException::invalidLength($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[A-Z]{3}[0-9]{7}\z/D', $value) !== 1) {
            throw InvalidEpicException::invalidFormat($value);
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
        } catch (InvalidEpicException) {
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
        } catch (InvalidEpicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Illustrated ABC series with six synthetic digits and a lexical final digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('ABC%06d%d', $rng->nextInt(0, 999_999), $rng->nextInt(0, 9)));
    }

    public function fusnCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 3, 6);
    }

    public function checkDigit(): string
    {
        return $this->value()[9];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('EPIC has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EpicFormat $format = EpicFormat::Raw): string
    {
        return match ($format) {
            EpicFormat::Raw => $this->value(),
            EpicFormat::Masked => Mask::window($this->value()),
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
