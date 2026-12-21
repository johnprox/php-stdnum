<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NO;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\NO\Internal\OrganisationCheckDigit;
use Stdnum\NO\Internal\OrganisationFaker;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Norwegian organisation number: eight body digits and the Brreg mod-11 check.
 * The issuer's table fixes weights3,2,7,6,5,4,3,2 from the first body digit;
 * remainder0 has check0, remainder1 has no representable control digit.
 *
 * Whitespace is stripped, preserving leading zeros. No unsourced leading8/9
 * restriction is imposed. Company is the broad entity/register facet: a parsed
 * number proves neither incorporation nor actual existence or VAT registration.
 * The distinct NO\Vat type accepts supplied MVA context; it is not accepted here.
 *
 * Rules, sources and grades: docs/reference/no.md#no-organisasjonsnummer-provenance
 *
 * @link https://www.brreg.no/om-oss/registrene-vare/om-enhetsregisteret/organisasjonsnummeret/ Brreg — original formation text and worked table, updated 2023-12-13
 * @link https://www.brreg.no/en/about-us-2/our-registers/about-the-central-coordinating-register-for-legal-entities-ccr/about-the-organisation-number/ Brreg — English formation page, updated 2024-08-02
 */
#[NumberType(
    iso: Iso::NO,
    kind: Kind::Company,
    name: 'Norwegian organisation number',
    localName: 'organisasjonsnummer',
    abbreviation: 'org.nr.',
    id: 'no.organisasjonsnummer',
)]
final readonly class Organisasjonsnummer implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidOrganisasjonsnummerException::inputTooLarge($value);
            }

            $normalized = preg_replace('/\s+/', '', $value) ?? $value;

            if (! ctype_digit($normalized)) {
                throw InvalidOrganisasjonsnummerException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidOrganisasjonsnummerException::invalidLength($normalized);
            }
            if (OrganisationCheckDigit::calculate(substr($normalized, 0, 8)) !== (int) $normalized[8]) {
                throw InvalidOrganisasjonsnummerException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidOrganisasjonsnummerException $e) {
            throw $e->forInput($value);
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
        } catch (InvalidOrganisasjonsnummerException) {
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
        } catch (InvalidOrganisasjonsnummerException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /**
     * Bounded structural construction; now is ignored. No existence, registration,
     * allocation, reservation or uniqueness is promised.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        return new static(OrganisationFaker::build(Fake::rng($seed)));
    }

    /** Structural VAT representation only. Registration is independent. */
    public function toVat(): Vat
    {
        return new Vat($this->value.'MVA');
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(OrganisasjonsnummerFormat $format = OrganisasjonsnummerFormat::Raw): string
    {
        return match ($format) {
            OrganisasjonsnummerFormat::Raw => $this->value,
            OrganisasjonsnummerFormat::Masked => Mask::window($this->value, 1, 7),
            OrganisasjonsnummerFormat::Separated => substr($this->value, 0, 3).' '.substr($this->value, 3, 3).' '.substr($this->value, 6, 3),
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
