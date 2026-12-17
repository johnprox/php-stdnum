<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GB\Internal\NinoComponents;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * United Kingdom permanent National Insurance number: two prefix letters,
 * six digits and suffix A-D. HMRC NIM39110 supplies the positional exclusions;
 * it does not define a checksum or encode a birth date or sex.
 *
 * Whitespace is stripped and ASCII letters are uppercased. Administrative and
 * temporary references are separate identifiers, declared as coverage gaps.
 * PY/PZ ordinary shapes remain accepted under HMRC's explicit prefix policy.
 * No public personal-existence oracle is used or available to this validator.
 *
 * Rules, sources and grades: docs/reference/gb.md#gb-nino-provenance
 *
 * @link https://www.gov.uk/hmrc-internal-manuals/national-insurance-manual/nim39110 HMRC NIM39110, updated 2026-10-07
 * @link https://www.gov.uk/national-insurance/your-national-insurance-number GOV.UK — National Insurance contributions and tax reference
 */
#[NumberType(
    iso: Iso::GB,
    kind: Kind::Person,
    name: 'National Insurance number',
    localName: 'National Insurance number',
    abbreviation: 'NINO',
    additionalKinds: [Kind::Tax],
    id: 'gb.nino',
)]
final readonly class Nino implements Detectable, Fakeable, Formattable, SemanticExtractor, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidNinoException::inputTooLarge($value);
            }

            $normalized = strtoupper(preg_replace('/\s+/', '', $value) ?? $value);

            if ($normalized === '' || preg_match('/[^A-Z0-9]/', $normalized) === 1) {
                throw InvalidNinoException::invalidFormat($normalized);
            }
            if (strlen($normalized) !== 9) {
                throw InvalidNinoException::invalidLength($normalized);
            }
            if (preg_match('/^[A-Z]{2}[0-9]{6}[A-Z]$/D', $normalized) !== 1) {
                throw InvalidNinoException::invalidFormat($normalized);
            }
            if (! NinoComponents::areValid($normalized)) {
                throw InvalidNinoException::invalidComponent($normalized);
            }

            $this->value = $normalized;
        } catch (InvalidNinoException $e) {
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
        } catch (InvalidNinoException) {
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
        } catch (InvalidNinoException $e) {
            return $e->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /**
     * Structural AB-prefix subset, six digits and A-D suffix. No allocation,
     * reservation, identity or uniqueness is promised. now is ignored.
     */
    public static function fake(?int $seed = null, ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static('AB'.sprintf('%06d', $rng->nextInt(0, 999_999)).'ABCD'[$rng->nextInt(0, 3)]);
    }

    public function getPrefix(): string
    {
        return substr($this->value, 0, 2);
    }

    public function getSerialNumber(): string
    {
        return substr($this->value, 2, 6);
    }

    public function getSuffix(): string
    {
        return $this->value[8];
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(NinoFormat $format = NinoFormat::Raw): string
    {
        return match ($format) {
            NinoFormat::Raw => $this->value,
            NinoFormat::Masked => Mask::window($this->value, 1, 7),
            NinoFormat::Separated => substr($this->value, 0, 2).' '.substr($this->value, 2, 2).' '.substr($this->value, 4, 2).' '.substr($this->value, 6, 2).' '.$this->value[8],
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
