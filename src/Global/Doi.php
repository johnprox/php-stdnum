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
use Stdnum\Global\Internal\DoiFaker;
use Stdnum\Global\Internal\DoiStructure;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * DOI syntax, ASCII equivalence and Unicode 17.0 Graphic code points; no checksum.
 * [UNSOURCED:global-doi-allocation-unchecked] local structure proves no assignment,
 * registration, resolution, existence, persistence or object ownership.
 * [CORROBORATED:global-doi-nonempty-suffix] component-presence interpretation;
 * an explicit normative minimum suffix length remains unverified.
 * Sources, rules and limitations: docs/reference/publications-and-products.md#global-doi-provenance.
 *
 * @link https://www.iso.org/standard/88862.html ISO 26324:2025 edition 3; public preview only
 * @link https://www.doi.org/doi-handbook/DOIHandbook_2025.pdf September 2025, body 4.3 and 4.7
 * @link https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-2/ Graphic code point definition
 */
#[GlobalNumberType(kind: Kind::Object, name: 'Digital Object Identifier', abbreviation: 'DOI', id: 'global.doi')]
final readonly class Doi implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidDoiException::inputTooLarge($value);
            }
            $this->value = DoiStructure::normalize($value);
        } catch (InvalidDoiException $exception) {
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
        } catch (InvalidDoiException) {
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
        } catch (InvalidDoiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Syntax alone supplies no independent evidence. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Local lexical specimens; the fixed illustrative prefix grants no authority. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(DoiFaker::build(Fake::rng($seed)));
    }

    /** Interpret only the ISBN-A profile. The DOI parser itself treats the suffix as opaque. */
    public function toIsbn13(): ?Isbn13
    {
        if (preg_match('~\A10\.(97[89])\.([0-9]{3,8})/([0-9]{2,7})\z~D', $this->value, $parts) !== 1) {
            return null;
        }

        return Isbn13::tryParse($parts[1].$parts[2].$parts[3]);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function getPrefix(): string
    {
        return explode('/', $this->value, 2)[0];
    }

    public function getSuffix(): string
    {
        return explode('/', $this->value, 2)[1];
    }

    public function format(#[\SensitiveParameter] DoiFormat $format = DoiFormat::Raw): string
    {
        return match ($format) {
            DoiFormat::Raw => $this->value,
            DoiFormat::Masked => Mask::window($this->value),
            DoiFormat::Uri => DoiStructure::uri($this->value),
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
