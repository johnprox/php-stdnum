<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IN;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Indian Financial System Code as a standalone institutional routing field.
 *
 * @see https://www.rbi.org.in/commonperson/English/Scripts/FAQs.aspx?Id=274
 * @see docs/reference/in.md#in-ifsc-provenance
 */
#[NumberType(iso: Iso::IN, kind: Kind::Bank, name: 'Indian Financial System Code', abbreviation: 'IFSC', id: 'in.ifsc')]
final readonly class Ifsc implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIfscException::inputTooLarge($value);
        }
        $canonical = strtoupper($value);
        if (preg_match('/\A[A-Z0-9]+\z/D', $canonical) !== 1) {
            throw InvalidIfscException::invalidFormat($value);
        }
        if (strlen($canonical) !== 11) {
            throw InvalidIfscException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z]{4}0/', $canonical) !== 1) {
            throw InvalidIfscException::invalidFormat($value);
        }
        $this->value = $canonical;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidIfscException) {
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
        } catch (InvalidIfscException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Generate a synthetic lexical fixture, independently of allocation and the clock. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $random = Fake::rng($seed);
        $bank = '';
        foreach (range(1, 4) as $_) {
            $bank .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$random->nextInt(0, 25)];
        }
        $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $branch = '';
        foreach (range(1, 6) as $_) {
            $branch .= $alphabet[$random->nextInt(0, 35)];
        }

        return new static($bank.'0'.$branch);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function getBankCode(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function getBranchCode(): string
    {
        return substr($this->value(), 5, 6);
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] IfscFormat $format = IfscFormat::Raw): string
    {
        return match ($format) {
            IfscFormat::Raw => $this->value,
            IfscFormat::Masked => Mask::window($this->value),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
