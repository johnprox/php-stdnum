# Russia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Russian international passport numbers: series plus number](#ru-passport-provenance)
- [Russian postcode](#ru-postcode-provenance)
- [Russian primary state registration number (OGRN)](#ru-ogrn-provenance)
- [Russian taxpayer identification number (ИНН)](#ru-inn-provenance)

<a id="ru-passport-provenance"></a>

## Russian international passport numbers: series plus number

`ru.passport` · `Stdnum\RU\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY** contract for the exact
nine-decimal representation of Russian international passport series plus number:
`[0-9]{9}`. The acquired Interior Ministry regulations separately cover electronic
and non-electronic international passports. Their nine-digit construction is
**SOURCED**; the unrestricted ASCII lexical envelope is **CORROBORATED**
(`ru-passport-international-lexical-envelope`) because complete series allocation,
zero restrictions, exceptional families and history have not been qualified.

This is not the internal Russian passport. No domestic region, year, series or
other internal-passport rule is imported. There is no normalization, whitespace
removal or numeric cast; every leading zero is retained. The independent
**LEXICAL_ONLY** Faker constructs illustrative series `62` followed by seven
decimal draws. It does not certify that series as compulsory, current, allocated
or exclusive to a physical document generation or class.

**Exact sources, identity and acquisition.**

Official municipal MFC
hosts publish the authority-authored regulatory texts; original central
publication retrieval was attempted but timed out. That acquisition limit is
recorded, not concealed by treating the central original as obtained.

1. **Electronic international passport, separately sourced.** Ministry of Internal
   Affairs Order 996 of 31 December 2019, registered 27 February 2020, No. 57627,
   regulates passports identifying Russian citizens **outside** Russian territory
   and containing an electronic information carrier. Its title names
   “паспортов гражданина Российской Федерации, удостоверяющих личность гражданина
   Российской Федерации за пределами территории Российской Федерации”.
   [The Dubna municipal MFC's actual RTF](https://mfc-dubna.ru/wp-content/uploads/2021/11/prikaz-mvd-rossii-ot-31-dekabrya-2019-g-n-996-ob-utverzhdenii-administrativnogo-regl.rtf)
   was obtained through its [regulations catalogue](https://mfc-dubna.ru/regulations/):
   3,357,519 bytes, SHA-256
   `7f702d9661b8a01694d3f7994df81a22711c234ea509bcba229048ef580b01ad`.
   Annex 9, section 16.1.2, expressly says the complete series and number are
   recorded together: “Записывается серия и номер единым 9-значным числом”.
   Its illustration maps series 62, number 1234567 to `621234567`. The next
   position, 10, is a separate MRZ check digit. The nine-character rule comes
   from this explicit complete-number instruction, not the mere capacity of
   the MRZ field.

2. **Non-electronic international passport, separately sourced.** Ministry of
   Internal Affairs Order 186 of 31 March 2021, registered 19 May 2021,
   No. 63515, likewise identifies passports for citizens outside Russian
   territory; it is not an internal-passport regulation. The
   [Dubna MFC RTF](https://mfc-dubna.ru/wp-content/uploads/2021/11/prikaz-mvd-rossii-ot-31-marta-2021-g-n-186-ob-utverzhdenii-administrativnogo-regl.rtf)
   is 3,070,652 bytes, SHA-256
   `6933c9c8010a94a0b79b15792db6e2a3492cffd1fc2d7e4001085414493ee786`.
   Paragraph 139.11 refers to the international-passport MRZ algorithm;
   Annex 12, section 2, repeats the complete series-plus-number nine-digit
   instruction and separates the check at position 10. An independent
   [Novo MFC PDF copy](https://www.novo-mfc.ru/images/files/uslugi_NPA/MFC/MVD/id514/reglament-186.pdf)
   was acquired: 1,748,904 bytes, SHA-256
   `d8fcf889ad987d83c4698e0fadc42790e36c4320424106d81329c06a4a8f3479`.
   Its actual page 92 of 101 was rendered and visually read alongside the
   extracted table, confirming the nine-position number and separate control.

3. **Five-year and ten-year context.** The
   [Tyumen regional MFC's issuing-service documentation](https://docs.mfcto.ru/3943_1d3e48e83f)
   independently identifies the electronic international-passport service as
   the ten-year passport, cites Order 996 and distinguishes five- and ten-year
   passports. This establishes document context, not an allocated series table.
   [PRADO RUS-AO-03003](https://www.consilium.europa.eu/prado/en/RUS-AO-03003/index.html)
   separately records the ordinary ten-year generation first issued
   1 February 2010. [RUS-AO-03002](https://www.consilium.europa.eu/prado/en/RUS-AO-03002/index.html)
   records an ordinary five-year generation first issued 1 January 2006.
   [RUS-AO-02005](https://www.consilium.europa.eu/prado/en/RUS-AO-02005/index.html)
   records the 2005 ordinary booklet. These descriptive pages were read;
   raw PRADO downloads returned HTTP 403 and no unseen image number is claimed.
   Historical model identifiers and their dates do not themselves establish
   historical number construction. Complete pre-996/pre-186 number history,
   including the earlier five-year electronic family, remains unqualified.

4. **Enactment is not repeal today.** The actual two-page scan of
   [Interior Ministry Order 715 of 10 September 2026](https://mvd.consultant.ru/files/1059314)
   was acquired and its second page visually read. It repeals Orders 996 and
   186 with effect **31 March 2027**. Its 64,039 bytes have SHA-256
   `51210e76cc24ae0367e656ed98f5ebdfa0c6e4f863fce65d6ce75efa38641024`.
   The repeal is future as of this decision; the acquired rules still source
   numbers formed while in force. Complete formation under successor schemes
   is not certified by this reference. The historical 2020 Foreign Ministry Order
   2114 was also read through Tver MFC, but is not substituted for the current
   Interior Ministry sources or used to establish a later consular rule.

**Scope, independent vectors and remaining risks.**

This contract represents series and number together, as the acquired regulations
instruct. It accepts neither the visually printed separator or number symbol nor
an appended MRZ check digit. It enforces no whitelist for the first two digits,
no regional/year meaning, no zero ban and no national check equation. A domestic
ten-digit series-plus-number is the wrong width, while a domestic nine-character
MRZ projection could lexically collide: caller context must still identify the
document. Syntax cannot classify a physical passport as ordinary, service or
diplomatic, or recover its generation.

The independent lexical Faker freezes 32 signed/boundary seed anchors; seed 42
is `626486152`. Seven local Mulberry32 draws follow the fixed illustrative `62`.
The builder imports neither PHP validation nor generation. A null seed follows
the established one global seed draw and timeless generation ignores the clock.
The generator's subset is lexical only and supplies no series allocation or
nonassignment assurance.

The complete lexical envelope contains 1,000,000,000 strings. Accepting unknown
series, all-zero strings or unassigned serials creates false-positive exposure
against the unqualified issuing allocation. Rejecting all other representations
can exclude valid exceptional or historical numbers. The **UNSOURCED**
`ru-passport-allocation-history` residual declares these costs. No personal
issued-population existence oracle or holder corpus was used, so reality testing
of the rejecting rules is an explicit open risk. Full allocation/current
exceptions/history, successor-scheme formation and central-original acquisition
remain open qualification gaps.

String conversion and JSON return canonical text. Select the masked format for display. A lexical match proves no
authenticity, issuance, uniqueness, assignment/nonassignment, holder identity,
status, expiry or travel eligibility. TD3/MRZ validation remains separate.

<a id="ru-postcode-provenance"></a>

## Russian postcode

`ru.postcode` · `Stdnum\RU\Postcode`

`ru.postcode` covers the Russian postal-routing field. Russian Post identifies the domestic field as the Почтовый индекс and maintains the reference index of postal facilities. Its Moscow contact address prints 125252. The UPU sheet names “Postcode” and specifies “6 digits below locality or country name.” Its diagram divides the field into province or major city and delivery office, while its sample address lines print contiguous digits. [UPU Russian addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/rusEn.pdf) · [Russian Post reference register](https://info.pochta.ru/support/database/ops) · [Russian Post, §11.3](https://info.pochta.ru/support/pochtachat/privacy-policy)

**Scope.** SOURCED for six contiguous ASCII decimal positions. Retain the complete text, including leading zeros in structural inputs. The three-plus-three division describes the field and introduces no printed space. The November 2026 operator register identifies current office allocations. The parser has no membership or jurisdiction test, so a six-digit match cannot establish that an office serves an address. Historical indices under other administrations are outside this profile.

**Generation.** 125000–125999, the six-digit lexical family around the Moscow operator address. The generator uses a single inclusive uniform draw and ignores the clock. Generated text can coincide with an assigned postcode. Assignment, address matching and deliverability remain unchecked.

<a id="ru-ogrn-provenance"></a>

## Russian primary state registration number (OGRN)

`ru.ogrn` · `Stdnum\RU\Ogrn`

`registrationYearDigits(): string` preserves the two year digits of the EGRUL entry (“две последние цифры года внесения записи”). The century and the date of incorporation remain unresolved. `regionCode(): string` returns the two-digit region field and `recordNumber(): string` the seven-digit record field, including leading zeros. These positions agree across the original and revised rules and Orders 25н and 165н.

[Resolution 438 as made in 2002, §8 and Appendix 1](https://www.kontur-extern.ru/info/normativ/document/1/29396-postanovlenie-pravitelstva-rf-ot-19-06-2002-n-438) identifies “основным государственным регистрационным номером (ОГРН)” and assigns positions 6–12 to the record, “номер записи, внесенной в государственный реестр в течение года”. [Resolution 760, amendment 1](https://www.kontur-extern.ru/info/normativ/document/1/87659-postanovlenie-pravitelstva-rf-ot-13-12-2005-n-760) added prefix 5 alongside 1 in late 2005 and retained the seven positions. The linked texts are reproductions. The year pair alone cannot determine the edition.

**PASS for offline structure.** `ru.ogrn` identifies a legal entity's basic registration record in the Unified State Register of Legal Entities (ЕГРЮЛ, EGRUL). The Federal Tax Service (FNS) and its territorial authorities maintain the register. Paragraph 5 of Finance Ministry Order 165н says the qualifying record “присваивается основной государственный регистрационный номер (далее - ОГРН)”. Paragraph 6 identifies ОГРНИП separately for individual entrepreneurs in ЕГРИП. A subsequent entry's own ГРН and the taxpayer's ИНН have distinct meanings. The library registers OGRN under Company. [Order 165н, paragraphs 1 and 5–7, consolidated text](https://www.consultant.ru/document/cons_doc_LAW_288080/bfda7a84013d0ad8a3d6e57b229b1bbcbf923868/).

- **Width, alphabet, prefix.** **SOURCED.** Paragraph 7 gives a 13-position decimal layout and specifies “к ОГРН - 1, 5”. Two registration-year digits, two FNS region digits, seven record-number digits and a final decimal control follow the prefix. Preserve internal and final zeros as supplied. Accept compact ASCII digits. A 15-digit OGRNIP or a checksum-correct 13-digit later-record GRN falls outside this contract. [Ministry order, paragraph 7](https://www.consultant.ru/document/cons_doc_LAW_288080/bfda7a84013d0ad8a3d6e57b229b1bbcbf923868/).

- **Final control.** **SOURCED.** The Ministry's 2024 clarification states “младший разряд остатка от деления предыдущего соответственно 12-значного числа на 11”. The last decimal digit of the 12-digit body's remainder modulo 11 is the control. Both remainder 10 and remainder 0 encode 0. The separate 14-digit-body modulo-13 calculation applies to OGRNIP. [Ministry of Finance letter 03-12-12/75309, reproduced by Garant](https://base.garant.ru/412631073/).

- **Historical instruments.** **SOURCED** for the earlier EGRUL rules examined. The 2002 government rules as amended distinguish the basic registration record from later entries. Finance Ministry Order 25н, paragraph 6, also defines the 13-position structure, prefixes 1 and 5, and the same control. Order 165н superseded 25н in 2018. Registrations predating the creation of EGRUL may have a first EGRUL record later than incorporation. [Government Resolution 438, paragraph 8 and Appendix 1, archived by Rospotrebnadzor](https://06.rospotrebnadzor.ru/content/postanovlenie-pravitelstva-rf-ot-19-iyunya-2002-g-n-438-o-edinom-gosudarstvennom-reestre), [Order 25н, reproduced by LegalActs](https://legalacts.ru/doc/prikaz-minfina-rossii-ot-18022015-n-25n/).

- **Registration-year, region and serial allocation.** **UNSOURCED all-period allocation** (`ru-ogrn-allocation`). The instruments above explain the fields' meanings. They do not supply a complete dated assignment table or an all-period serial exclusion. The parser can admit impossible allocations. Imposing a current region list, a century or a serial floor could reject historical records.

The Bank of Russia identifies its own OGRN as `1037700013020` in its contract template. The parser accepts its prefix, embedded zeros and control. Synthetic vectors also exercise prefix 5 and independently constructed nonzero, zero and ten remainders. No live registry query was used. The evidence cannot determine whether any arbitrary number was assigned or is currently active. [Bank of Russia contract, section 10][source-1].

**Faker.** The documented 2003 Moscow profile fixes the first five digits at `10377`. A single inclusive draw from 1 to 9,999,999 supplies the seven-digit annual record field, padded on the left. The statutory calculation supplies the control. Seed 42 produces `1037760110376`. The clock is ignored. This generator models a structural subset and can coincide with an issued number. String conversion and JSON return canonical text. Select the masked format for display.

<a id="ru-inn-provenance"></a>

## Russian taxpayer identification number (ИНН)

`ru.inn` · `Stdnum\RU\Inn`

`administrativeCode(): string` preserves the four administrative digits as a unit across the 2026 transition. The INN alone cannot distinguish the assignment periods. `taxpayerCode(): string` returns the following five organization digits or six individual digits without controls. This field can be a foreign organization code under the [FTS jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/russia-tin.pdf). Neither method infers an office or registration status.

**PARTIAL.** The Russian Federal Tax Service (FTS) assigns the ИНН to organisations and individuals in the taxpayer register. Its jurisdiction sheet calls the business INN “a ten-digit code” and the individual INN “a twelve-digit code”. The field boundaries and control positions follow the jurisdiction sheet (§II) and FTS guidance. The FTS listing for Order ЕД-7-14/559@ identifies the instrument. Its listing alone does not establish the wording of appendix 1. The separate nine-character КПП identifies the reason for registration of an organisation. An ИНН/КПП pair, ОГРН, passport number or padded return field is outside this standalone contract. [FTS jurisdiction sheet, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/russia-tin.pdf), [FTS order listing](https://www.nalog.gov.ru/rn77/about_fts/docs/16581721/)

- **Complete representation.** **SOURCED.** Accept ten contiguous ASCII digits for a legal entity, including foreign organisations, and twelve for an individual, including an individual entrepreneur. Preserve all digits and leading zeros. For scoped detection the ten-digit branch carries Tax and Company, and the twelve-digit branch carries Tax and Person. The four administrative digits precede five or six serial digits and respectively one or two controls. Grouping, prefixes and a trailing КПП require contextual parsing elsewhere. [FTS representation](https://www.nalog.gov.ru/rn77/fl/interest/inn/).

- **Organisation control.** **CORROBORATED**, `ru-inn-organisation-control`. The Moscow government's published receiving specification explicitly identifies its organisation check as “Валидация ИНН организации”. For digits 1–9 multiply left to right by 2, 4, 10, 3, 5, 9, 4, 6, 8, sum, reduce modulo 11, then take the last decimal digit. The result equals digit 10. The Bank of Russia's own INN in its contract §10 passes. The FTS-hosted judgment A04-1372/2012 records an incorrect last digit and the tax authority's correction, which the equation distinguishes. [Moscow joint order, 30 June 2026, Appendix 2, INN validation](https://base.garant.ru/414992172/62ca3c9a93aac147338fa0b3dccb5683/), [Bank of Russia contract][source-1], [FTS-hosted judgment, p. 12](https://www.nalog.gov.ru/html/sites/www.rn28.nalog.ru/sud_resh/A04-1372-2012_20120410_Reshenie.pdf).

- **Individual controls.** **CORROBORATED**, `ru-inn-person-first-control` and `ru-inn-person-second-control`. The same order names both controls “в ИНН ИП и ФЛ 11 и 12 цифры являются контрольным числом”. For digit 11 weight positions 1–10 by 7, 2, 4, 10, 3, 5, 9, 4, 6, 8. For digit 12 weight positions 1–11 by 3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8, including the checked digit 11. Each result is the units digit of the remainder modulo 11. FTS confirms one national methodology unchanged in the 2026 transition. The receiving order is independent evidence of the coefficients. FTS's step-by-step brochure prints a sequential illustrative personal INN that fails the arithmetic. It supports form and leading-zero preservation only. No personal issuance oracle or personal-holder data was used. A historical personal exception could be falsely rejected. [Moscow order](https://base.garant.ru/414992172/62ca3c9a93aac147338fa0b3dccb5683/), [FTS transition][source-2], [FTS brochure](https://kkt-online.nalog.ru/html/sites/www.new.nalog.ru/docs/broshury/uznat_inn2023.PDF).

- **Allocation and periods.** **SOURCED** transition effective 1 January 2026. For new domestic assignments positions 1–2 identify the regional FTS directorate and 3–4 the FTS-defined index. The former four-position tax-office code and historical foreign-organisation indices remain eligible. **UNSOURCED** for a universal rejecting prefix/serial table across periods. An unallocated number, including an all-zero arithmetic boundary, may pass. No geography or status is inferred. [FTS transition and effective date][source-2].

Both pinned `ru.inn` modules check the two widths and their controls and perform input cleanup. The PHP contract admits the compact digits. Offline arithmetic cannot prove issuance, taxpayer status or ownership. String conversion and JSON return canonical text. Select the masked format for display.

The native Faker uses the historical organisation route. The Bank of Russia contract documents office prefix 7702 before the 2026 transition. Five zero-padded serial positions and the corroborated organisation control complete the synthetic number. The prefix supports an administrative-code fixture without identifying its holder or proving a register entry. New assignments under the 2026 structure and the twelve-digit individual route are outside generation. [Bank of Russia contract §10][source-1], [FTS transition notice][source-2]

[source-1]: https://www.cbr.ru/Crosscut/LawActs/File/10084
[source-2]: https://www.nalog.gov.ru/rn08/news/activities_fts/16591014/
