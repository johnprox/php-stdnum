# China

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [China postal code](#cn-postal-code-provenance)
- [Chinese Resident Identity Card number](#cn-ric-provenance)
- [Chinese Unified Social Credit Code](#cn-uscc-provenance)
- [Mainland Chinese ordinary passports: G, original E and E-letter generations](#cn-passport-provenance)

<a id="cn-postal-code-provenance"></a>

## China postal code

`cn.postal_code` · `Stdnum\CN\PostalCode`

`cn.postal_code` represents China Post’s 邮政编码. The UPU China sheet labels the field “Postcode” and specifies “6 digits to the left of the province name”. Its address specimens print the digits contiguously in both Chinese and romanized addresses. It gives 027212 in Inner Mongolia and 100808 for China Post itself. The Chinese Foreign Ministry lists 010098 for the Inner Mongolia foreign affairs office. **SOURCED** for six decimal positions and significant leading zeros. Compact, raw and separated presentations use that same string. [UPU China sheet, pp. 1–3](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/chnEn.pdf) · [Chinese consulate, official foreign-affairs office addresses](https://lyon.china-consulate.gov.cn/chn/lsfw/zfygfljgxx/202311/t20231120_11183863.htm)

**Generation and limits.** A single draw from 0–999999 is padded to six digits. A syntactically accepted value can be unallocated. The UPU specifies 999077 and 999078 for mail *from China* to Hong Kong and Macao. That directional convention does not establish domestic postal systems for either destination. The selector carries no Hong Kong, Macao or Taiwan alias and performs no address or prefix lookup. [UPU general addressing issues, single-postcode table](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

<a id="cn-ric-provenance"></a>

## Chinese Resident Identity Card number

**Related fields.** [Fuzhou’s ordinary upgrade](../guide/asia-and-africa.md#historical-records) adds 19 and a check character to the fifteen-digit layout. `toRic18()` requires a matching year and reference day. Other centuries and exceptional transitions require independent records.

`cn.ric` · `Stdnum\CN\Ric`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

**Encoded fields.** `addressCode(): string` preserves the six registration digits. Their historical definition varies. They establish neither current residence nor an allocated district. `dateCode(): string` returns YYMMDD for 15 digits and YYYYMMDD for 18 positions. Only the latter supplies a full date at UTC midnight. `encodedBirthDate(): ?DateTimeImmutable` returns null for the earlier spelling. `encodedSex(): EncodedSex` reads the parity of the three-digit sequence on either layout. [GB 11643-1999 §§5.1–5.1.3][source-1] names “公民身份号码”, defines “八位数字出生日期码” and specifies “顺序码的奇数分配给男性，偶数分配给女性” (odd sequence male, even female). For the first-generation 15-digit number the [Beijing Public Security Bureau, 2 October 2024](https://gaj.beijing.gov.cn/xxfb/jwbd/202410/t20241002_3911265.html) identifies the three digits after the date (“一代身份证出生日期后的三位数”) and describes “男单女双”. This CORROBORATED historical reading is independent of the missing century. The 1989 standard was unavailable for direct comparison.

Both the current compact 18-position citizen number and its historical 15-digit representation preserve the original generation.

**PARTIAL.** `cn.ric` (`CN\Ric`) covers the citizen identification number associated with the mainland Resident Identity Card and the earlier fifteen-digit card number. Person and Tax apply. The public-security authorities administer the number. Article 3 of the Resident Identity Card Law names the field “公民身份号码”. State Taxation Administration announcement 59 of 2018, section II, identifies this same number as the tax identifier for a person who has one. [Resident Identity Card Law](https://jjjcz.mee.gov.cn/djfg/gjflfg/fl/201110/t20111001_444437.html), [State Council decision](https://www.ningchengxian.gov.cn/jczwgk/jczwgk_zfbm/jczwgk_gaj/jczwgk_gaj_hjgl/jczwgk_gaj_hjgl_ssqk/202411/t20241104_2450315.html), [tax notice](https://www.chinatax.gov.cn/n810219/n810744/n3752930/n3752974/c3963416/content.html)

- **Current compact spelling.** **SOURCED.** GB 11643-1999 §§5.1–5.2 specifies six decimal address positions, eight for the full birth date, three for the sequence and one control. It requires adjacent fields without spaces. The standard took effect on 1 July 1999. The national rollout began on 1 October. Keep all zeros. [GB 11643-1999][source-1], [SAMR register](https://std.samr.gov.cn/gb/search/gbDetailed?id=71F772D75D5FD3A7E05397BE0A0AB82A), [Beijing public-security history](https://gaj.beijing.gov.cn/xxfb/jwbd/201912/t20191220_1367149.html).

- **Full birth date.** **SOURCED.** Section 5.1.2 identifies year, month and day. Validate the Gregorian date and apply the library's nonfuture birth rule at the caller's reference civil day. Accept the nineteenth century as illustrated by Annex A. No minimum birth year or assumed current holder attributes. [GB 11643-1999][source-1].

- **Control.** **SOURCED for eighteen characters only.** Section 5.1.4 names “MOD 11-2”. Count positions from zero at the right. The complete weighted sum with powers of two is congruent to one modulo eleven. Use uppercase X for ten. Annexes A and B independently illustrate a decimal digit and X. [GB 11643-1999][source-1].

- **Historical spelling.** **SOURCED.** The Beijing Public Security Bureau records the fifteen-digit form, a two-digit birth year and the three-digit series after the date. The revised standard's foreword records the change from six to eight date positions and removal of the centenarian series rule. Preserve the original six address digits, YYMMDD and three serial digits. There is no control. Check month and day only to the precision the year suffix supports. A suffix of 00 does not establish whether its century was a leap year. The parser leaves the century unresolved and never adds 19. The physical first-generation cards ceased use on 1 January 2013. [Public-security retrospective](https://gaj.beijing.gov.cn/xxfb/jwbd/202410/t20241002_3911265.html), [standard foreword][source-1], [law, art. 23](https://jjjcz.mee.gov.cn/djfg/gjflfg/fl/201110/t20111001_444437.html).

- **Address and sequence assignments.** **UNSOURCED** for exhaustive code membership over time (`cn-ric-allocation`). GB 11643 §5.1.1 refers to the county-level administrative division at household registration and §5.1.3 defines a serial within the area/date. The old and new standard differ on the address definition. An undated allocation table can reject an issued number. All syntactically matching address and sequence fields pass, including unallocated values. [GB 11643-1999][source-1].

String conversion and JSON return canonical text. Select the masked format for display. Canonical text is available through the ordinary value accessors. The fifteen-digit profile supplies neither a checksum nor a fully resolved birth date, so detection advertises no common corroboration. The fixtures use synthetic bodies. An assigned-person reality check remains open. GB 11643's encoding examples do not define a test allocation domain across registration districts and issuance dates.

**Native generation.** Pass `birthDate: DateTimeImmutable` and `sex: Stdnum\Semantic\EncodedSex` independently or together. They follow `seed` and `now` in the signature. Dates outside the range fail before seeding. Both supplied fields read back exactly.

Current 18-position GB 11643 spelling with Annex A.1 address 110105, full nonfuture birth date, positive three-digit sequence and a MOD 11-2 control. Draw a day offset from 1800-01-01 through the earlier of the written civil day and 2099-12-31, inclusive. An explicit birthDate replaces that draw. Draw a three-digit sequence from 001 through 999, restricted to odd for EncodedSex::Male or even for EncodedSex::Female when requested. MOD 11-2 control represented by 0–9 or X. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="cn-uscc-provenance"></a>

## Chinese Unified Social Credit Code

`cn.uscc` · `Stdnum\CN\Uscc`

The GB 32100-2015 fields are available as `registrationDepartmentCode(): string`, `categoryCode(): string`, `registrationAreaCode(): string` and `organizationCode(): string`. The area is the registering authority’s code (登记管理机关行政区划码). The nine-character organization code includes its own control. `checkCharacter(): string` reads the separate outer control in position 18. Parsing verifies both controls. The methods preserve the fields without assigning labels, validating allocations or locating the organization.

**PARTIAL, 24 November 2026.** `cn.uscc` validates the 18-character 统一社会信用代码 assigned to legal entities and other organizations. Registration departments issue the code. The national code centre coordinates allocation. The Company and Tax facets describe its organizational and taxpayer-register uses. Individuals' personal TINs, pre-reform 15-digit TINs, separate tax-office numbers and the stand-alone nine-character organization code have different identities. The State Taxation Administration states “实体的纳税人识别号即统一社会信用代码。” [Management measures, articles 3–10](https://www.sac.gov.cn/xxgk/flfg/art/2026/art_d346959a589f40f6a60a30baee5a8f3d.html), [SAT taxpayer identification guide, pp. 4–5](https://www.chinatax.gov.cn/download/ssxxjhzt/china.pdf), [China's jurisdiction sheet](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/china-tin.pdf).

- **Width, alphabet and fields.** **SOURCED.** GB 32100-2015 §4.1 specifies “统一代码由十八位的阿拉伯数字或大写英文字母（不使用I、O、Z、S、V）组成”. Positions 1–2 identify issuer and category, 3–8 contain six decimal administrative-area digits, 9–17 carry the subject identifier and 18 carries the outer check. The code uses compact uppercase ASCII. Leading and internal zeros are significant. [National standard catalogue](https://openstd.samr.gov.cn/bzgk/std/newGbInfo?hcno=24691C25985C1073D3A7C85629378AC0), [national standard, Annexes A and B](https://www.shandan.gov.cn/zfxxgk/fdzdgknr/qtfdxx/shzz/202402/W020240220405892314500.pdf).

- **Embedded control at position 17.** **SOURCED.** GB 32100 §4.2.4 expressly requires “按照GB 11714编码” for the nine-character subject identifier. GB 11714-1997 §2.1.2 gives the control formula and normative Annex A maps the eight body characters to ordinary base-36 values. Its weights in order are 3, 7, 9, 10, 5, 8, 4, 2. The control is the negative sum modulo 11, with 10 rendered X and zero rendered 0. The aviation standard corroborates the arithmetic for its own internal range. Its PDY range imposes no USCC restriction. [GB 11714 catalogue](https://openstd.samr.gov.cn/bzgk/std/newGbInfo?hcno=D4FCCBF166BB7DDD95236DC211E660BF), [GB 11714 document, nonissuer-hosted copy](https://file4.foodmate.net/foodvip/biaozhun/2021/GB11714-1997.pdf), [CAAC MH/T 0037-2012 §4.2 and Annex B](https://www.caac.gov.cn/XXGK/XXGK/BZGF/HYBZ/201707/P020170727583425275929.pdf).

- **Final control at position 18.** **SOURCED.** GB 32100 §4.2.5 and Annex A assign values 0–30 in `0123456789ABCDEFGHJKLMNPQRTUWXY` order. Multiply the first 17 values by successive powers of three modulo 31, starting at one. Encode the negative sum modulo 31 in the same alphabet. Annex B's worked example has sum 1640, remainder 28 and check 3. [GB 32100-2015](https://www.shandan.gov.cn/zfxxgk/fdzdgknr/qtfdxx/shzz/202402/W020240220405892314500.pdf).

- **Issuer/category pair, geographical and organization allocation.** **UNSOURCED all-period allocation residual `cn-uscc-allocation`.** The April 2016 amendment expanded the 2015 issuer and class tables. Project 20260042-Q-469 proposes further changes including G, J and Q. The parser retains the standard character alphabet and six-digit area field. It may admit unallocated issuer/category pairs, defunct or invented areas, and unavailable subject ranges. An edition-specific table applied to every period could exclude issued numbers. [Amendment 1](https://www.pudong.gov.cn/tjj_tzgg/20240102/772918/22407ef571b140ffbd38c900f9fa97fa.pdf), [revision project and proposed changes](https://std.samr.gov.cn/gb/search/gbDetailedCNF?id=44294722365CED5AE06397BE0A0A5C5A).

GB 32100 took effect on 1 October 2015. The standard's Annex B specimen `91350100M000100Y43` exercises both controls. Hunan University's finance office also publishes its certificate's USCC and the separate former tax number. Both controls accept the university's reported USCC. The bounded evidence does not establish coverage of every historical allocation or exceptional issuance. No register query ran. [Hunan University finance office](https://jcc.hnu.edu.cn/info/1025/1843.htm).

The **corporate Faker** uses the enterprise branch and area illustrated by the standard (`91350100`), then draws eight independent decimal subject-body digits and computes both controls. Seed 42 gives `9135010064861526X6`. The clock is ignored. This is a synthetic structural subset. A sample may coincide with an assigned code and conveys no ownership, registration or active status. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical disclosure preserves every character.

<a id="cn-passport-provenance"></a>

## Mainland Chinese ordinary passports: G, original E and E-letter generations

`cn.passport` · `Stdnum\CN\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**.
`cn.passport` / `Stdnum\CN\Passport` accepts exactly `G[0-9]{8}`,
`E[0-9]{8}`, or `E[A-HJ-NP-Z][0-9]{7}`. Each representation is nine
characters. Prefix letters and significant zeros remain exact; no whitespace,
separator, case or Unicode repair is performed. The ordinary mainland scope
does not qualify Hong Kong/Macao passports, permits, diplomatic, service,
service-ordinary, emergency or other travel documents, nor all archival books.

The independently qualified **LEXICAL_ONLY** Faker constructs the 2017
E-letter family only: fixed E, one draw over `ABCDEFGHJKLMNPQRSTUVWXYZ`,
then seven separate decimal draws. Historical families are accepted without
being generated. A representation does not establish generation or class.

**Sources, identity and generation boundaries.**

The following actual issuing-authority publications were inspected on
17 November 2026. No holder lookup or personal corpus is used.

1. **Ordinary mainland identity, widths and positions — SOURCED.** The
   National Immigration Administration's
   [26 December 2019 handbook, section 1](https://www.nia.gov.cn/n741440/n741547/c1197066/content.html)
   names the identifier **“中华人民共和国普通护照”** and says
   **“中华人民共和国普通护照颁发给前往外国定居、探亲、学习、就业、旅行、从事商务活动等非公务原因出国的公民。”**
   Its number explanation identifies the original electronic family as
   **“E”+8位阿拉伯数字**, the earlier ordinary family as
   **“G”+8位阿拉伯数字**, and the changed electronic number as E, a second
   English letter excluding I/O, and seven Arabic digits, still nine in all.
   This is the national document number, not a resident identity number,
   application reference, MRZ control or another document's coding rules.

The handbook dates electronic ordinary passports to 2012, the original
   E-plus-eight family to before April 2017, and the new rule to
   **5 April 2017**. It describes G as the earlier ordinary generation;
   that description is not a claim that all older Chinese documents used G.
   The wording before April does not resolve every issuance transition day.
   Both historical representations remain accepted without an inferred
   validity or expiry cutoff. No birth, issue or expiry date is decoded.

2. **Exact second-letter alphabet — SOURCED.** The NIA Information Science
   and Technology Department's
   [1 August 2019 number-system response](https://www.nia.gov.cn/Enquiry/publish/showQuestion.jsp?MZ=x9Z0%2F6XaXiAszPHNVt77XA%3D%3D)
   explicitly identifies **“中国公民电子普通护照号码共9位”** and specifies
   **“前缀字母E+1位英文字母（A-Z，其中 I、O 除外）+7 位阿拉伯数字”**,
   effective 5 April 2017. Thus the second position admits all 24 uppercase
   A–Z letters except I/O; the exclusion applies to that position only.
   Decimal fields admit ASCII 0–9 in the exact representation, including
   significant leading zeros. No compulsory EA-only or currently allocated
   prefix restriction follows from a sequential issuing process.

3. **Later official change search and current corroboration — SOURCED.**
   The same NIA department's
   [26 October 2026 response on passport typography](https://www.nia.gov.cn/Enquiry/publish/showQuestion.jsp?MZ=Wx13arvb8muKR0MEQHY4DA%3D%3D)
   identifies **“2017版中国普通护照”**, keeps E, excludes I/O in the second
   English-letter position, and confirms decimal positions three onward
   and a nine-character total. It also distinguishes the old numeric second
   position. The actual response and its date were inspected; a crawl date
   is not treated as publication evidence. This supplies a later official
   check rather than assuming the 2019 handbook describes every 2026 change.
   Focused NIA/issuer searches for later numbering changes found no supported
   additional ordinary-number family. Future changes remain an open boundary.
   These three sources share the NIA lineage, not three independent witnesses.

4. **Separate documents and controls.** The handbook separately numbers
   mainland permits for Hong Kong/Macao and Taiwan, Hong Kong/Macao residents'
   mainland permits and Taiwan residents' mainland permits. Their C/L/T/H/M
   prefixes, replacement counters and personal lifelong numbering do not
   transfer to ordinary passports. HK/Macao ordinary passports are outside
   this mainland contract. No national checksum is sourced or enforced;
   the standalone national number does not include the following ICAO check
   digit. The existing TD3 parser handles complete MRZs independently.

**Per-rule grades, candidate decisions and independent vectors.**

| Rule or candidate | Grade and decision | Acceptance/rejection cost |
| --- | --- | --- |
| G/E plus eight decimals; nine-character width and positions | SOURCED; accept the handbook's historical families | Other historical shapes remain unqualified, and an accepted historical shape says nothing about present validity |
| E plus A–Z excluding I/O plus seven decimals | SOURCED; accept the 2017 family and reject wrong positions/I/O | Issuer formation is known; population-complete rejection evidence is absent |
| Significant zeros and every decimal tail digit | SOURCED representation; preserve, without allocation inference | Unallocated/all-zero serials can pass |
| EA-only, serial nonzero, sequence ceilings, office/date/checksum rules | UNSOURCED; no rejecting rule adopted | Accepting broader syntactic combinations leaves allocation false positives |
| Other classes, all pre-G history and future numbering | UNSOURCED; no additional grammar adopted | Genuine out-of-scope documents can fail this bounded API |

The Faker uses eight local draws in the specified order. Seed 42 is
**EQ4861526**. The generated lexical domain has 240,000,000 strings; the
three accepted families together admit 440,000,000. Neither cardinality
asserts finite-seed coverage, allocation or a reserved fictional namespace.
Explicit seeds leave global MT unchanged; null consumes the established
single global seed draw; the optional clock is ignored.

**Residual exposure and privacy.**

**UNSOURCED residual (`cn-passport-allocation-history`):** authoritative
allocations, exceptional/archival classes and later changed grammars remain
unqualified after the bounded primary search above. This is not a claim that
further production rules have never been published. No personal-number
existence oracle or issued-population reality test was obtained. That missing
reality test remains an explicit open risk for rejecting rules; documents
alone cannot establish freedom from false negatives. Accepted syntax can
be unassigned or shared by a separately issued document class.

Parsing or generation proves no issuance, authenticity, ownership, identity,
nationality, uniqueness, assignment, nonassignment, status, expiry or travel
eligibility. String conversion and JSON return canonical text. Select the masked format for display.

[source-1]: https://zjw.beijing.gov.cn/Portals/0/zhuanti/fazhan/%E8%BA%AB%E4%BB%BD%E8%AF%81GB11643-1999.pdf
