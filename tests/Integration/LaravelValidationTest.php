<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Container\Container;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Str;
use Illuminate\Translation\FileLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Laravel\Resources\IdentifierResourceConfigurationException;
use Stdnum\Laravel\Resources\IdentifierResourceException;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\Laravel\StdnumServiceProvider;
use Stdnum\Localization\BundledLocales;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\RO\Cnp\Laravel\CnpRule;
use Stdnum\RO\Cnp\Laravel\CnpServiceProvider;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;

function genericLaravel(string $locale = 'en'): Factory
{
    $container = new Container();
    Container::setInstance($container);
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication($container);
    $translator = new Translator(new FileLoader(new Filesystem(), __DIR__), $locale);
    $container->instance('translator', $translator);
    $factory = new Factory($translator, $container);
    $container->instance('validator', $factory);
    (new StdnumServiceProvider($container))->boot();

    return $factory;
}

afterEach(function (): void {
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication(null);
    Container::setInstance(null);
});

it('uses the real Laravel rule contract with safe native reasons', function (): void {
    $factory = genericLaravel();
    $rule = IdentifierRule::for('ro.cnp', now: new DateTimeImmutable('2026-06-15 UTC'));
    expect($factory->make(['id' => '1850327414665'], ['id' => $rule])->passes())->toBeTrue()
        ->and($factory->make(['id' => '1850314011233'], ['id' => $rule])->errors()->first('id'))
        ->toBe('The id has an invalid checksum.')
        ->and($rule->failureCode('1850314011233'))->toBe('invalid_checksum')
        ->and($rule->failureCode(1850327414665))->toBe('invalid_type')
        ->and($rule->failureCode(Cnp::parse('1850327414665')))->toBeNull();
});

it('registers the generic extension and message replacer on the actual factory', function (): void {
    $factory = genericLaravel();
    $extensions = (new ReflectionProperty($factory, 'extensions'))->getValue($factory);
    $replacers = (new ReflectionProperty($factory, 'replacers'))->getValue($factory);
    expect($extensions)->toHaveKey('stdnum')
        ->and($replacers)->toHaveKey('stdnum');
});

it('protects wildcard request keys in retained outcomes', function (): void {
    $factory = genericLaravel();
    $privateKey = 'synthetic-private-request-key';
    $validator = $factory->make(['ids' => [$privateKey => 'bad']], ['ids.*' => 'stdnum:ro.vat']);
    expect($validator->fails())->toBeTrue();
    $extension = (new ReflectionProperty($factory, 'extensions'))->getValue($factory)['stdnum'];
    $bridge = (new ReflectionFunction($extension))->getClosureThis();
    $outcomes = (new ReflectionProperty($bridge, 'outcomes'))->getValue($bridge);
    expect(json_encode($outcomes[$validator], JSON_THROW_ON_ERROR))->not->toContain($privateKey);
});

it('protects wildcard request keys in callback traces', function (): void {
    $factory = genericLaravel();
    $privateKey = 'synthetic-private-request-key';
    $previous = ini_set('zend.exception_ignore_args', '0');
    $seen = 0;
    try {
        $factory->make(['ids' => [$privateKey => 'bad']], ['ids.*' => 'stdnum:ro.unknown'])->passes();
        $this->fail('Unknown selector must remain a configuration failure.');
    } catch (InvalidArgumentException $exception) {
        foreach ($exception->getTrace() as $frame) {
            if (($frame['class'] ?? null) === \Stdnum\Laravel\Validation\DeclarativeRule::class && $frame['function'] === 'validate') {
                $seen++;
                expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
        expect($seen)->toBe(1);
    } finally {
        ini_set('zend.exception_ignore_args', $previous);
    }
});

it('forwards the clock and revalidates temporal objects under the selected policy', function (array $row): void {
    $before = (new DateTimeImmutable($row['birth'].' UTC'))->modify('-1 day');
    $codec = new IdentifierCodec($row['class'], now: IdentifierSamples::now());
    $object = $codec->parse($row['value']);
    $rule = IdentifierRule::for($row['class'], now: $before);
    expect($rule->failureCode($row['value']))->not->toBeNull()
        ->and($rule->failureCode($object))->not->toBeNull()
        ->and(IdentifierRule::for($row['class'], now: IdentifierSamples::now())->failureCode($row['value']))->toBeNull();
})->with(fn (): array => array_map(static fn (array $row): array => [$row], IdentifierSamples::temporal()));

it('accepts the native exceptional formats and options without country adapter maps', function (array $row): void {
    expect(IdentifierRule::for($row['class'], options: $row['options'], now: IdentifierSamples::now())->failureCode($row['value']))->toBeNull();
})->with(fn (): array => array_map(static fn (array $row): array => [$row], IdentifierSamples::exceptional()));

it('preserves application catalogue precedence and deterministic language fallbacks', function (): void {
    $factory = genericLaravel('ro');
    $translator = Container::getInstance()->make('translator');
    $translator->addLines(['validation.stdnum' => 'Application :attribute.'], 'ro');
    expect($factory->make(['id' => 'bad'], ['id' => 'stdnum:ro.vat'])->errors()->first('id'))->toBe('Application id.');
    $translator->addLines(['validation.custom.id.stdnum' => 'Field :attribute.'], 'ro');
    expect($factory->make(['id' => 'bad'], ['id' => 'stdnum:ro.vat'])->errors()->first('id'))->toBe('Field id.');
    $translator->addLines(['validation.types.ro.cnp.invalid_checksum' => 'Type override :attribute.'], 'ro', 'stdnum');
    expect($factory->make(['id' => '1850314011233'], ['id' => IdentifierRule::for('ro.cnp')])->errors()->first('id'))->toBe('Type override id.');
    $fallback = genericLaravel('unavailable_locale');
    expect($fallback->make(['id' => '1850314011233'], ['id' => 'stdnum:ro.cnp'])->errors()->first('id'))->toBe('The id has an invalid checksum.');
});

it('preserves declarative presence behavior and custom message precedence', function (): void {
    $factory = genericLaravel();
    foreach ([[], ['id' => null], ['id' => '']] as $data) {
        expect($factory->make($data, ['id' => 'nullable|stdnum:ro.vat'])->passes())->toBeTrue()
            ->and($factory->make($data, ['id' => 'required|stdnum:ro.vat'])->passes())->toBeFalse();
    }
    expect($factory->make([], ['id' => 'sometimes|stdnum:ro.vat'])->passes())->toBeTrue()
        ->and($factory->make(['id' => []], ['id' => 'stdnum:ro.vat'])->passes())->toBeFalse()
        ->and($factory->make(['id' => 'bad'], ['id' => 'stdnum:ro.vat'], ['id.stdnum' => 'Custom :attribute.'])->errors()->first('id'))->toBe('Custom id.');
});

it('keeps reasons separate across fields, repeated validation and validators', function (): void {
    $factory = genericLaravel('ro');
    $a = $factory->make(['a' => '1850314011233', 'b' => []], ['a' => 'stdnum:ro.cnp', 'b' => 'stdnum:ro.cnp']);
    expect($a->errors()->first('a'))->toBe('Suma de control pentru câmpul a este incorectă.')
        ->and($a->errors()->first('b'))->toBe('Valoarea din câmpul b are un tip incorect.');
    $a->setData(['a' => [], 'b' => '1850314011233']);
    expect($a->fails())->toBeTrue();
    expect($a->errors()->first('a'))->toContain('tip incorect')
        ->and($a->errors()->first('b'))->toContain('Suma de control')
        ->and($factory->make(['a' => '1850327414665'], ['a' => 'stdnum:ro.cnp'])->passes())->toBeTrue();
});

it('rejects declarative option languages and unsafe configuration', function (string $rule): void {
    genericLaravel()->make(['id' => 'bad'], ['id' => $rule])->passes();
})->with(['stdnum', 'stdnum:ro.cnp,now', 'stdnum:DateTime', 'stdnum:ro.cui'])->throws(InvalidArgumentException::class);

it('validates every registered type through both real Laravel pathways', function (string $class, array $sample): void {
    $factory = genericLaravel();
    $id = Registry::idFor($class);
    $object = (new IdentifierCodec($id, now: IdentifierSamples::now()))->parse($sample['valid']);
    foreach ([IdentifierRule::for($id, now: IdentifierSamples::now()), 'stdnum:'.$id] as $rule) {
        foreach ([$sample['valid'], $sample['normalized'], $object] as $value) {
            expect($factory->make(['id' => $value], ['id' => [$rule]])->passes())->toBeTrue();
        }
        foreach ([$sample['invalid'], 1, false, ['value' => $sample['valid']], new stdClass(), new class () implements Stringable {
            public function __toString(): string
            {
                return '1850327414665';
            }
        }] as $value) {
            expect($factory->make(['id' => $value], ['id' => [$rule]])->fails())->toBeTrue();
        }
    }
})->with(fn (): array => array_map(static fn (string $class, array $sample): array => [$class, $sample], array_keys(IdentifierSamples::all()), array_values(IdentifierSamples::all())));

it('keeps the specific reason for request keys containing dots or asterisks', function (): void {
    $factory = genericLaravel();
    $invalid = 'DE44000000010000000002';
    foreach (['k1', 'a.b', 'a*b', 'a.b*c'] as $key) {
        $data = ['items' => [$key => ['iban' => $invalid], 'valid' => ['iban' => 'DE83314159260002718281']]];
        $declarative = $factory->make($data, ['items.*.iban' => 'stdnum:global.iban']);
        $object = $factory->make($data, ['items.*.iban' => [IdentifierRule::for('global.iban')]]);
        expect($declarative->errors()->all())->toBe(["The items.$key.iban has an invalid checksum."])
            ->and($object->errors()->all())->toBe($declarative->errors()->all());
    }
    expect($factory->make(['items' => ['a.b' => ['iban' => 'DE89']]], ['items.*.iban' => 'stdnum:global.iban'])->errors()->first())
        ->toBe('The items.a.b.iban has an invalid length.');
});

it('formats translated reason text with Laravel wildcard positions and attribute case', function (): void {
    $factory = genericLaravel('ro');
    $factory->getTranslator()->addLines([
        'validation.types.ro.vat.invalid_format' => ':Attribute # :position (:index)',
    ], 'ro', 'stdnum');
    $data = ['items' => [['id' => '?'], ['id' => '?']]];
    $rule = ['items.*.id' => 'stdnum:ro.vat'];
    $labels = ['items.*.id' => 'field :position'];
    expect($factory->make($data, $rule, [], $labels)->errors()->first('items.1.id'))
        ->toBe('Field 2 # 2 (1)')
        ->and($factory->make($data, $rule, ['items.*.id.stdnum' => 'Custom :position'], $labels)->errors()->first('items.1.id'))
        ->toBe('Custom 2');
});

it('prevents wildcard keys injecting :input into package messages and preserves trusted labels', function (string $key, string $rule, string $locale): void {
    $factory = genericLaravel($locale);
    (new CnpServiceProvider(Container::getInstance()))->boot();
    $data = ['rows' => [$key => 'synthetic-canary']];
    $rules = ['rows.*' => [match ($rule) {
        IdentifierRule::class => IdentifierRule::for('ro.cnp'),
        CnpRule::class => new CnpRule(),
        default => $rule,
    }]];
    $errors = $factory->make($data, $rules)->errors();
    expect($errors->keys())->toBe(['rows.'.$key])
        ->and($errors->first())->not->toContain('synthetic-canary')
        ->and($errors->first())->toContain($locale === 'ro' ? 'identificator' : 'identifier');
    $trusted = $factory->make($data, $rules, [], ['rows.'.$key => 'account']);
    expect($trusted->errors()->first())->toContain('account');
})->with([':input', ':Input', ':INPUT', 'a:input', 'a.:input*b', ':ATTRIBUTEinput:', ':Attributeinput:', ':Attributenput:i'])->with([
    IdentifierRule::class,
    'generic string' => 'stdnum:ro.cnp',
    CnpRule::class,
    'dedicated string' => 'cnp',
])->with(['en', 'ro']);

function historicalLaravel(string $locale): Factory
{
    $factory = genericLaravel($locale);
    (new CnpServiceProvider(Container::getInstance()))->boot();
    // Model only the historical passes involved. Use real wildcard expansion,
    // display names, value lookup, validation, message selection and replacers.
    $factory->resolver(static fn (...$args) => new class (...$args) extends Validator {
        public function makeReplacements($message, $attribute, $rule, $parameters): string
        {
            $label = $this->getDisplayableAttribute($attribute);
            $message = str_replace(':attribute', $label, $message);
            $message = str_replace(':ATTRIBUTE', Str::upper($label), $message);
            $message = str_replace(':Attribute', Str::ucfirst($label), $message);
            $message = $this->replaceInputPlaceholder($message, $attribute);
            $name = Str::snake($rule);

            return isset($this->replacers[$name])
                ? $this->callReplacer($message, $attribute, $name, $parameters, $this)
                : $message;
        }
    });

    return $factory;
}

it('renders each bundled catalogue and all twelve CNP summaries through Laravel', function (string $locale): void {
    $factory = genericLaravel($locale);
    (new CnpServiceProvider(Container::getInstance()))->boot();
    $translator = $factory->getTranslator();
    $catalogue = require BundledLocales::FILES[$locale];
    foreach ($catalogue as $key => $text) {
        expect($translator->get('stdnum::validation.'.$key))->toBe($text);
    }

    $render = static fn (string $rule, array $messages = []): string => $factory->make(
        ['id' => 'synthetic-canary'],
        ['id' => $rule],
        $messages,
    )->errors()->first();
    expect($render('stdnum:ro.cnp'))->toBe(str_replace(':attribute', 'id', $catalogue['invalid_format']))
        ->and((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())
        ->toBe(str_replace(':attribute', $catalogue['resource_label'], $catalogue['invalid_type']));

    foreach (['any' => '', 'male' => 'male', 'female' => 'female'] as $sex => $tag) {
        foreach (['none' => '', 'min' => 'adult', 'max' => 'minor', 'both' => 'adult,minor'] as $bounds => $ages) {
            $tags = trim($tag.','.$ages, ',');
            $rule = $tags === '' ? 'cnp' : 'cnp:'.$tags;
            $phrase = strtr($catalogue["cnp_requirement_{$sex}_$bounds"], [':min_age' => '18', ':max_age' => '17']);
            expect($render($rule))->toBe(strtr($catalogue['cnp_summary'], [':attribute' => 'id', ':requirement' => $phrase]))
                ->and($render($rule, ['id.cnp' => 'App :requirement']))->toBe('App '.$phrase);
        }
    }
})->with(fn (): array => array_keys(BundledLocales::FILES));

it('protects defaults under successive Laravel attribute and input passes', function (string $key, string $locale): void {
    $factory = historicalLaravel($locale);
    $catalogue = require BundledLocales::FILES[$locale];
    $attribute = 'rows.'.$key;
    $labels = ['rows.*' => 'account:code'];
    $data = ['rows' => [$key => 'synthetic-canary']];
    if (str_starts_with($key, 'a.')) {
        // A decoded literal dot causes Laravel to normalize the name and look up a nested value.
        $data['rows']['a'] = [substr($key, 2) => 'synthetic-canary'];
        $labels = [$attribute => 'account:code'];
    }
    foreach ([IdentifierRule::for('ro.cnp'), 'stdnum:ro.cnp', new CnpRule(), 'cnp', 'cnp:adult'] as $rule) {
        $rules = ['rows.*' => [$rule]];
        $validator = $factory->make($data, $rules);
        // Positive control: an unprotected template discloses the synthetic value.
        expect($validator->makeReplacements(':attribute', $attribute, '', []))->toContain('synthetic-canary');
        $message = $validator->errors()->first($attribute);
        expect($message)->not->toContain('synthetic-canary')
            ->and($message)->toContain($catalogue['resource_label']);
        $trusted = $factory->make($data, $rules, [], $labels);
        expect($trusted->errors()->first($attribute))->toContain('account:code');
    }
})->with([':input', ':ATTRIBUTEinput:', ':Attributeinput:', ':Attributenput:i', "a.:in\u{2009}put"])->with(fn (): array => array_keys(BundledLocales::FILES));

it('keeps ordinary field names separate from every bundled Laravel template under historical interpolation', function (string $locale): void {
    $factory = historicalLaravel($locale);
    $catalogue = require BundledLocales::FILES[$locale];
    foreach (['input', 'nput', 'put', 'ut', 't'] as $attribute) {
        $validator = $factory->make([$attribute => 'synthetic-canary'], []);
        foreach ($catalogue as $key => $text) {
            if (str_starts_with($key, 'cnp_requirement_')) {
                $text = str_replace(':requirement', $text, $catalogue['cnp_summary']);
            } elseif (!str_contains($text, ':attribute') || $key === 'cnp_summary') {
                continue;
            }
            $template = strtr($text, [':min_age' => '18', ':max_age' => '17']);
            expect($validator->makeReplacements($template, $attribute, '', []))
                ->toBe(str_replace(':attribute', $attribute, $template));
        }
    }
})->with(fn (): array => array_keys(BundledLocales::FILES));

it('exposes unsafe template joins in the historical model with ordinary field names', function (string $rule, string $template, string $attribute, string $expected): void {
    $factory = historicalLaravel('en');
    // Controlled overrides bypass the generator to prove the risk it must exclude.
    $factory->getTranslator()->addLines([
        'validation.invalid_format' => $template,
        'validation.cnp_summary' => $template,
        'validation.cnp_requirement_any_none' => 'CNP x:inp',
    ], 'en', 'stdnum');
    expect($factory->make([$attribute => 'synthetic-canary'], [$attribute => $rule])->errors()->first())->toBe($expected);
})->with([
    ['stdnum:ro.cnp', 'x::attribute', 'input', 'xsynthetic-canary'],
    ['stdnum:ro.cnp', 'x:i:attribute', 'nput', 'xsynthetic-canary'],
    ['stdnum:ro.cnp', 'x:inp:attribute', 'ut', 'xsynthetic-canary'],
    ['stdnum:ro.cnp', 'x: :attribute', 'input', 'x: input'],
    ['cnp', ':requirement:attribute', 'ut', 'CNP xsynthetic-canary'],
    ['cnp', ':requirement :attribute', 'ut', 'CNP x:inp ut'],
]);

it('uses one translation context for object templates and their protected labels', function (): void {
    $factory = genericLaravel('ro');
    (new CnpServiceProvider(Container::getInstance()))->boot();
    $data = ['rows' => [':input' => '?']];
    $message = static fn ($rule, array $labels = []) => $factory->make($data, ['rows.*' => [$rule]], [], $labels)->errors()->first();
    Container::setInstance(null);
    $generic = IdentifierRule::for('ro.cnp');
    $dedicated = new CnpRule();
    expect($message($generic))->toBe('The identifier has an invalid format.')
        ->and($message($dedicated))->toBe('The identifier is not a valid CNP.')
        ->and($message($generic, ['rows.*' => 'account']))->toBe('The account has an invalid format.')
        ->and($message($dedicated, ['rows.*' => 'account']))->toBe('The account is not a valid CNP.');

    $containerTranslator = genericLaravel()->getTranslator();
    $containerTranslator->addLines(['validation.resource_label' => 'account number'], 'en', 'stdnum');
    expect($message($generic))->toBe('The account number has an invalid format.')
        ->and($message($dedicated))->toBe('The account number is not a valid CNP.')
        ->and($message('stdnum:ro.cnp'))->toBe('Câmpul identificator are un format incorect.')
        ->and($message('cnp'))->toBe('Câmpul identificator trebuie să conțină un CNP valid.');

    $containerTranslator->setLocale('ro');
    $factory->getTranslator()->setLocale('en');
    // Load the package group first. addLines alone would mark the whole group loaded.
    $containerTranslator->load('stdnum', 'validation', 'ro');
    $containerTranslator->addLines(['validation.cnp_invalid' => 'Verificați :attribute.'], 'ro', 'stdnum');
    expect($message($generic))->toBe('Câmpul identificator are un format incorect.')
        ->and($message($dedicated))->toBe('Verificați identificator.')
        ->and($factory->getTranslator()->getLocale())->toBe('en')
        ->and($containerTranslator->getLocale())->toBe('ro');
});

it('keeps :requirement literal in CNP attribute data while expanding the policy in the template', function (): void {
    $factory = genericLaravel();
    (new CnpServiceProvider(Container::getInstance()))->boot();
    $rules = ['rows.*' => 'cnp:adult'];
    $data = ['rows' => ['rows:requirement' => '?']];
    $requirement = 'a valid CNP for someone aged at least 18';
    expect($factory->make($data, $rules)->errors()->first())->toBe("The rows.rows:requirement must be $requirement.")
        ->and($factory->make($data, $rules, [], ['rows.*' => 'label:requirement'])->errors()->first())
        ->toBe("The label:requirement must be $requirement.")
        ->and($factory->make(['rows' => ['rows:requirement' => 42]], $rules)->errors()->first())
        ->toBe('The rows.rows:requirement must be a string.');

    $factory->getTranslator()->addLines(['validation.cnp_summary' => ':requirement / :Attribute / :position'], 'en', 'stdnum');
    $indexed = ['rows' => ['?']];
    expect($factory->make($indexed, $rules)->errors()->first())->toBe("$requirement / Rows.0 / 1")
        ->and($factory->make($indexed, $rules, ['rows.*.cnp' => 'App :attribute / :requirement / :input'])->errors()->first())
        ->toBe("App rows.0 / $requirement / ?");
});

it('requests a Resource label only for messages that use it', function (): void {
    $translator = genericLaravel('xx')->getTranslator();
    $translator->addLines([
        'validation.types.ro.cnp.invalid_context' => 'Check the configuration.',
        'validation.types.ro.cnp.invalid_type' => 'Check :attribute.',
    ], 'xx', 'stdnum');
    $missing = [];
    $translator->handleMissingKeysUsing(static function (string $key) use (&$missing): string {
        $missing[] = $key;

        return $key;
    });

    expect((new IdentifierResourceConfigurationException('invalid_context', 'ro.cnp'))->getMessage())
        ->toBe('Check the configuration.')
        ->and($missing)->toBe([])
        ->and((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('Check identifier.')
        ->and($missing)->toBe(['stdnum::validation.resource_label']);
});

it('substitutes Resource attribute cases once using the translated label', function (): void {
    $translator = genericLaravel('ro')->getTranslator();
    $translator->addLines([
        'validation.invalid_type' => ':Attribute / :attribute / :ATTRIBUTE',
        'validation.invalid_context' => ':ATTRIBUTE',
        'validation.resource_label' => 'înregistrare :attribute :ATTRIBUTE',
    ], 'ro', 'stdnum');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())
        ->toBe('Înregistrare :attribute :ATTRIBUTE / înregistrare :attribute :ATTRIBUTE / ÎNREGISTRARE :ATTRIBUTE :ATTRIBUTE')
        ->and((new IdentifierResourceConfigurationException('invalid_context', 'ro.cnp'))->getMessage())
        ->toBe('ÎNREGISTRARE :ATTRIBUTE :ATTRIBUTE');
});

it('uses the localized wildcard label in every attribute case and leaves ordinary field labels alone', function (): void {
    $factory = genericLaravel('ro');
    $factory->getTranslator()->addLines([
        'validation.types.ro.cnp.invalid_format' => ':Attribute / :ATTRIBUTE / :attribute',
        'validation.resource_label' => 'cod',
    ], 'ro', 'stdnum');
    foreach ([IdentifierRule::for('ro.cnp'), 'stdnum:ro.cnp'] as $rule) {
        $message = $factory->make(['rows' => [':input' => 'synthetic-canary']], ['rows.*' => [$rule]])->errors()->first();
        expect($message)->toBe('Cod / COD / cod');
        $custom = $factory->make(['id' => 'synthetic-canary'], ['id' => [$rule]], [], ['id' => ':input']);
        // Host patch versions differ on nested placeholders in trusted display names.
        $native = $custom->makeReplacements(':Attribute / :ATTRIBUTE / :attribute', 'id', '', []);
        expect($custom->errors()->first())->toBe($native);
    }
});

it('leaves explicit application input placeholders with Laravel', function (): void {
    $factory = genericLaravel();
    (new CnpServiceProvider(Container::getInstance()))->boot();
    foreach ([IdentifierRule::for('ro.cnp'), 'stdnum:ro.cnp', new CnpRule(), 'cnp'] as $rule) {
        $custom = 'id.'.(is_string($rule) ? explode(':', $rule)[0] : $rule::class);
        $validator = $factory->make(['id' => 'synthetic-canary'], ['id' => [$rule]], [$custom => 'App :attribute / :input']);
        expect($validator->errors()->first())->toBe('App id / synthetic-canary');
    }
});

it('localizes Resource labels on both data and configuration errors without masking invalid_type overrides', function (): void {
    $factory = genericLaravel('ro');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('Valoarea din câmpul identificator are un tip incorect.');
    $translator = $factory->getTranslator();
    $translator->addLines(['validation.invalid_type' => 'Tip :attribute.', 'validation.invalid_context' => 'Context :attribute.'], 'ro', 'stdnum');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('Tip identificator.')
        ->and((new IdentifierResourceConfigurationException('invalid_context', 'ro.cnp'))->getMessage())->toBe('Context identificator.');
    $translator->addLines(['validation.resource_label' => 'cod'], 'ro', 'stdnum');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('Tip cod.')
        ->and((new IdentifierResourceException('invalid_type'))->getMessage())->toBe('Câmpul cod trebuie să fie un obiect identificator de un tip înregistrat.');
    $translator->addLines([
        'validation.types.ro.cnp.invalid_type' => 'Tip CNP.',
        'validation.types.ro.cnp.invalid_context' => 'Context CNP.',
    ], 'ro', 'stdnum');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('Tip CNP.')
        ->and((new IdentifierResourceConfigurationException('invalid_context', 'ro.cnp'))->getMessage())->toBe('Context CNP.')
        ->and((new IdentifierResourceConfigurationException('invalid_context'))->getMessage())->toBe('Context cod.');
    $translator->setLocale('unexpected');
    $translator->setFallback('en');
    expect((new IdentifierResourceException('invalid_type', 'ro.cnp'))->getMessage())->toBe('The identifier has an incorrect input type.');
});

it('protects a decoded wildcard label when Laravel removes whitespace from its token', function (): void {
    $factory = genericLaravel();
    (new CnpServiceProvider(Container::getInstance()))->boot();
    $token = ":in\u{2009}put";
    $data = ['rows' => ["a.$token" => 'bad', 'a' => [$token => 'nested-canary']]];
    foreach ([IdentifierRule::for('ro.cnp'), 'stdnum:ro.cnp', new CnpRule(), 'cnp'] as $rule) {
        $error = $factory->make($data, ['rows.*' => [$rule]])->errors()->first("rows.a.$token");
        expect($error)->not->toContain('nested-canary')
            ->and($error)->toContain('identifier');
    }
});

it('separates native reasons from optional personal requirements on the Laravel field', function (): void {
    $factory = genericLaravel('ro');
    $at = new DateTimeImmutable('2023-02-28 23:59 -10:00');
    $requirements = new Stdnum\Semantic\PersonalRequirements($at, minAge: 23);
    $rule = IdentifierRule::for('pl.pesel', requirements: $requirements);
    $raw = '00222901536';
    $artificial = IdentifierRule::for('fi.hetu', ['allowArtificial' => true], requirements: $requirements);
    expect($rule->failureCode('00222901537'))->toBe('invalid_checksum')
        ->and($rule->failureCode('10410212711'))->toBe('invalid_date')
        ->and($rule->failureCode('55030148659'))->toBeNull()
        ->and($rule->failureCode(new Stdnum\PL\Pesel\Pesel($raw)))->toBe('requirement_mismatch')
        ->and($artificial->failureCode('131052-900W'))->toBe('requirement_unavailable')
        ->and($factory->make(['id' => null], ['id' => ['nullable', $rule]])->passes())->toBeTrue()
        ->and($factory->make(['id' => $raw], ['id' => $rule])->errors()->first('id'))
        ->toBe('id — Identificatorul nu îndeplinește cerința.')
        ->and(fn () => IdentifierRule::for('pl.pesel', options: ['now' => $at], now: $at, requirements: $requirements))->toThrow(InvalidArgumentException::class);
    $factory->getTranslator()->addLines(['validation.types.pl.pesel.requirement_mismatch' => 'Review :attribute.'], 'ro', 'stdnum');
    expect($factory->make(['id' => $raw], ['id' => $rule])->errors()->first('id'))->toBe('Review id.');
});

it('translates personal requirements through the Laravel catalogue', function (string $locale): void {
    $factory = genericLaravel($locale);
    $catalogue = require BundledLocales::FILES[$locale];
    $requirements = new Stdnum\Semantic\PersonalRequirements(new DateTimeImmutable('2023-02-28'), minAge: 23);
    $rule = IdentifierRule::for('pl.pesel', requirements: $requirements);
    $optional = IdentifierRule::for('fi.hetu', ['allowArtificial' => true], requirements: $requirements);
    $rtl = in_array($locale, ['ar', 'dv', 'fa', 'he', 'ps', 'ur'], true);
    $format = static fn (string $field, string $text): string => $rtl ? "$text ($field)" : "$field — $text";
    foreach ([[$rule, '00222901536', 'plain_requirement_mismatch'], [$optional, '131052-900W', 'plain_requirement_unavailable']] as [$check, $value, $key]) {
        $data = ['rows' => [':input' => $value]];
        $rules = ['rows.*' => [$check]];
        expect($factory->make($data, $rules)->errors()->first('rows.:input'))->toBe($format($catalogue['resource_label'], $catalogue[$key]))
            ->and($factory->make($data, $rules, [], ['rows.*' => 'Field A'])->errors()->first('rows.:input'))->toBe($format('Field A', $catalogue[$key]));
    }
})->with(fn (): array => array_keys(BundledLocales::FILES));

it('separates Laravel field labels from the plain contextual messages', function (): void {
    foreach (BundledLocales::FILES as $locale => $file) {
        $messages = require $file;
        foreach (['requirement_mismatch', 'requirement_unavailable'] as $key) {
            expect(substr_count($messages[$key], ':attribute'))->toBe(1, $locale)
                ->and($messages[$key])->toContain($messages['plain_'.$key]);
        }
    }
});
