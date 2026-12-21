<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum;

/**
 * Supranational grouping used to scope detection and cross-border numbers.
 *
 * Membership is reference data, current as of 2026-07-07; extend the enum and
 * the tables below as groupings change. Each grouping knows its own members, so
 * {@see \Stdnum\Registry\Registry::byRegion()} can filter number types by the
 * ISO country that issues them.
 */
enum Region: string
{
    case EU = 'eu';
    case EEA = 'eea';
    case Schengen = 'schengen';

    /**
     * The ISO 3166-1 alpha-2 members of this grouping.
     *
     * @return list<Iso>
     */
    public function members(): array
    {
        return match ($this) {
            self::EU => self::EU_MEMBERS,
            self::EEA => [...self::EU_MEMBERS, Iso::IS, Iso::LI, Iso::NO],
            self::Schengen => self::schengenMembers(),
        };
    }

    /**
     * Whether a country belongs to this grouping.
     *
     * The EU pseudo-jurisdiction ({@see Iso::EU}) is not a member *state*, so it
     * is absent from {@see members()}, but it does fall under the EU region — so
     * an EU-wide number type (the EU VAT dispatcher) is found by
     * `byRegion(Region::EU)`.
     */
    public function includes(#[\SensitiveParameter] Iso $iso): bool
    {
        if ($iso === Iso::EU) {
            return $this === self::EU;
        }

        return in_array($iso, $this->members(), true);
    }

    /**
     * The 27 EU member states (post-Brexit; stable since 2020).
     */
    private const array EU_MEMBERS = [
        Iso::AT, Iso::BE, Iso::BG, Iso::HR, Iso::CY, Iso::CZ, Iso::DK, Iso::EE,
        Iso::FI, Iso::FR, Iso::DE, Iso::GR, Iso::HU, Iso::IE, Iso::IT, Iso::LV,
        Iso::LT, Iso::LU, Iso::MT, Iso::NL, Iso::PL, Iso::PT, Iso::RO, Iso::SK,
        Iso::SI, Iso::ES, Iso::SE,
    ];

    /**
     * The Schengen Area: the EU members minus Ireland and Cyprus, plus the four
     * non-EU members. Bulgaria and Romania completed accession by 2025.
     *
     * @return list<Iso>
     */
    private static function schengenMembers(): array
    {
        $members = array_values(array_filter(
            self::EU_MEMBERS,
            static fn (Iso $c): bool => $c !== Iso::IE && $c !== Iso::CY,
        ));

        return [...$members, Iso::IS, Iso::LI, Iso::NO, Iso::CH];
    }
}
