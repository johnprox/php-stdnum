<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\JP;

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

/** Japanese Corporate Number (docs/reference/jp.md#jp-corporate-number-provenance). */
#[NumberType(iso: Iso::JP, kind: Kind::Company, name: 'Japanese Corporate Number', localName: '法人番号', abbreviation: 'JCN', additionalKinds: [Kind::Tax], id: 'jp.corporate_number')]
final readonly class CorporateNumber implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCorporateNumberException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidCorporateNumberException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidCorporateNumberException::invalidLength($value);
        }
        if ($value[0] !== self::computeCheckDigit(substr($value, 1))) {
            throw InvalidCorporateNumberException::invalidChecksum($value);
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
        } catch (InvalidCorporateNumberException) {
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
        } catch (InvalidCorporateNumberException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Generate within the published 7-series base for bodies without incorporation registration. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = str_pad((string) Fake::rng($seed)->nextInt(0, 999_999), 6, '0', STR_PAD_LEFT);
        $base = '700000'.$serial;

        return new static(self::computeCheckDigit($base).$base);
    }

    private static function computeCheckDigit(#[\SensitiveParameter] string $base): string
    {
        $sum = Weighted::sum($base, [2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1]);

        return (string) (9 - $sum % 9);
    }

    public function checkDigit(): string
    {
        return $this->value()[0];
    }

    /** Twelve digits after the leading control. */
    public function baseNumber(): string
    {
        return substr($this->value(), 1);
    }

    /** Category of the published series. Unmapped and unused prefixes give null. */
    public function category(): ?CorporateNumberCategory
    {
        $base = $this->baseNumber();
        if ($base[0] === '7') {
            return CorporateNumberCategory::OtherOrganization;
        }
        $office = (int) substr($base, 0, 4);
        if ($office >= 100 && $office <= 5000) {
            return CorporateNumberCategory::RegisteredCorporation;
        }

        return match (substr($base, 0, 6)) {
            '000011' => CorporateNumberCategory::LegislativeBody,
            '000012' => CorporateNumberCategory::AdministrativeBody,
            '000013' => CorporateNumberCategory::JudicialBody,
            '000020', '000030' => CorporateNumberCategory::LocalPublicBody,
            default => null,
        };
    }

    public function registryOfficeCode(): ?string
    {
        return $this->category() === CorporateNumberCategory::RegisteredCorporation
            ? substr($this->value(), 1, 4) : null;
    }

    public function organizationCode(): ?string
    {
        return $this->category() === CorporateNumberCategory::RegisteredCorporation
            ? substr($this->value(), 5, 2) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CorporateNumber has no canonical text.');
        }

        return $value;
    }

    /** Invoice spelling for a business with this Corporate Number. Approval is external. */
    public function toInvoiceRegistrationNumber(): InvoiceRegistrationNumber
    {
        return new InvoiceRegistrationNumber('T'.$this->value());
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CorporateNumberFormat $format = CorporateNumberFormat::Raw): string
    {
        return match ($format) {
            CorporateNumberFormat::Raw => $this->value(),
            CorporateNumberFormat::Masked => Mask::window($this->value()),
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
