<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\KR;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/** Korean resident registration number (docs/reference/kr.md#kr-rrn-provenance). */
#[NumberType(iso: Iso::KR, kind: Kind::Person, name: 'Korean resident registration number', localName: '주민등록번호', abbreviation: 'RRN', additionalKinds: [Kind::Tax], id: 'kr.rrn')]
final readonly class Rrn implements EncodesBirthDate, EncodesSex, TemporalDetectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRrnException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{6}-[0-9]{7}\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidRrnException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidRrnException::invalidLength($value);
        }
        $century = self::century($value);
        $date = BirthDate::check(
            $century + (int) substr($value, 0, 2),
            (int) substr($value, 2, 2),
            (int) substr($value, 4, 2),
            $now === null ? null : DateTimeImmutable::createFromInterface($now),
        );
        if (! $date->isValid()) {
            throw InvalidRrnException::invalidDate($value);
        }
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidRrnException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidRrnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::EmbeddedDate];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('RRN number has no canonical text.');
        }

        return $value;
    }

    private static function century(#[\SensitiveParameter] string $value): int
    {
        return match ($value[6]) {
            '9', '0' => 1800,
            '1', '2' => 1900,
            '3', '4' => 2000,
            default => throw InvalidRrnException::invalidComponent($value),
        };
    }

    public function encodedBirthDate(): DateTimeImmutable
    {
        $value = $this->value();

        return new DateTimeImmutable((self::century($value) + (int) substr($value, 0, 2)).substr($value, 2, 4).' UTC');
    }

    public function encodedSex(): EncodedSex
    {
        return (int) $this->value()[6] % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RrnFormat $format = RrnFormat::Raw): string
    {
        return match ($format) {
            RrnFormat::Raw => $this->value(),
            RrnFormat::Masked => Mask::window($this->value()),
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
