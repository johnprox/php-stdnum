# Azerbaijan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Azerbaijani passport numbers: ordinary biometric C8 representation](#az-passport-provenance)
- [Azerbaijani personal identification number](#az-fin-provenance)
- [Azerbaijani postal index](#az-postcode-provenance)
- [Azerbaijani taxpayer identification number](#az-voen-provenance)

<a id="az-passport-provenance"></a>

## Azerbaijani passport numbers: ordinary biometric C8 representation

`az.passport` · `Stdnum\AZ\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**:
`az.passport` / `Stdnum\AZ\Passport` accepts exactly `C[0-9]{8}`. Literal
uppercase ASCII C followed by eight ASCII decimals is **SOURCED** for the
ordinary biometric passport, including the later model described below.
Significant zeros remain intact. No trimming, separator removal, padding, case
conversion, Unicode folding or OCR repair occurs. Historical pre-biometric
numbering and complete allocation remain unqualified.

The independent **LEXICAL_ONLY** Faker constructs fixed C with eight ordered
decimal draws, independently justified by that ordinary rule. Seed 42 is
`C64861526`. No serial minimum, prefix expansion or national checksum is invented.

**Sources, identifier identity and generation limits.**

Inspected 17 November 2026. No holder dataset, existence query, document-status
request, passport submission or issuer contact was used.

1. **Ordinary biometric number — SOURCED prefix, width and positions.**
   [President Decree 687 of 17 July 2012](https://frameworks.e-qanun.az/24/c_f_24012.html),
   Annex I paragraph 10.3, gives ordinary passport type PC separately from
   service PS and diplomatic PD. Paragraph 10.5 labels the exact field
   “Pasportun nömrəsi / Passport No” and states
   “Pasportun nömrəsi tipinin şərti işarəsinin ikinci hərfindən və səkkiz ərəb rəqəmindən ibarətdir”.
   Thus ordinary booklet number is the second type letter C plus eight Arabic
   decimal digits. PC is a separate document-type field, not a two-letter
   number prefix. Paragraph 10.10 separately labels Personal No and 10.18
   describes the two MRZ lines. No personal-number or MRZ check-digit rule is
   substituted for the national passport number.

The act is an issuer specification of ordinary, service and diplomatic
   passports, with the classes differentiated explicitly. Its printed
   commencement is **1 June 2013**. Actual biometric introduction is dated
   **1 September 2013** independently by the issuer's
   [Canberra Embassy guidance](https://canberra.mfa.gov.az/az/category/umumvetendas-pasportunun-resmilesdirilmesi/umumvetendas-pasportunun-resmilesdirilmesi)
   and [PRADO AZE-AO-02002](https://www.consilium.europa.eu/prado/en/AZE-AO-02002/index.html).
   PRADO also identifies the described page as the 2016 model with a changed
   UV overprint relative to 2013. Neither the catalogue's version code nor
   those overprint codes are national passport-number prefixes.

 Direct PRADO page acquisition returned 403; its descriptive web text was
   read. The original issuer images inspected here are blank, unpersonalized
   forms rather than issued number examples; no unseen specimen is claimed.

2. **2023 amendment and current 2024 model — SOURCED continuity, independent
   model context.** [President Decree 2178 of 9 June 2023](https://president.az/az/articles/view/60201)
   changes Annex I paragraphs 9 and 10.17-1, Annex II paragraph 8 and the
   specimen annex. It adds variable laser imagery and corresponding data-page
   safeguards. It does not change number paragraphs 10.3 or 10.5. Its paragraph
   2 starts the redesigned books after existing biometric blank stock is used.
   This is an express legal continuity bridge for the number rule, rather than
   an assumption that all physical generations share numbering.

The [complete official amendment PDF](https://static.president.az/upload/Files/2023/06/09/3d856736d1232ec89f897b50605d2e31_3446716.pdf)
   was acquired: **1,116,613 bytes**, SHA-256
   `b61c43e3e65389121ea87e64e8642f3a57155f050f0211d2b46fe4dab72157d1`.
   Its operative pages and rendered ordinary data-page illustration were
   inspected. The illustration contains field labels without a personalized
   number; it supplies no numeric allocation rule. Independently,
   [PRADO AZE-AO-03001](https://www.consilium.europa.eu/prado/en/AZE-AO-03001/index.html)
   dates the ordinary redesigned model to **1 July 2024**. That physical
   first-issue date is distinct from the amendment's date and stock transition.

3. **1998 historical generation — researched separately, BLOCKED grammar.**
   [PRADO AZE-AO-01001](https://www.consilium.europa.eu/prado/en/AZE-AO-01001/index.html)
   identifies the ordinary 34-page travel booklet first issued **1 January
   1998**. The obtained descriptive text establishes the model but gives no
   complete national-number composition. The bounded search also covered the
   issuer's Passport Law, consular descriptions and the older passport-system
   context. It did not obtain an applicable exhaustive historical letter/width
   rule. This is a bounded acquisition/qualification gap, not a claim that no
   primary publication exists. An alleged P or other historical prefix is
   not imported from a library or holder photograph. Repeal/expiry never
   changes a historical number, and no older non-C number is labelled globally
   malformed by this generation-limited contract.

**Per-rule grades, vectors, Faker and limitations.**

Literal ordinary C, eight following decimals and total width nine are **SOURCED**
to the same-identifier field in Decree 687. Model identity/dates are independently
corroborated by PRADO; its context is not presented as a second issuer numbering
algorithm. The 2023 continuity bridge is another primary act. Complete serial
allocations, exceptional classes, current inventory and pre-biometric history
remain an **UNSOURCED** residual (`az-passport-allocation-history`). No library
oracle or derivative implementation supplies these rules.

The parser accepts all **100,000,000** C-eight lexical strings, including all-zero
and unallocated numbers. The competent source gives no further rejecting serial
range or national check algorithm in the inspected material; those limits are
not invented. Matching values can therefore be unissuable. Conversely, valid
historical or exceptional representations outside C8 can be refused. S8 and D8
are separate service/diplomatic classes, explicitly excluded from this ordinary
scope. A national number is not an MRZ; its following ICAO control belongs to TD3.

The Faker's fixed C and eight-decimal construction is independently supported
by the source rule. Its 100,000,000 lexical possibilities do not assert allocated
prefixes/serials, nonassignment, uniqueness or finite-seed reachability. It uses
eight local Mulberry32 draws, independently calculated in integer arithmetic.
Explicit seeds preserve global MT state, null seed retains the established
single global seed draw and the optional clock is ignored.

No public personal existence oracle or issued-population reality test was used;
that missing reality test remains an explicit open risk for every rejecting
rule. Source text and blank forms establish no zero-false-negative guarantee.
Parsing/generation proves no issuance, authenticity, assignment/nonassignment,
uniqueness, identity, status, expiry or travel eligibility. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

<a id="az-fin-provenance"></a>

## Azerbaijani personal identification number

`az.fin` · `Stdnum\AZ\Fin`

Seven uppercase English letters or decimal digits, excluding I and O.

**Generation.** Generate seven independent characters in left-to-right order from 0123456789ABCDEFGHJKLMNPQRSTUVWXYZ under the Economy Ministry FİN instructions. An initial zero is significant. The detached eighth card character stays outside the field.

**PARTIAL.** The Ministry of Justice assigns the Fərdi İdentifikasiya Nömrəsi (FİN) when a person first enters the State Register of Population. Cabinet Resolution 92, §§2–3, describes an immutable “təkrarolunmaz, dəyişilməz” code assigned automatically. The register covers citizens and specified non-citizens. The Ministry lists the identification document's number separately. The Person facet describes the population-register identity. VÖEN, passport numbers and the series and number of an identity card have their own issuing fields. [Cabinet Resolution 92 of 19 May 2005](https://frameworks.e-qanun.az/9/f_9898.html) · [Ministry of Justice, State Register of Population](https://justice.gov.az/en/activities/23)

- **Width and alphabet.** **SOURCED** for the citizen identity-card FİN. The Ministry of Economy's certificate-of-origin instructions say “FİN kod 7 simvoldan” and identify English letters other than I and O, and digits. State Tax Service figure 8 independently shows the same instructions. The examples use uppercase. Accept seven uppercase ASCII letters or digits with I and O excluded. Retain every character, including initial zero. [Economy Ministry guide, PDF p. 4](https://e.economy.gov.az/senedler/telim/menshe.pdf) · [State Tax Service, figure 8](https://www.taxes.gov.az/uploads/2021/telimat/iTelimati.pdf).

- **Printed field.** **SOURCED.** On the older card the first seven of the last eight printed characters encode FİN. The last printed character is outside the code. The Justice Ministry's assignment survives changes of document. Supply only the bare field. An appended document character, separators, lowercasing or attempted OCR repair can change the input's meaning. [Economy Ministry guide](https://e.economy.gov.az/senedler/telim/menshe.pdf) · [Resolution 92, §§2–4](https://frameworks.e-qanun.az/9/f_9898.html).

- **Allocation.** **UNSOURCED** for a mandatory initial class, category mixture, checksum, reserved test pool or complete history across resident permits. Resolution 92 names specialised assignment software. The reviewed ministry guides describe the printed alphabet. A syntactically admissible sequence can be mistyped or unassigned. Earlier presentations and non-citizen document generations outside this profile remain an open false-negative risk. [Ministry of Justice](https://justice.gov.az/en/activities/23) · [State Tax Service](https://www.taxes.gov.az/uploads/2021/telimat/iTelimati.pdf).

The official instructional card supports the field boundary. No person-register or taxpayer-record lookup was performed. The fixtures use synthetic values. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate seven independent characters in left-to-right order from 0123456789ABCDEFGHJKLMNPQRSTUVWXYZ under the Economy Ministry FİN instructions. An initial zero is significant. The detached eighth card character stays outside the field. 7 draws, each 0–33, indexing the stated alphabet. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="az-postcode-provenance"></a>

## Azerbaijani postal index

`az.postcode` · `Stdnum\AZ\Postcode`

`az.postcode` represents the poçt indeksi. The UPU defines “Postcode” as “ISO country code and 4 digits” and prints AZ1010 in Baku and AZ6715 in Nakhchivan. The Ministry of Digital Development and Transport names AZ0100 as the index of the Absheron branch. Four ASCII digits including initial zeroes and the AZ letters are **SOURCED**. [UPU](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/azeEn.pdf) · [Ministry, Absheron branch](https://mincom.gov.az/en/media-en/news/renovated-absheron-branch-of-azerpost-opened1592)

The government Transport Council prints both AZ1000 in the poçt indeksi field and AZ 1000 in its return address. The government directory prints AZ-1000. One optional ASCII space or hyphen at that boundary is **SOURCED**. Both letter cases normalize to uppercase. Compact and label output follow the UPU’s joined form. The API accepts no bare numerical component. [Transport Council, contact information](https://transit.gov.az/az/elaqe/elaqe-melumati) · [Government directory, Accounts Chamber](https://www.gov.az/az/orgs/domain/ach.gov.az)

**Generation.** One uniform draw from 1000–1099 supplies the numeric field under the Baku 10 series. Offices and geographic allocation remain unchecked. Synthetic and assigned codes can coincide.

<a id="az-voen-provenance"></a>

## Azerbaijani taxpayer identification number

`az.voen` · `Stdnum\AZ\Voen`

**Encoded fields.** On ten digits, `territoryCode(): ?string` returns the two administrative digits, `serialNumber(): ?string` the next six, `checkDigit(): ?string` the ninth digit and `holderTypeCode(): ?string` the last digit. The Tax Service describes an algorithmic control but the parser does not verify its calculation. The [jurisdiction submission, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/azerbaijan-tin.pdf) specifies “1 for legal persons and number 2 for natural persons”. These are codes at registration. All four methods return `null` on the nine-digit historical layout, even when it ends in 1 or 2. That layout has different field definitions under resolution 222.

**PARTIAL.** The State Tax Service under the Ministry of Economy assigns the *vergi ödəyicisinin eyniləşdirmə nömrəsi* (VÖEN) to tax registrations of natural and legal persons. Article 34.6 of the Tax Code concerns this national taxpayer number. The jurisdiction describes the separate seven-character personal identification number as a substitute for certain CRS reporting where a TIN has not been issued. This contract covers the assigned tax registration. [Azerbaijan jurisdiction submission, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/azerbaijan-tin.pdf), [State Tax Service, municipal guidance §1.3.6](https://www.taxes.gov.az/az/post/370)

- **Historical VÖEN.** **SOURCED** for the historical nine-digit edition. Cabinet resolution 222 of 21 December 2000, annex §3.4, states “VÖEN doqquz rəqəmdən ibarət olmaqla” and describes tax-office and sequential registration information; the register issued a certificate showing the VÖEN. The Tax Service reproduction includes changes through 2004 and a note ending the earlier carryover provision in 2005. The older width applies to historical records. Accept nine decimal digits without interpreting their final place as a modern taxpayer category. A truncated modern number can therefore pass as the earlier shape. [Cabinet resolution 222 and dated amendments](https://www.taxes.gov.az/az/post/637).

- **Modern VÖEN.** **SOURCED.** The jurisdiction states “TIN is a ten-digit code”. The fields comprise two territorial places, six serial places, an algorithmic ninth digit and a final taxpayer-class digit, 1 for legal persons or 2 for natural persons. The State Tax Service confirms the positions and use of a special algorithm. Preserve all ten digits including initial zeros. Its reporting form demonstrates a separated ten-box field, transcribed into one numeric string. A municipal assessment identifier can append another seven digits separated by a hyphen; those digits describe a separate assessment field. [Jurisdiction submission, §II and examples](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/azerbaijan-tin.pdf), [municipal guidance §§1.3.6–1.3.7](https://www.taxes.gov.az/az/post/370), [State Tax Service DTA5 form instructions, §5.3](https://taxes.gov.az/uploads/2017/beynelxalq/DTA5_qayda_en.pdf).

- **Control, series and conversion.** **UNSOURCED** for the modern ninth-place equation, exhaustive office/range exclusions, detailed nine-place arithmetic, pre-2001 identifiers, grandfathering and individual conversion dates. The older and modern specifications describe different layouts. Neither supplies arithmetic permitting checked generation across these branches. Local checks accept unallocated, inactive, or mistyped serials and never convert one edition into another. [Historical §3.4](https://www.taxes.gov.az/az/post/637), [modern municipal guidance §1.3.6](https://www.taxes.gov.az/az/post/370).

The tax authority's modern class examples and sample form provide reality evidence for both terminal values. Historical evidence is the named nine-digit issuing rule. No historical issued population or personal-record existence test was available. Public fixtures are synthetic and cover both widths, leading zeros, every terminal class and the separate municipal suffix. String conversion and JSON return canonical text. Select the masked format for display.

**Native test-data construction.** One draw 1–999999999, padded to nine decimals for the resolution 222 historical VÖEN. The chosen positive interval samples the historical width without assigning a width or a value to a tax-office field.
