# Pakistan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Pakistani Computerised National Identity Card number](#pk-cnic-provenance)
- [Pakistani National Tax Number](#pk-ntn-provenance)
- [Pakistani ordinary passport numbers](#pk-passport-provenance)
- [Pakistani postcode](#pk-postcode-provenance)

<a id="pk-cnic-provenance"></a>

## Pakistani Computerised National Identity Card number

`pk.cnic` · `Stdnum\PK\Cnic`

**Encoded fields.** The [FBR jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/pakistan-tin.pdf) describes a 13-digit CNIC. Its text gives five locality digits, “Next 7 digits” for a family number and a final marker. The diagram shows one fewer middle position. The written widths agree with NADRA’s grouping. `localityCode(): string` preserves only the first five digits (CORROBORATED). The canonical number remains available. There is no separate family accessor or inference about relationships or residence. FBR’s parity account covers endings 1–9, while the NADRA renewal illustration ends in zero. Sex comparisons remain unavailable pending NADRA allocation rules covering each adult CNIC variant and issue period, including exceptions and reissues.

Adult NADRA citizen number in compact or printed form. No location lookup or checksum test.

**Generation.** Use the geographic field 12345 from the NADRA renewal illustration for the adult CNIC. Draw the seven-position family field and terminal 1–9 for the published 5–7–1 layout. The sample describes neither a particular family nor a holder’s sex or residence.

**PARTIAL.** `pk.cnic` names the citizen number on the adult CNIC, including the Smart CNIC. NADRA identifies the “Computerised National Identity Card (CNIC)” as its document under sections 9 and 10 of the NADRA Ordinance 2000 and distinguishes Teslin, smart and QR-code versions. The application reads the citizen number. It cannot determine the card design or whether a particular credential exists. [NADRA CNIC](https://www.nadra.gov.pk/identityDocument/cnic)

**Sources, scope and cost of the rules.**

- **Decimal width.** SOURCED. Pakistan’s FBR describes the identifier as “13 digits Computerized National Identity Card (CNIC)”. The NADRA renewal guide shows the same citizen number on its Smart ID Card Renewal screen. Retain all 13 ASCII digits as text.

- **Input presentation.** SOURCED. NADRA's own guide shows five, seven and one digit separated by two ASCII hyphens. FBR's Iris FAQ describes the citizen ID for an individual Pakistani as “13-digits CNIC/NICOP (without dashes)”. The compact form is canonical; accept this or exactly the two printed separators.

- **Application purpose.** SOURCED. FBR uses the CNIC as the NTN/registration number of an enrolled individual. Primary Person and secondary Tax follow Registry and detection. Companies and associations receive distinct seven-digit numbers. A successful parse does not imply enrolment.

- **Allocation and terminal digit.** UNSOURCED for a universally rejecting allocation rule (`pk-cnic-allocation`). The jurisdiction-supplied TIN sheet, section II, describes five geographic positions, seven family positions and a terminal digit. Its terminal list is 1–9, whereas NADRA's illustrative renewal number ends in zero. The comparison provides no issuer rule for rejecting zero or treating this digit as a checksum. The marker reading adds no series or parity restriction.

The tax sheet's parenthetic placeholder has the wrong number of Xs; the text says thirteen, its itemized components total thirteen, and the issuer image shows five/seven/one. The same number can appear in other NADRA settings. A lexical match cannot establish eligibility for NICOP, POC, a juvenile card, CRC or a historical manual NIC. These are distinct documents. Old manual numbers are outside this contract. [NADRA renewal guide, printed pp.4 and 9](https://www.nadra.gov.pk/assests/downloadsPdf/renewal-guidelines.pdf), [FBR registration guidance](https://fbr.gov.pk/categ/register-income-tax/51147/30846/71148), [FBR Iris FAQ](https://e.fbr.gov.pk/SOP/IRIS/Iris_FAQs.pdf), [Pakistan's TIN information, sections I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/pakistan-tin.pdf)

**Reality and privacy.**

The focused fixtures use the NADRA renewal screen illustration, the Foreign Ministry's explicitly labelled CNIC format example, and the Health Ministry's all-zero CNIC input placeholder. The zero placeholder exercises preservation of leading zeros and illustrates the scope of a format-only result. None supplies evidence of an assigned CNIC. Spaces, alternate dash characters, misplaced separators and non-ASCII digits fail. This input boundary can reject a transcription that a person could normalize manually. [Foreign Ministry form layout](https://portal-attestation.mofa.gov.pk/register), [Health Ministry CNIC field](https://portal.cmu.gov.pk/itn/)

All 13-digit strings pass locally, including unallocated locations, family sequences and example placeholders. Detection adds no corroboration dimension. No live personal-identity oracle was used. Whether all historic CNIC series fit the envelope remains an open false-negative risk. String conversion and JSON return canonical text. Select the masked format for display. It claims no validity of the physical document, identity, family, gender, issuance, tax status or nonassignment.

**Native generation.** Use the geographic field 12345 from the NADRA renewal illustration for the adult CNIC. Draw the seven-position family field and terminal 1–9 for the published 5–7–1 layout. The sample describes neither a particular family nor a holder’s sex or residence. 2 decimal draws after 12345, 0–9999999 padded to seven digits, then 1–9. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="pk-ntn-provenance"></a>

## Pakistani National Tax Number

**Related fields.** For [numeric ITRS reporting](../guide/asia-and-africa.md#reporting-fields-in-hong-kong-and-pakistan), the State Bank’s 6 June 2012 circular requires the check digit. Pass it separately to `toNumericItrs()`. It cannot be recovered from the parsed base. The eight-digit numeric route excludes alphanumeric assignments.

`pk.ntn` · `Stdnum\PK\Ntn`

Seven ASCII alphanumeric FBR NTN positions, with an optional decimal reporting digit.

**Generation.** Generate the seven-digit company/AOP base of the FBR registration number. Preserve leading zeros. The separate reporting check and SBP alphanumeric route are outside this subset.

**PARTIAL.** `pk.ntn` covers the independently assigned series by Pakistan’s Federal Board of Revenue (FBR), including earlier individual registrations. Its primary purpose is Tax, with Person and Company facets. FBR says “NTN or Registration Number for AOP and Company is the 7 digits NTN received after e-enrollment.” AOP means association of persons. FBR’s TRF-01 form distinguishes the current NTN, incorporation/registration number, individual CNIC/passport and registration for sales tax. Customs Rules 423(1)(vii) identifies the Free Tax Number (FTN) as a number issued to people exempt from holding an NTN. Numeric strings alone cannot distinguish all these registers. [FBR registration basics](https://fbr.gov.pk/categ/register-income-tax/51147/30846/71148), [FBR TRF-01 V2](https://download1.fbr.gov.pk/docs/201436113362917finaltrf-01form.pdf), [Customs SRO 174(I)/2013](https://download1.fbr.gov.pk/SROs/20133816311574212013SRO174.pdf).

- **Seven-position base.** **SOURCED for the numeric profile.** The Pakistan jurisdiction sheet identifies the FBR-issued seven-digit company/AOP field. FBR’s digital invoice technical specification displays the NTN example 1234567 separately from CNIC. Its v1.12 test specification supplies a company example beginning with zero. Seven digits, including leading zeros, form the numeric profile. No assignment-prefix or all-zero rejection is qualified. A fabricated serial, FTN or coincident incorporation number can pass. [Pakistan jurisdiction sheet, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/pakistan-tin.pdf), [FBR digital invoice v1.2.2, §3.1](https://download1.fbr.gov.pk/Docs/2024223112430432TechnicalSpecificationDigitalInvoicing1.2.2.pdf), [FBR digital invoicing API v1.12, §5](https://download1.fbr.gov.pk/Docs/20257301172130815TechnicalDocumentationforDIAPIV1.12.pdf).

- **Printed and reporting suffix.** **SOURCED.** TRF-01 marks a separate check digit, and FBR’s Annex C illustrates the field with 9999999-9. The State Bank of Pakistan (SBP) dates the addition of a check digit to January 2011 and requires eight digits without separators in ITRS foreign exchange returns. The bank reporting example 01234567 preserves the initial zero. Accept the base alone, the base plus one terminal decimal digit, or the exact hyphen before that digit. Canonical output retains the seven base characters. Callers needing an eight-digit bank report must retain their source control. [FBR Annex C](https://download1.fbr.gov.pk/Docs/2012817138574772return.pdf), [SBP ITRS circular, 6 June 2012](https://www.sbp.org.pk/circulars/ref-no-dsdwcd-3-9-2012-611), [SBP depositor reporting annex, p. 10](https://www.sbp.org.pk/dpc/2019/CL-01-Annex-B.pdf).

- **Suffix formula.** **UNSOURCED** for rejection, `pk-ntn-control`. The issuer form, invoice specifications and SBP reporting circular specify fields or transmission. They supply no general issuance equation or exceptional remainder rule. A wrong decimal suffix passes.

- **Alphabet and earlier issues.** **SOURCED for SBP reporting**, **CORROBORATED** for the seven-position ASCII envelope, `pk-ntn-alphabet`. SBP’s 14 January 2022 circular explicitly states, “The ADs can now enter NTN in alpha numeric format where required.” FBR’s invoice field is typed alphanumeric, with seven-digit examples. Accept ASCII letters and digits in the seven-character base, preserving supplied case. Neither publication establishes where FBR allocates letters or how it compares letter case. This permissive rule accepts unallocated sequences and apparent foreign document numbers. FBR’s predecessor recognised old certificates during the 2002 transition without specifying their grammar. [SBP ITRS circular, §5](https://www.sbp.org.pk/circulars/ds-its-gen-000577-22), [CBR Circular 03/2002](https://download1.fbr.gov.pk/Docs/2010121101216519532002cir3.htm), [practitioner’s reported letter-prefix profile, Pakistan entry](https://www.thomsonreuters.com/content/dam/helpandsupp/en-us/Topics/os-determination/files/content-updates/2026/june/intl-2026-06-1-june-reg-masks-in-determination.pdf).

From tax year 2015 the registered individual’s CNIC serves as their NTN. That 13-digit route already has the `pk.cnic` contract and Tax facet. The jurisdiction sheet names a further route for non-resident individuals without a CNIC who use their passport number. Neither route issues another seven-digit FBR number. STRN is the sales-tax registration, SECP incorporation and FBR registration are separate actions. [FBR Circular 2/2015, para. 29](https://download1.fbr.gov.pk/Docs/2015727872122869CircularNo.02of2015.pdf), [SECP registration explanation](https://www.secp.gov.pk/for-investors/ease-of-doing-business/starting-a-business/).

The examples and synthetic single-field changes test the specified formats offline. No taxpayer records were queried. Issuance and all historical allocations remain untested. FBR allocates the base, and the numeric examples supply no general-purpose fictional series or forward control rule. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate the seven-digit company/AOP base of the FBR registration number. Preserve leading zeros. The separate reporting check and SBP alphanumeric route are outside this subset. 1 decimal draw, 0–9999999, padded to seven digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="pk-passport-provenance"></a>

## Pakistani ordinary passport numbers

`pk.passport` · `Stdnum\PK\Passport`

Two uppercase ASCII letters followed by seven decimal digits in the ordinary 2017 model and a corroborated receiving envelope.

**Generation.** Fixed AB followed by seven ordered decimal draws.

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `pk.passport` accepts nine bare
ASCII bytes, `[A-Z]{2}[0-9]{7}`, preserving all zeros. Pakistan's government
registration specification and the published composition of the 2017
ordinary machine-readable model support this lexical representation.
**LEXICAL_ONLY** generation fixes the illustrated `AB` and draws seven
decimals. An accepted number carries no model or series assignment.

**Source identity and scope.**

- Pakistan's Directorate General of Immigration & Passports names the
  “Ordinary Passport” for citizens travelling abroad and distinguishes
  official, diplomatic and emergency documents. The 12 May 2008 MRP
  operating procedure §5(d) names the previous passport number during
  re-issuance. The issuer lists the CNIC/NICOP and passport number separately
  in passport policy enquiries. None supplies a prefix or renewal-digit
  algorithm. [DGI&P passport policy](https://dgip.gov.pk/passport/),
  [types, modified 23 October 2026](https://dgip.gov.pk/passport/types.php),
  [MRP procedure](https://www.dgip.gov.pk/downloads/SOP%20-%20Issuance%20of%20Passport.pdf),
  [passport policy enquiry fields](https://dgip.gov.pk/contactus/contact.php).
- Belgian document examiners identify PAK-AO-02004 as an ordinary passport
  for Pakistani nationals, approximately May 2017. On the biodata page they
  label the numbering **“passport number”** and give **“Composition:
  AANNNNNNN”**. This is a published field description separate from the
  specimen, the document version and the external catalogue reference.
  [PRADO ordinary model 02004](https://www.consilium.europa.eu/prado/en/PAK-AO-02004/index.html).
- Independently, Pakistan Scientific and Technological Information Centre's
  National Scientists Directory accepts a “Pakistani passport number” for
  overseas Pakistanis. Its registration instructions say “A passport number
  is two letters and seven digits.” The acquired client-side specification is
  `/^[A-Za-z]{2}\d{7}$/` and its illustration is `AB1234567`. The alternative
  NICOP branch requires the CNIC-like 5–7–1 digit groups. The form accepts
  lower-case keyboard input. The library exposes the uppercase ASCII
  representation and preserves the literal input. This independent receiving
  contract supplies neither issuance records nor a list of allocated prefixes.
  [National Scientists Directory, inspected 24 November 2026](https://www.pastic.gov.pk/scientist/signup.aspx).
- The ordinary 02001 (2004) and 02002 (2009) pages identify the MRP models.
  The latter describes an “A series” and changed laminate. The 02003 model
  of approximately October 2013 describes a “C series”. Its biodata section
  has **both** ANNNNNNN and AANNNNNNN compositions, without attaching the
  passport-number caption to either in that section. This corroborates the
  presence of the latter pattern but cannot on its own distinguish passport
  and booklet numbering. Model series letters never constrain national
  passport-number prefixes. Exact assigned-number formation across the three
  earlier generations remains open. [PRADO 02001](https://www.consilium.europa.eu/prado/en/PAK-AO-02001/index.html),
  [02002](https://www.consilium.europa.eu/prado/en/PAK-AO-02002/index.html),
  [02003](https://www.consilium.europa.eu/prado/en/PAK-AO-02003/index.html).
- PRADO identifies ordinary 02005 with an integrated biodata card and an
  approximate first issue in October 2022. DGI&P dates the ceremonial
  inauguration to 30 March 2022 and distinguishes the official/diplomatic
  soft launch from nationwide field-office availability on 16 August 2023.
  Its chip description separately mentions a unique identification number.
  Neither account supplies a character-by-character ordinary ePassport
  rule. The public record therefore distinguishes receiving coverage from
  an exhaustive claim about 2022–2026 electronic issuance.
  [PRADO 02005](https://www.consilium.europa.eu/prado/en/PAK-AO-02005/index.html),
  [DGI&P ePassport, updated 23 October 2026](https://dgip.gov.pk/eServices/epassport.php).

**Rule grades, construction and costs.**

- **Nine positions, two letters then seven decimals.** SOURCED for the named 2017 field, independently CORROBORATED by PASTIC. ASCII uppercase is the bounded lexical representation. The decimal range preserves leading zeros.

- **Every prefix is allocated, the last digit counts renewals, all models share a sequence.** UNSOURCED as issuer rules. No series exclusions, serial floor, renewal arithmetic or checksum are enforced.

- **Fixed AB plus seven decimal draws.** CORROBORATED lexical subset. The independently acquired receiving specification gives both the general positions and this illustrative prefix. Neither the example nor repeated generation promises an allocated or unassigned number.

The public PRADO text was inspected. Direct PRADO
retrieval returned HTTP 403, so its specimen images were not used as an
independent witness. The DGI&P text was inspected through the web reader.

A matching value can belong to an unallocated series, another document class
or an unrelated scheme. Genuine historical, electronic or later families can
fall outside this envelope. No personal issued-population reality test or
existence oracle was available. CNIC, NICOP, booklet number, application
tracking reference and the adjacent MRZ digit remain separate. Offline
parsing and generation establish no issuance, assignment, nonassignment,
authenticity, uniqueness, holder identity, status, expiry or travel eligibility.

<a id="pk-postcode-provenance"></a>

## Pakistani postcode

`pk.postcode` · `Stdnum\PK\Postcode`

Pakistan Post publishes delivery and non-delivery tables under “POST CODE” and a separate “POST CODE OF ATTACHED BRANCH OFFICES” column. Islamabad GPO has 44000 and attached branches use 44001. Non-delivery entries 09001 and 08911 retain their leading zeros. The UPU identifies the field as “Postcode” and prescribes “5 digits to the right of the locality name”. **SOURCED** for five contiguous ASCII digits. [Pakistan Post, post codes](https://www.pakpost.gov.pk/postcodes.php) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pakEn.pdf)

**Contract and limits.** `pk.postcode` stores all five digits. The dash on the address line separates locality and postcode. The parser leaves routing district, delivery status, attached branch and office assignment unchecked. There is no conversion from another national identifier or retrospective office validation. The lexical Faker pads one draw from 0–99999 and may produce an assigned code.
