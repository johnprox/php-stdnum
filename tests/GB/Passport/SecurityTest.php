<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GB\InvalidPassportException;
use Stdnum\GB\Passport;
use Stdnum\GB\PassportFormat;

beforeEach(function (): void {
    expect(class_exists(Passport::class))->toBeTrue();
});

it('preserves canonical passport text and redacts diagnostic output', function (): void {
    $value = '000123456';
    foreach ([Passport::parse($value), clone Passport::parse($value)] as $number) {
        expect($number->format())->toBe($number->compact())->and((string) $number)->toBe($number->compact())
            ->and($number->jsonSerialize())->toBe($number->compact())->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe(json_encode($number->compact(), JSON_THROW_ON_ERROR))
            ->and(get_object_vars($number))->toBeEmpty()->and($number->value())->toBe($value)
            ->and($number->compact())->toBe($value)->and($number->format(PassportFormat::Raw))->toBe($value);
        ob_start();
        var_dump($number);
        $dump = ob_get_clean();
        foreach ([$dump, print_r($number, true), var_export($number, true)] as $rendered) {
            expect($rendered)->not->toContain($value)->and($rendered)->not->toContain('123456');
        }
        expect(unserialize(serialize($number))->compact())->toBe($number->compact());
    }
    $class = Passport::class;
    $marker = 'private-passport-payload-190465';
    $payload = 'O:'.strlen($class).':"'.$class.'":1:{s:6:"secret";s:'.strlen($marker).':"'.$marker.'";}';
    try {
        unserialize($payload, ['allowed_classes' => [$class]]);
        test()->fail('Sensitive passports must not be forged by native unserialization.');
    } catch (LogicException $exception) {
        expect((string) $exception)->not->toContain($marker);
    }
});

it('retains no rejected input in typed exceptions or their default renderings', function (): void {
    $previous = ini_set('zend.exception_ignore_args', '0');
    try {
        // Avoid digits used in other data set names. PHPUnit includes its result cache in the trace.
        foreach (['private-passport-input-190465', str_repeat('83', 4), str_repeat('7', 129)] as $input) {
            try {
                Passport::parse($input);
                test()->fail('Invalid passport input must throw a typed exception.');
            } catch (InvalidPassportException $exception) {
                expect($exception->value)->toBe('[redacted]')->and($exception->getPrevious())->toBeNull();
                foreach ([$exception->getMessage(), (string) $exception, $exception->getTraceAsString(), json_encode($exception, JSON_THROW_ON_ERROR),
                    print_r($exception, true), var_export($exception, true)] as $rendered) {
                    expect($rendered)->not->toContain($input);
                }
                $observed = 0;
                foreach ($exception->getTrace() as $frame) {
                    if (str_starts_with($frame['class'] ?? '', 'Stdnum\\') && isset($frame['args'][0])) {
                        $observed++;
                        expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
                    }
                }
                expect($observed)->toBeGreaterThan(0);
            }
        }
        foreach (['invalidFormat', 'invalidLength', 'inputTooLarge'] as $factory) {
            $error = InvalidPassportException::$factory('private-passport-input-190465');
            expect($error->value)->toBe('[redacted]')->and($error->getMessage())->not->toContain('private-passport-input-190465');
        }
    } finally {
        ini_set('zend.exception_ignore_args', $previous);
    }
});

it('marks all input-bearing passport methods and factories sensitive including actual wrong-typed calls', function (): void {
    foreach (['__construct', 'parse', 'tryParse', 'isValid', 'check'] as $method) {
        $parameters = (new ReflectionMethod(Passport::class, $method))->getParameters();
        expect(array_column($parameters, 'name'))->toBe(['value'])
            ->and($parameters[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    foreach (['invalidFormat', 'invalidLength', 'inputTooLarge', 'retainedInput'] as $factory) {
        expect((new ReflectionMethod(InvalidPassportException::class, $factory))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    $method = new ReflectionMethod(Passport::class, 'fake');
    expect($method->isPublic())->toBeTrue()->and($method->isStatic())->toBeTrue()->and((string) $method->getReturnType())->toBe('static');
    $parameters = $method->getParameters();
    expect(array_column($parameters, 'name'))->toBe(['seed', 'now']);
    foreach ($parameters as $index => $parameter) {
        expect((string) $parameter->getType())->toBe(['?int', '?DateTimeImmutable'][$index])
            ->and($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull()
            ->and($parameter->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach (['parse', 'tryParse', 'isValid', 'check'] as $method) {
            try {
                Passport::$method(['private-passport-input-190465']);
                test()->fail('A passport number must remain a typed string.');
            } catch (TypeError $exception) {
                expect((string) $exception)->not->toContain('private-passport-input-190465');
                $frames = array_values(array_filter($exception->getTrace(), static fn (array $frame): bool => ($frame['class'] ?? '') === Passport::class));
                expect($frames)->not->toBeEmpty()->and($frames[0]['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
});
