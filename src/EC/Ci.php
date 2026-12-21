<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EC;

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
 * Ecuadorian personal identity number (docs/reference/ec.md#ec-ci-provenance).
 *
 * @see https://www.registrocivil.gob.ec/informativo/
 */
#[NumberType(iso: Iso::EC, kind: Kind::Person, name: 'Ecuadorian personal identity number', localName: 'Número único de identificación', abbreviation: 'NUI', id: 'ec.ci')]
final readonly class Ci implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidCiException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (! in_array(strlen($value), [9, 10], true)) {
                throw InvalidCiException::invalidLength($value);
            }
        } elseif (preg_match('/\A[0-9]{9}-[0-9]\z/D', $value) !== 1) {
            throw InvalidCiException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(str_replace('-', '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidCiException) {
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
        } catch (InvalidCiException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Ten-digit 2012 consular profile, with a synthetic serial and lexical verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('30%07d%d', $rng->nextInt(0, 9_999_999), $rng->nextInt(0, 9)));
    }

    public function issuancePrefix(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? substr($value, 0, 2) : null;
    }

    public function checkDigit(): ?string
    {
        $value = $this->value();

        return strlen($value) === 10 ? $value[9] : null;
    }

    /** The ten-digit civil route in article 3 of the RUC regulation. */
    public function toRuc(): ?Ruc
    {
        return strlen($this->value()) === 10 ? new Ruc($this->value().'001') : null;
    }

    /** The visual field of the 2003 ordinary machine-readable model. */
    public function toHistoricalPassport(): ?Passport
    {
        return strlen($this->value()) === 10 ? new Passport($this->value()) : null;
    }

    /** Only for a known cédula-based RUC under article 3. SRI-assigned bodies can look identical. */
    public static function fromCivilRuc(#[\SensitiveParameter] Ruc $ruc): self
    {
        return new self(substr($ruc->value(), 0, 10));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Número único de identificación has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] CiFormat $format = CiFormat::Raw): string
    {
        return match ($format) {
            CiFormat::Raw => $this->value(),
            CiFormat::Masked => Mask::window($this->value()),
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
