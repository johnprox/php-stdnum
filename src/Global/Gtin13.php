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
use Stdnum\Global\Internal\IssnChecksum;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * GTIN-13 decimal representation and GS1 MOD10, preserving every zero.
 * Prefix allocation, licensing, product existence and barcode interpretation
 * are outside this structural contract. No manufacturer or country is inferred.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-gtin13-provenance.
 *
 * @link https://ref.gs1.org/standards/genspecs/26.0.0/ GS1 General Specifications 26.0, sections 1.3.1 and 7.9.1
 * @link https://ref.gs1.org/guidelines/2d-in-retail/1.1.0/ GS1 retail format examples, table 4-2
 */
#[GlobalNumberType(kind: Kind::Product, name: 'Global Trade Item Number (GTIN-13)', abbreviation: 'GTIN-13', id: 'global.gtin13')]
final readonly class Gtin13 implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidGtin13Exception::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidGtin13Exception::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 13) {
                throw InvalidGtin13Exception::invalidLength($normalized);
            }
            if (! GtinChecksum::isValid($normalized)) {
                throw InvalidGtin13Exception::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidGtin13Exception $exception) {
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
        } catch (InvalidGtin13Exception) {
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
        } catch (InvalidGtin13Exception $exception) {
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
        return new static(GtinFaker::build(13, Fake::rng($seed)));
    }

    /** The same item in a 14-position GS1 field, preserving the existing check digit. */
    public function toGtin14(): Gtin14
    {
        return new Gtin14('0'.$this->value);
    }

    /** Interpret a known UPC-A scanner field, removing just its implied zero. */
    public function toGtin12(): ?Gtin12
    {
        return $this->value[0] === '0' ? new Gtin12(substr($this->value, 1)) : null;
    }

    /** Bookland representation. The ISBN parser excludes the 9790 music block. */
    public function toIsbn13(): ?Isbn13
    {
        return Isbn13::tryParse($this->value);
    }

    /** The 9790 notated music representation, without an assignment check. */
    public function toIsmn(): ?Ismn
    {
        return Ismn::tryParse($this->value);
    }

    /** Rebuild the omitted ISSN check. Keep serialPublicationVariant() to reconstruct this GTIN. */
    public function toIssn(): ?Issn
    {
        if (! str_starts_with($this->value, '977')) {
            return null;
        }
        $body = substr($this->value, 3, 7);

        return new Issn($body.IssnChecksum::checkDigit($body));
    }

    /** Two variant digits for a 977 serial publication, or null outside that prefix. */
    public function serialPublicationVariant(): ?string
    {
        return str_starts_with($this->value, '977') ? substr($this->value, 10, 2) : null;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] Gtin13Format $format = Gtin13Format::Raw): string
    {
        return match ($format) {
            Gtin13Format::Raw => $this->value,
            Gtin13Format::Masked => Mask::window($this->value, 1, 11),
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
