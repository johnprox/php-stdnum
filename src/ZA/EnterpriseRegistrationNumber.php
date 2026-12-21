<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ZA;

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

/** South African full and historical enterprise registration number. See za.enterprise_registration_number. */
#[NumberType(iso: Iso::ZA, kind: Kind::Company, name: 'South African enterprise registration number', abbreviation: 'CIPC', id: 'za.enterprise_registration_number')]
final readonly class EnterpriseRegistrationNumber implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidEnterpriseRegistrationNumberException::inputTooLarge($value);
        }
        $upper = strtoupper($value);
        $modern = '/\A[0-9]{4}([\/-]?)[0-9]{6}\1[0-9]{2}\z/D';
        $historical = '/\A(?:CK)?[0-9]{2}(\/?)[0-9]{5}\1[0-9]{2}\z/D';
        if (preg_match($modern, $upper) !== 1 && preg_match($historical, $upper) !== 1) {
            if (preg_match('/\A(?:CK)?[0-9]+\z/D', $upper) === 1) {
                throw InvalidEnterpriseRegistrationNumberException::invalidLength($value);
            }

            throw InvalidEnterpriseRegistrationNumberException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(str_replace(['/', '-'], '', $upper));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidEnterpriseRegistrationNumberException) {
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
        } catch (InvalidEnterpriseRegistrationNumberException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Current complete spelling with the CIPC iXBRL example's year and type. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('2005%06d06', Fake::rng($seed)->nextInt(0, 999_999)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Enterprise registration number has no canonical text.');
        }

        return $value;
    }

    /** YYYY or a supported historical pair (51–99), independent of any CK marker. */
    public function registrationYearDigits(): ?string
    {
        $value = $this->value();
        if (strlen($value) === 12) {
            return substr($value, 0, 4);
        }
        $pair = substr($value, -9, 2);

        return (int) $pair >= 51 ? $pair : null;
    }

    public function sequenceNumber(): string
    {
        $value = $this->value();

        return strlen($value) === 12 ? substr($value, 4, 6) : substr($value, -7, 5);
    }

    public function typeCode(): string
    {
        return substr($this->value(), -2);
    }

    /** Notice 1762 §4, year-based historical series only. The optional CK marker falls away. */
    public function toModern(): ?self
    {
        $year = $this->registrationYearDigits();
        if ($year === null || strlen($year) !== 2) {
            return null;
        }

        return new self('19'.$year.'0'.$this->sequenceNumber().$this->typeCode());
    }

    /** Numeric historical lookup spelling, without inferring the original CK marker or prior allocation. */
    public function toLegacyCandidate(): ?self
    {
        $year = $this->registrationYearDigits();
        $sequence = $this->sequenceNumber();
        if ($year === null || (int) $year < 1951 || (int) $year > 1999 || $sequence[0] !== '0') {
            return null;
        }

        return new self(substr($year, 2).substr($sequence, 1).$this->typeCode());
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] EnterpriseRegistrationNumberFormat $format = EnterpriseRegistrationNumberFormat::Raw): string
    {
        $value = $this->value();
        $serialWidth = strlen($value) === 12 ? 6 : 5;

        return match ($format) {
            EnterpriseRegistrationNumberFormat::Raw => $value,
            EnterpriseRegistrationNumberFormat::Separated => substr($value, 0, -($serialWidth + 2)).'/'.substr($value, -($serialWidth + 2), $serialWidth).'/'.substr($value, -2),
            EnterpriseRegistrationNumberFormat::Masked => Mask::window($value),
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
