<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PT;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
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
 * Portuguese Citizen Card document number.
 *
 * @see https://www.autenticacao.gov.pt/documentos
 * @see docs/reference/pt.md#pt-citizen-card-provenance
 */
#[NumberType(iso: Iso::PT, kind: Kind::Document, name: 'Portuguese Citizen Card document number', localName: 'Número de documento do Cartão de Cidadão', abbreviation: 'CC', id: 'pt.citizen_card')]
final readonly class CitizenCard implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCitizenCardException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{8} [0-9] [A-Za-z0-9]{2}[0-9]\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidCitizenCardException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidCitizenCardException::invalidLength($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[0-9]{9}[A-Z0-9]{2}[0-9]\z/D', $value) !== 1) {
            throw InvalidCitizenCardException::invalidFormat($value);
        }

        // The placeholder puts the nine decimal positions at their full-document parity.
        $decimalPart = Luhn::checksum(substr($value, 0, 9).'0');
        $firstVersion = intval($value[9], 36);
        $doubledVersion = 2 * intval($value[10], 36);
        $secondVersion = $doubledVersion >= 10 ? $doubledVersion - 9 : $doubledVersion;
        if (($decimalPart + $firstVersion + $secondVersion + (int) $value[11]) % 10 !== 0) {
            throw InvalidCitizenCardException::invalidChecksum($value);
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
        } catch (InvalidCitizenCardException) {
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
        } catch (InvalidCitizenCardException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Mirrored civil digits give a zero civil control. ZZ is the first version in this profile. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $half = sprintf('%04d', Fake::rng($seed)->nextInt(1, 9999));
        $civil = $half.strrev($half).'0';
        // At full-document parity, the two version positions contribute 35 and 2 × 35 − 9.
        $control = (10 - (Luhn::checksum($civil.'0') + 96) % 10) % 10;

        return new static($civil.'ZZ'.$control);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CC has no canonical text.');
        }

        return $value;
    }

    public function civilNumberDigits(): string
    {
        return substr($this->value(), 0, 8);
    }

    /** Included in the document check, without independent civil verification. */
    public function civilCheckDigit(): string
    {
        return $this->value()[8];
    }

    public function versionCode(): string
    {
        return substr($this->value(), 9, 2);
    }

    public function documentCheckDigit(): string
    {
        return $this->value()[11];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CitizenCardFormat $format = CitizenCardFormat::Raw): string
    {
        return match ($format) {
            CitizenCardFormat::Raw => $this->value(),
            CitizenCardFormat::Masked => Mask::window($this->value()),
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
