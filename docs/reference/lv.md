# Latvia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Latvian citizen passport: corroborated historical lexical representation](#lv-passport-qualification)
- [Latvian postcode](#lv-pasta-indekss-provenance)
- [Personas kods (PK)](#lv-personas-kods-provenance)
- [Latvian VAT (PVN)](#lv-vat-provenance)

<a id="lv-passport-qualification"></a>

## Latvian citizen passport: corroborated historical lexical representation

`lv.passport` · `Stdnum\LV\Passport`

`lv.passport` / `Stdnum\LV\Passport` implements a **CORROBORATED historical
FORMAT_ONLY** representation: exactly **two uppercase ASCII letters followed by
seven ASCII decimal digits**, `[A-Z]{2}[0-9]{7}`. The independently qualified
Faker is **LEXICAL_ONLY**, fixed `LV` followed by seven decimal draws.

This does **not** qualify the complete numbering grammar of the 2015, 2024 or 2026
ordinary generation, all earlier citizen models or exceptional travel documents.
The numbering of the current generation remains unresolved.
No model, issuing series or citizen status is inferred from a match. Preserve
significant zeros, with no whitespace cleanup, separator stripping, Unicode
substitution, case folding, national checksum or appended MRZ control.

1. **Historical citizen-passport specimen — observed image SOURCED;
   original-publication attribution CORROBORATED.** The European Commission's
   Latvia TIN country sheet, version 15 June 2017, page 2, labels the illustration
   **“3.1. Passport (Pase)”**. Its actual rendered SPECIMEN data page displays
   **`LV0000000`** in the Passport No. field, separately from the PIC/TIN field
   identified by a red arrow. The illustrated book has type P, country code LVA,
   PASE/PASSPORT title and a 2007 illustrative issue date; these identify the
   passport rather than the eleven-digit personal code or the adjacent ID card.
   No holder data is collected. The source is a published fictional specimen,
   not an issued-population observation. It proves that illustrated historical
   number and visible field identity, not a complete prefix/alphabet grammar or
   precise PRADO model-date mapping.

The actual [2017 PDF mirrored by Clickworker](https://www.clickworker.com/wp-content/uploads/2023/12/TIN_-_country_sheet_LV_en.pdf)
   was read as text and rendered page 2 was independently inspected. The
   [Commission TIN portal](https://taxation-customs.ec.europa.eu/online-services/online-services-and-databases-taxation/taxpayer-identification-number-tin_en)
   directly lists official-document illustrations and the country ZIP dated
   26 March 2026.
   One bounded acquisition of its linked English ZIP returned HTTP 429; the old
   direct 2017 EC file returned HTTP 500. Original EC bytes were not qualified, so
   the mirror's attribution remains a provenance gap. Other mirrors are not
   counted as independent grammar evidence. The TIN sheet's rules about PIC/TIN
   form source nothing for passport formation.

2. **Historical technical passport grammar — CORROBORATED.** The actual
   [PEAR Validate_LV passport method](https://github.com/pear/Validate_LV/blob/master/Validate/LV.php)
   identifies its subject as **“Validates a Latvian passport number”** and its
   executable expression admits two ASCII letters followed by seven digits,
   case-insensitively. The source has a 2006 copyright notice and a version 1.1
   header;
   its current master is not taken as a dated issuing-law instrument. It is a
   Latvian technical-library witness, not the national issuing authority.
   Its nearby comment's eleven-character example disagrees with the executable
   seven-digit suffix and is rejected as a positive fixture. No PEAR code is
   copied or linked into production; the independent implementation reuses this
   library's existing sensitive-passport contracts.

3. **Independent research statement — CORROBORATED technical context.**
   Gorskis et al., [A Hybrid Approach to the Automatic Detection of Personal Data
   in Latvian-Language Texts](https://www.mdpi.com/1999-5903/18/7/354),
   Future Internet 18(7), 354, 9 July 2026, explicitly states:
   **“The Latvian passport number consists of 2 letters followed by 7 digits.”** Its Riga Technical
   University/industry authors study personal-data detection. The paper does
   not establish a competent issuing rule, every prefix, generation continuity
   or passport authenticity. Some illustrative document examples elsewhere are
   inconsistent with the stated shape; they are not imported as positive
   vectors. Its corpus/detection metrics are not authority validation verdicts
   and are not reused as a passport population. Its identical eID shape also
   demonstrates why a lexical match cannot establish document class.

4. **Uppercase ASCII and width — CORROBORATED representation.** PEAR's explicit
   ASCII alphabet and seven-decimal suffix, the independent research statement
   and the separately inspected historical uppercase specimen corroborate the
   bounded `[A-Z]{2}[0-9]{7}` envelope. They do not enumerate issuing allocations.
   This parser deliberately accepts every uppercase ASCII prefix and every
   seven-digit body, including significant/all-zero bodies; those are lexical
   constructions, not claims that all 676 prefixes are actually issued.
   Lowercase is refused under the existing strict original-input passport
   policy. Input over 128 bytes is TooLarge. Empty text or characters outside
   uppercase ASCII alphanumerics produce InvalidFormat; other alphanumeric
   widths produce InvalidLength; misplaced letters or digits at nine bytes
   produce InvalidFormat. These are library diagnostics, not additional Latvian
   law.

5. **Citizen classes and current-generation grammar remain separate.** The
   [current Latvian Cabinet Regulation 134](https://likumi.lv/ta/id/244720-personu-apliecinosu-dokumentu-noteikumi),
   including amendment 835 of 22 December 2025, distinguishes Annex 2 ordinary
   citizen
   **“Latvijas pilsoņa pases paraugs”** and labels **“Pases Nr./Passport
   No./Passeport No.”** without independently stating its full serial grammar.
   Separate non-citizen/travel-document/eID annexes explicitly state letter/digit
   structures, but their rules are not transplanted to the citizen passport.
   These class distinctions are SOURCED; exhaustive ordinary-citizen current
   numbering remains UNSOURCED. The English translation excludes the 2025 change
   and cannot replace the current Latvian text.

[PRADO LVA-AO-01005](https://www.consilium.europa.eu/prado/en/LVA-AO-01005/index.html)
   and the [PMLP announcement of 6 February 2024](https://www.pmlp.gov.lv/lv/jaunums/no-12februara-latvija-saks-izsniegt-jauna-parauga-pases)
   independently source the ordinary model's identity and introduction on
   12 February 2024, not its complete numbering grammar. [LVA-AO-01004](https://www.consilium.europa.eu/prado/en/LVA-AO-01004/index.html)
   identifies the 2015 model. The inspected current legal annex, PMLP guidance,
   2024 announcement and PRADO text did not enumerate a complete citizen grammar.
   The 2007 and 2004 laws and the other issuer materials examined remain
   recorded as acquisition results, not a claim that no rule is published.

6. **Rejected detector envelope and related identifiers.**
   [Microsoft Purview](https://learn.microsoft.com/en-us/purview/sit-defn-latvia-passport-number)
   defines a DLP envelope with two alphanumeric prefix characters and seven
   digits. That admits numeric/mixed prefixes not qualified by the historical
   citizen evidence. Neither its no-DLP-checksum statement nor its regex is
   issuing law. Latvian personal codes, identity cards, non-citizen passports,
   alien/refugee/stateless documents and visa serials remain distinct identities,
   even where strings share the same shape. An accepted string does not prove
   citizenship, class or that an identity card number is a passport.

8. **Pinned comparison — PARTIAL identity, no semantic parity.** Actual
   stdnum 1.16.0 `src/lv/passport.ts` was read, SHA-256
   `20639744a61170679f24e75bf3708cdedbfb618321453d9028bdbaebe58fc274`.
   It implements the broader DLP shape with alphanumeric prefix characters and
   Unicode/separator cleanup. PHP's independent historical letter-prefix representation, strict
   input and sensitive outputs differ. The comparator supplies no issuing
   authority and the mapping cannot claim parity.

9. **Open residual and privacy/reality risks — UNSOURCED**
   `lv-passport-current-allocation-history`. The lexical envelope admits
   6.76 billion strings. Complete prefix allocations, continuity of current
   2024/2026 forms, all historical or special classes and national control
   schemes are not qualified. Format-valid strings may be unissued or outside the represented citizen
   class; genuine other-generation forms may be refused. No zero-false-negative
   assertion follows. Personal issued-population reality testing is unavailable/
   unperformed; a published specimen is not such an oracle. The mirror-original
   provenance gap and these coverage limits remain open.

String conversion and JSON return canonical text. Select the masked format for display. There is no lookup,
   authentication, assignment, holder, expiry, status or travel-eligibility
   guarantee. No number was submitted, invalid-document corpus acquired or real
   holder collected.

<a id="lv-pasta-indekss-provenance"></a>

## Latvian postcode

`lv.pasta_indekss` · `Stdnum\LV\PastaIndekss`

`lv.pasta_indekss` validates the Pasta indekss postal-routing field. Section 9 of the Latvian address guidance calls the parts of the *pasta indekss* “burti LV” and “četrciparu skaitlis”. The UPU names the “Postcode” as four digits preceded by LV and illustrates LV–1050 and LV–4035. Latvijas Pasts identifies a domestic Rīga address whose *pasta indekss* changed from LV-1046 to LV-1002. The country letters therefore occur in the domestic index as well. [UPU Latvia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/lvaEn.pdf) · [Latvijas Vēstnesis, address recommendations §9](https://www.vestnesis.lv/ta/id/51772) · [Latvijas Pasts, domestic routing change](https://pasts.lv/jaunumi/sutijumi/latvijas-pasts-vienai-adresei-riga-mainis-pasta-indeksu)

**SOURCED** for the fixed LV and four decimal positions. The package accepts the joined canonical form or the operator’s one ASCII hyphen after LV. It folds ASCII letter case and restores the hyphen in separated presentation. Bare digits only supply the numeric part. The field has no locality or current-office check. A syntactically valid former assignment can pass.

**Generation.** One inclusive uniform draw from 1000 through 1999, zero-padded to 4 digits. Prefix LV to the four digits. Domestic 1xxx subset. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

<a id="lv-personas-kods-provenance"></a>

## Personas kods (PK)

`lv.personas_kods` · `Stdnum\LV\PersonasKods`

**Encoded fields.** `usesLegacyLayout(): bool` identifies the dated layout.
`encodedBirthDate(): ?DateTimeImmutable` returns the decoded day at midnight
UTC or null for a modern code or a date after 2017-06-30. This last limit
applies only to extraction. A later day cannot describe a birth preceding
assignment under the dated scheme. The [Register of Natural Persons Law,
transitional provision 4](https://likumi.lv/ta/id/296185-fizisko-personu-registra-likums)
identifies the retained codes (“personas kods tika piešķirts līdz 2017. gada
30. jūnijam”) and their century marker (“septītais cipars norāda gadsimtu”). The law names centuries by ordinal. At YY = 00 the parser interprets markers 0, 1 and 2 as 1800, 1900 and 2000 respectively. This is a convention. No distinguishing issued example confirms that boundary here.
The legacy checksum and the modern-only generator retain their existing scope.

The sources describe the historical and current formats. No personal-register check establishes that every issued personal code passes the rejecting rules.

11 digits:legacy date/century/control form or modern 3[2-9] plus 9 digits with no date/control.

**Generation.** Modern post-2017 form 3[2-9] plus nine random digits.

### Validation rules

- Whitespace and hyphens (including the conventional - after the sixth digit) are stripped before any check. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: exactly 11 digits, else InvalidLength. **Sourced**. 98 (repealed 01.06.2017) section 4 independently fixes the 11-digit structure; EU and OECD TIN sheets corroborate).
- New form: a code starting 3 followed by 2-9 carries no birth date and no check digit and is valid on its eleven-digit structure alone (branch corroboration []). **Sourced**.
- Old form, component domain: a day field above 31 (a legal-entity shape) or a seventh digit above 2 (outside the century markers 0, 1, 2) -> InvalidComponent. **Sourced**.
- Old form, birth date: positions 1-6 (ddmmyy) with the century from the seventh digit (0 -> 1800s, 1 -> 1900s, 2 -> 2000s) must form a real calendar date, else InvalidDate (checked before the check digit). **Sourced**.
- future birth date policy: an old-form birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- Old form, legacy check digit: position 11 = (1 + sum of d_i*w_i over the first ten digits, w = 10,5,8,4,2,1,6,3,7,9) mod 11 mod 10, else InvalidChecksum (`lv-personaskods-legacy-checkdigit`). **Corroborated**.

**Rule sources**

- Fizisko personu reģistra likums, Art. 6(2) (new form) and transitional provision 4 (old form), corroborated by MK noteikumi Nr. 98 (repealed 01.06.2017), §4.
- Fizisko personu reģistra likums, Art. 6(2), corroborated by MK noteikumi Nr. 98 (repealed 01.06.2017), §4; PMLP, Change of personal identity number; OECD, Latvia - Information on Tax Identification Numbers.
- [OECD, Latvia - Information on Tax Identification Numbers; Fizisko personu reģistra likums, transitional provision 4, corroborated by MK noteikumi Nr. 98 (repealed 01.06.2017), §4][source-1] — OECD (jurisdiction-supplied by Latvia), retrieved 2026-07-23 (status: current). «the personal identity number contains the date of birth of the person (ddmmyy), the 7th digit indicates century»
- none published -- MK noteikumi Nr. 98 (repealed 01.06.2017), §5 classified the algorithm as restricted-access information and never stated it; no text in force states it; corroborated by independent-implementation agreement and the laacz.lv write-up. «Personas koda veidošanas algoritms ir ierobežotas pieejamības informācija»

### Limits of the evidence

- **CORROBORATED.** legacy (old-format) check digit, weights [10,5,8,4,2,1,6,3,7,9], (1 + Σ) mod 11 mod 10 (`lv-personaskods-legacy-checkdigit`). RE-SEARCHED, and STRENGTHENED rather than falsified: DG TAXUD, Functional Specifications - TIN Algorithms v7.00, 22/11/2024, marked 'Confidentiality: Publicly available (PA)' and scoped to 'all the algorithms of the MSs who are willing to share this information' (taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en, HTTP 200, 575,876 bytes, re-fetched a … **Open question.** By design, unpublishable: only a motivated PMLP request under state-inspectorate oversight, or the classified module, states the weights.

### Issuance and scope

**Identifier `LV.PERSONAS-KODS` — Personas kods.**

- **Issuing authority:** Pilsonības un migrācijas lietu pārvalde (PMLP), Fizisko personu reģistrs (Register of Natural Persons)
- **English name:** Personal identity number
- **Structure as published:** 11 digits. NEW FORM (initial registrations from 1 July 2017): first digit '3', second digit a random digit from '2' to '9', remaining digits random '0'–'9'. OLD FORM (allocated up to and including 30 June 2017, still valid): DDMMYY + a 7th digit for the century ('0' = 19th, '1' = 20th, '2' = 21st) + 4 further digits.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S1`). «As of 1 July 2017 an individual personal identity number, starting with the digit "3" will be allocated to all persons, regarding whom information will be included in the Register of Natural Persons (initial registration of a person).».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S2`). «For Individuals: TIN issued to individuals are identical with their personal identity number.».
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Personas koda maiņa / Change of personal identity number](https://www.pmlp.gov.lv/en/change-personal-identity-number). Pilsonības un migrācijas lietu pārvalde (PMLP), Latvia. Current, accessed 2026-07-23. `S1`. «The first digit of the personal identity number shall be "3", the second digit is a random digit from "2" to "9" automatically generated by the system, …»

- [Latvia — Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Latvia). Current, accessed 2026-07-23. `S2`. «For Individuals: TIN issued to individuals are identical with their personal identity number. … The first digit of the personal identity number shall be "3", …»

Further source material: [Fizisko personu reģistra likums, art. 6(2)](https://likumi.lv/ta/id/296185-fizisko-personu-registra-likums)

Latvian Cabinet Regulation No. 98, §§4–5, describes the historic eleven-digit personal code and limits the checksum algorithm. The official record dates loss of force to 1 June 2017. [Official period of force](https://likumi.lv/ta/id/187420-noteikumi-par-latvijas-iedzivotaju-registracijas-sistemas-klasifikatoru)

<a id="lv-vat-provenance"></a>

## Latvian VAT (PVN)

`lv.vat` · `Stdnum\LV\Vat`

11 national digits with separate legal-entity,legacy personal and modern random personal-code branches.

**Generation.** Modern personal-code subset:one PersonasKods Faker call, national value omitsLV.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One LV prefix is optional in national parsing; the EU national-only path rejects a doubled prefix. **Sourced composition; library policy for normalization**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- National value has eleven digits. **Sourced for the generated modern personal subset**.
- Legal-entity branch: a first digit above 3 (4-9) routes the value to the legal-entity check. **No separate grade**.
- Legal-entity check: the weighted sum of all eleven digits with weights 9,1,4,8,3,10,2,5,7,6, 1 must be 3 mod 11, else InvalidChecksum (`lv-vat-legalentity-checksum`). **Corroborated**.
- New personal code: a first digit 3 followed by 2-9 carries no birth date and no check digit and is valid on its eleven-digit structure alone (branch corroboration []). **Sourced**.
- Old personal code, birth date: positions 1-6 (ddmmyy) with the century from the seventh digit (year = 1800 + 100*digit + yy) must form a real calendar date, else InvalidComponent (`lv-vat-century-extrapolation`). **Sourced**.
- future birth date policy: an old-personal-code birth date later than the reference date (now, injectable; default the current UTC date; calendar dates compared, not instants) -> InvalidDate. **Library policy**.
- Old personal code, check digit: position 11 = (1 + sum of d_i*w_i over the first ten digits, w = 10,5,8,4,2,1,6,3,7,9) mod 11 mod 10, else InvalidChecksum (`lv-personaskods-legacy-checkdigit`). **Corroborated**.

**Rule sources**

- [VID, Reģistrācija PVN maksātāju reģistrā2025.gadā, 31 July 2025 p24](https://www.vid.gov.lv/lv/media/31106/download) directly supplies LV plus registration number or personal code. «Kāds ir PVN numurs» — «Reģistrācijas numurs vai personas kods ar prefiksu LV»
- EU-Commission and OECD TIN country sheets, VID and MK noteikumi Nr. 98 (2009; repealed 01.06.2017), as cited in lv.vat; in force: Fizisko personu reģistra likums, Art. 6(2) (new personal code) and transitional provision 4 (old personal code). The eleven digits following `LV` can represent a legal entity, a new personal code beginning with 32 through 39, or an old personal code with a birth date and century digit.
- [VID, Reģistrācija PVN maksātāju reģistrā2025.gadā, 31 July 2025 p24](https://www.vid.gov.lv/lv/media/31106/download) attaches the personal code; current Natural Persons Register Act 6(2) supplies its eleven-digit domain. The broader legal/legacy rules retain their separately recorded sources. «Reģistrācijas numurs vai personas kods ar prefiksu LV»
- no VID or Enterprise Register publication; python-stdnum and vat-validator agree and the anchor 52000000000 computes to 3.
- Fizisko personu reģistra likums, Art. 6(2).
- EU-Commission and OECD TIN country sheets, VID and MK noteikumi Nr. 98 (2009; repealed 01.06.2017), as cited in lv.vat; in force: Fizisko personu reģistra likums, transitional provision 4.
- none published (the personal algorithm is restricted-access); corroborated by python-stdnum, the Wikipedia 1101 form, the 2006 laacz.lv write-up and the anchors.

### Limits of the evidence

- **CORROBORATED.** legal-entity checksum, weights [9,1,4,8,3,10,2,5,7,6,1] over 11 digits, Σ mod 11 == 3 (`lv-vat-legalentity-checksum`). RE-SEARCHED, and STRENGTHENED rather than falsified: DG TAXUD, Functional Specifications - TIN Algorithms v7.00, 22/11/2024, marked 'Confidentiality: Publicly available (PA)' and scoped to 'all the algorithms of the MSs who are willing to share this information' (taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en, HTTP 200, 575,876 bytes, re-fetched a … **Open question.** A VID or Enterprise Register publication of the legal-entity check.

- **UNSOURCED.** The `person` facet on the PVN number's legal-entity form (leading digit 4 to 9) as a per-value possibility, not a fact (`lv-vat-person-possibility`). the VAT Act registers natural persons (art. 56(1)); the personal-code forms are theirs; the legal-entity form may be an individual merchant's register code or a VID code of a person without a personal code (MK 537 p. 21.2; VAT Act art. 145(8)); no source maps a legal-entity-form value to its holder class. Cost: all 255 VIES-confirmed organisation numbers in the reality corpora are reported person. **Open question.** A VID publication of a structural rule separating an individual merchant's or a VID-coded natural person's PVN number from an entity's.

### Issuance and scope

**Identifier `LV.VAT` — Reģistrācijas numurs Valsts ieņēmumu dienesta pievienotās vērtības nodokļa maksātāju reģistrā.**

- **Issuing authority:** Valsts ieņēmumu dienests (VID)
- **English name:** Registration number in the State Revenue Service VAT payers register
- **Structure as published:** VID 31 July 2025 p24 directly composes the VAT number from the registration number or personal code with LV. Natural Persons Register Act 6(2) independently supplies the modern eleven-digit personal code. Earlier universal absence statements are superseded; no legal or legacy checksum is inferred.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`LV-PVN-2026`, `LV-MK537`). «(1) Valsts ieņēmumu dienesta pievienotās vērtības nodokļa maksātāju reģistrā reģistrē: 1) fiziskās personas;» … «(8) Ja fiziskā persona — reģistrēts nodokļa maksātājs — ir mirusi, bet mantinieks vai tiesas iecelts aizgādnis turpina saimniecisko darbību mantojuma atstājēja vietā, tas izraksta nodokļa rēķinus savā vārdā un izmanto mantojuma atstājēja reģistrētā nodokļa maksātāja reģistrācijas numuru līdz brīdim, kad stājas spēkā likumīgo mantinieku mantojuma tiesības.».
- **Tax** — ambiguous, not declared (`S2`). «TIN issued to individuals are identical with their personal identity number … For Entities: … 9xxxxxxxxxx, Register of Enterprise: 4xxxxxxxxxx or 5xxxxxxxxxx».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S3`). «(2) PVN grupas dalībnieki visos darījumos ar personām, kuras nav šīs PVN grupas dalībnieki, lieto savu reģistrācijas numuru Valsts ieņēmumu dienesta pievienotās vērtības nodokļa maksātāju reģistrā.».

### Sources

- [Latvia — Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Latvia). Current, accessed 2026-07-23. `S2`. Exact quotation unverified.

- [Pievienotās vērtības nodokļa likums](https://likumi.lv/ta/id/253451-pievienotas-vertibas-nodokla-likums). Saeima (Latvia) — likumi.lv official consolidation. Current, accessed 2026-07-23. `S3`. «reģistrācijas numuru Valsts ieņēmumu dienesta pievienotās vērtības nodokļa maksātāju reģistrā»

- [Pievienotās vērtības nodokļa likums, art. 56(1), 126(1), 129(8), 145(8)](https://web.archive.org/web/20261016213528/https://likumi.lv/ta/id/253451-pievienotas-vertibas-nodokla-likums). Saeima (Latvia) — likumi.lv consolidation, read in the Internet Archive capture of 16.10.2026. Current (in force), accessed 2026-10-25. `LV-PVN-2026`. «(8) Ja fiziskā persona — reģistrēts nodokļa maksātājs — ir mirusi, bet mantinieks vai tiesas iecelts aizgādnis turpina saimniecisko darbību mantojuma atstājēja vietā, tas izraksta nodokļa rēķinus savā vārdā un izmanto mantojuma atstājēja reģistrētā nodokļa maksātāja reģistrācijas numuru līdz brīdim, kad stājas spēkā likumīgo mantinieku mantojuma tiesības.»

- [MK noteikumi Nr. 537, Noteikumi par nodokļu maksātāju un nodokļu maksātāju struktūrvienību reģistrāciju Valsts ieņēmumu dienestā, p. 21](https://web.archive.org/web/20250807131450/https://likumi.lv/ta/id/277257-noteikumi-par-nodoklu-maksataju-un-nodoklu-maksataju-strukturvienibu-registraciju-valsts-ienemumu-dienesta). Ministru kabinets (Cabinet of Ministers) — likumi.lv, read in the Internet Archive capture of 07.08.2025. In force at the capture, accessed 2026-10-25. `LV-MK537`. «21.2. personām, kurām Pilsonības un migrācijas lietu pārvalde nav piešķīrusi personas kodu, Valsts ieņēmumu dienests piešķir 11 zīmju nodokļu maksātāja reģistrācijas kodu;»

- [Kāds ir nodokļu maksātāja numurs, un kad tas atšķiras no personas koda (04.11.2024)](https://web.archive.org/web/20250803081756/https://lvportals.lv/skaidrojumi/369391-kads-ir-nodoklu-maksataja-numurs-un-kad-tas-atskiras-no-personas-koda-2024). LV portāls (official publisher's portal), answers by VID — secondary. Current at the capture (03.08.2025), accessed 2026-10-25. `LV-PORTALS-369391`. «Individuālais komersants ir fiziska persona, kas ierakstīta Komercreģistrā.»

- [The VIES Traders Manual, §4.8 Country VAT Number Format](https://www.revenue.ie/en/tax-professionals/tdm/value-added-tax/vat-information-exchange-system-VIES/vies-traders-manual.pdf). Revenue Commissioners (Ireland) — FOREIGN authority, cross-check only. Current, accessed 2026-07-23. `S4`. Exact quotation unverified.

### Related identifiers

- **`LV.ENTITY-TIN` — Nodokļu maksātāja reģistrācijas kods** (Valsts ieņēmumu dienests (State Revenue Service) and Uzņēmumu reģistrs (Register of Enterprises)). The authority issues it for: tax, company. ⚠ The quote behind tax, company does not name the identifier. Sources: [OECD (jurisdiction-supplied by Latvia)][source-1].

- **`person` is a possibility on the legal-entity form** (`lv-vat-person-possibility`): every value reports `Kind::Person`; on a personal-code form that is a fact, on the legal-entity form a possibility, so an organisation's number is reported person too (all 255 VIES-confirmed values in the reality corpora). **Open questions**

- LV VAT: values outside the observed issuance domain are accepted (known limitation)

Further source material: [Fizisko personu reģistra likums](https://likumi.lv/ta/id/296185-fizisko-personu-registra-likums)

VID’s VAT methodological guide, revised 29 May 2026, illustrates the VAT number as LV99999999999 and defines its decimal positions. This field is the VAT registration number. [VID methodological material](https://www.vid.gov.lv/lv/media/2299/download)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/latvia-tin.pdf
