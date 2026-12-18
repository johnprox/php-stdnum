<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CN\Ric;
use Stdnum\Semantic\EncodedSex;

it('uses the first draw for the positive sequence when a civil date is specified', function (): void {
    // NativeProfiles independent PRNG endpoints, GB 11643 §5.1.3 and Annex B.
    $birth = new DateTimeImmutable('2000-02-29T00:01+14:00');
    foreach ([
        [-1831565813, EncodedSex::Male, '110105200002290013'],
        [-1831565813, EncodedSex::Female, '110105200002290021'],
        [394144346, EncodedSex::Male, '110105200002299990'],
        [394144346, EncodedSex::Female, '110105200002299982'],
        [42, EncodedSex::Female, '110105200002296001'],
    ] as [$seed, $sex, $expected]) {
        $number = Ric::fake(seed: $seed, now: $birth, birthDate: $birth, sex: $sex);
        expect($number->compact())->toBe($expected)
            ->and($number->encodedSex())->toBe($sex)
            ->and($number->encodedBirthDate()->format('Y-m-d'))->toBe('2000-02-29');
    }
    expect(Ric::fake(seed: -1831565813, birthDate: $birth)->compact())->toBe('110105200002290013')
        ->and(Ric::fake(seed: 42, birthDate: $birth)->compact())->toBe('11010520000229601X');
});

it('keeps the original date draw with an explicit parity and refuses impossible dates before seeding', function (): void {
    $now = new DateTimeImmutable('2100-01-01 UTC');
    $number = Ric::fake(42, $now, sex: EncodedSex::Female);
    expect($number->encodedSex())->toBe(EncodedSex::Female)
        ->and($number->encodedBirthDate())->toEqual(Ric::fake(42, $now)->encodedBirthDate());
    foreach (['1800-01-01', '2099-12-31'] as $date) {
        expect(Ric::fake(seed: 42, now: $now, birthDate: new DateTimeImmutable($date))->encodedBirthDate()->format('Y-m-d'))->toBe($date);
    }
    foreach (['1799-12-31', '2100-01-01', '2100-01-02'] as $date) {
        mt_srand(73);
        $next = mt_rand();
        mt_srand(73);
        expect(fn () => Ric::fake(now: $now, birthDate: new DateTimeImmutable($date)))->toThrow(InvalidArgumentException::class)
            ->and(mt_rand())->toBe($next);
    }
});
