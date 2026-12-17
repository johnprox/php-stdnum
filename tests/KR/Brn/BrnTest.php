<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason;
use Stdnum\KR\Brn;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;

it('recognizes sourced Korean business registration number representations and retains canonical text', function (): void {
    foreach (['1018100016', '1018100020', '9998199992', '1028301443'] as $value) {
        expect(Brn::check($value))->toBeNull()->and(Outcome::of(fn () => Brn::parse($value)->value()))->toBe($value);
    }
    expect(Brn::corroboration())->toBe([Corroboration::Checksum]);
});

it('distinguishes Korean business registration number grammar, width and qualified component failures', function (): void {
    foreach (['', '1018-1-00016', '10181-00016', '101-8100016', '１０１８１０００１６', '101-81-0001A', ' 1018100016'] as $value) {
        expect(Brn::check($value))->toBe(GenericInvalidReason::InvalidFormat);
    }
    foreach (['101810001', '10181000160'] as $value) {
        expect(Brn::check($value))->toBe(GenericInvalidReason::InvalidLength);
    }
    foreach (['1018100017', '101-81-00015', '3241243222'] as $value) {
        expect(Brn::check($value))->toBe(GenericInvalidReason::InvalidChecksum);
    }
});

it('protects all native Korean business registration number disclosure surfaces', function (): void {
    expect(Outcome::of(fn () => Disclosure::verify(Brn::class, '1018100016', '101-81-00016', '1018100017', GenericInvalidReason::InvalidChecksum)))->toBeNull();
});

it('reproduces independent Korean business registration number corporate-only generator anchors', function (): void {
    foreach ([0 => '1018126656', 1 => '1018162711', 42 => '1018160111', -1 => '1018189646', 14056 => '1018100016', 1951 => '1018199993', 13168 => '1018100020'] as $seed => $canonical) {
        expect(Outcome::of(fn () => Brn::fake(seed: $seed)->compact()))->toBe($canonical)
            ->and(Outcome::of(fn () => Brn::fake(seed: $seed, now: new DateTimeImmutable('1888-08-08'))->value()))->toBe($canonical);
    }
    mt_srand(101);
    $seed = mt_rand(0, 0x7FFFFFFF);
    $next = mt_rand();
    mt_srand(101);
    $random = Outcome::of(fn () => Brn::fake()->value());
    expect($random)->toBeString()->toBe(Outcome::of(fn () => Brn::fake(seed: $seed)->value()))->and(mt_rand())->toBe($next);
});

it('reads the NTS category and sequence independently of the Korean BRN prefix', function (): void {
    // NTS assignment FAQ items 2–3. Synthetic eGovFrame weighted sums 29 and 64.
    $synthetic = Brn::parse('001-02-00031');
    $ordinary = Brn::parse('4238100236');
    expect($synthetic->getCategoryCode())->toBe('02')
        ->and($synthetic->getSerialNumber())->toBe('0003')
        ->and($ordinary->getCategoryCode())->toBe('81')
        ->and($ordinary->getSerialNumber())->toBe('0023')
        ->and(Brn::fake(seed: 42)->getCategoryCode())->toBe('81')
        ->and(Brn::check('001-02-00032'))->toBe(GenericInvalidReason::InvalidChecksum);
});
