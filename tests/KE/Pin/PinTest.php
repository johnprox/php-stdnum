<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\KE\Pin;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('checks the Kenyan taxpayer PIN against independent authority examples and synthetic boundaries', function (): void {
    expect(class_exists(Pin::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/ke-pin.json');
    expect($rows)->toHaveCount(49);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Pin::check($row['input']))->toBe($reason)
            ->and(Pin::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Pin::corroboration())->toBe([])
        ->and(method_exists(Pin::class, 'fake'))->toBeTrue();
});

it('preserves the Kenyan taxpayer PIN canonical digits and protects every disclosure surface', function (): void {
    expect(class_exists(Pin::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Pin::class, 'P000000000Z', 'P000000000Z', 'P0000000009', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $value = Pin::parse('P000000000Z');
    expect(array_values((array) $value))->toHaveCount(1)
        ->and(array_values((array) $value)[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads the KRA holder code independently of the unverified last letter', function (): void {
    // Kenya jurisdiction submission §II.
    expect(Pin::parse('A000000024X')->getHolderTypeCode())->toBe('A')
        ->and(Pin::parse('P000000024X')->getHolderTypeCode())->toBe('P')
        ->and(Pin::parse('P000000024A')->getHolderTypeCode())->toBe('P');
});
