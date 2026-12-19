<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Localization;

use InvalidArgumentException;
use SensitiveParameter;
use Stdnum\Contract\InvalidReason;
use Stdnum\GenericInvalidReason;
use Stdnum\InputRejection;
use Stdnum\MissingResourceException;
use Stdnum\RO\Cnp\Enum\InvalidCnpReason;
use Stdnum\Support\BundledData;
use Stdnum\TravelDocument\Td3\InvalidTd3Reason;

/**
 * Displays an existing failure. Supply trusted, plain-text overrides and escape
 * the result for its final output context. No validation or policy is run here.
 */
final readonly class ValidationMessages
{
    /** Specific CNP component overrides take precedence over the shared neutral slot. */
    private const SLOTS = [
        'invalid_identifier' => 'invalid_identifier',
        'invalid_format' => 'invalid_format',
        'invalid_length' => 'invalid_length',
        'invalid_checksum' => 'invalid_checksum',
        'invalid_component' => 'invalid_component',
        'invalid_date' => 'invalid_date',
        'invalid_gender' => 'invalid_component',
        'invalid_county' => 'invalid_component',
        'defunct_county' => 'invalid_component',
        'invalid_sequence' => 'invalid_component',
        'unsupported_identifier_class' => 'unsupported_identifier_class',
        'input_too_large' => 'input_too_large',
        'requirement_mismatch' => 'requirement_mismatch',
        'requirement_unavailable' => 'requirement_unavailable',
        'cnp.invalid' => 'cnp.invalid',
        'cnp.gender_mismatch' => 'cnp.gender_mismatch',
        'cnp.min_age' => 'cnp.min_age',
        'cnp.max_age' => 'cnp.max_age',
    ];

    private const BOUNDS = ['cnp.min_age' => 'min_age', 'cnp.max_age' => 'max_age'];

    /** @var list<string> */
    private array $locales;

    /** @var array<string, array<string, string>> */
    private array $overrides;

    /** @param array<mixed> $overrides Partial locale → message ID → template maps. */
    public function __construct(#[SensitiveParameter] string $locale, #[SensitiveParameter] array $overrides = [])
    {
        $this->locales = MessageLocales::candidates($locale);
        $catalogues = [];
        foreach ($overrides as $key => $entries) {
            if (!is_string($key) || !is_array($entries)) {
                throw new InvalidArgumentException('Invalid validation message overrides.');
            }
            $name = MessageLocales::normalize($key);
            if (isset($catalogues[$name])) {
                throw new InvalidArgumentException('Invalid validation message overrides.');
            }
            $catalogues[$name] = [];
            foreach ($entries as $id => $text) {
                if (!isset(self::SLOTS[$id]) || !is_string($text) || !self::validTemplate($id, $text)) {
                    throw new InvalidArgumentException('Invalid validation message overrides.');
                }
                // Copy each string so references in caller-owned arrays cannot change the instance.
                $catalogues[$name][$id] = $text;
            }
        }
        $this->overrides = $catalogues;
    }

    /**
     * @param array<mixed> $parameters Only cnp.min_age and cnp.max_age take a
     *     parameter, the matching integer min_age or max_age.
     */
    public function message(#[SensitiveParameter] InvalidReason|string $reason, #[SensitiveParameter] array $parameters = []): string
    {
        $id = self::id($reason);
        $bound = self::BOUNDS[$id] ?? null;
        if ($bound === null) {
            if ($parameters !== []) {
                throw new InvalidArgumentException('Invalid validation message parameters.');
            }

            return $this->template($id);
        }
        if (count($parameters) !== 1 || !is_int($parameters[$bound] ?? null)) {
            throw new InvalidArgumentException('Invalid validation message parameters.');
        }

        return str_replace('{{ '.$bound.' }}', (string) $parameters[$bound], $this->template($id));
    }

    private static function validTemplate(string $id, #[SensitiveParameter] string $text): bool
    {
        $bound = self::BOUNDS[$id] ?? null;
        if ($bound !== null) {
            // Keep the closing brace's word boundary when checking adjacent text.
            $text = str_replace('{{ '.$bound.' }}', '.', $text, $count);
            if ($count !== 1) {
                return false;
            }
        }

        // A word break needs letters from the same Thai, Lao, Myanmar
        // or Khmer block. The preceding letter can end in a combining mark.
        if (str_contains($text, "\u{200b}")) {
            foreach (['[\x{0e00}-\x{0e7f}]', '[\x{0e80}-\x{0eff}]', '[\x{1000}-\x{109f}]', '[\x{1780}-\x{17ff}]'] as $block) {
                $letter = '(?=\p{L})'.$block;
                $mark = '(?=\p{M})'.$block;
                // Remove only valid breaks for inspection. Remaining Cf characters fail below.
                $text = preg_replace('/'.$letter.'(?:'.$mark.')*\K\x{200b}(?='.$letter.')/u', '', $text);
                if ($text === null) {
                    return false;
                }
            }
        }

        // Check visible bases as well as the original token boundaries.
        // Leave the actual message, including join controls and marks, intact.
        $bases = preg_replace('/[\p{M}\x{200c}\x{200d}\x{115f}\x{1160}\x{2800}\x{3164}\x{ffa0}]/u', '', $text);

        return $bases !== null
            && preg_match('/[\p{L}\p{N}\p{P}\p{S}]/u', $bases) === 1
            && preg_match('/[{}<>\p{Cc}\p{Cf}\p{Zl}\p{Zp}]|%[a-zA-Z_]/u', $bases) === 0
            && !self::containsColonToken($bases)
            && ($bases === $text || !self::containsColonToken($text));
    }

    private static function containsColonToken(#[SensitiveParameter] string $text): bool
    {
        // Keep Unicode's long s and Kelvin sign matches for ASCII token names.
        // PCRE's /i can otherwise depend on LC_CTYPE, even with UTF-8 enabled.
        $folded = strtr(strtolower($text), ["\u{017f}" => 's', "\u{212a}" => 'k']);

        // As in the generator, allow word suffixes but keep reserved names
        // and compound placeholders recognizable even without a word boundary.
        $colonToken = '/(?<![\p{L}\p{N}]):[a-z0-9_-]|:(?:attribute|input|requirement|index|position|reason|value|[a-z]*[_-])/u';

        return preg_match($colonToken, $folded) !== 0;
    }

    private static function id(#[SensitiveParameter] InvalidReason|string $reason): string
    {
        if (is_string($reason)) {
            return isset(self::SLOTS[$reason]) ? $reason : 'invalid_identifier';
        }

        return match ($reason) {
            GenericInvalidReason::InvalidFormat, InvalidCnpReason::InvalidFormat, InvalidTd3Reason::InvalidCharacter => 'invalid_format',
            GenericInvalidReason::InvalidLength, InvalidTd3Reason::InvalidLength => 'invalid_length',
            GenericInvalidReason::InvalidChecksum, InvalidCnpReason::InvalidChecksum,
            InvalidTd3Reason::InvalidDocumentNumberCheckDigit, InvalidTd3Reason::InvalidBirthDateCheckDigit,
            InvalidTd3Reason::InvalidExpiryDateCheckDigit, InvalidTd3Reason::InvalidOptionalDataCheckDigit,
            InvalidTd3Reason::InvalidCompositeCheckDigit => 'invalid_checksum',
            GenericInvalidReason::InvalidComponent, InvalidTd3Reason::InvalidDocumentCode,
            InvalidTd3Reason::InvalidIssuingAuthority, InvalidTd3Reason::InvalidName,
            InvalidTd3Reason::InvalidNationality, InvalidTd3Reason::InvalidSex => 'invalid_component',
            GenericInvalidReason::InvalidDate, InvalidCnpReason::InvalidDate,
            InvalidTd3Reason::InvalidBirthDate, InvalidTd3Reason::InvalidExpiryDate => 'invalid_date',
            GenericInvalidReason::UnsupportedIdentifierClass => 'unsupported_identifier_class',
            InputRejection::TooLarge => 'input_too_large',
            InvalidCnpReason::InvalidGender => 'invalid_gender',
            InvalidCnpReason::InvalidCounty => 'invalid_county',
            InvalidCnpReason::DefunctCounty => 'defunct_county',
            InvalidCnpReason::InvalidSequence => 'invalid_sequence',
            default => 'invalid_identifier',
        };
    }

    private function template(string $id): string
    {
        $slot = self::SLOTS[$id];
        $key = 'plain_'.str_replace('.', '_', $slot);
        foreach ($this->locales as $locale) {
            $override = $this->overrides[$locale][$id] ?? $this->overrides[$locale][$slot] ?? null;
            if ($override !== null) {
                return $override;
            }
            $file = BundledLocales::FILES[$locale] ?? null;
            if ($file !== null) {
                $text = BundledData::table($file)[$key] ?? null;
                if (is_string($text) && $text !== '') {
                    return $text;
                }
            }
        }

        throw new MissingResourceException(BundledLocales::FILES['en']);
    }
}
