<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

/**
 * Tier-1 capability: a number type that participates in `detect()`.
 *
 * A `Detectable` is a {@see Validator} that additionally (a) declares its
 * corroboration surface — what structure it actually validates — so the detector
 * can rank a match by depth, and (b) exposes the Tier-0 `tryParse` on the type
 * so the detector can probe candidates uniformly without knowing each number's
 * option list.
 *
 * The declaration is the number's own, tied to the checks its constructor
 * performs; the detector never hardcodes rankings, it only counts declared
 * corroboration. `detect()` therefore adds no validation logic — it orchestrates
 * the existing `tryParse`.
 */
interface Detectable extends Validator
{
    /**
     * The structural checks this type can corroborate. Detection counts this
     * set unless the value implements {@see BranchCorroborated}, in which case
     * only the checks reported for that value contribute to confidence.
     *
     * @return list<Corroboration>
     */
    public static function corroboration(): array;

    /**
     * Parse for detection: the validated value object, or null when the input
     * is not a valid instance of this number type.
     */
    public static function tryParse(string $value): ?self;
}
