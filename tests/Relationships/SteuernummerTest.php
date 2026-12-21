<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\DE\Steuernummer;
use Stdnum\DE\SteuernummerPolicy;

// ELSTER, 2 September 2026 §4 table 4-1. All nineteen training/test-office
// examples, their standard Land spelling and the BZSt 12-digit CbCR layout.
it('preserves every digit across the federal, Land, notice and CbCR representations', function (): void {
    $cases = [
        ['BW', '2866081508156', '66/815/08156', '2866/815/08156', '66815/08156'],
        ['BY', '9198081508152', '198/815/08152', '9198/815/08152'],
        ['BY', '9296081508153', '296/815/08153', '9296/815/08153'],
        ['BE', '1197081508154', '97/815/08154', '1197/815/08154'],
        ['BB', '3098081508157', '098/815/08157', '3098/815/08157'],
        ['HB', '2497012301233', '97/123/01233', '2497/123/01233', '97 123 01233'],
        ['HH', '2293081508150', '93/815/08150', '2293/815/08150'],
        ['HE', '2653081508158', '053/815/08158', '2653/815/08158', '053 815 08158'],
        ['MV', '4098081508157', '098/815/08157', '4098/815/08157'],
        ['NI', '2388081508158', '88/815/08158', '2388/815/08158'],
        ['NW', '5400081508159', '400/8150/8159', '5400/8150/8159'],
        ['NW', '5500081508151', '500/8150/8151', '5500/8150/8151'],
        ['NW', '5600081508154', '600/8150/8154', '5600/8150/8154'],
        ['RP', '2799081508152', '99/815/08152', '2799/815/08152', '99/815/0815/2'],
        ['SL', '1096081508187', '096/815/08187', '1096/815/08187'],
        ['SN', '3248081508156', '248/815/08156', '3248/815/08156'],
        ['ST', '3198081508152', '198/815/08152', '3198/815/08152'],
        ['SH', '2138081508154', '38/815/08154', '2138/815/08154', '38 815 08154'],
        ['TH', '4198081508152', '198/815/08152', '4198/815/08152'],
    ];
    foreach ($cases as $case) {
        [$land, $federal, $standard, $cbcr] = $case;
        $digits = str_replace('/', '', $cbcr);
        $source = new Steuernummer($federal);
        expect($source->toLandFormat($land))->toBe($standard)
            ->and($source->toCbcrFormat($land))->toBe($digits)
            ->and(Steuernummer::tryParse($standard))->toBeNull()
            ->and(Steuernummer::tryParse($digits))->toBeNull();
        foreach (SteuernummerPolicy::cases() as $policy) {
            $restored = Steuernummer::tryFromLandFormat($standard, $land, $policy);
            expect($restored)->toBeInstanceOf(Steuernummer::class)
                ->and($restored?->compact())->toBe($federal)
                ->and(Steuernummer::tryFromCbcrFormat($cbcr, $land, $policy)?->compact())->toBe($federal)
                ->and(Steuernummer::tryFromCbcrFormat($digits, $land, $policy)?->compact())->toBe($federal);
            if (isset($case[4])) {
                $notice = Steuernummer::tryFromLandFormat($case[4], $land, $policy);
                expect($notice?->compact())->toBe($federal)
                    ->and($notice?->toLandFormat($land))->toBe($standard);
            }
        }
        foreach (array_unique(array_column($cases, 0)) as $other) {
            if ($other !== $land) {
                expect($source->toLandFormat($other))->toBeNull()
                    ->and($source->toCbcrFormat($other))->toBeNull()
                    ->and(Steuernummer::tryFromCbcrFormat($cbcr, $other))->toBeNull();
            }
        }
    }
});

it('requires the complete office when a Bavarian notice omits it', function (): void {
    $number = Steuernummer::tryFromLandFormat('815/08152', 'BY', taxOfficeNumber: '9198');
    expect($number?->compact())->toBe('9198081508152')
        ->and($number?->toLandFormat('BY'))->toBe('198/815/08152')
        ->and(Steuernummer::tryFromLandFormat('815/08152', 'BY'))->toBeNull()
        ->and(Steuernummer::tryFromLandFormat('815/08152', 'BY', taxOfficeNumber: '198'))->toBeNull()
        ->and(Steuernummer::tryFromLandFormat('815/08152', 'BY', taxOfficeNumber: '3198'))->toBeNull()
        ->and(Steuernummer::tryFromLandFormat('815/08152', 'ST', taxOfficeNumber: '3198'))->toBeNull()
        ->and(Steuernummer::tryFromLandFormat('198/815/08152', 'BY', taxOfficeNumber: '9296'))->toBeNull()
        ->and(Steuernummer::tryFromLandFormat('198/815/08152', 'BY', taxOfficeNumber: '9198')?->compact())->toBe('9198081508152');
});

it('keeps the fixed Hessen zero and rejects mixed, truncated or misplaced fields', function (): void {
    foreach ([
        ['HE', '53/815/08158'], ['HE', '153/815/08158'], ['HE', '053 815/08158'],
        ['BB', '198/815/08152'], ['ST', '298/815/08152'], ['SN', '198/815/08152'],
        ['SL', '197/815/08154'], ['TH', '098/815/08157'], ['MV', '198/815/08152'],
        ['NW', '400/815/08159'], ['BY', '198/8150/8152'], ['BW', '66/81508156'],
        ['BE', '97/815/0815/4'], ['HH', '93 815 08150'], ['SH', '38 815/08154'],
        ['BY', "198/815/08152\n"], ['BY', '198/815/０8152'], ['BY', '198/81X/08152'],
        ['BY', '19881508152'], ['BY', '198/815/0815'], ['BY', '198/815/081520'],
        ['BY', str_repeat('0', 129)], ['by', '198/815/08152'], ['DE-BY', '198/815/08152'],
    ] as [$land, $input]) {
        expect(Steuernummer::tryFromLandFormat($input, $land))->toBeNull();
    }
    foreach (['9198081508152', '9198/8150/8152', '9198/81508152', '91988150815X', '919881508152 ', '9198 815 08152'] as $input) {
        expect(Steuernummer::tryFromCbcrFormat($input, 'BY'))->toBeNull();
    }
    foreach (['', 'BY ', 'by', 'DE', 'NRW', 'ZZ', str_repeat('Z', 129)] as $land) {
        $number = new Steuernummer('9198081508152');
        expect($number->toLandFormat($land))->toBeNull()
            ->and($number->toCbcrFormat($land))->toBeNull()
            ->and(Steuernummer::tryFromCbcrFormat('919881508152', $land))->toBeNull();
    }
    expect((new Steuernummer('0000081508151'))->toLandFormat('BY'))->toBeNull();
});

it('leaves structural acceptance and the optional modern checksum policy independent', function (): void {
    $strict = SteuernummerPolicy::Elster2026Checksum;
    // Wrong final digit and a structurally admissible but unlisted Berlin office.
    foreach ([
        ['BW', '2866081508155', '66/815/08155', '286681508155'],
        ['BE', '1100081508151', '00/815/08151', '110081508151'],
    ] as [$land, $federal, $print, $cbcr]) {
        $number = Steuernummer::tryFromLandFormat($print, $land);
        expect($number?->compact())->toBe($federal)
            ->and(Steuernummer::tryFromCbcrFormat($cbcr, $land)?->compact())->toBe($federal)
            ->and(Steuernummer::tryFromLandFormat($print, $land, $strict))->toBeNull()
            ->and(Steuernummer::tryFromCbcrFormat($cbcr, $land, $strict))->toBeNull()
            ->and($number?->__debugInfo())->toBe([])
            ->and(json_encode($number))->toBe('"'.$federal.'"')
            ->and(unserialize(serialize($number))->toLandFormat($land))->toBe($print);
    }
});
