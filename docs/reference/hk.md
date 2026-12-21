# Hong Kong

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Hong Kong Business Registration Number and Unique Business Identifier](#hk-brn-provenance)
- [Hong Kong identity card number](#hk-hkid-provenance)
- [Hong Kong SAR ordinary passport numbers](#hk-passport-qualification)

<a id="hk-brn-provenance"></a>

## Hong Kong Business Registration Number and Unique Business Identifier

`hk.brn` · `Stdnum\HK\Brn`

**Encoded fields.** `conversionPrefix(): ?string` returns the full alphabetic prefix of a converted UBI spelling, or `null` for an entirely numeric BRN. `registrationDigits(): string` retains every digit, including the Companies Registry’s conversion padding. The registers use different prefixes. Removing zeros cannot reliably recover the earlier registration number, and an alphabetic spelling alone does not establish conversion or assignment.

**PARTIAL.** `hk.brn` covers ordinary Business Registration Numbers issued by the Inland Revenue Department (IRD) and converted numbers used by the Companies Registry as UBIs. The UBI applied to limited partnership funds from 1 November 2021. The second phase covered companies and other entities under the Registrar on 27 December 2023. Previously issued incorporation certificates can still carry the former CR number. The library registers one Company identity. Converted values can identify entities without an IRD business record. [IRD implementation](https://www.ird.gov.hk/eng/tax/bre_ubi.htm), [Companies Registry transition](https://www.cr.gov.hk/en/electronic/e-servicesportal/e-search/lists_for_the_mapping.htm)

- **Ordinary BRN.** **SOURCED.** The Registry identifies the “Business Registration Number” as “the first 8 digits of the Business Registration Certificate number”. Accept eight compact ASCII digits, preserving every zero. The IRD training certificate distinguishes the BRN, three-digit branch, and complete certificate number. Those extended spellings fail. An eight-digit field alone cannot establish its register of origin. [CR implementation flyer, p. 2](https://www.cr.gov.hk/en/publications/docs/UBI_Flyer-e.pdf), [IRD certificate guide, pp. 6–7](https://www.ird.gov.hk/common/ntp/user-guides/71-EN-UG-BRD882-View-BR-Cert-%28Individual-Tax-Portal-and-Business-Tax-Portal%29.pdf).

- **Converted UBI.** **SOURCED.** For older entities without an ordinary BRN, the Registry prefixes C to the former local company number or retains the other entity's alphabetic prefix. Zeros go between prefix and numeral to reach eight positions. Its worked examples give `C0012345` and `F0001234`. The library accepts canonical uppercase ASCII letters followed by decimal digits to a total width of eight. A short former CR number is ambiguous without its register and conversion context. The parser does not invent the missing prefix or zeros. [CR conversion instructions](https://www.cr.gov.hk/en/publications/docs/UBI_Flyer-e.pdf).

- **Prefix, serial and control allocation.** **UNSOURCED** for exhaustive prefix membership, ordinary serial allocation or a common check equation. The Registry's downloadable *other entities* conversion list contains 4,534 distinct BRN values. All round-trip unchanged, including ordinary digits and the two-letter dummy prefixes MF, LP, SO, UC and RT. More than one prefix letter is therefore necessary. Accepting an unrestricted alphabetic prefix can admit unused codes and putting a typo in any digit can still pass. The check concerns syntax across these classes. [CR static mapping lists](https://www.cr.gov.hk/en/electronic/e-servicesportal/e-search/lists_for_the_mapping.htm), [IRD on dummy BRNs](https://www.ird.gov.hk/eng/tax/bre_ubi.htm).

The Faker selects among the IRD's illustrative TAXPAYER A BRN `99999995` and both CR worked conversions in that order. Seed 42 selects `C0012345`. These examples qualify repeatable output without inventing ordinary allocations. Local validation establishes neither tax registration, legal status nor availability. String conversion and JSON return canonical text. Select the masked format for display. A matching field receives the canonical value.

<a id="hk-hkid-provenance"></a>

## Hong Kong identity card number

**Related fields.** [The tax reporting instructions](../guide/asia-and-africa.md#reporting-fields-in-hong-kong-and-pakistan) require the final character without brackets. Save it before using `toCivilNumber()`. The grammar accepted by `withCheckCharacter()` cannot establish that the supplied character is correct.

`hk.hkid` · `Stdnum\HK\Hkid`

**Encoded fields.** `civilNumber(): string` returns the one or two letters and six digits of DPO field COM000002. `checkCharacter(): ?string` returns the optional COM000003 processing character (0–9 or A), or `null` when absent. Eight positions may represent a bare two-letter number or a one-letter number with the extra character. The parser preserves a supplied character in canonical output without verifying its arithmetic.

One or two letter positions and six digits, optionally accompanied by a decimal or A control.

**Generation.** Use the one-letter civil number in the Digital Policy Office schema. Draw A–Z and six padded digits. Omit the detached processing character. This domain exercises the bare civil number and does not satisfy tax reporting that requires the processing character.

**PARTIAL.** `hk.hkid` covers the civil identity card number of the Hong Kong Immigration Department. Its smart identity card guidance covers both permanent and other Hong Kong identity cards. Form ROP133 labels the “Identity card number” and explains that the bracketed character “is not part of the identity card number”. The diagram shows a shorter number in the transparent window and a separate processing character in the full printed representation. [Immigration Department, ROP133](https://www.immd.gov.hk/pdforms/rop133.pdf), [Immigration Department, smart identity card](https://www.immd.gov.hk/eng/services/hkid/smartid.html)

- **Civil number and optional processing character.** **SOURCED.** The Digital Policy Office defines the field as a reference for a “Hong Kong Identity Card issued by the Immigration Department”. Approved common schema v1.0 supplies the XML patterns `[A-Z]{1,2}[0-9]{6}` and `[A0-9]`. The first field is mandatory. The latter has minimum occurrence zero. Either one or two prefix letters are possible and leading decimal zeros are significant. [Field definitions COM000001–3 and XML illustration](https://www.digitalpolicy.gov.hk/en/our_work/data_governance/policies_standards/interoperability_framework/common_schemas/hkid_number/index.html), [XML schema](https://www.digitalpolicy.gov.hk/en/our_work/data_governance/policies_standards/interoperability_framework/doc/common_schemas/hkid_number_v1_0.xsd).

- **Printed and compact forms.** **SOURCED.** ROP133 prints the character in parentheses. Hong Kong Public Libraries explicitly accepts lowercase compact entry. Canonicalization uppercases ASCII letters and removes only a correctly paired set of parentheses around the final character. A bare civil number stays bare. With the processing character present, explicit raw access preserves it. This avoids discarding information or inventing a missing digit. Fixed-width transport padding, spaces, hyphens and malformed parentheses require a separate transcription step. [HKPL input instructions, remark 2](https://www.hkpl.gov.hk/en/login.html).

- **Tax use.** **SOURCED.** For individual automatic tax-information exchange, the Inland Revenue Department requires the entire HKID including its processing character, without parentheses. Hence Person and Tax facets. Parsing the bare body establishes only the civil spelling. The eTAX login and entity Business Registration number are distinct. [IRD AEOI FAQ, question 17](https://www.ird.gov.hk/eng/faq/dta_aeoi.htm).

- **Arithmetic.** **SOURCED for a government receiving programme.** The vaccination booking system's `IsHKID` maps A–Z to 10–35, pads a one-letter prefix with 36, weights the eight body positions from 9 to 2 and complements their sum modulo 11 (10 is A). **UNSOURCED for universal rejection** (`hk-hkid-control`). This computes 0 for the body in Immigration's ROP133 illustration, which prints 6. It computes 3 for the Digital Policy Office sample body, whose accompanying field is A. These are illustrations, not evidence of exceptional live assignments. The parser checks the alphabet only and can accept a mistyped control, including a value the booking service would reject. It supplies no checksum corroboration. [Hong Kong Government vaccination programme, IsHKID](https://booking.covidvaccine.gov.hk/forms/assets/js/application_mo.js).

- **Allocation and history.** **UNSOURCED** for rejecting historical or unassigned letter series and serials (`hk-hkid-allocation`). The schema supplies an alphabet and width and no prefix allocation table. Immigration describes successive identity-card generations. No inference about the date, holder or validity of a physical card follows.

The committed tests use ROP133's labelled diagram, the DPO's illustrative exchange record, the Public Libraries typing example and synthetic two-letter, leading-zero and malformed forms. No personal database or document reader was consulted. Historical forms beyond the qualified envelope and exceptional issuance remain open false-rejection risks. No issuer-approved synthetic assignment pool was qualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Use the one-letter civil number in the Digital Policy Office schema. Draw A–Z and six padded digits. Omit the detached processing character. This domain exercises the bare civil number and does not satisfy tax reporting that requires the processing character. 2 draws, 0–25 indexing A–Z, then 0–999999 padded to six digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="hk-passport-qualification"></a>

## Hong Kong SAR ordinary passport numbers

**BLOCKED for validation and generation, 24 November 2026.** The Immigration
Department shows two different nine-character specimen numbers. Its amendment
form independently confirms space for nine characters. The permitted letters,
decimal positions and series boundaries of an ordinary issue remain unresolved.

**Issuer and registry identity.**

Article 154 of the Basic Law authorizes the Hong Kong SAR government to issue
“passports of the Hong Kong Special Administrative Region of the People's
Republic of China”. The Immigration Department identifies itself as the sole
issuing department. PRADO explains that it indexes these passports under CHN
because the visual inspection zone and the machine-readable zone both identify
the issuing state as CHN. That catalogue convention does not identify the
mainland numbering register.
[Basic Law, article 154](https://www.basiclaw.gov.hk/en/basiclaw/chapter7.html),
[Immigration Department, 2021 annual report, Hong Kong Travel Documents](https://www.immd.gov.hk/publications/a_report_2021/en/chapter4.html),
[PRADO, Hong Kong passport cross-reference](https://www.consilium.europa.eu/prado/en/HKG-A-0/index.html).

The existing ISO 3166-1 alpha-2 enum has distinct HK and CN cases.
`NumberType` takes that enum and `Scope::country(Iso::HK)` selects entries
through `Registry::byIso()`. A qualified `hk.passport` therefore fits the
existing model directly. The mainland contract explicitly excludes HKSAR
passports. The missing dependency is an edition-specific numbering rule.
[ISO enum](../../src/Iso.php), [attribute](../../src/Attribute/NumberType.php),
[country selector](../../src/Detection/Scope.php), [mainland scope](cn.md#cn-passport-provenance).

**Ordinary editions and the assigned field.**

- **1 January 2003.** The Director of Immigration announced an enhanced HKSAR passport, following the initial issue of 1 July 1997. PRADO identifies the enhanced ordinary model as CHN-AO-03001. The announcement describes security printing and identifies the issuing department. It gives no serial grammar for either edition.

- **5 February 2007.** ImmD dates electronic issuance to this day. PRADO lists the ordinary model as CHN-AO-03003. The ImmD specimen's visual “Passport No.” shows K and eight zeros. One specimen documents the displayed width and its zeros. It cannot establish a K-only family or show which positions can vary.

- **14 May 2019.** ImmD dates introduction of the next-generation electronic passport to this day. The 9 May release announced applications from 14 May. PRADO lists CHN-AO-03004 from 1 May. The ImmD specimen shows H and eight zeros. The two dates describe the issuer rollout and the PRADO catalogue entry respectively. Neither the H specimen nor the separate inner-page numbering features prove a mandatory H prefix or eight unrestricted decimal positions.

[Director's 2002 announcement](https://www.info.gov.hk/gia/general/200212/31/1231161.htm),
[PRADO 03001](https://www.consilium.europa.eu/prado/en/CHN-AO-03001/index.html),
[PRADO 03003](https://www.consilium.europa.eu/prado/en/CHN-AO-03003/index.html),
[PRADO 03004](https://www.consilium.europa.eu/prado/en/CHN-AO-03004/index.html),
[ImmD launch notice](https://www.immd.gov.hk/eng/press/press-releases/20190509.html),
[ImmD, physical features and design](https://www.immd.gov.hk/eng/residents/immigration/traveldoc/hksarpassport/characteristics.html),
[2007 specimen](https://www.immd.gov.hk/images/services/ep_front_data_2007.png),
[2019 specimen](https://www.immd.gov.hk/images/services/ep_front_data_2019.png).

**SOURCED for field identity, form capacity and specimen values.** Section 2
of ImmD form ID 854 (September 2025) labels nine identical boxes “HKSAR
Passport No.” and separately labels the permanent identity card number, place
of issue and dates. The applicant copies the existing number. The form does
not allocate character classes to the boxes. ImmD's application guidance,
updated 18 August 2026, covers first issue, renewal and replacement. The PRADO
ordinary index reviewed 20 November 2026 lists the three HKSAR models above.
Neither publication supplies a later series grammar.
[Amendment form, page 1](https://www.immd.gov.hk/pdforms/ID854n.pdf),
[ImmD application guidance](https://www.immd.gov.hk/eng/service/travel_document/apply_for_hksar_passport.html),
[PRADO ordinary index](https://www.consilium.europa.eu/prado/en/prado-documents/chn/A/O/docs-per-type.html).

**Unresolved two-letter series.** In December 2018, HK01 reported seeing
KJ prefixes on HKSAR passport numbers in a US Department of Justice filing.
Its follow-up dates one exhibited passport to October 2011. This provides
counterevidence to inferring a universal one-letter rule from the 2007
specimen. The reported examples cannot establish
the tail alphabet, all other prefixes or when a series was allocated. The
Secretary for Security independently states that replacement produces a new
number but gives no formation rule. No holder record enters a fixture or corpus.
[Reporting on the filing](https://www.hk01.com/article/268775),
[follow-up on the exhibited copy](https://www.hk01.com/article/269698),
[Secretary for Security, 10 December 2018](https://www.info.gov.hk/gia/general/201812/10/P2018121000601p.htm).

ImmD and the US Department of State separately identify the HKSAR passport,
permanent identity card, BN(O) passport and Document of Identity for Visa
Purposes. The health department even specifies D, DA and DJ with decimal
tails for the last of these. Those positions cannot be transferred. A passport
application reference identifies a transaction. PRADO version IDs identify
designs. In both electronic specimens the MRZ appends a control after the
visual number. No national checksum or numbering rule follows from that control.
[ImmD, travel documents](https://www.immd.gov.hk/publications/a_report_2021/en/chapter4.html),
[US State Department, passports and other travel documents](https://travel.state.gov/content/travel/en/us-visas/Visa-Reciprocity-and-Civil-Documents-by-Country/HongKong.html),
[Centre for Health Protection, 2026/27 guide, appendix A4](https://www.chp.gov.hk/files/pdf/vssdg_ch5_appendix_a.pdf).

**UNSOURCED for rejection and generation.** Requiring K or H and eight ASCII
digits would exclude the reported two-letter form. Admitting arbitrary
nine-character alphanumerics would accept unsupported positions and unrelated
documents. Neither discarding printed zeros nor reserving an arbitrary serial
range for a Faker has an evidentiary basis. A formation rule naming the
ordinary model, its alphabet and its positions would allow reevaluation.
No issued-population oracle or independent generation construction was obtained.

**Open questions**

**SOURCE_BLOCKED.** ImmD’s physical-feature guide distinguishes the 2007 and 2019 data pages and the contactless chip. Their K and H specimens show nine visual positions. The department’s nine-box amendment field does not identify the alphabet of each position. The reported KJ series remains material. [ImmD ordinary passport features](https://www.immd.gov.hk/eng/residents/immigration/traveldoc/hksarpassport/characteristics.html)

stdnum-js 1.16.0 accepts the complete cleaned field matching `[A-Z]{1,2}[0-9]{6}[A-Z0-9]{1,2}`. The module cites this guide and Wikipedia. Tests admit a single-letter prefix with a seven-digit tail and a two-letter prefix/six digits/terminal letter. Its eight-to-ten-character envelope includes lengths and terminal letters without an issuer rule. The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/hk/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/hk/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** An ImmD or independent document-examiner rule for H, K or KJ in an identified ordinary generation. Validation and native generation remain blocked.
