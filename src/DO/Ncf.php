<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\DO;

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

/** Dominican fiscal receipt number (docs/reference/do.md#do-ncf-provenance).
 *
 * @see https://dgii.gov.do/cicloContribuyente/facturacion/comprobantesFiscales/Paginas/tiposComprobantes.aspx
 */
#[NumberType(iso: Iso::DO, kind: Kind::Document, name: 'Dominican fiscal receipt number', localName: 'Número de Comprobante Fiscal', abbreviation: 'NCF', id: 'do.ncf')]
final readonly class Ncf implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidNcfException::inputTooLarge($value);
        }
        $number = strtoupper($value);
        // DGII fiscal printers add eight zeros outside the authorised B sequence.
        if (strlen($number) === 19) {
            if (str_starts_with($number, '00000000B')) {
                $number = substr($number, 8);
            } elseif (str_starts_with($number, 'B') && str_ends_with($number, '00000000')) {
                $number = substr($number, 0, 11);
            }
        }
        if (preg_match('/\A[A-Z][0-9]+\z/D', $number) !== 1) {
            throw InvalidNcfException::invalidFormat($value);
        }
        $length = strlen($number);
        $profile = match (true) {
            $length === 19 => '/\A[A-JP-U][0-9]{8}(?:0[1-4]|1[1-5])(?!0{8}\z)[0-9]{8}\z/D',
            $number[0] === 'B' && $length === 11 => '/\AB(?:0[1-4]|1[1-7])[0-9]{8}\z/D',
            $number[0] === 'E' && $length === 13 => '/\AE(?:3[1-4]|41|4[3-7])[0-9]{10}\z/D',
            default => throw InvalidNcfException::invalidLength($value),
        };
        if (preg_match($profile, $number) !== 1) {
            throw InvalidNcfException::invalidComponent($value);
        }
        $this->number = new SensitiveParameterValue($number);
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidNcfException) {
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
        } catch (InvalidNcfException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** DGII’s B01 ordinary fiscal receipt with a positive serial. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(sprintf('B01%08d', Fake::rng($seed)->nextInt(1, 99_999_999)));
    }

    public function getSeriesCode(): string
    {
        return $this->value()[0];
    }

    public function getReceiptTypeCode(): string
    {
        $value = $this->value();

        return substr($value, strlen($value) === 19 ? 9 : 1, 2);
    }

    public function getSequenceNumber(): string
    {
        $value = $this->value();

        return substr($value, strlen($value) === 13 ? -10 : -8);
    }

    public function getDivisionCode(): ?string
    {
        return $this->historicalField(1, 2);
    }

    public function getIssuePointCode(): ?string
    {
        return $this->historicalField(3, 3);
    }

    public function getPrintAreaCode(): ?string
    {
        return $this->historicalField(6, 3);
    }

    private function historicalField(#[\SensitiveParameter] int $offset, #[\SensitiveParameter] int $width): ?string
    {
        $value = $this->value();

        return strlen($value) === 19 ? substr($value, $offset, $width) : null;
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('NCF has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] NcfFormat $format = NcfFormat::Raw): string
    {
        return match ($format) {
            NcfFormat::Raw => $this->value(),
            NcfFormat::Masked => Mask::window($this->value()),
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
