<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ES;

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

/** Spanish Social Security / affiliation number. See es.nss for historical scope and control limits. */
#[NumberType(iso: Iso::ES, kind: Kind::Person, name: 'Spanish Social Security number', localName: 'Número de la Seguridad Social', abbreviation: 'NSS/NAF', id: 'es.nss')]
final readonly class Nss implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNssException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{2}\/[0-9]{8}\/[0-9]{2}\z/D', $value) === 1) {
            $value = str_replace('/', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidNssException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidNssException::invalidLength($value);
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
        } catch (InvalidNssException) {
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
        } catch (InvalidNssException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Province 01 and the 1 series, with seven synthetic digits and a lexical pair. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('011%07d%02d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 99)));
    }

    public function getProvinceCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getAssignedNumber(): string
    {
        return substr($this->value(), 2, 8);
    }

    public function getCheckDigits(): string
    {
        return substr($this->value(), 10);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NSS has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NssFormat $format = NssFormat::Raw): string
    {
        return match ($format) {
            NssFormat::Raw => $this->value(),
            NssFormat::Masked => Mask::window($this->value()),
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
