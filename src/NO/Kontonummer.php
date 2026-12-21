<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NO;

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
use Stdnum\Global\Iban;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Norwegian domestic bank account number.
 *
 * @link https://bits.no/document/standard-for-account-number-in-the-norwegian-banking-community-ver10/
 * @see docs/reference/no.md#no-kontonummer-provenance
 */
#[NumberType(iso: Iso::NO, kind: Kind::Bank, name: 'Norwegian domestic bank account number', localName: 'Kontonummer', id: 'no.kontonummer')]
final readonly class Kontonummer implements SemanticExtractor, BranchCorroborated, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const WEIGHTS = [5, 4, 3, 2, 7, 6, 5, 4, 3, 2, 1];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidKontonummerException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9]{4}\.[0-9]{2}\.[0-9]{5}\z/D', $value) === 1) {
            $value = str_replace('.', '', $value);
        }
        if (! ctype_digit($value)) {
            throw InvalidKontonummerException::invalidFormat($value);
        }
        if (strlen($value) !== 11) {
            throw InvalidKontonummerException::invalidLength($value);
        }
        if (self::usesChecksum($value) && Weighted::sum($value, self::WEIGHTS) % 11 !== 0) {
            throw InvalidKontonummerException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($value);
    }

    private static function usesChecksum(#[\SensitiveParameter] string $value): bool
    {
        return substr($value, 4, 2) !== '00';
    }

    private static function computeCheckDigit(#[\SensitiveParameter] string $body): int
    {
        return (11 - Weighted::sum($body.'0', self::WEIGHTS) % 11) % 11;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidKontonummerException) {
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
        } catch (InvalidKontonummerException $exception) {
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
        return self::usesChecksum($this->value()) ? self::corroboration() : [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $prefix = sprintf('1234%02d', $rng->nextInt(1, 89));
        $individual = $rng->nextInt(0, 9_999);
        $body = $prefix.sprintf('%04d', $individual);
        $control = self::computeCheckDigit($body);
        if ($control === 10) {
            // The final body digit has weight two. One step within 0..9 makes the control representable.
            $individual += $individual % 10 === 9 ? -1 : 1;
            $body = $prefix.sprintf('%04d', $individual);
            $control = self::computeCheckDigit($body);
        }

        return new static($body.$control);
    }

    /** Retain all eleven Norwegian account digits as the BBAN. */
    public function toIban(): Iban
    {
        return Iban::fromBban('NO', $this->value());
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Norwegian domestic bank account number has no canonical text.');
        }

        return $value;
    }

    public function bankRegisterNumber(): string
    {
        return substr($this->value(), 0, 4);
    }

    public function accountSeries(): string
    {
        return substr($this->value(), 4, 2);
    }

    /** Series reservation in the published BBAN layout. */
    public function seriesType(): AccountSeries
    {
        $series = $this->accountSeries();

        return match (true) {
            $series === '00' => AccountSeries::Settlement,
            $series >= '90' => AccountSeries::Internal,
            default => AccountSeries::Ordinary,
        };
    }

    public function individualNumber(): string
    {
        return substr($this->value(), 6, 4);
    }

    /** Supplied final digit in every series, including settlement. */
    public function terminalDigit(): string
    {
        return $this->value()[10];
    }

    /** The ordinary check is inapplicable to the settlement series. */
    public function checkDigit(): ?string
    {
        $value = $this->value();

        return self::usesChecksum($value) ? $value[10] : null;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] KontonummerFormat $format = KontonummerFormat::Raw): string
    {
        return match ($format) {
            KontonummerFormat::Raw => $this->value(),
            KontonummerFormat::Masked => Mask::window($this->value()),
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
