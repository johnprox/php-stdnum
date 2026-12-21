<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BA;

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
 * Bosnian and Herzegovinian taxpayer identification number (docs/reference/ba.md#ba-jib-provenance).
 *
 * @see https://pufbih.ba/v1/public/upload/zakoni/15052026PRAVILNIK%20O%20DODJELJIVANJU%20ID.pdf
 */
#[NumberType(iso: Iso::BA, kind: Kind::Tax, name: 'Bosnian and Herzegovinian taxpayer identification number', localName: 'Jedinstveni identifikacioni broj', abbreviation: 'JIB', additionalKinds: [Kind::Company, Kind::Person], id: 'ba.jib')]
final readonly class Jib implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidJibException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidJibException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidJibException::invalidLength($value);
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
        } catch (InvalidJibException) {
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
        } catch (InvalidJibException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** FBiH resident legal-person headquarters with two opaque control positions. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('4200%04d%d000%d', $rng->nextInt(0, 9_999), $rng->nextInt(0, 9), $rng->nextInt(0, 9)));
    }

    /** UIO Article 21 only. Exclude the separate Article 22–23 base. */
    public function toVat(): ?Vat
    {
        $value = $this->value();
        if ($value[0] !== '4' || $value[1] === '1') {
            return null;
        }

        return Vat::tryParse(substr($value, 1));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('JIB has no canonical text.');
        }

        return $value;
    }

    /** A documented layout, including its fixed zeros. Does not determine the issuer. */
    public function registrationSeries(): ?string
    {
        $number = $this->value();
        $prefix = substr($number, 0, 2);
        $series = substr($number, 0, 3);

        return match ($prefix) {
            '42', '43', '44', '45', '46', '48' => $prefix,
            '49' => match ($series) {
                '494', '498' => $series,
                '495', '496', '497' => substr($number, 9, 3) === '000' ? $series : null,
                default => null,
            },
            '50' => match ($series) {
                '500', '501', '502', '503', '504' => $number[11] === '0' ? $series : null,
                default => null,
            },
            '61', '62', '63' => substr($number, 8, 4) === '0000' ? $prefix : null,
            default => null,
        };
    }

    /** Fixed zero fillers on 495, 496 and 497 carry no unit information. */
    public function unitCode(): ?string
    {
        return match ($this->registrationSeries()) {
            '42', '43', '44', '45', '48', '494', '498' => substr($this->value(), 9, 3),
            default => null,
        };
    }

    public function sequenceNumber(): ?string
    {
        return match ($this->registrationSeries()) {
            '45' => substr($this->value(), 2, 6),
            '494', '495', '496', '497' => substr($this->value(), 3, 6),
            '498' => substr($this->value(), 3, 5),
            default => null,
        };
    }

    /** Three digits as printed, without assuming an ISO mapping. */
    public function countryCode(): ?string
    {
        return match ($this->registrationSeries()) {
            '61', '62', '63' => substr($this->value(), 5, 3),
            '500', '501', '502', '503', '504' => substr($this->value(), 3, 3),
            default => null,
        };
    }

    /** Only the terminal control. The District's own 46 layout is unresolved. */
    public function checkDigit(): ?string
    {
        return match ($this->registrationSeries()) {
            null, '46' => null,
            default => $this->value()[12],
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] JibFormat $format = JibFormat::Raw): string
    {
        return match ($format) {
            JibFormat::Raw => $this->value(),
            JibFormat::Masked => Mask::window($this->value()),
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
