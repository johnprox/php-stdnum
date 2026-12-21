# Argentina

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Argentina Clave Bancaria Uniforme](#ar-cbu-provenance)
- [Argentina Clave Virtual Uniforme](#ar-cvu-provenance)
- [Argentine Clave Única de Identificación Tributaria](#ar-cuit-provenance)
- [Argentine Código Postal Argentino](#ar-cpa-provenance)
- [Argentine Documento Nacional de Identidad](#ar-dni-provenance)
- [Argentine ordinary electronic passport numbers](#ar-passport-provenance)

<a id="ar-cbu-provenance"></a>

## Argentina Clave Bancaria Uniforme

`ar.cbu` · `Stdnum\AR\Cbu`

Exactly 22 bare ASCII digits: institution 3,branch 4,control 1,account identification 13,control 1;000 identifies separate CVU and is excluded.

**Generation.** Institution 001..999 followed by 4 branch and 13 account digit draws, then independent block controls. Opaque structural fields, without allocation directory.

- **SOURCED — exact identity and 22-digit width.** BCRA's
  [CBU page](https://www.bcra.gob.ar/clave-bancaria-uniforme-cbu/) names
  “Clave Bancaria Uniforme (CBU)” and defines the bank-account key as 22 digits.
  Its linked [Sistema Nacional de Pagos – Servicios de Pago](https://www.bcra.gob.ar/archivos/Pdfs/Texord/t-snp-spd.pdf)
  section 1 is specifically about that bank-account identifier, not CVU, a card
  number or an account lookup. The as-served cover says “Texto ordenado al
  18/08/2025”, last incorporated Communication A8303. Section 1 is version 2,
  effective **20 August 2025**. These dates describe different things.
- **SOURCED — fields and independent controls.** Consolidated
  §1.1.1.1–1.1.1.3 specify the clearing-house-assigned institution number (3),
  branch number (4), and control over those seven positions (1).
  §1.1.2.1–1.1.2.2 specify account identification (13) and its own control (1).
  The paragraph following these clauses requires clave10, ponderador9713.
  No leading zero is discarded. The 13-digit account field is opaque: no
  universal account type/currency subfields or bank-specific formation are
  imposed. The source's institutional assignment requirement is not a licence
  to fabricate an allocation whitelist from examples.
- **SOURCED — MOD10 orientation and worked arithmetic.** BCRA-hosted
  [CIMPRA016](https://www.bcra.gob.ar/archivos/Pdfs/Medios_pago/SNP3016.pdf),
  dated 3 April 1998, downloaded with last-modification footer 9 February 2015,
  §4, printed pp23–24, names CBU and its control procedure. Starting with the
  rightmost body digit, weights are 3,1,7,9, repeated toward the left. Thus the
  seven-digit body's left-to-right vector is `[7,1,3,9,7,1,3]`, and the
  thirteen-digit body's is `[3,9,7,1,3,9,7,1,3,9,7,1,3]`. Each control is the
  complement modulo 10 of that block's weighted sum. The published body
  `0205134291005` has sum 134 and control 6. The one-position decimal domain and
  MOD10 imply control 0 for remainder 0; that is a mathematical interpretation,
  not a separately quoted zero-case sentence in the reviewed CBU text. No
  cheque, Luhn or Mexican CLABE rule is used to fill that interpretation.
- **SOURCED marker; CORROBORATED CBU exclusion — CVU separation.** The
  [CVU page](https://www.bcra.gob.ar/clave-virtual-uniforme-cvu/) and consolidated
  section 2 name a separate virtual key. §2.3.1.1 specifies the three-position
  “Código que indica clave virtual”, completed with `000`. §2.3.1.2 has a
  four-position PSP code; §2.3.2.1 reserves a zero and §2.3.2.2 has twelve
  customer positions. Its controls refer back to CBU arithmetic. Section 2's
  first page is A7533 version 1, effective 30 June 2022; its second page is A8303
  version 2, effective 20 August 2025. Refusing `000` in `Cbu` is the source-grounded
  identity boundary inferred from this explicit marker, **not a quotation of
  a separate blanket CBU-prefix prohibition or proof about all historical
  allocations**. The inferred rejection is recorded separately as
  `ar-cbu-virtual-marker-separation` in the existing provenance registry; the
  marker's grade is not silently transferred to that broader conclusion.
  Every such input is outside this selected type, including
  checksum-correct shapes with a wrong CVU reserved field. Rejection asserts
  neither valid CVU nor PSP assignment. No other institution/branch/account
  allocation rejection is added.
- **SOURCED — history and currency qualification.**
  [Communication A2622](https://www.argentina.gob.ar/normativa/nacional/comunicaci%C3%B3n-2622-1997-47564/texto),
  14 November 1997, published 28 November 1997, identifies the same CBU and original
  block formula. The current correlation table retains it for §1.1.1/1.1.2.
  [B8159](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/B8159.pdf), 10 March 2004,
  allows one year to reformulate CBU after relevant merger/transformation or
  asset/liability-transfer changes; no current-directory ban can be inferred.
  [A7533](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/A7533.pdf), 29 June 2022,
  consolidated these CBU/CVU rules with effect 30 June 2022.
  [A8303](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/A8303.pdf), 19 August 2025,
  supplied replacement pages effective 20 August 2025.
  [C101051](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/C101051.pdf),
  2 October 2025, corrects only §7.2.3 card/subacquirer settlement, effective
  3 October 2025; the served consolidation includes that correction. No newer
  formation change was identified in this issuer-linked edition and reviewed
  amendment history/search. This is bounded, dated currency verification,
  not a claim about every later BCRA publication. The consolidated payload is
  1,687,400 bytes, SHA256
  `4c656247d668d81d8323e99235ffdcfe2e3e0f838121762a4cd92d5e7d3cbf63`.
- **SOURCED — published illustrative witness.**
  [A2741](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/a2741.pdf), 27 July 1998,
  section III 1.3.2, printed p21, explicitly illustrates CBU with first block
  `01101382` and second block `02011100377664`. The complete example
  `0110138202011100377664` independently pins both orientations and field zeros.
  It is an illustrative specimen, not collected customer data or an assertion
  of a current account. Its historical two-line display is not turned into an
  invented generic space/hyphen normalization rule. The arithmetic publication
  is 549,272 bytes, SHA256
  `10166f08ba5fa22a6d47c8e652bbb124453d3d08d0ff399ca3feecd152c1aca2`;
  A2741 is 282,470 bytes, SHA256
  `1b100c95a586ca3ad82f570b9556c1da366ba79f524fe5843aca040d0d886b9d`.
- **Library input, presentation and facet policies.** The original-input byte
  bound applies first. Nondecimal, Unicode-digit, separated or wrapped input is
  `InvalidFormat`; numeric wrong width is `InvalidLength`; the virtual marker is
  `InvalidComponent`; either incorrect block control is `InvalidChecksum`.
  Raw/Masked are the only formats; `compact()` is identity. Masked output
  redacts all 22 positions. JSON/Stringable and explicit canonical serialization
  disclose canonical text under the existing contracts. Bank describes the
  account-key purpose the authority names, never a bank licence, holder, account
  status or payment capability. Detection offers checksum corroboration under
  explicit scopes; there is no existence-verification capability.

**Generation**

**CONTROL_CONSTRAINED.** The published shape and two independent controls qualify
local synthetic construction, not an issuer-approved test-account catalogue.
One local `nextInt(1,999)` draw gives the padded institution string; seventeen
decimal draws give four branch and thirteen account digits. Both controls are
constructed afterward. These 18 draws preserve existing uint32 mulberry32 seed
normalization, explicit-seed global-MT isolation and the single null-seed global
draw. `now` is accepted and ignored without inspection. No retries or lookups
are needed.

The broad mathematical acceptance/generation domain has
`999 × 10^4 × 10^13` body combinations, each with one pair of controls. It
deliberately includes unqualified institution/branch/account strings and all-zero
branch/account fields, rather than inventing allocation restrictions. This is
substantial false-positive exposure relative to actual assigned accounts.
Neither parsing nor generation promises issuance, nonassignment, uniqueness,
reservation, ownership, account existence, current status or transfer eligibility.
Generated strings may coincide with real accounts and are never submitted to a
bank, authority or payment service.

**Reality evidence and remaining risks.**

The complete published BCRA illustration passes every rejecting structural rule;
the separate published account block corroborates its control independently.
This is bounded issued-example evidence only. **Broader real-issued and historical-prefix
coverage remains an open risk**, including the `000` identity inference. No
public account-existence oracle or private account corpus was used. No universal
absence-of-false-negatives claim follows from one illustration or synthetic data.

remain explicit here.

The [independent builder and tests](../../tests/AR/Cbu/README.md) enumerate full-code
congruences, all ten possible controls in each block, positional substitutions,
zeros, width/ASCII boundaries and 72 seed expectations without importing this
implementation or external libraries. They preceded production code and went
RED on its absence. Source-only fault and conservative mutation results belong
to the delivery, not to this design statement. Python/JS mappings denote actual
pinned module identity and partial coverage; external libraries are comparison
oracles, never normative authority. Only minimal attributed facts and synthetic
fixtures are retained; no complete regulatory PDF or account dataset is bundled.

<a id="ar-cvu-provenance"></a>

## Argentina Clave Virtual Uniforme

`ar.cvu` · `Stdnum\AR\Cvu`

- **SOURCED — identity, width and block fields.** BCRA's
  [CVU page](https://www.bcra.gob.ar/clave-virtual-uniforme-cvu/) names
  “Clave Virtual Uniforme (CVU)” and specifies 22 digits. The linked
  [SNP Servicios de Pago](https://www.bcra.gob.ar/archivos/Pdfs/Texord/t-snp-spd.pdf),
  section 2, states “La CVU tendrá el mismo formato que la CBU.” It names the
  same CVU, links it to a PSP customer identifier,
  and distinguishes it from the PSP's bank-account CBU. Section 2.3.1 defines
  the three-position virtual-key marker, four-position PSP code and first
  control. The marker “Se completa con ‘000’”. Section 2.3.2 defines one reserved
  zero, twelve customer-identification positions and a second control. It leaves
  the customer identifier to the PSP. These fields describe the CVU, not the
  distinct alias-CVU, CBU, CUIT or an account-existence service. No separator
  normalization or bank-specific customer subdivision is invented.
- **SOURCED — controls explicitly reuse CBU.** Section 2.3.2 directs both controls
  to section 1.1's CBU calculation: clave10, ponderador9713, independently over
  the first seven and next thirteen data digits. The direction and arithmetic
  are published in BCRA-hosted
  [CIMPRA016](https://www.bcra.gob.ar/archivos/Pdfs/Medios_pago/SNP3016.pdf),
  3 April 1998, section 4, printed pp23–24. The rightmost body digit has weight 3,
  followed leftward by 1,7,9. The existing helper uses left-to-right vectors
  `[7,1,3,9,7,1,3]` and `[3,9,7,1,3,9,7,1,3,9,7,1,3]` and a complement modulo 10.
  Remainder 0 yields the sole decimal control 0 by that mathematical procedure;
  no separately quoted zero-case sentence is claimed. CIMPRA016's worked body
  `0205134291005`/control 6 and
  [A2741](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/a2741.pdf)'s complete
  CBU illustration anchor the independent test builder. They are CBU arithmetic
  witnesses, **not CVU specimens**; applicability to CVU comes from section 2.3.2.
- **SOURCED — dated version and amendment qualification.** The served consolidated
  cover says 18 August 2025, last incorporated A8303. Section 2 page 1 is version 1,
  A7533, effective 30 June 2022; page 2 is version 2, A8303, effective 20 August 2025.
  [A7533](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/a7533.pdf), dated
  29 June 2022, reproduces the formation; the correlation table associates
  section 2.3 with A7533 and CIMPRA518.
  [A8303](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/A8303.pdf), dated
  19 August 2025, replaces page 2's administration provisions without changing
  formation. [C101051](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/C101051.pdf),
  2 October 2025, corrects only card-settlement section 7.2.3. The CVU page,
  issuer-linked consolidation and reviewed amendment trail revealed no later
  formation change. This is bounded dated verification, not a claim to have
  read every later BCRA publication. Consolidation:1,687,400 bytes, SHA256
  `4c656247d668d81d8323e99235ffdcfe2e3e0f838121762a4cd92d5e7d3cbf63`.
- **Historical identity and source limitations.**
  [A6510](https://www.argentina.gob.ar/normativa/nacional/comunicaci%C3%B3n-6510-2018-322957/texto),
  15 May 2018, published 9 May 2019, introduces the same CVU and CBU-compatible format;
  it does not establish the detailed field/control rules above. The BCRA index dates CIMPRA bulletin 518 to 17 July 2018. Current section 2.3 and A7533
  independently supply the enforced rules. The CVU page's formation graphic
  contains no complete numeric specimen; none was found in the reviewed texts.
- **Library policy and facets.** Original input bound first; non-ASCII/nondecimal
  input is `InvalidFormat`, decimal wrong width `InvalidLength`, wrong marker or
  reserved digit `InvalidComponent`, either wrong control `InvalidChecksum`.
  All 22 positions are masked. Bank denotes the payment-account-key purpose the
  authority describes, never a bank licence or PSP authorization. Semantic
  extraction preserves field text; it resolves no PSP/customer identity.
  Detection supplies checksum corroboration with required explicit scopes.
  There is no existence-verification interface.

**Generation**

**CONTROL_CONSTRAINED.** Four PSP and twelve customer decimal draws, in that
order, give 16 local draws; the fixed `000` and reserved `0` and two controls
complete the CVU. There are no retries, directory lookups or allocation ranges.
The existing uint32 seed normalization, portable mulberry32 RNG, explicit-seed
global-MT isolation and single omitted-seed MT draw remain unchanged. `now` is
accepted and ignored without inspection.

The structural domain contains `10^4 × 10^12` body combinations, each with one
control pair, including all-zero components. The source says the PSP code is
assigned uniquely by CEC-BV; it does not supply an allocation range that could
justify rejecting some four-digit strings. Deliberately accepting every such
string exposes false positives relative to allocated PSP/customer combinations.
Neither parser nor Faker promises issuance, authorization, account existence,
ownership, status, uniqueness, reservation, nonassignment or transaction eligibility.
Generated values may coincide with real accounts and are never submitted to
authority, registry, account or payment services.

**Reality evidence and remaining risks.**

**issued-example coverage is unavailable for CVU in this contract and remains
an open risk.** No complete published CVU numeric specimen was located in the
reviewed primary sources and no public account-existence oracle or private
customer corpus was used. The sourced personal/payment identifier rules ship
with that declared limit; synthetic tests prove implementation against the
documented rules, not universal absence of false negatives on issued values.

pending separate authorization.

The [independent builder and tests](../../tests/AR/Cvu/README.md) enumerate both
controls, field boundaries, recomputed wrong marker/reserved cases, significant
zeros and seed expectations without importing the implementation. No CVU module
or alias occurs in the pinned 338 Python/520 JavaScript module inventories.
Sharing CBU arithmetic is not CVU identity or external behavioral parity.
Only minimal attributed facts and synthetic fixtures are retained; no complete
regulatory PDF, customer data or external implementation is bundled.

<a id="ar-cuit-provenance"></a>

## Argentine Clave Única de Identificación Tributaria

`ar.cuit` · `Stdnum\AR\Cuit`

**Encoded fields.** `typeCode(): string`, `identificationComponent(): string` and `checkDigit(): string` return the two, eight and one digit fields in the [Argentine CUIT description, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/tin_argentina.pdf). The middle field can represent a document number or a tax-authority assignment. Keep it as digits. These methods neither establish a DNI or holder class nor validate the verifier. In particular, the prefix cannot establish sex or gender.

Eleven decimal digits, compact or exact 2-8-1 presentation.

**PARTIAL.** `ar.cuit` is a Tax identifier for natural and legal persons. The Argentine tax authority, now ARCA and historically AFIP, assigns the CUIT on registration. Resolution 5007/2021 explicitly names “Clave Única de Identificación Tributaria (CUIT)”. The same resolution separately identifies the labour CUIL, identification CDI and foreign-investor CIE. The parser makes no claim about the register responsible for an arbitrary matching string. [Joint Resolution 5007/2021, art. 1](https://www.argentina.gob.ar/normativa/nacional/resoluci%C3%B3n-5007-2021-350854/texto), [jurisdiction sheet, sections I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/tin_argentina.pdf).

- **Width, fields and spelling.** **SOURCED.** The jurisdiction sheet states “The CUIT consists of 11 digits”. It identifies a two-digit type, eight-digit individual-document or entity component, and one decimal verification position. AFIP's input field specifies eleven digits with no punctuation. AFIP's own receipt design labels “CUIT: xx-xxxxxxxx-x”. The parser accepts compact or exact ASCII 2-8-1 spelling and preserves every digit. [AFIP certificate form](https://servicioscf.afip.gob.ar/Publico/rg1814/Consulta.aspx), [AFIP RG 201, Annex I](https://biblioteca.afip.gob.ar/pdfp/rg_afip_0201_a001_v000.htm).

- **Prefixes.** **SOURCED** examples, **UNSOURCED** exhaustive allocation, `ar-cuit-prefix`. Article 1 lists personal prefixes 20, 23, 24 and 27, allows future assignments and makes the allocation independent of sex/gender. The jurisdiction sheet lists legal-person 30 and 33. BCRA's historical programme instructions also allowed 34 in a combined CUIL/CUIT/CDI field. AFIP reporting rules additionally call certain country-level placeholders CUIT. These are different uses. No exhaustive all-era prefix rejection or holder classification is qualified. Unallocated prefixes can pass. [BCRA communication A3327, annex XVII, field 14](https://www.bcra.gob.ar/archivos/Pdfs/comytexord/A3327.PDF), [AFIP RG 1492, Annex II](https://biblioteca.afip.gob.ar/pdfp/rg_afip_1492_2003_a002.htm).

- **Final digit.** **UNSOURCED** for universal rejection, `ar-cuit-control`. The jurisdiction sheet expressly calls it a “verification number” and says it is “randomly assigned”. BCRA specifies modulus 11 for its combined reporting field. AFIP's published generic test CUITs are consistent with conventional weighted modulus 11. Neither this finite observation nor the BCRA field settles the issuer's rule, weights, exceptions and remainder handling across all CUIT. All ten final digits are admitted. A mistyped check position can pass.

The independent positives include both individual and company test CUITs from AFIP's livestock web-service manual, section 1.5. It designates them generic fixtures exclusively for receiver roles in that service. This supports local regression tests. No personal records, public-register lookups or actual-issuance test were used. Inputs matching the shape can be unregistered, and the set of historical allocations remains open. String conversion and JSON return canonical text. Select the masked format for display. [AFIP WSLSP manual, §1.5](https://www.afip.gob.ar/ws/WSLSP/manual_wslsp_1.0.pdf).

**Native generation.**

Argentine legal-person CUIT with prefix 30, eight entity positions and an opaque verification digit. After 30 draw 0–99999999 padded to eight places, then 0–9. The sequence and verifier are synthetic. The livestock-service test recipients remain confined to their designated use. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ar-cpa-provenance"></a>

## Argentine Código Postal Argentino

`ar.cpa` · `Stdnum\AR\Cpa`

**Accepted, current eight-position CPA.** `ar.cpa` represents Correo Argentino’s “Código Postal Argentino”. Its CPA lookup describes “un código alfanumérico de 8 caracteres”, consisting of province letter, four locality digits and three area letters. The operator’s province selector supplies all 24 letters, A–Z excluding I and O. **SOURCED** for those province codes, component order and widths. The UPU sheet prints C1000WAE for a post-office box and Y5900FNF in its coding diagram. The validator does not infer a street or validate the province/locality correspondence of an example. [Correo Argentino, consulta CPA](https://www.correoargentino.com.ar/formularios/cpa) · [UPU Argentina](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/argEn.pdf)

**Presentation and history.** The operator asks for uppercase address text without hyphens. The public profile accepts contiguous ASCII letters and digits and normalizes lowercase to uppercase. The three final letters use the ASCII envelope without applying the province restriction. The exact block allocation alphabet remains unverified beyond the operator’s three-letter description and published specimens. Resolution 1368/1998, article 4, ordered replacement of the preceding system. The operator reports the former four-digit CP has had no updates since 1974. A four-digit input is outside the current CPA selector. [Addressing instructions](https://www.correoargentino.com.ar/1-como-escribir-el-bloque-de-direccionamiento-en-envios) · [Resolution 1368/1998, art. 4](https://www.argentina.gob.ar/normativa/nacional/norma-51197/texto) · [Correo Argentino, old CP and current CPA](https://www.correoargentino.com.ar/5-sobre-la-informacion-que-brinda-correo-oficial)

**Generation.** The Faker draws the province from alphabetically ordered postal letters, the locality from 1000–9999, then three uppercase letters A–Z from left to right. The former retirement-fund branch reporting instruction uses this narrower numeric interval. It is a generation subset and supplies no national rejection below 1000. Generated block faces and locality combinations may be unassigned or already in use. [AFJP Instruction 26/2001, Annex I](https://www.argentina.gob.ar/normativa/nacional/instrucci%C3%B3n-26-2001-69490/texto)

<a id="ar-dni-provenance"></a>

## Argentine Documento Nacional de Identidad

`ar.dni` · `Stdnum\AR\Dni`

**Encoded fields.** `registrationPrefix(): ?string` returns the supplied `F` or `M` in the historical matrícula spelling, or `null` when absent. [RENAPER Annex I, field 10](https://www.electoral.gob.ar/nuevo_legislacion/pdf/Disp%201255-2023.pdf) describes the prefix for “matrículas menores a 10.000.000”. `registrationDigits(): string` returns the digits without punctuation, preserving zeros. The annex assigns “F (femenino) o M (masculino) según el sexo”. `encodedSex(): ?EncodedSex` reads that legacy marker only. It returns null without a prefix, since identical digits can occur with either letter. Preserve the full spelling. The prefix cannot establish the holder’s current sex or the contents of the separate sex field on a card.

One to eight registration digits with optional historical F or M below ten million and optional thousands points.

**Generation.** Use the modern RENAPER 70-million series. Fix 70 and append six padded digits for domestic field tests. The 60-million fiscal block, historical F/M and other registration routes are outside this subset.

**PARTIAL.** RENAPER issues the DNI to Argentine nationals and eligible foreign residents. Law 17.671 arts. 7–8 describes the personal record and assigns “un número de documento que certificará la inscripción”. Art. 15 distinguishes the copy of the document and its original number. The Person contract covers the visible registration number. The processing number, card edition, printed serial, MRZ, CUIL and CUIT have other meanings. [RENAPER](https://www.argentina.gob.ar/interior/renaper), [Law 17.671](https://www.argentina.gob.ar/normativa/nacional/ley-17671-28130/actualizacion)

- **Numeric field and punctuation.** **SOURCED** for the eight-position receiving field, shorter historical numbers and grouped printing. Disposition 1255/2023 Annex I, p. 3, labels field 10 “Número de DNI de la persona” and shows the dotted specimen. RENAPER's 2026 annex labels it field 08. The receiving authority instructs applicants to left-pad short document numbers to eight. Accept one to eight ASCII digits, bare or with conventional groups of three after the first group. Preserve supplied zeros. No minimum serial or test of universal historical allocation is qualified. The numeric envelope can admit unused numbers, including zero. [2023 annex](https://www.electoral.gob.ar/nuevo_legislacion/pdf/Disp%201255-2023.pdf), [2026 disposition and annex](https://www.argentina.gob.ar/normativa/nacional/disposici%C3%B3n-55-2026-422841/texto), [official receiving form, instructions](https://www.argentina.gob.ar/sites/default/files/f002_postales-datos-de-la-sociedad.pdf).

- **Legacy registration.** **SOURCED.** For matrículas below ten million the 2023 annex specifies F or M before the number. The Ombudsman's 2025 annual report explains that holders of earlier libretas could retain the same numeric serial on conversion. Retain a supplied uppercase prefix in canonical text. A numeric-only receiving field cannot distinguish such pairs. The letter supplies only the historical marker. A libreta, document type label or card edition is a separate input. [RENAPER annex](https://www.electoral.gob.ar/nuevo_legislacion/pdf/Disp%201255-2023.pdf), [Defensor del Pueblo, Identidad y ciudadanía](https://www.dpn.gob.ar/documentos/anuales/ianual2025.pdf).

- **Excluded interval.** **SOURCED.** RENAPER disposition 4678/2019 art. 1 reserves 60,000,000 through 69,999,999 for provisional CUIL/CUIT assignments. RENAPER confirms that newborn DNI issuance moved from 59,999,999 directly to the 70-million series in 2023. Foreign residents, naturalisations, options and late registrations use distinct allocations. No additional range tables are enforced. [Disposition 4678/2019](https://www.argentina.gob.ar/normativa/nacional/disposici%C3%B3n-4678-2019-333328/texto), [RENAPER on the transition](https://www.argentina.gob.ar/node/395614).

**UNSOURCED** for a DNI check digit, universal minimum serial, and exhaustive historical and special-case allocation. A structurally plausible number can refer to no person. An unmodelled spelling can be rejected. No holder or population database was consulted. String conversion and JSON return canonical text. Select the masked format for display. The published specimen is a display illustration. The reserved 60-million series has an actual fiscal use and falls outside the DNI grammar. The pinned Python and JavaScript `ar.dni` observations are stored alongside source-adjudicated cases, including short serials and retained prefixes.

**Native generation.** Use the modern RENAPER 70-million series. Fix 70 and append six padded digits for domestic field tests. The 60-million fiscal block, historical F/M and other registration routes are outside this subset. 1 decimal draw, 0–999999, padded to six digits after 70. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="ar-passport-provenance"></a>

## Argentine ordinary electronic passport numbers

`ar.passport` · `Stdnum\AR\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `ar.passport` accepts the printed
number on RENAPER ordinary electronic passports in the qualified modern
representation. Three uppercase ASCII letters precede six ASCII decimal digits.
`ZZA` and `ZZX` belong to Convention travel documents. The six digits retain
all zeros. The parser checks no serial floor, issuing sequence or national
checksum. The scope covers the 2021 ordinary specification and the 2026
polycarbonate model. Historical evidence explains the format's earlier use.

**Field identity and generations.**

- RENAPER FAQ question 4 asks “¿El número de Pasaporte es el mismo que el de
  mi DNI o mi Pasaporte anterior?” Its answer describes “tres (3) letras y
  seis (6) números” and locates this number on the biodata page, the foot of
  the first page and the perforated pages. It changes with each new booklet.
  [RENAPER FAQ, inspected 24 November 2026](https://www.argentina.gob.ar/interior/pasaporte/preguntasfrecuentes).
- RENAPER Resolución 1474/2012, dated 13 June, introduced the electronic
  model's three-letter/six-digit identification in place of using the DNI.
  Article 1 excludes diplomatic and official passports. PRADO identifies
  ordinary 1996 and 2009 models, then the June 2012 and 2019 models. The
  Belgian examiners give the 2019 **biodata-page, top right** number's
  composition as “AAANNNNNN”. In the PRADO glossary A denotes a letter and N
  a digit. These descriptions establish positions independently of a specimen.
  Earlier pre-electronic formats and their allocation remain outside scope.
  [2012 resolution](https://www.argentina.gob.ar/normativa/nacional/resoluci%C3%B3n-1474-2012-198662/texto),
  [PRADO model register](https://www.consilium.europa.eu/prado/es/prado-documents/arg/A/docs-per-category.html),
  [2019 biodata field](https://www.consilium.europa.eu/prado/en/ARG-AO-04001/index.html),
  [PRADO glossary, serial number](https://www.consilium.europa.eu/prado/en/prado-glossary/prado-glossary.pdf).
- Disposición 904/2021, published 26 November, replaced the 2012 resolution.
  Annex I §3C describes the first-page impact control. Section 3D identifies
  visual field 11 as “Número de Documento de Viaje (9 caracteres)”, separate
  from the DNI (9), type P (13) and MRZ (21). Page 7 illustrates field 11
  with `ZZZ000104` and `ZZZ000110`. These are issuer illustrations, including
  leading zeros, without an inference of issued ZZZ allocations. The same
  booklet was also used for exceptional foreigner passports.
  [904/2021](https://www.argentina.gob.ar/normativa/nacional/norma-357260/texto),
  [ordinary Annex I, pp. 4–7](https://www.argentina.gob.ar/normativa/357260_disp904-1_pdf/archivo).
- Disposición 1/2023 approves a separate, eight-month machine-readable
  contingency passport and describes its first-page impact control as ZZZ
  plus six digits. It is an ordinary contingency class. Its control is no
  basis for rejecting all ZZZ values in the electronic parser, as the
  pre-existing electronic model illustrations show. A match cannot identify
  the class. [1/2023, arts. 1–3 and Annex I §§3C–D](https://www.argentina.gob.ar/normativa/nacional/disposici%C3%B3n-1-2023-377819/texto).
- Disposición 54/2026, effective 1 February, replaced articles 1 and 4 of
  904/2021, retained previously issued documents until expiry and allowed
  existing materials to be used up. Argentina's Singapore embassy expressly
  identifies the new 34-page ordinary passport and its three-letter/six-number
  identification. These sources establish continuity for the new model. They
  give no new alphabet or exhaustive allocation table.
  [54/2026, arts. 1–6](https://www.argentina.gob.ar/normativa/nacional/norma-422809/texto),
  [embassy instructions, inspected 24 November 2026](https://esing.cancilleria.gob.ar/es/solicitud-de-nuevo-ejemplar-de-pasaporte-ordinario).

**Rule grades, construction and costs.**

- **Length and positions.** **SOURCED** by RENAPER and independently corroborated by PRADO. The issuer's annotated fields support uppercase ASCII and significant zeros as a **CORROBORATED** printed representation. Lowercase, alternate scripts, whitespace, separators and an appended MRZ digit are outside the exact-input contract.

- **Exclude ZZA and ZZX.** **SOURCED** exclusive reservations in 904/2021 Annexes II and III §3C. Both say the letters are reserved solely for their respective classes. RENAPER links the first-page control location to the actual number in its FAQ. Independently of that location, Annex II p. 6 and Annex III p. 7 show the reserved prefix on **visual field 11, Número de Documento de Viaje**. The diagrams label the DNI and MRZ separately. The two exclusions apply within the qualified modern scope. [Stateless Annex II](https://www.argentina.gob.ar/normativa/357260_disp904-2_pdf/archivo), [refugee Annex III](https://servicios.infoleg.gob.ar/infolegInternet/anexos/355000-359999/357260/disp904-3.pdf).

- **Allocation and history.** **UNSOURCED** for every remaining prefix or numeric sequence being allocated. The structural parser accepts possible unallocated numbers, including an all-zero suffix. It can miss earlier or future forms. Inspected texts do not establish an exhaustive case/letter table or how far back the modern class reservations apply.

- **Synthetic AAL family.** **CORROBORATED / LEXICAL_ONLY**. In September 2025 the provincial administration and national Ombudsman's office reported RENAPER's checks on actual AAL-series booklets. The Faker fixes AAL and draws six independent digits using the local seeded PRNG. The known series and issuer's positional rule justify the construction; the reviewed serial ranges and specific holder numbers play no role in generation. [Salta, 9 September 2025](https://www.salta.gob.ar/prensa/noticias/revision-de-pasaportes-ante-fallas-detectadas-por-el-renaper-103772), [Defensoría del Pueblo, 19 September 2025](https://www.dpn.gob.ar/gacetilla.php?id=33577).

The independent vectors comprise synthetic substitutions and two annotated
ordinary-model illustrations. No personal-population existence test was
available. Diplomatic, official, emergency, exceptional and Convention
documents can overlap in shape. An input or Faker result proves no issuance,
nonassignment, authenticity, uniqueness, holder identity, status, expiry or
travel eligibility. The independent TD3 parser owns the adjacent MRZ control.
