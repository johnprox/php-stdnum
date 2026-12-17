<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AO;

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

/** Angolan citizen identity card number (docs/reference/ao.md#ao-bi-provenance). */
#[NumberType(iso: Iso::AO, kind: Kind::Person, name: 'Angolan citizen identity card number', localName: 'Bilhete de Identidade de Cidadão Nacional', abbreviation: 'BI', additionalKinds: [Kind::Document, Kind::Tax], id: 'ao.bi')]
final readonly class Bi implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBiException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidBiException::invalidFormat($value);
        }
        if (strlen($value) !== 14) {
            throw InvalidBiException::invalidLength($value);
        }
        if (preg_match('/\A[0-9]{9}[A-Z0-9]{4}[0-9]\z/D', $value) !== 1) {
            throw InvalidBiException::invalidFormat($value);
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
        } catch (InvalidBiException) {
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
        } catch (InvalidBiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Nine digits, an uppercase pair, two version digits and an opaque verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        return new static(sprintf('%09d%s%s%02d%d', $rng->nextInt(0, 999_999_999), $letters[$rng->nextInt(0, 25)], $letters[$rng->nextInt(0, 25)], $rng->nextInt(0, 99), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Angolan citizen identity card number has no canonical text.');
        }

        return $value;
    }

    public function getSequenceNumber(): string
    {
        return substr($this->value(), 0, 9);
    }

    public function getVersionCode(): string
    {
        return substr($this->value(), 11, 2);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[13];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BiFormat $format = BiFormat::Raw): string
    {
        return match ($format) {
            BiFormat::Raw => $this->value(),
            BiFormat::Masked => Mask::window($this->value()),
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
