# Finland

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Henkilötunnus (HETU)](#fi-hetu-provenance)
- [Finnish VAT (ALV nro)](#fi-vat-provenance)
- [Finnish individual tax number](#fi-veronumero-provenance)
- [Finnish passport numbers: Police-qualified current lexical format](#fi-passport-provenance)
- [Finnish postinumero](#fi-postinumero-provenance)
- [Finnish Y-tunnus / Business ID](#fi-ytunnus-provenance)
- [Historical Finnish Register of Associations registration number](#fi-associationid-provenance)

<a id="fi-hetu-provenance"></a>

## Henkilötunnus (HETU)

`fi.hetu` · `Stdnum\FI\Hetu`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain.

The parser checks a `DDMMYY` date, a recognised century marker, three individual digits and a modulo 31 check character. The reference date and handling of artificial series are configurable.

**Generation.** The generator uses a complete date in 1800–2099 up to the reference day and a classic century marker (`+`, `-` or `A`). It chooses an individual number from `002` through `899` with the appropriate parity for the encoded sex.

**Encoded fields.** `encodedBirthDate(): ?DateTimeImmutable` returns the civil
date at midnight UTC. `encodedSex(): ?Stdnum\Semantic\EncodedSex` reads the
individual number. [Decree 690/2022, §2](https://www.finlex.fi/api/media/statute/17253/mainPdf/main.pdf?timestamp=2022-07-08T00%3A00%3A00.000Z#page=1)
specifies the HETU formation rule and “miespuolisilla pariton ja naispuolisilla parillinen”
(odd male, even female). The expanded marker set took effect on 1 January 2023.

`usesArtificialSeries(): bool` identifies the opt-in 900–999 series. Both getters
return `null` on that series, even with a valid calendar date and control.
[HE 132/2022, p. 19](https://www.finlex.fi/api/media/government-proposal/692431/mainPdf/main.pdf?timestamp=2022-09-14T21%3A00%3A00.000Z#page=19)
describes the artificial convention “joiden loppuosa alkaa 9:llä”.
PHP serialization restores this branch with revalidation. Parsing the
canonical text again requires `allowArtificial: true`. Ordinary detection
uses the strict default.

### Validation rules

- All whitespace is removed and the value is upper-cased; no other character is stripped (the hyphen is the 1900s century marker, so it is kept). **No separate grade**.
- After normalisation, a character outside 0-9, +, - and the letters ABCDEFHJKLMNPRSTUVWXY, or a value with no digit at all (empty, marker-only), is InvalidFormat. **Library policy**.
- Exactly 11 characters (DDMMYYcIIIC), else InvalidLength. **Sourced**.
- Fixed shape DDMMYYcIIIC: day tens digit 0-3, month tens digit 0-1, six date digits, a century marker, three individual-number digits and a final control character from 0123456789ABCDEFHJKLMNPRSTUVWXY; otherwise InvalidFormat. **Sourced**.
- Character 7 is the century marker: + = 1800s; -, Y, X, W, V, U = 1900s; A-F = 2000s; any other character is InvalidFormat. **Sourced**.
- DDMMYY, read in the marker's century, must be a real calendar date, else InvalidDate. **Sourced**.
- A decoded birth date after the reference date (now, injectable; default the current UTC date) is InvalidDate. **Library policy**.
- Individual number (characters 8-10) below 002 is InvalidComponent (000 and 001 are reserved). **Sourced**.
- Individual number 900-999 (artificial identifiers, keinotunnus) is InvalidComponent unless allowArtificial is set. **Sourced**.
- The control character (11th) must equal 0123456789ABCDEFHJKLMNPRSTUVWXY[int(DDMMYYiii) mod 31], else InvalidChecksum. **Sourced**.

**Rule sources**

- DVV / Väestörekisterikeskus; InvalidLength reason per Validation and typed failures — DVV / Väestörekisterikeskus. «**The `FI\Hetu` gap** is closed by adding the missing explicit length guard between its (new) alphabet check and its structural date regex, so a wrong-length HETU now reports `InvalidLength`.»
- DVV / Väestörekisterikeskus — DVV / Väestörekisterikeskus. «Unlike the CPR or personnummer, the HETU carries an **explicit century marker**, so the birth date resolves directly.»
- future birth date policy (Deterministic generation and time; Privacy and disclosure §4). «The century being explicit, the birth date resolves, so a date after `now` is `InvalidDate`. **python-stdnum does not future-check at all**, so it accepts future HETUs; we reject them.»
- DVV — DVV.
- DVV; HE 132/2022 (per National civil number rules §5) — DVV. «Keinotunnuksiksi tai keinohenkilötunnuksiksi kutsutaan yleensä muodoltaan henkilötunnusta vastaavia tunnuksia, joiden loppuosa alkaa 9:llä.»
- DVV checksum specification — DVV.

### Issuance and scope

**Identifier `FI.HETU` — henkilötunnus.**

- **Issuing authority:** Digi- ja väestötietovirasto (Digital and Population Data Services Agency), on registration in the Population Information System
- **English name:** personal identity code
- **Structure as published:** 11 characters: 6 digits (ddmmyy) + 1 century character (+ / - / Y X W V U / A B C D E F) + 3 digits + 1 alphanumeric control character

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`FI-DVV`). «Henkilötunnus on yksilöimiskeino, joka yksilöi henkilöt vielä tarkemmin kuin nimi. … Henkilötunnusta käytetään henkilöiden yksilöintiin eri viranomaisten rekistereissä ja tietojärjestelmissä».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`FI-VERO-TIN`). «Finns have no TIN numbers. Instead: The taxpayer identifier for individuals is the personal identity code».
- **Vat** — distinct identifier, not declared (`FI-VERO-VAT`).
- **Company** — distinct identifier, not declared (`FI-VERO-TIN`).
- **Social security** — ambiguous, outside the registry vocabulary (`FI-EUTIN`). «Finland issues TINs which are reported on official documents of identification. The TIN is the Finnish Social Security number, given at birth or when immigrating by the Digital and Population Data Services Agency.».

### Sources

- [Henkilötunnus / Personal identity code](https://dvv.fi/henkilotunnus). Digi- ja väestötietovirasto (Digital and Population Data Services Agency). Current, accessed 2026-07-23. `FI-DVV`. «Henkilötunnus on yksilöimiskeino, joka yksilöi henkilöt vielä tarkemmin kuin nimi. … Henkilötunnusta käytetään henkilöiden yksilöintiin eri viranomaisten rekistereissä ja tietojärjestelmissä sekä näiden välisessä tietoliikenteessä.»

- [Personal identity code (English)](https://dvv.fi/en/personal-identity-code). Digi- ja väestötietovirasto (Digital and Population Data Services Agency). Current, accessed 2026-07-23. `FI-DVV-EN`. «A personal identity code is issued to a person who is registered in Finland's Population Information System.»

- [Check the TIN][source-1]. Verohallinto (Finnish Tax Administration). Current, accessed 2026-07-23. `FI-VERO-TIN`. Exact quotation unverified.

- [VAT number][source-2]. Verohallinto (Finnish Tax Administration). Current, accessed 2026-07-23. `FI-VERO-VAT`. «If you are registered for VAT in Finland, the VAT number is formed using the country code FI and a string of digits that is the same as the Business ID without the dash between the two last digits. For example, if the Business ID is 0765432-1, …»

- [TIN Country Sheet: Finland (FI), version 30/06/2025 — file TIN_-_country_sheet_FI_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `FI-EUTIN`. «Finland issues TINs which are reported on official documents of identification. The TIN is the Finnish Social Security number, given at birth or when immigrating by the Digital and Population Data Services Agency.»

- [Finland - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied; document updated February 2025). Current, accessed 2026-07-23. `FI-OECD`. Exact quotation unverified.

### Related identifiers

- **`FI.VERONUMERO` — veronumero** (Verohallinto (Finnish Tax Administration); public tax number register under the Act on the individual tax number and the tax number register (473/2021)). The authority issues it for: person, tax. ⚠ The quote behind person, tax does not name the identifier. Sources: [Verohallinto (Finnish Tax Administration)](https://www.vero.fi/en/individuals/tax-cards-and-tax-returns/arriving_in_finland/work_in_finland/specific-instructions-for-different-occupations/coming-to-a-construction-site-or-a-shipyard/Tax_number/), [Verohallinto (Finnish Tax Administration)][source-1].

**Generation**

`Hetu::fake(?DateTimeImmutable $birthDate = null, ?string $sex = null,
?int $seed = null, ?DateTimeImmutable $now = null, ?int $minAge = null, ?int $maxAge = null): static` constructs only
ordinary personal identity codes. The issuer's current [DVV guidance](https://dvv.fi/en/personal-identity-code),
retrieved 2026-11-06, names the exact identifier: «A personal identity code is
issued to a person who is registered in Finland’s Population Information System.»
It gives the ordinary 002..899 individual domain and its sex parity. The current
[Decree 128/2010 §2](https://www.finlex.fi/fi/lainsaadanto/2010/128), amended 690/2022
effective 1 January 2023, is headed *Henkilötunnuksen määräytyminen* and states
«Henkilötunnus muodostuu syntymäajasta, yksilönumerosta ja tarkistusmerkistä
mainitussa järjestyksessä.» It supplies the date positions, century markers,
parity and full 31-row remainder table. These formation rules are **SOURCED**.

Generation preserves a complete civil birth date in 1800-01-01..2099-12-31,
intersected with the civil reference day of `now`. It uses only the established
markers + (1800s), - (1900s) and A (2000s); the parser continues to support the
other official markers. The individual number is 003..899 odd for male or
002..898 even for female. The control is the published table entry for the
nine digits DDMMYYIII modulo 31; the marker is outside that arithmetic.

With no explicit date or age bounds, the method draws across the entire documented interval;
no lifespan or current-holder-age promise follows. The draw order is date, sex,
individual number, skipping supplied options. Invalid sex, unsupported/future
dates and unusable reference clocks fail before PRNG creation. Civil-date
normalization and seed normalization follow the established common API.

There is no artificial 900..999 option, partial date, allocation-era selector or
official-reserved-example mode. `now` bounds the birth date and does not simulate
an issuance date. Generated values can coincide with issued identifiers; there
is no identity, existence, reservation, uniqueness or non-allocation assurance.
Personal existence cannot be checked publicly and remains an open risk. No
generated value is queried, and the validator and its artificial opt-in are
unchanged. Added vectors are synthetic, independently constructed from the
remainder table; sweeps independently reduce decimal digits modulo 31 and check
all three markers, ordinary endpoints and exact date/sex fidelity.

- **electronic identification number** (`fi-satu`, related type `Stdnum\FI\Hetu`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [Laki väestötietojärjestelmästä ja Digi- ja väestötietoviraston varmennepalveluista (661/2009), 63 §](https://www.finlex.fi/fi/lainsaadanto/2009/661) — Finlex (consolidated text), in force; [Valtioneuvoston asetus väestötietojärjestelmästä (128/2010), 2 § and 3 §](https://www.finlex.fi/fi/lainsaadanto/2010/128) — Finlex (consolidated text), in force, amended to 947/2023. The electronic identification number Digi- ja väestötietovirasto (DVV) forms from a technical identifier in the population information system — distinct from the henkilötunnus `FI\Hetu` models. Laki väestötietojärjestelmästä ja Digi- ja väestötietoviraston varmennepalveluista (661/2009) 63 § (Finlex, in force): «Digi- ja väestötietovirasto muuttaa teknisen tunnistetiedon yksilölliseksi sähköiseksi asiointitunnukseksi, kun:» … «Tekninen tunnistetieto ja sähköinen asiointitunnus muodostuvat kahdeksasta satunnaisesti valitusta numerosta sekä tarkistusmerkistä.» Valtioneuvoston asetus väestötietojärjestelmästä (128/2010) 3 § gives the check: «tarkoitetun teknisen tunnistetiedon ja sähköisen asiointitunnuksen tarkistusmerkki on numero tai kirjain. Tarkistusmerkki saadaan jakamalla kahdeksannumeroinen luku 31:llä, jolloin tarkistusmerkki määräytyy 2 §:n 4 momentin mukaisesti.» — 2 § 4 is the henkilötunnus's own remainder table. `FI\Hetu` refused nine characters as `InvalidLength`, indistinguishable from a typo. The matcher normalises as `FI\Hetu` does (whitespace stripped, upper-cased) and claims eight digits followed by the character that table gives for their value mod 31. It cannot claim a valid HETU, by construction: nine characters against eleven, and `FI\Hetu` consults it only at its length rejection. RESIDUAL: (a) the internal technical identifier has the same shape and is labelled this class; (b) one nine-character string of the shape in 31 passes the check; (c) no public existence service is available for this personal identifier.
- **temporary personal identifier (Kanta services)** (`fi-kanta-temporary-identifier`, related type `Stdnum\FI\Hetu`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Testimateriaali](https://www.kanta.fi/fi/jarjestelmakehittajat/testimateriaali) — Kela, Kanta-palvelut, last updated 20.10.2026; [Test material](https://www.kanta.fi/en/system-developers/test-material) — Kela, Kanta-palvelut, last updated 20.10.2026. The identifier a health or social-care organisation gives a client whose henkilötunnus is not known; each organisation issues its own. Kela, Kanta-palvelut, *Testimateriaali* (kanta.fi, last updated 20.10.2026): «Tilapäisten yksilöintitunnusten hallinnoinnista vastaa jokainen organisaatio itse, eikä Kela anna niitä asiakkailleen.» and «Tilapäisten yksilöintitunnusten OID-tarkenteet ovat muotoa: 1.2.246.10.y-tunnus.22.vuosi.tilapäinen yksilöintitunnus 1.2.246.10.y-tunnus.10.toimipaikka.22.vuosi.tilapäinen yksilöintitunnus.» — an OID whose last arc the organisation defines. `FI\Hetu` refuses a dotted OID as `InvalidFormat`. No `matches` predicate: only the OID wrapper is published, how the business ID is written in its arc is shown only by examples in the national OID guide of 2007, and the temporary identifier itself has no published shape, so a bare one cannot be recognised.
- **12-digit tax number** (`fi-veronumero`, related type `Stdnum\FI\Hetu`). Select `fi.veronumero` for the twelve-digit individual tax number used in construction and shipbuilding. Its structural check preserves all zeros. Register membership requires separate evidence. HETU identifies a distinct field. [Standalone qualification](fi.md#fi-veronumero-provenance)

<a id="fi-vat-provenance"></a>

## Finnish VAT (ALV nro)

`fi.vat` · `Stdnum\FI\Vat`

8 national digits with Finnish Business-ID modulo 11; no personal HETU conversion.

**Generation.** Seven body digits plus Finnish Business-ID control.

### Validation rules

- The validator strips whitespace and the separators `-`, `.`, `/`, `,` and `:`, then converts letters to uppercase. **Library policy**.
- One leading FI country code is stripped. **Sourced**.
- After normalisation and prefix strip, digits only, else InvalidFormat. **Sourced**.
- Exactly eight digits (the seven-digit Business ID body plus its check digit), else InvalidLength. **Sourced**.
- The weighted sum over all eight digits with weights 7,9,10,5,8,4,2, 1 must be 0 mod 11, else InvalidChecksum; a body leaving remainder 1 has no valid check digit and always fails. **Sourced**.
- Dispatcher entry fromNationalNumber(): after separator stripping, a value still leading with FI is a doubled prefix and is InvalidFormat (nothing is stripped on this path). **Library policy**.

**Rule sources**

- [Verohallinto, 'VAT number'; fi.vat: the VIES country code is FI [OFFICIAL]](https://www.vero.fi/en/businesses-and-corporations/taxes-and-charges/vat/international-commerce/vat-number/) — Verohallinto (Finnish Tax Administration), retrieved 2026-07-23. «If you are registered for VAT in Finland, the VAT number is formed using the country code FI and a string of digits that is the same as the Business ID without the dash between the two last digits.»
- [Verohallinto, 'VAT number'][source-2] — Verohallinto (Finnish Tax Administration), retrieved 2026-07-23.
- Vero describes how to form a VAT number from the registered Business ID. Its example illustrates the prefix and removal of the dash. For the example body `0765432`, the Business ID weights give a sum of 196 and a remainder of 9 modulo 11. The required digit is 2, so the validator rejects the printed `0765432-1` when presented as `FI07654321`. [Vero VAT-number guidance][source-2] · [Vero Business ID control, §1.1](https://www.vero.fi/globalassets/tietoa-verohallinnosta/ohjelmistokehittajille/finnish-tax-administration_the-control-character-for-verifying-the-authenticity-of-finnish-business-ids-and-personal-identity-codes.pdf)

### Issuance and scope

**Identifier `FI.ALV` — arvonlisäveronumero.**

- **Issuing authority:** Verohallinto (Finnish Tax Administration), on VAT registration
- **English name:** VAT number
- **Structure as published:** FI + 8 digits (the Business ID without the dash)

**Uses in the registry**

- **Tax** — not issued for it (by enumeration), not declared (`FI-VERO-TIN`). «Finns have no TIN numbers. Instead: The taxpayer identifier for individuals is the personal identity code / The taxpayer identifier for corporate taxpayers is the Business ID».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`FI-VERO-VAT`). «If you are registered for VAT in Finland, the VAT number is formed using the country code FI and a string of digits that is the same as the Business ID without the dash between the two last digits. For example, if the Business ID is 0765432-1, …».
- **Company** — ambiguous, `Kind::Company` declared (`FI-VERO-VAT`). «If you are registered for VAT in Finland, the VAT number is formed using the country code FI and a string of digits that is the same as the Business ID without the dash between the two last digits.».

### Sources

- [VAT number][source-2]. Verohallinto (Finnish Tax Administration). Current, accessed 2026-07-23. `FI-VERO-VAT`. «If you are registered for VAT in Finland, the VAT number is formed using the country code FI and a string of digits that is the same as the Business ID without the dash between the two last digits. For example, if the Business ID is 0765432-1, …»

- [Finland - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied; document updated February 2025). Current, accessed 2026-07-23. `FI-OECD`. Exact quotation unverified.

- [Check the TIN][source-1]. Verohallinto (Finnish Tax Administration). Current, accessed 2026-07-23. `FI-VERO-TIN`. Exact quotation unverified.

### Related identifiers

- **`FI.YTUNNUS` — yritys- ja yhteisötunnus** (Business Information System (PRH / Verohallinto)). The authority issues it for: tax, company. ⚠ The quote behind tax, company does not name the identifier. Sources: [Verohallinto (Finnish Tax Administration)][source-1], [OECD (jurisdiction-supplied; document updated February 2025)][source-3], [Verohallinto (Finnish Tax Administration)][source-2].

Further source material: [*How to calculate the control character for verifying the authenticity of Finnish Business IDs and personal IDs*, VH/6207/00.01.00/2022, v2.0, 1 January 2023, §1.1](https://www.vero.fi/globalassets/tietoa-verohallinnosta/ohjelmistokehittajille/finnish-tax-administration_the-control-character-for-verifying-the-authenticity-of-finnish-business-ids-and-personal-identity-codes.pdf)

<a id="fi-veronumero-provenance"></a>

## Finnish individual tax number

`fi.veronumero` · `Stdnum\FI\Veronumero`

**PARTIAL, with a ten-example Faker.** The Finnish Tax Administration describes the identifier as a “12-character string of numbers”. It assigns a tax number separately to natural persons with a Finnish personal ID. Construction workers must display the number on identification, and shipyard workers joined the requirement from 1 July 2022. The earlier Act 1231/2011 concerned construction. Its successor is Act 473/2021. Employment and employer changes leave the tax number intact. The Person and Tax facets represent this identity. [Tax Administration, Individual tax numbers and the public tax number register, §§1–4](https://www.vero.fi/en/detailed-guidance/guidance/48791/individual-tax-numbers-and-the-public-tax-number-register2/)

- **Alphabet, width and significant zeros.** **SOURCED.** The guidance names the individual tax number and fixes twelve digits. Ilmoitin exchange instructions identify columns 52 through 63 as the returned Veronumero. Preserve all twelve places. The response-status and request codes occupy separate fields. Short, padded-out or punctuated input fails. No internal separator or case conversion applies. [Tax Administration §2.1](https://www.vero.fi/en/detailed-guidance/guidance/48791/individual-tax-numbers-and-the-public-tax-number-register2/), [Ilmoitin response instructions, 16 June 2022, p. 8](https://www.vero.fi/contentassets/4be5ede7345a4b32a394d7a230ae807c/verohallinto_veronumeron-lahety.pdf).

- **Sequence, control and historical allocation.** **UNSOURCED.** The guidance and exchange layout provide no verifier equation or restriction on first/last digits. Accept every twelve-digit spelling including zero-prefixed text. This accepts unissued series. No inference of age, sex, birth date or present employment follows. The 2022 change broadened the registration context. No distinct historical field grammar was established.

- **Reality and generation.** **SOURCED** for the ten illustrative response records at p. 8. The illustration prints all eleven leading nines followed by each last digit from zero through nine. The Faker uses one portable draw over exactly those ten examples, in file order. Seed 42 selects the seventh example. These documented examples can repeat, with no guarantee of nonassignment. The tests also use synthetic digit positions and preserve leading zeros. [Vero's worked exchange example](https://www.vero.fi/contentassets/4be5ede7345a4b32a394d7a230ae807c/verohallinto_veronumeron-lahety.pdf).

Offline validation cannot establish a worker’s current register status. The public service requires a name and tax number to check a registration. No worker lookup was made, leaving actual allocation unverified. String conversion and JSON return canonical text. Select the masked format for display. Python's fi.veronumero identifies this field. The Finnish personal ID and Business ID retain their own contracts.

<a id="fi-passport-provenance"></a>

## Finnish passport numbers: Police-qualified current lexical format

`fi.passport` · `Stdnum\FI\Passport`

`Stdnum\FI\Passport` accepts **two uppercase ASCII
letters followed by seven decimal digits**, preserving significant zeros. This
is a **FORMAT_ONLY** national passport-number identity. Current issuer guidance
qualifies the shape; exhaustive historical numbering and class-specific series
are **PARTIAL**. There is no inferred issue date, expiry, document class, letter
allocation or national checksum. ICAO TD3 and its MRZ controls remain separate.

Retrieval is not a publication/effect date.

1. **Current shape — SOURCED.** Finnish Police's
   [Using your passport](https://poliisi.fi/en/using-your-passport) directly says:
   “On all current passports, the first two characters of the passport number are
   letters and the remaining seven characters are numbers.” This names the
   passport number, rather than a Finnish personal identity code or MRZ control.
   The same current guidance is repeated on
   [Apply for a passport](https://poliisi.fi/en/passport). The reviewed pages do
   not specify a numbering commencement date or a serial-control equation.
   A nine-character number has no appended tenth national control here.

2. **Current models and classes — SOURCED context, unqualified allocation.**
   [PRADO FIN-AO-07001](https://www.consilium.europa.eu/prado/en/FIN-AO-07001/index.html)
   names **Passi_Pass**, category A passport, ordinary document, first issued
   **13 March 2023**, and currently marked valid; that record was generated
   4 May 2023. PRADO separately identifies
   [temporary FIN-AP-07001](https://www.consilium.europa.eu/prado/en/FIN-AP-07001/index.html),
   [emergency FIN-AP-07003](https://www.consilium.europa.eu/prado/en/FIN-AP-07003/index.html),
   [diplomatic FIN-AD-07001](https://www.consilium.europa.eu/prado/en/FIN-AD-07001/index.html)
   and [service FIN-AS-07001](https://www.consilium.europa.eu/prado/en/FIN-AS-07001/index.html),
   all first issued 13 March 2023. These are distinct documents, not evidence of
   a shared allocated prefix. Police's
   [Finnish-language guidance](https://poliisi.fi/nain-kaytat-passia) distinguishes
   ordinary, Åland, temporary, seafarer's, emergency, alien's, refugee, service
   and diplomatic travel documents, including their different machine-reading
   capabilities. The issuer's general current-passport shape is used without
   claiming that syntax identifies any one class. Alien's passports and refugee
   travel-document populations are not separately qualified by this API.

3. **Historical limits — unqualified, not a new rejection rule.**
   [PRADO FIN-AO-02001](https://www.consilium.europa.eu/prado/en/FIN-AO-02001/index.html)
   identifies an ordinary model introduced 1 January 1997, marked invalid after
   31 October 2014. Its reviewed text does not state a number composition.
   The [2017 ordinary model](https://www.consilium.europa.eu/prado/en/FIN-AO-06001/index.html)
   likewise supplies no explicit serial formula in its reviewed text. Police's
   current wording is not projected backwards into a universal history. No
   additional historical width, single-letter prefix or numeric form was
   qualified, and none is fabricated. Historical numbers matching the declared
   lexical envelope parse without dates; this proves no historical coverage.

4. **Alphabet/allocation — UNSOURCED acceptance residual
   (`fi-passport-alphabet-allocation`).** The issuer says letters without an
   exhaustive allocation alphabet. A–Z is admitted in both positions, including
   I/O/Q; all decimal suffixes including zero are accepted. No prefix ban is
   inferred from a specimen or another country's passport. This admits
   **6,760,000,000** lexical strings; the unallocated share is unknown. Searches
   included the current English/Finnish Police pages and current/historical
   PRADO classes listed above. They do not establish an exhaustive allocation
   table or national checksum. This is a bounded sourcing result, not a claim
   that no fuller rule exists. Bare uppercase ASCII is the supported input
   representation: no whitespace/separator cleanup, case folding, Unicode
   normalization or OCR repair is promised. Original input is bounded before
   lexical inspection.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

The **LEXICAL_ONLY** Faker samples two A–Z positions and seven decimal positions,
using exactly nine portable local RNG draws in that order. It samples the
Police-qualified lexical shape with the explicit allocation residual above;
it is not an official issuing process. Historical or class-specific prefixes
are not invented. Independent Python seed anchors cover ordinary, signed,
wrapped and integer-extreme seeds. Explicit seeds preserve global MT state;
null/omitted seed uses the established one global seed draw. The optional clock
is unread, and generation has no retry or external lookup.

Generated values may coincide with issued numbers. There is no issuance,
nonassignment, reservation, uniqueness, fictional-holder, authenticity, holder
identity, expiry or travel-eligibility guarantee.

**Sensitive contract and comparison.**

String conversion and JSON return canonical text. Select the masked format for display. Explicit `value()`, `compact()` and Raw formatting
provide controlled disclosure. The seven generic integrations keep the existing
safe JSON/Form/ORM boundaries. Parsing checks only the declared structure.

The inspected stdnum-js 1.16.0 `src/fi/passport.ts`, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, SHA-256
`399d91dc893727da8e24ccfbbdbfabc7c5485f7736d6c1976fc19c0ddc75e166`,
uses the same two-letter/seven-digit pattern after broader Unicode/separator
cleanup and cites Microsoft DLP and Wikipedia. It supplies no separate national
checksum or Faker. It is a comparison implementation, not normative issuing
authority; coverage mapping remains PARTIAL rather than claiming normalization,
history, class-allocation or full behavioral parity.

<a id="fi-postinumero-provenance"></a>

## Finnish postinumero

`fi.postinumero` · `Stdnum\FI\Postinumero`

`fi.postinumero` represents Posti’s postcode. The UPU labels it “Postcode” and specifies “5 digits to the left of the locality name”. Its examples include 00550 Helsinki for home delivery and 00101 Helsinki for a P.O. box. **SOURCED** for five contiguous decimal positions. Preserve initial zeros in storage and presentation. [UPU Finland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/finEn.pdf)

**Final digit and territory.** The UPU qualifies the zero and one endings for home and box delivery as general patterns. Posti’s change history includes the withdrawal of 97999 Rovaniemi, witnessing another ending. The parser accepts all ten last digits to cover special and historical values. This leaves unused codes in the accepted envelope. The Åland sheet says “The Åland Islands follow the Finland postal system” and shows AX-22100. The AX prefix on a mailed address is separate from the five-digit field. Neither territory nor allocation can be inferred from acceptance. [Posti, postal code changes](https://www.posti.fi/en/postal-code-areas) · [UPU Åland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/alaEn.pdf)

**Generation.** Use the common home-delivery ending. Draw once from 0–9999, pad to four digits and append 0. This subset excludes other delivery types and does not verify that a delivery point exists.

<a id="fi-ytunnus-provenance"></a>

## Finnish Y-tunnus / Business ID

`fi.ytunnus` · `Stdnum\FI\Ytunnus`

Use eight ASCII digits with an optional hyphen before the last digit. The parser accepts no VAT prefix and adds no leading zeroes.

**Generation.** The generator draws a six-digit prefix from `000000` through `999999`. A second draw chooses a seventh digit for which the control fits in one digit.

- **Finnish business/organisation identity; no register inference.** SOURCED. [YTJ Business ID](https://ytj.fi/en/index/businessid.html), updated 24 September 2025; business/organisation identifier issued by PRH/Tax Administration. Its format illustration alone is not a checksum positive.

- **Seven body digits, hyphen, decimal control.** SOURCED. [PRH Business ID of an association](https://www.prh.fi/en/companiesandorganisations/yhdistysrekisteri/business_id.html), updated 12 May 2023: “The Business ID consists of seven digits, a dash, and a control mark, for example 1234567-1.”

- **Eight-digit compact input.** SOURCED. [YTJ search instructions](https://ytj.fi/en/index/companysearch/searchinstructions.html), “You no longer need to type the Business ID with the hyphen”; printed hyphen is added by its search service.

- **Exact weights, MOD11 and remainder 0/1 branches.** SOURCED. [Vero v2.0](https://www.vero.fi/globalassets/tietoa-verohallinnosta/ohjelmistokehittajille/finnish-tax-administration_the-control-character-for-verifying-the-authenticity-of-finnish-business-ids-and-personal-identity-codes.pdf), 1 January 2023, §1.1: “Business IDs are comprised of an individualised string of numbers and a control character, in this order.”

- **Statutory serial/control formation, same identity.** SOURCED. [Government Decree 288/2001](https://www.finlex.fi/fi/lainsaadanto/2001/288), §3, current consolidated 21 May 2015: “Yritys- ja yhteisötunnuksen muodostavat järjestysnumero ja tarkistusnumero mainitussa järjestyksessä.”

- **Issued leading-zero reality specimen.** SOURCED. [Vero payment information](https://www.vero.fi/en/businesses-and-corporations/taxes-and-charges/payments/making-payments-from-other-countries/), updated 24 November 2025, agency's own explicitly named Business ID; single observation only.

- **No allocation filtering, including the arithmetic all-zero string.** UNSOURCED acceptance scope. The named decree, Vero §1.1, PRH/YTJ pages were searched/read; no authoritative allocation predicate was established. 9,090,909 seven-body/control combinations satisfy the equation, including 00000000. Acceptance establishes only width/control, not that any unsampled combination is issued or available.

The all-zero string has no specifically acquired issued evidence. Compared with
a one-string zero ban, accepting it adds exactly one structurally valid string;
no sourced ban was invented. Full allocation, historic/exception completeness
and universal issued-number coverage remain open false-positive/reality risks.
The tests never assert absence of false negatives from the document alone.

The Business ID parser does not accept a VAT number prefixed with FI.
Call `toYtunnus()` on a Finnish VAT object or `toVat()` on a Business ID.
Both conversions preserve the eight digits. Finnish HETU
is the existing `fi.hetu` sibling with different personal-control rules. YTJ's
pre-18 September 2019 association registration numbers are no longer used and are
not parsed as Business IDs. OVT/EDI0037-prefixed addresses and the Vero-described
sub-accounting-unit extensions are contextual identifiers outside this fixed
Business-ID API; no suffix checksum or truncating conversion is invented.

Source/control/format qualification and current minimal reality evidence are
bounded. Neither conversion confirms VAT registration or current status.

<a id="fi-associationid-provenance"></a>

## Historical Finnish Register of Associations registration number

`fi.associationid` · `Stdnum\FI\AssociationId`

**PARTIAL.** The former *yhdistysrekisterinumero* identifies a registered association. The register began on 15 March 1919. Its first entrant reports that its number was 1. PRH states “The registration numbers recorded in the Register of Associations are no longer in use” and dates the transition to 18 September 2019. The Business ID (*Y-tunnus*) identifies new registrations and has its own contract. PRH still permits historical searches by registration number. The Company facet denotes the registered legal entity. [PRH history, 2004](https://www.prh.fi/material/sites/prh/attachments/5xaTLbwOu/prhtieto12004.pdf) · [First association, Ars Magna 2022](https://www.kristillinentaideseura.fi/wp-content/uploads/2023/03/ArsMagna-2022-www.pdf) · [PRH, change of identifier](https://www.prh.fi/en/companiesandorganisations/yhdistysrekisteri/business_id.html) · [PRH search instructions](https://www.prh.fi/en/companiesandorganisations/yhdistysrekisteri/register_extracts_rules_and_other_details/details_of_associations_chambers_of_commerce_or_religious_communities.html)

- **Sequence and canonical value.** **SOURCED.** Historical Regulation 506/1989 §5 assigned each association the next registration number in sequence (“Uudelle yhdistykselle annetaan juoksevasta numerosarjasta kulloinkin vuorossa oleva rekisterinumero”). The first association and PRH examples support positive decimal integers. A padded input within the accepted width denotes the same integer. Canonicalization drops initial padding, preserves internal and terminal zeros, and rejects zero alone. PRH's roster prints unpadded integers. Input padding is a parser convenience. The law provides no separate control digit. [506/1989 §5, original instrument](https://www.finlex.fi/fi/lainsaadanto/saadoskokoelma/1989/506) · [PRH January 2017 roster, Rekisterinumero column](https://www.prh.fi/material/sites/prh/attachments/yhdistysrekisteri/bbLEfmtB0/yhdistykset_poistokuulutus_paivitetty_foreningar_avregistreringskungorelse_uppdaterad_20170102.xlsx).

- **Width.** **CORROBORATED**, `fi-associationid-historical-width`. The first entrant reports one digit. The PRH roster contains 37,692 numeric registration fields with widths two (2), three (56), four (631), five (15,787) and six (21,216). Helsinki's official application illustrates one to three digits before the thousands point. The bounded historical profile admits one through six digits. The cited decree specifies sequence without a maximum, and the roster covers one removal proceeding. A seven-digit archival series outside those sources would be rejected. The last assigned serial and a complete allocation ledger remain unverified. Accepting through 999999 also admits unissued values. [PRH removal proceeding and roster](https://www.prh.fi/fi/yrityksetjayhteisot/yhdistysrekisteri/yhdistyslaki/yhdistyslakimuuttuu.html) · [Helsinki application guide, pp. 5–6](https://www.hel.fi/static/sote/ajankohtaista/KH_SOTE_avustus_ohje-sahkoisen-avustushakemuksen-tekoon_2022.pdf).

- **Presentation.** **SOURCED.** Helsinki's application names the field and displays 123.456, 12.456, 1.456 and an ungrouped 123. Its instruction places the point immediately before the final three digits, with no point for shorter numbers. PRH's roster supplies the compact spelling. `Grouped` formats the canonical integer accordingly. Other punctuation and misplaced points fail. [Helsinki, p. 6](https://www.hel.fi/static/sote/ajankohtaista/KH_SOTE_avustus_ohje-sahkoisen-avustushakemuksen-tekoon_2022.pdf).

- **Assignment and generation.** **UNSOURCED** for any historically reserved test range, final counter, permitted gap or restoration policy. The examples in Helsinki's municipal form explain punctuation and PRH's archived roster contains real organisational registrations. The sources identify no issuer-reserved fictional range. The validator makes no current status or allocation inquiry.

The identifier is public organisational information. The tests include short organisational series, independently transcribed display examples, padded inputs and malformed groupings. The published comparison with Python concerns the historical registration identity only.

The historical Faker selects a positive, unpadded serial from 1 through 999999. This covers the sequential field and all six corroborated widths. It generates historical-format fixtures independently of the archived roster and makes no claim about the last assignment, membership or present status.

[source-1]: https://www.vero.fi/en/About-us/contact-us/forms/filling-instructions/check_the_structure_of_tin_code/
[source-2]: https://www.vero.fi/en/businesses-and-corporations/taxes-and-charges/vat/international-commerce/vat-number/
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/finland-tin.pdf
