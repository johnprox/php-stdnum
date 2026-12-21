<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\FR;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\FR\Internal\SiretChecksum;
use Stdnum\FR\Internal\SiretFaker;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * INSEE establishment identifier: SIREN9 and NIC5, retaining significant zeros.
 * The embedded SIREN and the complete fourteen-digit control are checked; NIC
 * is not independently Luhn-checked. The bounded La Poste alternate control is
 * historical SOURCED policy with CORROBORATED undated applicability (docs/reference/fr.md#fr-siret-provenance).
 * No allocation, holder association, activity or VAT registration is inferred.
 *
 * Rules, sources and limitations: docs/reference/fr.md#fr-siret-provenance
 *
 * @link https://www.insee.fr/fr/metadonnees/definition/c1841 INSEE — Numéro Siret, updated 2019-12-04
 * @link https://web.archive.org/web/20230128092015id_/http://sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf INSEE — Sirene newsletter 16, November 2013, page 2
 * @link https://inseefrlab.github.io/validinsee/reference/validation_sirene.html INSEE-owned experimental validation documentation
 */
#[NumberType(
    iso: Iso::FR,
    kind: Kind::Company,
    name: 'French establishment identifier',
    localName: 'numéro Siret',
    abbreviation: 'SIRET',
    id: 'fr.siret',
)]
final readonly class Siret implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public string $siren;

    public string $nic;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidSiretException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\r\n\v\f");
            if (preg_match('/\A[0-9]{3} [0-9]{3} [0-9]{3} [0-9]{5}\z/D', $normalized) === 1) {
                $normalized = str_replace(' ', '', $normalized);
            }
            if (! ctype_digit($normalized)) {
                throw InvalidSiretException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 14) {
                throw InvalidSiretException::invalidLength($normalized);
            }
            $siren = substr($normalized, 0, 9);
            if (Siren::check($siren) !== null) {
                throw InvalidSiretException::invalidComponent($normalized);
            }
            if (! SiretChecksum::isValid($normalized)) {
                throw InvalidSiretException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
            $this->siren = $siren;
            $this->nic = substr($normalized, 9);
        } catch (InvalidSiretException $error) {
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
        } catch (InvalidSiretException) {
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
        } catch (InvalidSiretException $error) {
            return $error->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Ordinary structural construction, excluding La Poste; now is ignored. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(SiretFaker::build(Fake::rng($seed)));
    }

    /** Retain the nine-digit enterprise number and discard the establishment code. */
    public function toSiren(): Siren
    {
        return new Siren($this->siren);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] SiretFormat $format = SiretFormat::Raw): string
    {
        return match ($format) {
            SiretFormat::Raw => $this->value,
            SiretFormat::Masked => Mask::window($this->value, 1, 12),
            SiretFormat::Separated => substr($this->value, 0, 3).' '.substr($this->value, 3, 3).' '.substr($this->value, 6, 3).' '.$this->nic,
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
