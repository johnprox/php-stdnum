<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SG;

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
 * Three UEN representations with an opaque final check letter.
 * [UNSOURCED:sg-uen-check-letter] The control alphabet is structural; issuance and check-letter calculation remain unverified.
 * Sources and open allocation boundaries: docs/reference/sg.md#sg-uen-provenance.
 *
 * @link https://onemotoring.lta.gov.sg/content/dam/onemotoring/pdf/Circulars%20to%20ESAs/2020/VRL_02_2020.pdf
 */
#[NumberType(iso: Iso::SG, kind: Kind::Company, name: 'Singapore Unique Entity Number', localName: 'Unique Entity Number', abbreviation: 'UEN', additionalKinds: [Kind::Tax], id: 'sg.uen')]
final readonly class Uen implements Detectable, Fakeable, SemanticExtractor, SensitiveIdentifier, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidUenException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidUenException::invalidFormat($value);
        }
        $length = strlen($value);
        if ($length !== 9 && $length !== 10) {
            throw InvalidUenException::invalidLength($value);
        }
        if (preg_match('/\A(?:[0-9]{8,9}|[RST][0-9]{2}[A-Z][A-Z0-9][0-9]{4})[A-Z]\z/D', $value) !== 1) {
            throw InvalidUenException::invalidFormat($value);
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
        } catch (InvalidUenException) {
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
        } catch (InvalidUenException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [];
    }

    /** ACRA business registration form with an opaque final letter. */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        $rng = Fake::rng($seed);

        return new static(sprintf('%08d', $rng->nextInt(0, 99_999_999)).'ABCDEFGHIJKLMNOPQRSTUVWXYZ'[$rng->nextInt(0, 25)]);
    }

    public function getVariant(): UenVariant
    {
        $value = $this->value();
        if (strlen($value) === 9) {
            return UenVariant::Business;
        }

        return ctype_digit($value[0]) ? UenVariant::LocalCompany : UenVariant::OtherEntity;
    }

    /** Four issue-year digits, including the century expansion from VRL/02/2020 note 3. */
    public function getIssueYearDigits(): ?string
    {
        $value = $this->value();

        return match ($this->getVariant()) {
            UenVariant::Business => null,
            UenVariant::LocalCompany => substr($value, 0, 4),
            UenVariant::OtherEntity => match ($value[0]) {
                'R' => '18',
                'S' => '19',
                default => '20', // T is the only remaining prefix.
            }.substr($value, 1, 2),
        };
    }

    public function getEntityTypeCode(): ?string
    {
        return $this->getVariant() === UenVariant::OtherEntity ? substr($this->value(), 3, 2) : null;
    }

    public function getControlLetter(): string
    {
        return $this->value()[-1];
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Uen has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] UenFormat $format = UenFormat::Raw): string
    {
        return match ($format) {
            UenFormat::Raw => $this->value(),
            UenFormat::Masked => Mask::window($this->value()),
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
