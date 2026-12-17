<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Iswc;

it('separates the nine ISWC work digits from the prefix and control without losing zeros', function (): void {
    // Registration authority specimen and the independent single-draw endpoints.
    foreach ([
        [Iswc::parse('ISWC T-034.524.680-1'), '034524680', '1'],
        [Iswc::parse('t-034524680-1'), '034524680', '1'],
        [Iswc::fake(seed: 2463401483), '000000001', '0'],
        [Iswc::fake(seed: 3543772583), '999999999', '4'],
    ] as [$parsed, $work, $control]) {
        foreach ([$parsed, unserialize(serialize($parsed))] as $code) {
            expect($code->getWorkIdentifier())->toBe($work)
                ->and($code->getCheckDigit())->toBe($control)
                ->and($code)->toBeInstanceOf(SemanticExtractor::class)
                ->and($code->jsonSerialize())->toBe('T'.$work.$control);
        }
    }
});
