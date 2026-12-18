<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BG\Egn;
use Stdnum\CN\Ric;
use Stdnum\DK\Cpr;
use Stdnum\EE\Isikukood;
use Stdnum\FI\Hetu;
use Stdnum\HU\Adoazonosito;
use Stdnum\LT\AsmensKodas;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;

$schemes = [Egn::class, Ric::class, Cpr::class, Isikukood::class, Hetu::class, Adoazonosito::class, AsmensKodas::class, Stdnum\CZ\Rc::class, Stdnum\SK\Rc::class];

it('clips a single-year choice to independently known civil boundaries', function (string $class): void {
    // At 29 Feb 2024 a person aged 23 was born 1 March 2000 through 28 February 2001.
    $at = new DateTimeImmutable('2024-02-29 23:59 -12:00');
    foreach ([0, 1, 42, -1, 1729] as $seed) {
        $value = $class::fake(minAge: 23, maxAge: 23, seed: $seed, now: $at);
        expect($value->encodedBirthDate()->format('Y-m-d'))->toBeGreaterThanOrEqual('2000-03-01')->toBeLessThanOrEqual('2001-02-28')
            ->and(CivilAge::years($value, $at))->toBe(23)
            ->and($class::fake(minAge: 23, maxAge: 23, seed: $seed, now: $at)->compact())->toBe($value->compact());
    }
    $explicit = new DateTimeImmutable('2000-02-29 00:01 +14:00');
    expect($class::fake(minAge: 0, maxAge: 0, birthDate: $explicit, seed: 7, now: $at)->compact())
        ->toBe($class::fake(birthDate: $explicit, seed: 7, now: $at)->compact())
        ->and(fn () => $class::fake(minAge: 1, maxAge: 0, birthDate: $explicit, now: $at))->toThrow(InvalidArgumentException::class)
        ->and(CivilAge::years($class::fake(maxAge: 0, now: $at), $at))->toBe(0)
        ->and(CivilAge::years($class::fake(minAge: 100, now: $at), $at))->toBe(100);
})->with($schemes);

it('only draws from unambiguous EGN years for age selection', function (): void {
    $at = new DateTimeImmutable('1900-01-01');
    expect(Egn::fake(maxAge: 0, seed: 42, now: $at)->encodedBirthDate()->format('Y-m-d'))->toBe('1900-01-01')
        ->and(fn () => Egn::fake(minAge: 1, now: $at))->toThrow(InvalidArgumentException::class)
        ->and(Egn::fake(birthDate: $at->modify('-1 day'), seed: 42, now: $at)->encodedBirthDate())->toBeNull();
});

it('includes the first civil day in new age draws regardless of the process timezone', function (string $class): void {
    // The first mulberry32 draw is zero when the seed cancels its increment.
    $at = new DateTimeImmutable('2024-02-29 23:59 -12:00');
    $zone = date_default_timezone_get();
    try {
        date_default_timezone_set('Pacific/Kiritimati');
        $value = $class::fake(seed: -1831565813, now: $at, minAge: 23, maxAge: 23);
        expect($value->encodedBirthDate()->format('c'))->toBe('2000-03-01T00:00:00+00:00');
    } finally {
        date_default_timezone_set($zone);
    }
})->with([Ric::class, Isikukood::class]);

it('honours an explicit birthday even when the valid age bounds have no synthetic dates', function (string $class): void {
    // At this reference age 300 would require a 1723 or 1724 birth, outside every profile here.
    $at = new DateTimeImmutable('2024-02-29');
    $birth = new DateTimeImmutable('2000-02-29');
    expect(fn () => $class::fake(minAge: 300, maxAge: 300, seed: 7, now: $at))->toThrow(InvalidArgumentException::class);

    $diagnostic = false;
    set_error_handler(static function () use (&$diagnostic): bool {
        $diagnostic = true;

        return true;
    });
    try {
        $draw = fn () => $class::fake(birthDate: $birth, minAge: 300, maxAge: 300, seed: 7, now: $at);
        expect($draw)->not->toThrow(InvalidArgumentException::class);
    } finally {
        restore_error_handler();
    }
    expect($diagnostic)->toBeFalse();
})->with($schemes);

it('intersects Belgian age draws with complete unambiguous years and preserves explicit dates', function (string $class): void {
    $day = new DateTimeImmutable('2024-02-29 23:59 -12:00');
    $historical = new DateTimeImmutable('1999-12-31');
    $first = new DateTimeImmutable('2000-01-01 00:01 +14:00');
    $floorSeed = -1831565813; // First mulberry32 draw is zero.
    $value = $class::fake(sex: 'female', seed: $floorSeed, now: $day, minAge: 24);
    expect($value->encodedBirthDate()->format('Y-m-d'))->toBe('2000-01-01')
        ->and($value->encodedSex())->toBe(Stdnum\Semantic\EncodedSex::Female)
        ->and(CivilAge::years($value, $day))->toBe(24)
        ->and($class::fake(seed: 42, now: $first, maxAge: 0)->encodedBirthDate()->format('Y-m-d'))->toBe('2000-01-01')
        ->and(fn () => $class::fake(minAge: 25, now: $day))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $class::fake(maxAge: 0, now: $historical))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $class::fake(birthDate: $first, now: $day, minAge: 2, maxAge: 1))->toThrow(InvalidArgumentException::class);

    $legacy = $class::fake(birthDate: $historical, seed: 42, now: $day, maxAge: 0);
    expect($legacy->encodedBirthDate())->toBeNull()
        ->and($legacy->compact())->toBe($class::fake(birthDate: $historical, seed: 42, now: $day)->compact());
    foreach ([0, 1, 42, 1729] as $seed) {
        $draw = $class::fake(sex: 'male', seed: $seed, now: $day, minAge: 23, maxAge: 23);
        expect($draw->encodedSex())->toBe(Stdnum\Semantic\EncodedSex::Male)
            ->and(CivilAge::years(unserialize(serialize($draw)), $day))->toBe(23)
            ->and($draw->encodedBirthDate()->format('Y-m-d'))->toBeGreaterThanOrEqual('2000-03-01')->toBeLessThanOrEqual('2001-02-28');
    }
})->with([Stdnum\BE\Bis::class, Stdnum\BE\Rrn::class]);

it('preserves the sex and counter draws after selecting the single eligible Belgian day', function (string $class, string $male, string $female): void {
    // At 2000-01-01 age zero permits one definitive day. Independent
    // mulberry32 second fractions 0.44829 and 0.62519 choose parity.
    // Third fractions 0.85246 and 0.30066 select one of 500 BIS or 499 RRN
    // counters per parity. Art. 4 controls include the prefix 2.
    $day = new DateTimeImmutable('2000-01-01');
    foreach ([[42, $male, EncodedSex::Male], [8, $female, EncodedSex::Female]] as [$seed, $expected, $sex]) {
        $draw = $class::fake(seed: $seed, now: $day, maxAge: 0);
        expect($draw->encodedSex())->toBe($sex)
            ->and($draw->compact())->toBe($expected);
    }
})->with([
    [Stdnum\BE\Bis::class, '00410185315', '00410130083'],
    [Stdnum\BE\Rrn::class, '00010185128', '00010130292'],
]);

it('includes the first eligible RIC and isikukood day when clipping to age zero', function (string $class, string $expected): void {
    // NativeProfiles independent endpoint calculations. Seed 42 uses a
    // date draw even on a singleton interval, then sequence 448 for RIC
    // or the male band and serial 606 for isikukood.
    $day = new DateTimeImmutable('1800-01-01 00:01 +14:00');
    expect(Outcome::of(fn () => $class::fake(seed: 42, now: $day, maxAge: 0)->compact() === $expected))->toBeTrue();
})->with([
    [Ric::class, '110105180001014484'],
    [Isikukood::class, '10001016061'],
]);
