<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\DO\Ncf;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('checks the issuer-derived NCF vectors', function (): void {
    expect(class_exists(Ncf::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/do-ncf.json');
    expect($rows)->toHaveCount(379);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Outcome::of(fn () => Ncf::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Ncf::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Ncf::tryParse($row['input']) !== null))->toBe($row['valid']);
    }
    expect(Ncf::corroboration())->toBe([])
        ->and(method_exists(Ncf::class, 'fake'))->toBeTrue();
});

it('preserves NCF explicitly and protects its implicit disclosure', function (): void {
    expect(class_exists(Ncf::class))->toBeTrue();
    foreach ([
        'A020010210100000005' => 'A020010210100000005',
        'P010010010200032705' => 'P010010010200032705',
        'b0100000522' => 'B0100000522',
        '00000000B0100000001' => 'B0100000001',
        'b179999999900000000' => 'B1799999999',
        'E310000000001' => 'E310000000001',
    ] as $spelling => $canonical) {
        expect(Outcome::of(fn () => Ncf::parse((string) $spelling)->compact()))->toBe($canonical);
    }
    expect(Outcome::of(fn () => Disclosure::verify(Ncf::class, 'B0100000001', '00000000b0100000001', 'B01-00000001', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Ncf::parse('00000000b0100000001'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads the DGII receipt series, type and sequence after fiscal-printer normalization', function (string $input, string $series, string $type, string $sequence): void {
    // Guía 5 (B, E) and DGII invoice format for fiscal devices. Synthetic sequences.
    $receipt = Ncf::parse($input);
    expect($receipt->getSeriesCode())->toBe($series)
        ->and($receipt->getReceiptTypeCode())->toBe($type)
        ->and($receipt->getSequenceNumber())->toBe($sequence)
        ->and($receipt->getDivisionCode())->toBeNull()
        ->and($receipt->getIssuePointCode())->toBeNull()
        ->and($receipt->getPrintAreaCode())->toBeNull()
        ->and($receipt->compact())->toBe($series.$type.$sequence);
})->with([
    ['b1200000015', 'B', '12', '00000015'],
    ['00000000B1700000021', 'B', '17', '00000021'],
    ['B010000003200000000', 'B', '01', '00000032'],
    ['e470001024569', 'E', '47', '0001024569'],
]);

it('uses all nineteen NCF positions even on historical B and E series', function (string $series): void {
    // DGII Cuaderno Práctico, March 2013, p. 6. Distinct 1/2/3/3/2/8 fields.
    $receipt = Ncf::parse($series.'070230451400001234');
    expect($receipt->getSeriesCode())->toBe($series)
        ->and($receipt->getDivisionCode())->toBe('07')
        ->and($receipt->getIssuePointCode())->toBe('023')
        ->and($receipt->getPrintAreaCode())->toBe('045')
        ->and($receipt->getReceiptTypeCode())->toBe('14')
        ->and($receipt->getSequenceNumber())->toBe('00001234');
})->with(['A', 'B', 'E', 'P', 'U']);

it('preserves the DGII B01 generator and rejects an unsupported E42 receipt', function (): void {
    $receipt = Ncf::fake(seed: 42);
    expect($receipt->getSeriesCode())->toBe('B')
        ->and($receipt->getReceiptTypeCode())->toBe('01')
        ->and(Ncf::check('E420000000001'))->toBe(GenericInvalidReason::InvalidComponent);
});
