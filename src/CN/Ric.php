<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CN;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/** Mainland Chinese citizen identification number in the historical and current spellings (docs/reference/cn.md#cn-ric-provenance). */
#[NumberType(iso: Iso::CN, kind: Kind::Person, name: 'Chinese Resident Identity Card number', localName: '公民身份号码', abbreviation: 'RIC', additionalKinds: [Kind::Tax], id: 'cn.ric')]
final readonly class Ric implements EncodesBirthDate, EncodesSex, Fakeable, TemporalDetectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] ?DateTimeImmutable $birthDate = null,
        #[\SensitiveParameter] ?EncodedSex $sex = null,
        #[\SensitiveParameter] ?int $minAge = null,
        #[\SensitiveParameter] ?int $maxAge = null,
    ): static {
        $today = Fake::today($now);
        $first = new DateTimeImmutable('1800-01-01 UTC');
        if ($today < $first) {
            throw new InvalidArgumentException('The synthetic birth-date range starts on 1800-01-01.');
        }
        $last = min($today, new DateTimeImmutable('2099-12-31 UTC'));
        $date = $birthDate === null ? null : Fake::toUtcMidnight($birthDate);
        if ($date !== null && ($date < $first || $date > $last)) {
            throw new InvalidArgumentException('Birth date outside the synthetic RIC range.');
        }
        if ($minAge !== null || $maxAge !== null) {
            [$first, $last] = Fake::constrainDates($first, $last, $today, $birthDate, $minAge, $maxAge);
        }
        $rng = Fake::rng($seed);
        $date ??= $first->modify('+'.$rng->nextInt(0, (int) $first->diff($last)->days).' days');
        $sequence = match ($sex) {
            EncodedSex::Male => 2 * $rng->nextInt(1, 500) - 1,
            EncodedSex::Female => 2 * $rng->nextInt(1, 499),
            null => $rng->nextInt(1, 999),
        };
        $body = sprintf('110105%s%03d', $date->format('Ymd'), $sequence);

        return new self($body.self::control($body), $today);
    }

    public function __construct(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRicException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]+X?\z/D', $value) !== 1) {
            throw InvalidRicException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length === 15) {
            if (! ctype_digit($value)) {
                throw InvalidRicException::invalidFormat($value);
            }
            // A representative 400-year cycle tests possible YYMMDD dates without assigning a century.
            if (! checkdate((int) substr($value, 8, 2), (int) substr($value, 10, 2), 2000 + (int) substr($value, 6, 2))) {
                throw InvalidRicException::invalidDate($value);
            }
        } elseif ($length === 18) {
            if (! BirthDate::check((int) substr($value, 6, 4), (int) substr($value, 10, 2), (int) substr($value, 12, 2), $now)->isValid()) {
                throw InvalidRicException::invalidDate($value);
            }
            if ($value[17] !== self::control($value)) {
                throw InvalidRicException::invalidChecksum($value);
            }
        } else {
            throw InvalidRicException::invalidLength($value);
        }
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        $this->number = new SensitiveParameterValue($value);
    }

    private static function control(#[\SensitiveParameter] string $body): string
    {
        $sum = Weighted::sum($body, [7, 9, 10, 5, 8, 4, 2, 1, 6, 3, 7, 9, 10, 5, 8, 4, 2]);

        return '10X98765432'[$sum % 11];
    }

    public static function parse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidRicException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidRicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        // The unchecked fifteen-digit form shares this type-level detection contract.
        return [];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('RIC has no canonical text.');
        }

        return $value;
    }

    public function addressCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    /** YYMMDD for the historical form, YYYYMMDD for GB 11643-1999. */
    public function dateCode(): string
    {
        $value = $this->value();

        return substr($value, 6, strlen($value) === 18 ? 8 : 6);
    }

    public function encodedBirthDate(): ?DateTimeImmutable
    {
        $code = $this->dateCode();

        return strlen($code) === 8 ? new DateTimeImmutable($code.' UTC') : null;
    }

    /** Sequence parity is independent of the historical form's missing century. */
    public function encodedSex(): EncodedSex
    {
        $value = $this->value();
        $last = strlen($value) === 15 ? $value[14] : $value[16];

        return (int) $last % 2 === 1 ? EncodedSex::Male : EncodedSex::Female;
    }

    /** Ordinary 19xx upgrade, with independent confirmation of the year and an explicit civil day. */
    public function toRic18(#[\SensitiveParameter] int $birthYear, #[\SensitiveParameter] DateTimeImmutable $now): ?self
    {
        $value = $this->value();
        if (strlen($value) !== 15 || $birthYear !== 1900 + (int) substr($value, 6, 2)) {
            return null;
        }
        $body = $this->addressCode().'19'.substr($value, 6);

        return self::tryParse($body.self::control($body), $now);
    }

    /** Project an ordinary 19xx upgrade back to a possible earlier spelling. Preserve the validation day. */
    public function toRic15Candidate(): ?self
    {
        $value = $this->value();
        if (strlen($value) !== 18 || substr($value, 6, 2) !== '19') {
            return null;
        }

        return new self($this->addressCode().substr($value, 8, 9), self::restoredReference($this->__serialize()));
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RicFormat $format = RicFormat::Raw): string
    {
        return match ($format) {
            RicFormat::Raw => $this->value(),
            RicFormat::Masked => Mask::window($this->value()),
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
