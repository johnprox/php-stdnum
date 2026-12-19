<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\NO;

/** Norwegian BBAN series reservations. They do not establish how an account is used. */
enum AccountSeries
{
    case Ordinary;
    case Settlement;
    case Internal;
}
