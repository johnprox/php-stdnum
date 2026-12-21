<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SE;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Luhn;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\SE\Internal\OrgnrFaker;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Swedish organisationsnummer: ten ASCII digits, third digit2..9 and Luhn.
 * The separate16-prefixed twelve-digit presentation normalizes to the same
 * ten-digit identity; the16 is excluded from the checksum. No personnummer,
 * samordningsnummer, VAT status or exact legal form is inferred.
 *
 * [UNSOURCED:se-orgnr-allocation-unchecked] Every structure-compatible group
 * prefix is accepted without an allocation lookup. Parsing does not prove
 * assignment, registration or existence. Rules and limits: se.orgnr.
 *
 * Sources, rules and limitations: docs/reference/se.md#se-orgnr-provenance
 *
 * @link https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/lag-1974174-om-identitetsbeteckning-for_sfs-1974-174/ SFS1974:174 section4, ten-digit identity and final control
 * @link https://www4.skatteverket.se/rattsligvagledning/edition/2026.12/326447.html Skatteverket, current third-digit restriction
 * @link https://www.skatteverket.se/download/18.7eada0316ed67d728240c9/1708607929567/Pisa_faltlista_v2_0.pdf PISA v2, 15January2020, OrganisationsnummerTYPE and16 presentation
 * @link https://www.skatteverket.se/download/18.70685bee19c85dd5dd012f7/1772627452666/ocr-berakning.1.0.6.min.js Current issuer calculator, named organisation-control path
 */
#[NumberType(
    iso: Iso::SE,
    kind: Kind::Company,
    name: 'Swedish organisation number',
    localName: 'organisationsnummer',
    abbreviation: 'org.nr.',
    id: 'se.orgnr',
)]
final readonly class Orgnr implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidOrgnrException::inputTooLarge($value);
            }

            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                if (preg_match('/\A(?:[0-9]{6}|16[0-9]{6})-[0-9]{4}\z/D', $normalized) !== 1) {
                    throw InvalidOrgnrException::invalidFormat($normalized);
                }
                $normalized = str_replace('-', '', $normalized);
            }

            $length = strlen($normalized);
            if ($length !== 10 && $length !== 12) {
                throw InvalidOrgnrException::invalidLength($normalized);
            }
            if ($length === 12) {
                if (! str_starts_with($normalized, '16')) {
                    throw InvalidOrgnrException::invalidFormat($normalized);
                }
                $normalized = substr($normalized, 2);
            }
            if ($normalized[2] < '2') {
                throw InvalidOrgnrException::invalidComponent($normalized);
            }
            if (! Luhn::isValid($normalized)) {
                throw InvalidOrgnrException::invalidChecksum($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidOrgnrException $exception) {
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
        } catch (InvalidOrgnrException) {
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
        } catch (InvalidOrgnrException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Nine local draws, qualified shape/control only; now is ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(OrgnrFaker::build(Fake::rng($seed)));
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 9);
    }

    public function getCheckDigit(): string
    {
        return substr($this->value, 9);
    }

    /** Structural VAT representation only. Registration is independent. */
    public function toVat(): Vat
    {
        return new Vat($this->value.'01');
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] OrgnrFormat $format = OrgnrFormat::Raw): string
    {
        return match ($format) {
            OrgnrFormat::Raw => $this->value,
            OrgnrFormat::Masked => Mask::window($this->value),
            OrgnrFormat::Separated => substr($this->value, 0, 6).'-'.substr($this->value, 6),
            OrgnrFormat::Long => '16'.$this->value,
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
