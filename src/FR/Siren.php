<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FR;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\FR\Internal\SirenFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;

use function Stdnum\Support\modDecimalString;

use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * INSEE's nine-digit legal-unit identifier, including individual businesses.
 * Eight nonsignificant positions and the ordinary right-anchored Luhn control;
 * leading and all zeros are retained without an allocation or existence claim.
 * Company is the existing broad entity facet, not a legal-form classification.
 *
 * Rules, sources and limitations: docs/reference/fr.md#fr-siren-provenance
 *
 * @link https://www.insee.fr/fr/metadonnees/definition/c2047 INSEE — Numéro Siren, updated 2025-10-21
 * @link https://web.archive.org/web/20230128092015id_/http://sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf INSEE — Sirene newsletter 16, November 2013, page 2
 */
#[NumberType(
    iso: Iso::FR,
    kind: Kind::Company,
    name: 'French legal-unit identifier',
    localName: 'numéro Siren',
    abbreviation: 'SIREN',
    id: 'fr.siren',
)]
final readonly class Siren implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidSirenException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\r\n\v\f");
            if (preg_match('/\A[0-9]{3} [0-9]{3} [0-9]{3}\z/D', $normalized) === 1) {
                $normalized = str_replace(' ', '', $normalized);
            }
            if (! ctype_digit($normalized)) {
                throw InvalidSirenException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidSirenException::invalidLength($normalized);
            }
            if (! Luhn::isValid($normalized)) {
                throw InvalidSirenException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidSirenException $error) {
            throw $error->forInput($value);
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
        } catch (InvalidSirenException) {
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
        } catch (InvalidSirenException $error) {
            return $error->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Structural construction; no allocation, nonassignment or status guarantee. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(SirenFaker::build(Fake::rng($seed)));
    }

    /** Supply all five NIC digits. Siret validates the combined control. */
    public function toSiret(#[\SensitiveParameter] string $nic): Siret
    {
        if (strlen($nic) !== 5 || ! ctype_digit($nic)) {
            throw new InvalidArgumentException('Expected five NIC digits.');
        }

        return new Siret($this->value.$nic);
    }

    /**
     * Check the supplied VAT key format first. A malformed key raises
     * InvalidArgumentException. Then return null for a SIREN starting with `000`.
     * Otherwise, construct the VAT number. A wrong numeric key raises InvalidVatException.
     */
    public function toVat(#[\SensitiveParameter] string $key): ?Vat
    {
        if (preg_match('/\A[A-Z0-9]{2}\z/D', $key) !== 1) {
            throw new InvalidArgumentException('Expected two uppercase ASCII letters or digits for the VAT key.');
        }

        return str_starts_with($this->value, '000') ? null : new Vat($key.$this->value);
    }

    /** Only the corroborated numeric-key profile. An assigned key may contain letters. */
    public function toNumericVatCandidate(): ?Vat
    {
        return $this->toVat(sprintf('%02d', modDecimalString($this->value.'12', 97)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] SirenFormat $format = SirenFormat::Raw): string
    {
        return match ($format) {
            SirenFormat::Raw => $this->value,
            SirenFormat::Masked => Mask::window($this->value, 1, 7),
            SirenFormat::Separated => substr($this->value, 0, 3).' '.substr($this->value, 3, 3).' '.substr($this->value, 6, 3),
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
