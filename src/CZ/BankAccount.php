<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CZ;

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
use Stdnum\Global\Iban;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Czech domestic bank account number.
 *
 * @see https://www.cnb.cz/export/sites/cnb/en/legislation/.galleries/decrees/decree_169_2011.pdf
 * @see docs/reference/cz.md#cz-bank-account-provenance
 */
#[NumberType(iso: Iso::CZ, kind: Kind::Bank, name: 'Czech domestic bank account number', localName: 'Číslo účtu', id: 'cz.bank_account')]
final readonly class BankAccount implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const WEIGHTS = [6, 3, 7, 9, 10, 5, 8, 4, 2, 1];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBankAccountException::inputTooLarge($value);
        }
        if (preg_match('~\A(?:([0-9]{1,6})-)?([0-9]{2,10})/([0-9]{4})\z~D', $value, $fields) === 1) {
            $value = str_pad($fields[1], 6, '0', STR_PAD_LEFT)
                .str_pad($fields[2], 10, '0', STR_PAD_LEFT)
                .$fields[3];
        }
        if (! ctype_digit($value)) {
            throw InvalidBankAccountException::invalidFormat($value);
        }
        if (strlen($value) !== 20) {
            throw InvalidBankAccountException::invalidLength($value);
        }
        $prefix = substr($value, 0, 6);
        $main = substr($value, 6, 10);
        if (preg_match('/[1-9].*[1-9]/', $main) !== 1) {
            throw InvalidBankAccountException::invalidComponent($value);
        }
        if (Weighted::sum($prefix, [10, 5, 8, 4, 2, 1]) % 11 !== 0
            || Weighted::sum($main, self::WEIGHTS) % 11 !== 0) {
            throw InvalidBankAccountException::invalidChecksum($value);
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

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $prefix = self::completeComponent(sprintf('%05d', $rng->nextInt(0, 99_999)));
        $main = self::completeComponent(sprintf('%09d', $rng->nextInt(1, 999_999_999)));

        return new static($prefix.$main.sprintf('%04d', $rng->nextInt(0, 9_999)));
    }

    private static function completeComponent(#[\SensitiveParameter] string $body): string
    {
        $weighted = Weighted::sum(str_pad($body.'0', 10, '0', STR_PAD_LEFT), self::WEIGHTS);
        $units = (11 - $weighted % 11) % 11;
        if ($units === 10) {
            // The penultimate digit has weight two. Move it once to make the
            // missing units representable without retrying or dropping zeros.
            $digit = (int) $body[-1];
            $body[-1] = $digit === 0 ? '1' : (string) ($digit - 1);
            $units = $digit === 0 ? 8 : 1;
        }

        return $body.$units;
    }

    /** Place the bank code before the padded prefix and main account in the Czech BBAN. */
    public function toIban(): Iban
    {
        return Iban::fromBban('CZ', $this->paymentSystemCode().$this->accountPrefix().$this->mainAccountNumber());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Czech domestic bank account has no canonical text.');
        }

        return $value;
    }

    public function accountPrefix(): string
    {
        return substr($this->value(), 0, 6);
    }

    public function mainAccountNumber(): string
    {
        return substr($this->value(), 6, 10);
    }

    public function paymentSystemCode(): string
    {
        return substr($this->value(), 16, 4);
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
