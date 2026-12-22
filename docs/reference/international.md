# International identifiers

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Global IMEI: checked decimal representation](#global-imei-provenance)
- [Global IMEISV: decimal structure and reserved software version](#global-imeisv-provenance)
- [ISO 6346 container identification: structure and synthetic construction](#global-iso6346-provenance)
- [IMO ship number: current structure, arithmetic and synthetic construction](#global-imo-provenance)
- [CAS Registry Number®](#global-cas-rn-provenance)
- [D&B D-U-N-S Number](#global-duns-provenance)
- [Energy Identification Code (EIC)](#global-eic-provenance)
- [GSMA eUICC Identifier (EID)](#global-eid-provenance)
- [IATA airline air waybill number](#global-air-waybill-provenance)
- [IEEE 48-bit Extended Unique Identifier](#global-eui48-provenance)
- [Integrated Circuit Card Identifier (ICCID)](#global-iccid-provenance)
- [International Mobile Subscription Identity](#global-imsi-provenance)
- [Mobile Equipment Identifier](#global-meid-provenance)
- [Vehicle Identification Number (VIN)](#global-vin-provenance)

<a id="global-imei-provenance"></a>

## Global IMEI: checked decimal representation

`global.imei` · `Stdnum\Global\Imei`

[ETSI TS 123 003 V19.8.0 (2026-10), 3GPP TS 23.003 Release 19](https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.08.00_60/ts_123003v190800p.pdf), clauses 6.2–6.4 printed pages 42–43 and normative Annex B printed pages 154–155 (physical 43–44/155–156), identifies the exact number: “The International Mobile station Equipment Identity (IMEI) is composed as shown in figure 10.” Its formation rules are **SOURCED**: eight decimal TAC digits, six decimal SNR digits and one check digit. Annex B doubles the rightmost body digit and alternate body digits, sums the decimal product digits and complements to mod 10. Its worked example has body `26053179311383`, sum 53 and CD 7. Independent fixtures verify checked `260531793113837` and all ten controls.

The network spare is transmitted as zero and differs from the display check digit. A zero last digit is accepted when it is also the correct display checksum; a bare string cannot disclose its transport origin. Fourteen digit bases, grouping, labels, URNs, binary encodings and historical Phase 1 spare-only representations are outside this API.

[GSMA TS.06 V28.1, 16 September 2025](https://imeidb.gsma.com/imei/resources/documents/TS.06%20v28.1%20IMEI%20Allocation%20and%20Approval%20Process.pdf), §§5.1.1–5.1.5 pages 9–11, Annex A pages 24–25 and Annex D pages 29–32, corroborates width, SNR `000000`–`999999` and Luhn. Annex D describes the pre-2003 six digit TAC plus two digit FAC, the transition through 31 March 2004 and historic spare/check branches. The eight character getter does not infer a historical FAC, allocation date or manufacturer. Formerly authorised Reporting Bodies and previously assigned 98 ranges preclude a current-authority-only prefix ban.

[Informational RFC 7254, May 2014](https://www.rfc-editor.org/rfc/rfc7254.html), §§3, 4.1–4.3 and 8, sources the separate grouped URN/network boundary and privacy context. The inspection bound is 128 bytes. Sensitive parameter annotations, generic messages and bounded exception properties protect diagnostic paths. Raw value, JSON and string access remain deliberate caller choices.

Faker quality is **CONTROL_CONSTRAINED**. Decimal formation and Luhn constants are **SOURCED**, without a GSMA allocation claim. It draws 14 decimal body digits from mulberry32 and appends the control, with no retry. Explicit seeds consume no global RNG draws; null consumes one; `now` is ignored. Arbitrary TAC digits are structural sampling policy. Sequential serial issuance, TAC authorisation, physical equipment, model/holder association, uniqueness, registration and nonassignment remain unverified. Generated strings may coincide with issued identities.

Issued-example evidence is limited to the published normative illustration; no real-device corpus or live registry is used. Exhaustive issued/historical coverage remains an open risk. Retrieved 11 November 2026: ETSI PDF SHA256 `0e136c8a3d8b80d58709fc1e9b4884609b26b8d5af846003303b7bea407b5887`; GSMA PDF SHA256 `8b69cbc7b075605a484bfdcb73dde4de56dedf7cc11693e22fe3e6a9f6854f1d`. ETSI's delivery index lists 19.8.0 as the latest Release 19 publication. The GSMA landing page returned 403, limiting absolute latest-version confirmation to the pinned currently served 28.1 PDF. See [Global IMEISV: decimal structure and reserved software version](international.md#global-imeisv-provenance) for SVN semantics.

<a id="global-imeisv-provenance"></a>

## Global IMEISV: decimal structure and reserved software version

`global.imeisv` · `Stdnum\Global\Imeisv`

[ETSI TS 123 003 V19.8.0 (2026-10), 3GPP TS 23.003 Release 19](https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.08.00_60/ts_123003v190800p.pdf), clauses 6.2.2–6.3 printed pages 42–43 and normative Annex B.1 page 154 (physical 43–44/155), is the **SOURCED** authority for 8+6+2 decimal formation, common TAC+SNR with IMEI, absent SVN checksum and manufacturer assignment with 99 reserved for future use.

[GSMA TS.06 V28.1, 16 September 2025](https://imeidb.gsma.com/imei/resources/documents/TS.06%20v28.1%20IMEI%20Allocation%20and%20Approval%20Process.pdf), informative Annex C pages 27–28, names the identifier: “The IMEISV shall contain the first 14 digits of the IMEI plus a Software Version Number (SVN).” C.3 describes SVN `00`–`98`, with `99` reserved; C.4 gives initial `00`. This corroborates ETSI's normative reservation. The historical TAC/FAC boundary is documented in [Global IMEI: checked decimal representation](international.md#global-imei-provenance); getters do not infer legacy FAC or issuer/model meanings.

Structural parsing accepts SVN `99`, and `isSoftwareVersionReserved()` returns true. That reports a representable reserved value, never eligibility for ordinary current assignment. It accepts one reserved branch among 100 possible decimal SVNs per body; no general issuance verdict is exposed. SVN `00` and `98` are ordinary endpoints. Every decimal single-position change remains structurally acceptable; no invented checksum is imposed on SVN.

[Informational RFC 7254, May 2014](https://www.rfc-editor.org/rfc/rfc7254.html), §4.1 page 9, publishes `urn:gsma:imei:90420156-025763-0;svn=42`. Fixture `9042015602576342` is explicitly reconstructed from its named TAC, SNR and SVN, omitting the URN's zero network spare. It is not claimed to be a published bare specimen. §§3/4.2.3 distinguish network forms; §8 pages 12–14 establishes the privacy-sensitive device-identifier context. The inspection bound is 128 bytes. Sensitive parameter annotations, generic messages and bounded exception properties protect diagnostic paths.

Faker quality is **SOURCE_CONSTRAINED**. Decimal formation and the ordinary SVN `00`–`98` boundary are **SOURCED**, without TAC allocation or software issuance claims. It makes 14 decimal body draws and one bounded SVN draw `0`–`98`, padded to two digits, and never generates `99`. It uses mulberry32 with exactly 15 local draws, no retries, ignored `now`, zero global draws for an explicit seed and one for null. No real-device dataset is used. TAC authorisation, sequential serial issuance, model/holder association, software release history, authenticity, registration, ownership, uniqueness, nonassignment and exclusive test allocation remain unverified. Values may coincide with real equipment.

Issued-example evidence is limited to authoritative illustrative fields and normative structure; exhaustive issued-device coverage remains an open risk. Retrieved 11 November 2026: ETSI SHA256 `0e136c8a3d8b80d58709fc1e9b4884609b26b8d5af846003303b7bea407b5887`; GSMA SHA256 `8b69cbc7b075605a484bfdcb73dde4de56dedf7cc11693e22fe3e6a9f6854f1d`; RFC HTML SHA256 `a4e4d5597e3cfb7e5081cfa554a68aaf967da3b3f9d65a649231bab146a81cf8`. GSMA's landing-page 403 limits absolute publication-currency verification; the pinned 28.1 PDF is available and read directly. No runtime network dependency or device lookup is introduced.

<a id="global-iso6346-provenance"></a>

## ISO 6346 container identification: structure and synthetic construction

`global.iso6346` · `Stdnum\Global\Iso6346`

Publication status was checked on 11 November 2026. The
[ISO catalogue, 83558](https://www.iso.org/standard/83558.html) names
“Freight containers — Coding, identification and marking”: ISO 6346:2022,
edition 4, published April 2022, corrected August 2022, stage 90.92. The
[successor, 90821](https://www.iso.org/standard/90821.html) is edition 5, dated
November 2026, but explicitly under publication, stage 60.00, not published.
Neither its date nor FDIS text establishes a replacement standard in force.
Direct catalogue HTTP returned 403; the web reader supplied the status evidence.

The [corrected 2022 public sample](https://cdn.standards.iteh.ai/samples/83558/4d7a119e475c4dce901481c70d3f8a1b/ISO-6346-2022.pdf)
contains clauses 4.1.1–4.1.5, pages 2–3, and 7.2.1.1/figures 1–4, pages 6–8.
Its scope names the subject: “This document provides a system for the identification
and presentation of information about freight containers.”
The [BIC identification guide](https://www.bic-code.org/identification-number/)
independently names the container identification number and its fields.
Uppercase owner letters, categories U (freight containers), J (detachable related
equipment), Z (trailers/chassis), serial width six and control width one are
**SOURCED**. Clause 4.1.4 expressly pads short serials with leading zeroes.
The public sample's foreword, page iv, sources the August correction: Table A.1's
B/C/D/E/F values changed from 11/12/13/14/15 to **12/13/14/15/16**.
No current full normative Annex A was acquired or claimed read.

Exact historical arithmetic is **SOURCED for ISO 6346:1995** through BIS
[IS 6928:2001, identical adoption](https://law.resource.org/pub/in/bis/S13/is.6928.2001.pdf),
August 2001, national foreword and normative Annex A.1–A.5, pages 10–11.
Annex A names its subject: “The check digit of a container identification system is
determined by following the procedure outlined in A.1 to A.4.”
This is the primary BIS publication hosted by a third-party public mirror, not
a current ISO-hosted copy. Its table assigns A=10 through Z=38, skipping
11/22/33; serial digits keep their values. Ten positions receive weights
1,2,4,8,16,32,64,128,256,512. The sum modulo 11 gives the control, with both
remainders 0 and 10 represented by 0. Annex A.4 recommends avoiding remainder-10
serials where duplicate zero controls matter; this is not a rejection rule.
The parser and Faker retain them. The normative worked example is
`ZEPU0037255`, weighted sum 4592.

Current arithmetic remains **CORROBORATED**, rather than silently extending the
historical grade to unread 2022 Annex A. The corrected 2022 note and the
[current BIC calculator](https://www.bic-code.org/check-digit-calculator/)
corroborate it. Its illustration is `BICU1234565`; read-only calculation responses
also confirm leading-zero U/J/Z inputs, `ABZU0012343`, and zero controls for
both remainder branches. These calculations prove no allocation or assignment.
The public 2022 figures independently illustrate `ABZU0012343`.

Canonical uppercase input and the complete horizontal `ABZU 001234 3` form are
supported, with one or more ASCII spaces before the serial and exactly one before
the control. Clause 7.2.1.1 joins owner/category and specifies these spaces;
its physical display rules also describe other layouts. Native input is
an explicitly bounded textual subset, not a validator of every painted layout.
Lowercase, other whitespace, controls, hyphens, labels, surrounding padding,
boxes, size/type additions and multiline displays are outside this API. Raw,
Separated and fully redacted Masked preserve the common canonical-storage and
128-byte original-input contracts. Errors have fixed safe reasons and messages,
sensitive trace arguments and the established bounded exception value.

Faker quality is **CONTROL_CONSTRAINED**, with the current control's
**CORROBORATED** grade retained separately. Three local A–Z draws, one U/J/Z
choice and six decimal draws form the body; the mapped MOD11 control is appended.
There are exactly ten mulberry32 draws, no retries or network calls. Explicit
uint32 seeds preserve global MT; null uses one global seed draw; `now` is ignored
without reading a clock. Full-alphabet and serial sampling are library policies,
not licensed owner-prefix allocation. The mathematical body domain is
26^3 × 3 × 10^6 = 52,728,000,000. Its allocated share is unknown.

Structural acceptance and generation establish no registered owner, licensed
prefix, actual container assignment/existence, ownership, uniqueness, reservation,
nonassignment, operational status, size/type or CSC compliance. Generated text can
coincide with issued numbers. No registry is consulted or redistributed. Published
illustrations provide bounded issued-example witnesses; exhaustive issued and historical
coverage remains an open risk. `Registry\Provenance` records both the current
arithmetic access gap and the broader allocation acceptance exposure.

Source bytes retrieved 11 November 2026, SHA256: corrected 2022 sample
`c7460a50f2f964b187a747b0b9a294b35fb3e012db892308e39dcd6338ff8348`;
BIS adoption `82e84fbc2c6ec778c859126542e9f2a65ce692d61d7acfbf5171c1126afb09dc`;
BIC illustration `128b17caf32c0753e195a4b986fcae408d04385cfc77ec7a7991a8498ed490c1`.
Copyrighted standards and mirror scans are not distributed with this MIT package.

<a id="global-imo-provenance"></a>

## IMO ship number: current structure, arithmetic and synthetic construction

`global.imo` · `Stdnum\Global\Imo`

The exact identifier is the **IMO Ship Identification Number**. The Object facet
describes the ship reference without classifying a holder. IMO Company and
Registered Owner numbers remain separate future candidates under the integrated
scheme; neither MMSI nor ENI is this identifier.

Publication status was checked on 11 November 2026. The [current IMO scheme
page](https://www.imo.org/en/ourwork/iiis/pages/imo-identification-number-schemes.aspx)
cites [A.1215(34)](https://wwwcdn.imo.org/localresources/en/KnowledgeCentre/IndexofIMOResolutions/AssemblyDocuments/A.1215%2834%29.pdf),
adopted 3 December 2025 and issued 5 December 2025. Operative paragraph 4,
printed page 2, revokes A.1117(30); paragraph 5 invites MSC to revoke MSC.160(78),
which is a different action. Annex paragraph 5, printed page 3 (physical PDF page
4 in the eight-page Knowledge Centre file), names the subject: “The IMO ship
identification number is made up of the three letters "IMO" in front of seven
digits”. Seven-digit width and the IMO presentation are **SOURCED**. Annex
paragraph 24, page 5, gives separate Company/Registered Owner labels.

[Circular Letter 5096](https://wwwcdn.imo.org/localresources/en/OurWork/IIIS/Documents/Circular%20Letter%20No.5096%20-%20Implementation%20of%20Resolution%20A.1215%2834%29%20-%20IMO%20Integrated%20Identification%20Number%20Scheme%20%28Secretariat%29.pdf),
27 February 2026, paragraph 4/page 1 names S&P Global as provider; paragraph
10/page 2 separates allocation from ship status. Paragraph 34/page 4 revokes
1886/Rev.7, 2554/Rev.4 and 3347. The current page's docs.imo.org download links
redirect to sign-in, but the complete official CDN documents were acquired.
[S&P's about page](https://imonumbers.ihs.com/Home/About) independently describes
the ship identity but retains obsolete A.1117(30)/1886 references; it is not used
to identify the current governing documents.

The [15 February 2023 extension notice](https://www.imo.org/en/mediacentre/pages/whatsnew-1827.aspx)
is a consultation, not activation. Its [S&P FAQ hosted by IMO](https://wwwcdn.imo.org/localresources/en/OurWork/IIIS/Documents/IMO%20Ship%20Number%20%26%20Extension%20FAQs.pdf),
page 1, describes six sequential digits followed by a check digit. Page 2 records
the historical 1,000,000–9,999,999 interval. The current IMO page still calls eight
digits future. No activation was established in the current resolution, circular,
page or acquired provider text. Only the ordinary seven-digit form is accepted.

**Arithmetic adjudication.** [Irish Revenue, AIS V2 (including CCI) Business
Rules and Conditions](https://www.revenue.ie/ga/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf),
version 3.09 dated 21 October 2026, BR7040, page 34 of 81, explicitly identifies
“International Maritime Organisation (IMO) ship identification number (format N7)”.
Its separate ENI N8 branch does not activate an eight-digit IMO form. The IMO
branch assigns weights 7,6,5,4,3, 2 to six digits and uses sum modulo 10 as control.
Its worked `IMO7654329` gives 49+36+25+16+9+4=139, hence 9.
That equation is **SOURCED for Revenue's AIS check** and **CORROBORATED for
current general IMO formation**: Revenue consumes the identifier; the acquired
IMO/provider documents do not publish the equation.

A.1215(34) Annex paragraph 5 and the current IMO page illustrate `IMO8712345`.
Its weighted sum is 56+42+5+8+9+8=128, hence 8, conflicting with the printed 5.
The implementation follows the explicit independent arithmetic and rejects that
illustration. `8712348` is an independently constructed arithmetic counterpart,
not an issued ship claim. No issuer exception or alternative equation is invented.
An authoritative issuer equation and explanation of the conflict remain open.

Canonical storage is seven ASCII decimal digits, with six-character `getBody()`
and one-character `getCheckDigit()`, Raw/Printed/fully redacted Masked, typed safe
errors and sensitive trace arguments. The original input is bounded at 128 bytes
before normalization. Bare input, zero-or-more ASCII spaces after an optional
case-insensitive IMO label, and outer ASCII whitespace are explicit library
conveniences. They do not validate painted layout or other labelled namespaces.
Internal digit whitespace, punctuation, Unicode digits, other labels and future
widths fail. Numeric-only wrong lengths are InvalidLength; nonnumeric grammar is
InvalidFormat before arithmetic is checked.

**Acceptance exposure (UNSOURCED).** Leading-zero and all-zero bodies remain
structurally accepted; the historical provider interval is insufficient to reject
all such current/historical inputs. There are 1,000,000 checksum-compatible bodies,
including 100,000 zero-leading bodies beyond the 900,000-body narrower synthetic
subset. Assignment is unknown. The two residuals are visible in
`Registry\Provenance`, including the conflicting-example rejection risk.

**Faker:** CONTROL_CONSTRAINED, retaining CORROBORATED checksum provenance.
Six local mulberry32 draws use 1–9 first, then five 0–9, followed by the control.
The nonzero-leading subset is library sampling policy consistent with the
historical interval, not an exhaustive current allocation rule. Explicit signed
seeds normalize to uint32 and preserve global MT; null consumes one global seed
draw. `now` is ignored without inspection or a clock read. There are no retries,
vessel datasets, authority queries or registration requests. Generation is
independently tested against Python explicit products, PHP cumulative-sum
arithmetic and JavaScript seed/fixture verification; Faker-to-validator closure
is not used as arithmetic evidence.

**issued-example limitation:** Revenue's published worked specimen is a bounded official
formation witness, with no verified real-vessel assignment. The current IMO
specimen conflicts with the equation. No vessel existence lookup was performed;
universal issued-number coverage and absence of false negatives are unproved and
remain an open risk. Local success establishes no registration, assignment,
existence, ship identity/status, flag, ownership, unique or reserved number, or
nonassignment. Synthetic output may coincide with an issued ID. Bare digit
collisions cannot determine an issuing namespace. Company/Registered Owner,
MMSI and ENI require separate source qualification and APIs.

**Acquired source identities.**

Anonymous HTTP retrieval on 11 November 2026; SHA256 hashes below identify bytes
actually read. Source URLs, document identities and acquisition limits remain
here;
Copyrighted PDFs are not
distributed with this MIT package. Login pages are access receipts, not substitutes
for the acquired official CDN texts.

- **[imo-scheme.html](https://www.imo.org/en/ourwork/iiis/pages/imo-identification-number-schemes.aspx).** 65472. `5cbd22282b86f87073af71e0da3713388efb85b45e4b74768b81d90b82d5b161`.

- **[a1215-34.pdf](https://wwwcdn.imo.org/localresources/en/KnowledgeCentre/IndexofIMOResolutions/AssemblyDocuments/A.1215%2834%29.pdf).** 754580. `b80b93cd7efeed1716549190986a75ac2ec786483bd01c768450d194fe77a1f8`.

- **[cl5096.pdf](https://wwwcdn.imo.org/localresources/en/OurWork/IIIS/Documents/Circular%20Letter%20No.5096%20-%20Implementation%20of%20Resolution%20A.1215%2834%29%20-%20IMO%20Integrated%20Identification%20Number%20Scheme%20%28Secretariat%29.pdf).** 196349. `73f4b8a4848151b4ee091207863375d83bdcbfb826a3c07745386fd9a103f292`.

- **[spglobal-about.html](https://imonumbers.ihs.com/Home/About).** 21142. `9292718f5bbae694217f5ace7cafce273c778e925176532567a10e63fa67139f`.

- **[imo-extension.html](https://www.imo.org/en/mediacentre/pages/whatsnew-1827.aspx).** 52821. `92b7bc07e8f1ad5a65a33d289e8ea0ba12ee6f0ef4a6bd882075ca3edb78acb6`.

- **[imo-extension-faq.pdf](https://wwwcdn.imo.org/localresources/en/OurWork/IIIS/Documents/IMO%20Ship%20Number%20%26%20Extension%20FAQs.pdf).** 385261. `2aae4ae744a75ea96a902fc77bb8adbf4fc7667c3e1204a004f386dd5f45a1cc`.

- **[revenue-business-rules.pdf](https://www.revenue.ie/ga/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf).** 1007735. `924cd7fc5349485c1f1d048bd68e3092991817eb1f757c7348db0f90a1f07fad`.

<a id="global-cas-rn-provenance"></a>

## CAS Registry Number®

`global.cas_rn` · `Stdnum\Global\CasRn`

Two to seven decimal digits, two decimal digits, and one weighted modulo-ten digit. The canonical spelling includes two hyphens.

**Encoded fields.** Following the [CAS check-digit guide](https://www.cas.org/training/documentation/chemical-substances/checkdig), `sequenceNumber(): string` joins the first two groups without hyphens, retaining leading zeros. `checkDigit(): string` returns the last group. The sequence alone carries no information about the substance.

**Validation only.** The local parser cannot verify allocation. A CAS-authorised testing series for generation remains unqualified.

**PASS for local syntax and check digit, validator only.** CAS, a division of the American Chemical Society, identifies the field as a “unique and unambiguous identifier for a specific substance”. CAS assigns numbers sequentially when substances enter the CAS REGISTRY® database. Chemical composition, substance names and commercial rights cannot be recovered from the digits. The Registry uses the global Object facet. [CAS REGISTRY and assignment FAQ](https://www.cas.org/cas-data/cas-registry)

- **Grammar.** **SOURCED.** CAS's check-digit guide describes digits “separated into 3 groups by hyphens”. The left group has 2–7 positions, the next exactly two and the last one. Canonical output uses those two ASCII hyphens. As a library convenience, uninterrupted ASCII digits with the same unambiguous group widths also parse. All supplied digits survive, including zero in the second group or verifier. Other punctuation, partial grouping and padding outside the 5–10 digit envelope fail. [CAS, check-digit verification](https://www.cas.org/training/documentation/chemical-substances/checkdig).

- **Check.** **SOURCED.** Multiply the digit immediately before the verifier by 1, its neighbour to the left by 2 and continue to the left edge. The final digit equals the units digit of the sum. CAS's own worked diagram totals 33 and shows remainder 3. Both forms apply the same rule. Some transpositions and accidental chemical-reference collisions retain a valid check. [CAS, issuer's worked calculation](https://cdn.prod.website-files.com/650861f00f97fe8153979335/667a35b35eb69f5784bd1fbe_checkdig_image_small3.png).

- **Historical widths and padding.** **SOURCED** for the current upper bound and the older nine-digit ceiling described in NIST's historical code catalog. The current envelope retains all those widths. **UNSOURCED** for an issuer-wide first-group zero prohibition in the named CAS format. Numeric allocation is sequential, and differently padded inputs can validate. The contract keeps the supplied width and supplies no allocation or equivalence judgement. EPA's fixed-width, zero-filled TRI Chemical ID is a separate internal field. [CAS grammar](https://www.cas.org/training/documentation/chemical-substances/checkdig), [NIST FIPS 19-2, entry 600](https://nvlpubs.nist.gov/nistpubs/Legacy/FIPS/fipspub19-2.pdf), [EPA TRI data dictionary, field 37](https://www.epa.gov/system/files/documents/2023-08/TRI_Basic_Data_File_Documentation_RY2022_20230828.pdf).

**Generation and licensing.** The published equation yields syntactically possible strings. CAS reserves assignment to its registry and its Verified Partner Program addresses public publication and commercial use of assigned numbers. Its qualification documentation and registration FAQ supply no designated synthetic number series. This contract validates caller-supplied text. It contains no substance-to-number records, registry search, licensing determination or Faker. Public fixtures use independently constructed strings. The worked issuer calculation was inspected without querying the chemical database. A passing value provides no evidence of substance existence, registry membership, unique association, ownership or commercial rights. [CAS Verified Partner Program](https://www.cas.org/training/documentation/chemical-substances/cas-rn-verified-partner-program), [CAS assignment FAQ](https://www.cas.org/cas-data/cas-registry)

The reference denotes a substance. Raw grouped output is the default for string and JSON presentation. Callers can request full masking with `CasRnFormat::Masked`.

<a id="global-duns-provenance"></a>

## D&B D-U-N-S Number

`global.duns` · `Stdnum\Global\Duns`

`global.duns` identifies the Dun & Bradstreet business-location field under the global Company facet. The issuer calls it a “nine-digit non-indicative numbering sequence” assigned at the level of a distinct operation. Eligible businesses include sole proprietorships, so a number can link a person to a business location. String conversion and JSON return canonical text. Select the masked format for display. [D&B factsheet, p. 1](https://hello.dnb.com/rs/145-JUC-481/images/DACH_FS_D-U-N-S-Nr_EN.pdf)

- **Width, alphabet and zeros.** **SOURCED.** The D&B Direct glossary identifies “a unique 9-digit number identifying a business” and specifies a zero-padded numeric response. Its machine input excludes dashes and spaces. The compact form is nine ASCII digits, including leading zeros. Truncation or integer conversion can change the identifier. [D&B Direct glossary](https://docs.dnb.com/direct/2.0/en-US/glossary).

- **Display.** **SOURCED.** D&B shows the hypothetical Gorman Manufacturing number as both `80-473-5132` and `804735132`. The parser accepts exactly that 2–3–4 hyphenation and the compact form. `DunsFormat::Separated` explicitly discloses the grouped value. Arbitrary punctuation and whitespace can conceal malformed input. The University of Delaware publishes its own zero-prefixed, grouped DUNS alongside a separately labelled UEI. [D&B sandbox example](https://docs.dnb.com/direct/2.0/en-US/developer/sandbox) · [Delaware research office](https://research.udel.edu/research-administration/proposal-guide/).

- **Check digit and historical reserve.** **SOURCED for their stated periods.** NBSIR 74-466, informational Appendix B on D-U-N-S, describes a final “Mod 10, double-one-double-one check digit” and the first 100,000 bodies for subscriber-internal establishments. OpenPeppol ICD 0060 retains historical structure text but explicitly records “Check digits were removed to get a bigger number area”. Its validation column requires nine decimal digits. A global check would reject valid later series. The standalone number encodes no issue date. The precise transition date and current issuer allocations are **UNSOURCED** here. Parsing checks neither checksum nor prefixes, so a mistyped control or unallocated series can pass. [NBS proceedings, Appendix B](https://nvlpubs.nist.gov/nistpubs/Legacy/IR/nbsir74-466.pdf) · [OpenPeppol v9.7, DUNS row](https://docs.peppol.eu/edelivery/codelists/v9.7/Peppol%20Code%20Lists%20-%20Participant%20identifier%20schemes%20v9.7.html).

**Generation.** Native generation is `LEXICAL_ONLY`. One local inclusive draw from 1,000,000 through 999,999,999, padded on the left to nine digits, excludes the historical subscriber-internal block as a construction choice. This preserves single and double leading zeros. The clock is ignored. The fixtures sample the documented modern lexical domain without assuming an allocation sequence, active status, ownership, nonassignment or exclusivity. The issuer's customer test data and business directory are outside the package.

The US federal transition to SAM UEI on 4 April 2022 changed the identifier of record for federal awards. The standalone D-U-N-S Number continues as D&B's international identifier. CAGE/NCAGE, UEI, the optional EFT/DUNS+4 extension and a Peppol participant identifier are separate fields. [GSA transition and UEI contract](us.md#us-uei-provenance) · [CAGE/NCAGE](us.md#us-cage-provenance)

<a id="global-eic-provenance"></a>

## Energy Identification Code (EIC)

`global.eic` · `Stdnum\Global\Eic`

**Encoded fields.** `issuingOfficeCode(): string` and `objectTypeCode(): string` read the first two positions and the following character. The [ENTSO-E reference manual 5.5 §5.3][source-1] specifies “The 2-characters identifying the LIO” and “One character identifying the object type that the EIC code represents.” `localCode(): string` preserves the twelve characters allocated by the local issuing office in positions 4–15, including any minus signs. `checkCharacter(): string` returns the final character. The local allocation rules vary. A code does not establish a registered energy market participant.

Two office digits, one of seven object types, twelve local characters and an alphanumeric modulus-37 control.

**Validation only.** ENTSO-E restricts the algorithm to checking allocated codes or allocation by an authorised issuing office.

**PARTIAL, validator only.** ENTSO-E administers the Energy Identification Coding scheme as Central Issuing Office (CIO). Authorised Local Issuing Offices (LIOs) allocate codes to energy-market objects. Offices and codes cross EU boundaries. The registry therefore uses the global scheme and the Object facet. Parties can be natural persons. [ENTSO-E, scheme and offices](https://www.entsoe.eu/data/energy-identification-codes-eic/), [ENTSO-E's IANA namespace registration, Security and Privacy](https://www.iana.org/assignments/urn-formal/eic)

- **Representation.** **SOURCED.** The implementation guide states “EIC codes are based on a 16-character alphanumeric code.” Reference manual §§5.2–5.3 separate office (2), type (1), LIO-chosen body (12) and check character (1). The body permits ASCII digits, uppercase English letters and hyphen. The final character permits uppercase letters and digits. Exact input is canonical, including leading zeros and internal hyphens. No separators or case folding. [ENTSO-E EIC reference manual, release 5.5][source-1], [EIC data exchange guide v1.2, §5][source-2].

- **Office.** **CORROBORATED** for a two-decimal-digit office profile. The central manual calls them two characters. Estonian LIO Elering calls them “the first two digits in the EIC code” and identifies its own code. Central examples and Latvia's LIO examples agree. A historical or future nondecimal LIO would fail. All decimal pairs pass the office check irrespective of allocation. [Elering, EIC code](https://www.elering.ee/en/electricity-data-exchange), [Latvian LIO examples](https://ast.lv/en/content/energy-identification-codes), [ENTSO-E reference manual §5.3][source-1].

- **Object and history.** **SOURCED.** The third character identifies X party, Y area, Z measurement point, W resource, T tie-line, V location or A substation. Germany retains local X balance-group codes. Document revisions added resource objects and refined the substation definition. The June 2002 revision removed the asterisk. **UNSOURCED** for a complete earlier alphabet, its arithmetic and exhaustive LIO-specific allocation rules. This current profile can reject old records and accept locally impossible bodies. [Reference manual, revision history and §4.2][source-1].

- **Check character.** **SOURCED.** Number the characters of `0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ-` from 0 through 36. Weight the fifteen body characters 16 down to 2. The last character supplies the unique value which makes the complete weighted sum divisible by 37. A resulting 36 cannot serve as the final character. The calculation and issuer illustrations qualify checksum corroboration. [ENTSO-E data exchange guide v1.2, §5][source-2].

ENTSO-E restricts its calculation to checking allocated codes or allocation by an authorised LIO. The library supplies a validator only. The tests use published office examples and deliberately damaged inputs. Structural success gives no assurance of allocation, registration, holder identity or current market activity. No register or personal existence lookup was performed. [ENTSO-E restrictions and worked example][source-2]

<a id="global-eid-provenance"></a>

## GSMA eUICC Identifier (EID)

`global.eid` · `Stdnum\Global\Eid`

Thirty-two decimal digits with the GSMA whole-number modulo-97 control, including historical E.118-based numbers.

**Generation.** Two designated EIDs in GSMA SGP.23-3 Annex A.1.

**PASS for the complete numeric EID.** GSMA SGP.29 v1.1 identifies the EID as a “unique global serial number for eUICCs”. It identifies the chip across its subscriptions and profiles. ICCID addresses the SIM or profile, IMSI the subscription, IMEI/IMEISV the equipment or its software version, and a payment-card PAN a different account. The Registry selects the international Object scheme as `global.eid`. GSMA lists SGP.29 v1.1 (22 March 2024) and v1.0 (31 July 2020) as active. [GSMA SGP.29 §§1–2, 6–8][source-3], [GSMA specification status](https://www.gsma.com/solutions-and-impact/technologies/esim/esim-specification/)

- **Text and width.** **SOURCED.** GSMA requires “The length of the EID SHALL be 32 digits.” SGP.22 §3.3.1 specifies the ASCII decimal glyphs for numeric text. All 32 positions survive, including initial zeros. A grouped illustration, binary ASN.1 octets and an EID-prefixed QR payload require decoding before this numeric-text interface. [SGP.29 §8][source-3], [SGP.22 v2.6.1 §§3.3.1, 4.3.1][source-4].

- **Modern and historical body.** **SOURCED.** In SGP.29, the first 30 positions contain a variable-width EUM Identification Number followed by the manufacturer-specific serial. The EIN can include several delegated range-holder identifiers. GSMA assigns the first level. Requirement AE.R02 reserves 89 for the older E.118-based allocation. Section 2 preserves its earlier EIDs. SGP.22 v2.6.1 §4.3.1 records the earlier eight-digit IIN beginning 89 and the addition of the modern scheme at v2.3. No single split, issuer list or leading pair is required across both regimes. Unknown, cancelled or unassigned ranges can pass. [SGP.29 §§2, 9–10, 13][source-3], [SGP.22 §4.3.1][source-4].

- **Terminal check.** **SOURCED.** For allocation the manufacturer substitutes 00 for the two terminal digits, takes the full decimal remainder modulo 97, then subtracts that remainder from 98 and pads to two digits. For verification GSMA separately prescribes a remainder of one for the full 32-digit decimal number. Both historical and modern EIDs use this test. In the three boundary residue classes, the verification equation also accepts 00, 01 or 99 in place of the respective calculated 97, 98 or 02. These alternate suffixes have no allocation guarantee. The tests cover all 97 residue classes and exercise single-digit mutations at every position. [SGP.29 §10][source-3], [SGP.02 v3.2 §2.2.2 and Annex J](https://www.gsma.com/newsroom/wp-content/uploads//SGP.02_v3.2_updated.pdf).

- **Generation.** **SOURCED.** Annex A.1 of SGP.23-3 provides EID1 and EID2 for server conformance tests. Their 16 octets encode the decimal digits high nibble first. Both have remainder one. A single portable seeded draw chooses those unchanged values in table order. Seed 42 selects EID2. These exact fixtures can recur. Their use conveys no assignment, nonassignment or uniqueness guarantee. [SGP.23-3 v3.1 Annex A.1, pp. 196–197](https://www.gsma.com/esim/wp-content/uploads/2023/12/SGP.23-3-v3.1.pdf).

The historical examples in SGP.02 Annex J and GSMA's test constants provide independent positive evidence. A persistent chip serial can link observations of an individual device. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Local arithmetic cannot identify a range holder or manufacturer, authenticate a chip, prove assignment or identify an active subscriber. No device or subscriber lookup was used. GSMA retains the rights in its specifications. Authority originals stay outside the MIT package.

<a id="global-air-waybill-provenance"></a>

## IATA airline air waybill number

`global.air_waybill` · `Stdnum\Global\AirWaybill`

**Encoded fields.** `carrierCode(): string` returns the issuing carrier’s three positions. `serialNumber(): string` preserves the eight-digit serial including the control. [IATA Resolution 600a, attachment B §2.1][source-5] specifies “Air Waybill Number” and “The issuing carrier’s three-digit IATA airline code number”. `checkDigit(): string` reads the last digit of the serial. [IATA DG AutoCheck](https://dgautocheck.iata.org/help/AirWaybillnumbervalidation.html) states “The 11th is a check digit (unweighted Modulus 7).” Carrier identity and shipping status require separate checks.

`global.air_waybill` identifies the airline-issued air waybill (AWB) under IATA Resolution 600a, including the master document for a consolidation. The global Document facet describes the contract of carriage. Resolution 600a, Attachment B, §2.1 names the field “Air Waybill Number” and requires “The issuing carrier’s three-digit IATA airline code number”. The resolution has indefinite expiry. Its 2026 Canadian handbook reproduction took effect on 1 October 2026. Earlier worldwide handbook editions reproduce the same arithmetic and printed field. [IATA Canadian handbook, edition 49][source-5] · [IATA worldwide handbook, edition 47](https://www.iata.org/contentassets/e9cb5a72b88f4f68a5cfc572a50b60c9/cah801-47-en-final.pdf)

- **Width, alphabet and prefix.** **SOURCED.** Three decimal digits identify the issuing carrier and eight more form its serial including the control. All eleven positions enter the compact string, including leading zeros. IATA lists `777-12345675` in its specimen. SARS prints a leading-zero carrier in its own example. No carrier or prefix directory is necessary for this structural check. [Resolution 600a, Attachment A §§5.1.1–5.1.5 and Appendix A][source-5] · [SARS goods declarations, Air Freight, p. 40](https://www.sars.gov.za/wp-content/uploads/Ops/Policies/SC-CF-55-A01-Completion-of-Goods-Declarations-External-Annexure.pdf).

- **Presentation.** **SOURCED.** The printed right corners place a hyphen after the prefix. The form permits one space between serial digits four and five. The compact representation retains only digits. The parser recognizes these boundaries only. Explicit `AirWaybillFormat::Separated` produces the hyphenated 3–8 rendering. [Resolution 600a, Attachment B §§2.1.2–2.1.3][source-5] · [IATA DG AutoCheck](https://dgautocheck.iata.org/help/AirWaybillnumbervalidation.html).

- **Control.** **SOURCED.** Divide the seven serial data digits by seven. Append the remainder (0–6) as serial digit eight. The prefix lies outside this calculation. For serial body 1234567 the remainder is 5. A different prefix can pass with the same serial, and a different serial with the same remainder can also pass. [Resolution 600a, Attachment B, Appendix D][source-5] · [Australian Border Force check-digit specification](https://www.abf.gov.au/sdg-subsite/Pages/Check-Digit-Algorithms/Air-Waybill-Number-Validation.aspx).

- **Operational exceptions.** A house AWB is a forwarder’s separate field. A carrier code alone, package tracking identifier, or barcode with appended piece information has a different scope. US customs also accepts non-IATA carrier codes and permits arbitrary eight-digit serials for certain non-revenue, company-material, international-mail and post-entered shipments. A customs message using those allowances may fail this IATA check. Resolution 600a §2.1.4 prohibits reissue within twelve months. Offline parsing checks neither issue dates nor reassignment, carrier assignment, consignment existence, ownership or delivery. [CBP ACE Air Import, AWB, Notes 1–4](https://www.cbp.gov/sites/default/files/2025-01/ACE-Air-Import_Msg_Line_Identifiers_January_10%20_2025_508.pdf).

**Disclosure.** Cargo tracking services take the AWB to retrieve shipment milestones. String conversion and JSON return canonical text. Select the masked format for display. Select the separated format for the hyphenated print form. [CargoAi tracking interface](https://cargoai.readme.io/reference/interline-tracking)

**Generation.** CargoAi uses the prefix `000` to identify its mock airline. Native generation uses that one prefix as a local fixture policy. One local Mulberry32 draw selects a serial in the range 0 through 9,999,999. The generator pads it to seven positions and appends the remainder. The clock has no effect. This produces synthetic serials across the mock-prefix domain. The documentation supplies no IATA reservation for that prefix or guarantee against a collision. The package ships independent code, numerical test facts and short attributed citations. IATA retains publication rights. The manuals, carrier directory, tracking data and source documents stay outside the distribution. [CargoAi mock-prefix documentation](https://cargoai.readme.io/reference/interline-tracking) · [IATA coding database](https://www.iata.org/en/publications/manuals/airline-airport-location-coding-databases/airline-coding-database/)

<a id="global-eui48-provenance"></a>

## IEEE 48-bit Extended Unique Identifier

`global.eui48` · `Stdnum\Global\Eui48`

Six individually and universally administered octets with their leading zeros.

**Generation.** The IANA documentation block 00-00-5E-00-53-00 through 00-00-5E-00-53-FF.

**PASS for the modern OUI-based individual EUI-48 profile.** The IEEE Registration Authority defines the entity as “a string of six octets” and calls its example “an example EUI-48”. The IEEE assigns an address block to an organization, whose assignee administers the extension. EUI-48 is a complete object identity. An OUI alone, EUI-64, a local MAC or a multicast group belongs to a different scope. [IEEE RA guidelines, Table 6 and EUI section][source-6]

- **Text and width.** **SOURCED.** Twelve hexadecimal digits represent six octets in canonical order. IEEE shows compact and hyphen-separated spelling. IETF YANG specifies colon-separated octets and Cisco specifies three dotted groups of four hex digits. The parser preserves all leading zeros, folds case and compacts these complete forms. Mixed punctuation, shortened octets, bit-reversed presentations and eight-octet identifiers fall outside the interface. [IEEE RA Table 6][source-6] [RFC 9911, mac-address](https://www.rfc-editor.org/rfc/rfc9911.html) [Cisco 10000 Series SIP and SPA guide](https://www.cisco.com/c/dam/en/us/td/docs/ios/12_2sb/hdn_34sb/10spasw_2.pdf).

- **Scope bits and null.** **SOURCED.** The two least-significant bits of the first octet are zero for individual universally administered addresses derived from IEEE OUI assignments. IEEE excludes group addresses and designates all-zero as null. Retired IAB and existing MA-L/M/S allocations can satisfy the same profile. Pre-1985 BlockID assignments with the X bit set are historical Ethernet addresses outside this OUI-based profile. No prefix database or inferred manufacturer is used. Lexical success admits unallocated or duplicated identifiers and establishes neither object existence nor legitimate assignment. [IEEE RA guidelines, OUI note and Null EUI][source-6].

- **Generation.** **SOURCED.** IANA administers the 256 unicast documentation addresses from 00-00-5E-00-53-00 through 00-00-5E-00-53-FF. One seeded draw supplies the last octet. These values can recur across documents and test runs. [RFC 9542 §§2.1.3–4](https://www.rfc-editor.org/rfc/rfc9542.html#section-2.1.4).

Tests use the IEEE example, IANA documentation addresses and synthetic bit combinations. No device, vendor or interface lookup occurs. The value can track a physical device.

The modern universally administered individual Ethernet address provides a narrower correspondence to Python 2.2 `mac`. The module covers additional address classes and uses an offline manufacturer table. It rejected 69 PHP positives and accepted one PHP negative on 294 independent fixture rows. JavaScript 1.16.0 has no corresponding module. [IEEE Registration Authority FAQs](https://standards.ieee.org/faqs/regauth/).

<a id="global-iccid-provenance"></a>

## Integrated Circuit Card Identifier (ICCID)

`global.iccid` · `Stdnum\Global\Iccid`

**PARTIAL.** ITU-T E.118 (09/2025) §8 calls the telecommunications primary account number for a SIM the “integrated circuit card identifier (ICCID)”. It identifies a removable UICC or a profile in an eUICC. A single chip can hold multiple profiles. The Registry uses the global Object facet. The physical device's IMEI, subscriber's IMSI, embedded chip's EID, and financial payment-card PAN have separate purposes. Lexical collisions with another type remain possible. [ITU-T E.118 (09/2025), §§1, 6, 8](https://www.itu.int/rec/T-REC-E.118-202509-I)

- **Current number.** **SOURCED.** E.118 §6 says “The PAN shall be 19 digits long.” The telecommunications major industry identifier is 89. It is followed by an E.164 geographic or shared code, issuer information, individual account digits and a final Luhn digit. Geographic E.164 codes have one to three positions. The assignee portion including 89 and the country code occupies up to seven positions in §6. National sub-assignments can extend the header under Annex A. Every decimal zero has its supplied position. [ITU-T E.118 §§6–8 and Annex A](https://www.itu.int/rec/T-REC-E.118-202509-I).

- **Historical and interface widths.** **SOURCED** for the union of complete profiles. E.118 §1 preserves previous assignments. GSMA SGP.02 v3.2 gives decimal examples of lengths 10, 19 and 20. Broadband Forum's Device.Cellular.Interface.{i}.USIM.ICCID has a 6–20 digit envelope, identifies 19 as the historical E.118 maximum and allows 20 for GSM. Its components imply the minimum of six. These historical and interface widths do not describe new E.118 allocations. Nonstandard vendor serials, incomplete numbers and vendor commands with extra digits can fail. [GSMA SGP.02 v3.2, common data types](https://www.gsma.com/newsroom/wp-content/uploads//SGP.02_v3.2_updated.pdf), [Broadband Forum TR-181, USIM and eSIM profile ICCID](https://usp-data-models.broadband-forum.org/tr-181-2-20-0-usp.html), [1NCE, published SIM identifier conventions](https://help.1nce.com/docs/v2/sim-cards/sim-cards-knowledge/).

- **Padding and check.** **SOURCED.** GSMA SGP.22 v2.6.1 §5.2.1, table 21 permits final uppercase F as interface padding for a 19-digit ICCID. Its examples with and without the nibble identify the same profile. The canonical string contains the digits in normal order. Swapped BCD octets, spaces and punctuation are outside that representation. E.118 §6 requires a “Parity check digit computed according to the Luhn formula”; TR-181 includes that last digit for its complete-number envelope. Intentional padding in GSMA text is removed before checking. A missing verifier, operator-specific representation or transcription error preserving Luhn can give a misleading result outside the qualified profiles. [GSMA SGP.22, common data types][source-4], [ITU-T E.118 §6](https://www.itu.int/rec/T-REC-E.118-202509-I), [Broadband Forum TR-181](https://usp-data-models.broadband-forum.org/tr-181-2-20-0-usp.html).

- **Issuer membership.** **UNSOURCED** for any single prefix split or cross-period allocation table capable of deciding SIM assignment offline. E.118 §7 gives geographic responsibilities to national administrations and §1 identifies TSB's shared-resource role. Any 89-prefixed body within the length and checksum rules passes. A charge card can share that format. [ITU-T E.118 §§1, 6–8 and Annex A](https://www.itu.int/rec/T-REC-E.118-202509-I).

**Faker.** A single seeded draw selects ICCID_OP_PROF1 or ICCID_OP_PROF2 from GSMA's server test specification, in that order. Annex A.1 supplies their ten BCD octets, with an explicit non-swapped rendering rule. Reversing the two nibbles of each octet and discarding the final filler yields two 19-digit Luhn-valid specimens. Only those exact specimens form the generation domain. The selection makes no claim of current assignment, availability or exclusive reservation. [GSMA SGP.23-3 v3.1 Annex A.1, pp.198–199](https://www.gsma.com/esim/wp-content/uploads/2023/12/SGP.23-3-v3.1.pdf)

GSMA's worked examples exercise shorter, current, padded and 20-digit forms. Local checks prove no carrier, subscription, active SIM, service status, holder or device ownership. No live SIM or carrier dataset was used. String conversion and JSON return canonical text. Select the masked format for display.

<a id="global-imsi-provenance"></a>

## International Mobile Subscription Identity

`global.imsi` · `Stdnum\Global\Imsi`

**Encoded fields.** `mobileCountryCode(): string` returns the three MCC digits. [ITU-T E.212 (06/2024) §3.3](https://www.itu.int/rec/T-REC-E.212-202406-I) states “The MCC is the first field of the IMSI, is three digits in length”. Shared and private assignments exist. The field cannot establish location or the boundary between the network and subscriber codes.

Six to fifteen decimal digits. Country-dependent MNC boundaries are not inferred.

**Generation.** Two exact IMSI responses from the ETSI SIM simulator.

**PASS for structural validation.** ITU-T E.212 §3.2 defines the “international mobile subscription identity (IMSI)” as identifying “a unique subscription”. Network operators assign the subscription component. An equipment IMEI, SIM/profile ICCID, eUICC EID, telephone number or network code alone identifies a different object. [ITU-T E.212 (06/2024), §§3 and 6](https://www.itu.int/rec/T-REC-E.212-202406-I)

- **Decimal field and width.** **SOURCED.** E.212 §6.1 caps the complete number at 15 decimal digits. ETSI TS 103 280 §6.7 gives “[0-9]{6,15}” for the same identity, including a 15-digit example. Preserve every zero. The electronic text excludes signs, blanks, field labels and BCD filler. A six-digit candidate can be a complete 3+2+1 construction or just a network code in a different context. [ETSI dictionary §6.7](https://www.etsi.org/deliver/etsi_ts/103200_103299/103280/02.16.01_60/ts_103280v021601p.pdf).

- **Components and periods.** **SOURCED.** Three MCC digits precede a two- or three-digit MNC and the MSIN. National policy and the operator determine the split and subscriber length. Both 2001 and Release 19 describe this composition. The validator accepts the combined field and makes no MCC/MNC allocation or checksum decision. This admits unused prefixes, nonexistent subscriptions and many unrelated decimal values. Field-separated text and encoded protocol fields are outside the accepted textual representation. [3GPP TS 23.003 Release 19 §2.2](https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/19.06.00_60/ts_123003v190600p.pdf) [Release 4 §2.2](https://www.etsi.org/deliver/etsi_ts/123000_123099/123003/04.02.00_60/ts_123003v040200p.pdf).

- **Generation.** **SOURCED.** One seeded draw chooses identity response 1 or 3 from the SIM simulator's conformance test. The finite domain preserves the leading 001. E.212 Appendix III also allows MCC 999 in private networks, so that prefix alone cannot establish an unused subscription. [ETSI EN 300 607-4 §27.22.4.7.5](https://www.etsi.org/deliver/etsi_en/300600_300699/30060704/05.01.00_40/en_30060704v050100o.pdf).

Real subscriber data and assignment checks are outside the evidence. The registry exposes format-only corroboration. String conversion and JSON return canonical text. Select the masked format for display. Fixtures use designated simulator identities and constructed lexical boundaries.

<a id="global-meid-provenance"></a>

## Mobile Equipment Identifier

`global.meid` · `Stdnum\Global\Meid`

Fourteen hexadecimal positions with an 8/6 representation in the URN. Optional printed controls use hexadecimal or decimal Luhn according to the representation. The RFC URN omits the control.

**Encoded fields.** `urnManufacturerCode(): string` returns eight uppercase hexadecimal positions. `urnSerialNumber(): string` returns the next six with leading zeros intact. Both read the canonical body after conversion from any supported spelling. [RFC 8464 §§3–4](https://www.rfc-editor.org/rfc/rfc8464.html#section-4.1) describes the “MEID format” and specifies “Manufacturer-Code = 8HEX” and “Serial-Number = 6HEX”. These fields disclose device information. [GHA SC.R4002-0 v12.0, p. 5][source-7] also defines a “Segmented MFR Code”. One position moves from the serial to the manufacturer allocation, giving a 9/5 split. The URN methods always preserve the 8/6 spelling. No offline discriminator, manufacturer assignment or actual serial boundary is implied.

**Validation only.** Even the TIA test/prototype blocks require assignment. No public synthetic serial domain was established.

**PARTIAL, validator only.** TIA administers the manufacturer code for the Mobile Equipment Identifier (MEID) and manufacturers assign the serial. The identifier persists with the device. The compact value contains exactly 14 uppercase hex digits, eight for the manufacturer field and six for the serial. Retain the field widths on every input path. IMSI identifies a subscription, ICCID a card or profile, EID an eUICC, and IMEISV includes a software-version field. The MEID and IMEI allocation systems overlap for designated multimode devices only. [TIA numbering administration](https://tiaonline.org/our-work/industry-programs/numbering-administration/meid/), [3GPP2 GHA assignment guidelines v12 §§2 and 5][source-7], [RFC 8464 §§3–4](https://www.rfc-editor.org/rfc/rfc8464.html).

- **Underlying value and ranges.** **SOURCED** for the documented envelope. S.R0048-A §4.2 gives the 8+6 hex positions with regional byte A0–FF. The current TIA page also lists decimal-only 97, 98 and 99 multimode ranges. Preserve all 14 positions, including serial zeros. Normalize ASCII hex case. Accept bare hex and the seven space-separated octets illustrated in X.S0008-A Annex B. Other punctuation or an ordinary IMEI prefix fails. This geometry can also occur in an SF_EUIMID card identifier. Input context determines which field is being processed. [3GPP2 S.R0048-A §4.2](https://tiaonline.org/wp-content/uploads/2018/05/3G_Mobile_Equipment_Identifier__MEID_.pdf), [TIA MEID ranges](https://tiaonline.org/our-work/industry-programs/numbering-administration/meid/), [3GPP2 X.S0008-A Annex B][source-8].

- **Decimal rendering.** **SOURCED.** Annex A specifies two independently zero-filled decimal fields of widths 10 and 8. They encode at most 32 and 24 bits respectively. Accept contiguous decimal text or the illustrated 5/5/4/4 single-space display. Convert the two fields independently back to 8+6 hex places. The bounds prevent truncation and aliasing. The optional decimal check is supported on the contiguous rendering. Annex A discourages this alternate display for an all-decimal multimode body. Parsing a MEID does not convert an IMEI between bases. For a display IMEI starting with `99`, call `toMeid()` on the IMEI object. It preserves the first fourteen digits. Other IMEI prefixes give `null`. [3GPP2 X.S0008-A Annex A and footnote][source-8], [TIA FAQ questions 15–15a](https://tiaonline.org/wp-content/uploads/2026/04/MEID-FAQ-_April_21_2026_TIA_.doc).

- **Optional printed control.** **SOURCED.** Annex B says “The check digit is not part of the MEID”. A contiguous 14-position body needs no control. On a 15-position input use ordinary decimal Luhn for an all-decimal body or radix-16 Luhn for a body containing A–F. On a 19-position decimal rendering compute decimal Luhn over all 18 decimal digits. A wrong supplied digit fails. A correct control disappears from canonical text. Detection credits a checksum only when the input supplied one. An unchecked spelling can accept a transcription error. The annex's independent hex and decimal examples encode the same body with different controls. [3GPP2 X.S0008-A Annex B][source-8].

- **URN.** **SOURCED.** RFC 8464 §3 identifies the namespace and specifies an eight-hex-digit field, a hyphen, then six hex digits. Accept this exact field grammar with the case-insensitive RFC ABNF literals. Its example omits the check digit. Unknown namespaces, appended check digits, extra components and broken separators fail. [RFC 8464 §§3, 4.1 and 4.2.4](https://www.rfc-editor.org/rfc/rfc8464.html).

- **Allocation and history.** **UNSOURCED** for universal assignment and historical exceptions. GHA guidelines §18 notes earlier GDA allocations before January 2010. The TIA FAQ dated 21 April 2026, questions 25–26, documents hexadecimal A0–A2 and decimal 99 in use. Only the decimal 99 profile supports the [shared IMEI spelling](../guide/global-relationships.md#audiovisual-versions-and-equipment). The administrator's wider structural list includes ranges that need not have issued assignments. No historical range outside the stated grammar is inferred. A reserved or unassigned manufacturer or serial can pass, and an exceptional, independently issued historical number outside it could fail. [GHA guidelines §§5 and 18][source-7], [TIA FAQ questions 25–26](https://tiaonline.org/wp-content/uploads/2026/04/MEID-FAQ-_April_21_2026_TIA_.doc).

Offline validation cannot establish device registration, authenticity, ownership, location or subscriber identity. No device or manufacturer register was queried. RFC 8464 §6 describes tracking risks. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. GHA test/prototype blocks are allocated resources. No independently designated synthetic generation range was established. [RFC 8464 §6](https://www.rfc-editor.org/rfc/rfc8464.html), [3GPP2 GHA guidelines §18][source-7].

Retain the assigned-block safeguard and validator-only support. GHA §§10.4.3 and 18 distinguish manufacturer code `A0000000`, allocated in small quantities to test or prototype mobiles, from `FFFFFFFF`, reserved without a public fixture designation. TIA requires an application for test blocks and describes internal test facilities as their intended use. Arbitrary serials could identify operational or prototype devices. Allocation remains external to the parser. Reopen on a GHA designation or grant identifying exact serials that may be redistributed as non-operational fixtures. Generating from other allocation space would remove this safeguard. [GHA assignment guidelines, §§10.4.3 and 18][source-7] · [TIA test-block assignment letter](https://tiaonline.org/wp-content/uploads/2018/05/Letter_on_Assignment_of_Test_Mobile_Blocks_for_MEIDs.pdf)

<a id="global-vin-provenance"></a>

## Vehicle Identification Number (VIN)

`global.vin` · `Stdnum\Global\Vin`

**Encoded fields.** `wmi(): string`, `vds(): string` and `vis(): string` return the 3, 6 and 8 characters of the world manufacturer identifier, vehicle descriptor and vehicle indicator sections. [ISO 3779:2009 §§4.2–4.4][source-9] states “The WMI shall be the first section of the VIN”. A three-character WMI can be shared by low-volume manufacturers.

Under the [Irish NSAI allocation scheme](https://www.nsai.ie/certification/automotive/transport-schemes/world-manufacturer-identifier/), a third character of `9` accompanies an extension at VIN positions 12–14 for manufacturers producing fewer than 500 vehicles per year. [ISO 3779 §4.4][source-9] places those positions in the VIS. `extendedWmi(): ?string` returns the WMI followed by those three characters when position 3 is `9`, otherwise `null`. Treat the six characters as a candidate. Allocation rules vary by jurisdiction. The VIN alone cannot establish production volume, an assigned maker, model year or assembly plant under this global profile.

**PARTIAL.** ISO 3779 defines the VIN as a “structured combination of characters assigned to a vehicle by the manufacturer for identification purposes”. ISO 3780 covers the world manufacturer identifier (WMI) within that number. The global Object contract checks the documentary representation for road vehicles. ISO confirmed its 2009 edition in 2024. [ISO 3779:2009](https://www.iso.org/standard/52200.html), [ISO 3779, §§3–4 and Annex A][source-9], [National Standards Authority of Ireland, WMI](https://www.nsai.ie/certification/automotive/transport-schemes/world-manufacturer-identifier/)

- **Field widths.** **SOURCED.** ISO §§4.2–4.4 give three characters for the manufacturer, six for the descriptor and eight for the indicator, “the last four being numerical”. All 17 positions and their zeros survive parsing. A transcription error can still leave a valid shape. [ISO 3779, §§4.2–4.4][source-9].

- **Alphabet and presentation.** **SOURCED.** Sections 4.5–4.7 permit decimal digits and uppercase ASCII letters except I, O and Q. Documentary text occupies one line with no blanks or dividers. A physical marking can include line breaks and manufacturer's dividers. Such a marking requires transcription before parsing. [ISO 3779, §§4.5–4.7][source-9].

- **Ninth position.** **SOURCED** for the market distinction. US 49 CFR §565.15(c) specifies transliteration, weighted modulo 11 and X for remainder ten in the regulated market. EU Regulation 2021/535 also specifies a ninth-position check for its covered vehicles. The older EU 19/2011 model B plate and ISO Annex A.4 illustrate an A in position nine. Global syntax admits letters at that position and can accept numbers that fail mandatory destination-market checks. [US §565.15(c)][source-10], [EU 19/2011 Annex I](https://eur-lex.europa.eu/eli/reg/2011/19/oj/eng), [EU 2021/535 Annex II](https://eur-lex.europa.eu/legal-content/EN/TXT/?uri=CELEX%3A32021R0535).

- **History and allocation.** **SOURCED** for shorter historical numbers in NHTSA's pre-1981 documentation. **UNSOURCED** for a single worldwide grammar covering earlier manufacturer serials. These fall outside this 17-character contract. The last five digits, model-year and plant have additional meanings in US rules for specified vehicles. The ISO profile has no universal manufacturer-allocation, model-year, or powertrain rejection. Unassigned WMI combinations and fictitious vehicle serials can pass. [NHTSA, 2013 coding manual, Vehicle Identification Number](https://static.nhtsa.gov/nhtsa/downloads/GES/GES13/2013%20FARS%20NASS%20GES%20C%26V%20Manual.pdf), [49 CFR §565.15(d)][source-10].

**Faker and reality evidence.** ISO Annex A labels its examples illustrative. Figure A.4 supplies a French example with an A filler in position nine, a fixed model/plant section and a six-digit sequential field. The Faker keeps its first eleven characters and makes one inclusive draw from 0 to 999999, printed as six digits. This models that historical illustration. It confers no right to issue numbers and may collide with an issued value. Figures A.1–A.4 and the US worked calculation provide positive syntax controls. No vehicle, owner or stolen-vehicle data was queried. [ISO 3779 Annex A][source-9], [49 CFR §565.15, table VI][source-10]

The Court of Justice of the European Union explains that a VIN can be personal data for a recipient with means to identify the owner. String conversion and JSON return canonical text. Select the masked format for display. Local success establishes neither vehicle existence, legal status, ownership, registration nor assignment to a manufacturer. [CJEU, C-319/22, paragraphs 44–49](https://eur-lex.europa.eu/legal-content/EN/TXT/?uri=CELEX:62022CJ0319)

[source-1]: https://eepublicdownloads.entsoe.eu/clean-documents/EDI/Library/EIC_Reference_Manual_Release_5_5.pdf
[source-2]: https://eepublicdownloads.entsoe.eu/clean-documents/EDI/Library/cim_based/EIC_Data_Exchange_IG_v1.2.pdf
[source-3]: https://www.gsma.com/solutions-and-impact/technologies/esim/wp-content/uploads/2024/03/SGP.29-v1.1.pdf
[source-4]: https://www.gsma.com/esim/wp-content/uploads/2025/04/SGP.22-v2.6.1.pdf
[source-5]: https://www.iata.org/contentassets/d9138a46fa3c417e9f03cd02833360b6/cah803-49-en-final.pdf
[source-6]: https://standards.ieee.org/wp-content/uploads/import/documents/tutorials/eui.pdf
[source-7]: http://www.3gpp2.org/Public_html/Specs/SC.R4002-0_v12.0_GHA_%20Guidelines_for_MEID_December_2016.pdf
[source-8]: http://www.3gpp2.org/Public_html/Specs/X.S0008-A_v2.0_20140321.PDF
[source-9]: https://cdn.standards.iteh.ai/samples/52200/7d8a69aee84c4ad28231053f49f4966e/ISO-3779-2009.pdf
[source-10]: https://www.ecfr.gov/current/title-49/subtitle-B/chapter-V/part-565/subpart-B/section-565.15
