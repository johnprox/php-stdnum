<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchFaceted;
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

/**
 * Romanian trade register number (docs/reference/ro.md#ro-onrc-provenance).
 *
 * @see https://www.onrc.ro/index.php/ro/
 */
#[NumberType(iso: Iso::RO, kind: Kind::Company, name: 'Romanian trade register number', localName: 'Număr de ordine în registrul comerțului', abbreviation: 'ONRC', additionalKinds: [Kind::Person], id: 'ro.onrc')]
final readonly class Onrc implements Detectable, Fakeable, BranchFaceted, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidOnrcException::inputTooLarge($value);
        }
        $canonical = strtoupper($value);
        if (preg_match('~^([JFC]) ?([0-9]{1,2})/([0-9]+)/([0-9]{2}|[0-9]{4})$~D', $canonical, $legacy)) {
            if ((int) $legacy[2] === 0 || trim($legacy[3], '0') === '' || (int) $legacy[4] > 2024) {
                throw InvalidOnrcException::invalidComponent($value);
            }
            $canonical = $legacy[1].$legacy[2].'/'.$legacy[3].'/'.$legacy[4];
        } elseif (preg_match('~^[JFC]([0-9]{4})([0-9]{6})([0-9]{2})([0-9])$~D', $canonical, $national)) {
            $year = (int) $national[1];
            $nationalOffice = $national[3] === '00';
            if ($national[2] === '000000' || ($year < 2024 && $nationalOffice) || ($year > 2024 && ! $nationalOffice)) {
                throw InvalidOnrcException::invalidComponent($value);
            }
            if (self::computeCheckDigit(substr($canonical, 0, -1)) !== (int) $national[4]) {
                throw InvalidOnrcException::invalidChecksum($value);
            }
        } else {
            throw InvalidOnrcException::invalidFormat($value);
        }

        $this->number = new SensitiveParameterValue($canonical);
    }

    private static function computeCheckDigit(#[\SensitiveParameter] string $body): int
    {
        return (ord($body[0]) + array_sum(str_split(substr($body, 1)))) % 10;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidOnrcException) {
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
        } catch (InvalidOnrcException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** @return list<Kind> */
    public function kinds(): array
    {
        return $this->value()[0] === 'F' ? [Kind::Company, Kind::Person] : [Kind::Company];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = sprintf('J2025%06d00', Fake::rng($seed)->nextInt(1, 999_999));

        return new static($body.self::computeCheckDigit($body));
    }

    /** Only the national layout carries a control. */
    public function checkDigit(): ?string
    {
        $value = $this->value();

        return str_contains($value, '/') ? null : $value[-1];
    }

    public function registerCode(): string
    {
        return $this->value()[0];
    }

    public function countyCode(): string
    {
        return $this->registrationParts()[0];
    }

    public function sequenceNumber(): string
    {
        return $this->registrationParts()[1];
    }

    public function registrationYearDigits(): string
    {
        return $this->registrationParts()[2];
    }

    /** @return list<string> County, sequence and registration year as written. */
    private function registrationParts(): array
    {
        $value = $this->value();
        if (str_contains($value, '/')) {
            return explode('/', substr($value, 1));
        }

        return [substr($value, 11, 2), substr($value, 5, 6), substr($value, 1, 4)];
    }

    /** Supply any missing century. After inter-county re-registration, verify the year independently. */
    public function toNationalCandidate(#[\SensitiveParameter] ?string $registrationYear = null): ?self
    {
        if ($registrationYear !== null && preg_match('/\A[0-9]{4}\z/', $registrationYear) !== 1) {
            throw new InvalidArgumentException('A registration year requires four ASCII digits.');
        }
        $digits = $this->registrationYearDigits();
        $year = $registrationYear ?? $digits;
        $sequence = ltrim($this->sequenceNumber(), '0');
        if ($this->checkDigit() !== null || strlen($year) !== 4 || ! str_ends_with($year, $digits) || strlen($sequence) > 6) {
            return null;
        }

        $body = $this->registerCode().$year.str_pad($sequence, 6, '0', STR_PAD_LEFT).str_pad($this->countyCode(), 2, '0', STR_PAD_LEFT);

        return self::tryParse($body.self::computeCheckDigit($body));
    }

    /** Reconstruct a normalised county spelling only for a converted national layout. */
    public function toCountyCandidate(): ?self
    {
        if ($this->checkDigit() === null || $this->countyCode() === '00') {
            return null;
        }

        return new self($this->registerCode().$this->countyCode().'/'.ltrim($this->sequenceNumber(), '0').'/'.$this->registrationYearDigits());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Onrc has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] OnrcFormat $format = OnrcFormat::Raw): string
    {
        return match ($format) {
            OnrcFormat::Raw => $this->value(),
            OnrcFormat::Masked => Mask::window($this->value()),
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
