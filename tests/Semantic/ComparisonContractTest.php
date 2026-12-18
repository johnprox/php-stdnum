<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\IT\CodiceFiscale\CodiceFiscale;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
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
