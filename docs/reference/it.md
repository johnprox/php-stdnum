# Italy

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [IT Codice Fiscale](#it-codice-fiscale-provenance)
- [IT Partita IVA](#it-partita-iva-provenance)
- [Italian codice di avviamento postale](#it-cap-provenance)
- [Italian human-medicine package AIC](#it-aic-provenance)
- [Italian passport numbers: ordinary-book lexical families](#it-passport-provenance)

<a id="it-codice-fiscale-provenance"></a>

## IT Codice Fiscale

`it.codice_fiscale` · `Stdnum\IT\CodiceFiscale\CodiceFiscale`

16-character statutory personal code, including supported omocodia substitutions,date/Belfiore lookup and control letter.

**Generation.** Complete date 2000..2099; artificial CVCVCV surname/name consonants; sex day offset; fixed H501; ordinary control.

**Birthplace names.** `getPlaceOfBirth()` reads the name from the bundled Belfiore
snapshot. Vallecrosia became Vallecrosia al mare on 14 May 2026 and retained
code `L599`. The getter returns `VALLECROSIA AL MARE` for that code, including
for births before the rename. [Liguria Regional Law 1/2026, art. 1](https://lrv.regione.liguria.it/liguriass_prod/articolo?pr=idx%2C0%3Bartic%2C1%3Barticparziale%2C0&urndoc=urn%3Anir%3Aregione.liguria%3Alegge%3A2026-04-24%3B1) · [Agenzia delle Entrate Resolution 19/2026](https://www.agenziaentrate.gov.it/portale/documents/20143/9978562/Risoluzione+n+19+cambio+denominazione+VALLECROSIA_L599+del+15+maggio+2026.pdf/e0768b3e-3e55-d734-7588-cc80c3aff16b)

### Validation rules

- Whitespace is stripped and the value upper-cased before any check (hyphens and other punctuation are not stripped and fail the alphabet check). **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and contain only A-Z and 0-9, else InvalidFormat (checked before length). **Sourced**.
- Length: exactly 16 characters, else InvalidLength. **Sourced**.
- Letter positions: positions 1-6 (surname and name letters), 12 (Belfiore letter) and 16 (control character) must be letters A-Z, else InvalidFormat. **Sourced**.
- Numeric positions: positions 7-8 (year), 10-11 (day) and 13-15 (Belfiore digits) must each be a digit or an omocodia substitute letter L M N P Q R S T U V (0-9), else InvalidFormat. **Sourced**.
- Month letter: position 9 must be one of A B C D E H L M P R S T (January to December), else InvalidFormat. **Sourced**.
- Control character: position 16 must equal the letter A-Z indexed by (sum over positions 1-15 of the odd-position table value at odd 1-indexed positions and the plain value at even positions) mod 26, digits and letters sharing one value space, else InvalidChecksum. **Sourced**.
- Birth date: after reversing omocodia, the day field is 01-31 (male) or 41-71 (female, day + 40), the month comes from the month letter, and the triple must be a real calendar date, else InvalidDate. **Sourced**.
- Century: the two-digit year carries no century; it is read as 2000+YY when that is a real date not after the reference date, else 1900+YY. The choice never rejects a value; centuryIsInferred is always true and `getBirthDateCandidates()` lists only valid 20YY and 19YY readings through the reference date. It omits earlier centuries, so even one result cannot establish an exact date. Use `encodedSex()` for the shared marker and `getSex()` for the Italian enum. **Corroborated**.
- future birth date policy: a decoded birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- NOT enforced: membership of the Belfiore place code (positions 12-15) in the bundled place table is not a validity gate -- an absent code is accepted with placeOfBirth null and no RegionTable corroboration. **No separate grade**.

**Rule sources**

- D.M. 23 dicembre 1976, Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria (Gazzetta Ufficiale), the citation of record for the algorithm — D.M. 23 dicembre 1976. «Italian **Codice Fiscale** (personal 16-character fiscal code)»
- D.M. 23 dicembre 1976, Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria (Gazzetta Ufficiale), the citation of record for the algorithm (omocodia substitution map) — D.M. 23 dicembre 1976.
- D.M. 23 dicembre 1976, Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria (Gazzetta Ufficiale), the citation of record for the algorithm (month-letter table, art. 5) — D.M. 23 dicembre 1976.
- D.M. 23 dicembre 1976, Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria (Gazzetta Ufficiale), the citation of record for the algorithm, art. 7 (control-character tables) — D.M. 23 dicembre 1976.
- D.M. 23 dicembre 1976, Sistemi di codificazione dei soggetti da iscrivere all'anagrafe tributaria (Gazzetta Ufficiale), the citation of record for the algorithm (day+40 female offset, month letters) — D.M. 23 dicembre 1976.
- D.M. 23 December 1976, Art. 5 (the year as tens and units digits only), as quoted in Deterministic generation and time — D.M. 23 dicembre 1976. «There is no century in a codice fiscale.»
- Agenzia delle Entrate, Tabella dei codici catastali (T4), and ISTAT report 469 Storico Paesi esteri — Agenzia delle Entrate; ISTAT.

### Issuance and scope

**Identifier `IT.CF-PF` — Codice fiscale.**

- **Issuing authority:** Agenzia delle Entrate (Italian Revenue Agency); registered in the Anagrafe tributaria
- **English name:** Tax code (natural persons)
- **Structure as published:** 16 alphanumeric characters. NOTE: the structure is NOT restated here from a source read for this record — see residuals.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S1`). «IT-TIN (Codice fiscale) can be found on: - In case of people entitled to the services of Italian Health System TIN is showed on the personal Health card/Tax identification number (tessera sanitaria/codice fiscale)».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S1`). «IT-TIN (Codice fiscale) can be found on: … TIN may be found also on Electronic Identity Card, on residence permit and on National Service Card.».
- **Vat** — distinct identifier, not declared (`S3`).
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Italy — Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/italy-tin.pdf). OECD (jurisdiction-supplied by Italy). Current, accessed 2026-07-23. `S1`. «IT-TIN (Codice fiscale) can be found on: - In case of people entitled to the services of Italian Health System TIN is showed on the personal Health card/Tax identification number (tessera sanitaria/codice fiscale)»

- [Schede — Codice fiscale Modello AA5/6 — Che cos'è](https://www.agenziaentrate.gov.it/portale/schede/istanze/codice-fiscale-modello-aa5_6/scheda-info-cf-aa5_6). Agenzia delle Entrate (Italy). Current, accessed 2026-07-23. `S2`. «Il codice fiscale dei soggetti diversi dalle persone fisiche è formato da 11 caratteri numerici …»

- [Carta dei servizi — 1 Area identificazione del contribuente, 1.2 Partita IVA][source-1]. Agenzia delle Entrate (Italy). Current, accessed 2026-07-23. `S3`. «La partita IVA è un codice di 11 cifre che identifica univocamente gli operatori che intendono svolgere un'attività economica nel territorio dello Stato.»

- **Provisional numeric codice fiscale** (`it-provisional-cf`). The Agenzia delle Entrate can issue an eleven-digit provisional code to a natural person. `it.codice_fiscale` requires the sixteen-character alphanumeric form and reports `InvalidLength` for eleven digits. The width alone cannot distinguish the provisional code from a Partita IVA.

**Open questions**

- IT codice fiscale: omocodia substitutions in any order are accepted (known limitation)

**Ordinary artificial-name generation.**

`fake(?DateTimeImmutable $birthDate=null, ?string $sex=null, ?int $seed=null,
?DateTimeImmutable $now=null)` generates a deliberately narrow ordinary
non-omocodia subset. It constructs two implicit artificial names of the form
`C A C A C A`, with each consonant independently drawn from
`BCDFGHLMNPQRSTVZ`. Each name contains exactly three consonants, so both
surname and given-name fields are their first three consonants in order.
For example, constructed `BACADA`/`FAGAHA` correspond to `BCD`/`FGH`. There is no
caller-supplied name, transliteration, name-length or place API. The internal
construction is not a general encoder for names supplied by an application.

The fresh [MEF D.M.23 December 1976 n 13813](https://def.finanze.it/DocTribFrontend/getAttoNormativoDetail.do?ACTION=getArticolo&id={8D93A450-E5FE-47FC-A6F0-F938769051BF}&codiceOrdinamento=200000200000000&articolo=Articolo%202)
retrieval gives one version of each article, in force since 13 January 1977.
Article 2 explicitly names “Numero di codice fiscale delle persone fisiche”
and fixes sixteen alphanumeric characters. Article 3 supplies the surname
conversion; article 4 supplies given-name conversion, including first/third/
fourth consonants when there are at least four. Generation uses exactly three,
so it does not implement or claim that broader branch. Article 5 supplies YY,
all twelve month letters, female day+40 and the source of place codes; article 7
supplies both complete position-parity control tables. These formation rules
are **SOURCED** for the precise generated subset, independently of the existing
parser. Article 6’s rightward omocodia rule was also read; omocodia generation
is excluded rather than guessed.

The fixed birthplace is `H501`/ROMA, freshly read from the Agenzia delle Entrate
[official T4 endpoint](https://www1.agenziaentrate.gov.it/servizi/codici/ricerca/VisualizzaTabella.php?ArcName=00T4),
filtered by the code letter `H`. Foreign/historical place tables and inferred
allocation timing are outside generation.

Complete input dates are restricted to 2000–2099 and clipped at `now`. This is
a generation policy that makes `getBirthDate()` preserve every accepted
explicit civil date exactly under the parser’s existing most-recent-nonfuture
century policy. The encoded YY still has no century and
`getBirthDateCandidates()` can include the 1900s reading. The narrow generation
domain does not upgrade century inference to an authority rule. A clock before
2000, an unsupported or future birth date, or a sex other than exactly `male`/
`female` refuses before the PRNG is created. Every construction is bounded.

Independent control tables and synthetic vectors precede implementation;
2000 seed cases cover all twelve months, sixteen consonants and 26 controls,
with explicit leap-day, century, sex, date-clock and parser round trips.
There is no public personal-existence check. Artificial names and constructed
numbers can collide with issued identities: no reservation, allocation,
non-allocation, uniqueness or nonexistent-holder assurance is made.

<a id="it-partita-iva-provenance"></a>

## IT Partita IVA

`it.partita_iva` · `Stdnum\IT\PartitaIva\PartitaIva`

11 national digits with implemented Luhn; no province/taxpayer allocation filter.

**Generation.** Ten decimal body digits and Luhn control.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'IT' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'IT' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat (checked before length). **Sourced**.
- Length: exactly 11 digits, else InvalidLength. **Sourced**.
- Check digit: the 11 digits must satisfy the standard Luhn mod-10 check (double every second digit from the right, casting out nines; total divisible by 10), else InvalidChecksum (`it-partitaiva-luhn-attachment`). **Corroborated**.
- NOT enforced: no component rule on the office code (positions 8-10, any three digits including 000) or the taxpayer number (positions 1-7, including 0000000; 00000000000 is Luhn-valid and accepted) (`it-partitaiva-office-code-unchecked`). **Unsourced**.

**Rule sources**

- [Agenzia delle Entrate, Carta dei servizi 1.2 Partita IVA][source-1] — Agenzia delle Entrate (Italy), retrieved 2026-07-23 (status: current). «La partita IVA è un codice di 11 cifre che identifica univocamente gli operatori che intendono svolgere un'attività economica nel territorio dello Stato.»
- [D.M. 23 dicembre 1976, Art. 8 (7 + 3 + 1 layout) and its Agenzia delle Entrate restatement; Agenzia delle Entrate, Carta dei servizi 1.2 Partita IVA][source-1] — Agenzia delle Entrate, retrieved 2026-07-23 (status: current). «Italian **Partita IVA** (11-digit VAT number)»
- ISO/IEC 7812-1, Annex B (the Luhn algorithm; originally H. P. Luhn, US Patent 2,950,048), as cited in it.partita_iva — ISO/IEC.

### Issuance and scope

**Identifier `IT.PIVA` — Partita IVA.**

- **Issuing authority:** Agenzia delle Entrate (Direttore provinciale or delegate is the service owner per S3)
- **English name:** VAT number
- **Structure as published:** 11 digits (S3). The Agenzia's own service page describes the first 7 as identifying the holder, the next 3 as the issuing office and the last as a control digit; the check-digit algorithm is not named in the documents read here — see residuals.

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S1`).
- **Tax** — ambiguous, not declared (`S3`). «modello AA7/10 - Domanda di attribuzione del numero di codice fiscale e dichiarazione di inizio attività, variazione dati o cessazione attività ai fini IVA per i soggetti diversi dalle persone fisiche».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S3`). «La partita IVA è un codice di 11 cifre che identifica univocamente gli operatori che intendono svolgere un'attività economica nel territorio dello Stato.».
- **Company** — ambiguous, not declared (`S3`). «I soggetti tenuti all'iscrizione nel Registro delle imprese o nel Registro delle notizie economiche e amministrative (REA) … I soggetti non tenuti all'iscrizione nel Registro delle imprese e al REA … I soggetti non residenti che intendono identificar …».

### Sources

- [Italy — Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/italy-tin.pdf). OECD (jurisdiction-supplied by Italy). Current, accessed 2026-07-23. `S1`. «IT-TIN (Codice fiscale) can be found on: …»

- [Carta dei servizi — 1 Area identificazione del contribuente, 1.2 Partita IVA][source-1]. Agenzia delle Entrate (Italy). Current, accessed 2026-07-23. `S3`. Exact quotation unverified.

- [Schede — Partita Iva Soggetti diversi da persone fisiche (AA7/10) — Normativa e prassi](https://www.agenziaentrate.gov.it/portale/schede/istanze/aa7_10/np-aa7_10). Agenzia delle Entrate (Italy). Current, accessed 2026-07-23. `S4`. «Approvazione delle istruzioni e delle specifiche tecniche per la compilazione del modello AA7/10, da utilizzare per la domanda di attribuzione del numero di codice fiscale e dichiarazioni di inizio attività, …»

### Related identifiers

- **`IT.CF-PNF` — Codice fiscale dei soggetti diversi dalle persone fisiche** (Agenzia delle Entrate). The authority issues it for: tax, company. ⚠ The quote behind tax does not name the identifier. Sources: [Agenzia delle Entrate (Italy)](https://www.agenziaentrate.gov.it/portale/schede/istanze/codice-fiscale-modello-aa5_6/scheda-info-cf-aa5_6).

**Open questions**

- IT: an entity's numeric codice fiscale is accepted as a Partita IVA (known limitation)

Italian Ministry of Finance decree 23 December 1976, article 8, defines the eleven-digit numerical structure for provisional tax codes. The Agenzia delle Entrate AA7/10 instructions connect it to the Partita IVA. Article 9 provides for the non-personal codice fiscale with the structure from article 8. The agency itself publishes a number serving both purposes. [MEF legislation](https://def.finanze.it/DocTribFrontend/getAttoNormativoDetail.do?ACTION=getArticolo&id={8D93A450-E5FE-47FC-A6F0-F938769051BF}&codiceOrdinamento=200000800000000&articolo=Articolo%208) · [agenziaentrate.gov.it](https://www.agenziaentrate.gov.it/portale/documents/20143/274910/AA7_10+istruzioni_2025.pdf/9505f013-bbfd-c116-397e-6d10a583ed95) · [agenziaentrate.gov.it](https://www.agenziaentrate.gov.it/portale/web/guest/privacy)

<a id="it-cap-provenance"></a>

## Italian codice di avviamento postale

`it.cap` · `Stdnum\IT\Cap`

`it.cap` represents the five-character destination field administered by Poste Italiane. Its CAP description states “È un codice numerico composto da 5 cifre” and “Le cifre possono essere 0, 1, 5, 8 e 9” for the third position. The UPU’s “Postcode” field has five digits and prints 00122 in Rome. **SOURCED** for decimal width, significant initial zeros, contiguous presentation and the third-position alphabet. Both the leading two and trailing two positions preserve zeros. [Poste Italiane, CAP structure and updates](https://www.poste.it/cap) · [UPU, Italy](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/itaEn.pdf)

**Reality and territorial edges.** The municipality publishes 47521 in Cesena, confirming the current operator’s third digit 5. The older European Commission table omits that digit. The UPU records that San Marino uses the Italian system and lists 47890 among its locality codes. The Holy See prints SCV-00120 as its international designation. The five numeric positions in each case pass. Country designators, dated office membership and a destination-country inference are outside this scalar. Poste Italiane’s 2026 update allows previous assignments for a transition period. [City of Cesena](https://www.comune.cesena.fc.it/) · [EC national sheets, Italy](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3) · [UPU, San Marino](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/smrEn.pdf) · [Holy See, general information](https://www.vatican.va/roman_curia/secretariat_state/documents/informazione_generale/sp_ss_scv_info-generale_en.html)

**Generation and limits.** The source-constrained Faker draws two digits as one padded pair, the third from 01589 and another padded pair. Suffix meaning depends on the locality. Checking it without an address and dated assignments could reject a genuine CAP. Arbitrary accepted combinations can remain unallocated.

<a id="it-aic-provenance"></a>

## Italian human-medicine package AIC

`it.aic` · `Stdnum\IT\Aic`

**PASS for the qualified human-medicine package code.** The Ministero della Salute decree of 6 March 2025, art. 2, defines the AIC as the number attributed by AIFA for marketing in Italy. The 20 May 2025 bollino specification names its field “Codice A.I.C. della confezione medicinale”. AIFA issues distinct AICs for pack presentations and parallel imports. The holder, European procedure reference, manufacturer, product GTIN, individual physical pack serial, batch number and expiry are separate fields. The Ministry's separate veterinary regime uses the AIC/NIN for a veterinary presentation. This contract covers AIFA human-medicine packages. [Ministry of Health, human-medicine labels](https://www.salute.gov.it/new/it/tema/tracciabilita-del-farmaco/bollini-dei-farmaci-uso-umano/), [veterinary package identification](https://www.salute.gov.it/new/it/tema/tracciabilita-del-farmaco/codice-identificativo-dei-farmaci-veterinari/). [6 March decree and Data Matrix annex](https://www.gazzettaufficiale.it/eli/gu/2025/04/10/84/sg/pdf), [AIFA parallel import procedure](https://www.aifa.gov.it/it/importazione-e-distribuzione-parallela)

- **Canonical decimal and OCR.** **SOURCED.** The 20 May 2025 annex, §3, specifies “nove cifre di cui la prima è la cifra zero e l’ultima una cifra di controllo”. Preserve all nine digits. The uppercase A before those digits in the OCR-A field is a field marker. Current Data Matrix application identifier 716 labels the same Italian AIC. Neither 716 nor other barcode framing belongs in the canonical text. [Bollino specification, printed pp. 22–23][source-2], [Data Matrix annex](https://www.gazzettaufficiale.it/eli/gu/2025/04/10/84/sg/pdf).

- **Terminal arithmetic.** **SOURCED.** Double positions 2, 4, 6 and 8 from the left, sum the decimal digits of each product and add positions 1, 3, 5 and 7. The terminal equals that sum modulo ten. The seven freely spelled decimal positions describe the coded payload, with no claim that AIFA allocated it. The serial on the physical pack has a different check. The August 2001 and May 2014 specifications document the same AIC arithmetic for their respective labels. [2001 annex](https://www.gazzettaufficiale.it/eli/gu/2001/11/20/270/sg/pdf), [2014 transitional annex](https://www.gazzettaufficiale.it/do/atto/serie_generale/caricaPdf?art.codiceRedazionale=14A05668&art.dataPubblicazioneGazzetta=2014-07-18&art.num=1&art.tiposerie=SG&cdimg=14A0566800200010110001&dgu=2014-07-18), [2025 annex §3][source-2].

- **Six-character base 32.** **SOURCED.** Table 1 maps values 0–31 in order to `0123456789BCDFGHJKLMNPQRSTUVWXYZ`. The whole checked decimal number converts by positional radix conversion. Accept exactly six uppercase barcode characters, including all-digit codes, and reject decoded values outside the leading-zero decimal domain. `AicFormat::Base32` prints six positions. The ministry's Code 39 start/stop bars are carrier framing. AIFA decision 25A06294 supplies independent decimal/barcode pairs including `051436018` / `1K1QHL`. [Bollino annex, table 1][source-2], [gazetted AIFA decision](https://www.gazzettaufficiale.it/atto/vediMenuHTML?atto.codiceRedazionale=25A06294&atto.dataPubblicazioneGazzetta=2025-11-27&tipoSerie=serie_generale&tipoVigenza=originario).

**Conflicting printed pairs.** Five of seven distinct decimal/barcode pairs in the [same Gazette issue, printed pp. 87–89][source-2] disagree with the prescribed table. For example, p. 87 pairs `051434013` with `1K3WTD`, which decodes to `051508012`. The converter follows Allegato B, table 1. Check conflicting package records independently before linking them.

The fixtures include published AIFA package pairs and independent constructed residues, alphabet near misses, numeric barcode strings and out-of-range conversions. The public package identifier follows ordinary product disclosure. Native string and JSON use canonical decimal and explicit masking covers every digit. A structurally correct value can name an unassigned, withdrawn or superseded presentation. No medicines register was queried. The decrees and AIFA decisions do not identify a synthetic package allocation. The native Faker fixes the leading zero, draws one integer from 0 through 9,999,999 for the seven zero-padded payload digits and appends the §3 residue. The result covers the qualified structural package field and can coincide with an actual AIC. It supplies no assignment, marketing status, availability or clinical information.

<a id="it-passport-provenance"></a>

## Italian passport numbers: ordinary-book lexical families

`it.passport` · `Stdnum\IT\Passport`

Country/history/document-class coverage is **PARTIAL**.
`Stdnum\IT\Passport` accepts two uppercase ASCII letters followed by seven ASCII
decimal digits, with exact zeros and letters. This **FORMAT_ONLY** representation
carries no national checksum, prefix-allocation, starting-serial, nonzero, issue-
date or expiry test. No class or issuing office is inferred. `TravelDocument\Td3`
and its separate ICAO checks are unchanged. The national number is distinct from
an Italian CIE identifier.

1. **Two-letter/seven-digit ordinary-book composition — SOURCED.** The Council's
   [PRADO ITA-AO-02003](https://www.consilium.europa.eu/prado/en/ITA-AO-02003/index.html)
   and [ITA-AO-02004](https://www.consilium.europa.eu/prado/en/ITA-AO-02004/index.html)
   name **PASSAPORTO**, category **A - Passport**, type **O - ordinary document**,
   first issued 26 October 2006 and 20 May 2010 respectively. Both explicitly
   describe numbering composition **AANNNNNNN**; the latter labels it serial
   numbering on multiple pages. These are official document-model records
   compiled by document experts in Italy, generated 1 July 2021, rather than an
   inference from one specimen's characters. They support the lexical composition
   beyond a single YA prefix, without enumerating every allowed issuing series.

2. **YA ordinary and TA temporary series — SOURCED historical classes.**
   Polizia di Stato's [technical attachment](https://www.poliziadistato.it/statics/32/note_tecniche.pdf)
   identifies “Il nuovo libretto di passaporto ordinario” and its
   “lettere YA seguite da 7 cifre”; a separate section names
   “Il passaporto temporaneo”. The two-page attachment prescribes the unified
   48-page ordinary book from 20 May 2010 and separately specifies TA followed
   by seven digits for the 16-page temporary emergency book. It publishes
   starting serials, which do not become global minimums for every accepted
   number or a claim about current allocations. PDF metadata identifies creation
   on 19 May 2010; this is metadata, not a modern issue-date assertion. The web
   crawler returned an access-denied HTML page, while direct anonymous HTTPS
   returned the actual 18,202-byte PDF (SHA-256
   `b57838f8f7631a7947d015cc870bda61b15c58f2e50cf4667bb91ce81ecd20fe`).
   Text was extracted with `pdftotext -layout`, and both pages were visually
   inspected. No source PDF or image fixture is retained in the public repository.

3. **2023 generation — SOURCED context; continuity is an inference.**
   [PRADO ITA-AO-02005](https://www.consilium.europa.eu/prado/en/ITA-AO-02005/index.html),
   first issued 27 September 2023, generated 25 October 2023, states that the
   physical parts are unchanged except for the personalization font, which adds
   diacritics. This supports continuity of the ordinary model as an inference;
   it is not an explicit new serial-allocation specification or permission for
   accented passport-number characters. The number parser preserves the qualified
   uppercase Latin representation without claiming universal modern issuance law.

4. **Alphabets/allocation — UNSOURCED residual acceptance
   (`it-passport-alphabet-allocation`).** The qualified composition does not give
   a complete prefix whitelist, reduced alphabet or exhaustive serial allocation.
   All A–Z and all decimal positions are admitted, including I/O, leading zeros
   and zero-filled serials. This accepts 6,760,000,000 lexical strings, rather
   than only 10,000,000 YA strings; it does not assert that all of them can be
   issued. The reviewed PRADO models and Polizia attachment do not qualify an
   allocation restriction across all represented generations. YA and TA overlap
   the accepted envelope, but a parse does not determine ordinary versus temporary
   class. Complete diplomatic/service/emergency/history coverage remains open.

5. **Broader DLP envelope — CORROBORATED detector description, unimplemented
   issuing grammar.** [Microsoft Purview's Italy passport definition](https://learn.microsoft.com/en-us/purview/sit-defn-italy-passport-number),
   visibly updated 19 August 2024, describes two alphanumeric characters and seven
   digits, case-insensitive and without separators. This is Microsoft's DLP
   definition, not a current issuing-authority specification. Its no-checksum
   statement concerns detection. The additional 6,200,000,000 digit-containing-
   prefix strings in that 12,960,000,000-string envelope have not been qualified
   here as Italian issuing formats. They remain unsupported; rejecting them
   does not assert they were never issued. The historical 2008 ANSSI note's
   tentative comment about an Italian one-letter/six-digit format likewise does
   not establish a complete formation rule. The older 1998 PRADO ordinary models
   were reviewed for context but supplied no explicit composition in the retrieved
   text. Broader and archival variants remain exact blocked scope, rather than
   being forced into the validator or silently called invalid documents.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

The **LEXICAL_ONLY** Faker fixes the explicit historical ordinary-book prefix
**YA** and draws seven decimal positions in order. This sampling policy does not
infer a current allocation, reserved test range, start serial or nonassignment;
zero-filled and below-published-start lexical strings can be generated. Thirty-two independent Python seed anchors freeze seven portable RNG draws before the
production Faker. Explicit seeds leave ambient MT untouched; omitted/null seeds
use the established one global seed draw. The optional clock remains unread.

Generated text guarantees no issuance, fictional holder, nonassignment, uniqueness,
reservation, authenticity, ownership, expiry or travel eligibility. It may coincide
with an issued number. There is no government lookup or allocation retry.

**Sensitive data, integrations and comparison material.**

String conversion and JSON return canonical text. Select the masked format for display. `value()`, `compact()` and explicit Raw formatting disclose
exact text. Canonical text is available through the ordinary value accessors. This parser does not authenticate a
book, verify a holder or identify nationality, expiry or travel rights.

The inspected stdnum-js 1.16.0 `src/it/passport.ts`, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`6a93128100e795c7bc8d3b38921aa3148fb3205b8aad3c2ec81f0cc7cb01c3f6`,
implements Microsoft's broader DLP shape and normalizes selected separators.
Its Microsoft/Trellix references do not supply issuing law. This bounded API is
intentionally narrower in qualified families and exact input; a coverage mapping
must therefore remain PARTIAL rather than claim complete behavioral parity.

[source-1]: https://www.agenziaentrate.gov.it/portale/documents/20143/228051/Piva_1.2_PartitaIva_31genn2019.pdf/110f3c1c-eaec-7b01-0831-99606feed1ac
[source-2]: https://www.gazzettaufficiale.it/eli/gu/2025/07/09/157/sg/pdf
