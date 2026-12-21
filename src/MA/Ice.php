<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\MA;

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
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Moroccan common enterprise identifier.
 *
 * @see https://www.ompic.ma/fr/identifiant-commun-de-lentreprise
 * @see docs/reference/ma.md#ma-ice-provenance
 */
#[NumberType(iso: Iso::MA, kind: Kind::Company, name: 'Moroccan common enterprise identifier', localName: 'Identifiant commun de l’entreprise', abbreviation: 'ICE', additionalKinds: [Kind::Person], id: 'ma.ice')]
final readonly class Ice implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidIceException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidIceException::invalidFormat($value);
        }
        if (strlen($value) !== 15) {
            throw InvalidIceException::invalidLength($value);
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
        } catch (InvalidIceException) {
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
        } catch (InvalidIceException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Sample the enterprise, establishment and opaque two-digit control fields. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%09d%04d%02d', $rng->nextInt(0, 999_999_999), $rng->nextInt(0, 9_999), $rng->nextInt(0, 99)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('ICE has no canonical text.');
        }

        return $value;
    }

    /** Retain the enterprise component. Supply both establishment and control, even if the control repeats. */
    public function withEstablishment(
        #[\SensitiveParameter] string $establishmentCode,
        #[\SensitiveParameter] string $controlDigits,
    ): self {
        if (preg_match('/\A[0-9]{4}\z/', $establishmentCode) !== 1 || preg_match('/\A[0-9]{2}\z/', $controlDigits) !== 1) {
            throw new InvalidArgumentException('ICE requires four establishment digits and two control digits.');
        }

        return new self($this->rawEnterpriseComponent().$establishmentCode.$controlDigits);
    }

    public function compact(): string
    {
        return $this->value();
    }

    /** Explicit disclosure of the nine enterprise positions, including any leading zeros. */
    public function rawEnterpriseComponent(): string
    {
        return substr($this->value(), 0, 9);
    }

    public function format(#[\SensitiveParameter] IceFormat $format = IceFormat::Raw): string
    {
        return match ($format) {
            IceFormat::Raw => $this->value(),
            IceFormat::Masked => Mask::window($this->value()),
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
