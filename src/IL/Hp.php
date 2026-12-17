<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\IL;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Luhn;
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
 * Israeli company registration number (docs/reference/il.md#il-hp-provenance).
 *
 * @see https://www.sii.org.il/media/oslafu12/si-4186.pdf
 */
#[NumberType(iso: Iso::IL, kind: Kind::Company, name: 'Israeli company registration number', localName: 'מספר חברה', abbreviation: 'ח״פ', additionalKinds: [Kind::Tax], id: 'il.hp')]
final readonly class Hp implements SemanticExtractor, Detectable, Fakeable, BranchCorroborated, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidHpException::inputTooLarge($value);
        }
        if (ctype_digit($value)) {
            if (strlen($value) !== 9) {
                throw InvalidHpException::invalidLength($value);
            }
            $canonical = $value;
        } elseif (preg_match('/\A[0-9]{2}-[0-9]{6}-[0-9]\z/D', $value) === 1) {
            $canonical = str_replace('-', '', $value);
        } else {
            throw InvalidHpException::invalidFormat($value);
        }
        if (preg_match('/\A(?:5[126]|591)/D', $canonical) !== 1) {
            throw InvalidHpException::invalidComponent($value);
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
        } catch (InvalidHpException) {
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
        } catch (InvalidHpException $exception) {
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
        // A corporate record in the registrar's published file fails the SI 4186 control.
        return Luhn::isValid($this->value()) ? self::corroboration() : [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $body = sprintf('%d%06d', $rng->nextInt(51, 52), $rng->nextInt(0, 999_999));

        return new static($body.Luhn::checkDigit($body));
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('ח״פ has no canonical text.');
        }

        return $value;
    }

    /** Longest documented company prefix, including the 560 subclass of 56. */
    public function getSeriesCode(): string
    {
        $prefix = substr($this->value(), 0, 3);

        return match ($prefix) {
            '560', '591' => $prefix,
            default => substr($prefix, 0, 2),
        };
    }

    /** As supplied, even where checksum corroboration is absent. */
    public function getCheckDigit(): string
    {
        return $this->value()[8];
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] HpFormat $format = HpFormat::Raw): string
    {
        return match ($format) {
            HpFormat::Raw => $this->value(),
            HpFormat::Masked => Mask::window($this->value()),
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
