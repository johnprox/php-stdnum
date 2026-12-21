# Read encoded components

For a payment import, you might need a bank code. For a company register, you might need the original sequence with leading zeros intact. **Semantic extraction** means reading fields from a validated identifier. The library uses the scheme's layout locally. To find the current bank, account holder, company status or document owner you need separate evidence.

Each example runs independently after [installation](compatibility.md). All inputs are synthetic.

## Find a type with the fields you need

Find the register and selector in the [inventory](../../IDENTIFIERS.md), then open the [type's reference](../reference/README.md) for historical limits. Follow the PHP class in the inventory to inspect its exact methods and return types. In v0.4.0, 189 registered classes implement `SemanticExtractor`. This interface marks types with specific fields. It declares no shared getters.

For dynamic forms, inspect the class named by the registry before you offer a particular operation. For example, the South African ID number carries a six-digit date code without a century.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Contract\EncodesBirthDate;
use Stdnum\Contract\EncodesSex;
use Stdnum\Contract\SemanticExtractor;
use Stdnum\Registry\Registry;

$class = Registry::resolve('za.idnr')['class'];
echo $class, PHP_EOL; // Stdnum\ZA\Idnr
var_dump(is_a($class, SemanticExtractor::class, true)); // bool(true)
var_dump(is_a($class, EncodesBirthDate::class, true)); // bool(false)
var_dump(is_a($class, EncodesSex::class, true)); // bool(true)
```

An interface tells you what you can ask. A particular value can still lack a reading. Check for `null` before use and allow only the fields you need. See [age and sex comparisons](personal-requirements.md) and [the API glossary](../reference/api.md#discover-encoded-components).

## Extract a bank or branch code from an IBAN

Parse the complete IBAN first. The country profile determines the bank and branch positions within the national account component (BBAN). Keep the results as strings when joining on codes.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iban;

$account = Iban::parse('ES07 0012 0345 0300 0006 7890');
echo $account->countryCode(), PHP_EOL; // ES
echo $account->bankIdentifier(), PHP_EOL; // 0012
echo $account->branchIdentifier(), PHP_EOL; // 0345
echo $account->bban(), PHP_EOL; // 00120345030000067890

$other = Iban::fake(country: 'RO', seed: 42);
echo $other->bankIdentifier(), PHP_EOL; // PLWR
var_dump($other->branchIdentifier()); // NULL
```

The [89 IBAN profiles](../reference/banking-and-securities.md#global-iban-provenance) supply a bank field. Only 32 supply a separate branch range. A missing range gives `null` even if the account has a servicing branch. An IBAN check cannot confirm domestic account validity or transfer eligibility. A BIC has a [different branch field](../reference/banking-and-securities.md#global-bic-provenance). Use the [national account class](usage.md#account-and-registration-fields) for a domestic account number.

## Classify a registration layout

A Singapore UEN can represent a business, a local company or another entity. Use the variant to decide which fields to include in a data export.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\SG\Uen;

$agency = Uen::parse('T08FC0000Z');
echo $agency->variant()->name, PHP_EOL; // OtherEntity
echo $agency->yearDigits(), PHP_EOL; // 2008
echo $agency->entityTypeCode(), PHP_EOL; // FC

$business = Uen::fake(seed: 42);
echo $business->variant()->name, PHP_EOL; // Business
var_dump($business->yearDigits()); // NULL
```

The [UEN parser](../reference/sg.md#sg-uen-provenance) expands the century prefix in the other-entity layout. A local company has four supplied year digits. Neither reading proves an incorporation date. The control letter is available even though the library does not check its calculation.

## Preserve a historical field

When migrating South African company records, keep the full registration number and its original layout. In the older form, some prefixes have no year interpretation.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\ZA\EnterpriseRegistrationNumber;

$legacy = EnterpriseRegistrationNumber::parse('01/00042/07');
echo $legacy->sequenceNumber(), PHP_EOL; // 00042
echo $legacy->typeCode(), PHP_EOL; // 07
var_dump($legacy->registrationYearDigits()); // NULL

$modern = EnterpriseRegistrationNumber::parse('2005/000042/06');
echo $modern->sequenceNumber(), PHP_EOL; // 000042
echo $modern->registrationYearDigits(), PHP_EOL; // 2005
```

Do not infer 1901 or 2001 from `01`, or link these two records by sequence. Even a modern year can refer to application receipt. For a known year-based registration in the 1951–1999 series, [`toModern()`](asia-and-africa.md#historical-records) can reconstruct the corresponding format. The transition excludes records given new numbers, including certain 1961 companies. See the [historical series and their limits](../reference/za.md#za-enterprise-registration-number-provenance).

## Read a document version

An import can preserve the version code on a Portuguese Citizen Card without copying its civil number into a report.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PT\CitizenCard;

$document = CitizenCard::parse('00123456 9 a18');
echo $document->versionCode(), PHP_EOL; // A1
echo $document->documentCheckDigit(), PHP_EOL; // 8
```

The [whole-document check](../reference/pt.md#pt-citizen-card-provenance) includes the civil control position. It gives no independent verdict on that civil number, issue date, expiry or card status. Restrict access to both the original and the extracted data. [Serialization and disclosure](serialization.md) · [Other registration and tax examples](../reference/national-examples.md)

## Find a type-specific reader

A method name can vary by scheme. Use the selector to find the corresponding PHP class in the [inventory](../../IDENTIFIERS.md). These are examples of existing readers outside the shared date and sex contracts.

| Field | Selector | Methods |
| --- | --- | --- |
| Company root and establishment | `br.cnpj` | `getRoot()`, `getEstablishmentOrder()` |
| Routing components | `us.rtn` | `getFederalReserveRoutingSymbol()`, `getInstitutionIdentifier()` |
| Equipment software version | `global.imeisv` | `getSoftwareVersionNumber()` |
| Work and episode | `global.isan`, `global.visan` | `getRoot()`, `getEpisode()`. V-ISAN also has `getVersion()`. |
| Place code | `it.codice_fiscale` | `getPlaceOfBirthCode()` |
| Century | `pl.pesel`, `ro.cnp` | `getCentury()`. Check `centuryIsInferred` on a CNP. |

The [Romanian CNP](../reference/ro.md#ro-cnp-provenance) also has `getSequenceNumber()`, `isForeignResident()`, `isHistorical()` and `isUnifiedCounty()`. Its age helpers include `getAgeAt()` and `isMinor()`. Despite their names, `hasIdentityCard()` and `canVote()` only apply age thresholds of 14 and 18 to the selected date reading. They cannot establish possession or voting rights.

Use `parse()` for full validation. The separate `isValidFormat()`, `isValidChecksum()`, `isValidCounty()` and `isValidDate()` probes test parts of the contract. Treat `toString()`, `toJSON()`, `toArray()` and `toObject()` as sensitive output. Review [presentation and serialization](serialization.md) before exposing any fields.
