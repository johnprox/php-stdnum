<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DO;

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
 * Dominican nine-digit taxpayer registration number (docs/reference/do.md#do-rnc-provenance).
 *
 * @see https://ayuda.dgii.gov.do/conversations/registro-nacional-de-contribuyentes-rnc/ca3762-qu-es-el-registro-nacional-de-contribuyentes-rnc/5f3c17668cd858ce879ba489
 */
#[NumberType(iso: Iso::DO, kind: Kind::Tax, name: 'Dominican nine-digit taxpayer registration number', localName: 'Registro Nacional de Contribuyentes', abbreviation: 'RNC', additionalKinds: [Kind::Company, Kind::Person], id: 'do.rnc')]
final readonly class Rnc implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRncException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 9) {
                throw InvalidRncException::invalidLength($value);
            }
        } elseif (preg_match('/\A(?:[0-9]{3}-[0-9]{6}|[0-9]-?[0-9]{2}-[0-9]{5}-[0-9])\z/D', $value) !== 1) {
            throw InvalidRncException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(str_replace('-', '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidRncException) {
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
        } catch (InvalidRncException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Legal-person class 1 with a synthetic serial and lexical verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('1%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 9)));
    }

    public function getHolderTypeCode(): string
    {
        return $this->value()[0];
    }

    public function getSequenceNumber(): string
    {
        return substr($this->value(), 1, 7);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[8];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('RNC has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RncFormat $format = RncFormat::Raw): string
    {
        return match ($format) {
            RncFormat::Raw => $this->value(),
            RncFormat::Masked => Mask::window($this->value()),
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
