# Malta

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Maltese ordinary passport number](#mt-passport-provenance)
- [Maltese postcode](#mt-postcode-provenance)
- [Identity card number (ID)](#mt-identity-card-provenance)
- [Maltese VAT](#mt-vat-provenance)

<a id="mt-passport-provenance"></a>

## Maltese ordinary passport number

`mt.passport` · `Stdnum\MT\Passport`

**PARTIAL / FORMAT_ONLY.** `mt.passport` accepts seven contiguous ASCII digits for the historical 2008 ordinary book. Leading zeros are significant. Its native LEXICAL_ONLY Faker draws seven independent digits.

**Source identity and rule.**

Identità distinguishes the citizen’s passport number from the identity card and issues a new number on renewal. PRADO names MLT-AO-04001 “PASSAPORT”, class “O - ordinary document”, first issued on 29 September 2008. ID06’s reference guide identifies that model and reproduces its biodata page. The 2010-dated specimen’s printed passport-number field has seven digits. The separate personal number and the MRZ check character are outside that field. Microsoft independently specifies the field “Malta passport number” as “seven digits without spaces and delimiters”. This combination **CORROBORATES** the seven decimal positions for the illustrated ordinary edition. The detector alone cannot date an issue. [Identità FAQ](https://identita.gov.mt/frequently-asked-questions/passport/) · [PRADO 04001](https://www.consilium.europa.eu/prado/en/MLT-AO-04001/index.html) · [ID06 v10.2, p. 25](https://www.id06.se/wp-content/uploads/2022/06/Referenslista-av-Pass-och-Nationella-ID-som-kan-skannas-for-ID06-2.0-kort-ver.10.2.pdf#page=25) · [Microsoft Purview](https://learn.microsoft.com/en-us/purview/sit-defn-malta-passport-number)

Malta’s OECD TIN sheet depicts a 2000 passport with a distinct six-digit passport field and highlights a different identifier. ID06 also depicts a later lettered field on MLT-AO-05001, the ordinary version first issued in November 2019. Neither witness defines which positions vary in that family. The Commission’s 2014 OCS analysis recorded “No format is known”. FIAU’s seven-digits-plus-letter rule explicitly concerns document type ID. [Malta’s OECD submission, p. 2](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/malta-tin.pdf#page=2) · [PRADO 05001](https://www.consilium.europa.eu/prado/en/MLT-AO-05001/index.html) · [OCS §2.19](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf) · [FIAU L3.7](https://fiaumalta.org/app/uploads/2025/05/CBAR-XML-Schema-and-Validation-Rules-Public-v3.2.pdf)

**Comparison and limitations.**

Both JavaScript versions accept seven digits after cleanup and cite Microsoft and Wikipedia. Their two positive examples include a leading zero. Four negatives exercise width and alphabet, and one formatting test returns canonical digits. The tests identify no issuing generation. PHP accepts the strict printed representation within the evidenced period. [Pinned implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mt/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mt/passport.spec.ts) · [Normalization, checksum and Python comparison](../development/research.md#comparing-implementations)

No national checksum or allocation rule qualified. An arbitrary decimal construction can be unissued, and genuine earlier or later books can fail. No live holder or issuance check is available here. Reopen the earlier numeric and later lettered families when a source links their variable positions to the respective model.

<a id="mt-postcode-provenance"></a>

## Maltese postcode

`mt.postcode` · `Stdnum\MT\Postcode`

`mt.postcode` covers the Maltese postal-routing field. MaltaPost calls the field the Postcode and specifies “3 alphabetical letters followed by 4 digits.” The Malta Communications Authority’s 2018 decision dates the change from the former three-letter/two-digit series to 2007. The UPU gives uppercase print with one space, and distinguishes locality, street and delivery unit. It gives ZTN 1073, HMR 1428 and the box-delivery example SLM 1000. [UPU Maltese addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mltEn.pdf) · [MaltaPost, 19 September 2017](https://www.maltapost.com/news-details?id=3741) · [MCA decision, 14 May 2018, pp. 1, 6](https://www.mca.org.mt/sites/default/files/Postcodes%20Decision_1.pdf)

**Scope.** SOURCED for the ordinary locality-based seven-character system. Read three ASCII letters and four ASCII digits, compact or with a single space at the boundary. Fold ASCII case for input and print uppercase. Street and unit zeros remain significant. No lookup of localities, street keys or delivery points is performed. MCA records requests for personalised codes conforming to the ordinary format. The UPU also reports personal postcodes that may use other formats. Their full grammar and historical 3+2 codes remain outside this profile.

**Generation.** ZTN plus one draw from 1000–1999, a lexical subset of the documented Żejtun locality family. The generator uses a single inclusive uniform draw and ignores the clock. Generated text can coincide with an assigned postcode. Assignment, address matching and deliverability remain unchecked.

<a id="mt-identity-card-provenance"></a>

## Identity card number (ID)

`mt.identity_card` · `Stdnum\MT\IdentityCard`

### Validation rules

- Whitespace and hyphens are stripped and the value is upper-cased (the letter matches case-insensitively). **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and contain only digits and A-Z, else InvalidFormat (checked before length). **Sourced**.
- Length: 4-8 characters, i.e. 3-7 digits plus one letter (the full form is seven digits; up to four leading zeros may be omitted), else InvalidLength. **Sourced**.
- Shape: one or more digits followed by exactly one letter (no letter, a leading or embedded letter, or two letters -> InvalidFormat). **Sourced**.
- Letter: the final letter must be one of A, B, G, H, L, M, P, Z, else InvalidComponent. **Sourced**.
- Canonical form: the digits are left-padded with zeros to seven (the short form is restored to the 8-character form). **Sourced**.
- NOT enforced: there is no check digit (empty corroboration; the bottom of the detect() ladder). **Sourced**.
- NOT enforced: the digits are not range-checked, an all-zero body (e.g. 0000000M) is not forbidden, and the letter is never cross-checked against the digits. **No separate grade**.
- Per-value facet (BranchFaceted::kinds): every value serves Kind::Person -- all eight letters denote natural persons. **Sourced**.
- Per-value facet (BranchFaceted::kinds): Kind::Tax for every letter except A -- an A (foreign residence-permit) card reports Person only. **Sourced**.

**Rule sources**

- EU Commission TIN portal (Malta sheet) and OECD AEOI Malta TIN sheet: structure (0000)999L till 9999999L with Notes 1-2.
- [Identità, Identity Cards Unit - Useful Info; EU Commission TIN portal (Malta sheet) and OECD AEOI Malta TIN sheet: structure (0000)999L till 9999999L with Notes 1-2][source-1] — Identità (Malta), retrieved 2026-07-23 (status: current). «An e-ID Card number has 7 digits, the first five digits represent the birth registration number of a person with the Public Registry, and the last two digits represent the year when the birth was registered at the Public Registry.»
- [EU Commission TIN portal (Malta sheet) and OECD AEOI Malta TIN sheet: structure (0000)999L till 9999999L with Notes 1-2; Identità, Identity Cards Unit - Useful Info][source-1] — Identità (Malta), retrieved 2026-07-23 (status: current). «Meaning of the letter at the end of the Identity Card number: A – applicable to foreign persons who have received a Residence Permit; B – applicable to Maltese persons whose birth was registered between 1800 and 1899;»
- EU Commission TIN portal (Malta sheet) and OECD AEOI Malta TIN sheet: structure (0000)999L till 9999999L with Notes 1-2 (Note 2: IT storage must always be 8 characters).
- EU Commission TIN portal, OECD Malta TIN sheet, Identità and Wikipedia -- argument from absence across four sources.
- [Identità, Identity Cards Unit - Useful Info][source-1] — Identità (Malta), retrieved 2026-07-23 (status: current). «Meaning of the letter at the end of the Identity Card number: A – applicable to foreign persons who have received a Residence Permit;»
- [OECD, Malta - Information on Tax Identification Numbers; Identità, Identity Cards Unit - Useful Info (letter A)][source-2] — OECD (jurisdiction-supplied by Malta), retrieved 2026-07-23 (status: current). «In Malta, individuals who are Maltese nationals use their Identity Card Number as the TIN.»

### Issuance and scope

**Identifier `MT.ID-CARD` — Identity Card Number / e-ID Card number.**

- **Issuing authority:** Identità (Identity Cards Unit); birth registration numbers from the Public Registry
- **English name:** Identity Card Number
- **Structure as published:** 8 characters: 7 digits + 1 letter from {M, G, A, P, L, H, B, Z}. Per Identità: the first five digits are the person's birth registration number with the Public Registry and the last two digits are the year in which the birth was registered. Per the OECD sheet: '(0000)999L till 9999999L … Note 1: the first 4 digits may be omitted when they are 0 (zero); Note 2: in the case of IT processing, the length of this TIN must always be 8 characters; the first 0 (zero) must thus always be recorded.'

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S1`). «Meaning of the letter at the end of the Identity Card number: A – applicable to foreign persons who have received a Residence Permit; B – applicable to Maltese persons whose birth was registered between 1800 and 1899; …».
- **Tax** — ambiguous, `Kind::Tax` declared (`S2`). «In Malta, individuals who are Maltese nationals use their Identity Card Number as the TIN. Individuals who are not Maltese nationals, as well as entities resident in Malta for tax purposes are issued with a unique taxpayer reference number, …».
- **Vat** — distinct identifier, not declared (`S2`).
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Identity Cards Unit — Useful Info][source-1]. Identità (Malta). Current, accessed 2026-07-23. `S1`. Exact quotation unverified.

- [Malta — Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied by Malta). Current, accessed 2026-07-23. `S2`. Exact quotation unverified.

### Related identifiers

- **`MT.TIN9` — Taxpayer reference number** (Inland Revenue Department (IRD) / Malta Tax and Customs Administration). The authority issues it for: person, tax, company. ⚠ The quote behind person does not name the identifier. Sources: [OECD (jurisdiction-supplied by Malta)][source-2].

**Generation**

The issuer's current [Identity Cards Unit FAQ](https://identita.gov.mt/identity-cards-unit/faqs/)
and [Maltese eID FAQ, question 76](https://identita.gov.mt/frequently-asked-questions/maltese-eid-cards/),
retrieved 2026-11-06, independently identify the number and bind its components:
«An Identity Card number is made up of seven digits.» The first five digits
represent the birth-registration number in the Public Registry; the last two
represent the year of that registration. This is the lifelong identity number,
distinct from the changing card-document number. The [issuer's category table][source-1]
supplies M for Maltese registrations in 1900–1999 and L for registrations
*after the year 2000*. These are registration years, never an asserted birthday.

The [Civil Code, Cap. 16](https://legislation.mt/eli/cap/16/eng/pdf), arts 238–241
and 245 (pp 92–94; current consolidation through Acts III, VII and XIII of 2026; PDF dated 1 October 2026), establishes
separate birth registers in Malta and Gozo, a progressive number on each act,
distinct numbering from the first through the last act received in each year,
and consecutive entries without blanks. Together with the issuer's explicit
five-digit attachment, this supports the positive structural ordinal subset
00001–99999. The ID attachment is essential: the Civil Code alone does not define
the identity-card number. The ordinal/year/category relationship is **SOURCED**;
the positive five-digit subset is a generation domain, not an allocation claim.
In particular, the law's reserved adoption entries and actual annual register
length cannot be inferred from these digits.

```text
IdentityCard::fake(?int $registrationYear = null, ?int $seed = null,
    ?DateTimeImmutable $now = null): static
```

Generation is limited to M/1900–1999 and L/2001–2099, with the positive ordinal
drawn once and left-padded to five digits. The two-digit year is followed by the
derived category letter. There is no checksum to compute. A null year uses the
civil reference year of `now`; it is not drawn randomly or silently clamped. A
specified year must fall in one of those bands and must not exceed the reference
year. These finite and nonfuture registration-year restrictions are documented
**generation policy**, not new validation rules. An out-of-domain reference year
can serve an explicit supported past year; as a default it is refused. Shared
date bounds, impossible selectors and future years fail before PRNG creation.

The issuer's literal *after 2000* wording does not settle the category for
registration year 2000. That year is therefore deliberately absent from this
generation subset; it is not declared invalid, and the parser is unchanged.
No G/H/B/Z/A/P mode, sex, birth date, registration day, adoption sequence,
allocation or reserved-number mode is inferred. Generated values can coincide
with issued identifiers; no identity, existence, uniqueness or non-allocation
promise follows. There is no public personal existence oracle and none of the
generated values is queried. The no-reality-test risk remains open.

Tests independently check positive ordinal, exact registration year and category
against synthetic tuples, including leading zeros and both ordinal endpoints.
They deliberately do not use this format-only validator as the formation oracle.

- **9-digit non-national TIN** (`mt-tin9`, related type `Stdnum\MT\IdentityCard`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Income Tax (business tax, corporate)](https://mtca.gov.mt/business-tax/corporate/Income_Tax) — Malta Tax and Customs Administration, current page; [Malta — Information on Tax Identification Numbers][source-2] — OECD (jurisdiction-supplied by Malta; secondary), PDF of 2016-07-04; [Functional Specifications – TIN Algorithms (Public), v7.00, Table 28](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en) — European Commission, DG TAXUD (compilation of the algorithms member states share; secondary), 22/11/2024; [Income Tax Management Act (Cap. 372)](https://legislation.mt/eli/cap/372/eng/pdf) — legislation.mt, as amended to Act III of 2026. The separate 9-digit Tax Identification Number Malta issues to **non-nationals and entities** — distinct from the national ID-card number that serves as a Maltese national's personal TIN (`Stdnum\MT\IdentityCard`, mt.identity_card). Primary sources state only its length: the Malta Tax and Customs Administration's *Income Tax* page for companies says «Generally, once a company is incorporated or a place of business is registered with the Registrar of Companies in Malta, the company will be registered with the Commissioner for Tax and Customs and an income tax number (in the format of a nine-digit number) will automatically be generated.» and Malta's OECD TIN sheet (jurisdiction-supplied, secondary) says of the other holders «Individuals who are not Maltese nationals, as well as entities resident in Malta for tax purposes are issued with a unique taxpayer reference number, made up of 9 digits, automatically generated by the IRD.» The Income Tax Management Act (Cap. 372) names taxpayer identification numbers without a format. DG TAXUD's *Functional Specifications – TIN Algorithms* v7.00, a compilation of what member states chose to share (secondary), adds in «Table 28: MS Specific Algorithms - Malta 2» that the first two digits are 11, 22, 33, 44, 55, 66, 77 or 88 and records the check digit as not publicly available; that table's identity with this TIN rests on elimination (its Table 27 is the identity card). Nine digits is therefore the whole primary shape, and a width alone cannot tell this TIN from a mistyped identity-card number, so no `matches` predicate is given. RESIDUAL: a canonical 9-digit instance surfaces at runtime as `InvalidLength` via `MT\IdentityCard`, the ordinary reason for a card number of the wrong length; the FS-TIN prefix rule is not used to recognise it, being secondary. The issuer states «No online checker is available.»

- **social security number** (`mt-social-security-number`, related type `Stdnum\MT\IdentityCard`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Social Security Number](https://socialsecurity.gov.mt/en/social-security-number/) — Department of Social Security, page dated 01/02/2026; [Social Security Number – What's New?](https://socialsecurity.gov.mt/en/social-security-number-whats-new/) — Department of Social Security, current. The number the Department of Social Security registers individuals by under the Social Security Act (Cap. 318). DSS, *Social Security Number* (socialsecurity.gov.mt, dated 01/02/2026): «A Social Security Number (formerly National Insurance or N.I. Number) registers individuals under the Social Security Act (Cap. 318.) and is required for paying social security contributions.» «Since October 2016, citizens holding a Maltese Identity Card (M, L, G, H series) are no longer issued a separate Social Security Number, but instead the person’s Identity Card number is used instead.» «Nevertheless, employees and self-employed persons with a Maltese Residence Card ending in ‘A’, or those without a permanent Maltese Residence Card, are required to be issued a Social Security Number.» For holders of a Maltese identity card the number is the card number, which `MT\IdentityCard` validates; for the others no shape is published. No `matches` predicate: without a published shape neither the point where `MT\IdentityCard` would meet the number nor its disjointness from valid identity-card numbers can be argued.

**Open questions**

- The nine-digit TIN for non-nationals and entities has no separate matcher. Length alone cannot distinguish it from a mistyped card number. `MT\IdentityCard` returns `InvalidLength`.

<a id="mt-vat-provenance"></a>

## Maltese VAT

`mt.vat` · `Stdnum\MT\Vat`

8 national digits with existing modulo 37 congruence; final-pair canonical formation unresolved.

**Generation.** One zero-padded six-digit body and the unique least congruent pair in 00–36.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'MT' is optional and stripped; national-only dispatcher input still leading with MT is InvalidFormat. **Sourced prefix; library policy for input tolerance**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced (historical issuer format)**.
- Length: exactly 8 digits, else InvalidLength. **Sourced (historical issuer format)**.
- NOT enforced: a leading zero is accepted (`mt-vat-leading-zero`). **Unsourced**.
- Checksum: weights 3,4,6,7,8,9,10, 1 over all eight digits must total 0 mod 37; congruent pairs in 00-99 pass. **Corroborated**.

**Rule sources**

- Value Added Tax Act, Cap. 406, art. 13(3), for articles 10/12; the path contract is library policy. «A registration number allocated under articles 10 or 12 shall have the prefix “MT”»
- Commissioner for Revenue exporters guide, updated 7 April 2022, p. 2; BMF November 2020 p. 26 corroborates the VAT row. «Malta MT99999999 1 block of 8 digits»
- Same Commissioner for Revenue guide; this does not establish every registration category or current formation rule.
- No issuer leading-digit rule obtained; the implementation witnesses disagree, which cannot establish a new rejection.
- Dependent implementation witness and finite issued corpus; no competent VAT arithmetic retrieved. FS-TIN Malta tables concern TIN, so do not establish VAT nonpublication or pair range.

### Limits of the evidence

- **CORROBORATED.** weighted mod-37 checksum (`mt-vat-checksum`). Issuer exporters guide, Cap. 406, MTCA registration FAQ and BMF November 2020 VAT table supply format/categories but not the arithmetic. FS-TIN Malta tables name a different TIN family and cannot close or prove absence of VAT rules **Open question.** MTCA/MITA VAT weights, modulus, zero-residue handling, representative choice and historical/category exceptions

### Issuance and scope

**Identifier `MT.VAT` — VAT Identification number.**

- **Issuing authority:** Commissioner for Tax and Customs (formerly Commissioner for Revenue)
- **English name:** VAT identification number
- **Structure as published:** «Malta MT99999999 1 block of 8 digits» (9 = a digit) in the Commissioner for Revenue's guide for exporters and intra-Community suppliers (updated 07/04/2022, archived). The guide contains no checksum equation; this is not a claim that no unsearched issuer document can contain one. Revenue Ireland's VIES Traders Manual (foreign authority, cross-check only) records 'MALTA \| Eight digits \| MT12345678'.

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S2`).
- **Tax** — distinct identifier, not declared (`S2`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S2`). «For the purposes of VAT, persons performing an economic activity and considered as taxable persons under local VAT legislation are issued with a separate and different VAT Identification number.».
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Malta — Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied by Malta). Current, accessed 2026-07-23. `S2`. «For the purposes of VAT, persons performing an economic activity and considered as taxable persons under local VAT legislation are issued with a separate and different VAT Identification number.»

- [The VIES Traders Manual, §4.8](https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf). Revenue Commissioners (Ireland) — FOREIGN authority, cross-check only. Current, accessed 2026-07-23. `S4`. Exact quotation unverified.

**Open questions**

- MT VAT: check pairs 37-99 are accepted when congruent mod 37 (known limitation)

Further source material: [MTCA VAT e-services page](https://mtca.gov.mt/1/top-level-menu-bar/eservices/vat) · [EORI guidance](https://mtca.gov.mt/customs/business/economic-operators/economic-operators-registration-identification) · [BMF authorized VAT construction publication, November 2020, p.26](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf) · [FS-TIN v7.00, November 2024, §2.19](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en) · [Registrations and De-Registrations FAQ](https://mtca.gov.mt/docs/default-source/documents/registrations-and-de-registrations-faqs.pdf?sfvrsn=908511fc_1) · [Value Added Tax Act, Cap. 406, art. 13(3)](https://legislation.mt/eli/cap/406/eng/pdf) · [Malta Commissioner for Revenue, VAT formats](https://cfr.gov.mt/en/vat/general_information/Documents/01.%20Exporters%20and%20Intra-Community%20Suppliers.pdf)

[source-1]: https://identita.gov.mt/identity-cards-unit/useful-info/
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/malta-tin.pdf
