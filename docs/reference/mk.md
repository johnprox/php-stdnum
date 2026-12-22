# North Macedonia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [North Macedonian citizen identification number](#mk-jmbg-provenance)
- [North Macedonian ordinary passport numbers: source block](#mk-passport-qualification)
- [North Macedonian postcode](#mk-postenski-broj-provenance)
- [North Macedonian единствен даночен број](#mk-edb-provenance)

<a id="mk-jmbg-provenance"></a>

## North Macedonian citizen identification number

`mk.jmbg` · `Stdnum\MK\Jmbg`

**Encoded fields.** `birthDay(): int`, `birthMonth(): int` and
`birthYearSuffix(): string` retain the day, month and three year digits.
No millennium or age is inferred. `registerCode(): string` preserves
both register digits, including a leading zero. The field alone cannot
establish geographical origin or the issuing period.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the published serial band.
[Article 4][source-1] identifies the “Матичниот број на граѓанинот” and specifies “за мажи од 000 до 499, а за жени од 500 до 999”.

Thirteen digits with a possible DDMMYYY birth date, a citizen registration area from 41 to 49, three serial digits and one control digit.

**PARTIAL.** The Personal Data Protection Agency names the citizen's number “Матичен број на граѓанинот (ЕМБГ)”. The Interior Ministry assigns it from the civil birth register. A citizen can use it as their tax identifier under the tax-registration rule, giving it Person and Tax facets. The Public Revenue Office's EDB has a separate issuing route. The passport and the physical identity card also have their own serials. [Personal Data Protection Agency](https://azlp.mk/gragjani/temi/matichen-broj-na-gragjaninot-embg/) · [Personal Number Act, arts. 3–9, 14][source-1] · [EDB and the tax registration rule](mk.md#mk-edb-provenance)

- **Width and birth date.** **SOURCED.** Article 4 specifies “Матичниот број на граѓанинот се состои од 13 цифри групирани во шест групи”. In order these are day (2), month (2), year (3), registration area (2), sex/serial (3), and control (1). The date comes from the birth register. Require contiguous decimal digits with all zeros intact and a possible calendar date for the year suffix. February 29 can occur with suffix 000 (e.g. 2000) or 200 (e.g. 1200), and cannot occur with suffix 100. A single century, age or exact year cannot be established. [Act, arts. 4, 8–9][source-1] · [1992 act, arts. 2–3][source-2].

- **Issuing areas and historical scope.** **SOURCED.** The Socialist Republic's 1980 act, art. 6, lists 41 through 49. The 1992 act, art. 4, gives the same nine assignments. Article 13 required replacement within two years for resident Macedonian citizens who held an earlier number assigned in another former republic. The current act specifies 41–49 and preserves the register designations in art. 20. Enforce these nine codes on **Macedonian-issued citizen numbers**. A foreign-republic assignment used before replacement is outside this issuing contract. Current art. 5 separately assigns area 04 to a foreigner's personal number. The 2024 amendment concerns the definition of a foreigner. The three serial digits cover both complete ranges 000–499 and 500–999. [SR Macedonia Gazette 20/80, art. 6](https://slvesnik.com.mk/Issues/0B4BC85FA44340D6A3CD8E7B9519C281.pdf) · [Gazette 36/92, arts. 4 and 13–16][source-2] · [Current act, arts. 4–5 and 20][source-1] · [Amendment 218/24](https://portal.mdt.gov.mk/post-body-files/zakoni-mvr-file-Kj6d.pdf).

- **Terminal digit.** **SOURCED** for an automated final control. The historical federal instruction used weights 7 through 2 twice, modulo 11, zero for remainder zero, and advancement of the serial for remainder one. Macedonia's 1992 act ended application of the federal enabling law and delegated the terminal method to the Interior Minister. Current art. 9 specifies automation. The Act and the 2015 assignment rule do not supply the national weights or residue treatment. An all-period checksum rejection is **UNSOURCED**. A wrong final digit can pass. [Federal Gazette 36/77, item 480](https://www.sistory.si/media/legacy/publikacije/48001-49000/48120/UL_FLRJ_1977-07-15_036.pdf#page=9) · [1992 act, arts. 3, 11, 14 and 16][source-2] · [Current assignment procedure](https://portal.mdt.gov.mk/post-body-files/podzakonski-akti-mvr-file-LMdP.pdf).

The Ministry corrects mistaken or duplicate assignments, may replace a number after a civil-record change, and cancels the earlier number on full adoption. A move or change of personal name alone preserves the identifier. Offline validation cannot establish which record survives. The statutory fields contain sensitive information, and the data-protection agency cautions against unnecessary display, printing and retrieval. No personal-number existence check or reserved generation domain was available. Erroneous records pending correction and earlier undocumented exceptions remain a false-negative risk. A matching date and area cannot establish issuance. [Personal Number Act, arts. 9–12, 17][source-1] · [Personal Data Protection Agency](https://azlp.mk/gragjani/temi/matichen-broj-na-gragjaninot-embg/)

**Native generation.**

Domestic historical JMBG for January 1985 and area 41, using the lower sex/sequence partition and a single-digit MOD11 control. Draw a January day from 1 through 31 and a serial block from 0 through 49. The initial serial is ten times the block. The first serial ends in zero. A required advance adds two to the residue, so one step always suffices without a retry. Federal Gazette 36/77, item 480: weights 7,6,5,4,3, 2 twice, complement modulo 11, zero for remainder zero and advance the serial for remainder one. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="mk-passport-qualification"></a>

## North Macedonian ordinary passport numbers: source block

**Source gap.** No `mk.passport` validator or Faker is
registered. The acquired primary rules identify the ordinary passport and its
leading-letter/Arabic-number construction, but do not qualify exact numeric
width or the complete alphabet. Neither the frequently repeated
`[A-Z][0-9]{7}` candidate nor `[A-Z][0-9]{8}` passes independent source
qualification. These are recorded candidates, not implemented grammars.

A document model identifier, an MRZ field's capacity and an isolated example
cannot fill those missing rules. Blocking preserves the established requirement
that every rejecting width/alphabet rule have evidence about this identifier.

**Acquired primary evidence and generations.**

No holder-number corpus, status
lookup, document submission or personal existence request was used.

1. **Republic of North Macedonia model — SOURCED identity and partial
   construction; exact syntax BLOCKED.** The Interior Minister's amendment in
   [Official Gazette 161 of 15 July 2021, Article 2](https://portal.mdt.gov.mk/post-body-files/podzakonski-akti-mvr-file-VamH.pdf)
   replaces the ordinary-passport form description. The acquired 4,353,112-byte
   PDF is hosted by the Ministry of Digital Transformation. Its title and
   operative Article 2 concern the citizen travel-document rules, while the
   model labels the separate passport-number field “Бр. на пасош”. Its
   numbering description names “сериски број на пасошот испишан со арапски
   броеви и водечка буква”: the passport serial number uses Arabic numbers
   and a leading letter. The wording does not give seven or eight digits,
   a Latin-only alphabet, a fixed prefix, excluded letters, allocation ranges
   or a national control equation.

The ordinary annex was actually rendered and visually read. Its biodata
   fields are blank; no apparent specimen number or OCR guess is claimed.
   The cover and data-page headings say Republic of North Macedonia. Article
   7 makes the amendment effective the day after Gazette publication, i.e.
   16 July 2021. This is the rule's effective date, not independent proof of
   the first actual issue date. Later/current exhaustive construction remains
   unqualified.

2. **Earlier Macedonia-labelled biometric model — separately SOURCED identity
   and partial construction.** The [Interior Minister's 2007 amendment,
   Official Gazette 40 of 30 March 2007](https://portal.mdt.gov.mk/post-body-files/podzakonski-akti-mvr-file-yvbx.pdf)
   was acquired as a 2,245,652-byte PDF. Article 2 describes an ordinary
   burgundy biometric passport labelled Republic of Macedonia, with the same
   leading-letter/Arabic-number wording. It likewise supplies no exact
   numeric width or full permitted alphabet. The 2021 text is not used to
   invent a complete rule for the 2007 generation, nor is the earlier text
   silently applied to all current documents.

3. **PRADO is generation context, not a numbering rule.**
   [PRADO MKD-AO-03001](https://www.consilium.europa.eu/prado/en/MKD-AO-03001/index.html)
   describes an ordinary citizen passport first issued 2 April 2007 and
   explicitly says that this version bears the previous country name. Its
   textual entry was read; it provides no serial composition. Direct raw
   page/image acquisition returned HTTP 403, and no unseen PRADO specimen
   number is claimed. `03001` is the document-version identifier and is
   never treated as a passport number. This entry does not establish the
   complete North Macedonia-labelled 2021 or current numbering scheme.

**Candidate decisions, costs and remaining qualification.**

- **One uppercase ASCII letter plus seven decimal digits:** outside the supported scope. The acquired primary descriptions source the
  leading-letter construction, but not the exact seven-digit width or complete
  uppercase ASCII alphabet. Libraries repeating the shape are comparison
  evidence only. A validator would reject all eight-digit tails and other
  unqualified historical/current representations without sufficient evidence.
- **One uppercase ASCII letter plus eight decimal digits:** likewise rejected.
  A conflicting third-party summary is not an issuing rule. MRZ width alone
  does not prove national construction. This candidate would reject the
  competing shorter family and potentially other genuine representations.
- **An arbitrary-width letter/digit envelope:** not implemented. It would admit
  a large unsourced domain without supplying a source-qualified exact lexical
  contract, and would obscure the missing width rule.
- **Fixed prefix, national checksum, all-zero ban or generation inference:**
  unqualified. No such restriction is invented, and an appended ICAO MRZ
  control is never interpreted as a national-number check digit.

There is no accepted output domain, independent Faker seed contract or
source-derived positive/negative parser corpus for North Macedonian passports. The source-derived
observations qualify document identity and partial construction only. A future
implementation needs independent competent evidence of exact width, alphabet
and generation applicability; an official filled specimen can witness a form
but cannot by itself establish exhaustive allocation. Pre-biometric, emergency,
diplomatic/service, alien and other travel documents remain separate.

There is no public issued-population reality oracle in this qualification.
Personal rejection risk therefore remains open even after a document rule is
found. The block asserts no authenticity, issuance, assignment, nonassignment,
uniqueness, identity, status, expiry or travel eligibility.

**Open questions**

**SOURCE_BLOCKED.** The July 2015 Gazette model labels the visual “Passport No.” and separate “Personal number”. The unpersonalised layout supplies no numeric width. The 2007 and 2021 descriptions prescribe Arabic numbers and a leading letter, leaving the suffix width open. [July 2015 Gazette, p. 188](https://slvesnik.com.mk/Issues/a6b020e8d81e4058bee20eaf3749071c.pdf) · [PRADO 2007 edition](https://www.consilium.europa.eu/prado/en/MKD-AO-03001/index.html)

stdnum-js 1.16.0 accepts the complete cleaned field matching `[A-Z][0-9]{7}`. The module cites PRADO, the US reciprocity schedule and Wikipedia. Its A and B plus seven-digit fixtures exercise a specific width and alphabet. Its rejection of other lengths goes beyond the identified regulations. The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mk/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mk/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** A competent rule or independently corroborated template giving the exact suffix width and permitted leading character for the Macedonia- or North Macedonia-labelled book. Validation and native generation remain blocked.

<a id="mk-postenski-broj-provenance"></a>

## North Macedonian postcode

`mk.postenski_broj` · `Stdnum\MK\PostenskiBroj`

`mk.postenski_broj` qualifies the North Macedonian postcode field. The UPU calls the field “Postcode” and requires “4 digits to the left of the locality name.” Its diagram separates postal centre and office. National Post’s addressing instructions name the field “поштенски број” and place it before the delivery office. Its urban and rural entries include 1020 Skopje, 1258 Golem Papradnik and 2464 Udovo. The international address adds the destination country on its own line. [UPU North Macedonia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mkdEn.pdf) · [Post of North Macedonia, proper addressing and delivery office search](https://www.posta.com.mk/%D0%BF%D1%80%D0%B0%D0%B2%D0%B8%D0%BB%D0%BD%D0%BE-%D0%B0%D0%B4%D1%80%D0%B5%D1%81%D0%B8%D1%80%D0%B0%D1%9A%D0%B5/)

**SOURCED.** The canonical field consists of four contiguous ASCII digits. Box, flat and rural settlement numbers remain separate. Constructed leading-zero strings are accepted at lexical scope. The directory is evidence of actual use and supplies no exhaustive historical centre or office range in this contract.

**Generation.** One draw from 1000 through 1099 generates the Skopje prefix represented by multiple office codes in the operator guide. Office assignment remains unchecked.

<a id="mk-edb-provenance"></a>

## North Macedonian единствен даночен број

`mk.edb` · `Stdnum\MK\Edb`

Thirteen decimal digits. The uppercase MK customs presentation yields the same canonical EDB.

**PARTIAL.** The Public Revenue Office (Управа за јавни приходи, УЈП) assigns the EDB. Article 36 of the Tax Procedure Law calls it “единствен даночен број (во натамошниот текст: ЕДБ)” and limits the issuing authority to УЈП. The number identifies the taxpayer across public revenues while the taxpayer status lasts. The Central Registry exchanges registration data with УЈП. Its own subject number (ЕМБС) has a separate field. [Tax Procedure Law, art. 36](https://ujp.gov.mk/files/attachment/0000/0900/_________________________.pdf), [Finance Ministry registration rulebook, arts. 2–4][source-3]

- **Underlying number.** **SOURCED.** For payment order ПП53 the Finance Minister specifies “13 нумерички знаци” and expressly identifies the legal payer's entry as the EDB assigned by УЈП. The Ministry's trust-services register prints thirteen contiguous decimals for the field “единствен даночен број (ЕДБ)” of registered organisations. Preserve all thirteen digits including zeros. Separators, a seven-digit subject number and a missing digit fall outside this field. [ПП53 instructions, item 2](https://www.ujp.gov.mk/files/attachment/0000/0203/Upatsvto_za_izmenuvanje_i_dopolnuvanje_na_upatstvoto_za_formata_i_sodrzinata_na_platnite_instrumenti_za_vrsenje_na_platniot_2008_.pdf), [Ministry of Information Society and Administration, register v11, 2023](https://trusteid.mdt.gov.mk/wp-content/uploads/2023/01/Registar_trusteid_20230130-v11f.pdf).

- **Country presentation.** **SOURCED.** The customs declaration specification refers to a recipient EDB beginning with the prefix 'MK'. The following digit affects which *address* fields must be completed. It supplies no rejection rule for the EDB. Accept the exact uppercase Latin prefix attached to the decimal body and remove it on canonical disclosure. VAT Law art. 51-б(3)–(4) separately assigns a VAT identification consisting of MK and the tax identifier for qualifying VAT registrations or groups. Reading the underlying number establishes no VAT status. [Official Gazette 105/2019, customs declaration annex](https://portal.mdt.gov.mk/post-body-files/zakoni-i-podzakonski-akti-od-oblasta-na-carinskiot-sistem-file-K890.pdf), [VAT Law through 267/2025, art. 51-б](https://ujp.gov.mk/files/attachment/0000/0986/______________________________________.____________267____30.12.2025.pdf).

- **Holder and registration.** **SOURCED.** The rulebook names companies, self-employed people, nonresidents and special arrangements. A Macedonian citizen's civil number (ЕМБГ) can serve as their tax number without separate EDB assignment. УЈП also instructs individual nonresidents with a tax number issued in North Macedonia to enter it separately from their foreign TIN. Tax, Company and Person express the possible uses. A thirteen-digit civil number will match the lexical contract. No number can itself prove which route or registration applies. [Rulebook, arts. 2–5][source-3], [УЈП form Б-ППД/ФЛ](https://ujp.gov.mk/files/attachment/0000/1381/B-PDD-FL_2025.pdf).

**Civil to tax number.** [UJP's registration rulebook, art. 2(4)][source-3] states “Единствениот матичен број на граѓанин (ЕМБГ)-државјанин на Република Македонија претставува и негов даночен број.” For this profile, call `$civil->toEdb(citizenship: Iso::MK)` on an `MK\Jmbg` only with independent confirmation of citizenship. The result retains all thirteen digits. Other jurisdictions yield `null`. The area code alone cannot establish citizenship. Article 2(3) also allows separate tax numbers, so a matching EDB cannot identify the civil record or establish registration.

- **Numeric prefixes, allocation and terminal arithmetic.** **UNSOURCED** for universal rejection. The 2006 rulebook as amended in 2009 describes automated assignment using registration data including taxpayer type, location and registration date. The rulebook, payment instructions, VAT Law and trust-services register provide no complete numeric prefix table or verifier equation by period. Unallocated series and mistaken final digits can pass. Earlier presentations outside these publications may fail. [Registration rulebook, art. 3][source-3].

The positive reality evidence is the Ministry's published register. No personal existence check was performed. Fixtures use synthetic decimal bodies across first and final positions, the customs spelling, wrong widths and malformed prefixes. No reserved generation domain or all-period formation rule was established. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Thirteen-digit company EDB using the observed 403 prefix and ten opaque decimal positions. After 403 draw 0–999999999 padded to nine places, then one digit 0–9. The library partitions ten variable positions into two draws for numerical range. The split does not establish a control position. Civil and nonresident branches are outside the sample. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://portal.mdt.gov.mk/post-body-files/zakoni-mvr-file-9StW.pdf
[source-2]: https://slvesnik.com.mk/Issues/32AF355D1EF545B89F9F48C131974783.pdf
[source-3]: https://www.ujp.gov.mk/files/attachment/0000/0154/Pravilnik_za_postapkata_nacinot_i_rokovite_za_dodeluvanje_na_edinstven_danocen_broj_161_09__od_31.12.2009.pdf
