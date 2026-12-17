<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\US\Atin;
use Stdnum\US\Ein;
use Stdnum\US\Itin;
use Stdnum\US\Ssn;

it('reproduces synthetic federal tax identifiers across every generated EIN series', function (int $seed, string $ein, string $atin, string $itin, string $ssn): void {
    expect(Outcome::of(fn () => Ein::fake(seed: $seed)->compact()))->toBe($ein)
        ->and(Outcome::of(fn () => Atin::fake(seed: $seed)->compact()))->toBe($atin)
        ->and(Outcome::of(fn () => Itin::fake(seed: $seed)->compact()))->toBe($itin)
        ->and(Outcome::of(fn () => Ssn::fake(seed: $seed)->compact()))->toBe($ssn);
})->with([
    // Calculated from the reference JavaScript mulberry32 draws and the four generation domains.
    [7, '201061958', '901930620', '901529769', '011079769'],
    [9, '202851210', '919938512', '919921418', '179851418'],
    [12, '203075667', '928930757', '928535802', '259085802'],
    [6, '204002343', '952930024', '952506632', '473016632'],
    [5, '205772743', '968937727', '968882198', '620772198'],
    [2, '208324998', '973933250', '973642853', '660332853'],
    [4, '209333045', '992933331', '992642217', '831332217'],
]);

it('preserves both neighboring SSN areas when skipping the excluded area', function (): void {
    // Independent first mulberry32 words 3178506431 and 3182388578
    // select positions 665 and 666 in the 898-entry SSA area domain.
    expect(Outcome::of(fn () => Ssn::fake(seed: 1279)->getAreaNumber()))->toBe('665')
        ->and(Outcome::of(fn () => Ssn::fake(seed: 498)->getAreaNumber()))->toBe('667');
});
