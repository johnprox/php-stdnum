<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MX;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Detection\ImplicitReference;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\BirthDate;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesDatedIdentifier;
use Stringable;

/** RENAPO personal registration key (docs/reference/mx.md#mx-curp-provenance). The assigned final digit is opaque. */
#[NumberType(iso: Iso::MX, kind: Kind::Person, name: 'Mexican population registration code', localName: 'Clave Única de Registro de Población', abbreviation: 'CURP', id: 'mx.curp')]
final readonly class Curp implements EncodesBirthDate, EncodesSex, TemporalDetectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesDatedIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCurpException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidCurpException::invalidFormat($value);
        }
        if (strlen($value) !== 18) {
            throw InvalidCurpException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z][AEIOUX][A-Z]{2}[0-9]{6}[HMX][A-Z]{2}[B-DF-HJ-NP-TV-Z]{3}[0-9A-Z][0-9]\z/D', $value) !== 1) {
            throw InvalidCurpException::invalidFormat($value);
        }
        // RENAPO, 2021 Rules, annex 03. DF still includes Ciudad de México.
        if (! in_array(substr($value, 11, 2), [
            'AS', 'BC', 'BS', 'CC', 'CL', 'CM', 'CS', 'CH', 'DF', 'DG', 'GT', 'GR', 'HG', 'JC', 'MC', 'MN',
            'MS', 'NT', 'NL', 'OC', 'PL', 'QT', 'QR', 'SP', 'SL', 'SR', 'TC', 'TS', 'TL', 'VZ', 'YN', 'ZS', 'NE',
        ], true)) {
            throw InvalidCurpException::invalidComponent($value);
        }
        // A numeric differentiator means before 2000, without fixing the
        // century. The 2000 cycle admits every possible Gregorian YYMMDD.
        $year = 2000 + (int) substr($value, 4, 2);
        $month = (int) substr($value, 6, 2);
        $day = (int) substr($value, 8, 2);
        $validDate = ctype_digit($value[16])
            ? checkdate($month, $day, $year)
            : BirthDate::check($year, $month, $day, $now === null ? null : DateTimeImmutable::createFromInterface($now))->isValid();
        if (! $validDate) {
            throw InvalidCurpException::invalidDate($value);
        }
        $this->validationDay = $now === null || $now instanceof ImplicitReference ? null : date_format($now, 'X-m-d');
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): self
    {
        return new self($value, $now);
    }

    public static function tryParse(#[\SensitiveParameter] string $value, #[\SensitiveParameter] ?DateTimeImmutable $now = null): ?self
    {
        try {
            return new self($value, $now);
        } catch (InvalidCurpException) {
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
        } catch (InvalidCurpException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::EmbeddedDate, Corroboration::RegionTable];
    }

    /** Synthetic name components and a pre-2000 civil date, with a locally selected decimal ending. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('1984-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 1984-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('1984-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        return new static(sprintf('VERL8402%02dMDFLCN0%d', $rng->nextInt(1, $lastDay), $rng->nextInt(0, 9)), $now);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CURP number has no canonical text.');
        }

        return $value;
    }

    /** A–J is common to the historical and current tables. Only an explicit day bounds the set. */
    public function encodedBirthDate(): ?DateTimeImmutable
    {
        if (! str_contains('ABCDEFGHIJ', $this->value()[16])) {
            return null;
        }
        $reference = self::restoredReference(['day' => $this->validationDay]);
        if ($reference === null) {
            return null;
        }

        // Native validation already established a real 20YY date through this day.
        // 2100, 2200 and 2300 all skip 29 February.
        $code = $this->dateCode();
        $first = new DateTimeImmutable('20'.$code.' UTC');
        $next = $first->modify($code === '000229' ? '+400 years' : '+100 years');

        return $reference < $next ? $first : null;
    }

    /** YYMMDD. Neither differentiator band supplies an exact century. */
    public function dateCode(): string
    {
        return substr($this->value(), 4, 6);
    }

    public function usesPre2000Band(): bool
    {
        return ctype_digit($this->value()[16]);
    }

    public function birthplaceCode(): string
    {
        return substr($this->value(), 11, 2);
    }

    public function sexCode(): string
    {
        return $this->value()[10];
    }

    /** X has no equivalent in the binary comparison. */
    public function encodedSex(): ?EncodedSex
    {
        return match ($this->sexCode()) {
            'H' => EncodedSex::Male,
            'M' => EncodedSex::Female,
            default => null,
        };
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CurpFormat $format = CurpFormat::Raw): string
    {
        return match ($format) {
            CurpFormat::Raw => $this->value(),
            CurpFormat::Masked => Mask::window($this->value()),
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
