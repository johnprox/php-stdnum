<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FJ;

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

/** Fijian taxpayer identification number (docs/reference/fj.md#fj-tin-provenance). */
#[NumberType(iso: Iso::FJ, kind: Kind::Tax, name: 'Fijian taxpayer identification number', localName: 'Taxpayer Identification Number', abbreviation: 'TIN', additionalKinds: [Kind::Company, Kind::Person], id: 'fj.tin')]
final readonly class Tin implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTinException::inputTooLarge($value);
        }
        // FRCA's historical presentation uses three hyphens at fixed positions.
        if (preg_match('/\A[0-9]{2}-[0-9]{5}-[0-9]-[0-9]\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTinException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length !== 9 && $length !== 10) {
            throw InvalidTinException::invalidLength($value);
        }
        if ($length === 10 && ! str_starts_with($value, '29')) {
            throw InvalidTinException::invalidComponent($value);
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
        } catch (InvalidTinException) {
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
        } catch (InvalidTinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Fiji’s ten-digit TPOS tax series. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('29%08d', Fake::rng($seed)->nextInt(0, 99_999_999)));
    }

    public function getRegistrationPrefix(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function usesTposFormat(): bool
    {
        return strlen($this->value()) === 10;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Fijian taxpayer identification number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TinFormat $format = TinFormat::Raw): string
    {
        return match ($format) {
            TinFormat::Raw => $this->value(),
            TinFormat::Masked => Mask::window($this->value()),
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
