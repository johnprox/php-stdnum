<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Internal\ImoChecksum;
use Stdnum\Global\Internal\ImoFaker;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Current seven-digit IMO ship number, without assignment or vessel lookup.
 * [CORROBORATED:global-imo-checksum] Revenue states the equation; IMO's illustration conflicts.
 * [UNSOURCED:global-imo-allocation-unchecked] Zero-leading and unallocated bodies remain structural.
 * Sources, rules and limitations: docs/reference/international.md#global-imo-provenance.
 *
 * @link https://www.imo.org/en/ourwork/iiis/pages/imo-identification-number-schemes.aspx Current seven-digit ship identity
 * @link https://wwwcdn.imo.org/localresources/en/KnowledgeCentre/IndexofIMOResolutions/AssemblyDocuments/A.1215%2834%29.pdf Annex paragraph 5; company and owner are separate
 * @link https://www.revenue.ie/ga/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf BR7040, current independent arithmetic evidence
 */
#[GlobalNumberType(kind: Kind::Object, name: 'IMO Ship Identification Number', abbreviation: 'IMO', id: 'global.imo')]
final readonly class Imo implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidImoException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            $normalized = preg_replace('/\A[Ii][Mm][Oo] */', '', $normalized) ?? $normalized;
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidImoException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 7) {
                throw InvalidImoException::invalidLength($normalized);
            }
            if (! ImoChecksum::isValid($normalized)) {
                throw InvalidImoException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidImoException $exception) {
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
        } catch (InvalidImoException) {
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
        } catch (InvalidImoException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Local checksum evidence, never ship assignment. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Six local draws and a control; no assignment, uniqueness or nonassignment guarantee. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(ImoFaker::build(Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value[6];
    }

    public function format(#[\SensitiveParameter] ImoFormat $format = ImoFormat::Raw): string
    {
        return match ($format) {
            ImoFormat::Raw => $this->value,
            ImoFormat::Masked => Mask::window($this->value),
            ImoFormat::Printed => 'IMO '.$this->value,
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
