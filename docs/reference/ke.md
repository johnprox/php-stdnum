# Kenya

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Kenyan delivery post office code](#ke-postcode-provenance)
- [Kenyan KRA Personal Identification Number](#ke-pin-provenance)
- [Kenyan ordinary passport numbers](#ke-passport-qualification)

<a id="ke-postcode-provenance"></a>

## Kenyan delivery post office code

`ke.postcode` · `Stdnum\KE\Postcode`

`ke.postcode` represents the Kenyan delivery post office code.

The Postal Corporation of Kenya defines its postcodes as identifiers for individual post offices, using regional prefixes and an office order. The UPU sheet labels the field “Postcode” and requires “5 digits below delivery post office.” Its examples are Nakuru 20100 and Nairobi GPO 00100. The government’s national addressing policy §2.5 confirms the five-digit system and explicitly discusses loss of leading zeros in numeric storage. Five contiguous ASCII digits, including initial zeros, are **SOURCED**. [Postal Corporation of Kenya mail services](https://posta.co.ke/services/services/) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/kenEn.pdf) · [National Addressing Policy on postal office and previous formats](https://ict.go.ke/sites/default/files/2024-09/National%20Addressing%20Policy%20-%20March%202023.pdf)

The P.O. box number preceding the office name is a different field. Post offices serve multiple properties and the old region structure need not align with present counties. No regional assignment or building-level geocoding is performed. The Faker draws 00100–00199, preserving the zeros and using the Nairobi example’s first three positions. Some generated suffixes can be unallocated.

<a id="ke-pin-provenance"></a>

## Kenyan KRA Personal Identification Number

`ke.pin` · `Stdnum\KE\Pin`

**Encoded fields.** `getHolderTypeCode(): string` returns A for the individual series or P for the entity series described by Kenya’s jurisdiction sheet. A sole proprietor can use an individual PIN. The letter does not verify the holder or registration, and the final letter supplies no independently qualified category.

Current KRA number with A or P, nine decimal digits and a capital letter.

**PARTIAL, format-only.** The Kenya Revenue Authority (KRA) issues one tax identifier across tax heads. Its guidance calls it “a Personal Identification Number used while doing business with Kenya Revenue Authority”. Individuals, including sole proprietors, and legal entities receive it. `ke.pin` has Tax, Person and Company facets. KRA limits use by another person, with written authorisation for tax agents in the circumstances it specifies. [KRA registration guidance](https://www.kra.go.ke/individual/individual-pin-registration/learn-about-pin), [Kenya jurisdiction sheet, §§I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/kenya-tin.pdf).

**SOURCED for the current prefix, width, alphabet and spelling.** KRA's 2021 electronic register specification names the purchaser’s PIN and requires A or P, nine numerals and an alphabetic terminal character. The jurisdiction sheet prescribes capitals, forbids hyphens and identifies A for individuals and P for entities. eTIMS Appendix 3 provides examples with each prefix and a final Z. The jurisdiction sheet uses the same bodies ending in X. Accept exactly `[AP][0-9]{9}[A-Z]`, including zero-leading bodies and all 26 final letters. Preserve every character. The prefix supplies no proof about a holder. [Electronic Tax Register Specifications v2.0, p. 20, PINOfBuyer](https://www.kra.go.ke/images/publications/Revised-Electronic-Tax-Register-Specifications-V2.0_14July2021.pdf), [KRA eTIMS, Appendix 3](https://www.kra.go.ke/services/service/16).

**UNSOURCED for a terminal control equation or historical allocation** (`ke-pin-allocation`). The KRA publications above identify an alphabet, without specifying how the registry selects the serial or letter. Fabricated bodies and substituted letters can pass. These publications do not qualify every form issued before the 2021 specification. Earlier spellings outside the documented format could be rejected. The corpus uses KRA's illustrative values and synthetic changes. No holder or active status was checked. Allocation of the body and suffix remains unchecked. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

KRA PINOfBuyer P-class entity field with nine decimal positions and one uppercase ASCII letter. The suffix is chosen lexically, without an issuer equation. Draw 0 through 999999999, padded to nine digits, then letter offset 0 through 25 from A. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="ke-passport-qualification"></a>

## Kenyan ordinary passport numbers

**BLOCKED for validation and generation**, reviewed 24 November 2026. Kenya
has identifiable ordinary passport series. The suffix width and alphabet of
the assigned number remain unqualified for each series.

**Assigned field and historical models.**

**SOURCED.** Regulation 12 of the Kenya Citizenship and Immigration
Regulations (Legal Notice 64 of 2012) states “The Kenyan passport or travel
document issued by an immigration officer shall bear the—” and lists
“passport number” at (i), separately from number of pages at (o). Regulation
11 identifies Form 19 as the application. A May 2023 issuance confirmed by
Immigration to the Ombudsman distinguishes the application’s R No. from a
redacted passport number beginning CK. The reported redaction cannot
establish a decimal suffix. The national ID and eCitizen application and
payment references identify the person or transaction.
[Regulations, regs. 11–12 and Form 19](https://new.kenyalaw.org/akn/ke/act/ln/2012/64/eng%402024-10-01/source),
[Commission on Administrative Justice, “Passport Issued Five Years Later”](https://www.ombudsman.go.ke/passport-issued-five-years-later).

**SOURCED for model identity.** PRADO catalogues KEN-AO-02001 with the
qualification “Probably first issued in 2008”. KEN-AO-03001 is a 34-page
ordinary book with an East African Community cover, dated 1 July 2015. Its
“Numbering” entry describes an inner-page security feature without stating a
composition rule for the biodata number. Both catalogue numbers identify
models. The EAC records Kenya's public introduction of the EA e-passport on
1 September 2017. The Directorate announced 30 November 2022 as the migration
deadline. These dates describe different events.
[PRADO 02001](https://www.consilium.europa.eu/prado/en/KEN-AO-02001/index.html),
[PRADO 03001](https://www.consilium.europa.eu/prado/en/KEN-AO-03001/index.html),
[East African Community](https://www.eac.int/immigration/migration-management/ea-e-passport),
[Kenya News Agency, 23 September 2022](https://www.kenyanews.go.ke/kenyans-have-until-november-2022-to-replace-old-passport/).

**Current series and open rule.**

**SOURCED for booklet options.** The Directorate lists “Ordinary passports”
in A, B and C series of 34, 50 and 66 pages. It lists diplomatic passports
and temporary permits separately. **CORROBORATED for observed number series.**
The Danish National ID Centre, 25 April 2024, p. 1, connects the three
ordinary variants to their passport numbers. It attributes AK, BK and CK
respectively to “the specimens NIDC has received”. The cited basis is its
own reference material. The Kenyan Ombudsman's case independently confirms
CK in an issued number. Neither source defines every remaining position.
[Directorate of Immigration Services](https://immigration.go.ke/passport-section/),
[issuer’s series table](https://immigration.go.ke/type-and-fees/),
[Danish National ID Centre, pp. 1–2](https://fln.dk/media/mckffdb0/keny285.pdf).

**UNSOURCED for an exact ordinary grammar or Faker domain.** Reopen on a
national issuance or document-examination specification identifying the
printed passport number, its full positions and their alphabet for a named
ordinary series. Inferring decimal width, leading-zero treatment, or a fixed
prefix list from examples could reject issued numbers. Accepting a generic
alphanumeric field would admit unrelated references. MRZ controls, blank-stock
codes and another EAC member's rules supply no missing position. No
personal-population existence check was available.

**Open questions**

**SOURCE_BLOCKED.** The EAC records the 2017 introduction. Kenya’s Ombudsman records an issued CK number. The NIDC distinguishes AK, BK and CK in the ordinary specimens it examined. Neither identifies every tail position. Public KYC format checks also admit six to twelve alphanumerics across their service. [EAC ePassport](https://www.eac.int/immigration/migration-management/ea-e-passport) · [Kenyan Ombudsman](https://www.ombudsman.go.ke/passport-issued-five-years-later) · [KYC interface](https://docs.uselira.com/identity/kenya)

stdnum-js 1.16.0 accepts the complete cleaned field matching `[A-Z]{1,2}[0-9]{6,8}`. The module cites Immigration, Smile ID and Wikipedia and acknowledges uncertainty on digit counts. Tests exercise A/seven digits and AK/six digits. The parser admits all one- and two-letter initials with six to eight digits. The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ke/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ke/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** A dated ordinary AK, BK or CK suffix rule from Immigration or a document examiner. Validation and native generation remain blocked.
