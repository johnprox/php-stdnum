<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** IATA Resolution 600a airline air waybill number (docs/reference/international.md#global-air-waybill-provenance). */
#[GlobalNumberType(kind: Kind::Document, name: 'IATA airline air waybill number', abbreviation: 'AWB', id: 'global.air_waybill')]
final readonly class AirWaybill implements SemanticExtractor, Detectable, Fakeable, Formattable, SensitiveIdentifier, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidAirWaybillException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{3}-?[0-9]{4} ?[0-9]{4}\z/D', $value) === 1) {
            $value = str_replace(['-', ' '], '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidAirWaybillException::invalidFormat($value);
        }
        if (strlen($value) !== 11) {
            throw InvalidAirWaybillException::invalidLength($value);
        }
        if ((int) substr($value, 3, 7) % 7 !== (int) $value[10]) {
            throw InvalidAirWaybillException::invalidChecksum($value);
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
        } catch (InvalidAirWaybillException) {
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
        } catch (InvalidAirWaybillException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Structural serial fixtures under the documented mock-carrier prefix only. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $serial = Fake::rng($seed)->nextInt(0, 9_999_999);

        return new static('000'.str_pad((string) $serial, 7, '0', STR_PAD_LEFT).($serial % 7));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Air waybill number has no canonical text.');
        }

        return $value;
    }

    public function carrierCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    /** Eight digits, including the final control. */
    public function serialNumber(): string
    {
        return substr($this->value(), 3, 8);
    }

    public function checkDigit(): string
    {
        return $this->value()[10];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] AirWaybillFormat $format = AirWaybillFormat::Raw): string
    {
        $value = $this->value();

        return match ($format) {
            AirWaybillFormat::Raw => $value,
            AirWaybillFormat::Masked => Mask::window($value),
            AirWaybillFormat::Separated => substr($value, 0, 3).'-'.substr($value, 3),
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
