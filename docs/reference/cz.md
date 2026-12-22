# Czechia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Rodné číslo (RČ)](#cz-rc-provenance)
- [Czech VAT (DIČ)](#cz-vat-provenance)
- [Czech domestic bank account number](#cz-bank-account-provenance)
- [Czech IČO and historical control exceptions](#cz-ico-provenance)
- [Czech passport numbers: qualified current-central and historical-regional representation](#cz-passport-qualification)
- [Czech poštovní směrovací číslo](#cz-psc-provenance)

<a id="cz-rc-provenance"></a>

## Rodné číslo (RČ)

`cz.rc` · `Stdnum\CZ\Rc`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

**Encoded fields.** `encodedBirthDate(): DateTimeImmutable` gives the civil day
at midnight UTC within the supported width-based interpretation, 1854–1953
for nine digits and 1954–2053 for ten. The year stays fixed across reference
changes. `encodedSex(): Stdnum\Semantic\EncodedSex` reads the month band.
These readings include RČ+ offsets 20 and 70 and the admitted historical
control exception. The separate EČP identifier remains outside scope.

### Validation rules

- Whitespace and the slash separator (written `YYMMDD/SSS(S)`) are stripped; no other separator is accepted. **No separate grade**.
- Alphabet: digits only after normalisation; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: 9 digits (pre-1954 form, three-digit serial) or 10 digits (four-digit ending); any other length is InvalidLength. **Sourced**.
- Nine-digit numbers: the serial `000` is not assigned → InvalidComponent (checked before the declared-class routing). **Sourced**.
- A value of ČSSZ EČP (evidenční číslo pojištěnce) shape — day field 41-71, month 1-12 or 51-62, a real de-offset calendar date, serial ≥600 (9 digits) / ≥6000 (10 digits) — is refused as UnsupportedIdentifierClass (declared gap cz-ecp), after format, length and the 000 test and before the date and checksum rules. **Sourced**.
- Month: an encoded month above 50 has 50 subtracted (women) — conditional subtraction, not modulo; the decoded month must be 1-12, else InvalidDate. **Sourced**.
- RČ+ overflow band: for TEN-digit numbers only, a month still above 20 after the −50 step has 20 subtracted (men +20, women +70); a nine-digit number whose month would need this step is InvalidDate. **Sourced**.
- Century: nine digits — YY > 53 → 18YY, else 19YY; ten digits — YY > 53 → 19YY, else 20YY (so a nine-digit number always decodes to a birth before 1954). **Sourced**.
- Calendar validity: the decoded (year, month, day) must be a real calendar date (day within the month, leap years honoured), else InvalidDate. **No separate grade**.
- future birth date policy: a decoded birth date after the reference date (`now`, injectable; default the current UTC date) is InvalidDate. **Library policy**.
- Check digit (ten-digit numbers only): the whole ten-digit number must be divisible by 11, else InvalidChecksum; nine-digit numbers carry no check digit. **Sourced**.
- Remainder-10 exception: a ten-digit number whose first nine digits leave remainder 10 mod 11 and whose check digit is 0 is accepted although not divisible by 11 (lower bound: decoded birth year ≥ 1954) (`cz-rc-remainder10-no-year-bound`). **Corroborated**.
- NOT enforced: no upper year bound on the remainder-10 exception — DASTA's "pouze do roku 1985" is not applied as a validity boundary, so a post-1985 remainder-10 number ending in 0 is accepted (`cz-rc-remainder10-no-year-bound`). **Corroborated**.

**Rule sources**

- zákon č. 133/2000 Sb. — the rodné číslo definition as quoted from MZ ČR in National civil number rules §2 (cz.rc cites §13(3)) — MZ ČR (per National civil number rules §2). «…rodné číslo je desetimístné číslo…»
- zákon č. 133/2000 Sb. — the rodné číslo definition as quoted from MZ ČR in National civil number rules §2 (cz.rc cites §13(3); the nine-digit sentence is § 13 odst. 4) — MZ ČR (per National civil number rules §2). «…rodné číslo je desetimístné číslo…devítimístná s třímístnou koncovkou»
- [ČSSZ, Standardní kontrola rodného čísla a evidenčního čísla pojištěnce][source-1] — Czech Social Security Administration (ČSSZ), retrieved 2026-07-13. «„4 … délka RČ = 9 znaků a zároveň kocovka je "000" … Koncovka rodného čísla 000 je nepřípustná.“» «CZ EČP insured-person number…day field raised by 40…ČSSZ *Standardní kontrola*» «„Pokud MESIC > 50 … MESIC = MESIC – 50; … Pokud MESIC > 20 … RC+ = TRUE; MESIC = MESIC – 20.“ … „7 Kontrola hodnoty měsíc … Hodnota měsíc musí být 1-12.“» «„Pokud délka koncovky = 3 … pokud ROK > 53 … ROK = 18RR jinak ROK = 19RR. Pokud délka koncovky = 4 … pokud ROK > 53 … ROK = 19RR jinak ROK = 20RR.“» «„12 Dělitelnost 11 … délka RČ = 10 a zároveň RČ není dělitelné 11 … Rodné číslo není dělitelné 11.“»
- MZ ČR text defining the additional allocation set under zákon č. 133/2000 Sb., § 13 odst. 5 (quoted in National civil number rules §2); ČSSZ Standardní kontrola (RC+) — MZ ČR; Czech Social Security Administration (ČSSZ). «…**rodné číslo je desetimístné číslo, které je dělitelné jedenácti beze zbytku**. … druhé dvojčíslí vyjadřuje měsíc narození, **u mužů zvýšené o 20, u žen zvýšené o 70**…»
- [MZ ČR NZIS/DASTA, Struktura rodného čísla (DSBET), citing FSÚ ČVK 2898/1985; with MV ČR, Zadání funkcionalit aplikace registru rodných čísel (květen 2011)](https://dastacr.cz/dasta/hypertext/DSBET.htm) — Czech Ministry of Health (MZ ČR); Ministry of the Interior (MV ČR), re-verified 2026-07-14. «„Je-li zbytek 10, pak kontrolní číslice je také 0 (podle interního předpisu FSÚ ČVK 2898/1985 byly tyto nulové koncovky přidělovány **pouze do roku 1985** v počtu cca 1000…» «**Residual, stated:** from 1986 on, a ten-digit number whose first nine digits leave remainder 10 and which ends `0` is accepted where the ordinary rule would refuse it…»

### Limits of the evidence

- **CORROBORATED.** The parser allows a final zero for remainder 10 without an upper year limit. The Ministry of Health’s DASTA account leaves open a small number of cases after 1985. The ordinary ČSSZ check would reject them. The original FSÚ circular CVK 2898/1985 remains unverified. [Evidence and open question](../../PROVENANCE.md#cz-rc-remainder10-no-year-bound)

### Issuance and scope

**Identifier `CZ.RC` — Rodné číslo.**

- **Issuing authority:** Ministry of the Interior of the Czech Republic (assignment); used by the tax administration as the 'obecný identifikátor' of a natural person
- **English name:** Birth number / personal identification number
- **Structure as published:** 9 digits (born up to and including 1953) or 10 digits (born 1954 onwards), written 999999/999 or 999999/9999

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`CZ-GFR-DIC`). «Obecným identifikátorem daňového subjektu – fyzické osoby je podle § 130 odst. 3 daňového řádu rodné číslo, případně jiný obecný identifikátor, pokud tak stanoví zákon.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`CZ-GFR-DIC`). «V rámci registračního řízení podle § 125 a násl. daňového řádu je daňovému subjektu přiděleno DIČ, které je složeno z kódu „CZ“ a kmenové části, která je tvořena obecným identifikátorem, nebo VČP (§ 130 odst. 1 daňového řádu). …».
- **Vat** — distinct identifier, not declared (`CZ-GFR-DIC`).
- **Company** — distinct identifier, not declared (`OECD-CZ`).

### Sources

- [Czechia - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied by Czechia). Current, accessed 2026-07-23. `OECD-CZ`. «The Czech Republic uses Personal Identification Number to identify individuals.... If an individual is registered for tax purposes, …»

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Czech Republic (CZ), Version 09/07/2015 (file TIN_by_country_en/TIN_-_country_sheet_CZ_en.pdf in the portal's current country-sheet bundle)](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en). European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-CZ`. «Czech Republic uses TIN-like numbers (Personal Number) for identifying its taxpayers. TIN-like numbers are reported on official documents of identification as “personal number”.»

- [Metodicky pokyn ke zmene danoveho identifikacniho cisla na zadost danoveho subjektu, c. j. 79651/20/7700-10123-010450][source-3]. General Financial Directorate (Generalni financni reditelstvi), Financial Administration of the Czech Republic. Current, accessed 2026-07-23. `CZ-GFR-DIC`. «V ramci registracniho rizeni podle § 125 a nasl. danoveho radu je danovemu subjektu prideleno DIC, ktere je slozeno z kodu „CZ“ a kmenove casti, ktera je tvorena obecnym identifikatorem, nebo VCP (§ 130 odst. 1 danoveho radu). …»

- **ČSSZ evidenční číslo pojištěnce (EČP)** (`cz-ecp`, cz.rc): recognised offline and reported as `unsupported_identifier_class`. ČSSZ issues the evidenční číslo pojištěnce (EČP) to insured people without a rodné číslo (RČ). Its *Standardní kontrola Rodného čísla a Evidenčního čísla pojištěnce* describes the EČP day offset: “navíc se ke dni přičítá +40 a to bez rozdílu pohlaví”. The matcher removes the day offset and the female month offset (+50) where applicable and requires a real calendar date. Test 5 rejects a simultaneous RČ+ month offset (+20) and EČP day offset (+40). Tests 10 and 11 require a serial of at least 600 for the nine-digit form and 6000 for the ten-digit form. An EČP matching these conditions is outside the RČ validator’s scope. The matcher does not use a divisibility test for EČP: test 12 describes ten-digit RČ and does not explicitly settle its application to EČP.

**Open questions**

- CZ birth number: assigned numbers that break the statutory structure are reported as malformed (known limitation)

**Faker formation subset.**

Fresh formation evidence was read from the exact RČ sources, independently of the
validator:

- **[Act 133/2000, §13(2)–(5)](https://e-sbirka.gov.cz/eli/cz/sb/2000/133/2025-01-01), e-Sbírka, current version effective 2025-01-01, retrieved 2026-11-06.** SOURCED. “Rodné číslo je desetimístné číslo, které je dělitelné jedenácti beze zbytku.” Ordinary YYMMDD, female month+50, ten digits from 1954, nine digits before; the overflow set is separately defined.

- **[Rodné číslo obecně](https://mv.gov.cz/rodne-cislo-obecne), Ministry of the Interior, current guidance retrieved 2026-11-06.** SOURCED. “Rodné číslo určuje Ministerstvo vnitra.” The issuer specifies historical three-digit endings 001..999 and four-digit endings 0000..9999. Its note distinguishes formerly assigned 0000 from current allocation practice.

- **[Standardní kontrola Rodného čísla a Evidenčního čísla pojištěnce][source-1], ČSSZ, retrieved 2026-11-06.** SOURCED (published administration check; no new grade for existing residuals). The named RČ/EČP check describes the width/YY53–54 century interpretation, the nine-digit 000 refusal, and EČP's day+40. Used for exact parser representation and distinguishing the neighbouring identifier.

The public signature is `fake(?DateTimeImmutable $birthDate = null,
?string $sex = null, ?int $seed = null, ?DateTimeImmutable $now = null,
?int $minAge = null, ?int $maxAge = null): static`.
`sex` is exactly `male` or `female`, or randomly drawn if null. An explicit civil
date preserves its written calendar date; unsupported or future dates, invalid
sex and out-of-range clocks fail with `InvalidArgumentException` before RNG
creation. Strict wrong types and unknown option names retain PHP's errors.

Generation spans 1854-01-01..2053-12-31, clipped at today. These endpoints are the
finite domain that the current width/YY interpretation represents without
changing an explicit date; they are not an issuance/lifespan claim. Default draw
order is sex, date, suffix; an explicit option skips its draw. Nine-digit endings
are 001..999. Ten-digit endings are 0001..9999 with the whole number divisible by 11;
the historically allocated 0000 ending is deliberately omitted. Construction
selects one suffix from a finite arithmetic progression with 909 choices,
so no retry budget can fail. No remainder 10/check 0 exception, month+20/+70
overflow, EČP day offset or non-calendar administrative form is generated.

The independent synthetic vectors and inverse arithmetic precede implementation.
Tests cover width/century boundaries, exact dates/sex, separate historical and
modern seed sweeps and an alternating-sum checksum that reads no production
constant. A source-backed generation subset adds no validator rejection. No
personal existence oracle is available; no generated number was queried. An
output can collide with an issued identifier and is neither officially reserved
test data nor evidence of identity, uniqueness, issuance or non-allocation.

The Ministry of the Interior’s May 2011 specification for the birth-number register documents administrative behavior. Act 133/2000 §13b preserves previously assigned birth numbers. [Ministry of the Interior specification](https://mv.gov.cz/soubor/zd-aiseo-priloha-1-2-4-funkcionality-rrc-pdf.aspx)

<a id="cz-vat-provenance"></a>

## Czech VAT (DIČ)

`cz.vat` · `Stdnum\CZ\Vat`

### Validation rules

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `CZ` country code is removed before validation. **No separate grade**.
- Alphabet: digits only after normalisation; an empty value or any non-digit is InvalidFormat. **Sourced (RČ form: zák. č. 133/2000 Sb. § 13; IČO form: zák. č. 111/2009 Sb. § 24 písm. c), a numeric code); corroborated (VČP form: the OECD sheet only)**.
- Length: 8, 9 or 10 digits, dispatched to the three forms (8 → legal entity; 9 with leading 6 → special form; other 9 and all 10 → RČ form); any other length is InvalidLength. **Sourced (9 or 10 digits, RČ form: § 130 odst. 3 daňového řádu and zák. č. 133/2000 Sb. § 13 odst. 3–4); corroborated (8 digits, IČO form, `cz-vat-ico-eight-digits`; 9 digits with a leading 6, VČP form, `cz-vat-vcp-leading-6`: the OECD sheet only)**.
- 8 digits (legal entity, IČO): check digit = (11 − Σ wᵢ·dᵢ over the first seven digits, weights 8,7,6,5,4,3,2) mod 11, mapped 0 → 1 and 10 → 0, must equal the 8th digit, else InvalidChecksum (`cz-vat-ico-checksum`). **Corroborated**. Since 2026-10-25: data element AA0017 of the Ministry of Finance's catalogue prints this formula for the IČO — serial digits weighted 2…8 from the right, remainder 0 → 1, 1 → 0 and 10 → 1 — and it agrees with the code on all 10,000,000 serials. The Ministry of Finance is not the IČO issuer, and 2 of 3,684,790 Registr osob IČOs fail the formula. The standalone IČO parser accepts such exceptions. The VAT parser enforces the check, so `toVat()` on an IČO can return `null`.
- NOT enforced: an 8-digit number beginning with 9 is accepted when its IČO check digit is valid (python-stdnum's leading-9 rejection is not applied) (`cz-vat-ico-leading-9`). **Unsourced**.
- 9 digits beginning with 6 (special form, no birth number): accepted on structure alone — every 9-digit value starting with 6 takes this branch, with no date, serial or check-digit test. **Corroborated (`cz-vat-vcp-leading-6`: the form is stated only by the OECD sheet; § 130 odst. 4 says when the identifier is assigned)**.
- NOT enforced: the leading-6 special form's check digit (python-stdnum's reverse-engineered algorithm) is not computed (`cz-vat-vcp-no-checkdigit`). **Unsourced**.
- 9 digits not beginning with 6, or 10 digits (individual, RČ form): validated by delegating to Stdnum\CZ\Rc — every CZ\Rc rule applies (see the `CZ\Rc` rules in cz.rc) and its reason is re-wrapped as a VAT reason. **Sourced**.
- RČ form, 9 digits: serial 000 → InvalidComponent (via CZ\Rc). **Sourced**.
- RČ form: the embedded birth date must decode (−50 women; −20 RČ+ band on ten digits only; century by length) to a real calendar date, else InvalidDate (via CZ\Rc). **Sourced**.
- RČ form: a decoded birth date after the reference date (`now`, injectable; default the current UTC date) is InvalidDate. **Library policy**.
- RČ form, 10 digits: the whole number must be divisible by 11, else InvalidChecksum (via CZ\Rc); the 9-digit RČ has no check digit. **Sourced**.
- RČ form, 10 digits: the remainder-10 cohort (first nine digits ≡ 10 mod 11, check digit 0, born ≥ 1954) is accepted although not divisible by 11 — with NO upper year bound (deliberately not limited to 1985) (`cz-rc-remainder10-no-year-bound`). **Corroborated**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `CZ` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.
- Facet (BranchFaceted::kinds): every accepted value — all three forms — serves Kind::Vat. **No separate grade**.
- Facet (BranchFaceted::kinds): every accepted value — all three forms — serves Kind::Tax. **No separate grade**.
- Facet (BranchFaceted::kinds): Kind::Person for the RČ form (9 digits not beginning with 6, or 10 digits) — the natural person's general identifier. **Sourced**.
- Facet (BranchFaceted::kinds): Kind::Company for the 8-digit IČO form — the legal person's general identifier. **Sourced**.
- Facet (BranchFaceted::kinds): Kind::Person and Kind::Company for the 9-digit leading-6 form (VČP) — issued to both holder classes. **Sourced**.

**Rule sources**

- [Metodicky pokyn ke zmene danoveho identifikacniho cisla na zadost danoveho subjektu, c. j. 79651/20/7700-10123-010450][source-3] — General Financial Directorate (Generalni financni reditelstvi), Financial Administration of the Czech Republic, retrieved 2026-07-23 (table). «V rámci registračního řízení podle § 125 a násl. daňového řádu je daňovému subjektu přiděleno DIČ, které je složeno z kódu „CZ“ a kmenové části…» «V rámci registračního řízení podle § 125 a násl. daňového řádu je daňovému subjektu přiděleno DIČ…»
- [Czechia - Information on Tax Identification Numbers][source-2] — OECD (jurisdiction-supplied by Czechia), retrieved 2026-07-23 (table), for the digits; [§ 130 odst. 1 zák. č. 280/2009 Sb., daňový řád][source-4] — e-Sbírka, version in force from 2026-01-01, retrieved 2026-11-02, for the composition; [zák. č. 111/2009 Sb., § 24 písm. c)](https://e-sbirka.gov.cz/eli/cz/sb/2009/111/2026-01-01) — e-Sbírka, version in force from 2026-01-01, retrieved 2026-11-03, for the IČO as a numeric code. «…Tax Identification Number (TIN) consisted of the country code CZ followed by either…999999999 9 digits…9999999999 10 digits…699999999 9 digits (first digit is 6)…99999999 8 digits Business Identification Number» … «Daňové identifikační číslo obsahuje kód „CZ“ a kmenovou část, kterou tvoří obecný identifikátor, nebo vlastní identifikátor správce daně.»
- [Czechia - Information on Tax Identification Numbers][source-2] — OECD (jurisdiction-supplied by Czechia), retrieved 2026-07-23 (table). «…Tax Identification Number (TIN) consisted of the country code CZ followed by either…999999999 9 digits…9999999999 10 digits…699999999 9 digits (first digit is 6)…99999999 8 digits Business Identification Number»
- [Katalog datových prvků a dalších položek používaných v Informačních systémech o platu a služebním příjmu (ISPSP), verze 2026-06 — data element AA0017][source-5] — Ministerstvo financí ČR, dated 2026-06-12, retrieved 2026-10-25 (link to 4 October archive). «NÁZEV IDENTIFIKAČNÍ ČÍSLO OSOBY (IČO) DEFINICE Identifikační číslo (IČO) poskytovatele dat.» … «Výpočet kontrolního čísla: jednotlivé číslice pořadového čísla se násobí zprava čísly 2, 3, 4, 5, 6, 7, 8 a součiny se sečtou. Výsledek součtu dělíme číslem 11 a celočíselný zbytek odečteme od čísla 11. Rozdíl tvoří kontrolní číslici. Je-li zbytkem nula, pak kontrolní číslice je 1. Je-li zbytkem číslo 10, pak kontrolní číslice je 1, je-li zbytek po dělení 1, pak kontrolní číslice je 0.»
- [Katalog datových prvků (ISPSP), verze 2026-06 — data element AA0017][source-5] — Ministerstvo financí ČR, dated 2026-06-12, retrieved 2026-10-25 (link to 4 October archive). «PŘÍPUSTNÉ HODNOTY 00000001–99999994»
- [Czechia - Information on Tax Identification Numbers][source-2] — OECD (jurisdiction-supplied by Czechia), retrieved 2026-07-23 (table), for the leading 6; [§ 130 odst. 4 zák. č. 280/2009 Sb., daňový řád][source-4] — e-Sbírka, version in force from 2026-01-01, retrieved 2026-11-02, for when the tax administrator assigns its own identifier. «699999999 9 digits (first digit is 6) Special (generated) Identification Number is issued to individuals who do not have a Personal Identification Number and to legal entities that do not have a Business Identification Number.» … «Správce daně rozhodnutím přidělí daňovému subjektu vlastní identifikátor v případě, že» … «a) není daňovému subjektu přidělen obecný identifikátor, nebo» … «b) o jeho přidělení daňový subjekt, který je fyzickou osobou a který jej dosud nemá přidělen, požádá; takto přidělený vlastní identifikátor tvoří kmenovou část daňového identifikačního čísla.»
- [ČSSZ, Standardní kontrola rodného čísla a evidenčního čísla pojištěnce (via Stdnum\CZ\Rc, cz.rc)][source-1] — Czech Social Security Administration (ČSSZ), retrieved 2026-07-13. «**RČ** — the existence of the birth number is zák. č. 133/2000 Sb. §13; its **validation rule** (month decode, `000` serial, century seam, whole-number mod-11) is the ČSSZ *Standardní kontrola*, quoted and graded in [Czech birth-number rules](cz.md#cz-rc-provenance).» «„4 … délka RČ = 9 znaků a zároveň kocovka je "000" … Koncovka rodného čísla 000 je nepřípustná.“» «„Pokud MESIC > 50 … MESIC = MESIC – 50; … Pokud MESIC > 20 … RC+ = TRUE; MESIC = MESIC – 20.“ … „7 Kontrola hodnoty měsíc … Hodnota měsíc musí být 1-12.“» «„12 Dělitelnost 11 … délka RČ = 10 a zároveň RČ není dělitelné 11 … Rodné číslo není dělitelné 11.“»
- [MZ ČR NZIS/DASTA, Struktura rodného čísla (DSBET), citing FSÚ ČVK 2898/1985; with MV ČR, Zadání funkcionalit aplikace registru rodných čísel (květen 2011) — via Stdnum\CZ\Rc](https://dastacr.cz/dasta/hypertext/DSBET.htm) — Czech Ministry of Health (MZ ČR); Ministry of the Interior (MV ČR), re-verified 2026-07-14. «**Residual, stated:** from 1986 on, a ten-digit number whose first nine digits leave remainder 10 and which ends `0` is accepted where the ordinary rule would refuse it…»
- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf) — European Commission, DG TAXUD, retrieved 2026-07-23 (table). «CZ daňové identifikační číslo (DIČ)»
- [§ 130 odst. 3 zák. č. 280/2009 Sb., daňový řád][source-4] — e-Sbírka, version in force from 2026-01-01, retrieved 2026-11-02. «Obecným identifikátorem je u fyzické osoby rodné číslo, popřípadě jiný obecný identifikátor, stanoví-li tak zákon, a u právnické osoby identifikační číslo.»
- [§ 130 odst. 3 zák. č. 280/2009 Sb., daňový řád][source-4] — e-Sbírka, version in force from 2026-01-01, retrieved 2026-11-02; [Czechia - Information on Tax Identification Numbers][source-2]. «For legal persons/entities registered for tax purposes, the TIN is identical to the Business Identification Number.»
- [Czechia - Information on Tax Identification Numbers, § II][source-2]. «699999999 9 digits (first digit is 6) Special (generated) Identification Number is issued to individuals who do not have a Personal Identification Number and to legal entities that do not have a Business Identification Number.»

### Limits of the evidence

- **CORROBORATED.** The 8-digit IČO check digit (`cz-vat-ico-checksum`). The Ministry of Finance's *Katalog datových prvků*, data element AA0017, prints the formula, but the Ministry is not the IČO's issuer, and 2 of the 3,684,790 IČOs of the Registr osob fail it. **Open question.** A publication of the IČO's administrator stating the check digit.

- **UNSOURCED.** An IČO-form DIČ beginning with 9 is accepted (`cz-vat-ico-leading-9`). AA0017's permitted range 00000001–99999994 includes 9-leading numbers, but it is the check-digit envelope of a non-issuer. **Open question.** A statement of the IČO's administrator on its leading digit.

- **UNSOURCED.** The leading-6 VČP is accepted on structure alone, with no check digit (`cz-vat-vcp-no-checkdigit`). python-stdnum's check digit is reverse-engineered; no primary text states one. **Open question.** A Financial Administration publication of the VČP's check digit, if it has one.

- **CORROBORATED.** The IČO form of the DIČ is exactly eight digits (`cz-vat-ico-eight-digits`). § 130 daňového řádu states no digit count; zák. č. 111/2009 Sb. § 24 písm. c) defines the IČO as a numeric code with no length; only the OECD sheet and AA0017 give eight digits. **Open question.** A statute or a publication of the IČO's administrator stating its length.

- **CORROBORATED.** The VČP is nine digits beginning with 6 (`cz-vat-vcp-leading-6`). § 130 odst. 4 daňového řádu says when the tax administrator assigns its own identifier, not its form; the Financial Administration's instruction on changing a DIČ is silent; only the OECD sheet gives the form. **Open question.** A Financial Administration publication of the VČP's form.

### Issuance and scope

**Identifier `CZ.DIC` — Daňové identifikační číslo.**

- **Issuing authority:** Financial Administration of the Czech Republic (správce daně), on registration under § 125 ff. daňového řádu
- **English name:** Tax identification number
- **Structure as published:** 'CZ' + kmenová část = obecný identifikátor (rodné číslo for a natural person, IČO for a legal person) or VČP / special generated number

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`CZ-GFR-DIC`). «V rámci registračního řízení podle § 125 a násl. daňového řádu je daňovému subjektu přiděleno DIČ, které je složeno z kódu „CZ“ a kmenové části, která je tvořena obecným identifikátorem, nebo VČP (§ 130 odst. 1 daňového řádu). …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`CZ-GFR-DIC`). «V rámci registračního řízení podle § 125 a násl. daňového řádu je daňovému subjektu přiděleno DIČ, které je složeno z kódu „CZ“ a kmenové části».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`TAXUD-ANNEX2`). «CZ daňové identifikační číslo (DIČ)».
- **Company** — issued for this purpose, `Kind::Company` declared (`OECD-CZ`). «For legal persons/entities registered for tax purposes, the TIN is identical to the Business Identification Number.... Tax Identification Number (TIN) consisted of the country code CZ followed by either the Business Identification Number, …».

### Sources

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf). European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [Metodicky pokyn ke zmene danoveho identifikacniho cisla na zadost danoveho subjektu, c. j. 79651/20/7700-10123-010450][source-3]. General Financial Directorate (Generalni financni reditelstvi), Financial Administration of the Czech Republic. Current, accessed 2026-07-23. `CZ-GFR-DIC`. «V ramci registracniho rizeni podle § 125 a nasl. danoveho radu je danovemu subjektu prideleno DIC, ktere je slozeno z kodu „CZ“ a kmenove casti, ktera je tvorena obecnym identifikatorem, nebo VCP (§ 130 odst. 1 danoveho radu). …»

- [Czechia - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied by Czechia). Current, accessed 2026-07-23. `OECD-CZ`. «The Czech Republic uses Personal Identification Number to identify individuals.... If an individual is registered for tax purposes, …»

### Related identifiers

- **`CZ.ICO` — Identifikační číslo osoby** (Registry office (per the OECD sheet: 'number issued by registry office to legal or natural persons for business purposes')). The authority issues it for: tax, company. ⚠ The quote behind tax, company does not name the identifier. Sources: [OECD (jurisdiction-supplied by Czechia)][source-2], [General Financial Directorate (Generalni financni reditelstvi), Financial Administration of the Czech Republic][source-3].
- **`CZ.SPECIAL` — Vlastní identifikátor správce daně / Special Identification Number** (Financial Administration of the Czech Republic (generated by the tax administration's information system)). The authority issues it for: person, tax, company. ⚠ The quote behind person, company does not name the identifier. Sources: [OECD (jurisdiction-supplied by Czechia)][source-2], [General Financial Directorate (Generalni financni reditelstvi), Financial Administration of the Czech Republic][source-3].

**Personal RČ-based Faker subset.**

The attachment was freshly checked independently of the national validator:
[Act 280/2009, §130(1),(3)][source-4],
e-Sbírka current version effective 2026-01-01, states
“Daňové identifikační číslo obsahuje kód „CZ“ a kmenovou část” and
“Obecným identifikátorem je u fyzické osoby rodné číslo”. This sources the
exact personal DIČ attachment, not IČO or VČP formation (**SOURCED**).
The Financial Administration's [current guidance](https://financnisprava.gov.cz/cs/dane/zivotni-situace/zacinate-podnikat)
repeats this composition, and its [19 January 2026 answer](https://app.fs.gov.cz/dotazy-verejnosti/dotaz/jak-zjistit-dic-obcan-cr-2282)
explicitly identifies DIČ as assigned to VAT registrants (and, until April 2026,
employers). The [GFŘ methodological instruction 79651/20][source-3],
article I, independently repeats the RČ attachment and explains the optional
separate VČP identifier. All were retrieved 2026-11-06. The current guidance's
other registration/turnover statements are not formation evidence for this Faker.

`fake(?DateTimeImmutable $birthDate = null, ?string $sex = null,
?int $seed = null, ?DateTimeImmutable $now = null): static` returns a `Vat` object.
Its compact form has nine or ten digits without `CZ`. `sex` is exactly `male`/`female` or randomly drawn.
Its formation is the ordinary RČ subset in [Czech birth-number rules](cz.md#cz-rc-provenance):
nine-digit serial 001..999 through 1953; ten-digit nonzero suffix 0001..9999 making
the entire number divisible by 11 thereafter; complete nonfuture date and female
month+50. Existing mulberry32 seeding, draw skipping and strict argument behavior
are retained; no generic branch selector is added.

Generation starts 1900-01-01 and ends 2053-12-31, clipped at today. This is an
explicit generator subset: nine-digit RČ values starting 6 also match this
parser's VČP dispatch, and would otherwise return non-personal branch metadata.
Restricting generation to 1900 onward avoids that overlap without changing
validation or pretending the VČP's formation is sourced. An explicit date before
1900, after 2053, after the reference day or otherwise impossible is refused before RNG creation.
The method delegates the RČ formation with this narrower lower bound; explicit
date/sex/seed calls agree with `Rc::fake()` in their shared domain. There is no
IČO, VČP, overflow, historical remainder 10 or administrative generation mode.

Both historical widths round-trip through national parsing and the CZ-prefixed
EU dispatcher. This constructs a personal DIČ structure only: it does not assign
a number, establish VAT registration or query VIES. No generated personal number
was sent to an authority. Personal existence has no public oracle; that open risk
persists. Generated values may collide with issued numbers and are not officially
reserved test data or a uniqueness/non-allocation guarantee.

Czech Registr osob open data for 1 October 2026 contains legacy IČOs that fail the common control. Applying that equation across all periods would reject real legal-entity identifiers. [Registr osob open data](https://szrcr.cz/images/dokumenty/ROS/Otevrena%20data/ros01_data.csv)

<a id="cz-bank-account-provenance"></a>

## Czech domestic bank account number

`cz.bank_account` · `Stdnum\CZ\BankAccount`

**Domestic fields.** `accountPrefix(): string` returns the six-digit padded prefix and
`mainAccountNumber(): string` the ten-digit padded main field.
`paymentSystemCode(): string` returns the four-digit provider code.
For example, `BankAccount::parse('27/0071')->accountPrefix()` returns `'000000'`.
The same value results from an explicit zero prefix. The original printed width
and presence of that prefix cannot be recovered. The fields follow ČNB Decree
169/2011 arts. 3, 5 and 6 below, which define the national format and specify
“The payment system code shall contain 4 digits”. No provider lookup is performed.

**PARTIAL.** The Czech National Bank (ČNB) regulates the national client account number and assigns payment system codes to providers. Article 3 defines the national number as “a client account identifier (Article 5) and a payment system code (Article 6)”. Article 4 places the bank code before the client identifier in the separate 24-character IBAN. The domestic contract covers the account maintained by the provider, including its four-digit routing code. [ČNB Decree 169/2011, arts. 2–6 and Annex](https://www.cnb.cz/export/sites/cnb/en/legislation/.galleries/decrees/decree_169_2011.pdf)

- **Decimal fields and display.** **SOURCED.** Article 5 allows an optional prefix of up to six digits and a main field of two to ten digits containing at least two nonzero digits. Leading zeros on either client field have no numerical significance. Article 6 requires four payment-code digits. ECBS illustrates both `prefix-main/bank` and `main/bank`. Its electronic field order is prefix, main, bank. The library pads these three fields to 6+10+4 and joins them for canonical disclosure. It also accepts that fixed-width encoding. Padding preserves the bank code in full and gives one spelling to absent and all-zero prefixes. [ECBS TR201 v3.23, Czech Republic pp. 39–40](https://www.cnb.cz/export/sites/cnb/cs/platebni-styk/.galleries/iban/download/TR201.pdf).

- **Per-component controls.** **SOURCED.** Both client fields must independently have zero residue modulo eleven. Count from the units, weighting each digit by the corresponding power of two starting with one. The ten residues in that order are 1, 2, 4, 8, 5, 10, 9, 7, 3, 6. A missing prefix has sum zero. An all-zero main field fails the component rule despite its zero residue. The bank code takes no part in either calculation. ČNB gives complete worked domestic examples with and without prefix. [ČNB example instructions](https://www.cnb.cz/en/payments/iban/how-to-enter-an-account-number-into-the-calculator/), [CERTIS Annex 1 v9, §§3.1–3.2](https://www.cnb.cz/export/sites/cnb/en/payments/.galleries/certis/download/CERTIS_rules_annex_01_20250519_v_9.pdf).

- **History and settlement.** **SOURCED** for Decree 62/2004 §4 and Annex 1, which applied the same field widths and independent controls to interbank settlement. Its written separation requirement took effect on 1 September 2004. Decree 169/2011 repealed it. CERTIS v9 identifies the debit and credit customer-account fields as UD and UK and requires a nonzero main field. Zero-filled unused participant-code fields and the corrective or blocked-item symbols in EC describe different fields. They provide no exception for a zero customer account. Earlier internal, pre-standard and differently presented legacy records are outside the qualified profile. [ČNB Decree 62/2004, §§4, 19 and Annex 1](https://www.cnb.cz/export/sites/cnb/cs/platebni-styk/.galleries/ucty_kody_bank/download/vyhl_62_2004_ps.pdf), [CERTIS Annex 1](https://www.cnb.cz/export/sites/cnb/en/payments/.galleries/certis/download/CERTIS_rules_annex_01_20250519_v_9.pdf).

- **Assignment.** **UNSOURCED** for any closed cross-period bank-code or unassigned account domain. Unknown, closed or invented accounts with valid components pass. Unmodelled archival spellings can fail. The validator makes no bank-code lookup.

`value()`, `compact()` and explicit Raw return the 20 digits in domestic field order. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Neither a checksum nor the worked examples establish routability or ownership. Authority originals stay private.

The native Faker draws a five-digit prefix body from 0–99,999, a nine-digit main body from 1–999,999,999 and a four-digit bank code from 0–9,999, padding each on the left. It completes each client component independently under the Annex. If the units would be 10, it decreases a positive penultimate digit by one and uses units 1. A zero penultimate digit instead becomes 1 with units 8. Its weight of two proves both adjustments. The positive main body and zero residue require at least two nonzero digits. This local construction can produce an absent prefix and preserves bank-code leading zeros. Generated fields carry no payment destination or unallocated-account guarantee.

<a id="cz-ico-provenance"></a>

## Czech IČO and historical control exceptions

`cz.ico` · `Stdnum\CZ\Ico`

The *identifikační číslo osoby* (IČO) identifies a registered legal person, entrepreneur or public authority. The responsible register editor assigns it in the Register of Persons (ROS). Administration transferred from ČSÚ to DIA on 1 November 2024. The Company facet describes the registration purpose. It cannot establish whether a holder is incorporated. [ČSÚ FAQ, Act 111/2009 §§24, 26](https://csu.gov.cz/vykazy/nejcastejsi_otazky_a_odpovedi_faq) · [DIA announcement](https://www.dia.gov.cz/cs/aktuality/4-11-2024-registr-obyvatel-a-registr-osob-presel-od-1-listopadu-2024-pod-digitalni-a-informacni-agenturu)

**Parsing.** The ROS specification states “IČO je osmimístné číslo”. Supply exactly eight ASCII digits, including any leading zero. The parser trims surrounding ASCII whitespace and preserves the digits. After the input bound, empty or nondecimal text gives `InvalidFormat` and another width gives `InvalidLength`. The ten-digit IČP identifies a premises. Czech VAT and birth numbers also have separate selectors. [ČSÚ ROS connection specification, §§2.1.1 and 2.1.5](https://www.szrcr.cz/images/dokumenty/ROS/Pr%CC%8Cipojeni%CC%81_Ais_editoru%CC%8A_ROS_k_syste%CC%81mu_za%CC%81kladni%CC%81ch_registru%CC%8A.pdf)

**Ordinary check digit.** Multiply the seven body digits by 8, 7, 6, 5, 4, 3 and 2. If the sum leaves remainder `r` modulo 11, the last digit is `(11 - r) % 10`. The Finance Ministry names the field “IDENTIFIKAČNÍ ČÍSLO OSOBY (IČO)”. The ordinary arithmetic and width are **SOURCED**. The ROS worked example is `47117061`, and its publisher's own number on the cover is `00025593`. `hasValidChecksum()` exposes this arithmetic independently of parsing. The generator draws seven digits and appends that control. The [archived June 2026 Finance Ministry catalogue][source-5] and the [December 2026 edition](https://mf.gov.cz/assets/attachments/2026-12-10_Katalog-datovych-prvku-2026.pdf#page=7) agree on the width and calculation for `AA0017` (p. 7) and `ICOpredkladatele` (p. 95). [Ministry catalogue index](https://mf.gov.cz/cs/ministerstvo/informacni-systemy/is-o-platech)

**Historical exceptions.** ROS explicitly records assignments outside the ordinary calculation: “V minulosti došlo v některých agendách k přidělení identifikátoru, který tomuto algoritmu nevyhovuje.” DIA's insert service enforces ADDO11 for new records. There is no published value-based test for all older exceptions. The parser therefore accepts the full eight-digit domain, including the 90,000,000 strings outside the ordinary check. The six strings outside the Ministry field's ordinary range `00000001`–`99999994` are part of that exposure. **UNSOURCED** (`cz-ico-historical-shapes`): no complete census or issued nonconforming example establishes which of these strings were assigned. A failed diagnostic is compatible with both a typo and a historic assignment. Parsing does not establish registration or current status. [ROS, §2.1.5](https://www.szrcr.cz/images/dokumenty/ROS/Pr%CC%8Cipojeni%CC%81_Ais_editoru%CC%8A_ROS_k_syste%CC%81mu_za%CC%81kladni%CC%81ch_registru%CC%8A.pdf) · [DIA E253 v01.01, p. 10](https://www.szrcr.cz/images/dokumenty/v%C3%BDvoj%C3%A1%C5%99i/detailn%C3%AD_popisy_eGon_slu%C5%BEeb/NovePopisy/DIA_popis_eGON_sluzeb_E253_rosVlozOsobu2.pdf)

<a id="cz-passport-qualification"></a>

## Czech passport numbers: qualified current-central and historical-regional representation

`cz.passport` · `Stdnum\CZ\Passport`

`cz.passport` /
`Stdnum\CZ\Passport` is a FORMAT_ONLY union of the currently described
central subset and explicitly historical regional representation. Its
independently qualified Faker is LEXICAL_ONLY. A grammar covering every period,
current generation or exceptional travel-document class remains unqualified.

Accept exactly **seven ASCII decimal digits**, including a leading zero, or
**eight ASCII decimal digits whose first digit is nonzero**:
`[0-9]{7}|[1-9][0-9]{7}`. Preserve every significant digit. Do not trim, pad,
remove separators, case-fold, transliterate Unicode, append an MRZ control or
infer a date or class from the number. Successful parsing proves this qualified
central/regional lexical representation, not issuance or status. The central
eight-digit subset with a nonzero first digit is currently sourced; comprehensive modern coverage is not claimed.

1. **Exact passport identities and historical rules — SOURCED.** The Interior
   Ministry's [English XML interface documentation](https://mv.gov.cz/invalid-documents-in-xml-format-on-file-czech-republic)
   separately labels **“Centrally issued passports”** (purple) and
   **“Regionally issued passports”** (green). Its actual HTML body was read,
   including the restrictions list omitted by an initial text extraction.
   Central numbers have eight digits; **“The first digit may not be a zero.”**
   Regional numbers have seven or eight digits, with the same eight-digit
   restriction; **“Seven-digit numbers may begin with a zero.”** Neither
   category has a series code. These are document numbers, not birth numbers,
   identity-card series, invalidity dates or MRZ controls. The page's future
   notice still refers to December 2005, so its regional/central descriptions
   are treated as historical evidence; publication under today's domain does
   not make them exhaustive modern issuance rules. No exact model-date mapping
   is established from colour alone.

2. **CURRENT central subset independently described — SOURCED.** The Ministry's
   [Czech XML page](https://mv.gov.cz/neplatne-doklady-ve-formatu-xml) identifies
   “cestovní pasy vydávané centrálně” and says “Číslo dokladu je tvořeno osmi
   číslicemi”; its following text excludes a leading zero and series. The
   [invalid-document explanatory page](https://mv.gov.cz/neplatne-doklady)
   independently describes the central burgundy family in those terms. The
   currently published Czech issuer documentation qualifies this bounded central
   subset, without proving completeness for all passports currently in circulation. Its invalid-document service ignores
   separators on submitted queries; that service input normalization is not
   adopted by this strict representation API. Reading documentation is not a
   validity/status query. No number or archive was submitted/downloaded.

3. **Independent historical width/alphabet corroboration — CORROBORATED.** The
   Commission's [OCS analysis v1.5.0, 22 July 2014](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf),
   section 2.6, printed page 12, explicitly names **“Passport: Cestovní pas”** and
   lists eight- and seven-digit `N` formats. The table and rendered page were
   read; printed page 10 defines `N` as decimal 0–9. The passport row is separate
   from the identity-card table continued on page 13. This is historical ECI
   collection software analysis, not Czech issuing law. It corroborates the
   issuer's width/decimal family; it does not override the issuer's nonzero
   eight-digit rule or license OCS punctuation cleanup in this library.

4. **Reason ordering and ASCII representation — library policy over SOURCED
   grammar.** Input over 128 bytes is TooLarge. Empty/nondecimal text is
   InvalidFormat; other decimal widths are InvalidLength; an eight-digit
   zero-leading number is InvalidFormat. Exact ASCII avoids substitution and
   loss of significant zeroes. These diagnostics/input policies reuse the
   existing sensitive numeric passport contract, not an issuing-law claim.
   No national checksum is enforced or independently qualified. Each possible
   final decimal is accepted lexically without claiming allocation controls.

5. **Ordinary generations and longer forms remain distinct open scopes.**
   [PRADO's Czech ordinary-passport index](https://www.consilium.europa.eu/prado/en/prado-documents/cze/A/O/docs-per-type.html)
   lists historical and current models. [CZE-AO-04002](https://www.consilium.europa.eu/prado/en/CZE-AO-04002/index.html)
   identifies the ordinary 2012 model and a November 2023 engraving change;
   those identity/security facts do not prove the complete modern serial
   grammar. The previously inspected [ESMA MiFIR Q&A, 31 March 2023](https://www.esma.europa.eu/sites/default/files/library/esma70-1861941480-56_qas_mifir_data_reporting.pdf),
   printed page 61, says the number is usually eight digits but can be longer.
   That financial-reporting reference does not enumerate those longer forms;
   Its warning limits the conclusion. The historical contract can
   refuse genuine passports outside its documented central/regional family.
   Exhaustive coverage of current, historical or exceptional documents is not
   claimed.
   The [issuer's foreigner-document guide](https://ipc.gov.cz/wp-content/uploads/2025/08/Vzory-dokladu-vydavanych-cizincum.pdf),
   page 18, separately names alien/refugee passports. Its illustrative
   C9900001/U9900001 do not source a citizen alphanumeric grammar and are not
   included. Identity cards, diplomatic/service/emergency/other travel
   documents and unspecified longer forms are not inferred from this union.

6. **Allocation and complete coverage — UNSOURCED residual
   `cz-passport-historical-allocation`.** The union mathematically admits
   100 million strings, including seven-digit all-zero and zero-leading
   constructions. The issuer rule forbids eight-digit leading zeroes, but no
   new allocation bans, reserved test ranges or national check digits are
   invented. Lexically admitted strings can be unassigned or from a different
   category. Conversely a rejected longer, alphanumeric or other-generation
   value is merely outside this qualified contract, not established as an
   invalid passport. Exact issuance periods and modern completeness remain open.

8. **Pinned comparison — PARTIAL, never issuing authority.** The actual
   digest-verified npm stdnum 1.16.0 archive (pinned commit
   `c9b0b954ba054297733b887f875b4fefd9f8b38b`) was read. Its
   `src/cz/passport.ts`, SHA-256
   `420c7f94351e65dddcdef3262796f75a9afcf52231bf8fcde186a5b78a23dbfa`,
   requires exactly eight digits after Unicode/separator cleanup and permits
   leading zeroes. PHP instead preserves the independently qualified historical
   seven-digit branch and nonzero eight-digit boundary, with strict original
   input and sensitive output. The mapping cannot claim semantic parity.

9. **Privacy and personal reality limit.** String conversion and JSON return canonical text. Select the masked format for display. No online/existence capability, issuer lookup,
   authenticity, assignment, uniqueness, status, holder, expiry or travel-
   eligibility conclusion follows. Issued-population reality testing is
   unavailable/unperformed; no zero-false-negative claim is made. The missing
   reality oracle and broader-generation coverage remain open risks.

<a id="cz-psc-provenance"></a>

## Czech poštovní směrovací číslo

`cz.psc` · `Stdnum\CZ\Psc`

`cz.psc` is Česká pošta’s five-digit PSČ, poštovní směrovací číslo. The operator’s August 2025 explanation says PSČ operate from 1 January 1973 and identifies the initial routing zones as “čísla od 1 do 7 představující první číslo pětimístného kódu”. The Commission’s Czech profile independently states the first position ranges from 1 to 7. The UPU specifies “1 space between 3rd and 4th digits” and prints 100 00 and 251 66. **SOURCED** for width, nonzero first digit bounded at seven, and presentation. The following gap before the locality belongs to the address line. [Česká pošta, August 2025, answer 2](https://www.ceskaposta.cz/documents/d/guest/srpen-2025-pdf) · [EC national sheets, Czechia](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3) · [UPU, Czechia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/czeEn.pdf)

**Reality and limits.** In the operator’s municipality-part export, 16,205 rows give 2,680 distinct five-digit PSČ, spanning all seven initial digits. That snapshot supports the range and supplies no universal address-membership rule. The operator describes how office closures weakened the original relationship between routing numbers and delivery offices. The selector covers the Czech national range, including compact digits. It makes no claim for Slovakia or for every historical Czechoslovak allocation. The source-constrained Faker draws once from 10000–79999. [Česká pošta, municipality-part PSČ export](https://www.ceskaposta.cz/documents/d/guest/csv_cobce_psc-zip?download=true) · [Operator’s historical explanation](https://www.ceskaposta.cz/documents/d/guest/srpen-2025-pdf)

[source-1]: https://www.cssz.gov.cz/web/cz/standardni-kontrola-rodneho-cisla-a-evidencniho-cisla-pojistence
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/czechia-tin.pdf
[source-3]: https://financnisprava.gov.cz/assets/cs/prilohy/d-sprava-dani-a-poplatku/79651_20_MP_ke_zmene_DIC_na_zadost_subjektu.pdf
[source-4]: https://e-sbirka.gov.cz/eli/cz/sb/2009/280/2026-01-01
[source-5]: https://web.archive.org/web/20261004201334id_/https://mf.gov.cz/assets/attachments/2026-06-12_Katalog-datovych-prvku-1pol-2026.pdf#page=7
