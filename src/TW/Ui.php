<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TW;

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
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Taiwan UI number for foreign nationals (docs/reference/tw.md#tw-ui-provenance). */
#[NumberType(iso: Iso::TW, kind: Kind::Person, name: 'Taiwan UI number for foreign nationals', localName: '外來人口統一證號', abbreviation: 'UI No.', additionalKinds: [Kind::Tax], id: 'tw.ui')]
final readonly class Ui implements EncodesSex, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidUiException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z][A-D89][0-9]*\z/D', $value) !== 1) {
            throw InvalidUiException::invalidFormat($value);
        }
        if (strlen($value) !== 10) {
            throw InvalidUiException::invalidLength($value);
        }
        // The Ministry of Finance explicitly provides for a failed control matching the physical card.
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
        } catch (InvalidUiException) {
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
        } catch (InvalidUiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Standard A90 profile of the current number, with a six-digit serial. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = str_pad((string) Fake::rng($seed)->nextInt(0, 999_999), 6, '0', STR_PAD_LEFT);
        // A maps to 10 and contributes one. The 9 and 0 contribute 72.
        $sum = 73 + Weighted::sum($serial, [6, 5, 4, 3, 2, 1]);

        return new static('A90'.$serial.((10 - $sum % 10) % 10));
    }

    public function getRegionCode(): string
    {
        return $this->value()[0];
    }

    public function getSex(): EncodedSex
    {
        return match ($this->value()[1]) {
            'A', 'C', '8' => EncodedSex::Male,
            'B', 'D', '9' => EncodedSex::Female,
            default => throw new LogicException('Unexpected UI sex code after validation.'),
        };
    }

    public function getCategoryCode(): ?string
    {
        return ctype_digit($this->value()[1]) ? $this->value()[2] : null;
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), $this->getCategoryCode() === null ? 2 : 3, -1);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Ui has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] UiFormat $format = UiFormat::Raw): string
    {
        return match ($format) {
            UiFormat::Raw => $this->value(),
            UiFormat::Masked => Mask::window($this->value()),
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
