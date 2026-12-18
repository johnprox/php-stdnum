<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EU\Banknote;
use Stdnum\EU\Eori;
use Stdnum\EU\Excise;
use Stdnum\EU\Oss;
use Stdnum\GenericInvalidReason;

it('preserves EORI punctuation and UK territories independently of the holder', function (): void {
    // Annex 12-01 and HMRC. Synthetic bodies with a Finnish-style separator and a UK leading zero.
    $eu = Eori::parse(' fi0a23456-8 ');
    $uk = Eori::parse('xi000123456789');
    expect($eu->jurisdictionCode())->toBe('FI')
        ->and($eu->nationalIdentifier())->toBe('0a23456-8')
        ->and($uk->jurisdictionCode())->toBe('XI')
        ->and($uk->nationalIdentifier())->toBe('000123456789')
        ->and(Eori::check('xi00012345678'))->toBe(GenericInvalidReason::InvalidLength);
});

it('keeps the SEED jurisdiction and the case-sensitive excise code', function (): void {
    // Regulation 612/2013 Annex II, synthetic operator code with the Greek EMCS prefix.
    $excise = Excise::parse('EL0a1234Bc789');
    expect($excise->jurisdictionCode())->toBe('EL')
        ->and($excise->nationalIdentifier())->toBe('0a1234Bc789')
        ->and(Excise::check('GR0a1234Bc789'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('reads OSS scheme and issuing jurisdiction across historical and import layouts', function (): void {
    // Implementing Regulation 2020/194 Annex I and its MOSS predecessor. Opaque verifier.
    foreach ([
        ['EU040000012', 'EU', '040'],
        ['EU826000012', 'EU', '826'],
        ['IM9000000123', 'IM', '900'],
        ['IN0560000123', 'IN', '056'],
    ] as [$value, $scheme, $issuer]) {
        $number = Oss::parse($value);
        expect($number->schemeCode())->toBe($scheme)
            ->and($number->jurisdictionCode())->toBe($issuer);
    }
    expect(Oss::check('EU900000012'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('distinguishes the ECB first-series bank and Europa printer codes on a shared letter', function (): void {
    // Synthetic serials with one or two letters, equal first letter and a distinct capacity letter.
    $first = Banknote::parse('S01234567890');
    $europa = Banknote::parse('SV1234567890');
    expect($first->commissioningBankCode())->toBe('S')
        ->and($first->printingWorksCode())->toBeNull()
        ->and($europa->commissioningBankCode())->toBeNull()
        ->and($europa->printingWorksCode())->toBe('S')
        ->and(Banknote::check('B12345678901'))->toBeNull()
        ->and(Banknote::check('BV1234567890'))->toBe(GenericInvalidReason::InvalidComponent);
});
