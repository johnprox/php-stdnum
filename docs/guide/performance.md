# Performance and memory

**Released footprint.** The v0.4.0 Composer distribution installs 2,769 package files (9,758,586 bytes, about 9.31 MiB) before the application’s autoloader. The timing and memory benchmarks below are historical measurements of v0.1.0. They have not been repeated for v0.4.0.

**Unreleased preview.** The combined documentation and conversion build contains 2,771 package files (9,919,442 bytes) before autoload generation. These counts measure the unpacked files. No new timing results are implied.

When a field already identifies its type, call that type directly. On the same prefixed German VAT input, php-stdnum 0.1.0 took **1.18 µs** for a warm `Vat::isValid()` call, **45.4 µs** for German-scoped detection and **1.96 ms** for unrestricted detection. Detection tries the types in scope, constructs candidates and ranks the matches. [Choosing a detection scope](usage.md#detect-possible-types)

These measurements use the published **0.1.0** distribution, 64-bit PHP **8.4.27** CLI, Composer **2.10.3** and an Intel Core i7-14700HX pinned to logical CPU 10 on Ubuntu 24.04.5 LTS (x86-64). Warm and memory tables below use CLI OPcache enabled. JIT and the OPcache file cache were disabled. Results depend on input, PHP configuration and hardware.

## Installed footprint

The package requires 64-bit PHP `^8.3`, ctype and JSON. The production-only consumer installed **zero additional Composer packages** and used Composer’s ordinary PSR-4 autoloader.

| 0.1.0 artifact | Files | Size |
| --- | ---: | ---: |
| GitHub distribution ZIP served for the Packagist reference | 1 | 2.92 MiB |
| Installed package | 2,598 | 8.01 MiB |
| Entire `vendor/` tree, including the Composer loader | 2,611 | 8.05 MiB |

Installed sizes sum regular-file lengths (1 MiB = 1,048,576 bytes). The measured ZIP was 3,057,138 bytes, SHA-256 `4c8a55346f1c858cac437ceef4be171740b8dafe09cf4ee426467b0105981026`. The runner checks every installed package file against the ZIP at the release’s distribution URL. [Measured distribution](https://api.github.com/repos/php-stdnum/php-stdnum/zipball/0b32dfba27c383e96fd97a0f2f85e5b8bfddee9f)

## Warm operations

Median µs per checked `isValid()` call. Each column uses a separate input and rejection path.

| 0.1.0 type | Compact valid | Formatted valid | Bad checksum | Wrong length | Bad character | Bad component or date |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| ISBN-13 | 1.36 | 1.52 | 3.07 | 2.06 | 1.94 | 2.16 (ISMN prefix) |
| German VAT | 1.12 | 1.35 | 2.72 | 4.27 | 2.00 | — |
| German IBAN | 2.09 | 2.22 | 3.80 | 2.35 | 2.48 | 2.29 (unknown country) |
| Romanian IBAN | 2.36 | 2.51 | 4.08 | 2.37 | 2.49 | — |
| Romanian CNP | 5.20 | 5.52 | 6.72 | 2.03 | 2.06 | 3.06 (date), 5.86 (county) |

A short German VAT input costs more here than a valid one. Its length guard checks for a declared unsupported identifier class before it returns the typed failure. For CNP the short and non-digit fixtures both produce the format reason. The runner checks each fixture’s reason before timing the boolean call. [German VAT implementation at 0.1.0](https://github.com/php-stdnum/php-stdnum/blob/v0.1.0/src/DE/Vat.php)

| 0.1.0 operation | Median | p95 of batch means |
| --- | ---: | ---: |
| ISBN-13 `parse()`, compact input | 1.30 µs | 1.37 µs |
| ISBN-13 `parse()->compact()`, formatted input | 1.47 µs | 1.51 µs |
| ISBN-13 `check()`, valid / wrong checksum | 1.28 / 2.83 µs | 1.32 / 2.91 µs |
| Mask a parsed ISBN-13 / print a parsed Romanian IBAN with spaces | 0.34 / 0.36 µs | 0.35 / 0.38 µs |
| Age in years from a parsed CNP at a fixed date | 0.48 µs | 0.49 µs |
| Seeded `fake()->compact()`, ISBN-13 / Romanian IBAN / CNP | 4.90 / 10.7 / 57.6 µs | 4.96 / 11.2 / 60.2 µs |
| Prefixed German VAT, direct / country scope / VAT kind scope | 1.18 / 45.4 / 221 µs | 1.22 / 48.6 / 228 µs |
| Same German input, unrestricted scope | 1.96 ms | 2.09 ms |
| Ambiguous Austrian IBAN and LEI, unrestricted scope | 1.90 ms | 2.09 ms |
| Stream 1,000 / 10,000 mixed values | 3.44 / 34.3 ms per batch | 3.48 / 35.6 ms per batch |

Parsing constructs a value object. The formatting and age rows reuse an existing object. Generation includes reading the canonical result. Each generator uses seed 42 and the reference instant 2026-06-15 12:00 UTC. The expected strings come from deterministic generation fixtures. For the prefixed VAT value, the country scope returns VAT and W-IdNr, the VAT scope returns VAT, and the unrestricted scope also returns EORI. The Austrian control satisfies both IBAN and LEI with no unique best candidate. [Generation fixtures](generation.md#reproduce-a-failed-fixture) · [IBAN and LEI ambiguity test](../../tests/Detection/GlobalLeiAmbiguityTest.php)

The stream repeats eight prepared inputs, two per type. Four pass. The others have an ISBN checksum error, short German VAT, malformed IBAN or invalid CNP date. The loop retains a count and verifies 500 or 5,000 accepted values. Timings cover processing the batch in memory. An import that reads CSV, logs diagnostics, stores objects or writes a database has additional costs.

## First use

Median across 20 fresh PHP processes per operation, with the OS file cache warm. Only the empty-process row includes launch through exit. Each other row times the specified operation inside PHP. Validation and registry initialization start after Composer autoload in independent processes.

| 0.1.0 operation | CLI OPcache off | CLI OPcache on |
| --- | ---: | ---: |
| Launch and exit empty CLI | 10.8 ms | 12.9 ms |
| Require `vendor/autoload.php` | 0.72 ms | 1.77 ms |
| First successful direct German VAT validation | 0.62 ms | 1.27 ms |
| First `Registry::all()` | 2.80 ms | 3.85 ms |

Each OPcache-enabled CLI process builds its own bytecode cache. A persistent PHP-FPM pool can reuse cached code across requests and requires a separate deployment measurement.

## Memory and class loading

The stages below run in order in a fresh process. Heap and process figures are medians of three runs. “Peak added” measures the highest used PHP heap during that stage minus the used heap immediately before it. The two counts show newly declared classes and newly included vendor files at each step, measured in a separate process.

| 0.1.0 stage, CLI OPcache on | Used heap (KiB) | Peak heap (KiB) | Peak added (KiB) | Reserved heap (MiB) | RSS (MiB) | New classes / files |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Probe before autoload | 367 | 367 | 0 | 2 | 19.27 | 0 / 0 |
| Composer autoload | 372 | 577 | 210 | 2 | 19.75 | 3 / 7 |
| Direct German VAT | 375 | 488 | 116 | 2 | 19.86 | 4 / 11 |
| Also ISBN-13, DE and RO IBAN, CNP | 499 | 723 | 347 | 2 | 20.28 | 17 / 21 |
| Initialize registry | 499 | 1,926 | 1,427 | 4 | 21.85 | 1 / 2 |
| Detect in Germany | 778 | 1,289 | 789 | 4 | 22.95 | 33 / 36 |
| Detect across all 606 selectors | 8,081 | 8,179 | 7,401 | 10 | 47.36 | 1,203 / 1,209 |
| Stream 1,000 values | 8,087 | 8,161 | 74 | 10 | 47.38 | 1 / 1 |
| Stream 10,000 values | 8,087 | 8,094 | 7 | 10 | 47.38 | 0 / 0 |

Composer included its loader and two package function files. Direct VAT then loaded the VAT class, contracts and helpers. Using the three additional identifier types loaded the IBAN profile table. Only the registry stage included the generated registry manifest. An unrestricted scan subsequently loaded implementations and supporting classes across the inventory. The first mixed batch also loaded the German VAT exception. Installing the full package leaves these files available for selective loading. The runner lists their names in `loads-on.json` and `loads-off.json`.

PHP used heap counts live PHP allocations. Reserved heap includes pages the PHP allocator keeps. Peaks reset before each stage, and each stream starts with its eight-row fixture prepared. Linux `VmRSS` includes resident native and shared mappings, including resident OPcache pages. The runner records cumulative process high-water (`VmHWM`) separately. At the final stage both RSS and high-water reached 47.38 MiB on this run. These figures describe a process already warmed by the preceding stages. OPcache’s configured shared capacity and installed disk bytes are separate measures.

## Reproduce the measurements

Use a normal Git clone containing the benchmark and the annotated `v0.1.0` tag. The distribution omits development tools. On Linux, use Python 3.10+, Git, Composer 2 (PHP script or PHAR), and a 64-bit PHP CLI with ctype, JSON and Zend OPcache available. Allow HTTPS access to Packagist and GitHub, at least 1 GiB of available memory and 2 GiB free disk space plus room for the workspace.

```sh
git clone https://github.com/php-stdnum/php-stdnum.git
cd php-stdnum
python3 tests/Performance/run.py release ../stdnum-perf --php php8.4
```

Choose a new directory outside the clone for each run. The runner selects the first allowed logical CPU, or accepts `--cpu N`. For a fixture and instrumentation smoke check, add `--smoke` and choose another new directory. Smoke exercises every case with two repetitions and one timed invocation per warm workload.

The runner installs exactly `php-stdnum/php-stdnum:0.1.0` in a fresh production consumer. It checks Packagist, the tag commit, Composer lock and installed metadata, distribution contents and the loaded class paths. Its `summary.json` records the release reference, lock and archive digests, effective PHP settings, footprint, memory, and timings for both CLI OPcache settings.

Each full timing row has 20 independent process observations per cache setting. The runner alternates cache order and rotates workload order. Fixtures and expected outcomes are prepared before timing. Each fresh warm worker preflights the scopes, warms each operation for 1–50 invocations and times a checked batch with a monotonic clock. Direct and presentation cases use 2,000 calls, generation 1,000, country and VAT-kind detection 120 and 80, unrestricted scans 10, and streams three complete batches. Timings include loop, callable and result-check overhead. The output reports the median, median absolute deviation and nearest-rank p95. Warm p95 describes variation across process-level batch means. For example, country detection had a median of 45.4 µs, a median absolute deviation of 2.7 µs and a p95 of 48.6 µs. All reference repetitions completed and none were excluded.

The inputs exercise selected structural rules and generation contracts. Use the per-identifier references for validation evidence and measure a representative application workload for deployment planning. [Identifier references](../reference/README.md) · [Benchmark workload definitions](../../tests/Performance/release-workloads.php)
