<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AR\Cuit;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

beforeEach(function (): void {
    expect(class_exists(Cuit::class))->toBeTrue();
});

it('checks source-qualified Cuit examples, boundaries and malformed representations', function (): void {
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/ar-cuit.json');
    expect($rows)->toHaveCount(13);
    foreach ($rows as $row) {
        expect(Cuit::isValid($row['input']))->toBe($row['valid'])
            ->and(Cuit::check($row['input']) === null)->toBe($row['valid']);
    }
    expect(Cuit::check('3016000001'))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Cuit::check(str_repeat('0', 128)))->toBe(GenericInvalidReason::InvalidLength)
        ->and(Cuit::corroboration())->toBe([])
        ->and(method_exists(Cuit::class, 'fake'))->toBeTrue();
});

it('keeps Cuit values private across parsing, rendering, errors and storage', function (): void {
    Disclosure::verify(Cuit::class, '30160000011', '30-16000001-1', '30-1600000X-1', GenericInvalidReason::InvalidFormat);
    $object = Cuit::parse('30160000011');
    expect(array_values((array) $object))->toHaveCount(1)
        ->and(array_values((array) $object)[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('retains the three CUIT fields without classifying the identification component', function (): void {
    // Argentina TIN submission §II. Synthetic 2+8+1, including an unlisted prefix.
    $number = Cuit::parse('27-00001234-5');
    expect($number->getTypeCode())->toBe('27')
        ->and($number->getIdentificationComponent())->toBe('00001234')
        ->and($number->getCheckDigit())->toBe('5')
        ->and(Cuit::parse('00000000001')->getTypeCode())->toBe('00')
        ->and(Cuit::fake(seed: 42)->getTypeCode())->toBe('30')
        ->and(Cuit::check('27-0000123-5'))->toBe(GenericInvalidReason::InvalidFormat);
});
