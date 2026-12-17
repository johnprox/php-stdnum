# France

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [NIR](#fr-nir-provenance)
- [French VAT (n° TVA)](#fr-tva-provenance)
- [French code postal](#fr-code-postal-provenance)
- [French passport numbers: a qualified positional representation](#fr-passport-provenance)
- [French personal numéro fiscal (SPI)](#fr-nif-provenance)
- [French SIREN](#fr-siren-provenance)
- [French SIRET](#fr-siret-provenance)
- [French VAT keys and SIREN arithmetic](#fr-vat-key-width-and-siren-luhn)

<a id="fr-nir-provenance"></a>

## NIR

`fr.nir` · `Stdnum\FR\Nir`

**Encoded fields.** The [2022 INSEE RNIPP account, box 1](https://www.insee.fr/fr/information/6665188) states “Le NIR est composé de 13 chiffres” and “1 pour les hommes, 2 pour les femmes”. `getSex(): EncodedSex` reads this marker. `getDateCode(): string` returns YYMM, including administrative months, without a day or century. `getBirthplaceCode(): string` returns the complete five-position place field. It keeps 2A and 2B unchanged. Overseas and foreign codes need their own interpretation.

15-character NIR:sex 1/2,YYMM,department including 2A/2B,commune/order,and 97-complement key; administrative month policy retained.

**Generation.** Complete date 1900..2099 projected to YYMM; sex 1/2, fixed 77131, order 001..999 and 97 complement.

### Validation rules

- Whitespace and '.' are stripped and the value upper-cased (so a lower-case 2a/2b is accepted); no other separator is removed. **No separate grade**.
- The value must be non-empty and contain only the digits 0-9 and the letters A/B, else InvalidFormat. **Sourced**.
- Exactly 15 characters, else InvalidLength. **Sourced**.
- Positions 1-5 and 8-15 must be digits; positions 6-7 (department) must be digits or 2A / 2B, else InvalidFormat. **Sourced**.
- Position 1 (sex) must be 1 or 2, else InvalidComponent. **Sourced**.
- Year (positions 2-3) and month (positions 4-5) are not validated as a date: any digits are accepted, including administrative month codes (00, 20+); no calendar check and no future birth date policy. **Sourced**.
- For the check key, department 2A is replaced by 19 and 2B by 18 in the 13-character body. **Sourced**.
- Positions 14-15 (as an integer) must equal 97 − (first 13 characters mod 97), else InvalidChecksum. **Sourced**.

**Rule sources**

- INSEE / CNAV clé de contrôle — Corsican departments 2A/2B.
- INSEE (NIR structure, per fr.nir). «…identifier that shares the NIR's 15-char structure and mod-97 check key…»
- [INSEE, RNIPP description (information/6665188), Encadré 1](https://www.insee.fr/fr/information/6665188) — INSEE. «**Sex digit (SOURCED).** The first digit is the sex. INSEE's RNIPP description ([information/6665188](https://www.insee.fr/fr/information/6665188), Encadré 1) states verbatim: *"Le NIR est composé de 13 chiffres…»
- INSEE month-code administrative values.
- INSEE / CNAV clé de contrôle.

### Issuance and scope

**Identifier `FR.NIR` — numéro d'inscription au répertoire / numéro de sécurité sociale.**

- **Issuing authority:** INSEE — répertoire national d'identification des personnes physiques (RNIPP)
- **English name:** registration number in the national register of natural persons (social security number)
- **Structure as published:** 13 significant digits + a 2-digit check key (15 in total): sex 1, year 2, month 2, place of birth 5, order number 3, key 2

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`FR-INSEE`). «Toute personne née en France métropolitaine et dans les départements d'outre-mer (DOM) est inscrite au répertoire national d'identification des personnes physiques (RNIPP). …».
- **Tax** — distinct identifier, not declared (`FR-OECD`).
- **Vat** — distinct identifier, not declared (`FR-DGFIP-TVA`).
- **Company** — distinct identifier, not declared (`FR-OECD`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`FR-AMELI`). «Unique et personnel, le numéro de sécurité sociale sert à vous identifier simplement auprès de votre caisse primaire d'assurance maladie, mais aussi de tous les autres organismes de sécurité sociale. …».

### Sources

- [Le numéro de sécurité sociale][source-1]. Caisse nationale de l'Assurance Maladie (ameli.fr). Current, accessed 2026-07-23. `FR-AMELI`. «Unique et personnel, le numéro de sécurité sociale sert à vous identifier simplement auprès de votre caisse primaire d'assurance maladie, mais aussi de tous les autres organismes de sécurité sociale. …»

- [Définition — Numéro d'inscription au répertoire (NIR), last updated 21/05/2019](https://www.insee.fr/fr/metadonnees/definition/c1409). Institut national de la statistique et des études économiques (INSEE). Current, accessed 2026-07-23. `FR-INSEE`. «L'inscription à ce répertoire entraîne l'attribution du numéro d'inscription au répertoire (NIR) qui est utilisé notamment par les organismes d'assurance maladie pour la délivrance des « cartes vitales ». …»

- [France - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `FR-OECD`. «The French name of the TIN is known as the numéro fiscal de référence or numéro SPI.»

- [TIN Country profile: France (FR), version 07/09/2015 — file TIN_-_country_sheet_FR_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `FR-EUTIN`. Exact quotation unverified.

- [Les numéros d'identification — Le numéro de TVA intracommunautaire][source-3]. Direction générale des Finances publiques (impots.gouv.fr). Current, accessed 2026-07-23. `FR-DGFIP-TVA`. «Le numéro de TVA intracommunautaire est un numéro individuel attribué gratuitement par le service des impôts des entreprises (SIE) aux entreprises assujetties à la TVA après obtention de leur numéro SIREN. Ce numéro est national, …»

### Related identifiers

- **`FR.SPI` — numéro fiscal de référence / numéro SPI** (Direction générale des Finances publiques (DGFiP), referential PERS). The authority issues it for: person, tax. Sources: [OECD (jurisdiction-supplied)][source-2], [European Commission, TIN on EUROPA (jurisdiction-supplied)](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip), [Direction générale des Finances publiques (impots.gouv.fr)][source-3], [Caisse nationale de l'Assurance Maladie (ameli.fr)][source-1].

- **Provisional health-insurance NIR, first digit 7 or 8** (`fr-nir-provisional`, fr.nir; distinct from the NIA): declared, not recognised offline (no published shape to match). The provisional waiting number Cnav/SANDIA assign to persons born abroad before their definitive NIR, first digit `7` or `8` (SNDS `IR_NIR_V`: "NIR D UN ASSURE PROVISOIRE (commence par 7 ou 8)"; corroborated by MSA — the finer 7=men/8=women split is by analogy with the NIR `1`/`2` convention, not primary-sourced). It shares the NIR's 15-char struct …

- **tax number of an individual (numéro fiscal, SPI)** (`fr-numero-fiscal`, related type `Stdnum\FR\Nir`). Select `fr.nif` for the personal SPI. Its thirteen digits start with 0–3, and the final three equal the first ten modulo 511. Compact and the official 2–2–3–3–3 layout preserve leading zeros. The NIR and territorial TINs have separate scopes. [Standalone qualification](fr.md#fr-nif-provenance)
- **temporary technical number of the DSN (NTT)** (`fr-ntt`, related type `Stdnum\FR\Nir`): declared, not recognised offline. Sources (retrieved 2026-10-25): [NEODeS Cahier technique DSN, CT2026.1.2](https://www.net-entreprises.fr/media/documentation/dsn-cahier-technique-2026.1.pdf) — written by the Cnav, published by GIP-MDS (net-entreprises.fr), 2025-12-24; [NEODeS Cahier technique DSN, CT2027.1.2](https://www.net-entreprises.fr/media/documentation/dsn-cahier-technique-2027.1.pdf) — written by the Cnav, published by GIP-MDS (net-entreprises.fr), 2026-09-09. The identifier an employer creates, in the format the DSN norm prescribes, to declare an employee whose NIR or NIA it does not yet know. *NEODeS Cahier technique DSN* CT2026.1.2 (2025-12-24, written by the Cnav and published by GIP-MDS on net-entreprises.fr; unchanged in CT2027.1.2): «Le NTT est un identifiant technique unique et invariant permettant à l'employeur de déclarer, dans un temps limité, un individu pour lequel il n'aurait pas connaissance du Numéro d'Inscription au Répertoire ou du Numéro d'Identification d'Attente au moment de l'émission d'une DSN.» and «Il est composé du code sexe de la personne physique qui doit être égal à 1 ou 2, suivi du SIREN de l'entreprise et d'un identifiant unique et pérenne de l'individu dans l'entreprise, comme le Matricule du salarié dans l'entreprise par exemple. Il ne peut pas contenir de caractères "espace".» The rubric's checks add «CCH-13: Le « Numéro technique temporaire - S21.G00.30.020 » est composé de la valeur déclarée dans la rubrique « SIREN - S21.G00.06.001 » de la 2ème à la 10ème position.» and type it `X [11,40]`. `FR\Nir` refuses an NTT as `InvalidFormat`, `InvalidLength` or, at fifteen digits, `InvalidChecksum`. No `matches` predicate: a fifteen-digit NTT starts with 1 or 2 like a NIR and reaches `FR\Nir`'s key check, so it can coincide with a valid NIR; at the other widths the shape (a sex code, a SIREN, then 1 to 30 further characters) is broad enough to claim many mistyped values, thirteen-digit ones with the shape of the numéro fiscal among them.

**Open questions**

- FR NIR: provisional social-security numbers (first digit 7/8 or 3/4) are reported as malformed (known limitation)

**Ordinary NIR generation.**

`fake(?DateTimeImmutable $birthDate=null, ?string $sex=null, ?int $seed=null,
?DateTimeImmutable $now=null)` constructs the ordinary known-month subset.
The input date domain 1900–2099, clipped at the reference civil date, is a
generation policy. Only its last two year digits and month are encoded; the
day and century are not carried, no complete birth-date getter is added and
no exact age can be inferred. Thus 1 January 1900 and 31 January 2000 can produce
the same NIR for the same sex/seed. Future or out-of-domain input dates and
invalid sex selectors refuse before PRNG construction.

Freshly retrieved primary sources establish each generated field:

- **NIR identity, sex 1/2, YY and month 01–12, metropolitan COG place and order.** SOURCED. [INSEE NIR XML schema](https://xml.insee.fr/schema/nir.html), §3.1: “Le numéro d’inscription au répertoire (NIR) est l’identifiant unique des individus inscrits au RNIPP.” Its field descriptions explicitly warn that YY cannot resolve the century.

- **Fixed place 77131, Coulommiers.** SOURCED. [INSEE, RNIPP article](https://www.insee.fr/fr/information/6665188),29 November 2022, Encadré1 uses this code in a fictional birth example and explains order can span 100 years. Only the place code is reused; generated values are constructed independently.

- **Ordinary order 001–999.** SOURCED. [DGFiP 2FCE2A, Annexe 2, January 2023](https://www.amue.fr/fileadmin/amue/ressources-humaines/veille-reglementaire/2023/JANV/3.pdf), pp1–2, “NUMÉRO D’INSCRIPTION AU RÉPERTOIRE DES PERSONNES PHYSIQUES (NIR)”, order row and closing paragraph. The document is DGFiP-authored and hosted by Amue.

- **Control 97−body mod97.** SOURCED. INSEE XML schema §4.1, “Clé de contrôle du NIR”. Generated metropolitan codes contain no Corsican letter substitution.

These sources were read in full for the relevant provisions; the DGFiP PDF’s
rendered table and serial paragraph were checked against extraction. The
public XML schema is undated and includes historical legal references; the
2022 issuer publication and 2023 technical annex independently confirm the
ordinary generation domain. The generation policy does not claim a historical
allocation date for its fixed current place code.

The generator does not cover administrative/unknown months, overseas or foreign
places, Corsica, extension place codes, provisional forms or caller-selected
places/orders. Those exclusions add no validator rejection. No personal
existence oracle is used; generated identifiers can coincide with issued ones
and establish no reservation, non-allocation, identity or uniqueness. Bounded
draws and independent checksum/year-month/sex tests cover 2000 seeds and controls
01–97, including order endpoints and zero-remainder→97.

Further source material: [INSEE 6665190](https://www.insee.fr/fr/information/6665190)

<a id="fr-tva-provenance"></a>

## French VAT (n° TVA)

`fr.vat` · `Stdnum\FR\Vat`

### Validation rules

- Separators stripped (whitespace, '-', '.', '/', ',', ':') and the value upper-cased. **Library policy**.
- Prefix resolved by width: a 13-character normalised value starting 'FR' loses the one outer country prefix; an 11-character value is never prefix-stripped (its key may itself be 'FR'). **Library policy**.
- After prefix handling the value must be non-empty and contain only 0-9 and A-Z, else InvalidFormat. **Sourced**.
- Exactly 11 characters (2-character key + 9-digit SIREN), else InvalidLength. **Sourced**.
- Positions 3-11 (the SIREN component) must be digits, else InvalidFormat. **Sourced**.
- When both key characters are digits: key == (SIREN·100 + 12) mod 97, else InvalidChecksum (`fr-vat-numeric-key`). **Corroborated**.
- When the key contains a letter (including 'FR'; I and O not excluded), no key computation is enforced: the value is accepted on structure plus the SIREN Luhn check, registration/existence left to VIES (`fr-vat-alphanumeric-key`). **Unsourced**.
- On the numeric-key branch the SIREN Luhn check is not applied: a numeric-key value whose body fails Luhn is accepted on the mod-97 key alone (`fr-vat-siren-luhn-removed`). **Unsourced**.
- On the alphanumeric-key branch the SIREN must pass Luhn (unless it starts '000'), else InvalidChecksum (`fr-vat-alphanumeric-key`). **Unsourced**. The retained VAT-branch necessity is an inference corroborated by 0 failures among 120,247 alpha-key rows in the dated DGFiP census.
- A SIREN beginning '000' (Monaco pseudo-SIREN) is exempt from the Luhn check; with an alphanumeric key such a value is accepted on structure alone (corroborations() = []) (`fr-vat-monaco-000`). **Unsourced**.
- Dispatcher-path entry fromNationalNumber() (reached after EU\Vat removed one 'FR'): a normalised remainder that is not exactly 11 characters and still starts 'FR' is a doubled prefix, InvalidFormat; an 11-character remainder starting 'FR' is a lawful 'FR' key. **Library policy**.

**Rule sources**

- EU/TAXUD member-state table; BOFiP description of the key. «…**n° TVA** (numéro de TVA intracommunautaire). The number is a two-character key followed by the nine-digit **SIREN** (11 characters); the key is either two digits (old style) or contains a letter (new style).»
- [EU/TAXUD member-state table; DGFiP, Les numéros d'identification — Le numéro de TVA intracommunautaire][source-3] — EU/TAXUD; Direction générale des Finances publiques (impots.gouv.fr), DGFiP page retrieved 2026-07-23. «…the French **n° TVA** (numéro de TVA intracommunautaire). The number is a two-character key followed by the nine-digit **SIREN** (11 characters);…»
- EU/TAXUD member-state table; the SIREN is the INSEE Système d'Identification du Répertoire des Entreprises number.
- DGFiP open data, population of active French intra-community VAT numbers: 4,702,460 of 4,702,460 numeric keys on 2026-07-21 and 4,727,540 of 4,727,540 on 2026-10-25; python-stdnum and stdnum-js (one lineage).
- DGFiP open data: population of active French intra-community VAT numbers, plus live VIES — DGFiP, export of 2026-07-21, 4,822,707 rows, sha256 337a67354dfdd550a57c59d6150173c26e5c3ba070547df072a5b94a5949ab5a. «The Luhn check is INSEE's rule for the SIREN, not DGFiP's rule for the VAT number. DGFiP publishes no statement making SIREN validity a condition of VAT validity, and reality falsifies it as one.»
- INSEE (SIREN Luhn); retained on DGFiP active-population evidence, not a competent VAT formation declaration.
- python-stdnum issue 46 / commit c957318 — single lineage from empirical VIES observation; no authority document. «Monaco businesses hold valid n° TVA whose "SIREN" begins `000` and is **not** a Luhn-valid SIREN.»

### Limits of the evidence

- **UNSOURCED.** The alphanumeric-key branch: no key algorithm is enforced, and SIREN Luhn is the only check that runs on it (`fr-vat-alphanumeric-key`). BOFiP BOI-TVA-DECLA-20-20-20-20 calls the key a "clé informatique alpha-numérique" and publishes no computation; searching it and BOI-TVA-DECLA-20-10-20 for modulo/Luhn/algorithme/calcul de la clé returns nothing. The two BOFiP documents even CONTRADICT each other on the key's character set — the 2022 identification doctrine and service-public.fr both say "2 chiffres", which reality falsifies: 120 … **Open question.** A DGFiP publication of the alphanumeric key algorithm and its character set.

- **CORROBORATED.** The numeric-key formula: when both key characters are digits, the key must equal (12 + 3 × (SIREN mod 97)) mod 97, the same as (SIREN·100 + 12) mod 97, else InvalidChecksum (`fr-vat-numeric-key`). Searched 2026-10-25 (): the BOFiP corpus in force, impots.gouv.fr, the DGFiP active-VAT dataset notice, the e-invoicing specifications v3.1, the customs DEB manual, API Entreprise, service-public.fr, the CGI and annexes, insee.fr, the VIES FAQ («The European Commission cannot divulge these algorithms.») and DG TAXUD FS-TIN v7.00 — none states the formula. The DGFiP's active population corroborates it: every numeric key on 2026-07-21 and on 2026-10-25. **Open question.** A DGFiP publication of the numeric key computation for the French VAT number, or a public copy of DG TAXUD's VIES-VAT Validation Routines (FS-TIN v7.00 reference R02).

- **UNSOURCED.** The removal of SIREN Luhn as a necessary condition on the numeric-key branch (`fr-vat-siren-luhn-removed`). INSEE states the Luhn rule for SIREN/NIC/SIRET with NO exceptions stated, yet DGFiP publishes 61050377419 as active and VIES calls it VALID with a correct mod-97 key over a non-Luhn SIREN. DGFiP does not publish what distinguishes that issued body from a malformed one, and no replacement rule was invented. RESIDUAL: the numeric branch now rests on mod-97 alone, so a transcription error th … **Open question.** A DGFiP statement of which issued VAT bodies are exempt from the SIREN check.

- **UNSOURCED.** the "SIREN starting 000 = Monaco, skip the Luhn check" rule (`fr-vat-monaco-000`). No primary source documents the convention: searched insee.fr (SIRENE), ec.europa.eu/taxation_customs and DGFiP. It traces to a single lineage (python-stdnum issue 46 / commit c957318, itself from empirical VIES observation) — one witness. Retained only because it is false-positive-side (it never rejects a valid holder). **Open question.** A DGFiP/INSEE statement of the Monaco pseudo-SIREN rule.

### Issuance and scope

**Identifier `FR.TVA` — numéro de TVA intracommunautaire.**

- **Issuing authority:** Direction générale des Finances publiques — service des impôts des entreprises (SIE)
- **English name:** intra-Community VAT number
- **Structure as published:** FR + a 2-character key + the 9-digit SIREN (2 letters + 11 characters)

**Uses in the registry**

- **Tax** — distinct identifier, not declared (`FR-OECD`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`FR-DGFIP-TVA`). «Le numéro de TVA intracommunautaire est un numéro individuel attribué gratuitement par le service des impôts des entreprises (SIE) aux entreprises assujetties à la TVA après obtention de leur numéro SIREN. Ce numéro est national, …».
- **Company** — issued for this purpose, `Kind::Company` declared (`FR-DGFIP-TVA`). «Le numéro de TVA intracommunautaire est un numéro individuel attribué gratuitement par le service des impôts des entreprises (SIE) aux entreprises assujetties à la TVA après obtention de leur numéro SIREN.».
- **Social security** — distinct identifier, outside the registry vocabulary (`FR-AMELI`).

### Sources

- [Les numéros d'identification — Le numéro de TVA intracommunautaire][source-3]. Direction générale des Finances publiques (impots.gouv.fr). Current, accessed 2026-07-23. `FR-DGFIP-TVA`. «Le numéro de TVA intracommunautaire est un numéro individuel attribué gratuitement par le service des impôts des entreprises (SIE) aux entreprises assujetties à la TVA après obtention de leur numéro SIREN. Ce numéro est national, …»

- [Les numéros d'identification][source-3]. Direction générale des Finances publiques (impots.gouv.fr). Current, accessed 2026-07-23. `FR-DGFIP`. «Le numéro SIREN est le numéro unique d'identification attribué à chaque entreprise. … Il est attribué gratuitement par l'Insee lors de l'inscription de l'entreprise au répertoire SIRENE»

- [France - Information on Tax Identification Numbers][source-2]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `FR-OECD`. «The French name of the TIN is known as the numéro fiscal de référence or numéro SPI.»

- [Le numéro de sécurité sociale][source-1]. Caisse nationale de l'Assurance Maladie (ameli.fr). Current, accessed 2026-07-23. `FR-AMELI`. «Unique et personnel, le numéro de sécurité sociale sert à vous identifier simplement auprès de votre caisse primaire d'assurance maladie, mais aussi de tous les autres organismes de sécurité sociale. …»

### Related identifiers

- **`FR.SIREN` — numéro SIREN / Système d'Identification du Répertoire des Entreprises** (INSEE, on registration in the répertoire SIRENE). The authority issues it for: person, tax, company. Sources: [Direction générale des Finances publiques (impots.gouv.fr)][source-3], [OECD (jurisdiction-supplied)][source-2], [Direction générale des Finances publiques (impots.gouv.fr)][source-3].

**Generation source qualification.**

Fresh retrieval of [DGFiP’s identifier guidance][source-3]
confirms that the SIE assigns the exact VAT identifier after SIREN attribution,
with countryFR, two-character key and nine-digit SIREN. It states no numeric
key equation in the retrieved page. The freshly retrieved Austrian BMF
[November 2020 construction publication](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf),
page 7, explicitly says France did not authorize publication of its formation
rules and prints syntax only. It does not qualify the numeric formula.

The [API Entreprise calculation endpoint documentation](https://entreprise.api.gouv.fr/catalogue/commission_europeenne/numero_tva)
was also retrieved. It describes a number computed from SIREN and verified by
VIES, without stating the arithmetic; its successor reads DGFiP exports. The
[earlier government-owned documentation](https://github.com/etalab/entreprise.api.gouv.fr/blob/sandbox/_catalogue/donnees-de-reference.md)
links Wikipedia for the calculation it calls official and describes the
output as theoretical. This is useful lineage information, not an independent
issuer specification. Focused fresh searches of DGFiP, INSEE, customs and
government service publications did not retrieve a numeric-key formation
equation from the issuer. This states the result of this search, not a claim
that no such document exists anywhere.

The later 2026-11-06 retrieval also read the actual
[EDI-TVA index](https://www.impots.gouv.fr/cahier-des-charges-edi-tva-campagne-generale-2017),
its 2020–2022 technical volumes and the e-invoice v3.2 package. No VAT-key
equation was found in the inspected material; the identified modulus rules
concerned IBAN, RSA parameters or GTIN, not the VAT key. This closes the earlier
retrieval gap for those documents, not the formation gap. The historical
2026-07-21 and 2026-10-25 population counts above were not rerun in that review.

Further source material: [Monaco, Journal de l’Administration no. 39, June 2012](https://www.gouv.mc/content/download/18600/293847/file/JDA%20n%C2%B039%20-%20Juin%202012.pdf) · [Monaco government FAQ, question 16](https://www.gouv.mc/content/download/520748/5956135/file/FAQ%20UE_f%C3%A9vrier%202023.pdf) · [DGFiP territorial guidance](https://bofip.impots.gouv.fr/bofip/1340-PGP.html/identifiant%3DBOI-TVA-CHAMP-20-10-20230118) · [Commission territorial table](https://taxation-customs.ec.europa.eu/taxation/vat/vat-directive/how-does-vat-work/territorial-scope_en) · [SIREN/SIRET schema](https://xml.insee.fr/schema/siret.html) · [API Entreprise example](https://entreprise.api.gouv.fr/catalogue/dgfip/numero_tva) · [python-stdnum](https://github.com/arthurdejong/python-stdnum) · [stdnum-js1.11.4](https://app.unpkg.com/stdnum@1.11.4/files/src/fr/tva.ts) · [9,168 publications](https://data.economie.gouv.fr/api/explore/v2.1/catalog/datasets/bofip-vigueur/exports/jsonl) · [BOI-TVA-DECLA-20-10-20](https://bofip.impots.gouv.fr/bofip/1149-PGP.html/identifiant=BOI-TVA-DECLA-20-10-20-20220216) · [notice of the DGFiP dataset of active VAT numbers](https://data.economie.gouv.fr/api/v2/catalog/datasets/numeros-de-tva-intracommunautaires-francais/attachments/description_fichier_tvaintrapdf) · [DGFiP/AIFE e-invoicing external specifications](https://www.impots.gouv.fr/specifications-externes-b2b) · [customs DEBWEB2022 DTI+ XML manual](https://form.douane.gouv.fr/sites/default/files/2022-02/15/DEB%20_Manuel_mode_DTI%2B_Xml_v1.3.8.pdf) · [VIES FAQ](https://ec.europa.eu/taxation_customs/vies/) · [DG TAXUD's FS-TIN v7.00](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en) · [DGFiP export](https://data.economie.gouv.fr/api/explore/v2.1/catalog/datasets/numeros-de-tva-intracommunautaires-francais/exports/csv)

<a id="fr-code-postal-provenance"></a>

## French code postal

`fr.code_postal` · `Stdnum\FR\CodePostal`

`fr.code_postal` validates the five-digit French postal-routing field. La Poste dates the move from the two-digit department convention to 3 June 1972 and states “Le code postal comporte cinq chiffres”. The UPU sheet specifies five digits, prints 33380 for Mios and documents CEDEX labels separately from the numeric code (including 34092 MONTPELLIER CEDEX 5). **SOURCED** for five bare decimal digits. The numeric field alone includes ordinary and CEDEX-shaped codes. Historical two-digit markings, department labels 2A/2B, street numbers, town names and CEDEX suffix text are outside the grammar. [La Poste historical committee](https://comitehistoire.laposte.fr/publication/il-y-a-40-ans-le-26-octobre-1965/) · [UPU France](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/fraEn.pdf)

La Poste’s routing specification identifies overseas 97/98 prefixes and distinguishes Monaco’s 980 family. The uniform field can represent such routes without proving a destination country, postal/CEDEX category or address match. No hard-coded département prefix table or territorial alias is introduced. Canonical and printed forms preserve all five ASCII digits, including a leading zero. Unallocated strings can pass. The synthetic Faker draws 0–99999 and pads its result to five digits. [La Poste SP8855, volume 3, RG 3-5 to 3-9](https://lastation.laposte.fr/sites/p8_u1/files/2023-05/SP8855-Volume%203_V1.11%20-%20Routage%20Logique.pdf)

<a id="fr-passport-provenance"></a>

## French passport numbers: a qualified positional representation

`fr.passport` · `Stdnum\FR\Passport`

Country/history/document-class coverage is **PARTIAL**.
`Stdnum\FR\Passport` accepts exactly two ASCII decimal digits, two uppercase
ASCII letters and five decimal digits. It preserves zeros and letters without
trimming, case conversion, OCR repair, Unicode folding or separator removal.
Corroboration is **FORMAT_ONLY**; no national checksum, batch-year interpretation,
serial allocation or expiry test is introduced. `TravelDocument\Td3` remains
separate and unchanged.

The following sources were read on 13 November 2026. Grades apply to individual
rules, rather than to the whole type.

1. **Positional representation — SOURCED.** France Titres-ANTS' official
   [response on Services Publics+](https://www.plus.transformation.gouv.fr/experiences/4124633_passeport),
   dated 31 October 2023, identifies the exact field:
   “Le numéro de l'ancien passeport à renseigner se compose de 9 caractères -
   (2 chiffres, 2 lettres, 5 chiffres).” This is the authority's reply, separately
   identified on the page, rather than the user's submitted experience. It
   describes passport-number entry for renewal, not a personal identifier or
   application reference. The Council's
   [PRADO FRA-AO-03002](https://www.consilium.europa.eu/prado/en/FRA-AO-03002/index.html),
   ordinary passport first issued 28 October 2008, independently labels its
   serial-number composition **NNAANNNNN**. The record was generated 1 July 2021
   from information compiled by document experts in France. These sources support
   the positional representation, without claiming complete current allocation.

2. **Historical reduced alphabet — SOURCED historical description, no modern
   rejection.** DCSSI's [application note NOTE/09.1, revision 1.0,
   24 October 2008](https://cyber.gouv.fr/sites/default/files/2022-08/NOTE-09-e-passport-v1-0-fr%5B1%5D.pdf),
   now hosted by ANSSI, names the identifier in Annex A, page 11:
   “En France, les numéros de passeport sont actuellement constitués de”. It
   describes the same positional shape and a 17-letter batch alphabet excluding
   G, J, M, N, O, Q, S, U and W. This is a dated security/entropy discussion,
   not a modern issuing instruction or repeal-tracked allocation register.
   Its statement about then-current letters does not establish a universal
   prohibition for later passports. Its approximate entropy/year discussion
   supplies no reliable batch-year, issue-date or expiry decoder. Such inferences
   are deliberately absent. Direct download returned an Incapsula HTML response;
   the web service supplied the indexed PDF text, including the complete Annex A.
   That access limitation is recorded; no local image verification of this PDF
   is claimed and no source PDF is retained in the repository.

3. **Modern alphabet and allocations — UNSOURCED residual acceptance
   (`fr-passport-modern-alphabet`).** The modern authority guidance says letters
   without enumerating an exhaustive alphabet or issuing series. A–Z is accepted
   as the bounded uppercase lexical envelope; the old exclusions are not
   extended to all generations. This admits 6,760,000,000 strings, including
   zero-filled and potentially unallocated values, compared with 2,890,000,000
   for the historical 17-letter positional subset. Accepting a string does not
   establish that its prefix/batch/serial has ever been issued. The reviewed
   ANTS response, PRADO records and current decree do not qualify a narrower
   modern allocation rule. Unknown earlier or special-document families remain
   outside this bounded contract; rejection does not establish that they never
   existed.

4. **DLP corroboration — CORROBORATED representation, not issuing law.**
   [Microsoft Purview's France passport definition](https://learn.microsoft.com/en-us/purview/sit-defn-france-passport-number),
   visibly updated 19 August 2024, describes two digits, two case-insensitive
   letters and five digits, and no DLP checksum. It is Microsoft's own
   classification/detection definition, not an issuer or proof of an exact
   legal grammar. Case-insensitive scanning does not change this API's exact
   uppercase representation policy. The page's authorization banner did not
   prevent reading its published content.

5. **Legal/class context — SOURCED context only.**
   [Decree 2005-1726 of 30 December 2005](https://www.legifrance.gouv.fr/loda/id/JORFTEXT000000268015),
   consolidated as effective on 13 November 2026, data last updated 7 July 2024,
   Article 1 identifies the passport number among the passport, service and
   mission document's fields; Article 3 separately lists the MRZ data. Article 4
   provides ordinary-document validity durations, and Article 17-1 concerns
   temporary passports. These provisions do not publish the complete number
   alphabet or serial allocation. No class, nationality, ownership, validity
   period or right to travel is inferred from a string.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

Generation uses a **LEXICAL_ONLY** subset: two independently drawn decimal
positions, two letters drawn from **ABCDEFHIKLPRTVXYZ**, then five decimal
positions. The historical letter set is a defensible sampling policy, not a
claim that this subset is a current allocation range. The first two digits are
never interpreted or constrained as a year. Thirty-two independent Python seed
anchors freeze all nine portable RNG draws in positional order before the
production Faker. Explicit seeds preserve ambient MT; null seed takes the
established single global seed draw. The optional clock is ignored, including
hostile/extreme clocks.

This establishes only synthetic lexical structure. It promises no nonassignment,
reservation, fictional holder, uniqueness, issuance, authenticity, ownership,
expiry or travel eligibility. A generated string can coincide with an issued
passport number; there is no authority lookup, allocation retry or such assurance.

**Sensitive data and generic integrations.**

Default formatting, string conversion and JSON return the canonical passport number.
Select the masked format for display. Parsing does not establish authenticity or verify the holder.

**Pinned comparison material.**

The inspected stdnum-js 1.16.0 `src/fr/passport.ts`, commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`e6b1cbe21ee2a694efb65021a82d555c627fe8ac7708720936195c0eb1020b88`,
accepts the same positional shape after cleanup. It cites Microsoft/Microfocus
DLP sources, rather than an issuing authority. This API refuses the separators
and normalization accepted by that module. Inspection is comparison evidence,
not an assertion of complete semantic parity or an authority-grade promotion.

<a id="fr-nif-provenance"></a>

## French personal numéro fiscal (SPI)

`fr.nif` · `Stdnum\FR\Nif`

**PASS for the French 13-digit personal SPI.** DGFiP calls the field “Votre numéro fiscal à 13 chiffres”. Each taxpayer has an individual number, including members of the same household. France's TIN sheet identifies it as the “numéro fiscal de référence or numéro SPI”. The online access reference and reference taxable income are separate login information. SIREN identifies a legal unit, SIRET an establishment, NIR a social-security registration, and the VAT number a VAT registration. [DGFiP individual account guide](https://www.impots.gouv.fr/particulier/acceder-mon-espace), [France's TIN description, sections I–III][source-2]

- **Digits and grouping.** **SOURCED.** Thirteen ASCII digits, first digit from 0 through 3. Accept compact entry and the printed 2–2–3–3–3 groups with one space at each boundary. Preserve the leading digit and every control zero. The TIN sheet distinguishes the printed layout from filing without spaces. DGFiP's exchange file can append P to prevent spreadsheet conversion. That marker belongs to the exchange field. [France's TIN sheet, section II][source-2], [DGFiP exchange specification, SPI field](https://www.impots.gouv.fr/sites/default/files/media/1_metier/3_partenaire/bailleurs/cahier_des_charges_v1.0.2025.pdf).

- **Control.** **SOURCED.** DGFiP's *Règles de vérification de l'algorithme du numéro SPI* specify “Obtenir le résultat modulo 511 du résultat précédent”. Take the first **ten** digits and compare the remainder with the final three decimal digits including leading zeros. The worked example gives 053. An extra zero in the printed intermediate dividend would give 019. The numbered instructions, worked input/output and separate DGFiP exchange specification agree on ten digits. Table 16 of the EU specification gives the example with the correct dividend. [DG TAXUD FS-TIN v7.00](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en), [DGFiP SPI algorithm](https://www.impots.gouv.fr/sites/default/files/media/1_metier/3_partenaire/tiers_declarants/spi/algorithme_spi.pdf), [DGFiP exchange specification](https://www.impots.gouv.fr/sites/default/files/media/1_metier/3_partenaire/bailleurs/cahier_des_charges_v1.0.2025.pdf).

The national personal SPI was already named in the 2001 CNIL deliberation. That instrument distinguishes it from the household tax-file number and NIR. It supplies no separate historical grammar. The territorial TINs described for New Caledonia, Saint-Barthélemy and Saint-Martin have their own scopes. The selected contract accepts a French SPI wherever issued. Applying its rules to a territory-specific identifier can reject a local taxpayer's valid number. [CNIL deliberation 01-055](https://www.legifrance.gouv.fr/cnil/id/CNILTEXT000017653501), [France's TIN sheet][source-2]

An unissued body, including all zeros, can satisfy these arithmetic rules. The tests use the worked example and independently constructed near misses. No holder lookup or population-wide historical reality check was available. DGFiP provides habilitated partners with fictional sandbox data. Its algorithm example establishes arithmetic without establishing a public allocation domain for a personal-number Faker. String conversion and JSON return canonical text. Select the masked format for display. [DGFiP sandbox access](https://www.impots.gouv.fr/comment-acceder-aux-api-de-la-dgfip)

**Native test-data construction.** Choose a leading digit 0–3, pad the following nine decimal body positions, and append the three-position remainder modulo 511.

<a id="fr-siren-provenance"></a>

## French SIREN

`fr.siren` · `Stdnum\FR\Siren`

- **Legal-unit identity, nine digits, nonsignificant body and final control.** SOURCED. INSEE, [Numéro Siren](https://www.insee.fr/fr/metadonnees/definition/c2047), updated 21 October 2025: “Le numéro SIREN est un identifiant de neuf chiffres attribué à chaque unité légale.” INSEE's [Sirene explanation](https://www.insee.fr/fr/information/1972043), updated 3 July 2023, includes natural and legal persons.

- **Ordinary right-anchored Luhn, final control determined by first eight digits.** SOURCED. INSEE, *Lettre d’information aux utilisateurs de la base Sirene*, n°16, November 2013, p2, section “Vérifier la validité d’un siren”; actual PDF authorInsee, created 28 November 2013. [Original](https://www.sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf), [archived issuer PDF](https://web.archive.org/web/20230128092015id_/http://sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf). Current [INSEE-owned validinsee](https://inseefrlab.github.io/validinsee/) repeats the control; [authors/copyright](https://inseefrlab.github.io/validinsee/authors.html),2023.

- **Grouping, bounds, masking, nonzero Faker sampling.** Library policies. Local library choices, separate from issuer allocation.

INSEE's [XML material](https://xml.insee.fr/schema/siret.html), schema 2.0, is a
hosted schema/example publication, without a named formation author/date in its
contents. HTTP Last-Modified 19 March 2024 is not an issuance effective date. Its
nonnormative XSLT doubles odd positions from the left regardless of width. This
rejects the bulletin's SIREN 120027016(sum 20 with correct parity,19 with the XSLT)
and therefore is not copied as the nine-digit rule. The issuer bulletin expressly
counts from the right. Independent vectors use independently constructed controls;
published illustrations and real issued organisations retain their source labels.
The [INSEE avis homepage](https://avis-situation-sirene.insee.fr/) separately
publishes 120027016/12002701600357 as search examples, without a fictional or
nonassignment assertion.

The small `fr-siren-issued.json` corpus holds INSEE, SNCF and La Poste only, with
exact government URLs/update contexts/retrievalUTC and corporate/administrative
categories. It tests ordinary rejection against fixed issued observations, not
a universal historical no-false-negative claim. No personal/sole-trader corpus,
status lookup, synthetic authority query or bulk Sirene harvest is used.

The existing VAT observation `FR61050377419` in [French VAT keys and SIREN arithmetic](fr.md#fr-vat-key-width-and-siren-luhn)
has body `050377419`, whose ordinary right-anchored Luhn sum is 34. Its recorded
DGFiP/VIES validity establishes a VAT registration, not INSEE issuance of that
body as a SIREN. The current INSEE definition and INSEE-owned validinsee guidance
were rechecked on 13 November 2026; neither supplies a non-Luhn exception.
No issued non-Luhn SIREN was established in this bounded review, so SIREN and
the embedded SIREN check in SIRET remain unchanged. Whether this particular VAT
body was ever issued by INSEE remains open, as does historical exception coverage;
VAT validity alone does not close that reality gap.

No authority allocation table or zero-refusal rule was found in the bounded read
of the definition, issuer bulletin, XML and current validation publication.
The nine-digit Luhn grammar contains 100000000 strings, including 10000000
with a leading zero. These are structural cardinalities, not issued populations.
Control-valid acceptance proves neither issuance nor holder association. Historical
allocation completeness remains unestablished. Related SIRET, FR VAT and NIR are
implemented by their own types; NIC alone is a component, not a SIREN or a
standalone registration/status proof. No automatic registry or VAT lookup is added.

**SOURCED.** DILA describes the current entry on the K or Kbis extract as “RCS + ville d'immatriculation + n° SIREN”. Article R123-237 lists the single enterprise identification number and the mention “RCS suivie du nom de la ville où se trouve le greffe” as two fields. The second field identifies the register where the business is enrolled. [DILA registration fields](https://entreprendre.service-public.gouv.fr/vosdroits/F31190) · [Code de commerce, arts. D123-235 to R123-237](https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000005634379/LEGISCTA000006161454/2026-04-26/)

From 7 July 1978 to 31 May 1984, article 7-2 required the clerk to assign a composite RCS reference using the court locality, a class letter A–D and the previously assigned INSEE number. The current court *numéro de gestion* also uses a class letter, alongside a year and chronological serial, for internal file management. These are separate, period-specific fields. [Decree 67-237, historical art. 7-2](https://www.legifrance.gouv.fr/loda/article_lc/LEGIARTI000006539301/2026-05-02) · [Code de commerce, art. A123-29](https://www.legifrance.gouv.fr/codes/article_lc/LEGIARTI000020165235)

<a id="fr-siret-provenance"></a>

## French SIRET

`fr.siret` · `Stdnum\FR\Siret`

Fourteen decimal ASCII digits: qualified SIREN 9 plus NIC 5; whole-number Luhn or the scoped La Poste alternative. Undated special applicability remains CORROBORATED.

**Generation.** One ordinary non-La-Poste SIREN body/control, four-digit sequence 0000..9999 and complete-number Luhn. Body 35600000 maps to 35600001 without another draw.

- **Establishment identity, fourteen digits, SIREN 9+sequence4+complete control, NIC 5.** SOURCED. INSEE [Numéro Siret](https://www.insee.fr/fr/metadonnees/definition/c1841), updated 4 December 2019: “Le numéro Siret est un identifiant d'établissement.” Complete-number control is expressly specified.

- **Ordinary right-anchored Luhn over all fourteen positions.** SOURCED. INSEE, *Lettre d’information aux utilisateurs de la base Sirene*, n°16, November 2013, p2. [Original](https://www.sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf), [actual archived issuer PDF](https://web.archive.org/web/20230128092015id_/http://sirene.fr/static-resources/doc/lettres/lettre-16-novembre-2013.pdf); names SIREN/SIRET and counts from the right.

- **Embedded SIREN Luhn.** SOURCED technical validation rule. Same component identity; [validinsee validation](https://inseefrlab.github.io/validinsee/reference/validation_sirene.html) expressly requires both controls. [Authors](https://inseefrlab.github.io/validinsee/authors.html) and licence independently identify INSEE copyright 2023; institutional technical policy, not an allocation statute.

- **La Poste 356000000, non-head-office simple sum 14 modulo 5.** SOURCED historical scope. Same actual INSEE 2013 p2: “les établissements de La Poste (siren 356 000 000), hors siège, le contrôle du siret est spécifique”.

- **Undated alternate-control applicability and ordinary-or-alternate union.** CORROBORATED; residual above. [Current validinsee](https://inseefrlab.github.io/validinsee/) plus fixed 2026 INSEE/government observations. [INSEE tools page](https://www.insee.fr/fr/information/2021908), updated 4 December 2023, describes FrLab's experimental scope/non-guaranteed maintenance. Historical/current exhaustive issuance remains unknown.

- **Sampling, grouping, zeros, bounds, masking.** Library policies. Local structural-generation/API/privacy policies; no assignment evidence.

The INSEE-hosted [XML 2.0 example](https://xml.insee.fr/schema/siret.html) supplies
42226020800026 but its nonnormative XSLT doubles fixed odd-left positions. That
parity works for fourteen positions and contradicts nine-position anchors; it
is not mechanically reused across widths. Published 12002701600357 has standalone
NIC 00357 Luhn sum 11 while its complete SIRET sums 30. Thus a separate NIC control
would reject a published positive. No example is discarded to fit the XSLT.

`fr-siret-issued.json` retains four exact government observations for INSEE, SNCF
and La Poste, with source URLs, update contexts and retrievalUTC. It is offline
and never VIES-eligible. No sole traders, officers, addresses, status inference,
bulk harvest or generated authority submissions are retained. INSEE/administration
facts are attributed; source publications are not relicensed by project MIT.
Historical completeness and actual allocation remain open limits. SIREN, VAT
and NIR are separate sibling identifiers; NIC alone, establishment activity,
registration and automatic SIRET-to-VAT lookup are outside this contract.

<a id="fr-vat-key-width-and-siren-luhn"></a>

## French VAT keys and SIREN arithmetic

BOFiP describes a French national VAT number with a two-character “clé informatique alpha-numérique” followed by a nine-digit body. `FR` can itself be the key. An eleven-character national number starting with FR is preserved. On a thirteen-character input starting with FR the outer two characters are the country prefix. EU dispatch uses the same width distinction.

**Numeric key.** The key must equal `(body × 100 + 12) % 97`. The DGFiP population of active French intra-community VAT numbers on 21 July 2026 contained 4,822,707 eleven-character rows. All 4,702,460 numeric-key rows satisfied this equation. One active VAT body failed the SIREN Luhn test despite a correct key and a positive VIES result. The numeric-key parser therefore accepts a matching mod-97 key independently of body Luhn (`fr-vat-siren-luhn-removed`, **UNSOURCED** for the extra accepted bodies). A typo in the nine-digit body can pass with a matching key. The 8,486 Monaco pseudo-SIREN bodies beginning 000 also illustrate the limits of standalone SIREN rules.

**Alphanumeric key.** Of 120,247 active rows with alphanumeric keys, 2,027 had two letters and one had the key FR. None of their bodies failed Luhn. The library's key algorithm, I/O exclusion and universal applicability of body Luhn on this branch lack complete issuer evidence. The body check retains its exception for 000-prefixed bodies. The official snapshot and dated positive VIES checks are bounded observations of issue and registration. VIES negatives say nothing about structural validity.

**Generation.** Native fixtures use a Luhn-valid SIREN-shaped body and its numeric key. The equation is **CORROBORATED** for this domain. BOFiP's model body 734820078 has Luhn sum 39 and yields candidate key 28 rather than its illustrated 31. The illustration remains outside the generator's subset. The evidence does not establish a universal historic formation rule or a complete issuer exemption list. [French VAT rules and sources](#fr-tva-provenance)

[source-1]: https://www.ameli.fr/assure/droits-demarches/principes/numero-securite-sociale
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/france-tin.pdf
[source-3]: https://www.impots.gouv.fr/professionnel/les-numeros-didentification
