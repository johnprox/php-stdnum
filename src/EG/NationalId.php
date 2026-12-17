<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EG;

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

/**
 * Egyptian National Identification Number (docs/reference/eg.md#eg-national-id-provenance).
 *
 * @see https://cso.moi.gov.eg/questions
 * @see docs/reference/eg.md#eg-national-id-provenance
 */
#[NumberType(iso: Iso::EG, kind: Kind::Person, name: 'Egyptian National Identification Number', abbreviation: 'National ID', id: 'eg.national_id')]
final readonly class NationalId implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNationalIdException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidNationalIdException::invalidFormat($value);
        }
        if (strlen($value) !== 14) {
            throw InvalidNationalIdException::invalidLength($value);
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
        } catch (InvalidNationalIdException) {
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
        } catch (InvalidNationalIdException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Cairo birth-registration components for February 2004 with an opaque terminal digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('2004-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 2004-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('2004-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        return new static(sprintf('30402%02d01%03d1%d', $rng->nextInt(1, $lastDay), $rng->nextInt(0, 999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Egyptian National Identification Number has no canonical text.');
        }

        return $value;
    }

    public function getCenturyCode(): string
    {
        return $this->value()[0];
    }

    /** Six opaque birth-date digits. */
    public function getDateCode(): string
    {
        return substr($this->value(), 1, 6);
    }

    public function getGovernorateCode(): string
    {
        return substr($this->value(), 7, 2);
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), 9, 4);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[13];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NationalIdFormat $format = NationalIdFormat::Raw): string
    {
        return match ($format) {
            NationalIdFormat::Raw => $this->value(),
            NationalIdFormat::Masked => Mask::window($this->value()),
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
