<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GenericInvalidReason;
use Stdnum\PY\Cedula;
use Stdnum\PY\Ruc;
use Stdnum\PY\RucFormat;

it('separates Paraguayan civil serials and duplicate letters without adopting tax rules', function (): void {
    // Synthetic constructions following Policía Nacional and Comptroller FAQ 7.
    foreach ([
        ['1', '1', null],
        ['1-A', '1', 'A'],
        ['000.001', '000001', null],
        ['000.001-B', '000001', 'B'],
        ['000001B', '000001', 'B'],
        ['1.234.567Z', '1234567', 'Z'],
    ] as [$text, $serial, $letter]) {
        $number = unserialize(serialize(Cedula::parse($text)));
        expect($number->getSerialNumber())->toBe($serial)
            ->and($number->getDuplicateLetter())->toBe($letter)
            ->and($number)->toBeInstanceOf(SemanticExtractor::class)
            ->and($number->__debugInfo())->toBe([])
            ->and(json_encode($number))->toBe('"'.$serial.$letter.'"');
    }
    expect(Cedula::check('000.001-b'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Cedula::fake(seed: 42)->getDuplicateLetter())->toBeNull();
});

it('keeps the RUC letter inside the identifier and its supplied DV separate', function (): void {
    // SIFEN v150 tRuc, D101 and D102. SET verifier on 12A–12D expands
    // A–D to 65–68. Synthetic weighted sums 41, 43, 45, 47.
    foreach ([
        ['12A', '12', 'A', '3'],
        ['12B', '12', 'B', '1'],
        ['12C', '12', 'C', '0'],
        ['12D', '12', 'D', '8'],
        ['0000012A', '0000012', 'A', '3'],
        ['000123', '000123', null, '6'],
        ['000', '000', null, '0'],
    ] as [$body, $digits, $letter, $check]) {
        $printed = $body.'-'.$check;
        foreach ([$body, $printed] as $input) {
            $number = unserialize(serialize(Ruc::parse($input)));
            expect($number->getNumericPart())->toBe($digits)
                ->and($number->getSuffixLetter())->toBe($letter)
                ->and($number->getCheckDigit())->toBe($input === $body ? null : $check)
                ->and($number->corroborations())->toBe($input === $body ? [] : [Corroboration::Checksum])
                ->and($number->format(RucFormat::Separated))->toBe($printed)
                ->and($number)->toBeInstanceOf(SemanticExtractor::class)
                ->and($number->__debugInfo())->toBe([])
                ->and(json_encode($number))->toBe('"'.$body.'"');
        }
    }
    $generated = Ruc::fake(seed: 42);
    expect(Ruc::check('12E'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Ruc::check('12D-9'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and($generated->getNumericPart())->toBe($generated->compact())
        ->and($generated->getSuffixLetter())->toBeNull()
        ->and($generated->getCheckDigit())->toBe($generated->format(RucFormat::Separated)[-1]);
});
