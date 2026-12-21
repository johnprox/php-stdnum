<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\MA\Ice;
use Stdnum\TN\Mf;

// OMPIC ICE formation diagram. The new control pair is supplied independently.
it('keeps nine Moroccan enterprise digits while changing establishment and control together', function (): void {
    $ice = new Ice('000123456000124');
    $related = $ice->withEstablishment(establishmentCode: '0002', controlDigits: '01');
    expect($related->value())->toBe('000123456000201')
        ->and($related->rawEnterpriseComponent())->toBe('000123456')
        ->and($related->withEstablishment('0001', '24')->value())->toBe($ice->value())
        ->and($ice->value())->toBe('000123456000124')
        ->and(fn () => $ice->withEstablishment('001', '024'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $ice->withEstablishment('0001', '２４'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $ice->withEstablishment('0001', '2'))->toThrow(InvalidArgumentException::class);
});

// Tunisian supplier specification p. 8 and bank reporting p. 24.
it('builds a Tunisian supplier identity only with all three suffix fields', function (): void {
    $core = new Mf('12a');
    $full = new Mf('12/a/m/c/007');
    expect($core->toSupplier(vatCode: 'M', categoryCode: 'C', establishmentNumber: '007')?->value())->toBe('0000012AMC007')
        ->and($full->toRegistrationCore()->value())->toBe('0000012A')
        ->and($core->toRegistrationCore()->value())->toBe($core->value())
        ->and($core->toSupplier('m', 'c', '000')?->value())->toBe('0000012AMC000')
        ->and($full->toRegistrationCore()->toSupplier('M', 'C', '007')?->value())->toBe($full->value())
        ->and($full->toSupplier('M', 'C', '002'))->toBeNull()
        ->and(fn () => $core->toSupplier('MC', '', '007'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $core->toSupplier('M', '/C', '007'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $core->toSupplier('M', 'C', '07'))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $core->toSupplier('M', 'C', '００７'))->toThrow(InvalidArgumentException::class);
});
