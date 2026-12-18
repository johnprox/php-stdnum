# Denmark

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Danish passport numbers: qualified historical lexical contract](#dk-passport-provenance)
- [Danish postnummer](#dk-postnummer-provenance)
- [CPR-nummer](#dk-cpr-provenance)
- [Danish VAT (CVR)](#dk-vat-provenance)

<a id="dk-passport-provenance"></a>

## Danish passport numbers: qualified historical lexical contract

`dk.passport` · `Stdnum\DK\Passport`

`dk.passport` / `Stdnum\DK\Passport` is FORMAT_ONLY. Its independently
qualified Faker is LEXICAL_ONLY. The current 2021 generation's complete serial
contract remains unqualified; this is not a complete all-period Danish passport
validator.

Accept exactly nine ASCII decimal digits, preserving every leading zero. Do not
pad, truncate, trim, strip separators, case-fold other text or transliterate
Unicode digits. String conversion and JSON return canonical text. Select the masked format for display. A successful parse proves this lexical representation only.

The grammar is sourced for the ordinary machine-readable Danish passport model
introduced on 1 March 1997. No issue-date option or generation inference is
introduced. Nine-digit values may lexically coincide with later passports or
other document classes; the parser cannot establish their class, issuance,
assignment, authenticity, holder, uniqueness, registration or travel status.

No national checksum is enforced. In particular, administrative order-card
controls and ICAO MRZ controls are separate from the passport number. There is no
checksum, class, nationality, expiry, birth-date or issuing-office getter, and no
network/existence capability.

1. **Identifier identity and historical grammar — SOURCED.** Denmark's Ministry
   of Foreign Affairs, [INS nr 21001 of 1 July 1997, Instruks for Udenrigstjenesten
   Bind 1](https://www.retsinformation.dk/eli/retsinfo/1997/21001), chapter B,
   section 4, names the subject “Danske rejsepas” and states “Pasnummeret
   indeholder 9 cifre”. Its introduction dates this machine-readable ordinary
   model to 1 March 1997. This is the number printed on the laminated data sheet
   and perforated through the booklet, rather than a CPR or MRZ control.
   The public document API was actually read using the site's own POST read
   request `/api/document/eli/retsinfo/1997/21001` with `isRawHtml:true`:
   document 86097, accession C19972100123, responsible ministryUdenrigsministeriet.
   The current catalogue marks it historical. Its machine metadata contains a
   dummy 1900 historical date; that is not interpreted as a repeal date or used
   to manufacture a legal period. Historical status does not invalidate its
   evidence for the numbers formed under the described model.

2. **Decimal alphabet and canonicalization — SOURCED syntax; library input
   policy.** The historical nine-decimal representation uses `[0-9]{9}`.
   Exact ASCII text avoids ambiguous Unicode conversions and loss of significant
   zeroes. No source-backed separator presentation was established. Bounds and
   reason precedence reuse the established passport contracts: input over 128
   bytes is TooLarge; empty or nondecimal input is InvalidFormat; nonempty
   decimal text of another width is InvalidLength. These diagnostic/input
   policies are not Danish issuance law.

3. **Administrative controls are separate — SOURCED separation.** The same
   instruction's section 4.5 describes the passport-order stamkort with a
   nine-digit passport number followed by two check digits for Rigspolitichefen.
   That order-card context does not authorize appending those controls to the
   passport number or deriving a national passport checksum. Eleven-digit input
   is refused without dropping either end. Each last decimal is admitted by the
   lexical API; that does not say that each complete string was allocated.

4. **Modern document identity — SOURCED; serial applicability
   unqualified.** [PRADO DNK-AO-06001](https://www.consilium.europa.eu/prado/en/DNK-AO-06001/index.html)
   identifies PAS as “O - ordinary document”, first issued 1 October 2021.
   It attributes the description to Danish document experts, with document
   generation 12 October 2022. It does not state the serial grammar in the text.
   The [biodata specimen page](https://www.consilium.europa.eu/prado/en/DNK-AO-06001/image-358955.html)
   was identified, but its actual image retrieval returned 403; no number was
   transcribed or invented from that failure. The Ministry of Justice's
   [Det danske pas i sikre hænder, August 2021](https://www.justitsministeriet.dk/wp-content/uploads/2021/08/Det-danske-pas-i-sikre-haender-2021.pdf),
   printed page 11, confirms the design transition on 1 October 2021 without a
   serial rule. These sources qualify the generation's identity and transition,
   not a complete modern numbering contract.

5. **Independent technical corroboration — CORROBORATED.**
   [Microsoft Purview, Denmark passport number](https://learn.microsoft.com/en-us/purview/sit-defn-denmark-passport-number),
   updated 19 August 2024, explicitly names the Danish passport number and describes
   nine digits without spaces/delimiters, with no checksum. Microsoft owns this
   DLP definition; it is not Denmark's issuing authority. Its corroboration
   supports the retained numeric lexical family, but does not make an old
   instruction govern every 2021-generation allocation or qualify an all-document
   serial universe. The absence of a national checksum in this API is not an
   assertion that every administrative production system has no controls.

6. **Greenland, Faroe and related classes are separately scoped.** Section 6 of
   the 1997 instruction describes the Greenland model introduced on 1 March 1997 as
   technically identical to the Danish ordinary model, while differentiating
   cover/language. That historical technical correspondence is not promoted to
   complete modern regional allocation coverage. Section 5 separately discusses
   older Faroese books pending a machine-readable transition during 1997;
   section 4.5.2 warns that the old Faroese books still apply. It supplies no
   complete old-Faroese serial grammar. Provisional passports are separately
   described in section 7, and alien/refugee travel documents in section 8.
   Diplomatic/service, emergency/provisional, old Faroese, pre-1997 and later
   regional serial families remain outside this contract. No prefix ban or
   invented classification of a nine-digit value follows from that separation.

7. **Allocation and broader acceptance — UNSOURCED residual
   `dk-passport-allocation`.** `[0-9]{9}` mathematically admits 10^9 strings,
   including all-zero and zero-leading synthetic constructions. The historical
   width statement does not establish a current allocating series, first-digit
   exclusion, zero prohibition or reserved test range. None is invented.
   Consequently format-valid strings can be unallocated or outside the proven
   historical model. Modern 2021 completeness and broader historical/regional
   families require additional competent evidence. The residual is recorded in
   Registry\Provenance;

9. **Personal reality and sensitive policy.** No personal existence oracle,
   authenticated lookup, real-holder dataset or generated authority submission
   was used. Missing issued-population reality evidence is an open issued-example risk;
   the documents alone do not prove absence of false negatives. String conversion and JSON return canonical text. Select the masked format for display. TD3 remains a separate unchanged type.

<a id="dk-postnummer-provenance"></a>

## Danish postnummer

`dk.postnummer` · `Stdnum\DK\Postnummer`

`dk.postnummer` is the Danish routing field administered by Trafikstyrelsen. The UPU labels it “Postcode” and specifies “4 digits to the left of the locality name”. The authority’s published table includes 0800 Høje Taastrup, 0999 København C and 8660 Skanderborg. **SOURCED** for four contiguous decimal digits, including a significant leading zero. Raw and printed values are identical. A first-digit restriction based on ordinary locality codes would discard special routes. [UPU Denmark](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/dnkEn.pdf) · [Trafikstyrelsen, Liste over postnumre i Danmark](https://www.trafikstyrelsen.dk/publikationsliste/post-og-koerekort-publikationer/liste-over-postnumre-i-danmark)

**Territory and generation.** The Greenland sheet refers readers to Denmark. The Faroese sheet specifies FO plus three digits and illustrates FO-100. A four-digit field alone cannot determine which territory serves an address. This selector covers Danish syntax and performs no directory, destination or service-category lookup. The Faker draws once from 0–9999 and pads to four digits. Unused combinations can pass, and generated values can coincide with allocated codes. [UPU Greenland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/grlEn.pdf) · [UPU Faroe Islands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/FROEn.pdf)

<a id="dk-cpr-provenance"></a>

## CPR-nummer

`dk.cpr` · `Stdnum\DK\Cpr`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

Structural checks use the documented CPR rules and exceptions. No personal-register check establishes coverage across all issued CPR numbers.

10 digits,official seventh-digit/YY century interpretation,real nonfuture date, nonzero serial; no modulo 11 requirement.

**Generation.** Complete dates 1858..2057, official century-table seventh digit, positive serial, sex parity.

**Encoded fields.** `encodedBirthDate(): DateTimeImmutable` gives the civil
date at midnight UTC. `encodedSex(): Stdnum\Semantic\EncodedSex` reads digit ten.
The [CPR Office][source-1] specifies “10. position i personnummeret angiver personens køn”.
Its [1 July 2008 allocation guide, pp. 2–7][source-2] states “ulige ciffer = mænd”
and “lige ciffer = kvinder”. The same date and sex interpretation applies
with or without the historical modulus-11 control. The birth year does
not reveal the allocation date. Use these readings only for an ordinary CPR.
The recommended raised-day replacement and the health service's eCPR
are outside this parser. Another organisation's replacement may be
indistinguishable from an ordinary CPR by shape alone.

### Validation rules

- Hyphens and whitespace are stripped (anywhere in the value); no other separator is accepted. **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 10 digits (`DDMMYY` + 4-digit løbenummer). **Sourced**.
- Sequence (positions 7-10) must not be `0000` (InvalidComponent) (`dk-cpr-reject-0000`). **Corroborated**.
- Century from the 7th digit and YY: 0-3 → 1900s; 4 or 9 → 1900s if YY ≥ 37, else 2000s; 5-8 → 1800s if YY ≥ 58, else 2000s. **Sourced**.
- Positions 1-6 (`DDMMYY`, with the resolved century) must form a real calendar date (InvalidDate). **Sourced**.
- future birth date policy: a resolved birth date after the reference date (`now`, default current UTC) is InvalidDate. **Library policy**.
- NOT enforced: the historical mod-11 check digit — numbers allocated since 2007 need not satisfy it. **Sourced**.

**Rule sources**

- CPR-kontoret / cpr.dk — CPR-kontoret (CPR-administrationen). «Ten digits `DDMMYY` + a 4-digit sequence.»
- [cpr.dk, "Opbygning af CPR-nummeret"][source-1] — CPR-administrationen (CPR Office), Ministry of the Interior and Health, Denmark, retrieved 2026-07-23. «Personnummerets opbygning: 1 - 2 position angiver personens foedselsdag. 3 - 4 position angiver personens foedselsmaaned. 5 - 6 position angiver personens foedselsaar, uden aarhundrede. 7 - 10 position er et loebenummer.» «1 - 2 position angiver personens foedselsdag. 3 - 4 position angiver personens foedselsmaaned. 5 - 6 position angiver personens foedselsaar, uden aarhundrede.»
- [CPR-kontoret, "Personnummeret i CPR-systemet" (allocation-interval table; no stated prohibition)][source-2] — CPR-kontoret (CPR-administrationen), 1. juli 2008. «The space is covered by `0001-0999` plus the round thousands `1000-9999`; the allocation series start at *"først benyttes 0001"* (men) and *"0002"* (women). `0000` falls in no interval.»
- The CPR Office gives the century-assignment table in its [July 2008 allocation guide][source-2]. Its [description of the CPR number][source-1] dates the end of universal modulus-11 compliance to 1 October 2007.

### Limits of the evidence

- **CORROBORATED.** The rejection of sequence 0000 (`dk-cpr-reject-0000`). CPR-kontoret's "Personnummeret i CPR-systemet" tabulates every allocation interval against the century digit (0001-0999 plus the round thousands) and its series start at "forst benyttes 0001"/"0002", so 0000 falls in no interval — but the document states NO prohibition; the string 0000 does not occur in it. The rule is derived from an exhaustive table, not published, and python-stdnum imposes none … **Open question.** A CPR-kontoret statement that sequence 0000 is not allocated.

[CPR-kontoret, structure of the CPR number](https://www.cpr.dk/cpr-systemet/opbygning-af-cpr-nummeret)

### Issuance and scope

**Identifier `DK.CPR` — CPR-nummer / personnummer.**

- **Issuing authority:** CPR-administrationen (Ministry of the Interior and Health); numbers are allocated by the local municipalities or by the Danish Tax Agency
- **English name:** Civil registration number
- **Structure as published:** 10 digits DDMMYY-SSSS; the hyphen sits between the 6th and 7th digit. Numbers allocated before 1 October 2007 satisfy a modulus-11 check; later ones need not.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`OECD-DK`). «In the Danish CPR-System (Central Person Registration System) all natural persons are registered if they: 1) are registered in Denmark due to birth or migration from abroad, 2) are included under ATP (a special work-related pension scheme), …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`OECD-DK`). «Natural persons: In Denmark the TIN equals the Danish CPR number.».
- **Vat** — distinct identifier, not declared (`TAXUD-ANNEX2`).
- **Company** — distinct identifier, not declared (`OECD-DK`).

### Sources

- [Jurisdiction's name: Denmark - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Denmark). Current, accessed 2026-07-23. `OECD-DK`. Exact quotation unverified.

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Denmark (DK), Version 06/02/2021 (file TIN_by_country_en/TIN_-_country_sheet_DK_en.pdf in the portal's current country-sheet bundle)](https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en). European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-DK`. «Denmark issues TINs (CPR-numbers), which are reported on official documents of identification.... Reservation: CPR numbers (TIN) allocated after 1st October 2007 appear sometimes with a different standard. …»

- [Opbygning af CPR-nummeret][source-1]. CPR-administrationen (CPR Office), Ministry of the Interior and Health, Denmark. Current, accessed 2026-07-23. `DK-CPR-STRUCT`. Exact quotation unverified.

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')][source-4]. European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- **replacement personal number (erstatningspersonnummer)** (`dk-erstatningspersonnummer`, related type `Stdnum\DK\Cpr`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Erstatningspersonnummer i eksterne systemer](https://www.cpr.dk/cpr-systemet/erstatningspersonnummer-i-eksterne-systemer) — CPR-administrationen, current page; [Skema over erstatningspersonnummerets opbygning](https://www.cpr.dk/media/12068/erstatningspersonnummerets-opbygning.pdf) — CPR-administrationen, undated. A ten-digit number public authorities and private organisations construct themselves for people who cannot be given a CPR number; the CPR office holds no data on them. CPR-administrationen, *Erstatningspersonnummer i eksterne systemer* (cpr.dk, current): «Der er nogle tilfælde behov, i den private sektor og hos offentlige myndigheder, for at kunne arbejde med 10-cifrede personnumre – såkaldte erstatningspersonnumre - for personer, der ikke kan tildeles et egentligt personnummer.» The structure is only recommended: «CPR-kontoret anbefaler myndigheder og virksomheder kun at konstruere og benytte erstatningspersonnumre, som ikke kan forveksles med egentlige personnumre. Dette kan f.eks. ske ved at anvende en opbygning af erstatningspersonnummeret, hvor første ciffer i fødselsdatoen forhøjes med 6.» The office's table (*Skema over erstatningspersonnummerets opbygning*) gives the raised day field as 61–91, and `DK\Cpr` refuses such a day as `InvalidDate`. No `matches` predicate: the construction is a recommendation, numbers built another way are as lawful, and there is no check digit, so a value of the recommended shape cannot be told from a CPR number whose first day digit was mistyped. The health service's eCPR (`dk-ecpr`) is a different construction.
- **eCPR replacement number (X-eCPR and D-eCPR)** (`dk-ecpr`, related type `Stdnum\DK\Cpr`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [eCPR - Formater (X-eCPR og D-eCPR)](https://www.nspop.dk/pages/viewpage.action?pageId=226757583) — Sundhedsdatastyrelsen, v1.0 published 2023-11-02; [eCPR](https://sundhedsdatastyrelsen.dk/digitale-loesninger/ecpr) — Sundhedsdatastyrelsen, current page. The replacement number the Danish health service gives a patient who has no CPR number: X-eCPR numbers come from Sundhedsdatastyrelsen's national eCPR register, D-eCPR numbers are issued locally by regions and practices. Sundhedsdatastyrelsen, *eCPR - Formater (X-eCPR og D-eCPR)* (NSP wiki, v1.0 published 2023-11-02): «Der er overordnet defineret to aftalte formater for eCPR-numre i sundhedsvæsenet: X-eCPR og D-eCPR. De to formater er begge defineret på formlen DDMMYYCAAG og differentierer kun på den tilladte værdi af C.» and «Formatet X-eCPR: DDMMYYCAAG DDMMYY Dato, måned og år svarende til personens fødselsdato. Ved ukendt fødselsdato benyttes oprettelsesdatoen for eCPR-nummeret. C Angiver århundrede: 1 for 1900-1999 og 7 for 2000-2099 AA Bogstaver A-Z. G Køn, ulige ciffer for mænd og lige for kvinder» For D-eCPR the century digit is 0 (born 1900–1999), 5 (born before 1900) or 6 (born after 1999). `DK\Cpr` accepts digits only, so an eCPR was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `DK\Cpr` does (whitespace and `-`) and claims six digits forming a real date in the century the C digit gives, a C digit 0, 1, 5, 6 or 7, two capitals A–Z and a digit; the six specimens the page prints all satisfy it. It cannot claim a valid CPR, by construction: it needs two letters, and `DK\Cpr` consults it only at its format rejection. RESIDUAL: (a) there is no check digit, so a mistyped eCPR whose letters and date survive is still claimed; (b) born before 1900 is read as the 1800s; (c) lower-case letters and Æ, Ø, Å are not claimed, as the format says A–Z; (d) the date is checked as a calendar date only — the matcher has no reference date, so a future one is claimed; (e) no public existence service is available for this personal identifier.

<a id="dk-vat-provenance"></a>

## Danish VAT (CVR)

`dk.vat` · `Stdnum\DK\Vat`

**Generation**

BMF, [Information über die Konstruktionsregeln der
Umsatzsteuer-Identifikationsnummern (UID), November 2020](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf),
p. 4, identifies the number as «DK – Dänische UID» and «VAT format» with eight
digits. The introduction says the respective Member States approved publication
under bilateral agreements; it does not identify a Danish technical original.
This is an official cross-country formation publication, **CORROBORATED** rather
than a new Danish issuer citation under Authority and scope. The national VAT identity is
separately established by momsbekendtgørelsen § 102: DK plus the CVR or SE number
(the [official PDF](https://www.retsinformation.dk/eli/lta/2023/1435/pdf) was re-read,
p. 19). BMF's table supplies the full weights `2,7,6,5,4,3,2,1`, divisibility by
11, and `C1 Numeric > 0`; this is evidence about VAT itself rather than a rule
borrowed only from CVR.

`fake(?int $seed = null, ?DateTimeImmutable $now = null): static` generates only
this nonzero-leading eight-digit subset. It draws six prefix digits (the first
1–9), enumerates the ten possible seventh digits, and chooses a candidate whose
complement `(11 − residue) mod 11` is a single digit. Residue 1 has no decimal
check; residue 0 gives 0. Weight 2 is invertible modulo 11, so at most one of ten
candidates is unavailable: work is bounded and every seed has an answer. The
complete eight-digit weighted sum, including the final digit, is divisible by 11.
No historical, CVR-versus-SE, holder, registration or allocation option is exposed;
`now` is ignored. The existing validator still accepts checksum-valid leading-zero
values, with the acceptance cost recorded below. Generation adds no rejection.

All new test controls are synthetic manual constructions covering all eleven
residues, then 2,000 deterministic seeds are checked by separate arithmetic and the
existing parsers. No live lookup is made for generated values. This method makes
no claim of actual issuance, non-allocation, uniqueness or an authority-reserved
range. Existing authority corpora remain the reality evidence for the unchanged
validator; generation cannot establish holder identity.

### Validation rules

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `DK` country code is removed before validation. **Sourced**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 8 digits (seven-digit sequential body + check digit). **Sourced**.
- NOT enforced: checksum-valid leading-zero values remain accepted; the generator chooses only BMF's nonzero-leading domain. **Unsourced acceptance**.
- CVR-nummer checksum: weights 2,7,6,5,4,3,2, 1 across all eight digits, sum divisible by 11; body residue 1 has no decimal check. Applied to SE-nummer too, with its separate residual below. **Sourced for CVR; corroborated for SE**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `DK` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.

**Rule sources**

- VIES country code (no document named). «**The VIES country code is `DK`** — [OFFICIAL].»
- Erhvervsstyrelsen, "Modulus 11 kontrol" (class docblock: the eight-digit structure is "SOURCED — Erhvervsstyrelsen") — Erhvervsstyrelsen (Danish Business Authority).
- Erhvervsstyrelsen, "Modulus 11 kontrol" (class docblock) — Erhvervsstyrelsen (Danish Business Authority).
- BMF UID construction rules, November 2020, p. 4, documents the nonzero-leading VAT subset (CORROBORATED); no national issuer text covering the full accepted domain was obtained. «DK – Dänische UID»; «C1 Numeric > 0»
- Erhvervsstyrelsen, "Modulus 11 kontrol" (archived CVR publication); BMF UID construction rules, November 2020, p. 4, independently states the full VAT check.

### Limits of the evidence

- **UNSOURCED.** The acceptance of an eight-digit number with a leading zero (including 00000000) that passes the mod-11 check (`dk-vat-leading-zero`). BMF p. 4 now publishes C1 > 0 for Danish VAT; a Danish issuer original covering all relevant periods was not obtained. The generation subset follows BMF while the validator retains its broader domain. Skattestyrelsen's lookup refuses values not above 10000000. Cost: all leading-zero mod-11-valid values remain accepted offline (about one in eleven of the 10,000,000 below 10000000); VIES decides existence. **Open question.** A Danish publication saying whether a CVR- or SE-nummer can start with 0.

- **CORROBORATED.** The weighted mod-11 check (weights 2,7,6,5,4,3,2,1) applied to the SE-nummer branch of the Danish VAT number (`dk-vat-se-checkdigit`). Momsbekendtgørelsen § 102 makes the Danish VAT number DK + the CVR- or SE-nummer; Erhvervsstyrelsen's "Modulus 11 kontrol" (now 404, archived) states the check for CVR numbers only. BMF p. 4 documents the full VAT checksum, but no national issuer original specifically defining the SE check was obtained. Previously searched the OECD and EU TIN sheets for Denmark, skat.dk and Den juridiske vejledning 2026-2, Danmarks Statistik's SENR variable, momsbekendtgørelsen and its amendments, momsloven … **Open question.** A Skattestyrelsen publication of the SE-nummer check digit.

- **UNSOURCED.** The `tax` facet on the momsregistreringsnummer as a per-value possibility, not a fact (`dk-vat-tax-possibility`). Den juridiske vejledning 2026-2 makes the CVR or SE number an entity's tax registration number and its VAT number, but makes a natural person's tax registration number the CPR number; no published rule maps a CVR or SE number to its holder class. Cost: a sole proprietor's VAT number is reported tax; the reality corpora hold organisations only, so the over-claim is unmeasured. **Open question.** A Skatteforvaltningen or Erhvervsstyrelsen publication of a structural rule separating a natural person's CVR or SE number from an entity's.

### Issuance and scope

**Identifier `DK.MOMS` — Momsregistreringsnummer.**

- **Issuing authority:** Skatteforvaltningen / Erhvervsstyrelsen (registration via virk.dk)
- **English name:** VAT registration number
- **Structure as published:** DK + 8 digits

**Uses in the registry**

- **Tax** — issued for it (to an entity; a natural person's tax number is the CPR number), `Kind::Tax` declared (`DK-JV-2026-2`). «For en dansk Sælger er momsregistreringsnummeret lig med vedkommendes cvr- eller SE-nummer.» … «For en dansk Sælger, der er en Enhed, er skatteregistreringsnummeret det samme som den pågældendes cvr- eller SE-nummer.».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`TAXUD-ANNEX2`). «DK momsregistreringsnummer».

### Sources

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')][source-4]. European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [Den juridiske vejledning 2026-2, A.B.1.2.8.6.6.2.3.3.3 Identitetsoplysninger om Enheder](https://info.skat.dk/data.aspx?oid=2365795); [A.B.1.2.8.6.6.2.3.3.2 Identitetsoplysninger om fysiske personer](https://info.skat.dk/data.aspx?oid=2365794). Skatteforvaltningen. Current (version 3.17, valid from 31.07.26), accessed 2026-10-25. `DK-JV-2026-2`. «For en dansk Sælger er momsregistreringsnummeret lig med vedkommendes cvr- eller SE-nummer.»

- [Jurisdiction's name: Denmark - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied by Denmark). Current, accessed 2026-07-23. `OECD-DK`. Exact quotation unverified.

### Related identifiers

- **`DK.CVR` — CVR-nummer** (Erhvervsstyrelsen (Danish Business Authority), Ministry of Industry, Business and Financial Affairs). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Denmark)][source-3], [European Commission, DG TAXUD][source-4].
- **`DK.SE` — SE-nummer** (Skattestyrelsen (Danish Tax Agency), Ministry of Taxation). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Denmark)][source-3].

- **`tax` is a possibility, not a fact** (`dk-vat-tax-possibility`): every value reports `Kind::Tax`, because nothing in the eight digits tells an entity, whose tax number the CVR or SE number is, from a natural person, whose tax number is the CPR number. Momsbekendtgørelsen, BEK no. 1435 of 29 November 2023, identifies the VAT registration context. The archived Erhvervsstyrelsen modulus-11 instructions describe the CVR control. Separate registrations can receive administrative SE numbers. [web.archive.org](https://web.archive.org/web/20160410/https://erhvervsstyrelsen.dk/modulus-11-kontrol) · [Danish VAT regulation](https://www.retsinformation.dk/eli/lta/2023/1435)

[source-1]: https://cpr.dk/cpr-systemet/opbygning-af-cpr-nummeret
[source-2]: https://www.cpr.dk/media/12066/personnummeret-i-cpr.pdf
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/denmark-tin.pdf
[source-4]: https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf
