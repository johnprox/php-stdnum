<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\CZ\BankAccount as CzechAccount;
use Stdnum\ES\Ccc;
use Stdnum\GenericInvalidReason;
use Stdnum\NO\AccountSeries;
use Stdnum\NO\Kontonummer;
use Stdnum\NZ\BankAccount as NewZealandAccount;

it('reads Czech client fields and payment code in domestic order after left padding', function (): void {
    // ČNB Decree 169/2011 arts. 3–6. The synthetic fields 19 and 27
    // both yield 11 under the annex polynomial. A zero prefix is optional.
    foreach (['27/0071', '0-27/0071', '00000000000000270071'] as $input) {
        $account = CzechAccount::parse($input);
        expect($account->accountPrefix())->toBe('000000')
            ->and($account->mainAccountNumber())->toBe('0000000027')
            ->and($account->paymentSystemCode())->toBe('0071');
    }
    $account = CzechAccount::parse('19-1740561/0372');
    expect($account->accountPrefix())->toBe('000019')
        ->and($account->mainAccountNumber())->toBe('0001740561')
        ->and($account->paymentSystemCode())->toBe('0372')
        ->and(CzechAccount::check('18-1740561/0372'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('keeps Spanish CCC controls separate from the office and account number', function (): void {
    // Cuaderno 34-11 Annex 1. Synthetic weighted sums 46 and 230 give 9 and 1.
    foreach (['0012 0070 91 0000569731', '0012.0070.91.0000569731', '00120070910000569731'] as $input) {
        $ccc = Ccc::parse($input);
        expect($ccc->institutionCode())->toBe('0012')
            ->and($ccc->officeCode())->toBe('0070')
            ->and($ccc->checkDigits())->toBe('91')
            ->and($ccc->accountNumber())->toBe('0000569731');
    }
    // Same annex, worked calculation with a zero routing control.
    expect(Ccc::parse('0012 0345 03 0000067890')->checkDigits())->toBe('03')
        ->and(Ccc::check('0012 0070 19 0000569731'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('distinguishes Norwegian reserved series without imposing a settlement control', function (): void {
    // Bits v1.0 (2024). SEB Telepay §8.1.1 weights on the synthetic 0193/0625
    // fields give control zero at group 00. Deliberately use 8 in that branch.
    foreach ([
        ['00', '0', AccountSeries::Settlement],
        ['00', '8', AccountSeries::Settlement],
        ['01', '5', AccountSeries::Ordinary],
        ['89', '0', AccountSeries::Ordinary],
        ['90', '3', AccountSeries::Internal],
        ['99', '4', AccountSeries::Internal],
    ] as [$series, $terminal, $type]) {
        $account = Kontonummer::parse('0193.'.$series.'.0625'.$terminal);
        expect($account->bankRegisterNumber())->toBe('0193')
            ->and($account->accountSeries())->toBe($series)
            ->and($account->seriesType())->toBe($type)
            ->and($account->individualNumber())->toBe('0625')
            ->and($account->terminalDigit())->toBe($terminal)
            ->and($account->checkDigit())->toBe($series === '00' ? null : $terminal)
            ->and($account->corroborations())->toBe($series === '00' ? [] : [Corroboration::Checksum]);
    }
    expect(Kontonummer::check('01939006258'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('retains the independently padded New Zealand fields across domestic and IRD widths', function (): void {
    // IRD §7, algorithm A. Synthetic branch tens 1 and base units 4 sum to 11.
    foreach (['1-10-4-12', '010010000000412', '0100100000004012', '010010000000040012'] as $input) {
        $account = NewZealandAccount::parse($input);
        expect($account->bankCode())->toBe('01')
            ->and($account->branchCode())->toBe('0010')
            ->and($account->accountBase())->toBe('00000004')
            ->and($account->accountSuffix())->toBe('0012');
    }
    // Algorithm X and an unlisted bank preserve full IRD widths.
    foreach (['31', '99'] as $bank) {
        $account = NewZealandAccount::parse($bank.'-9081-70503010-8264');
        expect($account->bankCode())->toBe($bank)
            ->and($account->branchCode())->toBe('9081')
            ->and($account->accountBase())->toBe('70503010')
            ->and($account->accountSuffix())->toBe('8264')
            ->and($account->corroborations())->toBe([]);
    }
    expect(NewZealandAccount::check('1-10-5-12'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('keeps domestic account components opt-in through generation and restoration', function (): void {
    foreach ([CzechAccount::class, Ccc::class, Kontonummer::class, NewZealandAccount::class] as $class) {
        $account = $class::fake(seed: 14);
        $copy = unserialize(serialize($account));
        $fields = match ($class) {
            CzechAccount::class => [$copy->accountPrefix(), $copy->mainAccountNumber(), $copy->paymentSystemCode()],
            Ccc::class => [$copy->institutionCode(), $copy->officeCode(), $copy->checkDigits(), $copy->accountNumber()],
            Kontonummer::class => [$copy->bankRegisterNumber(), $copy->accountSeries(), $copy->individualNumber(), $copy->checkDigit()],
            NewZealandAccount::class => [$copy->bankCode(), $copy->branchCode(), $copy->accountBase(), $copy->accountSuffix()],
        };
        expect($copy)->toBeInstanceOf(SemanticExtractor::class)
            ->and(implode('', $fields))->toBe($account->compact())
            ->and($copy->__debugInfo())->toBe([])
            ->and(json_encode($copy))->toBe('"'.$account->compact().'"');
    }
});
