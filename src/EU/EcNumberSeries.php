<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\EU;

/** EC number ranges, independent of actual inventory membership. */
enum EcNumberSeries
{
    case Einecs;
    case Elincs;
    case Nlp;
}
