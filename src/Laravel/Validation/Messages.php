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
        $text = self::text($id, $reason);

        return str_contains($text, ':attribute')
            ? str_replace(':attribute', self::lookup(['resource_label'], 'resource_label'), $text)
            : $text;
    }

    /**
     * @internal Laravel replaces :attribute before :input. A request key
     * containing the second placeholder can therefore disclose the field value.
     * Keep safe application labels, explicit :input and native replacements.
     */
    public static function protectAttribute(#[\SensitiveParameter] string $text, #[\SensitiveParameter] string $attribute, #[\SensitiveParameter] ?Validator $validator): string
    {
        // The display name, unlike the raw key, may already have lost
        // whitespace during Laravel's normalization of decoded dotted keys.
        if ($validator === null || !str_contains($attribute, ':') || stripos($validator->getDisplayableAttribute($attribute), ':input') === false) {
            return $text;
        }

        $label = self::lookup(['resource_label'], 'resource_label', $validator->getTranslator());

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
