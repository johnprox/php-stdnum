<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\Postal\PostalFormat;
use Stdnum\US\ZipCode;

// USPS Domestic Mail Manual 602 §1.8.2, synthetic sector and segment.
it('keeps the five-digit US ZIP Code and replaces the complete ZIP+4 extension', function (): void {
    $full = new ZipCode('00123-0004');
    $base = $full->toFiveDigit();
    expect($base)->toBeInstanceOf(ZipCode::class)
        ->and($base->value())->toBe('00123')
        ->and($base->toFiveDigit()->value())->toBe('00123')
        ->and($base->withPlusFour(extension: '0004'))->toBeInstanceOf(ZipCode::class)
        ->and($base->withPlusFour('0004')->value())->toBe('001230004')
        ->and($full->withPlusFour('9999')->format(PostalFormat::Separated))->toBe('00123-9999')
        ->and($full->withPlusFour('0000')->toFiveDigit()->value())->toBe($base->value())
        ->and($full->value())->toBe('001230004');
});

it('requires exactly four ASCII extension digits without a separator', function (string $input): void {
    expect(fn () => (new ZipCode('00001'))->withPlusFour($input))->toThrow(InvalidArgumentException::class);
})->with(['', '001', '00123', '-0001', "0001\n", '０１２３', 'AB01']);
