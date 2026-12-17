<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\PY;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchCorroborated;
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
 * Paraguayan taxpayer registration number (docs/reference/py.md#py-ruc-provenance).
 *
 * @see https://www.dnit.gov.py/en/web/portal-institucional/w/rg-133/23
 */
#[NumberType(iso: Iso::PY, kind: Kind::Tax, name: 'Paraguayan taxpayer registration number', localName: 'Registro Único de Contribuyentes', abbreviation: 'RUC', additionalKinds: [Kind::Company, Kind::Person], id: 'py.ruc')]
final readonly class Ruc implements SemanticExtractor, Detectable, Fakeable, BranchCorroborated, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    private bool $verified;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidRucException::inputTooLarge($value);
        }
        if (preg_match('/\A([0-9]+[A-D]?)(?:-([0-9]))?\z/D', $value, $parts) !== 1) {
            throw InvalidRucException::invalidFormat($value);
        }
        $body = $parts[1];
        if (strlen($body) < 3 || strlen($body) > 8) {
            throw InvalidRucException::invalidLength($value);
        }
        $this->verified = match ($parts[2] ?? null) {
            null => false,
            self::verifier($body) => true,
            default => throw InvalidRucException::invalidChecksum($value),
        };
        $this->number = new SensitiveParameterValue($body);
    }

    private static function verifier(#[\SensitiveParameter] string $body): string
    {
        $digits = ctype_digit($body) ? $body : substr($body, 0, -1).ord($body[-1]);
        $sum = Weighted::sum(str_pad($digits, 9, '0', STR_PAD_LEFT), [10, 9, 8, 7, 6, 5, 4, 3, 2]);
        $remainder = $sum % 11;

        return $remainder < 2 ? '0' : (string) (11 - $remainder);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidRucException) {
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
        } catch (InvalidRucException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** @return list<Corroboration> */
    public function corroborations(): array
    {
        return $this->verified ? self::corroboration() : [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = (string) Fake::rng($seed)->nextInt(80_000_000, 89_999_999);

        return new static($body.'-'.self::verifier($body));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('RUC has no canonical text.');
        }

        return $value;
    }

    public function getNumericPart(): string
    {
        $body = $this->value();

        return ctype_digit($body[-1]) ? $body : substr($body, 0, -1);
    }

    public function getSuffixLetter(): ?string
    {
        $last = $this->value()[-1];

        return ctype_digit($last) ? null : $last;
    }

    /** Only the separately supplied and validated DV. */
    public function getCheckDigit(): ?string
    {
        return $this->verified ? self::verifier($this->value()) : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] RucFormat $format = RucFormat::Raw): string
    {
        return match ($format) {
            RucFormat::Separated => $this->value().'-'.self::verifier($this->value()),
            RucFormat::Raw => $this->value(),
            RucFormat::Masked => Mask::window($this->value()),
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

    /** Include the control digit when the input supplied one.
     *
     * @return array{value: string}
     */
    public function __serialize(): array
    {
        return ['value' => $this->verified ? $this->format(RucFormat::Separated) : $this->compact()];
    }
}
