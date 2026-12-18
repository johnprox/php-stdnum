<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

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

/** German statutory pension insurance number. See de.svnr. */
#[NumberType(iso: Iso::DE, kind: Kind::Person, name: 'German pension insurance number', localName: 'Versicherungsnummer', abbreviation: 'SVNR', id: 'de.svnr')]
final readonly class Svnr implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** Permanent pension series in the joint DSME specification (DSME084–085). */
    private const AREAS = [
        '02', '03', '04', '08', '09', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21',
        '23', '24', '25', '26', '28', '29', '38', '39', '42', '43', '44', '48', '49', '50', '51', '52', '53',
        '54', '55', '56', '57', '58', '59', '60', '61', '63', '64', '65', '66', '68', '69', '78', '79', '80',
        '81', '82', '89',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidSvnrException::inputTooLarge($value);
        }
        $number = $value;
        if (preg_match('/\A[0-9]{2} [0-9]{6} [A-Z] [0-9]{2} ?[0-9]\z/D', $value) === 1) {
            $number = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[0-9]+[A-Z][0-9]+\z/D', $number) !== 1) {
            throw InvalidSvnrException::invalidFormat($value);
        }
        if (strlen($number) !== 12) {
            throw InvalidSvnrException::invalidLength($value);
        }
        if (! ctype_upper($number[8])) {
            throw InvalidSvnrException::invalidFormat($value);
        }
        if (! in_array(substr($number, 0, 2), self::AREAS, true)) {
            throw InvalidSvnrException::invalidComponent($value);
        }
        if (self::calculateCheckDigit($number) !== (int) $number[11]) {
            throw InvalidSvnrException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($number);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidSvnrException) {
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
        } catch (InvalidSvnrException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::RegionTable];
    }

    /** One draw over the serial positions in a fixed ordinary structural profile. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = '13010180A'.sprintf('%02d', Fake::rng($seed)->nextInt(0, 99));

        return new static($body.self::calculateCheckDigit($body));
    }

    private static function calculateCheckDigit(#[\SensitiveParameter] string $number): int
    {
        $letter = sprintf('%02d', ord($number[8]) - ord('A') + 1);
        $digits = substr($number, 0, 8).$letter.substr($number, 9, 2);
        $sum = 0;
        foreach ([2, 1, 2, 5, 7, 1, 2, 1, 2, 1, 2, 1] as $i => $factor) {
            $product = (int) $digits[$i] * $factor;
            $sum += intdiv($product, 10) + $product % 10;
        }

        return $sum % 10;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Svnr has no canonical text.');
        }

        return $value;
    }

    /** Pension carrier area at assignment. */
    public function areaCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    /** Ordinary DDMMYY or an administrative substitute. */
    public function dateCode(): string
    {
        return substr($this->value(), 2, 6);
    }

    /** The encoded birth-name initial. It cannot recover the original spelling. */
    public function nameInitial(): string
    {
        return $this->value()[8];
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 9, 2);
    }

    public function checkDigit(): string
    {
        return $this->value()[11];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] SvnrFormat $format = SvnrFormat::Raw): string
    {
        return match ($format) {
            SvnrFormat::Raw => $this->value(),
            SvnrFormat::Masked => Mask::window($this->value()),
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
