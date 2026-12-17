<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\EC\Ruc;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified Ruc representations and boundaries', function (): void {
    expect(class_exists(Ruc::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/ec-ruc.json');
    expect($rows)->toHaveCount(66);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Ruc::check($row['input']))->toBe($reason)
            ->and(Ruc::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Ruc::corroboration())->toBe([])
        ->and(method_exists(Ruc::class, 'fake'))->toBeTrue();
});

it('preserves canonical Ruc text and masks every implicit disclosure surface', function (): void {
    expect(class_exists(Ruc::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Ruc::class, '0090000000001', '0090000000001', '0090000000002', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) Ruc::parse('0090000000001'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('keeps the Ecuadorian RUC registration prefix across class and allocation profiles', function (): void {
    // Executive Decree 2167 art. 3. Vary the third position and the putative control.
    expect(Ruc::parse('0190123456001')->getRegistrationPrefix())->toBe('01')
        ->and(Ruc::parse('0260123450001')->getRegistrationPrefix())->toBe('02')
        ->and(Ruc::parse('3010123456001')->getRegistrationPrefix())->toBe('30')
        ->and(Ruc::parse('9900000000001')->getRegistrationPrefix())->toBe('99')
        ->and(Ruc::fake(seed: 42)->getRegistrationPrefix())->toBe('17')
        ->and(Ruc::check('0190123456002'))->toBe(GenericInvalidReason::InvalidComponent);
});
