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
use Stdnum\EU\Excise;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Spanish excise activity and establishment registration (docs/reference/es.md#es-cae-provenance).
 *
 * @see https://www.boe.es/buscar/act.php?id=BOE-A-1995-18266#a41
 */
#[NumberType(iso: Iso::ES, kind: Kind::Tax, name: 'Spanish excise activity and establishment code', localName: 'Código de actividad y del establecimiento', abbreviation: 'CAE', id: 'es.cae')]
final readonly class Cae implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCaeException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidCaeException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length !== 8 && $length !== 13) {
            throw InvalidCaeException::invalidLength($value);
        }
        // The 1995 regulation specifies three serial digits. The modern
        // regulation specifies three characters and an ES000 prefix.
        $pattern = $length === 8
            ? '/\A[0-9]{2}[A-Z0-9]{2}[0-9]{3}[A-Z]\z/D'
            : '/\AES000[0-9]{2}[A-Z0-9]{5}[A-Z]\z/D';
        if (preg_match($pattern, $value) !== 1) {
            throw InvalidCaeException::invalidFormat($value);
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
        } catch (InvalidCaeException) {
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
        } catch (InvalidCaeException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** SILICIE office 02 and activity DP with a synthetic serial and opaque key. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('ES00002DP%03d', $rng->nextInt(0, 999)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    /** Retain a modern CAE or prepend ES000 to its historical body. */
    public function toModern(): self
    {
        return $this->usesModernLayout() ? $this : new self('ES000'.$this->value());
    }

    /** Try the last eight positions as a historical CAE without inferring an issue date. */
    public function toHistoricalCandidate(): ?self
    {
        return self::tryParse(substr($this->value(), -8));
    }

    /** Requires independent confirmation that the CAE identifies an excise operator. */
    public function toExciseOperatorCandidate(): ?Excise
    {
        return $this->usesModernLayout() ? new Excise($this->value()) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('CAE has no canonical text.');
        }

        return $value;
    }

    /** The ES000 layout, regardless of the original date of registration. */
    public function usesModernLayout(): bool
    {
        return strlen($this->value()) === 13;
    }

    public function officeCode(): string
    {
        return substr($this->value(), -8, 2);
    }

    public function activityCode(): string
    {
        return substr($this->value(), -6, 2);
    }

    public function registrationSequence(): string
    {
        return substr($this->value(), -4, 3);
    }

    /** The supplied letter. No control arithmetic is applied. */
    public function controlLetter(): string
    {
        return $this->value()[-1];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CaeFormat $format = CaeFormat::Raw): string
    {
        return match ($format) {
            CaeFormat::Raw => $this->value(),
            CaeFormat::Masked => Mask::window($this->value()),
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
