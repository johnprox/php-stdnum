<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Integration\IdentifierCodec;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Symfony\Validator\Identifier;
use Stdnum\Symfony\Validator\IdentifierValidator;
use Stdnum\Tests\PL\Pesel\TestVectors;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Validator\ConstraintValidatorFactory;
use Symfony\Component\Validator\Validation;

it('fails closed if a rollback reads policy metadata with the old options-only codec', function (): void {
    $policy = new PersonalRequirements(new DateTimeImmutable('2024-02-29'), maxAge: 1);
    $constraint = new Identifier('pl.pesel', payload: ['usage' => 'review'], requirements: $policy);
    $serialized = $constraint->__serialize();
    // BASE reads only these three properties, even if a policy is present.
    expect(fn () => new IdentifierCodec($serialized['type'], $serialized['options'], $serialized['now']))
        ->toThrow(InvalidArgumentException::class);
    $restored = unserialize(serialize($constraint));
    expect($restored->options)->toBe([])
        ->and($restored->payload)->toBe(['usage' => 'review'])
        ->and($restored->groups)->toBe(['Default'])
        ->and($restored->requirements?->failure(new Stdnum\PL\Pesel\Pesel(TestVectors::LEAP_2000_FEB29)))
        ->toBe(Stdnum\Semantic\RequirementFailure::Mismatch);
    $restored->options = $serialized['options'];
    $restored->requirements = null;
    expect(fn () => $restored->__wakeup())->toThrow(InvalidArgumentException::class);
});

it('falls back to the actual policy failure when an injected translator has only old keys', function (): void {
    $translator = new Translator('ro');
    $translator->addLoader('array', new ArrayLoader());
    $translator->addResource('array', ['stdnum.invalid_identifier' => 'Old invalid identifier.'], 'ro', 'validators');
    $factory = new ConstraintValidatorFactory([IdentifierValidator::class => new IdentifierValidator(translator: $translator)]);
    $validator = Validation::createValidatorBuilder()->setTranslator($translator)->setConstraintValidatorFactory($factory)->getValidator();
    $policy = new PersonalRequirements(new DateTimeImmutable('2024-02-29'), maxAge: 1);
    $rule = new Identifier('pl.pesel', requirements: $policy);
    $unavailable = new Identifier('ro.vat', requirements: $policy);
    $raw = TestVectors::LEAP_2000_FEB29;
    expect($validator->validate($raw, $rule)[0]->getMessage())->toBe('The identifier does not meet the requirement.')
        ->and($validator->validate('11111110', $unavailable)[0]->getMessage())->toBe('The identifier does not provide enough information to determine whether the requirement is met.')
        ->and($validator->validate('!', $rule)[0]->getMessage())->toBe('Old invalid identifier.');
    $translator->addResource('array', ['stdnum.requirement_mismatch' => 'General override.'], 'ro', 'validators');
    expect($validator->validate($raw, $rule)[0]->getMessage())->toBe('General override.');
    $translator->addResource('array', ['stdnum.types.pl.pesel.requirement_mismatch' => 'Local override.'], 'ro', 'validators');
    expect($validator->validate($raw, $rule)[0]->getMessage())->toBe('Local override.');
});
