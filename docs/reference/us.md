# United States

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [United States Adoption Taxpayer Identification Number](#us-atin-provenance)
- [United States Commercial and Government Entity code](#us-cage-provenance)
- [United States Employer Identification Number](#us-ein-provenance)
- [United States Individual Taxpayer Identification Number](#us-itin-provenance)
- [United States passport numbers: qualified book formats](#us-passport-provenance)
- [United States Social Security Number](#us-ssn-provenance)
- [United States ZIP Code and ZIP+4](#us-zip-code-provenance)
- [US ABA Routing Transit Number](#us-rtn-provenance)
- [US Medicare Beneficiary Identifier](#us-mbi-provenance)
- [US NAICS 2022 national industries](#us-naics-2022)
- [US National Provider Identifier](#us-npi-provenance)
- [US paid preparer tax identification number](#us-ptin-provenance)
- [US SAM.gov Unique Entity ID](#us-uei-provenance)

<a id="us-atin-provenance"></a>

## United States Adoption Taxpayer Identification Number

**Encoded fields.** The ATIN row of [IRS Publication 4164, processing year 2026, Table 13-16](https://www.irs.gov/pub/irs-pdf/p4164.pdf#page=253) identifies “Area”, “Group” and “Serial”. `areaNumber(): string`, `groupNumber(): string` and `serialNumber(): string` preserve three, two and four digits respectively, including leading zeros. The group is always 93. A serial of 0000 is within the filing range. No adoption status or current validity follows.

`us.atin` · `Stdnum\US\Atin`

The following IRS documents were re-read on 2026-11-07. The MeF PDF table was
checked visually and by layout-preserving extraction; its serial range belongs
to the ATIN row, not the SSN row above it.

- **Nine-digit 3–2–4 format.** SOURCED. IRS, IRM 3.13.5.24(1), section dated 2022-01-01, manual transmittal 2026-10-30: “The ATIN format is in the same format as regular SSNs: XXX–XX–XXXX.” [IMF Account Numbers](https://www.irs.gov/irm/part3/irm_03-013-005).

- **Leading 9, fixed group 93, ascending serial assignment and issuing operation.** SOURCED. IRM 3.13.5.24(2)–(3) explicitly attaches these facts to ATIN and Austin Submission Processing. These are identifier-specific facts; the SSA's SSN component bans are not imported.

- **Area 900–999 and serial 0000–9999.** SOURCED for structural acceptance. IRS, *Publication 4164*, Rev 12-2025, Processing Year 2026, §13.6, Table 13-16, printed p.253 / PDF index 252, headed “Adoption Identification Numbers (ATIN)”. [MeF guide](https://www.irs.gov/pub/irs-pdf/p4164.pdf).

- **Person and Tax facets.** SOURCED. IRS [*Taxpayer identification numbers*][source-1], ATIN section, describes a temporary nine-digit number for a child pending adoption who cannot yet obtain an SSN. IRM 3.13.5.84 separately describes use for dependents and limited primary-taxpayer situations.

- **Positive-serial Faker subset.** SOURCED domain; project subset policy. The exact structural ranges above support its shape; excluding serial 0000 is a conservative project generation choice, not a parser restriction or allocation proof.

**issued-example open risk:** there is no public personal ATIN existence oracle used by
this library. The rejecting rules have primary, identifier-specific IRS sources
and independently constructed boundaries, but have not been tested against a
public issued-person corpus. No assertion of zero false negatives is made. No
real child's or synthetic number was sent to an authority.

**Allocation and status limitation:** structural acceptance of serial 0000 is
explicitly evidenced by the named MeF table, while actual zero-serial issuance
remains unconfirmed. Other syntactically accepted tuples may also be unallocated.
An ATIN can expire, be extended or be replaced by an SSN; these are administrative
facts outside timeless digit validation. The tenable range does not establish a
pending adoption, eligibility, entitlement or correct holder. Future-dated 2027
procedures elsewhere in the manual are not treated as current formation rules.

The neighbouring SSN, ITIN and EIN have their own sibling validators. The professional preparer’s [PTIN](us.md#us-ptin-provenance) also has an independent validator.
IRSN (`us-irsn`, internal processing) remains a declared coverage gap. No generic TIN
union is added. No external implementation supplied code or fixtures; no
oracle-based grade or independent-oracle agreement is claimed.

<a id="us-cage-provenance"></a>

## United States Commercial and Government Entity code

`us.cage` · `Stdnum\US\Cage`

**PASS for domestic CAGE syntax.** FAR 52.204-16(a) names the “Commercial and Government Entity (CAGE) code” and defines the domestic assignment as an identifier for a “commercial or government entity by unique location”. DLA assigns it in the United States and its outlying areas. Foreign NCAGE assignments come from national codification bureaus or the NATO Support and Procurement Agency. The domestic Registry entry is `us.cage`. UEI, EIN, contract references, DODAAC and WAWF extensions each address a different field. [FAR 52.204-16(a)–(c)](https://www.acquisition.gov/far/52.204-16)

- **Width and alphabet.** **SOURCED.** DoD MIL-STD-130N, Change 1, §3, gives domestic CAGE codes “a numeric in the first and last positions” and excludes I and O. Its four examples illustrate decimal or mixed middle positions. DLA's QPD glossary independently gives five alphanumerics, excludes both letters and requires a final digit. PHP accepts five contiguous characters and folds ASCII case. The initial and final positions must be decimal. The middle three admit 0–9 and A–Z excluding I/O. Leading zeros retain their positions. Labels and spaces lie outside the field. [DoD MIL-STD-130N, Change 1, CAGE definition](https://quicksearch.dla.mil/WMX/Default.aspx?token=5718487), [DLA QPD help, CAGE code](https://qpldocs.dla.mil/help/default.aspx).

- **Issuing period and scope.** **SOURCED** for the domestic profile of the active standard. ASSIST records revision N in December 2007, Change 1 on 16 November 2012 and validation on 26 August 2019. Revision K of 15 January 2000 already described numeric endpoints. The available evidence does not establish every predecessor's assignment policy. A separate foreign code can share the domestic spelling. Applying these positions to foreign NCAGE would reject eligible foreign codes. [DLA revision history](https://quicksearch.dla.mil/qsDocDetails.aspx?ident_number=35521), [historical DoD MIL-STD-130K §3.6](https://quicksearch.dla.mil/WMX/Default.aspx?token=199072).

- **Allocation and controls.** **UNSOURCED** for a checksum, a test reservation or any additional rejecting series rule in the FAR, DoD standard and DLA glossary. All structurally compatible values pass, including unassigned, obsolete and mistyped combinations. No endorsed generation domain was established.

DLA's own code appears beside its Columbus design activity on a published drawing. It agrees with the domestic rule. Tests use the standard's printed illustrations and separately constructed strings. No live registration, facility or holder lookup was performed. DLA maintains codes for sole proprietors as well as organizations. String conversion and JSON return canonical text. Select the masked format for display. Local acceptance proves no registration, activity, procurement eligibility, contracting authority or facility assignment. [DLA Land and Maritime drawing V62/08608C, cover](https://landandmaritimeapps.dla.mil/Downloads/MilSpec/Vid/V6208608.pdf), [PGI 204.1870-2](https://www.acquisition.gov/dfarspgi/pgi-204.1870-2-maintenance-cage-file.)

The LEXICAL_ONLY Faker draws a digit at either end and draws each of the three intervening characters from 0–9 and A–Z excluding I/O. It samples the DoD domestic spelling without querying DLA or establishing an assigned location, active facility or procurement eligibility.

<a id="us-ein-provenance"></a>

## United States Employer Identification Number

**Encoded fields.** `prefix(): string` preserves the first two digits. `serialNumber(): string` returns the following seven digits, including any leading zeros. `usesSixOrSevenMillionSeries(): bool` tests whether the first serial digit is 6 or 7. The IRS identifies “The first two digits (the EIN Prefix)” in [IRM 21.7.13.2.4](https://www.irs.gov/irm/part21/irm_21-007-013r). The same manual distinguishes online assignments and historical prefixes. The code cannot establish an office, current allocation, residence or entity type.

`us.ein` · `Stdnum\US\Ein`

Sources were re-read on 2026-11-07, including the original HTML where a search for
the paraphrase “retired” does not find the actual no-longer-available heading.

- **Nine digits, 2–7 presentation.** SOURCED. IRS, IRM 21.7.13.2.4(2), section 2026-04-30: “The system assigns a nine-digit EIN in the format NN-NNNNNNN.” [EIN assignment manual](https://www.irs.gov/irm/part21/irm_21-007-013r).

- **No current-prefix whitelist over historical numbers.** SOURCED reason to decline the narrower table; exhaustive allocation domain UNSOURCED. IRM 21.7.13.2.4.1, section 2025-05-22, describes still-operating entities with no-longer-assigned prefixes and the early-2002 prefix-69 incident, continuing filings and reinstatement. SSA's [wage-error reference](https://www.ssa.gov/employer/onlineerror.htm) separately acknowledges that its wage-report intake excludes some IRS-issued prefixes.

- **Faker prefix 20.** SOURCED. IRM 21.7.13.2.4(2) Internet row and IRS [*Valid EINs*](https://www.irs.gov/businesses/small-businesses-self-employed/valid-eins), current assignment tables.

- **Faker excludes reserved 6/7 million series.** SOURCED reserved-series distinction; project subset policy. IRM 21.7.13.2.4(3) explicitly identifies these reserved serials. Positivity and sampling only 1–5/8–9 are transparent project subset choices.

- **Primary `Tax` and maximal `Company` purpose.** SOURCED. The IRS [TIN page][source-1] identifies EIN as federal tax identification for business entities, estates and trusts; *Valid EINs* identifies the business-entity purpose. Company is the existing coarse enterprise facet, not proof of incorporation.

- **Maximal `Person` purpose.** SOURCED. The EIN assignment manual's sole-proprietor instructions state: “A sole proprietor is assigned only one EIN.” This attaches the purpose to EIN itself.

**Broad acceptance residual `us-ein-allocation-domain`: UNSOURCED.** The searched
IRS assignment manual §§21.7.13.2.4/.1, *Valid EINs*, IRS TIN page and SSA's wage
error reference establish layout, present assignment and historical exceptions;
they do not establish an exhaustive all-period structural rejection policy.
Accepting all `10^9` digit strings includes unallocated, reserved, never-allocated
and potentially other identifier-shaped values. This false-positive exposure is
explicit, and is preferable to importing a current table as a historical ban.
Closing it requires competent, complete current-and-historical allocation rules,
including exceptions. No “all prefixes were issued” assertion is made.

**Holder possibility residual `us-ein-holder-possibility`: UNSOURCED per-value
classification.** [IRM 21.7.13.2.4 and 21.7.13.5.6.5](https://www.irs.gov/irm/part21/irm_21-007-013r)
identifies a reserved 6/7 million series for trust and estate processing and
describes TEFRA accounts. This rule distinguishes series. It cannot determine
the holder of a particular nine-digit input across all issuance periods.
Registry and detection retain the maximal facets `[Tax, Company, Person]`.
A hit in the Company or Person scope can belong to a different holder class.

**issued-example limits:** bounded IRS EO-BMF records can establish that issued corporate
EINs satisfy the digit/width gate, including leading-zero values. That evidence
is not a complete historical census and does not close either residual. No
generated number or sole proprietor's identifier is queried. Register existence,
tax status and the right holder remain external.

Sibling `Ssn`, `Itin` and `Atin` validate their own distinct personal-tax
identities. The individual paid preparer’s [PTIN](us.md#us-ptin-provenance) has its own validator.
IRSN (`us-irsn`, internal processing) remains a declared coverage gap. Neither a generic TIN union nor a
value-based holder classifier is supplied. No external library supplied this
implementation or its fixtures; no oracle-based grade is claimed.

<a id="us-itin-provenance"></a>

## United States Individual Taxpayer Identification Number

**Encoded fields.** The ITIN row of [IRS Publication 4164, processing year 2026, Table 13-16](https://www.irs.gov/pub/irs-pdf/p4164.pdf#page=253) identifies “Area”, “Group” and “Serial”. `areaNumber(): string`, `groupNumber(): string` and `serialNumber(): string` preserve three, two and four digits respectively, including leading zeros. The accepted group bands differ from ATIN. The 0000 serial is in the filing range. No residence, tax or immigration status follows.

`us.itin` · `Stdnum\US\Itin`

These exact IRS sources were re-read on 2026-11-07. The PDF's named rows were
checked both visually and with layout-preserving extraction, avoiding an
accidental shift of a field from the neighbouring SSN or ATIN row.

- **Nine digits, leading 9 and a middle pair in 50–65, 70–88, 90–92 or 94–99.** SOURCED. IRS, IRM 21.2.4.3.30(3), section dated 2018-10-01: “An Individual Taxpayer Identification Number (ITIN) is a nine digit number issued by the IRS”. Its following sentence supplies the leading digit and exact groups. [Master File Accounts Maintenance](https://www.irs.gov/irm/part21/irm_21-002-004r).

- **Area 900–999, exact groups and serial 0000–9999.** SOURCED for structural acceptance. IRS, *Publication 4164*, Rev 12-2025, Processing Year 2026, §13.6 Exhibit 6, Table 13-16, printed p.253 / PDF index 252. The row is headed “Individual Taxpayer Identification Numbers (ITIN)”. [MeF guide](https://www.irs.gov/pub/irs-pdf/p4164.pdf). This is a structural intake range, not an allocation census.

- **Person and Tax facets.** SOURCED. IRM 21.2.4.3.30(3) explicitly concerns individuals required to file for US tax purposes who lack and are ineligible for an SSN. The current [IRS ITIN service page](https://www.irs.gov/tin/itin/individual-taxpayer-identification-number-itin) states its tax-processing purpose and separates work authorization and benefits.

- **Positive-serial Faker subset.** SOURCED domain; project subset policy. The documented structural ranges above support the sampled shape; excluding 0000 is a conservative project generation subset, not a validator ban or proof of allocation of every generated tuple.

**issued-example open risk:** there is no public personal ITIN existence oracle used by
this library. The rejecting rules have identifier-specific IRS sources and
specification-derived boundaries, but no public issued-person replay. No claim
of zero false negatives follows. No real individual's or synthetic ITIN was
submitted to an authority. Personal status is deliberately not tested remotely.

**Allocation/status limitation:** acceptance of all source-listed serials,
including 0000, is wider than demonstrated issuance. A particular tuple may be
unassigned, expired, inactive or revoked. Renewal/expiry depends on use and IRS
records, not a timeless digit-only ban. No additional checksum or undocumented
allocation restriction was obtained from the listed sources, and none is added.
This does not claim that the IRS publishes no further material anywhere.

SSN, EIN and ATIN are sibling types, not aliases or inferred holder categories.
ATIN's 93 group remains separate even when used in a similarly named return
field. The separate [PTIN validator](us.md#us-ptin-provenance) covers paid preparers’ P-series identifiers.
The neighbour ID `us-ptin` remains declared in the ITIN registry for compatibility.
IRSN (`us-irsn`) remains an internal-processing coverage gap. No generic TIN validator is supplied. No
external implementation supplied code or vectors; there is no oracle-ancestry
claim or CORROBORATED arithmetic debt hidden behind these SOURCED ranges.

<a id="us-passport-provenance"></a>

## United States passport numbers: qualified book formats

`us.passport` · `Stdnum\US\Passport`

The country capability is **PARTIAL**: it validates the
qualified number families below, with no claim of complete archival coverage or
actual passport validity.

`Stdnum\US\Passport` accepts a bare nine-digit number, or one uppercase ASCII
letter followed by seven or eight ASCII digits. Leading zeros are significant.
It preserves the supplied value and does not trim, uppercase, strip punctuation,
apply an E-Verify conversion, append an MRZ control or infer document dates.
Rejection reasons follow [Validation and typed failures](../development/architecture.md#validation-and-typed-failures):
the resource refusal is separate; empty or out-of-alphabet input reports
InvalidFormat before otherwise well-formed unsupported widths report InvalidLength.

The registered identifier is a sensitive document number, with the additional
Person facet because it is personal identifying information. Its corroboration
set is empty: format alone establishes no checksum, allocation, identity or
document authenticity. It identifies a document, rather than being a permanent
identifier of its holder.

1. **Modern letter plus eight digits — SOURCED.** The U.S. Department of State's
   [Design and Security of our Documents](https://travel.state.gov/en/passports/apply/help/security-design.html),
   updated 8 July 2026, describes its next generation passport **book**:
   “a perforated alphanumeric passport number on every page, which is a letter
   followed by 8 numbers.” The supplied
   [legacy page address](https://travel.state.gov/content/travel/en/passports/passport-help/next-generation-passport.html)
   redirects there. This is the book's own passport-number field, rather than a
   visa, application locator or passport-card number. The page dates introduction
   to 2021 and describes the 2026 commemorative version as retaining the security
   features. It also permits use of older designs while they remain unexpired and
   undamaged; the validator cannot assess either condition from a number.

2. **Nine numeric book numbers — CORROBORATED.** AAMVA's
   [D20 Data Dictionary 8.2, JSON edition](https://www.aamva.org/getmedia/f8eba541-9044-4e21-b7c0-046a85388c2a/D20TrafficRecordsSystemsDataDictionaryJSON-02262026.pdf),
   released 26 February 2026, section A.9.15, printed page 65 / PDF page 85,
   explicitly names the U.S. passport-number field and states:
   “Nine numeric digits - the common format for Passport Books”. It also lists
   numeric numbers for certain books issued from 2021, including emergency books.
   AAMVA publishes an administrative data dictionary, rather than the State
   Department's issuance specification. The issuer's
   [8 FAM 505.2-14, Endorsement 14 (Regular Passports)](https://fam.state.gov/fam/08FAM/08FAM050502.html)
   gives the fictional example `123456789`. These sources do not qualify an
   allocation range or a lower numeric bound.

3. **Historical letter plus seven digits — CORROBORATED.** Pennsylvania's
   [Guide for I-9 Verifiers](https://www.pa.gov/content/dam/copapwp-pagov/en/hrmoa/documents/hire-sep/hiring/documents/i-9-verifier-guide-hires-on-after-112622.pdf),
   revised 28 July 2023, page 5, labels its field as a U.S. Passport issued by the
   U.S. Department of State. Its tooltip specifies:
   “U.S. Passport contains eight characters – one letter followed by seven digits”
   and illustrates B9876543. The screen is government employment-verification
   guidance, not an issuer's complete historical specification. Its instruction
   to replace the letter with two zeros applies to E-Verify transmission; this
   library preserves the passport number itself. The source does not establish
   this family's issuance dates, allocation or every archival variant.

4. **Historical coverage gap — declared rejection boundary.** D20 A.9.15 also
   reports older expired numbers of six, seven and eight characters without
   publishing their complete grammar. The seven-digit and unspecified shorter
   alphanumeric families are outside this implementation; an eight-character
   number is supported only by the qualified letter-plus-seven family. This
   means an unsupported archival number can be rejected even though it was once
   issued. The class is not an exhaustive validator of all U.S. passport history.

5. **Allocation and card overlap — deliberately unchecked.** All 26 uppercase
   letters are permitted in the qualified letter families. No current allocation
   list, first-digit range, zero prohibition, checksum or passport-type inference
   is enforced. D20 distinguishes current book prefixes from the C-prefixed card
   family, while the issuer's book description permits a letter generally.
   Consequently C followed by eight digits is a known lexical collision: accepting
   the string does not establish that it came from a book. Passport cards are not
   independently implemented. Prefix or numeric checks used by a transmission
   service are not imported as national document-number rules.

6. **Evidence and open reality risk.** The issuer's
   [marked SPECIMEN image](https://travel.state.gov/en/passports/apply/help/security-design/_jcr_content/root/container-sn-outer/container-main/container-content/container/image.coreimg.png/1787882989159/passport-book.png)
   shows E00007734 for the fictional HAPPY TRAVELER. The numeric FAM reference and
   the Pennsylvania example are also illustrative. Their printed dates do not
   establish an actual issuance chronology. Other test inputs are synthetic
   strings constructed from the qualified grammar. No real-holder data or public
   personal existence oracle is used. Broader issued-number and historical
   coverage remains an open issued-example risk; these examples do not prove absence of
   false negatives.

**Faker and sensitive-data boundary.**

The Faker emits the modern structural family only: one uniform A–Z draw followed
by eight decimal draws, using the existing portable PRNG. Its independent Python
builder predates the implementation and supplies 32 committed seed anchors.
`now` is accepted for the shared Faker API and has no effect on this timeless
grammar. Generated strings have no allocation, nonexistence, fictitious-holder or
travel-document-validity guarantee; a synthetic string can coincide with an
issued number. The generator performs no lookup or personal-data collection.

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Exceptions retain a redacted label and a typed reason,
without retaining the supplied passport text. `value()`, `compact()` and explicit
Raw formatting disclose the complete number and require the caller's access and
storage policy. Application strings, request logs, reflection and third-party
serializers remain outside that boundary.

This national-number capability does not parse a complete MRZ. The separate
[TD3 component](travel-and-post.md#td3-passport-machine-readable-zones) checks ICAO field layout and MRZ controls without
claiming national allocation or authenticity. Neither capability performs OCR,
NFC/chip verification, biometrics or document-validity network requests.

**Oracle comparison.**

The [bounded executed comparison](../../tests/US/Passport/oracle-comparison.json)
records 20 observations and nine differences: two historical letter-plus-seven
acceptances, and seven inputs the JS oracle normalizes while this API rejects
their supplied representation. Positive, negative and known-difference controls
qualify the comparison; both loaded source identities are recorded. Reproduce
with [the country-local builder](../../tests/US/Passport/compare-pinned-js.py),
the existing pinned npm archive and a fresh external `--out` directory. It performs
no download or installation, and its temporary oracle subtree contains only the
11 transitive files needed by this module. `--check` compares the derived data;
the ordinary unit suite does not require Node or the external archive.

<a id="us-ssn-provenance"></a>

## United States Social Security Number

**Encoded fields.** The SSN row of [IRS Publication 4164, processing year 2026, Table 13-16](https://www.irs.gov/pub/irs-pdf/p4164.pdf#page=253) identifies “Area”, “Group” and “Serial”. `areaNumber(): string`, `groupNumber(): string` and `serialNumber(): string` preserve three, two and four digits respectively, including leading zeros. SSA randomization removed geographic and highest-group significance in 2011. Neither current residence nor an issue date follows from these fields.

`us.ssn` · `Stdnum\US\Ssn`

The following primary documents were re-read on 2026-11-07. Short identity
quotations establish which identifier each document describes; arithmetic or
allocation restrictions are not borrowed from a neighbouring identifier.

- **Nine numeric digits.** SOURCED. SSA, *SSN Randomization FAQs*, current page, implementation 2011-06-25: “The SSN is still comprised of nine numeric digits.” [SSA FAQ](https://www.ssa.gov/employer/randomizationfaqs.html).

- **Exclude area 000, 666 and 900–999; exclude group 00 and serial 0000.** SOURCED. The same SSA FAQ's component questions expressly state these exclusions. They apply to SSNs; no IRS e-filing test-number policy is imported.

- **No geographical/highest-group rejection after randomization.** SOURCED. The same SSA FAQ states that these significances were eliminated; earlier holders keep their numbers. The [historical issuance page](https://www.ssa.gov/employer/ssnweb.htm) expressly describes pre-2011 issuance and its historical-only scope.

- **Maximal `Person` facet.** SOURCED. SSA FAQ describes assignment to individuals and recording their earnings for benefits.

- **Additional `Tax` facet.** SOURCED. IRS, [*Taxpayer identification numbers*][source-1], current page, identifies the SSA-issued SSN as one of the TINs used in tax administration.

- **Component-based Faker domain.** SOURCED domain; project sampling policy. The permitted component ranges above establish the constructive domain. The finite mapping and sampling order are project choices, not an SSA randomization emulator.

**issued-example open risk:** no anonymous public SSA existence oracle is used or available
to this library. Employer and consent-based verification services have different
access conditions. These rejecting rules have primary issuer evidence and
specification-derived vectors, but have not been demonstrated against a public
issued-person corpus. No claim of zero false negatives follows from the document.
No real person's or generated SSN was sent to an authority.

The broader SSA structural domain is deliberate: IRS Publication 4164's extra
filing restrictions on repeated/test SSNs concern MeF acceptance, not SSA number
formation. Passing this validator therefore does not promise that a particular
tax-return submission accepts the value. Expired, replaced, misused or otherwise
inactive status is outside offline structure.

The other US personal tax identifiers are sibling `Itin` and `Atin`; business tax identification uses sibling `Ein`. The paid preparer’s P-series PTIN has its own [validator](us.md#us-ptin-provenance).
IRSN internal-processing references (`us-irsn`) remain a declared gap. There is
no generic TIN validator that collapses those separate identities. No external
library supplied this implementation or its fixtures; no oracle grade or
independent-oracle agreement is claimed.

<a id="us-zip-code-provenance"></a>

## United States ZIP Code and ZIP+4

`us.zip_code` · `Stdnum\US\ZipCode`

USPS Domestic Mail Manual 602 §1.8 names the base and extended fields. “All Post Offices are assigned at least one unique 5-digit ZIP Code.” For the expanded form it specifies “five digits, a hyphen, and four digits”. Its first five positions are the base ZIP. The four-digit suffix contains sector and segment. These are two variants of one identifier, `us.zip_code`. Both have independent evidence. The UPU lists 22162-1010 and military 09001-5275. USPS dates ZIP to 1963 and ZIP+4 to 1983. **SOURCED** for the two widths and official hyphen placement. The delivery-point barcode has additional positions and its own field. [USPS DMM 602 §1.8](https://pe.usps.com/text/dmm300/602.htm) · [UPU United States](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/usaEn.pdf) · [USPS history](https://about.usps.com/news/state-releases/fl/2009/fl_2009_1028a.htm)

The input is either five bare ASCII digits, nine bare canonical digits, or five digits, one ASCII hyphen and four digits. Separated presentation restores the hyphen only for ZIP+4. Leading zeros in both groups survive. The same grammar covers USPS military, Puerto Rican and other routed destinations. It does not establish USPS service for any territory or assignment of a given string. No ZIP/locality directory, unallocated prefix exclusions or pre-ZIP city zones enter validation. The synthetic Faker draws the variant first, then a five-digit group and, for ZIP+4, a four-digit group. Both groups are zero-padded.

<a id="us-rtn-provenance"></a>

## US ABA Routing Transit Number

`us.rtn` · `Stdnum\US\Rtn`

Each rule below is about the ABA Routing
Number itself; none imports an account-number or payment-message checksum.

* **SOURCED — identity, width, fields and series.** The ABA's
  [policy page](https://www.aba.com/news-research/analysis-guides/routing-number-policy-procedures)
  and the official registrar's
  [current policy PDF](https://risk.lexisnexis.com/-/media/files/financial%20services/articles/routing%20number%20policy_2026.pdf),
  revised **09/25**, section IV, identify the same number:
  “The Routing Number is a nine-digit number consisting of three components,
  as shown below:”. The PDF's filename is not its revision date. The four-digit
  routing symbol, four-digit institution identifier and final control are distinct
  fields. Accepted prefixes are 00–12, 21–32, 61–72 and 80. The thrift series
  remains accepted although new assignment stopped in 1985. The enum describes
  prefix classes, not an institution's present legal form, location or status.
  Section II distinguishes processor ETIs and travelers check identifiers from
  ordinary numbers. No unprinted subrange, office-digit or nonzero-body rule is
  imposed. Reserved ranges are excluded; obsolete non-par 90–91 numbers and
  eight-digit historical check forms are outside this current nine-digit API.
  Direct ABA retrieval returned 403; indexed page text and the complete registrar
  PDF were available. The older registrar v2 PDF is revised 9/20; the relevant
  structural domain is unchanged in the acquired current revision.
* **SOURCED — weighted MOD10.** Federal Reserve Bank of New York
  [circular 8203, 19 October 1977](https://fraser.stlouisfed.org/title/federal-reserve-bank-new-york-circulars-466/8203-addition-check-digit-routing-number-field-checks-496539/fulltext),
  pp1–2, specifies the routing-field control and 3,7, 1 weights, with implementation
  on 1 July 1978. The eighth data digit has weight 7; the ninth digit has weight 1.
  Thus `3(d1+d4+d7)+7(d2+d5+d8)+d3+d6+d9` must be divisible by 10. This is
  arithmetic, not Luhn. Current bank ACH specifications provide independent
  worked arithmetic; the exact citation and fixture are recorded in
  [the test source notes](../../tests/US/Rtn/README.md). The historical circular
  sources the formation rule; it does not certify today's assignments.
* **SOURCED — bounded reality evidence.** The Federal Reserve's
  [Regulation CC Appendix A](https://www.federalreserve.gov/frrs/regulations/appendix-a-routing-number-guide-to-next-day-availability-checks-and-local-checks.htm)
  and [Check Services routing guide](https://www.frbservices.org/resources/service-fees/check-key-check-routing-numbers/)
  publish specimens, including zero-leading government and special travelers
  check values. These qualify the rejecting width/prefix/control rules against
  published authority values. They are a bounded specimen check, not a census.
  Missing representative issued ETI and thrift populations remain an **open
  reality-test coverage risk**; no claim of absence of false negatives is made.
* **SOURCED — purpose and status boundary.** The
  [ABA overview](https://www.aba.com/about-us/routing-number) separates the number
  from clearing-system attributes. The Federal Reserve's
  [E-Payments Routing Directory](https://www.frbservices.org/resources/routing-number-directory/)
  is a separate, daily synchronized participation service. Its license-restricted
  dataset is not imported. No directory agreement, allocation request or bank
  lookup is needed by this library.
* **Library presentation policy.** Accept bare ASCII digits only. `Raw` preserves
  all nine characters; `Masked` redacts every character. No grouped, fractional,
  MICR-symbol or label format is invented. `Kind::Bank` describes purpose only;
  detection corroborates the checksum without asserting a live region table.
* **Qualified synthetic generation.** The ordinary 01–12 subset is policy-sourced;
  uniform prefix/body sampling is a library choice. Two portable draws select
  a prefix and six data digits, and the sourced control completes the value.
  CONTROL_CONSTRAINED means local structure and arithmetic only. No reservation,
  nonassignment, assignment, uniqueness, bank/account identity or transaction
  eligibility is promised. Explicit seeds preserve global MT state; a null seed
  consumes one global draw; clocks are ignored.
* **Independent verification.** Source-derived numeric expectations and portable
  RNG fixtures precede the PHP implementation. The committed builder imports
  neither validator nor Faker. Tests cover every prefix, every check digit,
  positional faults, width/ASCII boundaries and leading zeros. Python-stdnum is
  a development-only independent comparator, never normative, transcribed,
  linked or vendored. Its normalization policy is recorded separately from the
  strict local input contract. Actual Python 2.2 observations agree on 161 of 351
  fixture rows; the 190 differences are 186 reserved-prefix acceptances, three
  outer-whitespace acceptances and one fullwidth-zero normalization. The existing
  measured divergence register records the authority/policy distinction, and all
  earlier snapshot entries remain intact. No permanent source archive is made.

Related identities not implemented here: Canadian transit/institution numbers,
US bank account identifiers, fractional check routing notation and obsolete
non-par/internal process-control series. Existing types and detection ordering
retain their contracts.

<a id="us-mbi-provenance"></a>

## US Medicare Beneficiary Identifier

`us.mbi` · `Stdnum\US\Mbi`

`us.mbi` identifies the Centers for Medicare & Medicaid Services (CMS) production field on a beneficiary’s Medicare card. CMS calls it a “Medicare Beneficiary Identifier (MBI)” and states “The MBI has 11 characters.” CMS began the card transition in April 2018. Most transactions required the MBI from January 2020, with specific HICN exceptions. Those exceptions concern which field a transaction can carry. The SSN-based HICN, a Medicare Advantage plan member ID, a provider’s NPI and the FHIR resource ID each have a different identity. [CMS production format](https://www.cms.gov/sites/default/files/2019-12/Understanding%20the%20Medicare%20Beneficiary%20Identifier%20with%20MBI%20Format%20Update%2012%2016%202019%20Clean.pdf) · [CMS transition and exceptions](https://www.cms.gov/training-education/partner-outreach-resources/new-medicare-card/medical-beneficiary-identifiers-mbis)

- **Positions and zero.** **SOURCED.** CMS specifies the eleven roles `C A AN N A AN N A A N N`. C accepts 1–9, N accepts 0–9, A accepts ASCII A–Z except S, L, O, I, B and Z, and AN accepts either A or N. Zero can occupy positions 3, 4, 6, 7, 10 or 11. Enforcing the overview’s abbreviated 1–9 wording throughout would reject valid production syntax. The detailed table supplies the per-position rule. [CMS format table](https://www.cms.gov/sites/default/files/2019-12/Understanding%20the%20Medicare%20Beneficiary%20Identifier%20with%20MBI%20Format%20Update%2012%2016%202019%20Clean.pdf).

- **Spelling.** **SOURCED.** The canonical machine field is uppercase without separators. CMS uppercases submitted lowercase letters and prints a 4–3–4 form with ASCII hyphens. Only these two layouts are admitted. Rejecting lowercase would reject accepted inputs. Loose stripping could hide a damaged or misplaced character. [CMS format](https://www.cms.gov/medicare/new-medicare-card/understanding-the-mbi.pdf).

- **Controls and test data.** **SOURCED** for positional rules. CMS describes randomly generated, non-intelligent characters. The inspected production sources specify no checksum. CMS also describes screening offensive combinations. Its exact exclusion list is **UNSOURCED** here (`us-mbi-issuance-filter`), so a conforming string may fail the issuer’s allocation filter. A local word list would introduce unsupported rejections. The Blue Button dictionary repeats the production exclusions yet its own example includes B in position 2. A subset of Blue Button data represents synthetic accounts. The public specimen cannot broaden the production alphabet. [CMS characteristics, p. 7](https://ncvhs.hhs.gov/wp-content/uploads/2017/02/General-External-Presentation-NCVHS-022017.pdf) · [Blue Button field and example](https://bluebutton.cms.gov/data-dictionary/bene-mbi-id/) · [Blue Button synthetic data](https://bluebutton.cms.gov/data/understanding-the-data/).

**Privacy and reality.** CMS calls the MBI confidential and its MDPP guidance identifies it as protected health information. String conversion and JSON return canonical text. Select the masked format for display. Explicit raw and separated formats disclose the field. CMS publishes two conforming teaching examples. No beneficiary existence check is available to this offline contract, so issuance, current assignment, identity, coverage and eligibility remain unverified. A valid MBI can be replaced. [CMS privacy and assignment guidance](https://www.cms.gov/training-education/partner-outreach-resources/new-medicare-card/medical-beneficiary-identifiers-mbis) · [CMS MDPP guidance, pp. 6–8](https://www.cms.gov/files/document/mdpp-crosswalk-guidancepdf.pdf)

**Bounded generation.** The `SOURCE_CONSTRAINED` Faker returns only two production-conforming illustrations. CMS’s SAMPLE card and file example give `1EG4TE5MK72`. The CMS February 2017 slide explicitly marks `1EG4TE5MK73` fictitious. One inclusive local draw, 0 or 1, selects these values in the listed order. Explicit seeds preserve global MT, a null seed consumes the standard single seed draw and the clock is ignored. This fixture choice produces no arbitrary health identifiers and gives no guarantee of current nonassignment. The package reproduces the two attributed factual examples. Card artwork, beneficiary records and agency marks remain outside the package. [CMS MDPP p. 8](https://www.cms.gov/files/document/mdpp-crosswalk-guidancepdf.pdf) · [CMS presentation p. 8](https://ncvhs.hhs.gov/wp-content/uploads/2017/02/General-External-Presentation-NCVHS-022017.pdf) · [CMS reuse statement](https://data.cms.gov/provider-data/topics/long-term-care-hospitals/about-using-government-data)

<a id="us-naics-2022"></a>

## US NAICS 2022 national industries

`us.naics_2022` · `Stdnum\US\Naics2022`

US NAICS 2022 national industry of exactly 6 ASCII digits as printed in the national edition.

**Generation.** All 1,012 national catalog members in ascending code order.

`us.naics_2022` binds a field to the six-digit US national industry in the 2022 North American Industry Classification System. OMB’s final notice adopted the Economic Classification Policy Committee’s revisions for federal establishment statistics. The Census Bureau identifies the field as “National Industry: 6-digit code” and gives `441222` (Boat Dealers) as an example. The fifth digit identifies the NAICS industry and the sixth identifies the national industry. The purpose facet is `Kind::EconomicActivity`. [OMB final decisions, 86 FR 72277](https://www.census.gov/naics/federal_register_notices/notices/fr21dc21.pdf) · [Census hierarchy and example](https://www.census.gov/programs-surveys/economic-census/year/2022/guidance/understanding-naics.html)

**Reporting period.** OMB specifies reference years beginning on or after 1 January 2022. Census first disseminated data on this basis in January 2024. Its first detailed publications followed in December 2024. Individual statistical programs have their own adoption schedules. `212220` (Gold Ore and Silver Ore Mining) combined the former US codes `212221` and `212222`. The 2022 edition stays selectable for historical data. [OMB effective date](https://www.census.gov/naics/federal_register_notices/notices/fr21dc21.pdf) · [Census implementation schedule and edition changes](https://www.census.gov/library/reference/code-lists/naics/2022/implementation-timeline.html)

- **Six ASCII digits.** **SOURCED.** The US national list has one six-digit code per row. Delimiters, whitespace, two-to-five-digit ancestors, ranges and Census tabulation extensions fall outside this field. Accepting them would lose the national level or change the code. [US list](https://www.census.gov/naics/2022NAICS/6-digit_2022_Codes.xlsx) · [Hierarchy](https://www.census.gov/programs-surveys/economic-census/year/2022/guidance/understanding-naics.html).

- **US 2022 membership.** **SOURCED.** Both official files yield the same 1,012 distinct six-digit codes and titles, from `111110` to `928120`. The parser rejects an unlisted six-digit string with `InvalidComponent`. For example, Canada 2022 includes `111190` and the US list omits it. Canadian NAICS, Mexican SCIAN, other US vintages and procurement-specific derivatives each require separate authority. Successful parsing establishes catalog membership. Only independent evidence can link an establishment to its actual activity. [US codes and titles](https://www.census.gov/naics/2022NAICS/6-digit_2022_Codes.xlsx) · [US hierarchical structure](https://www.census.gov/naics/2022NAICS/2022_NAICS_Structure.xlsx) · [Statistics Canada classification](https://www23.statcan.gc.ca/imdb/p3VD.pl?CLV=1&CPV=1111&CST=27012022&CVD=1369949&Function=getVDStruct&MLV=5&TVD=1369825).

**Offline reproduction and rights.**

The source builder checks the edition and column headers, reads all national codes and titles, trims outer spreadsheet padding, and compares every pair with the six-digit rows of the separate US structure. The 2022 Manual independently reports 1,012 national industries. A review of the final OMB notice, Census reference files and NAICS announcements found no subsequent correction affecting these keys or titles. The earlier-vintage change indicator records differences from 2017. [2022 manual](https://www.census.gov/naics/reference_files_tools/2022_NAICS_Manual.pdf) · [Census reference files and announcements](https://www.census.gov/naics/)

| Census source (internal last-modified date) | SHA-256 of original |
| --- | --- |
| National codes and titles (16 November 2021) | `3e3c90d4d36d874c0fd2da22a222c794654dbfa404320304152f5317781aefb7` |
| 2022 structure with change indicator (25 October 2021) | `217c9e0d4d74e7517bc288f5f308b73aa0de5ee787976a6dd222412be28ada22` |

Run `python3 bin/generate-naics.py --sources DIRECTORY` to compare a complete offline rebuild, or add `--write` to reproduce both packaged resources. Without arguments the builder checks both immutable artifact digests. Codes and English titles are factual entries in the US edition published by the Census Bureau for OMB. Both source workbooks identify Census federal staff in their version metadata. Section 105(a) of Title 17 excludes US government works from domestic copyright protection. The package credits Census/OMB for these entries. Workbook formatting, explanatory texts and agency marks stay outside the package. [Federal copyright statute](https://www.copyright.gov/title17/92chap1.html#105) · [Attribution](../../NOTICE.md)

**Values and generation.**

`Naics2022::parse('441222')->label()` returns the edition’s English title. The national industry is the sole supported level. Canonical, raw, string and JSON forms return six-digit text. The explicit masked format hides all six digits. Bind a single-edition field to the selector or `stdnum_us_naics_2022` Doctrine type. In a mixed-classification field, retain the selector with the text. Detection uses the existing official-table corroboration rank.

`fake()` takes one inclusive index draw over all 1,012 codes in ascending order. Explicit seeds preserve the caller’s global MT state and wrap at 32 bits. Null or omitted seeds take one global seed draw. The clock has no effect. Generation selects a synthetic fixture from actual catalog members. Validation and generation read only the membership file. Run `php tests/US/Naics2022/verify-domain.php` for all one million six-digit strings, all labels and the generation population. An isolated package copy with the title resource removed can run the same verifier with `--without-labels`.

<a id="us-npi-provenance"></a>

## US National Provider Identifier

`us.npi` · `Stdnum\US\Npi`

**PASS for local structure and check digit.** CMS says “An NPI is a unique 10-digit number used to identify health care providers.” Individuals and organizations can receive NPIs, including organizational subparts. The Person and Company facets describe possible provider classes. The number carries no provider type, specialty, state or medical license. A patient identifier, EIN and taxonomy code serve separate purposes. [CMS, National Provider Identifiers](https://www.cms.gov/priorities/key-initiatives/burden-reduction/administrative-simplification/unique-identifiers/npis)

- **Body and terminal control.** **SOURCED.** CMS requires “9 numeric digits followed by one numeric check digit.” Accept exactly ten uninterrupted ASCII digits, preserving every zero. Checking the complete NPI with Luhn after prepending 80840 includes the health-card prefix's constant contribution of 24. The 15-digit card issuer identifier is a different representation and fails the NPI width check. CMS's worked example gives 1234567893. Transpositions that preserve Luhn can still pass. [CMS requirements, 23 January 2004](https://www.cms.gov/regulations-and-guidance/administrative-simplification/nationalprovidentstand/downloads/npicheckdigit.pdf), [CMS Transmittal 204, attachment 2](https://www.cms.gov/Regulations-and-Guidance/Guidance/Transmittals/Downloads/R204OTN.pdf).

- **First digit.** **SOURCED** for the initial allocation with “first digit = 1 or 2.” The same paragraph contemplates coordinating additional first digits. Current CMS program guidance retains the ten-digit structure. A universal restriction across allocation periods is **UNSOURCED**. Any initial digit passes with its matching checksum, including zero. This accepts numbers outside the published initial assignment pool. A fixed initial-series check would reject any coordinated expansion. [CMS requirements §4](https://www.cms.gov/regulations-and-guidance/administrative-simplification/nationalprovidentstand/downloads/npicheckdigit.pdf), [CMS NPI standard](https://www.cms.gov/regulations-and-guidance/administrative-simplification/nationalprovidentstand).

- **Faker.** **SOURCED** for four exact sample practitioner NPIs. CMS's Data at the Point of Care documentation supplies a public practitioner bundle for testing. One inclusive draw of 0–3 selects its entries in document order. There is no random provider enumeration, external lookup or geographic allocation. The fixed specimens do not certify nonassignment or reservation in production. [CMS DPC test instructions](https://dpc.cms.gov/api-documentation/attribution/upload-practitioners.html), [CMS sample practitioner bundle](https://github.com/CMSgov/dpc-app/blob/2e55567a042a7b0e6c42422d8c466fcfaebf09d3/dpc-web/public/practitioner_bundle.json).

The official worked example, sandbox records and synthetic near misses test local validation. No provider or patient register was queried. Assignment, current status and professional credentials remain unverified. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

<a id="us-ptin-provenance"></a>

## US paid preparer tax identification number

`us.ptin` · `Stdnum\US\Ptin`

Current IRS P series with eight decimal positions. IRS filing-field S inputs have a separate scope.

**Generation.** Generate P and eight padded digits under IRS Publication 5378. As a library choice, omit the two all-zero and all-nine serials used as sentinels in return processing. This exercises preparer field formatting and grants no authority to prepare returns.

**PARTIAL.** The IRS issues a PTIN to the individual who prepares US federal tax returns for compensation. Form W-12 is the “IRS Paid Preparer Tax Identification Number (PTIN) Application and Renewal”. The Tax and Person facets describe the individual preparer. The firm's EIN, the preparer's SSN/ITIN and a volunteer site's identification number are separate. Renewal operates by calendar year. Local validation cannot establish whether a PTIN is currently active. [IRS Form W-12, October 2026](https://www.irs.gov/pub/irs-pdf/fw12.pdf), [IRS application and renewal FAQs](https://www.irs.gov/tax-professionals/frequently-asked-questions-ptin-application-renewal-assistance)

- **Current P series.** **SOURCED.** IRS Publication 5378 states “The PTIN must start with the letter P, followed by eight digits.” The issuer's renewal form preprints P. The publication illustrates lowercase p in its registration screenshot. Accept compact ASCII P or p plus eight decimal digits. Preserve all decimal positions and return uppercase P. Wrong-width, punctuated and numeric-only preparer fields fail. [IRS Publication 5378, p.7](https://www.irs.gov/pub/irs-pdf/p5378.pdf), [Form W-12](https://www.irs.gov/pub/irs-pdf/fw12.pdf).

- **S and historical scope.** **SOURCED** for return processing of S, **UNSOURCED** for historical issuance of S as the paid preparer's own PTIN. IRM 3.24.38 describes both P and S in a transcription field, yet separately describes an IRS-assigned preparer number beginning with P. Publication 5378 distinguishes the S-plus-eight volunteer site ID (SIDN). The current validator excludes S. A prior individually assigned S series, if substantiated, would fall outside its scope. The 2011 transition altered the application/renewal requirement and provides no historical S allocation. [IRM 3.24.38, Taxpayer Identification Numbers and Preparer's TIN](https://www.irs.gov/irm/part3/irm_03-024-038), [IRS 2011-3, Notice 2011-6](https://www.irs.gov/irb/2011-03_IRB), [Publication 5378](https://www.irs.gov/pub/irs-pdf/p5378.pdf).

- **Return interfaces and allocations.** **UNSOURCED** for a universal leading-zero rule, forbidden numeric serials or checksum. Some return-processing manuals reject zero/nine sentinels or instruct clerks to key O as zero, pad missing characters with periods or truncate illegible submissions. These are form-specific input procedures. P00000000 and P99999999 pass local syntax, letters in the serial and transcription placeholders fail. The 2026 MeF release page lists schema versions supplied through the registered repository. Filing acceptance, assignment and current status require separate evidence. [IRM 3.12.16, field 01-J](https://www.irs.gov/irm/part3/irm_03-012-016r), [IRM 3.24.38](https://www.irs.gov/irm/part3/irm_03-024-038), [IRS MeF 2026 schemas and business rules](https://www.irs.gov/tax-professionals/tax-year-2026-modernized-e-file-schema-and-business-rules-for-individual-tax-returns-and-extensions).

Publisher examples and synthetic strings exercise format and disclosure. No live tax/preparer lookup was performed. The cited issuer materials supply no qualified reusable allocation for generating individual preparer identities. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate P and eight padded digits under IRS Publication 5378. As a library choice, omit the two all-zero and all-nine serials used as sentinels in return processing. This exercises preparer field formatting and grants no authority to prepare returns. 1 decimal draw, 1–99999998, padded to eight digits after P. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="us-uei-provenance"></a>

## US SAM.gov Unique Entity ID

`us.uei` · `Stdnum\US\Uei`

**PARTIAL.** The General Services Administration's Integrated Award Environment identifies the field as “The Unique Entity ID (SAM)”. Its FAQ says “All entities, no matter their location, will use the Unique Entity ID (SAM)”. US is the issuing scope. The Company and Person facets accommodate organizations and individual recipients. An entity can obtain the ID without completing federal-award registration. DUNS was the former identifier of record until the transition on 4 April 2022. EIN, CAGE/NCAGE and the four-character EFT indicator belong to separate fields. [GSA stakeholder FAQ](https://www.gsa.gov/system/files/To_Publish_-_FAQs_from_Unique_Entity_ID_Forum.pdf), [GSA transition fact sheet](https://www.gsa.gov/system/files/UEI_External_Fact_Sheet.pdf)

- **Alphabet and length.** **SOURCED.** The GSA technical specification calls it a “12-character, alphanumeric value” and specifies case-insensitive comparison. It excludes I and O, a leading zero, and any run of nine decimal digits, including one ending at the control. Preserve zero elsewhere. Uppercase is the compact and explicit raw format. A space, hyphen or EFT suffix fails. Omitting these checks admits known malformed numbers. The rules apply to SAM identifiers issued during the DUNS transition as well as later ones. [GSA technical specification, archived December 2022](https://web.archive.org/web/20221204191620/https://www.gsa.gov/about-us/organization/federal-acquisition-service/office-of-systems-management/integrated-award-environment-iae/iae-systems-information-kit/uei-technical-specifications-and-api-information), [IRS Publication 4883, p. 53](https://www.irs.gov/pub/irs-pdf/p4883.pdf).

- **Twelfth position.** **SOURCED.** GSA identifies a checksum over the first eleven characters. Its released verification function supplies the arithmetic. Multiply each uppercase ASCII code by its one-based position, reduce each product modulo ten and sum the residues. If the result has multiple digits, repeat on its decimal digits with the same one-based weights, using their numeric values. The single remaining digit must equal position twelve. A substitution at position ten can be undetectable because its weight is ten. [GSA TTS implementation](https://github.com/GSA-TTS/uei-js/blob/059e8c75b5a502da206ece0062ed5b758fc647f2/uei.js), [GSA TTS check cases](https://github.com/GSA-TTS/uei-js/blob/059e8c75b5a502da206ece0062ed5b758fc647f2/test.js).

- **Allocation.** **SOURCED** for GSA's stated objective of avoiding CAGE-format collisions in the first five characters. A specific rejection predicate, an allocation table and cross-period series constraints are **UNSOURCED** in the specification, agency FAQ and GSA TTS procedure. The validator accepts syntactically compatible prefixes including unallocated ones. Reconstructing a CAGE blacklist would risk rejecting awarded UEIs.

GSA's November 2021 forum, slide 27, displays the assigned UEI of its demonstration company. That example agrees with the independent arithmetic. In the static SAM Entity Management API documentation 18 of 19 distinct twelve-character example values under the exact JSON key `ueiSAM` also agree. One example in a masked sample response is a TST-prefixed placeholder with nine consecutive digits and a mismatched check digit. These are documentation examples, with no claim that every payload records production issuance. Public regression inputs use the named demonstration and synthetic cases. [GSA training illustration](https://www.gsa.gov/system/files/Nov_3_2021_Stakeholder_Meeting.pdf), [GSA Entity Management API](https://open.gsa.gov/api/entity-api/)

The demonstration, example responses and validation tests supply no designated generation series. The native Faker draws the eleven body characters in order, using 0–9 and A–Z excluding I/O. It excludes zero at position one and draws a letter at position five. Every nine-position window intersects position five, including the window ending at the control. The fifth letter also differs from the numeric endpoint of domestic CAGE under DoD MIL-STD-130N. This local subset does not claim to implement GSA’s unpublished allocation exclusions. The last decimal digit follows the GSA arithmetic. Allocation, uniqueness, legal domicile, registration status, eligibility and holder identity require separate evidence. No lookup was made. String conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the value. Authority originals remain private.

## Drug package codes

FDA National Drug Code has no selector in the registry. A future implementation needs to preserve the labeler, product and package fields, distinguish the three historical ten-digit layouts from the reimbursement field and account for the uniform 6–4–2 transition effective 7 March 2033, including older labels and exceptions. [FDA transition](https://www.fda.gov/drugs/electronic-drug-registration-and-listing-system-edrls/national-drug-code-format)

[source-1]: https://www.irs.gov/tin/taxpayer-identification-numbers-tin
