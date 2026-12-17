<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AT;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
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
 * Austrian tax account number (docs/reference/at.md#at-tin-provenance).
 *
 * @see https://www.bmf.gv.at/themen/steuern/fristen-verfahren/steuerzahlungen.html
 */
#[NumberType(iso: Iso::AT, kind: Kind::Tax, name: 'Austrian tax account number', localName: 'Steuernummer', abbreviation: 'StNr', additionalKinds: [Kind::Company, Kind::Person], id: 'at.tin')]
final readonly class Tin implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidTinException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 9) {
                throw InvalidTinException::invalidLength($value);
            }
            $canonical = $value;
        } elseif (preg_match('~\A[0-9]{2}[ -][0-9]{3}/[0-9]{4}\z~D', $value) === 1) {
            $canonical = str_replace(['-', ' ', '/'], '', $value);
        } else {
            throw InvalidTinException::invalidFormat($value);
        }
        if (! Luhn::isValid($canonical)) {
            throw InvalidTinException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($canonical);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidTinException) {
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
        } catch (InvalidTinException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $body = sprintf('93%06d', Fake::rng($seed)->nextInt(0, 899_999));

        return new static($body.Luhn::checkDigit($body));
    }

    public function getTaxOfficeCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function getSerialNumber(): string
    {
        return substr($this->value(), 2, 6);
    }

    public function getCheckDigit(): string
    {
        return $this->value()[8];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('StNr has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] TinFormat $format = TinFormat::Raw): string
    {
        return match ($format) {
            TinFormat::Raw => $this->value(),
            TinFormat::Masked => Mask::window($this->value()),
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
