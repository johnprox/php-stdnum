<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RU;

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
 * EGRUL legal-entity registration field and 12-digit remainder control under Order 165n.
 * Source and allocation boundaries: docs/reference/ru.md#ru-ogrn-provenance.
 *
 * @link https://www.consultant.ru/document/cons_doc_LAW_288080/bfda7a84013d0ad8a3d6e57b229b1bbcbf923868/
 */
#[NumberType(iso: Iso::RU, kind: Kind::Company, name: 'Russian primary state registration number', localName: 'Основной государственный регистрационный номер', abbreviation: 'OGRN', id: 'ru.ogrn')]
final readonly class Ogrn implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidOgrnException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidOgrnException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidOgrnException::invalidLength($value);
        }
        if ($value[0] !== '1' && $value[0] !== '5') {
            throw InvalidOgrnException::invalidComponent($value);
        }
        if (self::checkDigit(substr($value, 0, 12)) !== $value[12]) {
            throw InvalidOgrnException::invalidChecksum($value);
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
        } catch (InvalidOgrnException) {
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
        } catch (InvalidOgrnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Generate a structural EGRUL number in the documented 2003 Moscow profile. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = Fake::rng($seed)->nextInt(1, 9_999_999);
        $body = '10377'.str_pad((string) $serial, 7, '0', STR_PAD_LEFT);

        return new static($body.self::checkDigit($body));
    }

    private static function checkDigit(#[\SensitiveParameter] string $body): string
    {
        return (string) ((int) $body % 11 % 10);
    }

    public function getRegistrationYearDigits(): string
    {
        return substr($this->value(), 1, 2);
    }

    public function getRegionCode(): string
    {
        return substr($this->value(), 3, 2);
    }

    public function getRecordNumber(): string
    {
        return substr($this->value(), 5, 7);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Ogrn has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] OgrnFormat $format = OgrnFormat::Raw): string
    {
        return match ($format) {
            OgrnFormat::Raw => $this->value(),
            OgrnFormat::Masked => Mask::window($this->value()),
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
