# Taiwan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Taiwan national identification number](#tw-natid-provenance)
- [Taiwan ordinary passport numbers in the 3-series](#tw-passport-provenance)
- [Taiwan postal code](#tw-zip-code-provenance)
- [Taiwan unified business number (UBN/BAN)](#tw-ubn-provenance)
- [Taiwanese individual Tax Code](#tw-tax-code-provenance)
- [Taiwanese UI number for foreign nationals](#tw-ui-provenance)

<a id="tw-natid-provenance"></a>

## Taiwan national identification number

**Encoded fields.** The [government data standard](https://schema.gov.tw/lists/167) names “國民身分證統一編號” and specifies “第2碼編碼：1為男性、2為女性”. For this ten-position layout, `regionCode(): string` returns the first letter. `encodedSex(): EncodedSex` reads 1 as male and 2 as female. [Interior Ministry plan, printed p. 3, Table 3](https://law.fsc.gov.tw/Download.ashx?FileID=18535&id=GL002821&type=LAW) labels the third position “身分碼” and positions 4–9 “流水號”. Read these as `categoryCode(): string` and `serialNumber(): string`. The [sex requirement](api.md#comparing-personal-fields) compares the encoded indication only. These fields cannot establish residence, nationality or a person's present status. Generation stays within the B12 profile.

`tw.natid` · `Stdnum\TW\Natid`

**PARTIAL**, with a structural Faker for one standard profile. Stable ID `tw.natid`, facets Person and Tax.

- **Identity and spelling.** **SOURCED.** Interior Ministry regulations, article 3, name “國民身分證統一編號” and specify “共計十碼” (ten positions). Article 4 assigns numbers through household registration offices. The government data standard and Interior Ministry Table 3 specify an uppercase ASCII letter A–Z, second position 1 or 2, and eight further digits. Keep all digits including zeros and accept the compact spelling. Tax residents with this document use the same number for CRS. [Interior Ministry, articles 3–5, October 2024][source-1], [government data standard](https://schema.gov.tw/lists/167), [Interior Ministry numbering comparison, printed p. 3, Table 3](https://law.fsc.gov.tw/Download.ashx?FileID=18535&id=GL002821&type=LAW), [CRS individual form, footnote 1][source-2].

- **Standard control.** **SOURCED.** Finance Ministry attachment 6 names “國民身分證統一編號檢查方法”. For A through Z the corresponding values are 10, 11, 12, 13, 14, 15, 16, 17, 34, 18, 19, 20, 21, 22, 35, 23, 24, 25, 26, 27, 28, 29, 32, 30, 31, 33. Weight the tens by 1, units by 9, then positions 2–9 by 8 down to 1. A standard control completes a multiple of ten. [Executive Yuan Gazette, 11 December 2023, attachment 6][source-3].

- **Documented exceptions.** **SOURCED.** The same Gazette, chapter 2 section 2, detailed file review item 7, instructs filers to enter flag A if the logical check fails but the number matches the actual identity card or household booklet. Article 6 prescribes administrative correction for wrong or duplicate assignments. The offline parser therefore accepts every decimal control on a conforming input. It cannot distinguish a transcription error from a documented assignment error and reports no checksum corroboration. [Gazette, chapter 2 section 2, printed pp. 6–7][source-3], [Interior Ministry article 6][source-1].

- **History and allocation.** **SOURCED** for the existence of older nine-position numbers under article 4. **UNSOURCED** for their complete grammar and controls and exhaustive allocation (`tw-natid-history-allocation`). This contract covers the ten-position number. It can reject an old register entry and accept an unused sequence. The 1965 card redesign introduced the unified numbering system. [Interior Ministry article 4][source-1], [Taiwan Historica, national identity card history](https://www.th.gov.tw/Epaper_Content/236/9774/).

The Faker fixes the first three positions to B12, the start of the Gazette's arithmetic example. Table 3 gives positions 4–9 as six decimal serial positions. A single seeded draw from 0 through 999999 is padded to six digits. B contributes zero modulo ten, and positions 2–3 contribute 22. The generator applies the standard control to this published structure. A seed of 42 yields `B126011032`. No allocation, nonassignment, uniqueness or personal characteristics are established. There is no personal existence oracle in the tests.

Taiwan's resident Unified ID Number has separately issued old and new forms. The UBN/BAN belongs to businesses. The citizen number has no alias for either. The Personal Data Protection Act, article 2, expressly includes the national identification card number within personal data. The encoded fields above describe the number and do not verify its holder. [National Immigration Agency comparison](https://www.immigration.gov.tw/5382/5385/12162/238449/382804/), [Personal Data Protection Act](https://law.moj.gov.tw/ENG/LawClass/LawAll.aspx?pcode=I0050021)

<a id="tw-passport-provenance"></a>

## Taiwan ordinary passport numbers in the 3-series

`tw.passport` · `Stdnum\TW\Passport`

**PARTIAL / FORMAT_ONLY, reviewed 24 November 2026.** `tw.passport` accepts
`3[0-9]{8}` as nine ASCII characters. Its LEXICAL_ONLY Faker fixes the 3 and
draws eight decimal digits. Each zero in the suffix occupies one position.

**Field and corroboration.**

The Ministry of Foreign Affairs' *Enforcement Rules of the Passport Act*,
article 11, lists the data-page entries “一、護照號碼。” (passport number) and
“有戶籍者之國民身分證統一編號” (national identity number for a
national with household registration in Taiwan). The National Immigration
Agency illustrates ordinary books held by nationals with and without
household registration. It distinguishes the holders by the separate
personal ID field. An absent ID, the data-page code TWN and the TD3 check
digit add no characters to the assigned passport number. The validator
infers no household registration from a serial.
[MOFA rules, art. 11, amended 9 May 2025](https://www.boca.gov.tw/cp-211-4273-a354f-1.html),
[NIA carrier guide, 28 April 2020, chapter 2, pictures 2 and 8](https://www.immigration.gov.tw/media/55249/immigration-reference-guide-for-civil-carriers.pdf).

- **Initial 3, eight ASCII decimal positions, fixed width.** **CORROBORATED**, `tw-passport-ordinary-three-series`. The Ministry of Digital Affairs' personal-data standard explicitly names “護照號碼 / Passport No.” and specifies “普通護照號碼：3開頭+8位數字” (ordinary passport number starts with 3, followed by eight digits). Its class-specific note also lists D for diplomatic, F for official and a separate G class. The table gives no MOFA authorship or adoption. Independently, BOCA's January 2021 draw displays nine-digit numbers beginning with 36 under 護照號碼, separately from application numbers and national IDs. The examples witness the series and decimal display. They do not prescribe the second digit. [Government data standard](https://schema.gov.tw/lists/167), [MOFA draw results, first column](https://www.boca.gov.tw/dl-2491-efd62d8b904141699e9d53e66b29647b.html).

- **Fixed 3 and eight independent decimal draws.** **CORROBORATED** for lexical generation from the named government field and BOCA assignment evidence. The issuer's results witness preserved zeros. The generator models no serial distribution, allocated range, checksum, or reserved test block.

- **All editions and allocations.** **UNSOURCED**, `tw-passport-allocation-history`. The government field gives no effective date or issuance schedule. The issuer's 2003 series below contradicts universal coverage. Complete numbering by edition, overseas issuer or holder category remains open.

**Edition boundaries.**

- In July 2003 MOFA announced a nine-digit **21-series** starting number for
  the new TAIWAN-cover passport. It reserved the first hundred numbers for
  a draw. PRADO dates TWN-AO-01002 to 31 August 2003. Its 1 March 2004
  TWN-AO-02001 was an overseas-only ordinary book with a sticker biodata
  page. Neither an initial allocation nor the model code specifies every
  possible position on the 2004 book. Genuine earlier numbers can fall
  outside the implemented family.
  [MOFA announcement](https://www.mofa.gov.tw/News_Content.aspx?n=96&s=69646&sms=74),
  [PRADO ordinary catalogue](https://www.consilium.europa.eu/prado/en/prado-documents/twn/A/O/docs-per-type.html),
  [2004 overseas book](https://www.consilium.europa.eu/prado/en/TWN-AO-02001/index.html).
- MOFA launched the first e-passport on 29 December 2008. PRADO's second
  generation entries are dated 25 December 2017 and 1 January 2018. The
  latter corrects a page-five printing anomaly. MOFA records reissue of
  sticker-corrected books from 5 February 2018. Security numbering on a
  repeated page and demonstration serials in guides do not establish each
  edition's allocation. No complete per-edition rule was found for the
  printed number on those books.
  [MOFA first generation](https://www.mofa.gov.tw/News_Content.aspx?n=96&s=71594&sms=74),
  [PRADO 2017](https://www.consilium.europa.eu/prado/en/TWN-AO-04001/index.html),
  [PRADO 2018](https://www.consilium.europa.eu/prado/en/TWN-AO-04002/index.html),
  [MOFA reissue](https://www.mofa.gov.tw/News_Content.aspx?n=99&s=78156&sms=77).
- MOFA changed the cover on 11 January 2021 and retained the interior and
  security design. Its draw supplies the 3-series reality witness. On
  16 May 2023 overseas missions began issuing a new non-chip, short-validity
  emergency-return book. Its similar appearance supplies no serial rule.
  [BOCA 2021 edition](https://www.boca.gov.tw/dl-2492-de661bed621e470dbbf897b3bf3bd247.html),
  [BOCA 2023 overseas book](https://www.boca.gov.tw/dl-3933-067c5123e12f4ec2bb18bedfb91b13f9.html).

Unallocated numbers and unrelated nine-digit references can match. Numbers
from other real series can be refused. No population existence oracle was
used. Validation and generation establish no issuance, allocation,
nonassignment, uniqueness, authenticity, identity, status, expiry or travel
eligibility.

<a id="tw-zip-code-provenance"></a>

## Taiwan postal code

`tw.zip_code` · `Stdnum\TW\ZipCode`

**Accepted for the complete current code.** `tw.zip_code` represents Chunghwa Post’s 郵遞區號. Its domestic FAQ asks “Should the zip code be 3 or 6 digits?” and answers “6 digits. The current system is a 3+3 digit system.” The operator uses three administrative-area digits followed by three delivery digits, including special values for post-office boxes and military mail. It gives 115000 as a military routing example. Its domestic postage booklet, printed p. 43, shows 106409 for Chunghwa Post in horizontal text and a preprinted hyphen between the two groups of three boxes on the vertical envelope. **SOURCED** for six digits, optional grouping after the third digit and significant zeroes. Raw is six ASCII digits. Separated presentation is `106-409`. [Chunghwa Post, domestic writing FAQ](https://www.post.gov.tw/post/internet/U_english2/index.jsp?ID=3509010116&PreRowDatas=10&faq_kind_sn=226&lang=ENGLISH&topage=1) · [Chunghwa Post, May 2026 booklet, appendix III](https://www.post.gov.tw/post/download/%E9%83%B5%E4%BB%B6%E8%B3%87%E8%B2%BB%E5%B0%8F%E5%86%8A%281150511%E7%89%88%29.pdf)

**Transition and limits.** The operator’s entry 109-21 records the 3 March 2020 change from 3+2 to 3+3. Only the first three digits carried forward unchanged. The booklet still uses the three-digit prefix for sorting and bulk-mail discount bundles. A Taiwan Intellectual Property Office filing notice allowed 3-, 5- and 6-digit application fields in July 2020. The validator requires a complete present-day postal code. It excludes abbreviated district identifiers and former full five-digit codes, with no inference that mail using a shorter form would be refused. There is no algorithm to append a delivery suffix from these sources. [Chunghwa Post, entry 109-21](https://www.post.gov.tw/post/FileCenter/post_ww2/Bulletin_File/files/1400578703219/0687B228-ECBE-4670-94E0-1F7B88282093.pdf) · [TIPO, electronic application update, p. 2](https://www.tipo.gov.tw/wSite/public/Attachment/0/f1747809012636.pdf)

**Generation.** One integer in 100000–999999 yields a six-position synthetic value. The nonzero generator prefix reflects the administrative prefixes in the booklet’s appendix IX. It is a generation subset. Parsing neither embeds that allocation table nor equates a district with a specific street or delivery route. [Chunghwa Post, May 2026 booklet, appendices III and IX](https://www.post.gov.tw/post/download/%E9%83%B5%E4%BB%B6%E8%B3%87%E8%B2%BB%E5%B0%8F%E5%86%8A%281150511%E7%89%88%29.pdf)

<a id="tw-ubn-provenance"></a>

## Taiwan unified business number (UBN/BAN)

`tw.ubn` · `Stdnum\TW\Ubn`

**PASS for offline structure.** `tw.ubn` covers the single eight-digit 營利事業統一編號 allocated to businesses and withholding units. The Ministry of Finance's Fiscal Information Agency (FIA) names the field and explains “營利事業統一編號（下稱統一編號）供營利事業及扣繳單位配號使用”. The government data standard translates the same Chinese field as Business Administration Number, and the Ministry of Health's implementation guide labels the organization field Unified Business number. The competent tax authorities allocate the number, which also appears on business registration documents. The register facets are Company and Tax. A natural person's national ID or resident certificate, and the serial identifying an individual invoice, are separate fields. [FIA notice](https://www.fia.gov.tw/singlehtml/3?cntId=c4d9cff38c8642ef8872774ee9987283), [government data standard](https://schema.gov.tw/en/news/content/91), [TW Core organization field](https://twcore.mohw.gov.tw/ig/twcore/Organization-org-co-example.html), [tax-authority assignment in the official registration requirements](https://tad.tycg.gov.tw/Law/Detail/40f0a3bd-0ae3-4c11-b296-a76600dcd93c).

- **Eight compact decimal digits.** **SOURCED.** The Ministry's business-tax media specification defines the “Business Administration Number (BAN): 8-digit number”. The government schema models the value as a string. The FIA's leading-zero examples retain all eight digits. Compare the compact ASCII field exactly. [Ministry of Finance technical specification](https://law-out.mof.gov.tw/EngLawContent.aspx?id=20547).

- **Weighted control.** **SOURCED.** FIA's worked specification uses positional weights 1, 2, 1, 2, 1, 2, 4, 1. Add the decimal digits of each product and then sum the contributions. An ordinary case passes when this sum is divisible by five. If position seven is 7, the issuer allows either 0 or 1 for that position's contribution. Both outcomes must be considered. [FIA's five-page algorithm and worked examples](https://www.fia.gov.tw/download/ff9c37611e9e46dab952676d24dc0b67).

- **Historical/current transition.** **SOURCED.** The former rule required divisibility by ten, with the same seventh-position alternatives. FIA asked implementers to switch by 31 March 2023 and later confirmed gradual release of additional numbers from December 2023. The five-divisor rule accepts the full previous control domain. Requiring a ten-divisible result caused actual point-of-sale refusals. [FIA transition notice](https://www.fia.gov.tw/singlehtml/3?cntId=c4d9cff38c8642ef8872774ee9987283), [FIA report and test values](https://www.fia.gov.tw/singlehtml/3?cntId=4246ca18578e45deaa884285d6863d41).

- **Prefixes, reservations and issuance.** **UNSOURCED all-period allocation** (`tw-ubn-allocation`). The FIA specification and government data standard describe the control domain. The electronic-invoice QR specification uses `00000000` in the buyer field for an ordinary consumer. Eight zeroes satisfy the stand-alone arithmetic. Application code reading that invoice field must interpret the documented sentinel. A universal allocation whitelist or historical issue sequence was not established. Accepting the structural domain can admit placeholders or unallocated numbers. [Electronic-invoice QR specification, chapter 2](https://www.einvoice.nat.gov.tw/static/ptl/ein_upload/attachments/1575448081679_0.pdf).

FIA's worked positives include `04595257`, `04595252`, `10458574`, `10458575` and `10458570`. The Ministry of Finance reports its own assigned number as `03732303`, which passes. The TW Core example organization labels the field correctly, but its illustrative `06100268` has sum 22 and fails the issuer's control. That example supplies terminology only. No business or personal database was queried. [Ministry of Finance's institutional number](https://www.mof.gov.tw/singlehtml/979b54e408fb499eae3c1d9efe978868?cntId=b65c44bdc66c44119ff427904c6d38ca), [TW Core example](https://twcore.mohw.gov.tw/ig/twcore/Organization-org-co-example.html).

**Faker.** A single uniform draw in 100,000–9,999,999 supplies the seven-digit body, left-padded where needed. This deliberately avoids the lowest range including the all-zero body. Choose the 0–4 check digit that satisfies the ordinary modulo-five equation, using the zero contribution for a seventh-position 7. Other valid suffixes remain accepted by the parser. Seed 42 gives `60509271` regardless of the clock. Generated output can coincide with an issued identifier. String conversion and JSON return canonical text. Select the masked format for display.

<a id="tw-tax-code-provenance"></a>

## Taiwanese individual Tax Code

`tw.tax_code` · `Stdnum\TW\TaxCode`

**Encoded fields.** `dateCode(): string` preserves YYMMDD or YYYYMMDD. `encodedBirthDate(): ?DateTimeImmutable` returns the full date at UTC midnight for ten characters. Seven digits, including all generated examples, give null. The [Ministry’s “Tax Code” § II.3](https://www.mof.gov.tw/eng/download/16968) specifies “the last two numbers of the individuals’ birth year” versus “date of birth (yyyymmdd)”. The code does not confirm the claimant's name or qualification for either route.

A leading 9 and six birth-date digits (YYMMDD), or eight birth-date digits (YYYYMMDD) and two passport-name letters. Canonical letters are uppercase.

**PARTIAL.** The Republic of China Ministry of Finance lists “Tax Code (for individuals who do not acquire UI Number)” and explains that qualifying taxpayers “can produce Tax Codes themselves as their TINs”. This fiscal identifier is available to individuals who have neither a National ID Card Number nor a UI Number. Those two separate identifiers also serve as TINs for their holders. Businesses have a separate BAN. The Tax and Person facets reflect the purpose and holder of the Tax Code. [Ministry of Finance jurisdiction sheet, §§ I–III](https://www.mof.gov.tw/eng/download/16968) · [Ministry publication index, updated 29 April 2026](https://www.mof.gov.tw/eng/singlehtml/264?cntId=81940)

- **Mainland China area.** **SOURCED.** Section II.3(1) specifies seven decimal positions. A constant 9 precedes the last two birth-year digits, two-digit month and two-digit day. Leading zeros in year, month and day are significant. The year suffix must admit the date in a Gregorian century. For example, 00 can admit 29 February. Century and age are unresolved. [MOF, § II.3](https://www.mof.gov.tw/eng/download/16968).

- **Other individuals.** **SOURCED.** Section II.3(2) specifies eight Gregorian birth-date digits in year-month-day order followed by the first two alphabetic letters of the passport name. Chunghwa Post’s bilingual CRS form specifies the English name as printed. The parser accepts the 26 ASCII letters in either case and returns uppercase. It preserves the four year digits. A full birth date must exist and fall on or before the reference civil day under Deterministic generation and time. The name itself and the order of names in the passport cannot be verified from this field. [MOF, § II.3](https://www.mof.gov.tw/eng/download/16968) · [CRS-I form, p. 2 n. 1][source-2] · [Future birth dates](../development/architecture.md#deterministic-generation-and-time).

- **Presentation and controls.** **SOURCED** compact forms. The component widths occupy all seven or ten positions. There is no check digit in either layout. The CRS-I form gives one worked example per form. Both are included as official illustrations in the fixtures. Case folding is a local input convenience. The complete grammar gives no basis to test tax status, holder eligibility, passport possession or uniqueness. [MOF, §§ II.3 and III.3](https://www.mof.gov.tw/eng/download/16968) · [CRS-I form, p. 2][source-2].

- **Historical reach.** The two routes appear in the July 2021 ministry PDF still linked in April 2026, and in the January 2023 reporting form. The UI Number’s 2021 transition concerns a separately issued NIA identity. **UNSOURCED** for any earlier changeover or alternative Tax Code generation. The parser has no issuance-date cutoff. Historical spellings outside these two forms can be missed. [MOF publication](https://www.mof.gov.tw/eng/download/16968) · [UI Number](tw.md#tw-ui-provenance).

An erroneous date or name can still describe a syntactically possible person. The short form can coincide for every holder sharing a birth date within the same century. The self-construction rule is conditional on the actual holder’s tax circumstances and, for the longer form, passport-name evidence. Neither publication establishes a range reserved for fictional taxpayers. The two worked examples establish the reporting shapes. Taxpayer or passport-holder reality checks were unavailable within the permitted scope. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

MOF mainland-area self-composed field 9 followed by YYMMDD from 1985. The passport-name branch and actual taxpayer eligibility are outside generation. One draw from 0 through 364 selects a date in 1985. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="tw-ui-provenance"></a>

## Taiwanese UI number for foreign nationals

**Encoded fields.** The [Interior Ministry plan, printed pp. 2–3, Tables 1–2](https://law.fsc.gov.tw/Download.ashx?FileID=18535&id=GL002821&type=LAW) compares the “外來人口統一證號” layouts. Both begin with a region letter (`regionCode(): string`). Under “性別” the old layout pairs A/B and C/D in male/female order. The new rule reads “8為男性，9為女性”. `encodedSex(): EncodedSex` supports [sex comparisons](api.md#comparing-personal-fields) on either form. Before the 2021 change, `categoryCode(): ?string` returns null and `serialNumber(): string` preserves positions 3–9. The new layout has a separate category digit at position 3 and a six-digit serial at 4–9. The fields describe the numbering scheme only. They cannot establish a holder's identity, nationality, residence or immigration status. Generation retains the A90 profile.

`tw.ui` · `Stdnum\TW\Ui`

**PARTIAL**, with a structural Faker for the current A90 profile. `tw.ui` (`TW\Ui`) identifies the National Immigration Agency’s “UI No. for Foreign Nationals”. The scheme includes foreigners, nationals without household registration, people of the mainland area, and residents of Hong Kong and Macao. It covers numbers given to visitors as well as residents. The issuing identity is distinct from the household-registration national ID and the business UBN. Tax filings use an assigned UI number in the income recipient's field, giving the Person and Tax facets. [NIA policy][source-4], [Finance Gazette, chapter 2 §1, field 6][source-3]

- **Old and new layouts.** **SOURCED.** The NIA diagram labels the first letter A–Z. For numbers issued through 1 January 2021 the second letter is A, B, C or D. From 2 January 2021 the second position is 8 or 9. Both forms end in eight ASCII digits. A new number's third position is a category and positions 4–9 are a serial. The tenth position is a control in each form. All leading zeros and the original generation are preserved. The NIA's transition envisages old numbers ceasing use on 1 January 2031. No offline old-to-new conversion or cutoff is applied to historical records. [NIA illustrated leaflet, p. 1–2](https://yleni.mohw.gov.tw/files/%E6%96%B0%E5%BC%8F%E8%AD%89%E8%99%9F%E4%BB%8B%E7%B4%B9%E4%B8%AD%E6%96%87.pdf), [NIA transition policy][source-4].

- **Ordinary controls.** **SOURCED.** Gazette attachment 6 explicitly names the old “舊式統一證號檢查方法”. Attachment 6-1 names the new “新式統一證號編碼方式及檢查方法”. Map the first letter using the attachment 6 table, including I=34, O=35, W=32 and Z=33. Multiply its tens by one and its units by nine. For the second position use the units of the letter's table value (old) or its decimal value (new). Weight positions 2–9 by 8 down to 1. The ordinary final digit completes a multiple of ten. [Finance Gazette, attachments 6 and 6-1][source-3].

- **Documentary exception.** **SOURCED.** In chapter 2 §1, field 6(3) requires the UI shape and explicitly references both attachments. Field 15 flag A allows a failed logic check after verification against the physical residence or travel certificate. The NIA's diagram itself labels the fictional old example `AD00000016`, for which the ordinary calculation yields 4. The illustrated new number `A900000016` satisfies its control. The examples illustrate the layouts. A visual example cannot determine whether a given number was assigned or corrected. [Gazette, chapter 2 §1 pp. 17–18][source-3], [NIA leaflet](https://yleni.mohw.gov.tw/files/%E6%96%B0%E5%BC%8F%E8%AD%89%E8%99%9F%E4%BB%8B%E7%B4%B9%E4%B8%AD%E6%96%87.pdf).

- **Allocations.** **UNSOURCED** for individual allocations and an exhaustive catalogue of exceptional assignments (`tw-ui-allocation`). Rejecting ordinary-check failures can exclude a documented number. Admitting every decimal control also admits mistakes. Exact compact syntax excludes punctuated or lowercase transcriptions. [NIA policy][source-4].

The parser retains both generations and declares no checksum corroboration. The Faker fixes the NIA example's A90 prefix and draws the six decimal serial positions once. For the ordinary control, A contributes one and 9 contributes 72. Seed 42 yields `A906011031`. The generator establishes structural consistency only. Eligibility, current holder attributes, allocation, nonassignment and replacement status cannot be verified from the number. The assigned-person reality check is open. String conversion and JSON return canonical text. Select the masked format for display.

[source-1]: https://law.moj.gov.tw/LawClass/LawAll.aspx?PCode=D0030030
[source-2]: https://www.post.gov.tw/post/download/ECM00030_202301.pdf
[source-3]: https://gazette.nat.gov.tw/EG_FileManager/eguploadpub/eg029234/ch04/type2/gov30/num6/images/Eg01.pdf
[source-4]: https://www.immigration.gov.tw/5475/5478/6928/313557/313559/243320/cp_news
