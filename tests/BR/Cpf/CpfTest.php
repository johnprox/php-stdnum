<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Attribute\NumberType;
use Stdnum\BR\Cpf;
use Stdnum\BR\CpfFormat;
use Stdnum\BR\InvalidCpfException;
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
use Stdnum\Tests\BR\Cpf\TestVectors;
use Stdnum\Verification\ExistenceVerifiable;

beforeEach(function (): void {
    expect(class_exists(Cpf::class))->toBeTrue();
});

it('declares a distinct immutable Brazilian CPF with Person Tax purpose and structural checksum evidence', function (): void {
    $class = new ReflectionClass(Cpf::class);
    expect($class->isFinal())->toBeTrue()->and($class->isReadOnly())->toBeTrue()
        ->and(class_exists(InvalidCpfException::class))->toBeTrue()->and(enum_exists(CpfFormat::class))->toBeTrue();
    foreach ([Validator::class, Detectable::class, Fakeable::class, Formattable::class, SemanticExtractor::class, JsonSerializable::class, Stringable::class] as $contract) {
        expect($class->implementsInterface($contract))->toBeTrue();
    }
    foreach ([NationalVatNumber::class, ExistenceVerifiable::class] as $contract) {
        expect($class->implementsInterface($contract))->toBeFalse();
    }
    $metadata = $class->getAttributes(NumberType::class)[0]->newInstance();
    expect($metadata->id)->toBe('br.cpf')->and($metadata->iso)->toBe(Iso::BR)
        ->and($metadata->kind)->toBe(Kind::Person)->and($metadata->kinds())->toBe([Kind::Person, Kind::Tax])
        ->and(Cpf::corroboration())->toBe([Corroboration::Checksum]);
    expect(array_map(static fn (UnitEnum $format): string => $format->name, CpfFormat::cases()))->toBe(['Raw', 'Masked', 'Separated']);
    foreach (['getStatus', 'getRegistrationStatus', 'getHolder', 'getNationality', 'getCitizenship', 'getResidence', 'getRegion', 'getBirthDate', 'getGender', 'getExpiryDate', 'verify'] as $method) {
        expect($class->hasMethod($method))->toBeFalse();
    }
});

it('checks both independently calculated CPF controls including every remainder and the published RFB illustration', function (string $value, int $sum1, int $remainder1, string $digit1, int $sum2, int $remainder2, string $digit2): void {
    $body = substr($value, 0, 9);
    expect(TestVectors::firstSum($body))->toBe($sum1)->and($sum1 % 11)->toBe($remainder1)
        ->and(TestVectors::secondSum($body, $digit1))->toBe($sum2)->and($sum2 % 11)->toBe($remainder2)
        ->and(TestVectors::controls($body))->toBe($digit1.$digit2)->and(substr($value, 9))->toBe($digit1.$digit2)
        ->and(Cpf::check($value))->toBeNull()->and(Cpf::parse($value)->value())->toBe($value);
    foreach ([9, 10] as $position) {
        foreach (range(0, 9) as $digit) {
            if ($value[$position] !== (string) $digit) {
                expect(Cpf::check(substr_replace($value, (string) $digit, $position, 1)))->toBe(GenericInvalidReason::InvalidChecksum);
            }
        }
    }
})->with(TestVectors::CHECKSUM);

it('preserves all CPF zeros and textual components through compact printed JSON and masked surfaces', function (string $input, string $canonical, string $masked, string $separated): void {
    expect(Cpf::check($input))->toBeNull()->and(Cpf::isValid($input))->toBeTrue();
    $tried = Cpf::tryParse($input);
    expect($tried)->toBeInstanceOf(Cpf::class);
    foreach ([new Cpf($input), Cpf::parse($input), $tried] as $number) {
        expect($number->value)->toBe($canonical)->and($number->value())->toBe($canonical)->and($number->compact())->toBe($canonical)
            ->and((string) $number)->toBe($canonical)->and($number->jsonSerialize())->toBe($canonical)
            ->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe('"'.$canonical.'"')
            ->and($number->getBody())->toBe(substr($canonical, 0, 9))->and($number->getCheckDigits())->toBe(substr($canonical, 9))
            ->and($number->format())->toBe($canonical)->and($number->format(CpfFormat::Raw))->toBe($canonical)
            ->and($number->format(CpfFormat::Masked))->toBe($masked)->and($masked)->toBe(Mask::window($canonical, 1, 9))
            ->and($number->format(CpfFormat::Separated))->toBe($separated)->and(Cpf::check($separated))->toBeNull()
            ->and(Cpf::parse($separated)->value())->toBe($canonical)
            ->and(Cpf::check($masked))->toBe(GenericInvalidReason::InvalidFormat);
    }
})->with(TestVectors::PRESENTATION);

it('returns distinct CPF grammar width component and checksum errors without echoing the input', function (string $input, InvalidReason $reason): void {
    expect(Cpf::check($input))->toBe($reason)->and(Cpf::isValid($input))->toBeFalse()->and(Cpf::tryParse($input))->toBeNull();
    foreach ([static fn () => new Cpf($input), static fn () => Cpf::parse($input)] as $call) {
        try {
            $call();
            test()->fail('A refused CPF must throw its typed exception.');
        } catch (InvalidCpfException $exception) {
            expect($exception->reason)->toBe($reason)->and($exception->value)->toBe($input)->and($exception->getPrevious())->toBeNull();
            if (strlen($input) > 4) {
                expect($exception->getMessage())->not->toContain($input);
            }
        }
    }
})->with(TestVectors::invalid());

it('checks exact sparse CPF body position weights independently', function (): void {
    foreach (range(0, 8) as $position) {
        foreach (range(1, 9) as $digit) {
            $body = substr_replace('000000000', (string) $digit, $position, 1);
            $controls = TestVectors::controls($body);
            expect(Cpf::check($body.$controls))->toBeNull()
                ->and(Cpf::parse($body.$controls)->getBody())->toBe($body);
        }
    }
});

it('rejects repeated CPF placeholders while preserving broad checksum-valid structural bodies', function (): void {
    foreach (range(0, 9) as $digit) {
        $body = str_repeat((string) $digit, 9);
        expect(TestVectors::controls($body))->toBe(str_repeat((string) $digit, 2))
            ->and(Cpf::check($body.TestVectors::controls($body)))->toBe(GenericInvalidReason::InvalidComponent);
    }
    // Synthetic consecutive bodies exercise absence of an invented allocation blacklist.
    foreach (['012345678', '123456789', '987654321', '000000019'] as $body) {
        expect(Cpf::parse($body.TestVectors::controls($body))->getBody())->toBe($body);
    }
});

it('limits CPF whitespace tolerance to the outer six ASCII whitespace characters', function (): void {
    foreach ([" ", "\t", "\n", "\r", "\v", "\f"] as $space) {
        expect(Cpf::parse($space.'00000000191'.$space)->value())->toBe('00000000191')
            ->and(Cpf::check('000'.$space.'00000191'))->toBe(GenericInvalidReason::InvalidFormat);
    }
    foreach (["\0", "\x1c", "\x7f", "\xc2\xa0", "\xc2\x85", "\xe2\x80\x83", "\xe2\x80\x8b"] as $byte) {
        expect(Cpf::check($byte.'00000000191'))->toBe(GenericInvalidReason::InvalidFormat)
            ->and(Cpf::check('00000000191'.$byte))->toBe(GenericInvalidReason::InvalidFormat);
    }
});

it('applies the CPF original-byte input bound before normalization and all other rejections', function (): void {
    $boundary = str_repeat(' ', 117).'00000000191';
    expect(strlen($boundary))->toBe(128)->and(Cpf::parse($boundary)->value())->toBe('00000000191');
    foreach ([str_repeat(' ', 118).'00000000191', str_repeat('X', 129), str_repeat('0', 129), str_repeat(' ', 118).'00000000000'] as $input) {
        expect(strlen($input))->toBe(129)->and(Cpf::check($input))->toBe(InputRejection::TooLarge)
            ->and(Cpf::isValid($input))->toBeFalse()->and(Cpf::tryParse($input))->toBeNull();
        try {
            Cpf::parse($input);
            test()->fail('An oversized original CPF input must be refused.');
        } catch (InvalidCpfException $exception) {
            expect($exception->reason)->toBe(InputRejection::TooLarge)->and($exception->value)->toBe(Redact::label($input));
        }
    }
});

it('protects every CPF entrypoint and exception factory with SensitiveParameter', function (): void {
    foreach (['__construct', 'parse', 'tryParse', 'check', 'isValid'] as $method) {
        $parameters = (new ReflectionMethod(Cpf::class, $method))->getParameters();
        expect(array_map(static fn (ReflectionParameter $parameter): string => $parameter->getName(), $parameters))->toBe(['value']);
        expect($parameters[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
    }
    foreach (['invalidFormat', 'invalidLength', 'invalidComponent', 'invalidChecksum'] as $method) {
        expect((new ReflectionMethod(InvalidCpfException::class, $method))->getParameters()[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1);
        $exception = InvalidCpfException::$method(' 000.000.001-92 ');
        expect($exception->value)->toBe(' 000.000.001-92 ')->and($exception->getMessage())->not->toContain('00000000192', '000.000.001-92');
    }
});

it('redacts CPF input from captured library exception traces', function (): void {
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        Cpf::parse(' 000.000.001-92 ');
        test()->fail('An incorrect CPF control must throw.');
    } catch (InvalidCpfException $exception) {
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

it('redacts wrongly typed CPF selectors seeds and clocks from native TypeError traces', function (): void {
    $number = Cpf::parse('00000000191');
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach ([
            static fn () => $number->format('00000000191'),
            static fn () => Cpf::fake(seed: '00000000191'),
            static fn () => Cpf::fake(now: '00000000191'),
        ] as $call) {
            try {
                $call();
                test()->fail('A wrongly typed CPF native selector must raise TypeError.');
            } catch (TypeError $exception) {
                $frames = 0;
                foreach ($exception->getTrace() as $frame) {
                    if (($frame['class'] ?? '') === Cpf::class) {
                        foreach ($frame['args'] ?? [] as $argument) {
                            $frames++;
                            expect($argument)->toBeInstanceOf(SensitiveParameterValue::class);
                        }
                    }
                }
                expect($frames)->toBeGreaterThan(0)->and($exception->getMessage())->not->toContain('00000000191');
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
});
