<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TR;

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
 * Turkish citizen identity number (docs/reference/tr.md#tr-tckimlik-provenance).
 *
 * @see https://tbmm.gov.tr/Denetim/Yazili-Soru-Onergesi-Detay/f72877be-8e36-037b-e050-007f01005610
 */
#[NumberType(iso: Iso::TR, kind: Kind::Person, name: 'Turkish citizen identity number', localName: 'Türkiye Cumhuriyeti kimlik numarası', abbreviation: 'TCKN', additionalKinds: [Kind::Tax], id: 'tr.tckimlik')]
final readonly class TcKimlik implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTcKimlikException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidTcKimlikException::invalidFormat($value);
        }
        if (strlen($value) !== 11) {
            throw InvalidTcKimlikException::invalidLength($value);
        }
        if ($value[0] === '0') {
            throw InvalidTcKimlikException::invalidComponent($value);
        }
        $last = (int) $value[10];
        if ($last % 2 !== 0 || array_sum(str_split(substr($value, 0, 10))) % 10 !== $last) {
            throw InvalidTcKimlikException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    /** Choose one of five parser endings for a 3-led body, disjoint from the TÜİK illustration. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);
        $body = (string) $rng->nextInt(300_000_000, 399_999_999);
        $sum = array_sum(str_split($body));
        $tenth = ($sum % 2) + 2 * $rng->nextInt(0, 4);

        return new static($body.$tenth.(($sum + $tenth) % 10));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidTcKimlikException) {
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
        } catch (InvalidTcKimlikException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('TcKimlik has no canonical text.');
        }

        return $value;
    }

    public function body(): string
    {
        return substr($this->value(), 0, 9);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 9, 2);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TcKimlikFormat $format = TcKimlikFormat::Raw): string
    {
        return match ($format) {
            TcKimlikFormat::Raw => $this->value(),
            TcKimlikFormat::Masked => Mask::window($this->value()),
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
