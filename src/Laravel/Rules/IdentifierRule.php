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
use Stdnum\Integration\InputTypeException;
use Stdnum\Integration\ReasonCode;
use Stdnum\InvalidNumberException;
use Stdnum\Laravel\Validation\Messages;
use Stdnum\Laravel\Validation\RuleContext;

/** Offline structural validation; presence rules belong to Laravel. */
final readonly class IdentifierRule implements ValidationRule, ValidatorAwareRule
{
    private RuleContext $context;

    private IdentifierCodec $codec;

    /** @param array<string, mixed> $options Native named parser options. */
    private function __construct(string $type, #[\SensitiveParameter] array $options, ?DateTimeImmutable $now)
    {
        $this->context = new RuleContext();
        $this->codec = new IdentifierCodec($type, $options, $now);
    }

    /** @param array<string, mixed> $options Native named parser options. */
    public static function for(string $type, #[\SensitiveParameter] array $options = [], ?DateTimeImmutable $now = null): self
    {
        return new self($type, $options, $now);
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

    /** Native reason token, or a safe input-type token; no input is retained. */
    public function failureCode(#[\SensitiveParameter] mixed $value): ?string
    {
        try {
            $this->codec->parse($value);
        } catch (InvalidNumberException $exception) {
            return ReasonCode::for($exception->reason);
        } catch (InputTypeException $exception) {
            return $exception->reason;
        }

        return null;
    }
}
