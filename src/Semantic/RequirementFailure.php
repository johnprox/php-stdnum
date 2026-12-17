<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Semantic;

/** A contextual outcome on a structurally valid value, separate from InvalidReason. */
enum RequirementFailure: string
{
    case Mismatch = 'requirement_mismatch';
    case Unavailable = 'requirement_unavailable';
}
