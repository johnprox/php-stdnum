<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MK;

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
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\PersonalRegisterFields;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * North Macedonian citizen identification number (docs/reference/mk.md#mk-jmbg-provenance).
 *
 * @see https://portal.mdt.gov.mk/post-body-files/zakoni-mvr-file-9StW.pdf
 */
#[NumberType(iso: Iso::MK, kind: Kind::Person, name: 'North Macedonian citizen identification number', localName: 'Единствен матичен број на граѓанинот', abbreviation: 'ЕМБГ', additionalKinds: [Kind::Tax], id: 'mk.jmbg')]
final readonly class Jmbg implements EncodesSex, Fakeable, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use PersonalRegisterFields;
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $prefix = sprintf('%02d0198541', $rng->nextInt(1, 31));
        $serial = 10 * $rng->nextInt(0, 49);
        $body = $prefix.sprintf('%03d', $serial);
        $remainder = Weighted::sum($body, [7, 6, 5, 4, 3, 2, 7, 6, 5, 4, 3, 2]) % 11;
        // The initial units digit is zero. Advancing once adds exactly two to the weighted sum.
        if ($remainder === 1) {
            $body = $prefix.sprintf('%03d', $serial + 1);
            $remainder += 2;
        }

        return new self($body.((11 - $remainder) % 11));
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
        $area = (int) substr($value, 7, 2);
        if ($area < 41 || $area > 49) {
            throw InvalidJmbgException::invalidArea($value);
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
        return [Corroboration::EmbeddedDate, Corroboration::RegionTable];
    }

    /**
     * Use the civil number as the citizen's tax number under UJP rulebook art. 2(4).
     * Supply independently established citizenship. Other jurisdictions return null.
     */
    public function toEdb(#[\SensitiveParameter] Iso $citizenship): ?Edb
    {
        return $citizenship === Iso::MK ? new Edb($this->value()) : null;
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
