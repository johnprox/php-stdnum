# Austria

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Austrian VAT (UID)](#at-vat-provenance)
- [Austrian social insurance number (Versicherungsnummer)](#at-vnr-provenance)
- [Austrian Firmenbuchnummer](#at-businessid-provenance)
- [Austrian passport numbers: historical families and the 2023 model](#at-passport-provenance)
- [Austrian Postleitzahl](#at-postleitzahl-provenance)
- [Austrian Steuernummer](#at-tin-provenance)

<a id="at-vat-provenance"></a>

## Austrian VAT (UID)

`at.vat` · `Stdnum\AT\Vat`

U followed by 8 ASCII digits, including the existing Austrian control.

**Generation.** U + seven decimal body digits + Austrian offset-Luhn control.

### Validation rules

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `AT` country code is removed before validation. **No separate grade**.
- Alphabet: only the letter `U` and the digits 0-9; an empty value or any other character is InvalidFormat. **Sourced**.
- Length: exactly 9 characters (`U` + 8 digits) after normalisation. **Sourced**.
- Structure: the first character is the literal `U` and the remaining eight are digits. **Sourced**.
- Check digit: the 9th character equals (6 − Luhn residue of the seven identifier digits after `U`) mod 10; the `U` is not part of the checksum input. **Sourced**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `AT` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.

**Rule sources.** The Austrian Federal Ministry of Finance gives the UID structure and arithmetic, with worked example `U10223006`. [BMF, UID construction rules, November 2020, p. 1](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

### Issuance and scope

**Identifier `AT.UID` — Umsatzsteuer-Identifikationsnummer.**

- **Issuing authority:** Finanzamt Oesterreich / Bundesministerium fuer Finanzen (BMF)
- **English name:** VAT identification number
- **Structure as published:** ATU + 8 characters (national VAT identification number)

**Uses in the registry**

- **Person** — distinct identifier, not declared (`AT-USP-UID`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`AT-USP-UID`). «Die UID-Nummer ist eine individuelle Identifikationsnummer fuer Unternehmen, die zur Umsatzsteuer registriert sind.».
- **Company** — issued for this purpose, `Kind::Company` declared (`AT-USP-UID`).
- **Social security** — distinct identifier, outside the registry vocabulary (`AT-ASVG-30c`).

### Sources

- [Umsatzsteuer-Identifikationsnummer (Letzte Aktualisierung: 1. Januar 2026)][source-1]. Unternehmensserviceportal (USP), content owner Bundesministerium fuer Finanzen. Current, accessed 2026-07-23. `AT-USP-UID`. «Die UID-Nummer ist eine individuelle Identifikationsnummer fuer Unternehmen, die zur Umsatzsteuer registriert sind.»

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf). European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [Allgemeines Sozialversicherungsgesetz (ASVG) § 30c, Bundesrecht konsolidiert, tagesaktuelle Fassung; Inkrafttretensdatum 03.01.2020, kein Ausserkrafttretensdatum][source-2]. Bundeskanzleramt Oesterreich - Rechtsinformationssystem des Bundes (RIS). Current, accessed 2026-07-23. `AT-ASVG-30c`. «Zur Wahrnehmung traegeruebergreifender Verwaltungsaufgaben gehoeren: 1. die Vergabe von einheitlichen Versicherungsnummern und deren Verknuepfung mit dem entsprechenden bereichsspezifischen Personenkennzeichen (§ 9 des E-Government-Gesetzes, BGBl. …»

- [Jurisdiction's name: AUSTRIA - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Austria). Current, accessed 2026-07-23. `OECD-AT`.

### Related identifiers

- **`AT.STEUERNUMMER` — Steuernummer / Abgabenkontonummer** (Finanzamt Oesterreich / Bundesministerium fuer Finanzen (BMF)). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Austria)][source-3], [European Commission, DG TAXUD - European TIN Portal](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en), [Unternehmensserviceportal (USP), content owner Bundesministerium fuer Finanzen](https://www.usp.gv.at/themen/steuern-finanzen/steuerliche-rechte-und-pflichten/organisatorische-massnahmen.html), [Unternehmensserviceportal (USP), content owner Bundesministerium fuer Finanzen][source-1], [Bundeskanzleramt Oesterreich - Rechtsinformationssystem des Bundes (RIS)][source-2].

- **Steuernummer (tax number)** (`at-steuernummer`, related type `Stdnum\AT\Vat`). Select `at.tin` for the nine-digit Finanzamts-/Steuernummer. It accepts compact and both BMF 2–3–4 layouts and checks the final double-and-sum modulo-ten digit. Historical office allocation remains unqualified. The Austrian UID uses its own validator. [Standalone qualification](at.md#at-tin-provenance)

Further source material: [*Information über die Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern (UID)*, November 2020, p. 1](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

<a id="at-vnr-provenance"></a>

## Austrian social insurance number (Versicherungsnummer)

`at.vnr` · `Stdnum\AT\Vnr`

**Encoded fields.** `dateCode(): string` returns positions 5–10 unchanged. The [Dachverband](https://www.sozialversicherung.gv.at/cdscontent/?contentid=10007.820902) states “Die Versicherungsnummer hat immer zehn Ziffern” and “üblicherweise das Geburtsdatum (aber nicht immer, siehe auch dazu weiter unten)”. These can be DDMMYY, artificial months or placeholders. Do not calculate age from them. The same source identifies the “Laufnummer” at positions 1–3 and a “Prüfziffer” at position 4. Read them with `sequenceNumber(): string` and `checkDigit(): string` respectively.

10 digits, serial 100..999, control in position 4; remaining DDMMYY field is not calendar-restricted by the parser.

**Generation.** Serial 100..999, control at position 4, DDMMYY projected from complete date 1800..2099.

### Validation rules

- Whitespace (the conventional `SSSK DDMMYY` grouping) is stripped; no other separator is accepted. **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 10 digits (`SSS K DDMMYY`). **Sourced**.
- Serial (positions 1-3) is 100-999: a leading 0 is InvalidComponent. **Sourced**.
- Check digit in position 4: Σ wᵢ·dᵢ over all ten digits with weights 3,7,9,0,5,8,4,2,1,6, mod 11, must equal digit 4; a remainder of 10 (never issued) always fails. **Sourced**.
- Positions 5-10 (`DDMMYY`) are deliberately NOT validated as a date — no calendar check and no future birth date policy (artificial months 13/14/15 and placeholder days are legitimately issued). **Sourced**.

**Rule sources**

- Dachverband (source of record; at.vnr grade table), corroborated by python-stdnum at/vnr — Dachverband der österreichischen Sozialversicherungsträger. «a 3-digit serial (`100`–`999`, first digit never `0`)»
- Dachverband administrative/technical spec, independently re-derived on the sources' fictional examples — Dachverband der österreichischen Sozialversicherungsträger. «**Checksum (SOURCED + re-derived).** `Σ wᵢ·dᵢ mod 11` over all ten digits with weights **`3,7,9,0,5,8,4,2,1,6`**; the `0` sits on the check position.»
- Dachverband (verbatim "üblicherweise … aber nicht immer"); SAP KBA 2669102 — Dachverband der österreichischen Sozialversicherungsträger. «The issuing authority states positions 5–10 are only *"üblicherweise"* the birth date and **deliberately assigns artificial values** — months **13/14/15**, placeholder days…»

### Issuance and scope

**Identifier `AT.SVNR` — Versicherungsnummer.**

- **Issuing authority:** Dachverband der Sozialversicherungstraeger (traegeruebergreifende Verwaltungsaufgabe under § 30c ASVG)
- **English name:** Austrian social insurance number
- **Structure as published:** 10 digits: 3-digit serial + check digit + 6-digit date of birth (DDMMYY)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`AT-ASVG-30c`). «die Vergabe von einheitlichen Versicherungsnummern und deren Verknuepfung mit dem entsprechenden bereichsspezifischen Personenkennzeichen (§ 9 des E-Government-Gesetzes, BGBl. I Nr. …».
- **Tax** — distinct identifier, not declared (`AT-USP-STNR`).
- **Vat** — distinct identifier, not declared (`AT-USP-UID`).
- **Company** — distinct identifier, not declared (`AT-USP-STNR`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`AT-ASVG-30c`). «die Vergabe von einheitlichen Versicherungsnummern... zur Verwaltung personenbezogener Daten im Rahmen der der Sozialversicherung gesetzlich uebertragenen Aufgaben;».

### Sources

- [Allgemeines Sozialversicherungsgesetz (ASVG) § 30c, Bundesrecht konsolidiert, tagesaktuelle Fassung; Inkrafttretensdatum 03.01.2020, kein Ausserkrafttretensdatum][source-2]. Bundeskanzleramt Oesterreich - Rechtsinformationssystem des Bundes (RIS). Current, accessed 2026-07-23. `AT-ASVG-30c`. «Zur Wahrnehmung traegeruebergreifender Verwaltungsaufgaben gehoeren: 1. die Vergabe von einheitlichen Versicherungsnummern und deren Verknuepfung mit dem entsprechenden bereichsspezifischen Personenkennzeichen (§ 9 des E-Government-Gesetzes, BGBl. …»

- [Organisatorische Massnahmen (Letzte Aktualisierung: 1. Januar 2025)](https://www.usp.gv.at/themen/steuern-finanzen/steuerliche-rechte-und-pflichten/organisatorische-massnahmen.html). Unternehmensserviceportal (USP), content owner Bundesministerium fuer Finanzen. Current, accessed 2026-07-23. `AT-USP-STNR`. «Das Finanzamt erteilt eine 9-stellige Steuernummer, die der Ordnungsbegriff des Unternehmens ist»

- [Umsatzsteuer-Identifikationsnummer (Letzte Aktualisierung: 1. Januar 2026)][source-1]. Unternehmensserviceportal (USP), content owner Bundesministerium fuer Finanzen. Current, accessed 2026-07-23. `AT-USP-UID`. «Die UID-Nummer ist eine individuelle Identifikationsnummer fuer Unternehmen, die zur Umsatzsteuer registriert sind.»

- [Jurisdiction's name: AUSTRIA - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Austria). Current, accessed 2026-07-23. `OECD-AT`.

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Austria (AT), Version 19/01/2017 (file TIN_by_country_en/TIN_-_country_sheet_AT_en.pdf in the portal's current country-sheet bundle)](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en). European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-AT`.

- **ZMR-Zahl (Central Register of Residents number)** (`at-zmr-zahl`, related type `Stdnum\AT\Vnr`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Meldegesetz 1991 § 16](https://www.ris.bka.gv.at/NormDokument.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10005799&Paragraf=16) — Bundeskanzleramt, RIS, in force since 12.12.2023; [Der Personenkern des ZMR und das Ergänzungsregister natürliche Personen](https://www.bmi.gv.at/413/Produkte/files/Personenkern.pdf) — Bundesministerium für Inneres, 2012; [Veröffentlichungen der Stammzahlenregisterbehörde][source-4] — Stammzahlenregisterbehörde, current. The number the Bundesminister für Inneres gives every record of the Zentrales Melderegister. Meldegesetz 1991 § 16(4) (RIS, in force since 12.12.2023): «Der Bundesminister für Inneres ist zur Sicherung der Unverwechselbarkeit der An- und Abgemeldeten ermächtigt, bei Führung des Zentralen Melderegisters für die Meldebehörden jedem Gesamtdatensatz eine Melderegisterzahl (ZMR-Zahl) beizugeben, die keine Informationen über den Betroffenen enthält.» The register's operator states its width — BMI, *Der Personenkern des ZMR* (2012): «Sobald eine Person im Personenregister erfasst wurde, erhält diese eine eindeutige 12stellige ZMR Zahl.» — and the Stammzahlenregisterbehörde (*Veröffentlichungen*, current) writes «Diese natürliche Personen eindeutig identifizierende Zahlen (ZMR-Zahl oder ER-Zahl) werden im Folgenden als Basiszahl bezeichnet.» and «Ausgangsdatum ist die oben erwähnte Basiszahl (12 Dezimalstellen).» `AT\Vnr` models the ten-digit social-insurance number, so a ZMR-Zahl is `InvalidLength`. No `matches` predicate: twelve digits is the only published property — no check digit, and § 16(4) makes the number information-free — so every 12-digit string would be claimed, a mistyped value included, and the Ergänzungsregister's number has the same width: «Bei Personen, die im Ergänzungsregister angelegt werden, ist dies eine 12stellige Ordnungszahl.» This row and `at-bpk` close the gap at.vnr recorded, where both identifiers were named in a docblock but declared nowhere.
- **bPK (sector-specific personal identifier)** (`at-bpk`, related type `Stdnum\AT\Vnr`): declared, not recognised offline. Sources (retrieved 2026-10-25): [E-Government-Gesetz § 9](https://www.ris.bka.gv.at/NormDokument.wxe?Abfrage=Bundesnormen&Gesetzesnummer=20003230&Paragraf=9) — Bundeskanzleramt, RIS, in force since 28.12.2018; [Veröffentlichungen der Stammzahlenregisterbehörde][source-4] — Stammzahlenregisterbehörde, current. The identifier the Stammzahlenregisterbehörde derives from a person's Stammzahl for one sector of administration. E-Government-Gesetz § 9 (RIS, in force since 28.12.2018): «Das bPK wird durch eine Ableitung aus der Stammzahl der betroffenen natürlichen Person gebildet.» and «Die zur Bildung des bPK eingesetzten mathematischen Verfahren (Hash-Verfahren über die Stammzahl und die Bereichskennung) werden von der Stammzahlenregisterbehörde festgelegt und – mit Ausnahme der verwendeten kryptographischen Schlüssel – im Internet veröffentlicht.» The method it publishes (*Veröffentlichungen*, current): «Über die entstehende Zeichenkette (den entstehenden String) wird der SHA-1 Algorithmus wie in FIPS PUB 180-1 beschrieben berechnet. Das Resultat dieser Berechnung ist eine 160-Bit-Zahl (5x32 Bit)» and «Diese 160-Bit-Zahl kann für programminterne Zwecke direkt verwendet werden. Ansonsten ist diese Zahl Base64 [5] zu kodieren.» — so 28 Base64 characters ending in `=`. `AT\Vnr` accepts digits only, so a bPK is `InvalidFormat`. No `matches` predicate: a hash carries no check, and the private-sector and cross-border variants, like any other Base64-encoded SHA-1 value, have the same shape, so the shape cannot say that a value is a bPK. at.vnr called the bPK not cataloguable (one per person and sector); that is a scope argument, and the class is declared here.

Further source material: [Dachverband formation publication](https://www.sozialversicherung.gv.at/cdscontent/?contentid=10007.820902) · [ELDA Organisationsbeschreibung, March 2026](https://www.sozialversicherung.at/cdscontent/load?contentid=10008.803763&version=1773746216)

<a id="at-businessid-provenance"></a>

## Austrian Firmenbuchnummer

**Register fields.** The federal ZG transfer specification below distinguishes “FIRMENBUCHNUMMER” and “PRÜFBUCHSTABE”. `serialNumber(): string` reads the unpadded canonical serial. `controlLetter(): string` returns the verified lowercase letter. An optional FN label, input padding and original case cannot be recovered. Neither field identifies the register court.

`at.businessid` · `Stdnum\AT\Firmenbuchnummer`

**PARTIAL.** The courts keep Austria’s central business register. Section 30 FBG requires a consecutive number for each legal subject in the database. Section 2 includes registered sole proprietors as well as companies and other organisations. The number therefore has Company and Person facets. It identifies the register entry. Tax accounts, VAT registration, social-insurance VNR, ZVR association numbers, supplementary registers and the court’s application-specific Fr reference have separate issuing contexts. [Firmenbuchgesetz, §§2, 28–31](https://www.ris.bka.gv.at/GeltendeFassung.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10002997), [Ministry of Justice, Firmenbuch](https://www.justiz.gv.at/service/datenbanken/firmenbuch.36f.de.html)

- **Serial and presentation.** **SOURCED.** Ediktsdatei defines the Firmenbuchnummer as “einer maximal sechsstelligen Zahl und einem Buchstaben”. The Federal Chancellery specifies an unpadded serial and check letter, with a space or hyphen before the letter omitted on input to its canonical representation. The 2016 statutory reporting layout uses uppercase FN and a space. The parser also accepts the joined FN label, as in the government MOA-ID guide, and uppercase input for the ASCII check letter. Canonical disclosure uses the numerical value of one to six supplied digits followed by the lowercase letter. Only serial padding is removed. Embedded punctuation or extra digit positions fail. [Ediktsdatei field guidance](https://edikte.justiz.gv.at/edikte/ex/edparm3.nsf/hb/oz_fn), [Stammzahlenregisterbehörde canonicalisation][source-4], [BGBl. II 5/2016, annex 2](https://www.ris.bka.gv.at/Dokumente/BgblAuth/BGBLA_2016_II_5/BGBLA_2016_II_5.html), [MOA-ID administration guide, entity identification](https://git.egiz.gv.at/moa-id-spss/diff/id/server/doc/proxy/handbook/id-admin_2.htm?h=MOA-ID-2.1.0&id=ee75a3741d05a588238cf39aed8526baef9ba970).

- **Check letter.** **SOURCED.** The federal BMF V/4 ZG specification for transfers to the central trade register explicitly pairs the FIRMENBUCHNUMMER and PRÜFBUCHSTABE fields. The rule reads “Prüfziffer = Rest aus Division der FB-Nummer durch 17”. The table assigns residues 0–16 the letters a, b, d, f, g, h, i, k, m, p, s, t, v, w, x, y and z, in that order. ÖBB’s published audited statement and the judiciary’s 2026 training decision independently demonstrate the same arithmetic. The Ediktsdatei width illustrations 123456b and 9876a do not satisfy the table. They demonstrate the input layout and do not identify issued registrations. A wrong letter is rejected even when it belongs to the table. [BMF annex G, printed p. 21, error 041](https://www.staedtebund.gv.at/fileadmin/USERDATA/ausschuesse/gewerberecht/dokumente/ZG-NEU2/Lastenheft_Beilage_G.pdf), [ÖBB 2024 annual report, p. 243](https://static.web.oebb.at/bericht/gesamtbericht-2024/247/index.html), [Judiciary ERV-JAb 4.0 training decision](https://edikte.justiz.gv.at/edikte/km/eredi24.nsf/0/8225901e0e2ae868c1258db500426852/%24file/Verfahrensbeschreibung-2026-03-09.pdf).

- **Allocation and older registers.** **UNSOURCED** for exhaustive serial bounds and assignment history (`at-fn-allocation`). FBG §28 provides for conversion to automated processing. A historical Handelsregister reference does not identify a modern FN without a bridge. The public rules do not identify every reserved or unused serial. A well-formed zero or unassigned serial can pass. No court or holder lookup was made. [FBG §§28–30](https://www.ris.bka.gv.at/GeltendeFassung.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10002997), [Ministry of Justice, register search and certified extracts](https://www.justiz.gv.at/service/datenbanken/firmenbuch/firmenbuchabfrage.2c9484852308c2a601240b693e1c0860.de.html).

The tests use independently constructed serials spanning each remainder, all check-letter substitutions, and the judiciary’s training case. A training document does not establish a reserved generator range. Personal-holder assignment, status and historical exception coverage remain open.

The Faker constructs a positive serial from 1 through 999999 without leading zeros and appends its lowercase BMF check letter. This exercises all 17 residues and the published one- through six-digit presentation without guessing historical or reserved allocations. A generated serial can coincide with a register entry.

<a id="at-passport-provenance"></a>

## Austrian passport numbers: historical families and the 2023 model

`at.passport` · `Stdnum\AT\Passport`

`at.passport` / `Stdnum\AT\Passport` is FORMAT_ONLY. Its independently
qualified Faker is LEXICAL_ONLY. Complete allocation, all historical classes
and exhaustive present issuance are not asserted.

Accept the union of these exact ASCII representations:

- One uppercase Latin letter plus seven digits, historically corroborated and
  explicitly described by a current Austrian authority as the older family.
- One uppercase Latin letter plus eight digits, documented by the historical
  European Commission analysis as an additional Austrian passport family.
- Two uppercase Latin letters plus seven digits, explicitly described by a
  current Austrian authority and illustrated by the issuer's 2023 ordinary model.

Preserve significant and all-zero decimal bodies. Do not trim whitespace,
strip punctuation, case-fold, transliterate, pad, truncate or add a country code.
The canonical contract is `[A-Z][0-9]{7,8}|[A-Z]{2}[0-9]{7}`; the alternatives
are bounded representations, not class or generation inference. String conversion and JSON return canonical text. Select the masked format for display. Canonical text is available through the ordinary value accessors.

1. **Current and older passport identity/width — SOURCED.** The City of Vienna's
   current [instructions for entering document numbers in voting-card
   applications](https://www.wien.gv.at/politik/wahlkartenantraege-hinweise-dokumentnummern),
   read 13 November 2026, explicitly locates the *Reisepassnummer* in Austrian
   passports and says of current passports: “Sie besteht aus zwei Buchstaben und
   sieben Ziffern.” Its following paragraph separately describes older passports
   as one letter and seven digits. This is Austrian government guidance about
   the passport number; its distinct identity-card and driving-licence paragraphs
   are not transplanted. Vienna's indexed authoritative text was readable; a
   direct local HTML retrieval returned 403. The issuer's independently retrieved
   specimen below confirms the current family without relying on that failure.

2. **Current ordinary model/specimen — SOURCED identity and specimen;
   CORROBORATED alphabet generalization.** The Austrian Federal Ministry of
   the Interior's [Reisepass 2023 security-feature booklet, version 9 November 2023](https://www.bmi.gv.at/607/files/reisepass-2023-sicherheitsmerkmale_nicht_barrierefrei_20231124.pdf),
   PDF page 3/printed page 4, was retrieved and visually read. Its ordinary national
   passport SPECIMEN displays `AP1234567` in the PASS-Nr./PASSPORT No. field.
   The separate document-type field is `PP`; the CAN is a different six-digit
   field. Neither is appended to or mistaken for the serial. The issuer's
   [January-February 2024 announcement](https://www.bmi.gv.at/magazin/2024_01_02/03_reisedokument.html) dates the new
   ordinary passport's availability to 1 December 2023. [PRADO AUT-AO-03001](https://www.consilium.europa.eu/prado/en/AUT-AO-03001/index.html) independently
   identifies it as the ordinary national passport first issued on that date.
   Vienna supplies two letters plus seven digits; the current uppercase Latin
   representation is corroborated by the issuer's specimen and historical Latin
   definition. The specimen is one actual layout, not an exhaustive current
   prefix-allocation list. No rule restricts the current prefix to `AP`.

3. **Additional historical family — CORROBORATED.** The European Commission's
   [OCS validation analysis release 1.5, updated 22 July 2014](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf),
   section 2.1, PDF page 11, identifies “Passport: Reisepass” and lists `LNNNNNNN`
   and `LNNNNNNNN`, lengths 8 and 9. Its change history, PDF page 2, records the
   eight-digit-suffix addition on 6 December 2012. The general key explicitly uses
   Latin letters and decimal digits. This is a historical ECI input-validation
   analysis, not Austrian issuing law: the precise model/class/production period
   of the one-letter/eight-digit family remains unqualified. It is retained as
   a separately graded historical representation without calling it the 2023
   ordinary model or assuming its final digit is an MRZ control. The analysis
   supplies no national checksum algorithm.

4. **DLP conveniences are not canonical syntax.** [Microsoft Purview's Austrian
   passport-number detector](https://learn.microsoft.com/en-us/purview/sit-defn-austria-passport-number),
   updated 19 August 2024, describes one case-insensitive letter, an optional space
   and seven digits. It corroborates that historical width only. Its optional
   spacing and case-insensitive content discovery are detection conveniences,
   not Austrian printing law, and do not authorize normalization or wider input.
   It also misses the independently qualified current two-letter family.

5. **Allocation and class limits — UNSOURCED complete allocation.** The bounded
   source review does not establish exhaustive permitted prefix allocations,
   the exact class/period behind every historical width, a national checksum or
   complete special-passport numbering. No letter exclusion, nonzero rule,
   checksum, class or issuance-date inference is invented. Accepting all ASCII
   letters within these shapes admits unallocated lexical combinations; it does
   not assert arbitrary current issuance. Identity cards and emergency, service,
   diplomatic, alien and convention documents have independent identities even
   where shapes overlap. A raw matching number cannot identify its class.

6. **Reality gap — open personal-identifier risk.** The issuer's explicitly
   fictional SPECIMEN is an independent positive for the current ordinary layout.
   No holder data or private issued-population corpus was collected and no live
   existence lookup was used. Neither the specimen nor source-built vectors
   proves absence of false negatives over every issued historical or special
   passport. the missing issued-population test remains an open risk.

7. **Faker subset — SOURCED lexical domain, LEXICAL_ONLY.** Fix `AP`, the
   independently read issuer-specimen prefix, and make seven decimal draws.
   Vienna's rule supplies the suffix width; the specimen justifies this narrow
   prefix choice without inferring every current prefix. Retain leading zeroes
   and established seed/RNG/null-seed/ignored-clock behavior. The output is a
   lexical construction and may coincide with an issued number; it is never
   claimed unissued, allocated, authentic or unique. The preimplementation Python
   builder independently freezes 32 seed anchors without importing the PHP code.

8. **Independent verification and sensitive contracts.** The preimplementation
   fixture has 529 cases:309 positive/220 negative, including the issuer's
   `AP1234567` specimen, synthetic boundaries across all three families, significant
   zeros, all prefix letters/suffix digits, case, Unicode, delimiters, widths and
   input bounds. Its 10 committed tests first produced 10 assertion failures and
   0 errors on absent code with 28 workers. The modern second-letter/historical
   second-digit overlap is intentionally retained. These are independent lexical
   tests, not an allocation corpus. No national checksum or semantic getters are
   provided; ICAO controls remain exclusive to TD3. Document/Person facets and
   empty corroboration retain FORMAT_ONLY detection depth. String conversion and JSON return canonical text. Select the masked format for display.

<a id="at-postleitzahl-provenance"></a>

## Austrian Postleitzahl

`at.postleitzahl` · `Stdnum\AT\Postleitzahl`

**SOURCED structural validator and lexical Faker.** Österreichische Post administers the routing field. Its Postlexikon describes the directory as a “Verzeichnis der Österreichischen Post mit aktuellen und historischen Postleitzahlen sowie den dazugehörigen Bestimmungsorten”. In the UPU Austria sheet, the field headed “Postcode” is “4 digits to the left of the locality name.” The UPU distinguishes the field from the locality and prints 1220 for home delivery, 1011 for a post office box and 3741 for rural delivery. [Postlexikon](https://www.post.at/g/c/postlexikon) · [UPU, Austria](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/autEn.pdf)

**Width and zone.** The country-supplied European Commission *Struktur der Postleitzahlen*, ACDT 022-EN-rev.4, p. 3, dates the present system to 1966 and enumerates first-position zones 1 through 9. The document also identifies special-purpose codes, including 1000 and 1136. The November 2026 Postlexikon workbook contains 2,515 entries, including historical, internal, external and box types. All 2,515 first-column values are four digits beginning with 1–9. Only the first digit has a domain restriction in this contract. The other three positions admit zero. Input and output are four contiguous ASCII digits. [Commission, p. 3](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3) · [Operator directory and legend](https://www.post.at/g/c/postlexikon)

**Allocation and applicability.** Some post office boxes, large recipients and military destinations have codes of their own. The operator gives 1502, 1503 and 1504 for field post services abroad. A code alone cannot establish a political district or even the destination country of a particular consignment. Historical membership and current deliverability require dated directory and address information. The contract covers the four-digit Austrian scheme. A foreign postal spelling for a cross-border destination is outside this selector. The Faker draws one integer in 1000–9999 and emits its four digits. Such values may be unassigned or previously assigned. Pinned Python checks a directory, so its membership refusals cannot source a PHP structural rejection. [Austrian Post field mail](https://www.post.at/p/c/feldpostpaket) · [Postlexikon](https://www.post.at/g/c/postlexikon)

The pinned Python 2.2 directory omits the UPU box example 1011 and the operator specimens 1000 and 1502. Its broader input cleaning also accepts surrounding whitespace and full-width digits. [Source-adjudicated oracle observations](../../tests/Oracle/fixtures/at-postleitzahl.json)

<a id="at-tin-provenance"></a>

## Austrian Steuernummer

`at.tin` · `Stdnum\AT\Tin`

**Encoded fields.** [PSA EBICS §3.1](https://zv.psa.at/download/send/3-ebics/160-ebics-fa-zahlung-v1001) defines the first two positions as “Nummer des FA, das die Steuernummer ausgestellt hat”. `taxOfficeCode(): string` reads that issuing-office code, `serialNumber(): string` the next six digits and `checkDigit(): string` the verified final digit. All spellings preserve leading zeros. The office code alone cannot establish the current office or a payment destination.

**PARTIAL.** Austria issues this tax-office number to persons and entities with tax accounts. BMF connects its “neunstelligen Steuernummer” directly to assignment of the account (“Vergabe eines Abgabenkontos”). UID, the social insurance VNR, the company register, the tax office's IBAN and the remittance instruction identify other things. [BMF payment and assignment guidance][source-5], [Austria's TIN sheet][source-3]

- **Width and presentation.** **SOURCED.** The complete accounting identifier has nine decimal digits. The TIN sheet gives “99-999/9999” and permits omission of punctuation for processing. BMF also prints a space in place of the hyphen. Accept compact and both complete 2–3–4 layouts, retaining every zero. The seven local characters alone lack the issuing-office digits. The PSA specification puts the full identifier into its own transaction field, separate from the amount, period and tax code. [Austria's TIN sheet, section II][source-3], [BMF payment table][source-5], [PSA SEPA specification, p. 1](https://zv.psa.at/download/send/21-kunde-bank/9-finanzamtstruktur-20210501-psa).

- **Check digit.** **SOURCED.** Table 5 of the EU specification publishes the member-state TIN rule and its worked example 931736581. BMF's 2025 return checks label an invalid “STNR-Prüfziffer” as an invalid Finanzamts-/Steuernummer. PSA defines the same nine-position account field as two office digits, six serial digits and a verifier. Double positions 2, 4, 6 and 8 counting from one. Sum decimal digits of those products and the digits in positions 1, 3, 5 and 7. The final digit completes a multiple of ten. The worked example and all 35 distinct grouped fictitious numbers in BMF's November 2026 tables satisfy the calculation. The country table independently names the TIN and confirms this equation. Its generic portal strips special characters. The local parser accepts the two published document layouts. [DG TAXUD FS-TIN v7.00](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en), [BMF filing checks](https://www.bmf.gv.at/dam/jcr%3A471d8edf-fd44-4089-ba97-0468a995cec0/BMF_Pruefungen_Jahreserklaerungen_2025.pdf), [PSA EBICS tax payments, section 3.1 and worked example](https://zv.psa.at/download/send/3-ebics/160-ebics-fa-zahlung-v1001), [BMF tables][source-5].

- **Office and allocation.** **UNSOURCED** for an exhaustive historical office/allocation list, `at-tin-allocation`. The older country sheet says the number could change on moving. PSA dates retention after reorganisation to May 2020, and current BMF guidance says the number stays fixed. From 1 January 2027 the announced office/payment table changes. The original office digits do not establish the current office or banking route. Unassigned office and serial combinations can pass, including the arithmetically valid all-zero string. [PSA section 3.1](https://zv.psa.at/download/send/3-ebics/160-ebics-fa-zahlung-v1001), [BMF guidance dated 18 November 2026][source-5].

BMF's fictitious payment references have a real operational purpose when a taxpayer number is unavailable. They can satisfy the structural test. They cannot establish an assigned taxpayer account or a suitable generator domain. No general test allocation or all-period personal existence check was established. String conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the value. Applications control storage and access. Tests use the PSA worked illustration, synthetic digits and expressly labelled payment examples. No account or payment lookup was performed.

**Native test-data construction.** Office 93 from the worked example, a zero-padded six-digit serial from 000000 through 899999, and its Luhn control.

[source-1]: https://www.usp.gv.at/themen/steuern-finanzen/umsatzsteuer-ueberblick/weitere-informationen-zur-umsatzsteuer/umsaetze-mit-auslandsbezug/umsatzsteuer-identifikationsnummer.html
[source-2]: https://www.ris.bka.gv.at/NormDokument.wxe?Abfrage=Bundesnormen&Gesetzesnummer=10008147&Paragraf=30c
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/austria-tin.pdf
[source-4]: https://www.bundeskanzleramt.gv.at/agenda/digitalisierung/stammzahlenregisterbehoerde/veroeffentlichungen.html
[source-5]: https://www.bmf.gv.at/themen/steuern/fristen-verfahren/steuerzahlungen.html
