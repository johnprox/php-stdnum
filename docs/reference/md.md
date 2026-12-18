# Moldova

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Moldovan citizen passport numbers and the 2026 document-type change](#md-passport-provenance)
- [Moldovan postal code](#md-cod-postal-provenance)
- [Moldovan state identification number of a legal unit](#md-idno-provenance)

<a id="md-passport-provenance"></a>

## Moldovan citizen passport numbers and the 2026 document-type change

`md.passport` · `Stdnum\MD\Passport`

This profile covers **FORMAT_ONLY** citizen-passport envelope:
two uppercase ASCII letters followed by seven ASCII decimal digits. Significant
zeros are preserved. The 2018/2023 representations and the issuer's January and
October 2026 illustrations support this envelope; exhaustive allocation,
complete history and all exceptional document classes remain **PARTIAL**.

The independently qualified **LEXICAL_ONLY** Faker fixes the illustrated `BP`
serial and appends seven decimal draws. This is a lexical construction only:
values can coincide with issued numbers. No assignment, nonassignment, reserved
range, uniqueness, fictional holder or usable travel document is promised.

The following sources were reviewed on 13 November 2026. Only public official
material and fictional illustrations were inspected; no personal passport
lookup, holder dataset or government form submission was performed.

1. **Identifier identity, positions and width — SOURCED, with an acquisition
   limitation.** [Government Decision 133/2023, enacted amendment to HG 522/2019](https://www.legis.md/cautare/downloadpdf/135972)
   adds annex 9.1 for the “paşaportului cetățeanului Republicii Moldova” introduced
   in 2023. The national serial/number row says “formate din 2 litere și 7 cifre”.
   The same annex lists the document type, issuing state, national serial/number
   and personal identification number as separate fields. Its official indexed
   text was readable; direct PDF and consolidated-text acquisition returned 403.
   That transport gap remains open and is not represented as an acquired original
   file. The official [PRADO MDA-AO-05001](https://www.consilium.europa.eu/prado/en/MDA-AO-05001/index.html)
   separately identifies an ordinary Moldovan passport first issued 5 February 2018,
   and states the biodata-page numbering “Composition: AANNNNNNN”. This directly
   corroborates both positions and nine-character width for that generation.

2. **Uppercase ASCII letter envelope — CORROBORATED
   (`md-passport-letter-alphabet`).** PRADO's alphabetic notation and the
   issuer's actual illustrations use uppercase Latin serial letters. Neither
   source supplies an exhaustive allocated-series alphabet/list. The lexical
   envelope therefore admits all `A`–`Z`, including `I`, `O`, `Q` and `Z`, without
   asserting that every pair is allocated. No Cyrillic/Greek lookalike,
   lowercase, accented letter, fullwidth decimal, whitespace or separator is
   normalized. This is the explicit structural representation accepted by this
   API, not an exhaustive statement of every historically issued serial.

3. **2023 and current 2026 model applicability — issuer illustrations SOURCED;
   exhaustive numbering continuity unqualified.** The current
   [ASP citizen-passport service](https://www.asp.gov.md/ro/servicii/persoane-fizice/acte-identitate/pasaport/155)
   distinguishes models first circulated 30 March 2023, 1 January 2026 and 15 October 2026.
   The actual [March 2023 image](https://www.asp.gov.md/sites/default/files/documents/modele/pa/pa-30-03-2023.png)
   shows fictional number `AP0000000` with type `PA`;
   the [January 2026 image](https://www.asp.gov.md/sites/default/files/documents/modele/pa/pp-01.01.2026.png)
   retains `AP0000000` while type becomes `PP`;
   the [October 2026 image](https://www.asp.gov.md/sites/default/files/documents/modele/pa/pp-15.10.2026.png)
   shows `BP0000000` and type `PP`. These actual downloaded images were visually
   read, including the separate IDNP and generic holder/date placeholders. They
   witness model compatibility and significant zeros, not exhaustive series rules.
   ASP's [September 2025 announcement](https://www.asp.gov.md/ro/media/2025-09-10)
   explains the ICAO type-code change from 1 January 2026 and preservation of earlier
   documents until their stated expiry. Its [September 2026 announcement](https://www.asp.gov.md/ro/media/2026-09-25)
   separately dates the new model's circulation to 15 October 2026. `PA`/`PP` are
   document types, never compulsory serial prefixes. The validator neither fixes
   nor excludes those pairs when they occur as lexical serial text.

4. **Allocation, complete history and checksum — UNSOURCED
   (`md-passport-allocation-history`).** No exhaustive current or historic
   series-allocation table or separate national checksum was qualified in this
   bounded review. The accepted envelope contains 6,760,000,000 strings; broad
   acceptance has false-positive exposure against unknown allocations. Every
   trailing decimal is independent; all-zero numeric portions are retained as
   illustrated. The implementation does not claim complete pre-2018 history or
   diplomatic, service, emergency, foreigner/refugee/stateless travel-document
   scope. Other document classes can share lexical shapes, so matching text
   cannot identify its document class. A repealed formation rule continues to
   describe numbers issued under it; no issue-date restriction is invented.

6. **Privacy and reality limits.** String conversion and JSON return canonical text. Select the masked format for display. There is no national checksum
   or holder semantic extraction. TD3 is separate; its MRZ control digit is not
   appended to a national number. IDNP is a personal register identifier, not a
   passport number. Public specimens are limited reality evidence, not an issued
   census: no personal existence oracle was used and zero false negatives is
   not claimed. A lexical match proves no issuance, authenticity, assignment,
   ownership, current status, expiry or travel eligibility. Complete allocations,
   original enacted-byte acquisition, history/classes and current-generation
   exhaustiveness remain open;

7. **Pinned comparison.** The actual stdnum-js 1.16.0 `src/md/passport.ts`,
   SHA-256 `4ea96870091180005a95d52c1294844671275e2331bc9c905b106383aeb7f7a6`,
   accepts one/two letters followed by six/seven digits after Unicode and
   separator cleanup. Its cited holder-list source was not consulted. The
   broader historical families are not issuing-government proof. Mapping is
   PARTIAL in family scope, exact input and sensitive-output behavior.

<a id="md-cod-postal-provenance"></a>

## Moldovan postal code

`md.cod_postal` · `Stdnum\MD\CodPostal`

`md.cod_postal` represents the cod poștal. Moldova’s government quality standard, annex 1 §5, names the field and says “Codul poştal este compus din două elemente” and “codul numeric intern, alcătuit din 4 cifre”. It identifies MD as the first element. The first two digits identify a postal centre and the last two identify a delivery office. Section 5 gives Mingir MD-3436 and Bălți MD-3121. The UPU describes four digits preceded by MD- and prints MD-2012 for Chișinău. The national prefix, four ASCII digit positions and address-label hyphen are **SOURCED**. [Government Decision 1226/2016, annex 1 §§4–5, operator copy](https://static-api.posta.md/api/v1/storage/18/02/2022/HG_1226_din_09.11_standarde_de_calitate_ro.pdf) · [UPU Moldova](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mdaEn.pdf)

Poșta Moldovei’s e-commerce API demonstrates both representations. The order’s sender and recipient zip codes carry MD-2012. Its office result for OP Chisinau 12 also gives bare 2012 in the zip_code field. The PHP parser accepts this domestic numeric input, the full printed code and the package’s compact MD2012. ASCII lowercase normalizes to uppercase. The complete national value retains MD, and separated output supplies its hyphen. No service-area, territorial delivery or active-office lookup runs offline. [Poșta Moldovei API, shipping and office nomenclatures](https://ecommerce-api-documentation.posta.md/)

**Generation.** One uniform draw from 2000–2099, prefixed with MD. Section 4 documents the 20 series across quality zones 1 and 2. Synthetic results may coincide with assigned codes.

<a id="md-idno-provenance"></a>

## Moldovan state identification number of a legal unit

`md.idno` · `Stdnum\MD\Idno`

**Encoded fields.** `allocationYearDigits(): string` preserves the three-digit suffix, `registrationOfficeCode(): string` the following three digits and `sequenceNumber(): string` the five-digit order within that office and year. `checkDigit(): string` returns the terminal K digit as supplied. The parser does not verify its arithmetic. The [State Tax Service, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/moldova-tin.pdf) describes the year as when “the identification number was granted”. No millennium, incorporation date or office name is supplied. The separate IDNP has its own structure.

Thirteen contiguous digits beginning with the legal-unit register index 1.

**PARTIAL.** Moldova's tax administration distinguishes the legal unit's IDNO assigned on its first entry in the State Register of Legal Units (RSUD) from the personal IDNP assigned in the population register. ASP lists Government Decision 955/2022 as the current register concept. A registered legal unit uses its IDNO as its fiscal code. Other fiscal codes, a VAT registration field and a registering document number have separate meanings. [ASP legislation directory](https://www.asp.gov.md/ro/agentia/legislatie/acte-normative), [Moldova jurisdiction TIN sheet, §§I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/moldova-tin.pdf).

- **Identity, width, positions.** **SOURCED.** The jurisdiction sheet identifies “IDNO (Identification Number of Organization)” and prescribes “IDNO: 1XXXYYYZZZZZK”. The leading 1 identifies the legal-unit compartment. Three digits give the last three digits of the allocation year, three designate the registering office, five give the annual sequence for that office, and one is a check digit. Accept 13 contiguous ASCII digits beginning with 1 and retain every zero. The historical register concept illustrates the same field with the expressly labelled example 1012001123456 (Fig. 5). Accepting other first digits would admit the wrong register. Undocumented interchange spellings can fail. [Jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/moldova-tin.pdf), [historical register concept, Fig. 5](https://www.legis.md/cautare/downloadpdf/119470).

- **Check equation.** **UNSOURCED** for a universally rejecting equation (`md-idno-control`). The historical concept, tax sheet and government consultation text identify the check position. None supplies its weights, initial value and reduction across issuance periods. Retain any terminal decimal digit. A mistyped control can pass. Weights inferred from an IDNP example or an external validator could exclude issued IDs. [Historical concept](https://www.legis.md/cautare/downloadpdf/119470), [government consultation draft, §26](https://particip.gov.md/index.php/ru/download_attachment/16435).

- **Year, office and sequence.** **UNSOURCED** for complete dated allocations (`md-idno-allocation`). Do not interpret these fields as a birth date, infer a century, reject zero office/sequence codes, or infer a taxpayer's VAT registration. A plausible unallocated or out-of-period IDNO can pass. The earlier Cabinet Decision 272/2002 is the basis cited by the jurisdiction sheet for historical numbers. ASP links the successor Decision 955/2022. The acquired consultation draft corroborates the field layout but has no enacted authority. Direct download of the final text was unavailable. [Successor instrument indexed by ASP](https://www.legis.md/cautare/getResults?doc_id=135259&lang=ro), [draft concept, §26](https://particip.gov.md/index.php/ru/download_attachment/16435).

The official specimen and synthetic perturbations establish these lexical boundaries. Neither proves the allocation of a given number. The complete K equation and any earlier exceptional issuance require an authority specification and safe specimens. The public figure is an illustration without a reserved forward generation domain. No holder query was performed. String conversion and JSON return canonical text. Select the masked format for display. Both pinned `md.idno` modules disagreed with 13 of the 45 independent fixtures, including the legal concept’s labelled example. Its rejection is evidence of a difference on an illustration, without proving an issued checksum exception.

**Native generation.**

Historical legal-unit IDNO with index 1, year fragment 012, registering office 001, five sequence digits and one opaque K digit. After 1012001, draw 0–99999 padded to five places, then 0–9. The library selects the five annual sequence positions and K. The illustration designates neither a particular allocation range nor its control equation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)
