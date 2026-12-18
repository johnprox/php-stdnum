# Mozambique

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Mozambican civil identification number on the Bilhete de Identidade](#mz-bi-provenance)
- [Mozambican Número Único de Identificação Tributária](#mz-nuit-provenance)
- [Mozambican ordinary passport number](#mz-passport-qualification)
- [Mozambican postal addressing code, 2019 edition](#mz-cep-provenance)

<a id="mz-bi-provenance"></a>

## Mozambican civil identification number on the Bilhete de Identidade

`mz.bi` · `Stdnum\MZ\Bi`

**BI layout.** `usesModernLayout(): bool` identifies the thirteen-character
form, also seen on the 2008–2018 model.
`provinceCode(): ?string`, `districtCode(): ?string`,
`sequenceNumber(): ?string` and `controlCharacter(): ?string` read
two, two, eight and one characters respectively. All four return `null`
for both shorter forms. The control is unverified. These are positional
readings. Law 6/2022 art. 24 and Decree 34/2026 art. 28 describe birth
province and district, with Maputo city and KaMpfumo district codes for
births abroad or aboard. Width alone cannot date a card, establish the
assignment rules for earlier models or prove a birthplace.

**PARTIAL.** The Serviços de Identificação Civil issue the national citizen's Bilhete de Identidade. Law 6/2022 art. 24 names “um número de identificação civil, constituído por 13 caracteres” under which successive cards are issued. Decree 34/2026, published and effective on 16 July 2026, repeats the structure in art. 28 of its annex. The Person facet describes the continuing identification number. The decree is printed in the complete official issue made available by the communications regulator, beginning at Gazette p. 1151. [Law 6/2022, art. 24, p. 969](https://archive.gazettes.africa/archive/mz/2022/mz-government-gazette-series-i-dated-2022-06-20-no-117.pdf) · [Decree 34/2026, annex art. 28, p. 1154](https://www.incm.gov.mz/wp-content/uploads/2026/08/Decreto-no-362026-Regulamento-de-Licenciamento-de-Telecomunicacoes-e-de-Recursos-Escassos.pdf) · [Imprensa Nacional issue index](https://inm.gov.mz/pt-br/content/br-n%C2%BA-134-de-160726-boletim-da-rep%C3%BAblica-i-serie)

- **Current components.** **SOURCED** for two birth-province positions, two birth-district positions, eight sequence positions and one control. Art. 28(2) assigns the Maputo city and KaMpfumo district codes for births outside the country or aboard. The issuer's training cards show twelve digits plus an uppercase character in the numbered field. The numeric geographical spelling is **CORROBORATED** by these cards and the separate NUIC register's numeric codes. The latter decree names the place of civil registration and includes a foreign-person route. Those class and allocation rules cannot be transferred to the BI. Accept twelve decimal digits followed by an uppercase ASCII letter or digit. Leading zeros remain significant. [2026 decree, art. 28](https://www.incm.gov.mz/wp-content/uploads/2026/08/Decreto-no-362026-Regulamento-de-Licenciamento-de-Telecomunicacoes-e-de-Recursos-Escassos.pdf) · [DNIC, slides 8 and 15][source-1] · [Decree 44/2010, arts. 2–6, 9–10](https://archive.gazettes.africa/archive/mz/2010/mz-government-gazette-series-i-supplement-no-5-dated-2010-11-02-no-43.pdf).

- **Historical forms.** **SOURCED** for the illustrated spellings. DNIC's dated history identifies the printed BI field on a post-independence handwritten card with seven decimal digits and a 1999–2007 model with nine digits followed by one uppercase letter. The 2008–2018 model has the longer field. Decree 11/2008 art. 8 preserved earlier documents pending replacement. Accept the two shorter shapes without interpreting their components under the 2022 law. The colonial Portuguese issuing authority and other widths, transition dates and geographical variants remain outside the qualified profiles. **UNSOURCED** for exhaustive widths within earlier generations. [DNIC historical slides 5–8, 14–15][source-1] · [Decree 11/2008, arts. 1, 5 and 8](https://archive.gazettes.africa/archive/mz/2008/mz-government-gazette-series-i-supplement-no-3-dated-2008-04-29-no-17.pdf).

- **Controls and separate fields.** **SOURCED** for the single control position on the modern civil number. The current decree specifies one character “de controlo”. **UNSOURCED** for its equation, an exclusively alphabetic terminal across generations or an exhaustive regional-code table. Mistyped controls, unknown geographical codes and unissued sequences pass. The issuer's front and back images distinguish the civil number from the physical serial used in the machine-readable field. NUIT belongs to the tax register. Neither serial nor NUIT is appended to the BI. [2022 law, art. 24](https://archive.gazettes.africa/archive/mz/2022/mz-government-gazette-series-i-dated-2022-06-20-no-117.pdf) · [DNIC, slide 15][source-1] · [NUIT provenance](mz.md#mz-nuit-provenance).

The DNIC presentation supplies issuing-authority examples. Only synthetic fields and its explicitly marked SPECIMEN are used in fixtures. No citizen, immigration, tax or biometric lookup ran. Unknown past spellings and the population-wide reality test remain open. There is no issuer-reserved constructive domain for a Faker. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Modern Mozambican BI with the observed province/district spelling 11/01, eight sequence digits and a lexical uppercase closing character. After 1101 draw 0–99999999 padded to eight places, then one A–Z offset 0–25. The library fixes the illustrated place fields and restricts the closing character to a letter without computing it. Earlier card editions and civil-register NUICs are distinct. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="mz-nuit-provenance"></a>

## Mozambican Número Único de Identificação Tributária

`mz.nuit` · `Stdnum\MZ\Nuit`

**Tax registration fields.** Both [the 2003 decree, art. 1][source-2]
and [its 2012 successor, art. 4][source-3] define the same fields.
`entityTypeCode(): string` returns the first digit,
`sequenceNumber(): string` the next seven and `checkDigit(): string`
the last. Both compact and spaced inputs preserve all zeros. The library
neither identifies an entity from the code nor verifies the check.

Nine decimal digits, compact or in three groups of three separated by single spaces.

**PARTIAL.** The tax administration assigns the Número Único de Identificação Tributária (NUIT) to natural persons, legal persons and equivalent entities. The Government Gazette separately records holders' registration in the Registo das Entidades Legais (NUEL). Each number belongs to its own register. Tax, Company and Person describe NUIT uses without identifying a particular holder. [Decree 52/2003, annex art. 1][source-2], [Government Gazette, Series III, 10 December 2018, p. 8275](https://www.portaldogoverno.gov.mz/por/content/download/10362/80938/version/1/file/BR_240_III_S%C3%89RIE_2018.pdf)

- **Width and component positions.** **SOURCED.** Decree 52/2003 art. 1(2) named the NUIT and specified “9 dígitos, repartido em 3 partes”. Decree 28/2012 replaced it. The successor's art. 4 retains one entity-class digit, seven sequential digits and one final control digit. The implementing Finance Ministry instructions for both individual and entity registration explicitly require nine digits. Keep zeros in every position, including the start. Issuance of each possible category or sequence does not follow. [2003 decree][source-2], [Imprensa Nacional, 2012 decree and repeal](https://www.inm.gov.mz/pt-br/content/conselho-de-ministros-suplemento-n%C2%BA-1-de-260712-pag-316-1-16-br-n%C2%BA-30-boletim-da-rep%C3%BAblica-i), [Decree 28/2012 transcription, arts. 3–5][source-3], [Finance Ministry implementing forms, Series I No. 23, 2013][source-4].

- **Presentation.** **SOURCED.** The Gazette records a named company's NUIT in three three-digit groups with spaces, followed by its separately labelled legal-register number. Accept the nine compact digits or those three groups separated by single ASCII spaces. Canonicalization removes the two spaces. Punctuation, arbitrary separation or appending an establishment ordinal leaves these presentations. [2018 corporate notice, p. 8275](https://www.portaldogoverno.gov.mz/por/content/download/10362/80938/version/1/file/BR_240_III_S%C3%89RIE_2018.pdf).

- **Class and terminal controls.** **SOURCED** for the existence and locations of the class and terminal control. **UNSOURCED** for an exhaustive first-position allocation table, terminal weights, modulus, exceptional residues, and all-period applicability. The decrees and registration instructions name the fields but do not give that arithmetic. Accept all decimal positions. Mistyped controls, incompatible class codes, or a same-width NUEL may pass. Historical presentations before the reviewed instruments remain open. [2003 decree, art. 1][source-2], [2012 decree, art. 4][source-3].

- **Establishments and title holders.** **SOURCED.** The M/02 Sucursal instructions require the nine-digit head-office NUIT and a separate branch ordinal. Article 5(7) provides for a specific NUIT per mining title or petroleum concession contract. The person-to-number relationship can depend on context. The validator does not append a branch code, compute a suffix or establish a particular permit. [Branch form instructions, 2013][source-4], [Decree 28/2012, art. 5(7)][source-3].

AT's register-form listing identifies M01S for natural persons, M01C for legal or equivalent entities, and M02 for branch activity, with publication entries dated 5 August 2026. The M01C PDF identifies the entity NUIT in block 2. Direct retrieval of the 2026 M01S and branch PDF bodies returned gateway timeouts. Their 2026 listings and the Finance Ministry's complete gazetted models were available for review. Those model instructions distinguish the head-office number, branch order and separate identity-document fields. The 2018 official company notice supplies reality evidence. No live taxpayer verification or registration was requested, and personal-record existence remains untested. Synthetic fixtures cover all decimal endpoints, leading zeros, both spellings and near-miss formatting. No reserved generator domain or qualified terminal equation was established. String conversion and JSON return canonical text. Select the masked format for display. [AT registration forms](https://www.at.gov.mz/formularios-registo), [Finance Ministry form models and instructions][source-4]

**Native generation.**

Nine-place corporate NUIT with class digit 4 as observed in a 2018 Gazette notice, seven sequence digits and an opaque check. After 4 draw 0–9999999 padded to seven places and one digit 0–9. Class 4 is an observed example. The library selects sequence and control without simulating assignments, branch ordinals or mining titles. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="mz-passport-qualification"></a>

## Mozambican ordinary passport number

**BLOCKED for validation and generation.** The sources distinguish the
personalised passport number from the booklet perforation. Across three
ordinary designs, the examples do not establish the variable positions of
a common or generation-specific issuing series.

**SOURCED for identity and authority.** Decree 13/2008, arts. 1 and 4,
distinguishes ordinary, service and diplomatic passports and assigns ordinary
issuance to the national and provincial migration services and diplomatic or
consular representations. Article 8 provides for the replacement of earlier
passports. Annex 6(b)(xi) describes perforated series and numbers, and 9(c)
places the series and number on page one. Annex 10 names the field on page two
as “Número do Passaporte”, separate from type, country code and identity-card
number. The decree gives no alphabet or decimal count for that field.
[Official gazette, pp. 130-(13)–(14)](https://archive.gazettes.africa/archive/mz/2008/mz-government-gazette-series-i-supplement-no-3-dated-2008-04-29-no-17.pdf).

- **Circa 2000.** The two blank biodata leaves show perforations. The recto orientation on page 3 reads AB followed by six zeros, alongside a separate SPECIMEN perforation. Neither leaf shows a completed and labelled passport number. [PRADO MOZ-AO-01001](https://www.consilium.europa.eu/prado/en/MOZ-AO-01001/index.html), [page 2](https://web.archive.org/web/20190320072748id_/https://www.consilium.europa.eu/prado/images/129149.JPG), [page 3](https://web.archive.org/web/20190320072749id_/https://www.consilium.europa.eu/prado/images/129150.JPG).

- **April 2010.** The marked specimen explicitly labels “Passaporte n° / Passport N°” and fills it with SAMPLE 024. Its PP type, MOZ country code and identity-card number each occupy a separate field. The example supplies no production series for the six letters or three digits. [PRADO MOZ-AO-02001](https://www.consilium.europa.eu/prado/en/MOZ-AO-02001/index.html), [biodata page](https://web.archive.org/web/20190330053851id_/https://www.consilium.europa.eu/prado/images/134169.JPG).

- **2019 personalisation.** Mühlbauer ID Services describes implementing Mozambique's document system. Its 21 March 2019 specimen identifies type PN and visibly prints A30700510 as the passport number. The facing page is perforated AB0700510. The MRZ repeats the visual number with check digit 6, which distinguishes its second character 3 from B. That check belongs to the MRZ. [Supplier account and specimen, pp. 4–5](https://silicontrust.org/wp-content/uploads/2022/11/VAULT_35_WEB.pdf).

**UNSOURCED for rejecting rules or construction.** Danske Bank specifies
“Mozambique Passport Number” with the receiving mask `99XX99999`. Neither
personalised specimen confirms that arrangement. The illustrations also
provide no evidence that a conventional issuing range varies six or seven digits
after a letter prefix. A validator based on the perforation would refuse the
visual number on the supplier's own specimen. A general nine-position rule could
admit unrelated alphanumerics and refuse other historical widths. No national
control, separator, exhaustive earlier or later allocation, or independently
constructible ordinary subset was qualified. Reopen with an issuing
instruction or corroborating specification for the personalised field.
No holder or issuance lookup was performed.
[Bank receiving specification, p. 7](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

**Open questions**

**SOURCE_BLOCKED.** The 2019 ordinary Type PN design distinguishes a one-letter/eight-digit printed document number from its two-letter/seven-digit perforation. The 2010 sample string and SENAMI’s consular process do not connect those fields across generations. [Mozambican mission and SENAMI service](https://mozambique.org.br/wp/?page_id=5879) · [PRADO 02001](https://www.consilium.europa.eu/prado/en/MOZ-AO-02001/index.html)

Both JavaScript pins accept the cleaned field matching `[A-Z]{2}[0-9]{6,7}`. The unchanged specs exercise AC/six and AB or MZ/seven tests accept the two-letter families while a test rejects exactly the layout shown in the 2019 visual field. The OFAC list, Wikipedia, a PRADO edition entry and an unavailable legacy ICAO link do not bridge the perforation to the visual number. No test identifies a class or issuing generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mz/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mz/passport.spec.ts) · [Normalization, checksum and Python coverage](../development/research.md#comparing-implementations)

**Open evidence question.** Obtain a same-edition rule for the printed field, independently of booklet perforation. Validation and native generation remain blocked.

<a id="mz-cep-provenance"></a>

## Mozambican postal addressing code, 2019 edition

`mz.cep` · `Stdnum\MZ\Cep`

**Accepted, bounded historical profile.** `mz.cep` covers the six-digit Código de Endereçamento Postal (CEP) issued under Decree 28/2019 from 12 April 2019 until repeal on 18 September 2024. Article 3 states “O presente CEP é composto por seis algarismos” and separates the final administrative-post pair from the first four digits. Article 4 sets the province codes 01–11. The annex publishes complete issued codes, including 0101-01 and 0102-07. INCM still prints the latter for its Malanga office. Its current official address illustrates continued use of an older assignment. [Decree 28/2019, arts. 1, 3–4 and annex](https://archive.gazettes.africa/archive/mz/2019/mz-government-gazette-series-i-dated-2019-04-12-no-71.pdf) · [INCM, 2019 CEP and regulator address](https://www.incm.gov.mz/2019/07/24/disponivel-primeiro-codigo-postal-de-mocambique-independente/)

**SOURCED.** Six ASCII digits with an optional hyphen after the fourth. Canonical text preserves all zeros. Separated presentation restores the hyphen. The first two digits cover the eleven provinces in the period and provide regional corroboration. The remaining four digits describe district and administrative post. Their allocations are unchecked.

**Current coverage gap.** Decree 74/2024 introduced a different eight-digit CEP in groups of five and three, with a distinct capital variant. INCM’s October 2026 rollout and education notice confirms the new specification. The inspected implementation material and published regulator address leave a complete *assigned eight-digit value* unverified. The selector’s registered name expressly identifies the 2019 edition. Extend the profile when an official current complete value can corroborate the implemented field. The 2005 UPU four-digit office-routing examples and the pre-2019 ten-digit CEP mentioned by INCM remain separate historical evidence. [Decree 74/2024, arts. 3–9](https://www.incm.gov.mz/wp-content/uploads/2025/10/CEP-Revisto.pdf) · [INCM, October 2026](https://www.incm.gov.mz/2026/10/16/cep-podera-melhor-prestacao-dos-servicos-no-pais/) · [UPU, March 2005](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mozEn.pdf)

**Generation.** Generate a 2019 value only. Retain 0102 and make one inclusive draw from 01 through 11 for the last two digits, following the Nhlamankulu entries in the annex. Generated values can match historical allocations. Current assignment, locality and deliverability require separate evidence.

[source-1]: https://www.intic.gov.mz/wp-content/uploads/2023/04/DNIC-SISTEMA-DE-IDENTIFICACAO-CIVIL.pdf
[source-2]: https://archive.gazettes.africa/archive/mz/2003/mz-government-gazette-series-i-dated-2003-12-24-no-52.pdf
[source-3]: https://mooremz.co.mz/wp-content/uploads/2026/09/Regulamento-do-NUIT_2012_Moore.pdf
[source-4]: https://archive.gazettes.africa/archive/mz/2013/mz-government-gazette-series-i-dated-2013-03-20-no-23.pdf
