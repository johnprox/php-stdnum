<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MU;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Mauritian civil-register National Identity Card number (docs/reference/mu.md#mu-nid-provenance).
 *
 * [CORROBORATED:mu-nid-positions] The issuer specimen and public consumer rules agree on the positions.
 *
 * @see https://mnis.govmu.org/wp-content/uploads/2025/05/29_The-National-IC-Reg-2024-.pdf
 * @see https://maupass.govmu.org/Account/Register
 */
#[NumberType(iso: Iso::MU, kind: Kind::Person, name: 'Mauritian national identity number', localName: 'National Identity Card number', abbreviation: 'NIC', id: 'mu.nid')]
final readonly class Nid implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNidException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidNidException::invalidFormat($value);
        }
        if (strlen($value) !== 14) {
            throw InvalidNidException::invalidLength($value);
        }
        $value = strtoupper($value);
        if (preg_match('/\A[A-Z][0-9]{12}[A-Z0-9]\z/D', $value) !== 1) {
            throw InvalidNidException::invalidFormat($value);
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
        } catch (InvalidNidException) {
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
        } catch (InvalidNidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Synthetic A initial and February 1984 date, with a lexical closing character. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $today = Fake::today($now);
        if ($today < new DateTimeImmutable('1984-02-01 UTC')) {
            throw new InvalidArgumentException('The synthetic date range begins on 1984-02-01.');
        }
        $lastDay = (int) min($today, new DateTimeImmutable('1984-02-29 UTC'))->format('j');
        $rng = Fake::rng($seed);

        $closing = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        return new static(sprintf('A%02d0284%02d%04d', $rng->nextInt(1, $lastDay), $rng->nextInt(0, 99), $rng->nextInt(0, 9_999)).$closing[$rng->nextInt(0, 35)]);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NIC has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NidFormat $format = NidFormat::Raw): string
    {
        return match ($format) {
            NidFormat::Raw => $this->value(),
            NidFormat::Masked => Mask::window($this->value()),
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
