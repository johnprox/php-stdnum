<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;
use Stdnum\TN\Mf;

it('validates the qualified Mf field and its boundaries', function (): void {
    expect(class_exists(Mf::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/tn-mf.json');
    expect($rows)->toHaveCount(142);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Outcome::of(fn () => Mf::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Mf::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Mf::tryParse($row['input']) !== null))->toBe($row['valid']);
    }
    expect(Mf::corroboration())->toBe([])
        ->and(method_exists(Mf::class, 'fake'))->toBeTrue();
});

it('preserves the Mf field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Mf::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Mf::class, '0000042JAE042', '42/j/A/e/042', '0000042J//A/E/042', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Mf::parse('0000042JAE042'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('keeps registration and supplier fields distinct while expanding abbreviated bodies', function (): void {
    expect(class_exists(Mf::class))->toBeTrue();
    foreach (['42l' => '0000042L', '42lAm000' => '0000042LAM000', '42/l/a/m/007' => '0000042LAM007'] as $input => $canonical) {
        expect(Outcome::of(fn () => Mf::parse($input)->compact()))->toBe($canonical);
    }
});

it('preserves every full supplier MF field and zero-padded establishment', function (string $input, string $establishment): void {
    // Finance Ministry purchase-order specification p. 8. Separate X1, X2 and X3.
    $supplier = Mf::parse($input);
    expect($supplier->getRegistrationNumber())->toBe('0000037')
        ->and($supplier->getFiscalKey())->toBe('B')
        ->and($supplier->getVatCode())->toBe('C')
        ->and($supplier->getCategoryCode())->toBe('D')
        ->and($supplier->getEstablishmentNumber())->toBe($establishment)
        ->and($supplier->compact())->toBe('0000037BCD'.$establishment);
})->with([
    ['37/b/c/d/000', '000'],
    ['0000037 B c D 021', '021'],
    ['37BcD012', '012'],
]);

it('does not fill supplier fields from the Tunisian banking registration core', function (): void {
    // 2023 initial account-file specification, seven digits plus fiscal key.
    $core = Mf::parse('37b');
    expect($core->getRegistrationNumber())->toBe('0000037')
        ->and($core->getFiscalKey())->toBe('B')
        ->and($core->getVatCode())->toBeNull()
        ->and($core->getCategoryCode())->toBeNull()
        ->and($core->getEstablishmentNumber())->toBeNull()
        ->and(Mf::fake(seed: 42)->getEstablishmentNumber())->toBeNull()
        ->and(Mf::check('0000037BD021'))->toBe(GenericInvalidReason::InvalidFormat);
});
