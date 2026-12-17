<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BE;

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

/** Belgian citizen electronic identity card number (docs/reference/be.md#be-eid-provenance). */
#[NumberType(iso: Iso::BE, kind: Kind::Document, name: 'Belgian citizen electronic identity card number', abbreviation: 'eID', id: 'be.eid')]
final readonly class Eid implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEidException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            if (preg_match('/\A[0-9]{3}-[0-9]{7}-[0-9]{2}\z/D', $value) !== 1) {
                throw InvalidEidException::invalidFormat($value);
            }
            $value = str_replace('-', '', $value);
        }
        if (strlen($value) !== 12) {
            throw InvalidEidException::invalidLength($value);
        }
        if (! str_starts_with($value, '59')) {
            throw InvalidEidException::invalidComponent($value);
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
        } catch (InvalidEidException) {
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
        } catch (InvalidEidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Fingerprint card number, series 595, with two opaque closing digits. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('595%07d%02d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 99)));
    }

    public function getSeriesCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function getCheckDigits(): string
    {
        return substr($this->value(), -2);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('eID has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EidFormat $format = EidFormat::Raw): string
    {
        return match ($format) {
            EidFormat::Raw => $this->value(),
            EidFormat::Masked => Mask::window($this->value()),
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
