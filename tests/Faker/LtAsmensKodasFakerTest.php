<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Faker;

use DateTimeImmutable;
use Error;
use InvalidArgumentException;
use Stdnum\Contract\Fakeable;
use Stdnum\LT\AsmensKodas;
use Stdnum\LT\AsmensKodasFormat;
use TypeError;

/*
 * Independent expectations, authored before generation: Lithuania's jurisdiction
 * TIN sheet, NATURAL PERSONS only (the legal-entity checksum is different), and
 * RST 1185-91's first page reproduced by Registru centras, Registru istorija p10.
 * The latter names ASMENS KODAS and states serial001..999 and the six sex/century
 * rows. Synthetic controls below were calculated separately from these sources.
 * https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/lithuania-tin.pdf
 */

/** @return array{int, int} */
function ltFakerSpecResidues(string $body): array
{
    $first = $second = 0;
    foreach (str_split($body) as $index => $digit) {
        $first += (int) $digit * ($index % 9 + 1);
        $second += (int) $digit * (($index + 2) % 9 + 1);
    }

    return [$first % 11, $second % 11];
}

function ltFakerSpecFormation(string $value, string $now, ?string $date = null, ?string $sex = null): bool
{
    if (preg_match('/^[1-6][0-9]{10}$/D', $value) !== 1 || (int) substr($value, 7, 3) === 0) {
        return false;
    }
    $century = 1800 + intdiv((int) $value[0] - 1, 2) * 100;
    $year = $century + (int) substr($value, 1, 2);
    $month = (int) substr($value, 3, 2);
    $day = (int) substr($value, 5, 2);
    $written = sprintf('%04d-%02d-%02d', $year, $month, $day);
    [$a, $b] = ltFakerSpecResidues(substr($value, 0, 10));
    $control = $a === 10 ? ($b === 10 ? 0 : $b) : $a;

    return checkdate($month, $day, $year) && $written <= $now
        && ($date === null || $date === $written)
        && ($sex === null || (((int) $value[0] % 2 === 1 ? 'male' : 'female') === $sex))
        && (int) $value[10] === $control;
}

it('anchors Lithuanian personal checksum branches separately from the legal entity code', function (string $value, int $a, int $b): void {
    expect(ltFakerSpecResidues(substr($value, 0, 10)))->toBe([$a, $b])
        ->and(ltFakerSpecFormation($value, '2099-12-31'))->toBeTrue()
        ->and(AsmensKodas::check($value, now: new DateTimeImmutable('2099-12-31')))->toBeNull();
})->with([
    ['10001010013', 3, 0], ['29912319996', 6, 7],
    ['30402290012', 2, 0], ['40402299990', 10, 10],
    ['50002290013', 3, 8], ['69912319998', 10, 8],
    ['50002291610', 10, 10],
    // The jurisdiction sheet's published illustrative worked example.
    ['33309240064', 10, 4],
]);

it('declares the ordinary Lithuanian complete date Faker options', function (): void {
    expect(is_subclass_of(AsmensKodas::class, Fakeable::class))->toBeTrue();
    $parameters = (new \ReflectionMethod(AsmensKodas::class, 'fake'))->getParameters();
    expect(array_map(static fn ($p): string => $p->getName(), $parameters))->toBe(['birthDate', 'sex', 'seed', 'now', 'minAge', 'maxAge']);

    mt_srand(1345);
    try {
        expect(ltFakerSpecFormation((string) AsmensKodas::fake(), gmdate('Y-m-d')))->toBeTrue();
    } finally {
        mt_srand();
    }
});

it('independently verifies 2000 Lithuanian seeds and every checksum branch', function (): void {
    $failures = $branches = $centuries = $sexes = [];
    $now = new DateTimeImmutable('2099-12-31');
    for ($seed = 0; $seed < 2000; $seed++) {
        try {
            $number = AsmensKodas::fake(seed: $seed, now: $now);
            $value = $number->value();
            [$a, $b] = ltFakerSpecResidues(substr($value, 0, 10));
            $branches[$a !== 10 ? 'first' : ($b === 10 ? 'zero' : 'second')] = true;
            $centuries[intdiv((int) $value[0] - 1, 2)] = true;
            $sexes[(int) $value[0] % 2] = true;
            if (! ltFakerSpecFormation($value, '2099-12-31')
                || $value !== AsmensKodas::fake(seed: $seed, now: $now)->value()
                || $value !== AsmensKodas::parse($value, $now)->value()
                || $value !== $number->compact() || $value !== (string) $number
                || $value !== $number->jsonSerialize()
                || $value !== AsmensKodas::parse($number->format(AsmensKodasFormat::Raw), $now)->value()) {
                $failures[] = $seed;
            }
        } catch (\Throwable $error) {
            $failures[] = [$seed, $error::class];
        }
    }
    expect($failures)->toBe([])->and($branches)->toHaveCount(3)
        ->and($centuries)->toHaveCount(3)->and($sexes)->toHaveCount(2);
});

it('keeps Lithuanian exact date and sex at all century and leap seams', function (string $date): void {
    $now = new DateTimeImmutable('2099-12-31');
    foreach (['male', 'female'] as $sex) {
        foreach ([0, 42, -1, PHP_INT_MIN, PHP_INT_MAX] as $seed) {
            $value = AsmensKodas::fake(birthDate: new DateTimeImmutable($date.' 00:30:00 +14:00'), sex: $sex, seed: $seed, now: $now)->value();
            expect(ltFakerSpecFormation($value, '2099-12-31', $date, $sex))->toBeTrue();
        }
    }
})->with(['1800-01-01', '1899-12-31', '1900-01-01', '1900-02-28', '1904-02-29', '1999-12-31', '2000-01-01', '2000-02-29', '2099-12-31']);

it('reaches both Lithuanian serial boundaries without zero or retries', function (): void {
    // Independent mulberry32 first uint32 values2403825/4294155937 select001/999.
    foreach ([1216 => '001', 43 => '999'] as $seed => $serial) {
        $value = AsmensKodas::fake(birthDate: new DateTimeImmutable('2000-02-29'), sex: 'male', seed: $seed, now: new DateTimeImmutable('2026-06-15'))->value();
        expect(substr($value, 7, 3))->toBe($serial)->and(ltFakerSpecFormation($value, '2026-06-15', '2000-02-29', 'male'))->toBeTrue();
    }
});

it('clips Lithuanian default dates at now and the ordinary six-digit century table', function (): void {
    foreach (['1800-01-01', '1850-06-15', '2024-02-29', '2150-06-15'] as $day) {
        foreach (range(0, 49) as $seed) {
            $value = AsmensKodas::fake(seed: $seed, now: new DateTimeImmutable($day))->value();
            expect(ltFakerSpecFormation($value, $day))->toBeTrue();
            if ($day === '1800-01-01') {
                expect(substr($value, 1, 6))->toBe('000101');
            }
        }
    }
});

it('refuses unsupported Lithuanian requests before drawing for every seed', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    $calls = [
        [static fn (?int $seed) => AsmensKodas::fake(birthDate: new DateTimeImmutable('1799-12-31'), seed: $seed, now: $now), InvalidArgumentException::class],
        [static fn (?int $seed) => AsmensKodas::fake(birthDate: new DateTimeImmutable('2100-01-01'), seed: $seed, now: new DateTimeImmutable('2150-01-01')), InvalidArgumentException::class],
        [static fn (?int $seed) => AsmensKodas::fake(birthDate: $now->modify('+1 day'), seed: $seed, now: $now), InvalidArgumentException::class],
        [static fn (?int $seed) => AsmensKodas::fake(now: new DateTimeImmutable('1799-12-31'), seed: $seed), InvalidArgumentException::class],
        [static fn (?int $seed) => AsmensKodas::fake(sex: 'Male', seed: $seed), InvalidArgumentException::class],
        [static fn (?int $seed) => AsmensKodas::fake(serial: 1, seed: $seed), Error::class],
        [static fn (?int $seed) => AsmensKodas::fake(birthDate: '2000-01-01', seed: $seed), TypeError::class],
        [static fn (?int $seed) => AsmensKodas::fake(sex: false, seed: $seed), TypeError::class],
        [static fn (?int $seed) => AsmensKodas::fake(seed: '42'), TypeError::class],
        [static fn (?int $seed) => AsmensKodas::fake(now: '2026-06-15', seed: $seed), TypeError::class],
        [static fn (?int $seed) => AsmensKodas::fake(now: $now->setDate(10000, 1, 1), seed: $seed), InvalidArgumentException::class],
    ];
    foreach ($calls as [$call, $exception]) {
        foreach ([null, 0, -1, 42] as $seed) {
            mt_srand(1345);
            $next = mt_rand();
            mt_srand(1345);
            try {
                expect(static fn () => $call($seed))->toThrow($exception)->and(mt_rand())->toBe($next);
            } finally {
                mt_srand();
            }
        }
    }
});

it('keeps Lithuanian seeded generation away from global RNG and wraps seeds to uint32', function (): void {
    $now = new DateTimeImmutable('2026-06-15');
    mt_srand(987);
    $next = mt_rand();
    mt_srand(987);
    try {
        $value = AsmensKodas::fake(seed: 42, now: $now)->value();
        expect(mt_rand())->toBe($next)->and(AsmensKodas::fake(seed: 4_294_967_338, now: $now)->value())->toBe($value)
            ->and(AsmensKodas::fake(seed: -1, now: $now)->value())->toBe(AsmensKodas::fake(seed: 4_294_967_295, now: $now)->value());
    } finally {
        mt_srand();
    }
});

it('uses the first seeded draw for Lithuanian sex when the birth date is supplied', function (): void {
    $date = new DateTimeImmutable('2000-02-29 UTC');
    // The reference mulberry32 draws for these seeds fall in different thirds of [0, 1).
    foreach ([0 => '5', 14 => '5', 1 => '6', 2 => '6'] as $seed => $leading) {
        expect(AsmensKodas::fake(birthDate: $date, seed: $seed, now: $date)->compact()[0])->toBe($leading);
    }
});
