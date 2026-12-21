<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\RO\Onrc;

// Synthetic field sums under the ONRC transition rule, including the county.
it('projects a last county registration onto the national format', function (string $input, string $year, string $expected, string $county): void {
    $old = new Onrc($input);
    $national = $old->toNationalCandidate($year);
    expect($national?->value())->toBe($expected)
        ->and($national?->toCountyCandidate()?->value())->toBe($county)
        ->and((new Onrc($county))->toNationalCandidate()?->value())->toBe($expected)
        ->and($old->value())->toBe($input);
})->with([
    ['J01/00019/91', '1991', 'J1991000019015', 'J01/19/1991'],
    ['C40/999999/2024', '2024', 'C2024999999403', 'C40/999999/2024'],
    ['F9/007/24', '2024', 'F2024000007094', 'F09/7/2024'],
    ['J1/0000005/2000', '2000', 'J2000000005012', 'J01/5/2000'],
]);

it('does not infer a century, an oversized sequence or a historical office', function (): void {
    $short = new Onrc('J01/00019/91');
    $national = new Onrc('J2024000001003');
    expect($short->toNationalCandidate())->toBeNull()
        ->and($short->toNationalCandidate('1992'))->toBeNull()
        ->and($short->toNationalCandidate('2091'))->toBeNull()
        ->and((new Onrc('C40/1000000/2024'))->toNationalCandidate())->toBeNull()
        ->and((new Onrc('J1/1/2001'))->toNationalCandidate('1901'))->toBeNull()
        ->and($national->toNationalCandidate())->toBeNull()
        ->and($short->toCountyCandidate())->toBeNull()
        ->and($national->toCountyCandidate())->toBeNull();
    foreach (['91', '１９９１', "1991\n"] as $invalid) {
        expect(fn () => $short->toNationalCandidate($invalid))->toThrow(InvalidArgumentException::class);
    }
});
