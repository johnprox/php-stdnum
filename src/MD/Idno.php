<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MD;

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
 * Moldovan state identification number of a legal unit (docs/reference/md.md#md-idno-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/moldova-tin.pdf
 */
#[NumberType(iso: Iso::MD, kind: Kind::Company, name: 'Moldovan state identification number of a legal unit', localName: 'Numărul de identificare de stat al unității de drept', abbreviation: 'IDNO', additionalKinds: [Kind::Tax], id: 'md.idno')]
final readonly class Idno implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIdnoException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidIdnoException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidIdnoException::invalidLength($value);
        }
        if ($value[0] !== '1') {
            throw InvalidIdnoException::invalidComponent($value);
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
        } catch (InvalidIdnoException) {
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
        } catch (InvalidIdnoException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Historical 2012, office 001 profile with a synthetic sequence and opaque K. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('1012001%05d%d', $rng->nextInt(0, 99_999), $rng->nextInt(0, 9)));
    }

    public function allocationYearDigits(): string
    {
        return substr($this->value(), 1, 3);
    }

    public function registrationOfficeCode(): string
    {
        return substr($this->value(), 4, 3);
    }

    public function sequenceNumber(): string
    {
        return substr($this->value(), 7, 5);
    }

    /** Supplied K field without arithmetic verification. */
    public function checkDigit(): string
    {
        return $this->value()[12];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('IDNO has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] IdnoFormat $format = IdnoFormat::Raw): string
    {
        return match ($format) {
            IdnoFormat::Raw => $this->value(),
            IdnoFormat::Masked => Mask::window($this->value()),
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
