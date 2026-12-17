<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\DO\Rnc;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Rnc field and its boundaries', function (): void {
    expect(class_exists(Rnc::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/do-rnc.json');
    expect($rows)->toHaveCount(56);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? str_replace('-', '', $row['input']) : null;
        expect(Outcome::of(fn () => Rnc::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Rnc::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Rnc::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Rnc::corroboration())->toBe([])
        ->and(method_exists(Rnc::class, 'fake'))->toBeTrue();
});

it('preserves the Rnc field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Rnc::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Rnc::class, '130999991', '1-30-99999-1', '13-0-99999-1', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Rnc::parse('1-30-99999-1'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads the DGII RNC class, sequence and verifier across all accepted spellings', function (string $input, string $class): void {
    // DGII CA3762, synthetic examples including a class outside the listed three.
    $number = Rnc::parse($input);
    expect($number->getHolderTypeCode())->toBe($class)
        ->and($number->getSequenceNumber())->toBe('0000123')
        ->and($number->getCheckDigit())->toBe('4');
})->with([
    ['100001234', '1'],
    ['400-001234', '4'],
    ['500-00123-4', '5'],
    ['0-00-00123-4', '0'],
]);

it('keeps the Dominican RNC generator scope and rejects cédula width', function (): void {
    expect(Rnc::fake(seed: 42)->getHolderTypeCode())->toBe('1')
        ->and(Rnc::check('10000000001'))->toBe(GenericInvalidReason::InvalidLength);
});
