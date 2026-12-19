<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Tests\Faker\SkRc;

use DateTimeImmutable;
use DateTimeZone;
use Error;
use InvalidArgumentException;
use ReflectionMethod;
use Stdnum\Contract\Fakeable;
use Stdnum\SK\Rc;
use Stdnum\SK\RcFormat;
use Throwable;
use TypeError;

/*
 * Spec-first synthetics: Act301/1995 Z.z. §2(2)-(5), current served text from
 * 2024-07-15, names rodné číslo, YYMMDD, female month+50, nine digits for births
 * through1953, ten digits thereafter with the whole number divisible by11.
 * https://static.slov-lex.sk/static/SK/ZZ/1995/301/20240715.print.html
 * No Czech overflow bands or remainder10 exception are imported.
 */

/** Independently invert the width/1953 boundary and verify divisibility by alternating sum. */
function hasFormation(string $value, DateTimeImmutable $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^[0-9]{9,10}$/D', $value) !== 1) {
        return false;
    }
    $long = strlen($value) === 10;
    $year = (int) substr($value, 0, 2);
    $year += $long ? ($year < 54 ? 2000 : 1900) : ($year < 54 ? 1900 : 1800);
    $rawMonth = (int) substr($value, 2, 2);
    $female = $rawMonth >= 51 && $rawMonth <= 62;
    $month = $female ? $rawMonth - 50 : $rawMonth;
    $day = (int) substr($value, 4, 2);
    $written = sprintf('%04d-%02d-%02d', $year, $month, $day);
    if (! checkdate($month, $day, $year) || $written > $now->format('Y-m-d')
        || $written < '1854-01-01' || $written > '2053-12-31'
        || ($date !== null && $date !== $written)
        || ($sex !== null && ($female ? 'female' : 'male') !== $sex)
        || $long !== ($written >= '1954-01-01')) {
        return false;
    }
    $alternating = 0;
    foreach (str_split($value) as $position => $character) {
        $alternating += ($position % 2 === 0 ? 1 : -1) * (int) $character;
    }

    return ! $long || $alternating % 11 === 0;
}

it('anchors SK width, century and strict divisibility with independently constructed vectors', function (string $value, string $date, string $sex): void {
    $now = new DateTimeImmutable('2150-06-15');
    expect(hasFormation($value, $now, $date, $sex))->toBeTrue()
        ->and(Rc::check($value, now: $now))->toBeNull();
})->with([
    ['540101000', '1854-01-01', 'male'],
    ['545101999', '1854-01-01', 'female'],
    ['000101000', '1900-01-01', 'male'],
    ['536231999', '1953-12-31', 'female'],
    ['5401010010', '1954-01-01', 'male'],
    ['5451010004', '1954-01-01', 'female'],
    ['0002290002', '2000-02-29', 'male'],
    ['5362310008', '2053-12-31', 'female'],
]);

it('exposes SK complete-date and sex options under Fakeable', function (): void {
    expect(is_subclass_of(Rc::class, Fakeable::class))->toBeTrue();
    $parameters = (new ReflectionMethod(Rc::class, 'fake'))->getParameters();
    expect(array_map(static fn ($parameter): string => $parameter->getName(), $parameters))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);
    foreach ($parameters as $parameter) {
        expect($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull();
    }
    expect(Rc::fake())->toBeInstanceOf(Rc::class);
});

it('independently verifies 2000 SK seeds in default, historical and modern branches', function (): void {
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

it('preserves SK exact civil date and sex at width, leap and century seams', function (string $date): void {
    $now = new DateTimeImmutable('2150-06-15');
    $birth = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
    foreach (['male', 'female'] as $sex) {
        foreach ([0, 1, 42, -1, PHP_INT_MIN, PHP_INT_MAX] as $seed) {
            $value = Rc::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now)->value();
            expect(hasFormation($value, $now, $date, $sex))->toBeTrue();
        }
    }
})->with(['1854-01-01', '1899-12-31', '1900-01-01', '1900-02-28', '1953-12-31', '1954-01-01', '1999-12-31', '2000-01-01', '2000-02-29', '2053-12-31']);

it('reaches SK three-digit serial boundaries including000 without borrowed Czech exclusions', function (): void {
    $birth = new DateTimeImmutable('1953-12-31');
    $now = new DateTimeImmutable('2026-06-15');
    expect(Rc::fake(birthDate: $birth, sex: 'male', seed: 1216, now: $now)->value())->toBe('531231000')
        ->and(Rc::fake(birthDate: $birth, sex: 'female', seed: 43, now: $now)->value())->toBe('536231999');
});

it('selects both ends of the SK modern four-digit suffix domain without retries', function (): void {
    $date = new DateTimeImmutable('1954-01-01');
    $now = new DateTimeImmutable('2026-06-15');
    expect(Rc::fake(birthDate: $date, sex: 'male', seed: 1216, now: $now)->value())->toBe('5401010010')
        ->and(Rc::fake(birthDate: $date, sex: 'male', seed: 43, now: $now)->value())->toBe('5401019998')
        ->and(Rc::fake(birthDate: $date, sex: 'female', seed: 1216, now: $now)->value())->toBe('5451010004')
        ->and(Rc::fake(birthDate: $date, sex: 'female', seed: 43, now: $now)->value())->toBe('5451019992');
});

it('clips SK defaults at today and the last representable year without changing requested dates', function (): void {
    foreach (['1854-01-01', '1854-01-02', '1854-02-28', '1900-01-01', '2024-02-29', '2150-06-15', '9999-12-31'] as $clock) {
        $now = new DateTimeImmutable($clock);
        foreach ([0, 42, 999, -1] as $seed) {
            expect(hasFormation(Rc::fake(seed: $seed, now: $now)->value(), $now))->toBeTrue();
        }
    }
    $now = new DateTimeImmutable('2026-06-15');
    expect(hasFormation(Rc::fake(birthDate: $now, sex: 'female', seed: 42, now: $now)->value(), $now, '2026-06-15', 'female'))->toBeTrue();
});

it('refuses impossible SK combinations before the RNG for every seed', function (): void {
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

it('rejects Czech exceptional checksum and overflow independently of constructor acceptance', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach (['8501010090', '0421010007', '0471010023', '5352310000'] as $wrong) {
        expect(hasFormation($wrong, $now))->toBeFalse();
    }
});

it('preserves SK uint32 determinism and leaves the global RNG alone when seeded', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach ([[0, 4294967296], [-1, 4294967295], [42, 4294967338], [PHP_INT_MIN, 0], [PHP_INT_MAX, -1]] as [$left, $right]) {
        expect(Rc::fake(seed: $left, now: $now)->value())->toBe(Rc::fake(seed: $right, now: $now)->value());
    }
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

it('keeps SK strict argument and unsupported option failures before random draws', function (): void {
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

it('preserves the seeded choice of month band when sex is omitted', function (): void {
    $birth = new DateTimeImmutable('2000-02-29');
    foreach ([0 => 'male', 14 => 'male', 42 => 'female'] as $seed => $expectedSex) {
        $value = Rc::fake(birthDate: $birth, seed: $seed, now: $birth)->value();
        expect(hasFormation($value, $birth, '2000-02-29', $expectedSex))->toBeTrue();
    }
});

it('includes 0000 and 9999 only for the dates on which they satisfy mod 11', function (): void {
    $birth = new DateTimeImmutable('1954-01-11');
    expect(Rc::fake(birthDate: $birth, sex: 'male', seed: 1216, now: $birth)->value())->toBe('5401110000')
        ->and(Rc::fake(birthDate: $birth, sex: 'male', seed: 43, now: $birth)->value())->toBe('5401119999');
    $previous = $birth->modify('-1 day');
    expect(Rc::fake(birthDate: $previous, sex: 'male', seed: 43, now: $birth)->value())->toBe('5401109989');
});
