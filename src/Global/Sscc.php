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
use Stdnum\Global\Internal\Gs1KeyChecksum;
use Stdnum\Global\Internal\Gs1KeyFaker;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Serial Shipping Container Code: 18 decimal digits and GS1 MOD10, preserving every zero.
 * Variable company-prefix/reference partitions are not inferred. Allocation,
 * licensing, uniqueness, ownership and existence are outside this contract.
 * [UNSOURCED:global-sscc-allocation-unchecked] accepts all control-compatible bodies.
 * Rules, sources and limits: docs/reference/publications-and-products.md#global-sscc-provenance.
 *
 * @link https://ref.gs1.org/standards/genspecs/26.0.0/ GS1 General Specifications 26.0, sections 1.3.5 and 3.3.1 and 7.9.1
 */
#[GlobalNumberType(kind: Kind::Object, name: 'Serial Shipping Container Code', abbreviation: 'SSCC', id: 'global.sscc')]
final readonly class Sscc implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidSsccException::inputTooLarge($value);
            }
            $normalized = trim($value, " \t\n\r\v\f");
            if (preg_match('/\A[0-9]+\z/D', $normalized) !== 1) {
                throw InvalidSsccException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 18) {
                throw InvalidSsccException::invalidLength($normalized);
            }
            if (! Gs1KeyChecksum::isValid($normalized)) {
                throw InvalidSsccException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidSsccException $exception) {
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
        } catch (InvalidSsccException) {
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
        } catch (InvalidSsccException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Mathematical control only, never GS1 allocation, holder identity or existence. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Structural decimal sampling and GS1 control only; now is ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(Gs1KeyFaker::build(18, Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function extensionDigit(): string
    {
        return $this->value()[0];
    }

    public function checkDigit(): string
    {
        return $this->value()[17];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] SsccFormat $format = SsccFormat::Raw): string
    {
        return match ($format) {
            SsccFormat::Raw => $this->value,
            SsccFormat::Masked => Mask::window($this->value, 1, 16),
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
