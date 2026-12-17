<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AD\Nrt;
use Stdnum\CA\Qst;
use Stdnum\CA\QstVariant;
use Stdnum\DE\LeitwegId;
use Stdnum\GenericInvalidReason;
use Stdnum\RU\Inn;

it('retains Andorran NRT class codes including ambiguous and unlisted prefixes', function (): void {
    // Andorra jurisdiction sheet §II, synthetic values.
    $tax = Nrt::parse('e - 012345 - z');
    expect($tax->getClassCode())->toBe('E')
        ->and($tax->getControlLetter())->toBe('Z')
        ->and(Nrt::parse('Z000000A')->getClassCode())->toBe('Z')
        ->and(Nrt::isValid('E0123450'))->toBeFalse();
});

it('distinguishes the three Revenu Québec representations without deriving supplier status', function (): void {
    $general = Qst::parse("12 3456 7890\nTQ0001");
    $specified = Qst::parse('NR 0000 0001');
    $short = Qst::parse('000000001');
    expect($general->getVariant())->toBe(QstVariant::General)
        ->and($general->getAccountSuffix())->toBe('0001')
        ->and(Qst::parse('0000000000TQ9876')->getAccountSuffix())->toBe('9876')
        ->and($specified->getVariant())->toBe(QstVariant::Specified)
        ->and($specified->getAccountSuffix())->toBeNull()
        ->and($short->getVariant())->toBe(QstVariant::NineDigit)
        ->and($short->getAccountSuffix())->toBeNull()
        ->and(Qst::check('NR0000000'))->toBe(GenericInvalidReason::InvalidLength);
});

it('preserves fine address case and its absence under KoSIT v2', function (): void {
    // Federal test receiver with mixed case, KoSIT example and 01 with 98 − 100 mod 97.
    $receiver = LeitwegId::parse('99661-WebServiceOZG-28');
    $state = LeitwegId::parse('04011000-1234512345-06');
    $short = LeitwegId::parse('01-95');
    expect($receiver->getCoarseAddress())->toBe('99661')
        ->and($receiver->getJurisdictionCode())->toBe('99')
        ->and($receiver->getFineAddress())->toBe('WebServiceOZG')
        ->and($state->getJurisdictionCode())->toBe('04')
        ->and($state->getFineAddress())->toBe('1234512345')
        ->and($short->getCoarseAddress())->toBe('01')
        ->and($short->getFineAddress())->toBeNull()
        ->and(LeitwegId::check('01-96'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('reads the administrative and taxpayer fields across FTS INN widths', function (): void {
    // Synthetic office 0012 and serial 3. Moscow receiving weights yield 7 and 4, 5.
    $organisation = Inn::parse('0012000037');
    $individual = Inn::parse('001200000345');
    expect($organisation->getAdministrativeCode())->toBe('0012')
        ->and($organisation->getTaxpayerCode())->toBe('00003')
        ->and($individual->getAdministrativeCode())->toBe('0012')
        ->and($individual->getTaxpayerCode())->toBe('000003')
        ->and(Inn::check('001200000346'))->toBe(GenericInvalidReason::InvalidChecksum);
});
