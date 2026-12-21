<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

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
 * German business identification number with an optional activity discriminator (docs/reference/de.md#de-widnr-provenance).
 *
 * @see https://www.gesetze-im-internet.de/widv/__1.html
 */
#[NumberType(iso: Iso::DE, kind: Kind::Tax, name: 'German business identification number', localName: 'Wirtschafts-Identifikationsnummer', abbreviation: 'W-IdNr.', id: 'de.w_idnr')]
final readonly class WIdNr implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidWIdNrException::inputTooLarge($value);
        }
        if (preg_match('/\ADE[0-9-]+\z/D', $value) !== 1) {
            throw InvalidWIdNrException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [11, 16, 17], true)) {
            throw InvalidWIdNrException::invalidLength($value);
        }
        if (preg_match('/\ADE[0-9]{9}(?:-?[0-9]{5})?\z/D', $value) !== 1) {
            throw InvalidWIdNrException::invalidFormat($value);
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
        } catch (InvalidWIdNrException) {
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
        } catch (InvalidWIdNrException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Synthetic nine-digit base with the initial activity discriminator. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('DE%09d00001', $rng->nextInt(0, 999_999_999)));
    }

    /** Only a shared-base candidate. Discards any activity discriminator. */
    public function toVatCandidate(): ?Vat
    {
        return Vat::tryParse($this->baseNumber());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('W-IdNr. has no canonical text.');
        }

        return $value;
    }

    public function baseNumber(): string
    {
        return substr($this->value(), 0, 11);
    }

    public function activityDiscriminator(): ?string
    {
        $value = $this->value();

        return strlen($value) === 16 ? substr($value, 11) : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] WIdNrFormat $format = WIdNrFormat::Raw): string
    {
        return match ($format) {
            WIdNrFormat::Raw => $this->value(),
            WIdNrFormat::Separated => strlen($this->value()) === 16
                ? substr($this->value(), 0, 11).'-'.substr($this->value(), 11)
                : $this->value(),
            WIdNrFormat::Masked => Mask::window($this->value()),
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
