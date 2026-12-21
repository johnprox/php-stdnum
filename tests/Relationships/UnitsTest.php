<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GB\Vat;
use Stdnum\PL\Regon;
use Stdnum\SI\Maticna;
use Stdnum\SK\Ico;

it('derives the local REGON control from all thirteen positions', function (): void {
    $entity = new Regon('123456785');
    $unit = $entity->withLocalUnit('1234');
    expect($unit->value())->toBe('12345678512347')
        ->and($unit->toEntity())->toEqual($entity)
        ->and($unit->withLocalUnit('0001')->getLocalUnit())->toBe('0001')
        ->and($entity->value())->toBe('123456785');
});

it('preserves the Slovenian entity core through both unit series', function (): void {
    $entity = new Maticna('0000019');
    foreach (['000', '001', '999', 'A00', 'Z99'] as $suffix) {
        $unit = $entity->withUnitReference($suffix);
        expect($unit->value())->toBe('0000019'.$suffix)
            ->and($unit->toEntity()->value())->toBe('0000019000')
            ->and($unit->toEntity()->withUnitReference($suffix))->toEqual($unit);
    }
});

it('keeps canonical Slovak base padding when adding an explicit unit', function (): void {
    $base = new Ico('135791');
    $unit = $base->withUnitReference('0007');
    expect($unit->value())->toBe('001357910007')
        ->and($unit->toBaseIco()->value())->toBe('00135791')
        ->and($unit->withUnitReference('9999')->value())->toBe('001357919999');
});

it('restricts historical UK branch construction to numeric cores and positive suffixes', function (): void {
    $base = new Vat('GB012345620');
    $branch = $base->withBranchSuffix('007');
    expect($branch?->value())->toBe('GB012345620007')
        ->and($branch?->toBaseVat())->toEqual($base)
        ->and((new Vat('GB012345620000'))->toBaseVat())->toEqual($base)
        ->and((new Vat('GBGD000'))->toBaseVat())->toBeNull()
        ->and((new Vat('GBHA500'))->withBranchSuffix('001'))->toBeNull()
        ->and(fn () => $base->withBranchSuffix('000'))->toThrow(InvalidArgumentException::class);
});

it('requires complete unit fields before composing identifiers', function (): void {
    foreach (['', "0\n", '１２３', '1A2', ' 001', '00000', '1000 '] as $invalid) {
        expect(fn () => (new Regon('123456785'))->withLocalUnit($invalid))->toThrow(InvalidArgumentException::class)
            ->and(fn () => (new Ico('135791'))->withUnitReference($invalid))->toThrow(InvalidArgumentException::class)
            ->and(fn () => (new Maticna('0000019'))->withUnitReference($invalid))->toThrow(InvalidArgumentException::class)
            ->and(fn () => (new Vat('GB012345620'))->withBranchSuffix($invalid))->toThrow(InvalidArgumentException::class);
    }
});
