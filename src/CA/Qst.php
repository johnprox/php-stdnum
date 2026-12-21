<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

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
 * Québec sales tax registration number, including specified suppliers and SLFIs (docs/reference/ca.md#ca-qst-provenance).
 *
 * [CORROBORATED:ca-qst-nr-width] The issuer’s specified-system roster prints NR plus eight digits.
 *
 * @see https://www.revenuquebec.ca/en/online-services/tools/application-programming-interface-api-used-to-validate-a-qst-registration-number/
 */
#[NumberType(iso: Iso::CA, kind: Kind::Vat, name: 'Québec sales tax registration number', localName: 'Numéro d’inscription au fichier de la TVQ', abbreviation: 'QST', additionalKinds: [Kind::Tax], id: 'ca.qst')]
final readonly class Qst implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidQstException::inputTooLarge($value);
        }
        // The bare SLFI field, specified-system NR account and general-system
        // account have distinct representations. Only the general system uses TQ.
        if (ctype_digit($value)) {
            if (strlen($value) !== 9) {
                throw InvalidQstException::invalidLength($value);
            }
        } else {
            $pattern = str_starts_with($value, 'NR')
                ? '/\ANR(?:[0-9]{8}| [0-9]{4} [0-9]{4})\z/D'
                : '/\A(?:[0-9]{10}TQ[0-9]{4}|[0-9]{2} [0-9]{4} [0-9]{4}(?: |\r?\n)TQ[0-9]{4})\z/D';
            if (preg_match($pattern, $value) !== 1) {
                if (preg_match('/\A(?:[0-9]+TQ[0-9]+|NR[0-9]+)\z/D', $value) === 1) {
                    throw InvalidQstException::invalidLength($value);
                }
                throw InvalidQstException::invalidFormat($value);
            }
        }
        $this->number = new SensitiveParameterValue(str_replace([' ', "\r", "\n"], '', $value));
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidQstException) {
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
        } catch (InvalidQstException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);

        return new static(sprintf('%05d%05dTQ0001', $rng->nextInt(0, 99_999), $rng->nextInt(0, 99_999)));
    }

    public function variant(): QstVariant
    {
        return match (strlen($this->value())) {
            9 => QstVariant::NineDigit,
            10 => QstVariant::Specified,
            default => QstVariant::General,
        };
    }

    public function accountSuffix(): ?string
    {
        return $this->variant() === QstVariant::General ? substr($this->value(), -4) : null;
    }

    /** Only the nine-digit SLFI layout shares the federal business number. */
    public function toBusinessNumber(): ?BusinessNumber
    {
        return $this->variant() === QstVariant::NineDigit ? new BusinessNumber($this->value()) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('QST has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] QstFormat $format = QstFormat::Raw): string
    {
        return match ($format) {
            QstFormat::Raw => $this->value(),
            QstFormat::Masked => Mask::window($this->value()),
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
