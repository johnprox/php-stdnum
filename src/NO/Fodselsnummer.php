<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NO;

use DateTimeImmutable;
use JsonSerializable;
use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\NO\Internal\PersonalNumberChecksum;
use Stdnum\NO\Internal\PersonalNumberComponents;
use Stdnum\NO\Internal\PersonalNumberFaker;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/**
 * Norwegian national identity number: exactly eleven ASCII digits, retained unchanged.
 *
 * Default validation supports the historical and documented 2032 equations.
 * Legacy selects only the historical checksum; neither policy proves issuance.
 * There is no assignment-date inference or clock-dependent validation verdict.
 * The numeric date component can be administrative; no holder demographics,
 * birth century, residence, citizenship or register status are derived.
 * D-numbers are a separate type; their raised-day form is refused here.
 * Synthetic-register month+80 encoding is outside this ordinary number domain.
 *
 * Rules, source versions and limitations: docs/reference/no.md#no-fodselsnummer-provenance
 *
 * @link https://www.skatteetaten.no/person/folkeregister/identitetsnummer-og-elektronisk-id/fodselsnummer/ Issuer identity, components and administrative context
 * @link https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/nytt-fodselsnummer-fra-2032/ Historical and new equations; assignment-date applicability
 * @link https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/utvidelse-av-d-nummerserien/ D-series extension, distinct from checksum policy
 * @link https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/test-for-konsumenter/ Explicit synthetic-register encoding
 */
#[NumberType(
    iso: Iso::NO,
    kind: Kind::Person,
    name: 'Norwegian national identity number (structure only)',
    localName: 'fødselsnummer',
    additionalKinds: [Kind::Tax],
    id: 'no.fodselsnummer',
)]
final readonly class Fodselsnummer implements SemanticExtractor, Detectable, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    public string $value;

    public function __construct(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] PersonalChecksumPolicy $checksumPolicy = PersonalChecksumPolicy::Structural,
    ) {
        try {
            if (InputBound::exceeds($value)) {
                throw InvalidFodselsnummerException::inputTooLarge($value);
            }
            if (preg_match('/\A[0-9]+\z/D', $value) !== 1) {
                throw InvalidFodselsnummerException::invalidFormat($value);
            }
            if (strlen($value) !== 11) {
                throw InvalidFodselsnummerException::invalidLength($value);
            }
            if (! PersonalNumberComponents::isValid($value, false)) {
                throw InvalidFodselsnummerException::invalidComponent($value);
            }
            if (! PersonalNumberChecksum::isValid($value, $checksumPolicy)) {
                throw InvalidFodselsnummerException::invalidChecksum($value);
            }

            $this->value = $value;
        } catch (InvalidFodselsnummerException $exception) {
            throw $exception->forInput($value);
        }
    }

    public static function parse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] PersonalChecksumPolicy $checksumPolicy = PersonalChecksumPolicy::Structural,
    ): self {
        return new self($value, $checksumPolicy);
    }

    public static function tryParse(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] PersonalChecksumPolicy $checksumPolicy = PersonalChecksumPolicy::Structural,
    ): ?self {
        try {
            return new self($value, $checksumPolicy);
        } catch (InvalidFodselsnummerException) {
            return null;
        }
    }

    public static function isValid(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] PersonalChecksumPolicy $checksumPolicy = PersonalChecksumPolicy::Structural,
    ): bool {
        return self::tryParse($value, $checksumPolicy) !== null;
    }

    public static function check(
        #[\SensitiveParameter] string $value,
        #[\SensitiveParameter] PersonalChecksumPolicy $checksumPolicy = PersonalChecksumPolicy::Structural,
    ): ?InvalidReason {
        try {
            new self($value, $checksumPolicy);

            return null;
        } catch (InvalidFodselsnummerException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        // EmbeddedDate means a verified, nonfuture birth date in the detection
        // vocabulary; a numeric calendar projection cannot claim that evidence.
        return [Corroboration::Checksum];
    }

    /**
     * A calendar-shaped component and historical checksum, in bounded work.
     * The clock is ignored. Values can coincide with issued identifiers; no
     * birth date, demographics, issuance, non-issuance or uniqueness is promised.
     */
    public static function fake(#[\SensitiveParameter] ?int $seed = null, #[\SensitiveParameter] ?DateTimeImmutable $now = null): static
    {
        return new static(PersonalNumberFaker::build(Fake::rng($seed), false));
    }

    /** DDMMYY, potentially an administrative substitution. */
    public function dateCode(): string
    {
        return substr($this->value, 0, 6);
    }

    public function value(): string
    {
        return $this->value;
    }

    /** The three supplied digits. Assignment rules can change without a change of width. */
    public function individualNumber(): string
    {
        return substr($this->value(), 6, 3);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 9, 2);
    }

    public function compact(): string
    {
        return $this->value;
    }

    public function format(#[\SensitiveParameter] FodselsnummerFormat $format = FodselsnummerFormat::Raw): string
    {
        return match ($format) {
            FodselsnummerFormat::Raw => $this->value,
            FodselsnummerFormat::Masked => Mask::window($this->value, 1, 9),
        };
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
