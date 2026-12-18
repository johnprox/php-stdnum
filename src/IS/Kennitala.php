<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IS;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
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

/** Icelandic civil and enterprise register number (docs/reference/is.md#is-kennitala-provenance). */
#[NumberType(iso: Iso::IS, kind: Kind::Person, name: 'Icelandic identification number', localName: 'Kennitala', additionalKinds: [Kind::Company, Kind::Tax], id: 'is.kennitala')]
final readonly class Kennitala implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Fictional test records published by Registers Iceland in the 2026 transition. */
    private const array TEST_NUMBERS = [
        '2811913049', '0209804299', '0404044400', '1005148220', '2412198560', '3003228340',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidKennitalaException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            $number = $value;
        } elseif (preg_match('/\A[0-9]{6}-[0-9]{4}\z/D', $value) === 1) {
            $number = str_replace('-', '', $value);
        } else {
            throw InvalidKennitalaException::invalidFormat($value);
        }
        if (strlen($number) !== 10) {
            throw InvalidKennitalaException::invalidLength($value);
        }
        // The company register offsets its day by forty. Personal registrations
        // span two control regimes whose issuance dates cannot be read from the ID.
        if (self::inEntityBand($number)) {
            $sum = Weighted::sum($number, [3, 2, 7, 6, 5, 4, 3, 2, 1]);
            if ($sum % 11 !== 0) {
                throw InvalidKennitalaException::invalidChecksum($value);
            }
        }
        $this->number = new SensitiveParameterValue($number);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidKennitalaException) {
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
        } catch (InvalidKennitalaException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Select one unchanged issuer-designated test number with a single local draw. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(self::TEST_NUMBERS[Fake::rng($seed)->nextInt(0, count(self::TEST_NUMBERS) - 1)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Kennitala has no canonical text.');
        }

        return $value;
    }

    /** Raw date field, preserving the entity offset and exceptional values. */
    public function dateCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    /** Whether the day is in the ordinary entity band. Other values do not prove personal registration. */
    public function usesEntityDayOffset(): bool
    {
        return self::inEntityBand($this->value());
    }

    private static function inEntityBand(#[\SensitiveParameter] string $number): bool
    {
        $day = (int) substr($number, 0, 2);

        return $day >= 41 && $day <= 71;
    }

    /** The ninth position is a verifier in the entity band. Other series span two regimes. */
    public function checkDigit(): ?string
    {
        return $this->usesEntityDayOffset() ? $this->value()[8] : null;
    }

    /** Supplied tenth position, including exceptional codes. No century resolution. */
    public function centuryCode(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] KennitalaFormat $format = KennitalaFormat::Raw): string
    {
        return match ($format) {
            KennitalaFormat::Raw => $this->value(),
            KennitalaFormat::Masked => Mask::window($this->value()),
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
