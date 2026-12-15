<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\RO\Cnp\Enum\Gender;
use Stdnum\RO\Cnp\Laravel\CnpRule;
use Stdnum\Tests\RO\Cnp\TestVectors;

/*
 * Tests in this file load Stdnum\RO\Cnp\Laravel\CnpRule which `implements
 * Illuminate\Contracts\Validation\ValidationRule`. Because this package
 * `suggest`s illuminate/contracts, the interface may be absent in a host
 * project. Each test skips gracefully before referencing the rule class.
 */

beforeEach(function (): void {
    if (!interface_exists(\Illuminate\Contracts\Validation\ValidationRule::class)) {
        $this->markTestSkipped('Laravel ValidationRule contract not installed; integration tests skipped.');
    }
});

it('passes for a valid CNP under default options', function (): void {
    $rule = new CnpRule();
    $failed = false;
    $rule->validate('cnp', '1850314011238', function (string $_msg) use (&$failed): void {
        $failed = true;
    });
    expect($failed)->toBeFalse();
});

it('fails for an invalid CNP', function (): void {
    $rule = new CnpRule();
    $failed = false;
    $rule->validate('cnp', '1850314011233', function (string $_msg) use (&$failed): void {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

it('honours minAge constraint', function (): void {
    $now = new DateTimeImmutable(TestVectors::NOW_REFERENCE_ISO, new DateTimeZone('UTC'));
    $rule = new CnpRule(minAge: 18, now: $now);
    $failed = false;
    $rule->validate('cnp', TestVectors::AGE_BOUNDARY_CNPS['just_under_18'], function (string $_msg) use (&$failed): void {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

it('applies age limits on the reference calendar day', function (string $day, ?string $minFailure, ?string $maxFailure): void {
    $cnp = '5081204401231'; // Synthetic birth on 2008-12-04.
    $now = new DateTimeImmutable($day);

    expect((new CnpRule(minAge: 18, now: $now))->failureMessage($cnp))->toBe($minFailure)
        ->and((new CnpRule(maxAge: 17, now: $now))->failureMessage($cnp))->toBe($maxFailure);
})->with([
    ['2026-12-04 00:30 Europe/Bucharest', null, 'The :attribute must encode an age of at most 17.'],
    ['2026-12-03 23:30 America/New_York', 'The :attribute must encode an age of at least 18.', null],
]);

it('honours gender constraint', function (): void {
    $rule = new CnpRule(gender: Gender::Female);
    $failed = false;
    $rule->validate('cnp', '1850314011238', function (string $_msg) use (&$failed): void {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

it('rejects a leading 9 with no option to accept it', function (): void {
    $now = new DateTimeImmutable(TestVectors::NOW_REFERENCE_ISO, new DateTimeZone('UTC'));
    $rule = new CnpRule(now: $now);
    $failed = false;
    $rule->validate('cnp', TestVectors::NIF_SPECIMEN, function (string $_msg) use (&$failed): void {
        $failed = true;
    });
    expect($failed)->toBeTrue();
});

/*
 * failureMessage() is the shared source of truth behind validate() and the
 * service provider; two of its arms were reachable but untested: the non-string
 * guard and the maxAge ceiling.
 */

it('failureMessage() reports that a non-string value must be a string', function (): void {
    expect((new CnpRule())->failureMessage(12345))
        ->toBe('The :attribute must be a string.');
});

it('distinguishes an oversized input from an invalid CNP within the byte limit', function (): void {
    $rule = new CnpRule();
    $limit = \Stdnum\Support\InputBound::MAX_INPUT_LENGTH;

    expect($rule->failureMessage(str_repeat('x', $limit + 1)))
        ->toBe('The value in :attribute is too long to check.')
        ->and($rule->failureMessage(str_repeat('x', $limit)))->toBe('The :attribute is not a valid CNP.');
});

it('failureMessage() reports when the encoded age exceeds maxAge', function (): void {
    $now = new DateTimeImmutable('2026-06-15', new DateTimeZone('UTC'));
    // 1850314011238 is born 1985-03-14 (age 41 at the reference), above maxAge 30.
    expect((new CnpRule(maxAge: 30, now: $now))->failureMessage('1850314011238'))
        ->toBe('The :attribute must encode an age of at most 30.');
});

it('fromTags() refuses an unknown tag, naming it and the accepted vocabulary', function (): void {
    expect(fn () => CnpRule::fromTags(['adlut']))
        ->toThrow(InvalidArgumentException::class);

    try {
        CnpRule::fromTags(['adult', 'famale']);
        test()->fail('Expected an unknown tag to be refused.');
    } catch (InvalidArgumentException $e) {
        expect($e->getMessage())->toContain('famale')
            ->and($e->getMessage())->toContain('adult')
            ->and($e->getMessage())->toContain('female')
            ->and($e->getMessage())->toMatch('/refused[^.]+silently validate less/');
    }
});

it('fromTags() builds the constraint each recognised tag names, case-insensitively', function (): void {
    expect(CnpRule::fromTags([])->failureMessage('1850314011238'))->toBeNull()
        ->and(CnpRule::fromTags(['adult'])->failureMessage('1850314011238'))->toBeNull()
        ->and(CnpRule::fromTags(['  MALE  ', '  '])->failureMessage('1850314011238'))->toBeNull()
        ->and(CnpRule::fromTags(['  ', 'female'])->failureMessage('1850314011238'))->toBeString()->toContain('a female CNP')
        ->and(CnpRule::fromTags(['minor'])->failureMessage('1850314011238'))->not->toBeNull();
});

it('fromTags() accepts no-nif and allow-nif as compatibility spellings for CNP', function (): void {
    $nif = \Stdnum\RO\Nif::fake(seed: 55)->compact();
    foreach (['no-nif', 'allow-nif'] as $tag) {
        expect(CnpRule::fromTags([$tag])->failureMessage($nif))->toBe('The :attribute is not a valid CNP.');
    }
    expect(CnpRule::fromTags(['no-nif'])->failureMessage('1850314011238'))->toBeNull()
        ->and(CnpRule::fromTags(['allow-nif'])->failureMessage('1850314011238'))->toBeNull()
        ->and(CnpRule::fromTags(['adult', 'no-nif'])->failureMessage('1850314011238'))->toBeNull();
});

it('requirement() names what the rule asks a value to encode, for the string rule\'s default message', function (): void {
    expect((new CnpRule())->requirement())->toBe('a valid CNP')
        ->and((new CnpRule(minAge: 21))->requirement())->toBe('a valid CNP that encodes an age of at least 21')
        ->and((new CnpRule(minAge: 18, maxAge: 65, gender: Gender::Female))->requirement())
        ->toBe('a valid CNP that encodes a female and an age of at least 18 and at most 65')
        ->and(CnpRule::fromTags(['MALE', 'minor'])->requirement())->toBe('a valid CNP that encodes a male and an age of at most 17');
});

it('accepts inclusive ages and names the required gender on a mismatch', function (): void {
    $now = new DateTimeImmutable(TestVectors::NOW_REFERENCE_ISO);
    expect((new CnpRule(minAge: 18, maxAge: 18, now: $now))->failureMessage(TestVectors::AGE_BOUNDARY_CNPS['18_exact']))->toBeNull()
        ->and((new CnpRule(gender: Gender::Female))->failureMessage('1850314011238'))->toContain('a female CNP');
});
