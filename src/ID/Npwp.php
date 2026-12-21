<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ID;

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
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** Indonesian taxpayer identification number, historical and current lexical scope (docs/reference/id.md#id-npwp-provenance). */
#[NumberType(iso: Iso::ID, kind: Kind::Tax, name: 'Indonesian taxpayer identification number', localName: 'Nomor Pokok Wajib Pajak', abbreviation: 'NPWP', id: 'id.npwp')]
final readonly class Npwp implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNpwpException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{2}\.[0-9]{3}\.[0-9]{3}\.[0-9]-[0-9]{3}\.[0-9]{3}\z/D', $value) === 1) {
            $value = str_replace(['.', '-'], '', $value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidNpwpException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [15, 16], true)) {
            throw InvalidNpwpException::invalidLength($value);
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
        } catch (InvalidNpwpException) {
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
        } catch (InvalidNpwpException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Fifteen-digit headquarters representation from the 2024 transition annex. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('12%07d072000', Fake::rng($seed)->nextInt(0, 9_999_999)));
    }

    public function taxpayerCode(): ?string
    {
        $value = $this->value();

        return strlen($value) === 15 ? substr($value, 0, 9) : null;
    }

    public function taxAdministrationCode(): ?string
    {
        $value = $this->value();

        return strlen($value) === 15 ? substr($value, 9) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NPWP number has no canonical text.');
        }

        return $value;
    }

    /** Use only for resident individuals. A zero-padded non-NIK record can also pass the civil parser. */
    public function toNikCandidate(): ?Nik
    {
        return Nik::tryParse($this->value());
    }

    /** PMK 112/2022 article 7, for a known non-NIK head office record. */
    public function toNonNikNpwp16(): ?self
    {
        $value = $this->value();

        return strlen($value) === 15 && str_ends_with($value, '000') ? new self('0'.$value) : null;
    }

    /** Inverse of the head office zero-prefix transition only. */
    public function toNonNikNpwp15(): ?self
    {
        $value = $this->value();

        return strlen($value) === 16 && $value[0] === '0' && str_ends_with($value, '000')
            ? new self(substr($value, 1)) : null;
    }

    /** Historical head office to branch. Neither the branch office nor the branch number is inferred. */
    public function toLegacyBranch(
        #[\SensitiveParameter] string $officeCode,
        #[\SensitiveParameter] string $branchCode,
    ): ?self {
        if (preg_match('/\A[0-9]{3}\z/', $officeCode) !== 1
            || preg_match('/\A[0-9]{3}\z/', $branchCode) !== 1 || $branchCode === '000') {
            throw new InvalidArgumentException('Historical NPWP needs three office digits and a branch code from 001 to 999.');
        }
        $code = $this->taxpayerCode();

        return $code !== null && str_ends_with($this->value(), '000') ? new self($code.$officeCode.$branchCode) : null;
    }

    /** Historical branch to head office with its own office code. */
    public function toLegacyHeadOffice(#[\SensitiveParameter] string $officeCode): ?self
    {
        if (preg_match('/\A[0-9]{3}\z/', $officeCode) !== 1) {
            throw new InvalidArgumentException('Historical NPWP needs three office digits.');
        }
        $code = $this->taxpayerCode();

        return $code !== null && ! str_ends_with($this->value(), '000') ? new self($code.$officeCode.'000') : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NpwpFormat $format = NpwpFormat::Raw): string
    {
        return match ($format) {
            NpwpFormat::Raw => $this->value(),
            NpwpFormat::Masked => Mask::window($this->value()),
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
