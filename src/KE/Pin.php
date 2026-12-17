<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\KE;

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
 * Kenyan personal identification number (docs/reference/ke.md#ke-pin-provenance).
 *
 * @link https://www.kra.go.ke/services/service/16
 */
#[NumberType(iso: Iso::KE, kind: Kind::Tax, name: 'Kenyan personal identification number', abbreviation: 'KRA PIN', additionalKinds: [Kind::Person, Kind::Company], id: 'ke.pin')]
final readonly class Pin implements Fakeable, Detectable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $serial = $rng->nextInt(0, 999999999);
        $letter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)];

        return new self(sprintf('P%09d%s', $serial, $letter));
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPinException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidPinException::invalidFormat($value);
        }
        if (strlen($value) !== 11) {
            throw InvalidPinException::invalidLength($value);
        }
        if (preg_match('/\A[AP][0-9]{9}[A-Z]\z/D', $value) !== 1) {
            throw InvalidPinException::invalidFormat($value);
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

    public function getHolderTypeCode(): string
    {
        return $this->value()[0];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('KRA PIN has no canonical text.');
        }

        return $value;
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
