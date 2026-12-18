# Malaysia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Malaysian international passport numbers in the nine-character family](#my-passport-provenance)
- [Malaysian National Registration Identity Card number](#my-nric-provenance)
- [Malaysian poskod](#my-poskod-provenance)

<a id="my-passport-provenance"></a>

## Malaysian international passport numbers in the nine-character family

`my.passport` · `Stdnum\MY\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `my.passport` accepts one of
uppercase ASCII A, H or K followed by eight ASCII decimal digits, including
leading zeros. This describes a corroborated family used before the July 2026
redesign. A matching number has no inferred edition or place of residence.
The lexical Faker fixes A and draws eight independent digits.

**Field identity and evidence.**

- The Malaysian Immigration Department identifies the Malaysian international
  passport as a government travel document issued to citizens. Its renewal
  screen explicitly identifies “PERMOHONAN PASPORT MALAYSIA ANTARABANGSA
  (PMA)” and labels the input “No. Pasport Semasa” (current passport number).
  In the public form source, `validatePassport` reads the first character of
  that field. The PMA branch selects document type 101, 102 or 103 for A, H
  or K respectively and clears other initials. It accepts lowercase entry as
  well. The adjacent identity field has its own handler. This records how
  the issuer receives an existing book for renewal. The classifier neither
  validates the eight-digit suffix nor specifies numbers assigned to new
  books. [Malaysian Immigration Department](https://www.imi.gov.my/index.php/en/main-services/passport/malaysian-international-passport/),
  [issuer's public PMA renewal form](https://imigresen-online.imi.gov.my/eservices/myPasport?applyPassport).
- The Accountant General's GPANM 2/2022, printed p. 9 (PDF p. 11), gives “No.
  Pasport” as row 04 and “Jabatan Imigresen Malaysia” as registrar. Its
  required format is “9 aksara alphanumeric” and its examples include
  `A12345678`. The surrounding table's general twenty-character system limit
  is distinct from the format prescribed for this row. This receiving
  instruction identifies the issuer and the individual field. It states no
  exhaustive alphabet or allocation. Microsoft's 19 August 2024 technical
  definition independently describes a letter from A/H/K in either case
  followed by eight digits. The latter describes a data-loss detector.
  [Accountant General, GPANM 2/2022](https://www.anm.gov.my/images/dokumen/pekeliling/garis-panduan/FINAL_GPANM_BIL2_TAHUN_2022_PELAKSANAAN_SEMAKAN_TAMBAHAN_12042022.pdf),
  [Microsoft Purview definition](https://learn.microsoft.com/en-us/purview/sit-defn-malaysia-passport-number).
- Malaysia's jurisdiction-supplied tax identification sheet, p. 2, illustrates
  the Malaysian passport's second page with separate “No. Pasport / Passport
  No.” and “No. Pengenalan / Identity No.” fields. Its type-P illustration
  dated February 2020 shows an uppercase A and eight digits in the former.
  The 12-digit NRIC is the distinct field highlighted by the tax authority.
  No holder identifier from that page is used in fixtures. The marked H/K
  requirement in Immigration's first-time application checklist specifically
  names the supporting **MyKad**. Regional residency cannot be validated from
  an isolated passport number. [Malaysia TIN sheet, OECD copy](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/malaysia-tin.pdf),
  [Immigration application checklist](https://www.imi.gov.my/wp-content/uploads/2024/05/PERMOHONAN-KALI-PERTAMA-18-ATAS.pdf).

**Editions and open alternatives.**

PRADO dates its ordinary designs to 1 July 2006, 1 February 2010 and 1 October
2017. Immigration dates the launch of the ICAO-version e-passport to 2 February
2010. The 2006 entry describes perforated numbering on pages 7–32. The 2010
and 2017 records identify the ordinary designs. None of these records gives
an exhaustive visual-field composition for its edition. The illustrated 2020
book witnesses the A-plus-eight display in the 2017-era population.
[PRADO 2006](https://www.consilium.europa.eu/prado/en/MYS-AO-01001/index.html),
[PRADO 2010](https://www.consilium.europa.eu/prado/en/MYS-AO-02001/index.html),
[PRADO 2017](https://www.consilium.europa.eu/prado/en/MYS-AO-03001/index.html).

The new international passport launched on 30 June 2026, with phased
applications from 1 July and five- or ten-year validity for eligible adults.
The issuer's renewal interface receives earlier documents. These materials
leave the new model's full numbering open. The form's current-number example
`A1234567` has **seven** trailing digits. No second booklet-specific rule
was established for that width or for H/K with a shorter tail. It remains a
possible false-negative exposure for this bounded type. The 2022 accounting
table also uses that shorter example for its separate military number.
[Immigration's rollout notice](https://www.imi.gov.my/index.php/pengumuman/permohonan-pasport-malaysia-antarabangsa-baharu/),
[launch and effective date, Radio Televisyen Malaysia](https://berita.rtm.gov.my/nasional/senarai-berita-nasional/senarai-artikel/pma-versi-baharu-tawar-sah-laku-sehingga-10-tahun/).

**Grades and costs.**

- **A, H and K in the PMA renewal classifier.** SOURCED for that issuer interface, `my-passport-renewal-prefixes`. The issuer itself implements three first-character cases. Its regional labels supply no personal residence constraint.

- **Uppercase display followed by eight significant ASCII decimal positions.** CORROBORATED, `my-passport-eight-decimal-suffix`. The independent accounting instruction and tax-authority illustration witness the nine-character family. Purview explicitly describes the eight trailing digits. Prefix allocation by edition and legitimate serial ranges remain unknown.

- **Fixed A and eight variable decimals.** CORROBORATED for LEXICAL_ONLY generation from the accounting example and an independent illustrated booklet. The generator imposes no nonzero minimum, issuance range, regional meaning or national control.

- **Complete historical and July 2026 numbering.** UNSOURCED, `my-passport-allocation-history`. A single seven-digit form example and the three renewal categories cannot establish a complete national numbering history.

Unallocated numbers, nonordinary books and unrelated identifiers can match.
Other genuine numbers can be refused. Receipt and queue references, security
marks and the adjacent TD3 control remain separate. No population oracle was
used. This offline type establishes no issuance, assignment, nonassignment,
authenticity, uniqueness, holder identity, document status, expiry or travel
eligibility.

<a id="my-nric-provenance"></a>

## Malaysian National Registration Identity Card number

`my.nric` · `Stdnum\MY\Nric`

**Encoded fields.** `dateCode(): string` and `birthplaceCode(): string` preserve YYMMDD and the two PB digits. [IRBM 2020, §2](https://phl.hasil.gov.my/pdf/pdfam/MALAYSIA_TIN_NUMBER_AND_TIN_REGISTRATION_02122020.pdf) describes the “NRIC Number” as “YYMMDD-PB-###G” with PB “based on the place of birth”. The birth label follows this tax authority description. JPN’s published code lists identify codes and names without independently defining PB. Keep codes opaque across allocation periods. No century, place name or reliable sex determination follows.

Twelve digits with attainable YYMMDD, compact or 6-2-4 spelling.

**PARTIAL.** `my.nric` identifies the 12-digit civil number issued by the National Registration Department (JPN) to citizens and permanent residents. The Inland Revenue Board of Malaysia (IRBM) names the field “National Registration Identity Card Number (NRIC)” and describes “12 digits separated into three block by hyphens”. The identity number can serve as the functional equivalent of a tax number for an individual under the Common Reporting Standard. IRBM separately issues the income tax number. Its current jurisdiction sheet describes the NRIC alternative when the individual cannot supply their TIN. This warrants Person and Tax facets. [IRBM, Malaysia TIN Number and TIN Registration, §2](https://phl.hasil.gov.my/pdf/pdfam/MALAYSIA_TIN_NUMBER_AND_TIN_REGISTRATION_02122020.pdf), [jurisdiction TIN sheet, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/malaysia-tin.pdf)

- **Alphabet, width and spelling.** **SOURCED.** IRBM prints `YYMMDD-PB-###G` and two explicitly labelled NRIC examples. Its jurisdiction sheet also illustrates the compact 12-digit identity field on a passport, separately from the passport number. Preserve every ASCII decimal digit, including a leading zero. Accept bare digits or exactly the two printed ASCII hyphens. Other spacing or punctuation can require manual transcription.

- **Date positions.** **SOURCED.** IRBM assigns the first six positions to year, month and day and illustrates the date prefix for 16 September 1963. Reject a date that cannot exist in any compatible Gregorian century. Thus `000229` can represent a leap day and `010229` cannot. A two-digit year alone cannot establish a century, age or a future date. The number carries no century getter. The parser gives no detection credit for a non-future date because the century is unknown.

- **Birthplace and final four positions.** **SOURCED** for IRBM's contemporary breakdown into two birthplace digits, three JPN-generated digits and one terminal digit. JPN publishes tables for Malaysian states and overseas births, including 82 for an unknown state. The Election Commission also records historical overseas use of 71. **UNSOURCED** for a universal rejecting table or serial allocation (`my-nric-allocation`). All two-digit birthplace and four-digit suffix values pass, including unassigned combinations. [JPN state codes](https://www.jpn.gov.my/informasi/kod-negeri/), [JPN country codes](https://www.jpn.gov.my/informasi/kod-negara/), [Election Commission, issues 3 and 6](https://ppn.spr.gov.my/perak/wp-content/uploads/2012/07/the-electoral-roll-issues-and-clarifications.pdf).

- **Last digit and checksum.** IRBM describes an odd/even sex convention. In its clarification the Election Commission reports that JPN can issue either parity to either sex. The terminal digit does not support an unconditional holder-sex inference. Neither source specifies a checksum. No arithmetic or parity rejection is applied.

- **Card generations.** JPN says that replacement by the new-generation MyKad leaves its number unchanged. The historical old identity card number is a separate input field on government forms. The parser covers the documented 12-digit series. Earlier card layouts, army and police identifiers and physical card validity are outside its scope. [JPN MyKad FAQ](https://www.jpn.gov.my/soalan-lazim/slkadpengenalan/), [Public Service Department HRMIS FAQ, p.133](https://docs.jpa.gov.my/docs/hrmis/Soalan-Lazim-HRMIS-2.0/133/).

The independent corpus uses the two IRBM formatting illustrations and synthetic date, serial and separator boundaries. The examples establish spelling rather than assignment. No personal register was queried. A historically issued date or exceptional transcription outside the documented envelope remains an open false-rejection risk. No public JPN test-number pool was established. String conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the value.

**Native generation.**

IRBM contemporary NRIC fields with a 1985 birth date, JPN Johor code 01 and four decimal suffix positions. No sex is declared. One draw selects day 1 through 365 of 1985. Then draw 0 through 9999 and pad to four digits. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="my-poskod-provenance"></a>

## Malaysian poskod

`my.poskod` · `Stdnum\MY\Poskod`

`my.poskod` represents the Malaysian postcode (poskod). The UPU Malaysia sheet identifies “Postcode” and specifies “5 digits to the left of the locality name”. It gives 50670 for the national mail processing unit, 88990 in Kota Kinabalu and 91207 in Kunak. The Malaysian Treasury’s Pos Laju schedule labels its column “POSKOD” and gives 01000 for Kangar. **SOURCED** for five contiguous decimal positions, preserving the initial zero. The same five-character representation applies to street delivery, P.O. boxes and postal-service delivery. [UPU Malaysia sheet, pp. 1–2](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mysEn.pdf) · [Treasury circular PK 2.1, appendix 2.0, table 1](https://jknkelantan.moh.gov.my/htm/v1/wp-content/uploads/2024/07/25_PK_2_1_04012022.pdf)

**Generation and limits.** The UPU diagram identifies the delivery area and main delivery office within the code. Pos Laju’s regional service-coverage intervals answer a particular service question. Parsing the five positions includes potentially unused combinations and does not test those intervals, state, locality or address. The native Faker pads one draw from 0–99999. [UPU Malaysia sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mysEn.pdf)
