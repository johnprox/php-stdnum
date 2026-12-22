# PHP identifier recipes

Start with the [installation and quick start](../../README.md#installation). Run each example in its own PHP file beside `composer.json`. Use strings for input, even when the field contains only digits. These examples use synthetic data or the published ISBN illustration from [RFC 3187](https://www.rfc-editor.org/rfc/rfc3187.html). Keep fixtures out of live services.

[VAT and VIES](#validate-an-eu-vat-number) · [SIRET to SIREN](#extract-a-siren-from-a-siret) · [Storage and masking](#normalize-before-storage-and-mask-for-display) · [Romanian CNP](#check-a-romanian-cnp) · [French errors](#display-a-validation-error-in-french) · [More examples](#find-a-worked-example)

## Validate an EU VAT number

Use `Stdnum\EU\Vat` for a field that includes the member state's prefix. A supplier form can parse the input once and return the typed reason from the exception. Here the second input has a changed check digit.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\InvalidVatException;
use Stdnum\EU\Vat;
use Stdnum\GenericInvalidReason;

foreach (['DE 135 792 460', 'DE 135 792 461'] as $input) {
    try {
        $vat = Vat::parse($input);
        echo $vat->compact(), PHP_EOL; // DE135792460
    } catch (InvalidVatException $error) {
        var_dump($error->reason === GenericInvalidReason::InvalidChecksum); // bool(true)
    }
}
```

Choose `Stdnum\DE\Vat` for a national German field without the prefix. For a boolean alone call `Vat::isValid($input)`. For a reason alone call `Vat::check($input)`. [Validation API](../reference/api.md#validation) · [EU VAT dispatch](../reference/eu.md#eu-vat-provenance-and-dispatch)

This local check cannot determine current cross-border registration. [VIES verification](online-verification.md#check-a-registration) is a separate, optional network call that sends the VAT number to the service. Only submit authorized values. If the answer is `Undetermined`, keep the check pending.

## Normalize before storage and mask for display

Use `tryParse()` for an optional import field. Store `compact()` as text. For a response, select exactly what the audience should see.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iban;
use Stdnum\Global\IbanFormat;

// Synthetic account. Keep the stored value private.
$account = Iban::tryParse('RO82 PLWR 6I9M VH8V QB7I OL0G');
if ($account !== null) {
    $stored = $account->compact();
    $loaded = Iban::parse($stored);
    $display = $loaded->format(IbanFormat::Masked);
    echo json_encode($display, JSON_THROW_ON_ERROR), PHP_EOL;
    // "R**********************G"
}
var_dump(Iban::tryParse('RO83 PLWR 6I9M VH8V QB7I OL0G')); // NULL
```

Use the native format enum for one type. The shared `IdentifierPresenter` accepts `'masked'` across types, while `Cnp::mask()` below is specific to the Romanian CNP. Encoding `$loaded` directly as JSON would disclose the full canonical value. Native PHP serialization also retains the identifier and revalidates it on restoration. Only deserialize trusted data. For sensitive fields, review how much the scheme's mask reveals before displaying it. [Presentation and serialization](serialization.md) · [Bulk CSV import with SQLite](usage.md#import-identifiers-from-a-csv)

## Check a Romanian CNP

Pass the same explicit reference to each check on a batch. For a synthetic CNP, the final digit below distinguishes a valid example from a checksum failure.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\Cnp\Cnp;
use Stdnum\Semantic\CivilAge;
use Stdnum\RO\Cnp\Enum\InvalidCnpReason;

$now = new DateTimeImmutable('2026-03-01 Europe/Bucharest');
$code = Cnp::tryParse('2700611426707', now: $now);
echo $code?->mask(), PHP_EOL; // 2*********707
if ($code !== null) {
    echo $code->encodedBirthDate()?->format('Y-m-d'), PHP_EOL; // 1970-06-11
    echo CivilAge::years($code, $now), PHP_EOL; // 55
}

$reason = Cnp::check('2700611426708', now: $now);
var_dump($reason === InvalidCnpReason::InvalidChecksum); // bool(true)
```

An accepted CNP can still have an uncertain century. Use [the shared comparison API](personal-requirements.md) if you need a definitive birth date or an age threshold. See [CNP county codes, date inference and historical limits](../reference/ro.md#ro-cnp-provenance).

## Display a validation error in French

Select the reader's locale independently of the issuer. The plain PHP message formatter resolves each message separately. Here Canadian French overrides the format error and uses bundled French for the checksum.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;
use Stdnum\Localization\ValidationMessages;

$messages = new ValidationMessages('fr-CA', overrides: [
    'fr_CA' => ['invalid_format' => 'Vérifiez le format.'],
]);
foreach (['0-395-36341-2', 'XXXXXXXXXX'] as $input) {
    $reason = Isbn10::check($input);
    if ($reason !== null) {
        echo $messages->message($reason), PHP_EOL;
    }
}
// La somme de contrôle de l’identifiant est incorrecte.
// Vérifiez le format.
```

Branch on the typed reason. Escape the message for its destination. [Locale resolution](localization.md#locale-lookup-order) · [Available message IDs](localization.md#display-a-typed-reason) · [Supported languages](../development/translations.md#bundled-locales)

## Extract a SIREN from a SIRET

A French SIRET identifies an establishment. Its first nine digits are the company’s SIREN. `toSiren()` drops the five-digit NIC, so keep that field as a string if you need to reconstruct the SIRET.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FR\Siret;

$site = Siret::parse('001 234 566 00014');
$company = $site->toSiren();
echo $company->value(), PHP_EOL; // 001234566
echo $company->toSiret($site->nic)->value(), PHP_EOL; // 00123456600014
```

For a supplier invoice, [compare the SIREN with a French VAT number](relationships.md#compare-imported-fields). A match cannot confirm registration.

## Find a worked example

| Task | Example and result |
| --- | --- |
| Identify a mixed field | [Scope detection to Finland](usage.md#detect-possible-types) and route a tie to review. |
| Read an IBAN | [Extract bank and branch codes](components.md#extract-a-bank-or-branch-code-from-an-iban) without losing zeros. |
| Read a company number | [Distinguish UEN layouts](components.md#classify-a-registration-layout) and handle a missing year. |
| Reconcile imported fields | [Compare a French VAT number and a SIREN](relationships.md#compare-imported-fields) while retaining the distinction between disagreement and missing evidence. |
| Extract a Polish PESEL birth date | [Calculate civil age](personal-requirements.md#read-a-birth-date-and-calculate-age) on the day before and the day of a birthday. |
| Apply a minimum or maximum age | [Combine a date, age range and encoded sex](personal-requirements.md#combine-a-known-date-age-limits-and-an-encoded-sex-marker) and distinguish a mismatch from success. |
| Handle an ambiguous birth century | [Compare both Belgian RRN dates](personal-requirements.md#handle-an-ambiguous-century) without choosing a century. |
| Explain insufficient evidence | [Display both comparison outcomes](personal-requirements.md#localize-a-comparison-failure) in French. |
| Generate test identifiers | [Replay a fixture](generation.md#reproduce-a-failed-fixture) with a fixed seed and day or [generate a specific age](personal-requirements.md#generate-an-age-constrained-fixture). |
| Use FakerPHP | [Register php-stdnum’s provider](../integrations/fakerphp.md#install-and-register) and compare its output with native generation. |
| Validate in Laravel | [Check an IBAN](../integrations/laravel.md#validate-an-iban) and [customize validation text](../integrations/laravel.md#messages-and-reasons). |
| Validate in Symfony | [Check a VAT number](../integrations/symfony.md#validate-a-field) and [apply personal requirements in a group](../integrations/symfony.md#compare-encoded-fields). |
| Persist a typed value with Doctrine | [Write and hydrate a PESEL](../integrations/doctrine.md#store-and-read-a-pesel-with-dbal) in SQLite, then calculate age. |

## Troubleshooting

- **An import lost a zero.** Recover the original string before retrying. Formatting a numeric cell cannot reconstruct the original width reliably.
- **Detection found several matches.** Check the issuing register and column definition. A higher score records more checks, without proving which field the sender intended.
- **A translated message appears in English.** Verify the [locale code and script](localization.md#locale-lookup-order). Frameworks use their own translator and fallback configuration.
- **A comparison did not run.** Check field presence and structural errors first. On Symfony, also check [validation groups and cached constraints](../integrations/symfony.md#cached-constraints).
- **An older application lacks a method.** Check the installed version with `composer show php-stdnum/php-stdnum`. A `^0.4` constraint excludes v0.5.0, which added conversions such as `Siret::toSiren()`. Run `composer require "php-stdnum/php-stdnum:^0.5.0"` and review [upgrading from v0.4.0](compatibility.md#upgrading-from-v040).
