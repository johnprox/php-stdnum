<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GT;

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

/** Guatemalan unique personal identification code (docs/reference/gt.md#gt-cui-provenance). */
#[NumberType(iso: Iso::GT, kind: Kind::Person, name: 'Guatemalan unique personal identification code', localName: 'Código Único de Identificación', abbreviation: 'CUI', additionalKinds: [Kind::Tax], id: 'gt.cui')]
final readonly class Cui implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCuiException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{4} [0-9]{5} [0-9]{4}\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidCuiException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidCuiException::invalidLength($value);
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
        } catch (InvalidCuiException) {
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
        } catch (InvalidCuiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Eight serial digits, opaque verifier, Guatemala department and municipality 0101. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d%d0101', $rng->nextInt(0, 99_999_999), $rng->nextInt(0, 9)));
    }

    public function assignedDigits(): string
    {
        return substr($this->value(), 0, 8);
    }

    public function checkDigit(): string
    {
        return $this->value()[8];
    }

    public function departmentCode(): string
    {
        return substr($this->value(), 9, 2);
    }

    public function municipalityCode(): string
    {
        return substr($this->value(), 11, 2);
    }

    /** First nine digits for ordinary books using the IGM 4-2024 profile only. */
    public function toPassport(): Passport
    {
        return new Passport(substr($this->value(), 0, 9));
    }

    /** Only the nine-digit SAT registration profile introduced in October 2023. */
    public function toNineDigitNit(): Nit
    {
        return new Nit(substr($this->value(), 0, 9));
    }

    /** SAT's first-nine CUI assignment only. A conventional NIT cannot establish this route. */
    public static function fromNineDigitNit(
        #[\SensitiveParameter] Nit $nit,
        #[\SensitiveParameter] string $departmentCode,
        #[\SensitiveParameter] string $municipalityCode,
    ): ?self {
        if (preg_match('/\A[0-9]{2}\z/D', $departmentCode) !== 1 || preg_match('/\A[0-9]{2}\z/D', $municipalityCode) !== 1) {
            throw new InvalidArgumentException('Each CUI code requires exactly two ASCII digits.');
        }
        $prefix = $nit->value();

        return preg_match('/\A[0-9]{9}\z/D', $prefix) === 1 ? new self($prefix.$departmentCode.$municipalityCode) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cui has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CuiFormat $format = CuiFormat::Raw): string
    {
        return match ($format) {
            CuiFormat::Raw => $this->value(),
            CuiFormat::Masked => Mask::window($this->value()),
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
