<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BA;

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
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Bosnian and Herzegovinian indirect-tax registration number (docs/reference/ba.md#ba-vat-provenance).
 *
 * @see https://www.uino.gov.ba/portal/bs/pdv/registracija-obveznika/
 */
#[NumberType(iso: Iso::BA, kind: Kind::Vat, name: 'Bosnian and Herzegovinian indirect-tax registration number', localName: 'PDV broj', abbreviation: 'PDV', additionalKinds: [Kind::Tax], id: 'ba.vat')]
final readonly class Vat implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidVatException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidVatException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidVatException::invalidLength($value);
        }
        if ($value === '000000000000') {
            throw InvalidVatException::invalidComponent($value);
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
        } catch (InvalidVatException) {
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
        } catch (InvalidVatException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Twelve-position projection of the synthetic FBiH headquarters JIB under UIO article 21. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(substr(Jib::fake(seed: $seed, now: $now)->compact(), 1));
    }

    /** For a known Article 21 award. A direct UIO number cannot establish an entity JIB. */
    public function toJibCandidate(): ?Jib
    {
        $value = $this->value();

        return $value[0] === '1' ? null : Jib::tryParse('4'.$value);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('PDV has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] VatFormat $format = VatFormat::Raw): string
    {
        return match ($format) {
            VatFormat::Raw => $this->value(),
            VatFormat::Masked => Mask::window($this->value()),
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
