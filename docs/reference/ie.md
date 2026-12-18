# Ireland

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [PPS number (PPSN)](#ie-pps-provenance)
- [Irish VAT](#ie-vat-provenance)
- [Irish CRO company number](#ie-cro-company-number-provenance)
- [Irish Eircode](#ie-eircode-provenance)
- [Irish passport books: FAQ-qualified biometric and historical families](#ie-passport-provenance)
- [Irish VAT suffixes](#ie-vat-suffix-alphabet-and-contribution)

<a id="ie-pps-provenance"></a>

## PPS number (PPSN)

`ie.pps` · `Stdnum\IE\Pps`

**Encoded fields.** The [Department of Social Protection’s PPS number range notice](https://web.archive.org/web/20200124134005id_/http://www.welfare.ie:80/en/Pages/Extension-of-the-Personal-Public-Service-Number-Range.aspx) retains the “check character in position 8”. `body(): string` keeps the seven digits, `checkLetter(): string` returns the eighth character and `extensionLetter(): ?string` returns the supplied ninth character or null when absent. The extension includes legacy [W spellings](https://www.revenue.ie/en/tax-professionals/tdm/income-tax-capital-gains-tax-corporation-tax/part-37/37-00-07b.pdf). A letter alone cannot establish marital status or current tax registration.

No personal-register check establishes that every issued PPS number passes these rules. Issued organisation VAT examples document overlap with PPS syntax.

7 digits+[A-W] and optional permitted ninth letter,with significant/legacy second-letter control policy.

**Generation.** Ordinary eight-character historical form: seven digits+PPS modulo 23 letter.

### Validation rules

- Whitespace and hyphens are stripped and the value is upper-cased before any check. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and contain only digits and capital letters A-Z, else InvalidFormat (checked before length). **Sourced**.
- Length: 8 or 9 characters after normalisation, else InvalidLength. **Sourced**.
- Shape: positions 1-7 are digits and position 8 (the check character) is a letter A-W, i.e. one of the 23 letters of the mod-23 alphabet WABCDEFGHIJKLMNOPQRSTUV, else InvalidFormat. **Sourced**.
- Second letter: an optional ninth character is any letter but H (W is the legacy married-women letter). **Sourced**.
- A ninth character H is rejected (InvalidFormat): an H-suffixed individual number is an LPT reference (and a company reference may end in H), not a PPS number. **Sourced**.
- Check letter: position 8 must equal ALPHABET[(sum of (8-i)*d_i over the seven body digits + 9*value(ninth character)) mod 23] with ALPHABET = WABCDEFGHIJKLMNOPQRSTUV, else InvalidChecksum. **Sourced**.
- Body weights: seven digits weighted 8,7,6,5,4,3, 2 in the mod23 sum. **Sourced**.
- Significant second letter: a ninth character other than W adds its alphabet position (A=1... Z=26) with weight 9 to the mod-23 sum. **Sourced**.
- Ignored second letter W: a ninth character W is accepted and contributes 0, so the check letter covers the seven body digits only. **Sourced**.
- Legacy letters T, X, Z: a ninth character T, X or Z is accepted when the check letter matches either with the letter ignored (0, the pre-2013 reading) or with its range-extension value (20, 24, 26) (`ie-pps-checkletter-weights`). **Corroborated**.

**Rule sources**

- [Revenue, PAYE Modernisation: Payroll Submission Request Data Items, Employee PPSN][source-1] — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current).
- [Revenue, PAYE Modernisation: Payroll Submission Request Data Items, Employee PPSN; Revenue eBrief No. 03/13 (2013 PPSN / Tax Registration Number range extension), as quoted in ie.pps / ie.vat][source-1] — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current). «Employee PPSN … Must be valid PPS number. Format is 7 digits (including leading zeros) followed by either 1 or 2 letters.»
- [Revenue Tax and Duty Manual, Filing and paying Stamp Duty on Instruments, Chapter 3: Tax Reference Numbers; Revenue eBrief No. 03/13 (2013 PPSN / Tax Registration Number range extension), as quoted in ie.pps / ie.vat][source-2] — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current). «PPS numbers contain 7 digits followed by either one or two letters, (called check characters or alpha characters), for example, 1234567D, 1234567DA.»
- [DSP, Extension of the Personal Public Service Number Range (archived)](https://web.archive.org/web/20200124134005id_/http://www.welfare.ie:80/en/Pages/Extension-of-the-Personal-Public-Service-Number-Range.aspx) — Department of Social Protection, last modified 29/07/2011. «With effect from 1 st January 2013 the Department will be introducing a new range of PPS numbers by including an additional alphabetic character, other than “W”, in position 9 (e.g. 1234567TA).»
- [Revenue Tax and Duty Manual, Filing and paying Stamp Duty on Instruments, Chapter 3: Tax Reference Numbers, section 1.2.4][source-2] — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current). «A number for an individual with H as the 9th character is not a PPS number.»
- Revenue eBrief No. 03/13 (2013 PPSN / Tax Registration Number range extension), as quoted in ie.pps / ie.vat — Revenue Commissioners, 2013. «the second alpha character in the new PPSN will be 'A' (e.g. 1234567FA) … for non-individual cases … this will be 'H' (e.g. 1234567WH) … the calculation used (Modulus 23) will be revised»
- [DG TAXUD FS-TIN v7.00 Table 21, 22 November 2024](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en); jurisdiction Ireland TIN sheet identifies that personal TIN as the DSP PPS.
- [DSP, Extension of the Personal Public Service Number Range (archived)](https://web.archive.org/web/20200124134005id_/http://www.welfare.ie:80/en/Pages/Extension-of-the-Personal-Public-Service-Number-Range.aspx). «A numeric value will be allocated to the new alphabetic character in position 9, with “A” = 1, “B” = 2, C = 3, etc. An existing “W” or a blank will be allocated a numeric value of zero.»
- [Revenue Tax and Duty Manual Part 37-00-07b, Personal Public Service Number (PPSN)](https://www.revenue.ie/en/tax-professionals/tdm/income-tax-capital-gains-tax-corporation-tax/part-37/37-00-07b.pdf) — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current). «Historically, on marriage, a wife assumed her husband's tax reference number (PPSN) with the letter 'W' appended. For example, if a husband's tax number was 1234567A, his wife would have been assigned 1234567AW on their marriage.»
- Revenue Tax and Duty Manual Part 42-04-35A (documents T, X, Z as discontinued for new issuance on 2018-12-31); the DSP range extension values every letter but W.

### Limits of the evidence

- **CORROBORATED.** Ignored legacy T/X/Z suffix reading (`ie-pps-checkletter-weights`). The seven body weights are sourced to FS-TIN Table 21. Only the zero-valued legacy input reading remains unresolved; DSP range-extension values 20/24/26 are separately sourced. **Open question.** DSP/Revenue confirmation of the ignored legacy reading. Its present acceptance beside the extended reading admits up to two controls rather than one on those suffixes.

### Issuance and scope

**Identifier `IE.PPSN` — Personal Public Service Number.**

- **Issuing authority:** Department of Social Protection (DSP), Client Identity Services; used by the Revenue Commissioners to identify taxpayers
- **English name:** Personal Public Service Number
- **Structure as published:** 7 digits followed by either one or two letters (8 or 9 characters). Revenue publishes no closed enumeration of the letters — see residuals.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S2`). «The Social Welfare Act, 1998, introduced the Personal Public Service (PPS) number which is to be used by individuals in all dealings with Public Service Agencies, including Revenue.» — the 1998 provision has since been repealed; the PPS number is now governed by the Social Welfare Consolidation Act 2005, s. 262.
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S1`). «The number used to identify taxpayers is the Personal Public Service Number (PPS No). This number is issued by the Department of Social Protection but is also used by the Revenue Commissioners to identify taxpayers.».
- **Vat** — ambiguous, not declared (`S4`). «As a sole trader your TRN will be the same as your Personal Public Service Number (PPSN). Your PPSN does not become your TRN until you have been registered with Revenue as a sole trader.».
- **Company** — distinct identifier, not declared (`S1`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`S2`). «The Social Welfare Act, 1998, introduced the Personal Public Service (PPS) number which is to be used by individuals in all dealings with Public Service Agencies, including Revenue. …» — the 1998 provision has since been repealed; the PPS number is now governed by the Social Welfare Consolidation Act 2005, s. 262.

### Sources

- [Ireland - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Ireland). Current, accessed 2026-07-23. `S1`. «Natural Persons: Ireland issues TINs, which are not reported on official documents of identification. The number used to identify taxpayers is the Personal Public Service Number (PPS No).»

- [Tax and Duty Manual Part 37-00-07b — Personal Public Service Number – PPSN](https://www.revenue.ie/en/tax-professionals/tdm/income-tax-capital-gains-tax-corporation-tax/part-37/37-00-07b.pdf). Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S2`. «The Social Welfare Act, 1998, introduced the Personal Public Service (PPS) number which is to be used by individuals in all dealings with Public Service Agencies, including Revenue.» — the 1998 provision has since been repealed; the PPS number is now governed by the Social Welfare Consolidation Act 2005, s. 262

- [Tax and Duty Manual — Filing and paying Stamp Duty on Instruments, Chapter 3: Tax Reference Numbers][source-2]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S3`. «PPS numbers contain 7 digits followed by either one or two letters, (called check characters or alpha characters), for example, 1234567D, 1234567DA.»

- [What is a Tax Registration Number?][source-4]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S4`. «A Tax Reference Number (TRN) is issued by Revenue when you register for tax as a sole trader, trust, partnership or company. … As a sole trader your TRN will be the same as your Personal Public Service Number (PPSN).»

- [Tax and Duty Manual — The VIES Traders Manual][source-5]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S5`. Exact quotation unverified.

- [PAYE Modernisation – Payroll Submission Request: Data Items][source-1]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S6`. Exact quotation unverified.

**Open questions**

- IE: company and trust tax reference numbers issued before 2013 are accepted as personal PPS numbers (known limitation)

Further source material: [January 2013 LPT payment-provider specification](https://www.revenue.ie/en/property/documents/lpt/lpt-3rd-party-payment-providers.pdf)

Revenue’s ROS schema covers multiple tax heads; the full generic alphabet is not a PPSN-specific assignment rule. Revenue’s January 2013 eBrief describes the introduction of a second suffix letter. [revenue.ie](http://www.revenue.ie/en/practitioner/ebrief/2013/no-032013.html) · [Revenue XML schema](https://www.ros.ie/schemas/rostypes/schema.xsd)

<a id="ie-vat-provenance"></a>

## Irish VAT

`ie.vat` · `Stdnum\IE\Vat`

Current 8/9-character ordinary and historical representations,with exact old-style symbols and suffix/control branches.

**Generation.** Modern eight-character subset: seven digits+modulo23 letter, no suffix.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'IE' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'IE' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Leading digit: position 1 must be a digit (this also rejects the empty value), else InvalidFormat. **Sourced**.
- Length: 8 or 9 characters after normalisation and prefix removal, else InvalidLength. **Sourced**.
- Positions 3-7 are digits (both systems), else InvalidFormat. **Sourced**.
- Check position: position 8 must be one of the 23 letters A-W (Revenue class [A-Wa-w], identical to the mod-23 output alphabet WABCDEFGHIJKLMNOPQRSTUV), else InvalidFormat. **Sourced**.
- Suffix: an optional ninth character must be one of A-I, T, W, X, Z (Vat::SUFFIX_ALPHABET, verbatim from Revenue); J-S, U, V and Y -> InvalidFormat. **Sourced**.
- New-system check letter: for a seven-digit body with no suffix or a suffix in W, A-I, position 8 must equal ALPHABET[(sum of (8-i)*d_i + 9*value(suffix)) mod 23] with A=1..I=9 and W/absent=0, else InvalidChecksum. **Sourced**.
- NOT enforced: for a suffix T, X or Z the check letter is not computed -- the value is accepted on structure alone and corroborations() reports [] (no checksum claimed) (`ie-vat-suffix-contribution`). **Unsourced**.
- Old system: when the seven-character body is not all digits, position 2 must be a letter A-Z (or + / *, next row); any other character -> InvalidFormat. **Sourced**.
- The symbols + and * in position 2 of an old-style number are accepted (`ie-vat-old-style-symbols`); the value must satisfy the old-style checksum. **Corroborated**.
- Old system length: an old-style number is exactly 8 characters; a 9-character value with a non-digit in position 2 -> InvalidFormat. **Sourced**.
- Old-system check letter: the body is rebuilt as 0 + positions 3-7 + position 1 and the mod-23 letter (blank trailing letter) must equal position 8, else InvalidChecksum (`ie-vat-old-style-check`). **Corroborated**.
- Facets per value (BranchFaceted::kinds()): {Vat, Tax} when the ninth character is H, {Vat, Tax, Person} otherwise; Kind::Tax and Kind::Person are in the maximal set (`ie-vat-person-possibility`). **Sourced**.

**Rule sources**

- [Revenue Tax and Duty Manual, The VIES Traders Manual, section 4.8 Country VAT Number Format][source-5] — Revenue Commissioners (Ireland), retrieved 2026-07-23 (status: current). «IRELAND \| Six digits and two letters or seven digits and one or two letters \| IE1234567A, IE1Z23456A, IE1234567AB» «Revenue's own §4.8 example IE1Z23456A shows the legacy 'six digits and two letters' form has a LETTER IN THE SECOND POSITION, not only in the trailing positions. Any Irish VAT rule that assumes 'digits then letters' rejects the form Revenue itself prints.»
- Revenue ROS 'VIES Notes on Elements' schema notes (viesnot.pdf), field Tradernumber and its 26/06/2012 change log — Revenue Commissioners, change log entry 26/06/2012; retrieved 2026-07-28. «`Tradernumber` \| AlphaNumeric, required \| **"The VAT registered number of the Trader. Contains a valid Irish VAT Number."**»
- DG TAXUD, Functional Specifications - TIN Algorithms v7.00, Table 21 (Ireland) — DG TAXUD, v7.00 (marked Publicly available), per Irish VAT suffixes.
- Revenue ROS 'VIES Notes on Elements' schema notes (viesnot.pdf), field Tradernumber and its 26/06/2012 change log admits T, X, Z; DG TAXUD, Functional Specifications - TIN Algorithms v7.00, Table 21 (Ireland) values only A-I and W — Revenue Commissioners; DG TAXUD.
- BMF UID-Konstruktionsregeln, November 2020, p. 10, Irish VAT Version 1; re-read 2026-11-05. Official cross-country documentary witness; Revenue formation text still missing.
- BMF UID-Konstruktionsregeln, November 2020, p. 10, Irish VAT Version 1.
- [Taxes Consolidation Act 1997, s. 885](https://www.irishstatutebook.ie/eli/1997/act/39/section/885/enacted/en/html) — Oireachtas (Irish Statute Book), as enacted; [Revenue eBrief No. 03/13 (archived)](https://web.archive.org/web/20130127014503/http://www.revenue.ie/en/practitioner/ebrief/2013/no-032013.html) — Revenue Commissioners, 24 January 2013. «(c) the registration number of that person for the purposes of value-added tax.» … «for non-individual cases, e.g. Limited Companies, Trusts, Partnerships and Unincorporated Bodies, this will be 'H' (e.g. 1234567WH)»

### Limits of the evidence

- **UNSOURCED.** ACCEPTANCE: a T, X or Z suffix is accepted with NO check letter verified — the numeric contribution of those three letters is published by nobody (`ie-vat-suffix-contribution`). Revenue's ROS VIES schema notes (viesnot.pdf) define Tradernumber as "The VAT registered number of the Trader" and publish its domain as [0-9]{7,8}[A-Wa-w][A-ITWXZa-itwxz ]?, so T/X/Z are admitted in position 9 — but that document publishes no arithmetic at all. DG TAXUD's public FS-TIN v7.00 Table 21 (Ireland) publishes the arithmetic in full, and its LetterToNumber(C9) mapping is defined on exac … **Open question.** Any Revenue or DG TAXUD statement of what T, X and Z contribute in position 9. The leading candidate — and the reason this is UNSOURCED rather than absent — is that they contribute 0, like the W they share the pre-2013 legacy family with, which is wh …

- **UNSOURCED.** The `person` facet on an Irish VAT number without a ninth letter H, as a per-value possibility, not a fact (`ie-vat-person-possibility`). s. 885(1) makes an individual's VAT registration number a tax reference number; eBrief 03/13 gives non-individuals registered from 2013 the second letter H and keeps earlier numbers valid; nothing tells a pre-2013 non-individual number from an individual's (the search behind ie-pps-person-ambiguous asks the same question). Cost: 900 of the 1,458 organisation numbers in the reality corpus are reported person. **Open question.** A Revenue publication that tells a pre-2013 non-individual VAT number from an individual's offline.

### Issuance and scope

**Identifier `IE.VAT` — VAT registration number / intra-EU VAT number.**

- **Issuing authority:** Revenue Commissioners
- **English name:** VAT identification number
- **Structure as published:** Prefix 'IE' + six digits and two letters, or seven digits and one or two letters (S5 §4.8)

**Uses in the registry**

- **Person** — issued for it (per value, not for a ninth letter H), `Kind::Person` declared (`TCA-885`, `NFG-38`, `EBRIEF-0313`). «(a) where the business is carried on by an individual, that individual,» … «(c) the registration number of that person for the purposes of value-added tax.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`TCA-885`, `NFG-38`). «(c) the registration number of that person for the purposes of value-added tax.» … «a specified person’s VAT registration number.».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S5`). «Irish VAT numbers have been prefixed by "IE" to denote their Irish origin. … The proper alpha code forms an integral part of all VAT numbers and must be quoted along with the VAT number on all invoices.».
- **Social security** — distinct identifier, outside the registry vocabulary (`S1`).

### Sources

- [Ireland - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Ireland). Current, accessed 2026-07-23. `S1`. «Ireland issues two types of TINs to non natural persons – Tax Reference Numbers (TRNs) and CHY Numbers.»

- [Taxes Consolidation Act 1997, s. 885, Obligation to show tax reference number on receipts (as enacted)](https://www.irishstatutebook.ie/eli/1997/act/39/section/885/enacted/en/html). Oireachtas (Irish Statute Book). In force (current wording restated by `NFG-38`), accessed 2026-10-25. `TCA-885`. «(c) the registration number of that person for the purposes of value-added tax.»

- [Notes for Guidance, Taxes Consolidation Act 1997, Finance Act 2025 edition, Part 38 (December 2025), s. 885](https://www.revenue.ie/en/tax-professionals/documents/notes-for-guidance/tca/part38.pdf). Revenue Commissioners (Ireland). Current, accessed 2026-10-25. `NFG-38`. «a specified person’s VAT registration number.»

- [eBrief No. 03/13, 24 January 2013 (archived; the live URL now serves a 404 page)](https://web.archive.org/web/20130127014503/http://www.revenue.ie/en/practitioner/ebrief/2013/no-032013.html). Revenue Commissioners (Ireland). Historical notice; its numbering stays in use, accessed 2026-10-25. `EBRIEF-0313`. «for non-individual cases, e.g. Limited Companies, Trusts, Partnerships and Unincorporated Bodies, this will be 'H' (e.g. 1234567WH)»

- [What is a Tax Registration Number?][source-4]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S4`. «As a sole trader your TRN will be the same as your Personal Public Service Number (PPSN).»

- [Tax and Duty Manual — The VIES Traders Manual, §4.8 Country VAT Number Format][source-5]. Revenue Commissioners (Ireland). Current, accessed 2026-07-23. `S5`. Exact quotation unverified.

### Related identifiers

- **`IE.TRN` — Tax Reference Number** (Revenue Commissioners). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Ireland)][source-3], [Revenue Commissioners (Ireland)][source-4].
- **`IE.CHY` — CHY Number** (Revenue Commissioners). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Ireland)][source-3].

- **`person` is a possibility without a ninth letter H** (`ie-vat-person-possibility`): a value without the `H` reports `Kind::Person`, so a non-individual's number registered before 2013 is reported person too (900 of the 1,458 organisation numbers in the reality corpus). - **charitable tax exemption number (CHY number)** (`ie-chy-number`, related type `Stdnum\IE\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Charitable Donations Scheme (CDS) Tax Registration form](https://www.revenue.ie/en/companies-and-charities/documents/charities/cds-tax-registration-form.pdf) — Revenue Commissioners, current; [Tax and Duty Manual Part 07-01-06, edition last reviewed November 2021 (superseded)](https://www.revenue.ie/en/tax-professionals/tdm/income-tax-capital-gains-tax-corporation-tax/part-07/07-01-06-20211108094658.pdf) — Revenue Commissioners (read from a Wayback capture of 2023-09-16), November 2021. The reference number the Revenue Commissioners issue to a body granted charitable tax exemption — distinct from the Charities Regulator's registered charity number and from the VAT and PPS numbers. Revenue's current registration form for the Charitable Donations Scheme is for bodies that «hold charitable tax exemption (a CHY or DCHY number)» Only the superseded edition of Revenue's *Tax and Duty Manual Part 07-01-06* (last reviewed November 2021, read from a Wayback capture; the December 2025 edition drops the sentence) states a shape: «When tax exemption is granted, the charity is issued with a reference number beginning with the letters CHY followed by a number of digits. This reference should be quoted in all correspondence with Revenue.» `IE\Vat` requires a leading digit, so a CHY number is `InvalidFormat`. No `matches` predicate: the one shape sentence is in a superseded edition, which describes only the numbers issued while it was current and gives no length; the DCHY variant the form names has no stated shape; and no check exists. The width of 1 to 5 digits in Ireland's OECD sheet is secondary.

**Open questions**

- IE VAT: an eight-digit body is rejected although Revenue's format allows it (known limitation)

Further source material: [BMF, *Information über die Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern (UID)*, November 2020, pp. 10–11](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

<a id="ie-cro-company-number-provenance"></a>

## Irish CRO company number

`ie.cro_company_number` · `Stdnum\IE\CroCompanyNumber`

**PARTIAL.** `ie.cro_company_number` identifies the company-register field of the Companies Registration Office (CRO). The Companies Act calls it the “registration number on the register” and requires its free availability. The European identifier for register interconnection incorporates that number as a component. [Companies Act 2014, §891(3), (7)](https://www.irishstatutebook.ie/eli/2014/act/38/section/891/enacted/en/html)

- **Register and context.** **SOURCED.** CORE calls the cross-register field the “Registered Entity Number”. Open Services requires both the number and a discriminator, with C for company and B for business name. Its submission model separately names `sub_num` and `doc_num`. The caller must supply company-register context. A business name, submission or tax reference with identical digits cannot be distinguished by syntax. [CRO access to data](https://cro.ie/services-and-help/access-to-cro-data/), [Open Services agreement, §§5.1–5.2](https://services.cro.ie/downloads/Web_Service-CRO-21-12-2021.pdf).

- **Numeric representation.** **SOURCED** for the electronic company record. In the March 2026 bulk licence, Companies v4.4, record CS (Company), the row is “Company_Num” with length 7 and type “Number”. The specification says that the full export processes all companies and uses delimited fields. The separate open-data dictionary types the same named field as numeric. Accept one through seven ASCII digits, preserving the supplied text and any leading zeros. There is no documented mandatory padding. [CRO bulk licence, pp. 31–34](https://cro.ie/wp-content/uploads/2026/05/2026.03.25-Revised-Bulk-Data-Licence-Contract-FINAL.pdf), [CRO open-data schema](https://data.gov.ie/en_GB/dataset/bf6f837d-0946-4c14-9a99-82cd6980c121/resource/3fef41bc-b8f4-4b10-8434-ce51c29b1bba).

- **Historical and transport scope.** **SOURCED** examples in the November 2004 and June 2006 CRO Gazettes show variable widths in the Company Number column, including four, five and six digits. The CRO REST schema declares an XML integer and its illustrative response uses the signed 32-bit maximum for several fields. This transport capacity supplies no wider issuance rule. Alphabetic historical series, a registration lower bound, an allocation ceiling, a check digit and a test series are **UNSOURCED** in these instruments. A historical paper form outside the electronic profile could fail. All-zero, unallocated or dissolved-company spellings can pass. [CRO Gazette, 26 November 2004](https://cro.ie/wp-content/uploads/2024/04/RREG_26NOV04_Enf.pdf.pdf), [CRO Gazette, 23 June 2006](https://cro.ie/wp-content/uploads/2024/04/CN_23JUN06_Ef.pdf.pdf), [CRO static API reference](https://services.cro.ie/cws/help/operations/company).

The public company number follows the registered-company disclosure policy of gb.company_number. Raw, string and JSON output preserve the number, and explicit masked presentation covers every character. The fixtures are synthetic. No entity, account, dataset or submitted document was retrieved. Ownership, incorporation, present status and uniqueness remain unverified. Authority publications are cited under their own rights. No register contents are redistributed.

The LEXICAL_ONLY Faker draws an unpadded decimal integer from 1000–999999. This covers the four-, five- and six-digit company spellings witnessed in the Gazettes. The bounds describe sampling only. Company-register context remains essential.

<a id="ie-eircode-provenance"></a>

## Irish Eircode

`ie.eircode` · `Stdnum\IE\Eircode`

`ie.eircode` represents Ireland’s postcode introduced in July 2015. The operator identifies its ECAD Product Guide Edition 2, Version 13. Section 1.6 names the field “a seven-character postcode consisting of two elements”. Sections 1.6.2–1.6.4 give the routing key and unique identifier separately. The routing key starts with a letter from ACDEFHKNPRTVWXY followed by two digits, “with the single exception of D6W”. Each of the four suffix positions admits any of those fifteen letters or any decimal digit. **SOURCED** for both component widths, positional alphabets and the Dublin 6W exception. The operator’s illustrated A65 F4E2 and the UPU example T37 F8HK exercise both components. [Operator’s identification of the edition](https://www.eircode.ie/business/business-overview) · [Eircode ECAD Product Guide, §§1.6–1.6.4, pp. 7–8](https://s3.amazonaws.com/helpscout.net/docs/assets/6344286c4bb0327cee7a64d7/attachments/63f73fe80064af3c7159e289/eircode-address-database-product-guide-edition-2-version-13.pdf) · [UPU Ireland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/irlEn.pdf)

**Presentation.** Store seven uppercase ASCII characters. Present three plus four with one space, as prescribed by §1.6.1. Accept compact or spaced input, normalize ASCII lowercase, and follow the operator’s advice to read a mistyped letter O as zero. A literal O cannot occur in canonical text and still cannot satisfy the first letter position. Postcode use is optional. [Eircode FAQ, online forms, optional use and the letter O](https://www.eircode.ie/faqs)

**Assignment and generation.** The operator describes 139 routing keys in use. The parser enforces their formation rules without treating the contemporary assignment list as a permanent grammar. Unallocated keys and suffixes, including word combinations avoided during assignment, can therefore pass. No address lookup or link to an occupant is implied. The Faker uses the operator’s illustrated A65 key and four independent draws from the 25-character suffix alphabet, in digit-then-letter order. This synthetic subset can coincide with a real Eircode.

<a id="ie-passport-provenance"></a>

## Irish passport books: FAQ-qualified biometric and historical families

`ie.passport` · `Stdnum\IE\Passport`

`Stdnum\IE\Passport` accepts either **P or L**, another
uppercase ASCII letter and seven decimal digits, or the separately documented
historical **S plus six digits**. Significant zeros are preserved. This is
**FORMAT_ONLY**, with **PARTIAL country/history/generation/class coverage**.
The new 26 June 2026 model's complete numbering remains unqualified; the older
FAQ description is not claimed to exclude newer formats. Passport cards and
other documents are outside this book contract. There is no issuing-series,
national-checksum, allocation, issue-date or expiry inference. TD3 is unchanged.

1. **Biometric passport-book shape — SOURCED within the FAQ family.** The Irish
   Passport Service's [passport FAQ](https://www.ireland.ie/en/dfa/passports/faqs/)
   explicitly names “Biometric passport book numbers” and specifies two letters
   followed by seven digits, with first letter P or L. Its location guidance gives
   the illustrative `PA1234567`; its biometric explanation illustrates PT and LB.
   The second position is described as “another letter”. This supports both P/L
   families; it does not supply a list of allocated second letters. The primary
   page returned HTTP 403 to the web reader, but the same issuer's live
   [API-host representation](https://api.ireland.ie/en/dfa/passports/faqs/) returned
   HTTP 200 and its actual HTML was read. No explicit update date was found in
   that document; retrieval date and copyright year are not an issuance date.

2. **Historical S family — SOURCED separately.** The same FAQ asks about a
   passport issued in 2005 or before, starting with S and having six digits. It
   separately explains the non-biometric application path for that family. This
   establishes a historical **seven-character** representation, not a second
   rule for the nine-character biometric family and not a universal pre-2006
   allocation table. The parser requires no issue date and does not classify
   documents from the numeric serial or infer whether an old book has expired.

3. **New 2026 generation — SOURCED context; exact serial scheme unqualified.**
   The Passport Service's [2026 design page](https://api.ireland.ie/en/dfa/passports/irish-passport-design/)
   identifies the new Irish passport design and dates all new-design issuance to
   **26 June 2026**. [PRADO IRL-AO-06001](https://www.consilium.europa.eu/prado/en/IRL-AO-06001/index.html)
   identifies **Pas_Passport**, category **A - Passport**, ordinary document,
   first issued on that date; the record was generated 17 September 2026.
   Its retrieved text contains no explicit serial composition. The linked
   [biodata illustration](https://www.consilium.europa.eu/prado/en/IRL-AO-06001/image-388593.html)
   was located, but direct image retrieval received a browser-check HTTP 403 and
   the number was not visually qualified. The design page's public imagery did
   not disclose a numbering specification. No continuity or new series is
   inferred from those gaps, and unqualified secondary reports do not become
   parser rules. This is an explicit current-generation coverage limitation.
   A bounded recheck of the current FAQ and PRADO record on 13 November 2026
   found the same P/L guidance and June 2026 model date, but no dated statement
   connecting that guidance to the new model's complete serial scheme. The
   public specimen image remained unavailable to direct retrieval (HTTP 403).

4. **Books versus cards — SOURCED distinction.** The official FAQ separately
   discusses passport cards. [PRADO IRL-AO-05001](https://www.consilium.europa.eu/prado/en/IRL-AO-05001/index.html)
   describes the ordinary booklet introduced 3 October 2013, while
   [IRL-TO-01002](https://www.consilium.europa.eu/prado/en/IRL-TO-01002/index.html)
   describes the separately issued passport card introduced 2 October 2015.
   New-generation card IRL-TO-02001 is likewise a travel-document model separate
   from the 2026 ordinary book. This API does not validate cards, infer their
   identifiers from a book number, or claim to detect document class from syntax.

5. **Second-letter alphabet and allocation — UNSOURCED acceptance residual
   (`ie-passport-alphabet-allocation`).** The FAQ names a second letter without
   enumerating an exhaustive alphabet or allocated series. This API admits A–Z
   at that position, including I/O, and all decimal serials including leading
   and all zeros. It does not manufacture a PT/LB/PA-only whitelist from the
   examples. The qualified biometric envelope admits 520,000,000 strings and
   the S historical envelope another 1,000,000. Acceptance is a lexical claim;
   complete series allocations and special/diplomatic/emergency/history
   coverage remain open. Bare uppercase ASCII is the qualified representation:
   no case folding, whitespace/separator cleanup, Unicode normalization or OCR
   repair is performed. The reviewed sources do not qualify a national checksum;
   an ICAO document-number check digit is never borrowed or appended.

6. **Independent expectations and issued-example risk.** The source-first independent
   builder covers every uppercase second letter, both P/L families, each decimal
   position, the separate S width, leading zeros, supported-mask widths,
   malformed positions/widths, case, Unicode, separators and bounded input.
   The official `PA1234567` example is illustrative; all other values are
   synthetic lexical constructions, with no real-holder claim. Actual absent-
   code RED preceded production. The builder imports no PHP/JS passport parser
   or Faker. No real passport dataset, personal lookup or government query was
   used. Issued-population rejection testing is unavailable here and remains
   an open personal-identifier false-negative risk, especially beyond the
   explicitly qualified FAQ families.

**Generation**

The **LEXICAL_ONLY** Faker draws P/L, then an A–Z second letter and seven decimal
digits, in that order: nine portable RNG draws. This samples the FAQ-supported
biometric lexical family, with the same explicit alphabet/allocation residual;
it claims no current 2026 issuance coverage. Historical S books parse but are
not generated. Thirty-two independent Python seed anchors precede production.
There is no qualified mapping from generated P/L series to the June 2026 model:
a parser-valid generated string may fall outside that model's actual numbering.
The release contract covers the documented FAQ families. Coverage of the June
2026 model remains an open validation and generation risk until the issuer
connects a numbering rule to that model.
Explicit seeds preserve global MT state; a null/omitted seed consumes the
established one global seed draw. The optional clock remains unread.

Generated strings guarantee no issuance, fictional holder, nonassignment,
reservation, uniqueness, authenticity, ownership, expiry or travel eligibility.
They may coincide with issued numbers. There is no lookup or allocation retry.

**Sensitive data, integrations and comparisons.**

String conversion and JSON return canonical text. Select the masked format for display. Explicit `value()`, `compact()` and Raw formatting disclose
exact strings. Canonical text is available through the ordinary value accessors. Successful local parsing proves no document
authenticity, issuance, holder identity or travel right.

The inspected stdnum-js 1.16.0 `src/ie/passport.ts`, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`6d4abfa5525990203cb45e99527457455bf679b0e02e5aed770eb1b885d08345`,
accepts two alphanumeric characters plus seven digits and normalizes selected
separators. Its Microsoft DLP/Wikipedia/FAQ references do not turn that broader
shape into issuing law. It omits the historical S family. This comparison
therefore remains PARTIAL and does not establish behavioral parity.

<a id="ie-vat-suffix-alphabet-and-contribution"></a>

## Irish VAT suffixes

Revenue's ROS *VIES Notes on Elements*, field Tradernumber (change of 26 June 2012), permits suffix characters `ABCDEFGHITWXZ`. The control position has a separate alphabet. Trailing whitespace is stripped, making the space alternative equivalent to an absent suffix. Both Revenue's expression and DG TAXUD FS-TIN v7.00 omit Y in the suffix position.

- With no suffix, or suffix A–I or W, compute and compare the check letter. A match earns checksum corroboration.
- T, X and Z have no published numeric contributions. All 23 otherwise permissible check letters pass for these suffixes and detection reports no checksum corroboration. The acceptance boundary is **UNSOURCED** (`ie-vat-suffix-contribution`).

[Irish VAT rules and authority evidence](#ie-vat-provenance)

[source-1]: https://revenue-ie.github.io/paye-employers-documentation/PIT3/data-items/PAYE%20Modernisation%20-%20Payroll%20Submission%20Request%20Data%20Items.pdf
[source-2]: https://www.revenue.ie/en/tax-professionals/tdm/stamp-duty/file-and-pay/chapter-03-tax-reference-numbers/tax-reference-numbers.pdf
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ireland-tin.pdf
[source-4]: https://www.revenue.ie/en/starting-a-business/registering-for-tax/what-is-a-tax-registration-number.aspx
[source-5]: https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf
