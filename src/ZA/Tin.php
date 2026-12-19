<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ZA;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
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
 * South African income tax reference number (docs/reference/za.md#za-tin-provenance).
 *
 * @link https://www.sars.gov.za/wp-content/uploads/Docs/AEOI/SARS_External_BRS_2025_Automatic_Exchange_of_Information_v_3_0_0-8.pdf
 */
#[NumberType(iso: Iso::ZA, kind: Kind::Tax, name: 'South African income tax reference number', abbreviation: 'TIN', additionalKinds: [Kind::Person, Kind::Company], id: 'za.tin')]
final readonly class Tin implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTinException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTinException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidTinException::invalidLength($value);
        }
        if (! str_contains('01239', $value[0])) {
            throw InvalidTinException::invalidComponent($value);
        }
        if (! Luhn::isValid($value)) {
            throw InvalidTinException::invalidChecksum($value);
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
        } catch (InvalidTinException) {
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
        } catch (InvalidTinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = sprintf('0%08d', Fake::rng($seed)->nextInt(0, 99_999_999));

        return new static($body.Luhn::checkDigit($body));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('TIN has no canonical text.');
        }

        return $value;
    }

    public function body(): string
    {
        return substr($this->value(), 0, 9);
    }

    public function checkDigit(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TinFormat $format = TinFormat::Raw): string
    {
        return match ($format) {
            TinFormat::Raw => $this->value(),
            TinFormat::Masked => Mask::window($this->value()),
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
