<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Semantic;

use DateTimeImmutable;
use Stdnum\Contract\EncodesBirthDate;

final class CivilAge
{
    /** Completed years on the reference's local day. A 29 February birthday passes on 1 March in common years. */
    public static function years(#[\SensitiveParameter] EncodesBirthDate $identifier, DateTimeImmutable $at): ?int
    {
        return self::fromDate($identifier->encodedBirthDate(), $at);
    }

    /** @internal Reuse an already decoded complete date when comparing several requirements. */
    public static function fromDate(#[\SensitiveParameter] ?DateTimeImmutable $birth, DateTimeImmutable $at): ?int
    {
        if ($birth === null) {
            return null;
        }

        $years = (int) date_format($at, 'Y') - (int) date_format($birth, 'Y');
        if (date_format($at, 'md') < date_format($birth, 'md')) {
            --$years;
        }

        return $years < 0 ? null : $years;
    }
}
