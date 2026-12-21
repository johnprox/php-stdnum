<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GT;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Guatemalan ordinary passport number. FORMAT_ONLY.
 * [SOURCED] Nine ASCII digits, or the joined six-plus-nine printed form. The final nine digits are canonical.
 * See docs/reference/gt.md#gt-passport-provenance.
 *
 * @link https://servicios.igm.gob.gt/uip/wp-content/uploads/2021/06/ACUERDO-AMN-7-2019.pdf
 */
#[NumberType(iso: Iso::GT, kind: Kind::Document, name: 'Guatemalan ordinary passport number', abbreviation: 'Passport', additionalKinds: [Kind::Person], id: 'gt.passport')]
final readonly class Passport implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPassportException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
        }
        if (strlen($value) !== 9 && strlen($value) !== 15) {
            throw InvalidPassportException::invalidLength($value);
        }
        if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(substr($value, -9));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidPassportException) {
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
        } catch (InvalidPassportException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Format only; ICAO controls are separate. */
    public static function corroboration(): array
    {
        return [];
    }

    /** International passport field, projected from the same synthetic CUI including its opaque verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(substr(Cui::fake(seed: $seed, now: $now)->compact(), 0, 9));
    }

    /** Only for the IGM 4-2024 profile. Supply both CUI codes independently of the six book positions. */
    public function toCui(
        #[\SensitiveParameter] string $departmentCode,
        #[\SensitiveParameter] string $municipalityCode,
    ): Cui {
        if (preg_match('/\A[0-9]{2}\z/D', $departmentCode) !== 1 || preg_match('/\A[0-9]{2}\z/D', $municipalityCode) !== 1) {
            throw new InvalidArgumentException('Each CUI code requires exactly two ASCII digits.');
        }

        return new Cui($this->value().$departmentCode.$municipalityCode);
    }

    /** Explicit sensitive disclosure, without a document-class or status inference. */
    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Guatemalan passport number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] PassportFormat $format = PassportFormat::Raw): string
    {
        return match ($format) {
            PassportFormat::Raw => $this->value(),
            PassportFormat::Masked => Mask::window($this->value()),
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
