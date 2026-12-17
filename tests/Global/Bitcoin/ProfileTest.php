<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Bitcoin;
use Stdnum\Global\BitcoinAddressProfile;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('reports the Bitcoin address profile and native witness version across the published encodings', function (): void {
    // Core v30 key_io_valid script pairs distinguish 76a914 (P2PKH) and a914 (P2SH).
    // BIP-350 valid vectors have script version opcodes 00, 51, 60 and 52.
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/global-bitcoin.json');
    foreach ([
        0 => [BitcoinAddressProfile::MainnetP2pkh, null],
        1 => [BitcoinAddressProfile::MainnetP2sh, null],
        2 => [BitcoinAddressProfile::TestnetP2pkh, null],
        3 => [BitcoinAddressProfile::TestnetP2sh, null],
        6 => [BitcoinAddressProfile::TestnetP2pkh, null],
        7 => [BitcoinAddressProfile::TestnetP2sh, null],
        46 => [BitcoinAddressProfile::MainnetSegwit, 0],
        47 => [BitcoinAddressProfile::TestnetSegwit, 0],
        48 => [BitcoinAddressProfile::MainnetSegwit, 1],
        49 => [BitcoinAddressProfile::MainnetSegwit, 16],
        50 => [BitcoinAddressProfile::MainnetSegwit, 2],
        52 => [BitcoinAddressProfile::TestnetSegwit, 1],
    ] as $index => [$profile, $version]) {
        $parsed = Bitcoin::parse($rows[$index]['input']);
        foreach ([$parsed, unserialize(serialize($parsed))] as $address) {
            expect($address)->toBeInstanceOf(SemanticExtractor::class)
                ->and($address->getAddressProfile())->toBe($profile)
                ->and($address->getWitnessVersion())->toBe($version)
                ->and($address->__debugInfo())->toBe([])
                ->and(json_encode($address))->toBe(json_encode($parsed->compact()));
        }
    }
});
