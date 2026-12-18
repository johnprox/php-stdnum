<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\Global\AirWaybill;
use Stdnum\Global\Eic;
use Stdnum\Global\Grid;
use Stdnum\Global\Imsi;
use Stdnum\Global\Isrc;
use Stdnum\Global\Sscc;
use Stdnum\Global\Vin;

it('preserves the IMSI mobile country code independently of network length', function (): void {
    // ITU-T E.212 §3.3, synthetic short and private network fields.
    expect(Imsi::parse('001234')->mobileCountryCode())->toBe('001')
        ->and(Imsi::parse('999123456789012')->mobileCountryCode())->toBe('999')
        ->and(Imsi::check('00123'))->toBe(GenericInvalidReason::InvalidLength);
});

it('separates all three ISO VIN sections without projecting a year or maker', function (): void {
    // ISO 3779 §§4.2–4.4. Synthetic WMI, VDS with A in position nine and VIS.
    $vin = Vin::parse('AZ91BC23A0D100012');
    expect($vin->wmi())->toBe('AZ9')
        ->and($vin->vds())->toBe('1BC23A')
        ->and($vin->vis())->toBe('0D100012')
        ->and($vin->extendedWmi())->toBe('AZ9100')
        ->and(Vin::check('AZ91BC23A0D10001A'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('retains the SSCC extension without assigning a variable GS1 company prefix', function (): void {
    // GS1 §3.3.1 extension endpoints, alternating 3/1 from the right yields controls 0 and 3.
    expect(Sscc::parse('012345678901234560')->extensionDigit())->toBe('0')
        ->and(Sscc::parse('912345678901234563')->extensionDigit())->toBe('9')
        ->and(Sscc::parse('912345678901234563')->checkDigit())->toBe('3')
        ->and(Sscc::check('912345678901234560'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('keeps the air waybill control as part of the issued serial', function (): void {
    // IATA 600a Appendix D. Synthetic prefix and serial 1234567 with remainder 5.
    $waybill = AirWaybill::parse('001-1234 5675');
    expect($waybill->carrierCode())->toBe('001')
        ->and($waybill->serialNumber())->toBe('12345675')
        ->and($waybill->checkDigit())->toBe('5')
        ->and(AirWaybill::check('00112345676'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('reads the EIC fields and preserves minus signs in the local code', function (): void {
    // ENTSO-E reference manual §5.1 non-random example.
    $eic = Eic::parse('10X---ENTSOE---L');
    expect($eic->issuingOfficeCode())->toBe('10')
        ->and($eic->objectTypeCode())->toBe('X')
        ->and($eic->localCode())->toBe('---ENTSOE---')
        ->and($eic->checkCharacter())->toBe('L')
        ->and(Eic::check('10X---ENTSOE---M'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and(method_exists(Eic::class, 'fake'))->toBeFalse();
});

it('reads the IFPI release issuer and release number from the GRid §5 example', function (): void {
    $release = Grid::parse('A1-2425g-ABC1234002-M');
    expect($release->issuerCode())->toBe('2425G')
        ->and($release->releaseNumber())->toBe('ABC1234002')
        ->and($release->checkCharacter())->toBe('M');
});

it('reads the 2021 IFPI handbook 5 + 2 + 5 ISRC structure', function (): void {
    $recording = Isrc::parse('us-aaa-20-00001');
    expect($recording->prefixCode())->toBe('USAAA')
        ->and($recording->referenceYearCode())->toBe('20')
        ->and($recording->designationCode())->toBe('00001');
});
