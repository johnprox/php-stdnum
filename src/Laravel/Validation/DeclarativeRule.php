<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Validation;

use ArrayObject;
use Illuminate\Validation\Validator;
use InvalidArgumentException;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\Registry\Registry;
use WeakMap;

/** One evaluation per failure; weak keys never keep a request or Validator alive. */
final class DeclarativeRule
{
    /** @var WeakMap<Validator, ArrayObject<string, array{id: string, reason: string}>> */
    private WeakMap $outcomes;

    public function __construct()
    {
        $this->outcomes = new WeakMap();
    }

    /**
     * All four extension callback arguments are declared. Field/parameters are
     * application configuration except wildcard field names, which can include
     * request keys. Value, Validator and those names are protected.
     *
     * @param array<mixed> $parameters
     */
    public function validate(#[\SensitiveParameter] string $attribute, #[\SensitiveParameter] mixed $value, array $parameters, #[\SensitiveParameter] Validator $validator): bool
    {
        if (count($parameters) !== 1 || ! is_string($parameters[0] ?? null)) {
            throw new InvalidArgumentException('The stdnum rule requires exactly one registered type selector.');
        }

        $entry = Registry::resolve($parameters[0]);
        $reason = IdentifierRule::for($entry['id'])->failureCode($value);
        $outcomes = $this->outcomes[$validator] ??= new ArrayObject();
        $key = self::key($attribute, $validator);
        if ($reason === null) {
            unset($outcomes[$key]);
        } else {
            $outcomes[$key] = ['id' => $entry['id'], 'reason' => $reason];
        }

        return $reason === null;
    }

    /**
     * All five replacer callback arguments are declared. An application message
     * may already contain :input substitution; message/Validator are sensitive.
     * Wildcard fields can contain request keys. Rule name/parameters are configuration.
     *
     * @param array<mixed> $parameters
     */
    public function replace(#[\SensitiveParameter] string $message, #[\SensitiveParameter] string $attribute, string $rule, array $parameters, #[\SensitiveParameter] Validator $validator): string
    {
        if (! str_contains($message, ':stdnum_message')) {
            return $message;
        }

        $outcome = $this->outcomes[$validator][self::key($attribute, $validator)] ?? ['id' => '', 'reason' => 'invalid_identifier'];
        $translator = $validator->getTranslator();
        $text = Messages::text($outcome['id'], $outcome['reason'], $translator);
        $text = Messages::protectAttribute($text, $attribute, $validator, $translator);
        // Apply Laravel's standard placeholders to the translated fragment without invoking this rule's replacer again.
        $text = $validator->makeReplacements($text, $attribute, '', []);

        return str_replace(':stdnum_message', $text, $message);
    }

    /**
     * Laravel validates a request key containing "." or "*" under an encoded name and
     * formats its message under the decoded name. Both resolve to the decoded name.
     */
    private static function key(#[\SensitiveParameter] string $attribute, #[\SensitiveParameter] Validator $validator): string
    {
        $placeholders = array_keys($validator->parseData(['.' => null, '*' => null]));

        return hash('sha256', str_replace($placeholders, ['.', '*'], $attribute));
    }
}
