<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Global\Imei;
use Stdnum\Global\Imeisv;
use Stdnum\Global\Meid;

it('keeps the common multimode RR 99 number without a radix conversion', function (): void {
    // TIA MEID FAQ Q26. Synthetic Luhn sum 9 + 9 + 2 = 20.
    $identifier = Imei::parse('990000000000010');
    $unchecked = Meid::parse('99000000000001');
    expect($unchecked->toImei())->toEqual($identifier)
        ->and($unchecked->corroborations())->toBe([])
        ->and($unchecked->__debugInfo())->toBe([])
        ->and($identifier->toMeid())->toBeInstanceOf(Meid::class)
        ->and($identifier->toMeid()->compact())->toBe('99000000000001')
        ->and($identifier->toMeid()->toImei())->toEqual($identifier)
        ->and($identifier->toMeid()->corroborations())->toBe([Corroboration::Checksum])
        ->and($identifier->toMeid()->__debugInfo())->toBe([])
        ->and(json_encode($unchecked))->toBe('"99000000000001"')
        ->and(unserialize(serialize($unchecked))->toImei())->toEqual($identifier);
});

it('does not infer a shared equipment number from overlapping grammars', function (): void {
    foreach (['970000000000014', '980000000000012'] as $digits) {
        expect(Meid::parse($digits)->toImei())->toBeNull()
            ->and(Imei::parse($digits)->toMeid())->toBeNull();
    }
    expect(Meid::parse('AF0123450ABCDE')->toImei())->toBeNull()
        ->and(Imei::parse('904201560257637')->toMeid())->toBeNull();
});

it('distinguishes the IMEI display check from an explicit software version', function (): void {
    // RFC 7254 §4.1 components. Compute the display control independently of the network spare.
    $display = Imei::parse('904201560257637');
    $software = Imeisv::parse('9042015602576342');
    expect($display->toImeisv('42'))->toEqual($software)
        ->and($software->toImei())->toEqual($display)
        ->and($display->toImeisv('99')->toImei())->toEqual($display)
        ->and($software->toImei()->toImeisv($software->getSoftwareVersionNumber()))->toEqual($software);
});

it('keeps IMEI dumps private regardless of origin while preserving ordinary disclosure', function (): void {
    $meid = Meid::parse('99000000000001');
    $imei = $meid->toImei();
    $parsed = Imei::parse('990000000000010');
    expect(print_r($meid, true))->not->toContain('99000000000001');
    foreach ([$imei, $parsed, unserialize(serialize($imei))] as $device) {
        expect(print_r($device, true))->not->toContain('99000000000001')
            ->and($device->value)->toBe('990000000000010')
            ->and((string) $device)->toBe('990000000000010')
            ->and(json_encode($device))->toBe('"990000000000010"')
            ->and(serialize($device))->toBe(serialize($parsed));
    }
});
