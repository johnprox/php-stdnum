<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Weighted;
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

/** Unique pupil number (docs/reference/gb.md#gb-upn-provenance). */
#[NumberType(iso: Iso::GB, kind: Kind::Person, name: 'Unique pupil number', abbreviation: 'UPN', id: 'gb.upn')]
final readonly class Upn implements SemanticExtractor, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidUpnException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Za-z0-9]+\z/D', $value) !== 1) {
            throw InvalidUpnException::invalidFormat($value);
        }
        if (strlen($value) !== 13) {
            throw InvalidUpnException::invalidLength($value);
        }
        if (preg_match('/\A[A-HJ-NP-RT-Z][0-9]{11}[0-9A-HJ-NP-RT-Z]\z/D', $value) !== 1) {
            throw InvalidUpnException::invalidFormat($value);
        }

        if (self::checkLetter(substr($value, 1)) !== $value[0]) {
            throw InvalidUpnException::invalidChecksum($value);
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
        } catch (InvalidUpnException) {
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
        } catch (InvalidUpnException $exception) {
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
        $rng = Fake::rng($seed);
        $body = sprintf('8012000%02d%03d', $rng->nextInt(0, 25), $rng->nextInt(1, 999));

        return new static(self::checkLetter($body).$body);
    }

    private static function checkLetter(#[\SensitiveParameter] string $body): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRTUVWXYZ';
        $terminal = $body[11];
        $lastWeight = ctype_digit($terminal) ? (int) $terminal : (int) strpos($alphabet, $terminal);
        $sum = Weighted::sum($body, [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]);

        return $alphabet[($sum + 13 * $lastWeight) % 23];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Unique pupil number has no canonical text.');
        }

        return $value;
    }

    /** Temporary UPNs have a letter in the last serial position. */
    public function usesTemporarySeries(): bool
    {
        return ! ctype_digit($this->value()[12]);
    }

    public function controlLetter(): string
    {
        return $this->value()[0];
    }

    public function localAuthorityCode(): string
    {
        return substr($this->value(), 1, 3);
    }

    public function establishmentNumber(): string
    {
        return substr($this->value(), 4, 4);
    }

    public function allocationYearDigits(): string
    {
        return substr($this->value(), 8, 2);
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 10, 3);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] UpnFormat $format = UpnFormat::Raw): string
    {
        return match ($format) {
            UpnFormat::Raw => $this->value(),
            UpnFormat::Masked => Mask::window($this->value()),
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
