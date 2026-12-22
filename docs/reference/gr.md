# Greece

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [AMKA](#gr-amka-provenance)
- [Greek VAT (ΑΦΜ)](#gr-vat-provenance)
- [Greek passport numbers: direct issuer lexical rule](#gr-passport-provenance)
- [Greek ταχυδρομικός κώδικας](#gr-tk-provenance)

<a id="gr-amka-provenance"></a>

## AMKA

`gr.amka` · `Stdnum\GR\Amka`

**Encoded fields.** `dateCode(): string` returns DDMMYY. [Greek Data Protection Authority decision 24/2013 §11, p. 10](https://www.dpa.gr/sites/default/files/2019-10/24_2013_2_-_12_12a_14.pdf) describes the “Αριθµός Μητρώου Κοινωνικής Ασφάλισης (ΑΜΚΑ)” and “το πρώτο τµήµα είναι 6ψήφιο και δηλώνει την ηµεροµηνία γέννησης”. Its calendar check cannot recover a century. The serial is insufficient evidence of sex. The same provision names the “αύξοντα αριθµό καταχώρισης” and a final control. `sequenceNumber(): string` returns positions 7–10 and `checkDigit(): string` returns position 11.

The parser checks eleven digits. It accepts a `DDMMYY` date that is possible in the 1900s or 2000s, followed by four serial digits and a Luhn check digit. The date does not identify a century.

**Generation.** The generator uses a complete date from 1900-01-01 through the earlier of the reference day and 2099-12-31. It writes the date as `DDMMYY`, appends a serial from `0001` through `9999` and calculates the Luhn digit.

### Validation rules

- Whitespace and - are stripped. **No separate grade**.
- Digits only, else InvalidFormat unless the value is a declared Personal Number (next row). **Sourced**.
- Two characters from the digits and the Greek capitals with Latin homographs, a third that is such a letter, then nine digits passing the ΑΦΜ check (GR\Vat) — the Προσωπικός Αριθμός — is rejected UnsupportedIdentifierClass instead of InvalidFormat (declared class gr-personal-number). **Library policy**.
- Exactly 11 digits (DDMMYY + four-digit serial + check digit), else InvalidLength. **Sourced**.
- Luhn over all eleven digits must hold, else InvalidChecksum; checked before the date. **Sourced**.
- DDMMYY must be a real calendar date in the 1900s or, failing that, the 2000s (only 290200 needs the fallback), else InvalidDate; no future-date check. **Sourced**.

**Rule sources**

- Council of State judgment ΣτΕ 518/2018 §8 (structure, attributed to the GSSA official site); Law 3655/2008 art. 153 (per gr.amka; as replaced by Law 4826/2021 art. 74 and amended by Law 5216/2025 art. 56, it establishes the ΑΜΚΑ but states no structure, which rests on ΣτΕ 518/2018) — Council of State (ΣτΕ).
- Validation and typed failures; shape per Π.Δ. 40/2025 art. 2(2)-(3) and the pa.gov.gr FAQ. «Ο Π.Α. αποτελείται από δώδεκα (12) αλφαριθμητικά στοιχεία, εκ ων οποίων τουλάχιστον τα εννέα (9) είναι αριθμητικά.»
- [Region of Attica operational manual, 13 June 2024 pp11–12](https://www.socialattica.gr/sites/default/files/field/file/apps/paradoteo_iii_egheiridio_hrisis_-stelehi_domon_1.pdf); a public authority operational specification, not a newly retrieved IDIKA formation manual. «Ελέγχει τα ΑΜΚΑ με βάση τον αλγόριθμο Luhn.»
- Council of State judgment ΣτΕ 518/2018 §8 (DDMMYY prefix, per gr.amka); century ambiguity: structural exhaustion plus cross-implementation divergence — Council of State (ΣτΕ). «AMKA joins the small set of **ambiguous-century** numbers where the date is validated for calendar-validity but not future-checked — the honest treatment when the century is unrecoverable.»

### Issuance and scope

**Identifier `GR.AMKA` — Αριθμός Μητρώου Κοινωνικής Ασφάλισης.**

- **Issuing authority:** Γενική Γραμματεία Κοινωνικών Ασφαλίσεων, Υπουργείο Εργασίας και Κοινωνικής Ασφάλισης; assignment and operational management by Η.ΔΙ.Κ.Α. Α.Ε., issued through ΚΕΠ and e-Ε.Φ.Κ.Α.
- **English name:** Social Security Registry Number
- **Structure as published:** 11 digits (structure not stated in the retrieved ministerial circular)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`GR-AMKA-CIRC`). «Ο Αριθμός Μητρώου Κοινωνικής Ασφάλισης (Α.Μ.Κ.Α.) αποτελεί υποχρεωτικό αριθμό εργασιακής και ασφαλιστικής ταυτοποίησης όλων των φυσικών προσώπων που υπάγονται στο σύστημα κοινωνικής ασφάλισης της χώρας.».
- **Tax** — distinct identifier, not declared (`GR-AADE-GSIS`).
- **Vat** — distinct identifier, not declared (`GR-AADE-GSIS`).
- **Company** — distinct identifier, not declared (`GR-AMKA-CIRC`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`GR-AMKA-CIRC`). «Ο Αριθμός Μητρώου Κοινωνικής Ασφάλισης (Α.Μ.Κ.Α.) αποτελεί υποχρεωτικό αριθμό εργασιακής και ασφαλιστικής ταυτοποίησης όλων των φυσικών προσώπων που υπάγονται στο σύστημα κοινωνικής ασφάλισης της χώρας. Ουδείς δύναται χωρίς Α.Μ.Κ.Α. …».

### Sources

- [Εγκύκλιος «Οδηγίες για την απόδοση και τη λειτουργία του Αριθμού Μητρώου Κοινωνικής Ασφάλισης (ΑΜΚΑ)», ΑΔΑ ΨΒΦΠ46ΝΛΔΓ-ΠΧΖ (01/04/2024), implementing ΚΥΑ Φ80320/109864/14-12-2023 (ΦΕΚ Β΄7280/22.12.2023) under art. 153 of Law 3655/2008 as replaced by art. 74 of Law 4826/2021](https://diavgeia.gov.gr/doc/%CE%A8%CE%92%CE%A6%CE%A046%CE%9D%CE%9B%CE%94%CE%93-%CE%A0%CE%A7%CE%96?inline=true). Υπουργείο Εργασίας και Κοινωνικής Ασφάλισης, Γενική Γραμματεία Κοινωνικών Ασφαλίσεων. Current, accessed 2026-07-23. `GR-AMKA-CIRC`. «Ο Αριθμός Μητρώου Κοινωνικής Ασφάλισης (Α.Μ.Κ.Α.) αποτελεί υποχρεωτικό αριθμό εργασιακής και ασφαλιστικής ταυτοποίησης όλων των φυσικών προσώπων που υπάγονται στο σύστημα κοινωνικής ασφάλισης της χώρας.»

- [ΔΔ: Έκδοση ΑΜΚΑ σε Έλληνες πολίτες και ομογενείς (ενήλικοι)](https://mitos.gov.gr/index.php/%CE%94%CE%94:%CE%88%CE%BA%CE%B4%CE%BF%CF%83%CE%B7_%CE%91%CE%9C%CE%9A%CE%91_%CF%83%CE%B5_%CE%88%CE%BB%CE%BB%CE%B7%CE%BD%CE%B5%CF%82_%CF%80%CE%BF%CE%BB%CE%AF%CF%84%CE%B5%CF%82_%CE%BA%CE%B1%CE%B9_%CE%BF%CE%BC%CE%BF%CE%B3%CE%B5%CE%BD%CE%B5%CE%AF%CF%82_(%CE%B5%CE%BD%CE%AE%CE%BB%CE%B9%CE%BA%CE%BF%CE%B9)). Εθνικό Μητρώο Διοικητικών Διαδικασιών (mitos.gov.gr), θεσμικός φορέας: ΥΠΟΥΡΓΕΙΟ ΕΡΓΑΣΙΑΣ ΚΑΙ ΚΟΙΝΩΝΙΚΗΣ ΑΣΦΑΛΙΣΗΣ. Current, accessed 2026-07-23. `GR-MITOS`. «Ο ΑΜΚΑ είναι ένας ενιαίος αριθμός μητρώου για την εργασία και την κοινωνική ασφάλιση. Η κατοχή ΑΜΚΑ είναι υποχρεωτική από το νόμο, από τον Οκτώβριο του 2009.»

- [Πληροφορίες Φορολογικού Μητρώου (Α.Α.Δ.Ε.), έκδοση 1.0][source-1]. Υπουργείο Οικονομικών, Κέντρο Διαλειτουργικότητας — Γ.Γ.Π.Σ. & Δ.Υ. / Α.Α.Δ.Ε.. Current, accessed 2026-07-23. `GR-AADE-GSIS`. Exact quotation unverified.

- [Greece - Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/greece-tin.pdf). OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `GR-OECD`. «According to art. 11 of the Greek Tax Procedure Code (L. 4174/2013), the Tax Administration assigns a unique taxpayer identification number to every taxpayer.»

- **Προσωπικός Αριθμός (personal number)** (`gr-personal-number`, gr.amka): recognised offline and reported as `unsupported_identifier_class`. Three characters from the digits and the Greek capitals with Latin homographs (the third a letter), then a valid nine-digit ΑΦΜ (Π.Δ. 40/2025 art. 2(2)-(3); pa.gov.gr FAQ). The prefix carries no check; Latin-keyed input is not claimed.

Further source material: [decision 24/2013, §11, p.10](https://www.dpa.gr/sites/default/files/2019-10/24_2013_2_-_12_12a_14.pdf)

<a id="gr-vat-provenance"></a>

## Greek VAT (ΑΦΜ)

`gr.vat` · `Stdnum\GR\Vat`

9 national digits with existing powers-of-two modulo 11/modulo 10; historical 8-digit input pads one zero.

**Generation.** Nine-digit current entity-shaped AFM subset: body starts 7/8/9, seven further body digits including zeros, then the corroborated control.

### Validation rules

- The validator strips whitespace and the separators `-`, `.`, `/`, `,` and `:`, then converts letters to uppercase. **Library policy**.
- One leading EL (the Greek VAT/VIES prefix) or GR (the ISO code, accepted as a friendly input) is stripped. **Sourced prefix; library policy for input handling**.
- An eight-character remainder is left-padded with 0 to nine characters (the legacy eight-digit ΑΦΜ). **Sourced, historical**.
- Digits only, else InvalidFormat. **Sourced**.
- Exactly nine digits, else InvalidLength. **Sourced**.
- Check digit (9th) = (Σ of the first eight digits weighted 256,128,64,32,16,8,4,2) mod 11 mod 10, else InvalidChecksum (`gr-vat-checksum`). **Corroborated**.
- Dispatcher entry fromNationalNumber(): after separator stripping, a value still leading with EL or GR is a doubled prefix and is InvalidFormat (nothing is stripped on this path). **Library policy**.
- Class-level kind facets Vat + Company, Person, Tax (the type is not BranchFaceted): Person is a per-value possibility, not a fact (`gr-vat-person-possibility`). **Unsourced**.

**Rule sources**

- Council Directive 2006/112/EC art. 215 (EL prefix); GR input accepted per gr.vat.
- Ministerial Decision 1027411/842/ΔΜ/26-2-1998 (from Law 2515/1997 art. 31; ΦΕΚ Β΄ 193/1998), Art. 1 par. 2; repealed from 2014-01-01 by ΠΟΛ.1006/2013 (status: historical, the source for the numbers it governed); the act in force, ΑΑΔΕ decision Α.1181/2025 (ΦΕΚ Β΄ 6814/17.12.2025), is silent on the zero-pad, as was ΠΟΛ.1006/2013 — 26-2-1998; ΦΕΚ Β΄ 193/1998. «2. Οι ΑΦΜ που έχουν αποδοθεί μέχρι την έναρξη ισχύος της παρούσας απόφασης, σε όλες τις κατηγορίες των προσώπων, δεν μεταβάλλονται. Για κάθε Δ.Ο.Υ., που εντάσσεται στο Ολοκληρωμένο Πληροφορικό Σύστημα Φορολογίας (TAXIS), προστίθεται στην αρχή των ήδη αποδοθέντων ΑΦΜ το ψηφίο μηδέν (0).» (the Gazette's copy is an image without a text layer; the quote is a published transcription, checked against its page 1892)
- ΑΑΔΕ decision Α.1181/15.12.2025, art. 1 par. 4 (ΦΕΚ Β΄ 6814/17.12.2025), in force since its publication; it replaced ΠΟΛ.1006/2013, which had repealed Ministerial Decision 1027411/842/ΔΜ/26-2-1998 from 2014-01-01 — Διοικητής της ΑΑΔΕ, 15.12.2025; ΦΕΚ Β΄ 6814/17.12.2025. «4. Ο ΑΦΜ περιλαμβάνει εννέα (9) αριθμητικά ψηφία και δύναται να επεκτείνεται κατά ένα πρόθεμα.»
- ΑΑΔΕ decision Α.1181/15.12.2025, art. 1 par. 4 (ΦΕΚ Β΄ 6814/17.12.2025), in force since its publication; it replaced ΠΟΛ.1006/2013, which had repealed Ministerial Decision 1027411/842/ΔΜ/26-2-1998 from 2014-01-01; EU Commission TIN sheet (CELEX 52016XC1223(02)), Greece listed as 9 numerals — Διοικητής της ΑΑΔΕ, 15.12.2025; ΦΕΚ Β΄ 6814/17.12.2025.
- python-stdnum/stdnum-js dependent lineage (one witness), plus the dated VIES-confirmed organizational corpus; no competent formation computation obtained from the inspected publications.
- [Πληροφορίες Φορολογικού Μητρώου (Α.Α.Δ.Ε.), έκδοση 1.0][source-1], plus AADE A.1181/2025 art.1(5), art.6(3). «Αναζήτηση στοιχείων με βάση τον Α.Φ.Μ. του Φυσικού ή Μη Φυσικού Προσώπου (retrieveInfoByAFM)»

### Limits of the evidence

- **UNSOURCED.** The `person` facet on the ΑΦΜ as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but a candidate does not prove its holder class) (`gr-vat-person-possibility`). The AADE service covers natural and non-natural persons. A.1181/2025 gives current first-digit allocation categories and retained 0/5, not an exhaustive classifier for every accepted historical/current number. The existing static possibility remains broader than those known categories; no new facet rule is inferred here. **Open question.** Competent period-aware holder mapping, including retained series and exceptions, before introducing any per-value facet split.

- **CORROBORATED.** checksum weights [256,128,64,32,16,8,4,2] (2^8..2^1), (Σ mod 11) mod 10 (`gr-vat-checksum`). The current AADE decision A.1181/2025 states the ΑΦΜ structure without coefficients or residue rules. [FS-TIN v7.00, Table 19](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en) marks the Greek check digit unavailable, while [BMF November 2020, p.5](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf) states that construction publication was not authorised there. The inspected AADE registration form/technical pages did not expose the equation. This is a bounded retrieval gap, not proof that no issuer text exists. **Open question.** A competent AADE/ΦΕΚ publication or identifiable issuing implementation covering the ΑΦΜ control computation, periods and exceptions.

### Issuance and scope

**Identifier `GR.AFM` — Αριθμός Φορολογικού Μητρώου.**

- **Issuing authority:** Ανεξάρτητη Αρχή Δημοσίων Εσόδων (Α.Α.Δ.Ε. — Independent Authority for Public Revenue), Φορολογικό Μητρώο (Tax Registry)
- **English name:** Tax Registry Number / taxpayer identification number
- **Structure as published:** 9 digits (OECD Greece TIN sheet §II: format 999999999)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`GR-AADE-GSIS`). «Αναζήτηση στοιχείων με βάση τον Α.Φ.Μ. του Φυσικού ή Μη Φυσικού Προσώπου (retrieveInfoByAFM)».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`GR-AADE-GSIS`). «Η διαδικτυακή υπηρεσία Στοιχεία Φορολογικού Μητρώου δίνει τη δυνατότητα άντλησης στοιχείων από το Φορολογικό Μητρώο. … 1 Αριθμός Φορολογικού Μητρώου Α.Φ.Μ. — afm — CHAR (12), NOT NULL».
- **Company** — issued for this purpose, `Kind::Company` declared (`GR-AADE-GSIS`).
- **Social security** — distinct identifier, outside the registry vocabulary (`GR-AMKA-CIRC`).

### Sources

- [Πληροφορίες Φορολογικού Μητρώου (Α.Α.Δ.Ε.), έκδοση 1.0][source-1]. Υπουργείο Οικονομικών, Κέντρο Διαλειτουργικότητας — Γ.Γ.Π.Σ. & Δ.Υ. / Α.Α.Δ.Ε.. Current, accessed 2026-07-23. `GR-AADE-GSIS`. Exact quotation unverified.

- [Greece - Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/greece-tin.pdf). OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `GR-OECD`. «According to art. 11 of the Greek Tax Procedure Code (L. 4174/2013), the Tax Administration assigns a unique taxpayer identification number to every taxpayer.»

- [TIN Country Sheet: Greece (EL), version 07/09/2015 — file TIN_-_country_sheet_EL_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `GR-EUTIN`. «Greece issues TINs (CPR numbers), which are not reported on official documents of identification.»

- [Εγκύκλιος «Οδηγίες για την απόδοση και τη λειτουργία του Αριθμού Μητρώου Κοινωνικής Ασφάλισης (ΑΜΚΑ)», ΑΔΑ ΨΒΦΠ46ΝΛΔΓ-ΠΧΖ (01/04/2024), implementing ΚΥΑ Φ80320/109864/14-12-2023 (ΦΕΚ Β΄7280/22.12.2023) under art. 153 of Law 3655/2008 as replaced by art. 74 of Law 4826/2021](https://diavgeia.gov.gr/doc/%CE%A8%CE%92%CE%A6%CE%A046%CE%9D%CE%9B%CE%94%CE%93-%CE%A0%CE%A7%CE%96?inline=true). Υπουργείο Εργασίας και Κοινωνικής Ασφάλισης, Γενική Γραμματεία Κοινωνικών Ασφαλίσεων. Current, accessed 2026-07-23. `GR-AMKA-CIRC`. «Ο Αριθμός Μητρώου Κοινωνικής Ασφάλισης (Α.Μ.Κ.Α.) αποτελεί υποχρεωτικό αριθμό εργασιακής και ασφαλιστικής ταυτοποίησης όλων των φυσικών προσώπων που υπάγονται στο σύστημα κοινωνικής ασφάλισης της χώρας.»

Further source material: [corrected AADE A.1181/2025](https://www.aade.gr/sites/default/files/2026-01/a1181_2025_0.pdf) · [python-stdnum](https://github.com/arthurdejong/python-stdnum) · [stdnum-js1.11.4](https://app.unpkg.com/stdnum@1.11.4/files/src/gr/vat.ts) · [2012 Python history](https://lists.arthurdejong.org/python-stdnum-commits/2012/msg00008.html)

<a id="gr-passport-provenance"></a>

## Greek passport numbers: direct issuer lexical rule

`gr.passport` · `Stdnum\GR\Passport`

The parser checks the format only. The generator samples numbers starting
with `AA`. Neither establishes historical completeness or allocation.

Accept exactly two uppercase ASCII Latin letters followed by seven ASCII
decimal digits: `[A-Z]{2}[0-9]{7}`. Preserve significant and all-zero decimal
bodies. Reject lowercase, Greek letters, Unicode digits, separators, surrounding
whitespace, extra country codes and MRZ fillers. Do not trim, case-fold, strip,
pad or transliterate input. String conversion and JSON return canonical text. Select the masked format for display.

This checks only the qualified national-number representation. It establishes
neither allocation, authenticity, issuance, uniqueness, holder identity, document
class, status nor travel eligibility. No national checksum or semantic getter
is added. ICAO MRZ controls belong exclusively to the separate TD3 component.

1. **Identifier identity, width and alphabet — SOURCED.** The Greek Police
   National Passport Center's current [Query passport
   page](https://www.passport.gov.gr/passports/SearchStolenLostPassEn/), read
   13 November 2026, explicitly names the passport number: “A valid passport number
   consists of 2 (capital Latin) characters followed by 7 numerical digits.”
   The same page labels the field Passport Number and describes a wanted-passport
   query. This is a direct issuer statement about the national passport serial,
   rather than a Greek identity-card number, AFM, AMKA, CAN or ICAO check digit.
   Only the public explanatory page was read: no value was submitted and no
   lookup endpoint or wanted-status query was invoked.

2. **Historical corroboration — CORROBORATED, bounded.** The European
   Commission's [OCS validation analysis, release 1.5, updated 22 July 2014](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf),
   section 2.12, PDF page 14, separately identifies the Greek passport and gives
   two Latin letters plus seven digits, with illustrative `ZH9999999`.
   Its general interface accepts case-insensitive letters and insignificant
   punctuation/whitespace. Those user-entry conveniences are not evidence of
   the exact printed representation and are not imported. The current issuer
   rule independently supplies uppercase-only input. The 2014 technical analysis
   is historical corroboration, not current comprehensive issuing law.

3. **No invented allocation or checksum — UNSOURCED complete allocation.**
   The bounded research established no exhaustive current/historical prefix
   table or national-number checksum. No letter exclusion, zero ban, prefix
   classification or last-digit control is manufactured. Acceptance therefore
   includes syntactically matching unallocated strings; all 26 letters in each
   prefix position and all 10 decimals in each suffix position are lexical
   possibilities, not claims that every combination has been issued.

4. **History and document classes remain limited.** The issuer's public rule
   supplies the current passport-number grammar without enumerating every
   historical model, special passport or related travel-document family.
   Matching shapes cannot identify their class or generation. Other shapes
   remain outside this qualified representation; this is not a claim they
   cannot have existed. Identity cards, alien/refugee travel documents and
   other identifiers are not qualified by transferring this rule.

5. **Issued-number evidence.** The issuer's documented grammar and synthetic vectors leave historical and special-class coverage unresolved. A wanted-passport service checks a different fact. The library has no corpus of issued personal numbers or existence check for that population.

6. **Generator subset.** The documented format permits two letters. The
   generator chooses `AA` and draws seven digits independently,
   retaining leading zeroes. This is a strict lexical subset of the direct issuer
   grammar; no allocation claim follows from the chosen prefix. Generated values
   may coincide with issued numbers and are never described as unissued.
   The established portable seeded RNG, null-seed draw and ignored-clock behavior
   are preserved. A Python builder authored before the validator freezes 32 seed
   anchors independently of the PHP validator/Faker.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

<a id="gr-tk-provenance"></a>

## Greek ταχυδρομικός κώδικας

`gr.tk` · `Stdnum\GR\Tk`

`gr.tk` represents the Hellenic Post postal code. The postal operator labels its own field “Ταχυδρομικός κώδικας” and prints both 101 88 and 10188. The UPU identifies the Greek “Postcode” as “5 digits to the left of the locality name, with a space between the 3rd and 4th digits”. It illustrates 151 24 and 151 10 in Marousi. **SOURCED** for five ASCII digits in compact or 3+2 presentation. Canonical text preserves every digit. [Hellenic Post, TED procurement notice 1524, organisation details](https://media.elta.gr/uploads/media/etairia//diakirixeis//1524prokirixi3042024.pdf) · [UPU Greece](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/grcEn.pdf)

**Scope and generation.** The UPU and Commission’s country profiles describe geographic and sorting components. They do not prescribe a closed set of admissible prefixes for this field. This contract deliberately accepts unused prefixes rather than inferring future exclusions from locality examples. The Faker fixes the illustrated 151 prefix and pads one draw from 0–99 to two digits. Neither endpoint confirms the local office or delivery district. [EC postal code profiles, Greece](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3)

[source-1]: https://docs.govhub.gr/ipiresies/gsisregistry/pliroforiesforologikoumitroouv1.pdf
