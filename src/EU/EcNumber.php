<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * EC substance inventory number (EINECS, ELINCS or NLP). See eu.ecnumber.
 *
 * [CORROBORATED:eu-ecnumber-elincs-remainder-ten] Historic ELINCS references can print one at remainder ten.
 */
#[NumberType(iso: Iso::EU, kind: Kind::Object, name: 'European Community substance inventory number', abbreviation: 'EC Number', id: 'eu.ecnumber')]
final readonly class EcNumber implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEcNumberException::inputTooLarge($value);
        }
        $digits = $value;
        if (preg_match('/\A[0-9]{3}-[0-9]{3}-[0-9]\z/D', $value) === 1) {
            $digits = str_replace('-', '', $value);
        }
        if (! ctype_digit($digits)) {
            throw InvalidEcNumberException::invalidFormat($value);
        }
        if (strlen($digits) !== 7) {
            throw InvalidEcNumberException::invalidLength($value);
        }

        $first = $digits[0];
        $minimum = match ($first) {
            '2', '3' => 200001,
            '4' => 400010,
            '5' => 500001,
            default => throw InvalidEcNumberException::invalidComponent($value),
        };
        if ((int) substr($digits, 0, 6) < $minimum) {
            throw InvalidEcNumberException::invalidComponent($value);
        }
        $remainder = self::remainder($digits);
        $control = $first === '4' && $remainder === 10 ? 1 : $remainder;
        if ((int) $digits[6] !== $control) {
            throw InvalidEcNumberException::invalidChecksum($value);
        }
        $this->value = substr($digits, 0, 3).'-'.substr($digits, 3, 3).'-'.$digits[6];
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidEcNumberException) {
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
        } catch (InvalidEcNumberException $exception) {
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
        $stem = (string) Fake::rng($seed)->nextInt(200_001, 299_999);
        if (self::remainder($stem) === 10) {
            // Weight six makes either neighbouring units digit yield a decimal control.
            $stem = (string) ((int) $stem + ($stem[5] === '9' ? -1 : 1));
        }

        return new static($stem.self::remainder($stem));
    }

    private static function remainder(#[\SensitiveParameter] string $digits): int
    {
        return Weighted::sum($digits, [1, 2, 3, 4, 5, 6]) % 11;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function getSeries(): EcNumberSeries
    {
        return match ($this->value[0]) {
            '4' => EcNumberSeries::Elincs,
            '5' => EcNumberSeries::Nlp,
            default => EcNumberSeries::Einecs, // Validated leading 2 or 3.
        };
    }

    /** As printed, including the historical ELINCS exception. */
    public function getCheckDigit(): string
    {
        return $this->value[8];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EcNumberFormat $format = EcNumberFormat::Raw): string
    {
        return match ($format) {
            EcNumberFormat::Raw => $this->value(),
            EcNumberFormat::Masked => Mask::window($this->value()),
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
}
