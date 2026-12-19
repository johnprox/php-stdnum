<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ZA;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** South African population-register identity number (docs/reference/za.md#za-idnr-provenance). */
#[NumberType(iso: Iso::ZA, kind: Kind::Person, name: 'South African population-register identity number', localName: 'Identity number', abbreviation: 'ID', id: 'za.idnr')]
final readonly class Idnr implements EncodesSex, Fakeable, Detectable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
        #[\SensitiveParameter] ?EncodedSex $sex = null,
    ): static {
        $today = Fake::today($now);
        $first = new DateTimeImmutable('1800-01-01 UTC');
        if ($today < $first) {
            throw new InvalidArgumentException('The synthetic birth-date range starts on 1800-01-01.');
        }
        $last = min($today, new DateTimeImmutable('2099-12-31 UTC'));
        $rng = Fake::rng($seed);
        $offset = $rng->nextInt(0, (int) $first->diff($last)->days);
        $date = $first->modify(sprintf('%d days', $offset));
        // SARS Appendix L puts the sex digit before the three-digit sequence.
        $sequence = match ($sex) {
            EncodedSex::Female => $rng->nextInt(0, 4999),
            EncodedSex::Male => $rng->nextInt(5000, 9999),
            null => $rng->nextInt(0, 9999),
        };
        $body = $date->format('ymd').sprintf('%04d08', $sequence);

        return new self($body.Luhn::checkDigit($body));
    }

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIdnrException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{6} [0-9]{4} [0-9]{3}\z/D', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidIdnrException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidIdnrException::invalidLength($value);
        }
        // The register does not encode a century. A leap year ending in 00 is possible.
        $year = 2000 + (int) substr($value, 0, 2);
        if (! checkdate((int) substr($value, 2, 2), (int) substr($value, 4, 2), $year)) {
            throw InvalidIdnrException::invalidDate($value);
        }
        if ($value[10] !== '0' && $value[10] !== '1') {
            throw InvalidIdnrException::invalidComponent($value);
        }
        if (! Luhn::isValid($value)) {
            throw InvalidIdnrException::invalidChecksum($value);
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
        } catch (InvalidIdnrException) {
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
        } catch (InvalidIdnrException $exception) {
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
            throw new LogicException('ID number has no canonical text.');
        }

        return $value;
    }

    /** YYMMDD with no century. */
    public function dateCode(): string
    {
        return substr($this->value(), 0, 6);
    }

    public function encodedSex(): EncodedSex
    {
        return (int) $this->value()[6] < 5 ? EncodedSex::Female : EncodedSex::Male;
    }

    /** Supplied position 11. This does not establish a current legal status. */
    public function citizenshipCode(): string
    {
        return $this->value()[10];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] IdnrFormat $format = IdnrFormat::Raw): string
    {
        return match ($format) {
            IdnrFormat::Raw => $this->value(),
            IdnrFormat::Masked => Mask::window($this->value()),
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
