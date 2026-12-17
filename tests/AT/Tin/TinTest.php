<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AT\Tin;
use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Tin field and its boundaries', function (): void {
    expect(class_exists(Tin::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/at-tin.json');
    expect($rows)->toHaveCount(115);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? str_replace([' ', '-', '/'], '', $row['input']) : null;
        expect(Outcome::of(fn () => Tin::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Tin::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Tin::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Tin::corroboration())->toBe([Corroboration::Checksum])
        ->and(method_exists(Tin::class, 'fake'))->toBeTrue();
});

it('preserves the Tin field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Tin::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Tin::class, '269135729', '26-913/5729', '269135720', GenericInvalidReason::InvalidChecksum)))->toBeNull();
    $properties = array_values((array) Tin::parse('269135729'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads PSA office, serial and control across Steuernummer spellings', function (string $input, string $office, string $serial, string $control): void {
    // PSA EBICS §3.1 worked example, synthetic 01 and zero boundaries.
    $tin = Tin::parse($input);
    expect($tin->getTaxOfficeCode())->toBe($office)
        ->and($tin->getSerialNumber())->toBe($serial)
        ->and($tin->getCheckDigit())->toBe($control)
        ->and($tin->jsonSerialize())->toBe($office.$serial.$control);
})->with([
    ['26-913/5729', '26', '913572', '9'],
    ['01 000/0230', '01', '000023', '0'],
    ['000000000', '00', '000000', '0'],
]);
