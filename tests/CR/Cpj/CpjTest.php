<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CR\Cpj;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Cpj field and its boundaries', function (): void {
    expect(class_exists(Cpj::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/cr-cpj.json');
    expect($rows)->toHaveCount(77);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? str_replace('-', '', $row['input']) : null;
        expect(Outcome::of(fn () => Cpj::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Cpj::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Cpj::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Cpj::corroboration())->toBe([])
        ->and(method_exists(Cpj::class, 'fake'))->toBeTrue();
});

it('preserves the Cpj field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Cpj::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Cpj::class, '3101A00001', '3-101-A00001', '31-01-A00001', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Cpj::parse('3-101-A00001'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('preserves the two CPJ header codes and only an unambiguous consecutive', function (string $input, string $type, string $class, ?string $serial): void {
    $record = Cpj::parse($input);
    expect($record->getTypeCode())->toBe($type)
        ->and($record->getClassCode())->toBe($class)
        ->and($record->getSerialNumber())->toBe($serial)
        ->and($record->value())->toBe(str_replace('-', '', $input));
})->with([
    // Synthetic widths under 44648-MJP art. 137 and 34691-J art. 3.
    ['3-002-0aB001', '3', '002', '0aB001'],
    ['2100000012', '2', '100', '000012'],
    ['3-101-0000123', '3', '101', '0000123'],
    ['400000001234', '4', '000', '00001234'],
    // A 3-series 12-digit number also fits the 15126-H-PLAN art. 3 diagram.
    ['3-101-00001234', '3', '101', null],
    ['3101000012345', '3', '101', '000012345'],
]);

it('retains the Costa Rican numeric generator profile and refuses longer mixed serials', function (): void {
    $record = Cpj::fake(seed: 42);
    expect($record->getTypeCode())->toBe('3')
        ->and($record->getClassCode())->toBe('101')
        ->and($record->getSerialNumber())->toHaveLength(6)
        ->and(Cpj::check('3-101-a000001'))->toBe(GenericInvalidReason::InvalidLength);
});
