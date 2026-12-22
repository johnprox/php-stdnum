# Identifier relationships and conversions

Use a relationship when you know what the source field represents. For example, an establishment number can carry a company number. Starting with an independently supplied company number, you need an additional establishment reference to go back.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FR\Siret;

$site = new Siret('001 234 566 00014');
$company = $site->toSiren();
echo $company->value(), PHP_EOL; // 001234566
var_dump($company->toSiret('00014')->value() === $site->value()); // bool(true)
```

All calls are explicit and offline. A returned identifier satisfies its own parser. A valid spelling cannot establish issuance, a shared holder, VAT registration or an active account. Treat derived personal identifiers with the same care as the original.

## Find an operation

The linked tables give both directions where available, including method signatures, required context, exceptions and source references.

| Task | Fields and operations |
| --- | --- |
| Onboard a European supplier | [SIREN, NIC, SIRET and French tax keys](european-business.md), [Finnish, Norwegian, Swedish and Swiss registrations](european-business.md#nordic-and-swiss-representations), [Bosnian and German tax routes](european-business.md#route-specific-candidates) |
| Check a personal or corporate tax record | [Bulgaria, Czechia, Ireland, Latvia, the Netherlands and Spain](european-business.md#personal-and-organisation-tax-fields), [German state and federal tax numbers](../reference/de.md#converting-a-steuernummer) |
| Prepare a tax record for a North Macedonian citizen | [JMBG to EDB](../reference/mk.md#mk-edb-provenance) with confirmed citizenship |
| Import EU VAT | [National delegates and EU prefixes](../reference/eu.md#country-prefix-and-dispatch) including Greek EL and time-dependent validation |
| Prepare customs or excise data | [EORI](eori.md) including GB and XI, [Spanish CAE editions and EU excise operators](../reference/es.md#related-excise-and-supply-point-fields) |
| Link establishments | [Polish, Slovenian, Slovak and UK units](european-business.md#organisational-units-and-branches), [Romanian trade register transition](../reference/ro.md#ro-onrc-provenance), [Spanish CUPS supply points](../reference/es.md#related-excise-and-supply-point-fields) |
| Prepare a bank file | [IBAN, BBAN, CZ, ES, NO and GB accounts](../reference/banking-and-securities.md#building-and-reading-an-iban), [BIC branches](../reference/banking-and-securities.md#national-securities-codes-and-branch-identifiers), [SEPA creditor profiles and business codes](sepa.md) |
| Import securities | [ISIN, WKN, CUSIP and underlying UK SEDOL](../reference/banking-and-securities.md#national-securities-codes-and-branch-identifiers) |
| Link company, tax and civil records | [Americas and Australia](americas-and-australia.md) including Canadian BN, GST/HST and QST, Australian ABN and Brazilian establishments. [Asia and Africa](asia-and-africa.md) including GSTIN, PAN, TAN, Turkish MERSIS, Japanese invoices and historical identity documents |
| Maintain a product catalogue | [GTIN widths, grouping indicators and UPC-E](global-relationships.md#trade-items), [ISBN, ISBN-A, DOI, ISMN and ISSN](global-relationships.md#books-scores-and-serials), [Italian AIC barcodes](../reference/it.md#it-aic-provenance) |
| Identify a work or device | [ISAN versions, IMEI, IMEISV and shared MEID profiles](global-relationships.md) |
| Compare shipping or document records | [Postal areas and historical Andorran passports](address-relationships.md), [US ZIP+4 and passport numbers from Costa Rica, Ecuador and Guatemala](americas-and-australia.md) |
| Reconcile activity classifications | [Romanian CAEN and NACE](../reference/ro.md#romanian-and-european-activity-codes), [Eurostat correspondences between NACE editions](../reference/eu.md#nace-correspondences) |

## Read the return type

- A non-nullable conversion returns the target type for a qualifying input. Construction can still require additional data. Keep significant zeros in string arguments.
- A nullable conversion can be unavailable for an otherwise valid source. A method ending in `Candidate` highlights a dependency on independent evidence, such as a historical registration route.
- A malformed component can raise `InvalidArgumentException`. The same exception also covers well-formed but incompatible arguments, such as a TAN with [GSTIN entity code](asia-and-africa.md#india) `1Z`, and omission of the reference day for `EU\Vat::fromNational()` with a Bulgarian, Czech or Latvian number.
- A throwing construction can raise the target's [typed validation exception](../reference/api.md#validation) if the complete value is inconsistent. Reuse the original reference day for [date-dependent revalidation](../reference/eu.md#country-prefix-and-dispatch).
- A correspondence can have zero, one or several results. For example, use `NaceRev2::rev21Matches()` to review possible classifications. The first entry has no special priority.

Retain the source when you need exact reconstruction. For example, converting a SIRET to a SIREN drops the five-digit NIC. Other conversions can lose a branch, a century, an issue variant or the original width. A successful round trip in one direction does not guarantee a unique inverse.

## Compare imported fields

An ERP can compare the company on a supplier invoice with a separately submitted SIREN. For the synthetic SIREN `001234566`, the [numeric VAT calculation](european-business.md#establishments-and-tax-keys-in-france) gives the key `56`. The key occupies two positions before the SIREN. The EU representation adds the country prefix `FR` before that key. The calculation cannot establish registration or recover an assigned alphanumeric key. Preserve the difference between disagreement and insufficient evidence. Use the same approach in [Laravel](../integrations/laravel.md#compare-related-form-fields) and [Symfony](../integrations/symfony.md#compare-related-dto-fields).

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Vat as EuVat;
use Stdnum\FR\Siren;
use Stdnum\FR\Vat;

$compare = static function (Vat $vat, Siren $company): ?bool {
    $embedded = $vat->toSiren();

    return $embedded === null ? null : $embedded->value() === $company->value();
};

$company = new Siren('001234566');
$vat = $company->toNumericVatCandidate();
if ($vat !== null) {
    echo $vat->value(), PHP_EOL;                       // 56001234566
    echo EuVat::fromNational($vat)->value(), PHP_EOL; // FR56001234566
    var_dump($compare($vat, $company));               // bool(true)
}
```

Both values here come from the same SIREN. With independent records, `false` means the SIRENs differ. A `null` result means the VAT body starts with `000` or fails the standalone SIREN check. Compare values only after converting both to the same type. A [SEPA creditor comparison](sepa.md#compare-identifiers-on-import) has its own rule because the business code does not distinguish the creditor. When an application needs registry confirmation, keep it separate from structural checks.

## Publish and sell a book

An e-commerce feed can require fourteen digits even for an item sold under its ISBN-13. Preserve the publication code and use the explicit width on import. Adding a grouping indicator would identify a different trade item.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;

$book = (new Isbn10('0-395-36341-1'))->toIsbn13();
$field = $book->toGtin13()->toGtin14();
echo $field->value(), PHP_EOL; // 09780395363416
var_dump($field->toGtin13()?->toIsbn13()?->value() === $book->value()); // bool(true)
```

## Coherent fixtures

Generate a parent once. Supply missing context from the scenario. Here the reference selects a specific GST/HST program account for a Canadian business.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CA\BusinessNumber;

$business = BusinessNumber::fake(seed: 42, now: new DateTimeImmutable('2026-06-15'));
$account = $business->toGstHst('0001');
var_dump($account->toBusinessNumber()->value() === $business->value()); // bool(true)
echo $account->referenceNumber(), PHP_EOL; // 0001
```

The same methods are available on [FakerPHP results](../integrations/fakerphp.md#produce-related-fixtures) and [Doctrine objects](../integrations/doctrine.md#use-a-related-value-after-hydration). The target remains a separate object. Saving it, displaying it or including it in an API response is an application decision.
