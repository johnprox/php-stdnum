<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Iso;
use Stdnum\MK\Edb;
use Stdnum\MK\Jmbg;

it('uses the civil number for tax only with explicit North Macedonian citizenship', function (): void {
    // UJP rulebook, art. 2(4). Synthetic 01 January, year 985, area 41 and four opaque positions.
    $civil = new Jmbg('0101985410000');
    $tax = $civil->toEdb(citizenship: Iso::MK);
    expect($tax)->toBeInstanceOf(Edb::class)
        ->and($tax->value())->toBe('0101985410000')
        ->and($tax->__debugInfo())->toBe([])
        ->and($civil->toEdb(Iso::RS))->toBeNull()
        ->and($civil->toEdb(Iso::EU))->toBeNull()
        ->and(method_exists(Edb::class, 'toJmbg'))->toBeFalse()
        ->and(Edb::isValid('4030000000000'))->toBeTrue()
        ->and(Jmbg::isValid('4030000000000'))->toBeFalse();
});
