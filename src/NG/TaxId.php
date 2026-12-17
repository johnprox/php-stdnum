<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NG;

use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Nigerian harmonised Tax ID (docs/reference/ng.md#ng-tax-id-provenance).
 *
 * @link https://einvoice.nrs.gov.ng/understanding-taxid
 */
#[NumberType(iso: Iso::NG, kind: Kind::Tax, name: 'Nigerian harmonised Tax ID', abbreviation: 'Tax ID', additionalKinds: [Kind::Person, Kind::Company], id: 'ng.tax_id')]
final readonly class TaxId implements SemanticExtractor, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTaxIdException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTaxIdException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidTaxIdException::invalidLength($value);
        }
        if (! Luhn::isValid($value)) {
            throw InvalidTaxIdException::invalidChecksum($value);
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
        } catch (InvalidTaxIdException) {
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
        } catch (InvalidTaxIdException $exception) {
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
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Tax ID has no canonical text.');
        }

        return $value;
    }

    public function getIssueYearSuffix(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getSourceCode(): string
    {
        return $this->value()[2];
    }

    public function getStateCode(): string
    {
        return substr($this->value(), 3, 2);
    }

    public function getHashFragment(): string
    {
        return substr($this->value(), 5, 7);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[12];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TaxIdFormat $format = TaxIdFormat::Raw): string
    {
        return match ($format) {
            TaxIdFormat::Raw => $this->value(),
            TaxIdFormat::Masked => Mask::window($this->value()),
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
