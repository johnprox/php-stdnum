<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\FJ\Tin;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the FJ TIN field and its boundaries', function (): void {
    expect(class_exists(Tin::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/fj-tin.json');
    expect($rows)->toHaveCount(79);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? str_replace('-', '', $row['input']) : null;
        expect(Outcome::of(fn () => Tin::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Tin::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Tin::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Tin::corroboration())->toBe([])
        ->and(method_exists(Tin::class, 'fake'))->toBeTrue();
});

it('preserves the FJ TIN field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Tin::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Tin::class, '010000042', '01-00000-4-2', '01-0000-04-2', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Tin::parse('010000042'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('distinguishes the FRCS registration systems independently of prefix alone', function (string $input, string $prefix, bool $tpos): void {
    // FRCS 2025 registration table and the older invoice example using prefix 29.
    $tin = Tin::parse($input);
    expect($tin->getRegistrationPrefix())->toBe($prefix)
        ->and($tin->usesTposFormat())->toBe($tpos);
})->with([
    ['01-00002-3-4', '01', false],
    ['900000123', '90', false],
    ['29-00000-0-5', '29', false],
    ['2900000005', '29', true],
]);
