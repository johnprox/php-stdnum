# Changelog

Changes follow [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.5.1] - 2026-12-23

### Changed

- The [conversion guide](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/european-business.md) explains when a French VAT number yields no SIREN and which fields to keep for a reverse conversion. The [VIES guide](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/online-verification.md) distinguishes a negative registration result from an inconclusive check. Neither proves a number is malformed.
- Review snapshots of registry explanations and the generation catalogue. The wording now distinguishes what validators accept from what generators produce. Validation, detection, conversions, seeded output and localized messages are unchanged.

### Fixed

- The internal Italian tax code helper now passes one byte to `ord()` even when tests call it with invalid arguments. Normal validation already supplied one byte.

### Testing

- Privacy tests report PHP deprecations while continuing to inspect exception traces. CI now runs the PHP 8.6 suite with Illuminate 13 and tests a Laravel 13 application on PHP 8.6.

### Upgrade notes

If `composer.lock` pins v0.5.0 and your constraint is `^0.5.0`, run `composer update php-stdnum/php-stdnum`. Review and commit the updated lock file.

## [0.5.0] - 2026-12-22

Extract a French company’s SIREN from an establishment’s SIRET. To reconstruct the SIRET, keep the five-digit NIC, including its leading zeros.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FR\Siret;

$site = Siret::parse('001 234 566 00014');
$company = $site->toSiren();
echo $company->value(), PHP_EOL; // 001234566
echo $company->toSiret($site->nic)->value(), PHP_EOL; // 00123456600014
```

### Added

- The [conversion guide](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/relationships.md) covers 302 new operations and 317 in total. Directions and representations count separately. One method can serve several profiles. Examples include national and EU VAT numbers, customs records, IBANs and domestic accounts, securities, trade items and publication identifiers.
- Compare SEPA creditor identifiers independently of the business code and construct related test fixtures. Review Eurostat correspondences between NACE editions. A class can have zero, one or several matches.
- Paraguay’s `Cedula::toRuc()` supports the numeric civil series below 50,000,000. It returns `null` for the separate higher series.
- North Macedonia’s `Jmbg::toEdb()` requires explicit citizenship. Only `Iso::MK` enables the citizen route.

Conversions run offline when you call them. Some require extra context or return `null` for a valid source. A structural match cannot establish registration, ownership or citizenship. The core still has 606 identifier types, 594 native generators and no third-party runtime dependencies.

### Changed

- IMEI objects now omit digits from `print_r()` and `var_dump()`, including after conversion from MEID. Explicit value access, string conversion, JSON, native serialization and `var_export()` still expose the digits.

### Documentation

- Try the [PHP recipes](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/recipes.md) for validation, encoded fields and personal requirements. Expanded examples cover registry queries, ambiguous detection, localized errors, offline VIES testing and [Laravel, Symfony, Doctrine and FakerPHP](https://github.com/php-stdnum/php-stdnum/blob/main/docs/README.md#integrations).
- The maintainer reviewed all 52 validation messages in both English and Romanian for v0.4.0. All 76 catalogues are unchanged. [Community review](https://github.com/php-stdnum/php-stdnum/issues/16) remains open for the other 74 locales.

### Upgrade notes

Composer keeps `^0.4` below 0.5.0. Run `composer require "php-stdnum/php-stdnum:^0.5.0"` and follow the [upgrade guide](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/compatibility.md#upgrading-from-v040). Review any tests that capture IMEI diagnostics.

## [0.4.0] - 2026-12-19

Read fields encoded in an identifier and check personal requirements after parsing. The core still works offline with 606 registered types, 594 native generators and no third-party runtime packages.

### Added

- Read [components](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/api.md#discover-encoded-components) on 159 types with new methods. Examples include bank and branch codes in IBANs, company registration fields, document controls and partial dates. Availability depends on layout and period. The [inventory](https://github.com/php-stdnum/php-stdnum/blob/main/IDENTIFIERS.md) marks all 189 types with semantic access.
- Compare a birth date, inclusive age bounds or encoded sex in [plain PHP](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/api.md#comparing-personal-fields), Laravel and Symfony. A known mismatch and an unavailable reading have distinct outcomes and messages in all [76 locales](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/translations.md#bundled-locales). Fluent review of the new translations is pending.
- Constrain eleven more [native generators](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/generation.md#optional-age-bounds) by age. Chinese RIC and Estonian isikukood also accept an explicit birth date and encoded sex. South African identity numbers accept an encoded sex option.

### Fixed

- Ghanaian organisational TIN validation now enforces the documented ASCII alphabet in every locale. Some single-byte locales previously allowed non-ASCII bytes that could prevent JSON encoding. ASCII lowercase still normalizes to uppercase and leading zeros are preserved.
- Swiss VAT, IMO ship numbers and grouped Spanish CUPS now recognize ASCII case variants consistently, including lowercase `i` under Turkish locales. Malformed letters in ASCII fields consistently produce format errors before length or EU VAT routing checks.
- Plain PHP message overrides now recognize reserved tokens such as `:INPUT` consistently across character locales.

### Upgrade notes

- Composer keeps `^0.3` below 0.4.0. Run `composer require "php-stdnum/php-stdnum:^0.4.0"` and review the [upgrade guide](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/compatibility.md#upgrading-from-v030). The new generator arguments are optional and follow the existing ones.
- Check stored Ghanaian organisational TINs for non-ASCII bytes before upgrading. Malformed values can now fail revalidation, including during native PHP restoration.
- Call component methods explicitly. The new fields leave canonical strings and JSON unchanged. Review [serializer ordering and custom field discovery](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/serialization.md#choose-the-normalizer-deliberately). A restored [CURP](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-curp-provenance) from an older implicit detection scan can retain the original scan day.
- Isolate [Symfony validator metadata](https://github.com/php-stdnum/php-stdnum/blob/main/docs/integrations/symfony.md#cached-constraints) per release or clear and rebuild it on upgrade and rollback. Restart workers before traffic. This includes compiled plain constraints on Symfony 6.4 and 7.4. Stale mappings can skip a new policy. Protect cached requirements as personal data.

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

[Unreleased]: https://github.com/php-stdnum/php-stdnum/compare/v0.5.1...main
[0.5.1]: https://github.com/php-stdnum/php-stdnum/compare/v0.5.0...v0.5.1
[0.5.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.4.0...v0.5.0
[0.4.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.3.0...v0.4.0
[0.3.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/php-stdnum/php-stdnum/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/php-stdnum/php-stdnum/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/php-stdnum/php-stdnum/releases/tag/v0.1.0
