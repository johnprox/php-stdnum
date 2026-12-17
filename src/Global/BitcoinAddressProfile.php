<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Global;

/** Address encodings only. Several test chains share the same prefixes. */
enum BitcoinAddressProfile
{
    case MainnetP2pkh;
    case MainnetP2sh;
    case MainnetSegwit;
    case TestnetP2pkh;
    case TestnetP2sh;
    case TestnetSegwit;
}
