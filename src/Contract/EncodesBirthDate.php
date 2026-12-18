<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

use DateTimeImmutable;

/** A complete encoded birth date, unavailable on ambiguous or ineligible branches. */
interface EncodesBirthDate extends SemanticExtractor
{
    /** Civil date carried at midnight UTC. */
    public function encodedBirthDate(): ?DateTimeImmutable;
}
