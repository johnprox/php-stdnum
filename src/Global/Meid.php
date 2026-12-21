<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Mobile Equipment Identifier (docs/reference/international.md#global-meid-provenance). */
#[GlobalNumberType(kind: Kind::Object, name: 'Mobile Equipment Identifier', abbreviation: 'MEID', id: 'global.meid')]
final readonly class Meid implements BranchCorroborated, Detectable, SensitiveIdentifier, Formattable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    private bool $checked;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidMeidException::inputTooLarge($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\AURN:3GPP2:MEID:([0-9A-F]{8})-([0-9A-F]{6})\z/D', $value, $parts) === 1) {
            $value = $parts[1].$parts[2];
        } elseif (preg_match('/\A(?:[0-9A-F]{2} ){6}[0-9A-F]{2}\z/D', $value) === 1
            || preg_match('/\A[0-9]{5} [0-9]{5} [0-9]{4} [0-9]{4}\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (! ctype_xdigit($value)) {
            throw InvalidMeidException::invalidFormat($value);
        }

        $spelling = $value;
        $width = strlen($value);
        $this->checked = $width === 15 || $width === 19;
        if ($width === 18 || $width === 19) {
            if (! ctype_digit($value)) {
                throw InvalidMeidException::invalidFormat($value);
            }
            $manufacturer = (int) substr($value, 0, 10);
            $serial = (int) substr($value, 10, 8);
            if ($manufacturer > 0xFFFFFFFF || $serial > 0xFFFFFF) {
                throw InvalidMeidException::invalidComponent($value);
            }
            $value = sprintf('%08X%06X', $manufacturer, $serial);
        } elseif ($width === 14 || $width === 15) {
            $value = substr($value, 0, 14);
        } else {
            throw InvalidMeidException::invalidLength($value);
        }

        if (preg_match('/\A(?:[A-F][0-9A-F]{13}|9[789][0-9]{12})\z/D', $value) !== 1) {
            throw InvalidMeidException::invalidComponent($value);
        }
        if ($this->checked) {
            $expected = $width === 19 ? (string) Luhn::checkDigit(substr($spelling, 0, 18)) : self::checkDigit($value);
            if ($expected !== $spelling[-1]) {
                throw InvalidMeidException::invalidChecksum($spelling);
            }
        }
        $this->number = new SensitiveParameterValue($value);
    }

    private static function checkDigit(#[\SensitiveParameter] string $body): string
    {
        if (ctype_digit($body)) {
            return (string) Luhn::checkDigit($body);
        }

        // Annex B adds the two hex digits of each doubled alternate nibble.
        $sum = 0;
        foreach (str_split($body) as $index => $nibble) {
            $digit = intval($nibble, 16);
            if ($index % 2 === 1) {
                $digit *= 2;
                $digit = intdiv($digit, 16) + ($digit % 16);
            }
            $sum += $digit;
        }

        return '0123456789ABCDEF'[(-$sum) & 15];
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidMeidException) {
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
        } catch (InvalidMeidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** @return list<Corroboration> */
    public function corroborations(): array
    {
        return $this->checked ? self::corroboration() : [];
    }

    /** Shared RR 99 multimode digits with the IMEI display check (TIA MEID FAQ, question 26). */
    public function toImei(): ?Imei
    {
        $body = $this->value();

        return str_starts_with($body, '99') ? new Imei($body.self::checkDigit($body)) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Mobile Equipment Identifier has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    /** Eight hexadecimal digits in the URN field, regardless of the allocation scheme. */
    public function urnManufacturerCode(): string
    {
        return substr($this->value(), 0, 8);
    }

    /** Six digits in the URN serial field. Segmented allocations use only the last five. */
    public function urnSerialNumber(): string
    {
        return substr($this->value(), 8);
    }

    public function format(#[\SensitiveParameter] MeidFormat $format = MeidFormat::Raw): string
    {
        return match ($format) {
            MeidFormat::Raw => $this->value(),
            MeidFormat::Masked => Mask::window($this->value()),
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

    /** Include the control digit when the input supplied one.
     *
     * @return array{value: string}
     */
    public function __serialize(): array
    {
        return ['value' => $this->checked ? $this->compact().self::checkDigit($this->compact()) : $this->compact()];
    }
}
