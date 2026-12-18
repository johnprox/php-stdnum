<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TH;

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
 * Thai memorandum of association registration number (docs/reference/th.md#th-moa-provenance).
 *
 * [CORROBORATED:th-moa-historical-layout] The predecessor notice specifies the 2004–2005 layout.
 *
 * @see https://www.dbd.go.th/data-storage/attachment/ed617ab52a4eb7e721c78a06.pdf
 */
#[NumberType(iso: Iso::TH, kind: Kind::Company, name: 'Thai memorandum of association registration number', localName: 'เลขทะเบียนหนังสือบริคณห์สนธิ', abbreviation: 'MOA', id: 'th.moa')]
final readonly class Moa implements Fakeable, Detectable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const string MEMORANDUM_CLASSES = '46';

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new self(sprintf('01083447%04d0', Fake::rng($seed)->nextInt(1, 9999)));
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidMoaException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 13) {
                throw InvalidMoaException::invalidLength($value);
            }
            // An ungrouped number can belong to either edition of the register.
            $classes = $value[3].$value[5];
        } elseif (preg_match('/\A[0-9] [0-9]{2} ([0-9]) [0-9]{3} [0-9]{5} [0-9]\z/D', $value, $match) === 1) {
            $classes = $match[1];
        } elseif (preg_match('/\A[0-9] [0-9]{2} [0-9]{2} ([0-9]) [0-9]{2} [0-9]{4} [0-9]\z/D', $value, $match) === 1) {
            $classes = $match[1];
        } else {
            throw InvalidMoaException::invalidFormat($value);
        }
        if ($value[0] !== '0' || strpbrk($classes, self::MEMORANDUM_CLASSES) === false) {
            throw InvalidMoaException::invalidComponent($value);
        }
        $this->number = new SensitiveParameterValue(str_replace(' ', '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidMoaException) {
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
        } catch (InvalidMoaException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Canonical text loses any grouping used to select the parser branch. */
    public function variant(): ?MoaVariant
    {
        $modern = $this->fitsModernLayout();
        $historical = $this->fitsHistoricalLayout();
        if ($modern === $historical) {
            return null;
        }

        return $modern ? MoaVariant::Modern : MoaVariant::Historical;
    }

    private function fitsModernLayout(): bool
    {
        $value = $this->value();

        return str_contains(self::MEMORANDUM_CLASSES, $value[3]) && substr($value, 7, 5) !== '00000';
    }

    private function fitsHistoricalLayout(): bool
    {
        $value = $this->value();

        // The earlier notice applied to memoranda only in BE 2547 and 2548.
        return str_contains(self::MEMORANDUM_CLASSES, $value[5])
            && in_array(substr($value, 6, 2), ['47', '48'], true)
            && substr($value, 8, 4) !== '0000';
    }

    public function provinceCode(): string
    {
        return substr($this->value(), 1, 2);
    }

    public function registrationOfficeCode(): ?string
    {
        return $this->variant() === MoaVariant::Historical ? substr($this->value(), 3, 2) : null;
    }

    public function classCode(): ?string
    {
        $value = $this->value();

        return match ($this->variant()) {
            MoaVariant::Historical => $value[5],
            MoaVariant::Modern => $value[3],
            null => $value[3] === $value[5] && $this->fitsModernLayout() ? $value[3] : null,
        };
    }

    /** Final digits of the Buddhist registration year, with their original precision. */
    public function registrationYearDigits(): ?string
    {
        return match ($this->variant()) {
            MoaVariant::Historical => substr($this->value(), 6, 2),
            MoaVariant::Modern => substr($this->value(), 4, 3),
            null => null,
        };
    }

    public function sequenceNumber(): ?string
    {
        return match ($this->variant()) {
            MoaVariant::Historical => substr($this->value(), 8, 4),
            MoaVariant::Modern => substr($this->value(), 7, 5),
            null => null,
        };
    }

    /** Supplied position, including the earlier provisional zero. */
    public function checkDigit(): string
    {
        return $this->value()[12];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Thai memorandum of association registration number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] MoaFormat $format = MoaFormat::Raw): string
    {
        return match ($format) {
            MoaFormat::Raw => $this->value(),
            MoaFormat::Masked => Mask::window($this->value()),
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
