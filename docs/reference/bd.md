# Bangladesh

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Bangladesh ordinary passport numbers](#bd-passport-qualification)
- [Bangladeshi National Identity Card number](#bd-nid-provenance)
- [Bangladeshi postcode](#bd-postcode-provenance)

<a id="bd-passport-qualification"></a>

## Bangladesh ordinary passport numbers

**BLOCKED, 24 November 2026.** The issuing authority distinguishes handwritten,
machine-readable and electronic passports. The acquired sources do not
establish the positions or alphabets of the assigned number for any one of
these ordinary generations. No validator, provenance constant or Faker is registered.

- **Earlier books and ordinary MRPs.** PRADO lists a handwritten 1996 model and ordinary models dated 2010 and 2013. The 2013 entry says the exact date is unknown. Canada's Immigration and Refugee Board compares their identity pages, laminates and watermarks using PRADO and EdisonTD, including the same 2010 specimen. These records identify models and security features. They do not describe the complete passport-number composition. [Ordinary register](https://www.consilium.europa.eu/prado/en/prado-documents/bgd/a/o/docs-per-type.html), [2010](https://www.consilium.europa.eu/prado/en/BGD-AO-02001/index.html), [2013](https://www.consilium.europa.eu/prado/en/BGD-AO-03001/index.html), [IRB BGD202460.E, §2](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=459131).

- **ePassport.** PRADO dates ordinary model 04001 to 24 November 2019. The Department of Immigration and Passports (DIP) dates the introduction in Bangladesh to 22 January 2020. The IRB observes the November 2019 date on the exhibited document. The model date and public introduction describe different events. Current embassy enrolment guidance requires NID or birth registration and distinguishes those numbers from the previous passport. [PRADO 04001](https://www.consilium.europa.eu/prado/en/BGD-AO-04001/index.html), [DIP country signing authority](https://www.epassport.gov.bd/landing/csca), [Bangladesh Embassy, Washington](https://washington.mofa.gov.bd/pages/static-pages/6952667635ce18e1c05a94d1).

**Field identity, SOURCED.** The Department's MRP application names
“Previous passport details (if applicable)” and separately asks for the type
“Ordinary”, “Official”, or “Diplomatic”. The ePassport application labels
“Previous Passport No. (if any)”, “National ID No.” and “Birth Registration No.”
separately. The application or enrolment reference identifies a transaction.
The procurement notice specifies blank booklets and personalisation laminates,
without a position-by-position rule for the printed passport number.
[DIP MRP form](https://immi.specialbranch.gov.bd/docs/MRP_Application.pdf),
[ePassport form](https://www.epassport.gov.bd/api/v1/registrations/download-offline-form),
[DIP booklet procurement](https://www.bppa.gov.bd/advertisement-goods/details-82978.html).

**Input limits, SOURCED for the receiving control only.** The inspected official
portal lets applicants select MRP, EPP or handwritten. Its shared
`previousPassportNumber` field configures 5–9 characters and applies an ASCII
letter/digit validator to trimmed input. There is no generation-specific
digit count or prefix in this control. The foreign-passport field is separate.
[Registration form](https://epassport.gov.bd/68.b6e5f820794cc1bd.js),
[shared validator](https://epassport.gov.bd/main.f6e273644a53f1aa.js).

**Assigned width, series and generation, UNSOURCED.** Neither a two-letter
seven-digit rule for MRPs nor a one-letter eight-digit rule for electronic
books follows from these documents. An MRZ check digit, the P document type,
a security serial and PRADO's document version each have a separate purpose.
A single rule would risk rejecting genuine series, while accepting the
portal's entire alphanumeric input domain would include unrelated references
and both nonordinary classes. Leading-zero rules, checksums and constructive
Faker domains remain unqualified. Reopen on generation-specific issuer or
document-examiner evidence naming the visual passport-number field and its
exact positions. No personal issued-population check was available.

**Open questions**

**SOURCE_BLOCKED.** The UK Home Office traces 2010 MRPs and the 2020 electronic rollout to its sources. It also notes continued MRP issue at some missions, so a 2020 date alone cannot assign a family. The DIP renewal control covers both families and handwritten books. [Home Office §2.2](https://www.gov.uk/government/publications/bangladesh-country-policy-and-information-notes/country-information-note-documentation-bangladesh-november-2024-accessible)

stdnum-js 1.16.0 accepts the complete cleaned field matching `(?:[A-Z]{2}[0-9]{7}|[A-Z][0-9]{8})`. The module cites the UK note, the DIP portal, OFAC and Wikipedia. Its tests admit two letters/seven digits and one letter/eight digits, without a specimen-to-edition link. The unchanged specs in 1.16.0 and 1.17.5 contain 4 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/bd/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/bd/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** A DIP or document-examiner positional specification for either ordinary family. Validation and native generation remain blocked.

<a id="bd-nid-provenance"></a>

## Bangladeshi National Identity Card number

**Related fields.** [Defence Finance](../guide/asia-and-africa.md#historical-records) specifies a four-digit birth year before the thirteen laminated-card digits. Supply the year independently to `toNid17()`. The reverse loses it. Neither operation applies to ten-digit smart cards.

`bd.nid` · `Stdnum\BD\Nid`

**Encoded fields.** [Uddin, NDC Journal, pp. 44–45, figure 1](https://ndcjournal.ndc.gov.bd/ndcj/index.php/ndcj/article/download/226/203) describes the laminated layouts. The article identifies the “13 Digit NID number”, gives “RMO (Rural, municipality or others)” and assigns two positions each to “Thana / Upazila” and “Ward / Union”. The [Citizen Core Data Structure guideline, §3.1 p. 15](https://file-mymensingh.portal.gov.bd/files/www.sherpur.gov.bd/files/206286f4_1e85_11e7_8f57_286ed488c766/CCDS-Guideline-cabinet.pdf#page=15) places these fields at N5–N11 in the year-prefixed Citizen_NID. Its length rule conflicts with the diagram, and the sources differ on the remaining six positions. Treat the positions and widths of these four codes as CORROBORATED and the expansion of RMO as the article’s terminology only. `districtCode(): ?string`, `rmoCode(): ?string`, `thanaOrUpazilaCode(): ?string` and `wardOrUnionCode(): ?string` read the codes in order, preserving widths of two, one, two and two digits. They cannot establish an address or birthplace. On the ten-digit smart layout all four return `null` and only `checkDigit(): ?string` is available. It reads the supplied last digit without verifying it and returns `null` for laminated layouts.

`birthYearDigits(): ?string` returns the four leading digits only on the seventeen-digit layout, otherwise `null`. The [Defence Finance registration instructions](https://www.ccdfpfm.gov.bd/) also specify “Before your 13 digits NID please use year of birth to convert it to 17 digits.” The year can be implausible, including `0000`. It supplies neither a complete date nor a reliable age.

Ten, thirteen or seventeen compact decimal digits, retaining their original width.

**PARTIAL, FORMAT_ONLY.** `bd.nid` covers the Election Commission's national identity number for citizens across three card generations. The Commission's 2014 registration rules prescribe Form 2, a “National ID Card” with its own “NID No.” field. Other forms separately request a birth registration number and voter number. The Commission's FAQ also lists a TIN separately. Classify NID as Person. [Bangladesh Gazette, 23 July 2014, Form 2, p. 16536](https://www.dpp.gov.bd/upload_file/gazettes/11294_53886.pdf), [Election Commission, NID FAQ](https://services.nidw.gov.bd/nid-pub/faq?locale=en)

- **Laminated-card generations.** **SOURCED.** The Election Commission FAQ asks “জাতীয় পরিচয়পত্র নম্বর ১৩ আবার কারো ১৭ কেন?” (why some NID numbers have 13 digits and others 17). Its historical explanation places 17-digit printings/reprintings after 2008. The former NID Wing director's account identifies the initial 2008 13-digit series with district, administrative and serial components, and a later 17-digit series incorporating the birth year. Accept each as supplied. Neither the birth year nor newer equivalent can generally be recovered from a 13-digit input. [Commission FAQ, general information, question 8](https://services.nidw.gov.bd/nid-pub/faq?locale=en), [S. M. Saleh Uddin, NDC Journal, pp. 44–45 and author biography](https://ndcjournal.ndc.gov.bd/ndcj/index.php/ndcj/article/download/226/203).

- **Smart-card generation.** **SOURCED** for ten digits. Narayanganj election office's 2021 smart-card instructions accept a “10/17 digit NID number”. HM Passport Office's specimen knowledge base dates the ten-digit smart generation to October 2016. The NID Wing director who chaired the studies describes nine random positions followed by a control digit. These sources supply no arithmetic sufficient to reproduce it. The three widths describe different issued representations. Preserve the supplied width when parsing. Use `toNid13Candidate()` only for a 17-digit number on the year-prefixed laminated-card route. The ten-digit smart-card number cannot supply either laminated form. [Commission distribution instructions, last page](https://file-dhaka.portal.gov.bd/uploads/32b185d4-9974-4deb-976a-5601739f0c3d/624/2b5/e2f/6242b5e2f08bf228169442.pdf), [HM Passport Office, Bangladesh, Identity documents](https://www.gov.uk/government/publications/bangladesh-knowledge-base-profile/bangladesh-knowledge-base-profile), [NDC Journal, pp. 44–45](https://ndcjournal.ndc.gov.bd/ndcj/index.php/ndcj/article/download/226/203).

- **Compact intake and residuals.** **SOURCED** for this compact decimal input. Keep every position. **UNSOURCED** for smart-digit arithmetic, universal prefix and repeated-digit exclusions or version-specific date and allocation tables (`bd-nid-components`). The FAQ, registration rules, distribution instructions and director's account do not qualify those rejecting rules. The parser accepts lexical placeholders, incorrect check digits, implausible legacy year prefixes and unallocated areas.

The synthetic corpus covers each width separately, leading zeros, modified terminal digits, intervening widths, non-ASCII characters and delimiters. The compact ASCII contract excludes other scripts and printed grouping. Document validity, birth date, assignment, equivalence among generations and the holder's identity require separate evidence. No national personal-number register was queried. Issued examples and allocation across administrative changes remain an open reality risk. No reserved test range or reproducible smart control was established. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Ten-digit Bangladesh smart-card NID with nine variable positions and one opaque terminal control. Draw 0–999999999 padded to nine places and a last digit 0–9. The library’s deterministic draws neither reproduce the issuer’s random assignments nor calculate the terminal control. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="bd-postcode-provenance"></a>

## Bangladeshi postcode

`bd.postcode` · `Stdnum\BD\Postcode`

The UPU identifies Bangladesh’s “Postcode” as “4 digits to the right of the locality name, separated from the latter by a dash”. It gives 1340 and 4000. The Directorate of Posts’ Dhaka table labels the field “Post Code” and prints 1000 for Dhaka GPO and 1207 for Mohammadpur Housing Estate TSO. **SOURCED** for four contiguous ASCII digits in `bd.postcode`. [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bgdEn.pdf) · [Bangladesh Directorate of Posts, Dhaka postcodes](https://bdpost.gov.bd/pages/static-pages/6922dc7d933eb65569e10a5f)

**Contract and limits.** The address-line dash belongs between locality and code. The lexical value and its separated presentation both preserve the four digits including any initial zeros. There is no office, thana or period-specific allocation check. The lexical Faker pads one draw from 0–9999; its values can coincide with assignments.
