<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AR;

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

/** Argentine taxpayer identification key, historical and current lexical scope (docs/reference/ar.md#ar-cuit-provenance). */
#[NumberType(iso: Iso::AR, kind: Kind::Tax, name: 'Argentine taxpayer identification key', localName: 'Clave Única de Identificación Tributaria', abbreviation: 'CUIT', id: 'ar.cuit')]
final readonly class Cuit implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Joint Resolution 5007/2021, art. 1. This list limits conversion only. */
    private const PERSONAL_PREFIXES = ['20', '23', '24', '27'];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCuitException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{2}-[0-9]{8}-[0-9]\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidCuitException::invalidFormat($value);
        }
        if (strlen($value) !== 11) {
            throw InvalidCuitException::invalidLength($value);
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
        } catch (InvalidCuitException) {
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
        } catch (InvalidCuitException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Corporate prefix 30 with eight synthetic digits and a lexical terminal digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('30%08d%d', $rng->nextInt(0, 99_999_999), $rng->nextInt(0, 9)));
    }

    public function typeCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function identificationComponent(): string
    {
        return substr($this->value(), 2, 8);
    }

    public function checkDigit(): string
    {
        return $this->value()[10];
    }

    /** The modern eight-digit DNI profile requires a supplied type and verifier. */
    public static function fromDni(
        #[\SensitiveParameter] Dni $dni,
        #[\SensitiveParameter] string $typeCode,
        #[\SensitiveParameter] string $checkDigit,
    ): ?self {
        if (! in_array($typeCode, self::PERSONAL_PREFIXES, true) || preg_match('/\A[0-9]\z/D', $checkDigit) !== 1) {
            throw new InvalidArgumentException('A personal CUIT requires type 20, 23, 24 or 27 and one ASCII check digit.');
        }

        $digits = $dni->registrationDigits();
        if (strlen($digits) !== 8 || $digits[0] === '0') {
            return null;
        }

        return new self($typeCode.$digits.$checkDigit);
    }

    /** Skip the ambiguous historical F/M range and let DNI reject provisional numbers. */
    public function toDni(): ?Dni
    {
        $digits = $this->identificationComponent();
        if (! in_array($this->typeCode(), self::PERSONAL_PREFIXES, true) || $digits[0] === '0') {
            return null;
        }

        return Dni::tryParse($digits);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CUIT number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CuitFormat $format = CuitFormat::Raw): string
    {
        return match ($format) {
            CuitFormat::Raw => $this->value(),
            CuitFormat::Masked => Mask::window($this->value()),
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
