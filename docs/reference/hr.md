# Croatia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Croatian ordinary passport numbers: 2009 and 2015 representations](#hr-passport-provenance)
- [Croatian poštanski broj](#hr-postanski-broj-provenance)
- [OIB across personal, tax and VAT registers](#hr-oib-multi-facet)
- [Croatian VAT (OIB)](#hr-vat-provenance)

<a id="hr-passport-provenance"></a>

## Croatian ordinary passport numbers: 2009 and 2015 representations

`hr.passport` · `Stdnum\HR\Passport`

This profile covers **SOURCED nine-decimal ordinary representation**
of the generations first issued 29 June 2009 and 3 August 2015. Complete national
history, exceptional classes and serial allocation remain **PARTIAL**.
`Stdnum\HR\Passport` accepts exactly nine ASCII decimal digits, preserving all
leading zeros. Detection is FORMAT_ONLY, with no national checksum or inference
of an issuing date, document class or current document status.

The independently qualified LEXICAL_ONLY Faker uses nine decimal draws. Generated
text may coincide with issued identifiers: it guarantees no assignment,
nonassignment, reservation, uniqueness, fictional holder or usable document.

Sources were inspected on 13 November 2026 using public official documentation
and fictional specimens, without personal lookups or verification submissions.

1. **2015 ordinary identifier, width and alphabet — SOURCED.**
   [PRADO HRV-AO-03001](https://www.consilium.europa.eu/prado/en/HRV-AO-03001/index.html)
   names the document “PUTOVNICA”, category passport, type ordinary, first issued
   3 August 2015 and marked valid in the inspected record. Its integrated
   biodata-card numbering is described as “Composition: NNNNNNNNN”, laser
   engraving, serial number. The same composition is separately described for
   the perforated inner-page and back-cover serial. This is the passport's
   repeated national serial, not the PRADO model code, a visa sticker number
   or an OIB. The entry attributes the record to Croatian document experts.

2. **2009 ordinary generation — SOURCED.**
   [PRADO HRV-AO-02001](https://www.consilium.europa.eu/prado/en/HRV-AO-02001/index.html)
   identifies “PUTOVNICA_PASSPORT_PASSEPORT”, ordinary passport first issued
   29 June 2009. Its numbering description likewise gives “Composition:
   NNNNNNNNN” and says the serial is perforated from page 3 through the back
   cover. The [Interior Ministry's passport-appearance page](https://mup.gov.hr/gradjani-281562/moji-dokumenti-281563/putovnica-330/izgled-putovnice/376)
   independently publishes a clearly marked 2009 SPECIMEN with passport number
   `007007007`. The adjacent reverse page separately labels OIB/PIN and shows
   eleven digits. The [actual issuer specimen image](https://mup.gov.hr/UserDocsImages/Dokumenti/ePutovnicastranica1.jpg)
   was independently downloaded and visually read. It witnesses significant
   leading zeros and identity separation, rather than proving allocation of
   every accepted string. The page's generation heading does not independently
   date every displayed image; the image's own issue date is 1 July 2009.

3. **Current issuer context and historical limits.** The Ministry's
   [passport guidance](https://mup.gov.hr/putovnica-330/330) explicitly describes
   passports issued by Croatia to its citizens and distinguishes the OIB needed
   for payment. It supplies document context, not an extra formation rule.
   PRADO also lists [HRV-AO-01002](https://www.consilium.europa.eu/prado/en/HRV-AO-01002/index.html),
   first issued 1 January 2000. That older generation's complete grammar was not
   independently qualified in this bounded investigation. No claim covers all
   pre-2009, collective, diplomatic, service, emergency or stateless/refugee
   travel-document numbering. The 2015 ordinary generation is independently
   qualified; later replacement generations cannot be certified by inference.

4. **Allocation and checksum residual — UNSOURCED
   (`hr-passport-allocation-history`).** No complete serial-allocation table or
   separate national checksum was obtained. No digit-prefix exclusion, all-zero
   ban or MRZ check is invented. The structural domain has 1,000,000,000 strings;
   unknown allocation permits false positives. Every final decimal is accepted
   independently of the others. OIB's eleven-digit grammar and arithmetic are
   not imported. Identity-card and visa numbers can share lexical shapes, so a
   match alone cannot distinguish the document that supplied the text.

5. **Detector, OCS and pinned comparison.** Microsoft's
   [Croatian passport DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-croatia-passport-number),
   updated 19 August 2024, independently describes nine digits without separators,
   but is detector evidence only. The Commission's 2014 OCS Croatian row describes
   the eleven-digit personal identification number, not this passport serial.
   The actual pinned stdnum-js 1.16.0 `src/hr/passport.ts`, SHA-256
   `d5f10dbc829614d42688fce772ce71f36b33fa3180a096c5f0e9f5ffa65c4b10`,
   accepts nine digits after Unicode/separator cleanup. Its PHP identity mapping
   is PARTIAL because strict input and sensitive-output contracts differ.

7. **Open reality and release risks.** Public specimens are limited reality
   evidence, not an issued-population census. No personal existence oracle or
   holder corpus was used; zero false negatives is not claimed. Complete
   allocation, exceptional classes and older/later generation continuity remain
   open. A lexical match proves no authenticity, issuance, assignment, ownership,
   expiry, current validity or travel eligibility.

<a id="hr-postanski-broj-provenance"></a>

## Croatian poštanski broj

`hr.postanski_broj` · `Stdnum\HR\PostanskiBroj`

**Accepted for the domestic field.** `hr.postanski_broj` represents Hrvatska pošta’s routing code. Its addressing instructions print 10000 Zagreb and 51260 Crikvenica for domestic delivery and 10001 Zagreb for a box. The UPU labels the field “Postcode” and specifies “5 digits to the left of the locality name”. **SOURCED** for five contiguous decimal digits. The UPU instructs senders to add the country designator HR and a hyphen “for mail sent from other countries”. The domestic field and its printed format comprise the five digits alone. International address lines with HR- are outside this selector. [Hrvatska pošta, Pravilno adresiranje pošiljaka](https://www.posta.hr/pravilno-adresiranje-posiljaka) · [UPU Croatia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/hrvEn.pdf)

**Scope and generation.** The UPU shows 52341 for a delivery office and 21001 for a box. These examples caution against classifying every ending in 1 as box-only. No postal-centre range, allocated office, box or locality is checked. The structural envelope can accept unused combinations. The Faker fixes the illustrated 100 prefix and pads one draw from 0–99 to two digits. Generation proves no allocation or delivery status.

<a id="hr-oib-multi-facet"></a>

## OIB across personal, tax and VAT registers

The Croatian *osobni identifikacijski broj* (OIB) is used for identification of people and taxpayers. For VAT purposes, `hr.vat` checks the same eleven-digit number with the ISO 7064 MOD 11,10 control. `Stdnum\HR\Vat` appears in the Vat, Company, Person and Tax scopes. No date of birth or person/company classification can be recovered from the digits. [Croatian VAT and OIB rules](#hr-vat-provenance)

<a id="hr-vat-provenance"></a>

## Croatian VAT (OIB)

`hr.vat` · `Stdnum\HR\Vat`

11 OIB digits with ISO7064 MOD11,10; no holder/date/leading-digit restriction.

**Generation.** Ten decimal body digits plus OIB ISO7064 MOD11,10 control.

### Validation rules

- Strip separators (whitespace, '-', '.', '/', ',', ':') and upper-case the input via the shared VatSeparators::strip(). **Library policy**.
- An optional leading 'HR' country prefix is stripped once (constructor path). **Sourced**.
- fromNationalNumber() (the EU\Vat dispatch entry) strips no prefix: a value still leading with 'HR' after separator stripping is a doubled prefix and is rejected as InvalidFormat. **Library policy**.
- After normalisation and prefix strip the value must consist of digits only, else InvalidFormat. **Sourced**.
- Exactly eleven digits, else InvalidLength. **Sourced**.
- ISO 7064 MOD 11,10 over all eleven digits (the running checksum must end at 1; the eleventh digit is the control digit), else InvalidChecksum. **Sourced**.
- No positional, leading-digit or date rule: the ten non-check digits are unconstrained (leading zeros valid) and encode nothing about the holder, so no future birth date policy applies. **Sourced**.
- Kind facets are class-level only (the type is not BranchFaceted): #[NumberType] declares kind Vat plus additionalKinds Company, Person and Tax for every value, because the OIB carries no holder-class discriminator (`hr-vat-person-possibility`). **Unsourced**.

**Rule sources**

- [Zakon o porezu na dodanu vrijednost, članak 77. st. 6][source-1] — Narodne novine / zakon.hr consolidated text, NN 73/13, 143/14, 115/16, 106/18, 121/19, 114/23, 152/24; retrieved 2026-07-23; [Zakon o osobnom identifikacijskom broju, NN 60/2008, čl. 3 st. 3][source-2] — Hrvatski sabor / Narodne novine, NN 60/2008; retrieved 2026-11-02. «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.»
- [Zakon o osobnom identifikacijskom broju, NN 60/08, čl. 3 st. 1; Pravilnik o osobnom identifikacijskom broju, NN 1/09, čl. 3 st. 1][source-2] — Hrvatski sabor / Narodne novine (Zakon); ministar financija (Pravilnik), NN 60/2008; NN 1/09. «The VAT id is the eleven-digit **OIB** (osobni identifikacijski broj) with an `HR` prefix: ten randomly chosen digits plus one ISO 7064 MOD 11,10 control digit.»
- [Zakon o osobnom identifikacijskom broju, NN 60/2008, čl. 3 st. 1][source-2] — Hrvatski sabor / Narodne novine, NN 60/2008; retrieved 2026-07-23. «Članak 3. (1) Osobni identifikacijski broj sastoji se od jedanaest znamenki…» «…deset znamenki koje su određene slučajnim odabirom i ne sadrže informacije koje pokazuju vezu s obveznikom osobnoga identifikacijskog broja kojemu je dodijeljen…»
- Pravilnik o osobnom identifikacijskom broju, NN 1/09, čl. 3 st. 1 — ministar financija, NN 1/09. «Određivanje osobnoga identifikacijskog broja podrazumijeva određivanje niza slučajno odabranih brojeva od 10 znamenaka te određivanje jedne znamenke koja je kontrolni broj po međunarodnoj normi ISO 7064 »Modul 11,10«.»
- [TIN Country Sheet: Croatia (HR), version 12/07/2023](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip) — European Commission, TIN on EUROPA (jurisdiction-supplied), version 12/07/2023; retrieved 2026-07-23. «The personal identification number is a constant identifier of any person (natural or legal) that the public authorities use in the official records, in their everyday work and by data exchange.»

### Limits of the evidence

- **UNSOURCED.** The OIB can be issued to natural persons. Under Zakon o OIB-u arts. 3–4 its digits do not reveal the holder class. The registry includes `Kind::Person` as a possibility, so a person-scoped search can also return an organisation’s OIB. [Evidence and open question](../../PROVENANCE.md#hr-vat-person-possibility)

### Issuance and scope

**Identifier `HR.OIB` — osobni identifikacijski broj.**

- **Issuing authority:** Ministarstvo financija – Porezna uprava (Ministry of Finance – Tax Administration)
- **English name:** personal identification number
- **Structure as published:** 11 digits: 10 randomly chosen digits carrying no information about the holder + 1 check digit (ISO 7064 MOD 11,10)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`HR-ZOIB`). «obveznici osobnoga identifikacijskog broja, kojima se osobni identifikacijski broj određuje i dodjeljuje, jesu: hrvatski državljani, …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`HR-OECD`). «The Republic of Croatia introduced the Personal Identification Number (OIB) in the Croatian legal system. The Ministry of Finance - Tax Administration is responsible for the assignation of the OIB to every person as a unique and obligatory identifier …».
- **Vat** — ambiguous, `Kind::Vat` declared (`HR-PDV77`). «PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«. … Porezna uprava dodijelit će PDV identifikacijski broj: … … Obveza za podnošenje zahtjeva za izdavanje PDV identifikacijskog broja ne odnosi se na porezn …».
- **Company** — issued for this purpose, `Kind::Company` declared (`HR-EUTIN`). «The personal identification number is a constant identifier of any person (natural or legal) that the public authorities use in the official records, in their everyday work and by data exchange.».
- **Social security** — distinct identifier, outside the registry vocabulary (`HR-HZZO`).

### Sources

- [Zakon o osobnom identifikacijskom broju, NN 60/2008][source-2]. Hrvatski sabor / Narodne novine. Current, accessed 2026-07-23. `HR-ZOIB`. «Članak 3. (1) Osobni identifikacijski broj sastoji se od jedanaest znamenki, i to od deset znamenki koje su određene slučajnim odabirom i ne sadrže informacije koje pokazuju vezu s obveznikom osobnoga identifikacijskog broja kojemu je dodijeljen te o …»

- [TIN Country Sheet: Croatia (HR), version 12/07/2023 — file TIN_-_country_sheet_HR_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `HR-EUTIN`. «The personal identification number is a constant identifier of any person (natural or legal) that the public authorities use in the official records, in their everyday work and by data exchange.»

- [Croatia - Information on Personal Identification Number (OIB)](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/croatia-tin.pdf). OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `HR-OECD`. «The Republic of Croatia introduced the Personal Identification Number (OIB) in the Croatian legal system. The Ministry of Finance - Tax Administration is responsible for the assignation of the OIB to every person as a unique and obligatory identifier …»

- [Zakon o porezu na dodanu vrijednost, članak 77. (NN 73/13, 143/14, 115/16, 106/18, 121/19, 114/23, 152/24)][source-1]. Narodne novine / zakon.hr consolidated text. Current, accessed 2026-07-23. `HR-PDV77`. «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.»

- [Odluka o iskaznici osigurane osobe Hrvatskog zavoda za zdravstveno osiguranje, NN 37/2026](https://narodne-novine.nn.hr/clanci/sluzbeni/2026_04_37_450.html). Hrvatski zavod za zdravstveno osiguranje / Narodne novine. Current, accessed 2026-07-23. `HR-HZZO`. «otisnute podatke: … – brojčanu oznaku matičnog broja osigurane osobe u obveznom zdravstvenom osiguranju (MBO) – OIB osigurane osobe»

**Identifier `HR.PDV-ID` — PDV identifikacijski broj.**

- **Issuing authority:** Ministarstvo financija – Porezna uprava, on VAT registration under Zakon o PDV-u čl. 77.
- **English name:** VAT identification number
- **Structure as published:** HR + the 11-digit OIB

| purpose | the authority says | library facet | source | quote |
|---|---|---|---|---|
| person | issued for it | `Kind::Person` declared | `HR-PDV77` | «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.» |
| tax | issued for it | `Kind::Tax` declared | `HR-PDV77` | «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.» |
| vat | issued for it | `Kind::Vat` declared | `HR-PDV77` | «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.» |
| company | issued for it | `Kind::Company` declared | `HR-PDV77` | «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.» |
| social_security | not issued for it | no `Kind` case (social security is outside the vocabulary, Registry and detection) | `HR-HZZO` | «– brojčanu oznaku matičnog broja osigurane osobe u obveznom zdravstvenom osiguranju (MBO)» |

| id | issuer | document | retrieved | status | quote that names the identifier |
|---|---|---|---|---|---|
| `HR-PDV77` | Narodne novine / zakon.hr consolidated text | [Zakon o porezu na dodanu vrijednost, članak 77. (NN 73/13, 143/14, 115/16, 106/18, 121/19, 114/23, 152/24)][source-1] | 2026-07-23 | current | «(6) PDV identifikacijski broj je osobni identifikacijski broj (OIB) kojemu se dodaje predznak »HR«.» |
| `HR-ZOIB` | Hrvatski sabor / Narodne novine | [Zakon o osobnom identifikacijskom broju, NN 60/2008][source-2] | 2026-07-23 | current | «Članak 3. (1) Osobni identifikacijski broj sastoji se od jedanaest znamenki, i to od deset znamenki koje su određene slučajnim odabirom i ne sadrže informacije koje pokazuju vezu s obveznikom osobnoga identifikacijskog broja kojemu je dodijeljen te o …» |
| `HR-HZZO` | Hrvatski zavod za zdravstveno osiguranje / Narodne novine | [Odluka o iskaznici osigurane osobe Hrvatskog zavoda za zdravstveno osiguranje, NN 37/2026](https://narodne-novine.nn.hr/clanci/sluzbeni/2026_04_37_450.html) | 2026-07-23 | current | «otisnute podatke: … – brojčanu oznaku matičnog broja osigurane osobe u obveznom zdravstvenom osiguranju (MBO) – OIB osigurane osobe» |

Further source material: [*Pravilnik o osobnom identifikacijskom broju*, NN 1/2009, 2 January 2009, articles 2–3](https://narodne-novine.nn.hr/clanci/sluzbeni/2009_01_1_6.html)

[source-1]: https://www.zakon.hr/z/1455/zakon-o-porezu-na-dodanu-vrijednost
[source-2]: https://narodne-novine.nn.hr/clanci/sluzbeni/2008_05_60_2033.html
