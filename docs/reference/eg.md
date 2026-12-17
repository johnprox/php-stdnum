# Egypt

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Egyptian geographic postcode](#eg-postcode-provenance)
- [Egyptian National Identification Number](#eg-national-id-provenance)
- [Egyptian ordinary passport numbering](#eg-passport-qualification)
- [Egyptian Tax Registration Number](#eg-tn-provenance)

<a id="eg-postcode-provenance"></a>

## Egyptian geographic postcode

`eg.postcode` · `Stdnum\EG\Postcode`

`eg.postcode` represents the Egyptian geographic postcode.

Egypt Post’s GIS department identifies its new national postcode as a seven-digit number written left to right for an area containing a group of buildings, or a dedicated landmark. Its diagram divides the positions 2+1+2+2 into sector, district, neighbourhood and group. The UPU’s July 2023 sheet labels the field “Postcode” and requires “7 digits below locality name.” It prints 3759914 for Giza and 1062261 for New Valley. Seven contiguous ASCII digits are **SOURCED**. Internal boundaries do not introduce spaces. [Egypt Post GIS Department national postcode guide](https://www.eta.gov.eg/sites/default/files/2021-12/%D8%AF%D9%84%D9%8A%D9%84%20%D8%A7%D9%84%D9%85%D8%B3%D8%AA%D8%AE%D8%AF%D9%85%20%D9%84%D9%84%D8%B9%D8%AB%D9%88%D8%B1%20%D8%B9%D9%84%D9%89%20%D8%A7%D9%84%D8%B1%D9%82%D9%85%20%D8%A7%D9%84%D8%A8%D8%B1%D9%8A%D8%AF%D9%8A%20%D8%A7%D9%84%D8%AC%D8%AF%D9%8A%D8%AF.pdf) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/egyEn.pdf)

The earlier UPU compilation describes a five-digit field ending in a delivery area or post office. The seven-digit selector does not convert that office-based field, assert its retirement from other uses, or accept a P.O. box number. The current sources establish component roles but no complete sector or allocation test. The Faker draws 3759901–3759999, within the sector, district and neighbourhood shown by the Giza example. Unassigned groups can pass. [UPU Postal addressing systems, historical Egypt entry, public facsimile](https://sendtelegram.com/docs/intladdr.pdf)

<a id="eg-national-id-provenance"></a>

## Egyptian National Identification Number

`eg.national_id` · `Stdnum\EG\NationalId`

**Encoded fields.** `getCenturyCode(): string`, `getDateCode(): string` and `getGovernorateCode(): string` preserve the 1 + 6 + 2 digits specified by [decree 1121/1995, art. 3][source-1] (“قرن الميلاد”, “تاريخ الميلاد”, “ورقمين لمحافظة الميلاد”). The same article identifies “أربعة أرقام لرقم مسلسل” and the final digit. `getSerialNumber(): string` preserves all four serial digits and `getCheckDigit(): string` reads the supplied control without verifying it. All are raw codes. No calendar, century mapping, place name or sex is inferred.

Fourteen compact ASCII digits.

**Generation.** February 2004 civil date, Cairo code 01, three decimal sequence positions, parity position 1 and one opaque digit.

**PARTIAL.** The Civil Status authority of the Ministry of Interior maintains the citizen's permanent national number (الرقم القومي). Civil Status Law 143/1994, article 2, ties the civil record to this number from birth and provides for its continued identity after death. The card, its manufacture and renewal, a passport, a service application and the taxpayer's registration have distinct purposes. The Egyptian Tax Authority uses the national number for an individual recipient in prescribed invoicing circumstances. [Law 143/1994, official gazette, arts. 1–2](https://www.elsayyad.net/Legislation/01/elsayyad_1994-143.pdf), [MOI Civil Status, card services](https://cso.moi.gov.eg/questions), [ETA document validation rules](https://sdk.invoicing.eta.gov.eg/document-validation-rules/)

- **Width and input.** **SOURCED.** Minister of Interior decree 1121/1995, executive regulations, art. 3, names the field “رقما قوميا لكل مواطن” and prescribes “ويتكون من أربعة عشر رقما” (a national number for each citizen, consisting of fourteen digits). The bounded electronic spelling accepts fourteen contiguous ASCII digits and retains leading zeros. Government electronic input explicitly requests digits in English for this national-number field. Script variants, spaces, grouping marks and card labels fall outside this input form. [Court of Cassation Information Centre text of the decree, art. 3][source-1], [Egyptian State Land Recovery Committee, application enquiry field](https://nplr.estrdad.gov.eg/FollowApplication.aspx).

- **Century and date.** **SOURCED** for the first digit encoding the birth century and the next six encoding the birth date. **UNSOURCED** for an all-period issuer mapping of century codes and the exact date decoding and exception rules. The decree names both fields and states their widths. It does not prescribe their numerical interpretation in enough detail to reject impossible-looking substrings. The contract exposes no inferred birth date or age. [Decree 1121/1995, art. 3][source-1].

- **Governorate and serial.** **SOURCED** for two digits of birth governorate and four serial digits. **UNSOURCED** for an exhaustive historical geography table, an overseas code, prohibited serial values or a rule to infer gender from parity. All decimal positions pass, including zeros. This admits impossible and unused combinations. [Decree 1121/1995, art. 3][source-1].

- **Control.** **SOURCED** for one final digit used to verify the number. **UNSOURCED** for its arithmetic or a prohibition on zero. The decree, Civil Status FAQ and Egyptian Tax Authority validator description establish no complete equation. Altering just the terminal digit can therefore leave a positive result. [Decree 1121/1995, art. 3][source-1], [ETA National ID Validator](https://sdk.invoicing.eta.gov.eg/document-validation-rules/).

**Reality.** The 1995 formation rule leaves historical code assignments and the verifier equation unresolved. Fixtures use constructed strings, including all-zero and out-of-range fields to pin the limits of format-only validation. The lack of an issued-population oracle leaves historical false rejection unmeasured. The library makes no registration, status, holder or nonassignment assertion. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Article 3 of decree 1121/1995 names the 14-digit national number and assigns the century, date, governorate, serial and verifier fields. The AFI Egypt case study independently gives the date order as YYMMDD. The pinned Egyptian ID OCR receiver maps century digit 3 to 20xx and governorate 01 to Cairo, and reads odd parity at position 13 as male. The receiver establishes these mappings for its supported inputs. Other historical register mappings remain unqualified. [Decree 1121/1995, article 3][source-1] · [AFI, Egypt case study p. 31](https://www.afi-global.org/wp-content/uploads/2024/10/Leveraging-Digital-ID-and-E-KYC-to-Deliver-Social-Protection-Programs-and-Advance-Financial-Inclusion-During-the-Covid-19-Pandemic-and-Future-Crises_GSPWG.pdf) · [Receiver code table](https://github.com/Micheal-Hany/egypt-id-recognition/blob/48a335e8779682228a3759bc2e257a519656777e/config.py) · [Receiver field interpretation](https://github.com/Micheal-Hany/egypt-id-recognition/blob/48a335e8779682228a3759bc2e257a519656777e/core/nid_decoder.py)

Construction selects a day in February 2004 through the earlier of the reference date and 29 February, appends 01, three serial digits from 000 through 999, a fixed parity digit 1 and one opaque terminal digit. A reference day before 1 February 2004 is refused before seeding. This exercises a real date and one governorate spelling without authenticating the civil verifier, serial allocation, holder or registration.

<a id="eg-passport-qualification"></a>

## Egyptian ordinary passport numbering

`eg.passport` · `Stdnum\EG\Passport`

**PARTIAL / FORMAT_ONLY, 27 November 2026.** `eg.passport` accepts one
uppercase ASCII letter followed by eight ASCII decimal digits. The qualified
family is the Egyptian ordinary machine-readable passport, identified by its
2008 PRADO model and by the later domestic insurance receiving service. The
input is the complete printed number. An issue date or issuing office cannot
be inferred from it.

**Issuer, generation and field.**

- **SOURCED, document identity.** PRADO names EGY-AO-01001 “PASSPORT”, class
  “O - ordinary document”, first issued 27 January 2008. Its catalogue version
  01001 identifies the model. The separate diplomatic and service records
  describe other classes. The Egyptian MFA's renewal guidance requests both
  the National ID and the existing passport and requires the application receipt
  for collection. These identify three separate items. The US mission in Cairo
  also distinguishes the issuing office's numerical code printed on the
  biodata page. None gives a positional rule for the ordinary passport number.
  [PRADO ordinary model](https://www.consilium.europa.eu/prado/en/EGY-AO-01001/index.html),
  [country catalogue](https://www.consilium.europa.eu/prado/en/prado-documents/egy/a/docs-per-category.html),
  [Egyptian MFA application guidance](https://www.mfa.gov.eg/js/ConsularServicesAndTransactions/Details/74),
  [US Department of State, Passports & Other Travel Documents](https://travel.state.gov/content/travel/en/us-visas/Visa-Reciprocity-and-Civil-Documents-by-Country/Egypt.html).
- **SOURCED, historical field relationship.** Egypt's sixth report to the
  UN Security Council, circulated 31 May 2006 (§1.8, pp. 6–7), says “All pages
  have a perforated number corresponding to the passport issue number.” It also
  mentions laser-printed serials during modernisation. The report supplies
  neither the alphabet nor the width and predates PRADO's 2008 model.
  [Egyptian government report S/2006/351](https://digitallibrary.un.org/record/577935/files/S_2006_351-EN.pdf).
- **CORROBORATED, physical numbering only.** The Canadian Immigration and
  Refugee Board's 26 May 2016 response attributes “8 digits, preceded by a
  letter” to Keesing's description of front-endpaper printing and laser
  perforations. It lists the biodata “document number” separately. The witnesses
  for that construction reduce to Keesing. They do not specify that the
  numbered security feature and assigned number must always coincide, the
  permitted initials, or rules across generations. A TD3 document code or MRZ
  control digit cannot supply the missing rule. [IRB EGY105528.E, §1.1](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=456539).
- **SOURCED, later regulatory scope.** Interior Decision 1104/2025 under
  Passport Law 97/1959 modifies fees for a machine-readable passport.
  Interior Decision 1385/2026, *Al-Waqa'i al-Misriyya* 180 supplement A,
  18 August 2026, art. 1, adopts biometric models specifically for
  “جوازات السفر الدبلوماسية والخاصة ولمهمة” (diplomatic, special and
  mission passports). Article 2 repeals Decision 2231/2008 regarding those
  models. Neither decision establishes a new ordinary number grammar.
  [Egyptian Gazette, 15 June 2025](https://mediadr.sis.gov.eg/xmlui/bitstream/handle/123456789/100478/WQ130_20250615_1110.pdf?isAllowed=y&sequence=2),
  [Egyptian Gazette, 18 August 2026, pp. 2–3, publisher-hosted reproduction](https://cdn.vetogate.com/UploadCache/libfiles/592/3/0x0o/757.pdf).

**Assigned field, scope and costs.**

**SOURCED for a national receiving rule.** The Egyptian Pool for Travel
Insurance’s English policy inquiry labels its field “Passport Number” and
instructs “Enter passport number (1 letter + 8 digits)”. Its placeholder
illustrates the letter A. The policy number on the sticker and the fourteen-digit
national ID are separate fields. Egypt’s Cabinet reported on 30 August 2021
that the insurance document accompanies eligible citizens’ new and renewed
Egyptian passports. The Pool also directs holders of older still-valid books
to Ministry of Interior passport outlets and links the same inquiry. These
sources identify the printed Egyptian passport field independently of Keesing’s
physical-number description. The service was read without submitting a query.
[EPTI field instructions](https://www.epti-egy.org/Traveltargetweb/Pages/Policy_Qry2/Default.aspx?lang=en) · [Cabinet announcement](https://sis.gov.eg/en/media-center/news/cabinet-traveler-insurance-document-to-protect-egyptians-abroad/) · [Pool instructions for older books](https://epti-egypt.org/index.php/home/new_detail/48/en)

**CORROBORATED for the ordinary lexical family.** PRADO identifies the ordinary
model. The IRB’s 2016 and 2021 reports cite the same Keesing witness for the
letter and eight digits, printed on the front endpaper and repeated in
perforations. The Pool supplies independent confirmation for the assigned
passport field. In the Latin representation, retain all eight decimal positions
including zeros. Accept all uppercase ASCII initials to avoid inventing an
allocation table. A successful parse can admit an unissued initial or serial.
Older handwritten, later unexamined and nonordinary series can fail this
bounded profile. The 2026 diplomatic, special and mission models have separate
scope. An ICAO check digit is outside the printed number. No competent national
checksum or issued-population oracle was established. Issuance, holder,
authenticity, expiry and assignment cannot be inferred.
[IRB 2021 §1.1](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=458470&pls=1&wbdisable=true) · [PRADO ordinary model](https://www.consilium.europa.eu/prado/en/EGY-AO-01001/index.html)

**LEXICAL_ONLY native Faker.** Generate the illustrated A initial and eight
decimal digits with the library’s seeded generator. This subset preserves
printed zeros. It makes no claim about the issueability, assignment or
nonassignment of a generated value. Extend to other classes, generations or a
tighter allocation rule only when the issuing authority or a document examiner
supplies evidence specific to that field and period.

**Upstream comparison.** Both inspected JavaScript releases match a cleaned
uppercase ASCII letter plus eight digits without calculating a checksum.
The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. Positive cases include A and Z initials. They give the IRB and Wikipedia as sources, with no tested ordinary
issuance class or dated specimen. The PHP contract preserves strict ASCII
input. The pinned JavaScript validator accepts nine of the 62 independent
fixtures that PHP rejects because JavaScript normalizes their presentation. Both Python trees
lack an Egyptian passport validator. [Pinned implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/eg/passport.ts) · [Pinned tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/eg/passport.spec.ts) · [Independent vectors](../../tests/Oracle/fixtures/eg-passport.json)

<a id="eg-tn-provenance"></a>

## Egyptian Tax Registration Number

`eg.tn` · `Stdnum\EG\Tn`

**PARTIAL.** The Egyptian Tax Authority (ETA) issues the registration number used by a registered taxpayer. Article 26 of Law 206/2020 assigns “رقم تسجيل ضريبي موحدًا لجميع أنواع الضرائب الخاضع لها”, one number for all taxes applicable to that taxpayer. The VAT regulations specify assignment and a certificate in article 19 and identify natural and juridical persons in article 22. Tax, Company, Person and Vat are therefore issuing purposes. The digits disclose neither holder class nor VAT liability. The eReceipt seller has a registration number and a separate branch code. The 2005 income-tax regulations, article 93, list the tax registration number separately from the card serial, tax file, commercial register and company register. The personal national identity number has its own `eg.national_id` contract. [Law 206/2020, art. 26](https://www.eta.gov.eg/sites/default/files/2024-03/law_no.206-2020.pdf), [ETA VAT regulations](https://www.eta.gov.eg/sites/default/files/2024-02/VAT-Executive-Regulations-English.pdf), [ETA receipt v1.2](https://sdk.invoicing.eta.gov.eg/documents/receipt-v1-2/), [Ministry of Finance decree 991/2005, WIPO Lex](https://www.wipo.int/wipolex/en/legislation/details/19951)

- **Width, decimal alphabet and storage.** **SOURCED.** The ETA e-commerce interface defines the TRN string as “Tax Registration Number (9 characters numbers only)”. Its examples include `123456789` and `999999999`. Canonical text retains all nine positions including zeros. There is no numeric cast, padding, issuer query or UIN validation. UIN is a separate field with its own expiry. [ETA SDK, request parameters](https://portal.eta.gov.eg/sites/default/files/2024-10/e-commerce_integration_sdk_.pdf).

- **Printed digits and grouping.** **SOURCED** as presentations. Gazette 386/2023 labels the field “رقم التسجيل الضريبي” and prints Arabic-Indic digits. The Gazette's corporate row 13 prints Orange Egypt's TRN. The company's published contract gives the identical nine digits in three hyphen-separated groups of three. The parser accepts that grouping and translates U+0660–0669 digit by digit. It does not strip arbitrary punctuation or reorder digits visually. These input conveniences do not change the compact SDK wire field. [Gazette 386/2023, ETA copy](https://portal.eta.gov.eg/sites/default/files/2023-09/karar-386-2023-payroll.pdf), [Orange Egypt public mobile contract](https://www.orange.eg/ar/Documents/Gsm-E-Contract.pdf).

- **Historical structure, series and terminal control.** **UNSOURCED** for universal restrictions (`eg-tn-control`). Article 93 names the historical tax-card field without specifying its arithmetic. The current SDK, receipt model, regulations and printed notices do not establish a first-digit allocation, checksum or conversion of legacy tax-file references. Any nine-digit series, including an unissued or mistyped number, can pass. A nonconforming historical TRN remains a possible false rejection.

The tests use SDK examples and independently constructed near misses. The offline corpus replays only the one company's historical identifier, read from the PDF image and corroborated by ETA's eReceipt decision 498/2023. [ETA decision 498, table 1](https://www.eta.gov.eg/sites/default/files/2023-08/karar-498-23.pdf) No taxpayer API was called. The SDK's illustrative payloads do not designate a public synthetic allocation for generating taxpayer numbers. Personal and corporate registrations share this format. Explicit canonical disclosure returns ASCII digits. Parsing establishes neither assignment, identity, registration, UIN validity nor tax status.

The LEXICAL_ONLY Faker draws four then five zero-padded decimal positions for ETA’s nine-character e-commerce TRN. The separate UIN, historical tax-file reference, branch code and an existing SDK transaction are unnecessary for exercising this input. The local sample carries no tax registration or receipt authority.

[source-1]: https://alhasswalawfirm.com/uploads/files/decree-1121-1995-1789186925232-202549085.pdf
