<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\Tests\PL\Pesel\TestVectors;

it('compares a supplied civil day and inclusive bounds without redefining PESEL validity', function (): void {
    $value = new Pesel(TestVectors::LEAP_2000_FEB29);
    $at = new DateTimeImmutable('2023-02-28 23:59 -10:00');
    $birthDate = new DateTimeImmutable('2000-02-29 00:01 +14:00');
    $all = new PersonalRequirements($at, 22, 22, $birthDate, EncodedSex::Male);
    expect($all->reference())->toBe($at)
        ->and($all->failure($value))->toBeNull()
        ->and(json_encode($all))->toBe('{}')
        ->and(print_r($all, true))->not->toContain('2000-02-29')
        ->and(serialize($value))->toBe(serialize(unserialize(serialize($value))));
    foreach ([
        new PersonalRequirements($at, minAge: 23),
        new PersonalRequirements($at, maxAge: 21),
        new PersonalRequirements($at, sex: EncodedSex::Female),
        new PersonalRequirements($at, birthDate: new DateTimeImmutable('2000-02-28')),
    ] as $rule) {
        expect($rule->failure($value))->toBe(RequirementFailure::Mismatch);
    }
    expect(Pesel::check($value->value))->toBeNull()
        ->and((new PersonalRequirements(new DateTimeImmutable('1999-12-31'), maxAge: 0))->failure($value))->toBe(RequirementFailure::Unavailable);
});

it('preserves CNP compatibility and declines inferred centuries even after restoration', function (): void {
    $at = new DateTimeImmutable('2026-03-14');
    $age = new PersonalRequirements($at, minAge: 41);
    $cnp = new Cnp('1850314011238', $at);
    $inferred = unserialize(serialize(new Cnp('7850418122001', $at)));
    $italian = new CodiceFiscale('XQZKWY91D08F205J', $at);
    expect($age->failure($cnp))->toBeNull()
        ->and(CivilAge::years($cnp, $at))->toBe(41)
        ->and($inferred->getAgeInYears($at))->toBe(40)
        ->and(CivilAge::years($inferred, $at))->toBeNull();
    foreach ([$italian, $inferred] as $value) {
        expect($age->failure($value))->toBe(RequirementFailure::Unavailable)
            ->and((new PersonalRequirements($at, sex: EncodedSex::Male))->failure($value))->toBeNull()
            ->and((new PersonalRequirements($at, sex: EncodedSex::Female, minAge: 0))->failure($value))->toBe(RequirementFailure::Mismatch)
            ->and((new PersonalRequirements($at, birthDate: $value->getBirthDate()))->failure($value))->toBe(RequirementFailure::Unavailable);
    }
});

it('rejects empty or impossible age requirements', function (?int $min, ?int $max): void {
    expect(fn () => new PersonalRequirements(new DateTimeImmutable('2026-03-14'), $min, $max))->toThrow(InvalidArgumentException::class);
})->with([[null, null], [-1, null], [null, -1], [1, 0]]);

it('compares a new binary field and distinguishes an absent field from a mismatch', function (): void {
    // Independent GB 11643 and Taiwan Ministry of Finance cases in TemporalFieldsTest.
    $birth = new DateTimeImmutable('2000-02-29 00:01 +14:00');
    $current = Stdnum\CN\Ric::parse('440524200002290424', now: $birth);
    $legacy = Stdnum\CN\Ric::parse('440524000229042');
    $dateOnly = Stdnum\TW\TaxCode::parse('20000229zz', $birth);
    $policy = new PersonalRequirements($birth, maxAge: 0, sex: EncodedSex::Female);

    expect($policy->failure($current))->toBeNull()
        ->and($policy->failure($legacy))->toBe(RequirementFailure::Unavailable)
        ->and($policy->failure($dateOnly))->toBe(RequirementFailure::Unavailable)
        ->and((new PersonalRequirements($birth, sex: EncodedSex::Male))->failure($current))->toBe(RequirementFailure::Mismatch)
        ->and((new PersonalRequirements($birth, sex: EncodedSex::Male))->failure($legacy))->toBe(RequirementFailure::Mismatch)
        ->and((new PersonalRequirements($birth, sex: EncodedSex::Female))->failure($dateOnly))->toBe(RequirementFailure::Unavailable)
        ->and((new PersonalRequirements($birth, minAge: 1, sex: EncodedSex::Male))->failure($dateOnly))->toBe(RequirementFailure::Mismatch);
});

it('evaluates a matching complete date through the codec without native diagnostics', function (): void {
    $day = new DateTimeImmutable('2000-02-29');
    $rule = new PersonalRequirements($day, minAge: 0, maxAge: 0, birthDate: $day);
    $codec = new Stdnum\Integration\IdentifierCodec(Pesel::class, requirements: $rule);
    $diagnostic = false;
    set_error_handler(static function () use (&$diagnostic): bool {
        $diagnostic = true;

        return true;
    });
    try {
        $result = $codec->failureCode(TestVectors::LEAP_2000_FEB29);
    } finally {
        restore_error_handler();
    }
    expect($result)->toBeNull()->and($diagnostic)->toBeFalse();
});
