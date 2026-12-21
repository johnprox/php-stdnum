<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\LB\Postcode as LebanesePostcode;
use Stdnum\MN\Postcode as MongolianPostcode;
use Stdnum\NP\PostalCode as NepalesePostalCode;
use Stdnum\Postal\PostalFormat;
use Stdnum\PS\Postcode as PalestinianPostcode;

// UPU organizational address and a synthetic replacement under the CRC zoning rule.
it('projects a Mongolian building code onto the five-digit postal zone', function (): void {
    $building = new MongolianPostcode('15160-0065');
    $zone = $building->toZone();
    expect($zone)->toBeInstanceOf(MongolianPostcode::class)
        ->and($zone->value())->toBe('15160')
        ->and($zone->toZone()->value())->toBe('15160')
        ->and($zone->withBuilding('0065')->value())->toBe('151600065')
        ->and($zone->withBuilding('0065')->toZone()->value())->toBe('15160')
        ->and($building->withBuilding('0000')->format(PostalFormat::Separated))->toBe('15160-0000')
        ->and($building->value())->toBe('151600065');
});

// Historical UPU/LibanPost country sheet, September 2004. Box and postcode are separate.
it('uses the Lebanese historical four plus four field with an explicit extension', function (): void {
    $long = new LebanesePostcode('1107 2810');
    $zone = $long->toZone();
    expect($zone)->toBeInstanceOf(LebanesePostcode::class)
        ->and($zone->value())->toBe('1107')
        ->and($zone->toZone()->value())->toBe('1107')
        ->and($zone->withExtension('2810')->value())->toBe('11072810')
        ->and($zone->withExtension('2810')->toZone()->value())->toBe('1107')
        ->and($long->withExtension('0001')->format(PostalFormat::Separated))->toBe('1107 0001')
        ->and($long->value())->toBe('11072810');
});

// UPU Palestine, May 2025, and synthetic points at the edges of the statutory area ranges.
it('retains the Palestinian postal area when changing the delivery point', function (): void {
    $point = new PalestinianPostcode('p6100154');
    $area = $point->toArea();
    expect($area)->toBeInstanceOf(PalestinianPostcode::class)
        ->and($area->value())->toBe('P610')
        ->and($area->toArea()->value())->toBe('P610')
        ->and($area->withDeliveryPoint('0154')->value())->toBe('P6100154')
        ->and($area->withDeliveryPoint('0154')->toArea()->value())->toBe('P610')
        ->and($point->withDeliveryPoint('0000')->value())->toBe('P6100000')
        ->and((new PalestinianPostcode('P100'))->withDeliveryPoint('0001')->value())->toBe('P1000001')
        ->and((new PalestinianPostcode('P999'))->withDeliveryPoint('9999')->value())->toBe('P9999999')
        ->and($point->value())->toBe('P6100154');
});

it('takes a single four-digit postal component without interpreting punctuation', function (string $suffix): void {
    expect(fn () => MongolianPostcode::fake(1)->withBuilding($suffix))->toThrow(InvalidArgumentException::class)
        ->and(fn () => LebanesePostcode::fake(2)->withExtension($suffix))->toThrow(InvalidArgumentException::class)
        ->and(fn () => PalestinianPostcode::fake(3)->withDeliveryPoint($suffix))->toThrow(InvalidArgumentException::class);
})->with(['', '001', '12345', '０００１', "1234\n", '0 01', '-005', 'xxxx']);

// National table, Taplejung local level, and the Dadeldhura District Post Office table.
it('uses federal ward positions and keeps Nepalese historical localities ambiguous', function (): void {
    $ward = new NepalesePostalCode('७०५०१०१');
    $level = $ward->toLocalLevel();
    expect($level)->toBeInstanceOf(NepalesePostalCode::class)
        ->and((new NepalesePostalCode('59999'))->toLocalLevel())->toBeNull()
        ->and((new NepalesePostalCode('60000'))->toLocalLevel()?->value())->toBe('60000')
        ->and($level?->toLocalLevel()?->value())->toBe('70501')
        ->and($level?->value())->toBe('70501')
        ->and($level?->withFederalWard('01')->value())->toBe('7050101')
        ->and($ward->withFederalWard('99')->value())->toBe('7050199')
        ->and($ward->value())->toBe('7050101')
        ->and((new NepalesePostalCode('44601'))->toLocalLevel())->toBeNull()
        ->and((new NepalesePostalCode('10106'))->toLocalLevel())->toBeNull();
    $taplejung = (new NepalesePostalCode('10106'))->withFederalWard('11');
    expect($taplejung->value())->toBe('1010611')
        ->and($taplejung->toLocalLevel()?->value())->toBe('10106');
    foreach (['00', '0', '1', '०१', '100', "01\n", 'A1'] as $suffix) {
        expect(fn () => $ward->withFederalWard($suffix))->toThrow(InvalidArgumentException::class);
    }
});

it('preserves canonical text across explicit postal projections and serialization', function (): void {
    for ($seed = 0; $seed < 50; $seed++) {
        $zone = MongolianPostcode::fake($seed);
        $short = LebanesePostcode::fake($seed);
        $point = PalestinianPostcode::fake($seed);
        $ward = NepalesePostalCode::fake($seed);
        expect($zone->withBuilding('0001')->toZone()->value())->toBe($zone->value())
            ->and($short->withExtension('0010')->toZone()->value())->toBe($short->value())
            ->and($point->toArea()->withDeliveryPoint(substr($point->value(), 4))->value())->toBe($point->value())
            ->and($ward->toLocalLevel()?->withFederalWard(substr($ward->value(), 5))->value())->toBe($ward->value());
        foreach ([$zone, $short, $point, $ward] as $code) {
            expect(json_encode($code, JSON_THROW_ON_ERROR))->toBe('"'.$code->value().'"')
                ->and(unserialize(serialize($code)))->toEqual($code);
        }
    }
});
