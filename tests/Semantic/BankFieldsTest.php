<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Iban;

it('uses the SWIFT 103 bank and branch positions independently of the illustrations', function (): void {
    $inventory = json_decode(file_get_contents(__DIR__.'/../Global/Iban/registry-103.json'), true, flags: JSON_THROW_ON_ERROR);
    // Independently apply the 1-based inclusive positions in the two SWIFT
    // downloads to the synthetic controls. Do not copy the registry specimens.
    $expected = [
        'AD' => ['4621', '4078'],
        'AE' => ['661', null],
        'AL' => ['421', '77992'],
        'AT' => ['13900', null],
        'AZ' => ['WHXV', null],
        'BA' => ['226', '440'],
        'BE' => ['104', null],
        'BG' => ['ZLLT', '0361'],
        'BH' => ['ALFF', null],
        'BI' => ['29629', '99921'],
        'BR' => ['2V22NHGM', '89715'],
        'BY' => ['YTBS', null],
        'CH' => ['42116', null],
        'CR' => ['9096', null],
        'CY' => ['367', '01771'],
        'CZ' => ['5047', null],
        'DE' => ['40181472', null],
        'DJ' => ['66730', '79518'],
        'DK' => ['7534', null],
        'DO' => ['EUZH', null],
        'EE' => ['55', null],
        'EG' => ['3806', '1244'],
        'ES' => ['6633', '8717'],
        'FI' => ['479', null],
        'FK' => ['UN', null],
        'FO' => ['7434', null],
        'FR' => ['48018', null],
        'GB' => ['XCZJ', '263554'],
        'GE' => ['UM', null],
        'GI' => ['FUQH', null],
        'GL' => ['3368', null],
        'GR' => ['732', '8649'],
        'GT' => ['QZWO', null],
        'HN' => ['LARW', null],
        'HR' => ['9583212', null],
        'HU' => ['281', '5716'],
        'IE' => ['NFNP', '163188'],
        'IL' => ['785', '107'],
        'IQ' => ['APJD', '099'],
        'IS' => ['98', '10'],
        'IT' => ['74327', '40867'],
        'JO' => ['MCAE', '1403'],
        'KW' => ['OWFY', null],
        'KZ' => ['289', null],
        'LB' => ['8222', null],
        'LC' => ['OUDR', null],
        'LI' => ['09420', null],
        'LT' => ['87508', null],
        'LU' => ['497', null],
        'LV' => ['MFXB', null],
        'LY' => ['410', '858'],
        'MC' => ['55898', '19257'],
        'MD' => ['OY', null],
        'ME' => ['811', null],
        'MK' => ['837', null],
        'MN' => ['5975', null],
        'MR' => ['12151', '06494'],
        'MT' => ['VDRL', '96413'],
        'MU' => ['IMCF68', '24'],
        'NI' => ['USTX', null],
        'NL' => ['VTIB', null],
        'NO' => ['1655', null],
        'OM' => ['139', null],
        'PK' => ['VQOD', null],
        'PL' => ['82292820', null],
        'PS' => ['HPYJ', null],
        'PT' => ['7163', null],
        'QA' => ['XQRY', null],
        'RO' => ['GEHC', null],
        'RS' => ['353', null],
        'RU' => ['909887690', '19921'],
        'SA' => ['51', null],
        'SC' => ['LDYG50', '10'],
        'SD' => ['90', null],
        'SE' => ['469', null],
        'SI' => ['53406', null],
        'SK' => ['5916', null],
        'SM' => ['07460', '94719'],
        'SO' => ['6298', '738'],
        'ST' => ['8745', '7244'],
        'SV' => ['LAMX', null],
        'TL' => ['007', null],
        'TN' => ['53', '144'],
        'TR' => ['27905', null],
        'UA' => ['502103', null],
        'VA' => ['561', null],
        'VG' => ['BAUA', null],
        'XK' => ['79', '81'],
        'YE' => ['CZJD', '5592'],
    ];
    expect(array_column($inventory['profiles'], 'country'))->toBe(array_keys($expected));
    foreach ($inventory['profiles'] as $profile) {
        $country = $profile['country'];
        $raw = $profile['synthetic'];
        $iban = Iban::parse($raw);
        $printed = Iban::parse(strtolower(implode(' ', str_split($raw, 4))));
        foreach ([$iban, $printed, unserialize(serialize($printed))] as $copy) {
            expect($copy instanceof SemanticExtractor)->toBeTrue($country)
                ->and([$copy->bankIdentifier(), $copy->branchIdentifier()] === $expected[$country])->toBeTrue($country);
        }
        foreach (['bank' => 0, 'branch' => 1] as $field => $index) {
            $positions = $profile[$field];
            if ($positions === null || $positions === 'N/A') {
                expect($expected[$country][$index])->toBeNull();

                continue;
            }
            [$start, $end] = array_map('intval', explode('-', $positions));
            expect(substr($raw, 3 + $start, $end - $start + 1) === $expected[$country][$index])->toBeTrue($country);
        }
    }
});
