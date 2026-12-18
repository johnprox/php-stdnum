<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\KR;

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

/**
 * NTS business registration number in compact or printed form with the eGovFrame control.
 * [CORROBORATED:kr-brn-checksum] eGovFrame implements the NTS control; historical allocation is outside the parser.
 * Sources and open allocation boundaries: docs/reference/kr.md#kr-brn-provenance.
 *
 * @link https://www.nts.go.kr/nts/na/ntt/selectNttInfo.do?mi=2448&nttSn=1386
 */
#[NumberType(iso: Iso::KR, kind: Kind::Tax, name: 'Korean business registration number', localName: '사업자등록번호', abbreviation: 'BRN', additionalKinds: [Kind::Company, Kind::Person], id: 'kr.brn')]
final readonly class Brn implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidBrnException::inputTooLarge($value);
        }
        $canonical = $value;
        if (str_contains($value, '-')) {
            if (preg_match('/\A[0-9]{3}-[0-9]{2}-[0-9]{5}\z/D', $value) !== 1) {
                throw InvalidBrnException::invalidFormat($value);
            }
            $canonical = str_replace('-', '', $value);
        }
        if (! ctype_digit($canonical)) {
            throw InvalidBrnException::invalidFormat($value);
        }
        if (strlen($canonical) !== 10) {
            throw InvalidBrnException::invalidLength($value);
        }
        if (self::computeCheckDigit($canonical) !== $canonical[9]) {
            throw InvalidBrnException::invalidChecksum($value);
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
        } catch (InvalidBrnException) {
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
        } catch (InvalidBrnException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Generate only within the NTS corporate head-office domain. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $serial = Fake::rng($seed)->nextInt(1, 9999);
        $body = '10181'.str_pad((string) $serial, 4, '0', STR_PAD_LEFT);

        return new static($body.self::computeCheckDigit($body));
    }

    private static function computeCheckDigit(#[\SensitiveParameter] string $body): string
    {
        $sum = Weighted::sum($body, [1, 3, 7, 1, 3, 7, 1, 3, 5]) + intdiv((int) $body[8] * 5, 10);

        return (string) ((10 - $sum % 10) % 10);
    }

    /** Three supplied digits. No tax office is inferred. */
    public function prefix(): string
    {
        return substr($this->value(), 0, 3);
    }

    public function categoryCode(): string
    {
        return substr($this->value(), 3, 2);
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 5, 4);
    }

    public function checkDigit(): string
    {
        return $this->value()[9];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Brn has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] BrnFormat $format = BrnFormat::Raw): string
    {
        return match ($format) {
            BrnFormat::Raw => $this->value(),
            BrnFormat::Masked => Mask::window($this->value()),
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
