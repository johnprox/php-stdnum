# Installation and compatibility

```sh
composer require "php-stdnum/php-stdnum:^0.5.0"
```

## Core requirements

| Component | Requirement |
| --- | --- |
| PHP | 64-bit, Composer constraint `^8.3`. Tested on PHP 8.3, 8.4, 8.5 and 8.6. |
| Extensions | `ctype` and `json` |
| Third-party runtime packages | None for offline validation, formatting, detection, conversion and native generation |

Use `composer check-platform-reqs --no-dev` under the PHP binary that will run your application.

## Upgrading from v0.5.0

The `^0.5.0` constraint already allows v0.5.1. If your application locks v0.5.0, `composer install` keeps that version. Run `composer update php-stdnum/php-stdnum` and check the result with `composer show php-stdnum/php-stdnum`.

Review snapshots if you display registry explanations or the [generation catalogue](../reference/faker-quality.md). The wording changed. Localized validation messages and seeded identifiers are unchanged. Run your tests and commit the updated `composer.lock`. To roll back, restore the previous lock file and run `composer install`.

## Upgrading from v0.4.0

Composer keeps `^0.4` below 0.5.0. In your application, run `composer require "php-stdnum/php-stdnum:^0.5.0"` and check the resolved version with `composer show php-stdnum/php-stdnum`. Review the changes to `composer.json` and `composer.lock`, run your tests and commit both files together. To roll back, restore the previous application code, manifest and lock file, then run `composer install`.

- Call [conversions](relationships.md) explicitly. Parsing, detection and hydration do not perform them automatically. Keep any fields needed to reconstruct the original, such as a French establishment’s five-digit NIC.
- Update tests that capture `print_r()` or `var_dump()` output for IMEI objects. Both now omit the digits. Value access, string conversion, JSON, native serialization and `var_export()` still expose them.

## Upgrading from v0.3.0

Composer keeps `^0.3` below 0.4.0. To move to v0.4.x, run `composer require "php-stdnum/php-stdnum:^0.4.0"`. To go directly to v0.5.x, use `composer require "php-stdnum/php-stdnum:^0.5.0"` and also review [upgrading from v0.4.0](#upgrading-from-v040). Check the resolved version with `composer show php-stdnum/php-stdnum` and commit the updated application lock file. For a rollback, restore the previous manifest and lock together.

- **Existing calls.** The new [component methods](../reference/api.md#discover-encoded-components) are opt-in. Preserve existing positional or named calls to `fake()`. The [new generator options](generation.md#dates-and-type-specific-options) are trailing and optional. A fixed seed also needs the same options and reference day to reproduce a date-dependent fixture.
- **[Ghanaian organisational TINs](../reference/gh.md#gh-organisational-tin-provenance).** Some single-byte `LC_CTYPE` settings previously admitted non-ASCII bytes. Within the input limit, these now give `InvalidFormat` before length and series checks. Detection omits this candidate and native PHP restoration revalidates the text. Review affected records against the original source before reloading them. Valid ASCII values keep their uppercase canonical form and all zeros.
- **Other locale-sensitive inputs.** Check any saved raw Swiss VAT or IMO labels for non-ASCII substitutes for `I`. Lowercase ASCII `i` now works consistently there and in grouped Spanish CUPS. The canonical forms are unchanged. Non-ASCII bytes in an EU VAT prefix or in short GB UPN, Indian EPIC or TAN, Mauritian NID, Portuguese citizen card, Singapore FIN or NRIC and US PTIN inputs now give `InvalidFormat` consistently.
- **Plain PHP message overrides.** Review [reserved tokens](../development/translations.md#punctuation-and-visible-text) in application templates. In Turkish single-byte locales, an override containing text such as `CNP:INPUT` could previously pass validation. It now raises `InvalidArgumentException` when constructing the presenter.
- **Personal requirements.** Configure [comparisons](../reference/api.md#comparing-personal-fields) separately from parsing. Decide how to handle insufficient evidence, such as a date with no definitive century. Both a mismatch and an unavailable reading fail a requested framework check. Review [message overrides](localization.md#display-a-contextual-comparison) for the two new outcomes.
- **Stored values.** Canonical text, JSON and database columns carry no extra fields. Check custom serializers that enumerate methods and keep expected personal details out of diagnostics. Native PHP restoration revalidates the object. An older [CURP](../reference/mx.md#mx-curp-provenance) from an implicit detection scan can retain the original scan day. A fresh implicit scan supplies no bound for date extraction.
- **Symfony deployments.** On upgrade and rollback, [isolate or rebuild validator metadata](../integrations/symfony.md#cached-constraints) with the destination release. Include shared pools and compiled mappings. Restart workers and check a known policy failure before serving traffic. Stale metadata can silently skip a newly configured requirement.

## Upgrading validation messages from v0.2.1

Composer keeps `^0.2` below 0.3.0. To move specifically to v0.3.x, run `composer require "php-stdnum/php-stdnum:^0.3.0"`. For later versions, also review the changes in [v0.4.0](#upgrading-from-v030) and [v0.5.0](#upgrading-from-v040) up to your target version.

Version 0.3.0 adds [optional plain PHP messages](localization.md) and expands the native framework catalogues. No new runtime package is required. Review text snapshots and any custom messages that mix languages. Keep program decisions tied to typed reasons and violation codes. Validation, normalization, generation, exception contracts, FakerPHP, Doctrine and VIES behavior are unchanged.

- **[Laravel](../integrations/laravel.md#messages-and-reasons)** now uses a neutral field label in default validation messages when framework interpolation could expose submitted data. Keep Laravel patched and review custom messages and application logging.
- **[Laravel CNP validation](../integrations/laravel.md#dedicated-cnp-messages)** now describes the required sex and calculated age in English CNP errors. A custom string-rule message containing `:requirement` receives the localized phrase. Override the wrapper, phrases and label together where necessary. The public `CnpServiceProvider::MESSAGE` is unchanged. The provider uses a private marker for its own default. Use validation for localized errors. Direct `CnpRule::failureMessage()` calls still give legacy English for ordinary failures and localize size refusals.
- **[Symfony](../integrations/symfony.md#translation-discovery-and-application-overrides)** keeps the original English phrase keys for builder-only, Form and CNP errors. Check the `validators` domain, including on a standalone Validator builder. The dedicated CNP bundle discovers shared resources when used alone. Bundled CNP targets omit `{{ reason }}` and `{{ expected_gender }}` from display. Custom translations may still interpolate them.

Without a usable Symfony catalogue, literal keys may surface as English messages, including the original CNP reason. The injected generic validator falls back to legacy English. Serializer reads the generated English XLIFF. Test native fallback settings independently of the plain PHP locale resolver.

## Application profiles

Install the framework components your application uses. The table records the combinations exercised by php-stdnum. Upstream projects publish their own support policies.

| Integration | Locally tested combinations | PHP 8.6.0 coverage |
| --- | --- | --- |
| [Laravel](../integrations/laravel.md) | Laravel 12 on PHP 8.3–8.5 and Laravel 13 on PHP 8.3–8.6 | Laravel 13.46.0 |
| [Symfony](../integrations/symfony.md) | Symfony 6.4 and 7.4 on PHP 8.3–8.5, Symfony 8.1 on PHP 8.4–8.5 and Symfony 8.2 on PHP 8.4 | FrameworkBundle, Form and Serializer 8.1.15 |
| [Doctrine](../integrations/doctrine.md) | DBAL 3.10 and 4.5 on PHP 8.3–8.5, plus DBAL 4.6.0 with ORM 3.8.0, DoctrineBundle 3.4.2 and FrameworkBundle 8.1.15 on PHP 8.4 | DBAL 4.5.1 and ORM 3.8.0 on SQLite |
| [FakerPHP](../integrations/fakerphp.md) | FakerPHP 1.24.0 and 1.24.1 | Both versions |

The [Laravel support policy](https://laravel.com/docs/13.x/releases#support-policy) lists PHP 8.2–8.5 for Laravel 12 and PHP 8.3–8.6 for Laravel 13 (checked December 23, 2026). The [local application matrix](../development/testing.md#local-application-matrix) covers all seven pairs within the library's PHP range. Its extra PHP 8.4 profile checks Laravel 13 with FakerPHP 1.24.1. The [library test jobs](../development/testing.md#ordinary-checks) select individual Illuminate components for development. The core requires no framework.

 Laravel 11 retains legacy code compatibility outside the supported matrix. The Composer conflict floor admits Laravel 10, which has no qualified release profile.

The supported Symfony component families are 6.4, 7 and 8. Symfony 8 requires PHP 8.4 or newer. Choose matching component versions for the application. Forms, Serializer and Doctrine each have their own activation settings.

Doctrine uses DBAL `^3.10 || ^4.5` with optional ORM 3 and compatible DoctrineBundle. DoctrineBundle 3 requires PHP 8.4 or newer. SQLite and selected PostgreSQL and MariaDB configurations have been tested. Oracle MySQL remains unverified. The standard DoctrineBundle connection-local type provider is supported. Custom replacement providers are unsupported. The guard rejects wrong-class resolution and prohibited aliases. Missing registrations can instead produce an unknown-type error during conversion. Consult the integration guide for configuration and schema limits. [Doctrine setup](../integrations/doctrine.md) · [Exact host combinations](../../tests/Integration/run-host-matrix.py)
