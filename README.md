# php-stdnum

php-stdnum is a PHP library for validating, normalizing, formatting and detecting standardized identifiers, including personal identification numbers, tax and VAT numbers, company registration numbers, IBANs, payment card numbers, passport numbers, ISBNs and postal codes.

It supports 606 identifier types and provides deterministic test-data generators for 594 of them. The core works offline with documented validation rules, typed errors and no third-party runtime dependencies.

Optional integrations are available for Laravel, Symfony, Doctrine and FakerPHP.

[Documentation website](https://php-stdnum.org/) · [Search the identifier catalogue](https://php-stdnum.org/identifiers.html) · [Browse the inventory](IDENTIFIERS.md)

## Installation

Requires 64-bit PHP `^8.3` with the ctype and json extensions. Tested on PHP 8.3–8.6.

```sh
composer require "php-stdnum/php-stdnum:^0.3.0"
```

Upgrading from `^0.2` requires changing the constraint. [Review message and fallback changes](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/compatibility.md#upgrading-validation-messages-from-v021) before updating snapshots or custom templates.

## Quick start

Save this as `example.php` beside your application's `composer.json` and run `php example.php`. This ISBN-10 is a worked example from RFC 3187.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\GenericInvalidReason;
use Stdnum\Global\Isbn10;

$book = Isbn10::parse('0-395-36341-1');
echo $book->compact(), PHP_EOL;             // 0395363411
echo $book->toIsbn13()->compact(), PHP_EOL; // 9780395363416

$reason = Isbn10::check('0-395-36341-2');
var_dump($reason === GenericInvalidReason::InvalidChecksum); // bool(true)
```

Use the PHP class for the field you expect. The inventory pairs each class with its local name, purpose and selector, such as `global.isbn10` for integrations. [Shared API](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/api.md) · [ISBN conversions](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publication-examples.md#international-standard-book-numbers)

For fields such as bank codes, registration years and encoded birth dates, start with the [field examples](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/usage.md#read-an-encoded-field). [Personal requirements](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/api.md#comparing-personal-fields) let applications compare a civil date, age or sex after parsing and handle an unavailable reading separately.

| When you need | Call | Result |
| --- | --- | --- |
| A yes/no answer | `Isbn10::isValid($input)` | Boolean |
| The validated value | `Isbn10::parse($input)` | Immutable object, or an exception with a typed `$reason` |
| A value only on success | `Isbn10::tryParse($input)` | Object or `null` |
| The first failed check | `Isbn10::check($input)` | A typed reason, or `null` on success |
| Canonical text or a display form | `$book->compact()`, `$book->format($format)` | String, preserving significant zeros |

## Detect possible types

If an import mixes several identifier types, supply the scope you expect. Here the field contains an international publication identifier.

```php
use Stdnum\Detection\Scope;
use Stdnum\Stdnum;

$matches = Stdnum::detect('0-395-36341-1', Scope::global());
echo $matches->best()?->id, PHP_EOL; // Stdnum\Global\Isbn10
```

`all()` lists the candidates, ranked by the checks each passed. `best()` returns `null` for no match, a tie for first place, or an all-types scan spanning multiple jurisdictions. [Choosing a scope](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/usage.md#detect-possible-types)

## Generate test data

A fixed seed reproduces the same native value. For date-dependent types, also supply a fixed `now`.

```php
use Stdnum\Global\Isbn10;

echo Isbn10::fake(seed: 42)->compact(), PHP_EOL; // 064861526X
```

For FakerPHP, install `composer require --dev fakerphp/faker` and register the provider on your generator. The formatter returns the same native object type.

```php
use Faker\Factory;
use Stdnum\FakerPHP\IdentifierProvider;

$faker = Factory::create();
$faker->addProvider(new IdentifierProvider());
echo $faker->stdnumIdentifier('global.isbn10', seed: 42)->compact(), PHP_EOL; // 064861526X
```

Generated values can repeat or coincide with real identifiers. Each type documents whether its generator constructs a pattern, satisfies a control calculation or draws from published specimens. [Native generation](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/generation.md) · [FakerPHP](https://github.com/php-stdnum/php-stdnum/blob/main/docs/integrations/fakerphp.md)

## Localized validation messages

Version 0.3.0 includes 76 locales across 73 primary language codes, covering all 24 official EU languages. [Plain PHP](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/localization.md) needs no additional dependencies. Laravel and Symfony use their native translators.

```php
$reason = Stdnum\Global\Isbn10::check('0-395-36341-2');
if ($reason !== null) {
    echo (new Stdnum\Localization\ValidationMessages('ro'))->message($reason);
    // Suma de control a identificatorului este incorectă.
}
```

The additional translations were AI-drafted and independently AI-reviewed. Fluent human review remains outstanding, and [corrections are welcome](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/translations.md).

## Framework integrations

| Guide | What it provides |
| --- | --- |
| [Laravel](https://github.com/php-stdnum/php-stdnum/blob/main/docs/integrations/laravel.md) | Form Request rules, Eloquent casts and HTTP resources with optional masking |
| [Symfony](https://github.com/php-stdnum/php-stdnum/blob/main/docs/integrations/symfony.md) | Validator constraints, editable Form fields and opt-in Serializer support |
| [Doctrine](https://github.com/php-stdnum/php-stdnum/blob/main/docs/integrations/doctrine.md) | Named DBAL types, ORM field mappings and optional DoctrineBundle configuration |

## Validation and privacy

Tests use authoritative specifications and published examples where available. For some types, they also check issued organization identifiers from official registers.

A successful offline parse confirms the documented structure. Issuance, ownership, authenticity and current registration require separate evidence. The optional VIES client checks online whether an eligible VAT number is registered for cross-border transactions within the EU. [What validation establishes](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/limitations.md) · [Online verification](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/online-verification.md)

Registered identifiers expose their canonical text through string conversion, JSON and the standard framework adapters. Select a masked presentation explicitly for receipts, screens and API responses. Applications control access, storage and disclosure. [Serialization and disclosure](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/serialization.md)

## Documentation and project policies

- [Documentation contents](https://github.com/php-stdnum/php-stdnum/blob/main/docs/README.md) · [Installation and compatibility](https://github.com/php-stdnum/php-stdnum/blob/main/docs/guide/compatibility.md)
- [Identifier rules and sources](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/README.md) · [API reference](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/api.md) · [Rules with incomplete evidence](PROVENANCE.md)
- [Contributing](https://github.com/php-stdnum/php-stdnum/blob/main/CONTRIBUTING.md) · [Security reporting](https://github.com/php-stdnum/php-stdnum/blob/main/SECURITY.md) · [MIT license](LICENSE) · [Third-party notices](NOTICE.md)

Project-owned code is licensed under MIT. Bundled third-party data retain their source-specific terms and attribution. [Notices](NOTICE.md) · [File-level licenses](REUSE.toml)
