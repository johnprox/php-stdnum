<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BD\Nid;
use Stdnum\CN\Ric;
use Stdnum\LK\Nic;

// Defence Finance registration instructions. The year is external, including in test data.
it('builds a year-prefixed Bangladeshi NID without changing the smart-card generation', function (): void {
    $old = new Nid('0000012345678');
    $prefixed = new Nid('19850000012345678');
    $smart = new Nid('0000012345');
    expect($old->toNid17('1985')?->value())->toBe($prefixed->value())
        ->and($prefixed->toNid13Candidate()?->value())->toBe($old->value())
        ->and($old->toNid17('1985')?->toNid13Candidate()?->value())->toBe($old->value())
        ->and($prefixed->toNid17('1975'))->toBeNull()
        ->and($old->toNid13Candidate())->toBeNull()
        ->and($smart->toNid13Candidate())->toBeNull()
        ->and($smart->toNid17('1985'))->toBeNull();
    foreach (['85', '198', '12000', '１９８５', "1985\n"] as $year) {
        expect(fn () => $old->toNid17($year))->toThrow(InvalidArgumentException::class);
    }
});

// Synthetic GB 11643 MOD 11-2 vectors. Sum over all 18 positions with powers of 2 must be 1 mod 11.
it('upgrades a Chinese historical spelling only with a matching year and explicit reference day', function (string $old, string $full): void {
    $day = new DateTimeImmutable('1985-01-01 +14:00');
    $legacy = new Ric($old, $day);
    $current = new Ric($full, $day);
    $converted = $legacy->toRic18(birthYear: 1985, now: $day);
    expect($converted)->toBeInstanceOf(Ric::class)
        ->and($converted?->value())->toBe($full)
        ->and($converted?->__serialize())->toBe($current->__serialize())
        ->and($current->toRic15Candidate()?->value())->toBe($old)
        ->and($current->toRic15Candidate()?->toRic18(1985, $day)?->value())->toBe($full)
        ->and($current->toRic18(1985, $day))->toBeNull()
        ->and($legacy->toRic15Candidate())->toBeNull()
        ->and($legacy->toRic18(1985, $day->modify('-1 day')))->toBeNull()
        ->and($legacy->toRic18(1984, $day))->toBeNull()
        ->and($legacy->toRic18(1885, $day))->toBeNull()
        ->and($legacy->encodedBirthDate())->toBeNull();
})->with([
    ['000001850101001', '000001198501010016'],
    ['000001850101004', '000001198501010040'],
    ['000001850101018', '00000119850101018X'],
]);

it('does not reassign the century or resolve February 29 in a non-leap year', function (): void {
    $day = new DateTimeImmutable('2026-01-01 UTC');
    expect((new Ric('000001000229001', $day))->toRic18(1900, $day))->toBeNull()
        ->and((new Ric('000001000229001', $day))->toRic18(2000, $day))->toBeNull()
        ->and((new Ric('000001189901010010', $day))->toRic15Candidate())->toBeNull()
        ->and((new Ric('00000120000101001X', $day))->toRic15Candidate())->toBeNull();
});

// DRP replacement FAQ. V and X are both removed before inserting the additional zero.
it('retains the Sri Lankan NIC serial and requires the missing letter on reconstruction', function (): void {
    $current = new Nic('198500100023');
    foreach (['V', 'X'] as $letter) {
        $legacy = new Nic('850010023'.$letter);
        expect($legacy->toNic12(1985)?->value())->toBe($current->value())
            ->and($current->toLegacyCandidate($letter)?->value())->toBe($legacy->value())
            ->and($current->toLegacyCandidate($letter)?->toNic12(1985)?->value())->toBe($current->value())
            ->and($legacy->toNic12(1984))->toBeNull()
            ->and($legacy->toNic12(1885))->toBeNull()
            ->and($legacy->toLegacyCandidate($letter))->toBeNull();
    }
    expect($current->toNic12(1985))->toBeNull()
        ->and((new Nic('198500110023'))->toLegacyCandidate('X'))->toBeNull()
        ->and((new Nic('208500100023'))->toLegacyCandidate('V'))->toBeNull()
        ->and(fn () => $current->toLegacyCandidate('Y'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $current->toLegacyCandidate('VX'))->toThrow(InvalidArgumentException::class);
});
