<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Support;

use Stdnum\Semantic\EncodedSex;

/**
 * Read the documented DDMMYYY RR SSS components in canonical form.
 * Each scheme keeps its own date, assignment and control rules.
 *
 * @internal
 */
trait PersonalRegisterFields
{
    public function birthDay(): int
    {
        return (int) substr($this->value(), 0, 2);
    }

    public function birthMonth(): int
    {
        return (int) substr($this->value(), 2, 2);
    }

    /** Three digits, including any leading zeroes. */
    public function birthYearSuffix(): string
    {
        return substr($this->value(), 4, 3);
    }

    /** Two-digit register field. No inference about place of birth. */
    public function registerCode(): string
    {
        return substr($this->value(), 7, 2);
    }

    public function encodedSex(): EncodedSex
    {
        return $this->value()[9] < '5' ? EncodedSex::Male : EncodedSex::Female;
    }
}
