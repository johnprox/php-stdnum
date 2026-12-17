<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NZ;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\NZ\Internal\BankAccountChecksum;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * New Zealand domestic bank account number.
 *
 * @link https://www.ird.govt.nz/digital-service-providers/services-catalogue/returns-and-information/payday-filing/payroll-calculations-and-business-rules
 * @see docs/reference/nz.md#nz-bank-account-provenance
 */
#[NumberType(iso: Iso::NZ, kind: Kind::Bank, name: 'New Zealand domestic bank account number', id: 'nz.bank_account')]
final readonly class BankAccount implements SemanticExtractor, BranchCorroborated, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBankAccountException::inputTooLarge($value);
        }
        if (preg_match('/\A([0-9]{1,2})-([0-9]{1,4})-([0-9]{1,8})-([0-9]{1,4})\z/D', $value, $fields) === 1) {
            $canonical = str_pad($fields[1], 2, '0', STR_PAD_LEFT)
                .str_pad($fields[2], 4, '0', STR_PAD_LEFT)
                .str_pad($fields[3], 8, '0', STR_PAD_LEFT)
                .str_pad($fields[4], 4, '0', STR_PAD_LEFT);
        } elseif (! ctype_digit($value)) {
            throw InvalidBankAccountException::invalidFormat($value);
        } else {
            $canonical = match (strlen($value)) {
                15, 16 => substr($value, 0, 6).'0'.substr($value, 6, 7).str_pad(substr($value, 13), 4, '0', STR_PAD_LEFT),
                18 => $value,
                default => throw InvalidBankAccountException::invalidLength($value),
            };
        }
        if (BankAccountChecksum::verify($canonical) === false) {
            throw InvalidBankAccountException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($canonical);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidBankAccountException) {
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
        } catch (InvalidBankAccountException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** @return list<Corroboration> */
    public function corroborations(): array
    {
        return BankAccountChecksum::verify($this->value()) === true ? self::corroboration() : [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $stem = sprintf('%06d', $rng->nextInt(0, 999_999));
        $digit = self::algorithmDControl($stem);
        if ($digit === 10) {
            // Changing the weight-two position by one gives a decimal complement.
            $stem[5] = (string) ((int) $stem[5] + ($stem[5] === '9' ? -1 : 1));
            $digit = self::algorithmDControl($stem);
        }
        $suffix = sprintf('%03d', $rng->nextInt(0, 999));

        return new static('08-6523-'.$stem.$digit.'-'.$suffix);
    }

    private static function algorithmDControl(#[\SensitiveParameter] string $stem): int
    {
        return (11 - Weighted::sum($stem, [7, 6, 5, 4, 3, 2]) % 11) % 11;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('New Zealand domestic bank account number has no canonical text.');
        }

        return $value;
    }

    public function getBankCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getBranchCode(): string
    {
        return substr($this->value(), 2, 4);
    }

    public function getAccountBase(): string
    {
        return substr($this->value(), 6, 8);
    }

    public function getAccountSuffix(): string
    {
        return substr($this->value(), 14, 4);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BankAccountFormat $format = BankAccountFormat::Raw): string
    {
        return match ($format) {
            BankAccountFormat::Raw => $this->value(),
            BankAccountFormat::Masked => Mask::window($this->value()),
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
