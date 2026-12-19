# Estonia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Isikukood (IK)](#ee-isikukood-provenance)
- [Estonian VAT (KMKR)](#ee-vat-provenance)
- [Estonian citizen passport numbers: the qualified March 2026 KG subset](#ee-passport-provenance)
- [Estonian postcode](#ee-sihtnumber-provenance)
- [Estonian Registrikood structural identity](#ee-registrikood-provenance)

<a id="ee-isikukood-provenance"></a>

## Isikukood (IK)

`ee.isikukood` · `Stdnum\EE\Isikukood`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

**Encoded fields.** `encodedBirthDate(): DateTimeImmutable` gives the civil day at
midnight UTC. `encodedSex(): Stdnum\Semantic\EncodedSex` reads the first digit.
Both use §4 below, independently of the serial range and control algorithm.
They describe the code alone.

11 digits with leading 1..6,calendar/nonfuture date,and existing two-pass modulo 11 control.

**Generation.** DG TAXUD Estonian personal TIN profile with one nonfuture date, sex/century digit 1–6, a same-day serial 001–710 and the two-pass control.
`fake()` accepts optional `birthDate: DateTimeImmutable` and
`sex: Stdnum\Semantic\EncodedSex` after `seed` and `now`. The written
calendar day must be between 1800-01-01 and 2099-12-31 and no later than
`now`. Each explicit option skips its draw in the date, sex, serial sequence.

### Validation rules

- Whitespace (any \s run) is stripped; no other separator is accepted. **Library policy**.
- After whitespace removal the value must be all digits, else InvalidFormat. **Sourced**.
- Exactly 11 digits, else InvalidLength. **Sourced**.
- Leading digit G must name a century and sex: 1/2 = born 1800-1899, 3/4 = 1900-1999, 5/6 = 2000-2099 (odd male, even female); 0, 7, 8 and 9 name no century -> InvalidComponent. **Sourced**. Not tested against issued numbers (no public existence oracle for personal codes; open risk, issued-example).
- YYMMDD, with the century from G, must be a real calendar date, else InvalidDate (checked before the check digit). **Sourced**.
- future birth date policy: a decoded birth date later than the reference date (now, default the current UTC instant; civil dates compared, not instants) -> InvalidDate. **Library policy**.
- Check digit (11th): sum of digits 1-10 x weights 1,2,3,4,5,6,7,8,9, 1 mod 11; if that residue is 10, recompute with weights 3,4,5,6,7,8,9,1,2,3; the result mod 10 must equal digit 11, else InvalidChecksum (`ee-isikukood-checkdigit`). **Corroborated**.

**Rule sources**

- Input policy documented here; no issuer separator rule claimed.
- [Isikukoodide moodustamise ja andmise kord, § 4 — terviktekst RT I, 19.11.2025, 3](https://www.riigiteataja.ee/akt/119112025003) — Siseminister (Riigi Teataja), in force from 02.12.2025, retrieved 2026-11-02. «Isikukood koosneb üheteistkümnest numbrist.» «Isikukood koosneb üheteistkümnest numbrist. Isikukoodi numbrite tähendused on järgmised: … 2) teine ja kolmas number – sünniaasta kaks viimast numbrit; 3) neljas ja viies number – sünnikuu number (jaanuar – 01 jne); 4) kuues ja seitsmes number – sünnikuupäev (01 jne);»
- [Isikukoodide moodustamise ja andmise kord, § 4 — terviktekst RT I, 19.11.2025, 3](https://www.riigiteataja.ee/akt/119112025003) — Siseminister (Riigi Teataja), in force from 02.12.2025, retrieved 2026-10-25. «Isikukood koosneb üheteistkümnest numbrist. Isikukoodi numbrite tähendused on järgmised: 1) esimene number 1 – aastail 1800–1899 sündinud mees; 2 – aastail 1800–1899 sündinud naine; 3 – aastail 1900–1999 sündinud mees; 4 – aastail 1900–1999 sündinud naine; 5 – aastail 2000–2099 sündinud mees; 6 – aastail 2000–2099 sündinud naine;»
- [DG TAXUD FS-TIN v7.00, Table 14](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en), identified through the jurisdiction's [Estonia TIN sheet][source-1]; [regulation §4(6), §2(1)](https://www.riigiteataja.ee/akt/119112025003) delegates formation to EVS 585, whose operative clauses remain unread; python-stdnum/stdnum-js is one dependent witness.

### Limits of the evidence

- **CORROBORATED.** two-pass mod-11 check-digit weights [1..9,1] then [3..9,1,2,3] (`ee-isikukood-checkdigit`). DG TAXUD FS-TIN v7.00, Table 14 publishes the exact algorithm and 001–710 serial interval; the jurisdiction sheet establishes isikukood identity.  The competent regulation refers formation to EVS 585. Neither the complete issuer serial domain nor control exceptions/periods have been established from its operative clauses. **Open question.** Read the applicable EVS 585:2007 serial/control clauses through authorised access, or obtain competent Population Register/Ministry confirmation, including historical scope and whether 001–710 is a supported subset. Exact unread clause numbers are not claimed.

### Issuance and scope

**Identifier `EE.ISIKUKOOD` — isikukood.**

- **Issuing authority:** Assigned under the Estonian population-registration framework (Rahvastikuregistri seadus); used as the TIN for individuals by Maksu- ja Tolliamet (Estonian Tax and Customs Board)
- **English name:** personal identification code
- **Structure as published:** 11 digits, GYYMMDDSSSC (G = sex + century of birth, YYMMDD = date of birth, SSS = serial, C = checksum)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`EE-OECD`). «Information about issuance of TIN for individuals (personal identification code, see structure in section II below) … An Estonian personal identification code consists of 11 digits … The form is GYYMMDDSSSC, where G shows sex and century of birth».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`EE-OECD`). «Information about issuance of TIN for individuals (personal identification code, see structure in section II below) and about TIN issuing bodies can be found in Estonian here».
- **Vat** — distinct identifier, not declared (`EE-EMTA-VAT`).
- **Company** — distinct identifier, not declared (`EE-OECD`).

### Sources

- [Estonia - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `EE-OECD`. «Information about issuance of TIN for individuals (personal identification code, see structure in section II below) and about TIN issuing bodies can be found in Estonian here»

- [TIN Country Sheet: Estonia (EE), version 23/02/2012 — file TIN_-_country_sheet_EE_en.pdf in TIN_by_country_en.zip (portal set updated 26 March 2026)](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `EE-EUTIN`. «TINs are reported on the following official documents of identification: 3.1. Passports: … Isikukood (TIN)»

- [VAT number validation / Registration as a VAT payer][source-2]. Maksu- ja Tolliamet (Estonian Tax and Customs Board). Current, accessed 2026-07-23. `EE-EMTA-VAT`. Exact quotation unverified.

Further source material: [official XML endpoint](https://www.riigiteataja.ee/public-api/api/v1/akt/119112025003/xml) · [current metadata](https://www.riigiteataja.ee/public-api/api/v1/akt/119112025003) · [issuer's current explanation](https://www.siseministeerium.ee/en/activities/population-procedures/population-register) · [EVS585:2007 catalogue](https://www.evs.ee/et/evs-585-2007) · [PRIA system specification in RIHA](https://www.riha.ee/api/v1/systems/pria-MATS/files/1492a123-86a8-013b-297e-1c546402bad1)

<a id="ee-vat-provenance"></a>

## Estonian VAT (KMKR)

`ee.vat` · `Stdnum\EE\Vat`

9 national digits with weighted modulo 10; parser imposes no 10-prefix restriction.

**Generation.** Fixed 10, six drawn body digits and weighted modulo 10 control.

### Validation rules

- Separators are removed and the value upper-cased: whitespace, hyphen, dot, slash, comma, colon (shared Support\VatSeparators::strip). **Library policy**.
- An optional leading 'EE' country prefix is stripped once. **No separate grade**.
- After normalisation the value must be all digits, else InvalidFormat. **Sourced**.
- Exactly 9 digits, else InvalidLength. **Sourced**.
- No leading-digit rule: a checksum-valid value that does not begin '10' is accepted (`ee-vat-no-prefix-rule`). **Library policy**.
- Weighted checksum: sum of the nine digits x weights 3,7,1,3,7,1,3,7, 1 must be 0 mod 10 (the ninth digit closes the sum), else InvalidChecksum. **Sourced**.
- Dispatcher entry fromNationalNumber(): after separator stripping, a value still leading with 'EE' is a doubled prefix -> InvalidFormat (no prefix strip on this path). **Library policy**.

**Rule sources**

- [Maksu- ja Tolliamet, "VAT number validation / Registration as a VAT payer" (structure 'EE' + 9 digits)][source-2] — Maksu- ja Tolliamet (Estonian Tax and Customs Board), retrieved 2026-07-23. «The KMKR is `EE` + nine digits, the last a weighted mod-10 check digit.»
- [Maksukohustuslaste registri põhimäärus, § 59(3) — terviktekst RT I, 29.10.2026, 13](https://www.riigiteataja.ee/akt/129102026013) — Vabariigi Valitsus (Riigi Teataja), in force from 01.11.2026, retrieved 2026-11-02. «Käibemaksukohustuslase registreerimisel antakse talle KMKR number, mille pikkus on 11 sümbolit ja formaat on: 1) EE + unikaalne kood registris + kontrolljärk; 2) unikaalne kood registris pikkusega kaheksa sümbolit; 3) meetodiga 7-3-1 arvutatud kontrolljärk ühe sümbolina.»

### Limits of the evidence

None. The checksum residual `ee-vat-checksum` was closed on 2026-10-25 by § 59(3) of the Maksukohustuslaste registri põhimäärus ().

### Issuance and scope

**Identifier `EE.KMKR` — käibemaksukohustuslase number.**

- **Issuing authority:** Maksu- ja Tolliamet (Estonian Tax and Customs Board), on registration as a person liable to VAT
- **English name:** VAT identification number
- **Structure as published:** EE + 9 digits

**Uses in the registry**

- **Tax** — distinct identifier, not declared (`EE-OECD`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`EE-EMTA-VAT`). «Estonian VAT number validation (KMKR) — Use to check whether a person, such as your transaction partner, is registered as a person liable to VAT in Estonia.».

### Sources

- [VAT number validation / Registration as a VAT payer][source-2]. Maksu- ja Tolliamet (Estonian Tax and Customs Board). Current, accessed 2026-07-23. `EE-EMTA-VAT`. Exact quotation unverified.

- [Value added tax (VAT) identification number search](https://maasikas.emta.ee/saqu/public/kmkrnr?lang=en). Maksu- ja Tolliamet (e-MTA public inquiry). Current, accessed 2026-07-23. `EE-EMTA-INQ`. «Personal identification code/registry code/VAT identification number» — ⚠ not archivable (not a document)

- [Estonia - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `EE-OECD`. «Information about issuance of TIN for individuals (personal identification code, see structure in section II below) and about TIN issuing bodies can be found in Estonian here»

### Related identifiers

- **`EE.REGISTRIKOOD` — registrikood** (Commercial register / state register of state and local governmental authorities / non-profit associations and foundations register). The authority issues it for: tax, company. ⚠ The quote behind tax, company does not name the identifier. Sources: [OECD (jurisdiction-supplied)][source-1], [Maksu- ja Tolliamet (e-MTA public inquiry)](https://maasikas.emta.ee/saqu/public/kmkrnr?lang=en), [Maksu- ja Tolliamet (Estonian Tax and Customs Board)][source-2].

Further source material: [*UID construction rules*, November 2020, p. 22](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

Estonian Tax Register Statutes, §59(3), in force 12 October 2026, names the KMKR number, its EE prefix and its control. The regulation gives the weights for the registered code. [Riigi Teataja](https://www.riigiteataja.ee/akt/109102026007)

<a id="ee-passport-provenance"></a>

## Estonian citizen passport numbers: the qualified March 2026 KG subset

`ee.passport` · `Stdnum\EE\Passport`

This profile covers **PARTIAL country and historical scope**.
`Stdnum\EE\Passport` accepts exactly KG followed by seven ASCII decimal
digits. It qualifies the ordinary citizen-passport design introduced on
16 March 2026; **KG is not asserted to exhaust still-existing Estonian citizen
passports**. Earlier prefixes and other document classes remain outside this
bounded capability. No issue date is required or inferred.

Input is exact uppercase ASCII, with significant and all-zero bodies preserved.
No trimming, case folding, separator deletion, national checksum or MRZ control
is introduced. Detection is FORMAT_ONLY. The independently qualified Faker fixes
KG and samples seven decimal positions, with LEXICAL_ONLY quality. Parsing and
generation establish no issuance, assignment, authenticity, holder identity,
nationality, status, uniqueness, nonassignment, expiry or travel eligibility.

No personal passport dataset,
holder search, authenticated document lookup or authority submission was used.
All numeric test strings are synthetic lexical probes; no passport image, full
MRZ or real-holder number is committed.

1. **Current citizen KG and seven-digit body — SOURCED issuer text, with an
   explicit archive-provenance limit.** The Police and Border Guard Board's
   communication dated 20 February 2026, reference 15.1-1/2-1, is available in a
   [public-register mirror](https://dokumendiregistrid.karlerss.com/dokumendid/938161/teatis).
   The English attachment, *Changes in travel documents issued by the Republic
   of Estonia*, page 2, states: “Document number contains a two-letter prefix
   and a seven-digit number.” It identifies the citizen family with “Prefix KG
   in case of the citizen passport”. Page 1 dates the changed design to
   16 March 2026. This names the citizen passport and its national number field,
   rather than a personal identity code, document-type abbreviation, application
   reference or appended MRZ control.

2. **Estonian/English comparison and provenance.** The separately opened
   [Estonian attachment](https://adr-docs.karlerss.com/JSys8Sefy0OtItCNP7LCh2NvjIY40lcj/Muudatused%20Eesti%20Vabariigi%20reisidokumentides.pdf),
   *Muudatused Eesti Vabariigi reisidokumentides*, pages 1–2, carries the same
   issuer and reference. Its “Uue kujundusega kodaniku passi prefiks on KG”
   agrees with the [English attachment](https://adr-docs.karlerss.com/5a4XZaVlgAOYpTPeLJcLNFToJJv96uzt/Changes%20in%20travel%20documents%20issued%20by%20the%20Republic%20of%20Estonia.pdf).
   Both versions say two prefix letters and seven numerical positions and
   separately identify MG as a seafarer's discharge book. They are translations
   of one communication, not two independent witnesses. The mirror records a
   public outgoing PPA letter to the Ministry of Foreign Affairs, registered
   20 February and synchronized 25 February 2026, and links the
   [official original](https://adr.politsei.ee/ppa/dokument/7790408).
   Its [about page](https://dokumendiregistrid.karlerss.com/projektist) explains
   that it copies state public registers; it is independently operated, not an
   official PPA site. The original returned a robot-check page, not readable
   document content. The mirror's signature display expressly says signature
   validity has not been checked; no ASiC signature or direct-original byte
   comparison was performed. Browser PDF text was readable, while local direct
   attachment downloads returned 403. These limits prevent a claim of verified
   archival authenticity, although the attributed issuer text states the rule.

3. **Ordinary identity and legislation — SOURCED context.** Council PRADO
   [EST-AO-06001](https://www.consilium.europa.eu/prado/en/EST-AO-06001/index.html)
   calls its 1 January 2021 model an ordinary passport issued to Estonian
   nationals. This establishes document identity and a preceding generation,
   not a complete prefix list. The Ministry of Interior regulation of
   23 November 2020 no. 39, *Eesti kodaniku passi vorm, tehniline kirjeldus ja
   passi kantavate andmete loetelu*, as amended in March 2026, has an
   [official current model annex](https://www.riigiteataja.ee/aktilisa/1110/3202/6005/SiM_m4_lisa.pdf).
   Its title expressly identifies the citizen-passport form. Page 2 was
   independently rendered and read: the blank model names Document number but
   supplies no populated serial. It corroborates field identity and the
   March 2026 design amendment; it does not establish a historical prefix or
   provide a numerical test specimen.

4. **Historical investigation — not qualified.** PRADO's ordinary
   [1996 model](https://www.consilium.europa.eu/prado/en/EST-AO-01001/index.html),
   [2005 model](https://www.consilium.europa.eu/prado/en/EST-AO-01005/index.html),
   [2007 model](https://www.consilium.europa.eu/prado/en/EST-AO-02005/index.html),
   [2014 model](https://www.consilium.europa.eu/prado/en/EST-AO-03005/index.html)
   and the 2021 record were inspected as distinct generations. Readable text
   did not enumerate their prefix sets; their serial images could not be
   retrieved locally. The PPA's
   [citizen-passport specimen guide](https://www.politsei.ee/et/juhend/eesti-kodaniku-passi-naeidised)
   returned 403. A secondary quotation of that guide names KF for 2021–2026;
   no direct readable primary witness for that prefix was acquired, so it is
   recorded as an unresolved historical lead, not promoted to a rule. The
   [Microsoft DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-estonia-passport-number),
   dated 19 August 2024, describes one letter and seven digits, without an
   issuing-period or complete class map. It does not override the competent
   2026 issuer's two-letter citizen prefix. Neither a universal one-letter
   historical family nor an arbitrary two-letter family is invented. This
   capability can therefore refuse an otherwise valid earlier passport;
   callers needing inclusive historical validation must account for the
   declared subset.

5. **Document classes stay separate — SOURCED.** The February 2026 notice
   attaches MG to the seafarer's discharge book, not the citizen passport.
   It discusses diplomatic documents introduced separately by the Ministry of
   Foreign Affairs and later alien-passport/seafaring-certificate changes.
   None of those statements establishes their serial families for this class.
   MG plus seven digits is outside this ordinary citizen contract. Merely
   sharing a two-letter/seven-digit layout cannot establish identifier identity.
   P/PP type markers and the ICAO MRZ check character remain separate fields.

6. **Allocation and acceptance residual (`ee-passport-allocation-history`).**
   The sourced body width permits ten million lexical strings under fixed KG.
   Complete allocations and excluded suffixes were not established in the
   reviewed material, so every decimal body, including leading and all zeros,
   is admitted without an invented assignment ban. Unissued/unallocated
   combinations can pass. Current special classes, earlier citizen series and
   complete archival coverage remain unqualified; the archive-authenticity
   limit in item 2 remains open. ASCII exact-input and full-mask behavior are
   library boundary policies, not national issuance assertions.

7. **Pinned JavaScript comparison and namespace separation.** The actual
   stdnum-js 1.16.0 package, pinned commit
   c9b0b954ba054297733b887f875b4fefd9f8b38b, has `src/ee/passport.ts` with a
   one/two-letter plus seven-digit pattern and broad Unicode/case/separator
   cleanup. Its comment references the same PPA notice, so it adds no
   independent primary lineage for KG. Identity coverage is PARTIAL, never
   normalization or allocation parity. Existing `ee.isikukood`, `ee.vat` and
   `ee.registrikood` are separate national identities; none supplies passport
   grammar, checksum or corroboration. The new passport contributes only its
   declared format matches to detection.

9. **Open personal reality risk and security.** No public personal existence
   oracle or real issued-number population was used. The issuer text and blank
   model support their stated scope, not absence of false negatives across
   issued passports. Historical coverage and archive provenance remain open
   risks.  String conversion and JSON return canonical text. Select the masked format for display. Canonical text is available through the ordinary value accessors.

<a id="ee-sihtnumber-provenance"></a>

## Estonian postcode

`ee.sihtnumber` · `Stdnum\EE\Sihtnumber`

`ee.sihtnumber` validates the Sihtnumber postal-routing field. The UPU labels the Estonian “Postcode” and specifies “5 digits to the left of the locality or region name”. It gives 11212 in Tallinn and rural 69501 in Viljandimaa. Its diagram identifies the district and the delivery office, round or major customer. Eesti Post’s letter guide calls the field *sihtnumber* and places it before the final town or county name. [UPU Estonia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/estEn.pdf) · [Eesti Post, addressing a letter](https://www.omniva.ee/abi/kiri/kuidas-kirja-adresseerida)

**SOURCED** for the five decimal positions, represented as contiguous text. The contract does not impose locality-specific groups, an international prefix or an assignment directory. Earlier editions are outside the profile.

**Generation.** One inclusive uniform draw from 0 through 99999, zero-padded to 5 digits. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

<a id="ee-registrikood-provenance"></a>

## Estonian Registrikood structural identity

`ee.registrikood` · `Stdnum\EE\Registrikood`

Exactly eight ASCII digits; no qualified ordinary checksum or universal prefix rejection.

- **Commercial-register identity.** [Commercial Register Act, supplied English snapshot, §22](https://www.riigiteataja.ee/en/akt/503012023001): “Every legal person, branch of a foreign company and sole proprietor is given a non-recurrent registry code”. The provision relates assignment to entry in the commercial register. SOURCED identity. It does not specify the checksum, a complete prefix domain or current allocation. The 2023 translation is not represented as a current consolidated algorithm specification.

- **RIK register context.** [RIK e-Business Register portal description](https://www.rik.ee/en/e-business-register/e-business-register-portal): “The e-Business Register is the official national portal”. The page names the legal-person register, its registrar and RIK's operation of the portal. SOURCED context; the broad Company category is a registry family and does not assert that every holder is a company or a separate legal person.

- **Ordinary width and numeric characters.** [Jurisdiction-supplied Estonia TIN sheet, OECD, Section II][source-1]: “Legal persons registration code consists of 8 numbers.” Section I expressly distinguishes the commercial, public-authority and nonprofit/foundation issuing registers. SOURCED eight numeric positions for this representation. The sheet describes certain legal-form prefixes; it does not establish a complete all-period rejection whitelist.

- **Current ordinary representation.** [RIK REST/X-Road documentation, Beneficial Owner, `registryCode` parameter](https://avaandmed.ariregister.rik.ee/en/rest-x-road/beneficial-owner): “Company registry code. The registry code is generally an 8-digit numeric code.” SOURCED corroboration for ordinary width; “generally” is retained as a qualification, not silently promoted into an all-issued guarantee. Only documentation was read; the service was not called.

- **Competent formation procedure.** [Court Registration Department Internal Rules, current source link](https://www.riigiteataja.ee/akt/102062026008), and [the reviewed 2023 consolidation, §90](https://www.riigiteataja.ee/akt/128012023004), delegate code assignment to the procedure established by RIK. [RIK's 23 May 2025 RIHA data dictionary](https://www.riha.ee/api/v1/systems/arireg/files/957579b9-2b4d-4fa1-8d01-e0a5edc09376), glossary `registrikood`, names the same commercial-register identity. SOURCED delegation and identity; the ordinary arithmetic, complete prefixes and exception catalogue remain unqualified. No rule is borrowed from personal-code formation.

- **Separate tax-register code.** [Maksukohustuslaste registri põhimäärus, supplied consolidation, §59](https://www.riigiteataja.ee/akt/113052026010) names the tax-register code: “Juriidilise isiku, riigi- või kohaliku omavalitsuse üksuse asutuse või muu õigusliku moodustise registreerimisel seadusest tuleneval alusel antakse talle registrikood.” It specifies a 6-led context and 7-3-1 control. [Tax and Customs Board nonresident guidance](https://emta.ee/en/business-client/registration-business/non-residents-e-residents/registration-non-resident) distinguishes a commercial-register code from a tax-register-issued code and from VAT. SOURCED distinction. This is not the normative algorithm for ordinary commercial-registry codes and is not implemented by this type. Numeric lexical overlap cannot identify the issuing register.

- **Input tolerance and textual storage.** Outer six-byte ASCII trim, no internal separators or country prefix, string accessors, Raw/Masked and safe typed errors are library contracts. Library presentation policy, without allocation or legal-status semantics.

**Search scope and broader acceptance.**

The source search covered the supplied Commercial Register Act and tax-register
instrument, current and historical court internal-rule references, RIK's portal
and help pages, public REST/XML documentation, RIHA register metadata and the
actual 23 May 2025 data dictionary, RIK's public portal application JavaScript
2.19.0, the jurisdiction-supplied OECD sheet, and official healthcare data-format
guidance naming the eight-digit business-register code. Search terms included
`registrikoodi moodustamine`, `kontrollnumber`, `kontrolljärk`, `algoritm`,
`kaalud`, `registrikoodi andmise kord` and their English equivalents. The search
did not acquire RIK's competent ordinary formation procedure. This is a report
of the reviewed material, not an assertion that no public document exists.

**UNSOURCED acceptance residual `ee-registrikood-formation-unchecked`:** all
100,000,000 eight-digit strings are accepted structurally. This includes leading
zeros and every leading digit, all ten terminal variants, unallocated values,
ordinary checksum failures and numeric strings that could belong to a separate
issuing context. The extra accepted population cannot be quantified against the
unacquired complete formation/exception rules. Its cost is false-positive
exposure; existence, registration, issuing context and legal form remain unknown.
The identifier does not gain checksum, component or region-table detection
evidence. The ordinary checksum and prefix descriptions must not be represented
as enforced behavior in examples or integrations.

Historical nonconforming codes and alternative-width identities were investigated
without locating an identity-qualified comprehensive catalogue. This API covers
the sourced ordinary eight-position representation; it does not pad shorter
values or assert coverage of every code ever issued. Missing broader historical
and issued-population coverage is an explicit open issued-example risk. It is not closed
by a document or by a few matching illustrations.

**Specimens, tests and generation.**

RIK publishes its own code `70000310` on its [official Contacts page](https://www.rik.ee/en/asutusest/kontaktid). It is a minimal bounded
issued specimen, separate from synthetic lexical probes. No real personal code,
holder profile, live register lookup or status query is used. The per-type tests
independently cover all decimal
characters at every position, zeros, last-position alternatives, widths,
normalization, error reasons, redaction and actual sensitive argument traces.
They deliberately do not ratify an unqualified checksum algorithm. A source-only
fault controller requires five applied defects to produce assertion failures,
then exact restoration. The minimal issued corpus is rebuilt from the public
contact page by `tests/EE/Registrikood/build-issued.py`; the extractor's labelled
code, width, uniqueness and institution-context checks were discriminated before
the captured result was accepted.

Runtime code performs no
network request. Validation establishes no allocation, existence, active
registration, holder identity, legal status, uniqueness or nonassignment. VAT
(`ee.vat`), personal code (`ee.isikukood`) and the tax-register §59 context remain
distinct. No conversion to any of them is inferred.

**Native generation.**

Eight decimal places, including leading zeros, in the ordinary Estonian organisation registry-code field. Draw 0–99999999 once and pad to eight places. The commercial register’s ordinary control and its historical exceptions are unqualified. Every position is selected by the library. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/estonia-tin.pdf
[source-2]: https://www.emta.ee/en/business-client/taxes-and-payment/value-added-tax/registration-vat-payer/vat-number-validation
