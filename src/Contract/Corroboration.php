<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

/**
 * The kinds of independent structural evidence a number-type validator can
 * corroborate — the vocabulary behind detection confidence.
 *
 * Each case is a *discriminating* validation dimension: a constraint a random
 * string of the right shape is unlikely to satisfy by chance. Mere format/length
 * is deliberately **not** a case — a candidate has already cleared its format to
 * be a candidate at all, so format corroborates nothing between candidates. A
 * match's confidence is the *depth* (count) of the corroboration set its number
 * type declares: the more independently-corroborated structure, the higher the
 * rank.
 */
enum Corroboration: string
{
    /** A check digit / control character over the number (e.g. Luhn, mod-11). */
    case Checksum = 'checksum';

    /** A date checked under the identifier's rules, including a BIS creation date. */
    case EmbeddedDate = 'embedded_date';

    /** A field validated against an external membership table (county, Belfiore). */
    case RegionTable = 'region_table';

    /**
     * A consistency constraint linking two independently-encoded fields, beyond
     * what the checksum, date or table checks already enforce.
     */
    case CrossField = 'cross_field';
}
