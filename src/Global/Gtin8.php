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
 * GTIN-8 decimal representation and GS1 MOD10, preserving every zero.
 * Prefix allocation, licensing, product existence and barcode interpretation
 * are outside this structural contract. No manufacturer or country is inferred.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-gtin8-provenance.
 *
 * @link https://ref.gs1.org/standards/genspecs/26.0.0/ GS1 General Specifications 26.0, sections 1.3.1 and 7.9.1
 * @link https://ref.gs1.org/guidelines/2d-in-retail/1.1.0/ GS1 retail format examples, table 4-2
 */
#[GlobalNumberType(kind: Kind::Product, name: 'Global Trade Item Number (GTIN-8)', abbreviation: 'GTIN-8', id: 'global.gtin8')]
final readonly class Gtin8 implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidGtin8Exception::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidGtin8Exception::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8) {
                throw InvalidGtin8Exception::invalidLength($normalized);
            }
            if (! GtinChecksum::isValid($normalized)) {
                throw InvalidGtin8Exception::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidGtin8Exception $exception) {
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
        } catch (InvalidGtin8Exception) {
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
        } catch (InvalidGtin8Exception $exception) {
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
        return new static(GtinFaker::build(8, Fake::rng($seed)));
    }

    /** The same item in a 14-position GS1 field, preserving the existing check digit. */
    public function toGtin14(): Gtin14
    {
        return new Gtin14('000000'.$this->value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] Gtin8Format $format = Gtin8Format::Raw): string
    {
        return match ($format) {
            Gtin8Format::Raw => $this->value,
            Gtin8Format::Masked => Mask::window($this->value, 1, 6),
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
