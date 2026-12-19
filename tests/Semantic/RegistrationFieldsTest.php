<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CN\Uscc;
use Stdnum\GenericInvalidReason;
use Stdnum\IN\Cin;
use Stdnum\RO\Onrc;
use Stdnum\RU\Ogrn;

it('reads the GB 32100 Annex B USCC including the embedded organisation check', function (): void {
    $credit = Uscc::parse('91350100M000100Y43');
    expect($credit->registrationDepartmentCode())->toBe('9')
        ->and($credit->categoryCode())->toBe('1')
        ->and($credit->registrationAreaCode())->toBe('350100')
        ->and($credit->organizationCode())->toBe('M000100Y4')
        ->and(Uscc::check('91350100M000100Y44'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('preserves all six MoSPI CIN fields without interpreting allocations', function (): void {
    // Synthetic fields with deliberately unassigned jurisdiction and year.
    $company = Cin::parse('U00123ZZ0000XYZ000004');
    expect($company->listingCode())->toBe('U')
        ->and($company->industryCode())->toBe('00123')
        ->and($company->registrarCode())->toBe('ZZ')
        ->and($company->incorporationYearDigits())->toBe('0000')
        ->and($company->ownershipCode())->toBe('XYZ')
        ->and($company->registrationNumber())->toBe('000004')
        ->and(Cin::parse('L12345MH1936PLC000066')->incorporationYearDigits())->toBe('1936')
        ->and(Cin::isValid('X12345MH1936PLC000066'))->toBeFalse();
});

it('retains the two EGRUL year digits for either basic record prefix', function (): void {
    // Finance order 165н ¶7, synthetic bodies with remainder 8.
    $record = Ogrn::parse('1037700000018');
    expect($record->registrationYearDigits())->toBe('03')
        ->and($record->regionCode())->toBe('77')
        ->and($record->recordNumber())->toBe('0000001')
        ->and(Ogrn::parse('5990100000038')->registrationYearDigits())->toBe('99')
        ->and(Ogrn::check('5990100000039'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('preserves ONRC year precision and county spelling across registration layouts', function (string $input, string $register, string $county, string $sequence, string $year): void {
    $record = Onrc::parse($input);
    expect($record->registerCode())->toBe($register)
        ->and($record->countyCode())->toBe($county)
        ->and($record->sequenceNumber())->toBe($sequence)
        ->and($record->registrationYearDigits())->toBe($year)
        ->and($record->checkDigit())->toBe(str_contains($input, '/') ? null : '4')
        ->and($record->__debugInfo())->toBe([])
        ->and(json_encode($record))->toBe(json_encode($record->value()));
})->with([
    // Article 96 legacy sequence and ONRC 2024 notice, synthetic control sums 84.
    ['f 1/00007/99', 'F', '1', '00007', '99'],
    ['C02/0001234/2024', 'C', '02', '0001234', '2024'],
    ['J2025000001004', 'J', '00', '000001', '2025'],
    ['F2023000001064', 'F', '06', '000001', '2023'],
]);
