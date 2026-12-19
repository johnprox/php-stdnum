<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\US;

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
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * US Preparer Tax Identification Number.
 *
 * @see https://www.irs.gov/pub/irs-pdf/fw12.pdf
 * @see docs/reference/us.md#us-ptin-provenance
 */
#[NumberType(iso: Iso::US, kind: Kind::Tax, name: 'US Preparer Tax Identification Number', abbreviation: 'PTIN', additionalKinds: [Kind::Person], id: 'us.ptin')]
final readonly class Ptin implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPtinException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidPtinException::invalidFormat($value);
        }
        if (strlen($value) !== 9) {
            throw InvalidPtinException::invalidLength($value);
        }
        $value = strtoupper($value);
        if ($value[0] !== 'P' || ! ctype_digit(substr($value, 1))) {
            throw InvalidPtinException::invalidFormat($value);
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
        } catch (InvalidPtinException) {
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
        } catch (InvalidPtinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** The IRS P series, omitting the two repeated-digit processing sentinels. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('P%08d', Fake::rng($seed)->nextInt(1, 99_999_998)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('PTIN has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PtinFormat $format = PtinFormat::Raw): string
    {
        return match ($format) {
            PtinFormat::Raw => $this->value(),
            PtinFormat::Masked => Mask::window($this->value()),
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
