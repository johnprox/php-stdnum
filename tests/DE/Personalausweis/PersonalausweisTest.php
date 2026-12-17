<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\DE\Personalausweis;
use Stdnum\GenericInvalidReason;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

it('validates the qualified Personalausweis field and its boundaries', function (): void {
    expect(class_exists(Personalausweis::class))->toBeTrue();
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/de-personalausweis.json');
    expect($rows)->toHaveCount(109);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : GenericInvalidReason::from($row['reason']);
        $expected = $row['valid'] ? $row['input'] : null;
        expect(Outcome::of(fn () => Personalausweis::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Personalausweis::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Personalausweis::tryParse($row['input'])?->compact()))->toBe($expected);
    }
    expect(Personalausweis::corroboration())->toBe([])
        ->and(method_exists(Personalausweis::class, 'fake'))->toBeTrue();
});

it('preserves the Personalausweis field under explicit disclosure and redacts diagnostic surfaces', function (): void {
    expect(class_exists(Personalausweis::class))->toBeTrue();
    expect(Outcome::of(fn () => Disclosure::verify(Personalausweis::class, 'L7C4MN2RX', 'L7C4MN2RX', 'L7C4MO2RX', GenericInvalidReason::InvalidFormat)))->toBeNull();
    $properties = array_values((array) Personalausweis::parse('L7C4MN2RX'));
    expect($properties)->toHaveCount(1)->and($properties[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reads the ordinary card authority code only on nine-position German serials', function (string $input, ?string $authority): void {
    // PAuswG §2(8) and the historical Saxony-Anhalt four-position rule.
    $card = Personalausweis::parse($input);
    expect($card->getIssuingAuthorityCode())->toBe($authority)
        ->and($card->jsonSerialize())->toBe($input);
})->with([
    ['001234567', '0012'],
    ['L09CJ5678', 'L09C'],
    ['XYCFGHJKL', 'XYCF'],
    ['L0000001', null],
    ['A1234567', null],
]);
