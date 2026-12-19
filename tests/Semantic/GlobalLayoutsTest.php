<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Bitcoin;
use Stdnum\Global\CasRn;
use Stdnum\Global\Lei;
use Stdnum\Global\SepaCreditorIdentifier;
use Stdnum\Global\Vin;
use Stdnum\NO\Kontonummer;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('separates the EPC unused marker from a supplied business code', function (): void {
    expect(method_exists(SepaCreditorIdentifier::class, 'businessCode'))->toBeTrue();
    expect(SepaCreditorIdentifier::parse('DE98ZZZ09999999999')->businessCode())->toBeNull()
        ->and(SepaCreditorIdentifier::parse('DE98Z0Z09999999999')->businessCode())->toBe('Z0Z');
});

it('reports the settlement terminal digit without an ordinary check', function (): void {
    expect(method_exists(Kontonummer::class, 'terminalDigit'))->toBeTrue();
    $account = Kontonummer::parse('9999.00.12345');
    expect($account->terminalDigit())->toBe('5')->and($account->checkDigit())->toBeNull();
});

it('withholds the modern LEI segment for a legacy layout', function (): void {
    expect(method_exists(Lei::class, 'entityCode'))->toBeTrue();
    expect(Lei::parse('0XY3AA00000000006702')->entityCode())->toBeNull()
        ->and(Lei::parse('ABCD0000000000005998')->entityCode())->toBe('000000000059');
});

it('separates the CAS sequence from punctuation and the control', function (): void {
    expect(method_exists(CasRn::class, 'sequenceNumber'))->toBeTrue();
    // Positional weights 4,3,2,1 give 20.
    foreach ([
        ['12-34-0', '1234', '0'],
        ['12340', '1234', '0'],
        ['0000012-34-0', '000001234', '0'],
        ['12-35-1', '1235', '1'],
    ] as [$input, $sequence, $check]) {
        $id = CasRn::parse($input);
        expect($id)->toBeInstanceOf(SemanticExtractor::class)
            ->and($id->sequenceNumber())->toBe($sequence)
            ->and($id->checkDigit())->toBe($check);
    }
});

it('exposes an extended WMI candidate without inferring production volume', function (): void {
    expect(method_exists(Vin::class, 'extendedWmi'))->toBeTrue();
    // ISO 3779 §4.4 and NSAI. The three VIS positions start at VIN 12.
    expect(Vin::parse('AB9CDEFGHJKLM1234')->extendedWmi())->toBe('AB9LM1')
        ->and(Vin::parse('AB8CDEFGHJKLM1234')->extendedWmi())->toBeNull();
});

it('distinguishes witness program lengths without assigning a network or wallet', function (): void {
    expect(method_exists(Bitcoin::class, 'witnessProgramLength'))->toBeTrue();
    // Four legacy encodings, then the BIP-350 scripts headed by P2WPKH and P2WSH.
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../Oracle/fixtures/global-bitcoin.json');
    foreach ([0 => null, 1 => null, 2 => null, 3 => null, 46 => 20, 47 => 32, 48 => 40, 49 => 2, 50 => 16, 51 => 32, 52 => 32, 53 => 32] as $index => $bytes) {
        $address = Bitcoin::parse($rows[$index]['input']);
        expect($address->witnessProgramLength())->toBe($bytes)
            ->and(unserialize(serialize($address))->witnessProgramLength())->toBe($bytes);
    }
});
