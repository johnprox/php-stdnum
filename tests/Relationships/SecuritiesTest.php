<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\DE\Wkn;
use Stdnum\Global\Bic;
use Stdnum\Global\Cusip;
use Stdnum\Global\Isin;
use Stdnum\Global\Sedol;
use Stdnum\Iso;

it('requires the WM filler and a valid WKN independently of international MOD10', function (): void {
    $wkn = new Wkn('PAG911');
    expect(Isin::fromWkn($wkn)->value())->toBe('DE000PAG9113')
        ->and((new Isin('DE000PAG9113'))->toWkn())->toEqual($wkn)
        ->and((new Isin('DE001PAG9112'))->toWkn())->toBeNull()
        ->and((new Isin('DE000IA00000'))->toWkn())->toBeNull()
        ->and((new Isin('GB00B1F3M596'))->toWkn())->toBeNull();
});

it('preserves the independent CUSIP control and requires the assignment prefix', function (): void {
    $cusip = new Cusip('837649128');
    foreach (['US8376491283', 'CA8376491285'] as $value) {
        $isin = new Isin($value);
        expect(Isin::fromCusip($cusip, Iso::from($isin->assignmentPrefix())))->toEqual($isin)
            ->and($isin->toCusip())->toEqual($cusip);
    }
    expect(Isin::fromCusip($cusip, Iso::DE))->toBeNull()
        ->and(Isin::fromCusip(new Cusip('12345*786'), Iso::US))->toBeNull()
        ->and((new Isin('US8376491291'))->toCusip())->toBeNull()
        ->and((new Isin('DE000PAG9113'))->toCusip())->toBeNull();
});

it('projects only the GB00 underlying SEDOL profile', function (): void {
    $sedol = new Sedol('B1F3M59');
    expect(Isin::fromUkSedol($sedol)->value())->toBe('GB00B1F3M596')
        ->and((new Isin('GB00B1F3M596'))->toUkSedolCandidate())->toEqual($sedol)
        ->and((new Isin('GB01B1F3M594'))->toUkSedolCandidate())->toBeNull()
        ->and((new Isin('GB00B1F3M505'))->toUkSedolCandidate())->toBeNull();
});

it('replaces BIC branches explicitly and preserves the business party identifier', function (): void {
    $base = new Bic('ABCDBE22');
    $branch = $base->withBranch('001');
    expect($branch->value())->toBe('ABCDBE22001')
        ->and($branch->toBic8())->toEqual($base)
        ->and($branch->withBranch('XXX')->value())->toBe('ABCDBE22XXX')
        ->and($base->value())->toBe('ABCDBE22');
    foreach (['', ' 12', 'Xyz', '１２３', '0000', "001\n"] as $invalid) {
        expect(fn () => $base->withBranch($invalid))->toThrow(InvalidArgumentException::class);
    }
});

it('redacts wrongly typed securities arguments including a valid first argument', function (): void {
    $original = ini_set('zend.exception_ignore_args', '0');
    try {
        foreach ([
            fn () => Isin::fromWkn('02ZPHD'),
            fn () => Isin::fromUkSedol('ZX98765'),
            fn () => Isin::fromCusip('837649128', Iso::US),
            fn () => Isin::fromCusip(new Cusip('837649128'), 'US'),
        ] as $call) {
            try {
                $call();
                test()->fail('Expected a type error at the typed boundary.');
            } catch (TypeError $error) {
                $arguments = $error->getTrace()[0]['args'];
                expect($arguments)->not->toBeEmpty();
                foreach ($arguments as $argument) {
                    expect($argument)->toBeInstanceOf(SensitiveParameterValue::class);
                }
            }
        }
    } finally {
        ini_set('zend.exception_ignore_args', (string) $original);
    }
});
