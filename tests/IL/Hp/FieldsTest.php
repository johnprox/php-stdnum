<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\IL\Hp;

it('reads the longest documented company series and the supplied Israeli company control', function (): void {
    // SI 4186 table 1 and §5.3 worked example, with synthetic neighbours
    // including the broader Land Registration Authority series 56.
    foreach ([
        ['51-000000-3', '51', '3'],
        ['520014465', '52', '5'],
        ['52-001446-4', '52', '4'],
        ['56-000007-9', '560', '9'],
        ['561000010', '56', '0'],
        ['569999990', '56', '0'],
        ['59-100000-9', '591', '9'],
    ] as [$text, $series, $check]) {
        $number = unserialize(serialize(Hp::parse($text)));
        expect($number->getSeriesCode())->toBe($series)
            ->and($number->getCheckDigit())->toBe($check)
            ->and($number)->toBeInstanceOf(SemanticExtractor::class)
            ->and($number->__debugInfo())->toBe([])
            ->and(json_encode($number))->toBe('"'.str_replace('-', '', $text).'"');
    }
    expect(Hp::parse('520014465')->corroborations())->toBe([Corroboration::Checksum])
        ->and(Hp::parse('520014464')->corroborations())->toBe([])
        ->and(Hp::check('59-200000-9'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Hp::fake(seed: 42)->getSeriesCode())->toBeIn(['51', '52']);
});
