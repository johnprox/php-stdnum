# South Korea

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Korean business registration number](#kr-brn-provenance)
- [Korean ordinary M-family ePassports: original and next-generation numbers](#kr-passport-provenance)
- [Korean resident registration number](#kr-rrn-provenance)
- [South Korean postal code](#kr-postal-code-provenance)

<a id="kr-brn-provenance"></a>

## Korean business registration number

`kr.brn` · `Stdnum\KR\Brn`

**Encoded fields.** `prefix(): string` preserves the first three digits. The 2020 NTS guidance allocates a sequential code in the range 101–999 to newly opened businesses. The reader preserves values outside that range too. `categoryCode(): string` and `serialNumber(): string` return the next two and four digits, with zeros intact. `checkDigit(): string` returns the final 검증번호. The [NTS assignment FAQ, items 1–4](https://www.nts.go.kr/nts/na/ntt/selectNttInfo.do?mi=2448&nttSn=1386) calls the middle fields “개인 법인 구분코드(2자리)” and “일련번호코드(4자리)”. Treat the results as raw codes under that arrangement. Historical prefix use varies and no office, legal status or allocation is inferred.

**PARTIAL, 24 November 2026.** `kr.brn` recognizes the 사업자등록번호 issued by the competent district tax office for a business. The National Tax Service's jurisdiction sheet says “A Business Registration Number consists of 10 digits” and gives “XXX-XX-XXXXX”. The court's 13-digit Corporation Registration Number and the personal Resident Registration Number identify different registers even where they can serve as tax references. Tax, Company and Person facets cover business taxation of entities and individual operators. [NTS jurisdiction sheet §§I–III, May 2023](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/korea-tin.pdf), [NTS assignment rules](https://www.nts.go.kr/nts/na/ntt/selectNttInfo.do?mi=2448&nttSn=1386).

- **Ten decimal digits, bare or 3-2-5 with exact ASCII hyphens.** **SOURCED**. NTS names the field and prints “10자리(×××-××-×××××)”. Removing only the two prescribed hyphens yields the compact text. All zeros are significant. The e-government framework documents separate grouped and compact inputs. No surrounding whitespace or arbitrary separator is accepted.

- **Final numeric control.** **SOURCED** for its existence and position. NTS calls the one-position field 검증번호. **CORROBORATED `kr-brn-checksum`** for arithmetic. eGovFrame's `checkCompNumber` uses weights 1,3,7,1,3,7,1,3, 5 over positions 1–9. Add the tens digit of five times position 9. Position 10 is the negative sum modulo 10. NTS supplies the field definition, eGovFrame supplies government implementation guidance, and a separate public authority supplies a positive self-reported institutional BRN. An issuer technical derivation covering historical exceptions remains open. [eGovFrame guide](https://egovframe.go.kr/docs/5.0/common-component/elementary-technology/formatter-util/id-number-validation/), [pinned eGovFrame source, checkCompNumber only](https://raw.githubusercontent.com/eGovFramework/egovframe-common-components/f13bf51f44c6a11b968995768e94fa1d994c8c0a/src/main/java/egovframework/com/utl/fcc/service/EgovNumberCheckUtil.java), [Seoul Metropolitan Office of Education library](https://lib.sen.go.kr/lib/html.do?menu_idx=61).

- **Authority, business class and serial allocation.** **SOURCED** for contemporary NTS assignment guidance. Its 2020 FAQ describes new-business prefixes 101–999, two-digit category codes, and four-digit sequence 0001–9999. Government guidance identifies 81 as a for-profit head-office code. Older descriptions call the first three positions a tax-office identifier. **UNSOURCED `kr-brn-allocation`** for applying all contemporary ranges across historical registrations. A checksum-correct but unavailable prefix, entity class or serial can pass. The parser does not return a holder class or office name. [2024 government contact centre explanation citing NTS](https://www.110.go.kr/data/counselView.do?num=A01_659911), [historical Ministry of Economy and Finance report, §4.2.2](https://www.ksp.go.kr/api/file/download/16276?downloadFilename=The+Improvement+of+Tax+Policy+and+Tax+Administration+System+in+Egypt+%28English%29.pdf).

The NTS sheet distinguishes corporation and business registration certificates. The Seoul education library's institutional `102-83-01443` passes both the grouping and control. eGovFrame's usage illustration `3241243222` passes its argument to a method returning a boolean without stating that the result is true. The actual formula yields 8 for that body. The test therefore expects rejection. No issuer lookup or taxpayer corpus was used. One institutional specimen cannot exclude exceptional issued controls.

The **corporate-only Faker** fixes prefix 101 and for-profit head-office class 81. One inclusive draw in 1–9999 is left-padded to four positions, followed by the qualified control. Seed 42 produces `1018160111`. The clock is ignored. The generator covers a structural subset of the NTS formation ranges and can collide with an assigned identifier. It cannot produce evidence of an existing business or registration. Canonical text is available through the ordinary value accessors.

<a id="kr-passport-provenance"></a>

## Korean ordinary M-family ePassports: original and next-generation numbers

`kr.passport` · `Stdnum\KR\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**.
`kr.passport` / `Stdnum\KR\Passport` accepts exactly `M[0-9]{8}` or
`M[0-9]{3}[A-Z][0-9]{4}`, nine characters in either case. This qualifies the
ordinary M-family electronic representation, including the next-generation
transition. Earlier regional-prefix books, S/R series, diplomatic, official,
emergency and travel-certificate families remain unqualified. No width or
prefix is borrowed from their specimens or a data-loss-prevention recognizer.

The independently qualified **LEXICAL_ONLY** Faker constructs only the
next-generation family: fixed M, three decimal draws, one A–Z draw, then four
decimal draws. It does not claim current allocations or generate every
accepted historical representation. Significant zeros are preserved.

**Primary sources, identity and applicability.**

Actual publications were inspected on 17 November 2026.
No personal document query, holder dataset or invalid-document corpus is used.

1. **Ordinary M-family identity — SOURCED.** MOFA's
   [What is an electronic passport?](https://www.passport.go.kr/home/kor/contents.do?menuPos=59)
   identifies ordinary electronic passports and states
   **“일반 전자여권은 표지에 로고와 함께 여권번호가 M으로 시작합니다.”**
   It separately dates ordinary ePassport issuance to 25 August 2008, while
   official/diplomatic ePassports began on a different date. That separation
   prevents an M-only ordinary-number rule from being imported into those
   classes. The same page distinguishes the visual personal-data page from
   the MRZ and chip; this contract concerns the national passport number.
   A number alone does not prove that a document has a chip or is ordinary.

2. **Historical/current width and positions — SOURCED; exact uppercase ASCII
   representation — CORROBORATED.** MOFA's
   [next-generation comparison](https://www.passport.go.kr/home/kor/contents.do?menuPos=60)
   labels the columns **“종전 일반 전자여권”** and
   **“차세대 일반 전자여권”**. Its **“여권번호 체계 변경”** rule changes
   eight numeric positions to seven numeric positions and one English
   letter, illustrating **“M12345678 → M123 A 4567”**. The source states
   the digit/letter change; its example locates the letter between three
   and four decimals. Combining this express formation statement with the
   independently named M-family identity qualifies both positional grammars;
   the specimen is not used to invent a universal allocation domain.

The exact uppercase A–Z/ASCII-decimal envelope follows the published
   uppercase number-system comparison and the named ordinary M-prefix
   representation. Like jp.passport, this representation grades
   **CORROBORATED** (`kr-passport-uppercase-representation`), not a sourced
   exhaustive allocation alphabet. The MOFA comparison and identity page
   share one issuer lineage; their explicit digit/English-letter rule is
   the witness, not an independent library derivation. Lowercase is refused
   as noncanonical input, without asserting a different underlying document.

All A–Z letters are accepted in the inner letter position. The reviewed
   MOFA number-system, identity, transition and later-code publications and
   focused official searches did not supply a narrower exclusion alphabet.
   In particular, China's I/O exclusion is not a Korean rule. No I/O ban,
   upper allocation ceiling, zero ban or national checksum is invented.

3. **Next-generation launch — SOURCED.** MOFA's
   [11 November 2021 launch announcement](https://www.mofa.go.kr/www/brd/m_4080/view.do?seq=371764)
   names next-generation electronic passports for ordinary citizens and
   announces issuance from **21 December 2021**. The comparison source
   identifies the changed number system. These are generation boundaries,
   not information recoverable from a serial, nor a date check on parsing.

4. **Historical issuance overlapped — SOURCED.** MOFA's
   [10 November 2023 green-book announcement](https://www.mofa.go.kr/www/brd/m_4080/view.do?seq=374331)
   identifies the former ordinary green book and states that parallel
   issuance ran from **31 May 2022** until **10 November 2023 at 18:00 KST**,
   ending earlier than the initially planned 31 December 2024. The older
   numeric family therefore is not restricted to pre-December-2021 issue
   dates. The parser accepts both without a clock or inferred expiry check.
   A numbering shape cannot establish the actual issue date or validity.

5. **Later official change is a different field — SOURCED.** MOFA's
   [10 December 2025 type-code announcement](https://www.mofa.go.kr/www/brd/m_4080/view.do?seq=376757)
   identifies **“일반여권의 종류 코드”** and replaces PM/PS with PP from
   **16 December 2025**; it separately changes travel-certificate PT to PL.
   This concerns document type, not the assigned number. PP is not prepended
   to the national number, and the announcement supplies no new number
   grammar. Earlier books are not rejected because a later type code exists.

**Candidate decisions and independent vectors.**

| Rule or candidate | Grade and decision | Acceptance/rejection cost |
| --- | --- | --- |
| Ordinary M prefix and original eight-decimal body | SOURCED; accept the named electronic family | Other ordinary historical classes/series can be refused by this limited scope |
| M, three decimals, English letter, four decimals | SOURCED positions; accept the named next-generation representation | No allocation/population-completeness conclusion follows |
| Uppercase ASCII A–Z and decimal representation | CORROBORATED envelope; accept all canonical positions | Unallocated inner letters and all-zero bodies can pass; lowercase requires caller transcription policy |
| I/O exclusion, nonzero serial, checksum, office or date decoding | UNSOURCED; no rejecting rule adopted | Broader syntax retains allocation false positives |
| PP/PM/PS as number characters; resident registration or MRZ check digit | Rejected source-identity mismatch | Distinct data fields never qualify national-number arithmetic or length |
| S/R, regional pre-2008 and exceptional classes | UNSOURCED full domains; no additional grammar adopted | Genuine different-series documents can fail the bounded API |

The Faker uses eight draws in the stated order; seed 42 is **M648R1526**.
Its lexical domain contains 260,000,000 strings, versus 360,000,000 across
both accepted families, without claiming full finite-seed coverage. Explicit
seeds leave global MT unchanged, null uses its established single seed draw,
and the optional clock is ignored. Output is not an allocated, unallocated,
reserved-fictional, unique or currently issued document guarantee.

**Residual exposure, reality gap and privacy.**

**UNSOURCED residual (`kr-passport-allocation-history`):** full prefix,
allocation and exceptional/earlier-class histories remain unqualified after
the bounded searches above. This is not a claim that no further rules were
published. Accepted syntax may be unallocated or shared by a separately
issued document class. Out-of-scope genuine documents or transcription forms
can be refused. No personal-number existence oracle or issued-population
reality test was obtained; that missing reality test remains an explicit open
risk for rejecting rules. Source text alone cannot prove no false negatives.

No parsing or generation result proves issuance, authenticity, ownership,
identity, nationality, uniqueness, assignment, nonassignment, status, expiry
or travel eligibility. No resident registration number or adjacent MRZ
control is enforced. TD3 remains independent. String conversion and JSON return canonical text. Select the masked format for display.
Explicit `value()`, `compact()` and Raw presentation disclose the number.

<a id="kr-rrn-provenance"></a>

## Korean resident registration number

`kr.rrn` · `Stdnum\KR\Rrn`

**Encoded fields.** `encodedBirthDate(): DateTimeImmutable` returns the complete date at UTC midnight. `encodedSex(): EncodedSex` reads position seven. Under the [2024 civil-service manual, pp. 191–192](https://edu.gwd.go.kr/egf/bp/common/front/2263/download) the “주민등록번호” pairs are “1800년대 출생자 : 남자 9, 여자 0”, “1900년대 출생자 : 남자 1, 여자 2”, “2000년대 출생자 : 남자 3, 여자 4” (male then female, SOURCED). Both readings survive the suffix change. Neither determines citizenship or verifies passport placeholder data. Generation remains unavailable.

Thirteen digits with a citizen century code and a calendar birth date. New and changed RRNs can have a random suffix.

**Validation only.** No issuer-qualified general test population. Legacy suffix allocation and control coverage remain open.

**PARTIAL, validator only.** `kr.rrn` reads the 13-digit citizen resident registration number (주민등록번호). Municipal registration authorities assign it under the national resident-registration system. Korea names the “Resident Registration Number” as the individual's TIN and describes its representation as “13 digits (XXXXXX-XXXXXXX)”. This supports primary Person and additional Tax facets. A foreigner's registration number, BRN, corporation registration number and passport number each have a different issuing basis. [Korean jurisdiction TIN sheet, sections I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/korea-tin.pdf)

- **Width, date and separator.** **SOURCED.** The Resident Registration Act Enforcement Rule, article 2, says “주민등록번호는 생년월일ㆍ성별 등을 표시할 수 있는 13자리의 숫자로 부여한다.” The Gangwon civil-service manual, printed pp. 191–192, gives the order as two digits each for year, month and day, followed by a seven-digit group. Accept compact ASCII digits or one ASCII hyphen after digit six. Preserve leading zeros. [Enforcement Rule, art. 2](https://www.law.go.kr/LSW/lsInfoP.do?lsiSeq=267475), [2024 civil-service manual, pp. 191–192](https://edu.gwd.go.kr/egf/bp/common/front/2263/download).

- **Citizen century codes.** **SOURCED.** The manual's explicit pairs at position seven are 9/0 for births in the 1800s, 1/2 in the 1900s and 3/4 in the 2000s. The following sentence distinguishes the foreigner registration number under the Immigration Act. Validate the corresponding Gregorian date and future birth date policy against the reference civil day.

- **Issuance epochs.** **SOURCED.** The manual dates the switch from the 1968 twelve-digit number to 25 August 1975. The previous six-digit region plus six-digit personal group belongs to the retired register layout and falls outside this 13-digit contract. The same manual dates replacement of the regional suffix to 5 October 2020. A changed number retains the date and sex field while the responsible committee changes the last six digits. An older birth can therefore have a random suffix. [RRN Change Committee](https://rrncc.go.kr/frt/biz/contents/0000000104/getContents.do).

- **Historical suffix control.** **CORROBORATED** as historical comparator behavior. eGovFrame's named `checkJuminNumber` uses weights 2,3,4,5,6,7,8,9,2,3,4, 5 and compares the last digit with (11 − sum modulo 11) modulo 10. Its result for the manual's historic teaching diagram is 1 where the diagram prints 4. **UNSOURCED** for a universally rejecting suffix or allocation rule (`kr-rrn-legacy-suffix`). Modern policy explicitly allocates six random digits. Any six decimal digits can pass, including implausible historical combinations. [Pinned government eGovFrame utility](https://github.com/eGovFramework/egovframe-common-components/blob/f13bf51f44c6a11b968995768e94fa1d994c8c0a/src/main/java/egovframework/com/utl/fcc/service/EgovNumberCheckUtil.java).

The manual's diagram illustrates a hypothetical third registration at an unspecified office. Tests compare that diagram with single-digit suffix substitutions and synthetic examples covering all six century codes, leap centuries and the civil-day boundary. The teaching diagram has no designation as a distributable test identity. Article 37(1)(4) of the Resident Registration Act specifically penalizes transferring or distributing a program that makes false resident registration numbers. This is a distribution constraint on a public Faker for this exact identifier. Article 37(1)(1) separately addresses fabrication and use for proprietary gain. The contract remains validator-only. [National Law Information Center, article 37](https://www.law.go.kr/lsLinkCommonInfo.do?lsJoLnkSeq=1013761765)

The parser reports calendar corroboration only. String conversion and JSON return canonical text. Select the masked format for display. No personal-register query was made. Historical clerical errors, future century conventions and alternative transcriptions remain false-rejection risks. A successful parse establishes neither identity nor issuance, allocation, eligibility or tax registration.

<a id="kr-postal-code-provenance"></a>

## South Korean postal code

`kr.postal_code` · `Stdnum\KR\PostalCode`

5 contiguous ASCII digits

**Generation.** One inclusive integer 1000..8999, left padded to 5 digits

`kr.postal_code` represents Korea Post’s current 우편번호. The UPU Korea (Rep.) sheet labels the field “Postcode” and specifies “5 digits to the right of the locality name”. Korea Post identifies the present scheme as “국가기초구역번호(5자리)”, the five-digit state basic district number. Its examples include 06043, 06129 and 06028. The UPU gives 30114 for Korea Post. **SOURCED** for five contiguous decimal positions, including a leading zero. The first three positions identify an administrative area, followed by two sequence digits. All ordinary presentations preserve the five digits. [Korea Post, current structure and examples](https://www.koreapost.go.kr/kpost/subIndex/208.do?pSiteIdx=125) · [UPU Korea sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/korEn.pdf)

**Period and generation.** Korea Post’s introduction notice abolished the previous six-digit system effective 1 August 2015. Historical codes with or without a hyphen are outside the contract. Korea Post’s earlier five-digit scheme introduced in 1970 also had a different basis. A matching width cannot identify vintage. The current operator prefix table supplies a generation subset, the Seoul prefixes 01–08. A single draw from 1000–8999 is padded to five digits. That subset constrains generation only. Administrative allocations and the blank cells in the distribution table are unsuitable as permanent rules, so parsing checks neither district membership nor delivery. [Korea Post, revision history and allocations](https://www.koreapost.go.kr/kpost/subIndex/208.do?pSiteIdx=125) · [Korea Post, announcement of the new postal code](https://koreapost.go.kr/user/bbs/eng/236/4399/bbsDataView/100004556.do)
