<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\CA;

/** QST field representation. A nine-digit match alone cannot establish SLFI status. */
enum QstVariant
{
    case General;
    case Specified;
    case NineDigit;
}
