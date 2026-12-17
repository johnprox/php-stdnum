<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AM\Tin;
use Stdnum\AT\Firmenbuchnummer;
use Stdnum\BE\Eid;

it('preserves all seven serial digits and reads the supplied Armenian TIN control', function (): void {
    // Article 287(4) separates 7 + 1 and delegates the equation.
    foreach (['0', '8'] as $digit) {
        $id = Tin::parse('0012490'.$digit);
        expect($id->getSerialNumber())->toBe('0012490')
            ->and($id->getCheckDigit())->toBe($digit);
    }
});

it('reads the canonical Austrian register serial separately from the verified letter', function (): void {
    // Federal ZG table, 17 mod 17 = 0 (a), 16 mod 17 = 16 (z).
    $id = Firmenbuchnummer::parse('FN 000017-A');
    expect($id->getSerialNumber())->toBe('17')
        ->and($id->getControlLetter())->toBe('a')
        ->and(Firmenbuchnummer::parse('16z')->getControlLetter())->toBe('z')
        ->and(Firmenbuchnummer::tryParse('17z'))->toBeNull();
});

it('keeps the Belgian eID production field and supplied pair independent of control arithmetic', function (): void {
    // IT195 59x and INAMI field 16.
    foreach (['590', '595', '599'] as $series) {
        $id = Eid::parse($series.'-0012300-04');
        expect($id->getSeriesCode())->toBe($series)
            ->and($id->getCheckDigits())->toBe('04')
            ->and($id->compact())->toBe($series.'001230004');
    }
});
