<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Detection;

use Closure;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Registry\Registry;
use Stdnum\Scheme;

/**
 * The mandatory search space for `detect()`: which number
 * types a value is tested against. There is deliberately **no default** — a
 * caller must name a scope, so a scan is always a deliberate, bounded choice
 * rather than an accidental "try everything".
 *
 * Each factory maps to a registry query, so `Scope` is the seam that drives the
 * registry as detection's enumeration source and facet filter:
 *
 *   - {@see kind()}       → {@see Registry::byKind()}
 *   - {@see region()}     → {@see Registry::byRegion()}
 *   - {@see country()}    → {@see Registry::byIso()}
 *   - {@see global()}     → {@see Registry::byScheme()} for international schemes
 *   - {@see of()}         → byKind ∩ region
 *   - {@see everything()} → {@see Registry::all()} (explicit, opt-in, noisy)
 *
 * @phpstan-import-type ManifestEntry from Registry
 */
final class Scope
{
    /**
     * @param Closure(): list<ManifestEntry> $resolver
     */
    private function __construct(
        private readonly string $description,
        private readonly bool $everything,
        private readonly Closure $resolver,
        private readonly ?Kind $facet = null,
    ) {
    }

    /**
     * Only number types of a given kind facet (e.g. every VAT number).
     */
    public static function kind(Kind $kind): self
    {
        return new self('kind='.$kind->value, false, static fn (): array => Registry::byKind($kind), $kind);
    }

    /**
     * Only number types issued within a supranational grouping.
     */
    public static function region(Region $region): self
    {
        return new self('region='.$region->value, false, static fn (): array => Registry::byRegion($region));
    }

    /**
     * Only number types issued by one country.
     */
    public static function country(Iso $iso): self
    {
        return new self('country='.$iso->value, false, static fn (): array => Registry::byIso($iso));
    }

    /** International schemes; an embedded country does not change scheme identity. */
    public static function global(): self
    {
        return new self('scheme=global', false, static fn (): array => Registry::byScheme(Scheme::Global));
    }

    /**
     * Number types matching both a kind facet and a region (the intersection).
     */
    public static function of(Kind $kind, Region $region): self
    {
        return new self(
            sprintf('kind=%s,region=%s', $kind->value, $region->value),
            false,
            static fn (): array => self::intersect(Registry::byKind($kind), $region),
            $kind,
        );
    }

    /**
     * Every registered number type — an explicit, opt-in global scan. Results
     * are inherently low-confidence (many collisions), so {@see isEverything()}
     * flags them for the detector to mark.
     */
    public static function everything(): self
    {
        return new self('everything', true, static fn (): array => Registry::all());
    }

    /**
     * The kind facet this scope filtered on — `kind()` and `of()` — or null for a
     * scope that is not facet-specific (`country()`, `region()`, `global()`, `everything()`).
     * The detector records it on each {@see Candidate} so a caller can tell which
     * advertised facet answered its query, rather than reading the type's primary
     * kind.
     */
    public function matchedFacet(): ?Kind
    {
        return $this->facet;
    }

    /**
     * Whether this is the opt-in all-types scan (its matches are flagged noisy).
     */
    public function isEverything(): bool
    {
        return $this->everything;
    }

    /**
     * A short human-readable description of the scope (for messages/debugging).
     */
    public function describe(): string
    {
        return $this->description;
    }

    /**
     * The number types this scope admits, resolved through the registry.
     *
     * @return list<ManifestEntry>
     */
    public function resolve(): array
    {
        return ($this->resolver)();
    }

    /**
     * @param  list<ManifestEntry>  $entries
     * @return list<ManifestEntry>
     */
    private static function intersect(array $entries, Region $region): array
    {
        $matches = [];
        foreach ($entries as $entry) {
            if ($entry['iso'] !== null && $region->includes(Iso::from($entry['iso']))) {
                $matches[] = $entry;
            }
        }

        return $matches;
    }
}
