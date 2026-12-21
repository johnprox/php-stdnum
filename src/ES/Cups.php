<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ES;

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
use Stdnum\Support\DecimalString;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Spanish universal supply point code.
 *
 * @link https://www.cnmc.es/sites/default/files/editor_contenidos/Energia/Consumidores/3.1.%20El%20CUPS.pdf
 * @see docs/reference/es.md#es-cups-provenance
 */
#[NumberType(iso: Iso::ES, kind: Kind::Object, name: 'Spanish universal supply point code', localName: 'Código Universal del Punto de Suministro', abbreviation: 'CUPS', id: 'es.cups')]
final readonly class Cups implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const string CONTROL_LETTERS = 'TRWAGMYFPDXBNJZSQVHLCKE';

    private const string ELECTRICITY_EXTENSION = '/[0-9][FPRCXYZ]\z/D';

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value, #[\SensitiveParameter] CupsProfile $profile = CupsProfile::General)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCupsException::inputTooLarge($value);
        }
        if (preg_match('/\A[Ee][Ss] [0-9]{4} [0-9]{4} [0-9]{4} [0-9]{4} [A-Za-z]{2}(?: [A-Za-z0-9] [A-Za-z0-9])?\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidCupsException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [20, 22], true)) {
            throw InvalidCupsException::invalidLength($value);
        }
        $canonical = strtoupper($value);
        if (preg_match('/\AES[0-9]{16}[A-Z]{2}(?:[A-Z0-9]{2})?\z/D', $canonical) !== 1) {
            throw InvalidCupsException::invalidFormat($value);
        }
        if ($profile === CupsProfile::Electricity) {
            if (strlen($canonical) === 22 && preg_match(self::ELECTRICITY_EXTENSION, $canonical) !== 1) {
                throw InvalidCupsException::invalidComponent($value);
            }
            if (substr($canonical, 18, 2) !== self::computeControlLetters(substr($canonical, 2, 16))) {
                throw InvalidCupsException::invalidChecksum($value);
            }
        }
        $this->number = new SensitiveParameterValue($canonical);
    }

    public static function parse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] CupsProfile $profile = CupsProfile::General): self
    {
        return new self($value, $profile);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] CupsProfile $profile = CupsProfile::General): ?self
    {
        try {
            return new self($value, $profile);
        } catch (InvalidCupsException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, #[\SensitiveParameter] CupsProfile $profile = CupsProfile::General): bool
    {
        return self::tryParse($value, $profile) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value, #[\SensitiveParameter] CupsProfile $profile = CupsProfile::General): ?InvalidReason
    {
        try {
            new self($value, $profile);

            return null;
        } catch (InvalidCupsException $exception) {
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
        $rng = Fake::rng($seed);
        $digits = sprintf('0987%06d%06d', $rng->nextInt(0, 999_999), $rng->nextInt(0, 999_999));

        return new static('ES'.$digits.self::computeControlLetters($digits), CupsProfile::Electricity);
    }

    private static function computeControlLetters(#[\SensitiveParameter] string $digits): string
    {
        $residue = DecimalString::mod($digits, 529);

        return self::CONTROL_LETTERS[intdiv($residue, 23)].self::CONTROL_LETTERS[$residue % 23];
    }

    /** Discard any extension and keep the first twenty positions. */
    public function toBaseCups(): self
    {
        return new self(substr($this->value(), 0, 20));
    }

    /** Replace the two-character suffix. Return null if the requested profile rejects it. */
    public function withExtension(#[\SensitiveParameter] string $extension, #[\SensitiveParameter] CupsProfile $profile): ?self
    {
        if (preg_match('/\A[A-Z0-9]{2}\z/', $extension) !== 1) {
            throw new InvalidArgumentException('A CUPS extension requires two uppercase ASCII letters or digits.');
        }

        return self::tryParse(substr($this->value(), 0, 20).$extension, $profile);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Spanish universal supply point code has no canonical text.');
        }

        return $value;
    }

    public function distributorCode(): string
    {
        return substr($this->value(), 2, 4);
    }

    public function supplyPointNumber(): string
    {
        return substr($this->value(), 6, 12);
    }

    public function controlLetters(): string
    {
        return substr($this->value(), 18, 2);
    }

    /** No sector or electricity-specific role is inferred from this pair. */
    public function extension(): ?string
    {
        $value = $this->value();

        return strlen($value) === 22 ? substr($value, 20) : null;
    }

    /** N position when the extension fits the electricity syntax. */
    public function pointIndex(): ?string
    {
        return $this->electricityExtension()[0] ?? null;
    }

    /** T position when the extension fits the electricity syntax. */
    public function roleCode(): ?string
    {
        return $this->electricityExtension()[1] ?? null;
    }

    private function electricityExtension(): ?string
    {
        $extension = $this->extension();

        return $extension !== null && preg_match(self::ELECTRICITY_EXTENSION, $extension) === 1 ? $extension : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CupsFormat $format = CupsFormat::Raw): string
    {
        return match ($format) {
            CupsFormat::Raw => $this->value(),
            CupsFormat::Masked => Mask::window($this->value()),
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
