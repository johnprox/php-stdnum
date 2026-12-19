<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use JsonSerializable;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** CAS Registry Number. See global.cas_rn for its source and scope. */
#[GlobalNumberType(kind: Kind::Object, name: 'CAS Registry Number', abbreviation: 'CAS RN', id: 'global.cas_rn')]
final readonly class CasRn implements SemanticExtractor, Detectable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCasRnException::inputTooLarge($value);
        }
        $digits = $value;
        if (preg_match('/\A[0-9]{2,7}-[0-9]{2}-[0-9]\z/D', $value) === 1) {
            $digits = str_replace('-', '', $value);
        }
        if (! ctype_digit($digits)) {
            throw InvalidCasRnException::invalidFormat($value);
        }
        $length = strlen($digits);
        if ($length < 5 || $length > 10) {
            throw InvalidCasRnException::invalidLength($value);
        }
        $sum = Weighted::sum($digits, range($length - 1, 1));
        if ($sum % 10 !== (int) $digits[$length - 1]) {
            throw InvalidCasRnException::invalidChecksum($value);
        }
        $this->value = substr($digits, 0, -3).'-'.substr($digits, -3, 2).'-'.$digits[$length - 1];
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCasRnException) {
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
        } catch (InvalidCasRnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        return $this->value;
    }

    /** First two groups in sequence, including any leading zeroes. */
    public function sequenceNumber(): string
    {
        return str_replace('-', '', substr($this->value, 0, -2));
    }

    public function checkDigit(): string
    {
        return substr($this->value, -1);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CasRnFormat $format = CasRnFormat::Raw): string
    {
        return match ($format) {
            CasRnFormat::Raw => $this->value(),
            CasRnFormat::Masked => Mask::window($this->value()),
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
}
