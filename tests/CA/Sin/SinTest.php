<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Attribute\NumberType;
use Stdnum\CA\Internal\SinFaker;
use Stdnum\CA\InvalidSinException;
use Stdnum\CA\Sin;
use Stdnum\CA\SinFormat;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\InvalidReason;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\Validator;
use Stdnum\GenericInvalidReason;
use Stdnum\InputRejection;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Support\Mask;
use Stdnum\Support\Redact;
use Stdnum\Tests\CA\Sin\TestVectors;
use Stdnum\Verification\ExistenceVerifiable;

beforeEach(function (): void {
    // Missing implementation is an actual assertion failure, never a bootstrap error.
    expect(class_exists(Sin::class))->toBeTrue();
});

it('declares an immutable structural Canadian SIN with Person Tax purposes and checksum evidence only', function (): void {
    expect(class_exists(InvalidSinException::class))->toBeTrue()->and(enum_exists(SinFormat::class))->toBeTrue();
    $class = new ReflectionClass(Sin::class);
    expect($class->isFinal())->toBeTrue()->and($class->isReadOnly())->toBeTrue();
    foreach ([Validator::class, Detectable::class, Fakeable::class, Formattable::class, SemanticExtractor::class, JsonSerializable::class, Stringable::class] as $contract) {
        expect($class->implementsInterface($contract))->toBeTrue();
    }
    foreach ([NationalVatNumber::class, ExistenceVerifiable::class] as $contract) {
        expect($class->implementsInterface($contract))->toBeFalse();
    }
    $metadata = $class->getAttributes(NumberType::class)[0]->newInstance();
    expect($metadata->id)->toBe('ca.sin')->and($metadata->iso)->toBe(Iso::CA)
        ->and($metadata->kind)->toBe(Kind::Person)->and($metadata->kinds())->toBe([Kind::Person, Kind::Tax]);
    expect(Sin::corroboration())->toBe([Corroboration::Checksum]);
    expect(array_map(static fn (UnitEnum $format): string => $format->name, SinFormat::cases()))->toBe(['Raw', 'Masked', 'Separated']);
    foreach (['getStatus', 'getRegistrationStatus', 'getHolder', 'getNationality', 'getCitizenship', 'getResidence', 'getProvince', 'getRegion', 'getBirthDate', 'getGender', 'getExpiryDate', 'isTemporary', 'isExpired', 'isWorkAuthorized', 'verify'] as $method) {
        expect($class->hasMethod($method))->toBeFalse();
    }
});

it('validates every independently constructed final control and the exact SIN Luhn orientation', function (string $value, int $sum, string $control): void {
    expect(TestVectors::bodySum(substr($value, 0, 8)))->toBe($sum)
        ->and(TestVectors::control(substr($value, 0, 8)))->toBe($control)->and($value[8])->toBe($control)
        ->and(TestVectors::fullSum($value) % 10)->toBe(0);
    expect(Sin::check($value))->toBeNull()->and(Sin::isValid($value))->toBeTrue()->and(Sin::parse($value)->value())->toBe($value);
    foreach (range(0, 9) as $digit) {
        if ((string) $digit !== $control) {
            expect(Sin::check(substr($value, 0, 8).$digit))->toBe(GenericInvalidReason::InvalidChecksum);
        }
    }
})->with(TestVectors::CHECKSUM);

it('preserves every significant zero through compact and exact three-three-three presentations', function (string $input, string $canonical, string $masked, string $separated): void {
    expect(Sin::check($input))->toBeNull()->and(Sin::isValid($input))->toBeTrue();
    $tried = Sin::tryParse($input);
    expect($tried)->toBeInstanceOf(Sin::class);
    foreach ([new Sin($input), Sin::parse($input), $tried] as $number) {
        expect($number->value)->toBe($canonical)->and($number->value())->toBe($canonical)->and($number->compact())->toBe($canonical)
            ->and((string) $number)->toBe($canonical)->and($number->jsonSerialize())->toBe($canonical)
            ->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe('"'.$canonical.'"')
            ->and($number->format())->toBe($canonical)->and($number->format(SinFormat::Raw))->toBe($canonical)
            ->and($number->format(SinFormat::Masked))->toBe($masked)->and($masked)->toBe(Mask::window($canonical, 1, 7))
            ->and($number->format(SinFormat::Separated))->toBe($separated)->and(Sin::parse($separated)->value())->toBe($canonical)
            ->and(Sin::check($masked))->not->toBeNull();
    }
})->with(TestVectors::PRESENTATION);

it('returns exact grammar width administrative-component and checksum reasons without input in messages', function (string $input, InvalidReason $reason): void {
    expect(Sin::check($input))->toBe($reason)->and(Sin::isValid($input))->toBeFalse()->and(Sin::tryParse($input))->toBeNull();
    foreach ([static fn () => new Sin($input), static fn () => Sin::parse($input)] as $call) {
        try {
            $call();
            test()->fail('A refused structural SIN must throw its typed exception.');
        } catch (InvalidSinException $exception) {
            expect($exception->reason)->toBe($reason)->and($exception->value)->toBe($input)->and($exception->getPrevious())->toBeNull();
            if (strlen($input) > 4) {
                expect($exception->getMessage())->not->toContain($input);
            }
        }
    }
})->with(TestVectors::invalid());

it('rejects every single-position digit mutation of the independent asymmetric illustration', function (): void {
    $value = '193456787';
    foreach (range(0, 8) as $position) {
        foreach (range(0, 9) as $digit) {
            if ($value[$position] === (string) $digit) {
                continue;
            }
            $mutated = substr_replace($value, (string) $digit, $position, 1);
            expect(TestVectors::fullSum($mutated) % 10)->not->toBe(0)
                ->and(Sin::check($mutated))->toBe(GenericInvalidReason::InvalidChecksum);
        }
    }
});

it('keeps a zero control distinct from the documented all-zero missing-number placeholder', function (): void {
    expect(TestVectors::fullSum('100000090') % 10)->toBe(0)->and(Sin::parse('100000090')->value())->toBe('100000090')
        ->and(TestVectors::fullSum('000000000') % 10)->toBe(0)->and(Sin::check('000000000'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Sin::check('00000000'))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Sin::check('000-000-00'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Sin::check('000000001'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('accepts broad structural prefixes without asserting issuance temporary status or holder identity', function (): void {
    foreach (['000000018', '012345674', '812345676', '912345675'] as $value) {
        expect(Sin::isValid($value))->toBeTrue()->and(Sin::parse($value)->value())->toBe($value);
    }
});

it('limits whitespace tolerance to outer ASCII and exact single internal SP separators', function (): void {
    foreach ([" ", "\t", "\n", "\r", "\v", "\f"] as $space) {
        expect(Sin::parse($space.'123456782'.$space)->value())->toBe('123456782');
        if ($space !== ' ') {
            expect(Sin::check('123'.$space.'456'.$space.'782'))->toBe(GenericInvalidReason::InvalidFormat);
        }
    }
    foreach (["\0", "\x1c", "\x7f", "\xc2\xa0", "\xc2\x85", "\xe2\x80\x83", "\xe2\x80\x8b"] as $byte) {
        expect(Sin::check($byte.'123456782'))->toBe(GenericInvalidReason::InvalidFormat)
            ->and(Sin::check('123456782'.$byte))->toBe(GenericInvalidReason::InvalidFormat);
    }
});

it('refuses more than 128 original bytes before format length component or checksum decisions', function (): void {
    $boundary = str_repeat(' ', 119).'123456782';
    expect(strlen($boundary))->toBe(128)->and(Sin::parse($boundary)->value())->toBe('123456782');
    foreach ([str_repeat(' ', 120).'123456782', str_repeat('X', 129), str_repeat('0', 129), str_repeat(' ', 120).'000000000', str_repeat(' ', 118).'123-456-781'] as $input) {
        expect(strlen($input))->toBe(129)->and(Sin::check($input))->toBe(InputRejection::TooLarge)
            ->and(Sin::isValid($input))->toBeFalse()->and(Sin::tryParse($input))->toBeNull();
        try {
            Sin::parse($input);
            test()->fail('Oversized original SIN input must be refused.');
        } catch (InvalidSinException $exception) {
            expect($exception->reason)->toBe(InputRejection::TooLarge)->and($exception->value)->toBe(Redact::label($input));
        }
    }
});

it('protects SIN input parameters and typed exception factories', function (): void {
    foreach (['__construct', 'parse', 'tryParse', 'check', 'isValid'] as $method) {
        $parameters = (new ReflectionMethod(Sin::class, $method))->getParameters();
        expect(array_map(static fn (ReflectionParameter $parameter): string => $parameter->getName(), $parameters))->toBe(['value']);
        expect($parameters[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    foreach (['invalidFormat', 'invalidLength', 'invalidComponent', 'invalidChecksum'] as $method) {
        expect((new ReflectionMethod(InvalidSinException::class, $method))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
        $exception = InvalidSinException::$method(' 193-456-789 ');
        expect($exception->value)->toBe(' 193-456-789 ')->and($exception->getMessage())->not->toContain('193456789', '193-456-789');
    }
});

it('keeps invalid SIN inputs out of captured library exception trace arguments', function (): void {
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        Sin::parse(' 193-456-789 ');
        test()->fail('An incorrect SIN control must throw.');
    } catch (InvalidSinException $exception) {
        $frames = 0;
        foreach ($exception->getTrace() as $frame) {
            if (str_starts_with($frame['class'] ?? '', 'Stdnum\\') && isset($frame['args'][0])) {
                $frames++;
                expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
        expect($frames)->toBeGreaterThan(0);
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
});

it('protects wrongly typed native selectors seeds and clocks from raw TypeError trace arguments', function (): void {
    $number = Sin::parse('123456782');
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach ([
            static fn () => $number->format('123456782'),
            static fn () => Sin::fake(seed: '123456782'),
            static fn () => Sin::fake(now: '123456782'),
        ] as $call) {
            try {
                $call();
                test()->fail('A wrongly typed native selector must raise TypeError.');
            } catch (TypeError $exception) {
                $frames = 0;
                foreach ($exception->getTrace() as $frame) {
                    if (($frame['class'] ?? '') === Sin::class) {
                        foreach ($frame['args'] ?? [] as $argument) {
                            $frames++;
                            expect($argument)->toBeInstanceOf(SensitiveParameterValue::class);
                        }
                    }
                }
                expect($frames)->toBeGreaterThan(0)->and($exception->getMessage())->not->toContain('123456782');
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
});

it('protects the structural SIN Faker helper selector from direct TypeError trace disclosure', function (): void {
    expect(class_exists(SinFaker::class))->toBeTrue();
    expect((new ReflectionMethod(SinFaker::class, 'build'))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        SinFaker::build('123456782');
        test()->fail('A wrongly typed internal RNG selector must raise TypeError.');
    } catch (TypeError $exception) {
        $frames = 0;
        foreach ($exception->getTrace() as $frame) {
            if (($frame['class'] ?? '') === SinFaker::class) {
                $frames++;
                expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
        expect($frames)->toBeGreaterThan(0)->and($exception->getMessage())->not->toContain('123456782');
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
});
