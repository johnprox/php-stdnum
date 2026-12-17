<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\JM;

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

/** Jamaican taxpayer registration number (docs/reference/jm.md#jm-trn-provenance). */
#[NumberType(iso: Iso::JM, kind: Kind::Tax, name: 'Jamaican taxpayer registration number', localName: 'Taxpayer Registration Number', abbreviation: 'TRN', additionalKinds: [Kind::Company, Kind::Person], id: 'jm.trn')]
final readonly class Trn implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTrnException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{3}-[0-9]{3}-[0-9]{3}\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTrnException::invalidFormat($value);
        }
        if (strlen($value) !== 9) {
            throw InvalidTrnException::invalidLength($value);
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
        } catch (InvalidTrnException) {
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
        } catch (InvalidTrnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The historical Jamaican organisation TRN field. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('0%08d', Fake::rng($seed)->nextInt(0, 99_999_999)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Jamaican taxpayer registration number has no canonical text.');
        }

        return $value;
    }

    /** TAJ's documented convention, with no assumption about other periods. */
    public function getSeries(): ?TrnSeries
    {
        return match ($this->value()[0]) {
            '1' => TrnSeries::Individual,
            '0' => TrnSeries::Organisation,
            default => null,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TrnFormat $format = TrnFormat::Raw): string
    {
        return match ($format) {
            TrnFormat::Raw => $this->value(),
            TrnFormat::Masked => Mask::window($this->value()),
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
