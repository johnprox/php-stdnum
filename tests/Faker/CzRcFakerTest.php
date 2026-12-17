<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Tests\Faker\CzRc;

use DateTimeImmutable;
use DateTimeZone;
use Error;
use InvalidArgumentException;
use ReflectionMethod;
use Stdnum\Contract\Fakeable;
use Stdnum\CZ\Rc;
use Stdnum\CZ\RcFormat;
use Throwable;
use TypeError;

/*
 * Spec-first synthetic vectors: Act133/2000 §13(3)-(4), MV's current guidance
 * /rodne-cislo-obecne and ČSSZ Standardní kontrola. Nine-digit suffix001..999;
 * ten-digit ordinary suffix0001..9999 and whole-number divisibility by11.
 * No exceptional remainder10, month overflow, EČP or allocation claim.
 */

/** Independent date inversion and alternating-sum divisibility, without production helpers. */
function hasFormation(string $value, DateTimeImmutable $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^[0-9]{9,10}$/D', $value) !== 1) {
        return false;
    }
    $long = strlen($value) === 10;
    $yy = (int) substr($value, 0, 2);
    $year = $long ? ($yy <= 53 ? 2000 + $yy : 1900 + $yy) : ($yy <= 53 ? 1900 + $yy : 1800 + $yy);
    $rawMonth = (int) substr($value, 2, 2);
    $female = $rawMonth >= 51 && $rawMonth <= 62;
    $month = $female ? $rawMonth - 50 : $rawMonth;
    $day = (int) substr($value, 4, 2);
    $written = sprintf('%04d-%02d-%02d', $year, $month, $day);
    if (! checkdate($month, $day, $year)
        || $written < '1854-01-01' || $written > '2053-12-31' || $written > $now->format('Y-m-d')
        || ($date !== null && $written !== $date)
        || ($sex !== null && ($female ? 'female' : 'male') !== $sex)
        || $long !== ($written >= '1954-01-01')
        || (int) substr($value, 6) < 1) {
        return false;
    }
    $alternating = 0;
    foreach (str_split($value) as $position => $digit) {
        $alternating += ($position % 2 === 0 ? 1 : -1) * (int) $digit;
    }

    return ! $long || $alternating % 11 === 0;
}

it('anchors CZ ordinary date width and checksum with independent synthetic vectors', function (string $value, string $date, string $sex): void {
    $now = new DateTimeImmutable('2150-06-15');
    expect(hasFormation($value, $now, $date, $sex))->toBeTrue()
        ->and(Rc::check($value, now: $now))->toBeNull();
})->with([
    ['540101001', '1854-01-01', 'male'],
    ['545101999', '1854-01-01', 'female'],
    ['600101001', '1860-01-01', 'male'],
    ['000101001', '1900-01-01', 'male'],
    ['536231999', '1953-12-31', 'female'],
    ['5401010010', '1954-01-01', 'male'],
    ['5451010004', '1954-01-01', 'female'],
    ['0002290002', '2000-02-29', 'male'],
    ['0052290007', '2000-02-29', 'female'],
    ['5362310008', '2053-12-31', 'female'],
]);

it('exposes CZ birthDate sex seed and now under Fakeable', function (): void {
    expect(is_subclass_of(Rc::class, Fakeable::class))->toBeTrue();
    $parameters = (new ReflectionMethod(Rc::class, 'fake'))->getParameters();
    expect(array_map(static fn ($parameter): string => $parameter->getName(), $parameters))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);
    foreach ($parameters as $parameter) {
        expect($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull();
    }
    expect(Rc::fake())->toBeInstanceOf(Rc::class);
});

it('independently verifies 2000 CZ seeds per default historical and modern branch', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $failures = [];
    $widths = [];
    $sexes = [];
    foreach ([null, '1854-02-28', '2000-02-29'] as $date) {
        for ($seed = 0; $seed < 2000; $seed++) {
            try {
                $birth = $date === null ? null : new DateTimeImmutable($date);
                $number = Rc::fake(birthDate: $birth, seed: $seed, now: $now);
                $value = $number->value();
                if (! hasFormation($value, $now, $date)
                    || Rc::fake(birthDate: $birth, seed: $seed, now: $now)->value() !== $value
                    || Rc::parse($number->format(RcFormat::Separated), now: $now)->value() !== $value) {
                    $failures[] = [$date, $seed];
                }
                $widths[strlen($value)] = true;
                $sexes[(int) substr($value, 2, 2) > 50 ? 'female' : 'male'] = true;
            } catch (Throwable $exception) {
                $failures[] = [$date, $seed, $exception::class];
            }
            if (count($failures) >= 3) {
                break 2;
            }
        }
    }
    $seenWidths = array_keys($widths);
    $seenSexes = array_keys($sexes);
    sort($seenWidths);
    sort($seenSexes);
    expect($failures)->toBe([])->and($seenWidths)->toBe([9, 10])->and($seenSexes)->toBe(['female', 'male']);
});

it('keeps CZ exact civil dates sex width and centuries at every seam', function (string $date): void {
    $now = new DateTimeImmutable('2150-06-15');
    $birth = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
    foreach (['male', 'female'] as $sex) {
        foreach ([0, 1, 42, -1, PHP_INT_MIN, PHP_INT_MAX] as $seed) {
            expect(hasFormation(Rc::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now)->value(), $now, $date, $sex))->toBeTrue();
        }
    }
})->with(['1854-01-01', '1859-12-31', '1860-01-01', '1869-12-31', '1870-01-01', '1899-12-31', '1900-01-01', '1900-02-28', '1953-12-31', '1954-01-01', '1999-12-31', '2000-01-01', '2000-02-29', '2053-12-31']);

it('covers CZ nonzero serial endpoints for each width and avoids unavailable controls', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $historical = new DateTimeImmutable('1953-12-31');
    expect(Rc::fake(birthDate: $historical, sex: 'male', seed: 1216, now: $now)->value())->toBe('531231001')
        ->and(Rc::fake(birthDate: $historical, sex: 'female', seed: 43, now: $now)->value())->toBe('536231999');
    $modern = new DateTimeImmutable('1954-01-01');
    expect(Rc::fake(birthDate: $modern, sex: 'male', seed: 1216, now: $now)->value())->toBe('5401010010')
        ->and(Rc::fake(birthDate: $modern, sex: 'male', seed: 43, now: $now)->value())->toBe('5401019998')
        ->and(Rc::fake(birthDate: $modern, sex: 'female', seed: 1216, now: $now)->value())->toBe('5451010004')
        ->and(Rc::fake(birthDate: $modern, sex: 'female', seed: 43, now: $now)->value())->toBe('5451019992');
    // This day permits an all-zero ending mathematically; ordinary generation omits it.
    $zeroDay = new DateTimeImmutable('1954-01-11');
    expect(Rc::check('5401110000', now: $now))->toBeNull()
        ->and(Rc::fake(birthDate: $zeroDay, sex: 'male', seed: 1216, now: $now)->value())->toBe('5401110011');
});

it('distinguishes CZ ordinary formation from historical overflow and ECP shapes', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    expect(Rc::check('8501010090', now: $now))->toBeNull();
    foreach (['8501010090', '0421010007', '0471010023', '530141600', '5401110000', '531231000'] as $wrongSubset) {
        expect(hasFormation($wrongSubset, $now))->toBeFalse();
    }
});

it('clips CZ default dates to the reference day and finite representable domain', function (): void {
    foreach (['1854-01-01', '1854-01-02', '1900-01-01', '1954-01-01', '2024-02-29', '2150-06-15', '9999-12-31'] as $clock) {
        $now = new DateTimeImmutable($clock);
        foreach ([0, 42, 999, -1] as $seed) {
            expect(hasFormation(Rc::fake(seed: $seed, now: $now)->value(), $now))->toBeTrue();
        }
    }
    $now = new DateTimeImmutable('2026-06-15 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
    expect(hasFormation(Rc::fake(birthDate: $now, sex: 'female', seed: 42, now: $now)->value(), $now, '2026-06-15', 'female'))->toBeTrue();
});

it('refuses impossible CZ date sex and clock combinations before RNG creation', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach ([
        ['birthDate' => new DateTimeImmutable('1853-12-31'), 'now' => $now],
        ['birthDate' => new DateTimeImmutable('2054-01-01'), 'now' => new DateTimeImmutable('2150-06-15')],
        ['birthDate' => $now->modify('+1 day'), 'now' => $now],
        ['birthDate' => $now->setDate(10000, 1, 1), 'now' => $now],
        ['now' => new DateTimeImmutable('1853-12-31')],
        ['now' => $now->setDate(10000, 1, 1)],
        ['now' => $now->setDate(PHP_INT_MIN, 1, 1)],
        ['sex' => 'Female', 'now' => $now],
        ['sex' => '', 'now' => $now],
        ['sex' => 'female ', 'now' => $now],
    ] as $options) {
        foreach ([null, 0, 42, -1] as $seed) {
            mt_srand(491);
            $next = mt_rand();
            mt_srand(491);
            try {
                expect(static fn () => Rc::fake(...[...$options, 'seed' => $seed]))->toThrow(InvalidArgumentException::class)
                    ->and(mt_rand())->toBe($next);
            } finally {
                mt_srand();
            }
        }
    }
});

it('preserves CZ uint32 determinism positional options and seeded global RNG state', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach ([[0, 4294967296], [-1, 4294967295], [42, 4294967338], [PHP_INT_MIN, 0], [PHP_INT_MAX, -1]] as [$left, $right]) {
        expect(Rc::fake(seed: $left, now: $now)->value())->toBe(Rc::fake(seed: $right, now: $now)->value());
    }
    $birth = new DateTimeImmutable('2000-02-29');
    expect(Rc::fake($birth, 'male', 42, $now)->value())->toBe(Rc::fake(birthDate: $birth, sex: 'male', seed: 42, now: $now)->value());
    mt_srand(491);
    $next = mt_rand();
    mt_srand(491);
    try {
        Rc::fake(seed: 42, now: $now);
        expect(mt_rand())->toBe($next);
    } finally {
        mt_srand();
    }
});

it('keeps CZ strict argument and unsupported option failures before draws', function (): void {
    foreach ([
        [static fn () => Rc::fake(serial: 0), Error::class],
        [static fn () => Rc::fake(minAge: '18'), TypeError::class],
        [static fn () => Rc::fake(sex: 1), TypeError::class],
        [static fn () => Rc::fake(birthDate: '2000-01-01'), TypeError::class],
        [static fn () => Rc::fake(seed: '42'), TypeError::class],
        [static fn () => Rc::fake(now: '2026-06-15'), TypeError::class],
    ] as [$call, $error]) {
        mt_srand(491);
        $next = mt_rand();
        mt_srand(491);
        try {
            expect($call)->toThrow($error)->and(mt_rand())->toBe($next);
        } finally {
            mt_srand();
        }
    }
});

it('uses the first seeded draw for sex when only the Czech birth date is supplied', function (): void {
    $date = new DateTimeImmutable('1954-01-01');
    // Mulberry32's first fractions for 14 and 1 are 0.448 and 0.627.
    expect(substr(Rc::fake(birthDate: $date, seed: 14)->value(), 2, 2))->toBe('01')
        ->and(substr(Rc::fake(birthDate: $date, seed: 1)->value(), 2, 2))->toBe('51');
});

it('includes the largest divisible four-digit Czech suffix without overflowing its width', function (): void {
    // The first six digits times 10000 are 0 and 10 modulo eleven.
    // With seed 43 the first draw takes the last multiple in either interval.
    expect(Rc::fake(birthDate: new DateTimeImmutable('1954-01-11'), sex: 'male', seed: 43)->value())->toBe('5401119999')
        ->and(Rc::fake(birthDate: new DateTimeImmutable('1954-01-10'), sex: 'male', seed: 43)->value())->toBe('5401109989');
});
