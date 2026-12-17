<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\EU\EcNumber;
use Stdnum\EU\EcNumberSeries;
use Stdnum\GenericInvalidReason;

it('identifies the EC series without reinterpreting a historical ELINCS control', function (): void {
    // CLP Annex VI §1.1.1.2 opening numbers and Table 3, p. 478.
    // The synthetic 300-001 stem has weighted sum nine.
    foreach ([
        ['200-001-8', EcNumberSeries::Einecs, '8'],
        ['300-001-9', EcNumberSeries::Einecs, '9'],
        ['400-010-9', EcNumberSeries::Elincs, '9'],
        ['418-070-1', EcNumberSeries::Elincs, '1'],
        ['500-001-0', EcNumberSeries::Nlp, '0'],
    ] as [$canonical, $series, $control]) {
        foreach ([$canonical, str_replace('-', '', $canonical)] as $spelling) {
            $number = EcNumber::parse($spelling);
            expect($number->getSeries())->toBe($series)
                ->and($number->getCheckDigit())->toBe($control)
                ->and($number)->toBeInstanceOf(SemanticExtractor::class)
                ->and(unserialize(serialize($number))->getSeries())->toBe($series)
                ->and(json_encode($number))->toBe('"'.$canonical.'"');
        }
    }
    expect(EcNumber::fake(seed: 42)->getSeries())->toBe(EcNumberSeries::Einecs)
        ->and(EcNumber::check('418-070-0'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and(EcNumber::check('400-009-1'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(EcNumber::check('600-001-1'))->toBe(GenericInvalidReason::InvalidComponent);
});
