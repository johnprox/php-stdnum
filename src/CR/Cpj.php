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
 * Costa Rican legal-person identifier (docs/reference/cr.md#cr-cpj-provenance).
 *
 * @see https://sinalevi.go.cr/ResultadosNormativa/Informacion?param1=102851&param2=142498&param3=1
 */
#[NumberType(iso: Iso::CR, kind: Kind::Company, name: 'Costa Rican legal-person identifier', localName: 'Cédula de Persona Jurídica', abbreviation: 'CPJ', id: 'cr.cpj')]
final readonly class Cpj implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCpjException::inputTooLarge($value);
        }
        if (! ctype_digit($value) && preg_match('/\A(?:[0-9]{4}|[0-9]-[0-9]{3}-)[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidCpjException::invalidFormat($value);
        }
        $canonical = str_replace('-', '', $value);
        $length = strlen($canonical);
        // Decree 34691-J permitted longer decimal serials. Article 137 of
        // its successor fixes the alphanumeric serial at six characters.
        if ($length < 10 || ($length > 10 && ! ctype_digit($canonical))) {
            throw InvalidCpjException::invalidLength($value);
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
        } catch (InvalidCpjException) {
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
        } catch (InvalidCpjException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The Registro’s numeric 3-101 legal-person series. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('3101%06d', Fake::rng($seed)->nextInt(0, 999_999)));
    }

    public function getTypeCode(): string
    {
        return $this->value()[0];
    }

    public function getClassCode(): string
    {
        return substr($this->value(), 1, 3);
    }

    public function getSerialNumber(): ?string
    {
        $value = $this->value();
        // The 1984 diagram can also read the final pair as a verifier.
        if (strlen($value) === 12 && $value[0] === '3') {
            return null;
        }

        return substr($value, 4);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cédula de Persona Jurídica has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CpjFormat $format = CpjFormat::Raw): string
    {
        return match ($format) {
            CpjFormat::Raw => $this->value(),
            CpjFormat::Masked => Mask::window($this->value()),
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
