<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Global\Lei;

// ROC 4+2+12+2 profile. Independently search padded decimal serials
// until expansion (A=10..Z=35) gives overall remainder 1 for each pair.
it('separates the LEI prefix and modern layout from original issuance', function (string $code, string $prefix, bool $modern): void {
    $lei = Lei::parse(strtolower($code));
    expect($lei->getPrefix())->toBe($prefix)
        ->and($lei->hasModernLayout())->toBe($modern)
        ->and(unserialize(serialize($lei))->hasModernLayout())->toBe($modern)
        ->and($lei->value())->toBe($code);
})->with([
    ['ABCD0000000000002700', 'ABCD', false],
    ['ABCD0000000000005901', 'ABCD', false],
    ['ABCD0000000000005998', 'ABCD', true],
    ['01230000000000001202', '0123', true],
    ['01230000000000001299', '0123', false],
    ['0XY3AA00000000006702', '0XY3', false],
]);

it('builds the established LEI fixture profile', function (): void {
    $lei = Lei::fake(seed: 12);
    expect($lei->getPrefix())->toBe('5067')
        ->and($lei->hasModernLayout())->toBeTrue();
});
