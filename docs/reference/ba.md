# Bosnia and Herzegovina

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Bosnia and Herzegovina passport: historical ordinary W subset](#ba-passport-provenance)
- [Bosnia and Herzegovina personal identification number](#ba-jmbg-provenance)
- [Bosnia and Herzegovina taxpayer identification number](#ba-jib-provenance)
- [Bosnian and Herzegovinian indirect-tax registration number](#ba-vat-provenance)
- [Bosnian and Herzegovinian postcode](#ba-postanski-broj-provenance)

<a id="ba-passport-provenance"></a>

## Bosnia and Herzegovina passport: historical ordinary W subset

`ba.passport` · `Stdnum\BA\Passport`

**PARTIAL / HISTORICAL**, **FORMAT_ONLY**.
`ba.passport` / `Stdnum\BA\Passport` accepts precisely `W[0-9]{7}`. The scope
is the ordinary 2014 W-series representation described by PRADO, first issued
1 October 2014. The source does not justify exhaustive contemporary allocation,
all earlier generations or all document classes. Genuine passports outside this
bounded historical subset can be refused; no country-wide invalidity is inferred.
Significant leading zeros are retained and inputs are exact ASCII, without
case, whitespace, separator or Unicode normalization.

The independent **LEXICAL_ONLY** Faker constructs fixed W plus seven decimal
draws. It produces text in the qualified lexical subset, with no guarantee of
assignment/nonassignment, reservation, uniqueness, fictional holder or usable
document.

Public authority material was read on 17 November 2026. No personal holder
corpus, existence submission, application-status request or live validity
lookup was used.

1. **Identifier identity — SOURCED.** The Ministry of Civil Affairs'
   [Rulebook 73/13,11 September 2013, official IDDEEA English publication](https://www.iddeea.gov.ba/wp-content/uploads/WEB/ZAKONODAVSTVO/PODZAKONSKI%20AKTI/Putne%20isprave/19/rulebookondesigncontandminimumsecfeatfpassdiplandservicepass_73-13.pdf)
   is explicitly about passport, diplomatic and service passport. Article 3(1)(i)
   lists **“passport serial number”**, separately from Article 3(1)(g)'s personal
   identification number and from document type. Article 2 describes the number
   perforated through the booklet. This identifies the national passport serial
   field and sources no transfer of the 13-digit JMB/JMBG algorithm, PRADO model
   code or MRZ check digit. Article 9 describes a separate technical security
   specification that is classified; it is not claimed to contain a particular
   unseen numbering rule. This obtained rulebook does not itself state width,
   mandatory prefix or alphabet.

2. **Dated ordinary composition — SOURCED model description.**
   [PRADO BIH-AO-03001](https://www.consilium.europa.eu/prado/en/BIH-AO-03001/index.html)
   names **“PASOŠ_ПАСОШ_PUTOVNICA_PASSPORT”**, document type ordinary, first issued
   1 October 2014. It describes **“ePass - W series - 2014 model”**. Its inside
   front-cover Numbering section explicitly gives **“Composition: ANNNNNNN”**
   and **“Print mode: serial number”**. Eight positions and a seven-number tail
   are directly documented in that ordinary-model record, rather than counted
   from a chosen example. The numeric tail is represented as ASCII 0–9; no
   all-zero or leading-zero exclusion is stated in the obtained record.
   The selected fixed W prefix is the bounded interpretation of the explicitly
   named W series, graded **CORROBORATED** (`ba-passport-w-subset`) rather than
   asserted as a universal issuing statute or an exhaustive A–Z allocation.
   PRADO is one document-expert lineage, compiled by Germany, not multiple
   independent witnesses merely because its translations agree.

3. **Historical and current boundaries — UNSOURCED continuity.**
   [PRADO BIH-AO-02001](https://www.consilium.europa.eu/prado/en/BIH-AO-02001/index.html)
   independently identifies the ordinary 2010 form, first issued 14 October 2010;
   [BIH-AO-01001](https://www.consilium.europa.eu/prado/en/BIH-AO-01001/index.html)
   identifies the ordinary 2001 form, first issued 1 April 2001. Their inspected
   descriptions did not establish corresponding complete serial constructions.
   IDDEEA's [travel-document guidance](https://www.iddeea.gov.ba/en/travel-documents/)
   reports biometric documents from 15 October 2009, while its
   [current passport page](https://www.iddeea.gov.ba/en/elementor-56420/)
   describes the document's purpose. The 2026 page's two downloaded images show
   covers, not number fields; neither sources current numbering. No claim is
   made that W exhausts all 2014 or 2026 allocations, or that the 2010 PRADO date
   marks the national first biometric issue. Direct PRADO page/image acquisition
   returned HTTP 403; readable official descriptive text is not misreported as a
   viewed passport-number specimen. No unviewed specimen serial is quoted.

4. **Accepting and rejecting cost — UNSOURCED complete allocation
   (`ba-passport-allocation-history`).** W plus seven decimal positions permits
   10,000,000 lexical strings, including all-zero tails with unknown assignment.
   No issuing-office, date, control-digit or allocation restriction is invented.
   Other initial letters allowed by PRADO's broad A placeholder are not
   generalized into a freely allocated A–Z national scheme. They remain outside
   this intentionally bounded W representation; older, later and exceptional
   valid passports can therefore be refused. The matching syntax does not
   establish the physical document class or holder nationality. Complete
   current/historical alphabets, number ranges, classes and continuity remain
   open source gaps.

6. **Security and personal reality limitation.** String conversion and JSON return canonical text. Select the masked format for display. TD3 is a separate contract;
   its control digit is not a national serial checksum. No personal existence
   oracle or issued-population reality evidence is available in this bounded
   qualification. The missing reality test is an explicit open risk, with no
   zero-false-negative assertion from documents alone. Syntax proves no
   issuance, authenticity, assignment/nonassignment, uniqueness, holder identity,
   ownership, document status, expiry or travel eligibility. Broader historical and class coverage remains unverified.

<a id="ba-jmbg-provenance"></a>

## Bosnia and Herzegovina personal identification number

`ba.jmbg` · `Stdnum\BA\Jmbg`

**Encoded fields.** `birthDay(): int`, `birthMonth(): int` and
`birthYearSuffix(): string` retain the day, month and three year digits.
No millennium or age is inferred. `registerCode(): string` preserves
both register digits, including a leading zero. The field alone cannot
establish geographical origin or the issuing period.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the published serial band.
[Article 4][source-1] names “JMB” and specifies “muškarci 000-499” and “žene 500-999”.

Thirteen digits with DDMMYYY containing a possible Gregorian birth date. All regional, individual and control digits are retained.

**PARTIAL.** The national law names the *jedinstveni matični broj* (JMB, also JMBG). Cantonal interior ministries, the RS Interior Ministry and the competent Brčko body handle citizen assignments. Article 4 defines the personal identifier as “13 cifara svrstanih u 6 grupa”. A citizen's JMB can also identify the individual for taxation. The separately issued taxpayer number has its own contract. [Parliamentary consolidation, arts. 1–4][source-1] · [RS tax regulation, art. 13][source-2]

- **Format and date.** **SOURCED.** The six groups are day (2), month (2), year (3), register (2), sex/sequence (3), control (1). The registration rule, art. 19, requires the registrar to check the date against the birth register before entry. Accept exactly thirteen contiguous ASCII digits and a possible Gregorian day/month for that year suffix. Preserve zeros. A suffix of 000 admits 29 February (2000). Suffixes 100 and 900 cannot describe a Gregorian leap century. Suffix 200 permits a leap year such as 1200, so a single assumed millennium could cause a false rejection. The lexical result provides no inferred birth year or comparison to today's date. [Law, art. 4][source-1] · [Civil Affairs source grade9/02, art. 19](https://www.iddeea.gov.ba/wp-content/uploads/WEB/ZAKONODAVSTVO/PODZAKONSKI%20AKTI/Jedinstveni%20mati%C4%8Dni%20broj/1/Pravilnik_o_obrascima_nacinu_odredjivanja_izdavanja_ponistavanja_zamjene_JMB_39-02_bos.pdf).

- **Region and history.** **SOURCED.** Article 5 lists domestic regions 11–19. Article 5a preserves regions under earlier rules. Arts. 38–39 retain previously assigned Bosnian numbers and qualifying numbers from another former SFRJ republic. The foreigner regulation assigns region 01 and recognises historical numbers. These provisions prevent using today's domestic list as an all-period admission test. The sequence partitions 000–499 and 500–999 together cover all three-digit values. Unallocated regions and sequences can pass. [Law, arts. 4–6 and 38–41][source-1] · [Foreign national rule, arts. 4–5](https://www.iddeea.gov.ba/wp-content/uploads/WEB/ZAKONODAVSTVO/PODZAKONSKI%20AKTI/Jedinstveni%20mati%C4%8Dni%20broj/2/pravilnik_o_nacinu_odredjivanja_jmb_stranim_drzavljanima_39-02_hrv.pdf).

- **Control.** **SOURCED** for MOD 11 and the final position. **UNSOURCED** for a universal weight vector and remainder exceptions. Art. 7 delegates the calculation to a Ministry of Civil Affairs instruction. Art. 10 of source grade9/02 again refers to a separate instruction. The ministry rule and IDDEEA's subordinate-act index supplied no qualifying full equation for domestic and retained numbers. A mistyped terminal digit can pass. [source grade9/02, art. 10](https://www.iddeea.gov.ba/wp-content/uploads/WEB/ZAKONODAVSTVO/PODZAKONSKI%20AKTI/Jedinstveni%20mati%C4%8Dni%20broj/1/Pravilnik_o_obrascima_nacinu_odredjivanja_izdavanja_ponistavanja_zamjene_JMB_39-02_bos.pdf) · [IDDEEA subordinate legislation](https://www.iddeea.gov.ba/bs/podzakonski-akti/).

IDDEEA's electronic ID brochure prints a thirteen-digit sequential dummy in the specimen's reverse JMB field. Its month is 34 and the front prints a different birth date. It illustrates the field's spelling only. There is no qualified personal existence check. Historical clerical errors, including values awaiting formal cancellation or correction, remain a false-negative risk. Public tests use synthetic dates and explicit boundary cases. A safe generation domain with the full control rules was not established. String conversion and JSON return canonical text. Select the masked format for display. [IDDEEA eID brochure, p. 2](https://www.iddeea.gov.ba/wp-content/uploads/WEB/Dokumenti/SRB/%D0%9B%D0%B8%D1%87%D0%BD%D0%B0%20%D0%B4%D0%BE%D0%BA%D1%83%D0%BC%D0%B5%D0%BD%D1%82%D0%B0/%D0%95%D0%BB%D0%B5%D0%BA%D1%82%D1%80%D0%BE%D0%BD%D1%81%D0%BA%D0%B0%20%D0%BB%D0%B8%D1%87%D0%BD%D0%B0%20%D0%BA%D0%B0%D1%80%D1%82%D0%B0%20-%20%D0%B5%D0%9B%D0%9A/eLK_brosura.pdf)

**Native generation.**

Domestic Bosnian JMB for a February 2016 birth, region 11, lower 000–499 sequence partition and opaque terminal control. Draw a day in February 2016, then 0–499 padded to three places and a final digit 0–9. The written reference day caps the February day and a reference before February 1 is refused before seeding. The library chooses this leap month, region and lower partition. It samples the last digit without borrowing another country’s JMBG weights. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ba-jib-provenance"></a>

## Bosnia and Herzegovina taxpayer identification number

`ba.jib` · `Stdnum\BA\Jib`

**Registration fields.** `registrationSeries(): ?string` reads a
documented two- or three-digit series when the layout matches, including
any required zeros. These are structural readings. They cannot establish
the issuer or the actual taxpayer category.

| Series | `unitCode(): ?string` | `sequenceNumber(): ?string` | `countryCode(): ?string` |
| --- | --- | --- | --- |
| 42, 43, 44, 48 | 10–12 | — | — |
| 45 | 10–12 | 3–8 | — |
| 46 | — | — | — |
| 494 | 10–12 | 4–9 | — |
| 495–497, with 000 at 10–12 | — | 4–9 | — |
| Historical 498 | 10–12 | 4–8 | — |
| 500–504, with 0 at 12 | — | — | 4–6 |
| 61–63, with 0000 at 9–12 | — | — | 6–8 |

Positions count from one. A dash means `null`. `checkDigit(): ?string`
returns the supplied last digit for these layouts except 46. Other layouts,
including possible civil numbers or nonresident individuals' NJIBs, yield
`null` for all five methods. These limits leave ordinary validity unchanged.
For example, `Jib::parse('4200123450078')->unitCode()` returns `'007'`.

- [FBiH 39/02, arts. 11 and 14](https://www.pufbih.ba/v1/public/upload/zakoni/86ce7-5b381-pravilnik_o_dodjeljivanju_idrojeva_i_poreznoj_registraciji_39_02.pdf)
  specifies “naredne tri cifre određuju podružnice i poslovne jedinice”
  for legal persons. The earlier rules leave seven internal digits opaque.
  [FBiH through 36/26, arts. 7–11](https://pufbih.ba/v1/public/upload/zakoni/15052026PRAVILNIK%20O%20DODJELJIVANJU%20ID.pdf)
  distinguishes canton, unit and control fields by class. No common canton
  or ninth-digit control follows. The country digits have no presumed
  ISO mapping.
- [RS 4/13, arts. 11–18](https://www.poreskaupravars.org/dokumenti/pravilnici/Pravilnik-o-uslovima-nacinu-registracije-identifikacije-obveznika-SLGL-4_13.pdf)
  includes the historical 498 parent or dependent entity code. [RS 31/21,
  arts. 14–20][source-2] describes the ordinary JIB's “ААА су додатни кодови
  за организационе јединице”. On layouts with a unit field, 000 is the
  base code. The required 000 on 495–497 carries no such reading.
- [FBiH through 32/20, art. 7(3–5)](https://www.pufbih.ba/v1/public/upload/zakoni/5d870-pravilnik-o-dodjeljivanju-id-brojeva...precisceni-28.05_-002-.pdf)
  retained certain registrations upon relocation, including 46 from
  Brčko. That series also covers branches in the entity rules. Without
  a common District layout only the series is exposed.

Thirteen decimal digits in the Bosnian entity and district tax registration fields.

**PARTIAL.** The entity tax administrations and the Brčko District Tax Administration register taxpayers. Article 20 of the District tax law calls the field “Jedinstveni identifikacioni broj (u daljnjem tekstu: JIB)” and assigns it at registration to legal persons and entrepreneurs. Republika Srpska (RS) uses ЈИБ. In the Federation (FBiH), PJIB and FJIB distinguish legal persons and entrepreneurs. Tax identifies the issuing purpose, Company and Person the possible holders. [Brčko tax law, art. 20](https://df.bdcentral.net/content/DownloadAttachment/?id=c449628f-dba9-477d-8cdc-b7dd12eb62c5&langTag=bs) · [FBiH regulation, arts. 4–11](https://pufbih.ba/v1/public/upload/zakoni/15052026PRAVILNIK%20O%20DODJELJIVANJU%20ID.pdf)

- **Width and spelling.** **SOURCED.** The Indirect Taxation Authority (UIO) identifies the input to its registration procedure as “trinaestocifreni PIB/JIB dodijeljen od strane nadležnih poreznih uprava entiteta ili Brčko Distrikta BiH”. FBiH art. 7 describes a 13-digit PJIB. RS arts. 14–20 specify 13-digit JIBs. The FBiH tax administration prints its own 13 contiguous decimal digits in its tender. Accept exactly thirteen ASCII digits, retaining every zero. Spaces, a country prefix, punctuation and a twelve-digit indirect-tax number fall outside the field. [UIO rule 51/12, art. 20][source-3] · [Republika Srpska registration regulation, 31/21][source-2] · [FBiH's own procurement identification field](https://pufbih.ba/v1/public/upload/files/Poziv%20za%20dostavljanje%20kona%C4%8Dne%20ponude.pdf).

- **Prefix, branch and generation.** **SOURCED** by category. FBiH arts. 7–10 distinguish resident legal persons, diplomatic representations (61–63), nonresident entities and entrepreneurs (43). An ordinary resident PJIB uses positions 10–12 for headquarters (000) or branches (001–999). The earlier 39/02 instrument also named thirteen digits for registered legal persons and organisations. RS uses 44 for ordinary domestic organisations, 45 for entrepreneurs, 42/46 for specified cross-entity branches and special 494–497 series. Its art. 13 and Brčko art. 20 give citizens' civil number a tax use. A civil number still has its own registration rules. **UNSOURCED** for a single exhaustive prefix, branch or historical table. Date-like, unallocated and deactivated numbers can pass. [Historical FBiH rule, arts. 8–9](https://www.pufbih.ba/v1/public/upload/zakoni/86ce7-5b381-pravilnik_o_dodjeljivanju_idrojeva_i_poreznoj_registraciji_39_02.pdf) · [RS regulation index and effective dates](https://poreskaupravars.org/pravna-lica/propisi-o-registraciji-poreskih-obveznika-podzakonski-akti/).

- **Controls.** **SOURCED** for control positions by category, **UNSOURCED** for a universal equation. The ordinary resident FBiH PJIB has controls at 9 and 13. RS art. 14 specifies mod 11 for the first eight digits and for the complete field. Special RS classes have different internal structures. FBiH art. 11 ends the separately assigned nonresident individual's NJIB with a two-digit sequence. Neither a common pair of weights and exceptional remainders nor a single all-class ninth-digit control was established. The validator accepts every terminal digit. [FBiH regulation](https://pufbih.ba/v1/public/upload/zakoni/15052026PRAVILNIK%20O%20DODJELJIVANJU%20ID.pdf) · [RS regulation][source-2].

**VAT relationship.** UIO arts. 19–21 establish a separate registration and twelve-digit award. The ordinary derivation removes an initial 4 from an existing thirteen-digit PIB/JIB. Arts. 22–23 allow UIO to create a thirteen-digit 41 base for applicants using a civil number or a foreign tax number, then remove the initial digit upon approval. Simple prefix removal cannot establish VAT status or represent every registered taxpayer. The separate twelve-digit field stays outside this parser. [UIO rule 51/12, arts. 19–23][source-3]

The public fixtures use synthetic constructions. The issuer's published organisational number anchors the spelling. No taxpayer lookup was performed. Historical registers, natural-person issuance and a reserved generation domain remain unverified. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical access preserves every digit. Typed framework fields support editing and persistence.

**Native generation.**

FBiH resident legal-person headquarters PJIB with 42, observed canton field 00, four internal digits, an opaque control, 000 headquarters and another opaque control. After 4200 draw 0–9999 padded to four places, then 0–9. Append 000 and draw 0–9. The two controls and four internal allocation positions are library-selected. The fixed canton field has no inferred geographic label. Article 7(2)(a) assigns 42 to a resident legal person or a business unit. The [tax administration’s own procurement field](https://pufbih.ba/v1/public/upload/files/Poziv%20za%20dostavljanje%20kona%C4%8Dne%20ponude.pdf) witnesses 00 at positions 3–4. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ba-vat-provenance"></a>

## Bosnian and Herzegovinian indirect-tax registration number

`ba.vat` · `Stdnum\BA\Vat`

Twelve compact decimal digits, excluding the twelve-zero reporting marker.

**Generation.** Project the last twelve digits from a single synthetic Federation JIB.

**PARTIAL.** The Indirect Taxation Authority (UIO) assigns an identification number on admission to its single indirect-tax register. In VAT records the field is *PDV broj*. The bookkeeping instructions name its issuing source: “Za registrovane obveznike indirektnih poreza dvanaestocifreni ID broj dodijeljen od strane UIO”. VAT and Tax describe this issuing purpose. A number alone cannot distinguish a VAT registration from the other registration grounds or establish current liability. [UIO rule 51/12, arts. 3, 19–26][source-3] · [UIO electronic bookkeeping specification, supplier fields 10–11 and customer fields 10–11](https://www.uino.gov.ba/portal/wp-content/uploads/8-E-PROPISI/1-ePDV/3-Tehnicko-uputstvo-Dostavljanje-podataka-iz-knjigovodstvenih-evidencija.pdf)

- **Width and spelling.** **SOURCED.** Art. 19(2) specifies “Identifikacioni broj sastoji se od 12 cifara”. The electronic specification uses the contiguous twelve digits in a submitted filename and labels the separate thirteen-digit entity tax administration number as JIB. A 2007 VAT return already required the twelve-digit identification number from the VAT certificate in field 1. Accept twelve ASCII digits, preserving zeros. Thirteen-digit JIB, country prefix and punctuated displays fall outside the field. [UIO 51/12][source-3] · [UIO amendment 06/07, VAT return field 1](https://www.uino.gov.ba/portal/wp-content/uploads/PROPISI/2_Porezi/1_PDV/2_Pravilnici/H/H-1-13-Pravilnik-o-izmjenama-i-dopunama-Pravilnika-o-primjeni-Zakona-o-PDV-uz-Uputu-za-popunjavanje-PDV-prijave-broj-0607.pdf).

- **Reserved field value.** **SOURCED.** The specification uses twelve zeros for imports in the supplier VAT field (“Za uvoz – unosi se dvanaest nula”) and for exports in the customer field. A nonregistered counterparty has an empty field. Twelve zeros return InvalidComponent. Other leading-zero strings are preserved because an all-period rejecting prefix table was not established. [UIO electronic bookkeeping specification](https://www.uino.gov.ba/portal/wp-content/uploads/8-E-PROPISI/1-ePDV/3-Tehnicko-uputstvo-Dostavljanje-podataka-iz-knjigovodstvenih-evidencija.pdf).

- **Issuance and controls.** **SOURCED by route.** Art. 21 removes the leading 4 of a qualifying entity-issued PIB/JIB. Arts. 22–23 separately create a thirteen-digit 41 base for a natural person using JMBG for taxation or a foreign taxable business without a domestic seat. Approval yields a twelve-digit number beginning in 1. The 2016 amendment replaces art. 24 and retains these routes for re-registration. **UNSOURCED** for an exhaustive prefix table and universal arithmetic over UIO numbers. Neither the registration rule nor the books specification provides such a calculation. Requiring a reconstructed entity JIB can reject direct UIO assignments. Mistyped and unallocated numbers can pass. [UIO arts. 20–23][source-3] · [UIO amendment 68/16, art. 10](https://www.uino.gov.ba/portal/wp-content/uploads/PROPISI/2_Porezi/1_PDV/2_Pravilnici/B/B-2-7-Pravilnik-o-izmj-i-dop-Pravil-o-reg-i-upis-u-jedinst-reg-poresk-obveznik-B-68-16.pdf).

UIO illustrates a processed filename in figures 4–5. JP BH POŠTA d.o.o. Sarajevo prints its own PDV, JIB and tax-account fields separately in the footer of its 2024 procurement decision. The checked-in issuance corpus uses the corporate PDV field. No taxpayer or registration lookup ran. Documentary coverage before 2007, historical allocations, individual issuance and a reserved test domain remain open. The validator uses synthetic boundary cases. [Postal operator's decision, p. 1](https://www.posta.ba/wp-content/uploads/2024/02/ponistenje-nabavka-sredstava-za-rad-na-salteru.pdf) · [Entity JIB provenance](ba.md#ba-jib-provenance)

**Native generation.**

Article 21(1) specifies the transformation of the qualifying 13-digit PIB/JIB in the words “programski oduzme zajednička početna cifra «4»”. Generation takes the [synthetic FBiH headquarters JIB](ba.md#ba-jib-provenance) for the same seed and clock and removes that single digit. Its twelve positions start with 200 and retain both opaque JIB controls and the 000 headquarters field. Direct UIO assignments and the all-zero customs marker are outside this profile. Article 20(2) requires an authority-issued JIB for an actual award. This source-backed field projection proves no underlying issuance, registration or tax liability. [UIO rule 51/12, articles 20–21][source-3]

<a id="ba-postanski-broj-provenance"></a>

## Bosnian and Herzegovinian postcode

`ba.postanski_broj` · `Stdnum\BA\PostanskiBroj`

`ba.postanski_broj` represents the poštanski broj. The UPU names the “Postcode” and specifies “5 digits to the left of the locality name”. Its specimens include Sarajevo 71000, rural Sapna 75411 and Tuzla 75101. BH Pošta prescribes the postcode with the destination post office name. Pošte Srpske gives 78000 at Banja Luka, and Hrvatska pošta Mostar lists 88125 in Mostar. Five ASCII positions are **SOURCED** across the three operators. [UPU addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bihEn.pdf) · [BH Pošta addressing guide](https://www.posta.ba/pravilno-adresiranje/) · [Pošte Srpske addressing](https://www.postesrpske.com/adresuj-posiljku/) · [Hrvatska pošta Mostar office list](https://www.post.ba/o-nama/popis-postanskih-ureda)

BH Pošta also prints “71 000 Sarajevo” in its own bid delivery address. A single space after two digits is an accepted presentation. Canonical text and label output use the contiguous UPU and office-directory form. A sending operator’s suggested foreign-country prefix sits outside the domestic field. No nationwide postal-region range or current office assignment is enforced. [BH Pošta, 2026 bid form](https://www.posta.ba/wp-content/uploads/2026/02/javni-poziv-za-pruzanje-usluge-pravnog-zastupanja-u-2026-godini.pdf)

**Generation.** One uniform draw from 71120 through 71125, the six Sarajevo office codes listed by BH Pošta. The office list supplies generation bounds only. [BH Pošta PostNet list](https://www.posta.ba/wp-content/uploads/2020/12/postnet2.pdf)

[source-1]: https://parlament.ba/law/DownloadDocument?langTag=bs&lawDocumentId=2c35d62c-7a60-407a-9dc5-9dd364e05978
[source-2]: https://poreskaupravars.org/wp-content/uploads/2021/04/Pravilnik-o-postupku-registracije-i-identifikacije-poreskih-obveznika_Sl.Gl.31_2001-2.pdf
[source-3]: https://www.uino.gov.ba/portal/wp-content/uploads/PROPISI/2_Porezi/1_PDV/2_Pravilnici/B/B-2-Pravilnik-o-registraciji-i-upisu-u-Jedinstveni-registar-obveznika-indirektnih-poreza-Sluzbeni-glasnik-BiH-broj-5112b.pdf
