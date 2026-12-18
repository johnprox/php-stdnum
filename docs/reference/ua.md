# Ukraine

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Ukrainian EDRPOU code](#ua-edrpou-provenance)
- [Ukrainian international passport numbers: a bounded receiving subset](#ua-passport-provenance)
- [Ukrainian postcode](#ua-postcode-provenance)
- [Ukrainian taxpayer account card registration number (РНОКПП)](#ua-rntrc-provenance)

<a id="ua-edrpou-provenance"></a>

## Ukrainian EDRPOU code

`ua.edrpou` · `Stdnum\UA\Edrpou`

Eight contiguous digits for an enterprise, organisation or subdivision.

**PARTIAL.** EDRPOU is the identification code of a legal entity or its separately recorded subdivision in the Unified State Register of Enterprises and Organisations of Ukraine. State Statistics supplies the field on its register forms. The tax service uses it for entities that have such a code. A separate nine-digit registration number identifies certain taxpayers outside EDRPOU. Individuals have a separate RNOKPP system. VAT registration has its own number. [State Statistics register guidance](https://stat.gov.ua/uk/page-contents/otrymannya-vidomostey-z-yedrpou), [Ukraine jurisdiction sheet, §§I–III][source-1]

- **Complete spelling.** **SOURCED.** The jurisdiction sheet states “EDRPOU Code is the eight-digit numerical code (without use of letters, hyphens, or other symbols)”. State Statistics supplies eight boxes labelled “код за ЄДРПОУ” for a legal entity or subdivision. Its Mykolaiv office publishes its own eight-digit code with an initial zero. Accept precisely eight ASCII digits and preserve every position. Payment instructions for old reporting formats explicitly required restoring leading zeros. The parser requires the complete identifier. [Jurisdiction sheet, §II][source-1], [State Statistics form](https://stat.gov.ua/sites/default/files/2025-07/forma.pdf), [regional statistics office](https://mk.ukrstat.gov.ua/poslugi/reestr/about_edr.htm), [tax service payment instructions](https://dp.tax.gov.ua/media-ark/news-ark/print-418911.html).

- **Check position and allocation.** **SOURCED** existence of a check position. The historical VAT regulation identifies EDRPOU positions 1–7 as the code without its control. **UNSOURCED** universal application of a control equation, retry coefficients, range cutoffs or exceptions over historical and modern allocations. A 2003 banking-academy paper describes range-dependent modulo-11 arithmetic. The register service, form and jurisdiction sheet do not establish that computation for every assignment. Incorrect final digits and unallocated values can pass. Hard rejection risks excluding historical codes. [Jurisdiction sheet, §II][source-1], [State Tax Administration Order 978 of 2010, §6.3.1](https://tax.gov.ua/zakonodavstvo/podatkove-zakonodavstvo/nakazi/arhiv-nakaziv-dpa-ukraini/nakazi-za-2010-rik/print-50873.html), [Zasadna, 2003, pp. 97–101](https://essuir.sumdu.edu.ua/bitstream/123456789/58704/5/Zasadna_Obchyslennia_kontrolnykh.pdf).

The National Bank's reporting instructions give the illustrative code `12345678`. It provides a lexical example, without any assignment or generation guarantee. The pinned Python and JS `ua.edrpou` modules accept some normalized inputs and impose arithmetic checks. Their result alone cannot establish a malformed issuing code. Offline success does not establish registration or tax status. String conversion and JSON return canonical text. Select the masked format for display. There is no qualified reserved generation domain. [NBU example, paragraph 21](https://portal.bank.gov.ua/static/Snstruction%20for%20submitting%20reports%20to%20NBU.pdf)

**Native generation.**

Eight decimal positions in the Ukrainian legal-entity EDRPOU field, preserving initial zeroes. Draw 0–99999999 once and pad to eight places. The eighth digit is selected lexically. The seven-place register body, historical ranges and exact control coefficients have no allocation or checksum guarantee. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ua-passport-provenance"></a>

## Ukrainian international passport numbers: a bounded receiving subset

`ua.passport` · `Stdnum\UA\Passport`

Coverage is **PARTIAL**. `Stdnum\UA\Passport` provides a
**FORMAT_ONLY** receiving subset of two uppercase ASCII Latin letters followed
by six ASCII decimal digits. Leading zeros are significant. This does not claim
an exhaustive 2026 international-passport grammar, all historic generations or
all document classes. An eight-character upper bound alone does not establish
all accepted letters or their positions.

The independently qualified **LEXICAL_ONLY** Faker uses the issuer form's
illustrative `GR` series followed by six decimal draws. Complete generated
values are synthetic constructions, not published whole-number specimens.
They can coincide with issued numbers: assignment, nonassignment, reserved
ranges, uniqueness, fictional holders and usable documents are not guaranteed.

No passport lookup or holder dataset
was used. An issuer service's public static HTML and script were read without
submitting numbers, completing a CAPTCHA or calling a status endpoint.

1. **Exact international identifier and historical width — SOURCED.**
   [Cabinet of Ministers Regulation 152/2014](https://zakon.rada.gov.ua/laws/show/152-2014-%D0%BF)
   is explicitly about the “паспорта громадянина України для виїзду за кордон”.
   Direct Rada retrieval timed out; the issuer's actual official
   [DMS legal handbook](https://dmsu.gov.ua/assets/files/doc/urist_1.pdf), compiled
   in 2018, reproduces the regulation. Page 318, procedure 112, labels the field
   `Passport No`, describes it as the number of the issued international
   passport, and gives a maximum of eight characters. The separate register
   entry field has thirteen characters; it is not the passport number. The
   table was checked against a rendered PDF page, not inferred from a detached
   search result. This is a historical official reproduction, not the claimed
   complete current consolidation.

2. **Historical blank serial — SOURCED context, not a substituted identifier.**
   The same handbook page 252 names annex 2 as the technical description of the
   international passport with a contactless chip. At page 253, paragraph 5,
   it specifies “Серію з двох літер та шестизначний номер бланка паспорта”.
   The accompanying paragraph 6 describes laser perforation of the passport
   series/number on its paper pages. This is a rule about the printed blank
   serial; it is not by itself proof of the entire personalized `Passport No`
   domain or its Latin alphabet. The eight-character personalized field and
   the separate current issuer receiving form below provide the identifier
   bridge. Neither a domestic booklet nor a nine-digit ID card is substituted.

3. **Bounded uppercase Latin two-letter/six-digit receiving envelope —
   CORROBORATED (`ua-passport-receiving-envelope`).** The current
   [DMS document-status service's static form](https://dmsu.gov.ua/services/docstate.html)
   explicitly distinguishes the international passport, domestic booklet,
   domestic ID card and birth certificate as different inputs. Under the
   international branch, the fields `sdInputDoc_SeriesZak_Zp` and
   `sdInputDoc_NumberZak_Zp` respectively have maxlength 2 and maxlength 6;
   the first is titled “Великі латинські літери” with pattern `[A-Za-z]{2}`
   and illustrative placeholder `GR`, while the second has pattern `[0-9]{6}`.
   The actual [issuer script](https://dmsu.gov.ua/assets/js/services-docstate-dd-pp-new2.js)
   independently connects option 3, marked `zakordon`, to those exact fields.
   This is issuer receiving syntax, not a legislative allocation table. The
   API accepts the explicitly titled uppercase representation and does not
   perform the form's case cleanup. No claim says every accepted letter pair
   is allocated, or that digits in the first two positions are impossible in
   all international-passport history. Rejecting those unqualified shapes
   narrows this declared PARTIAL subset, not the stated world of issued values.

4. **Generation review and remaining current limit — UNSOURCED
   (`ua-passport-allocation-history`).** [PRADO's ordinary-passport inventory](https://www.consilium.europa.eu/prado/en/prado-documents/ukr/a/o/docs-per-type.html)
   separately identifies [UKR-AO-03001](https://www.consilium.europa.eu/prado/en/UKR-AO-03001/index.html)
   and [UKR-AO-03002](https://www.consilium.europa.eu/prado/en/UKR-AO-03002/index.html),
   first issued 1 January 2015, and [UKR-AO-03003](https://www.consilium.europa.eu/prado/en/UKR-AO-03003/index.html),
   first issued 23 February 2022, all as ordinary national travel documents.
   Their readable descriptions did not independently establish exhaustive
   number-position alphabets. No unviewed PRADO image is treated as a specimen.
   The historical regulation and current issuer form qualify the bounded LL6
   receiving subset; complete 2015/2022 allocation and continuity to every
   current issuance remain open. The accepted domain has 676,000,000 strings,
   including zero numeric portions and unallocated pairs; this permits false
   positives against unknown allocations. Other legitimate families, earlier
   ordinary generations and exceptional classes may be rejected outside scope.
   No all-zero ban, national checksum, issue-date test or series list is invented.

5. **Rejected source transfers and pinned comparison.** Microsoft's
   [international-passport DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-ukraine-passport-international)
   describes two letters or digits plus six digits. It is NONNORMATIVE detector
   evidence, not proof of an issuing grammar or permission for digit prefixes.
   The actual stdnum-js 1.16.0 `src/ua/passport.ts`, SHA-256
   `1fa119bd510c36bde7d3bf6ffb735ce62bef5206f6dcc6d2edb44b90f50cfc99`,
   accepts LL6 or eight digits after input cleanup. Its
   [cited MVS article of 8 November 2023](https://mvs.gov.ua/en/news/nomer-ta-seriia-pasportu-de-sukati)
   concerns the domestic ID card and domestic booklet, so it sources no
   international-passport grammar. Neither that article, the domestic ID nine-digit
   number, nor UNZR's thirteen-character register field is imported here.
   Mapping to the pinned module is PARTIAL in accepted families, strict input,
   privacy and outputs; this is not semantic parity.

7. **Open personal-reality and release risks.** No personal existence oracle or
   issued-holder corpus was used, and zero false negatives is not claimed.
   A lexical match proves no issuance, authenticity, assignment, uniqueness,
   holder identity, status, expiry or travel eligibility. Complete current and
   historic number allocations, direct current consolidated-byte acquisition,
   class boundaries and issued-population reality remain open.

<a id="ua-postcode-provenance"></a>

## Ukrainian postcode

`ua.postcode` · `Stdnum\UA\Postcode`

Ukrposhta’s address API names the `postcode` string and specifies “Поштовий індекс (тільки цифри, 5 символів)”. It illustrates 01001 and performs an address-database check within its own service. The UPU identifies the same five-digit postcode for Ukrainian addresses, including 01055 and 15432. **SOURCED** for five contiguous ASCII digits and significant zeros. [Ukrposhta API, address fields and examples](https://dev.ukrposhta.ua/uploads/API_documentation_14052026_ua.pdf) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ukrEn.pdf)

**Contract and limits.** `ua.postcode` implements the Ukrposhta routing field. It carries no service-area map and makes no judgment about jurisdiction, changing delivery conditions, competing postal administrations or past assignments. The lexical Faker pads one draw from 0–99999, including syntactically possible unassigned values.

<a id="ua-rntrc-provenance"></a>

## Ukrainian taxpayer account card registration number (РНОКПП)

`ua.rntrc` · `Stdnum\UA\Rntrc`

**Encoded fields.** `birthDayRegistrationCode(): string` returns the five-digit registration sequence. `accountCardSequence(): string` returns the four card positions. The [State Tax Service on Order 822 §XIII](https://poltava.tax.gov.ua/media-ark/news-ark/490039.html) specifies “Структура реєстраційного номера облікової картки платника податків: XXXXXNNNNK” and “порядковий номер реєстрації дня народження”. `checkDigit(): string` reads K at position 10, identified as “контрольний розряд”. The parser leaves its equation unchecked. One day can have multiple assigned codes. Neither sequence supports age or sex checks.

Ten contiguous digits for a registration card in the individual taxpayer register.

**PARTIAL.** The State Tax Service assigns the registration number in the State Register of Individuals – Taxpayers. Ukrainian РНОКПП transliterates as RNOKPP. Both external packages call the same identifier `ua.rntrc`. A domestic passport can display the field. Its document number, the demographic register's record number, EDRPOU and VAT registration belong to distinct schemes. People who exercise the religious refusal procedure, notify the authority and receive the prescribed passport endorsement use separate identification. [State Tax Service](https://tax.gov.ua/en/individuals/registration-and-accounting-of-individuals/registration-and-accounting-of-individuals/), [Ukraine jurisdiction sheet, §§I–III][source-1]

- **Width and alphabet.** **SOURCED.** “RNOKPP is the ten-digit numerical code (without use of letters, hyphens, or other symbols).” Preserve the ten contiguous ASCII digits, including zeros. Official registration guidance gives five birth-day registration sequence positions, four account-card sequence positions and one control digit. A birth day can have more than one sequence number. The number alone supplies no reliable birth date or sex. [Jurisdiction sheet, §II][source-1], [State Tax Service on Order 822 §XIII](https://poltava.tax.gov.ua/media-ark/news-ark/490039.html).

- **Control, allocation and historical scope.** **SOURCED** existence of the last control position. **UNSOURCED** for a universal rejecting equation or date, sex, prefix and allocation predicates. The authority reserves confirmation of correct formation to the State Tax Service. Its account card regulation, taxpayer guidance and jurisdiction sheet did not establish coefficients for all issued numbers. Incorrect checks, unassigned values and dates outside any inferred epoch can pass. A notified pre-2011 passport refusal and its later administrative treatment do not create another RNOKPP spelling. [State Tax Service on formation](https://poltava.tax.gov.ua/media-ark/news-ark/490039.html), [State Tax Service on historical passport endorsements](https://tax.gov.ua/en/individuals/note-to-the-passport-of-a-citizen-of-ukraine/is-mark-on-the-right-to-make-payments/).

The tax service prints the explicit lexical example `1234567890` in a specimen application. It does not designate a reusable testing allocation. Python 2.2 and JavaScript 1.16.0 evaluate a weighted control and normalize some separated spellings. The PHP validator checks the documented format. There was no holder lookup, no personal issuance oracle and no assurance that every historical presentation is covered. String conversion and JSON return canonical text. Select the masked format for display. The issuer’s constructive domain remains unqualified. [Tax service specimen application, p. 1](https://www.tax.gov.ua/data/files/293812.pdf)

**Native generation.**

Ukrainian tax-card registration number with five birth-day-register positions, four account-card positions and an opaque decimal check. Draw 0–99999 padded to five places, then 0–9999 padded to four and one digit 0–9. Both sequence fields are independent library choices. The library neither derives a birth date or sex nor certifies formation or uniqueness. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ukraine-tin.pdf
