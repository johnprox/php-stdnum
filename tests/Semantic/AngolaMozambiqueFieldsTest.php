<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AO\Bi as AngolanBi;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\MZ\Bi as MozambicanBi;
use Stdnum\MZ\Nuit;

it('separates the Angolan BI version from its preceding alphanumeric pair', function (): void {
    // Article 9 of Law 4/09 as amended by Law 3/21. Synthetic fields.
    foreach ([
        ['000000123ZZ024', '000000123', '02', '4'],
        ['00000012310024', '000000123', '02', '4'],
        ['987654321B77X0', '987654321', '7X', '0'],
        ['11111111111A09', '111111111', 'A0', '9'],
    ] as [$text, $sequence, $version, $check]) {
        $number = AngolanBi::parse($text);
        expect($number->getSequenceNumber())->toBe($sequence)
            ->and($number->getVersionCode())->toBe($version)
            ->and($number->getCheckDigit())->toBe($check);
    }
    expect(AngolanBi::check('000000123zz024'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(AngolanBi::fake(seed: 42)->getVersionCode())->toMatch('/^[0-9]{2}$/D');
});

it('reads modern Mozambican BI codes without imposing an assignment table', function (): void {
    // Law 6/2022 art. 24 and Decree 34/2026 art. 28. Synthetic examples.
    foreach ([
        ['110100000078A', '11', '01', '00000078', 'A'],
        ['0099876543210', '00', '99', '87654321', '0'],
        ['790400000007Z', '79', '04', '00000007', 'Z'],
    ] as [$text, $province, $district, $sequence, $control]) {
        $number = MozambicanBi::parse($text);
        expect($number->hasModernLayout())->toBeTrue()
            ->and($number->getBirthProvinceCode())->toBe($province)
            ->and($number->getBirthDistrictCode())->toBe($district)
            ->and($number->getSequenceNumber())->toBe($sequence)
            ->and($number->getControlCharacter())->toBe($control);
    }
    expect(MozambicanBi::check('110100000078a'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(MozambicanBi::fake(seed: 42)->getBirthDistrictCode())->toBe('01');
});

it('leaves both historical Mozambican BI layouts uninterpreted after restoration', function (): void {
    // DNIC historical models. The letter in the second form has no qualified role.
    foreach (['1101000', '110100000A'] as $text) {
        $number = unserialize(serialize(MozambicanBi::parse($text)));
        expect($number->compact())->toBe($text)
            ->and($number->hasModernLayout())->toBeFalse()
            ->and($number->getBirthProvinceCode())->toBeNull()
            ->and($number->getBirthDistrictCode())->toBeNull()
            ->and($number->getSequenceNumber())->toBeNull()
            ->and($number->getControlCharacter())->toBeNull();
    }
});

it('separates Mozambican tax components independently of the printed three-digit groups', function (): void {
    // Decrees 52/2003 art. 1 and 28/2012 art. 4. Synthetic class boundaries.
    foreach ([
        ['400 000 013', '4', '0000001', '3'],
        ['400000013', '4', '0000001', '3'],
        ['012 345 670', '0', '1234567', '0'],
        ['900000009', '9', '0000000', '9'],
    ] as [$text, $code, $sequence, $check]) {
        $number = Nuit::parse($text);
        expect($number->getEntityTypeCode())->toBe($code)
            ->and($number->getSequenceNumber())->toBe($sequence)
            ->and($number->getCheckDigit())->toBe($check);
    }
    expect(Nuit::check('4 0000001 3'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Nuit::fake(seed: 42)->getEntityTypeCode())->toBe('4');
});

it('keeps Angolan and Mozambican fields opt-in on restored values', function (): void {
    foreach ([AngolanBi::class, MozambicanBi::class, Nuit::class] as $class) {
        $number = $class::fake(seed: 42);
        $copy = unserialize(serialize($number));
        expect($copy)->toBeInstanceOf(SemanticExtractor::class)
            ->and($copy->getSequenceNumber())->toBe($number->getSequenceNumber())
            ->and($copy->__debugInfo())->toBe([])
            ->and(json_encode($copy))->toBe('"'.$number->compact().'"');
    }
});
