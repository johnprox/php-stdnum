# United Kingdom

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [British passport numbers: the published nine-digit structure](#gb-passport-provenance)
- [Companies House registration-number representation](#gb-company-number-provenance)
- [GB Unique Taxpayer Reference structural formation](#gb-utr-provenance)
- [United Kingdom VAT number (structure only)](#gb-vat-provenance)
- [NHS Number](#gb-nhs-provenance)
- [Pay.UK domestic sort code](#gb-sort-code-provenance)
- [Unique pupil number](#gb-upn-provenance)
- [United Kingdom National Insurance number](#gb-nino-provenance)
- [United Kingdom postcode](#gb-postcode-provenance)

<a id="gb-passport-provenance"></a>

## British passport numbers: the published nine-digit structure

`gb.passport` · `Stdnum\GB\Passport`

This implements a national document-number representation,
not a complete passport, a passport inspection service or every historical
British travel-document number. Country coverage is **PARTIAL**.

`Stdnum\GB\Passport` accepts exactly nine bare ASCII decimal digits. It preserves
every position and leading zero. It does not trim, fold Unicode, change case,
remove separators, repair OCR or interpret a digit as an issuing-office code or
checksum. Explicit `value()`, `compact()` and `PassportFormat::Raw` disclose the
canonical number.

The qualified family is the nine-digit passport-book numbering described by HM
Passport Office for the common-format generations introduced in 1988, 1998,
2006, 2010 and 2015, and the current series C and D books. The year labels are
document generations, not hard issuance-date cutoffs: designs were phased in,
and old stock continued to be used. The number alone establishes no generation,
issue date, expiry date, nationality, status, allocation or holder identity.

No local control algorithm is inferred from the ninth position. ICAO MRZ check
digits and physical security markings are separate fields. Successful parsing
means that the documented structural checks pass; it does not mean the passport
exists, is authentic, remains valid or permits travel.

**Citation of record and source identity.**

1. **HM Passport Office, [Basic passport checks (accessible)](https://www.gov.uk/government/publications/basic-passport-checks/basic-passport-checks-accessible),
   updated 28 January 2026**, read 13 November 2026. The *Numbering* subsections
   describe the actual passport-book number, its printed locations and its
   repetitions in the physical book. The 2015 text distinguishes another serial
   which “should not be confused with the 9 digit passport number”. The 2025
   series D section specifies “9 numerical digits printed on the inner front
   cover”. These are the same identifier this type accepts, rather than a chip,
   laminate, application or other document reference.
2. **HM Passport Office, [Types of British passports (accessible)](https://www.gov.uk/government/publications/types-of-british-passports-caseworker-guidance/types-of-british-passports-accessible),
   HTML updated 5 May 2026; internal version 11.0, published for staff
   8 December 2025**, read 13 November 2026. Its identity statement calls the
   British passport “an international travel document”. The distinct HTML and
   internal publication dates are retained. The guide identifies the December
   2025 introduction of series D, continued C/D issuance during the transition,
   and the separate Old Blue, visitor, collective, territory-variant and other
   passport categories. It supplies context and boundaries, not a universal
   number-formation algorithm for every category.
3. **HM Passport Office, [Historic passport information (accessible)](https://www.gov.uk/government/publications/historic-passport-information-caseworker-guidance/historic-passport-information-accessible),
   HTML published 2 February 2026; internal version 11.0, published for staff
   13 October 2025**, read 13 November 2026. Sections 3.1–3.5 describe the Old
   Blue/common-format transition and successive digital and biometric books.
   Common-format introduction began in September 1988; Peterborough still
   issued both styles during 1990–1991, and all UK offices issued the common
   format by spring 1992. Some overseas-issued common-format books initially
   lacked an MRZ. This prevents a hard 1988 boundary or a rule requiring an MRZ
   before accepting a nine-digit national number.

**Enforced rules and their grades.**

- **Nine decimal positions.** **SOURCED** — *Basic passport checks*, each applicable generation's *Numbering* subsection, including series C (2020) and D (2025).

- **Bare ASCII digits; no normalization.** **SOURCED representation with an explicit input policy** — the described numeric number is accepted as written; the API intentionally supplies no transcription, Unicode or presentation tolerance.

- **Exact position and zero preservation.** **SOURCED** — the source describes nine positions, with no authorization to discard leading zeros or coerce the identifier to an integer.

- **No enforced prefix, allocation range or final-digit control.** **UNSOURCED residual acceptance** — the reviewed HMPO guides do not provide these rules for the printed number. Accepting the complete nine-digit envelope deliberately leaves all 1,000,000,000 strings, including all zeros, eligible for structural parsing. Many can be unissued; acceptance proves no registration. No claim is made that the issuer has no internal allocation/control process.

- **Physical or MRZ controls do not become part of the number.** **SOURCED** — the 2010/2015 guidance distinguishes the thin-film serial (three letters, four digits and a check symbol), an additional laser-perforation symbol, and the printed nine-digit passport number. The type neither appends nor checks those separate controls.

The guides describe consecutive numbering for the first biometric generation and
random numbering for the subsequent generation. Neither statement publishes an
allocation space or permits decoding an office, edition or status from a value.
That knowledge is deliberately absent from the API.

**Historical and related numbers outside this type.**

This type does **not** declare all historical British passport numbers invalid.
It implements the qualified nine-digit family only. Old Blue hardback numbers,
British visitor and collective passport numbers, emergency travel documents and
unqualified territorial numbering variants remain outside its scope. A
territory/citizenship category is not inferred from the digits; a nine-digit
value may match this structural envelope without establishing its issuing
jurisdiction.

The historical NHS [Data Model and Dictionary change request CR1310](https://v3.datadictionary.nhs.uk/change_packages/cr1310/cr1310.asp@shownav=0.html),
version 1.0, published 30 April 2012, contains a data element headed
“PASSPORT NUMBER (OLD)” with “7 alphanumeric characters” in its format/length
table. Its replaced description identifies old blue books issued by SPSL or the
United Kingdom Passport Agency. This is evidence against pretending the modern
nine-digit family covers all history. It is an NHS data-representation definition,
not a Passport Office issuance grammar: it does not establish every seven-letter/
digit combination as a structurally valid Old Blue number. The replacement text
also mistakenly uses the NEW label for an old blue book. No broad seven-character
acceptance class or historical prefix table is invented from this record.

National passport-number validation is distinct from
[`TravelDocument\Td3`](travel-and-post.md#td3-passport-machine-readable-zones). The latter parses two complete 44-character
MRZ lines and their ICAO controls. The single-number passport type accepts only the number printed on the document.

**Facets and disclosure.**

The primary facet is `Kind::Document`, with `Kind::Person` as an additional
possible purpose. HMPO's guide identifies the passport as a travel document and
describes its holder's individual data. These facets describe the supported
document family; they do not prove a holder's nationality, identity or the
existence of a document from a nine-digit input.

Canonical text is available through the ordinary value accessors. String conversion and JSON return canonical text. Select the masked format for display. Debug output has an empty payload;
PHP still identifies the object's class without showing any source fields. Private
`SensitiveParameterValue` storage prevents incidental property/export views from
revealing it. Typed framework fields support editing and persistence. Typed exceptions
retain only `[redacted]`, and input-bearing parameters are marked sensitive.
Returned explicit strings remain under the caller's access, storage and logging
controls. There is no runtime network or authority verification.

**Fixtures and synthetic generation.**

`fake(seed: null, now: null)` generates nine digits with exactly nine sequential
draws from the existing portable RNG. Leading zeroes are preserved and `now` is
ignored. This is synthetic **structure** generation, including the deliberately
broad allocation domain above. It promises neither an assigned nor an unassigned
number, a fictitious holder, uniqueness, an issuance range nor a current passport.
It generates neither an MRZ nor a complete document.

For comparison only, the locally pinned `stdnum-js` 1.16.0 release at
`c9b0b954ba054297733b887f875b4fefd9f8b38b` contains 136 passport modules. Its GB
module implements a nine-digit regex with broader Unicode/separator cleanup.
The local release archive was independently checked as 399,749 bytes,
SHA-256 `46e3d9674de46058f19e260b0bb90ec7605857c4937d6a43fa1a1f88831c664c`;
the GB source member hashes to
`0fb85052d04d2184c9d70882ad63ff13745d14f4b1f21c75b123242811eba1eb`.
It is not a normative source, and none of its source code is copied into the
runtime implementation. The local Python/JavaScript coverage mapping remains a
module/scope comparison, not evidence of issuer allocation or complete historical
parity.

**Open risks.**

No personal-number existence/reality oracle is used. Published structural
guidance and synthetic tests cannot prove that every issued passport is covered
or that every accepted nine-digit value is issued. Historical and territorial
scope gaps, opaque allocation/control processes and broad false-positive exposure
remain explicit. The type makes no claim of zero false negatives across every
British passport category.

<a id="gb-company-number-provenance"></a>

## Companies House registration-number representation

`gb.company_number` · `Stdnum\GB\CompanyNumber`

**Encoded prefix.** `registerPrefix(): ?string` returns `null` for numeric input, including a short number padded to eight digits. For [Companies House prefixed numbers](https://assets.publishing.service.gov.uk/media/5d08c0f340f0b6094a379078/uniformResourceIdentifiersCustomerGuide.pdf) it normally reads the first two letters in uppercase, including unfamiliar pairs. For an accepted number starting with `NILLP`, it returns all five letters. The guide’s “List of Company Numbers and Prefixes” (p. 7) gives `R0` for “Northern Ireland Company (pre partition)”. For `R0` followed by six digits the method retains that zero. For other accepted forms with `R` followed by seven digits the method returns `R`. [HMRC COM100](https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com100) lists the historical prefix `R` under “Company Registration Number formats”. The seven-digit width comes from the library’s eight-character profile. [WebFiling help](https://ewf-legacy.companieshouse.gov.uk/help/en/stdwf/NILLP.html) illustrates `NILLP` followed by three digits. The method reports spelling alone. It makes no allocation, status, legal-form or register conversion claim.

| Rule / facet | Source, identity and period | Grade / boundary |
| --- | --- | --- |
| Registrar registration-number identity; Company context | Companies Act 2006 s1066, current consolidated section read 2026-11-08; see the naming sentence below | SOURCED. Identity does not prove a particular legal form, active status or tax role. |
| Eight-character canonical representation and numeric left-padding | Companies House lookup, undated current field retrieved 2026-11-08; see the company-number instruction below | SOURCED. Prefixed padding is not generalized. |
| Ordinary eight-digit numeric subset | Same registrar field and HMRC XBRL guidance updated 2017-04-19, explicitly naming CRN | SOURCED representation. No assignment or reservation claim. |
| Historical R/R0 and suffix-bearing examples | Current official corporate overview records; historical COM100 table and dated forum leads | SOURCED observed representations. Complete historical allocation is unqualified. |
| Eight-character NILLP spelling | Official undated NILLP WebFiling help, retrieved 2026-11-08, naming the registered-number prefix | SOURCED historical representation. The channel's NC shorthand is not a canonical conversion. |
| Accept all two-letter/six-alphanumeric tuples, numeric zeros and R/seven-digit tuples | Library acceptance policy; HMRC COM40011 consumer description and bounded issuer observations support the shapes | UNSOURCED acceptance beyond actually witnessed formation; one explicit provenance residual. |
| ASCII folding, six-byte outer whitespace, exact reason order and mask | Bounded library interface and presentation policies | Library policy, without an issuance claim. |
| No checksum or existence/status test | Chosen structural contract; none is supplied by the inspected formation descriptions | No invented arithmetic; no capability or status implication. |
| Faker leading-zero numeric subset, one RNG draw and ignored clock | Numeric representation above plus existing Fakeable/RNG convention, Deterministic generation and time | Bounded library generation policy; not a registrar allocation distribution. |

GB NINO, VAT and UTR identify different registers. The Companies House number parser covers the forms described above. Short historical prefixes and other register references require separate evidence.

[Companies Act 2006, section 1066](https://www.legislation.gov.uk/ukpga/2006/46/section/1066)
names the subject in subsection (1): “The registrar shall allocate to every company
a number, which shall be known as the company's registered number.” Subsection (2)
lets the registrar determine sequences of figures or letters. The statute supplies
identity and registrar discretion, rather than an eight-character formation rule.
Subsections (3)–(5) permit renumbering and allow either the old or new number to
satisfy disclosure requirements for three years; the identifier is therefore not
asserted immutable in all circumstances. Subsection (6) extends the provision to registered overseas companies.
The Act is dated 8 November 2006. The current consolidated section was read through
its [official XML](https://www.legislation.gov.uk/ukpga/2006/46/section/1066/data.xml)
on 8 November 2026. A document-version restriction date is not the section's
commencement date or proof of historical number formation.

The current [Companies House number field](https://find-and-update.company-information.service.gov.uk/company-lookup/search?forward=%2Fauth-code-requests%2Fcompany%2F%7BcompanyNumber%7D%2Fconfirm)
states “Enter the 8 character company number.” Its short-number instruction
explicitly illustrates numeric `12345` becoming `00012345`. The undated service
was retrieved on 8 November 2026. The bare lookup route returned HTTP 400; the
actual official workflow URL above returned the field and instruction. No result
was inferred from the error response.

[HMRC COM40011](https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com40011)
names “Company Registration Numbers (CRNs)” and describes “normally two alphabetical
characters” followed by “up to six alphanumeric characters”. It also describes
numeric CRNs of up to eight positions. The COTAX manual was published 16 April
2016; the retrieved page displays the manual update date 6 November 2026. Neither
date establishes when a prefix was first or last issued. COTAX accepts references
from other registers, including FCA and the Irish Republic. Its whole population
is therefore not silently equated with Companies House. Its FC instruction
expressly distinguishes a foreign company's Companies House registration from a
number issued by its home register; adding FC to foreign digits is not a conversion.

[HMRC COM100](https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com100), the same
manual and displayed update date, contains a historical CRN-format table. It is
useful for R, SC, NI, LLP, partnership and society context. It does not establish
an exhaustive current rejection list: current NC and newer categories are not
fully represented, and a zero-leading numeric description cannot reject modern
numeric registrations. The table is not used as a whitelist or legal-form decoder.

[HMRC's XBRL entity-identification guidance](https://www.gov.uk/government/publications/xbrl-tagging-context-entity-identifiers/xbrl-tagging-context-entity-identifiers),
updated 19 April 2017, explicitly associates the Companies House registration
scheme with “an eight digit number or two alpha characters followed by a six digit
number”. It separates FCA, charity, foreign-register and UTR schemes. This is a
consumer's narrower ordinary representation, not a complete historical CRN grammar.

The [Companies House developer-forum suffix discussion](https://forum.companieshouse.gov.uk/t/company-number-format-and-suffixed-letters/4922)
(17 March 2022, with April 2025 replies) leads to an actual suffix-bearing
Scottish partnership record and discusses R's pre-partition context. The
[missing-prefix discussion](https://forum.companieshouse.gov.uk/t/missing-prefixes-in-companies-house-document/10257)
(25–26 November 2024) identifies omissions from the old URI guide. Community
posts on an issuer-hosted forum remain community observations; they are discovery
leads, not an issuer-authored exhaustive specification. No third-party validator
or prefix-classification implementation is copied.

The undated official [historical NILLP WebFiling help](https://ewf-legacy.companieshouse.gov.uk/help/en/stdwf/NILLP.html)
names “Northern Ireland Limited Liability Partnerships (LLP) with a registered
number prefix of NILLP”. It illustrates `NILLP999`, instructs that channel to use
`NC999` or a numeric entry and says public forms retain NILLP. This establishes
the historical representation. It does not establish a universal renumbering,
equivalence API or general prefixed-padding rule. The help was read on 8 November
2026; its interim wording is not presented as a new current issuance scheme.

Only minimal public legal-entity registration facts are retained. Officers, PSCs,
addresses, birth dates, role/person records and raw overview pages are excluded.
The [Companies House public-task and copyright statement](https://www.gov.uk/government/publications/companies-house-accreditation-to-information-fair-traders-scheme/public-task-copyright-and-crown-copyright)
distinguishes its own Crown-copyright publications from third-party public-register
material disclosed by statute. This small factual extract retains attribution,
official URLs and observation times. There is no blanket OGL licence claimed for
register pages, filings or the whole database. MIT covers the project's selection,
code and surrounding metadata, not a relicensing of authority or third-party content.

<a id="gb-utr-provenance"></a>

## GB Unique Taxpayer Reference structural formation

`gb.utr` · `Stdnum\GB\Utr`

The UTR has ten digits, starting with the HMRC check digit. The parser normalizes visual spaces and accepts a single leading or trailing `K`. It rejects thirteen-digit references.

**Generation.** Nine-digit body 0..999999999 plus leading HMRC control.

| Rule / facet | Source, issuer and period | Grade and limitation |
| --- | --- | --- |
| Unique Taxpayer Reference identity and ten-digit core | HMRC SAM001, COM100 and public Find your UTR guidance, exact UTR naming below, read 2026-11-08 | SOURCED administrative identity/width; no holder/status inference. |
| First control, weights 6,7,8,9,10,5,4,3,2, modulus 11 and every lookup entry | HMRC ReferenceChecker.scala at 9947ea0; file last-change0eb74d0,2023-01-24 | SOURCED issuer technical contract; not certification of every historic/future allocation. |
| One leading/trailingK and ASCII case-folding | HMRC SelfAssessmentReferenceChecker at the same revision; current design pattern; payment-reference guidance | SOURCED Self Assessment presentation; canonical core carries no status inference. |
| Visual spaces | HMRC UTR design pattern, retrieved 2026-11-08 | SOURCED supported input tolerance; exact ASCII boundary policy is library-defined. |
| Thirteen-digit input exists but conversion remains unqualified | Same UTR design pattern names ten/thirteen digits; retrieved checker uses ten | SOURCED longer input context; exact components not established by these retrieved sources, so declared unsupported with no truncation. |
| Kind::Tax without Person/Company | HMRC Self Assessment/COTAX identity and individual/organisation guidance; separate domainSaUtr/CtUtr types | SOURCED tax purpose across administrative contexts; digits do not classify holder. |
| 128-byte bound, ASCII grammar detail, reason order, mask and 5+5 editable format | Explicit library interface policy, InputBound/Mask and Deterministic generation and time / Privacy and disclosure / Validation and typed failures | Library policy rather than allocation rule; canonical zeros and optional display mask retained. |
| Structural generation over nine-digit bodies | Exact HMRC equation plus bounded library draw policy | SOURCED arithmetic; no allocation, non-issuance, reservation or uniqueness guarantee. |

The issuer documents the ten-digit checksum. Longer presentations, personal registration status and future allocations remain unverified.

[HMRC Self Assessment Manual SAM001](https://www.gov.uk/hmrc-internal-manuals/self-assessment-manual/sam001)
states: “A Unique Taxpayer Reference (UTR) is a unique set of 10 numerals allocated
automatically by the computer when a taxpayer is set up.” The manual was published
8 April 2016 and displayed update 2 November 2026 when read on 8 November 2026.
This names the exact identifier and its ten-digit core. Its payslip terminology
also distinguishes that core from the Self Assessment payment context marked K.

[HMRC COTAX Manual COM100](https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com100)
names “The UTR (unique taxpayer reference)” and describes its ten numerals being
allocated by COTAX when a company record is created. The manual was published
16 April 2016 and displayed update 6 November 2026 when read. This is Corporation
Tax UTR evidence, rather than a rule borrowed from NINO, VAT or a company register.
[Find your UTR](https://www.gov.uk/find-utr-number) covers individuals, sole traders
and organisations including companies, partnerships and trusts. The raw page
metadata records first publication 10 June 2016, public update 16 January 2017
and technical update 30 September 2026; it was read 8 November 2026. Neither
administrative context determines a holder's legal form from the digits.

HMRC publicly maintains [Reference Checker](https://github.com/hmrc/reference-checker/tree/9947ea00053ebfd91b8a7968262baabc25f345b1),
whose README separately names Self Assessment UTR and Corporation Tax UTR. The
retrieved `main` revision was `9947ea00053ebfd91b8a7968262baabc25f345b1`, committed
31 January 2024 at 15:24:27 UTC. The exact
[ReferenceChecker.scala](https://github.com/hmrc/reference-checker/blob/9947ea00053ebfd91b8a7968262baabc25f345b1/src/main/scala/uk/gov/hmrc/referencechecker/ReferenceChecker.scala)
file's last recorded change was `0eb74d0b33cf3af5fea7f0cd2bfda23e9f81cedc`,
24 January 2023 at 11:39:27 UTC. These dates identify the retrieved technical
publication; neither is asserted to be the algorithm's introduction date.

[HMRC domain](https://github.com/hmrc/domain/tree/bc4a37feff08a524529124f757ebcfd9f11290b7)
was retrieved at `bc4a37feff08a524529124f757ebcfd9f11290b7`, committed
11 August 2025 at 16:07:46 UTC. The separate
[SaUtr](https://github.com/hmrc/domain/blob/bc4a37feff08a524529124f757ebcfd9f11290b7/domain-play-30/src/main/scala/uk/gov/hmrc/domain/SaUtr.scala)
and [CtUtr](https://github.com/hmrc/domain/blob/bc4a37feff08a524529124f757ebcfd9f11290b7/domain-play-30/src/main/scala/uk/gov/hmrc/domain/CtUtr.scala)
files last changed at `b7b58d5dfd5b1f46a787d339c76e888808b3c8ec`,
4 August 2025 at 10:23:48 UTC. They establish distinct nominal administrative
types; these files are wrappers, not an independent checksum specification or
allocation oracle. Their Apache-2.0 code is not reused.

The [python-stdnum2.2 UTR documentation](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.gb.utr)
corroborates the ten-digit identifier and first-control position. It is a secondary
witness, never the formation authority. Its LGPL implementation is not read into,
transcribed, linked or vendored with this package. New Oracle fixtures are
source-adjudicated vector replays, not a claimed executed python/stdnum-js run.

One leading or trailing ASCII K is accepted, with ASCII k folded to K and visual
spaces normalized first. More than one K, K at both ends or K within the digits
is refused. HMRC's Self Assessment technical checker explicitly removes one
leading or trailing K. Its Corporation Tax checker uses the plain core. K is Self Assessment
presentation context, not a new checksum or an inferred property of the canonical
value. [HMRC payment guidance](https://www.gov.uk/pay-self-assessment-tax-bill/bank-or-building-society)
separately describes the ten-digit UTR plus K as an eleven-character payment
reference. Canonicalization retains no Self Assessment/Corporation Tax getter.

The current [HMRC UTR design pattern](https://design.tax.service.gov.uk/hmrc-design-patterns/unique-taxpayer-reference/),
read 8 November 2026, explicitly permits ten or thirteen digits, visual spaces
and K at the start or end in its service input. It names the subject as
“This pattern lets the user enter a Unique Taxpayer Reference (UTR).” The page
has no displayed publication or update date; retrieval is not a publication date.
Its removal instruction does not establish the positions or semantics of the
extra three digits. The retrieved technical checker separately requires a
ten-digit core. Consequently the library declares the thirteen-digit envelope
as **unsupported presentation** in `UnsupportedIdentifiers`, returning
`UnsupportedIdentifierClass`; it never fabricates a core by dropping the first
or last three digits. This does not call a longer official representation an
invalid ten-digit UTR. No complete thirteen-digit conversion is claimed.

<a id="gb-vat-provenance"></a>

## United Kingdom VAT number (structure only)

`gb.vat` · `Stdnum\GB\Vat`

**VAT number series.** `series(): Stdnum\GB\VatSeries` distinguishes
`Numeric`, `GovernmentDepartment` (GD) and `HealthAuthority` (HA).
[HMRC VATREG12450](https://www.gov.uk/hmrc-internal-manuals/vat-registration-manual/vatreg12450)
describes the manual records with “a prefix ‘GD’ (for government departments)
or ‘HA’ (for health authorities)”. These are the number series supported
by the November 2020 GB construction table below. They do not determine
an actual holder's status.

For numeric values, `numericCore(): ?string` reads nine digits without
`GB` and `checkDigits(): ?string` returns the final two digits of that
core. `suffix(): ?string` returns the three extra digits when supplied.
`Vat::parse('GB 300 0000 18 000')->suffix()` returns `'000'` and the
nine-digit form returns null. All three numeric readings return null for
GD and HA, including GD000. The getters do not produce an EORI. For an ordinary
nine-digit VAT number without a branch suffix, `EU\Eori::fromGbVat()`
requires three separately supplied customs digits. It builds a GB EORI.
Changing the prefix to XI with `withUkPrefix()` cannot establish eligibility.

| Rule / facet | Source and identifier / period | Grade and limit |
| --- | --- | --- |
| VAT identity, ordinary nine digits and first-seven/final-two structure | HMRC VATREG03700 and EM3058, current pages read 2026-11-08, naming VAT registration | SOURCED current format; formula details in EM3058 are withheld. |
| MOD97 weights 8..2, decimal control orientation, +55 alternative and first-nine branch core | BMF November 2020 printed 8–9, exact GB VAT table and worked example | SOURCED for that historical formation; universal all-period applicability is not certified. |
| GD000–499, HA500–999 and nonzero numeric core | Same exact GB table; current VATREG12450 names GD/HA identity | SOURCED supported historical forms; completeness/current range continuity remains limited. |
| Accept either congruence without historical allocation exclusions | Structural parsing policy; see the exclusions below | UNSOURCED broader applicability/acceptance residual, not an issuance rule. |
| Retain suffix 000 | BMF format 2 requires a positive branch suffix. | UNSOURCED as a VAT allocation. Preserving a supplied 000 can admit an unassigned suffix. |
| GB versus XI contextual boundary | HMRC VAT Notice 725 paragraphs 16.15/16.18 | SOURCED distinct context; future explicit XI integration remains unimplemented. |
| Kind::Vat only | HMRC VAT registration and special manual-record context | SOURCED VAT purpose; no Person/Company classification. |
| ASCII grammar, canonical GB, reason order, masking and separated presentation | Explicit library interface choices | Library policy, not administrative allocation or universal invoice syntax. |
| Faker 2000000–8999999 and MOD97 complement | BMF equation/domain plus bounded library selection and Deterministic generation and time | SOURCED arithmetic/domain avoidance; generation promises structure only. |

Remaining limitations include complete pre-2020 formation, future/current issuance
exceptions, special-series reality coverage, broader historical allocation,
AFRS/non-VAT lexical collisions, branch assignment and holder/status
association. A bounded issued corpus cannot prove population-wide absence of
false negatives or qualify every rejecting special branch. No new issuer
correspondence, open-ended search, standard purchase or synthetic submission is
required or performed.

The Austrian Federal Ministry of Finance's [Information über die Konstruktionsregeln
der Umsatzsteuer-Identifikationsnummern, November 2020](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)
names the subject on printed page 8 as “GB – Großbritannische UID”. The
introduction says the respective member states approved publication under
bilateral arrangements. This is a VAT construction specification, not a personal
TIN, Companies House number, UTR or an algorithm inferred from another library.
Both actual tables on printed pages 8–9 were inspected visually and as text.
The header dates the publication 2 November 2020. It establishes its stated
formation rules for that historical publication; it does not certify complete
historical coverage or every allocation in 2026.

[HMRC VATREG03700](https://www.gov.uk/hmrc-internal-manuals/vat-registration-manual/vatreg03700)
names the “nine-digit registration number”. Its manual was published 6 May 2016
and displays update 27 October 2026 when read on 8 November 2026.
[HMRC EM3058](https://www.gov.uk/hmrc-internal-manuals/enquiry-manual/em3058),
published 12 April 2016, displayed update 30 October 2026, names UK VAT
registration numbers and describes seven data digits and the final two digits
calculated by a formula. It explicitly separates format checking from current
registration and holder identity. Its withheld content is not reconstructed or
presented as a current published full equation.

[HMRC VATAFRS2500](https://www.gov.uk/hmrc-internal-manuals/vat-agricultural-flat-rate-scheme/vatafrs2500),
updated 26 September 2022, corroborates modulus 97 for the newer AFRS certificate
format. Under field identity this is an AFRS certificate, **not VAT registration**: it
supports arithmetic context but does not establish VAT issuance. The page says
the 96x series also serves non-VAT purposes and should not be found on VIES.
No AFRS certificate is used as an issued VAT witness or generated deliberately.

The November 2020 BMF GB VAT table describes format 2 “for Branches”
with “[C10 C11 C12] >000”. The statement covers positive suffixes only.
The same table associates the 000–009 range at positions 1–3 with the
Isle of Man. That historical allocation cannot locate a holder. The
parser continues to retain a supplied 000 suffix for compatibility.
An EORI instruction supplies no rule for issuing VAT numbers.

The Austrian BMF table records the historical format used by `withBranchSuffix()`.
It supplies no assurance that HMRC issues that form today.
[HMRC VGROUPS09010](https://www.gov.uk/hmrc-internal-manuals/vat-groups/vgroups09010)
describes “Branch registrations, which have the same VAT number followed by a four-digit identifier”.
That separate representation falls outside this three-digit method. Preserve
the full source field and confirm the applicable profile before conversion.

GD000–GD499 and HA500–HA999 are exactly the historical BMF supported series.
[HMRC VATREG12450](https://www.gov.uk/hmrc-internal-manuals/vat-registration-manual/vatreg12450)
(same VAT Registration manual dates above) currently names the GD/HA prefixes
for government/health manual records. It does not republish the complete range
table or prove that every historical/current special record is covered. The
range boundary is qualified to the supported historical forms; expansion and
complete historical coverage remain open risks. Prefix alone yields no business
holder, legal-form, active-status or eligibility getter.

[HMRC VAT Notice 725, paragraphs 16.15 and 16.18](https://www.gov.uk/guidance/vat-on-movements-of-goods-between-northern-ireland-and-the-eu)
(published 31 December 2020, updated 1 October 2026) names XI as the Northern
Ireland prefix for the cross-border goods context. Its format illustration is
not a checksum-validity declaration. XI is not silently rewritten to GB.
The scoped national type recognizes a syntactic XI numeric/special envelope as
UnsupportedIdentifierClass; no assertion that XI is inherently invalid follows.

The existing EU dispatcher and its XI gap/matcher remain unchanged. A future
explicit XI context needs its own qualification, registry/scope decision and
independent VIES pathway. GB is outside Region::EU and implements neither
NationalVatNumber nor ExistenceVerifiable. Ordinary GB never goes to VIES.
[European Commission VIES](https://ec.europa.eu/taxation_customs/vies) is a separate
registration service, not an offline formation oracle for ordinary national GB.
Companies House registration and HMRC UTR are separate identifiers. A GB VAT number cannot be converted to either one.

The current [HMRC Check VAT API v2](https://developer.service.hmrc.gov.uk/api-documentation/docs/api/service/vat-registered-companies-api/2.0)
documentation, updated 14 October 2026 and read 8 November, explicitly requires
registration/authentication. No restricted API is accessed and no production
HMRC client is implemented. Public web-check acquisition, where qualified,
is development evidence only, not a runtime dependency or a live adapter.

<a id="gb-nhs-provenance"></a>

## NHS Number

`gb.nhs` · `Stdnum\GB\Nhs`

**PASS for the current ten-digit representation.** `gb.nhs` identifies a person in the NHS numbering system for England, Wales and the Isle of Man. NHS England describes a “unique 10-digit number allocated to every patient in England, Wales and the Isle of Man”. The Scottish CHI number and Northern Ireland Health and Care Number are separately issued. They can collide structurally with this profile. [NHS England](https://www.england.nhs.uk/long-read/the-nhs-number/), [Northern Ireland field](https://archive.datadictionary.nhs.uk/DD%20Release%20September%202025/attributes/health_and_care_number.html), [NHS Wales Data Dictionary](https://www.datadictionary.wales.nhs.uk/WordDocuments/nhsnumber.htm)

- **Representation.** **SOURCED.** The Data Dictionary states “The NHS NUMBER is 10 numeric digits in length.” ISB 0149 requirements 09–11 specify compact input and 3-3-4 display. NHS England also documents hyphens between these three groups. Accept compact ASCII digits or either consistent separator and preserve all ten digits as text. Other transcriptions can fail. [Data Dictionary](https://www.datadictionary.nhs.uk/attributes/nhs_number.html), [format guidance](https://digital.nhs.uk/services/personal-demographics-service/nhs-number), [ISB 0149](https://digital.nhs.uk/binaries/content/assets/website-assets/data-and-information/information-standards/standards-and-collections/isb-0149-nhs-number/01491362010spec.pdf).

- **Control.** **SOURCED.** The Data Dictionary mandates modulus eleven. Weight the first nine digits by 10 down to 2. Subtract the remainder modulo eleven from eleven. Result 11 means zero and result 10 makes the body unusable. The supplied tenth digit must equal the result. All three published NIR test identities pass. [Calculation](https://archive.datadictionary.nhs.uk/DD%20Release%20May%202024/attributes/nhs_number.html), [NIR sandbox specimens](https://digital.nhs.uk/developer/api-catalogue/national-imaging-registry-api/test-data).

- **Historical numbers.** **SOURCED** for the distinction. ISB 0149 dates introduction to 1995. NHS Wales dates the mandate to 1 November 1997 and describes earlier 10–17 character alphanumeric codes. Those older records have no conversion in this contract. Their complete formation is **UNSOURCED** here. [ISB 0149, appendix](https://digital.nhs.uk/binaries/content/assets/website-assets/data-and-information/information-standards/standards-and-collections/isb-0149-nhs-number/01491362010spec.pdf), [NHS Wales](https://www.datadictionary.wales.nhs.uk/WordDocuments/nhsnumber.htm).

- **Generation.** **SOURCED.** NHS England identifies 999 as a synthetic series. Generate an offline example with this prefix and a six-digit serial drawn using the local generator. Draw again for an unusable body. Seed 42 yields `9996011038`. The e-Referral page's illustration has weighted body sum 320, so its printed suffix 6 fails the mandatory control. The illustration establishes the prefix only. The NHS design manual also reserves 9-series examples for testing. [Digital service manual](https://service-manual.nhs.uk/design-system/patterns/ask-for-nhs-numbers) [NHS synthetic data guidance](https://digital.nhs.uk/services/e-referral-service/document-library/synthetic-data-in-live-environments).

No universal allocation table is enforced. Unallocated values and placeholders including all zeros can pass the arithmetic. No real patient corpus or PDS query was used, so the issued-population reality test remains open. The Faker creates no patient record and grants no right to use a number in a live service. NHS England treats the number as identifying when it can be linked to records. String conversion and JSON return canonical text. Select the masked format for display. [Information governance](https://digital.nhs.uk/data-and-information/information-governance/guidance/nhs-numbers-as-identifiers), [synthetic data usage agreement](https://digital.nhs.uk/services/e-referral-service/document-library/synthetic-data-in-live-environments)

<a id="gb-sort-code-provenance"></a>

## Pay.UK domestic sort code

`gb.sort_code` · `Stdnum\GB\SortCode`

Six ASCII digits, compact or grouped 2–2–2 with hyphens.

**Generation.** Six decimal digits with leading zeros preserved.

`gb.sort_code` identifies the domestic routing field allocated to payment service providers. Pay.UK is “responsible for managing the rules and processes relating to sort codes”. The field can also occur inside a UK IBAN. Bank account numbers, building society roll numbers and whole IBANs have distinct contracts. The selector has one purpose, `Kind::Bank`. [Pay.UK sort code information and registration](https://www.wearepay.uk/what-we-do/payment-systems/access-to-payment-systems/getting-started/sort-code-information/)

- **Six decimal digits, retaining all leading zeros.** **SOURCED.** The GOV.UK One Login `sortCode` field is “a string holding a 6-digit numerical code where leading 0 values are maintained” and specifies `[0-9]{6}`. HMRC supplies the leading-zero head office code `090000`. [One Login vocabulary](https://vocab.account.gov.uk/v1/slots/sortCode/) · [HMRC TCM0314400](https://www.gov.uk/hmrc-internal-manuals/tax-credits-manual/tcm0314400).

- **Grouped representation.** **SOURCED.** HMRC's RTI cross-reference guidance prints the originator and recipient columns as `10-00-00` and `30-91-44` and encodes them as consecutive six-digit fields. The value object accepts compact digits or exactly three hyphenated pairs, returns compact digits and offers `SortCodeFormat::Separated`. User interfaces accepting additional spaces or dashes can normalize them before calling this field API. [HMRC, RTI cross-reference, scenario 1](https://assets.publishing.service.gov.uk/media/6447eceb814c6600128d061f/RTI_Hash_Cross_Reference_Guidance.pdf) · [GOV.UK bank details input guidance](https://design-system.service.gov.uk/patterns/bank-details/).

- **Assignment, services and control.** **SOURCED** for the separation of sort code allocation, IBAN-only use, scheme registration and EISCD records. The reviewed Pay.UK and HMRC sources and One Login field specify no standalone checksum or exhaustive historic prefix restrictions. The scalar accepts syntactically correct unallocated, withdrawn and unreachable codes. An account modulus test would need the separate account number. [Pay.UK registration and EISCD](https://www.wearepay.uk/what-we-do/payment-systems/access-to-payment-systems/getting-started/sort-code-information/).

The contract covers the six-position field evidenced in HMRC's historical RTI guidance and the current publications. It makes no assertion about differently structured earlier clearing systems. `fake()` is **LEXICAL_ONLY**. It draws one integer from 0 to 999999 inclusive and zero-pads its decimal spelling to six positions. The resulting synthetic fixture may coincide with a real sort code. No EISCD data are queried or redistributed. The standalone PSP routing field has ordinary textual persistence, raw default formatting, string and JSON, and an explicit full mask. It carries no customer account details.

<a id="gb-upn-provenance"></a>

## Unique pupil number

`gb.upn` · `Stdnum\GB\Upn`

**Allocation fields.** The [DfE guide, Annex A and §6.1][source-1] says
“The UPN is comprised of 13 characters” and distinguishes a temporary serial
as “a two-digit serial number plus a letter”. `usesTemporarySeries(): bool` describes
that spelling, without checking whether a replacement exists.

| Method | Encoded field |
| --- | --- |
| `controlLetter(): string` | Initial control letter |
| `localAuthorityCode(): string` | Three authority digits |
| `establishmentNumber(): string` | Four digits within that authority |
| `allocationYearDigits(): string` | Last two digits of the calendar year in which the academic year of allocation began |
| `serialNumber(): string` | Three characters, including the letter on a temporary UPN |

For example, `Upn::parse('G00100090000H')->serialNumber()` returns
`'00H'`. No century, birth year, pupil identity or current school follows.

**PARTIAL.** In England, schools and local authorities assign the UPN on entry to state-funded schooling. DfE calls it a “13-character code that identifies each pupil”. Welsh school UPNs transfer into the English system. The guide gives separate procedures for Scottish and Northern Irish pupils. The UK country scope covers the documented English and Welsh UPN. It does not establish a common UK pupil register. The ULN is a separate learner number. [DfE UPN publication](https://www.gov.uk/government/publications/unique-pupil-numbers), [UPN guide §§1, 6.7 and Annex A][source-1], [DfE data-item definitions](https://www.gov.uk/guidance/alternative-provision-ap-census/data-items).

- **Permanent and temporary spellings.** **SOURCED.** The first position is an uppercase check letter. The remaining groups are the three-digit local authority, four-digit departmental establishment, two-digit academic year and three-position school serial. Retain zeros. Permanent serials are decimal. Temporary serials end in a letter from the same 23-letter alphabet. The compact ASCII spelling is the DfE exchange form. Lowercase or punctuated transcriptions fail. The four digits for the establishment alone cannot identify a pupil. [DfE guide §6.1 and Annex A][source-1].

- **Check letter.** **SOURCED.** DfE check 1006 says “it must contain the correct check letter”. Multiply positions 2 through 13 by their respective one-based positions and sum. For a temporary UPN, substitute the terminal letter's zero-based alphabet index. The sum modulo 23 indexes the same alphabet, A–Z excluding I, O and S. The leading letter must match. The guide's permanent and temporary examples agree. [2026 KS2 checks 1006–1010](https://www.gov.uk/government/publications/key-stage-2-teacher-assessment-data-collection-technical-specification/2026-key-stage-2-teacher-assessment-technical-specification), [2026 EYFSP table 6](https://assets.publishing.service.gov.uk/media/6942c40b501cdd438f4cf53f/EYFSP_2026_technical_specification_v1.0.pdf).

- **Missing UPN.** **SOURCED.** The looked-after-children return permits UN1–UN5 for circumstances in which an assigned UPN is unavailable. These are reporting codes. Each fails the assigned-number grammar. Replacing a temporary UPN when the original is recovered differs from reporting a missing number. [SSDA903 technical specification 2026–27, UPN](https://assets.publishing.service.gov.uk/media/6909ed5f9456634d9795fd61/CLA_SSDA903_2026-27_Technical_specification_Version_1_0.pdf).

- **Authority, school, year and serial allocations.** **UNSOURCED** for a universal historical denylist. KS2 check 1008 refers to post-April-1999 or pseudo-authority codes for that collection. The guide preserves Welsh assignments and describes local-authority allocation outside ordinary admission. No current school directory or presumed academic-year window can establish the original assignment. Unknown authority codes, non-existent schools and unused serials can therefore pass. An unusual historic spelling or a different UK educational identifier can fail. [KS2 check 1008](https://www.gov.uk/government/publications/key-stage-2-teacher-assessment-data-collection-technical-specification/2026-key-stage-2-teacher-assessment-technical-specification), [DfE guide §§3–6][source-1].

DfE requires a blind pupil number with limited educational disclosure and controlled school allocation. String conversion and JSON return canonical text. Select the masked format for display. Local arithmetic cannot establish the pupil, enrolment, temporary status in a current record or prior issuance. The issuer's examples and independent synthetic fixtures cover all checksum residues and temporary letter values. No pupil records were queried. Issued-population coverage remains open. The DfE's generator supports authorised school allocations. No pupil-number range reserved for public testing was established. [DfE guide §§2, 5–6 and Annex A][source-1].

**Native test-data construction.** Permanent school UPN using the DfE worked authority/school pair 801/2000. Choose a two-digit academic-year ending 00–25 and a three-digit serial 001–999, then calculate the initial letter.

<a id="gb-nino-provenance"></a>

## United Kingdom National Insurance number

`gb.nino` · `Stdnum\GB\Nino`

**Encoded fields.** `prefix(): string`, `serialNumber(): string` and `suffix(): string` return the two letters, six digits including leading zeros and final A–D in canonical case. [HMRC NIM39110](https://www.gov.uk/hmrc-internal-manuals/national-insurance-manual/nim39110) describes the suffix’s historical use for contribution cards. It does not establish contribution status. Prefixes such as PY and PZ alone cannot establish the reference’s administrative origin.

2 permitted prefix letters, 6 digits,and A..D suffix; current prohibited pairs/letters; no checksum.

**Generation.** Fixed `AB` prefix, inclusive 000000..999999, suffix A/B/C/D.

The grades below describe individual authority rules. Library API/presentation
choices are identified separately and have no authority grade.

| Rule | Grade | Source |
| --- | --- | --- |
| Two prefix letters, six decimal digits, one suffix: nine characters | SOURCED | HMRC NIM39110 identity sentence below |
| The exact positional letter exclusions and seven prohibited pairs | SOURCED | NIM39110, prefix section |
| Final suffix A–D | SOURCED | NIM39110, identity and suffix sections |
| Accept other ordinary prefixes, including PY/PZ, without an allocation whitelist | SOURCED | NIM39110, prefix section; administrative history is not a further ordinary-prefix ban |
| No extra numeric serial, checksum, date or demographic rejection | SOURCED | Complete NIM39110 structure; adding those fields would invent a rule |
| Whitespace tolerance and ASCII uppercasing; Raw/Masked/Separated formats | Library decision | The compact/format contract, Privacy and disclosure and this reference; separated output is `AB 12 34 56 A`, masked output reveals the first and last character |
| Resource refusal, reason precedence and safe exception handling | Library decision | Validation and typed failures / Privacy and disclosure |
| AB-only structural generation | Library decision | Sourced HMRC domain, restricted as described above |

**Facets.** `Person` and `Tax` are SOURCED to [GOV.UK's explanation of the National
Insurance number](https://www.gov.uk/national-insurance/your-national-insurance-number),
retrieved 2026-11-07: “You have a National Insurance number to make sure your
National Insurance contributions and tax are recorded against your name only.”
Social contributions fit the existing `Person` vocabulary. No company or VAT
facet, benefit entitlement or identity verification is inferred.

**Related identifiers and coverage.** NIM39110 separately identifies the HMRC
Temporary Reference Number, which permits tax/NIC processing but is not a NINO.
Administrative references using `OO/FY/NC/TN`, and the pension-reporting reference
`PP999999P`, are outside this permanent-number type. Their unsupported disposition
is recorded in the coverage inventory; no broad matcher is inferred from a few
examples. Historical `PY/PZ` references can overlap ordinary accepted syntax, so
their administrative origin cannot be distinguished offline. UTR, VAT registration
and Companies House registered numbers are distinct identifiers and receive no
validation from this class. A submission system accepting a missing suffix does
not redefine the full number this API models.

**Missing issued examples.** No public personal-existence oracle is available.
No personal or generated number was submitted for verification. Authority formation
and fictional illustrations provide structural evidence, not proof that no
issued exception exists. A syntactically accepted number can be unallocated or
an ambiguous administrative reference; no assertion of zero false negatives or
actual allocation follows. This is an explicit personal-oracle limitation.

**Reuse.** HMRC/GOV.UK publishes the manuals under the Open Government Licence
v3.0, subject to its exclusions. This independently written implementation uses
the stated facts and attributed short quotations; it incorporates no library
implementation or personal dataset.

The citation of record is HMRC's [NIM39110](https://www.gov.uk/hmrc-internal-manuals/national-insurance-manual/nim39110),
published 2016-04-11, manual updated 2026-10-07, retrieved 2026-11-07. Its identity
sentence is: “A NINO is made up of 2 letters, 6 numbers and a final letter, which
is always A, B, C, or D.” This is the identifier being validated, rather than an
HMRC reference that happens to use a similar field.

<a id="gb-postcode-provenance"></a>

## United Kingdom postcode

`gb.postcode` · `Stdnum\GB\Postcode`

`gb.postcode` covers the six Royal Mail outward/inward shapes AN, ANN, AAN, AANN, ANA and AANA followed by NAA. “Each Postcode consists of two parts” and table 16 illustrates every shape, including W1P 1BB. The issuer excludes Q/V/X initially, I/Z from the second outward letter and C/I/K/M/O/V from the inward letters. For the letter in ANA it lists A–H, J, K, P, S, T, U, V, W and X. It reserves the third-position R for GIR 0AA, historically used by Girobank. GIR appears in Postzon and is absent from PAF. Non-geographic codes such as SA99 1AA retain the usual grammar. **SOURCED** for these positions, the separated presentation and GIR. [Royal Mail PAF programmers’ guide, pp. 18–20](https://www.poweredbypaf.com/wp-content/uploads/2025/01/Latest-Programmers_guide_Edition-7-Version-6-2.pdf)

**CORROBORATED** for the final outward letter of AANA. The CJS Royal Mail-owned field lists A/B/E/H/M/N/P/R/V/W/X/Y at position four. Royal Mail’s guide illustrates EC1A 1BB and SW1P 3UX. Its less precise reference to the “third alpha position” does not enumerate the fourth character of this shape. Other CJS position rules conflict with the issuer on J in the second position and P in W1P. The issuer’s rules take precedence for those positions. The CJS list could exclude a future or exceptional district suffix. Permitting structurally possible unallocated areas can produce false positives. [CJS Data Standards Catalogue v6, §5.25, p. 146](https://assets.publishing.service.gov.uk/government/uploads/system/uploads/attachment_data/file/862971/cjs-data-standards-catalogue-6.pdf) · [Royal Mail PAF programmers’ guide](https://www.poweredbypaf.com/wp-content/uploads/2025/01/Latest-Programmers_guide_Edition-7-Version-6-2.pdf)

**CORROBORATED historical districts.** The February 2022 ONS Postcode Directory for London contains 180,126 active rows, all within the ordinary envelope. Of 146,088 terminated rows, 3,068 have additionally observed outward districts W1M (761), W1N (684), W1R (813) or W1Y (810). Examples include W1M 9LE, W1N 9LG, W1R 9WB and W1Y 9PF. Accept the four exact historical outward districts with the ordinary inward grammar. The dated records prove use of those districts. Extending them to every structurally matching suffix can accept unassigned strings. This regional extract cannot establish historical completeness elsewhere. [Greater London Authority, ONS Postcode Directory for London, February 2022](https://data.london.gov.uk/dataset/postcode-directory-for-london-exp5p)

Royal Mail publishes XM4 5HQ for its Santa service. Accept this exact second exception. Crown Dependency and British Forces postcodes with the qualified shapes fit. The standalone BFPO number, Overseas Territory-specific codes, database placeholders and pre-standard historical encodings are outside the specified family. No territory alias or residency inference follows. ONS includes the Channel Islands and Isle of Man in its published postcode population. [Royal Mail Santa address](https://www.royalmail.com/christmas/letters-to-santa) · [ONS postal geography](https://www.ons.gov.uk/methodology/geography/ukgeographies/postalgeography) · [British Forces Post Office](https://www.gov.uk/bfpo/how-to-address-bfpo-mail)

Accept compact ASCII text or exactly one separating space before the inward code. ASCII lowercase is an explicit input convenience. Compact uppercase text is canonical. Separated format restores the space. The synthetic Faker chooses the AN form with M, a district digit, an inward digit and two independently drawn allowed inward letters. Neither the Faker nor the parser checks PAF, present usage, delivery or address correspondence.

For a nonempty compact value entirely within the field alphabet, wrong width yields `InvalidLength`. Other malformed spellings yield `InvalidFormat`. Inputs over the common byte limit receive the library’s resource refusal first. [Validation and typed failures](../development/architecture.md#validation-and-typed-failures)

[source-1]: https://assets.publishing.service.gov.uk/media/5cfa739a40f0b663fd865a6a/UPN_Guide_1.2.pdf
