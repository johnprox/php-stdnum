<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TH;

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

/** Thai civil-registration personal identification number (docs/reference/th.md#th-pin-provenance). */
#[NumberType(iso: Iso::TH, kind: Kind::Person, name: 'Thai personal identification number', localName: 'เลขประจำตัวประชาชน', abbreviation: 'PIN', additionalKinds: [Kind::Tax], id: 'th.pin')]
final readonly class Pin implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPinException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]([ -])[0-9]{4}\1[0-9]{5}\1[0-9]{2}\1[0-9]\z/', $value) === 1) {
            $value = str_replace([' ', '-'], '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidPinException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidPinException::invalidLength($value);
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
        } catch (InvalidPinException) {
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
        } catch (InvalidPinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Citizen profile 1, registration office 1001 and an opaque terminal digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('11001%05d%02d%d', $rng->nextInt(0, 99_999), $rng->nextInt(0, 99), $rng->nextInt(0, 9)));
    }

    public function categoryCode(): string
    {
        return $this->value()[0];
    }

    public function registryOfficeCode(): string
    {
        return substr($this->value(), 1, 4);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Thai PIN has no canonical text.');
        }

        return $value;
    }

    public function groupCode(): string
    {
        return substr($this->value(), 5, 2);
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 7, 5);
    }

    public function checkDigit(): string
    {
        return $this->value()[12];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PinFormat $format = PinFormat::Raw): string
    {
        return match ($format) {
            PinFormat::Raw => $this->value(),
            PinFormat::Masked => Mask::window($this->value()),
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
