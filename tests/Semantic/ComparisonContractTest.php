<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BE\Bis;
use Stdnum\BE\Rrn;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;
use Stdnum\Tests\PL\Pesel\TestVectors;

it('maps the original country enums at the capability boundary', function (): void {
    $day = new DateTimeImmutable('2026-03-14');
    $inferred = new Cnp('7850418122001', $day);
    $ordinary = new Cnp('1850314011238', $day);
    $polish = new Pesel(TestVectors::LEAP_2000_FEB29, $day);
    $italian = new CodiceFiscale('XQZKWY91D08F205J', $day);
    foreach ([$ordinary, $inferred, $italian, $polish] as $value) {
        expect($value instanceof EncodesSex)->toBeTrue()
            ->and($value->encodedSex())->toBe(EncodedSex::Male);
    }
    expect($italian instanceof EncodesBirthDate)->toBeFalse()
        ->and($ordinary instanceof EncodesBirthDate)->toBeTrue()
        ->and($inferred->encodedBirthDate())->toBeNull()
        ->and($inferred->getAgeInYears($day))->toBe(40)
        ->and($ordinary->encodedBirthDate())->toEqual($ordinary->getBirthDate())
        ->and($polish->encodedBirthDate())->toEqual($polish->getBirthDate())
        ->and((string) (new ReflectionMethod(CivilAge::class, 'years'))->getParameters()[0]->getType())->toBe(EncodesBirthDate::class);
});

it('admits a singleton age interval including both endpoints', function (): void {
    $day = new DateTimeImmutable('2023-03-01');
    $value = new Pesel(TestVectors::LEAP_2000_FEB29);
    $evaluate = static fn () => (new PersonalRequirements($day, minAge: 23, maxAge: 23))->failure($value);
    expect($evaluate)->not->toThrow(InvalidArgumentException::class);
    expect($evaluate())->toBeNull();
});

// Hand-constructed pre-2000 controls. Neither check convention encodes a choice
// between an 18xx and a 19xx birth (TI000 and KSZ register manual).
it('requires unanimity on the entire Belgian date policy', function (string $class, string $body): void {
    $at = new DateTimeImmutable('2026-03-14');
    $id = $class::parse($body.sprintf('%02d', 97 - (int) $body % 97), $at);
    foreach ([$id, unserialize(serialize($id))] as $value) {
        expect(CivilAge::years($value, $at))->toBeNull()
            ->and((new PersonalRequirements($at, minAge: 18))->failure($value))->toBeNull()
            ->and((new PersonalRequirements($at, maxAge: 39))->failure($value))->toBe(RequirementFailure::Mismatch)
            ->and((new PersonalRequirements($at, maxAge: 40))->failure($value))->toBe(RequirementFailure::Unavailable)
            ->and((new PersonalRequirements($at, birthDate: new DateTimeImmutable('1990-03-15')))->failure($value))->toBe(RequirementFailure::Mismatch)
            ->and((new PersonalRequirements($at, birthDate: new DateTimeImmutable('1885-03-15')))->failure($value))->toBe(RequirementFailure::Unavailable)
            ->and((new PersonalRequirements($at, maxAge: 40, birthDate: new DateTimeImmutable('1885-03-15')))->failure($value))->toBe(RequirementFailure::Mismatch)
            ->and((new PersonalRequirements(new DateTimeImmutable('1900-03-15'), minAge: 10))->failure($value))->toBe(RequirementFailure::Unavailable)
            ->and((new PersonalRequirements($at, sex: EncodedSex::Female, maxAge: 40))->failure($value))->toBe(RequirementFailure::Mismatch);
    }
})->with([[Rrn::class, '850315001'], [Bis::class, '854315001']]);

it('evaluates ambiguous leap birthdays on both sides of the common-year anniversary', function (string $class, string $body): void {
    $id = $class::parse($body.sprintf('%02d', 97 - (int) $body % 97));
    $before = new PersonalRequirements(new DateTimeImmutable('2023-02-28'), minAge: 39);
    $after = new PersonalRequirements(new DateTimeImmutable('2023-03-01'), minAge: 39);
    expect($before->failure($id))->toBe(RequirementFailure::Unavailable)
        ->and($after->failure($id))->toBeNull();
})->with([[Rrn::class, '840229001'], [Bis::class, '842229001']]);

it('withholds partial Belgian fields and creation dates even for broad bounds', function (string $class, string $body): void {
    $day = new DateTimeImmutable('2026-03-14');
    $id = $class::parse($body.sprintf('%02d', 97 - (int) $body % 97), $day);
    expect((new PersonalRequirements($day, minAge: 0))->failure($id))->toBe(RequirementFailure::Unavailable)
        ->and(CivilAge::years($id, $day))->toBeNull();
})->with([[Rrn::class, '850001001'], [Rrn::class, '850300001'], [Bis::class, '854001001'], [Bis::class, '216315001']]);

it('keeps decisive date failures when a separate requirement is unavailable', function (): void {
    $day = new DateTimeImmutable('2026-03-14');
    $body = '852315001';
    $value = Bis::parse($body.sprintf('%02d', 97 - (int) $body % 97), $day);
    expect((new PersonalRequirements($day, sex: EncodedSex::Male, minAge: 0))->failure($value))->toBe(RequirementFailure::Unavailable)
        ->and((new PersonalRequirements($day, sex: EncodedSex::Male, maxAge: 1))->failure($value))->toBe(RequirementFailure::Mismatch);
});
