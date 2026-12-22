# European Union

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [EORI conversions](../guide/eori.md)

- [National civil number rules](#national-civil-number-rules)
- [EORI envelope and qualified UK construction](#eu-eori-provenance)
- [EU excise operator number](#eu-excise-provenance)
- [EU special-scheme identification numbers](#eu-oss-provenance)
- [European VAT dispatch and the German VAT number](#eu-vat-provenance-and-dispatch)
- [Euro banknote serial number](#eu-banknote-provenance)
- [European Community substance inventory number](#eu-ecnumber-provenance)
- [NACE classification and edition identity](#eu-nace-classification)
- [NACE correspondences](#nace-correspondences)

<a id="national-civil-number-rules"></a>

## National civil number rules by issuing register

A birth number's date, control or presentation rules depend on its own issuing register. These are national fields with distinct selectors.

- **[Czech rodné číslo](cz.md#cz-rc-provenance).** The ten-digit form starts in 1954. MZ ČR's *Struktura rodného čísla* says that zero controls on remainder 10 were generally allocated until 1985, but “není vyloučeno, že se v minimálním počtu vyskytly i po tomto roce”. The rule therefore has no upper year cutoff (`cz-rc-remainder10-no-year-bound`, **CORROBORATED**). For post-1985 values ending in 0, roughly one in eleven that ordinary modulo 11 would reject can pass. The MV register can also contain issued anomalies, including impossible dates. There is no public personal-existence oracle.

- **[Czech month offsets](cz.md#cz-rc-provenance).** Act 133/2000 §13(5) names the exceptional **ten-digit** form with +20/+70. Section 13(4) defines the nine-digit pre-1954 form separately, with +50 for women. A nine-digit value that depends on +20/+70 fails with `InvalidDate`.

- **[Danish CPR](dk.md#dk-cpr-provenance).** CPR-kontoret's *Personnummeret i CPR-systemet* tabulates all century/sequence intervals. They cover 0001–9999, with 0001 and 0002 the first male and female sequences. The omission of 0000 supports a derived rejection (`dk-cpr-reject-0000`, **CORROBORATED**).

- **[Dutch BSN](nl.md#nl-bsn-provenance).** RvIG's *Logisch Ontwerp BSN* specifies “Lengte 8..9” and directs “Indien het nummer 8-cijferig is, dan moet in de elfproef een voorloopnul toegevoegd worden.” Eight digits are padded for the checksum, and fewer digits give `InvalidLength`. Newly generated official numbers have nine digits.

- **[Finnish HETU](fi.md#fi-hetu-provenance).** The 900–999 serial range requires `allowArtificial: true` on construction or a parsing method. HE 132/2022 explains “Väestötietojärjestelmästä ei koskaan myönnetä keinotunnuksia.” Vero illustrates the artificial form with `150600A905P`. An organisation-managed Kanta temporary ID uses an OID plus a local identifier and is outside this option.

- **[Swedish personal and coordination numbers](se.md#se-coordination-date-domain).** The national publications illustrate twelve-digit compact spelling. The parser also accepts the documented presentation tolerances. The two numbers have different date and sequence domains.

<a id="eu-eori-provenance"></a>

## EORI envelope and qualified UK construction

`eu.eori` · `Stdnum\EU\Eori`

**Encoded fields.** `jurisdictionCode(): string` returns the uppercase issuing prefix, including GB or XI where applicable. `nationalIdentifier(): string` preserves the remaining characters including case and punctuation. [European Commission, EORI format](https://taxation-customs.ec.europa.eu/customs/customs-procedures-import-and-export/customs-operations/economic-operators-registration-and-identification-number-eori_en) describes “An EORI number” with “A country code of the issuing EU country (2 letters)”. This code says nothing about the holder's nationality. See the separate UK and representation rules below.

Current EUR-Lex HTML links returned
size-refusal pages; the actual official consolidated PDFs were acquired and read.
The source list below names the exact EORI identifier rather than importing a
rule solely because it mentions another number from the same country.

- **Identity and customs purpose, including other persons.** SOURCED; Customs is library facet policy. Delegated Regulation 2015/2446, [consolidated 1 July 2026](https://eur-lex.europa.eu/legal-content/EN/TXT/PDF/?uri=CELEX:02015R2446-20260701), Article 1(18), printed p4, explicitly names “Economic Operators Registration and Identification number”; Articles 6–7, p16 cover other persons and invalidation.

- **Country field and national envelope.** SOURCED. Implementing Regulation 2015/2447, [consolidated 1 July 2026](https://eur-lex.europa.eu/legal-content/EN/TXT/PDF/?uri=CELEX:02015R2447-20260701), Article 7 and Annex 12-01. Introductory notes p462 define a/n/an and maximum variable length. Title I D.E.1 p463 names EORI, an..17; Title II §2 item 1 p464 names “EORI number” and specifies a2 plus an..15.

- **Current issuing context.** SOURCED. [Commission EORI page](https://taxation-customs.ec.europa.eu/customs/customs-procedures-import-and-export/customs-operations/economic-operators-registration-and-identification-number-eori_en), Format, Who needs and Request sections: two issuing-EU-country letters plus up to 15 alphanumeric characters. Issuer is distinct from holder nationality.

- **Future annex replacement.** SOURCED effective date. [Implementing Regulation 2024/250](https://eur-lex.europa.eu/eli/reg_impl/2024/250/oj/eng), 10 January 2024, OJ 12 February 2024, Article 1(5)/Annex III. Article 2(3) defers point (5) until **1 March 2027**. Its unchanged a2/an..15 envelope is future corroboration, not the currently applicable annex.

- **ASCII graphic transport envelope, distinct from complete national formation.** CORROBORATED envelope; national alphabet unqualified. [Irish Revenue AISV2/CCI rules](https://www.revenue.ie/en/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf), **v3.09, 21 October 2026**, R0928 printed p67 explicitly names EORI/TCUIN and specifies `[A-Z]{2}[\x21-\x7E]{1,15}`. [HMRC phase 6 R0850](https://developer.service.hmrc.gov.uk/guides/ctc-traders-tis/documentation/phase-6-rules/R0850.html) agrees. Commission DDCOM20.4.0-v1.00, 6 April 2022, V.8 p151 corroborates the same EORI/TCUIN field. This union field does not prove that every printable symbol is issued in EORI; the EC prose's alphanumeric description does not establish an exhaustive EORI-only character table either. Preserve punctuation and declare the resulting exposure. EOS-DDNA25.00 referenced by DDCOM was not acquired.

- **Finnish hyphen is part of the illustrated EORI.** SOURCED hyphen specimen. Finnish Customs [3 July 2023 release](https://valtioneuvosto.fi/en/-/2912305/eori-number-needed-when-declaring-imports), repeated [24 August 2023](https://valtioneuvosto.fi/en/-//162752825/importer-check-if-your-business-id-is-also-an-eori-number-and-be-prepared-that-the-eori-number-application-service-may-be-busy), explicitly identifies the Finnish EORI as FI plus Business ID and illustrates `FI1234567-8`. This is EORI-specific evidence against a letters/digits-only body, not evidence that every other graphic symbol is issued.

- **Ordinary GB/XI numeric representation.** SOURCED 12-digit subset. [HMRC Introduction](https://www.gov.uk/guidance/economic-operators-registration-and-identification-eori/introduction), published 24 January 2025, updated 10 September 2025, Background and objective: GB has 12 digits and example GB123456789000; XI has the same digits with XI prefix. VAT registration is unnecessary.

- **Extended widths and conflict.** CORROBORATED acceptance of interval. [HMRC checker](https://www.tax.service.gov.uk/check-eori-number), read-only hint: GB, 12 or 15 digits. [BOD4](https://www.gov.uk/government/publications/import-and-export-end-use-bill-of-discharge-bod4), published 10 May 2016, updated 20 January 2021, Details names EORI and says 12 to 15. The latter is an end-use form context, still public and not withdrawn. Neither establishes exhaustive allocation. XI extended widths additionally rely on the manual's same-digits relationship.

- **Prefix representation.** SOURCED UK context; library representation policy. [HMRC EORI design pattern](https://design.tax.service.gov.uk/hmrc-design-patterns/eori-numbers/) permits UK input with spaces and upper/lowercase letters. Prefix folding is a parser convenience; no EU national-body case equivalence is established. Outer-only trimming and refusal of internal separators are declared API policies.

- **GB/XI customs use.** SOURCED context. HMRC introduction distinguishes UK-law GB from EU-law XI. [NI guidance](https://www.gov.uk/guidance/using-an-eori-number-from-an-eu-country-for-goods-moving-in-and-out-of-northern-ireland), 6 July 2026, requires EU-established businesses to use EU-country EORI for CDS/GVMS, with separately listed GB exceptions. These are use/eligibility rules, not constructor checks.

- **Romanian formation alternatives.** SOURCED context; complete formation not enforced. AVR Order 1760/2023, technical norms 8 August 2023, published Monitorul Oficial 763/23 August 2023, [Articles 2(a), 3 and 12](https://legislatie.just.ro/Public/DetaliiDocument/273915). Article 12 names “Numărul EORI”: RO plus up to 15 alphanumeric characters, CUI/fiscal/VAT/CNP and foreign-country/identity/document alternatives. Article 12(2) deals with an embedded issuing-country code. Article 12(3) is ROT + foreign ISO2 + three-digit guarantee association + at most nine holder characters.

- **Similar Romanian number is different.** SOURCED residual. The same act's Article 2(b), 17 and 18 separately name “număr de înregistrare în sistemul informatic”, which can share RO+country+identifier syntax. It must not be asserted to be EORI solely from that shape.

- **National currency/historical limits.** SOURCED context; national rules unqualified. The Commission [2022 national implementation compilation](https://taxation-customs.ec.europa.eu/system/files/2022-06/EORI%20National%20implementation.pdf), 62 pages, RO pp50–52 predates the 2023 law and contains an older TIR form. [French customs](https://www.douane.gouv.fr/fiche/le-numero-eori-economic-operator-registration-and-identification), updated 9 December 2025, distinguishes SIREN/SIRET and foreign-person branches and describes a 2026 SIRET transition without an exact universal cutoff. No rejection is inferred from an application transition.

The requested [Romanian customs landing](https://www.customs.ro/e-customs/eori)
returned 403 to local acquisition; indexed content points to the 2023 norms.
Portal Legislativ was readable through the web reader despite local HTTP 403.
The undated legacy `4.customs.ro` illustration was not fully acquired and is not
promoted to a current national issuance rule or a committed official specimen.

Independent vectors predate the validator: Commission May 2024 guidance,
[Annex I D.E.1](https://taxation-customs.ec.europa.eu/document/download/bbe4c653-3b6d-4bed-932c-61bb77711384_en?filename=EN_EORI+Guidance+document.pdf),
printed pp32–33 supplies PL1234567890ABCDE and CZT0530123456789; HMRC supplies
GB123456789000. The Finnish Customs specimen adds an independently published
hyphenated EORI. XI's corresponding example and the Romanian foreign/TIR cases
are separately labeled constructions, never published specimens or allocation
receipts. The independent Python builder and JavaScript/PHP readbacks exercise
syntax, widths, prefix eligibility and exact seeded construction without reading
production rules into their expected outputs.

issued-example remains bounded: published illustrations corroborate rejecting envelope
rules, but there is no exhaustive issued-population qualification, independently
published XI extended-width specimen or issued GB 13/14 population here. No
generated value is submitted to a registry and no real personal data is collected.
Historical [withdrawn VAT Notice 702](https://www.gov.uk/guidance/imports-and-vat-notice-702),
updated 9 October 2019, §8.8 names EORIs beginning HA/GD but supplies no complete
shape or current status. It remains historical evidence, not proof those holders
were invalid. A complete HA/GD grammar is outside this explicitly scoped API;
inventing GBHA/GBGD or importing VAT's short forms would violate the distinction between those fields.

Registry\Provenance declares the three acceptance residuals. EU27 admit every
case-preserved 94-symbol ASCII graphic body of length 1..15; the additional 32 printable symbols per position can be false positives against
national formation, and lowercase issuance and allocation remain unchecked. GB/XI each admit the sum of 10^12,
10^13, 10^14 and 10^15 numeric bodies; the additional 13/14 widths may be false
positives. Neither a primary envelope nor these specimens proves no false
negative.

Faker independently qualifies only the ordinary GB/XI 12-digit lexical subset,
with GB default. It makes exactly twelve decimal draws through the portable RNG,
uses uint32 seed normalization, preserves MT for an explicit seed, takes one MT
seed draw for null, refuses unqualified selectors before drawing and ignores
`now`. There is no retry, checksum, VAT-linked prefix, fixed `000` suffix or
status probe. **LEXICAL_ONLY** does not mean nationally issued: no allocation,
registration, nonassignment, uniqueness, reservation, fictional holder or customs
eligibility guarantee follows. Complete EU national generators are unqualified.

<a id="eu-excise-provenance"></a>

## EU excise operator number

`eu.excise` · `Stdnum\EU\Excise`

**Encoded fields.** `jurisdictionCode(): string` returns the two-letter scheme prefix, including EL. `nationalIdentifier(): string` preserves the eleven national positions including case. [Regulation 612/2013, Annex II](https://www.legislation.gov.uk/eur/2013/612/data.html) specifies the “EXCISE NUMBER” and “Nationally assigned, unique code”. Neither field establishes an active operator registration or authorisation.

**PARTIAL, with a Danish test-data Faker.** Each issuing administration records its economic operators in SEED. The Commission's EMCS conveys movement data. The SEED register regulation names the “EXCISE NUMBER” and its national field “Nationally assigned, unique code”. The contract targets the excise operator's harmonised identifier in that field. A VAT number, a movement's 21-character ARC and the 22-character Global Excise Trader Identifier identify different things. [Regulation 612/2013, Annex II, code list 1](https://eur-lex.europa.eu/legal-content/EN/TXT/PDF/?uri=CELEX%3A02013R0612-20260212), [2026/51 amendment](https://carina.gov.hr/UserDocsImages/dokumenti/Trosarine/Propisi/Direktive%20-%20Uredbe/Commission%20Implementing%20Regulation%20%28EU%29%202026-51%20of%2011%20December%202025.pdf), [Commission EMCS description](https://taxation-customs.ec.europa.eu/taxation/excise-duties/emcs_en), [HMRC EMCS rule R030](https://developer.service.hmrc.gov.uk/guides/excise-movement-control-system-api-tis-4-2/documentation/rules.html)

- **Common field.** **SOURCED.** The regulation's Annex II specifies two country-code letters and eleven national alphanumeric characters. A Polish example is provided. French customs explicitly describes thirteen alphanumerics for operator numbers and publishes French and Belgian examples. Denmark's EMCS data type specifies `[A-Z]{2}[a-zA-Z0-9]{11}`. The compact string preserves zeros and case, including lowercase national letters. National registers can restrict the alphabet further. [612/2013, Annex II](https://www.legislation.gov.uk/eur/2013/612/data.html), [French customs GAMM@ FAQ, question 5](https://www.douane.gouv.fr/sites/default/files/uploads/files/2019-10/gamma_faq_vfV5.pdf), [Danish Tax Agency schema, ExciseNumberType](https://github.com/skat/emcs-b2b-ws-test-data/blob/a090cf6d01c65dfa221cc0b46087f6ff469b5ecd/schema/types.xsd).

- **Jurisdiction and period.** **SOURCED** for the EMCS Member State list, including EL for Greece. The 27 EU Member States are covered, together with XI for Northern Ireland and GB for historical UK participation. From 2021 the Commission distinguishes Northern Ireland. HMRC also assigns GB for present British domestic transactions. The input alone cannot date a registration or establish authorisation for a particular movement. Older French procedures identified warehousekeepers with a twelve-character number for each duty-suspension warehouse. Those references fall outside this harmonised operator profile. [2022/1636, Annex II](https://eur-lex.europa.eu/legal-content/EN/TXT/PDF/?uri=CELEX%3A02022R1636-20260212), [2020/1811, recital 5](https://www.legislation.gov.uk/eur/2020/1811/pdfs/eur_20201811_adopted_en.pdf), [HMRC GB/XI registrations](https://www.gov.uk/guidance/excise-movement-and-control-system-how-to-register-and-use), [French customs BOD 6464, §2.2](https://www.douane.gouv.fr/sites/default/files/dana/files/6464.pdf).

- **National rules and role.** **UNSOURCED** for uniform serial allocation, national controls or identification of an operator by the spelling alone. Some operator, warehouse and temporary-authorisation fields share this envelope. French customs expressly distinguishes a consignee's operator registration from the warehouse entry. A mistyped reference, a warehouse number or an unallocated national body can pass. Local checks cannot establish SEED status, authorised goods, registration or holder identity. [612/2013, Annex II](https://www.legislation.gov.uk/eur/2013/612/data.html), [French customs FAQ](https://www.douane.gouv.fr/sites/default/files/uploads/files/2019-10/gamma_faq_vfV5.pdf).

**SOURCED Faker domain.** The Danish Tax Agency links its test data for EMCS Phase 4. Exactly eleven records explicitly label an operator's **Excise Number**. The Faker selects one complete value in issuer order with a single portable draw from 0 to 10. The separately labelled tax warehouse references are excluded. The clock has no effect. Seed 42 chooses the seventh record. Repetition is possible. These examples qualify the Danish test profile only. No production registration query or personal existence check was performed. [Tax Agency integration instructions](https://skat.dk/erhverv/afgifter-paa-varer-og-ydelser-punktafgifter/afgifter-naar-du-handler-med-udlandet/om-emcs/implementeringsvejledning-for-b2b-webservices), [issuer test records, pinned revision](https://github.com/skat/emcs-b2b-ws-test-data/blob/a090cf6d01c65dfa221cc0b46087f6ff469b5ecd/README.md)

**French correspondence.** French Customs names the operator’s *numéro d’accise* and specifies thirteen alphanumeric characters beginning with FR. Its historical ISOPE instructions give FR plus six digits, W and four digits for authorised mineral-oil warehousekeepers, the same pattern with R for registered consignees, and FR0 plus five digits, H and four digits for pure vegetable-oil warehousekeepers. A 2011 circular illustrates the W branch with FR000987W1045. These role- and procedure-specific layouts narrow the French national field within the harmonised operator identity. Customs also uses site references in certain roles. Local parsing cannot distinguish such roles or verify an authorisation. Python `fr.accise` therefore retains its PARTIAL correspondence to `eu.excise`. The parser imposes no French national control on other jurisdictions. [French Customs activity form instructions](https://www.douane.gouv.fr/fiche/fiches-dactivite-evaluez-votre-activite-fiscale) · [ISOPE authorisation notice, section 1](https://www.douane.gouv.fr/sites/default/files/uploads/files/2019-10/habilitationmac_notice_hors_DCAQ.pdf) · [Circular 11-016, §12](https://www.douane.gouv.fr/sites/default/files/bod/src/dana/da/F2_11-016.pdf)

<a id="eu-oss-provenance"></a>

## EU special-scheme identification numbers

`eu.oss` · `Stdnum\EU\Oss`

**Encoded fields.** `schemeCode(): string` distinguishes EU, IM and IN. `jurisdictionCode(): string` preserves the three decimal positions, including historical or special codes. [Regulation 2020/194 Annex I][source-1] names “EUxxxyyyyyz” and “the 3-digit ISO numeric code of the Member State of identification”. See the 826 and 900 qualifications below. `serialNumber(): string` reads the assigned field of five digits for EU or six for IM and IN, including any leading zeros. `checkDigit(): string` returns the final digit as supplied. The parser does not verify the arithmetic. A scheme prefix does not confirm registration or an intermediary relationship.

EU, IM or IN followed by a three-digit jurisdiction code, five (EU) or six (IM and IN) serial digits and one check digit.

**PARTIAL.** A Member State of identification allocates a special-scheme reference to a non-Union supplier, an import-scheme supplier or an intermediary. The Commission describes the first as an “individual VAT identification number” using “EUxxxyyyyyz”. It distinguishes the intermediary's own identification from the separate IM number for each represented supplier. In the Union scheme a business uses its domestic VAT number, already covered by the national VAT contracts. A single EU/Tax family uses the existing per-value facets. EU and IM also carry Vat. IN carries Tax alone. [Commission registration guide](https://vat-one-stop-shop.ec.europa.eu/one-stop-shop/register-oss_en), [Implementing Regulation 2020/194, Annex I, row 1][source-1]

- **Written form.** **SOURCED.** Annex I row 1 and footnotes 1–3 specify uppercase EU, IM or IN, the three decimal places of the issuing jurisdiction, a serial assigned by that jurisdiction and a final decimal check digit. EU serials have five positions. IM and IN serials have six. Preserve all zeros in the compact spelling. Reject punctuation, letters in the numeric fields and truncated references. Customs guidance also distinguishes older declaration-field representations supporting a domestic VAT number. Those represent a different data element. [2020/194 Annex I][source-1], [Irish Revenue, AIS change notice, p. 3](https://www.revenue.ie/en/customs/businesses/electronic-systems/ais/ecustoms-notifications/2022/ecustoms-notification-48-2022.pdf).

- **Member State field.** **SOURCED** for ISO numeric codes of the Member State of identification. The structural table covers the 27 EU members and preserves leading zeroes in 040 and 056. The earlier non-Union MOSS rule used the same EU format, when the United Kingdom (826) also administered the scheme. HMRC closed registration for supplies after December 2020. For import transactions, the USPS field table includes Northern Ireland (900), and HMRC describes both the supplier and intermediary registrations. Accept 900 in IM and IN. Northern Ireland's goods arrangements supply no non-Union services registration under EU900. This permits historical references without establishing their current validity. [2012/815 Annex I](https://www.legislation.gov.uk/eur/2012/815/data.xht), [UK MOSS closeout](https://www.gov.uk/guidance/register-and-use-the-vat-mini-one-stop-shop), [UN Statistics country codes](https://unstats.un.org/unsd/methodology/m49/overview/), [USPS IOSS field table](https://cat-faq.usps.com/s/article/Import-One-Stop-Shop-IOSS), [HMRC intermediary registration](https://www.gov.uk/guidance/register-to-act-as-an-intermediary-for-the-vat-import-one-stop-shop-scheme).

- **Check and allocation.** **SOURCED** for the presence of one terminal check digit. **UNSOURCED** for a common equation or safe serial subrange across all three fields. The Commission annex, registration guide and Irish customs rule BR3402 identify the digit without its arithmetic. A mistyped decimal can therefore pass. The jurisdiction check contributes region-table evidence alone. No registration database was queried. [Commission annex][source-1], [Irish customs rule BR3402](https://www.revenue.ie/en/customs/businesses/electronic-systems/ais/ecustoms-notifications/2022/ecustoms-notification-48-2022.pdf).

- **Scheme period.** **SOURCED.** The original MOSS EU reference predates the July 2021 e-commerce expansion. IM and IN belong to the import scheme. Regulation 2026/1869 schedules its registration-information and annex changes for 2027 and 2028. The current contract checks the cited 2026 fields and the historical non-Union EU field. Serial values do not date registration or demonstrate that a business can use the scheme. [Commission guide](https://vat-one-stop-shop.ec.europa.eu/one-stop-shop/register-oss_en), [2026/1869 arts. 2–4](https://eur-lex.europa.eu/eli/reg_impl/2026/1869/oj/eng).

Irish Revenue's guidance asks that the IOSS identification number be kept confidential, with its communication kept to a minimum, and that it be provided securely when a transport company forwards it to customs. String conversion and JSON expose the complete reference. Select a mask for display and control access to stored copies. The independent fixtures combine documented jurisdictions with synthetic serials. The reviewed materials supply no designated constructive test series for tax registrations. Validation establishes neither assignment nor customs clearance. [Irish Revenue, Tax and Duty Manual §8](https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/part10-special-schemes/vat-ecommerce-rules/import-one-stop-shop-ioss.pdf)

**Native generation.**

Non-Union scheme EU number for Austria with numeric code 040, five serial positions and an opaque decimal check. After EU040 draw 0–99999 padded to five places, then 0–9. The library chooses the serial and final digit. Import schemes, UK historical registration and live OSS status are outside generation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="eu-vat-provenance-and-dispatch"></a>

## European VAT dispatch and the German VAT number

`de.vat` · `Stdnum\DE\Vat` · `eu.vat` · `Stdnum\EU\Vat`

The European wrapper routes a prefixed number to its national validator. [Country prefix and dispatch](#country-prefix-and-dispatch)

### German national VAT number

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `DE` country code is removed before validation. **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 9 digits. **Sourced**.
- Otherwise, nine digits passing the check digit followed by a five-digit Unterscheidungsmerkmal other than 00000 — a Wirtschafts-Identifikationsnummer — is rejected UnsupportedIdentifierClass instead of InvalidLength (declared class de-widnr). **Library policy**.
- A leading zero is accepted if the check digit passes, as in `000000003`. **UNSOURCED** as an issuance rule. [Leading-zero policy](../../PROVENANCE.md#de-vat-leading-zero)
- Check digit: the ninth digit satisfies ISO/IEC 7064 MOD 11,10 over the nine digits (running checksum = 1). **Sourced**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `DE` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.

**Rule sources**

- domain knowledge (BZSt / python-stdnum de/vat) — no document named. «The intracommunity form prefixes `DE`.»
- BZSt Merkblatt on the USt-IdNr (structure table: "neun, nur Ziffern") — Bundeszentralamt für Steuern (BZSt). «the issuing authority's own structure spec (the BZSt *Merkblatt* on the USt-IdNr) lists Germany as **"neun, nur Ziffern"** (nine, digits only) with no leading-digit constraint»
- Validation and typed failures; shape per WIdV § 1(1) and AO § 139c(5a). «Die Wirtschafts-Identifikationsnummer enthält an ihrem Ende zusätzlich ein Unterscheidungsmerkmal nach Absatz 5.»
- BZSt Merkblatt on the USt-IdNr (structure table: "neun, nur Ziffern") — lists no leading-digit constraint while the same table states such rules for other states — Bundeszentralamt für Steuern (BZSt).
- ISO/IEC 7064 MOD 11,10. «The German VAT check digit is the standard **ISO/IEC 7064 MOD 11,10** algorithm over the first eight digits.»

### Issuance and scope

**Identifier `DE.USTIDNR` — Umsatzsteuer-Identifikationsnummer.**

- **Issuing authority:** Bundeszentralamt fuer Steuern (BZSt), on application
- **English name:** VAT identification number
- **Structure as published:** DE + 9 digits

**Uses in the registry**

- **Vat** — issued for this purpose, `Kind::Vat` declared (`DE-UStG-27a`). «Das Bundeszentralamt fuer Steuern erteilt Unternehmern im Sinne des § 2 auf Antrag eine Umsatzsteuer-Identifikationsnummer.».
- **Company** — issued for this purpose, `Kind::Company` declared (`DE-UStG-27a`).

### Sources

- [Umsatzsteuergesetz (UStG) § 27a Umsatzsteuer-Identifikationsnummer][source-2]. Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet. Current, accessed 2026-07-23. `DE-UStG-27a`. «Das Bundeszentralamt fuer Steuern erteilt Unternehmern im Sinne des § 2 auf Antrag eine Umsatzsteuer-Identifikationsnummer.»

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf). European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [Jurisdiction's name: Germany - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Germany). Current, accessed 2026-07-23. `OECD-DE`. «The Federal Central Tax Office (Bundeszentralamt fuer Steuern) issues a uniform and permanent tax identification number (TIN) to every individual who is subject to tax, for purposes of unambiguous identification in taxation procedures.... …»

### Related identifiers

- **`DE.STEUERNUMMER` — Steuernummer** (The competent local Finanzamt). The authority issues it for: tax, company. ⚠ The quote behind company does not name the identifier. Sources: [European Commission, DG TAXUD - European TIN Portal](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en), [OECD (jurisdiction-supplied by Germany)][source-3], [Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet][source-2].
- **`DE.WIDNR` — Wirtschafts-Identifikationsnummer** (Bundeszentralamt fuer Steuern (BZSt)). The authority issues it for: tax, company. ⚠ The quote behind company does not name the identifier. Sources: [Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet](https://www.gesetze-im-internet.de/ao_1977/__139a.html), [OECD (jurisdiction-supplied by Germany)][source-3], [Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet][source-2].

- **Wirtschafts-Identifikationsnummer (W-IdNr.) with Unterscheidungsmerkmal** (`de-widnr`, `de.vat`, `eu.vat`). [WIdV §1(1)](https://www.gesetze-im-internet.de/widv/__1.html) gives the base as `DE` and nine digits. [AO §139c(5a)](https://www.gesetze-im-internet.de/ao_1977/__139c.html) specifies a five-digit discriminator. The VAT parsers report `unsupported_identifier_class` when the nine digits pass the German VAT check and the discriminator differs from `00000`. The EU parser requires `DE`. The national VAT parser reports the same reason with or without the prefix.
  The separate [W-IdNr parser](de.md#de-widnr-provenance) accepts bases that can fail the VAT check. When a bare base matches both formats, use the source field to select the parser.
  Applying WIdV §1(2) requires separate evidence that the VAT number was issued by 30 November 2024. Appending the initial discriminator `00001` from §1(5) only constructs a candidate. [VIES](../guide/online-verification.md#check-a-registration) reports registration for intra-EU transactions. A domestically registered trader can receive a negative result. Neither result establishes W-IdNr assignment or the original VAT issue date.

### Country prefix and dispatch

Call `toNational()` on a parsed `Stdnum\EU\Vat` to read the validated
`NationalVatNumber` object. It takes no date. Use `instanceof` to access
national operations. In the other direction, `Vat::fromNational($national, $now)`
selects the prefix from the national class supported by the library and
validates the result. An unregistered implementation of the
interface raises `InvalidArgumentException`. For BG, CZ and LV supply a
`DateTimeImmutable` even for company forms. Omitting it raises
`InvalidArgumentException`. A number invalid on that day raises
`Stdnum\EU\InvalidVatException`. Both directions preserve the canonical national value.
Neither checks registration.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Vat;

$eu = Vat::fromNational(new Stdnum\RO\Vat('11111110'));
echo $eu->value(), PHP_EOL; // RO11111110
var_dump($eu->toNational() instanceof Stdnum\RO\Vat); // bool(true)
```


- Separators stripped (whitespace, '-', '.', '/', ',', ':') and the value upper-cased. **Library policy**.
- The normalized value must begin with a two-letter prefix. A missing or malformed prefix gives `InvalidFormat`. No separate grade is assigned to this representation rule.
- The prefix must resolve to a member state with a national VAT type in the library registry (Registry::byIso, Kind::Vat, implementing NationalVatNumber, never the dispatcher itself); otherwise InvalidComponent, unless the declared-class rule below applies. **Library policy**.
- Prefix 'EU' (and the Iso::EU jurisdiction) never resolves to a member state: the dispatcher refuses to route into its own jurisdiction. **Corroborated**.
- Prefix 'EL' (Greece's VAT prefix) resolves to member state GR. **Sourced**.
- When the prefix resolves to no member state, a value matching a declared unsupported identifier class — the non-Union OSS number ('EU' + 9 digits) or a Northern Ireland 'XI' VAT (9-digit GB-format body passing the HMRC mod-97 / mod-97-55 test, optionally + 3 digits) — is rejected UnsupportedIdentifierClass instead of InvalidComponent. **Library policy**.
- When the prefix resolves to a country that registers no national VAT type, a value matching a declared unsupported identifier class — the IOSS number ('IM' + 10 digits; `IM` resolves to Iso::IM) or the IOSS intermediary number ('IN' + 10 digits; `IN` resolves to Iso::IN) — is rejected UnsupportedIdentifierClass instead of InvalidComponent. **Library policy**.
- The dispatcher calls `fromNationalNumber()` on the remainder. The national type does not strip a second prefix. For instance, `DEDE…` and `ELGR…` give `InvalidFormat`. In [French VAT](fr.md#fr-vat-key-width-and-siren-luhn), the national key itself can be `FR`, so a 13-character input starting with `FRFR` can be valid. **Library policy**.
- All national rules (format, length, components, checksum, embedded dates) are the national type's; its rejection reason is propagated verbatim, except for the declared EX class in the next row. The reference instant ($now) is forwarded to national types whose validation depends on it (TemporalNationalVatNumber: the BG/CZ/LV personal-code VAT forms). **Library policy**.
- When the national type refuses the value, a value ending in `EX` whose remainder is a valid VAT number of a member state — the cross-border SME scheme's EX number, declared class `eu-sme-ex-number` — is rejected as UnsupportedIdentifierClass instead of the national reason. **Sourced (the class and its suffix)**.
- The dispatcher accepts `GR` for Greece and stores `EL` as the canonical VAT prefix and VIES country code. **Sourced** for the VAT prefix.
- Per-value facets (BranchFaceted::kinds()) are the routed delegate's: its own kinds() when the national type is BranchFaceted (e.g. ES\Vat K-form → vat, tax, person), else the national type's registered class-level kinds; the facade's own #[NumberType] stays {vat}. **Library policy**.

- [Council Directive (EU) 2020/285, art. 1(12), replacing art. 284 of Directive 2006/112/EC](http://publications.europa.eu/resource/celex/32020L0285) — Council of the European Union, OJ L 62, 2.3.2020, applies from 1 January 2025; retrieved 2026-10-25.

**Sources.**

This type is the dispatcher over the 27 national VAT types and has no identifier of its own; the sources are those of each national type.

- **non-Union OSS VAT identification number** (`eu-oss-vat`, `eu.vat`). The European VAT dispatcher recognises EU plus nine digits as a special-scheme reference. Select `eu.oss` for the non-Union branch, including its issuing-jurisdiction check and historical UK code 826. The terminal digit equation and registration status remain unverified. [Standalone qualification](eu.md#eu-oss-provenance)
- **Northern Ireland VAT** (`xi-vat`). The `eu.vat` dispatcher recognises `XI` followed by a nine-digit GB-format body passing the mod-97 or mod-97-55 test, with an optional unchecked three-digit branch. It reports `unsupported_identifier_class` for these spellings and provides no XI route.
- **IOSS VAT identification number (import scheme)** (`eu-ioss-vat`, `eu.vat`). The European VAT dispatcher recognises IM plus ten digits as a supplier import-scheme reference. Select `eu.oss` for the IM branch, including its issuing-jurisdiction check and Northern Ireland code 900. The terminal digit equation and assignment remain unverified. Use explicit disclosure for this confidential customs reference. [Standalone qualification](eu.md#eu-oss-provenance)
- **IOSS intermediary identification number** (`eu-ioss-intermediary`, `eu.vat`). The European VAT dispatcher recognises IN plus ten digits as an import-scheme intermediary reference. Select `eu.oss` for the IN branch and its issuing-jurisdiction check, including Northern Ireland code 900. This branch has the Tax facet only. The terminal digit equation and assignment remain unverified. [Standalone qualification](eu.md#eu-oss-provenance)

- **cross-border SME exemption number (suffix EX)** (`eu-sme-ex-number`, related type `Stdnum\EU\Vat`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [Council Directive (EU) 2020/285, art. 1(12) (replacing art. 284 of Directive 2006/112/EC)](http://publications.europa.eu/resource/celex/32020L0285) — Council of the European Union (OJ L 62, 2.3.2020), applies from 1 January 2025; [Directive 2006/112/EC, consolidated text of 2025-04-14, art. 284(3)](http://publications.europa.eu/resource/celex/02006L0112-20250414) — Publications Office of the European Union, 2025-04-14; [Explanatory Notes on the SME scheme](https://sme-vat-rules.ec.europa.eu/system/files/2024-10/sme-explanatory-notes_en.pdf) — European Commission, DG TAXUD (not legally binding), 2024; [Закон за данък върху добавената стойност, чл. 168ж](https://lex.bg/laws/ldoc/2135533201) — Народно събрание (lex.bg consolidated text, unofficial), in force from 01.01.2026; [Ustawa o podatku od towarów i usług, art. 113b (Dz.U. 2026 poz. 1263)](https://api.sejm.gov.pl/eli/acts/DU/2026/1263/text.pdf) — Sejm RP (consolidated text), 2026; [Umsatzsteuergesetz § 19a](https://www.gesetze-im-internet.de/ustg_1980/__19a.html) — Bundesministerium der Justiz / Bundesamt für Justiz, current. The number by which the Member State of establishment identifies a small enterprise that uses the cross-border VAT exemption applying from 1 January 2025 — not a VAT number. Council Directive (EU) 2020/285 (OJ L 62, 2.3.2020), replacing art. 284 of Directive 2006/112/EC: the enterprise must «be identified for the application of the exemption by an individual number in the Member State of establishment only.» «Member States may use the individual VAT identification number already allocated to the taxable person in respect of that person’s obligations under the internal system or apply the structure of a VAT number or any other number for the purpose of the identification referred to in point (b) of the first subparagraph.» «The individual identification number referred to in point (b) of the first subparagraph shall have the suffix “EX”, or the suffix “EX” shall be added to that number.» The Commission's explanatory notes (DG TAXUD, not legally binding) add «EX number is not a VAT identification number as such. It is only used for the purpose of the functioning of the cross-border SME scheme.» The national VAT types and `EU\Vat` refused a VAT number followed by EX as `InvalidFormat` or `InvalidLength`, indistinguishable from a typo. The matcher normalises as `EU\Vat` does (`VatSeparators`, so the hyphen of `-EX` goes) and claims a value ending in EX whose remainder is a valid VAT number of a member state — the base the Directive lets a Member State reuse. `EU\Vat` consults it only after the national type has refused the whole value, so it cannot claim a valid one; a match on the suffix alone would, because `IE\Vat` accepts a suffix X on structure and `IE1000000EX` is a valid Irish VAT number. Across one synthetic valid VAT number per member state, the number with EX added is never itself valid. This is the one place `EU\Vat`'s reason differs from its delegate's: the EX number is defined at Union level, as the OSS and IOSS numbers are. RESIDUAL: (a) a base other than the VAT number — the Directive also allows a number with a VAT number's structure or any other number, and no transposition read publishes one: Bulgaria (ЗДДС чл. 168ж) writes «(11) За целите на регистрация за прилагане на режима за малки предприятия в Европейския съюз на лицето се издава идентификационен номер, пред който е поставен знакът "BG", а след него е поставено окончание "-EX".» Poland (ustawa o VAT art. 113b) writes «informuje podatnika o nadaniu indywidualnego numeru identyfikacyjnego poprzedzonego kodem PL i zawierającego kod EX, zwanego dalej „polskim numerem identyfikacyjnym EX”, na potrzeby korzystania ze zwolnienia, jeżeli:» and Germany's UStG § 19a names the number without a format: «Das Bundeszentralamt für Steuern erteilt für die Teilnahme an dem besonderen Meldeverfahren eine Kleinunternehmer-Identifikationsnummer.» — stays an ordinary malformed VAT number; (b) an EX anywhere but at the end, which Poland's wording (a number that contains EX) would allow, is not claimed; (c) the base is checked without the caller's reference date, so a personal-number VAT form whose validity depends on it is read at today's date; (d) DG TAXUD's SME-on-the-Web service is an existence oracle for EX numbers, not used (its holders are mostly natural persons).
- **EORI number (customs registration)** (`eu-eori`, related type `Stdnum\EU\Vat`): the VAT validator cannot distinguish all EORI values from national VAT representations. Sources (retrieved 2026-10-25): [Commission Delegated Regulation (EU) 2015/2446, art. 1(18), consolidated text of 2026-07-01](http://publications.europa.eu/resource/celex/02015R2446-20260701) — European Commission (Publications Office of the European Union), 2026-07-01; [Commission Implementing Regulation (EU) 2015/2447, art. 7 and Annex 12-01, consolidated text of 2026-07-01](http://publications.europa.eu/resource/celex/02015R2447-20260701) — European Commission (Publications Office of the European Union), 2026-07-01; [EORI Guidance document](https://taxation-customs.ec.europa.eu/document/download/bbe4c653-3b6d-4bed-932c-61bb77711384_en?filename=EN_EORI%20Guidance%20document.pdf) — European Commission, DG TAXUD (not legally binding), Ares(2023)7741322, 14/11/2023; [EORI National implementation](https://taxation-customs.ec.europa.eu/system/files/2022-06/EORI%20National%20implementation.pdf) — European Commission, DG TAXUD (compilation of member-state information; secondary), 28/06/2022. The number a customs authority assigns to an economic operator to register it for customs purposes — not a VAT number, although a Member State may build it from one. Delegated Regulation (EU) 2015/2446 art. 1(18) (consolidated text of 2026-07-01): «‘Economic Operators Registration and Identification number' (EORI number) means an identification number, unique in the customs territory of the Union, assigned by a customs authority to an economic operator or to another person in order to register him for customs purposes;» Implementing Regulation (EU) 2015/2447 art. 7: «Only one EORI number shall be assigned in respect of each person.» «The format and codes of the data stored in the EORI system are laid down in Annex 12-01.» Annex 12-01, Title II: «1 EORI number The EORI number is structured as follows: Field Content Format 1 Identifier of the Member State (country code) a2 2 Unique identifier in a Member State an..15» — a two-letter country code followed by up to 15 alphanumeric characters. The Commission's guidance (DG TAXUD, Ares(2023)7741322, not legally binding) leaves the composition to each state: «Each MS has to decide whether a number already assigned (e.g., the VAT number) will be reused for composition of EORI number or a new one must be composed.» Where a state reuses its VAT number — the Commission's compilation of national implementations (2022) gives «The EORI number is structured as follows: BE + the registration number of the Belgian Crossroads Bank for Enterprises (BE + 10 digits).» and «The EORI number for economic operators established in Portugal is ‘PT’ plus the tax identification number (NIF) already assigned by tax authorities.» — the EORI string is the VAT string and `EU\Vat` accepts it as a VAT number; other EORI strings are refused with the national VAT type's reason, such as `InvalidLength` for `DE` and fifteen digits. No `matches` predicate: a reused VAT number is byte for byte a VAT number, and a country code with up to fifteen alphanumeric characters covers nearly every malformed VAT-like value, so no shape separates the class; the national sub-shapes the compilation lists (FR and a SIRET, NL and the fiscal number, BE third-country forms) rest on a secondary compilation. The [EORI validator](#eu-eori-provenance) checks the customs envelope. The Commission’s EORI validation service can confirm registration separately.

**Faker dispatcher policy.**

`EU\Vat::fake(?string $country = null, ?int $seed = null,
?DateTimeImmutable $now = null): static` implements `Fakeable`. The default country is DE. Null or omitted country delegates to German VAT;
adding other national Fakers cannot change this default or consume an extra
country-selection draw. The national seed and clock are forwarded unchanged,
then the canonical VAT prefix is prepended and the same clock is passed to EU
parsing. This is a library API decision, not an authority formation rule.

The optional string selector uses `countryFor()`, including case-insensitive
ISO codes and EL/GR aliases. It does not trim whitespace or accept an `Iso`
object. Greece maps to the canonical EL prefix. A national type must implement
both `NationalVatNumber` and `Fakeable`; otherwise generation refuses with
`InvalidArgumentException` before any RNG creation or delegate call. EL and GR route to the Greek national Faker. CY and MT also delegate when explicitly requested. National
formation options stay on the national classes; there is no generic options
container and no automatic fallback country for an explicit request.

`Fakeable` declares only its no-argument call because types have different
parameter positions. The dispatcher invokes the registry-tested named seed/now
convention with `ReflectionMethod::invokeArgs`; it does not assert a fictitious
interface signature or suppress static-analysis errors. Delegated refusals
retain their exception class and message. The resulting EU value includes its
canonical prefix, whereas the national value omits it. No registration,
allocation, uniqueness or reservation follows from generation.

Alternatives considered: seeded selection from available delegates would make
outputs change as the delegate population grows, unless a separate stable
selection catalogue were maintained. Requiring country would contradict the
no-argument interface and require an exception to the established contract.
A fixed DE default preserves the contract, uses an existing sourced national
formation domain, and adds neither a selection catalogue nor checksum logic.
Available countries are determined by capabilities in the runtime registry;
the generated inventory and Faker API document their current coverage.

Further source material: [*UID construction rules*, November 2020, p. 3](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

<a id="eu-banknote-provenance"></a>

## Euro banknote serial number

`eu.banknote` · `Stdnum\EU\Banknote`

**Encoded fields.** `commissioningBankCode(): ?string` returns the first-series letter. `printingWorksCode(): ?string` returns the Europa series’ first letter. Each returns null on the other series. The [ECB design guide](https://www.ecb.europa.eu/euro/banknotes/current/design/html/index.en.html) distinguishes “The central bank that commissioned the printing” and “Serial numbers on the Europa series of banknotes”, where “The first letter identifies the printing works”. Neither authenticates the note. `checkDigit(): string` returns the final digit in either series. The parser does not verify the arithmetic.

First series uses one uppercase national code and eleven digits. Europa uses an uppercase printing-works code, a second letter and ten digits.

**PARTIAL.** The Banque centrale du Luxembourg identifies the field as “a unique identifier for the banknote”. The first series entered circulation in 2002. The Europa series began in 2013. First-series notes, including the €500 denomination, retain their value. The Object facet refers to the individual note. Its serial supplies no evidence of authenticity, physical possession or entitlement to exchange. [BCL cash-handler training, p. 8](https://www.bcl.lu/fr/Billets-et-pieces/recyclage_recirculation/PPT---Billets-en-euros---version-EN.pdf) · [ECB, current banknotes](https://www.ecb.europa.eu/euro/banknotes/current/html/index.en.html)

- **Full serial, alphabet and width.** **SOURCED.** BCL describes “one letter and 11 digits” for the first series and “two letters and ten digits” for Europa. Use the uppercase ASCII capitals and decimal digits as printed, with no intervening punctuation. All zeros in the numeric field are significant. The six digits repeated vertically on Europa notes are a partial observation. The separate printing plate code identifies a different field. BCL's illustrations carry S00000004795 and VA0750485684. [BCL, p. 8](https://www.bcl.lu/fr/Billets-et-pieces/recyclage_recirculation/PPT---Billets-en-euros---version-EN.pdf).

- **First-series commissioning bank.** **SOURCED.** The ECB identifies B C D E F G H L M N P S T U V X Y Z. Its design history explains the unused optical lookalikes, Denmark’s W, Sweden’s K and the UK's J. Luxembourg's orders bear the supplying bank’s code. B and C are accepted even though the rights allocated to Lithuania and Latvia do not prove that they commissioned a run. The public ECB illustration carries S01156337039. [ECB, country codes](https://www.ecb.europa.eu/euro/banknotes/current/design/html/index.en.html) · [ECB, The first euros, pp. 93–96](https://www.ecb.europa.eu/pub/pdf/other/the_first_euros_2015en.pdf) · [BCL, notes on Latvia and Lithuania](https://www.bcl.lu/en/Banknotes-and-Coins/billets_pieces/The-euro-banknotes/car_billets-1re-serie/Code/index.html).

- **Europa printing works.** **SOURCED.** The first letter identifies the works. The ECB lists D E F H J M N P R S T U V W X Y Z. The second letter extends capacity. Every A–Z second letter passes. The ECB lists F for Sofia, although BCL's older table had marked F unassigned. Membership gives one table corroboration. A new printer code would require an update. [ECB, printing works](https://www.ecb.europa.eu/euro/banknotes/current/design/html/index.en.html) · [BCL, earlier printing table](https://www.bcl.lu/en/Banknotes-and-Coins/billets_pieces/The-euro-banknotes/car_billets-1re-serie/Code/index.html).

- **Terminal control.** **SOURCED** for its existence in each series. The ECB design history identifies the final digit of the first series as a checksum. The Bundesbank identifies Europa's last digit as a check digit. **UNSOURCED** as a universal arithmetic restriction in the examined issuer materials. As a separate arithmetic check, assigning A=11 through Z=36 to the initial letter and adding the decimal digits gives 54 for BCL's first-series S specimen, divisible by nine. The ECB's published first-series S illustration gives 67, remainder four. For BCL's Europa illustration, adding V=32, A=2 and the ten digits gives 81. This single observation cannot establish that mapping for all Europa letters. These illustrations do not establish the validity of either control equation for issued serials. A transcription with the wrong terminal can pass. [ECB design history, p. 94](https://www.ecb.europa.eu/pub/pdf/other/the_first_euros_2015en.pdf) · [ECB first-series illustration](https://www.ecb.europa.eu/euro/banknotes/design/shared/img/Smark.jpg) · [Bundesbank, main features](https://www.bundesbank.de/en/tasks/cash-management/euro-banknotes/main-features/main-features-845990).

The pictures support tests of printed spellings. They do not designate an unassigned test range. The public package includes the transcribed serial facts. Authority artwork stays outside the package. The Python 2.2 module describes the same two series. Behavioral parity remains partial.

**Native generation.**

First-series euro banknote serial commissioned under S, restricted to initial decimal 0, another nine decimal positions and a lexical final digit. After S0 draw 0–999999999 padded to nine places, then 0–9. The library chooses the numerical suffix without a check computation or banknote serial lookup. This field cannot establish authenticity, denomination or nonassignment. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="eu-ecnumber-provenance"></a>

## European Community substance inventory number

`eu.ecnumber` · `Stdnum\EU\EcNumber`

**Inventory series.** `series(): Stdnum\EU\EcNumberSeries` reads the
[ECHA inventory series][source-4] in either supported spelling.
The enum cases are `Einecs` (initial 2 or 3), `Elincs` (4) and `Nlp` (5).
`checkDigit(): string` returns the supplied terminal digit, including
`'1'` for `EcNumber::parse('418-070-1')` under the historical ELINCS exception
below. No inventory or substance lookup is performed. ECHA List numbers
remain outside this parser.

**PARTIAL.** ECHA identifies three official EC inventory series. In Annex VI §1.1.1.2 of Regulation 1272/2008, “The EC number is a seven-digit system of the type XXX-XXX-X”. EINECS identifies existing commercial substances, ELINCS identifies notified substances, and NLP identifies no-longer polymers. A CAS Registry Number belongs to a separate register. ECHA also assigns technical List numbers, including newly introduced alphanumeric ones. A shared check equation does not give them EC inventory status. The EU/Object contract discloses the public grouped reference in normal output. [ECHA, About EC and list numbers][source-4], [CLP Annex VI §1.1.1.2][source-5], [Hungarian national chemical safety authority, 2025 update](https://nngyk.gov.hu/en/kemiai-biztonsagi-hirlevel/korabbi-hirlevelek/kemiai-biztonsagi-hirlevel-2025-2-szam.html)

- **Series and representation.** **SOURCED.** Preserve the three-three-one decimal grouping and internal zeros. The unambiguous seven ASCII digits without hyphens also parse as a library convenience. EINECS uses first digit 2 or 3, ELINCS uses 4 and NLP uses 5. The regulation gives the first allocations as 200-001-8, 400-010-9 and 500-001-0, respectively. Smaller stems in each series and other series fail. The last allocations and gaps are unchecked. ECHA classifies leading 1, 6, 7, 8, 9 or a letter as List numbers. [ECHA series table][source-4], [CLP §1.1.1.2][source-5].

- **Ordinary control.** **SOURCED.** ECHA specifies a weighted sum of the first six digits from left to right, with weights 1 to 6, reduced modulo 11. The terminal digit must match the remainder. An ordinary remainder of 10 has no one-digit representation. The cited first allocations exercise this rule, including terminal zero. [ECHA, check-digit calculation][source-4], [CLP opening allocations][source-5].

- **Historical ELINCS remainder ten.** **CORROBORATED**, `eu-ecnumber-elincs-remainder-ten`. Published EC fields in the CLP Annex VI Table 3 include 418-070-1, whose weighted sum is 65. Its remainder is 10, while its printed control is 1. Other ELINCS entries exhibit the same behavior. The Commission's Joint Research Centre dates the end of ELINCS notifications to 31 May 2008. Accept final 1 when the ELINCS remainder is 10. This admits unallocated stems of the same shape. An all-series exception would accept unsourced controls in EINECS and NLP. [CLP Table 3, consolidated 1 May 2020, p. 478](https://www.legislation.gov.uk/eur/2008/1272/pdfs/eur_20081272_2020-05-01_en.pdf), [JRC, final ELINCS publication](https://publications.jrc.ec.europa.eu/repository/handle/JRC52455).

- **Conflicting citations.** **UNSOURCED** as additional inventory allocations. The CLP table prints two EINECS references with an ordinary mismatch, 250-366-9 and 239-793-2 (pp. 544 and 589). The same index 015-156-00-5 was published with 250-366-2 in the Estonian text of Directive 2001/59/EC. Legislation citing a number does not independently establish a new inventory assignment. The contract follows ECHA's formation rule here, with a potential false negative if a discordant spelling was actually allocated. No correction status or universal absence of exceptions is established. [CLP 2020 table](https://www.legislation.gov.uk/eur/2008/1272/pdfs/eur_20081272_2020-05-01_en.pdf), [2001/59/EC, same index entry](https://eur-lex.europa.eu/eli/dir/2001/59/oj/est).

The fixtures use legislative opening values, one historical exception and independent synthetic controls. No substance register or licensed database was queried. A passing checksum cannot resolve a substance, determine its regulatory status or prove inventory membership.

The native Faker draws an ordinary EINECS stem in 200001–299999. If its weighted remainder is ten, moving the units by one within the same ten-stem block produces a decimal remainder because the units weight is six. The fixture uses the 3-3-1 spelling. This exercises EINECS parsing and the opening boundary without consulting a substance catalog. The leading-3 series, ELINCS, NLP and List numbers are outside construction. [ECHA series and ordinary control][source-4], [CLP §1.1.1.2][source-5]

<a id="eu-nace-classification"></a>

## NACE classification and edition identity

`eu.nace_rev2` · `Stdnum\EU\NaceRev2` · `eu.nace_rev2_1` · `Stdnum\EU\NaceRev21`

Select `eu.nace_rev2` or `eu.nace_rev2_1` for a statistical classification of economic activities. Article 1(1) of Regulation 1893/2006 names “a common statistical classification of economic activities in the European Community” and calls it “NACE Rev. 2”. Article 2 establishes four levels. For example, groups have a “three-digit numerical code”. The replacement annex in Regulation 2023/137 calls the revised classification NACE Rev. 2 Update 1. An undertaking may carry on several activities. The purpose facet is `Kind::EconomicActivity` (`economic_activity`). [Rev. 2, Articles 1–2 and Annex I](https://eur-lex.europa.eu/eli/reg/2006/1893/oj/eng) · [Rev. 2.1, Article 1 and Annex](https://eur-lex.europa.eu/eli/reg_del/2023/137/oj/eng) · [Purpose model](../development/architecture.md#registry-and-detection)

**Editions and membership.**

| Stable selector | Section | Division | Group | Class | Total |
| --- | ---: | ---: | ---: | ---: | ---: |
| `eu.nace_rev2` | 21 (A–U) | 88 | 272 | 615 | 996 |
| `eu.nace_rev2_1` | 22 (A–V) | 87 | 287 | 651 | 1,047 |

**SOURCED.** Each heading is a member of its edition. A section has one uppercase ASCII letter and no parent. A division has two digits. Groups and classes retain the full stop printed after the division. For example, both annexes give the chain `A` → `01` → `01.1` → `01.11`. The parser accepts exact published notation. Leading zeros, case and punctuation are significant. It rejects whitespace, joined section/division labels, unpunctuated digit strings at group/class level, country-specific extensions and descriptions. A well-shaped unlisted code fails with `InvalidComponent`. A successful parse establishes membership only. An enterprise’s activity requires independent evidence. [Enacted Rev. 2 annex](https://www.legislation.gov.uk/eur/2006/1893/annex/I/adopted/data.xht) · [Enacted Rev. 2.1 annex, Spanish OJ](https://www.boe.es/buscar/doc.php?id=DOUE-L-2023-80076)

Rev. 2 was adopted on 20 December 2006, published on 30 December and entered into force on 19 January 2007. Eurostat uses it for the 2008–2024 reference periods. Rev. 2.1 was adopted on 10 October 2022, published on 20 January 2023 and entered into force on 9 February 2023. It generally applies from 1 January 2025. Regulation 2025/471 adjusts sector-specific transitions. The caller selects the edition explicitly, including during transitions. [Eurostat editions](https://ec.europa.eu/eurostat/web/nace) · [Transition provisions](https://eur-lex.europa.eu/eli/reg_del/2025/471/oj/eng)

**Edition-bound values and storage.**

`47.19` belongs only to Rev. 2 and `47.12` only to Rev. 2.1. Both include `47.91` under `47.9`. In Rev. 2 it denotes retail sales by mail order or Internet. In Rev. 2.1 it denotes non-specialised retail intermediation. Detection scoped to economic activity returns both candidates for `47.91`. They tie on official table membership, so `isAmbiguous()` is true and `best()` is null. There is no unversioned selector. To compare editions, review the [NACE correspondences](#nace-correspondences) returned by `rev21Matches()` or `rev2Matches()`. A code can have zero, one or several matches at the same level. Even a single match needs review.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\NaceRev2;
use Stdnum\EU\NaceRev21;
use Stdnum\Registry\Registry;

$historic = NaceRev2::parse('47.91');
$current = NaceRev21::parse('47.91');
echo $historic->level(), PHP_EOL; // 'class'
echo $historic->parentCode(), PHP_EOL; // '47.9'
// 'Intermediation service activities for non-specialised retail sale'
echo $current->label(), PHP_EOL;
echo $current->compact(), PHP_EOL; // '47.91'
echo Registry::idFor($current::class), PHP_EOL; // 'eu.nace_rev2_1'
```

Raw formatting, string conversion and JSON return the canonical code. `NaceFormat::Masked` masks every character for display. A schema dedicated to one edition can bind its Eloquent cast, Symfony target class or Doctrine type to that edition. For example, `stdnum_eu_nace_rev2_1` reads and writes canonical text using the Rev. 2.1 contract. In mixed-edition storage or interchange, carry the stable selector alongside the text and resolve it on read. A bare `47.91` cannot recover its meaning. Each PHP class and its typed exception fix the edition. The core keeps its existing string storage contract. [Framework contracts](../development/architecture.md#framework-adapters)

Both native Fakers sample all four levels with one local draw over the edition’s published row order. Section, division, group and class entries each occupy one index. Seed and clock arguments follow the native contract. The clock is ignored. Pinning the order preserves seeded values as well as meaning. At seed 42 Rev. 2 returns `47.6` and Rev. 2.1 returns `49.3`. [Native Faker](../guide/generation.md)

**Reproduction and rights.**

The builder extracts the English Official Journal annexes, preserving hierarchy order and normalizing typographic whitespace. It removes the section/code prefix from headings and applies English corrigendum 2025/90757 to the Rev. 2.1 section U title. Earlier Rev. 2 corrigenda concern other languages. The code/parent maps support validation and generation independently of the English labels. Eurostat's SKOS-AP-EU distributions (versions 2 and 2.1, portal modification 19 November 2025) independently confirm every code and parent. After removing code prefixes, 23 English Rev. 2 titles and two Rev. 2.1 titles differ from Eurostat’s display text. The label accessor follows the corrected legal text. [Corrigendum 32023R0137R(07)](https://eur-lex.europa.eu/legal-content/EN/TXT/?uri=CELEX:32023R0137R%2807%29) · [Eurostat Rev. 2 data](https://data.europa.eu/data/datasets/nace2) · [Eurostat Rev. 2.1 data](https://data.europa.eu/data/datasets/nace2-1)

To reproduce the legal inputs, request the English XHTML manifestations with `Accept: application/xhtml+xml`. The RDF/XML distributions below identify the Eurostat publication manifestations. The builder pins all five complete source digests and the five output digests. Supply originals under the names `<first 16 digest digits>-<source filename>`. [Rev. 2 XHTML](https://publications.europa.eu/resource/cellar/361cc2e8-c462-4088-8e87-ba6c99b84588.0005.03/DOC_1) · [Rev. 2.1 XHTML](https://publications.europa.eu/resource/cellar/edbdf035-9865-11ed-b508-01aa75ed71a1.0006.03/DOC_1) · [Corrigendum XHTML](https://publications.europa.eu/resource/cellar/abd9d760-9e5e-11f0-97c8-01aa75ed71a1.0001.03/DOC_1) · [Rev. 2 SKOS](https://op.europa.eu/o/opportal-service/euvoc-download-handler?cellarURI=http%3A%2F%2Fpublications.europa.eu%2Fresource%2Fcellar%2F29793eb7-0760-11ed-acce-01aa75ed71a1.0001.01%2FDOC_1&fileName=ESTAT-NACE2-skos-ap-eu.rdf) · [Rev. 2.1 SKOS](https://op.europa.eu/o/opportal-service/euvoc-download-handler?cellarURI=http%3A%2F%2Fpublications.europa.eu%2Fresource%2Fcellar%2Fbeb2efec-da9a-11ed-a05c-01aa75ed71a1.0001.01%2FDOC_1&fileName=ESTAT-NACE2.1-skos-ap-eu.rdf) · [Builder and digests](../../bin/generate-nace.py)

```sh
python3 bin/generate-nace.py
python3 bin/generate-nace.py --sources "$SOURCE_DIR"
```

The first command checks the distributed resources offline. The second independently reproduces them and compares their bytes. Add `--write` to regenerate. EUR-Lex permits commercial and non-commercial reuse of these legal documents. The attribution identifies the EU acts, English corrigendum and transformations. Only the derived maps ship. Eurostat’s multilingual distributions and official originals stay private. [EUR-Lex reuse terms](https://eur-lex.europa.eu/content/legal-notice/legal-notice.html?locale=en) · [Distribution notice](../../NOTICE.md) · [Data licence](../../LICENSES/LicenseRef-EUR-Lex-Legal-Documents.txt)

[source-1]: https://www.legislation.gov.uk/eur/2020/194/data.xht
[source-2]: https://www.gesetze-im-internet.de/ustg_1980/__27a.html
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/germany-tin.pdf
[source-4]: https://echa.europa.eu/en/about-ec-and-list-numbers
[source-5]: https://www.legislation.gov.uk/eur/2008/1272/annex/VI/data.xht

## NACE correspondences

`NaceRev2::rev21Matches()` returns a list of `NaceRev21` objects.
`NaceRev21::rev2Matches()` returns a list of `NaceRev2` objects. These
are **SOURCED** [Eurostat correspondences](https://ec.europa.eu/eurostat/web/nace/correspondence-tables),
in code order, restricted to the same hierarchy level. The two
[edition datasets](#eu-nace-classification) in the pinned distributions
(schemes modified 30 October 2026, issued 18 November 2026) publish 1,597 reciprocal
`skos:closeMatch` pairs. In the Rev. 2.1 distribution, XKOS association
`NACE2.1_NACE2_4689` specifies “1:0”. Class 46.89 has no prior match.
An empty list signals that absence. A single link still requires review
of the applicable definitions. Matches do not establish the correct
classification for an enterprise or act as transitive equivalences.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\NaceRev2;

$old = new NaceRev2('47.19');
$review = $old->rev21Matches();
var_dump(array_map(strval(...), $review) === ['47.12', '47.91']); // bool(true)
echo $old->toCaen()?->value(), PHP_EOL; // 4719
```

For class codes only, `toCaen()` returns the [paired Romanian class](ro.md#ro-caen-classification)
in Rev. 2 or Rev. 3 respectively. Other levels return null.
