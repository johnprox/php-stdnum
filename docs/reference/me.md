# Montenegro

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Montenegrin eight-digit PIB](#me-pib-provenance)
- [Montenegrin passport numbers: historical lexical envelope](#me-passport-provenance)
- [Montenegrin personal master number](#me-jmbg-provenance)
- [Montenegrin postcode](#me-postanski-broj-provenance)

<a id="me-pib-provenance"></a>

## Montenegrin eight-digit PIB

`me.pib` · `Stdnum\ME\Pib`

**PARTIAL.** The Finance Ministry’s Regulation 004/26 took effect on publication, 12 January 2026. Article 3 distinguishes legal persons and independent professionals (entrepreneurs, attorneys, notaries and public enforcement officers) from other natural persons. Articles 3(4)–(5) use the Interior Ministry identification number or a separate corresponding form for other foreigners. The present contract covers the eight-digit route. The CRPS registration reference, personal JMB and a passport number are distinct fields. [Ministry of Finance, Regulation 004/26, arts. 1–4][source-1]

- **Canonical number.** **SOURCED.** Article 1 names the “poreskog identifikacionog broja”. Article 3 specifies “sastoji se od osam cifara”. Accept eight ASCII digits and preserve leading zeros. Article 3(3) assigns seven registration serial positions and the last position to the control. No serial interval or allocation by holder class was established. A correct shape can identify an unissued or wrongly attributed value. [Regulation 004/26][source-1].

- **Control for the 2026 formation rule.** **SOURCED.** Article 3(3) names ISO 7064 MOD 11,10. Starting with product 10, add each of the seven payload digits, reduce modulo 10, substitute 10 for a zero remainder, double and reduce modulo 11. The final digit is (11 minus the last product) modulo 10. The regulation contains neither a worked example nor a separate residue exception. The existing ISO helper applies the equation. A match adds checksum corroboration for that parsed number. Synthetic vectors exercise zero, nonzero and mismatching terminal values. Issuance period cannot be read from this signal. [Regulation, art. 3(3)][source-1], [Eurocode's independent derivation of the ISO recurrence](https://www.eurocode.org/guides/checkdig/english/verfahren.html).

- **Historical PIBs.** **SOURCED** for the legal-entity linkage. The government's 2024–27 Fiscal Strategy explains that legal entities took the eight-digit identifier from CRPS or MONSTAT. MONSTAT describes an eight-digit modulo-11 number in its business-register methodology. The Tax Administration's 2018 procurement notice identifies its own PIB as 02010658. The prescribed ISO control on that body gives 1, while the printed number ends in 8. Its fiscalization specification also illustrates an eight-digit tin with a different final digit. **UNSOURCED** for exhaustive historical weights, residue exceptions and a cutover inferable from the serial. A nonmatching number remains accepted on its format alone. This preserves issued historical numbers and admits some transcription errors. The candidate qualification records the weaker result. [Fiscal Strategy, tax registration section](https://wapi.gov.me/download-preview/df26c758-865e-467a-8c3a-8300325c06f4?version=1.0), [MONSTAT business register](https://monstat.org/uploads/files/biznis%20registar/Metodologija_SBR-Korigovana.pdf), [Tax Administration notice, purchaser identification](https://wapi.gov.me/download-preview/a77dc19d-3bd6-45ab-865b-d1e45dc1e923?version=1.0), [Fiscalization specification, PIB/JMB field](https://wapi.gov.me/download/7cf42ae1-90dd-4f99-85dd-56fdc2409bd9?version=1.0).

No issuer example tied to a confirmed assignment date under 004/26 was obtained. Reusing the other national PIB algorithm or the geographic cadastral modulo-11 rule would not qualify the historical tax population. The structure never establishes assignment, taxpayer status or registration. The same presentation and diagnostic rules apply to professionals and entities. String conversion and JSON return canonical text. Select the masked format for display.

The native Faker models only article 3(3) of Regulation 004/26, effective 12 January 2026. It draws seven zero-padded registration digits and appends the ISO 7064 MOD 11,10 check digit. This produces synthetic checked paperwork fields for the eight-digit route. An input's issuance date and older registration procedures cannot be inferred from the fixture. [Regulation 004/26, article 3][source-1]

<a id="me-passport-provenance"></a>

## Montenegrin passport numbers: historical lexical envelope

`me.passport` · `Stdnum\ME\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY** historical
nine-character upper-ASCII alphanumeric envelope: `[A-Z0-9]{9}`. The 2008
government-authored passport-production description is available with its
Annex 1 through ESI; original acquisition of that Annex remains open. Its
width and letter/digit description and the exact ASCII representation are
**CORROBORATED** (`me-passport-lexical-envelope`). This is not an exhaustive
current or historical allocation grammar. `Stdnum\ME\Passport` accepts exact
text, retains leading zeros and performs no case, whitespace, separator or
Unicode normalization.

The source reports a custom national check digit. Its equation, position and
generation applicability have not been qualified. The validator deliberately
checks no national control, and never substitutes an ICAO MRZ check digit.
The independent **LEXICAL_ONLY** Faker constructs `A` and eight decimal draws,
a chosen mixed-letter/digit subset of the accepted envelope. `A` is not asserted
to be a required, allocated, current, historical or ordinary-only prefix.

No personal passport-holder corpus,
live existence request, document-status query or document submission was used.

1. **Identifier identity, historical width and letter/digit construction —
   CORROBORATED.** The Government of Montenegro's *Report on the readiness of
   Montenegro for liberalization of visa regime*, August 2008, Annex 1,
   printed page 69, describes blank passport-book production. Its numbering
   section names “Conical laser perforation of passport number” and says:
   “The number length - 9 characters (combination of alphabets and digits).”
   This is the national number perforated through passport pages, rather than
   JMBG, a model-version code, an application reference or the appended MRZ
   control. The Annex later treats ID-card production separately.

The [Interior Ministry's original report page](https://www.gov.me/dokumenta/4d9c4f09-0110-49fc-9d6b-3ad8e52793bc),
   published 27 September 2008, identifies the Ministry as author. The obtained
   560,640-byte original Word file contains the report body dated August 2008
   but **omits Annex 1**. The [ESI-hosted 994,211-byte PDF](https://www.esiweb.org/pdf/schengen_white_list_project_MNE%20Readiness%20Report%20I%20(August%202008).pdf)
   contains the report and Annex 1. Its actual page 69 was acquired and
   visually read as well as extracted. The missing original Annex is an
   explicit provenance gap; acquiring the government's body does not silently
   upgrade the annex to a directly acquired original.

2. **Exact ASCII representation — CORROBORATED envelope.** Uppercase A–Z and
   decimal 0–9 define the library's bounded representation of the reported
   alphanumeric number. No per-position allocation, compulsory prefix,
   mandatory first letter, minimum letter/digit mixture, I/O/Q exclusion or
   zero prohibition is established by the obtained description. None is
   invented. The report's separate MRZ character-value table and production
   VIZ/MRZ comparisons are consistency context, not a national positional
   rule. Full allocated alphabet, alternative scripts/case and exceptional
   families remain unqualified. Strings outside this certified representation
   can be refused even when another historical or exceptional family would
   permit them; no zero-false-negative claim is made.

3. **Generation boundaries and document classes.**
   [PRADO MNE-AO-02001](https://www.consilium.europa.eu/prado/en/MNE-AO-02001/index.html)
   independently identifies the ordinary citizen passport first issued
   5 May 2008. [MNE-AO-03001](https://www.consilium.europa.eu/prado/en/MNE-AO-03001/index.html)
   separately identifies the ordinary generation first issued 26 February
   2021. Their obtained descriptive text supplies no numbering composition;
   raw PRADO image acquisition returned HTTP 403, and no unseen specimen
   number is claimed. The 2008 report does not establish every 2021 number
   rule. Matching current values can parse, while **complete current 2021
   numbering remains unqualified**. Pre-2008, emergency, diplomatic/service,
   alien and stateless families remain outside the certified scope. A lexical
   match cannot identify a physical document class or holder nationality.

4. **National control, allocation and history — UNSOURCED residual
   (`me-passport-control-allocation-history`).** The historical Annex expressly
   reports a nonsequential number with a custom check digit. The reviewed
   report, official passport-model material, MRZ regulation and PRADO text did
   not yield its equation, orientation, position or current/historical scope.
   This is an unqualified rule, not a claim that Montenegro has no national
   checksum. No allocation, all-zero ban or check equation is enforced. The
   accepted envelope has 101,559,956,668,416 strings; all-digit, all-letter and
   mixed-position strings can be unissuable, and incorrect national controls
   remain accepted. This deliberate acceptance creates false-positive
   exposure against the unknown issuing scheme and national control.

5. **MRZ is separate.** The [official MRZ regulation, Gazette 41/2008](https://wapi.gov.me/download/ae1efb8f-7901-4a0e-9ac0-896b12ada44f?version=1.0)
   reserves lower-line positions 1–9 for the passport number and position 10
   for its MRZ control. That field capacity alone would not establish national
   construction; the number evidence above comes from the separate Annex
   numbering section. The appended MRZ control is outside this nine-character
   contract. Neither the MRZ control nor JMBG is implemented by this type.

7. **Privacy and open risks.** String conversion and JSON return canonical text. Select the masked format for display. National number validation and TD3 remain
   separate. There is no personal existence oracle or issued-population
   reality test here, an explicit open risk for the rejecting rules. Original
   Annex acquisition, complete allocation records across periods and classes, and
   verification of the national check remain open. Syntax
   proves no issuance, authenticity, assignment/nonassignment, reservation,
   uniqueness, holder identity, document status, expiry or travel eligibility.

<a id="me-jmbg-provenance"></a>

## Montenegrin personal master number

`me.jmbg` · `Stdnum\ME\Jmbg`

**Encoded fields.** `birthDay(): int`, `birthMonth(): int` and
`birthYearSuffix(): string` retain the day, month and three year digits.
No millennium or age is inferred. `registerCode(): string` preserves
both register digits, including a leading zero. The field alone cannot
establish geographical origin or the issuing period.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the published serial band.
[Article 22][source-2] identifies the “Matični broj” and states “za muškarce od 000-499, a za žene od 500-999”.

Thirteen digits, including a possible DDMMYYY birth date. Earlier assigned regional codes survive.

**PARTIAL.** Montenegro's population-register law defines the *jedinstveni matični broj lica* as a personal identification code connecting official records. The authority assigns it to natural persons, including qualifying foreigners. The 2026 tax registration regulation uses the Interior Ministry's personal identifier for specified taxpayers, giving the scheme Person and Tax facets. The eight-digit PIB, identity-card serial and machine-readable travel-document control each have separate specifications. [Central Population Register Act, arts. 3–4, 22–26][source-2] · [Tax Regulation 004/26, art. 3][source-1] · [Travel document rule, arts. 4–5](https://wapi.gov.me/download/ae1efb8f-7901-4a0e-9ac0-896b12ada44f?version=1.0)

- **Width and date.** **SOURCED.** Article 22 specifies “Matični broj sastoji se od 13 cifara, svrstanih u šest grupa”. Accept thirteen contiguous decimal characters preserving zeros. In order, the field widths are day (2), month (2), year (3), registry area (2), sex/serial (3) and control (1). Require a birth date possible for the three-digit year suffix in a Gregorian millennium. There is no millennium inference, exact birth date or age calculation. A civil record pending correction could carry an impossible date. [Act, arts. 22, 26–27][source-2].

- **Areas and generations.** **SOURCED** for 21–29 in the domestic 2008 area rule; its municipality/sequence subdivisions concern assignment. Article 35 of the Act preserves prior numbers and permits a citizen to request a new one if the earlier one was assigned outside Montenegro. Rejecting all numbers outside the domestic range is **UNSOURCED** for the retained population. The parser admits other areas and both complete sex/serial ranges. Some unallocated combinations will pass. [MUP area regulation 15/08 and correction 19/08](https://wapi.gov.me/download/bd322e14-ffd1-41c5-a40f-321c05a94887?version=1.0) · [Act, arts. 22–23, 35][source-2].

- **Current control.** **SOURCED** for contemporary formation. Art. 26 specifies “Kontrolni broj (VI grupa) određuje se po modulu 11.” The MUP's implementing regulation, arts. 1–3, weights the first twelve digits 7, 6, 5, 4, 3, 2, twice. With remainder 2–10 the control is 11 minus the remainder. Remainder 1 requires increasing the serial and recalculating. The published correction confirms iteration until a single digit is obtained. At remainder 0, literal subtraction yields 11; art. 3 gives no decimal representation for that case. Positive checksum evidence is awarded only for the unambiguous remainder 2–10 branches. Otherwise the candidate has the date evidence alone. [MUP control regulation 15/08 and correction 19/08](https://wapi.gov.me/download/0877efd1-4ca1-44d9-9794-fde9d91812ae?version=1.0).

- **Historical control.** **SOURCED** for the federal 1977 instruction assigning a zero digit to remainder zero and advancing the serial at remainder one. The Montenegrin 2008 rule repeals a separate 1994 model-11 regulation; its title does not establish the coefficients or exceptional residues. The birth-date suffix identifies no issuance generation. Use of any complete current control as a universal rejection of retained numbers is **UNSOURCED**. A wrong terminal digit can pass, and a coincidental arithmetic match can gain corroboration. The federal worked examples demonstrate the earlier calculation only. [Federal Gazette 36/77, item 480](https://www.sistory.si/media/legacy/publikacije/48001-49000/48120/UL_FLRJ_1977-07-15_036.pdf#page=9) · [MUP regulation, arts. 3–4](https://wapi.gov.me/download/0877efd1-4ca1-44d9-9794-fde9d91812ae?version=1.0).

Articles 26–27 allow correction, cancellation and replacement, with cancelled numbers retained in the record and excluded from reassignment. No personal-number existence or cancellation check was available. An acceptable shape can never prove the reported birth details, ownership or current use. No reserved generation domain was established. String conversion and JSON return canonical text. Select the masked format for display. [Central Population Register Act, arts. 21 and 26–31][source-2]

**Native generation.**

Domestic historical JMBG for January 2009 and area 24 (Herceg Novi), using the lower sex/sequence partition and a single-digit MOD11 control. Draw a January day from 1 through 31 and a serial block from 0 through 49. The initial serial is ten times the block. The first serial ends in zero. A required advance adds two to the residue, so one step always suffices without a retry. MUP 15/08 weights 7,6,5,4,3, 2 twice, with 11 minus a remainder in 2–10. Advance at one; select a representable body when the provisional remainder is zero. Initial remainder zero is outside the unambiguous decimal cases. The library selects the adjacent representable body there. No zero-remainder issuer digit is inferred. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="me-postanski-broj-provenance"></a>

## Montenegrin postcode

`me.postanski_broj` · `Stdnum\ME\PostanskiBroj`

`me.postanski_broj` qualifies the Montenegrin postcode field. Pošta Crne Gore’s service rules define “Poštanski broj” and state “Poštanski broj za JPM Pošte Crne Gore ima 5 cifara”. Section 1.2.1(7) keeps this number even when a separate postal address code (PAK) is used. The UPU describes five digits and labels country, region and office positions. It prints 81000 Podgorica and 85000 Bar. The operator’s access-point register gives the country digit 8 throughout its listed office numbers, including grouped 81 250 for Cetinje and 84 210 for Pljevlja. [Pošta Crne Gore service rules, section 1.2.1](https://www.postacg.me/wp-content/uploads/30.-Pravilnik-o-posebnim-uslovima-za-obavljanje-postanskih-usluga-Poste-Crne-Gore.pdf) · [UPU Montenegro, August 2019](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mneEn.pdf) · [Operator network access rules, annex of postal access points](https://www.postacg.me/wp-content/uploads/Pravilnik-2.pdf)

**SOURCED.** The current national office field begins with the country digit 8 and has four more ASCII digits. A single space after the second digit reproduces the operator register’s grouping. Canonical text omits it. This profile excludes the separate PAK and earlier federal allocations. Unallocated regions or offices in the 8 series can match. The country prefix supplies no within-country regional corroboration.

**Generation.** One inclusive draw in 81000–81999 keeps the documented 81 routing prefix and supplies synthetic office digits.

[source-1]: https://wapi.gov.me/download/cb6fac82-4432-4670-8a05-a6f72b461da9?version=1.0
[source-2]: https://wapi.gov.me/download/2f73d3b5-ff9e-4818-bf67-0c9550f8d7ae?version=1.0
