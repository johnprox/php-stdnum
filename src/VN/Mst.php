<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\VN;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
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

/** Vietnamese tax identification number, including the personal-ID substitution (docs/reference/vn.md#vn-mst-provenance). */
#[NumberType(iso: Iso::VN, kind: Kind::Tax, name: 'Vietnamese tax identification number', localName: 'Mã số thuế', abbreviation: 'MST', additionalKinds: [Kind::Person, Kind::Company], id: 'vn.mst')]
final readonly class Mst implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidMstException::inputTooLarge($value);
        }
        if (preg_match('/\A(?:[0-9]{10}-[0-9]{3}|[0-9]{2}-[0-9]{7}-[0-9](?:-[0-9]{3})?)\z/', $value) === 1) {
            $value = str_replace('-', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidMstException::invalidFormat($value);
        }
        $length = strlen($value);
        if (! in_array($length, [10, 12, 13], true)) {
            throw InvalidMstException::invalidLength($value);
        }
        // The 12-digit identity assigned by Public Security has its own formation rules.
        if ($length !== 12 && (substr($value, 2, 7) === '0000000' || substr($value, 10) === '000')) {
            throw InvalidMstException::invalidComponent($value);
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
        } catch (InvalidMstException) {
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
        } catch (InvalidMstException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Generate a ten-digit independent-unit number under Circular 79/1998, Annex 1. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = str_pad((string) Fake::rng($seed)->nextInt(1, 999_999), 6, '0', STR_PAD_LEFT);
        // Prefix 01 contributes 29. The tentative seventh serial digit, 0, contributes nothing.
        $remainder = (29 + Weighted::sum($serial, [23, 19, 17, 13, 7, 5])) % 11;
        if ($remainder === 0) {
            // Skip the unusable body. Incrementing the final digit adds 3, producing control 7.
            return new static('01'.$serial.'17');
        }

        return new static('01'.$serial.'0'.(10 - $remainder));
    }

    public function allocationRangeCode(): ?string
    {
        return strlen($this->value()) === 12 ? null : substr($this->value(), 0, 2);
    }

    public function serialNumber(): ?string
    {
        return strlen($this->value()) === 12 ? null : substr($this->value(), 2, 7);
    }

    /** N10 of the tax code, unverified. The twelve-digit personal layout has no such field. */
    public function checkDigit(): ?string
    {
        return strlen($this->value()) === 12 ? null : $this->value()[9];
    }

    public function suffix(): ?string
    {
        return strlen($this->value()) === 13 ? substr($this->value(), 10) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('MST has no canonical text.');
        }

        return $value;
    }

    /** First ten positions of a suffixed tax-issued number. A parent relationship needs separate evidence. */
    public function toTenDigitBase(): ?self
    {
        return $this->suffix() === null ? null : new self(substr($this->value(), 0, 10));
    }

    /** Add the supplied ordinal to a ten-digit tax-issued base. */
    public function withSuffix(#[\SensitiveParameter] string $suffix): ?self
    {
        if (preg_match('/\A[0-9]{3}\z/', $suffix) !== 1 || $suffix === '000') {
            throw new InvalidArgumentException('MST suffix requires three ASCII digits from 001 to 999.');
        }

        return strlen($this->value()) === 10 ? new self($this->value().$suffix) : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] MstFormat $format = MstFormat::Raw): string
    {
        return match ($format) {
            MstFormat::Raw => $this->value(),
            MstFormat::Masked => Mask::window($this->value()),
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
