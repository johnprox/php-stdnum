<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GenericInvalidReason as Reason;
use Stdnum\HK\Brn;
use Stdnum\InputRejection;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\Tests\Oracle\FixtureCorpusRunner;

beforeEach(function (): void {
    expect(class_exists(Brn::class))->toBeTrue();
});

it('checks the issuing authority representation and independent lexical boundaries', function (): void {
    $rows = (new FixtureCorpusRunner())->load(__DIR__.'/../../Oracle/fixtures/hk-brn.json');
    expect($rows)->toHaveCount(44);
    foreach ($rows as $row) {
        $reason = $row['reason'] === null ? null : Reason::from($row['reason']);
        expect(Outcome::of(fn () => Brn::check($row['input'])))->toBe($reason)
            ->and(Outcome::of(fn () => Brn::isValid($row['input'])))->toBe($row['valid'])
            ->and(Outcome::of(fn () => Brn::tryParse($row['input'])?->compact()))->toBe($row['valid'] ? $row['input'] : null);
    }
    expect(Brn::check(str_repeat('9', 129)))->toBe(InputRejection::TooLarge)
        ->and(Brn::corroboration())->toBe([]);
});

it('returns canonical text, masks on request, hides debug output and retains the redacted typed reason', function (): void {
    expect(Outcome::of(fn () => Disclosure::verify(Brn::class, 'C0012345', 'C0012345', 'C0012F45', Reason::InvalidFormat)))->toBeNull();
    $fields = array_values((array) Brn::parse('C0012345'));
    expect($fields)->toHaveCount(1)->and($fields[0])->toBeInstanceOf(SensitiveParameterValue::class);
});

it('reproduces independent first-draw anchors within the published formation domain', function (): void {
    $anchors = [
        42 => 'C0012345',
        -1 => 'F0001234',
        0 => '99999995',
        2 => 'F0001234',
    ];
    foreach ($anchors as $seed => $expected) {
        expect(Outcome::of(fn () => Brn::fake(seed: $seed)->value()))->toBe($expected)
            ->and(Outcome::of(fn () => Brn::fake(seed: $seed, now: new DateTimeImmutable('1900-01-01'))->compact()))->toBe($expected);
    }
    mt_srand(121);
    $seed = mt_rand(0, 0x7FFFFFFF);
    $next = mt_rand();
    mt_srand(121);
    expect(Outcome::of(fn () => Brn::fake()->value()))->toBe(Outcome::of(fn () => Brn::fake(seed: $seed)->value()))
        ->and(mt_rand())->toBe($next);
});

it('reads the complete converted UBI prefix without undoing Registry zero padding', function (string $input, ?string $prefix, string $digits): void {
    // Companies Registry conversion note covers more than one register.
    $brn = Brn::parse($input);
    expect($brn->getConversionPrefix())->toBe($prefix)
        ->and($brn->getRegistrationDigits())->toBe($digits)
        ->and($brn->jsonSerialize())->toBe($prefix.$digits);
})->with([
    ['00012345', null, '00012345'],
    ['C0012345', 'C', '0012345'],
    ['MF000003', 'MF', '000003'],
    ['ABCDEFG0', 'ABCDEFG', '0'],
]);
