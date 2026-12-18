<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EE\Isikukood;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;

it('skips exactly the isikukood draws fixed by the caller', function (): void {
    // Independent JS mulberry32 seed 42. Mapping draws 1/2/3 to the
    // 001–710 profile gives serials 427/319/606. DG TAXUD table 14.
    $now = new DateTimeImmutable('2026-06-15');
    $date = new DateTimeImmutable('2000-02-29 23:45 -11:00');
    expect(Isikukood::fake(42, $now)->value())->toBe('33602156060')
        ->and(Isikukood::fake(42, $now, birthDate: $date)->value())->toBe('60002293191')
        ->and(Isikukood::fake(42, $now, sex: EncodedSex::Female)->value())->toBe('43602153190')
        ->and(Isikukood::fake(42, $now, birthDate: $date, sex: EncodedSex::Female)->value())->toBe('60002294275');
});

it('carries only ordinary Estonian century bands and the written day', function (): void {
    $now = new DateTimeImmutable('2100-01-01');
    foreach (['1800-01-01', '1900-01-01', '2000-01-01', '2099-12-31'] as $day) {
        foreach ([EncodedSex::Male, EncodedSex::Female] as $sex) {
            $number = Isikukood::fake(seed: 2, now: $now, birthDate: new DateTimeImmutable($day), sex: $sex);
            expect($number->encodedBirthDate()->format('Y-m-d'))->toBe($day)
                ->and($number->encodedSex())->toBe($sex);
        }
    }
    foreach (['1799-12-31', '2100-01-01'] as $day) {
        expect(fn () => Isikukood::fake(now: $now, birthDate: new DateTimeImmutable($day)))->toThrow(InvalidArgumentException::class);
    }
    expect(fn () => Isikukood::fake(now: new DateTimeImmutable('2000-02-28'), birthDate: new DateTimeImmutable('2000-02-29')))->toThrow(InvalidArgumentException::class);
});

it('uses the second Estonian weight row when the seeded body gives remainder ten', function (): void {
    // NativeProfiles seed 25 selects 1935-05-30, female, serial 409.
    // DG TAXUD table 14 gives first sum 109 (remainder 10), then 139 (7).
    $day = new DateTimeImmutable('2026-06-15');
    expect(Outcome::of(fn () => Isikukood::fake(seed: 25, now: $day)->value()))->toBe('43505304097');
});
