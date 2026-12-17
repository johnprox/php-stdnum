<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TR;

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
 * Ten-digit taxpayer-register VKN, independently of the national identity number.
 * [UNSOURCED:tr-vkn-check-digit] The tenth position is retained without an arithmetic rejection.
 * Sources and open allocation boundaries: docs/reference/tr.md#tr-vkn-provenance.
 *
 * @link https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/turkiye-tin.pdf
 */
#[NumberType(iso: Iso::TR, kind: Kind::Tax, name: 'Turkish tax identification number', localName: 'Vergi Kimlik Numarası', abbreviation: 'VKN', additionalKinds: [Kind::Company, Kind::Person], id: 'tr.vkn')]
final readonly class Vkn implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidVknException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidVknException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidVknException::invalidLength($value);
        }
        if (str_starts_with($value, '000')) {
            throw InvalidVknException::invalidComponent($value);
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
        } catch (InvalidVknException) {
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
        } catch (InvalidVknException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Nonzero three-digit prefix with six synthetic digits and an opaque verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%03d%06d%d', $rng->nextInt(1, 999), $rng->nextInt(0, 999_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Vkn has no canonical text.');
        }

        return $value;
    }

    public function getAlphaGroupCode(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function getSequenceNumber(): string
    {
        return substr($this->value(), 3, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] VknFormat $format = VknFormat::Raw): string
    {
        return match ($format) {
            VknFormat::Raw => $this->value(),
            VknFormat::Masked => Mask::window($this->value()),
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
