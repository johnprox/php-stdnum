<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Registry;

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesBirthDateCandidates;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\Fakeable;
use Stdnum\Contract\NationalVatNumber;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Verification\ExistenceVerifiable;

/**
 * Renders the "Implemented numbers" inventory **from the registry and
 * interface reflection** — the single source of truth — so the published
 * capability surface can never silently drift from what actually ships.
 * `composer generate-inventory` writes it; a test and a CI step fail on any
 * drift.
 *
 * The rendered block lives between {@see BEGIN_MARKER} and {@see END_MARKER} in
 * `IDENTIFIERS.md`. Facet counts, the identifier table's semantics/faker columns and
 * the national-VAT country list are all derived, never hand-maintained.
 *
 * @phpstan-import-type ManifestEntry from Registry
 *
 * @internal
 */
final class InventoryDoc
{
    public const BEGIN_MARKER = '<!-- BEGIN GENERATED: inventory (composer generate-inventory) -->';

    public const END_MARKER = '<!-- END GENERATED: inventory -->';

    /**
     * The generated inventory block — the content between the two markers
     * (exclusive), with no surrounding blank lines.
     */
    public function render(): string
    {
        $entries = Registry::all();

        $globalCount = 0;
        /** @var array<string, true> $vatIsos */
        $vatIsos = [];
        /** @var array<string, true> $offlineVatIsos */
        $offlineVatIsos = [];
        /** @var array<string, true> $fakeVatIsos */
        $fakeVatIsos = [];
        /** @var array<string, string> $dualVat  registered class => display name of a VAT type with another purpose facet */
        $dualVat = [];

        foreach ($entries as $entry) {
            if ($entry['iso'] === null) {
                $globalCount++;
                continue;
            }
            $kinds = Registry::kindsOf($entry);
            if (in_array(Kind::Vat->value, $kinds, true)) {
                if ($entry['iso'] !== Iso::EU->value) {
                    if (Region::EU->includes(Iso::from($entry['iso']))
                        && is_a($entry['class'], NationalVatNumber::class, true)
                        && is_a($entry['class'], ExistenceVerifiable::class, true)) {
                        $vatIsos[$entry['iso']] = true;
                    } else {
                        $offlineVatIsos[$entry['iso']] = true;
                    }
                    if (is_a($entry['class'], Fakeable::class, true)) {
                        $fakeVatIsos[$entry['iso']] = true;
                    }
                }
                if (in_array(Kind::Person->value, $kinds, true) || in_array(Kind::Tax->value, $kinds, true)) {
                    $dualVat[$entry['class']] = $entry['name'];
                }
            }
        }

        $isos = array_keys($vatIsos);
        sort($isos);
        $countryCount = count(array_diff(array_unique(array_column($entries, 'iso')), ['EU', null]));

        $euCount = count(array_filter($entries, static fn (array $entry): bool => $entry['iso'] === 'EU'));
        $facets = [];
        foreach (Kind::cases() as $kind) {
            $count = count(Registry::byKind($kind));
            if ($count > 0) {
                $facets[] = sprintf('**%s %d**', str_replace('_', ' ', $kind->value), $count);
            }
        }

        $lines = [];
        $lines[] = sprintf(
            '**%d number types** across **%d countries** and **%d EU-wide types** plus **%d global types**. All %d are `Detectable`.',
            count($entries),
            $countryCount,
            $euCount,
            $globalCount,
            count($entries),
        );
        $lines[] = '';
        $lines[] = 'Counts by `Stdnum\Kind` facet overlap because a number can serve several purposes. '.implode(', ', $facets).'.';
        $lines[] = '';
        $lines[] = '## Stable integration IDs';
        $lines[] = '';
        $lines[] = 'Use the stable ID or registered class with `Registry::resolve()`. Detection candidates use the fully qualified class name. The names column includes the local name and abbreviation when the registry supplies them. Encoded sex and Birth date identify comparison capabilities. An individual layout may still lack the field. See [personal requirements](docs/reference/api.md#comparing-personal-fields).';
        foreach (['National and EU identifiers', 'Global schemes'] as $group) {
            $lines[] = '';
            $lines[] = '### '.$group;
            $lines[] = '';
            $lines[] = '| Stable ID | Registered class | Names | Purpose | Capabilities |';
            $lines[] = '|---|---|---|---|---|';
            foreach ($entries as $entry) {
                if (($entry['iso'] === null) !== ($group === 'Global schemes')) {
                    continue;
                }
                $class = $entry['class'];
                $names = array_unique(array_filter([$entry['name'], $entry['localName'], $entry['abbreviation']]));
                $capabilities = [];
                if (is_a($class, Fakeable::class, true)) {
                    $capabilities[] = 'Faker';
                }
                if (is_a($class, SemanticExtractor::class, true)) {
                    $capabilities[] = 'Semantics';
                }
                if (is_a($class, EncodesSex::class, true)) {
                    $capabilities[] = 'Encoded sex';
                }
                if (is_a($class, EncodesBirthDate::class, true)) {
                    $capabilities[] = 'Birth date';
                }
                if (is_a($class, EncodesBirthDateCandidates::class, true)) {
                    $capabilities[] = 'Birth date candidates';
                }
                $lines[] = sprintf(
                    '| `%s` | `%s` | %s | %s | %s |',
                    $entry['id'],
                    $class,
                    str_replace('|', '\\|', implode(' · ', $names)),
                    implode(', ', Registry::kindsOf($entry)),
                    $capabilities === [] ? '—' : implode(', ', $capabilities),
                );
            }
        }

        $lines[] = '';
        $lines[] = '### VAT identification numbers';
        $lines[] = '';
        $lines[] = sprintf(
            'One dispatcher `Stdnum\EU\Vat` over a standalone national validator for each of the %d EU member states — `Stdnum\{%s}\Vat` (Italy\'s national VAT is `Stdnum\IT\PartitaIva\PartitaIva`). Only these EU national delegates are VIES-verifiable via `Stdnum\EU\Vat`.',
            count($isos),
            implode(', ', $isos),
        );

        if ($offlineVatIsos !== []) {
            $offlineIsos = array_keys($offlineVatIsos);
            sort($offlineIsos);
            $lines[] = '';
            $lines[] = sprintf(
                'Separate national VAT contexts outside EU delegation: %s. These types provide structural validation and do not expose VIES verification.',
                implode(', ', $offlineIsos),
            );
        }

        $fakeIsos = array_keys($fakeVatIsos);
        sort($fakeIsos);
        if ($fakeIsos !== []) {
            $lines[] = '';
            $lines[] = sprintf(
                'Seeded VAT generation: %s. See the [Faker API](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/generation.md) for generation domains and guarantees.',
                implode(', ', $fakeIsos),
            );
        }

        if ($dualVat !== []) {
            ksort($dualVat);
            $names = [];
            foreach ($dualVat as $class => $name) {
                $names[] = sprintf('%s (`%s`)', $name, $class);
            }
            $lines[] = '';
            $lines[] = sprintf(
                '%d of these also carry `person`/`tax` purpose facets: %s. Facets describe identifier purposes, not a holder\'s legal form or registration status.',
                count($names),
                implode('; ', $names),
            );
        }

        $lines[] = '';
        $unsupported = UnsupportedIdentifiers::all();
        if ($unsupported !== []) {
            $lines[] = '';
            $lines[] = '### Known unsupported identifiers';
            $lines[] = '';
            $lines[] = 'Real, issued identifiers outside the scope of the specified neighbouring validator (out-of-scope ≠ invalid, [scope of validation](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#validation-and-typed-failures)). Where a separate validator is available, the row identifies it.';
            $lines[] = '';
            $lines[] = 'For a **recognised** shape, the neighbouring validator can return `unsupported_identifier_class`. A **declared only** row documents a distinct identifier without a shape matcher. The neighbouring validator applies its ordinary rules, including when the two identifiers can share the same spelling.';
            $lines[] = '';
            $lines[] = '| Identifier | Country / scheme | Neighbouring validator | Recognised | Scope and evidence |';
            $lines[] = '|---|---|---|---|---|';

            foreach ($unsupported as $gap) {
                $identifier = $gap['localName'] !== null
                    ? sprintf('%s (*%s*)', $gap['name'], $gap['localName'])
                    : $gap['name'];
                // The mark is the field the runtime acts on: a row with a matcher is
                // the one `UnsupportedIdentifiers::isDeclaredClass()` can recognise.
                $lines[] = sprintf(
                    '| %s | %s | `%s` | %s | %s [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/%s) |',
                    $identifier,
                    $gap['iso'] ?? $gap['scheme'] ?? '',
                    $gap['relatedType'],
                    isset($gap['matches']) ? '**recognised**' : 'declared only',
                    $gap['reason'],
                    $gap['source_reference'],
                );
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Rewrite the marked inventory block in `$readmePath` to the current
     * {@see render()} output. Returns true when the file changed.
     */
    public function inject(string $readmePath): bool
    {
        $readme = @file_get_contents($readmePath);
        if ($readme === false) {
            throw new \RuntimeException('Cannot read README.md.');
        }
        $updated = $this->replaceBlock($readme);

        if ($updated === $readme) {
            return false;
        }

        if (@file_put_contents($readmePath, $updated) !== strlen($updated)) {
            throw new \RuntimeException('README inventory could not be written.');
        }

        return true;
    }

    /**
     * The current content of the marked block in `$readme`, or null when the
     * markers are absent.
     */
    public function extractBlock(string $readme): ?string
    {
        $start = strpos($readme, self::BEGIN_MARKER);
        $end = strpos($readme, self::END_MARKER);
        if ($start === false || $end === false || $end < $start) {
            return null;
        }

        $inner = substr($readme, $start + strlen(self::BEGIN_MARKER), $end - $start - strlen(self::BEGIN_MARKER));

        return trim($inner, "\n");
    }

    /**
     * Return `$readme` with the marked block replaced by the freshly rendered
     * inventory (identity when nothing changed).
     */
    private function replaceBlock(string $readme): string
    {
        $start = strpos($readme, self::BEGIN_MARKER);
        $end = strpos($readme, self::END_MARKER);
        if ($start === false || $end === false || $end < $start) {
            throw new \RuntimeException('README inventory markers not found: '.self::BEGIN_MARKER);
        }

        $before = substr($readme, 0, $start + strlen(self::BEGIN_MARKER));
        $after = substr($readme, $end);

        return $before."\n\n".$this->render()."\n\n".$after;
    }
}
