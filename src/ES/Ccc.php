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
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Global\Iban;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Spanish domestic bank account number.
 *
 * @see https://www.caixabank.es/deployedfiles/empresas/Estaticos/pdf/Transferenciasyficheros/Reg34-11Febrero2008.pdf
 * @see docs/reference/es.md#es-ccc-provenance
 */
#[NumberType(iso: Iso::ES, kind: Kind::Bank, name: 'Spanish domestic bank account number', localName: 'Código Cuenta Cliente', abbreviation: 'CCC', id: 'es.ccc')]
final readonly class Ccc implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCccException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{4}([ .])[0-9]{4}\1[0-9]{2}\1[0-9]{10}\z/D', $value) === 1) {
            $value = str_replace([' ', '.'], '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidCccException::invalidFormat($value);
        }
        if (strlen($value) !== 20) {
            throw InvalidCccException::invalidLength($value);
        }
        if (substr($value, 8, 2) !== self::controls(substr($value, 0, 8), substr($value, 10))) {
            throw InvalidCccException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    private static function controls(#[\SensitiveParameter] string $routing, #[\SensitiveParameter] string $account): string
    {
        return self::control($routing).self::control($account);
    }

    private static function control(#[\SensitiveParameter] string $field): int
    {
        // Cuaderno 34-11 §1.2 starts both fields at the units position.
        $weights = [6, 3, 7, 9, 10, 5, 8, 4, 2, 1];
        $sum = Weighted::sum(strrev($field), array_slice($weights, 0, strlen($field)));
        $complement = 11 - $sum % 11;

        return match ($complement) {
            11 => 0,
            10 => 1,
            default => $complement,
        };
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCccException) {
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
        } catch (InvalidCccException $exception) {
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
        $rng = Fake::rng($seed);
        $digits = '';
        for ($position = 0; $position < 18; $position++) {
            $digits .= (string) $rng->nextInt(0, 9);
        }
        $routing = substr($digits, 0, 8);
        $account = substr($digits, 8);

        return new static($routing.self::controls($routing, $account).$account);
    }

    /** Use the complete Spanish account, including both domestic controls, as the BBAN. */
    public function toIban(): Iban
    {
        return Iban::fromBban('ES', $this->value());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CCC has no canonical text.');
        }

        return $value;
    }

    public function institutionCode(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function officeCode(): string
    {
        return substr($this->value(), 4, 4);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 8, 2);
    }

    public function accountNumber(): string
    {
        return substr($this->value(), 10, 10);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CccFormat $format = CccFormat::Raw): string
    {
        return match ($format) {
            CccFormat::Raw => $this->value(),
            CccFormat::Masked => Mask::window($this->value()),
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
