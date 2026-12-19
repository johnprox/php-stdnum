<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

use DateTimeImmutable;

/** A complete set of civil dates supported by the encoding, without a century guess. */
interface EncodesBirthDateCandidates extends EncodesBirthDate
{
    /** @return list<DateTimeImmutable> All readings at midnight UTC, or [] if no exhaustive set is available. */
    public function birthDateCandidates(): array;
}
