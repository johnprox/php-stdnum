# Norway

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Norwegian D-nummer structure, extended series and controls](#no-d-nummer-provenance)
- [Norwegian domestic account number (kontonummer)](#no-kontonummer-provenance)
- [Norwegian fødselsnummer structural policy and formation](#no-fodselsnummer-provenance)
- [Norwegian MVA contextual identifier](#no-vat-provenance)
- [Norwegian ordinary passport numbers: bounded 2020 envelope](#no-passport-provenance)
- [Norwegian organisasjonsnummer](#no-organisasjonsnummer-provenance)
- [Norwegian postnummer](#no-postnummer-provenance)

<a id="no-d-nummer-provenance"></a>

## Norwegian D-nummer structure, extended series and controls

`no.d_nummer` · `Stdnum\NO\DNummer`

**Encoded fields.** `dateCode(): string` reads DDMMYY under both checksum
policies, removing the day offset (“det første tallet er økt med 4”, UDI).
An administrative day and month can appear here. No century, actual birth
date or corresponding fødselsnummer is inferred. [Skatteetaten’s D-number guidance](https://www.skatteetaten.no/person/folkeregister/identitetsnummer-og-elektronisk-id/d-nummer/) calls positions 7–9 “individnummer” and the final two “kontrollsiffer”. `individualNumber(): string` and `checkDigits(): string` return those fields under either policy. The 2032 transition prevents a general century or sex reading.

Issuer rules and synthetic tests qualify the structural checks. No holder-register check establishes their coverage across all issued D-numbers.

| Rule / facet | Exact competent source and period | Grade / limitation |
| --- | --- | --- |
| Eleven-digit D-number identity and +4 first-day-digit encoding | UDI D-number page; Skatteetaten D-number page; exact identity quotation above; retrieved 2026-11-08 | SOURCED; unchanged canonical digits, no fødselsnummer conversion. |
| Administrative substitute dates and separate actual register birth data | UDI and Skatteetaten D-number guidance | SOURCED; no actual birth-date getter. |
| Expanded individual series and changed year inference | Skatteetaten 2021 expansion table and follow-up production-date notice confirming 2021-11-16 | SOURCED period-specific extension; no old two-band global restriction. |
| Historical and 2032 checksum constants, residues and orientation | Skatteetaten 2032 specification and exact Java/JavaScript source versions in no.fodselsnummer | SOURCED; controls computed over original D-day digits. |
| New assignments from 2032 regardless of birth year, gender/century limits | Same issuer specification explicitly covering both identifiers | SOURCED; no assignment-date inference or wall-clock switch. |
| Numeric calendar projection, YY00 leap and refusal of rollover | Exact issuer JavaScript source 39725c5/published 851f883 | SOURCED structural convention; not an inferred birth century. |
| +80 synthetic months require explicit test context | 2021 issuer examples, test documentation and issuer source synthetic flag | SOURCED distinction; these ordinary native types refuse test-only months. |
| Person and Tax purposes | Issuer D-number guidance, law§2-2 and tax-card guidance | SOURCED purposes; no per-value eligibility or tax-status determination. |
| Inactivation is external administrative status | Skatteetaten D-number page and handbook regulation§2-2-2 | SOURCED separation; no clock-based structural expiration. |
| Strict ASCII, reason order, bounded exceptions and mask | Explicit library interface/privacy policy, InputBound/Mask and Privacy and disclosure | Library policy; no hidden normalization or unmasked diagnostic expansion. |
| Bounded ordinary-month structural Faker | Sourced components/control equations plus the native generation scope | SOURCED formation; allocation, reservation, uniqueness and non-assignment unqualified. |

No source gap is filled by guessed weights, range tables, demographic inference
or claims that arithmetic proves allocation. All prior provenance/source rows,
43 offline corpora and 29 EU VIES files remain outside this change. Neither
Norwegian personal identifier is a national VAT identifier or VIES participant.

[UDI's D-number guidance](https://www.udi.no/ord-og-begreper/d-nummer/)
states: “D-nummeret består av 11 tall.” It names Skatteetaten as the assigning
authority and distinguishes D-number from fødselsnummer and UDI's DUF number.
The first digit of the day is increased by four. An administrative registration
day/month can replace the actual birth day/month when the corresponding pool is
unavailable; actual birth data remains in separate register fields.

[Skatteetaten's D-number guidance](https://www.skatteetaten.no/person/folkeregister/identitetsnummer-og-elektronisk-id/d-nummer/)
and [Folkeregisterhåndboken 2025 §2-2](https://www.skatteetaten.no/rettskilder/type/handboker/folkeregisterhandboken/gjeldende/kapittel2-registreringspliktige-personer-identifikasjonsnummer/ID-2-2.001/)
qualify the exact personal identifier and issuing register. Five-year inactivation
is administrative status, not a structural invalidity. The library does not infer
an allocation date, expire a value by wall clock, or query the register.

The original [D-series expansion announcement](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/utvidelse-av-d-nummerserien/)
identifies its subject as increasing “kapasiteten på individnumrene for
D-nummerpopulasjonen.” It describes reusing capacity from older individual-number
year bands and explicitly warns consumers that previous year inference must
change. The [update](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/utvidelse-av-d-nummerserien-oppdatering/)
refers to the original 24 June 2021 announcement and postpones production to week
46. The [production-date notice](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/utvidelse-av-d-nummerserien-produksjonsdato/)
refers to announcements of 24 June and 9 August 2021 and confirms Tuesday
16 November 2021 as the production date. This is issuer rollout evidence,
not a real-person allocation corpus.

The [2032 technical specification](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/nytt-fodselsnummer-fra-2032/)
explicitly covers both D-numbers and fødselsnummer. Exact identity quotation,
public source versions, blob/digest correspondence and Java/JavaScript differences
are recorded in no.fodselsnummer. The same repository snapshot
`3d0318ee0876268e9930dd26dd29917db4305588` was read on 8 November 2026. None of
these personal rules comes from the Brønnøysund organisation-number formula.

Person and Tax are source-qualified purpose facets. Skatteetaten names personal
identity use and its own D-number requisition for tax-liable persons. The official
[work/tax-card guidance](https://www.skatteetaten.no/person/til-fra-norge/til/jobbe/skattekort/)
uses D-number or fødselsnummer for that tax-administration process. The digits
prove none of those holder conditions.

Generation guarantees a date-related numeric component and two legacy-compatible
controls. It does not promise real-world allocation eligibility, assignment or
non-assignment, a fictional holder, a reserved test range, uniqueness, identity,
actual birth date, sex, residence, citizenship or status. Ordinary-month generated
specimens can coincide with real identifiers and are not represented as issuer
synthetic-register records. [Issuer test guidance](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/test-for-konsumenter/)
and its [structural validator explanation](https://www.skatteetaten.no/deling/folkeregisteret/pid/validering/)
keep those concepts distinct.

<a id="no-kontonummer-provenance"></a>

## Norwegian domestic account number (kontonummer)

`no.kontonummer` · `Stdnum\NO\Kontonummer`

**Domestic fields.** `bankRegisterNumber(): string` returns the four bank digits,
`accountSeries(): string` the two series digits and `individualNumber(): string`
the next four digits. Each retains leading zeros. `terminalDigit(): string`
returns position 11 in the [Bits account number layout][source-1], including
for settlement accounts with bank-specific processing. `checkDigit(): ?string`
returns the ordinary final digit, including `'0'`, or null for series `00`.
[SEB Telepay §8.1][source-2] states “The verification described below does not
apply to account groups 00”.

`seriesType(): Stdnum\NO\AccountSeries` applies the [Bits v1.0][source-1]
BBAN restrictions of 11 October 2024. The cases are `Settlement` for `00`,
`Ordinary` for `01`–`89` and `Internal` for `90`–`99`.
For example, `Kontonummer::parse('0193.90.06253')->seriesType()` returns
`AccountSeries::Internal`. This describes the reserved series only.
Neither the series nor the bank digits establish an account's actual use.

**PARTIAL.** Bits AS's *Standard for Account Number in the Norwegian Banking Community*, v1.0, 11 October 2024, defines the domestic BBAN. The Bank facet covers domestic account numbers, including special series. The Norwegian IBAN contains the BBAN after its country and international control positions. [Bits AS, Standard for Account Number][source-1]

- **Eleven decimal positions.** **SOURCED.** SEB's Telepay technical description §8.1.1 states “All account numbers are 11 digits long, including the control digit.” Bits v1.0 identifies a four-digit bank register number, two-digit series, four-digit individual field and one control. The dotted 4.2.5 and compact forms preserve all digits. Other punctuation and an IBAN prefix fail. The present profile leaves earlier non-BBAN payment references outside scope. [SEB Telepay, §8.1.1][source-2], [Bits v1.0][source-1].

- **Nonzero series.** **SOURCED.** SEB §8.1.1 and Bits specify modulo 11. The last digit makes the sum of the eleven digits weighted 5, 4, 3, 2, 7, 6, 5, 4, 3, 2, 1 divisible by eleven. A body with residue zero takes check zero. A body with residue one has no decimal check. Other transcription errors can collide. SEB's example independently confirms the calculation. [SEB §8.1][source-2].

- **Settlement series 00.** **SOURCED** for the exception. SEB §8.1 exempts group 00 from ordinary verification; Bits identifies special settlement processing. The default admits these numbers by grammar and can accept an incorrect settlement account. Detection credits a checksum for nonzero series and grants only format confidence to series 00. **UNSOURCED** for a universal alternate control after checking both technical specifications. [SEB §8.1][source-2], [Bits v1.0][source-1].

- **Internal series 90–99.** **SOURCED** for reserved use and retention in the grammar. SEB specifies the ordinary modulo check for all groups except 00. Bits describes additional institution-specific controls for internal accounts. They do not justify a rejection based solely on the series. No register membership, product or holder-type inference is made. [SEB §8.1][source-2], [Bits v1.0][source-1].

SEB's fictional example and synthetic controls covering leading zeros, all ten terminal digits and settlement/internal series exercise the rule. No live bank or personal lookup was performed. Allocation, ownership and payment eligibility remain unverified. String conversion and JSON return canonical text. Select the masked format for display. The standards reviewed provide no reserved test allocation. Bits marks its document TLP:GREEN. Its original stays private and its figures, example and prose are excluded from the distributed package.

The Faker fixes the bank field to 1234 from SEB’s illustration and constructs ordinary series 01–89 with a four-digit individual field and the standard modulo-11 control. Residue zero takes control zero. At residue one the final individual digit moves up by one, or down from nine to eight, before the control is recomputed. Its weight of two guarantees a decimal control in one step. Settlement and internal accounts stay outside this fixture population. The published example prefix provides no assurance about routing, ownership or nonassignment.

<a id="no-fodselsnummer-provenance"></a>

## Norwegian fødselsnummer structural policy and formation

`no.fodselsnummer` · `Stdnum\NO\Fodselsnummer`

**Encoded fields.** `dateCode(): string` reads the DDMMYY field under both
checksum policies. Skatteetaten explicitly qualifies the ordinary reading
(“I de fleste tilfellene viser de 6 første sifrene fødselsdatoen din”).
An administrative day and month may replace the actual ones. Neither the
century nor the assignment period follows from this field. [Skatteetaten’s fødselsnummer guidance](https://www.skatteetaten.no/person/folkeregister/identitetsnummer-og-elektronisk-id/fodselsnummer/) calls positions 7–9 “individnummer” and the final two “kontrollsiffer”. `individualNumber(): string` and `checkDigits(): string` return those fields under either policy. The 2032 transition prevents a general century or sex reading.

The checks implement the documented formation rules. No personal-register check establishes that every issued fødselsnummer passes them.

| Rule / facet | Exact source and period | Grade / limitation |
| --- | --- | --- |
| Eleven-digit fødselsnummer identity, date-related first six positions and administrative substitution | Skatteetaten fødselsnummer page and Folkeregisterhåndboken 2025 §2-2; identity quotation above; retrieved 2026-11-08 | SOURCED; no unconditional actual birth-date inference. |
| Original first/second control orientation, weights, modulus, zero and unusable ten | Skatteetaten 2032 technical specification, old-equation clauses; inspected issuer Java/JavaScript versions above | SOURCED; Norwegian company-number weights do not apply. |
| Four expanded first-control candidates and definite second control | Same specification, expanded equations and worked examples | SOURCED for new assignments from 2032; no issuance assertion before or after that date. |
| Parallel old/new reading, assignment-date applicability, gender/century limitations | Same issuer 2032 specification, both identifier classes explicitly named | SOURCED; no selection by year digits or wall clock. |
| Gregorian numeric components, year projection and YY00 leap handling | Issuer JavaScript `erDatoGyldig`/`erSkuddaar`, source 39725c5, published 851f883 | SOURCED structural projection, not recovered birth century; SMART Java caveat retained. |
| Person and Tax purpose facets | Skatteetaten identity guidance, law §2-2 and official work/tax-card guidance | SOURCED purposes; no per-value identity, eligibility, residence or fiscal-status certification. |
| Synthetic +80 test months are distinct | Issuer test documentation, 2021 D-series examples and explicit synthetic flag in issuer source | SOURCED distinction; ordinary native types refuse test-only months. |
| ASCII identity, native reasons, 128-byte bound and masked output | Explicit library API/privacy policy, existing InputBound/Mask and Privacy and disclosure | Library policy; no unsourced allocation restriction. |
| Structural generation domain and finite search | Sourced equations/calendar projection plus the structural generation policy | SOURCED formation; issuance, non-issuance, reservation and uniqueness remain unqualified. |

All arithmetic/component constants have the competent issuer sources above. No
missing source is concealed behind an invented allocation ban. The union policy's
broader acceptance compared with a historical allocation checker is deliberate:
new assignments can reuse previously unavailable individual/year combinations.
This costs the ability to distinguish an unallocated mathematical specimen from
an issued number, which offline structure cannot supply. Existing provenance rows,
other national rules and all real-number/VIES corpora remain unchanged.

[Skatteetaten's fødselsnummer guidance](https://www.skatteetaten.no/person/folkeregister/identitetsnummer-og-elektronisk-id/fodselsnummer/)
names the subject: “Et fødselsnummer består av elleve siffer.” Folkeregisteret
assigns this national identity number. The page distinguishes the six date-related
positions, three individual digits and two controls; personnummer denotes the last
five positions, rather than the entire identifier. The first six positions can
contain an administrative substitute date, so they do not establish the holder's
actual date of birth.

[Folkeregisterhåndboken 2025, law §2-2](https://www.skatteetaten.no/rettskilder/type/handboker/folkeregisterhandboken/gjeldende/kapittel2-registreringspliktige-personer-identifikasjonsnummer/ID-2-2.001/)
and [regulation §§2-2-1 and 2-2-2](https://www.skatteetaten.no/rettskilder/type/handboker/folkeregisterhandboken/gjeldende/kapittel2-registreringspliktige-personer-identifikasjonsnummer/ID-2-2.001/ID-2-2.006/)
name fødselsnummer and d-nummer separately. The handbook supplies administrative
identity and historical allocation context, not a reason to reinterpret the two
identifiers as one PHP type. Its old individual/year tables cannot qualify all new
assignments under the separate 2032 technical contract.

[The issuer's 2032 specification](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/nytt-fodselsnummer-fra-2032/)
explicitly names both identifier classes: “Nytt fødselsnummer og d-nummer vil
fremdeles ha elleve sifre.” It publishes the old and new equations, worked examples,
and the downloadable Java and JavaScript sources. These are competent issuer
technical rules for the same eleven-digit population identifiers, rather than
Norwegian organisation-number arithmetic.

The retrieved public repository revision is
[`3d0318ee0876268e9930dd26dd29917db4305588`](https://github.com/Skatteetaten/folkeregisteret-api-dokumentasjon/tree/3d0318ee0876268e9930dd26dd29917db4305588),
committed 2026-11-06 12:15:43 UTC. The exact source versions inspected are:

- [Java source](https://github.com/Skatteetaten/folkeregisteret-api-dokumentasjon/blob/3d0318ee0876268e9930dd26dd29917db4305588/src/dokumenter/foedselsEllerDNummerValidator.java):
  source revision `0998442521131341a9397f664b0a1b34ecf70e70`, 2025-03-28
  11:57:21 UTC; published `docs/` revision `7b1c1f6a86d47e6d08304951a71af81d68b1b695`,
  2025-03-28 11:58:31 UTC. Blob `5cb3810047b891fc7d122d64338888ee22fadd6d`;
  SHA256 `6d6157d6f127a77007a366a22101f6d5ca7888c0e916bcd8e240c8762f4888a3`.
- [JavaScript source](https://github.com/Skatteetaten/folkeregisteret-api-dokumentasjon/blob/3d0318ee0876268e9930dd26dd29917db4305588/src/dokumenter/foedselsEllerDNummerValidator.js):
  source revision `39725c5ac2ec13042da485bb33f87100add7f401`, 2026-10-22
  13:06:17 UTC; published `docs/` revision `851f88349a752f4d124df5603bb919614160848c`,
  2026-11-06 10:52:13 UTC. Blob `8e05cdc82a026e2e82ba2cfebcbe7c15e2da37c1`;
  SHA256 `20f64d8b8fb643b057ce4ec3fdb4d00d0716ff4c6a44a7a2f89a7b610ad2fc24`.

No birth date, sex, century, age, residence, nationality, citizenship,
assignment date or status is returned. Historical
parity conventions cannot establish gender for a new 2032 assignment. The individual
part cannot reliably establish century; administrative date substitution also
prevents unconditional birth-date inference. Detection credits checksum only.
Person and Tax describe official identification purposes: the issuer's
[work/tax-card guidance](https://www.skatteetaten.no/person/til-fra-norge/til/jobbe/skattekort/)
requires a Norwegian identity number, including fødselsnummer or d-nummer, for this
tax administration. The facets do not establish a particular holder's tax status.

The issuer's [test-environment explanation](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/test-for-konsumenter/)
and [public structural validator explanation](https://www.skatteetaten.no/deling/folkeregisteret/pid/validering/)
distinguish synthetic test identifiers from ordinary formation and structural
checks from existence in Folkeregisteret. Test-only month +80 is refused here;
there is no implicit synthetic mode. The Faker's ordinary-month structural
specimens are not claimed to be official synthetic-register test identifiers.
No generated value is submitted to a government endpoint.

<a id="no-vat-provenance"></a>

## Norwegian MVA contextual identifier

`no.vat` · `Stdnum\NO\Vat`

| Rule or policy | Grade | Exact source / scope |
| --- | --- | --- |
| VAT numeric identity is the organisation number | SOURCED | Brreg's explicit mva-nummer/organisasjonsnummer sentence above |
| Nine digits and last-digit control | SOURCED | Brreg technical composition, attached by that identity |
| Weights, complement, residue zero and unusable residue one | SOURCED | Brreg worked table and modulus section; directional discrepancy retained |
| MVA after the organisation number | SOURCED | Current Enhetsregisterloven §7-2, bookkeeping §5-1-2(2), Altinn |
| Optional foreign-correspondence NO | SOURCED | Altinn document guidance |
| Optional explanatory `(VAT)`, VAT alone refused | SOURCED | Skattedirektoratet 2006 interpretation, repeated in 2025 handbook |
| Positive corporate observation qualification and timestamp | SOURCED | Actual Brreg public records, API field definition, NLOD 2.0 |

Library policies are separate from evidence grades:

| Policy | Rationale / contract |
| --- | --- |
| Mandatory input marker, twelve-character canonical, normalization and native formats | Explicit contextual API domain; not an allocation law |
| Input bound, reasons, masking and exception retention | Shared core contracts, Privacy and disclosure / Validation and typed failures |
| Structural Faker forwarding and no registration guarantee | Brreg identity and sourced forward equation; existing generation convention |

**Facet.** Vat only: a contextual document spelling, with checksum corroboration
only. It does not infer holder identity, incorporation, legal form, sex, dates,
issuance, current registration or eligibility to charge VAT. No Person/Company/Tax
facet is imported from the underlying identity or observation's corporate selection.

**Historical neighbour.** [KMVA 5045](https://www.skatteetaten.no/en/rettskilder/type/vedtak/klagenemnda-for-merverdiavgift/kmva-5045/)
(decision 2003-12-08, published 2013-01-23) describes the former eight-digit VAT
registration number and the 1995 document transition. Enhetsregister law commencement
1995-03-01 and the document rule from 1995-09-01 are distinct events. They do not
establish complete legacy issuance, conversion or grandfathering. Eight-digit VAT
identifiers remain a declared historical coverage gap; this modern type does not
pad or convert them and makes no assertion that all historical eight-digit use was invalid.

**Other neighbours.** The organisation type remains separate with unchanged
semantics. Fødselsnummer, D-nummer and other personal/administrative references
remain source-blocked in their existing inventory rows, including the 2032 controls.
No current/historical personal formation is borrowed. The registration-unit
[handbook §2-2.2](https://www.skatteetaten.no/rettskilder/type/handboker/merverdiavgiftshandboken/gjeldende/M-2/M-2-2/M-2-2.2/)
covers broader units than AS/ASA; corporate acquisition limits do not narrow parsing.

**Acceptance cost and open limits.** Every representable checksum-valid core is
accepted with MVA, including leading/all zeros and unallocated or deregistered
numbers. The marker is supplied context and cannot establish truthful registration.
No arbitrary allocation ban is invented. Complete registration intervals, historical
eight-digit formation/conversion and guaranteed reserved or registered generation
remain outside this API. The four corporate observations cannot establish every
holder form, history or control branch. No source grade is promoted by parser tests.

Brønnøysundregistrene explicitly attaches the numeric identity:
“Hvis du er registrert i Merverdiavgiftsregisteret, er mva-nummeret ditt det samme
som organisasjonsnummeret ditt.” Its [organisation-number publication](https://www.brreg.no/om-oss/registrene-vare/om-enhetsregisteret/organisasjonsnummeret/)
(updated 2023-12-13, reread 2026-11-08) therefore sources this number's nine-digit
core and control calculation, rather than a different Norwegian identifier.
The register is Enhetsregisteret; VAT registration itself belongs to Skatteetaten.

The current [Enhetsregisterloven, LOV-2025-06-20-105](https://lovdata.no/dokument/NL/lov/2025-06-20-105)
§6-2 provides organisation-number allocation. Section 7-2 requires the registered
entity's sales documents to carry “bokstavene MVA plassert bak organisasjonsnummeret”.
Section 13-1 and [FOR-2025-06-20-1094](https://lovdata.no/dokument/LTI/forskrift/2025-06-20-1094)
commence these provisions on 2026-01-01. The exceptions do not defer §§6-2/7-2.
These are the applicable citations; the handbook's older §23 reference is historical.

The current [Bokføringsforskriften, FOR-2004-12-01-1558](https://lovdata.no/dokument/SF/forskrift/2004-12-01-1558)
§5-1-2(2) identifies the seller by the organisation number allocated under §6-2
and requires MVA for registered sellers. [FOR-2026-09-29-1933](https://lovdata.no/dokument/LTI/forskrift/2026-09-29-1933)
updates that statutory reference immediately; its separate purchaser-sentence
changes commence on 2028-01-01 and are not applied here. Full public legal texts
were retrieved directly on 2026-11-08 after the web reader returned HTTP 405.

[Altinn's document guidance](https://info.altinn.no/starte-og-drive/drive-bedrift/juridiske-og-regulatoriske-krav/krav-til-informasjon-om-foretaket-pa-nettsider-og-forretningsdokumenter)
(updated 17.03.2026) says “skal bokstavene MVA stå bak organisasjonsnummeret”,
recommends NO for correspondence abroad and describes three-digit grouping.
[Skattedirektoratet's English-invoice interpretation](https://www.skatteetaten.no/rettskilder/type/uttalelser/prinsipputtalelser/salgsdokumentets-innhold--merverdiavgift/)
(page publication 24.09.2006; the handbook cites 25 September) requires MVA even
on foreign-language documents and permits “MVA (VAT)”. VAT alone is not its replacement.
The [VAT handbook §15-10.2](https://www.skatteetaten.no/rettskilder/type/handboker/merverdiavgiftshandboken/gjeldende/M-15/M-15-10/M-15-10.2/)
repeats that interpretation; the retrieved current link is the 2025 edition.

The [Brreg English formation page](https://www.brreg.no/en/about-us-2/our-registers/about-the-central-coordinating-register-for-legal-entities-ccr/about-the-organisation-number/)
(updated 2024-08-02) and Norwegian worked table fix left-to-right weights
3,2,7,6,5,4,3,2. The sum modulo 11 gives control 0 for residue 0, no decimal
control for residue 1, and 11 minus the residue otherwise. The worked table's
body 12345678 has sum 138, residue 6 and control 5. The later directional prose
contradicts the table; no.organisasjonsnummer records the discrepancy. The existing
`NO\Internal\OrganisationCheckDigit` is reused without modification.

[Brreg's API documentation](https://data.brreg.no/enhetsregisteret/api/dokumentasjon/no/index.html#tag/Enheter)
defines `registrertIMvaregisteret` as whether the entity is registered in the VAT
register. Its [service description](https://www.brreg.no/bruke-data-fra-bronnoysundregistrene/apne-data/beskrivelse-av-tjenesten-data-fra-enhetsregisteret/)
describes direct register reads and information exchange with Skatteetaten.
The bounded corpus retains four actual corporate AS/ASA observations, strict
boolean true status, organisation strings, official source URLs, UTC observation
times and acquisition qualifications. MVA is a derived notation, not an invoice
returned by the API. The committed bounded builder validates selection and projection.

The [English API documentation](https://data.brreg.no/enhetsregisteret/api/dokumentasjon/en/index.html)
assigns [NLOD 2.0](https://data.norge.no/nlod/no/2.0). Attribution: contains data
from Brønnøysundregistrene under NLOD 2.0; filtered, projected and supplemented
with MVA notation. No endorsement is implied. The capture excludes addresses,
roles, contact details and sole traders. The 40-number organisation corpus is not
automatically VAT evidence. All four positive VAT observations happen to share
residue nine, so unit vectors independently cover other control branches.

This is bounded issued-example evidence at the stated observation times, not a population-wide
no-false-negative proof. Status can change without changing the number. The
[deregistration guidance](https://www.skatteetaten.no/nn/bedrift-og-organisasjon/avgifter/mva/registrere-endre-og-slette-i-mva-registeret/?pageid=310763)
expressly preserves the organisation number on leaving the VAT register. A marked
valid core remains structurally accepted even if authority status is false.

<a id="no-passport-provenance"></a>

## Norwegian ordinary passport numbers: bounded 2020 envelope

`no.passport` · `Stdnum\NO\Passport`

Coverage is **PARTIAL**, FORMAT_ONLY contract for the ordinary
2020 generation and the independently documented lexical relaxation in its
middle positions: `C[A-Z0-9]{2}[0-9]{6}`. The composite envelope is
CORROBORATED; its individual source claims are separated below. It is neither
an exhaustive 2026 allocation rule nor complete Norwegian passport history.
`Stdnum\NO\Passport` preserves all nine characters and significant zeros.

The separately qualified LEXICAL_ONLY Faker uses fixed `CCC` plus six decimal
draws, a deliberately bounded subset independently illustrated by the Police.
No assignment, nonassignment, reservation, uniqueness, fictional holder or usable
document is promised.

Public authority material was inspected on 13 November 2026 without any holder
dataset or passport/status query.

1. **Ordinary identifier, 2020 width and decimal tail — SOURCED.**
   [PRADO NOR-AO-06001](https://www.consilium.europa.eu/prado/en/NOR-AO-06001/index.html)
   identifies *Pass_Pássa_Passport*, ordinary passport issued to Norwegian
   nationals, first issued 19 October 2020. Its inside-front-cover numbering
   explicitly gives “Composition: AAANNNNNN”. The
   [PRADO glossary](https://www.consilium.europa.eu/prado/en/prado-glossary/prado-glossary.pdf)
   distinguishes a letter position, a digit position and a random letter/digit
   position. Thus the documented letter branch has nine characters with six
   final digits. This is a national serial, separate from the eleven-digit
   fødselsnummer, the CAN, a PRADO model reference and an MRZ check digit.

2. **Ordinary prefix and middle positions — SOURCED issuer description;
   composite extension CORROBORATED
   (`no-passport-historical-envelope`).** The Norwegian Police's
   [control guide at its October 2020 URL](https://www.politiet.no/globalassets/tjenester-admin/pass-og-id-kort/control-guide-norwegian-passports-oct-19-2020.pdf)
   explicitly identifies ordinary passports with document numbers beginning C.
   It says the next two characters can be letters or digits, depending on
   version and batch. Emergency K and the FG/FH/FJ/FL/FK document classes are
   separately named; none is accepted as an ordinary passport prefix.
   The downloaded guide's metadata is dated August 2026, so the URL alone is
   not asserted to prove a publication date. Its page 6 ordinary SPECIMEN,
   visually read from the actual PDF, has number `CCC002251` and an April 2020
   specimen issue date. The qualified envelope combines the issuer's broader
   middle-position statement with PRADO's complete 2020 composition. Applying
   the same nine-character/six-final-digit envelope to its mixed middle branch
   is CORROBORATED, not an invented claim that PRADO itself says R rather than A.
   Uppercase ASCII is the bounded machine-readable representation; no complete
   national letter-allocation alphabet is asserted.

3. **2026 model and exact limit.** The actual
   [2026 Norwegian Police control guide](https://edit.politiet.no/globalassets/tjenester-admin/pass-og-id-kort/kontrollveileder-norske-pass-fra-20-jan-2026.pdf)
   identifies documents issued from 20 January 2026. Page 2 retains the C
   ordinary prefix and says the following two characters can be letters/digits.
   Page 6's independently viewed ordinary SPECIMEN `CGC001916` fits the
   qualified envelope and differs from the document-type code PP. It establishes
   compatibility of that specimen, not a universal 2026 tail/allocation rule.
   No complete textual 2026 number width/tail specification was obtained from
   the reviewed guide. Current-generation completeness remains blocked on
   competent evidence of the complete grammar, rather than being inferred from
   one picture or the previous generation. The initially supplied generic
   previous-guide URL returned 404; the explicit October 2020 guide URL was
   obtained and read instead.

4. **Allocation/history residual — UNSOURCED
   (`no-passport-current-allocation-history`).** The accepted domain has
   1,296,000,000 strings. No range table, first-middle-character exclusion,
   all-zero-tail ban or national checksum is invented. It therefore permits
   allocation false positives, including synthetic C00/C99 families. Conversely,
   older eight-digit passports and any modern family outside the stated
   envelope are unqualified and rejected by this bounded contract; they are
   not declared malformed or unusable documents. For example,
   [PRADO NOR-AO-05001](https://www.consilium.europa.eu/prado/en/NOR-AO-05001/index.html)
   identifies the distinct 2015 ordinary generation; its complete grammar was
   not certified here. The supplied 2026 prefix facts alone do not justify an
   arbitrary-length or arbitrary-tail acceptance rule.

6. **Pinned comparison and privacy.** Inspected stdnum-js 1.16.0
   `src/no/passport.ts`, SHA-256
   `77d63af926be3153fd56f08a27b92d81e4c031eb8bcca08ecb6cadeb1645284f`,
   accepts older eight-digit text and broad eight/nine-character leading-letter
   families, including other classes. That detector is not a source for a
   missing length or tail rule. PHP mapping remains PARTIAL. String conversion and JSON return canonical text. Select the masked format for display. TD3 stays independent.

7. **Missing issued examples.** Limited public specimens cannot establish absence of
   false negatives across issued numbers. No personal existence oracle or
   holder corpus was used; this remains an explicit open risk. Complete 2026,
   historical and class allocation remains open. A lexical result proves no
   issuance, authenticity, ownership, assignment/nonassignment, uniqueness,
   status, expiry or eligibility.

<a id="no-organisasjonsnummer-provenance"></a>

## Norwegian organisasjonsnummer

`no.organisasjonsnummer` · `Stdnum\NO\Organisasjonsnummer`

9 digits and issuer modulo 11 control; leading zeros not categorically banned.

**Generation.** Eight-digit body including leading zeros, selected from finite decimal-control candidates.

| Rule | Grade | Source |
| --- | --- | --- |
| Nine decimal digits, last digit a control | SOURCED | Brreg formation pages, technical composition |
| First-position weights 3,2,7,6,5,4,3,2 | SOURCED | Original worked-table image and first-position clause; directional discrepancy above |
| Mod11 complement; residue 0→0 and residue 1 unusable | SOURCED | Brreg modulus 11 section and worked example |
| No leading 8/9 ban or incorporation/status inference | SOURCED | Complete formation definition and worked example; allocation is not formation |
| Whitespace normalization, Raw/Masked/Separated | Library decision | The compact/format contract, Privacy and disclosure and this reference |
| Resource refusal, reason precedence and safe exceptions | Library decision | Validation and typed failures / Privacy and disclosure |
| Finite seeded construction described above | Library decision | Brreg's sourced forward-control equation |

**Facets.** `Company` is the existing broad company/legal-entity register facet,
SOURCED by the exact Brreg identity quotation above. The register also contains
subunits and broad enterprise forms; this facet does not prove incorporation or
distinguish a holder's legal form from the digits. No `Person`, `Tax` or `Vat`
facet is added to the base organisation identity. Brreg says a VAT-registered
entity uses the same number, which does not establish VAT registration for every
organisation number.

**Reality evidence.** A bounded fresh source collection selects 20 `AS`
and 20 `ASA` records from the issuer's [open-data API](https://data.brreg.no/enhetsregisteret/api/dokumentasjon/no/index.html),
retrieved 2026-11-07, with the form checked on every returned row. Only public
corporate name, legal form, number and issuer record URL are retained. There are
no sole traders, roles, personal IDs or generated-number queries. All 40 selected
organisation numbers pass this validator. This is positive issued-population
evidence, not a proof covering every allocation or a false-positive oracle.
Issued values belong only in the separate reality corpus, never unit vectors.

The [issuer's dataset page](https://www.brreg.no/bruke-data-fra-bronnoysundregistrene/datasett-og-api/)
and API documentation assign [NLOD 2.0](https://data.norge.no/nlod/no/2.0).
Attribution: contains data from Brønnøysundregistrene, licensed under NLOD; no
endorsement is implied. The bounded collection retains no addresses or role
information. Ordinary validation and tests perform no network checks.

**Related identifiers and gaps.** Main units and subunits share the sourced
organisation-number arithmetic and are structurally covered. The organisation-number
parser does not strip an MVA suffix. Call `toVat()` to add it and
`toOrganisasjonsnummer()` on the resulting `no.vat` object to recover the
number. Neither operation checks VAT registration. Fødselsnummer,
D-nummer and administrative H/FH/DUF references are distinct personal/processing
identities outside this company-number type, with coverage recorded separately.
No personal-number checksum, century rule or 2032 transition is borrowed here.

**Residual acceptance cost.** This is a formation validator. Structurally valid
unallocated strings, including leading-zero bodies, are accepted until issuer
allocation/status evidence says otherwise; no narrower range is manufactured
from the 40 corporate observations. A real issued sample validates the rejection
rules for that sample, not every possible entity or history.

Brønnøysundregistrene's [Norwegian formation publication](https://www.brreg.no/om-oss/registrene-vare/om-enhetsregisteret/organisasjonsnummeret/),
updated 2023-12-13, explicitly names the identifier: “Organisasjonsnummeret
identifiserer juridiske personer m.m.” The [English page](https://www.brreg.no/en/about-us-2/our-registers/about-the-central-coordinating-register-for-legal-entities-ccr/about-the-organisation-number/)
is updated 2024-08-02. Both were retrieved 2026-11-07. They attach the nine-digit
format and control calculation to the organisation number allocated by the
Enhetsregisteret/Foretaksregisteret, not a similarly named personal or VAT field.

**Directional discrepancy resolved from the source.** Both pages' later prose
describes right-to-left multiplication. Their earlier first-position clause and
explicit worked table instead unambiguously place weight 3 under the first digit.
The original [Norwegian worked-table image](https://www.brreg.no/wp-content/uploads/2015/10/organisasjonsnummeret.jpg)
was downloaded and visually read: body 12345678 has products summing 138 and check 5.
The implementation follows that table and the earlier clause, recording the
contradictory prose rather than silently reversing the table.

<a id="no-postnummer-provenance"></a>

## Norwegian postnummer

`no.postnummer` · `Stdnum\NO\Postnummer`

`no.postnummer` represents the Norwegian routing field maintained by Posten Bring. Its file specification gives the “Postnummer” column width 4. The UPU names the “Postcode” and specifies “4 digits to the left of the locality name”. Address examples include 0025, 0161 and 0107 Oslo, 5637 Ølve and 9672 Ingøy. **SOURCED** for four contiguous decimal digits, preserving initial zeros. A bolignummer identifies a residence within a building and belongs to a separate field. [Posten Bring, file specification §3](https://www.bring.no/tjenester/adressetjenester/postnummer/postnummertabeller-veiledning) · [UPU Norway](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/norEn.pdf)

**Territory and generation.** Bring’s municipal-file guidance distinguishes Svalbard and Jan Mayen within the register. The four postcode digits cannot confirm a municipality, territory, service category or current allocation. The Faker selects a single integer from 0–9999 and pads to four digits. This produces the lexical field and can coincide with an allocated route. [Posten Bring, file specification §§1–3](https://www.bring.no/tjenester/adressetjenester/postnummer/postnummertabeller-veiledning)

[source-1]: https://bits.no/document/standard-for-account-number-in-the-norwegian-banking-community-ver10/
[source-2]: https://webapp.sebgroup.com/mb/mblib.nsf/a-w/55F89D23DAD441D1C12570A7002B65A2/$FILE/Telepay_Nor.pdf
