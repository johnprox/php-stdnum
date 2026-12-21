<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DE;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Six-character uppercase WKN syntax, preserving numeric historical forms.
 * Parsing checks neither allocation nor instrument identity. A WKN can
 * refer to a security with a foreign ISIN. Only use Isin::fromWkn() when
 * the German DE000 assignment profile is independently known.
 * [UNSOURCED:de-wkn-allocation-unchecked] records the broader lexical acceptance.
 * Sources, rules and limitations: docs/reference/de.md#de-wkn-provenance.
 *
 * @link https://www.wmdatenservice.com/en/wkn-isin/ WM Datenservice
 * @link https://www.wmdatenservice.com/wp-content/uploads/2022/10/Vergaberegeln_WKN.pdf WKN allocation rules
 */
#[NumberType(iso: Iso::DE, kind: Kind::Security, name: 'Wertpapierkennnummer', abbreviation: 'WKN')]
final readonly class Wkn implements Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidWknException::inputTooLarge($value);
            }
            if (preg_match('/\A[0-9A-HJ-NP-Z]+\z/D', $value) !== 1) {
                throw InvalidWknException::invalidFormat($value);
            }
            if (strlen($value) !== 6) {
                throw InvalidWknException::invalidLength($value);
            }
            $this->value = $value;
        } catch (InvalidWknException $exception) {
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
        } catch (InvalidWknException) {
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
        } catch (InvalidWknException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Syntax alone supplies no independent detection corroboration. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Synthetic numeric-leading subset; now is accepted and ignored. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $alphabet = '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $value = (string) $rng->nextInt(0, 9);
        for ($position = 0; $position < 5; $position++) {
            $value .= $alphabet[$rng->nextInt(0, 33)];
        }

        return new static($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] WknFormat $format = WknFormat::Raw): string
    {
        return match ($format) {
            WknFormat::Raw => $this->value,
            WknFormat::Masked => Mask::window($this->value),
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
