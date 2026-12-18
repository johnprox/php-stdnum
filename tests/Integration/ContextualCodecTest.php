<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Integration\IdentifierCodec;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Tests\PL\Pesel\TestVectors;

it('keeps contextual failure codes separate from parsing, checking and revalidation', function (): void {
    $day = new DateTimeImmutable('2023-02-28 23:59 -10:00');
    $codec = new IdentifierCodec('pl.pesel', requirements: new PersonalRequirements($day, minAge: 23));
    $raw = TestVectors::LEAP_2000_FEB29;
    $object = $codec->parse($raw);

    expect($codec->check($raw))->toBeNull()
        ->and($codec->parse($object)->compact())->toBe($raw)
        ->and($codec->failureCode($object))->toBe('requirement_mismatch')
        ->and($codec->failureCode('00222901537'))->toBe('invalid_checksum')
        ->and($codec->failureCode([]))->toBe('invalid_type')
        ->and($codec->failureCode(new stdClass()))->toBe('invalid_type');

    $other = new IdentifierCodec('ro.vat', requirements: new PersonalRequirements($day, maxAge: 0));
    expect($other->failureCode($object))->toBe('wrong_identifier_type')
        ->and($other->failureCode('11111110'))->toBe('requirement_unavailable')
        ->and(fn () => new IdentifierCodec('pl.pesel', options: ['now' => $day], now: $day, requirements: new PersonalRequirements($day, maxAge: 0)))
        ->toThrow(InvalidArgumentException::class);
});

it('emits no diagnostics on successful optional or contextual checks', function (): void {
    $day = new DateTimeImmutable('2023-03-01 00:01 +14:00');
    $plain = new IdentifierCodec('pl.pesel', now: $day);
    $required = new IdentifierCodec('pl.pesel', requirements: new PersonalRequirements($day, minAge: 23, maxAge: 23));
    $raw = TestVectors::LEAP_2000_FEB29;
    $diagnostics = [];
    set_error_handler(static function (int $level) use (&$diagnostics): bool {
        $diagnostics[] = $level;

        return true;
    });
    try {
        $codes = [$plain->failureCode($raw), $required->failureCode($raw)];
    } finally {
        restore_error_handler();
    }

    expect($diagnostics)->toBeEmpty()
        ->and($codes)->toBe([null, null]);
});
