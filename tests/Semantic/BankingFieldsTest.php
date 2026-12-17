<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AU\Bsb;
use Stdnum\GenericInvalidReason;
use Stdnum\Global\Isin;
use Stdnum\Global\SepaCreditorIdentifier;
use Stdnum\IN\Ifsc;

it('preserves branch zeros and letters after the IFSC fixed zero', function (): void {
    // RBI NEFT FAQ 4. A synthetic bank and two alphanumeric branch codes.
    $ifsc = Ifsc::parse('abcd00a001b');
    expect($ifsc->getBankCode())->toBe('ABCD')
        ->and($ifsc->getBranchCode())->toBe('0A001B')
        ->and(Ifsc::parse('ABCD0ABCDEF')->getBranchCode())->toBe('ABCDEF')
        ->and(Ifsc::check('ABCD1ABCDEF'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('preserves the BSB branch without interpreting the variable institution boundary', function (): void {
    // MICR §3.1.4. The third position may still be part of an institution code.
    expect(Bsb::parse('012-003')->getBranchCode())->toBe('003')
        ->and(Bsb::parse('999003')->getBranchCode())->toBe('003');
});

it('separates the assignment prefix and NSIN even for international allocation', function (): void {
    // Synthetic ANNA 2 + 9 + 1 fields. Expanded body sums yield controls 3 and 5.
    $international = Isin::parse('xs0012345673');
    $national = Isin::parse('DE0001234565');
    expect($international->getAssignmentPrefix())->toBe('XS')
        ->and($international->getNsin())->toBe('001234567')
        ->and($national->getAssignmentPrefix())->toBe('DE')
        ->and($national->getNsin())->toBe('000123456')
        ->and(Isin::check('DE0001234566'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('keeps the SEPA creditor business code separate from the national identifier', function (): void {
    // Bundesbank test creditor. EPC262-08 excludes the business code from MOD97.
    foreach (['ZZZ', '0XY'] as $business) {
        $creditor = SepaCreditorIdentifier::parse('de98 '.strtolower($business).' 09999999999');
        expect($creditor->getCountryCode())->toBe('DE')
            ->and($creditor->getBusinessCode())->toBe($business)
            ->and($creditor->getNationalIdentifier())->toBe('09999999999');
    }
});
