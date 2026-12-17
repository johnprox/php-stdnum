<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\VN\Mst;

it('keeps the tax-issued ranges separate from the personal-ID substitution', function (
    string $text,
    ?string $range,
    ?string $serial,
    ?string $suffix,
): void {
    // Vietnam Circular 90/2026 art. 5 and Circular 79/1998 II.1–2.
    $mst = Mst::parse($text);
    expect($mst->getAllocationRangeCode())->toBe($range)
        ->and($mst->getSerialNumber())->toBe($serial)
        ->and($mst->getSuffix())->toBe($suffix)
        ->and($mst->value())->toBe(str_replace('-', '', $text))
        ->and(unserialize(serialize($mst))->getSuffix())->toBe($suffix);
})->with([
    ['01-0000001-4', '01', '0000001', null],
    ['0299999990-001', '02', '9999999', '001'],
    ['30-0012003-5-999', '30', '0012003', '999'],
    ['000000012345', null, null, null],
]);
