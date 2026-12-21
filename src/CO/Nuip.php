<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CO;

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
 * Colombian personal identification number (docs/reference/co.md#co-nuip-provenance).
 *
 * @see https://www.registraduria.gov.co/Ahora-la-cedula-es-de-10-digitos.html
 * @see docs/reference/co.md#co-nuip-provenance
 */
#[NumberType(iso: Iso::CO, kind: Kind::Person, name: 'Colombian personal identification number', localName: 'Número Único de Identificación Personal', abbreviation: 'NUIP', id: 'co.nuip')]
final readonly class Nuip implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNuipException::inputTooLarge($value);
        }
        $grouped = preg_match('/\A[0-9]{1,3}(?:\.[0-9]{3}){1,3}\z/D', $value) === 1;
        if ($grouped) {
            $value = str_replace('.', '', $value);
        }
        if (ctype_digit($value)) {
            $length = strlen($value);
            if ($length > 8 && $length !== 10) {
                throw InvalidNuipException::invalidLength($value);
            }
            if ($length === 10 && $value[0] === '0' && ($grouped || substr($value, 3) === '0000000')) {
                throw InvalidNuipException::invalidComponent($value);
            }
        } else {
            $value = strtoupper($value);
            if (preg_match('/\A[A-Z0-9]{3}[0-9]{7}\z/D', $value) !== 1) {
                throw InvalidNuipException::invalidFormat($value);
            }
            if (substr($value, 3) === '0000000') {
                throw InvalidNuipException::invalidComponent($value);
            }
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
        } catch (InvalidNuipException) {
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
        } catch (InvalidNuipException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static('2'.sprintf('%09d', Fake::rng($seed)->nextInt(0, 999_999_999)));
    }

    public function registrationOfficeCode(): ?string
    {
        return $this->hasOfficeFields() ? substr($this->value(), 0, 3) : null;
    }

    public function sequenceNumber(): ?string
    {
        return $this->hasOfficeFields() ? substr($this->value(), 3) : null;
    }

    private function hasOfficeFields(): bool
    {
        $value = $this->value();

        // A decimal prefix alone does not establish a historical office code.
        return ! ctype_digit($value);
    }

    /** DIAN's ordinary cédula or numeric NUIP route, excluding historical office codes. */
    public function toNit(): ?Nit
    {
        $digits = $this->value();
        if (! self::supportsCitizenshipRoute($digits)) {
            return null;
        }

        return new Nit($digits);
    }

    /** Use only when the NIT was assigned from this holder's citizenship number. */
    public static function fromCitizenshipNit(#[\SensitiveParameter] Nit $nit): ?self
    {
        $body = $nit->value();

        return self::supportsCitizenshipRoute($body) ? self::tryParse($body) : null;
    }

    private static function supportsCitizenshipRoute(#[\SensitiveParameter] string $body): bool
    {
        return ctype_digit($body) && (int) $body !== 0
            && (strlen($body) <= 8 || (strlen($body) === 10 && $body[0] !== '0'));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NUIP has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NuipFormat $format = NuipFormat::Raw): string
    {
        return match ($format) {
            NuipFormat::Raw => $this->value(),
            NuipFormat::Masked => Mask::window($this->value()),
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
