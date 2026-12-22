# Hungary

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Adóazonosító jel (adóazonosító)](#hu-adoazonosito-provenance)
- [Hungarian VAT (ANUM)](#hu-vat-provenance)
- [Hungarian irányítószám](#hu-iranyitoszam-provenance)
- [Hungarian passport numbers: qualified ordinary and temporary representations](#hu-passport-provenance)

<a id="hu-adoazonosito-provenance"></a>

## Adóazonosító jel (adóazonosító)

`hu.adoazonosito` · `Stdnum\HU\Adoazonosito`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

10 digits,initial 8,5-digit elapsed day count, 3 serial digits,weighted modulo 11 control and current future-date policy.

**Generation.** Initial 8; day count 00000..99999 from 1867-01-01 through 2140-10-15; serial 000..999, decimal control.

**Encoded date.** `encodedBirthDate(): DateTimeImmutable` reads digits 2–6 as
elapsed calendar days. It returns midnight UTC for day zero (1867-01-01)
through day 99999 (2140-10-15), subject to the parser's reference day.
[Act XX of 1996, Annex 1, points 1 and 2(b)–(c)][source-1] identifies the
ten-digit field (“Az adóazonosító jel tízjegyű szám.”) and specifies
“a 2–6. számjegyek a személy születési időpontja és az 1867. január 1. között eltelt napok száma”.
The remaining serial distinguishes same-day births. It supplies no sex or
regional information. No individual issuance check underpins this reading.

### Validation rules

- Strip whitespace and '-' only (regex [\s\-]+); no upper-casing and no other separator. **No separate grade**.
- Digits only, else InvalidFormat. **Sourced**.
- Exactly ten digits, else InvalidLength. **Sourced**.
- The first digit must be 8 (the natural-person marker), else InvalidComponent. **Sourced**.
- Check digit: the sum of i·dᵢ for i = 1..9 over the first nine digits, taken mod 11, must equal the tenth digit, else InvalidChecksum. **Sourced**.
- A mod-11 remainder of 10 is unassignable (such a serial is never issued) and is rejected as InvalidChecksum. **Sourced**.
- Digits 2-6 are the number of days elapsed since 1867-01-01 (day 0), decoded by adding the count to that epoch; every value is a real calendar date, so there is no impossible-date rejection. **Sourced**.
- A decoded birth date later than the reference date (now: injectable, default the current UTC date; calendar dates compared) is InvalidDate. **Library policy**.
- Digits 7-9 (the serial for people born on the same day) are unconstrained: serial 000 is not rejected. **No separate grade**.

**Rule sources**

- [1996. évi XX. törvény, 1. számú melléklet, 2. pont][source-1] — consolidated text in force from 2026-10-01. «Its **1. számú melléklet** ("Az adózó polgár adóazonosító jelének képzési szabályai") states verbatim the leading-`8` marker (*"az 1. számjegy konstans 8-as szám, mely az adóalany magánszemély voltára utal"*)…»
- [1996. évi XX. törvény, 1. számú melléklet, 1. pont][source-1] — consolidated text in force from 2026-10-01.
- [1996. évi XX. törvény, 1. számú melléklet, 3. pont][source-1] — consolidated text in force from 2026-10-01.
- [1996. évi XX. törvény, 1. számú melléklet (its wording on the serial, per hu.adoazonosito)][source-1] — consolidated text in force from 2026-10-01.

### Issuance and scope

**Identifier `HU.ADOAZONOSITO` — adóazonosító jel.**

- **Issuing authority:** Nemzeti Adó- és Vámhivatal (NAV — National Tax and Customs Administration)
- **English name:** tax identification code of natural persons
- **Structure as published:** 10 digits: digit 1 is always 8 and indicates the holder is an individual; digits 2-6 are the number of days between 01/01/1867 and the date of birth; digits 7-9 a random discriminator; digit 10 a check digit (syntax published in Act XX of 1996)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`HU-EUTIN`). «Hungary issues TINs to both natural and non-natural persons. This country sheet contains details on TINs issued to natural persons (“adóazonosító jel”).».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`HU-NAV-ADOAZ`). «A magánszemélyeket a Nemzeti Adó- és Vámhivatal (NAV) az adóazonosító jelükön tartja nyilván. Adóazonosító jelre szükség van, ha valaki jövedelemadó-köteles bevételt szerez vagy bármilyen költségvetési támogatást vesz igénybe.».
- **Vat** — distinct identifier, not declared (`HU-NAV-F27`).
- **Company** — distinct identifier, not declared (`HU-OECD`).
- **Social security** — distinct identifier, outside the registry vocabulary (`HU-NEAK`).

### Sources

- [Hungary - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `HU-OECD`. «The TIN for individuals in Hungarian is called: “adóazonosító jel”. … The TIN for entities in Hungarian is called: “adószám”.»

- [TIN Country Sheet: Hungary (HU) — file TIN_-_country_sheet_HU_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `HU-EUTIN`. «Hungary issues TINs to both natural and non-natural persons. This country sheet contains details on TINs issued to natural persons (“adóazonosító jel”).»

- [Adóazonosító jel és adókártya igénylése (page dated 2025.06.12.)](https://nav.gov.hu/Elethelyzetek-adozasa/kezdetek/Adoazonosito-jel-es-adokartya). Nemzeti Adó- és Vámhivatal (NAV). Current, accessed 2026-07-23. `HU-NAV-ADOAZ`. «A magánszemélyeket a Nemzeti Adó- és Vámhivatal (NAV) az adóazonosító jelükön tartja nyilván. Adóazonosító jelre szükség van, ha valaki jövedelemadó-köteles bevételt szerez vagy bármilyen költségvetési támogatást vesz igénybe.»

- [Információs füzet 01 — Bejelentkezés a NAV-hoz: adószám és adóazonosító jel kiváltása](https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2022%2F01.-informacios-fuzet---bejelentkezes-a-nav-hoz-adoszam-es-adoazonosito-jel-kivaltasa). Nemzeti Adó- és Vámhivatal (NAV). Current, accessed 2026-07-23. `HU-NAV-F01`. «A bejelentkezett, gazdasági tevékenységet folytató adózóknak a NAV adószámot, a gazdasági tevékenységet nem folytató természetes személyeknek pedig az adóazonosító jelet állapít meg.»

- [Információs füzet 27 — Tájékoztató a közösségi adószámról (Közzétéve: 2025. 01. 31.)][source-3]. Nemzeti Adó- és Vámhivatal (NAV). Current, accessed 2026-07-23. `HU-NAV-F27`. Section II, p. 12, describes the EU VAT number.

- [TAJ kártya igénylés, kiadás][source-4]. Nemzeti Egészségbiztosítási Alapkezelő (NEAK). Current, accessed 2026-07-23. `HU-NEAK`. «Az egészségbiztosítási ellátások igénybevétele során egy sajátos azonosító számot, az ún. társadalombiztosítási azonosító jelet (közismertebb nevén TAJ) alkalmazzuk. A TAJ az egészségügyi, szociális, …»

- **social-security identification code (TAJ number)** (`hu-taj`, related type `Stdnum\HU\Adoazonosito`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [1996. évi XX. törvény, 6. § (2) and 2. számú melléklet](https://net.jogtar.hu/jogszabaly?docid=99600020.tv) — Országgyűlés (net.jogtar.hu consolidated text, unofficial; njt.hu was unreachable), in force, time state 2026.X.1.. The identification code of the health, social-security and pension registers — one of the three codes of the act whose first, the adóazonosító jel, `HU\Adoazonosito` models. 1996. évi XX. törvény 6. § (2) (net.jogtar.hu consolidation, unofficial; the act is in force): «Az egészségügyi, a szociális és a társadalombiztosítási és a magánnyugdíj rendszerrel kapcsolatos nyilvántartások azonosító kódja a Társadalombiztosítási Azonosító Jel (a továbbiakban: TAJ szám), melynek képzési szabályait a törvény 2. számú melléklete tartalmazza.» Annex 2: «A TAJ szám egy kilenc számjegyből álló szám, amelyben az első nyolc számjegy egy folyamatosan kiadott egyszerű sorszám, amely mindig az előző, utoljára kiadott sorszámból egy hozzáadásával keletkezik. A kilencedik számjegy ellenőrző ún. CDV kód, melynek képzési algoritmusa az alábbi:» «A TAJ szám első nyolc számjegyéből a páratlan helyen állókat hárommal, a páros helyen állókat héttel szorozzuk, és a szorzatokat összeadjuk. Az összeget tízzel elosztva a maradékot tekintjük a kilencedik, azaz CDV kódnak.» `HU\Adoazonosito` (ten digits) refused a TAJ number as `InvalidLength`, indistinguishable from a typo. The matcher normalises as that type does (whitespace and `-`) and claims nine digits whose ninth is that CDV. It cannot claim a valid adóazonosító jel, by construction: nine digits against ten, and the type consults it only at its length rejection. RESIDUAL: (a) the CDV lets 1 in 10 nine-digit strings through, so an adóazonosító jel that lost its last digit and whose ninth digit happens to be the CDV is labelled this class — the reason widens, never validity; (b) no public existence service is available for this personal identifier and no official specimen.
- **personal identification code of the population register** (`hu-szemelyi-azonosito`, related type `Stdnum\HU\Adoazonosito`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [1996. évi XX. törvény, 6. § (3) and 3. számú melléklet](https://net.jogtar.hu/jogszabaly?docid=99600020.tv) — Országgyűlés (net.jogtar.hu consolidated text, unofficial; njt.hu was unreachable), in force, time state 2026.X.1.. The identification code of the personal-data and address register — the third code of the same act, distinct from the adóazonosító jel and the TAJ number. 1996. évi XX. törvény 6. § (3): «A személyiadat- és lakcímnyilvántartás azonosító kódja a személyi azonosító, melynek képzési szabályait a törvény 3. számú melléklete tartalmazza.» Annex 3, part I, for those born before 1 January 1997: «1. A személyi azonosító tizenegy jegyű szám.» The first digit gives sex, century and nationality (1–4 Hungarian, 5–8 not; 1, 2, 5, 6 born after 1 January 1900); «b) a 2–7. számjegyek a polgár születési évének utolsó két számjegyét, a születés hónapját és napját tartalmazzák;» «c) a 8–10. számjegyek az azonos napon születettek születési sorszáma;» and «3. A személyi azonosító 11. számjegyét úgy kell képezni, hogy a 2. a)–c) pontok szerint képzett tíz számjegy mindegyikét szorozni kell azzal a sorszámmal, ahányadik helyet foglalja el a személyi azonosítón belül.» «Az így kapott szorzatokat össze kell adni és az összeget tizeneggyel osztani. Az osztás maradéka a 11. számjeggyel lesz egyenlő. A 2. c) pont szerinti születési sorszám nem osztható ki, ha tizeneggyel való osztás maradéka egyenlő tízzel.» Part II, for those born after 31 December 1996, has first digit 1 or 2 for 1997–1999 and 3 or 4 after, and reverses the weights: «3. A személyi azonosító 11. számjegyét úgy kell képezni, hogy a 2. a)–c) pontok szerint képzett számjegy mindegyikét meg kell szorozni egy számmal, mégpedig a 10. helyen állót eggyel, a 9. helyen állót kettővel és így tovább. A szorzatokat össze kell adni, és az összeget tizeneggyel elosztani. A 2. c) pont szerinti születési sorszám nem osztható ki, ha a tizeneggyel való osztás maradéka egyenlő tízzel.» `HU\Adoazonosito` (ten digits) refused it as `InvalidLength`. The matcher normalises as that type does (whitespace and `-`) and claims eleven digits that satisfy part I (first digit 1–8, a real date in the 1800s or in 1900–1996, ascending weights) or part II (first digit 1–4, a real date in 1997–1999 or the 2000s, descending weights), with the remainder as the eleventh digit. It cannot claim a valid adóazonosító jel, by construction: eleven digits against ten, consulted only at the length rejection. RESIDUAL: (a) part II does not repeat part I's sentence that the remainder is the eleventh digit; it is read so from its frame (it says how the eleventh digit is formed) and from its remainder-10 exclusion; (b) the date field is checked as a calendar date, which the annex implies (it holds the birth year, month and day) but does not state, and the matcher has no reference date, so a future date is claimed; (c) for first digit 3 or 4 both readings, part I in the 1800s and part II in the 2000s, are tried; (d) at `HU\Vat`, about 1 in 10 of these codes begin with eight digits that pass the törzsszám check and are labelled `hu-adoszam-full` there; (e) no public existence service is available for this personal identifier.

<a id="hu-vat-provenance"></a>

## Hungarian VAT (ANUM)

`hu.vat` · `Stdnum\HU\Vat`

A Hungarian EU VAT number consists of `HU` followed by the eight-digit core of the tax number or group identification number. The national parser accepts the core with or without `HU` and stores the eight digits. It rejects the eleven-digit domestic tax number.

**Generation.** Seven decimal body digits plus community VAT-core control.

### Validation rules

- Strip separators (whitespace, `-`, `.`, `/`, `,`, `:`) and upper-case the input via the shared VatSeparators::strip(). **Library policy**.
- An optional leading 'HU' country prefix is stripped once (constructor path). **Sourced**.
- fromNationalNumber() (the EU\Vat dispatch entry) strips no prefix: a value still leading with 'HU' after separator stripping is a doubled prefix and is rejected as InvalidFormat. **Library policy**.
- After normalisation and prefix strip the value must consist of digits only, else InvalidFormat. **Sourced**.
- A value that is not 8 digits long but is exactly 11 digits whose first 8 form a checksum-valid törzsszám (the full domestic adószám xxxxxxxx-y-zz) is rejected as UnsupportedIdentifierClass instead of InvalidLength (declared class hu-adoszam-full). **Library policy**.
- Otherwise exactly eight digits, else InvalidLength. **Sourced**.
- Weighted mod-10 check: the sum of wᵢ·dᵢ over all eight digits with weights 9,7,3,1,9,7,3, 1 must be ≡ 0 (mod 10), the eighth digit being the check digit, else InvalidChecksum. **Sourced**.
- A leading zero is allowed. Even `00000000` passes the offline check. A VIES query for cross-border VAT registration is separate and optional. **Sourced**.

**Rule sources**

- [NAV, Információs füzet 27, section II, p. 12][source-3] (31 January 2025, retrieved 23 July 2026) describes the EU form. “A Magyarországon kiadott közösségi adószámok az országot azonosító "HU" kódból, valamint az adószám, illetve csoportazonosító szám 8 jegyű törzsszámából épülnek fel”.
- [Hungary’s TIN information sheet, section II, p. 1][source-2] gives the domestic format `xxxxxxxx-y-zz` for entities and certain individuals. The first eight digits identify the taxpayer.
- [NAV, Ajánlás számlázó programok fejlesztői számára, v1.0, footnote 5](https://nav.gov.hu/pfile/file?path=/ado/afa/Szamlazo_Fejlesztoi_Ajanlas_v1.0) — Nemzeti Adó- és Vámhivatal (NAV), v1.0, 2021-03-01.
- NAV Online-Invoice issue 519 (github nav-gov-hu/Online-Invoice) — Nemzeti Adó- és Vámhivatal (NAV).

### Issuance and scope

**Identifier `HU.KOZOSSEGI-ADOSZAM` — közösségi adószám.**

- **Issuing authority:** Nemzeti Adó- és Vámhivatal (NAV)
- **English name:** Community (EU) tax number / VAT identification number
- **Structure as published:** The EU form combines `HU` with the eight-digit törzsszám of the adószám or group identification number. The national parser accepts the eight-digit core, with an optional `HU` prefix. It rejects the longer domestic tax number. NAV’s `HU12345678` illustrates the format only. It fails the checksum.

**Uses in the registry**

- **Tax** — issued for this purpose, `Kind::Tax` declared (`HU-ART`). «2. adóazonosító szám: az adószám, a csoportazonosító szám, a közösségi adószám, a természetes személy adóazonosító jele,».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`HU-NAV-F27`). «A Magyarországon kiadott közösségi adószámok az országot azonosító "HU" kódból, valamint az adószám, illetve csoportazonosító szám 8 jegyű törzsszámából épülnek fel, a következőképpen: HU12345678. …».
- **Company** — issued for this purpose, `Kind::Company` declared (`HU-NAV-F27`). «Közösségi adószámot annak a közösségi adószámmal még nem rendelkező • áfafizetésre kötelezett adóalanynak, és • egyes speciális esetekben az áfafizetésre kötelezett, nem adóalany jogi személynek kell igényelnie, …».
- **Social security** — distinct identifier, outside the registry vocabulary (`HU-NEAK`).

### Sources

- [Információs füzet 27 — Tájékoztató a közösségi adószámról (Közzétéve: 2025. 01. 31.)][source-3]. Nemzeti Adó- és Vámhivatal (NAV). Current, accessed 2026-07-23. `HU-NAV-F27`. Section II, p. 12, describes the EU VAT number.

- [2017. évi CL. törvény az adózás rendjéről, 7. § 2. and 29. § (state in force from 2026-10-01)](https://njt.jog.gov.hu/jogszabaly/2017-150-00-00). Országgyűlés — Nemzeti Jogszabálytár (njt.jog.gov.hu). In force, accessed 2026-11-02. `HU-ART`. «2. adóazonosító szám: az adószám, a csoportazonosító szám, a közösségi adószám, a természetes személy adóazonosító jele,»

- [Hungary - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `HU-OECD`. «The TIN for individuals in Hungarian is called: “adóazonosító jel”. … The TIN for entities in Hungarian is called: “adószám”.»

- [TIN Country Sheet: Hungary (HU) — file TIN_-_country_sheet_HU_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `HU-EUTIN`. «Hungary issues TINs to both natural and non-natural persons. This country sheet contains details on TINs issued to natural persons (“adóazonosító jel”).»

- [TAJ kártya igénylés, kiadás][source-4]. Nemzeti Egészségbiztosítási Alapkezelő (NEAK). Current, accessed 2026-07-23. `HU-NEAK`. «Az egészségbiztosítási ellátások igénybevétele során egy sajátos azonosító számot, az ún. társadalombiztosítási azonosító jelet (közismertebb nevén TAJ) alkalmazzuk. A TAJ az egészségügyi, szociális, …»

### Related identifiers

- **`HU.ADOSZAM` — adószám** (Nemzeti Adó- és Vámhivatal (NAV); for companies recorded in the register of companies). The authority issues it for: person, tax, company. ⚠ The quote behind company does not name the identifier. Sources: [OECD (jurisdiction-supplied)][source-2], [Nemzeti Adó- és Vámhivatal (NAV)](https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2022%2F01.-informacios-fuzet---bejelentkezes-a-nav-hoz-adoszam-es-adoazonosito-jel-kivaltasa), [Nemzeti Adó- és Vámhivatal (NAV)][source-3], [Nemzeti Egészségbiztosítási Alapkezelő (NEAK)][source-4].

- **Full eleven-digit adószám** (`hu-adoszam-full`). The layout is an eight-digit core (törzsszám), a VAT-area digit (áfakód) and two county digits (megyekód). For eleven digits, `hu.vat` reports `unsupported_identifier_class` when the core passes its checksum and `invalid_length` otherwise. It checks no allocation for the final three digits.
- **Overlap with the személyi azonosító** (recorded 2026-10-26): the population
  register's eleven-digit code (`hu-szemelyi-azonosito`, hu.adoazonosito) has the full adószám's
  width, so `HU\Vat` labels a személyi azonosító `hu-adoszam-full` whenever its first eight
  digits pass the törzsszám check — about one in ten, as for any check digit over eight
  digits — and a few full adószám values are well-formed személyi azonosító values too.
  Nothing published decides the class of a value of both shapes; `HU\Vat`, a tax-number
  type, keeps the adószám label, `HU\Adoazonosito` gives the same value the személyi
  azonosító label, and validity is unaffected. Narrowing the adószám's `y`/`zz` digits
  would need the NAV enumerations the row's residual names.

Hungary’s Act CL of 2017, §7(2), expressly includes the community tax number among tax identification numbers. The official text and the March 2026 version share the quoted wording. [Nemzeti Jogszabálytár](https://njt.hu/jogszabaly/2017-150-00-00)

<a id="hu-iranyitoszam-provenance"></a>

## Hungarian irányítószám

`hu.iranyitoszam` · `Stdnum\HU\Iranyitoszam`

`hu.iranyitoszam` represents Magyar Posta’s four-digit postcode, introduced on 1 January 1973. The operator describes “nine postal districts numbered in a clockwise direction” and states “the first digit represents one of these districts”. Its addressing guidance explicitly starts the sequence at 1 for Budapest and 2 for the surrounding area. The UPU names the “Postcode”, specifies “4 digits at the bottom of address field” and illustrates 1037, 2380 and the operator’s 1540. **SOURCED** for four contiguous decimal digits with a first digit from 1 to 9. Canonical and printed fields coincide. [Magyar Posta, postal history VI](https://eshop.posta.hu/storefront/content/files/24_2023_EN_Postcode50.pdf) · [Magyar Posta, addressing guidance §2](https://newsletter.posta.hu/blog/7_tanacs_a_leveled_celban) · [UPU Hungary](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/hunEn.pdf)

**Generation and limits.** One integer draw from 1000–9999 constructs the field. Magyar Posta assigns codes to offices, including special box customers and temporary campaigns. Several municipalities may share an office. The parser and generator do not establish a locality, customer, allocation date or delivery status.

<a id="hu-passport-provenance"></a>

## Hungarian passport numbers: qualified ordinary and temporary representations

`hu.passport` · `Stdnum\HU\Passport`

`hu.passport` / `Stdnum\HU\Passport` accepts two uppercase ASCII Latin letters
followed by six or seven ASCII decimal digits. Its independently qualified Faker
is LEXICAL_ONLY and uses a fixed `AA` prefix plus seven decimal draws.
Historical and current class/allocation completeness remains PARTIAL.

Preserve both widths, every prefix admitted by this lexical contract and every
leading zero. Do not remove separators, pad, trim, case-fold, transliterate or
interpret a series as a document class. The six-digit body must not be removed
merely because a recent ordinary passport has a seven-digit body. Conversely,
the six-digit representation is not asserted to be the current ordinary form.

A successful parse establishes only this supported lexical representation. It
establishes no issuance, assignment, uniqueness, status, authenticity, nationality,
holder identity or travel eligibility. No national checksum is enforced; ICAO
MRZ controls belong to the separate unchanged TD3 parser. There are no document
class, checksum, birth-date, expiry, nationality or issuing-office getters.

1. **Identifier identity and document facets — SOURCED.**
   [PRADO HUN-AO-03001](https://www.consilium.europa.eu/prado/en/HUN-AO-03001/index.html)
   identifies `ÚTLEVÉL`, “A - Passport”, “O - ordinary document”, first issued
   1 March 2012, and a travel document issued to Hungarian nationals. Hungarian
   document experts supply that record. It independently establishes the ordinary
   passport subject and Document/Person facets, rather than a personal number or
   identity-card field. The retrieved text does not establish its full serial
   grammar. The attempted local PRADO retrieval returned 403; no unavailable
   specimen number is invented or copied from another source.

2. **Two Latin letters plus six/seven digits — CORROBORATED.** The European
   Commission's [OCS ID validation rules detailed analysis, release 1.5,
   22 July 2014](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf),
   section 2.13, PDF page 14, explicitly names “Passport: útlevél” and lists
   `LLNNNNNN` (8 characters) and `LLNNNNNNN` (9 characters). Section 2's key
   identifies L as Latin alphabetic and N as 0–9. This is a historical EU
   citizen-initiative validation analysis, not Hungarian passport issuing law.
   Its input detector is case-insensitive and globally ignores selected
   punctuation/whitespace. Those detector conveniences do not authorize cleanup
   or lowercase in this library's exact printed-text contract.

3. **Ordinary/temporary applicability — CORROBORATED, separately witnessed.**
   The Hungarian government healthcare technical publication
   [eDOC VEN EESZT questions and answers, version 5.0,22 May 2023](https://e-egeszsegugy.gov.hu/documents/26398/1258144/eDOC_VEN_GY.I.K._ESZFK_230522_NL.pdf/76d74562-a11f-d3a4-1be3-1257a6873021),
   section 3.20, PDF page 18 of 19, states “A magyar normál útlevél: 2betű és 7 szám”
   and “Az ideiglenes: 2 betű és 6szám”. These describe the Hungarian ordinary
   and temporary passport respectively. The surrounding passage concerns
   passport-based identification in Hungarian document registries; the width
   statements are not about the driver's-licence number. This is a government
   technical witness, not a passport issuing specification. The 19-page PDF was
   actually extracted; its title page confirms version/date. Initial verified
   TLS acquisition failed locally; an anonymous encrypted acquisition with
   certificate verification disabled obtained 842,581 bytes, whose quoted content
   also matches the separately indexed government text. That acquisition limit
   is retained rather than claiming a verified transport chain.
   The 2023 class statement does not prove that every older six-digit passport
   was temporary, that every current ordinary series is covered, or that class
   can be extracted from arbitrary matching text.

4. **Independent detector witness — CORROBORATED.**
   [Microsoft Purview, Hungary passport number](https://learn.microsoft.com/hu-hu/purview/sit-defn-hungary-passport-number)
   explicitly describes two letters followed by six or seven digits without
   spaces/delimiters. Microsoft owns a DLP detector, not Hungarian numbering.
   WITNESSES (Authority and scope — agreement, not independence): the EC 2014 analysis,
   the separately published Hungarian government 2023 technical document and
   Microsoft's detector are distinct publications with unestablished common
   ancestry; no three-independent-lineage claim is made. No stdnum-js/python
   implementation agreement is promoted to a further issuing authority.

5. **Per-constant grades and canonical policy.** The two-letter prefix, the
   six/seven decimal body lengths and decimal body positions are CORROBORATED
   by the named publications. Uppercase `A`–`Z` printed input is CORROBORATED
   lexical scope, not an issuer-published exhaustive allocation alphabet.
   The broad ASCII guard,128 byte bound and diagnostic precedence are library
   policies: TooLarge first; empty/non-ASCII-alphanumeric text InvalidFormat;
   nonempty ASCII-alphanumeric text outside total widths 8/9 InvalidLength;
   remaining wrong positional shapes InvalidFormat. Canonicalization is identity.
   No national checksum is added on the strength of a detector's “No” label.

6. **Allocation and comprehensive coverage — UNSOURCED residual
   `hu-passport-allocation-history`.** `[A-Z]{2}[0-9]{6,7}` admits 7,436,000,000 lexical
   strings, including all-zero bodies and potentially unallocated prefixes.
   The sources do not publish a complete current series table, reserved/testing
   range or arbitrary-prefix issuance rule. No letter exclusion, first-digit
   condition or zero prohibition is invented. Matching unknown classes can
   overlap; other shapes remain outside this bounded contract. A complete
   current/historical ordinary, temporary, diplomatic/service or emergency
   allocation contract still requires competent evidence. This acceptance and
   rejection exposure is recorded in Registry\Provenance; no claim that the
   authority publishes no such rule follows from this bounded search.

7. **Independent source-first vectors and Faker.**
   `tests/HU/Passport/build-expectations.py` was authored before the PHP
   validator and imports no validator or PHP/JS Faker. Its 387 cases
   (230 positive/157 negative) are synthetic constructions of the documented
   layouts, including both widths, every accepted letter at each prefix
   position, decimals in every body position, significant zeroes, wrong widths,
   identity-card-like ordering, delimiter/case/Unicode boundaries and oversize.
   They are not real-person records or values derived by calling the validator.
   Thirty-two signed/boundary seed anchors independently compute the portable
   RNG's seven draws. The Faker chooses the lexical subset `AA` plus seven
   decimals, corresponding to the separately corroborated ordinary width.
   `AA` is a synthetic subset choice, not a claimed allocated/fictional series.
   The fixed-prefix domain has 10^7 lexical values; generated strings can
   coincide with issued passports. No nonassignment, reservation, uniqueness,
   real document or complete issuer-generation promise is made. Existing seed,
   global-MT/null-seed and ignored-clock conventions are retained.

8. **Personal reality and sensitive handling.** No issued-person existence
   oracle, live passport query, real-holder corpus or generated authority
   submission was used. Missing issued-population evidence remains an open
   issued-example risk, and none of these documents proves absence of false negatives.

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

[source-1]: https://njt.jog.gov.hu/jogszabaly/1996-20-00-00
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/hungary-tin.pdf
[source-3]: https://nav.gov.hu/pfile/file?path=%2Fugyfeliranytu%2Fnezzen-utana%2Finf_fuz%2F2025%2F27.-Tajekoztato-a-kozossegi-adoszamrol-2025.-01.-31
[source-4]: https://www.neak.gov.hu/felso_menu/lakossagnak/ellatas_magyarorszagon/jogosultsag_az_ellatasra/ellatasra_jogosultsag_igazolasa/taj_kartya
