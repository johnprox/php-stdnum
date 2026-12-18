<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Algorithm\Iso7064Mod97_10;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Internal\LeiFaker;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Global LEI format and original-order MOD 97-10, without assignment or status.
 * Company describes legal-entity purpose, never an incorporated-holder inference.
 * [UNSOURCED:global-lei-reserved-field-history] retains historical non-00 fields.
 * [UNSOURCED:global-lei-control-pair-history] retains modulo-valid 00/01/99 pairs.
 * Source periods and compatibility costs: docs/reference/banking-and-securities.md#global-lei-provenance.
 *
 * @link https://www.iso.org/standard/78829.html ISO 17442-1:2020, confirmed 2026
 * @link https://www.leiroc.org/lei.htm LEI structure and initial-issuer history
 * @link https://www.gleif.org/en/organizational-identity/lei-vlei/the-legal-entity-identifier-lei LEI identity
 */
#[GlobalNumberType(kind: Kind::Company, name: 'Legal Entity Identifier', abbreviation: 'LEI', id: 'global.lei')]
final readonly class Lei implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidLeiException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[A-Za-z0-9]+\z/D', $normalized) !== 1) {
                throw InvalidLeiException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 20) {
                throw InvalidLeiException::invalidLength($normalized);
            }
            $normalized = strtoupper($normalized);
            if (preg_match('/\A[A-Z0-9]{18}[0-9]{2}\z/D', $normalized) !== 1) {
                throw InvalidLeiException::invalidFormat($normalized);
            }
            // LEI controls trail the body. No IBAN-style rearrangement applies.
            // Historical reserved fields and congruent controls are retained;
            // a local string carries no registration date or current LOU status.
            if (! Iso7064Mod97_10::isValid($normalized)) {
                throw InvalidLeiException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidLeiException $exception) {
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
        } catch (InvalidLeiException) {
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
        } catch (InvalidLeiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Mathematical control, never registration or identity. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Local fixed-prefix structure and control only; now ignored, no assignment or status promise. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(LeiFaker::build($seed));
    }

    /** Raw four-character prefix. A historical value need not encode an issuer. */
    public function prefix(): string
    {
        return substr($this->value, 0, 4);
    }

    /** A layout comparison only. Legacy spellings remain valid. */
    public function usesModernLayout(): bool
    {
        $control = (int) substr($this->value, -2);

        return substr($this->value, 4, 2) === '00' && $control >= 2 && $control <= 98;
    }

    /** Entity-specific positions under the modern layout, without dating issuance. */
    public function entityCode(): ?string
    {
        return $this->usesModernLayout() ? substr($this->value, 6, 12) : null;
    }

    public function checkDigits(): string
    {
        return substr($this->value, 18, 2);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] LeiFormat $format = LeiFormat::Raw): string
    {
        return match ($format) {
            LeiFormat::Raw => $this->value,
            LeiFormat::Masked => Mask::window($this->value, 1, 18),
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
