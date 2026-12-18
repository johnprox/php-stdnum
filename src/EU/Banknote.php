<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Euro banknote serial from the first or Europa series (docs/reference/eu.md#eu-banknote-provenance). */
#[NumberType(iso: Iso::EU, kind: Kind::Object, name: 'Euro banknote serial number', id: 'eu.banknote')]
final readonly class Banknote implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBanknoteException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidBanknoteException::invalidFormat($value);
        }
        if (strlen($value) !== 12) {
            throw InvalidBanknoteException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z]([A-Z]?)[0-9]+\z/D', $value, $parts) !== 1) {
            throw InvalidBanknoteException::invalidFormat($value);
        }

        // ECB design tables: commissioning countries for the first series,
        // printing works for the Europa series. The second letter is unrestricted.
        $codes = $parts[1] === '' ? 'BCDEFGHLMNPSTUVXYZ' : 'DEFHJMNPRSTUVWXYZ';
        if (! str_contains($codes, $value[0])) {
            throw InvalidBanknoteException::invalidComponent($value);
        }
        $this->value = $value;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidBanknoteException) {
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
        } catch (InvalidBanknoteException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::RegionTable];
    }

    /** Italian first-series profile with fixed S0 and a lexical terminal digit. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('S0%09d%d', $rng->nextInt(0, 999_999_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        return $this->value;
    }

    /** First series only. */
    public function commissioningBankCode(): ?string
    {
        return ctype_digit($this->value[1]) ? $this->value[0] : null;
    }

    /** Europa series only. */
    public function printingWorksCode(): ?string
    {
        return ctype_digit($this->value[1]) ? null : $this->value[0];
    }

    /** Supplied terminal digit of either series. The parser does not verify its arithmetic. */
    public function checkDigit(): string
    {
        return $this->value[11];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] BanknoteFormat $format = BanknoteFormat::Raw): string
    {
        return match ($format) {
            BanknoteFormat::Raw => $this->value,
            BanknoteFormat::Masked => Mask::window($this->value),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
