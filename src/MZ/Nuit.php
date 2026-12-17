<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MZ;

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
 * Mozambican unique tax identification number (docs/reference/mz.md#mz-nuit-provenance).
 *
 * @see https://www.at.gov.mz/formularios-registo
 */
#[NumberType(iso: Iso::MZ, kind: Kind::Tax, name: 'Mozambican unique tax identification number', localName: 'Número Único de Identificação Tributária', abbreviation: 'NUIT', additionalKinds: [Kind::Company, Kind::Person], id: 'mz.nuit')]
final readonly class Nuit implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNuitException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 9) {
                throw InvalidNuitException::invalidLength($value);
            }
        } elseif (preg_match('/\A[0-9]{3} [0-9]{3} [0-9]{3}\z/D', $value) !== 1) {
            throw InvalidNuitException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(str_replace(' ', '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNuitException) {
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
        } catch (InvalidNuitException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Company class 4 with a seven-digit body and a lexical control. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('4%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NUIT has no canonical text.');
        }

        return $value;
    }

    public function getEntityTypeCode(): string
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

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NuitFormat $format = NuitFormat::Raw): string
    {
        return match ($format) {
            NuitFormat::Raw => $this->value(),
            NuitFormat::Masked => Mask::window($this->value()),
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
