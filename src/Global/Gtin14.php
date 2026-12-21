<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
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
 * GTIN-14 decimal representation and GS1 MOD10, preserving every zero.
 * Prefix allocation, licensing, product existence and barcode interpretation
 * are outside this structural contract. No manufacturer or country is inferred.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-gtin14-provenance.
 *
 * @link https://ref.gs1.org/standards/genspecs/26.0.0/ GS1 General Specifications 26.0, sections 1.3.1 and 7.9.1
 * @link https://ref.gs1.org/guidelines/2d-in-retail/1.1.0/ GS1 retail format examples, table 4-2
 */
#[GlobalNumberType(kind: Kind::Product, name: 'Global Trade Item Number (GTIN-14)', abbreviation: 'GTIN-14', id: 'global.gtin14')]
final readonly class Gtin14 implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidGtin14Exception::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidGtin14Exception::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 14) {
                throw InvalidGtin14Exception::invalidLength($normalized);
            }
            if (! GtinChecksum::isValid($normalized)) {
                throw InvalidGtin14Exception::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidGtin14Exception $exception) {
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
        } catch (InvalidGtin14Exception) {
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
        } catch (InvalidGtin14Exception $exception) {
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
        return new static(GtinFaker::build(14, Fake::rng($seed)));
    }

    /** Request a known source width. Zero filler alone cannot establish that width. */
    public function toGtin8(): ?Gtin8
    {
        return str_starts_with($this->value, '000000') ? new Gtin8(substr($this->value, 6)) : null;
    }

    /** Recover twelve positions only if both leading positions are zero. */
    public function toGtin12(): ?Gtin12
    {
        return str_starts_with($this->value, '00') ? new Gtin12(substr($this->value, 2)) : null;
    }

    /** Remove one zero filler. A grouping or variable-measure indicator returns null. */
    public function toGtin13(): ?Gtin13
    {
        return $this->value[0] === '0' ? new Gtin13(substr($this->value, 1)) : null;
    }

    /**
     * Group an eligible fixed-measure trade item using its assigned indicator (GS1 §2.1.7.2).
     * The caller establishes the trade item and packaging context.
     *
     * @throws InvalidArgumentException For indicators outside 1–8 or restricted circulation numbers.
     */
    public static function forGrouping(
        #[\SensitiveParameter] Gtin8|Gtin12|Gtin13 $item,
        #[\SensitiveParameter] int $indicator,
    ): self {
        if ($indicator < 1 || $indicator > 8) {
            throw new InvalidArgumentException('A fixed-measure grouping requires a GS1 indicator from 1 to 8.');
        }
        // GS1 26.0 tables 1-4 to 1-6. In thirteen positions U.P.C. prefixes
        // 2 and 4 become 02 and 04. Five filler zeros leave a GS1-8 prefix.
        // This also covers the seven-zero company range (U.P.C. 000000).
        $digits = substr($item->toGtin14()->value, 1);
        if (str_starts_with($digits, '2') || str_starts_with($digits, '02') || str_starts_with($digits, '04')
            || str_starts_with($digits, '000000') || str_starts_with($digits, '000002')) {
            throw new InvalidArgumentException('Restricted circulation numbers cannot identify items in a GTIN-14 grouping.');
        }
        $body = $indicator.substr($digits, 0, 12);

        return new self($body.GtinChecksum::checkDigit($body));
    }

    /** Recover the arithmetic base in 14 positions, without inferring packaging contents. */
    public function groupingBase(): ?self
    {
        if ($this->value[0] === '0' || $this->value[0] === '9') {
            return null;
        }
        $body = '0'.substr($this->value, 1, 12);

        return new self($body.GtinChecksum::checkDigit($body));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] Gtin14Format $format = Gtin14Format::Raw): string
    {
        return match ($format) {
            Gtin14Format::Raw => $this->value,
            Gtin14Format::Masked => Mask::window($this->value, 1, 12),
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
