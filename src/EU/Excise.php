<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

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
use Stdnum\ES\Cae;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Harmonised excise operator number in SEED/EMCS. See eu.excise for national and historical limits. */
#[NumberType(iso: Iso::EU, kind: Kind::Tax, name: 'EU excise operator number', abbreviation: 'SEED', id: 'eu.excise')]
final readonly class Excise implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Excise operators in the Danish Tax Agency's EMCS test environment, in issuer order. */
    private const array TEST_OPERATORS = [
        'DK31175143300', 'DK31174279300', 'DK99025875300', 'DK82065873300', 'DK82065849300',
        'DK82065849200', 'DK82070478200', 'DK99025875200', 'DK31174341200', 'DK99025875100',
        'DK82070486100',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidExciseException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z]{2}[A-Za-z0-9]*\z/D', $value) !== 1) {
            throw InvalidExciseException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidExciseException::invalidLength($value);
        }
        $prefix = substr($value, 0, 2);
        if (! in_array($prefix, ['EL', 'GB', 'XI'], true)
            && ($prefix === 'GR' || ! in_array(Iso::tryFrom($prefix), Region::EU->members(), true))) {
            throw InvalidExciseException::invalidComponent($value);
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
        } catch (InvalidExciseException) {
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
        } catch (InvalidExciseException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(self::TEST_OPERATORS[Fake::rng($seed)->nextInt(0, count(self::TEST_OPERATORS) - 1)]);
    }

    /** Return a CAE only if the complete excise number fits the Spanish layout. */
    public function toSpanishCae(): ?Cae
    {
        return Cae::tryParse($this->value());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Excise has no canonical text.');
        }

        return $value;
    }

    public function jurisdictionCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function nationalIdentifier(): string
    {
        return substr($this->value(), 2);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] ExciseFormat $format = ExciseFormat::Raw): string
    {
        return match ($format) {
            ExciseFormat::Raw => $this->value(),
            ExciseFormat::Masked => Mask::window($this->value()),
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
