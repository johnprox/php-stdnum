# Netherlands

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Dutch Business Register number (KVK-nummer)](#nl-kvk-provenance)
- [Dutch institution code (BRIN)](#nl-brin-provenance)
- [Dutch onderwijsnummer](#nl-onderwijsnummer-provenance)
- [Dutch passport numbers: current and historical lexical envelope](#nl-passport-provenance)
- [Dutch RSIN](#nl-rsin-provenance)
- [BSN](#nl-bsn-provenance)
- [Dutch VAT (btw-id)](#nl-btw-provenance)
- [PostNL postcode in the European Netherlands](#nl-postcode-provenance)

<a id="nl-kvk-provenance"></a>

## Dutch Business Register number (KVK-nummer)

`nl.kvk` · `Stdnum\NL\Kvk`

**PASS for the published current eight-digit representation.** `nl.kvk` is the Netherlands Chamber of Commerce's registration number for a business or organisation entered in the Handelsregister. The Chamber states “Je bedrijf of organisatie heeft een KVK-nummer van acht cijfers.” Its data model gives the same field and width and distinguishes the RSIN and twelve-digit establishment number. Dutch VAT identification, assigned separately by the tax authority, and the international LEI have separate issuing identities. [Chamber guide](https://www.kvk.nl/over-het-handelsregister/kvk-nummer-alles-wat-je-moet-weten/), [KVK basic-profile schema](https://developers.kvk.nl/nl/documentation/basisprofiel-api), [KVK on VAT registration](https://www.kvk.nl/starten/een-btw-nummer-opzoeken-hoe-doe-ik-dat/)

- **Width, alphabet and canonical spelling.** **SOURCED.** The register's API field is described as “Nederlands KVK-nummer. Bestaat uit 8 cijfers.” Its test table displays contiguous decimal digits. Accept exactly eight ASCII digits and retain leading zeros, including multiple zeros. A seven-digit transcription, grouping characters, a KVK label, or appended branch positions fail. The limited parser covers the current independent field. It makes no conversion or retrospective coverage claim for earlier register extracts. [KVK data model](https://developers.kvk.nl/nl/documentation/basisprofiel-api), [KVK fictitious test data][source-1].

- **Allocation and control.** **UNSOURCED** for a rejecting arithmetic control, historical/regional prefix table or allocated serial range. The Chamber's register guide, exchange schema and examples qualify the field representation. Every eight-digit string passes, including all-zero or mistyped input. Applying the BSN/RSIN eleven test here would import an unrelated rule. The finite issuing-authority test register provides positive examples, without requiring a lookup of a company or natural person. [KVK register guide](https://www.kvk.nl/over-het-handelsregister/kvk-nummer-alles-wat-je-moet-weten/), [KVK test environment][source-1].

The Faker chooses an unchanged entry from the Chamber's fictitious test table. It uses the two NV, two BV and three stichting numbers in source order, with one portable random draw. Seed 42 gives `69599068`. A positive result cannot establish assignment, nonassignment, uniqueness, authority to act, status or a connection to an actual business. KVK registrations may concern sole proprietors. String conversion and JSON return canonical text. Select the masked format for display.

<a id="nl-brin-provenance"></a>

## Dutch institution code (BRIN)

`nl.brin` · `Stdnum\NL\Brin`

**PARTIAL, with a two-example Faker.** The Dutch education administration DUO uses the *instellingscode*, formerly the BRIN number, to identify a recognised educational institution in RIO. Its higher-education exchange specification defines the BRIN as “Een unieke code voor een onderwijsinstelling”. The PublicIdentity facet covers this public organisational identity. An onderwijsnummer or BSN belongs to a learner and has a separate field. [DUO higher-education exchange requirements][source-2], [DUO B3/B4 guidance, question on instellingscode][source-3].

- **Field, case and zeros.** **SOURCED.** DUO's BRIN field specifies “2 cijfers gevolgd door 2 hoofdletters”. It occupies four unseparated positions. The interface accepts two ASCII digits followed by two uppercase ASCII letters and preserves the digits exactly. The 2009 ministerial specification already defined an alphanumeric four-position BRIN. Current DUO manuals record the change of field name and display institutional examples. Lowercase input or inserted punctuation fails the specified exchange spelling. [DUO higher-education specification, BRIN][source-2], [ministerial BVE exchange regulation, 2009](https://zoek.officielebekendmakingen.nl/stcrt-2009-20663.html), [DUO B3/B4 manual][source-3].

- **Site.** **SOURCED.** The Facet import specification and higher-education messages distinguish BRIN and BrinVolgnummer, a separate two-digit field. A site-qualified six-position identifier cannot be ingested as an institution code. Truncating it would discard which site was supplied. [DUO Facet import appendix, columns A and B](https://www.duo.nl/zakelijk/images/bijlage-importbestanden.pdf), [DUO higher-education exchange fields][source-2].

- **Allocation and historical presentation.** **UNSOURCED** for a universal verifier, complete historic allocation list or any other unconditional series exclusion. The received spelling cannot establish recognition, active operation or an institution's sites. Historical spellings beyond the documented compact field remain unqualified. Ordinary formatting, string and JSON disclose the public code. Explicit masked output redacts all four positions. [DUO B3/B4 manual][source-3].

- **Generation.** **SOURCED** for the two school examples in the educational distribution sector's acceptance specification. SEM/Edu-K explicitly names the Somtoday and Magister fictional schools and prints their BRINs 06SS and 10SS in that order. Select one by a single portable draw over indices zero and one. Seed 42 selects 10SS. The clock has no effect. These published test identities can repeat and confer no guarantee of permanent exclusion from the national register. [SEM/Edu-K 2025–26 agreement v3, pp. 42–43](https://www.stichtingsem.org/wp-content/uploads/sites/63/2025/06/Edu-K-Afspraken-Digitale-Leermiddelen-Distributie-en-Toegang-vo-en-mbo-2025-2026-3.0.pdf).

DUO’s examples and the designated fictional schools corroborate the field without an institution lookup. Python 2.2's nl.brin also accepts a site suffix and normalises additional user spellings. These broader behaviours are outside the four-position institution field.

<a id="nl-onderwijsnummer-provenance"></a>

## Dutch onderwijsnummer

`nl.onderwijsnummer` · `Stdnum\NL\Onderwijsnummer`

**PARTIAL.** DUO assigns a persoonsgebonden onderwijsnummer when a student's BSN is unavailable or unverifiable. The MBO exchange specification names the field **Onderwijsnummer** and describes the student as “niet of niet verifieerbaar over een BSN” (without a verifiable BSN). The older primary-school regulation describes DUO's assignment for BRON when no sofinummer could be established. The civil BSN, institutional BRIN, local student number and education number have different issuers or functions. The Person facet identifies the student; it conveys no enrolment, residence or BSN status. [DUO MBO exchange specification, v4.9, 1 October 2026](https://duo.nl/zakelijk/images/pve-mbo-instellingen.pdf), [Staatscourant 2010, nr. 29, education-number field and check 751](https://zoek.officielebekendmakingen.nl/stcrt-2010-29.html).

- **Width and spelling.** **SOURCED.** The MBO specification says “Het onderwijsnummer moet 9 cijfers bevatten” and requires any initial zeros in the exchange. Accept exactly nine contiguous ASCII digits and preserve all of them. Punctuation, shortened integer input or an undocumented historic typography can be refused. [DUO MBO exchange specification, Onderwijsnummer](https://duo.nl/zakelijk/images/pve-mbo-instellingen.pdf).

- **Control.** **SOURCED.** The July 2026 HO specification, control `onderwijsnummer_onbekend`, explicitly names the onderwijsnummer and sets the remainder of the sum of the first eight digits weighted 9 through 2 **equal to** the ninth digit plus five. Thus remainders 0–4 have no corresponding decimal check digit. Remainders 5–10 require digits 0–5 respectively. The 2010 primary-school rule prints the same equation. An extra modulo on the right or the separate BSN equation can change the verdict. Passing arithmetic alone cannot establish a DUO registration. [DUO HO exchange specification, v26.3.1, 17 July 2026][source-2], [historical PO/WEC check 751](https://zoek.officielebekendmakingen.nl/stcrt-2010-29.html).

- **Prefix and historical allocation.** **UNSOURCED** for an exhaustive first-position rule or issue range. The historical and current field/control specifications above do not restrict the leading digit. A checksum-valid unused prefix can pass. A narrower range could discard issued numbers. No student existence service was used; population coverage before the historical specification and unusual registrations remain open.

Independent synthetic vectors exercise each weight and all eleven body remainders, including impossible check digits and positive values beginning with zero. DUO's Loket test XML fills the separate BSN field and leaves `onderwijsnummer` empty. The BSN test catalogue cannot establish a reserved education-number series. The reviewed DUO sources yielded no designated education-number generation catalogue or allocation-safe domain. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. [DUO Loket exchange agreement, Element Persoon](https://duo.nl/zakelijk/images/afspraken-levering-loket-onderwijsdeelnemers.pdf), [BSN qualification](nl.md#nl-bsn-provenance).

**Native test-data construction.** Seven padded body digits and a final body digit of zero if its residue is 5–10, or three if the residue is 0–4. The control equals the resulting residue minus five. Changing the last body digit from 0 to 3 adds six to the weighted sum. For initial residues 0–4, the new residues are 6–10.

<a id="nl-passport-provenance"></a>

## Dutch passport numbers: current and historical lexical envelope

`nl.passport` · `Stdnum\NL\Passport`

`Stdnum\NL\Passport` accepts nine bare characters:
two uppercase ASCII letters other than O, six uppercase non-O letters or decimal
digits, and a final decimal digit. Significant zeros remain accepted because
they are documented historical numbering. This is **FORMAT_ONLY**, with
**PARTIAL country/history/document-class coverage**. Parsing neither determines a
document class nor asserts that a number is currently issuable. There is no
national checksum, allocation, issue-date or expiry test. TD3 is unchanged.

The following sources were read on 13 November 2026. The grades apply to each
rule, not to the complete type.

1. **Identifier, width, positional grammar and O exclusion — SOURCED.** RvIG's
   [numbering guidance](https://www.rvig.nl/node/356) explicitly asks
   “Hoe is het paspoortnummer of identiteitskaartnummer opgebouwd?” and states
   “De letter 'O' komt in de documentnummers nooit voor.” It gives letters in
   positions 1–2, letters or digits in 3–8 and a digit at 9. This concerns the
   printed passport/identity-card document number, not the citizen service
   number, a Card Access Number or an ICAO MRZ control. The issuer's
   [2014 guide](https://www.rvig.nl/kenmerken-paspoorten-identiteitskaart-2014-EN),
   headed “Features of Dutch passports and Dutch identity card 2014”, places the
   number on passport data/paper pages and repeats that composition. It identifies
   the model introduced 9 March 2014. The
   [2021 guide](https://www.rvig.nl/kenmerken-paspoorten-2021-EN), headed
   “Features of the Dutch passports 2021”, independently repeats it in section 5,
   Document number. That guide dates the new national model to 30 August 2021,
   with other passport designs introduced during November 2021.

2. **Current 2024 model — SOURCED independently.** RvIG's current
   [travel-document directory](https://www.rvig.nl/traveldocuments) links the 2024
   model. Its [September 2024 brochure](https://www.rvig.nl/media/1001/download),
   headed “Kenmerken Nederlandse paspoorten 2024”, dates introduction to the end
   of September 2024. Printed page 8, section 5, Documentnummer, repeats the
   two-letter/six-alphanumeric/final-digit composition and excludes O and zero.
   The actual 15-page PDF was read with layout-preserving extraction and page 8
   was visually inspected: 6,049,768 bytes, SHA-256
   `add830d8ff29e85ba1a6e60d81cc0269069f5c7e36a6bbeb9d85c7e178339e8b`.
   No source PDF or image is included in the package.

3. **Historical zero versus new issuance — SOURCED.** The 2014 guide explicitly
   permits digit zero. The general RvIG numbering guidance dates its removal
   from newly issued passports and identity cards to **1 December 2019**. The
   2021 and 2024 guides exclude zero for their own models. The parser therefore
   preserves zeros without pretending to know a number's issue date. Applying
   the current no-zero rule universally would reject the documented historical
   family. The 2024 specimen placeholder itself contains zero; a placeholder is
   not an allocation rule and does not override the written issuance distinction.

4. **Document classes — SOURCED context; no universal historical prefix ban.**
   RvIG's [document-type table](https://www.rvig.nl/reisdocumentsoort-categorie-12-persoonslijst)
   maps the current first letters N to national, B to business, D to diplomatic
   and S to service passports. It separately maps I to an identity card, A to an
   alien's travel document and R to a refugee travel document. Second/facilities
   passports have their own rows. The table concerns current registered document
   classes, omits emergency passports and laissez-passers from that listing, and
   does not establish a complete historical prefix allocation. A modern N-prefix
   subset is justified for generation. No historical prefix whitelist is imposed
   on parsing: I/A/R-shaped text can satisfy the same broad grammar. A successful
   parse consequently cannot distinguish a national passport from these related
   documents. Neither the shared shape nor a specimen's prefix establishes class.
   The live 2014 webpage now reuses 2021 specimen pictures, so those images are
   not treated as independent historical prefix evidence.

5. **ASCII alphabet and allocation residual — UNSOURCED acceptance
   (`nl-passport-alphabet-allocation`).** Official positional descriptions and
   capital-letter illustrations justify the exact uppercase ASCII representation;
   no complete historical series/allocation table was qualified. All 25 non-O
   letters remain eligible in both initial positions and all 35 non-O uppercase
   alphanumeric characters in each middle position. The envelope admits
   11,489,160,156,250 strings, including historical zeros and class-overlapping
   prefixes, rather than only current N-prefixed allocations. This is deliberate
   false-positive exposure in a lexical API, not a claim that every string can be
   issued. No normalization, transliteration, trimming, OCR repair or separator
   removal is performed. The final digit is retained as part of the number;
   the reviewed issuer guides do not qualify a national checksum algorithm.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

Generated strings carry no guarantee of issuance, fictional holder, nonassignment,
reservation, uniqueness, authenticity, ownership, expiry or travel eligibility.
They may coincide with issued numbers. Historical zero-containing forms parse
but are not generated. No allocation retry or network lookup is performed.

**Sensitive data, integrations and comparisons.**

String conversion and JSON return canonical text. Select the masked format for display. `value()`, `compact()` and explicit Raw
formatting disclose exact input. Typed framework fields support editing and persistence.

The inspected stdnum-js 1.16.0 module `src/nl/passport.ts`, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`f92f96e50ede6c4694d2822e482d35789774a4a19b73e0c493d41e6ba24c2926`,
accepts O for simplicity despite citing its exclusion and normalizes selected
separators. It is a comparison, not an issuing specification. Its mapping remains
PARTIAL; module identity coverage does not imply semantic parity.

<a id="nl-rsin-provenance"></a>

## Dutch RSIN

`nl.rsin` · `Stdnum\NL\Rsin`

**PASS for structure and the finite test generator.** KVK calls the RSIN the “Legal Entities and Partnerships Information Number”. Its register guide describes the standalone field as “Dit identificatienummer bestaat uit 9 cijfers.” Legal persons and partnerships receive an RSIN. Sole proprietors have a different identification arrangement. The KVK number identifies a registration and the twelve-digit establishment number identifies a branch. Dutch VAT and EORI can contain an RSIN but have their own fields and rules. [KVK on RSIN](https://www.kvk.nl/en/about-the-business-register/rsin-number/), [KVK register guide, pp. 3–4](https://production-site-en.kvk.bloomreach.cloud/binaries/content/assets/kvkwebsite-nl/categorie/handelsregister/de_nummers_van_het_handelsregister.pdf), [KVK data model](https://developers.kvk.nl/nl/documentation/zoeken-api)

- **Representation and transition.** **SOURCED.** Preserve all nine ASCII digits, including initial zeros. Accept compact text or the guide's printed grouping of four, two and three digits separated by single spaces. On 6 December 2010 KVK introduced the RSIN. Existing registered legal persons and partnerships retained their fiscal number. For an organisation with a Fi-number that registers later, KVK's agreement with the tax authority provides for reuse of that number after matching the entity. A historical Fi-number alone cannot establish an RSIN assignment. [KVK guide, pp. 3–10](https://production-site-en.kvk.bloomreach.cloud/binaries/content/assets/kvkwebsite-nl/categorie/handelsregister/de_nummers_van_het_handelsregister.pdf), [KVK government business portal](https://business.gov.nl/running-your-business/administration/an-rsin-number-for-your-business/), [KVK–Belastingdienst agreement](https://download.belastingdienst.nl/belastingdienst/docs/convenant_kamer_van_koophandel_al9411z2ed.pdf).

- **Eleven test.** **SOURCED.** The guide names the modulo-11 check. Belastingdienst's direct RSIN guidance states “Wij controleren of het opgegeven RSIN voldoet aan de elfproef.” Tax specification 0014.1 supplies the equation. Multiply the first eight digits from left to right by 9 through 2. The remainder modulo 11 must equal the final decimal digit. A remainder of ten has no decimal verifier. The national government's published entry for KVK itself and the seven KVK test profiles agree with the equation. The guide's illustrative organisation scenarios include invalid check digits and supply evidence only for grouping. [Direct RSIN guidance](https://gegevensportaal.belastingdienst.nl/fatca/faq/), [tax specification §3.2, 0014.1](https://download.belastingdienst.nl/belastingdienst/docs/gegevens_aangifte_loonheffingen_2024_lh9861t41fd.pdf), [government entry for KVK](https://organisaties.overheid.nl/28212139/Kamer_van_Koophandel).

- **Prefix and allocation.** **UNSOURCED** for universal allocation limits across ordinary and inherited RSINs. Belastingdienst distinguishes the standalone field from its additional restrictions on VAT and payroll number components. Accept checksum-conforming zero prefixes, including the arithmetic all-zero boundary. Unallocated values can pass. Dotted or abbreviated transcriptions and malformed groupings require conversion to an accepted spelling. [Belastingdienst reporting rules, identifier table](https://www.sbr-nl.nl/sites/default/files/bestanden/taxonomie/NT19_BD_20241211%20Reporting%20Rules.pdf).

- **Faker.** **SOURCED.** KVK publishes a test environment with explicitly fictional profiles. The generator chooses one unmodified RSIN from the owner field of the two NVs, two BVs and three foundations in the published table order. It uses one portable random draw, checks the same equation, and yields `858311537` for seed 42. Only seven numeric facts are retained. KVK's responses, code and other profile data stay outside the package. No names, owners, production-register records or keys are needed at runtime. KVK's production-register terms define their data as registered information or deposited documents. The sandbox explicitly identifies its separate test data as fictional. No rights to the register, profiles or guide are asserted. [KVK test population and owner profile documentation][source-1], [KVK usage terms §§1.3, 4](https://developers.kvk.nl/cms/api/uploads/Gebruiksvoorwaarden_Verstrekking_en_Gebruik_Handelsregistergegevens.pdf).

RVO identifies the risk of using an RSIN to request information from public bodies. String conversion and JSON return canonical text. Select the masked format for display. Offline success gives no ownership, allocation, continued registration, tax, VAT or EORI status, or uniqueness guarantee. [RVO disclosure decision](https://open.overheid.nl/documenten/6ba9a5e8-eeab-43cb-94bf-baa3b8027777/file)

<a id="nl-bsn-provenance"></a>

## BSN

`nl.bsn` · `Stdnum\NL\Bsn`

Canonical 9 digits after optional 8-digit left-padding;nonzero complete value and negative-final elfproef.

**Generation.** Nine digits satisfying negative-final-weight elfproef; never all zero.

### Validation rules

- Whitespace, '.' and '-' are stripped before any check. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: 8 or 9 digits, else InvalidLength (1-7 digits are refused). **Sourced**.
- Canonical form: an 8-digit input is left-padded with a zero to the canonical 9 digits before the remaining checks. **Sourced**.
- All-zero value: 000000000 is rejected as InvalidFormat although it passes the 11-test arithmetically (`nl-bsn-reject-all-zero`). **Corroborated**. The risk of excluding an issued number remains open because there is no public check for this personal identifier.
- Elfproof (11-test): 9*d1 + 8*d2 + 7*d3 + 6*d4 + 5*d5 + 4*d6 + 3*d7 + 2*d8 - 1*d9 must be divisible by 11, else InvalidChecksum. **Sourced**.

**Rule sources**

- [RvIG, Logisch Ontwerp BSN 2024.Q1, footnote 22, pp. 30-31 (nl.bsn; National civil number rules section 4)][source-4] — Rijksdienst voor Identiteitsgegevens (RvIG), 2024.Q1. «RvIG's *Logisch Ontwerp BSN* defines the element as numeric `Lengte 8..9`» «RvIG *"Logisch Ontwerp BSN 2024.Q1"*, footnote 22, pp. 30-31): *"(9*s0) + (8*s1) + (7*s2) + (6*s3) + (5*s4) + (4*s5) + (3*s6) + (2*s7) + (-1*s8) is deelbaar door 11.»
- python-stdnum's int(number) <= 0 guard and the issuance convention.

### Limits of the evidence

`nl-bsn-reject-all-zero` remains CORROBORATED in `Registry\Provenance`: no
explicit all-zero exclusion was established in the re-read RvIG formation text.
The generator avoids zero to satisfy the existing constructor. No public
personal-identifier existence oracle is available; the missing reality test
remains an open risk. Formation evidence does not establish an allocated BSN.

### Issuance and scope

**Identifier `NL.BSN` — Burgerservicenummer.**

- **Issuing authority:** Allocated on registration in the Basisregistratie personen (BRP) via a Dutch municipality, or via an RNI desk for non-residents; defined for tax purposes by AWR art. 2(3)(j) by reference to the Wet algemene bepalingen burgerservicenummer
- **English name:** Citizen service number
- **Structure as published:** 9 digits N1..N9; N9 is a check digit: ((N1*9)+(N2*8)+(N3*7)+(N4*6)+(N5*5)+(N6*4)+(N7*3)+(N8*2)) modulo 11; if the remainder is 10 the number is not valid.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S2`). «Het burgerservicenummer (bsn) is uw eigen persoonsnummer. … U krijgt een bsn als u zich inschrijft bij een Nederlandse gemeente.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S3`). «Artikel 49a: Bij ministeriële regeling wordt aangewezen degene die is gehouden bij het verrichten van de in die ministeriële regeling aan te wijzen werkzaamheden het burgerservicenummer te gebruiken ten behoeve van de rijksbelastingdienst. …».
- **Vat** — distinct identifier, not declared (`S4`).
- **Company** — distinct identifier, not declared (`S1`).

### Sources

- [Netherlands - Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/netherlands-tin.pdf). OECD (jurisdiction-supplied by the Netherlands). Current, accessed 2026-07-23. `S1`. Exact quotation unverified.

- [Burgerservicenummer - wat is het, waar vind ik het en hoe vraag ik het aan?](https://www.belastingdienst.nl/wps/wcm/connect/bldcontentnl/belastingdienst/prive/aangifte_doen/praktische_informatie/burgerservicenummer/burgerservicenummer). Belastingdienst (Netherlands Tax Administration). Current, accessed 2026-07-23. `S2`. «Het burgerservicenummer (bsn) is uw eigen persoonsnummer.»

- [Algemene wet inzake rijksbelastingen (AWR), consolidated text in force from 2026-10-01](https://wetten.overheid.nl/BWBR0002320/2026-10-01). Staat der Nederlanden — wetten.overheid.nl official consolidation. Current, accessed 2026-11-02. `S3`. Exact quotation unverified.

- [Nummers voor de btw][source-5]. Ondernemersplein (overheid.nl — official Dutch government business portal). Current, accessed 2026-07-23. `S4`. «Voor eenmanszaken bestaat het btw-id uit de landcode NL, 9 cijfers, de letter 'B' en 2 cijfers. Uw burgerservicenummer (BSN) zit niet verwerkt in het btw-id.»

- **administration number (A-nummer)** (`nl-a-nummer`, related type `Stdnum\NL\Bsn`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [Wet basisregistratie personen, art. 4.9](https://wetten.overheid.nl/BWBR0033715/) — wetten.overheid.nl, in force from 01-10-2026; [Logisch Ontwerp BRP, versie 2026.Q3, element 01.10](https://www.rvig.nl/media/1126/download) — Rijksdienst voor Identiteitsgegevens, 1 juli 2026. The administration number of the basisregistratie personen — distinct from the BSN `NL\Bsn` models, and kept until a date set by royal decree. Wet basisregistratie personen art. 4.9 (wetten.overheid.nl, in force from 01-10-2026): «1 Naast de in artikel 2.7 bedoelde algemene gegevens worden tot een bij koninklijk besluit te bepalen datum over de op grond van hoofdstuk 2, afdeling 1, paragraaf 2 ingeschreven personen de volgende algemene gegevens opgenomen: a. het administratienummer van de ingeschrevene;» The register's specification, RvIG *Logisch Ontwerp BRP* versie 2026.Q3 (1 juli 2026): «Elementnummer 01.10 Elementnaam A‑nummer Toelichting Het administratienummer, bedoeld in artikel 4.9 van de Wet BRP. Lengte 10 Type Numeriek» with the conditions `Indien het nummer per cijfer wordt aangeduid (a0 a1 a2 a3 a4 a5 a6 a7 a8 a9), dan zijn de volgende voorwaarden te controleren: • a0 is altijd ongelijk aan nul "0"; • 2 opeenvolgende cijfers zijn ongelijk; • a0+a1+…+a9 is deelbaar door 11, met rest 0 of 5; • (1*a0)+(2*a1)+(4*a2)+…+(512*a9) is deelbaar door 11;` `NL\Bsn` (eight or nine digits) refused it as `InvalidLength`, indistinguishable from a typo. The matcher normalises as `NL\Bsn` does (whitespace, `.` and `-`) and claims ten digits meeting the first four conditions, which about 6 in 1,000 random ten-digit strings do. It cannot claim a valid BSN, by construction: ten digits against at most nine, consulted only at the length rejection. RESIDUAL: (a) uniqueness, the fifth condition, cannot be checked offline; (b) a V-nummer (`nl-v-nummer`, also ten digits) that happens to meet the conditions is labelled this class; (c) no public existence service is available for this personal identifier.
- **foreign national number (V-nummer)** (`nl-v-nummer`, related type `Stdnum\NL\Bsn`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Uw (oude) verblijfsvergunning, Publicatie-nr. 1320](https://ind.nl/Formulieren/1320.pdf) — Immigratie- en Naturalisatiedienst, Januari 2025; [Frequently asked questions](https://ind.nl/en/service-and-contact/frequently-asked-questions) — Immigratie- en Naturalisatiedienst, current. The number the Immigratie- en Naturalisatiedienst gives everyone who applies for a residence permit. IND, *Uw (oude) verblijfsvergunning* (Publicatie-nr. 1320, Januari 2025): «V-nummer: onderaan de verblijfsvergunning staan de tien cijfers van uw V-nummer. Dat nummer staat achter de letters VNR.» IND, frequently asked questions: «What is the V-number? V-number stands for foreign national number. Anyone who applies for a residence permit will be given this number. You'll find the number in the letters from the IND. You will also find it on the back of your residence card, after the letters VNR at the bottom.» `NL\Bsn` reports `InvalidLength` for ten digits unless they match the A-nummer rules, in which case it reports `UnsupportedIdentifierClass`. No `matches` predicate: ten digits is the only published property, with no check digit, so every ten-digit string would be claimed, and the A-nummer (`nl-a-nummer`) has the same width.

Further source material: [RvIG LO BSN download](https://www.rvig.nl/media/799/download) · [Logisch Ontwerp BSN](https://www.rvig.nl/logisch-ontwerp-bsn) · [test guidance](https://www.rvig.nl/testbestanden-bvbsn) · [test BSN/A-number omnummertabel](https://www.rvig.nl/test-bsn-a-nummers-omnummertabel)

<a id="nl-btw-provenance"></a>

## Dutch VAT (btw-id)

`nl.vat` · `Stdnum\NL\Vat`

The national value has nine digits, the letter `B` and two more digits. The parser accepts the historical elfproef or the MOD 97,10 check on the full value prefixed with `NL`.

**Generation.** The generator uses the modern form. It draws nine digits, adds `B` and computes the two check digits (`02` through `98`) using ISO 7064 MOD 97,10. The calculation includes the `NL` prefix.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'NL' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'NL' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation only the digits 0-9 and the letter B may appear; an empty value or any other character -> InvalidFormat. **Sourced**.
- Length: exactly 12 characters after normalisation, else InvalidLength; a zero-stripped identifier is not re-padded (1216120B01 -> InvalidLength, a documented divergence from python-stdnum). **Sourced**.
- Shape: 9 digits, the literal 'B' at index 9, 2 digits (identifier + B + subnumber), else InvalidFormat. **Sourced**.
- Checksum path 1 (elfproof / Dutch 11-test): the weighted sum of the first eight identifier digits with weights 9,8,7,6,5,4,3,2, mod 11, equals the ninth digit (older RSIN/BSN-derived identifiers, issued before 2020). The value is valid if EITHER path passes, else InvalidChecksum (`nl-vat-checks`). **Corroborated**.
- Checksum path 2 (ISO 7064 MOD 97,10): 'NL' + the 12 characters, letters mapped A=10..Z=35, leaves remainder 1 mod 97 (identifiers issued since the 2020 reform, not BSN-derived). The value is valid if EITHER path passes, else InvalidChecksum (`nl-vat-checks`) (`nl-vat-mod97-noncanonical`). **Corroborated**.
- NOT enforced: no 'identifier/subnumber must be nonzero' rule; the all-zero 000000000B00 passes the elfproof and validates (python-stdnum rejects it), offline validation cannot confirm a VAT registration (`nl-vat-zero-parts`). **No separate grade**.

**Rule sources**

- [Ondernemersplein, 'Nummers voor de btw'; nl.vat also cites the EU/TAXUD member-state table and the Belastingdienst btw-identificatienummer description][source-5] — Ondernemersplein (overheid.nl — official Dutch government business portal), retrieved 2026-07-23 (status: current). «Voor eenmanszaken bestaat het btw-id uit de landcode NL, 9 cijfers, de letter 'B' en 2 cijfers»
- the long-established RSIN/BSN 11-test, corroborated by the algorithm-constructed anchor 001216120B01.
- [business.gov.nl's published worked example NL000099998B57; the same example is printed on Ondernemersplein 'Nummers voor de btw'][source-5] — business.gov.nl (the KVK / Ministry of Economic Affairs business portal), per nl.vat; Ondernemersplein (overheid.nl) per table S4, retrieved 2026-07-23 (status: current). «Een voorbeeld van een btw-id: NL000099998B57.»

### Limits of the evidence

- **CORROBORATED.** btw-id checks (elfproef and ISO 7064 MOD 97,10 over "NL"+number) (`nl-vat-checks`). BMF November 2020 pp. 14–17 explicitly defines both computations, modern parallel populations, NL prefix participation and final pair 02–98. The Belastingdienst format page read 2026-11-05 gives no arithmetic. BMF is an independent official cross-country witness; the business.gov.nl specimen is another witness, and python-stdnum with its derivatives one implementation lineage. **Open question.** A Dutch issuing-authority publication of the btw-id checksums; BMF does not meet Authority and scope's issuing-body definition.

### Issuance and scope

**Identifier `NL.BTW-ID` — Btw-identificatienummer.**

- **Issuing authority:** Belastingdienst
- **English name:** VAT identification number
- **Structure as published:** Sole traders: country code NL + 9 digits + the letter 'B' + 2 digits. Other legal forms: country code NL + the RSIN + the letter 'B' + 2 digits. Published example: NL000099998B57.

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S4`).
- **Tax** — distinct identifier, not declared (`S4`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S4`). «Het btw-identificatienummer (btw-id) gebruikt u bij contact met klanten en leveranciers. U zet het btw-id bijvoorbeeld op uw briefpapier, facturen en website. Ook gebruikt u het als u zakendoet binnen de Europese Unie (EU).».
- **Company** — ambiguous, not declared (`S4`). «Voor eenmanszaken bestaat het btw-id uit de landcode NL, 9 cijfers, de letter 'B' en 2 cijfers … Voor andere rechtsvormen bestaat het btw-id uit de landcode NL, hun Rechtspersonen en Samenwerkingsverbanden Informatienummer (RSIN), …».

### Sources

- [Nummers voor de btw][source-5]. Ondernemersplein (overheid.nl — official Dutch government business portal). Current, accessed 2026-07-23. `S4`. «U gebruikt 2 nummers voor de btw: het btw-identificatienummer en het omzetbelastingnummer. U ontvangt deze nummers van de Belastingdienst nadat u uw bedrijf heeft ingeschreven bij KVK. … Een voorbeeld van een btw-id: NL000099998B57.»

### Related identifiers

- **`NL.RSIN` — Rechtspersonen en Samenwerkingsverbanden Informatienummer** (Allocated at entry in the handelsregister (KVK); used by the Belastingdienst). The authority issues it for: tax, company. ⚠ The quote behind tax does not name the identifier. Sources: [OECD (jurisdiction-supplied by the Netherlands)](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/netherlands-tin.pdf), [Ondernemersplein (overheid.nl)][source-5].
- **`NL.OB-NUMMER` — Omzetbelastingnummer** (Belastingdienst). The authority issues it for: person, tax, vat. Sources: [Ondernemersplein (overheid.nl)][source-5].

**Open questions**

- A former BSN-based VAT number can still pass the structural checks. The parser accepts either the 11-test or MOD 97. Use `toHistoricalBsn($asOf)` only for records dated before 2020. A result from `toRsinCandidate()` does not confirm allocation.

Further source material: [BMF, *Information über die Konstruktionsregeln der Umsatzsteuer-Identifikationsnummern (UID)*, November 2020, pp. 14–17](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf) · [btw-id and ob-number page](https://www.belastingdienst.nl/wps/wcm/connect/nl/btw/content/btw-identificatienummer-en-omzetbelastingnummer)

<a id="nl-postcode-provenance"></a>

## PostNL postcode in the European Netherlands

`nl.postcode` · `Stdnum\NL\Postcode`

**SOURCED structural validator and lexical Faker.** In its Dutch address instructions, the UPU calls the postcode “6 alphanumeric characters (4 digits and 2 letters, with a space between the digits and the letters)”. The address format requires the letters in upper case. The examples include 6832 AM, 1052 MA and 6880 AC. PostNL's business API identifies its input as the postal code of a company and explicitly accepts the compact uppercase form. Its “Postal code Pattern” specifies “Four numbers, not starting with 0 followed by two characters not equal to SA/SD/SS.” These restrictions refer to the postcode, separately from the house number and company register number. Accept exactly four ASCII digits starting with 1–9 and two uppercase ASCII letters excluding the three named pairs. Compact form has six characters, printed form one ASCII space after digit four. Lowercase input, legacy letter bans and alternate punctuation have no basis in this profile. [UPU, Netherlands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/nldEn.pdf) · [PostNL, postal code pattern and 1020BC example](https://developer.postnl.nl/documentation-rest/)

**Territory.** The state and PostNL's April 2025 addendum reserves numeric portions 0001–0999 for Caribbean Netherlands and excludes their allocation by PostNL in European Netherlands. BQ assignment and maintenance belong outside this contract. This selector also grants no coverage of AW, CW or SX. It does not ascribe a historic allocation date to accepted letters. [Staatscourant 2025, 13802, §2](https://www.officielebekendmakingen.nl/stcrt-2025-13802.html)

**Generation and assignment.** The generator draws the numeric portion, then the two letters. When the first is S its final alphabet omits A, D and S. Every permitted pair is reachable. Frequency is synthetic. There is no directory or claim about issuance or delivery to any particular street, house, locality or PO box. PostNL's published examples exercise only particular allocated or illustrative combinations.

Python 2.2 accepts lowercase letters, hyphens, extra or misplaced spaces and trailing newlines in the comparative specimens. [Source-adjudicated oracle observations](../../tests/Oracle/fixtures/nl-postcode.json)

[source-1]: https://developers.kvk.nl/nl/documentation/testing
[source-2]: https://www.duo.nl/zakelijk/images/programma-van-eisen-hoger-onderwijs.pdf
[source-3]: https://www.duo.nl/zakelijk/images/handleiding-leveren-inschrijvingsgegevens-en-melden-verzuim-b3-en-b4-scholen.pdf
[source-4]: https://www.rvig.nl/sites/default/files/2023-12/Logisch%20Ontwerp%20BSN%202024.Q1.pdf
[source-5]: https://ondernemersplein.overheid.nl/geldzaken-en-belastingen/omzetbelasting-btw/nummers-voor-de-btw/
