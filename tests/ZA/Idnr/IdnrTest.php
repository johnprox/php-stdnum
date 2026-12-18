<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\Corroboration;
use Stdnum\GenericInvalidReason as Reason;
use Stdnum\InputRejection;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Tests\CompanyTaxIdentifiers\Disclosure;
use Stdnum\Tests\CompanyTaxIdentifiers\Outcome;
use Stdnum\ZA\Idnr;

beforeEach(function (): void {
    expect(class_exists(Idnr::class))->toBeTrue();
});

it('checks the SARS national ID worked example, its grouped spelling and independent mod-ten vectors', function (): void {
    // SARS MSC Appendix L, p. 149. The remaining numbers are arithmetic constructions
    // from its worked column formula, including doubling exactly five and a year-00 leap day.
    foreach (['800101 5009 087', '0002290000195', '0402294999105', '9912315000171', '0402290000007', '0505055505059', '0402290000130'] as $input) {
        expect(Idnr::check($input))->toBeNull()
            ->and(Outcome::of(fn () => Idnr::parse($input)->compact()))->toBe(str_replace(' ', '', $input));
    }
    expect(Idnr::corroboration())->toBe([Corroboration::Checksum])
        ->and(method_exists(Idnr::class, 'fake'))->toBeTrue();
});

it('distinguishes impossible dates, citizenship codes and incorrect national ID check digits', function (): void {
    foreach (['0402300000005', '0102290000003', '9913320000180', '0000000000000'] as $input) {
        expect(Idnr::check($input))->toBe(Reason::InvalidDate);
    }
    foreach (range(2, 9) as $code) {
        expect(Idnr::check('0002290000'.$code.'03'))->toBe(Reason::InvalidComponent);
    }
    foreach (str_split('012345689') as $digit) {
        expect(Idnr::check('800101500908'.$digit))->toBe(Reason::InvalidChecksum);
    }
    expect(Idnr::check('0505055505050'))->toBe(Reason::InvalidChecksum);
});

it('bounds national ID separators and protects explicit disclosure', function (): void {
    foreach (['', '800101-5009-087', '80010 15009 087', '800101 500 9087', '800101 5009 87', '800101 5009 0087', '800101  5009 087', '800101500908X', "8001015009087\n", '８００１０１５００９０８７'] as $bad) {
        expect(Idnr::check($bad))->toBe(Reason::InvalidFormat);
    }
    foreach (['800101500908', '80010150090870', str_repeat('0', 128)] as $bad) {
        expect(Idnr::check($bad))->toBe(Reason::InvalidLength);
    }
    expect(Idnr::check(str_repeat('!', 129)))->toBe(InputRejection::TooLarge);
    expect(Outcome::of(fn () => Disclosure::verify(Idnr::class, '8001015009087', '800101 5009 087', '8001015009086', Reason::InvalidChecksum)))->toBeNull();
});

it('distinguishes a non-leap 02 year from the leap-year suffix 20 before accepting the SARS control', function (): void {
    // The Appendix L control is correct. February 29 cannot occur in a year ending in 02.
    expect(Idnr::check('0202292468081'))->toBe(Reason::InvalidDate);
});

it('narrows only the second ZA draw to the selected SARS sex band', function (): void {
    // Synthetic first ten days of the domain. Mulberry32 second words 0 and
    // 4294635405 pick the first and last of 5,000 positions in either band.
    // Appendix L p. 149 odd and doubled-even digit sums are (0,14), (5,14),
    // (13,31) and (18,31). The control complements each total modulo ten.
    $at = new DateTimeImmutable('1800-01-10 00:01 +14:00');
    foreach ([
        [-3663131626, '000107', '0000086', '5000081'],
        [27233, '000102', '4999086', '9999081'],
        [42, '000107', '2241084', '7241089'],
    ] as [$seed, $date, $female, $male]) {
        foreach ([[EncodedSex::Female, $female], [EncodedSex::Male, $male]] as [$sex, $tail]) {
            $number = Idnr::fake(seed: $seed, now: $at, sex: $sex);
            expect($number->encodedSex())->toBe($sex)
                ->and($number->compact())->toBe($date.$tail)
                ->and($number->__debugInfo())->toBe([])
                ->and(unserialize(serialize($number))->encodedSex())->toBe($sex);
        }
    }

    // Without a selection the second word for seed 42 draws 4482 over the full range.
    expect(Idnr::fake(42, $at)->compact())->toBe('0001074482082')
        ->and(Idnr::fake(42, $at, sex: null)->compact())->toBe('0001074482082');
});

it('retains the full sequence range on the first eligible civil day without a sex constraint', function (): void {
    // Same second words as the band tests, now selecting 0000 and 9999.
    // The full-domain Luhn sums before the check digit are 11 and 47.
    $at = new DateTimeImmutable('1800-01-01 00:01 +14:00');
    expect(Outcome::of(fn () => Idnr::fake(seed: -3663131626, now: $at)->compact()))->toBe('0001010000089')
        ->and(Outcome::of(fn () => Idnr::fake(seed: 27233, now: $at)->compact()))->toBe('0001019999083');
});
