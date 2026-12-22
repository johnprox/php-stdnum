# SEPA creditor identifiers and national numbers

Use `Stdnum\Global\SepaCreditorIdentifier` to build a SEPA Direct Debit
creditor identifier (CI) when you know the national scheme and the
additional fields. You can also extract a typed national number from
a qualifying CI. Both operations are local. Neither establishes that
a payment service provider (PSP) has issued the CI or that a creditor
has a mandate to collect funds.

## Compare identifiers on import

A business code can change while the CI continues to identify the same
creditor under the scheme. `sameCreditorIdentifier(self $other): bool`
compares the issuing country and exact national field, including punctuation.
Those fields determine the validated check digits. Compare `compact()`
instead when you also need the business code to agree.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FI\Ytunnus;
use Stdnum\Global\SepaCreditorIdentifier as Ci;

$id = new Ytunnus('0123456-2');
$expected = Ci::fromFinnishBusinessId($id, 'A01');
$imported = new Ci('FI09 ZZZ 01234562');

echo $expected->compact(), PHP_EOL; // FI09A0101234562
var_dump($imported->sameCreditorIdentifier($expected)); // bool(true)
var_dump($imported->businessCode()); // NULL
var_dump($imported->toFinnishBusinessId()?->compact() === $id->compact()); // bool(true)
```

The imported CI uses `ZZZ` for an unused business code, so `businessCode()`
returns `null`. The comparison ignores the difference between `ZZZ` and `A01`.

For an independently supplied national number, keep the unavailable case
separate. Here a valid CI with another issuer or an unsupported Spanish
fiscal code yields `null`. A different supported Spanish NIF yields `false`.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\ES\Vat;
use Stdnum\Global\SepaCreditorIdentifier as Ci;

$expected = new Vat('00000000T');
$actual = (new Ci('ES45A01X0000000T'))->toSpanishNif();
$consistent = $actual === null ? null : $actual->compact() === $expected->compact();
var_dump($consistent); // bool(false)
```

## Construction and extraction

All methods below belong to `SepaCreditorIdentifier`. Each linked selector
gives the PHP type of the first argument and of the extracted value.
`from…` methods are static and return a CI. A `?` after a factory indicates
it returns `null` for an unsupported source variant. All instance `to…`
methods return the indicated object or `null` for a different issuer, a
non-qualifying field or a failed target check. The CI itself may still be
valid. See the [CI parser and field definitions](../reference/banking-and-securities.md#global-sepa-creditor-identifier-provenance).

- `$businessCode` is a required string where shown. Use `'ZZZ'` for an unused
  code. Supply exactly three characters from `A–Z`, `0–9` and the punctuation
  `/ ? : ( ) . , ' + -`. Spaces and `//` are forbidden. Malta accepts only
  letters and digits. On a qualifying route, an invalid code such as `K0!`
  throws `InvalidArgumentException`. The Italian SEDA service specifies `SED` and
  extraction requires that designation.
- Supply PSP fields as exact canonical strings. A malformed additional field
  on a qualifying route throws `InvalidArgumentException`. Do not invent a
  PSP allocation when a required value is missing.
- `$now` is a required `DateTimeImmutable` for the three personal identifiers
  that depend on a reference date. Preserve the same instant to reproduce
  the original interpretation. A CI carries no such date.
- Where the selector is a VAT type, it validates the national number or
  its representation in the VAT scheme. Check the stated category first.
  A CI cannot establish VAT registration or the legal status of its holder.

### Issuance and subsequent use

[EPC262-08 §4][epc] describes `ZZZ` as the default at issuance.
`businessCode()` returns `null` for `ZZZ` and the three characters for any
other code. The scheme allows
a creditor to replace that code later. The code does not contribute to
the check digits or distinguish creditors.

- Croatia, Slovenia, Bulgaria and Poland show `ZZZ` in positions 5–7 of
  their national layouts. Pass `'ZZZ'` for that spelling. These factories
  also accept a creditor's replacement code, such as `'K01'`.
- Norway and Romania describe the code as unused. As a conservative
  library policy, the Norwegian and both Romanian factories always write
  `ZZZ` and take no code argument. A CI imported with another code can
  still pass parsing, extraction and creditor comparison.

Check the applicable scheme and PSP arrangements before using a replacement
code. Successful validation cannot establish permission to use it.

### National profiles

The section numbers refer to the **Structure** entries of the
[EPC Creditor Identifier Overview, EPC262-08 v12.0][epc]. These are the
documented national layouts in that edition. Historical or bilateral
arrangements may differ.

| EPC section | National type | Construction | Extraction | National field and conditions |
| --- | --- | --- | --- | --- |
| §8.1.2 | [`be.vat`](../reference/be.md#be-vat-provenance) | `fromBelgianEnterpriseNumber($number, $businessCode)` | `toBelgianEnterpriseNumber()` | Ten-digit enterprise number. The bank code and `D` alternative has no enterprise number. |
| §8.1.3 | [`hr.vat`](../reference/hr.md#hr-vat-provenance) | `fromCroatianOib($oib, $businessCode)` | `toCroatianOib()` | Eleven-digit OIB. |
| §8.1.5 | [`ee.registrikood`](../reference/ee.md#ee-registrikood-provenance) | `fromEstonianRegistryCode($code, $businessCode)` | `toEstonianRegistryCode()` | Estonian issuer `EE`, three zeros and the eight-digit registry code. |
| §8.1.5 | [`ee.isikukood`](../reference/ee.md#ee-isikukood-provenance) | `fromEstonianPersonalCode($code, $businessCode)` | `toEstonianPersonalCode($now)` | Estonian issuer `EE` and the eleven-digit personal code. |
| §8.1.6 | [`fi.ytunnus`](../reference/fi.md#fi-ytunnus-provenance) | `fromFinnishBusinessId($businessId, $businessCode)` | `toFinnishBusinessId()` | Business ID without the dash, in the Finnish Business ID layout. |
| §8.1.11 | [`it.codice_fiscale`](../reference/it.md#it-codice-fiscale-provenance) | `fromItalianCodiceFiscale($code, $businessCode)` | `toItalianCodiceFiscale($now)` | Sixteen-character personal code. |
| §8.1.11 | [`it.partita_iva`](../reference/it.md#it-partita-iva-provenance) | `fromItalianPartitaIva($vat, $businessCode)` | — | Five zeros and eleven digits. Temporary fiscal codes share this layout. |
| §8.1.11 | [`global.bic`](../reference/banking-and-securities.md#global-bic-provenance) | `fromItalianSedaBic($bic)` ? | `toItalianSedaBic()` | SEDA PSP fee collections only. Five zeros and a BIC11. No branch is assumed on a BIC8. |
| §8.1.12 | [`lv.vat`](../reference/lv.md#lv-vat-provenance) | `fromLatvianEnterpriseNumber($number, $businessCode)` ? | `toLatvianEnterpriseNumber()` | Eleven digits from the Enterprise Register starting with 4 or 5. Personal and revenue service codes do not qualify. |
| §8.1.15 | [`mt.identity_card`](../reference/mt.md#mt-identity-card-provenance) | `fromMalteseIdentityCard($card, $businessCode)` ? | `toMalteseIdentityCard()` | Left-pad the numeric part to nine digits. Retain the suffix M, G, L or H. Other card series, tax numbers and assigned codes fall outside this route. |
| §8.1.17 | [`nl.kvk`](../reference/nl.md#nl-kvk-provenance) | `fromDutchKvk($kvk, $pspCode, $businessCode)` | — | Eight digits plus the four decimal digits agreed with the PSP. A DummyKvK allocation can occupy the same twelve positions. |
| §8.1.19 | [`sm.coe`](../reference/sm.md#sm-coe-provenance) | `fromSanMarinoCoe($coe, $businessCode)` | `toSanMarinoCoe()` | Nine zeros followed by `SM` and five digits. Individuals have a separate ISS layout. |
| §8.1.21 | [`si.vat`](../reference/si.md#si-vat-provenance) | `fromSlovenianTaxNumber($number, $businessCode)` | `toSlovenianTaxNumber()` | Eight-digit tax number. |
| §8.1.22 | [`es.vat`](../reference/es.md#es-nif-provenance) | `fromSpanishNif($nif, $businessCode)` | `toSpanishNif()` | Supported nine-character fiscal codes including NIE. |
| §8.2.1 | [`bg.vat`](../reference/bg.md#bg-vat-provenance) | `fromBulgarianEik($eik, $businessCode)` ? | `toBulgarianEik()` | Type `1` followed by a nine-digit EIK. Other BULSTAT lengths and PSP-generated type `2` are excluded. |
| §8.2.3 | [`dk.vat`](../reference/dk.md#dk-vat-provenance) | `fromDanishCvr($cvr, $pspRegistration, $businessCode)` | `toDanishCvr()` | Four uppercase ASCII letters or digits from the PSP followed by a known CVR. Confirm the CVR category separately from SE. |
| §8.2.4 | [`hu.vat`](../reference/hu.md#hu-vat-provenance) | `fromHungarianTaxNumber($number, $businessCode)` | `toHungarianTaxNumber()` | `A` plus the eight-digit tax number. For a domestic `Tnnn` suffix pass just `nnn` as the business code. `E` indicates another identifier. |
| §8.2.7 | [`no.organisasjonsnummer`](../reference/no.md#no-organisasjonsnummer-provenance) | `fromNorwegianOrganisationNumber($number)` | `toNorwegianOrganisationNumber()` | Nine-digit organisation number. |
| §8.2.8 | [`pl.vat`](../reference/pl.md#pl-nip-vat-provenance) | `fromPolishNip($nip, $businessCode)` | — | Resident legal entity using a NIP. The NIW route can also occupy ten digits. |
| §8.2.9 | [`ro.cnp`](../reference/ro.md#ro-cnp-provenance) | `fromRomanianCnp($cnp)` | `toRomanianCnp($now)` | Individual CNP, thirteen digits. |
| §8.2.9 | [`ro.vat`](../reference/ro.md#ro-cif-vat-provenance) | `fromRomanianCui($cui)` | `toRomanianCui()` | Legal entity using a CUI or fiscal code, two to ten digits without `RO`. |
| §8.2.10 | [`se.orgnr`](../reference/se.md#se-orgnr-provenance) | `fromSwedishOrganisationNumber($number, $businessCode)` | `toSwedishOrganisationNumber()` | Ten-digit organisation number without a dash. |
| §8.2.12 | [`global.bic`](../reference/banking-and-securities.md#global-bic-provenance) | `fromUkBic($bic, $serviceUserNumber, $extension, $businessCode)` | — | `SDD`, first four characters of the issuing PSP's BIC, six Bacs SUN digits and 0–15 uppercase ASCII letters or digits assigned by the PSP. Use `000000` only if there is no SUN. The issuing PSP can be outside the UK. |

For a supported pair, construction followed by extraction preserves
the national identifier's canonical text. Keep the business code and
any PSP fields if you need to reconstruct an imported CI. Where the
table shows no extraction, compare against an independently known
construction instead. For example, a Dutch payment fixture needs
a genuine choice of the PSP field even when all data is synthetic.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\SepaCreditorIdentifier as Ci;
use Stdnum\NL\Kvk;

$company = new Kvk('01234567');
$fixture = Ci::fromDutchKvk($company, pspCode: '0001', businessCode: 'A01');
echo $fixture->compact(), PHP_EOL; // NL68A01012345670001
var_dump($fixture->sameCreditorIdentifier(new Ci('NL68ZZZ012345670001'))); // bool(true)
```

## Evidence and limits

[EPC262-08 §§3–4][epc] describes AT-E005, “The Identifier of the Creditor”.
It specifies that “The Creditor Business Code is not a formal part of the CI”.
The factories calculate the scheme check pair and submit the full value to
the [existing validator](../reference/banking-and-securities.md#global-sepa-creditor-identifier-provenance).
Individual field mappings follow the cited §8 profiles. The national
validators retain their own coverage and evidence grades. A successful
conversion cannot confirm issuance, legal identity or account ownership.

- Latvia's [VID guide of 31 July 2025, p. 24](https://www.vid.gov.lv/lv/media/31106/download#page=24)
  describes the VAT number as `LV` plus a registration number or personal
  code. The [Latvian TIN sheet, p. 2](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/latvia-tin.pdf#page=2)
  distinguishes “Register of Enterprise: 4xxxxxxxxxx or 5xxxxxxxxxx”.
  The local VAT checksum for this form remains **corroborated**.
- The [Central Bank of Malta, Creditor Identifier Rules, p. 1](https://www.centralbankmalta.org/site/Payment-Systems/Creditor-Identifier-Rules.pdf?revcount=9853#page=1)
  specifies the “individual’s ID card number” and “leading zeroes to pad up to nine digits”.
- For Poland, [PKO Bank Polski, Rules on Bank Accounts, definition 48, p. 6](https://www.pkobp.pl/api/public/60d9e29f-8f24-434d-a4ce-f0c4d8045120.pdf?content-disposition=filename%3DRules_on_Bank_Accounts_2025.03.30.pdf#page=6)
  corroborates the overlap by describing NIW as “a 10-digit Payee Identification Number”.

[epc]: https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2025-10/EPC262-08%20v12.0%20Creditor%20Identifier%20Overview.pdf
