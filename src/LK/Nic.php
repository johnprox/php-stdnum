<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\LK;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Sri Lankan legacy and smart-card National Identity Card numbers (docs/reference/lk.md#lk-nic-provenance). */
#[NumberType(iso: Iso::LK, kind: Kind::Person, name: 'Sri Lankan National Identity Card number', abbreviation: 'NIC', id: 'lk.nic')]
final readonly class Nic implements EncodesSex, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNicException::inputTooLarge($value);
        }
        $canonical = strtoupper($value);
        if (preg_match('/\A[0-9]+[VX]?\z/D', $canonical) !== 1) {
            throw InvalidNicException::invalidFormat($value);
        }
        $expectedLength = ctype_digit($canonical) ? 12 : 10;
        if (strlen($canonical) !== $expectedLength) {
            throw InvalidNicException::invalidLength($value);
        }
        $this->number = new SensitiveParameterValue($canonical);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNicException) {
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
        } catch (InvalidNicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Twelve-position profile with the illustrated 1985 year and opaque tail. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('1985%08d', $rng->nextInt(0, 99_999_999)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Nic has no canonical text.');
        }

        return $value;
    }

    /** Only the ten-position NICN has a documented layout here. */
    private function legacyField(#[\SensitiveParameter] int $offset, #[\SensitiveParameter] int $length): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? substr($value, $offset, $length) : null;
    }

    public function birthYearDigits(): ?string
    {
        return $this->legacyField(0, 2);
    }

    /** Day of year including the female offset, even outside the ordinary bands. */
    public function dayCode(): ?string
    {
        return $this->legacyField(2, 3);
    }

    public function serialNumber(): ?string
    {
        return $this->legacyField(5, 3);
    }

    public function checkDigit(): ?string
    {
        return $this->legacyField(8, 1);
    }

    /** Final letter only. It does not establish voting rights. */
    public function voterCode(): ?string
    {
        return $this->legacyField(9, 1);
    }

    public function encodedSex(): ?EncodedSex
    {
        $day = (int) $this->dayCode();

        return match (true) {
            $day >= 1 && $day <= 366 => EncodedSex::Male,
            $day >= 501 && $day <= 866 => EncodedSex::Female,
            default => null,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NicFormat $format = NicFormat::Raw): string
    {
        return match ($format) {
            NicFormat::Raw => $this->value(),
            NicFormat::Masked => Mask::window($this->value()),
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
