<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use Stdnum\Algorithm\Iso7064Mod97_10;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\CZ\BankAccount;
use Stdnum\ES\Ccc;
use Stdnum\GB\SortCode;
use Stdnum\Global\Internal\IbanFaker;
use Stdnum\Global\Internal\IbanProfiles;
use Stdnum\Kind;
use Stdnum\NO\Kontonummer;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * ISO 13616-1:2020 international checksum and SWIFT 103 national BBAN grammar.
 * Domestic banking controls, assignment, account existence and reachability are
 * outside this local contract. See docs/reference/banking-and-securities.md#global-iban-provenance.
 *
 * @phpstan-import-type IbanProfile from IbanProfiles
 *
 * @link https://www.iso.org/standard/81090.html ISO 13616-1:2020, reviewed 2026
 * @link https://www.swift.com/standards/standards-resources SWIFT Registry 103, 2026-09-17
 */
#[GlobalNumberType(kind: Kind::Bank, name: 'International Bank Account Number', abbreviation: 'IBAN', id: 'global.iban')]
final readonly class Iban implements Detectable, Fakeable, Formattable, JsonSerializable, SemanticExtractor, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidIbanException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A(?:[A-Za-z0-9]+|(?:[A-Za-z0-9]{4} )+[A-Za-z0-9]{1,4})\z/D', $normalized) !== 1) {
                throw InvalidIbanException::invalidFormat($normalized);
            }
            $normalized = strtoupper(str_replace(' ', '', $normalized));
            if (preg_match('/\A[A-Z]{2}[0-9]{2}[A-Z0-9]*\z/D', $normalized) !== 1) {
                throw InvalidIbanException::invalidFormat($normalized);
            }
            $profile = IbanProfiles::forCountry(substr($normalized, 0, 2));
            if ($profile === null) {
                throw InvalidIbanException::invalidComponent($normalized);
            }
            if (strlen($normalized) !== $profile['length']) {
                throw InvalidIbanException::invalidLength($normalized);
            }
            if (preg_match($profile['pattern'], substr($normalized, 4)) !== 1) {
                throw InvalidIbanException::invalidFormat($normalized);
            }
            // Fixed-width character classes are established above. The shared
            // decimal-expansion algorithm streams a remainder bounded below 97.
            if (! Iso7064Mod97_10::isValid(substr($normalized, 4).substr($normalized, 0, 4))) {
                throw InvalidIbanException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidIbanException $exception) {
            throw $exception->forInput($value);
        }
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidIbanException) {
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
        } catch (InvalidIbanException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Local DE/RO structure and international control only; no domestic checks,
     * servicing-institution issuance, assignment or account guarantee. now is ignored.
     */
    public static function fake(
        #[\SensitiveParameter] string $country = 'DE',
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(IbanFaker::build($country, $seed));
    }

    /** Exact prefix, independent of scheme identity; no bank or account lookup. */
    public function countryCode(): string
    {
        return substr($this->value, 0, 2);
    }

    /** The supplied national component, preserving every significant character. */
    public function bban(): string
    {
        return substr($this->value, 4);
    }

    /** The SWIFT bank positions in the BBAN. This does not identify a serving institution. */
    public function bankIdentifier(): string
    {
        return substr($this->bban(), ...$this->profile()['bank']);
    }

    /** The supplied branch field, or null when the national profile specifies no range. */
    public function branchIdentifier(): ?string
    {
        $branch = $this->profile()['branch'];

        return $branch === null ? null : substr($this->bban(), ...$branch);
    }

    /** @return IbanProfile */
    private function profile(): array
    {
        return IbanProfiles::forCountry($this->countryCode()) ?? throw new LogicException('A validated IBAN has no country profile.');
    }

    /** Calculate the international control for an exact, unformatted SWIFT BBAN. */
    public static function fromBban(#[\SensitiveParameter] string $country, #[\SensitiveParameter] string $bban): self
    {
        $profile = strlen($country) === 2 ? IbanProfiles::forCountry($country) : null;
        if ($profile === null || strlen($bban) !== $profile['length'] - 4 || preg_match($profile['pattern'], $bban) !== 1) {
            throw new InvalidArgumentException('Expected an uppercase IBAN country code and its canonical BBAN.');
        }

        return new self($country.Iso7064Mod97_10::checkDigits($bban.$country).$bban);
    }

    /** Move the bank code after the two Czech domestic account fields. */
    public function toCzechBankAccount(): ?BankAccount
    {
        if ($this->countryCode() !== 'CZ') {
            return null;
        }

        return BankAccount::tryParse(substr($this->bban(), 4).$this->bankIdentifier());
    }

    /** Return null outside Spain or when the domestic CCC checks fail. */
    public function toCcc(): ?Ccc
    {
        return $this->countryCode() === 'ES' ? Ccc::tryParse($this->bban()) : null;
    }

    /** Require a Norwegian BBAN that also passes the domestic account validator. */
    public function toKontonummer(): ?Kontonummer
    {
        return $this->countryCode() === 'NO' ? Kontonummer::tryParse($this->bban()) : null;
    }

    /** Extract the six positions after the bank code in a GB account only. */
    public function toUkSortCode(): ?SortCode
    {
        return $this->countryCode() === 'GB' ? new SortCode(substr($this->bban(), 4, 6)) : null;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] IbanFormat $format = IbanFormat::Raw): string
    {
        return match ($format) {
            IbanFormat::Raw => $this->value,
            IbanFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
            IbanFormat::Separated => implode(' ', str_split($this->value, 4)),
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
