<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Validator;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\Symfony\Serializer\IdentifierNormalizer;
use Stdnum\Symfony\Serializer\IdentifierSerializationException;
use Stdnum\Symfony\Serializer\SerializationConfigurationException;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\JsonSerializableNormalizer;
use Symfony\Component\Serializer\Serializer;

function identifierSerializer(): Serializer
{
    return new Serializer([new IdentifierNormalizer(), new JsonSerializableNormalizer()], [new JsonEncoder()]);
}

function serializerSamples(): array
{
    return array_map(static fn (string $class, array $row): array => [$class, $row], array_keys(IdentifierSamples::all()), array_values(IdentifierSamples::all()));
}

it('provides the opt-in normalizer and exact positive registry population', function (): void {
    expect(class_exists(IdentifierNormalizer::class))->toBeTrue();
    $normalizer = new IdentifierNormalizer();
    expect(array_keys(IdentifierSamples::all()))->toBe(array_column(Registry::all(), 'class'))
        ->and($normalizer->getSupportedTypes(null))->toBe(array_fill_keys(array_column(Registry::all(), 'class'), true))
        ->and($normalizer->getSupportedTypes('json'))->toBe($normalizer->getSupportedTypes(null));
});

it('serializes and roundtrips every exact registered identifier without expansion', function (string $class, array $row): void {
    $codec = new IdentifierCodec($class, now: IdentifierSamples::now());
    $value = $codec->parse($row['valid']);
    $normalizer = new IdentifierNormalizer();
    $serializer = identifierSerializer();
    $format = (new ReflectionMethod($class, 'format'))->getParameters()[0]->getType()->getName();
    $masked = $class === \Stdnum\EU\Vat::class ? str_repeat('*', strlen($row['canonical'])) : $value->format(constant($format.'::Masked'));
    expect($normalizer->supportsNormalization($value))->toBeTrue()
        ->and($normalizer->supportsDenormalization($row['canonical'], $class))->toBeTrue()
        ->and($serializer->normalize($value))->toBe($row['canonical'])
        ->and($serializer->normalize($value, context: ['stdnum_representation' => 'masked']))->toBe($masked)
        ->and($serializer->serialize($value, 'json'))->toBe(json_encode($row['canonical']))
        ->and($serializer->normalize($value, context: ['stdnum_representation' => 'canonical']))->toBe($row['canonical']);
    expect(fn () => $normalizer->denormalize($masked, $class))->toThrow(IdentifierSerializationException::class);
    foreach ($format::cases() as $case) {
        expect($serializer->normalize($value, context: ['stdnum_representation' => $case]))->toBe($value->format($case));
        expect($serializer->normalize($value, context: ['stdnum_representation' => strtolower($case->name)]))->toBe($value->format($case));
    }
    $json = $serializer->serialize($value, 'json', ['stdnum_representation' => 'canonical']);
    $parameters = array_column((new ReflectionMethod($class, 'parse'))->getParameters(), 'name');
    $options = in_array('now', $parameters, true) ? ['now' => IdentifierSamples::now()] : [];
    $restored = $serializer->deserialize($json, $class, 'json', ['stdnum_options' => $options]);
    expect($restored::class)->toBe($class)->and($restored->compact())->toBe($row['canonical']);
})->with(serializerSamples());

it('rejects invalid data per type without a raw value or chained core exception', function (string $class, array $row): void {
    $normalizer = new IdentifierNormalizer();
    foreach ([$row['invalid'], '', str_repeat('7', 129), 17, true, [], null, new class () implements Stringable {
        public function __toString(): string
        {
            return '11111110';
        }
    }] as $input) {
        try {
            $normalizer->denormalize($input, $class);
            test()->fail('Invalid input must not be swallowed.');
        } catch (IdentifierSerializationException $exception) {
            expect($exception->getPrevious())->toBeNull()
                ->and($exception->type)->toBe(Registry::idFor($class))
                ->and($exception->getMessage())->not->toContain($row['invalid']);
        }
    }
    $wrong = (new IdentifierCodec($class === \Stdnum\RO\Cnp\Cnp::class ? 'pl.pesel' : 'ro.cnp', now: IdentifierSamples::now()))
        ->parse(IdentifierSamples::all()[$class === \Stdnum\RO\Cnp\Cnp::class ? \Stdnum\PL\Pesel\Pesel::class : \Stdnum\RO\Cnp\Cnp::class]['valid']);
    try {
        $normalizer->denormalize($wrong, $class);
        test()->fail('Another registered class must not be coerced.');
    } catch (IdentifierSerializationException $exception) {
        expect($exception->reason)->toBe('wrong_identifier_type');
    }
})->with(serializerSamples());

it('does not intercept unrelated objects or load a selector as a class', function (): void {
    $normalizer = new IdentifierNormalizer();
    $calls = [];
    $autoload = static function (string $class) use (&$calls): void {
        $calls[] = $class;
    };
    spl_autoload_register($autoload);
    try {
        expect($normalizer->supportsNormalization(new stdClass()))->toBeFalse()
            ->and($normalizer->supportsNormalization(null))->toBeFalse()
            ->and($normalizer->supportsDenormalization('11111110', 'Untrusted\\Holder'))->toBeFalse()
            ->and($normalizer->supportsDenormalization('11111110', 'ro.vat'))->toBeFalse();
        foreach (['Untrusted\\Holder', 'ro.vat', Validator::class, '\\'.\Stdnum\RO\Vat::class] as $target) {
            expect(fn () => $normalizer->denormalize('11111110', $target))->toThrow(SerializationConfigurationException::class);
        }
        expect($calls)->toBe([]);
    } finally {
        spl_autoload_unregister($autoload);
    }
});

it('validates representation and trusted native context without caching context decisions', function (): void {
    $normalizer = new IdentifierNormalizer();
    $object = new \Stdnum\RO\Vat('11111110');
    expect($normalizer->normalize($object, context: ['stdnum_representation' => \Stdnum\RO\VatFormat::Separated]))->toBe($object->format(\Stdnum\RO\VatFormat::Separated));
    foreach ([['stdnum_representation' => 'unknown'], ['stdnum_representation' => null], ['stdnum_representation' => \Stdnum\DE\VatFormat::Masked], ['stdnum_type' => 'pl.pesel'], ['stdnum_type' => 'Untrusted\\Holder'], ['stdnum_options' => ['allowArtificial' => true]], ['stdnum_options' => null], ['stdnum_metadata' => ['getBirthDate']]] as $context) {
        expect($normalizer->supportsNormalization($object, context: $context))->toBeTrue()
            ->and($normalizer->supportsDenormalization('11111110', $object::class, context: $context))->toBeTrue();
        expect(fn () => $normalizer->normalize($object, context: $context))->toThrow(SerializationConfigurationException::class);
        expect(fn () => $normalizer->denormalize('11111110', $object::class, context: $context))->toThrow(SerializationConfigurationException::class);
    }
    expect($normalizer->denormalize('11111110', $object::class, context: ['stdnum_type' => 'ro.vat'])->compact())->toBe('11111110');
    $temporary = $normalizer->denormalize('131052-900W', \Stdnum\FI\Hetu::class, context: ['stdnum_options' => ['allowArtificial' => true]]);
    expect($temporary::class)->toBe(\Stdnum\FI\Hetu::class);
    expect(fn () => $normalizer->denormalize('******10', $object::class))->toThrow(IdentifierSerializationException::class);
    expect(fn () => $normalizer->denormalize('11111110', $object::class, context: ['stdnum_representation' => 'masked']))->toThrow(SerializationConfigurationException::class);
    $untranslated = new class () implements \Symfony\Contracts\Translation\TranslatorInterface {
        public function trans(string $id, array $parameters = [], ?string $domain = null, ?string $locale = null): string
        {
            return $id;
        }
        public function getLocale(): string
        {
            return 'zz';
        }
    };
    try {
        (new IdentifierNormalizer(translator: $untranslated))->denormalize('11111111', \Stdnum\RO\Vat::class);
        test()->fail('An untranslated catalogue must still reject invalid data.');
    } catch (IdentifierSerializationException $exception) {
        expect($exception->getMessage())->toBe('The identifier has an invalid checksum.')
            ->and($exception->reason)->toBe('invalid_checksum');
    }

});

it('protects all library frames and safe errors when trace arguments are enabled', function (): void {
    $oldIgnore = ini_set('zend.exception_ignore_args', '0');
    $oldLength = ini_set('zend.exception_string_param_max_len', '1000000');
    $raw = '1850327414660';
    try {
        try {
            (new IdentifierNormalizer())->denormalize($raw, \Stdnum\RO\Cnp\Cnp::class, context: ['application_input' => $raw]);
            test()->fail('The constructed bad checksum must fail.');
        } catch (IdentifierSerializationException $exception) {
            expect($exception->getPrevious())->toBeNull()->and((string) $exception)->not->toContain($raw);
            $count = 0;
            foreach ($exception->getTrace() as $frame) {
                if (! str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                    continue;
                }
                foreach ($frame['args'] ?? [] as $argument) {
                    expect($argument)->not->toBe($raw);
                    if ($argument instanceof SensitiveParameterValue) {
                        $count++;
                    }
                    if (is_array($argument)) {
                        expect($argument)->not->toHaveKey('application_input');
                    }
                }
            }
            expect($count)->toBeGreaterThan(0);
        }
    } finally {
        ini_set('zend.exception_ignore_args', (string) $oldIgnore);
        ini_set('zend.exception_string_param_max_len', (string) $oldLength);
    }
});

it('refuses numeric context keys as configuration and protects constructor and target traces', function (): void {
    $normalizer = new IdentifierNormalizer();
    expect(fn () => $normalizer->normalize(new \Stdnum\RO\Vat('11111110'), context: [123 => 'request-data']))->toThrow(SerializationConfigurationException::class);
    expect(fn () => $normalizer->denormalize('11111110', \Stdnum\RO\Vat::class, context: [123 => 'request-data']))->toThrow(SerializationConfigurationException::class);
});

it('protects invalid constructor representation and target arguments in actual traces', function (): void {
    $normalizer = new IdentifierNormalizer();
    $oldIgnore = ini_set('zend.exception_ignore_args', '0');
    $oldLength = ini_set('zend.exception_string_param_max_len', '1000000');
    $raw = '1850327414660';
    try {
        foreach ([static fn () => new IdentifierNormalizer(defaultRepresentation: $raw), static fn () => $normalizer->denormalize('11111110', $raw)] as $operation) {
            try {
                $operation();
                test()->fail('Unsafe setup values must be rejected.');
            } catch (SerializationConfigurationException $exception) {
                expect((string) $exception)->not->toContain($raw)->and($exception->getPrevious())->toBeNull();
                $protected = 0;
                foreach ($exception->getTrace() as $frame) {
                    if (! str_starts_with($frame['class'] ?? '', 'Stdnum\\')) {
                        continue;
                    }
                    foreach ($frame['args'] ?? [] as $arg) {
                        expect($arg)->not->toBe($raw);
                        if ($arg instanceof SensitiveParameterValue) {
                            $protected++;
                        }
                    }
                }
                expect($protected)->toBeGreaterThan(0);
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', (string) $oldIgnore);
        ini_set('zend.exception_string_param_max_len', (string) $oldLength);
    }
});

it('reports each invalid denormalized identifier at its own nested DTO property', function (): void {
    $serializer = new Serializer([
        new IdentifierNormalizer(),
        new \Symfony\Component\Serializer\Normalizer\ObjectNormalizer(propertyTypeExtractor: new \Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor()),
    ]);
    try {
        $serializer->denormalize(['customer' => ['vat' => '?', 'cnp' => false]], SerializerCustomerEnvelope::class, context: [
            \Symfony\Component\Serializer\Normalizer\DenormalizerInterface::COLLECT_DENORMALIZATION_ERRORS => true,
        ]);
        test()->fail('The two invalid fields must produce separate denormalization errors.');
    } catch (\Symfony\Component\Serializer\Exception\PartialDenormalizationException $exception) {
        $errors = method_exists($exception, 'getNotNormalizableValueErrors') ? $exception->getNotNormalizableValueErrors() : $exception->getErrors();
        expect($errors)->toHaveCount(2);
        foreach ($errors as $error) {
            $class = $error->type === 'ro.vat' ? \Stdnum\RO\Vat::class : \Stdnum\RO\Cnp\Cnp::class;
            expect($error)->toBeInstanceOf(IdentifierSerializationException::class)
                ->and($error->getPath())->toBeString()
                ->and($error->getExpectedTypes())->toBe(['string', $class])
                ->and($error->getPrevious())->toBeNull();
        }
        expect(array_map(static fn ($error) => $error->getPath(), $errors))->toEqualCanonicalizing(['customer.vat', 'customer.cnp']);
    }
});

final class SerializerCustomerEnvelope
{
    public SerializerCustomerIdentifiers $customer;
}

final class SerializerCustomerIdentifiers
{
    public \Stdnum\RO\Vat $vat;

    public \Stdnum\RO\Cnp\Cnp $cnp;
}

it('keeps derived fields out of scalar output when the host also discovers public getters', function (): void {
    // Synthetic leap-day vector from TemporalFieldsTest.
    $value = Stdnum\CN\Ric::parse('440524200002290424', now: new DateTimeImmutable('2000-02-29'));
    $host = [new Symfony\Component\Serializer\Normalizer\DateTimeNormalizer(), new Symfony\Component\Serializer\Normalizer\ObjectNormalizer()];
    $expanded = (new Serializer($host))->normalize($value);
    expect($expanded)->toHaveKeys(['birthDate', 'addressCode', 'sex']);

    $scalar = new Serializer([new IdentifierNormalizer(), ...$host], [new JsonEncoder()]);
    $restored = unserialize(serialize($value));
    expect($scalar->serialize($restored, 'json'))->toBe(json_encode($value->value()))
        ->and($scalar->normalize($restored, context: [IdentifierNormalizer::REPRESENTATION => 'masked']))
        ->toBe($value->format(Stdnum\CN\RicFormat::Masked))
        ->and($restored->getBirthDate()?->format('Y-m-d'))->toBe('2000-02-29');
});
