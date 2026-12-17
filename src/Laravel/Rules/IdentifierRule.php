<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Laravel\Rules;

use Closure;
use DateTimeImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;
use Illuminate\Validation\Validator;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Laravel\Validation\Messages;
use Stdnum\Laravel\Validation\RuleContext;
use Stdnum\Semantic\PersonalRequirements;

/** Offline validation with optional personal requirements. Presence rules belong to Laravel. */
final readonly class IdentifierRule implements ValidationRule, ValidatorAwareRule
{
    private RuleContext $context;

    private IdentifierCodec $codec;

    /** @param array<string, mixed> $options Native named parser options. */
    private function __construct(string $type, #[\SensitiveParameter] array $options, ?DateTimeImmutable $now, #[\SensitiveParameter] ?PersonalRequirements $requirements)
    {
        $this->context = new RuleContext();
        $this->codec = new IdentifierCodec($type, $options, $now, $requirements);
    }

    /** @param array<string, mixed> $options Native named parser options. */
    public static function for(string $type, #[\SensitiveParameter] array $options = [], ?DateTimeImmutable $now = null, #[\SensitiveParameter] ?PersonalRequirements $requirements = null): self
    {
        return new self($type, $options, $now, $requirements);
    }

    public function setValidator(#[\SensitiveParameter] Validator $validator): static
    {
        $this->context->attach($validator);

        return $this;
    }

    /**
     * Laravel supplies the field name, input and a closure holding its Validator.
     * Wildcard field names may contain associative keys from request input.
     */
    public function validate(#[\SensitiveParameter] string $attribute, #[\SensitiveParameter] mixed $value, #[\SensitiveParameter] Closure $fail): void
    {
        $validator = $this->context->take();
        $code = $this->failureCode($value);
        if ($code !== null) {
            $fail(Messages::protectAttribute(Messages::text($this->codec->id, $code), $attribute, $validator));
        }
    }

    /** Native reason, safe input-type token or requirement failure, no input is retained. */
    public function failureCode(#[\SensitiveParameter] mixed $value): ?string
    {
        return $this->codec->failureCode($value);
    }
}
