# Israel

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Israeli company registration number](#il-hp-provenance)
- [Israeli mikud](#il-mikud-provenance)
- [Israeli national identity number](#il-idnr-provenance)
- [Israeli ordinary passport numbers](#il-passport-qualification)

<a id="il-hp-provenance"></a>

## Israeli company registration number

`il.hp` · `Stdnum\IL\Hp`

**Company registration fields.** `getSeriesCode(): string` returns the
longest documented prefix. [SI 4186, table 1][source-1] gives 51, 52,
560 and 591. Other 56 numbers return `'56'` under the Ministry of Justice
registration instructions. This distinguishes the code without claiming
a company's origin, status or register membership.
`getCheckDigit(): string` returns the supplied last digit, including on
values without checksum corroboration.

**PARTIAL.** The Registrar of Companies assigns and maintains company registration numbers. The Tax Authority’s accounting specification names field 1015 “מספר חברה ברשם החברות” (company number in the Companies Register). SI 4186 names the company number in §5.1. The jurisdiction’s tax sheet identifies corporate documents as the source of a company’s nine-digit TIN. The separate population-register number used for an individual has its own `il.idnr` contract. [Companies Registrar](https://www.gov.il/en/pages/about_registrar_of_companies), [Tax Authority accounting format 1.31, opening record](https://www.gov.il/BlobFolder/service/registration-software-designed-managing-computerized-accounting-system/he/Service_Pages_Income_tax_horaot-131.pdf), [Israel’s official TIN sheet, §§II–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/israel-tin.pdf)

- **Width and presentation.** **SOURCED.** SI 4186 §5.2 specifies “9 תווים נומריים, לרבות ספרת ביקורת” (nine decimal characters including a check digit). Keep all nine digits. A published financial report labels the company-register field and prints the complete 2–6–1 hyphenated form. The separate two-digit entity code 05 in the exchange standard is outside the number. Raw disclosure strips only the two presentation hyphens. A shorter registration sequence lacks class and control positions. [Standards Institution of Israel, SI 4186, §§3–5][source-1], [annual report for 2021, company particulars](https://www.gov.il/BlobFolder/dynamiccollectorresultitem/2021shlomo/he/NUKPL421_1.pdf).

- **Company series.** **SOURCED for the named profiles.** SI 4186 table 1 assigns 51 and 52, the foreign-company subclass 560 and the additional 591 subclass to entity code 05. The Ministry of Justice’s land-registration instructions specify 51 and 52 for domestic registrations under Companies Law §10 and 56 for foreign registrations under §346. The parser accepts these combined prefixes. It preserves a 591 number even though the November 2026 export contained none. **UNSOURCED** for exhaustive historical suballocation (`il-hp-series`). A local check cannot distinguish an unassigned 56 serial or a foreign number overlapping a separate Palestinian register in SI 4186 table 2. Company status, public/private classification and the state of incorporation cannot be inferred from the prefix. Registered partnerships, VAT unions, cooperatives, associations and endowments have distinct class rows. [SI 4186, tables 1–2][source-1], [Ministry of Justice land-registration procedures, corporate registration evidence](https://www.gov.il/he/pages/legal-info-1).

- **Final decimal control.** **SOURCED.** SI 4186 §5.3 gives weights 1, 2, 1, 2, 1, 2, 1, 2. Sum the decimal digits of the eight products. The final digit brings the sum to a multiple of ten. The worked example completes 52001446 with 5. The PHP contract credits a matching Luhn checksum as a per-value detection corroboration. A failing check returns an empty corroboration set. [SI 4186, §5.3][source-1].

- **Applicability across issues.** **SOURCED** for an actual exception, **UNSOURCED** for an exhaustive dividing rule (`il-hp-control-applicability`). The 5 November 2026 snapshot of issuer resource `f004176c-b85f-4542-8901-7b3176f9a054` contained 733,203 nine-digit company numbers. Counts by prefix were 725,152 (51), 3,911 (52), and 4,140 (56). Exactly one private-company record failed the §5.3 sum. The published CSV measured 211,503,379 bytes with SHA-256 `d1504b0bfd60bd1cf56346c75e90bf03fd1786b2410d6bf67efead734f454c5c`. A class-wide rejection would exclude an actual register record. No published criterion distinguishes all such cases, so a mistyped control can pass lexical validation without earning checksum credit. Only complete aggregate observations and a minimal private source extract were kept. No live company query was made. [Ministry of Justice dataset identity and included statuses](https://data.gov.il/he/datasets/ministry_of_justice/ica_companies), [dated archive of the Ministry’s downloadable CSV, version 5](https://www.over.org.il/api/versions/6739e226-67e1-4ffa-9c6c-0edda84240d7/download/f004176c-b85f-4542-8901-7b3176f9a054).

The vectors use synthetic prefix/serial combinations, shape errors and the standard’s published control example. The number alone cannot prove registration, activity or holder identity. String conversion and JSON return canonical text. Select the masked format for display.

The native Faker draws one domestic prefix, 51 or 52, followed by six zero-padded serial positions and the SI 4186 §5.3 Luhn digit. Every generated instance carries checksum corroboration. Other company classes and the issuer's checksum exception remain outside generation, with no change to their validation. [SI 4186, table 1 and §§5.2–5.3][source-1]

<a id="il-mikud-provenance"></a>

## Israeli mikud

`il.mikud` · `Stdnum\IL\Mikud`

7 contiguous ASCII digits

**Generation.** One inclusive integer 0..9999999, left padded to 7 digits

`il.mikud` represents Israel Post’s מיקוד. The UPU Israel sheet identifies “Postcode” as “7 digits to the left of locality name”. It prints 7178437 for Israel Postal Company and 9414219 in a Jerusalem example. Sections 7–8 of the operator’s domestic mail guide distinguish the seven-digit postcode from the separate nine-digit distribution code for sorted bulk mail. **SOURCED** for seven contiguous decimal positions. Compact and separated presentations preserve every digit. [UPU Israel sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/isrEn.pdf) · [Israel Post, domestic postal guide, part B chapter A](https://cdn-mypostpublic.israelpost.co.il/media/media/kgeh4vbj/%D7%9E%D7%93%D7%A8%D7%99%D7%9A-%D7%94%D7%93%D7%95%D7%90%D7%A8-%D7%AA%D7%A9%D7%A4%D7%92.pdf)

**Period and generation.** The UPU’s 2013 interview with Israel Post describes the transition from five to seven digits. Many older prefixes were retained but some changed. The current selector rejects five-digit inputs and supplies no conversion. A single draw from 0–9999999 is padded to seven digits. Parsing the syntax includes unassigned combinations without establishing a particular delivery point. The UPU sheet’s separate transit instructions for mail to the Palestinian Authority do not supply another national validator. [UPU, Union Postale 3/2013, “Growing population needs new postcode”](https://www.upu.int/UPU/media/upu/publications/Union%20Postale/2013/union_postale_3_2013_en.pdf) · [UPU Israel sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/isrEn.pdf)

<a id="il-idnr-provenance"></a>

## Israeli national identity number

`il.idnr` · `Stdnum\IL\Idnr`

**PARTIAL**. Stable ID `il.idnr`, facets Person and Tax.

- **Identity and width.** **SOURCED.** The Population and Immigration Authority describes the number printed on the identity card as “מספר ייחודי לכל אדם במרשם האוכלוסין” (a number identifying a person in the Population Registry). Israel's tax authority states “The "TIN" for an Individual is his ID number” and specifies “only 9 numeric characters”. Accept exactly nine ASCII digits with all leading zeros intact. The company number belongs to another register. [Population Authority, updated March 2025](https://www.gov.il/he/pages/your_identity_card?chapterIndex=4), [Israeli jurisdiction sheet, sections II–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/israel-tin.pdf).

- **Final control.** **SOURCED** for the Israeli healthcare receiving field. IL Core Patient 0.22.0, `il-id.value`, invariant `il-id-chk`, specifies “Israeli ID must be 9-digits with a correct check-digit at the end.” Multiply positions 1–8 by 1,2,1,2,1,2,1,2. Sum each product's decimal digits. The final digit is the complement of that sum modulo 10, taking 0 at remainder 0. Use the shared Luhn implementation. [Israel Core Team, machine-readable profile](https://simplifier.net/ilcore/ilcorepatient/$download?format=json).

- **Issuer-wide equation.** **CORROBORATED** (`il-idnr-control-applicability`). Form 126 identifies the nine-digit identity field and modulus 10. A historical government study of the Israeli register gives the weights, folding and complete worked example in Appendix IV. These agree with the Israeli healthcare specification. The Population Authority's public card guide provides no coefficient table. The Python and JavaScript implementations supply comparison observations only. [Tax Authority, Form 126 instructions for 2025](https://www.gov.il/BlobFolder/service/report126/he/Service_Pages_Income_tax_annual-report-2026_126-2025-ACC.pdf), [US NCHS, series 2 no. 84, printed p. 55](https://www.cdc.gov/nchs/data/series/sr_02/sr02_084.pdf).

- **Prefixes and history.** **UNSOURCED** for exhaustive present-day allocation and migration exceptions (`il-idnr-allocation`). NCHS describes six-digit 1948 numbers, letter-series prefixes, the 1952 seven-digit index and the later nine-digit checked representation. The Israeli Ombudsman records use of leading 0 and 1 in the migration and genuine duplicated register records. Earlier index values, omitted leading zeros and payroll-specific abbreviations lie outside the canonical nine-digit input. No padding or prefix blacklist. [Ombudsman, Annual Report 32, printed pp. 109–110](https://library.mevaker.gov.il/sites/DigitalLibrary/Documents/ntz-old/2006-NTZ32/2006-NTZ32.pdf).

IL Core identifies the Palestinian national number and passport in separate fields and includes certain National Insurance temporary numbers in its local healthcare field. A numeric match cannot distinguish a temporary number, a Palestinian number, an application reference or an unallocated body from a population-register number. Old spellings or an exceptional issued control can fail. No private holder record was queried. The existence and exception reality tests remain open. The available control specification does not establish current body allocations for generation.

The Privacy Protection Authority's guidance distinguishes legally required collection from requests by private businesses and describes notice, purpose and proportionality requirements. Parsing supplies no basis for collecting or disclosing a person's number. String conversion and JSON return canonical text. Select the masked format for display. [Original March 2024 guidance](https://www.gov.il/BlobFolder/reports/id_collecting/he/collection%20of%20id.pdf), [Privacy Protection Authority guidance, updated November 2025](https://www.gov.il/BlobFolder/legalinfo/id_collecting/he/accesable%20ID%20collection%20review%20tikun13.pdf)

**Native test-data construction.** Draw eight decimal body positions, retaining any leading zeros, then apply the Israeli healthcare field MOD10 equation. The calculation is SOURCED within IL Core and CORROBORATED across the population register.

<a id="il-passport-qualification"></a>

## Israeli ordinary passport numbers

**BLOCKED for validation and generation, reviewed 24 November 2026.**
An eight-digit ordinary biometric specimen exists. The positional grammar
of the assigned number for a named issuing series remains unqualified.

**Ordinary models and current issuance.**

**SOURCED for model identity.** PRADO identifies each Israeli model as
“PASSPORT”, “O - ordinary document”. It gives 1992 for ISR-AO-01001 and
2011 for ISR-AO-02001 and marks the first dates unknown or approximate.
ISR-AO-03001 is the 2012 e-passport model, also dated approximately. These
are catalogue version numbers. The records describe the biodata pages but
give no complete formation rule for their passport numbers.
[PRADO 1992](https://www.consilium.europa.eu/prado/en/ISR-AO-01001/index.html),
[PRADO 2011](https://www.consilium.europa.eu/prado/en/ISR-AO-02001/index.html),
[PRADO 2012](https://www.consilium.europa.eu/prado/en/ISR-AO-03001/index.html).

**SOURCED for rollout and document class.** The Population and Immigration
Authority dates the start of voluntary biometric issuance to 30 June 2013
and general biometric issuance in Israel to June 2017. Israeli missions
abroad also issue non-biometric ordinary national passports. The MFA
separately lists the travel document in lieu of a national passport.
A Population Authority notice updated 1 November 2026 concerns the
seasonal passport application fee. It supplies no revised serial rule.
[PIBA annual report for 2017, chapter A](https://www.gov.il/BlobFolder/reports/piba_stats_2017_report/he/piba_stats_2017_0.pdf),
[PIBA rollout announcement](https://www.gov.il/he/pages/must_read_information_biometric_documents),
[MFA consular service](https://embassies.gov.il/usa/en/services/israeli-citizens/issuance-travel-documents-passport-citizens-and-residents-israel),
[November 2026 notice](https://www.gov.il/he/pages/dovrot181026).

**Which number the evidence describes.**

- **SOURCED for a displayed example.** Figure 2 of the parliamentary
  biometric pilot materials shows a type-P Israeli booklet marked SPECIMEN.
  The visual “Passport No.” has eight decimal positions and the separate
  identification field has nine. The consular registration form likewise
  qualifies “Israeli identity number (9 digits)” and provides a separate
  passport field. Forcepoint's eight-digit passport detector describes its
  product's matches. Its coverage by ordinary edition is unknown.
  [Pilot report, figure 2](https://knesset.gov.il/committees/heb/material/data/H02-02-2015_16-06-21_perek1.pdf),
  [MFA registration form](https://embassies.gov.il/sites/default/files/media_upload/registration_form_for_an_israeli_citizen_staying_abroad.pdf),
  [Forcepoint detector](https://help.forcepoint.com/dlp/10.4.0/policies_classifiers/EF6284D2-89D8-4794-8216-693870B2870C.html).
- **SOURCED for receiving fields only.** The Israeli national identification
  service asks for the latest Israeli passport's number and date of issue,
  including temporary passports. PIBA's June 2024 airline iAPI guide gives
  “Travel Document Number” as alphanumeric, length 9, and its EDIFACT field
  1004 as `an..35`. Both carry many issuing states and document classes.
  The testing institute's last-eight-digits instruction expressly applies
  to a *foreign* passport. These limits define neither the Israeli visual
  field nor an MRZ control.
  [National identification service](https://www.gov.il/he/pages/signup_sso_faq?chapterindex=9),
  [PIBA airline iAPI v3.5](https://www.gov.il/BlobFolder/generalpage/iapi_interactive_advanced_passenger_information/en/israel-piba-iapi-implementation-guidelines-for-airlines-v3.5_20240614.pdf),
  [NITE registration](https://www.nite.org.il/other-tests/yaelnet/registration-procedures/online-registration/?lang=en).
- **SOURCED for separate production and delivery identifiers.** The inlay
  specification names heat stamping of the passport number separately
  from unique identification of the chip. Section 10.9 of PIBA's 2025
  security-laminate tender optionally numbers *each laminate* with a counter
  and a check digit. The delivery service's collection code identifies a
  handover. An application reference, postal tracking code, chip serial and
  MRZ check digit supply no part of the ordinary passport grammar.
  [PIBA inlay tender §§3.5.4 and 4.7](https://mr.gov.il/ilgstorefront/he/p/attachment/005056BF4DAB1EDA94CE4D9BE4C3C11B/%D7%9E%D7%A1%D7%9E%D7%9B%D7%99%20%D7%94%D7%9C%D7%99%D7%9A),
  [PIBA laminate tender §10.9](https://mr.gov.il/ilgstorefront/ar/p/attachment/005056BF65EB1FD084DCDEBE0ED5E14D/%D7%9E%D7%A1%D7%9E%D7%9B%D7%99%20%D7%94%D7%9C%D7%99%D7%9A),
  [PIBA delivery service](https://www.gov.il/he/pages/passport_hfd).

**UNSOURCED for a complete grammar or Faker domain.** An eight-digit
restriction risks rejecting issued numbers of an unexamined width or
alphabet. Nine alphanumerics would admit unrelated IDs, foreign booklets
and application references. Reopen on an issuing or independent official
document-examination specification defining the full width, alphabet and
series for a named ordinary edition. Prefixes and preservation of leading
zeros remain unqualified. No personal-population oracle was used.

**Open questions**

**SOURCE_BLOCKED.** The consular registration form asks for “Israeli identity number (9 digits)” beside a separate passport entry. The identification-service guidance includes temporary passports. Neither narrows the eight-position pilot illustration to a general ordinary-series rule. [MFA registration form](https://embassies.gov.il/sites/default/files/2025-04/consular-services-registration-israeli-citizen-abroad-eng-heb.pdf) · [MFA passport service](https://embassies.gov.il/usa/en/services/israeli-citizens/issuance-travel-documents-passport-citizens-and-residents-israel)

stdnum-js 1.16.0 accepts the complete cleaned field matching `[0-9]{8}`. The module cites the consular service, Wikipedia and PRADO ISR-AP-03001, the provisional “TRAVEL DOCUMENT _ IN LIEU OF NATIONAL PASSPORT”. Its two synthetic eight-digit positives have no attested edition. The module treats eight digits as universal. The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/il/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/il/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** An ordinary-edition document-examiner or PIBA specification for the visual serial, separate from temporary documents and ID numbers. Validation and native generation remain blocked.

[source-1]: https://www.sii.org.il/media/oslafu12/si-4186.pdf
