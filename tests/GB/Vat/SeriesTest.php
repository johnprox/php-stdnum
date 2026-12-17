<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\GB\Vat;
use Stdnum\GB\VatSeries;
use Stdnum\GenericInvalidReason;

it('retains the GB VAT numeric core with and without a branch or group suffix', function (): void {
    // BMF November 2020 pp. 8–9. Synthetic sparse body 3000000 contributes
    // 24, giving controls 73 (MOD97) or 18 (MOD9755). HMRC 700/2 §2.7 covers 000.
    foreach ([
        ['300000073', '73', null],
        ['gb 300 0000 18 000', '18', '000'],
        ['GB300000073007', '73', '007'],
        ['300000018999', '18', '999'],
    ] as [$input, $control, $suffix]) {
        $number = Vat::parse($input);
        foreach ([$number, unserialize(serialize($number))] as $copy) {
            expect($copy->getSeries())->toBe(VatSeries::Numeric)
                ->and($copy->getNumericCore())->toBe('3000000'.$control)
                ->and($copy->getCheckDigits())->toBe($control)
                ->and($copy->getSuffix())->toBe($suffix)
                ->and($copy)->toBeInstanceOf(SemanticExtractor::class)
                ->and($copy->corroborations())->toBe([Corroboration::Checksum])
                ->and(json_encode($copy))->toBe('"GB3000000'.$control.$suffix.'"');
        }
    }
    $generated = Vat::fake(seed: 42);
    expect($generated->getSeries())->toBe(VatSeries::Numeric)
        ->and($generated->getSuffix())->toBeNull()
        ->and(Vat::check('300000072000'))->toBe(GenericInvalidReason::InvalidChecksum)
        ->and(Vat::check('XI300000073'))->toBe(GenericInvalidReason::UnsupportedIdentifierClass);
});

it('does not interpret the last three GD or HA digits as a VAT group suffix', function (): void {
    // HMRC VATREG12450 and BMF November 2020 GB Format 1 boundaries.
    foreach ([
        ['gd000', VatSeries::GovernmentDepartment],
        ['GBGD499', VatSeries::GovernmentDepartment],
        ['gb ha500', VatSeries::HealthAuthority],
        ['HA999', VatSeries::HealthAuthority],
    ] as [$input, $series]) {
        $number = Vat::parse($input);
        expect($number->getSeries())->toBe($series)
            ->and($number->getNumericCore())->toBeNull()
            ->and($number->getCheckDigits())->toBeNull()
            ->and($number->getSuffix())->toBeNull()
            ->and($number->corroborations())->toBe([]);
    }
    expect(Vat::check('GD500'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Vat::check('HA499'))->toBe(GenericInvalidReason::InvalidComponent);
});
