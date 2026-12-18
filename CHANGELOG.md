# Changelog

Changes follow [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Added

- Call the new [component methods](docs/reference/api.md#discover-encoded-components) explicitly. Ordinary Symfony ObjectNormalizer discovery keeps its previous keys. Review custom field discovery and [serializer ordering](docs/guide/serialization.md).
- Read encoded dates, sex, registration fields and routing codes on supported identifiers. Individual guides explain partial dates, historical ranges and artificial numbers. See the [inventory](IDENTIFIERS.md).
- Read account components on Czech, Spanish, Norwegian and New Zealand accounts, distinguish address profiles on Bitcoin and access scheme-specific fields on tax and document identifiers.
- Compare birth dates, inclusive ages and encoded sex in [plain PHP](docs/reference/api.md#comparing-personal-fields), Laravel and Symfony. Applications can distinguish a mismatch from an unavailable reading in all 76 locales. Fluent review of the two new messages remains open.
- Constrain eleven more [native generators](docs/guide/generation.md) by age. Chinese RIC and Estonian isikukood also accept an explicit birth date and encoded sex. South African identity numbers accept an encoded sex option.

### Upgrade notes

- Isolate [Symfony validator caches](docs/integrations/symfony.md#cached-constraints) per release or clear and rebuild them with the destination version on upgrade and rollback. Restart workers before taking requests. On Symfony 6.4 and 7.4 this applies even to compiled `Identifier` constraints without requirements. Stale metadata can skip new checks. Serialized policies can contain sensitive expected values.

## [0.3.0] - 2026-12-18

Display validation failures in the reader’s language in plain PHP, Laravel or Symfony. To upgrade from v0.2.1, run `composer require "php-stdnum/php-stdnum:^0.3.0"`. Composer keeps `^0.2` below 0.3.0. Review custom messages and text snapshots. Continue to use typed reasons and violation codes for application logic.

### Added

- Present typed validation failures in plain PHP with the optional, immutable [ValidationMessages API](https://github.com/php-stdnum/php-stdnum/blob/v0.3.0/docs/guide/localization.md). Supply partial overrides or your own locales without adding runtime dependencies.
- Use 76 bundled locales across 73 primary language codes, including all 24 official EU languages, in plain PHP, Laravel and Symfony. Dedicated Romanian CNP integrations can load translations independently. The 74 additional translations were AI-drafted and independently AI-reviewed. Fluent human review remains outstanding, and [corrections are welcome](https://github.com/php-stdnum/php-stdnum/blob/v0.3.0/docs/development/translations.md#review-and-corrections).

### Changed

- English CNP messages now describe required sex and calculated age. Laravel localizes `:requirement` even in custom messages. `CnpServiceProvider::MESSAGE` keeps its original value while the provider uses a private default marker. Direct `CnpRule::failureMessage()` calls retain legacy English except for size refusals.
- Symfony's bundled CNP messages in the `validators` domain omit `{{ reason }}` and `{{ expected_gender }}` from display. Both parameters remain available to application translations. Set the same domain on standalone Validator builders. Without a usable catalogue the injected validator falls back to legacy English and Serializer reads the generated English XLIFF. [Upgrade notes and fallback behavior](https://github.com/php-stdnum/php-stdnum/blob/v0.3.0/docs/guide/compatibility.md#upgrading-validation-messages-from-v021)

### Fixed

- Clarify validation refusals, Resource input errors and Romanian checksum wording. Applications can continue to override the original Symfony phrases. Without a catalogue, literal Form and CNP paths retain the original English text.
- Laravel validation defaults now use a neutral field label when framework interpolation could expose submitted data. Keep Laravel patched and review custom messages and application logging.

## [0.2.1] - 2026-12-08

### Fixed

- Italian Codice Fiscale now returns `VALLECROSIA AL MARE` for birthplace code `L599` following the official rename on 14 May 2026. The updated label also applies to births before the rename. Existing fiscal codes retain their validity and canonical form. [PR #12](https://github.com/php-stdnum/php-stdnum/pull/12)

## [0.2.0] - 2026-12-04

This release corrects how Romanian CNPs handle birth dates and age, and how four other identifiers use the reference date during detection. Applications that derive dates, make age-based decisions or rely on a unique detection match should review the [county-code migration guide](https://github.com/php-stdnum/php-stdnum/blob/v0.2.0/docs/reference/ro.md#migrating-county-code-handling-from-v010).

### Fixed

- Romanian CNP age uses the local calendar date of an explicit reference, including throughout the birthday. With no reference, the current UTC day applies. The procedural, Laravel and Symfony age checks use one reference for parsing and age calculation. [Issue #5](https://github.com/php-stdnum/php-stdnum/issues/5) · [PR #6](https://github.com/php-stdnum/php-stdnum/pull/6)
- Detection forwards its resolved reference to Chinese resident identity cards, South Korean resident registration numbers, Mexican CURPs and Taiwanese tax codes. Direct validation and the ranking algorithm keep their existing behaviour. [Issue #7](https://github.com/php-stdnum/php-stdnum/issues/7) · [PR #8](https://github.com/php-stdnum/php-stdnum/pull/8)
- Romanian CNP county code 47 now follows ordinary date validation. Otherwise-valid values previously rejected by the historical cutoff may pass. Code 48 retains its admission boundary and earlier-century fallback. Native generation for explicit 47 and 48 still ends on 3 August 1979 and requires the requested birth date to parse back exactly. [Issue #9](https://github.com/php-stdnum/php-stdnum/issues/9) · [PR #10](https://github.com/php-stdnum/php-stdnum/pull/10)

### Compatibility and migration

- A county-47 CNP with sex category 7 or 8 can resolve to a different birth century. At 4 December 2026 UTC, synthetic `7080615471238` yields 15 June 2008 (age 18) as its preferred date. In v0.1.0 it yielded 15 June 1908 (age 118). Review cached or persisted birth dates, ages and decisions that use them. Canonical digits, serialized field layouts and geographic metadata are unchanged.
- Detection credits county 48 with checksum and embedded-date evidence. A previously unique top candidate can now tie, in which case `best()` returns `null`. A constrained foreign-resident fixture request for county 47 can now fail if the inferred century changes the requested date. [Examples and migration steps](https://github.com/php-stdnum/php-stdnum/blob/v0.2.0/docs/reference/ro.md#migrating-county-code-handling-from-v010)

### Documentation and maintenance

- Added searchable catalogue links, callable examples for IBAN, CNP, ISBN and Swiss AHV, and worked guides for EU supplier onboarding, CSV imports and seeded fixtures. [PR #2](https://github.com/php-stdnum/php-stdnum/pull/2)
- Documented reproducible performance, memory and installed-footprint measurements for **v0.1.0**. [Performance guide](https://github.com/php-stdnum/php-stdnum/blob/v0.2.0/docs/guide/performance.md) · [PR #4](https://github.com/php-stdnum/php-stdnum/pull/4)
- Refreshed upstream coverage mappings and pinned fixture download tooling. Updated the GitHub release action. [PR #3](https://github.com/php-stdnum/php-stdnum/pull/3) · [PR #1](https://github.com/php-stdnum/php-stdnum/pull/1)

### Installation and upgrade

Install v0.2.x, or update an existing application's `^0.1.0` requirement to allow the new minor version, with `composer require "php-stdnum/php-stdnum:^0.2.0"`.

[Full changelog from v0.1.0 to v0.2.0](https://github.com/php-stdnum/php-stdnum/compare/v0.1.0...v0.2.0)

## [0.1.0] - 2026-12-03

### Added

- Validate, parse and format 606 standardized identifiers on 64-bit PHP 8.3, 8.4, 8.5 and 8.6. The core requires no third-party packages. [Identifier inventory](IDENTIFIERS.md)
- Inspect typed reasons for invalid input, normalize identifiers to canonical text and rank possible matches within an explicit country, region or kind.
- Generate deterministic test data for 594 identifiers with native Fakers. The inventory describes each generation domain and the 12 validator-only contracts.
- Use Laravel validation, Eloquent casts and HTTP resources, Symfony validation, Forms and Serializer, and Doctrine DBAL types. FakerPHP applications can register an optional provider.
- Read and store registered identifiers canonically through native PHP and framework integrations. Select a mask explicitly for display. Validation errors and diagnostic surfaces retain their input protections.
- Check eligible VAT registrations with an optional VIES client. Offline validators document their source rules, scope and known limitations. [Provenance register](PROVENANCE.md)

[Unreleased]: https://github.com/php-stdnum/php-stdnum/compare/v0.3.0...main
[0.3.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/php-stdnum/php-stdnum/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/php-stdnum/php-stdnum/releases/tag/v0.1.0
