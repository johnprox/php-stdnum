<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Tests\Faker\FiHetu;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use ReflectionMethod;
use Stdnum\Contract\Fakeable;
use Stdnum\FI\Hetu;

/*
 * Spec-first synthetic vectors: DVV Personal identity code, retrieved 2026-11-06;
 * Decree 128/2010 §2, amended 690/2022, effective 2023-01-01. No artificial 900..999.
 * https://dvv.fi/en/personal-identity-code
 * https://www.finlex.fi/fi/lainsaadanto/2010/128
 * Independent control lookup is transcribed from the authority remainder table;
 * its arithmetic is streaming decimal reduction, not the production int path.
 */
function formation(string $value, DateTimeImmutable $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^\d{6}[+\-A]\d{3}[0-9A-Y]$/D', $value) !== 1) {
        return false;
    }
    $century = match ($value[6]) {
        '+' => 1800,
        '-' => 1900,
        'A' => 2000,
    };
    $year = $century + (int) substr($value, 4, 2);
    $month = (int) substr($value, 2, 2);
    $day = (int) substr($value, 0, 2);
    $written = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $individual = (int) substr($value, 7, 3);
    $remainder = 0;
    foreach (str_split(substr($value, 0, 6).substr($value, 7, 3)) as $digit) {
        $remainder = (10 * $remainder + (int) $digit) % 31;
    }
    $table = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F', 'H', 'J', 'K', 'L', 'M', 'N', 'P', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y'];

    return checkdate($month, $day, $year) && $written <= $now->format('Y-m-d')
        && $written >= '1800-01-01' && $written <= '2099-12-31'
        && $individual >= 2 && $individual <= 899 && $value[10] === $table[$remainder]
        && ($date === null || $date === $written)
        && ($sex === null || $individual % 2 === ($sex === 'male' ? 1 : 0));
}

it('anchors ordinary HETU dates parity and remainder controls independently', function (string $value, string $date, string $sex): void {
    $now = new DateTimeImmutable('2150-01-01');
    expect(formation($value, $now, $date, $sex))->toBeTrue()->and(Hetu::check($value, $now))->toBeNull();
    $wrong = substr($value, 0, 10).($value[10] === '0' ? '1' : '0');
    expect(formation($wrong, $now))->toBeFalse();
})->with([
    ['010100+002H', '1800-01-01', 'female'],
    ['311299+8997', '1899-12-31', 'male'],
    ['010100-003J', '1900-01-01', 'male'],
    ['311299-8986', '1999-12-31', 'female'],
    ['290200A002C', '2000-02-29', 'female'],
    ['311299A8997', '2099-12-31', 'male'],
]);

it('exposes ordinary HETU generation through Fakeable', function (): void {
    expect(is_subclass_of(Hetu::class, Fakeable::class))->toBeTrue();
    $parameters = (new ReflectionMethod(Hetu::class, 'fake'))->getParameters();
    expect(array_map(static fn ($parameter): string => $parameter->getName(), $parameters))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);
    foreach ($parameters as $parameter) {
        expect($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull();
    }
    expect(Hetu::fake())->toBeInstanceOf(Hetu::class);
});

it('checks ordinary HETU default and each marker over 2000 seeds independently', function (): void {
    $now = new DateTimeImmutable('2150-06-15');
    $failures = [];
    $controls = [];
    $markers = [];
    foreach ([null, '1800-01-01', '1900-01-01', '2000-02-29'] as $date) {
        for ($seed = 0; $seed < 2000; $seed++) {
            $birth = $date === null ? null : new DateTimeImmutable($date);
            $sex = $seed % 2 === 0 ? 'male' : 'female';
            $number = Hetu::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now);
            $value = $number->value();
            if (! formation($value, $now, $date, $sex)
                || Hetu::fake(birthDate: $birth, sex: $sex, seed: $seed, now: $now)->value() !== $value
                || Hetu::parse($value, $now)->value() !== $value) {
                $failures[] = [$date, $seed, $value];
            }
            $controls[$value[10]] = true;
            $markers[$value[6]] = true;
        }
    }
    expect($failures)->toBe([])->and(count($controls))->toBe(31)->and(count($markers))->toBe(3);
});

it('keeps HETU exact civil date and sex at marker leap and range seams', function (string $date): void {
    $now = new DateTimeImmutable('2150-01-01');
    $birth = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
    foreach (['male', 'female'] as $sex) {
        foreach ([0, 42, -1, PHP_INT_MIN, PHP_INT_MAX] as $seed) {
            expect(formation(Hetu::fake($birth, $sex, $seed, $now)->value(), $now, $date, $sex))->toBeTrue();
        }
    }
})->with(['1800-01-01', '1800-02-28', '1899-12-31', '1900-01-01', '1900-02-28', '1999-12-31', '2000-01-01', '2000-02-29', '2099-12-31']);

it('reaches HETU ordinary individual endpoints without artificial values', function (): void {
    $birth = new DateTimeImmutable('2000-01-01');
    $now = new DateTimeImmutable('2026-06-15');
    expect(substr(Hetu::fake($birth, 'female', 1216, $now)->value(), 7, 3))->toBe('002')
        ->and(substr(Hetu::fake($birth, 'male', 1216, $now)->value(), 7, 3))->toBe('003')
        ->and(substr(Hetu::fake($birth, 'female', 43, $now)->value(), 7, 3))->toBe('898')
        ->and(substr(Hetu::fake($birth, 'male', 43, $now)->value(), 7, 3))->toBe('899');
});

it('clips the HETU default domain at the civil reference day', function (): void {
    foreach (['1800-01-01', '1800-01-02', '2024-02-29', '2026-06-15', '9999-12-31'] as $date) {
        $now = new DateTimeImmutable($date.' 00:30:00', new DateTimeZone('Pacific/Kiritimati'));
        foreach ([0, 1, 42, -1] as $seed) {
            $value = Hetu::fake(seed: $seed, now: $now)->value();
            expect(formation($value, $now))->toBeTrue();
            if ($date === '1800-01-01') {
                expect(formation($value, $now, $date))->toBeTrue();
            }
        }
    }
});

it('refuses impossible ordinary HETU requests before random seed creation', function (array $options): void {
    foreach ([null, 0, -1, PHP_INT_MAX] as $seed) {
        mt_srand(371);
        $next = mt_rand();
        mt_srand(371);
        expect(static fn () => Hetu::fake(...[...$options, 'seed' => $seed]))->toThrow(InvalidArgumentException::class)
            ->and(mt_rand())->toBe($next);
    }
})->with([
    [['sex' => 'Male']], [['sex' => '']], [['sex' => 'unknown']],
    [['birthDate' => new DateTimeImmutable('1799-12-31')]],
    [['birthDate' => new DateTimeImmutable('2100-01-01'), 'now' => new DateTimeImmutable('2150-01-01')]],
    [['birthDate' => new DateTimeImmutable('2026-06-16'), 'now' => new DateTimeImmutable('2026-06-15')]],
    [['now' => new DateTimeImmutable('1799-12-31')]],
    [['now' => new DateTimeImmutable('+10000-01-01')]],
]);

it('keeps HETU seed normalization strict options and global RNG isolation', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    mt_srand(993);
    $next = mt_rand();
    mt_srand(993);
    $value = Hetu::fake(seed: 42, now: $now)->value();
    expect(mt_rand())->toBe($next)
        ->and(Hetu::fake(seed: 42 + 4294967296, now: $now)->value())->toBe($value)
        ->and(Hetu::fake(seed: -4294967254, now: $now)->value())->toBe($value)
        ->and(fn () => Hetu::fake(sex: 1))->toThrow(\TypeError::class)
        ->and(fn () => Hetu::fake(allowArtificial: true))->toThrow(\Error::class);
});

it('uses the first seeded draw for HETU sex when the civil date is supplied', function (): void {
    $date = new DateTimeImmutable('2000-01-01');
    // The first Mulberry32 fractions are 0.448 and 0.627. The individual
    // number ends in an odd digit for male and an even digit for female.
    expect((int) Hetu::fake(birthDate: $date, seed: 14)->value()[9] % 2)->toBe(1)
        ->and((int) Hetu::fake(birthDate: $date, seed: 1)->value()[9] % 2)->toBe(0);
});
