<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

use DateTimeImmutable;
use JsonSerializable;
use LogicException;
use SensitiveParameterValue;
use Stdnum\Algorithm\Iso7064Mod97_10;
use Stdnum\Attribute\GlobalNumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\SensitiveIdentifier;
use Stdnum\Kind;
use Stdnum\Support\Fake;
use Stdnum\Support\InputBound;
use Stdnum\Support\Mask;
use Stdnum\Support\SerializesIdentifier;
use Stringable;

/** EPC SDD creditor scheme identification (AT-E005). See global.sepa_creditor_identifier. */
#[GlobalNumberType(kind: Kind::Bank, name: 'SEPA Direct Debit Creditor Identifier', abbreviation: 'SEPA CI', id: 'global.sepa_creditor_identifier')]
final readonly class SepaCreditorIdentifier implements SemanticExtractor, Detectable, SensitiveIdentifier, Fakeable, Formattable, JsonSerializable, Stringable
{
    use SerializesIdentifier;

    /** EPC409-09 v8 jurisdictions including their separately coded territories. */
    private const array COUNTRIES = [
        'AD', 'AL', 'AT', 'AX', 'BE', 'BG', 'BL', 'CH', 'CY', 'CZ', 'DE', 'DK', 'EE', 'ES', 'FI',
        'FR', 'GB', 'GF', 'GG', 'GI', 'GP', 'GR', 'HR', 'HU', 'IE', 'IM', 'IS', 'IT', 'JE', 'LI',
        'LT', 'LU', 'LV', 'MC', 'MD', 'ME', 'MF', 'MK', 'MQ', 'MT', 'NL', 'NO', 'PL', 'PM', 'PT',
        'RE', 'RO', 'RS', 'SE', 'SI', 'SK', 'SM', 'VA', 'YT',
    ];

    private SensitiveParameterValue $number;

    public function __construct(#[\SensitiveParameter] string $value)
    {
        if (InputBound::exceeds($value)) {
            throw InvalidSepaCreditorIdentifierException::inputTooLarge($value);
        }
        $compact = strtoupper(str_replace(' ', '', $value));
        if (preg_match("~\\A[A-Z]{2}[0-9]{2}[A-Z0-9/?:().,'+\\-]*\\z~D", $compact) !== 1
            || str_contains($compact, '//') || str_ends_with($compact, '/')) {
            throw InvalidSepaCreditorIdentifierException::invalidFormat($value);
        }
        if (strlen($compact) < 8 || strlen($compact) > 35) {
            throw InvalidSepaCreditorIdentifierException::invalidLength($value);
        }
        $country = substr($compact, 0, 2);
        $business = substr($compact, 4, 3);
        $national = substr($compact, 7);
        if (! in_array($country, self::COUNTRIES, true)
            || ($country === 'DE' && ! ctype_alnum($business))
            || ! self::nationalFormat($country, $national)) {
            throw InvalidSepaCreditorIdentifierException::invalidComponent($value);
        }
        // Punctuation in the national identifier stays in canonical text.
        // Neither that punctuation nor the business code contributes to the check.
        $payload = preg_replace('/[^A-Z0-9]/', '', $national).$country;
        if (Iso7064Mod97_10::checkDigits($payload) !== substr($compact, 2, 2)) {
            throw InvalidSepaCreditorIdentifierException::invalidChecksum($value);
        }
        $this->number = new SensitiveParameterValue($compact);
    }

    /** EPC262-08 §8. Other communities use just the scheme-level checks. */
    private static function nationalFormat(#[\SensitiveParameter] string $country, #[\SensitiveParameter] string $national): bool
    {
        $pattern = match ($country) {
            'AT' => '0[0-9]{10}',
            'BE' => '(?:[0-9]{10}|[0-9]{3}D[0-9]{1,9})',
            'CH', 'DE', 'HR', 'LI' => '[0-9]{11}',
            'CY' => '[A-Z0-9]{4}',
            'CZ' => '[1-9][0-9]{4}',
            'DK' => '[A-Z0-9]{4}[0-9]{8}',
            'EE' => '[A-Z]{2}[0-9]{11}',
            'ES' => '[A-Z0-9]{9}',
            'FR', 'MC' => '[A-Z0-9]{6}',
            'GB' => 'SDD[A-Z0-9]{4}[0-9]{6}[A-Z0-9]{0,15}',
            'GR' => '[0-9]{5}',
            'HU' => '[AE][0-9]{8}',
            'IE', 'PT' => '[0-9]{6}',
            'IT', 'SM' => '[A-Z0-9]{16}',
            'LT' => '[0-9P][0-9]{8}',
            'LU' => '0[A-Z0-9]{18}',
            'LV' => '[A-Z0-9]{11}',
            'MT' => '[0-9]{9}[A-Z]',
            'NL' => '[0-9]{12}',
            'NO' => '[0-9]{9}',
            'SE' => '[0-9]{10}',
            'SI' => '[0-9]{8}',
            'SK' => '7[0-9]{10}',
            default => null,
        };

        return $pattern === null || preg_match('/\A'.$pattern.'\z/D', $national) === 1;
    }

    public static function parse(#[\SensitiveParameter] string $value): self
    {
        return new self($value);
    }

    public static function tryParse(#[\SensitiveParameter] string $value): ?self
    {
        try {
            return new self($value);
        } catch (InvalidSepaCreditorIdentifierException) {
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
        } catch (InvalidSepaCreditorIdentifierException $exception) {
            return $exception->reason;
        }
    }

    /** @return list<Corroboration> */
    public static function corroboration(): array
    {
        return [Corroboration::Checksum];
    }

    public static function fake(
        #[\SensitiveParameter] ?int $seed = null,
        #[\SensitiveParameter] ?DateTimeImmutable $now = null,
    ): static {
        // Only the business code varies on the Bundesbank's designated test CI.
        $business = sprintf('%03d', Fake::rng($seed)->nextInt(0, 999));

        return new static('DE98'.$business.'09999999999');
    }

    public function value(): string
    {
        $value = $this->number->getValue();
        if (! is_string($value)) {
            throw new LogicException('SepaCreditorIdentifier has no canonical text.');
        }

        return $value;
    }

    public function countryCode(): string
    {
        return substr($this->value(), 0, 2);
    }

    public function checkDigits(): string
    {
        return substr($this->value(), 2, 2);
    }

    /** EPC262-08 §§3–4. ZZZ means unused. The business code lies outside the creditor identity. */
    public function businessCode(): ?string
    {
        $code = substr($this->value(), 4, 3);

        return $code === 'ZZZ' ? null : $code;
    }

    /** National component in canonical spelling, including any punctuation. */
    public function nationalIdentifier(): string
    {
        return substr($this->value(), 7);
    }

    public function compact(): string
    {
        return $this->value();
    }

    public function format(#[\SensitiveParameter] SepaCreditorIdentifierFormat $format = SepaCreditorIdentifierFormat::Raw): string
    {
        return match ($format) {
            SepaCreditorIdentifierFormat::Raw => $this->value(),
            SepaCreditorIdentifierFormat::Masked => Mask::window($this->value()),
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
