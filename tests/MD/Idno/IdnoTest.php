<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\MD\Idno;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Idno field and its boundaries', function (): void {
    expect(class_exists(Idno::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/md-idno.json');
    expect($rows)->toHaveCount(45);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? $row['input'] : null;
        expect(Outcome::of(fn () => Idno::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Idno::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Idno::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Idno::corroboration())->toBe([])
        ->and(method_exists(Idno::class, 'fake'))->toBeTrue();
});

it('preserves the Idno field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Idno::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Idno::class, '1012001123456', '1012001123456', '0012001123456', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) Idno::parse('1012001123456'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('retains the Moldovan IDNO allocation-year suffix and annual office sequence', function (): void {
    // State Tax Service, §II, synthetic 1 / 007 / 012 / 00045 / 6.
    $unit = Idno::parse('1007012000456');
    expect($unit->getAllocationYearDigits())->toBe('007')
        ->and($unit->getRegistrationOfficeCode())->toBe('012')
        ->and($unit->getSequenceNumber())->toBe('00045')
        ->and(Idno::parse('1999000000000')->getAllocationYearDigits())->toBe('999')
        ->and(Idno::check('2007012000456'))->toBe(GenericInvalidReason::InvalidComponent);
    $generated = Idno::fake(seed: 42);
    expect($generated->getAllocationYearDigits())->toBe('012')
        ->and($generated->getRegistrationOfficeCode())->toBe('001');
});
