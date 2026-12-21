<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Global\Internal\BicCountries;
use Stdnum\Global\Internal\BicFaker;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * ISO 9362 business-party/branch syntax, not the narrower FIN address profile.
 * Financial and non-financial organisations may have a BIC. This type establishes
 * no assignment, expiry, connection or branch existence. Country policy and
 * source limits: docs/reference/banking-and-securities.md#global-bic-provenance.
 * [UNSOURCED:global-bic-former-country-retention] keeps former country components
 * as broad structural policy, without certifying current RA retention.
 *
 * @link https://www.iso.org/standard/84108.html ISO 9362:2022
 * @link https://www.swift.com/standards/data-standards/bic-business-identifier-code SWIFT BIC guidance
 * @link https://www2.swift.com/knowledgecentre/rest/v1/publications/bic_policy/_latest/bic_policy.pdf SWIFT BIC Policy, 2026-03-31
 */
#[GlobalNumberType(kind: Kind::Bank, name: 'Business Identifier Code', abbreviation: 'BIC', id: 'global.bic')]
final readonly class Bic implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidBicException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-Za-z0-9]+\z/D', $normalized) !== 1) {
                throw InvalidBicException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 8 && strlen($normalized) !== 11) {
                throw InvalidBicException::invalidLength($normalized);
            }
            $normalized = strtoupper($normalized);
            if (! BicCountries::accepts(substr($normalized, 4, 2))) {
                throw InvalidBicException::invalidComponent($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidBicException $exception) {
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
        } catch (InvalidBicException) {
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
        } catch (InvalidBicException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> BIC has no checksum or connectivity corroboration. */
    public static function corroboration(): array
    {
        return [];
    }

    /** LEXICAL_ONLY BIC8, exact DE/RO subset; now ignored, no allocation/connection guarantee. */
    public static function fake(
        #[\SensitiveParameter] string $country = 'DE',
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(BicFaker::build($country, $seed));
    }

    /** Exact first eight characters; no equivalence or assignment inference. */
    public function businessPartyIdentifier(): string
    {
        return substr($this->value, 0, 8);
    }

    public function countryCode(): string
    {
        return substr($this->value, 4, 2);
    }

    public function branchIdentifier(): ?string
    {
        return strlen($this->value) === 11 ? substr($this->value, 8, 3) : null;
    }

    /** Drop the branch even when it is the explicit primary-office code XXX. */
    public function toBic8(): self
    {
        return new self($this->businessPartyIdentifier());
    }

    /** Add or replace the branch with three uppercase ASCII letters or digits. */
    public function withBranch(#[\SensitiveParameter] string $branch): self
    {
        if (preg_match('/\A[A-Z0-9]{3}\z/', $branch) !== 1) {
            throw new InvalidArgumentException('A BIC branch requires three uppercase ASCII letters or digits.');
        }

        return new self($this->businessPartyIdentifier().$branch);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] BicFormat $format = BicFormat::Raw): string
    {
        return match ($format) {
            BicFormat::Raw => $this->value,
            BicFormat::Masked => Mask::window($this->value, 1, strlen($this->value) - 2),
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
