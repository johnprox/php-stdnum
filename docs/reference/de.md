# Germany

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Commercial register references](#de-handelsregisternummer-provenance)
- [DE Steuerliche Identifikationsnummer (IdNr)](#de-idnr-provenance)
- [German identity card serial number](#de-personalausweis-provenance)
- [German Leitweg-ID](#de-leitweg-id-provenance)
- [German passport numbers: current and historical structural families](#de-passport-provenance)
- [German Postleitzahl](#de-postleitzahl-provenance)
- [German statutory pension insurance number](#de-svnr-provenance)
- [German Steuernummer in the federal ELSTER representation](#de-steuernummer-provenance)
- [German Wertpapierkennnummer](#de-wkn-provenance)
- [German Wirtschafts-Identifikationsnummer](#de-widnr-provenance)

<a id="de-handelsregisternummer-provenance"></a>

## Commercial register references

**SOURCE_BLOCKED.** A German court can issue the same sheet number in different divisions or local sequences. Complete references can be written in one string. The unresolved issue is how to establish the court and required locality for the period of the reference before accepting or normalizing it.

**Identity and presentation.**

UBRegG §3(3) no. 2 names the “Handelsregisternummer, einschließlich Orts- und Gerichtskennzeichen des zuständigen Registergerichts”. HRV §3 specifies two divisions. HRV §13(1) assigns a sequential Registerblatt within each division. Under §13(2), separate district sequences are “durch den Zusatz eines Ortskennzeichens unterscheidbar zu halten”. HRA and HRB belong here. Cooperative, partnership, association and civil-law partnership numbers occupy separate statutory fields. URV §6 lists register type, court, number, EUID and locality where present. Its second sentence also requires transmission of additional index data such as the Gerichtskennung when the state justice administrations provide them to the central system. A named court presentation can omit this separately supplied key. The EUID and the bundeseinheitliche Wirtschaftsnummer have distinct statutory identities. These distinctions are **SOURCED**. [UBRegG §3](https://www.gesetze-im-internet.de/ubregg/__3.html) · [HRV §3](https://www.gesetze-im-internet.de/hdlregvfg/__3.html) · [HRV §13](https://www.gesetze-im-internet.de/hdlregvfg/__13.html) · [URV §6](https://www.gesetze-im-internet.de/urv/__6.html)

- **Historical Landau.** The court illustrates its four-digit paper series with `HRB 1234 LD` and `HRB 1234 GER`. Landau's own district retained `HRB 1234` on electronic migration. Germersheim became `HRB 11234`. The table gives Kandel the new leading digit 2 without supplying its former suffix. An exact court name plus the paper digits and literal `LD` or `GER` can round-trip those two historical references. Mapping both to `Landau HRB 1234` loses the district. Freiburg separately describes inserting zeros *between* a district prefix and an old number on migration. Neither court gives a nationwide leading-zero equivalence. [Landau register court](https://agld.justiz.rlp.de/service-informationen/elektronisches-handelsregister) · [Freiburg register court, new numbers](https://amtsgericht-freiburg.justiz-bw.de/site/lfv/node/1155515/Lde/index.html)
- **Court-addressed filings and search.** Hessen specifies the register type, space and number in a message already addressed to the court. Berlin's filing instructions illustrate `HRA 1234 B` and `HRB 1234 B`. The 2012 AUREG portal guide accepts digits of arbitrary length with a suffix attached or separated by spaces. It even accepts the suffix alone to search a former court. Its list covers AUREG. Landau used RegisSTAR. The portal itself warns that its publication list can display former-court announcements under the suffix-free reference. Search acceptance cannot determine sheet identity. [Hessen instructions](https://justizministerium.hessen.de/buergerservice/online-dienstleistungen/elektronischer-rechtsverkehr) · [Berlin instructions §2](https://www.berlin.de/sen/justiz/service/rechtsprechungsdatenbank/ergaenzende-bekanntmachung_register_220718.pdf) · [AUREG search guide](https://www.handelsregister.de/rp_web/div/examples/Hilfe_Ortskennzeichen.pdf) · [Portal status notice](https://www.handelsregister.de/rp_web/aktuelleStatusHinweise/welcome.xhtml)
- **Exchange fields.** XJustiz 3.6.2 §3.3.36 separates the domestic court and register type from the textual number and EUID. Its register message 0400003, `vorband` (p. 193), gives the previous holding court and a reference in series–number–locality order. XUnternehmen 1.2 §3.2.5 preserves the qualifying locality within the string `Eintragungsnummer`. Its examples include `Amtsgericht Bremen, HRB 8405 HB` with court code `H1101`, and `Amtsgericht Cottbus, HRA 11111` with `G1103`. Its Charlottenburg example omits the `B` required in Berlin's filing presentation. The dated sources establish which spelling each system expects. [XJustiz 3.6.2](https://xjustiz.justiz.de/system/pdf/Spezifikation_XJustiz_3_6_2.pdf) · [XUnternehmen 1.2, pp. 17–18 and application examples](https://www.xrepository.de/api/xrepository/urn%3Axoev-de%3Axunternehmen%3Astandard%3Abasismodul_1.2%3Adokument%3ASpezifikation_XUnternehmen.Kerndatenmodell)
- **Court key and zeros.** The Länder search sends `F1103` for Berlin (Charlottenburg) and `T3304` for Landau. XUnternehmen's edition 18, valid from 1 June 2025, associates commercial-register business with `F1103R` and `T3304V`. There `F1103` denotes association-register business and the expired Landau `T3304` row denotes Gesellschaftsregister business. The Bundesbank's 1 July 2026 AnaCredit guidance gives `HRB112-M1202`, excludes a leading zero and requires a suffix for Bremen and Schleswig-Holstein. That rule applies to the reporting identifier. The reviewed issuing material does not establish whether leading zeros on original sheets can be removed or rejected. [Länder court selector](https://www.handelsregister.de/rp_web/erweitertesuche/welcome.xhtml) · [Registergerichte edition 18](https://www.xrepository.de/api/xrepository/urn:xoev-de:xunternehmen:codeliste:registergerichte_18/genericode) · [Bundesbank AnaCredit, national identifier](https://www.bundesbank.de/resource/blob/803824/7e883c1b88e71d670c12032af5f90fe3/472B63F073F071307366337C94F8C870/anacredit-guidelines-data.pdf)

**Upstream comparison.**

Python 2.2 embeds 151 court labels and 16 explicit aliases. It folds names to lowercase ASCII letters after Unicode decomposition, losing digits, punctuation and accents. Its parser accepts court first or last, an optional comma at the court boundary, whitespace after the series, one to six digits starting at 1–9, and an optional one-to-three-letter suffix attached or spaced. Its case-insensitive series are HRA, HRB, PR, VR and GnR. It preserves the input series/suffix case and optionally compares the series to a company-form mapping. `compact()` reorders fields without checking court membership. `validate()` resolves aliases, including `Berlin` and the historically informative `Paderborn früher Höxter`. The latter collapses onto `Paderborn`. No court-specific qualifier table constrains the suffix. The module cites the register portal, Wikipedia and OffeneRegister. [Pinned module and court data](https://github.com/arthurdejong/python-stdnum/blob/52d316200c347b4f3d2b61a77ce746f3d28a3815/stdnum/de/handelsregisternummer.py) · [Pinned doctests](https://github.com/arthurdejong/python-stdnum/blob/52d316200c347b4f3d2b61a77ce746f3d28a3815/tests/test_de_handelsregisternummer.doctest)

The four inline and 25 external doctest examples pass with the upstream options. Offline validation distinguishes Landau's LD and GER. The optional OffeneRegister lookup sends the same court–series–digits parameter for both and takes the first row. A captured request with a substituted transport verified this without querying a company. Its separate online tests check returned company/court metadata for one Chemnitz lookup and an empty result for another. An online name, court code or status describes the matched database row. It cannot qualify the omitted district or prove current legal existence. At development commit `7ddf2ed2` only the licence notice changed in these three files. Pinned stdnum-js 1.16.0 has six German modules and none for this field. [Online tests](https://github.com/arthurdejong/python-stdnum/blob/52d316200c347b4f3d2b61a77ce746f3d28a3815/tests/test_de_handelsregisternummer.py) · [Python development tree](https://github.com/arthurdejong/python-stdnum/tree/7ddf2ed279bbd46c44c6661f3bdaaac29d3adf0c) · [Pinned JavaScript German inventory](https://github.com/koblas/stdnum-js/tree/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/de)

**Open evidence question.**

The named Landau paper examples establish a useful historical presentation. They do not assign a statutory court key to that period. Even a bounded current code-plus-digits profile would need to establish which omissions still identify one local sequence for its named courts. Inventing a separator, accepting every locality token or applying today's key retrospectively cannot recover missing input. Rejecting leading zeros, banning long sheet numbers or copying Python's alias list risks false negatives. Dropping a qualifier can identify a different sheet. No scalar selector or native Faker is qualified.

Prefer a scalar containing a source-qualified court identity, HRA/HRB, unchanged sheet digits and the exact required locality. Reopen on dated court instructions or extracts that establish the key/alias namespace, suffix presence or permissible omission and treatment of padded digits **for the proposed subset**, with independently witnessed references on both sides of the historical collision. Preserve old and successor references separately. A bounded edition-specific exchange profile would describe only that exchange.

If callers must supply a court independently, a structured alternative would carry its code system and edition (or documented historical court identity), division, literal sheet digits and locality, with the source period when needed. This admits URV-style inputs, but requires a defined interface for a multi-field constructor, comparison and persistence. String detection would require an explicitly serialized form. The library currently provides no such API. A court-register reference alone establishes neither assignment nor company status. Defer that API until a source-qualified use requires it. [Framework contracts](../development/architecture.md#framework-adapters)

<a id="de-idnr-provenance"></a>

## DE Steuerliche Identifikationsnummer (IdNr)

`de.id_nr` · `Stdnum\DE\IdNr`

11 digits, nonzero leading, one repeated digit twice/three times with existing adjacency rule,and MOD11,10 control.

**Generation.** Nonzero-leading ten-digit body with one doubled digit and one omitted digit; ISO control.

### Validation rules

- Whitespace, hyphen, dot, slash and comma are stripped (no colon, no case-folding — the IdNr is digits only). **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 11 digits. **Sourced**.
- The first digit is not 0 (a leading-zero value is InvalidFormat). **Sourced**.
- Digit frequency: among the first ten digits exactly one digit recurs — twice or three times — and every other digit appears once (else InvalidFormat). **Sourced**.
- Adjacency: a digit occurring three times among the first ten may not sit at three directly consecutive positions (no `ddd` run; else InvalidFormat). **Sourced**.
- Check digit: the eleventh digit satisfies ISO/IEC 7064 MOD 11,10 over all eleven digits (running checksum = 1). **Sourced**.

**Rule sources**

- ELSTER interface document "Prüfung der Steuer- und Steueridentifikationsnummer", §2.2 — Bayerisches Landesamt für Steuern (ELSTER), Stand 15.04.2026. «Grade **SOURCED** — the ELSTER interface document *"Prüfung der Steuer- und Steueridentifikationsnummer"* (Stand 15.04.2026, Bayerisches Landesamt für Steuern) publishes the 11-digit structure…» «…every other digit appears once; the number does not begin with `0`.» «BZSt: *"In den ersten 10 Stellen der Identifikationsnummer muss genau eine Ziffer doppelt oder dreifach vorkommen."*»
- ELSTER interface document "Prüfung der Steuer- und Steueridentifikationsnummer", §2.2; worked example 65929970489 (Table 2-1) — Bayerisches Landesamt für Steuern (ELSTER), Stand 15.04.2026. «*"Existieren drei gleiche Ziffern an den Positionen 1 bis 10, dürfen diese gleichen Ziffern niemals an direkt aufeinander folgenden Stellen stehen."*»
- ELSTER "Prüfung der Steuer- und Steueridentifikationsnummer" (Prüfziffer-Algorithmus); ISO/IEC 7064 MOD 11,10 — Bayerisches Landesamt für Steuern (ELSTER), Stand 15.04.2026. «**ISO/IEC 7064 MOD 11,10 check digit** (the eleventh)…»

### Issuance and scope

**Identifier `DE.IDNR` — Steuerliche Identifikationsnummer / Identifikationsnummer.**

- **Issuing authority:** Bundeszentralamt fuer Steuern (BZSt)
- **English name:** Tax identification number
- **Structure as published:** 11 digits: 10 digits plus one check digit; non-descriptive

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`DE-AO-139a`). «Natuerliche Personen erhalten eine Identifikationsnummer, wirtschaftlich Taetige eine Wirtschafts-Identifikationsnummer.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`DE-AO-139a`). «Das Bundeszentralamt fuer Steuern teilt jedem Steuerpflichtigen und jeder sonstigen natuerlichen Person, die bei einer oeffentlichen Stelle ein Verwaltungsverfahren fuehrt, …».
- **Vat** — distinct identifier, not declared (`DE-UStG-27a`).
- **Company** — distinct identifier, not declared (`DE-AO-139a`).

### Sources

- [Abgabenordnung (AO) § 139a Identifikationsmerkmal][source-1]. Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet. Current, accessed 2026-07-23. `DE-AO-139a`. «Das Bundeszentralamt fuer Steuern teilt jedem Steuerpflichtigen und jeder sonstigen natuerlichen Person, die bei einer oeffentlichen Stelle ein Verwaltungsverfahren fuehrt, …»

- [Abgabenordnung (AO) § 139b Identifikationsnummer](https://www.gesetze-im-internet.de/ao_1977/__139b.html). Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet. Current, accessed 2026-07-23. `DE-AO-139b`. Exact quotation unverified.

- [Umsatzsteuergesetz (UStG) § 27a Umsatzsteuer-Identifikationsnummer](https://www.gesetze-im-internet.de/ustg_1980/__27a.html). Bundesministerium der Justiz / Bundesamt fuer Justiz - Gesetze im Internet. Current, accessed 2026-07-23. `DE-UStG-27a`. «Das Bundeszentralamt fuer Steuern erteilt Unternehmern im Sinne des § 2 auf Antrag eine Umsatzsteuer-Identifikationsnummer.»

- [Steuerliche Identifikationsnummer - Die Identifikationsnummer](https://www.bzst.de/DE/Privatpersonen/SteuerlicheIdentifikationsnummer/steuerlicheidentifikationsnummer_node.html). Bundeszentralamt fuer Steuern (BZSt). Current, accessed 2026-07-23. `DE-BZST-IDNR`. «Die Identifikationsnummer (IdNr) ist eine elfstellige Nummer und enthaelt keine Informationen ueber die betreffende Person. Sie ist dauerhaft gueltig und aendert sich auch nicht z. B. durch einen Umzug, …»

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Germany (DE), Version 05/10/2015 (file TIN_by_country_en/TIN_-_country_sheet_DE_en.pdf in the portal's current country-sheet bundle)](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en). European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-DE`. «99999999999 11 digits New TIN: Identifikationsnummer (IdNr.) (only individual persons)... Identifikationsnummer (new TIN - in short: IdNr.): available since 2008 has a length of 11 digits and it applies to individual persons. …»

- [Jurisdiction's name: Germany - Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/germany-tin.pdf). OECD (jurisdiction-supplied by Germany). Current, accessed 2026-07-23. `OECD-DE`. «The Federal Central Tax Office (Bundeszentralamt fuer Steuern) issues a uniform and permanent tax identification number (TIN) to every individual who is subject to tax, for purposes of unambiguous identification in taxation procedures.... …»

- **13-digit Steuernummer (ELSTER format)** (`de-steuernummer-elster`, related type `Stdnum\DE\IdNr`): declared as a sibling of IdNr. The standalone [Steuernummer contract](de.md#de-steuernummer-provenance) covers the federal form. Sources (retrieved 2026-10-25): [Prüfung der Steuer- und Steueridentifikationsnummer sowie der Ordnungskriterien bei der Grundsteuer][source-2] — Bayerisches Landesamt für Steuern (ELSTER), Stand 02.09.2026. The tax number a Land's Finanzamt assigns, in the 13-digit nationwide form ELSTER prescribes — distinct from the Steueridentifikationsnummer `DE\IdNr` models and from the USt-IdNr. Bayerisches Landesamt für Steuern, *Prüfung der Steuer- und Steueridentifikationsnummer sowie der Ordnungskriterien bei der Grundsteuer* (Stand 02.09.2026, download.elster.de): «Die Steuernummer im ELSTER-Steuernummerformat ist 13stellig anzugeben. • Die Steuernummer im ELSTER-Steuernummerformat darf nur aus Ziffern bestehen. • Die 5. Stelle der Steuernummer im ELSTER-Steuernummerformat muss per Definition immer 0 sein.» After the four-digit federal tax-office number and that 0 come a district number, a distinguishing number and a check digit: «In den Bundesländern werden 3 verschiedene Verfahren zur Berechnung der Prüfziffer eingesetzt: • Modifiziertes 11er Verfahren» `DE\IdNr` (eleven digits) and `DE\Vat` (nine) refuse it as `InvalidLength`. No `matches` predicate yet: the check digit needs the specification's Land-to-procedure table and Land factors, and its format rules also require the federal tax-office number to be on ELSTER's list of supported offices (*Finanzamtsdaten*), which a registry predicate does not carry; without the check, thirteen digits with a 0 in fifth place decide nothing. The separate federal validator is documented in de.steuernummer. RESIDUAL: the Länder's 10- and 11-digit forms printed on tax letters are the same number without the federal prefix, and an 11-digit one has the IdNr's width.
- **Rentenversicherungsnummer (pension insurance number)** (`de-versicherungsnummer`, related type `Stdnum\DE\IdNr`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [SGB VI § 147 Versicherungsnummer](https://www.gesetze-im-internet.de/sgb_6/__147.html) — Bundesministerium der Justiz / Bundesamt für Justiz, current; [VKVV § 2 Aufbau der Versicherungsnummer, and its Anlage][source-3] — Bundesministerium der Justiz / Bundesamt für Justiz, last amended 12.6.2020; [Gemeinsame Grundsätze, Anlage 13 (Prüfungen der Datensätze und Datenbausteine)](https://www.informationsportal.de/wp-content/uploads/Anlage_13_20240410.pdf) — GKV-Spitzenverband, Deutsche Rentenversicherung Bund, Bundesagentur für Arbeit (read from a Wayback copy; the host failed TLS), Stand 10.04.2024, gültig ab 01.01.2025. The twelve-character number the Datenstelle der Rentenversicherung assigns to every insured person — distinct from the Steueridentifikationsnummer `DE\IdNr` models. SGB VI § 147(2): «(2) Die Versicherungsnummer einer Person setzt sich zusammen aus 1. der Bereichsnummer des zuständigen Trägers der Rentenversicherung, 2. dem Geburtsdatum, 3. dem Anfangsbuchstaben des Geburtsnamens, 4. der Seriennummer, die auch eine Aussage über das Geschlecht einer Person enthalten darf, und 5. der Prüfziffer.» The Versicherungsnummern-, Kontoführungs- und Versicherungsverlaufsverordnung (VKVV), last amended 12.6.2020, fixes the places — «(2) Die Bereichsnummer des vergebenden Rentenversicherungsträgers gemäß der Anlage bildet die ersten beiden Stellen.» «Der Geburtstag und der Geburtsmonat - jeweils zweistellig - und die beiden letzten Ziffern des Geburtsjahres der Versicherten bilden die Stellen drei bis acht.» «(4) Der Anfangsbuchstabe des Geburtsnamens des Versicherten im Zeitpunkt der Vergabe bildet die neunte Stelle.» «(5) Die Stellen zehn und elf enthalten die Seriennummer.» — and the check: «(6) Die zwölfte Stelle, die Prüfziffer, wird errechnet, indem der Buchstabe in der neunten Stelle durch eine zweistellige Zahl ersetzt wird, die die Position des Buchstabens im deutschen Alphabet kennzeichnet. Die Ziffern der damit zwölfstelligen Nummer werden - an der ersten Stelle beginnend - mit den Faktoren 2, 1, 2, 5, 7, 1, 2, 1, 2, 1, 2 und 1 multipliziert. Von den Produkten werden die Quersummen gebildet. Die Quersummen werden addiert. Die Summe wird durch 10 dividiert. Der verbleibende Rest ist die Prüfziffer.» The issuers' joint data-exchange principles (GKV- Spitzenverband, DRV and BA, *Gemeinsame Grundsätze*, Anlage 13, Stand 10.04.2024, gültig ab 01.01.2025) add «Im numerischen Teil (Stellen 1-8 und 10-12) sind nur Ziffern und für den Anfangsbuchstaben des Namens (Stelle 9) nur ein Großbuchstabe (ohne Umlaute) zugelassen.» and list the area numbers: «Zulässig sind die Nummern „02“ - „04“, „08“ - „21“, „23“ - „26“, „28“, „29“, „38“, „39“, „42“ - „44“, „48“ - „61“, „63“ - „66“, „68“, „69“, „78“ - „82“ oder „89“.» `DE\IdNr` accepts digits only, so a Versicherungsnummer was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `DE\IdNr` does (whitespace, `-`, `.`, `/`, `,`) and claims an area number from that list, six digits, a capital A–Z and three digits, the last of them the § 2(6) check digit. It cannot claim a valid IdNr, by construction: it needs a letter, and `DE\IdNr` consults it only at its format rejection. Positions 3–8 are not checked as a date: § 2(3) leaves their form to the issuers when the birth date is not proven, and Anlage 13 says only «Das Geburtsdatum muss grundsätzlich logisch richtig sein.» RESIDUAL: (a) area number 40, which the VKVV Anlage gives the ZfA's Zulagenummer, a different identifier built the same way, is not claimed (Anlage 13 omits it too); (b) Anlage 13 lists 78 and 79, which the VKVV Anlage of 2004 does not, and they are claimed; (c) the check digit lets about 1 in 10 strings of the shape through; (d) the illustration in the DRV glossary does not satisfy the published check and is not claimed; (e) no public existence service is available for this personal identifier. de.svnr defines the standalone number.

The standalone [pension insurance number](de.md#de-svnr-provenance) has its own parser. IdNr keeps its original wrong-identifier classification.

<a id="de-personalausweis-provenance"></a>

## German identity card serial number

`de.personalausweis` · `Stdnum\DE\Personalausweis`

**Encoded fields.** `issuingAuthorityCode(): ?string` reads the four-character Behördenkennzahl on both historical numeric and modern alphanumeric ordinary serials. [PAuswG §2(8)](https://www.gesetze-im-internet.de/pauswg/__2.html) distinguishes the shorter temporary and replacement serials, for which this returns `null`. No office, address or issue date is established.

Nine digits on the older ordinary card, nine restricted alphanumerics on modern ordinary cards, or one uppercase letter and seven digits on temporary and replacement cards.

**PARTIAL.** PAuswG §2(8) says “Jeder Ausweis erhält eine neue Seriennummer.” It identifies the ordinary Personalausweis serial as a four-position issuing-authority identifier followed by five randomly assigned positions. The temporary and replacement documents have their own eight-position serial formation. The Document facet covers the bare identity-card serial. The issue authority, holder, citizenship, validity and authenticity cannot be established from its syntax. [PAuswG §2](https://www.gesetze-im-internet.de/pauswg/__2.html)

- **Historical numeric cards.** **SOURCED** for the numeric family. The 1986 regulation §1 mandates its annex 1 card model from 1 April 1987. Its specimen displays the decimal number and its appended control. The contemporary Saxony-Anhalt instructions distinguish the four-digit authority prefix and machine-readable control. Accept the nine bare digits, including leading zeros. A legacy display that includes the check digit must be separated into its fields before use. Dates before this card family remain unqualified. [1986 regulation and model, pp. 1009–1010](https://media.offenegesetze.de/bgbl1/1986/bgbl1_1986_32.pdf) · [1994 implementing instructions, II.5.5 and III.1.3](https://recht.nulegal.eu/verwaltungsvorschriften/vwv-paauswg-lsa-1994).

- **Ordinary alphanumeric family.** **SOURCED.** The Foreign Office explains the identity card switch on 1 November 2010. It assigns initial letters L, M, N, P, R, T, V, W, X, Y and enumerates the permitted body letters C, F, G, H, J, K, L, M, N, P, R, T, V, W, X, Y, Z. The bare field has nine positions. PAuswV annex 3 no. 9 enumerates digits 1–9 for current production. BMI's March 2025 guidance records zero on cards issued before 1 November 2021 and exceptional all-letter numbers before 1 November 2023. The parser accepts the union without an issue date. This admits shapes incompatible with a particular issue date. The BMI specimen visibly separates the modern serial and the six-digit access number. [Foreign Office serial guide][source-4] · [PAuswV annex 3 no. 9](https://www.gesetze-im-internet.de/pauswv/anlage_3.html) · [BMI guide, pp. 2–3](https://www.bmi.bund.de/SharedDocs/downloads/DE/veroeffentlichungen/themen/moderne-verwaltung/ausweise/personalausweis-seriennummer.pdf?__blob=publicationFile).

- **Temporary and replacement cards.** **SOURCED** for “einem Buchstaben und sieben Ziffern” in §2(8). Accept one uppercase ASCII letter and seven digits. **UNSOURCED** for an exhaustive temporary or replacement initial-series allocation table. The ordinary-card alphabet has a separate clause. An unissued series can pass, including a string shared with another document's grammar. [PAuswG §2(8)](https://www.gesetze-im-internet.de/pauswg/__2.html) · [PAuswV annex 3 no. 9](https://www.gesetze-im-internet.de/pauswv/anlage_3.html).

- **Controls and presentation.** **SOURCED.** The Foreign Office labels the ordinary card's rear sequence “Seriennummer (9-stellig) plus Prüfziffer”. §5(4) identifies the machine-readable field and check digits. The bare serial carries no MRZ checksum requirement. Access number, PIN, PUK, tax number and social-security number have separate purposes. Input is exact uppercase ASCII with no spaces or separators. [Foreign Office specimen][source-4] · [PAuswG §5](https://www.gesetze-im-internet.de/pauswg/__5.html).

The fixture builder includes BMI's expressly marked MUSTER example and independently constructed boundaries. No live document or holder oracle was used. Authority allocations, complete earlier generations and an issuer-reserved constructive domain remain unqualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Ordinary modern Personalausweis with the four-character LZ63 authority field from the BMI MUSTER card and five positions drawn from 1–9 and the approved letters. The example prefix already contains digits. Five independent draws from 0 through 25 into 123456789CFGHJKLMNPRTVWXYZ. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="de-leitweg-id-provenance"></a>

## German Leitweg-ID

`de.leitweg_id` · `Stdnum\DE\LeitwegId`

For KoSIT v2, `jurisdictionCode(): string` returns the two Land or Bund digits and `coarseAddress(): string` the entire Grobadressierung including those digits. `fineAddress(): ?string` preserves the case of the optional Feinadressierung or returns `null` when absent. The recipient’s internal routing remains opaque.

[KoSIT v2.0.2, table 1 and §§2.2.2–4](https://xeinkauf.de/app/uploads/2022/11/Leitweg-ID-Formatspezifikation-v2-0-2-1.pdf) defines the optional parts of the coarse address. Each method returns `null` when the address omits that part. For federal `99`, §2.2.2 permits an “Ordnungskennzahl des Bundes” in element 2. The remaining digits are available in `coarseAddress()`. District, municipal association and municipality readings all return `null` for federal addresses.

| Method | Coarse widths | Supplied positions |
| --- | --- | --- |
| `regionOrFederalCode(): ?string` | 3, 5, 8, 9, 12 | 3, the Regierungsbezirk or the federal order code for Bund (`99`) |
| `districtCode(): ?string` | 5, 8, 9, 12 | 4–5, Landkreis. Returns `null` for federal `99`. |
| `municipalAssociationCode(): ?string` | 9, 12 | 6–9, Gemeindeverband. Returns `null` for federal `99`. |
| `municipalityCode(): ?string` | 8, 12 | Last three, Gemeindekennzahl. Returns `null` for federal `99`. |

`checkDigits(): string` returns the two digits after the final hyphen. The checksum covers the address, including any fine component. No lookup confirms an allocation.

**PARTIAL, version 2.** The federal interior ministry identifies the field as “Die Leitweg-ID ist eine Identifikationsnummer zur eindeutigen Adressierung des Auftraggebers.” Federal and Land authorities allocate these addresses to route electronic invoices to the responsible public-sector receiving unit. The Registry Object facet denotes that routing destination. A recipient can use several destinations. XRechnung carries the business address in buyer reference BT-10. A Peppol receiver ID using scheme 0204 adds a scheme prefix and colon. Ordinary German B2B XRechnung permits other buyer references. A Leitweg-ID identifies neither a company register entry, a tax registration nor an individual invoice. [Federal interior ministry, Appendix 3](https://www.parlament-berlin.de/ados/18/IIIPlen/vorgang/d18-1569.pdf), [KoSIT XRechnung FAQ](https://xeinkauf.de/xrechnung/faq/), [federal portal FAQ](https://e-rechnung-bund.de/en/faq/)

- **Mandatory address and delimiters.** **SOURCED.** KoSIT states “Die Grobadressierung und Prüfziffer sind Pflichtbestandteile”. Section 2.1 table 1 specifies one U+002D before the two decimal check positions. An optional fine address adds a second delimiting U+002D. The resulting length is 5–46 ASCII characters. The digits, separators and recipient's letter case survive canonical disclosure. Stripping a hyphen would lose the boundary between variable-length fields. [KoSIT format 2.0.2, §§2.1–2.5][source-5].

- **Coarse address.** **SOURCED.** Table 1 requires each preceding component when a later component appears. Sections 2.2.1–2.2.4 give two digits for the Land (01–16) or Bund (99), then optionally one district/federal digit, two county digits and three, four or seven municipal digits. Therefore the total coarse widths are 2, 3, 5, 8, 9 and 12. This checks the state/federal code and field boundaries. **UNSOURCED** for nationwide rejection by unallocated regional subcodes. The code allows unused district and municipal combinations. [KoSIT format 2.0.2, table 1 and §2.2][source-5].

- **Fine address.** **SOURCED.** An included fine address uses 1–30 ASCII letters or digits. Case has no effect on the check. The authority recommends starting with a letter to help detect misplaced hyphens and explicitly allows numeric addresses. Each jurisdiction controls its own internal routing system. Imposing one authority's fine-address policy on another would discard valid routes. [KoSIT format 2.0.2 §2.3][source-5].

- **Check.** **SOURCED.** Expand letters A–Z to decimal 10–35 without moving them, omit the hyphens, and verify the complete expanded number including its two check digits modulo 97. The specification says “Wenn der Rest 1 ist, dann ist es eine valide Leitweg-ID.” Its construction method subtracts the remainder of the body followed by 00 from 98. The receiving equation admits the congruent pairs 00/97, 01/98 and 99/02 on their respective bodies. It cannot detect every misplaced separator or a correctly checked unallocated address. [KoSIT format 2.0.2 §2.4][source-5].

- **Historical boundary.** **SOURCED** for versions 2.0.0 (23 May 2019) and 2.0.2 (28 July 2021). The change history from 1.2 identifies revised length, separators and control. The 2018 federal draft agreement illustrates an eight-digit coarse address, up to ten fine positions and a check pair 47. That illustrated body produces 82 under v2. An exact older equation, population of circulating assignments, and last use have **UNSOURCED** boundaries. Searches of KoSIT, federal/state publications and archives did not recover the cited 2018 working-group handout at its original URL. The contract is limited to v2 and can therefore reject older records. [KoSIT format 2.0.0, §3.1](https://www.land.nrw/sites/default/files/asset/document/leitweg-id-formatspezifikation-v2.0.0-final.pdf), [federal draft agreement, Appendix 3, diagram](https://www.parlament-berlin.de/ados/18/IIIPlen/vorgang/d18-1569.pdf).

The Berlin youth correctional institution publishes a two-digit coarse address. The Bundesnetzagentur publishes three-digit coarse addresses. The OZG-RE test receiver has five positions, and KoSIT's worked example has eight. Independent constructions cover the nine- and twelve-position boundaries. No invoice was sent. Syntax, region membership and checksum leave recipient identity, unallocated routes, deliverability and invoice eligibility unresolved. [Berlin recipient instructions](https://www.berlin.de/justizvollzug/_assets/jsa/service/informationen-zur-elektronischen-rechnungsstellung.pdf), [Bundesnetzagentur published addresses](https://www.bundesnetzagentur.de/DE/Allgemeines/DieBundesnetzagentur/BeschaffungAusschreibungen/e_Rechnung/start.html), [OZG-RE test receiver](https://e-rechnung-bund.de/en/faq/), [KoSIT worked example][source-5]

**Faker.** One seeded index draw selects the KoSIT worked example or the federal portal's named test receiver, in that order. Do not use these two values to infer an authorisation, a reserved prefix or a production route. String conversion and JSON return canonical text. Select the masked format for display. [KoSIT §2.4][source-5], [federal portal test instructions](https://e-rechnung-bund.de/en/faq/)

<a id="de-passport-provenance"></a>

## German passport numbers: current and historical structural families

`de.passport` · `Stdnum\DE\Passport`

Country coverage is **PARTIAL**. This national serial-number
type implements the qualified families below, without a date requirement or a
claim of complete German passport history.

`Stdnum\DE\Passport`, registered as `de.passport`, accepts the union of:

- Nine ASCII digits, for the documented historical numeric generation.
- C, F, G, H, J or K followed by eight characters from
  `0123456789CFGHJKLMNPRTVWXYZ`, for the qualified alphanumeric ordinary, service
  and diplomatic passport generations. Zero remains significant in older numbers.
- One uppercase ASCII series letter other than O followed by seven ASCII digits,
  for the statutory temporary ordinary/service/diplomatic structural family.

No issue date is required, inferred or compared with the current clock. In
particular, current alphabet restrictions cannot make a historically permitted
zero invalid. All-letter alphanumeric bodies also remain accepted. A number alone
does not identify its generation, issuing authority, document class or status.

Input is exact and bare: there is no trimming, case conversion, separator removal,
Unicode folding or OCR repair. InputBound's existing resource limit precedes
format/length checks; empty or non-ASCII-alphanumeric input is InvalidFormat,
unsupported widths are InvalidLength, and an unsupported grammar at a supported
width is InvalidFormat. Every significant letter and leading zero is preserved.

This is a sensitive Document identifier with a Person facet, not a permanent
personal identity number. Its corroboration list is empty. It exposes neither a
national checksum nor holder, authenticity, issuance, expiry, ownership,
nonassignment, uniqueness or travel-validity inference. It performs no lookup.

All sources below were read on 13 November 2026. Their subjects are the printed
passport serial/passport-number field, not a personal identity card, application
reference, visa or the complete MRZ.

1. **Current passport alphabet and temporary formation — SOURCED.** The
   consolidated [Passverordnung, Anlage 11 Nr. 9](https://www.gesetze-im-internet.de/passv_2007/anlage_11.html)
   names the “Seriennummer des Reisepasses, Dienstpasses und Diplomatenpasses”.
   It enumerates C, F, G, H, J, K, L, M, N, P, R, T, V, W, X, Y, Z and digits
   1–9 for that alphanumeric family. Its next sentence separately names
   “vorläufigen Reisepass, vorläufigen Dienstpass und vorläufigen Diplomatenpass”
   and specifies one series letter and seven digits. The first sentence's
   restricted alphabet is not applied to the temporary branch. Table 1 names
   `Pass-Nr.` and provides nine positions for ordinary/service/diplomatic books;
   the temporary branch's actual eight-character formation comes from Nr. 9,
   rather than being inferred from the printed field's capacity. The
   [consolidated regulation](https://www.gesetze-im-internet.de/passv_2007/BJNR238610007.html)
   records its last amendment as 30 January 2026, BGBl 2026 I Nr. 31.

2. **Identifier and class distinction — SOURCED.**
   [Passgesetz § 4(2), item 5](https://www.gesetze-im-internet.de/pa_g_1986/__4.html)
   explicitly calls the field “die Seriennummer des Passes”. It distinguishes
   ordinary/service/diplomatic numbers formed from an authority code and a
   randomly assigned number from temporary ordinary/service/diplomatic numbers
   formed from a series letter and seven digits. The type preserves these
   structural alternatives, but does not expose a class classifier or decode an
   authority code. The regulation's field capacity does not supply an allocation
   rule or a control digit.

3. **Historical zero, initial letters and the 2007 change — SOURCED.** The BMI
   leaflet *Elektronische Reisepässe in Deutschland*, dated 1 October 2011 and
   [published by the German embassy in the Netherlands](https://niederlande.diplo.de/resource/blob/1435716/8cd53c1bb32505099cf979e59c1c220a/passnummer-data.pdf),
   names “die bisherige numerische Seriennummer der deutschen Reisepässe”. It
   describes the switch to alphanumeric numbers on 1 November 2007, enumerates
   digits 0–9 with the seventeen permitted letters, and assigns initial letters
   C through K within that restricted alphabet to ordinary/service/diplomatic
   passports. The illustrated example is `C01X0006H`. This historical source
   remains applicable to numbers of its generation; the current removal of zero
   does not rewrite them. A separate embassy
   [passport/identity-card leaflet][source-4]
   explicitly lists C, F, G, H, J, K for passports and distinguishes temporary A/B
   plus seven digits and child E/F/G plus seven digits. Its identity-card prefix
   list is not imported into the nine-character passport family.

4. **Historical nine-digit ordinary passport — SOURCED.** The Council of the
   EU's [PRADO DEU-AO-01005](https://www.consilium.europa.eu/prado/en/DEU-AO-01005/index.html)
   identifies the document as `REISEPASS`, category Passport, ordinary document,
   and calls it “European Union model with 9-digit serial number”. It dates first
   issue to 1 January 2004 and the last possible validity to 30 October 2015. The
   entry is compiled by German document experts. Together with the BMI's
   description of the prior numeric system, it qualifies the nine-digit numeric
   branch. These dates describe a generation, not a runtime expiry rule. Earlier
   printed formats, including historical presentations carrying an additional
   control digit, are not independently qualified by this type.

5. **O is not zero; MRZ controls remain separate — SOURCED.** The Foreign
   Office's [ELEFAND FAQ](https://www.auswaertiges-amt.de/de/reiseundsicherheit/2503234-2503234)
   states “wird bei Passnummern der Buchstabe „O“ nicht vergeben”. It separately
   identifies the passport number and the additional digit seen in the MRZ.
   The BMI 2011 example likewise labels the serial and serial-plus-check-digit
   separately. The type rejects O and rejects appended MRZ controls; it never
   runs ICAO 7-3-1 over a bare national number. Successful parsing cannot certify a
   complete MRZ or a passport. The independent [TD3 parser](travel-and-post.md#td3-passport-machine-readable-zones) is unchanged.

6. **Allocation and historical overlap — UNSOURCED residual acceptance.** The
   structural temporary rule does not enumerate the entire series-prefix space
   for every temporary official class. The parser therefore enforces the
   documented non-O series-letter envelope without inventing further prefix
   restrictions. This admits 25×10^7 temporary-shaped strings, many potentially
   unissued, and incidentally includes the documented child-passport shapes.
   The nine-digit historical branch admits 10^9 strings; the alphanumeric branch
   admits 6×27^8 strings. There is no allocation table, office lookup, forbidden
   sequence filter or all-zero prohibition. These are accepted representations,
   not assertions that every combination has been issued. Current policy
   restrictions are not imposed retroactively on an unknown generation.

7. **Evidence and open reality risk.** The BMI value `C01X0006H` is expressly an
   illustrative example. Other tests use independent constructions from the
   above grammar; none is copied from a holder or real-passport dataset. No
   public personal existence oracle, government validation request or issued
   population is used. Broader historical coverage and issued-number false
   negatives remain an open issued-example risk; a specimen and source texts do not prove
   their absence.

**Faker and sensitive-data boundary.**

The synthetic Faker deliberately emits a narrow current-alphabet subset: one
uniform draw from C, F, G, H, J, K followed by eight independent digits 1–9. It thus
contains a digit and uses only a narrow numeric-body subset. It does
not generate temporary, child, historical numeric or zero-containing families.
The existing portable RNG supplies the seed contract; `now` is accepted and
ignored. Eight seed anchors were produced by an independent Python integer model
. Their builder is committed beside the tests.
Generation guarantees neither nonassignment, uniqueness nor a fictional holder;
a synthetic string can coincide with an issued number.

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.
Exceptions retain `[redacted]` and sensitive call parameters shield traces.
`value()`, `compact()` and explicit Raw formatting disclose the exact supplied
number. Application strings, reflection and third-party handling remain the
caller's responsibility. Typed framework fields support editing and persistence.

**Pinned JavaScript comparison.**

stdnum-js 1.16.0, commit `c9b0b954ba054297733b887f875b4fefd9f8b38b`, was inspected
from the existing SHA256-verified npm archive. Its DE module accepts the
C/F/G/H/J/K alphanumeric branch, optionally with an MRZ digit and trailing letter,
or A/B plus seven digits; it normalizes separators and checks an appended MRZ
digit. It does not define German issuing rules. The national API intentionally
omits that MRZ extension/normalization behavior and adds independently sourced
historical numeric and statutory temporary structural families.

<a id="de-postleitzahl-provenance"></a>

## German Postleitzahl

`de.postleitzahl` · `Stdnum\DE\Postleitzahl`

`de.postleitzahl` covers the unified German five-digit PLZ introduced on 1 July 1993. Deutsche Post’s account of the change describes it as a “reines Zahlensystem, welches aus fünf Ziffern besteht”. Its own examples include 53113 and 92627. The UPU sheet identifies the field as “Postcode”, specifies five digits and expressly excludes added D- and DE- country markers on mail. Delivery-district, post-office box, large-recipient and Packstation examples use the same width. **SOURCED** for five bare decimal positions. Earlier East/West and four-digit systems are outside this contract. [Deutsche Post, Stempel & Informationen 14/2023, p. 4](https://shop.deutschepost.de/MEDIA/PROD_ProductCatalog/Stempel_und_Info_Nr._14_2023_2023_14_Stempel_und_Information_21_06_2023.pdf) · [UPU Germany](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/deuEn.pdf)

Canonical text and presentation preserve all five ASCII digits. No case conversion, padding of input, subdivision or country inference applies. The source explains geographical allocation of the leading positions. Its examples and the postal directory do not establish an immutable list of valid assignments. Unallocated strings pass, including leading-zero combinations. The synthetic Faker draws 0–99999 and pads its output to five digits. Address and current PLZ membership need an independent lookup. [Deutsche Post postal routing data](https://www.deutschepost.de/de/d/deutsche-post-direkt/datafactory/download_postleitdaten.html)

<a id="de-svnr-provenance"></a>

## German statutory pension insurance number

`de.svnr` · `Stdnum\DE\Svnr`

**Encoded fields.** `areaCode(): string` returns two digits for the issuing pension carrier area. `dateCode(): string` returns all six date positions, including administrative substitutions. Under [VKVV §2][source-3] “Die Bereichsnummer des vergebenden Rentenversicherungsträgers” occupies positions 1–2 and the ordinary birth fragment “die Stellen drei bis acht”. Neither code establishes geography, a century or an exact age. Paragraphs 4–6 define the birth-name initial, serial and control. Read them with `nameInitial(): string` at position 9, `serialNumber(): string` at 10–11 and `checkDigit(): string` at 12. The encoded letter cannot recover the original spelling, and the serial does not establish a current sex.

**PARTIAL.** `de.svnr` (`Stdnum\DE\Svnr`, Person) covers the permanent Versicherungsnummer, also called Sozialversicherungsnummer or Rentenversicherungsnummer. The Datenstelle der Rentenversicherung assigns it under SGB VI §147. The statute introduces its components with “Die Versicherungsnummer einer Person setzt sich zusammen aus”. The health insurer membership number, interim exchange reference, tax ID and local tax-office reference each identify something else. [SGB VI §147](https://www.gesetze-im-internet.de/sgb_6/__147.html)

- **Representation.** **SOURCED.** VKVV §2 specifies the two area digits, six date positions, one initial, two serial digits and final check digit. The initial is an uppercase ASCII letter after conversion at assignment. The input retains that letter and every decimal zero. The parser accepts compact text, or the 2–6–1–3 and 2–6–1–2–1 space groupings illustrated by DRV. Arbitrary punctuation and lowercase transcriptions fail. [VKVV §2][source-3], [DRV FAQ](https://www.deutsche-rentenversicherung.de/DRV/DE/Rente/Allgemeine-Informationen/Wissenswertes-zur-Rente/FAQs/Versicherung/Versicherungsunterlagen_liste.html), [DRV glossary](https://www.deutsche-rentenversicherung.de/SharedDocs/Glossareintraege/DE/V/versicherungsnummer.html).

- **Permanent area numbers.** **SOURCED.** DSME084 and DSME085, effective 1 January 2026, identify 02–04, 08–21, 23–26, 28–29, 38–39, 42–44, 48–61, 63–66, 68–69, 78–82 and 89. The Bundesagentur's VSNR field lists these series. The DSME also transports 40 exclusively for messages between the ZfA and the pension authority. The VKVV annex assigns that area to the separate Zulagenummer. The standalone permanent-number profile excludes 40 and interim series. Historical issues outside this documented set could fail. [DSME pp. 10–11](https://www.gkv-datenaustausch.de/media/dokumente/arbeitgeber/deuev/fehlerpruefungsverfahren_1/datensatzbeschreibungen/DSME_20250716.pdf), [VKVV annex](https://www.gesetze-im-internet.de/vkvv/anlage.html), [BA specification, DSNE084](https://www.arbeitsagentur.de/datei/nebeneinkommensbescheinigung-ab-01-01-2025_ba050281.pdf).

- **Check digit.** **SOURCED.** VKVV §2(6) places the verifier last, “Die zwölfte Stelle, die Prüfziffer”. Replace A–Z with 01–26. Multiply the twelve resulting decimal positions by 2, 1, 2, 5, 7, 1, 2, 1, 2, 1, 2, 1. Add the decimal digits of every product and take the sum modulo ten. The independent DRV training illustration in figure 14 satisfies the statute. The FAQ and glossary illustrate spelling, but their printed verifiers disagree with the calculation. [VKVV §2(6)][source-3], [DRV training text 3, p. 72](https://www.deutsche-rentenversicherung.de/SharedDocs/Downloads/DE/Fachliteratur_Kommentare_Gesetzestexte/Studientexte/Verfahrensrecht/03_beitrags_und_meldeverfahren.pdf?__blob=publicationFile&v=8).

- **Date fields.** **SOURCED** for ordinary DDMMYY, offsets in exhausted series, unknown month 00 and historical day 00 before 2005. **UNSOURCED** for an exhaustive rejecting calendar across every issuance period, `de-svnr-administrative-dates`. The six positions remain numeric. An impossible date can pass. No century, date of birth, original name or current sex is returned. [VKVV §2(3)–(5)][source-3], [joint reporting circular of 17 June 2026, §§3.1.1.2–5](https://rvrecht.deutsche-rentenversicherung.de/SharedDocs/rvRecht/05_Normen_und_Vertraege/10_Rundschreiben_SpV/50_meldeverfahren/gem_rs_meldeverf.pdf?__blob=publicationFile&v=10).

The constructive Faker fixes area 13, date digits 010180 and initial A, then makes one portable draw for serial 00–99 and computes the statutory control. The choice of fixed fields is library policy. VKVV qualifies the serial and check, and DRV figure 14 illustrates area 13. Seed 42 yields `13010180A602`. The reference clock is ignored. This subset can collide with an actual insurance number. No nonassignment or QA reservation is promised.

The 2027 DSME is corroborative only. The cited 2026 DSME was read through its indexed official PDF. Direct acquisition of its bytes timed out. The parser checks structure locally. Issuance, account continuity, benefit status and holder identity require different evidence. No personal existence oracle was used and the issuing population remains an open reality-test gap. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical access uses the standard sensitive-value contract.

<a id="de-steuernummer-provenance"></a>

## German Steuernummer in the federal ELSTER representation

`de.steuernummer` · `Stdnum\DE\Steuernummer`

**Federal fields.** `taxOfficeNumber(): string` returns the four-digit
Bundesfinanzamtsnummer. `checkDigit(): string` returns the last digit as
supplied, even under the default structural policy. Reading it does not
perform the optional checksum test.

`districtNumber(): ?string` and `distinguishingNumber(): ?string` read
the seven digits after the fixed zero. [ELSTER §3, 2 September 2026][source-2]
distinguishes “FFFF0BBBUUUUP” from “FFFF0BBBBUUUP”. Applying the
[official federal layouts](https://www.elster.de/eportal/helpGlobal?themaGlobal=wo_ist_meine_steuernummer)
gives the following split under either validation policy.

| Federal prefix | District digits | Distinguishing digits |
| --- | --- | --- |
| 5 | 4 | 3 |
| 1, 21–24, 26–28, 3, 4, 9 | 3 | 4 |
| Other | null | null |

For example, the table 4-1 training number
`Steuernummer::parse('2497012301233')->distinguishingNumber()` yields
`'0123'`. Prefixes can share a layout across Länder. An office can have
a known field layout even when no checksum procedure is available.
These readings identify no current office or taxpayer.

**PARTIAL.** A local Finanzamt assigns a Steuernummer to a tax case. A taxpayer may have several, or receive a new number after moving. `de.steuernummer` (`Stdnum\DE\Steuernummer`, Tax) models its nationwide ELSTER representation. The eleven-digit personal IdNr, USt-IdNr and property-tax Aktenzeichen have independent identities. ELSTER distinguishes the tax number on an assessment from its federal representation. [ELSTER identity and state schemas](https://www.elster.de/eportal/helpGlobal?themaGlobal=wo_ist_meine_steuernummer), [ELSTER technical specification, 2 September 2026, §§2–4][source-2]

- **Canonical federal text.** **SOURCED.** The specification identifies the field in §3, “Steuernummer im ELSTER-Steuernummerformat”, and states in §5 “Die 5. Stelle der Steuernummer im ELSTER-Steuernummerformat muss per Definition immer 0 sein.” Accept thirteen ASCII digits. The first four denote the federal office, followed by zero, district, distinguishing number and one check digit. NRW splits the two middle fields 4+3, the other Länder 3+4. Every zero is retained.

- **State forms and migration.** **SOURCED.** Table 4-1 illustrates the same printed `198/815/08152` for three separate federal test numbers in Bavaria, Sachsen-Anhalt and Thüringen. Bavaria can omit the office on letters, Hessen's leading zero can disappear in transcription, and Berlin now prints previously omitted digits. §4 gives older forms with a separately slashed final digit in Rheinland-Pfalz and spaces in Schleswig-Holstein. These local spellings need additional context. They are outside the single-string federal representation. No state or office is inferred.

- **September 2026 controls.** **SOURCED.** Sections 6–7 describe three method families. In Rheinland-Pfalz, the “modified 11” method uses decimal product digit sums and a complement to ten. In Baden-Württemberg, Hessen and Schleswig-Holstein the method adds descending offsets, keeps the units digit, multiplies by the corresponding power of two and repeatedly sums digits before the final decimal complement. The eleven-method states use a weighted mod-11 complement except NRW, which takes the residue itself. A result of ten is unissuable. Section 6.6.3 sets state coefficients. Section 7.2 selects Berlin A/B by office and district, including special ranges for Neukölln and Spandau.

- **Historical controls and routing.** **UNSOURCED** as a single rejecting check for all issuance dates, `de-steuernummer-historical-controls`. In the change log Bavaria retired its previous two-method on 6 October 2009. Saarland adopted the Bavarian system. Office mergers, closures and changes to Berlin's office procedures matter. The manual's office list is delivered separately and can vary by ERiC release. The validator performs no active-office, district eligibility, tax filing or assignment lookup.

The table refers to the numbered sections in the [Bayerisches Landesamt für Steuern technical specification][source-2]. [ELSTER's Länder table](https://www.elster.de/eportal/helpGlobal?themaGlobal=wo_ist_meine_steuernummer) documents the printed groupings and federal prefixes.

The default `SteuernummerPolicy::Structural` checks width, digits and the fifth-position zero. It can accept a wrong check digit or an unknown office. Callers with a federal number and a known applicable version can opt into `SteuernummerPolicy::Elster2026Checksum` on the constructor, `parse`, `tryParse`, `check` or `isValid`. That option applies the documented checksum procedures only. An office prefix with no qualified procedure returns `InvalidComponent`. A failed or unrepresentable control returns `InvalidChecksum`. A retired number can fail the modern policy. Section 5 also contains filing-specific office and district restrictions that neither policy claims to test. Detection uses the structural default.

Table 4-1 supplies 19 published training/test-office examples covering all sixteen Länder. The Faker draws once from sixteen complete examples, the first per Land in table order. Seed 42 yields `5400081508159`. The reference clock is ignored. ELSTER prescribes a test marker for test submissions. No numbers or requests were sent to ELSTER. The published examples exercise all sixteen Länder, including Berlin B. The district switches and Berlin A have independent synthetic arithmetic vectors. Issued-population testing of these branches remains open because no taxpayer register was queried. They establish neither taxpayer identity nor status nor acceptance by an ERiC deployment. String conversion and JSON return canonical text. Select the masked format for display.

The published table also lists Nürnberg (9296) and two additional NRW offices (5500 and 5600). They are outside the sixteen-entry generation domain.

### Converting a Steuernummer

Use the following methods on `Stdnum\DE\Steuernummer`. Supply the
two-letter Land abbreviation in uppercase. The API uses the subdivision part
of [ISO 3166-2:DE](https://www.iso.org/obp/ui/#iso:code:3166:DE), for example
`BY` from `DE-BY`. The [German federal abbreviation table, p. 13](https://www.bundesregierung.de/resource/blob/974430/464174/698c978dd5e36d1b50ef368ea7b1bff2/2016-06-16-bildungsbericht-data.pdf?download=1#page=13)
also lists these Land codes. The number on its own can be ambiguous. ELSTER table 4-1
gives `198/815/08152` for three different federal test numbers.

| Operation | Representation |
| --- | --- |
| `toLandFormat(string $land): ?string` | The standard three slash-separated groups for the Land. |
| `tryFromLandFormat(string $value, string $land, SteuernummerPolicy $policy = SteuernummerPolicy::Structural, ?string $taxOfficeNumber = null): ?self` | The standard form or one of the notice layouts below. Supply the complete four-digit federal office if it is missing from a Bavarian notice. If provided, it must agree with the number. |
| `toCbcrFormat(string $land): ?string` | Twelve digits for the BZSt Country-by-Country Reporting representation, retaining the entire federal office and omitting only the fixed fifth-position zero. |
| `tryFromCbcrFormat(string $value, string $land, SteuernummerPolicy $policy = SteuernummerPolicy::Structural): ?self` | Twelve digits or the corresponding groups in the BZSt table, separated by slashes. Restores the fixed zero. |

These methods return `null` for an unknown Land or incompatible layout.
Both factories return `null` if the federal result fails the chosen policy.
All digits are ASCII. No check digit is recalculated. The ordinary parser
still accepts only the federal representation.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\DE\Steuernummer;
use Stdnum\DE\SteuernummerPolicy;

// ELSTER table 4-1 training offices in Bavaria and Sachsen-Anhalt.
$by = Steuernummer::tryFromLandFormat('198/815/08152', 'BY');
$st = Steuernummer::tryFromLandFormat('198/815/08152', 'ST');
echo $by?->compact(), PHP_EOL; // 9198081508152
echo $st?->compact(), PHP_EOL; // 3198081508152
var_dump($by?->toLandFormat('ST')); // NULL

$cbcr = Steuernummer::tryFromCbcrFormat('9198/815/08152', 'BY', SteuernummerPolicy::Elster2026Checksum);
echo $cbcr?->toLandFormat('BY'), PHP_EOL; // 198/815/08152
echo $cbcr?->toCbcrFormat('BY'), PHP_EOL; // 919881508152
var_dump(Steuernummer::tryFromLandFormat('815/08152', 'BY', taxOfficeNumber: '9198')?->compact() === $by?->compact()); // bool(true)
```

**SOURCED layouts.** ELSTER's [Aufbau einer Steuernummer](https://www.elster.de/eportal/helpGlobal?themaGlobal=wo_ist_meine_steuernummer)
links the “Standardschema der Länder” to the “Vereinheitlichtes Bundesschema”.
The [BZSt CRS manual, part 4 v2.6, §5, pp. 84–85](https://karriere.bzst.de/SharedDocs/Downloads/DE/CRS/KHB/crs_khb_teil_4_ab_20210101.pdf?__blob=publicationFile&v=16#page=84)
specifies the “Aufbau der 13-stelligen Steuernummer”, including the more
specific office prefixes where ELSTER shows a shared layout. The
[BZSt CbCR table, Übersicht 12-stellige Steuernummer](https://bzst.de/DE/Unternehmen/Intern_Informationsaustausch/CountryByCountryReporting/ElektronischeDatenuebermittlung/elektronische_Datenuebermittlung.html)
shows the twelve digits in slash-separated groups. `tryFromCbcrFormat()`
accepts those groups or a compact string. `toCbcrFormat()` always returns
twelve digits without slashes on success. This compact form is a library
choice. Check the filing schema separately before submitting a report.

| Land | Required federal office prefix | Land office group |
| --- | --- | --- |
| BW, BE, HB, HH, NI, RP, SH | 28, 11, 24, 22, 23, 27, 21 respectively | Last two office digits |
| HE | 26 | Zero and last two office digits |
| BY, NW | 9, 5 respectively | Last three office digits |
| BB, MV, SL, SN, ST, TH | 30, 40, 10, 32, 31, 41 respectively | Last three office digits, including any leading zero |

The Land and CbCR groups after the office follow the district split above.
For NW the second and third groups each contain four digits. Elsewhere
they contain three and five. The last digit is always the supplied control.

[ELSTER §4, table 4-1 and notes on pp. 12–13][source-2] also documents
BW with the office and district joined, HB and HE with spaces, the earlier
SH space grouping and RP with a slash before the final digit. The Land
factory accepts these exact alternatives and the Bavarian two-group
remainder with an explicit office. Output always uses the complete Land
standard, so preserve the original notice if its punctuation matters.
Keep Hessen's leading zero even when a transcription omitted it.
Older incomplete Berlin forms, arbitrary separators and other historical
office allocations lie outside this conversion profile. A compatible
office prefix establishes no office assignment.

<a id="de-wkn-provenance"></a>

## German Wertpapierkennnummer

`de.wkn` · `Stdnum\DE\Wkn`

Primary sources reviewed on 12 November 2026:

- **SOURCED — exact identity and grammar.** WM Datenservice's
  [formation rules](https://www.wmdatenservice.com/wp-content/uploads/2022/10/Vergaberegeln_WKN.pdf),
  headed *Struktur und Aufbau der deutschen Wertpapier-Kenn-Nummer (WKN)*,
  July 2012, p1: “Die Struktur der 6-stelligen WKN ist seit 2003
  alpha-numerisch; die ausschließlich numerischen WKN sind weiterhin gültig.”
  It excludes I/O and states: “Buchstaben werden ausschließlich versal
  dargestellt.” This is the national WKN, allocated alongside the separate
  ISIN by WM. SHA256:
  `b3cfeb0a900c5f11837998a3d5d15fd13cd5faa00dd701500603854602b4728b`.
  It is a still-accessible historical formation document; availability alone
  does not establish a newly revised edition.
- **SOURCED — current corroboration and specimens.** WM's
  [custom WKN page](https://www.wmdatenservice.com/de/wkn-isin/wunsch-wkn/)
  explicitly identifies the field: “Die WKN ist 6-stellig und kennzeichnet
  Ihr Wertpapier in Deutschland.” It names A–Z/0–9 excluding I/O, resolving
  any ambiguity in the older PDF's reference to the German alphabet.
  It publishes TUAG50, ENER6Y, LED400, BEAU7Y, RENK73 and TKMS00 as customer
  examples. Its metadata records publication 2 September 2025 and modification
  2 November 2026. The
  [70-year retrospective](https://www.wmdatenservice.com/de/news/70-jahre-wkn-entwicklung-und-bedeutung-fuer-den-finanzmarkt/),
  published 5 November 2025, modified 2 November 2026, confirms the 1955 origin,
  abandonment of rigid numeric ranges around 2000, uppercase alphanumeric
  issuance from July 2003 and the example PAG911. Metadata dates are page
  dates, not new effective dates for identifier formation.
- **SOURCED — no WKN control digit.** The complete six-position formation
  diagrams in the PDF allocate every position to the code, with no seventh
  control or reserved final check position. The current
  [WKN/ISIN overview](https://www.wmdatenservice.com/de/wkn-isin/)
  separately describes the ISIN control following its six-character WKN
  component. No ISIN algorithm is imported into WKN. All 34 allowed characters
  can occupy the last position; detection advertises no corroboration facet.
- **Presentation policy.** Fixed-width canonical input is the source's
  uppercase form; no source is used to justify lowercase folding, whitespace
  deletion, separators or an added WKN label. Raw is identity; Masked hides all
  six characters. Non-ASCII/non-alphanumeric/excluded letters are format errors;
  otherwise wrong width is `InvalidLength`. The original input bound takes
  precedence. These representation decisions infer no issuer or instrument.
- **UNSOURCED — deliberate broad acceptance (`de-wkn-allocation-unchecked`).** The 2012 PDF's allocation patterns place
  a first digit within positions 1–5. The current custom-request page requires
  letters in positions 1–2, a digit in positions 3–5, no prohibited pattern and
  availability. These are issuance/request conditions; the local parser does
  not determine eligibility or carry a licensed allocation table. It accepts
  all `34^6 = 1,544,804,416` lexical values. Relative to the PDF's enumerated
  digit-position patterns, this admits an additional
  `24^5 × 34 = 270,729,216` values with five initial letters. Their allocation
  status is unverified. Other reserved, unavailable or unassigned values also
  pass; this is a false-positive exposure, not an unqualified validity claim.
- **Facets and reality limit.** WM's
  [overview](https://www.wmdatenservice.com/en/wkn-isin/) identifies the German
  numbering agency and securities purpose; the underlying instrument need not
  be German. Seven issuer-published examples exercise the rejecting grammar
  without downloading an instrument dataset. Historical numeric and broader
  lexical fixtures are independently constructed, not claimed issued. No
  authenticated register or live existence lookup was used. Exhaustive issued
  and historical-population coverage remains an open issued-example risk; no universal
  absence of false negatives is asserted.

**Generation**

**SOURCE_CONSTRAINED, lexical evidence only.** Choose one decimal digit followed
by five characters from the 34-character alphabet. This lies in WM's standard
`nxxxxx` formation pattern and samples `10 × 34^5 = 454,354,240` structural
values. It neither models a current issuer series nor checks blocked patterns.
Six existing portable RNG draws retain uint32 seed equivalence, explicit-seed
global MT isolation and the single omitted-seed MT draw. `now` is ignored.
Independent fixtures cover every allowed character at all positions, all seven
public specimens, numeric boundaries, deliberate broad acceptance and 72 seeds.
Faker/validator agreement is not the acceptance oracle.

**Licensing and scope.**

The formation PDF assigns instrument allocation solely to WM. The current
request page distinguishes formal checks, availability and actual assignment.
WM's [imprint](https://www.wmdatenservice.com/de/impressum/) describes web content
as nonbinding marketing material and disclaims completeness/currency. No general
WKN database redistribution licence was obtained or inferred from public access;
product-specific terms for unrelated WM datasets do not establish WKN rights.
Only minimal attributed public specimens and original synthetic fixtures are
retained. No protected full specification or proprietary instrument dataset is
copied or distributed. Parsing/generation grants no licence, registration,
assignment or lookup entitlement; generated values can coincide with issued
codes and promise no uniqueness, nonassignment or real-instrument identity.
No synthetic value is submitted to a registration or lookup service.

The pinned Python `de.wkn` mapping denotes this identifier only; normalization
or conversion parity is not claimed. External libraries are comparison oracles,
not the source of the formation rules.

<a id="de-widnr-provenance"></a>

## German Wirtschafts-Identifikationsnummer

`de.w_idnr` · `Stdnum\DE\WIdNr`

**Economic actor and activity fields.** `baseNumber(): string` returns
`DE` and all nine base digits. `activityDiscriminator(): ?string` returns
the five supplied digits for an activity, business or permanent establishment,
or null on the base alone. For example, `WIdNr::parse('DE000000097-00000')`
returns `'00000'` from the second method. Neither that value nor any other
five digits establish an allocation. Compact and printed forms have the same
readings under WIdV §1 and AO §139c(5a) below. These fields do not establish VAT registration.
`toVatCandidate()` discards the activity discriminator and checks the base
as a German VAT number. It returns `null` if that check fails.

Uppercase DE and nine digits, alone or with a five-digit discriminator in compact or hyphenated form.

**PARTIAL.** BZSt identifies economically active natural persons, legal persons and associations for tax and administrative procedures under §§139a and 139c AO. It can append a distinct discriminator for an activity, business or permanent establishment. WIdV §1(1) names the “Wirtschafts-Identifikationsnummer nach § 139c der Abgabenordnung” and specifies “Großbuchstaben „DE“ und daran anschließend neun Ziffern”. The identifier began on 24 October 2024. A VAT identification number issued by 30 November 2024 was assigned as the W-IdNr base under §1(2). Other economic actors receive an independent assignment. This contract makes no statement about intra-EU VAT registration. [WIdV §1](https://www.gesetze-im-internet.de/widv/__1.html), [AO §139a][source-1], [AO §139c](https://www.gesetze-im-internet.de/ao_1977/__139c.html)

- **Base and discriminator.** **SOURCED.** Preserve the uppercase DE and all nine decimal positions of the economic actor's base. Where the activity is specified, §139c(5a) requires “ein fünfstelliges Unterscheidungsmerkmal”. The official illustration is `DE123456789-00001`. BZSt's FSAK communication manual specifies an unhyphenated, sixteen-character WID field. Accept complete compact and printed forms. Canonical text retains every discriminator digit provided, with the hyphen available through separated presentation. A base alone carries no activity information. [AO §139c(5a)](https://www.gesetze-im-internet.de/ao_1977/__139c.html), [BZSt FAQ][source-6], [BZSt FSAK communication manual, WID field](https://www.bzst.de/SharedDocs/Downloads/DE/Handbuecher/fsak_khb_ELMA_ab20240401.pdf?__blob=publicationFile&v=5).

- **Activity allocations.** **SOURCED** for initial allocation of 00001. BZSt's August 2026 FAQ reports the next recipient phase from Q4 2026 and expects additional activity discriminators from Q4 2027. **UNSOURCED** for any further universally rejecting allocation table. Any five digits pass the structural check. Zero, future or otherwise unallocated values can pass. No natural-person, company, establishment or activity classification follows. [WIdV §1(5)](https://www.gesetze-im-internet.de/widv/__1.html), [BZSt rollout FAQ][source-6].

- **Base control.** **SOURCED** for the existence of a terminal check digit in the base under §139a(1). **UNSOURCED** for a standalone authority-published equation for all W-IdNr bases. The official FAQ's illustrative base fails the arithmetic used by DE VAT. Checksum-invalid or unassigned bases therefore pass the lexical profile. The existing VAT contract keeps its own reasons, including its related-class diagnostic for certain extended inputs. [AO §139a][source-1], [BZSt FAQ][source-6].

A W-IdNr may identify an individual taxpayer. String conversion and JSON return canonical text. Select the masked format for display. BZSt's illustrative base and discriminator supply lexical examples only. No reusable test population, allocation-safe generation rule or independent holder verification was established. Original publications remain outside the MIT package.

**Native generation.**

DE, nine decimal base positions and the initial activity discriminator 00001 in compact form. Draw 0–999999999 once and pad to nine places between the two literals. The ninth base digit is an opaque control. The sample establishes neither an activity allocation nor VAT registration. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.gesetze-im-internet.de/ao_1977/__139a.html
[source-2]: https://download.elster.de/download/schnittstellen/Pruefung_der_Steuer_und_Steueridentifikatsnummer.pdf
[source-3]: https://www.gesetze-im-internet.de/vkvv/__2.html
[source-4]: https://niederlande.diplo.de/resource/blob/1435838/56209f41e8eadadd019d8dc0fba393c8/seriennummer-pa-data.pdf
[source-5]: https://xeinkauf.de/app/uploads/2022/11/Leitweg-ID-Formatspezifikation-v2-0-2-1.pdf
[source-6]: https://bzst.de/DE/Unternehmen/Identifikationsnummern/Wirtschafts-Identifikationsnummer/FAQ/faq_widnr.html
