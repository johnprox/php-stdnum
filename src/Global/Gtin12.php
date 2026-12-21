<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Global\Internal\GtinChecksum;
use Stdnum\Global\Internal\GtinFaker;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * GTIN-12 decimal representation and GS1 MOD10, preserving every zero.
 * Prefix allocation, licensing, product existence and barcode interpretation
 * are outside this structural contract. No manufacturer or country is inferred.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-gtin12-provenance.
 *
 * @link https://ref.gs1.org/standards/genspecs/26.0.0/ GS1 General Specifications 26.0, sections 1.3.1 and 7.9.1
 * @link https://ref.gs1.org/guidelines/2d-in-retail/1.1.0/ GS1 retail format examples, table 4-2
 */
#[GlobalNumberType(kind: Kind::Product, name: 'Global Trade Item Number (GTIN-12)', abbreviation: 'GTIN-12', id: 'global.gtin12')]
final readonly class Gtin12 implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidGtin12Exception::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidGtin12Exception::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 12) {
                throw InvalidGtin12Exception::invalidLength($normalized);
            }
            if (! GtinChecksum::isValid($normalized)) {
                throw InvalidGtin12Exception::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidGtin12Exception $exception) {
            throw $exception->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidGtin12Exception) {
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
        } catch (InvalidGtin12Exception $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Mathematical control only, never GS1 allocation or product identity. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Structural decimal sampling and GS1 control only; now is ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(GtinFaker::build(12, Fake::rng($seed)));
    }

    /** The same item in a 14-position GS1 field, preserving the existing check digit. */
    public function toGtin14(): Gtin14
    {
        return new Gtin14('00'.$this->value);
    }

    /** UPC-A scanner output with an implied leading zero (GS1 §5.2.2.3). */
    public function toGtin13(): Gtin13
    {
        return new Gtin13('0'.$this->value);
    }

    /** GS1 §5.2.2.4.1. Return all eight printed positions, including zero and check. */
    public function toUpcE(): ?string
    {
        $digits = $this->value;
        if ($digits[0] !== '0') {
            return null;
        }

        // Four disjoint zero-suppression cases in the order of GS1 figures 5-15 to 5-18.
        $symbols = match (true) {
            $digits[10] >= '5' && substr($digits, 6, 4) === '0000' && $digits[5] !== '0'
                => substr($digits, 1, 5).$digits[10],
            substr($digits, 5, 5) === '00000' && $digits[4] !== '0'
                => substr($digits, 1, 4).$digits[10].'4',
            $digits[3] <= '2' && substr($digits, 4, 4) === '0000'
                => substr($digits, 1, 2).substr($digits, 8, 3).$digits[3],
            $digits[3] >= '3' && substr($digits, 4, 5) === '00000'
                => substr($digits, 1, 3).substr($digits, 9, 2).'3',
            default => null,
        };

        return $symbols === null ? null : '0'.$symbols.$digits[11];
    }

    /** Expand printed UPC-E digits only, including historical encodings (GS1 §7.10). */
    public static function tryFromUpcE(#[\SensitiveParameter] string $value): ?self
    {
        if (strlen($value) !== 8 || $value[0] !== '0' || ! ctype_digit($value)) {
            return null;
        }

        // GS1 table 5-7. The final symbol determines where the missing zeros go.
        $expanded = match ($value[6]) {
            '0', '1', '2' => substr($value, 0, 3).$value[6].'0000'.substr($value, 3, 3),
            '3' => substr($value, 0, 4).'00000'.substr($value, 4, 2),
            '4' => substr($value, 0, 5).'00000'.$value[5],
            default => substr($value, 0, 6).'0000'.$value[6],
        };

        return self::tryParse($expanded.$value[7]);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] Gtin12Format $format = Gtin12Format::Raw): string
    {
        return match ($format) {
            Gtin12Format::Raw => $this->value,
            Gtin12Format::Masked => Mask::window($this->value, 1, 10),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
