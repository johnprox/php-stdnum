# php-stdnum documentation

Start with the [installation and quick start](../README.md#installation). To find the right PHP class or framework selector for a field, search the [identifier inventory](../IDENTIFIERS.md) by country, local name, abbreviation or purpose.

For copyable examples, open [PHP identifier recipes](guide/recipes.md). Try [validating EU VAT](guide/recipes.md#validate-an-eu-vat-number), [normalizing and masking](guide/recipes.md#normalize-before-storage-and-mask-for-display), [checking a Romanian CNP](guide/recipes.md#check-a-romanian-cnp) or [showing an error in French](guide/recipes.md#display-a-validation-error-in-french).

## Guides

New to this vocabulary? Start with [API concepts](reference/api.md#concepts) for selectors, classes and detection.

| Guide | Use it to |
| --- | --- |
| [Using identifiers](guide/usage.md) | [Import CSV fields](guide/usage.md#import-identifiers-from-a-csv), [read encoded fields](guide/usage.md#read-an-encoded-field) and handle ambiguous matches |
| [Read encoded components](guide/components.md) | Extract [bank and branch codes](guide/components.md#extract-a-bank-or-branch-code-from-an-iban), company, document and historical fields |
| [Birth dates, civil age and personal requirements](guide/personal-requirements.md) | Compare a known date, age range or encoded sex and [handle an uncertain century](guide/personal-requirements.md#handle-an-ambiguous-century) |
| [Relationships and conversions](guide/relationships.md) | [Compare imported fields](guide/relationships.md#compare-imported-fields), construct related identifiers and review supported directions |
| [Localized validation messages](guide/localization.md) | Display typed reasons, choose a [locale](development/translations.md#bundled-locales) and override application text |
| [Native generation](guide/generation.md) | [Reproduce a fixture](guide/generation.md#reproduce-a-failed-fixture) with a seed, a reference date and type-specific options |
| [Presentation and serialization](guide/serialization.md) | Choose masked or canonical output and control disclosure across application boundaries |
| [Online verification](guide/online-verification.md) | [Onboard a supplier](guide/online-verification.md#onboard-a-supplier) and handle an undetermined VIES result |
| [Installation and compatibility](guide/compatibility.md) | Check PHP and framework requirements or upgrade from [v0.5.0](guide/compatibility.md#upgrading-from-v050) or [v0.4.0](guide/compatibility.md#upgrading-from-v040) |
| [Performance and memory](guide/performance.md) | Check the v0.5.1 footprint and compare historical timing measurements |

### Conversion guides by subject

- [European business and VAT](guide/european-business.md), [EORI](guide/eori.md) and [SEPA creditor identifiers](guide/sepa.md)
- [Americas and Australia](guide/americas-and-australia.md) and [Asia and Africa](guide/asia-and-africa.md)
- [Trade, publishing and equipment](guide/global-relationships.md) and [postal and passport fields](guide/address-relationships.md)

<a id="integrations"></a>

## Optional integrations

- [Laravel](integrations/laravel.md) covers validation rules, Eloquent casts, HTTP resources and factories.
- [Symfony](integrations/symfony.md) covers standalone validation, bundle configuration, forms and serialization.
- [Doctrine](integrations/doctrine.md) covers DBAL type registration, ORM mappings, DoctrineBundle and schema changes.
- [FakerPHP](integrations/fakerphp.md) shows how to register php-stdnum’s provider explicitly, select a generator and reproduce a fixture.

## Reference

- [Identifier rules and authoritative sources](reference/README.md) by jurisdiction and subject
- [API contracts](reference/api.md) for parsing, [personal comparisons by selector](reference/api.md#comparing-personal-fields), formatting, detection and typed failures
- [Generation by identifier](reference/faker-quality.md) for what each native generator constructs
- [Known limitations](reference/limitations.md) and the [register of rules with incomplete evidence](../PROVENANCE.md)
- [Identifier catalogue and known unsupported types](../IDENTIFIERS.md)

## Development

- [Contributing](../CONTRIBUTING.md) and [research methodology](development/research.md) for a first change or an identifier rule
- [Translation contributions](development/translations.md) for message context, editorial review and catalogue generation
- [Architecture](development/architecture.md) for shared mechanisms, registry design and deterministic generation
- [Testing and verification](development/testing.md) for local development and maintainer checks
- [Roadmap](development/roadmap.md) and [release maintenance](development/releasing.md)
- [Security reporting](../SECURITY.md), [code of conduct](../CODE_OF_CONDUCT.md), [license](../LICENSE) and [third-party notices](../NOTICE.md)
