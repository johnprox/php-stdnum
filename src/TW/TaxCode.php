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
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\BirthDate;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/**
 * Taiwanese individual Tax Code for taxpayers without a National ID or UI Number (docs/reference/tw.md#tw-tax-code-provenance).
 *
 * @see https://www.mof.gov.tw/eng/download/16968
 */
#[NumberType(iso: Iso::TW, kind: Kind::Tax, name: 'Taiwanese individual Tax Code', localName: '稅籍編號', additionalKinds: [Kind::Person], id: 'tw.tax_code')]
final readonly class TaxCode implements EncodesBirthDate, Fakeable, TemporalDetectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $offset = $rng->nextInt(0, 364);
        $date = (new DateTimeImmutable('1985-01-01 UTC'))->modify(sprintf('%d days', $offset));

        return new self('9'.$date->format('ymd'));
    }

    public function __construct(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTaxCodeException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9A-Za-z]+\z/D', $value) !== 1) {
            throw InvalidTaxCodeException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length === 7) {
            if (preg_match('/\A9([0-9]{2})([0-9]{2})([0-9]{2})\z/D', $value, $parts) !== 1) {
                throw InvalidTaxCodeException::invalidFormat($value);
            }
            // Every possible leap-day suffix is represented in 2000–2099.
            // The code itself does not identify the century of birth.
            if (! checkdate((int) $parts[2], (int) $parts[3], 2000 + (int) $parts[1])) {
                throw InvalidTaxCodeException::invalidDate($value);
            }
        } elseif ($length === 10) {
            if (preg_match('/\A([0-9]{4})([0-9]{2})([0-9]{2})[A-Za-z]{2}\z/D', $value, $parts) !== 1) {
                throw InvalidTaxCodeException::invalidFormat($value);
            }
            if (! BirthDate::check((int) $parts[1], (int) $parts[2], (int) $parts[3], $now)->isValid()) {
                throw InvalidTaxCodeException::invalidDate($value);
            }
        } else {
            throw InvalidTaxCodeException::invalidLength($value);
        }
        $this->validationDay = $now === null ? null : date_format($now, 'X-m-d');
        $this->number = new SensitiveParameterValue(strtoupper($value));
    }

    public static function parse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidTaxCodeException) {
            return null;
        }
    }

    public static function isValid(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): bool
    {
        return self::tryParse($value, $now) !== null;
    }

    public static function check(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?InvalidReason
    {
        try {
            new self($value, $now);

            return null;
        } catch (InvalidTaxCodeException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::EmbeddedDate];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Tax Code has no canonical text.');
        }

        return $value;
    }

    /** YYMMDD after the leading 9, or YYYYMMDD before the name letters. */
    public function getDateCode(): string
    {
        $value = $this->value();

        return strlen($value) === 7 ? substr($value, 1) : substr($value, 0, 8);
    }

    public function getBirthDate(): ?DateTimeImmutable
    {
        $code = $this->getDateCode();

        return strlen($code) === 8 ? new DateTimeImmutable($code.' UTC') : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TaxCodeFormat $format = TaxCodeFormat::Raw): string
    {
        return match ($format) {
            TaxCodeFormat::Raw => $this->value(),
            TaxCodeFormat::Masked => Mask::window($this->value()),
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
