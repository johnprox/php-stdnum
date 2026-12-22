# Philippines

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Philippine four-digit ZIP Code](#ph-zip-code-provenance)
- [Philippine ordinary ePassport numbers](#ph-passport-provenance)
- [Philippine PhilSys Card Number](#ph-pcn-provenance)
- [Philippine Taxpayer Identification Number proper](#ph-tin-provenance)

<a id="ph-zip-code-provenance"></a>

## Philippine four-digit ZIP Code

`ph.zip_code` · `Stdnum\PH\ZipCode`

**Accepted, bounded to the four-digit series.** `ph.zip_code` represents the ZIP Code series still published in PHLPost’s domestic locator. The UPU Philippines sheet specifies “4 digits on the left of the name of locality or name of province”. It prints 1008 for Sampaloc, Manila and 1050 for a Manila Central P.O. box. The operator locator lists 1011 for Pandacan and 3811 for Santa Marcela. **SOURCED** for four contiguous digits. The lexical Faker pads one integer from 0–9999. The accepting domain includes unassigned values and imposes no locality or delivery-office lookup. [PHLPost, ZIP Code Locator](https://phlpost.gov.ph/zip-code-locator/) · [UPU Philippines](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/phlEn.pdf)

**Modernization remains separately unqualified.** PHLPost describes seven-character alphanumeric ZIP Code PH in its modernization program. The 2024 annual report illustrates MM06002. The 2025 parcel-sorter specification calls for reading both the four-digit code and new ZIPCodePH. These establish a second series but do not establish its nationwide allocation alphabet, positional domains and deployment dates. This selector covers the four-digit series only. The seven-character specimen is evidence for the separate series, with no implied invalidity for its intended service. [PHLPost release](https://phlpost.gov.ph/cpt-press-releases/phlpost-continues-to-send-and-receive-mails-in-192-countries-worldwide/) · [Annual report, p. 36](https://phlpost.gov.ph/wp-content/uploads/2025/08/FINAL-revised-Annual-Report-CY-2024_compressed.pdf) · [Bidding documents, automated sorting](https://phlpost.gov.ph/wp-content/uploads/2025/05/Bidding-Docs-Flat-Sorting-Machine-2025.pdf)

<a id="ph-passport-provenance"></a>

## Philippine ordinary ePassport numbers

`ph.passport` · `Stdnum\PH\Passport`

Two uppercase ASCII letters and seven digits in the historical ePassport envelope, or a letter, seven digits and a letter in the 2016 model.

**Generation.** Fixed P, seven ordered decimal draws, fixed A.

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `ph.passport` accepts two nine-byte
ASCII representations, `[A-Z]{2}[0-9]{7}` and `[A-Z][0-9]{7}[A-Z]`.
The first describes the historical biometric booklet. The second describes the
August 2016 model. Leading zeros remain significant. Parsing consumes the
complete bare value and performs no case folding or OCR correction.
**LEXICAL_ONLY** generation uses the second representation with fixed `P` and
`A` surrounding seven independent decimal draws.

**Evidence and generation boundaries.**

- The DFA's implementing rules, signed 10 June 2024, distinguish regular,
  official, diplomatic and emergency travel documents in §45.1. Section
  46.1(5) names the visual field “Pasaporte blg. / Passport No.” and requires
  it to identify the DFA-issued document. Subsections (3) and (4) separately
  identify the document type and issuing-state code. Section 45 assigns
  technical specifications to individual editions or series. The PSA's 2025
  statistical definition also identifies a printed alphanumeric field without
  prescribing width or series. [DFA rules, Official Gazette 121(4), 801](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/2/99268),
  [PSA Passport Number](https://psa.gov.ph/issip/concepts-and-definitions/node/1684078662).
- The Canadian Immigration and Refugee Board's 8 April 2013 response identifies
  the early Philippine biometric passport. Its Keesing document examination
  says the page-two numbering “consists of 7 digits preceded by 2 letters”
  and describes the same number repeated on the perforated pages and rear
  cover. IRB and Keesing count as one lineage here. German examiners describe
  separate UV variants of the 44-page ordinary 02001 model and give the
  fluorescent range EA0000000–EB1267350. This independently supports the
  uppercase historical structure and leading zeros. That interval classifies
  a security feature and supplies no national allocation boundary. PRADO
  dates 02001 approximately to 2010. Its ordinary 03001 model is dated
  2 December 2010, the day the Philippine Embassy in Madrid started processing
  local ePassport applications. Its public textual description supplies no
  separate position specification. The evidence supports an early ePassport
  envelope, with incomplete version-by-version and local rollout coverage.
  [IRB PHL104271.E](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=454508),
  [PRADO 02001](https://www.consilium.europa.eu/prado/en/PHL-AO-02001/index.html),
  [PRADO 03001](https://www.consilium.europa.eu/prado/en/PHL-AO-03001/index.html),
  [Philippine Embassy, Madrid](https://www.philembassymadrid.com/new-electronic-passport-epassport).
- Belgian document examiners identify ordinary 04001 and give its biodata
  numbering position as “top right-hand corner” with “Composition: ANNNNNNNA”.
  First issue was in August 2016, exact day unknown. The DFA's 2016 image,
  attributed to its Berne embassy and explicitly marked SPECIMEN, labels this
  position “Pasaporte blg./ Passport no.” and shows `P0000000A`. This connects
  the technical composition to the actual field, including its zero-padded
  body. The Danish National ID Centre names a Philippine P series in its
  16 December 2024 catalogue. Its restricted guide was not consulted.
  [PRADO 04001](https://www.consilium.europa.eu/prado/en/PHL-AO-04001/index.html),
  [DFA specimen and source attribution](https://commons.wikimedia.org/wiki/File:Philippine_passport_(2016_edition)_data_page.jpg),
  [Danish NIDC](https://nidc.dk/en/Notes-oo-guides/Search-by-country/Landeside/Country-specific-Document-Guides?name=The+Philippines).
- The March 2026 DFA announcement identifies the change from P to PP as a
  *secondary document type indicator* for regular ePassports, effective
  1 March. This concerns the type field and does not establish a new
  passport-number prefix, a change in suffix or continuing production of
  every earlier series. The DFA announcement URL returned HTTP 403 during
  direct retrieval. Its title and the ICAO document-code table identify the
  affected field. [DFA announcement](https://dfa.gov.ph/dfa-news/dfa-releasesupdate/37821-philippines-adopts-harmonized-secondary-document-type-indicator-pp-on-regular-epassports-effective-01-march-2026),
  [ICAO Doc 9303 Part 4 §4.4](https://www.icao.int/sites/default/files/publications/DocSeries/9303_p4_cons_en.pdf).

**Rule grades, generation and costs.**

- **Earlier two letters and seven decimals.** CORROBORATED historical representation. The two positions accept uppercase ASCII letters irrespective of allocation. EA/EB identify witnessed series, without an exhaustive prefix rule.

- **2016 letter, seven decimals, letter.** SOURCED positions for 04001, CORROBORATED uppercase ASCII alphabets. The COUNCIL composition and DFA specimen independently agree. No allocation list supports rejecting the other letter combinations.

- **Fixed P and A for synthetic generation.** CORROBORATED illustrative subset. In addition to the DFA specimen and positional rule, the Australian Department of Home Affairs' 2020 crew-visa guide p. 13 labels the fictional Member Crew's Philippine “Passport number” `P1234567A` and distinguishes the national ID field. The seven decimal draws vary only the body. [Home Affairs guide, Shipping Australia copy](https://www.shippingaustralia.com.au/wp-content/uploads/2020/10/20200928-Visitor-transit-visa-application-MCV-holders.pdf).

- **Additional historical forms and classes, assigned series ranges, dates for all generation changes.** UNSOURCED as exhaustive rules. The [Purview detector](https://learn.microsoft.com/en-us/purview/sit-defn-philippines-passport-number) also lists one/two-letter forms with six digits. This detector supplies no issuing model or national construction rule for them.

- **Embedded national checksum, MRZ check digit, application reference or PhilSys number.** No qualifying passport-number rule. The application, chip and identity-system fields have their own meanings. An adjacent TD3 digit stays outside the national value.

Direct PRADO retrieval returned HTTP 403. The publicly indexed textual
descriptions were inspected.

An unallocated series, a nonordinary passport or an unrelated identifier
can match. Older manual/MRP and future editions can fall outside both shapes.
There is no issued-population oracle or personal-holder corpus for testing
those costs. Offline parsing and generation establish no issuance, assignment,
nonassignment, authenticity, uniqueness, holder identity, status, expiry or
travel eligibility.

<a id="ph-pcn-provenance"></a>

## Philippine PhilSys Card Number

`ph.pcn` · `Stdnum\PH\Pcn`

**PASS for the card-token format, with a lexical Faker.** The Philippine Statistics Authority (PSA) describes the PCN as “a 16-digit PhilSys Card Number (PCN)” on the card face and a derivative of the permanent PSN. PhilSys uses replaceable tokens to reduce disclosure of the underlying identifier. A PhilSys transaction reference identifies registration activity, while the Digital ID Number and Alyas PSN have separate roles. The API handles the card token alone. [PSA and BSP, 25 June 2021](https://psa.gov.ph/content/psa-bsp-promote-philid-card-security-and-verification-features), [PSA, system-integrator specification §6.2.2](https://procurement.psa.gov.ph/sites/default/files/002%20Vol2%20SI%20BID%20DOCS_1.pdf), [PSA digital National ID advisory, 2024](https://philsys.gov.ph/wp-content/uploads/2024/06/Public-Advisory-on-the-acceptance-of-digital-National-ID.pdf)

- **Width, alphabet and presentation.** **SOURCED.** The PSA authentication advisory calls the PCN “A randomly generated 16-digit unique number printed on the face of the PhilID.” The Department of Agriculture’s collection order labels the card field and illustrates it on the fictional Juan Dela Cruz card as four groups of four digits with hyphens. The digital National ID advisory illustrates the same PCN in compact form. Both spellings yield sixteen ASCII digits with every zero preserved. Other separators and partial groupings fail. [PSA advisory in BSP memorandum M-2021-057][source-1], [DA Memorandum Order 50, 2023, p. 1](https://www.da.gov.ph/wp-content/uploads/2023/07/mo50_s2023.pdf), [PSA digital advisory, image 3](https://philsys.gov.ph/wp-content/uploads/2024/06/Public-Advisory-on-the-acceptance-of-digital-National-ID.pdf).

- **Issuance history and controls.** **SOURCED** for the 2021 physical, subsequent ePhilID and 2024 digital evidence. PSA's specification allows deactivation after loss or replacement. **UNSOURCED** for a public control equation, fixed prefix or local test distinguishing a PCN from other same-width tokens. The PhilID QR signature covers credential data and supplies no PCN check digit. A mistyped, unissued or deactivated PCN can pass. [PSA technical requirements §6.4.2.4.1](https://procurement.psa.gov.ph/sites/default/files/002%20Vol2%20SI%20BID%20DOCS_3.pdf), [PSA authentication advisory][source-1].

- **Generation.** **SOURCED** for random sixteen-digit representation. The local Faker draws four decimal groups in order from 0–9999 and pads each to four positions. It produces synthetic PCN-shaped text directly. Generation takes no PSN as input, constructs only a card-shaped token, and offers no uniqueness or nonassignment guarantee. The publicly illustrated card supplies the independent display anchor. [PSA authentication advisory, PCN attribute][source-1].

No personal lookup or verification was performed. A PCN is personal data even though it is intended for transactions. String conversion and JSON return canonical text. Select the masked format for display. Local parsing cannot establish the holder, a relationship to any PSN, card authenticity, assignment or status. No historical profile earlier than the PhilSys card-token series is claimed.

<a id="ph-tin-provenance"></a>

## Philippine Taxpayer Identification Number proper

`ph.tin` · `Stdnum\PH\Tin`

The nine-digit BIR TIN, compact or in three groups. Branch codes are separate.

**PARTIAL, format-only.** The Bureau of Internal Revenue (BIR) assigns this system-generated taxpayer reference to registered natural and juridical persons. Revenue Regulations 7-2012 §3(3) expressly says “the first 9 digits is the TIN proper”. `ph.tin` has Tax, Person and Company facets. [BIR RR 7-2012, §3(3)](https://bir-cdn.bir.gov.ph/BIR/pdf/63012RR%207-2012.pdf).

**SOURCED for the body and its grouping.** Accept exactly nine ASCII digits or three hyphen-separated groups of three. Preserve every digit, including leading zeros, in the canonical nine-digit string. The BIR's m-payment illustration supplies a nine-digit TIN and separate branch field. The invoicing rules print the TIN in three groups before a separate branch code. [BIR RMO 20-2005, mobile payment example](https://bir-cdn.bir.gov.ph/BIR/pdf/22145RMO%2020-2005.pdf), [BIR RR 7-2024, §3(B)(1)](https://bir-cdn.bir.gov.ph/BIR/pdf/RR%20No.%207-%202024.pdf).

**SOURCED separate reporting fields.** The 2005 payment specification uses a three-digit branch code. RR 7-2012 describes four digits and permits extension. BIR Form 1601-C and the 2024 invoice example use five. A complete branch record is outside this taxpayer-only contract and must be split at its documented field boundary by the caller. Replacing a physical TIN card leaves the TIN unchanged, per BIR's clarification on the old and new card designs. No card serial, branch identity, QR or authenticity check is performed. [BIR Form 1601-C, return instructions](https://bir-cdn.bir.gov.ph/local/pdf/1601C%20final%20Jan%202018%20with%20DPA.pdf), [BIR circular 58-2023](https://bir-cdn.bir.gov.ph/local/pdf/RMC%20No.%2058-2023.pdf).

**SOURCED historical fields.** In July 1991 BIR adopted the nine-digit TIN to replace the alphanumeric Taxpayer Account Number (TAN) and several reporting identifiers. RMC 58-91 assigned leading zero to corporations and 1–9 to individuals, described the next seven digits as sequential, and stated “the 9th digit will be a check digit”. The issuing register generated the numbers centrally. The circular describes the 1991 design. Subsequent sources confirm the nine-digit body but do not establish that the historical classification holds for every current taxpayer. The TAN is outside this contract. [BIR RMC 58-91](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/10/49690), [BIR RMO 23-91, §II(A) and (I)](https://elibrary.judiciary.gov.ph/thebookshelf/showdocs/10/49676).

**UNSOURCED for the rejecting control equation and a current forward allocation** (`ph-tin-control`). The published circular identifies the check position without specifying its weights or remainder treatment. The Supreme Court E-Library directs readers to the U.P. Law Center for the 1991 order's annexes, including the structural appendix. The later regulations, return and payment example specify presentation. Uniform strings and incorrect final digits can pass. The fixtures use the official payment illustration and synthetic substitutions. No taxpayer or branch was queried. String conversion and JSON return canonical text. Select the masked format for display. Republic Act 10173 §§3(l), 13 addresses processing of government-issued information peculiar to an individual. [Philippine Data Privacy Act](https://lawphil.net/statutes/repacts/ra2012/ra_10173_2012.html).

**Native generation.**

1991 BIR corporate TIN proper with prefix 0, seven sequence positions and an opaque check. After 0 draw 0–9999999 padded to seven places, then 0–9. The historical corporate subset excludes branch codes and personal TIN data. It carries no current taxpayer-class or check-digit assurance. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.bsp.gov.ph/Regulations/Issuances/2021/M-2021-057.pdf
