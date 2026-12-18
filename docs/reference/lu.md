# Luxembourg

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Legal-entity matricule check series](#lu-legal-matricule-check-series)
- [LU legal-person matricule (11-digit company NIF)](#lu-legal-matricule-provenance)
- [Matricule](#lu-matricule-provenance)
- [Luxembourg VAT (TVA)](#lu-vat-provenance)
- [Luxembourg passport: qualified historical ordinary-number subsets](#lu-passport-provenance)
- [Luxembourg postcode](#lu-code-postal-provenance)

<a id="lu-legal-matricule-check-series"></a>

## Legal-entity matricule check series

A Luxembourg legal-person matricule consists of the year of constitution (0000 if unknown), legal-form code 20–99, sequence 0001–9999 and one check digit. Multiply the first ten digits by 5, 4, 3, 2, 7, 6, 5, 4, 3 and 2. Let `r` be the sum modulo 11. Two published series use this remainder.

| Remainder | Ordinary series | Second series, SARL only |
| --- | --- | --- |
| 0 | 0 | 1 |
| 1 | Unassigned | 0 |
| 2 | 9 | Unassigned |
| 3–10 | 11 − r | 12 − r |

Article 1 of the Grand-Ducal Regulation of 21 December 1987, replaced by the regulation of 16 March 1994, specifies the ordinary calculation. The Ministerial Order of 30 March 2022 explicitly names “les critères des numéros d'identification à attribuer aux sociétés à responsabilité limitée”. It authorizes the second control after exhaustion of the sequence for a SARL, CTIE legal-form code 24. The 1987 regulation also permits alternative criteria approved by the minister. The legal-form restriction and published equations are **SOURCED**. [Legal-person matricule sources](#lu-legal-matricule-provenance)

The government's Peppol e-invoicing roster dated 21 July 2026 contained 414 legal-person matricules. Of these, 412 matched the ordinary series and two registered associations matched neither published series. Their form was 61 and their sequences 0088 and 6044. The other 130 form-61 entries used the ordinary rule. This evidence establishes that a mismatching control can belong to a real registration. It cannot identify every exception.

The parser accepts a structurally valid number with an unmatched control as `LegalMatriculeSeries::Unverified`. This **UNSOURCED** acceptance boundary (`lu-legalmatricule-unverified-series`) also admits incorrect controls. Only a value with a matching published control receives checksum corroboration in detection. The independent rejections still apply to legal forms below 20 and to sequence 0000.

<a id="lu-legal-matricule-provenance"></a>

## LU legal-person matricule (11-digit company NIF)

`lu.legal_matricule` · `Stdnum\LU\LegalMatricule`

**Encoded fields.** `encodedYear(): ?int` reads the constitution year
or the first entry on the applicable Luxembourg roster for foreign entities.
It returns null for 0000. `legalFormCode(): string` preserves the two
digits (“la forme juridique codifiée exprimée par 2 chiffres”, art. 1(2)(b)
below). These positions remain readable with an unverified control series.
A code alone cannot establish the entity's present legal form.

**Ordinary-series SARL Faker subset.**

`fake(?int $year = null, ?int $seed = null, ?DateTimeImmutable $now = null)`
constructs only ordinary-series matricules with legal form 24, SARL. This is a
documented generation subset, while parsing retains all its existing forms
and ordinary/second/unverified series. There is no legal-form, series or
birth-date selector and no reserved catalogue mode.

Formation was freshly retrieved from [RGD 21 December 1987, Art 1(2), consolidated
7 December 2013](https://data.legilux.public.lu/eli/etat/leg/rgd/1987/12/21/n1/consolide/20131207/fr/html),
whose identifier sentence includes “Le numéro d'identité est représenté par un
nombre à 11 chiffres”, and whose point 2 explicitly concerns legal persons.
Its in-force wording, replaced by RGD 16 March 1994, specifies four-digit
constitution year (0000 when unknown), two-digit legal form, sequence 0001..9999
and the ordinary weighted-mod11 control. **SOURCED**. The Legilux consolidation
is documentary; the underlying acts supply the law. The [CTIE code catalogue,
19 January 2023](https://data.public.lu/fr/datasets/codes-des-formes-juridiques-tels-quutilises-dans-les-matricules-de-personnes-morales/)
expressly links its codes to legal-person matricules and gives code 24 as
“Société à responsabilité limitée”. **SOURCED** for the fixed legal form.
The [30 March 2022 order](https://data.legilux.public.lu/eli/etat/adm/amin/2022/03/30/b1366/jo/fr/html)
was separately re-read: it supplies a second series when the ordinary sequence
is exhausted. This method does not simulate exhaustion or generate that series.

The option is the constitution year, or the corresponding foreign-entity
public-administration/social-security roster year described by Art 1(2)(a);
it is never a birth year. Explicit integers 0000..9999 are supported,0000
meaning unknown. Without it, the default is the normalized reference civil
year in 0001..9999. A default clock outside that range or an explicit year
outside 0000..9999 throws `InvalidArgumentException` before RNG creation.
When year is explicit, `now` is accepted and ignored, including extreme clocks.
An explicit future year is structurally representable and accepted: there is
no personal-birth future birth date policy inference and no promise of present incorporation.

Control arithmetic is `r = sum(digit × weight) mod11` over the first ten
digits with weights 5,4,3,2,7,6,5,4,3,2. Remainder 0 gives 0; remainder 1 is
unavailable; otherwise control is 11−r. After drawing the first three serial
digits, generation enumerates the ten possible final serial digits, discards
0000 and unavailable remainder 1, then chooses one. Since the final weight 2
is invertible modulo 11, at least eight candidates remain for every request.
Every result classifies as `LegalMatriculeSeries::Ordinary`; mere parser
acceptance would be insufficient because the parser also accepts unverified
controls.

A 2,000-seed sweep checks the published equation against independent synthetic vectors,
ordinary-series classification and round trips; year endpoints, unknown year,
unavailable remainder and strict/refusal behavior have separate tests.
Generation establishes no entity, allocation, registration or issuance; it may
collide with an issued matricule. Existing alternative-criteria limitations
remain unchanged and no new validator rejection is introduced.

### Validation rules

- Whitespace and hyphens are stripped before any check. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: exactly 11 digits (4 + 2 + 4 + 1), else InvalidLength. **Sourced**.
- Legal-form code: positions 5-6 must be 20-99, else InvalidComponent (01-12 or 00 there is the historical 11-digit natural-person form, which shares the checksum kernel). **Sourced**.
- Sequence: positions 7-10 must not be 0000 (the published range is 0001-9999), else InvalidComponent. **Sourced**.
- NOT enforced: positions 1-4 (year of constitution) are not checked beyond being digits -- 0000 (year unknown) is valid, and there is no date or future birth date policy rule. **Sourced**.
- Ordinary check series: with r = (sum of d_i*w_i over the first ten digits, w = 5,4,3,2,7,6,5,4,3,2) mod 11, the check digit is 0 when r = 0 and 11 - r when r >= 2 (r = 1 is never assigned); a match sets series = Ordinary. **Sourced**.
- Second check series, legal form 24 (SARL) only: the check digit is 1 when r = 0, 0 when r = 1 and 12 - r when r >= 3 (r = 2 is never assigned); a match sets series = Second. **Sourced**.
- NOT enforced: a check digit that matches neither published series is accepted, with series = Unverified and no checksum corroboration (`lu-legalmatricule-unverified-series`). **Unsourced**.

**Rule sources**

- Règlement grand-ducal du 21 décembre 1987, Art. 1er, as replaced by the RGD du 16 mars 1994 (Mémorial, legilux.public.lu), as quoted in lu.legal_matricule / Legal-entity matricule check series — RGD 21.12.1987 as replaced 16.03.1994; fetched 2026-07-14. «Le numéro d'identité est représenté par un nombre à **11 chiffres** …»
- Règlement grand-ducal du 21 décembre 1987, Art. 1er, as replaced by the RGD du 16 mars 1994 (Mémorial, legilux.public.lu), as quoted in lu.legal_matricule / Legal-entity matricule check series, Art. 1(2)(b) — RGD 21.12.1987 as replaced 16.03.1994; fetched 2026-07-14. «The 11-digit legal-person matricule is `AAAA FF NNNN C` — year of constitution (`0000` if unknown), legal-form code `20..99`, sequence `0001..9999`, check digit.»
- Règlement grand-ducal du 21 décembre 1987, Art. 1er, as replaced by the RGD du 16 mars 1994 (Mémorial, legilux.public.lu), as quoted in lu.legal_matricule / Legal-entity matricule check series, Art. 1(2)(c) — RGD 21.12.1987 as replaced 16.03.1994; fetched 2026-07-14.
- Règlement grand-ducal du 21 décembre 1987, Art. 1er, as replaced by the RGD du 16 mars 1994 (Mémorial, legilux.public.lu), as quoted in lu.legal_matricule / Legal-entity matricule check series, Art. 1(2)(a) — RGD 21.12.1987 as replaced 16.03.1994; fetched 2026-07-14.
- Règlement grand-ducal du 21 décembre 1987, Art. 1er, as replaced by the RGD du 16 mars 1994 (Mémorial, legilux.public.lu), as quoted in lu.legal_matricule / Legal-entity matricule check series, point 2 — RGD 21.12.1987 as replaced 16.03.1994; fetched 2026-07-14. «The 11-digit legal-person matricule is `AAAA FF NNNN C` — year of constitution (`0000` if unknown), legal-form code `20..99`, sequence `0001..9999`, check digit. All series use the weights `5,4,3,2,7,6,5,4,3,2` over the first ten digits; `r = Σ dᵢ·wᵢ mod 11`.»
- Arrêté ministériel du 30 mars 2022 fixing the criteria of the numéros d'identification of sociétés à responsabilité limitée, and the CTIE legal-form list (code 24 = SARL), as cited in Legal-entity matricule check series — 30 March 2022. «Arrêté ministériel du 30 mars 2022 fixant les critères des numéros d’identification à attribuer aux sociétés à responsabilité limitée.»
- RGD du 21 décembre 1987, Art. 1(3) (alternative criteria approved by the Minister, not published) and the Luxembourg government's e-invoicing roster.

### Limits of the evidence

- **UNSOURCED.** The acceptance of a matricule whose check digit matches no published series (`lu-legalmatricule-unverified-series`). Both published series are implemented (RGD 21.12.1987 as replaced 16.03.1994; AM 30.03.2022 for legal form 24). Art. 1(3) allows the CTIE to allocate on alternative criteria approved by the Minister — approval, not publication — and an exhaustive Legilux SPARQL sweep of every act based on or modifying the 1987 RGD found no further published series. Reality: 2 of the 414 matricules on the governmen … **Open question.** CTIE publication of the Art. 1(3) alternative criteria, or a rule that decides membership offline.

### Issuance and scope

**Identifier `LU.MATRICULE-PM` — Numéro d'identification nationale des personnes morales / «matricule».**

- **Issuing authority:** Registre national; per S3 the fallback allocator is the Centre Informatique de l'État
- **English name:** National identification number of legal persons
- **Structure as published:** CONFLICTED — see the AMBIGUOUS note in residuals. ACD (S2): 11 positions, AAAA FF XX XXX. OECD (S1): 11 digits, last digit a check digit over the first 10 with weights 5,4,3,2,7,6,5,4,3,2. CCSS (S3): the text says '13 positions' but its own component list enumerates 4 + 2 + 4 + 1 = 11 and its weight list gives only nine weights (5,4,3,2,7,6,5,4,3).

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S3`).
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S2`). «Le numéro d'identification nationale luxembourgois des personnes morales (PM) est également connu sous le nom de «matricule» ou «numéro d'identification personnelle» à 11 positions. En ce qui concerne les impôts directs, …».
- **Vat** — distinct identifier, not declared (`S4`).
- **Company** — issued for this purpose, `Kind::Company` declared (`S2`). «Le numéro d'identification nationale luxembourgois des personnes morales (PM) est également connu sous le nom de «matricule» ou «numéro d'identification personnelle» à 11 positions. …».

### Sources

- [Luxembourg — Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/luxembourg-tin.pdf). OECD (jurisdiction-supplied by Luxembourg). Current, accessed 2026-07-23. `S1`. «Non-natural persons: The national identifier is used as a TIN-like number. The national identifier is regulated by the law of 30th March 1979 concerning the introduction of a national identifier. …»

- [Numéro de dossier - Matricule - NIF ou TIN][source-1]. Administration des contributions directes (ACD), Luxembourg. Current, accessed 2026-07-23. `S2`. «Le numéro d'identification nationale luxembourgois des personnes morales (PM) est également connu sous le nom de «matricule» ou «numéro d'identification personnelle» à 11 positions.»

- [Structure du numéro d'identité (« matricule »), 'Personnes morales - structure 1'][source-2]. Centre commun de la sécurité sociale (CCSS), Luxembourg. Current, accessed 2026-07-23. `S3`. Exact quotation unverified.

- [Inscription à la TVA][source-3]. Guichet.lu (Luxembourg government portal), on behalf of the AED. Current, accessed 2026-07-23. `S4`. Exact quotation unverified.

### Related identifiers

- **`LU.NUMERO-DOSSIER` — Numéro de dossier** (Administration des contributions directes (ACD)). The authority issues it for: person, tax. Sources: [Administration des contributions directes (ACD), Luxembourg][source-1], [Guichet.lu / AED][source-3].

- **legal matricule allocated under exceptional criteria (RGD Art. 1(3))** (`lu-exceptional-matricule`, Legal-entity matricule check series): declared, not recognised offline (no published shape to match). Art. 1(3) of the Grand-Ducal Regulation of 21 December 1987 (as replaced 16 March 1994) provides that where allocation under the ordinary rules proves impossible, the Centre Informatique de l'Etat allocates *"un numéro d'après des critères alternatifs qu'il détermine et qui sont à approuver par le Ministre"*. Ministerial approval is required; **pub …

**Open questions**

- LU legal-person matricule: values that match no published check series are accepted (known limitation)

<a id="lu-matricule-provenance"></a>

## Matricule

`lu.matricule` · `Stdnum\LU\Matricule`

**Encoded fields.** `encodedYear(): int` can represent the birth year
or the year of entry under art. 1 of the 2013 regulation below.
`birthMonth(): ?int` and `birthDay(): ?int` each return null for 00.
Even when all three fields are present, combining them can yield an
impossible date, such as 29 February in a common year. No full birth
date or age follows from this number alone. [Article 1(d)–(f)](https://data.legilux.public.lu/eli/etat/leg/rgd/2013/11/28/n1/jo/fr/xml) defines the three-digit “plage séquentielle” and two controls. `sequenceNumber(): string` preserves positions 9–11 and `checkDigits(): string` returns the Luhn and Verhoeff digits in that order.

### Validation rules

- Whitespace and hyphens are stripped before any check. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: exactly 13 digits, else InvalidLength unless the value is a declared historical 11-digit matricule (next row). **Sourced**.
- An 11-digit value with a month 00–12, a day 00–31 and a mod-11 check digit (weights 5,4,3,2,7,6,5,4,3,2) in either series of RGD 16 mars 1994 Art. 1er — 11 − r, or 12 − r with 0 → 1 and 1 → 0 — is rejected UnsupportedIdentifierClass instead of InvalidLength (declared class lu-historical-matricule). **Library policy**.
- First check digit: position 12 must equal the Luhn (mod-10) check digit computed over the first 11 digits, else InvalidChecksum. **Sourced**.
- Second check digit: position 13 must equal the Verhoeff (dihedral D5) check digit computed over the same first 11 digits (independent of C1), else InvalidChecksum. **Sourced**.
- Date: positions 1-8 (YYYYMMDD, full four-digit year, no century rule); an unknown month or day is written 00 and accepted; a known month and day must be a day that month has in some year (29 February with any year; 30 February and 31 April are not); a month above 12, a day above 31 or year 0000 is InvalidDate (checked after both check digits). **Sourced**.
- future birth date policy on the year alone: a year after the reference date's year (now, injectable; default the current UTC date; the reference's own calendar year, not the instant) -> InvalidDate; any other year passes, a date later in the current year included. **Library policy**.
- NOT enforced: the serial (positions 9-11) is not range-checked, and no region or sex semantics are asserted for it. **No separate grade**.

**Rule sources**

- [CCSS, Structure du numéro d'identité (« matricule »)][source-2] — Centre commun de la sécurité sociale (CCSS), Luxembourg, retrieved 2026-07-23 (status: current). «Le numéro d'identification des personnes physiques est sur 13 positions et se compose de 11 numériques identifiants et de 2 numériques de contrôle: AAAAMMJJXXXC1C2»
- Validation and typed failures; shape per RGD 16 mars 1994, Art. 1er 1), the text that applied to natural persons until 2013-12-06 (RGD 28 novembre 2013, Art. 8). «Le numéro d'identité est représenté par un nombre à 11 chiffres qui comprend dans l'ordre les composantes suivantes:»
- [CCSS, Structure du numéro d'identité (« matricule »); OECD Luxembourg TIN sheet][source-2] — Centre commun de la sécurité sociale (CCSS), Luxembourg, retrieved 2026-07-23 (status: current).
- [Règlement grand-ducal du 28 novembre 2013, Art. 1er](https://legilux.public.lu/eli/etat/leg/rgd/2013/11/28/n1/jo) — Grand-Duché de Luxembourg, Legilux, retrieved 2026-11-03 (status: in force; Journal officiel text, never amended). «lorsque l'année de naissance est inconnue, la composante a) indique l'année de saisie, lorsque le mois de naissance est inconnu, la composante b) indique deux zéros et lorsque le jour de naissance est inconnu, la composante c) indique deux zéros.»
- [Règlement grand-ducal du 28 novembre 2013, Art. 1er](https://legilux.public.lu/eli/etat/leg/rgd/2013/11/28/n1/jo) — Grand-Duché de Luxembourg, Legilux, retrieved 2026-11-03 (status: in force). «Pour l'attribution du numéro d'identification et lorsque l'année de naissance est inconnue, la composante a) indique l'année de saisie»

### Issuance and scope

**Identifier `LU.MATRICULE-PP` — Numéro d'identification nationale des personnes physiques / «matricule» / «numéro d'identification personnelle».**

- **Issuing authority:** Registre national des personnes physiques (RNPP) / Centre des technologies de l'information de l'État; recorded by the Centre commun de la sécurité sociale (CCSS)
- **English name:** National identification number of natural persons
- **Structure as published:** 13 digits AAAAMMJJXXXC1C2 (the number Art. 1er of the Règlement grand-ducal du 28 novembre 2013 defines): 11 identifying digits + 2 check digits. C1 is a Luhn-10 check digit over AAAAMMJJXXX; C2 is a Verhoeff check digit over AAAAMMJJXXX. Length moved from 11 to 13 digits with effect from 1 July 2014.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`S3`). «Le numéro d'identification des personnes physiques est sur 13 positions et se compose de 11 numériques identifiants et de 2 numériques de contrôle: AAAAMMJJXXXC1C2».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`S2`). «Au Luxembourg, le numéro d'identification nationale des personnes physiques (PP) est également connu sous le nom de «matricule» ou «numéro d'identification personnelle». En ce qui concerne les impôts directs, …».
- **Vat** — distinct identifier, not declared (`S4`).
- **Company** — distinct identifier, not declared (`S2`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`S2`). «Les affiliés au Centre commun de la sécurité sociale (CCSS) le retrouvent sur leur carte d'identification de la sécurité sociale luxembourgeoise.».

### Sources

- [Luxembourg — Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/luxembourg-tin.pdf). OECD (jurisdiction-supplied by Luxembourg). Current, accessed 2026-07-23. `S1`. Exact quotation unverified.

- [Numéro de dossier - Matricule - NIF ou TIN][source-1]. Administration des contributions directes (ACD), Luxembourg. Current, accessed 2026-07-23. `S2`. «Au Luxembourg, le numéro d'identification nationale des personnes physiques (PP) est également connu sous le nom de «matricule» ou «numéro d'identification personnelle». En ce qui concerne les impôts directs, …»

- [Structure du numéro d'identité (« matricule »)][source-2]. Centre commun de la sécurité sociale (CCSS), Luxembourg. Current, accessed 2026-07-23. `S3`. Exact quotation unverified.

- [Inscription à la TVA][source-3]. Guichet.lu (Luxembourg government portal), on behalf of the AED. Current, accessed 2026-07-23. `S4`. Exact quotation unverified.

- **historical 11-digit natural-person matricule (before 1 July 2014)** (`lu-historical-matricule`, lu.matricule): recognised offline and reported as `unsupported_identifier_class`. Eleven digits `AAAA MM JJ NN C`, month 00–12, day 00–31, check digit in either series of RGD 16 mars 1994 Art. 1er, which applied to natural persons until 2013-12-06 (RGD 28 novembre 2013, Art. 8). Collides with the ACD's 11-digit numéro de dossier, which no published check separates; not reality-tested (personal identifier). See §"Declared class: the historical 11-digit matricule".

- **personal tax dossier number** (`lu-numero-dossier`, related type `Stdnum\LU\Matricule`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Numéro de dossier - Matricule - NIF ou TIN][source-1] — Administration des contributions directes, last updated 22/08/2022. The eleven-digit file number the Administration des contributions directes gives every taxable natural person — distinct from the thirteen-digit matricule `LU\Matricule` models. ACD, *Numéro de dossier - Matricule - NIF ou TIN* (impotsdirects.public.lu, last updated 22/08/2022): «Afin d'optimiser la gestion des dossiers fiscaux et le traitement des paiements, l'Administration des contributions directes (ACD) attribue des numéros de dossier pour toutes les personnes physiques imposables au Luxembourg.» «Les personnes physiques imposables individuellement sont immatriculées avec un numéro de dossier individuel à 11 chiffres de la forme xxxx 01xx xxx.» and «Les personnes imposables collectivement (conjoints ou partenaires) se voient également attribuer un numéro de dossier commun à 11 chiffres de la forme xxxx 00xx xxx» `LU\Matricule` refuses it as `InvalidLength`. No `matches` predicate: the 00/01 pair in positions 5–6 is the only published feature and there is no check digit, so about 2 in 100 random eleven-digit values would be claimed; a dossier number whose positions 7–8 read 00–31 already satisfies the `lu-historical-matricule` matcher 2 times in 11 and is labelled that class (its residual (a)).

**Open questions**

- LU: any eleven-digit value with a date-shaped middle is labelled a historical matricule (known limitation)

**Complete-date synthetic generation.**

`Matricule::fake(?DateTimeImmutable $birthDate = null, ?int $seed = null,
?DateTimeImmutable $now = null): static` selects the complete Gregorian date
subset only. The optional date is preserved by civil day, discarding its time
and zone. With no explicit date, one bounded draw selects a day in
`0001-01-01..min(now, 9999-12-31)`, followed by a three-digit serial drawn from
`000..999`. Both controls are computed independently on the same eleven-digit
base. No partial-date, historical eleven-digit, year-of-entry or legal-person
mode is offered. A date outside that domain, a future birth date or a reference
day before year 0001 is refused with `InvalidArgumentException` before the PRNG
is created. The common PHP date-range restriction in Deterministic generation and time also applies.

Formation evidence was retrieved again on 2026-11-06: [RGD 28 November 2013,
Art. 1/3](https://data.legilux.public.lu/eli/etat/leg/rgd/2013/11/28/n1/jo/fr/xml)
(the official XML gives effect 2013-12-07) defines the thirteen digits, the
three-digit sequence, both named controls and Gregorian dates. The issuer's
[CCSS structure sheet][source-2]
names the exact subject: «Le numéro d’identification des personnes physiques
est sur 13 positions». Its personal structure 2 defines `AAAAMMJJXXXC1C2`, with
both controls over `AAAAMMJJXXX`, and supplies both algorithms. These formation
rules are SOURCED. The lower/upper bounds are the positive four-digit Gregorian
years that this complete-date representation can carry; they are generation
bounds, not an allocation history or an additional validator rejection.

A complete generated prefix describes the chosen synthetic birth-date fields.
It cannot prove that an actual holder has that birth date: the law also permits
a year of entry when the birth year is unknown, with no distinguishing marker.
No entry, registration or issuance date is inferred. Every generated value earns
both checksum and complete-date corroboration at the supplied reference day;
the existing parser's broader unknown-date/year-of-entry acceptance is unchanged.
There is no personal existence oracle, no allocation check, no reserved
range or non-allocation promise. Generated numbers may coincide with issued
identifiers. This remains an open risk rather than a claim about real holders.

The Faker tests contain source-constructed literal controls, an independent
Luhn digit sum and a Verhoeff verifier built from dihedral multiplication and
iteration of the position permutation rather than the production tables.
They cover 2,000 seeds, independent control mutations, exact dates, leap and
four-digit-year boundaries, `000`/`999` serials, strict arguments and pre-draw
refusals. Coupled changes to the production Luhn or Verhoeff calculation are
rejected by these expectations even when the equally changed parser accepts
every generated value.

<a id="lu-vat-provenance"></a>

## Luxembourg VAT (TVA)

`lu.vat` · `Stdnum\LU\Vat`

8 national digits:6-digit body and literal 2-digit modulo 89 control including 00.

**Generation.** Six decimal body digits + zero-padded body modulo 89, including 00.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'LU' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'LU' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation the value must be non-empty and all digits, else InvalidFormat. **Sourced**.
- Length: exactly 8 digits, else InvalidLength. **Sourced**.
- NOT enforced: no leading-digit rule -- any first digit is accepted. **Sourced**.
- Checksum: first six digits as a decimal integer modulo 89 equals the last two zero-padded digits. **Corroborated (Authority and scope: official cross-country publication, no AED algorithm text obtained)**.

**Rule sources**

- [Guichet.lu, Inscription à la TVA][source-3] — Guichet.lu (Luxembourg government portal) / AED, retrieved 2026-07-23 (status: current). «Le numéro d'identification à la TVA se compose des lettres «LU» suivies d'un groupe identique et unique de 8 chiffres.»
- [Guichet.lu, Inscription à la TVA; Luxembourg state eCDF structure sheet (ecdf.b2g.etat.lu) and the EUIPO EU-VAT table][source-3] — Guichet.lu (Luxembourg government portal) / AED, retrieved 2026-07-23 (status: current).
- [Luxembourg state eCDF structure sheet (ecdf.b2g.etat.lu) and the EUIPO EU-VAT table; Guichet.lu, Inscription à la TVA][source-3] — Guichet.lu (Luxembourg government portal) / AED, retrieved 2026-07-23 (status: current).
- Luxembourg state eCDF structure sheet (ecdf.b2g.etat.lu), as read in lu.vat.
- [BMF UID construction rules, November 2020, p. 13](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf), independently read 2026-11-05; shared oracle lineage as above. «LU – Luxemburgische UID»; the VAT-format table gives eight digits and the modulo-89 rule

### Limits of the evidence

- **CORROBORATED.** mod-89 checksum (`lu-vat-checksum`). eCDF, LOI TVA, the VAT-attribution regulation and AED matricule FAQ did not supply the arithmetic. BMF November 2020 p. 13 does explicitly publish the VAT rule: an official cross-country source, not the issuing body's text under Authority and scope. This is unrelated to either matricule's checksum. **Open question.** An AED publication of the VAT checksum.

### Issuance and scope

**Identifier `LU.VAT` — Numéro d'identification à la TVA.**

- **Issuing authority:** Administration de l'enregistrement, des domaines et de la TVA (AED)
- **English name:** VAT identification number
- **Structure as published:** 'LU' followed by a unique group of 8 digits

**Uses in the registry**

- **Person** — distinct identifier, not declared (`S3`).
- **Tax** — distinct identifier, not declared (`S2`).
- **Vat** — issued for this purpose, `Kind::Vat` declared (`S4`). «Le numéro d'identification à la TVA … «LU» suivi d'un groupe identique et unique de 8 chiffres, attribué par l'Administration de l'enregistrement, des domaines et de la TVA (AED).».
- **Company** — distinct identifier, not declared (`S2`).

### Sources

- [Numéro de dossier - Matricule - NIF ou TIN][source-1]. ACD (Luxembourg). Current, accessed 2026-07-23. `S2`. «ce «matricule» peut également servir aux personnes physiques de numéro d'identification fiscale (NIF ou TIN, tax identification number)»

- [Structure du numéro d'identité (« matricule »)][source-2]. CCSS (Luxembourg). Current, accessed 2026-07-23. `S3`. «Le numéro d'identification des personnes physiques est sur 13 positions …»

- [Inscription à la TVA][source-3]. Guichet.lu (Luxembourg government portal) / AED. Current, accessed 2026-07-23. `S4`. Exact quotation unverified.

<a id="lu-passport-provenance"></a>

## Luxembourg passport: qualified historical ordinary-number subsets

`lu.passport` · `Stdnum\LU\Passport`

Current and complete historical coverage remain partial. The contract is
`FORMAT_ONLY`; the independently qualified Faker is `LEXICAL_ONLY`.

`Stdnum\LU\Passport` accepts exactly one uppercase ASCII letter followed by
five ASCII decimal digits, or exactly seven ASCII decimal digits. The first
family is tied to PRADO ordinary model LUX-AO-02002 and the second to ordinary
model LUX-AO-02003. Leading and all-zero serials remain significant. No trim,
separator removal, case conversion or OCR repair occurs. Unsupported widths or
alphabets are outside this contract, not evidence of invalid issuance.

The type has Document and Person facets, no corroboration beyond format and no
national checksum. ICAO MRZ controls belong exclusively to the separate TD3
parser. Parsing does not reveal document class, date, expiry or status.

- **One letter and five digits.** SOURCED. [PRADO LUX-AO-02002](https://www.consilium.europa.eu/prado/en/LUX-AO-02002/index.html): title “PASSEPORT”, ordinary document, first issued 12 March 2001; numbering composition `ANNNNN`. The [French description](https://www.consilium.europa.eu/prado/fr/LUX-AO-02002/index.html) states “Numéro de série à cinq chiffres et lettre antéposée” and repeats the same structure for laser perforation.

- **Seven decimal digits.** SOURCED. [PRADO LUX-AO-02003](https://www.consilium.europa.eu/prado/en/LUX-AO-02003/index.html): ordinary “PASSEPORT”, first issued 28 August 2006, numbering composition `NNNNNNN`, described as serial-number printing from page 1 through the back cover.

- **Uppercase ASCII letter representation.** CORROBORATED. The printed PRADO `A` notation and the alphabetic description corroborate a strict uppercase Latin input representation; a complete allocation table and exhaustive case/alphabet statement were not established. All A–Z are admitted as a lexical envelope, without claiming each is allocated. Lowercase, accented and lookalike characters are outside the qualified representation.

- **Significant zeroes and no invented allocation exclusions.** SOURCED composition; UNSOURCED allocation. The compositions prescribe fixed positions. Neither inspected description qualifies a nonzero-first requirement or letter-series exclusion. Zero bodies and every decimal ending are accepted structurally; this increases possible false positives compared with an unqualified issuing allocation table.

- **Comprehensive current ordinary numbering.** UNSOURCED grammar; SOURCED generation boundary. [PRADO LUX-AO-04001](https://www.consilium.europa.eu/prado/en/LUX-AO-04001/index.html) and [Guichet's current passport service](https://guichet.public.lu/fr/citoyens/citoyennete/papiers-identite/titre-voyage/passeport-biometrique-resident.html) establish a new ordinary generation from 11 May 2026. They do not establish its complete number grammar in the inspected material. The historical contract can reject legitimate later numbers.

PRADO marks the two qualified historical models no longer valid; 02002 is
explicitly no longer valid after 25 July 2014. Those status facts do not change
the lexical numbers issued under those models. This validator accepts their
qualified representation without making an expiry or travel-validity claim.
The PRADO entries identify their information as selected by Luxembourg document
experts. Indexed official text was readable; direct local PRADO acquisitions
returned HTTP 403, so no readable original historical specimen image or complete
issued-population sample is claimed.

**The supplied eight-character illustration has a different document identity.**

The government's [Lux Héberge reader guide, version 2.0 of 1 September 2025](https://guichet.public.lu/dam-assets/catalogue-pdf/fiches-hebergement/lecteur-document-idendite/documentation-lecteur-document-de.pdf),
printed page 9, was downloaded, rendered and read. Its `JAH3X9Y7` illustration is
headed **“TITRE DE VOYAGE / TRAVEL DOCUMENT”**, has document type `PT`, specimen
identity, nationality “Sans” and fictional birthplace Utopia. Although the
surrounding reader instructions call this a passport example, its visible
document identity does not establish ordinary citizen-passport numbering.
That one travel-document illustration therefore supplies neither a universal
eight-character alphabet nor a current ordinary-passport grammar.

[Microsoft's Luxembourg passport detector](https://learn.microsoft.com/en-us/purview/sit-defn-luxemburg-passport-number)
describes a case-insensitive seven/eight-character alphanumeric DLP envelope.
It is nonnormative and does not override the primary historical descriptions.
The seven-character family qualified here is **decimal only**; arbitrary
seven-character alphanumerics and every eight-character family remain
unqualified and are rejected by this bounded contract. The [OCS analysis](https://interoperable-europe.ec.europa.eu/sites/default/files/document/2014-07/OCS%20Analysis%20-%20Document%20ID%20v1.5.0-joinup-v2.pdf)
section 2.18 identifies Luxembourg as non-document and contributes no passport
grammar. Related travel, service, diplomatic and emergency documents are not
inferred from an ordinary serial's shape.

**Faker and independent vectors.**

The Faker emits seven ASCII decimal digits using seven portable local PRNG
draws, independently justified by the explicit historical 2006 composition.
It intentionally generates only that lexical subset. It does not generate the
unqualified modern eight-character example or infer series allocation, issuance,
reservation, uniqueness, nonassignment or a fictional holder. Seed/global-MT,
null-seed and ignored-clock behavior follows the existing passport contract.

**Sensitive boundaries and residual risks.**

String conversion and JSON return canonical text. Select the masked format for display. All seven integrations reuse
the existing Registry-driven infrastructure; no framework or TD3 rule is added.

No public existence oracle or real-holder population was used. The missing
reality test, exact historical alphabet allocation and complete later/current
families remain open personal-identifier risks. The historical lexical union may
accept unallocated values and reject valid later ones; no false-negative-free,
authenticity, assignment, document-status, identity or eligibility claim is made.

<a id="lu-code-postal-provenance"></a>

## Luxembourg postcode

`lu.code_postal` · `Stdnum\LU\CodePostal`

`lu.code_postal` validates the Code postal postal-routing field. The UPU’s “Postcode” entry specifies four digits and shows the address prefix L. POST illustrates L-1234, L-9874 and L-2998 for street, P.O. box and bulk-user addresses. The operator’s open street-segment file stores the bare field under “CODE_POSTAL”, including 3311 for Abweiler. That dated file distinguishes the numeric data field from the operator’s printed form. [UPU Luxembourg](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/luxEn.pdf) · [POST Luxembourg addressing guide](https://www.post.lu/en/particuliers/colis-courrier/bien-rediger-une-adresse) · [POST Luxembourg, street segments and CODE_POSTAL, 2018](https://download.data.public.lu/resources/villes-rues-et-codes-postaux-de-luxembourg-1/20180507-100410/City_street_Tranche_CP.csv)

**SOURCED** for the four positions and L- presentation. Canonical text is the four digits. The parser also accepts a single leading L- with ASCII case normalization and the separated formatter restores uppercase L-. Street-number range, parity, routing office and box assignments require an independent directory. The dated snapshot supplies positive examples only.

**Generation.** One inclusive uniform draw from 1000 through 9999, zero-padded to 4 digits. Generation uses nonzero leading digits. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

[source-1]: https://impotsdirects.public.lu/fr/az/n/num__ro_dossier.html
[source-2]: https://ccss.public.lu/dam-assets/seculine/ccss-structure-numero-identite-FR.pdf
[source-3]: https://guichet.public.lu/fr/entreprises/creation-developpement/obligations-fiscales-sociales/impots/inscription-tva.html
