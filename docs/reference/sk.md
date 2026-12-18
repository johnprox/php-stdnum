# Slovakia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Rodné číslo (RČ)](#sk-rc-provenance)
- [Slovak VAT (IČ DPH)](#sk-vat-provenance)
- [Slovak IČO](#sk-ico-provenance)
- [Slovak passport: historical ordinary B-number representation](#sk-passport-provenance)
- [Slovak poštové smerovacie číslo](#sk-psc-provenance)
- [Slovak VAT syntax and control scope](#sk-vat-authority-syntax-no-checkdigit)

<a id="sk-rc-provenance"></a>

## Rodné číslo (RČ)

`sk.rc` · `Stdnum\SK\Rc`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

**Encoded fields.** `encodedBirthDate(): DateTimeImmutable` gives the civil day
at midnight UTC within the supported width-based interpretation, 1854–1953
for nine digits and 1954–2053 for ten. The year stays fixed across reference
changes. `encodedSex(): Stdnum\Semantic\EncodedSex` reads the month band.
Only the +50 female offset applies. A ten-digit number beginning in 54
continues to read as 1954 even under a 2054 reference.

9/10 digits,historical width/century,female month+50,nonfuture calendar;ten-digit strict divisibility 11 only.

**Generation.** Complete dates 1854..2053;female month+50;nine digits through 1953,ten from 1954 with divisibility 11.

### Validation rules

- Whitespace and the slash '/' are stripped from anywhere in the input before any check. **No separate grade**.
- Alphabet: after normalisation only the digits 0-9; an empty value or any other character -> InvalidFormat. **Sourced**.
- Length: 9 or 10 digits after normalisation, else InvalidLength. **Sourced**.
- Month (positions 3-4): +50 for women and nothing else; 51-62 decode to 1-12, and any other value outside 01-12 (including the Czech +20 bands 21-32 / 71-82) fails the calendar test -> InvalidDate. **Sourced**.
- Century from the length and YY (positions 1-2): 9 digits -> YY > 53 ? 1800 + YY: 1900 + YY; 10 digits -> YY > 53 ? 1900 + YY: 2000 + YY. **Sourced**.
- The decoded (year, month, day), day from positions 5-6, must be a real calendar date, else InvalidDate. **Sourced**.
- future birth date policy: a birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- Ten-digit form only: the whole 10-digit number must be divisible by 11, with no exception (otherwise InvalidChecksum); a 9-digit (pre-1954) number carries no check digit and is not tested. **Sourced**.
- NOT enforced: no prohibition of a '000' serial in the 9-digit form (535101000 is valid, although the Czech ČSSZ test 4 rejects it). **Sourced**.

**Rule sources**

- [Zákon NR SR č. 301/1995 Z. z. o rodnom čísle, § 2][source-1] — Národná rada Slovenskej republiky, via Slov-Lex (Ministerstvo spravodlivosti SR), časová verzia účinná od 15.07.2024; retrieved 2026-07-23 (status: current). «Rodné číslo pridelené osobe narodenej do 31. decembra 1953 je deväťmiestne s trojmiestnou koncovkou.» «Rodné číslo pridelené osobe narodenej po 1. januári 1954 je desaťmiestne so štvormiestnou koncovkou; pritom celé desaťmiestne rodné číslo musí byť bezo zvyšku deliteľné číslom 11.»
- [Zákon NR SR č. 301/1995 Z. z. o rodnom čísle, § 2 ods. 3][source-2] — Národná rada Slovenskej republiky, via Slov-Lex (Ministerstvo spravodlivosti SR), consolidated 2024-07-15. «Prvé dvojčíslie rodného čísla vyjadruje posledné dve číslice roku narodenia osoby, druhé dvojčíslie vyjadruje číselné označenie mesiaca narodenia osoby **(u žien zvýšené o 50)**, tretie dvojčíslie vyjadruje číselné označenie dňa narodenia osoby …»

### Issuance and scope

**Identifier `SK.RC` — rodné číslo.**

- **Issuing authority:** Ministerstvo vnútra Slovenskej republiky determines the numbers and maintains the register; the matričný úrad (registry office) assigns them at birth registration
- **English name:** Birth number
- **Structure as published:** Date of birth plus a distinguishing suffix. YY MM DD, month +50 for women. Assigned to a person born up to 31 December 1953: 9 digits with a 3-digit suffix. Assigned to a person born after 1 January 1954: 10 digits with a 4-digit suffix, and the whole 10-digit number must be divisible by 11 without remainder.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SK-RC`). «Rodné číslo je trvalý identifikačný osobný údaj fyzickej osoby (ďalej len „osoba“), ktorý zabezpečuje jej jednoznačnosť v informačných systémoch.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`SK-OECD`). «If the natural person does not have the TIN assigned, their unique birth number is used for automatic exchange of information purposes.... …».
- **Vat** — distinct identifier, not declared (`SK-DPH`).
- **Company** — distinct identifier, not declared (`SK-RC`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`SK-SP`). «Identifikačné číslo sociálneho zabezpečenia je rodné číslo.».

### Sources

- [Zákon Národnej rady Slovenskej republiky č. 301/1995 Z. z. o rodnom čísle, § 1-§ 5, § 10 — časová verzia účinná od 15.07.2024][source-1]. Národná rada Slovenskej republiky, via Slov-Lex (Ministerstvo spravodlivosti SR). Current, accessed 2026-07-23. `SK-RC`. Exact quotation unverified.

- [Jurisdiction's name: Slovak Republic — Information on Tax Identification Numbers, Sections I-III][source-3]. Finančné riaditeľstvo SR / Slovak Republic, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SK-OECD`. «Slovakia issues TIN only for (natural and legal) persons who perform business activities and who have an obligation to register at local tax office. …»

- [Zákon č. 461/2003 Z. z. o sociálnom poistení, § 235 ods. 1 (posledná veta)][source-4]. Národná rada Slovenskej republiky, via Slov-Lex. Current, accessed 2026-07-23. `SK-SP`. «Identifikačné číslo sociálneho zabezpečenia je rodné číslo.»

- [Zákon č. 222/2004 Z. z. o dani z pridanej hodnoty, § 4][source-5]. Národná rada Slovenskej republiky, via Slov-Lex. Current, accessed 2026-07-23. `SK-DPH`. «daňový úrad zaregistruje... zdaniteľnú osobu, ktorá bola povinná podať žiadosť o registráciu pre daň..., pridelí jej identifikačné číslo pre daň a vydá rozhodnutie o registrácii pre daň»

**Complete-date synthetic generation.**

`Rc::fake(?DateTimeImmutable $birthDate = null, ?string $sex = null,
?int $seed = null, ?DateTimeImmutable $now = null, ?int $minAge = null, ?int $maxAge = null): static` generates the exact
birth-date domain `1854-01-01..2053-12-31`, clipped at `now`. An explicit date
keeps its civil day, discarding its time and zone. `sex` accepts exactly `male`
or `female`. With null the generator draws either. Supplied age bounds narrow
the date draw. An explicit birth date takes precedence after the bounds are
validated. The generator offers no allocation, serial, Czech overflow or
exceptional-control option. It draws directly from the supported dates without retries.

The [official Act 301/1995 text, version effective from 2024-07-15][source-2],
retrieved again 2026-11-06, names the identifier in §2: «Rodné číslo sa tvorí z
dátumu narodenia osoby a z koncovky». §2(3)-(5) gives the date pairs, female
month+50, three-digit suffix through 1953 and four-digit suffix thereafter, with
whole-number divisibility by 11. These rules are SOURCED. The YY/width decoder
can distinguish 1854..1953 (nine digits) and 1954..2053 (ten digits) exactly;
the generation bounds preserve the requested date through that existing decoder
and do not impose a new validator restriction. In particular,2054 cannot be
faithfully generated by spelling 54 in a ten-digit number: that reads as 1954.

For the nine-digit form the generator draws the entire `000..999` suffix;
Slovak §2 states its width and no zero prohibition, so no Czech exclusion is
borrowed. For the modern form it selects directly from every four-digit suffix
that makes the whole ten-digit value divisible by 11. There are 909 or 910 such
suffixes for every date/sex prefix. An unrepresentable last-digit remainder is
never mapped to 0; the Czech historical exception is not part of generation.
Requests with an invalid sex, future/out-of-domain birth date or a reference
date before 1854 are refused with `InvalidArgumentException` before the PRNG
is created, consistently with Deterministic generation and time. The common PHP date-range restriction
also applies. Draw order is optional sex, optional date, suffix.

Tests use source-constructed vectors and a whole-number alternating digit sum
independent of both the generator's progression of divisible values and the
parser's decimal-modulus primitive. Sweeps cover 2,000 seeds in each of the
default, explicit historical and explicit modern branches, plus date/sex fidelity
at 1854/1900/1953/1954/2000/2053 seams, leap days, suffix endpoints, strict argument
handling and pre-draw refusal. A coupled generator/parser modulus change is
detected even though both wrong implementations agree. No personal existence
oracle is available, and no generated number is claimed to be unallocated
or reserved: collision with an issued number remains an open risk.

Further source material: [Decree 55/1976, §1(2) and footnote 1](https://static.slov-lex.sk/static/SK/ZZ/1976/55/vyhlasene_znenie.print.html) · [ELDP operational manual, p. 6](https://www.socpoist.sk/sites/default/files/2022-12/21072020-DP-ELDP-MUPZ-UPR2_0.pdf)

<a id="sk-vat-provenance"></a>

## Slovak VAT (IČ DPH)

`sk.vat` · `Stdnum\SK\Vat`

Exactly 10 national ASCII digits after existing normalization;parser has no checksum/positional restriction.

**Generation.** November 2020 subset:nonzero leading,third digit 2/3/4/7/8/9,whole number divisible 11.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'SK' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'SK' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation only the digits 0-9; an empty value or any other character -> InvalidFormat. **No separate grade**.
- Length: exactly 10 digits after normalisation, else InvalidLength; with the alphabet, the only rejecting rule the type has. **Sourced**.
- Parser accepts every ten-digit body without a check; it does not impose the historical formation rule universally. **Library policy; unsourced acceptance outside the documented subset**.
- Parser does not universally enforce the nonzero first digit or third-digit set 2/3/4/7/8/9. **Unsourced acceptance outside the historical subset**.
- Class-level #[NumberType] metadata, not a validity rule: Kind::Person and Kind::Company are declared in the maximal facet set alongside Vat, but no value can prove a natural-person holder; nothing is accepted or rejected on it (`sk-vat-person-possibility`). **Unsourced**.

**Rule sources**

- Finančná správa SR, Integračné rozhranie (e-kasa integration specification), §3.3.12.8 IcDph — Finančná správa SR, 2022-11-04; retrieved 2026-07-28. «IČ DPH je vo väčšine prípadov zhodné s DIČ, obsahuje navyše prefix "SK", skratku pre Slovensko, a teda IČ DPH tvorí 12 znakov.» **Dĺžka:** 10 až 12 znakov · **Povolené hodnoty:** `SK[0-9]{8,10}` · **Príklad:** `SK2004567890`.
- [Finančná správa SR, control-statement schema kv_dph_2025.xsd, in force from 1.1.2025](https://ekr.financnasprava.sk/Formulare/XSD/kv_dph_2025.xsd); also its control-statement page «Pri zadávaní tuzemského IČ DPH je potrebné dodržať správny formát (SK9999999999)» and its VAT-return e-form «IČ DPH musí obsahovať práve 10 cifier» — Finančné riaditeľstvo SR; retrieved 2026-10-27. «Identifikacne cislo platitela dane z pridanej hodnoty v tuzemsku.» … «Vyzaduje sa format SK##########» (pattern `SK\d{10}`)
- BMF November 2020 p29 publishes the Member-State-authorised mod11 construction; current Finančná správa schema fixes ten digits; the e-kasa illustration conflicts with the control.
- BMF November 2020 p29 explicitly publishes those ranges with Member-State approval; the current issuer format table does not establish their exhaustive scope.
- [zákon č. 222/2004 Z. z. o dani z pridanej hodnoty, § 4][source-5] — Národná rada Slovenskej republiky, via Slov-Lex, časová verzia účinná od 01.01.2026; retrieved 2026-07-23 (status: current).

### Limits of the evidence

- **UNSOURCED OUTSIDE THE DOCUMENTED HISTORICAL SUBSET.** ACCEPTANCE: any ten-digit body remains structurally valid (`sk-vat-no-checkdigit`). Fresh BMF November 2020 p29 supplies mod11 and positional ranges. Current issuer schema/e-forms fix width; e-kasa prints an incompatible control example. No exhaustive applicability rule was established. **Open question.** Issuer clarification of current/historical exceptions and the e-kasa illustration before a validation change. Cost: roughly eleven times the mod11 subset, plus values outside historical position ranges, remains accepted.

- **UNSOURCED.** The `person` possibility on the IČ DPH (a per-value possibility in the maximal facet set) (the authority is SILENT on the IČ DPH as a tax id and the structure is SILENT) and recorded here rather than over-modelled (`sk-vat-person-possibility`). A natural person can be an IČ DPH VAT payer (§4 zákona č. 222/2004 Z. z.; authority person=T), but the Slovakia TIN sheet does not name the IČ DPH as a TIN (authority tax=SILENT) and no source states any structural rule on the ten-digit form — so nothing in the value distinguishes a natural-person payer from an entity, and Person is left out of the maximal set rather than asserted class-wide on a … **Open question.** A Finančná správa SR publication of a structural rule separating a natural-person IČ DPH from an entity's, or of the IČ DPH's status as a personal TIN.

### Issuance and scope

**Identifier `SK.ICDPH` — identifikačné číslo pre daň.**

- **Issuing authority:** Daňový úrad (tax office) / Finančné riaditeľstvo SR
- **English name:** VAT identification number
- **Structure as published:** SK + 10 digits (per the Financial Administration's own member-state structure table). The VAT act itself publishes no structure for the domestic number.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SK-DPH`). «Uplynutím dňa, kedy právnická osoba alebo fyzická osoba prestáva byť platiteľom, končí prebiehajúce zdaňovacie obdobie a zaniká platnosť identifikačného čísla pre daň;» (§ 81 ods. 4: a natural person holds an IČ DPH).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`SK-DPH`). «daňový úrad zaregistruje... zdaniteľnú osobu, ktorá bola povinná podať žiadosť o registráciu pre daň podľa odseku 2 písm. a), pridelí jej identifikačné číslo pre daň a vydá rozhodnutie o registrácii pre daň».
- **Company** — ambiguous, `Kind::Company` declared (`SK-OECD`). «TIN must be presented on each invoice according to VAT Act 222/2004 Coll.».
- **Social security** — distinct identifier, outside the registry vocabulary (`SK-SP`).

### Sources

- [Zákon č. 222/2004 Z. z. o dani z pridanej hodnoty, § 4 ods. 4, 6, 7, 12, § 81 ods. 4, § 83 ods. 1 (časová verzia 52, účinná od 01.01.2026 do 31.12.2026)][source-5]. Národná rada Slovenskej republiky, via Slov-Lex. Current, accessed 2026-07-23. `SK-DPH`. «daňový úrad zaregistruje a) zdaniteľnú osobu, ktorá bola povinná podať žiadosť o registráciu pre daň podľa odseku 2 písm. a), pridelí jej identifikačné číslo pre daň a vydá rozhodnutie o registrácii pre daň najneskôr do desiatich dní odo dňa doručeni …»

- [Štruktúra identifikačných čísel DPH členských štátov EU (21.03.2016)](https://www.financnasprava.sk/_img/pfsedit/Dokumenty_PFS/Infoservis/Aktualne_informacie/dph/2016/2016.03.21_IC_DPH_EU.pdf). Finančná správa Slovenskej republiky. Superseded (Dated 21 March 2016 and self-described as informative only ('Zoznam má len informatívny charakter'). …), accessed 2026-07-23. `SK-FS`. Exact quotation unverified.

- [Jurisdiction's name: Slovak Republic — Information on Tax Identification Numbers, Section III][source-3]. Finančné riaditeľstvo SR / Slovak Republic, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SK-OECD`. «TIN must be presented on each invoice according to VAT Act 222/2004 Coll.»

- [Zákon č. 461/2003 Z. z. o sociálnom poistení, § 235 ods. 1][source-4]. Národná rada Slovenskej republiky, via Slov-Lex. Current, accessed 2026-07-23. `SK-SP`. «Identifikačné číslo sociálneho zabezpečenia je rodné číslo.»

### Related identifiers

- **`SK.DIC` — daňové identifikačné číslo** (Finančné riaditeľstvo SR / správca dane (the tax administrator), on registration). The authority issues it for: person, tax, company. ⚠ The quote behind person, company does not name the identifier. Sources: [Finančné riaditeľstvo SR / Slovak Republic, via the OECD AEOI portal / European TIN Portal][source-3], [Národná rada Slovenskej republiky, via Slov-Lex](https://www.slov-lex.sk/static/SK/ZZ/2009/563/20260101.html), [Národná rada Slovenskej republiky, via Slov-Lex][source-4].

Further source material: [*Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern*, November 2020](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

<a id="sk-ico-provenance"></a>

## Slovak IČO

`sk.ico` · `Stdnum\SK\Ico`

**Encoded fields.** `baseNumber(): string` returns the eight canonical base digits, including any padding applied to six-digit input. `unitReference(): ?string` returns the four remaining digits on the twelve-digit layout and `null` otherwise. The [Finance Ministry’s 2016 form MF/015696/2016-721, p. 20](https://www.finance.gov.sk/files/archiv/priloha-stranky/3541/82/Poucenie-DP-FO-typ-B.pdf#page=20) and [Financial Administration guidance 2/PO/2026/IM, p. 1](https://www.financnasprava.sk/_img/pfsedit/Dokumenty_PFS/Zverejnovanie_dok/Aktualne/DP/DPPO/2026/2026.01.15_002_PO_2026_IM_poukaz_podiel_dane.pdf#page=1) describe the association-unit form. “Organizačné jednotky občianskych združení môžu mať 8 alebo 12 miestne IČO.” The last four positions are distinguishing characters (“po starom SID, po novom poradové čísla”). A missing suffix therefore cannot rule out a unit. Retain the complete IČO for filing. The base alone cannot verify a parent relationship.

The [Financial Statements Register glossary](https://registeruz.sk/cruz-public/content/Manual-verejny.pdf) describes the ordinary base as seven sequence digits and one control. `sequenceNumber(): string` and `checkDigit(): string` return these positions of the canonical base, including any leading padding. They never use the four-digit unit reference for the split. The parser cannot verify the control across historical and unit forms.

Six historical digits padded to eight, eight-digit organization or twelve-digit organizational-unit field. Documented grouping accepted on eight-digit forms.

structural validation. Act 272/2015 §9 uses “identifikačné číslo organizácie” and “IČO” for the reference assigned in the Slovak Register of Legal Entities, Entrepreneurs and Public Authorities (RPO). Under §9(1), (3), the Ministry of the Interior determines formation and assigns the number. The Statistical Office previously performed this function. Legal persons, natural-person entrepreneurs and qualifying organizational units receive it. The `sk.ico` selector has Company and Person facets and uses the established sensitive-value policy. DIČ, IČ DPH, rodné číslo, EUID and Czech IČO identify other fields or registrations. [Act 272/2015, §§2, 9–10](https://static.slov-lex.sk/static/SK/ZZ/2015/272/20260817.print.html) · [Earlier wording](https://www.culture.gov.sk/storage/2021/03/ZZ_2015_272_20201101.pdf)

- **Ordinary and shorter form.** **SOURCED.** NBS calls the reporting unit's IČO an “osemmiestne identifikačné číslo” and gives a leading-zero example. The Labour Ministry's 2026 form explicitly directs filers to add two leading zeros to a six-digit IČO. The Justice Ministry's REPLIK guide lists six, eight and twelve digits for the populated RPO field. Six digits therefore canonicalize to eight and existing zeros remain significant. The API accepts those documented field widths. It does not repair arbitrary truncated data. [NBS reporting methodology, IČO](https://nbs.sk/_img/documents/ohp/metodika.pdf) · [Labour Ministry reporting form](https://www.mpsvr.sk/files/slovensky/ministerstvo/analyticke-centrum/2025/vykazy_2025_2026/f_va-mpsvr-sr-6-01_2026.pdf) · [Justice Ministry guide, field 35](https://www.justice.gov.sk/dokumenty/2026/02/REPLIK_veritel_uzivatelska_prirucka_v1.0.2.pdf).

- **Organizational unit.** **SOURCED.** The Interior Ministry’s 2019 NGO-register FAQ §8.C names “12 miestnym IČO”. It distinguishes eight-digit earlier issues through 2001, twelve-digit conversions of the 2002–2015 special identification (SID), and newly assigned twelve-digit numbers for the described units. The current NGO register requests eight or twelve digits. The official volunteer fire association record displays both the parent and unit IČOs. The entire twelve-digit value is canonical. Truncating a unit to eight digits can change which entity a filing identifies. The parser checks no parent linkage or suffix allocation. [Ministry FAQ, pp. 18–19](https://www.minv.sk/swift_data/source/rozvoj_obcianskej_spolocnosti/legislativne_aktivity/Zakon-o-registri-MNO_Casto-kladene-otazky_2019-02-06.pdf) · [NGO register field](https://ives.minv.sk/rmno/) · [Published association record](https://ives.minv.sk/rmno/detail/13542111336229056990/13542106824196384110).

- **Presentation.** **SOURCED.** Accept contiguous ASCII digits. For eight digits, the NBS TARGET-SK table prints groups of 2–3–3 with typographic spaces and the Interior Ministry’s signed agreement prints four pairs. The parser accepts single ordinary or nonbreaking spaces in 2–3–3, and ordinary spaces between four pairs. Other grouping and punctuation have no normalization contract. Raw output always uses the compact field. [NBS, October 2026 list, Slovak central bank row](https://nbs.sk/platby/platobne-systemy/target-services/zoznam-ucastnikov-target2-sk-2/) · [Interior Ministry agreement, art. I](https://obchodnyvestnik.justice.gov.sk/Page/SuborDownload.aspx?IdSubor=641366).

- **Control.** **SOURCED** for an ordinary eighth control digit: the Financial Statements Register glossary says “7 číslic určuje poradie a 8 číslica je kontrolná”. The Statistical Office’s June 2021 RPO quality rule BP_SU_RPO_003 explicitly checks ADDO modulo 11. The issuer reports 170 of 922,468 records failed that check, including 148 in the Commercial Register. This measures recorded values, without deciding whether a discrepancy was a transcription error or a valid exceptional issue. A universally rejecting predicate, including full Slovak arithmetic, period exceptions and twelve-digit applicability, remains **UNSOURCED**. The validator can accept a mistyped control and advertises structural evidence only. [Financial Statements Register, glossary](https://registeruz.sk/cruz-public/content/Manual-verejny.pdf) · [RPO quality report, pp. 2 and 12](https://slovak.statistics.sk/wps/wcm/connect/ee0cfd28-9261-4d06-aeb1-d00f2b17daeb/Sprava_z_merania_kvality_udajov_RPO_podnikatelov_a_organov_verejnej_moci_jun_2021.pdf?CVID=nH3POQf&MOD=AJPERES).

**Reality and generation.** The NBS contact field and its TARGET-SK row agree after normalization. The ministry's NGO entry demonstrates a twelve-digit value with two leading zeros. No personal record was queried. The targeted sources establish neither exact weights and remainder handling for independent Slovak generation nor the organizational-unit allocation sequence. Offline parsing establishes neither issuance nor business registration or holder identity. Public regressions use synthetic strings. [NBS contact details](https://nbs.sk/o-narodnej-banke/kontakty/)

**Development comparison.** At commit `7ddf2ed279bbd46c44c6661f3bdaaac29d3adf0c` the Python Slovak module delegates its functions to the Czech module. It rejects the ministry's twelve-digit unit form and the six-digit input accepted by REPLIK. Its ordinary checksum rejection and removal of embedded slashes have no role in this implementation. The existing PHP Czech selector retains its own diagnostic and independently supported generation. [Upstream Slovak module](https://github.com/arthurdejong/python-stdnum/blob/7ddf2ed279bbd46c44c6661f3bdaaac29d3adf0c/stdnum/sk/ico.py) · [Czech cz.ico](cz.md#cz-ico-provenance)

**Native generation.**

Ordinary eight-place RPO IČO with a seven-digit sequence and an opaque final digit. Draw 0–99999999 once and pad to eight places. The Statistical Office reports ADDO MOD11 exceptions. The eighth place is sampled lexically. Organisational units and six-place input abbreviations are outside generation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="sk-passport-provenance"></a>

## Slovak passport: historical ordinary B-number representation

`sk.passport` · `Stdnum\SK\Passport`

**FORMAT_ONLY**; country coverage remains
**PARTIAL / HISTORICAL**. `sk.passport` / `Stdnum\SK\Passport` accepts precisely
`B[0-9]{7}`. This contract covers the ordinary B-number family in the Ministry's
2007 biometric-passport procurement specification. It does not claim complete
modern, 2024, historical or exceptional-document coverage. A rejected string may
be a legitimate passport outside this historical subset; use an explicitly
selected type when this limitation matters.

1. **SOURCED identity, B prefix and eight-character width.** The Ministry of
   Interior's purchase contract SE-9-97/OVO-2007, Annex 4 §1.4, PDF page 151
   (printed Annex page 27), explicitly labels **“(A) Cestovný pas (štandardný)”**
   and gives **“Bxxxxxxx”** in the numbering column. It separately assigns
   alien/refugee/stateless travel documents and diplomatic/service passports
   other representations. Both the source text and the actual rendered table
   were read; table columns were not guessed from flattened extraction.
   [Government contract register copy](https://www.zmluvy.gov.sk/data/att/105176_dokument.pdf),
   [issuing ministry copy](https://www.minv.sk/swift_data/source/mvsr/zmluvy_databaza/zmluvy/2007/SITB_ZM_SE-9-97_OVO-2007z2o.pdf).
   It is a dated procurement specification, not a current universal statute.
2. **CORROBORATED decimal-tail lexical interpretation.** The historical table
   uses seven `x` placeholders rather than spelling out every decimal position.
   The Ministry's [Travel documents with biometrics — model 2008 booklet](https://www.slovensko.sk/dokument.axd?id=f6b58341-75fe-4b83-9861-a3bd00fc2aeb&langid=8180a719-8685-46a4-a77e-9f3400afbb57),
   actual PDF page 7, depicts a fictional ordinary `Specimen / Biometria` with
   `XB0000000` in **“Číslo pasu”**. The extra `X` on that specimen is not
   silently removed or established as a real allocation prefix. Together with
   Microsoft's independent letter/seven-digit detector, it corroborates a
   decimal-tail envelope for the explicitly dated B family, without proving
   every possible allocation. The booklet names the number separately from
   personal number, and describes its printed/perforated repetitions on page 11.
3. **SOURCED generations; UNSOURCED continuity.** PRADO identifies ordinary
   models first issued [15 January 2008](https://www.consilium.europa.eu/prado/en/SVK-AO-03001/index.html),
   [26 November 2014](https://www.consilium.europa.eu/prado/en/SVK-AO-04001/index.html)
   and [17 September 2024](https://www.consilium.europa.eu/prado/en/SVK-AO-05001/index.html).
   These dates do not establish each model's number grammar. The inspected text
   gives no general letter/digit allocation; direct PRADO specimen acquisition
   was HTTP 403. The historical procurement B rule is not asserted to exhaust
   any later model. Current generation independently qualified: **NO**.
4. **Rejected candidate generalizations.** [Microsoft Purview](https://learn.microsoft.com/en-us/purview/sit-defn-slovakia-passport-number)
   names the passport detector and admits one letter+7 digits, two letters+6 digits
   and two letters+7 digits, case-insensitively. Each general envelope remains
   **UNSOURCED as a comprehensive issuing rule** here. In particular the
   Ministry 2008 specimen does not qualify all two-letter actual prefixes, and
   no citizen-passport evidence for the six-digit branch was obtained. The
   [Commission 2014 OCS analysis §2.24](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf)
   lists Slovakia as non-document identification and supplies no passport rule.
   The bounded investigation also inspected the Ministry's current lost-document
   landing page and current travel-document law; no personal lookup was submitted.
5. **Comparison only.** Actual digest-verified stdnum-js1.16.0
   `package/src/sk/passport.ts` SHA256
   `a0468b9182e53fe20f44cdc086bf1a9d8b6ebcdabad88a0bac7e788953bfbb0d`
   uses all three Microsoft families after Unicode/separator cleanup. This is
   broader than the PHP historical contract and is not authority to expand it.
   Archive SHA256:
   `46e3d9674de46058f19e260b0bb90ec7605857c4937d6a43fa1a1f88831c664c`.

Leading and all-zero tails are preserved: no serial allocation rule or checksum
is inferred. Acceptance costs up to 10^7 lexical strings without assignment or
allocation validation. Rejection costs every non-B number and every width beyond
eight, including unqualified later or specimen representations. This is a
declared historical scope, not an assertion that those numbers are malformed.
ASCII is exact; whitespace, lowercase, separators, Unicode substitution, MRZ
fillers and appended MRZ controls are refused. TD3 remains a separate type.

The independently qualified **LEXICAL_ONLY** Faker uses fixed B plus seven
decimal draws. It constructs the historical lexical subset only, does not claim
that any generated number is unassigned or suitable as official test data, and
ignores the clock. Independent Python vectors and seed anchors precede the native
validator; synthetic inputs are not measured external-oracle verdicts.

String conversion and JSON return canonical text. Select the masked format for display. No document class, status, authenticity, expiry,
assignment/nonassignment, uniqueness, ownership or travel eligibility can be
inferred. No holder corpus or submitted lookup was used. Missing personal
issued-population reality testing and complete modern/historical allocation
remain open risks; no zero-false-negative claim is made.

<a id="sk-psc-provenance"></a>

## Slovak poštové smerovacie číslo

`sk.psc` · `Stdnum\SK\Psc`

`sk.psc` represents Slovenská pošta’s PSČ. The UPU labels the field “Postcode”, specifies “a space between the 3rd and 4th digits” and illustrates 058 06 Poprad and 960 01 Zvolen. The Commission’s Slovak national profile identifies the five-digit postal field and states of the first position “Kann nur folgende Werte annehmen: 0, 8 und 9.” It gives 97504, 85000 and 08001. **SOURCED** for width, first digit and grouping. The operator’s sorting annex lists routes in each of these zones and prints 810 02 Bratislava 12. Accept five digits compactly or with the national 3+2 spacing, storing all five digits. [UPU Slovakia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/svkEn.pdf) · [EC postal code profiles, Slovakia](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3) · [Slovenská pošta, technical sorting instructions, annexes](https://www.posta.sk/files/68492d1985877009ff408a51/technicke-parametre-pre-oznacovanie-zasielok-a-zvazkov.pdf)

**Territory and generation.** The Slovak profile has its own first-digit evidence. The Czech profile specifies 1–7. The shared historical Czechoslovak grouping cannot establish present national allocation. Internal sorting labels and the delivery-office name remain separate fields. The Faker uses the leading-zero zone and pads one draw from 0–9999 to four suffix digits. The accepted envelope includes unallocated codes, and generation does not establish a delivery office. [Czech PSČ](cz.md#cz-psc-provenance)

<a id="sk-vat-authority-syntax-no-checkdigit"></a>

## Slovak VAT syntax and control scope

The e-kasa exchange field permits eight through ten body digits (`SK[0-9]{8,10}`). The validator follows the domestic VAT declaration schema and requires exactly ten ASCII digits after normalization. A non-digit gives `InvalidFormat`. Any other nonempty numeric width within the input bound gives `InvalidLength`.

There is no competent VAT-specific check-digit equation for the complete domain. The type therefore accepts structurally valid bodies without a mod-11 test. The additional accepted values are **UNSOURCED** (`sk-vat-no-checkdigit`). Detection reports no checksum corroboration. [Slovak VAT evidence and limits](#sk-vat-provenance)

[source-1]: https://www.slov-lex.sk/static/SK/ZZ/1995/301/20240715.html
[source-2]: https://static.slov-lex.sk/static/SK/ZZ/1995/301/20240715.print.html
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovak-republic-tin.pdf
[source-4]: https://www.slov-lex.sk/static/SK/ZZ/2003/461/20260701.html
[source-5]: https://www.slov-lex.sk/static/SK/ZZ/2004/222/20260101.html
