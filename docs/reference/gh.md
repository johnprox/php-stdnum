# Ghana

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Ghanaian ordinary passport, historical eight-character family](#gh-passport-provenance)
- [Ghanaian organisational taxpayer identification number](#gh-organisational-tin-provenance)
- [Ghanaian postcode](#gh-postcode-provenance)

<a id="gh-passport-provenance"></a>

## Ghanaian ordinary passport, historical eight-character family

`gh.passport` · `Stdnum\GH\Passport`

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `gh.passport` accepts one uppercase ASCII letter followed by seven ASCII decimals. The compact and explicit raw forms retain leading zeros. String conversion and JSON return canonical text. Select the masked format for display. The LEXICAL_ONLY Faker fixes H and draws seven decimals.

**Field and period.**

- PRADO dates the ordinary blue GHA-AO-01001 to 1997. The partly obscured biodata example shows H and decimal positions in the passport field. The obscured suffix supplies no evidence for a complete 1997 grammar. [PRADO 01001](https://www.consilium.europa.eu/prado/en/GHA-AO-01001/index.html), [redacted biodata page](https://web.archive.org/web/20190330051524id_/https://www.consilium.europa.eu/prado/images/105528.JPG).
- PRADO dates the ordinary green GHA-AO-02001 to 30 April 2010. The fictitious SPECIMEN biodata page labels the field “Passport No / No de passeport” and shows `H0000014`, separately from type P, country GHA and issuing authority PASSPORT OFFICE. The MRZ repeats the value followed by a filler and its control. The 2009 date printed in the illustration does not date public introduction. [PRADO 02001](https://www.consilium.europa.eu/prado/en/GHA-AO-02001/index.html), [ordinary specimen](https://web.archive.org/web/20190330051531id_/https://www.consilium.europa.eu/prado/images/116174.JPG).
- The Foreign Ministry's 2018 application separates the transaction and form serial from the previous passport. Its later announcement records the rollout of chip-embedded passports from 28 April 2025. The personalization equipment supplier illustrates a demonstration document with `NX0056296` under the passport-number label. This demonstrates a later nine-position example. The supplier does not specify production allocations or a complete position rule. [Ministry application](https://mfa.gov.gh/wp-content/uploads/2018/10/passport-form.pdf), [Ministry rollout announcement, archived 8 June 2026](https://web.archive.org/web/20260608084841id_/https://mfa.gov.gh/index.php/ghanas-chip-embeded-passport-rollout-begins/), [IAI equipment supplier, data-page illustration](https://www.iai.nl/wp-content/uploads/2025/05/si-iai-ghana-passport-cs-en-v4.pdf).

- **One ASCII letter and seven digits, exact width eight.** **CORROBORATED.** Danske Bank, p. 4, names “Ghana Passport Number” and shows “X9999999 or XX999999”. Its table uses X and 9 as placeholders without a separate legend. The first pattern aligns with the letter and decimal positions of the ordinary specimen, including zeros. The second pattern is a receiving case with no independently identified ordinary edition. The envelope permits other uppercase series letters without claiming their allocation. [Danske Bank, p. 4](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

- **Construct H plus seven decimal draws.** **CORROBORATED** for lexical generation. The specimen supplies H and the independent receiving layout supplies seven decimal positions. Generated numbers may coincide with issued values.

- **Other series, controls, history and separators.** **UNSOURCED** as universal restrictions. The qualified spelling is bare and case-preserving. Matching text can identify an unrelated document or an unallocated sequence. A different historical or chip-era spelling may be refused. The type performs no checksum, prefix-allocation or travel-status test.

Passport number, application reference, Ghana Card PIN, passport class and MRZ control remain separate. No personal-population existence test was available. Offline parsing and generation establish no issuance, authenticity, assignment, nonassignment, uniqueness, holder identity, expiry or travel eligibility.

<a id="gh-organisational-tin-provenance"></a>

## Ghanaian organisational taxpayer identification number

`gh.organisational_tin` · `Stdnum\GH\OrganisationalTin`

**TIN series.** `seriesCode(): string` returns the initial C, G, Q or V
in uppercase. [Ghana's 2021 examples, §II][source-1] include C00 for
companies (including unlimited companies) and Q00 for foreign missions
or their employees. The statistical manual also illustrates V02. Read
only the series letter. No particular subseries, legal form or holder
status can be established from it.

Eleven ASCII alphanumerics beginning with the entity-capable letters C, G, Q or V.

**PARTIAL.** Under the Revenue Administration Act 2016, sections 10–12, the Ghana Revenue Authority (GRA) administers taxpayer identification. Its current organisational guidance says “The GRA would continue to generate and issue TIN to organisations, companies and, all legal persons.” Registration covers both companies registered through the Registrar General and bodies such as agencies, cooperatives, trusts and foreign missions. Tax and Company describe this organisational scope. The business registration certificate, personal Ghana Card and the older individual P-series TIN are distinct from the organisational profile. [GRA issuing guidance](https://gra.gov.gh/tin/), [Ghana jurisdiction sheet, §§ I–II][source-1]

- **Length, alphabet and entity-capable classes.** **SOURCED.** Ghana calls the GRA TIN an “11-digit alpha-numeric number” and identifies C for limited companies, G for government agencies, Q for foreign missions and V for public institutions, trusts, cooperatives and other entities. Accept eleven contiguous ASCII alphanumeric characters beginning with C, G, Q or V. ASCII lowercase is a local input convenience and compact output is uppercase. Preserve every zero. Q can also identify a mission employee. A Q-shaped input carries no evidence of the holder's legal status. [Ghana jurisdiction sheet, § II][source-1].

- **Numeric positions and controls.** The 2021 jurisdiction sheet illustrates C00, G00, Q00 and V00. The Ghana Statistical Service’s [IBES I interviewer’s manual, January 2024, item J1, printed p. 60 (PDF p. 65)](https://microdata.statsghana.gov.gh/index.php/catalog/125/download/503#page=65) illustrates V02 under “Tax Identification Number (TIN)”. Acceptance of V02 is **CORROBORATED** by this example. A universal 00 restriction would discard that documented case. Exact serial alphabets by position, cross-period subseries, check arithmetic and the range of allocated suffixes remain **UNSOURCED** for the complete organisational domain. Both unallocated alphanumeric strings and mistyped controls can pass.

  The earlier GSS *2023 IBES Field Officer’s Manual (Phase I)* (December 2023, J1, PDF p. 125) and *Identification of Establishment (Structures)* (19 December 2023, slide 14) also show V02 in indexed text. Both historical files returned HTTP 404 on 19 December 2026. The [GSS catalogue](https://microdata.statsghana.gov.gh/index.php/catalog/125/related-materials) lists the 2024 manual separately.

- **Personal transition.** **SOURCED.** Effective 1 April 2021 eligible individuals use their National Identification Authority Ghana Card PIN for tax administration. Ghana's jurisdiction sheet describes the transition through the end of 2021 and continued direct issuance for some non-residents and foreign mission employees. P-series personal TINs, including older registrations, and the hyphenated personal PIN are outside this contract. The GRA's publicly described online verification facility targets personal TINs. No query was submitted. [GRA TIN guidance](https://gra.gov.gh/tin/), [GRA verification scope](https://gra.gov.gh/online-tools/verify-tin/), [Ghana jurisdiction sheet][source-1].

Synthetic fixtures exercise all four classes and both V examples' subseries. The publications give neither a reproducible allocation algorithm nor an independently reusable fictional organisational TIN domain. String conversion and JSON return canonical text. Select the masked format for display. No ownership, registration or tax-status conclusion follows from acceptance.

**Native generation.**

Ghana organisational TIN in the jurisdiction sheet’s C00 limited-company class with the eight decimal suffix positions illustrated in GSS IBES item J1. Other classes, subseries and register allocation remain outside this generator. One draw from 0 through 99999999, zero-padded to eight digits. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="gh-postcode-provenance"></a>

## Ghanaian postcode

`gh.postcode` · `Stdnum\GH\Postcode`

`gh.postcode` covers the Ghanaian postal-routing field. GhanaPostGPS identifies AK-039 as the Kumasi Main Post Office’s postcode and the additional 5028 as its unique address within the postcode. The operator specifies a region letter and a district “letter/digit.” The UPU’s Ghana sheet specifies two characters followed by a dash and three or four digits. It uses GA-183 for box and poste restante delivery and GT-372 in a home-delivery address. [UPU Ghanaian addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ghaEn.pdf) · [GhanaPostGPS, Kumasi office example](https://nas.ghanapostgps.com/) · [GhanaPostGPS help](https://www.ghanapostgps.com/get-help/)

**Scope.** SOURCED for the UPU mailing profile. Read an ASCII letter, an ASCII letter or digit, and three or four ASCII area digits. Retain zeros, fold ASCII case and print one hyphen after the district. Canonical text omits that hyphen. A syntactically possible region/district may be unallocated. The app also reports a numeric postcode-column rendering, e.g. 200543 for GA-543. Its conversion and the full property-level GhanaPostGPS identifier are separate. A UK parcel carrier’s 2019 district list mentions three to five area digits and supplies no five-digit area example. Its text also associates the area with a five-metre square, which the operator assigns to the additional property component. Five-digit areas remain unqualified for this mailing profile. [Parcelforce Ghana routing list, p. 1](https://www9.parcelforce.com/sites/parcelforce.com/files/2025-01/GH%20Postcodes%20Jul19%20v1%20241224.pdf)

**Generation.** AK plus one zero-padded three-position area draw, 000–999, within the documented Kumasi district family. The generator uses a single inclusive uniform draw and ignores the clock. Generated text can coincide with an assigned postcode. Assignment, address matching and deliverability remain unchecked.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ghana-tin.pdf
