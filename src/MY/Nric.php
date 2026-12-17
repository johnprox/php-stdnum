<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MY;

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

/** Malaysian 12-digit national identity number (docs/reference/my.md#my-nric-provenance). [UNSOURCED:my-nric-allocation] */
#[NumberType(iso: Iso::MY, kind: Kind::Person, name: 'Malaysian National Registration Identity Card number', localName: 'Nombor Kad Pengenalan', abbreviation: 'NRIC', additionalKinds: [Kind::Tax], id: 'my.nric')]
final readonly class Nric implements SemanticExtractor, Fakeable, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $dayOfYear = $rng->nextInt(1, 365);
        $date = (new DateTimeImmutable('@0'))->setDate(1985, 1, $dayOfYear);

        return new self($date->format('ymd').'01'.sprintf('%04d', $rng->nextInt(0, 9999)));
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNricException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{6}-[0-9]{2}-[0-9]{4}\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidNricException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidNricException::invalidLength($value);
        }

        // A Gregorian cycle starting at 2000 admits every possible YYMMDD.
        // YY alone cannot establish a century or an actual date of birth.
        $year = 2000 + (int) substr($value, 0, 2);
        if (! checkdate((int) substr($value, 2, 2), (int) substr($value, 4, 2), $year)) {
            throw InvalidNricException::invalidDate($value);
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
        } catch (InvalidNricException) {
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
        } catch (InvalidNricException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NRIC has no canonical text.');
        }

        return $value;
    }

    /** YYMMDD with no century. */
    public function getDateCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    public function getBirthplaceCode(): string
    {
        return substr($this->value(), 6, 2);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NricFormat $format = NricFormat::Raw): string
    {
        return match ($format) {
            NricFormat::Raw => $this->value(),
            NricFormat::Masked => Mask::window($this->value()),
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
