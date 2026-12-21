<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NL;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Dutch Legal Entities and Partnerships Information Number (docs/reference/nl.md#nl-rsin-provenance).
 *
 * @see https://developers.kvk.nl/nl/documentation/zoeken-api
 */
#[NumberType(iso: Iso::NL, kind: Kind::Company, name: 'Dutch Legal Entities and Partnerships Information Number', localName: 'Rechtspersonen en Samenwerkingsverbanden Informatienummer', abbreviation: 'RSIN', id: 'nl.rsin')]
final readonly class Rsin implements Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** RSINs of the Chamber's fictitious NV, BV and stichting owners, in test-table order. */
    private const array TEST_REGISTRATIONS = [
        '857567433', '992235534', '857587973', '992760562', '858311537', '992652820', '990983419',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRsinException::inputTooLarge($value);
        }
        $canonical = $value;
        if (preg_match('/\A[0-9]{4} [0-9]{2} [0-9]{3}\z/D', $value) === 1) {
            $canonical = str_replace(' ', '', $value);
        }
        if (! ctype_digit($canonical)) {
            throw InvalidRsinException::invalidFormat($value);
        }
        if (strlen($canonical) !== 9) {
            throw InvalidRsinException::invalidLength($value);
        }
        if (Weighted::sum($canonical, [9, 8, 7, 6, 5, 4, 3, 2]) % 11 !== (int) $canonical[8]) {
            throw InvalidRsinException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($canonical);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidRsinException) {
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
        } catch (InvalidRsinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(self::TEST_REGISTRATIONS[Fake::rng($seed)->nextInt(0, count(self::TEST_REGISTRATIONS) - 1)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Rsin has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RsinFormat $format = RsinFormat::Raw): string
    {
        return match ($format) {
            RsinFormat::Raw => $this->value(),
            RsinFormat::Separated => substr($this->value(), 0, 4).' '.substr($this->value(), 4, 2).' '.substr($this->value(), 6),
            RsinFormat::Masked => Mask::window($this->value()),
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

    /** For a known RSIN-based registration. */
    public function toVat(#[\SensitiveParameter] string $suffix): Vat
    {
        if (strlen($suffix) !== 2 || ! ctype_digit($suffix)) {
            throw new InvalidArgumentException('Expected two Dutch VAT suffix digits.');
        }

        return new Vat($this->value().'B'.$suffix);
    }
}
