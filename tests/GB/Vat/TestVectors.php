<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\GB\Vat;

use Stdnum\GenericInvalidReason;

/**
 * Frozen before the validator: BMF November 2020 GB tables, pp.8–9, plus
 * the inherited structural acceptance of 000 outside the positive branch range.
 * 434031494 is BMF's format/arithmetic illustration. 562235945/562235987
 * are the supplied arithmetic anchors, not evidence of issued registrations.
 * All other numeric bodies below are independently constructed arithmetic
 * specimens; none was obtained from an oracle, validator or live register.
 *
 * Independent sums: 2345678 =>147; 0123456 =>77; 8000711 =>97;
 * 8000702 =>96; 8000710 =>95. Two-character controls are not reversed.
 * The equations admit 97/98/99 as well as their congruent 00/01/02 pairs.
 */
final class TestVectors
{
    /** input, canonical, masked, separated, numeric-checksum branch */
    public const VALID = [
        'BMF-published-format-illustration' => ['434031494', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'MOD97-supplied-anchor' => ['562235945', 'GB562235945', 'GB5*******5', 'GB 562 2359 45', true],
        'MOD9755-supplied-anchor' => ['562235987', 'GB562235987', 'GB5*******7', 'GB 562 2359 87', true],
        'constructed-MOD97' => ['234567847', 'GB234567847', 'GB2*******7', 'GB 234 5678 47', true],
        'constructed-MOD9755' => ['234567889', 'GB234567889', 'GB2*******9', 'GB 234 5678 89', true],
        'leading-zero-core' => ['012345620', 'GB012345620', 'GB0*******0', 'GB 012 3456 20', true],
        'zero-check-pair' => ['800071100', 'GB800071100', 'GB8*******0', 'GB 800 0711 00', true],
        'check-pair-one' => ['800070201', 'GB800070201', 'GB8*******1', 'GB 800 0702 01', true],
        'check-pair-two' => ['800071002', 'GB800071002', 'GB8*******2', 'GB 800 0710 02', true],
        'congruent-control-97' => ['800071197', 'GB800071197', 'GB8*******7', 'GB 800 0711 97', true],
        'congruent-control-98' => ['800070298', 'GB800070298', 'GB8*******8', 'GB 800 0702 98', true],
        'congruent-control-99' => ['800071099', 'GB800071099', 'GB8*******9', 'GB 800 0710 99', true],
        'GB-prefix' => ['GB434031494', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'lowercase-GB' => ['gb434031494', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'official-style-grouping' => ['434 0314 94', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'GB-grouped' => ['GB 434 0314 94', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'GB-with-compact-body' => ['GB 434031494', 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'outer-ASCII-policy' => ["\t\n gb\v434\f0314\r94 \t", 'GB434031494', 'GB4*******4', 'GB 434 0314 94', true],
        'branch-first-nine-only' => ['434031494001', 'GB434031494001', 'GB4**********1', 'GB 434 0314 94 001', true],
        'branch-zero-preservation' => ['GB012345620007', 'GB012345620007', 'GB0**********7', 'GB 012 3456 20 007', true],
        'branch-last-suffix' => ['GB 434 0314 94 999', 'GB434031494999', 'GB4**********9', 'GB 434 0314 94 999', true],
        'retained-supplied-000' => ['GB434031494000', 'GB434031494000', 'GB4**********0', 'GB 434 0314 94 000', true],
        'alternative-core-branch' => ['562235987001', 'GB562235987001', 'GB5**********1', 'GB 562 2359 87 001', true],
        'GD-lower-bound' => ['GD000', 'GBGD000', 'GBGD***', 'GB GD000', false],
        'GD-source-shape' => ['GD123', 'GBGD123', 'GBGD***', 'GB GD123', false],
        'GD-upper-bound' => ['GBGD499', 'GBGD499', 'GBGD***', 'GB GD499', false],
        'HA-lower-bound' => ['HA500', 'GBHA500', 'GBHA***', 'GB HA500', false],
        'HA-source-shape' => ['HA567', 'GBHA567', 'GBHA***', 'GB HA567', false],
        'HA-upper-bound' => ['GBHA999', 'GBHA999', 'GBHA***', 'GB HA999', false],
        'special-lowercase' => ['gb gd123', 'GBGD123', 'GBGD***', 'GB GD123', false],
        'special-HA-separated' => ['GB HA567', 'GBHA567', 'GBHA***', 'GB HA567', false],
        // Historical MOD97 exclusion 0100000..0999999 is not a timeless rule:
        // 0123456 has independently computed S77 and control20.
        'historical-excluded-domain-accepted-structurally' => ['GB012345620', 'GB012345620', 'GB0*******0', 'GB 012 3456 20', true],
    ];

    public const INVALID_FORMAT = [
        '', ' ', 'GB', 'UK434031494', 'VAT434031494', 'GBGB434031494',
        '434-0314-94', '434.0314.94', '434/0314/94', '+434031494',
        '434 031 494', '43 40314 94', '434 0314 940', '434031494 001',
        '434 0314 94001', 'GB4 34031494', 'G B434031494',
        'GD 123', 'GB GD 123', 'H A567', 'AB123', 'GBXX123',
        '43403149A', 'GBHA56A', '434031494,', '４３４０３１４９４', '٤٣٤٠٣١٤٩٤',
        "\xc2\xa0434031494", "434031494\xc2\xa0", "434\xc2\xa00314 94", "GB\x00434031494",
    ];

    public const INVALID_LENGTH = [
        '4', '43403149', '4340314940', '43403149400', '4340314940000',
        'GB43403149', 'GB4340314940', 'GD12', 'GD1234', 'HA56', 'HA5678',
    ];

    public const INVALID_COMPONENT = ['GD500', 'GD999', 'HA000', 'HA499', '000000000', 'GB000000000001'];

    public const INVALID_CHECKSUM = [
        '434031493', '434031495', '562235944', '562235986', '234567874',
        '800071101', '800070210', '800071020', 'GB434031495001',
        'GB000000001001',
    ];

    public const UNSUPPORTED_XI = ['XI434031494', 'xi 434 0314 94', 'XI434031495', 'XI434031494001', 'XIGD123', 'XIHA567'];

    public static function invalid(): array
    {
        $rows = [];
        foreach ([
            [self::INVALID_FORMAT, GenericInvalidReason::InvalidFormat],
            [self::INVALID_LENGTH, GenericInvalidReason::InvalidLength],
            [self::INVALID_COMPONENT, GenericInvalidReason::InvalidComponent],
            [self::INVALID_CHECKSUM, GenericInvalidReason::InvalidChecksum],
            [self::UNSUPPORTED_XI, GenericInvalidReason::UnsupportedIdentifierClass],
        ] as [$inputs, $reason]) {
            foreach ($inputs as $input) {
                $rows[$reason->name.'-'.count($rows)] = [$input, $reason];
            }
        }

        return $rows;
    }
}
