<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\DE\Steuernummer;
use Stdnum\DE\SteuernummerPolicy;
use Stdnum\DE\WIdNr;
use Stdnum\DE\WIdNrFormat;
use Stdnum\GenericInvalidReason;

it('reads the two federal layouts independently of optional ELSTER verification', function (): void {
    // ELSTER 2 September 2026 §3 and table 4-1, Bremen and NRW test offices.
    foreach ([
        ['2497012301233', '2497', '123', '0123', '3'],
        ['5400081508159', '5400', '8150', '815', '9'],
    ] as [$input, $office, $district, $sequence, $check]) {
        foreach (SteuernummerPolicy::cases() as $policy) {
            $number = Steuernummer::parse($input, $policy);
            foreach ([$number, unserialize(serialize($number))] as $copy) {
                expect($copy->taxOfficeNumber())->toBe($office)
                    ->and($copy->districtNumber())->toBe($district)
                    ->and($copy->distinguishingNumber())->toBe($sequence)
                    ->and($copy->checkDigit())->toBe($check)
                    ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                    ->and($copy->__debugInfo())->toBe([])
                    ->and(json_encode($copy))->toBe('"'.$input.'"');
            }
        }
    }
    expect(Steuernummer::parse('5400081508150')->checkDigit())->toBe('0')
        ->and(Steuernummer::check('5400081508150', SteuernummerPolicy::Elster2026Checksum))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('limits the district split to prefixes with a federal layout', function (): void {
    // ELSTER, Aufbau einer Steuernummer, Bundesschema. The layout and the
    // checksum procedure do not have the same coverage, notably 1FFF/11FF.
    foreach (['1007', '1100', '1999', '2100', '2200', '2300', '2400', '2600', '2700', '2800', '3000', '4999', '9000'] as $office) {
        $number = Steuernummer::parse($office.'000900424');
        expect($number->taxOfficeNumber())->toBe($office)
            ->and($number->districtNumber())->toBe('009')
            ->and($number->distinguishingNumber())->toBe('0042');
    }
    foreach (['5000', '5999'] as $office) {
        $number = Steuernummer::parse($office.'000900424');
        expect($number->districtNumber())->toBe('0090')
            ->and($number->distinguishingNumber())->toBe('042');
    }
    foreach (['0007', '2000', '2599', '2900', '6000', '7000', '8000'] as $office) {
        $input = $office.'000900424';
        $number = Steuernummer::parse($input);
        expect($number->taxOfficeNumber())->toBe($office)
            ->and($number->districtNumber())->toBeNull()
            ->and($number->distinguishingNumber())->toBeNull()
            ->and($number->checkDigit())->toBe('4')
            ->and(Steuernummer::check($input, SteuernummerPolicy::Elster2026Checksum))->toBe(GenericInvalidReason::InvalidComponent);
    }
    expect(Steuernummer::fake(seed: 42)->districtNumber())->toBe('8150');
});

it('distinguishes an absent W-IdNr activity discriminator from every supplied digit', function (): void {
    // WIdV §1 and AO §139c(5a). Synthetic stems and allocation boundaries.
    foreach ([
        ['DE000000097', null],
        ['DE000000097-00000', '00000'],
        ['DE00000009700001', '00001'],
        ['DE000000097-05607', '05607'],
        ['DE00000009799999', '99999'],
    ] as [$input, $discriminator]) {
        $number = WIdNr::parse($input);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->baseNumber())->toBe('DE000000097')
                ->and($copy->activityDiscriminator())->toBe($discriminator)
                ->and($copy->format(WIdNrFormat::Separated))->toBe('DE000000097'.($discriminator === null ? '' : '-'.$discriminator))
                ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                ->and($copy->__debugInfo())->toBe([])
                ->and(json_encode($copy))->toBe('"DE000000097'.$discriminator.'"');
        }
    }
    $generated = WIdNr::fake(seed: 42);
    expect($generated->baseNumber().'00001')->toBe($generated->compact())
        ->and($generated->activityDiscriminator())->toBe('00001')
        ->and(WIdNr::check('de000000097-00001'))->toBe(GenericInvalidReason::InvalidFormat);
});
