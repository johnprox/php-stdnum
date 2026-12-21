<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SI;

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
use Stdnum\SI\Internal\MaticnaChecksum;
use Stdnum\SI\Internal\MaticnaFaker;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Slovenian business-register number under the ordinary PRS formation rule.
 * A seven-digit entity input expands with 000. The final three positions retain
 * the entity or unit reference and are outside the ordinary MOD 11 checksum.
 * Some registered principals and units fall outside this checksum profile.
 * [UNSOURCED:si-maticna-unit-allocation-unchecked] Arithmetic and unit-reference shape
 * do not establish allocation. Sources/rules: docs/reference/si.md#si-maticna-provenance.
 *
 * @link https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2019-01-1425 Articles10/11
 * @link https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2025-01-3031 ZPRS-2 transitional application
 * @link https://www.ajpes.si/Registers/Slovenian_Business_Register AJPES PRS
 */
#[NumberType(iso: Iso::SI, kind: Kind::Company, name: 'Slovenian business register number', localName: 'matična številka', abbreviation: 'MŠ', id: 'si.maticna')]
final readonly class Maticna implements Detectable, Fakeable, SemanticExtractor, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidMaticnaException::inputTooLarge($value);
            }
            $normalized = strtoupper(trim($value, " \t\n\r\v\f"));
            if (preg_match('/\A[0-9][0-9A-Z]*\z/D', $normalized) !== 1) {
                throw InvalidMaticnaException::invalidFormat($normalized);
            }
            $length = strlen($normalized);
            if ($length !== 7 && $length !== 10) {
                throw InvalidMaticnaException::invalidLength($normalized);
            }
            if (preg_match('/\A[0-9]{7}(?:[0-9A-Z][0-9]{2})?\z/D', $normalized) !== 1) {
                throw InvalidMaticnaException::invalidFormat($normalized);
            }
            if (MaticnaChecksum::digit(substr($normalized, 0, 6)) !== $normalized[6]) {
                throw InvalidMaticnaException::invalidChecksum($normalized);
            }
            if ($length === 7) {
                $normalized .= '000';
            }
            $this->value = $normalized;
        } catch (InvalidMaticnaException $exception) {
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
        } catch (InvalidMaticnaException) {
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
        } catch (InvalidMaticnaException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Synthetic structure/control only; the clock is ignored without inspection. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(MaticnaFaker::build(Fake::rng($seed)));
    }

    public function getBody(): string
    {
        return substr($this->value, 0, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value[6];
    }

    public function getEntityNumber(): string
    {
        return substr($this->value, 0, 7);
    }

    public function getUnitReference(): string
    {
        return substr($this->value, 7);
    }

    /** Replace the unit reference with the entity suffix 000. */
    public function toEntity(): self
    {
        return new self($this->getEntityNumber().'000');
    }

    /** Replace the PRS suffix using three digits or one uppercase letter and two digits. */
    public function withUnitReference(#[\SensitiveParameter] string $reference): self
    {
        if (preg_match('/\A[A-Z0-9][0-9]{2}\z/', $reference) !== 1) {
            throw new InvalidArgumentException('Use three digits or one uppercase letter and two digits for a PRS reference.');
        }

        return new self($this->getEntityNumber().$reference);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] MaticnaFormat $format = MaticnaFormat::Raw): string
    {
        return match ($format) {
            MaticnaFormat::Raw => $this->value,
            MaticnaFormat::Masked => Mask::window($this->value),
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
