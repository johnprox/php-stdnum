<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\SemanticExtractor;
use Stdnum\ES\Cae;
use Stdnum\ES\Cups;
use Stdnum\ES\CupsProfile;
use Stdnum\GenericInvalidReason;

it('keeps Spanish CAE office and activity offsets independent of the 2005 prefix', function (): void {
    // RD 1165/1995 art. 41(2) and RD 87/2005 transitional provision 3.
    // The first two synthetic fields describe the same eight-place spelling.
    foreach ([
        ['03A1007Q', false, '03', 'A1', '007', 'Q'],
        ['ES00003A1007Q', true, '03', 'A1', '007', 'Q'],
        ['ES00090BC0Z2A', true, '90', 'BC', '0Z2', 'A'],
        ['0000000Z', false, '00', '00', '000', 'Z'],
    ] as [$input, $modern, $office, $activity, $serial, $letter]) {
        $cae = Cae::parse($input);
        foreach ([$cae, unserialize(serialize($cae))] as $copy) {
            expect($copy->usesModernLayout())->toBe($modern)
                ->and($copy->officeCode())->toBe($office)
                ->and($copy->activityCode())->toBe($activity)
                ->and($copy->registrationSequence())->toBe($serial)
                ->and($copy->controlLetter())->toBe($letter)
                ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                ->and($copy->__debugInfo())->toBe([])
                ->and(json_encode($copy))->toBe('"'.$input.'"');
        }
    }
    expect(Cae::check('90BC0Z2A'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Cae::check('ES00190BC0Z2A'))->toBe(GenericInvalidReason::InvalidFormat);
});

it('preserves both CUPS extension characters without inferring the supply sector', function (): void {
    // BOE P.O. 10.8 §§4–5. Synthetic 0023000123470010 mod 529 = 122.
    // Quotient 5, remainder 7 on division by 23 give M and F.
    foreach ([
        ['es 0023 0001 2347 0010 mf', null],
        ['ES0023000123470010MF0F', '0F'],
        ['es 0023 0001 2347 0010 mF 9 z', '9Z'],
    ] as [$input, $extension]) {
        foreach (CupsProfile::cases() as $profile) {
            $number = Cups::parse($input, $profile);
            foreach ([$number, unserialize(serialize($number))] as $copy) {
                expect($copy->distributorCode())->toBe('0023')
                    ->and($copy->supplyPointNumber())->toBe('000123470010')
                    ->and($copy->controlLetters())->toBe('MF')
                    ->and($copy->extension())->toBe($extension)
                    ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                    ->and($copy->__debugInfo())->toBe([])
                    ->and(json_encode($copy))->toBe('"ES0023000123470010MF'.$extension.'"');
            }
        }
    }
    $general = Cups::parse('es0023000123470010aBx0');
    expect($general->extension())->toBe('X0')
        ->and($general->controlLetters())->toBe('AB')
        ->and(Cups::check($general->value(), CupsProfile::Electricity))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Cups::check('ES0023000123470010AB', CupsProfile::Electricity))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('reads modern excise and unextended electricity fixtures inside their original domains', function (): void {
    $cae = Cae::fake(seed: 42);
    $cups = Cups::fake(seed: 42);
    expect($cae->usesModernLayout())->toBeTrue()
        ->and($cae->officeCode())->toBe('02')
        ->and($cae->activityCode())->toBe('DP')
        ->and($cae->registrationSequence())->toMatch('/^[0-9]{3}$/')
        ->and($cups->distributorCode())->toBe('0987')
        ->and($cups->extension())->toBeNull()
        ->and(Cups::check($cups->compact(), CupsProfile::Electricity))->toBeNull();
});
