<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\ES\ReferenciaCatastral;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('applies the source-qualified ES ReferenciaCatastral representations and boundaries', function (): void {
    expect(class_exists(ReferenciaCatastral::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/es-referencia-catastral.json');
    expect($rows)->toHaveCount(40);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        expect(ReferenciaCatastral::check($row['input']))->toBe($reason)
            ->and(ReferenciaCatastral::isValid($row['input']))->toBe($row['valid']);
        if ($row['valid']) {
            expect(ReferenciaCatastral::parse($row['input'])->compact())->toBe(str_replace([' ', 'ñ'], ['', 'Ñ'], strtoupper($row['input'])));
        }
    }
    expect(ReferenciaCatastral::corroboration())->toBe([])
        ->and(method_exists(ReferenciaCatastral::class, 'fake'))->toBeTrue();
});

it('preserves canonical ES ReferenciaCatastral text and masks every implicit disclosure surface', function (): void {
    expect(class_exists(ReferenciaCatastral::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(ReferenciaCatastral::class, '0000000AB0000Z0000WX', '0000000 ab0000z 0000 wx', '0000000AB0000Z0000W3', GenericInvalidReason::InvalidComponent)))->toBeNull();
    $properties = array_values((array) ReferenciaCatastral::parse('0000000AB0000Z0000WX'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads DGC parcel, property and both control characters regardless of presentation', function (string $input, string $parcel, string $property, string $controls): void {
    // DGC LDC type rc permits positional hyphens and multibyte control characters.
    $ref = ReferenciaCatastral::parse($input);
    expect($ref->getParcelReference())->toBe($parcel)
        ->and($ref->getPropertyCode())->toBe($property)
        ->and($ref->getControlCharacters())->toBe($controls)
        ->and($ref->jsonSerialize())->toBe($parcel.$property.$controls);
})->with([
    ['12a4567 b-9cd0e 0003 ñ-', '12A4567B-9CD0E', '0003', 'Ñ-'],
    ['01 023 z 045 00678 0912 Ññ', '01023Z04500678', '0912', 'ÑÑ'],
    ['01A4567890BCDE1234--', '01A4567890BCDE', '1234', '--'],
]);
