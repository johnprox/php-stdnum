<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AR\Dni;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified Dni representations and boundaries', function (): void {
    expect(class_exists(Dni::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/ar-dni.json');
    expect($rows)->toHaveCount(97);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(Dni::check($row['input']))->toBe($reason)
            ->and(Dni::isValid($row['input']))->toBe($row['valid']);
    }
    expect(Dni::corroboration())->toBe([])
        ->and(method_exists(Dni::class, 'fake'))->toBeTrue();
});

it('preserves canonical Dni text and masks every implicit disclosure surface', function (): void {
    expect(class_exists(Dni::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Dni::class, 'F1000007', 'F1.000.007', '60.000.000', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) Dni::parse('F1000007'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('admits the last seven-digit prefixed DNI and rejects the next number', function (): void {
    expect(Dni::check('F9.999.999'))->toBeNull()
        ->and(Dni::check('F10.000.000'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('separates the retained matrícula prefix without assigning one to a bare DNI', function (string $input, ?string $marker, string $digits): void {
    // RENAPER Disposition 1255/2023 Annex I, field 10. The same serial can have two markers.
    $dni = Dni::parse($input);
    expect($dni->getRegistrationPrefix())->toBe($marker)
        ->and($dni->getRegistrationDigits())->toBe($digits)
        ->and(unserialize(serialize($dni))->getRegistrationPrefix())->toBe($marker)
        ->and($dni->jsonSerialize())->toBe($marker.$digits);
})->with([
    ['F01.000.007', 'F', '01000007'],
    ['M01000007', 'M', '01000007'],
    ['01.000.007', null, '01000007'],
    ['7', null, '7'],
    ['F0', 'F', '0'],
    ['M9.999.999', 'M', '9999999'],
    ['10.000.000', null, '10000000'],
]);
