<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AT;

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
 * Austrian business register number (docs/reference/at.md#at-businessid-provenance).
 *
 * @see https://edikte.justiz.gv.at/edikte/ex/edparm3.nsf/hb/oz_fn
 */
#[NumberType(iso: Iso::AT, kind: Kind::Company, name: 'Austrian business register number', localName: 'Firmenbuchnummer', abbreviation: 'FN', additionalKinds: [Kind::Person], id: 'at.businessid')]
final readonly class Firmenbuchnummer implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidFirmenbuchnummerException::inputTooLarge($value);
        }
        if (preg_match('/\A(?:FN ?)?([0-9]+)[ -]?([A-Za-z])\z/D', $value, $parts) !== 1) {
            throw InvalidFirmenbuchnummerException::invalidFormat($value);
        }
        if (strlen($parts[1]) > 6) {
            throw InvalidFirmenbuchnummerException::invalidLength($value);
        }
        $serial = (int) $parts[1];
        $letter = strtolower($parts[2]);
        if (self::checkLetter($serial) !== $letter) {
            throw InvalidFirmenbuchnummerException::invalidChecksum($value);
        }
        $canonical = $serial.$letter;
        $this->number = new SensitiveParameterValue($canonical);
    }

    private static function checkLetter(#[\SensitiveParameter] int $serial): string
    {
        // BMF ZG interface, pp. 21 and 25. Each remainder has one check letter.
        return 'abdfghikmpstvwxyz'[$serial % 17];
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidFirmenbuchnummerException) {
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
        } catch (InvalidFirmenbuchnummerException $exception) {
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
        $serial = Fake::rng($seed)->nextInt(1, 999_999);

        return new static($serial.self::checkLetter($serial));
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), 0, -1);
    }

    public function getControlLetter(): string
    {
        return substr($this->value(), -1);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('FN has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] FirmenbuchnummerFormat $format = FirmenbuchnummerFormat::Raw): string
    {
        return match ($format) {
            FirmenbuchnummerFormat::Raw => $this->value(),
            FirmenbuchnummerFormat::Masked => Mask::window($this->value()),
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
