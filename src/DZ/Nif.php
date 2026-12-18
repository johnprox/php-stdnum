<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DZ;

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
 * Algerian fiscal identification number (docs/reference/dz.md#dz-nif-provenance).
 *
 * @see https://cnrcinfo.cnrc.dz/numero-didentification-fiscale-nif/
 */
#[NumberType(iso: Iso::DZ, kind: Kind::Tax, name: 'Algerian fiscal identification number', localName: 'Numéro d’identification fiscale', abbreviation: 'NIF', additionalKinds: [Kind::Company, Kind::Person], id: 'dz.nif')]
final readonly class Nif implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNifException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (! in_array(strlen($value), [15, 20], true)) {
                throw InvalidNifException::invalidLength($value);
            }
        } elseif (preg_match('/\A(?:[0-9] [0-9]{3} [0-9]{2} [0-9]{7}|[0-9]{4} [0-9]{3} [0-9]{2} [0-9]{4}) [0-9]{2}\z/D', $value) !== 1
            && preg_match('/\A[0-9]{4}\.[0-9]{4}\.[0-9]{5}\.[0-9]{2}\z/D', $value) !== 1) {
            throw InvalidNifException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(str_replace([' ', '.'], '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNifException) {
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
        } catch (InvalidNifException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The fifteen-digit Algerian principal registration field. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d%07d', $rng->nextInt(0, 99_999_999), $rng->nextInt(0, 9_999_999)));
    }

    public function usesSubdivisionFormat(): bool
    {
        return strlen($this->value()) === 20;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Numéro d’identification fiscale has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NifFormat $format = NifFormat::Raw): string
    {
        return match ($format) {
            NifFormat::Raw => $this->value(),
            NifFormat::Masked => Mask::window($this->value()),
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
