# Belgium

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [BIS number](#be-bis-provenance)
- [Rijksregisternummer (RRN)](#be-rrn-provenance)
- [Belgian VAT (BTW)](#be-vat-provenance)
- [Belgian citizen electronic identity card number](#be-eid-provenance)
- [Belgian OGM/VCS payment reference](#be-ogm-vcs-provenance)
- [Belgian passport numbers: issuer-supported six/seven-digit representations](#be-passport-provenance)
- [Belgian postcode](#be-postcode-provenance)
- [BIS partial birth dates and counter parity](#be-bis-partial-date-and-counter-parity)

<a id="be-bis-provenance"></a>

## BIS number

`be.bis` · `Stdnum\BE\Bis`

**Encoded fields.** `encodedBirthDate(): ?DateTimeImmutable` returns the complete
20xx birth reading only for the +20 and +40 bands. It withholds ambiguous
pre-2000 years, unknown month or day, exhaustion tails and creation dates.
`birthDateCandidates()` lists complete readings newest first, with both 19xx
and 18xx for the older control convention. The +20 and +40 bands carry
birth fields. An incomplete field or a +60 creation date gives an empty list.
The [KSZ manual, pp. 8 and 16–17](https://www.ksz-bcss.fgov.be/sites/default/files/assets/diensten_en_support/cbss_manual_nl.pdf)
describes the shared numbering structure and century conventions.
A [comparison](api.md#comparing-personal-fields) can decide a requirement
when the complete readings agree on its outcome.
`birthYearSuffix(): ?string` returns YY except on the creation branch or
where a zero year and unknown month may signal an unknown year.
`encodedSex(): ?Stdnum\Semantic\EncodedSex` reads parity only in the +40 band.
`creationDate(): ?DateTimeImmutable` reads only the +60 branch under
either control convention. Both dates use midnight UTC.

The [Royal Decree of 8 February 1991, arts. 1–5/1](https://www.ejustice.just.fgov.be/eli/arrete/1991/02/08/1991022467/justel)
distinguishes “geboortedatum” from “aanmaakdatum”. Article 5's incomplete
month markers are 20 or 40 even when the last date digit advances. Readings
describe the original encoding. A subsequent correction to the register can
leave that encoding unchanged (art. 9).

11 digits in the BIS month+20/+40 scope, two-digit 97 complement, date/partial-date and century policies.

**Age-constrained generation.** The optional `?int $minAge` and `?int $maxAge` follow `now`. Either one selects [inclusive age draws](../guide/generation.md#optional-age-bounds) within 2000–2099 only. Explicit birth dates retain precedence after bounds validation, including earlier dates for which an exact age remains unavailable. Without bounds, seeded draws retain their original domain.

**Generation.** Complete dates 1900..2099; known-sex month+40; male odd 001..999/female even 000..998 counter; century-specific97 complement.

### Validation rules

- Whitespace, dots and hyphens are stripped (no other separator is accepted). **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 11 digits — six for the (adapted) birth date, three for the order number, two for the check number. **Sourced**.
- The all-zero value `00000000000` is InvalidFormat (a label guard; the value is rejected either way). **No separate grade**.
- Check number: the last two digits equal 97 − (first nine digits mod 97), the nine digits including the +20/+40-adjusted month; no match under either century convention is InvalidChecksum. **Sourced**.
- Century: for a birth in or after 2000 the nine digits are prefixed with `2` before the mod-97, so the check number selects the century (1900 or 2000); the two conventions never both match. **Sourced**.
- Month field (positions 3-4) must lie in 20..32 (sex unknown at assignment, +20) or 40..52 (sex known, +40); 00..12 (an RRN) or any other value is InvalidComponent. The real month is `field mod 20` (0 = unknown). **Sourced**.
- Creation-date form (Art. 5/1, since 14-07-2010): a month field of 61..72 marks a number assigned with no basic identification element; the first six digits are its creation date (month = field - 60), which must be a real date, not after the reference date and not before 2010-07-14, else InvalidDate; no counter parity; either Art. 4 check convention. **Sourced**.
- A known month (field mod 20 ≥ 1) with day 00 is InvalidDate: an unknown day or month zeroes both, so no known-month/unknown-day form exists. **Sourced**. No public BIS existence check is available.
- A known month with a known day must be a real calendar date in the resolved century (e.g. 30 February, field 42 day 30, is InvalidDate). **Sourced**.
- With the month unknown (field 20 or 40) the day field is not restricted: day 00, the order-number exhaustion overflow `YY 40 01`, `YY 40 02`, … and the unknown-year form `00 40 01` / `00 20 01` are accepted (`be-bis-month-unknown-day-tail`). **Unsourced**.
- future birth date policy: the resolved birth date must not be after the reference date (`now`, default current UTC); an incomplete date is lower-bounded at the 1st of the known month, or 1 January. **Library policy**.
- NOT enforced: a year floor — pre-1921 birth years are accepted (pre-1921 assignment by KSZ is an assignment-authority rule, not a validity rule). **Sourced**.
- NOT enforced: an order-number range — the order number (positions 7-9) is accepted across 000..999 in both bands; the RRN's 001..998 bound is not applied. **Corroborated**.
- NOT enforced: counter parity in the +20 (sex-unknown) band — even counters are accepted although BCSS's current register page says the counter is odd when the sex is unknown (`be-bis-counter-parity`). **Unsourced**.
- Facets: the BIS number is registered as Person only; the Tax facet is NOT asserted (the authority record is ambiguous on whether a BIS is a tax identifier) (`be-bis-tax-ambiguous`). **Unsourced**.

**Rule sources**

- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 1; BCSS manual ("same structure as RRN") — Crossroads Bank for Social Security (KSZ / BCSS), 8 February 1991, Art. 1. «The BCSS manual states the BIS *"heeft dezelfde structuur als het Rijksregisternummer"*.»
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 1 — Crossroads Bank for Social Security (KSZ / BCSS) — official reproduction of the decree, 8 February 1991, Art. 1.
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 4 — Crossroads Bank for Social Security (KSZ / BCSS) — official reproduction of the decree, 8 February 1991, Art. 4. «Art. 4: *"Het controlenummer wordt berekend door het getal van negen cijfers, dat gevormd wordt door de aaneenschakeling van de geboortedatum en het reeksnummer te delen door 97. De rest van deze deling wordt van 97 afgetrokken."*»
- Royal Decree of 13 October 1998 amending Art. 4 of the Royal Decree of 8 February 1991 — 13 October 1998; Moniteur belge 11 Nov 1998, numac 1998022655. «The **13 October 1998 amendment** added the alinea *"Voor de personen die geboren zijn in of na het jaar 2000 wordt de berekening…»
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 2 (NL + FR) — Crossroads Bank for Social Security (KSZ / BCSS) — official reproduction of the decree, 8 February 1991, Art. 2. «So the month field is in `20..32` (sex unknown; `20` = unknown month) or `40..52` (sex known; `40` = unknown month); the real month is `field mod 20`.»
- [Royal Decree of 22 June 2010 inserting Art. 5/1, Moniteur belge 14-07-2010, numac 2010203741](https://www.ejustice.just.fgov.be/cgi/article_body.pl?language=fr&caller=summary&pub_date=10-07-14&numac=2010203741) — FPS Social Security / FPS Employment. «Un premier groupe de ce numéro comprend six chiffres et représente la date de création du numéro d'identification. Les troisième et quatrième chiffres indiquent le mois, augmenté de 60.»
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 5 (disjunctive); current BCSS data manual — Crossroads Bank for Social Security (KSZ / BCSS), 8 February 1991, Art. 5.
- BCSS manual ("voor een bisnummer kunnen dat nullen zijn") — be.bis — Crossroads Bank for Social Security (KSZ / BCSS). «…but a *known* month with a *known* day must be a real calendar date (30 February is `InvalidDate`, not "day unknown").»
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 5 (exhaustion overflow; unknown year) — BIS partial birth dates and counter parity — Crossroads Bank for Social Security (KSZ / BCSS), 8 February 1991, Art. 5. «**exhaustion overflow** — *"Si les possibilités du numéro d'ordre sont épuisées, le sixième chiffre de la date de naissance est, lors d'une nouvelle immatriculation, augmenté d'une unité"*…»
- BCSS manual (pre-1921 births are KSZ-assignable) — be.bis — Crossroads Bank for Social Security (KSZ / BCSS). «A pre-1921 birth is KSZ-assignable (manual) — an *assignment-authority* rule, not a validity rule, so **no year floor is enforced**…»
- TI000 (for the RRN) + BCSS manual "same structure" — not restated for BIS — Crossroads Bank for Social Security (KSZ / BCSS). «…the order number is accepted `000..999`, the residual deferred to existence.»
- Royal Decree of 8 February 1991 (numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national), Art. 3 (parity only "si le sexe … est connu") vs BCSS register page (undated) — Crossroads Bank for Social Security (KSZ / BCSS), 8 February 1991, Art. 3. «The parity rule is **expressly conditioned on the sex being known**.»
- [OECD BE TIN sheet (names only the "Numero National (NN)") vs FPS Finance "Help with completing the non-resident income tax return" (names a "Belgian bis number")](https://finance.belgium.be/en/private-individuals/tax-return/non-resident/help-with-completing-the-tax-return) — FPS Finance (SPF Finances / FOD Financien), Belgium, retrieved 2026-07-23. «If you have a Belgian national register number or a Belgian bis number, we will ask for this number during the appointment.»

### Limits of the evidence

- **UNSOURCED.** The `tax` facet on the BIS number, not added because the authority record is ambiguous — recorded in both directions rather than asserted away as a definite "not a TIN" (`be-bis-tax-ambiguous`). OECD/BE names the National Register number (RRN) as the Belgian TIN, while an FPS Finance / SPF Finances page mentions the "bis number" alongside it in a tax context — so whether the BIS is itself a tax identifier is genuinely AMBIGUOUS in the authority record. The BIS stays Person-only (Registry and detection adds only stated-true facets); the ambiguity is recorded in both directions rather than settled by a gu … **Open question.** An FPS Finance / OECD statement settling whether the BIS number is a tax identifier in its own right, resolving the Kind::Tax facet either way.

- **UNSOURCED.** The non-enforcement of an odd creation counter in the +20 (sex-unknown) band (`be-bis-counter-parity`). BCSS's current register page says the counter is "oneven... als het geslacht niet gekend is", but the governing Royal Decree of 8 February 1991 conditions the parity rule on "Si le sexe de la personne est connu" (Art. 3) and prescribes only the "rang d'inscription" otherwise. The BCSS sentence is undated and describes present creation practice; the manual dates its rules elsewhere ("sinds...") a … **Open question.** A dated BCSS or decree statement of the counter parity for the sex-unknown band.

### Issuance and scope

**Identifier `BE.BIS` — BIS-nummer / Numero BIS.**

- **Issuing authority:** Banque-Carrefour de la securite sociale / Kruispuntbank van de Sociale Zekerheid (CBSS/KSZ-BCSS); created administratively by a municipality, an employer or a competent social-security institution
- **English name:** BIS number
- **Structure as published:** 11 digits, same layout as the NN but with the month field increased by 20 or 40

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`BE-SIGEDIS`). «BIS number: for people who are not registered in Belgium but who still come into contact with the Belgian government - for example, through work or social security.».
- **Tax** — ambiguous, not declared (`OECD-BE`). «For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made.».
- **Vat** — distinct identifier, not declared (`BE-FIN-VATREG`).
- **Company** — distinct identifier, not declared (`OECD-BE`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`BE-SIGEDIS`). «BIS number: for people who are not registered in Belgium but who still come into contact with the Belgian government - for example, through work or social security. Together, …».

### Sources

- [Jurisdiction's name: Belgium - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Belgium). Current, accessed 2026-07-23. `OECD-BE`. «For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made. …»

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Belgium (BE), Version 03/04/2017 (file TIN_by_country_en/TIN_-_country_sheet_BE_en.pdf in the portal's current country-sheet bundle)][source-2]. European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-BE`. «Belgium issues TINs, which are reported on official documents of identification. For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made.»

- [My identification number](https://sigedis.be/en/our-digital-services/citizens/my-identity/my-identification-number). Sigedis (Belgian social-security data institution, vzw/asbl set up under the FPS Social Security). Current, accessed 2026-07-23. `BE-SIGEDIS`. «There are two types: National registration number: for people who reside in Belgium and are entered in the population register. …»

- [Help with completing the non-resident income tax return](https://finance.belgium.be/en/private-individuals/tax-return/non-resident/help-with-completing-the-tax-return). FPS Finance (SPF Finances / FOD Financien), Belgium. Current, accessed 2026-07-23. `BE-FIN-HELP`. «If you have a Belgian national register number or a Belgian bis number, we will ask for this number during the appointment.»

- [VAT - Registration, change and cancellation of activity][source-3]. FPS Finance (SPF Finances / FOD Financien), Belgium. Current, accessed 2026-07-23. `BE-FIN-VATREG`. «You must first apply to the Crossroads Bank for Enterprises (CBE) for a company number.... Your team Management will activate your enterprise number as a VAT identification number»

**Generation**

`Bis::fake(?DateTimeImmutable $birthDate = null, ?string $sex = null,
?int $seed = null, ?DateTimeImmutable $now = null, ?int $minAge = null, ?int $maxAge = null): static` constructs the
complete-date, known-sex form only. Art. 1 names the identifier as the
«numéro d'identification des personnes physiques qui ne sont pas inscrites au
Registre national»; art. 11 assigns it to the Banque-carrefour. This is the BIS,
not the National Register number. The consolidated decree, current when retrieved,
and the BCSS reproduction are the primary formation sources (**SOURCED**).

- Dates are 1900-01-01..2099-12-31, intersected with the civil reference day of
  `now`; a supplied date is preserved exactly. This finite subset follows the
  library's conventional century selection. A pre-2000 control does not uniquely encode the century.
- Art. 2's known-sex month+40 branch is always selected; art. 3's three-digit order
  number is odd male/even female. Generation covers 000..998 even and 001..999 odd.
  Neither the decree nor the BCSS reproduction states the RRN 000/999 exclusion;
  none is imported. The three-digit/parity structure is sourced; actual allocation
  of either endpoint is not asserted, and the existing counter-range residual
  above is unchanged.
- Art. 4 computes 97 minus the residue of the nine-digit body, including the
  offset month. For a 2000s birth the 1998 amendment prepends 2 to that body.
  The result is 01..97, including 97 when the residue is zero.
- Omitted sex draws male/female; omitted date draws across the entire finite
  supported interval. The draw order is date, sex, counter, skipping supplied
  options. Invalid sex, an impossible date or a reference day outside the shared
  date arithmetic domain is refused before PRNG creation.

No +20 unknown-sex, partial-date, unknown-year, exhausted-date or +60 creation-date
branch is generated. No date of assignment, ordinal allocation history or RRN
counter prohibition is inferred. The pure construction may coincide with an
issued personal identifier; it promises neither identity, uniqueness,
non-allocation nor membership in an official reserved catalogue. There is no
public personal existence oracle, and no generated value is sent to an authority.
The missing reality-test risk remains open; no validator rule changed.

The added vectors are independently algorithm-constructed. Tests verify complete
date/sex fidelity, modulo 97 via divisibility, century conditioning, control 01..97,
counter 000/999 and deterministic seeds without consulting production constants.

- **TER register number** (`be-ter-register-number`, related type `Stdnum\BE\Bis`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Datawarehouse, variable Identificatienummer](https://dwh.ksz-bcss.fgov.be/nl/variabledetail/rijks-en-ksz-register/Variables/identificatienummer-3) — Kruispuntbank van de Sociale Zekerheid (KSZ/BCSS), current page, undated. One of the three numbers that serve as a person's INSZ for the social-security institutions, beside the National Register number (`BE\Rrn`) and the Bis register number (`BE\Bis`). The register operator, the Kruispuntbank van de Sociale Zekerheid (Datawarehouse, variable *Identificatienummer*, current page): «Alle personen die bekend zijn bij de Belgische socialezekerheidsinstellingen beschikken over een uniek nummer: het INSZ. Voor de personen opgenomen in het rijksregister komt dit nummer overeen met het Rijksregisternummer, zoniet met een Bisregisternummer, of het Terregisternummer.» No document obtained states its width, alphabet or check, so no shape is decidable and no `matches` predicate is given ; if TER numbers are INSZ-shaped, they could not be told from `BE\Rrn` or `BE\Bis` values without a published feature. Searched: the KSZ datawarehouse table descriptions (2022) and KSZ deliberation 02/47; not opened: the KSZ IdentifyPerson guide, the BCSS service definitions and the KSZ Act of 15 January 1990 art. 8.

**Open questions**

- BE BIS number: even counters are accepted when the sex is unknown (known limitation)
- BE BIS number: month-unknown forms accept any day tail (known limitation)

Further source material: [Justel decree](https://www.ejustice.just.fgov.be/eli/arrete/1991/02/08/1991022467/justel) · [BCSS reproduction](https://www.ksz-bcss.fgov.be/fr/page/arrete-royal-du-8-fevier-1991)

<a id="be-rrn-provenance"></a>

## Rijksregisternummer (RRN)

`be.rrn` · `Stdnum\BE\Rrn`

**Encoded fields.** `birthDateCandidates(): array` lists complete
`DateTimeImmutable` readings newest first at midnight UTC. The prefixed
control yields one 20xx date. The earlier series yields both 19xx and
18xx. Incomplete dates yield an empty list. `encodedBirthDate(): ?DateTimeImmutable`
returns only a unique reading. Even a synthetic 19xx input loses its century.
`birthYearSuffix(): ?string` returns YY, withholding a zero year with
zero month because the year can be unknown. Never read an overflow digit
as a day. The [original decree, pp. 5252–53](https://www.ejustice.just.fgov.be/mopdf/1984/04/21_1.pdf)
uses a zero month for an unknown day or month, with an exhaustion
increment in the last position. It does not identify a known month with
day 01 as an incomplete date. `encodedSex(): Stdnum\Semantic\EncodedSex` reads serial parity.

[TI000, pp. 1, 3–4](https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT000_Rijksregisternummer.pdf)
identifies the Rijksregisternummer and states “Voor de dossiers 18xx en 19xx
wordt het controlegetal uit dezelfde reeks getrokken.” See also the
[Royal Decree of 3 April 1984, arts. 1–5](https://www.ejustice.just.fgov.be/eli/arrete/1984/04/03/1984021129/justel)
for parity, incomplete dates and counter exhaustion.

11 digits in ordinary RRN month 00..12 scope,97 complement, partial-date and century policies.

**Age-constrained generation.** The optional `?int $minAge` and `?int $maxAge` follow `now`. Either one selects [inclusive age draws](../guide/generation.md#optional-age-bounds) within 2000–2099 only. Explicit birth dates retain precedence after bounds validation, including earlier dates for which an exact age remains unavailable. Without bounds, seeded draws retain their original domain.

**Generation.** Complete dates 1900..2099; male odd 001..997/female even 002..998 counters; century-specific97 complement.

### Validation rules

- Whitespace, dots and hyphens are stripped (no other separator is accepted). **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 11 digits (`YYMMDD` + 3-digit counter + 2 check digits). **Sourced**.
- The all-zero value `00000000000` is InvalidFormat (a label guard; the value is rejected either way). **No separate grade**.
- Check number: the last two digits equal 97 − (first nine digits mod 97) for a 1900s birth; neither convention matching is InvalidChecksum. **Sourced**.
- Century: for a birth from 2000 on, a `2` is prepended to the nine digits before the mod-97, so the check number itself selects the century (1900 or 2000); the two conventions never both match. **Sourced**.
- Month field must be 00..12 (00 = unknown month); a field above 12 (the BIS register's +20/+40 form) is InvalidComponent. **Corroborated**.
- Order number (positions 7-9): 000 and 999 are never assignable and are InvalidComponent (001..998 accepted). **Sourced**.
- NOT enforced: counter parity (odd = male, even = female) — without an external sex claim it is not a validity predicate, so only the two never-assignable endpoints are rejected. **Sourced**.
- Incomplete dates are accepted: an unknown month (`MM=00`) and/or unknown day (`DD=00`) is a legitimate form (`be-rrn-known-month-day-00`). **Sourced**.
- A known (non-zero) month with a known (non-zero) day must be a real calendar date in the resolved century (e.g. 30 February is InvalidDate). **Sourced**.
- With month 00 (unknown), the day field is not range-checked: any day 00..99 passes the date step. **No separate grade**.
- future birth date policy: the resolved birth date must not be after the reference date (`now`, default current UTC); an incomplete date is lower-bounded at the 1st of the known month, or 1 January. **Library policy**.

**Rule sources**

- TI000 (IBZ / Rijksregister); CBSS manual — be.rrn grade table, "11-digit structure" — IBZ — Rijksregister; Crossroads Bank for Social Security (CBSS/KSZ). «Eleven digits: `YYMMDD` + a 3-digit counter (odd = male, even = female) + 2 check digits…»
- [IBZ, "I.T. 000 – Het Identificatienummer", p.1; gazette confirmation KB 25 nov 1997 (numac 1997000892) amending KB 3 april 1984](https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT000_Rijksregisternummer.pdf) — IBZ (FOD Binnenlandse Zaken) — Rijksregister, v15.05.2016, p.1. «Dit controlegetal wordt als volgt berekend: het getal van negen cijfers, gevormd door de geboortedatum en het reeksnummer, delen door 97 ; de rest van de deling aftrekken van 97. Het resultaat van de aftrekking vormt het controlegetal.»
- [IBZ, "I.T. 000 – Het Identificatienummer", p.4](https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT000_Rijksregisternummer.pdf) — IBZ (FOD Binnenlandse Zaken) — Rijksregister, v15.05.2016, p.4. «For ≥2000 births (p.4): *"toevoeging van het cijfer 2 vóór de eerste negen cijfers... Dit getal van 10 cijfers wordt gedeeld door 97."*»
- python-stdnum (oracle) `0 ≤ MM ≤ 12`; base YYMMDD encoding. «**Month component.** The month field must be `00..12` (`00` = unknown month at issuance)…»
- TI000 / CBSS manual: "de 001 à 997 pour un homme et de 002 à 998 pour une femme" — IBZ — Rijksregister; Crossroads Bank for Social Security (CBSS/KSZ). «**Order number (counter, SOURCED).** TI000 and the CBSS manual assign the 3-digit *numéro d'ordre / reeksnummer* verbatim *"de 001 à 997 pour un homme et de 002 à 998 pour une femme"*…»
- TI000 (IBZ / Rijksregister); CBSS manual — be.rrn grade table, "counter parity" — IBZ — Rijksregister; Crossroads Bank for Social Security (CBSS/KSZ). «Parity alone is not a validity predicate without an external sex claim…»
- TI000 / CBSS manual: "2 of 4 nullen"; fictitious dates `01 00 1900` / `01 00 2000` — IBZ — Rijksregister; Crossroads Bank for Social Security (CBSS/KSZ). «Both TI000 and the CBSS manual encode an unknown component with **zeros**: *"bij een onvolledige of onbekende geboortedag en/of -maand worden er 2 of 4 nullen vermeld"*…»
- TI000 / CBSS manual: an unknown day is encoded 00, never as an impossible in-range day — IBZ — Rijksregister; Crossroads Bank for Social Security (CBSS/KSZ). «But a **known** (non-zero) month with a **known** (non-zero) day must be a real calendar date…»

### Issuance and scope

**Identifier `BE.NN` — Rijksregisternummer / Numero de Registre National / Numero National.**

- **Issuing authority:** Registre national des personnes physiques / Rijksregister van de natuurlijke personen (FPS Interior)
- **English name:** National Register number
- **Structure as published:** 11 digits (YYMMDD + 3-digit serial + 2-digit check)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`OECD-BE`). «For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`BE-FIN-INTORG`). «The national number is essential to identify the tax file of a taxpayer. Without a national number, we cannot register the information transmitted.».
- **Vat** — distinct identifier, not declared (`BE-FIN-VATREG`).
- **Company** — distinct identifier, not declared (`OECD-BE`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`BE-SIGEDIS`). «National registration number: for people who reside in Belgium and are entered in the population register.... Together, they are also known as NISS/INSZ numbers (social security identification numbers).».

### Sources

- [Jurisdiction's name: Belgium - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Belgium). Current, accessed 2026-07-23. `OECD-BE`. «For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made. …»

- [TAX IDENTIFICATION NUMBERS (TINs) Country Sheet: Belgium (BE), Version 03/04/2017 (file TIN_by_country_en/TIN_-_country_sheet_BE_en.pdf in the portal's current country-sheet bundle)][source-2]. European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-BE`. «Belgium issues TINs, which are reported on official documents of identification. For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made.»

- [International organisations - staff members' identification data](https://finance.belgium.be/en/enterprises/staff_and_remuneration/international-organisations). FPS Finance (SPF Finances / FOD Financien), Belgium. Current, accessed 2026-07-23. `BE-FIN-INTORG`. «the national number (identification number in the National Register mentioned on the residence or identity card)... The national number is essential to identify the tax file of a taxpayer. Without a national number, …»

- [VAT - Registration, change and cancellation of activity][source-3]. FPS Finance (SPF Finances / FOD Financien), Belgium. Current, accessed 2026-07-23. `BE-FIN-VATREG`. «You must first apply to the Crossroads Bank for Enterprises (CBE) for a company number.... Your team Management will activate your enterprise number as a VAT identification number»

- [My identification number](https://sigedis.be/en/our-digital-services/citizens/my-identity/my-identification-number). Sigedis (Belgian social-security data institution, vzw/asbl set up under the FPS Social Security). Current, accessed 2026-07-23. `BE-SIGEDIS`. «There are two types: National registration number: for people who reside in Belgium and are entered in the population register. …»

The Royal Decree of 3 April 1984, as consolidated, describes the Belgian National Register number. Its historically applicable fields and control must be read in their own period. [ejustice.just.fgov.be](https://www.ejustice.just.fgov.be/eli/besluit/1984/04/03/1984021129/justel)

<a id="be-vat-provenance"></a>

## Belgian VAT (BTW)

`be.vat` · `Stdnum\BE\Vat`

10 national digits beginning 0/1 with literal 97-complement control; optional BE input prefix.

**Generation.** Leading 0/1, seven further body digits, then literal control 01..97.

### Validation rules

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `BE` country code is removed before validation. **No separate grade**.
- The written `(0)` convention: a leading `(0)` is replaced by `0`. **No separate grade**.
- A legacy 9-digit form is left-zero-padded to 10 digits (applied before the alphabet and length checks). **Sourced**.
- Alphabet: digits only (after padding); any other character, or an empty value, is InvalidFormat. **Sourced**.
- Length: exactly 10 digits. **Sourced**.
- Leading digit must be 0 or 1; any other leading digit is InvalidComponent, unless the value is a declared establishment-unit number (next row). **Sourced**.
- A leading digit 2–8 whose last two digits equal 97 − (first 8 digits mod 97) — a KBO establishment-unit number — is rejected UnsupportedIdentifierClass instead of InvalidComponent (declared class be-establishment-unit). **Library policy**.
- Check number: the last two digits must equal 97 − (first 8 digits mod 97) — the KBO/BCE "division by 97" test. **Sourced**.
- The control is compared literally (range 01..97), so the impossible spellings `00`, `98`, `99` (body remainder 0, 95, 96) are rejected even though they satisfy the mod-97 congruence. **Sourced**.
- NOT enforced: an all-zero guard (python-stdnum's `int(number) > 0`) — `0000000000` fails only through the control rule (a body of 0 requires control 97), and `0000000097` is accepted. **Unsourced**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `BE` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.

**Rule sources**

- FOD Economie / SPF Économie, "Cookbook KBO/BCE Public Search Webservice", §2.1.1 (format `[01]?[0-9]{9}`, optional leading digit) — FOD Economie / SPF Économie (operator of the Crossroads Bank for Enterprises, KBO/BCE), §2.1.1. «…a legacy 9-digit form is left-zero-padded to 10.»
- FOD Economie / SPF Économie, "Cookbook KBO/BCE Public Search Webservice", §2.1.1 — FOD Economie / SPF Économie (operator of the Crossroads Bank for Enterprises, KBO/BCE), §2.1.1. «The register operator, **FOD Economie / SPF Économie** (which runs the Crossroads Bank for Enterprises, KBO/BCE), publishes the spec in its *"Cookbook KBO/BCE Public Search Webservice"* (§2.1.1): the format `[01]?[0-9]{9}`…»
- FOD Economie / SPF Économie, "Cookbook KBO/BCE Public Search Webservice", §2.1.1 (regex fixes the first digit to 0/1) — FOD Economie / SPF Économie (operator of the Crossroads Bank for Enterprises, KBO/BCE), §2.1.1. «**The leading `0`/`1` is a sourced validity rule.** The cookbook regex fixes the first digit to 0/1;…»
- Validation and typed failures; shape per RSZ Glossaire DmfA 2026/3, zone 00042, and the KBO Public Search cookbook R011.00 §2.6.1. «Il s'agit du numéro identifiant une unité d'établissement (numéro attribué par la Banque-Carrefour des Entreprises).»
- FOD Economie / SPF Économie, "Cookbook KBO/BCE Public Search Webservice", §2.1.1; worked pair 0314595348 valid / 0314595349 rejected — FOD Economie / SPF Économie (operator of the Crossroads Bank for Enterprises, KBO/BCE), §2.1.1. «…the "division by 97" check (*"moet voldoen aan de test met de rest van deling door 97"*)…»
- Belgian Finance, Bestek S&L/DA/2016/060, p.162 ("indien 0 dan 97"); KBO adjudication of each pair (ONGELDIG vs NIET TOEGEWEZEN) — Belgian Finance (Bestek); KBO/BCE (adjudication), Bestek S&L/DA/2016/060, p.162; KBO queried 2026-07-20. «Belgian Finance's *Bestek S&L/DA/2016/060*, p.162, describing the `ondernemingsnummer` field: *"Positie 1: 0 / Positie 2 tot 8: stamnummer / Positie 9 en 10: controle: rest van de deling van het stamnummer door 97 ; **indien 0 dan 97**"*.»

### Issuance and scope

**Identifier `BE.VAT` — Numero d'identification a la taxe sur la valeur ajoutee / BTW-identificatienummer.**

- **Issuing authority:** FPS Finance (General Administration for Taxation), activating the CBE enterprise number
- **English name:** VAT identification number
- **Structure as published:** BE + the 10-digit enterprise number

**Uses in the registry**

- **Vat** — issued for this purpose, `Kind::Vat` declared (`TAXUD-ANNEX2`). «BE le numero d'identification a la taxe sur la valeur ajoutee / BTW - identificatienummer».
- **Company** — issued for this purpose, `Kind::Company` declared (`BE-FIN-VATREG`). «You must first apply to the Crossroads Bank for Enterprises (CBE) for a company number.... Your team Management will activate your enterprise number as a VAT identification number».

### Sources

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf). European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [VAT - Registration, change and cancellation of activity][source-3]. FPS Finance (SPF Finances / FOD Financien), Belgium. Current, accessed 2026-07-23. `BE-FIN-VATREG`. «You must first apply to the Crossroads Bank for Enterprises (CBE) for a company number.... Your team Management will activate your enterprise number as a VAT identification number»

- [Jurisdiction's name: Belgium - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Belgium). Current, accessed 2026-07-23. `OECD-BE`. «For individuals the TIN corresponds to the "Numero National (NN)", which is attributed when a registration on the national Register of the physical persons is made. …»

### Related identifiers

- **`BE.ENTERPRISE_NUMBER` — Numero d'entreprise / Ondernemingsnummer** (Banque-Carrefour des Entreprises / Kruispuntbank van Ondernemingen (CBE/KBO-BCE), FPS Economy). The authority issues it for: tax, vat, company. ⚠ The quote behind vat, company does not name the identifier. Sources: [OECD (jurisdiction-supplied by Belgium)][source-1], [FPS Finance (SPF Finances / FOD Financien), Belgium][source-3], [European Commission, DG TAXUD - European TIN Portal][source-2].

- **establishment-unit number (vestigingseenheidsnummer)** (`be-establishment-unit`, be.vat): recognised offline and reported as `unsupported_identifier_class`. Ten digits, first digit 2–8 (RSZ DmfA zone 00042), last two the enterprise number's mod-97 complement (KBO cookbook R011.00 §2.6.1: «de test ‘delen door 97’»). 1,113 real numbers pass; the complement is stated by reference, and a leading 9 (the unofficial branch Id) stays `invalid_component`. See §"Declared class: the establishment-unit number".

Further source material: [*UID construction rules*, November 2020, p. 2](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf)

The Royal Decree of 24 June 2003 identifies the enterprise number and its components. A zero-body exclusion for Belgian VAT remains a separate residual. [ejustice.just.fgov.be](https://www.ejustice.just.fgov.be/eli/besluit/2003/06/24/2003011352/justel)

<a id="be-eid-provenance"></a>

## Belgian citizen electronic identity card number

**Production and control fields.** [IT195 type 0000][source-4] names “Identiteitsbewijs van Belg” and “nummer van 12 cijfers beginnend met 59x”. `seriesCode(): string` returns this three-digit group as printed. A 595 prefix alone cannot distinguish every card edition. For the citizen eID, INAMI record 52 field 16 identifies the “check digit (les deux derniers chiffres)”. `checkDigits(): string` preserves that supplied pair without asserting arithmetic or authenticity.

`be.eid` · `Stdnum\BE\Eid`

Twelve decimal digits in the 59 series of Belgian citizen electronic cards, compact or in printed 3-7-2 groups.

**PARTIAL.** The Belgian National Register automatically records the citizen's electronic card under IT195 type 0000. Its specification describes a “nummer van 12 cijfers beginnend met 59x”. The federal chip specifications give the “Card Number” twelve ASCII positions in tag 01. Tag 06 stores the separate eleven-position National Number. This contract covers the ordinary citizen eID, including earlier electronic editions. It has the Document facet. String conversion and JSON return canonical text. Select the masked format for display. [National Register IT195, 28 September 2026, type 0000][source-4], [FedICT applet 1.7, appendix 1](https://raw.githubusercontent.com/Fedict/eid-mw/5f9856d40ab414f2067d440e33e275c7d2dc1ae5/doc/sdk/documentation/Applet%201.7%20eID%20Cards/Appendix%201%20Belgian%20Electronic%20Identity%20Card%20content.pdf), [applet 1.8 ID file v5](https://raw.githubusercontent.com/Fedict/eid-mw/5f9856d40ab414f2067d440e33e275c7d2dc1ae5/doc/sdk/documentation/Applet%201.8%20eID%20Cards/ID_ADRESSE_File_applet1_8_v5.pdf)

- **Production series and width.** **SOURCED.** INAMI's document-carrier serial field specifies twelve decimal digits on Belgian citizen cards. The older electronic models begin with 59. Fingerprint models begin with 595. IT195 preserves the broader 59x family, so both generations may pass without an issue date. Kids-ID uses its own 61 series. Foreigners' residence documents have separate fields. Synthetic examples cover these boundaries and significant zeros in the serial. [INAMI electronic billing instructions, record type 52, field 16](https://www.inami.fgov.be/SiteCollectionDocuments/instructions_facturation_electronique.pdf), [IT195 type 0000][source-4].

- **Presentation.** **SOURCED.** The chip field preserves twelve compact characters. The printed presentation uses two hyphens separating 3, 7 and 2 digits, as shown on the municipality's publicly illustrated specimen and in the itsme card-number field. Accept that grouping or the compact number. Instructional mock-ups may carry a 000 prefix and dummy controls outside the documented production series. [Municipality of Schilde, illustrated eID, p. 3](https://www.schilde.be/sites/default/files/2021-07/210031_Gemeente%20Schilde_2970%20info_infoblad%20maartapril%202021_DEF.pdf), [itsme BEeidSn field](https://belgianmobileid.github.io/doc/confirmation/).

- **Terminal control.** **SOURCED** for the two-digit control in the citizen eID. **UNSOURCED** for an all-edition issuer equation and the representation of remainder zero. The IT195 modulo-97 sentence applies to the archived consular document with four post digits and a six-digit sequence. INAMI's explicit modulo equations in the cited table apply to residence cards. The itsme claim describes a direct remainder for Belgian citizen card numbers, but neither federal applet appendix prescribes its calculation. The validator accepts any terminal pair and can miss transcription errors. [INAMI record type 52, field 16](https://www.inami.fgov.be/SiteCollectionDocuments/instructions_facturation_electronique.pdf), [IT195 archived code 50][source-4], [itsme BEeidSn](https://belgianmobileid.github.io/doc/confirmation/).

- **Older forms, allocation and replacement.** **SOURCED** for the distinct historical European-model paper card. IT195 gives it municipal codes 001–589 and a seven-digit sequence with its own exclusions. The electronic series is centrally entered. A reissued card or an expired card can pass this offline check. Duplicate administrative fields do not extend the card number. **UNSOURCED** for a constructive production-compatible test range, document authenticity and current status. No card or person lookup was made. Outstanding risk includes any unqualified historic electronic series.

Python's be.eid covers the citizen electronic card number. A Belgian National Register number, BIS number and a national passport number have separate issuing identities.

**Native generation.**

Belgian citizen fingerprint-model card serial, initial 595, seven variable digits and two opaque decimal controls. After 595 draw 0–9999999 padded to seven, then 0–99 padded to two. The remaining positions are library-selected. Consular, residence-card and Kids-ID controls are separate and supply no check for this profile. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="be-ogm-vcs-provenance"></a>

## Belgian OGM/VCS payment reference

`be.ogm_vcs` · `Stdnum\BE\OgmVcs`

| Rule or facet | Source and scope | Grade |
|---|---|---|
| Belgian OGM/VCS identity; Bank payment-reference purpose | Febelfin AOS1 v1.2 title, sections 1–3; `<CdtrRefInf>/<Ref>` | SOURCED |
| Exactly twelve decimal digits: ten reference plus two control digits | Same, pages 1–2; electronic field representation | SOURCED |
| Control equals first ten digits modulo 97; zero becomes 97 | Same, pages 1–2; literal generated controls `01..97`, so `00/98/99` fail | SOURCED |
| Printed form `+++NNN/NNNN/NNNNN+++` | Same, page 1 and current credit-transfer conditions | SOURCED |
| Synthetic ten-digit Faker domain with computed control | Same, page 1: ten reference digits with no narrower local domain | SOURCED |

ASCII digits implement the electronic decimal field. Significant zeros are
preserved. Outer ASCII space, tab, line feed, carriage return, vertical tab and
form feed are trimmed as a library input convention. Bare slash grouping,
asterisk wrappers, arbitrary separator removal and mixed wrappers are outside
the qualified input forms; presentation emits the source-qualified plus form.
The original input retains the shared 128-byte resource bound. Masking covers
all twelve digits; validation evidence is checksum only.

The conditions page's `+++123/1234/12345+++` is a layout illustration, whose
body `1231234123` requires control `28`. It is retained as a checksum-negative
regression, without attributing valid arithmetic to that layout illustration.
The dated AOS1 specimen supplies the independent positive reality control.

The Faker makes ten independent digit draws and computes the control without
retries. This sampling distribution is library policy, with unchanged shared
uint32 seed semantics. A clock is ignored without inspection; explicit seeds
leave global MT untouched and null seeds consume one global MT draw. A zero
body is locally valid with control `97`. Synthetic generation guarantees only
this qualified structure and arithmetic: no issuance, unique reference,
reserved test range, nonassignment or payment-status guarantee follows.

issued-example uses Febelfin's published-specimen route. No public assignment/payment
existence oracle was used; issued-population coverage remains an **open risk**.
Local validity does not establish a real invoice, allocation, creditor, account
or successful payment. The  No account or payment network is contacted by this type.

[python-stdnum 2.2 `stdnum.be.ogm_vcs`](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.be.ogm_vcs.html)
is the comparison mapping, not the authority. Its public documentation, updated
2026-01-04, publishes the same specimen but formats it as `010/8068/17183`
without the plus wrappers and documents broader separator removal. PHP does
not promise that normalization or presentation parity. No LGPL implementation
was transcribed or linked. `stdnum-js` availability is recorded in the actual
oracle mapping; this reference makes no unsupported JavaScript parity claim.

RF Creditor Reference, Swiss QR Reference, Belgian enterprise/VAT numbers and
SEPA creditor identifiers are separate schemes. They are neither converted nor
inferred from the OGM/VCS value.

Consulted 2026-11-12: Febelfin's current
[credit-transfer conditions](https://febelfin.be/en/themes/digitalization-innovation/regulations/conditions-for-offering-credit-transfers)
and its [online-banking standards index](https://febelfin.be/nl/publicaties/2023/febelfin-standaarden-voor-online-bankieren),
which links the [AOS1 OGM-VCS specification](https://febelfin.be/media/pages/publicaties/2023/febelfin-standaarden-voor-online-bankieren/9be9548257-1738925080/febelfin-aos-ogmvcs_0.pdf).
The downloaded specification is **version 1.2, Final, 27 July 2017**, three pages.
It names the identifier in its title and states on page 1:
“In Belgium, the national standard ‘OGM-VCS’ is widely used for structured
remittance information during decades.” The quotation's inner quotes are
normalized typographically; its words are unchanged.

<a id="be-passport-provenance"></a>

## Belgian passport numbers: issuer-supported six/seven-digit representations

`be.passport` · `Stdnum\BE\Passport`

This profile covers **PARTIAL** generation/history/class scope.
`Stdnum\BE\Passport` accepts two uppercase ASCII letters followed by six or
seven decimal digits, preserving significant zeros. Detection is FORMAT_ONLY.
The Faker deliberately samples the source-supported six-digit historical subset;
accepting seven-digit bodies does not claim a complete generation allocation.
No national checksum, series interpretation or issuing-date inference is exposed.

Parsing proves no issuance, authenticity, ownership, identity, nationality,
registration, uniqueness, nonassignment, expiry or travel eligibility. P/PP
passport-type markers and an MRZ's separate check digit are not part of the
national serial number. TD3 remains unchanged.

No holder search, personal passport
population, full MRZ, document-image fixture, government number lookup or
submission was used. Independent tests construct lexical strings only.

1. **Identifier identity and both widths — SOURCED.** Belgium's Federal Public
   Service Foreign Affairs, Directorate Travel and Identity Documents,
   [2024 compensation form, English](https://diplomatie.belgium.be/sites/default/files/2024-07/2024-EN-Request-for-compensation-defective-passport.pdf),
   page 1, explicitly labels the field “Passport number (2 letters + 6 or 7 digits)”.
   PDF creation/modification metadata is 3 July 2024; the URL's 2024-07 path is
   not a claim of a separately stated publication day. The
   [French form](https://diplomatie.belgium.be/sites/default/files/2024-07/2024-FR-Demande-de-d%C3%A9dommagement-passeport-d%C3%A9fectueux.pdf)
   agrees. These forms concern the holder's defective Belgian passport, not a
   foreign visa, identity card, file reference or P/PP type code. The
   [earlier issuer form named 2020](https://diplomatie.belgium.be/sites/default/files/2022-01/2020%20FR%20-%20Demande%20de%20d%C3%A9dommagement%20-%20passeport%20d%C3%A9fectueux_1.pdf)
   specifies two letters/six digits. Its filename and upload path are recorded
   separately; neither establishes a universal historic numbering boundary.

2. **Historical ordinary generation — SOURCED.** Council PRADO
   [BEL-AO-08001](https://www.consilium.europa.eu/prado/en/BEL-AO-08001/index.html)
   is an ordinary Belgian passport first issued 1 May 2014, with not-valid-after
   date 13 October 2024. Its inner-page Numbering section states composition
   “AA NNNNNN” and “Perforated passport number”. The PRADO page was generated
   on 14 October 2024. A composition diagram establishes two letters and six
   digits; it does not establish allocated prefixes or make the diagram's
   spacing accepted input syntax.

3. **2022–2025 models and type markers — SOURCED context; exact serial-to-
   generation mapping remains unqualified.** PRADO's
   [ordinary-passport list](https://www.consilium.europa.eu/prado/en/prado-documents/bel/A/O/docs-per-type.html)
   names BEL-AO-11001 (first issued 7 February 2022),
   [11002](https://www.consilium.europa.eu/prado/en/BEL-AO-11002/index.html)
   (1 February 2023) and [11003](https://www.consilium.europa.eu/prado/en/BEL-AO-11003/index.html)
   (1 April 2025). 11002 describes the V-F to V/F change under sex; 11003
   describes P becoming PP under Type and at the start of the MRZ. Those are
   document-type markers, not serial prefixes. The current pages' readable
   text does not state a new complete serial grammar; direct image-page access
   encountered a browser check. The issuer's 2024 six/seven-digit form supports
   both representations, but it is not evidence assigning either width to every
   2022/2023/2025 model. Such comprehensive coverage is not claimed. Neither
   expiry nor a class/generation is inferred from the number or the PRADO dates.

4. **Exact alphabet and allocation — CORROBORATED representation; UNSOURCED
   allocation residual (`be-passport-alphabet-allocation`).** PRADO notation
   supports uppercase ASCII representation. A–Z and decimal 0–9 are admitted
   in their respective positions; leading and all-zero bodies are preserved.
   No reduced alphabet, assigned-series table, zero ban or P/PP serial rule was
   qualified. The union contains 7,436,000,000 lexical strings, including
   unallocated/nonissued combinations. This deliberate acceptance has a
   false-positive cost and prevents invented allocation-based rejection.

5. **Corroboration and checksum gap.** Microsoft's
   [Belgium passport DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-belgium-passport-number),
   visibly updated 19 August 2024, describes two letters/six digits without
   delimiters and no applicable checksum. It does not supersede the issuer's
   seven-digit acceptance. The reviewed issuer forms and PRADO generation
   records did not establish a national checksum or exhaustive allocation
   rules; none is enforced. No claim that all possible Belgian historical or
   special travel-document numbers fit this API is made.

6. **Pinned comparison.** stdnum-js 1.16.0, archive commit
   c9b0b954ba054297733b887f875b4fefd9f8b38b, be/passport implements two letters
   plus six digits after broad Unicode/case/separator cleanup. PHP deliberately
   accepts the issuer-supported seven-digit family, requires exact ASCII and
   preserves established sensitive-output restrictions. The actual pinned
   mapping is PARTIAL; source identity coverage does not mean semantic parity.

8. **Missing issuer examples and historical limits.** No personal existence oracle or
   issued-personal population was used. False-negative risk remains open;
   authoritative forms and PRADO diagrams do not prove population completeness.
   All archival, temporary, diplomatic, service, emergency or other travel-
   document classes and exact width-change/allocation boundaries remain
   unqualified.

9. **Faker qualification — LEXICAL_ONLY historical subset.** Two A–Z draws
   and six decimal draws from the existing portable RNG sample the documented
   historical representation. Seven-digit bodies parse but are not generated.
   Explicit seeds preserve global MT; null seed follows the existing one-draw
   contract. Optional now is ignored, including hostile/extreme clocks. No
   allocation, fictional holder, reservation, nonassignment, authenticity,
   ownership, uniqueness or document-status guarantee follows. Output may
   coincide with an issued number; finite seeds make no universal reachability
   claim over the lexical domain.

<a id="be-postcode-provenance"></a>

## Belgian postcode

`be.postcode` · `Stdnum\BE\Postcode`

`be.postcode` represents bpost’s postcode / code postal. The UPU Belgium sheet labels the field “Postcode” and defines it as “4 digits to the left of the locality name”. The worksheet prints 2610 for Wilrijk. **SOURCED** for four contiguous decimal positions. bpost’s special-postcode table explicitly includes 0612, 1005 and 1049. The old 1000–9992 range summarized in the European Commission guide misses the documented special code. Leading zero is significant. [UPU, Belgium](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/belEn.pdf) · [bpost special postcode list](https://www.bpost.be/site/nl/docs/zipcodes/zipcode_spec_nl_03.pdf) · [EC national sheets, Belgium](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3)

**Generation and limits.** The four digits form the whole field. Municipality, institutional recipient and country prefix are separate address elements. The historical bpost entry justifies preserving 0612 without making a present-day delivery claim. The lexical Faker pads a single four-digit draw. The accepted domain includes unused values and supplies no locality, delivery-office or assignment check.

<a id="be-bis-partial-date-and-counter-parity"></a>

## BIS partial birth dates and counter parity

The Royal Decree of 8 February 1991 identifies the BIS number as the *numéro d'identification des personnes physiques qui ne sont pas inscrites au Registre national*. Article 5 says that if day or month is unknown, the fourth, fifth and sixth date positions are zero. Consequently a known month with day 00 gives `InvalidDate`. Unknown month does not always imply a zero day field: after exhaustion of the sequence, the decree increments the sixth digit. The unknown-year form also allows `00 40 01` or `00 20 01`. The current BCSS data manual corroborates the partial-date interpretation. There is no public person-existence check. [BIS sources and register scope](#be-bis-provenance)

Article 3 specifies an odd male or even female counter “si le sexe de la personne est connu au moment de l'attribution du numéro”. For sex unknown, the decree refers to registration order, without a parity condition. BCSS's undated operational summary describes an odd counter for sex unknown as well. This does not establish an all-period restriction for the +20 band. Even and odd counters are accepted. Restricting that band to odd values would reject approximately half its checksum-valid candidates. The library may therefore accept shapes that current creation practice would not issue.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/belgium-tin.pdf
[source-2]: https://ec.europa.eu/taxation_customs/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en
[source-3]: https://finance.belgium.be/en/enterprises/vat/declaration/registration-change-cancellation-activity
[source-4]: https://www.ibz.rrn.fgov.be/sites/default/files/documents/nl/rijksregister/onderrichtingen/IT-lijst/IT_195_Identiteitsbewijs_20260928.pdf
