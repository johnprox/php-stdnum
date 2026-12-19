<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

use Stdnum\CH\Vat;
use Stdnum\ES\Cups;
use Stdnum\GenericInvalidReason;
use Stdnum\Global\Imo;
use Stdnum\Tests\Contract\CharacterLocales;

it('folds only ASCII letters in grouped codes and printed labels', function (string $class, string $input, ?string $canonical): void {
    CharacterLocales::exercise(static function () use ($class, $input, $canonical): void {
        expect($class::check($input))->toBe($canonical === null ? GenericInvalidReason::InvalidFormat : null)
            ->and($class::tryParse($input)?->compact())->toBe($canonical);
    });
})->with([
    // ESTV layouts and the independent Swiss UID control in CH/Vat/TestVectors.
    'compact IVA' => [Vat::class, 'che000000017iva', 'CHE000000017MWST'],
    'dotted IVA' => [Vat::class, 'che-000.000.017 iva', 'CHE000000017MWST'],
    'spaced IVA' => [Vat::class, 'che 000 000 017 iva', 'CHE000000017MWST'],
    'non-ASCII suffix' => [Vat::class, "che-000.000.017 \xfdva", null],
    // Revenue weighted example and the optional printed IMO label.
    'lowercase IMO' => [Imo::class, 'imo 7654329', '7654329'],
    'non-ASCII prefix' => [Imo::class, "\xfdmo 7654329", null],
    // Synthetic general CUPS, where both terminal letters and extension are lexical.
    'grouped CUPS' => [Cups::class, 'es 0987 5432 1098 7654 zi', 'ES0987543210987654ZI'],
    'grouped CUPS extension' => [Cups::class, 'es 0987 5432 1098 7654 zf i i', 'ES0987543210987654ZFII'],
    'non-ASCII CUPS' => [Cups::class, "es 0987 5432 1098 7654 z\xfd", null],
]);
