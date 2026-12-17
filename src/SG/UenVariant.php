<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\SG;

/** UEN representations A, B and C in LTA circular VRL/02/2020. */
enum UenVariant
{
    case Business;
    case LocalCompany;
    case OtherEntity;
}
