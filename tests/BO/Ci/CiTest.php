<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\BO\Ci;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Ci field and its boundaries', function (): void {
    expect(class_exists(Ci::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/bo-ci.json');
    expect($rows)->toHaveCount(28);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? $row['input'] : null;
        expect(Outcome::of(fn () => Ci::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Ci::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Ci::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Ci::corroboration())->toBe([])
        ->and(method_exists(Ci::class, 'fake'))->toBeTrue();
});

it('preserves the Ci field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Ci::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Ci::class, '0000042-1B', '0000042-1B', '0000042-1B LP', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Ci::parse('0000042-1B'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('separates the Bolivian CI root and optional two-character complement', function (string $input, string $root, ?string $complement): void {
    // DS 4861 arts. 2–3, SIGEP and ASFI bulletin 29. No departmental extension.
    $number = Ci::parse($input);
    expect($number->getRoot())->toBe($root)
        ->and($number->getComplement())->toBe($complement)
        ->and($number->compact())->toBe($input);
})->with([
    ['00001', '00001', null],
    ['00001-0Z', '00001', '0Z'],
    ['1-AA', '1', 'AA'],
    ['12345678-00', '12345678', '00'],
]);

it('keeps the Bolivian CI generator root-only and refuses a misplaced extension', function (): void {
    expect(Ci::fake(seed: 42)->getComplement())->toBeNull()
        ->and(Ci::check('00001-0Z-LP'))->toBe(GenericInvalidReason::InvalidFormat);
});
