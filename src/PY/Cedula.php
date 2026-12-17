<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PY;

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

/** Paraguayan civil identity number (docs/reference/py.md#py-cedula-provenance). */
#[NumberType(iso: Iso::PY, kind: Kind::Person, name: 'Paraguayan civil identity number', localName: 'Cédula de Identidad Civil', abbreviation: 'CI', id: 'py.cedula')]
final readonly class Cedula implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCedulaException::inputTooLarge($value);
        }
        if (preg_match('/\A([0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)(?:-?([A-Z]))?\z/D', $value, $parts) !== 1) {
            throw InvalidCedulaException::invalidFormat($value);
        }
        $serial = str_replace('.', '', $parts[1]);
        if (trim($serial, '0') === '') {
            throw InvalidCedulaException::invalidComponent($value);
        }
        $value = $serial.($parts[2] ?? '');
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
        } catch (InvalidCedulaException) {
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
        } catch (InvalidCedulaException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The modern seven-digit civil serial without a duplicate suffix. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static((string) Fake::rng($seed)->nextInt(1_000_000, 9_999_999));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cedula has no canonical text.');
        }

        return $value;
    }

    public function getSerialNumber(): string
    {
        $number = $this->value();

        return ctype_digit($number[-1]) ? $number : substr($number, 0, -1);
    }

    public function getDuplicateLetter(): ?string
    {
        $last = $this->value()[-1];

        return ctype_digit($last) ? null : $last;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CedulaFormat $format = CedulaFormat::Raw): string
    {
        return match ($format) {
            CedulaFormat::Raw => $this->value(),
            CedulaFormat::Masked => Mask::window($this->value()),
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
