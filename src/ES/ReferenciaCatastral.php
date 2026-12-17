<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\ES;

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

/** Complete Dirección General del Catastro property reference. See es.referencia_catastral. */
#[NumberType(iso: Iso::ES, kind: Kind::Object, name: 'Spanish cadastral property reference', localName: 'Referencia catastral', abbreviation: 'RC', id: 'es.referencia_catastral')]
final readonly class ReferenciaCatastral implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidReferenciaCatastralException::inputTooLarge($value);
        }
        $value = str_replace('ñ', 'Ñ', strtoupper($value));
        // The DGC illustrates both the urban and rural field groupings.
        if (preg_match('/\A(?:[A-Z0-9-]{7} [A-Z0-9-]{7}|[0-9]{2} [0-9]{3} [A-Z] [0-9]{3} [0-9]{5}) [0-9]{4} [A-ZÑ-]{2}\z/uD', $value) === 1) {
            $value = str_replace(' ', '', $value);
        }
        if (preg_match('/\A[A-Z0-9Ñ-]+\z/uD', $value) !== 1 || trim($value, '-') === '') {
            throw InvalidReferenciaCatastralException::invalidFormat($value);
        }
        // The two single-character controls can contain Ñ in the DGC exchange schema.
        if (strlen(str_replace('Ñ', 'N', $value)) !== 20) {
            throw InvalidReferenciaCatastralException::invalidLength($value);
        }
        if (preg_match('/\A[A-Z0-9-]{14}[0-9]{4}[A-ZÑ-]{2}\z/uD', $value) !== 1) {
            throw InvalidReferenciaCatastralException::invalidComponent($value);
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
        } catch (InvalidReferenciaCatastralException) {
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
        } catch (InvalidReferenciaCatastralException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Rural parcel exchange fixture with literal hyphens in the two LDC control slots. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('13077A018%05d0000--', Fake::rng($seed)->nextInt(1, 99_999)));
    }

    public function getParcelReference(): string
    {
        return substr($this->value(), 0, 14);
    }

    public function getPropertyCode(): string
    {
        return substr($this->value(), 14, 4);
    }

    public function getControlCharacters(): string
    {
        return substr($this->value(), 18);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cadastral property reference has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] ReferenciaCatastralFormat $format = ReferenciaCatastralFormat::Raw): string
    {
        return match ($format) {
            ReferenciaCatastralFormat::Raw => $this->value(),
            ReferenciaCatastralFormat::Masked => Mask::window($this->value()),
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
