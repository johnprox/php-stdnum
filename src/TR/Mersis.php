<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\TR;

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
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Turkish Central Registry Record System number (docs/reference/tr.md#tr-mersis-provenance).
 *
 * @see https://www.ticaret.gov.tr/ic-ticaret/sikca-sorulan-sorular/ticaret-sicili
 */
#[NumberType(iso: Iso::TR, kind: Kind::Company, name: 'Turkish Central Registry Record System number', localName: 'MERSİS numarası', abbreviation: 'MERSİS', id: 'tr.mersis')]
final readonly class Mersis implements Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidMersisException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidMersisException::invalidFormat($value);
        }
        if (strlen($value) !== 16) {
            throw InvalidMersisException::invalidLength($value);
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
        } catch (InvalidMersisException) {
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
        } catch (InvalidMersisException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** One observed limited-company spelling around the same generated VKN. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return self::fakeForVkn(Vkn::fake(seed: $seed, now: $now));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Mersis has no canonical text.');
        }

        return $value;
    }

    /** Only for an independently established, zero-prefixed corporate record. */
    public function toVknCandidate(): ?Vkn
    {
        $value = $this->value();

        return $value[0] === '0' ? Vkn::tryParse(substr($value, 1, 10)) : null;
    }

    /** Build the corporate profile with all five register-supplied digits. */
    public static function fromVkn(#[\SensitiveParameter] Vkn $vkn, #[\SensitiveParameter] string $suffix): self
    {
        if (preg_match('/\A[0-9]{5}\z/D', $suffix) !== 1) {
            throw new InvalidArgumentException('A corporate MERSİS suffix requires five ASCII digits.');
        }

        return new self('0'.$vkn->value().$suffix);
    }

    /** Only for a known sole proprietor with the Sakarya chamber's documented suffix. */
    public function toTcKimlikCandidate(): ?TcKimlik
    {
        $value = $this->value();

        return substr($value, 11, 3) === '000' ? TcKimlik::tryParse(substr($value, 0, 11)) : null;
    }

    /** Supply all five positions of the sole-proprietor suffix, including the three zeros. */
    public static function fromTcKimlik(#[\SensitiveParameter] TcKimlik $number, #[\SensitiveParameter] string $suffix): self
    {
        if (preg_match('/\A000[0-9]{2}\z/D', $suffix) !== 1) {
            throw new InvalidArgumentException('The sole-proprietor MERSİS suffix requires 000 followed by two ASCII digits.');
        }

        return new self($number->value().$suffix);
    }

    /** Synthetic limited-company fixture. The fixed 00001 suffix does not identify a real register entry. */
    public static function fakeForVkn(#[\SensitiveParameter] Vkn $vkn): self
    {
        return self::fromVkn($vkn, '00001');
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] MersisFormat $format = MersisFormat::Raw): string
    {
        return match ($format) {
            MersisFormat::Raw => $this->value(),
            MersisFormat::Masked => Mask::window($this->value()),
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
