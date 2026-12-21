<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EU\NaceRev2;
use Stdnum\EU\NaceRev21;
use Stdnum\RO\CaenRev2;
use Stdnum\RO\CaenRev3;

// INS Orders 337/2007 and 377/2024, class columns. The two national
// editions use different definitions even for some unchanged class codes.
it('keeps CAEN and NACE class identities within the paired editions', function (string $ro, string $eu, string $code, string $dotted): void {
    $activity = $ro::parse($code);
    expect($activity->toNace())->toBeInstanceOf($eu)
        ->and($activity->toNace()->value())->toBe($dotted)
        ->and($eu::parse($dotted)->toCaen())->toEqual($activity)
        ->and($eu::parse('01.11')->toCaen()->value())->toBe('0111')
        ->and($eu::parse('A')->toCaen())->toBeNull()
        ->and($eu::parse('01')->toCaen())->toBeNull()
        ->and($eu::parse('01.1')->toCaen())->toBeNull();
})->with([
    [CaenRev2::class, NaceRev2::class, '4719', '47.19'],
    [CaenRev3::class, NaceRev21::class, '4712', '47.12'],
]);

it('reports Eurostat close matches including splits, mergers and an unmapped class', function (): void {
    // Eurostat SKOS concept links. XKOS NACE2.1_NACE2_4689 explicitly says 1:0.
    expect(NaceRev2::parse('47.19')->rev21Matches())->toEqual([new NaceRev21('47.12'), new NaceRev21('47.91')])
        ->and(NaceRev21::parse('47.91')->rev2Matches())->toEqual(array_map(
            NaceRev2::parse(...),
            ['47.11', '47.19', '47.79', '47.91', '47.99', '82.99']
        ))
        ->and(NaceRev21::parse('46.89')->rev2Matches())->toBe([])
        ->and(NaceRev21::parse('F')->rev2Matches())->toEqual([new NaceRev2('F'), new NaceRev2('N')])
        ->and(NaceRev2::parse('01.11')->rev21Matches())->toEqual([new NaceRev21('01.11')]);
});

it('round trips every paired class and checks both directions of the published correspondence', function (): void {
    $pairs = [];
    foreach ([2 => NaceRev2::class, 21 => NaceRev21::class] as $edition => $class) {
        $table = require __DIR__.'/../../resources/eu/nace-rev'.$edition.'.php';
        $links = [];
        foreach (array_keys($table) as $key) {
            $code = $class::parse((string) $key);
            if ($code->level() === 'class') {
                expect($code->toCaen()->toNace())->toEqual($code);
            }
            $targets = $edition === 2 ? $code->rev21Matches() : $code->rev2Matches();
            foreach ($targets as $target) {
                expect($target->level())->toBe($code->level());
                $links[] = $edition === 2 ? $key.'-'.$target->value() : $target->value().'-'.$key;
            }
        }
        sort($links);
        expect(array_unique($links))->toHaveCount(1597);
        $pairs[] = $links;
    }
    expect($pairs[0])->toBe($pairs[1]);
});
