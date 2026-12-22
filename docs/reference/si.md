# Slovenia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [EMŠO](#si-emso-provenance)
- [Slovenian VAT (ID za DDV)](#si-vat-provenance)
- [Slovenian matična številka](#si-maticna-provenance)
- [Slovenian passport numbers: corroborated lexical representation and the 2026 transition](#si-passport-provenance)
- [Slovenian postcode](#si-postna-stevilka-provenance)

<a id="si-emso-provenance"></a>

## EMŠO

`si.emso` · `Stdnum\SI\Emso`

**Encoded fields.** `birthDay(): int`, `birthMonth(): int` and
`birthYearSuffix(): string` retain the day, month and three year digits.
These accessors do not supply a millennium or age. To validate the date, the parser adds 2000 to suffixes below 800 and 1000 to the rest. `registerCode(): string` preserves
both register digits, including a leading zero. The field alone cannot
establish geographical origin or the issuing period.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the published serial band.
[The formation regulation][source-1] calls this field “emšo” and gives “000-499 za moške in 500-999 za ženske”. See also [ZCRP, art. 8](https://pisrs.si/pregledPredpisa?id=ZAKO1708) for the updated register field.

### Validation rules

- Whitespace is stripped from anywhere in the input before any check; no other separator is tolerated (a dot or hyphen fails the digit check). **No separate grade**.
- Alphabet: after normalisation only the digits 0-9; an empty value or any other character -> InvalidFormat. **Sourced**.
- Length: exactly 13 digits after normalisation, else InvalidLength. **Sourced**.
- Positions 1-7 are the birth date DD MM YYY (2-digit day, 2-digit month, 3-digit year); with the century rule below the triple must be a real calendar date, else InvalidDate. **Sourced**.
- Century of the 3-digit year: YYY < 800 -> 2000 + YYY (2000-2799), otherwise 1000 + YYY (1800-1999) (`si-emso-century`). **Corroborated**.
- future birth date policy: a birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- NOT enforced: the register code RR (positions 8-9; 50 for Slovenia-native issuance, widened to 50-59 in 2024) is not validated; any two digits are accepted. **Sourced**.
- Positions 10-12 (SSS): serial whose band encodes sex (000-499 male, 500-999 female); every value 000-999 is accepted. **Sourced**.
- Check digit (position 13): K = 11 − (Σ wᵢ·dᵢ mod 11) over the first twelve digits with weights 7,6,5,4,3,2,7,6,5,4,3,2; remainder 0 gives K = 0; a mismatch -> InvalidChecksum. **Sourced**.
- Remainder 1 is not assignable: (11 − 1) mod 11 = 10 equals no digit, so every base whose weighted remainder is 1 is rejected (InvalidChecksum); the opposite of the davčna convention. **Sourced**.

**Rule sources**

- [Uredba o načinu določanja osebne identifikacijske številke, Uradni list RS št. 8/1999; si.emso grades the layout SOURCED to ZCRP čl. 8(2) as amended by ZCRP-B, Ur. l. RS 32/2024][source-1] — Vlada Republike Slovenije, Uradni list RS, Ur. l. RS 8/1999 (10. 2. 1999); retrieved 2026-07-23 (status: current). «Osebna identifikacijska številka v Republiki Sloveniji je trinajstmestna enotna matična številka občana (v nadaljevanju: emšo)...» «Številke od prvega do sedmega mesta emšoja so datum rojstva - 2-mestni dan, 2-mestni mesec in 3-mestna letnica.»
- Wikipedia JMBG / Enotna matična številka občana and python-stdnum si/emso. «three-digit-year `<800` → 2000s century split \| CORROBORATED \| Wikipedia JMBG / *Enotna matična številka občana* + python-stdnum `si/emso`; čl. 8(2) fixes *"tri mesta za letnico"* but not the `<800` split; reproduces the published example `0101006500499`»
- ZCRP čl. 8(2) (register-code semantics), ZCRP čl. 26(1) (retention) and MNZ, Navodila za določitev EMŠO — tuji državljani, 15. 6. 2012 — MNZ (for the circular), 15. 6. 2012 (MNZ circular). «osebam … pred 18. 2. 1999 … ohrani EMŠO, določen v drugi republiki nekdanje SFRJ»
- ZCRP čl. 8(2) — Ur. l. RS 72/06-UPB1, as amended by ZCRP-B, Ur. l. RS 32/2024.
- [Uredba o načinu določanja osebne identifikacijske številke, Ur. l. RS 8/1999, čl. 4, and ZPIZ Modul 11, Priloga 6][source-1] — Vlada Republike Slovenije (Uredba); ZPIZ (Modul 11), Ur. l. RS 8/1999, čl. 4; ZPIZ Modul 11, Priloga 6. «`K` — a weighted mod-11 check digit over the first twelve digits, weights `7 6 5 4 3 2 7 6 5 4 3 2`, `K = 11 − (Σ wᵢ·dᵢ mod 11)` with two seams: **remainder 0 → K = 0**, and **remainder 1 → the base is invalid** (no such EMŠO is ever issued).»
- [Uredba o načinu določanja osebne identifikacijske številke, Ur. l. RS 8/1999, 4. člen; ZPIZ Modul 11, Priloga 6][source-1] — Vlada Republike Slovenije, Uradni list RS, Ur. l. RS 8/1999 (10. 2. 1999); retrieved 2026-07-23 (status: current). «Kadar upravljavec CRP emšo določa in je ostanek pri delitvi enak 1, je razlika dvomestna in kontrolne številke ni mogoče izračunati. V takem primeru zaporedno število preskoči»

### Limits of the evidence

- **CORROBORATED.** Year-band century split (`<800` → 2000s, else 1000s) in the 3-digit year field (`si-emso-century`). The obtained Slovenian instruments state the EMŠO's field layout but not the century convention for the 3-digit year; the `<800` split is corroborated by Wikipedia's JMBG/EMŠO description and by python-stdnum, and reproduces the published examples. **Open question.** A Slovenian primary text stating the century convention for the EMŠO year field.

### Issuance and scope

**Identifier `SI.EMSO` — enotna matična številka občana.**

- **Issuing authority:** Ministrstvo, pristojno za notranje zadeve, as upravljavec Centralnega registra prebivalstva (Ministry of the Interior, manager of the Central Population Register)
- **English name:** Unique master citizen number / personal identification number
- **Structure as published:** 13 digits: positions 1-7 date of birth (2-digit day, 2-digit month, 3-digit year), positions 8-9 register code (50, widened to 50-59), positions 10-12 sequential number combined with sex (000-499 male, 500-999 female), position 13 kontrolna številka computed mod 11 with weights 7,6,5,4,3,2,7,6,5,4,3,2

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SI-UREDBA`). «Osebna identifikacijska številka v Republiki Sloveniji je trinajstmestna enotna matična številka občana (v nadaljevanju: emšo), ki jo določa ministrstvo, …».
- **Tax** — distinct identifier, not declared (`SI-FURS`).
- **Vat** — distinct identifier, not declared (`SI-FURS`).
- **Company** — distinct identifier, not declared (`SI-UREDBA`).

### Sources

- [Uredba o načinu določanja osebne identifikacijske številke, Uradni list RS št. 8/1999 (10. 2. 1999), 2., 3., 4. in 5. člen ter Priloga 1][source-1]. Vlada Republike Slovenije, Uradni list RS. Current (Base text as published in 1999. The widening of the register code from 50 to the range 50-59 is in ZCRP čl. 8(2), as amended by ZCRP-B, Ur. l. RS 32/2024: «- 8. in 9. številka: številka registra (šifre 50 do 59)». The Uredba's one amendment, Ur. l. RS 43/24, adds a paragraph to čl. 3 and leaves its register code at 50.), accessed 2026-07-23. `SI-UREDBA`. «Osebna identifikacijska številka v Republiki Sloveniji je trinajstmestna enotna matična številka občana (v nadaljevanju: emšo)... Številke od prvega do sedmega mesta emšoja so datum rojstva - 2-mestni dan, 2-mestni mesec in 3-mestna letnica. …»

- [Vpis v davčni register in davčna številka][source-2]. Finančna uprava Republike Slovenije (FURS). Current, accessed 2026-07-23. `SI-FURS`. Exact quotation unverified.

- [Jurisdiction's name: SLOVENIA — Information on Tax Identification Numbers][source-3]. Finančna uprava Republike Slovenije, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SI-OECD`. «The SI tax number (TIN) is the identification sign, which defines the taxpayer (individuals and legal entities). It is used for uniform specification and connection of data in the taxpayer's tax records, …»

**Ordinary complete-date Faker subset.**

Primary formation sources were freshly retrieved and read, including their
current status and amendments:

- **[Uredba OIŠ, arts 2–4](https://pisrs.si/pregledPredpisa?id=URED342), Vlada RS / Ministry of the Interior, PISRS NPB1 effective 2024-05-27; [1999 gazette][source-1].** “Osebna identifikacijska številka v Republiki Sloveniji je trinajstmestna enotna matična številka občana”. Thirteen digits; DDMMYYY; register 50; sex/serial 000..499 male,500..999 female; exact weights 7..2 repeated, remainder 0 gives 0 and remainder 1 skips the serial. SOURCED.

- **[ZCRP art 8](https://pisrs.si/pregledPredpisa?id=ZAKO1708), current PISRS NPB4; [ZCRP-B2024](https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2024-01-0916).** “EMŠO sestavlja trinajst številk”. Current field layout and sex bands; register range 50..59, preserving the ordinary 50 subset. SOURCED.

- **[Uredba amendment 2024](https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2024-01-1426), Vlada RS, effective 2024-05-27.** “Če je število EMŠO” introduces the next-register branch after a day's sex/serial capacity is exhausted. The Faker offers no overflow/allocation selector. SOURCED.

- **[Registri in evidence prebivalstva](https://www.gov.si/teme/registri-in-evidence-prebivalstva/), Ministry of the Interior, updated 2026-08-17.** “Enotna matična številka občana (EMŠO) je osebna identifikacijska številka v Republiki Sloveniji.” Current issuer guidance repeats layout, register and sex domains. SOURCED.

- **[Ministry explanatory material, EVA2023-1711-0026](https://e-uprava.gov.si/.download/edem/datoteka?disposition=inline&file=643262), physical p2.** “EMŠO je bil uveden leta 1976”; its formation discussion explicitly describes the last three digits of the birth year. This is an issuer explanation in draft legislative material, not a claim that the draft articles are enacted law. SOURCED for the stated forward year encoding; the broader inference remains CORROBORATED.

Both current PISRS register records report a valid instrument with no end date;
their current text was read in full. The 1999 original and 2024 amendment were
checked against that consolidation. All sources above were retrieved 2026-11-06.

The public signature is `fake(?DateTimeImmutable $birthDate = null,
?string $sex = null, ?int $seed = null, ?DateTimeImmutable $now = null): static`.
It generates complete civil dates 1900-01-01..2099-12-31 clipped at today, with
exact `male`/`female` sex or a random sex when omitted. These endpoints are an
explicit finite generation subset, not an authoritative limit on actual EMŠO
birth years. The encoded date is the supplied day/month and last three digits
of its known year. An explicit civil date retains its written date and skips
the date draw. Impossible dates, clocks and sex selectors are refused with
`InvalidArgumentException` before RNG creation. Strict wrong types and unknown
options retain PHP's errors.

Register 50 is fixed, and the serial stays within its sourced sex band. After
drawing its first two digits, the generator enumerates the ten possible final
serial digits and discards the unavailable remainder 1. Because the final digit's
weight 2 is invertible modulo 11, at least nine candidates remain; one draw selects
a result. This is bounded formation, not a reconstruction of the register's next
free serial. No current capacity, allocation era, overflow register or historical
foreign-register inheritance is inferred from `now`.

This resolves generation without asserting the broader parser's `<800` inverse
rule is official. That CORROBORATED residual remains open; the Faker deliberately
offers no date outside 1900..2099 or century-inference option. Its independently
authored tests invert only this narrow domain, check the weighted sum including
the control independently of production constants, and cover both sex bands,
century/leap dates, serial endpoints and remainder 0/1.

No validator rejection was added. Personal existence has no public oracle; the
reality-test gap remains an open risk. No generated number was queried or
registered. Outputs may collide with issued identifiers and provide no identity,
uniqueness, allocation, reservation or non-allocation guarantee. The source's
explicit fictional 1932 example is a test vector, not a reserved dataset mode.

<a id="si-vat-provenance"></a>

## Slovenian VAT (ID za DDV)

`si.vat` · `Stdnum\SI\Vat`

**Generation**

BMF, [Information über die Konstruktionsregeln der
Umsatzsteuer-Identifikationsnummern (UID), November 2020](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf),
p. 28, identifies «SI – Slowenische UID» and an eight-digit «VAT format» with
seven-digit body 1,000,000–9,999,999. Its complete VAT algorithm is
`R = 11 − (sum mod 11)` with body weights `8,7,6,5,4,3,2`: R=10 yields 0;
R=11 is invalid; otherwise R is the control. This is an official cross-country
publication, not FURS's original technical note, so the grade remains
**CORROBORATED** under Authority and scope. It supplies direct documentary evidence of the
VAT-specific exceptions, independent of both EMŠO's different rule and the
python-stdnum lineage. The [FURS tax-register page][source-2]
and the [jurisdiction-supplied OECD sheet][source-3]
were re-read on 2026-11-05. FURS names the VAT attachment:
«identifikacijska številka za DDV – davčna številka s predpono SI»; it also states
eight digits and modulus 11. The OECD sheet confirms the nonzero body range.
Neither retrieved national text gives the weights or exceptions.

`fake(?int $seed = null, ?DateTimeImmutable $now = null): static` draws a six-digit
prefix with first digit 1–9, enumerates the ten possible seventh digits, excludes
weighted residue 0, maps residue 1 to control 0, and chooses one remaining
candidate. Weight 2 is invertible modulo 11, so at least nine candidates always
remain: bounded work, with no seed-dependent failure. No date, holder class,
allocation, historical or EMŠO option is exposed; `now` is ignored. No validator
rule changes.

The tests independently anchor all eleven residues and check 2,000 deterministic
seeds, including every possible control and allowed leading digit. All fixture
bodies are synthetic arithmetic constructions. Generated values can collide with
real identifiers: no issuance, non-allocation, uniqueness, reserved test range or
holder identity is claimed. No generated value is queried against VIES. Existing
authority corpora remain the reality evidence for the unchanged validator.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'SI' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'SI' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation only the digits 0-9; an empty value or any other character -> InvalidFormat. **Sourced**.
- Length: exactly 8 digits after normalisation, else InvalidLength. **Sourced**.
- First digit non-zero: a right-length value starting with '0' -> InvalidFormat (the seven-digit base lies in 1,000,000-9,999,999). **Sourced**.
- The eighth digit is a check digit over the first seven, computed modulo 11. **Sourced**.
- Check digit = 11 − (Σ wᵢ·dᵢ mod 11) over the first seven digits with weights 8,7,6,5,4,3,2; a mismatch -> InvalidChecksum (`si-vat-checksum`). **Corroborated**.
- Special cases: weighted remainder 1 gives check digit 0; weighted remainder 0 cannot be represented and is InvalidChecksum. **Corroborated**.
- Class-level #[NumberType] metadata, not a validity rule: Kind::Person is declared in the maximal facet set (with Vat, Company, Tax), but no value can prove a natural-person holder; nothing is accepted or rejected on it (`si-vat-person-possibility`). **Unsourced**.

**Rule sources**

- [FURS, 'Vpis v davčni register in davčna številka'][source-2] — Finančna uprava Republike Slovenije (FURS), retrieved 2026-07-23 (status: current). «Z zakonom o obdavčenju se lahko določi, da se davčni številki dodajo dodatne črkovne ali številčne oznake (tako je npr. identifikacijska številka za DDV – davčna številka s predpono SI).»
- [FURS, 'Vpis v davčni register in davčna številka'; si.vat also cites the OECD TIN sheet][source-2] — Finančna uprava Republike Slovenije (FURS), retrieved 2026-07-23 (status: current). «Davčna številka je identifikacijski znak, ki se dodeli davčnemu zavezancu in se uporablja v zvezi z vsemi davki. Je osemmestna, naključno izbrana številka, kontrolirana po modulu 11 (prvih sedem mest je naključno izbranih, osma pa je kontrolna številka).»
- [Slovenia - Information on Tax Identification Numbers, Sections I-II, via the OECD AEOI portal; si.vat attributes the same rule to FURS][source-3] — Finančna uprava Republike Slovenije, via the OECD AEOI portal / European TIN Portal, retrieved 2026-07-23 (status: current). «The SI tax number is a random eight-digit number (first digit cannot be 0): The first seven digits represent the basic number, which is a randomly chosen number from number range from 1,000,000 to 9,999,999.»
- [FURS, 'Vpis v davčni register in davčna številka'; the OECD TIN sheet says the same][source-2] — Finančna uprava Republike Slovenije (FURS), retrieved 2026-07-23 (status: current).
- BMF UID construction rules, November 2020, p. 28 (official cross-country publication, retrieved 2026-11-05); python-stdnum si/ddv and derivatives are one lineage; national FURS technical original not obtained.
- BMF UID construction rules, November 2020, p. 28, retrieved 2026-11-05; a national FURS technical original remains owed. «SI – Slowenische UID»; «If R = 10, then C8 = 0»; «else if R = 11 then number is invalid»
- [Slovenia - Information on Tax Identification Numbers, Sections I-II, via the OECD AEOI portal (authority person=T)][source-3] — Finančna uprava Republike Slovenije, via the OECD AEOI portal / European TIN Portal, retrieved 2026-07-23 (status: current). «The SI tax number (TIN) is the identification sign, which defines the taxpayer (individuals and legal entities).»

### Limits of the evidence

- **UNSOURCED.** The `person` facet on the davčna številka as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but the value cannot prove it belongs to a natural person) (`si-vat-person-possibility`). FURS/OECD state the davčna is "the identification sign, which defines the taxpayer (individuals and legal entities)" (authority person=T), i.e. one eight-digit form for both holder classes, and publish no structural rule separating them — the seven-digit base plus check digit is a plain sequence, so nothing in the value distinguishes a natural person's davčna from an entity's. **Open question.** A FURS publication of a structural rule separating a natural person's davčna številka from a legal entity's — at which point the facet becomes a per-value BranchFaceted fact.

- **CORROBORATED.** davčna checksum, weights [8,7,6,5,4,3,2] over 7 digits, 11 − (Σ mod 11); remainder-0 handling (`si-vat-checksum`). FURS (fu.gov.si) and the OECD Slovenia TIN sheet confirm "8 digits, first ≠ 0, module 11" but not the weight vector or edge cases; the governing Pravilnik (Ur. l. RS 24/15, in force since 2015-04-18; it replaced the Pravilnik of Ur. l. RS 31/05, no longer in force) is purely procedural (0 hits for "kontroln"/"modul" in either text). BMF p. 28 now explicitly publishes both exceptional residues for VAT, independently confirming the implemented convention; the non-primary 2001 forum hint is no longer the best documentary evidence. A FURS technical original is still owed. **Open question.** A FURS technical publication of the davčna checksum (and its remainder-0 rule).

### Issuance and scope

**Identifier `SI.DAVCNA` — davčna številka.**

- **Issuing authority:** Finančna uprava Republike Slovenije (FURS)
- **English name:** Tax number
- **Structure as published:** 8 digits, first digit not 0: the first seven are a randomly chosen number in 1,000,000-9,999,999 and the eighth is a control digit computed mod 11. For VAT, prefixed 'SI'.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SI-OECD`). «The SI tax number (TIN) is the identification sign, which defines the taxpayer (individuals and legal entities).».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`SI-FURS`). «Davčna številka je identifikacijski znak, ki se dodeli davčnemu zavezancu in se uporablja v zvezi z vsemi davki.».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`SI-FURS`). «Z zakonom o obdavčenju se lahko določi, da se davčni številki dodajo dodatne črkovne ali številčne oznake (tako je npr. identifikacijska številka za DDV – davčna številka s predpono SI).».
- **Company** — issued for this purpose, `Kind::Company` declared (`SI-OECD`).

### Sources

- [Vpis v davčni register in davčna številka][source-2]. Finančna uprava Republike Slovenije (FURS). Current, accessed 2026-07-23. `SI-FURS`. Exact quotation unverified.

- [Jurisdiction's name: SLOVENIA — Information on Tax Identification Numbers, Sections I-II][source-3]. Finančna uprava Republike Slovenije, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SI-OECD`. Exact quotation unverified.

<a id="si-maticna-provenance"></a>

## Slovenian matična številka

`si.maticna` · `Stdnum\SI\Maticna`

This selector validates the ordinary PRS formation in articles 10–11 of the 2019 decree.
It can return `InvalidChecksum` for a genuine registered principal or unit whose
seven-digit core falls outside that profile. A rejection alone cannot establish
that an identifier is absent from the register.

- **Identity and ordinary formation — SOURCED.** Government decree,
  [Uradni list 30/2019, SOP2019-01-1425](https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2019-01-1425),
  published 2019-05-10, applicable from 2019-06-09, arts 10–11. The
  [official PISRS text](https://pisrs.si/api/datoteke/integracije/354934157),
  URED7599, p4, names the exact identifier:
  “Matična številka je sestavljena iz desetih črkovno-številčnih znakov”.
  Six numeric body positions precede a control digit. Entity suffix is 000;
  units add three numeric positions, or one letter and two numeric positions
  after the 999th unit. Main foreign branches use the entity representation;
  other branches use unit references. These forms do not identify legal status.
- **Checksum and excluded bodies — SOURCED.** Article 11 of that same decree
  gives left-to-right weights 7,6,5,4,3,2, modulo 11 and control 11−remainder.
  Remainder 1 maps to 0; remainder 0 removes the body from allocation and has no
  valid control. The implementation does not replace that exclusion with 0.
- **Historical assignments.** The [1995 decree, arts. 23–24, printed p. 5398](https://pisrs.si/api/uradni-list/objava/u1995070.pdf#page=6)
  names the former organizations and workshops registers. Article 24(1) retains
  their previously assigned numbers as valid in PRS. For the former workshops
  register, article 24(2) names its seven-position matična and specifies both
  modulo 11 and modulo 10. Article 24(3) describes excluding colliding controls.
  These provisions establish a historical allocation regime. They do not give
  a complete MOD 10 calculation or a way to identify that cohort from the number alone.
- **Current applicability — SOURCED.**
  [ZPRS-2, Uradni list 85/2025, SOP2025-01-3031](https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/2025-01-3031),
  adopted 2025-10-23, published 2025-11-06, entered into force 2025-11-21.
  Article 55 repeals the 2019 decree while expressly continuing its application
  until replacement implementing rules begin applying, subject to consistency
  with the new law. Article 57 generally delays the new law's application by
  24 months; its earlier exceptions concern other data. The 2019 formation is
  therefore not discarded merely because the decree is marked repealed.
  The issuer's [2026 programme](https://www.ajpes.si/Doc/AJPES/KIJZ/Program_dela_AJPES_za_leto_2026.pdf)
  independently describes implementation work during 2026–2027.
- **Ten-position character field and distinct tax fields — SOURCED.** AJPES,
  [PRS table structure](https://www.ajpes.si/Doc/Registri/PRS/The_table_structure_of_the_Slovenian_Business_Register_CGP.pdf),
  p1, declares `MATICNA C10`, “Registration number of the business register unit”.
  It separately defines `ST_DAVCNA` and `ID_DDV`. The
  [AJPES register description](https://www.ajpes.si/Registers/Slovenian_Business_Register)
  includes business entities and their subsidiaries/divisions. The Company
  facet describes this broad entity-register purpose, not incorporation.
- **Seven-digit shorthand — SOURCED.** AJPES,
  [Excel reporting instructions for associations,2024 edition](https://www.ajpes.si/Doc/LP/Program/LP-Navodilo_za_EXCEL_preglednico_DR_2024_1_0.pdf),
  dated 2025-01-24, p6, calls for seven-digit matična input and automatic addition
  of three zeros. The older
  [2002 register methodology, art 9](https://pisrs.si/pregledPredpisa?id=DRUG1579&tab=analiticni)
  distinguished seven-digit entities from ten-digit branches. The supplied
  [2006 decree](https://pisrs.si/pregledPredpisa?sop=2006-01-5175),
  effective 2006-11-25 until 2019-06-09, already specifies ten positions in art 9
  and the same control in art 10. Seven-digit input is not mistaken for the
  complete current unit representation.
- **Published corporate witnesses — SOURCED, bounded reality evidence.** AJPES,
  [restPrsInfo developer manual](https://www.ajpes.si/Doc/AJPES/Za_razvijalce/restPrsInfo_Documentation_for_DevOps.pdf),
  last updated January 2026, pp14–15, publishes FRUCTAL d.o.o. entity 5048664000 and
  units 5048664004,5048664026,5048664028. The first-seven control and each intact
  unit reference pass. These published issuer specimens support the ordinary
  rejecting rules within this population; they do not prove every historical
  or letter-unit case. No registry service is called.

The [AJPES PRS extract on OPSI](https://podatki.gov.si/dataset/9ee1a9aa-c224-4995-b2ad-3760d7af0748/resource/beb70929-3d0d-41c6-9af2-25d525d906d3)
dated 2026-12-01 contained 295,036 distinct registration numbers. Of these,
6,689 failed the ordinary checksum, including 5,623 principal forms and 1,066
unit forms. The extract gives no original allocation regime for individual rows.
These totals describe that snapshot only (CSV SHA-256
`e0a1fd10e55030d85a8e0c4262aa0bc88c2686a2f50f08d18a627cd5ac2d169c`).
AJPES publishes the extract under CC BY 4.0.

The parser tolerates only six outer ASCII whitespace bytes and folds ASCII unit
letters to uppercase. Internal separators and country/EUID prefixes are refused.
These are library input policies, not statements about every external display.

**Residual: `si-maticna-unit-allocation-unchecked` — UNSOURCED acceptance policy.**
The legal text specifies a letter at position 8. The dated AJPES extract
contains 92 unit forms with a letter followed by two digits, all of which pass.
The allocation sequence and full issued alphabet remain unqualified. The parser
accepts A–Z followed by 00–99 as well as 000–999, allowing 3,600 suffixes per
ordinary entity core. It does not check branch count or assignment and can accept
unallocated references. Non-ASCII unit references and the historical letter
domain remain open questions.

Statistical business-register units are a different context. SURS's
[IND-PN2005 methodology](https://www.stat.si/doc/metodologija/kakovost/SPK_INDPN_2005.pdf)
describes fictive statistical units absent from PRS. Statistical references,
reporting placeholders and arbitrary alphanumeric references are not converted
into registered matična identities. `SIPRS.` is an EUID prefix, not part of this
number. No EMŠO, tax number, VAT registration, branch count, legal form, current
registration, existence, uniqueness or holder association is inferred.

**Independently qualified generation and verification.**

The Faker constructs an entity subset directly from the competent formation
rule: draw six 0–9 digits in positional order with the existing portable RNG,
discard a remainder 0 body, append its source-defined control and 000. Its `now`
argument is ignored. Branch allocation need not be invented to provide this
entity-only structural generator. It guarantees neither assignment nor
nonassignment, reservation, uniqueness, fictionality or real-company existence.
No generated number is submitted to an authority.

Tests were authored before runtime implementation, using fixed synthetic decimal
products, all ten usable remainder cases, complete control mutations and the
published corporate examples. Seed anchors were calculated independently with
Python integer arithmetic; seed 42 specifically exercises rejection of the first
remainder 0 body. A modest seed sample is checked by independent congruences,
not Faker-to-parser closure alone. Tests also cover both representations,
branch preservation, leading zeros, unsafe inputs, masks, clocks and RNG state.

Pinned Python 2.2 accepts seven- and ten-position inputs, including numeric and
letter unit references. Its canonicalization collapses entity suffix 000 to seven
positions while retaining other unit references. This implementation retains
ten canonical positions for entities and units. The bounded dev-only comparison
also observes broader separator tolerance in Python; it supplies no normative
authority or complete parity claim.

<a id="si-passport-provenance"></a>

## Slovenian passport numbers: corroborated lexical representation and the 2026 transition

`si.passport` · `Stdnum\SI\Passport`

`si.passport` / `Stdnum\SI\Passport` accepts ASCII `P`, one uppercase
ASCII Latin letter, then seven ASCII decimal digits. Its independently qualified
LEXICAL_ONLY Faker fixes `PL` and draws seven decimals. Current 2026 specimen
compatibility is witnessed; current/historical/allocation completeness is PARTIAL.

Retain the explicitly documented technical positional representation and its
independent issuer illustrations without inventing a PB/PL prefix allowlist.
The accepted envelope is not a statement that every second letter is allocated,
that all 2026 numbering follows it, or that complete Slovenian passport history
has been qualified. Preserve significant zeroes and exact case; no trimming,
cleanup, transliteration, padding or class/generation inference is performed.

A successful parse proves the supported lexical shape only, without issuance,
assignment, authenticity, status, uniqueness, holder identity, nationality or
travel-eligibility claims. No national checksum is inferred from ICAO controls.
The passport's separate type field is not the national serial prefix. TD3 and
shared core remain separate and unchanged.

1. **Ordinary passport identity, nine-character form and class separation —
   SOURCED for the actual statements, not a universal positional grammar.**
   The Interior Ministry's [18 November 2024 response, Posodobitev potnega
   lista](https://predlagam.vladi.si/predlog/18380), under “Odziv Ministrstva za
   notranje zadeve”, states “Serijska številka ima 9 mestno alfanumerično oznako
   PB0000000”. It identifies `PB0000000` as ordinary, `DB0000000` as diplomatic
   and `SB0000000` as service examples. This is the ministry's response on the
   official government proposal site, distinguished from the preceding citizen
   proposal. It names the passport serial and its visual/MRZ/perforation
   placements, rather than an EMŠO, identity-card number or MRZ check digit.
   This primary wording says nine alphanumeric characters and illustrates class
   forms; it does **not** state an exhaustive `P[A-Z][0-9]{7}` issuing rule.
   Neither the letter B nor its replacement by L is invented as an exclusive
   allocating-series rule.

2. **2026 generation and document structure — SOURCED; universal serial
   continuity unqualified.** The Interior Ministry's [29 May 2026
   announcement](https://www.gov.si/novice/2026-05-29-1-junij-2026-zacetek-izdaje-nove-generacije-potnih-listin/)
   states that the fifth generation begins on 1 June 2026 and existing valid
   passports need not be replaced. The official
   [2026 regulation, publication 683/2026 of 21 May 2026](https://pisrs.si/api/uradni-list/objava/u20260683.pdf),
   articles 3–7, replaces the relevant forms; article 9 sets 1 June 2026 as its
   effective date. Its ordinary-passport annex's blank biographical form
   confirms document structure, not a populated number or full grammar.

3. **Current ordinary specimen — SOURCED as an illustration;
   CORROBORATED positional compatibility.** The actual ministry 2026 article's
   [comparison image](https://www.gov.si/assets/ministrstva/MNZ/SOJ/Uporabne-slike/Peta-generacija-potnih-listin_01062026/Primerjava-podatkovne-strani-potnega-lista-in-osebne-izkaznice__FitWzk4MCw5ODAsImZiNTVlZmI2MGQiXQ.jpg)
   was downloaded and visually inspected. Its fictional Vzorec Ana passport,
   issue date 1 June 2026, displays `PL1234571` in field 03(Passport number).
   The article's [booklet photograph](https://www.gov.si/assets/ministrstva/MNZ/SOJ/Uporabne-slike/Peta-generacija-potnih-listin_01062026/Slovenski-potni-list-image__FitWzk4MCw5ODAsIjFiN2UyMDQ4YzQiXQ.jpg)
   shows the same illustrative national serial. This is one issuer specimen in
   two photographs, not two independent allocations. Its PP type is a separate
   field 01, and its second-line MRZ control is a separate character after the
   nine serial positions. No full MRZ or other personal field is copied into
   fixtures. The number is published fictional example data, not a real holder.
   These images prove compatibility for this 2026 illustration only. They do
   not publish the complete second-letter alphabet or exclude other 2026 shapes.

4. **Positional lexical contract — CORROBORATED, not issuing law.**
   [Microsoft Purview, Slovenia passport number](https://learn.microsoft.com/en-us/purview/sit-defn-slovenia-passport-number)
   explicitly documents P, an uppercase letter and seven digits without
   delimiters. This is Microsoft's historical DLP detection rule. Its P prefix,
   uppercase-letter position, seven-digit suffix and nine-character width each
   reproduce the independently published 2024 `PB` and 2026 `PL` illustrations.
   WITNESSES (Authority and scope — agreement, not independence): the ministry's 2024
   explanation and 2026 specimen share one Slovenian-issuer lineage; Microsoft
   is a separate technical publication with unestablished ancestry. Agreement
   is not independent verification of the complete issuing universe.
   No country grammar is derived from the unrelated EC 2014 Slovenia personal
   identification-number row, which is not a passport rule.

5. **Per-constant grades and exact input policy.** Width 9 is SOURCED as a
   primary statement about the 2024 form. Prefix `P`, the unrestricted uppercase
   ASCII second-letter envelope and seven decimal positions are CORROBORATED
   technical syntax, not SOURCED exhaustive allocation. Exact ASCII/case and
   canonical identity are library policies preventing ambiguous conversion.
   Standard passport diagnostics apply: more than 128 bytes TooLarge; empty or
   non-ASCII-alphanumeric text InvalidFormat; other ASCII-alphanumeric widths
   InvalidLength; remaining positional mismatch InvalidFormat. The lack of an
   enforced national checksum means no competent national control rule was
   established for this representation; MRZ validity is separate.

6. **Acceptance/rejection exposure — UNSOURCED residual
   `si-passport-allocation-history`.** `P[A-Z][0-9]{7}` admits 260,000,000 lexical values.
   Unknown/unallocated series and zero bodies can pass. The two issuer examples
   do not establish arbitrary second-letter issuance; a PB/PL-only validator
   would instead manufacture an exclusion from examples, so none is added.
   Values outside this bounded positional family are rejected without a
   comprehensive current/historical/all-class claim. Diplomatic `DB` and service `SB` numbers,
   personal numbers, identity-card serials and separate MRZ controls are not
   silently treated as ordinary passport numbers; overlapping shapes cannot
   prove document class. All other historical/current shapes, reservations,
   allocation changes and national controls require additional competent
   evidence. The current 2026 population was not queried. The bounded search
   and observed specimen must not become a claim that no additional rule is
   published. Registry\Provenance carries the explicit residual;

7. **Independent source-first tests and Faker.**
   `tests/SI/Passport/build-expectations.py` was written before the PHP
   validator. It imports no validator/PHP/JS Faker and freezes 207 cases
   (91 positive/116 negative), including the 2024 ministry illustration,
   actual 2026 fictional serial, each second letter/decimal position,
   significant zeroes, unsupported class/order/width, ASCII/Unicode/case,
   delimiters, appended MRZ control and oversize boundaries.
   All other cases are explicitly synthetic lexical constructions. Thirty-two
   signed/boundary-seed anchors independently compute seven portable-RNG draws.
   The Faker's fixed `PL` plus seven decimals is a CORROBORATED lexical subset
   of the actual current illustration and documented decimal suffix, not a
   current allocating-series generator. Its 10^7 possible strings can coincide
   with real passports; nonassignment, reservation, uniqueness and issuance are
   not promised. Established seed/global-MT/null-seed/ignored-clock behavior
   remains unchanged.

8. **Personal reality and sensitive boundaries.** No real-person dataset,
   passport status lookup, generated-value submission or existence oracle was
   used. The missing issued-population reality gate is an explicit open issued-example
   risk; documents and one fictional current specimen cannot prove absence of
   false negatives. String conversion and JSON return canonical text. Select the masked format for display.
   Typed framework fields support editing and persistence.

<a id="si-postna-stevilka-provenance"></a>

## Slovenian postcode

`si.postna_stevilka` · `Stdnum\SI\PostnaStevilka`

`si.postna_stevilka` validates the Poštna številka postal-routing field. Pošta Slovenije’s section “THE POSTAL CODE SYSTEM IN SLOVENIA” states “Postal codes comprise four numbers (places).” The operator enumerates first-position zones 1, 2, 3, 4, 5, 6, 8 and 9, then explains cross-business-unit exceptions such as 1433. The UPU names the “Postcode” and prints 4000 for home delivery, 1001 for boxes and a separate major-customer example. [UPU Slovenia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/svnEn.pdf) · [Pošta Slovenije, postal code system, printed pp. 24–25](https://www.posta.si/o-posti-site/Lists/Javna%20Narocila/Attachments/414/0034-2021-0034-MVS-6_TENDER%20DOCUMENTATION.pdf)

**SOURCED** for four contiguous digits and the eight listed first positions. The three-digit suffix remains structural. The operator’s business-unit exceptions do not change the first-position alphabet. The domestic field omits an inbound country designation. Historic Yugoslav formats, specific offices and delivery categories have no separate validation.

**Generation.** One inclusive uniform draw from 1000 through 1999, zero-padded to 4 digits. Ljubljana zone 1 subset. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

[source-1]: https://www.uradni-list.si/glasilo-uradni-list-rs/vsebina/1999-01-0345
[source-2]: https://www.fu.gov.si/davki_in_druge_dajatve/poslovanje_z_nami/vpis_v_davcni_register_in_davcna_stevilka
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovenia-tin.pdf
