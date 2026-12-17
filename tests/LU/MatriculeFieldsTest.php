<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\LU\LegalMatricule;
use Stdnum\LU\Matricule;

// Independent synthetic cases in Matricule/TestVectors. Even when all
// positions are known, the year of entry can replace the year of birth.
it('keeps the Luxembourg year distinct from the known birth components', function (string $code, int $year, ?int $month, ?int $day): void {
    $id = Matricule::parse($code, new DateTimeImmutable('2026-06-15'));
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect($copy->getEncodedYear())->toBe($year)
            ->and($copy->getBirthMonth())->toBe($month)
            ->and($copy->getBirthDay())->toBe($day)
            ->and($copy)->not->toBeInstanceOf(EncodesBirthDate::class);
    }
})->with([
    ['2000022961729', 2000, 2, 29],
    ['1985022950767', 1985, 2, 29],
    ['1985000012375', 1985, null, null],
    ['1985030045680', 1985, 3, null],
    ['1950001578993', 1950, null, 15],
    ['2026123142134', 2026, 12, 31],
]);

// LegalMatricule/TestVectors gives the independent series controls.
// Altering the first check to 5 exercises a tolerated unverified series.
it('reads the Luxembourg legal entity fields independently of the control series', function (string $code, ?int $year, string $form): void {
    $id = LegalMatricule::parse($code);
    expect($id->getEncodedYear())->toBe($year)
        ->and($id->getLegalFormCode())->toBe($form)
        ->and(unserialize(serialize($id))->getLegalFormCode())->toBe($form);
})->with([
    ['20242000014', 2024, '20'],
    ['20242000015', 2024, '20'],
    ['00002501007', null, '25'],
    ['20109999998', 2010, '99'],
    ['20212400019', 2021, '24'],
]);

it('returns construction parameters without extending either generation subset', function (): void {
    $person = Matricule::fake(birthDate: new DateTimeImmutable('1988-03-20'), seed: 1);
    $company = LegalMatricule::fake(year: 1991, seed: 2);
    expect($person->getEncodedYear())->toBe(1988)
        ->and($person->getBirthMonth())->toBe(3)
        ->and($person->getBirthDay())->toBe(20)
        ->and($company->getEncodedYear())->toBe(1991)
        ->and($company->getLegalFormCode())->toBe('24')
        ->and(LegalMatricule::fake(year: 0, seed: 3)->getEncodedYear())->toBeNull();
});
