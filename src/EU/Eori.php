<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * EORI envelope for EU issuers and the separate GB/XI representations.
 * National bodies use a case-preserved ASCII graphic transport envelope; no checksum,
 * holder class, registration or customs eligibility is inferred.
 * [UNSOURCED:eu-eori-national-formation-unchecked] national issuance is not validated.
 * [CORROBORATED:eu-eori-character-envelope] EORI/TCUIN field syntax, not national formation.
 * [CORROBORATED:eu-eori-uk-width-interval] retain 12..15 against conflicting guidance.
 * Sources, rules and limitations: docs/reference/eu.md#eu-eori-provenance.
 *
 * @link https://eur-lex.europa.eu/eli/reg_impl/2015/2447/2026-07-01/eng Annex 12-01, Title II, data element 1
 * @link https://www.gov.uk/guidance/economic-operators-registration-and-identification-eori/introduction
 * @link https://www.tax.service.gov.uk/check-eori-number GB 12 or 15 digits
 * @link https://www.gov.uk/government/publications/import-and-export-end-use-bill-of-discharge-bod4 12 to 15 digits
 * @link https://legislatie.just.ro/Public/DetaliiDocument/273915 Article 12
 * @link https://www.revenue.ie/en/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf Version 3.09, 21 October 2026, R0928
 */
#[NumberType(iso: Iso::EU, kind: Kind::Customs, name: 'Economic Operators Registration and Identification number', abbreviation: 'EORI', id: 'eu.eori')]
final readonly class Eori implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidEoriException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-Za-z]{2}[\x21-\x7E]*\z/D', $normalized) !== 1) {
                throw InvalidEoriException::invalidFormat($normalized);
            }
            $prefix = strtoupper(substr($normalized, 0, 2));
            $body = substr($normalized, 2);
            if (strlen($body) < 1 || strlen($body) > 15) {
                throw InvalidEoriException::invalidLength($normalized);
            }
            $country = Iso::tryFrom($prefix);
            if ($prefix !== 'GB' && $prefix !== 'XI' && ($country === null || ! in_array($country, Region::EU->members(), true))) {
                throw InvalidEoriException::invalidComponent($normalized);
            }
            if ($prefix === 'GB' || $prefix === 'XI') {
                if (preg_match('/\A[0-9]+\z/D', $body) !== 1) {
                    throw InvalidEoriException::invalidFormat($normalized);
                }
                if (strlen($body) < 12) {
                    throw InvalidEoriException::invalidLength($normalized);
                }
            }
            $this->value = $prefix.$body;
        } catch (InvalidEoriException $exception) {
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
        } catch (InvalidEoriException) {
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
        } catch (InvalidEoriException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Envelope syntax does not supply independent evidence. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ordinary GB/XI 12-digit lexical subset only; no assignment or VAT claim. */
    public static function fake(
        #[\SensitiveParameter] ?string $prefix = null,
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $prefix = strtoupper($prefix ?? 'GB');
        if ($prefix !== 'GB' && $prefix !== 'XI') {
            throw new InvalidArgumentException('EORI Faker requires a qualified GB or XI prefix.');
        }
        $rng = Fake::rng($seed);
        $value = $prefix;
        for ($i = 0; $i < 12; $i++) {
            $value .= (string) $rng->nextInt(0, 9);
        }

        return new static($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function getJurisdictionCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getNationalIdentifier(): string
    {
        return substr($this->value(), 2);
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] EoriFormat $format = EoriFormat::Raw): string
    {
        return match ($format) {
            EoriFormat::Raw => $this->value,
            EoriFormat::Masked => trim(substr($this->value, 2), '*') === ''
                ? Mask::window($this->value)
                : Mask::window($this->value, 2),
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
