<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BG;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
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
 * Bulgarian personal number of a foreigner (docs/reference/bg.md#bg-pnf-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/bulgaria%20-%20tin.pdf
 */
#[NumberType(iso: Iso::BG, kind: Kind::Person, name: 'Bulgarian personal number of a foreigner', localName: 'Личен номер на чужденец', abbreviation: 'ЛНЧ', additionalKinds: [Kind::Tax], id: 'bg.pnf')]
final readonly class Pnf implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPnfException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidPnfException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidPnfException::invalidLength($value);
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
        } catch (InvalidPnfException) {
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
        } catch (InvalidPnfException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = sprintf('%09d', Fake::rng($seed)->nextInt(0, 999_999_999));
        $sum = Weighted::sum($body, [21, 19, 17, 13, 11, 9, 7, 3, 1]);

        return new static($body.($sum % 10));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Личен номер на чужденец has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PnfFormat $format = PnfFormat::Raw): string
    {
        return match ($format) {
            PnfFormat::Raw => $this->value(),
            PnfFormat::Masked => Mask::window($this->value()),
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

    /** For the personal registration route replaced in 2024. */
    public function toHistoricalVat(#[\SensitiveParameter] DateTimeImmutable $asOf): ?Vat
    {
        $vat = Vat::tryParse($this->value(), $asOf);

        // A ten-digit number can pass the separate NRA term alone.
        return $vat?->toHistoricalPnf($asOf) === null ? null : $vat;
    }
}
