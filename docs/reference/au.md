# Australia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Australian Bank State Branch number](#au-bsb-provenance)
- [Australian Business Number](#au-abn-provenance)
- [Australian Company Number](#au-acn-provenance)
- [Australian passport numbers: the documented structural envelope](#au-passport-provenance)
- [Australian postcode](#au-postcode-provenance)
- [Australian Registered Body Number](#au-arbn-provenance)
- [Australian Tax File Number structural validation](#au-tfn-provenance)

<a id="au-bsb-provenance"></a>

## Australian Bank State Branch number

`au.bsb` · `Stdnum\AU\Bsb`

**Encoded fields.** `branchCode(): string` returns the three digits after the optional dash. [AusPayNet’s 2017 MICR specification §3.1.4](https://auspaynet.com.au/sites/default/files/2017-10/MICR%20Technical%20Specifications.pdf) identifies the “BSB Field” and “three-digit Branch identifier”. Institution codes vary in length. Keep the whole BSB for routing and directory lookup.

**PASS** for the lexical BSB. ASIC defines it as “A six-digit number that identifies a specific branch of a bank or other financial institution within Australia.” HVCS also covers a system where an account is held. Identifying an individual Australian bank account requires its separate account field. AusPayNet administers BSB allocation. [ASIC MoneySmart glossary](https://moneysmart.gov.au/glossary/bsb), [AusPayNet BECS Regulations v028, §15.2](https://auspaynet.com.au/sites/default/files/2026-10/BECS_Regulations%20Version%20028%20-%20Effective%201%20October%202026_0.pdf)

- **Six decimal positions.** **SOURCED.** AusPayNet's High Value Clearing System procedures require “6 numeric digits i.e. without hyphen” for the BSB in the electronic account field. The illustrated value has a leading zero and a written hyphen between digits three and four. Both spellings compact to six digits. Other spacing and punctuation fall outside these forms. The account field following the BSB is separate. [AusPayNet HVCS Procedures v048, Annex F](https://auspaynet.com.au/sites/default/files/2026-11/HVCS%20Procedures%20-%20Version%20048%20-%20Effective%2016%20November%202026.pdf).

- **Institution and branch.** **SOURCED.** The 2017 MICR specification §3.1.4 describes a two- or three-digit institution code, a three-digit branch identifier and a dividing dash. For a two-digit institution code, digit three *usually* indicates the state. BECS §15.2 provides for reallocation after acquisitions and mergers. Neither field supports a universal state-digit rejection or reliable geography inference. [MICR Technical Specifications v3.3.2, §3.1.4](https://auspaynet.com.au/sites/default/files/2017-10/MICR%20Technical%20Specifications.pdf), [BECS Regulations v028](https://auspaynet.com.au/sites/default/files/2026-10/BECS_Regulations%20Version%20028%20-%20Effective%201%20October%202026_0.pdf).

- **Control, status and generation.** **UNSOURCED** for a BSB-wide checksum, permanent assigned-code list or safely unallocated generation range in the reviewed MICR, HVCS and BECS rules. The lexical validator accepts structurally valid inactive and unissued numbers. Restricting acceptance to today's published directory could reject old registrations. The official directory is refreshed monthly. [AusPayNet BSB directory guidance](https://bsb.auspaynet.com.au/).

The 2025 HVCS procedures give the same compact and hyphenated forms in Annex F. The qualified scope covers those six-digit representations across the documented periods. Earlier or differently presented routing references are outside it. No directory records or live searches are used. Canonical text is available through the ordinary value accessors. String conversion and JSON return canonical text. Select the masked format for display. Source originals retain their own rights. [AusPayNet HVCS v046](https://auspaynet.com.au/sites/default/files/2025-11/HVCS%20Procs%20-%20Version%20E046%20-%20Effective%2024%20November%202025.pdf)

The LEXICAL_ONLY Faker draws 0–999999 and pads to the six numeric positions of the HVCS field. It constructs no account and makes no claim about an institution, state, directory entry or routability.

<a id="au-abn-provenance"></a>

## Australian Business Number

`au.abn` · `Stdnum\AU\Abn`

Parsing requires all eleven ASCII digits and checks the ABR equation. [`Abn::fromRegistrationNumber()`](../guide/americas-and-australia.md#australian-company-and-registered-body-numbers) can calculate the leading pair for an ACN or ARBN when only one pair works. If two pairs work, supply the actual pair or the factory returns `null`.

**Generation.** Nine-digit body residue 11..88; unique decimal leading pair 99-residue.

- **Eleven decimal digits and two leading controls over a nine-digit body.** SOURCED. ABR, *Format of the ABN*, undated, retrieved 2026-11-07; identifier sentence quoted above. Current published verification domain, with no invented allocation cutoffs.

- **First-digit decrement; weights `10,1,3,5,7,9,11,13,15,17,19`; modulus 89, remainder zero.** SOURCED. Same ABR page, verification steps and positional table. The complete congruence is enforced, including both arithmetic solutions where two exist.

- **Leading pairs 00–09.** **UNSOURCED** as an allocation rule. The ABR verifier directs users to “Subtract 1 from the first (left-most) digit”. For a zero, the library counts the resulting −1 in the weighted sum. This accepts potentially unassigned pairs. For example, synthetic ACN `000000019` satisfies the equation with both `00` and `89`. [`Abn::fromRegistrationNumber()`](../guide/americas-and-australia.md#australian-company-and-registered-body-numbers) therefore requires the supplied pair to return a value for that body. Discarding `00` would silently select `89` without allocation evidence.

- **Strip ASCII whitespace; native `2 3 3 3` grouping; Masked retains only the first and final characters.** Project policy. Presentation tolerance consistent with ABR's spaced example; the grouping is presentation, not issuance evidence. Labels, prefixes, hyphens and other punctuation are not stripped.

- **Format precedes width, which precedes checksum; over-128-byte input is refused first.** Project policy. Tier-0 reason order; Validation and typed failures's shared `InputBound` refusal, not a national invalidity claim. Exceptions preserve the caller's input through `forInput`; Privacy and disclosure applies.

- **No mandatory ACN checksum, first-digit/holder whitelist, GST, activity or cancellation gate.** Project policy bounded by SOURCED identity. ABR verifier; ASIC's conditional ABN/ACN explanation; [ABN Lookup FAQ](https://abr.business.gov.au/FAQ/ABNLookup) exposes ABN status and GST registration as separate fields. Structural acceptance includes unallocated values and cannot establish those external facts.

- **Generate only residues 11–88 and unique pair `99-r`.** SOURCED equation; project subset. Mathematical restriction inside the ABR equation. The alternative-pair allocation choice for residues 0–10 remains unqualified; excluded only from generation.

- **Tax facet.** SOURCED purpose. ABR, [Applying for GST, PAYG and other registrations](https://www.abr.gov.au/business-super-funds-charities/applying-other-registrations/applying-gst-payg-and-other-registrations), modified 15 October 2025, ties the named ABN application to tax registrations and explains PAYG withholding for businesses not quoting their ABN. GST registration is separate, so no Vat facet follows.

- **Maximal Company facet.** SOURCED purpose. ABR, [Companies and other entities](https://www.abr.gov.au/business-super-funds-charities/applying-abn/abn-entitlement/companies-and-other-entities), modified 12 August 2026, expressly entitles ASIC-registered companies to an ABN and lists other incorporated entities.

- **Maximal Person facet.** SOURCED purpose. ABR, [Sole trader](https://www.abr.gov.au/business-super-funds-charities/applying-abn/abn-entitlement/sole-trader), modified 14 November 2022: “Individuals carrying on an enterprise are entitled to an Australian business number (ABN).” This is holder possibility, not a per-value classifier.

- **Per-value holder classification (`au-abn-holder-possibility`).** UNSOURCED; no discriminator enforced. ABR verifier, [entity types](https://abr.business.gov.au/Help/EntityTypeList), FAQ and ASIC identity guidance were searched. The type can belong to a person or an organisation, but the digits do not provide a sourced classifier. Consequently all structurally accepted values can appear in both Company and Person scopes; that is a possibility, not holder proof.

**Related identifiers and disposition.** ACN and ARBN have separate sibling types
and stable IDs. TFN, WPN, director ID, ARSN and ARFN remain outside this type;
the first three have different purposes and the last two identify registered
schemes/funds. No ABN rule is borrowed for them. ABN GST registration is a
separate register status, not a second checksum-bearing ABN class.

**Limits.** Structural validity cannot determine registration, current status,
GST status or holder class. The public legal-organisation sample does not
include personal ABN holders. Validation against that population remains unverified. General forward-pair allocation remains a generation evidence gap.

The Australian Business Register's [Format of the ABN](https://abr.business.gov.au/Help/AbnFormat)
names the identifier explicitly: “The Australian Business Number (ABN) is a unique
11 digit identifier” and identifies its issuing Australian Business Register. The current undated page was read on 2026-11-07. Its displayed
9.9.7 marker is a website version, not a dated legal formation instrument.

The body is not required to pass the ACN checksum. The [ASIC ACN guidance](https://www.asic.gov.au/for-business-and-companies/companies/register-a-company/australian-company-number-acn)
describes the ABN/ACN relationship conditionally; an ABN can identify sole traders,
partnerships and companies. Embedding an ACN in some ABNs does not identify the
whole ABN population with company registrations.

The bounded issued corpus uses three Australian public companies from ASIC's
official Company Dataset, with each ABN independently confirmed by the ABR under
the same legal name and entity type on 2026-11-07. ASIC's [dataset metadata][source-1]
licenses the selected data under Creative Commons Attribution 3.0 Australia;
the corpus retains attribution. No sole trader, natural person or generated
identifier was queried. This samples actual issuance; it does not prove the
absence of false negatives in the entire register. The independent equations
and physical-source fault controls are separate from this finite reality sample.

<a id="au-acn-provenance"></a>

## Australian Company Number

`au.acn` · `Stdnum\AU\Acn`

9 ASCII digits with ASIC final control; leading zeros retained.

**Generation.** Eight drawn body digits including leading zeros and ASIC control.

- **Exactly nine ASCII decimal digits; last digit is control.** SOURCED. ASIC, *Datastream Messages Specification* v2.80, Appendix B p.144; current ASIC ACN identity guidance quoted above.

- **Body weights `8,7,6,5,4,3,2,1`; complement modulo 10; complement 10 becomes 0.** SOURCED. Same Appendix B, positional table and worked derivation under the ACN identity heading.

- **Leading zeros retained, no extra first-digit or allocation restriction.** SOURCED structure; no invented strictness. Appendix B's leading-zero worked/display examples; [ASIC Company Dataset help](https://data.gov.au/data/dataset/7b8656f9-606d-4337-af29-66b89b2eeefb/resource/9430b6b2-b28c-4b1a-a58a-a88b54912853/download/company-dataset-help-file.pdf), 11 July 2025, Appendix 2 p.7, also defines the ACN field as text including leading zeros.

- **Native separated form `3 3 3`.** SOURCED. Appendix B's express ASIC display convention.

- **ASCII-whitespace compaction; Masked retains first and last characters.** Project policy. Tolerance for the sourced blank-separated form; Privacy and disclosure masking. No label/prefix or punctuation removal.

- **Input refusal at 128 bytes; format → length → checksum; safe original-input exceptions.** Project policy. Validation and typed failures, Tier-0, Privacy and disclosure; no national formation claim is made for the resource bound.

- **Company facet.** SOURCED. Current ASIC ACN guidance identifies company registration and issuance; no Tax, Vat or Person facet is inferred.

- **Draw eight digits and append the issuer control.** SOURCED equation; project sampling. Same Appendix B. Structural generation establishes neither allocation, entity existence, legal form, registration nor status.

**Related identifiers and disposition.** ABN and ARBN have sibling types. The
ARBN shares this arithmetic by express ASIC attachment; that cannot determine
which register issued a particular nine-digit value. Detection can return both
types and callers select the appropriate identity. TFN, WPN, director ID, ARSN
and ARFN remain outside this type and cannot inherit ACN validation.

**Limits.** There is no offline allocation, company-status or existence check.
The sample covers legal organisations only. The same control arithmetic is not
a register discriminator, and a future source change requires fresh formation
and reality qualification. No enforced checksum constant is below SOURCED and
no oracle-lineage agreement is presented as independent primary evidence.

ASIC's [Australian Company Number guidance](https://www.asic.gov.au/for-business-and-companies/companies/register-a-company/australian-company-number-acn)
states: “An ACN is a unique 9-digit number that identifies a company.” The
current page was retrieved on 2026-11-07 and identifies ASIC as issuer on company
registration. It distinguishes the ABN rather than equating the identifiers.

The formation source is the Australian Securities and Investments Commission's
[*Datastream Messages Specification*, version 2.80, 2 August 2021](https://download.asic.gov.au/media/ftefncyp/messspec.pdf),
Appendix B, printed page 144 (PDF page index 149). Its identity heading is
“Australian Company Number (ACN) Check Digit”. Both the text extraction and the
rendered page were inspected. The nine-digit number's last digit is the control;
the first eight digits have weights `8,7,6,5,4,3,2,1`. Subtract the weighted-sum
remainder modulo 10 from 10 and map 10 to zero. This is equivalently
`(10 - sum mod 10) mod 10`.

A bounded corpus selects four Australian public companies from ASIC's official
[Company Dataset][source-1], current-name
records of type APUB, retrieved 2026-11-07. The official metadata identifies
Creative Commons Attribution 3.0 Australia; the corpus keeps attribution and
source details. These are legal organisations, not natural persons. Actual
leading-zero issued identifiers pass; this finite sample cannot prove every
issued ACN conforms. No synthetic identifier was submitted to a live service.

<a id="au-passport-provenance"></a>

## Australian passport numbers: the documented structural envelope

`au.passport` · `Stdnum\AU\Passport`

for the qualified structural scope below. Country coverage
is **PARTIAL**. This is a national number capability, separate from ICAO TD3 and
from the verification of an actual passport.

`Stdnum\AU\Passport` accepts one or two uppercase ASCII letters followed by
exactly seven ASCII digits. Every supplied letter and leading zero is preserved.
Input is bare and exact: no trimming, case conversion, punctuation removal,
Unicode folding, OCR repair or MRZ check digit is applied. The original input
safety bound is checked first; malformed characters precede unsupported width
in the reason taxonomy. Corroboration is empty because no national serial
checksum or allocation check is established.

The primary purpose is Document, with Person as an additional purpose: the
sources identify the personal passport number. Neither facet establishes a
document's existence, holder identity or nationality from a supplied value.

1. **Australian Passport Office, [Online passport renewal](https://www.passports.gov.au/online-renewal).**
   The issuer identifies the previous Australian passport and instructs:
   “For the passport number, include the letters at the start.” Its illustrative
   example is `PA1234567`. This establishes the identifier and one illustrative
   form. The example alone supplies neither an exhaustive grammar nor the
   prefix-allocation space. It is not a real-holder observation or evidence that
   every PA-prefixed serial is issued.
2. **Department of Finance, [Digital ID (AGDIS) Data Standards 2024, F2024L01443](https://www.legislation.gov.au/F2024L01443/asmade/2024-11-13/text/original/epub/OEBPS/document_1/document_1.html),
   registered 13 November 2024, Schedule 3.** Table 11 maps PP to
   “Australian Travel Document”. Section 2.1.4.9, table 26, is the
   “Verified Passport schema”; its Travel Document Number constraint is:
   “Either one or two alpha characters followed by seven numeric characters. No spaces.”
   Thus this is the Australian document-number field, rather than a visa,
   foreign-passport field, application reference or independent MRZ control.
   The PP category also covers Australian travel documents beyond ordinary
   passports. Its general category must not become a claim that a matching
   number distinguishes a passport from another document class.
3. **Victorian Government, [Proof of identity verification user guide](https://www.vic.gov.au/dgs-proof-identity-verification-user-guide),
   Australian passport / Document number.** Under the explicit Australian
   passport heading, the guidance says:
   “Enter the one or two alphabetical letters followed by seven digits.”
   This independently attaches the envelope to Australian passports. The
   [Business Victoria presentation](https://business.vic.gov.au/grants-and-programs/proof-of-identity-verification-user-guide)
   repeats the guidance and is not counted as another independent authority.
4. **Current and prospective amendment check.** The Federal Register lists the
   2024 standards as in force. The complete
   [Digital ID (AGDIS) Data Standards Amendment (Technical Amendments) Instrument 2026, F2026L01492](https://www.legislation.gov.au/F2026L01492/asmade/2026-11-11/text/original/epub/OEBPS/document_1/document_1.html)
   was also read by anonymous public HTTPS. It was made 4 November and registered
   11 November 2026; section 2 commences the instrument on **1 December 2026**.
   Its three amendments correct an assurance URN and relocate the assurance table
   in Schedule 1 section 2.1.3 and Schedule 3 sections 2.2.1.3/2.2.2.1. They do
   not alter the PP identity or table 26's number grammar. Registration and
   commencement are distinct; this is not an already effective passport change.

**Enforced rules and grades.**

- **One or two leading letters and seven following digits, with no spaces.** **CORROBORATED national formation envelope** — the competent federal Digital ID representation and state passport-entry guidance agree with the issuer's illustration. The federal schema is directly sourced as a data standard, but it is not a Passport Office serial-allocation specification.

- **Uppercase ASCII letters/digits, exact source text.** Explicit API representation policy for the documented Latin-letter envelope. No lower-case/Unicode/OCR transformation or undocumented prefix exclusion is imposed.

- **Preservation of every position and zero.** The explicit seven-position suffix and source-preserving string API retain zeros; no integer coercion, padding or truncation is justified.

- **All A–Z one/two-letter prefixes and every seven-digit suffix remain structurally eligible.** **UNSOURCED allocation residual** — the accepted envelope contains 7,020,000,000 strings. No exhaustive allocated-prefix, suffix or national-control rule was established. Many strings can be unissued; this is deliberately broader than proved issuer allocation.

- **No asserted national checksum.** The reviewed formation evidence establishes no serial control equation. ICAO's separate MRZ number control is not borrowed. This does not assert that the issuer has no internal control or allocation process.

The qualified scope is the documented eight/nine-character passport envelope,
including one-letter representations and the illustrated two-letter form. No
issuance-date cutoff is inferred, and no unknown issuance date is needed to
parse. Complete archival coverage and the numbering of emergency, diplomatic,
official and other Australian travel-document classes remain unqualified; this
type does not declare every other historical number invalid as an issued fact.
Neither a prefix nor the accepted width identifies a document class, generation,
issue date, expiry date or current status.

**Specimens, tests and personal reality risk.**

`PA1234567` is the issuer's illustrative example. Other parser values and the
Faker seed expectations are independent synthetic constructions; no real-person
or issued-passport dataset is used. No DVS, government existence service,
passport-number submission or registration request is performed.

No personal issued-number existence oracle is used. The published envelope,
illustration and synthetic cases do not establish coverage of every issued
number or prove absence of false negatives. Historical/document-class coverage,
opaque prefix/serial allocation and the broad false-positive exposure remain
open risks in issued-population coverage and rule provenance.

**Synthetic Faker.**

The Faker fixes the illustrative prefix `PA`, then draws seven decimal positions
from the existing portable PRNG. This is a bounded structural sampling policy,
not a claim that every PA-prefixed serial is assigned or that PA denotes a
specific current document class. The independent Python builder freezes eight
exact seven-draw seed anchors. `now` is ignored; explicit
seeds preserve ambient MT state and null seed uses the established one seed draw.

Generation establishes neither issuance nor nonassignment, reservation,
uniqueness, fictitious holder, authenticity, ownership, expiry or travel validity.
A synthetic string can coincide with an issued number. No lookup or retry
against an authority is performed.

**Sensitive data and integration boundary.**

String conversion and JSON return canonical text. Select the masked format for display.
`value()`, `compact()` and explicit Raw formatting disclose the exact number.
Returned strings, application request/logging policy, reflection and unrelated
serializers remain caller responsibilities.

The seven generic integrations use the existing sensitive-identifier policy.
Typed framework fields support editing and persistence. No generic passport
abstraction, national-to-ICAO conversion or change to `TravelDocument\Td3` is
introduced. Structural parsing proves no authenticity or holder association.

**Comparison material.**

<a id="au-postcode-provenance"></a>

## Australian postcode

`au.postcode` · `Stdnum\AU\Postcode`

`au.postcode` models Australia Post’s destination postcode. Its policy names the “current 4-digit numeric postcode system” introduced in 1967. The UPU fields are separate: the postcode follows the state abbreviation and has four digits. Its example is 2060. Australia Post lists 0800 for Darwin City and 0801 for Darwin post office boxes. **SOURCED** for four contiguous decimal digits including significant initial zeros. [Australia Post, assignment policy](https://auspost.com.au/about-us/corporate-information/our-organisation/policies/assignment-of-postcodes) · [Australia Post, Darwin postcode results](https://auspost.com.au/postcode/darwin) · [UPU, Australia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ausEn.pdf)

**Territories and generation.** Norfolk Island appears under 2899 in Australia Post’s search. A state or territory abbreviation remains outside the value. Routing allocations can cross administrative boundaries. The parser does not require a state, locality or directory membership. The lexical Faker draws one number padded to four positions. It can generate an unused code or an existing special-purpose allocation. [Australia Post, Norfolk Island](https://auspost.com.au/postcode/norfolk-island)

<a id="au-arbn-provenance"></a>

## Australian Registered Body Number

`au.arbn` · `Stdnum\AU\Arbn`

9 ASCII digits with the attached ARBN ASIC final control; leading zeros retained.

**Generation.** Eight drawn body digits including leading zeros and ASIC control.

- **Nine ASCII decimal digits; ASIC registered-body identity.** SOURCED. Current ASIC ARBN glossary, retrieved 2026-11-07; exact ARBN named, width and registered-body allocation stated.

- **Last-digit control; body weights `8,7,6,5,4,3,2,1`; complement modulo 10 with 10 → 0.** SOURCED. ASIC *Datastream Messages Specification* v2.80, Appendix B p.144; express ARBN construction sentence quoted above attaches the full preceding formula.

- **Leading-zero preservation; no register-prefix whitelist.** SOURCED structure; no invented strictness. Same digit construction and the ASIC dataset's RACN/ARBN field attachment in the 2025 help file. No additional allocation filter is imposed.

- **Strip ASCII whitespace; native `3 3 3` grouping; Masked retains only first and last characters.** Project policy. ACN's sourced blank-separated convention is reused for ARBN presentation. The ARBN formula attachment does not itself mandate its printing style. Labels/prefixes and punctuation are not stripped.

- **128-byte resource refusal; format → width → control; safe caller-input exceptions.** Project policy. Shared Validation and typed failures, Tier-0 and Privacy and disclosure contracts, not national allocation rules.

- **Company facet for registered Australian bodies and foreign companies.** SOURCED. ASIC's ARBN glossary; no Tax, Vat or Person facet is inferred.

- **Draw eight digits and append the attached control.** SOURCED equation; project sampling. Appendix B directly states ARBN construction. No allocation, legal-form or live-status assertion accompanies the result.

**Related identifiers and disposition.** ACN and ABN have sibling types and
separate IDs; neither is substituted for an ARBN. ARSN and ARFN concern registered
schemes and funds and remain unimplemented neighbours. TFN, WPN and director ID
have different purposes and are outside this type. None inherits the ARBN check
solely because of a similar numeric width.

**Limits.** Structural conformance cannot prove that a registered Australian
body or foreign company exists or is registered now. Numeric overlap with ACN
is deliberate. The 2026 legal-organisation sample corroborates continuing use
of the retrieved 2021 formula without exhausting historical or future issuance.
There is no independently retrieved ARBN worked specimen, and no third-party
algorithm witness is counted as a second primary source.

ASIC's [ARBN glossary](https://www.asic.gov.au/glossary/australian-registered-body-number-arbn),
retrieved 2026-11-07, names the Australian Registered Body Number and identifies
registered Australian bodies and foreign companies as its holders. It explicitly
states the nine-digit width and ASIC's allocation on registration.

The issuing authority's [*Datastream Messages Specification*, version 2.80,
2 August 2021](https://download.asic.gov.au/media/ftefncyp/messspec.pdf), Appendix B,
printed page 144 (PDF page index 149), says: “Note that Australian Registered Body
Numbers (ARBNs) are constructed using the same formula.” This sentence explicitly
attaches the formula on that same page to ARBN; the shared implementation is
justified by that attachment, not by arithmetic similarity or a foreign source.
The page was read as a rendered PDF and extracted with layout preserved.

The issued corpus contains four legal organisations from ASIC's official
[Company Dataset][source-1], retrieved
2026-11-07, filtered to type RACN and current names. Its [11 July 2025 help
file](https://data.gov.au/data/dataset/7b8656f9-606d-4337-af29-66b89b2eeefb/resource/9430b6b2-b28c-4b1a-a58a-a88b54912853/download/company-dataset-help-file.pdf),
Appendix 2 p.7, explicitly identifies the nominal ACN field as ARBN when Type is
RACN. Register identity was therefore read from authority data, not inferred
from the shared checksum. The official metadata licenses the data under Creative
Commons Attribution 3.0 Australia, with attribution kept in the corpus. No
sole trader, natural person or synthetic number was queried. This is bounded
issuance evidence, not a census or a universal no-false-negative claim.

<a id="au-tfn-provenance"></a>

## Australian Tax File Number structural validation

`au.tfn` · `Stdnum\AU\Tfn`

| Rule / facet | Source and period | Grade / boundary |
| --- | --- | --- |
| TFN identity, issuer and eight/nine-digit strings | Exact OECD TFN identity above; ANAO Report 47,31 May 2005 | SOURCED identity and width; not full arithmetic or assignment evidence. |
| Check-digit use; ordinary three-by-three display | OECD TFN structure section | SOURCED broad control and nine-digit presentation. |
| Nine positional weights, modulo 11 and unrepresentable 10 | Public explanation and related implementation witnesses above; current ATO access route read | CORROBORATED exact equation, `au-tfn-mod11`; no universal all-period issuer proof. |
| Direct first-eight weighting with width preserved | Public implementations; issuer eight-digit identity | CORROBORATED acceptance, `au-tfn-eight-digit-scope`; historical applicability remains open. |
| Five nine-digit administrative code refusals | ATO 4.0.3§7.48; current administrative PDF for first four | SOURCED reporting-substitute identity, not payroll exemption policy. |
| Eight-zero absence sentinel | Explicit project policy; inspected sources name nine-digit codes | UNSOURCED rejection of one congruent string, `au-tfn-eight-zero-sentinel`. |
| Tax/Person/Company purposes | OECD TFN individual/non-individual scope | SOURCED possible purposes; per-value maximal application UNSOURCED, `au-tfn-holder-possibility`. |
| ASCII grammar, outer whitespace, 128-byte bound, 3-3-2, reason order and mask | Explicit project representation/privacy policy | No issuer allocation or historical display claim. |
| Nine-digit finite one-draw Faker subset | Declared construction over corroborated MOD11 | No allocation, existence, reservation or holder assurance. |

There is no real-person TFN corpus or existence query. The absent real-issued
number test is an explicit **open issued-example risk for every rejecting structural
rule**, including the eight-zero policy. Documentation and synthetic congruence
cannot establish absence of false negatives among all historical/current issued
TFNs. Complete formation history, exceptional allocations, assignment and holder
association remain unqualified. The [provenance register](../../PROVENANCE.md#au-tfn-eight-digit-scope)
records four limits covering eight-digit numbers, possible holder types, the
all-zero exception and MOD 11 arithmetic.

The jurisdiction-supplied [OECD Australia TIN sheet](https://www.oecd.org/tax/automatic-exchange/crs-implementation-and-assistance/tax-identification-numbers/Australia-TIN.pdf)
names the exact subject: “The TIN in Australia is referred to as the Tax File
Number (TFN).” It describes TFNs as an “eight or nine digit number” stored as a
string with a check-digit algorithm. Its TFN section covers individuals and
non-individual entities, including companies, trusts, partnerships and funds;
the separate ABN section governs another identifier. No publication date is
asserted for this retrieved copy; dated statements elsewhere in it are not used
as current tax-policy advice.

[ANAO, Australian Taxation Office Tax File Number Integrity](https://www.anao.gov.au/work/performance-audit/australian-taxation-office-tax-file-number-integrity),
Auditor-General Report 47 of 2004–05, published 31 May 2005, independently names TFNs
issued by the Commissioner of Taxation to individuals or businesses and their
eight/nine-digit width. This historical audit sources identity and period context,
not the complete checksum formula.

The complete arithmetic is **CORROBORATED**, not presented as reproduced from a
current public ATO formation specification. [Oreon, The secret life of TFNs](https://www.oreon.com.au/the-secret-life-of-tfns/),
updated 14 July 2024 and prepared with IFPA, publicly explains the weights and the
253 example. [python-stdnum2.2 documentation](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.au.tfn),
its [tagged TFN source](https://github.com/arthurdejong/python-stdnum/blob/2.2/stdnum/au/tfn.py),
the requested current source and [PEAR Validate_AU](https://github.com/pear/Validate_AU/blob/master/Validate/AU.php)
corroborate direct positional weighting. The two library implementations refer to
Wikipedia and are conservatively treated as a related ancestry cluster, rather
than two independent issuer witnesses. The professional explanation is an
arithmetic witness, not ATO certification. No LGPL implementation is copied,
translated, linked or vendored. Source inspection is not an executed oracle run.

The [ATO TFN declaration reporting index](https://softwaredevelopers.ato.gov.au/TFNspecification)
marks 4.0.3 Current and published 19 September 2024. The actual [4.0.3 DOCX](https://softwaredevelopers.ato.gov.au/sites/default/files/2024-09/Tax_file_number_TFN_declaration_reporting_version_4.0.3.docx)
retains an October 2021 cover date; those dates are recorded separately. Its§7.48,
“Payee tax file number”, distinguishes actual TFNs from reporting substitutes.
Section 9 recommends the TFN algorithm but directs DSP access through sign-in and
its collaboration hub, with a separate contact route for others. The public
attachment does not reproduce the weights. Its separate WPN paragraph mentions
an eight/nine-digit TFN algorithm after removing **WPN** prefixes; that is not a
TFN padding rule, nor a WPN validator implemented here.

The historical [ATO Member Exit Statement specification 5.0](https://softwaredevelopers.ato.gov.au/sites/default/files/resource-attachments/Member_exit_statement_%28MES%29_specification_v5.0.pdf)
is for superannuation lodgments from 1 July 2005. Section 8.2, “Tax File Number
algorithm”, says organisations wishing to use it “will need to complete a formal
agreement with the ATO.” Its provider/reporting context and historical date remain
explicit. Neither this passage nor the current access instructions establish a
general legal prohibition on independently expressed public arithmetic, blanket
redistribution permission, unrestricted ATO certification or approval of this
library. No agreement is requested; no login, confidential specification,
issuer contact or certified-integration claim is made.

Current§7.48 identifies five nine-digit substitutes: `000000000` for absence,
`111111111` as an interim application code, `333333333` and `444444444` for distinct
quotation-exemption contexts, and `987654321` when quoted text cannot fit the
numeric field. The current [ATO administrative guidance](https://www.ato.gov.au/api/public/content/0-258aad07-b824-4426-833c-ff901f74e51a),
retrieved as a PDF and updated 11 June 2025, also lists the first four. These reporting
policies are not payroll eligibility logic in the native identifier.

[source-1]: https://data.gov.au/data/dataset/asic-companies
