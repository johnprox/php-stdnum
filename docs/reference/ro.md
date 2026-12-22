# Romania

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Individual tax number (NIF)](#ro-nif-and-district-codes)
- [Personal numerical code (CNP)](#ro-cnp-provenance)
- [Romanian VAT (CIF)](#ro-cif-vat-provenance)
- [Romanian cod poștal](#ro-cod-postal-provenance)
- [Romanian national CAEN classes, revisions 2 and 3](#ro-caen-classification)
- [Romanian passport numbers: qualified numeric representation](#ro-passport-qualification)
- [Romanian trade register number](#ro-onrc-provenance)
- [Romanian and European activity codes](#romanian-and-european-activity-codes)

<a id="ro-nif-and-district-codes"></a>

## Individual tax number (NIF)

`ro.nif` · `Stdnum\RO\Nif`

ANAF assigns the *număr de identificare fiscală* to individuals who need a Romanian tax identifier and do not have a CNP. Romania's TIN sheet names it “Tax identification number (NIF)” and says it “can be used only for tax purposes.” The registry exposes the Person and Tax facets. Romanian tax procedure distinguishes this number from the personal code, enterprise registration and VAT fields. [Romania TIN sheet, 27 February 2025, §I.B and Annexes 1.B and 2.B][source-1] · [Tax Procedure Code, art. 82(1)(e)][source-2] · [Fiscal Code, art. 318(1)][source-3]

**Accepted input.** Whitespace and hyphens are removed. Empty or nondecimal text gives `InvalidFormat`, a width other than 13 gives `InvalidLength`, and a prefix other than `9000` gives `InvalidComponent`. The remaining nine digits are preserved. They encode no date, sex or district.

**Validation and generation differ.** ANAF's D112 form labels its `cnp_asig` field “1.CNP / NIF”. Its validator multiplies the first twelve digits by `279146358279`, sums the products and takes the remainder modulo 11, mapping 10 to 1. D300 applies the same control in its leading-9 branch. The generator draws eight digits after `9000` and appends the computed control. [ANAF D112, 7 September 2026](https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D112_XML_2026_0726_070926.pdf) · [D300 v12.0.2, 12 February 2026][source-4]

**Evidence limit.** The TIN sheet prints two different endings for the same body. Its table specimen ends in `789`, while the certificate ends in `785` and satisfies the deployed equation. The parser accepts both and reports no checksum corroboration. Accepting other tails is **UNSOURCED** (`ro-nif-no-checkdigit`). Whether every issued NIF satisfies the form's equation remains open. There is no public personal-existence check. [Romania TIN sheet][source-1]

<a id="ro-cnp-provenance"></a>

## Personal numerical code (CNP)

`ro.cnp` · `Stdnum\RO\Cnp\Cnp`

**Localized failures.** In [plain PHP](../guide/localization.md), pass a non-null result of `Cnp::check($input)` to `$messages->message($reason)`. Use `cnp.invalid` for a neutral refusal or `cnp.gender_mismatch`, `cnp.min_age` and `cnp.max_age` after applying a separate policy. A policy failure does not invalidate the number itself.

[Laravel’s dedicated rules](../integrations/laravel.md#dedicated-cnp-messages) localize requirements and inclusive age limits. The [Symfony CNP constraint](../integrations/symfony.md#cnp-parameters-and-privacy) keeps its original translation keys in the `validators` domain. Select the reader’s locale independently of Romania. The bundled messages disclose neither a submitted CNP nor its decoded attributes.

The constructor and [shared parsing and validation methods](api.md#validation) take an optional `now`. Supply the same reference date when reading a historic record or reproducing a fixture. For categories 7 and 8, keep the possible birth dates alongside the inferred date.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\Cnp\Cnp;

$now = new DateTimeImmutable('2026-06-15 UTC');
$fixture = Cnp::fake(
    birthDate: new DateTimeImmutable('2001-02-03 UTC'),
    county: '70',
    foreignResident: true,
    seed: 42,
    now: $now,
);
$cnp = Cnp::parse($fixture->compact(), now: $now);
var_dump($cnp->getCounty()->code === '70'); // bool(true)
var_dump($cnp->centuryIsInferred); // bool(true)
var_dump(array_map(fn ($d) => $d->format('Y-m-d'), $cnp->getBirthDateCandidates())
    === ['2001-02-03', '1901-02-03']); // bool(true)
```

`encodedSex()` maps the CNP gender enum when known. `encodedBirthDate()` withholds an inferred century on S=7/8. The shared civil age is then unavailable, while the established CNP age methods still use the selected date.

`getBirthDate()` returns the selected birth date. `getAge(at: $now)` calculates years, months and days using the local calendar date in `$now`. With no reference, it uses the current UTC day. `getAgeInYears()` and age-based checks such as `isAdult()` give the same result throughout the local birthday.

For presentation, `Stdnum\RO\Cnp\Enum\CnpFormat` offers `Raw` (default), `Separated` and `Masked`. A parsing failure throws `Stdnum\RO\Cnp\Exception\InvalidCnpException`. Inputs within the size limit receive a reason from `Stdnum\RO\Cnp\Enum\InvalidCnpReason`, as described below.

The Ministry of Internal Affairs assigns a *cod numeric personal* (CNP) to people born in Romania and to registered foreign residents. The Romanian TIN sheet says “The Personal Code (CNP) is issued by the Ministry of Internal Affairs and it is used also by the tax administration as a TIN”. The registry exposes the Person and Tax facets. The Tax Procedure Code also identifies the CNP for income-tax and social-contribution administration. [Romania TIN sheet, 27 February 2025, §I.A and Annex 1.A][source-1] · [Tax Procedure Code, art. 82][source-2]

**Representation and errors.** The compact form is `S YY MM DD JJ NNN C` without spaces. The parser checks the input bound first, then removes whitespace. It returns `InvalidFormat` for any other separator, nondecimal character or width other than thirteen. Subsequent checks run in the order below.

| Field | Accepted values and meaning | First failure |
| --- | --- | --- |
| S | 1/2 for births in 1900–1999, 3/4 for 1800–1899, 5/6 for 2000–2099. Odd/even encode male/female. 7/8 identify foreign residents with no stated century. A leading 9 belongs outside this profile. | `InvalidGender` |
| YYMMDD | A real calendar date no later than the reference day. Pass `now` to fix the reference, which defaults to the current UTC time. | `InvalidDate` |
| JJ | 01–47, legacy 48, 51/52, unified 70 or unresolved 80–83. Code 70 carries no county or ISO subdivision. No county name, purpose or subdivision is inferred for 80–83. | `InvalidCounty` |
| JJ = 48 and date | For compatibility with v0.1.0, the birth date must be on or before 3 August 1979. For S=7/8 an eligible earlier century reading can satisfy this limit. Code 47 follows the ordinary date rules. | `DefunctCounty` |
| NNN | The sequence is 001–999, including leading zeros. | `InvalidSequence` |
| C | Multiply the twelve body digits by the corresponding digits of `279146358279`. Take the sum modulo 11 and map remainder 10 to 1. | `InvalidChecksum` |

For S=7/8 the parser first tries 20YY and then 19YY, using a real, nonfuture date. The interpretation is **UNSOURCED** as an issuance rule. `centuryIsInferred` marks it and `getBirthDateCandidates()` exposes alternatives. Rejecting a future date is library policy (`ro-cnp-future-date`). The 2016 TIN sheet allowed S=9, while the 2025 edition gives “In the range 1...8” for the CNP. Use the separate [ANAF NIF](#ro-nif-and-district-codes) for the tax-administration identifier.

**Generation.** All eight named arguments to `Cnp::fake()` default to `null`.

| Argument | Type when supplied | Effect |
| --- | --- | --- |
| `gender` | `Stdnum\RO\Cnp\Enum\Gender` | Choose `Male` or `Female`. The default draws one. |
| `minAge`, `maxAge` | `int` | Inclusive age range, default 0–100. |
| `birthDate` | `DateTimeImmutable` | Fix the date instead of drawing from the age range. The range must still be valid. |
| `county` | `string` | Two-digit district code. The random pool contains 01–46, 51, 52 and 70. Codes 47, 48 and 80–83 require an explicit choice. |
| `foreignResident` | `bool` | When omitted, the generator uses a century-specific category. Passing `true` selects 7 or 8. |
| `seed`, `now` | `int`, `DateTimeImmutable` respectively | Fix the random draws and reference day. Omission uses a random seed and the current UTC day. |

The generator constructs a date in 1800–2099 that parses back to the requested or drawn date at `now`. For explicit 47 or 48, it limits both supplied dates and age windows to births through 3 August 1979. This conservative fixture policy also applies to 47 dates that the validator accepts. A future date or an impossible combination of constraints raises `InvalidArgumentException` before the first random draw. The generator chooses a sequence in 001–999 and computes the control. A synthetic code may coincide with an issued one.

**Authority and limits.**

- Code 47 membership is **SOURCED**. Romania's 2016 and 2025 CNP sheets both include it at positions 8–9 without a birth-date cutoff. The later edition lists “01 to 47, 51 and 52, 70 or 80 to 83”. Its specimen violates its own day rule and supplies no checksum evidence. The Ministry explains the nationwide use of 70 with SIIEASC in May 2024. [2016 sheet, Annex 1.A](https://web.archive.org/web/20160717171838id_/http://www.oecd.org:80/tax/automatic-exchange/crs-implementation-and-assistance/tax-identification-numbers/Romania-TIN.pdf) · [2025 sheet, Annexes 1.A and 2.A][source-1] · [Ministry of Internal Affairs](https://www.mai.gov.ro/precizari-in-ceea-ce-priveste-generarea-codului-numeric-personal/)
- Article 153(6)(a) describes JJ in terms of birthplace or domicile/residence at assignment. Article 153(6)(b) specifies “un număr de secvenţă, între 001 şi 999”. Decree 284/1979 reorganised Bucharest into six sectors. Annex 80 of the later, now repealed civil-status methodology dates the reorganisation to 4 August 1979 in its account of register custody. Neither document connects codes 47 or 48 to an encoded birth date. [HG 255/2024, art. 153](https://legislatie.just.ro/Public/DetaliiDocument/294571) · [Decree 284/1979](https://legislatie.just.ro/Public/DetaliiDocument/28216) · [HG 64/2011, Annex 80](https://legislatie.just.ro/Public/DetaliiDocument/126503)
- The county object and its exports retain the Romanian and ASCII labels for Bucharest sectors 7 and 8, `CountyKind::DefunctSector` and ISO subdivision `B` for 47 and 48. Authoritative evidence for this legacy mapping is limited. The published CNP field lists give no per-code names. These labels cannot establish a holder's birthplace, domicile or current residence. [Romania TIN sheet][source-1]
- Both sheets omit 48. The v0.1.0 admission boundary for 48 is **UNSOURCED** as an issuance rule (`ro-cnp-defunct-sector-cutoff`). It can accept an unassigned code or reject an undocumented historical assignment. No public CNP existence check resolves those risks. [Provenance register](../../PROVENANCE.md#ro-cnp-defunct-sector-cutoff)
- The checksum is **CORROBORATED** (`ro-cnp-checksum`). ANAF's D112 form deploys the calculation. An issuing population-register specification for the weights and remainder mapping remains unavailable. [ANAF D112, 7 September 2026](https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D112_XML_2026_0726_070926.pdf)

### Migrating county-code handling from v0.1.0

Otherwise-valid code 47 values can now pass even with births on or after 4 August 1979. For malformed values, `check()` may now reach `InvalidSequence` or `InvalidChecksum` where it previously returned `DefunctCounty`. County 48 keeps the same accepted inputs and earlier-century fallback.

At a reference of **4 December 2026 UTC**, synthetic `7080615471238` illustrates the change for categories 7 and 8.

| Result | v0.1.0 | Corrected interpretation |
| --- | --- | --- |
| Preferred birth date | 1908-06-15 | 2008-06-15 |
| Eligible birth dates, in order | 1908-06-15 | 2008-06-15, 1908-06-15 |
| Age in years | 118 | 18 |
| `centuryIsInferred` | true | true |

Canonical digits, scalar JSON and serialized field layouts stay the same. Rehydration recomputes derived fields. When comparing interpretations across versions, reparse stored text at its original explicit reference. Review cached or persisted birth dates, ages and any eligibility decisions that depend on those projections.

Detection credits the checksum and embedded date on every accepted branch, plus the region table for authority-listed codes including 47. With `Scope::kind(Kind::Person)` at the same reference, synthetic `1610910480118` previously had CNP as the unique top match. Its county code is 48, so CNP now ties at depth two with Montenegrin and North Macedonian JMBG and Slovenian EMŠO. Review code that assumes `best()` returns a candidate and handle a tied `top()` when it returns `null`.

Review synthetic fixtures that explicitly request a foreign-resident birth in county 47. For example, 1908-06-15 now decodes as 2008-06-15 at this reference, so the generator refuses that request. Use a fixed-century category if the fixture needs the 1908 birth, or choose a foreign-resident birth that reads back to its requested date.

<a id="ro-cif-vat-provenance"></a>

## Romanian VAT (CIF)

`ro.vat` · `Stdnum\RO\Vat`

The national form has two to ten digits, starts with a nonzero digit and uses the ANAF CUI/CIF check. A thirteen-digit CNP is a separate identifier.

**Generation.** Variable nonzero-leading body of 1..9 digits plus ANAF control.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'RO' country prefix is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'RO' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation digits only; empty/non-digit input is refused. **Sourced**.
- Parser length is 2–10 digits; a 13-digit CNP is refused here. **Sourced; minimum 2 follows the published arithmetic and nonzero-leading rule**.
- Leading digit must be nonzero, else InvalidFormat. **Sourced**.
- Check digit: right-align the body under `753217532`, sum products, multiply by 10, take mod11, map 10 to 0. **Sourced**.
- Class-level #[NumberType] metadata, not a validity rule: the maximal kind set is vat + person + tax (additionalKinds Kind::Person, Kind::Tax), but the value carries no offline discriminator between an entity and a natural-person (PFA) holder, so person is a possibility, never a per-value fact (the type is not BranchFaceted) (`ro-vat-person-possibility`). **Unsourced**.

**Rule sources**

- [Legea nr. 227/2015 privind Codul fiscal, art. 318 alin. (1), ANAF consolidated text; ro.vat cites EU/TAXUD and ONRC for the prefix][source-3] — Agenția Națională de Administrare Fiscală (ANAF), consolidated text, retrieved 2026-07-23 (status: current). «Codul de înregistrare în scopuri de TVA, atribuit conform art. 316 și 317, are prefixul RO, conform Standardului internațional ISO 3166 - alpha 2.»
- [ANAF D300 v12.0.2, 12 February 2026][source-4], cif field calls valid.isCUI; its isNumeric function accepts decimal digits only.
- [ANAF D300 v12.0.2][source-4] widget maxChars 10 and XML typeN(10). For a single-digit input the empty body gives control 0, while a leading 0 is forbidden: no one-digit value can pass. This is a derivation, not a separately quoted minimum-width sentence.
- [ANAF D300 v12.0.2, 12 February 2026][source-4], valid.isCUI explicitly rejects a leading 0.
- [ANAF D300 v12.0.2, named XFA script `valid.isCUI` attached to field `cif`][source-4], 12 February 2026.
- [Legea nr. 227/2015 privind Codul fiscal, art. 316-318][source-3] — Agenția Națională de Administrare Fiscală (ANAF), consolidated text, retrieved 2026-07-23 (status: current). «Codul de înregistrare în scopuri de TVA, atribuit conform art. 316 și 317, are prefixul RO … Organele fiscale competente vor înregistra în scopuri de TVA, conform prezentului articol, orice persoană care solicită înregistrarea»

### Limits of the evidence

- **UNSOURCED.** Under Codul fiscal arts. 316–317, a natural person carrying on independent activity can receive a VAT registration code. `Kind::Person` is in the registry, so a person-scoped search can also return a company CUI. The number cannot establish the holder class. [Evidence and open question](../../PROVENANCE.md#ro-vat-person-possibility)

### Issuance and scope

**Identifier `RO.VAT` — cod de înregistrare în scopuri de TVA.**

- **Issuing authority:** Agenția Națională de Administrare Fiscală (ANAF)
- **English name:** VAT registration code
- **Structure as published:** Prefix 'RO' + the fiscal registration code assigned under art. 316 or art. 317 of the Fiscal Code

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`RO-CF`). «Codul de înregistrare în scopuri de TVA, atribuit conform art. 316 și 317, are prefixul RO … Organele fiscale competente vor înregistra în scopuri de TVA, conform prezentului articol, …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`RO-CF`). «Codul de înregistrare în scopuri de TVA, atribuit conform art. 316 și 317, are prefixul RO».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`RO-CF`). «Fiecare număr de identificare în scopuri de TVA cuprinde un prefix în conformitate cu codul ISO 3166 - alfa 2 - prin care se identifică fiecare stat membru ce a atribuit respectivul număr.... Codul de înregistrare în scopuri de TVA, …».
- **Company** — distinct identifier, not declared (`RO-CPF`).

### Sources

- [Legea nr. 227/2015 privind Codul fiscal, ART. 316-318][source-3]. Agenția Națională de Administrare Fiscală (ANAF), consolidated text. Current, accessed 2026-07-23. `RO-CF`. Exact quotation unverified.

- [Legea nr. 207/2015 privind Codul de procedură fiscală, ART. 82 alin. (1)][source-2]. Agenția Națională de Administrare Fiscală (ANAF), consolidated text. Current, accessed 2026-07-23. `RO-CPF`. «Codul de identificare fiscală este: a) pentru persoanele juridice, precum și pentru asocieri și alte entități fără personalitate juridică, cu excepția celor prevăzute la lit. b), codul de înregistrare fiscală atribuit de organul fiscal; b)... …»

### Related identifiers

- **`RO.CUI` — codul unic de înregistrare** (Oficiul Național al Registrului Comerțului (ONRC), assigned under special law; ANAF assigns a 'cod de înregistrare fiscală' to entities outside the trade register). The authority issues it for: person, tax, company. Sources: [Romania (ANAF / Ministerul Finanțelor), via the OECD AEOI portal / European TIN Portal][source-1], [Agenția Națională de Administrare Fiscală (ANAF), consolidated text][source-2], [Agenția Națională de Administrare Fiscală (ANAF), consolidated text][source-3].

Further source material: [current D300 download page](https://static.anaf.ro/static/10/Anaf/Declaratii_R/300.html) · [12.0.0 XML specification, 10 February 2026](https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/structura_D300_v12.0.0_10022026.pdf)

The distinction between the CUI-based VAT number and a personal tax number also appears in the upstream discussion of Romanian CIF. The issuing-authority rules above determine the accepted field. [python-stdnum issue 231](https://github.com/arthurdejong/python-stdnum/issues/231)

<a id="ro-cod-postal-provenance"></a>

## Romanian cod poștal

`ro.cod_postal` · `Stdnum\RO\CodPostal`

`ro.cod_postal` covers the six-digit national postal-routing field. Poșta Română’s Annex 4A names it and defines its width: “Codul poştal este format din 6 cifre”. Column R runs from 0 to 9 and column J from 0 to 8. For Bucharest the remaining four positions run from 0000 to 9999. Elsewhere N1 is 0–7. When N1 is 5 or 6, N2 is 1–9. The issuer notes that some reclassified localities retain rural codes. Its examples include 327256, 615200, 615202, 611156, 510128 and 041255. **SOURCED** for those positional rules. [Poșta Română, Annex 4A](https://www.posta-romana.ro/cnpr-data/_editor/files/2016-09/Anexa%204A.pdf)

**CORROBORATED** for using prefixes 01–06 to select the Bucharest suffix rule. The UPU names the six-digit postcode, identifies the sector field and prints the postal operator’s 060274. In the issuer’s May 2016 workbook all six Bucharest sectors have matching two-digit prefixes. Across the three worksheets, all 37,914 distinct six-digit values fit the grammar. The workbook is a dated observation. A future sector or service family outside this evidence could be refused. The validator imposes no directory-derived list of the 47 observed prefix pairs. Unallocated pairs and suffixes can pass. [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/rouEn.pdf) · [Issuer workbook, May 2016](https://data.gov.ro/dataset/3eb7dc31-e53e-4c09-b2e2-87c909e68fb6/resource/37d0d6e2-6e99-4913-a863-0373e80b80f2/download/infocod-mai-2016.xls)

Input, canonical text and display are six unseparated ASCII digits. Only the modern six-digit family is qualified. The synthetic Faker uses the witnessed 06 sector and one zero-padded draw from 0000–9999. Locality, current allocation and delivery need an address or operator directory. [Poșta Română lookup](https://www.posta-romana.ro/cauta-cod-postal.html)

<a id="ro-caen-classification"></a>

## Romanian national CAEN classes, revisions 2 and 3

`ro.caen_rev2` · `Stdnum\RO\CaenRev2` · `ro.caen_rev3` · `Stdnum\RO\CaenRev3`

The Institutul Național de Statistică (INS) publishes the national classification. Order 337/2007 calls it “Clasificarea activităţilor din economia naţională” and names the edition “CAEN Rev. 2”. Its fourth level has a “cod numeric de 4 cifre (clase)”. Order 377/2024 names “Clasificarea activităților din economia națională — CAEN Rev. 3” and describes classes as a “cod numeric de patru cifre”. The national annexes print undotted class keys. Both contracts have the purpose `Kind::EconomicActivity`. [Rev. 2 Gazette, pp. 5–47](https://www.onrc.ro/documente/caen/0293.pdf) · [Rev. 2 electronic text at ANAF](https://static.anaf.ro/static/10/Anaf/AsistentaContribuabili_r/CAEN2008.htm) · [Rev. 3 Gazette, pp. 2–32](https://www.onrc.ro/documente/caen/Monitorul_Oficial_385_CAEN_Rev.3.pdf)

| Permanent selector | Instrument | Effective | Class members |
| --- | --- | --- | ---: |
| `ro.caen_rev2` | INS Order 337 of 20 April 2007, Gazette 293 of 3 May 2007, art. 3 and annex | 1 January 2008 | 615 |
| `ro.caen_rev3` | INS Order 377 of 17 April 2024, Gazette 385 of 25 April 2024, art. 2 and annex | 1 January 2025 | 651 |

**SOURCED.** The parser accepts an exact four-character ASCII digit string that occurs in the selected annex. `0111` and `9900` are members of both. `4719` belongs only to Rev. 2 and `4712` only to Rev. 3. Other hierarchy levels, punctuation (including `01.11`), whitespace and well-shaped nonmembers such as `9999` fail. The reason order is the input bound, digit notation, width, then membership. Generic failure reasons after the bound are `InvalidFormat`, `InvalidLength` and `InvalidComponent`. The edition has its own typed exception. Membership establishes a class in a publication. A particular enterprise's registered activity requires evidence from its filing. [Portal Legislativ, Rev. 2](https://legislatie.just.ro/Public/DetaliiDocument/81727) · [Portal Legislativ, Rev. 3](https://legislatie.just.ro/Public/DetaliiDocumentAfis/282063)

**Filing and historical use.**

Justice Order 2938/C/2024 arts. 1–5 govern trade-register updates and new registrations. An update application gives the principal activity in Rev. 3. New registrations use Rev. 3 after Order 377/2024 takes effect. Existing registrations follow the procedures for updating the registered activity. The edition applicable to a statistical return depends on its reporting instructions. [Justice Order 2938/C/2024](https://legislatie.just.ro/Public/DetaliiDocument/293047)

HG 284/2025 art. I amended HG 656/1997 art. 5¹(2)–(3). Art. II starts the 18-month implementation period on 25 March 2025. During that period, both classifications were valid for uses outside statistics. HG 788/2026 arts. I–II established a further six-month period from 1 October 2026 under the same non-statistical provision, reaching 1 April 2027. Use the issuing or receiving body's filing rules for a specific date and transaction. The PHP types continue to read historical and current records by explicit edition. [HG 284/2025](https://onrc.ro/documente/clasificari%20caen.pdf) · [HG 788/2026](https://legislatie.just.ro/Public/DetaliiDocument/314970)

**Code, label and edition.**

The complete ordered national sets equal the class keys in the immutable EU NACE Rev. 2 and Rev. 2.1 maps respectively after removing the single division dot. The rebuild checks both directions and order before accepting reuse. PHP reads those pinned keys and derives the national spelling. It loads the Romanian title map only for `label()`. A CAEN class-only value has no public hierarchy traversal. National filings, spellings, titles and selectors retain their own identities. [NACE design](eu.md#eu-nace-classification)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\CaenRev2;
use Stdnum\RO\CaenRev3;

// Retail via mail-order houses or Internet
$historic = CaenRev2::parse('4791');
// Intermediation in non-specialised retail
$current = CaenRev3::parse('4791');
// Intermedieri în comerțul cu amănuntul nespecializat
echo $current->label(), PHP_EOL;
echo $current->compact(), PHP_EOL; // '4791'
```

Raw formatting, string conversion and JSON yield the same four digits. `CaenFormat::Masked` emits four asterisks. Use an edition-specific validator, cast or Doctrine type for a single-edition field. For mixed data, persist the selector alongside the text. Scope-limited detection can legitimately return both CAEN editions at the same rank. Parsing preserves the CAEN edition. Call [`toNace()`](#romanian-and-european-activity-codes) to obtain the corresponding NACE class in Rev. 2 for CAEN Rev. 2 or Rev. 2.1 for CAEN Rev. 3. [Framework contracts](../development/architecture.md#framework-adapters)

Each native Faker draws one index from its edition's complete ascending class population. An explicit seed leaves global MT untouched and wraps at 2³². A null or omitted seed consumes one global seed draw. An injected clock has no effect. Seed 42 gives `4671` in Rev. 2 and `4727` in Rev. 3. The fixture represents a published activity class. It carries no evidence that an enterprise undertakes that activity. [Native Faker](../guide/generation.md)

**Reproduction and rights.**

The rebuild pins the raw publications by SHA-256 and independently checks the four-digit columns of both legal portal annexes and the INS correspondence workbook distributed by ONRC in September 2026. Rev. 2 labels use ANAF’s electronic legal text with wrapped title cells joined, retaining cedilla spellings. The builder records page-specific readbacks where the scanned Gazette differs, including the printed duplicate word in `3092`, `8430` (social protection) and punctuation. Gazette 403 of 29 May 2008 corrects the original Rev. 2 heading for `3250`, adding the conjunction between medical and dental instruments. ANAF includes that correction. The Rev. 3 builder reads the printed Gazette and verifies every title against its independent legal portal rendering, including the separate class `3250` wording. Searches of the official instruments and rectifications found no corresponding Rev. 3 class correction. The correspondence workbook provides a second national membership check only. [Rev. 2 rectification](https://legislatie.just.ro/Public/DetaliiDocument/93476) · [September 2026 INS workbook at ONRC](https://www.onrc.ro/documente/anunturi/Tabel-Corespondenta-CAEN-Rev.2-CAEN-Rev.3_septembrie-2026.xlsx)

```sh
python3 bin/generate-caen.py
python3 bin/generate-caen.py --sources "$SOURCE_DIR" --php php8.5
```

The first command verifies packaged label hashes and shared key order. The second reproduces both artifacts offline, using Poppler’s `pdftotext -raw` for the Rev. 3 Gazette. Add `--write` to regenerate. With `--php` the public contracts are exercised on all 20,000 fixed-width edition/code combinations and their complete generation populations. Romanian Law 8/1996 art. 9(b) excludes official legislative and administrative texts from copyright. The distribution attributes the class headings to INS and ships only their derived Romanian resources. [Romanian Law 8/1996](https://legislatie.just.ro/Public/DetaliiDocument/201472) · [Builder, source and artifact digests](../../bin/generate-caen.py) · [Attribution](../../NOTICE.md)

<a id="ro-passport-qualification"></a>

## Romanian passport numbers: qualified numeric representation

`ro.passport` · `Stdnum\RO\Passport`

`Stdnum\RO\Passport`, registered as `ro.passport`, accepts **eight or nine bare
ASCII decimal digits**, with **FORMAT_ONLY** detection and no checksum
corroboration. Every leading zero and supplied position is significant. There is
no trimming, case conversion, Unicode folding, punctuation removal, OCR repair,
padding or truncation. The existing input bound precedes character and length
checks. Empty or nondecimal input gives InvalidFormat; otherwise an unsupported
width gives InvalidLength.

This is a sensitive Document identifier, with an additional Person facet, not a
permanent personal number. Parsing supplies no evidence of authenticity,
assignment, nonassignment, uniqueness, ownership, holder identity, nationality,
status, expiry or travel eligibility. No lookup or network request is performed.

All sources were read on 13 November 2026. Grades apply to individual claims,
not to the country or the entire type.

**Issuer illustration and field identity.**

The [DGP teaching extract](https://pasapoarte.mai.gov.ro/wp-content/uploads/2022/04/Manual_PersonalizareDocumenteCalatorie_Extras.pdf)
is a Ministry of Internal Affairs, General Directorate for Passports publication,
*Personalizarea documentelor de călătorie*, București **2019**, Anul IV. April
2022 in its upload path is not its edition date. The 26-page PDF is 539,463 bytes,
SHA256 `5237095f82904430f2f32000084247dd5b2794722e73f326885d8b26e24687af`.

Printed p.15 names VIZ field 05 **“Numărul pașaportului”** and describes a maximum
nine-character field assigned by the issuing state. That capacity alone supplies
no national grammar. Printed p.17, PDF index 14, illustrates **050000028** in MRZ
positions 1–9, with **9** separately at position 10. The image was visually read,
in addition to layout-preserving text extraction: the extraction separates the
characters and an exact contiguous-number search alone misses it. Its illustrated
PE code identifies the simple electronic passport; it is not a serial prefix.
Only the isolated number is retained in fixtures, without the illustration's
name, personal number or complete MRZ.

The adjoining explanation explicitly names the national number in positions 1–9
and its separate MRZ control at 10. Independent ICAO 7,3, 1 arithmetic gives
`0×7+5×3+0×1+0×7+0×3+0×1+0×7+2×3+8×1 = 29`, hence control 9. This is not a control
inside the national number: its ninth digit is 8. **SOURCED:** the illustrated
nine-digit value, field identity and separation of the MRZ control. **Not
SOURCED:** the proposition that all Romanian numbers, classes or generations
must have exactly nine decimal digits.

**Independent technical definition.**

Microsoft's [Romania passport number](https://learn.microsoft.com/en-us/purview/sit-defn-romania-passport-number)
names this identifier and describes **“eight or nine digits without spaces and
delimiters”**. Its Checksum entry is **“No”**. The retrieved page visibly says
updated **19 August 2024**; HTML `ms.date` is 13 September 2023 and `updated_at`
is 15 June 2026. These are documentation metadata, not Romanian issuance or legal
commencement dates.

This is Microsoft's DLP sensitive-information definition, using nearby keywords
and optional date evidence. Its syntax is independent technical corroboration,
not Romanian issuing law. Its lack of a DLP checksum does not prove that the
issuer has no internal allocation or controls. stdnum-js cites Microsoft; it is
not a second independent formation witness.

- **Nine-digit numeric representation.** **CORROBORATED** as an envelope: DGP's published illustration and Microsoft's explicit technical description agree. Only the individual DGP illustration is issuer-sourced.

- **Eight-digit numeric representation.** **CORROBORATED**, with Microsoft as the sole explicit technical witness; no eight-digit DGP specimen or issuer formation text was obtained. No specific generation or class is inferred.

- **Exact ASCII, no cleanup, significant zeros.** Explicit API representation policy for the documented decimal syntax; no integer conversion or normalization claim.

- **No national checksum enforcement.** No qualified national control equation was established in the reviewed material. The parser asserts none; ICAO's separate check is not imported.

- **All strings within the envelope, including zeros.** **UNSOURCED allocation residual**, deliberately no rejecting allocation rule: 100 million eight-digit plus 1 billion nine-digit representations pass. Many may be unissued.

- **Exhaustive historical and class coverage.** **UNSOURCED and not claimed**. Other historical/alternative forms remain outside this bounded capability, rather than being declared impossible issued numbers.

**Current law and European document generations.**

[HG557/2006, supplied consolidated view](https://legislatie.just.ro/Public/DetaliiDocument/300277)
was adopted 26 April 2006 and published in Monitorul Oficial 376 on 2 May 2006. The
retrieved view includes the 22 August 2025 consolidation. Article 2 and annexes 1–3
identify diplomatic, service and simple electronic passports, and separately
identify passport-number and MRZ data. [HG677/2025](https://legislatie.just.ro/Public/DetaliiDocument/301574),
adopted 21 August 2025 and published in Monitorul Oficial 788 on 22 August 2025,
amends HG556/2006's temporary forms and HG557's electronic forms. Its domestic
temporary-passport QR transition starts 15 September 2025; previous applications
retain their prior regime. These provisions qualify classes and applicability,
not eight/nine-digit allocation or a national checksum. The complete retrieved
act bodies and annexes were read; no universal numeric grammar was established
in them. This is a bounded review, not a claim that no such text exists anywhere.

The [PRADO Romanian passport category](https://www.consilium.europa.eu/prado/ro/prado-documents/rou/A/docs-per-category.html)
currently lists ordinary AO04001, AO03001, AO02001; service AS03001; and temporary
AP02001, AP01002. First-issue dates include 4 September 2024, 1 January 2019 and
31 December 2008. This is **SOURCED generation context**, not an exhaustive
serial grammar or complete history. Catalogue validity flags never become
runtime status checks. Diplomatic passports are named in law even though the
retrieved category index has no diplomatic entry.

The API requires no issue date and invents no cutoff, prefix, temporary,
diplomatic or service exception. Accepted width cannot identify a generation or
class. Broader history and alternative forms remain unqualified. Numbers issued
under an older regime are not reinterpreted using a newer document layout.

**Reality, allocation and privacy risks.**

No public personal-passport existence oracle or issued-number corpus is used.
The issuer illustration tests a real source's example, not an issued population;
it cannot prove absence of false negatives. The eight-digit primary-source gap,
complete class/history coverage and issued-number reality testing remain open
risks in issued-population coverage and rule provenance. No real-person dataset, passport-image fixture, holder lookup,
authority submission or issuer contact is introduced. Source documents stay
with their publishers.

The accepted 1.1 billion representations exceed anything proved allocated. No
all-zero, leading-prefix or other plausible allocation prohibition is invented.
This false-positive exposure and possible exclusion of unqualified historical
forms are explicit costs of a nonexhaustive FORMAT_ONLY capability.

**Generation**

The Faker emits **nine ASCII decimal digits only**, nine draws from the existing
portable RNG. This source-supported lexical subset is **LEXICAL_ONLY**, not an
issuer formation algorithm. It does not sample eight-digit forms or infer an
allocation prefix from the single DGP illustration. Sampling uses nine decimal
draws within a one-billion-string lexical envelope, without an allocated-series
filter. No claim that the finite seeded PRNG reaches every string is made.

An independent Python calculation fixes the expected results for 32 seeds. The builder never imports a passport validator or
Faker. Explicit seeds preserve global MT state; null seed consumes the existing
single global seed draw. The optional clock is accepted and ignored. No
nonassignment, reservation, fictional holder, uniqueness or valid-document
promise follows; generated strings can coincide with issued numbers.

**Sensitive data, integration and TD3 boundaries.**

String conversion and JSON return canonical text. Select the masked format for display. `value()`, `compact()` and explicit Raw disclose
the exact input. Returned strings and application request/logging policy remain
caller responsibilities.

All seven existing generic integrations recognize the registered identity.
Typed framework fields support editing and persistence.

[`TravelDocument\Td3`](travel-and-post.md#td3-passport-machine-readable-zones) remains independent and unchanged. A national
number is not a complete MRZ. Appending 9 to the DGP example produces ten digits
and is rejected; appending a control to an eight-digit number can itself look
like a nine-digit national number. The API cannot infer that provenance and
never strips a digit or compares documents automatically.

<a id="ro-onrc-provenance"></a>

## Romanian trade register number

`ro.onrc` · `Stdnum\RO\Onrc`

Both layouts expose `registerCode(): string`, `countyCode(): string`, `sequenceNumber(): string` and `registrationYearDigits(): string`. The uppercase register code preserves the J, F or C distinction. The other fields retain all digits, including a two-digit legacy year or a one-digit county. `checkDigit(): ?string` reads the verified final C position of the [ONRC national layout](https://www.onrc.ro/index.php/ro/). It returns `null` on legacy numbers with slashes. No century is supplied. Under the national format `00` marks a national allocation. A county retained at conversion does not establish a current address.

**PARTIAL.** The Oficiul Național al Registrului Comerțului (ONRC) assigns this number to a professional entered in the trade register. Article 7 distinguishes the three registers. Articles 88(b) and 89(1)(a) list the trade register number, CUI and EUID separately. A fiscal code, VAT identification, EUID, company name or sequence alone cannot represent this field. [Law 265/2022][source-5]

- **Holder facets.** **SOURCED.** Article 7(1)(c) assigns a register to “persoanelor fizice autorizate, întreprinderilor individuale și întreprinderilor familiale”. ONRC identifies this register with F. Its number can represent an individual professional or a family undertaking. The prefix cannot distinguish those forms. F carries Company and Person as possible facets. J and C carry Company. Both presentations preserve the section. [Law 265/2022, art. 7][source-5], [ONRC format notice](https://www.onrc.ro/index.php/ro/).

- **National structure.** **SOURCED.** The ONRC notice names the field and gives its structure as “Noul format al numărului de ordine din registrul comerțului este următorul: YAAAAXXXXXXJJC”. Y is J for the general legal-person register, F for authorized individuals, individual and family enterprises, or C for cooperatives. AAAA is registration year. XXXXXX is a zero-padded, six-digit per-register sequence. The sequence starts at one under article 7(2). JJ is two county digits. C is one decimal control. [ONRC, notice dated 1 October 2024](https://www.onrc.ro/index.php/ro/), [Law 265/2022][source-5].

- **Control.** **SOURCED** for the national form only. The revised notice shows “J=74/F=70/C=67” and “+A+A+A+A+X+X+X+X+X+X+J+J”. Add the letter's numeric ASCII code and the twelve decimal digits individually. The units digit must match the final digit. The original October notice identifies a control without giving the equation. ONRC's written reply to a software supplier illustrates the composition of a national J registration whose nonzero county contributes six to the sum. Swapping out the county would change its control. [ONRC updated text](https://www.onrc.ro/index.php/ro/), [third-party facsimile of ONRC reply](https://drive.google.com/file/d/1-3S5MStH2uu5P75fwthN11VNqQub3GuK/view).

- **Transition and office.** **SOURCED.** New national allocations use county 00 from the July 2024 transition. A converted earlier registration uses its last registered county. The new number remains stable on domestic moves. Conversion occurs on specified changes affecting registration documents. A national-format number can therefore contain a pre-2024 year. Before 2024 JJ must be nonzero. After 2024 it must be 00. Either is possible in 2024 because the year cannot distinguish the July day. The historic county form can still circulate. [ONRC notice](https://www.onrc.ro/index.php/ro/), [ISCIR transition circular](https://iscir.ro/wp-content/uploads/2025/02/comunicat-CIRCULARA-ONRC-10.02.2025-1.pdf).

- **County form.** **SOURCED** for section, county, positive sequence and registration year. Historical Norms 773/P/608/1998, article 96(4), specify “cod statistic județ - număr de ordine în registru - anul” for F and J. Cooperatives also had their own register under the 2008 norms. **CORROBORATED** for the written form. It contains an uppercase section, optional single space, one or two county digits, slash, nonzero decimal sequence, slash and two or four year digits. The 1993 Gazette prints two-digit years and spacing variants. A 2020 ONRC-hosted filing shows one- and two-position renderings of Alba's code. The parser accepts ASCII lowercase as an input convenience and preserves the county and sequence spelling and the supplied year width. It does not infer a century. Four-digit legacy years later than 2024 are rejected. [Historical norms, article 96](https://legislatie.just.ro/Public/DetaliiDocument/14701), [2008 order](https://www.onrc.ro/documente/legislatie/Ordin_Nr_2594_2008.pdf), [1993 Gazette, issue 77](https://upload.wikimedia.org/wikipedia/commons/7/70/Monitorul_Oficial_al_Rom%C3%A2niei._Partea_I_1993-04-23%2C_nr._77.pdf), [ONRC-hosted filing, section 3](https://www.onrc.ro/documente/proiecte/fuziuni/fuziune%20-%20ECOLLECT%20VISION%20SRL.pdf).

- **Unchecked allocations.** **UNSOURCED** for a complete, period-qualified table of rejecting office codes and local sequence limits for this register. No width beyond the common input budget is imposed on the old sequence. Impossible years, office codes and unallocated sequences may pass. The contract preserves documented complete forms and can reject other transcriptions. Field separators are significant in the old form. An offline conversion cannot establish issuance or a common holder.

**County and national candidates.** For the last county registration before a qualifying change, `toNationalCandidate(?string $registrationYear = null): ?Onrc` preserves the register, year, numeric sequence and county, then calculates the national control. The [ONRC reply, third-party copy of a worked composition](https://drive.google.com/file/d/1-3S5MStH2uu5P75fwthN11VNqQub3GuK/view) identifies XXXXXX as “numărul de ordine din registrul comerțului”. For a pre-2024 move between counties, the last registration year can differ from the original one. The reply does not resolve which year to use after re-registration. Both projections preserve the year of the supplied record. Confirm the migrated number independently before linking it. The [F example in §4](https://www.pfa.whd.ro/noul-format-al-numarului-de-ordine-din-registrul-comertului) corroborates zero padding. Supply four ASCII digits when the original has only two. A malformed argument raises `InvalidArgumentException`. A missing century, conflicting year, sequence requiring more than six significant digits, wrong source layout or invalid target returns `null`.

`toCountyCandidate(): ?Onrc` requires a national number with a nonzero county. The result uses two county digits, the unpadded sequence and a four-digit year. It cannot restore original padding or recover earlier offices. County 00 has no such predecessor. For records from 2024, verify the transition and office independently.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\Onrc;

$old = new Onrc('J01/00019/91');
var_dump($old->toNationalCandidate()); // NULL
$converted = $old->toNationalCandidate('1991');
echo $converted?->value(), PHP_EOL; // J1991000019015
echo $converted?->toCountyCandidate()?->value(), PHP_EOL; // J01/19/1991
```

Both pinned libraries have a Romanian ONRC module. The common detection depth does not credit the modern checksum to legacy matches. The F register covers authorized individuals, individual enterprises and family undertakings. The prefix cannot distinguish them. ONRC's allocation rules provide no qualified test-only range for generating examples. The fixture constructions use no register queries.

The national-format Faker covers the J register in 2025, the first full calendar year after the transition. It fixes office 00 and selects a sequence from 000001 through 999999, then appends the units digit of ASCII J plus the sum of the twelve digits. The fixed year makes fixtures independent of the clock. Legacy, converted, F and C entries remain validation-only branches. The sequence represents a structural fixture and carries no registration or availability claim.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/romania-tin.pdf
[source-2]: https://static.anaf.ro/static/10/Anaf/cod_procedura/Cod_Procedura_Fiscala_2023.htm
[source-3]: https://static.anaf.ro/static/10/Anaf/legislatie/Cod_fiscal_norme_2023.htm
[source-4]: https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D300_v12.0.2_12022026.pdf
[source-5]: https://www.onrc.ro/documente/Legea%20nr.%20265_2022.pdf

## Romanian and European activity codes

`CaenRev2::toNace(): NaceRev2` and `CaenRev3::toNace(): NaceRev21`
insert the class dot. Each [NACE class](eu.md#eu-nace-classification)
converts back with `toCaen()`. The [INS annexes and membership checks](#ro-caen-classification)
establish the exact 615 and 651 class keys in the corresponding editions.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\CaenRev3;

$class = CaenRev3::parse('0111');
echo $class->toNace()->value(), PHP_EOL; // 01.11
var_dump($class->toNace()->toCaen() == $class); // bool(true)
```

To compare a CAEN Rev. 2 class with Rev. 3, call `toNace()`, review all
`rev21Matches()` results and call `toCaen()` on each candidate. One class
can have several matches.

Keep the filing edition. [Eurostat close matches](eu.md#nace-correspondences)
are useful for research across editions. They cannot select a Romanian
filing code or replace the national correspondence instructions.
