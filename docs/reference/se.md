# Sweden

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Coordination-number date and personnummer limits](#se-coordination-date-domain)
- [Personnummer (PIN)](#se-personnummer-provenance)
- [SE samordningsnummer (coordination number)](#se-samordningsnummer-provenance)
- [Swedish VAT (Momsnr)](#se-vat-provenance)
- [Swedish organisationsnummer](#se-orgnr-provenance)
- [Swedish passport numbers: historical decimals and the 2022 lexical envelope](#se-passport-provenance)
- [Swedish postnummer](#se-postnummer-provenance)

<a id="se-coordination-date-domain"></a>

## Coordination-number date and personnummer limits

Skatteverket's Navet XML specification v5.2 (10 September 2025) names both fields: “Korrekt personnummer ÅÅÅÅMMDDNNNK eller Samordningsnummer ÅÅÅÅMMDDNNNK där MM = 00 - 12, DD = 60 – 91”. The ranges qualify the [samordningsnummer](#se-samordningsnummer-provenance).

- **Coordination number.** The month field admits 00–12 and the raised day 60–91, including 60 for unknown day. A full real date must be no later than the reference day. For an administrative value without a complete calendar date the comparison uses the year (`se-samordningsnummer-future-year`, **UNSOURCED**). Only the date-bearing branch receives embedded-date corroboration. Other accepted values receive checksum corroboration alone.
- **Individual sequence.** The coordination number accepts the full three-digit field, including 000 (`se-samordningsnummer-individnummer-000`, **UNSOURCED**). The historical SKV 707 series of 001–999 cannot establish a universal rejecting rule.
- **Personal number.** The [personnummer](#se-personnummer-provenance) requires a Gregorian date. SKV 704 specifies the individual number as “något av talen 001–999” and lists the explicit centuries as 18, 19 and 20. The published test set contains 43,895 rows (42,939 distinct), 542 distinct serials 002–999, and no 000 serial or impossible date. All 42,614 nonfuture rows passed. Of 4,088 coordination-number test rows, 3,762 were nonfuture and passed. These are bounded observations of the published datasets.
- **Separators.** SKV 704 and SKV 707 illustrate compact twelve-digit notation but supply no digits-only restriction on that input form. The parser also tolerates separators. The meaning of `+` on a coordination number lacks its own authority rule (`se-samordningsnummer-separators`, **UNSOURCED**).

<a id="se-personnummer-provenance"></a>

## Personnummer (PIN)

`se.personnummer` · `Stdnum\SE\Personnummer`

**Encoded fields.** `dateCode(): string` returns the canonical YYYYMMDD.
`resolvedDate(): DateTimeImmutable` reads this day at midnight UTC with
the century fixed when parsing, including inferences from a short spelling.
Canonical and serialized values retain this resolution without a flag for the original width.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the three-digit serial's parity.
[Section 18][source-1] specifies “udda för män och jämnt för kvinnor” and
permits “en närliggande dag i månaden” when serials run out. An application
cannot rely on the encoded date for birth-date or age requirements.

Canonical 12 digits;accepted short/long,+/- presentation resolves current century/date/serial/Luhn rules.

**Generation.** Twelve digits,complete dates 1800..2099,serial 001..999 with sex parity,Luhn excluding century.

### Validation rules

- Whitespace and ':' are stripped before any check (no other separator is stripped). **No separate grade**.
- Alphabet: only the digits 0-9 and the '-' / '+' separator may appear, and at least one digit; an empty, separator-only or out-of-alphabet value -> InvalidFormat. **Sourced**.
- A bare 10- or 12-digit value gains the canonical '-' before its last four digits, fixing the separator position. **No separate grade**.
- Length: 11 or 13 characters including the separator (a 10-digit short form or a 12-digit long form), else InvalidLength. **Sourced**.
- The fifth character from the end must be the '-' or '+' separator (between the birth date and the birth number) and every other character a digit, else InvalidFormat. **Sourced**.
- Birth number (födelsenummer, the three digits before the check digit) 000 -> InvalidComponent; the allocated series is 001-999. **Sourced**.
- 12-digit form only: the century prefix must be 18, 19 or 20, else InvalidDate (`se-personnummer-separators`). **Sourced**.
- The encoded birth date (YYMMDD, or YYYYMMDD in the long form) must be a real Gregorian date — month 01-12, day valid for that month and year — else InvalidDate; no month-00 / day-00 forms are admitted (unlike the samordningsnummer). **No separate grade**.
- Short-form century: the most recent non-future reading — 20YY if that date is a real date not after the reference date, else 19YY; if neither is usable -> InvalidDate (the 12-digit form's explicit century is used as given) (`se-personnummer-century`). **Corroborated**.
- '+' separator on the short form (holder aged 100 or more): the century is read at year granularity — year = floor((referenceYear - 100) / 100) * 100 + YY, stepped back 100 years if it exceeds referenceYear - 100 — and that date must still be real and not after the reference date, else InvalidDate. **Sourced**.
- future birth date policy: the resolved birth date may not be later than the reference date (calendar dates compared; now injectable, default the current UTC instant) -> InvalidDate. An explicit 12-digit future date is rejected; the short form is resolved to a non-future century, so it never fails on this rule alone. **Library policy**.
- Checksum: Luhn (modulus 10, weights 1 and 2) over the ten-digit core — for a 12-digit input the two century digits are dropped first — else InvalidChecksum (`se-personnummer-century`). **Sourced**.
- NOT enforced: a '-' / '+' separator inside the 12-digit form is accepted, and there the '+' carries no century meaning (the explicit century is used) (`se-personnummer-separators`). **Unsourced**.

**Rule sources**

- input tolerance mirroring the reference oracle's clean(' :') (code comment at src/SE/Personnummer.php:84).
- [Folkbokföringslag (1991:481) 18 §; Skatteverket SKV 704 for the digit structure][source-1] — Sveriges riksdag (Svensk författningssamling), retrieved 2026-07-23 (status: current). «För varje folkbokförd person fastställs ett personnummer som identitetsbeteckning.... Personnumret innehåller födelsetid, födelsenummer och kontrollsiffra.»
- the reference oracle's compact.
- [Skatteverket, SKV 704 utgåva 8 — Personnummer; the 12-digit storage form per SKV 704][source-2] — Skatteverket (the Swedish Tax Agency), utgåva 8, utgiven i september 2007; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: current).
- [Folkbokföringslag (1991:481) 18 §][source-1] — Sveriges riksdag (Svensk författningssamling), retrieved 2026-07-23 (status: current).
- [Skatteverket, SKV 704 utgåva 8 — Personnummer][source-2] — Skatteverket (the Swedish Tax Agency), utgåva 8, utgiven i september 2007; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: current).
- [Skatteverket, SKV 704 utgåva 8 — Personnummer, section Beräkning av kontrollsiffra][source-2] — Skatteverket (the Swedish Tax Agency), utgåva 8, utgiven i september 2007; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: current). «Personnumret är en enhetlig identitetsbeteckning för fysiska personer.... Beräkning av kontrollsiffra: Kontrollsiffran bestäms enligt den s.k. modulus-10-metoden med vikterna 1 och 2.»

### Limits of the evidence

- **CORROBORATED.** The "most recent non-future century" resolution of a 2-digit year (short form), and the inheritance of the personnummer `+`/`-` centenarian marker by the samordningsnummer (`se-personnummer-century`). The Luhn rule is SOURCED — SKV 704 has a "Beräkning av kontrollsiffra" section stating "Kontrollsiffran bestäms enligt den s.k. modulus-10-metoden med vikterna 1 och 2", with the full worked calculation, and se.personnummer already said so. What remains unsourced is the ce … **Open question.** A Skatteverket statement of the short-form century resolution, and of whether the `+` marker applies to a samordningsnummer.

- **UNSOURCED.** The acceptance of `+`/`-` separators inside the 12-digit form (`se-personnummer-separators`). SKV 704 and SKV 707 show the 12-digit form as digits only in every example but state no rule; neither contains a sentence forbidding a separator there. Inferring a prohibition from an example is precisely the failure these rules exist to prevent, so the input relaxation is DECLARED rather than converted into a rejecting rule. The documented storage centuries 18/19/20 ARE stated and are enforced. **Open question.** A Skatteverket statement of the permitted characters in the 12-digit storage form.

### Issuance and scope

**Identifier `SE.PERSONNUMMER` — personnummer.**

- **Issuing authority:** Skatteverket (the Swedish Tax Agency)
- **English name:** Personal identity number
- **Structure as published:** 10 digits: 6-digit födelsetid (YYMMDD), 3-digit födelsenummer (001-999, last digit odd = man, even = woman), 1 kontrollsiffra; a hyphen between digits 6 and 7, replaced by '+' from the year the holder turns 100. Stored with a 2-digit century prefix (18/19/20) in Skatteverket's systems.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SE-SKV 704`). «Varje person som är registrerad i folkbokföringen ska ha ett personnummer som identitetsbeteckning.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`SE-OECD`). «In Sweden there are two kinds of TINs for natural persons. 1. Personal identity number (personnummer) for persons who are or have been registered in the Swedish population record».
- **Vat** — distinct identifier, not declared (`SE-MOMS`).
- **Company** — distinct identifier, not declared (`SE-OECD`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`SE-SKV 704`). «Personnumret som identitetsbeteckning har fått en vidsträckt användning inte bara inom folkbokföringen utan också inom andra förvaltningsområden, till exempel vid beskattning, som värnpliktsnummer, i den allmänna försäkringen, …».

### Sources

- [Sweden - Information on Tax Identification Numbers, Section I-II][source-3]. Skatteverket / Sweden, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SE-OECD`. «In Sweden there are two kinds of TINs for natural persons. 1. Personal identity number (personnummer) for persons who are or have been registered in the Swedish population record and 2. …»

- [SKV 704 utgåva 8 — Personnummer (utgiven i september 2007)][source-2]. Skatteverket (the Swedish Tax Agency). Current, accessed 2026-07-23. `SE-SKV 704`. «Personnumret är en enhetlig identitetsbeteckning för fysiska personer.... Beräkning av kontrollsiffra: Kontrollsiffran bestäms enligt den s.k. modulus-10-metoden med vikterna 1 och 2.»

- [Folkbokföringslag (1991:481) 18 §][source-1]. Sveriges riksdag (Svensk författningssamling). Current, accessed 2026-07-23. `SE-FOL`. «För varje folkbokförd person fastställs ett personnummer som identitetsbeteckning.... Personnumret innehåller födelsetid, födelsenummer och kontrollsiffra.»

- [Momsregistreringsnummer (VAT-nummer) i EU-länderna][source-4]. Skatteverket (the Swedish Tax Agency). Current, accessed 2026-07-23. `SE-MOMS`. «Sverige SE 999999999999 12 siffror... De två sista siffrorna är alltid 01.»

- [Testpersonnummer som öppen data](https://www.skatteverket.se/omoss/digitalasamarbeten/omvaraoppnadata/testpersonnummersomoppendata.4.5b35a6251761e6914202df9.html). Skatteverket (the Swedish Tax Agency). Current, accessed 2026-07-23. `SE-TEST`. «I dagsläget har vi totalt cirka 40 000 testpersonnummer... Skatteverket spärrar alla nummer som tas fram som testpersonnummer... kommer aldrig att användas till riktiga personer»

- **GD-nummer (Skatteverket tax registration number)** (`se-gd-nummer`, Validation and typed failures): declared, not recognised offline (no published shape to match). A separate ten-digit registration number the Swedish Tax Agency assigns to people who do not live in Sweden but are taxable here — **8,375 issued during 2025** (Skatteverket, *Nationell lägesbild över befolkningen 2026*, p.3: *"8 375 personer hade under året fått ett GD-nummer, som är ett särskilt registreringsnummer för personer som inte bor i Sve …

- **organisationsnummer (legal-person identity number)** (`se-organisationsnummer`, related type `Stdnum\SE\Personnummer`): the personal-number validator has no matcher for this neighbouring register. Sources (retrieved 2026-10-25): [Lag (1974:174) om identitetsbeteckning för juridiska personer m.fl.](https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/lag-1974174-om-identitetsbeteckning-for_sfs-1974-174/) — Sveriges riksdag, amended up to SFS 2019:851; [SKV 709 utgåva 8 (Organisationsnummer)](https://docs.swedenconnect.se/technical-framework/mirror/skv/skv709-8.pdf) — Skatteverket (DIGG mirror), September 2006. The identity number of a legal person — distinct from the personnummer `SE\Personnummer` models, and embedded in the VAT number `SE\Vat` validates (the organisationsnummer followed by `01`). Lag (1974:174) om identitetsbeteckning för juridiska personer m.fl. (riksdagen.se, amended up to SFS 2019:851): «1 § Identitetsbeteckning i numerisk form (organisationsnummer) ska fastställas för» and «4 § Organisationsnummer består av tio siffror av vilka den sista är kontrollsiffra. Tilldelat organisationsnummer får icke ändras eller ånyo användas vid tilldelning av nummer.» Skatteverket's SKV 709 (utgåva 8, September 2006; whether it is still issued was not established): «Organisationsnummer består i likhet med personnummer av tio siffror. Den tredje siffran är alltid lägst en tvåa för att undvika förväxling med personnummer. Den sista siffran är en s.k. kontrollsiffra.» A third digit of 2 or more reads as month 20 or later, so `SE\Personnummer` refuses such a value as `InvalidDate`. The [organisationsnummer validator](#se-orgnr-provenance) implements Skatteverket’s published control. A GD-nummer can share the structure.
- **healthcare reserve number (reservnummer)** (`se-reservnummer`, related type `Stdnum\SE\Personnummer`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Stöd vid rapportering till patientregistret](https://www.socialstyrelsen.se/globalassets/sharepoint-dokument/dokument-webb/ovrigt/stod-vid-rapportering-till-patientregistret-fran-april2025.pdf) — Socialstyrelsen (the register holder, not the issuer), 2025-12-18. A temporary person identifier regions and care providers issue to link a patient with their records when the personnummer or samordningsnummer is missing or unknown. Socialstyrelsen, *Stöd vid rapportering till patientregistret* (2025-12-18): «Patientens personnummer ska anges vid samtliga vårdtillfällen. Om patienten inte har något personnummer får det ersättas av samordningsnummer eller reservnummer.» and «Reservnummer är ett tillfälligt person-id som huvudsakligen används för att kunna koppla samman patient och dennes vårddokumentation när personnummer eller samordningsnummer saknas eller är okänt. Om det reservnummer som använts är längre än tolv tecken så ska det trunkeras till tolv tecken innan rapportering till patientregistret.» Socialstyrelsen holds the register but does not issue the number, and no national format is published: the formats are regional and the length varies, so no `matches` predicate is given. A letter-bearing reservnummer is `InvalidFormat` at `SE\Personnummer`; a digits-only one gets whatever reason its digits produce.

**Open questions**

- SE: GD-nummer tax registration numbers are reported as malformed personnummer (known limitation)

<a id="se-samordningsnummer-provenance"></a>

## SE samordningsnummer (coordination number)

`se.samordningsnummer` · `Stdnum\SE\Samordningsnummer`

**Encoded fields.** `dateCode(): string` returns YYYYMMDD with 60 removed
from the day. The year includes any century inferred during parsing. Zero
fields and impossible dates survive. `resolvedDate(): ?DateTimeImmutable`
returns a real calendar day at midnight UTC, otherwise null.
Canonical and serialized values cannot distinguish an inferred century from an explicit one.
`encodedSex(): Stdnum\Semantic\EncodedSex` reads the serial parity. This
includes 000 as even (female), without confirming allocation.
[Chapter 2 §8][source-5] specifies
“udda för män och jämnt för kvinnor” and permits “en närliggande dag i
månaden” on exhaustion. Even a complete date can reflect a substitute day
and cannot determine age.

**Complete-date Faker subset.**

`fake(?DateTimeImmutable $birthDate = null, ?string $sex = null,
?int $seed = null, ?DateTimeImmutable $now = null)` generates the canonical
twelve-digit form for complete dates in 1800-01-01..2099-12-31, clipped at the
reference civil day. It encodes the requested date exactly, adds 60 to its day,
and chooses an odd male or even female serial. Only exact `male`/`female` is
accepted; omission draws either. Impossible dates or selectors fail with
`InvalidArgumentException` before RNG creation. Date and reference-clock
normalization follow Deterministic generation and time; no age or allocation-era selector is offered.

Freshly retrieved formation evidence:

- [Lag (2022:1697), 2 kap.8 §][source-5],
  current consolidated text through SFS 2026:1455, names the identifier:
  “Samordningsnumret ska utgå från den enskildes födelsetid.” It specifies
  date order, day+60, sex parity and eight-digit date storage. **SOURCED**.
- Skatteverket's [SKV707 edition 2, October 2006][source-6],
  pp.1–2, names “Samordningsnummer” and independently documents its serial
  001..999, storage centuries 18/19/20 and alternating 2/1 digit-sum control over
  the raised day. **SOURCED historical formation**: the authority-authored
  brochure is withdrawn and this copy is the Sweden Connect mirror; it is not
  represented as current allocation guidance. The Faker deliberately uses
  that historical-compatible serial subset. This does not tighten the parser's
  declared acceptance of 000 or establish a current ban on 000.
- [Skatteverket SKV270 edition 14, 5 November 2025](https://www.skatteverket.se/download/18.16f588619a39f2c14a563/1762356529965/Digital-ansokan-byraanstand-SKV-270-utgava-14.pdf),
  p.8, expressly names samordningsnummer in the field that lists storage
  centuries 18/19/20 and instructs filers to omit separators. **SOURCED** for
  this canonical subset, without promoting one channel's format to allocation
  or holder-age rules.

Luhn covers `YYMM(DD+60)SSS` and its control; the explicit century is excluded.
Serials are 001..999, male odd/female even. Direct construction is bounded.
The default draws the whole supported complete-date interval through now;
it supplies no administrative/non-calendar date, nearby-day substitution,
short/plus notation or reserved-test catalogue mode. The ordinary complete-date
choice does not narrow the validator's broader domain.

Independent synthetic vectors and the explicitly pedagogical SKV707 example
anchor a separate source-equation test; a 2,000-seed sweep checks dates, parity,
serials and control arithmetic. No generated or real personal identifier was
queried against an authority. Structural outputs can collide with issued values;
they establish neither identity, actual birth date, issuance, uniqueness nor
non-allocation. The personal existence-oracle risk remains open under issued-example.

### Validation rules

- Whitespace and ':' are stripped before any check (no other separator is stripped). **No separate grade**.
- Alphabet: only the digits 0-9 and the '-' / '+' separator may appear, and at least one digit; an empty, separator-only or out-of-alphabet value -> InvalidFormat. **Sourced**.
- A bare 10- or 12-digit value gains the canonical '-' before its last four digits, fixing the separator position. **No separate grade**.
- Length: 11 or 13 characters including the separator (a 10-digit short form or a 12-digit long form), else InvalidLength. **Sourced**.
- 12-digit form only: the century prefix must be 18, 19 or 20, else InvalidDate. **Sourced**. SKV 270 states the centuries in a technical description for one filing channel; not tested against issued numbers (open risk, issued-example).
- NOT enforced: a '+' separator on the short form is read as the personnummer's 100-year marker, and a '-' / '+' inside the 12-digit form is accepted and ignored (`se-samordningsnummer-separators`). **Unsourced**.
- The fifth character from the end must be the '-' or '+' separator and every other character a digit, else InvalidFormat (`se-personnummer-century`). **Corroborated**.
- Day field (digits 5-6 of the short form) must be 60..91 — the real day plus 60, where 60 is day 00 (day unknown); a 01..31 day field (an ordinary personnummer) or any other value -> InvalidComponent (`se-samordningsnummer-future-year`). **Sourced**.
- Month field must be 00..12 (00 = month unknown), else InvalidDate (`se-samordningsnummer-future-year`). **Sourced**.
- Individual number (individnummer): any three digits, `000` included — no allocation series is enforced (`se-samordningsnummer-individnummer-000`). **Sourced (three digits)**.
- Date domain: a decoded date (month, day - 60) that is a real Gregorian date for the candidate year is checked as a calendar date; otherwise the value is an administrative form — month 00, day 00 (field 60), or an in-range impossible day such as 30 February — accepted on its year alone (no calendar check) (`se-samordningsnummer-future-year`). **Sourced**. residual se-samordningsnummer-future-year: the branch itself is sourced (Navet publishes ranges, not a calendar requirement) and reality-gated — 192 of Skatteverket's 4,088 published test coordination numbers are not real dates (month 00,
- Short-form century: the most recent non-future reading — 20YY if usable, else 19YY, where usable means a real date not after the reference date or, on the administrative branch, a year not after the reference year; if neither is usable -> InvalidDate (the 12-digit form's explicit century is used as given) (`se-personnummer-century`). **Corroborated**.
- '+' separator on the short form (holder aged 100 or more), mirrored from the personnummer: the century is read at year granularity — year = floor((referenceYear - 100) / 100) * 100 + YY, stepped back 100 years if it exceeds referenceYear - 100 — and must still be usable, else InvalidDate (`se-personnummer-century`). **Corroborated**.
- future birth date policy, calendar branch: a value that is a real date after the reference date (calendar dates compared; now injectable, default the current UTC instant) is unusable and never falls back to the year comparison -> InvalidDate when no candidate year is usable. **Library policy**.
- future birth date policy, administrative branch: with no calendar date to compare, a candidate year after the reference year is unusable — a 12-digit administrative form dated after the reference year -> InvalidDate (`se-samordningsnummer-future-year`). **Unsourced**.
- Checksum: Luhn (modulus 10, weights 1 and 2) over the ten-digit core including the raised (+60) day exactly as printed — for a 12-digit input the two century digits are dropped first — else InvalidChecksum. **Sourced**.
- Detection label, not a validity rule: a value that encodes a complete calendar date corroborates [Checksum, EmbeddedDate]; an administrative form corroborates [Checksum] only (BranchCorroborated). **Library policy**.

**Rule sources**

- input tolerance matching SE\Personnummer and the reference oracle's clean (code comment at src/SE/Samordningsnummer.php:115; se.samordningsnummer: shares the personnummer's normalisation).
- [Skatteverket, SKV 707 utgåva 2 — Samordningsnummer; se.samordningsnummer: constructed as a personnummer (Prop. 2021/22:276)][source-6] — Skatteverket (the Swedish Tax Agency), utgåva 2; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: superseded — the table records that its legal-basis sentence is stale while its structural statement still evidences the identifier). «Samordningsnummer består liksom personnummer av tio siffror.»
- the reference oracle's compact, as for SE\Personnummer (code comment).
- [Skatteverket, SKV 707 utgåva 2 — Samordningsnummer; the 12-digit form ÅÅÅÅMMDDNNNK per Navet][source-6] — Skatteverket (the Swedish Tax Agency), utgåva 2; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: superseded — the table records that its legal-basis sentence is stale while its structural statement still evidences the identifier).
- [Skatteverket, Teknisk beskrivning för digital ansökan om byråanstånd (SKV 270, utgåva 14, 2025-11-05), field table](https://www.skatteverket.se/download/18.16f588619a39f2c14a563/1762356529965/Digital-ansokan-byraanstand-SKV-270-utgava-14.pdf). «Personnummer/dödsbonummer/ samordningsnummer för den som byråanstånd söks, ska skrivas med inledande sekelsiffra, 20 för personer födda på 2000-talet, 19 för personer födda på 1900-talet, 18 för personer födda på 1800-talet, 161 för dödsbonummer, eller 163 för gemensamma distriktet, samt dagen i månaden > 60 för samordningsnummer.»
- folkbokföringslagen (1991:481) §18 for the personnummer, mirrored. «Folkbokföringslagen (1991:481) §18 governs the marker for the personnummer; SFS 2022:1697 and SKV 707 are **silent** on it for the samordningsnummer (old §18a folkbokföringslagen, its former home, is repealed by 2022:1698).»
- [Skatteverket, Navet XML structure v5.2, value domain of the field Tilldelat personnummer eller samordningsnummer; the +60 offset from Lag (2022:1697) om samordningsnummer, 2 kap. 8 §][source-5] — Skatteverket (Navet); Sveriges riksdag (Svensk författningssamling) for SFS 2022:1697, v5.2, 2025-09-10; SFS 2022:1697, in force 2023-09-01; retrieved 2026-07-23 (status: current). «Korrekt personnummer ÅÅÅÅMMDDNNNK **eller** Samordningsnummer ÅÅÅÅMMDDNNNK **där MM = 00 - 12, DD = 60 – 91**»
- Skatteverket, Navet XML structure v5.2, value domain of the field Tilldelat personnummer eller samordningsnummer — Skatteverket, v5.2, 2025-09-10.
- [Lag (2022:1697) om samordningsnummer, 2 kap. 8 §][source-5] — Sveriges riksdag, ändrad t.o.m. SFS 2026:1455. «Därefter anges ett tresiffrigt individnummer, som är udda för män och jämnt för kvinnor, samt en kontrollsiffra.»
- Skatteverket, Navet XML structure v5.2, value domain of the field Tilldelat personnummer eller samordningsnummer; reality gate: Skatteverket's published test coordination numbers — Skatteverket, v5.2, 2025-09-10.
- [Skatteverket, SKV 707 utgåva 2 — Samordningsnummer (algorithm and worked example 701063-2391, per se.samordningsnummer)][source-6] — Skatteverket (the Swedish Tax Agency), utgåva 2; retrieved 2026-07-23 from the DIGG / Sweden Connect mirror (status: superseded — the table records that its legal-basis sentence is stale while its structural statement still evidences the identifier). «Samordningsnummer består liksom personnummer av tio siffror.... Siffran för födelsedag ökas med talet 60 och en kontrollsiffra beräknas.»

### Limits of the evidence

- **UNSOURCED.** The acceptance of a `+` separator (read as one century older) and of `+`/`-` inside the 12-digit form (`se-samordningsnummer-separators`). SFS 2022:1697 2 kap. 8 § takes over only the storage and "närliggande dag" paragraphs of the personnummer rule, never the one that turns the separator into "+" at 100; Skatteverket's samordningsnummer page shows only "-"; SKV 270 utg. 14 tells filers to write the 12-digit form with no -/+ sign. Nothing permits or forbids either separator, so the relaxation is declared, not turned into a rejecting rule. **Open question.** A Skatteverket statement of the separators a samordningsnummer may carry.

- **UNSOURCED.** ACCEPTANCE: an individual number of 000 (`se-samordningsnummer-individnummer-000`). The statute (2 kap. 8 §), the förordning (2023:363), SKVFS 2023:6/2024:6, Skatteverket's samordningsnummer pages, Rättslig vägledning 2026.14, Navet's four descriptions and the OECD and DG TAXUD sheets give three digits and no range; the documents that state 001-999 for the samordningsnummer (SKV 707, SKV M 2010:3, prop. 1997/98:9) are withdrawn or historical. Cost: one value in 1,000 per birth time and sex. **Open question.** A current Skatteverket or statutory statement of the samordningsnummer's individual-number range.

- **UNSOURCED.** The year-granularity future birth date policy comparison on the administrative (non-calendar) branch (`se-samordningsnummer-future-year`). Navet publishes the field ranges (MM = 00-12, DD = 60-91) and nothing about how to resolve a number that carries no calendar date. Choosing the most recent non-future YEAR for those forms is a library policy, labelled as such. The branch itself is sourced (Navet) and reality-gated (192 of Skatteverket's 4,088 published test coordination numbers are not real dates). **Open question.** A Skatteverket statement of how an incomplete coordination-number date resolves.

### Issuance and scope

**Identifier `SE.SAMORDNINGSNUMMER` — samordningsnummer.**

- **Issuing authority:** Skatteverket (the Swedish Tax Agency)
- **English name:** Co-ordination number
- **Structure as published:** 10 digits, like a personnummer but with the day-of-birth digits increased by 60: 6-digit födelsetid (day +60), 3-digit individnummer (odd for men, even for women; the statute states no range — SKV 707's "001-999" is withdrawn), 1 kontrollsiffra

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`SE-SAMLAG`). «Ett samordningsnummer är en identitetsbeteckning för den som inte är eller har varit folkbokförd i Sverige.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`SE-OECD`). «In Sweden there are two kinds of TINs for natural persons.... 2. Co-ordination number (samordningsnummer) for persons who are not or have not been registered in the Swedish population records.».
- **Vat** — distinct identifier, not declared (`SE-MOMS`).
- **Company** — distinct identifier, not declared (`SE-OECD`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`SE-SKV707`). «Vilka myndigheter kan begära samordningsnummer?... Försäkringskassan — Registrering i socialförsäkringsregister hos försäkringskassan.».

### Sources

- [Sweden - Information on Tax Identification Numbers, Section I (Co-ordination number)][source-3]. Skatteverket / Sweden, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SE-OECD`. «A co-ordination number is a uniform identification number for natural persons who are not or have not been registered in the Swedish population records.... If a person liable to pay tax is allocated a co-ordination number, …»

- [Lag (2022:1697) om samordningsnummer, 1 kap. 1 §, 1 kap. 2 §, 2 kap. 8 §][source-5]. Sveriges riksdag (Svensk författningssamling). Current, accessed 2026-07-23. `SE-SAMLAG`. «Ett samordningsnummer är en identitetsbeteckning för den som inte är eller har varit folkbokförd i Sverige.... Samordningsnumret ska utgå från den enskildes födelsetid. Numret ska anges med sex siffror, två för året, …»

- [SKV 707 utgåva 2 — Samordningsnummer (Information på svenska och engelska)][source-6]. Skatteverket (the Swedish Tax Agency). Superseded (SKV 707 utgåva 2 cites 18 a § folkbokföringslagen as the legal basis. …), accessed 2026-07-23. `SE-SKV707`. Exact quotation unverified.

- [Momsregistreringsnummer (VAT-nummer) i EU-länderna][source-4]. Skatteverket (the Swedish Tax Agency). Current, accessed 2026-07-23. `SE-MOMS`. «Sverige SE 999999999999 12 siffror»

Skatteverket lists SKV 707 among withdrawn brochures. SKV M 2021:9 ended application of SKV M 2010:3 on 18 June 2021. Current legal guidance for samordningsnummer describes three individual digits, odd/even sex parity and one check digit; it does not extend the earlier 001–999 rule to all current numbers. [skatteverket.se](https://www.skatteverket.se/privat/etjansterochblanketter/broschyrenharblivitwebbsidor.4.2cf1b5cd163796a5c8b433c.html) · [Skatteverket legal guidance](https://www4.skatteverket.se/rattsligvagledning/edition/2026.14/391792.html) · [Skatteverket legal guidance](https://www4.skatteverket.se/rattsligvagledning/edition/2026.14/432720.html)

<a id="se-vat-provenance"></a>

## Swedish VAT (Momsnr)

`se.vat` · `Stdnum\SE\Vat`

12 national digits:10-digit Luhn core+01;ordinary organisation and personal-date cores remain accepted by parser.

**Generation.** Organisation-shaped nine-digit body,third digit 2..9,Luhn control, fixed 01 suffix.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'SE' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'SE' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation only the digits 0-9 may appear; an empty value or any other character -> InvalidFormat. **Sourced**.
- Length: exactly 12 digits after normalisation (a ten-digit organisation number plus the two-digit group number), else InvalidLength. **Sourced**.
- Group suffix: the last two digits must be 01, else InvalidFormat. **Sourced**.
- Checksum: standard Luhn (mod 10) over the first ten digits, whose last digit is the check digit; the 01 suffix is not part of the input — else InvalidChecksum. **Sourced**.

**Rule sources**

- [Skatteverket, 'Momsregistreringsnummer (VAT-nummer) i EU-länderna'; se.vat also cites the EU Commission's VAT-number-format tables][source-4] — Skatteverket (the Swedish Tax Agency), retrieved 2026-07-23 (status: current). «Sverige SE 999999999999 12 siffror... De två sista siffrorna är alltid 01.»
- [Skatteverket, 'Momsregistreringsnummer (VAT-nummer) i EU-länderna'][source-4] — Skatteverket (the Swedish Tax Agency), re-read 2026-11-05 (status: current). «De två sista siffrorna är alltid 01.»
- [BMF, UID-Konstruktionsregeln, November 2020, p.19](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf), exact VAT formula; the issuing-authority/documentary distinction is recorded under generation above. «SE – Schwedische UID»

### Issuance and scope

**Identifier `SE.MOMSNR` — momsregistreringsnummer.**

- **Issuing authority:** Skatteverket (the Swedish Tax Agency)
- **English name:** VAT registration number
- **Structure as published:** SE + 12 digits, of which the last two are always 01

**Uses in the registry**

The refreshed source describes VAT registration for both sole traders and
companies or associations. That holder coverage does not establish a holder's
identity from an arbitrary structurally valid input or a generated value.
The declared library facet remains `Kind::Vat`; no registry metadata changes.

- **Person** — VAT registration for sole traders uses the owner's ten-digit personnummer, not declared (`SE-MOMS-USE`). See the VAT-naming quotation in the generation source chain above; the following sentence expressly describes the sole-trader form.
- **Vat** — issued for this purpose, `Kind::Vat` declared (`SE-MOMS`). «Denna sida innehåller information om momsregistreringsnummer (VAT- nummer) i EU:s medlemsländer.» — and Skatteverket's regulation SKVFS 2024:9 § 2: «VAT-nummer: det registreringsnummer för mervärdesskatt som avses i artiklarna 214–216 i rådets direktiv 2006/112/EG».
- **Company** — VAT registration for companies and associations uses the ten-digit organisationsnummer, not declared (`SE-MOMS-USE`). See the VAT-naming quotation in the generation source chain above; the following sentences expressly describe the company/association form.

### Sources

- [Momsregistreringsnummer (VAT-nummer) i EU-länderna][source-4]. Skatteverket (the Swedish Tax Agency). Current, accessed 2026-07-23. `SE-MOMS`. «Sverige SE 999999999999 12 siffror... De två sista siffrorna är alltid 01.»

- [Köpa tjänster från andra EU-länder, “Vad är ett VAT-nummer?”](https://www.skatteverket.se/foretag/moms/kopavarorochtjanster/inkopfranandraeulander/kopatjansterfranandraeulander). Skatteverket (the Swedish Tax Agency). Current, accessed 2026-11-05. `SE-MOMS-USE`. VAT-naming quotation and the personnummer/organisationsnummer attachment are recorded under generation above.

- [SKVFS 2024:9, Skatteverkets föreskrifter om periodisk sammanställning, 2 §](https://www4.skatteverket.se/download/18.2fa4917f1919d10a7201b6c/1725273197991/SKVFS%202024_9.pdf) (the server refused automated reads; read from a web.archive.org copy; in force 2024-10-01). Skatteverket (binding regulation under skatteförfarandeförordningen 2011:1261). Not re-verified 2026-11-02 (Skatteverket's host answers automated reads with an anti-bot page; replacement not checked), accessed 2026-10-25. `SE-SKVFS-2024-9`. «VAT-nummer: det registreringsnummer för mervärdesskatt som avses i artiklarna 214–216 i rådets direktiv 2006/112/EG av den 28 november 2006 om ett gemensamt system för mervärdesskatt»

- [Sweden - Information on Tax Identification Numbers][source-3]. Skatteverket / Sweden, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `SE-OECD`. Exact quotation unverified.

### Related identifiers

- **`SE.ORGANISATIONSNUMMER` — organisationsnummer** (The Swedish authority that registers the legal person (per the Sweden country sheet); in practice Bolagsverket or Skatteverket). The authority issues it for: tax, company. ⚠ The quote behind company does not name the identifier. Sources: [Skatteverket / Sweden, via the OECD AEOI portal / European TIN Portal][source-3], [Skatteverket (the Swedish Tax Agency)][source-4].

Generation establishes the documented organisation-shaped structure and core
checksum only. It is not a personal-number/date generator, reserved-number
catalogue, non-allocation guarantee, proof of an existing company, or proof of
VAT registration. Its narrower third-digit selection is a generation choice;
the parser's wider accepted domain remains unchanged. The refreshed source
chain and its issuing-authority/documentary distinctions are recorded above.

Further source material: [XML-schema för åtagande, 2017-06-28, `OrganisationsnummerTYPE`](https://www.skatteverket.se/download/18.515a6be615c637b9aa49061/1498743902529/atagande_20170628.pdf) · [Skatteverket organisation-number guidance](https://www4.skatteverket.se/rattsligvagledning/edition/2026.12/326447.html)

<a id="se-orgnr-provenance"></a>

## Swedish organisationsnummer

`se.orgnr` · `Stdnum\SE\Orgnr`

- **Identity, width and control position — SOURCED.**
  [SFS 1974:174](https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/lag-1974174-om-identitetsbeteckning-for_sfs-1974-174/),
  issued 1974-04-19, current consolidated amendments through SFS 2019:851,
  §4: “Organisationsnummer består av tio siffror av vilka den sista är
  kontrollsiffra.” Section 5 gives Skatteverket supervision. The commencement was
  1975-07-01; its transitional exception concerns whether pre-existing registered
  partnerships/cooperatives needed an identifier, rather than a checksum waiver.
- **Third digit 2–9 — SOURCED.** Skatteverket's
  [current 2026.12 legal guidance](https://www4.skatteverket.se/rattsligvagledning/edition/2026.12/326447.html),
  *Numret består av tio siffror*, retains the same restriction as the supplied
  [2026.5 edition](https://www4.skatteverket.se/rattsligvagledning/edition/2026.5/326447.html):
  “Organisationsnummer består av tio siffror.” It then requires the third digit
  to be at least 2 to distinguish personal numbers. Direct legal-guidance fetches
  returned a WAF rejection; their indexed primary text was read. The directly
  fetched technical source below independently states the same identity/range.
- **Exact MOD10 calculation — SOURCED.** The actual
  [Skatteverket OCR calculator](https://www.skatteverket.se/privat/etjansterochblanketter/allaetjanster/oinloggadetjanster/ocrberakning.4.18e1b10334ebe8bc80005111.html)
  currently links [JavaScript v1.0.6](https://www.skatteverket.se/download/18.70685bee19c85dd5dd012f7/1772627452666/ocr-berakning.1.0.6.min.js),
  retrieved 2026-11-12; SHA256
  `0e539275e6787e7328af3baf288c6030b2973eb7e58199b73a156a19c39ccf0f`.
  `_getLongNumber` explicitly identifies an organisation core by its month-like
  positions>=20 and prepends 16. `_validateLongNumber` calls
  `_checkPersOrgControlDigit`, which excludes the first two presentation digits,
  multiplies the nine body digits by 2,1,2,1,2,1,2,1,2, sums decimal product digits,
  and compares the final digit with `(10−sum%10)%10`. This is the identity's
  control, distinct from `_calcLastOcrDigit`, which builds a payment reference.
  This is direct issuer technical implementation evidence, not importing a
  personal or VAT rule because it happens to resemble one. No source code from
  that bundle is distributed in this library.
- **Separate 16-prefixed presentation — SOURCED.** Skatteverket's
  [PISA field list v2](https://www.skatteverket.se/download/18.7eada0316ed67d728240c9/1708607929567/Pisa_faltlista_v2_0.pdf),
  document dated 2020-01-15, page 2, `AvsandareTYPE / Organisationsnummer`:
  “Organisationsnummer med sekelsiffra har tillförts två inledande fiktiva
  sekelsiffror (16) vilket gör totalt tolv siffror.” The declared pattern is
  `16[0-9]{2}[2-9][0-9]{7}`; schema validation does not calculate the control.
  Direct HTTP 200, last-modified 2024-02-22, retrieved 2026-11-12; PDF SHA256
  `61a6b03dfb54a2f8472010fba9acc2c793552dd8aeeb71b4d70675d6377ea47e`.
  The ten-digit canonical value retains zeros; the 16 prefix is presentation,
  never part of its Luhn calculation. Both six-four and sixteen-prefixed
  eight-four hyphen spellings are supported by the current calculator parser.
- **Company facet — SOURCED.** The law's §§1–3 and
  [Skatteverket's organisation page](https://www.skatteverket.se/foretag/drivaforetag/startaochregistrera/organisationsnummer.4.361dc8c15312eff6fd235d1.html)
  identify companies, associations, foundations and public organisations.
  `Kind::Company` is the broad entity/register purpose, not proof of incorporation
  or the holder's exact legal form. Bolagsverket's
  [organisation-number guidance](https://bolagsverket.se/foretag/organisationsnummer.1207.html),
  updated 2024-10-09, explicitly cautions against inferring the legal form from the
  prefix; no such getter or prefix whitelist is provided.

The [historical proposal 1974:56](https://data.riksdagen.se/dokument/FX0356),
8 March 1974, pages 9–10, explicitly discusses the organisation checksum using the
personal-number method. It is context, not a substitute for the direct current
issuer routine. Pages 19–21 also explain why rigid legal-form group codes were
unsuitable. SCB search results describing seven-digit bodies plus MOD10 were
read as **CFAR workplace identifiers**, and provide no Orgnr rule. Neither an
unrelated personal-number document nor the existing VAT algorithm supplies this
new type's authority evidence. The current
[Peppol R049](https://docs.peppol.eu/poacc/billing/3.0/rules/ubl-peppol/PEPPOL-COMMON-R049/)
(May 2026) identifies scheme 0007 as the Swedish organisation number and invokes
`checkSEOrgnr`; this is corroborating operational evidence, not national law.

**Parsing, generation and reality boundaries.**

The library accepts exact ASCII 10/6-4 and 16-prefixed12/8-4 forms, with only six
outer ASCII whitespace bytes tolerated; this envelope tolerance is library input
policy. A plus marker is reserved for personal-number age presentation and is
not accepted here. Other twelve-digit prefixes and VAT forms are refused.
`Raw` is canonical 10, `Separated` is 6-4, `Long` is 16+10, `Masked` hides all digits.
`getBody()`/`getCheckDigit()` return strings without inferred holder information.
Only checksum corroboration is claimed.

The independently qualified Faker draws nine digits using the existing portable
RNG, constrains the third to 2–9, and appends the exact issuer control. Its nine-draw
order and ignored clock are API contracts. It generates mathematical structures,
including zero-leading values, with no claim of assignment, uniqueness,
nonassignment, reservation, real-entity existence, registration or legal form.
No generated value is submitted to an authority.

Independent independent fixtures use a contribution table and exhaustive
control selection, plus a separately implemented mulberry32 reference. Synthetic
numerical congruences qualify the unit examples;
`tests/Reality/corpora/se-orgnr-issued.json` retains two directly fetched public
self-identification observations with exact URLs, times and response hashes.
The builder checks labelled identities, rather than treating a number echoed in
an error page as evidence. The ordinary offline replay covers these specimens.
They pass the rejecting rules within this bounded population; broader current,
historical and category-wide issued coverage remains an explicit open risk.
No public personal-number corpus or live VIES/registry query was introduced.

No competent historical checksum exception was established by these reviewed
sources; this is not proof that none exists. Pre-1975 registration references
are not silently padded or converted. Group allocation and register membership
remain unverified, and accepting every structurally conforming group prefix
can admit unallocated values. The taxpayer, sole-trader personal identity,
coordination identity and VAT context remain the separate existing types.
A technical checksum pass establishes no business status.

<a id="se-passport-provenance"></a>

## Swedish passport numbers: historical decimals and the 2022 lexical envelope

`se.passport` · `Stdnum\SE\Passport`

This profile covers **FORMAT_ONLY** national passport-number
contract. `Stdnum\SE\Passport` accepts eight ASCII decimal digits for the
previous generation, or nine uppercase ASCII alphanumeric characters for the
generation introduced on 1 January 2022. Every character, including leading
zeros, is preserved. Exact bare text is required; no case conversion, whitespace
trimming, separator removal, OCR repair or MRZ filler removal is performed.

The eight/nine-character transition is directly issuer-sourced. The complete
modern issuing alphabet, positional constraints and allocated series remain
**PARTIAL**: the nine-character parser is an explicitly broader lexical
envelope, not a claim that arbitrary alphanumeric strings are issued passport
numbers. No two-letter-prefix restriction is inferred from the specimen or a
competing validator. No national checksum, document class or date is inferred.
ICAO MRZ controls remain a separate TD3 contract.

The separately qualified **LEXICAL_ONLY** Faker samples the illustrated modern
`XA` plus seven decimal positions. It does not assert allocation of that family
or guarantee issuance, nonassignment, authenticity, uniqueness or holder status.

retrieval is not an effective date.

1. **Identifier, historical width and modern width/category — SOURCED.**
   Polismyndigheten's announcement, *Nya pass och nationella identitetskort den
   1 januari 2022*, published 17 November 2021 at 14:41, identifies both passport
   and national identity-card numbers explicitly: “Passnummer och
   identitetskortets nummer kommer istället för dagens åttasiffriga uppbyggnad
   att bestå av en alfanumerisk serie bestående av nio tecken.” The
   [original Police URL](https://polisen.se/aktuellt/nyheter/2021/november/nya-pass-och-nationella-identitetskort-den-1-januari-2022/)
   now returns HTTP 404. Its
   [4 December 2021 archived primary page](https://web.archive.org/web/20211204015548id_/https://polisen.se/aktuellt/nyheter/2021/november/nya-pass-och-nationella-identitetskort-den-1-januari-2022/)
   was acquired anonymously with HTTP 200: 63,870 bytes, SHA-256
   `a0719fbfe7dcb8b5fae335d161f3c5892cae1618bcc21182171b433fc0340318`.
   This is the issuer's actual archived statement, independently read rather
   than reconstructed from its syndicated copies. It states the transition
   from eight digits to a nine-character alphanumeric series, but does not
   enumerate a complete alphabet or positional grammar.

2. **Ordinary-passport applicability and generation — SOURCED.** The
   [current PRADO record SWE-AO-05001](https://www.consilium.europa.eu/prado/en/SWE-AO-05001/index.html)
   names `PASS`, category Passport, type ordinary document, issued to Swedish
   nationals, first issued 1 January 2022. The
   [previous ordinary record SWE-AO-04001](https://www.consilium.europa.eu/prado/en/SWE-AO-04001/index.html)
   gives 2 January 2012. These are model dates, not an allocation table or an
   inference about a particular number's issue/expiry date. The Police-owned
   [Svensk Polis article](https://tidningensvenskpolis.se/arkiv/hallarsida-artiklar/2021/nr-6-2021/nya-pass-med-unik-sakerhet/),
   published 7 February 2022, independently describes the 2022 rollout and
   separates Police passports from Foreign Ministry diplomatic/service
   passports and Migration Agency alien/convention documents. The contract is
   qualified for ordinary passports; it does not classify other documents from
   their numbers or promise complete earlier historical coverage.

3. **Published reference fixtures — SOURCED.** The current
   [Police passport-checking page](https://polisen.se/tjanster-tillstand/pass-och-nationellt-id-kort/giltiga-svenska-resehandlingar/kontroll-av-passnationellt-id-kort/)
   links both the
   [previous passport security sheet](https://polisen.se/52d0c99bb684866e203e44787c6d7959/contentassets/773823ae7ffd403abff84fbfce490661/kontroll-pass.pdf)
   and the
   [sheet valid from 1 January 2022](https://polisen.se/6d1763c8c5f100deaa40c14acccb5c27/contentassets/773823ae7ffd403abff84fbfce490661/hp2022-bilder-info.pdf).
   Both actual one-page PDFs were downloaded and rendered. The clearly marked
   illustrative specimens show passport-number fields `59000001` and
   `XA0000001`, respectively. The latter's separate MRZ control follows the
   nine-character field and is not appended to the national number. These are
   official illustrations, not real-holder records; only the minimal number
   fields are retained in fixtures. No specimen image or personal dataset is
   redistributed.

4. **Representation alphabet and complete allocation — CORROBORATED / UNSOURCED
   acceptance residuals (`se-passport-uppercase-alphabet` and
   `se-passport-alphabet-allocation`).** Printed uppercase
   ASCII is corroborated by the issuer specimens; the transition announcement
   says alphanumeric without publishing complete exclusions or positions.
   The parser accepts every `[A-Z0-9]{9}` string, including all-decimal,
   all-letter and all-zero shapes, alongside `[0-9]{8}`. This admits
   `36^9 + 10^8` distinct strings and unknown unallocated or otherwise
   unissuable modern series. No evidence proves that all 36 characters occur
   at every position, or that two initial letters and seven digits exhaust
   issuance. No unsupported positional, I/O, zero, prefix or checksum ban is
   imposed. The precise modern issuing grammar, complete earlier history and
   the corresponding false-positive/false-negative exposure remain open.
   Lowercase and Unicode input are outside this exact printed representation;
   no source-qualified equivalence transformation is claimed. The shared
   original-input bound precedes lexical inspection.

5. **Independent service evidence, not issuing law.** Inera's
   [SITHS eID Portal 4.1 announcement](https://www.inera.se/aktuellt/nyheter/version-4.1-av-siths-eid-portal-lanseras-i-slutet-av-maj),
   updated 6 May 2026, describes the manual identity-check form's number field:
   `Svenskt pass`, alphanumeric, 8–10 characters. That is a service input
   envelope covering several identification workflows. It establishes neither
   eight-character alphabetic passports nor ten-character passport issuance.
   Microsoft's
   [Sweden passport-number DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-sweden-passport-number),
   updated 19 August 2024, describes eight consecutive digits and no checksum;
   it corroborates the historical numeric family and does not override the
   issuer's 2022 transition. No national checksum is inferred from either
   detector or the MRZ.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

Generation is **LEXICAL_ONLY**: fixed `XA` plus exactly seven independent decimal
draws follows the current issuer's illustrative shape. The prefix and numeric
tail are **CORROBORATED** as a modern lexical subset, not sourced as a complete
allocated family; `XA` is not claimed reserved for tests or available for
assignment. It samples `10^7` strings and may coincide with real passport
numbers. No allocation, issuance, unissued status, fictional holder, authenticity,
identity, uniqueness, travel entitlement, expiry or current status follows.

The established portable RNG supplies the seven draws. Explicit seeds preserve
global MT; a null seed uses the existing one-global-seed draw. Signed, wrapped
and integer-extreme seeds have independent anchors. The optional clock is
ignored, including hostile/extreme values; no retries, lookups or separate MRZ
check digit are involved.

**Sensitive contract and pinned-library comparison.**

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. TD3 and shared core remain
unchanged.

<a id="se-postnummer-provenance"></a>

## Swedish postnummer

`se.postnummer` · `Stdnum\SE\Postnummer`

**SOURCED structural validator and lexical Faker.** The UPU Sweden sheet identifies the “Postcode” as “5 digits to left of the locality name, with a space between 3rd and 4th digits”. It prints 123 45, 111 81 and 120 35. Accept the five ASCII digits or a single ASCII space after digit three. Store five digits and print them as three plus two. No international prefix or locality is part of the field. [UPU, Sweden (November 2024)](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sweEn.pdf)

**First position and changing allocations.** Postnummerrådet's operator guide dates the system to 1968. Section 2 says “Postnummerområdena är numrerade från 10 till 98” and identifies the area as the first two digits. This excludes initial zero. It also expressly describes 32, 48, 49 **and 99** as unused *at the time*. Their assignment status is date-dependent. The structural parser therefore accepts these four area patterns. The last three digits describe different things for different places and services, including PO boxes and reply mail. The guide gives 207 01 and 207 99 for return packages. No general last-digit restriction or historical local directory is enforced. [Postnummerrådet, §§1–4, hosted by PostNord](https://shop-prod.postnord.com/siteassets/pdf/faktablad/postnummersystemet-i-sverige-171213.pdf)

**Generation and verification.** The Faker draws one five-digit decimal string from 10000–98999, the documented operational numbering range. It can produce unassigned combinations, including in areas unused at publication. The parser makes no claim about postal town, delivery route or present assignment. A country-specific query in PostNord's directory answers a distinct question. [PostNord postcode search](https://www.postnord.se/vara-verktyg/sok-postnummer/)

Python 2.2 accepts a country designator, misplaced and extra spaces, hyphens and full-width digits in the comparative specimens. [Source-adjudicated oracle observations](../../tests/Oracle/fixtures/se-postnummer.json)

[source-1]: https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/folkbokforingslag-1991481_sfs-1991-481/
[source-2]: https://docs.swedenconnect.se/technical-framework/mirror/skv/skv704-8.pdf
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/sweden-tin.pdf
[source-4]: https://www.skatteverket.se/foretag/moms/saljavarorochtjanster/forsaljningtillandraeulander/kontrolleramomsregistreringsnummervatnummer/momsregistreringsnummer.4.18e1b10334ebe8bc80002649.html
[source-5]: https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/lag-20221697-om-samordningsnummer_sfs-2022-1697/
[source-6]: https://docs.swedenconnect.se/technical-framework/mirror/skv/skv707-2.pdf
