# Lithuania

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [ILTU register scope](#lt-iltu-coverage-gap)
- [Lithuanian passport numbers: issuer-qualified eight-digit representation](#lt-passport-provenance)
- [Lithuanian postcode](#lt-pasto-kodas-provenance)
- [Asmens kodas (AK)](#lt-asmens-kodas-provenance)
- [VAT number (PVM mokėtojo kodas)](#lt-vat-provenance)

<a id="lt-iltu-coverage-gap"></a>

## ILTU register scope

The Foreigners Register (*Užsieniečių registras*) assigns an *interesų Lietuvoje turinčio užsieniečio kodas* (ILTU) to foreigners who are ineligible for an *asmens kodas*. The Ministry of the Interior manages the register and the Migration Department manages its data. The Foreigners Register Regulations name the two identifiers in separate fields (21.1 and 21.13). Point 38 defines registration by assignment of the ILTU. Sodra's 1-SD form also has a distinct U2 field (Order V-243/V-82).

**SOURCED structure.** Government Resolution 1236/2022, in force 14 December 2022, §34², states “ILTU kodo struktūra yra tokia: pirmasis skaitmuo – 9, antrasis–dešimtasis skaitmenys – automatiniu būdu sugeneruoti skaitmenys, vienuoliktasis skaitmuo yra pirmųjų dešimties skaitmenų kontrolinis skaičius.” The eleven positions comprise a 9, nine machine-generated serial digits and a control over the first ten. The number encodes neither sex nor date of birth.

**UNSOURCED arithmetic.** The regulation gives no weights, modulus or reference to LST 1185-91. The asmens kodas formation rules cite that standard for their own field. Secondary accounts of a leading-9 checksum conflict, and no official specimen establishes a calculation. The asmens kodas validator reports this recognised neighbouring class as `UnsupportedIdentifierClass`. There is no separate ILTU parser or generator. A specification connecting the control to this register and formation would settle the open rule.

<a id="lt-passport-provenance"></a>

## Lithuanian passport numbers: issuer-qualified eight-digit representation

`lt.passport` · `Stdnum\LT\Passport`

This profile covers **FORMAT_ONLY** national passport
number. `Stdnum\LT\Passport` accepts exactly eight ASCII decimal digits,
preserving leading zeros. The issuer directly covers 2019, 2024 and 2026 on its
current technological-features page. Complete historical and allocated-series
coverage remains **PARTIAL**. No checksum, date, document class or allocation is
inferred. MRZ check digits belong to the separate ICAO TD3 contract.

The Faker samples the eight-digit lexical envelope using the established local
RNG. This establishes structure only, with no issuance, authenticity, holder
identity, status, expiry, uniqueness, nonassignment or travel-eligibility claim.

1. **Identifier and decimal width — SOURCED.** The Migration Department under
   the Ministry of the Interior identifies the document in
   [Technological features of the Lithuanian Passport 2019](https://migracija.lrv.lt/en/activities/identity-documents/lithuanian-passport/lithuanian-passport-2019/technological-features-of-the-lithuanian-passport-2019/).
   Its passport-number section says: “Passport number of eight digits increasing
   in size, letter-pressed in black”. This describes the national number printed
   in the booklet; another section describes the same eight-digit number
   perforated through its pages. It is neither a personal identity code nor an
   MRZ control position. No separate national checksum is imposed.

2. **Current generations — SOURCED.** The same issuer page explicitly labels
   its data-page illustrations as Lithuanian passports from 2019, 2024 and
   2026. It is marked last updated 5 January 2026. The eight-digit statement is
   therefore not projected from a 2019-only document into later generations.
   [PRADO's ordinary-passport index](https://www.consilium.europa.eu/prado/en/prado-documents/ltu/a/o/docs-per-type.html)
   independently identifies the 2019 model and later models introduced
   2 January 2024, 26 February 2025 and 12 June 2025. In particular,
   [LTU-AO-04005](https://www.consilium.europa.eu/prado/en/LTU-AO-04005/index.html)
   identifies a passport for Lithuanian nationals first issued 2 January 2024,
   and [LTU-AO-04007](https://www.consilium.europa.eu/prado/en/LTU-AO-04007/index.html)
   identifies the ordinary model first issued 12 June 2025. PRADO's model dates
   are not serial-allocation or holder-status rules.

3. **Historical context — CORROBORATED, incomplete.** The
   [former issuer's 2008 technological-features page](https://adic.lrv.lt/en/identity-documents/lithuanian-passport/passport-2008/technological-features-of-the-lithuanian-passport-2008/)
   remains readable in search-index text, including the eight-digit passport
   statement and data-page labels for 2008, 2011 and 2015. Direct navigation now
   redirects to the Ministry homepage; that indexed text is historical
   corroboration, not a freshly retrieved authoritative original. The historical
   [18 December 2017 ESMA MiFIR transaction-reporting table](https://www.cysec.gov.cy/CMSPages/GetFile.aspx?guid=0a8efe5d-dcfe-47ca-9e59-651fa7ea8e34),
   printed page 26, likewise describes the Lithuanian
   passport or identity-card number as eight digits. It does not establish
   universal issuing law. That snapshot places the table in section 15 Q2;
   later editions moved it to Q24.2. ESMA's
   [Q&A index](https://www.esma.europa.eu/publications-and-data/questions-answers)
   says its former PDF Q&As are no longer updated after 31 December 2023.
   This independently establishes historical reporting context rather than a
   current universal issuing rule. The
   [1992 ordinary PRADO record](https://www.consilium.europa.eu/prado/en/LTU-AO-01001/index.html)
   names the national passport, introduced 2 April 1992, but its reviewed text
   supplies no serial grammar. Historical values matching the declared eight
   decimals remain accepted without an issue or expiry date. No additional
   historical shape was qualified; complete pre-2008 coverage is not claimed.

4. **Allocation, representation and history — UNSOURCED acceptance residual
   (`lt-passport-allocation`).** All 100,000,000 eight-digit strings are
   admitted, including leading and all-zero bodies. The reviewed current issuer
   page, ordinary PRADO records and historical context above do not establish
   complete allocation, reserved-series or digit-exclusion rules. No zero ban,
   prefix restriction or checksum is invented. Unknown unallocated values can
   be false positives. Rejecting other widths or alphabets is scoped to the
   qualified representation; exhaustive archival applicability is an open
   false-negative risk. Input is exact bare ASCII: no separator removal, case
   folding, Unicode/OCR repair or MRZ filler stripping is promised. The shared
   original-input bound precedes lexical checks.

**Generation**

Generation is **LEXICAL_ONLY**: exactly eight `0..9` draws, using the established
portable RNG, preserve zeros and reproduce the independent Python anchors.
Signed, wrapped and integer-extreme seeds are covered. Explicit seeds leave
global MT state unchanged; null seed uses the existing one global seed draw.
The optional clock is ignored, including hostile and extreme values. There is
no retry, assignment query or generation of a separate MRZ check digit.
Generated numbers can coincide with issued numbers; no reserved or fictional
population is claimed.

**Sensitive contract and comparison.**

String conversion and JSON return canonical text. Select the masked format for display. The seven generic integrations retain their existing safe
HTTP and storage boundaries. TD3 and shared core behavior are unchanged.

The actual pinned stdnum-js1.16.0 `src/lt/passport.ts` at commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`dd6dffa7db9ff3d9b8ac78e5683f0e5772d01a4f424aa1353421afeed1dff34e`,
accepts eight uppercase alphanumeric characters after Unicode and separator
cleanup, citing Microsoft DLP and Wikipedia. Its broader alphabet does not
override the issuer's decimal wording. The mapping remains **PARTIAL**, covering
the shared eight-digit identity without claiming alphabet, normalization,
sensitive-output, historical-allocation or complete behavior parity.

<a id="lt-pasto-kodas-provenance"></a>

## Lithuanian postcode

`lt.pasto_kodas` · `Stdnum\LT\PastoKodas`

`lt.pasto_kodas` validates the Pašto kodas postal-routing field. The Lithuania Post profile labels the field “Postcode” and shows “5 digits to the left of the locality name”. For international items the sending address line places LT- before that field. The same sheet says “For domestic mail, country code is not required.” It distinguishes the country code, postcode and locality, and prints 04340 in Vilnius, 60249 for Ariogala and 52002 for P.O. boxes. Omniva’s international table likewise separates the country component in CC-NNNNN. [UPU, Lithuania Post address format](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ltuEn.pdf) · [Omniva Lithuania, destination table](https://www.omniva.lt/wp-content/uploads/sites/5/2024/10/International-postal-codes-ltu-en-1.pdf)

**SOURCED** for five decimal positions, including the significant initial zero in 04340. This domestic selector preserves all five characters. LT- belongs to the inbound address line. District and delivery-office assignment and earlier coding systems have no validator here.

**Generation.** One inclusive uniform draw from 0 through 99999, zero-padded to 5 digits. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

<a id="lt-asmens-kodas-provenance"></a>

## Asmens kodas (AK)

`lt.asmens_kodas` · `Stdnum\LT\AsmensKodas`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

**Encoded fields.** `encodedBirthDate(): ?DateTimeImmutable` gives the civil day at
midnight UTC and `encodedSex(): ?Stdnum\Semantic\EncodedSex` reads the leading
digit. Both return null on the 7/8 extrapolation, even when a future reference
allows parsing. The 1–6 readings follow §§2–2.1 of RST 1185-91, effective
1991-12-01, [reproduced by Registrų centras, p. 10, fig. 6](https://www.registrucentras.lt/bylos/dokumentai/literatura/01%20Gyventoj%C5%B3%20registro%20raida%20Norkevi%C4%8Dien%C4%97%20Marija%20.pdf#page=10).
“Asmens kodas – vienuolika dešimtainių skaitmenų” identifies the field and
“Lyties ir gimimo šimtmečio indeksas” labels its first digit. The six entries
cover three century pairs. The parser retains its existing 1800–2099
interpretation for these bands. The reproduced page provides no 7/8 reading. The ordinal century labels leave the boundary year ambiguous. By convention, YY = 00 maps to 1800 for 1–2, 1900 for 3–4 and 2000 for 5–6. No distinguishing issued example independently confirms that century boundary here.

11 digits with ordinary 1..6 and existing 7/8-century extrapolation,date/future checks and two-pass control; ILTU separate.

**Generation.** Complete dates 1800..2099; sex/century leading 1..6; serial 001..999; two-pass control.

### Validation rules

- Whitespace is stripped before any check (hyphens are not stripped and fail the digit check). **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: exactly 11 digits, else InvalidLength. **Sourced**.
- A leading 9 is refused as a declared different identifier (the ILTU foreigner code) with reason UnsupportedIdentifierClass, before the leading-digit check. **Sourced**.
- Leading digit 1-6: names the century and sex (1,2 -> 1800s; 3,4 -> 1900s; 5,6 -> 2000s; odd male, even female); a leading 0 -> InvalidComponent. **Sourced**. Not tested against issued numbers (no public existence oracle for personal codes; open risk, issued-example).
- Leading digit 7 or 8: read as the 2100s (7 male, 8 female), so a future birth date (InvalidDate) at any reference date before the date it names (`lt-asmens-century-7-8`). **UNSOURCED**.
- Birth date: positions 2-7 (YYMMDD) with the century from the leading digit must form a real calendar date, else InvalidDate (checked before the check digit). **Sourced**.
- future birth date policy: a birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- Check digit: position 11 = (sum of d_i*w_i over the first ten digits with w = 1,2,3,4,5,6,7,8,9,1) mod 11; if that is 10, recompute with w = 3,4,5,6,7,8,9,1,2,3; the result mod 10 (a second 10 gives 0), else InvalidChecksum. **Sourced**.

**Rule sources**

- [OECD, Lithuania - Information on Tax Identification Numbers, section on the TIN structure for natural persons][source-1] — OECD (jurisdiction-supplied by Lithuania), retrieved 2026-07-23 (status: current). «The mod-11 remainder-10 double-weight rule quoted by the OECD sheet is stated in Section II 'TIN Structure (NATURAL PERSONS)' for the 11-digit personal code.»
- Foreigners Register Regulations §34² (ILTU structure: eleven digits, leading 9), as recorded in Registry\UnsupportedIdentifiers and lt.asmens_kodas / ILTU register scope; the OECD Lithuania TIN sheet C1 domain 1 to 6.
- [OECD, Lithuania - Information on Tax Identification Numbers, Section II, TIN structure for natural persons][source-1] — OECD (jurisdiction-supplied by Lithuania), retrieved 2026-10-25.
- none: the Law on the Population Register, art. 8(2), gives only the digit's meaning, and the standard LST 1185-91 it defers to was not read.

### Limits of the evidence

- **UNSOURCED.** A leading 7 or 8 read as the 2100s (7 male, 8 female), continuing the century pairs 1/2, 3/4, 5/6 (`lt-asmens-century-7-8`). The Law on the Population Register (consolidated text from 2025-06-01), art. 8(2): the first digit «atitinka lytį ir gimimo šimtmetį» — the meaning, no values; the Population Register Regulations (Government Resolution No 1495, point 25) set the structure by art. 8 and the standard LST 1185-91, which is in force, paid and was not read. Only secondary sources give values: the OECD TIN sheet and DG TAXUD FS-TIN v7.00, «C1 Can only take the value 1 to 6». Cost: before 2100 a leading 7/8 code is InvalidDate (a future birth date) instead of InvalidComponent — the reason only; with a reference date after 2100 one with a real date and a correct check digit is accepted. **Open question.** The text of LST 1185-91, or a current Lithuanian legal act that lists the first digit's values.

### Issuance and scope

**Identifier `LT.ASMENS-KODAS` — Asmens kodas.**

- **Issuing authority:** Gyventojų registras (Residents' Register), operated by VĮ Registrų centras
- **English name:** Personal code
- **Structure as published:** 11 digits C1..C11; C1 in 1..6, C2C3 = last two digits of year, C4C5 = month 1..12, C6C7 = day of month; C11 is a check digit computed mod 11 with weights 1..9, 1 and, if the remainder is 10, recomputed with weights 3..9,1,2,3, and set to 0 if the remainder is again 10.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S1`). «Natural persons: In Lithuania the TIN equals the Lithuanian personal code. This code is immutable throughout the life of the natural person. … Individual TIN is equal to Personal code.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S2`). «6. Registre registruojamo mokesčių mokėtojo identifikaciniu kodu pagal eiliškumą yra laikomas: … 6.2. Gyventojų registro suteiktas asmens kodas;».
- **Vat** — distinct identifier, not declared (`S3`).
- **Company** — distinct identifier, not declared (`S2`).
- **Social security** — distinct identifier, outside the registry vocabulary (`S5`).

### Sources

- [Lithuania — Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Lithuania). Current, accessed 2026-07-23. `S1`. «Natural persons: In Lithuania the TIN equals the Lithuanian personal code.»

- [Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės, patvirtintos VMI viršininko 2004-05-17 įsakymu Nr. VA-95, consolidated version in force from 2022-07-13 (VA-63 wording)][source-2]. Valstybinė mokesčių inspekcija prie LR finansų ministerijos (VMI, Lithuanian State Tax Inspectorate). In force, accessed 2026-11-02. `S2`. «6.2. Gyventojų registro suteiktas asmens kodas;»

- [VMI viršininko 2002-06-26 įsakymas Nr. 178 (registration as a VAT payer and the VAT registration certificate), consolidated version in force from 2026-04-01 (restated by VMI order VA-25 of 2026-03-31), point 23][source-3]. VMI (Lithuania). In force (cited until 2026-11-02 in its 2004 wording, §§37–39 as restated by VA-46, which is no longer the text in force), accessed 2026-11-02. `S3`. «23. … PVM mokėtojo kodas sudaromas iš prefikso „LT“, dešimties ženklų unikalios sekos skaitmenų, PVM indekso „1“ ir PVM mokėtojo kodo kontrolinio skaitmens.»

- [Elektroninių prašymų grąžinti kitose ES valstybėse narėse sumokėtą PVM teikimo taisyklės (VMI viršininko 2010-01-05 įsakymas Nr. VA-1), consolidated version in force from 2023-11-30](https://www.e-tar.lt/portal/lt/legalAct/TAR.D73407FBABEC/tmvOWjqBMk). VMI (Lithuania). In force, accessed 2026-11-02. `S4`. «32.6.1. jei atstovo nurodomas identifikacinis numeris yra PVM mokėtojo kodas, tai identifikavimo tipas yra NVAT (angl. value added tax number); 32.6.2. jei atstovo nurodomas identifikacinis numeris yra mokesčių mokėtojo numeris, tai identifikavimo tipas yra TIN (angl. taxpayer‘s identification number);»

- [Draudėjo kodo ir asmens socialinio draudimo numerio suteikimo ir naudojimo taisyklės (2020-06-04 įsakymas Nr. V-248), consolidated version in force from 2022-08-03](https://www.e-tar.lt/portal/lt/legalAct/0cc82520a67111eab9d9cd0c85e0b745/bpswkFnGrQ). Valstybinio socialinio draudimo fondo valdyba prie Socialinės apsaugos ir darbo ministerijos (Sodra). In force, accessed 2026-11-02. `S5`. «III SKYRIUS. ASMENS SOCIALINIO DRAUDIMO NUMERIO SUTEIKIMAS … 11. Socialinio draudimo numerio suteikimo asmeniui … tvarka priklauso nuo to, ar asmeniui Lietuvos Respublikos įstatymų nustatyta tvarka suteiktas asmens kodas» — present in the version in force, whose text writes some of these spaces as non-breaking spaces

### Related identifiers

- **`LT.ILTU` — ILTU kodas** (Užsieniečių registras (Register of Foreigners)). The authority issues it for: person, tax. Sources: [VMI (Lithuania)][source-2], [VMI (Lithuania)][source-3].

- **ILTU foreigner code** (`lt-iltu`, ILTU register scope): recognised offline and reported as `unsupported_identifier_class`. The 11-digit foreigner code (leading `9`, positions 2–10 a generated serial, position 11 a control digit) is primary-sourced in structure (Foreigners Register Regulations §34²) but its control-digit **algorithm is not** — no Lithuanian authority states it, and the mod-11 claim is python-stdnum folklore (Wikipedia-cited, and contradicted by LT Wikip …

**Open questions**

- LT: the ILTU foreigner code is recognised but not validated (known limitation)
- LT personal code: whether a leading 7 or 8 is valid rests on an unread standard (known limitation)

Further source material: [Gyventojų registro raida, p. 10, figure 6](https://www.registrucentras.lt/bylos/dokumentai/literatura/01%20Gyventoj%C5%B3%20registro%20raida%20Norkevi%C4%8Dien%C4%97%20Marija%20.pdf) · [Population Register Regulations, consolidation 2024-05-25, point 25](https://e-seimas.lrs.lt/rs/actualedition/478d0920903111e48028e9b85331c55d/jJVblsLNKm/)

Lithuania’s Population Register Act, arts. 2(3) and 8, identifies the personal code as eleven decimal digits. The 2014 Population Register Regulations, point 25, refer to that Act and the Lithuanian standard when the code is assigned. [e-seimas.lrs.lt](https://e-seimas.lrs.lt/rs/actualedition/TAIS.2507/XPcBmEMGTH/) · [e-seimas.lrs.lt](https://e-seimas.lrs.lt/rs/legalact/TAD/478d0920903111e48028e9b85331c55d/)

<a id="lt-vat-provenance"></a>

## VAT number (PVM mokėtojo kodas)

`lt.vat` · `Stdnum\LT\Vat`

9 historical or 12 current national digits,PVM index 1 in penultimate position,and existing two-pass control.

**Generation.** Twelve-digit form only: ten drawn sequence digits, PVM index 1, two-pass control.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'LT' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'LT' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: 12 digits (10-digit sequence + PVM index + check digit) or 9 digits (the code of a legal person registered before 2004-03-14), else InvalidLength. **Sourced (12 digits); sourced, historical (9 digits)**.
- PVM index: the penultimate digit must be 1 at both lengths, else InvalidComponent. **Sourced (12 digits); sourced, historical, with the reality evidence (9 digits)**. Reality evidence: every one of the 38,827 nine-digit and 137,808 twelve-digit codes in VMI's register carries the index (2026-11-02).
- Check digit (both lengths): first cyclic weighted remainder unless 10; then shifted weighted remainder, with a second 10 mapped to 0. **Corroborated (Authority and scope: official cross-country publication, no VMI algorithm text obtained)**.

**Rule sources**

- [VMI order No. 178, consolidated version in force from 2026-04-01, point 23][source-3] — VMI (Lithuania), retrieved 2026-11-02 (status: in force). «23. … PVM mokėtojo kodas sudaromas iš prefikso „LT“, dešimties ženklų unikalios sekos skaitmenų, PVM indekso „1“ ir PVM mokėtojo kodo kontrolinio skaitmens.»
- [VMI order No. 178, consolidated version in force from 2026-04-01, point 23][source-3] — VMI (Lithuania), retrieved 2026-11-02 (status: in force); [VMI order No. 178, consolidated version in force from 2013-10-02 to 2014-06-29, point 37][source-4] — VMI (Lithuania), retrieved 2026-11-03 (status: historical; the sentence stood from 2004-03-15 to 2014-06-29); [VMI order VA-16 of 2004-02-12, points 3.3–3.4](https://www.e-tar.lt/portal/lt/legalAct/TAR.47429525A3B9) — VMI (Lithuania), retrieved 2026-11-02 (status: in force); [Government Resolution No. 546 of 1996-05-09, the VAT payer registration procedure it approved, point 16][source-5] — Lietuvos Respublikos Vyriausybė, retrieved 2026-11-03 (status: historical; the nine digits for the codes issued 1996-05-16 to 1998-12-31). «16. Juridinių asmenų, juridinio asmens teisių neturinčių įmonių, užsienio valstybių ūkio subjektų padalinių, esančių Lietuvos Respublikoje, PVM mokėtojo kodas yra sudarytas iš 9 dešimtainių skaitmenų, išdėstytų šia tvarka:» «23. … PVM mokėtojo kodas sudaromas iš prefikso „LT“, dešimties ženklų unikalios sekos skaitmenų, PVM indekso „1“ ir PVM mokėtojo kodo kontrolinio skaitmens.» «Lietuvos Respublikos juridinio asmens, kuris PVM mokėtoju buvo įregistruotas iki 2004-03-14, kodas yra sudarytas iš prefikso „LT“, juridinio asmens kodo, suteikto asmeniui iki 2004-03-14, PVM indekso „1” ir PVM mokėtojo kodo kontrolinio skaitmens.» «3.4. 2004-03-15 prefiksu „LT“ papildyti visų iki 2004-03-14 PVM mokėtojais įregistruotų Lietuvos Respublikos juridinių asmenų, Lietuvoje veikiančių užsienio apmokestinamųjų asmenų, išskyrus nurodytuosius šio įsakymo 3.3 punkte, PVM mokėtojų kodus.»
- [VMI order No. 178, consolidated version in force from 2026-04-01, point 23][source-3] — VMI (Lithuania), retrieved 2026-11-02 (status: in force); [VMI order No. 178, consolidated version in force from 2013-10-02 to 2014-06-29, point 37][source-4] — VMI (Lithuania), retrieved 2026-11-03 (status: historical; the sentence stood from 2004-03-15 to 2014-06-29); VMI i.MAS-MMIS v5.0 (2023), validation error 32005; [Government Resolution No. 546 of 1996-05-09, the VAT payer registration procedure it approved, point 16][source-5] — Lietuvos Respublikos Vyriausybė, retrieved 2026-11-03 (status: historical; the index in position 8 for the codes issued 1996-05-16 to 1998-12-31). «16. Juridinių asmenų, juridinio asmens teisių neturinčių įmonių, užsienio valstybių ūkio subjektų padalinių, esančių Lietuvos Respublikoje, PVM mokėtojo kodas yra sudarytas iš 9 dešimtainių skaitmenų, išdėstytų šia tvarka:» «8 – PVM indeksas („1“);» «23. … PVM mokėtojo kodas sudaromas iš prefikso „LT“, dešimties ženklų unikalios sekos skaitmenų, PVM indekso „1“ ir PVM mokėtojo kodo kontrolinio skaitmens.» «Lietuvos Respublikos juridinio asmens, kuris PVM mokėtoju buvo įregistruotas iki 2004-03-14, kodas yra sudarytas iš prefikso „LT“, juridinio asmens kodo, suteikto asmeniui iki 2004-03-14, PVM indekso „1” ir PVM mokėtojo kodo kontrolinio skaitmens.»
- [BMF UID construction rules, November 2020, p. 24](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf), independently read 2026-11-05; implementation-lineage witnesses and VMI reality evidence as above. «LT – Litauische UID»; separate VAT-format tables state nine and twelve digits and both passes

### Limits of the evidence

- **CORROBORATED.** Two-stage mod-11 checksum at both lengths (`lt-vat-checksum`). VMI order 178 current point 23 gives composition, not arithmetic; i.MAS-MMIS v5.0 gives error 32006. BMF November 2020 p. 24 explicitly publishes both VAT formulas: official cross-country evidence, not the issuing body's text under Authority and scope. Shared implementation lineage remains one additional witness. **Open question.** A VMI publication of the PVM check-digit arithmetic itself.

### Issuance and scope

**Identifier `LT.PVM` — PVM mokėtojo kodas.**

- **Issuing authority:** VMI (State Tax Inspectorate), PVM mokėtojų registras
- **English name:** VAT payer code
- **Structure as published** (order 178 §§37–39 as worded 2004–2014; the version in force states only the twelve-digit form, point 23): Prefix 'LT' + (a) for a legal person registered on or after 2004-03-14, a 10-digit unique sequence + PVM index '1' + check digit (12 digits); (b) for a legal person registered before 2004-03-14, the legal entity code assigned before that date + PVM index '1' + check digit (9 digits); (c) for a Lithuanian natural person and (d) for a foreign person operating in Lithuania, a 10-digit unique sequence + PVM index '1' + check digit (12 digits).

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S3`).
- **Tax** — distinct identifier, not declared (`S4`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S3`). «55.3. Sertifikato laukelyje „PVM mokėtojo kodas / VAT payer code“ įrašomas PVM mokėtojo kodas;».
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės (VMI order VA-95 of 2004-05-17), consolidated version in force from 2022-07-13 (VA-63 wording)][source-2]. VMI (Lithuania). In force, accessed 2026-11-02. `S2`. «6. Registre registruojamo mokesčių mokėtojo identifikaciniu kodu pagal eiliškumą yra laikomas: 6.1. Juridinių asmenų registro suteiktas kodas; 6.2. Gyventojų registro suteiktas asmens kodas; 6.3. Užsieniečių registro suteiktas ILTU kodas; 6.4. …»

- [Įregistravimo pridėtinės vertės mokesčio mokėtojais … / išregistravimo … ir Pridėtinės vertės mokesčio mokėtojo registravimą patvirtinančio sertifikato išdavimo tvarkos aprašas (VMI order No. 178 of 2002-06-26), consolidated version in force from 2026-04-01 (restated by VMI order VA-25 of 2026-03-31), points 23 and 55.3][source-3]. VMI (Lithuania). In force (cited until 2026-11-02 in its 2004 wording, §§37–39 as restated by VA-46, which is no longer the text in force), accessed 2026-11-02. `S3`. «23. … PVM mokėtojo kodas sudaromas iš prefikso „LT“, dešimties ženklų unikalios sekos skaitmenų, PVM indekso „1“ ir PVM mokėtojo kodo kontrolinio skaitmens.»

- [Elektroninių prašymų grąžinti kitose ES valstybėse narėse sumokėtą PVM teikimo taisyklės (VMI order VA-1 of 2010-01-05), consolidated version in force from 2023-11-30 (restated from 2022-01-26)](https://www.e-tar.lt/portal/lt/legalAct/TAR.D73407FBABEC/tmvOWjqBMk). VMI (Lithuania). In force, accessed 2026-11-02. `S4`. «32.6.1. jei atstovo nurodomas identifikacinis numeris yra PVM mokėtojo kodas, tai identifikavimo tipas yra NVAT (angl. value added tax number); 32.6.2. jei atstovo nurodomas identifikacinis numeris yra mokesčių mokėtojo numeris, tai identifikavimo tipas yra TIN (angl. taxpayer‘s identification number);»

- [Dėl pridėtinės vertės mokesčio mokėtojo registravimą patvirtinančio sertifikato (VA-131, 2004-07-09)](https://www.e-tar.lt/portal/lt/legalAct/TAR.976EC5366B59). VMI (Lithuania). Repealed from 2022-05-01 by VMI order VA-42 of 2022-04-29; its certificate rules are points 51–56 of `S3`, accessed 2026-11-02. `S6`. *cited for no rule*

- [Dėl pridėtinės vertės mokesčio mokėtojų registravimo (VMI order VA-16 of 2004-02-12), points 3.3–3.4](https://www.e-tar.lt/portal/lt/legalAct/TAR.47429525A3B9). VMI (Lithuania). In force (never amended), accessed 2026-11-02. `S8`. «3.4. 2004-03-15 prefiksu „LT“ papildyti visų iki 2004-03-14 PVM mokėtojais įregistruotų Lietuvos Respublikos juridinių asmenų, Lietuvoje veikiančių užsienio apmokestinamųjų asmenų, išskyrus nurodytuosius šio įsakymo 3.3 punkte, PVM mokėtojų kodus.»

- [VMI order No. 178 of 2002-06-26, consolidated version in force from 2013-10-02 to 2014-06-29, point 37; the same sentence stands in every consolidated version from 2004-03-15 (point 16 as first worded) to 2014-06-29][source-4]. VMI (Lithuania). Historical: the sentence was deleted with effect from 2014-06-30 (VMI order VA-47); the source for the nine-digit codes, all issued before 2004-03-14, accessed 2026-11-03. `S9`. «Lietuvos Respublikos juridinio asmens, kuris PVM mokėtoju buvo įregistruotas iki 2004-03-14, kodas yra sudarytas iš prefikso „LT“, juridinio asmens kodo, suteikto asmeniui iki 2004-03-14, PVM indekso „1” ir PVM mokėtojo kodo kontrolinio skaitmens.»

- [Nutarimas Nr. 546 *Dėl pridėtinės vertės mokesčio* (Government Resolution No. 546 of 1996-05-09), the VAT payer registration procedure it approved, point 16 — consolidated version in force from 1998-04-16 to 1998-12-31; the point stands in every consolidated version from 1996-05-16 to 1998-12-31][source-5]. Lietuvos Respublikos Vyriausybė. Historical: in force 1996-05-16 to 2002-06-30 (declared invalid by Resolution No. 861 of 2002-06-12, point 4.2); the source for the PVM codes issued while it was in force; from 1999-01-01 the point gives the composition without a length or the index value, accessed 2026-11-03. `S7`. «16. Juridinių asmenų, juridinio asmens teisių neturinčių įmonių, užsienio valstybių ūkio subjektų padalinių, esančių Lietuvos Respublikoje, PVM mokėtojo kodas yra sudarytas iš 9 dešimtainių skaitmenų, išdėstytų šia tvarka:» «8 – PVM indeksas („1“);»

### Related identifiers

- **`LT.JURIDINIO-ASMENS-KODAS` — Juridinio asmens kodas / Juridinių asmenų registro suteiktas kodas** (Juridinių asmenų registras (Register of Legal Entities), operated by VĮ Registrų centras). The authority issues it for: tax, company. ⚠ The quote behind company does not name the identifier. Sources: [OECD (jurisdiction-supplied by Lithuania)][source-1], [VMI (Lithuania)](https://e-seimas.lrs.lt/rs/legalact/TAD/17fa2c72021a11edbfe9c72e552dd5bd/), [VMI (Lithuania)](https://e-seimas.lrs.lt/rs/legalact/TAD/TAIS.230814/), [Sodra (VSDFV, Lithuania)](https://e-seimas.lrs.lt/rs/legalact/TAD/2dd49992a76311eaa51db668f0092944/).

- **legal-entity code** (`lt-juridinio-asmens-kodas`, related type `Stdnum\LT\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Juridinių asmenų registro nuostatai (Government Resolution No. 1407 of 2003-11-12)](https://e-seimas.lrs.lt/rs/legalact/TAD/TAIS.221119/) — Lietuvos Respublikos Vyriausybė (read from a Wayback capture of 2025-08-03; e-seimas returned a Cloudflare challenge), original text; [Lithuania — Information on Tax Identification Numbers][source-1] — OECD (supplied by Lithuania; secondary), undated. The code the Register of Legal Entities (VĮ Registrų centras) assigns to a legal entity, branch or representative office — not the nine-digit PVM code `LT\Vat` models, which embeds a legacy form of it. Register of Legal Entities regulations, Government Resolution No. 1407 of 2003 (read from a Wayback capture of e-seimas): «17.1. juridinio asmens kodas ir iki Juridinių asmenų registro veiklos pradžios suteiktas juridinio asmens kodas;» and «100. Registre registruojamam juridiniam asmeniui, filialui ir atstovybei suteikiamas kodas, kurio struktūrą nustato Registro tvarkymo taisyklės.» Those management rules were not located; the shape (nine digits, weights 1–8 mod 11, remainder 10 never issued) is published only in Lithuania's OECD TIN sheet, which is secondary. No `matches` predicate: a code whose eighth digit is 1 passes `LT\Vat`'s checks and is accepted as a nine-digit VAT code, so the class is not disjoint from valid `LT\Vat` values, and the others could be told from malformed values only by the secondary check. This is the identifier the OECD sheet's remainder-10 rule is about.
- **taxpayer code assigned by the Taxpayers' Register** (`lt-vmi-register-code`, related type `Stdnum\LT\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės (VMI order VA-95, VA-63 restatement of 2022-07-12)](https://e-seimas.lrs.lt/rs/legalact/TAD/17fa2c72021a11edbfe9c72e552dd5bd/) — Valstybinė mokesčių inspekcija (read from a Wayback capture of 2024-03-02; e-seimas and e-tar returned Cloudflare challenges), 2022-07-12. The identification number the State Tax Inspectorate's Taxpayers' Register gives a taxpayer that has no legal-entity code, personal code or foreigner code. VMI order VA-95 as restated by order VA-63 of 2022-07-12, *Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės* (read from a Wayback capture of e-seimas): «6. Registre registruojamo mokesčių mokėtojo identifikaciniu kodu pagal eiliškumą yra laikomas:» … «6.4. kitais atvejais, kai mokesčių mokėtojui nesuteiktas 6.1–6.3 papunkčiuose nurodytas kodas, pagal Registro suteiktą identifikacinį numerį, kurį sudaro dešimties skaitmenų unikali skaičių seka.» `LT\Vat` (nine or twelve digits) and `LT\AsmensKodas` (eleven) refuse ten digits as `InvalidLength`. No `matches` predicate: ten digits is the only published property, with no check digit, so every ten-digit string would be claimed. RESIDUAL: VMI order VA-46 builds twelve-digit VAT codes from a ten-character sequence; whether that sequence is this number is not stated.

Further source material: [Register of Legal Acts' official open-data copy](https://get.data.gov.lt/datasets/gov/lrsk/teises_aktai/Suvestine/438565c5-6dcd-4132-aa3a-71089f66bf81)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/lithuania-tin.pdf
[source-2]: https://www.e-tar.lt/portal/lt/legalAct/TAR.109154457D67/xoqdkEZIru
[source-3]: https://www.e-tar.lt/portal/lt/legalAct/TAR.93B038827038/iqRzbVAbDG
[source-4]: https://www.e-tar.lt/portal/lt/legalAct/TAR.93B038827038/vViUqOJvjj
[source-5]: https://e-tar.lt/portal/lt/legalAct/TAR.5F84A3B76CF3/vRZsbDLbNw
