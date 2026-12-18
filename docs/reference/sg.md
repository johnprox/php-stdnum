# Singapore

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Singapore Foreign Identification Number](#sg-fin-provenance)
- [Singapore National Registration Identity Card number](#sg-nric-provenance)
- [Singapore ordinary E- and K-series BioPass numbers](#sg-passport-provenance)
- [Singapore postal code](#sg-postal-code-provenance)
- [Singapore Unique Entity Number](#sg-uen-provenance)

<a id="sg-fin-provenance"></a>

## Singapore Foreign Identification Number

**Series and serial.** The [Singapore TIN sheet][source-1] identifies “NRIC/FIN - #0000000@” and describes a “7-digit serial number”. Read `seriesCode(): string` for the uppercase F, G or M and `serialNumber(): string` for the seven digits, including any leading zeros. `controlLetter(): string` returns position 9, described as a “checksum alphabet”. The letter is unverified. A series introduction year cannot date a particular assignment or establish immigration status. The generator exclusion is unchanged.

`sg.fin` · `Stdnum\SG\Fin`

F, G or M, seven decimal digits and a terminal Latin letter. ASCII case folds to uppercase.

**Validation only.** The exact per-series letter domain and calculation remain unqualified for implementation.

**PARTIAL, validator only.** ICA defines a FIN as a “unique 9-character alpha-numeric identification number” for foreigners with long-term immigration passes issued by ICA or the Ministry of Manpower. Individual pass types include employment and student passes. The identifier has its own Registry entry alongside the citizen/permanent-resident NRIC. The personal TIN description names the FIN, supporting the additional Tax facet. [ICA, IC Number and FIN](https://ask.gov.sg/ica/questions/clqety23q00433k36gpo1tijn), [Singapore jurisdiction TIN description, sections I–II][source-1]

- **Three series and serial.** **SOURCED.** ICA describes the new M series as “followed by seven digits and a checksum letter”, following the F/G format. F started before 2000 and G from 2000. ICA introduced M on 1 January 2022 and retained existing F and G assignments. MOM's DormWatch specification accepts all three. Input is contiguous ASCII. Letters fold to uppercase, and serial zeros remain significant. Age, issue date, status and pass expiry cannot be recovered from this validation. The older IRAS filing layout lists F/G only and would exclude the later M series. [ICA, M FIN series](https://www.ica.gov.sg/about-ica/news-and-publications/media-room/new-m-fin-series-to-be-introduced-from-1-january-2022), [MOM DormWatch guide, p. 11](https://www.mom.gov.sg/-/media/mom/documents/foreign-manpower/dormwatch/user-guide-dormwatch.pdf), [IRAS donation records][source-2].

- **Terminal alphabet and equation.** **SOURCED** for an alphabetic control position. **UNSOURCED** for rejecting individual letters, weights, lookup tables, offsets and serial ranges across F/G/M. IRAS describes the designated algorithm as available for purchase. ICA's M-series teaching example has terminal B. It establishes a lexical example, with no claim of an assigned pass or a verified equation. A–Z is accepted, so incorrect controls and unallocated numbers can pass. [ICA, M FIN series](https://www.ica.gov.sg/about-ica/news-and-publications/media-room/new-m-fin-series-to-be-introduced-from-1-january-2022), [IRAS specification, §2.1][source-2].

Myinfo has a shared NRIC/FIN field, with pass type and pass status supplied separately. Its test accounts serve Myinfo verification and can change. They do not establish a reproducible generator domain for general use. This contract exposes no Faker. Neither ICA nor MOM was queried about a person. Older undocumented forms, issuance, legal presence and current entitlement remain unverified. [Singpass personal data catalogue][source-3], [Myinfo test personas][source-4]

PDPC's advisory extends national-identifier safeguards to FINs. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. [PDPC advisory guidelines](https://www.pdpc.gov.sg/-/media/Files/PDPC/PDF-Files/Advisory-Guidelines/Advisory-Guidelines-for-NRIC-Numbers---310818.pdf)

Keep `sg.fin` validator-only for the first stable release. Singpass limits its changeable personas to Myinfo data retrieval and verification. Open Government Products records importing the Myinfo personas into its MIT-licensed MockPass server. The software licence supplies no separate authorisation for importing those upstream account identifiers into a general FIN fixture pool. Reopen for a stable, explicitly test-designated FIN population within a documented F/G/M series, with rights for open-source distribution and independently checked spellings. [Singpass usage notes][source-4] · [MockPass import provenance](https://github.com/opengovsg/mockpass/commit/a87dbd0a1e96fda6fb87439a96af5d94e629469e)

<a id="sg-nric-provenance"></a>

## Singapore National Registration Identity Card number

**Series and serial.** The [Singapore TIN sheet][source-1] identifies “NRIC/FIN - #0000000@” and describes a “7-digit serial number”. Read `seriesCode(): string` for the uppercase S or T and `serialNumber(): string` for the seven digits, including any leading zeros. `controlLetter(): string` returns position 9, described as a “checksum alphabet”. The letter is unverified. The older NRIC series includes assignments with no birth-year digits. Do not derive a birth date or age. The generator exclusion is unchanged.

`sg.nric` · `Stdnum\SG\Nric`

S or T, seven decimal digits and a terminal Latin letter. ASCII case folds to uppercase.

**Validation only.** The exact per-series letter domain and calculation remain unqualified for implementation.

**PARTIAL, validator only.** ICA defines the NRIC number as a “9-character alpha-numeric identification number” issued to Singapore citizens and permanent residents. The FIN is issued in a separate immigration context. Singpass reports either identifier in its shared `uinfin` attribute. IRAS names the NRIC as an individual tax identifier, which supports the additional Tax facet. The number alone establishes neither citizenship nor age. [ICA, IC Number and FIN](https://ask.gov.sg/ica/questions/clqety23q00433k36gpo1tijn), [Singpass personal data catalogue][source-3], [Singapore jurisdiction TIN description, sections I–II][source-1]

- **Prefix, serial and control position.** **SOURCED.** IRAS specifies “Valid NRIC as SNNNNNNNC or TNNNNNNNC”. The jurisdiction sheet identifies the seven decimal serial positions and the final checksum letter. It associates S with births before 2000 and T with births from 2000. Both series are accepted at every call date. The public grammar is contiguous ASCII, with input letters folded to uppercase. Leading serial zeros remain significant. Other prefixes, widths, internal punctuation and masked input fail. [IRAS donation records, detail field 3][source-2], [Singapore jurisdiction TIN description][source-1].

- **Check equation and allocation.** **UNSOURCED** for a universal suffix table, arithmetic or rejecting serial ranges. IRAS directs applicants to purchase the validation algorithm from the Ministry of Home Affairs. Singpass supplies an example of partial display. Neither example letters nor a third-party implementation establish allocation or the whole assignment table. Any A–Z suffix passes this envelope, including incorrect control letters. [IRAS specification, §2.1][source-2], [Singpass catalogue][source-3].

The public Myinfo test personas serve Myinfo retrieval and verification flows only. Singpass warns that the profiles may change and advises against hardcoding them. No stable public generation series or control calculation was independently qualified. Tests use synthetic inputs and the Singpass documentation’s masking example. No individual existence check was available in this qualification. Issuance, current status and the full historical population remain unverified. [Myinfo testing instructions][source-4]

String conversion and JSON return canonical text. Select the masked format for display. PDPC addresses restricted collection and retention, and the government advises against using the number, in whole or part, to authenticate an individual. [PDPC advisory guidelines](https://www.pdpc.gov.sg/-/media/Files/PDPC/PDF-Files/Advisory-Guidelines/Advisory-Guidelines-for-NRIC-Numbers---310818.pdf), [MDDI, responsible use of NRIC numbers](https://www.mddi.gov.sg/newsroom/responsible-use-of-nric-numbers-across-public-and-private-sectors/)

Keep `sg.nric` validator-only for the first stable release. Singpass limits its changeable personas to Myinfo data retrieval and verification. Open Government Products records importing the Myinfo personas into its MIT-licensed MockPass server. The software licence supplies no separate authorisation for importing those upstream account identifiers into a general NRIC fixture pool. Reopen for a stable, explicitly test-designated NRIC population within a documented S/T series, with rights for open-source distribution and independently checked spellings. [Singpass usage notes][source-4] · [MockPass import provenance](https://github.com/opengovsg/mockpass/commit/a87dbd0a1e96fda6fb87439a96af5d94e629469e)

<a id="sg-passport-provenance"></a>

## Singapore ordinary E- and K-series BioPass numbers

`sg.passport` · `Stdnum\SG\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `sg.passport` accepts nine
ASCII characters matching `[EK][0-9]{7}[A-Z]`. The seven numeric positions
retain leading zeros. The LEXICAL_ONLY Faker uses the 2006 ordinary E series,
draws seven decimal digits in order, then draws one uppercase letter.

**Assigned field and generations.**

- **Pre-biometric.** PRADO dates its 96-page ordinary book to approximately
  11 April 2003 and records a change to a shorter booklet in April 2005.
  ICA's March 2006 BioPass announcement explains that the preceding system used
  the holder's NRIC number as the passport number. This historical use does
  not establish a complete visual-field syntax across the 2003 and 2005
  editions or all ages. Those books remain outside the E/K contract.
  [PRADO 03001](https://www.consilium.europa.eu/prado/en/SGP-AO-03001/index.html),
  [ICA, March 2006, Annex on BioPass](https://www.nas.gov.sg/archivesonline/data/pdfdoc/20060331995.pdf).
- **2006 ordinary E series.** ICA's public introduction notice, paragraph
  11(a), identifies the book inventory control number as the assigned
  passport number, then specifies “The Ordinary BioPass number will begin
  with a prefix 'E', followed by 7 digits and ending with an alphabet.”
  PRADO records 15 August 2006 for the ordinary book, the public launch date
  in the Singapore High Commission's notice. Diplomatic, official and
  trial issue have different scope. The archived original retains paragraph 11(a).
  The live historical URL now redirects to the general media room.
  [ICA introduction, archived §11(a)](https://web.archive.org/web/20260811054749id_/https://www.ica.gov.sg/news-and-publications/newsroom/media-release/827),
  [High Commission](https://wellington.mfa.gov.sg/mission-updates/press-200608-1-15-aug-2006/),
  [PRADO 04001](https://www.consilium.europa.eu/prado/en/SGP-AO-04001/index.html).
- **2017 ordinary K series.** ICA's October 2017 release covers applications
  received from 21 October, with collection from 30 October. Annex A, p. 3,
  shows an official SPECIMEN with `K0000000E` at “Passport No”. The “National
  ID No” field has a different value. The lower MRZ repeats the passport
  number immediately before the separate digit 4. PRADO's ordinary 05001
  record gives “Composition: ANNNNNNNA” under numbering on the integrated
  biodata card. ICA's April 2019 trial notice expressly identifies K as a
  passport-number prefix for holders of qualifying passports issued after
  1 January 2018. The trial date describes eligibility. It does not date the
  introduction of K or require K on every new book.
  [ICA release and Annex A](https://www.nas.gov.sg/archivesonline/data/pdfdoc/20171026007/News%20Release_26%20Oct%202017_BioPass.pdf),
  [PRADO 05001](https://www.consilium.europa.eu/prado/en/SGP-AO-05001/index.html),
  [ICA trial, §5](https://www.ica.gov.sg/about-ica/news-and-publications/media-room/contactless-breeze-through-immigration-clearance-trial-at-tuas-checkpoint).
- **Later issue.** ICA announced a ten-year validity period for passports
  requested from 1 October 2021 by citizens aged 16 or older. Its 2025 reply
  about retrieving prior passport numbers explains how successive books are
  identified. Neither notice adds a prefix or character constraint. The
  ordinary PRADO catalogue reviewed in November 2026 still lists the 2003,
  2006 and 2017 models. FINs, SG Arrival Card declarations, application
  references and historic passport-number endorsements identify different
  fields. PRADO version numbers identify catalogue models.
  [ICA validity change](https://www.ica.gov.sg/about-ica/news-and-publications/media-room/singapore-passports-with-increased-validity-period-of-10-years-from-october-2021),
  [ICA 2025 reply](https://www.ica.gov.sg/about-ica/news-and-publications/media-room/response-to--include-all-previous-passport-numbers-in-new-passport--%28the-straits-times-6-may-2025%29),
  [PRADO ordinary catalogue](https://www.consilium.europa.eu/prado/en/prado-documents/sgp/A/O/docs-per-type.html).

**Rule grades and costs.**

- **Ordinary E prefix, seven digits and final letter.** SOURCED, `sg-passport-biopass-e`, for ICA's 2006 issue description. The uppercase ASCII display convention is corroborated by the ordinary BioPass material and the PRADO position notation.

- **Ordinary K prefix and the same nine positions.** CORROBORATED, `sg-passport-k-series`. ICA identifies the series and visual field. The Belgian examiners' PRADO composition explicitly describes every position. Neither establishes the allocation of suffix letters.

- **E, seven decimal draws and one A–Z draw.** SOURCED as a lexical family by ICA's independent E-series description. The implementation makes no checksum or suffix-distribution claim. Neither K nor a personal number is generated.

- **Complete history and allocation.** UNSOURCED, `sg-passport-allocation-history`. Authentic numbers from the NRIC era or additional series can be refused. Arbitrary, coincident, unallocated or otherwise unusable numbers can match.

No personal-passport population oracle was used. The final letter is part of
the visual number. Offline validation and generation establish no issuance,
authenticity, assignment, nonassignment, uniqueness, identity, status, expiry
or travel eligibility. An MRZ control belongs to the separate TD3 contract.

<a id="sg-postal-code-provenance"></a>

## Singapore postal code

`sg.postal_code` · `Stdnum\SG\PostalCode`

`sg.postal_code` represents SingPost’s six-digit postal code. The UPU Singapore sheet labels the field “Postcode” and specifies “6 digits to the right of the locality”. The first two digits are the sector and the last four identify a delivery point. Its examples include SingPost’s 408600, 546080 and 308215. SingPost dates the six-digit system to 1 September 1995. The previous four-digit system is outside the current contract. **SOURCED** for six contiguous decimal positions. Compact and separated text preserve all six positions, including any leading zero. [UPU Singapore sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sgpEn.pdf) · [SingPost, postal code history](https://philately.singpost.com/en/explore-stamps/postal-code)

**Generation and limits.** A single draw from 0–999999 is padded to six digits. The sector is an allocation field. A residential-sector range ending at 82 would exclude the Immigration & Checkpoints Authority’s published airport P.O. box code 918141. Building, floor and unit fields are separate from the postal code. The structural profile has no assignment check and can accept unused sectors or delivery points. [ICA, Air Checkpoints](https://www.ica.gov.sg/about-ica/about-us/our-checkpoints)

<a id="sg-uen-provenance"></a>

## Singapore Unique Entity Number

`sg.uen` · `Stdnum\SG\Uen`

**Encoded fields.** `variant(): Stdnum\SG\UenVariant` distinguishes the `Business`, `LocalCompany` and `OtherEntity` layouts in [LTA circular VRL/02/2020, p. 1](https://onemotoring.lta.gov.sg/content/dam/onemotoring/pdf/Circulars%20to%20ESAs/2020/VRL_02_2020.pdf). The circular identifies the “Unique Entity Number (UEN)” and specifies “PQ = Entity-type”. `entityTypeCode(): ?string` returns the two PQ characters only for `OtherEntity`. `controlLetter(): string` returns the final letter without checking its calculation.

`yearDigits(): ?string` is `null` for `Business`. For `LocalCompany` it preserves all four digits, even `0000`. The [IRAS jurisdiction sheet, §II][source-1] describes YYYY as a year. The LTA circular calls it the year of issuance. For `OtherEntity` it expands R, S and T to 18, 19 and 20 respectively under LTA note 3, then appends the two year digits. For example, S99 yields `1999`. This reading describes the encoding only. It cannot establish a plausible year, actual allocation or date of incorporation.

ACRA and other issuing-agency UEN formats with an opaque check letter.

**PARTIAL, 24 November 2026.** `sg.uen` recognizes the compact Unique Entity Number (UEN) used across Singapore government agencies. ACRA issues it to registered businesses, local companies and certain other entity classes. Other designated agencies issue UENs for their classes. The Ministry of Finance's 2008 transition retained existing business and local-company registration numbers, with new UENs for the other categories. The UEN took effect on 1 January 2009. Singapore's jurisdiction sheet distinguishes “UEN – Business (ROB)”, “UEN – Local Company (ROC)” and “UEN – Others”. IRAS confirms “The company's tax reference number is its Unique Entity Number (UEN)”. The registered Company and Tax facets describe these uses. [MOF rollout and Annexes B/E](https://www.mof.gov.sg/news-resources/newsroom/unique-entity-number-brings-convenience-to-entities/), [Singapore jurisdiction sheet, sections I–II][source-1], [IRAS corporate tax reference](https://www.iras.gov.sg/digital-services/companies-tax-agents/check-statuses-relating-to-corporate-income-tax).

- **Eight digits and A–Z.** **SOURCED** ACRA business representation. MOF Annex E specifies “nnnnnnnnX” and illustrates `12345678A`.

- **Nine digits and A–Z.** **SOURCED** local company representation. The first four digits preserve the year field. The LTA receiving circular gives the more specific issuance-year reading. MOF specifies “yyyynnnnnX” and illustrates `199012345X`. No complete historical year or serial allocation is enforced.

- **R, S or T, two digits, a letter, a letter or digit, four digits, and a letter.** **SOURCED** other-entity field widths, year and check-letter roles. MOF gives “TyyPQnnnnX” and `T08LL1234A`. The jurisdiction sheet confirms S and T. **CORROBORATED `sg-uen-other-layout`** for the full positional alphabet. LTA's table explicitly allows a digit for Q and explains R/S/T as the 18/19/20 century markers. BCA repeats that definition. They describe the same government format and do not constitute independent issuance corpora. LTA supplies the illustration `T09LL0001B`.

All three preserve significant zeros. No blanks, punctuation, Unicode folding or case normalization is applied. The enumerated widths and fixed field locations may exclude unqualified future forms. The receiving sources define the R historical representation, without establishing which R-series numbers were allocated. [MOF Annex E](https://isomer-user-content.by.gov.sg/153/17ee6a09-7414-4e9b-ada9-3e6d9a01840e/annexe060808.pdf), [LTA circular VRL/02/2020](https://onemotoring.lta.gov.sg/content/dam/onemotoring/pdf/Circulars%20to%20ESAs/2020/VRL_02_2020.pdf), [BCA Site Management Data Standards v1.1](https://isomer-user-content.by.gov.sg/338/64c1c9ba-5cce-4571-b0b0-fbd1838e900a/site-mgmt-data-standards-v1-1.pdf).

**UNSOURCED `sg-uen-check-letter` and allocation residual.** The MOF annex, ACRA's SUN guidance, IRAS's jurisdiction sheet and LTA/BCA descriptions identify the final check letter. None of those texts establishes the arithmetic and alphabets for all three branches. ACRA says the prefix and suffix are system-generated. All 26 suffixes are accepted for a fixed valid body, including incorrect controls, as are unassigned serials and class/year combinations. The PHP matcher also accepts year-shaped digits beyond the actual allocation period. [ACRA special UEN examples and selection rules](https://www.acra.gov.sg/resources/guides-forms/applying-for-special-uen/).

The jurisdiction sheet includes F-prefixed, zero- or space-padded foreign-company ROC representations in its tax-reporting table. MOF's UEN programme places foreign companies in the new other-entity category, and IRAS illustrates a foreign company's UEN as `T08FC1234A`. Qualification of the F-prefixed keys as actual issued UENs remains open. ITR, ASGD, NRIC and FIN have separate identities. ACRA's SUN examples include one nine-character `18LL1222N` alongside multiple T-prefixed ten-character LLP examples. That isolated discrepancy remains a potential false-negative exposure and supplies no rule for admitting shortened LLP numbers. The published examples were read without looking up an entity or collecting a register dataset. Matching establishes no registration, status or holder identity. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

ACRA’s nine-character business (ROB) form with eight decimal places and an opaque uppercase check letter. Draw 0–99999999, pad to eight places, then draw one A–Z letter by offset 0–25. All serials and letter choices are synthetic. Company-year, other-agency and special UEN assignments are outside the subset. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/singapore-tin.pdf
[source-2]: https://www.iras.gov.sg/media/docs/default-source/uploadedfiles/pdf/file-specification-in-text.pdf
[source-3]: https://docs.developer.singpass.gov.sg/docs/data-catalog-myinfo/catalog/personal
[source-4]: https://docs.developer.singpass.gov.sg/docs/testing/myinfo-test-personas
