# Evidence and open questions by rule

Use the rule ID or PHP class to find an accepting or rejecting rule with incomplete issuer evidence. Each entry gives the grade, what the available sources establish and what evidence would change the rule. [Identifier references](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/README.md) · [Evidence grades](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/research.md#evidence-grades)

<!-- BEGIN GENERATED: provenance (composer generate-provenance) -->

This register covers 556 rules that affect acceptance or rejection. For 176 **corroborated** rules, an example or implementation supports the rule while issuer evidence remains incomplete. The other 380 are **unsourced**. Each record describes the available evidence, consequences, and what would settle the question.


## `Global\Bic`

### global-bic-former-country-retention

**UNSOURCED.** ACCEPTANCE: retain the 25 formerly assigned ISO country components AN BU CS CT DD DY FQ FX HV JT MI NH NQ NT PC PU PZ RH SU TP VD WK YD YU ZR in general BIC syntax. Country-code history does not establish current BIC assignment.

**Evidence.** SWIFT BIC Policy and BIC Registration Procedures, both internally 31 March 2026: https://www2.swift.com/knowledgecentre/rest/v1/publications/bic_policy/_latest/bic_policy.pdf and https://www2.swift.com/knowledgecentre/rest/v1/publications/s_bic_rgston_prcds/1.0/s_bic_rgston_prcds.pdf. Procedures section 5 requires RA/ISO consultation on amended or expired country codes; it supplies no complete retained-code list. Historical code identities are CORROBORATED by the German National Library ISO 3166-3 table, 28 January 2020, page 8: https://wiki.dnb.de/download/attachments/90411323/02-laendercodes_2020-01-28_alph.pdf. ISO OBP history was not readable through the text acquisition route.

**Open question.** A versioned SWIFT Registration Authority inventory or rule of retained/deleted BIC country components and periods. COST OF ACCEPTANCE: 25 extra country positions, each admitting 36^6 + 36^9 lexical BIC8/BIC11 strings, without a current-retention or allocation claim. These are mathematical domains, not issued populations or measured error rates. Rejecting all former codes solely because ISO deleted them could refuse historical BICs. Other RA exceptions and complete issued-number coverage remain open risks. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-bic-provenance)

## `Global\CasRn`

### global-cas-rn-scope

**UNSOURCED.** The local parser cannot verify allocation. A CAS-authorised testing series for generation remains unqualified.

**Evidence.** CAS publishes the grouping, weighted calculation and sequential assignment.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in global.cas_rn. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-cas-rn-provenance)

## `Global\Cfi`

### global-cfi-combinations-unchecked

**UNSOURCED.** ACCEPTANCE: every six-letter ASCII CFI-shaped value, without current or historical category/group/attribute combination validation.

**Evidence.** ISO10962:2021 edition 5 confirmed 2026; SIX https://www.six-group.com/dam/download/financial-information/data-center/cfi/cfi-20210507-current.xlsx and maintenance-agency guidelines; ANNA identifiers reviewed 12 November 2026. The current 94-sheet list is accessible and its ES subset qualifies generation. It is not a complete historical acceptance oracle; the SIX tool retains historical versions and the maintenance guide discourages rather than prohibits deprecated entries. No complete redistribution licence or clean paid standard body was obtained.

**Open question.** Competent, legally usable current and historical classification evidence before enforcing combination membership. COST OF ACCEPTANCE: all 26^6=308915776 lexical strings pass, including undefined categories/groups and impossible attribute tuples; the valid-classification share is not measured. X is not a generic unknown category and M is contextual. A successful parse proves neither maintained-list membership nor instrument assignment/existence/status. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-cfi-provenance)

## `Global\Doi`

### global-doi-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: numeric directory/registrant components and a Unicode 17.0 Graphic suffix without allocation, assignment or existence verification.

**Evidence.** ISO26324:2025 edition 3 March 2025 https://www.iso.org/standard/88862.html public sample 4.1.1; DOI Foundation Handbook September 2025 https://www.doi.org/doi-handbook/DOIHandbook_2025.pdf printed 37–41/body 4.3–4.7, accessed 10 November 2026. Only public ISO general-characteristics text was read; protected prefix/representation clauses remain unverified. Competent Foundation syntax permits numeric future directories and multi-component registrant codes. No allocation directory or live DOI resolution/registration request was used.

**Open question.** A separately scoped lawful assignment service if existence validation is requested. COST OF ACCEPTANCE: all matching Unicode 17.0 names within the 128-byte implementation bound remain locally admissible; unallocated share unknown. No registration, resolution, existence, persistence, ownership, authorized prefix, unique/reserved or unassigned test value is promised. Six published illustrations are bounded specimens, not exhaustive issued-population evidence; future Unicode additions require a data refresh. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-doi-provenance)

### global-doi-nonempty-suffix

**CORROBORATED.** REJECTION: a missing suffix after the structural solidus is treated as an absent identifier component.

**Evidence.** DOI Foundation Handbook September 2025 https://www.doi.org/doi-handbook/DOIHandbook_2025.pdf printed 37–38/body 4.3.1 and 4.3.3 describes prefix and suffix components. The public ISO26324:2025 preview ends during 4.1.1; its protected suffix clause was not read. No accessible text independently states a numerical minimum suffix length. This is an explicit interpretation of component presence, not a quoted 1+ equation.

**Open question.** Competent explicit minimum-suffix rule or a published empty-suffix DOI specimen. COST OF REJECTION: one empty suffix per otherwise accepted prefix is excluded; the missing explicit minimum leaves an open false-negative risk. No universal absence of false negatives is claimed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-doi-provenance)

## `Global\Duns`

### global-duns-historical-control

**UNSOURCED.** The nine-digit envelope includes historical bodies with a mistyped final digit.

**Evidence.** D&B Direct glossary, NBSIR 74-466 Appendix B and OpenPeppol ICD 0060 usage notes separate historical control formation from the later nine-digit field.

**Open question.** An issuer-defined population or transition that can be identified from the field itself. A universal rejection loses later series. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-duns-provenance)

## `Global\Eic`

### global-eic-allocation-history

**UNSOURCED.** Current object and character grammar applies without an office or allocation directory.

**Evidence.** ENTSO-E reference manual 5.5 §§4–5, revision record, data exchange guide and national LIO examples.

**Open question.** Earlier schemes, including the retired asterisk, and comprehensive local formation rules. Legacy values can fail and an unallocated code can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-eic-provenance)

### global-eic-office-encoding

**CORROBORATED.** The two issuing-office positions are decimal in the supported EIC profile.

**Evidence.** Corroborating evidence: Elering explicitly describes two digits. ENTSO-E central manual §5.3 calls them characters and shows decimal examples.

**Open question.** A central cross-period restriction of the office alphabet. An otherwise valid nondecimal issuing office would fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-eic-provenance)

## `Global\Eid`

### global-eid-range

**UNSOURCED.** A correctly checked EID may bear an unassigned range, including an unrecognised E.118-based allocation.

**Evidence.** SGP.29 and SGP.22 distinguish historical and current range assignment.

**Open question.** An exhaustive historical and current range-holder table qualified for offline use. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-eid-provenance)

## `Global\Eui48`

### global-eui48-scope

**UNSOURCED.** Modern IEEE OUI scope excludes early local-bit BlockIDs. Assignment and legitimate use by a device are not checked.

**Evidence.** IEEE defines OUI-based identifiers and historical BlockIDs. IANA designates a documentation block.

**Open question.** An IEEE instrument extending the individual OUI-based scope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-eui48-provenance)

## `Global\Gln`

### global-gln-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every twelve-digit body and its GS1 MOD10 control, including zeroes, without company-prefix or location/party assignment verification.

**Evidence.** GS1 AISBL General Specifications 26.0.0, Ratified January 2026, https://ref.gs1.org/standards/genspecs/26.0.0/, actual 579-page PDF read 10 November 2026: sections 1.3.3–1.3.4/tables 1-11–1-12 pp49–54 name GLN and distinguish parties/locations; section 4.5.1 pp288–289 covers variable allocation and expressly permits GLN/GTIN13 equal values; section 7.9.1 p544 sources control separately. Main GLN landing page returned 403. No company-prefix licensing or assignment service was queried.

**Open question.** Separately scoped competent allocation evidence if assignment validation is requested. COST OF ACCEPTANCE: all 10^12 control-compatible bodies remain locally admissible; the unallocated share is unknown. No licensed prefix, registered party/location, existence, ownership, issuance, nonassignment, reservation or uniqueness guarantee. Local Faker values can collide with assignments. Official specimens are bounded formation witnesses, not exhaustive issued-population evidence; open risk for issued numbers remains. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-gln-provenance)

## `Global\Grid`

### global-grid-allocation

**UNSOURCED.** The issuer code and release sequence can be unallocated. A passing control does not establish registration or rights.

**Evidence.** IFPI GRid Standard versions 2.1 and 2.2, clauses 5–7 and Annex C, and implementing handbook section 6.

**Open question.** A competent issuer allocation or reserved test domain and independent release registration evidence. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-grid-provenance)

## `Global\Iccid`

### global-iccid-scope

**UNSOURCED.** Unassigned issuer codes and accounts pass the checksum. Carrier representations outside the documented complete-number profiles can fail.

**Evidence.** ITU-T E.118 (09/2025), GSMA SGP.02, SGP.22 and Broadband Forum TR-181 document the complete number and representation variants.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in global.iccid. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-iccid-provenance)

## `Global\Imei`

### global-imei-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every fourteen-digit TAC/SNR body and its Luhn display control, including zeroes, without TAC allocation, sequential serial assignment or device authentication.

**Evidence.** ETSI/3GPP TS23.003 v19.8.0 October 2026, https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.08.00_60/ts_123003v190800p.pdf, clauses 6.2-6.4 pp42-43 and normative AnnexB pp154-155; GSMA TS.06 v28.1 September 2025, https://imeidb.gsma.com/imei/resources/documents/TS.06%20v28.1%20IMEI%20Allocation%20and%20Approval%20Process.pdf, current formation and informative historical AnnexD. Actual PDFs read 11 November 2026. GSMA landing page 403 supplies no evidence. No TAC/device registry or real-device dataset was consulted.

**Open question.** Separately scoped competent allocation evidence if assignment verification is requested. COST OF ACCEPTANCE: all 10^14 checksum-compatible bodies remain locally admissible; the unallocated share is unknown. No authorized TAC, manufacturer/model association, sequential allocation, actual device, authenticity, registration, uniqueness, nonassignment or reserved test-value guarantee. Published AnnexB arithmetic example is a bounded formation witness, not exhaustive issued-population coverage; open risk for issued numbers remains. Historical TAC6/FAC2 text stays parseable without inferring a modern TAC allocation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-imei-provenance)

## `Global\Imeisv`

### global-imeisv-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all sixteen decimal positions without an invented checksum or TAC/SNR/SVN assignment check; reserved SVN 99 retained structurally and explicitly identified.

**Evidence.** ETSI/3GPP TS23.003 v19.8.0 October 2026, https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.08.00_60/ts_123003v190800p.pdf, clauses 6.2.2-6.3 pp42-43 names IMEISV, SVN2 and reserved 99; GSMA TS.06 v28.1 September 2025, informative AnnexC.3-C.4 p27 gives ordinary 00-98; RFC7254 May 2014 section 4.1 supplies a TAC/SNR/SVN illustrative URN from which the bare example is reconstructed. Actual primary PDFs read 11 November 2026. No allocation, software-version or live device service was queried.

**Open question.** Separately scoped lawful allocation or software-assignment evidence if requested. COST OF ACCEPTANCE: all 10^16 decimal strings remain structurally admissible, including 10^14 with reserved 99 versus 99x10^14 ordinary-version strings. The reserved flag is not issuance eligibility, and no allocation or actual software is inferred for 00-98. Faker uses only ordinary 00-98 but can collide with real assignments. No device/authenticity/manufacturer/model/registration/uniqueness/nonassignment guarantee. Bounded published reconstruction does not test the issued population; open risk for issued numbers remains. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-imeisv-provenance)

## `Global\Imo`

### global-imo-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all six decimal body digits, including leading zeros and allzero, with the weighted MOD10 control, without ship allocation, existence or issuing-namespace verification.

**Evidence.** Read 11 November 2026: A.1215(34) Annex 5 names seven-digit ship numbers; Annex 24 separately names IMO Company/RegisteredOwner numbers. CL5096 paragraph 10 says allocation does not define ship status. The S&P extension FAQ linked by IMO https://www.imo.org/en/mediacentre/pages/whatsnew-1827.aspx page 2 describes approximately 900000 combinations between 1000000 and 9999999 asofSeptember 2022; this historical interval does not establish every current/historical allocation boundary. No vessel dataset, authenticated register, registration request or online vessel lookup was consulted.

**Open question.** Separately scoped competent historical/current allocation rules and issued-population evidence before adding a leading-digit rejection or existence feature. COST OF ACCEPTANCE: all 1000000 checksum-compatible bodies pass, including 100000 zero-leading bodies beyond the narrower 900000 nonzero-leading synthetic subset; the unallocated share is unknown. No registration, existence, identity, flag, ownership, vessel status, uniqueness, reservation or nonassignment guarantee. Bare digit collisions cannot distinguish IMO ship from company/owner or other identities. Eight-digit future numbers, labelled company/owner forms, MMSI and ENI are outside this API. Open issued-population risk remains. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-imo-provenance)

### global-imo-checksum

**CORROBORATED.** REJECTION: current seven-digit IMO ship control equals six body digits weighted 7,6,5,4,3,2 modulo 10. The conflicting issuer illustration 8712345 fails; no special case.

**Evidence.** Read 11 November 2026: current IMO scheme page https://www.imo.org/en/ourwork/iiis/pages/imo-identification-number-schemes.aspx, A.1215(34) adopted 3 December 2025 Annex 5/page 3, CL5096 dated 27 February 2026 and S&P https://imonumbers.ihs.com/Home/About establish ship identity/current seven digits but do not publish the equation in the acquired texts. IMO/S&P historical extension FAQ page 1 establishes six sequential digits plus control. Revenue AIS V2 including CCI Business Rules and Conditions v3.09 dated 21 October 2026, https://www.revenue.ie/ga/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf, BR7040/page 34 explicitly names the IMO ship N7 field, weights 7..2, MOD10 and IMO7654329 sum 139. This is a consuming authority equation, not an IMO issuer formation specification. Current IMO illustrates 8712345 despite weighted sum 128/control 8.

**Open question.** Competent IMO or scheme-provider complete ship-control equation and clarification of the conflicting 8712345 illustration, with any historical exceptions. COST OF REJECTION: the weighted rule rejects nine decimal controls per body including the inconsistent official illustration; universal issued/historical applicability is not proven. Revenue worked example supplies bounded issued-number evidence, not exhaustive real-ship coverage. No real vessel lookup or exception invented. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-imo-provenance)

## `Global\Imsi`

### global-imsi-scope

**UNSOURCED.** Syntactic success admits unallocated network codes, unrelated decimal identifiers and nonexistent subscriptions.

**Evidence.** ITU-T E.212 and 3GPP TS 23.003 describe the country-dependent MNC length.

**Open question.** Operator or allocation evidence for the relevant network and period. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-imsi-provenance)

## `Global\Isan`

### global-isan-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all sixteen hexadecimal body positions and their MOD 37,36 control, including zero fields, without registered-work verification.

**Evidence.** ISO15706-1:2023 edition 2 January 2023 public preview https://www.iso.org/standard/83123.html, ISAN-IA Check Characters Calculation v2.0 (23 February 2007) https://isan.org/docs/isan_check_digit_calculation_v2.0.pdf pp4–7, and User Guide v2.4 (5 September 2016) https://www.isan.org/docs/isan_user_guide.pdf pp7–9, read 10 November 2026. Structure/control are sourced separately; complete allocation data and the protected normative remainder were not acquired. Official illustrations are checked independently; defective printed examples are documented rather than ratified.

**Open question.** Separately scoped lawful complete allocation evidence, if registration validation is ever requested. COST OF ACCEPTANCE: all 16^16 checksum-compatible bodies remain admissible; the unallocated share is unknown. No registered work, title, creator, rightsholder, copyright, existence/status, unique/reserved or unassigned-test guarantee. Synthetic outputs can collide with assignments. Bounded official illustrations leave an explicit open issued-population risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isan-provenance)

## `Global\Isbn10`

### global-isbn10-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: any nine-digit ASCII body and its historical MOD11 control, without group or publisher-range allocation validation.

**Evidence.** International ISBN Agency https://www.isbn-international.org/range_file_generation and https://www.isbn-international.org/export_rangemessage.xml, retrieved 9 November 2026 UTC; Users Manual seventh edition, London 2017, https://www.isbn-international.org/content/isbn-users-manual/29?lang=en; Library of Congress MARC020, September 2013, https://www.loc.gov/marc/bibliographic/bd020.html. Exact publisher boundaries require range data. The Agency expressly restricts republication in original or converted formats without written permission; no substantial dataset is bundled. Published control rules are separately SOURCED.

**Open question.** A separately qualified lawful, complete, versioned allocation dataset and historical applicability policy. COST OF ACCEPTANCE: 1,000,000,000 arithmetic bodies remain admissible, including undefined groups and unassigned registrant ranges; the actual false-positive count against issued publications is unknown. No publisher/title/edition identity, ownership or existence is verified. Minimal source specimens do not establish complete historical reality coverage. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isbn10-provenance)

## `Global\Isbn13`

### global-isbn13-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: any 978/979 arithmetic body except 9790 ISMN, without current group or publisher-range allocation validation.

**Evidence.** International ISBN Agency https://www.isbn-international.org/range_file_generation and https://www.isbn-international.org/export_rangemessage.xml, retrieved 9 November 2026 UTC; Users Manual seventh edition, London 2017, https://www.isbn-international.org/content/isbn-users-manual/29?lang=en. The range message distinguishes undefined registration groups and registrant ranges. Its original/converted republication requires written permission; public access supplies no MIT redistribution grant. https://ismn-international.org/ismn/the-ismn/ separately identifies the excluded 9790 ISMN namespace.

**Open question.** A separately qualified lawful, complete, versioned allocation dataset and historical policy. COST OF ACCEPTANCE: 1,900,000,000 arithmetic bodies (978 plus 979 excluding 9790) remain admissible, including undefined groups and unassigned registrant ranges; no count of actually invalid issued books is asserted. No publisher/title/edition identity, copyright, existence or availability is verified. A few competent specimens are not a universal reality test. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isbn13-provenance)

## `Global\Isil`

### global-isil-allocation

**UNSOURCED.** Prefix and local-code allocation and agency-specific case equality are not checked. A syntactically accepted unit may have no issuing agency.

**Evidence.** Danish registration authority, HAEU non-country agency, national Austrian and Korean agencies and ISO 15511.

**Open question.** Applicable historical assignments and unit policies for the individual registration agencies. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isil-provenance)

### global-isil-unit-width

**CORROBORATED.** The ordinary unit is at most eleven positions. The separately documented Korean extension has fourteen decimal unit positions.

**Evidence.** ISO 15511:2019 public clause 4.1, its FDIS clause 4.3, ISO 15511:2011 clause 4.3, OBVSG policy and the Korean national agency.

**Open question.** Direct current clause 4.3 and authority evidence for additional exceptional agency-specific forms. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isil-provenance)

## `Global\Isin`

### global-isin-prefix-policy

**UNSOURCED.** Finite structural prefix policy: 249 current national codes, AN CS NQ YU ZR, and EU EZ XA XB XC XD XK XS XT. Five former-code families are retained without dating input; other historical families remain unqualified.

**Evidence.** ANNA January 2024 prefix references https://anna-web.org/wp-content/uploads/2024/01/ISIN-prefixes_0124.pdf and ISIN-prefixes_0124-1.pdf; current Guidelines Version 26 June 2026, https://anna-web.org/wp-content/uploads/2026/06/ISIN-Guidelines-Version-26-Jun-2026.pdf, sections 2.2.9, 2.2.21, 3.10 and 5; current member table https://anna-web.org/anna-members/ headed 12 June 2026. These name the exact ISIN and qualify code identities and special contexts, not a complete historical issuance inventory. QZ names UPI and supplies no ISIN authorization. OeNB AWBET guidance distinguishes internal XF references from ISO 6166 ISINs.

**Open question.** A competent versioned inventory of retained historical ISIN prefixes, periods and issued special/historical specimens. COST OF ACCEPTANCE: the five retained former families each admit 36^9 arithmetic NSIN bodies without dating them or establishing assignment rights. COST OF THE FINITE BOUNDARY: unknown historical families outside these 263 prefixes remain coverage risks; exclusion does not prove they were never used. The four ordinary US/DE/FR observations are not a universal reality proof. No all-X wildcard or BIC/IBAN country policy is imported. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-isin-provenance)

## `Global\Ismn`

### global-ismn-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every 9790 eight-digit body with GS1 MOD10 control, equivalently historical M plus that body and the same control, without registrant or publication allocation validation.

**Evidence.** International ISMN Agency https://ismn-international.org/ismn/the-ismn/, https://ismn-international.org/ismn/ranges/ and linked Users Manual fifth revised edition 2016 https://ismn-international.org/web_ismn_users_manual_2016/, read 10 November 2026. They publish structural ranges, control and assignment procedures, not a complete historical issuance oracle. The publisher directory was not bulk acquired, imported or queried; public access does not establish wholesale MIT redistribution permission. Structure/control and component-length rules are separately SOURCED.

**Open question.** A separately qualified complete historical allocation/edition source and reuse policy, if membership verification is ever scoped. COST OF ACCEPTANCE: all 100,000,000 checksum-compatible eight-digit bodies are admissible; the unallocated share and actual false-positive count are unknown. No registrant identity, publication/title/edition existence, rights ownership, assignment date, active registration or GS1 product record is verified. Bounded official specimens and publisher observations are not exhaustive issued-number evidence. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-ismn-provenance)

## `Global\Isni`

### global-isni-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: any fifteen ASCII decimal body digits and their ISO MOD 11-2 control, including body zero, without ISNI allocation verification.

**Evidence.** ISO27729:2024 edition 2 public section 4 and complete AnnexesA/B https://www.iso.org/standard/87177.html and https://cdn.standards.iteh.ai/samples/87177/3bea4cd1719644159883964978cc57fa/ISO-27729-2024.pdf, read 10 November 2026; exact structure/control are separately SOURCED. ISO authority listing and Bowker https://isni.bowker.com/faqs distinguish public identities and registration. ISNI how-it-works, linked-data and information-licence direct requests returned 403; no inaccessible policy is claimed absent. No registry, private-person metadata or generated identifier was queried.

**Open question.** Separately qualified lawful allocation evidence and reuse terms, if assignment validation is ever requested. COST OF ACCEPTANCE: all 10^15 arithmetic bodies remain admissible; the unallocated share is unknown. No official assignment, public-identity existence, holder classification, relationship, metadata/status, rights, uniqueness or reserved-test guarantee. Shared ORCID arithmetic confers no ISNI assignment; no invented prefix/all-zero exclusion. The official AnnexA example is illustrative, not an issued record; missing issued-population reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isni-provenance)

## `Global\Iso6346`

### global-iso6346-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every A-Z owner 3, U/J/Z category and six-digit serial with mapped MOD11 control, including zero serials and remainder 10, without owner-prefix registration/licensing or container assignment/existence verification.

**Evidence.** Read 11 November 2026: ISO6346:2022 corrected public sample clauses 4.1.1-4.1.5 and 7.2.1.1; https://www.bic-code.org/identification-number/ names owner prefix, equipment category, serial and check digit. The sourced lexical/control rules do not supply allocation state. Historical normativeAnnexA.4 recommends avoiding remainder 10 where zero duplication matters; it imposes no blanket structural ban. No BIC owner directory or container assignment/existence register was consulted or redistributed.

**Open question.** Separately scoped competent allocation/assignment evidence if existence validation is requested. COST OF ACCEPTANCE: all 26³ × 3 × 10⁶ = 52,728,000,000 checksum-compatible bodies remain locally admissible; the unallocated share is unknown. No registered/licensed owner prefix, actual container, assignment, ownership, uniqueness, reservation, nonassignment, operational status, size/type or CSC compliance is certified. Synthetic values can collide with real assignments. Published illustrations are bounded witnesses, leaving an open issued-population risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-iso6346-provenance)

### global-iso6346-checksum

**CORROBORATED.** REJECTION: current ISO6346 letter values A10 through Z38 skipping 11/22/33, weights 2^0..2^9, MOD11 and remainder 0/10 mapped to 0; exact historical arithmetic is sourced, current applicability remains corroborated.

**Evidence.** Read 11 November 2026: ISO6346:2022 edition 4 corrected 2022-08 public sample foreword names TableA.1 B-F correction 12/13/14/15/16; clauses 4.1.1-4.1.5 name the identifier/fields and AnnexA. BIS IS6928:2001 identical adoption ISO6346:1995, https://law.resource.org/pub/in/bis/S13/is.6928.2001.pdf, national foreword and normativeAnnexA.1-A.5 pp10-11 state the complete historical table/weights/modulus/remainder mapping. This primary publication was read through a third-party mirror. Current https://www.bic-code.org/check-digit-calculator/ and its read-only calculator responses corroborate U/J/Z, leading zeros, worked examples and both zero remainders. Full 2022 normativeAnnexA was not acquired. ISO83558 remainsPublished;90821 edition 5 is Under publication 60.00, not a published replacement.

**Open question.** Read the complete current normativeAnnexA from authorized access and confirm table, weights, both zero remainders and applicability. COST OF REJECTION: a wrong current arithmetic extension could reject issued identifiers despite historical primary text and bounded current calculator agreement; exhaustive issued/historical coverage is not proven. Remainder 10 is accepted, not rejected from historical allocation advice. Published illustrations qualify bounded issued-number evidence only; no universal absence of false negatives is asserted. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-iso6346-provenance)

## `Global\Isrc`

### global-isrc-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every ISRC grammar tuple within the October 2026 agency code set, except TC reference-year26..99 and the two explicitly nonallocatable illustrative prefixes, without five-character prefix allocation or designation-subrange validation.

**Evidence.** IFPI Handbook fourth edition 2021 sections 3.3/4.7 https://www.ifpi.org/wp-content/uploads/2021/02/ISRC_Handbook.pdf, Bulletin 2015/01 revision 3 https://isrc.ifpi.org/images/downloads/Bulletin_2015-01_-_Validating_ISRC_Codes.pdf, current Agency Code Allocations October 2026 https://isrc.ifpi.org/images/downloads/Valid-Characters-in-the-ISRC-Prefix.pdf and US agency guidance https://usisrc.org/guidance-support/, read 10 November 2026. These sources qualify the structural rules, not complete historical registrant/designation allocation data. No recording database was harvested or generated value queried.

**Open question.** A separately qualified complete historical allocation source and reuse policy, if allocation validation is ever scoped. COST OF ACCEPTANCE: 228 agency components each admit 36^3 prefix suffixes,100 reference-year fields and 100000 designations, less TC26..99 and the two illustrative prefix families. The unallocated share is unknown; QX historical-anomaly restrictions beyond membership are not invented. No recording existence, uniqueness, artist/title/label/owner, nationality, actual assignment/recording/release/copyright date, registration, rights or status is established. Bounded specimens leave an open historical/special-code risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-isrc-provenance)

## `Global\Iswc`

### global-iswc-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: ordinary T plus any positive nine-digit work number and its weighted MOD10 control, without allocation or registered-work verification.

**Evidence.** ISO15707:2022 public sections 4/AnnexA; CISAC/ISWC https://www.iswc.org/iswc, https://www.iswc.org/iswc-usage, https://www.iswc.org/get-iswc, https://www.iswc.org/open-data and third-party access specification change record 19 December 2022, read 10 November 2026. Current RA publications specify T and centralized agency allocation; the ISO extension power is not an allocation of other prefixes. No credentialed portal, whole registry release, subscriber dataset or generated-code lookup was used.

**Open question.** A separately scoped, lawful, complete historical assignment source and reuse policy, if registration validation is ever requested. COST OF ACCEPTANCE: 999999999 positive checksum-compatible codes remain admissible; the unallocated share is unknown. No work existence/registration, assignment authority, title/creator/publisher, copyright/royalty/licensing status, nationality, date or recording/score relationship follows. A missing portal record can reflect preJuly 2020 reconciliation and is not a structural negative. Future non-T assignments require separately qualified scope and arithmetic; bounded reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-iswc-provenance)

### global-iswc-weighted-control

**CORROBORATED.** Ordinary T control: prefix contribution 1, nine work digits weighted 1..9 from the left, final decimal complement modulo 10 including zero.

**Evidence.** ISO15707:2022 edition 2 catalogue https://www.iso.org/standard/83125.html and public preview https://cdn.standards.iteh.ai/samples/83125/8adf68d27507472b892f3370f710813e/ISO-15707-2022.pdf, read 10 November 2026; the preview ends at AnnexA before the AnnexB equation. Historical ISO 2001 previews, authorized standards-body previews and public CISAC API publications were checked. CISAC https://www.iswc.org/sites/iswc/files/files/2024-08/Specification%20-%203rd%20Party%20access.pdf requires AnnexB validity but does not reproduce its calculation. The exact arithmetic agrees with TeppoVuori technical documentation https://tarkistusmerkit.teppovuori.fi/tarkmerk.htm, an executed development oracle and independently authored full-code vectors; none is promoted to an issuer equation. See global.iswc for version, ancestry and access limits.

**Open question.** Lawful access to the applicable complete ISO15707 AnnexB, or a competent Registration Authority publication stating the exact weights, prefix contribution and control mapping. Until then the equation remains CORROBORATED; bounded official illustrations and observed work codes do not establish universal historical applicability or absence of false negatives. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-iswc-provenance)

## `Global\Lei`

### global-lei-mod97-current-continuity

**CORROBORATED.** A=10 through Z=35 decimal expansion in original order; forward control is 98 minus the remainder of the expanded body followed by 00.

**Evidence.** ISO 17442-1:2020, confirmed 2026, https://www.iso.org/standard/78829.html: the public preview section 5.1 states full expanded remainder one and controls 02-98; section 5.2 is outside that preview. The exact procedure is primary-sourced in ISO 17442:2019 section 5.2, https://cdn.standards.iteh.ai/samples/75998/2b77042cb3a346fda3b26dfd6bfd42ca/ISO-17442-2019.pdf, for that historical edition. Corroborating evidence: the actual 2019 primary equation, the current 2020 public control relationship and three separately retrieved public GLEIF legal-organisation records; no copied library implementation or independent multi-library claim.

**Open question.** Read the current edition section 5.2 or obtain a current competent publication of the complete conversion/forward procedure. Modern structure and the current remainder-one relationship are separately SOURCED; the detailed current-edition continuity remains qualified. No checksum result establishes assignment, registration or entity status. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-lei-provenance)

### global-lei-control-pair-history

**UNSOURCED.** ACCEPTANCE: modulo-valid 00, 01 or 99 final pairs are retained without verifying the historical registration date.

**Evidence.** ISO 17442-1:2020 section 5.1 explicitly excludes these pairs from modern formation. GLEIF Data Quality Checks v2.0, 5 December 2017, C000066 and its change log, https://www.gleif.org/_documents/blog/20171205-gleif-enhances-its-data-quality-management-program-to-maximize-transparency-on-data-quality-achieved-in-the-global-lei-system/2017-12-05_LEI-Data-Quality-Checks_v%202.0.pdf, explicitly retains legacy codes and applies its check from initial registration 2013-07-27. Current GLEIF DQ v3.5/v1.9, 29 April 2026, C000066/v3.0.1, https://www.gleif.org/lei-data/gleif-data-quality-management/data-quality-checks/2026-04-29_dqc_rulesetting_3.5_v1.9_final.xlsx, applies the modern ISO check from initial registration 2016-07-07 for its stated registration statuses; earlier records are not applicable. This is a clarification boundary, not a universal issue-date inference.

**Open question.** Current competent historical-retention rules with dated issued examples of these pairs. COST OF ACCEPTANCE: one additional congruent spelling for a body in each of three modulo-residue classes; arbitrary pair 00/01/99 still fails unless the complete expansion remainders to one. No such issued control-pair specimen was acquired in the bounded corpus: historical completeness remains an open reality risk. Generation always emits 02-98. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-lei-provenance)

### global-lei-reserved-field-history

**UNSOURCED.** ACCEPTANCE: positions 5-6 can be any ASCII alphanumeric pair when the full LEI control passes, without registration-date verification.

**Evidence.** ROC https://www.leiroc.org/lei.htm describes modern reserved 00 and the pre-30-November-2012 initial-prefix exception. ISO 17442-1:2020 section 4 defines 18!c2!n. Current GLEIF records for the two fixed JPMorgan legal organisations retain non-00 fields and initial registration in June 2012 (tests/Reality/corpora/global-lei-issued.json). These sources establish real historical exceptions, not allocation of every broader tuple.

**Open question.** A complete versioned historical allocation rule and period-qualified corpus. COST OF ACCEPTANCE: the other 1,295 fifth/sixth-position tuples remain structurally admissible, subject to the unchanged MOD97 check, without proving any was assigned. The Faker always uses modern 00; no current issuer membership or Managing LOU inference follows. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-lei-provenance)

## `Global\Meid`

### global-meid-allocation

**UNSOURCED.** Accept the TIA structural ranges without a manufacturer/serial allocation or handset status check. Historical ranges outside this envelope may fail.

**Evidence.** TIA MEID guidance and FAQ, 3GPP2 SC.R4002-0 §18, S.R0048-A, X.S0008-A Annexes A/B and RFC 8464.

**Open question.** Issuer evidence identifying pre-2010 dual-mode exceptions, manufacturer assignment and exceptional serial ranges. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-meid-provenance)

## `Global\Orcid`

### global-orcid-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: any fifteen ASCII decimal body digits and their MOD 11-2 control, including zeros and values outside typical numbering blocks, without ORCID Registry assignment verification.

**Evidence.** ORCID https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier and https://info.orcid.org/documentation/integration-guide/orcid-id-display-guidelines/, read 10 November 2026; the structure page says typically for its two numbering intervals, not an exhaustive all-period whitelist. https://info.orcid.org/terms-of-use/ updated 14 October 2026 and its same-day change announcement distinguish real humans, Registry assignment and prohibited automated account/ID creation. No personal profile, generated-value lookup, API, OAuth or sandbox registration was used.

**Open question.** Separately scoped competent complete historical allocation evidence and privacy-safe reality qualification, if assignment validation is ever requested. COST OF ACCEPTANCE: all 10^15 arithmetic bodies remain admissible; unknown unallocated share, including values outside the published typical intervals. Structure proves no assigned or existing record, human researcher, authenticated ownership, OAuth authorization, status, unique/reserved value, anonymity or holder privacy. Local Faker calculations allocate nothing and may collide with assigned IDs. Three official structural illustrations are not an issued-person census; missing personal reality testing remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-orcid-provenance)

## `Global\PaymentCardPan`

### global-payment-card-pan-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all 10..19-digit Luhn-compatible strings, including leading/all zeros, without IIN registration, account allocation or payment-scheme membership checks.

**Evidence.** Read 11 November 2026: ISO/IEC7812-1:2017 current public structure and ANSI https://www.ansi.org/about/roles/registration-program/iin distinguish numbering from registered IIN allocation and retain six-digit IINs beside new eight-digit allocations. No arbitrary prefix registry, issuer identity, brand range or current status rule is inferred. ISO numbering also supports nonpayment uses; the Bank facet is explicit parser context, never value-based payment membership.

**Open question.** Separate competent and appropriately scoped allocation evidence before any stricter rejection. COST OF ACCEPTANCE: one tenth of decimal strings at each accepted width pass, including unallocated/nonpayment shapes; the assigned share is unknown. Success proves no card existence, activation, funds, authorization, ownership or transaction eligibility. No real customer/card data or payment-network lookup is used. Finite sandbox Faker specimens do not define an allocation range or guarantee live-processing safety. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-payment-card-pan-provenance)

### global-payment-card-pan-checksum

**CORROBORATED.** REJECTION: current PAN uses ordinary Luhn MOD10 over the entire decimal string. Nine of ten check digits per body fail.

**Evidence.** Read 11 November 2026: ISO https://www.iso.org/standard/70484.html confirms ISO/IEC7812-1:2017; final public preview establishes current 10..19-digit PAN and eight-digit IIN, but does not expose complete finalAnnexB. Historical 1993 AnnexB and Visa Acceptance https://developer.visaacceptance.com/hello-world/testing-guide.html provide independently authoritative arithmetic and current valid/invalid sandbox specimens. IMANOR national draft indexedAnnexB is qualified separately in global.payment_card_pan; no protected final text is claimed read.

**Open question.** Authorized complete final currentAnnexB reading and historical/current applicability confirmation. COST OF REJECTION: a wrong scope or control could reject real PANs; sandbox/illustrative witnesses provide bounded evidence only. Real personal/payment-card data and authority/network queries are excluded; universal issued-card coverage remains an explicit open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-payment-card-pan-provenance)

## `Global\Ror`

### global-ror-allocation-unchecked

**UNSOURCED.** A six-symbol body can pass outside the current generator interval if its decimal control matches.

**Evidence.** ROR identifier pattern, API forms and pinned issuer generator. The issuer checks the registry before assignment.

**Open question.** An all-period allocation rule that can be checked from this field. Unassigned or retired records can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-ror-provenance)

## `Global\SepaCreditorIdentifier`

### global-sepa-creditor-identifier-country-scope

**CORROBORATED.** Admission by the geographical scope of the EPC schemes can accept a territory without a separate CI issuing procedure, or reject a later accession.

**Evidence.** EPC262-08 names the country of the CI; EPC409-09 v8.0 lists countries and territories and its BIC and IBAN columns serve other fields.

**Open question.** A complete period-aware CI-specific issuing area list. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-sepa-creditor-identifier-provenance)

### global-sepa-creditor-identifier-national-profiles

**UNSOURCED.** An unqualified national component can pass scheme syntax and MOD 97.

**Evidence.** EPC262-08 v12.0 provides available national profiles. EPC114-06 specifies a common control and interchange repertoire.

**Open question.** Country-specific issuance and legacy representations for each unresolved community. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-sepa-creditor-identifier-provenance)

## `Global\Sscc`

### global-sscc-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all seventeen decimal body positions and their GS1 MOD10 control, including extension 0 and zeroes, without licensed-prefix, serial assignment or logistic-unit verification.

**Evidence.** GS1 AISBL General Specifications 26.0.0, Ratified January 2026, https://ref.gs1.org/standards/genspecs/26.0.0/, actual 579-page PDF read 10 November 2026: section 1.3.5/table 1-13 pp55–56 names SSCC, section 3.3.1 p208 expressly permits extension 0–9 and variable prefix/serial structure, section 7.9.1 pp544–545 gives control. GS1 Denmark https://www.gs1.dk/en/gs1-standarder/sscc supplies named SSCC examples. Main GS1 SSCC page returned 403. No prefix licence, assignment, reuse or logistics registry was queried.

**Open question.** Separately scoped competent allocation evidence if assignment validation is requested. COST OF ACCEPTANCE: all 10^17 control-compatible bodies remain admissible, unallocated share unknown. No assigned logistic unit, registration, licensed prefix, owner/origin/contents, existence, issuance, nonassignment, reservation or uniqueness guarantee. Faker construction allocates nothing and can collide with assignments; operational uniqueness/non-reuse require external state. Published examples are bounded witnesses, leaving an explicit open issued-population risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-sscc-provenance)

## `Global\Upi`

### global-upi-allocation-unchecked

**UNSOURCED.** The uppercase field and control can pass without an active production product record.

**Evidence.** ISO 4914:2021 clause 4, DSB environment guidance and JR/T 0294.1 Annex E distinguish product assignment from formation.

**Open question.** A field-level rule distinguishing all production allocations from test or unallocated codes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-upi-provenance)

## `Global\Vin`

### global-vin-scope

**UNSOURCED.** The global profile can accept market-invalid check digits and unassigned manufacturer or serial combinations. Pre-standard VINs can fall outside its width.

**Evidence.** ISO 3779:2009 and jurisdiction-specific regulations distinguish the global field from market controls.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in global.vin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/international.md#global-vin-provenance)

## `Global\Visan`

### global-visan-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all twenty-four hexadecimal body positions with both MOD 37,36 controls, including zero/public/private version fields, without work or version registration verification.

**Evidence.** ISO15706-2:2023 edition 2 January 2023 https://committee.iso.org/standard/83124.html public sections 4.1–4.8 and 6.4; ISAN-IA calculation v2.0 https://isan.org/docs/isan_check_digit_calculation_v2.0.pdf pp4–7; User Guide v2.4 https://www.isan.org/docs/isan_user_guide.pdf pp7–9, read 10 November 2026. Current 4.6 treats externally encountered private versions as no version, superseding the older guide invalid wording. The protected AnnexB and complete issued register were not acquired; the agency publication supplies exact arithmetic.

**Open question.** Separately scoped lawful work/version assignment evidence, if that service is requested. COST OF ACCEPTANCE: all 16^24 checksum-compatible bodies are admitted, unallocated share unknown. None/Public/Private describe numeric fields only; private versions have meaning only within their creating organization and are treated as no version externally. No public registration, existing version, organization, uniqueness, reservation or rights guarantee. Bounded official illustrations leave an open risk for issued numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-visan-provenance)

## `AD\Nrt`

### ad-nrt-class-allocation

**UNSOURCED.** A class letter can pass outside its documented allocation ranges. The number cannot establish the taxpayer category.

**Evidence.** Jurisdiction TIN sheet, government NRT registration guidance and official NRT forms and specimens.

**Open question.** An exhaustive all-period register of permissible initial letters with applicable serial ranges and exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ad.md#ad-nrt-provenance)

### ad-nrt-control

**UNSOURCED.** The terminal letter is accepted without arithmetic or a restricted check alphabet.

**Evidence.** Andorran administration registration forms, jurisdiction TIN sheet and tax card specimen.

**Open question.** An issuer specification of the terminal alphabet and its calculation by class and period. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ad.md#ad-nrt-provenance)

## `AD\Passport`

### ad-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every seven/eight-decimal historical number, O-seven and PP-seven ordinary lexical representation; current PP lexical Faker only.

**Evidence.** 2016 decree R20160309B explicitly names seven-to-eight passport numbering, 2017 R20170111A sources O-seven, and Decree 28/2023 Article 5(8) sources PP-seven. Historical 2013 original BOPA and portal both state a nine-digit personal-ID-derived stamp; relation to actual national number field remains unresolved. PRADO 2005/2007/2017 and issuer transition notices read 17 November 2026. No complete allocation/class or issued-population qualification obtained.

**Open question.** Full historical number-field and allocation qualification, including 2013 stamp versus passport field and 2005/2007 generation mapping. COST: 130 million lexical strings including unallocated/all-zero values pass; genuine unqualified historical/class shapes can be refused. No personal reality oracle, national checksum or holder evidence. Faker fixedPP plus seven decimal draws has lexical quality only. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ad.md#ad-passport-provenance)

## `AE\EmiratesId`

### ae-emirates-id-scope

**UNSOURCED.** All-period prefix, year/serial allocation and control equation remain unqualified.

**Evidence.** ICP documents the lifetime identifier and TDRA shows its grouped input.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in ae.emirates_id. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ae.md#ae-emirates-id-provenance)

## `AE\Trn`

### ae-trn-universal-formation

**UNSOURCED.** Any fifteen ASCII digits pass the common TRN envelope, including a leading zero or a suffix outside VAT invoice rules.

**Evidence.** FTA eInvoicing FAQ, Ministry of Finance October 2026 guidance and mandatory fields, and PINT-AE IBR-132-AE.

**Open question.** An FTA cross-tax-type and historical allocation and control specification. Mistyped or never-issued numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ae.md#ae-trn-provenance)

## `AF\Passport`

### af-passport-o-series

**CORROBORATED.** Uppercase O followed by seven ASCII digits in the ordinary O series.

**Evidence.** Swedish Migration Agency, Canadian IRB, Swiss SEM and the separately personalised ordinary PRADO biodata pages.

**Open question.** Distinct ordinary models corroborate the O family. The newer P series and reported two-letter variants lack a qualified suffix. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/af.md#af-passport-provenance)

## `AF\Tin`

### af-tin-scope

**UNSOURCED.** Current registration notices confirm issuance. A universal prefix, allocation table and checksum remain unqualified.

**Evidence.** Ministry of Finance Guide 18, corporate return guide and Revenue Department registration notices.

**Open question.** Dated issuer formation rules resolving the remaining limits in af.tin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/af.md#af-tin-provenance)

## `AG\Passport`

### ag-passport-ordinary-series

**CORROBORATED.** Uppercase A and six ASCII decimal digits.

**Evidence.** Antigua and Barbuda Consulate General completed standard form and Danske Bank country-specific receiving template.

**Open question.** The consular standard renewal example documents the A family. Its issue period and the complete biometric series remain open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ag.md#ag-passport-provenance)

## `AI\Tin`

### ai-tin-scope

**UNSOURCED.** The location, weights and calculation of the TIN check digit remain unqualified.

**Evidence.** Anguilla jurisdiction submission §II, IRD individual registration Form F1 and the October 2022 Customs and IRD notice.

**Open question.** An IRD specification locating the check position and documenting its equation, exceptions and applicable generations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ai.md#ai-tin-provenance)

## `AL\Nipt`

### al-nipt-control

**UNSOURCED.** An incorrect terminal letter can pass.

**Evidence.** The Albanian TIN sheet describes a calculated letter. QKB and DPT documents cover registration and structure.

**Open question.** An issuer specification for letter formation and its exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/al.md#al-nipt-provenance)

### al-nipt-allocation

**UNSOURCED.** Unassigned period, district and serial values can pass.

**Evidence.** The jurisdiction TIN sheet, QKB presentation and DPT instruction distinguish ordinary and public registrations.

**Open question.** Historically applicable allocation rules including public and special assignments. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/al.md#al-nipt-provenance)

## `AL\Passport`

### al-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every LL7 receiver string including zeros without a compulsory prefix or national checksum; fixed AA lexical Faker choice is no allocation claim.

**Evidence.** Danske financial receiving table, actual AKD January 2025 historical ordinary SPECIMEN, PRADO 2004/2009 model identities and Canadian IRB 2011 passport/personal-number distinction examined. No complete current or archival serial-allocation rule was obtained.

**Open question.** Complete current/historical generation and class grammar, allocation and personal issued-population reality evidence. COST: unknown series and all-zero tails can pass, while legitimate other shapes can be refused. The AA Faker domain is lexical only and does not assert an allocated series. No personal holder dataset or lookup used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/al.md#al-passport-provenance)

### al-passport-receiving-envelope

**CORROBORATED.** Two uppercase ASCII letters and seven ASCII decimal positions as a qualified financial receiving envelope.

**Evidence.** Danske Bank National Identifier list actual PDF page 1 explicitly labels Albanian Passport Number and gives 9 digits: XX9999999. Official AKD January 2025 PER MOBILE APP actual rendered page 11 independently illustrates ordinary P SPECIMEN XB0003311 issued 2009, separate from personal number. PRADO ordinary 2004/2009 descriptions and Canadian IRB 2011 reviewed. Read 17 November 2026.

**Open question.** Complete issuer alphabet, allocated prefixes, generation applicability and ordinary-class construction. COST: the receiver envelope permits 6.76 billion strings with unknown allocation; bank notation and a historical specimen do not establish exhaustive current issuance. Corroborating evidence: one Danske financial receiving lineage and one official AKD-published historical example; original specimen-design lineage is unqualified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/al.md#al-passport-provenance)

## `AM\Passport`

### am-passport-current-allocation-history

**UNSOURCED.** ACCEPTANCE: historical A/B lexical bodies without enforcing known generation-specific intervals or the B control; current 2026 is unqualified.

**Evidence.** 821/1998 names historical intervals and 636-N/2012 references ISO/IEC7501-1:1997 for the internal seventh digit. Current 1581-N/2026 https://www.arlis.am/hy/acts/233059 and issuer 29 October 2026 announcement separately establish nine-character number/current model but no complete alphabet; actual form 3 uses X placeholders. Historical rules are not transferred to later numbers.

**Open question.** Period/series-complete issuer formation including exact internal control input and the 1 November 2026 generation. COST: known allocation and control restrictions remain unchecked; current or archival valid forms outside the bounded envelope can be refused. No issued-population reality oracle was obtained. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/am.md#am-passport-provenance)

### am-passport-historical-lexical-envelope

**CORROBORATED.** Allocation-agnostic historical A/B, uppercase Latin second letter and seven ASCII decimals, including unchecked B national control.

**Evidence.** Government 821/1998 official incorporation https://www.arlis.am/hy/acts/181289 and Justice translation describe capital Latin A-series/seven digits; Government 636-N/2012 https://www.arlis.am/hy/acts/76234 describes B-series/seven digits, six serial places and internal control. Corroborating evidence: actual separate historical issuer acts; translation copies share each act lineage; PRADO 2008/2012 supplies independent model context only. No software oracle is used.

**Open question.** Complete allocation alphabet/period and exact B control calculation. COST: 520,000,000 lexical values pass, including unallocated series, zero/out-of-range serials and wrong B controls; genuine other generations may be refused. FORMAT_ONLY. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/am.md#am-passport-provenance)

## `AM\Tin`

### am-tin-scope

**UNSOURCED.** The Tax Code delegates the calculation to the tax authority. The weights and exception rules remain unqualified.

**Evidence.** State Revenue Committee registration guide and jurisdiction response, Tax Code article 287 and ARLIS instruments.

**Open question.** Dated issuer formation rules resolving the remaining limits in am.tin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/am.md#am-tin-provenance)

## `AO\Bi`

### ao-bi-scope

**UNSOURCED.** The middle pair and version follow the citizen card laws. The current version repertoire and control equation remain unqualified. The independently assigned decimal NIF has a separate selector.

**Evidence.** Angolan identification laws 17/96, 4/09 and 3/21, identity-card models and Presidential Decree 245/21.

**Open question.** Dated issuer formation rules resolving the remaining limits in ao.bi. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ao.md#ao-bi-provenance)

## `AO\Nif`

### ao-nif-scope

**UNSOURCED.** The corporate and historical personal trade series are qualified. The separate current foreign-person sequence has no qualified universal width or control. Citizen BI numbers lie outside this numeric profile.

**Evidence.** Decrees 61/04, 366/17, 245/21 and 87/25, AGT conversion bulletin, registration guide and static corporate registration.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in ao.nif. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ao.md#ao-nif-provenance)

## `AO\Passport`

### ao-passport-ascii-representation

**CORROBORATED.** Uppercase ASCII series and seven contiguous digits, preserving zeros, in the documented ordinary books.

**Evidence.** Decreto 3/00 art. 15 and specimen, Lei 22/21 arts. 5 and 33 and Lei 1/26 art. 1.

**Open question.** Issuer alphabet and allocation across issue periods. The envelope includes unassigned combinations and omits unqualified older models. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ao.md#ao-passport-provenance)

## `AR\Cbu`

### ar-cbu-virtual-marker-separation

**CORROBORATED.** REJECTION: the 000 prefix is outside the selected CBU type, including checksum-correct values; no valid or assigned CVU is asserted.

**Evidence.** BCRA CBU/CVU pages and current SNP Servicios de Pago https://www.bcra.gob.ar/archivos/Pdfs/Texord/t-snp-spd.pdf, served 12 November 2026, cover 18 August 2025/A8303; section 2.3.1.1 explicitly assigns 000 to the virtual-key marker. Section 1 assigns CBU institution codes via the clearing house. A2622, B8159, A7533, A8303 and C101051 reviewed. Marker identity is sourced; exclusion from every historical CBU allocation is an inference, not a separately quoted prohibition. Published A2741 CBU illustration 0110138202011100377664 supplies bounded structural evidence only.

**Open question.** Competent explicit CBU/CVU allocation-separation and historical applicability evidence. COST OF REJECTION: all 000-prefix strings are refused as CBU; historical issued-prefix coverage is unmeasured. Other 001..999 institution strings and arbitrary branch/account digits remain structurally accepted without assignment,status,ownership or payment inference. No account lookup or customer dataset is used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-cbu-provenance)

## `AR\Cuit`

### ar-cuit-control

**UNSOURCED.** All ten digits are admitted at the final CUIT position.

**Evidence.** The jurisdiction sheet describes random assignment. BCRA describes modulus 11 for a combined reporting field. AFIP publishes receiver-role examples.

**Open question.** Applicable issuer formation including residues and exceptions. Mistyped verifiers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-cuit-provenance)

### ar-cuit-prefix

**UNSOURCED.** The two-digit type prefix remains allocation-opaque.

**Evidence.** Joint resolution 5007 allows future personal prefixes. Historical BCRA and jurisdiction reporting tables differ.

**Open question.** An exhaustive issuer prefix history. Unallocated prefixes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-cuit-provenance)

## `AR\Dni`

### ar-dni-allocation

**UNSOURCED.** Unissued numbers can pass outside the expressly excluded interval.

**Evidence.** RENAPER legislation, specimen annexes and transition guidance distinguish series and historical presentations.

**Open question.** A complete period-aware allocation rule for all holder classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-dni-provenance)

## `AR\Passport`

### ar-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: matching series other than the two express class reservations, including ambiguous ZZZ.

**Evidence.** RENAPER Disposiciones 904/2021, 1/2023 and 54/2026 distinguish ordinary, special and contingency documents. The 2021 ordinary specimen and the 2023 contingency provisions both use ZZZ.

**Open question.** An assignment register for the named editions. Format can match a contingency book or unallocated series. Earlier DNI-based books can fall outside the contract. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-passport-provenance)

### ar-passport-lexical-envelope

**CORROBORATED.** Three uppercase ASCII letters followed by six ASCII decimal digits on RENAPER ordinary electronic passports.

**Evidence.** RENAPER names the field and its positions at https://www.argentina.gob.ar/interior/pasaporte/preguntasfrecuentes. PRADO describes the 2019 ordinary biodata composition at https://www.consilium.europa.eu/prado/en/ARG-AO-04001/index.html. The 2021 annexes identify the two reserved non-ordinary series. The alphabet is a representation grade, not an allocation table.

**Open question.** An issuer alphabet and edition-specific allocation rules. Unknown series can pass and spellings outside the qualified representation can be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-passport-provenance)

## `AT\Firmenbuchnummer`

### at-fn-allocation

**UNSOURCED.** No serial allocation floor or exhaustive historical assignment table is enforced.

**Evidence.** FBG §§2 and 28–30, Ediktsdatei, BMF ZG annex G and the ERV-JAb 4.0 training case.

**Open question.** A court-issued allocation and exception specification across all FN series. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/at.md#at-businessid-provenance)

## `AT\Passport`

### at-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: one uppercase letter plus seven/eight decimal digits, or two uppercase letters plus seven decimal digits.

**Evidence.** Vienna current/older passport guidance, BMI 2023 ordinary security specimen, PRADO03001, OCS 2014 section 2.1 and Microsoft DLP reviewed 13 November 2026. Optional DLP spacing/case folding does not enter canonical input.

**Open question.** Complete current/historical class allocation and national-control rules. COST: 9.62 billion lexical strings pass without allocation or status assurance; unqualified archival/class forms may be refused. No personal issued-population oracle or holder corpus is used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/at.md#at-passport-provenance)

### at-passport-uppercase-alphabet

**CORROBORATED.** Exact uppercase Latin ASCII representation of the one-letter and two-letter qualified passport families.

**Evidence.** Vienna government document-number guidance names current two letters/seven digits and older one letter/seven digits. BMI 2023 ordinary passport specimen AP1234567 independently confirms uppercase printed representation; OCS 2014 names Latin letters. Read 13 November 2026.

**Open question.** Competent complete alphabet rules for each generation. COST: all A-Z letters are accepted in qualified prefix positions without actual-series or issuance assurance; other representations remain outside scope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/at.md#at-passport-provenance)

### at-passport-historical-eight-digit-suffix

**CORROBORATED.** Historical one-letter/eight-digit family, independent of the current two-letter/seven-digit model.

**Evidence.** European Commission OCS analysis release 1.5 section 2.1 names Passport: Reisepass and lists LNNNNNNN and LNNNNNNNN; change history dates the second width to 6 December 2012. Vienna and BMI current ordinary sources describe different generations. Read 13 November 2026.

**Open question.** Direct issuer formation rule identifying exact historical class/model/period. COST: 2.6 billion additional one-letter/eight-digit strings pass without allocation or generation assurance; no final digit is assumed to be an MRZ control. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/at.md#at-passport-provenance)

## `AT\Tin`

### at-tin-allocation

**UNSOURCED.** Unassigned office and serial values can pass, including operational payment references.

**Evidence.** BMF 2026 and 2027 payment tables, Austria’s TIN sheet, DG TAXUD and the PSA EBICS specification.

**Open question.** Historical BMF office and serial rules for taxpayer assignments. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/at.md#at-tin-provenance)

## `AU\Abn`

### au-abn-holder-possibility

**UNSOURCED.** Maximal Company and Person facets apply to every checksum-valid ABN; digits do not classify its holder.

**Evidence.** ABR Format of the ABN (https://abr.business.gov.au/Help/AbnFormat), entity types (https://abr.business.gov.au/Help/EntityTypeList), ABN Lookup FAQ and ABR sole-trader/company entitlement pages, re-read 2026-11-07. They establish both purposes and separate GST/status fields, without a per-value holder discriminator. Cost: every structurally accepted ABN can appear in both Person and Company scopes, including unallocated values.

**Open question.** A competent ABR per-value holder discriminator or explicit classification service contract. Maximal purposes remain sourced; no holder status is inferred. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-abn-provenance)

## `AU\Bsb`

### au-bsb-control

**UNSOURCED.** A decimal transcription error can pass as another BSB.

**Evidence.** AusPayNet HVCS specifies six digits. No BSB-wide check equation was established from HVCS, MICR or BECS materials.

**Open question.** An AusPayNet verifier specification covering all BSB fields and exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-bsb-provenance)

### au-bsb-allocation

**UNSOURCED.** All six-digit BSBs pass, including unissued or retired assignments. No state-digit exclusion is inferred.

**Evidence.** AusPayNet MICR technical specifications describe institution groupings. BECS covers reallocation and the BSB directory changes over time.

**Open question.** An allocation or reservation rule applicable across documented periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-bsb-provenance)

## `AU\Passport`

### au-passport-allocation

**UNSOURCED.** ACCEPTANCE: all A-Z one/two-letter prefixes in the official representation; no allocation or national control restriction.

**Evidence.** APO online-renewal/adult-passport/design,DFAT passport policy,official Digital ID schema and Victorian identity guidance read 13 November 2026. PA1234567 is illustrative, not an exhaustive prefix list. Obtained sources do not qualify serial allocation or a national control equation; no assertion about unpublished internal rules.

**Open question.** Competent issuer allocation/control evidence. COST: 7.02 billion structural strings may pass although unissued; Faker uses only 10 million PA plus seven-digit strings, with no assignment/nonassignment or fictional-holder guarantee. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-passport-provenance)

### au-passport-envelope

**CORROBORATED.** Official Digital ID passport representation: one/two alphabetic characters plus seven digits; a consuming schema, not issuer allocation.

**Evidence.** Digital ID (AGDIS) Data Standards 2024 F2024L01443 Schedule 3 tables 11/26 identify Australian Travel Document PP and its Travel Document Number grammar. Victorian proof-of-identity guide independently names Australian passport and repeats that shape. APO online-renewal illustrates PA1234567. F2026L01492 made 4 November 2026,registered 11 November,commences 1 December 2026 changes only assurance/audit fields; no passport constraint. Read 13 November 2026.

**Open question.** An APO national formation specification with document-class/history scope. COST: broad structural representation admits 702 prefix strings times 10 million bodies,7.02 billion total; no claim every prefix is issued. Earlier or other families may be excluded. Personal issued-population reality testing is unavailable/unused and remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-passport-provenance)

## `AU\Tfn`

### au-tfn-eight-digit-scope

**CORROBORATED.** ACCEPTANCE: supplied eight-digit TFNs use the first eight weights directly, preserving exact width and every leading zero; no equivalence to zero-padded nine-digit strings.

**Evidence.** The same OECD Australia TIN sheet and ANAO TFN Integrity report establish eight- and nine-digit identity. Current ATO TFN declaration reporting 4.0.3 section 9 separately describes applying an 8/9-digit TFN algorithm to a WPN after its own leading-zero handling; WPN is a different identifier and supplies no TFN padding rule. Public python-stdnum au.tfn and PEAR Validate_AU apply the first eight weights to supplied eight-digit TFNs, with related ancestry. These bounded sources were read 2026-11-08; complete competent historical eight-position formation and issuance-period evidence was not obtained.

**Open question.** Competent historical TFN specifications that attach the exact eight-position equation to issued eight-digit TFNs across their applicable periods. COST: direct arithmetic acceptance can admit unassigned or exceptional eight-digit strings and can miss another historical formation rule; no universal historical issuance claim is made. Exact 3-3-2 single-space presentation is project policy, unlike the sourced ordinary nine-digit 3-3-3 display. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-tfn-provenance)

### au-tfn-holder-possibility

**UNSOURCED.** Maximal Person and Company facets accompany Tax for every structural TFN; the digits do not classify the holder.

**Evidence.** OECD Australia TIN https://www.oecd.org/tax/automatic-exchange/crs-implementation-and-assistance/tax-identification-numbers/Australia-TIN.pdf, re-read 2026-11-08, names TFNs for individuals and non-individual entities including companies, trusts, partnerships and funds. This supports possible purposes but supplies no complete per-value holder discriminator. The library follows its existing maximal facet conventions rather than inferring a natural person or legal form.

**Open question.** A competent ATO per-value holder classification contract. COST: all structurally accepted values, including unassigned strings, can appear in both Person and Company scopes. Neither membership nor a detection match establishes identity, taxpayer status, nationality, tax eligibility or legal form. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-tfn-provenance)

### au-tfn-eight-zero-sentinel

**UNSOURCED.** REJECTION: the otherwise congruent eight-zero string is an explicit project absence sentinel, distinct from the ATO nine-digit administrative code.

**Evidence.** Actual ATO TFN declaration reporting 4.0.3 section 7.48, linked from https://softwaredevelopers.ato.gov.au/TFNspecification, and current ATO administrative guidance https://www.ato.gov.au/api/public/content/0-258aad07-b824-4426-833c-ff901f74e51a were read 2026-11-08. They identify nine-digit substitution codes, including all-zero, without declaring an eight-digit code. The eight-zero rejection is the declared library absence policy, not a sourced historical assignment rule and not automatic padding.

**Open question.** Competent ATO evidence for the historical all-zero eight-digit domain. COST: exactly one otherwise congruent eight-digit string is refused. No public TFN existence service is used; the missing reality test remains an open risk, with no assertion that every issued TFN is accepted. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-tfn-provenance)

### au-tfn-mod11

**CORROBORATED.** TFN direct positional weights 1,4,3,7,5,8,6,9,10 and full weighted sum congruent to zero modulo 11; the nine-digit control is the eight-body sum modulo 11, with ten unusable.

**Evidence.** Bounded source review 2026-11-08: OECD Australia TIN https://www.oecd.org/tax/automatic-exchange/crs-implementation-and-assistance/tax-identification-numbers/Australia-TIN.pdf names the exact 8/9-digit TFN and check digit; ANAO Report 47(2004-05), 31 May 2005 https://www.anao.gov.au/work/performance-audit/australian-taxation-office-tax-file-number-integrity confirms the identifier. Current ATO reporting index https://softwaredevelopers.ato.gov.au/TFNspecification lists version 4.0.3 published 19 Sep 2024; the actual attachment section 9 recommends a TFN algorithm and directs access through DSP login or issuer contact, without printing its arithmetic. No authentication or contact was attempted. Public python-stdnum2.2 au.tfn and PEAR Validate_AU reproduce these weights, with related Wikipedia ancestry; professional Oreon explanation https://www.oreon.com.au/the-secret-life-of-tfns/ is technical corroboration, not issuer certification. No third-party implementation was copied.

**Open question.** A competent public TFN formation publication stating the complete equation and its historical/current periods and exceptions. COST: the corroborated structural equation can admit unassigned strings and has no universal issuer applicability or absence-of-false-negatives proof. Generated values may be issued; no public personal existence oracle or live TFN query is used. Historical software-provider agreement language does not establish a general legal prohibition or unrestricted ATO certification. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/au.md#au-tfn-provenance)

## `AW\Persoonsnummer`

### aw-persoonsnummer-scope

**UNSOURCED.** No mandatory prefix or control equation was identified across the seven- and eight-digit fiscal numbers.

**Evidence.** Departamento di Impuesto personal and business registration instructions, 2017 return guide, payment examples and Aruba jurisdiction submission §II.

**Open question.** Issuing instructions specifying prefix or control rules, applicable widths and exceptions for each allocation period. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/aw.md#aw-persoonsnummer-provenance)

## `AZ\Fin`

### az-fin-scope

**UNSOURCED.** The older card prints a separate character after the FIN. Complete resident-permit history, allocation and any further controls remain unqualified.

**Evidence.** State Tax Service and Ministry of Economy illustrated instructions, Ministry of Justice and Cabinet assignment rules.

**Open question.** Dated issuer formation rules resolving the remaining limits in az.fin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/az.md#az-fin-provenance)

## `AZ\Passport`

### az-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all C-plus-eight-decimal ordinary biometric representations without a serial-allocation test.

**Evidence.** Issuer Decree 687/2012 https://frameworks.e-qanun.az/24/c_f_24012.html Annex I 10.3/10.5 sources ordinary C plus eight Arabic digits; Decree 2178/2023 https://president.az/az/articles/view/60201 changes safeguards/specimens without changing those clauses. PRADO 1998/2013/2016/2024 examined separately; historical 1998 exact grammar not obtained.

**Open question.** Complete historical/exceptional ordinary-number and serial-allocation specification. COST: 100,000,000 lexical values including zero/unallocated bodies pass; other historical or exceptional forms may be refused. No national control is invented; no personal issued-population oracle was available. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/az.md#az-passport-provenance)

## `AZ\Voen`

### az-voen-control-allocation

**UNSOURCED.** Territorial and serial fields can be unassigned. The modern ninth digit can disagree with the issuing software.

**Evidence.** State Tax Service 2000 resolution and later municipal guidance, reporting examples and jurisdiction TIN submission.

**Open question.** Issuing control equation and historic/current office, sequence and exception tables. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/az.md#az-voen-provenance)

## `BA\Jib`

### ba-jib-allocation

**UNSOURCED.** Issuer and branch prefix history and final control arithmetic remain incompletely sourced across jurisdictions.

**Evidence.** FBiH taxpayer registration regulations, RS tax administration and Brčko District registration rules.

**Open question.** Competent entity, branch and historical allocation rules and corresponding checksum instructions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ba.md#ba-jib-provenance)

## `BA\Jmbg`

### ba-jmbg-allocation

**UNSOURCED.** The three year digits do not uniquely identify a century. Retained historical registrations and the universal control equation remain unresolved.

**Evidence.** Bosnia and Herzegovina Law on the Personal Identification Number, implementing regulation and foreigner registration instructions.

**Open question.** The applicable JMB control equation with exception handling for retained records. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ba.md#ba-jmbg-provenance)

## `BA\Passport`

### ba-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: W plus seven decimal positions, including zero tails, solely as a historical ordinary lexical subset.

**Evidence.** IDDEEA Rulebook 73/13, PRADO ordinary 2001/2010/2014 models, current IDDEEA passport/travel guidance and actual 2026 cover illustrations reviewed; cover photographs provide no current number rule. PRADO direct specimen acquisition returned 403.

**Open question.** Complete contemporary and other historical/class allocations, prefix continuity and personal reality coverage. COST: 10 million strings pass without assignment assurance; non-W or other-width legitimate passports may be refused. No holder corpus or live validity lookup used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ba.md#ba-passport-provenance)

### ba-passport-w-subset

**CORROBORATED.** Selected ordinary 2014 W series interpreted as fixed W plus seven ASCII decimal positions.

**Evidence.** PRADO BIH-AO-03001 explicitly names ordinary passport, first issued 1 October 2014, ePass W series 2014 model and serial-number Composition ANNNNNNN. Interior Rulebook 73/13 separately names passport serial number versus personal identification number. Read 17 November 2026.

**Open question.** Direct issuer ordinary W-prefix/ASCII allocation instruction or obtained number-field specimen; no universal W or free A-Z series claim is made. COST: bounded W interpretation refuses other genuine series. Corroborating evidence: one PRADO German document-expert lineage provides both W-series label and composition; translated records add no independent witness. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ba.md#ba-passport-provenance)

## `BA\Vat`

### ba-vat-scope

**UNSOURCED.** UIO assigns numbers by several routes. A JIB transformation or checksum for one route cannot qualify the entire population.

**Evidence.** UIO registration rules, electronic bookkeeping instructions and a corporate postal operator publication.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in ba.vat. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ba.md#ba-vat-provenance)

## `BB\Tin`

### bb-tin-scope

**UNSOURCED.** No control digit or additional allocation restriction has been established within the thirteen-digit TAMIS series beginning with 1.

**Evidence.** Barbados jurisdiction submission §II and BRA TAMIS registration instructions, including the step 10 example.

**Open question.** BRA issuance instructions specifying any control arithmetic or additional constraints on the twelve positions following the prefix. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bb.md#bb-tin-provenance)

## `BD\Nid`

### bd-nid-components

**UNSOURCED.** Components and the smart-card control are opaque across the three admitted widths.

**Evidence.** Election Commission service guidance and identity-card generation descriptions distinguish 10, 13 and 17 digits.

**Open question.** An Election Commission specification for each generation and its control. Incorrect components can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bd.md#bd-nid-provenance)

## `BE\Bis`

### be-bis-counter-range

**UNSOURCED.** ACCEPTANCE: every creation counter from 000 to 999 in a BIS number; the national-register number's 001-997 / 002-998 range is not applied

**Evidence.** The Royal Decree of 8 February 1991 (Art. 3) forms the serial number from «het volgnummer van inschrijving» and states no range; Art. 5 refers to «de mogelijkheden van het reeksnummer» without listing them. The BCSS manual gives the BIS number «dezelfde structuur als het Rijksregisternummer», a structure, not a range. The 001-997 / 002-998 range is stated only in IBZ's instruction I.T. 000, which governs the national-register number itself (be.bis grades the range RRN-inherited and does not enforce it).

**Open question.** A BCSS or decree statement of the BIS counter range. COST OF THE ACCEPTANCE (acceptance and rejection): two of the 1,000 counter values, 000 and 999 (0.2%), beyond what the national-register range admits. Issued-number evidence: the BIS number has no public existence oracle. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-bis-provenance)

### be-bis-month-unknown-day-tail

**UNSOURCED.** ACCEPTANCE: with the month unknown (field 20 or 40) any day tail 00-99 is accepted, although the decree produces only 00-09 (01-09 when the year is unknown)

**Evidence.** The Royal Decree of 8 February 1991, Art. 5 (Justel numac 1991022467), sets the fourth to sixth digits to zero when the day or month is unknown — «et les quatrième, cinquième et sixième chiffres sont représentés par le chiffre zéro» — and on exhaustion of the order numbers raises the sixth digit only: «le sixième chiffre de la date de naissance est, lors d'une nouvelle immatriculation, augmenté d'une unité». It is silent once the sixth digit reaches 9. For the twin national-register number the issuer documents practice beyond its decree's literal text: the BCSS manual's IT 000 overflow «In voorkomend geval, zal het getal 02 voor de dag gebruikt worden, als de reeks met het getal 01 volledig uitgeput is, enzovoort.», and BCSS's register page: «wanneer het nationale registratienummer door de DABS (Databank voor de Akten van Burgerlijke Stand) wordt aangemaakt voor een persoon waarvan de geboortedatum niet bekend is, zal de dag > 31 zijn.» Rejecting day tails 10-99 would rest on the decree's silence after the ninth exhaustion.

**Open question.** A BCSS statement of the day field after the ninth exhaustion, or BIS register data. COST OF THE ACCEPTANCE (acceptance and rejection): 90 of the 100 day-tail values, in the month-unknown bands only; the BIS number has no public existence oracle. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-bis-provenance)

### be-bis-tax-ambiguous

**UNSOURCED.** The `tax` facet on the BIS number, not added because the authority record is ambiguous — recorded in both directions rather than asserted away as a definite "not a TIN"

**Evidence.** OECD/BE names the National Register number (RRN) as the Belgian TIN, while an FPS Finance / SPF Finances page mentions the "bis number" alongside it in a tax context — so whether the BIS is itself a tax identifier is genuinely AMBIGUOUS in the authority record. The BIS stays Person-only; the ambiguity is recorded in both directions rather than settled by a guess.

**Open question.** An FPS Finance / OECD statement settling whether the BIS number is a tax identifier in its own right, resolving the Kind::Tax facet either way. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

### be-bis-counter-parity

**UNSOURCED.** The non-enforcement of an odd creation counter in the +20 (sex-unknown) band

**Evidence.** BCSS's current register page says the counter is "oneven ... als het geslacht niet gekend is", but the governing Royal Decree of 8 February 1991 conditions the parity rule on "Si le sexe de la personne est connu" (Art. 3) and prescribes only the "rang d'inscription" otherwise. The BCSS sentence is undated and describes present creation practice; the manual dates its rules elsewhere ("sinds ...") and does not date this one. No public existence oracle exists for BIS numbers. RESIDUAL, false positive: the library may accept +20 numbers current practice would not create. Enforcing the rule would reject roughly half the band across 35 years of issuance on a summary that contradicts its own instrument.

**Open question.** A dated BCSS or decree statement of the counter parity for the sex-unknown band. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-bis-partial-date-and-counter-parity)

## `BE\Eid`

### be-eid-allocation

**UNSOURCED.** A plausible 59-series adult citizen card can be unassigned or replaced. Final control arithmetic, allocation, authenticity and status are outside the qualified production profile.

**Evidence.** Belgian National Register, IT195 (28.09.2026), type 0000, https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT_195_Identiteitsbewijs_20260928.pdf

**Open question.** Competent historical and current allocation evidence and an independent qualification of the outstanding rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-eid-provenance)

## `BE\Passport`

### be-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: uppercase ASCII A-Z pair plus six or seven decimal digits, without allocating widths to passport generations or treating P/PP as the serial.

**Evidence.** Belgian Foreign Affairs defective-passport compensation form 2024 explicitly names passport number 2 letters+6 or 7 digits. PRADO08001 first issued 2014 explicitly describes AA NNNNNN;11001/11002/11003 record 2022/2023/2025 generations, with 11003 changing Type PtoPP and MRZ. Microsoft six-digit DLP is narrower than issuer union. Read 13 November 2026.

**Open question.** Competent complete alphabet/series/control catalogue and six/seven-digit generation mapping. COST: 7.436 billion lexical strings accepted; exact generation and class cannot be inferred. Faker chooses only six-digit historical subset. No personal existence oracle or real-holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-passport-provenance)

## `BE\Rrn`

### be-rrn-known-month-day-00

**UNSOURCED.** ACCEPTANCE: a known month with day 00 is accepted, although the decree zeroes the month as well whenever the day is unknown

**Evidence.** The Royal Decree of 3 April 1984, Art. 5 (Justel numac 1984021129), writes the third to sixth digits as zeros when the day or the month is unknown — «het derde, vierde, vijfde en zesde cijfer worden voorgesteld door het cijfer nul» — so it never produces a known month with day 00. be.rrn sourced that form to the BCSS manual's «bij een onvolledige of onbekende geboortedag en/of -maand worden er 2 of 4 nullen vermeld», but that sentence describes the eight-digit birth-date field of information type IT 100 (DD/MM/JJJJ), not the number. The twin BIS number rejects the same form. It is kept: the issuer documents national-register numbers that depart from the decree's literal text — «wanneer het nationale registratienummer door de DABS (Databank voor de Akten van Burgerlijke Stand) wordt aangemaakt voor een persoon waarvan de geboortedatum niet bekend is, zal de dag > 31 zijn.» — so a rejection could refuse issued numbers, and no existence oracle can show otherwise.

**Open question.** An IBZ or BCSS statement of the partial-date forms the national-register number carries. COST OF THE ACCEPTANCE (acceptance and rejection): a day-00 value for each of the twelve known months of every year, which Art. 5 does not produce; the national-register number has no public existence oracle. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-rrn-provenance)

## `BE\Vat`

### be-vat-zero-body

**UNSOURCED.** ACCEPTANCE: the zero body is accepted - 0000000097 (eight zero digits and the control 97 the check requires) is valid; no positive-body or allocation-floor rule is applied to the enterprise number

**Evidence.** The Royal Decree of 24 June 2003 (numac 2003011352, art. 3, never amended) fixes the composition as ZNNN.NNN.NNN with Z «0 of 1» and «elke positie N uit een cijfer van 0 tot 9 bestaat», the ninth and tenth digits the control - no minimum, no zero exclusion. The KBO Public Search cookbook R011.00 gives [01]?[0-9]{9} and the division-by-97 test only; FOD Economie's 2023 notice that the 0-series «est maintenant épuisée» gives no lower bound. KBO Public Search returns its generic error page for 0000000000 and 0000000097, adjudicating neither; the licensed webservice separates «niet geldig» (00005) from «niet is toegekend» (00010) but was not queried. python-stdnum's int(number) > 0 guard excludes only 0000000000, which the control rule rejects here too; stdnum-js accepts 0000000097.

**Open question.** A FOD Economie/KBO statement that body 00000000 is never allocated, or a KBO webservice answer (00005 vs 00010) for 0000000097. COST OF THE ACCEPTANCE (acceptance and rejection): exactly one value, 0000000097 (a 1-series body is at least 10000000); no implementation rejects it and no false-positive oracle has adjudicated it. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/be.md#be-vat-provenance)

## `BG\Passport`

### bg-passport-2026-history-allocation

**UNSOURCED.** ACCEPTANCE: all one billion nine-digit strings, without allocation or modern-generation inference.

**Evidence.** Historical CIK 2013 receiving rule, Microsoft detector, PRADO 2010 textual record and MVR 27 April 2026 transition notice inspected. PRADO bitmap acquisition was refused; no unread specimen is credited. No national allocation or control equation was qualified.

**Open question.** Current 2026, other historical/class formation and personal issued-population reality evidence. COST: unallocated decimal strings pass and genuine other-generation forms may be refused. No personal lookup or holder dataset was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-passport-provenance)

### bg-passport-historical-envelope

**CORROBORATED.** Exactly nine ASCII decimal digits in the qualified historical 2013 passport receiving-format envelope.

**Evidence.** CIK decision 2183-NS of 21 March 2013 II.3(d) names identity card or passport and specifies a nine-position decimal document-number field, separately from ten-digit EGN. Microsoft independently describes a nine-digit passport detector. Neither is passport issuing law; read 13 November 2026.

**Open question.** Direct passport-issuer formation evidence. COST: the corroborated receiving envelope can admit nonpassport numbers and refuse legitimate numbers outside its historical scope; it does not qualify every 2010 or current 2026 passport. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-passport-provenance)

## `BG\Pnf`

### bg-pnf-control

**UNSOURCED.** ACCEPTANCE: any decimal final position in the ten-digit personal number.

**Evidence.** The Ministry of Interior publishes the governing act. The delegated formation instrument was not located. The jurisdiction TIN sheet and NSSI specify ten digits. A 2014 NSI procurement validator prints a modulo-10 equation for its own data intake. FS-TIN table 8 describes EGN birth-date positions.

**Open question.** Interior Ministry or Council of Ministers issuance rules and historical coverage of the NSI control. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-pnf-provenance)

## `BG\Vat`

### bg-vat-lnch-checksum

**CORROBORATED.** 10-digit ЛНЧ (foreigner) checksum, weights [21,19,17,13,11,9,7,3,1] mod 10

**Evidence.** ЗБЛД чл. 16(4) (mfa.bg) delegates the ЛНЧ formation rule verbatim to a Council-of-Ministers act; that act was not located in Наредба № РД-02-20-9 (EGN only, verified via two copies incl. grao.bg), the МВР Правилник за издаване на българските лични документи, or the Държавен вестник (dv.parliament.bg) full-text search. An official state document prints the weights — the National Statistical Institute's Приложение 6 (2014), a validation annex to an NSI procurement for its register of enterprise groups (web.archive.org/web/20240421034802id_/https://www.nsi.bg/sites/default/files/konkursi/RGP_OPAK_2014_Annex_6.pdf; the live URL now 404): «Структура на ЛНЧ и алгоритъм за изчисляване на контролните числа», «(n1*21+n2*19+n3*17+n4*13+n5*11+n6*9+n7*7+n8*3+n9*1) MOD 10 =n10». The NSI is not the issuer (the МВР) and the annex cites no source, so under Authority and scope the rule stays below SOURCED. Corroborating evidence: the NSI annex (official, not a library); python-stdnum bg.pnf (stdnum-js follows it: one lineage), agreeing with all 12 committed bg-vat fixture verdicts. The 3 VIES-confirmed BG numbers in the reality corpus are nine-digit ЕИК, so the ten-digit branches are not reality-tested.

**Open question.** The Council-of-Ministers act implementing ЗБЛД чл. 16(4) (an institutional request to МРРБ/ГД ГРАО or МВР). [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-vat-provenance)

### bg-vat-person-possibility

**UNSOURCED.** The `person` facet on the BG VAT number as a per-value possibility, not a fact (Person is in the maximal set, so a person scope finds the type, but no value can be shown to be an entity's)

**Evidence.** ППЗДДС, the ЗДДС implementing regulation issued by the Minister of Finance (lex.bg consolidation to ДВ бр. 54/2024), ДР § 1 ал. 2, has natural persons identify themselves with their VAT identification number, and ал. 1 т. 4 makes that number the т. 1 identification number with BG in front; т. 1 в) and § 37 of the 2023 amending regulation (ДВ бр. 55/2023) give a natural person outside the Trade Register and BULSTAT BG + ЕГН/ЛНЧ until 2023 and BG + an NRA service number from 1 January 2024 (authority person=T). No form is entity-only: ДР § 1 ал. 5 and 6 give a sole trader the Trade Register ЕИК and a BULSTAT-registered natural person the BULSTAT ЕИК, with BG in front; and no document found states the format of the post-2024 service number (searched: the consolidated ППЗДДС, the 2023 amending regulation, the ЗДДС consolidated to ДВ бр. 69/2026; nra.bg answers automated clients with a CAPTCHA). Cost: the 3 VIES-confirmed registrations in tests/Reality/corpora/bg-vat-issued.json, all large companies' nine-digit ЕИК, are now reported person.

**Open question.** An NRA (НАП) publication of a structural rule separating a natural person's VAT number from an entity's, at which point Person could become a per-value BranchFaceted fact. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-vat-provenance)

### bg-vat-other-checksum

**CORROBORATED.** The weakest ten-digit "other" (NRA) term, weights [4,3,2,7,6,5,4,3,2], check (11 − Σ mod 11) mod 11 — accepted as an additive OR beside the ЕГН and ЛНЧ checks

**Evidence.** No Bulgarian text names an "other" ten-digit number or prints these weights: not the NSI Приложение 6 (which covers the ЕГН, ЕИК and ЛНЧ only — 0 hits for НАП, служебен, приходите or the weight string), ЗБЛД, the МВР Правилник, Наредба № РД-02-20-9 or the OECD Bulgaria TIN sheet. Split from bg-vat-lnch-checksum on 2026-10-25: that row bundled the two constants, and only the ЛНЧ half has an official statement. Corroborating evidence: python-stdnum bg.vat calc_check_digit_other alone (stdnum-js follows it: one lineage). Kept because, as an additive OR term, dropping it could reject a real number.

**Open question.** An NRA publication of the structure and check digit of the "other" ten-digit number. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bg.md#bg-vat-provenance)

## `BH\Vat`

### bh-vat-scope

**UNSOURCED.** Prefixes, assignment and an all-account control equation remain unqualified. The ten-digit reporting VAN is a separate field.

**Evidence.** National Bureau for Revenue registration, VAT group, payment and filing instructions and its corporate group certificate.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in bh.vat. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bh.md#bh-vat-provenance)

## `BO\Ci`

### bo-ci-scope

**UNSOURCED.** The complement distinguishes duplicate roots. Serial width, leading-zero allocation and all historical complement combinations remain open. The department extension is separate.

**Evidence.** SEGIP identification law and clarification, administrative forms and official card regulations.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in bo.ci. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bo.md#bo-ci-provenance)

## `BR\Cpf`

### br-cpf-repeated-digits

**CORROBORATED.** REJECTION: the ten CPF strings consisting of eleven identical decimal digits, despite satisfying the two control equations.

**Evidence.** RFB IN2172/2024 consolidated record and April 2026 e-Financeira AnnexIV REGRA_VALIDA_CPF establish identity and controls. Federal DATASUS PIX/PDQ RN013 and SIRC irregular-CPF guidance explicitly exclude repeated-digit CPFs. An RFB formation statement covering all ten sequences was not established in this bounded review; its public form explicitly rejects the all-zero value.

**Open question.** A competent RFB/SERPRO universal repeated-sequence statement would close the issuer-specific provenance gap. COST OF REJECTION: 10 arithmetic-valid strings out of 1000000000 nine-digit-body constructions. Personal identifiers have no permitted public existence oracle here; no real CPF is queried and universal false-negative absence is not claimed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/br.md#br-cpf-provenance)

## `BR\Nis`

### br-nis-scope

**UNSOURCED.** The common representation can accept mistyped terminal digits or unallocated numbers across issuing contexts.

**Evidence.** INSS documents reuse across programmes and historical rural registrations with incorrect controls. CAIXA specifies a PIS/PASEP formation calculation.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in br.nis. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/br.md#br-nis-provenance)

## `BR\Passport`

### br-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: all uppercase ASCII A-Z series pairs and six decimal digits, including zero bodies, without series or national-control restrictions.

**Evidence.** Federal Police Número do passaporte, published 5 June 2021, updated 29 January 2024, read 13 November 2026, explicitly names Passaporte nº and describes two series letters plus six following digits, illustrating CS265436. The reviewed material does not establish an exhaustive historical/class grammar or alphabet/series-allocation catalogue.

**Open question.** Competent complete series, alphabet, history and control rules. COST: 676 million lexical strings pass; the LEXICAL_ONLY Faker samples this envelope and may coincide with issued numbers. No personal existence oracle or holder corpus is used; rejecting-rule reality coverage remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/br.md#br-passport-provenance)

## `BS\Passport`

### bs-passport-ordinary-series

**CORROBORATED.** Uppercase ER and seven ASCII decimal digits.

**Evidence.** Bahamian Foreign Ministry renewal specimen, court evidence and the independent Danske Bank receiving template.

**Open question.** The represented ordinary ePassport series uses ER. Other initials and historical manual issues remain unqualified. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bs.md#bs-passport-provenance)

## `BY\Passport`

### by-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every A-Z pair and seven-decimal suffix; chosen AA Faker has seven ordered decimal draws and LEXICAL_ONLY quality.

**Evidence.** Official Resolution 297 ordinary Annex 4 versus separate diplomatic/service/other-travel annexes, official EEC historical description, PRADO ordinary 2006/2021 and U.S. State guidance reviewed. No exhaustive series, national control or complete archival/class formation was qualified. Older description lacks a complete approving-act/period bridge; no inferred metadata commencement.

**Open question.** Complete current/historical allocation, exceptional-class boundaries, national-control qualification and personal issued-population evidence. COST: unissuable/class-overlapping lexical values can pass and other genuine historical forms can be refused. No personal lookup/corpus was used. Faker AA is chosen, not proven allocated; no nonassignment or document assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/by.md#by-passport-provenance)

### by-passport-lexical-envelope

**CORROBORATED.** Two uppercase ASCII letters followed by seven decimal digits in the qualified ordinary biometric and matching historical representation.

**Evidence.** Council of Ministers 297 of 31 May 2021 Annex 4 explicitly names the ordinary biometric passport and two Latin letters/seven Arabic digits; actual official Etalon HTML and blank data-page image acquired. EEC official historical passport description paragraph 9 independently gives two-letter series/seven-digit number, duplicated on data page; exact legal-period bridge remains open. U.S. State passport guidance independently distinguishes foreign biometric passport/domesticID/older passport. Read 17 November 2026.

**Open question.** Exhaustive allocated uppercase alphabet, prefixes and exact historical periods. COST: 6.76 billion representations pass, including unallocated series/zero tails and overlapping classes. XX notation is not imposed as a literal ordinary prefix; exact ASCII is the bounded representation rather than an exhaustive issuing grammar. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/by.md#by-passport-provenance)

## `BY\Unp`

### by-unp-control

**UNSOURCED.** An incorrect ninth character can pass the current lexical test.

**Evidence.** Decree 127 documents historical weights and exceptions. MNS 5/2026, 9/2026 and the CIS tax profile describe the current field.

**Open question.** MNS continuity rules and examples covering both number classes and historical exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/by.md#by-unp-provenance)

### by-unp-series

**UNSOURCED.** Unallocated letter pairs, numeric regions and zero series can pass.

**Evidence.** Historical assignment tables and current MNS taxpayer registration and reporting instructions.

**Open question.** Dated MNS region and series allocation by holder class. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/by.md#by-unp-provenance)

## `BZ\Passport`

### bz-passport-ordinary-series

**CORROBORATED.** Uppercase P followed by seven ASCII digits.

**Evidence.** The Belize Auditor General distinguishes the printed ordinary passport number from the physical book number. Danske Bank independently corroborates the seven digits.

**Open question.** The Ordinary Passport Issue Register documents this family in 2005. Handwritten issues and the October 2022 ePassport series remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bz.md#bz-passport-provenance)

## `BZ\Tin`

### bz-tin-scope

**UNSOURCED.** The equation for the hidden seventh digit and its applicability to earlier six-digit registrations remain unqualified.

**Evidence.** Belize jurisdiction submissions from 2016, 2022 and the current Revenue Management System description, plus the BTS Business Tax Guide.

**Open question.** BTS system instructions specifying the hidden-digit calculation and which historical registrations have an internal control. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/bz.md#bz-tin-provenance)

## `CA\BcPhn`

### ca-bc-phn-allocation

**UNSOURCED.** Patient assignment and eligibility remain unknown. The legacy transport pads the ten-digit number with exactly three zeroes.

**Evidence.** BC Ministry of Health, Volume 4B §3.0 (v3.7), https://www2.gov.bc.ca/assets/gov/health/practitioner-pro/software-development-guidelines/conformance-standards/vol-4b-app-rules-pcr.pdf

**Open question.** Competent historical and current allocation evidence and an independent qualification of the outstanding rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-bc-phn-provenance)

## `CA\BcPst`

### ca-bc-pst-allocation

**UNSOURCED.** Registration activity and earlier Social Service Tax accounts are outside the BC PST registration profile.

**Evidence.** Government of British Columbia, PST registration and government transition guidance.

**Open question.** A qualified set of reserved PST test accounts or an issuer generation procedure. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-bc-pst-provenance)

## `CA\BusinessNumber`

### ca-bn-formation

**UNSOURCED.** ACCEPTANCE: all nine-ASCII-digit Business Number strings, including leading zeros and all zeros, without issuer checksum or allocation enforcement. The grammar contains 1,000,000,000 canonical strings.

**Evidence.** Bounded direct reread 2026-11-09: Government of Canada BN data standard https://www.canada.ca/en/government/system/digital-government/digital-government-innovations/enabling-interoperability/gc-enterprise-data-reference-standards/data-reference-standard-business-number.html (effective 2024-05-07; page details 2026-03-13), and CRA program-account description https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html (page details 2026-09-03). These name the CRA-issued BN9 and distinguish BN9/program 2/reference 4, without disclosing complete BN9 control arithmetic. The completed historical CESP acquisition remains unclosed evidence, not a repeated search or an inferred SIN Luhn rule.

**Open question.** Competent identifier-specific BN9 formation, checksum, allocation exceptions and historical/current applicability, plus a separately qualified constructive domain before any Faker. COST OF ACCEPTANCE: all 1,000,000,000 lexical strings pass and may fail unknown issuer controls, be unallocated, or identify no business. This mathematical grammar size is neither an issued population nor a measured false-positive rate. Identity, holder form, existence, current business status, GST/HST registration and tax-account existence are unverified. No universal false-negative proof, CRA live adapter or authority query is claimed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-business-number-provenance)

## `CA\GstHst`

### ca-gst-hst-formation

**UNSOURCED.** ACCEPTANCE: every BN9 + RT + four-decimal-digit reference combination, including leading/all zeros and RT0000, without BN control or program-reference allocation enforcement. The grammar contains 10,000,000,000,000 canonical strings.

**Evidence.** Bounded CRA reread 2026-11-09: program accounts https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html (2026-09-03); GST/HST memorandum 2-1 https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/2-1/required-registration.html (June 2026); official simplified register https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/gst-hst-businesses/digital-economy-gsthst/confirming-simplified-gst-hst-account-number.html (list updated 2026-11-03); Excise and GST/HST News 115 https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/news115/news115-excise-gst-hst-news-no-115.html (transition effective 2023-07-01); ordinary checking https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/confirming-a-gst-hst-account-number.html (first nine digits only). These establish full identity, RT context, issued full-account examples and dated transition, without a complete BN checksum or universal reference-allocation rule. The exhausted historical BN acquisition is not reopened; no SIN control is imported.

**Open question.** Competent CRA BN-specific formation/control and full GST/HST reference-allocation rules with their periods and exceptions. COST OF ACCEPTANCE: all 10^13 lexical combinations pass, potentially failing unknown controls or identifying no assigned account. This mathematical size is not an issued count or error rate. A small issuer-positive corporate corpus establishes only those issued complete strings and dated observations; it is no universal oracle or permanent registration certificate. RT9999 alone proves no simplified status and RT0001 no ordinary/current status. Assignment, current existence, tax liability, eligibility, holder identity and legal form remain unverified. The native generator appends RT0001 to a generated BN. There is no live CRA service or ExistenceVerifiable capability. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-gst-hst-provenance)

## `CA\Itn`

### ca-itn-formation

**UNSOURCED.** ACCEPTANCE: every seven-digit suffix in the CRA ITN nine-ASCII-digit format with prefix 08/09; checksum, serial allocation, assignment and existence are not verified. Each format admits 20,000,000 canonical strings.

**Evidence.** Bounded direct CRA reread 2026-11-09: T4FHSA rejected records https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html (page details 2026-09-16), TFSA rejection help https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/business-account/help-page-download-rejected-tfsa-individual-records.html (displayed page details 2023-06-28; HTML modified metadata 2017-02-14), Starting to work https://www.canada.ca/en/revenue-agency/services/tax/individuals/educational-programs/starting-work.html (2026-07-15), NETFILE https://www.canada.ca/en/services/taxes/income-tax/personal-income-tax/how-file/tax-software/send-return/netfile.html (2026-02-23). Exact ITN/TTN identities and prefix/width rules are sourced separately. This directly relevant source set does not establish complete identifier-specific suffix/control formation; SIN Mod10 language is not imported. No general source audit or exhausted BN acquisition was reopened.

**Open question.** Competent CRA ITN-specific complete formation, serial/control rules with historical periods and exceptions. COST OF ACCEPTANCE: all 20,000,000 lexical strings pass, including potentially unallocated or unformed values; this mathematical domain size is not an issued count or a measured error rate. No qualified personal existence oracle or issued corpus supplies issued-number evidence; no zero-false-negative, issuance or identity guarantee is made. The LEXICAL_ONLY Faker chooses a documented prefix and seven synthetic decimal digits. Assignment and any unpublished control remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-itn-provenance)

## `CA\Passport`

### ca-passport-allocation

**UNSOURCED.** ACCEPTANCE: all A-Z letters in the current and corroborated historical positional envelopes, without prefix/allocation/control checks.

**Evidence.** IRCC help qnum1446 says letter/six numbers/two letters; new-passport-features repeats positions. No reduced alphabet or competent prefix/allocation/control rule established in the reviewed IRCC,CBSA,PRADO material. Read 13 November 2026; issuer specimens corroborate fields rather than all combinations.

**Open question.** Competent issuer alphabet/allocation/control specification. COST: 17.576 billion current plus 676 million historical strings accepted structurally. Faker samples the current envelope only; no registration,nonassignment,holder,expiry or authenticity inference. No personal existence-oracle request is made. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-passport-provenance)

### ca-passport-historical-format

**CORROBORATED.** Historical two-uppercase-letter plus six-digit ordinary-book envelope.

**Evidence.** IRCC current help qnum1446/new-passport-features names post 10 May 2023 LddddddLL. CBSA Guide for Transporters Part 10 regular-passport SPECIMEN ZE000774 and PRADO 2013 ordinary-book record corroborate older LLdddddd. Microsoft DLP explicitly describes two uppercase letters followed by six digits but is not issuing authority. Read 13 November 2026.

**Open question.** Issuer historical formation text with dates,letter repertoire and document classes. COST: 676 million historical-envelope strings admitted without allocation; older generation is not rejected merely because current numbers have nine characters. Broader archival/class coverage and personal reality coverage remain open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-passport-provenance)

## `CA\Qst`

### ca-qst-nr-width

**CORROBORATED.** A bare nine-digit field cannot independently identify an SLFI. NR account width is corroborated by published registrations.

**Evidence.** Revenu Québec registration instructions, specified QST system supplier list, taxi display guidance and SLFI instructions.

**Open question.** An issuing specification for all NR accounts, historical controls and branch allocations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-qst-provenance)

## `CA\Sin`

### ca-sin-broad-prefix-policy

**UNSOURCED.** ACCEPTANCE: initial digits 0 through 9 pass with the structural Luhn control, except the documented all-zero missing-number placeholder; no universal 0/8 ban.

**Evidence.** The same Service Canada SIN identity/practice, current CRA FHSA numerical-check table and payroll SIN guidance https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/payroll/set-up-new-employee/social-insurance-number.html were read 2026-11-08. Historical CESP/PCEE-2008-282 (2008-01-04), AppendixC SIN/BN amendment, removes 3 from the earlier 0/3/8 restriction and retains 0/8 with an explicit PCG zero exception. That program-specific historical evidence does not establish a universal modern rejection. Current leading 9 temporary context does not encode present status or expiry. Broad acceptance is a declared library structural policy, not a complete allocation table.

**Open question.** Competent exhaustive current/historical SIN allocation and exception evidence before any prefix rejection. CONDITIONAL COST: versus a universal 0/8 exclusion, 19,999,999 additional compact checksum strings pass (9,999,999 beginning 0 after removing all-zero,10,000,000 beginning 8), out of 99,999,999 accepted strings. These are exposure counts, not proved-invalid or issued SINs; registry existence and identity remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-sin-provenance)

### ca-sin-luhn-orientation

**CORROBORATED.** Nine-digit SIN Luhn: body weights 1,2,1,2,1,2,1,2, doubled values above 9 subtract 9, final control (10 - sum % 10) % 10.

**Evidence.** Service Canada SIN identity https://www.canada.ca/en/employment-social-development/services/sin.html and Code of Practice https://www.canada.ca/en/employment-social-development/services/sin/reports/code-of-practice.html; CRA current rejected T4FHSA table https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html explicitly names recipient SIN and Modulus 10, separately from CRA-record existence. CESP bulletin 2008-282 https://www.canada.ca/en/employment-social-development/services/student-financial-aid/education-savings/resp/resp-promoters/bulletin/2008-282.html amends the historic program rule, without reproducing the full method. These exact publications were read 2026-11-08. ITS 4.4 was unavailable. Exact orientation is corroborated by python-stdnum2.2 ca.sin and stdnum-js ca.sin, a related lineage rather than independent issuer verification.

**Open question.** A current competent SIN formation publication reproducing exact weights, folding, final control and historical/exceptional applicability. Structural scope is explicit; missing personal existence evidence is an open risk for issued numbers and no absence-of-false-negatives claim is made. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-sin-provenance)

## `CA\TrustAccountNumber`

### ca-trust-account-number-formation

**UNSOURCED.** ACCEPTANCE: all T plus eight-digit lexical values, including leading zeros and the administrative placeholder; no checksum, serial, allocation or existence restriction.

**Evidence.** CRA enhanced trust reporting FAQ (https://www.canada.ca/en/revenue-agency/services/tax/trust-administrators/t3-return/enhanced-reporting-rules-trusts-bare-trusts-faq.html), T4013 trust guide (https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/t4013/t3-trust-guide.html), T3APP E(25) pp. 1/3 (https://www.canada.ca/content/dam/cra-arc/formspubs/pbg/t3app/t3app-25e.pdf), T1061 XML TrustAccountNumber (https://www.canada.ca/en/revenue-agency/services/e-services/filing-information-returns-electronically-t4-t5-other-types-returns-overview/t619/t1061.html) and RCA summary instructions, re-read 2026-11-07. These name the trust number and establish T+8 and grouping, not complete serial/control formation. No complete applicable control equation or public reserved Faker domain was retrieved in this source set. T4013 explicitly uses T00000000 when the number is missing.

**Open question.** Applicable CRA trust-specific formation/control and serial provisions, including historical/administrative exceptions, plus official test-generation policy. COST OF ACCEPTANCE: 100,000,000 canonical strings pass the format layer, including the known placeholder; any unknown-control failure or unallocated account can pass. Allocation/existence are unverified and no public existence reality test is claimed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-trust-account-number-provenance)

## `CA\Ttn`

### ca-ttn-formation

**UNSOURCED.** ACCEPTANCE: every seven-digit suffix in the CRA TTN nine-ASCII-digit format with prefix 01/03; checksum, serial allocation, assignment and existence are not verified. Each format admits 20,000,000 canonical strings.

**Evidence.** Bounded direct CRA reread 2026-11-09: T4FHSA rejected records https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html (page details 2026-09-16), TFSA rejection help https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/business-account/help-page-download-rejected-tfsa-individual-records.html (displayed page details 2023-06-28; HTML modified metadata 2017-02-14), Starting to work https://www.canada.ca/en/revenue-agency/services/tax/individuals/educational-programs/starting-work.html (2026-07-15), NETFILE https://www.canada.ca/en/services/taxes/income-tax/personal-income-tax/how-file/tax-software/send-return/netfile.html (2026-02-23). Exact ITN/TTN identities and prefix/width rules are sourced separately. This directly relevant source set does not establish complete identifier-specific suffix/control formation; SIN Mod10 language is not imported. No general source audit or exhausted BN acquisition was reopened.

**Open question.** Competent CRA TTN-specific complete formation, serial/control rules with historical periods and exceptions. COST OF ACCEPTANCE: all 20,000,000 lexical strings pass, including potentially unallocated or unformed values; this mathematical domain size is not an issued count or a measured error rate. Present TTN administrative status and expiry remain unverified. No qualified personal existence oracle or issued corpus supplies issued-number evidence; no zero-false-negative, issuance or identity guarantee is made. The LEXICAL_ONLY Faker chooses a documented prefix and seven synthetic decimal digits. Assignment and any unpublished control remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ca.md#ca-ttn-provenance)

## `CH\Passport`

### ch-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every eight-position string from the 34-character uppercase ASCII alphabet 0-9/A-Z excluding I/O, with zeros preserved and no national checksum.

**Evidence.** Official fedpol I/O/zero guidance, readable official English FAQ text, German 2022 FAQ and PRADO 2010/2022 ordinary descriptions qualify field identity and an envelope, not complete allocation. Supplied Fedlex read path exposed a JavaScript/error shell. Secondary historical X-seven reporting was not treated as an exhaustive generation rule.

**Open question.** Complete current/historical positional allocation, exceptional classes and personal issued-population reality testing. COST: 1,785,793,904,896 lexical strings pass without assignment assurance, including unknown numeric-leading families; lexical overlap cannot establish document class. No holder corpus or status lookup was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-passport-provenance)

### ch-passport-lexical-envelope

**CORROBORATED.** Exact eight-character uppercase ASCII digit/letter envelope excluding I and O; no universal initial letter or X prefix.

**Evidence.** Official English 2022 passport FAQ text identifies the number as eight characters, separate from booklet number; direct original-byte acquisition returned 403/error redirect. Current fedpol guidance directly excludes I/O and graphically distinguishes zero. PRADO ordinary 2022/2010 identities and German 2022 FAQ were reviewed. Read 13 November 2026.

**Open question.** An exhaustive issuer positional alphabet and original English FAQ-byte provenance. COST: broad uppercase ASCII representation admits numeric-leading, all-numeric and mixed-position strings whose allocation is unknown; no typographic cleanup or historical X-only rule is assumed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-passport-provenance)

## `CH\Uid`

### ch-uid-leading-zero-domain

**UNSOURCED.** ACCEPTANCE: checksum-correct CHE plus nine digits with leading zero, including the all-zero numeric value; no global historical first-digit ban.

**Evidence.** Current eCH-0108 6.0.0, https://www.ech.ch/de/ech/ech-0108/6.0.0, restricts the current exchange domain to CHE[1-9][0-9]{8}. Historical eCH-0097 5.2.0 and its numeric transport schema, Swissdec KLE 2.0 and HL7 CH Core 5.0.0/6.0.0 were compared on 2026-11-08; their differing transport patterns do not establish a universal historical allocation boundary. UIDV article 5 specifies randomly allocated digits without supplying such a boundary. No actual zero-leading issuance is asserted. Declining the wider historical rejection is an explicit structural acceptance policy, separate from the narrower nonzero-leading Faker subset.

**Open question.** Competent BFS all-period leading-digit allocation/history with any exceptions, reality-tested before a new rejection. COST OF ACCEPTANCE: up to ten million zero-leading body combinations are considered before the checksum removes unusable remainder-one bodies; unallocated/all-zero values can pass. Mathematical acceptance is not proof of issuance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-uid-provenance)

### ch-uid-checksum-applicability

**CORROBORATED.** Structural UID control over eight body digits: weights 5,4,3,2,7,6,5,4; modulo 11, zero gives zero and remainder one has no decimal control. Universal historical/current issuer applicability remains unresolved.

**Evidence.** eCH-0097 5.2.0 (2021-07-02, withdrawn 2024-03-20), https://www.ech.ch/de/ech/ech-0097/5.2.0, states the complete UID equation for its historical scope. Current BFS-authored eCH-0108 6.0.0, https://www.ech.ch/de/ech/ech-0108/6.0.0, states UID identity and modulo 11 but not the weights or exceptional residues. UIDV article 5, https://www.fedlex.admin.ch/eli/cc/2011/81/de, names CHE, eight random digits and control. These sources and the BFS Webservice 5.0 specification were re-read in the 2026-11-08 source qualification; no explicit universal continuity statement was retrieved in that source set. Corroborating evidence: Swissdec KLE 2.0, 2026-03-06, Figure 5.3, https://swissdec.ch/document/share/503/1e663857-6454-4bc0-b140-617bd088adde, supplies the complete equation; HL7 Switzerland CH Core 6.0.0 UIDB warnings repeat the weights with a zero-branch caveat. Their upstream derivation is unqualified. Three approved BFS legal-entity observations agree at residues three/eight only. Existing Python/JavaScript implementations are corroboration, not implementation sources or independently qualified lineages. Structural validation retains this applicability risk.

**Open question.** A competent BFS statement naming UID and specifying the complete current equation, its historical periods and any exceptions. The present structural check makes no universal BFS-certification, issuance, existence or active-register claim; sampled issued observations do not prove every rejecting branch. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-uid-provenance)

## `CH\Vat`

### ch-vat-leading-zero-domain

**UNSOURCED.** ACCEPTANCE: checksum-correct zero-leading or all-zero UID cores in explicitly marked Swiss VAT text; the existing broad UID structural policy is retained.

**Evidence.** Inherited ch.uid adjudication: current eCH-0108 https://www.ech.ch/de/ech/ech-0108/6.0.0 uses CHE[1-9][0-9]{8}; historical eCH transport, Swissdec and HL7 patterns do not establish a universal historical allocation boundary. The precise ESTV and BFS VAT provisions reread 2026-11-08 introduce no qualified all-period leading-digit rejection. No zero-leading issued VAT registration is asserted, and the Faker retains the narrower current nonzero-leading constructive subset.

**Open question.** Competent BFS/ESTV all-period VAT-UID leading-digit allocation and exceptions, reality-tested before adding a rejection. COST OF ACCEPTANCE: the checksum-usable subset of ten million zero-leading body combinations beyond current exchange can pass with MWST; this includes unallocated or all-zero values. An explicit tax marker establishes supplied context, not issuance or current VAT status. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-vat-provenance)

### ch-vat-checksum-applicability

**CORROBORATED.** Structural control of the UID declared inside the VAT identifier, reused unchanged from CH\Uid: weights 5,4,3,2,7,6,5,4, modulo 11, zero gives zero and remainder one has no decimal control. Universal historical/current issuer applicability remains unresolved.

**Evidence.** ESTV https://www.estv.admin.ch/de/unternehmens-identifikationsnummer-uid names VAT as UID with MWST/TVA/IVA; BFS Webservice 5.0 VAT clauses distinguish uidVat from the holder UID. These precise provisions were reread 2026-11-08. Structural control retains ch.uid: historical BFS-authored eCH-0097 5.2.0, https://www.ech.ch/de/ech/ech-0097/5.2.0 (withdrawn 2024-03-20), supplies the complete equation; current eCH-0108 6.0.0, https://www.ech.ch/de/ech/ech-0108/6.0.0, supplies identity and modulo eleven. The UID source qualification found no express all-period continuity statement in its inspected source set. Contemporary Swissdec KLE 2.0 Figure 5.3 repeats the complete equation, while HL7 has a zero-branch caveat; ancestry is not qualified as independent. This task does not repeat that survey or promote its grade. Fixed BFS VAT-positive corporate records corroborate only their observed cores, not every rejecting branch.

**Open question.** Competent BFS complete-equation adoption with historical periods and exceptions for the UID declared as the VAT UID. Structural validation does not establish registration, assignment, holder identity or universal certification. The declared VAT UID can differ from the entity UID. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ch.md#ch-vat-provenance)

## `CI\Passport`

### ci-passport-digit-letter-decimal-envelope

**CORROBORATED.** Two decimal digits, two uppercase ASCII letters and five decimal digits.

**Evidence.** PRADO CIV-AO-02001 printed passport field and the independent Ivorian passport template from Danske Bank.

**Open question.** The 2008 biometric ordinary model supports these positions. The complete 1995 and later series are unqualified. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ci.md#ci-passport-provenance)

## `CK\Rmd`

### ck-rmd-allocation

**UNSOURCED.** No lower bound or check equation is applied to the five-digit taxpayer number.

**Evidence.** Cook Islands submission sections II and III, MFEM registration, 2024 filing notice and historical RM5.

**Open question.** Issuer allocation or control specification. Any unassigned five-digit value can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ck.md#ck-rmd-provenance)

## `CL\Passport`

### cl-passport-historical-positions

**CORROBORATED.** A letter followed by eight decimal positions on the pre-redesign electronic passport.

**Evidence.** Resolution 862 distinguishes the assigned passport number from RUN. A pre-redesign document examiner explicitly describes the letter and eight digits on the Chilean ePassport.

**Open question.** A pre-redesign issuer specification for all nine positions by edition. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cl.md#cl-passport-provenance)

### cl-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every letter plus eight digits in the older family and every eight-character uppercase alphanumeric suffix in the R family.

**Evidence.** The issuer identifies the R series and Resolution 467 gives its visual width. Earlier Resolution 1010 identified a different RUN-based field. The documented 2024 width leaves the position of subsequent letters open.

**Open question.** An issued series table, the exact R suffix and the historical RUN display. Unallocated matches and historical false rejections remain possible. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cl.md#cl-passport-provenance)

### cl-passport-display-alphabet

**CORROBORATED.** Uppercase ASCII letters and ASCII digits with significant zeros in the two qualified visual representations.

**Evidence.** Registro Civil specifies the same alphanumeric identifier in the visual and machine-readable zones. The director identifies uppercase R and a contemporary holder account corroborates historical P. The witnesses do not enumerate the full display alphabet.

**Open question.** An issuer display-alphabet and suffix specification by ordinary model. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cl.md#cl-passport-provenance)

## `CL\Rut`

### cl-rut-mod11-equation

**CORROBORATED.** The RUT verifier uses repeating weights 2 through 7 from the right, with K for remainder one.

**Evidence.** SII specifies MOD 11. The national admissions examination and INE questionnaire supply the coefficients. One SII padding illustration disagrees.

**Open question.** An SII control specification and historical exception policy. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cl.md#cl-rut-provenance)

### cl-rut-allocation

**UNSOURCED.** Unassigned positive RUT bodies may pass the local MOD 11 check.

**Evidence.** SII registration guidance and DTE field definitions establish scope and representations.

**Open question.** Complete historical and class-specific RUT allocation rules. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cl.md#cl-rut-provenance)

## `CN\Passport`

### cn-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: mainland ordinary G/E plus eight decimal digits or E plus non-I/O uppercase letter and seven digits; no allocation check.

**Evidence.** NIA 2019 https://www.nia.gov.cn/n741440/n741547/c1197066/content.html names ordinary passport number families and 2017-04-05 transition; later NIA 2026 official response confirms E-plus-letter alphabet excluding I/O. Diplomatic/service, HK/Macao and travel-permit classes are separately distinguished in cn.passport.

**Open question.** Complete historical/exceptional allocations and future official changes. COST: 440 million qualified lexical strings including unallocated/all-zero suffixes pass; unqualified earlier or other-class forms can be refused. No personal issued-population existence oracle was available. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cn.md#cn-passport-provenance)

## `CN\Ric`

### cn-ric-allocation

**UNSOURCED.** A calendar-consistent historical 15-digit body or a checked 18-character number passes without address and serial allocation membership.

**Evidence.** GB 11643-1999 sections 5.1–5.2, its 1989 predecessor discussion, and Beijing Public Security's first-generation account.

**Open question.** Dated issuer address/sequence allocation evidence and historical century exceptions. An unused code can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cn.md#cn-ric-provenance)

## `CN\Uscc`

### cn-uscc-allocation

**UNSOURCED.** Allocation of issuer/category pairs, administrative divisions and subject identifiers is unchecked.

**Evidence.** GB 32100 and its amendment document different category assignments. The national revision proposal introduces additional codes. cn.uscc distinguishes existing assignments from proposals.

**Open question.** Obtain dated all-period allocation and exception tables for each field. Unassigned combinations can satisfy both controls. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cn.md#cn-uscc-provenance)

## `CO\Nit`

### co-nit-allocation

**UNSOURCED.** The NIT body is checked without a register allocation or holder classification.

**Evidence.** DIAN RUT quality guidance distinguishes historical systems, retained numbers and entity allocations.

**Open question.** Complete historical and current allocation rules. Unallocated bodies can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/co.md#co-nit-provenance)

## `CO\Nuip`

### co-nuip-allocation

**UNSOURCED.** All short cédula digit strings, modern values from one billion and qualifying historical office codes pass without allocation tests.

**Evidence.** RNEC Circular Única §2.2 and the 2004 implementation notice distinguish retained numbers, historical office series and modern ranges.

**Open question.** Period-specific office and allocation tables. Placeholders can pass and an undocumented historical spelling can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/co.md#co-nuip-provenance)

## `CO\Passport`

### co-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: any matching two-letter and six-decimal string in the historical booklet format.

**Evidence.** The booklet number law establishes field identity. The conventional identity-number rule and distinct electronic generations leave other layouts open. The 2015 returns list also prints shorter values without explaining their class or width.

**Open question.** Ordinary edition-specific issuance ranges. Other classes and unallocated booklets can match. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/co.md#co-passport-provenance)

### co-passport-lexical-envelope

**CORROBORATED.** Two uppercase ASCII letters followed by six ASCII digits for the historical ordinary machine-readable booklet representation.

**Evidence.** Fondo Rotatorio procurement 02/2012 section 6.11 specifies eight characters, two letters and six numbers. The Ministry of Education receiving example uses AV and six digits. Article 2.2.1.4.3.10 identifies the booklet number as the passport number.

**Open question.** A final issuer schedule specifying edition, permitted capitals and series. Unsupported generations can have another shape. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/co.md#co-passport-provenance)

## `CR\Cpf`

### cr-cpf-register-allocation

**UNSOURCED.** ACCEPTANCE: all four-position volume and seat fields for register digits 1–9.

**Evidence.** TSE identifies the territorial and special registers, volume and seat. Neither its training guide nor tax-registration guidance enumerates assigned combinations.

**Open question.** An issuer series specification and eligibility rules by period. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-cpf-provenance)

### cr-cpf-historical-control

**UNSOURCED.** ACCEPTANCE: treat the two separate control positions on the 1984 national-person profile as opaque digits.

**Evidence.** Decree 15126-H-PLAN arts. 1–2 gives the two-place modulo-37 field and calls for gradual implementation. Hacienda and the TSE describe the nine-digit identity, while the BCCR standard separates the foreign resident profile. The full national-person verifier equation and its period of use remain unconfirmed.

**Open question.** A Registro Civil specification and specimens for the supplemental verifier, including any reserved outputs. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-cpf-provenance)

## `CR\Cpj`

### cr-cpj-control

**UNSOURCED.** A wrong historical verifier can pass.

**Evidence.** Article 3 of the 1984 regulation identifies a modulo-37 field. The later and current rules describe the serial.

**Open question.** Complete historical arithmetic, applicable numbering period and documented exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-cpj-provenance)

### cr-cpj-allocation

**UNSOURCED.** Unassigned type, class, serial and letter cases can pass.

**Evidence.** Registro Nacional transition circular, class table and Decrees 15126, 34691 and 44648.

**Open question.** Dated class allocations and a register character and case policy across the transition. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-cpj-provenance)

## `CR\Dimex`

### cr-dimex-allocation

**UNSOURCED.** A matching field can carry an unassigned prefix or an incorrect verifier, including any leading digit in the historical thirteen-digit class.

**Evidence.** Hacienda electronic invoices 4.4, the DGME circular, BCCR SINPE NC-CG and SUGEF CIC manual. The latter two describe materially different controls or suffixes for payment and credit reporting.

**Open question.** A DGME assignment and control specification applicable to each edition and width. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-dimex-provenance)

### cr-dimex-historical-width

**CORROBORATED.** The earlier thirteen-digit document representation is accepted alongside the eleven- and twelve-digit tax field.

**Evidence.** WITNESSES (docs/development/architecture.md#authority-and-scope): DGME circular DG-0011-03-2026 p. 3 shows the old document field. The Costa Rica contribution to the CIAT 2016 collection manual separately describes thirteen-digit DIMEXs.

**Open question.** An issuing specification delimiting the thirteen-digit series, prefixes and periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-dimex-provenance)

## `CR\Passport`

### cr-passport-traditional-field

**CORROBORATED.** Nine ASCII digits, compact or printed in groups of one, four and four separated by single ASCII spaces.

**Evidence.** Costa Rican Customs distinguishes traditional and biometric passports. TSE supplies the cédula field width and grouping, and PRADO identifies the 2006 printed number.

**Open question.** The traditional ordinary book used the cédula number. The biometric generation introduced in March 2022 has a separate number. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cr.md#cr-passport-provenance)

## `CU\Ni`

### cu-ni-components

**UNSOURCED.** Calendar, century, serial, demographic and terminal integrity do not reject ordinary-width fields. Wrong dates or controls can pass.

**Evidence.** Law 180/2025 art. 10 and the DIIE officers’ published account of manual errors and duplicate allocations. ONAT Resolution 162/2025 separates the natural person from its legal-person control rule.

**Open question.** MININT formation rules with scope by issue period and the treatment of historical errors or collision replacements. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cu.md#cu-ni-provenance)

### cu-ni-width

**CORROBORATED.** The ordinary Cuban permanent identity field comprises eleven compact digits. Other formats used for exceptional codes can be missed.

**Evidence.** WITNESSES (docs/development/architecture.md#authority-and-scope): Spanish consulate in Havana field instructions and a DIIE interview illustrated with a Cuban-issued identity card. Cuba’s Civil Registry Act art. 10 distinguishes the ordinary identifier from exceptional codes.

**Open question.** A MININT field specification delimiting the ordinary eleven-digit serial and exceptional code classes across editions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cu.md#cu-ni-provenance)

## `CU\Passport`

### cu-passport-letter-decimal-envelope

**CORROBORATED.** One uppercase ASCII letter and six decimal digits.

**Evidence.** USCIS receiving instructions, California DSS passport and visa illustration, Danske Bank and PRADO CUB-AO-01001.

**Open question.** The ordinary machine-readable model introduced around 2001 is covered. Later reforms and earlier editions lack a complete allocation history. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cu.md#cu-passport-provenance)

## `CW\Crib`

### cw-crib-scope

**UNSOURCED.** Applicability of the DAC annex allocation and mod-11 control to all Curaçao CRIB numbers remains unverified.

**Evidence.** DAC exchange guidance, NL annex, Curaçao jurisdiction submission §II, issuer payment example and 2025 payroll specification.

**Open question.** A Belastingdienst issuance specification identifying applicable cohorts and reconciling the DAC rules with its worked payment example. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cw.md#cw-crib-provenance)

## `CY\Passport`

### cy-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: historical E/J plus six digits or biometric K/L plus eight digits, including zeros, within the declared ordinary-passport scope.

**Evidence.** ESMA 2017 reporting-era E/K examples, PRADO03001 explicit J/E six-digit series and PRADO04002 K/L prefix transition, plus independently viewed issuer CSCA 2020 L00000000 SPECIMEN. Current issuer index lists 2026 ordinary specimens; its media returned 403 and no complete 2026 serial grammar was obtained. P-to-PP type-code change is separate from the serial. Read 13 November 2026.

**Open question.** Competent complete 2026 and historical/class numbering and allocation rules. COST: 202 million lexical strings pass without assignment or national-control assurance; the unqualified 2026 or other historical/class families may be excluded. Faker samples only the illustrated L-eight-digit lexical subset. No personal existence oracle or issued-holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cy.md#cy-passport-provenance)

### cy-passport-l-width

**CORROBORATED.** L-prefixed ordinary 2020 passport representation has an eight-decimal suffix; no complete allocation inference.

**Evidence.** Issuer CSCA Electronic Passport page labels Ordinary Passport 2020; its SPECIMEN P_2020.png visibly prints L00000000. Researcher and implementer independently inspected the actual image. PRADO04002 separately names the L series but gives no suffix width. Local TLS-chain validation failed; anonymous specimen retrieval and official indexed page/category corroboration are recorded in cy.passport.

**Open question.** An explicit competent issuing specification of the L-family suffix width and applicable generations. COST: 100 million L-eight-digit lexical strings are admitted from the illustrated shape; allocation is unknown and other generations may be excluded. No national checksum or MRZ control is borrowed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cy.md#cy-passport-provenance)

## `CY\Vat`

### cy-vat-no-12-rule

**UNSOURCED.** ACCEPTANCE: a Cypriot VAT number beginning with 12 is accepted when its check letter passes (e.g. 12345678F)

**Evidence.** No VAT-specific first-digit ban was established from the cited material: the Tax Department's new-TIN notice of 4 May 2023 («ALL new T.I.N.s start with the number six (6)», random, no identifying elements), the OECD Cyprus sheet of 28 April 2023, the EU TIN sheet CY of 23/11/2023 («The first digit is always 0 (zero), 6 (six) or 9 (nine) for individuals»), FS-TIN v7.00 («C1 | 0, 6 or 9 for individuals»), VAT Law 95(I)/2000 and Law 4/1978 art. 5A. The quoted digit constraints concern TIN; the exact VAT attachment remains unverified. The rule appears only in the braemoor JS lineage and python-stdnum (InvalidComponent); stdnum-js drops it.

**Open question.** A Cyprus Tax Department statement of first-digit allocation for the VAT number. COST OF THE ACCEPTANCE (acceptance and rejection): 1,000,000 values, 1% of the 100,000,000 values CY\Vat accepts. Issued-number evidence: tests/Reality/corpora/cy-vat-issued.json holds 2 values, neither beginning 12. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cy.md#cy-vat-provenance)

### cy-vat-tin-attachment

**CORROBORATED.** The Cypriot VAT width/alphabet and check-letter rule are applied using TIN evidence without a competent same-number attachment

**Evidence.** The exact VAT identifier is Αριθμός Εγγραφής Φ.Π.Α. Foreign official VAT tables corroborate its shape, with a final-letter versus letter-or-digit discrepancy. The jurisdiction TIN sheet and FS-TIN Table 10 concern TIN. Separate tax/VAT registration workflows, equal width and synthetic parser overlap establish neither numerical identity nor numerical difference. Original Tax Department transfer-pricing FAQ 29 and PAYE guide retrievals returned 403; secondary quotations/indexed snippets do not close the historical or post-27.03.2023 attachment. Civil and tax identifier scope therefore no longer asserts a sourced TIC=VAT-body identity. RESIDUAL: an unverified applicability premise affects VAT format/checksum rejection and any TIN-derived facet exclusion as well as generation.

**Open question.** The original dated Tax Department FAQ 29 or a VAT-specific formation text identifying exact same-number populations and transition conditions, including the final control alphabet. Existing parser/facet behavior is unchanged. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cy.md#cy-vat-provenance)

### cy-vat-person-possibility

**UNSOURCED.** The person facet is reported for VAT values beginning 0/6/9 using an individual-TIN necessary condition whose VAT applicability is unresolved

**Evidence.** The EU TIN country sheet states that individual TINs begin 0, 6 or 9; the Tax Department says all new TINs since 27.03.2023 begin 6 without identifying their holder. These are TIN statements. Their attachment to the exact VAT identifier remains unverified, so both the existing inclusion and the exclusion direction are residuals. Separate registration workflows also do not prove numerical VAT/TIN difference or justify a factual NoTax conclusion. Current maximal facets and BranchFaceted behavior are retained; a Person candidate is a possibility, not a proven natural-person holder.

**Open question.** A Cyprus Tax Department VAT/TIN numerical relationship and applicable person/entity mapping. Cost: current Person inclusions may be overinclusive, and TIN-derived exclusions may miss a personal VAT value if the attachment does not hold. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

### cy-vat-check-letter

**CORROBORATED.** mod-26 check letter (odd-position digit map [0→1,1→0,2→5,3→7,4→9,5→13,6→15,7→17,8→19,9→21], even as-is, sum mod 26 → A..Z)

**Evidence.** The Cyprus Tax Department notice of 04.05.2023 and the jurisdiction TIN sheet of 28.04.2023 describe a TIN check character without its arithmetic. DG TAXUD FS-TIN v7.00, 22.11.2024, https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en, Table 10 publishes the TIN transform and mod-26 equation. It is an official consuming specification, not a competent Cypriot VAT formation text. Exact-VAT format is CORROBORATED by foreign official tables: the CfR exporters guide updated 07.04.2022 gives CY plus eight digits and a letter, while BMF November 2020 p20 permits a final letter or digit. Neither proves the universal VAT checksum attachment or an issued digit-ending VAT number. Corroborating evidence: FS-TIN for TIN arithmetic; python-stdnum cy.vat and stdnum-js counted as one dependent witness; the two existing VIES-confirmed organizational corpus values pass. These observations do not prove every issued VAT number follows the rule.

**Open question.** A Cyprus Tax Department VAT specification, or an explicit TIN-to-VAT same-number rule with exact populations, control alphabet, historical/TFA periods and applicable arithmetic. The current format and checksum rejection remain corroborated, not issuer-verified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cy.md#cy-vat-provenance)

## `CZ\BankAccount`

### cz-bank-account-assignment

**UNSOURCED.** The four-digit bank code and structurally valid customer fields may be unknown, closed or unissued.

**Evidence.** ČNB Decrees 62/2004 and 169/2011 and CERTIS Annex 1 describe the domestic components and controls.

**Open question.** A historical bank-code allocation record or designated synthetic domestic account domain. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-bank-account-provenance)

## `CZ\Ico`

### cz-ico-historical-shapes

**UNSOURCED.** ACCEPTANCE: all eight-digit IČO shapes, including those failing ordinary ADDO, to preserve unclassified historical issued exceptions.

**Evidence.** MF1pol2026 AA0017, ROS connection sections 2.1.1/2.1.5, current ČSÚ FAQ and DIA insertion service were reviewed 12 November 2026. ROS explicitly records historically nonconforming assigned identifiers; no finite value-based discriminator was established. Ordinary control is diagnostic only.

**Open question.** COST OF ACCEPTANCE: 100000000 lexical values versus 10000000 ordinary controls;90000000 additional accepted strings. No count of actually issued exceptions or registry existence is inferred. Competent historical discrimination is needed before narrowing; see cz.ico. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-ico-provenance)

## `CZ\Passport`

### cz-passport-historical-allocation

**UNSOURCED.** ACCEPTANCE: seven decimal digits including zero-leading, or eight decimal digits with nonzero first digit; historical central/regional scope only.

**Evidence.** Actual MV English XML documentation names central purple and regional green passport rules; Czech documentation independently confirms central eight-digit nonzero representation. EC OCS 2014 section 2.6 corroborates seven/eight decimal widths. Prior ESMA longer-number warning remains open; read 13 November 2026.

**Open question.** Exact historical model periods, complete modern/longer and exceptional-class grammar and personal reality evidence. COST: 100 million lexical strings pass without allocation assurance; genuine modern/other-family numbers may be refused. No invalid-document query was submitted. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-passport-qualification)

## `CZ\Rc`

### cz-rc-remainder10-no-year-bound

**CORROBORATED.** The remainder-10 exception with no upper year bound

**Evidence.** MZ CR DASTA states the rule and its provenance (FSU CVK 2898/1985, ~1000 assigned) and then refuses an upper bound: "neni vyloučeno, ze se v minimalnim poctu vyskytly i po tomto roce". CSSZ's published standard check contains no such exception and would reject the cohort outright — a direct conflict between two Czech authorities, resolved toward the one that describes issuance. The FSU circular itself was not obtained. RESIDUAL: from 1986 on, a ten-digit number leaving remainder 10 and ending 0 is accepted although the ordinary rule refuses it — about 1/11 of the values mod-11 would reject, for check digit 0 only. No public oracle can size the real cohort. DASTA is the Ministry of Health's data standard («Vydavatelem standardu je Ministerstvo zdravotnictví ČR»), not the issuer's text — «Rodné číslo určuje ministerstvo» (the Ministry of the Interior, zákon 133/2000 § 13(2)) and the statute states only «Rodné číslo je desetimístné číslo, které je dělitelné jedenácti beze zbytku» (§ 13(3)); the MV ČR's own 2011 register specification admits assigned numbers that break the statutory structure without naming this one. So under Authority and scope the exception stays CORROBORATED. Corroborating evidence: DASTA (official, citing the issuer-side FSÚ circular); python-stdnum cz.rc, whose check (number mod 11 mod 10) accepts the same values with no year bound (stdnum-js: one lineage).

**Open question.** FSU circular CVK 2898/1985, or an MV CR statement of how many post-1985 exceptions exist. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#national-civil-number-rules)

## `CZ\Vat`

### cz-vat-ico-checksum

**CORROBORATED.** 8-digit IČO check digit: the seven serial digits weighted 8,7,6,5,4,3,2; remainder 0 -> 1, 1 -> 0, otherwise 11 - remainder

**Evidence.** The Ministry of Finance's Katalog datových prvků (ISPSP, verze 2026-06), data element AA0017, names the identifier («NÁZEV IDENTIFIKAČNÍ ČÍSLO OSOBY (IČO) DEFINICE Identifikační číslo (IČO) poskytovatele dat.») and prints the computation, but the Ministry of Finance is not the IČO's issuer: the catalogue itself names those who assign it («ZDROJ HODNOT ZE ZÁKONA rejstříkové soudy právnickým osobám, které se zapisují do obchodního Rejstříku živnostenské úřady fyzickým osobám, jejichž činnost je živností Český statistický úřad všem ostatním»), and none of them publishes the check digit in a text read here. The issuer's own data shows the rule is not exceptionless: in the Registr osob open data of 2026-10-01 (ros01_data.csv, sha256 6e2dd56c...), 2 of the 3,684,790 eight-digit IČOs fail it, both s.r.o. founded in 1992 and 1993. Corroborating evidence: the Ministry of Finance catalogue (official, not the issuer); python-stdnum cz.dic (stdnum-js: one lineage); the 2 VIES-confirmed numbers in tests/Reality/corpora/cz-vat-issued.json pass; 3,684,788 of the 3,684,790 eight-digit IČOs in the Registr osob pass.

**Open question.** A ČSÚ or Registr osob publication of the IČO check digit, and of the status of the legacy IČOs that fail it. COST OF THE REJECTION: the two failing IČOs are refused as DIČ; live VIES on 2026-10-26 answers INVALID for both as CZ VAT numbers (a control from the reality corpus answered VALID), so no registered VAT number is known to be rejected — an entity holding one of them that registers for VAT would be. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-vat-provenance)

### cz-vat-vcp-leading-6

**CORROBORATED.** ACCEPTANCE: a nine-digit value beginning with 6 is the tax administrator's own identifier (VČP), accepted on that structure alone rather than read as a birth number

**Evidence.** § 130 odst. 4 of zák. č. 280/2009 Sb., daňový řád (version in force from 2026-01-01), says when the tax administrator assigns its own identifier («Správce daně rozhodnutím přidělí daňovému subjektu vlastní identifikátor v případě, že …») and states no form; the Financial Administration's methodological instruction on the VČP and the DIČ (č. j. 79651/20/7700-10123-010450) is silent on it too. Only the OECD Czechia TIN sheet gives the form: «699999999 9 digits (first digit is 6)». Corroborating evidence: python-stdnum cz.dic recognises the same form (with a reverse-engineered check digit this library does not apply, cz-vat-vcp-no-checkdigit).

**Open question.** A Financial Administration publication of the VČP's form. COST OF THE ACCEPTANCE (acceptance and rejection): every nine-digit value beginning with 6 (100,000,000 values) is accepted as a VČP, with no check digit, and is never read as a birth number. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-vat-provenance)

### cz-vat-ico-leading-9

**UNSOURCED.** ACCEPTANCE: an 8-digit DIČ (the IČO) beginning with 9 is accepted when its IČO check digit passes (e.g. 90000005)

**Evidence.** The MF Katalog datových prvků (ISPSP) 2026-06, element AA0017, gives «PŘÍPUSTNÉ HODNOTY 00000001–99999994», but that range is the check-digit envelope (cz.vat: it «adds no rule») and the Ministry of Finance is not the IČO issuer. No text states a leading-digit rule: § 130 daňového řádu (e-Sbírka, in force), zákon 111/2009 Sb. (assignment only), ČSÚ's 2012 ROS notice, the OECD Czechia sheet («99999999 8 digits Business Identification Number»). python-stdnum and stdnum-js reject a leading 9 with no cited source. Reality (ROS open data of 2026-10-01, counts only): 0 of 3,684,790 active and 0 of 1,029,322 terminated IČOs begin with 9.

**Open question.** A ČSÚ/ROS statement of IČO allocation. COST OF THE ACCEPTANCE (acceptance and rejection): 1,000,000 values, 10% of the 10,000,000 check-valid 8-digit values, none held by any ROS entry. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-vat-provenance)

### cz-vat-vcp-no-checkdigit

**UNSOURCED.** ACCEPTANCE: every nine-digit DIČ beginning with 6 (the VČP, vlastní identifikátor správce daně) is accepted on structure alone - no check digit is applied

**Evidence.** § 130 odst. 1 and 4 daňového řádu name the «vlastní identifikátor správce daně» and give no form; GFŘ Metodický pokyn č. j. 79651/20/7700-10123-010450 (in force 1.1.2021) names the VČP without a digit count or check; the OECD Czechia sheet gives «699999999 9 digits (first digit is 6)» with no check; FS-TIN v7.00 covers only the birth number; the MF ISPSP catalogue has no DIČ or VČP element. The oracles' reverse-engineered checks disagree: re-implemented from source they agree on 1,058 of 10,031 sampled bodies (10.5%), and stdnum-js's formula gives 5 for python-stdnum's own docstring example of the form, whose last digit is 6.

**Open question.** A Finanční správa statement of a VČP check digit. COST OF THE ACCEPTANCE (acceptance and rejection): 100,000,000 values, ten times the 10,000,000 either oracle admits. Issued-number evidence: tests/Reality/corpora/cz-vat-issued.json holds 2 values, neither in this form; corroborations() is []. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-vat-provenance)

### cz-vat-ico-eight-digits

**CORROBORATED.** The IČO form of the DIČ (a legal person's base part) is exactly eight digits; another length that is not a birth-number or VČP form is InvalidLength

**Evidence.** § 130 of zák. č. 280/2009 Sb., daňový řád (version in force from 2026-01-01, e-Sbírka), composes the DIČ from the code CZ and the general identifier, for a legal person its identifikační číslo (odst. 3), and states no digit count. Zák. č. 111/2009 Sb., o základních registrech (version in force from 2026-01-01), § 24 písm. c), defines the IČO with no length: «c) identifikačním číslem osoby číselný kód označovaný zkratkou „IČO“, který slouží k jednoznačné identifikaci subjektu». The Financial Administration's methodological instruction on changing a DIČ (č. j. 79651/20/7700-10123-010450) states none either. Only secondary or non-issuer sources give eight digits: the OECD Czechia TIN sheet («99999999 8 digits Business Identification Number») and the Ministry of Finance's ISPSP data catalogue, element AA0017 (permitted values 00000001–99999994). Corroborating evidence: python-stdnum cz.dic (stdnum-js: one lineage) applies the same length.

**Open question.** A statute, or a publication of the IČO's administrator (the Registr osob), stating that the IČO has eight digits. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/cz.md#cz-vat-provenance)

## `DE\LeitwegId`

### de-leitweg-id-local-allocation

**UNSOURCED.** After the state/federal code, conforming coarse and fine address fields pass independently of regional allocation.

**Evidence.** KoSIT format specifications 2.0.0 and 2.0.2 sections 2 and 3, federal portal test address and historical BMI example.

**Open question.** Dated allocation evidence for each issuing jurisdiction and the former control procedure. Undeliverable addresses can pass and earlier records can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-leitweg-id-provenance)

## `DE\Passport`

### de-passport-allocation

**UNSOURCED.** ACCEPTANCE: qualified historical/current alphabet union and temporary series-letter envelope without authority code,serial allocation or issue-date enforcement.

**Evidence.** Current PassV Anlage 11 Nr 9,PassG 4(1),AA ELEFAND zero/O guidance,BMI 2011 leaflet on Diplo and PRADO DEU-AO-01005 read 13 November 2026 qualify distinct serial families. Current rules do not invalidate historical zeroes or all-letter numbers; no unknown issuance date required. Complete series allocation/code catalogue and archival grammar not established.

**Open question.** Competent complete allocation and historical formation evidence. COST: 6 times 27^8 alphanumeric strings,1 billion historical numeric strings, and 250 million non-O series-letter/seven-digit strings pass; many can be unissued. Faker uses only CFGHJK plus eight 1..9 digits,6 times 9^8 strings. No authenticity or status claim; personal reality testing remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-passport-provenance)

## `DE\Personalausweis`

### de-personalausweis-scope

**UNSOURCED.** Date-specific restrictions on zero and all-letter serials cannot identify the issuing period from the bare field. The MRZ check digit and six-digit access number are separate.

**Evidence.** PAuswG section 2, PAuswV annex 3, 1986 card model, Foreign Office and March 2025 Interior Ministry guidance.

**Open question.** Dated issuer formation rules resolving the remaining limits in de.personalausweis. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-personalausweis-provenance)

## `DE\Steuernummer`

### de-steuernummer-historical-controls

**UNSOURCED.** The structural policy leaves the terminal digit and office/district allocations unchecked.

**Evidence.** ELSTER §§3–7 and the change log identify version- and office-specific controls and retired methods.

**Open question.** Period-specific procedures and office histories. A mistyped check digit or unassigned office can pass the default. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-steuernummer-provenance)

## `DE\Svnr`

### de-svnr-administrative-dates

**UNSOURCED.** The six date positions remain numeric, including administrative dates.

**Evidence.** VKVV §2, the DSME exchange specification and the joint circular describe historical and exceptional date encodings.

**Open question.** An exhaustive period-specific domain tested against issued pension numbers. Impossible combinations may pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-svnr-provenance)

## `DE\Vat`

### de-vat-leading-zero

**UNSOURCED.** ACCEPTANCE: a USt-IdNr. whose first digit is 0 is accepted when its ISO/IEC 7064 MOD 11,10 check digit passes (e.g. 000000003)

**Evidence.** BZSt's structure sheet «Aufbau der Umsatzsteuer-Identifikationsnummer (USt-IdNr.) in den EU-Mitgliedstaaten» (PDF of 2025-12-12) gives «DE neun, nur Ziffern» while stating positional rules where they exist (RO «Ziffernfolge nicht mit Ø beginnend», AT «die erste Stelle muss der Buchstabe „U“ sein»). UStG § 27a covers issuance only. BZSt's eVatR status list says a syntactically wrong requesting DE number «passt nicht in das deutsche Erzeugungsschema» - a scheme exists but is not published; the obsolete XML-RPC code 214 says only that it «beginnt mit 'DE' gefolgt von 9 Ziffern». ELSTER/ERiC developer documentation is behind a login. python-stdnum rejects number[0] == "0" with no cited source; stdnum-js accepts.

**Open question.** A BZSt publication of the Erzeugungsschema, or any BZSt statement that a USt-IdNr. can or cannot begin with 0. COST OF THE ACCEPTANCE (acceptance and rejection): 10,000,000 values (one check digit per 8-digit prefix 0xxxxxxx) - 10% of the 100,000,000 values DE\Vat accepts, one ninth more than python-stdnum admits. Issued-number evidence: tests/Reality/corpora/de-vat-issued.json holds 3 VIES-confirmed values, none beginning 0; no false-positive oracle exists. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#vat-and-online-verification)

## `DE\WIdNr`

### de-widnr-base-control

**UNSOURCED.** A decimal base passes without an arithmetic check.

**Evidence.** WIdV, AO §§139a and 139c and the BZSt FAQ identify the base and its check position.

**Open question.** An authority equation for every §1 assignment route. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-widnr-provenance)

### de-widnr-activity

**UNSOURCED.** Any five decimal discriminator digits pass, including allocations not yet demonstrated.

**Evidence.** AO §139c and the BZSt rollout FAQ describe initial assignment and subsequent phases.

**Open question.** A complete assignment rule covering every represented period and activity. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-widnr-provenance)

## `DE\Wkn`

### de-wkn-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all six-character uppercase ASCII WKN-shaped strings excluding I/O; allocation patterns, availability and assigned status are not checked.

**Evidence.** WM Datenservice https://www.wmdatenservice.com/wp-content/uploads/2022/10/Vergaberegeln_WKN.pdf July 2012 and https://www.wmdatenservice.com/de/wkn-isin/wunsch-wkn/ reviewed 12 November 2026. Primary grammar names WKN and excludes I/O. The PDF places a digit in positions 1-5; the current custom-request conditions concern allocation. Seven public WM examples qualify bounded syntax only; no licensed allocation dataset or live lookup is used.

**Open question.** Competent historical and current issued-WKN evidence defining universal validity beyond allocation/request conditions. COST OF ACCEPTANCE: all 34^6=1544804416 lexical strings pass;270729216 more than the PDF first-five-digit patterns, plus unallocated or unavailable strings within those patterns. Assignment and instrument identity remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/de.md#de-wkn-provenance)

## `DK\Cpr`

### dk-cpr-reject-0000

**CORROBORATED.** The rejection of sequence 0000

**Evidence.** CPR-kontoret's "Personnummeret i CPR-systemet" tabulates every allocation interval against the century digit (0001-0999 plus the round thousands) and its series start at "forst benyttes 0001"/"0002", so 0000 falls in no interval — but the document states NO prohibition; the string 0000 does not occur in it. The rule is derived from an exhaustive table, not published, and python-stdnum imposes none. No public existence oracle exists for a CPR number. Corroborating evidence: CPR-kontoret's allocation table, by derivation from its intervals; no implementation applies the rule (python-stdnum imposes none).

**Open question.** A CPR-kontoret statement that sequence 0000 is not allocated. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#national-civil-number-rules)

## `DK\Passport`

### dk-passport-allocation

**UNSOURCED.** ACCEPTANCE: every nine-digit ASCII decimal string in the explicitly qualified historical ordinary-passport representation, preserving zeros.

**Evidence.** Retsinformation INS21001/1997 chapterB section 4 names Danske rejsepas and nine digits for the 1 March 1997 model. Section 4.5 distinguishes two extra order-card controls; sections 5/6 separate Faroe/Greenland history. PRADO 2021 ordinary model text and Ministry 2021 design publication were reviewed; specimen image returned 403. Microsoft DLP independently corroborates nine digits/no checksum but does not establish current generation applicability. Read 13 November 2026; dk.passport.

**Open question.** Competent complete 2021 ordinary and historical/regional serial and allocation specifications. COST: one billion lexical strings pass, possibly unallocated or outside the proven historical model; unsupported families may be refused. Faker is historical lexical only. No personal existence oracle or real-holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dk.md#dk-passport-provenance)

## `DK\Vat`

### dk-vat-tax-possibility

**UNSOURCED.** The `tax` facet on the momsregistreringsnummer as a per-value possibility, not a fact (Tax is in the maximal set, so a tax scope finds the type, but a value cannot show whether its holder is an entity, whose tax number it is, or a natural person, whose tax number is the CPR number)

**Evidence.** Skatteforvaltningen, Den juridiske vejledning 2026-2 (version 3.17, valid from 31.07.26), A.B.1.2.8.6.6.2.3.3.3: «For en dansk Sælger, der er en Enhed, er skatteregistreringsnummeret det samme som den pågældendes cvr- eller SE-nummer.» and «For en dansk Sælger er momsregistreringsnummeret lig med vedkommendes cvr- eller SE-nummer.» (authority tax=T for an entity). For a natural person, A.B.1.2.8.6.6.2.3.3.2 makes the CPR number the tax registration number, while that person's VAT number, if any, is still the CVR or SE number. No published rule maps a CVR or SE number to its holder class. Cost: a sole proprietor's VAT number is reported tax although its holder's tax number is the CPR; the 14 VIES-confirmed values in tests/Reality/corpora/dk-vat-issued.json and dk-vat-se-numbers-issued.json are all organisations', for which tax is correct, so the over-claim is unmeasured.

**Open question.** A Skatteforvaltningen or Erhvervsstyrelsen publication of a structural rule separating a natural person's CVR or SE number from an entity's. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dk.md#dk-vat-provenance)

### dk-vat-leading-zero

**UNSOURCED.** The acceptance of an eight-digit number with a leading zero (including 00000000) that passes the mod-11 check

**Evidence.** BMF UID construction rules, November 2020 p. 4, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, states a nonzero first digit for Danish VAT. The generator selects that documented subset; this acceptance-side residual and validator behavior remain unchanged pending an issuer text. No obtained Danish issuer text forbids a leading zero, and Erhvervsstyrelsen calls the leading digits an information-free sequential number, so rejecting one would be an invented rule. But Skattestyrelsen's own VAT lookup refuses any value not above 10000000, operationally rather than by published rule, and no observed CVR or SE number starts with 0. Cost: every leading-zero mod-11-valid value (about one in eleven of the 10,000,000 below 10000000, and 00000000) is accepted offline. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown.

**Open question.** A Danish publication saying whether a CVR- or SE-nummer can start with 0. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dk.md#dk-vat-provenance)

### dk-vat-se-checkdigit

**CORROBORATED.** The weighted mod-11 check (weights 2,7,6,5,4,3,2,1) applied to the SE-nummer branch of the Danish VAT number

**Evidence.** BMF UID construction rules, November 2020 p. 4, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly gives the full Danish VAT mod-11 weights 2,7,6,5,4,3,2,1. This official cross-country publication is a documentary witness, not an obtained Skattestyrelsen formation text. Momsbekendtgørelsen § 102 makes the Danish VAT number DK + the CVR- or SE-nummer; Erhvervsstyrelsen's "Modulus 11 kontrol" (now 404, archived) states the check for CVR numbers only. The prior issuer search found no SE check-digit publication: searched the OECD and EU TIN sheets for Denmark, skat.dk and Den juridiske vejledning 2026-2, Danmarks Statistik's SENR variable, momsbekendtgørelsen and its amendments, momsloven, CVR-loven and Skattestyrelsen's XSDs (which type the SE number as an 8-character CVR-number type with no check). Skattestyrelsen's own VAT lookup applies exactly this mod-11 to its "CVR-/SE-nummer" field (validateSENummerFormat), and 12 SE numbers absent from the CVR register are VIES-valid and pass it (corpus dk-vat-se-numbers-issued). Corroborating evidence: Skattestyrelsen's own validateSENummerFormat (the issuer's lookup code, not a publication); the 12 VIES-valid SE numbers absent from the CVR register; python-stdnum dk.cvr (stdnum-js: one lineage), agreeing with 7 of the 9 committed dk-vat fixture verdicts (the other 2 are registered divergences).

**Open question.** A Skattestyrelsen publication of the SE-nummer check digit. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dk.md#dk-vat-provenance)

## `DM\Passport`

### dm-passport-ordinary-series

**CORROBORATED.** Uppercase R and seven ASCII decimal digits.

**Evidence.** PRADO DMA-AO-02001 visual field and independent Danske Bank Dominica receiving template.

**Open question.** The 2006 ordinary book depicts the R family. Complete electronic series remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dm.md#dm-passport-provenance)

## `DO\Cedula`

### do-cedula-control

**UNSOURCED.** An incorrect terminal verifier can pass.

**Evidence.** JCE resolution, specimen, renewal material and DGII personal registration context.

**Open question.** JCE verifier equation and historical exceptions across number series. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-cedula-provenance)

### do-cedula-series

**UNSOURCED.** Unassigned series and sequence values can pass.

**Evidence.** JCE number and renewal guidance describe the stable number across cards.

**Open question.** Dated JCE assignments and safe historical specimens. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-cedula-provenance)

## `DO\Ncf`

### do-ncf-allocation

**UNSOURCED.** Reserved historical series and unassigned B/E sequences can pass.

**Evidence.** DGII historical teaching manual, notice 13-18, current Guide 5 and technical documentation.

**Open question.** Dated class-specific DGII allocations and serial lower bounds. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-ncf-provenance)

## `DO\Passport`

### do-passport-historical-sc-series

**CORROBORATED.** Fixed uppercase SC followed by seven ASCII digits.

**Evidence.** PRADO DOM-AO-01001 and DOM-AO-02001 personalised pages, Dirección General de Pasaportes issuing and renewal material.

**Open question.** Two ordinary Sede Central generations illustrate this family. Other offices, the full ordinary allocation and the electronic series remain open. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-passport-provenance)

## `DO\Rnc`

### do-rnc-control

**UNSOURCED.** All final decimal digits pass. An incorrect control can be accepted.

**Evidence.** DGII names the verification position in its official guidance. The report pre-validation instructions do not establish universal arithmetic.

**Open question.** DGII control equations and documented exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-rnc-provenance)

### do-rnc-series

**UNSOURCED.** Unallocated class or sequence digits can pass the nine-digit profile.

**Evidence.** DGII identifies three classes in current guidance. Historical scope of those assignments remains unresolved.

**Open question.** A complete period-qualified DGII series table. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/do.md#do-rnc-provenance)

## `DZ\Nif`

### dz-nif-control-allocation

**UNSOURCED.** ACCEPTANCE: all decimal positions in the qualified principal and branch widths, including unchecked terminal digits.

**Evidence.** CNRC gives the two widths and eight issuing classes. The 2006 Finance Act names the DGI. The ONS 2011 manual illustrates a principal NIF and a unit return with a separate ordinal. These sources do not provide an exhaustive allocation or checksum equation by class.

**Open question.** DGI coding instructions for principal and branch series, controls and historical applicability. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dz.md#dz-nif-provenance)

## `DZ\Passport`

### dz-passport-biometric-digits

**CORROBORATED.** Nine contiguous ASCII digits for the biometric family. The historical seven- and eight-digit widths are expressly prescribed in the applicable orders.

**Evidence.** Official Journal ordinary passport orders of 1979, 1995 and 2002, biometric application and receiving specification.

**Open question.** The seven- and eight-digit manual series and the nine-digit biometric family have different sources. Exceptional and pre-1979 series can be missed. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/dz.md#dz-passport-provenance)

## `EC\Ci`

### ec-ci-control

**UNSOURCED.** A terminal disagreement with the documented statistical verifier can pass.

**Evidence.** Registro Civil guidance, Constitutional Court 388-16-EP/21 and INEC data-entry manuals with an override.

**Open question.** Issuing authority control equations and exceptions covering domestic, consular and historical numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-ci-provenance)

### ec-ci-series

**UNSOURCED.** Ten-digit strings outside documented contemporary province and consular series can pass.

**Evidence.** Registro Civil Resolution 140 notice including retired provisional series 50 and foreign-resident FAQ.

**Open question.** Complete period-specific allocation evidence for the personal identifier across all issuing paths. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-ci-provenance)

## `EC\Passport`

### ec-passport-historical-decimal

**CORROBORATED.** Ten decimal positions in the labelled visual passport field of the 2003 ordinary model.

**Evidence.** PRADO and the Ecuador passport office in ICAO, Ecuador jurisdiction sheet, Foreign Ministry rollout minutes and Registro Oficial 93 (2025).

**Open question.** The 2003 and 2004 examples cover this format. Other historical forms can be missed. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-passport-provenance)

### ec-passport-electronic-series

**CORROBORATED.** Uppercase A or B and seven decimal positions in the documented later ordinary series.

**Evidence.** PRADO and the Ecuador passport office in ICAO, Ecuador jurisdiction sheet, Foreign Ministry rollout minutes and Registro Oficial 93 (2025).

**Open question.** The 2003 ordinary visual number differs from its MRZ booklet code. Later ordinary A and B series use the document number. Other series and the precise transition remain open. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-passport-provenance)

## `EC\Ruc`

### ec-ruc-province

**UNSOURCED.** Every decimal province prefix is accepted, including combinations without demonstrated allocation.

**Evidence.** SRI identifies what the first digits represent in Decree 2167 and the jurisdiction sheet.

**Open question.** A period-aware SRI prefix allocation and exception record. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-ruc-provenance)

### ec-ruc-class-control

**UNSOURCED.** No local third-position classification or verifier is enforced across taxpayer classes. Unissued numbers and mistyped civil-number bodies can pass.

**Evidence.** Decree 2167 art. 3 distinguishes civil-number and assigned registrations. SRI warns against universal checks and its 2021 correspondence describes the extended sequence.

**Open question.** An SRI rule for selecting a class without external holder data and applying its arithmetic without excluding historical assignments. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ec.md#ec-ruc-provenance)

## `EE\Isikukood`

### ee-isikukood-checkdigit

**CORROBORATED.** two-pass mod-11 check-digit weights [1..9,1] then [3..9,1,2,3]

**Evidence.** The current Isikukoodide moodustamise ja andmise kord, Siseministri 03.01.2019 nr 1, consolidation RT I 19.11.2025, 3 effective 02.12.2025, https://www.riigiteataja.ee/akt/119112025003, states the structure in section 4 and delegates control compliance to EVS 585 in sections 2(1) and 4(6), without an edition year. Earlier cited akt 106032012004 is a 2012 consolidation of the 2005 regulation repealed on 01.01.2018; 110032022041 is a superseded 2022 consolidation. DG TAXUD FS-TIN v7.00 Table 14 publishes both weight passes and second-remainder-10 to zero. The jurisdiction OECD sheet identifies the individual TIN as isikukood, so source identity is bridged; the Commission validation specification remains CORROBORATED rather than competent national formation. Its serial 001–710 interval has unverified issuer/historical applicability and is not enforced. EVS 585:2007 is the current catalogue edition, with predecessor EV ST 585:1990; the full serial/control clauses remain unread and no clause numbers are claimed. Corroborating evidence: official FS-TIN; PRIA requirements explicitly citing Wikipedia; python-stdnum ee.ik and stdnum-js as one lineage. Lithuanian rules do not independently source Estonia. Authorized EVS/library reading points are listed at https://www.evs.ee/et/standardite-lugemispunktid. No personal existence query was made.

**Open question.** Authorized EVS 585:2007 serial/control clauses or competent Population Register/Ministry/SMIT confirmation, including historical applicability, both weight passes, double-ten fallback and the meaning of 001–710 versus the accepted 000–999 serials. Officially published consuming arithmetic does not itself close this formation requirement. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ee.md#ee-isikukood-provenance)

## `EE\Passport`

### ee-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: fixed KG plus every seven-digit ASCII decimal body in the explicitly bounded March 2026 ordinary citizen subset.

**Evidence.** PPA 20 February 2026 bilingual communication, reference 15.1-1/2-1, read through an independently operated public-register mirror. Both languages distinguish citizen KG from seafarer MG. Original register returned a robot check; no original-byte or signature verification. Current Riigi Teataja annex names the ordinary citizen number field but has no populated serial. Earlier PRADO generations and issuer specimen-guide availability checked 13 November 2026; complete historical prefixes were not qualified. ee.passport.

**Open question.** Competent complete current and historical ordinary numbering/allocation specifications and verified original communication. COST: 10 million KG lexical strings pass, including possibly unallocated bodies; earlier valid citizen families can be refused by this declared subset. Faker is lexical only. No personal issued-population oracle or holder corpus is used; rejecting-rule reality and archive-provenance risks remain open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ee.md#ee-passport-provenance)

## `EE\Registrikood`

### ee-registrikood-formation-unchecked

**UNSOURCED.** ACCEPTANCE: every eight-digit ASCII code without ordinary checksum, leading-digit allocation or issuing-context classification.

**Evidence.** RIK registryCode REST field, jurisdiction-supplied Estonia TIN sheet, Commercial Register Act section 22, court registry procedure section 72, RIK technical/glossary publications and tax-register section 59 reviewed 12 November 2026. Ordinary RIK checksum and historical prefix/control scope were not established. Section 59 concerns a separate tax register, not the ordinary commercial code.

**Open question.** COST OF ACCEPTANCE: 100000000 lexical strings, including checksum-inconsistent and unknown-prefix strings. Complete ordinary valid population is unqualified; no numeric overlap identifies the issuing context. Obtain competent RIK formation and historical exceptions before rejecting or generating. Validator-only; see ee.registrikood. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ee.md#ee-registrikood-provenance)

## `EE\Vat`

### ee-vat-no-prefix-rule

**UNSOURCED.** ACCEPTANCE: a 7-3-1-valid KMKR number that does not begin with 10 is accepted, including 000000000 (e.g. 200998873)

**Evidence.** Maksukohustuslaste registri põhimäärus § 59(3) (RT I, 29.10.2026, 13; in force from 01.11.2026) gives «EE + unikaalne kood registris + kontrolljärk», the code «pikkusega kaheksa sümbolit» and the check «meetodiga 7-3-1» with no leading digits, while § 59 fixes leading characters where it wants them («6 + unikaalne kood registris + kontrolljärk», «A + …»); no provision says how the unique code is formed. EMTA's VAT-number-validation page gives no format; Käibemaksuseadus § 20 gives procedure only; BZSt gives «neun, nur Ziffern». Neither python-stdnum nor stdnum-js applies a prefix; ^10\d{7}$ is the braemoor JS lineage.

**Open question.** An EMTA or regulation statement of how the eight-symbol unique code is allocated. COST OF THE ACCEPTANCE (acceptance and rejection): 99,000,000 of the 100,000,000 values EE\Vat accepts do not begin with 10 (100 times the observed range), 000000000 among them. Issued-number evidence: tests/Reality/corpora/ee-vat-issued.json holds 3 values, all beginning 10. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ee.md#ee-vat-provenance)

## `EG\NationalId`

### eg-national-id-scope

**UNSOURCED.** The century mapping, calendar order, historical governorate assignments and final verifier remain unchecked.

**Evidence.** Interior Decree 1121/1995 article 3 names the components and the Egyptian Tax Authority specifies the fourteen-digit field for Egyptians.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in eg.national_id. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eg.md#eg-national-id-provenance)

## `EG\Passport`

### eg-passport-ordinary-series

**CORROBORATED.** One uppercase ASCII letter and eight decimal digits.

**Evidence.** Egyptian Pool for Travel Insurance passport-field instructions and Ministry of Interior outlet notice, Egyptian Cabinet programme, PRADO EGY-AO-01001 and Canadian IRB technical descriptions.

**Open question.** The ordinary machine-readable passport and receiving service support this lexical family. The complete list of issued initials, controls and other editions remains open. Unallocated spellings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eg.md#eg-passport-qualification)

## `EG\Tn`

### eg-tn-control

**UNSOURCED.** Any terminal digit and any registration series can pass the nine-digit envelope.

**Evidence.** ETA e-commerce SDK, eReceipt v1.2, VAT registration regulations, 2005 income-tax regulations and Gazette 386/2023.

**Open question.** ETA formation and verifier rules, with applicability to historical tax registration classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eg.md#eg-tn-provenance)

## `ES\Cae`

### es-cae-allocation

**UNSOURCED.** A well-shaped terminal letter can be incorrect. Office and activity allocations and the current serial repertoire are unchecked. Some electricity CIEs and SEED operator numbers share this shape.

**Evidence.** Spanish Excise Regulations, article 41, original and consolidated versions; Royal Decree 87/2005, third transitional provision; Orders EHA/3948/2006 and HFP/626/2023.

**Open question.** A competent control-letter equation and period-specific serial and office allocations with issuer examples. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-cae-provenance)

## `ES\Ccc`

### es-ccc-assignment

**UNSOURCED.** Inactive and unallocated institution, branch and account combinations can pass both CCC controls.

**Evidence.** Banco de España Circular 11/1990, ECBS TR201 and Cuaderno 34-11 define the domestic structure across the documented periods.

**Open question.** A complete applicable period-aware allocation instrument or a designated testing domain. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-ccc-provenance)

## `ES\Cups`

### es-cups-scope

**UNSOURCED.** A universal gas control equation and a designated generation domain for supply points remain unqualified.

**Evidence.** CNMC publishes a cross-sector description. P.O. 10.8 specifies electricity controls.

**Open question.** A competent gas specification defining any common control and extension rules. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-cups-provenance)

## `ES\Nss`

### es-nss-control-allocation

**UNSOURCED.** All two-digit office, eight-digit serial and two-digit control values pass the common NSS/NAF envelope.

**Evidence.** TGSS RED, SLD, MCVL and the BOE formatting and specimen documents distinguish province, serial and control.

**Open question.** A cross-period TGSS coefficient and padding specification, office history and vintage-specific issuance rules. Mistyped controls and unassigned prefixes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-nss-provenance)

## `ES\Passport`

### es-passport-historical-serial

**CORROBORATED.** ACCEPTANCE: historical one/two-letter booklet serials followed by six decimal digits, separately from the sourced June 2009 three-letter form.

**Evidence.** AEPD E/06004/2014 p4 reproduces Police responses dated 31 October/4 December 2014 naming the booklet number and six digits preceded by one, two or three letters according to issuance date. Actual PDF read 13 November 2026. RD896/2003 art 10 distinguishes booklet serial from DNI; the repealed 1988 passport-number field used DNI and is outside this contract.

**Open question.** Direct historical issuer serial specifications and applicable periods/classes. COST: 702 million shorter lexical strings are accepted without date or allocation assurance; complete older DNI-equivalent passport representations remain outside scope. Personal issued-population reality testing is unavailable. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-passport-provenance)

### es-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: one to three uppercase ASCII letters and six decimal digits, without guessed alphabet, zero, class or allocation exclusions.

**Evidence.** PRADO ESP-AO-04001 explicitly documents AAANNNNNN from June 2009. Current Police description independently identifies model 3.0 issued since 2015; PRADO05001 identifies that ordinary model but obtained text supplies no serial grammar and images were inaccessible. DICIREG indexed excerpts were not retrievable and do not close the current-model gap. AEPD historical Police explanation was read directly. Read 13 November 2026.

**Open question.** Competent complete current 2015 and historical serial alphabets, allocation and document-class rules. COST: 18,278,000,000 lexical strings pass, potentially including unallocated or class-overlapping shapes; unsupported history/classes can be excluded. Faker samples only the documented three-letter ordinary shape. No personal existence oracle or holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-passport-provenance)

## `ES\ReferenciaCatastral`

### es-referencia-catastral-scope

**UNSOURCED.** DGC retains references outside ordinary class templates. A cross-period control equation and designated generation series remain unqualified.

**Evidence.** DGC exchange schema, Circular 07.04/06 and the 2008 amendment distinguish the fields and retained references.

**Open question.** A DGC equation and historical applicability rules for complete property references. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-referencia-catastral-provenance)

## `ES\Vat`

### es-vat-cif-control

**UNSOURCED.** CIF control arithmetic (the Luhn-variant over the middle 7 digits, accepted as either a digit or its letter form) and the letter-vs-digit-by-org-type rule

**Evidence.** Decreto 2423/1975 (Art. 3; repealed since 01/01/2008 by RD 1065/2007, disposición derogatoria única, apartado 1.a), RD 1065/2007 (Art. 22) and Orden EHA/451/2008 (Arts. 2–5) each state only that "un carácter de control" exists — and source the org-type *letter set* — but none publishes the control computation, nor which org-types take a letter vs a digit control. That rule circulates only in community tools with no located authority citation.

**Open question.** An AEAT publication of the CIF control-character algorithm and the org-type letter-vs-digit rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-nif-provenance)

### es-vat-klm-control

**CORROBORATED.** K/L/M special-NIF control (mod-23 "TRWAGMYFPDXBNJZSQVHLCKE" over the middle 7 digits)

**Evidence.** RD 1065/2007 art. 19.2 (K and L) and art. 20.2 (M) specify the letter-bearing «siete caracteres alfanumericos» field; the Ministerio del Interior control-digit page scopes its mod-23 algorithm explicitly to DNI ("residentes mayores de edad") and NIE, never K/L/M (they appear nowhere on it). The port reuses the DNI mod-23 over the middle 7 digits — a de-facto convention, since currently-issued K/L/M happen to use digits in the middle. Corroborating evidence: python-stdnum es.nif (stdnum-js: one lineage), agreeing with all 17 committed es-vat fixture verdicts; no published K/L/M specimen, and the 3 VIES-confirmed ES numbers in the reality corpus are CIFs.

**Open question.** An AEAT / Ministerio del Interior publication of the K/L/M control-character algorithm. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/es.md#es-nif-provenance)

## `ET\Fin`

### et-fin-allocation

**UNSOURCED.** All compact twelve-digit values pass, without applying a platform-default Verhoeff or a restricted number pattern.

**Evidence.** The National ID Program names the 12-digit FIN. Proclamation 1284/2023 art. 11 describes confidential issuance. MOSIP supports configurable UIN rules.

**Open question.** Deployment-specific controls and their applicability to each issue period. Unallocated values and errors can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/et.md#et-fin-provenance)

## `EU\Banknote`

### eu-banknote-allocation

**UNSOURCED.** No universal control equation was qualified for either series. Serial structure cannot establish authenticity.

**Evidence.** ECB banknote design and country/printer codes; Banque centrale du Luxembourg banknote training.

**Open question.** A series-specific issuer control specification and its applicable exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-banknote-provenance)

## `EU\EcNumber`

### eu-ecnumber-elincs-remainder-ten

**CORROBORATED.** A historical ELINCS control may be 1 when the weighted remainder is ten. This exception is confined to the ELINCS range.

**Evidence.** European Chemicals Agency, About EC and list numbers https://echa.europa.eu/en/about-ec-and-list-numbers

**Open question.** Issuer specification defining all exceptions to the historical ELINCS control. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-ecnumber-provenance)

### eu-ecnumber-allocation

**UNSOURCED.** Historical ELINCS entries use final 1 for weighted remainder 10. An unallocated reference in that shape can pass. Two conflicting EINECS citations in classification legislation leave a residual risk outside the issuer's published calculation.

**Evidence.** European Chemicals Agency, About EC and list numbers https://echa.europa.eu/en/about-ec-and-list-numbers

**Open question.** Competent historical and current allocation evidence and an independent qualification of the outstanding rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-ecnumber-provenance)

## `EU\Eori`

### eu-eori-character-envelope

**CORROBORATED.** ACCEPTANCE: EU national bodies retain printable ASCII 21..7E, including punctuation, rather than inventing a universal narrower formation alphabet.

**Evidence.** Irish Revenue AISV2 including CCI Business Rules and Conditions v3.09, 21 October 2026, https://www.revenue.ie/en/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf, R0928 p67 explicitly gives EORI/TCUIN pattern [A-Z]{2}[\x21-\x7E]{1,15}. HMRC NCTS phase 6 R0850 gives the same range. Commission DDCOM20.4.0-v1.00, 6 April 2022, V.8 p151 corroborates it for trader identification. Finnish Customs 3 July 2023 and 24 August 2023 government releases name EORI and illustrate FI1234567-8, directly disproving a letters/digits-only body. The Commission prose describes an alphanumeric national identifier; the combined EORI/TCUIN transport field is not a complete EORI-only national alphabet. EOS-DDNA25.00 referenced by DDCOM was not acquired; no nonpublication claim or exhaustive issued-symbol repertoire is asserted.

**Open question.** Qualify a complete current EORI-only formation specification or national branches with lawful issued witnesses before rejecting punctuation. COST OF ACCEPTANCE: EU27 each admit the sum of 94^k bodies,k1..15, rather than 62^k letters/digits-only bodies. The extra 32 printable symbols per position can be false positives against national formation. ASCII/nonspace bounds are corroborated by named EORI trader fields; universal national applicability remains an open risk for issued numbers. UK bodies remain decimal, and Faker remains GB/XI 12 only. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-eori-provenance)

### eu-eori-national-formation-unchecked

**UNSOURCED.** ACCEPTANCE: EU27 prefix plus 1..15 opaque ASCII graphic characters without complete national formation, national case identity, allocation or registration checks.

**Evidence.** Read 11 November 2026: Commission EORI page and May 2024 Guidance AnnexI; Implementing Regulation 2015/2447 consolidated 01 July 2026 Article 7/Annex 12-01 TitleII; 2024/250 Article 2(3) postpones its replacement annex until 01 March 2027. Romanian Order 1760/2023 technical norms Article 12 names CUI/CIF/VAT/CNP, third-country and TIR forms; Article 17 separately names information-system numbers with overlapping syntax. The Commission national-implementation compilation is dated 2022 and predates those Romanian rules. HMRC current introduction/checker/BOD4 and French customs formation guidance were also inspected. None is a complete current 27-country formation or issued-population qualification; no claim that national rules are unpublished is made.

**Open question.** Separately qualify each national formation branch and lawful issued specimens before adding rejecting rules. COST OF ACCEPTANCE: every 1..15-character case-preserved94-symbol graphic body in each of 27 EU issuing domains is locally admitted, including bodies failing national fiscal controls and some non-EORI information-system numbers. Registration, holder identity and customs eligibility remain unknown. Lowercase body acceptance is envelope-only, not a case-equivalence claim. Published illustrations are bounded examples of issued numbers; no exhaustive absence of false negatives is asserted. Faker covers GB/XI 12 digits only, can collide with real assignments and guarantees no issuance, nonassignment, reservation or uniqueness. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-eori-provenance)

### eu-eori-uk-width-interval

**CORROBORATED.** ACCEPTANCE: GB/XI 12..15 decimal digits rather than rejecting 13/14 from one service's narrower 12 or 15 hint.

**Evidence.** HMRC EORI Introduction, published 24 January 2025/updated 10 September 2025, says GB 12 and XI the same digits; live https://www.tax.service.gov.uk/check-eori-number says GB 12 or 15. Current https://www.gov.uk/government/publications/import-and-export-end-use-bill-of-discharge-bod4 (published 10 May 2016/updated 20 January 2021) explicitly describes EORI as 2 letters followed by 12 to 15 numbers. TSS January 2026 ENS User Guide repeats 12-15. These scopes/dates do not establish exhaustive allocation widths. XI 15 is inferred from HMRC's same-digits relationship, not an independently observed issued value.

**Open question.** An exhaustive current HMRC formation specification and published nonpersonal specimens for exceptional widths. COST OF ACCEPTANCE: two domains each admit 10^12+10^13+10^14+10^15 numerical bodies, versus only 12 or 15 under the narrower checker hint. The extra 13/14 widths can be false positives; no issued 13/14 or XI 15 population is claimed. No VAT checksum or branch-suffix rule is inferred. Historical HA/GD references lack a qualified complete grammar and are outside this explicitly modeled prefix set; see eu.eori. Only ordinary 12-digit representations are generated. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-eori-provenance)

## `EU\Excise`

### eu-excise-national-formation

**UNSOURCED.** All eleven national alphanumerics pass within the supported excise jurisdiction envelope.

**Evidence.** Implementing Regulation 612/2013 Annex II, Regulation 2020/1811, the EMCS country codes, HMRC and French and Danish customs documentation.

**Open question.** Period-specific national rules, controls and registration roles. A warehouse reference, mistyped body or unallocated operator can pass, and pre-harmonisation forms can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-excise-provenance)

## `EU\Oss`

### eu-oss-allocation

**UNSOURCED.** Member States assign serials. The legislation names a terminal check digit without specifying a common verification equation. Local validation does not determine registration, role authorisation or current VAT status.

**Evidence.** European Commission, Implementing Regulation 2020/194 Annex I box 1 https://www.legislation.gov.uk/eur/2020/194/data.xht

**Open question.** Competent historical and current allocation evidence and an independent qualification of the outstanding rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-oss-provenance)

## `FI\AssociationId`

### fi-associationid-historical-width

**CORROBORATED.** The historical width is corroborated by PRH material. The register switched to the Business ID on 18 September 2019.

**Evidence.** PRH association register, 2017 list, Finnish association-register regulation and Helsinki registration instructions.

**Open question.** A complete pre-transition serial width and presentation specification or issued counterexample. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fi.md#fi-associationid-provenance)

## `FI\Passport`

### fi-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: every uppercase ASCII A-Z pair plus seven decimal digits in the Police-qualified current passport representation.

**Evidence.** Finnish Police passport/using-your-passport and Finnish-language guidance explicitly describe all current passport numbers as two letters followed by seven numbers. PRADO07001 dates the ordinary 2023 model; separate temporary/emergency/diplomatic/service entries and older 1997/2017 models were reviewed. No exhaustive allocated alphabet, historical serial grammar or national control was established. Read 13 November 2026.

**Open question.** Competent exhaustive serial alphabets, allocations and historical/class rules. COST: 6.76 billion lexical strings pass, including unknown unallocated series and zeros. Faker is lexical only. No personal existence oracle, real-holder corpus or readable serial specimen was qualified; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fi.md#fi-passport-provenance)

## `FI\Veronumero`

### fi-veronumero-allocation

**UNSOURCED.** The twelve digits cannot establish a personal allocation, existence of a current registration, industry or employment.

**Evidence.** Finnish Tax Administration, Individual tax numbers §2.1, https://www.vero.fi/en/detailed-guidance/guidance/48791/individual-tax-numbers-and-the-public-tax-number-register2/

**Open question.** Competent historical and current allocation evidence and an independent qualification of the outstanding rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fi.md#fi-veronumero-provenance)

## `FI\Ytunnus`

### fi-ytunnus-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every fixed-width Business ID satisfying the sourced MOD11 equation, including 00000000, without allocation filtering.

**Evidence.** Finlex 288/2001 current section 3, Vero VH/6207/00.01.00/2022 v2.0 section 1.1 dated 1 January 2023, PRH Business ID page updated 12 May 2023 and YTJ Business ID/search instructions read 12 November 2026. These name Business ID formation/control; no additional universal allocation predicate was established. fi.ytunnus distinguishes fixed-width input from historical unpadded serial presentations.

**Open question.** Competent allocation evidence before narrowing the structural domain. COST OF ACCEPTANCE: 9090909 body/control combinations satisfy the equation; accepting 00000000 adds one string against a zero-only ban. Issuance, availability and registration are unverified. One issuer-self specimen qualifies bounded leading-zero reality evidence, not the full population. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fi.md#fi-ytunnus-provenance)

## `FJ\Passport`

### fj-passport-decimal-widths

**CORROBORATED.** Six or seven contiguous ASCII digits, including leading zeros.

**Evidence.** Australian Department of Home Affairs visa illustration, Danske Bank Fiji Passport Number page 4 and Immigration Department rollout.

**Open question.** Edition-specific issuer formation and actual allocation. Unallocated strings pass. Other historical or new widths can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fj.md#fj-passport-provenance)

## `FJ\Tin`

### fj-tin-scope

**UNSOURCED.** An exhaustive prefix restriction on nine-digit registrations is unqualified. No terminal arithmetic was identified for either generation.

**Evidence.** FRCS 2025 TIN registration brochure, 2015 FRCA grouping example, 2023 VAT Facts specimen and TPOS company filing guide.

**Open question.** FRCS allocation instructions reconciling the nine-digit 29-prefix illustration with the old prefix table, and control rules for each generation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fj.md#fj-tin-provenance)

## `FO\Vn`

### fo-vn-allocation-control

**UNSOURCED.** A six-digit V-number can be unallocated. The digits do not establish a registered holder or VAT status.

**Evidence.** TAKS business, special registration and customs instructions, Treasury invoicing rules and the Faroese jurisdiction TIN sheet.

**Open question.** An all-period TAKS allocation and control specification, including special V-numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fo.md#fo-vn-provenance)

## `FR\Passport`

### fr-passport-modern-alphabet

**UNSOURCED.** ACCEPTANCE: two decimal digits, any uppercase ASCII A-Z pair and five decimal digits, without applying the historical ANSSI nine-letter exclusions to modern representations.

**Evidence.** France Titres-ANTS response 31 October 2023 explicitly names the old passport number and gives two digits/two letters/five digits. ANSSI NOTE09 dated 24 October 2008 describes historical exclusions; Microsoft repeats the broader positional pattern for DLP, not issuing law. Read 13 November 2026. No competent universal modern reduced alphabet or batch-year/serial-allocation rule was established.

**Open question.** Competent modern alphabet/allocation specification with class and generation scope. COST: 6.76 billion strings pass,3.87 billion more than the historical 17-letter pair envelope. Faker restricts its sampling to that historical subset,2.89 billion lexical strings, without modern-allocation or nonassignment guarantees. Personal reality testing remains unavailable/unused and an open false-negative risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-passport-provenance)

## `FR\Siret`

### fr-siret-laposte-undated-control

**CORROBORATED.** Undated La Poste SIRET control: ordinary full-number Luhn or, only under SIREN 356000000, simple digit sum divisible by five

**Evidence.** INSEE Sirene newsletter no.16, November 2013 p. 2, original https://www.sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf, actual issuer PDF read via https://web.archive.org/web/20230128092015id_/http://sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf: explicitly sources the non-head-office La Poste prefix and modulo-5 rule for its period. Current INSEE-owned experimental validinsee documentation https://inseefrlab.github.io/validinsee/ applies the alternate test after ordinary Luhn fails; current fixed INSEE/government records confirm head office 35600000000048 and non-Luhn establishment 35600000000051. No dated universal historical/current allocation instrument was acquired. Residual concerns undated applicability/union, not the sourced historical equation. The union accepts 28000 suffixes rather than the 20001 modulo-5-plus-known-head-office strings, adding 7999 ordinary-Luhn strings without asserting them issued.

**Open question.** An applicable competent INSEE formation/allocation statement specifying the current and historical La Poste control domains, effective periods and head-office treatment. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-siret-provenance)

## `FR\Vat`

### fr-vat-alphanumeric-key

**UNSOURCED.** The French VAT parser expects a national value with a two-character key (A–Z or 0–9) followed by nine digits. If the key contains a letter, the parser skips key verification. It requires Luhn on the body unless the body starts with `000`. In that case it checks structure alone. For a two-digit key, the parser always verifies the [mod 97 calculation](#fr-vat-numeric-key) (**CORROBORATED**), even on a body starting with `000`. It does not require Luhn on that branch.

**Evidence.** BOFiP BOI-TVA-DECLA-20-20-20-20 calls the key a "clé informatique alpha-numérique" and publishes no computation; searching it and BOI-TVA-DECLA-20-10-20 for modulo/Luhn/algorithme/calcul de la clé returns nothing. The two BOFiP documents even CONTRADICT each other on the key's character set — the 2022 identification doctrine and service-public.fr both say "2 chiffres", which reality falsifies: 120,247 of the 4,822,707 rows in DGFiP's active population have a letter in the key. DGFiP's own dataset notice states that computing the VAT number "ne correspondait pas au numéro TVA effectivement fourni à l'entreprise". An incorrect key containing a letter can pass. Neither I nor O occurred in either position in that population, but the parser allows both because the review found no authority excluding them. Requiring Luhn for bodies outside the `000` prefix when the key contains a letter could reject a valid number. All 120,247 bodies in the sample with a letter in the key passed Luhn. This observation does not establish a universal requirement.

**Open question.** A competent DGFiP publication of the alphanumeric key equation, alphabet and historical/Monaco scope, including whether SIREN Luhn is a necessary condition on every retained alpha VAT branch. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-vat-key-width-and-siren-luhn)

### fr-vat-numeric-key

**CORROBORATED.** The numeric-key formula: when both key characters are digits, the key must equal (12 + 3 × (SIREN mod 97)) mod 97, the same as (SIREN·100 + 12) mod 97, else InvalidChecksum

**Evidence.** The numerical relation is CORROBORATED, not an obtained DGFiP/SIE formation specification. DGFiP identification guidance and BOFiP establish the VAT key/SIREN layout. BOFiP BOI-TVA-DECLA-20-10-20 version 16.02.2022, I.B section 120, https://bofip.impots.gouv.fr/bofip/1149-PGP.html/identifiant=BOI-TVA-DECLA-20-10-20-20220216, prints the model FR+31+734820078. The implemented equation gives 28 and rejects the literal model; its SIREN also fails Luhn. Treating the model as layout-only is an inference, not an explicit fictional/checksum-valid declaration; no source typo or issued-number false rejection is established. The prior 25.10.2026 search record covered BOFiP, e-invoice v3.1, customs and public guidance without obtaining the equation. The later inspected EDI-TVA volumes and e-invoice v3.2 material likewise supplied no VAT-key rule in the relevant sections; near-matches concern IBAN, RSA or GTIN. FS-TIN covers the distinct French personal TIN and cites R02, VIES-VAT Validation Routines v18.0 of 15.05.2017, whose actual contents remain unavailable. Corroborating evidence: python-stdnum/stdnum-js as one dependent lineage; the inherited DGFiP 25.10.2026 export, all 4,727,540 numeric-key rows among 4,847,680 total satisfying the relation. That finite issuer population was not freshly rerun for this documentation correction and does not prove a universal formation/rejection rule.

**Open question.** A competent DGFiP/SIE numeric VAT-key rule with effective periods/exceptions and clarification of the BOFiP model disagreement, or an identifiable deployed issuing implementation. A publicly releasable R02 is a concrete acquisition lead, not an obtained rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-tva-provenance)

### fr-vat-siren-luhn-removed

**UNSOURCED.** The removal of SIREN Luhn as a necessary condition on the numeric-key branch

**Evidence.** INSEE states the Luhn rule for SIREN/NIC/SIRET without specifying exceptions. On 21 July 2026, DGFiP listed 61050377419 as active and VIES confirmed its registration. Its mod 97 key is correct, yet the nine-digit VAT body 050377419 fails Luhn. Those VAT observations do not establish INSEE issuance of the body as a SIREN. The DGFiP material reviewed did not distinguish that issued VAT body from a malformed one. The numeric branch relies on mod 97 alone. A transcription error that preserves this relation can pass even if Luhn would have detected it. The estimate of one in 97 assumes a uniformly distributed remainder for a fixed key. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown.

**Open question.** A DGFiP statement of which issued VAT bodies need not satisfy SIREN Luhn, and INSEE evidence of whether those bodies are issued SIRENs. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-vat-key-width-and-siren-luhn)

### fr-vat-monaco-000

**UNSOURCED.** When a French VAT key contains a letter and the body starts with `000`, the parser checks structure alone. The national value must have a two-character key (A–Z or 0–9) followed by nine digits. For all other bodies with a letter in the key, the parser checks the body with Luhn. In both cases it skips key verification. For a two-digit key, the parser always verifies the [mod 97 calculation](#fr-vat-numeric-key) (**CORROBORATED**), even on a body starting with `000`. It does not require Luhn on that branch.

**Evidence.** The earlier search of insee.fr (SIRENE), ec.europa.eu/taxation_customs and DGFiP found no primary source for this exception. The VIES observations cited in python-stdnum issue #46 and commit c957318 come from one source. Skipping Luhn can admit extra values. The [note on the 21 July 2026 export](https://github.com/php-stdnum/php-stdnum/blob/main/tests/Reality/corpora/fr-vat-issued.json#L12) reports 8,486 rows with a nine-digit body starting with `000`. The prefix alone cannot identify the issuing jurisdiction, establish a connection to Monaco or prove assignment of the body as a SIREN.

**Open question.** What rules do DGFiP and INSEE publish for VAT bodies starting with `000` and their relationship to SIREN allocation? [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/fr.md#fr-tva-provenance)

## `GB\CompanyNumber`

### gb-company-number-structural-domain

**UNSOURCED.** ACCEPTANCE: eight digits, any two ASCII letters plus six ASCII alphanumeric positions, or historical R plus seven digits. Prefix and suffix combinations are structural possibilities, not a complete allocation or legal-form catalogue.

**Evidence.** Bounded check 2026-11-08: Companies Act 2006 s1066, https://www.legislation.gov.uk/ukpga/2006/46/section/1066; Companies House lookup https://find-and-update.company-information.service.gov.uk/company-lookup/search; HMRC COM40011 https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com40011 and COM100 https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com100; HMRC XBRL entity-identifier guidance updated 19 April 2017; Companies House NILLP WebFiling help and developer-forum suffix/missing-prefix discussions. The registrar field establishes eight-character canonical spelling and numeric padding; COTAX explicitly describes alphanumeric suffixes but includes other issuing registers. Its historical first-zero/prefix table is not used as a current rejection whitelist. Corroborating evidence: HMRC is a consumer, not the registrar; fixed Companies House corporate records separately corroborate numeric, prefixed, one-letter R and suffix-bearing representations. Forum community observations are discovery leads, not an exhaustive issuer rule. No third-party implementation is a source.

**Open question.** A complete versioned Companies House formation specification with alphabet, prefix/suffix and historical exceptions. COST OF ACCEPTANCE: arbitrary two-letter/alphanumeric tuples, all-zero numeric text and unassigned combinations pass; lexical collisions with another register cannot be distinguished. Format validation checks representation only. It proves no assignment, existence, active status, legal form, eligibility, tax/VAT registration or universal historical coverage. Narrowing this domain needs primary evidence and issued-number testing. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-company-number-provenance)

## `GB\Nhs`

### gb-nhs-history-allocation

**UNSOURCED.** Ten-digit values passing the NHS control are accepted without an allocation check.

**Evidence.** ISB 0149, NHS England format and synthetic data guidance, NHS Wales Data Dictionary and the NHS Number standard distinguish the modern and earlier numbers.

**Open question.** A qualified allocation history. Placeholders and numbers for other health systems can pass. Historical alphanumeric records are outside this profile. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-nhs-provenance)

## `GB\Passport`

### gb-passport-allocation

**UNSOURCED.** ACCEPTANCE: every nine-digit string in the documented passport-book family, without allocation, prefix or national checksum restrictions.

**Evidence.** HM Passport Office Basic passport checks, updated 28 January 2026, and Types of British passports/historic guidance, read 13 November 2026. Their Numbering sections identify the printed nine-digit passport number and distinguish separate perforated/laminate security markings. The obtained guidance does not publish an allocation space or national control equation; no assertion that the issuer has no internal controls is made. Old Blue seven-character NHS data definitions do not establish an issuance grammar.

**Open question.** A competent HMPO allocation/control specification with historical scope. COST: all 1,000,000,000 digit strings, including all zeros, can pass structurally and be generated; no assignment, authenticity, status or holder inference. Personal issued-population reality testing remains unavailable/unused and an open risk. Unqualified historical families remain outside this type. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-passport-provenance)

## `GB\Postcode`

### gb-postcode-fourth-position

**CORROBORATED.** Optional district letter in the AANA outward family.

**Evidence.** Royal Mail technical guide, UK postcode rules, official examples and ONS postcode directories.

**Open question.** An issuer list covering all fourth-position district letters and historical changes would close the possible false-negative risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-postcode-provenance)

### gb-postcode-retired-london-districts

**CORROBORATED.** Retired W1 districts M, N, R and Y with a geographical inward code.

**Evidence.** ONS terminated postcode records and Royal Mail inward-code grammar.

**Open question.** The parser preserves attested district families without determining termination or current deliverability. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-postcode-provenance)

## `GB\Upn`

### gb-upn-denominators

**UNSOURCED.** No universal all-period local authority or establishment allocation list is enforced. Unassigned combinations can pass the DfE check.

**Evidence.** DfE national UPN formula, 2026 KS2 and EYFSP collection rules, looked-after-children return and Welsh guidance.

**Open question.** Competent historical and exceptional assignment ranges across the UK UPN issuing contexts. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-upn-provenance)

## `GB\Vat`

### gb-vat-historical-domains

**UNSOURCED.** ACCEPTANCE: either official historical MOD97/MOD9755 congruence across the nonzero numeric domain, without applying November 2020 algorithm-specific allocation exclusions as universal current bans.

**Evidence.** Austrian BMF November 2020 VAT construction publication, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, actual GB tables printed 8-9 and bilateral-publication introduction; HMRC VATREG03700, EM3058, VATAFRS2500, VATREG12450 and VAT Notice 700/2. BMF gives the exact weights, decimal final pair, alternative 55 and dated allocation restrictions. Current HMRC names nine-digit VAT/last-two formula and separates format from registration, but inspected current pages do not establish universal continuation of every historical allocation exclusion. VATAFRS2500 concerns separate non-VAT certificates and is not VAT issuance evidence. No third-party implementation supplies a rule.

**Open question.** Competent versioned HMRC formation and allocation continuity/exceptions for all supported periods, tested against issued corporate observations before any narrower rejection. COST OF ACCEPTANCE: historically excluded but congruent, unallocated and non-VAT-purpose numeric series may pass; two or sometimes three two-digit controls per 100 satisfy either equation. Current format and bounded issued evidence do not prove complete historical coverage, issuance, current registration or holder identity. Faker stays in 2000000..8999999 outside the historical MOD97 exclusions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gb.md#gb-vat-provenance)

## `GD\Passport`

### gd-passport-ordinary-series

**CORROBORATED.** Uppercase G followed by seven ASCII digits.

**Evidence.** PRADO GRD-AO-01001 depicts the named visual field. The independent Danske Bank passport template confirms the seven-digit suffix.

**Open question.** The ordinary book introduced in March 2001 depicts the G series. Later CARICOM and electronic editions remain outside the qualified scope. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gd.md#gd-passport-provenance)

## `GD\Tin`

### gd-tin-scope

**UNSOURCED.** No width, prefix or control rule was established for the replacement G-TAX taxpayer number.

**Evidence.** Grenada jurisdiction submission §II, 2024 Ministry of Finance migration notice, IRD G-TAX FAQ 8 and government onboarding brochure.

**Open question.** An IRD formation specification or issuer training material defining the replacement TIN field and applicable migration cohorts. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gd.md#gd-tin-provenance)

## `GE\Nid`

### ge-nid-allocation

**UNSOURCED.** Modern control arithmetic, old office allocations and assignment remain unresolved. Other taxpayer populations have separate numbers.

**Evidence.** Georgian registration orders, historical instructions, Tax Code and the jurisdiction’s TIN submission.

**Open question.** A dated civil-register control specification and all applicable historical exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ge.md#ge-nid-provenance)

## `GE\Passport`

### ge-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every two-digit year/pair/five-digit serial in the common representation, without globally transferring current allocation restrictions to indistinguishable history.

**Evidence.** Current Article 8 excludes ordinary PD/PO/PR/PT/PS, zero serial and 666XX/X666X/XXX666. InitialPDF/consolidatedPDF/Matsne text agree on the last six-character spelling despite a five-digit serial. No repair from unrelated ID/neutral-document rules is inferred. Historical 2005/2010/2016 allocation applicability remains unqualified; bounded original 194/2009 Word acquisition exceeded asset limit and was not read.

**Open question.** Historical applicability/series and serial allocation, resolution of the printed XXX666 ambiguity and personal reality evidence. COST: 50 million reserved-pair lexical values plus zero/666/year exposures can pass and can be unissuable for current ordinary passports; syntax cannot identify class. Independent 25AA Faker draws 1..5 then four 0..5 (6480 strings) avoid zero/all 666 concerns without a proven allocated prefix or generation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ge.md#ge-passport-provenance)

### ge-passport-lexical-envelope

**CORROBORATED.** Two ASCII decimal digits, two uppercase A-Z letters and five decimal digits in the shared historical/current nine-character representation.

**Evidence.** Actual SDA consolidated Order 1068 of 3 April 2025 Annex 1 Article 8 gives 00AA00001 with year/Latin-series/five-digit serial positions; initial Matsne PDF and amendments 1074/1098/1104 separately acquired/read. Current ordinary effect 6 October 2025 is independently identified by PRADO GEO-AO-04001. PRADO 2005 GEO-AO-02001 independently gives NNAANNNNN;2010/2016 series context is not universal allocation. Read 17 November 2026.

**Open question.** Complete exact uppercase ASCII allocated alphabet across historical/current classes. COST: 6.76 billion lexical representations pass; other genuine historical/exceptional shapes can be refused. No year/century/date inference or PRADO-version interpretation is added; exact ASCII is a representation policy. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ge.md#ge-passport-provenance)

## `GH\OrganisationalTin`

### gh-organisational-tin-v-series

**CORROBORATED.** The V series accepts V02 as well as V00.

**Evidence.** Ghana’s jurisdiction sheet names V00 for certain entities. Ghana Statistical Service documents V02 in its establishment field manual and training examples.

**Open question.** A GRA clarification of the V series over time. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gh.md#gh-organisational-tin-provenance)

### gh-organisational-tin-serial

**UNSOURCED.** Within an entity-capable class the parser accepts any ten ASCII alphanumeric characters. Numeric subseries, terminal controls and allocation remain unchecked.

**Evidence.** The Ghana jurisdiction sheet and GRA identify the TIN and its classes. The published V examples disagree on a universal 00 prefix.

**Open question.** A GRA specification of subseries, per-position alphabets and control arithmetic with historical examples. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gh.md#gh-organisational-tin-provenance)

## `GH\Passport`

### gh-passport-allocation-history

**UNSOURCED.** Ordinary allocations before and after the 2010 book and their controls are unknown.

**Evidence.** Passport Office, 1997 and 2010 PRADO models, chip-book rollout and receiving specification in gh.passport.

**Open question.** An issuing specification connecting each generation to its complete number. Genuine unsupported books can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gh.md#gh-passport-provenance)

### gh-passport-eight-positions

**CORROBORATED.** Uppercase letter followed by seven digits in the 2010 ordinary family. The lexical generator fixes H.

**Evidence.** PRADO GHA-AO-02001 visual field and Danske Bank Ghana Passport Number, page 4.

**Open question.** Issuer rules for the registered series alphabet and suffix. Unknown series with this form pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gh.md#gh-passport-provenance)

## `GN\Nifp`

### gn-nifp-allocation

**UNSOURCED.** A Luhn-valid nine-digit NIFp can be unallocated, inactive or collide with an earlier reference.

**Evidence.** DNI NIFp functional specification, Budget Ministry July 2019 transition plan, instituting order and DGI taxpayer guide.

**Open question.** Issuer allocation and exceptional-case evidence across the NIFp implementation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gn.md#gn-nifp-provenance)

## `GR\Passport`

### gr-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all uppercase ASCII letter pairs and seven decimal positions in the direct Greek Police passport-number grammar.

**Evidence.** Greek Police Query passport page explicitly names two capital Latin characters and seven digits; EC OCS 2014 section 2.12 independently describes the historical shape. Read 13 November 2026. No lookup value was submitted.

**Open question.** Complete historical/class allocation and personal issued-population reality evidence. COST: 6.76 billion lexical strings pass without assignment assurance; unqualified historical or special-class forms may be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gr.md#gr-passport-provenance)

## `GR\Vat`

### gr-vat-no-allocation-rule

**UNSOURCED.** ACCEPTANCE: any first digit - including 6, which no allocation provision names - and the all-zero 000000000 are accepted when the ΑΦΜ check digit passes (e.g. 600000007)

**Evidence.** The act in force, ΑΑΔΕ decision Α.1181/2025 (ΦΕΚ Β΄ 6814/17.12.2025; it repealed ΠΟΛ.1006/2013, which had repealed the 1998 decision 1027411/842/ΔΜ that gr.vat cites), art. 1 par. 4-5: nine digits; natural persons «1 ή 2 ή 3 ή 4», legal persons and entities «7 ή 8 ή 9», and assigned numbers beginning «μηδέν (0) ή πέντε (5)» concern every category; art. 6 par. 3 assigns 5 to ex-officio numbers with incomplete data (5 dates from ΠΟΛ.1123/2018). It allocates and declares nothing invalid; no text names 6 or the all-zero value. FS-TIN v7.00: nine numeric characters, check «Not publicly available»; BZSt: «neun, nur Ziffern»; the GSIS registry and myDATA documents define no structure. Neither python-stdnum nor stdnum-js applies an allocation rule.

**Open question.** An AADE statement that a first digit outside the art. 1(5)/6(3) allocation is invalid - which would still need a VIES reality test before rejecting. COST OF THE ACCEPTANCE (acceptance and rejection): 10,000,000 values beginning 6 (10% of the 100,000,000 values GR\Vat accepts) that no provision allocates, plus 000000000. Issued-number evidence: tests/Reality/corpora/gr-vat-issued.json holds 4 values (three beginning 0, one beginning 8). [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gr.md#gr-vat-provenance)

### gr-vat-person-possibility

**UNSOURCED.** The `person` facet on the ΑΦΜ as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but the value cannot prove it belongs to a natural person)

**Evidence.** AADE A.1181/2025 and the jurisdiction sheet identify the AFM for natural and non-natural persons. The current act does publish partial allocation information: natural-person leading 1–4, entity 7–9, retained 0/5 and ex-officio 5. Those period/category rules do not form a complete universal offline discriminator over the parser domain, which also accepts 6 and all-zero. The existing maximal Person/Company facets remain unchanged and overinclusive possibilities, not proven per-value holder facts.

**Open question.** A complete period-aware AADE mapping for accepted AFM values and a separately scoped facet policy review. Cost: current maximal facets can suggest Person for a value allocated to an entity; no holder identity follows. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

### gr-vat-checksum

**CORROBORATED.** checksum weights [256,128,64,32,16,8,4,2] (2^8..2^1), (Σ mod 11) mod 10

**Evidence.** AADE decision A.1181/2025, Gazette B 6814/17.12.2025, art 1(4), https://www.aade.gr/sites/default/files/2026-01/a1181_2025_0.pdf, states nine AFM digits and current holder allocations but does not print this control arithmetic. The 1998 decision 1027411/842/ΔΜ was repealed from 01.01.2014 and remains the historical source for padding already-issued eight-digit numbers; repeal does not undo their form. The AADE POS FAQ names an AFM algorithm, while the inspected registration form binds the AFM field to server-side retrieval without exposing the coefficients. FS-TIN Table 19 marks Greek TIN arithmetic unavailable in that publication; BMF November 2020 p5 withholds Greek VAT construction. Neither is a universal claim that no source exists. Corroborating evidence: python-stdnum gr.vat and stdnum-js as one lineage; the four inherited VIES-confirmed organizational corpus values pass. VIES confirms registration/existence, not the correctness of the offline formula or every historical exception.

**Open question.** An AADE AFM technical rule or identifiable deployed issuing implementation specifying weights 256 through 2, mod 11 then mod 10, residues 0/10 and historical exceptions. Registration agreement is finite corroboration only. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gr.md#gr-vat-provenance)

## `GT\Cui`

### gt-cui-scope

**UNSOURCED.** The verification digit has no qualified universal equation. Civil authorities assign the department and municipality fields.

**Evidence.** RENAP law and issue guidance, tax documents and the Constitutional Court ruling.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in gt.cui. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gt.md#gt-cui-provenance)

## `GT\Nit`

### gt-nit-control

**UNSOURCED.** An incorrect conventional verifier can pass.

**Evidence.** SAT FEL field rules and the separate CUI calculation in the annex.

**Open question.** The conventional SAT verifier and its exceptions, including transition years. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gt.md#gt-nit-provenance)

### gt-nit-allocation

**UNSOURCED.** Unassigned or zero-padded conventional bodies can pass.

**Evidence.** SAT FEL technical annex and SAT-DSI-393-2025 on tax use of the CUI.

**Open question.** Dated SAT allocation and leading-zero policies across taxpayer registration routes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gt.md#gt-nit-provenance)

## `GY\Passport`

### gy-passport-ordinary-series

**CORROBORATED.** Uppercase R and seven ASCII decimal digits.

**Evidence.** PRADO GUY-AO-02001 biodata field and independent Danske Bank Guyana receiving template.

**Open question.** The ordinary book documented from May 2014 depicts this R family. Its coverage of the 2025 electronic issue remains unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/gy.md#gy-passport-provenance)

## `HK\Brn`

### hk-brn-allocation

**UNSOURCED.** All leading uppercase alphabetic conversion prefixes followed by digits to a total width of eight pass.

**Evidence.** The CR flyer describes retaining an alphabetic prefix. The official mapping for other entities includes five different two-letter prefixes. IRD distinguishes alphabetic UBIs from business-register records.

**Open question.** A period-specific exhaustive converted prefix inventory and full ordinary serial allocation. Unknown letter runs or ordinary unassigned serials can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hk.md#hk-brn-provenance)

## `HK\Hkid`

### hk-hkid-allocation

**UNSOURCED.** Historical prefix and serial allocations within the exchange grammar remain opaque.

**Evidence.** Immigration specimen and Digital Policy Office exchange schema establish layouts.

**Open question.** An exhaustive dated issuer allocation table. Unallocated bodies can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hk.md#hk-hkid-provenance)

### hk-hkid-control

**UNSOURCED.** The optional check character can be any decimal digit or A.

**Evidence.** Immigration identifies the bracketed character separately. Its illustration disagrees with the vaccination programme arithmetic.

**Open question.** Issuing-authority control rules and exceptions. Incorrect characters can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hk.md#hk-hkid-provenance)

## `HR\Passport`

### hr-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all one billion nine-digit strings within the sourced 2009/2015 ordinary representation.

**Evidence.** PRADO HRV-AO-02001/03001 explicitly give nine decimal numbering positions. Independently read MUP 2009 SPECIMEN007007007 retains leading zeros and separates eleven-digit OIB. Current issuer guidance adds no complete allocation or national control rule; read 13 November 2026.

**Open question.** Complete earlier/later and exceptional-class formation, allocation and personal reality coverage. COST: unassigned nine-digit strings and overlapping document identities pass; other legitimate families may be refused. The 2015 ordinary representation is independently qualified, not a universal country claim. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hr.md#hr-passport-provenance)

## `HR\Vat`

### hr-vat-person-possibility

**UNSOURCED.** The `person` facet on the OIB as a per-value possibility, not a fact (Person is in the maximal set of this type, so a person scope finds the type, but the statute forbids any holder class from being derivable from the value)

**Evidence.** The OIB is assigned to natural persons (Ministarstvo financija - Porezna uprava; authority person=T), but Zakon o OIB-u čl. 3-4 states by statute that the OIB digits "ne sadrže informacije ... s obveznikom" and are "nekazujući" — no holder class is derivable from the value. A review recorded a published legal-entity OIB returned under Scope::kind(Person), a concrete false positive, so Person cannot be a class-wide fact. The Person facet represents this possibility, including the risk of returning a legal-entity OIB.

**Open question.** By statutory design there is no offline discriminator that could close this to a fact; only an external register lookup (out of scope for an offline validator) resolves the holder class of a given OIB. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

## `HT\Passport`

### ht-passport-letter-decimal-envelope

**CORROBORATED.** Two uppercase ASCII letters and seven decimal digits.

**Evidence.** Haitian embassy evidence to the Canadian IRB, USCIS, Danske Bank and PRADO ordinary biodata pages.

**Open question.** The 2004 and 2009 ordinary books support the two-letter family. Other lengths, the complete office series and electronic issues remain open. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ht.md#ht-passport-provenance)

## `HU\Passport`

### hu-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every uppercase letter pair and six/seven decimal digits, without class, series, date or national-checksum inference.

**Evidence.** EC OCS 2014 section 2.13 and ESZFK 2023 technical FAQ qualify positional widths and distinguish ordinary/temporary usage; Microsoft is nonnormative. Reviewed 13 November 2026. No exhaustive issuer series/allocation/control specification was established.

**Open question.** Complete current/historical issuing allocation and personal reality coverage. COST: 7.436 billion lexical strings pass without assignment assurance; matching ordinary/temporary numbers do not prove class, and other historical forms may be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hu.md#hu-passport-provenance)

### hu-passport-lexical-envelope

**CORROBORATED.** Two Latin letters followed by six or seven decimal digits; both widths are corroborated technical representations, not issuing law.

**Evidence.** EC OCS 2014 section 2.13 explicitly names the Hungarian passport and both widths. ESZFK eDOC FAQ v5.0 dated 22 May 2023 section 3.20 independently names ordinary seven-digit and temporary six-digit passport suffixes; Microsoft repeats both. Government health-system input guidance is not Hungarian passport-issuing law. Read 13 November 2026.

**Open question.** Direct competent issuer formation rules and precise generation/class applicability. COST: the union admits both technical families without determining class or current comprehensive coverage; well-issued forms outside it may be refused. No personal existence oracle or holder population is used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hu.md#hu-passport-provenance)

### hu-passport-uppercase-alphabet

**CORROBORATED.** Uppercase ASCII Latin pair plus six/seven ASCII digits in the ordinary/temporary lexical union.

**Evidence.** EC OCS 2014 section 2.13 explicitly names Passport: utlevel and gives LLNNNNNN or LLNNNNNNN. ESZFK eDOC FAQ v5.0 of 22 May 2023 section 3.20 independently distinguishes ordinary two-letter/seven-digit and temporary two-letter/six-digit passports. Exact Latin uppercase representation is corroborated, not an exhaustive issuer alphabet table.

**Open question.** Competent full alphabet/series rules for both document classes. COST: all 26 uppercase Latin letters are admitted at both prefix positions; exact class cannot be inferred from lexical width alone. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/hu.md#hu-passport-provenance)

## `ID\Nik`

### id-nik-allocation

**UNSOURCED.** Allocation of the region or mission code and four-digit sequence is unchecked.

**Evidence.** PP 40/2019 defines domestic and overseas fields. The Sukoharjo and Landak registrars discuss permanent and migrated numbers. The acquired sources do not establish complete historical allocation tables.

**Open question.** Historical SIAK assignments by region, mission and series. An unassigned combination, including a receiving-system sentinel, can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/id.md#id-nik-provenance)

### id-nik-consular-sequence

**CORROBORATED.** The four-digit SIAK issuance sequence starts at 0001 for consular NIKs as well as domestic NIKs.

**Evidence.** PP 40/2019 articles 31 and 32 prescribe the same SIAK sequence for the two issuing contexts. The Klaten and Semarang domestic registrars expressly start it at 0001.

**Open question.** Obtain foreign-mission or national instructions on the lower bound and exceptions. A consular exception ending in 0000 would be rejected. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/id.md#id-nik-provenance)

## `ID\Npwp`

### id-npwp-control

**UNSOURCED.** All digit values are admitted within the historical and modern NPWP shapes.

**Evidence.** DJP regulations, card template and transition examples do not qualify a universal check equation across individual and entity registrations.

**Open question.** Period-specific DJP arithmetic and allocations. Mistyped controls or office codes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/id.md#id-npwp-provenance)

## `IE\CroCompanyNumber`

### ie-cro-company-number-register

**UNSOURCED.** A decimal in the CRO company field can collide with a business-name or unissued number.

**Evidence.** The CRO Companies v4.4 file and REST schema distinguish the company and register indicator fields.

**Open question.** An issuer-provided offline allocation discriminator across historical and current records. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-cro-company-number-provenance)

## `IE\Passport`

### ie-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: FAQ-qualified P/L plus any uppercase ASCII letter and seven digits, or separately historical S plus six digits; June 2026 design numbering remains outside qualified coverage.

**Evidence.** Passport Service FAQ, read 13 November 2026 via issuer api.ireland.ie, names biometric passport books with P/L then another letter and seven numbers and historical S-six books issued 2005 or before. Issuer design page and PRADO IRL-AO-06001 date the new design 26 June 2026 but obtained material does not establish its serial grammar. No additional second-letter whitelist or national checksum is qualified.

**Open question.** Competent generation-specific2026 numbering, exhaustive second-letter/series alphabet and historical/class allocation. COST: 521 million lexical strings accepted in the explicit FAQ scope; latest model or other archive shapes can be excluded. Faker samples only P/L book syntax. No personal existence oracle or holder corpus is used; false-negative reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-passport-provenance)

## `IE\Pps`

### ie-pps-person-ambiguous

**UNSOURCED.** The `person` facet on an eight-character value, which may instead be the Tax Registration Number of a company, trust or partnership registered before 2013

**Evidence.** Revenue eBrief 03/13 (archived) gives non-individual TRNs issued before 2013 the PPSN's eight-character surface and check letter and says existing numbers "will remain unchanged and will continue to be valid"; the OECD Ireland TIN sheet gives one TRN format for "both natural and non natural persons". Only the 2013+ entity form (ninth letter H) is distinct. Searched for any range, letter or check variant separating the eight-character classes: the OECD and EU TIN sheets for Ireland, eBrief 03/13, the Stamp Duty TDM chapter 3 (2018 and 2025), TDM 37-00-07b, Revenue's TRN page and the VIES Traders Manual; none publishes one. Cost: 857 of the 1,458 VIES-confirmed organisation numbers in the IE reality corpus are accepted by IE\Pps and labelled person and tax; detect() offers them as personal numbers.

**Open question.** A Revenue publication that tells an eight-character entity TRN from a PPSN, or a register IE\Pps could consult. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-pps-provenance)

### ie-pps-checkletter-weights

**CORROBORATED.** The zero-weight (ignored) reading of legacy PPS suffixes T/X/Z, accepted beside their sourced range-extension values 20, 24 and 26

**Evidence.** DG TAXUD FS-TIN v7.00, Table 21 (Ireland), specifies C9 weighted 9, body weights 8, 7, 6, 5, 4, 3, 2, position-9 A–I as 1–9 and W or absence as 0. The mod-23 remainder maps 0 to W and 1–22 to A–V. Its five published examples (1234567T, 1234567TW, 1234577W, 1234577WW, 1234577IA) reproduce. The archived DSP range-extension page independently assigns A=1, B=2 at position 9 and calls the calculation “weighted addition”. The two DSP outputs alone cannot determine seven weights. Neither FS-TIN, the DSP page, Revenue TDM 37-00-07b, the Tax Reference Numbers manual, gov.ie/assets.gov.ie nor the OECD Ireland material establishes a zero contribution for historical T/X/Z. That treatment agrees with python-stdnum ie.pps and its stdnum-js lineage. The sibling VAT type declares its separate suffix-contribution gap.

**Open question.** A DSP or Revenue statement of the ignored legacy T/X/Z contribution. The seven body weights are already sourced to FS-TIN Table 21. The present dual reading admits up to two control letters rather than one on these three suffixes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-pps-provenance)

## `IE\Vat`

### ie-vat-suffix-contribution

**UNSOURCED.** ACCEPTANCE: a T, X or Z suffix is accepted with NO check letter verified — the numeric contribution of those three letters is published by nobody

**Evidence.** Revenue's ROS VIES schema notes (viesnot.pdf) define Tradernumber as "The VAT registered number of the Trader" and publish its domain as [0-9]{7,8}[A-Wa-w][A-ITWXZa-itwxz ]?, so T/X/Z are admitted in position 9 — but that document publishes no arithmetic at all. DG TAXUD's public FS-TIN v7.00 Table 21 (Ireland) publishes the arithmetic in full, and its LetterToNumber(C9) mapping is defined on exactly {A=1…I=9} plus «A "W" or absence of character in position 9 is allocated a numeric value of 0» — its own C9 rule being "[A-I], or W", it never has to value T, X or Z. The Revenue VIES Traders Manual and the OECD Ireland TIN sheet state no contribution either (the latter says only that there is "no restriction on the letters used"). So the two documents that between them settle the format and the arithmetic leave exactly these three letters unvalued.

**Open question.** Any Revenue or DG TAXUD statement of what T, X and Z contribute in position 9. The leading candidate — and the reason this is UNSOURCED rather than absent — is that they contribute 0, like the W they share the pre-2013 legacy family with, which IE\Pps did under [CORROBORATED:ie-pps-checkletter-weights] until 2026-10-25; since then IE\Pps accepts T, X or Z under either the zero value or the Department of Social Protection's range-extension value (T=20, X=24, Z=26), because the DSP defines the PPS number's ninth letter, not the VAT number's. That is an inference from a family resemblance, not a citation, and it is deliberately NOT applied here: it would also make 1234567PT invalid, i.e. buy a new false-negative class with an uncited premise. COST OF THE ACCEPTANCE (two-direction): for a T/X/Z-suffixed body all 23 check letters are admitted instead of one, ~23x more values on those three suffixes. For these suffixes, `corroborations()` returns `[]`. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown. Issued-number verification is unavailable in both directions here: tests/Reality/corpora/ie-vat-issued.json holds 1,458 VIES-confirmed values — 857 modern eight-character, 43 old-style and 558 with a second letter, every one of them H — so a T, X or Z suffix has never been reality-tested. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-vat-suffix-alphabet-and-contribution)

### ie-vat-old-style-symbols

**CORROBORATED.** ACCEPTANCE: an old-style eight-character number with "+" or "*" in position 2 is accepted on the same check as the letter form (e.g. 0+00000W)

**Evidence.** BMF UID construction rules, November 2020 p. 10, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, expressly lists the old-style second-position letters and plus/asterisk symbols. This provides documentary corroboration, so this row moves from UNSOURCED to CORROBORATED; a Revenue formation text and a reality-tested symbol branch remain missing. Corroborating evidence: BMF official cross-country publication; python-stdnum and stdnum-js (one lineage). No Irish source admits a symbol. Revenue's VIES Traders Manual (Version 2, updated November 2025) gives «Six digits and two letters or seven digits and one or two letters» with IE1Z23456A - literally excluding a symbol, though it never addresses one; Revenue's ROS viesnot.pdf validates Tradernumber («The VAT registered number of the Trader») as [0-9]{7,8}[A-Wa-w][A-ITWXZa-itwxz ]?, excluding symbols and the old letter form alike. eBrief 03/13, the OECD and EU TIN sheets and DG TAXUD FS-TIN v7.00 have no old form. The symbols appear only in secondary tables: the Commission's VIES FAQ Q11 («IE9S99999L», «S: A letter; a digit; "+" or "*"», the same S as the Netherlands row), HMRC's NI-EU goods guidance §16.18 («Second character can also be ‘+’ or ‘*’») and the CfR exporters guide. python-stdnum and stdnum-js accept them (one lineage: stdnum-js copies python-stdnum's docstring).

**Open question.** A Revenue statement of the characters allowed in position 2 of an old-style VAT number. COST OF THE ACCEPTANCE (acceptance and rejection): 2,000,000 values (10 first digits x 2 symbols x 100,000 bodies, one check letter each), 7.7% on top of the 26,000,000 old-style letter forms. Issued-number evidence: the 1,458 VIES-confirmed values in tests/Reality/corpora/ie-vat-issued.json include 43 old-style numbers, none with a symbol, so the branch is untested; no false-positive oracle exists. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-vat-provenance)

### ie-vat-old-style-check

**CORROBORATED.** Old-style check letter: the body is rebuilt as 0 + positions 3-7 + position 1 and its mod-23 letter must equal position 8, else InvalidChecksum

**Evidence.** BMF UID construction rules, November 2020 p. 10, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, expressly gives the old-style VAT reconstruction and weighted mod-23 check. It is an official cross-country witness, not an obtained Revenue formation text, so the grade stays CORROBORATED. No obtained Revenue text states it: Revenue's VIES Traders Manual §4.8, viesnot.pdf, eBrief 03/13 (whose «old format» means pre-2013 seven-digit numbers), the OECD and EU TIN sheets and FS-TIN v7.00 Table 21 (C1-C7 numeric only). Corroboration: python-stdnum and stdnum-js (one lineage), and reality - all 43 old-style values among the 1,458 VIES-confirmed numbers in tests/Reality/corpora/ie-vat-issued.json pass it.

**Open question.** A Revenue publication of the old-style check computation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-vat-provenance)

### ie-vat-person-possibility

**UNSOURCED.** The `person` facet on an Irish VAT number without a ninth letter H, as a per-value possibility, not a fact: it may be a sole trader's (their PPSN) or a non-individual's registered before 2013

**Evidence.** The Taxes Consolidation Act 1997, s. 885(1), counts «the registration number of that person for the purposes of value-added tax» among the tax reference numbers of an individual or a precedent partner (authority person=T), and Revenue says «As a sole trader your TRN will be the same as your Personal Public Service Number (PPSN).» Revenue eBrief 03/13 gives the numbers of non-individual cases registered from 2013 the second letter H, so that branch reports no person, and says «existing PPSNs/Tax Registration numbers already issued will remain unchanged and will continue to be valid». No range, letter or check variant tells a pre-2013 non-individual number from an individual's; the search behind ie-pps-person-ambiguous asks the same question. Cost: 900 of the 1,458 VIES-confirmed organisation numbers in tests/Reality/corpora/ie-vat-issued.json (the eight-character ones) are now reported person; the 558 with a ninth letter H are not.

**Open question.** A Revenue publication that tells a pre-2013 non-individual VAT number from an individual's offline. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ie.md#ie-vat-provenance)

## `IL\Hp`

### il-hp-control-applicability

**UNSOURCED.** A matching SI 4186 check digit supplies detection evidence; mismatches can be registered.

**Evidence.** SI 4186 §5 and the complete 5 November 2026 archived issuer file, which contains one counterexample.

**Open question.** An issuer rule distinguishing all historical exceptions from mistyped controls. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/il.md#il-hp-provenance)

### il-hp-series

**UNSOURCED.** The named corporate series do not establish exhaustive historical allocations or active registration.

**Evidence.** SI 4186 table 1, Ministry of Justice land-registration procedure, and the Registrar’s November 2026 public file.

**Open question.** An all-period registrar specification for company series and exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/il.md#il-hp-provenance)

## `IL\Idnr`

### il-idnr-allocation

**UNSOURCED.** A nine-digit Luhn-valid body passes regardless of allocation.

**Evidence.** The Population Authority guide, historic NCHS register study and Ombudsman document the transition to nine digits.

**Open question.** Cross-period prefix allocation and exceptions. Unallocated bodies can pass and older unconverted spellings can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/il.md#il-idnr-provenance)

### il-idnr-control-applicability

**CORROBORATED.** The current ID requires a Luhn control in position nine.

**Evidence.** Corroborating evidence: IL Core il-id-chk gives the equation for its receiving field. Form 126 and the NCHS register study corroborate it.

**Open question.** An all-period Population Authority equation and disposition of exceptional issues. An exceptional issued number could fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/il.md#il-idnr-provenance)

## `IN\Aadhaar`

### in-aadhaar-initial-digit

**CORROBORATED.** The first digit of an individual Aadhaar number is 2–9.

**Evidence.** Tamil Nadu IT names the twelve-digit Aadhaar and excludes both 0 and 1. The five UIDAI test UIDs all begin with 9. Aadhaar Act section 3(4) fixes twelve digits.

**Open question.** Obtain the UIDAI allocation instruction establishing both exclusions across issuance periods. An undocumented series starting with 0 or 1 would be rejected. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-aadhaar-provenance)

## `IN\Cin`

### in-cin-layout

**CORROBORATED.** CIN requires L or U followed by five digits, two uppercase letters, four digits, three uppercase letters and six digits.

**Evidence.** MoSPI §9.3, FIU FINGate p. 70 and Registrar notices agree on the profile. MCA V3 SPICe+ Part A FAQ 14(e)–(f) establishes five-digit NIC selection and the primary code designation only.

**Open question.** An issuer specification of the complete layout across periods. Exceptional forms may fail and unissued combinations can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-cin-provenance)

### in-cin-allocation

**UNSOURCED.** The five-digit industry, jurisdiction, year, class and serial retain their published widths without period-specific allocation checks.

**Evidence.** MoSPI survey instruction 9.3, FIU FINGate format, Registrar of Companies C-PACE notices and the MCA21 introduction.

**Open question.** Period-specific industry, jurisdiction and class allocation. Invalid field combinations can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-cin-provenance)

## `IN\Din`

### in-din-scope

**UNSOURCED.** MCA assignment records and historical provisional forms do not establish a safe generation domain or checksum.

**Evidence.** MCA rules identify DIN/DPIN and MoSPI specifies eight digits.

**Open question.** An MCA specification for additional assigned forms or a designated test domain. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-din-provenance)

## `IN\Epic`

### in-epic-allocation

**UNSOURCED.** All standard-series FUSN prefixes and terminal digits pass in their prescribed positions.

**Evidence.** ECI Manual on Electoral Rolls §14.4.1, BLO training §I and the 2019 migration procedure distinguish the new series and earlier structures.

**Open question.** ECI checksum arithmetic and dated FUSN allocations. Mistyped controls may pass and older numbers can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-epic-provenance)

## `IN\Gstin`

### in-gstin-formation

**UNSOURCED.** ACCEPTANCE: state 00-99 and thirteen ASCII alphanumeric positions, except the documented separate UIN/ONP envelopes; no universal PAN/Z, state allocation or checksum strictness.

**Evidence.** CBIC rule 10 (2020 consolidated text), current amendments including Notification 05/2026 effective 2026-11-01, GSTN taxpayer/normal-registration manuals, Gujarat migration FAQ 07 November 2016 and Daman&Diu special-registration training, read 2026-11-13. Rule 10 names two state characters, PAN or TAN 10, entity 2 and control 1. Historical category tables are not a complete current taxonomy; competent public downloads/validation assets were inaccessible or did not publish the arithmetic. Full source URLs, access limits and exact scope are in in.gstin.

**Open question.** A complete current competent state/category/alternative-reference specification and checksum equation with special-registration scope. COST: all 100 state fields,36^10 national-reference fields,36^2 entity fields and 36 final symbols remain accepted within the envelope, less the documented UIN/ONP shapes. Up to 35 wrong controls per body, unallocated states and malformed category references may pass. Newer UIN forms can collide. The native generator constructs a state 22 company PAN subset with entity suffix 1Z and a base-36 control. Allocation and registration remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-gstin-provenance)

## `IN\Llpin`

### in-llpin-allocation

**UNSOURCED.** Letters and decimal serials within the domestic spelling may be unassigned. No checksum receives validation credit.

**Evidence.** The LLP Rules establish the register. MCA examples, the RBI certificate field and the CBDT filing field document observed spellings.

**Open question.** An MCA allocation or control rule defining narrower valid combinations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-llpin-provenance)

### in-llpin-scope

**CORROBORATED.** The domestic LLPIN uses three ASCII letters and four decimal digits, optionally separated by one hyphen. Other domestic allocations, if substantiated, would require a broader parser.

**Evidence.** MoSPI identifies seven significant alphanumerics. RBI FLAIR, CBDT ITR-5 and Registrar notices corroborate the formation used for a domestic LLP.

**Open question.** An MCA numbering specification covering the full domestic register and historical series. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-llpin-provenance)

## `IN\Pan`

### in-pan-control

**UNSOURCED.** ACCEPTANCE: every A-Z final control is accepted for the sourced PAN structure; no issuer-generated control equation is guessed.

**Evidence.** Income Tax Department PAN landing page, PAN information booklet through Finance Act 2025, current Income-tax Act 2025/Rules 2026 material and Verify Your PAN FAQ, read 2026-11-13. The booklet names the ten-character PAN and alphabetic check digit but the acquired competent sources do not state its calculation. No personal registry lookup or real identity is collected. in.pan records historical and current source applicability.

**Open question.** A competent issuer publication qualifying the final control calculation and its scope. COST: all 26 alphabetic controls per otherwise accepted body remain possible; local acceptance cannot certify issuer formation, allocation, identity or status. The native generator constructs company PANs with a synthetic name initial and an opaque alphabetic control. Personal issued-population reality testing remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-pan-provenance)

## `IN\Passport`

### in-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: historical one-letter/seven-digit syntax without class, allocation, status or current-generation inference.

**Evidence.** Passport Act 1967 section 4, Passport Seva RTI_Cochin.pdf and Yerevan GPSP 2025 migration notice inspected separately. No exact competent two-letter/six-digit production specification was obtained; secondary reporting is not adopted. in.passport records the bounded searches and publication gaps.

**Open question.** Complete ordinary/current/historical formation, including ePassport rollout and independently supported generation domains. COST: unallocated lexical values pass and legitimate other generations can be refused. No personal existence oracle or holder corpus was obtained; no national checksum is invented. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-passport-provenance)

### in-passport-historical-lexical-envelope

**CORROBORATED.** Historical uppercase ASCII letter plus seven decimal digits; exact eight-character bare receiving representation.

**Evidence.** Embassy of India Yerevan https://eoiyerevan.gov.in/registration-indian-nationals.php names Passport number with one-letter/seven-digit pattern. BRIC https://www.bric.nic.in/bioe3challenge/index.php independently names Indian Passport for NRI and uppercase 1 letter 7 digits. PRADO IND-AO-01001 supplies historical ordinary-document context. Corroborating evidence: two independent government receiving forms; their HTML/JavaScript is one witness each, not issuer production law. Read 17 November 2026.

**Open question.** Competent issuer historical/current production alphabet, width and generation boundaries. COST: 260 million lexical strings pass without allocation assurance; real newer two-letter/six-digit and other forms can be refused. The receiving form allowing lowercase does not imply lowercase printed numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-passport-provenance)

## `IN\Tan`

### in-tan-scope

**UNSOURCED.** The terminal check equation, a complete jurisdiction table and a designated test series remain unqualified.

**Evidence.** The Income Tax Department describes each field, the nonzero serial and the alphabetic check digit.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in in.tan. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-tan-provenance)

## `IN\Udyam`

### in-udyam-assist

**UNSOURCED.** Informal microenterprise registrations through Udyam Assist may fall outside the standard portal spelling.

**Evidence.** The national portal and SIDBI describe the Udyam Assist certificate. The standard Udyam portal supplies its own input syntax.

**Open question.** An authority field specification and certificate examples for the Assist route. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-udyam-provenance)

### in-udyam-allocation

**UNSOURCED.** The ordinary UDYAM series accepts all two-letter regions, two-digit offices and seven-digit serials that match the field grammar.

**Evidence.** The Ministry of MSME verification form and training certificates illustrate the issuing format.

**Open question.** A Ministry allocation or control specification across the supported periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/in.md#in-udyam-provenance)

## `IR\Passport`

### ir-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all A–Z initials and eight-digit suffixes within the Latin envelope.

**Evidence.** Landinfo and the Iranian consular forms distinguish the assigned number from personal and application identifiers. They give no allocation table.

**Open question.** An issuer series history and allocation schedule. Unused combinations can pass and older issued numbers can fall outside the envelope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ir.md#ir-passport-provenance)

### ir-passport-lexical-envelope

**CORROBORATED.** One uppercase ASCII letter and eight ASCII decimal digits in the 2014 ordinary Latin field.

**Evidence.** Landinfo section 4.1 describes the positions. PRADO IRN-AO-04001 and the Danish National ID Centre reproduction show the ordinary S specimen with leading zeros.

**Open question.** A public Iranian issuer specification for the Latin number by ordinary edition. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ir.md#ir-passport-provenance)

## `IS\Kennitala`

### is-kennitala-allocation

**UNSOURCED.** Personal-position controls, complete dates, century and serial allocations remain unchecked.

**Evidence.** Registers Iceland documents fictional records, the December 2026 transition and ordinary century markers. The distributor documents missing date derivations.

**Open question.** Exhaustive date and assignment rules covering the civil and enterprise registers. Mistyped historical controls or implausible dates can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/is.md#is-kennitala-provenance)

## `IS\Vsk`

### is-vsk-control

**UNSOURCED.** The issued five- and six-digit forms are accepted without a checksum or allocation floor.

**Evidence.** Skatturinn software specifications for 2004 and 2026, VAT registration guidance and published historical register extracts.

**Open question.** Issuer formation and allocation rules distinguishing incorrect control positions or reserved VAT series. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/is.md#is-vsk-provenance)

## `IT\PartitaIva`

### it-partitaiva-office-code-unchecked

**UNSOURCED.** ACCEPTANCE: any office code in positions 8-10 (including 000) and the zero matricola 0000000 are accepted when the Luhn check passes (e.g. 00000000000, 10000000009, 00115865008)

**Evidence.** D.M. 23/12/1976 n. 13813 art. 8 (def.finanze.it, in force since 13/01/1977) defines positions 8-10 only as «il codice identificativo della provincia in cui ha sede l'ufficio che attribuisce il numero di codice fiscale» and the matricola as obtained «incrementando di una unita' il numero di matricola stabilito per il soggetto che immediatamente lo precede» - no table, no start value; Source identity: it names the codice fiscale of non-natural persons. The Agenzia's AA7/10 and IVA 2009 technical specifications require Partite IVA to be «formalmente corretti» without defining it; SdI's Elenco controlli v2.0 checks presence in the anagrafe tributaria. The Agenzia's published office lists are three-character alphanumeric codes, a different system. The set 001-100, 120, 121, 888, 999 (python-stdnum since commit 09ef54d of 2012, stdnum-js) cites nothing. NOT SEARCHED: AA9/12, LIPE, esterometro, F24, 770, CU and Intrastat specifications, and any decree creating codes 120, 121, 888 or 999.

**Open question.** An Agenzia delle Entrate publication of the valid office codes, or a statement that the matricola starts at 0000001. COST OF THE ACCEPTANCE (acceptance and rejection): IT\PartitaIva accepts 10,000,000,000 values against 1,039,999,896 under python-stdnum (1,040,000,000 under stdnum-js) - 8,960,000,104 more, about 9.6 times. Issued-number evidence: tests/Reality/corpora/it-vat-issued.json holds 3 values, none outside python-stdnum's set. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/it.md#it-partita-iva-provenance)

### it-partitaiva-luhn-attachment

**CORROBORATED.** The Luhn check digit applied to every Partita IVA, including those of natural persons and of entities whose Partita IVA is not their codice fiscale

**Evidence.** The Agenzia delle Entrate's AA7/10 instructions (2025), box 1: «L’ufficio attribuisce al contribuente la partita IVA, coincidente con il codice fiscale» — where the two coincide the Partita IVA is the entity's numeric codice fiscale; box 2 gives an entity that already has a codice fiscale «il numero di partita IVA» with no coincidence stated. The Agenzia's Partita IVA service charter says only «La partita IVA è un codice di 11 cifre», and its AA5/6 page lists the codice fiscale's «Carattere di controllo (calcolato sulla base dei primi dieci)» without an algorithm. it.partita_iva sources the Luhn arithmetic to ISO/IEC 7812-1, which sources the arithmetic, not its attachment to this identifier. Corroborating evidence: python-stdnum it.iva (stdnum-js: one lineage); the Agenzia's own Partita IVA and the 3 VIES-confirmed company numbers in tests/Reality/corpora/it-vat-issued.json pass; no natural person's Partita IVA has been tested.

**Open question.** An Agenzia delle Entrate publication of the Partita IVA check digit for natural persons and for entities whose Partita IVA differs from the codice fiscale. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/it.md#it-partita-iva-provenance)

### it-partitaiva-vat-ambiguous

**UNSOURCED.** The `vat` facet on any eleven-digit value passing the art. 9 check, which may instead be a numeric codice fiscale that is not a VAT number

**Evidence.** D.M. 23/12/1976 n. 13813 arts. 8-9 define the eleven-digit structure and check for the codice fiscale of non-natural persons, and art. 10 gives the provisional codice fiscale of natural persons the same structure; the Agenzia's AA7/10 instructions (2025, quadro A, box 1) assign a Partita IVA "coincidente con il codice fiscale" only to a new registrant without a codice fiscale, and box 2 gives an entity that already holds one a separate number. No published range, digit or office code tells an entity codice fiscale or a provisional personal code from a Partita IVA (the 8/9-leading convention for non-commercial entities is not published by any primary source found). Real instances: two public bodies publish an eight-leading codice fiscale that VIES calls invalid beside a separate valid Partita IVA. Cost: every such codice fiscale is accepted by IT\PartitaIva and labelled vat.

**Open question.** An Agenzia delle Entrate publication that tells a numeric codice fiscale from a Partita IVA offline. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/it.md#it-partita-iva-provenance)

## `IT\Passport`

### it-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: all uppercase ASCII A-Z pairs plus seven decimal digits in the qualified representation, without restricting to historical YA or TA series.

**Evidence.** Polizia technical note identifies 2010 ordinary YA and temporary TA plus seven digits. PRADO ordinary models 2006/2010 explicitly describe AANNNNNNN;2023 model records unchanged physical parts except font. Microsoft two-alphanumeric/seven-digit DLP envelope is broader and not issuing law. Read 13 November 2026. Complete archival, diplomatic/service and prefix allocation remain unqualified.

**Open question.** Competent exhaustive current and historical formation/allocation. COST: 6.76 billion strings pass, while 6.2 billion additional mixed/numeric-prefix DLP strings remain outside this partial capability. Faker selects only YA plus seven digits,10 million lexical strings, with no nonassignment or current-series guarantee. No personal existence oracle or real-holder corpus is used; reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/it.md#it-passport-provenance)

## `JM\Passport`

### jm-passport-a-series

**CORROBORATED.** Uppercase A followed by seven contiguous ASCII digits, including leading zeros, in the documented A series.

**Evidence.** PRADO JAM-AO-02001 labelled field, Jamaican health ministry example and Jamaican mission renewal requirements.

**Open question.** PICA formation rules for other series and the current electronic book. Unissued A strings pass and other genuine families can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jm.md#jm-passport-provenance)

## `JM\Trn`

### jm-trn-scope

**UNSOURCED.** Time-specific individual and organisation prefixes do not establish a universal first digit. Branch suffixes belong to separate reporting fields. A universal checksum remains unqualified.

**Evidence.** Tax Administration Jamaica jurisdiction response, 2007 government registration guide and JSWIFT instructions.

**Open question.** Dated issuer formation rules resolving the remaining limits in jm.trn. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jm.md#jm-trn-provenance)

## `JP\CorporateNumber`

### jp-corporate-number-allocation

**UNSOURCED.** The statutory check covers every accepted base, including values outside listed allocation classes.

**Evidence.** NTA composition table, check example and Finance Ministry ordinance no. 70, arts. 2–3.

**Open question.** Dated complete allocation boundaries or issuer-confirmed testing ranges for each entity class. A currently unused base can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jp.md#jp-corporate-number-provenance)

## `JP\IndividualNumber`

### jp-individual-number-allocation

**UNSOURCED.** Allocation within the eleven-digit body remains opaque.

**Evidence.** The Japanese designation ordinance specifies a non-reversible relationship and the control.

**Open question.** Issuer-qualified restrictions for the eleven-digit body. A checksum-correct unused body can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jp.md#jp-individual-number-provenance)

## `JP\InvoiceRegistrationNumber`

### jp-invoice-registration-universal-formation

**UNSOURCED.** All thirteen-digit registration bodies can pass, including bodies inconsistent with a corporate control. Holder facets express possibilities.

**Evidence.** NTA qualified invoice Q&A 18, public registry description, NTA worked invoice and receipt, and PINT Japan distinguish corporate numbers and separately assigned bodies.

**Open question.** A cross-population NTA formation rule or a reliable discriminator and applicable controls. An entered body cannot identify the issuer class or prove registration. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jp.md#jp-invoice-registration-number-provenance)

## `JP\Passport`

### jp-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: every uppercase ASCII A-Z pair plus seven decimal digits for the qualified passport representation; no allocation or document-class inference.

**Evidence.** Saitama passport guidance published 14 October 2026 and Kanagawa updated 24 July 2026 name Passport No./旅券番号 and two English letters plus seven digits. Kanagawa covers both sides of 24 March 2025; NPB describes the 2025 physical redesign. Read 13 November 2026. Issuer illustrations support field identity rather than every prefix combination.

**Open question.** Competent exhaustive letter/series allocation, historical and document-class formation. COST: 6.76 billion strings pass structurally and Faker can coincide with issued numbers; no national checksum or MRZ control is inferred. Personal issued-population reality coverage remains open; no government lookup or real-holder dataset is used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/jp.md#jp-passport-provenance)

## `KE\Pin`

### ke-pin-allocation

**UNSOURCED.** Within the documented capital-letter alphabet, serial-to-letter assignment is unchecked.

**Evidence.** KRA ETR buyer-PIN field, eTIMS Appendix 3 and the jurisdiction sheet give lexical examples and no terminal equation.

**Open question.** KRA serial and terminal assignments across periods. Mistyped suffixes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ke.md#ke-pin-provenance)

## `KH\Passport`

### kh-passport-ordinary-n-series

**CORROBORATED.** Uppercase N followed by seven or eight ASCII digits.

**Evidence.** Cambodian Ministry of Foreign Affairs circular 2829 identifies the ordinary numbers. Danske Bank independently corroborates both widths.

**Open question.** Ordinary N-series examples cover seven digits in 2013–2014 and eight in 2015–2018. Other issues and current allocations remain open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kh.md#kh-passport-provenance)

## `KR\Brn`

### kr-brn-allocation

**UNSOURCED.** Historical office prefixes, category allocation and sequential assignments are unchecked.

**Evidence.** NTS 2020 and subsequent official guidance describe current ranges. Earlier Ministry of Economy and Finance guidance identifies the prefix with the issuing tax office.

**Open question.** Historical office and category allocations and serial exceptions. An unissued combination with a matching control can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kr.md#kr-brn-provenance)

### kr-brn-checksum

**CORROBORATED.** Use the ten-digit Business Registration Number control calculation implemented by eGovFrame.

**Evidence.** NTS identifies a control digit. eGovFrame checkCompNumber at f13bf51f44c6a11b968995768e94fa1d994c8c0a supplies the arithmetic. A published Seoul Library institutional number agrees.

**Open question.** Obtain the NTS technical formula with its periods and exceptions. An exception to the framework computation would be rejected. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kr.md#kr-brn-provenance)

## `KR\Passport`

### kr-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: ordinary electronic M plus eight digits or M plus three digits/one letter/four digits; no issue-date, class or allocation lookup.

**Evidence.** MOFA 2021 next-generation launch,2023 green-book parallel-issuance ending and 2025 document-type PP announcement investigated separately; kr.passport retains actual source URLs. The 2025 PP marker is a different field. Earlier pre-2008 regional and nonordinary S/R classes remain unqualified.

**Open question.** Complete ordinary historical and exceptional allocations. COST: 360 million lexical strings including zero/unallocated suffixes pass; other genuine families can be refused. No personal issued-population existence oracle was obtained; no national checksum is invented. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kr.md#kr-passport-provenance)

### kr-passport-uppercase-representation

**CORROBORATED.** Exact uppercase ASCII M prefix and A-Z inner English-letter representation in the ordinary electronic format; no I/O exclusion.

**Evidence.** MOFA https://www.passport.go.kr/home/kor/contents.do?menuPos=59 identifies ordinary M electronic passport; menuPos=60 gives eight digits versus seven digits/one English letter at M123A4567. Corroborating evidence: issuer uppercase illustrative old/new numbers and ordinary context witness this ASCII interpretation; the text does not enumerate a universal allocation alphabet.

**Open question.** Issuer exhaustive English-letter production alphabet and class/period allocations. COST: all 26 uppercase inner letters pass, including any unused letters; exceptional other representations may be refused. No CN I/O rule is transferred. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kr.md#kr-passport-provenance)

## `KR\Rrn`

### kr-rrn-legacy-suffix

**UNSOURCED.** Suffix allocation and historical check positions remain opaque.

**Evidence.** MOIS describes randomization for new and changed RRNs in 2020. The issuance era cannot be read from the birth date.

**Open question.** An authoritative way to distinguish issuance epochs and apply a period-specific control. Legacy mistypes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kr.md#kr-rrn-provenance)

## `KZ\Passport`

### kz-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: one-letter/eight-decimal envelope without inferred allocated prefix, serial minimum, national checksum or class inference.

**Evidence.** Actual 2008/2013/2023 primary ordinary descriptions independently qualify composition. Pre-2008 Resolution 429/1994 <https://old.adilet.zan.kz/rus/docs/P940000429_> identifies the number field but not its complete composition; ID/IIN and diplomatic/service rules are separate. Current actual Figure 3 and independent SCAT receiving guidance support fixed N lexical Faker only.

**Open question.** Complete earlier generations, serial ranges, exceptional classes and allocated alphabet. COST: all-zero and unallocated values remain accepted while genuine other historical forms may be refused; no issued-population reality oracle was obtained. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kz.md#kz-passport-provenance)

### kz-passport-lexical-envelope

**CORROBORATED.** Exact uppercase ASCII letter plus eight decimal digits as bounded ordinary-passport representation; no compulsory N prefix.

**Evidence.** Order 533/2023 https://old.adilet.zan.kz/rus/docs/V2300033004 Annex 1 paragraph 10, historical 684/2013 and 1235/2008 explicitly prescribe one letter/eight digits. Corroborating evidence: actual issuer Figure 3 N00000000 witnesses uppercase N and significant zeros; independent SCAT receiving FAQ confirms N belongs to the number; PRADO 2009 supplies model identity. Full A-Z allocation is not established by this lexical envelope.

**Open question.** Complete issuer alphabet and allocation across the qualified generations. COST: 2,600,000,000 lexical strings including unallocated letters/serials pass; exceptional valid non-ASCII or other-generation forms may be refused. FORMAT_ONLY. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/kz.md#kz-passport-provenance)

## `LA\Passport`

### la-passport-historical-p-series

**CORROBORATED.** Uppercase P and seven ASCII decimal digits, with one optional space after P.

**Evidence.** Thai immigration publications identify the ordinary printed field, and Danske Bank gives the single-letter and seven-digit receiving format.

**Open question.** The P family appears on 2011 and April 2016 books. The electronic PA specimen leaves the assigned suffix unqualified. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/la.md#la-passport-provenance)

## `LB\Passport`

### lb-passport-ordinary-series

**CORROBORATED.** Uppercase RL or LR and seven ASCII decimal digits. One visual space after RL is optional.

**Evidence.** Lebanese Embassy identifies both series, PRADO depicts both ordinary visual fields, and Danske Bank supplies the independent positional template.

**Open question.** RL belongs to the 2003 ordinary machine-readable issue and LR to the 2016 biometric issue. The historical visual prefix is absent from that model’s MRZ. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lb.md#lb-passport-provenance)

## `LI\Passport`

### li-passport-current-allocation-history

**UNSOURCED.** ACCEPTANCE: every letter/five-decimal historical-envelope string without allocation or national control; the 3 February 2026 ordinary grammar is not qualified.

**Evidence.** APA passport guidance, 12 January 2026 new-passport notice, PRADO LIE-AO-02001/03001 and ESMA 2023 historical receiver reviewed. Older passports retain their own expiry. No complete current, archival or exceptional-class number construction obtained.

**Open question.** Complete issuer current/historical/class construction and personal issued-population reality evidence. COST: all 2.6 million historical-envelope strings pass without assignment assurance; genuine current or other out-of-subset numbers may be refused. No compulsory R, I/O ban or fabricated checksum is imposed. No personal lookup or holder corpus used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/li.md#li-passport-provenance)

### li-passport-historical-receiving-envelope

**CORROBORATED.** Historical official receiving envelope: uppercase ASCII letter followed by five decimal positions; fixed R is a lexical Faker choice, never a mandatory parser prefix.

**Evidence.** ESMA 31 March 2023 MiFIR data-reporting Q&A, printed 63/PDF 62, explicitly labels National Passport Number and describes 1 letter/5 numbers with R00536. Original 83-page PDF acquired and page mapping read. APA 2026 notice and PRADO 2006/2026 identify ordinary generations, not number construction. Read 17 November 2026.

**Open question.** Issuer exact alphabet, positional allocation and applicable generations. COST: 2.6 million strings pass including unallocated letters and zero tails; uppercase ASCII and letter-first policy are the qualified receiving representation. Corroborating evidence: one ESMA official financial-receiving lineage and its published illustrative example; ESMA is not the passport issuer. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/li.md#li-passport-provenance)

## `LI\Peid`

### li-peid-allocation

**UNSOURCED.** All-zero or presently unallocated serials in a supported width can pass the local format rule.

**Evidence.** The Liechtenstein TIN submission, ZPRG art. 7 and parliamentary response 49/2022 explain sequential allocation without a checksum. They do not establish a minimum issued serial or permanently reserved range.

**Open question.** An official allocation range or reserved fixture series with its dates of application. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/li.md#li-peid-provenance)

## `LK\Nic`

### lk-nic-formation

**UNSOURCED.** Both numeric series are accepted without demographic, serial or check-digit tests.

**Evidence.** DRP replacement FAQ and history, police form and ICT Agency proposal do not define a universal rejecting equation.

**Open question.** DRP rules across both generations. Invalid internal fields can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lk.md#lk-nic-provenance)

## `LK\Passport`

### lk-passport-ordinary-series

**CORROBORATED.** Seven ASCII decimal positions follow the issuer-named M and N series. The lexical generator fixes N.

**Evidence.** Sri Lankan Immigration Department, Cabinet procurement, foreign employment bureau illustration and Canadian IRB issuer interviews.

**Open question.** The qualified ordinary M and N series have seven decimal positions. P issuance or procurement does not establish its complete number grammar. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lk.md#lk-passport-provenance)

## `LT\AsmensKodas`

### lt-asmens-century-7-8

**UNSOURCED.** Validation extrapolates the 2100s for a leading 7 or 8. Both `encodedBirthDate()` and `encodedSex()` return `null` for these digits.

**Evidence.** The reproduced RST 1185-91 §§2–2.1 table (Registrų centras, p. 10, fig. 6) gives six entries. The OECD Lithuania TIN sheet, §II, says “Can only take the value 1 to 6”. Neither establishes 7 or 8. The full LST 1185-91 cited by the Regulations remains unverified. python-stdnum (lt/asmens imports ee/ik) reads 7/8 as the 2100s, one lineage. Before 2100 the extrapolation gives InvalidDate instead of InvalidComponent. An otherwise valid value passes from its extrapolated date onwards, even if the register never assigns that series.

**Open question.** The text of LST 1185-91, or a current Lithuanian legal act that lists the first digit's values. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lt.md#lt-asmens-kodas-provenance)

## `LT\Passport`

### lt-passport-allocation

**UNSOURCED.** ACCEPTANCE: every eight-digit ASCII decimal string, preserving leading and all-zero bodies without allocation, checksum or historical inference.

**Evidence.** Migration Department technological features explicitly names eight-digit passport numbers and 2019/2024/2026 data pages. Historical 2008 issuer indexed text and ESMA 2017 printed 26 corroborate eight digits. PRADO ordinary generations were reviewed; complete pre-2008 and class/allocation rules were not established. Issuer specimen images were inaccessible. Read 13 November 2026.

**Open question.** Competent complete allocation and archival/class serial specifications. COST: 100 million lexical strings pass, including potentially unallocated numbers. Other historical alphabets/widths may be excluded. Faker is lexical only. No personal existence oracle or issued-holder corpus is used; rejecting-rule reality testing and readable specimen coverage remain open risks. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lt.md#lt-passport-provenance)

## `LT\Vat`

### lt-vat-checksum

**CORROBORATED.** Two-stage mod-11 checksum (weights 1+(i mod 9), then 1+((i+2) mod 9), mod 11 mod 10)

**Evidence.** BMF UID construction rules, November 2020 p. 24, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly publishes the two-pass VAT algorithms for both lengths, fixed penultimate 1 and second-pass remainder 10 to zero. This is a VAT-specific documentary witness rather than a borrowed personal-code algorithm; it is cross-country, not an obtained VMI formation formula, so the grade remains CORROBORATED. VMI order No. 178 states the PVM code's COMPOSITION (prefix, sequence, PVM index "1", check digit: point 23 of the version in force from 2026-04-01; for the nine-digit code of a legal person registered before 2004-03-14, the sentence in every version from 2004-03-15 to 2014-06-29) but not the check digit's arithmetic; i.MAS-MMIS v5.0 states only that a wrong control digit is error 32006. The older corroboration compared the cascade with the asmens-kodas algorithm; the BMF VAT table now supplies identifier-specific evidence. The arithmetic was never primary-sourced, and a rule once added to patch it (remainder 10 = never issued) came from the OECD sheet's section on the legal-entity code and rejected live registrations. Corroborating evidence: python-stdnum lt.pvm (stdnum-js: one lineage), agreeing with every committed lt-vat fixture verdict; the 21 VIES-confirmed LT numbers in the reality corpus pass, including the three whose first pass leaves remainder 10. Reality, 2026-11-02: of the 176,635 nine- and twelve-digit codes in VMI's taxpayer register, every one passes except 41 nine-digit codes, all registered in 1994–1995 and deregistered; VMI order VA-16 of 2004-02-12 (in force) lists 257 nine-digit codes as «netaisyklingus» and had them replaced, and every one of the 257 fails the check.

**Open question.** A VMI publication of the PVM check-digit algorithm itself, for either length. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lt.md#lt-vat-provenance)

## `LU\LegalMatricule`

### lu-legalmatricule-unverified-series

**UNSOURCED.** The acceptance of a matricule whose check digit matches no published series

**Evidence.** Both published series are implemented (RGD 21.12.1987 as replaced 16.03.1994; AM 30.03.2022 for legal form 24). Art. 1(3) allows the CTIE to allocate on alternative criteria approved by the Minister — approval, not publication — and an exhaustive Legilux SPARQL sweep of every act based on or modifying the 1987 RGD found no further published series. Reality: 2 of the 414 matricules on the government e-invoicing roster satisfy neither, both live ASBLs. RESIDUAL: the parser accepts structures outside the two published check-digit series, a domain of roughly ten strings in eleven. Branch corroboration keeps such a value from outranking a verified one, and `series` exposes which case applies.

**Open question.** CTIE publication of the Art. 1(3) alternative criteria, or a rule that decides membership offline. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lu.md#lu-legal-matricule-check-series)

## `LU\Passport`

### lu-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: historical one-letter/five-digit or seven-digit ordinary passport forms only; later/current alphanumeric grammar remains unqualified.

**Evidence.** PRADO02002 and 02003 directly state historical ordinary compositions ANNNNN and NNNNNNN. PRADO04001 dates a new ordinary generation 11 May 2026. The supplied LuxHeberge 2025 JAH3X9Y7 image is a PT travel document, not an ordinary citizen passport; Microsoft seven/eight-alphanumeric DLP cannot fill that identity gap. Read 13 November 2026.

**Open question.** Competent later/current ordinary formation and complete historical allocation. COST: 12.6 million historical lexical strings pass without assignment assurance; this bounded contract can reject legitimate modern passport numbers. No personal existence service or holder corpus is used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lu.md#lu-passport-provenance)

### lu-passport-uppercase-alphabet

**CORROBORATED.** Uppercase ASCII A-Z for the one-letter prefix in the qualified historical ordinary six-character family.

**Evidence.** PRADO LUX-AO-02002 explicitly describes ordinary PASSEPORT and ANNNNN; its French text says five-digit serial with a preceding letter. Indexed official text reviewed 13 November 2026; direct local PRADO acquisition returned 403.

**Open question.** Competent complete historical issuing alphabet. COST: all 26 uppercase Latin letters pass without proof each was allocated; non-ASCII/case variants are outside the qualified input representation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lu.md#lu-passport-provenance)

## `LU\Vat`

### lu-vat-checksum

**CORROBORATED.** mod-89 checksum (first 6 digits as an integer mod 89 == last 2 digits)

**Evidence.** BMF UID construction rules, November 2020 p. 13, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly gives Luxembourg VAT as six body digits and two-digit body modulo 89. It is an official cross-country documentary witness, distinct from an AED issuing-authority formula, so the grade remains CORROBORATED. The eCDF structure sheet (ecdf.b2g.etat.lu), the consolidated LOI TVA (pfi.public.lu), the Règlement grand-ducal on VAT attribution (legilux) and the archived AED matricule FAQ all give the 8-digit structure with no checksum. The OECD Luxembourg TIN sheet's mod-11 [5,4,3,2,7,6,5,4,3,2] is the 11/13-digit MATRICULE, not the VAT number — the source of the widespread mod-11 mis-attribution. Corroborating evidence: python-stdnum lu.tva (stdnum-js: one lineage), agreeing with all 10 committed lu-vat fixture verdicts; the 3 VIES-confirmed LU numbers in the reality corpus pass.

**Open question.** An AED (Administration de l'enregistrement) publication of the VAT checksum. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lu.md#lu-vat-provenance)

## `LV\Passport`

### lv-passport-current-allocation-history

**UNSOURCED.** ACCEPTANCE: all 6.76 billion two-letter/seven-digit strings, without current 2024, class or allocation inference.

**Evidence.** Current Latvian citizen Annex 2 names Passport No. but supplies no full grammar in the inspected text. PRADO 2024 establishes model identity only. Non-citizen, refugee/stateless and identity-card rules remain separate; Microsoft alphanumeric-prefix detector is broader and not imported. Read 13 November 2026.

**Open question.** Current 2024 citizen formation, exhaustive historical/class allocation and personal issued-population reality testing. COST: unassigned and overlapping ID-card strings can pass, while genuine outside-envelope passports may be refused. No holder corpus or authority lookup was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-passport-qualification)

### lv-passport-historical-envelope

**CORROBORATED.** Two uppercase ASCII Latin letters followed by seven decimal digits in the corroborated historical citizen-passport envelope.

**Evidence.** Attributed EC Latvia TIN sheet 15 June 2017 page 2 visually depicts citizen passport SPECIMEN LV0000000, separately from TIN and MRZ control. The supplied Clickworker mirror was read; original EC PDF/ZIP acquisition failed. Independent PEAR passport code and RTU July 2026 paper state two letters/seven digits; their inconsistent examples are not positive fixtures.

**Open question.** Direct issuer historical full alphabet/positional rule and original Commission-byte provenance. COST: the whole letter-pair envelope is independently corroborated technical evidence, not an exhaustive issuing rule. Other document identities can share this syntax. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-passport-qualification)

## `LV\PersonasKods`

### lv-personaskods-legacy-checkdigit

**CORROBORATED.** legacy (old-format) check digit, weights [10,5,8,4,2,1,6,3,7,9], (1 + Σ) mod 11 mod 10

**Evidence.** From 7 February 2009 through 31 May 2017, MK noteikumi Nr. 98 §4 specified eleven digits, ddmmgg and a century digit 0/1/2. Under §5, “Personas koda veidošanas algoritms ir ierobežotas pieejamības informācija.” This restriction governs the algorithm for codes formed during that period. The instrument lost force on 1 June 2017 (likumi.lv, “Zaudē spēku: 01.06.2017.”). Fizisko personu reģistra likums art. 6(2) defines the new form and transitional provision 4 specifies the legacy form. Neither states the legacy control or continues the restriction. DG TAXUD Functional Specifications – TIN Algorithms v7.00, 22 November 2024, records the Latvian TIN check digit as “Not publicly available” (https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en). PMLP offers a compiled verification module on motivated request under Data State Inspectorate oversight. The implemented weights agree with python-stdnum lv.pvn and its stdnum-js lineage. They remain corroborated.

**Open question.** A PMLP publication of the legacy check digit, or its verification module (sold on a motivated request); MK noteikumi Nr. 98, which made it restricted-access, lost force on 01.06.2017. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-personas-kods-provenance)

## `LV\Vat`

### lv-vat-century-extrapolation

**UNSOURCED.** ACCEPTANCE: in the dated personal form, a seventh digit 3-9 is decoded as the century 1800 + 100 x digit (2100 ... 2700) instead of being refused

**Evidence.** The Fizisko personu reģistra likums (transitional provision 4) defines the century digit of a personal code assigned up to 30 June 2017 only as «cipars "0" apzīmē 19. gadsimtu, cipars "1" — 20. gadsimtu, cipars "2" — 21. gadsimtu»; LV\PersonasKods refuses 3-9 as InvalidComponent, and lv.vat records the VAT number's decode as 0/1/2. Support\LatvianPersonalCode computes 1800 + 100 x digit + yy for any digit, which no text states. That the dated personal form of the VAT number is the personal code is itself indirect: the tax law gives a natural person's «reģistrācijas kods (fiziskajai personai — personas kods)», and VID's own format is «LV99999999999».

**Open question.** A VID statement that a natural person's VAT number is the personas kods (the personal code's century rule would then apply and LV\Vat would refuse 3-9 as LV\PersonasKods does). COST OF THE ACCEPTANCE (acceptance and rejection): none before 2100 — every such value decodes to a date after 2099 and is refused as a future date, so only the reason differs from LV\PersonasKods; from 2100 on, seven of the ten century digits become acceptable. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-vat-provenance)

### lv-vat-person-possibility

**UNSOURCED.** The `person` facet on the PVN number's legal-entity form (leading digit 4 to 9) as a per-value possibility, not a fact: a personal-code form is a natural person's, but a legal-entity-form value may be an individual merchant's or the VID code of a person without a personal code

**Evidence.** Pievienotās vērtības nodokļa likums art. 56(1) registers «fiziskās personas» in the VAT payers register (authority person=T), and the personal-code forms are the personas kods itself (MK noteikumi Nr. 537 p. 21.1). The legal-entity form is not entity-only: MK 537 p. 21.2 has VID assign an 11-character taxpayer code to persons who have no PMLP personal code; the VAT Act art. 145(8) speaks of an «individuālo komersantu, kurš ir reģistrēts nodokļa maksātājs»; and VID, answering on LV portāls (04.11.2024), says «Individuālais komersants ir fiziska persona, kas ierakstīta Komercreģistrā» and that its Enterprise Register code is also its taxpayer code. No source maps a legal-entity-form value to its holder class. Cost: all 255 VIES-confirmed values in tests/Reality/corpora/lv-vat-issued.json and lv-vat-register-issued.json are organisations' legal-entity-form numbers and are now reported person.

**Open question.** A VID publication of a structural rule separating an individual merchant's or a VID-coded natural person's PVN number from an entity's. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-vat-provenance)

### lv-vat-legalentity-checksum

**CORROBORATED.** legal-entity checksum, weights [9,1,4,8,3,10,2,5,7,6,1] over 11 digits, Σ mod 11 == 3

**Evidence.** DG TAXUD, Functional Specifications - TIN Algorithms v7.00, 22/11/2024, marked 'Confidentiality: Publicly available (PA)' and scoped to 'all the algorithms of the MSs who are willing to share this information' (taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en, HTTP 200, 575,876 bytes, re-fetched and re-read) records Latvia as 'Not publicly available' for its check digit. That is an EU authority recording a member state's refusal to disclose, which is positive evidence for the gap rather than one more place we looked and did not find. Source scope: FS-TIN is a TIN document, so it evidences this jurisdiction's TINs. The OECD Latvia TIN sheet gives the "4x/5x" legal structure but no checksum; MK noteikumi Nr. 98 (repealed 01.06.2017) covers only the population-register personal code, not legal entities (read in full); VID (vid.gov.lv) and the Enterprise Register (ur.gov.lv) confirm a "special algorithm" exists but publish none. Corroborating evidence: python-stdnum lv.pvn (stdnum-js: one lineage), agreeing with 12 of the 14 committed lv-vat fixture verdicts (the other 2 are registered divergences); the 253 VIES-valid numbers of the VID register corpus and the 2 of the VIES corpus pass, and every 9-leading number in VID's open register satisfies it.

**Open question.** A VID or Enterprise Register publication of the legal-entity check. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/lv.md#lv-vat-provenance)

## `MA\Ice`

### ma-ice-control

**UNSOURCED.** All two-digit ICE control pairs pass. A mistyped control can satisfy the fifteen-digit grammar.

**Evidence.** OMPIC illustrates two establishments with the same final pair. Decree 2-11-63 and the public chamber identify the fields.

**Open question.** OMPIC or DGI control equations and applicability to branch and enterprise registrations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ma.md#ma-ice-provenance)

### ma-ice-allocation

**UNSOURCED.** Any decimal enterprise and establishment fields pass, including unallocated combinations.

**Evidence.** OMPIC identifies nine enterprise digits and four establishment digits.

**Open question.** An issuer allocation instrument valid across the periods modelled. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ma.md#ma-ice-provenance)

## `MD\Idno`

### md-idno-control

**UNSOURCED.** All decimal values pass in the terminal check position.

**Evidence.** The jurisdiction sheet and state register concepts name the control without a complete equation.

**Open question.** The issuer’s dated control specification for IDNO. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/md.md#md-idno-provenance)

### md-idno-allocation

**UNSOURCED.** Unallocated year, office or sequence combinations can pass.

**Evidence.** The published register concepts define positions and the jurisdiction sheet confirms their spelling.

**Open question.** Dated legal-unit allocation rules for the supported periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/md.md#md-idno-provenance)

## `MD\Passport`

### md-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every two-letter/seven-decimal string, including zero tails, in the qualified citizen representation without type-code, checksum or assignment inference.

**Evidence.** Enacted 2023 indexed rule, PRADO ordinary 2018 composition, actual ASP 2023/January and October 2026 illustrations, September 2025 ICAO document-type announcement and September 2026 model announcement reviewed. These establish bounded model compatibility, not every current or historical allocated series.

**Open question.** Complete historical/current class allocation and personal issued-population reality evidence. COST: 6.76 billion lexical strings pass without assignment assurance; unqualified older or exceptional families may be refused. PA/PP and the personal IDNP are separate fields. No holder corpus or lookup was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/md.md#md-passport-provenance)

### md-passport-letter-alphabet

**CORROBORATED.** Two uppercase ASCII letters followed by seven decimal digits in the qualified citizen-passport envelope.

**Evidence.** HG 133/2023 annex 9.1 indexed enacted text names the citizen passport and two letters/seven digits; original PDF acquisition returned 403. PRADO MDA-AO-05001 explicitly gives AANNNNNNN for ordinary 2018. Actual ASP March 2023/January 2026 AP0000000 and October 2026 BP0000000 illustrations were visually read, separately from type PA/PP and IDNP. Read 13 November 2026.

**Open question.** An exhaustive issuer serial alphabet and original enacted-byte provenance. COST: the complete A-Z envelope admits unallocated letter pairs and does not certify all historical alphabets or classes; no case, Unicode or whitespace normalization is assumed. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/md.md#md-passport-provenance)

## `ME\Jmbg`

### me-jmbg-scope

**UNSOURCED.** No terminal equation covers all retained JMBGs, and the decimal result for remainder zero in the 2008 scheme is unresolved.

**Evidence.** Federal Instruction 36/77, Central Population Register Act arts. 26 and 35, and MUP Regulation 15/08 arts. 2–4 with correction 19/08.

**Open question.** The 1994 implementing text, an MUP interpretation of remainder zero and a reliable way to distinguish the applicable issuance regimes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/me.md#me-jmbg-provenance)

## `ME\Passport`

### me-passport-control-allocation-history

**UNSOURCED.** ACCEPTANCE: every nine-character upper-ASCII alphanumeric string, including significant zeros and arbitrary final characters, without national-control or allocation verification.

**Evidence.** Historical government-authored Annex 1 expressly reports a custom national check digit, but no qualified equation, location or generation scope was obtained from report, official passport-model and MRZ material or PRADO 2008/2021 text. MRZ control 10 is separate from the national number. Current 2021 complete grammar and pre-2008/exceptional classes remain unqualified.

**Open question.** National checksum equation/position/applicability, full historical/current/class allocation and personal issued-population reality evidence. COST: 101,559,956,668,416 lexical strings can pass, including incorrect national controls and unissuable allocations; matching syntax proves neither ordinary class nor current coverage. Faker A+8decimals is LEXICAL_ONLY with no national checksum or allocated-prefix assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/me.md#me-passport-provenance)

### me-passport-lexical-envelope

**CORROBORATED.** Nine uppercase ASCII letters/digits in the qualified historical 2008 passport-number representation; no compulsory prefix or digit position.

**Evidence.** Government of Montenegro August 2008 readiness report Annex 1 p69 names the national passport number and nine letters/digits; actual ESI-hosted PDF bytes and page visually read. Original Ministry September 2008 report obtained but omits Annex 1, whose original provenance remains open. PRADO ordinary 2008/2021 identities read separately; exact uppercase ASCII is a bounded representation policy, not inferred from MRZ width. Read 17 November 2026.

**Open question.** Original government Annex 1 acquisition and exhaustive issuer alphabet/position specification for the relevant generations. COST: broad uppercase ASCII envelope accepts unknown allocations, all-letter/all-digit forms and mixed positions; genuine alternate scripts/history outside this certified representation can be refused. No case, Unicode or separator cleanup. Corroborating evidence: one government-authored 2008 report annex obtained through ESI; the original Ministry body omits the annex. PRADO dates identify models but do not independently confirm this grammar. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/me.md#me-passport-provenance)

## `ME\Pib`

### me-pib-historical-control

**UNSOURCED.** ACCEPTANCE: historical eight-digit PIBs can pass without a validated check digit.

**Evidence.** Rule 004/26 Art. 3 prescribes ISO 7064 MOD 11,10 prospectively. The 2024–27 strategy describes inherited legal-entity identifiers and MONSTAT names modulo 11. The tax authority’s own 2018 PIB fails the 2026 rule.

**Open question.** A complete historical PIB control specification, transition treatment and an independently identifiable issuance profile. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/me.md#me-pib-provenance)

## `MK\Edb`

### mk-edb-allocation-control

**UNSOURCED.** Every thirteen-digit body is admissible. A personal civil number, mistaken terminal digit or unallocated prefix can pass.

**Evidence.** UJP tax procedure and registration rules, PP50 instructions, customs declaration and the trust-services register.

**Open question.** UJP rules qualifying numeric prefixes, allocations and any control equation across historical and present EDBs. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mk.md#mk-edb-provenance)

## `MK\Jmbg`

### mk-jmbg-scope

**UNSOURCED.** Terminal arithmetic applicable to all Macedonian-issued citizen numbers has not been established.

**Evidence.** Federal Instruction 36/77, the 1992 Macedonian Act arts. 3 and 11, current Personal Number Act art. 9 and MVR Rule 16/15.

**Open question.** Macedonian issuing instructions specifying the weights, exceptional residues and applicable cohorts after the 1992 transfer of authority. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mk.md#mk-jmbg-provenance)

## `MT\Passport`

### mt-passport-ordinary-numeric

**CORROBORATED.** Seven ASCII decimal digits.

**Evidence.** ID06 depicts the printed field on MLT-AO-04001. The independent Microsoft Malta passport detector specifies seven digits.

**Open question.** The 2000 six-digit example and the 2019 alphanumeric specimen remain outside the supported historical family. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mt.md#mt-passport-provenance)

## `MT\Vat`

### mt-vat-leading-zero

**UNSOURCED.** ACCEPTANCE: an eight-digit Maltese VAT number beginning with 0 is accepted when the mod-37 check passes (e.g. 01000033)

**Evidence.** The inspected CfR 2022 VAT guide, current Cap. 406/MTCA registration guidance and BMF 2020 VAT format table do not state a universal first-digit restriction. The Malta income-tax TIN sheet and FS-TIN tables describe another identifier and cannot supply such a VAT rule. The dependent implementations disagree on leading-zero rejection; no oracle choice was promoted to issuer policy. Current leading-zero acceptance is preserved. Cost: syntactically/checksum-compatible leading-zero values pass, without an allocation or registration claim.

**Open question.** An MTCA statement of whether a VAT number can begin with 0. COST OF THE ACCEPTANCE (acceptance and rejection): 270,273 values, 10.0% of the 2,702,703 values MT\Vat accepts. Issued-number evidence: tests/Reality/corpora/mt-vat-issued.json holds 3 values, all beginning 1. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mt.md#mt-vat-provenance)

### mt-vat-check-pair-range

**UNSOURCED.** ACCEPTANCE: final pairs 37–99 pass when congruent mod 37 to the least nonnegative representative; the issuer-canonical pair is unknown

**Evidence.** The implemented last two weights 10,1 contribute the pair face value. Consequently pairs 37 apart can pass for the same first-six body. The least nonnegative 00–36 representative is a mathematical convention, not a retrieved issuer formation rule. The CfR 2022 VAT guide, Cap. 406, MTCA FAQ and BMF 2020 VAT table do not give a forward control-pair rule; FS-TIN concerns Malta TIN instead. Neither 00–36 nor 01–37 is established as issuer-canonical, and larger congruent pairs are not declared malformed. Current pair acceptance is unchanged.

**Open question.** MTCA/MITA confirmation of actual forward pair selection, including zero residue and exceptions. CONDITIONAL COST: versus a hypothetical one-pair-per-body domain, current arithmetic accepts two or three congruent pairs below 100; that is exposure relative to a model, not a count of proved invalid VAT numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mt.md#mt-vat-provenance)

### mt-vat-checksum

**CORROBORATED.** weighted mod-37 checksum, weights [3,4,6,7,8,9,10,1], Σ mod 37 == 0

**Evidence.** The current Value Added Tax Act Cap. 406 art 13 and MTCA registration FAQ distinguish VAT registration categories and MT presentation. The competent CfR exporters guide updated 7 April 2022, https://web.archive.org/web/20220625014705id_/https://cfr.gov.mt/en/vat/general_information/Documents/01.%20Exporters%20and%20Intra-Community%20Suppliers.pdf, sources the historical eight-digit format but gives no control arithmetic. BMF November 2020 p26 gives VAT format and withholds construction in that publication. FS-TIN Malta tables concern a different TIN family and cannot establish VAT nonpublication. No competent VAT weights/modulus rule was obtained from these inspected sources. Corroborating evidence: python-stdnum and stdnum-js as one dependent witness, other agreeing implementations without asserted independent ancestry, and the three inherited VIES-confirmed organizational corpus values. Finite registration agreement is not a universal checksum proof.

**Open question.** A versioned MTCA/MITA eight-digit VAT control rule or identifiable deployed issuing implementation, including weights, modulus, canonical forward pair, zero residue and historical/category exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mt.md#mt-vat-provenance)

## `MU\Nid`

### mu-nid-positions

**CORROBORATED.** A letter followed by twelve decimal positions and an alphanumeric terminal; ASCII letter case folds to uppercase. Other actual historical spellings could be rejected.

**Evidence.** Corroborating evidence: MauPass’s public NIC input rule, the civil issuer’s specimen and the separate MRA PAYE field description.

**Open question.** A comprehensive MNIS specification of the field positions, letter alphabets and historical exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mu.md#mu-nid-provenance)

### mu-nid-control

**UNSOURCED.** The terminal digit or letter may be arithmetically wrong, and the intervening digits may conflict with actual birth records.

**Evidence.** MNIS specimen, identity-card regulations, Bank of Mauritius description and MRA PAYE reporting, which separately identifies the TAN control.

**Open question.** An MNIS equation, date and century rules, and the treatment of missing and exceptional dates across card generations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mu.md#mu-nid-provenance)

## `MX\Curp`

### mx-curp-control

**UNSOURCED.** Every decimal in position 18 is admitted after the other CURP fields pass.

**Evidence.** The SEGOB 2018 instructivo and RENAPO procedure rules identify the final verifier. The acquired issuer material does not qualify its arithmetic across supported cases.

**Open question.** RENAPO coefficients, alphabet, remainder rule and historical exceptions, discriminated with official fictional specimens. Incorrect terminal digits can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-curp-provenance)

## `MX\Passport`

### mx-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: historical eleven digits or later letter/eight-digit assigned-number envelopes, without allocation, encoded-year or class inference.

**Evidence.** SRE 2000 and 2021 publications, PRADO ordinary G/electronic models, Texas DMV 2018 and Canadian embassy 2024 eTA guidance inspected 17 November 2026. N-plus-eight physical book serial is not universally the assigned passport number. Exact complete current ePassport and other-class allocation is unqualified; mx.passport.

**Open question.** Complete issuer generation/class allocation and historical/current boundaries. COST: unallocated or unissuable lexical values pass while genuine other representations may be refused. No personal existence oracle or holder corpus was obtained. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-passport-provenance)

### mx-passport-historical-numeric-envelope

**CORROBORATED.** Historical eleven-decimal assigned passport-number field, without importing booklet prefix or truncated nine-digit MRZ form.

**Evidence.** SRE 2000/2021 assigned-field and physical-serial material investigated. Corroborating evidence: actual Texas DMV 2018 https://www.txdmv.gov/sites/default/files/body-files/FDR_Level_I_Job_Aid_2018.pdf pages 120,123,124 explicitly describes eleven-digit passport fields for historical E/F/earlyG; later G composition overlaps. A receiving publication is not SRE production law.

**Open question.** Direct issuer complete historical assigned-number construction and exact generation transitions. COST: 100 billion eleven-digit strings pass without year, assignment or status assurance; no invented year restriction or MRZ reconstruction is enforced. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-passport-provenance)

### mx-passport-modern-lexical-envelope

**CORROBORATED.** Later ordinary assigned passport field: one uppercase ASCII letter and eight decimal digits, distinct from a compulsory booklet-only N series.

**Evidence.** SRE 2021 https://sidof.segob.gob.mx/notas/docFuente/5630645 distinguishes passport data from physical serial. Corroborating evidence: Canadian embassy receiving guide https://canadaenmexico.com/2024/03/guia-para-tramitar-eta/ explicitly names ordinary Pasaporte No. and one-letter/eight-number composition; independent Texas DMV 2018 job aid distinguishes later booklet-equals-passport layouts. Publisher identity and the distinction between PRADO model names and chosen lexical Faker prefixes are recorded in mx.passport.

**Open question.** Direct issuer complete assigned-number alphabet and applicable current/historical generations. COST: 2.6 billion lexical strings, including unallocated series, pass; valid unsupported forms may be refused. Official receiving agreement is not issuer verification. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-passport-provenance)

## `MX\Rfc`

### mx-rfc-control

**UNSOURCED.** ACCEPTANCE: SAT RFC lexical suffix 36x36x11 with month 01-12/day 01-31, without homoclave allocation, ordinary checksum, complete-calendar or century rejection.

**Evidence.** SAT tdCFDI.xsd t_RFC/t_RFC_PM/t_RFC_PF, SAT RFC structure specimens and current RMF 2026 with amendments/Anexo 2, read 2026-11-13. Primary schema states the exact lexical alphabet and date ranges. SAT illustrative XEXT990101NI4 and prescribed generic literals prevent an unqualified universal equation. The acquired competent sources do not settle verifier scope or homoclave allocation; mirrored older calculations are not treated as current normative authority.

**Open question.** Current competent SAT formation/control rules with historical and special exceptions. COST: all 1296 differentiator pairs and 11 permitted final characters are accepted, including wrong ordinary controls; impossible calendar dates inside the published ranges may pass. No century, actual holder, taxpayer registration or fiscal eligibility is inferred. The native generator samples five fictional corporate scenarios. Personal reality testing remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mx.md#mx-rfc-provenance)

## `MY\Nric`

### my-nric-allocation

**UNSOURCED.** Two birthplace digits and four suffix digits remain allocation-opaque.

**Evidence.** IRBM defines the date and positions. JPN lists birthplace codes and electoral guidance documents parity exceptions.

**Open question.** Complete historical allocations and exceptions. Unassigned values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/my.md#my-nric-provenance)

## `MY\Passport`

### my-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: any matching suffix in the qualified Malaysian receiving representation.

**Evidence.** Immigration distinguishes international renewal from other permit applications. Its classifier does not verify all eight decimal positions or the allocation of any given number. Examined edition records and receiving guidance leave shorter forms and the new design unresolved.

**Open question.** An issuer allocation and edition history. Unknown or unassigned values can match and other widths can be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/my.md#my-passport-provenance)

### my-passport-eight-decimal-suffix

**CORROBORATED.** Exactly eight ASCII decimal positions after uppercase A, H or K in the nine-character receiving representation.

**Evidence.** MyOnline Passport recognises the three initial letters for international renewal. The Accountant General names a nine-character alphanumeric passport field. Its illustration and the independent Microsoft Malaysian passport number description corroborate the decimal layout. The renewal placeholder itself is shorter.

**Open question.** An issuer positional specification per ordinary edition, including shorter inputs, significant zeros and the July 2026 replacement. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/my.md#my-passport-provenance)

## `MZ\Bi`

### mz-bi-regional-digits

**CORROBORATED.** The province and district each occupy two positions. The decimal spelling of both components is enforced in the modern profile.

**Evidence.** Law 6/2022, Decree 34/2026 article 28 and DNIC historical card illustrations.

**Open question.** An issuer code specification naming the BI regional fields and their complete alphabet. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mz.md#mz-bi-provenance)

### mz-bi-scope

**UNSOURCED.** The regional code positions are corroborated by DNIC specimens. The full control alphabet, arithmetic, historical serial widths and administrative allocations remain open.

**Evidence.** Law 6/2022, Decree 34/2026 article 28 and DNIC historical card illustrations.

**Open question.** Dated issuer formation rules resolving the remaining limits in mz.bi. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mz.md#mz-bi-provenance)

## `MZ\Nuit`

### mz-nuit-class-control

**UNSOURCED.** All decimal values in the entity-class and control positions are accepted. A wrong control or unallocated series can pass.

**Evidence.** Decrees 52/2003 and 28/2012, Finance Ministry registration instructions and the official corporate notice.

**Open question.** An issuer allocation table, terminal equation and historical applicability for natural persons and entities. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/mz.md#mz-nuit-provenance)

## `NG\JtbTin`

### ng-jtb-tin-scope

**UNSOURCED.** No check-digit equation or serial allocation limit was identified for the historical ten-digit JTB register.

**Evidence.** Nigerian jurisdiction submission §II, Edo State JTB registration procedure, and FIRS Integrated Stamp Duty Services manual (2016).

**Open question.** A JTB issuance specification defining the historical serial domain and any applicable control digit. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-jtb-tin-provenance)

## `NG\Nin`

### ng-nin-allocation

**UNSOURCED.** Eleven-digit strings pass without an allocation or control check.

**Evidence.** NIMC describes random assignment and excludes embedded demographic information.

**Open question.** Official NIMC allocation or control specification. Unassigned and mistyped values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-nin-provenance)

## `NG\Passport`

### ng-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all lexical matches without a series, document-class, allocation or status lookup.

**Evidence.** NIS describes ordinary and enhanced electronic books at https://immigration.gov.ng/passports/. Its overseas renewal form https://passportintl.immigration.gov.ng/ allows seven through nine characters. Neither identifies all assigned lengths by model.

**Open question.** Complete issuer allocation and period boundaries. Unassigned numbers can pass and genuine unsupported families can be refused. There is no personal issued-population reality check. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-passport-provenance)

### ng-passport-receiving-envelope

**CORROBORATED.** Nine-character domestic passport receiving subset with one uppercase ASCII letter and eight decimal digits.

**Evidence.** Corroborating evidence: the domestic NIS renewal form https://passport.immigration.gov.ng/ constrains width and initial letter. The separate receiving specifications https://kyc.edirect.ng/docs and https://www.bytid.com/docs describe a decimal suffix. Their service validation does not establish NIS issuance policy.

**Open question.** An NIS specification for the suffix, assigned series and model coverage. The envelope admits 2.6 billion strings, including unused series and serials. The overseas renewal form also admits shorter inputs. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-passport-provenance)

## `NG\Rc`

### ng-rc-serial

**UNSOURCED.** The parser admits decimal serials throughout the library input budget. An unallocated serial or a bare number from a different register can pass.

**Evidence.** CAC certificate, PenCom instructions and NUPRC distinguish companies from other registers.

**Open question.** A CAC cross-period width or allocation instrument for incorporated companies. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-rc-provenance)

## `NG\TaxId`

### ng-tax-id-allocation

**UNSOURCED.** The 2026 Tax ID source, date and location codes and hash portion remain allocation-opaque.

**Evidence.** NRS e-invoice component and computation diagrams and the JRB launch distinguish current and legacy tax registers.

**Open question.** A complete issuer code history and verified hash input. A structurally correct unassigned value can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ng.md#ng-tax-id-provenance)

## `NL\Brin`

### nl-brin-allocation

**UNSOURCED.** Unallocated, superseded or inactive institution codes pass the four-position field. BRIN alone cannot identify a particular site or learner.

**Evidence.** DUO higher education exchange specification, Facet import appendix, B3/B4 manual, and the SEM/Edu-K 2025–26 test specification pages 42–43.

**Open question.** Historical allocation and registration evidence beyond the documented institutional envelope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-brin-provenance)

## `NL\Bsn`

### nl-bsn-reject-all-zero

**CORROBORATED.** The rejection of the all-zero BSN 000000000 (and its eight-digit spelling 00000000), which passes the elfproef, as InvalidFormat

**Evidence.** RvIG's Logisch Ontwerp BSN 2025.Q4 requires that «ieder gegenereerd nummer moet 9-cijferig zijn en aan de elfproef3 voldoen» and that «het nummer moet binnen het ingestelde interval liggen», and does not publish the interval; no RvIG text excludes 000000000. RvIG's test-BSN spreadsheet («De BSN’s die beginnen met “0000” zijn bedoeld voor specifieke tests met voorloopnullen») lists every elfproef-valid value from 000000001 to 000009999, 908 values, but not 000000000. Corroborating evidence: python-stdnum nl.bsn rejects int(number) <= 0; stdnum-js accepts the value; the RvIG list's omission is consistent with the rejection, not a statement of it.

**Open question.** An RvIG statement that 000000000 is never issued, or the issuance interval itself. COST OF THE REJECTION (acceptance and rejection): exactly one value. Issued-number evidence: the BSN has no public existence oracle; open risk recorded in nl.bsn. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-bsn-provenance)

## `NL\Kvk`

### nl-kvk-allocation

**UNSOURCED.** The eight-digit representation admits every decimal string of that width.

**Evidence.** KVK basisprofiel data model, register identifier guide and official developer test registrations specify width and show compact field values.

**Open question.** Allocation rules across register periods or an applicable issuing-authority control specification. Unissued or mistyped eight-digit values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-kvk-provenance)

## `NL\Onderwijsnummer`

### nl-onderwijsnummer-allocation

**UNSOURCED.** A nine-digit field passing the DUO check can be unassigned. No first-digit or allocation range is imposed.

**Evidence.** DUO higher-education and vocational-education exchange specifications, historical data rules and test-message documentation.

**Open question.** A DUO allocation policy and exception history identifying any mandatory first-position restriction. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-onderwijsnummer-provenance)

## `NL\Passport`

### nl-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: two non-O uppercase ASCII letters, six non-O alphanumerics and a final decimal digit, retaining historical zeros without a universal document-class prefix filter.

**Evidence.** RvIG node356 and 2014/2021/2024 security-feature guides identify document numbers and positional grammar; zeros stopped for new issues on 1 December 2019. Current RvIG class table maps N/B/D/S to passport classes and I/A/R to other documents; it does not establish historical universal prefix exclusions. Read 13 November 2026.

**Open question.** Competent complete historical prefix/allocation/control rules. COST: 11489160156250 lexical strings pass, including shapes assigned to neighbouring document classes; explicit selection cannot establish class. Faker samples fixedN and excludesO/0. No personal issued-population service or holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-passport-provenance)

## `NL\Rsin`

### nl-rsin-allocation

**UNSOURCED.** A nine-digit value passing the eleven check can be unissued.

**Evidence.** KVK and Belastingdienst distinguish register and taxpayer applications of the number.

**Open question.** A period-aware authority allocation rule with public test evidence. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-rsin-provenance)

## `NL\Vat`

### nl-vat-zero-parts

**UNSOURCED.** ACCEPTANCE: an all-zero identifier (000000000B00 to 000000000B99) and the subnumber 00 are accepted whenever a btw-id check passes

**Evidence.** BMF UID construction rules, November 2020 pp. 14-17, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, gives a nonzero subnumber on the historical MOD-11 branch and canonical 02..98 on the modern branch. The modern numeric+B generator follows those canonical controls; existing zero-part acceptances remain unchanged and this residual remains open pending issuer adjudication. Belastingdienst («2 cijfers, ook wel 'subnummer' genoemd», example NL123456789B01; fiscal-unit page «bijvoorbeeld 'B02' in plaats van 'B01'») and Ondernemersplein («NL + 9 cijfers + de letter ‘B’ + 2 cijfers») state no start value and nothing about a zero identifier; Wet OB 1968 defines the btw-identificatienummer by reference to art. 214 of the VAT Directive. The one primary text that rejects both is field-specific: the Nederlandse Taxonomie NT20 (bd-types.xsd 20251210) types only bd-i_VATIdentificationNumberNLFiscalEntityDivision («BTW-identificatienummer onderdeel fiscale eenheid», documented as «Het OB-nummer van de dochtermaatschappij») with ([1-9]\d\d|\d[1-9]\d|\d\d[1-9])(\d){6}B([1-9]\d|\d[1-9]), which also rejects every identifier starting 000, including the government's published example NL000099998B57 - so it is not a btw-id rule. python-stdnum rejects int(identifier) <= 0 and int(subnumber) <= 0; stdnum-js accepts.

**Open question.** A Belastingdienst statement, for the btw-id itself, that the identifier or the subnumber is never zero. COST OF THE ACCEPTANCE (acceptance and rejection): 100 all-zero-identifier values plus 100,281,191 values with subnumber 00 (90,909,091 elfproef-valid identifiers and 9,372,100 MOD 97,10-only values), 1.0% of the 10,028,116,412 values NL\Vat accepts. Issued-number evidence: tests/Reality/corpora/nl-vat-issued.json holds 3 values, none of either form. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-btw-provenance)

### nl-vat-mod97-noncanonical

**UNSOURCED.** ACCEPTANCE: on the ISO 7064 MOD 97-10 branch a final pair congruent mod 97 to the canonical check pair is accepted, so 00, 01 and 99 pass beside 97, 98 and 02

**Evidence.** BMF UID construction rules, November 2020 pp. 16-17, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, gives canonical final controls 02..98 specifically for Dutch VAT. Generation uses that range. The existing wider congruence acceptance remains unchanged and retains this residual pending Belastingdienst adjudication. NL\Vat accepts a btw-id when its identifier passes the elfproef or when Iso7064Mod97_10::isValid('NL'.<number>) holds; the second test is a congruence (the whole value mod 97 = 1), so NL100000078B00, NL100000024B01 and NL100000067B99 pass beside B97, B98 and B02. No Belastingdienst text read states the computation or the range of the final pair for the post-2020 btw-id, and the procedure src/Algorithm/Iso7064Mod97_10.php cites is the CFPB's MOD 97-10 check for the US universal loan identifier, a different identifier. BE\Vat, BE\Rrn, BE\Bis, FR\Nir and FR\Vat compare their mod-97 keys literally and accept only canonical keys.

**Open question.** A Belastingdienst statement of the btw-id's check computation and the range of its final pair. COST OF THE ACCEPTANCE (acceptance and rejection): three spellings per 97 canonical ones on that branch, about 3.1% more values; no corpus value exercises them. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-btw-provenance)

### nl-vat-checks

**CORROBORATED.** btw-id checks (pre-2020 elfproof weights [9,8,7,6,5,4,3,2]; post-2020 ISO 7064 MOD 97,10 over "NL"+number)

**Evidence.** BMF UID construction rules, November 2020 pp. 14-17, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly documents the parallel post-2020 VAT checks, including the NL prefix, decimal letter expansion, and canonical MOD-97 pair 02..98. It is an official cross-country witness, not a Belastingdienst formation publication. Belastingdienst (belastingdienst.nl) publishes only the visual format and directs users to VIES — no algorithm in those obtained issuer materials. The worked example NL000099998B57 is published by business.gov.nl (the KVK / Ministry of Economic Affairs portal, still official) — the checks reproduce it, but no primary text states the rule itself. Corroborating evidence: the published example NL000099998B57 (business.gov.nl, with the Belastingdienst as content partner); python-stdnum nl.btw (stdnum-js: one lineage), agreeing with 12 of the 14 committed nl-vat fixture verdicts (the other 2 are registered divergences); the 3 VIES-confirmed NL numbers in the reality corpus pass.

**Open question.** A Belastingdienst publication of the btw-id checksum (the ISO 7064 MOD 97,10 primitive is itself SOURCED; its application to the btw-id is what is corroborated). [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nl.md#nl-btw-provenance)

## `NO\Kontonummer`

### no-kontonummer-scope

**UNSOURCED.** Group 00 uses a settlement exception. Internal series can be subject to bank checks. No reserved generation domain was established.

**Evidence.** Bits documents settlement and internal groups. SEB specifies ordinary control applicability.

**Open question.** A competent specification for additional special account controls. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/no.md#no-kontonummer-provenance)

## `NO\Passport`

### no-passport-current-allocation-history

**UNSOURCED.** ACCEPTANCE: C plus two uppercase ASCII alphanumerics and six decimal digits in the historical ordinary subset; K and FG/FH/FJ/FL/FK classes are outside scope.

**Evidence.** Police October-2020-URL and January 2026 guides, actual fictional specimens, PRADO ordinary 2020 and distinct 2015 generation records inspected. Current C and middle-position facts do not establish an exhaustive 2026 width/tail grammar. The generic previous-guide URL returned 404; the explicit October 2020 URL was used.

**Open question.** Complete 2026 and older ordinary formation/allocation, class boundaries and personal reality evidence. COST: 1.296 billion lexical strings pass without assignment assurance; older eight-digit or other legitimate ordinary families can be refused. No arbitrary-length rule or personal lookup is introduced. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/no.md#no-passport-provenance)

### no-passport-historical-envelope

**CORROBORATED.** Historical 2020 ordinary C prefix, two uppercase ASCII letters/digits and six final decimals as the bounded nine-character composite envelope.

**Evidence.** PRADO NOR-AO-06001 explicitly gives ordinary 2020 AAANNNNNN composition. Actual Police guide at the October 2020 URL separately names ordinary C and permits letters/digits in the following two positions; CCC002251 specimen was visually read. Actual 2026 guide CGC001916 specimen fits but does not establish complete current tail allocation. Read 13 November 2026.

**Open question.** A complete explicit nine-character/six-final-decimal issuer specification covering the mixed middle branch and exact alphabet. COST: combining the historical composition with issuer range guidance broadens beyond the all-letter specimen branch; synthetic C00/C99 families can pass without allocated-series assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/no.md#no-passport-provenance)

## `NP\Nid`

### np-nid-allocation

**UNSOURCED.** The civil registration representatives report a check digit. No applicable equation or reserved test allocation was qualified.

**Evidence.** National Identity Card and Civil Registration Regulation 2077 rule 7, department FAQ, blank NIN field and the civil registrars’ interviews.

**Open question.** The issuer’s control algorithm, generation history and reserved test-number domain. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/np.md#np-nid-provenance)

## `NZ\BankAccount`

### nz-bank-account-scope

**UNSOURCED.** Bank and branch ranges and checksum transitions are period-specific. No reserved domestic bank generation domain was established.

**Evidence.** Inland Revenue specifies dated checksum selectors. Payments NZ maintains a changing routing register.

**Open question.** Dated authority evidence for additional bank or branch selectors. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nz.md#nz-bank-account-provenance)

## `NZ\Passport`

### nz-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every two-capital prefix and six-digit suffix in the receiving family.

**Evidence.** DIA dates selected two-letter series. The issued series overlap and provider rules diverge on single-letter history.

**Open question.** A complete ordinary allocation and edition table. Other families can be refused and unused series can match. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nz.md#nz-passport-provenance)

### nz-passport-two-letter-positions

**CORROBORATED.** Two uppercase ASCII letters and six ASCII digits in the New Zealand two-letter receiving family.

**Evidence.** New Zealand-specific verifier rules agree on these positions. The 2005 ordinary specimen exhibits the full EA field and DIA describes subsequent two-letter series. Receiving systems may share upstream validation.

**Open question.** An issuer positional and alphabet specification by ordinary edition, including the earlier single-letter forms. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/nz.md#nz-passport-provenance)

## `OM\Passport`

### om-passport-historical-decimal

**CORROBORATED.** Eight ASCII decimal digits.

**Evidence.** Two PRADO ordinary editions and independent assigned-number evidence in Royal Decree 110/2006.

**Open question.** The 1999 and 2005 ordinary editions have the historical decimal field. The 2014 biometric specimen alone leaves the assigned modern series open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/om.md#om-passport-provenance)

## `OM\Vatin`

### om-vatin-control

**UNSOURCED.** Accept the decimal and terminal-X forms without a control equation. Holder facets express possibilities.

**Evidence.** OTA VAT law, registration certificate, Fawtara rollout material and Peppol 0248/IBR-003-OM. The development oracle supplies only partial empirical weights.

**Open question.** An OTA control equation with full weights, terminal mapping and applicable periods. Mistyped controls and unassigned serials can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/om.md#om-vatin-provenance)

### om-vatin-terminal-position

**CORROBORATED.** The national envelope permits X only in the final position.

**Evidence.** OTA Fawtara input and 5,947 published rollout keys, Sohar International Bank, the Bank Muscat certificate and PINT-OM IBR-003-OM. The decimal invoice profile excludes X.

**Open question.** An exhaustive OTA position specification across registration periods. An unobserved historical form with X elsewhere would fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/om.md#om-vatin-provenance)

## `PE\Ce`

### pe-ce-scope

**UNSOURCED.** Older lettered serials, replacement-number continuity and other widths lack a qualified grammar. The permanent migration-register CUE is separate.

**Evidence.** Migraciones card regulations, historical card designs and current government field instructions.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in pe.ce. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pe.md#pe-ce-provenance)

## `PE\Cui`

### pe-cui-verifier

**UNSOURCED.** The supported DNI display suffix is discarded after lexical validation. A mismatched separately printed verifier can pass.

**Evidence.** RENIEC resolutions on the CUI and change of verifier alphabet, the DNIe data specification and historical DNI publications.

**Open question.** RENIEC arithmetic and a complete letter table for every supported DNI generation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pe.md#pe-cui-provenance)

## `PE\Passport`

### pe-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all nine-digit strings in the electronic lexical envelope.

**Evidence.** The stock audit does not equate its inventory column with the visual number. The electronic specimen and issuing guidance leave serial allocation and the 2010 ordinary grammar open.

**Open question.** Edition-specific allocation and historical rules. Unassigned numbers and unrelated nine-digit fields can match. Older issued forms may be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pe.md#pe-passport-provenance)

### pe-passport-electronic-positions

**CORROBORATED.** Nine significant ASCII decimal positions on the qualified ordinary electronic passport.

**Evidence.** Peralta specifies nine digits on the Migraciones electronic book. The consular specimen separates the passport number from the DNI. Danske Bank specifies nine digits for the named Peruvian passport field.

**Open question.** An issuer specification assigning the nine decimal positions to particular ordinary electronic editions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pe.md#pe-passport-provenance)

## `PE\Ruc`

### pe-ruc-allocation

**UNSOURCED.** A checksum-correct body can pass with an unallocated prefix or serial.

**Evidence.** SUNAT taxpayer guide illustrates 10, 15 and 20. T-Registro CAS includes 17. Its general receipt field has no prefix test.

**Open question.** An exhaustive SUNAT allocation definition for eleven-digit numbers across issuance periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pe.md#pe-ruc-provenance)

## `PH\Passport`

### ph-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all lexical matches without a series, document-class, allocation or status lookup.

**Evidence.** The historical serial ranges and the later document type PP do not define a universal series or a new national checksum. See the 2010 variants and DFA field guidance in ph.passport.

**Open question.** Complete issuer allocation and period boundaries. Unassigned numbers can pass and genuine unsupported families can be refused. There is no personal issued-population reality check. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ph.md#ph-passport-provenance)

### ph-passport-lexical-envelope

**CORROBORATED.** Historical biodata-page two-letter/seven-digit numbering and the 2016 letter/seven-digit/letter layout, represented in uppercase ASCII.

**Evidence.** The DFA 2024 implementing rules, section 46.1(5), identify the assigned field. Corroborating evidence: the Canadian IRB quotes the Keesing historical description https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=454508 and PRADO gives the 2016 ordinary model composition https://www.consilium.europa.eu/prado/en/PHL-AO-04001/index.html. A PRADO model identifier is separate from the printed number.

**Open question.** Issuer technical specifications by edition and full alphabet. Each layout admits 6.76 billion strings including unallocated series. Earlier or later formats outside these two shapes can be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ph.md#ph-passport-provenance)

## `PH\Pcn`

### ph-pcn-allocation

**UNSOURCED.** All sixteen-digit compact PCN values are accepted with no local allocation test.

**Evidence.** PSA/BSP card-security guidance and PSA system-integrator specification §6.2.2 identify the card token, distinct from the permanent PSN.

**Open question.** A public PCN-specific allocation or integrity specification. Unassigned tokens, inactive cards and same-width other tokens can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ph.md#ph-pcn-provenance)

## `PH\Tin`

### ph-tin-control

**UNSOURCED.** Any nine-digit BIR TIN body passes the lexical test.

**Evidence.** BIR RMC 58-91 names a check digit. RR 7-2012 and subsequent reporting instructions distinguish the TIN proper from the branch code.

**Open question.** A BIR equation and issuance exceptions. Substitutions and unallocated numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ph.md#ph-tin-provenance)

## `PK\Cnic`

### pk-cnic-allocation

**UNSOURCED.** All decimal region, family/serial and final positions are admitted within the 13-digit CNIC shape.

**Evidence.** The NADRA renewal guide illustrates an ending of 0. The Pakistan tax authority TIN sheet describes endings 1–9. The inspected sources do not qualify universal positional rejections or a CNIC check calculation.

**Open question.** NADRA allocation tables with applicable periods and exceptions including the illustrated zero ending. A complete lexical match can pass with unissued components. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pk.md#pk-cnic-provenance)

## `PK\Ntn`

### pk-ntn-control

**UNSOURCED.** Any decimal reporting suffix is accepted on the seven-digit NTN.

**Evidence.** FBR TRF-01, invoice guidance and State Bank reporting instructions document the suffix.

**Open question.** FBR issuance arithmetic and exceptions. An incorrect suffix can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pk.md#pk-ntn-provenance)

### pk-ntn-alphabet

**CORROBORATED.** Seven ASCII alphanumeric positions are accepted as the NTN body.

**Evidence.** FBR specifies seven-digit NTN registration. State Bank ITRS circular C1/2022 item 5 explicitly admits alphanumeric reporting, without enumerating series.

**Open question.** FBR all-period allocation and letter-position rules. Unallocated series and unrelated seven-character values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pk.md#pk-ntn-provenance)

## `PK\Passport`

### pk-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all lexical matches without a series, document-class, allocation or status lookup.

**Evidence.** DGI&P https://dgip.gov.pk/passport/ and the ordinary MRP and ePassport model records distinguish class and period. No complete series table or national check equation was established for the assigned number.

**Open question.** Complete issuer allocation and period boundaries. Unassigned numbers can pass and genuine unsupported families can be refused. There is no personal issued-population reality check. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pk.md#pk-passport-provenance)

### pk-passport-lexical-envelope

**CORROBORATED.** Uppercase ASCII representation of the two-letter/seven-digit passport number, distinct from the separate booklet serial.

**Evidence.** Corroborating evidence: PRADO labels the 2017 biodata field and gives its composition https://www.consilium.europa.eu/prado/en/PAK-AO-02004/index.html. The separate Pakistani PASTIC receiving form accepts two letters and seven digits and illustrates uppercase AB https://www.pastic.gov.pk/scientist/signup.aspx. Input tolerance on that form does not set the printed case.

**Open question.** Issuer alphabet and allocated series by model. The envelope accepts 6.76 billion lexical strings and can reject other genuine representations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pk.md#pk-passport-provenance)

## `PL\Krs`

### pl-krs-serial

**UNSOURCED.** Any ten-digit sequence passes, including unallocated numbers.

**Evidence.** The Ministry’s KRS regulations and the Council of Ministers’ Open Data Programme describe the serial field.

**Open question.** A period-specific issuer allocation or control rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pl.md#pl-krs-provenance)

## `PL\Passport`

### pl-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: any uppercase ASCII A-Z series pair followed by seven digits, including every final digit, without a qualified national checksum.

**Evidence.** Polish RDP 2018 official document register individualMarks states two-letter series/seven digits; DU2022 pos 2050 annex 1 printed p4 WZOR independently illustrates XX0000000. Microsoft Poland passport DLP says checksumYes but supplies no equation. Reviewed issuer register and legal model establish neither exact national-control orientation nor universal allocation. Read 13 November 2026.

**Open question.** Competent issuer checksum equation and applicability, exhaustive series alphabet and class/history rules. COST: 6.76 billion lexical strings pass; no national-control assurance and no imported ICAO checksum. Faker is lexical only. No personal issued-population existence service or real-holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pl.md#pl-passport-provenance)

### pl-passport-national-checksum

**UNSOURCED.** ACCEPTANCE: the qualified two-letter/seven-digit representation is FORMAT_ONLY; all ten final decimal digits remain eligible.

**Evidence.** Official RDP 2018 and 2022 models, DU 2022/2050 statutory model and Microsoft Poland passport DLP reviewed 13 November 2026. Microsoft marks Checksum Yes but gives no equation; the obtained competent material does not establish exact weights, orientation or generation applicability. ICAO MRZ controls are separate.

**Open question.** A competent national checksum specification naming the same passport serial and its applicable generations. COST: lexical values that would fail an applicable national control remain accepted; all ten final digits pass. No invented formula or MRZ control is imposed. Faker provides lexical syntax only, without national-control assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pl.md#pl-passport-provenance)

## `PL\Regon`

### pl-regon-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: all REGON 9/14 body combinations satisfying their sourced controls and embedded parent, including leading/all zeros, without register allocation filtering.

**Evidence.** GUS glossary/register pages, current Regulation 30 November 2015 section 12 with amendments, and GUS appBir251114o2.js named isRegonValid routine read 12 November 2026. The law makes the serial opaque; the executable publication supplies both controls. No allocation blacklist, historical control waiver or zero-only ban is inferred from unrelated storage envelopes.

**Open question.** Competent current and historical allocation evidence before restricting opaque serials. COST OF ACCEPTANCE: 100000000 nine-digit and 1000000000000 parent-valid fourteen-digit mathematical values; no number is asserted assigned or available. The two all-zero canonical strings are included. Published issuer evidence is bounded; broader historical/local-unit issuance coverage remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pl.md#pl-regon-provenance)

## `PL\Vat`

### pl-vat-person-possibility

**UNSOURCED.** The `person` facet on the NIP as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but the value cannot prove it belongs to a natural person)

**Evidence.** The NIP law (ustawa o zasadach ewidencji i identyfikacji podatników) assigns the NIP to natural persons carrying on business under Prawo przedsiębiorców and to entities alike (authority person=T), while forbidding the number from carrying "znaczenie" (significant character) — so by statute nothing in the ten digits distinguishes a natural person's NIP from a company's.

**Open question.** A Polish authority publication of a structural rule separating a natural person's NIP from an entity's — which the "no significant character" rule currently precludes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

## `PT\CitizenCard`

### pt-citizen-card-scope

**UNSOURCED.** The whole-document control does not independently verify the civil-number check digit. A general synthetic issuance range is unqualified.

**Evidence.** AMA gives the twelve-position specification. IRN and the 2024 statutory model distinguish card editions.

**Open question.** An issuing specification for additional card editions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pt.md#pt-citizen-card-provenance)

## `PT\Passport`

### pt-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: uppercase ASCII A-Z letter or pair followed by six decimal digits, without allocation or date inference.

**Evidence.** Current consolidated DL83/2000 arts 3/38-B, original DL19/2018 effective 15 March 2018 and DL138/2006 name electronic/temporary passports and establish current two-letter and earlier one-letter layouts. Statutes do not enumerate allocated alphabets. Current Justice/IRN and PRADO ordinary/temporary material were reviewed; serial images were inaccessible. Microsoft DLP independently describes the historical lexical representation. Read 13 November 2026.

**Open question.** Competent exhaustive letter allocation and pre-2006/class history. COST: 702 million lexical strings pass; unknown allocation can yield false positives. Uppercase ASCII is the supported representation, not proof every prefix was issued. Faker samples the current two-letter syntax only. No personal existence oracle or holder corpus is used; missing rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pt.md#pt-passport-provenance)

## `PT\Vat`

### pt-vat-no-category-whitelist

**UNSOURCED.** ACCEPTANCE: any first digit 1-9 and any two-digit prefix is accepted when the NIF check digit passes - no category whitelist (e.g. 400000008, 730000001, 920000002)

**Evidence.** The statutes allocate first digits and exclude no prefix: Decreto-Lei 14/2013 art. 4.º n.º 2 «O primeiro dígito da esquerda pode variar entre os algarismos 1 a 4», n.º 3 «Os algarismos iniciais «45» correspondem aos cidadãos não residentes…», arts. 11.º n.º 3 and 16.º n.º 2 «inicia-se pelo algarismo «7»»; the RNPC regime (Decreto-Lei 129/98, annex) art. 13.º n.º 2 «variando o primeiro dígito da esquerda entre os algarismos 5 e 9, com exclusão do algarismo 7», n.º 3 delegating the first-digit table to a Justice-ministry portaria that was not located. AT's 2019 note opens the 3-range; AT's SAF-T (PT) 1.04_01 types TaxRegistrationNumber as an integer 100000000-999999999; FS-TIN v7.00 gives «A numeric» for all nine positions. The popular whitelist (1,2,3,5,6,8; 45; 70-72, 74, 75, 77, 79; 90, 91, 98, 99) is in no primary text and contradicts art. 4.º n.º 2 for 4x; neither python-stdnum nor stdnum-js applies it.

**Open question.** An AT or IRN publication of allocated prefix ranges (the RNPC portaria table) stating that others are invalid. COST OF THE ACCEPTANCE (acceptance and rejection): 18,000,000 values outside the popular whitelist (20% of the 90,000,000 values PT\Vat accepts): 9,000,000 beginning 4 other than 45, 3,000,000 beginning 73, 76 or 78, 6,000,000 beginning 92-97; the 4x and 7x part lies in first digits the statute allocates, the 92-97 part depends on the unlocated portaria. Issued-number evidence: tests/Reality/corpora/pt-vat-issued.json holds 3 values, all beginning 5. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pt.md#pt-vat-provenance)

### pt-vat-nif-checkdigit

**CORROBORATED.** NIF check digit (11 - (sum of digits 1-8 weighted 9,8,7,6,5,4,3,2) mod 11) mod 11 mod 10

**Evidence.** BMF UID construction rules, November 2020 p. 18, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly states Portuguese VAT weights 9..2 and complements 10/11 to zero. This official cross-country document is an additional witness, distinct from the Wikipedia/Madeira lineage; an AT formation formula remains unlocated, so the grade stays CORROBORATED. Decreto-Lei 14/2013 art. 4.º n.º 1 and the AT's Nota informativa of 04.07.2019 say only that the last digit is «um dígito de controlo». The Madeira government validation guide the class docblock cited as [SOURCED] (upgraded 2026-07-21) reproduces Portuguese Wikipedia's NIF section word for word («Multiplique o 8.º dígito por 2, o 7.º dígito por 3, …»), and that section cites no source, so the two are one witness and neither is the AT. Corroborating evidence: python-stdnum pt.nif (stdnum-js: one lineage); Portuguese Wikipedia and its Madeira copy (one witness); the 3 VIES-confirmed numbers in tests/Reality/corpora/pt-vat-issued.json pass.

**Open question.** An Autoridade Tributária e Aduaneira publication of the NIF check-digit computation. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/pt.md#pt-vat-provenance)

## `PY\Cedula`

### py-cedula-scope

**UNSOURCED.** Historical and current serial ceilings, padding and exhaustive duplicate-letter allocation remain unresolved.

**Evidence.** Paraguayan police numbering history, Ministry of Interior identity field and government duplicate-number instructions.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in py.cedula. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/py.md#py-cedula-provenance)

## `PY\Passport`

### py-passport-ordinary-series

**CORROBORATED.** Uppercase A and six ASCII decimal digits.

**Evidence.** Paraguay’s Ministerio Público published two distinct 2024 ordinary PP biodata pages in separate reports.

**Open question.** Two ordinary Policía Nacional books issued in 2024 establish the represented A family. Earlier cédula-linked and K series and complete current allocation remain open. Unallocated values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/py.md#py-passport-provenance)

## `PY\Ruc`

### py-ruc-series

**UNSOURCED.** Unused or padded bodies can pass, and forms outside the supported SIFEN envelope can fail.

**Evidence.** RG 1551/2006, RG 79/2021 and 133/2023, SIFEN D101/D102 and its schema establish period-specific fields.

**Open question.** Dated DNIT assignment, recoding and significant-zero rules across periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/py.md#py-ruc-provenance)

## `QA\Passport`

### qa-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all eight-digit strings within the observed ordinary family.

**Evidence.** The Ministry and the three PRADO ordinary models do not give a complete serial schedule.

**Open question.** An issuing-authority series and control schedule. Unallocated numbers and unrelated identifiers can match and other editions can fall outside this envelope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/qa.md#qa-passport-provenance)

### qa-passport-eight-digits

**CORROBORATED.** Eight significant ASCII decimal positions observed on the 1999, 2006 and 2008 ordinary books.

**Evidence.** PRADO ordinary models QAT-AO-01001, 02001 and 03001 distinguish the passport number from the personal number and MRZ control. An April 2019 interview and the Danske Bank Qatar passport field independently describe eight digits.

**Open question.** A Ministry of Interior positional specification with ordinary booklet edition boundaries. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/qa.md#qa-passport-provenance)

## `RO\Cnp`

### ro-cnp-defunct-sector-cutoff

**UNSOURCED.** For county 48, v0.1.0 compatibility requires an eligible birth-date reading through 3 August 1979. A later fixed-century date, or no qualifying earlier reading for S=7/8, gives DefunctCounty.

**Evidence.** Romania’s 2016 and 2025 TIN sheets identify the Ministry-issued CNP and list district values in Annex 1.A. Both include 47 and omit 48. Decree 284/1979 reorganised Bucharest into six sectors. Annex 80 of the repealed HG 64/2011 methodology dates the reorganisation to 4 August 1979 in its account of civil-status register custody. HG 255/2024 art. 153(6)(a) describes the district of birth or of domicile/residence at assignment. These sources establish no birth-date cutoff for CNP code 48.

**Open question.** An issuing-authority account of whether, when and under what allocation rules CNPs with JJ = 48 were assigned. The compatibility boundary can admit unassigned values and reject undocumented historical assignments. No public personal-number existence check is available. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-cnp-provenance)

### ro-cnp-checksum

**CORROBORATED.** checksum control key 279146358279 (weights [2,7,9,1,4,6,3,5,8,2,7,9], remainder 10 → 1)

**Evidence.** ANAF’s D112 form (https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D112_XML_2026_0726_070926.pdf) labels cnp_asig “CNP / NIF”. Its Functii.validateCNP applies weights 279146358279 and maps remainder 10 to 1. ANAF uses the CNP for reporting. The CNP’s population-register issuer is MAI. HG 295/2021 art. 18(6) and MAI identify a computer-assigned check digit (“atribuită de calculator”). The issuer sites, legislatie.just.ro and the Romanian TIN sheet provided no MAI formation equation. DG TAXUD Functional Specifications – TIN Algorithms v7.00, 22 November 2024, records Romania as “Not publicly available” for its TIN check digit (https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en). A CySEC-hosted ESMA annex, the Romanian Wikipedia “Cifră de control” article and python-stdnum ro.cnp (also followed by stdnum-js) give the same rule. Their independence is unestablished. ANAF supplies official corroboration. An MAI formation source remains the gap.

**Open question.** A primary regulatory text (a Monitorul Oficial order fixing the CNP structure) — none has been located. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-cnp-provenance)

## `RO\CodPostal`

### ro-cod-postal-bucharest-prefix

**CORROBORATED.** Six-digit Bucharest sector branches 01 through 06.

**Evidence.** Postal operator sector examples, national formation table and UPU Romania sheet.

**Open question.** Other routed localities can share prefixes. No sector or address assignment is returned. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-cod-postal-provenance)

## `RO\Nif`

### ro-nif-no-checkdigit

**UNSOURCED.** ACCEPTANCE: NIF parsing remains format-only (9000 plus nine decimal digits), without enforcing the checksum now read in ANAF forms

**Evidence.** ANAF D112_XML_2026_0726_070926.pdf (7 September 2026), https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D112_XML_2026_0726_070926.pdf, has a 13-cell cnp_asig field captioned "1.CNP / NIF" whose exit event calls Functii.validateCNP. That published function includes first digit 9, multiplies the first 12 digits by 279146358279 and maps remainder 10 to 1. ANAF D300_v12.0.2_12022026.pdf (12 February 2026), https://static.anaf.ro/static/10/Anaf/Declaratii_R/AplicatiiDec/D300_v12.0.2_12022026.pdf, independently contains isCnpNif with an explicit leading 9 branch and the same arithmetic; its main cif field is limited to 10 characters, so that branch is corroboration rather than proof of a usable NIF field. The jurisdiction TIN sheet separately supplies the exact 9000 prefix. Its table specimen ending 789 conflicts with both the deployed equation and its certificate specimen ending 785. The Faker selects the deployed-form checksum subset. The parser accepts every decimal tail and reports no corroboration, so roughly ten times the formed subset remains admitted. This is a declared acceptance policy pending a separately sourced validation decision, not a claim that no checksum is published. No personal existence or synthetic-number authority query was made. See ro.nif for exact forms, field/function identity and the inconsistent specimens.

**Open question.** A separate validation decision reconciling the published ANAF form arithmetic with the conflicting jurisdiction table, including issued-number verification limits for personal identifiers. Formation evidence is now available; its existence alone does not change this parser policy. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-nif-and-district-codes)

## `RO\Onrc`

### ro-onrc-legacy-presentation

**CORROBORATED.** County spelling uses one or two digits and the year uses two or four. Other historical spellings can be rejected.

**Evidence.** Historical register norms, 1993 Gazette and an ONRC-hosted merger filing show the fields and punctuation.

**Open question.** A complete period-specific ONRC interchange grammar. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-onrc-provenance)

### ro-onrc-office-allocations

**UNSOURCED.** Unused legacy offices or impossible historical years can pass.

**Evidence.** ONRC defines the office field and migration. The historical norms describe the office responsible.

**Open question.** An exhaustive, dated office and year allocation table. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-onrc-provenance)

## `RO\Passport`

### ro-passport-allocation

**UNSOURCED.** ACCEPTANCE: every string in the numeric envelope, without prefix, allocation, nonzero or national checksum restrictions.

**Evidence.** DGP 2019 extract, Microsoft DLP definition, current HG557/2006 and HG677/2025 and PRADO Romanian passport generations reviewed 13 November 2026. No complete issuer serial allocation or national-control equation established in this bounded material. Microsoft detector ChecksumNo does not prove absence of issuer controls. ICAO position 10 is separate from the illustrated national number; no automatic stripping, padding or document-class inference.

**Open question.** Competent allocation/control rules with independently qualified applicability. COST: all 1.1 billion numeric representations pass, including zeros; nine-digit LEXICAL_ONLY Faker samples 1 billion possibilities and can coincide with issued numbers. No assignment, nonassignment, authenticity, ownership, uniqueness, status or travel guarantee. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-passport-qualification)

### ro-passport-numeric-envelope

**CORROBORATED.** Qualified nonexhaustive FORMAT_ONLY representation: eight or nine bare ASCII decimal digits, preserving every leading zero.

**Evidence.** DGP 2019 Personalizarea documentelor de calatorie, printed 17, illustrates national number 050000028 and separately MRZ control 9. Microsoft Romania passport number explicitly describes eight/nine digits without spaces/delimiters for DLP; visible update 19 August 2024, metadata 13 September 2023. HG557/2006 consolidated 22 August 2025, HG677/2025 and PRADO generations supply class/history context, not exhaustive numbering. Read 13 November 2026. Corroborating evidence: DGP published illustration supports nine digits; Microsoft technical definition is the sole explicit eight-digit witness. stdnum-js cites Microsoft and is not a second independent witness.

**Open question.** A competent issuer formation specification separately qualifying widths, alphabet, periods and document classes. COST: 100 million eight-digit plus 1 billion nine-digit strings accepted; broader archival or alternative forms can be excluded by this partial capability. No personal existence oracle or issued-population corpus is used; false-negative reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-passport-qualification)

## `RO\Vat`

### ro-vat-person-possibility

**UNSOURCED.** The `person` facet on the CIF/CUI as a per-value possibility, not a fact (Person is in the maximal set of this type, so a person scope finds the type, but the value cannot prove it belongs to a natural person)

**Evidence.** Codul fiscal art. 316-317 assigns a VAT registration code (cod de înregistrare în scopuri de TVA) to a natural person carrying on independent activity (PFA) as well as to entities (authority person=T), but publishes no structural rule separating the two — the CUI is a plain sequence, so the value cannot prove a natural-person holder. The authority issues the code to natural persons as well, so a company CUI surfaces under a person scope, as a possibility.

**Open question.** An ANAF publication of a structural rule distinguishing a PFA/natural-person CUI from a company CUI — at which point Person could be modelled as a per-value BranchFaceted fact. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

## `RS\Jmbg`

### rs-jmbg-scope

**UNSOURCED.** The historical federal instruction gives the MOD 11 weights and exception handling. The modern act names MOD 11 without a universally qualified weight table.

**Evidence.** Serbian personal-number legislation, implementing regulation and federal instruction 36/77.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in rs.jmbg. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/rs.md#rs-jmbg-provenance)

## `RS\Passport`

### rs-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every nine-decimal string in the sourced ordinary-passport representation, retaining zeros without an initial-digit or checksum restriction.

**Evidence.** Official consolidated passport-model regulation Articles 1, 5 and 8 directly name the passport number and nine digits. The 2026 application date is 1 July 2026; transitional clauses retain 2008/2016 documents until expiry. PRADO SRB-AO-01001 independently identifies the ordinary 2008 model. Read 13 November 2026.

**Open question.** Complete allocation, pre-2008/exceptional-class formation and personal reality evidence. COST: one billion lexical strings, including all-zero and overlapping diplomatic/service numbers, pass without assignment or class assurance. No public existence oracle or holder corpus was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/rs.md#rs-passport-provenance)

## `RU\Inn`

### ru-inn-allocation

**UNSOURCED.** Arithmetic-valid unassigned tax indexes and serials may pass.

**Evidence.** FTS instructions distinguish historical office codes and current directorate and index assignments.

**Open question.** A dated FTS allocation specification across holder classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-inn-provenance)

### ru-inn-person-first-control

**CORROBORATED.** The first personal control uses ten weighted digits reduced modulo eleven then ten.

**Evidence.** A Moscow receiving order supplies the personal equation. FTS confirms continuity of formation.

**Open question.** The FTS personal coefficient specification and safe reality witnesses. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-inn-provenance)

### ru-inn-organisation-control

**CORROBORATED.** The organisation control uses nine weighted digits reduced modulo eleven then ten.

**Evidence.** A Moscow receiving order, FTS continuity guidance, an FTS-hosted judgment and a Bank of Russia specimen.

**Open question.** The complete FTS national coefficient specification across periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-inn-provenance)

### ru-inn-person-second-control

**CORROBORATED.** The second personal control uses eleven weighted digits including the first control.

**Evidence.** A Moscow receiving order supplies the second equation. FTS confirms continuity of formation.

**Open question.** The FTS personal coefficient specification and safe reality witnesses. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-inn-provenance)

## `RU\Ogrn`

### ru-ogrn-allocation

**UNSOURCED.** EGRUL year, region and record sequence remain allocation-opaque.

**Evidence.** Finance Ministry Orders 25n and 165n define the fields and control. They do not establish all historical allocations.

**Open question.** Historical FNS year, region and annual registration assignments. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-ogrn-provenance)

## `RU\Passport`

### ru-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every nine-ASCII-decimal international series-plus-number, without internal-passport series bans; illustrative 62 plus seven decimal Faker draws only.

**Evidence.** Actual official Dubna MFC RTF copies of MVD996(31 December 2019), Annex 9 section 16.1.2, and MVD186(31 March 2021), Annex 12 section 2, expressly name international passports and a single nine-digit series-plus-number. Independent official Novo MFC186 PDF table read visually. Electronic and non-electronic scopes are separate; MRZ position 10 is a separate control. MVD715 future 31 March 2027 replacement is not applied early; historical MID2114 is not treated as current. Read 17 November 2026.

**Open question.** Complete international series/serial allocation and all archival/exceptional classes. COST: one billion strings including zero/unallocated series can pass; ten-digit domestic passports are not this identifier. No domestic first-digit/region prohibition or national-check equation is imported. Personal reality evidence is missing; illustrative 62 Faker has no allocated-series, issuance or nonassignment assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-passport-provenance)

### ru-passport-international-lexical-envelope

**CORROBORATED.** Nine ASCII decimal positions representing the complete international series plus number, with MRZ control separate.

**Evidence.** MVD996 Annex 9 section 16.1.2 and MVD186 Annex 12 section 2 explicitly give a single nine-digit series-plus-number; authority-authored RTFs actually acquired from official Dubna MFC, and 186 independently from Novo MFC as a visually checked PDF. Central-original retrieval timed out; copies are not misrepresented as the central original. Ordinary five-/ten-year context separately checked in regionalMFC and PRADO. Read 17 November 2026.

**Open question.** Central-original acquisition, exact exhaustive ASCII allocation and historical/exceptional applicability. COST: one billion decimal strings pass, including unknown/zero series and serials. The rules source complete-number width, not merely MRZ field capacity; personal reality evidence remains unavailable. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ru.md#ru-passport-provenance)

## `SA\NationalId`

### sa-national-id-scope

**UNSOURCED.** The full terminal check equation and its historical applicability remain unqualified.

**Evidence.** SAMA Appendix C distinguishes the citizen, resident and other classes. NHIC IS0001 describes an incomplete check computation.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in sa.national_id. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sa.md#sa-national-id-provenance)

## `SA\Passport`

### sa-passport-ordinary-series

**CORROBORATED.** Uppercase G or H followed by six ASCII digits.

**Evidence.** Two historical Saudi ordinary biodata pages reproduced in Companies House filings show G and H. Danske Bank specifies one letter and six digits for the Saudi passport number.

**Open question.** The printed 2006 and 2008 families are qualified. Electronic books and other historical series remain outside the contract. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sa.md#sa-passport-qualification)

## `SC\Tin`

### sc-tin-scope

**UNSOURCED.** The issuer confirms a checksum but its position and arithmetic remain unqualified. All final digits pass lexical validation.

**Evidence.** Revenue Commission jurisdiction response, registration brochure and return guidance.

**Open question.** Dated issuer formation rules resolving the remaining limits in sc.tin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sc.md#sc-tin-provenance)

## `SE\Orgnr`

### se-orgnr-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: every ten-digit organisation-shaped value with third digit 2..9 and the issuer MOD10 control, without group-prefix or allocation filtering.

**Evidence.** SFS 1974:174 through 2019:851 sections 1-5, Skatteverket 2026 guidance and actual OCR calculator v1.0.6 named organisation routines, PISA field list v2 dated 15 January 2020, and Bolagsverket organisation-number guidance read 12 November 2026. These qualify identity/control/presentation, not an exhaustive current or historical legal-form/allocation whitelist.

**Open question.** Competent universal allocation constraints and historical coverage before narrowing group prefixes. COST OF ACCEPTANCE: 800000000 mathematical cores, including 80000000 starting 0. An allocated organisation, exact legal form, business status or entitlement is never inferred. Issuer-self reality specimens cover a bounded population only; GD and other contextual taxpayer purposes cannot be distinguished by these digits alone. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-orgnr-provenance)

## `SE\Passport`

### se-passport-alphabet-allocation

**UNSOURCED.** ACCEPTANCE: every nine-character uppercase ASCII alphanumeric string alongside historical eight-digit strings; no invented positional, prefix, zero or checksum restrictions.

**Evidence.** Actual archived primary Police announcement and independently viewed 2012/2022 Police specimens establish widths/category and example fields. PRADO and Police-owned2022 article distinguish ordinary passports; Inera 8-10 is a service input envelope. None of the obtained material states complete modern positions or allocating series. Pinned JS two-letter restriction is not adopted. Read 13 November 2026; se.passport.

**Open question.** Competent complete current and historical positional and allocation rules. COST: 36^9+10^8 lexical strings pass, potentially including unallocated or unissuable shapes. Faker samples only illustrated XA plus seven digits, with no allocation assurance. No personal issued-population oracle or holder corpus is used; rejecting-rule reality coverage remains open. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-passport-provenance)

### se-passport-uppercase-alphabet

**CORROBORATED.** Exact uppercase ASCII alphanumeric representation for the nine-character modern lexical envelope, without case or Unicode normalization.

**Evidence.** Archived Police 17 November 2021 announcement explicitly names the eight-digit to nine-alphanumeric transition; downloaded issuer security sheets show 59000001 and XA0000001. The specimens corroborate uppercase ASCII representation, not a complete alphabet or equivalence transformation. PRADO ordinary generations and Inera manual-check input envelope reviewed 13 November 2026. se.passport.

**Open question.** Competent complete modern issuing alphabet and source-qualified normalization rules. COST: all 36 uppercase ASCII letters/digits are admitted at every modern position; some may never be issued, and other representations could be excluded. No allocated-string or exhaustive-history claim follows. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-passport-provenance)

## `SE\Personnummer`

### se-personnummer-century

**CORROBORATED.** The "most recent non-future century" resolution of a 2-digit year (short form), and the inheritance of the personnummer `+`/`-` centenarian marker by the samordningsnummer

**Evidence.** For the separate Luhn control, SKV 704 has a "Beräkning av kontrollsiffra" section stating "Kontrollsiffran bestäms enligt den s.k. modulus-10-metoden med vikterna 1 och 2", with the full worked calculation. What remains unsourced is the century policy: SKV 704 and SKV 707, folkbokföringslagen §18 and the 2022 coordination-number law were read in full, and none states how to resolve a 2-digit year; SKV 707 additionally contains no occurrence of bindestreck, plustecken or 100 år, so the `+` rule is statutory for the personnummer and merely mirrored for the samordningsnummer. Corroborating evidence: python-stdnum se.personnummer (stdnum-js: one lineage), agreeing with 23 of the 25 committed se-personnummer fixture verdicts (the other 2 are registered divergences); no published short-form example decides between centuries.

**Open question.** A Skatteverket statement of the short-form century resolution, and of whether the `+` marker applies to a samordningsnummer. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-personnummer-provenance)

### se-personnummer-separators

**UNSOURCED.** The acceptance of `+`/`-` separators inside the 12-digit form

**Evidence.** SKV 704 and SKV 707 show the 12-digit form as digits only in every example but state no rule; neither contains a sentence forbidding a separator there. Inferring a prohibition from an example is precisely the failure these rules exist to prevent, so the input relaxation is DECLARED rather than converted into a rejecting rule. The documented storage centuries 18/19/20 ARE stated and are enforced.

**Open question.** A Skatteverket statement of the permitted characters in the 12-digit storage form. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-coordination-date-domain)

## `SE\Samordningsnummer`

### se-samordningsnummer-individnummer-000

**UNSOURCED.** ACCEPTANCE: an individual number of 000 is accepted

**Evidence.** Lag (2022:1697) om samordningsnummer, 2 kap. 8 § (riksdagen.se, ändrad t.o.m. SFS 2026:1455): "Därefter anges ett tresiffrigt individnummer, som är udda för män och jämnt för kvinnor, samt en kontrollsiffra." — three digits, no range. Förordning (2023:363), SKVFS 2023:6/2024:6, Skatteverket's samordningsnummer pages (Swedish, English, for requesting authorities), Rättslig vägledning 2026.14 ("ett tresiffrigt individnummer"), Navet Allmän beskrivning v4.6, XML-struktur v6.1, Teknisk beskrivning v5.5 and Exempel v1.2, and the OECD and DG TAXUD sheets give no range either. The documents that name the samordningsnummer and say "001-999" are SKV 707 (removed: Skatteverket's page "Broschyren har blivit webbsidor"), SKV M 2010:3 (not applied from 18 June 2021, SKV M 2021:9) and prop. 1997/98:9 (the digits "kan" be taken from 001 to 999, under the repealed 18 a §). Rättslig vägledning 2026.14 states 001-999 for the PERSONNUMMER's födelsenummer, a different identifier. Skatteverket's 4,088 test samordningsnummer use individual numbers 238 and 239 only, so they cannot test the rule. Cost: one value in 1,000 per birth time and sex that Skatteverket may never assign is accepted.

**Open question.** A current Skatteverket or statutory statement of the samordningsnummer's individual-number range. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-samordningsnummer-provenance)

### se-samordningsnummer-separators

**UNSOURCED.** The acceptance of a `+` separator (read, as for the personnummer, as one century older) and of `+`/`-` separators inside the 12-digit form

**Evidence.** SFS 2022:1697 2 kap. 8 § takes over only the storage and "närliggande dag" paragraphs of the personnummer rule, never the paragraph that turns the separator into "+" in the year the holder turns 100; Skatteverket's samordningsnummer page shows only "-". SKV 270 utg. 14 (2025-11-05) tells filers to write the 12-digit form with no -/+ sign, as an instruction for that filing channel rather than a rule of the identifier. Nothing permits or forbids either separator, so the relaxation is DECLARED rather than turned into a rejecting rule. Cost: a "+" short form resolves one century older, as a personnummer would, and a separator inside the 12-digit form is ignored.

**Open question.** A Skatteverket statement of the separators a samordningsnummer may carry. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-samordningsnummer-provenance)

### se-samordningsnummer-future-year

**UNSOURCED.** The year-granularity future-date comparison on the administrative (non-calendar) branch

**Evidence.** Navet publishes the field ranges (MM = 00-12, DD = 60-91) and nothing about how to resolve a number that carries no calendar date. Choosing the most recent non-future YEAR for those forms is a library policy, labelled as such. The branch itself is sourced (Navet) and reality-gated (192 of Skatteverket's 4,088 published test coordination numbers are not real dates).

**Open question.** A Skatteverket statement of how an incomplete coordination-number date resolves. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/se.md#se-coordination-date-domain)

## `SG\Fin`

### sg-fin-scope

**UNSOURCED.** The exact per-series letter domain and calculation remain unqualified for implementation.

**Evidence.** ICA documents the introduction of M and continuity of F/G. IRAS and MOM identify the holder context and terminal control.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in sg.fin. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-fin-provenance)

## `SG\Nric`

### sg-nric-scope

**UNSOURCED.** The exact per-series letter domain and calculation remain unqualified for implementation.

**Evidence.** ICA and IRAS distinguish the NRIC and FIN fields. IRAS identifies the MHA checksum specification.

**Open question.** A competent allocation or test-domain specification covering the unresolved scope in sg.nric. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-nric-provenance)

## `SG\Passport`

### sg-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all suffix combinations within the qualified E and K representations.

**Evidence.** ICA distinguishes the pre-biometric identity-linked number from the BioPass number. Its introduction, K trial and 2017 specimens establish no complete allocation or suffix-control schedule.

**Open question.** Issuer series, suffix restrictions and edition history. Unallocated values can match and other families can be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-passport-provenance)

### sg-passport-k-series

**CORROBORATED.** The October 2017 K series has seven ASCII digits between K and an uppercase ASCII letter.

**Evidence.** PRADO SGP-AO-05001 describes ANNNNNNNA on the biodata card. ICA identifies the K series and its 2017 specimen labels the visual passport number. PRADO is a document-examiner witness.

**Open question.** An ICA positional and alphabet specification for all K-series releases. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-passport-provenance)

## `SG\Uen`

### sg-uen-check-letter

**UNSOURCED.** All 26 uppercase final letters are admitted in the supported UEN layouts.

**Evidence.** ACRA describes the generated suffix. MOF, IRAS and LTA name the check letter but the acquired specifications do not qualify a universal calculation.

**Open question.** An issuing-authority calculation for each UEN family, with historical exceptions. Nonmatching check letters can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-uen-provenance)

### sg-uen-other-layout

**CORROBORATED.** The other-entity UEN layout accepts initial R, S or T and an alphanumeric second entity-type position.

**Evidence.** MOF and IRAS publish the UEN families. LTA and BCA implementation guidance expands the eras and entity positions. The receiving-agency specifications share the national administrative context.

**Open question.** An issuing-agency specification with era and entity-type alphabets for all periods. Legitimate exceptions could fail the shape and unassigned categories can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sg.md#sg-uen-provenance)

## `SI\Emso`

### si-emso-century

**CORROBORATED.** Year-band century split (`<800` → 2000s, else 1000s) in the 3-digit year field

**Evidence.** The obtained Slovenian instruments state the EMŠO's field layout but not the century convention for the 3-digit year; the `<800` split is corroborated by Wikipedia's JMBG/EMŠO description and by python-stdnum, and reproduces the published examples. Corroborating evidence: Wikipedia's JMBG/EMŠO description; python-stdnum si.emso (stdnum-js: one lineage), agreeing with 13 of the 15 committed si-emso fixture verdicts (the other 2 are registered divergences); the published examples reproduce.

**Open question.** A Slovenian primary text stating the century convention for the EMŠO year field. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/si.md#si-emso-provenance)

## `SI\Maticna`

### si-maticna-unit-allocation-unchecked

**UNSOURCED.** ACCEPTANCE: each ordinary checksum-valid seven-digit entity core with all 000..999 or A00..Z99 unit references, without allocation/count checks.

**Evidence.** Decree 30/2019 arts 10–11 defines the ordinary formation. ZPRS-2 arts 55–57 continues its transitional application. The 1995 decree arts 23–24 retains earlier assignments and identifies a separate regime for the former workshops register. The AJPES C10 schema, reporting instructions and developer specimens identify the field, shorthand and branch forms. The AJPES PRS extract dated 2026-12-01 contains 92 letter-unit forms. The complete issued alphabet and sequence remain unqualified.

**Open question.** COST OF ACCEPTANCE: 3,600 suffixes per ordinary entity core, including unallocated references. Non-ASCII and historical letter coverage remain open. The ordinary checksum also rejects genuine PRS identifiers: 6,689 of 295,036 distinct numbers in the 2026-12-01 AJPES extract. The extract does not identify the allocation regime of each row. Historical coverage requires a sourced calculation and a reliable way to distinguish the cohort. Native generation uses only the ordinary entity form ending in 000. Branch count and status remain unverified. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/si.md#si-maticna-provenance)

## `SI\Passport`

### si-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all A-Z second-letter choices and all seven-digit bodies within the corroborated ordinary lexical representation.

**Evidence.** Current 2026 announcement/images, current blank official form, Interior Ministry 2024 response and Microsoft technical detector reviewed 13 November 2026. PB/PL examples do not justify a prefix allowlist, full alphabet allocation, national checksum or exhaustive current coverage.

**Open question.** Complete issuer allocation, historical/class grammar and personal issued-population reality coverage. COST: arbitrary matching strings are not guaranteed issued; out-of-contract valid historical/current shapes can be refused. No personal service or holder corpus was queried. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/si.md#si-passport-provenance)

### si-passport-lexical-envelope

**CORROBORATED.** P followed by one uppercase Latin ASCII letter and seven decimal digits; a corroborated lexical contract, not comprehensive current issuance.

**Evidence.** Microsoft explicitly documents P plus another letter and seven digits. Interior Ministry 18 November 2024 response names ordinary PB0000000 separately from diplomatic DB/service SB and states nine alphanumeric positions; actual 29 May 2026 issuer article photos show ordinary PL1234571 dated 1 June 2026. Specimens corroborate compatibility, not a full allocation law.

**Open question.** Competent full positional issuing specification and generation applicability. COST: 260 million lexical strings pass, including potentially unallocated series; current specimen compatibility does not establish every 2026 issue or historical class. Other well-issued forms may be refused. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/si.md#si-passport-provenance)

## `SI\Vat`

### si-vat-person-possibility

**UNSOURCED.** The `person` facet on the davčna številka as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but the value cannot prove it belongs to a natural person)

**Evidence.** FURS/OECD state the davčna is "the identification sign, which defines the taxpayer (individuals and legal entities)" (authority person=T), i.e. one eight-digit form for both holder classes, and publish no structural rule separating them — the seven-digit base plus check digit is a plain sequence, so nothing in the value distinguishes a natural person's davčna from an entity's.

**Open question.** A FURS publication of a structural rule separating a natural person's davčna številka from a legal entity's — at which point the facet becomes a per-value BranchFaceted fact. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

### si-vat-checksum

**CORROBORATED.** davčna checksum, weights [8,7,6,5,4,3,2] over 7 digits, 11 − (Σ mod 11); remainder-0 handling

**Evidence.** BMF UID construction rules, November 2020 p. 28, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, explicitly gives VAT weights 8,7,6,5,4,3,2: complement 10 maps to zero, complement 11 is invalid. This resolves the old forum conjecture against an official cross-country document; an FURS formula remains unlocated and the grade remains CORROBORATED. FURS (fu.gov.si) and the OECD Slovenia TIN sheet confirm "8 digits, first ≠ 0, module 11" but not the weight vector or edge cases; the governing Pravilnik (Ur. l. RS 24/15, in force since 2015-04-18; it replaced the Pravilnik of Ur. l. RS 31/05, no longer in force) is purely procedural (0 hits for "kontroln"/"modul" in either text). A non-primary 2001 forum post had prompted a remainder-0 question; the BMF VAT table now corroborates the implemented exception. Corroborating evidence: python-stdnum si.ddv (stdnum-js: one lineage), agreeing with all 10 committed si-vat fixture verdicts; the 2 VIES-confirmed SI numbers in the reality corpus pass.

**Open question.** A FURS technical publication of the davčna checksum (and its remainder-0 rule). [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/si.md#si-vat-provenance)

## `SK\Ico`

### sk-ico-control

**UNSOURCED.** Accept supported national and organizational-unit bodies without a universal check-digit rejection.

**Evidence.** RPO quality rule BP_SU_RPO_003 names ADDO modulo 11 for its measured population. Ministry register guidance and NBS fields distinguish historical shortened inputs and extended unit IČOs.

**Open question.** Independent Slovak coefficients, remainder mapping and issuing-class and period scope. A bad final digit can pass. Importing the Czech equation could reject historical or unit references. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sk.md#sk-ico-provenance)

## `SK\Passport`

### sk-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: B plus seven decimal positions, including all-zero tails, solely as a historical ordinary subset.

**Evidence.** Ministry 2007 procurement, Ministry 2008 booklet and PRADO 2008/2014/17 September 2024 generation identities reviewed. General L7, LL6 and LL7 detector families were separately considered but not qualified as complete issuing rules.

**Open question.** Complete current 2024 and other historical/class formation, allocation and personal reality coverage. COST: 10 million B-tail strings pass without assignment assurance; non-B or other-width legitimate passports may be refused. No class/status inference or personal lookup is added. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sk.md#sk-passport-provenance)

### sk-passport-historical-decimals

**CORROBORATED.** Seven ASCII decimal positions following the sourced historical ordinary B prefix.

**Evidence.** Ministry 2007 purchase-contract Annex 4 section 1.4 names standard passport and Bxxxxxxx. Its x placeholders are interpreted as decimal positions using the independently viewed 2008 ordinary specimen and Microsoft letter/seven-digit detector. The specimen extraX is not removed or generalized; read 13 November 2026.

**Open question.** An explicit issuer decimal/alphabet rule for this dated B family. COST: the decimal-tail interpretation is corroborated, not a complete primary allocation specification; other alphabets and families remain outside this historical scope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sk.md#sk-passport-provenance)

## `SK\Vat`

### sk-vat-no-checkdigit

**UNSOURCED.** ACCEPTANCE: any ten-digit body is valid — no check digit is applied to the IČ DPH at all

**Evidence.** BMF, Member-State-authorised UID construction rules, November 2020, https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf, p29, explicitly names "SK - Slowakische UID" and gives first digit 1..9, third digit 2/3/4/7/8/9, and whole-number divisibility by 11. Its introduction says the Member States authorised publication under bilateral agreements. This sources the historical-compatible Faker subset. It does not establish exhaustive applicability to every accepted/current/historical VAT number. Current Finančna sprava kv_dph_2025.xsd specifies SK plus 10 digits; the e-kasa specification names IcDph but prints a non-mod11 illustrative value; FS-TIN Slovakia 2 is a different identifier (DIČ) and says structure-only. The existing parser therefore still accepts every 10-digit body with no checksum. All 353821 register numbers previously examined satisfy mod11, which is corroboration, not proof of a universal rejection rule.

**Open question.** Issuer clarification of the exhaustive applicability of the published formation rule, including the conflicting e-kasa example and any historical or administrative branches, before any validation tightening. Cost: syntax-only parsing admits roughly eleven times the mod11 subset, plus values outside the historical position ranges. VIES reports whether a complete VAT number is registered for intra-EU transactions at the time of the check. A negative result can reflect pending registration or activation. It cannot prove that a number was never issued or establish a structural rule. If the service is unavailable, the status remains unknown. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sk.md#sk-vat-authority-syntax-no-checkdigit)

### sk-vat-person-possibility

**UNSOURCED.** The `person` facet on the IČ DPH as a per-value possibility, not a fact (Person is in the maximal set of this type, so a person scope finds the type, but the value cannot prove it belongs to a natural person)

**Evidence.** A natural person can be an IČ DPH VAT payer (§4 zákona č. 222/2004 Z. z.; authority person=T), but the Slovakia TIN sheet does not name the IČ DPH as a TIN (authority tax=SILENT) and no source states any structural rule on the ten-digit form — so nothing in the value distinguishes a natural-person payer from an entity. Every IČ DPH surfaces under a person scope, as a possibility.

**Open question.** A Finančná správa SR publication of a structural rule separating a natural-person IČ DPH from an entity's, or of the IČ DPH's status as a personal TIN. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/development/architecture.md#registry-and-detection)

## `SM\Coe`

### sm-coe-allocation

**UNSOURCED.** An SM-prefixed numerical field can be unallocated or represent an operator lacking authorisation to trade.

**Evidence.** 2024 operating authorisation decree, jurisdiction TIN sheet, Finance Secretariat invoice specification and HUB-SM guidance.

**Open question.** Authoritative historical allocation limits and exceptional uses, including the zero value. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sm.md#sm-coe-provenance)

## `SM\Passport`

### sm-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: every O-six-decimal representation without universally imposing the 2014 starting serial on unqualified historical allocation; Faker interval 100001..999999 only.

**Evidence.** Actual Parliament and official AGID copies of Decree 12/2014 Article 8 state ordinary seven-character progressive numbering from capital O100001, visually checked against misleading web extraction 0. Article 17 preserves earlier issued books; Article 20 legal effect 10 February 2014 differs from PRADO first issue 1 February 2014. PRADO 2004/2006/2014 and official 2014 introduction reviewed 17 November 2026. No exhaustive older allocation, rollover or national-control equation qualified.

**Open question.** Complete earlier/current allocation, exceptional classes, rollover and personal reality evidence. COST: one million O-six strings pass including 100001 values below the stated 2014 start; this is a FORMAT_ONLY envelope, not an issuance grammar. Unknown historical forms can be refused. Faker one draw 100001..999999 stays inside the sourced lexical progression without asserting allocation or nonassignment. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sm.md#sm-passport-provenance)

### sm-passport-ordinary-lexical-envelope

**CORROBORATED.** Uppercase ASCII O followed by six decimal digits, an allocation-agnostic seven-character ordinary representation.

**Evidence.** Decree 12/2014 Article 8 explicitly names ordinary-passport numbering, seven characters progressive from capital O100001. Actual Parliament PDF, AGID copy, both actual layout extracts and rendered Article 8 were read 17 November 2026. Corroborating evidence: Parliament and AGID carry the same legal-text lineage. Exact O-six lexical envelope is derived from the sourced construction; PRADO model IDs/external references and misleading web extraction 0 are not additional number witnesses.

**Open question.** Complete issuer alphabet, progression and rollover applicability for every generation. COST: one million O-six representations pass without allocation certification, and genuine other historical/class forms can be refused. This is a bounded FORMAT_ONLY representation rather than a complete issuance grammar. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sm.md#sm-passport-provenance)

## `SN\Ninea`

### sn-ninea-allocation

**UNSOURCED.** The unverified terminal key and unallocated serials pass the lexical test, and historical conversion and early allocations are unqualified.

**Evidence.** Senegalese decrees 95-364 and 2012-886, article 8 in both, and DGID registration fields.

**Open question.** Authority arithmetic and period-specific allocation or conversion evidence. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sn.md#sn-ninea-provenance)

## `SV\Nit`

### sv-nit-control

**UNSOURCED.** Any decimal control digit can pass the fourteen-digit assigned-NIT envelope.

**Evidence.** Hacienda electronic-document layouts and DGII’s response MH-2016-0015 declining to disclose the calculation.

**Open question.** A competent public specification of the DGII control across issued series and periods. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sv.md#sv-nit-provenance)

### sv-nit-allocation

**UNSOURCED.** The separately assigned NIT does not establish place, date, holder type or serial allocation.

**Evidence.** DGII historical and digital NIT instructions, legal reforms and the financial supervisor’s reporting layouts.

**Open question.** An all-period issuer assignment specification for all separately issued NIT classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sv.md#sv-nit-provenance)

## `SV\Passport`

### sv-passport-ordinary-series

**CORROBORATED.** Uppercase A followed by eight ASCII digits.

**Evidence.** PRADO SLV-AO-02002 separates the printed passport number from its booklet number. USCIS specifies one letter followed by eight digits.

**Open question.** The ordinary book introduced in December 2010 depicts the A series. The 2007 number, other initials and subsequent allocations remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/sv.md#sv-passport-provenance)

## `TH\Moa`

### th-moa-control

**UNSOURCED.** All decimal terminal digits pass for the qualified memorandum layouts. Overlapping bare numbers can satisfy either historical class position.

**Evidence.** DBD registration notices effective in 2004 and 2006, the Thai business registration data standard, and the published memorandum form.

**Open question.** A DBD verifier specification with its period of application, historical exceptions and a discriminator for overlapping registers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-moa-provenance)

### th-moa-historical-layout

**CORROBORATED.** The 2004–2005 13-digit edition places memorandum class 4 or 6 in position six and groups its fields 1/2/2/1/2/4/1. An earlier provincial reference can be rejected.

**Evidence.** Corroborating evidence: reproduced 2003 DBD notice section 2, and the 2005 DBD original naming its predecessor and repeal.

**Open question.** The official 2003 publication and issued 13-digit specimens for both historical memorandum classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-moa-provenance)

## `TH\Passport`

### th-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all matching two-letter series and seven-position decimal strings in the 2012 representation.

**Evidence.** PRADO identifies distinct 2005, 2012 and 2020 ordinary models. The examined material supplies no complete allocation table or multi-model formation rule.

**Open question.** Edition-specific issuer schedules. Earlier or later numbers can fall outside the contract. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-passport-provenance)

### th-passport-2012-positions

**CORROBORATED.** Top-right biodata number in THA-AO-02002 has two letters and seven digits.

**Evidence.** Swedish PRADO examiners describe AANNNNNNN at https://www.consilium.europa.eu/prado/en/THA-AO-02002/index.html. The Thai MFA passport-image guide labels the same position Passport No. The page-three security number has a different composition.

**Open question.** A Thai issuing specification for the assigned field in this edition. Extending the pattern to other editions risks false rejection. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-passport-provenance)

### th-passport-display-alphabet

**CORROBORATED.** Uppercase ASCII letters and ASCII decimal positions with significant zeros.

**Evidence.** PRADO composition and the Thai MFA illustrated e-Visa guide establish the displayed representation. The AA example supports the deliberately narrow lexical Faker.

**Open question.** An issuer-defined display alphabet and exceptions. The parser can accept unused letters and serials. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-passport-provenance)

## `TH\Pin`

### th-pin-allocation

**UNSOURCED.** Category and office allocations are not exhaustively restricted.

**Evidence.** DOPA civil registration slides document several categories including zero.

**Open question.** Complete dated categories and office allocations. Unassigned series can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-pin-provenance)

### th-pin-control

**UNSOURCED.** The final digit is accepted across civil registration eras.

**Evidence.** DOPA historical guidance and the Ministry of Culture illustration conflict with universal arithmetic.

**Open question.** Dated civil-register rules and exceptions. A current transcription error can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/th.md#th-pin-provenance)

## `TJ\Passport`

### tj-passport-ordinary-numeric

**CORROBORATED.** Nine ASCII decimal digits.

**Evidence.** The German Embassy in Dushanbe points to the printed P/TJK passport number. Danske Bank independently specifies the nine numeric positions.

**Open question.** A 2019 consular visa guide depicts the numeric ordinary foreign-passport field. The older lettered series and complete current allocations remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tj.md#tj-passport-provenance)

## `TN\Mf`

### tn-mf-presentation

**CORROBORATED.** Accept a one-to-seven-place registration body, case-fold ASCII letters and allow one space or slash at component boundaries of the full fiscal identity.

**Evidence.** Ministry magnetic filing specifications and bank-reporting examples; published Ministry of Industry fiscal fields in compact, slash-separated and spaced forms.

**Open question.** An exhaustive issuer receiving and display specification for the full identity across reporting channels. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tn.md#tn-mf-provenance)

### tn-mf-control-allocations

**UNSOURCED.** The check letter can be wrong and VAT, category and establishment combinations may be unassigned.

**Evidence.** Finance Ministry supplier, client, employer and bank specifications plus Industry Ministry published forms.

**Open question.** National control equation and all-period issuing class tables, including establishments and regimes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tn.md#tn-mf-provenance)

## `TN\Passport`

### tn-passport-letter-alphabet

**CORROBORATED.** Uppercase ASCII rendering of the issuer’s letter field before six decimals. The lexical generator fixes the illustrated Y.

**Evidence.** Interior Ministry ordinary application, PRADO 2003 specimen, 2024 amending law and Danske Bank receiving specification.

**Open question.** The 2003 ordinary family is corroborated. The serial scheme for the statutory biometric transition and earlier books remains open. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tn.md#tn-passport-provenance)

## `TR\Mersis`

### tr-mersis-components

**UNSOURCED.** Any sixteen digits pass. A malformed embedded number can be accepted.

**Evidence.** The Ministry of Trade distinguishes legal and natural-person sources for MERSİS.

**Open question.** An issuer specification for the complete number across classes and migrations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-mersis-provenance)

## `TR\Passport`

### tr-passport-current-allocation-history

**UNSOURCED.** ACCEPTANCE: every letter/eight-decimal string in the historical envelope; no compulsory U prefix, national-control or current-generation inference.

**Evidence.** PRADO ordinary 2010/2018/2022 descriptions separately reviewed. Later two descriptions give no numbering composition; located 2018 NVI instruction PDF returned 404 and was not read. MFA historical context acquired. Special/service/diplomatic/temporary/alien scopes do not source this ordinary lexical contract.

**Open question.** Complete 2018/2022 and pre-2010 numbering, allocations, class boundaries and personal issued-population evidence. COST: unknown current/exceptional shapes may be refused while lexical but unissuable series/serials pass. U plus eight-decimal Faker is only an independent lexical construction, not current issuance or allocated-prefix assurance. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-passport-provenance)

### tr-passport-historical-lexical-envelope

**CORROBORATED.** One uppercase ASCII letter and eight decimal digits in the bounded ordinary 2010 contiguous-number representation.

**Evidence.** PRADO TUR-AO-02001 ordinary passport first 1 June 2010 explicitly gives A NNNNNNNN on biodata and ANNNNNNNN for laser perforation; PRADO 2022 glossary p100 defines A:any letter and N:any digit. Web extraction read; direct asset downloads 403. MFA 2010/2011 actual HTML independently dates the historical biometric family, not number allocation. Read 17 November 2026.

**Open question.** Complete uppercase ASCII allocation/letter exclusions and exhaustive generation scope. COST: 2.6 billion strings pass including unallocated first letters/zero tails. A is notation, not literal mandatoryA; U Faker prefix is chosen, never a universal ordinary-series rule. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-passport-provenance)

## `TR\TcKimlik`

### tr-tckimlik-tenth-control

**UNSOURCED.** A malformed tenth position can pass the terminal checks.

**Evidence.** Two educational publications disagree and the statistical office specimen conflicts with the usual equation.

**Open question.** NVİ rules and an independent test domain for the tenth position. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-tckimlik-provenance)

### tr-tckimlik-first-digit

**CORROBORATED.** The first digit must be nonzero. An undocumented older allocation could fail.

**Evidence.** Ministry of Education materials identify this rule and NVİ describes the nine-digit body.

**Open question.** NVİ technical rules for every historical citizen assignment. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-tckimlik-provenance)

### tr-tckimlik-terminal-sum

**CORROBORATED.** The sum of the first ten digits modulo ten must equal the last digit.

**Evidence.** Ministry of Education material describes the check. The TÜİK fictional specimen supports it.

**Open question.** An NVİ publication specifying the equation and exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-tckimlik-provenance)

## `TR\Vkn`

### tr-vkn-check-digit

**UNSOURCED.** The final decimal check position in a ten-digit tax-register VKN is opaque.

**Evidence.** GİB identifies a check position. Its jurisdiction-supplied illustration and an institutional witness disagree on whether conventional arithmetic reproduces their check digits.

**Open question.** GİB arithmetic and exceptions that account for the printed example. The parser accepts ten possible terminal digits for a qualifying body. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tr.md#tr-vkn-provenance)

## `TT\Bir`

### tt-bir-scope

**UNSOURCED.** The jurisdiction confirms there is no check digit. The qualified short spelling comes from IRD payroll guidance. Other historical widths remain open.

**Evidence.** Inland Revenue Division registration, payroll and e-Tax guides and the jurisdiction response.

**Open question.** Dated issuer formation rules resolving the remaining limits in tt.bir. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tt.md#tt-bir-provenance)

## `TT\Passport`

### tt-passport-ascii-representation

**CORROBORATED.** Uppercase ASCII and contiguous digits in the six-digit, single-letter and two-letter ordinary forms.

**Evidence.** Washington embassy adult first-MRP checklist, Washington mission passport guidance and Toronto renewal guidance.

**Open question.** Immigration Division letter allocations and period boundaries. Other classes can share the accepted form. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tt.md#tt-passport-provenance)

## `TW\Natid`

### tw-natid-history-allocation

**UNSOURCED.** All decimal serial and final digits can pass in the current national ID shape.

**Evidence.** MOI articles 3–6 and Finance Ministry attachment 6 distinguish ordinary checks, assigned exceptions and earlier cards.

**Open question.** Historical nine-character grammar and an assignment-exception catalogue. Typos can pass and older numbers can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-natid-provenance)

## `TW\Passport`

### tw-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: any eight decimal digits after 3, including zero-filled suffixes.

**Evidence.** The government standard states the format, and MOFA identifies a separate earlier 2-series. These sources do not enumerate allocated numbers or every ordinary category.

**Open question.** An issuer allocation schedule by series, edition and ordinary category. Unallocated numbers can pass and older issued numbers can fall outside the contract. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-passport-provenance)

### tw-passport-ordinary-three-series

**CORROBORATED.** Digit 3 followed by eight ASCII decimal positions in the ordinary 3-series.

**Evidence.** The Ministry of Digital Affairs data standard explicitly names the ordinary passport number. MOFA identifies the 2021 starting number in this series.

**Open question.** Issuer positional specifications for each ordinary category and edition. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-passport-provenance)

## `TW\TaxCode`

### tw-tax-code-scope

**UNSOURCED.** The short form leaves the century open. The full date must be possible and cannot be in the future. Historical routes and name transliterations outside the documented forms remain unresolved.

**Evidence.** Taiwan Ministry of Finance jurisdiction sheet sections II and III and the Chunghwa Post CRS-I instructions.

**Open question.** Dated issuer formation rules resolving the remaining limits in tw.tax_code. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-tax-code-provenance)

## `TW\Ubn`

### tw-ubn-allocation

**UNSOURCED.** Checksum-valid business serials may include unassigned values and placeholders.

**Evidence.** FIA publishes arithmetic and worked UBNs. MOF identifies reserved uses of all zeros in certain reporting fields.

**Open question.** An all-period allocation and reservation specification. A matching field can represent a reporting placeholder. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-ubn-provenance)

## `TW\Ui`

### tw-ui-allocation

**UNSOURCED.** Both generations admit decimal serial and control positions, including documented control failures.

**Evidence.** NIA policy and examples and Gazette chapter 2 section 1 flag A, plus attachments 6 and 6-1.

**Open question.** A complete record of allocations and exceptional issued controls. The offline validator also accepts transcription mistakes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tw.md#tw-ui-provenance)

## `TZ\Nin`

### tz-nin-grouping

**CORROBORATED.** The optional 8-5-5-2 hyphenated representation is corroborated by card and input-field evidence.

**Evidence.** National digital economy framework, national audit, BRELA integration, CMSA field, card specimen and UN SACCOS form.

**Open question.** A NIDA typography specification for the complete printed NIN across card generations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tz.md#tz-nin-provenance)

## `TZ\Passport`

### tz-passport-allocation-history

**UNSOURCED.** Additional historical or electronic series and allocation controls remain open.

**Evidence.** Tanzania Immigration Department, Canadian IRB, PRADO and receiving specification in tz.passport.

**Open question.** Complete issuer series and issuance periods. Genuine other forms can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tz.md#tz-passport-provenance)

### tz-passport-series-positions

**CORROBORATED.** One letter and seven digits on the five-year book, two letters and six digits on the ten-year book, three letters and six digits on the observed EAC family. The generator selects TZZ.

**Evidence.** Canadian IRB TZA105335.E, PRADO TZA-AO-02001 and Danske Bank Tanzania Passport Number, page 11.

**Open question.** Immigration Department specification for the printed field in each series. Unallocated combinations can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/tz.md#tz-passport-provenance)

## `UA\Edrpou`

### ua-edrpou-control

**UNSOURCED.** Any eight-digit code passes, including incorrect controls.

**Evidence.** State Statistics, STS, the jurisdiction sheet and a historical regulation identify the field. A banking paper lacks issuer authority.

**Open question.** The issuing register’s dated control equation and exceptions. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ua.md#ua-edrpou-provenance)

## `UA\Passport`

### ua-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all uppercase letter pairs and six-decimal tails within the declared PARTIAL international-passport receiving contract; every final decimal is independent.

**Evidence.** Current DMS service/form, official historical Regulation 152 reproduction and PRADO ordinary 2015/2022 identities reviewed. Current Rada consolidation acquisition timed out. Microsoft two-alphanumeric-prefix detector is nonnormative; the pinned JS cited MVS article concerns domestic documents and sources no international grammar.

**Open question.** Complete 2015/2022/current and earlier international allocations, exceptional classes and personal issued-population reality coverage. COST: 676 million lexical strings pass without allocation assurance; legitimate outside-subset numbers can be refused. No personal lookup or holder dataset was used. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ua.md#ua-passport-provenance)

### ua-passport-receiving-envelope

**CORROBORATED.** Two uppercase ASCII Latin letters followed by six decimal digits in the independently qualified international-passport receiving subset.

**Evidence.** Actual DMS docstate static HTML separately labels international passport, domestic booklet and domestic ID card; international fields require a two-letter Latin series and six ASCII digits, with illustrative GR. Its actual script links option 3 zakordon to those fields. Official DMS 2018 handbook reproduces Regulation 152/2014 and its eight-character international Passport No field. Read 13 November 2026; no form submission.

**Open question.** Direct complete international-passport positional alphabet and allocation specification for the relevant generations. COST: a primary issuer receiving subset is not exhaustive issuing law; unknown digit-prefix or other legitimate families can be refused. Domestic booklet/ID-card/UNZR rules are not imported. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ua.md#ua-passport-provenance)

## `UA\Rntrc`

### ua-rntrc-control

**UNSOURCED.** The terminal digit and embedded sequences remain opaque. Incorrectly formed numbers can pass.

**Evidence.** The STS names the control and retains responsibility for verifying correct formation.

**Open question.** STS control arithmetic applicable across historical assignments. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ua.md#ua-rntrc-provenance)

## `UG\Passport`

### ug-passport-ordinary-series

**CORROBORATED.** Uppercase A followed by eight ASCII digits.

**Evidence.** The PRADO UGA-AO-03001 specimen is readable in ID06. Danske Bank independently gives the matching Uganda passport template.

**Open question.** The 2003 partially obscured B family and subsequent polycarbonate model remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ug.md#ug-passport-qualification)

## `US\Cage`

### us-cage-allocation

**UNSOURCED.** A correctly spelled domestic CAGE can be unassigned or inactive.

**Evidence.** FAR, DoD marking standards and DLA procedures identify the US grammar and issuing system.

**Open question.** A period-aware issuer allocation rule beyond the five-character domestic structure. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-cage-provenance)

## `US\Ein`

### us-ein-allocation-domain

**UNSOURCED.** ACCEPTANCE: all 10^9 nine-digit strings are structurally accepted; no present-prefix allowlist or invented checksum.

**Evidence.** IRS IRM 21.7.13.2.4 and .2.4.1 https://www.irs.gov/irm/part21/irm_21-007-013r, re-read 2026-11-07: nine-digit 2-7 structure, present prefix table, explicit surviving taxpayers with retired prefixes and the historical prefix-69 exception. These are not a complete historical allocation oracle. Cost: unknown, unallocated and all-zero nine-digit combinations pass lexical validation. Faker independently selects the narrower current-prefix-20 ordinary subset.

**Open question.** A complete issuer-supported all-period allocation rule with historical exceptions, independently reality-tested before any new rejection. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-ein-provenance)

### us-ein-holder-possibility

**UNSOURCED.** Maximal Company and Person facets accompany Tax for every structurally accepted EIN; no holder-class decoder.

**Evidence.** IRS IRM 21.7.13 https://www.irs.gov/irm/part21/irm_21-007-013r and Valid EINs https://www.irs.gov/businesses/small-businesses-self-employed/valid-eins, re-read 2026-11-07. Companies, sole proprietors and other entities are named purposes, but a prefix alone supplies no complete holder classifier. Cost: all nine-digit values can appear in Company and Person scopes, without proving incorporation or a natural-person holder.

**Open question.** Competent IRS evidence for a complete per-value classifier across historical and current assignment populations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-ein-provenance)

## `US\Mbi`

### us-mbi-issuance-filter

**UNSOURCED.** A positionally valid Medicare number may include a sequence filtered during issuance.

**Evidence.** CMS MBI format, SSN removal initiative presentation, and CMS synthetic-data and sample-card guidance.

**Open question.** A CMS-published production filter and effective periods. Imposing a guessed list can reject correctly assigned numbers. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-mbi-provenance)

## `US\Npi`

### us-npi-scope

**UNSOURCED.** The initial 1/2 allocation policy does not establish a permanent leading-digit restriction. No national provider registry lookup occurs.

**Evidence.** CMS distinguishes the initial allocation from the ten-digit NPI check.

**Open question.** A later CMS first-digit allocation instrument. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-npi-provenance)

## `US\Passport`

### us-passport-allocation

**UNSOURCED.** ACCEPTANCE: all alphabetic prefixes and digit bodies within the qualified modern/historical families, without serial allocation or a national control equation.

**Evidence.** State Department Design and Security of our Documents(updated 8 July 2026) states a letter followed by eight numbers for Next Generation passport books; its official SPECIMEN includes E00007734. State passport-card information,8 FAM 505.2-14,AAMVA D20 section A9.15 and Pennsylvania I-9guidance were reviewed 13 November 2026. No competent prefix whitelist, allocation interval or national checksum is established. Separate card/book shapes may overlap; service-transmission constraints do not become issuer rules.

**Open question.** A competent issuer allocation/control specification with book/card and historical scope. COST: all 2.6 billion letter-plus-eight strings, plus the separately corroborated older families, can pass structurally. Modern Faker samples that full structural envelope and can coincide with real numbers. No issuance, identity, ownership, authenticity, status or travel claim is made. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-passport-provenance)

### us-passport-historical-formats

**CORROBORATED.** Nine-digit and one-letter-plus-seven-digit passport-book families; complete archival grammar is not established.

**Evidence.** State Department 8 FAM 505.2-14 gives illustrative 123456789; AAMVA D20 Data Dictionary 8.2(26 February 2026),section A9.15 identifies nine numeric digits as the common passport-book form. Pennsylvania Guide for I-9Verifiers(revised 28 July 2023),page 5 names US Passport/USDepartment of State and describes one letter followed by seven digits, illustrating B9876543. These administrative witnesses are not a complete issuer formation specification. Older six/seven/eight-character families lack a qualified grammar in the obtained sources.

**Open question.** A State Department formation specification or archival specimens qualifying the complete older families. COST: one billion nine-digit strings and 260 million letter-plus-seven strings are structurally admitted; other archival forms can be rejected by this deliberately restricted type. Issued-population reality testing of personal records is unavailable/unused and remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-passport-provenance)

## `US\Ptin`

### us-ptin-scope

**UNSOURCED.** S-prefixed filing fields can identify volunteer sites. Assignment and a designated synthetic PTIN generation domain remain unqualified.

**Evidence.** IRS W-12 and Publication 5378 identify the P series. IRM 3.24.38 also describes S in transcription.

**Open question.** IRS evidence for a separately issued historical preparer series or test allocations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-ptin-provenance)

## `US\Uei`

### us-uei-cage-collision

**UNSOURCED.** Assignment rules intended to avoid CAGE collisions can exclude five-character prefixes that the local parser accepts.

**Evidence.** The GSA technical specification describes the collision-avoidance objective. The public GSA-TTS client checks character positions, digit runs and the verifier.

**Open question.** A GSA rule defining the exact excluded prefixes and historical scope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-uei-provenance)

## `UY\Cedula`

### uy-cedula-weights

**CORROBORATED.** Right-aligned body weights 2,9,8,7,6,3,4 and the control must sum to zero modulo ten.

**Evidence.** Corroborating evidence: Decree 501/978 art. 2 specifies modulus ten. Langon supplies the coefficients, consistent with the jurisdiction card specimen.

**Open question.** A DNIC coefficient schedule across issue periods. Exceptional controls could fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-cedula-provenance)

### uy-cedula-width

**CORROBORATED.** The historical cédula admits a six-digit body before the verifier.

**Evidence.** Corroborating evidence: the jurisdiction TIN sheet documents seven body digits. Langon describes six-digit earlier bodies in Matemática y Programación, p. 17.

**Open question.** An issuer specification spanning early unpadded serials. Unsupported early widths can fail. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-cedula-provenance)

## `UY\Nie`

### uy-nie-scope

**UNSOURCED.** The ninth digit is a verifier. Its calculation and historical exceptions remain unqualified. The civil cédula has a separate issuing authority.

**Evidence.** Uruguayan jurisdiction TIN profile and DGI registration guidance for foreign individual taxpayers.

**Open question.** Dated issuer formation rules and specimens resolving the documented limits in uy.nie. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-nie-provenance)

## `UY\Passport`

### uy-passport-ascii-representation

**CORROBORATED.** Uppercase ASCII series and six contiguous digits for the DNIC ordinary booklet number.

**Evidence.** Decreto 232/014, procurement 22/2023 Annex III page 5, April 2025 DNIC specimen and renewal FAQ.

**Open question.** Complete series alphabet and historic ordinary booklet rules. Genuine earlier numbers can fail and unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-passport-provenance)

## `UY\Rut`

### uy-rut-control

**UNSOURCED.** Any final decimal verifier passes the structural check.

**Evidence.** The DGI IT report identifies the control position. MEF supplied the structure in 2024 and UAIP upheld a fifteen-year partial reservation.

**Open question.** An applicable DGI arithmetic specification covering the older and nationwide registrations. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-rut-provenance)

### uy-rut-prefix

**UNSOURCED.** The old office prefixes and new nationwide 22 series pass. Unknown historical prefixes and sequential allocations can pass as well.

**Evidence.** The DGI October 2024 notice retains existing numbers. Its April IT report identifies the historical issuing-office field.

**Open question.** The complete register of issuing-office prefixes and sequence rules over time. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uy.md#uy-rut-provenance)

## `UZ\Passport`

### uz-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: historical two-letter/seven-digit representations without serial-allocation or national-control restrictions; no 2019/current generation certification.

**Evidence.** Presidential PQ4079/2018 https://lex.uz/docs/-4162591 and Cabinet 49/2020 https://lex.uz/docs/4719876 distinguish foreign-travel series/number and personal/MRZ fields but inspected text does not establish complete current numbering. CEC/PRADO historical 2011 sources do not transfer to burgundy 2019 documents. No compulsory FA/F series or PINFL arithmetic is inferred.

**Open question.** Exact current 2019/later formation, complete historical allocations, exceptions and any national control. COST: unallocated and overlapping-class lexical values pass; genuine forms outside the bounded historical envelope can be refused. Personal issued-population reality testing remains an open risk. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uz.md#uz-passport-provenance)

### uz-passport-historical-lexical-envelope

**CORROBORATED.** Two uppercase ASCII Latin letters followed by seven decimal digits, a historical 2011 international-book lexical envelope.

**Evidence.** Actual CEC 2023 manual https://saylov.uz/storage/books-for-election/1.KITOBLAR/2023/toplam/toplam-rus.pdf page 161 explicitly labels passport series/number 2 letters 7 digits beside fictional AA0000001; PINFL is separate. Corroborating evidence: CEC label/specimen one lineage; independent PRADO UZB-AO-02001 identifies ordinary 2011 book; toolkit.akhatmirzo.uz independently describes Latin-letter representation. Uzbekistan CCPR/C/UZB/5 paragraphs 259-260 sources historical international use, not current grammar.

**Open question.** Issuer-complete historical alphabet/series and number construction. COST: 6,760,000,000 lexical strings including unallocated/zero values and overlapping ID-card shapes pass; genuine other-generation forms can be refused. FORMAT_ONLY; no library code copied. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/uz.md#uz-passport-provenance)

## `VE\Passport`

### ve-passport-nine-digit-series

**CORROBORATED.** Nine ASCII decimal digits.

**Evidence.** USCIS Form I-134A receiving specification, PRADO VEN-AO-02001, SAIME biodata evidence and the independent Danske Bank template.

**Open question.** The 2011 ordinary electronic edition and receiving guidance support the nine-position field. Earlier eight-digit claims and complete later allocations remain open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ve.md#ve-passport-provenance)

## `VE\Rif`

### ve-rif-control

**UNSOURCED.** An incorrect terminal verifier can pass.

**Evidence.** SENIAT manual 70.20.90.019 identifies modulo eleven.

**Open question.** SENIAT coefficients, residue mapping and exceptions for all supported classes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ve.md#ve-rif-provenance)

### ve-rif-allocation

**UNSOURCED.** Unassigned series can pass the class and width checks.

**Evidence.** SENIAT technical manual, Gazettes 40.214 and 43.435, and registration guidance on communal councils.

**Open question.** Dated SENIAT assignment tables for every supported holder class. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ve.md#ve-rif-provenance)

## `VN\Mst`

### vn-mst-allocation

**UNSOURCED.** The prefix, actual dependent-unit allocation and personal-number assignments remain opaque.

**Evidence.** Tax administration legislation and tax registration circulars distinguish independent taxpayers, units and personal substitutes.

**Open question.** Dated issuer allocation restrictions. Unregistered codes or ineligible personal substitutes can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/vn.md#vn-mst-provenance)

### vn-mst-control

**UNSOURCED.** The tenth control is opaque outside the historical generation profile.

**Evidence.** Circular 79/1998 specifies weights and zero-residue handling for its period. Current Circular 90/2026 names the control.

**Open question.** Current and intervening issuer arithmetic. A wrong tenth digit can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/vn.md#vn-mst-provenance)

## `VN\Passport`

### vn-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: all decimal suffixes of the selected historical P series, including leading zeros.

**Evidence.** Circular 31/2023/TT-BCA and amendments 68/2025/TT-BCA and 69/2026/TT-BCA do not establish an allocated serial range for this form.

**Open question.** Assigned series and serial bounds by edition. Printed numbers of the 2005 and electronic books are outside the qualified scope. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/vn.md#vn-passport-provenance)

### vn-passport-decimal-suffix

**CORROBORATED.** Eight ASCII digits after uppercase P for the ordinary non-chip P family illustrated on the January 2023 model.

**Evidence.** The Vietnamese government identifies the series at https://xaydungchinhsach.chinhphu.vn/vi-sao-duc-tam-thoi-chua-cong-nhan-mau-ho-chieu-moi-cua-viet-nam-11922072807205744.htm. The Danish National ID Centre illustrates the printed field on the January 2023 model. The April 2024 ordinary/biometric field comparison explicitly counts eight digits on the non-chip P family. A procurement form uses a different width.

**Open question.** An issuing specification for the serial positions and range. One hundred million suffixes pass, including potentially unused numbers. Other genuine series fall outside this subset. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/vn.md#vn-passport-provenance)

## `WS\Passport`

### ws-passport-historical-range

**CORROBORATED.** Uppercase T and a six-digit serial from 158501 through 171000 inclusive.

**Evidence.** US State Department regular-passport range endpoints and Danske Bank Western Samoa receiving template.

**Open question.** The two adjacent historical regular tourist passport batches cover the pre-redesign issue and the July 2003 redesign. The supplemental endpoint and later series remain open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ws.md#ws-passport-provenance)

## `XK\Passport`

### xk-passport-ordinary-series

**CORROBORATED.** Uppercase P followed by eight ASCII digits.

**Evidence.** ID06 shows the printed passport field on two ordinary biometric models. Danske Bank specifies eight decimal positions after the initial.

**Open question.** Ordinary 2011 and 2013 biometric specimens corroborate the P series. Earlier and 2024 allocations remain unqualified. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/xk.md#xk-passport-qualification)

## `YE\Passport`

### ye-passport-ordinary-numeric

**CORROBORATED.** Eight ASCII decimal digits.

**Evidence.** The 1997 court exhibit and April 2013 ID06 example show the printed Passport No on Yemeni PR books. Danske Bank specifies eight decimal positions for the Yemen Passport Number.

**Open question.** The historical PR numeric profile is qualified. Other editions, allocation and national controls remain open. Unassigned numbers can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ye.md#ye-passport-provenance)

## `ZA\EnterpriseRegistrationNumber`

### za-enterprise-registration-number-type-allocation

**UNSOURCED.** Unallocated serials or type pairs can pass. Historical identity cannot be reconstructed from a current year and sequence.

**Evidence.** Registrar Notice 1762 and CIPC guidance describe the layouts and changes to old numbers.

**Open question.** An exhaustive dated allocation and type-code record covering the represented formats. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-enterprise-registration-number-provenance)

## `ZA\Idnr`

### za-idnr-index

**UNSOURCED.** All decimal penultimate indices are admitted.

**Evidence.** SARS allows indices beyond 8 and 9. The Identification Act and SARS material do not enumerate the historical index.

**Open question.** An exhaustive Home Affairs index history. Unallocated indices can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-idnr-provenance)

### za-idnr-mod10

**CORROBORATED.** Enforce Luhn on the thirteen-digit population register ID number.

**Evidence.** The SARS technical specification gives arithmetic and a worked example. An Education Department example disagrees.

**Open question.** Home Affairs confirmation for historical coverage and the discrepant education illustration. Exceptional issued controls could be rejected. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-idnr-provenance)

## `ZA\Passport`

### za-passport-allocation-history

**UNSOURCED.** ACCEPTANCE: the full lexical envelopes for the documented books without a serial-range check.

**Evidence.** DHA APP guide v13 (June 2022) distinguishes regular, Maxi, prior and special documents. The ministerial announcement of 18 November 2026 describes preparations for a future ePassport.

**Open question.** Allocation by edition, and precise dates for the older numeric book. An unissued number can pass. Other old forms can fall outside these shapes. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-passport-provenance)

### za-passport-ascii-representation

**CORROBORATED.** ASCII decimal representation of the tourist-book sequences and the older nine-digit book.

**Evidence.** DHA APP guide v13, attachments A and B, gives the assigned field and positions. South Africa also identifies A0 and M0 in the passport section at https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/south-africa-tin.pdf. Neither enumerates a national character encoding.

**Open question.** An issuer encoding specification. Noncanonical input can be refused, while all ASCII serials in the qualified layouts pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-passport-provenance)

## `ZA\Tin`

### za-tin-allocation

**UNSOURCED.** Within the SARS income-tax prefixes, any body passing modulus ten is accepted.

**Evidence.** SARS AEOI and directive specifications qualify the reference check on an already supplied body.

**Open question.** A dated base-assignment or reserved test range. Coincident values can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-tin-provenance)

## `ZA\Vat`

### za-vat-allocation

**UNSOURCED.** Registration, allocation, effective dates and authority to charge VAT require separate evidence.

**Evidence.** SARS IBIR-006 VAT validation and SARS VAT 404 tax invoice and credit note examples.

**Open question.** Evidence for historical allocation outside the documented VAT registration profile. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/za.md#za-vat-provenance)

## `ZM\Passport`

### zm-passport-letter-decimal-envelope

**CORROBORATED.** Two uppercase ASCII letters followed by six ASCII digits. The lexical generator fixes the illustrated ZN.

**Evidence.** PRADO ZMB-AO-01001 ordinary specimen, Passport Act and Danske Bank Zambian Passport Number field.

**Open question.** The 2008 model attests ZN. Allocation of other letter pairs and later electronic numbering remain open. Unallocated strings can pass. [Source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/zm.md#zm-passport-provenance)

<!-- END GENERATED: provenance -->
