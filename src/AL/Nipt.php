<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AL;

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
 * Albanian registered taxpayer identification number (docs/reference/al.md#al-nipt-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/albania-tin.pdf
 */
#[NumberType(iso: Iso::AL, kind: Kind::Tax, name: 'Albanian registered taxpayer identification number', localName: 'Numri i identifikimit të personit të tatueshëm', abbreviation: 'NIPT', additionalKinds: [Kind::Company, Kind::Person], id: 'al.nipt')]
final readonly class Nipt implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNiptException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidNiptException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidNiptException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z][0-9]{8}[A-Z]\z/D', $value) !== 1) {
            throw InvalidNiptException::invalidFormat($value);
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
        } catch (InvalidNiptException) {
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
        } catch (InvalidNiptException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** January 2001 Tirana profile with an order from 001 to 009 and an opaque letter. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('K11301%03d', $rng->nextInt(1, 9)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NIPT has no canonical text.');
        }

        return $value;
    }

    public function getIssueYearCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    /** Only the explicitly documented decades have an absolute reading. */
    public function getIssueYear(): ?int
    {
        $code = $this->getIssueYearCode();

        return match ($code[0]) {
            'J' => 1990 + (int) $code[1],
            'K' => 2000 + (int) $code[1],
            default => null,
        };
    }

    public function getMonthCode(): string
    {
        return substr($this->value(), 2, 2);
    }

    public function getDayCode(): string
    {
        return substr($this->value(), 4, 2);
    }

    public function getOrderCode(): string
    {
        return substr($this->value(), 6, 3);
    }

    public function getControlLetter(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NiptFormat $format = NiptFormat::Raw): string
    {
        return match ($format) {
            NiptFormat::Raw => $this->value(),
            NiptFormat::Masked => Mask::window($this->value()),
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
