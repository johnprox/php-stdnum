<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\GB\Upn;
use Stdnum\GenericInvalidReason;

it('preserves the UPN allocation fields and distinguishes both serial layouts', function (): void {
    // DfE Annex A and §6.1. Independent sums over positions 2–13 are
    // 196, 167, 0 and 846. Temporary A contributes zero and Z contributes 286.
    foreach ([
        ['N025000701008', '025', '0007', '01', '008', false],
        ['G00100090000H', '001', '0009', '00', '00H', true],
        ['A00000000000A', '000', '0000', '00', '00A', true],
        ['V98765439999Z', '987', '6543', '99', '99Z', true],
    ] as [$input, $authority, $establishment, $year, $serial, $temporary]) {
        $number = Upn::parse($input);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->getLocalAuthorityCode())->toBe($authority)
                ->and($copy->getEstablishmentNumber())->toBe($establishment)
                ->and($copy->getAllocationYearDigits())->toBe($year)
                ->and($copy->getSerialNumber())->toBe($serial)
                ->and($copy->isTemporary())->toBe($temporary)
                ->and($copy->getControlLetter())->toBe($input[0])
                ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                ->and($copy->__debugInfo())->toBe([])
                ->and(json_encode($copy))->toBe('"'.$input.'"');
        }
    }
    $generated = Upn::fake(seed: 42);
    expect($generated->getLocalAuthorityCode())->toBe('801')
        ->and($generated->getEstablishmentNumber())->toBe('2000')
        ->and($generated->isTemporary())->toBeFalse()
        ->and(Upn::check('G00100090000I'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Upn::check('A00100090000H'))->toBe(GenericInvalidReason::InvalidChecksum);
});
