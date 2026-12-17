<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BA\Jmbg as Bosnia;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\ME\Jmbg as Montenegro;
use Stdnum\MK\Jmbg as NorthMacedonia;
use Stdnum\RS\Jmbg as Serbia;
use Stdnum\Semantic\EncodedSex;
use Stdnum\SI\Emso;

// Synthetic fields. Group III is exactly three digits. Group IV preserves
// the register even where allocation is unchecked. Each authority independently
// splits group V at 499/500. Final zero is opaque for the four JMBG validators.
// SI EMŠO control digits use the Slovenian regulation art. 4.
it('reads register and date fields without attributing a millennium', function (string $class, string $register): void {
    foreach ([
        ['2902000', '499', '9', 29, 2, '000', EncodedSex::Male],
        ['2902000', '500', '6', 29, 2, '000', EncodedSex::Female],
        ['3112999', '000', '8', 31, 12, '999', EncodedSex::Male],
        ['0101001', '999', '1', 1, 1, '001', EncodedSex::Female],
    ] as [$date, $serial, $check, $day, $month, $suffix, $sex]) {
        $area = $class === Emso::class && $suffix !== '000' ? ($suffix === '999' ? '59' : '00') : $register;
        $value = $date.$area.$serial.($class === Emso::class ? $check : '0');
        $number = $class::parse($value);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy)->toBeInstanceOf(EncodesSex::class)
                ->and($copy)->not->toBeInstanceOf(EncodesBirthDate::class)
                ->and($copy->getBirthDay())->toBe($day)
                ->and($copy->getBirthMonth())->toBe($month)
                ->and($copy->getBirthYearSuffix())->toBe($suffix)
                ->and($copy->getRegisterCode())->toBe($area)
                ->and($copy->getSex())->toBe($sex)
                ->and(json_encode($copy))->toBe('"'.$value.'"');
        }
    }
})->with([
    [Bosnia::class, '01'], // Law art. 4. Foreigner rule arts. 4–5.
    [Montenegro::class, '24'], // Central Population Register Act art. 22.
    [NorthMacedonia::class, '41'], // Personal Number Act art. 4.
    [Serbia::class, '70'], // 24/18 arts. 4–5.
    [Emso::class, '50'], // ZCRP art. 8.
]);

it('preserves the restricted synthetic register profiles', function (string $class, string $register, string $year): void {
    $id = $class::fake(seed: 77, now: new DateTimeImmutable('2026-06-15'));
    expect($id->getRegisterCode())->toBe($register)
        ->and($id->getBirthYearSuffix())->toBe($year)
        ->and($id->getSex())->toBe(EncodedSex::Male);
})->with([
    [Bosnia::class, '11', '016'],
    [Montenegro::class, '24', '009'],
    [NorthMacedonia::class, '41', '985'],
    [Serbia::class, '71', '985'],
]);

it('returns only the EMŠO year suffix even with explicit date generation', function (): void {
    $number = Emso::fake(birthDate: new DateTimeImmutable('2000-02-29'), sex: 'female', seed: 1);
    expect($number->getBirthYearSuffix())->toBe('000')
        ->and($number->getBirthMonth())->toBe(2)
        ->and($number->getBirthDay())->toBe(29)
        ->and($number->getSex())->toBe(EncodedSex::Female);
});
