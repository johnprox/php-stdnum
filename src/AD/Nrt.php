<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AD;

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
 * Andorran tax register number (docs/reference/ad.md#ad-nrt-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/andorra-tin.pdf
 */
#[NumberType(iso: Iso::AD, kind: Kind::Tax, name: 'Andorran tax register number', localName: 'Número de registre tributari', abbreviation: 'NRT', additionalKinds: [Kind::Company, Kind::Person, Kind::Vat], id: 'ad.nrt')]
final readonly class Nrt implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNrtException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z][0-9]+[A-Za-z]\z/D', $value) === 1) {
            if (strlen($value) !== 8) {
                throw InvalidNrtException::invalidLength($value);
            }
        } elseif (preg_match('/\A[A-Za-z](?:-[0-9]{6}-| - [0-9]{6} - |-[0-9]{6} –)[A-Za-z]\z/D', $value) !== 1) {
            throw InvalidNrtException::invalidFormat($value);
        }
        $this->number = new SensitiveParameterValue(strtoupper(str_replace(['-', ' ', '–'], '', $value)));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNrtException) {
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
        } catch (InvalidNrtException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** Company profile in the A-700000 series with an opaque terminal letter. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static('A'.$rng->nextInt(700_000, 799_999).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function classCode(): string
    {
        return $this->value()[0];
    }

    public function body(): string
    {
        return substr($this->value(), 1, 6);
    }

    public function controlLetter(): string
    {
        return $this->value()[7];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Andorran tax register number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NrtFormat $format = NrtFormat::Raw): string
    {
        return match ($format) {
            NrtFormat::Raw => $this->value(),
            NrtFormat::Masked => Mask::window($this->value()),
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
