<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\GB\Nino;
use Stdnum\GenericInvalidReason;

it('separates the HMRC NIM39110 prefix, six digits and card suffix', function (string $input, string $prefix, string $serial, string $suffix): void {
    $nino = Nino::parse($input);
    expect($nino->getPrefix())->toBe($prefix)
        ->and($nino->getSerialNumber())->toBe($serial)
        ->and($nino->getSuffix())->toBe($suffix)
        ->and($nino->jsonSerialize())->toBe($prefix.$serial.$suffix);
})->with([
    ['ab 00 01 23 d', 'AB', '000123', 'D'],
    ['PY001234A', 'PY', '001234', 'A'],
    ['PZ999999C', 'PZ', '999999', 'C'],
]);

it('retains the native rejections for prohibited NINO prefixes and suffixes', function (): void {
    expect(Nino::check('QQ000123D'))->toBe(GenericInvalidReason::InvalidComponent)
        ->and(Nino::check('AB000123E'))->toBe(GenericInvalidReason::InvalidComponent);
});

it('checks empty or malformed NINO input before checking its length', function (): void {
    expect(Nino::check(' '))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Nino::check('AB!'))->toBe(GenericInvalidReason::InvalidFormat)
        ->and(Nino::check('AB'))->toBe(GenericInvalidReason::InvalidLength);
});
