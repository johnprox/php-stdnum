<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Meid;

it('preserves both MEID fields across hexadecimal decimal and URN renderings', function (): void {
    // 3GPP2 X.S0008-A Annexes A and B give separate decimal and hex checks.
    foreach ([
        ['af0123450abcde', 'AF012345', '0ABCDE', false],
        ['AF 01 23 45 0A BC DE', 'AF012345', '0ABCDE', false],
        ['urn:3gpp2:meid:af012345-0abcde', 'AF012345', '0ABCDE', false],
        ['AF0123450ABCDEC', 'AF012345', '0ABCDE', true],
        ['29360 87365 0070 3710', 'AF012345', '0ABCDE', false],
        ['2936087365007037100', 'AF012345', '0ABCDE', true],
        ['293608736500000001', 'AF012345', '000001', false],
        ['970000000000014', '97000000', '000001', true],
    ] as [$text, $manufacturer, $serial, $checked]) {
        $parsed = Meid::parse($text);
        foreach ([$parsed, unserialize(serialize($parsed))] as $meid) {
            expect($meid->getManufacturerCode())->toBe($manufacturer)
                ->and($meid->getSerialNumber())->toBe($serial)
                ->and($meid)->toBeInstanceOf(SemanticExtractor::class)
                ->and($meid->corroborations())->toBe($checked ? [Corroboration::Checksum] : [])
                ->and($meid->__debugInfo())->toBe([])
                ->and(json_encode($meid))->toBe(json_encode($manufacturer.$serial));
        }
    }
});
