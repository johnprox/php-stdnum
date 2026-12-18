<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\UA;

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
 * Ukrainian taxpayer account card registration number (docs/reference/ua.md#ua-rntrc-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ukraine-tin.pdf
 */
#[NumberType(iso: Iso::UA, kind: Kind::Tax, name: 'Ukrainian taxpayer account card registration number', localName: 'Реєстраційний номер облікової картки платника податків', abbreviation: 'RNOKPP', additionalKinds: [Kind::Person], id: 'ua.rntrc')]
final readonly class Rntrc implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRntrcException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidRntrcException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidRntrcException::invalidLength($value);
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
        } catch (InvalidRntrcException) {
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
        } catch (InvalidRntrcException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ten decimal positions, preserving the separate final lexical verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%05d%04d%d', $rng->nextInt(0, 99_999), $rng->nextInt(0, 9_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Rntrc has no canonical text.');
        }

        return $value;
    }

    /** A register sequence. One birth day can have multiple codes. */
    public function birthDayRegistrationCode(): string
    {
        return substr($this->value(), 0, 5);
    }

    public function accountCardSequence(): string
    {
        return substr($this->value(), 5, 4);
    }

    public function checkDigit(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RntrcFormat $format = RntrcFormat::Raw): string
    {
        return match ($format) {
            RntrcFormat::Raw => $this->value(),
            RntrcFormat::Masked => Mask::window($this->value()),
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
