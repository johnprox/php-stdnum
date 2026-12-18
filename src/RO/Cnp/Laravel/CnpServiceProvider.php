<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\RO\Cnp\Laravel;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;
use Stdnum\InputRejection;
use Stdnum\Laravel\Validation\Messages;
use WeakMap;

/**
 * Registers a string-based `cnp` validator that accepts comma-separated tags:
 *
 *   'cnp' => 'required|cnp'
 *   'cnp' => 'required|cnp:adult'              // minAge = 18
 *   'cnp' => 'required|cnp:minor'              // maxAge = 17
 *   'cnp' => 'required|cnp:female'             // gender = Female
 *   'cnp' => 'required|cnp:male'               // gender = Male
 *   'cnp' => 'required|cnp:adult,female'
 *
 * Tags are case-insensitive. Use the `CnpRule` class directly for richer
 * constructor-based configuration (custom thresholds, injectable `now`).
 *
 * The `no-nif` and `allow-nif` tags are accepted compatibility spellings.
 * Both validate only CNP. Select ro.nif for the separate ANAF NIF
 * ({@see \Stdnum\RO\Nif}).
 *
 * Any OTHER unrecognised tag is refused with an exception naming it and the
 * accepted vocabulary ({@see CnpRule::fromTags()}). Silently dropping it would
 * let `cnp:adlut` validate less than the developer wrote with nothing saying so —
 * fail-open, in the direction that lets bad input through.
 *
 * Application rule and field messages retain Laravel precedence. They can
 * include :requirement for the localized description of the configured policy.
 */
final class CnpServiceProvider extends ServiceProvider
{
    /** English template retained for direct callers. */
    public const MESSAGE = 'The :attribute must be :requirement.';

    private const DEFAULT_MESSAGE = ':stdnum_cnp_message';

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../../../../resources/lang', 'stdnum');
        /** @var Factory $factory */
        $factory = $this->app->make('validator');

        // Laravel runs the replacer synchronously per failure. Retain only the
        // latest outcome until then, without a reference to the request.
        /** @var WeakMap<Validator, string|null> $outcomes */
        $outcomes = new WeakMap();
        $factory->extend('cnp', function (#[\SensitiveParameter] string $attribute, #[\SensitiveParameter] mixed $value, array $parameters, #[\SensitiveParameter] Validator $validator) use ($outcomes): bool {
            $failure = self::ruleFromTags($parameters)->failure($value);
            $outcomes[$validator] = $failure;

            return $failure === null;
        }, self::DEFAULT_MESSAGE);

        $factory->replacer('cnp', function (#[\SensitiveParameter] string $message, #[\SensitiveParameter] string $attribute, string $rule, array $parameters, #[\SensitiveParameter] Validator $validator) use ($outcomes): string {
            $failure = $outcomes[$validator] ?? null;
            unset($outcomes[$validator]);
            $translator = $validator->getTranslator();
            $packageMessage = $message === self::DEFAULT_MESSAGE;
            if ($packageMessage) {
                $message = match ($failure) {
                    InputRejection::TooLarge->value => Messages::text('ro.cnp', $failure, $translator),
                    'string' => Messages::cnp('string', $translator),
                    default => Messages::cnp('summary', $translator),
                };
            }
            // Expand the policy in the package template before inserting any
            // labels or request keys. Laravel already formatted custom messages.
            if (str_contains($message, ':requirement')) {
                $message = str_replace(':requirement', self::ruleFromTags($parameters)->localizedRequirement($translator), $message);
            }
            if (!$packageMessage) {
                return $message;
            }

            $text = Messages::protectAttribute($message, $attribute, $validator, $translator);

            return $validator->makeReplacements($text, $attribute, '', []);
        });
    }

    /** @param array<mixed> $parameters */
    private static function ruleFromTags(array $parameters): CnpRule
    {
        return CnpRule::fromTags(array_values(array_filter($parameters, is_string(...))));
    }
}
