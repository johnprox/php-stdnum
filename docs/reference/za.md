# South Africa

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [South African enterprise registration number](#za-enterprise-registration-number-provenance)
- [South African income tax reference number](#za-tin-provenance)
- [South African ordinary passport numbers](#za-passport-provenance)
- [South African population-register identity number](#za-idnr-provenance)
- [South African postcode](#za-postcode-provenance)
- [South African VAT registration number](#za-vat-provenance)

<a id="za-enterprise-registration-number-provenance"></a>

## South African enterprise registration number

**Related fields.** For a [year-based registration under Schedule §4](../guide/asia-and-africa.md#historical-records), `toModern()` expands 51–99 to 1951–1999 and inserts a leading zero in the sequence. The numeric reverse loses CK. This rule cannot link registrations that received new numbers, including certain 1961 companies.

`za.enterprise_registration_number` · `Stdnum\ZA\EnterpriseRegistrationNumber`

**Encoded fields.** `registrationYearDigits(): ?string` reads the four year digits of the [current CIPC layout](https://www.cipc.co.za/wp-content/uploads/2023/01/Eservices-and-BizPortal-Quick-Reference-Guide_13Jan2023.pdf). On historical numbers with or without CK, the method returns two digits for `51`–`99` and `null` for `00`–`50`. `sequenceNumber(): string` returns six digits on current numbers and five on historical numbers. `typeCode(): string` retains the last two digits in either layout. A year can reflect application receipt, and a type code alone cannot establish current legal form.

The [Registrar’s letter, p. 3](https://archive.treasury.gov.za/legislation/pfma/practice%20notes/oag/2001-14%20Practice%20%20Note.pdf#page=3) identifies the 00–11 blocks as pre-1951 entities and certain 1961 companies. [Schedule §3, reproduction](https://source.acts.co.za/companies-act-1973/notices_3_companies_incorporated_prior_to_1951_and_certain_companies_incorporated_during_1961.php) explains that these digits do not express a year. [Schedule §4, reproduction](https://source.acts.co.za/companies-act-1973/notices_4_enterprises_incorporated_from_1951_to_the_end_of_1999_excluding_certain_companies_incorporated_during_1961_.php) covers the 1951–99 year-based series. The method returns `null` for 00–11 and for 12–50, where no applicable year rule has been established.

**PARTIAL.** `za.enterprise_registration_number` covers the complete company and close-corporation registration number and the documented legacy forms. Today's Companies and Intellectual Property Commission (CIPC) calls the complete spelling the “full registration number (year/sequence/type)”. SARS income-tax and VAT numbers, proposed enterprise names and CIPC application tracking numbers belong to different fields. [CIPC service reference, pp. 2–3](https://www.cipc.co.za/wp-content/uploads/2023/01/Eservices-and-BizPortal-Quick-Reference-Guide_13Jan2023.pdf), [Registrar's transition instructions](https://archive.treasury.gov.za/legislation/pfma/practice%20notes/oag/2001-14%20Practice%20%20Note.pdf)

- **Complete current field.** **SOURCED.** The Registrar's Notice 1762 of 1999, Schedule §2, prescribes “YYYY/NNNNNN/NN” for newly incorporated companies and close corporations from 1 January 2000. It describes the middle six digits as a sequence and the last two as a type. CIPC's iXBRL guidance illustrates a four-six-two form with hyphens for physical file names because slashes cannot be used there. Compact text omits the delimiters. PHP accepts consistent slashes or hyphens in the modern spelling and preserves every digit. A mixed delimiter or a partial field fails. [Notice 1762 of 1999, Schedule §2, secondary reproduction](https://source.acts.co.za/companies-act-1973/notices_2_new_numbers.php), [CIPC iXBRL technical guidance, filename example and type table](https://www.cipc.co.za/wp-content/uploads/XBRL/Technical_Aspects_v1-15.pdf).

- **Historical spellings.** **SOURCED.** Schedule §4 gives the previous format as “YY/NNNNN/NN”. The Registrar's 2001 instructions illustrate an old close-corporation number with a CK prefix, its full modern number and the old unseparated lookup spelling. Existing companies could use either number until 31 December 2000. Current use requires the new number. Pre-1951 and certain 1961 companies received entirely new allocations. Parsing preserves the nine historical digits and any CK marker, normalizing its case. It does not convert the number automatically. Use `toModern()` explicitly for the year-based series. A result cannot confirm equivalence with a new allocation. No broader historical punctuation profile is assumed. [Registrar's practice note and examples](https://archive.treasury.gov.za/legislation/pfma/practice%20notes/oag/2001-14%20Practice%20%20Note.pdf).

- **Year, entity class and allocation.** **SOURCED** for the year, six-digit serial and type-field roles. The CIPC iXBRL table includes private companies (07), public companies (06), state-owned companies (30), close corporations (23) and several other classes. An archived type code may have a different scope. An exhaustive cross-period allow-list, year bound, serial range and checksum are **UNSOURCED**. The parser does not reject values by year, type or sequence. CIPC Notice 1 of 2026 explains that the assigned year follows receipt of the application and can differ from the legal incorporation year. PHP admits unallocated numbers and unknown type codes. [CIPC iXBRL type table](https://www.cipc.co.za/wp-content/uploads/XBRL/Technical_Aspects_v1-15.pdf), [CIPC Notice 1 of 2026](https://www.cipc.co.za/wp-content/uploads/2026/01/Notice-1.pdf).

- **Other registers and shortened forms.** **SOURCED.** The e-services reference removes the last two digits for portal abbreviations beginning K, B or M. Reconstruction would require resolving the missing type. The 1981 cooperative register used a distinct K6/3 spelling and later moved to a new system. That separate legacy register lies outside the documented complete company/close-corporation profile. Other historical exceptional spellings remain open. [CIPC e-services reference](https://www.cipc.co.za/wp-content/uploads/2023/01/Eservices-and-BizPortal-Quick-Reference-Guide_13Jan2023.pdf), [CIPC cooperative registration guidance](https://www.cipc.co.za/).

The statutory, Registrar and iXBRL illustrations supply an offline reality check. CIPC's own privacy policy includes juristic persons' registration numbers in identity verification. String conversion and JSON return canonical text. Select the masked format for display. Official examples establish neither an assigned range for generation nor current status, legal form, ownership, incorporation date or authenticity. Validation and generation perform no register lookup. Only synthetic local fixtures are distributed, and authority publications retain their own rights. [CIPC privacy policy, §3(b)](https://www.cipc.co.za/?page_id=11876)

The LEXICAL_ONLY Faker uses the modern spelling in the CIPC iXBRL filename illustration. Its year 2005 and type 06 surround one six-digit, zero-padded serial drawn from 0–999999. The examples establish the spelling. They confer no assignment, legal form or incorporation date on the output. Historical and CK spellings stay outside this generator.

<a id="za-tin-provenance"></a>

## South African income tax reference number

`za.tin` · `Stdnum\ZA\Tin`

**Encoded fields.** The [SARS AEOI specification, field 47 and Appendix D](https://www.sars.gov.za/wp-content/uploads/Docs/AEOI/SARS_External_BRS_2025_Automatic_Exchange_of_Information_v_3_0_0-8.pdf) identifies the “Income Tax Reference Number” and states “The last character is a check digit”. Read the nine digits via `body(): string` and the tenth via `checkDigit(): string`. The prefix does not classify the taxpayer.

**PASS for the SARS income tax reference number.** The jurisdiction sheet says “An Income Tax Reference number is only issued by SARS when a person/entity registers for Income Tax purposes.” The South African Revenue Service (SARS) allocates this identifier to individuals and entities. `za.tin` has Tax, Person and Company facets. SARS issues separate VAT and PAYE references. Passport and population-register ID numbers may serve as functional equivalents on some CRS reports. These uses do not make them SARS income tax references. Company registration is a separate register. [South African jurisdiction sheet, §§I–III and Appendix II][source-1].

**SOURCED for ten ASCII digits, prefix and control.** SARS's Automatic Exchange of Information specification names field 47 “Income Tax Reference Number”. It requires ten numeric positions, the leading set 0, 1, 2, 3 or 9 and the Appendix D control. Preserve leading zeros. Double positions 1, 3, 5, 7 and 9 from the left and sum the decimal digits of the products with the other four body digits. Position ten completes this sum to a multiple of ten (Luhn). The SARS Appendix D worked example has control zero. The income-tax example in the directive specification gives a nonzero control. The jurisdiction sheet's 0123456789 illustrates shape and fails the control. [SARS AEOI BRS v3.0.0-8, field 47 and Appendix D](https://www.sars.gov.za/wp-content/uploads/Docs/AEOI/SARS_External_BRS_2025_Automatic_Exchange_of_Information_v_3_0_0-8.pdf), [SARS directive interface IBIR-006 rev. 6.902, §7.16][source-2].

**UNSOURCED for additional allocations and historical exclusions** (`za-tin-allocation`). The technical references qualify the ten-digit control and prefix set across persons and entities. They do not establish an offline company/person classification, a different historical equation or universal additional exclusions. Other issued schemes or fabricated digits can coincidentally match, including an all-zero placeholder. No taxpayer existence test was made. Section 69 of the Tax Administration Act protects taxpayer information held by SARS, with specified disclosure exceptions. String conversion and JSON return canonical text. Select the masked format for display. [SARS explanation of taxpayer confidentiality](https://www.sars.gov.za/media-release/tax-administration-act/).

SARS's directive trade-testing procedure requires the requester to nominate actual valid references that SARS verifies. The worked examples prove arithmetic, while that testing procedure does not establish public fictional allocations for a Faker. [SARS directive interface, §2.2][source-2].

The native Faker fixes the SARS-permitted leading zero, draws eight additional decimal body positions, and attaches the Appendix D Luhn digit. This exercises significant zeros and reproducible local checking. The generator does not establish an actual reference for a SARS trade test or identify a taxpayer. [SARS AEOI BRS v3.0.0-8, field 47 and Appendix D](https://www.sars.gov.za/wp-content/uploads/Docs/AEOI/SARS_External_BRS_2025_Automatic_Exchange_of_Information_v_3_0_0-8.pdf)

<a id="za-passport-provenance"></a>

## South African ordinary passport numbers

`za.passport` · `Stdnum\ZA\Passport`

**PARTIAL / FORMAT_ONLY**, reviewed 24 November 2026. `za.passport` accepts
`[AM][0-9]{8}` for the April 2009 regular and Maxi tourist booklets and
`[0-9]{9}` for the older ordinary book described in the same Home Affairs guide.
All nine positions are significant. The library preserves leading zeros.

**Field and generation.**

The Department of Home Affairs (DHA), which leads South African Advance
Passenger Processing (APP), publishes a *Guide for Airlines*. Version 13,
June 2022, attachment A, p. 18 labels the fictional specimen's visual field
“Document / Passport Number (A00000001)” and locates it separately from the
MRZ. Attachment B identifies the April 2009 introduction and describes each
South African document by class. These pages describe the numbers on the books
beyond the general receiving system's input limits. The 1998 amendment to
the 1996 Passport and Travel Documents Regulations, reg. 2(2), lists the holder's
identity number and the passport number separately. The country's 13-digit
ID, tax number, application reference, physical security features, passport
type code and adjacent MRZ check digit supply no national-number positions.
[DHA APP guide, pp. 5, 18–21 (Airlines Association of Southern Africa copy)](https://www.aasa.za.net/downloads/sa-government_regulations-guidelines/Department-of-Home-Affairs_South-African-Advance-Passenger-Processing-APP_Guide-for-Airlines-Implementation-of%20e-Visa_Version-13_June-2022.pdf),
[Regulation R.353 of 13 March 1998, reproduced text](https://polity.org.za/polity/govdocs/regulations/1998/reg98-0353.html).

- **Regular and Maxi tourist books.** **SOURCED.** On p. 19 the regular number starts with an uppercase A and is followed by eight digits. The Maxi sequence starts with uppercase M and has the same eight-digit body. The South African jurisdiction's OECD sheet, p. 3, names the field explicitly: “Normal tourist passport – The passport number starts with A0”; it gives M0 for Maxi. Those are documented series within the broader DHA syntax. Rejecting every other second digit would turn the tax guide's description into a permanent allocation rule. [South Africa, information on TINs, §II][source-1].

- **Older ordinary book.** **SOURCED** for the form identified on p. 21 as “Old passport” and “Number sequence: Nine digits.” PRADO independently catalogues an ordinary 32-page passport first issued 22 May 1996, a separate historical child passport and the ordinary 2009 model first issued 1 April. The APP guide gives no catalogue identifier or exact first and last issue dates for its nine-digit book. That shape cannot date an individual document or establish coverage of every historical variant. [1996 ordinary](https://www.consilium.europa.eu/prado/en/ZAF-AO-01001/index.html), [1996 child](https://www.consilium.europa.eu/prado/en/ZAF-AO-01002/index.html), [2009 ordinary](https://www.consilium.europa.eu/prado/en/ZAF-AO-02001/index.html).

- **ASCII decimal representation.** **CORROBORATED.** The DHA specimen shows printed ASCII digits and leading zeros, while the OECD jurisdiction sheet reproduces the A0/M0 forms. The two publications have different purposes but may reflect the same issuing practice. Neither supplies a national character-encoding specification. Case folding, Unicode digits, punctuation and separators are rejected by this canonical-byte surface.

- **Allocation and remaining classes.** **UNSOURCED.** There is no qualified serial range, disallowed decimal sequence, national checksum or issue-date lookup. All-zero bodies, unassigned values and unrelated nine-digit numbers can pass. Other historical forms can fail. The guide separately names diplomatic, official, refugee, emergency and travel-purpose documents. It gives no reason to extend this syntax to those classes or the separately catalogued historical child book. Parsing infers no class or age.

On 18 November 2026 the Minister described preparatory work for a biometric
ePassport “in the new year”. It is a planned 2027 generation. Online biometric
enrolment for the existing book does not qualify any numbering rule for it.
[Minister of Home Affairs, 18 November 2026](https://www.gov.za/news/speeches/minister-leon-schreiber-next-phase-digital-partnership-18-nov-2026).

**Lexical generation and reality gap.**

The **LEXICAL_ONLY** Faker fixes the regular A0 series seen in both sources
and appends seven independent decimal draws. It spans 10,000,000 strings,
including leading zeros, and inspects no clock. Seed 42 gives `A06486152`.
The independent builder contains 234 positive and 373 negative cases and
32 signed and boundary seed anchors. The full parser envelope spans
1,200,000,000 strings. No accessible personal-population issuance check was
available. The risk of false acceptance or rejection remains for every rule.
Neither surface proves assignment, authenticity, uniqueness, nonassignment,
holder identity, status, expiry or travel eligibility.

<a id="za-idnr-provenance"></a>

## South African population-register identity number

`za.idnr` · `Stdnum\ZA\Idnr`

**Encoded fields.** `dateCode(): string` preserves YYMMDD without a century. `encodedSex(): EncodedSex` applies the SOURCED position-seven bands for the population-register number. [SARS Appendix L, p. 149](https://www.sars.gov.za/wp-content/uploads/Docs/3rdParty/BRS/SARS_External-BRS-MSC_v1.09-2.pdf) names “South African Identification Number” and specifies “G : Gender. 0-4 Female; 5-9 Male.” [Identification Act 68 of 1997, §7(2)](https://www.gov.za/sites/default/files/gcis_document/201409/a68-97.pdf) and the SARS layout identify the citizenship field. `citizenshipCode(): string` preserves digit 11. The number cannot establish current legal status or age.

Thirteen decimal positions, attainable YYMMDD, citizenship 0/1 and corroborated Luhn.

**PARTIAL.** `za.idnr` names the identity number assigned by the Director-General of Home Affairs to citizens and permanent residents on the National Population Register. Section 7(1) names the field as “an identity number to every person whose particulars are included in the population register”. Sections 3 and 7(2) identify the covered persons and the encoded birth, gender and citizenship particulars, serial, index and control. Both the green identity book and the smart ID card can carry the number. A refugee identity document comes from a separate process. The 10-digit individual income tax reference number is independently issued. A financial institution can use a civil ID in some reporting fields. The primary kind is Person. [Identification Act 68 of 1997, ss. 3, 7–8](https://www.gov.za/sites/default/files/gcis_document/201409/a68-97.pdf), [Home Affairs on refugee documentation](https://www.gov.za/news/g-ntlakana-refugee-backlog-project-20-apr-2006), [South African jurisdiction TIN sheet][source-1]

- **Characters and positions.** **SOURCED.** SARS Appendix L is entitled “South African Identification Number”. It specifies `{YYMMDD}{G}{SSS}{C}{A}{Z}` and illustrates a space after positions six and ten. Accept 13 ASCII digits, or those exact two ASCII spaces. Retain all digit positions and the leading zero. The four gender/sequence positions permit any decimal digits. [SARS Medical Scheme Contributions BRS, v1.09-2, printed p.149](https://www.sars.gov.za/wp-content/uploads/Docs/3rdParty/BRS/SARS_External-BRS-MSC_v1.09-2.pdf).

- **Calendar.** **SOURCED.** The legal text identifies date of birth, and SARS gives YYMMDD. Enforce calendar feasibility with an unspecified century. Year 00 permits a leap day because 2000 was a leap year. A birth apparently in the future can represent an earlier century. There is no century, age or century-specific future birth date policy inference and no embedded-date confidence point.

- **Citizenship and index.** **SOURCED.** SARS assigns 0 or 1 to position eleven for this register. The 13-digit refugee document requires separate qualification. SARS describes position twelve as usually 8 or 9 and expressly permits other values. **UNSOURCED** for an exhaustive historical or exceptional allocation table (`za-idnr-index`). Accept any decimal index. Unknown assignments can pass.

- **Final control.** **SOURCED** for SARS intake and **CORROBORATED** for a rejecting population-register rule (`za-idnr-mod10`). Add the odd-position digits of the payload to the digit sum of twice the integer formed by its even positions. The check digit is the complement modulo ten, including zero. This is Luhn for this width. The worked procedure resolves the overview's inconsistent wording for doubled 5. A second SARS payroll specification gives the same procedure. Both use the example 800101 5009 087, whose two sums are 13 and 20. [SARS PAYE Employer Reconciliation BRS, appendix B](https://www.sars.gov.za/wp-content/uploads/Docs/PAYE/BRS/SARS_PAYE_BRS-PAYE-Employer-Reconciliation_V25-1-0.pdf).

The Education Department's learner-book illustration labels a sample ending in 2 as valid. Applying the two SARS specifications to its first twelve digits gives 3. The poster is teaching material and provides no evidence that Home Affairs assigned this value. Direct population-register confirmation of the arithmetic and its full historical scope remains open. Enforcing it could reject an exceptional administrative series. Omitting it would accept single-digit transcription errors. No authority account or personal-record lookup was used. [Education Department learner book, printed p.23](https://www.education.gov.za/LinkClick.aspx?fileticket=pFsMsKVuKHU%3D&forcedownload=true&mid=10796&portalid=0&tabid=2680)

The tests use the revenue service's worked example, fixed synthetic arithmetic constructions and malformed neighbors. These cover both citizenship codes, leading zeros, an index outside 8/9, a doubled five, a zero control and impossible dates. No issuer-sanctioned generation range or public pool for general-purpose fake IDs was qualified. String conversion and JSON return canonical text. Select the masked format for display. A passing result establishes no citizenship, status, holder, issuance, assignment or nonassignment.

**Native generation.**

SARS Appendix L form with a nonfuture date projected to YYMMDD, four sex/sequence positions, citizenship field 0, index 8 and Luhn control. Draw a day offset from 1800-01-01 through the earlier of the written civil day and 2099-12-31, inclusive. The second draw covers 0000–9999 by default. The optional trailing parameter `?EncodedSex $sex = null` restricts that same draw to 0000–4999 for `EncodedSex::Female` or 5000–9999 for `EncodedSex::Male`. The Luhn check digit completes the number. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="za-postcode-provenance"></a>

## South African postcode

`za.postcode` · `Stdnum\ZA\Postcode`

`za.postcode` represents the South African Post Office’s postal routing code. The UPU South Africa sheet labels it “Postcode” and specifies “4 digits below the name of the locality or post office”. It prints the street-delivery example 0083 and the operator’s P.O. box postcode 0001. **SOURCED** for four contiguous digits, including significant leading zeros. The first part identifies the postal area and the rest the locality or post office. Physical addresses can use a different code from post-office boxes in the same area. The rural five- or six-digit delivery-point number is a separate component. [UPU South Africa, address types and examples](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/zafEn.pdf)

**Generation and limits.** The lexical Faker pads one draw from 0–9999. The parser and generator retain four positions and make no distinction between assigned street, rural or box routes. The operator publishes a separate domestic postcode directory for delivery-office lookup. [South African Post Office, domestic postal codes](https://www.postoffice.co.za/tools/postalcodes.html)

<a id="za-vat-provenance"></a>

## South African VAT registration number

`za.vat` · `Stdnum\ZA\Vat`

**PASS for the modern SARS VAT registration number.** SARS's VAT201 guide identifies the field as the “10-digit number allocated by SARS to a registered vendor”. Individuals as well as companies can register. SARS's historical tax letter for Eskom prints separate VAT, income-tax and PAYE fields. The company register and population register also assign distinct identifiers. [SARS VAT201, VAT Registration Number](https://www.sars.gov.za/guide-to-completing-the-value-added-tax-vat201-return/), [SARS registration](https://www.sars.gov.za/types-of-tax/value-added-tax/register-for-vat/), [SARS letter published by Eskom, 13 September 2022](https://www.eskom.co.za/wp-content/uploads/2022/09/20220913-Tax-Compliance-Status-PIN.pdf).

- **Width, alphabet and prefix.** **SOURCED.** VAT News 3 explicitly states that all VAT registration numbers have ten digits and begin with 4. Vendors from the former Bophuthatswana register needed their new numbers on tax invoices from 1 October 1995. Preserve every decimal position, including interior zeros. The local parser accepts the complete compact ASCII field. The wider printed payment reference includes a tax letter and period. [SARS VAT News 3, incorporation of Bophuthatswana vendors](https://www.sars.gov.za/wp-content/uploads/Docs/VATNews/LAPD-IntR-VATN-Arc-2013-03-VATNews-3-September-1995.pdf).

- **Control.** **SOURCED.** SARS IBIR-006 expressly specifies “If the tax type is VAT, replace character 1 with a 4.” Figure A-5 doubles positions 1, 3, 5, 7 and 9, adds the decimal digits of the products and the other four body digits, then takes the units digit of 90 minus that total for position ten. After verifying the initial 4 this is the ordinary Luhn test. The two numerical examples in the figure are labelled PAYE and income tax. The evidence applying the rule to VAT is the VAT-specific instruction and the separately issued corporate VAT reference. [SARS IBIR-006 rev. 6.902, §7.16, figure A-5][source-2].

- **Reality and limits.** The SARS-issued VAT reference published by Eskom passes the prefix, width and control. The VAT 404 fictional credit note includes one passing reference and one failing reference. Its invoice illustrations teach invoice content and supply no evidence of an issued exception to the control. **UNSOURCED** for the old Bophuthatswana construction, additional assignment restrictions or other historical exceptions. A correctly checked but unallocated number passes. Natural-person existence was not tested. [SARS VAT 404 Guide for Vendors, ch. 13, examples 39–43](https://www.sars.gov.za/wp-content/uploads/Ops/Guides/Legal-Pub-Guide-VAT404-VAT-404-Guide-for-Vendors.pdf), [institutional specimen](https://www.eskom.co.za/wp-content/uploads/2022/09/20220913-Tax-Compliance-Status-PIN.pdf).

String conversion and JSON return canonical text. Select the masked format for display. Only the public corporate VAT fact is reproduced in the offline reality corpus. Fixtures use synthetic or issuer-illustrative values. The SARS materials provide no reserved fictional VAT allocation domain. The JavaScript comparator checks ten digits and the prefix, with a different normalization policy. No tax status enquiry forms part of validation.

The Faker constructs the modern ten-digit VAT number with initial 4, eight decimal positions including significant zeros and the SARS Figure A-5 Luhn digit. It does not query a vendor or establish assignment. Earlier Bophuthatswana registrations stay outside its domain.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/south-africa-tin.pdf
[source-2]: https://www.sars.gov.za/wp-content/uploads/Docs/TaxDirectives/IBIR-006-Rev-6.902.pdf
