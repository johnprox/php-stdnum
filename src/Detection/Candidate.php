<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Detection;

use Stdnum\Contract\Corroboration;
use Stdnum\Contract\Detectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Scheme;

/**
 * One number type a value validated as, with the evidence behind the match.
 *
 * Confidence is not a magic number: it is the *depth* of {@see corroborations}
 * — the independent structural dimensions the number type validated (decision
 * scoped detection). Carrying the set, not just a score, keeps the ranking transparent
 * and testable.
 *
 * Facets are carried in full, not collapsed to one label: `$kinds`
 * is the complete facet set the type advertises, and `$matchedFacet` is the facet
 * the query filtered on (null for a non-facet scope). `$kind` remains the type's
 * primary/display facet, but it is **not** detection evidence — a caller that
 * asked "is this a `person` number?" reads `$matchedFacet`, not `$kind`.
 */
final readonly class Candidate
{
    /**
     * @param  class-string<Detectable>  $id             The number-type class — the stable id.
     * @param  string                    $name           Display name from the registry.
     * @param  Kind                      $kind           The type's primary/display facet (declaration order); not evidence.
     * @param  list<Kind>                $kinds          Every facet the type advertises (a personal ID that is also the tax number, or a VAT that is also a personal ID).
     * @param  Kind|null                 $matchedFacet   The facet the scope filtered on (kind()/of()) or null for other scopes.
     * @param  list<Corroboration>       $corroborations What this match corroborated.
     * @param  Detectable|null           $parsed         The validated value object, if available.
     * @param  bool                      $broadScan      From an everything() scan → inherently low-confidence.
     */
    public function __construct(
        public string $id,
        public string $name,
        public ?Iso $iso,
        public Kind $kind,
        public array $kinds,
        public ?Kind $matchedFacet,
        public array $corroborations,
        #[\SensitiveParameter] public ?Detectable $parsed,
        public bool $broadScan,
        private ?Scheme $scheme = null,
    ) {
    }

    /** Separate international identity; null for every national/EU candidate. */
    public function scheme(): ?Scheme
    {
        return $this->scheme;
    }

    /**
     * Whether the type advertises a given facet — the facet-preserving query a
     * caller uses instead of comparing the display `$kind`.
     */
    public function hasKind(Kind $kind): bool
    {
        return in_array($kind, $this->kinds, true);
    }

    /**
     * Detection confidence = corroboration depth (count of dimensions cleared).
     */
    public function confidence(): int
    {
        return count($this->corroborations);
    }
}
