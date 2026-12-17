<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\JP;

/** Number series in the NTA composition chart, independent of registration status. */
enum CorporateNumberCategory
{
    case LegislativeBody;
    case AdministrativeBody;
    case JudicialBody;
    case LocalPublicBody;
    case RegisteredCorporation;
    case OtherOrganization;
}
