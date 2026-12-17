<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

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

/** German identity card serial number (docs/reference/de.md#de-personalausweis-provenance). */
#[NumberType(iso: Iso::DE, kind: Kind::Document, name: 'German identity card serial number', localName: 'Seriennummer des Personalausweises', id: 'de.personalausweis')]
final readonly class Personalausweis implements Fakeable, Detectable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $alphabet = '123456789CFGHJKLMNPRTVWXYZ';
        $serial = 'LZ63';
        for ($i = 0; $i < 5; $i++) {
            $serial .= $alphabet[$rng->nextInt(0, strlen($alphabet) - 1)];
        }

        return new self($serial);
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPersonalausweisException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidPersonalausweisException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [8, 9], true)) {
            throw InvalidPersonalausweisException::invalidLength($value);
        }
        if (preg_match('/\A(?:[0-9]{9}|[LMNPRTVWXY][0-9CFGHJKLMNPRTVWXYZ]{8}|[A-Z][0-9]{7})\z/D', $value) !== 1) {
            throw InvalidPersonalausweisException::invalidFormat($value);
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
        } catch (InvalidPersonalausweisException) {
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
        } catch (InvalidPersonalausweisException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public function getIssuingAuthorityCode(): ?string
    {
        $value = $this->value();

        return strlen($value) === 9 ? substr($value, 0, 4) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('German identity card serial number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PersonalausweisFormat $format = PersonalausweisFormat::Raw): string
    {
        return match ($format) {
            PersonalausweisFormat::Raw => $this->value(),
            PersonalausweisFormat::Masked => Mask::window($this->value()),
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
