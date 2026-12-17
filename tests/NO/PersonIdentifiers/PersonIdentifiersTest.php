<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Attribute\NumberType;
use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\Formattable;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Contract\Validator;
use Stdnum\GenericInvalidReason;
use Stdnum\InputRejection;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\NO\DNummer;
use Stdnum\NO\DNummerFormat;
use Stdnum\NO\Fodselsnummer;
use Stdnum\NO\FodselsnummerFormat;
use Stdnum\NO\InvalidDNummerException;
use Stdnum\NO\InvalidFodselsnummerException;
use Stdnum\NO\PersonalChecksumPolicy;
use Stdnum\Support\Redact;
use Stdnum\Tests\NO\PersonIdentifiers\TestVectors;
use Stdnum\Verification\ExistenceVerifiable;

it('declares separate readonly Norwegian person types with checksum corroboration and no demographic inference', function (string $class, string $exception, string $format, string $id): void {
    expect(class_exists($class))->toBeTrue();
    expect(class_exists($exception))->toBeTrue()->and(enum_exists($format))->toBeTrue()->and(enum_exists(PersonalChecksumPolicy::class))->toBeTrue();
    $reflection = new ReflectionClass($class);
    expect($reflection->isFinal())->toBeTrue()->and($reflection->isReadOnly())->toBeTrue();
    foreach ([Validator::class, Detectable::class, Fakeable::class, Formattable::class, SemanticExtractor::class, JsonSerializable::class, Stringable::class] as $contract) {
        expect($reflection->implementsInterface($contract))->toBeTrue();
    }
    foreach ([NationalVatNumber::class, ExistenceVerifiable::class, EncodesBirthDate::class, EncodesSex::class] as $contract) {
        expect($reflection->implementsInterface($contract))->toBeFalse();
    }
    foreach (['birthDate', 'getBirthDate', 'getGender', 'gender', 'getSex', 'sex', 'getBirthCentury', 'birthCentury', 'getAge', 'age', 'getCitizenship', 'getResidence', 'getStatus', 'isActive', 'verify'] as $method) {
        expect($reflection->hasMethod($method))->toBeFalse();
    }
    $metadata = $reflection->getAttributes(NumberType::class)[0]->newInstance();
    expect($metadata->id)->toBe($id)->and($metadata->iso)->toBe(Iso::NO)
        ->and($metadata->kinds())->toContain(Kind::Person, Kind::Tax)
        ->and($class::corroboration())->toBe([Corroboration::Checksum]);
    expect(array_map(static fn (UnitEnum $case): string => $case->name, $format::cases()))->toBe(['Raw', 'Masked']);
    expect(array_map(static fn (UnitEnum $case): string => $case->name, PersonalChecksumPolicy::cases()))->toBe(['Structural', 'Legacy']);
})->with([
    [Fodselsnummer::class, InvalidFodselsnummerException::class, FodselsnummerFormat::class, 'no.fodselsnummer'],
    [DNummer::class, InvalidDNummerException::class, DNummerFormat::class, 'no.d_nummer'],
]);

it('applies the frozen source outcomes and both explicit checksum policies without choosing an assignment year', function (array $row): void {
    $class = $row['d_number'] ? DNummer::class : Fodselsnummer::class;
    expect(class_exists($class))->toBeTrue();
    expect(enum_exists(PersonalChecksumPolicy::class))->toBeTrue();
    $value = $row['value'];
    expect(TestVectors::sum1(substr($value, 0, 9)))->toBe($row['sum1'])
        ->and(TestVectors::sum2(substr($value, 0, 10)))->toBe($row['sum2']);
    foreach ([PersonalChecksumPolicy::Structural, PersonalChecksumPolicy::Legacy] as $policy) {
        $valid = $policy === PersonalChecksumPolicy::Structural ? $row['structural'] : $row['legacy'];
        $reason = $valid ? null : ($row['component'] ? GenericInvalidReason::InvalidChecksum : GenericInvalidReason::InvalidComponent);
        expect($class::check($value, checksumPolicy: $policy))->toBe($reason)
            ->and($class::isValid($value, checksumPolicy: $policy))->toBe($valid);
        $number = $class::tryParse($value, checksumPolicy: $policy);
        if ($valid) {
            expect($number)->toBeInstanceOf($class)->and($number->compact())->toBe($value)
                ->and($class::parse($value, checksumPolicy: $policy)->value())->toBe($value);
        } else {
            expect($number)->toBeNull();
        }
    }
    expect($class::isValid($value))->toBe($row['structural']);
})->with(TestVectors::nativeRows());

it('keeps the two native markers separate and retains exact eleven-digit canonical text', function (string $class, string $exception, string $format, string $value, string $wrong): void {
    expect(class_exists($class))->toBeTrue();
    foreach ([new $class($value), $class::parse($value), $class::tryParse($value)] as $number) {
        expect($number->value)->toBe($value)->and($number->value())->toBe($value)
            ->and($number->compact())->toBe($value)->and((string) $number)->toBe($value)
            ->and($number->jsonSerialize())->toBe($value)->and(json_encode($number, JSON_THROW_ON_ERROR))->toBe('"'.$value.'"')
            ->and($number->format())->toBe($value)->and($number->format($format::Raw))->toBe($value)
            ->and($number->format($format::Masked))->toBe($value[0].'*********'.$value[10]);
    }
    expect($class::check($wrong))->toBe(GenericInvalidReason::InvalidComponent);
    try {
        new $class($wrong);
        test()->fail('The other Norwegian personal identifier must not be accepted.');
    } catch (Throwable $caught) {
        expect($caught)->toBeInstanceOf($exception)->and($caught->reason)->toBe(GenericInvalidReason::InvalidComponent)
            ->and($caught->value)->toBe($wrong);
    }
})->with([
    [Fodselsnummer::class, InvalidFodselsnummerException::class, FodselsnummerFormat::class, '01010000110', '41010000023'],
    [DNummer::class, InvalidDNummerException::class, DNummerFormat::class, '41010000023', '01010000110'],
]);

it('pins ASCII lexical width component checksum and original-bound precedence', function (string $class, string $exception): void {
    expect(class_exists($class))->toBeTrue();
    $cases = [];
    foreach (TestVectors::invalidLexical() as $value) {
        $cases[] = [$value, GenericInvalidReason::InvalidFormat];
    }
    foreach (['0', '0000000000', '000000000000', str_repeat('0', 128)] as $value) {
        $cases[] = [$value, GenericInvalidReason::InvalidLength];
    }
    foreach (['00000000000', '40000000000', '99999999999'] as $value) {
        $cases[] = [$value, GenericInvalidReason::InvalidComponent];
    }
    $cases[] = [$class === Fodselsnummer::class ? '01010000111' : '41010000024', GenericInvalidReason::InvalidChecksum];
    $cases[] = [str_repeat('0', 129), InputRejection::TooLarge];
    $cases[] = [str_repeat('X', 129), InputRejection::TooLarge];
    $cases[] = [str_repeat(' ', 118).'01010000110', InputRejection::TooLarge];
    foreach ($cases as [$value, $reason]) {
        expect($class::check($value))->toBe($reason)->and($class::tryParse($value))->toBeNull()->and($class::isValid($value))->toBeFalse();
        foreach ([static fn () => new $class($value), static fn () => $class::parse($value)] as $call) {
            try {
                $call();
                test()->fail('A source-refused Norwegian input must throw a typed exception.');
            } catch (Throwable $caught) {
                expect($caught)->toBeInstanceOf($exception)->and($caught->reason)->toBe($reason)
                    ->and($caught->value)->toBe(strlen($value) > 128 ? Redact::label($value) : $value)
                    ->and($caught->getPrevious())->toBeNull();
                if (strlen($value) > 4) {
                    expect($caught->getMessage())->not->toContain($value);
                }
            }
        }
    }
})->with([[Fodselsnummer::class, InvalidFodselsnummerException::class], [DNummer::class, InvalidDNummerException::class]]);

it('protects every native input entry point and input-bearing exception frame', function (string $class, string $exception, string $invalid): void {
    expect(class_exists($class))->toBeTrue();
    foreach (['__construct', 'parse', 'tryParse', 'isValid', 'check'] as $method) {
        $parameters = (new ReflectionMethod($class, $method))->getParameters();
        expect(array_map(static fn (ReflectionParameter $parameter): string => $parameter->getName(), $parameters))->toBe(['value', 'checksumPolicy'])
            ->and($parameters[0]->getAttributes(SensitiveParameter::class))->toHaveCount(1)
            ->and($parameters[1]->getDefaultValue())->toBe(PersonalChecksumPolicy::Structural);
    }
    $before = ini_set('zend.exception_ignore_args', '0');
    try {
        $class::parse($invalid);
        test()->fail('An incorrect control must throw.');
    } catch (Throwable $caught) {
        expect($caught)->toBeInstanceOf($exception)->and($caught->getMessage())->not->toContain($invalid);
        $frames = 0;
        foreach ($caught->getTrace() as $frame) {
            if (str_starts_with($frame['class'] ?? '', 'Stdnum\\') && isset($frame['args'][0])) {
                $frames++;
                expect($frame['args'][0])->toBeInstanceOf(SensitiveParameterValue::class);
            }
        }
        expect($frames)->toBeGreaterThan(0);
    } finally {
        ini_set('zend.exception_ignore_args', $before);
    }
})->with([
    [Fodselsnummer::class, InvalidFodselsnummerException::class, '01010000111'],
    [DNummer::class, InvalidDNummerException::class, '41010000024'],
]);

it('uses only the two year digits for a leap day before a nonzero individual field', function (): void {
    // Constructed 29 February 04, individual 101, controls 8 and 1 from the registry equations.
    expect(Fodselsnummer::check('29020410181'))->toBeNull();
});

// Independent synthetic rows from vectors.json. Same nominal DDMMYY,
// separate control equations over the original six digits.
it('reads Norwegian date components without inferring the century or actual birthday', function (string $fnr, string $d, string $code): void {
    foreach ([Fodselsnummer::parse($fnr), DNummer::parse($d)] as $id) {
        expect($id->getDateCode())->toBe($code)
            ->and(unserialize(serialize($id))->getDateCode())->toBe($code);
    }
})->with([
    ['01010000110', '41010000023', '010100'],
    ['29020000064', '69020000058', '290200'],
    ['31129900183', '71129900096', '311299'],
]);
