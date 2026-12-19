<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Contract;

/**
 * Optional (Tier-1) capability: deterministically generate a parser-accepted instance.
 *
 * Acceptance is the type's local contract, not issuer assignment or status.
 * Generation guarantees differ per type: lexical grammar, qualified components
 * and implemented controls are distinct dimensions. See docs/reference/faker-quality.md.
 * Canadian lexical generators may fail unknown issuer formation/control rules.
 * No generated string is guaranteed issued, unissued, reserved, unique,
 * fictional or associated with a real holder.
 *
 * Each implementation exposes a single static fake() with
 * all-optional named options plus `?int $seed = null` and
 * `?\DateTimeImmutable $now = null` — on every implementation, including one that
 * encodes no date (it accepts `now` and ignores it). `fake()` is therefore always
 * callable with no arguments, which is the only form this interface can declare:
 * the options and the positions of `seed` and `now` vary by type. The
 * registry-driven contract test (tests/Contract/FakeableContractTest.php)
 * enforces the convention on every registered implementation instead.
 *
 * Within a package version, a given `(seed, now)` and options reproduce the same
 * value byte-for-byte on every supported PHP runtime; exact values can change
 * between versions (docs/guide/generation.md). A request
 * no seed can satisfy (an inverted age window, a birth date after `now` or one the
 * identifier cannot carry) throws `\InvalidArgumentException` before anything is
 * drawn, so the refusal never depends on the seed. So does a `now` or birth date that
 * a faker computes with outside the dates PHP reads back as themselves,
 * -292277022657-01-28 to 9999-12-31 (docs/development/architecture.md#deterministic-generation-and-time).
 *
 * The personal generators document their finite generation subsets separately
 * from the broader parser domains. Options for birth date, age bounds and sex
 * vary by type. Some generators accept sex as a string, others require an enum.
 * Check the concrete fake() signature and the tables in docs/guide/generation.md.
 * Modern Latvian personal codes carry no date and ignore `now`.
 * Luxembourg legal matricules take a constitution/first-entry `year`, defaulting
 * to the reference year; an explicit year ignores `now`. Maltese identity cards
 * take `registrationYear`, defaulting to the reference year and bounded by it.
 * These year selectors describe registration fields, never a birth date.
 * Austrian VNR and Greek AMKA project a complete input date to DDMMYY; French
 * NIR projects it to YYMM. They cannot encode a full century (nor NIR a day).
 * Italian CF generation uses a finite subset preserving its primary date getter.
 * EU VAT delegates to a selected country, with a stable DE default; the seed and
 * reference clock are forwarded without a separate country-selection draw.
 */
interface Fakeable
{
    public static function fake(): static;
}
