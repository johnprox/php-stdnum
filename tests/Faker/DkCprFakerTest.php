<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Tests\Faker\DkCpr;

use DateTimeImmutable;
use DateTimeZone;
use Error;
use InvalidArgumentException;
use ReflectionMethod;
use Stdnum\Contract\Fakeable;
use Stdnum\DK\Cpr;
use Stdnum\DK\CprFormat;
use Throwable;
use TypeError;

/*
 * Author-derived tests precede generation support. CPR-kontoret,
 * Personnummeret i CPR-systemet (1 July 2008), pp. 5-7: year/serial interval
 * table, and pp. 3-4: even final digit female, odd male, modern allocation
 * includes numbers without mod-11. All vectors are synthetic combinations
 * of those published fields. No person's identifier was queried or copied.
 */

/** Decode the issuing authority's interval table, independently of the validator. */
function year(string $value): ?int
{
    $yy = (int) substr($value, 4, 2);
    $serial = (int) substr($value, 6);
    $ranges = [
        [1, 3999, 0, 99, 1900],
        [4000, 4999, 0, 36, 2000],
        [4000, 4999, 37, 99, 1900],
        [5000, 8999, 0, 57, 2000],
        [5000, 8999, 58, 99, 1800],
        [9000, 9999, 0, 36, 2000],
        [9000, 9999, 37, 99, 1900],
    ];
    foreach ($ranges as [$first, $last, $low, $high, $century]) {
        if ($serial >= $first && $serial <= $last && $yy >= $low && $yy <= $high) {
            return $century + $yy;
        }
    }

    return null;
}

function formation(string $value, DateTimeImmutable $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^[0-9]{10}$/D', $value) !== 1 || ($year = year($value)) === null) {
        return false;
    }
    $written = sprintf('%04d-%s-%s', $year, substr($value, 2, 2), substr($value, 0, 2));

    return checkdate((int) substr($value, 2, 2), (int) substr($value, 0, 2), $year)
        && $written <= $now->format('Y-m-d') && ($date === null || $written === $date)
        && ($sex === null || (int) $value[9] % 2 === ($sex === 'male' ? 1 : 0));
}

/** A historical check, used only to prove generation does not require it. */
function mod11(string $value): int
{
    return array_sum(array_map(static fn (string $digit, int $weight): int => (int) $digit * $weight, str_split($value), [4, 3, 2, 7, 6, 5, 4, 3, 2, 1])) % 11;
}

it('anchors the independent CPR inverse table at every century transition', function (string $value, string $date): void {
    $now = new DateTimeImmutable('2150-01-01');
    expect(formation($value, $now, $date))->toBeTrue()->and(Cpr::check($value, $now))->toBeNull();
})->with([
    '1858 first table year synthetic' => ['0101585001', '1858-01-01'],
    '1899 high serial synthetic' => ['3112998998', '1899-12-31'],
    '1900 lowest serial synthetic' => ['0101000001', '1900-01-01'],
    '1936 low series synthetic' => ['3112363998', '1936-12-31'],
    '1937 next interval synthetic' => ['0101374001', '1937-01-01'],
    '1999 highest series synthetic' => ['3112999999', '1999-12-31'],
    '2000 leap synthetic' => ['2902004002', '2000-02-29'],
    '2036 ninth series synthetic' => ['3112369998', '2036-12-31'],
    '2037 fifth series synthetic' => ['0101375001', '2037-01-01'],
    '2057 last table day synthetic' => ['3112578998', '2057-12-31'],
]);

it('exposes the optional complete-date CPR Faker API', function (): void {
    expect(is_a(Cpr::class, Fakeable::class, true))->toBeTrue();
    $method = new ReflectionMethod(Cpr::class, 'fake');
    expect(array_map(static fn ($p): string => $p->getName(), $method->getParameters()))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);
    foreach ($method->getParameters() as $parameter) {
        expect($parameter->isOptional())->toBeTrue()->and($parameter->getDefaultValue())->toBeNull();
    }
    expect(Cpr::fake())->toBeInstanceOf(Cpr::class);
});

it('independently checks 2000 CPR seeds across every century and both checksum outcomes', function (): void {
    $now = new DateTimeImmutable('2150-06-15');
    $failures = [];
    $centuries = [];
    $residues = [];
    $parities = [];
    for ($seed = 0; $seed < 2000; $seed++) {
        try {
            $number = Cpr::fake(seed: $seed, now: $now);
            $value = $number->value();
            if (! formation($value, $now) || $value !== Cpr::fake(seed: $seed, now: $now)->value()
                || Cpr::check($value, $now) !== null
                || Cpr::parse($number->format(CprFormat::Separated), $now)->value() !== $value) {
                $failures[] = $seed;
            }
            $centuries[intdiv(year($value) ?? 0, 100)] = true;
            $residues[mod11($value)] = true;
            $parities[(int) $value[9] % 2] = true;
        } catch (Throwable $exception) {
            $failures[] = [$seed, $exception::class];
        }
        if (count($failures) >= 3) {
            break;
        }
    }
    $seenCenturies = array_keys($centuries);
    $seenResidues = array_keys($residues);
    $seenParities = array_keys($parities);
    sort($seenCenturies);
    sort($seenResidues);
    sort($seenParities);
    expect($failures)->toBe([])->and($seenCenturies)->toBe([18, 19, 20])
        ->and($seenResidues)->toBe(range(0, 10))->and($seenParities)->toBe([0, 1]);
});

it('preserves CPR exact dates and sex at every inverse-table seam', function (string $date, array $digits): void {
    $now = new DateTimeImmutable('2150-06-15');
    foreach (['male', 'female'] as $sex) {
        $seen = [];
        for ($seed = 0; $seed < 200; $seed++) {
            $value = Cpr::fake(birthDate: new DateTimeImmutable($date), sex: $sex, seed: $seed, now: $now)->value();
            expect(formation($value, $now, $date, $sex))->toBeTrue();
            $seen[(int) $value[6]] = true;
        }
        $seenDigits = array_keys($seen);
        sort($seenDigits);
        expect($seenDigits)->toBe($digits);
    }
})->with([
    ['1858-01-01', [5, 6, 7, 8]], ['1899-12-31', [5, 6, 7, 8]],
    ['1900-01-01', [0, 1, 2, 3]], ['1936-12-31', [0, 1, 2, 3]],
    ['1937-01-01', [0, 1, 2, 3, 4, 9]], ['1999-12-31', [0, 1, 2, 3, 4, 9]],
    ['2000-02-29', [4, 5, 6, 7, 8, 9]], ['2036-12-31', [4, 5, 6, 7, 8, 9]],
    ['2037-01-01', [5, 6, 7, 8]], ['2057-12-31', [5, 6, 7, 8]],
]);

it('clips CPR at the first date and keeps civil date semantics in each timezone', function (): void {
    $first = new DateTimeImmutable('1858-01-01');
    for ($seed = 0; $seed < 100; $seed++) {
        $value = Cpr::fake(seed: $seed, now: $first)->value();
        expect(formation($value, $first, '1858-01-01'))->toBeTrue();
    }
    foreach (['+14:00', '-11:00'] as $zone) {
        $now = new DateTimeImmutable('2024-02-29 23:59:59', new DateTimeZone($zone));
        $date = new DateTimeImmutable('2024-02-29 00:01:00', new DateTimeZone($zone));
        expect(formation(Cpr::fake(birthDate: $date, seed: 42, now: $now)->value(), $now, '2024-02-29'))->toBeTrue();
    }
});

it('uses no withdrawn mod-11 gate and treats now as a birth-date reference rather than allocation time', function (): void {
    foreach (['1900-01-01', '2000-02-29', '2007-09-30', '2007-10-01', '2026-06-15'] as $day) {
        $now = new DateTimeImmutable($day);
        $outcomes = [];
        for ($seed = 0; $seed < 100; $seed++) {
            $value = Cpr::fake(birthDate: $now, seed: $seed, now: $now)->value();
            expect(formation($value, $now, $day))->toBeTrue();
            $outcomes[mod11($value) === 0 ? 'zero' : 'nonzero'] = true;
        }
        expect($outcomes)->toHaveCount(2);
    }
});

it('refuses impossible CPR dates and selectors before unseeded draws', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $calls = [
        static fn () => Cpr::fake(birthDate: new DateTimeImmutable('1857-12-31'), now: $now),
        static fn () => Cpr::fake(birthDate: new DateTimeImmutable('2058-01-01'), now: new DateTimeImmutable('2150-01-01')),
        static fn () => Cpr::fake(birthDate: $now->modify('+1 day'), now: $now),
        static fn () => Cpr::fake(now: new DateTimeImmutable('1857-12-31')),
        static fn () => Cpr::fake(now: $now->setDate(10000, 1, 1)),
        static fn () => Cpr::fake(birthDate: $now->setDate(10000, 1, 1), now: $now),
    ];
    foreach (['', 'Male', 'FEMALE', 'm', 'female ', 'other'] as $sex) {
        $calls[] = static fn () => Cpr::fake(sex: $sex, now: $now);
    }
    foreach ($calls as $call) {
        mt_srand(9867);
        $next = mt_rand();
        mt_srand(9867);
        try {
            expect($call)->toThrow(InvalidArgumentException::class)->and(mt_rand())->toBe($next);
        } finally {
            mt_srand();
        }
    }
});

it('keeps CPR refusals seed-independent and strict arguments and seeded RNG isolation', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $messages = [];
    for ($seed = 0; $seed < 20; $seed++) {
        try {
            Cpr::fake(birthDate: new DateTimeImmutable('1857-12-31'), seed: $seed, now: $now);
        } catch (InvalidArgumentException $e) {
            $messages[$e->getMessage()] = true;
        }
    }
    expect($messages)->toHaveCount(1);
    foreach ([[-1, 4_294_967_295], [0, 4_294_967_296], [42, 4_294_967_338]] as [$left, $right]) {
        expect(Cpr::fake(seed: $left, now: $now)->value())->toBe(Cpr::fake(seed: $right, now: $now)->value());
    }
    $calls = [
        [static fn () => Cpr::fake(seed: '42'), TypeError::class],
        [static fn () => Cpr::fake(sex: 1), TypeError::class],
        [static fn () => Cpr::fake(birthDate: '2000-01-01'), TypeError::class],
        [static fn () => Cpr::fake(now: '2026-06-15'), TypeError::class],
        [static fn () => Cpr::fake(serial: 1), Error::class],
        [static fn () => Cpr::fake(historical: true), Error::class],
        [static fn () => Cpr::fake(seed: 42, now: $now), null],
    ];
    foreach ($calls as [$call, $exception]) {
        mt_srand(6767);
        $next = mt_rand();
        mt_srand(6767);
        try {
            if ($exception === null) {
                $call();
            } else {
                expect($call)->toThrow($exception);
            }
            expect(mt_rand())->toBe($next);
        } finally {
            mt_srand();
        }
    }
});

it('reaches CPR serial endpoints and excludes the unlisted zero series', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    foreach ([['1900-01-01', 'male', 676, '0001'], ['1900-01-01', 'female', 676, '0002'], ['1999-12-31', 'male', 13530, '9999'], ['1999-12-31', 'female', 13530, '9998']] as [$date, $sex, $seed, $serial]) {
        $value = Cpr::fake(birthDate: new DateTimeImmutable($date), sex: $sex, seed: $seed, now: $now)->value();
        expect(substr($value, 6))->toBe($serial)->and(formation($value, $now, $date, $sex))->toBeTrue();
    }
});

it('preserves the seeded choice of tail parity and allows zero after a nonzero century digit', function (): void {
    $birth = new DateTimeImmutable('1980-01-01');
    foreach ([0 => 'male', 14 => 'male', 42 => 'female'] as $seed => $expectedSex) {
        $value = Cpr::fake(birthDate: $birth, seed: $seed, now: $birth)->value();
        expect(formation($value, $birth, '1980-01-01', $expectedSex))->toBeTrue();
    }
    expect(Cpr::fake(birthDate: $birth, sex: 'female', seed: 0, now: $birth)->value())->toBe('0101801000');
});
