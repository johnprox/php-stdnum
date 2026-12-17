<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\Global\Isil;

it('preserves the case and punctuation of an ISIL unit after the first hyphen', function (): void {
    foreach ([
        ['ISIL fi-Ht', 'FI', 'Ht'],
        ['Fi-HT', 'FI', 'HT'],
        ['a-00:/-Z', 'A', '00:/-Z'],
        ['eUr-0001', 'EUR', '0001'],
        ['01aB--0', '01AB', '-0'],
    ] as [$text, $prefix, $unit]) {
        $isil = Isil::parse($text);
        expect($isil->getPrefix())->toBe($prefix)
            ->and($isil->getUnitIdentifier())->toBe($unit)
            ->and($isil)->toBeInstanceOf(SemanticExtractor::class)
            ->and($isil->jsonSerialize())->toBe($prefix.'-'.$unit);
    }
});

it('limits Korean ISIL fields to both numeric envelopes in the National Library diagrams', function (): void {
    foreach ([
        ['KR-011001', '0', '11', '001'],
        ['ISIL kr-00011000000001', '0', '011', '001'],
        ['kr-203007', '2', '03', '007'],
        ['KR-07025000000123', '7', '025', '123'],
        ['KR-1200011', null, null, null],
        ['KR-00001', null, null, null],
        ['KR-33-123', null, null, null],
        ['KR-a12345', null, null, null],
        ['KRA-011001', null, null, null],
        ['FR-011001', null, null, null],
    ] as [$text, $type, $area, $serial]) {
        $parsed = Isil::parse($text);
        foreach ([$parsed, unserialize(serialize($parsed))] as $isil) {
            expect($isil->getKoreanOrganizationTypeCode())->toBe($type)
                ->and($isil->getKoreanAreaCode())->toBe($area)
                ->and($isil->getKoreanSerialNumber())->toBe($serial);
        }
    }

    $generated = Isil::fake(seed: 42);
    expect($generated->getPrefix())->toBe('KR')
        ->and($generated->getUnitIdentifier())->toBe('01011000000601')
        ->and($generated->getKoreanOrganizationTypeCode())->toBe('1')
        ->and($generated->getKoreanAreaCode())->toBe('011')
        ->and($generated->getKoreanSerialNumber())->toBe('601');
});
