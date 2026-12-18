<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\EE\Isikukood;
use Stdnum\LT\AsmensKodas;
use Stdnum\LV\PersonasKods;
use Stdnum\Semantic\EncodedSex;

// EE regulation §4 and LT RST 1185-91 §§2–2.1 independently give these
// sex/century pairs. Synthetic bodies with positional control sums in
// tests/EE/Isikukood/TestVectors.php, also valid under LT's own weights.
it('reads the six documented Baltic leading digits', function (string $code, string $date, EncodedSex $sex): void {
    foreach ([Isikukood::class, AsmensKodas::class] as $class) {
        $number = $class::parse($code, new DateTimeImmutable('2026-06-15'));
        $stored = serialize($number);
        foreach ([$number, unserialize($stored)] as $copy) {
            expect($copy->encodedBirthDate()->format('Y-m-d H:i:s e'))->toBe($date.' 00:00:00 UTC')
                ->and($copy->encodedSex())->toBe($sex)
                ->and($copy)->toBeInstanceOf(EncodesBirthDate::class)
                ->and($copy)->toBeInstanceOf(EncodesSex::class)
                ->and($copy->encodedSex())->toBeInstanceOf(EncodedSex::class)
                ->and(serialize($copy))->toBe($stored)
                ->and(json_encode($copy))->toBe('"'.$code.'"');
        }
    }
})->with([
    ['10402290010', '1804-02-29', EncodedSex::Male],
    ['28512319993', '1885-12-31', EncodedSex::Female],
    ['30002280015', '1900-02-28', EncodedSex::Male],
    ['49602290015', '1996-02-29', EncodedSex::Female],
    ['50002290013', '2000-02-29', EncodedSex::Male],
    ['62606150011', '2026-06-15', EncodedSex::Female],
]);

it('withholds both fields for the extrapolated Lithuanian bands', function (string $code): void {
    $reference = new DateTimeImmutable('2103-01-01');
    $number = unserialize(serialize(AsmensKodas::parse($code, $reference)));
    expect($number->encodedBirthDate())->toBeNull()
        ->and($number->encodedSex())->toBeNull()
        ->and(Isikukood::tryParse($code, $reference))->toBeNull();
})->with(['70101019235', '80202029240']);

// Latvia, Register of Natural Persons Law, §6(2) and transitional rule 4.
// Synthetic DDMMYY + century + serial, weighted controls with LV's own rule.
it('distinguishes dated Latvian codes from modern or out-of-period readings', function (string $code, bool $legacy, ?string $date): void {
    $number = PersonasKods::parse($code, new DateTimeImmutable('2026-06-15'));
    foreach ([$number, unserialize(serialize($number))] as $copy) {
        expect($copy->usesLegacyLayout())->toBe($legacy)
            ->and($copy->encodedBirthDate()?->format('Y-m-d'))->toBe($date)
            ->and($copy)->toBeInstanceOf(EncodesBirthDate::class);
    }
})->with([
    ['310199-02103', true, '1899-01-31'],
    ['010100-12342', true, '1900-01-01'],
    ['290200-20017', true, '2000-02-29'],
    ['300617-20018', true, '2017-06-30'],
    ['010717-20019', true, null],
    ['320000-00000', false, null],
    ['399999-99999', false, null],
]);
