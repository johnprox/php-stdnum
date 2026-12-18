<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\US\Internal;

/**
 * Area, group and serial positions of the three 3–2–4 rows in IRS
 * Publication 4164, Exhibit 6. Each register retains its own validation.
 *
 * @internal
 */
trait TaxNumberFields
{
    /** No inference about place of issue or residence. */
    public function areaNumber(): string
    {
        return substr($this->value, 0, 3);
    }

    public function groupNumber(): string
    {
        return substr($this->value, 3, 2);
    }

    public function serialNumber(): string
    {
        return substr($this->value, 5);
    }
}
