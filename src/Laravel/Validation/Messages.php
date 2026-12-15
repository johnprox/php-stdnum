<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Validation;

use Illuminate\Container\Container;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use Stdnum\Integration\ReasonCode;
use Stdnum\Support\BundledData;

/** Resolve locale at failure time. Application catalogues can override each type. */
final class Messages
{
    public static function text(string $id, string $reason, #[\SensitiveParameter] ?Translator $translator = null): string
    {
        $token = ReasonCode::messageKey($reason);

        return self::lookup(["types.$id.$token", $token, 'invalid_identifier'], $token, $translator);
    }

    /** @internal Dedicated keys stay separate from the generic reason allowlist. */
    public static function cnp(string $key, #[\SensitiveParameter] ?Translator $translator = null): string
    {
        return self::lookup(['cnp_'.$key], 'cnp_'.$key, $translator);
    }

    /** @internal Resources have no validator to provide a display name. */
    public static function resource(string $id, string $reason): string
    {
        return self::withLabel(self::text($id, $reason));
    }

    /**
     * @internal Older Laravel releases replace :attribute, :ATTRIBUTE and
     * :Attribute in successive passes. A later pass can construct :input
     * even if the display name had no such token. Use the same translator
     * as the template (container for objects, validator for string rules).
     */
    public static function protectAttribute(#[\SensitiveParameter] string $text, #[\SensitiveParameter] string $attribute, #[\SensitiveParameter] ?Validator $validator, #[\SensitiveParameter] ?Translator $translator = null): string
    {
        if ($validator === null || !str_contains($attribute, ':')) {
            return $text;
        }

        // The display name, unlike the raw key, may already have lost
        // whitespace during Laravel's normalization of decoded dotted keys.
        $display = $validator->getDisplayableAttribute($attribute);
        if (stripos($display, ':input') === false && !str_contains($display, ':ATTRIBUTE') && !str_contains($display, ':Attribute')) {
            return $text;
        }

        return self::withLabel($text, $translator);
    }

    private static function withLabel(#[\SensitiveParameter] string $text, #[\SensitiveParameter] ?Translator $translator = null): string
    {
        $caseVariants = str_contains($text, ':ATTRIBUTE') || str_contains($text, ':Attribute');
        if (!$caseVariants && !str_contains($text, ':attribute')) {
            return $text;
        }

        $label = self::lookup(['resource_label'], 'resource_label', $translator);
        if (!$caseVariants) {
            return str_replace(':attribute', $label, $text);
        }

        return strtr($text, [':attribute' => $label, ':ATTRIBUTE' => Str::upper($label), ':Attribute' => Str::ucfirst($label)]);
    }

    /** @param list<string> $keys */
    private static function lookup(array $keys, string $fallback, #[\SensitiveParameter] ?Translator $translator = null): string
    {
        if ($translator === null && class_exists(Container::class)) {
            $container = Container::getInstance();
            if ($container->bound('translator')) {
                $candidate = $container->make('translator');
                if ($candidate instanceof Translator) {
                    $translator = $candidate;
                }
            }
        }

        if ($translator !== null) {
            foreach ($keys as $key) {
                $key = 'stdnum::validation.'.$key;
                $message = $translator->get($key);
                if (is_string($message) && $message !== $key) {
                    return $message;
                }
            }
        }

        // Standalone rule objects also work with only illuminate/contracts.
        /** @var array<string, string> $english */
        $english = BundledData::table(__DIR__.'/../../../resources/lang/en/validation.php');

        return $english[$fallback] ?? $english['invalid_identifier'];
    }
}
