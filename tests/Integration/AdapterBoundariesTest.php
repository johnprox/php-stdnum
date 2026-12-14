<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Illuminate\Container\Container;
use Illuminate\Translation\ArrayLoader as LaravelArrayLoader;
use Illuminate\Translation\Translator as LaravelTranslator;
use Illuminate\Validation\Validator as LaravelValidator;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Integration\IdentifierPresenter;
use Stdnum\Integration\InputTypeException;
use Stdnum\Integration\PresentationException;
use Stdnum\Laravel\Validation\DeclarativeRule;
use Stdnum\Laravel\Validation\Messages;
use Stdnum\RO\Vat;
use Stdnum\RO\VatFormat;
use Stdnum\Symfony\Form\DataTransformer\IdentifierToStringTransformer;
use Stdnum\Symfony\Form\Type\IdentifierType;
use Stdnum\Symfony\Serializer\IdentifierNormalizer;
use Stdnum\Symfony\Serializer\IdentifierSerializationException;
use Stdnum\Symfony\Serializer\SerializationConfigurationException;
use Stdnum\Symfony\Validator\Identifier;
use Stdnum\Symfony\Validator\IdentifierValidator;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Symfony\Component\Form\Forms;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Process\Process;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\ConstraintValidatorFactory;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Validation;

it('explains an invalid boundary value without disclosing it', function (): void {
    expect(fn () => (new IdentifierCodec('ro.vat'))->parse([]))
        ->toThrow(InputTypeException::class, 'The identifier must be a string or an object of the selected identifier type.')
        ->and(fn () => (new IdentifierPresenter())->fromString('ro.vat', '11111111'))
        ->toThrow(PresentationException::class, 'Identifier presentation failed (invalid_checksum).');
});

it('checks the concrete native option type before creating a temporal codec', function (): void {
    expect(fn () => new IdentifierCodec('ro.cnp', ['now' => VatFormat::Raw]))
        ->toThrow(InvalidArgumentException::class)
        ->and((new IdentifierCodec('ro.cnp', ['now' => new DateTimeImmutable('2026-06-15 UTC')]))->id)->toBe('ro.cnp');
});

it('preserves explicit Laravel translations and independent field failures', function (): void {
    $previous = Container::getInstance();
    $container = new Container();
    Container::setInstance($container);
    try {
        $translator = new class (new LaravelArrayLoader(), 'en') extends LaravelTranslator {
            public int $calls = 0;

            public function get($key, array $replace = [], $locale = null, $fallback = true)
            {
                ++$this->calls;

                return parent::get($key, $replace, $locale, $fallback);
            }
        };
        $translator->addLines([
            'validation.invalid_checksum' => 'Bad check digit for :attribute.',
            'validation.invalid_type' => 'Wrong input for :attribute.',
            'validation.invalid_identifier' => 'Invalid identifier.',
        ], 'en', 'stdnum');
        $container->instance('translator', new LaravelTranslator(new LaravelArrayLoader(), 'en'));
        $validator = new LaravelValidator($translator, [], []);
        $rule = new DeclarativeRule();
        expect($rule->validate('first', '11111111', ['ro.vat'], $validator))->toBeFalse()
            ->and($rule->validate('second', [], ['ro.vat'], $validator))->toBeFalse()
            ->and($rule->replace(':stdnum_message', 'first', 'stdnum', ['ro.vat'], $validator))->toBe('Bad check digit for first.')
            ->and($rule->replace(':stdnum_message', 'second', 'stdnum', ['ro.vat'], $validator))->toBe('Wrong input for second.')
            ->and($rule->replace(':stdnum_message', 'unknown', 'stdnum', ['ro.vat'], $validator))->toBe('Invalid identifier.')
            ->and(Messages::text('ro.vat', 'invalid_date', $translator))->toBe('Invalid identifier.');
        $translations = $translator->calls;
        expect($rule->replace('Application message.', 'first', 'stdnum', ['ro.vat'], $validator))->toBe('Application message.')
            ->and($translator->calls)->toBe($translations);
        $container->instance('translator', new stdClass());
        expect(Messages::text('ro.vat', 'invalid_checksum'))->toBe('The :attribute has an invalid checksum.');
    } finally {
        Container::setInstance($previous);
    }
})->skip(! class_exists(LaravelValidator::class), 'Optional Laravel Validator is absent.');

it('keeps identifier form defaults and rejects incompatible host options', function (): void {
    $resolver = new OptionsResolver();
    (new IdentifierType())->configureOptions($resolver);
    $defaults = $resolver->resolve(['identifier_type' => 'ro.vat']);
    expect($defaults)->toHaveKeys(['empty_data', 'invalid_message']);
    expect($defaults['empty_data'])->toBeNull()
        ->and($defaults['invalid_message'])->toBe('The value is not a valid identifier.');
    foreach (['identifier_type' => 23, 'identifier_options' => false, 'identifier_now' => 'today', 'identifier_format' => 'raw', 'trim' => true] as $key => $value) {
        expect(fn () => $resolver->resolve([$key => $value] + ['identifier_type' => 'ro.vat']))->toThrow(InvalidOptionsException::class);
    }
})->skip(! class_exists(Forms::class), 'Optional Symfony Form is absent.');

it('separates form transformation direction and machine reason from the public error', function (): void {
    $field = new IdentifierToStringTransformer('ro.vat');
    expect($field->reverseTransform(''))->toBeNull();
    foreach (['transform' => 'model_to_view', 'reverseTransform' => 'view_to_model'] as $method => $direction) {
        try {
            $field->$method([]);
            test()->fail('An array must fail identifier transformation.');
        } catch (TransformationFailedException $error) {
            expect($error->getMessage())->toBe("Identifier ro.vat $direction failed (invalid_type).")
                ->and($error->getInvalidMessage())->toBeNull();
        }
    }
})->skip(! class_exists(Forms::class), 'Optional Symfony Form is absent.');

it('accepts native editable serializer representations and rejects foreign formats and targets', function (): void {
    $normalizer = new IdentifierNormalizer(defaultRepresentation: 'canonical');
    $value = new Vat('11111110');
    expect($normalizer->normalize($value))->toBe('11111110')
        ->and($normalizer->normalize($value, context: [IdentifierNormalizer::REPRESENTATION => 'masked']))->toBe($value->format(VatFormat::Masked));
    try {
        $masked = new IdentifierNormalizer(defaultRepresentation: 'masked');
    } catch (Throwable $error) {
        test()->fail('An explicit masked default must be accepted: '.$error::class);
    }
    expect($masked->normalize($value))->toBe($value->format(VatFormat::Masked));
    foreach (['canonical', 'raw', VatFormat::Raw] as $format) {
        expect($normalizer->denormalize('11111110', Vat::class, context: [IdentifierNormalizer::REPRESENTATION => $format])->compact())->toBe('11111110');
    }
    foreach ([VatFormat::Masked, \Stdnum\DE\VatFormat::Raw, 123, 'Raw'] as $format) {
        expect(fn () => $normalizer->denormalize('11111110', Vat::class, context: [IdentifierNormalizer::REPRESENTATION => $format]))
            ->toThrow(SerializationConfigurationException::class, 'The identifier presentation format is not supported.');
    }
    foreach ([null, 'data', new stdClass()] as $target) {
        expect(fn () => $normalizer->normalize($target))->toThrow(SerializationConfigurationException::class, 'The target must match the registered identifier class exactly.');
    }
})->skip(! interface_exists(NormalizerInterface::class), 'Optional Symfony Serializer is absent.');

it('selects the most specific available Symfony validation and serialization message', function (array $messages, string $expected): void {
    $translator = new Translator('en');
    $translator->addLoader('array', new ArrayLoader());
    $translator->addResource('array', $messages, 'en', 'validators');
    $normalizer = new IdentifierNormalizer(translator: $translator);
    expect(fn () => $normalizer->denormalize('11111111', Vat::class))
        ->toThrow(IdentifierSerializationException::class, $expected);
    $factory = new ConstraintValidatorFactory([IdentifierValidator::class => new IdentifierValidator(translator: $translator)]);
    $validator = Validation::createValidatorBuilder()->setConstraintValidatorFactory($factory)->getValidator();
    expect((string) $validator->validate('11111111', new Identifier(type: 'ro.vat'))[0]->getMessage())->toBe($expected);
})->with([
    'type' => [['stdnum.types.ro.vat.invalid_checksum' => 'Type override.', 'stdnum.invalid_checksum' => 'Reason override.', 'stdnum.invalid_identifier' => 'Generic override.'], 'Type override.'],
    'reason' => [['stdnum.invalid_checksum' => 'Reason override.', 'stdnum.invalid_identifier' => 'Generic override.'], 'Reason override.'],
    'generic' => [['stdnum.invalid_identifier' => 'Generic override.'], 'Generic override.'],
])->skip(! class_exists(Validation::class) || ! interface_exists(NormalizerInterface::class) || ! class_exists(Translator::class), 'Optional Symfony components are absent.');

it('rejects an unrelated Symfony constraint before using its configuration', function (): void {
    expect(fn () => (new IdentifierValidator())->validate('11111110', new NotBlank()))->toThrow(UnexpectedTypeException::class);
})->skip(! class_exists(Validation::class), 'Optional Symfony Validator is absent.');

it('reads the bundled serializer catalogue and handles partial or unavailable installations', function (): void {
    expect(\Stdnum\Symfony\Serializer\Messages::text(null, 'invalid_checksum'))->toBe('The identifier has an invalid checksum.');
    $root = sys_get_temp_dir().'/stdnum-serializer-'.bin2hex(random_bytes(8));
    mkdir($root.'/Serializer', 0700, true);
    mkdir($root.'/translations');
    $source = dirname(__DIR__, 2).'/src/Symfony/Serializer/Messages.php';
    $catalogue = $root.'/translations/validators.en.xlf';
    $copy = $root.'/Serializer/Messages.php';
    try {
        file_put_contents($copy, file_get_contents($source));
        $probe = <<<'PHP'
            namespace Stdnum\Symfony\Serializer {
                function file_get_contents(string $path): string|false {
                    if ($GLOBALS['argv'][3] === 'remove-on-read') {
                        unlink($path);
                    }
                    return \file_get_contents($path);
                }
            }
            namespace {
                require $argv[1];
                require $argv[2];
                $diagnostic = false;
                set_error_handler(static function () use (&$diagnostic): bool {
                    $diagnostic = true;
                    return true;
                });
                try {
                    $result = Stdnum\Symfony\Serializer\Messages::text(null, 'invalid_checksum');
                } catch (Throwable $error) {
                    $result = $error::class;
                }
                echo json_encode([$result, $diagnostic], JSON_THROW_ON_ERROR);
            }
            PHP;
        $run = static function (string $mode = 'read') use ($probe, $copy): array {
            $process = new Process([PHP_BINARY, '-r', $probe, '--', dirname(__DIR__, 2).'/vendor/autoload.php', $copy, $mode]);

            return json_decode($process->mustRun()->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        };
        expect($run())->toBe([\Stdnum\MissingResourceException::class, false]);
        mkdir($catalogue);
        expect($run())->toBe([\Stdnum\MissingResourceException::class, false]);
        rmdir($catalogue);
        file_put_contents($catalogue, '<trans-unit id="invalid_identifier"><source>Invalid</source><target>The &apos;identifier&apos; is invalid.</target></trans-unit>');
        expect($run())->toBe(["The 'identifier' is invalid.", false]);
        // Removal after preflight can warn on the read. The caller still gets the named installation failure.
        expect($run('remove-on-read'))->toBe([\Stdnum\MissingResourceException::class, true]);
    } finally {
        if (is_dir($catalogue)) {
            rmdir($catalogue);
        } elseif (is_file($catalogue)) {
            unlink($catalogue);
        }
        unlink($copy);
        rmdir($root.'/translations');
        rmdir($root.'/Serializer');
        rmdir($root);
    }
});
