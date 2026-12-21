<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TN;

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
 * Tunisian fiscal registration number (docs/reference/tn.md#tn-mf-provenance).
 *
 * @see https://www.finances.gov.tn/
 */
#[NumberType(iso: Iso::TN, kind: Kind::Tax, name: 'Tunisian fiscal registration number', localName: 'Matricule fiscal', abbreviation: 'MF', additionalKinds: [Kind::Company, Kind::Person], id: 'tn.mf')]
final readonly class Mf implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidMfException::inputTooLarge($value);
        }
        // Keep the short reporting core distinct from the complete supplier field.
        // A declarant projection omits the VAT letter and cannot reconstruct it.
        if (preg_match('/\A([0-9]{1,7})([A-Za-z])\z/D', $value, $fields) === 1) {
            $canonical = str_pad($fields[1], 7, '0', STR_PAD_LEFT).strtoupper($fields[2]);
        } elseif (preg_match('/\A([0-9]{1,7})[ \/]?([A-Za-z])[ \/]?([A-Za-z])[ \/]?([A-Za-z])[ \/]?([0-9]{3})\z/D', $value, $fields) === 1) {
            $canonical = str_pad($fields[1], 7, '0', STR_PAD_LEFT).strtoupper($fields[2].$fields[3].$fields[4]).$fields[5];
        } else {
            throw InvalidMfException::invalidFormat($value);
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
        } catch (InvalidMfException) {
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
        } catch (InvalidMfException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Short reporting field with seven digits and an opaque key letter. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%07d', $rng->nextInt(0, 9_999_999)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function registrationNumber(): string
    {
        return substr($this->value(), 0, 7);
    }

    public function fiscalKey(): string
    {
        return $this->value()[7];
    }

    public function vatCode(): ?string
    {
        return $this->value()[8] ?? null;
    }

    public function categoryCode(): ?string
    {
        return $this->value()[9] ?? null;
    }

    public function establishmentNumber(): ?string
    {
        $value = $this->value();

        return strlen($value) === 13 ? substr($value, 10) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('MF has no canonical text.');
        }

        return $value;
    }

    /** Seven registration digits and the fiscal key, without any supplier suffix. */
    public function toRegistrationCore(): self
    {
        return $this->vatCode() === null ? $this : new self($this->registrationNumber().$this->fiscalKey());
    }

    /** Complete a short reporting core using all three supplier fields. */
    public function toSupplier(
        #[\SensitiveParameter] string $vatCode,
        #[\SensitiveParameter] string $categoryCode,
        #[\SensitiveParameter] string $establishmentNumber,
    ): ?self {
        if (preg_match('/\A[A-Za-z]\z/', $vatCode) !== 1 || preg_match('/\A[A-Za-z]\z/', $categoryCode) !== 1
            || preg_match('/\A[0-9]{3}\z/', $establishmentNumber) !== 1) {
            throw new InvalidArgumentException('Supplier MF requires a VAT letter, a category letter and three establishment digits.');
        }

        return $this->vatCode() === null ? new self($this->value().$vatCode.$categoryCode.$establishmentNumber) : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] MfFormat $format = MfFormat::Raw): string
    {
        return match ($format) {
            MfFormat::Raw => $this->value(),
            MfFormat::Masked => Mask::window($this->value()),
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
