<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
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

/** Non-Union OSS, import scheme and intermediary registrations. See eu.oss. */
#[NumberType(iso: Iso::EU, kind: Kind::Tax, name: 'EU special-scheme identification number', abbreviation: 'OSS/IOSS', additionalKinds: [Kind::Vat], id: 'eu.oss')]
final readonly class Oss implements SemanticExtractor, BranchFaceted, Detectable, Fakeable, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private const array MEMBER_STATE_CODES = [
        '040', '056', '100', '191', '196', '203', '208', '233', '246', '250', '276', '300', '348', '372',
        '380', '428', '440', '442', '470', '528', '616', '620', '642', '703', '705', '724', '752',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidOssException::inputTooLarge($value);
        }
        if (preg_match('/\A(?:EU|IM|IN)[0-9]+\z/D', $value) !== 1) {
            throw InvalidOssException::invalidFormat($value);
        }
        $nonUnion = str_starts_with($value, 'EU');
        if (strlen($value) !== ($nonUnion ? 11 : 12)) {
            throw InvalidOssException::invalidLength($value);
        }
        $issuer = substr($value, 2, 3);
        // UK non-Union MOSS through 2020; Northern Ireland's later import scheme.
        if (! in_array($issuer, self::MEMBER_STATE_CODES, true) && $issuer !== ($nonUnion ? '826' : '900')) {
            throw InvalidOssException::invalidComponent($value);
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
        } catch (InvalidOssException) {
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
        } catch (InvalidOssException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::RegionTable];
    }

    /** @return list<Kind> */
    public function kinds(): array
    {
        return str_starts_with($this->value(), 'IN') ? [Kind::Tax] : [Kind::Tax, Kind::Vat];
    }

    /** Austrian non-Union scheme with five serial digits and an opaque verifier. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('EU040%05d%d', $rng->nextInt(0, 99_999), $rng->nextInt(0, 9)));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('OSS identification number has no canonical text.');
        }

        return $value;
    }

    /** EU, IM or IN. */
    public function schemeCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    /** Numeric issuing code, including leading zeroes. */
    public function jurisdictionCode(): string
    {
        return substr($this->value(), 2, 3);
    }

    public function serialNumber(): string
    {
        return substr($this->value(), 5, -1);
    }

    /** Supplied control without arithmetic verification. */
    public function checkDigit(): string
    {
        return $this->value()[-1];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] OssFormat $format = OssFormat::Raw): string
    {
        return match ($format) {
            OssFormat::Raw => $this->value(),
            OssFormat::Masked => Mask::window($this->value()),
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
