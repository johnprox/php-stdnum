# Mexico

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Mexican CLABE](#mx-clabe-provenance)
- [Mexican Clave Única de Registro de Población](#mx-curp-provenance)
- [Mexican código postal](#mx-codigo-postal-provenance)
- [Mexican passport numbers: assigned number versus booklet serial](#mx-passport-provenance)
- [Mexican RFC technical structure and generic keys](#mx-rfc-provenance)

<a id="mx-clabe-provenance"></a>

## Mexican CLABE

`mx.clabe` · `Stdnum\MX\Clabe`

Validate exactly eighteen bare ASCII decimal digits and the final CLABE control.
Preserve all zeros, expose the textual institution, plaza-or-product, account
reference and control fields, and use existing masking, error, detection, Faker
and seven generic integration contracts. This type does not validate a bank
allocation or identify a holder. It makes no account existence, ownership,
registration, active status or transfer eligibility assertion.

**Sources and per-rule qualifications.**

Sources checked on 2026-11-12:

* **SOURCED — ordinary banking identity, width and fields.** The Banco de México
  [FAQ](https://www.banxico.org.mx/footer-es/preguntas-frecuentes-dudas-ba.html),
  under the question about the CLABE, names “La Clave Bancaria Estandarizada
  (CLABE)” and states “La CLABE está formada por un conjunto de 18 dígitos
  numéricos”. It specifies three bank digits, three plaza digits, eleven account
  digits and one control. The
  [ABM FAQ](https://www.abm.org.mx/preguntas-frecuentes/index.htm) independently
  identifies the same banking reference and field widths. Its supplied mobile
  URL returned errors/timeouts; the www edition was readable. These are structural
  field meanings, not evidence that every arithmetic value is issued.
* **SOURCED — electronic-money scope and shared control.** Banco de México
  [Circular 12/2018](https://www.banxico.org.mx/marco-normativo/normativa-emitida-por-el-banco-de-mexico/circular-12-2018/%7BA6023AE0-8135-44ED-04DA-2068117ED5FD%7D.pdf),
  published in the DOF on 10 September 2018 and effective the following day,
  defines CLABE for electronic payment fund accounts in section 2. Annex 4 is
  headed “ESTRUCTURA DE LA CLAVE BÁSICA ESTANDARIZADA (CLABE)” and says
  “La cadena ‘CLABE’ indica que el identificador es un número de 18 dígitos”.
  Its first three positions are the last three digits of the institution code
  assigned by Banco de México; positions four through six are its assigned
  product-type code; the following eleven may reference an account, contract or
  other financial product. Section 38 describes the institution/product code
  applications. These meanings must not be replaced with a universal bank or
  city interpretation. `getPlazaOrProductCode()` deliberately leaves that choice
  to the caller's institutional context; no regime is inferred from the digits.
* **SOURCED — checksum and published specimen.** Annex 4, PDF page 22, expressly
  identifies its procedure as the ABM-designed control for CLABE-type accounts.
  It gives body `00218003224094670`, repeating left-to-right weights 3,7,1,
  per-product reduction modulo 10, a reduced sum of 50, and final control 0,
  producing the complete published example `002180032240946700`. This is the
  same eighteen-position CLABE control, not a card, national identifier or
  payment-message checksum. Reducing only the final weighted sum is equivalent
  because reduction modulo 10 commutes with addition; the final complement is
  `(10 - sum % 10) % 10`. The eighteenth digit has coefficient one in the
  corresponding full-code congruence. No whole-reference integer conversion is
  used.
* **Currency qualification.** The
  [current Circular 12/2018 landing page](https://www.banxico.org.mx/marco-normativo/normativa-emitida-por-el-banco-de-mexico/circular-12-2018/operaciones-fondos-pago-banco.html)
  lists the original instrument only, with no amendment or replacement section.
  The authority's current
  [chronological index](https://www.banxico.org.mx/marco-normativo/normativa-agrupada-por-ano-cr.html)
  through 2026 and
  [subject index](https://www.banxico.org.mx/marco-normativo/normativa-agrupada-por-sujeto.html)
  continue to list 12/2018 for IFPE operations; no modifying act appeared in
  those reviewed entries. This is a dated review of those authority sources,
  not a claim to have searched every possible instrument. The acquired PDF has
  22 pages, 350,462 bytes, SHA-256
  `5c8b6b42dc01da2d1f00b666b51a351eefecab502b526986483705141c9d6bf6`;
  its final-page visual table and extracted text agree.
* **SOURCED — account-reference boundary.** CONDUSEF's
  [article 1274](https://www.condusef.gob.mx/?p=contenido&idc=1274&idcat=3)
  names the banking CLABE, gives eighteen digits, and distinguishes it from a
  cheque account or debit-card number. The original `index.php` URL timed out;
  the same article ID through the site root was readable. Its simplified
  six-digit bank wording does not replace the more precise Banxico/ABM 3+3
  definition. Local validation cannot certify the recipient or authorize a
  transaction.
* **Library input/presentation policy.** Bare ASCII digits are the canonical API;
  spaces, hyphens, country markers, Unicode numerals, signs and surrounding
  whitespace are refused. The shared original-input byte bound applies first.
  Numeric wrong widths are `InvalidLength`, malformed text is `InvalidFormat`,
  and a wrong eighteenth digit is `InvalidChecksum`. `compact()` is identity;
  core JSON/Stringable expose the canonical string. `Masked` redacts all eighteen
  positions, including the account reference. String conversion and JSON return canonical text. Select the masked format for display.

**Synthetic Faker qualification.**

**CONTROL_CONSTRAINED**, for local synthetic testing only. The competent sources
publish the exact decimal shape and control construction. They do not delegate
institutional allocation to this library. `fake(seed:, now:)` makes exactly
seventeen local decimal draws, then appends the sourced control. Its broad body
sampling is library policy, not a claim that the sampled institution or
plaza/product code is allocated. No retries, directory, network or clock read is
needed. Existing uint32 mulberry32 seed normalization is retained; an explicit
seed leaves global MT untouched and a null seed consumes the existing single
seed draw. `now` is accepted and ignored without inspection.

A generated value can coincide with a real CLABE. There is no nonassignment,
reserved-test-range, uniqueness, real bank, existing account, ownership,
registration, active status or payment eligibility guarantee. No generated value
is sent to any authority or payment service.

**Reality evidence and residual exposure.**

The authority's published complete specimen is accepted by the rejecting width
and checksum rules. It is an illustrative worked example, not a verified active
account. This bounded issued-example evidence does not establish universal issued-number
coverage; **missing broader issued-population and account-existence evidence is
an open risk**. No payment request, account probe or private personal record was
acquired to narrow that risk.

Deliberate structural acceptance permits each of the `10^17` decimal bodies with
its unique control completion, including all-zero bodies and arbitrary three-digit
field combinations. Institution/product/plaza allocation, bank-specific account
formation, account existence and holder identification remain unverified. This
is the false-positive exposure of this API, rather than an invented universal
bank-directory restriction. A checksum match is only a transcription check.

CLABE is distinct from IBAN, BIC, ABA RTN, PAN and Mexican national/tax identifiers.
Detection is scoped structural matching: collisions do not establish a holder,
account or country. No automatic conversion or external existence capability is
provided. Bank and electronic-money product meanings are not interchangeable.

**Independent verification.**

[Test source notes and builders](../../tests/MX/Clabe/README.md) retain the official
example and independent full-code congruences. Tests were authored before the
validator: all ten controls, each data position, every institution/plaza field
shape, leading/all zeros, checksum mutations, ASCII and length boundaries,
redaction, masking, typed argument privacy and 2,008 independently computed seed rows.

Only small factual examples and synthetic vectors are committed. No full
regulatory PDF, bank directory, real private account data or third-party library
implementation is bundled.

<a id="mx-curp-provenance"></a>

## Mexican Clave Única de Registro de Población

`mx.curp` · `Stdnum\MX\Curp`

**Encoded fields.** `dateCode(): string` preserves YYMMDD. `usesPre2000Band(): bool` reads the numeric differentiator. Digits indicate a date before 2000. Letters indicate 2000 or later. Neither band fixes a century. `encodedBirthDate(): ?DateTimeImmutable` requires a reference day supplied explicitly when parsing. It returns a date only for the shared A–J band when exactly one complete date since 1 January 2000 fits through that day. For example, 01-02-03 admits a second date on 3 February 2101. For 00-02-29 the next possible date is in 2400. The comparison day cannot supply this missing parser reference.

The numeric band admits multiple earlier centuries. K–Z occur in the older table only, and the identifier does not identify its edition. All these cases and an omitted reference yield null. Detection checks future dates against the scan clock, but only an explicit `now` bounds the reading. PHP object serialization preserves that explicit bound. Canonical text, JSON and database storage lose it. Supply the bound again when parsing or revalidating a matching object.

**Upgrading from 0.3.0.** Native PHP payloads from detection in 0.3.0 can contain the scan day even when the caller omitted `now`. Restoration keeps that recorded day, so a qualifying A–J value may yield a date where a fresh implicit scan would return `null`. Reparse the canonical text without `now` to discard the historical bound.

`birthplaceCode(): string` preserves both letters including DF and NE. The [2018 Instructivo, Tercero](https://sidof.segob.gob.mx/notas/docFuente/5526717) names “Clave Única de Registro de Población” and specifies “Sexo: H para hombre y M para mujer” and “Lugar de nacimiento codificado en dos posiciones”. `sexCode(): string` also preserves X. `encodedSex(): ?EncodedSex` returns Male for H, Female for M and null for X. Use the original code when X matters. See the later evidence for position 11 below.

The default reference day for the future-date check is today in UTC. An explicit `now` supplies its own calendar day.

RENAPO CURP with historical century discriminators, civil-date and birthplace checks; the final digit is opaque.

**Generation.** Pre-2000 February 1984 synthetic civil profile for the locally invented name Lina Vela Roca; M, DF, homonym slot 0 and opaque decimal ending.

**PARTIAL.** `mx.curp` is the personal registration key administered by the Secretaría de Gobernación through RENAPO. Article 91 of the Ley General de Población calls the CURP a “secuencia alfanumérica de 18 caracteres”. Article 91 Bis also provides for a credential containing biometrics. This validator reads the key alone. The SAT taxpayer registration code has a separate contract (`mx.rfc`). [2025 amendment, Article Segundo](https://sidof.segob.gob.mx/notas/docFuente/5763157)

**Positions, periods and source grades.**

- **1–4.** SOURCED, 2018 instrument, Tercero, and 2021 Rules pp. 9–12. Uppercase ASCII initial, internal vowel or X, second surname initial, given-name initial. RENAPO's exception rules substitute X for an unavailable component, a leading Ñ, certain special characters and an inconvenient second character. Accept `[A-Z][AEIOUX][A-Z]{2}`. Legal names are unavailable to the validator.

- **5–10.** SOURCED, Tercero; future refusal is the project birth-date policy. Six digits YYMMDD. Preserve month and day zeros and require a possible Gregorian date. The differentiation position identifies a side of the 2000 boundary. For an alphabetic differentiator, reject only if the earliest possible date exceeds the reference civil date. For a numeric differentiator, an exact historical century cannot be recovered. The Gregorian 2000 cycle tests whether the month and day are possible at all for a given YY, including 00.

- **11.** SOURCED for H/M and documented X use. H and M in the 2018 instrument; also X. The official equality-programme report records 154 RENAPO resolutions for X in January 2023–June 2024. The health ministry's January 2026 emergency-report guide, p.16, independently reads H/M/X from this position. Its separate clinical sex variable has different meanings.

- **12–13.** SOURCED, 2021 Rules p.117 and 2006 pp.67–68. Exact case-sensitive codes AS BC BS CC CL CM CS CH DF DG GT GR HG JC MC MN MS NT NL OC PL QT QR SP SL SR TC TS TL VZ YN ZS NE. Annex 03 names DF for Distrito Federal or Ciudad de México and NE for birth abroad. The 2006 manual, annex 4, describes NE as the usual foreign-birth code. Any exceptional older foreign allocation outside this catalogue remains an untested rejection risk.

- **14–16.** SOURCED, 2018 Tercero and 2021 Rules pp.12–13. Three internal consonants of the two surnames and given name. X can substitute for Ñ, absent surnames/consonants and special characters. No inference about the names of the holder.

- **17.** SOURCED separately for the two published ranges. Digit for pre-2000 births, letter from 2000 onwards. The March 2006 manual p.5 specifies A–Z; 2018 Tercero and 2021 Rules p.14 specify A–J. The period of assignment cannot be determined from the date of birth. Keep A–Z in the combined historical contract; modern K–Z unallocated suffixes can pass.

- **18.** SOURCED decimal alphabet; UNSOURCED arithmetic (`mx-curp-control`). One ASCII digit. The 2021 Rules p.14 say it “consistirá en un número que va del 0 al 9”. Neither these rules, the 2006 manual nor the examined 2018/2021 instruments supplied the symbol weights, modulus and exceptions required to verify its numerical value.

The issuing instrument names “Clave Única de Registro de Población” and requires a date followed by the sex, place, internal consonants and differentiation fields. The amended instrument covers temporary assignments to specified repatriated and foreign applicants. Its validity periods and automatic transitions concern registration status. The key cannot determine that status. The package accepts the continuous uppercase ASCII representation and preserves all positions. The manual specifies uppercase unaccented capture and the Rules explicitly map special characters. No separators, outer whitespace or lowercase spellings are normalized. [2018 Instructivo, Tercero and Cuarto](https://sidof.segob.gob.mx/notas/docFuente/5526717), [2021 amendment](https://sidof.segob.gob.mx/notas/docFuente/5632965), [RENAPO 2021 Rules](https://www.gob.mx/cms/uploads/attachment/file/960109/Reglas_para_la_Ejecucion_de_los_Procedimientos_para_la_Asignacion_de_la_CURP.pdf), [2006 historical manual](https://www.ordenjuridico.gob.mx/Federal/PE/APF/APC/SEGOB/Instructivos/InstructivoNormativo.pdf), [SEGOB/CONAPRED programme results](https://sindis.conapred.gob.mx/wp-content/uploads/2024/08/PRONAIND-InformeAvancesResultados_2023_2024.pdf), [Health Ministry guide](https://gobi.salud.gob.mx/gobi/guias/egresos_urgencias_lesiones/urgencias/GIIS-B014-03-07.pdf?v=2026.02.05)

**Reality, examples and generation.**

SEGOB designates the Ricardo Alamán example “Ejemplo hipotético”. The Tlaxcala CURP coordination office prints its full digit. The 2006 RENAPO manual p.9 and the Veracruz education authority's 2008 instructions p.22 supply two further worked examples. They cover numeric and alphabetic differentiators and two birthplaces. The Veracruz instructions caution against deriving a key from their illustration. The published terminal digits are fixture data; the examples do not establish the universal calculation. No identifier, name or demographic record was looked up. [SEGOB hypothetical example](https://www.gob.mx/segob/acciones-y-programas/clave-unica-de-registro-de-poblacion-curp), [Tlaxcala coordination guide](https://evaluacion.septlaxcala.gob.mx/docs/CURP.pdf), [Veracruz state education instructions](https://www.sev.gob.mx/difusion/escuelas_particulares/instructivo_050808.pdf)

All ten decimal endings are accepted. If a particular body admits one control, nine other endings pass locally. Names inconsistent with the encoded letters, unissued differentiators, records without a matching holder and expired temporary keys can also pass. Missing personal-population reality evidence leaves an unquantified false-negative risk for exceptions and historical encodings. Detection corroborates embedded date and region only. RENAPO assigns the last two positions and operates the registry. The library offers the bounded structural profile below. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Apply the SEGOB name rules to a locally invented name, Lina Vela Roca. Vela contributes VE and L, Roca contributes R and C, and Lina contributes L and N. Choose a day in February 1984, the M sex marker, DF birthplace and pre-2000 differentiator 0. Choose the final decimal position locally. The written reference day limits the birth day and dates before 1 February 1984 fail before seeding. There is no assurance of a registered name, valid RENAPO control, allocated homonym or fictional holder. [RENAPO fields and periods above](#mx-curp-provenance) · [Deterministic generation and time](../development/architecture.md#deterministic-generation-and-time)

<a id="mx-codigo-postal-provenance"></a>

## Mexican código postal

`mx.codigo_postal` · `Stdnum\MX\CodigoPostal`

`mx.codigo_postal` represents the five-position national field used by Servicio Postal Mexicano. The UPU country sheet labels it “Postcode” and specifies “5 digits to left of locality name”. It prints 02860 and 77520. **SOURCED** for five contiguous decimal positions and significant leading zeros. The state abbreviation after the locality is a different address component. [UPU Mexico](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mexEn.pdf)

**Range and generation.** INEGI's cadastral data dictionary accepts 00001–99999 for its geographic-address field derived from postal data. The insurance commission prescribes 01000–99999 for its own reporting field. These bounds concern different reporting contexts. The national postal profile checks the five-digit structure and can therefore accept unused prefixes and 00000. The Faker draws once from 01000–99999 and preserves five positions. Neither a syntactically valid input nor a generated example identifies an assigned delivery area. [INEGI, Diccionario de datos catastrales](https://www.inegi.org.mx/contenidos/productos/prod_serv/contenidos/espanol/bvinegi/productos/nueva_estruc/889463675969.pdf) · [CNSF reporting annex](https://lisfcusf.cnsf.gob.mx/CUSF/A_5_1_6_A)

<a id="mx-passport-provenance"></a>

## Mexican passport numbers: assigned number versus booklet serial

`mx.passport` · `Stdnum\MX\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**:
`mx.passport` / `Stdnum\MX\Passport` accepts exactly
`(?:[A-Z][0-9]{8}|[0-9]{11})`. These are separately **CORROBORATED** ordinary
passport representations: a modern uppercase ASCII letter followed by eight
decimal digits, and an eleven-decimal historical assigned number. Significant
leading zeros and all-zero bodies remain intact. Input is exact bare text;
there is no trimming, case conversion, separator removal or Unicode repair.

The modern envelope is expressly described by a receiving authority in March
2024. It is not a complete SRE issuing specification or a claim that every
2026 document has that syntax. Historical eleven-digit numbers are documented
for older E/F and early G books. Neither envelope determines a document's class
or generation. Overlapping issuance prevents an invented date cutoff.

The **LEXICAL_ONLY** Faker chooses fixed `G` and draws eight decimals within
the corroborated one-letter/eight-digit receiving representation. The choice
of G makes no document-model, class or allocation claim. This lexical subset
is independent of the parser's historical numeric arm. It does not claim
current allocations or that synthetic values are reserved, unassigned, unique
or safe holder identities.

**Issuer identity and separate fields.**

No holder search, personal-number
existence query, submission or issued-population dataset was used.

1. **SRE electronic-passport agreement, 2021 — SOURCED field identity and
   booklet rule, not assigned-number grammar.** The
   [agreement establishing the contents of Mexican electronic passports](https://sidof.segob.gob.mx/notas/docFuente/5630645),
   signed 21 September 2021, distinguishes ordinary, official and diplomatic
   documents in PRIMERO–TERCERO. It introduces progressive electronic issuance
   during the last four months of 2021 and separately preserves the validity
   of older non-electronic machine-readable books through their validity
   periods. That is historical context, not an eligibility check in this API.

TERCERO III.2(e) identifies **“el número de pasaporte asignado”** in the
   multiple-laser-image window. III.3(a) and (i) identify the personalized
   passport-number field; III.3(b) separately lists CURP, and III.3(h) separately
   lists the machine-readable zone. III.1 separately describes the
   polycarbonate-sheet serial. None of those provisions gives the full
   assigned-number alphabet, width or allocation rule.

III.4 describes a laser-perforated serial on the interior pages, while V
   explicitly calls the back-cover barcode/perforated value the **“número de
   libreta que comienza con la letra N seguida de 8 dígitos”**. This is a
   **SOURCED booklet-serial rule**. It does not make N compulsory for the
   assigned number. The parser accepts N-plus-eight by the independently
   described modern envelope; its grammar is not imported from this serial.

2. **SRE machine-readable-passport agreement, 2000 — SOURCED historical
   identity bridge.** The
   [12 October 2000 agreement, CUARTO III](https://sre.gob.mx/images/stories/marconormativodoc/dof121000.pdf)
   names **“el número del pasaporte”** among personalized data. TERCERO IV and
   VI separately identify the OCR/barcoded and perforated booklet number.
   CUARTO I separately identifies CURP and VI the machine-readable zone. The
   eight-page publication was acquired and its ordinary-book annex inspected;
   its illustrations are not generalized into an exhaustive lexical grammar.
   Its SHA-256 is
   `85f908db728389a42982acd4b7d3d009ec284d4b6d61b310bbc4825b5a42f13b`.

**Independent receiving evidence and generation boundaries.**

3. **Modern ordinary assigned number — CORROBORATED, Canadian Embassy
   receiving guidance.** The Embassy's
   [15 March 2024 eTA guide, part 2(B), question 1](https://canadaenmexico.com/2024/03/guia-para-tramitar-eta/)
   explicitly names **“En el pasaporte mexicano ordinario”**, identifies the
   upper-right passport-number field beneath Pasaporte No., and says it
   **“está formado por una letra y ocho números”**. It separately tells readers
   not to substitute a number from the first page or the bottom of the
   photograph page, and to omit spaces and special characters.

Publisher identity was checked independently: the official
   [Global Affairs Canada embassy page](https://www.international.gc.ca/country-pays/mexico-mexique/mexico_city-mexico.aspx?lang=eng)
   links its Spanish @EmbCanMexico account; the
   [account profile](https://x.com/EmbCanMexico/with_replies) identifies the
   embassy and displays canadaenmexico.com. The website's self-description
   alone was not used to establish its official role.

The guide's actual linked illustration was acquired and visually inspected:
   a blank-holder ordinary ePassport with a silhouette, P/MEX labels and
   fictional **N00000000** in the assigned Passport No. field. This
   corroborates uppercase ASCII representation, leading zeros and the field
   identity; the explicit sentence supplies the width and positional rule.
   Neither it nor the illustration gives a complete prefix catalogue. The
   receiving authority is not SRE, so the enforced envelope remains
   **CORROBORATED**, not SOURCED.

4. **Historical eleven-digit assigned numbers — CORROBORATED, separate
   official receiving witness.** The actual
   [Texas DMV 2018 FDR Level I Job Aid](https://www.txdmv.gov/sites/default/files/body-files/FDR_Level_I_Job_Aid_2018.pdf),
   pages 120–125, distinguishes Mexican passports from the adjoining documents.
   Page 123 describes the F-series bio page: **“The PASSPORT number is
   11-digits, with the first 2 digits denoting the year of issuance.”** The
   booklet number on the rear endpaper is explicitly different. Page 120
   describes eleven digits as typical of the older E series. Page 124
   documents the same eleven-digit representation for early G books, with
   only its last nine digits in the MRZ. The truncated MRZ field does not
   qualify a nine-digit bare national number.

Page 121 records late-2012 revised E books with equal booklet and passport
   numbers. Page 124 records later G books using the booklet number as the
   assigned number and expressly describes simultaneous use of the two
   layouts. Neither statement establishes an exact universal changeover
   date or imports every booklet allocation into the assigned-number parser.
   Later technical-library copies of this guide count as the same lineage,
   not independent corroboration. This is a receiving publication, not an
   SRE issuing rule. The acquired original has 16,324,626 bytes, SHA-256
   `2659254d52c84ac2602d6a4d104a4c80ddd8fbec9e014a4086714f33e990f5d1`.

5. **Ordinary model context — CORROBORATED.**
   [PRADO MEX-AO-02004](https://www.consilium.europa.eu/prado/en/MEX-AO-02004/index.html)
   identifies an ordinary PASAPORTE model first issued on 27 August 2012 and
   describes it as **“G Series, 2012 model”**. This supplies ordinary-model
   context; the G-series model name does not establish an assigned-number
   G prefix. It is not the formation source for the Faker's chosen G lexical
   subset and does not source universal allocations. The separate
   [2008 model](https://www.consilium.europa.eu/prado/en/MEX-AO-02003/index.html)
   and [2016 J-series ordinary model](https://www.consilium.europa.eu/prado/en/MEX-AO-03001/index.html)
   were also inspected. Their model codes, page counts and first-issue dates
   are not passport-number characters or a complete production catalogue.

The bounded update search included SRE electronic-passport and consular pages,
the 2021 agreement, its 2000 predecessor, current official document listings
and 2025–2026 changes. It did not obtain a later exhaustive assigned-number
formation specification. That is an evidence limitation, not a claim that
such specifications were never published. A consular web page that returned a
bot challenge was not treated as acquired full text.

**Per-rule decisions and reproducible independent vectors.**

- **One uppercase ASCII letter plus eight decimals, width nine (`mx-passport-modern-lexical-envelope`).** **CORROBORATED**, enforced; Canadian Embassy explicit ordinary-number description and inspected fictional illustration, with PRADO model context. The guide and its image are one lineage. Accepts unallocated prefixes and all-zero serials. Other genuine generations or exceptional representations may be refused; no population-completeness claim.

- **Eleven ASCII decimals on historical E/F/early-G books (`mx-passport-historical-numeric-envelope`).** **CORROBORATED**, enforced as a historical lexical envelope; actual Texas DMV receiving guide, with independent SRE field identity. Copies of that guide are not extra witnesses. Accepts arbitrary year-like prefixes and serials. Does not prove a date, an issued number or applicability to every historical book.

- **A compulsory N prefix from the 2021 agreement.** **SOURCED for booklet serial only**, rejected for assigned-number validation. Imposing it would exclude independently documented other ordinary families.

- **Exact prefix allocations, year/serial restrictions, one-letter/seven-digit assigned numbers and full generation/class catalogue (`mx-passport-allocation-history`).** **UNSOURCED**, not enforced or generated from an inferred rule. The parser can accept shapes from non-ordinary classes and cannot classify them. Genuine unsupported historical or exceptional shapes remain outside the qualified scope.

- **CURP arithmetic, a bare numeric nine-character MRZ truncation, or an adjacent MRZ check digit.** Identified as separate fields; not imported. Accepting or rejecting the assigned number through those other fields would change its identity and scope.

The independently constructed Faker chooses fixed G within the corroborated
modern receiving envelope and makes eight local portable PRNG decimal draws.
Seed 42 gives **G64861526**. Its 100,000,000 lexical
possibilities are not claimed as the current issuing domain. Explicit seeds
retain local RNG state, a null seed follows the established single global
seed draw, and the clock is ignored. Eleven-digit historical numbers are
accepted by the parser but are not generated.

**Residual exposure, reality gap and sensitive-data boundary.**

There is no national checksum in the qualified evidence and none is invented.
The historical year-like prefix is retained as text, without date inference
or rejection. The two envelopes accept 102,600,000,000 strings, including
unallocated values and overlapping classes. Document class, generation and
current use cannot be inferred from a bare successful parse.

No personal issued-population existence oracle or issuer reality test was
obtained; that missing reality test remains an explicit open risk for every
rejecting rule. Official field descriptions and fictional illustrations
support bounded representation, not freedom from false negatives. Parsing
or generation guarantees no issuance, authenticity, assignment, ownership,
identity, uniqueness, status, expiry or travel eligibility.

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. TD3
processes full MRZ lines independently and does not consume these historical
national-number assumptions.

<a id="mx-rfc-provenance"></a>

## Mexican RFC technical structure and generic keys

`mx.rfc` · `Stdnum\MX\Rfc`

Sources were reviewed on 13 November 2026. An undated live technical resource is
identified by retrieval date; no edition or effective date is invented.

- **Exact technical character domain, two widths, suffix and month/day ranges.** [SAT `tdCFDI.xsd`](https://www.sat.gob.mx/sitio_internet/cfd/tipoDatos/tdCFDI/tdCFDI.xsd), actual XML types `t_RFC`, `t_RFC_PM`, `t_RFC_PF`. The annotation names the identifier: “Tipo definido para expresar claves del Registro Federal de Contribuyentes”. SOURCED technical RFC grammar. It is a structural representation, not an all-issued allocation procedure or a registry verdict.

- **Person/company register identity and textual fields.** [SAT, Estructura de la clave en el Registro Federal de Contribuyentes](https://wwwmat.sat.gob.mx/cs/Satellite?blobcol=urldata&blobkey=id&blobtable=MungoBlobs&blobwhere=1461176322651&ssbinary=true), pp1–2. Its title names this exact register; its two diagrams distinguish personas físicas/morales and give `XEXT990101NI4` / `EXT990101NI4`. SOURCED field identity, ordinary widths and illustrative specimens. The date prose has a four/six-character editorial inconsistency; the diagrams and explicit year/month/day instructions supply six positions. No name-allocation rule is inferred from the illustrations.

- **Tax purpose.** [SAT RFC verification service description](https://wwwmat.sat.gob.mx/aplicacion/79615/valida-en-linea-rfc%C2%B4s-uno-a-uno-o-de-manera-masiva-hasta-5-mil-registros) expressly names the RFC and cites Código Fiscal de la Federación art 27. SOURCED tax-register identity. The service description distinguishes 12/13 positions and states that its result concerns presence in the taxpayer register. No service query is performed.

- **CFDI generic keys.** [RMF 2026, DOF 28 December 2025, rule 2.7.1.23](https://www.sat.gob.mx/minisitio/NormatividadRMFyRGCE/documentos2026/rmf/rmf/RMF_2026-DOF-28122025.pdf); the heading names “Clave en el RFC genérica en CFDI y con residentes en el extranjero”. SOURCED `XAXX010101000` and `XEXX010101000` and their contexts. They are prescribed literals, not checksum constructions.

- **Foreign shareholder/associate generic keys.** [RMF 2026 current third-amendment compilation, 2 October 2026, rule 2.4.3](https://sat.gob.mx/minisitio/NormatividadRMFyRGCE/documentos2026/rmf/compiladas/Compilado_Tercera_Modificacion_a_la-Resolucion_Miscelanea_Fiscal_para_2026.pdf), p101, expressly specifies `EXT990101NI1` and `EXTF900101NI1`; rule 2.7.1.23 at p140 retains the other pair. [First amendment to Anexo 2, DOF 17 July 2026](https://www.sat.gob.mx/minisitio/NormatividadRMFyRGCE/documentos2026/rmf/anexos/Primera-Modificacion-Anexo-2-DOF-17072026.pdf), pp11–12, distinguishes the natural/legal-person contexts. SOURCED current key/context confirmation. SAT warns that its compilation is explanatory; the DOF publications remain the legal texts.

- **Current technical setting.** [SAT Anexo 20/CFDI portal](https://wwwmatnp.sat.gob.mx/consultas/35025/formato-de-factura-electronica-%28anexo-20%29) identifies CFDI 4.0 as the operative version since 1 April 2023. [SAT's current normative index](https://www.sat.gob.mx/minisitio/NormatividadRMFyRGCE/normatividad_rmf_rgce2026.html) lists the published first/second/third amendments 9 July/1 October/2 October 2026. Its fourth advance text 29 October and fifth advance text 5 November concern other rules, without changing these RFC generic clauses. SOURCED technical/current-context review, not an invented XSD revision date or certification of every fiscal workflow.

- **Boundary tolerance, mask, safe errors and textual storage.** Library policy. SAT XML whitespace collapse supports ordinary boundary-space tolerance; the explicit six-ASCII-character tolerance is the library's documented input policy. Presentation policy only. Internal whitespace, lowercase, decomposed `N` + combining tilde and unrelated Unicode characters are refused.

**Arithmetic, generation and deliberate broader acceptance.**

The source search covered the supplied SAT verification, Anexo 20 and generic-rule
pages, the actual live RFC XSD definitions, the current 2026 normative index,
published RMF and current third-amendment compilation, the first amended Anexo 2,
and searches for `RFC dígito verificador`, `algoritmo`, `homoclave` and the
historical IFAI folios 0610100135506 and 0610100109008. Historical SAT-authored
responses do describe homonym and verifier calculations: copies of the
[18 October 2006 response](https://www.mariovaldez.net/files/IFAI%200610100135506%20065%20Algoritmo%20para%20generar%20el%20RFC%20con%20homoclave%20para%20personas%20fisicas%20y%20morales.pdf)
and [2008 review 3613/08](https://www.mariovaldez.net/files/IFAI%200610100109008%203613-08%20Reglas%20de%20la%20conformacion%20de%20la%20clave%20de%20RFC.pdf)
were inspected on a third-party mirror. Their original competent-host artefacts
and a complete current applicability/exception contract were not acquired.
This is a provenance and applicability gap, not a claim that no calculation has
ever been published. They supply historical generation evidence. Their dated arithmetic adds no rejection to the validator.

**UNSOURCED acceptance residual `mx-rfc-control`:** validation accepts
every value satisfying the sourced technical grammar and numeric month/day
ranges. It accepts all eleven syntactically allowed final characters for an
otherwise fixed body, rather than asserting one calculated verifier; it does
not check the first two homoclave characters against names or SAT allocation.
It also accepts impossible Gregorian dates such as 31 February, and cannot
establish a century or future date. This buys false-positive exposure against
ordinary formation rules, historical conventions and allocation not qualified
here. The complete extra population cannot be quantified against an unacquired
all-issued rule set. A positive result is deliberately weaker than ordinary
full formation, registration or CFDI eligibility.

The two SAT structure examples and four prescribed generic keys are the bounded
issued-example specimens. No taxpayer existence service was queried and no issued
personal-identity corpus was collected. The missing broader issued-population,
historical and special-convention evidence remains an explicit open risk;
published specimens do not prove that every real RFC is accepted. Alternative
widths and incomplete RFCs without homoclave are outside this technical contract.
The [FONACOT form profile](../guide/americas-and-australia.md#mexican-forms)
compares the shared prefix literally. For a non-generic personal RFC, a prefix containing `Ñ` or `&` cannot match a CURP. The comparison returns `false` and the candidate method returns `null`. To try building a CURP, supply the eight remaining characters and a reference date. CLABE, PAN and GSTIN remain distinct.

**Independent tests and comparisons.**

`tests/MX/Rfc/NativeTest.php` was authored before `Rfc` and first produced ten
assertion failures because the class was absent. It covers the official
illustrations/generics, every suffix symbol, `Ñ` and `&` at each prefix position,
two-digit year boundaries, month/day ranges and deliberate calendar relaxation,
exact normalization, width, raw input bounds, masking, serialization, textual
getters and sensitive redacted errors. `TestVectors.php` contains fixed
authority examples and synthetic lexical probes, never values obtained from a
Faker or validator. `verify-faults.py` applies six actual class-copy defects,
checks applied bytes and executed source paths, requires genuine assertion RED,
then exact-restored GREEN. Original source and dependencies are not mutated.

`compare-oracles.py` reproducibly executes pinned Python 2.2 and stdnum-js1.16.0
against 34 fixed probes, verifies the archive digests and actual module paths,
and proves every arm accepts an authority specimen and rejects punctuation.
Seven observations differ: three Gregorian-invalid date codes are accepted by
this technical range contract; the two oracles admit a terminal`B` for a
twelve-character probe, a hyphenated probe and two lowercase probes that PHP
rejects. This is PARTIAL identity coverage, not semantic parity. Oracles remain
dev-only comparisons; no foreign implementation is transcribed into runtime.

No allocation, active status, identity, uniqueness, reservation,
nonassignment, fiscal standing or legal eligibility guarantee is made. Native
JSON/Stringable return canonical raw text by contract. Runtime code performs
no authority lookup.

**Historical corporate generation.** The 2006 SAT response calls the legal-person field an RFC with “un espacio, tres letras y seis dígitos para Personas Morales”. The name rule, annexes I–III and terminal procedure qualify five synthetic cases for the invented company LUNA COBRE SUR. The three initials are LCS. The overlapping-product sum for its full name is 2018, giving the two-position differentiator 1J. The five incorporation dates, 15–19 October 2005, yield modulo-11 residues 3, 7, 0, 4 and 8 with the leading space restored for calculation. All five avoid the ambiguous exceptional residue in the historical text. One draw selects a scenario. The dated response survives on a third-party mirror, with related IFAI appeal records. Grade the historic arithmetic CORROBORATED. No current CFDI eligibility, actual corporate name, homonym allocation or SAT-issued value is asserted. The independent test builder recomputes each case from the name and day. [SAT historical instruction](https://www.mariovaldez.net/files/IFAI%200610100135506%20065%20Algoritmo%20para%20generar%20el%20RFC%20con%20homoclave%20para%20personas%20fisicas%20y%20morales.pdf) · [IFAI review 3613/08](https://www.mariovaldez.net/files/IFAI%200610100109008%203613-08%20Reglas%20de%20la%20conformacion%20de%20la%20clave%20de%20RFC.pdf)
