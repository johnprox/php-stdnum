<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CR;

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
 * Costa Rican personal cédula (docs/reference/cr.md#cr-cpf-provenance).
 *
 * @see https://www.tse.go.cr/pdf/fasciculos_capacitacion/documentos-de-identificacion.pdf
 */
#[NumberType(iso: Iso::CR, kind: Kind::Person, name: 'Costa Rican personal cédula', localName: 'Cédula de identidad', additionalKinds: [Kind::Tax], id: 'cr.cpf')]
final readonly class Cpf implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCpfException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            $width = strlen($value);
            if (! in_array($width, [9, 10, 12], true)) {
                throw InvalidCpfException::invalidLength($value);
            }
            // The 0 type marker and the historical two-place verifier are
            // separate fields on the 1984 diagram. The civil number lies between.
            if ($width !== 9 && $value[0] !== '0') {
                throw InvalidCpfException::invalidFormat($value);
            }
            $civil = $width === 9 ? $value : substr($value, 1, 9);
            if ($civil[0] === '0') {
                throw InvalidCpfException::invalidFormat($value);
            }
        } elseif (preg_match('/\A([1-9])-([0-9]{1,4})-([0-9]{1,4})\z/D', $value, $groups) === 1) {
            $civil = $groups[1].str_pad($groups[2], 4, '0', STR_PAD_LEFT).str_pad($groups[3], 4, '0', STR_PAD_LEFT);
        } elseif (preg_match('/\A0[1-9]-[0-9]{4}-[0-9]{4}\z/D', $value) === 1) {
            $civil = str_replace('-', '', substr($value, 1));
        } elseif (preg_match('/\A[1-9] [0-9]{4} [0-9]{4}\z/D', $value) === 1) {
            $civil = str_replace(' ', '', $value);
        } else {
            throw InvalidCpfException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue($civil);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCpfException) {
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
        } catch (InvalidCpfException $exception) {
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
        $rng = Fake::rng($seed);

        return new static(sprintf('1%04d%04d', $rng->nextInt(1, 9999), $rng->nextInt(1, 9999)));
    }

    public function registerCode(): string
    {
        return $this->value()[0];
    }

    public function volumeNumber(): string
    {
        return substr($this->value(), 1, 4);
    }

    public function entryNumber(): string
    {
        return substr($this->value(), 5, 4);
    }

    /** Traditional ordinary passport field only. Biometric books use a separate number. */
    public function toTraditionalPassport(): Passport
    {
        return new Passport($this->value());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Cédula de identidad has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CpfFormat $format = CpfFormat::Raw): string
    {
        return match ($format) {
            CpfFormat::Raw => $this->value(),
            CpfFormat::Masked => Mask::window($this->value()),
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
