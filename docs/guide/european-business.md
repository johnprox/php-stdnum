# European business and VAT relationships

Use the national object for a domestic field and the [EU VAT wrapper](../reference/eu.md#country-prefix-and-dispatch)
for a prefixed member-state field. Each conversion builds a structural
candidate. Confirmation of registration, including the number used by a VAT
group, needs separate evidence. Retain the original when a projection drops
a key, a century or an establishment reference.

## Establishments and tax keys in France

[INSEE, NIC definition, 17 January 2022](https://www.insee.fr/fr/metadonnees/definition/c1981)
identifies “les 5 derniers chiffres du numéro Siret” and “les neuf premiers étant ceux du Siren”.
`Siret::toSiren(): Siren` reads the independently checked first nine digits.
`Siren::toSiret(string $nic): Siret` requires all five ASCII digits. Use the
original `$siret->nic` to reverse the projection. A bad combined control throws
`InvalidSiretException`, including on the [special La Poste path](../reference/fr.md#fr-siret-provenance).

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Vat as EuVat;
use Stdnum\FR\Siren;
use Stdnum\FR\Siret;

$establishment = Siret::parse('001 234 566 00014');
$company = Siren::parse('001234566');
var_dump($establishment->toSiren()->value() === $company->value());   // bool(true)
var_dump($company->toSiret('00014')->value() === $establishment->value()); // bool(true)

$vat = $company->toVat('56');
if ($vat !== null) {
    echo $vat->value(), PHP_EOL;                       // 56001234566
    echo EuVat::fromNational($vat)->value(), PHP_EOL; // FR56001234566
}
```

[DGFiP's field definition and observed exceptions](../reference/fr.md#fr-tva-provenance)
separate the two-character key from the nine-digit body. Pass the assigned
key to `toVat()`, here `'56'` on a synthetic record. `EuVat::fromNational()`
adds the country prefix `FR`. Supplying `'FR'` as the key would instead place
two letters in the national field. The key can legitimately contain letters.

- `Vat::toSiren(): ?Siren` returns null for a body that fails standalone validation.
  Keep `$vat->key` to reconstruct the national VAT number.
- `Siren::toVat(string $key): ?Vat` takes exactly two uppercase ASCII letters
  or digits. An inconsistent numeric key raises `InvalidVatException`. A key
  containing letters is subject to the existing, limited VAT checks.
- `Siren::toNumericVatCandidate(): ?Vat` computes only the **CORROBORATED**
  numeric profile, `(12 + 3 × (SIREN mod 97)) mod 97`. The result for
  `001234566` is 56. This calculation cannot confirm registration or recover an
  assigned alphanumeric key. All three VAT operations skip ambiguous `000`
  bodies. This precaution can hide a usable candidate. The Monaco interpretation
  remains **UNSOURCED**. Raw properties and parsing are unchanged.

Malformed NIC or key arguments raise `InvalidArgumentException`.

## Nordic and Swiss representations

Each forward method below returns the jurisdiction's `Vat` object.
The reverse returns the named business type. With the exception of a
Swedish personal core, these operations preserve the entire canonical
business number. Original punctuation and language spellings are lost at parse time.

| Source and rule | Forward | Reverse |
| --- | --- | --- |
| [FI Ytunnus](../reference/fi.md#fi-vat-provenance) · Vero specifies the Business ID without the dash | `toVat()` | `toYtunnus(): Ytunnus` |
| [NO Organisasjonsnummer](../reference/no.md#no-vat-provenance) · Enhetsregisterloven §7-2, “MVA plassert bak organisasjonsnummeret” | `toVat()` adds MVA | `toOrganisasjonsnummer(): Organisasjonsnummer` |
| [CH Uid](../reference/ch.md#ch-vat-provenance) · ESTV, UID plus MWST | `toVat()` | `toUid(): Uid` |
| [SE Orgnr](../reference/se.md#se-vat-provenance) · Skatteverket, organisation number plus 01 | `toVat()` | `toOrgnr(): ?Orgnr` rejects a personal core |
| [SE Personnummer](../reference/se.md#se-vat-provenance) · sole trader, last ten digits plus 01 | `toVat()` drops the century | `toPersonnummer(string $century, DateTimeImmutable $now): ?Personnummer` |

For Swedish sole traders, supply the independently established century as
two digits, for example `'19'`. Malformed arguments raise `InvalidArgumentException`.
The result is null if the personal number fails at the supplied date. No
birth century or registration category can be inferred from a match.

In Switzerland, TVA and IVA parse to MWST. The UID extracted is the one
inside the VAT number. The BFS UID service specification §3.2.25 warns that
a branch or group member can have a different enterprise UID.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Vat;
use Stdnum\FI\Ytunnus;

$business = Ytunnus::parse('3000000-1');
$invoice = Vat::fromNational($business->toVat());
echo $invoice->value(), PHP_EOL; // FI30000001
```

## Route-specific candidates

- [Bosnia and Herzegovina, UIO 51/12 arts. 19–23](../reference/ba.md#ba-vat-provenance).
  For an independently known Article 21 entity route, `Jib::toVat(): ?Vat`
  removes the initial 4. A missing 4, reserved all-zero result or ambiguous
  41 base returns null. `Vat::toJibCandidate(): ?Jib` restores the 4,
  excluding numbers starting with 1 because direct UIO assignments can use
  that series. This excludes possible matches in exchange for avoiding an
  inference of entity registration. The JIB validator has limited control coverage.
- [Germany, WIdV §1(2)](https://www.gesetze-im-internet.de/widv/__1.html).
  `Vat::toWIdNr(DateTimeImmutable $issuedOn, ?string $activityDiscriminator = null): ?WIdNr`
  uses the VAT base only for a supplied issue day through 30 November 2024.
  Later dates return null. Under §1(5) the first allocation for this route
  carries the permanent discriminator `00001`. Supply it explicitly for the
  complete first number. Omit the activity to retain only the base or
  supply exactly five ASCII digits. A malformed field raises
  `InvalidArgumentException`. `WIdNr::toVatCandidate(): ?Vat` checks the
  shared base against VAT rules and discards the activity. Independently
  assigned [W-IdNr bases](../reference/de.md) need not be VAT numbers.
