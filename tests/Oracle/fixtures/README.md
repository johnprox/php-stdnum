# Fixture sources and reuse

[Published specimens](#published-specimens) · [Financial and trade identifiers](#financial-and-trade-identifiers) · [Publications, products and equipment](#publications-products-and-equipment) · [National identifiers](#national-identifiers) · [Passport numbers](#passport-numbers)

The JSON corpora and corresponding PHP test vectors use four kinds of values. [Licence annotations](../../../REUSE.toml) and the [notices](../../../NOTICE.md) describe their reuse terms.

1. **Built by the algorithm** — most values: a made-up body with its check digit computed from
   the published rule. Every personal-format value of this kind was checked against the sources
   of python-stdnum 2.2 (release and repository), stdnum-js, reducktion/socrates and jsvat;
   none occurs in any of them.
2. **Trivial patterns** — `1234567T`, `111222333`, `12345678Z`, `9999999999` and the like: a
   pattern with its check character, nothing to copy.
3. **A published specimen** — an issuer's, or example data another public body publishes; the
   personal-format ones are listed below, each found in the document named.
4. **A value of another identifier**, used to show a type rejects or declares it.

A number is a fact, not a work: the specimens are quoted as values, with their source. The other
values are this project's (MIT). `../oracle-verdicts.json` is python-stdnum's verdict on each
input as measured here — facts about outputs, no python-stdnum code (`../README.md`).

## Published specimens

| Type | Value | Publisher, document | Where |
|---|---|---|---|
| AT VNR | `7829280755` | Dachverband der Sozialversicherungsträger, *Was ist die Versicherungsnummer?* — <https://www.sozialversicherung.at/cdscontent/?contentid=10007.820902&portal=svportal> | worked example «7829 28 07 55» |
| BG EGN | `7552010005`, `7552011038`, `8141010016` | НСИ, *Приложение 6* (RGP/OPAK 2014) — <https://web.archive.org/web/20240421034802id_/https://www.nsi.bg/sites/default/files/konkursi/RGP_OPAK_2014_Annex_6.pdf> | p. 3, «Примери» |
| DE IdNr | `65929970489`, `57549285017`, `25768131411` | Bayerisches Landesamt für Steuern (ELSTER), *Prüfung der Steuer- und Steueridentifikationsnummer* — <https://download.elster.de/download/schnittstellen/Pruefung_der_Steuer_und_Steueridentifikatsnummer.pdf> | Table 2-1, «ID laut Konzept des ITZ BUND»; the note forbids their use «für Test- oder Echtübertragungen», i.e. in submissions to ELSTER, which the library never makes |
| FI HETU | `131052-308T` | DVV, *Personal identity code* — <https://dvv.fi/en/personal-identity-code> (archived copy) | «Anna Suomalainen's personal identity code is 131052-308T» |
| HU adóazonosító jel | `8347566259`, `8365097672`, `8393233704`; `8513288153` | Oktatási Hivatal, *Digitális kultúra* emelt szintű érettségi, May 2023, task 1B — <https://dload-oktatas.educatio.hu/erettsegi/feladatok_2023tavasz_emelt/e_digkultfor_23maj_fl.zip> | data file `szemelyforras.txt`; the official solution (`e_digkultmeg_23maj_ut.zip`, same directory) marks the first three valid and `8513288153` invalid |
| IE PPS / VAT | `1234567T`, `1497955KA` | OECD, Ireland TIN sheet — <https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ireland-tin.pdf> | p. 2, «Format Examples» |
| IE PPS / VAT | `1234567T`, `1234567FA` | Revenue, *Notes on the VIES Document Type Definition* — <https://www.ros.ie/schemas/vies/v1/viesnot.pdf> | p. 1, «Sample Numbers» |
| IE VAT | `1234567TW`, `1234577W`, `1234577WW`, `1234577IA` | DG TAXUD, *Functional Specifications — TIN Algorithms* v7.00 — <https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en> | §2.14 Ireland, «Syntax: Samples» |
| IT codice fiscale | `DMLPRY77D15H501F` | DG TAXUD, FS-TIN v7.00 (as above) | Italy, «Syntax: Sample» |
| LT asmens kodas | `33309240064` | OECD, Lithuania TIN sheet — <https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/lithuania-tin.pdf> | p. 2, «Sample» |
| LU matricule | `1893120105732` | DG TAXUD, FS-TIN v7.00 (as above) | Luxembourg, «Syntax: Sample» |
| NL BSN | `000000012` | RvIG, *Test burgerservicenummers en A-nummers inclusief omnummertabel* — <https://www.rvig.nl/sites/default/files/2023-05/Test%20burgerservicenummers%20en%20A-nummers%20inclusief%20omnummertabel.ods> | sheet «Test-BSN's», reserved for test environments |
| PL PESEL | `02070803628` | KPRM, *Czym jest numer PESEL* — <https://www.gov.pl/web/gov/czym-jest-numer-pesel>; OECD Poland TIN sheet | worked check-digit example; «SAMPLE» |
| RO NIF | `9000123456789` | OECD, Romania TIN sheet — <https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/romania-tin.pdf> | p. 2, «Sample» |
| RO NIF | `9000123456785` | the same sheet | p. 3, in the image of ANAF's certificate stamped SPECIMEN (not in the text layer) |
| SE samordningsnummer | `701063-2391` | Skatteverket, SKV 707 utg. 2 — <https://docs.swedenconnect.se/technical-framework/mirror/skv/skv707-2.pdf> | p. 2, worked example |
| SI EMŠO | `1001939010017`, `2001939010010` | ZPIZ, *Priloga 6 — Modul 11* — <https://www.zpiz.si/cms/userfiles/file/modul_11.pdf> | p. 1, examples A and B |
| SK rodné číslo | `1111111111` | OECD, Slovak Republic TIN sheet — <https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/slovak-republic-tin.pdf> | p. 2, in the images of the identity documents stamped VZOR-SPECIMEN («111111/1111»; not in the text layer) |

The Swedish test numbers in `../../Reality/corpora/` are Skatteverket's (see the README there).

ORCID's [structure page](https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier)
publishes `0000-0002-1825-0097`, `0000-0001-5109-3700` and
`0000-0002-1694-233X` as checksum illustrations. `global-orcid.json` uses only
those minimal illustrations and independent synthetic constructions, without
personal profiles, assignment checks or authenticated-holder observations.
Rebuild it with `python3 tests/Oracle/build-global-orcid.py --check`.

## Constructed personal-number fixtures

The Belgian RRN year-only case, Polish PESEL anchors, German pension-insurance body and Luxembourg matricules use independently constructed values. The codice fiscale suite uses synthetic constructions and a published DG TAXUD specimen as its external anchor.

## Limits

No personal identifier has a public existence oracle, so a value built by the algorithm can
coincide with one somebody holds; the fixtures do not claim otherwise. A codice fiscale encodes
the name, birth date and place, so the ones built on the Italian placeholder name
(`RSSMRA…`, Rossi Mario/Maria) are likelier to coincide with a real holder's than a value whose
only constraint is a check digit.

## Financial and trade identifiers

### Belgian OGM/VCS and Swiss QR Reference

`be-ogmvcs.json` (122 rows) and `ch-qrreference.json` (365 rows) export independently
constructed expectations from the builders beside their native
unit tests. Febelfin AOS1v1.2 Final (27July2017) supplies010806817183; SIX QR-bill
Implementation Guidelines2.3/2.4 supply000008207791225857421286694 and
210000000003139471430009017. The remaining vectors enumerate documented arithmetic
and explicit boundary cases. These published illustrations are not invoice or
payment records. Python/JavaScript verdicts were not used to construct them.
See [Belgian OGM/VCS payment reference](../../../docs/reference/be.md#be-ogm-vcs-provenance), [Swiss QR Reference](../../../docs/reference/ch.md#ch-qr-reference-provenance) and each builder's `--check`; the source publications are not bundled.

### CUSIP, WKN and FIGI

`global-cusip.json` (17 rows), `de-wkn.json` (18) and `global-figi.json` (18)
export the independently authored native expectations through their existing
`tests/{Global/Cusip,DE/Wkn,Global/Figi}/build-expectations.py` builders. Each
builder's `--check` reproduces native, seeded and corpus fixtures without
executing a validator or external implementation.

CUSIP illustrations come from CGS's [public technical guide](https://experience.cusip.com/inside-the-cusip-system)
and identifier pages; private-placement-compatible symbol boundaries are
synthetic, following the separately qualified CGS PPN factsheet. WKN specimens
come from WM's [formation and public examples](https://www.wmdatenservice.com/en/wkn-isin/).
FIGI specimens come from [OMG 1.3](https://www.omg.org/spec/FIGI/1.3/PDF) and
[OpenFIGI allocation illustrations](https://www.openfigi.com/about/allocation-rules).
[global cusip provenance](../../../docs/reference/banking-and-securities.md#global-cusip-provenance),
[de wkn provenance](../../../docs/reference/de.md#de-wkn-provenance) and
[global figi provenance](../../../docs/reference/banking-and-securities.md#global-figi-provenance) qualify exact sources,
history, inaccessible material and licensing/reality limits. These fixtures
establish local structure/control expectations, with no allocation, status,
instrument identity, uniqueness, nonassignment or data-entitlement claim.

### International banking structural observations

`global-iban.json` reuses the complete 576 independently frozen Release 103
IBAN vectors: independently constructed positive controls, recomputed-control shape/length failures and
constructed boundaries. All 89 registered national profiles are represented.
`global-bic.json` contains 52 ISO lexical/length/country expectations,
including ISO TC68's fictional `ABCDBE22` specimen and the declared former-code
library policy. These are local source-derived expectations; no python-stdnum,
stdnum-js, bank, account or BIC-directory execution is claimed.
`python3 tests/Oracle/build-global-banking.py --check` reproduces both files
without loading a PHP validator. Exact source identities and limits are in
[global iban provenance](../../../docs/reference/banking-and-securities.md#global-iban-provenance),
[global bic provenance](../../../docs/reference/banking-and-securities.md#global-bic-provenance) and the native fixtures'
READMEs. No assignment, domestic bank-account control or SWIFT connection follows.

### Global LEI

`global-lei.json` contains 157 source-adjudicated rows from the independently
frozen LEI fixture: GLEIF's published anchor, synthetic bodies/residues, qualified
historical compatibility spellings and grammar/control negatives. Rebuild with
`python3 tests/Oracle/build-global-lei.py`; `--check` verifies the exact artifact.
No third-party oracle was executed to create these rows. [global Legal Entity Identifier](../../../docs/reference/banking-and-securities.md#global-lei-provenance) distinguishes
current ISO format/remainder evidence, detailed historical control formation and
CORROBORATED current procedure continuity. No synthetic value is issuance evidence.

### International ISIN

`global-isin.json` contains730 source-adjudicated formation/prefix/control cases,
rebuilt by `python3 tests/Oracle/build-global-isin.py`. The independent source
fixtures preceded the validator; published Deutsche Börse control illustrations
are separate from synthetic bodies. This does not record an external oracle run
or certify assignment, national NSIN issuance, trading or instrument existence.
See [global isin provenance](../../../docs/reference/banking-and-securities.md#global-isin-provenance).

### CFI and MIC

`global-cfi.json` contains16 manually curated primary-source and explicit lexical
policy expectations, authored from the independent CFI vectors. SIX/ISO specimen
ESVUFR, X/M scope, normalization, width and alphabet boundaries are replayed by
`tests/Global/Cfi/CfiTest.php`. No Python/JavaScript verdict was measured or claimed.
MIC has no counterpart in the pinned external inventories and is explicitly
exempted by the existing corpus inventory test; its independent RA specimens and
grammar tests live in `tests/Global/Mic`. See [Global Classification of Financial Instruments code](../../../docs/reference/banking-and-securities.md#global-cfi-provenance), [Market Identifier Code](../../../docs/reference/banking-and-securities.md#global-mic-provenance). No complete maintained
classification list or MIC register is bundled.

## Publications, products and equipment

### ISO 6346 container identification

`global-iso6346.json` exports 207 source-adjudicated observations from the
independent native fixture: three BIC/ISO specimens, corrected B–F
values at all owner positions, U/J/Z, decimal serial positions, all check
digits, remainders zero and ten, significant zeroes, horizontal layout, wrong
controls, ASCII grammar, widths and the separate 128-byte API budget.
`python3 tests/Global/Iso6346/build-expectations.py --check` reproduces this
export together with its native and seeded fixtures without calling any
validator. These are local expectations, not Python/stdnum-js executions or
registry observations. [global iso6346 provenance](../../../docs/reference/international.md#global-iso6346-provenance)
qualifies the corrected 2022 preview, historical normative Annex A, current BIC
calculator corroboration, inaccessible current Annex A and allocation limits.
No registered prefix, licensing, assignment, existence or nonassignment follows.

### Mobile equipment identities

`global-imei.json` contains 323 source-adjudicated observations and
`global-imeisv.json` contains 770. They replay independent fixtures:
ETSI TS 23.003 V19.8.0 normative Annex B arithmetic, all ten IMEI controls,
positional checksum changes, decimal widths and leading zeros; IMEISV uses
RFC 7254 §4.1's illustrative TAC/SNR/SVN fields, all 100 decimal SVNs per
synthetic body, and no checksum on SVN. Reserved `99` is structurally accepted
and exposed as reserved, while generation excludes it. These are local
source-adjudicated observations, not Python or JavaScript library executions.
`python3 tests/Oracle/build-global-imei.py --self-test --check` rebuilds both
files and proves its source reader rejects four applied corruptions.
[global imei provenance](../../../docs/reference/international.md#global-imei-provenance) and
[global imeisv provenance](../../../docs/reference/international.md#global-imeisv-provenance) qualify the official
versions, specimens, transport/historical boundaries and privacy limitations.
No device registry or live lookup is used; no allocation or identity is implied.

### Digital object identifier

`global-doi.json` contains347 source-adjudicated observations: six minimal
ISO/DOI Foundation illustrations plus independently constructed prefix, Graphic,
ASCII-equivalence, significant-space, punctuation, strict-proxy, encoding and
input-safety cases. These are not competitor or live registry verdicts.
`python3 tests/Oracle/build-global-doi.py --check` reproduces the exact population
without importing any validator or Faker. [global doi provenance](../../../docs/reference/publications-and-products.md#global-doi-provenance)
qualifies ISO26324:2025 sample access, September2025 Handbook pp37–41, the
nonempty-suffix interpretation and API-only representation/128byte limits.
No DOI is resolved or registered and no assignment/existence claim follows.

### International Standard Musical Work Code

`global-iswc.json` replays the frozen ISO/RA structural illustration,
independent complete weighted aggregates, all ten controls, significant zeroes,
positive-domain boundaries and exact ASCII envelope policies. These are local
source-adjudicated expectations, not python-stdnum verdicts: its official2.2
release has no ISWC module. `python3 tests/Oracle/build-global-iswc.py --check`
reproduces the rows without importing any implementation. The exact control is
CORROBORATED by Teppo Vuori's technical description and a separately executed
Django Music Publisher26.9.1 witness; the ISO preview ends before Annex B.
[global iswc provenance](../../../docs/reference/publications-and-products.md#global-iswc-provenance) states this residual,
the RA usage illustration discrepancy and the separate minimal public-work
observations. No structural vector asserts assigned, unassigned or reserved status.

### GS1 GTIN structural observations

`global-gtin8.json`, `global-gtin12.json`, `global-gtin13.json` and
`global-gtin14.json` contain 37/36/42/38 source-adjudicated cases derived from the
independent GTIN fixtures: all ten controls, significant zeroes,
unclassified allocation shapes, GS1 published examples, wrong controls/widths
and ASCII grammar failures. GS1 General Specifications26.0 section7.9.1 and the
retail guideline1.1.0 table4-2 source the facts; [global gtin family](../../../docs/reference/publications-and-products.md#global-gtin-family)
records scope. `python3 tests/Oracle/build-global-gtin.py --check` rebuilds all153
rows without calling PHP, python-stdnum or stdnum-js. No external-oracle run or
product assignment is claimed; the separate regulator observation remains in
the native fixture directory.

### ISSN structural source fixtures

`global-issn.json` contains 97 source-adjudicated rows, rebuilt by
`python3 tests/Oracle/build-global-issn.py --check`. Five isolated official
illustrations come from the ISSN International Centre identification page and
Manual edition December2024, current compilation4November2026 (the supplied
15May2025 compilation agrees in the inspected control sections). Other values
are independent arithmetic constructions. No third-party oracle execution,
assignment or current-publication claim is made. GS1's printed0174736X is a
negative control; constructed01747363 is not asserted assigned, while its
9770174736005 commercial illustration separately passes GS1 MOD10. No substantial
ISSN Portal dataset or protected manual text is distributed. See [International Standard Serial Number (ISSN)](../../../docs/reference/publications-and-products.md#global-issn-provenance).

### ISAN and V-ISAN checked text

`global-isan.json` and `global-visan.json` contain1592/1718 source-adjudicated rows.
Rebuild with `python3 tests/Oracle/build-global-isan.py --check`. Their numeric
source fixtures contain primary illustrations, all 36
control alternatives, hexadecimal positions and version boundaries. A separate
external python-stdnum2.2 execution checks arithmetic without distributing its
implementation; these two replay files include deliberate checked-text grammar
decisions rather than pretending to contain raw third-party verdicts.
ISO2023 governs private-version interpretation; the old guide's contrary external
wording and four arithmetically defective source illustrations are documented in
[International Standard Audiovisual Number](../../../docs/reference/publications-and-products.md#global-isan-provenance), [ISAN version identifier](../../../docs/reference/publications-and-products.md#global-visan-provenance) and the numeric fixture. No issued/unique/registered work or version
claim is made.

## National identifiers

### Canadian GST/HST complete format-only observations

`ca-gsthst.json` contains79 observations from the independent vectors:
15 positive complete-account presentations and64 negative envelopes, widths and
character/grouping cases. CRA's [Program accounts you may need](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html),
page2026-09-03, illustrates `123456789 RT 0001` as a GST/HST program account.
The remaining positive strings are structural constructions, including leading
zeros and `000000000RT0000`; none proves issuance, checksum or registration.
`php tests/Oracle/build-ca-gst-hst.php --check` reproduces the fixture without
calling the validator. No external-oracle execution is claimed. Actual issued
accounts remain solely in the separately attributed reality corpus.
[ca gst hst provenance](../../../docs/reference/ca.md#ca-gst-hst-provenance) records exact source scope.

### Geographic formation vectors

The ten `au-abn`, `au-acn`, `au-arbn`, `no-organisasjonsnummer`, `us-ssn`,
`us-ein`, `gb-nino`, `us-itin`, `ch-ahv` and `us-atin` files are **issuer-rule
adjudicated vectors**, not measured python-stdnum or stdnum-js verdicts. They
mirror the independent per-type `TestVectors.php` fixtures.
`GeographicFixtureTest` checks their complete positive and negative populations.

The primary provisions, identity quotations and effective periods are in
[United States Social Security Number](../../../docs/reference/us.md#us-ssn-provenance), [United States Employer Identification Number](../../../docs/reference/us.md#us-ein-provenance), [United States Individual Taxpayer Identification Number](../../../docs/reference/us.md#us-itin-provenance), [United States Adoption Taxpayer Identification Number](../../../docs/reference/us.md#us-atin-provenance), [Australian Business Number](../../../docs/reference/au.md#au-abn-provenance), [Australian Company Number](../../../docs/reference/au.md#au-acn-provenance), [Australian Registered Body Number](../../../docs/reference/au.md#au-arbn-provenance), [United Kingdom National Insurance number](../../../docs/reference/gb.md#gb-nino-provenance), [Swiss AHV13](../../../docs/reference/ch.md#ch-ahv-provenance), [Norwegian organisasjonsnummer](../../../docs/reference/no.md#no-organisasjonsnummer-provenance). ASIC's Appendix B illustrates
`123456780` for ACN construction and explicitly applies the same algorithm to
ARBN. BSV's WL VA/IK Annex 7 illustrates `7561234567897` and displays
`756.3047.5009.62`; these are published arithmetic examples, not an assertion of
assignment. Other new personal anchors are independently constructed component
boundaries. All-zero components that an identifier's exact formation allows are
kept; SSN restrictions are not borrowed by ITIN or ATIN. A later independent AHV
zero-check vector supplements the initial frozen population.

Issued business evidence stays separately in `../../Reality/corpora/`. None of
these synthetic personal values was submitted to an online service. A structurally
valid construction may coincide with an assigned number and is not represented
as reserved or unallocated. AHV validation examples do not qualify a native Faker.

Canadian trust account fixtures (`ca-trustaccountnumber.json`) adjudicate the lexical
layer only: CRA enhanced trust FAQ T12345678, T4013 placeholder T00000000 and
T3APP E(25) 2-4-2 printing, plus independently composed ASCII/width/grouping
boundaries. No external-oracle, checksum, reserved-domain or issuance claim.
See [ca trust account number provenance](../../../docs/reference/ca.md#ca-trust-account-number-provenance).

### Norwegian marked VAT context

`no-vat.json` reconstructs Brreg's worked table and independently calculated
leading-zero, residue-zero and residue-one controls.
Its input grammar includes the required MVA suffix and optional NO/`(VAT)`.
These are structural adjudications, not issued registrations or measurements of
another implementation. No oracle verdict is claimed. Actual corporate VAT
observations belong only to `tests/Reality/corpora/no-vat-issued.json`.

### Swiss UID structural equation

`ch-uid.json` replays the independent UID vectors. The historical
[eCH-0097 worked example](https://www.ech.ch/de/ech/ech-0097/5.2.0) is
`CHE109322551`; [Swissdec KLE 2.0 Figure 5.3](https://swissdec.ch/document/share/503/1e663857-6454-4bc0-b140-617bd088adde)
illustrates `CHE999999996`. Other positives are independent scalar products over
synthetic bodies; negatives pin the equation and explicit ASCII parser policy.
All-zero and leading-zero arithmetic is accepted by the conservative structural
policy, not asserted issued or approved by a complete historical allocation rule.
No Python/JavaScript verdict or implementation ancestry is counted as an
independent competent issuer source. Actual BFS legal-entity observations stay
only in the separate reality corpus. See [ch uid provenance](../../../docs/reference/ch.md#ch-uid-provenance).

`ch-vat.json` replays 112 independent VAT-context vectors:
ESTV supplies the marked layouts; [Swiss enterprise UID structural validation and generation](../../../docs/reference/ch.md#ch-uid-provenance)'s independently frozen UID scalar
products supply numeric controls. The official ending789 illustration is layout
only, not a checksum-valid anchor. MWST/TVA/IVA canonical policy, suffix-required
scope, leading zeros, unusable residues, grouping and exact reason identities
are explicit. This is source-adjudicated evidence, not a measured external oracle
verdict. `php tests/Oracle/build-ch-vat.php` reproduces the bytes without invoking
the validator or Faker; `--check` checks drift. Issued corporate records remain
only in the separate reality corpus. See [ch vat provenance](../../../docs/reference/ch.md#ch-vat-provenance).

### Companies House company-number structural representation

`gb-companynumber.json` holds 90 independently authored synthetic representation
vectors: ordinary eight-digit text and numeric short padding from the official
[Companies House lookup](https://find-and-update.company-information.service.gov.uk/company-lookup/search?forward=%2Fauth-code-requests%2Fcompany%2F%7BcompanyNumber%7D%2Fconfirm),
HMRC [COM40011](https://www.gov.uk/hmrc-internal-manuals/cotax-manual/com40011)
prefix/suffix lexical evidence, and registrar-supported historical R/NILLP
representations. ASCII tolerance, exact reason precedence and broader two-letter
plus six-alphanumeric acceptance are declared library policies. No exhaustive
prefix allocation, checksum, issued registration, reserved range or external
oracle verdict is claimed. `NILLPABC` deliberately passes that broad branch; an
initial contradictory negative transcription was corrected by independent grammar
review, without adding an unsourced prefix-specific rejection.

`php tests/Oracle/build-gb-company-number.php` reads only the frozen test vectors,
never the validator or Faker; `--check` compares complete generated bytes. Public
issued corporate values remain solely in the dedicated reality corpus. See
[gb company number provenance](../../../docs/reference/gb.md#gb-company-number-provenance) for source identity,
periods, neighbouring registers and historical/existence limits.

### National GB VAT structural equations and historical special series

`gb-vat.json` holds 96 source-adjudicated rows from the independent pre-code
GB VAT vectors. The [BMF November 2020 publication](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf),
printed pages8-9, supplies weights8 through2, both MOD97/MOD9755 congruences,
nine/twelve-digit forms and GD000-499/HA500-999 historical series. Its published
434031494 illustration has MOD97 remainder0 and MOD9755 remainder55. The supplied
562235945 and562235987 arithmetic anchors establish no issued registration;
the positive MOD9755 sum149+87+55=291 is independently calculated, not a second
BMF worked example. Other positive control boundaries are constructed specimens.

Historical numeric allocation exclusions are not timeless parser bans. Control
pairs97/98/99 pass when they satisfy the stated two-digit equations. BMF describes positive
branch suffixes only. The parser also preserves a supplied 000. Native GB canonicalization,
bounded grouping, masks and XI unsupported-context refusal are explicit library
policies. No exhaustive history, holder identity, assignment or current status is
inferred. Issuer-confirmed corporate observations remain in the separate reality
corpus. No external Python/JavaScript measurement is claimed by this fixture.

`php tests/Oracle/build-gb-vat.php` reads the frozen vectors without invoking the
new validator or Faker; `--check` verifies complete generated bytes. See
[gb vat provenance](../../../docs/reference/gb.md#gb-vat-provenance) for identity, source periods,
structural scope, accepted-domain exposure and the separate future XI dependency.

### GB UTR structural vectors

`gb-utr.json` is rebuilt by `../build-gb-utr.php` from the independently authored,
pre-production `tests/GB/Utr/TestVectors.php`. Its 111 rows cover every remainder
0–10 in the exact HMRC modulus11 lookup, asymmetric body weights, all-zero and
leading-zero bodies, ASCII/width/whitespace boundaries, one boundaryK and explicit
unsupported13-digit presentations. The builder calls no UTR parser, checksum helper
or Faker. Its `--check` mode refuses drift.

HMRC's [Reference Checker README](https://github.com/hmrc/reference-checker/blob/9947ea00053ebfd91b8a7968262baabc25f345b1/README.md)
and technical checker tests publish `2234567890` as a Self Assessment/Corporation
Tax UTR illustration. This is technical example evidence, not a claim of an issued
person or corporation. The two supplied asymmetric arithmetic examples
`1955839661` and `3282497350` are used only as arithmetic illustrations. Sparse
remainder vectors are independently constructed. No real-person UTR corpus or
live generated-number query is made.

The issuer-maintained [UTR checker](https://github.com/hmrc/reference-checker/blob/9947ea00053ebfd91b8a7968262baabc25f345b1/src/main/scala/uk/gov/hmrc/referencechecker/ReferenceChecker.scala)
is technical formation evidence; its Apache2.0 implementation is neither copied
nor linked. The independently published [python-stdnum2.2 documentation](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.gb.utr)
corroborates the ten-digit core and first control position. These new rows are
source-adjudicated expectations, not a claimed executed python/stdnum-js verdict
capture. K presentation is qualified by HMRC's Self Assessment checker and current
[UTR input guidance](https://design.tax.service.gov.uk/hmrc-design-patterns/unique-taxpayer-reference/).
That guidance mentions13 digits but supplies no exact extra-component semantics;
those presentations remain unsupported and are never truncated into a checksum
core. [gb utr provenance](../../../docs/reference/gb.md#gb-utr-provenance) records periods, grades,
normalization, privacy and public-existence-oracle limits.

### Norwegian personal structural controls

`no-fodselsnummer.json` and `no-dnummer.json` contain 52 and 60 selected
source-adjudicated rows. `python3 tests/Oracle/build-no-person-fixtures.py --check`
reproduces their exact bytes from the independent pre-production Norwegian equation
vectors. The builder invokes no native validator, Faker, third-party implementation
or authority endpoint. These are structural expectations, not a claimed measured
python-stdnum/stdnum-js run.

The competent [Skatteetaten 2032 specification](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/nytt-fodselsnummer-fra-2032/)
names both personal identifiers and publishes the historical and expanded first
controls plus the definite second control. All five eleven-digit worked/next-number
illustrations are retained in the fødselsnummer corpus. Additional arithmetic
specimens are independently constructed, never real-person records. New assignments
from 2032 can concern people born earlier; default structural validity does not
assert contemporary issuance, birth century or gender.

The six [official 2021 extended D-series examples](https://skatteetaten.github.io/folkeregisteret-api-dokumentasjon/utvidelse-av-d-nummerserien/)
use synthetic month+80 and are refused by the ordinary native D-number input policy.
New ordinary-month D specimens have independently recomputed controls and do not
claim issued status. Numeric calendar, strict ASCII/width, cross-type markers,
leading zeros and both control failures are represented. No personal corpus,
record lookup or generated-number submission is introduced. See
[no fodselsnummer provenance](../../../docs/reference/no.md#no-fodselsnummer-provenance) and
[no d nummer provenance](../../../docs/reference/no.md#no-d-nummer-provenance) for exact source versions,
assignment policy, source-grade and privacy/reality limitations.

### Canadian SIN structural fixture

`ca-sin.json` contains 102 independently frozen source-derived observations:
17 arithmetic vectors, 10 accepted presentations, 74 invalid boundaries and one
original-input bound. `php tests/Oracle/build-ca-sin.php --check` rebuilds it from
vectors without calling the SIN validator, helper or Faker. The CRA
presentation illustration ending 789 is shape evidence, not a checksum-positive
or issued-person anchor. No real-person corpus or measured external-oracle
execution is claimed. [ca sin provenance](../../../docs/reference/ca.md#ca-sin-provenance) records
current Modulus10, exact-orientation corroboration and broader prefix policy.

### Australian TFN structural observations

`au-tfn.json` contains107 independent source-adjudicated rows:13 nine-digit
MOD11 constructions, three direct eight-digit constructions,11 presentations,
79 grammar/width/component/checksum negatives and the original-input bound.
`php tests/Oracle/build-au-tfn.php --check` rebuilds it from the frozen
pre-production tables without invoking the TFN validator or Faker. Both widths
preserve exact text. The eight-position equation is CORROBORATED; eight-digit
3-3-2 grouping and the eight-zero sentinel are declared project policies.

These rows are synthetic arithmetic and presentation expectations. No external
oracle execution, issued-person corpus or authority lookup is asserted.
[au tfn provenance](../../../docs/reference/au.md#au-tfn-provenance) records issuer identity,
current reporting-code separation, public arithmetic witnesses and the missing
universal historical/assignment evidence.

### Canadian ITN and TTN format-only observations

`ca-itn.json` has 39 rows and `ca-ttn.json` has 40 rows, read only from the
independently frozen `TestVectors` tables. Run
`php tests/Oracle/build-ca-tax-numbers.php --check` to reproduce their bytes
without calling either validator, any checksum helper, a Faker or a third-party
oracle. Their accepted endpoints are constructed **format examples**, not issued
or guaranteed-unassigned personal numbers. No authority was queried with them.

Only nine ASCII digits beginning 08/09 (ITN) or 01/03 (TTN) are established.
Checksum, allocation, identity, existence and administrative status are not
verified. [ca itn provenance](../../../docs/reference/ca.md#ca-itn-provenance) and
[ca ttn provenance](../../../docs/reference/ca.md#ca-ttn-provenance) record exact CRA identity,
source dates, the 20,000,000-string domain per type, missing personal reality
evidence and the separate lack of a qualified Faker domain.

### Canadian Business Number format-only observations

**This validator checks only the nine-digit Canadian Business Number format.
Checksum formation, allocation, identity and registration status are not verified.**
`ca-businessnumber.json` contains 40 source-adjudicated format observations:
six accepted examples and 34 character/width boundaries, read from the independently
frozen pre-production `TestVectors` table. Run
`php tests/Oracle/build-ca-business-number.php --check` to reproduce its exact bytes.
The builder invokes no native validator, checksum helper, Faker or external oracle;
a physical minimal-loader control reproduces the fixture with no BN validator present.

The GC/CRA `123456789` illustration is lexical evidence, not a checksum-positive or
issued-number witness. Leading-zero, all-zero and all-nine endpoints are independent
grammar constructions. No value is promised reserved or unassigned, and none was
submitted to an authority. The accepted grammar contains 1,000,000,000 canonical
strings; that is not an issued population or measured false-positive rate.
[ca business number provenance](../../../docs/reference/ca.md#ca-business-number-provenance) distinguishes BN9
from program accounts, records missing formation/history and reality evidence, and
explains zero-corroboration overlaps and the deliberate absence of a Faker.

### French SIREN and SIRET

`fr-siren.json` and `fr-siret.json` are rebuilt by
`python3 tests/Oracle/build-fr-sirene.py --check` from the independently frozen
pre-production arithmetic artifacts in `tests/FR/SirenSiret/`. They are
constructed structural expectations, not measured external-oracle verdicts or
allocated-holder examples. The historical INSEE control rule and the undated
La Poste application retain their distinct grades in [French SIREN](../../../docs/reference/fr.md#fr-siren-provenance), [French SIRET](../../../docs/reference/fr.md#fr-siret-provenance). Actual issued
organisations belong in the two separate reality corpora. No synthetic number
is submitted to INSEE, the government directory or VIES.

### Brazil CPF and CNPJ

`br-cpf.json` has43 source-adjudicated rows and `br-cnpj.json` has147, including
all121 independent CNPJ control-remainder pairs. Primary sources and limits are
[br cpf provenance](../../../docs/reference/br.md#br-cpf-provenance) and
[br cnpj provenance](../../../docs/reference/br.md#br-cnpj-provenance). CPF uses the RFB e-Financeira
arithmetic illustration and synthetic sparse bodies; it contains no person records.
CNPJ includes RFB's numeric/alpha technical illustrations and its explicitly
published first alphanumeric `00.000.000/E08G-12`, without collecting a company dataset.
Other cases are independently constructed controls and explicit input-policy probes.

`tests/BR/compare-oracles.py` observes pinned Python2.2/stdnum-js1.16.0 with
validation-time network forbidden, independently expected native reasons and four
valid/invalid oracle controls. Both releases already support alphanumeric CNPJ.
Their observed case/separator/Unicode/repeated-sequence differences remain labels,
not normative rules or parity claims. `tests/BR/export-oracle-fixtures.py
--observations=ACTUAL_RESULT_JSON --check` reproduces the committed artifact;
ordinary tests use no Python/Node dependency or online lookup.

### India PAN/GSTIN and Mexico RFC

`in-pan.json` (7 rows), `in-gstin.json` (31 rows) and `mx-rfc.json` (33 rows)
export independently authored fixed source expectations. Each row also retains
the actual pinned Python2.2 and stdnum-js1.16.0 boolean observations for that exact
input, read from the separate executed comparison recipes. The expected PHP
verdict comes from the source vectors, never an external verdict or the native
validator. These are structural contracts with deliberately unqualified controls,
not issued identities, existence observations or a claim of semantic parity.

`php8.5 tests/Oracle/build-india-mexico.php --check` reproduces all71 rows from
the independent `TestVectors` classes and the minimal frozen measured labels in
the builder. It invokes no validator, Faker or external implementation. Refresh
the labels by running `tests/IN/compare-oracles.py` and
`tests/MX/Rfc/compare-oracles.py` against the digest-verified pinned archives,
then review differences against the primary sources. No source code from either
oracle is distributed. `IndiaMexicoCorpusTest.php` replays all three exact
populations through the standard `FixtureCorpusRunner`.

PAN uses the Income Tax Department's holder-status and serial domain, with an
opaque final letter. GSTIN uses the CBIC field envelope and separately routes the
sourced UIN/ONP forms, without enforcing a universal PAN/Z or checksum rule.
RFC uses SAT's actual `tdCFDI.xsd` grammar, month/day ranges and four documented
generic contexts, without inferring century, full calendar validity, allocation
or fiscal eligibility. See [in pan provenance](../../../docs/reference/in.md#in-pan-provenance),
[in gstin provenance](../../../docs/reference/in.md#in-gstin-provenance) and
[mx rfc provenance](../../../docs/reference/mx.md#mx-rfc-provenance) for sources and residuals.

### Registrikood, IČO and matična

`ee-registrikood.json` (29 rows), `cz-ico.json` (24 rows) and `si-maticna.json`
(26 rows) retain independently authored primary-source/explicit-policy cases and
actual pinned Python2.2/JS1.16.0 comparison labels. They are replayed by
`tests/CentralEuropeanCompanyIdentifiers/CorpusTest.php`; the comparison/export
recipes live alongside that test. The Estonian parser and Faker have a lexical contract; CZ historical-safe acceptance is broader than ordinary ADDO;
SI keeps canonical ten positions and distinct numeric/letter unit references.
Oracle agreement is not normative authority. Missing counterparts are recorded
rather than substituting VAT or personal identifiers. [Estonian Registrikood structural identity](../../../docs/reference/ee.md#ee-registrikood-provenance), [Czech IČO and historical control exceptions](../../../docs/reference/cz.md#cz-ico-provenance), [Slovenian matična številka](../../../docs/reference/si.md#si-maticna-provenance) names sources,
formation limits and bounded published corporate examples. No registry query
or personal identifier harvest was made.

### REGON, Y-tunnus and Orgnr

`pl-regon.json` (210 rows), `fi-ytunnus.json` (195 rows) and `se-orgnr.json`
(18 rows) contain independent source-adjudicated constructions. Their builders
live under `tests/PL/Regon`, `tests/FI/Ytunnus` and `tests/SE/Orgnr` and import no
validator, Faker or external stdnum. PRH's illustrative Business ID is retained;
YTJ's layout illustration has a source-qualified checksum negative. Real issued
organization observations belong only to the three Reality corpora. These rows
claim no executed external-library comparison or semantic parity. See [Polish REGON entity and local-unit numbers](../../../docs/reference/pl.md#pl-regon-provenance), [Finnish Y-tunnus / Business ID](../../../docs/reference/fi.md#fi-ytunnus-provenance), [Swedish organisationsnummer](../../../docs/reference/se.md#se-orgnr-provenance).

## Passport numbers

### National passport-number fixtures

`gb-passport.json` contains 139 source-adjudicated rows from the independent
UK fixture; `us-passport.json` contains 316 independently
authored source examples and grammar boundaries. Reproduce their exact bytes with
`php tests/Oracle/build-passport-fixtures.php --check`. The exporter invokes no
validator, Faker or external oracle to determine an expected result.

The US rows retain the Department of State fictional next-generation-book
SPECIMEN, its 8 FAM illustrative reference and Pennsylvania's historical I-9
illustration. Other values are synthetic structural constructions, with no
assignment, holder identity or passport authenticity claim. The qualified US
families include historical representations; a matching number alone cannot
distinguish a passport book from a card. No national checksum is asserted.
Sources, strict input policy and historical limits are recorded in
[us passport provenance](../../../docs/reference/us.md#us-passport-provenance) and
[gb passport provenance](../../../docs/reference/gb.md#gb-passport-provenance). Resource-limit probes
and US malformed raw UTF-8 bytes remain in the native tests rather than these
geographic JSON corpora. The separate pinned JavaScript observations retain
source-adjudicated differences and do not define these expected verdicts.

The Canadian, German and Australian fixtures include `ca-passport.json` (25 rows), `de-passport.json` (23 rows), and
`au-passport.json` (20 rows) through the same exporter. They repeat independently
authored native examples and lexical boundaries, without running the validator or
Faker to determine expectations. Canada's current IRCC and historical CBSA regular
book illustrations, Germany's official C01X0006H illustration, and Australia's
APO PA1234567 illustration remain identified as specimens/examples. Other values
are synthetic. These are source-adjudicated local expectations, not a measured
JavaScript parity corpus. National class, date, alphabet/allocation limits and
personal-data reality gaps are recorded in
[ca passport provenance](../../../docs/reference/ca.md#ca-passport-provenance),
[de passport provenance](../../../docs/reference/de.md#de-passport-provenance), and
[au passport provenance](../../../docs/reference/au.md#au-passport-provenance).

The Romanian set includes `ro-passport.json`: 244 independent FORMAT_ONLY expectations exported
from the Romanian fixture. Two input-bound probes remain in
native tests. The DGP2019 illustration is isolated as `050000028`, excluding its
separate MRZ control9 and all holder fields; other values are synthetic lexical
boundaries. Microsoft corroborates an eight/nine-digit DLP envelope, not an
exhaustive issuing grammar. The exporter and independent seed builder never call
the Romanian validator/Faker to choose expectations. [ro passport qualification](../../../docs/reference/ro.md#ro-passport-qualification)
records the per-claim grades, nonexhaustive class/history coverage and open
personal issued-population reality risk. No measured external-oracle parity or
national checksum is claimed.

### Netherlands, Ireland, Poland and Belgium passport representations

`nl-passport.json`, `ie-passport.json`, `pl-passport.json` and `be-passport.json`
export independent lexical expectations from each country’s committed
`tests/COUNTRY/Passport/build-expectations.py` builder. The existing
`tests/Oracle/build-passport-fixtures.php` exports them without calling a PHP or
JavaScript validator or Faker. Oversized-input cases remain in native tests.

identifier references [Dutch passport numbers](../../../docs/reference/nl.md#nl-passport-provenance),
[Irish passport books](../../../docs/reference/ie.md#ie-passport-provenance),
[Polish passport numbers](../../../docs/reference/pl.md#pl-passport-provenance) and
[Belgian passport numbers](../../../docs/reference/be.md#be-passport-provenance) identify the exact issuer
material, generations, deliberate acceptance gaps and lexical Faker subsets.
All inputs are constructed lexical examples or published illustrative numbers;
no personal passport corpus or live lookup is used. The Polish fixture includes the statutory model example `XX0000000`.
These fixtures adjudicate the stated local contracts, not issuance or allocation.


The ES/FI/PT passport fixtures are exported by `build-passport-fixtures.php`
from independent `tests/{ES,FI,PT}/Passport/` builders.
ES has544 replay rows, FI189 and PT293 (the native input-too-large cases are
kept in the unit fixtures). They contain synthetic grammar boundaries and
independent RNG anchors, with no measured external-oracle or real-holder claim.
[Spanish passport booklet numbers](../../../docs/reference/es.md#es-passport-provenance), [Finnish passport numbers](../../../docs/reference/fi.md#fi-passport-provenance), [Portuguese passport numbers](../../../docs/reference/pt.md#pt-passport-provenance) distinguish sourced shape, historical/class gaps and alphabet/
allocation residuals. ES's2015 complete serial scheme remains unqualified.

LT/CY passport fixtures are exported by `../build-passport-fixtures.php` from the
independent country builders. LT has183 ordinary-width rows
(plus two native oversized cases), all synthetic from the issuer eight-digit
rule. CY has438 ordinary-width rows (plus two oversized cases); ESMA E/K
illustrations, PRADO J-series notation and the issuer2020 L00000000 SPECIMEN
are distinguished from constructed lexical boundaries. No issued-holder dataset
or external passport validation is used. [Lithuanian passport numbers](../../../docs/reference/lt.md#lt-passport-provenance), [Cypriot passport numbers](../../../docs/reference/cy.md#cy-passport-provenance), [Czech passport numbers](../../../docs/reference/cz.md#cz-passport-qualification) record generation limits,
the unresolved Cypriot series and the Czech historical and current subsets.


EE/SE/DK passport fixtures are exported from the independent country
builders:185,578 and200 replay rows respectively, with two oversized cases per
country retained in native tests. EE's KG family follows the bilingual
[PPA20February2026 communication](https://dokumendiregistrid.karlerss.com/dokumendid/938161/teatis);
its numerical probes are synthetic and historical prefixes remain unqualified.
SE's published illustrative fields59000001 andXA0000001 come from the actual
[previous Police security sheet](https://polisen.se/52d0c99bb684866e203e44787c6d7959/contentassets/773823ae7ffd403abff84fbfce490661/kontroll-pass.pdf)
and the [January2022 sheet](https://polisen.se/6d1763c8c5f100deaa40c14acccb5c27/contentassets/773823ae7ffd403abff84fbfce490661/hp2022-bilder-info.pdf).
Other SE positives are broad lexical probes, without an allocation claim.
DK probes are synthetic under the historical nine-digit rule in the
[1997 ministry instruction](https://www.retsinformation.dk/eli/retsinfo/1997/21001);
current2021 serial completeness is unqualified. [Estonian citizen passport numbers](../../../docs/reference/ee.md#ee-passport-provenance), [Swedish passport numbers](../../../docs/reference/se.md#se-passport-provenance), [Danish passport numbers](../../../docs/reference/dk.md#dk-passport-provenance) distinguish these
sources, provenance limits and personal reality gaps. No personal corpus,
authenticated lookup or measured external-oracle verdict is represented here.

### Greek, Austrian, Hungarian, Luxembourg and Slovenian passports

`gr-passport.json`, `at-passport.json`, `hu-passport.json`,
`lu-passport.json` and `si-passport.json` export the independent native
expectations from their committed independent builders. The respective
source scopes are documented in [Greek passport numbers](../../../docs/reference/gr.md#gr-passport-provenance), [Austrian passport numbers](../../../docs/reference/at.md#at-passport-provenance), [Hungarian passport numbers](../../../docs/reference/hu.md#hu-passport-provenance), [Luxembourg passport](../../../docs/reference/lu.md#lu-passport-provenance), [Slovenian passport numbers](../../../docs/reference/si.md#si-passport-provenance). The Greek
233-case fixture corrects one diagnostic reason after implementation: eight-byte
`GR123456` is InvalidLength under the established length-before-shape policy,
without changing rejection. The export omits only input-over128-byte bound
probes. No external oracle verdict, issued-holder status or current exhaustive
coverage is implied; Luxembourg and Slovenia retain bounded historical families.
The Latvian citizen-passport series has separate fixtures below.

### Bulgarian, Croatian, Czech, Slovak and Latvian passports

BG/HR/CZ/SK/LV fixtures export independently authored country expectations through
`build-passport-fixtures.php`, omitting only over128-byte resource probes. BG is
a corroborated historical2013 receiving-format envelope; HR2009/2015 ordinary
numbering is sourced, including the issuer's fictional SPECIMEN007007007. CZ
separates the historical regional seven/eight-digit forms and the qualified
central eight-digit subset; SK is the historical2008 B+seven-digit subset; LV is
the independently qualified historical citizen two-letter/seven-digit envelope.
None claims complete current generations, all passport classes or allocation.
[Czech passport numbers](../../../docs/reference/cz.md#cz-passport-qualification), [Latvian citizen passport](../../../docs/reference/lv.md#lv-passport-qualification), [Bulgarian passport](../../../docs/reference/bg.md#bg-passport-provenance), [Croatian ordinary passport numbers](../../../docs/reference/hr.md#hr-passport-provenance), [Slovak passport](../../../docs/reference/sk.md#sk-passport-provenance) record exact scopes, grades and personal-oracle gaps.
All other values are synthetic lexical boundaries, with no holder data,
assignment/nonassignment or external-oracle verdict. The Maltese parser has separate fixtures for its documented ordinary passport forms.

Passport fixtures (`md`, `ua`, `rs`, `no`, `ch`) are exported solely from
independently authored lexical builders under each country's
`tests/XX/Passport/` directory. [Moldovan citizen passport numbers and the 2026 document-type change](../../../docs/reference/md.md#md-passport-provenance), [Ukrainian international passport numbers](../../../docs/reference/ua.md#ua-passport-provenance), [Serbian ordinary passport numbers](../../../docs/reference/rs.md#rs-passport-provenance), [Norwegian ordinary passport numbers](../../../docs/reference/no.md#no-passport-provenance), [Swiss passport numbers](../../../docs/reference/ch.md#ch-passport-provenance) distinguish issuing rules, receiver
subsets, historical representations, current specimens and broad envelopes.
They contain synthetic boundaries and explicitly attributed fictional specimens,
never personal holder data or measured external-oracle verdicts. Independent
seed anchors remain in the country fixtures; no Faker chooses parser expectations.

Passport fixtures (`li`, `al`, `ba`, `me`) export the independently authored
country builders. [Liechtenstein passport numbers](../../../docs/reference/li.md#li-passport-provenance), [Albanian passport](../../../docs/reference/al.md#al-passport-provenance), [Bosnia and Herzegovina passport](../../../docs/reference/ba.md#ba-passport-provenance), [Montenegrin passport numbers](../../../docs/reference/me.md#me-passport-provenance) limit LI to a historical uppercase
letter/five-decimal receiving envelope (3February2026 numbering unqualified),
AL to a corroborated receiving envelope with an official historical specimen,
BA to historical W, and ME to the historical2008 nine-alphanumeric envelope.
ME has a reported custom national control whose equation/position/applicability
remain unqualified; no national control is enforced. All are FORMAT_ONLY;
independent Faker anchors remain LEXICAL_ONLY. No personal holder records or
measured external-oracle verdicts are included. IS remains source-blocked.

### Belarus, Russia, Türkiye and Georgia

Passport fixtures (`by`, `ru`, `tr`, `ge`) export independent source-first
country builders, with the input-too-large boundary cases kept in the native
country suites. [Belarusian passport numbers](../../../docs/reference/by.md#by-passport-provenance), [Russian international passport numbers](../../../docs/reference/ru.md#ru-passport-provenance), [Turkish ordinary passport numbers](../../../docs/reference/tr.md#tr-passport-provenance), [Georgian passport numbers](../../../docs/reference/ge.md#ge-passport-provenance) state their exact FORMAT_ONLY envelopes and generation
limits. RU includes the regulation's published illustrative `621234567`; other
new values are synthetic representation probes. They are not holder records or
measured external-library verdicts. Faker seed anchors are independently computed
and LEXICAL_ONLY. MK remains source-blocked ([North Macedonian ordinary passport numbers](../../../docs/reference/mk.md#mk-passport-qualification)), with no invented fixture.
