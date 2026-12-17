<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SN;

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
 * Senegalese identification number for enterprises and associations (docs/reference/sn.md#sn-ninea-provenance).
 *
 * @see https://www.archives.sn/docs/journal-officiel/JO-6686-du-15-septembre-2012
 */
#[NumberType(iso: Iso::SN, kind: Kind::Company, name: 'Senegalese enterprise and association identification number', localName: 'Numéro d’identification national des entreprises et associations', abbreviation: 'NINEA', additionalKinds: [Kind::Tax], id: 'sn.ninea')]
final readonly class Ninea implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNineaException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidNineaException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [7, 9], true)) {
            throw InvalidNineaException::invalidLength($value);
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
        } catch (InvalidNineaException) {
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
        } catch (InvalidNineaException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Nine-digit 2012 edition with a lexical terminal key. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d%d', $rng->nextInt(0, 99_999_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NINEA has no canonical text.');
        }

        return $value;
    }

    public function hasModernLayout(): bool
    {
        return strlen($this->value()) === 9;
    }

    public function getCheckDigit(): string
    {
        return $this->value()[-1];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NineaFormat $format = NineaFormat::Raw): string
    {
        return match ($format) {
            NineaFormat::Raw => $this->value(),
            NineaFormat::Masked => Mask::window($this->value()),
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
