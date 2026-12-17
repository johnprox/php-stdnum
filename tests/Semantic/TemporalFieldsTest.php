<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CN\Ric;
use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\GenericInvalidReason;
use Stdnum\KR\Rrn;
use Stdnum\MX\Curp;
use Stdnum\Semantic\EncodedSex;
use Stdnum\TW\TaxCode;

it('reads the GB 11643 full date and sequence parity only on the current spelling', function (): void {
    // Synthetic bodies. Solve the Annex B sum of digits times powers of two
    // for remainder one. Suffix 042 gives control 4, suffix 013 gives 7.
    $current = Ric::parse('440524200002290424', now: new DateTimeImmutable('2000-02-29T00:01+14:00'));
    $historical = Ric::parse('440524000229042');
    $early = Ric::parse('000000000101010137');
    expect($current->getBirthDate()->format('c'))->toBe('2000-02-29T00:00:00+00:00')
        ->and($current)->toBeInstanceOf(EncodesBirthDate::class)
        ->and($current)->toBeInstanceOf(EncodesSex::class)
        ->and($current->getDateCode())->toBe('20000229')
        ->and($current->getAddressCode())->toBe('440524')
        ->and($current->getSex())->toBe(EncodedSex::Female)
        ->and($early->getBirthDate()->format('Y-m-d'))->toBe('0001-01-01')
        ->and($early->getSex())->toBe(EncodedSex::Male)
        ->and($historical->getBirthDate())->toBeNull()
        ->and($historical->getSex())->toBeNull()
        ->and($historical->getDateCode())->toBe('000229')
        ->and($historical->getAddressCode())->toBe('440524')
        ->and(Ric::check('440524200002290423'))->toBe(GenericInvalidReason::InvalidChecksum);
});

it('reads all six Korean citizen markers independently of the random suffix', function (): void {
    // Gangwon 2024 manual pp. 191–192, with synthetic suffixes of opposite parity.
    foreach (['9' => 1804, '0' => 1804, '1' => 1904, '2' => 1904, '3' => 2004, '4' => 2004] as $marker => $year) {
        $rrn = Rrn::parse('040229-'.$marker.'000000');
        $sex = in_array($marker, [9, 1, 3], true) ? "Male" : "Female";
        expect($rrn->getBirthDate()->format('c'))->toBe($year.'-02-29T00:00:00+00:00')
            ->and($rrn->getSex()->name)->toBe($sex)
            ->and(Rrn::parse('040229'.$marker.'999999')->getSex()->name)->toBe($sex);
    }
    expect(Rrn::check('0002291000000'))->toBe(GenericInvalidReason::InvalidDate)
        ->and(Rrn::check('0002295000000'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(method_exists(Rrn::class, 'fake'))->toBeFalse();
});

it('preserves the Ministry of Finance tax code precision even across restoration', function (): void {
    // Synthetic § II.3 cases share a suffix. Only the longer spelling encodes the century.
    $short = TaxCode::parse('9000229');
    $long = TaxCode::parse('24000229zz', new DateTimeImmutable('2400-02-29T00:01+14:00'));
    $payload = serialize($long);
    expect($short->getDateCode())->toBe('000229')
        ->and($short->getBirthDate())->toBeNull()
        ->and(TaxCode::fake(seed: 1)->getBirthDate())->toBeNull()
        ->and($long->getDateCode())->toBe('24000229')
        ->and($long->getBirthDate()->format('c'))->toBe('2400-02-29T00:00:00+00:00')
        ->and(unserialize($payload)->getBirthDate())->toEqual($long->getBirthDate())
        ->and(serialize($long))->toBe($payload)
        ->and(json_encode($long))->toBe('"24000229ZZ"')
        ->and($long->__debugInfo())->toBe([])
        ->and(TaxCode::check('19000229ZZ'))->toBe(GenericInvalidReason::InvalidDate);
});

it('preserves all three CURP sex markers, place and period without inventing a century', function (): void {
    // RENAPO Tercero positions 5–13,17. Synthetic components with an opaque final digit.
    $older = Curp::parse('VERL840229MDFLCN00');
    $modern = Curp::parse('VERL000229HNELCNA0');
    $x = Curp::parse('VERL000229XASLCNZ0');
    expect($older->getDateCode())->toBe('840229')
        ->and($older->usesPre2000Band())->toBeTrue()
        ->and($older->getBirthplaceCode())->toBe('DF')
        ->and($older->getSexCode())->toBe('M')
        ->and($older->getSex())->toBe(EncodedSex::Female)
        ->and($modern->usesPre2000Band())->toBeFalse()
        ->and($modern->getBirthplaceCode())->toBe('NE')
        ->and($modern->getSexCode())->toBe('H')
        ->and($modern->getSex())->toBe(EncodedSex::Male)
        ->and($x->getSexCode())->toBe('X')
        ->and($x->getSex())->toBeNull()
        ->and($x->usesPre2000Band())->toBeFalse()
        ->and($x)->not->toBeInstanceOf(EncodesBirthDate::class)
        ->and(Curp::fake(seed: 1)->getSex())->toBe(EncodedSex::Female)
        ->and(Curp::check('VERL000229XZZLCNZ0'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('keeps complete leap days at UTC midnight when read in another process timezone', function (): void {
    // GB 11643 full spelling, Gangwon marker 3 and the full tax code layout.
    $at = new DateTimeImmutable('2000-02-29 00:01 +14:00');
    $values = [Ric::parse('440524200002290424', $at), Rrn::parse('0002293000000', $at), TaxCode::parse('20000229zz', $at)];
    $zone = date_default_timezone_get();
    try {
        date_default_timezone_set('America/Los_Angeles');
        foreach ($values as $value) {
            expect($value->getBirthDate()->format('c'))->toBe('2000-02-29T00:00:00+00:00');
        }
    } finally {
        date_default_timezone_set($zone);
    }
});
