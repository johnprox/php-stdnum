<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CR;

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
 * Costa Rican ordinary passport number. FORMAT_ONLY.
 * [CORROBORATED:cr-passport-traditional-field] Nine ASCII digits, compact or printed in groups of one, four and four separated by single ASCII spaces.
 * See docs/reference/cr.md#cr-passport-provenance.
 *
 * @link https://www.consilium.europa.eu/prado/en/CRI-AO-01001/index.html
 */
#[NumberType(iso: Iso::CR, kind: Kind::Document, name: 'Costa Rican ordinary passport number', abbreviation: 'Passport', additionalKinds: [Kind::Person], id: 'cr.passport')]
final readonly class Passport implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPassportException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9] [0-9]{4} [0-9]{4}\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
        }
        if (strlen($value) !== 9) {
            throw InvalidPassportException::invalidLength($value);
        }
        if (preg_match('/\A[0-9]{9}\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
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
        } catch (InvalidPassportException) {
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
        } catch (InvalidPassportException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Format only; ICAO controls are separate. */
    public static function corroboration(): array
    {
        return [];
    }

    /** A traditional passport spelling may fall outside the civil register profile. */
    public function toCpf(): ?Cpf
    {
        return Cpf::tryParse($this->value());
    }

    /** Explicit sensitive disclosure, without a document-class or status inference. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        // The traditional ordinary passport used the civil cédula as its visual number.
        return new static(Cpf::fake(seed: $seed, now: $now)->compact());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Costa Rican passport number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PassportFormat $format = PassportFormat::Raw): string
    {
        return match ($format) {
            PassportFormat::Raw => $this->value(),
            PassportFormat::Masked => Mask::window($this->value()),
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
