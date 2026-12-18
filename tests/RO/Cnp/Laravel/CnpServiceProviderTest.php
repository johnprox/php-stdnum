<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Enum\Gender;
use Stdnum\RO\Cnp\Laravel\CnpRule;
use Stdnum\RO\Cnp\Laravel\CnpServiceProvider;

/*
 * The string rule `cnp` through Laravel's real validator (illuminate/validation, a
 * dev dependency): the provider registers the rule with the Validator facade, and
 * the message a failing value shows is the one Laravel's message pipeline builds.
 * Laravel uses the message passed to Validator::extend() only when the application
 * defines none (inline, `validation.custom.<attribute>.cnp`, `validation.cnp`);
 * without it, the pipeline falls back to the bare key "validation.cnp".
 */

beforeEach(function (): void {
    if (! class_exists(Factory::class)) {
        $this->markTestSkipped('illuminate/validation is not installed; the string-rule tests need the real validator.');
    }
});

afterEach(function (): void {
    if (class_exists(Facade::class)) {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(null);
        Container::setInstance(null);
    }
});

/** A validator factory with the provider booted against it, as a Laravel application has. */
function laravelValidation(array $lines = []): Factory
{
    $container = new Container();
    $translator = new Translator(new ArrayLoader(), 'en');
    $translator->addLines($lines, 'en');
    $factory = new Factory($translator, $container);
    $container->instance('validator', $factory);
    // The facade caches the instance it resolved; a second application must not reach the first one's factory.
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication($container);
    (new CnpServiceProvider($container))->boot();

    return $factory;
}

function cnpMessage(Factory $validation, string $value, string $rule, array $messages = []): string
{
    return $validation->make(['cnp' => $value], ['cnp' => $rule], $messages)->errors()->first('cnp');
}

it('protects the wildcard-expanded attribute on all CNP rule callbacks', function (): void {
    $validator = laravelValidation()->make(
        ['identifiers' => ['sample-key' => 'invalid']],
        ['identifiers.*' => ['cnp']],
    );
    expect($validator->errors()->has('identifiers.sample-key'))->toBeTrue();

    foreach ([[new CnpRule(), 'validate'], $validator->extensions['cnp'], $validator->replacers['cnp']] as $callback) {
        $attribute = new ReflectionParameter($callback, 'attribute');
        expect($attribute->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
});

it('shows a readable message, not the key validation.cnp, when the string rule fails', function (): void {
    expect(cnpMessage(laravelValidation(), '1850314011233', 'required|cnp'))
        ->toBe('The cnp must be a valid CNP.');
});

it('names what a tagged form requires in its message', function (string $rule, Closure $value, string $message): void {
    expect(cnpMessage(laravelValidation(), $value(), $rule))->toBe($message);
})->with([
    'adult, failed by a 5-year-old' => ['cnp:adult', fn () => Cnp::fake(minAge: 5, maxAge: 5, seed: 3)->value, 'The cnp must be a valid CNP for someone aged at least 18.'],
    'minor, failed by a 40-year-old' => ['cnp:minor', fn () => Cnp::fake(minAge: 40, maxAge: 40, seed: 3)->value, 'The cnp must be a valid CNP for someone aged at most 17.'],
    'female, failed by a male' => ['cnp:female', fn () => Cnp::fake(gender: Gender::Male, minAge: 30, maxAge: 30, seed: 3)->value, 'The cnp must be a valid CNP indicating female sex.'],
    'adult and male, failed by an invalid value' => ['cnp:adult,male', fn () => '1850314011233', 'The cnp must be a valid CNP indicating male sex and an age of at least 18.'],
    'a compatibility spelling' => ['cnp:no-nif', fn () => '1850314011233', 'The cnp must be a valid CNP.'],
]);

it('renders all twelve complete English CNP requirements', function (string $sex, string $ageTags, string $age, string $ageWithSex): void {
    $factory = localizedCnpFactory();
    $factory->getTranslator()->setLocale('en');
    $requirement = 'a valid CNP'.($sex === '' ? $age : " indicating $sex sex".$ageWithSex);
    $tags = trim($sex.$ageTags, ',');
    $rule = $tags === '' ? 'cnp' : 'cnp:'.$tags;
    expect(cnpMessage($factory, '?', $rule))->toBe("The cnp must be $requirement.")
        ->and(cnpMessage($factory, '?', $rule, ['cnp.cnp' => 'Needs :requirement.']))->toBe("Needs $requirement.");
})->with(['', 'male', 'female'])->with([
    ['', '', ''],
    [',adult', ' for someone aged at least 18', ' and an age of at least 18'],
    [',minor', ' for someone aged at most 17', ' and an age of at most 17'],
    [',adult,minor', ' for someone aged at least 18 and at most 17', ' and an age of at least 18 and at most 17'],
]);

it('leaves a message the application defines as the application wrote it', function (): void {
    expect(cnpMessage(laravelValidation(['validation.cnp' => 'Bad :attribute.']), '1850314011233', 'cnp:adult'))->toBe('Bad cnp.')
        ->and(cnpMessage(laravelValidation(['validation.custom.cnp.cnp' => 'Custom :attribute.']), '1850314011233', 'cnp'))->toBe('Custom cnp.')
        ->and(cnpMessage(laravelValidation(), '1850314011233', 'cnp', ['cnp.cnp' => 'Inline :attribute.']))->toBe('Inline cnp.');
});

it('fills :requirement in a message the application defines', function (): void {
    expect(cnpMessage(laravelValidation(['validation.cnp' => 'Needs :requirement.']), '1850314011233', 'cnp:female'))
        ->toBe('Needs a valid CNP indicating female sex.');
});

it('does not interpolate application CNP messages a second time', function (): void {
    $factory = localizedCnpFactory();
    $factory->getTranslator()->setLocale('en');
    $render = static fn (string $message) => $factory->make(
        ['a:input' => 'synthetic-canary'],
        ['a:input' => 'cnp'],
        ['a:input.cnp' => $message],
    )->errors()->first();

    $message = $render('App :attribute / :requirement');
    expect($message)->not->toContain('synthetic-canary')
        ->and($message)->toBe('App a:input / a valid CNP')
        ->and($render('App :input / :requirement'))->toBe('App synthetic-canary / a valid CNP');
});

it('passes a valid CNP, plain and tagged', function (): void {
    $validation = laravelValidation();
    $adultMale = Cnp::fake(gender: Gender::Male, minAge: 30, maxAge: 30, seed: 5)->value;

    expect($validation->make(['cnp' => $adultMale], ['cnp' => 'required|cnp:'])->passes())->toBeTrue()
        ->and($validation->make(['cnp' => $adultMale], ['cnp' => 'required|cnp'])->passes())->toBeTrue()
        ->and($validation->make(['cnp' => $adultMale], ['cnp' => 'cnp:adult,male'])->passes())->toBeTrue();
});

/** Dedicated provider alone, without the generic provider or full Laravel application. */
function localizedCnpFactory(): Factory
{
    $container = new Container();
    Container::setInstance($container);
    $translator = new Translator(new \Illuminate\Translation\FileLoader(new \Illuminate\Filesystem\Filesystem(), __DIR__), 'ro');
    $translator->setFallback('en');
    $container->instance('translator', $translator);
    $factory = new Factory($translator, $container);
    $container->instance('validator', $factory);
    Facade::setFacadeApplication($container);
    (new CnpServiceProvider($container))->boot();

    return $factory;
}

it('localizes each complete requirement and keeps custom wrappers and retired tags', function (string $tags, string $requirement): void {
    $factory = localizedCnpFactory();
    $rule = 'cnp:allow-nif,no-nif,'.$tags;
    expect(cnpMessage($factory, '?', $rule))->toBe('Câmpul cnp trebuie să conțină '.$requirement.'.')
        ->and(cnpMessage($factory, '?', $rule, ['cnp.cnp' => ':requirement / :attribute']))->toBe($requirement.' / cnp');
})->with([
    ['', 'un CNP valid'],
    ['adult', 'un CNP valid al unei persoane cu vârsta de cel puțin 18 ani'],
    ['minor', 'un CNP valid al unei persoane cu vârsta de cel mult 17 ani'],
    ['adult,minor', 'un CNP valid al unei persoane cu vârsta de cel puțin 18 ani și de cel mult 17 ani'],
    ['male', 'un CNP valid al unei persoane de sex masculin'],
    ['male,adult', 'un CNP valid al unei persoane de sex masculin cu vârsta de cel puțin 18 ani'],
    ['male,minor', 'un CNP valid al unei persoane de sex masculin cu vârsta de cel mult 17 ani'],
    ['male,minor,adult', 'un CNP valid al unei persoane de sex masculin cu vârsta de cel puțin 18 ani și de cel mult 17 ani'],
    ['female', 'un CNP valid al unei persoane de sex feminin'],
    ['female,adult', 'un CNP valid al unei persoane de sex feminin cu vârsta de cel puțin 18 ani'],
    ['female,minor', 'un CNP valid al unei persoane de sex feminin cu vârsta de cel mult 17 ani'],
    ['male, FEMALE,minor,adult', 'un CNP valid al unei persoane de sex feminin cu vârsta de cel puțin 18 ani și de cel mult 17 ani'],
]);

it('reports dedicated failures through the live locale while retaining direct English helpers', function (): void {
    $factory = localizedCnpFactory();
    $now = new DateTimeImmutable('2026-06-15');
    $male = '1850314011238';
    $female = '2901105224561';
    $max = new CnpRule(maxAge: 1, now: $now);
    expect(CnpServiceProvider::MESSAGE)->toBe('The :attribute must be :requirement.')
        ->and($max->failureMessage($male))->toBe('The :attribute must encode an age of at most 1.')
        ->and($max->requirement())->toBe('a valid CNP that encodes an age of at most 1');

    foreach ([
        [new CnpRule(), 42, 'Câmpul id trebuie să conțină un șir de caractere.'],
        [new CnpRule(), 'bad', 'Câmpul id nu conține un CNP valid.'],
        [new CnpRule(gender: Gender::Female, minAge: 50, now: $now), $male, 'CNP-ul din câmpul id trebuie să indice sexul feminin.'],
        [new CnpRule(gender: Gender::Male), $female, 'CNP-ul din câmpul id trebuie să indice sexul masculin.'],
        [new CnpRule(minAge: 42, now: $now), $male, 'Pentru câmpul id, vârsta minimă admisă (în ani) este 42.'],
        [$max, $male, 'Pentru câmpul id, vârsta maximă admisă (în ani) este 1.'],
        [new CnpRule(), str_repeat('x', 129), 'Valoarea din câmpul id este prea lungă pentru a fi verificată.'],
    ] as [$rule, $value, $expected]) {
        expect($factory->make(['id' => $value], ['id' => [$rule]])->errors()->first())->toBe($expected);
    }
    $factory->getTranslator()->setLocale('en');
    expect($factory->make(['id' => $male], ['id' => [$max]])->errors()->first())->toBe('The age calculated from id must be at most 1.');
    $factory->getTranslator()->setLocale('ro');
    expect($factory->make(['id' => $male], ['id' => [$max]], ['id.'.CnpRule::class => 'Custom :attribute'])->errors()->first())
        ->toBe('Custom id');
});

it('keeps refusal separate from requirements across wildcard fields and repeated calls', function (): void {
    $factory = localizedCnpFactory();
    expect($factory->make(['id' => 42], ['id' => 'cnp:adult'])->errors()->first())
        ->toBe('Câmpul id trebuie să conțină un șir de caractere.');
    $large = str_repeat('x', 129);
    $failure = 'Valoarea din câmpul items.a.b* este prea lungă pentru a fi verificată.';
    $ordinary = 'Câmpul items.test trebuie să conțină un CNP valid.';
    $validator = $factory->make(['items' => ['a.b*' => $large, 'test' => '?']], ['items.*' => 'cnp']);
    expect($validator->errors()->all())->toBe([$failure, $ordinary]);
    $validator->setData(['items' => ['a.b*' => '?', 'test' => $large]]);
    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->all())->toBe([
            'Câmpul items.a.b* trebuie să conțină un CNP valid.',
            'Valoarea din câmpul items.test este prea lungă pentru a fi verificată.',
        ])
        ->and(cnpMessage($factory, $large, 'cnp:adult', ['cnp.cnp' => 'App :attribute / :requirement']))->toBe('App cnp / un CNP valid al unei persoane cu vârsta de cel puțin 18 ani');
    $factory->getTranslator()->addLines(['validation.types.ro.cnp.input_too_large' => 'Limits :attribute.'], 'ro', 'stdnum');
    expect(cnpMessage($factory, $large, 'cnp:adult'))->toBe('Limits cnp.');
});
