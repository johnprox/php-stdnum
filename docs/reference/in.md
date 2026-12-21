# India

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [India passport numbers: bounded historical lexical representation](#in-passport-provenance)
- [Indian Aadhaar number](#in-aadhaar-provenance)
- [Indian Aadhaar Virtual Identity number](#in-vid-non-storage)
- [Indian Corporate Identity Number (CIN)](#in-cin-provenance)
- [Indian Director Identification Number](#in-din-provenance)
- [Indian Elector Photo Identity Card number](#in-epic-provenance)
- [Indian Financial System Code](#in-ifsc-provenance)
- [Indian GSTIN structural envelope and separate UIN contexts](#in-gstin-provenance)
- [Indian Limited Liability Partnership Identification Number](#in-llpin-provenance)
- [Indian Permanent Account Number structure](#in-pan-provenance)
- [Indian Postal Index Number](#in-pin-provenance)
- [Indian Tax Deduction and Collection Account Number](#in-tan-provenance)
- [Indian Udyam Registration Number](#in-udyam-provenance)

<a id="in-passport-provenance"></a>

## India passport numbers: bounded historical lexical representation

`in.passport` · `Stdnum\IN\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**:
`in.passport` / `Stdnum\IN\Passport` accepts exactly `[A-Z][0-9]{7}`.
The eight-character uppercase ASCII representation preserves every zero.
This is a **CORROBORATED historical lexical envelope**, supported by two
independent Indian government receiving specifications. It is not an acquired
universal passport-production rule or complete current ePassport contract.
Input is bare and exact; no trimming, case conversion, separator removal,
Unicode folding or OCR correction is performed.

The independently qualified **LEXICAL_ONLY** Faker fixes the illustrated `A`
prefix and constructs seven decimal digits. Its scope is the documented
historical receiving representation, not assigned, current or unallocated
passport numbers. No document-class or series-allocation claim follows.

The newer two-letter/six-digit ePassport family remains **BLOCKED** for code.
Reports describing it were investigated, but no competent exact formation
specification, full alphabet or generation-allocation rule was obtained.

**Sources, identity and applicability.**

No application, personal lookup,
document upload or holder dataset was used.

1. **Named passport-number receiving field — CORROBORATED.** The official
   [Embassy of India, Yerevan registration form](https://eoiyerevan.gov.in/registration-indian-nationals.php)
   labels the field **“Passport number”** and states **“One letter followed by
   7 digits, for example A1234567”**. The actual acquired HTML sets
   `pattern="[a-zA-Z]{1}[0-9]{7}"` and `maxlength="8"`. This distinguishes
   passport number from the separate place-of-issue and contact fields.
   The illustrative value is not a real holder record. The receiving form
   permits lowercase Latin input; it does not prove lowercase is printed on
   a passport or require this library to normalize input. This is an Indian
   diplomatic mission's receiving contract, not its complete issuance grammar.

2. **Independent uppercase receiving representation — CORROBORATED.** The
   government's [BRIC BioE3 D.E.S.I.G.N. challenge](https://www.bric.nic.in/bioe3challenge/index.php)
   explicitly labels **“Indian Passport (for NRI)”**, **“Passport Number”** and
   **“Format: 1 letter followed by 7 digits (e.g., P1234567)”**. Its acquired
   HTML and validation function use `[A-Z]{1}[0-9]{7}` with maximum width eight.
   This independently establishes the uppercase ASCII receiving representation
   and retains zeros in every numeric position. BRIC is a biotechnology
   organization, not the passport issuer. Its form and its own JavaScript
   count as one lineage; they are not two independent witnesses. The Yerevan
   and BRIC government forms are independent publications, with no identified
   common library ancestry. Their agreement does not prove complete allocation.

3. **Ordinary international-document identity — SOURCED context only.**
   [Passports Act 1967, section 4](https://www.indiacode.nic.in/bitstream/123456789/1372/1/196715.pdf)
   lists **“ordinary passport”**, **“Official passport”** and **“diplomatic
   passport”** separately, and distinguishes an emergency certificate and
   certificate of identity as travel documents. These classes do not supply
   number prefixes. [PRADO IND-AO-01001](https://www.consilium.europa.eu/prado/en/IND-AO-01001/index.html)
   explicitly identifies **“O - ordinary document”**, title PASSPORT, and a
   first issue date of 1 June 2000. Its text identifies the historical ordinary
   international booklet; it is not a width, allocation or all-generation rule.
   The PRADO description was read through the web tool, but direct HTML/image
   acquisition returned HTTP 403. No unacquired specimen is claimed as visual
   or population evidence.

4. **Recent ePassport transition — SOURCED context, lexical gap remains.**
   The [Cochin Passport Office RTI description](https://passportindia.gov.in/AppOnlineProject/pdf/RTI_Cochin.pdf)
   records migration to version 2.0 and commencement of ePassport issuance on
   12 May 2025. The acquired [Yerevan GPSP notice](https://eoiyerevan.gov.in/pdf/ppc%2029-08-2025.pdf)
   records its own September 2025 portal migration. Neither supplies an exact
   new passport-number formation rule. Different local rollout dates cannot
   establish a single worldwide numbering cutoff. The old receiving forms
   remain evidence of the qualified lexical representation, not proof that
   every passport currently issued follows them.

October 2025 [Gulf News reporting](https://gulfnews.com/uae/indian-passport-in-uae-hits-historic-moment-with-three-designs-1.500326134)
   describes pre-2021 and 2021 books as one-letter/seven-digit and newer UAE
   ePassports as two-letter/six-digit. It provides a useful research lead,
   not a primary technical qualification. Searches of MEA, Passport Seva,
   Dubai/Abu Dhabi mission material and PRADO did not obtain a sufficient
   exact new-family specification. The text therefore does not source a
   universal `[A-Z]{2}[0-9]{6}` parser or Faker.

The retained Yerevan HTML is 37,360 bytes, SHA-256
`abf2497fff56041c0e1f7ad1bf4b36a8860a62019102dc9e35e75ef16a6a4477`.
The BRIC HTML is 143,404 bytes, SHA-256
`0d8df6d6b8dedc075f959d10c157c4807eb97912aa5d896e859785d3b9c4475f`.
Its HTTPS retrieval required a local certificate-chain workaround; this is an
acquisition limitation, not a document-signature or issuance verification.
The Yerevan notice is 110,925 bytes, SHA-256
`6d8e0536bfff2cfbc8de7e0970ad5701b6fc173e957eb48a664a41c5e4639442`.

**Per-rule decisions, independent vectors and Faker.**

| Candidate rule | Grade and decision | Cost or remaining question |
| --- | --- | --- |
| Historical uppercase ASCII letter + seven decimal digits, eight characters | CORROBORATED; enforced as `in-passport-historical-lexical-envelope` | Two named official receiving grammars; no complete issuer formation specification |
| Leading and trailing decimal zero are preserved | CORROBORATED; the same receiving patterns allow `0` in every decimal position | No acquired positive-number or last-digit exclusion is imposed |
| Restrict prefixes, e.g. exclude Q/X/Z, or require nonzero first/last numeric character | UNSOURCED; not enforced | Popular regex descriptions do not establish issuer allocation; the broader parser accepts unallocated shapes |
| Two uppercase letters + six decimal digits for every ePassport | UNSOURCED as an issuer formation rule; blocked | Current alphabet, allocations and worldwide generation applicability still need competent source evidence |
| National checksum, office/sex/class meaning or date inferred from digits | UNSOURCED; not enforced | No such formation or semantic rule was obtained |

The two receiving sources do not establish exact first/last issue dates for
the historical representation. PRADO's model date is not assigned as a number
grammar cutoff. Earlier handwritten books, all diplomatic/official/emergency
families and the complete recent ePassport generation remain outside qualified
scope. A same-shape value can parse without proving its generation or class.

The independent Faker definition fixes `A`, then makes seven local portable
PRNG decimal draws. Seed 42 is **A6486152**. Its 10,000,000 possibilities are
a lexical subset of the 260,000,000 accepted strings; neither domain is a
registry of issued or unassigned documents. An explicit seed preserves global
MT state, a null seed follows the established single global seed draw, and
the optional clock is ignored.

**Residual exposure, reality test and disclosure.**

**UNSOURCED residual (`in-passport-allocation-history`):** complete allocations,
excluded prefixes, earlier handwritten history, class-specific series, exact
generation start/end dates and current ePassport formation remain unqualified.
This is a bounded unsuccessful acquisition/search, not a claim that no further
rules were published. The accepting cost includes unallocated prefixes,
all-zero bodies and other classes that overlap the lexical shape. The rejecting
cost includes genuine exceptional or different-generation numbers, especially
the reported two-letter/six-digit family. Current India-wide coverage and
zero-false-negative behavior are not claimed.

No personal issued-population existence oracle or reality test was obtained;
the missing reality test is an explicit open risk for the rejecting rules.
Official receiving examples establish field identity and bounded representation,
not population completeness. Parsing and generation establish no issuance,
authenticity, ownership, holder identity, assignment, nonassignment, uniqueness,
status, expiry or travel eligibility. The adjacent ICAO MRZ check digit is
separate and is never appended, removed or imported as a national checksum.

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. TD3 continues to parse complete MRZ lines independently.

<a id="in-aadhaar-provenance"></a>

## Indian Aadhaar number

`in.aadhaar` · `Stdnum\IN\Aadhaar`

PASS for the offline structural contract `in.aadhaar` / `Stdnum\IN\Aadhaar`, a
personal identification number issued by the Unique Identification Authority of
India (UIDAI). Canonical text has twelve ASCII digits. Position one is 2–9 and
position twelve is the Verhoeff check on the preceding eleven digits. Zeros in
the body and control are significant. Detection credits only the checksum.

- **Identity, width and class.** **SOURCED.** The [Aadhaar Act, sections 3(3)–(4) and 4](https://uidai.gov.in/en/aadhaar-act) calls it “The Aadhaar number issued to an individual” and “a twelve-digit identification number”. The UIDAI issues it to individuals. The enrolment identifier, alternative 16-digit Virtual ID, PAN and GSTIN are separate fields. The Act also provides for enrolment of eligible nonresidents. No citizenship, residence or holder attribute is inferred.

- **Alphabet and canonical representation.** **SOURCED.** UIDAI's [2010 enrolment instructions, pages 59–60](https://mndc.uidai.gov.in/images/tenders/Corrigendum_to_RFE_for_empanelment_of_EAs.pdf) identify the UID field and say it “shall be written where required in Arabic numerals”, exhibiting 0 through 9. UIDAI's published test records use twelve continuous digits.

- **First digit.** **CORROBORATED** (`in-aadhaar-initial-digit`). The [Tamil Nadu IT Department](https://it.tn.gov.in/en/node/175) names this UIDAI-issued identifier and states “Aadhaar number is a 12 digit unique identification number which never starts with '0' and '1'.” The [UIDAI test UIDs](https://uidai.gov.in/en/data-and-download) are consistent with this range but do not establish either exclusion. A state department is not the national issuer. Seek the operative UIDAI allocation instruction with the same range and its period. A future or historical 0/1 series would be incorrectly rejected.

- **Final check.** **SOURCED.** UIDAI's [2018 Circular 46, paragraph 5(b)](https://www.uidai.gov.in/images/46Circular_for_Implementation_of_Virtual_ID_UID_Token_and_Limited_KYC_0001_compressed.pdf) states “Last digit of the VID is the checksum using Verhoeff algorithm as in Aadhaar number.” Its express comparison and the state department's identification of the final Aadhaar check establish the algorithm and position independently of any Python/JS implementation. Check the complete twelve digits with the existing standard Verhoeff dihedral-group/permutation helper.

- **Input spellings.** The [government metadata standard, field G01.01, version 1.1, 2011](https://docs.apisetu.gov.in/document-central/mdds/Specifications%20of%20Generic%20data%20Elements%20and%20their%20Metadata.html) identifies the UIDAI-owned UID and says “Print and display format should be NNNN-NNNN-NNNN”. This is a documented display convention. The parser also admits three groups of four separated by one ASCII space as a library input tolerance. Both separators must agree. Outer padding, mixed separators, masked text and other alphabets do not represent the supported input syntax.

- **Finite test selection.** **SOURCED**, SOURCE_CONSTRAINED and CONTROL_CONSTRAINED. Under [UIDAI, Testing Data and License Keys](https://uidai.gov.in/en/data-and-download), “Following are the test UIDs and their demographic data.” The page expressly distinguishes these shared test records from an individual's own real number. Only its five published test UID strings, in listed order, form the domain. A single local inclusive 0–4 draw selects one, and `now` is ignored. The [UIDAI reproduction policy](https://uidai.gov.in/en/website-policies) permits accurate attributed reproduction. Only the number is needed for offline tests.

India's [Comptroller and Auditor General, report 25/2016, section 4.4.3](https://www.cag.gov.in/uploads/download_audit_report/2016/Union_Commercial_Compliance_Full_Report_25_2016_English.pdf)
independently applied both leading-digit exclusions when auditing incorrect
Aadhaar entries. The [National Informatics Centre, GuDApps 1.1, section 2.4.2.1][source-1]
identifies the same UIDAI number and depicts the three space-separated groups
of four digits. This supports the library's grouped-space input convention.

The public test samples do not reserve their prefix. The Faker returns repeated
test specimens and never constructs new Aadhaar numbers. No demographic
records accompany them. Neither a checksum match nor a test UID establishes
assignment in production, identity, eligibility, authentication or availability
of a test server. Unallocated checksum-correct bodies can pass. No
issued-population comparison was performed. String conversion and JSON return canonical text. Select the masked format for display.

The 2010 enrolment form and 2011 metadata record document historical
presentation. The twelve-digit width and Verhoeff control have independent
later evidence. An exhaustive history of allocation exclusions and transitions
remains open. No extra rejection follows from visual repetition or a
palindromic number.

<a id="in-vid-non-storage"></a>

## Indian Aadhaar Virtual Identity number

**Implemented outside the scalar Registry.** UIDAI's Virtual Identity number (VID) is a temporary, revocable alternate identifier mapped to an Aadhaar number. The holder can retrieve or replace it through UIDAI. Only one VID is active per Aadhaar at a time. The permanent Aadhaar number, enrolment reference and agency-specific UID token are distinct fields. Authentication API 2.5 distinguishes these even when the XML request carries alternatives in the same attribute. [UIDAI authentication FAQ, Virtual ID](https://uidai.gov.in/en/authentication), [Aadhaar Authentication API 2.5 revision 1, §§2.2 and 3.3.1](https://uidai.gov.in/images/resource/Aadhaar_Authentication_API-2.5_Revision-1_of_January_2022.pdf)

**Machine input and output.**

`Stdnum\IN\Vid::check(#[\SensitiveParameter] string $value): ?GenericInvalidReason` checks the canonical machine field offline. It returns `null` on success. Failure reasons below are in evaluation order.

- **Width.** **SOURCED.** Regulation 2(1)(od) defines the “Virtual Identifier” as an “interchangeable 16-digit random number”. The check accepts exactly 16 bytes, returning `InvalidLength` for any other width, including empty text. [Consolidated regulations](https://www.uidai.gov.in/images/The_Aadhaar_Authentication_and_Offline_Verifications_Regulations_2021-_Clean_copy-30122025.pdf).

- **Alphabet and presentation.** The representation of that decimal field in this API is ASCII `0`–`9`. Any other byte at the correct width gives `InvalidFormat`. UIDAI illustrates a printed VID in four groups below the Aadhaar number. This check takes the uninterrupted machine field. A four-group printed string therefore gives `InvalidLength`. The reviewed authorities prescribe no general trimming, separator removal or Unicode digit conversion. [UIDAI eAadhaar illustration](https://uidai.gov.in/images/New_eAadhaar1.pdf), [Authentication API §2.2](https://uidai.gov.in/images/resource/Aadhaar_Authentication_API-2.5_Revision-1_of_January_2022.pdf).

- **Control.** **SOURCED.** UIDAI Circular 1 of 2018 §5(b) specifies, “Last digit of the VID is the checksum using Verhoeff algorithm as in Aadhaar number.” An incorrect control gives `InvalidChecksum`. [UIDAI implementation circular, §5](https://www.uidai.gov.in/images/46Circular_for_Implementation_of_Virtual_ID_UID_Token_and_Limited_KYC_0001_compressed.pdf).

- **Initial digit and palindromes.** The circular, consolidated regulations, FAQ and authentication specification reviewed in November 2026 give no universal VID prefix range or palindrome exclusion. The checker accepts any initial digit and checksum-valid palindromes. Unpublished allocation practices could make structurally passing strings unissuable. Rejecting either class could exclude a conforming VID. The missing issuer reality test is an open risk.

The structural result establishes neither issuance, active status, revocation status, assignment to a holder nor authentication. The independent synthetic test cases establish arithmetic behavior only. No online holder or issuance check forms part of this operation.

**Non-storage and disclosure.**

Regulation 4A(4) directs, “No entity shall store Virtual ID in its system.” The December 2025 consolidated text retains this clause. UIDAI's current authentication FAQ specifically includes databases and logs. Callers must keep the submitted VID out of persistent request capture, exception reporting, traces, queues, caches, databases and logs, including third-party instrumentation under their control. [Regulation 4A](https://www.uidai.gov.in/images/The_Aadhaar_Authentication_and_Offline_Verifications_Regulations_2021-_Clean_copy-30122025.pdf), [current gazette index](https://uidai.gov.in/en/gazetted-notifications), [UIDAI FAQ](https://uidai.gov.in/en/authentication)

The method accepts a string and keeps it only in call-local variables during validation. It produces no value object, exception for an invalid string, log, cache entry or persisted field. Success and failure results carry no input. Its parameter and the shared Verhoeff probe parameter are sensitive for PHP diagnostic rendering. Passing a value outside the declared string type can produce a PHP type error. PHP engine memory, engine trace objects, caller-managed copies, debug tools and request handling lie outside the library's non-retention boundary. There is no parse, format, serialization, Faker, detection, persistence or framework surface for VID. [Implementation](../../src/IN/Vid.php), [shared Verhoeff probe](../../src/Algorithm/Verhoeff.php), [disclosure boundary](../guide/serialization.md)

**Pinned development comparisons.**

Python 2.2 and JavaScript 1.16.0 both check sixteen digits and Verhoeff after cleaning. Both reject leading 0 and 1 and every palindrome. Their cleaning removes spaces and hyphens and maps selected Unicode characters, and their presentation routines group digits by four. Python also strips surrounding whitespace and offers masking. Both expose the cleaned number on success. This transient API omits cleaning and these additional rejections and returns only a reason or null. No upstream production code or token corpus was incorporated. [Python source and doctests](https://github.com/arthurdejong/python-stdnum/blob/52d316200c347b4f3d2b61a77ce746f3d28a3815/stdnum/in_/vid.py), [JavaScript source](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/in/vid.ts), [JavaScript tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/in/vid.spec.ts)

<a id="in-cin-provenance"></a>

## Indian Corporate Identity Number (CIN)

`in.cin` · `Stdnum\IN\Cin`

Read the six fields in MoSPI §9.3 with `listingCode(): string`, `industryCode(): string`, `registrarCode(): string`, `incorporationYearDigits(): string`, `ownershipCode(): string` and `registrationNumber(): string`. Positions 7–8 give the registration jurisdiction. The [Registrar’s February 2024 Gazette](https://egazette.gov.in/WriteReadData/2024/252181.pdf) includes PN and TZ, so a table of state abbreviations alone cannot interpret this field. The last field is the six-digit ROC serial. Leading zeros, unknown codes and even impossible four-digit years survive. Neither listing nor ownership information establishes current status.

**PARTIAL.** `in.cin` validates the compact 21-character company identifier. Section 7(3) of the Companies Act says the Registrar “shall allot to the company a corporate identity number”. The Registrar includes it on the incorporation certificate. PAN and GSTIN identify tax registrations. LLPIN identifies an LLP, FCRN a foreign company registered in India and the ROC's local registration serial occupies only the last six places of the CIN. Domestic incorporation with foreign ownership can still produce a CIN. [Companies Act 2013, §7](https://www.indiacode.nic.in/bitstream/123456789/2114/5/A2013-18.pdf), [RBI, MCA21 §§VII.41–42](https://www.rbi.org.in/scripts/PublicationReportDetails.aspx?ID=542)

- **Industry selection.** **SOURCED** for the Ministry of Corporate Affairs’ V3 SPICe+ Part A procedure. The ministry required V3 filing for incorporation forms from 23 January 2023. Applicants “Select 5-digit NIC codes” (up to three). When selecting several, they designate a “primary NIC code (i.e. the identifier for CIN number)”. This describes the registration step. It establishes neither current business activity nor the codes used in earlier procedures. The FAQ does not specify field positions or the full CIN layout. [MCA V3 FAQs, questions 1 and 14(e)–(f), pp. 1 and 4](https://www.mca.gov.in/content/dam/mca/pdf/SPICEplus-and-linked-filings-FAQs-V3-20230122.pdf#page=4), [HTML question 11(e)–(f)](https://www.mca.gov.in/content/mca/global/en/help-faq/faqs/company-services/incorporation/spiceplus-linked-filings.html).

- **Listing and layout.** **CORROBORATED.** The six-field interpretation rests on the MoSPI and FIU government manuals. A definition of the full layout from the issuing ministry (MCA) remains unverified. MoSPI calls this the “Corporate Identity Number (CIN)” and describes listing, industry, jurisdiction, incorporation year, ownership and ROC number in order. FIU's reporting manual states “CIN: 21 character Alphanumeric” and gives the letter/digit pattern. Accept L or U, five decimal digits, two uppercase letters, four digits, three uppercase letters and six digits. Use compact ASCII throughout, preserving zeros and permitting neither grouping nor case folding. [MoSPI instructions, §9.3][source-2], [FIU-IND FINGate manual, p. 70](https://fiuindia.gov.in/pdfs/quicklinks/User_Manual_Reports_FINGate_Portal.pdf).

- **Incorporation year.** **CORROBORATED** as four positions. The rollout began for new registrations from 1 November 2000 and subsequently included older companies. A February 2024 Registrar notice contains a 1936 year. The validator accepts all four-digit years, including values that could never represent an incorporation. This reading cannot show whether a particular year survives reassignment of a CIN. No migration-date cutoff applies to the embedded year. [MoSPI, Corporate Sector Statistics, p. 96](https://mospi.gov.in/sites/default/files/committee_reports/finalreportonDatamanagement01082011.pdf), [Registrar, Gazette of India, 17 February 2024](https://egazette.gov.in/WriteReadData/2024/252181.pdf).

- **Class, office and industry allocation.** **SOURCED** examples include GOI, SGC, PLC, PTC, FLC and FTC, the unlimited and guarantee classes ULL, ULT, GAP and GAT, and NPL. The Registrar's Gazette also includes OPC and PLN, and a PN jurisdiction field. **UNSOURCED** for a single exhaustive cross-period table. An allow-list from the survey would reject issued values. Unknown classes, industry codes and office combinations can pass. [MoSPI ownership table][source-2], [Registrar's notices](https://egazette.gov.in/WriteReadData/2024/252181.pdf).

- **Serial.** **SOURCED.** The issuing Department's General Circular 12/2000, implementation step 6, states “This unique six digit sequential number is assigned by the respective RoCs.” MoSPI gives an example with an initial zero. The reproduced circular includes an abbreviated four-digit example alongside the explicit six-digit rule. No issuer record examined here establishes a separate short canonical series. Such a transcription fails this bounded profile. [Department circular, publisher's reproduction](https://www.taxtmi.com/tmi_blog_details?id=265350), [MoSPI instructions][source-2].

For a static reality check, the work-item/CIN pairs in the February 2024 Gazette yielded 860 distinct company numbers. All were accepted with their original spelling. This is a selected population of public company notices. It leaves historical allocation and exceptional representations open.

The structural Faker fixes the Gazette-attested `U01122GJ2022PTC` profile and draws a serial from 134700 through 134799 in one portable draw. The hundred-number interval is a library choice inside the six-digit sequence. Seed 42 gives `U01122GJ2022PTC134760`. Every position belongs to a published field. These rules supply no independent checksum. Generated and accepted text can coincide with a registration, including a former registration. String conversion and JSON return canonical text. Select the masked format for display. Local syntax cannot establish current company or taxpayer status.

<a id="in-din-provenance"></a>

## Indian Director Identification Number

`in.din` · `Stdnum\IN\Din`

Eight decimal positions preserve the complete director identifier including leading zeros.

**Generation.** Generate eight padded digits for the MCA director identification field. A leading zero is significant. The legally issued DIN and individual director appointment require authority records.

**PARTIAL.** Sections 153–155 of the Companies Act 2013 provide for application and allotment of a Director Identification Number by the Central Government and prohibit a second DIN. Rule 2(1)(d) identifies the individual “for the purpose of his identification as a director of a company”. The Person facet describes a natural person's director or designated partner identity. CIN and LLPIN identify legal entities. PAN, GSTIN and an MCA service request number identify different records. [Companies Act 2013, §§153–155](https://www.indiacode.nic.in/bitstream/123456789/2114/5/A2013-18.pdf), [MCA, G.S.R. 259(E), 31 March 2014, issued-example](https://upload.indiacode.nic.in/showfile?actid=AC_CEN_22_29_00008_201318_1517807327856&filename=NCARules_Chapter11.pdf&type=rule)

- **Canonical representation.** **SOURCED.** MoSPI's official-statistics identifier list, item 14, defines DIN as “A unique 8-digit ID issued by Ministry of Corporate Affairs”. The Reserve Bank's reporting layout independently gives the DIN_DIR1 field as numeric width eight. Preserve all eight ASCII digits including leading zeros. Short numeric transcriptions, prefixes, punctuation and whitespace fail. [MoSPI, List of Unique Identifiers for Official Statistics](https://mospi.gov.in/uploads/governance/governance1776938773874_f9b22405-e818-4d94-8ca0-3c9281cc046a_List_of_Unique_Identifiers_for_Official_Statistics2.pdf), [RBI, Master Circular, Annex 1](https://www.rbi.org.in/Scripts/NotificationUser.aspx?Id=9907&Mode=0).

- **Earlier allocations and DPIN.** **SOURCED.** MCA's 2011 amendment included Designated Partner Identification Numbers from 9 July 2011. Rule 2 of the 2014 rules carries forward earlier DINs and includes DPIN issued under section 7 of the LLP Act. The September 2014 amendment to Rule 10 distinguishes the application number from an allotted DIN. This contract covers the documented final representation and makes no inference about the grammar of earlier provisional acknowledgements. [MCA 2011 amendment](https://www.mca.gov.in/Ministry/notification/pdf/GSR_507%28E%29_05july2011.pdf), [MCA September 2014 amendment](https://www.mca.gov.in/Ministry/pdf/NCA_Rules_18092014.pdf).

- **Allocation and control.** **UNSOURCED** for a rejecting prefix, serial range, sentinel or checksum. The named rules, MoSPI glossary and RBI field specification establish none. Every eight-digit string can pass, including repeated digits, inactive or unallocated numbers and typographical errors. Inferring current allocation bounds would reject future or retained allocations. None of these publications designates a test allocation for generating DINs.

The Comptroller and Auditor General’s 2021 MCA21 audit, Annex XVIII, shows twenty separate DINs with leading zeroes in the DIN column. Only the width observation is used here. All public fixtures are synthetic and publish no director record. [CAG Report 16 of 2021, Annex XVIII](https://www.cag.gov.in/uploads/download_audit_report/2021/13_Annexures-061c1b9cd751e70.53281461.pdf) No MCA registration lookup was performed. The missing existence comparison leaves residual false-acceptance and historical false-rejection risk. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate eight padded digits for the MCA director identification field. A leading zero is significant. The legally issued DIN and individual director appointment require authority records. 1 decimal draw, 0–99999999, padded to eight digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="in-epic-provenance"></a>

## Indian Elector Photo Identity Card number

`in.epic` · `Stdnum\IN\Epic`

**Encoded fields.** In the [ECI Manual §14.4.1][source-3] standard layout, `fusnCode(): string` reads the three-letter constituency code in uppercase, `serialNumber(): string` the six running digits and `checkDigit(): string` the final supplied digit. A retained number can outlive constituency changes. The code cannot establish current electoral registration, and the final digit is not arithmetically checked.

Three Latin letters and seven ASCII digits in the standard FUSN series. Letter case normalizes to uppercase. Every serial zero is preserved.

**PARTIAL.** An Electoral Registration Officer issues an Elector Photo Identity Card under issued-example 8 of the Registration of Electors Rules. The number on the card identifies the elector for electoral purposes. The roll part, serial within that part and form acknowledgement have separate fields. Aadhaar, PAN and passport numbers have separate issuers and purposes. [ECI, Manual on Electoral Rolls, March 2023, chapter 14][source-3], [ECI Form 6](https://ceomanipur.nic.in/Documents/Form/Form_6_eng.pdf)

- **Standard EPIC.** **SOURCED.** Section 14.4.1 states “Every EPIC is issued under a unique EPIC Number” and specifies “3 alphabetical codes followed by a seven-digit number.” The letters form the constituency's Functional Unique Serial Number code. Six decimal serial positions and one decimal control follow. The library accepts the contiguous ASCII spelling, folds input letter case to uppercase and preserves all seven digits, including zeros. [ECI Manual, §14.4][source-3].

- **Historical series.** **SOURCED** for the transition. The BLO training module describes 16/17-character pre-2000 numbers and illustrates slash-delimited Gujarat EPICs. Redelimitation in 2008 also led to new FUSN codes. ECI's November 2019 procedure permits state-requested conversion of nonstandard records with replacement cards. The old number ceases to serve in electoral searches after conversion. There is no single conversion date for every individual. The validator covers the standard FUSN series. An earlier issued value can fail. [ECI training module, Serial Number on the EPIC and training case study](https://www.ceodelhi.gov.in/WriteReadData/HandBooks/Training%20Module.pdf), [ECI conversion protocol, 29 November 2019](https://cdnbbsr.s3waas.gov.in/s3cbf8710b43df3f2c1553e649403426df/uploads/2025/05/202505141083620813.pdf).

- **Control and allocation.** **SOURCED** for the control's position. **UNSOURCED** for its arithmetic and for an all-period FUSN allocation table. The ECI manual, the 2008 retention instruction, the ERO handbook and the conversion procedure do not establish the inputs, weights or modulus. Every decimal control and alphabetic prefix passes. This can accept an incorrect check digit or unused constituency code. Python's Luhn implementation provides a comparison only. [ECI Manual, §14.4][source-3], [ERO handbook](https://ceodelhi.gov.in/WriteReadData/HandBooks/ERO_HANDBOOK.pdf).

Synthetic fixtures exercise every terminal digit. No personal roll was queried. Individual issuance, continued enrolment, uniqueness, eligibility to vote and the completeness of historical acceptance cannot be verified offline. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Standard EPIC with illustrative FUSN prefix ABC, six decimal serial positions and one opaque control. After ABC draw 0–999999 padded to six places, then 0–9. The library fixes the example prefix without assigning a constituency and selects the serial and check independently. Earlier EPIC formats and electoral-roll checks are outside the profile. The district’s SMS instructions illustrate ABC in a voter-ID field. [Mahabubnagar District election guidance](https://mahabubnagar.telangana.gov.in/election-related-websites-quick-links/) [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="in-ifsc-provenance"></a>

## Indian Financial System Code

`in.ifsc` · `Stdnum\IN\Ifsc`

**Encoded fields.** `bankCode(): string` returns the four uppercase letters. `branchCode(): string` preserves all six branch characters after the fixed zero. [RBI NEFT FAQ 4](https://www.rbi.org.in/commonperson/English/Scripts/FAQs.aspx?Id=274) defines “Indian Financial System Code (IFSC)” with “first 4 alpha characters representing the bank” and “last 6 characters representing the branch”. These codes do not establish participation or reachability.

Four ASCII letters, 0, and six ASCII alphanumerics. Canonical spelling is uppercase.

**Generation.** All structural combinations with a fixed fifth-position zero.

`in.ifsc` identifies a bank branch in the Indian payment system. RBI's NEFT FAQ names the field “Indian Financial System Code (IFSC)” and distinguishes the beneficiary's IFSC, account type and account number. The payment instructions and membership directories determine whether a particular branch can receive a particular transfer. The selector has one purpose, `Kind::Bank`. [RBI NEFT FAQ, 20 November 2026, questions 3 and 4](https://www.rbi.org.in/commonperson/English/Scripts/FAQs.aspx?Id=274)

- **Eleven positions, first four letters, fifth zero.** **SOURCED.** RBI describes the first four as bank characters and the fifth as zero. India's National Informatics Centre names the field `bank_ifsc`, gives length 11 and specifies “First four alphabets, 5th zero”. The bank prefix and zero remain literal characters. [RBI NEFT FAQ](https://www.rbi.org.in/commonperson/English/Scripts/FAQs.aspx?Id=274) · [NIC, GuDApps, August 2017, §2.4.2.5 and appendix C.7, printed p. 124][source-1].

- **Six alphanumeric branch positions.** **SOURCED.** The same NIC validation row specifies “last six characters alphanumeric”. Its numeric output illustration is one possible branch shape. RBI's 2013 committee illustrates `RBIS0AHPA01`; Bank of Baroda's Udaipur Main branch publishes `BARB0UDAIPU`. The latter's wholly alphabetic suffix would fail a numeric-only parser. Any branch zeros are significant. [RBI committee report, §2.5, 16 January 2013](https://www.rbi.org.in/scripts/PublicationReportDetails.aspx?ID=695) · [Bank of Baroda, Udaipur Main](https://bankofbaroda.bank.in/locate-us/branches/rajasthan/udaipur/udaipur-main/udaipu).

- **Compact spelling.** **SOURCED** for the compact 11-position field in the 2017 NIC profile and the bank's published spelling. The library accepts ASCII lowercase as a case-entry convenience and returns uppercase. Punctuation, spaces and transliteration are outside the input profile. The committee's spaces label the parts of its diagram.

- **Control and history.** The reviewed 2013, 2017 and current RBI/NIC materials account for every position. They establish no further checksum, closed national bank-prefix set or dated alternative grammar. Adding such a rejection risks losing real routing values. The parser accepts unallocated and retired-shaped values. NEFT/RTGS registration, bank existence, service availability, assignment and account ownership require separate evidence.

`fake()` has a **LEXICAL_ONLY** domain. Four independent A–Z draws form the bank field, followed by the fixed zero and six independent draws from 0–9/A–Z. The full syntactic domain follows the NIC field definition. Generated fixtures may collide with assigned IFSCs. No directory or account information is accessed. The institutional routing field has ordinary textual storage, raw default formatting, string and JSON, and an explicit full mask. Context linking a branch to an individual account may carry additional sensitivity.

<a id="in-gstin-provenance"></a>

## Indian GSTIN structural envelope and separate UIN contexts

`in.gstin` · `Stdnum\IN\Gstin`

Two ASCII state digits plus thirteen alphanumeric positions; known UIN/ONP contexts separate.

**Generation.** Ordinary Chhattisgarh spelling 22, one synthetic company PAN, 1Z, then a receiver-derived base-36 control.

- **GSTIN identity and four field widths.** [CBIC CGST Rules consolidated 5 May 2020, Rule 10(1)](https://cbic-gst.gov.in/pdf/05052020-CGST-Rules-2017-Part-A-Rules.pdf): “a Goods and Services Tax Identification Number shall be assigned subject to the following characters”. The registration-certificate provision then specifies state 2, PAN/TAN 10, entity 2 and checksum 1 positions. [CBIC 24 September 2021 consolidation](https://cbic-gst.gov.in/pdf/24092021-CGST-Rules-2017-Part-A-Rules.pdf) repeats this formation. SOURCED identity, widths and Vat/Tax facets. These historical consolidations do not claim to include all 2026 procedural amendments.

- **Present registration context.** [CBIC Notification 05/2026–CentralTax,26 October 2026, official IFSCA copy](https://ifsca.gov.in/CommonDirect/ViewFile?fileName=central_tax_05_gst_27102026_20261104_1153.pdf&id=850da50e42b9c192894a42a7d2ca5719), effective 1 November 2026 except where specified, inserts Rule 14B. Rule 14B(13) applies Rule 10 to these additional registrations. Rule 19 still distinguishes GST registration from UIN. SOURCED current procedural context. This instrument does not provide a new checksum formula or qualify every category's character domain. The direct Gazette URL was indexed but its full download timed out.

- **Ordinary illustrative structure.** [Gujarat Commercial Tax Department, GSTN data migration FAQ, 7 November 2016, question 10](https://commercialtax.gujarat.gov.in/vatwebsite/download/FAQ%20on%20Data%20Migration%20in%20GSTN_ENG_07112016.pdf): “Format of GSTIN”, illustrated by `22AAAAA0000A1Z5`. It describes a two-digit state, PAN field, entity number, defaultZ and check character. SOURCED structural illustration, not an issued registration or a checksum test vector. Its PAN0000 placeholder is not promoted into a standalone valid PAN.

- **Normal, ISD, collector, deductor and nonresident distinctions.** [Daman&Diu Department of VAT/GST, taxpayer/TDS training,2018, slide 78](https://ddvat.gov.in/docs/User_Manuals/GST%20User%20Manual/Taxpayer%20TDS%20%28Department%29-Presentation.pdf) labels the table “Registration: Structure of GSTIN”. The table includes PAN-based normal/ISD/collector branches, PAN-or-TAN deductors, nonresident year/country/serial and other registration identifiers. [CBIC GST Project tax-deductor/collector FAQs](https://cbic-gst.gov.in/pdf/faq-manual/faqs-registration-tax-deductor-tax-collector.pdf), question 2.4, independently distinguishes PAN/TAN deductors and PAN collectors. SOURCED evidence against universal PAN+Z. The historical table is not a complete current rejection whitelist, so its exact suffixes and allocation ranges are not universally imposed.

- **Distinct UIN and ONP forms.** [CBIC GST Project registration FAQs,part 2](https://cbic-gst.gov.in/pdf/faq-manual/faqs-registration-part2.pdf), UIN processing flowMF-15, describes year/country/serial formats `22YYAAA99999UIN` and `22YYIND99999ONP`. Daman&Diu's actual slide 78 separately labels the ONP row's own positions 5–7 as countrycodeCCC, without restricting this structural field toIND. The table is an image: its rendered page was read instead of relying on missing extracted text. SOURCED distinction. The runtime recognizes the documented four numeric + three alphabetic + five numeric + UIN/ONP shape without validating allocation or country-code membership. The FAQ's IND illustration is not promoted into a complete country whitelist. A mere suffix does not establish this separate context. Modern alternative UIN layouts remain unclassified rather than guessed.

- **Search services are separate.** [GSTN Search Taxpayer manual](https://tutorial.gst.gov.in/userguide/taxpayersdashboard/Search_Taxpayer_manual.htm) expressly distinguishes GSTIN/UIN input and registry attributes. SOURCED boundary. Only documentation was read; no taxpayer existence, holder profile, captcha service or registration-status query was performed.

- **Holder context facets.** [GSTN Normal Taxpayer registration manual,21(i)](https://tutorial.gst.gov.in/userguide/registration/Apply_for_Registration_Normal_Taxpayer.htm), current live tutorial, lists proprietorship and public/private/unlimited/foreign company constitutions of business. SOURCED Person and Company class facets. These possibilities establish no actual constitution for an arbitrary structural value.

**Acquired scope and acceptance costs.**

The bounded source search covered the supplied CBIC registration documents,
registration/return FAQs, GSTN taxpayer tutorials, department training material,
current CBIC amendment references, the official e-invoice/state-master endpoints,
GSTN public service/download entry points, and targeted official-domain searches
for checksum, algorithm, Luhn, modulo36, checkDigit and formation code. The GSTN
service/download entry points returned 403; the state-master endpoints timed out
or were unavailable. No competent GSTIN checksum specification or independently
executable official calculation was acquired. The repeated third-party modulo 36
description and Python/JS implementations are comparison leads, not authority.
This reports what was acquired, not that an official formula is unpublished.

**UNSOURCED acceptance residual `in-gstin-formation`:** all 100 two-digit
state-field values and every ASCII alphanumeric value at the remaining 13
positions are accepted except the recognized separate UIN/ONP contexts. Thus
unallocated state/category values, malformed PAN/TAN fields, zero entity fields,
unknown special forms and bad controls can pass. All 36 terminal alternatives
remain accepted; if a body has one prescribed control, the other 35 are extra
false-positive exposure. A complete additional accepted count against the
unacquired formation/allocation rules is unknown. No region-table, embedded-PAN,
component or checksum detection evidence is claimed.

`getNationalIdentifier()` returns positions 3–12 as text. For a known
[registration layout](../guide/asia-and-africa.md#india), use `toPan()` or
`toTan()` to check the embedded field independently. Both require a supported
entity code and a valid target. A D deductor can carry either type. K supports
only the corroborated PAN route here. Other layouts can yield two null results.
Retain the state, entity code and original control for `fromNationalIdentifier()`.
These operations establish no holder identity, actual registration category,
tax status, allocation or uniqueness. Invoice location-code masters cannot
establish a complete historical list of GSTIN allocations.

The official Gujarat illustration is a formation specimen, not evidence of
issuance. The separate `tests/Reality/corpora/in-gstin-issued.json` records one
historical institutional issuance: IIT Delhi's own published
[Government of India/Government of Delhi Form GST REG-06](https://ird.iitd.ac.in/static/media/GST-Registration-Certificate.8f25c17611ef7a33848b.pdf),
dated 21 July 2017, prints `07AAATI0393L1ZI`. The institution's
[vendor-registration information](https://ird.iitd.ac.in/static/media/Information%20for%20Vendor%20Registration.ca7680401aac31d44cd3.pdf)
repeats the same code and expressly identifies IIT Delhi as established by
Parliament under the 1961 Act. Only the institutional code, printed date and
minimal source identity/digests are retained; no people, addresses or annexes.
The reproducible `tests/IN/Gstin/build-issued.py` reads page 1 of these fixed
official documents and requires six applied identity/form/code/date/institution
faults to be rejected before extraction credit. This is SOURCED historical
issuance, not current registration status or independent signature verification.
It does not qualify the outstanding arithmetic/category rules.

Other test values are synthetic structural envelopes authored before
implementation by a different author. No real personal identity is collected.
Missing complete issued-population coverage and unqualified special-form catalogue remain open
issued-example risks; a document or matching illustration does not prove absence of all
false negatives. The UIN routing recognizes only the cited separate shapes,
without claiming exhaustive current UIN coverage.

Tests cover field representation, leading zeros, all alphanumeric alternatives,
state-field width, ordinary/TAN/nonresident envelopes, separate UIN routing,
PAN/GSTIN identity separation, syntax/length ordering, input budgets, masks and
actual safe error traces.  The bounded generation profile below adds no validator rejection.

**Native generation.**

CBIC Rule 10(1) assigns a “Goods and Services Tax Identification Number” with four fields including “one checksum character”. CAG Figure 2.5 illustrates state 22 and ordinary entity 1Z. The audit distinguishes a mismatching embedded PAN from a wrong GST checksum and identifies positions 1–14 as the GST control's input. Generation passes the caller's seed and clock once to the [native company PAN](in.md#in-pan-provenance), retains its ten positions and surrounds them with those fixed state and entity fields. The PAN's own final letter remains opaque. [CBIC Rule 10](https://cbic-gst.gov.in/pdf/05052020-CGST-Rules-2017-Part-A-Rules.pdf) · [CAG Punjab procurement audit, figure 2.5 and note 45](https://cag.gov.in/uploads/download_audit_report/2023/05-Chapter-II-069b7fd863348d9.57910647.pdf)

India Compliance v16.11.1 names its independent receiving rule `validate_gstin_check_digit`. Map digits then uppercase letters to 0–35. From the left, sum the ordinary values at odd positions and twice the value at even positions, subtracting 35 from a doubled value of 36 or more. Append the base-36 character that brings the sum to a multiple of 36. In the generator, the quotient and remainder of each weighted value divided by 36 sum to that same contribution. IIT Delhi's published REG-06 independently satisfies this equation. The library qualifies this calculation for that receiver. The complete issuer equation and exceptional registration classes remain unqualified. The parser keeps its broader contract. The result carries no PAN issuance or GST registration guarantee. [India Compliance v16.11.1 receiving implementation](https://github.com/resilient-tech/india-compliance/blob/68982391ab0e487ba418c1f58359b193680136ec/india_compliance/gst_india/utils/__init__.py) · [IIT Delhi REG-06](https://ird.iitd.ac.in/static/media/GST-Registration-Certificate.8f25c17611ef7a33848b.pdf)

<a id="in-llpin-provenance"></a>

## Indian Limited Liability Partnership Identification Number

`in.llpin` · `Stdnum\IN\Llpin`

**PARTIAL · domestic LLP registration.** source grade(2) of the Limited Liability Partnership Rules names the “Limited Liability Partnership Identification Number (LLPIN)”. The Ministry of Statistics and Programme Implementation identifies the Ministry of Corporate Affairs as the assigning authority in its official-statistics glossary, item 20. LLPIN identifies the registered partnership. MCA's Form 3 FAQ distinguishes the domestic LLP, foreign LLP, incorporated company and designated partner fields. A filing's service request number (SRN), CIN, FLLPIN, personal DIN/DPIN, PAN, TAN and GSTIN each identify a different record. The MCA name search supplies a lookup field only. [LLP Rules, source grade](https://thc.nic.in/Central%20Governmental%20Rules/Limited%20Liability%20Partnership%20Rules%2C2009.pdf), [MoSPI glossary, item 20](https://mospi.gov.in/uploads/governance/governance1776938773874_f9b22405-e818-4d94-8ca0-3c9281cc046a_List_of_Unique_Identifiers_for_Official_Statistics2.pdf), [MCA Form 3 FAQs, questions 6–7](https://www.mca.gov.in/content/dam/mca/pdf/Revised-Filing-Steps-and-FAQs-of-Form-3-LLP-20230607.pdf), [MCA Find LLPIN](https://www.mca.gov.in/content/mca/global/en/mca/fo-llp-services/find-llpin.html)

- **Significant positions.** **SOURCED.** MoSPI names a “unique 7-digit alphanumeric code”. Preserve all seven significant characters including zeros. CBDT's AY 2026–27 JSON schema names the exact field `LLPINissuedByMCA` and permits uppercase letters, digits and hyphens in an eight-character pattern. Its pattern alone cannot establish which positions carry which characters. [CBDT ITR-5 v1.1](https://www.incometax.gov.in/iec/foportal/sites/default/files/2026-08/ITR-5_2026_Main_V1.1.json).

- **Domestic certificate spelling.** **CORROBORATED** (`in-llpin-scope`). RBI's FLAIR user registration manual, entity-details field 3, instructs filers to use the LLPIN on their certificate of incorporation. It specifies “First three fields should be alphabets” and “Next four (Fifth to Eighth) fields should be numeric”, separated by a hyphen at position four. The retained manual is a privately hosted reproduction. RBI identifies the manual by title. MCA's 2009 list contains 559 domestic spellings with these positions, including zero-padded serials. Registrar notices published in 2024 distinguish the same spelling in the LLPIN column from the SRN column. A universal MCA formation instrument spanning every edition remains open. [RBI FLAIR FAQ](https://www.rbi.org.in/scripts/FAQView.aspx?Id=95), [RBI manual reproduction](https://sandeephegde.com/download/RBI_FLA_Registration_User_Manual.pdf), [MCA 2009 registrations](https://www.mca.gov.in/Ministry/pdf/List%20of%20LLPs-2009.pdf), [Gazette of India, 25 May 2024](https://egazette.gov.in/WriteReadData/2024/254340.pdf).

- **Presentation and allocation.** PHP accepts the printed spelling or its compact seven-character equivalent and folds ASCII case. Raw and compact return uppercase significant characters, while separated restores the hyphen. A different separator or a misplaced hyphen fails. A universal prefix allocation, numeric lower bound, test reservation and checksum are **UNSOURCED** in the MCA rules, registry list, CBDT and RBI materials. Any three letters and four digits pass, including unallocated blocks and 0000. An observed highest issued prefix or an arbitrary lower serial bound would exclude other allocations.

The foreign-LLP register and RBI reporting substitutes for entities lacking an allotted number lie outside this domestic certificate profile. The fixture corpus uses synthetic data. No live MCA or taxpayer lookup was performed. Existence and status remain unverified. String conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the value. Authority originals remain private.

The LEXICAL_ONLY Faker draws three A–Z letters and a zero-padded four-digit serial for the domestic certificate spelling. The positional evidence retains its CORROBORATED grade. Drawing letters across the alphabet makes no claim about which blocks MCA has allocated.

<a id="in-pan-provenance"></a>

## Indian Permanent Account Number structure

`in.pan` · `Stdnum\IN\Pan`

Ten ASCII characters, published holder type and serial 0001..9999; final letter opaque.

- **PAN identity and authority.** SOURCED identity and tax facet. This is the issuing department's identifier, not payment-card PAN. [Income Tax Department PAN page](https://www.incometaxindia.gov.in/en/pan), live page headed PAN under the Income-tax Act, 2025. It names the department's Permanent Account Number, distinguishes it from TAN and refers to the Income Tax Rules, 2026.

- **Ten positions and field formation.** SOURCED each enforced field rule. The booklet is explanatory, not a substituted current statute. The representation describes numbers issued under that formation, including existing numbers. [Income Tax Department PAN information booklet](https://www.incometaxindia.gov.in/documents/d/guest/1-permanent-account-number-pan-pdf), marked Finance Act, 2025, pages 1–3: “PAN is a ten-digit unique alphanumeric number issued by the Income Tax Department.” It describes the alphabetic series `AAA..ZZZ`, the ten holder-status letters, the fifth-position initial, the serial `0001..9999` and final alphabetic control.

- **Control limitation.** UNSOURCED acceptance residual `in-pan-control`: all 26 possible final letters are accepted for a valid structural body. Any issuer-specific relation between body and terminal letter is unchecked. If one terminal letter is allocated for a body, the other 25 remain false-positive exposure. This is not a claim that no control rule exists. The same booklet names an alphabetic control but supplies no acquired calculation. Searches of the department's PAN pages, FAQs and formation material did not qualify a public local computation.

- **Existence and status are separate.** SOURCED distinction. Runtime performs no authority request, and no holder identity, active status, eligibility or allocation is inferred. [Income Tax Department Verify Your PAN FAQ](https://www.incometax.gov.in/iec/foportal/help/all-topics/e-filing-services/verify%20your%20pan-faq) describes the authority's PAN verification facility.

- **Presentation and privacy.** Library contract; canonical zeros and ASCII letters remain exact. String storage, input tolerance, safe typed errors, SensitiveParameter and full masking are library policy.

The current PAN landing page was checked specifically because the legal framework
changed to the Income-tax Act, 2025 and Rules, 2026. The formation booklet's 2025
label is retained rather than calling it a 2026 consolidation. No acquired current
authority material required a different representation. Broader historical and
future allocation exceptions are not asserted exhaustively covered.

The source search did not acquire an independently verifiable complete issued
population. No real personal PAN is collected or queried. The tests are synthetic
structural probes constructed independently of the validator. The
missing issuer-control check and missing issued-population reality test remain
explicit open risks under issued-example; source-backed serial and holder-code checks do
not prove absence of all false negatives.

The per-type tests cover every opaque alphabetic position, all holder codes,
serial boundaries, grammar, normalization, input budgets, textual fields,
redacted errors and actual sensitive-argument traces. A committed focused fault
recipe proves applied defects cause assertion failures and exact restoration
returns GREEN. GSTIN is a distinct identity: a PAN does not establish a GST
registration, and a GSTIN substring is not automatically converted into this type.

**Native generation.**

Three uppercase series letters, company class C, synthetic initial A, a four-place nonzero serial and an opaque alphabetic check. Draw three A–Z offsets 0–25. Append CA, draw 1–9999 padded to four places, then a final A–Z offset. The library fixes the company initial and selects the sequence and terminal letter without a checksum or taxpayer identity. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="in-pin-provenance"></a>

## Indian Postal Index Number

`in.pin` · `Stdnum\IN\Pin`

`in.pin` covers the Postal Index Number administered by India Post. Post Office Regulations 2024 §175 calls it a “six-digit postcode”. The National Informatics Centre’s GuDApps Pincode entry gives the validation “All digits; First digit can’t be 0.” The Ministry of Communications identifies eight geographic regions and reserves 9 for Army Postal Service. **SOURCED** for six decimal digits and leading 1–9. The PIN has been in use since 1972. [Post Office Regulations, §175](https://www.indiapost.gov.in/documents/documents/actsandpolicies/PORegulationAct2024.pdf) · [NIC GuDApps, §6 PIN CODE][source-1] · [Ministry of Communications, customized PIN](https://www.pib.gov.in/newsite/PrintRelease.aspx?lang=2&reg=48&relid=99700)

**Spelling and reality.** The UPU prints 110003 for New Delhi. For the Supreme Court the Ministry itself publishes “110 201”. The first three digits identify a sorting district and the last three the delivery office. The parser accepts compact text and one ASCII space at this boundary. The ordinary presentation is compact and the separated option emits three plus three. The ten-character DIGIPIN address coordinate, service labels, post-office names and address matching are separate concerns. [UPU, India](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/indEn.pdf) · [Ministry’s notice of allotment](https://www.pib.gov.in/newsite/PrintRelease.aspx?lang=2&reg=48&relid=99700)

**Generation and limits.** The lexical Faker draws one six-digit value from 100000–999999. The national directory determines current allocation. Neither a regional digit nor the complete PIN demonstrates an office exists or serves a specific address.

<a id="in-tan-provenance"></a>

## Indian Tax Deduction and Collection Account Number

`in.tan` · `Stdnum\IN\Tan`

**Encoded fields.** For the current TAN, `jurisdictionCode(): string` reads the three-letter code, `nameInitial(): string` the following letter, `serialNumber(): string` the five digits including leading zeros, and `controlLetter(): string` the final letter. The [Income Tax Department, Meaning of TAN](https://www.incometaxindia.gov.in/en/tax-deductor) describes the fourth letter as “the initial of the name of the TAN holder”. Letters use canonical uppercase. Reading these fields verifies neither a name nor the control calculation.

Four ASCII letters, serial 00001–99999 and one letter. Case folds to uppercase.

**PARTIAL.** The Income Tax Department assigns TANs to deductors and collectors of tax at source. Its e-Filing guidance says “TAN stands for Tax Deduction and Collection Account Number.” Individuals and organisations can hold one. Separate TANs may identify branches. A PAN, GSTIN, CIN, card payment account or TAN application acknowledgement serves a different purpose. [ITD, Know TAN Details](https://www.incometax.gov.in/iec/foportal/help/all-topics/e-filing-services/know-tan-details), [ITD, Tax Deductor](https://www.incometaxindia.gov.in/en/tax-deductor)

- **Current ten positions.** **SOURCED.** ITD specifies a three-letter jurisdiction code, one holder initial, five decimal serial digits and an alphabetic check digit. Its guide gives “system generated numbers between 00001 to 99999”. Compact ASCII input folds letters to uppercase and retains every serial zero. A zero serial fails with InvalidComponent. The department's 2026 notification illustrates the exact TAN field with MUMN12345A. [Tax Deductor, structure of TAN](https://www.incometaxindia.gov.in/en/tax-deductor), [CPC-TDS Notification 1/2026, §2.1(c)](https://www.incometax.gov.in/iec/foportal/sites/default/files/2026-04/Notification-No-01-CPC-TDS-2026.pdf).

- **Control equation and allocations.** **UNSOURCED.** The department's TAN guide names the terminal control. The guide, FAQ and CPC-TDS filing specification give no forward calculation or complete cross-period jurisdiction table. Any final letter and three-letter jurisdiction pass. Mistyped controls and unused combinations can pass. A TAN's holder initial cannot be verified from the supplied number. [ITD, TAN guidance and examples](https://www.incometaxindia.gov.in/documents/20117/0/23.%2Btan.pdf/e823d8e0-42a2-db25-654c-5b3f5cde2816?download=true&t=1763373852015&version=1.0).

- **Historical coverage.** **SOURCED** for continuity across April 2026. Existing TANs remain valid under the Income-tax Act, 2025. Earlier deductors with old-format TANs could obtain their new TAN from ITD. **UNSOURCED** for the old format's complete grammar. An unconverted historical record outside the described ten-character series can fail. [ITD, income tax forms FAQ, question 3](https://www.incometax.gov.in/iec/foportal/help/all-topics/e-filing-services/income-tax-forms), [ITD, TAN FAQ, question 12](https://www.incometaxindia.gov.in/documents/d/guest/faqs-on-tan).

String conversion and JSON return canonical text. Select the masked format for display. The authority's published illustration and synthetic boundary cases qualify the offline grammar. No taxpayer lookup was performed. Issuance, jurisdictional assignment, holder identity, and completeness against historical records remain unverified.

**Native generation.**

MUM jurisdiction, N holder initial, five-place serial 00001–99999 and a lexical uppercase check. After MUMN draw 1–99999 padded to five places, then draw letter offset 0–25. The library uses the illustrated prefix, without supplying a name or computing the terminal letter. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="in-udyam-provenance"></a>

## Indian Udyam Registration Number

`in.udyam` · `Stdnum\IN\Udyam`

**PARTIAL · standard Udyam portal.** The Ministry of Micro, Small and Medium Enterprises established the permanent enterprise identifier in notification S.O. 2119(E), clause 2(2), as the “Udyam Registration Number”. It covers qualifying enterprises, including proprietorships. The Company facet describes an enterprise registration. Aadhaar, PAN and GSTIN can be supplied during registration, and CIN identifies a company in another register. None is the enterprise's Udyam number. [Gazette of India, 26 June 2020, clauses 2, 6 and 7](https://egazette.gov.in/WriteReadData/2020/220191.pdf)

- **Standard registration.** **SOURCED.** The issuer's verification form labels its field “Udyam Registration Number” and illustrates “UDYAM-XX-00-0000000”. Its instructions specify the two letters, two digits and final seven digits. The verifier displays uppercase and three hyphens. The ministry's 2022 ZED presentation, p. 29, shows two distinct registrations with significant zeros. PHP accepts precisely that grouping or the equivalent uninterrupted sixteen characters, folds ASCII case, and preserves every digit. Compact and explicit raw return the uninterrupted text. Explicit separated format restores the three hyphens. Partial grouping, extra punctuation and whitespace fail. [Ministry verifier](https://www.udyamregistration.gov.in/Udyam_Verify.aspx), [archived ministry form](https://web.archive.org/web/20240521005800/https://udyamregistration.gov.in/Udyam_Verify.aspx), [MSME ZED certificates](https://zed.msme.gov.in/uploads/ZED_Awareness_PPT_21102022.pdf).

- **Legacy UAM and EM Part II.** **SOURCED.** Clause 7 directed existing registrations to register again under Udyam from 1 July 2020. The separate UAM migration field accepts two letters, two digits, one letter and seven digits. Removing the UDYAM literal or rearranging a UAM would merge distinct registrations. Old UAM data is outside this parser. [MSME UAM migration form](https://www.udyamregistration.gov.in/UdyamRegistrationExist.aspx).

- **Assisted registration.** **SOURCED** for a second issuing route. The government identifies SIDBI as the implementing agency for issuing informal microenterprises a URN and an Udyam Assist Certificate. The standard Ministry verifier does not define that route's field. The India portal and SIDBI programme description establish the issuing identity, while an exhaustive assisted positional specification remains **UNSOURCED**. This contract covers the standard portal only. Applying its nineteen-position printed form to Udyam Assist applications can reject valid assisted registrations. [Government of India, Udyam Assist](https://www.india.gov.in/category/infrastructure-industries/subcategory/micro-small-medium-enterprises/details/information-on-udyam-assist-platform), [SIDBI formalisation project](https://www.sidbi.in/en/udyam-assist-platform).

- **Allocation, control and generation.** **UNSOURCED** for universal state, district or serial allocations, an independent checksum, or an issuer-qualified test allocation. The Gazette, entry instructions and certificate illustrations do not establish these constraints. All two-letter codes and all numeric field values may pass. A guessed code list would create a historical or administrative false-rejection risk.

Tests use synthetic inputs and preserve the public spelling and zeros. The two ministry-issued registrations were inspected privately. No enterprise, Aadhaar or taxpayer lookup was performed. Registration, eligibility, uniqueness and ownership remain unverified. String conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the value. Authority originals remain private.

The LEXICAL_ONLY Faker follows the standard portal form above. It draws two A–Z characters, a two-digit field and a seven-digit serial independently, padding both numeric fields and retaining the UDYAM literal. These draws carry no state, district or enterprise allocation claim. UAM and Udyam Assist are outside this domain.

[source-1]: https://cdnbbsr.s3waas.gov.in/s3c92a10324374fac681719d63979d00fe/uploads/2021/09/2021090182.pdf
[source-2]: https://mospi.gov.in/sites/default/files/publication_reports/Instruction.pdf
[source-3]: https://ceotripura.nic.in/sites/default/files/2024-01/MANUAL20ELECTORAL%2520ROLLS.pdf
