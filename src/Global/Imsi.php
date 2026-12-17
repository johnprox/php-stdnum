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

/** ITU-T E.212 subscription identity. See global.imsi. */
#[GlobalNumberType(kind: Kind::Object, name: 'International Mobile Subscription Identity', abbreviation: 'IMSI', id: 'global.imsi')]
final readonly class Imsi implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidImsiException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidImsiException::invalidFormat($value);
        }
        if (strlen($value) < 6 || strlen($value) > 15) {
            throw InvalidImsiException::invalidLength($value);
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
        } catch (InvalidImsiException) {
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
        } catch (InvalidImsiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        // ETSI EN 300 607-4, section 27.22.4.7.5, identity responses 1 and 3.
        $specimens = ['001010123456789', '001010011223344'];

        return new static($specimens[Fake::rng($seed)->nextInt(0, 1)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('IMSI has no canonical text.');
        }

        return $value;
    }

    /** MCC only. Shared and private codes exist. */
    public function getMobileCountryCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] ImsiFormat $format = ImsiFormat::Raw): string
    {
        return match ($format) {
            ImsiFormat::Raw => $this->value(),
            ImsiFormat::Masked => Mask::window($this->value()),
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
