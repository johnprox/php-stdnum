<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Detection;

use DateTimeImmutable;
use DateTimeZone;
use Stdnum\Contract\BranchCorroborated;
use Stdnum\Contract\BranchFaceted;
use Stdnum\Contract\Detectable;
use Stdnum\Contract\DispatchingDetectable;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\TemporalDetectable;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\Registry;
use Stdnum\Scheme;
use Stdnum\Support\InputBound;

/**
 * Orchestrates the existing validators into ranked detection (decision
 * scoped detection). It adds **no** number logic: it enumerates the number types in
 * scope from the registry, runs each one's Tier-0 `tryParse`, and keeps those
 * that validate — ranked by the corroboration depth each type declares.
 *
 * Detection uses each number's default options (no opt-in variants, such as
 * `FI\Hetu`'s `allowArtificial`) and one reference instant per scan: the caller's
 * `now`, or the current UTC time, passed to every {@see TemporalDetectable}
 * candidate. It is a best-effort offline scan over the offline validators.
 */
final class Detector
{
    public function detect(#[\SensitiveParameter] string $value, #[\SensitiveParameter] Scope $scope, ?DateTimeImmutable $now = null): CandidateList
    {
        // Refuse absurd input before allocating anything per type. An
        // over-length value is not a candidate for any registered type, so an
        // empty result is the correct answer, not an error. The bound itself lives
        // on {@see InputBound} and is the SAME constant every constructor reaches,
        // so "the bound" is one value in one place, not a private copy per entry
        // point.
        if (InputBound::exceeds($value)) {
            return new CandidateList([]);
        }

        // Resolve the reference instant ONCE for the whole scan. Every date-bearing
        // candidate is judged against this SAME moment, so a detect() call cannot
        // read the wall clock up to eleven times and have two candidates — or two
        // calls a millisecond apart across midnight — disagree about the same
        // input. A time-independent type is told nothing.
        $reference = $now ?? new ImplicitReference('now', new DateTimeZone('UTC'));

        $candidates = [];

        foreach ($scope->resolve() as $entry) {
            $class = $entry['class'];
            if (! is_a($class, Detectable::class, true)) {
                continue; // a registered type that is not detectable is skipped
            }

            $parsed = is_a($class, TemporalDetectable::class, true)
                ? $class::tryParse($value, $reference)
                : $class::tryParse($value);
            if ($parsed === null) {
                continue; // did not validate → not a candidate
            }

            // Prefer the branch-level evidence the parsed value actually cleared
            // (docs/development/architecture.md#registry-and-detection); fall back to the type's static, class-level surface for
            // the types that do not refine it (the common case).
            $corroborations = $parsed instanceof BranchCorroborated
                ? $parsed->corroborations()
                : $class::corroboration();

            // Carry the full facet set, not just the primary/display kind, and the
            // facet the scope filtered on — so a caller can tell which advertised
            // capability answered its query.
            //
            // Prefer the branch-level facets when the type refines them (docs/development/architecture.md#registry-and-detection):
            // the registry declares what the FAMILY can be, this says what THIS
            // value is. Scope resolution had to use the maximal set — it runs
            // before parsing — so a value whose branch does not serve the facet the
            // caller asked for is dropped here rather than reported as one.
            $kinds = $parsed instanceof BranchFaceted
                ? $parsed->kinds()
                : array_map(static fn (string $k): Kind => Kind::from($k), Registry::kindsOf($entry));

            $requested = $scope->matchedFacet();
            if ($requested !== null && ! in_array($requested, $kinds, true)) {
                continue;
            }

            $candidates[] = new Candidate(
                id: $class,
                name: $entry['name'],
                iso: $entry['iso'] === null ? null : Iso::from($entry['iso']),
                kind: Kind::from($entry['kind']),
                kinds: $kinds,
                matchedFacet: $scope->matchedFacet(),
                corroborations: $corroborations,
                parsed: $parsed,
                broadScan: $scope->isEverything(),
                scheme: isset($entry['scheme']) ? Scheme::from($entry['scheme']) : null,
            );
        }

        return new CandidateList(
            $this->collapseAliases(
                $this->collapseDispatchers(
                    $this->anchorToDispatchedJurisdiction($candidates),
                ),
            ),
        );
    }

    /**
     * Treat a successfully dispatched country prefix as jurisdiction evidence.
     *
     * When a value carries an explicit, recognised VAT country prefix and the
     * dispatcher routes it to that member state's validator, the prefix is
     * **known to be a prefix**. Another country's national VAT validator that also
     * matched can only have done so by consuming those two letters as payload —
     * `FR\Vat` reads the `LT` of a Lithuanian VAT as its own two-character
     * alphanumeric key, and the nine digits that follow happen to be a Luhn-valid
     * SIREN. That is not a competing identification; it is the same string parsed
     * against the wrong jurisdiction.
     *
     * When a dispatcher recognizes an explicit prefix, restrict the national
     * candidates to the jurisdiction it identifies.
     *
     * Deliberately narrow: it fires **only** when a dispatcher matched and its
     * delegate is among the candidates, and it drops **only** national VAT
     * candidates of a different country. With no prefix there is no dispatcher
     * candidate and nothing is pruned, so genuine cross-type collisions on bare
     * numbers still surface in full.
     *
     * @param  list<Candidate>  $candidates
     * @return list<Candidate>
     */
    private function anchorToDispatchedJurisdiction(#[\SensitiveParameter] array $candidates): array
    {
        $delegateIds = [];
        foreach ($candidates as $candidate) {
            if ($candidate->parsed instanceof DispatchingDetectable) {
                $delegateIds[] = $candidate->parsed->delegateType();
            }
        }

        if ($delegateIds === []) {
            return $candidates;
        }

        $anchorIsos = [];
        foreach ($candidates as $candidate) {
            if (in_array($candidate->id, $delegateIds, true)) {
                $anchorIsos[] = $candidate->iso;
            }
        }

        // The delegate is out of scope, so there is nothing to anchor to and no
        // basis for pruning anything.
        if ($anchorIsos === []) {
            return $candidates;
        }

        return array_values(array_filter($candidates, static function (#[\SensitiveParameter] Candidate $c) use ($delegateIds, $anchorIsos): bool {
            if (! $c->parsed instanceof NationalVatNumber) {
                return true;
            }

            return in_array($c->id, $delegateIds, true) || in_array($c->iso, $anchorIsos, true);
        }));
    }

    /**
     * Drop a dispatcher facade whose delegate also matched: the two candidates are
     * the same identification (the facade *delegates to* the national, one
     * validation), so keeping both manufactures a same-confidence tie that nulls
     * `best()`. The more specific national delegate survives; a facade
     * whose delegate is out of scope (nothing to collapse into) stands unchanged.
     *
     * @param  list<Candidate>  $candidates
     * @return list<Candidate>
     */
    private function collapseDispatchers(#[\SensitiveParameter] array $candidates): array
    {
        $matchedIds = array_map(static fn (#[\SensitiveParameter] Candidate $c): string => $c->id, $candidates);

        return array_values(array_filter($candidates, static function (#[\SensitiveParameter] Candidate $c) use ($matchedIds): bool {
            $parsed = $c->parsed;

            return ! ($parsed instanceof DispatchingDetectable
                && in_array($parsed->delegateType(), $matchedIds, true));
        }));
    }

    /**
     * Collapse a VAT-view candidate into the base personal identifier it duplicates,
     * when both matched the same value. Some jurisdictions register
     * ONE physical number under two type-views — a natural person's VAT number IS
     * their personal/tax number, byte-for-byte — so two candidates are one
     * identification counted twice, exactly the redundancy {@see collapseDispatchers()}
     * removes for the EU facade. The declared same-identifier relation lives on
     * {@see IdentityAlias} (the irreducible provenance decision of which collisions are
     * the same number vs. distinct numbers sharing a surface); this method is the
     * general mechanism over it.
     *
     * The VAT-view drops and the base survives, enriched with the VAT-view's facets so
     * the one surviving candidate advertises BOTH purposes — person/tax AND vat (one
     * coherent candidate carrying both facet sets, not a null tie about a value whose
     * identity is not in doubt).
     *
     * Fires per value, only when the base type is also among the matches. A VAT-view on
     * a non-personal branch (a Spanish CIF, a Czech IČO, a Bulgarian ЕИК, a Latvian
     * legal code) — which the base personal type rejects — has no base to collapse into
     * and stands as its own VAT candidate. Distinct-identifier collisions (SK, SE) and
     * the provenance-undetermined IE pair are absent from the relation and stay two
     * tie-honest candidates.
     *
     * @param  list<Candidate>  $candidates
     * @return list<Candidate>
     */
    private function collapseAliases(#[\SensitiveParameter] array $candidates): array
    {
        $present = [];
        foreach ($candidates as $candidate) {
            $present[$candidate->id] = true;
        }

        // Facets contributed by each alias-view that collapses into a surviving base,
        // keyed by the base's id — applied in a second pass so the survivor carries
        // both facet sets.
        $absorbed = [];
        $survivors = [];
        foreach ($candidates as $candidate) {
            $canonical = IdentityAlias::canonicalFor($candidate->id);
            if ($canonical !== null && isset($present[$canonical])) {
                foreach ($candidate->kinds as $kind) {
                    $absorbed[$canonical][] = $kind;
                }

                continue; // drop the redundant VAT-view
            }

            $survivors[] = $candidate;
        }

        if ($absorbed === []) {
            return $survivors;
        }

        return array_map(static function (#[\SensitiveParameter] Candidate $candidate) use ($absorbed): Candidate {
            if (! isset($absorbed[$candidate->id])) {
                return $candidate;
            }

            $kinds = $candidate->kinds;
            foreach ($absorbed[$candidate->id] as $kind) {
                if (! in_array($kind, $kinds, true)) {
                    $kinds[] = $kind;
                }
            }

            return new Candidate(
                id: $candidate->id,
                name: $candidate->name,
                iso: $candidate->iso,
                kind: $candidate->kind,
                kinds: $kinds,
                matchedFacet: $candidate->matchedFacet,
                corroborations: $candidate->corroborations,
                parsed: $candidate->parsed,
                broadScan: $candidate->broadScan,
                scheme: $candidate->scheme(),
            );
        }, $survivors);
    }
}
