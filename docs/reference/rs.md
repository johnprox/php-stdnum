# Serbia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Serbian nine-digit tax identification number](#rs-pib-provenance)
- [Serbian ordinary passport numbers](#rs-passport-provenance)
- [Serbian postal address code](#rs-pak-provenance)
- [Serbian unique master citizen number](#rs-jmbg-provenance)

<a id="rs-pib-provenance"></a>

## Serbian nine-digit tax identification number

`rs.pib` · `Stdnum\RS\Pib`

**Encoded fields.** `serialNumber(): string` reads the eight-digit registration sequence defined by [article 2 of the PIB rulebook][source-1]. `checkDigit(): string` returns the verified ninth digit. The sequence alone cannot identify the taxpayer category.

**PASS for the nine-digit PIB.** The Serbian Tax Administration's published rulebook names the field “пореског идентификационог броја (у даљем тексту: ПИБ)”. Article 2 assigns it centrally to legal persons, entrepreneurs, permanent establishments of nonresident entities and nonresident natural persons. A separate procedure covers registration through the Business Registers Agency (APR). The Tax Administration assigns the PIB and sends it to APR. The company registration number (matični broj), VAT registration status, tax payment reference and thirteen-digit civil JMBG remain distinct. [General PIB rulebook, Arts. 1–3][source-1], [APR procedure, Arts. 1–3](https://www.purs.gov.rs/upload/media/2025/2/4/382544/Pravilnikododeliporeskogidentifikacionogbroja.pdf).

- **Width, class and presentation.** **SOURCED.** Article 2 specifies nine numeric digits for the enumerated classes, eight for the registration sequence and one for the control. Bare ASCII digits are the supported interchange spelling. Article 2 separately uses the thirteen-digit Interior Ministry JMBG as the tax identifier for resident non-entrepreneur natural persons and certain agricultural/forestry taxpayers. That legal route belongs outside the nine-digit contract. No tax classification is derived from the digits. [General PIB rulebook, Art. 2][source-1].

- **Sequence.** **SOURCED.** Article 2 sets explicit inclusive endpoints 10000001 and 99999999. Retain interior zeros. The synthetics at the lowest and highest positions exercise inclusivity. Even the correct check digit cannot make a smaller prefix qualify. This range does not describe allocation within the interval. [General PIB rulebook, Art. 2][source-1].

- **Control.** **SOURCED.** Article 2 names “ISO 7064, MODUL (11,10)”. Begin with product 10. For each of the eight body digits, add it to the product, reduce modulo 10, substitute 10 for zero, double and reduce modulo 11. The terminal digit is (11 minus the final product) modulo 10. The authority prints its own PIB and a separately labelled company number in its procurement document. Its printed PIB verifies under this equation. The committed vectors use synthetic bodies including values next to both legal endpoints. [General PIB rulebook, Art. 2][source-1], [Tax Administration procurement document, section identifying the contracting authority](https://www.purs.gov.rs/upload/media/2025/2/4/699389/04KD-oslobaanjePDV.pdf).

General procedure began under the 2003 rulebook. The cited compilation includes subsequent amendments through 2018. The 2009 APR procedure as amended through 2023 refers matters left open to the general rulebook. No distinct earlier syntax is claimed. Valid syntax may identify an unissued, cancelled or incorrectly attributed value. No register or holder data was consulted. The native Faker draws one serial across the inclusive Article 2 interval and computes the ISO 7064 MOD 11,10 terminal digit. It generates exclusively the nine-digit route. No allocation-safe series was established for the included natural persons or businesses. String conversion and JSON return canonical text. Select the masked format for display. On 101 independently adjudicated fixtures, Python accepted seven PHP negatives and JavaScript accepted six. Both accepted the two range endpoints and also accepted 100000008, whose correctly checked eight-digit body falls one below the statutory minimum.

<a id="rs-passport-provenance"></a>

## Serbian ordinary passport numbers

`rs.passport` · `Stdnum\RS\Passport`

This profile covers **SOURCED nine-decimal representation** in the
Serbian passport-model regulation, including the ordinary 2026 model. Complete
national history, allocation and document-class differentiation remain PARTIAL.
`Stdnum\RS\Passport` accepts exactly `[0-9]{9}` without changing input case,
removing whitespace, substituting Unicode characters or dropping zeros.
Detection is FORMAT_ONLY. No national checksum or first-digit exclusion is added.

The independently qualified LEXICAL_ONLY Faker makes nine decimal draws. It
constructs text inside that lexical domain, with no assignment, nonassignment,
reservation, uniqueness, fictional-holder or usable-document guarantee.

No real-holder passport corpus,
existence request or document-status lookup was used.

1. **Identifier identity, width and decimal alphabet — SOURCED.** The Serbian
   Interior Ministry's [passport-model regulation, official consolidated text](https://reg.pravno-informacioni-sistem.rs/api/viewdoc?doctype=reg&regactid=440064&uuid=f8371e42-8c58-4486-bb26-56fff363967d)
   is titled *Правилник о обрасцима пасоша, дипломатског пасоша и службеног
   пасоша*. Article 1 includes the ordinary passport, separately from diplomatic
   and service passports. Article 5 identifies the passport-number field beside
   the document type and country code; Article 8 begins: “Број пасоша састоји се
   од девет цифара”. It describes the same national number printed on the cover
   and personal-data leaf and perforated through the book. This directly names
   the passport number, rather than JMBG, a personal identifier, an MRZ control,
   a PRADO model code or a visa number. Decimal ASCII text is the representation
   implemented; no typographic separators or Unicode substitutions are accepted.

2. **Generations and transition — SOURCED for the specified models.** The
   consolidation lists Official Gazette 7/2008, 37/2008, 9/2016, 36/2026 and
   40/2026. The retained transitional provisions say that passports issued on
   the 2008 and 2016 forms remain valid until their printed expiry. The 2026
   amendment begins application on 1 July 2026; it changes the physical model
   while Article 8 retains the nine-digit national number. The earlier
   [PRADO ordinary SRB-AO-01001](https://www.consilium.europa.eu/prado/en/SRB-AO-01001/index.html)
   independently identifies the ordinary citizen passport first issued
   1 July 2008. Its descriptive text is not used to manufacture another number
   rule. The library accepts the qualified number representation without
   requiring an issue date or making an expiry/status decision. Pre-2008,
   emergency and other unqualified historical families remain outside the
   certified scope; no comprehensive national-history claim is made.

3. **Allocation and overlapping classes — UNSOURCED
   (`rs-passport-allocation-history`).** No complete allocation table or
   separate national checksum was obtained from the reviewed regulation or
   PRADO record. None is invented. The envelope contains 1,000,000,000 strings,
   including all-zero and zero-leading strings whose issuance is not claimed.
   Unknown allocation permits false positives. Diplomatic/service numbers can
   occupy the same lexical domain, so a string match cannot establish that a
   physical passport is ordinary. The validator extracts no holder, class,
   issuing office, date or travel eligibility.

5. **Pinned comparison and safe integration.** The inspected stdnum-js 1.16.0
   `src/rs/passport.ts`, SHA-256
   `97fa86f5e777cbfe1a122664ba7cc7ece46459fbf5806c820bd05d9be9d37967`,
   also uses nine decimal digits, but relies on observational/secondary
   commentary and performs Unicode/separator cleanup. It does not source this
   implementation; strict inputs and sensitive-output contracts make the
   identity mapping PARTIAL. String conversion and JSON return canonical text. Select the masked format for display.
   TD3 is separate; its check digit is never appended to this national number.

6. **Open reality and release risks.** No personal existence oracle or
   issued-population reality test is available here. The source-qualified
   rejecting rules therefore retain an open personal-identifier reality risk;
   no zero-false-negative claim is made. Syntax cannot prove issuance,
   authenticity, assignment/nonassignment, ownership, uniqueness, status,
   expiry or travel eligibility. Wider historical, class and allocation coverage remains open.

<a id="rs-pak-provenance"></a>

## Serbian postal address code

`rs.pak` · `Stdnum\RS\Pak`

Post of Serbia defines the “Postal Address Code (PAK)” as “a six-digit number indicating a part of the street”. The UPU identifies the same field, printed after the label PAK on the line below the delivery-office number and name. Its Bajmok example places 24210 beside the office name and prints PAK 456769 on a separate line. Other PAK examples include 142515 and 563052. **SOURCED** for the six contiguous ASCII digits of `rs.pak`. [Post of Serbia, Postal Address Code](https://www.posta.rs/eng/privreda/usluga.aspx?usluga=postal-services%2Fpostal-address-code-pak) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/srbEn.pdf)

**Contract and limits.** The field value excludes its label. The five-digit delivery-office number can coexist with the PAK and remains a separate unqualified field. UPU instructions exempt box, poste restante and military addresses from supplying a PAK. The selector asserts neither address requirements nor service availability in any particular territory. The lexical Faker pads a single draw from 0–999999 and performs no street-segment lookup.

<a id="rs-jmbg-provenance"></a>

## Serbian unique master citizen number

`rs.jmbg` · `Stdnum\RS\Jmbg`

**Encoded fields.** `birthDay(): int`, `birthMonth(): int` and
`birthYearSuffix(): string` retain the day, month and three year digits.
No millennium or age is inferred. `registerCode(): string` preserves
both register digits, including a leading zero. The field alone cannot
establish geographical origin or the issuing period.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the published serial band.
[Act 24/18, art. 4][source-2] identifies the “Matični broj” and specifies “muškarci 000−499, žene 500−999”.

Thirteen decimal digits with a possible Gregorian birth date in DDMMYYY positions.

**PARTIAL.** The 2018 act calls the *jedinstveni matični broj građana* a unique identifier of a citizen, and art. 3 says “Matični broj određuje se državljaninu Republike Srbije”. The Interior Ministry assigns the JMBG from the civil birth register, including consular registrations. A resident foreigner's administrative record and the physical identity card have different issuing identities. The PIB regulation, art. 2, gives JMBG a tax use for specified resident natural persons. The distinct nine-digit PIB remains separately registered. [Act 24/18, arts. 1–4][source-2] · [Ministry rule 115/20, arts. 1–2][source-3] · [PIB regulation, art. 2][source-1]

- **Width, components and spelling.** **SOURCED.** Art. 4 specifies “Matični broj se sastoji od 13 cifara” and defines six fields: day (2), month (2), year (3), registry area (2), sex/sequence (3) and control (1). The federal instruction's worked examples print the thirteen digits consecutively. Accept the contiguous ASCII field and retain every zero. Spaces, punctuation and the nine-digit tax number fail. [2018 act, arts. 4–6][source-2] · [Federal Gazette 36/77, item 480, printed pp. 1433–34](https://www.sistory.si/media/legacy/publikacije/48001-49000/48120/UL_FLRJ_1977-07-15_036.pdf#page=9).

- **Date.** **SOURCED.** Arts. 4 and 6 require the civil birth-register day, month and year. The three-digit year has no millennium indicator. Require a possible Gregorian date for that suffix. For example, 29 February is possible for suffix 000 (2000) and 200 (1200), but impossible for suffix 100. Inferring a single millennium, maximum age or chronological ordering from the field alone could reject a valid date. Malformed dates recorded before a correction remain an issuance risk. [Act, arts. 4, 6, 8–9][source-2].

- **Region and history.** **SOURCED by generation.** Art. 5 assigns areas 71–89 and 91–97 and uses 70 for consular registrations. Art. 12 preserves numbers and provides for qualifying numbers assigned in other former SFRJ republics. Art. 6 of the Interior Ministry rule describes reconciling those older numbers. An all-period exclusive region table is **UNSOURCED**. An unassigned area may pass. The two sequence partitions together occupy all three-digit values. [2018 act, arts. 4–5 and 12][source-2] · [Ministry rule, art. 6][source-3].

- **Historical arithmetic.** **SOURCED for the federal instruction.** Instruction 36/77, item 480, explicitly names the thirteenth control digit of the *enotna matična številka občanov* in the official Slovenian edition. Multiply positions 1–12 by 7, 6, 5, 4, 3, 2 twice and sum. For remainder 0 modulo 11 the digit is 0. Remainder 1 requires advancing the sequence and recalculating. Otherwise the digit is 11 minus the remainder. The Gazette gives three worked assignments demonstrating these branches. The public corpus includes the three unnamed official examples. [Federal Gazette, pp. 1433–34](https://www.sistory.si/media/legacy/publikacije/48001-49000/48120/UL_FLRJ_1977-07-15_036.pdf#page=9).

- **Current control.** **SOURCED** for a final digit calculated by the Serbian Interior Ministry using MOD 11. **UNSOURCED** for universal use of the federal weights and exceptional remainders across current allocations and retained records. The 2018 act repealed the 1976 enabling law. Its art. 6 names the method, and rule 115/20 refers to checking former-republic assignments, without specifying coefficients or remainder 1. The legal publisher's record of the federal instruction does not resolve that applicability. The birth year does not identify the issue period. The parser admits every final digit, including mistyped ones. [2018 act, arts. 6, 12 and 15][source-2] · [Ministry rule, art. 6][source-3] · [Federal instruction's publisher record](https://pravno-informacioni-sistem.rs/eli/rep/slsfrj/vlada/uputstvo/1977/36/1/reg).

A personal-number existence check and a reserved generation domain were unavailable. The statutory examples qualify the historical grammar and calculation, while present-day issuance, clerical exceptions, duplication and later changes of civil status remain unverified. Synthetic fixtures exercise both sequence partitions, leap boundaries, region and control exposure. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

**Native generation.**

Domestic historical JMBG for January 1985 and Belgrade area 71, using the lower sex/sequence partition and a single-digit MOD11 control. Draw a January day from 1 through 31 and a serial block from 0 through 49. The initial serial is ten times the block. The first serial ends in zero. A required advance adds two to the residue, so one step always suffices without a retry. Federal Gazette 36/77, item 480: weights 7,6,5,4,3, 2 twice, complement modulo 11, zero for remainder zero and advance the serial for remainder one. Article 1 names the “Jedinstveni matični broj građana”. Article 5 assigns “grad Beograd 71”. The text is a reproduction, so the historical regional value is CORROBORATED. Article 6 leaves annual same-day serial ranges to the authority. [Reproduced 1978 act, arts. 1, 5–6](https://www.scribd.com/document/392271509/ZAKON-o-Jmbg-Srbija) These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

[source-1]: https://purs.gov.rs/upload/media/2025/2/4/368701/Pravilnikoporeskomidentifikacionombroju-1.pdf
[source-2]: https://www.parlament.gov.rs/upload/archive/files/lat/pdf/zakoni/2018/2442-17%20lat.pdf
[source-3]: https://pravno-informacioni-sistem.rs/eli/rep/sgrs/ministarstva/pravilnik/2020/115/6/reg
