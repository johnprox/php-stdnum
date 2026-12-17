<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Fakeable;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\NG\TaxId;

it('reads the five NRS Tax ID fields without reconstructing a source identity', function (): void {
    // NRS final output, then synthetic Luhn boundaries. The prefixes carry
    // no assumption about the existence of the year, source or state.
    foreach ([
        ['2511444152270', '25', '1', '14', '4415227', '0'],
        ['3456789012342', '34', '5', '67', '8901234', '2'],
        ['0000000000018', '00', '0', '00', '0000001', '8'],
        ['9999999999992', '99', '9', '99', '9999999', '2'],
    ] as [$text, $year, $source, $state, $hash, $check]) {
        $number = unserialize(serialize(TaxId::parse($text)));
        expect($number->getIssueYearSuffix())->toBe($year)
            ->and($number)->toBeInstanceOf(SemanticExtractor::class)
            ->and($number)->not->toBeInstanceOf(Fakeable::class)
            ->and($number->getSourceCode())->toBe($source)
            ->and($number->getStateCode())->toBe($state)
            ->and($number->getHashFragment())->toBe($hash)
            ->and($number->getCheckDigit())->toBe($check)
            ->and($number->__debugInfo())->toBe([])
            ->and(json_encode($number))->toBe('"'.$text.'"');
    }
    // The component diagram prints a different fragment than the final output.
    expect(TaxId::check('2511444162270'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and(TaxId::check('25-1-14-4415227-0'))->toBe(GenericInvalidReason::InvalidFormat);
});
