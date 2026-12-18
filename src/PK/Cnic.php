<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PK;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Adult NADRA citizen number (docs/reference/pk.md#pk-cnic-provenance). Structurally matching digits do not establish issuance. */
#[NumberType(iso: Iso::PK, kind: Kind::Person, name: 'Pakistani CNIC citizen number', localName: 'Computerised National Identity Card', abbreviation: 'CNIC', additionalKinds: [Kind::Tax], id: 'pk.cnic')]
final readonly class Cnic implements EncodesSex, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCnicException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{5}-[0-9]{7}-[0-9]\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidCnicException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidCnicException::invalidLength($value);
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
        } catch (InvalidCnicException) {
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
        } catch (InvalidCnicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The adult CNIC with NADRA’s illustrated area field and terminal digits 1–9. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('12345%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(1, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CNIC number has no canonical text.');
        }

        return $value;
    }

    public function localityCode(): string
    {
        return substr($this->value(), 0, 5);
    }

    /** Supplied family field only. It cannot prove a relationship. */
    public function familyNumber(): string
    {
        return substr($this->value(), 5, 7);
    }

    /** FBR describes only markers 1 to 9. */
    public function encodedSex(): ?EncodedSex
    {
        return match ($this->value()[12]) {
            '0' => null,
            '2', '4', '6', '8' => EncodedSex::Female,
            default => EncodedSex::Male,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CnicFormat $format = CnicFormat::Raw): string
    {
        return match ($format) {
            CnicFormat::Raw => $this->value(),
            CnicFormat::Masked => Mask::window($this->value()),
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
