<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\AU\Abn;
use Stdnum\AU\Acn;
use Stdnum\AU\Arbn;

// Australian Corporations Act ss 153 and 601DE. The very same nine
// digits pass both ASIC controls. The caller must select the register.
it('projects only a possible Australian registration with the matching suffix', function (): void {
    $abn = new Abn('89000000019');
    $acn = $abn->toMatchingAcn();
    $arbn = $abn->toMatchingArbn();
    expect($acn)->toBeInstanceOf(Acn::class)
        ->and($arbn)->toBeInstanceOf(Arbn::class)
        ->and($acn->value())->toBe('000000019')
        ->and($arbn->value())->toBe('000000019')
        ->and(Abn::fromRegistrationNumber($acn, '89'))->toEqual($abn)
        ->and(Abn::fromRegistrationNumber($arbn, '89'))->toEqual($abn)
        ->and((new Abn('80000000001'))->toMatchingAcn())->toBeNull()
        ->and((new Abn('80000000001'))->toMatchingArbn())->toBeNull();
});
