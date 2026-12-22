# Poland

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [PL PESEL](#pl-pesel-provenance)
- [Polish VAT (NIP)](#pl-nip-vat-provenance)
- [Polish National Court Register number](#pl-krs-provenance)
- [Polish passport numbers: qualified ordinary-book lexical representation](#pl-passport-provenance)
- [Polish Pocztowy Numer Adresowy](#pl-pna-provenance)
- [Polish REGON entity and local-unit numbers](#pl-regon-provenance)

<a id="pl-pesel-provenance"></a>

## PL PESEL

`pl.pesel` · `Stdnum\PL\Pesel\Pesel`

The eleven digits encode a date in 1800–2299, a serial, a sex marker and a weighted check digit. The parser rejects future dates.

`getBirthDate(): DateTimeImmutable` reads the encoded day at midnight UTC. `getSex(): Sex` retains the PESEL enum.
`encodedSex()` maps the Polish enum to `EncodedSex`. `encodedBirthDate()` returns the same day as `getBirthDate()`.
`ageInYears(DateTimeImmutable $at): ?int` returns completed years using the local calendar day of `$at`.
Before birth it returns null. A 29 February birthday advances on 1 March in common years.
This calculation is a library convention. It establishes no legal status.

**Generation.** The generator uses a complete date in 1800–2299 up to the reference day. For a random date the default age range is 0–100 years. The month offset encodes the century. A serial from `000` through `999` precedes the digit whose parity encodes sex.

### Validation rules

- ASCII whitespace (/\s+/) is stripped before any check, so the space-grouped format(Separated) output round-trips; no other separator is stripped (a dot stays InvalidFormat). **Library policy**.
- Alphabet: after whitespace stripping every character must be a digit (ctype_digit); an empty value or any non-digit -> InvalidFormat. **Sourced**.
- Length: exactly 11 digits, else InvalidLength. **Sourced**.
- Century from the month field: band = intdiv(MM, 20) -> 0 (01-12) 1900s, 1 (21-32) 2000s, 2 (41-52) 2100s, 3 (61-72) 2200s, 4 (81-92) 1800s; the real month is MM - 20*band, so an encoded month outside the five windows decodes to month 0 or 13-19 and fails as InvalidDate. **Sourced**.
- Calendar date: the decoded (year, month, day) must be a real calendar date (checkdate, leap years included), else InvalidDate. **Sourced**.
- future birth date policy: a decoded birth date later than the reference date (now, default current UTC; calendar dates compared, not instants) -> InvalidDate; this rejects every value in the 2100s and 2200s bands today (`pl-pesel-future-date`). **Library policy**.
- Checksum: weights 1,3,7,9,1,3,7,9,1, 3 over digits 1-10; check = (10 - (sum mod 10)) mod 10 must equal digit 11, else InvalidChecksum. **Sourced**.

**Rule sources**

- [gov.pl, 'Czym jest numer PESEL'][source-1] — Kancelaria Prezesa Rady Ministrów, Ostatnia aktualizacja: 18.03.2026. «Numer PESEL jest to jedenastocyfrowy symbol numeryczny, jednoznacznie identyfikujący osobę fizyczną, zawierający datę urodzenia, numer porządkowy, oznaczenie płci oraz liczbę kontrolną» «Pomnóż każdą cyfrę z numeru PESEL przez odpowiednią wagę: 1-3-7-9-1-3-7-9-1-3.»

### Issuance and scope

**Identifier `PL.PESEL` — numer PESEL.**

- **Issuing authority:** Minister właściwy do spraw informatyzacji (Minister for Digital Affairs); the OECD/EU country sheet attributes issuance to the Ministry of Internal Affairs
- **English name:** PESEL number (Common Electronic System of Population Register number)
- **Structure as published:** 11 digits: RRMMDDPPPPK — 2-digit year, month with century offset (+80 for 1800-1899, +0 for 1900-1999, +20 for 2000-2099), day, 4-digit ordinal whose last digit encodes sex (even = female, odd = male), 1 check digit

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`PL-EWID`). «Numer PESEL jest to jedenastocyfrowy symbol numeryczny, jednoznacznie identyfikujący osobę fizyczną, zawierający datę urodzenia, numer porządkowy, oznaczenie płci oraz liczbę kontrolną».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`PL-EWIDENT`). «Identyfikatorem podatkowym jest: 1) numer PESEL – w przypadku podatników będących osobami fizycznymi: a) niebędącymi zarejestrowanymi podatnikami podatku od towarów i usług lub nieprowadzącymi działalności gospodarczej albo b) wykonującymi działalnoś …».
- **Vat** — distinct identifier, not declared (`PL-EWIDENT`).
- **Company** — distinct identifier, not declared (`PL-EWIDENT`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`PL-ZUS`). «We wszystkich dokumentach związanych z ubezpieczeniami społecznymi, w tym z rozliczaniem składek oraz przyznawaniem i wypłatą świadczeń określonych odrębnymi przepisami, podaje się: 1) w przypadku ubezpieczonych – numer PESEL».

### Sources

- [Ustawa z dnia 24 września 2010 r. o ewidencji ludności, tekst jednolity Dz.U. 2026 poz. 384, art. 15](https://api.sejm.gov.pl/eli/acts/DU/2026/384/text.pdf). Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-07-23. `PL-EWID`. «Numer PESEL jest to jedenastocyfrowy symbol numeryczny, jednoznacznie identyfikujący osobę fizyczną, zawierający datę urodzenia, numer porządkowy, oznaczenie płci oraz liczbę kontrolną»

- [Ustawa z dnia 13 października 1995 r. o zasadach ewidencji i identyfikacji podatników i płatników, tekst jednolity Dz.U. 2026 poz. 151, art. 3][source-2]. Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-07-23. `PL-EWIDENT`. Exact quotation unverified.

- [Ustawa z dnia 13 października 1998 r. o systemie ubezpieczeń społecznych, tekst jednolity Dz.U. 2026 poz. 199, art. 35 ust. 1](https://api.sejm.gov.pl/eli/acts/DU/2026/199/text.pdf). Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-07-23. `PL-ZUS`. «w przypadku ubezpieczonych – numer PESEL, a w razie gdy ubezpieczonemu nie nadano numeru PESEL – serię i numer dowodu osobistego lub paszportu»

- [POLAND – Information on Tax Identification Numbers (§1.1, §2.1)][source-3]. Ministry of Finance of Poland, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `PL-OECD`. «As from 1st September 2011, Poland recognizes as a tax identification number the PESEL number issued to natural persons registered in PESEL register and who do not conduct business activity and are not registered for value added tax purposes.»

<a id="pl-nip-vat-provenance"></a>

## Polish VAT (NIP)

`pl.vat` · `Stdnum\PL\Vat`

10 national NIP digits with modulo 11 control; no tax-office allocation filter.

**Generation.** The generator chooses a nine-digit NIP body whose weighted sum modulo 11 fits in one check digit.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'PL' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'PL' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation every character must be a digit (ctype_digit); an empty value or any non-digit -> InvalidFormat. **Sourced**.
- Length: exactly 10 digits, else InvalidLength. **Sourced**.
- Checksum: weights 6,5,7,2,3,4,5,6, 7 over digits 1-9; the sum mod 11 must equal digit 10, so a remainder of 10 can never match and is invalid -> InvalidChecksum. **Sourced**.
- NOT enforced: no positional / tax-office-code constraint on the leading digits (length + numeric + checksum only). **Sourced**.
- NOT enforced: the MF e-filing XSD's no-leading-zero pattern (a NIP starting with 0 is accepted if the checksum holds). **No separate grade**.
- Class-level facet metadata, not a validity rule: Kind::Person sits in the maximal #[NumberType] set (Vat + Company, Person, Tax) as a per-value possibility, not a fact; nothing in the ten digits separates a natural person's NIP from an entity's (not BranchFaceted) (`pl-vat-person-possibility`). **Unsourced**.

**Rule sources**

- [Ustawa o podatku od towarów i usług, art. 97 ust. 10; pl.vat cites the EU/TAXUD member-state table](https://api.sejm.gov.pl/eli/acts/DU/2026/1263/text.pdf) — Sejm Rzeczypospolitej Polskiej (ISAP / ELI API), tekst jednolity Dz.U. 2026 poz. 1263, art. 97 ust. 10; retrieved 2026-11-02 (status: current). «są obowiązane do posługiwania się numerem identyfikacji podatkowej poprzedzonym kodem PL»
- [Poland TIN country sheet, 'POLAND – Information on Tax Identification Numbers' (§1.2, §2.2; table PL-OECD), the 'EU/TAXUD–MF TIN specification' of pl.vat][source-3] — Ministry of Finance of Poland, via the OECD AEOI portal / European TIN Portal, retrieved 2026-07-23 (status: current). «The sheet therefore sources the mod-11 weights (6,5,7,2,3,4,5,6,7, sample 2234567895) for 'the Polish 10-digit TIN'; the identity of that number with the NIP is sourced from art. 1 pkt 2 and art. 3 of the 1995 act, not from the sheet.»
- [Ustawa o zasadach ewidencji i identyfikacji podatników i płatników, art. 3 ust. 2][source-2] — Sejm Rzeczypospolitej Polskiej (ISAP / ELI API), tekst jednolity Dz.U. 2026 poz. 151, art. 1 pkt 2, art. 2, art. 3; retrieved 2026-07-23 (status: current). «Art. 3 ust. 2 of the NIP act states the NIP *"nie może mieć ukrytego lub jawnego charakteru znaczącego"* — it may carry no significant character.»
- [Ustawa o zasadach ewidencji i identyfikacji podatników i płatników, art. 3: the NIP is the tax identifier of a natural person carrying on business][source-2] — Sejm Rzeczypospolitej Polskiej (ISAP / ELI API), retrieved 2026-07-23 (status: current).

### Limits of the evidence

- **UNSOURCED.** The `person` facet on the NIP as a per-value possibility, not a fact (Person is in the maximal set so a person scope finds the type, but the value cannot prove it belongs to a natural person) (`pl-vat-person-possibility`). The NIP law (ustawa o zasadach ewidencji i identyfikacji podatników) assigns the NIP to natural persons carrying on business under Prawo przedsiębiorców and to entities alike (authority person=T), while forbidding the number from carrying "znaczenie" (significant character) — so by statute nothing in the ten digits distinguishes a natural person's NIP from a company's. **Open question.** A Polish authority publication of a structural rule separating a natural person's NIP from an entity's — which the "no significant character" rule currently precludes.

### Issuance and scope

**Identifier `PL.NIP` — numer identyfikacji podatkowej.**

- **Issuing authority:** Naczelnik urzędu skarbowego (Head of the tax office), Krajowa Administracja Skarbowa
- **English name:** Tax identification number
- **Structure as published:** 10 digits, weights 6,5,7,2,3,4,5,6, 7 over C1..C9, check digit = sum mod 11 (remainder 10 invalid). For intra-EU use, prefixed 'PL'.

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`PL-EWIDENT`). «W przypadku, gdy osoba fizyczna wykonująca działalność, o której mowa w art. 5 ust. 1 ustawy z dnia 6 marca 2018 r. – Prawo przedsiębiorców: 1) jest zarejestrowanym podatnikiem podatku od towarów i usług lub 2) prowadzi ewidencję sprzedaży przy zasto …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`PL-EWIDENT`). «zasady i tryb nadawania numeru identyfikacji podatkowej, zwanego dalej „NIP”».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`PL-VATACT`). «10. Podmioty, o których mowa w ust. 1–3, zarejestrowane jako podatnicy VAT UE, które uzyskały potwierdzenie zgodnie z ust. 9, podając numer, pod którym są zidentyfikowane na potrzeby podatku, przy: … – są obowiązane do posługiwania się numerem identyfikacji podatkowej poprzedzonym kodem PL.» — «numerem identyfikacji podatkowej» is the NIP, which the NIP Act defines as «zasady i tryb nadawania numeru identyfikacji podatkowej, zwanego dalej „NIP”;».
- **Company** — issued for this purpose, `Kind::Company` declared (`PL-EWIDENT`). «NIP – w przypadku pozostałych podmiotów podlegających obowiązkowi ewidencyjnemu, o którym mowa w art. 2.».
- **Social security** — issued for this purpose, outside the registry vocabulary (`PL-ZUS`). «w przypadku płatników składek – numery NIP i REGON, a jeżeli płatnikowi składek nie nadano tych numerów lub jednego z nich – numer PESEL lub serię i numer dowodu osobistego albo paszportu.».

### Sources

- [Ustawa z dnia 13 października 1995 r. o zasadach ewidencji i identyfikacji podatników i płatników, tekst jednolity Dz.U. 2026 poz. 151, art. 1 pkt 2, art. 2, art. 3][source-2]. Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-07-23. `PL-EWIDENT`. «zasady i tryb nadawania numeru identyfikacji podatkowej, zwanego dalej „NIP”»

- [Ustawa z dnia 11 marca 2004 r. o podatku od towarów i usług, tekst jednolity Dz.U. 2026 poz. 1263, art. 97 ust. 10](https://api.sejm.gov.pl/eli/acts/DU/2026/1263/text.pdf) (identical in Dz.U. 2025 poz. 775). Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-10-25. `PL-VATACT`. «są obowiązane do posługiwania się numerem identyfikacji podatkowej poprzedzonym kodem PL»

- [Ustawa z dnia 13 października 1998 r. o systemie ubezpieczeń społecznych, tekst jednolity Dz.U. 2026 poz. 199, art. 35 ust. 1 pkt 2](https://api.sejm.gov.pl/eli/acts/DU/2026/199/text.pdf). Sejm Rzeczypospolitej Polskiej (ISAP / ELI API). Current, accessed 2026-07-23. `PL-ZUS`. «w przypadku płatników składek – numery NIP i REGON»

- [POLAND – Information on Tax Identification Numbers (§1.2, §2.2)][source-3]. Ministry of Finance of Poland, via the OECD AEOI portal / European TIN Portal. Current, accessed 2026-07-23. `PL-OECD`. «3.2.1. Decision (NIP-4) for TINs issued under the law applicable until 31st of August 2011»

- **REGON statistical identification number** (`pl-regon`, related type `Stdnum\PL\Vat`): the VAT validator does not classify this neighbouring field. Sources (retrieved 2026-10-25): [Rozporządzenie Rady Ministrów z dnia 30 listopada 2015 r. (Dz.U. 2015 poz. 2009), § 12](https://api.sejm.gov.pl/eli/acts/DU/2015/2009/text.html) — Rada Ministrów (Sejm ELI service; status in force), original text; § 12 ust. 1, 3 and 8 not amended by the six amending acts; [Subjects and data included in the register](https://bip.stat.gov.pl/en/regon/subjects-and-data-included-in-the-register/) — Główny Urząd Statystyczny (BIP), current. The identification number Statistics Poland (GUS) assigns in the REGON register to every entity of the national economy and to each of its local units — distinct from the NIP `PL\Vat` models. Rozporządzenie Rady Ministrów z dnia 30 listopada 2015 r. (Dz.U. 2015 poz. 2009, in force per the Sejm's ELI record), § 12 ust. 1: «Numer identyfikacyjny, o którym mowa w art. 42 ust. 10 ustawy, zwany dalej „numerem identyfikacyjnym REGON”, jest nadawany dla każdego podmiotu gospodarki narodowej wpisanego w rejestrze REGON oraz jego jednostki lokalnej.» ust. 3: «Numer identyfikacyjny REGON podmiotu gospodarki narodowej składa się z dziewięciu cyfr, które nie mogą mieć ukrytego lub jawnego charakteru znaczącego, określającego pewne cechy podmiotu, przy czym osiem pierwszych cyfr stanowi liczbę porządkową, a dziewiąta - cyfrę kontrolną.» ust. 8: «Numer identyfikacyjny REGON jednostki lokalnej składa się z czternastu cyfr, przy czym dziewięć pierwszych cyfr jest tożsame z numerem identyfikacyjnym REGON osoby prawnej, jednostki organizacyjnej niemającej osobowości prawnej lub osoby fizycznej prowadzącej działalność gospodarczą, cztery kolejne cyfry są liczbą porządkową przypisaną jednostce lokalnej, a czternasta cyfra - cyfrą kontrolną.» Of its six amending acts only two touch § 12, both in ust. 7. GUS's own register page says the same in English: «Identification number of an entity of national economy consists of 9 digits assigned to a legal person, an organisational entity without legal personality or a natural person running economic activity. The first eight digits of the number make an ordinal, whereas the ninth digit is a check code.» `PL\Vat` requires ten digits, so nine and fourteen digits give `InvalidLength`. For the same digits, `EU\Vat` gives `InvalidFormat` without a country prefix and `InvalidLength` with `PL`. The [REGON validator](#pl-regon-provenance) checks both widths and the control digits using GUS’s published BIR arithmetic. GUS’s BIR service can confirm existence separately and requires an access key.

**Open questions**

- The separate REGON identifier has a different width. Supplying it to `PL\Vat` gives `InvalidLength`.

<a id="pl-krs-provenance"></a>

## Polish National Court Register number

`pl.krs` · `Stdnum\PL\Krs`

**PARTIAL.** The Polish Ministry of Justice operates Central Information for the Krajowy Rejestr Sądowy. The 2026 consolidated regulation §2(3) defines “numerze KRS” as the number “pod którym podmiot jest wpisany” in the entrepreneurs' and associations' registers. This includes foundations and independent public healthcare institutions. Section 3(3) says “Numeru KRS nie wpisuje się dla osób fizycznych.” Individual entrepreneurs use CEIDG. NIP, REGON, the insolvency register's RDN and a court case reference occupy separate fields. [Ministry of Justice](https://www.gov.pl/web/sprawiedliwosc/uzyskiwanie-informacji-z-krs), [2026 consolidated regulation, §§2–3](https://api.sejm.gov.pl/eli/acts/DU/2026/649/text.pdf)

- **Ten decimal positions.** **SOURCED.** The Council of Ministers' Open Data Programme for 2021–27 requires the KRS to be a “ciągu 10 cyfr, bez spacji lub łączników.” The ministry's exchange guidance explicitly says to preserve the initial zeros. Accept the complete ungrouped ASCII field, including each significant zero. The Justice Ministry's S24 user manual illustrates the zero-leading field on a demonstration KRS-ZEL1J form. Earlier application forms already specified ten digits. [Council programme](https://eli.gov.pl/api/acts/MP/2021/290/text/O/M20210290.pdf), [government field instructions, p. 10](https://www.gov.pl/attachment/2b3e49cb-b52b-4b0b-95e8-17a699ddb2fb), [S24 manual](https://ekrs.ms.gov.pl/s24/documents/10184/0/PortalS24%2B-%2BDokumentacja%2BU%C5%BCytkownika%2BS24_2.10.1.pdf/0079fbbd-958e-45a1-af31-b4b3d5056cc5), [2000 official forms](https://eli.gov.pl/api/acts/DU/2000/1247/text.pdf).

- **Serial and checksum.** **UNSOURCED** for a universal checksum, allocation range or nonzero rule in those sources. All ten-digit strings pass, including unissued serials, transcription errors and NIP-shaped collisions. Short display values require their original padding. Earlier court-register serials have no conversion here.

The ordinary organisation contract exposes canonical text by default and offers explicit masking. An S24 demonstration number establishes the field representation. It supplies no test allocation policy or reusable test pool for generation. No holder or register query is required or performed. Offline success gives no registration, activity or legal-form assurance. Authority publications remain outside the MIT package.

The LEXICAL_ONLY Faker draws two integers from 0–99999, each padded to five positions, to preserve the ten-digit KRS spelling and leading zeros. The split is a sampling choice with no register semantics. Registry assignment and organisation status are unknown.

<a id="pl-passport-provenance"></a>

## Polish passport numbers: qualified ordinary-book lexical representation

`pl.passport` · `Stdnum\PL\Passport`

This profile covers **PARTIAL** history/document-class scope.
`Stdnum\PL\Passport` accepts exactly two uppercase ASCII letters followed by
seven decimal digits. Significant zeros are retained. Detection is FORMAT_ONLY;
no national checksum, series allocation or date/class interpretation is exposed.
The independently qualified Faker samples this lexical family only.

A successful parse establishes no issuance, authenticity, ownership, identity,
registration, uniqueness, nonassignment, expiry or travel eligibility. The
national number can appear in the ICAO MRZ document-number field; the following
MRZ control digit is separate from it. TD3 is unchanged.

Only synthetic strings and an isolated
number from a marked legal model are retained. No personal passport corpus,
holder details, full specimen MRZ, passport image fixture, live government number
query or document submission was used.

1. **Field identity, series/body and width — SOURCED.** The Polish Ministry of
   Interior and Administration's Register of Public Documents,
   [Paszport — 2018](https://www.gov.pl/app/rdp/web/rdp/paszport-wzor-2018),
   names the issuer as Minister Spraw Wewnętrznych i Administracji and the
   document as a passport book. Its individual-markings field states
   “Dwuliterowa seria i siedem cyfr.” The model's legal-introduction and
   issuance-start dates are both 5 November 2018. These are passport series
   and number positions, not PESEL, identity-card numbers, passport application
   references or a national holder identifier.

2. **2018 model modified in 2022 and the current legal model — SOURCED
   generation witnesses; continuity is an explicit inference.** The same
   Ministry's [modified model](https://www.gov.pl/app/rdp/web/rdp/paszport-wzor-2018-zmodyfikowany-w-2022)
   reports legal introduction on 23 March 2022 and a circulation-start field of
   5 November 2018; it does not repeat the earlier individual-markings text.
   The Ministry's [Regulation of 9 September 2022, item 2050](https://eli.gov.pl/eli/DU/2022/2050/ogl)
   was published on 5 October 2022 and entered into force on 13 November 2022;
   ELI marks it in force at access. Section 2 identifies annex 1 as the ordinary
   passport model, separately from temporary, diplomatic and service models.
   Annex 1, printed page 4 of the [published PDF](https://api.sejm.gov.pl/eli/acts/DU/2022/2050/text.pdf),
   visibly marks the book model as “WZÓR PASZPORTU” and illustrates “XX 0000000”
   as a printed/perforated number. XX0000000 is retained alone as an illustrative
   vector; its typography adds no trimming or separator repair to the API.
   These facts support the represented ordinary-book family. They do not prove
   that every historical passport or special travel-document class used it.

3. **Exact alphabet — CORROBORATED representation; UNSOURCED allocation
   residual (`pl-passport-alphabet-allocation`).** Official notation and the
   marked model use uppercase letters and ASCII decimals. The API admits A–Z
   and 0–9 in their respective positions, preserving all seven digits including
   leading zeros. No complete issuing-series table was qualified. The resulting
   6,760,000,000 lexical strings include unallocated and potentially nonissued
   combinations; accepting them avoids inventing a reduced alphabet or series
   boundary. The code makes no claim that every accepted series was allocated.

4. **Checksum gap and deliberate acceptance.** Microsoft's [Poland passport
   DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-poland-passport-number),
   visibly updated 19 June 2026, says two letters/seven digits and reports a
   checksum, but supplies no formula, orientation, letter mapping or generation
   applicability. It is corroboration, not an issuing specification. The
   reviewed RDP entries, 2022 regulation/model, and focused searches of Polish
   government sources did not establish a competent national check-digit rule.
   No negative claim that none exists is made. All ten final digits remain
   accepted for each lexical stem, so checksum-invalid strings may pass. An
   ICAO MRZ check digit cannot be transplanted into the national number.
   This residual (`pl-passport-national-checksum`) is explicit rather than
   pretending FORMAT_ONLY is checksum or issuance validation.

5. **Pinned comparison.** stdnum-js 1.16.0, pinned archive commit
   c9b0b954ba054297733b887f875b4fefd9f8b38b, implements pl/passport with the same
   two-letter/seven-digit shape after broad Unicode/case/separator cleanup.
   Its prose mentions an ICAO-derived check digit; its actual validation code
   performs only length and regex checks. The PHP contract deliberately adds
   no such checksum and uses exact ASCII input, canonical string and JSON output, optional masking and typed
   errors. Module identity is mapped PARTIAL, never semantic parity.

6. **Exact input and sensitive boundaries.** No case conversion, separator
   stripping, Unicode folding, OCR correction, padding or numeric conversion
   occurs. Resource limits precede alphabet, width and positional checks.
   String conversion and JSON return canonical text. Select the masked format for display. Raw
   disclosure is explicit through value(), compact() or Raw formatting.
   Typed framework fields support editing and persistence. Canonical text is available through the ordinary value accessors.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

8. **Faker qualification — LEXICAL_ONLY.** Two A–Z draws followed by seven
   decimal draws from the existing portable RNG produce the declared envelope.
   Explicit seeds do not touch global MT; null seed uses the established one-draw
   contract. Optional now is ignored, including hostile/extreme clocks. There
   is no issuing-series, checksum, reservation, fictional-holder, unassigned,
   uniqueness, authenticity or document-status guarantee. Generated strings may
   coincide with issued numbers. Finite seeds do not claim reachability of every
   lexical string.

<a id="pl-pna-provenance"></a>

## Polish Pocztowy Numer Adresowy

`pl.pna` · `Stdnum\PL\Pna`

`pl.pna` uses the abbreviation published by Poczta Polska. The operator defines the field as “Pocztowy Numer Adresowy (PNA)” and says it “składa się z pięciu cyfr przedzielonych po dwóch cyfrach myślnikiem”. Its system dates to 1 January 1973. **SOURCED** for the five decimal positions and the 2–3 hyphenated postal spelling. The UPU examples include 00-950 and 00-940 for Warsaw and 05-470 for rural delivery. Canonical 00950 preserves both leading zeros. [Poczta Polska, PNA system](https://bip.poczta-polska.pl/bez-kategorii/system-pocztowych-numerow-adresowych-pna/) · [UPU, Poland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/polEn.pdf)

**Generation and limits.** Postal district, zone, sector and delivery office are routing assignments. The operator maintains a separately licensed register that can associate one PNA with multiple addresses. The scalar accepts compact digits or the single postal hyphen in its specified position. The lexical Faker draws and left-pads one five-digit number. A shape match gives no locality, street, historic membership or delivery guarantee.

<a id="pl-regon-provenance"></a>

## Polish REGON entity and local-unit numbers

`pl.regon` · `Stdnum\PL\Regon`

| Rule | Grade and evidence |
|---|---|
| Nine entity digits, eighth-body/ninth-control split | SOURCED: regulation §12(3), GUS glossary/register |
| Fourteen local digits: complete parent 9, ordinal 4, control 1 | SOURCED: regulation §12(8), GUS glossary/register |
| REGON-9 uses eight weights 8,9,2,3,4,5,6,7. REGON-14 uses thirteen weights 2,4,8,5,0,9,7,3,6,1,2,4,8 | SOURCED: current GUS BIR `isRegonValid`, exact source above |
| Sum modulo 11; remainder 10 represented by 0, both widths | SOURCED: same GUS function |
| Embedded parent must independently pass REGON 9 control | SOURCED: regulation §12(8) and explicit second pass in GUS function |
| Opaque digits, no territorial/legal-form inference | SOURCED: regulation §12(3); no prefix allowlist invented |
| ASCII text and zeros; outer ASCII trim | Source-compatible text; trim is explicit input convenience, not allocation evidence |
| Synthetic Faker | SOURCE_CONSTRAINED: same sourced formation/control equations; eight decimal draws, optionally four more; no clock or lookup |

GUS publishes its institutional REGON `000331501` on its
[contact page](https://stat.gov.pl/kontakt/), providing a bounded issuer-owned
issued witness. The National Health Fund's [5 January 2022 published list](https://www.nfz.gov.pl/download/gfx/nfz/pl/defaultstronaopisowa/823/4/1/05-01_bip.pdf),
PDF page 98, record 395, prints corporate-body REGON `520688229-00014`.
The retained factual projection is `52068822900014`, without its source's display
hyphen, personal names, contacts or addresses. Its parent and full control pass
independently. This is a government-published issued local-unit observation,
not a GUS live existence answer, active-status guarantee or general permission
to strip arbitrary hyphens in the parser. The source PDF SHA256 is
`afeddfb0a5b0af5d9dca8dda4249cc889c4b996fe76b3db26f636222c02629a6`.
No generated value was submitted to a registry. Offline replay retains both
bounded institutional observations. Wider historical/issued-population coverage,
including every possible historical checksum exception, remains an open issued-example
risk. No assertion of zero false negatives follows from two observations.

An indexed [NBP reporting-portal guide](https://nbp.pl/wp-content/uploads/2022/09/instrukcja_obslugi_portalu_sprawozdawczego_nbp.pdf),
§8.1.2 printed page 61, labels `12345678512347` valid and `12345678512346` invalid.
Direct retrieval returned access/HTML responses rather than the PDF. That index
excerpt is supporting context only; it does not qualify an acquired complete
document, current edition or issued specimen. The same numeric pattern in tests
is independently constructed from GUS's sourced arithmetic.

The indexed [GUS CEIDG procurement annex 2011](https://stat.gov.pl/cps/rde/xbcr/cois/CEIDG_zalacznik_do_SIWZ_CIS_3_2011.pdf)
describes a 14-character database field that pads an entity's 9 digits with five
zeros. That storage envelope is distinct from a checked 14-digit local-unit
identity. No special conversion or checksum bypass is supplied for 9+00000 storage
envelopes: every fourteen-digit input is checked as a local-unit number. An
envelope that coincidentally satisfies both controls remains structurally
without a claim about its stored entity or local-unit assignment.
Obsolete 7-digit forms and identifier labels are outside this API. The reviewed
current GUS function contains no historical bypass. Historical issuance outside
its scope is not claimed exhaustively verified. Allocation is deliberately
unchecked, including zero bodies/ordinals whose controls pass: structural
acceptance alone cannot establish that GUS allocated them. This accepts all
10^8 checksum-completed entity bodies and 10^12 parent/ordinal local-unit
combinations; the unallocated share of those mathematical populations is unknown.

Fakers preserve the established uint32 seed/global-MT contract and ignore `now`
without inspecting it. Generated values may coincide with real identifiers;
there is no assignment, uniqueness, nonassignment or fictional-entity guarantee.
Python `pl.regon` and JavaScript `pl.regon` are comparison identities only;
accepted forms and semantic parity require their own comparison evidence.

The [Council of Ministers regulation of 30 November 2015, Dz.U.2015 item 2009](https://eli.gov.pl/api/acts/DU/2015/2009/text.html),
effective 1 December 2015, §12(1),(3),(8), names the identifier and fixes its scope.
Identity quotation: “zwany dalej „numerem identyfikacyjnym REGON””. Its
[ELI record](https://eli.gov.pl/api/acts/DU/2015/2009), checked 12 November 2026,
reports IN_FORCE/obowiązujący and six amending instruments. All six were read:
[2016/1821](https://eli.gov.pl/api/acts/DU/2016/1821/text.html),
[2017/1100](https://eli.gov.pl/api/acts/DU/2017/1100/text.html),
[2019/1110](https://eli.gov.pl/api/acts/DU/2019/1110/text.html),
[2020/560](https://eli.gov.pl/api/acts/DU/2020/560/text.html),
[2023/964](https://eli.gov.pl/api/acts/DU/2023/964/text.html), and
[2024/1941](https://eli.gov.pl/api/acts/DU/2024/1941/text.html), the last effective
1 January 2025. Only 2016/1821 §1(5) and 2020/560 §1(2) amend §12, both its
paragraph 7 transformation exceptions; neither changes the formation in 3/8.
This is a dated review of the returned legislative relations, not an undertaking
that future amendments cannot change the rules.

The [GUS glossary entry 2963](https://stat.gov.pl/en/metainformation/glossary/terms-used-in-official-statistics/2963,term.html)
and [REGON register scope page](https://bip.stat.gov.pl/en/regon/subjects-and-data-included-in-the-register/)
independently identify the same register and 9/14 components. They do not supply
the arithmetic. The glossary also cites GUS's 1997 methodology; that complete
publication was not acquired, so its content is not claimed verified.

The competent issuer's public [BIR search page](https://wyszukiwarkaregon.stat.gov.pl/appBIR/index.aspx)
currently loads [appBir251114o2.js](https://wyszukiwarkaregon.stat.gov.pl/appBIR/scripts/appBir251114o2.js).
The acquired source has 24,866 bytes and SHA256
`f464e98568624217db405dc37ff47dfbf87ffc77846b366fef225030354beadc`.
Its `isRegonValid` function expressly names REGON and selects separate 9/14 weights,
maps remainder 10 to 0, and then checks the first 9 digits of a 14-digit value.
The script filename is a source identity, not an inferred publication date.
This is issuer-published executable guidance, not a quoted gazette formula.
`tests/PL/Regon/qualify-source.py` reproduces the bounded acquisition and decoding
without executing or retaining GUS's code; PHP implementation and numeric
fixtures are independently authored. No LGPL implementation supplies a rule.

[source-1]: https://www.gov.pl/web/gov/czym-jest-numer-pesel
[source-2]: https://api.sejm.gov.pl/eli/acts/DU/2026/151/text.pdf
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/poland-tin.pdf
