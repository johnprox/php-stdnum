<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\AD;

use DateTimeImmutable;
use InvalidArgumentException;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Andorran passport numbers in the qualified historical and current ordinary lexical representations only.
 * The ordinary numbering representation is sourced; complete generation and allocation coverage is partial.
 * [UNSOURCED:ad-passport-allocation-history] Broad lexical acceptance does not qualify allocation, exceptional classes or complete historical numbering.
 * FORMAT_ONLY: no issuance, identity, authenticity, status or travel-eligibility claim.
 * Sources, rules and limitations: docs/reference/ad.md#ad-passport-provenance.
 *
 * @link https://www.portaljuridicandorra.ad/R20160309B Historical ordinary seven/eight digit numbering
 * @link https://www.portaljuridicandorra.ad/R20170111A Ordinary uppercase O plus seven digits
 * @link https://bopadocuments.blob.core.windows.net/bopa-documents/035010/pdf/GR20230119_12_07_20.pdf Decree28/2023 Article5(8) ordinary PP plus seven digits
 */
#[NumberType(iso: Iso::AD, kind: Kind::Document, name: 'Andorran passport number (qualified historical and current ordinary lexical representations)', abbreviation: 'Passport', additionalKinds: [Kind::Person], id: 'ad.passport')]
final readonly class Passport implements Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidPassportException::inputTooLarge($value);
        }
        if (preg_match('/\A[A-Z0-9]+\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
        }
        if (! in_array(strlen($value), [7, 8, 9], true)) {
            throw InvalidPassportException::invalidLength($value);
        }
        if (preg_match('/\A(?:[0-9]{7,8}|O[0-9]{7}|PP[0-9]{7})\z/D', $value) !== 1) {
            throw InvalidPassportException::invalidFormat($value);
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
        } catch (InvalidPassportException) {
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
        } catch (InvalidPassportException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> Format only; ICAO controls are separate. */
    public static function corroboration(): array
    {
        return [];
    }

    /** Synthetic qualified lexical subset; no allocation or control guarantee. */
    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        $rng = Fake::rng($seed);
        $value = 'PP';
        for ($position = 0; $position < 7; $position++) {
            $value .= $rng->nextInt(0, 9);
        }

        return new static($value);
    }

    /** Explicit sensitive disclosure, without a document-class or status inference. */
    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('Andorran passport number has no canonical text.');
        }

        return $value;
    }

    public function compact(): string
    {
        return $this->value();
    }

    /** Reconstruct the March 2016 renewal or duplicate layout from a padded initial number. */
    public function to2016RenewalCandidate(#[\SensitiveParameter] string $suffix): ?self
    {
        if (preg_match('/\A[0-9]{2}\z/D', $suffix) !== 1) {
            throw new InvalidArgumentException('An Andorran 2016 renewal suffix requires exactly two ASCII digits.');
        }
        $value = $this->value();

        return preg_match('/\A0[0-9]{6}\z/D', $value) === 1 ? new self(substr($value, 1).$suffix) : null;
    }

    /** Discard both variable digits of a March 2016 renewal or duplicate. */
    public function to2016InitialCandidate(): ?self
    {
        $value = $this->value();

        return preg_match('/\A[0-9]{8}\z/D', $value) === 1 ? new self('0'.substr($value, 0, 6)) : null;
    }

    public function format(#[\SensitiveParameter] PassportFormat $format = PassportFormat::Raw): string
    {
        return match ($format) {
            PassportFormat::Raw => $this->value(),
            PassportFormat::Masked => Mask::window($this->value()),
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
