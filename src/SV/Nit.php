<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SV;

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

/**
 * Salvadoran independently assigned tax identification number (docs/reference/sv.md#sv-nit-provenance).
 *
 * @see https://transparencia.mh.gob.sv/downloads/pdf/700-DGII-2021-MN-05033.pdf
 */
#[NumberType(iso: Iso::SV, kind: Kind::Tax, name: 'Salvadoran independently assigned tax identification number', localName: 'Número de Identificación Tributaria', abbreviation: 'NIT', additionalKinds: [Kind::Company, Kind::Person], id: 'sv.nit')]
final readonly class Nit implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNitException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 14) {
                throw InvalidNitException::invalidLength($value);
            }
        } elseif (preg_match('/\A[0-9]{4}-[0-9]{6}-[0-9]{3}-[0-9]\z/D', $value) !== 1) {
            throw InvalidNitException::invalidFormat($value);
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
        } catch (InvalidNitException) {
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
        } catch (InvalidNitException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Legal-person NIT, locality 0614 and a February 2004 formation date. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('2004-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 2004-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('2004-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        return new static(sprintf('0614%02d0204%03d%d', $rng->nextInt(1, $lastDay), $rng->nextInt(0, 999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Número de Identificación Tributaria has no canonical text.');
        }

        return $value;
    }

    /** The reporting field can represent a department, municipality or country. */
    public function placeCode(): string
    {
        return substr($this->value(), 0, 4);
    }

    /** Six opaque filing positions. The holder can be a person or an entity. */
    public function dateCode(): string
    {
        return substr($this->value(), 4, 6);
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 10, 3);
    }

    public function checkDigit(): string
    {
        return $this->value()[13];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NitFormat $format = NitFormat::Raw): string
    {
        return match ($format) {
            NitFormat::Raw => $this->value(),
            NitFormat::Masked => Mask::window($this->value()),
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
