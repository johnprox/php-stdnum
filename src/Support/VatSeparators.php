<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

/**
 * Compact VAT spellings consistently on national and EU dispatcher paths.
 * Each validator checks the resulting canonical characters.
 *
 * @internal
 */
final class VatSeparators
{
    /**
     * Whitespace, hyphen, dot, slash, comma, colon.
     */
    private const PATTERN = '/[\s\-.\/,:]+/';

    /**
     * Strip separators and uppercase ASCII letters for the EU dispatcher
     * and participating national validators.
     */
    public static function strip(#[\SensitiveParameter] string $value): string
    {
        return strtoupper(preg_replace(self::PATTERN, '', $value) ?? $value);
    }

    /**
     * The separator characters themselves, for tests that need to enumerate
     * them rather than hard-code a list that can silently fall behind.
     *
     * @return list<string>
     */
    public static function characters(): array
    {
        return [' ', '-', '.', '/', ',', ':'];
    }
}
