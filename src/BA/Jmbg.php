<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\BA;

use DateTimeImmutable;
use InvalidArgumentException;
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
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\PersonalRegisterFields;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Bosnian and Herzegovinian personal identification number (docs/reference/ba.md#ba-jmbg-provenance).
 *
 * @see https://parlament.ba/law/DownloadDocument?langTag=bs&lawDocumentId=2c35d62c-7a60-407a-9dc5-9dd364e05978
 */
#[NumberType(iso: Iso::BA, kind: Kind::Person, name: 'Bosnian and Herzegovinian personal identification number', localName: 'Jedinstveni matični broj', abbreviation: 'JMB', additionalKinds: [Kind::Tax], id: 'ba.jmbg')]
final readonly class Jmbg implements EncodesSex, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use PersonalRegisterFields;
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidJmbgException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidJmbgException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidJmbgException::invalidLength($value);
        }
        $day = (int) substr($value, 0, 2);
        $month = (int) substr($value, 2, 2);
        // The calendar repeats every 400 years. Candidate millennia differ
        // by 200 modulo 400; this representative admits either leap cycle.
        $calendarYear = 2000 + (int) substr($value, 4, 3) % 200;
        if (! checkdate($month, $day, $calendarYear)) {
            throw InvalidJmbgException::invalidDate($value);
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
        } catch (InvalidJmbgException) {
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
        } catch (InvalidJmbgException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::EmbeddedDate];
    }

    /** February 2016 births in domestic region 11, lower sequence and opaque control. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('2016-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 2016-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('2016-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        return new static(sprintf('%02d0201611%03d%d', $rng->nextInt(1, $lastDay), $rng->nextInt(0, 499), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('JMB has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] JmbgFormat $format = JmbgFormat::Raw): string
    {
        return match ($format) {
            JmbgFormat::Raw => $this->value(),
            JmbgFormat::Masked => Mask::window($this->value()),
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
