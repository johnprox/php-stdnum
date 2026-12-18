<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AL\Nipt;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Detection\Scope;
use Stdnum\GB\Vat;
use Stdnum\Global\Meid;
use Stdnum\Iso;
use Stdnum\RU\Ogrn;
use Stdnum\Stdnum;
use Stdnum\TH\Moa;
use Stdnum\TH\MoaVariant;

it('leaves overlapping Albanian TIN fields unassigned after detection and restoration', function (): void {
    // The two layouts in the Albanian jurisdiction sheet §II overlap.
    // The first six positions can describe either registration or birth.
    $input = 'J55101001A';
    $candidates = Stdnum::detect($input, Scope::country(Iso::AL))->all();
    expect(array_column($candidates, 'id'))->toBe([Nipt::class]);
    $tin = Nipt::parse($input);
    foreach ([$tin, unserialize(serialize($tin))] as $copy) {
        expect($copy instanceof EncodesBirthDate)->toBeFalse()
            ->and($copy instanceof EncodesSex)->toBeFalse()
            ->and(method_exists($copy, 'getIssueYear'))->toBeFalse()
            ->and($copy->yearCode())->toBe('J5')
            ->and($copy->monthCode())->toBe('51')
            ->and($copy->dayCode())->toBe('01')
            ->and($copy->orderCode())->toBe('001');
    }
});

it('preserves every accepted VAT suffix without treating it as a group designation', function (): void {
    // BMF GB format 2, positions 10–12. Body 3000000 contributes 24.
    foreach (['000', '001', '999'] as $suffix) {
        $vat = Vat::parse('GB300000073'.$suffix);
        expect(unserialize(serialize($vat))->suffix())->toBe($suffix);
    }
    expect(Vat::parse('300000073')->suffix())->toBeNull();
});

it('names only the URN split even when a nine-digit allocation would move the boundary', function (): void {
    $id = Meid::parse('urn:3gpp2:meid:af012345-0abcde');
    expect(method_exists($id, 'getManufacturerCode'))->toBeFalse()
        ->and($id instanceof Fakeable)->toBeFalse()
        ->and($id->urnManufacturerCode())->toBe('AF012345')
        ->and($id->urnSerialNumber())->toBe('0ABCDE');
});

it('keeps the original and revised EGRUL seven-digit record segment intact', function (): void {
    // Resolution 438 as made and Resolution 760 §1. The year field has no century.
    foreach (['102', '103', '105', '518'] as $leading) {
        $body = $leading.'77'.'0123456';
        $id = Ogrn::parse($body.((int) $body % 11 % 10));
        expect($id->registrationYearDigits())->toBe(substr($leading, 1))
            ->and($id->recordNumber())->toBe('0123456');
    }
});

it('extracts Thai memorandum year digits on both sides of each apparent class collision', function (): void {
    // 2003 notice §§2, 7.2 and successor §§1, 2, 5.
    foreach (['4', '6'] as $type) {
        foreach (range(549, 569) as $year) {
            $grouped = "0 10 $type $year 00001 0";
            $plain = str_replace(' ', '', $grouped);
            foreach ([Moa::parse($plain), Moa::parse($grouped), unserialize(serialize(Moa::parse($grouped)))] as $id) {
                expect($id->__serialize())->toBe(['value' => $plain])
                    ->and($id->variant())->toBe(MoaVariant::Modern)
                    ->and($id->classCode())->toBe($type)
                    ->and($id->registrationYearDigits())->toBe((string) $year)
                    ->and($id->sequenceNumber())->toBe('00001')
                    ->and($id->checkDigit())->toBe('0');
            }
        }
    }
});

it('retains the two credible Thai year overlaps without storing presentation', function (): void {
    foreach (['7', '8'] as $last) {
        foreach (["0104564{$last}00010", "0 10 4 564 {$last}0001 0", "0 10 45 6 4$last 0001 0"] as $input) {
            $id = Moa::parse($input);
            expect($id->variant())->toBeNull()
                ->and($id->classCode())->toBeNull()
                ->and($id->registrationYearDigits())->toBeNull()
                ->and($id->sequenceNumber())->toBeNull()
                ->and(unserialize(serialize($id))->variant())->toBeNull();
        }
    }
});
