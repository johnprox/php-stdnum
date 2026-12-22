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
`Siren::toSiret(string $nic): Siret` requires all five ASCII digits.
A malformed NIC raises `InvalidArgumentException`. Use the
original `$siret->nic` to reverse the projection. If the SIREN and NIC together fail the SIRET check, the method throws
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
key to `toVat()`. Here `'56'` is the numeric key for the synthetic SIREN
`001234566`. Do not reuse it as a default. `EuVat::fromNational()`
adds the country prefix `FR`. Supplying `'FR'` as the key would instead place
two letters in the national field. The key can legitimately contain letters.

- `Vat::toSiren(): ?Siren` returns `null` if the body starts with `000`.
  Otherwise it tries to parse the body as a SIREN and returns `null` if that
  check fails. Keep `$vat->key` to reconstruct the national VAT number.
- `Siren::toVat(string $key): ?Vat` first checks that the key consists of
  exactly two characters from `A–Z` or `0–9`. A malformed key raises
  `InvalidArgumentException`. With a well-formed key, a SIREN starting with
  `000` returns `null`. For other SIRENs, a mismatched numeric key raises
  `InvalidVatException`. The parser does not recalculate a key containing letters.
- `Siren::toNumericVatCandidate(): ?Vat` computes the numeric key with
  `(12 + 3 × (SIREN mod 97)) mod 97` and passes it to `toVat()`. A SIREN
  starting with `000` therefore returns `null`. The
  [published data](../reference/fr.md#fr-tva-provenance) support the formula.
  The calculation cannot recover an assigned key containing letters or
  confirm registration.

All three conversions exclude bodies starting with `000` as a precaution.
This can exclude usable results. The prefix alone does not establish a
Monaco registration. The VAT parser can still accept these bodies.

## Nordic and Swiss representations

Each forward method below returns the jurisdiction's `Vat` object.
Of these results, only the Finnish and Swedish objects can be passed to
`EU\Vat::fromNational()`. The Norwegian and Swiss forms are outside EU VAT.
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

## Personal and organisation tax fields

Use the following methods only when the source document establishes the
specified category. A nullable result indicates an unavailable projection,
including rejection by the target at the supplied civil day. All date
arguments below require `DateTimeImmutable`. A successful candidate says
nothing about the identity or tax status of a person. Keep access to these
values restricted. There was no live personal-register check.

| Source and applicability | To national VAT | Reverse operation on national VAT |
| --- | --- | --- |
| [ES DNI or NIE](../reference/es.md#es-nif-provenance) | `Dni::toVat(): Vat` | `toDni(): ?Dni` excludes K/L/M and entity NIFs |
| [CZ registered organisation](../reference/cz.md#cz-vat-provenance) | `Ico::toVat(): ?Vat` can reject historical controls | `toIco(): ?Ico` for the eight-digit form |
| [CZ personal RČ](../reference/cz.md#cz-vat-provenance) | `Rc::toVat($now): ?Vat` | `toRc($now): ?Rc` excludes the nine-digit special form starting with 6 |
| [LV general personal registration](https://www.vid.gov.lv/lv/media/31106/download#page=24) | `PersonasKods::toVat($now): ?Vat` | `toPersonasKods($now): ?PersonasKods` for dated or random personal codes |
| [IE registered sole trader](../reference/ie.md#ie-pps-provenance) | `Pps::toSoleTraderVat(): ?Vat` | `toPpsCandidate(): ?Pps` requires independent context because company numbers can overlap |
| [NL legal person or partnership](https://ondernemersplein.overheid.nl/geldzaken-en-belastingen/omzetbelasting-btw/nummers-voor-de-btw/) | `Rsin::toVat(string $suffix): Vat` | `toRsinCandidate(): ?Rsin` for a known RSIN-based registration |
| [NL historical sole trader](../reference/nl.md#nl-btw-provenance) | `Bsn::toHistoricalVat(string $suffix, $asOf): ?Vat` | `toHistoricalBsn($asOf): ?Bsn` only for records before 2020 |
| [BG former personal route](../reference/bg.md#bg-vat-provenance) | `Egn::toHistoricalVat($asOf): ?Vat` or `Pnf::toHistoricalVat($asOf): ?Vat` | `toHistoricalEgn($asOf): ?Egn` or `toHistoricalPnf($asOf): ?Pnf` only for records before 2024 |

The [Czech tax administration](https://financnisprava.gov.cz/cs/dane/zivotni-situace/zacinate-podnikat)
allows special assignments. The Latvian VID slide on general registration
specifies “Reģistrācijas numurs vai personas kods ar prefiksu LV”.
Read each cut-off as a civil day in the supplied date's time zone.
Keep the same local day to reproduce a temporal conversion.

[Irish Revenue](https://www.revenue.ie/en/starting-a-business/registering-for-tax/what-is-a-tax-registration-number.aspx)
equates the registered sole trader's tax reference with their PPSN.
Applying that identity specifically to VAT is an **unconfirmed assumption**.
Use these projections only with independent evidence for the trader's VAT
registration and number. The PPS and VAT parsers accept different suffixes.
A conversion returns `null` if the other parser rejects the same text.

For both Dutch routes retain the two digits after B to reconstruct the
original. Malformed suffixes raise `InvalidArgumentException`. A current
sole trader's VAT ID does not encode the BSN. The [Dutch transition record,
item 53](https://informatiepuntkinderopvangtoeslag.rijksoverheid.nl/publicaties/df7ec8806f9d093a562e785a63ee91eb/736362022-05-13-16-03-56-dgbd-overdrachtsdossier-2020pdfpdf.pdf#page=60)
documents the change effective 1 January 2020.

Bulgaria's [2023 amendment, §§26 and 37](https://legislation.apis.bg/doc/5368427/0/)
changes the affected EGN and foreigner registrations to NRA service numbers
from 1 January 2024. The old foreigner path checks the [corroborated](../development/research.md#evidence-grades) VAT
control even though the standalone PNF parser accepts any ten digits. An
NRA control alone cannot establish that relationship. The two personal
readings can overlap. Select one only with independent records.

## Organisational units and branches

Each operation returns a new object of the same type. A projection discards the suffix. Keep the original suffix to reconstruct a specific unit. Supplying another suffix replaces the old one. Malformed components raise `InvalidArgumentException`. None of these methods allocates a branch.

| Identifier and authority | Projection | Construction and limits |
| --- | --- | --- |
| [PL REGON, §12(8) and GUS](../reference/pl.md#pl-regon-provenance) | `toEntity(): Regon` returns the complete nine-digit parent | `withLocalUnit(string $ordinal): Regon` requires four digits and recomputes position 14 |
| [SI matična številka, PRS](../reference/si.md#si-maticna-provenance) | `toEntity(): Maticna` restores 000 | `withUnitReference(string $reference): Maticna` takes three digits or one uppercase ASCII letter and two digits. 000 denotes the entity |
| [SK IČO, association units](../reference/sk.md#sk-ico-provenance) | `toBaseIco(): Ico` returns the padded eight-digit field | `withUnitReference(string $reference): Ico` requires four digits. A base alone cannot prove parentage or exclude an eight-digit unit |
| [GB VAT, BMF November 2020 format 2](../reference/gb.md#gb-vat-provenance) | `toBaseVat(): ?Vat` retains the numeric core, even from a legacy 000 input | `withBranchSuffix(string $suffix): ?Vat` takes 001–999. Both methods return `null` on GD and HA. Use only the historical three-digit profile. HMRC also describes a four-digit identifier outside this method |

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Regon;

$company = new Regon('123456785');
$office = $company->withLocalUnit('1234');
echo $office->value(), PHP_EOL; // 12345678512347
var_dump($office->toEntity()->value() === $company->value()); // bool(true)
```
