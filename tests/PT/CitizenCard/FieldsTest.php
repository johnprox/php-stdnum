<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\PT\CitizenCard;

it('distinguishes civil and document controls on Portuguese card numbers', function (): void {
    // AMA v1.0 §2.1–2.2. The synthetic rows sum to 42, 15 and 81 before
    // their final control. The last row is the manual's example.
    foreach ([
        ['00123456 9 a18', '00123456', '9', 'A1', '8'],
        ['000010002095', '00001000', '2', '09', '5'],
        ['90000000 7 8y9', '90000000', '7', '8Y', '9'],
        ['00000000 0 ZZ4', '00000000', '0', 'ZZ', '4'],
    ] as [$input, $civil, $control, $version, $whole]) {
        $number = CitizenCard::parse($input);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->getCivilNumberDigits())->toBe($civil)
                ->and($copy->getCivilCheckDigit())->toBe($control)
                ->and($copy->getVersionCode())->toBe($version)
                ->and($copy->getDocumentCheckDigit())->toBe($whole)
                ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                ->and($copy->__debugInfo())->toBe([])
                ->and(json_encode($copy))->toBe('"'.$civil.$control.$version.$whole.'"');
        }
    }
    $generated = CitizenCard::fake(seed: 42);
    expect($generated->getVersionCode())->toBe('ZZ')
        ->and($generated->getCivilCheckDigit())->toBe('0')
        ->and(CitizenCard::check('00123456 9 A19'))->toBe(GenericInvalidReason::InvalidChecksum);
});
