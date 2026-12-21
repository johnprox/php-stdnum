# Andorra

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Postal areas, delivery points and historical passport numbers](../guide/address-relationships.md)

- [Andorran número de registre tributari](#ad-nrt-provenance)
- [Andorran passport numbers: separately qualified ordinary families](#ad-passport-provenance)
- [Andorran postal code](#ad-codi-postal-provenance)

<a id="ad-nrt-provenance"></a>

## Andorran número de registre tributari

`ad.nrt` · `Stdnum\AD\Nrt`

`classCode(): string`, `body(): string` and `controlLetter(): string` return the initial letter, six digits and final letter in order. Letters are uppercase and leading zeros survive. [Andorra’s NRT description, §II][source-1] identifies these positions. Treat the body as sensitive even without the letters. It can contain a personal administrative number. The class can be unlisted or ambiguous. In particular, E applies to both nonresident individuals and entities. Reading the control letter does not verify its calculation.

A class letter, six decimal digits and a terminal letter. Accept the compact field and documented hyphenated card layouts.

**PARTIAL.** Andorra's jurisdiction submission names the “Número de Registre Tributari (NRT, Tax Register Number)”. The tax administration assigns it to taxable natural and legal persons and other entities. Resident individuals' NRT incorporates their NIA after F; for nonresidents the law specifies E. Tax, Company, Person and VAT are the maximal facets. Article 76(1)(b) of the IGI Law requires a taxpayer to request and use the NRT for this value-added tax. The identifier alone cannot establish the holder class, current registration or a liability for IGI. The official invoice FAQ lists the invoice number and series separately from the parties' NRTs. [Jurisdiction submission, §§I–III][source-1], [resident income-tax regulation, art. 3](https://portaljuridicandorra.ad/DR20231229D), [nonresident income-tax regulation, art. 3](https://www.portaljuridicandorra.ad/DR20231229B), [IGI Law 11/2012, preamble and art. 76](https://portaljuridicandorra.ad/L2012011), [IGI invoice fields](https://www.govern.ad/ca/l/4191576).

- **Field shape.** **SOURCED.** The tax department's Form 050 instructions say the NRT has “una lletra – sis números – una lletra (X-000000-X)”. The jurisdiction names the last letter a control. Canonical disclosure writes an uppercase ASCII letter, six decimal digits including initial zeros and a terminal uppercase ASCII letter. ASCII lowercase input is a library normalization. Other scripts, widths or unexpected separators can be refused. [Departament de Tributs i de Fronteres, model 050 instructions](https://www.govern.ad/documents/d/guest/guia_ihb_instruccions_form_050?download=true), [jurisdiction submission, §II][source-1].

- **Presentation and reality.** **SOURCED.** §II uses hyphens at both boundaries. §III shows single spaces around each hyphen on its fictional 2012 tax card. The government's own published NRT uses a hyphen after the class letter and a space followed by an en dash before the final letter. Accept those three complete layouts and compact text, without deleting arbitrary punctuation. The latter display is supported for copying this published typography; it sets no general interchange requirement. The public institution's published text is in the offline reality corpus. [Specimen and class table][source-1], [government's issued NRT](https://www.govern.ad/ca/l/4191579).

- **Class and range.** **SOURCED** for the documented examples. The jurisdiction describes F and E for natural persons; A and L for two domestic company forms; E for nonresident entities; and C, D, G, O, P and U for enumerated arrangements. It reports particular ranges for individuals and domestic companies. Ordinary tax receipt and registration law do not establish these as an exhaustive all-period list. **UNSOURCED** for universal rejection by prefix or body range. Future, historical or currently unallocated combinations may pass. [Jurisdiction submission, §II][source-1], [tax form 050](https://www.govern.ad/documents/d/guest/guia_ihb_instruccions_form_050?download=true).

- **Terminal arithmetic.** **UNSOURCED** for an all-class, all-period checksum equation, terminal-letter exclusions or a reserved test series. The jurisdiction, tax form and resident/nonresident regulations identify the position or register mark but supply no general rejection equation. An incorrect control letter or unissued body can pass. No rules from Spain's NIF or the embedded individual NIA are imported.

Fixtures cover the historical sample card, significant zeros, letter positions, documented typography, body boundaries and malformed controls. No private individual or registration service was queried. The government example does not establish personal-identifier coverage or eligibility across all historical issue periods. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

A-class Andorran public limited company, six-digit body in 700000–799999 and an opaque uppercase control letter. Draw 700000–799999, then draw a letter offset 0–25. The library chooses every letter A–Z without certifying its relation to the body. Ordinary NIA or other NRT classes are outside generation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ad-passport-provenance"></a>

## Andorran passport numbers: separately qualified ordinary families

`ad.passport` · `Stdnum\AD\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY** ordinary-passport
representation: `[0-9]{7,8}|O[0-9]{7}|PP[0-9]{7}`. Historical seven/eight
decimal positions, the uppercase letter **O** followed by seven digits, and
**PP** followed by seven digits are independently **SOURCED**. The letter O
is not the digit zero. Supplied zeros remain significant; the API does not
trim, remove separators, change case, transliterate, pad or repair OCR.

The contract does not infer a physical generation, issue date or passport
class from a matching string. Complete 2005/2007 generation mapping and
archival/class/allocation coverage remain unqualified. The 2013 nine-digit
stamping text has a specific representation-identity gap described below;
it is not dismissed because its instrument was subsequently amended.
No national checksum is established or copied from an MRZ control.

The independently qualified **LEXICAL_ONLY** Faker uses fixed `PP` and seven
ordered decimal draws. Seed 42 gives `PP6486152`. This constructs the current
ordinary lexical family and makes no allocation or assignment claim.

No holder records, personal
existence oracle, document-status request or passport submission was used.

1. **Historical seven/eight-digit passport representation — SOURCED.** The
   Government's [Decree of 9 March 2016](https://www.portaljuridicandorra.ad/R20160309B)
   amends the ordinary-passport regulation. Its preamble expressly names
   the identifier: “la numeració del passaport passa de set a vuit dígits”.
   Article 5(6) describes a seven-digit, zero-padded personal-number-based
   passport marking, and eight digits for renewed or duplicate passports,
   with two variable final digits and zero padding to the prescribed width.
   This was the passport numbering of that period, before the subsequent
   separation of document number from retained personal identity number.
   It is not a rule imported from a separate modern NIA identifier.

The issuer's independent [9 March 2016 announcement](https://www.govern.ad/ca/w/es-modifica-la-numeracio-del-passaport-per-facilitar-als-ciutadans-el-pas-pels-controls-fronterers-1)
   likewise expressly calls these seven/eight-digit passport numbers and
   distinguishes initial numbers from renewal/duplicate numbers. The
   [official situation record](https://www.portaljuridicandorra.ad/R20160309B_F)
   records BOPA publication on 16 March and commencement on **17 March 2016**.
   The contract accepts both widths without requiring an issue date or
   inventing the complete personal-number allocation. It does not impose
   a fixed zero prefix, nonzero minimum or renewal counter policy.

2. **2017 ordinary O-seven family — SOURCED.** The
   [Decree of 11 January 2017](https://www.portaljuridicandorra.ad/R20170111A),
   article 5(7), describes “la lletra ‘O’ majúscula seguida de set dígits
   que correspon al número de passaport”. The preamble and visual-page
   specification separately name the retained personal identification
   number and the NIA, preventing those identifiers from being substituted
   for the passport number. The source spells an uppercase letter O;
   zero is not silently substituted. A numeric eight-digit input can still
   qualify independently under the historical numeric family.

The decree's initially printed 23 January commencement was postponed.
   The issuer's [23 January 2017 announcement](https://www.govern.ad/ca/w/el-nou-passaport-andorra-entrara-en-vigor-el-6-de-febrer-1)
   states that the new documents begin to be issued on **6 February 2017**,
   and independently repeats O followed by seven figures. It says older
   documents retain their individual validity; no present validity claim
   follows from accepting their representation.

3. **2022/2023 ordinary PP-seven family — SOURCED.** The issuer's
   [16 December 2022 announcement](https://www.govern.ad/ca/w/els-nous-passaports-andorrans-incorporen-nous-elements-de-seguretat-1)
   reports that the redesigned system was implemented that week and
   distinguishes ordinary **PP** from diplomatic **PD**, with seven figures
   following. No exact day within that week is inferred. The authoritative
   [Decree 28/2023, 18 January 2023, BOPA 10 of 25 January 2023](https://bopadocuments.blob.core.windows.net/bopa-documents/035010/pdf/GR20230119_12_07_20.pdf),
   article 5(8), expressly states “les lletres ‘PP’ seguides de set dígits,
   que correspon al número de passaport”. The PDF was acquired and its
   actual text read: **734,006 bytes**, SHA-256
   `4c7ada6878cef0509ac285bc0a7f0ed0887ee216c058e9990a43ef2726aa5e8a`.
   Publication is the act's commencement; it is not relabeled as the actual
   December 2022 introduction date. Diplomatic PD, document-type fields,
   the separate personal number and NIA are outside this ordinary scope.

4. **PRADO generation identity, and nine-digit stamping gap — UNSOURCED
   residual (`ad-passport-allocation-history`).** The ordinary records
   [AND-AO-02001](https://www.consilium.europa.eu/prado/en/AND-AO-02001/index.html),
   [AND-AO-01001](https://www.consilium.europa.eu/prado/en/AND-AO-01001/index.html)
   and [AND-AO-03001](https://www.consilium.europa.eu/prado/en/AND-AO-03001/index.html)
   separately identify first issues on 6 July 2005, 8 February 2007 and
   1 January 2017. Their obtained descriptive text does not prescribe the
   passport-number grammar. The 2017 catalogue date does not override the
   issuer's explicit 6 February implementation date. Those PRADO document
   identifiers and version digits are not national passport numbers.

The original [11 December 2013 decree](https://www.portaljuridicandorra.ad/DR20131211A),
   effective 1 February 2014, article 5(6), describes a **nine-digit stamp**
   derived from the personal identification number with leading zeros.
   The [original BOPA PDF, page 5866](https://bopadocuments.blob.core.windows.net/bopa-documents/025060/pdf/8387E.pdf)
   independently prints nine, so this is not corrected as an extraction or
   portal typo. Article 5 separately describes the booklet serial and a
   personal-number field. The 2016 act and issuer announcement explicitly
   describe the preceding passport number as seven digits. The precise
   relationship between the nine-digit stamp and the actual passport-number
   field is not established. The API therefore does not accept arbitrary
   nine-digit numeric inputs as an independently qualified national number.
   This specific identity gap is separate from repeal or unknown PRADO
   generation mapping. Such a valid historical representation could be
   refused; resolution requires the actual field specification or an
   independently identified official historical specimen and its context.

The bounded search covered the 2013, 2016, 2017 and 2023 ordinary rules,
   issuer announcements and all three requested PRADO ordinary generations.
   Complete archival allocations and exceptional classes remain open;
   the search does not claim no additional official rule exists. The
   parser accepts **130,000,000** lexical strings across the four disjoint
   families, including zero and unallocated values. It does not enforce
   personal-number ranges, renewal-counter assignment or book inventory.
   That is explicit false-positive exposure, alongside the documented
   historical/exceptional false-negative risk.

PP and seven decimal positions are directly supported by the ordinary
   rule independently of this validator. Their lexical construction domain
   has 10,000,000 strings; this is not a claim of PRNG reachability or actual
   allocation. Explicit seeds use local state, null seed retains the shared
   single global seed draw, and the optional clock is ignored.

6. **Privacy and unresolved reality coverage.** String conversion and JSON return canonical text. Select the masked format for display. National numbers and TD3/MRZ remain separate.
   No personal existence oracle or issued-population reality test is
   available in this work; that missing reality test remains an open risk
   for every rejecting rule. No zero-false-negative claim follows from a
   statute or a specimen. Authenticity, issuance, assignment/nonassignment,
   uniqueness, holder identity, status, expiry and travel eligibility are
   never established. Complete historical, allocation and class coverage remains open.

<a id="ad-codi-postal-provenance"></a>

## Andorran postal code

`ad.codi_postal` · `Stdnum\AD\CodiPostal`

`ad.codi_postal` identifies the national postal-routing field. The UPU’s Andorra “Postcode” explicitly says “AD is a part of the postcode”. Correos specifies the five-position ADXXX field and shows AD500. Its launch notice dates the system to July 2004 and explains the parish ordering. The UPU gives AD501 for both a French and a Spanish postal-office address as well as AD700 for Escaldes-Engordany. [UPU Andorra](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/andEn.pdf) · [Correos, pre-advice field 36](https://epostal.correos.es/OV2PREENVWEB/plantillas/GuiadeAyuda.pdf) · [Correos, introduction of the Codi Postal](https://www.correos.es/es/es/particulares/filatelia/productos-filatelicos/sellos/andorra/2004/codi-postal) · [UPU, Union Postale 2/2005](https://www.upu.int/UPU/media/upu/publications/Union%20Postale/2005/union_postale_2005-2_en-fr.pdf)

**SOURCED** for the following structural domain. AD followed immediately by three ASCII digits. ASCII lowercase prefix normalizes to uppercase. Canonical text preserves every position. Both designated operators use this national field. Restricting the parser to multiples of 100 would reject the documented AD501. The three-digit suffix is structural and parish or special-office assignment is unchecked.

**Generation.** Draw an integer from 1 through 7 and emit AD, that digit and 00 for the seven main parish values. The parser also accepts documented office presentations such as AD501. One inclusive seeded draw is independent of the clock. A generated value can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/andorra-tin.pdf
