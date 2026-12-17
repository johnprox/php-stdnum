<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AM;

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

/** Armenian taxpayer identification number (docs/reference/am.md#am-tin-provenance). */
#[NumberType(iso: Iso::AM, kind: Kind::Tax, name: 'Armenian taxpayer identification number', localName: 'Հարկ վճարողի հաշվառման համար', abbreviation: 'ՀՎՀՀ', additionalKinds: [Kind::Company, Kind::Person], id: 'am.tin')]
final readonly class Tin implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTinException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTinException::invalidFormat($value);
        }
        if (strlen($value) !== 8) {
            throw InvalidTinException::invalidLength($value);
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

    /** Seven-digit serial and an opaque terminal check position. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 9)));
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), 0, 7);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[7];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Armenian taxpayer identification number has no canonical text.');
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
