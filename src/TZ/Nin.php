<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TZ;

use DateTimeImmutable;
use InvalidArgumentException;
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

/** Tanzanian national identification number (docs/reference/tz.md#tz-nin-provenance). */
#[NumberType(iso: Iso::TZ, kind: Kind::Person, name: 'Tanzanian national identification number', localName: 'Namba ya Utambulisho wa Taifa', abbreviation: 'NIN', id: 'tz.nin')]
final readonly class Nin implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNinException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{8}-[0-9]{5}-[0-9]{5}-[0-9]{2}\z/D', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidNinException::invalidFormat($value);
        }
        if (strlen($value) !== 20) {
            throw InvalidNinException::invalidLength($value);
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
        } catch (InvalidNinException) {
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
        } catch (InvalidNinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** BRELA names a birth date and postcode. The postcode position and tail are library choices. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('1984-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 1984-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('1984-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        return new static(sprintf('198402%02d14111%05d%02d', $rng->nextInt(1, $lastDay), $rng->nextInt(1, 99_999), $rng->nextInt(0, 99)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Nin has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NinFormat $format = NinFormat::Raw): string
    {
        return match ($format) {
            NinFormat::Raw => $this->value(),
            NinFormat::Masked => Mask::window($this->value()),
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
