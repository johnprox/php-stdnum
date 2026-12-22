# Nigeria

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Nigeria ordinary passport number](#ng-passport-provenance)
- [Nigerian CAC company registration number](#ng-rc-provenance)
- [Nigerian conventional postcode](#ng-postcode-provenance)
- [Nigerian harmonised Tax ID](#ng-tax-id-provenance)
- [Nigerian historical Joint Tax Board TIN](#ng-jtb-tin-provenance)
- [Nigerian National Identification Number](#ng-nin-provenance)

<a id="ng-passport-provenance"></a>

## Nigeria ordinary passport number

`ng.passport` · `Stdnum\NG\Passport`

**PARTIAL / FORMAT_ONLY**, inspected 24 November 2026. The qualified domestic
receiving representation is exactly one uppercase ASCII letter and eight ASCII
decimal digits, `[A-Z][0-9]{8}`. Preserve leading zeros. A bare string cannot
identify its document class, generation or issuing office. The **LEXICAL_ONLY**
Faker uses fixed A and eight independent decimal draws.

**Issuer, field and generation.**

The Nigeria Immigration Service (NIS) distinguishes green ordinary passports
from official and diplomatic classes. Its published standard renewal procedure
requires the passport data page as well as personal identification. The assigned
number identifies a document. The enhanced book also contains a previous
passport field and the applicant's NIN. Application tracking takes a separate
application number. [NIS passport classes](https://immigration.gov.ng/passports/),
[2026 service agreement, pp. 10–11](https://immigration.gov.ng/wp-content/uploads/2026/04/SERVICE-LEVEL-AGREEMENT-2026_.pdf),
[NIS tracking portal](https://track.immigration.gov.ng/).

- **2007 ordinary ePassport.** PRADO calls NGA-AO-02001 an ordinary travel document issued to Nigerian nationals, first issued 27 July 2007. The biodata page contains a passport number and a separate personal number. The older 01001 and 01002 ordinary entries have no first-issue dates. An exhaustive numbering rule for any of these three books remains open. [2007 record](https://www.consilium.europa.eu/prado/en/NGA-AO-02001/index.html), [ordinary register](https://www.consilium.europa.eu/prado/en/prado-documents/nga/a/o/docs-per-type.html).

- **Enhanced ordinary ePassport.** The Nigerian High Commission dates the domestic rollout to January 2019 and announced the London rollout for 23 November 2021. PRADO gives 29 April 2019 for first issue of its particular ordinary model 03001. Its inner-page numbering is a security feature. Both register codes and inner-page numbering are distinct evidence from the biodata field. Canada's IRB identifies present and previous passport numbers and NIN separately in the 2019 sample, and compares the 2007 field layout. Its account of the samples uses PRADO and gives no independent series rule. [High Commission, 18 November 2021](https://www.nigeriahc.org.uk/wp-content/uploads/2023/05/EnhancedE-PassportRollout.pdf), [2019 record](https://www.consilium.europa.eu/prado/en/NGA-AO-03001/index.html), [IRB, 6 May 2022, §2.1](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=458586).

For earlier books, the Nigerian High Commission explained in 2003–04 that
the series below the authorization signature identifies the passport control
office. It located the passport number in the second machine-readable line
alongside other information, without specifying the assigned number's length
or series. [High Commission correspondence recorded by the IRB, 15 September 2004](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=433962).

The 2026 service agreement and current portal establish renewal practice.
Neither maps the nine-character family to an issue-date interval or confirms
a numbering change at the 2019 rollout. Official, diplomatic, emergency,
pilgrim, seaman and ECOWAS regional travel documents remain outside scope.

**Rule evidence and costs.**

- **Width and first position — SOURCED for the domestic form, CORROBORATED for
  the passport representation.** The domestic NIS form instructs, “Enter your
  passport number as it appears on your passport.” The actual control named
  `currentPassportNumber` sets minimum and maximum length to nine, binds
  `PASSPORT_NUMBER_PATTERN` to `^[A-Za-z].*$`, and uppercases input. This
  expressly permits Latin letters in the first position. Its alphanumeric
  control and first-letter pattern alone would also admit letters in the
  remainder. [Domestic portal](https://passport.immigration.gov.ng/),
  [inspected public form implementation](https://passport.immigration.gov.ng/main.c05f64f62a7498ff37e7.js).
- **Eight decimal positions — CORROBORATED.** VerifyNG labels the service
  “International Passport”, names “NIS — Nigeria Immigration Service”, and
  specifies “Letter + 8 digits” with an all-zero suffix example. Bytid describes
  its field as “The passport number: a letter and 8 digits” for its Nigerian
  international passport lookup. These are two independently published
  receiving specifications. Neither is an issuer allocation table. Bytid's
  whitespace handling belongs to its input interface. [VerifyNG](https://kyc.edirect.ng/docs),
  [Bytid](https://www.bytid.com/docs).
- **Shorter numbers — UNSOURCED for national construction.** The overseas
  NIS form uses the same first-letter pattern but permits seven through nine
  total characters on its current passport control. Its error label saying
  seven digits understates what the control accepts. IUX describes eight total
  characters for its own Nigerian passport input. Neither provides a mapping
  from these shorter inputs to ordinary generations and complete suffix
  domains. The domestic and overseas NIS forms share an implementation
  lineage. They count as one authority. Genuine shorter or exceptional numbers
  can therefore fail this bounded parser. [Overseas form implementation](https://passportintl.immigration.gov.ng/main.df09c1d71caf3d5f6f33.js),
  [IUX receiving guide](https://help.iux.za.com/hc/en-us/articles/15166381211279-proof-of-identity-poi-documents-for-iux).
- **Allocation, class and checksum — UNSOURCED.** No inspected issuing rule
  requires an A prefix for all ordinary books or enumerates issued series.
  The lexical parser accepts all 26 uppercase ASCII initials, all-zero bodies
  and otherwise unassigned serials, including strings that could belong to
  another class. This yields 2,600,000,000 lexical possibilities. No national
  checksum follows from an adjacent TD3 control. National class, full past and
  current allocations and the two forms' generation coverage remain open.

A generated passport number can coincide with an issued number.

<a id="ng-rc-provenance"></a>

## Nigerian CAC company registration number

`ng.rc` · `Stdnum\NG\Rc`

**PARTIAL.** `ng.rc` covers the registration number of an incorporated company on the Corporate Affairs Commission register. PenCom identifies the “Registration of Company (RC) or Business Name (BN) number” as assigned by the body approving the organisation's legal existence. CAC supplies separate certificate specimens for companies, business names and incorporated trustees. A separate Tax Identification Number appears on the company specimen. [CAC company registration](https://cac.gov.ng/services/company-registration), [CAC specimen catalogue](https://icrp.cac.gov.ng/sublink/e-certificate/), [PenCom employer code guidance, §3.2.1](https://www.pencom.gov.ng/wp-content/uploads/2017/04/Guidelines_for_Employer_Code_Requests_by_PFAs.pdf)

- **Company serial.** **SOURCED.** NUPRC identifies the CAC company field and instructs applicants to “Enter the digits following ‘RC’ on your CAC certificate of incorporation”. Its example uses seven digits. CAC's own November 2020 public company sample prints seven digits alone after “COMPANY REGISTRATION NO.” The marked sample is an issuer example independent of the PHP grammar. The canonical form retains the entire decimal body. [NUPRC 2026 guidance, company field](https://client.br2026.nuprc.gov.ng/register), [CAC company e-certificate specimen](https://icrp.cac.gov.ng/assets/img/site/e-certificate/CERTIFICATE%20-%20ZENITH%20APEX%20BANK%20PLC.jpg).

- **Prefix and country context.** **SOURCED** for the separate RC label and bare decimal representation. PHP accepts an attached label or one ASCII space between RC and its digits, and folds only the ASCII label as an input convenience. BN, incorporated trustees, cooperatives, limited partnerships, LLPs, tax numbers and application references have separate scopes. Numeric text in the absence of register context can coincide with any other serial. [CAC company specimen](https://icrp.cac.gov.ng/sublink/e-certificate/), [National Collateral Registry manual, glossary](https://www.ncr.gov.ng/docs/Public%20User%20Manual.pdf), [NUPRC RC/BN/IT distinction](https://client.br2026.nuprc.gov.ng/register).

- **Width, controls and history.** The 2013 PenCom guidance predates CAC's transition from physical to electronic certificates. It distinguishes RC from BN but supplies no decimal width. Neither that document, the CAC specimens nor NUPRC's example defines an exhaustive historical width, a checksum, a padding rule or a reserved generation domain. Those rules are **UNSOURCED**. PHP keeps leading zeros, with no lower serial or leading-nonzero rejection. The shared 128-byte resource budget still applies. This accepts unassigned serials. Earlier certificates in an undocumented alphabet or notation could fall outside the profile.

The supplied number can retrieve an entity's registered address and tax identifier in an official relying workflow. It follows the sensitive business identifier policy. Canonical access returns only the body. The CAC illustration establishes an example, not a generation range. No registration, tax, licensing or account enquiry was performed. Public tests contain only synthetic constructions. Originals remain private under their respective publishers' rights.

The LEXICAL_ONLY Faker draws 0–9999999 and pads to the seven positions witnessed on the CAC company specimen. The digits form the complete canonical body. The sampling width imposes no historical width rule on the parser and confers no CAC registration.

<a id="ng-postcode-provenance"></a>

## Nigerian conventional postcode

`ng.postcode` · `Stdnum\NG\Postcode`

`ng.postcode` represents the Nigerian conventional postcode.

NIPOST’s National Addressing Standard §8.2 specifies the Nigerian Postcode System for processing and delivering mail, stating “It consists of six digits”. The three outward positions identify the dispatch area and the last three the delivery area. Section 6 requires the six digits together without a hyphen. Table 3 prints 320105 for rural delivery, 320005 for a postal facility and 320215 for urban delivery. The UPU also prints 200212 and 900001. Six contiguous ASCII digits are **SOURCED** for this conventional field. Table 3 illustrates fourth-position uses with “e.g.” The parser does not treat those examples as an exhaustive alphabet or check the current zone directory. The Faker draws 320200–320299 in the illustrated urban series. [NIPOST National Addressing Standard](https://nipost.gov.ng/wp-content/uploads/2024/09/NIGERIAN-NATIONAL-ADDRESSING-STANDARD-AND-GUIDELINES.pdf) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ngaEn.pdf)

**Partial coverage.** The same standard, pp. 44–45, describes an adopted +2 numeric extension. Its examples on those pages demonstrate only six-digit use, leaving the issued presentation and deployment of +2 unqualified here. On 1 October 2026 the federal government launched a separate eleven-character digital location identity for individual buildings. NIPOST distinguishes that building reference from the conventional broad-area postcode. Its published example FC 02 A09 DB 09 and explanatory group names do not by themselves specify the full domestic grammar for an offline parser. Neither larger field is generated or reinterpreted as the six-digit routing code. [Federal ministry launch announcement](https://fmcide.gov.ng/federal-government-launches-national-digital-alphanumeric-postcode-system/) · [NIPOST digital building postcode guidance](https://nipost.gov.ng/what-is-the-new-alphanumeric-postcode/) · [NIPOST postcode platform FAQ](https://www.postcode.gov.ng/faq)

<a id="ng-tax-id-provenance"></a>

## Nigerian harmonised Tax ID

`ng.tax_id` · `Stdnum\NG\TaxId`

**Tax ID fields.** The NRS diagram labels the opening fields “YY”,
“SRC” and “SC”. `issueYearSuffix(): string`, `sourceCode(): string`
and `stateCode(): string` return two, one and two digits respectively.
These encode the year suffix, source category and registration location.
No century, taxpayer class or place name is inferred.
`hashFragment(): string` reads the next seven digits exactly.
`checkDigit(): string` returns the Luhn digit. Treat the fragment as
sensitive. It cannot verify a NIN or CAC record. This type remains
validation-only with no generator.

The thirteen-digit NRS/JRB Tax ID effective in 2026 with a Luhn control.

**Validation only.** Construction would require an independently established synthetic source record and allocation context.

**PARTIAL, validator only.** `ng.tax_id` covers the current Nigeria Revenue Service (NRS) and Joint Revenue Board (JRB) fiscal identifier for taxpayers. The official launch says the new Tax ID is “a unique, system-generated number assigned to all taxable persons in Nigeria for the purpose of tax administration”. Natural persons use their NIN to retrieve it. Businesses use a Corporate Affairs Commission registration. Neither input is the resulting Tax ID. The launch identifies 1 January 2026 as the effective date, replacing previously issued TINs. Tax, Person and Company are supported facets. [JRB and NRS joint launch notice](https://lirs.gov.ng/assets/docs/taxid_live.pdf).

**SOURCED width, spelling and control.** The NRS e-invoice guide and diagrams specify 13 contiguous numeric characters. The components, in order, are two year digits, one source digit, two registration location digits, seven digits derived from an identity hash and the terminal Luhn digit. From the right of the twelve-digit body, double every other digit starting with the rightmost, sum decimal digits, and complete to a multiple of ten. Preserve all supplied digits. The guide's final output illustration 2511444152270 satisfies this equation. Its component picture prints a different hash fragment, 4416227, inconsistent with that final output and check. Tests cover both readings. [NRS guide](https://einvoice.nrs.gov.ng/understanding-taxid), [NRS component definitions](https://einvoice.nrs.gov.ng/assets/taxid-structure-Dk8DM8ER.webp), [NRS computation and final output](https://einvoice.nrs.gov.ng/assets/tax-id-computation-qte8QCyH.webp).

**SOURCED historical distinction.** Nigeria's earlier jurisdiction sheet separately describes the FIRS eight-digit body with the office suffix `-0001` and the JTB ten-digit numeric TIN. This current contract accepts neither old form. The pinned JavaScript `ng.tin` checks the historical ten-digit JTB format, covered by [`ng.jtb_tin`](ng.md#ng-jtb-tin-provenance). It provides no semantic comparator for the current Tax ID. The eleven-digit NIN is separately implemented as `ng.nin`. [Historical Nigeria jurisdiction sheet, §§I–III][source-1].

**UNSOURCED for exhaustive source, location, year and hash allocation checks** (`ng-tax-id-allocation`). The issuer names Individual, Corporate and Other source types. It specifies a two-digit issuance year and shows 25 despite the 2026 national effective date. Its location description does not provide an exhaustive dated list, and hash verification would need a separately established source record. No such identities, locations or taxpayer accounts were queried. Syntactically unallocated source codes and zero-leading or coincident numbers may pass. The authority identifies tax administration as the purpose. String conversion and JSON return canonical text. Select the masked format for display. No independent fictitious NIN/CAC-to-Tax-ID generation profile is qualified. [NRS component definitions](https://einvoice.nrs.gov.ng/assets/taxid-structure-Dk8DM8ER.webp).

**Validation only.** The NRS specification ties the seven digits to a particular source identity. A locally generated NIN or CAC number and a valid terminal Luhn digit leave that relationship unresolved. Reopen only for an independently verifiable, permitted synthetic source-to-hash construction or an explicitly redistributable designated test mapping covering its source and location fields. This evidence hold implements the project's linked-component policy. [NRS source field definitions](https://einvoice.nrs.gov.ng/understanding-taxid)

<a id="ng-jtb-tin-provenance"></a>

## Nigerian historical Joint Tax Board TIN

`ng.jtb_tin` · `Stdnum\NG\JtbTin`

Ten contiguous decimal digits in the historical Joint Tax Board register.

**Generation.** Generate the ten-position historical Joint Tax Board registration field. Preserve leading zeros. The FIRS office suffix and January 2026 harmonised Tax ID use separate identifiers.

**PARTIAL.** Nigeria's jurisdiction submission identifies the State/FCT assignment as “JTB TIN”. The historical registration process generated an assigned number and certificate through the JTB system. Edo State's revenue service documents that process for both a natural person presenting a Bank Verification Number and a business presenting incorporation or registration evidence. Tax, Person and Company are facets of this one historical registration. [Nigeria, TIN submission, §§ I–III][source-1] · [Edo State Internal Revenue Service, registration procedure](https://eirs.gov.ng/wp-content/uploads/2022/12/PAYE_ASSESSMENT_PROCESS_FROM_DIT.pdf)

- **Historical JTB field.** **SOURCED.** Section II states that “that of the JTB is purely numerical and contains 10 digits”. The FIRS Integrated Stamp Duty Services manual labels the input “JTB TIN” and requests ten digits. Accept ten contiguous ASCII decimal characters with every zero preserved. Its worked transaction screen illustrates a zero-leading TIN. Missing positions, separators and alphabetic characters fail. The test corpus uses synthetic values. [Jurisdiction submission, § II][source-1] · [FIRS, Integrated Stamp Duty Services user manual, July 2016, instrument party entry](https://stampduty.gov.ng/resources/pdf/userm.pdf).

- **Simultaneous systems and replacement.** **SOURCED.** The submission reports a coexisting FIRS series of eight digits and the office suffix -0001. The FIRS manual offers to retrieve a JTB TIN using a FIRS TIN if a link exists. These separate fields and the JTB registration procedure establish independent issuance. The JRB/NRS notice describes a new system-generated Tax ID linked to the person's NIN or the entity's CAC record and gives 1 January 2026 as its replacement date. The historical parser carries no current registration claim, and performs no conversion. [FIRS manual](https://stampduty.gov.ng/resources/pdf/userm.pdf) · [JRB/NRS joint launch notice][source-2] · [Current Tax ID](ng.md#ng-tax-id-provenance).

- **Prefix, serial and terminal control.** **UNSOURCED** as rejection rules. The jurisdiction submission, registration procedure and stamp-duty specification establish neither an exhaustive allocation interval nor an arithmetic equation. All leading and terminal digits are eligible for the format test. The Luhn rule on the new Tax ID cannot validate the old JTB assignment. An unassigned number, transcription error or unrelated ten-digit reference can pass. Undocumented historical spellings can fail. [Jurisdiction submission, §§ I–III][source-1].

The manual supplies historical presentation evidence. Individual or company existence, linkage to a FIRS record, and the exact date of any registration remain unverified. No taxpayer service was queried. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate the ten-position historical Joint Tax Board registration field. Preserve leading zeros. The FIRS office suffix and January 2026 harmonised Tax ID use separate identifiers. 2 decimal draws, 0–99999 each, each padded to five digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="ng-nin-provenance"></a>

## Nigerian National Identification Number

`ng.nin` · `Stdnum\NG\Nin`

Eleven decimal digits assigned randomly by NIMC.

**Generation.** Generate eleven decimal positions as a local fixture for the NIMC enrolment field. The NIMC standard describes random positions. The library chooses the draw grouping and makes no demographic or biometric inference.

**PARTIAL, FORMAT_ONLY.** `ng.nin` is the Person identifier assigned by the National Identity Management Commission to a citizen or legal resident upon enrolment and biometric de-duplication in the National Identity Database. Section 6 of NIMC's *Demographic Data Standards and Verification Procedure* names the field “National Identity Number (NIN) Format” and specifies an “11-digit number with no intelligence built into it”. NIMC's current public guidance calls it the National Identification Number. The Nigerian Communications Commission independently identifies the eleven-digit field on the NIN slip. [NIMC standard, section 6, pp. 10–11](https://nimc.gov.ng/pdfs/publications/demographic_data_standards.pdf), [NIMC, National Identification Number](https://nimc.gov.ng/nin), [NCC, About the NIN](https://ncc.gov.ng/frequently-asked-questions/about-nin)

- **Width, alphabet and presentation.** **SOURCED.** Accept exactly eleven compact ASCII digits. Preserve leading zeros and each terminal digit. The issuer's Form v2 section K labels the update field “NATIONAL IDENTIFICATION NUMBER (NIN)”. JRB's 2026 instructions independently require the same eleven-digit input. Punctuation, whitespace and other scripts fall outside the qualified input. [NIMC enrolment form, section K](https://foreignaffairs.gov.ng/wp-content/uploads/2022/03/enrolment_form_v2.pdf), [JRB and NRS Tax ID notice][source-2].

- **Meaning of positions.** **SOURCED.** Section 6 describes random generation and expressly excludes birth date, state and other demographic attributes. The standard explains that only part of the space is allocated. **UNSOURCED** for a checksum, rejecting prefix or offline allocation rule (`ng-nin-allocation`). An eleven-digit placeholder or transcription error can therefore pass. No historical variant width was established from these sources.

- **Distinct registers.** **SOURCED.** The NIN slip and transaction slip are distinct. Card serials and the enrolment tracking number fall outside NIN. The Joint Revenue Board and Nigeria Revenue Service describe the separate 13-digit Tax ID as linked to an individual's NIN from January 2026. NIN has the Person facet. A coincidentally shaped telephone or bank verification number can match. [NIMC guidance](https://nimc.gov.ng/nin), [JRB and NRS notice][source-2].

Synthetic boundary examples cover leading zeros, uniform bodies, widths on either side of eleven, non-ASCII digits and punctuation. Digits alone cannot establish registration, identity or nonassignment. Printed or tokenized presentations outside this compact intake may require a different consumer. No personal register lookup was made and issued-number reality remains untested. The standard's random allocation does not identify a private testing range. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate eleven decimal positions as a local fixture for the NIMC enrolment field. The NIMC standard describes random positions. The library chooses the draw grouping and makes no demographic or biometric inference. 2 decimal draws, 0–99999 then 0–999999, padded to five and six digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/nigeria-tin.pdf
[source-2]: https://www.lirs.gov.ng/assets/docs/taxid_live.pdf
