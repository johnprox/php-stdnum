<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CZ\Vat;
use Stdnum\SE\Personnummer;
use Stdnum\SE\Samordningsnummer;

it('uses the first word for sex before the optional date draw', function (int $seed, bool $female): void {
    // Independent uint32 words. Each pair falls on opposite sides of 2^31.
    // 42 gives 2581720956 then 1925393290. 8 gives 671282643 then 2685180315.
    $at = new DateTimeImmutable('2026-03-14');
    foreach ([null, new DateTimeImmutable('1990-02-01')] as $date) {
        $vat = Vat::fake(birthDate: $date, seed: $seed, now: $at);
        expect((int) substr($vat->value(), 2, 2) > 50)->toBe($female);
        foreach ([Personnummer::class, Samordningsnummer::class] as $class) {
            $id = $class::fake(birthDate: $date, seed: $seed, now: $at);
            expect((int) $id->value()[10] % 2 === 0)->toBe($female);
        }
    }
})->with([[42, true], [8, false]]);
