<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Contract;

final class CharacterLocales
{
    /** Always exercise C. A worker can also have Latin-1 or Turkish Latin-5 installed. */
    public static function exercise(callable $verify): void
    {
        $previous = setlocale(LC_CTYPE, '0');
        expect($previous)->toBeString();

        try {
            expect(setlocale(LC_CTYPE, 'C'))->toBe('C');
            $verify();

            if (setlocale(LC_CTYPE, 'de_DE.ISO-8859-1', 'de_DE.iso88591', 'fr_FR.ISO-8859-1', 'German_Germany.1252') !== false) {
                $verify();
            }
            if (setlocale(LC_CTYPE, 'tr_TR.ISO-8859-9', 'tr_TR.iso88599', 'Turkish_Turkey.1254') !== false) {
                $verify();
            }
        } finally {
            expect(setlocale(LC_CTYPE, $previous))->toBe($previous);
        }
    }
}
