<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Global\Iban;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * UK domestic sort code as a standalone institutional routing field.
 *
 * @see https://www.wearepay.uk/what-we-do/payment-systems/access-to-payment-systems/getting-started/sort-code-information/
 * @see docs/reference/gb.md#gb-sort-code-provenance
 */
#[NumberType(iso: Iso::GB, kind: Kind::Bank, name: 'UK domestic sort code', id: 'gb.sort_code')]
final readonly class SortCode implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidSortCodeException::inputTooLarge($value);
        }
        $canonical = $value;
        if (preg_match('/\A[0-9]{2}-[0-9]{2}-[0-9]{2}\z/D', $value) === 1) {
            $canonical = str_replace('-', '', $value);
        }
        if (! ctype_digit($canonical)) {
            throw InvalidSortCodeException::invalidFormat($value);
        }
        if (strlen($canonical) !== 6) {
            throw InvalidSortCodeException::invalidLength($value);
        }
        $this->value = $canonical;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidSortCodeException) {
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
        } catch (InvalidSortCodeException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Generate a synthetic lexical fixture, independently of allocation and the clock. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(sprintf('%06d', Fake::rng($seed)->nextInt(0, 999_999)));
    }

    /** The UK BBAN also needs the four-letter bank code and eight account digits. */
    public function toIban(#[\SensitiveParameter] string $bankCode, #[\SensitiveParameter] string $accountNumber): Iban
    {
        if (strlen($bankCode) !== 4 || strlen($accountNumber) !== 8) {
            throw new InvalidArgumentException('Expected a four-letter bank code and eight account digits.');
        }

        return Iban::fromBban('GB', $bankCode.$this->value.$accountNumber);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] SortCodeFormat $format = SortCodeFormat::Raw): string
    {
        return match ($format) {
            SortCodeFormat::Raw => $this->value,
            SortCodeFormat::Separated => implode('-', str_split($this->value, 2)),
            SortCodeFormat::Masked => Mask::window($this->value),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
