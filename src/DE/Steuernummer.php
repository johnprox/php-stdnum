<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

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
use Stdnum\DE\Internal\SteuernummerControl;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Nationwide ELSTER representation of the tax case number, de.steuernummer. */
#[NumberType(iso: Iso::DE, kind: Kind::Tax, name: 'German tax number (ELSTER representation)', localName: 'Steuernummer', id: 'de.steuernummer')]
final readonly class Steuernummer implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** One published training or test tax office example per Land, ELSTER table 4-1. */
    private const TEST_NUMBERS = [
        '2866081508156', '9198081508152', '1197081508154', '3098081508157',
        '2497012301233', '2293081508150', '2653081508158', '4098081508157',
        '2388081508158', '5400081508159', '2799081508152', '1096081508187',
        '3248081508156', '3198081508152', '2138081508154', '4198081508152',
    ];

    private SensitiveParameterValue $number;

    public function __construct(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ) {
        if (InputBound::exceeds($value)) {
            throw InvalidSteuernummerException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidSteuernummerException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidSteuernummerException::invalidLength($value);
        }
        if ($value[4] !== '0') {
            throw InvalidSteuernummerException::invalidComponent($value);
        }
        if ($policy === SteuernummerPolicy::Elster2026Checksum) {
            $digit = SteuernummerControl::expected($value);
            if ($digit === null) {
                throw InvalidSteuernummerException::unknownProcedure($value);
            }
            if ($digit !== (int) $value[12]) {
                throw InvalidSteuernummerException::invalidChecksum($value);
            }
        }
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): self {
        return new self($value, $policy);
    }

    public static function tryParse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): ?self {
        try {
            return new self($value, $policy);
        } catch (InvalidSteuernummerException) {
            return null;
        }
    }

    public static function isValid(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): bool {
        return self::tryParse($value, $policy) !== null;
    }

    public static function check(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] SteuernummerPolicy $policy = SteuernummerPolicy::Structural,
    ): ?InvalidReason {
        try {
            new self($value, $policy);

            return null;
        } catch (InvalidSteuernummerException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $index = Fake::rng($seed)->nextInt(0, count(self::TEST_NUMBERS) - 1);

        return new static(self::TEST_NUMBERS[$index]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Steuernummer has no canonical text.');
        }

        return $value;
    }

    /** Four supplied digits, possibly an unknown office under the structural policy. */
    public function taxOfficeNumber(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function districtNumber(): ?string
    {
        $width = $this->districtWidth();

        return $width === null ? null : substr($this->value(), 5, $width);
    }

    public function distinguishingNumber(): ?string
    {
        $width = $this->districtWidth();

        return $width === null ? null : substr($this->value(), 5 + $width, 7 - $width);
    }

    /** As supplied, including under the structural policy. */
    public function checkDigit(): string
    {
        return $this->value()[12];
    }

    /** ELSTER Bundesschema. The layout is independent of the control procedure. */
    private function districtWidth(): ?int
    {
        $office = $this->taxOfficeNumber();

        return match ($office[0]) {
            '5' => 4,
            '1', '3', '4', '9' => 3,
            '2' => in_array($office[1], ['1', '2', '3', '4', '6', '7', '8'], true) ? 3 : null,
            default => null,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] SteuernummerFormat $format = SteuernummerFormat::Raw): string
    {
        return match ($format) {
            SteuernummerFormat::Raw => $this->value(),
            SteuernummerFormat::Masked => Mask::window($this->value()),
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
