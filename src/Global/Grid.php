<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** IFPI Global Release Identifier, version 2.2 (docs/reference/publications-and-products.md#global-grid-provenance). */
#[GlobalNumberType(kind: Kind::Object, name: 'Global Release Identifier', abbreviation: 'GRid', id: 'global.grid')]
final readonly class Grid implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidGridException::inputTooLarge($value);
        }
        $code = strtoupper($value);
        if (str_starts_with($code, 'GRID:')) {
            $code = substr($code, 5);
        }
        if (str_contains($code, '-')) {
            if (preg_match('/\A[A-Z0-9]{2}-[A-Z0-9]{5}-[A-Z0-9]{10}-[A-Z0-9]\z/D', $code) !== 1) {
                throw InvalidGridException::invalidFormat($value);
            }
            $code = str_replace('-', '', $code);
        } elseif (preg_match('/\A[A-Z0-9]+\z/D', $code) !== 1) {
            throw InvalidGridException::invalidFormat($value);
        }
        if (strlen($code) !== 18) {
            throw InvalidGridException::invalidLength($value);
        }
        if (! str_starts_with($code, 'A1')) {
            throw InvalidGridException::invalidComponent($value);
        }

        // IFPI §5.5, ISO 7064 MOD 37,36. Check the complete word including its control.
        if (self::product($code) !== 2) {
            throw InvalidGridException::invalidChecksum($value);
        }
        $this->value = $code;
    }

    private static function product(#[\SensitiveParameter] string $code): int
    {
        $product = 36;
        foreach (str_split($code) as $character) {
            $sum = ($product + intval($character, 36)) % 36;
            $product = (2 * ($sum === 0 ? 36 : $sum)) % 37;
        }

        return $product;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidGridException) {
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
        } catch (InvalidGridException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> The MOD 37,36 check corroborates the transcription. */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $body = 'A12425G';
        for ($position = 0; $position < 10; $position++) {
            $body .= self::ALPHABET[$rng->nextInt(0, 35)];
        }
        $control = (37 - self::product($body)) % 36;

        return new static($body.self::ALPHABET[$control]);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function issuerCode(): string
    {
        return substr($this->value(), 2, 5);
    }

    public function releaseNumber(): string
    {
        return substr($this->value(), 7, 10);
    }

    public function checkCharacter(): string
    {
        return $this->value()[17];
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] GridFormat $format = GridFormat::Raw): string
    {
        return match ($format) {
            GridFormat::Raw => $this->value,
            GridFormat::Printed => 'GRID:'.substr($this->value, 0, 2).'-'.substr($this->value, 2, 5).'-'.substr($this->value, 7, 10).'-'.$this->value[17],
            GridFormat::Masked => Mask::window($this->value),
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
