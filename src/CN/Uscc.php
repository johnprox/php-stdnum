<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CN;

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
 * GB 32100 entity field, embedded organization-code control and outer base-31 control.
 * [UNSOURCED:cn-uscc-allocation] Issuer/category pairs, area history and subject allocation are not verified.
 * Sources and open allocation boundaries: docs/reference/cn.md#cn-uscc-provenance.
 *
 * @link https://openstd.samr.gov.cn/bzgk/std/newGbInfo?hcno=24691C25985C1073D3A7C85629378AC0
 */
#[NumberType(iso: Iso::CN, kind: Kind::Company, name: 'Unified Social Credit Code', localName: '统一社会信用代码', abbreviation: 'USCC', additionalKinds: [Kind::Tax], id: 'cn.uscc')]
final readonly class Uscc implements Detectable, SemanticExtractor, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const ALPHABET = '0123456789ABCDEFGHJKLMNPQRTUWXY';

    private const ORGANIZATION_WEIGHTS = [3, 7, 9, 10, 5, 8, 4, 2];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidUsccException::inputTooLarge($value);
        }
        if (preg_match('/\A[0-9A-HJ-NPQRTUWXY]+\z/D', $value) !== 1) {
            throw InvalidUsccException::invalidFormat($value);
        }
        if (strlen($value) !== 18) {
            throw InvalidUsccException::invalidLength($value);
        }
        if (! ctype_digit(substr($value, 2, 6))) {
            throw InvalidUsccException::invalidFormat($value);
        }
        if (self::organizationCheck(substr($value, 8, 8)) !== $value[16] || self::creditCheck(substr($value, 0, 17)) !== $value[17]) {
            throw InvalidUsccException::invalidChecksum($value);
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
        } catch (InvalidUsccException) {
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
        } catch (InvalidUsccException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    /** Synthetic enterprise branch; regional and organizational allocation are not inferred. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $body = '';
        for ($i = 0; $i < 8; $i++) {
            $body .= (string) $rng->nextInt(0, 9);
        }
        $credit = '91350100'.$body.self::organizationCheck($body);

        return new static($credit.self::creditCheck($credit));
    }

    private static function organizationCheck(#[\SensitiveParameter] string $body): string
    {
        $sum = 0;
        foreach (self::ORGANIZATION_WEIGHTS as $position => $weight) {
            $sum += intval(substr($body, $position, 1), 36) * $weight;
        }

        $digit = (11 - $sum % 11) % 11;

        return $digit === 10 ? 'X' : (string) $digit;
    }

    private static function creditCheck(#[\SensitiveParameter] string $body): string
    {
        $sum = 0;
        // Reading right to left applies successive powers of three to the original positions.
        foreach (str_split(strrev($body)) as $symbol) {
            $sum = 3 * $sum + (int) strpos(self::ALPHABET, $symbol);
        }

        return substr(self::ALPHABET, (31 - $sum % 31) % 31, 1);
    }

    public function registrationDepartmentCode(): string
    {
        return $this->value()[0];
    }

    public function categoryCode(): string
    {
        return $this->value()[1];
    }

    public function registrationAreaCode(): string
    {
        return substr($this->value(), 2, 6);
    }

    public function organizationCode(): string
    {
        return substr($this->value(), 8, 9);
    }

    public function checkCharacter(): string
    {
        return $this->value()[17];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Uscc has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] UsccFormat $format = UsccFormat::Raw): string
    {
        return match ($format) {
            UsccFormat::Raw => $this->value(),
            UsccFormat::Masked => Mask::window($this->value()),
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
