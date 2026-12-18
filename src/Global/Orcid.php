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
use Stdnum\Global\Internal\IsniChecksum;
use Stdnum\Global\Internal\OrcidFaker;
use Stdnum\Global\Internal\OrcidStructure;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * ORCID structure and ISO/IEC 7064 MOD 11-2; never registration or authentication.
 * [UNSOURCED:global-orcid-allocation-unchecked] structural acceptance proves no
 * assignment, record existence, human holder, authenticated ownership or status.
 * Sources, rules and limitations: docs/reference/publications-and-products.md#global-orcid-provenance.
 *
 * @link https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier ORCID grammar, checksum, typical blocks and URI storage
 * @link https://info.orcid.org/terms-of-use/ Updated 14 October 2026: real humans and no bot registration
 * @link https://info.orcid.org/documentation/integration-guide/orcid-id-display-guidelines/ Authenticated and unauthenticated display
 */
#[GlobalNumberType(kind: Kind::PublicIdentity, name: 'Open Researcher and Contributor ID', abbreviation: 'ORCID', id: 'global.orcid')]
final readonly class Orcid implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidOrcidException::inputTooLarge($value);
            }
            $normalized = OrcidStructure::normalize($value);
            if (! IsniChecksum::isValid($normalized)) {
                throw InvalidOrcidException::invalidChecksum($normalized);
            }
            $this->value = $normalized;
        } catch (InvalidOrcidException $exception) {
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
        } catch (InvalidOrcidException) {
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
        } catch (InvalidOrcidException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Arithmetic only; never allocation or holder identity. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Local structural test data in a typical numbering block; never assignment. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(OrcidFaker::build(Fake::rng($seed)));
    }

    public function value(): string
    {
        return $this->value;
    }

    public function body(): string
    {
        return substr($this->value, 0, 15);
    }

    public function checkCharacter(): string
    {
        return $this->value[15];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] OrcidFormat $format = OrcidFormat::Raw): string
    {
        return match ($format) {
            OrcidFormat::Raw => $this->value,
            OrcidFormat::Masked => Mask::window($this->value, 1, 14),
            OrcidFormat::Separated => substr($this->value, 0, 4).'-'.substr($this->value, 4, 4).'-'.substr($this->value, 8, 4).'-'.substr($this->value, 12, 4),
            OrcidFormat::Uri => 'https://orcid.org/'.$this->format(OrcidFormat::Separated),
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
