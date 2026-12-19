<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\ReasonCode;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Symfony\CnpConstraint;
use Stdnum\Symfony\DependencyInjection\StdnumExtension;
use Stdnum\Symfony\Validator\Identifier;
use Stdnum\Symfony\Validator\IdentifierValidator;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Validation;

beforeEach(function (): void {
    if (! class_exists(Validation::class)) {
        $this->markTestSkipped('Optional Symfony Validator component is absent.');
    }
});

it('provides the generic Symfony constraint and validator', function (): void {
    expect(class_exists(Identifier::class))->toBeTrue()
        ->and(class_exists(IdentifierValidator::class))->toBeTrue();
});

it('covers exactly the registered Symfony fixture population', function (): void {
    expect(array_keys(IdentifierSamples::all()))->toEqualCanonicalizing(array_column(Registry::all(), 'class'));
});

it('validates every registered type through the real standalone Symfony component', function (string $class, array $sample): void {
    $validator = Validation::createValidator();
    $constraint = new Identifier(type: $class, now: IdentifierSamples::now());
    $codec = new IdentifierCodec($class, now: IdentifierSamples::now());

    foreach ([$sample['valid'], $sample['normalized'], $codec->parse($sample['valid'])] as $value) {
        expect($validator->validate($value, $constraint))->toHaveCount(0);
    }

    $violations = $validator->validate($sample['invalid'], $constraint);
    expect($violations)->toHaveCount(1)
        ->and($violations[0]->getCode())->toBe(ReasonCode::for($codec->check($sample['invalid'])))
        ->and($violations[0]->getInvalidValue())->toBeNull()
        ->and($violations[0]->getCause())->toBeNull()
        ->and((string) $violations[0]->getMessage())->not->toContain($sample['invalid']);
})->with(function (): iterable {
    foreach (IdentifierSamples::all() as $class => $sample) {
        yield $class => [$class, $sample];
    }
});

it('honours all native exceptional parser options in Symfony', function (): void {
    $validator = Validation::createValidator();
    $count = 0;
    foreach (IdentifierSamples::exceptional() as $sample) {
        expect($validator->validate($sample['value'], new Identifier(
            type: $sample['class'],
            options: $sample['options'],
            now: IdentifierSamples::now(),
        )))->toHaveCount(0);
        $count++;
    }
    expect($count)->toBe(22);
    expect($validator->validate('131052-900W', new Identifier(type: 'fi.hetu')))->toHaveCount(1);
});

it('forwards the reference instant through all temporal Symfony parser seams', function (): void {
    $validator = Validation::createValidator();
    $count = 0;
    foreach (IdentifierSamples::temporal() as $sample) {
        $beforeBirth = new DateTimeImmutable($sample['birth'].' UTC');
        $beforeBirth = $beforeBirth->modify('-1 day');
        $violations = $validator->validate($sample['value'], new Identifier(type: $sample['class'], now: $beforeBirth));
        expect($violations)->toHaveCount(1)
            ->and($violations[0]->getCode())->toBe('invalid_date');
        $count++;
    }
    expect($count)->toBe(26);
});

it('skips exactly null and empty string while preserving host requiredness', function (): void {
    $validator = Validation::createValidator();
    foreach ([null, ''] as $value) {
        expect($validator->validate($value, new Identifier(type: 'ro.vat')))->toHaveCount(0)
            ->and($validator->validate($value, [new NotBlank(), new Identifier(type: 'ro.vat')]))->toHaveCount(1);
    }
    expect($validator->validate(' ', new Identifier(type: 'ro.vat')))->toHaveCount(1);
});

it('rejects wrong PHP types without coercion and with safe slots', function (mixed $value): void {
    $violations = Validation::createValidator()->validate($value, new Identifier(type: 'ro.vat'));
    expect($violations)->toHaveCount(1)
        ->and($violations[0]->getCode())->toBe('invalid_type')
        ->and($violations[0]->getInvalidValue())->toBeNull()
        ->and($violations[0]->getParameters())->not->toHaveKey('{{ value }}');
})->with([
    'integer' => [11111110], 'float' => [11111110.0], 'boolean' => [false],
    'array' => [['secret' => '11111110']], 'arbitrary object' => [new stdClass()],
]);

it('never calls arbitrary Stringable code', function (): void {
    $value = new class () implements Stringable {
        public function __toString(): string
        {
            throw new LogicException('Stringable conversion must not execute.');
        }
    };
    $violations = Validation::createValidator()->validate($value, new Identifier(type: 'ro.vat'));
    expect($violations[0]->getCode())->toBe('invalid_type');
});

it('distinguishes another registered object even when its characters are accepted', function (): void {
    $value = new \Stdnum\SK\Rc('7103194175', IdentifierSamples::now());
    $validator = Validation::createValidator();
    expect($validator->validate('7103194175', new Identifier(type: 'cz.rc', now: IdentifierSamples::now())))->toHaveCount(0);
    $violations = $validator->validate($value, new Identifier(type: 'cz.rc', now: IdentifierSamples::now()));
    expect($violations)->toHaveCount(1)
        ->and($violations[0]->getCode())->toBe('wrong_identifier_type')
        ->and($violations[0]->getInvalidValue())->toBeNull();
});

it('revalidates matching objects under the configured artificial-number and time policies', function (): void {
    $validator = Validation::createValidator();
    $artificial = new \Stdnum\FI\Hetu('131052-900W', allowArtificial: true);
    expect($validator->validate($artificial, new Identifier(type: 'fi.hetu')))->toHaveCount(1)
        ->and($validator->validate($artificial, new Identifier(type: 'fi.hetu', options: ['allowArtificial' => true])))->toHaveCount(0);
    $cnp = new Cnp(IdentifierSamples::all()[Cnp::class]['valid'], IdentifierSamples::now());
    $violations = $validator->validate($cnp, new Identifier(type: 'ro.cnp', now: new DateTimeImmutable('1980-01-01 UTC')));
    expect($violations[0]->getCode())->toBe('invalid_date');
});

it('separates unsupported classes and resource refusals from malformed identifiers', function (): void {
    $validator = Validation::createValidator();
    $unsupported = $validator->validate('99912310997', new Identifier(type: 'lt.asmens_kodas'));
    $large = $validator->validate(str_repeat('7', 129), new Identifier(type: 'ro.vat'));
    expect($unsupported[0]->getCode())->toBe('unsupported_identifier_class')
        ->and($large[0]->getCode())->toBe('input_too_large')
        ->and($large[0]->getInvalidValue())->toBeNull();
});

it('refuses configuration errors before optional input can skip validation', function (): void {
    expect(fn () => new Identifier(type: 'ro.cui'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => new Identifier(type: 'ro.vat', options: ['unknown' => true]))->toThrow(InvalidArgumentException::class)
        ->and(fn () => new Identifier(type: 'fi.hetu', options: ['allowArtificial' => 'yes']))->toThrow(InvalidArgumentException::class);
});

it('preserves repeatable attribute metadata groups payload and safe custom messages', function (): void {
    $dto = new class () {
        #[Identifier(type: 'ro.vat', groups: ['registration'], payload: ['purpose' => 'billing'])]
        #[Identifier(type: 'ro.vat', groups: ['other'], message: 'Custom identifier failure.')]
        public mixed $number = 'invalid-private-value';
    };
    $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
    expect($validator->validate($dto))->toHaveCount(0);
    $violations = $validator->validate($dto, groups: ['registration']);
    expect($violations)->toHaveCount(1)
        ->and($violations[0]->getConstraint()->payload)->toBe(['purpose' => 'billing'])
        ->and($violations[0]->getPropertyPath())->toBe('number')
        ->and($violations[0]->getInvalidValue())->toBeNull();
    expect((string) $validator->validate($dto, groups: ['other'])[0]->getMessage())->toBe('Custom identifier failure.');
});

it('preserves dedicated CNP constraint behavior alongside the generic constraint', function (): void {
    $validator = Validation::createValidator();
    $raw = IdentifierSamples::all()[Cnp::class]['valid'];
    expect($validator->validate($raw, new CnpConstraint(now: IdentifierSamples::now())))->toHaveCount(0)
        ->and($validator->validate($raw, new Identifier(type: 'ro.cnp', now: IdentifierSamples::now())))->toHaveCount(0)
        ->and($validator->validate(new Cnp($raw), new CnpConstraint()))->toHaveCount(1);
    $violations = $validator->validate('1850314011233', new CnpConstraint());
    expect((string) $violations[0]->getMessage())->toBe('The value is not a valid CNP: invalid_checksum.');
});

it('keeps the submitted CNP out of every dedicated CNP constraint violation', function (): void {
    $validator = Validation::createValidator();
    $now = IdentifierSamples::now();
    $sample = IdentifierSamples::all()[Cnp::class];
    expect($validator->validate($sample['valid'], new CnpConstraint(minAge: 41, maxAge: 41, gender: Cnp::parse($sample['valid'], $now)->gender, now: $now)))->toHaveCount(0);
    $cases = [
        'invalid_checksum' => [$sample['invalid'], new CnpConstraint(now: $now), 'The value is not a valid CNP: invalid_checksum.', ['{{ reason }}' => 'invalid_checksum']],
        'invalid_gender_match' => [$sample['valid'], new CnpConstraint(gender: \Stdnum\RO\Cnp\Enum\Gender::Female, now: $now), 'The CNP must encode a female person.', ['{{ expected_gender }}' => 'female']],
        'min_age' => [$sample['valid'], new CnpConstraint(minAge: 42, now: $now), 'The CNP must encode an age of at least 42.', ['{{ min_age }}' => '42']],
        'max_age' => [$sample['valid'], new CnpConstraint(maxAge: 40, now: $now), 'The CNP must encode an age of at most 40.', ['{{ max_age }}' => '40']],
    ];
    foreach ($cases as $code => [$value, $constraint, $message, $parameters]) {
        $violations = $validator->validate($value, $constraint);
        expect($violations)->toHaveCount(1)
            ->and($violations[0]->getCode())->toBe($code)
            ->and((string) $violations[0]->getMessage())->toBe($message)
            ->and($violations[0]->getParameters())->toBe($parameters)
            ->and($violations[0]->getInvalidValue())->toBeNull()
            ->and($violations[0]->getRoot())->toBe($value);
    }
});

it('translates injected catalogue outcomes once and preserves explicit message translation', function (): void {
    $translator = new \Symfony\Component\Translation\Translator('ro');
    $translator->addLoader('array', new \Symfony\Component\Translation\Loader\ArrayLoader());
    $translator->addResource('array', [
        'stdnum.types.ro.vat.invalid_checksum' => 'Application supplied wording.',
        'Application supplied wording.' => 'Unexpected second translation.',
        'custom.identifier' => 'Explicit application translation.',
    ], 'ro', 'validators');
    $factory = new \Symfony\Component\Validator\ConstraintValidatorFactory([
        IdentifierValidator::class => new IdentifierValidator(translator: $translator),
    ]);
    $validator = Validation::createValidatorBuilder()->setTranslator($translator)->setConstraintValidatorFactory($factory)->getValidator();
    $violations = $validator->validate('11111111', new Identifier(type: 'ro.vat'));
    expect((string) $violations[0]->getMessage())->toBe('Application supplied wording.')
        ->and($violations[0]->getCode())->toBe('invalid_checksum');
    expect((string) $validator->validate('11111111', new Identifier(type: 'ro.vat', message: 'custom.identifier'))[0]->getMessage())
        ->toBe('Explicit application translation.');
});

it('registers exactly one generic and legacy Symfony validator in either bundle order', function (): void {
    foreach ([false, true] as $oldFirst) {
        $container = new ContainerBuilder();
        $generic = new StdnumExtension();
        $legacy = new \Stdnum\RO\Cnp\Symfony\DependencyInjection\StdnumRoCnpExtension();
        foreach ($oldFirst ? [$legacy, $generic] : [$generic, $legacy] as $extension) {
            $extension->load([], $container);
        }
        foreach ([IdentifierValidator::class, \Stdnum\RO\Cnp\Symfony\CnpConstraintValidator::class] as $id) {
            expect($container->hasDefinition($id))->toBeTrue()
                ->and($container->getDefinition($id)->getTag('validator.constraint_validator'))->toHaveCount(1);
        }
    }
});

it('allows validation and forms to be disabled without registering optional services', function (): void {
    $container = new ContainerBuilder();
    $before = $container->getDefinitions();
    (new StdnumExtension())->load([['validation' => false, 'forms' => false]], $container);
    expect($container->hasDefinition(IdentifierValidator::class))->toBeFalse()
        ->and($container->getDefinitions())->toBe($before);
});

it('rejects the other ASIC register object even when the digits are identical', function (): void {
    $validator = Validation::createValidator();
    foreach ([[Stdnum\AU\Acn::class, Stdnum\AU\Arbn::class], [Stdnum\AU\Arbn::class, Stdnum\AU\Acn::class]] as [$selected, $other]) {
        $constraint = new Identifier(type: $selected);
        expect($validator->validate($selected::parse('010000003'), $constraint))->toHaveCount(0)
            ->and($validator->validate($other::parse('010000003'), $constraint))->toHaveCount(1);
    }
});

it('preserves Symfony groups, optional fields and safe reasons with personal requirements', function (): void {
    $validator = Validation::createValidator();
    $at = new DateTimeImmutable('2023-02-28 23:59 -10:00');
    $requirements = new Stdnum\Semantic\PersonalRequirements($at, minAge: 23);
    $rule = new Identifier('pl.pesel', groups: ['review'], requirements: $requirements);
    $raw = '00222901536';
    expect($validator->validate($raw, $rule))->toHaveCount(0)
        ->and(fn () => new Identifier('pl.pesel', options: ['now' => $at], now: $at, requirements: $requirements))->toThrow(InvalidArgumentException::class);
    foreach ([null, '', '55030148659'] as $allowed) {
        expect($validator->validate($allowed, $rule, ['review']))->toHaveCount(0);
    }
    foreach ([[$raw, 'requirement_mismatch'], ['00222901537', 'invalid_checksum'], ['10410212711', 'invalid_date'], [false, 'invalid_type']] as [$input, $code]) {
        $violations = $validator->validate($input, $rule, ['review']);
        expect($violations)->toHaveCount(1)
            ->and($violations[0]->getCode())->toBe($code)
            ->and($violations[0]->getInvalidValue())->toBeNull()
            ->and($violations[0]->getCause())->toBeNull()
            ->and($violations[0]->getMessage())->not->toContain($raw);
    }
    $artificial = new Identifier('fi.hetu', ['allowArtificial' => true], requirements: $requirements);
    $violation = $validator->validate('131052-900W', $artificial)[0];
    expect($violation->getCode())->toBe('requirement_unavailable')
        ->and($violation->getMessage())->toBe('The identifier does not provide enough information to determine whether the requirement is met.');
    $custom = new Identifier('pl.pesel', message: 'Please review.', requirements: $requirements);
    expect($validator->validate($raw, $custom)[0]->getMessage())->toBe('Please review.');
});

it('keeps a fixed reference across metadata restoration and accepts a fresh policy on each call', function (): void {
    $validator = Validation::createValidator();
    $constraint = static fn (string $day): Identifier => new Identifier(
        type: 'pl.pesel',
        requirements: new Stdnum\Semantic\PersonalRequirements(new DateTimeImmutable($day), minAge: 23),
    );
    $before = unserialize(serialize($constraint('2023-02-28 23:59 -10:00')));
    $on = $constraint('2023-03-01 00:01 +14:00');
    $raw = Stdnum\Tests\PL\Pesel\TestVectors::LEAP_2000_FEB29;

    expect($validator->validate($raw, $before)[0]->getCode())->toBe('requirement_mismatch')
        ->and($validator->validate($raw, $on))->toHaveCount(0)
        ->and($validator->validate($raw, $before)[0]->getCode())->toBe('requirement_mismatch');
});

it('restores cached validation metadata that predates personal requirements', function (): void {
    // The old constraint has no requirements property in the serialized map.
    $legacy = new Identifier('ro.vat', groups: ['review']);
    unset($legacy->requirements);
    $cached = unserialize(serialize($legacy));
    $validator = Validation::createValidator();

    expect($cached->requirements)->toBeNull()
        ->and($validator->validate('11111111', $cached))->toHaveCount(0)
        ->and($validator->validate('11111111', $cached, ['review'])[0]->getCode())->toBe('invalid_checksum');
});
