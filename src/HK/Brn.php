<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\HK;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Hong Kong business registration number or converted unique business identifier. See hk.brn for the scope of local validation and generation.
 *
 * @see https://www.ird.gov.hk/eng/tax/bre_ubi.htm
 * @see docs/reference/hk.md#hk-brn-provenance
 */
#[NumberType(iso: Iso::HK, kind: Kind::Company, name: 'Hong Kong business registration number or converted unique business identifier', abbreviation: 'BRN/UBI', id: 'hk.brn')]
final readonly class Brn implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** IRD's illustrative taxpayer and the Companies Registry's two worked conversion examples. */
    private const array EXAMPLES = ['99999995', 'C0012345', 'F0001234'];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBrnException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z]*[0-9]+\z/D', $value) !== 1) {
            throw InvalidBrnException::invalidFormat($value);
        }
        if (strlen($value) !== 8) {
            throw InvalidBrnException::invalidLength($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidBrnException) {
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
        } catch (InvalidBrnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(self::EXAMPLES[Fake::rng($seed)->nextInt(0, count(self::EXAMPLES) - 1)]);
    }

    public function getConversionPrefix(): ?string
    {
        $value = $this->value();
        $length = strcspn($value, '0123456789');

        return $length === 0 ? null : substr($value, 0, $length);
    }

    public function getRegistrationDigits(): string
    {
        return substr($this->value(), strlen($this->getConversionPrefix() ?? ''));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Brn has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BrnFormat $format = BrnFormat::Raw): string
    {
        return match ($format) {
            BrnFormat::Raw => $this->value(),
            BrnFormat::Masked => Mask::window($this->value()),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->format();
    }

    public function __toString(): string
    {
        return $this->format();
    }

    /** @return array<never, never> */
    public function __debugInfo(): array
    {
        return [];
    }
}
