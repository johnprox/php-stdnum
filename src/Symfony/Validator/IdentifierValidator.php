<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Symfony\Validator;

use Stdnum\Integration\ReasonCode;
use Stdnum\Localization\ValidationMessages;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Contracts\Translation\TranslatorInterface;

final class IdentifierValidator extends ConstraintValidator
{
    /** Safe English fallback, also usable with the standalone component without Translation. */
    private const MESSAGES = [
        'invalid_identifier' => 'The value is not a valid identifier.',
        'invalid_format' => 'The identifier has an invalid format.',
        'invalid_length' => 'The identifier has an invalid length.',
        'invalid_checksum' => 'The identifier has an invalid checksum.',
        'invalid_date' => 'The identifier has an invalid date.',
        'invalid_component' => 'The identifier has an invalid component.',
        'unsupported_identifier_class' => 'This identifier belongs to an unsupported identifier class.',
        'input_too_large' => 'The identifier input exceeds the inspection limit.',
        'invalid_gender' => 'The identifier has an invalid component.',
        'invalid_county' => 'The identifier has an invalid component.',
        'defunct_county' => 'The identifier has an invalid component.',
        'invalid_sequence' => 'The identifier has an invalid component.',
        'invalid_type' => 'The value must be a string or a matching identifier object.',
        'wrong_identifier_type' => 'The identifier object has the wrong registered type.',
    ];

    private readonly IdentifierCodecFactory $codecs;

    public function __construct(?IdentifierCodecFactory $codecs = null, private readonly ?TranslatorInterface $translator = null)
    {
        $this->codecs = $codecs ?? new IdentifierCodecFactory();
    }

    /**
     * Symfony passes value and constraint. The constraint can carry application
     * payload, so both arguments receive the input protection of Privacy and disclosure.
     */
    public function validate(#[\SensitiveParameter] mixed $value, #[\SensitiveParameter] Constraint $constraint): void
    {
        if (! $constraint instanceof Identifier) {
            throw new UnexpectedTypeException($constraint, Identifier::class);
        }

        $codec = $this->codecs->create($constraint->type, $constraint->options, $constraint->now, $constraint->requirements);
        if ($value === null || $value === '') {
            return;
        }

        $code = $codec->failureCode($value);
        if ($code === null) {
            return;
        }

        // No raw value, exception text, derived fields or input-bearing cause is
        // passed into a generic violation. Symfony's application root remains
        // outside this guarantee and can still contain the original data.
        $violation = $this->context->buildViolation($constraint->message ?? $this->message($codec->id, $code))
            ->setTranslationDomain('validators')
            ->setInvalidValue(null)
            ->setCode($code);
        if ($constraint->message === null && $this->translator !== null) {
            // The injected translator already resolved the catalogue/type
            // override. Translating its result again can replace application
            // wording that happens to equal another message ID.
            $violation->disableTranslation();
        }
        $violation->addViolation();
    }

    private function message(string $type, string $code): string
    {
        $token = ReasonCode::messageKey($code);
        if ($this->translator !== null) {
            $keys = ['stdnum.types.'.$type.'.'.$token, 'stdnum.'.$token];
            if (! str_starts_with($token, 'requirement_')) {
                $keys[] = 'stdnum.invalid_identifier';
            }
            foreach ($keys as $key) {
                $message = $this->translator->trans($key, [], 'validators');
                if ($message !== $key) {
                    return $message;
                }
            }
        }

        return self::MESSAGES[$token] ?? (new ValidationMessages('en'))->message($token);
    }
}
