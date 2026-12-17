<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\GB;

/** GB VAT number series. An offline match makes no claim about the holder. */
enum VatSeries
{
    case Numeric;
    case GovernmentDepartment;
    case HealthAuthority;
}
