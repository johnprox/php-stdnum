<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TW;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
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

/** Taiwanese National Identification Card number in its current ten-position form (docs/reference/tw.md#tw-natid-provenance). */
#[NumberType(iso: Iso::TW, kind: Kind::Person, name: 'Taiwan national identification number', localName: '國民身分證統一編號', abbreviation: 'National ID', additionalKinds: [Kind::Tax], id: 'tw.natid')]
final readonly class Natid implements EncodesSex, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNatidException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z][0-9]+\z/D', $value) !== 1) {
            throw InvalidNatidException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidNatidException::invalidLength($value);
        }
        if ($value[1] !== '1' && $value[1] !== '2') {
            throw InvalidNatidException::invalidFormat($value);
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
        } catch (InvalidNatidException) {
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
        } catch (InvalidNatidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Construct a standard check digit within the published B12 profile. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = str_pad((string) Fake::rng($seed)->nextInt(0, 999_999), 6, '0', STR_PAD_LEFT);
        // B maps to 11 and contributes 0 modulo ten. The next two weights are 8 and 7.
        $sum = 8 + 2 * 7 + Weighted::sum($serial, [6, 5, 4, 3, 2, 1]);

        return new static('B12'.$serial.((10 - $sum % 10) % 10));
    }

    public function getRegionCode(): string
    {
        return $this->value()[0];
    }

    public function getSex(): EncodedSex
    {
        return $this->value()[1] === '1' ? EncodedSex::Male : EncodedSex::Female;
    }

    public function getCategoryCode(): string
    {
        return $this->value()[2];
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), 3, 6);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Natid has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NatidFormat $format = NatidFormat::Raw): string
    {
        return match ($format) {
            NatidFormat::Raw => $this->value(),
            NatidFormat::Masked => Mask::window($this->value()),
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
