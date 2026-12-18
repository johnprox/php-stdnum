<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IN;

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

/**
 * Indian corporate identity number. See in.cin for the scope of local validation and generation.
 *
 * @see https://www.indiacode.nic.in/bitstream/123456789/2114/5/A2013-18.pdf
 * @see docs/reference/in.md#in-cin-provenance
 */
#[NumberType(iso: Iso::IN, kind: Kind::Company, name: 'Indian corporate identity number', abbreviation: 'CIN', id: 'in.cin')]
final readonly class Cin implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCinException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidCinException::invalidFormat($value);
        }
        if (strlen($value) !== 21) {
            throw InvalidCinException::invalidLength($value);
        }
        if (preg_match('/\A[LU][0-9]{5}[A-Z]{2}[0-9]{4}[A-Z]{3}[0-9]{6}\z/D', $value) !== 1) {
            throw InvalidCinException::invalidFormat($value);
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
        } catch (InvalidCinException) {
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
        } catch (InvalidCinException $exception) {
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
        return new static('U01122GJ2022PTC'.Fake::rng($seed)->nextInt(134700, 134799));
    }

    public function listingCode(): string
    {
        return $this->value()[0];
    }

    public function industryCode(): string
    {
        return substr($this->value(), 1, 5);
    }

    /** Registrar jurisdiction, including office codes such as PN and TZ. */
    public function registrarCode(): string
    {
        return substr($this->value(), 6, 2);
    }

    public function incorporationYearDigits(): string
    {
        return substr($this->value(), 8, 4);
    }

    public function ownershipCode(): string
    {
        return substr($this->value(), 12, 3);
    }

    public function registrationNumber(): string
    {
        return substr($this->value(), 15, 6);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cin has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CinFormat $format = CinFormat::Raw): string
    {
        return match ($format) {
            CinFormat::Raw => $this->value(),
            CinFormat::Masked => Mask::window($this->value()),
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
