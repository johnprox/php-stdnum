<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

use DateTimeImmutable;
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

/** British Columbia Personal Health Number (docs/reference/ca.md#ca-bc-phn-provenance). */
#[NumberType(iso: Iso::CA, kind: Kind::Person, name: 'British Columbia Personal Health Number', abbreviation: 'PHN', id: 'ca.bc_phn')]
final readonly class BcPhn implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBcPhnException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            if (preg_match('/\A[0-9]{4} [0-9]{3} [0-9]{3}\z/D', $value) !== 1) {
                throw InvalidBcPhnException::invalidFormat($value);
            }
            $value = str_replace(' ', '', $value);
        }
        // Legacy HealthNetBC messages carried the PHN in a zero-padded 13-place field.
        if (strlen($value) === 13 && str_starts_with($value, '000')) {
            $value = substr($value, 3);
        }
        if (strlen($value) !== 10) {
            throw InvalidBcPhnException::invalidLength($value);
        }
        if ($value[0] !== '9') {
            throw InvalidBcPhnException::invalidComponent($value);
        }

        $sum = Weighted::sum(substr($value, 1, 8), [2, 4, 8, 5, 10, 9, 7, 3]);
        // Results 10 and 11 have no single-digit encoding.
        if (11 - ($sum % 11) !== (int) $value[9]) {
            throw InvalidBcPhnException::invalidChecksum($value);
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
        } catch (InvalidBcPhnException) {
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
        } catch (InvalidBcPhnException $exception) {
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
        $prefix = sprintf('%07d', Fake::rng($seed)->nextInt(0, 9_999_999));
        $residue = Weighted::sum($prefix, [2, 4, 8, 5, 10, 9, 7]) % 11;
        // An eighth payload digit of 1 shifts the unrepresentable residues 0 and 1 by three.
        $last = $residue < 2 ? 1 : 0;

        return new static('9'.$prefix.$last.(11 - $residue - 3 * $last));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('PHN has no canonical text.');
        }

        return $value;
    }

    public function body(): string
    {
        return substr($this->value(), 0, 9);
    }

    public function checkDigit(): string
    {
        return $this->value()[9];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BcPhnFormat $format = BcPhnFormat::Raw): string
    {
        return match ($format) {
            BcPhnFormat::Raw => $this->value(),
            BcPhnFormat::Masked => Mask::window($this->value()),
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
