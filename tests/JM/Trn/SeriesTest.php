<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\JM\Trn;
use Stdnum\JM\TrnSeries;

it('limits Jamaican TRN series to the documented primary-number convention', function (): void {
    // Tax Administration Directorate §3.0.2 illustrations, followed by
    // synthetic boundaries for the TAJ jurisdiction response §II.
    expect(Trn::parse('200000000')->getSeries())->toBeNull();
    foreach ([
        ['100-200-300', TrnSeries::Individual],
        ['001-400-500', TrnSeries::Organisation],
        ['011111111', TrnSeries::Organisation],
        ['100000000', TrnSeries::Individual],
        ['999-999-999', null],
    ] as [$text, $series]) {
        $number = unserialize(serialize(Trn::parse($text)));
        expect($number->getSeries())->toBe($series)
            ->and($number)->toBeInstanceOf(SemanticExtractor::class)
            ->and($number->__debugInfo())->toBe([])
            ->and(json_encode($number))->toBe('"'.str_replace('-', '', $text).'"');
    }
    expect(Trn::fake(seed: 42)->getSeries())->toBe(TrnSeries::Organisation)
        ->and(Trn::check('100-200-300/001'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Trn::check('0014005000001'))->toBe(GenericInvalidReason::InvalidLength);
});
