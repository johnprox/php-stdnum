<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\IN\Tan;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified Tan representations and boundaries', function (): void {
    expect(class_exists(Tan::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/in-tan.json');
    expect($rows)->toHaveCount(55);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Tan::check($row['input']))->toBe($reason)
            ->and(Tan::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Tan::corroboration())->toBe([])
        ->and(method_exists(Tan::class, 'fake'))->toBeTrue();
});

it('preserves canonical Tan text and masks every implicit disclosure surface', function (): void {
    expect(class_exists(Tan::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Tan::class, 'MUMN12345A', 'mumn12345a', 'MUMN12X45A', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Tan::parse('mumn12345a'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('separates the Income Tax Department TAN fields after ASCII case folding', function (): void {
    // Tax Deductor, Meaning of TAN. Use different initial and check letters.
    $account = Tan::parse('qrxk00003z');
    expect($account->getJurisdictionCode())->toBe('QRX')
        ->and($account->getNameInitial())->toBe('K')
        ->and($account->getSerialNumber())->toBe('00003')
        ->and($account->getControlLetter())->toBe('Z')
        ->and(Tan::parse('ABCD99999E')->getSerialNumber())->toBe('99999')
        ->and(Tan::check('QRXK00000Z'))->toBe(GenericInvalidReason::InvalidComponent);
    $generated = Tan::fake(seed: 42);
    expect($generated->getJurisdictionCode())->toBe('MUM')
        ->and($generated->getNameInitial())->toBe('N');
});
