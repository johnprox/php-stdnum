<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\RO\InvalidPassportException;
use Stdnum\RO\Passport;
use Stdnum\RO\PassportFormat;

beforeEach(function (): void {
    expect(class_exists(Passport::class))->toBeTrue();
});

it('preserves both Romanian widths and redacts passport diagnostics', function (): void {
    foreach (['00012345', '000123456'] as $raw) {
        foreach ([Passport::parse($raw), clone Passport::parse($raw)] as $number) {
            $mask = str_repeat('*', strlen($raw));
            expect($number->format())->toBe($number->compact())->and($number->format(PassportFormat::Masked))->toBe($mask)
                ->and((string) $number)->toBe($number->compact())->and($number->jsonSerialize())->toBe($number->compact())
                ->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe(json_encode($number->compact(), JSON_THROW_ON_ERROR))
                ->and(get_object_vars($number))->toBeEmpty()->and($number->value())->toBe($raw)
                ->and($number->compact())->toBe($raw)->and($number->format(PassportFormat::Raw))->toBe($raw);
            ob_start();
            var_dump($number);
            $dump = ob_get_clean();
            foreach ([$dump, print_r($number, true), var_export($number, true)] as $view) {
                expect($view)->not->toContain($raw);
            }
            expect(unserialize(serialize($number))->compact())->toBe($number->compact());
        }
    }
    $class = Passport::class;
    $marker = 'private-romanian-passport-marker-370017';
    $payload = 'O:'.strlen($class).':"'.$class.'":1:{s:6:"secret";s:'.strlen($marker).':"'.$marker.'";}';
    try {
        unserialize($payload, ['allowed_classes' => [$class]]);
        test()->fail('An invalid serialization payload must fail validation.');
    } catch (LogicException $error) {
        expect((string) $error)->not->toContain($marker);
    }
});

it('retains only redacted Romanian failures with safe traces and no unsafe cause', function (): void {
    $previous = ini_set('zend.exception_ignore_args', '0');
    try {
        // Avoid digits used in other data set names. PHPUnit includes its result cache in the trace.
        foreach (['private-romanian-passport-input-370017', str_repeat('86', 3).'5', str_repeat('86', 5), str_repeat('7', 129)] as $input) {
            try {
                Passport::parse($input);
                test()->fail('Outside the Romanian envelope a safe typed failure is required.');
            } catch (InvalidPassportException $error) {
                expect($error->value)->toBe('[redacted]')->and($error->getPrevious())->toBeNull();
                foreach ([$error->getMessage(), (string) $error, $error->getTraceAsString(),
                    json_encode($error, JSON_THROW_ON_ERROR), print_r($error, true), var_export($error, true)] as $view) {
                    expect($view)->not->toContain($input);
                }
                $seen = 0;
                foreach ($error->getTrace() as $frame) {
                    if (str_starts_with($frame['class'] ?? '', 'Stdnum\\') && isset($frame['args'][0])) {
                        $seen++;
                        expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
                    }
                }
                expect($seen)->toBeGreaterThan(0);
            }
        }
        foreach (['invalidFormat', 'invalidLength', 'inputTooLarge'] as $factory) {
            $error = InvalidPassportException::$factory('private-romanian-passport-input-370017');
            expect($error->value)->toBe('[redacted]')->and($error->getMessage())->not->toContain('private-romanian-passport-input-370017');
        }
    } finally {
        ini_set('zend.exception_ignore_args', $previous);
    }
});

it('marks Romanian input boundaries and Faker arguments sensitive and preserves typed string calls', function (): void {
    foreach (['__construct', 'parse', 'tryParse', 'isValid', 'check'] as $name) {
        $parameters = (new ReflectionMethod(Passport::class, $name))->getParameters();
        expect(array_column($parameters, 'name'))->toBe(['value'])
            ->and($parameters[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    foreach (['invalidFormat', 'invalidLength', 'inputTooLarge', 'retainedInput'] as $name) {
        expect((new ReflectionMethod(InvalidPassportException::class, $name))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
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
    $previous = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach (['parse', 'tryParse', 'isValid', 'check'] as $method) {
            try {
                Passport::$method(['private-romanian-passport-input-370017']);
                test()->fail('Passport input must remain a typed string.');
            } catch (TypeError $error) {
                expect((string) $error)->not->toContain('private-romanian-passport-input-370017');
                $frames = array_values(array_filter($error->getTrace(), static fn (array $frame): bool => ($frame['class'] ?? '') === Passport::class));
                expect($frames)->not->toBeEmpty()->and($frames[0]['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $previous);
    }
});
