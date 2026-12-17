<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\US\Atin;
use Stdnum\US\Ein;
use Stdnum\US\Itin;
use Stdnum\US\Ssn;

// Publication 4164 (Rev. 12-2025), p. 253, Table 13-16.
// Independent positions on the synthetic anchors in TaxIdentifierFakerTest
// plus the zero-serial endpoints admitted by the two IRS intake rows.
it('reads area, group and serial within each US intake profile', function (
    string $class,
    string $text,
    string $area,
    string $group,
    string $serial,
): void {
    $id = $class::parse($text);
    foreach ([$id, unserialize(serialize($id))] as $copy) {
        expect($copy)->toBeInstanceOf(SemanticExtractor::class)
            ->and($copy->getAreaNumber())->toBe($area)
            ->and($copy->getGroupNumber())->toBe($group)
            ->and($copy->getSerialNumber())->toBe($serial)
            ->and(json_encode($copy))->toBe(json_encode($area.$group.$serial));
    }
})->with([
    [Ssn::class, '011-07-9769', '011', '07', '9769'],
    [Itin::class, '919921418', '919', '92', '1418'],
    [Atin::class, '952-93-0024', '952', '93', '0024'],
    [Atin::class, '900930000', '900', '93', '0000'],
    [Itin::class, '999-50-0000', '999', '50', '0000'],
]);

it('preserves the assigned EIN prefix field including obsolete or leading-zero values', function (): void {
    // IRM 21.7.13.2.4 and 21.7.13.2.4.1.
    foreach (['01', '20', '69'] as $prefix) {
        $id = Ein::parse($prefix.'-1061958');
        expect($id)->toBeInstanceOf(SemanticExtractor::class)
            ->and($id->getPrefix())->toBe($prefix)
            ->and($id->compact())->toBe($prefix.'1061958');
    }
});
