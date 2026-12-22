# Related identifiers in the Americas and Australia

Start with a known business, tax or civil identifier. For passport numbers, check the specific Costa Rican, Ecuadorian and Guatemalan models below. The US operations cover ZIP Codes and ZIP+4. A returned object passes the target parser. It cannot confirm assignment, enrolment or a common holder. Keep the original value when a projection drops fields. A nullable result means the requested representation is unavailable from this input. Malformed component arguments raise `InvalidArgumentException`. A well-formed component that produces an invalid complete number raises the target's usual exception.

## Business accounts and establishments

| Source | Operation and result | Contract |
| --- | --- | --- |
| [Canadian GST/HST account](../reference/ca.md#ca-gst-hst-provenance) | `toBusinessNumber(): BusinessNumber`, `referenceNumber(): string` | Read BN9 and the four digits after RT separately. The BN alone loses the account reference. |
| [Canadian BN](../reference/ca.md#ca-business-number-provenance) | `toGstHst(string $referenceNumber): GstHst` | Supply four ASCII digits, including any leading zeros. RT is fixed. No default, special treatment of 9999 or rejection of 0000. |
| Canadian BN | `toSlfiQst(): Qst` | Choose this only for the selected listed financial institution (SLFI) profile. All nine digits survive. |
| [Québec QST](../reference/ca.md#ca-qst-provenance) | `toBusinessNumber(): ?BusinessNumber` | The nine-digit layout round-trips. General TQ and specified NR accounts return `null`. |
| [Brazilian CNPJ](../reference/br.md#br-cnpj-provenance) | `withEstablishmentOrder(string $order): Cnpj` | Keep the root, supply four ASCII digits or uppercase letters and recompute both check digits. Retain the old order to reverse. An all-zero result raises `InvalidCnpjException`. |

For ERP imports, compare the account prefix with the supplied BN, then retain the reference for reconstruction. The [CRA registration memorandum, §§52–54](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/2-1/required-registration.html) defines the programme fields. [Revenu Québec's SLFI note](https://www.revenuquebec.ca/en/online-services/tools/application-programming-interface-api-used-to-validate-a-qst-registration-number/) describes the exceptional nine-digit registration identical to the GST/HST number. It does not contain a federal account reference. Confirm SLFI eligibility independently.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CA\BusinessNumber;
use Stdnum\CA\GstHst;

$number = new BusinessNumber('012345678');
$account = new GstHst('012345678 RT 0007');
$consistent = $account->toBusinessNumber()->value() === $number->value();
$restored = $number->toGstHst(referenceNumber: $account->referenceNumber());
var_dump($consistent && $restored->value() === '012345678RT0007'); // bool(true)
```

For related Brazilian fixtures, [Receita Federal FAQ 14, 17, 23 and 25](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf) describes the eight-character root shared across establishments, the alphanumeric transition and the possibility of a later headquarters change. Existing numeric registrations persist. An order of 0001 alone cannot identify today's headquarters.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BR\Cnpj;

$first = new Cnpj('12.345.678/0001-95');
$second = $first->withEstablishmentOrder('000A');
echo $second->value(), PHP_EOL; // 12345678000A08
```

## Australian company and registered body numbers

The [Corporations Act, s 153(2)(b)](https://www.legislation.gov.au/C2004A00818/2025-12-19/2025-12-19/text/original/pdf/1#page=341) and [s 601DE(1)(b)(ii)](https://www.legislation.gov.au/C2004A00818/2025-12-19/2025-12-19/text/original/pdf/3#page=82) describe a specific overlap in the last nine digits of an ABN with an ACN or ARBN. The condition concerns how a registration can be displayed. It cannot select the company or body register from an ABN.

- `Abn::fromRegistrationNumber(Acn|Arbn $registrationNumber, ?string $checkDigits = null): ?Abn` constructs that matching form. The [ABR equation](../reference/au.md#au-abn-provenance) admits two decimal control pairs for some bodies. The factory returns `null` in that case unless given the pair explicitly. Supply two ASCII digits. A wrong pair raises `InvalidAbnException`.
- `$abn->toMatchingAcn(): ?Acn` and `$abn->toMatchingArbn(): ?Arbn` return candidates for a **known same-suffix assignment**. They return `null` when the nine digits fail the selected check. Both can succeed on the same text. Retain the ABN control pair to restore it exactly.
- `$abn->containsRegistrationNumber(Acn|Arbn $registrationNumber): bool` compares the nine digits in order. A mismatch rules out this particular overlap. Neither outcome decides legal identity or whether a substitution is permitted.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\AU\Abn;
use Stdnum\AU\Acn;

$acn = new Acn('000000019');
var_dump(Abn::fromRegistrationNumber($acn)); // NULL
$abn = Abn::fromRegistrationNumber($acn, checkDigits: '89');
var_dump($abn->containsRegistrationNumber($acn)); // bool(true)
var_dump($abn->toMatchingAcn()?->value() === $acn->value()); // bool(true)
```

For this ACN, both `00` and `89` satisfy the ABN check. The first call returns `null`. The second uses the pair supplied by the caller. For an import, take that pair from the actual ABN.

## Civil and tax records

All examples below use synthetic personal values. The named profiles limit the conversion. Existing parsers still admit other historical and exceptional forms. No personal register was queried. Some assignments can fall outside these profiles.

| Source | Operation and result | Conditions and information loss |
| --- | --- | --- |
| [Argentine DNI](../reference/ar.md#ar-dni-provenance) | `Cuit::fromDni(Dni $dni, string $typeCode, string $checkDigit): ?Cuit` | Supply 20, 23, 24 or 27 and one ASCII digit. Only the modern eight-digit profile starting above zero qualifies. Short or potentially F/M-prefixed registrations return `null`. Copy the type code and check digit from the record. The library checks that the digit is present but does no checksum calculation. A mistyped digit can pass. The type code cannot establish sex. |
| [Argentine CUIT](../reference/ar.md#ar-cuit-provenance) | `toDni(): ?Dni` | Same four personal types. Other prefixes, serials below ten million and the provisional 60-million block return `null`. Retain the type and check digit to reverse. A matching DNI confirms only the middle eight digits. It does not verify the CUIT check digit. |
| [Colombian cédula or NUIP](../reference/co.md#co-nuip-provenance) | `toNit(): ?Nit` | Construct the ordinary DIAN box 5 spelling for positive 1–8 digit cédulas and modern ten-digit numbers from one billion. Historical office forms and zero return `null`. Box 6 is separate. Older, migrated or duplicate records can use another NIT. |
| Colombian NIT | `Nuip::fromCitizenshipNit(Nit $nit): ?Nuip` | Use only for an independently known identity-card assignment under that ordinary rule. Return `null` for other widths, zero or the leading-zero historical ten-digit form. No separate DV survives. |
| [Ecuadorian cédula](../reference/ec.md#ec-ci-provenance) | `toRuc(): ?Ruc` | Append 001 to ten digits for the civil-number route. Nine digits return `null`. Companies and some foreign individuals receive independent assignments, preventing general reverse extraction. |
| Ecuadorian RUC | `Ci::fromCivilRuc(Ruc $ruc): Ci` | Use only for a known cédula-based RUC under article 3. Every parsed RUC fits this operation structurally, even those assigned separately. The application must establish the profile first. |
| [Guatemalan CUI](../reference/gt.md#gt-cui-provenance) | `toNineDigitNit(): Nit` | Use only for the SAT nine-digit registration profile introduced on 4 October 2023. It keeps the first nine digits. A conventional NIT cannot establish the route. |
| Guatemalan NIT | `Cui::fromNineDigitNit(Nit $nit, string $departmentCode, string $municipalityCode): ?Cui` | Select only SAT's first-nine CUI registration route. Supply two ASCII digits per civil code. Return `null` outside nine numeric positions. Keep the two codes separately to reconstruct the CUI. |
| [Paraguayan cédula](../reference/py.md#py-cedula-provenance) | `toRuc(): ?Ruc` | Numeric civil-number route for qualifying persons. Preserve 3–8 digits below 50 million. The method returns `null` outside that range or for duplicate letters. The result omits the fiscal check digit. Other taxpayer classes prevent a general inverse. |
| Paraguayan RUC | `Cedula::fromCivilRuc(Ruc $ruc): ?Cedula` | Require a known civil-number assignment. Return `null` for zero, a terminal letter or a number from 50 million onward. Both directions stay clear of the separate series starting at 50 and 80 million. A supplied fiscal verifier is separate. |
| [Peruvian CUI](../reference/pe.md#pe-cui-provenance) | `Ruc::fromCui(Cui $cui): Ruc` | Form the national-person series with 10, eight canonical digits and a newly computed SUNAT digit. The optional card verifier is outside the CUI. |
| [Peruvian RUC](../reference/pe.md#pe-ruc-provenance) | `toCui(): ?Cui` | Round-trip the 11-digit series beginning 10. Return `null` for every other prefix, including 15, 17 and 20. |

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\AR\Cuit;
use Stdnum\AR\Dni;
use Stdnum\CO\Nuip;
use Stdnum\PE\Cui;
use Stdnum\PE\Ruc;
use Stdnum\PY\Cedula;

$tax = Cuit::fromDni(new Dni('70000001'), typeCode: '23', checkDigit: '0');
echo $tax?->toDni()?->value(), PHP_EOL; // 70000001
echo (new Nuip('2000000001'))->toNit()?->value(), PHP_EOL; // 2000000001
echo (new Cedula('1234567'))->toRuc()?->value(), PHP_EOL; // 1234567
$peru = Ruc::fromCui(new Cui('00000003-A'));
echo $peru->value(), PHP_EOL; // 10000000031
echo $peru->toCui()?->value(), PHP_EOL; // 00000003
```

The [Argentine jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/tin_argentina.pdf) identifies the “next 8 digits” for individuals as “the ID (DNI) number”. [Resolution 5007/2021, art. 1](https://www.argentina.gob.ar/normativa/nacional/resoluci%C3%B3n-5007-2021-350854/texto) leaves room for future prefixes. The four documented choices limit this operation only. [DIAN IN-CAC-0237 v3, pp. 20–21](https://www.dian.gov.co/atencionciudadano/LMDP/Cercania-al-Ciudadano/Asistencia-al-Usuario/Instructivos/IN-CAC-0237.pdf#page=20) gives Colombia's personal rule “con algunas excepciones” and preserves earlier assignments. [Paraguay RG 133/2023, arts. 1–2](https://www.dnit.gov.py/en/web/portal-institucional/w/rg-133/23) specifies the Paraguayan and qualifying foreign-resident cédula route. Its numerical rule leaves the mapping of duplicate letters unresolved, including letters accepted by the tax parser. [SUNAT, Guía Tributaria Aduanera, p. 4](https://cultura.sunat.gob.pe/sites/default/files/Guia-Tributaria-Aduanera_NAF.pdf#page=4) specifies “10 + Número de DNI + Dígito Verificador”. The [Peruvian reference](../reference/pe.md#pe-ruc-provenance) covers the issuer control and the transition from the older eight-digit tax registration.

## Mexican forms

The [FONACOT portal manual, figure 11](https://www.fonacot.gob.mx/empresa/Documents/Manual%20de%20Usuario%20Portal%20Externo.pdf#page=13) describes prefilling the first ten CURP positions with an individual's RFC name and date fields. The [CNBV credit unions FAQ, report 1411, columns 13–14](https://www.gob.mx/cms/uploads/attachment/file/765489/CUIFE_UC_PREGUNTAS_FRECUENTES_ANEXO_10.pdf#page=18) records exceptions in both fields. A mismatch flags a difference in the submitted text. It cannot settle the person's identity.

- `Rfc::sharesCurpPrefix(Curp $curp): ?bool` compares the first ten characters literally. A CURP cannot contain `Ñ` or `&`, so a personal RFC containing either in its name code gives `false` even if both records refer to the same person. Generic and corporate RFCs give `null`.
- `Rfc::toCurpCandidate(string $remainingFields, DateTimeImmutable $now): ?Curp` applies that prefill only when requested. Supply the eight remaining uppercase ASCII letters or digits from an independent source. Generic and corporate RFCs, an RFC name code that cannot form a CURP (such as one containing Ñ or &) or a failed [CURP validation](../reference/mx.md#mx-curp-provenance) give `null`. The three RFC homoclave positions are absent from the result. The application must confirm the complete personal key independently.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\MX\Curp;
use Stdnum\MX\Rfc;

$day = new DateTimeImmutable('2026-06-15');
$submitted = new Curp('AAAA000101MVZLLNA1', $day);
$rfc = new Rfc('AAAA00010100A');
var_dump($rfc->sharesCurpPrefix($submitted)); // bool(true)
$prefill = $rfc->toCurpCandidate('MVZLLNA1', $day);
var_dump($prefill?->value() === $submitted->value()); // bool(true)
```

## Ordinary passport fields

| Source | Operation and result | Scope |
| --- | --- | --- |
| [Costa Rican cédula](../reference/cr.md#cr-cpf-provenance) | `toTraditionalPassport(): Passport` | Use the nine canonical digits for the traditional ordinary model. |
| [Costa Rican passport](../reference/cr.md#cr-passport-provenance) | `toCpf(): ?Cpf` | The nine-digit profile round-trips unless its register digit is zero. Then the civil parser rejects it and the result is `null`. |
| Ecuadorian cédula | `toHistoricalPassport(): ?Passport` | Use the ten-digit field on the 2003 model. Nine-digit civil records return `null`. |
| [Ecuadorian passport](../reference/ec.md#ec-passport-provenance) | `toCi(): ?Ci` | Recover all ten historical digits. Later A and B book numbers return `null`. |
| Guatemalan CUI | `toPassport(): Passport` | For the IGM 4-2024 profile only, take the first nine digits, including the civil verifier. Retain the department and municipality codes to reverse. |
| [Guatemalan passport](../reference/gt.md#gt-passport-provenance) | `toCui(string $departmentCode, string $municipalityCode): Cui` | For the same IGM 4-2024 profile, supply two ASCII digits per code. The six internal positions on joined books cannot substitute for either field. The canonical nine-digit number round-trips. |

[Customs circular 0056-2023, p. 2](https://www.hacienda.go.cr/docs/MH-DGA-CIR-0056-2023.pdf) distinguishes Costa Rican traditional books from biometrics issued from March 2022. The [former Ecuadorian passport director, ICAO MRTD Report 2006, pp. 8–9](https://www.icao.int/sites/default/files/sp-files/publications/journalsreports/2006/ICAO%20MRTD%20Report%20Vol.%201%20No.%202%2C%202006.pdf) describes the shared number used for “the passport, the National ID Card”. This account supports the historical layout, but the exact mapping lacks confirmation in a primary specification. This account of the 2003 model cannot establish the same mapping for other passport series. [Ecuador's RUC regulation, art. 3](../reference/ec.md#ec-ruc-provenance) independently specifies the ten-digit tax route. [IGM communiqué 4-2024, reproduced image](https://pbs.twimg.com/media/GOSns7EWEAAJwom.jpg?name=orig) identifies “los primeros nueve dígitos del Código Único de Identificación” in the passport. The communiqué gives no start date for CUI use in earlier books. [Guatemala's tax chronology](../reference/gt.md#gt-nit-provenance) distinguishes those nine positions from the separate full-CUI route and retained earlier NITs.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CR\Cpf;
use Stdnum\EC\Ci;
use Stdnum\GT\Passport;

$traditional = (new Cpf('1-12-34'))->toTraditionalPassport();
echo $traditional->toCpf()?->value(), PHP_EOL; // 100120034
$civil = new Ci('0123456789');
echo $civil->toHistoricalPassport()?->toCi()?->value(), PHP_EOL; // 0123456789
echo $civil->toRuc()?->value(), PHP_EOL; // 0123456789001
$cui = (new Passport('555555001234567'))->toCui('01', '02');
echo $cui->toPassport()->value(), PHP_EOL; // 001234567
echo $cui->toNineDigitNit()->value(), PHP_EOL; // 001234567
var_dump(Ci::fromCivilRuc($civil->toRuc())->value() === $civil->value()); // bool(true)
```

In the Costa Rican example, padding each short group turns `1-12-34` into `1-0012-0034`. In the Guatemalan example, parsing the joined fifteen digits discards six internal book digits and keeps `001234567`. The caller supplies the department and municipality codes separately.

## US ZIP Code and ZIP+4

[USPS DMM 602 §1.8.2](https://pe.usps.com/text/dmm300/602.htm) defines ZIP+4 and states “The first five digits represent the 5-digit ZIP Code”. [ZipCode](../reference/us.md#us-zip-code-provenance) supports both widths. `toFiveDigit(): ZipCode` discards any extension. `withPlusFour(string $extension): ZipCode` adds or replaces the sector and segment together, using exactly four ASCII digits. Keep the original extension to reverse the operation. Only postal data can confirm a delivery address.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\US\ZipCode;

$base = (new ZipCode('00123-0004'))->toFiveDigit();
echo $base->value(), PHP_EOL; // 00123
echo $base->withPlusFour('0004')->value(), PHP_EOL; // 001230004
```
