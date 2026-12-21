<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ID;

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
 * Indonesia's civil population register number (NIK).
 * [CORROBORATED:id-nik-consular-sequence] Domestic and overseas NIKs use the same named SIAK issuance sequence.
 * [UNSOURCED:id-nik-allocation] Historical regional assignments and issued sequences are unchecked.
 * The register accepts migrated birth-date codes. See id.nik.
 */
#[NumberType(iso: Iso::ID, kind: Kind::Person, name: 'Indonesian population identification number', localName: 'Nomor Induk Kependudukan', abbreviation: 'NIK', additionalKinds: [Kind::Tax], id: 'id.nik')]
final readonly class Nik implements SemanticExtractor, Fakeable, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $dayOfYear = $rng->nextInt(1, 365);
        $date = (new DateTimeImmutable('@0'))->setDate(1985, 1, $dayOfYear);
        $day = (int) $date->format('d') + 40 * $rng->nextInt(0, 1);

        return new self(sprintf('327605%02d%s%04d', $day, $date->format('my'), $rng->nextInt(1, 9999)));
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNikException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidNikException::invalidFormat($value);
        }
        if (strlen($value) !== 16) {
            throw InvalidNikException::invalidLength($value);
        }
        if (str_ends_with($value, '0000')) {
            throw InvalidNikException::invalidComponent($value);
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
        } catch (InvalidNikException) {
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
        } catch (InvalidNikException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> The registry allocation and historical components stay opaque. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Explicit disclosure of the canonical identifier. */
    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Indonesian NIK has no canonical text.');
        }

        return $value;
    }

    /** Initial registration area or mission field. */
    public function registrationCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    /** Raw, including day offsets and non-calendar legacy codes. */
    public function dateCode(): string
    {
        return substr($this->value(), 6, 6);
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 12, 4);
    }

    /** Resident NPWP spelling. Eligibility, matching and activation are external. */
    public function toNpwp(): Npwp
    {
        return new Npwp($this->value());
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NikFormat $format = NikFormat::Raw): string
    {
        return match ($format) {
            NikFormat::Raw => $this->value(),
            NikFormat::Masked => Mask::window($this->value()),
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
