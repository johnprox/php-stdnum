<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Iso7064Mod97_10;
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
 * German public-sector invoice routing address, KoSIT version 2 (docs/reference/de.md#de-leitweg-id-provenance).
 *
 * @see https://xeinkauf.de/app/uploads/2022/11/Leitweg-ID-Formatspezifikation-v2-0-2-1.pdf
 * @see docs/reference/de.md#de-leitweg-id-provenance
 */
#[NumberType(iso: Iso::DE, kind: Kind::Object, name: 'German public-sector invoice routing identifier (version 2)', localName: 'Leitweg-ID', abbreviation: 'Leitweg-ID', id: 'de.leitweg_id')]
final readonly class LeitwegId implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** KoSIT worked example and the federal OZG-RE test receiver, respectively. */
    private const array EXAMPLES = ['04011000-1234512345-06', '99661-WEBSERVICEOZG-28'];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidLeitwegIdException::inputTooLarge($value);
        }
        if (preg_match('/\A([0-9]+)(?:-([A-Za-z0-9]+))?-([0-9]+)\z/D', $value, $parts) !== 1) {
            throw InvalidLeitwegIdException::invalidFormat($value);
        }
        [, $coarse, $fine, $check] = $parts;
        if (! in_array(strlen($coarse), [2, 3, 5, 8, 9, 12], true) || strlen($fine) > 30 || strlen($check) !== 2) {
            throw InvalidLeitwegIdException::invalidLength($value);
        }
        if (preg_match('/\A(?:0[1-9]|1[0-6]|99)/', $coarse) !== 1) {
            throw InvalidLeitwegIdException::invalidComponent($value);
        }
        // The v2 verification equation covers the whole word, excluding both delimiting hyphens.
        if (! Iso7064Mod97_10::isValid($coarse.$fine.$check)) {
            throw InvalidLeitwegIdException::invalidChecksum($value);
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
        } catch (InvalidLeitwegIdException) {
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
        } catch (InvalidLeitwegIdException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum, Corroboration::RegionTable];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        return new static(self::EXAMPLES[Fake::rng($seed)->nextInt(0, count(self::EXAMPLES) - 1)]);
    }

    public function jurisdictionCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function coarseAddress(): string
    {
        return explode('-', $this->value())[0];
    }

    /** Regierungsbezirk or federal order code, where element 2 is present. */
    public function regionOrFederalCode(): ?string
    {
        return $this->coarseAddress()[2] ?? null;
    }

    public function districtCode(): ?string
    {
        if ($this->jurisdictionCode() === '99') {
            return null;
        }
        $coarse = $this->coarseAddress();

        return strlen($coarse) >= 5 ? substr($coarse, 3, 2) : null;
    }

    public function municipalAssociationCode(): ?string
    {
        if ($this->jurisdictionCode() === '99') {
            return null;
        }
        $coarse = $this->coarseAddress();

        return match (strlen($coarse)) {
            9, 12 => substr($coarse, 5, 4),
            default => null,
        };
    }

    public function municipalityCode(): ?string
    {
        if ($this->jurisdictionCode() === '99') {
            return null;
        }
        $coarse = $this->coarseAddress();

        return match (strlen($coarse)) {
            8, 12 => substr($coarse, -3),
            default => null,
        };
    }

    public function fineAddress(): ?string
    {
        $parts = explode('-', $this->value());

        return count($parts) === 3 ? $parts[1] : null;
    }

    public function checkDigits(): string
    {
        return substr($this->value(), -2);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('LeitwegId has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] LeitwegIdFormat $format = LeitwegIdFormat::Raw): string
    {
        return match ($format) {
            LeitwegIdFormat::Raw => $this->value(),
            LeitwegIdFormat::Masked => Mask::window($this->value()),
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
