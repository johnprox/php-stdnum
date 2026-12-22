# Tax, business and historical identifiers in Asia and Africa

Use these operations when an import already identifies the register and the source layout. Results are validated value objects except for the Pakistani ITRS reporting string. An unavailable projection returns `null`. Invalid field arguments throw `InvalidArgumentException` before assembly. Keep codes as strings, including leading zeros. Supply canonical uppercase components for India, Hong Kong and Sri Lanka even when a whole-number parser accepts lowercase input. Tunisia's supplier factory also accepts lowercase letters. Examples use synthetic records.

A method ending in `Candidate` gives a possible spelling under the stated assumption. Confirm the register or historical route independently before using it as a link. A matching result establishes structural consistency only. These methods perform no checks of assignment, ownership, enrolment or activation.

## India

The first column gives the source selector. For example, `in.gstin` identifies `Stdnum\IN\Gstin`. See the [identifier inventory](../../IDENTIFIERS.md) for the other classes.

| From | Operation | Result | Scope |
| --- | --- | --- | --- |
| `in.gstin` | `toPan()` | `?Pan` | A supported PAN layout with an independently valid PAN field |
| `in.gstin` | `toTan()` | `?Tan` | A D deductor with an independently valid TAN field |
| `in.pan` or `in.tan` | `Gstin::fromNationalIdentifier($nationalIdentifier, $stateCode, $entityCode, $checkCharacter)` | `Gstin` | Reassemble with the three supplied fields in canonical form |

The [GSTIN envelope](../reference/in.md#in-gstin-provenance) admits special registrations. Its raw `getNationalIdentifier()` can contain a year, country and serial. The [Daman and Diu registration table, slide 78](https://ddvat.gov.in/docs/User_Manuals/GST%20User%20Manual/Taxpayer%20TDS%20%28Department%29-Presentation.pdf#page=78) names “Structure of GSTIN” and specifies “10 digits PAN or TAN Number” for a tax deductor. [GSTN training, slide 6](https://www.tgct.gov.in/tgportal/staffcollege/DR%20ACTOs%2017.01.2020%20to%2018.02.2020/January%20-%202020%20PDFs/28.01.2020%2C%202b%29%20V.D.N.Sravanthi%20Madam%2C%20Asst.%20Commissioner%20%28ST%29%2C%20%20Registration%20Process.pdf#page=6) gives the same positions. In this profile, positions 3–12 hold the reference. Position 13 is 1–9 or A–Z.

- For normal, composite and casual registrations, position 14 is Z, 1–9, A, B or E–J. Input service distributors use S and tax collectors C. These are PAN layouts.
- D allows a [PAN](../reference/in.md#in-pan-provenance) or [TAN](../reference/in.md#in-tan-provenance). The fifth character of the reference is a letter in a PAN and a digit in a TAN.
- K is a further deductor layout. The [Delhi GST office, February 2026 report, p. 5](https://gstdelhizone.gov.in/new-pdfs/trade-notice-282026-regarding-gunctionality-deployment-report-february-2026.pdf#page=5) names “TDS registrations having ‘D’ and ‘K’ as the 14th character”. Evidence for using K with a PAN comes from a secondary source, the [portal feature list, item 115, reproduced copy](https://carajput.com/press-releases/available-tax-payer-features-in-the-gst-portal.pdf#page=35), for more than 35 registrations on one PAN. TAN extraction under K remains unqualified.

Use exactly two ASCII state digits, the two uppercase entity characters and one uppercase ASCII letter or digit for the original control. The factory throws `InvalidArgumentException` for malformed components and for a well-formed but incompatible pair such as a TAN with entity code `1Z`. The two extraction methods return `null` when a layout or embedded field does not qualify. State allocation and the GST checksum remain unchecked. A transcription error in the control can survive a round trip. A registration outside these tables can still parse even when neither projection is available.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\IN\Gstin;
use Stdnum\IN\Pan;
use Stdnum\IN\Tan;

$gstin = new Gstin('07QQQCA0001Q1Z0');
$declared = new Pan('QQQCA0001Q');
$embedded = $gstin->toPan();
$consistent = $embedded === null ? null : $embedded->value() === $declared->value();
var_dump($consistent); // bool(true)

$deductor = Gstin::fromNationalIdentifier(new Tan('QQQA00001Q'), '07', '1D', '9');
echo $deductor->toTan()?->value(), PHP_EOL; // QQQA00001Q
var_dump($deductor->toPan()); // NULL
```

## Japan and Indonesia

| From | Operation | Result | Scope |
| --- | --- | --- | --- |
| `jp.corporate_number` | `toInvoiceRegistrationNumber()` | `InvoiceRegistrationNumber` | Prefix the thirteen digits with T |
| `jp.invoice_registration_number` | `toCorporateNumberCandidate()` | `?CorporateNumber` | Test the thirteen digits against the Corporate Number control |
| `id.nik` | `toNpwp()` | `Npwp` | Keep all sixteen digits for the resident-individual route |
| `id.npwp` | `toNikCandidate()` | `?Nik` | Test all sixteen digits against the civil number rules |
| `id.npwp` | `toNonNikNpwp16()` / `toNonNikNpwp15()` | `?Npwp` | Add or remove one leading zero on a known non-NIK head office record |
| `id.npwp` | `toLegacyBranch($officeCode, $branchCode)` | `?Npwp` | Historical head office to historical branch |
| `id.npwp` | `toLegacyHeadOffice($officeCode)` | `?Npwp` | Historical branch to historical head office |

Japan's [NTA Q&A 18, revised October 2023](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/qa/18.pdf) specifies “法人番号を有する課税事業者” and “「Ｔ」（ローマ字）＋法人番号（数字 13 桁）”. The [invoice system](../reference/jp.md#jp-invoice-registration-number-provenance) also assigns T and thirteen digits to other issuers. It excludes My Number. A successful Corporate Number check cannot establish which route applies. On the corporate route all digits round-trip.

Indonesia's [DJP Coretax guide](https://www.pajak.go.id/en/get-to-know-coretax/registration/npwp) identifies the “Taxpayer Identification Number (NPWP)” and explains that “this new format NPWP uses the National Identity Number (NIK)” for resident individuals. A valid NIK round-trips exactly. The civil and fiscal formats overlap. Even a zero-prefixed NPWP can pass the civil check because NIK validation leaves historical regional assignments open. For a known nonresident or entity converted by adding a zero, use the non-NIK route. A civil match cannot change that taxpayer profile. Select this operation using independent knowledge of the record.

For nonresidents, entities and government institutions in the [historical transition](../reference/id.md#id-npwp-provenance), [PMK 112/2022, articles 7, 9 and 10](https://www.pajak.go.id/id/peraturan/Zg10ORP357-112-pmk-03-2022) specifies “menambahkan angka 0 (nol) di depan” and a distinct branch transition. The two width conversions require a head office suffix of 000. Neither establishes that the historical spelling remains usable in a service. A branch requires separate NITKU information in the new system.

[PER-03/PJ/2019, article 1(6)–(7), p. 3](https://jdih.kemenkeu.go.id/FullText/2019/PER-03.PJ.2019.pdf#page=3) identifies “Wajib Pajak Cabang” and preserves “kode 9 (sembilan) digit pertama” from the head office. On these fifteen-digit records supply three office digits for the destination and, for a branch, its three-digit code 001–999. Keep the original office and branch fields to reverse the operation.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\ID\Nik;
use Stdnum\ID\Npwp;
use Stdnum\JP\CorporateNumber;

$corporate = new CorporateNumber('4700000000000');
$invoice = $corporate->toInvoiceRegistrationNumber();
echo $invoice->value(), PHP_EOL; // T4700000000000
var_dump($invoice->toCorporateNumberCandidate()?->value() === $corporate->value()); // bool(true)

$resident = new Nik('0102030101850001');
var_dump($resident->toNpwp()->toNikCandidate()?->value() === $resident->value()); // bool(true)

$office = new Npwp('00.123.456.7-072.000');
$branch = $office->toLegacyBranch('056', '001');
var_dump($branch?->toLegacyHeadOffice('072')?->value() === $office->value()); // bool(true)
var_dump($office->toNonNikNpwp16()?->toNonNikNpwp15()?->value() === $office->value()); // bool(true)
```

## Business records and fixtures

| Selector | Operation | Result | Fields and limits |
| --- | --- | --- | --- |
| `vn.mst` | `toTenDigitBase()` / `withSuffix($suffix)` | `?Mst` | 13 to 10 or 10 to 13 digits. Keep the three-digit suffix 001–999 to reverse. Neither method applies to twelve-digit personal numbers. |
| `tr.mersis` | `toVknCandidate()` | `?Vkn` | Corporate profile with 0, ten VKN digits and five register digits |
| `tr.vkn` | `Mersis::fromVkn($vkn, $suffix)` | `Mersis` | Supply five ASCII digits. `Mersis::fakeForVkn($vkn)` supplies 00001 for a synthetic fixture only. |
| `tr.mersis` | `toTcKimlikCandidate()` | `?TcKimlik` | Sole proprietor with eleven TCKN digits and a 000xx suffix |
| `tr.tckimlik` | `Mersis::fromTcKimlik($number, $suffix)` | `Mersis` | Supply 000 followed by two ASCII digits. |
| `ma.ice` | `withEstablishment($establishmentCode, $controlDigits)` | `Ice` | Keep nine enterprise digits. Supply four establishment and two control digits. Retain the old six digits to restore the prior value. |
| `tn.mf` | `toRegistrationCore()` / `toSupplier($vatCode, $categoryCode, $establishmentNumber)` | `Mf` / `?Mf` | Retain the short core or project it from a supplier. Extend only a core, using two individual ASCII letters and three digits. |

Vietnam's [Circular 90/2026, article 5](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/7/90-btc.signed.pdf#page=5) describes “Cấu trúc mã số thuế”. The [tax-issued forms](../reference/vn.md#vn-mst-provenance) preserve N1–10, including the unverified control. N11–13 can serve dependent units and withholding arrangements. Comparing the base alone cannot prove a parent relationship.

The [Turkish Ministry of Trade, question 6](https://www.ticaret.gov.tr/ic-ticaret/sikca-sorulan-sorular/ticaret-sicili) names the sixteen-position “MERSİS numarası” and distinguishes legal and natural persons. The field positions for these two cases come from the chamber of commerce guidance below.

- The [Aydın Chamber of Commerce, 28 August 2014](https://www.ayto.org.tr/tr/duyuru/228) specifies “0′la başlar, vergi numaranız gelir, son 5 hanesini sistem otomatik üretir.” Keep the assigned five digits to reconstruct a company number. The [limited-company fixture](../reference/tr.md#tr-mersis-provenance) uses one observed ending.
- The [Sakarya Chamber of Commerce, “Şahıs firmalarında”](https://www.satso.org.tr/icerik-1307-mersis-numarasi-sorgulama.aspx) identifies the “11 haneli TC KİMLİK NUMARASI” and the ending “0-00xx”. Its illustration supplies positions only. The extracted number must also pass the [TCKN validator](../reference/tr.md#tr-tckimlik-provenance).

Confirm the profile independently before projecting. Temporary and migrated registrations can use other layouts. Both projections discard the suffix. Neither the suffix allocation nor holder identity can be inferred from a match.

[Morocco's OMPIC](https://www.ompic.ma/fr/identifiant-commun-de-lentreprise) names “L’Identifiant Commun de l’Entreprise” and the fields “L’Entreprise (9 positions)”, “Ses établissements (4 positions)” and “Caractères de contrôle (2 positions)”. Supply both [ICE check digits](../reference/ma.md#ma-ice-provenance) from the record. The library preserves them without checking the arithmetic. Tunisia's [supplier diagram, p. 8](https://www.finances.gov.tn/sites/default/files/2019-08/cc_bon_commandes_new.pdf#page=8) specifies the fiscal key, VAT and category letters and establishment number. Its [short reporting core](../reference/tn.md#tn-mf-provenance) lacks all three suffix fields. A twelve-place declaration omitting the VAT letter cannot fill those fields by itself.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\MA\Ice;
use Stdnum\TN\Mf;
use Stdnum\TR\Mersis;
use Stdnum\TR\TcKimlik;
use Stdnum\TR\Vkn;
use Stdnum\VN\Mst;

$tax = new Mst('0100000010');
var_dump($tax->withSuffix('001')?->toTenDigitBase()?->value() === $tax->value()); // bool(true)
$vkn = Vkn::fake(seed: 42);
var_dump(Mersis::fromVkn($vkn, '01234')->toVknCandidate()?->value() === $vkn->value()); // bool(true)
$owner = TcKimlik::fake(seed: 42);
var_dump(Mersis::fromTcKimlik($owner, '00012')->toTcKimlikCandidate()?->value() === $owner->value()); // bool(true)
var_dump(Mersis::fakeForVkn($vkn)->toVknCandidate()?->value() === $vkn->value()); // bool(true)
$ice = new Ice('000123456000124');
echo $ice->withEstablishment('0002', '01')->value(), PHP_EOL; // 000123456000201
$mf = new Mf('12a');
echo $mf->toSupplier('M', 'C', '007')?->toRegistrationCore()->value(), PHP_EOL; // 0000012A
```

## Reporting fields in Hong Kong and Pakistan

Retain the original control separately before converting. Both of these controls are externally supplied. A wrong character can still satisfy the grammar.

| Field | Operation | Result | Scope |
| --- | --- | --- | --- |
| [`hk.hkid`](../reference/hk.md#hk-hkid-provenance) | `toCivilNumber()` | `Hkid` | Remove any processing character. The existing `civilNumber()` gives the same field as text. |
| `hk.hkid` | `withCheckCharacter($character)` | `Hkid` | Supply or replace one ASCII digit or uppercase A. |
| [`pk.ntn`](../reference/pk.md#pk-ntn-provenance) | `toNumericItrs($checkDigit)` | `?string` | Append one ASCII digit to a numeric base. An alphanumeric base containing a letter gives `null`. |

Hong Kong's [Digital Policy Office schema, COM000002–3](https://www.digitalpolicy.gov.hk/en/our_work/data_governance/policies_standards/interoperability_framework/common_schemas/hkid_number/index.html) separates the HKID identifier and optional check digit. The [Inland Revenue Department, question 17](https://www.ird.gov.hk/eng/faq/dta_aeoi.htm) requires the full individual TIN equivalent for automatic exchange, “including the letter or numeral in the bracket (but without bracket)”. Use the canonical value with the supplied character for this purpose. This cannot establish tax residence.

The [State Bank of Pakistan, 6 June 2012 circular](https://www.sbp.org.pk/circulars/ref-no-dsdwcd-3-9-2012-611) specifies “Report only 8 - digits NTN through ITRS” including the check digit. The separate [FEOD Circular Letter No. 4, 14 July 2020, §3(v), issuer archive](https://archive.sbp.org.pk/sbp_bsc/BSC/epd/2020/CL4.pdf#page=1) illustrates a leading zero in the eight-digit NTN for V-20/V-21 export statements. `Ntn::parse()` keeps only the seven base positions, so pass the source digit again to recover the numeric reporting field. The [2022 alphanumeric provision, item 5](https://www.sbp.org.pk/circulars/ds-its-gen-000577-22) is outside this numeric operation.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\HK\Hkid;
use Stdnum\PK\Ntn;

$reported = new Hkid('Q000001(A)');
$civil = $reported->toCivilNumber();
echo $civil->value(), PHP_EOL; // Q000001
echo $civil->withCheckCharacter('A')->value(), PHP_EOL; // Q000001A

$ntn = Ntn::parse('0123456-7');
echo $ntn->value(), PHP_EOL; // 0123456
echo $ntn->toNumericItrs('7'), PHP_EOL; // 01234567
```

## Historical records

Keep the original record and the evidence for the transition. A candidate in the older format does not show that an older document ever existed. A corrected or reassigned number needs the issuing register.

| Selector | Earlier to later | Later to earlier | Applicable transition |
| --- | --- | --- | --- |
| `bd.nid` | `toNid17($birthYear): ?Nid` | `toNid13Candidate(): ?Nid` | Year-prefixed laminated-card input only. Ten-digit smart cards give null. Supply four ASCII year digits, with no age or date inference. |
| `cn.ric` | `toRic18($birthYear, $now): ?Ric` | `toRic15Candidate(): ?Ric` | Ordinary 19xx upgrade only. Supply a matching integer year and a `DateTimeImmutable` reference day. A mismatched year, an invalid date or a future date gives `null`. |
| `lk.nic` | `toNic12($birthYear): ?Nic` | `toLegacyCandidate($voterCode): ?Nic` | Ordinary 19xx replacement only. Supply the full year as an integer. A year that disagrees with the two year digits gives `null`. Keep the original V or X to reconstruct the number. |
| `za.enterprise_registration_number` | `toModern(): ?EnterpriseRegistrationNumber` | `toLegacyCandidate(): ?EnterpriseRegistrationNumber` | Year-based 51–99 series only. The numeric reverse requires 1951–1999 and an initial zero in the six-digit sequence. The CK marker is lost. |

- [Bangladesh Defence Finance](https://ccdfpfm.gov.bd/) instructs “Before your 13 digits NID please use year of birth to convert it to 17 digits.” Removing that supplied prefix recovers the submitted thirteen digits. The [three card generations](../reference/bd.md#bd-nid-provenance) remain independent at parse time.
- [Fuzhou's property transfer guidance, 11 June 2025](https://www.fuzhou.gov.cn/zgfzhd/znhd/sbdcdjhjyzx/esfbz/202506/t20250611_5031840.htm) identifies “一代身份证号码由15位自然升级为18位” and “只增加‘19’和尾数”. The [GB 11643-1999 control](../reference/cn.md#cn-ric-provenance) is recomputed. The older spelling drops the century digits and check character. The operation excludes other centuries and makes no inference about exceptional historical series.
- Sri Lanka's [DRP replacement FAQ](https://drp.gov.lk/en/faq.php) says “'0' is added before the last 04 numbers”. The [Tamil explanation and complete example](https://drp.gov.lk/ta/faq.php) supply the 19 prefix and the digit missing from the English example. This [specific replacement](../reference/lk.md#lk-nic-provenance) preserves the old nine digits. A new allocation after a citizenship change can differ.
- In South Africa, [Notice 1762 of 1999, Schedule §4, reproduced text](https://source.acts.co.za/companies-act-1973/notices_4_enterprises_incorporated_from_1951_to_the_end_of_1999_excluding_certain_companies_incorporated_during_1961_.php) specifies “adding the century” and “inserting a leading zero”. The [Registrar’s instructions, p. 3](https://archive.treasury.gov.za/legislation/pfma/practice%20notes/oag/2001-14%20Practice%20%20Note.pdf#page=3) say “the CK in front of Close Corporation numbers falls away”. Prior 00–11 blocks including certain 1961 companies received new numbers. The [historical reference](../reference/za.md#za-enterprise-registration-number-provenance) also leaves 12–50 unresolved.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BD\Nid;
use Stdnum\CN\Ric;
use Stdnum\LK\Nic;
use Stdnum\ZA\EnterpriseRegistrationNumber;

$nid = new Nid('0000012345678');
var_dump($nid->toNid17('1985')?->toNid13Candidate()?->value() === $nid->value()); // bool(true)
$now = new DateTimeImmutable('2026-01-01 UTC');
$ric = new Ric('000001850101018', $now);
echo $ric->toRic18(1985, $now)?->value(), PHP_EOL; // 00000119850101018X
$nic = new Nic('850010023X');
var_dump($nic->toNic12(1985)?->toLegacyCandidate('X')?->value() === $nic->value()); // bool(true)
$company = new EnterpriseRegistrationNumber('CK99/12345/23');
echo $company->toModern()?->toLegacyCandidate()?->value(), PHP_EOL; // 991234523
```
