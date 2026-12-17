<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\JM;

/** Primary TRN series under the convention in Jamaica's 2023 jurisdiction sheet. */
enum TrnSeries
{
    case Individual;
    case Organisation;
}
