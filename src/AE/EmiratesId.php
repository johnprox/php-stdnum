<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AE;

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
 * Emirates ID number (docs/reference/ae.md#ae-emirates-id-provenance).
 *
 * @see https://icp.gov.ae/en/id-card-benefits/id-card-features/
 * @see docs/reference/ae.md#ae-emirates-id-provenance
 */
#[NumberType(iso: Iso::AE, kind: Kind::Person, name: 'Emirates ID number', abbreviation: 'EID', id: 'ae.emirates_id')]
final readonly class EmiratesId implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEmiratesIdException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{3}-[0-9]{4}-[0-9]{7}-[0-9]\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidEmiratesIdException::invalidFormat($value);
        }
        if (strlen($value) !== 15) {
            throw InvalidEmiratesIdException::invalidLength($value);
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
        } catch (InvalidEmiratesIdException) {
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
        } catch (InvalidEmiratesIdException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Illustrated 784-1945 profile with a synthetic seven-digit field and verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('7841945%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Emirates ID number has no canonical text.');
        }

        return $value;
    }

    /** Four opaque positions on the documented 784 layout. They need not equal a birth year. */
    public function yearCode(): ?string
    {
        $value = $this->value();

        return str_starts_with($value, '784') ? substr($value, 3, 4) : null;
    }

    /** Seven random positions in the issuer's 784 layout. */
    public function serialNumber(): ?string
    {
        $value = $this->value();

        return str_starts_with($value, '784') ? substr($value, 7, 7) : null;
    }

    /** Supplied only. No checksum equation is applied. */
    public function checkDigit(): ?string
    {
        $value = $this->value();

        return str_starts_with($value, '784') ? $value[14] : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EmiratesIdFormat $format = EmiratesIdFormat::Raw): string
    {
        return match ($format) {
            EmiratesIdFormat::Raw => $this->value(),
            EmiratesIdFormat::Masked => Mask::window($this->value()),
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
