<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Tests\Faker\BeBis;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use ReflectionMethod;
use Stdnum\BE\Bis;
use Stdnum\BE\BisFormat;
use Stdnum\BE\Rrn;
use Stdnum\Contract\Fakeable;

/*
 * Spec-first synthetic vectors: Royal Decree 8 February 1991, arts 1–4, consolidated
 * through 14 July 2010; art. 4's post-2000 amendment effective 21 November 1998.
 * https://www.ejustice.just.fgov.be/eli/arrete/1991/02/08/1991022467/justel
 * BIS is the BCSS number of persons not in the National Register. Known sex
 * increases month by40; a three-digit order number is odd male/even female.
 * Unlike RRN, this decree supplies no 000/999 prohibition. No allocation claim.
 */
function formation(string $value, DateTimeImmutable $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^\d{11}$/D', $value) !== 1) {
        return false;
    }
    $body = (int) substr($value, 0, 9);
    $control = (int) substr($value, 9);
    $century = ($body + $control) % 97 === 0 ? 1900 : 2000;
    $year = $century + (int) substr($value, 0, 2);
    $month = (int) substr($value, 2, 2) - 40;
    $day = (int) substr($value, 4, 2);
    $written = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $controlled = $body + ($century === 2000 ? 2000000000 : 0);

    return $control >= 1 && $control <= 97 && ($controlled + $control) % 97 === 0
        && checkdate($month, $day, $year) && $written <= $now->format('Y-m-d')
        && $written >= '1900-01-01' && $written <= '2099-12-31'
        && ($date === null || $date === $written)
        && ($sex === null || (int) $value[8] % 2 === ($sex === 'male' ? 1 : 0));
}

it('anchors BIS offset century and full counter boundaries independently', function (string $value, string $date, string $sex): void {
    $now = new DateTimeImmutable('2150-01-01');
    expect(formation($value, $now, $date, $sex))->toBeTrue()
        ->and(Bis::check($value, $now))->toBeNull()
        ->and(Rrn::isValid($value, $now))->toBeFalse()
        ->and(formation(substr($value, 0, 9).'00', $now))->toBeFalse();
})->with([
    ['00410100063', '1900-01-01', 'female'],
    ['00410199934', '1900-01-01', 'male'],
    ['99523199830', '1999-12-31', 'female'],
    ['00410100092', '2000-01-01', 'female'],
    ['00422999906', '2000-02-29', 'male'],
    ['99523199859', '2099-12-31', 'female'],
]);

it('exposes complete-date BIS generation through Fakeable', function (): void {
    expect(is_subclass_of(Bis::class, Fakeable::class))->toBeTrue();
    $parameters = (new ReflectionMethod(Bis::class, 'fake'))->getParameters();
    expect(array_map(static fn ($parameter): string => $parameter->getName(), $parameters))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);
    foreach ($parameters as $parameter) {
        expect($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull();
    }
    expect(Bis::fake())->toBeInstanceOf(Bis::class);
});

it('checks BIS default and both centuries over 2000 seeds each independently', function (): void {
    $now = new DateTimeImmutable('2150-06-15');
    $failures = [];
    $controls = [];
    $endpoints = [];
    foreach ([null, '1900-01-01', '2000-02-29'] as $date) {
        for ($seed = 0; $seed < 2000; $seed++) {
            $birth = $date === null ? null : new DateTimeImmutable($date);
            $sex = $seed % 2 === 0 ? 'male' : 'female';
            $number = Bis::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now);
            $value = $number->value();
            if (! formation($value, $now, $date, $sex)
                || Bis::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now)->value() !== $value
                || Bis::parse($number->format(BisFormat::Separated), $now)->value() !== $value) {
                $failures[] = [$date, $seed, $value];
            }
            $controls[(int) substr($value, 9)] = true;
            $endpoints[(int) substr($value, 6, 3)] = true;
        }
    }
    expect($failures)->toBe([])->and(count($controls))->toBe(97)
        ->and(isset($endpoints[0], $endpoints[999]))->toBeTrue();
});

it('keeps exact BIS civil date and sex at century leap and range seams', function (string $date): void {
    $now = new DateTimeImmutable('2150-01-01');
    $birth = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
    foreach (['male', 'female'] as $sex) {
        foreach ([0, 42, -1, PHP_INT_MIN, PHP_INT_MAX] as $seed) {
            expect(formation(Bis::fake($birth, $sex, $seed, $now)->value(), $now, $date, $sex))->toBeTrue();
        }
    }
})->with(['1900-01-01', '1900-02-28', '1999-12-31', '2000-01-01', '2000-02-29', '2099-12-31']);

it('includes BIS 000 and 999 counters without RRN counter prohibitions', function (): void {
    $birth = new DateTimeImmutable('2000-01-01');
    $now = new DateTimeImmutable('2026-06-15');
    expect(substr(Bis::fake($birth, 'female', 1216, $now)->value(), 6, 3))->toBe('000')
        ->and(substr(Bis::fake($birth, 'male', 43, $now)->value(), 6, 3))->toBe('999');
});

it('clips the BIS default domain at the civil reference day', function (): void {
    foreach (['1900-01-01', '1900-01-02', '2024-02-29', '2026-06-15', '9999-12-31'] as $date) {
        $now = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
        foreach ([0, 1, 42, -1] as $seed) {
            $value = Bis::fake(seed: $seed, now: $now)->value();
            expect(formation($value, $now))->toBeTrue();
            if ($date === '1900-01-01') {
                expect(formation($value, $now, $date))->toBeTrue();
            }
        }
    }
});

it('refuses impossible BIS requests before random seed creation', function (array $options): void {
    foreach ([null, 0, -1, PHP_INT_MAX] as $seed) {
        mt_srand(371);
        $next = mt_rand();
        mt_srand(371);
        expect(static fn () => Bis::fake(...[...$options, 'seed' => $seed]))->toThrow(InvalidArgumentException::class)
            ->and(mt_rand())->toBe($next);
    }
})->with([
    [['sex' => 'Male']], [['sex' => '']], [['sex' => 'unknown']],
    [['birthDate' => new DateTimeImmutable('1899-12-31')]],
    [['birthDate' => new DateTimeImmutable('2100-01-01'), 'now' => new DateTimeImmutable('2150-01-01')]],
    [['birthDate' => new DateTimeImmutable('2026-06-16'), 'now' => new DateTimeImmutable('2026-06-15')]],
    [['now' => new DateTimeImmutable('1899-12-31')]],
    [['now' => new DateTimeImmutable('+10000-01-01')]],
]);

it('keeps BIS seed normalization strict options and global RNG isolation', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    mt_srand(993);
    $next = mt_rand();
    mt_srand(993);
    $value = Bis::fake(seed: 42, now: $now)->value();
    expect(mt_rand())->toBe($next)
        ->and(Bis::fake(seed: 42 + 4294967296, now: $now)->value())->toBe($value)
        ->and(Bis::fake(seed: -4294967254, now: $now)->value())->toBe($value)
        ->and(fn () => Bis::fake(sex: 1))->toThrow(\TypeError::class)
        ->and(fn () => Bis::fake(creationDate: $now))->toThrow(\Error::class);
});
