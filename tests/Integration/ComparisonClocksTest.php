<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Integration\IdentifierCodec;
use Stdnum\Laravel\Rules\IdentifierRule;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Symfony\Validator\Identifier;
use Stdnum\Tests\PL\Pesel\TestVectors;
use Symfony\Component\Validator\Validation;

it('keeps native validation independent of the comparison clock', function (string $scenario): void {
    $early = new DateTimeImmutable('1999-12-31');
    $later = new DateTimeImmutable('2201-01-01');
    $past = TestVectors::LEAP_2000_FEB29;
    // PESEL month 61 encodes the 2200 century, with an odd serial.
    $prefix = '0061010011';
    $sum = 0;
    foreach ([1, 3, 7, 9, 1, 3, 7, 9, 1, 3] as $i => $weight) {
        $sum += (int) $prefix[$i] * $weight;
    }
    $future = $prefix.((10 - $sum % 10) % 10);
    [$value, $clock, $at, $expected] = match ($scenario) {
        'historical comparison' => [$past, null, $early, null],
        'future comparison' => [$future, null, $later, 'invalid_date'],
        'earlier native day' => [$past, $early, $later, 'invalid_date'],
        'later native day' => [$future, $later, $early, null],
        'same clocks' => [$future, $later, $later, null],
    };
    $policy = new PersonalRequirements($at, sex: EncodedSex::Male);
    $validator = Validation::createValidator();
    $object = new Pesel($value, $later);
    foreach ([$value, $object] as $input) {
        $codec = new IdentifierCodec('pl.pesel', now: $clock, requirements: $policy);
        $rule = IdentifierRule::for('pl.pesel', now: $clock, requirements: $policy);
        $constraint = new Identifier('pl.pesel', now: $clock, requirements: $policy);
        $failures = $validator->validate($input, unserialize(serialize($constraint)));
        expect($codec->failureCode($input))->toBe($expected)
            ->and($rule->failureCode($input))->toBe($expected)
            ->and(count($failures))->toBe($expected === null ? 0 : 1)
            ->and(count($failures) ? $failures[0]->getCode() : null)->toBe($expected);
    }
    expect($codec->failureCode([]))->toBe('invalid_type');
})->with(['historical comparison', 'future comparison', 'earlier native day', 'later native day', 'same clocks']);

it('accepts a native parser option with a policy and still rejects duplicate native clocks', function (): void {
    $day = new DateTimeImmutable('2000-02-28');
    $rule = new PersonalRequirements(new DateTimeImmutable('2023-02-28'), maxAge: 21);
    $options = ['now' => $day];
    $codec = new IdentifierCodec('pl.pesel', $options, requirements: $rule);
    expect($codec->failureCode(TestVectors::LEAP_2000_FEB29))->toBe('invalid_date')
        ->and(fn () => new IdentifierCodec('pl.pesel', $options, $day, $rule))->toThrow(InvalidArgumentException::class)
        ->and(fn () => IdentifierRule::for('pl.pesel', $options, $day, $rule))->toThrow(InvalidArgumentException::class)
        ->and(fn () => new Identifier('pl.pesel', $options, $day, requirements: $rule))->toThrow(InvalidArgumentException::class);
});

it('revalidates CURP objects against the native day alone', function (): void {
    $day = new DateTimeImmutable('2026-03-15 UTC');
    $policy = new PersonalRequirements($day, minAge: 18);
    $value = Stdnum\MX\Curp::parse('VERL050315HDFLCNA9', $day);
    foreach ([$value, $value->compact()] as $input) {
        expect((new IdentifierCodec('mx.curp', requirements: $policy))->failureCode($input))->toBe('requirement_unavailable')
            ->and((new IdentifierCodec('mx.curp', now: $day, requirements: $policy))->failureCode($input))->toBeNull()
            ->and((new IdentifierCodec('mx.curp', now: new DateTimeImmutable('2005-03-14'), requirements: $policy))->failureCode($input))->toBe('invalid_date');
    }
});

it('reports unsupported sex comparisons and preserves an independent mismatch', function (): void {
    $day = new DateTimeImmutable('2026-03-15 UTC');
    $policy = new PersonalRequirements($day, sex: EncodedSex::Female);
    $joint = new PersonalRequirements($day, minAge: 18, sex: EncodedSex::Female);
    $validator = Validation::createValidator();
    foreach ([
        ['pk.cnic', '0000100000021', $policy, 'requirement_unavailable'],
        ['lk.nic', '015010058X', $policy, 'requirement_unavailable'],
        ['lk.nic', '200150100058', $policy, 'requirement_unavailable'],
        ['mx.curp', 'VERL050315HDFLCNA9', $joint, 'requirement_mismatch'],
    ] as [$type, $text, $requirements, $expected]) {
        $codec = new IdentifierCodec($type, requirements: $requirements);
        $rule = IdentifierRule::for($type, requirements: $requirements);
        $constraint = new Identifier($type, requirements: $requirements);
        foreach ([$text, $codec->parse($text)] as $input) {
            $errors = $validator->validate($input, $constraint);
            expect($codec->failureCode($input))->toBe($expected)
                ->and($rule->failureCode($input))->toBe($expected)
                ->and(count($errors))->toBe(1)
                ->and($errors[0]->getCode())->toBe($expected);
        }
    }
});
