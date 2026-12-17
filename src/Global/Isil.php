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
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Library or related organization identifier (docs/reference/publications-and-products.md#global-isil-provenance). */
#[GlobalNumberType(kind: Kind::PublicIdentity, name: 'International Standard Identifier for Libraries and Related Organizations', abbreviation: 'ISIL', id: 'global.isil')]
final readonly class Isil implements Detectable, Fakeable, Formattable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIsilException::inputTooLarge($value);
        }
        $code = str_starts_with($value, 'ISIL ') ? substr($value, 5) : $value;
        if (preg_match('~\A([A-Za-z0-9]+)-([A-Za-z0-9/:-]+)\z~D', $code, $fields) !== 1) {
            throw InvalidIsilException::invalidFormat($value);
        }
        [, $prefix, $unit] = $fields;
        if (strlen($prefix) === 2 && ! ctype_alpha($prefix)) {
            throw InvalidIsilException::invalidFormat($value);
        }
        $prefix = strtoupper($prefix);
        // The National Library of Korea also publishes a 14-digit extended unit.
        $extended = $prefix === 'KR' && strlen($unit) === 14 && ctype_digit($unit);
        if (strlen($prefix) > 4 || (strlen($unit) > 11 && ! $extended)) {
            throw InvalidIsilException::invalidLength($value);
        }
        $this->value = $prefix.'-'.$unit;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidIsilException) {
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
        } catch (InvalidIsilException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Syntax does not corroborate registration or organizational status. */
    public static function corroboration(): array
    {
        return [];
    }

    /** The Korean extended ISIL for public libraries within area 011. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('KR-01011000000%03d', Fake::rng($seed)->nextInt(1, 999)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    /** Canonical allocation prefix, including non-country prefixes. */
    public function getPrefix(): string
    {
        return explode('-', $this->value, 2)[0];
    }

    /** Local case, punctuation and leading zeros are significant. */
    public function getUnitIdentifier(): string
    {
        return explode('-', $this->value, 2)[1];
    }

    public function getKoreanOrganizationTypeCode(): ?string
    {
        $unit = $this->koreanUnit();

        return $unit === null ? null : $unit[strlen($unit) === 6 ? 0 : 1];
    }

    public function getKoreanAreaCode(): ?string
    {
        $unit = $this->koreanUnit();
        if ($unit === null) {
            return null;
        }

        return strlen($unit) === 6 ? substr($unit, 1, 2) : substr($unit, 2, 3);
    }

    public function getKoreanSerialNumber(): ?string
    {
        $unit = $this->koreanUnit();

        return $unit === null ? null : substr($unit, -3);
    }

    /** National Library of Korea short and extended unit layouts only. */
    private function koreanUnit(): ?string
    {
        if (! str_starts_with($this->value, 'KR-')) {
            return null;
        }
        $unit = $this->getUnitIdentifier();

        return in_array(strlen($unit), [6, 14], true) && ctype_digit($unit) ? $unit : null;
    }

    public function format(#[\SensitiveParameter] IsilFormat $format = IsilFormat::Raw): string
    {
        return match ($format) {
            IsilFormat::Raw => $this->value,
            IsilFormat::Printed => 'ISIL '.$this->value,
            IsilFormat::Masked => Mask::window($this->value),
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
