<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HK;

use DateTimeImmutable;
use InvalidArgumentException;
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

/** Hong Kong identity card identifier with optional processing character (docs/reference/hk.md#hk-hkid-provenance).
 * [UNSOURCED:hk-hkid-control] [UNSOURCED:hk-hkid-allocation] */
#[NumberType(iso: Iso::HK, kind: Kind::Person, name: 'Hong Kong identity card number', localName: '香港身份證號碼', abbreviation: 'HKID', additionalKinds: [Kind::Tax], id: 'hk.hkid')]
final readonly class Hkid implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidHkidException::inputTooLarge($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[A-Z]{1,2}[0-9]{6}\([0-9A]\)\z/D', $value) === 1) {
            $value = str_replace(['(', ')'], '', $value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidHkidException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length < 7 || $length > 9) {
            throw InvalidHkidException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z]{1,2}[0-9]{6}[0-9A]?\z/D', $value) !== 1) {
            throw InvalidHkidException::invalidFormat($value);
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
        } catch (InvalidHkidException) {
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
        } catch (InvalidHkidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The one-letter civil number without the optional processing character. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%s%06d', 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)], $rng->nextInt(0, 999_999)));
    }

    public function civilNumber(): string
    {
        $value = $this->value();

        return substr($value, 0, ctype_alpha($value[1]) ? 8 : 7);
    }

    public function checkCharacter(): ?string
    {
        return $this->value()[strlen($this->civilNumber())] ?? null;
    }

    /** Discard the optional processing character, retaining the civil identifier. */
    public function toCivilNumber(): self
    {
        return new self($this->civilNumber());
    }

    /** Supply or replace the processing character for the complete reporting layout. */
    public function withCheckCharacter(#[\SensitiveParameter] string $character): self
    {
        if (preg_match('/\A[0-9A]\z/D', $character) !== 1) {
            throw new InvalidArgumentException('An HKID processing character must be one ASCII digit or A.');
        }

        return new self($this->civilNumber().$character);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('HKID has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] HkidFormat $format = HkidFormat::Raw): string
    {
        return match ($format) {
            HkidFormat::Raw => $this->value(),
            HkidFormat::Masked => Mask::window($this->value()),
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
