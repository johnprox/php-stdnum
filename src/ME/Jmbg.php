<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ME;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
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
 * Montenegrin personal master number (docs/reference/me.md#me-jmbg-provenance).
 *
 * @see https://wapi.gov.me/download/2f73d3b5-ff9e-4818-bf67-0c9550f8d7ae?version=1.0
 */
#[NumberType(iso: Iso::ME, kind: Kind::Person, name: 'Montenegrin personal master number', localName: 'Jedinstveni matični broj lica', abbreviation: 'JMBG', additionalKinds: [Kind::Tax], id: 'me.jmbg')]
final readonly class Jmbg implements EncodesSex, Fakeable, Detectable, BranchCorroborated, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use PersonalRegisterFields;
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $prefix = sprintf('%02d0100924', $rng->nextInt(1, 31));
        $serial = 10 * $rng->nextInt(0, 49);
        $body = $prefix.sprintf('%03d', $serial);
        $remainder = Weighted::sum($body, [7, 6, 5, 4, 3, 2, 7, 6, 5, 4, 3, 2]) % 11;
        // The initial units digit is zero. Advancing once adds exactly two to the weighted sum.
        if ($remainder < 2) {
            $body = $prefix.sprintf('%03d', $serial + 1);
            $remainder += 2;
        }

        return new self($body.(11 - $remainder));
    }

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
        return [Corroboration::Checksum, Corroboration::EmbeddedDate];
    }

    /** @return list<Corroboration> */
    public function corroborations(): array
    {
        $value = $this->value();
        $sum = Weighted::sum($value, [7, 6, 5, 4, 3, 2, 7, 6, 5, 4, 3, 2]);
        // The decimal terminal can only match a complement of 1..9.
        // Earlier assignments remain valid under art. 35.
        return 11 - ($sum % 11) === (int) $value[12]
            ? self::corroboration()
            : [Corroboration::EmbeddedDate];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('JMBG has no canonical text.');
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
