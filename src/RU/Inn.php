<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RU;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\BranchFaceted;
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
 * Russian taxpayer identification number (docs/reference/ru.md#ru-inn-provenance).
 *
 * @see https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/russia-tin.pdf
 */
#[NumberType(iso: Iso::RU, kind: Kind::Tax, name: 'Russian taxpayer identification number', localName: 'Идентификационный номер налогоплательщика', abbreviation: 'INN', additionalKinds: [Kind::Company, Kind::Person], id: 'ru.inn')]
final readonly class Inn implements Detectable, Fakeable, BranchFaceted, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidInnException::inputTooLarge($value);
        }
        if (! ctype_digit($value)) {
            throw InvalidInnException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length === 10) {
            if (self::organisationControl($value) !== (int) $value[9]) {
                throw InvalidInnException::invalidChecksum($value);
            }
        } elseif ($length === 12) {
            if (Weighted::sum($value, [7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10 !== (int) $value[10]
                || Weighted::sum($value, [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10 !== (int) $value[11]) {
                throw InvalidInnException::invalidChecksum($value);
            }
        } else {
            throw InvalidInnException::invalidLength($value);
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
        } catch (InvalidInnException) {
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
        } catch (InvalidInnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** @return list<Kind> */
    public function kinds(): array
    {
        return [Kind::Tax, strlen($this->value()) === 10 ? Kind::Company : Kind::Person];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = sprintf('7702%05d', Fake::rng($seed)->nextInt(0, 99_999));

        return new static($body.self::organisationControl($body));
    }

    private static function organisationControl(#[\SensitiveParameter] string $digits): int
    {
        return Weighted::sum($digits, [2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10;
    }

    public function getAdministrativeCode(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function getTaxpayerCode(): string
    {
        $value = $this->value();

        return substr($value, 4, strlen($value) === 10 ? 5 : 6);
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Inn has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] InnFormat $format = InnFormat::Raw): string
    {
        return match ($format) {
            InnFormat::Raw => $this->value(),
            InnFormat::Masked => Mask::window($this->value()),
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
