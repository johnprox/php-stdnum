# Dominican Republic

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Dominican nine-digit Registro Nacional de Contribuyentes](#do-rnc-provenance)
- [Dominican Número de Comprobante Fiscal](#do-ncf-provenance)
- [Dominican personal identity number](#do-cedula-provenance)
- [Dominican postcode](#do-codigo-postal-provenance)
- [Dominican Republic ordinary passport number, historical SC series](#do-passport-provenance)

<a id="do-rnc-provenance"></a>

## Dominican nine-digit Registro Nacional de Contribuyentes

`do.rnc` · `Stdnum\DO\Rnc`

**Encoded fields.** `getHolderTypeCode(): string` returns the first digit. [DGII answer CA3762][source-1] says “El primer dígito identifica el tipo de contribuyente”. `getSequenceNumber(): string` returns the next seven digits including leading zeros and `getCheckDigit(): string` the final digit. All documented hyphenations yield the same fields. Unlisted class codes and unchecked verifiers remain available without asserting an assignment or class label.

Nine decimal digits, bare or in the three documented hyphenated layouts.

**PARTIAL.** The Dirección General de Impuestos Internos (DGII) assigns a nine-digit taxpayer identifier to legal persons and foreign natural persons without a cédula. Citizens use their eleven-digit Cédula de Identidad y Electoral for tax identification. The issuing register calls the number “Registro Nacional de Contribuyentes (RNC)” and describes the structure using the illustration “130-99999-1”. This contract covers the nine-digit field. An NCF/e-NCF identifies a fiscal receipt, and a filing or registration application can have its own reference. [DGII registration guide, pp. 2–3](https://dgii.gov.do/publicacionesOficiales/bibliotecaVirtual/contribuyentes/rnc/Documents/Revista%20del%20Registro%20Nacional%20de%20Contribuyentes.pdf), [DGII official answer CA3762][source-1].

- **Width and presentation.** **SOURCED.** The current guide, p. 3, also shows a 3-6 presentation. CA3762 gives one class digit, a seven-digit sequence and one verifier. CA3906 specifies nine numeric characters and explains that the filing field rejects punctuation. For presentation, CA3762 shows 3-5-1 hyphenation. DGII prints its own RNC in notice 17-26 using 1-2-5-1 hyphenation. Accept the bare nine ASCII digits and the three complete hyphenations, compact to digits and preserve zeros. Misplaced, partial or mixed separators can hide missing fields and are rejected. Other historical presentations may require separate qualification. [CA3906, Form 608 field](https://ayuda.dgii.gov.do/conversations/formatos-de-envo-de-datos/ca3906-cules-son-las-principales-alertas-que-se-pueden-presentar-al-validar-el-formato-608-en-la-herramienta-de-excel/5f3c17998cd858ce87a211bf), [DGII notice 17-26, heading](https://ws945695e.dgii.gov.do/publicacionesOficiales/avisosInformativos/Documents/2026/17-26.pdf).

- **First digit and historical allocation.** **SOURCED** for DGII's listed classes. 1 identifies a for-profit legal person, 4 a nonprofit legal person and 5 a foreign natural person in the nine-digit class. **UNSOURCED** for an exhaustive retrospective whitelist (`do-rnc-series`). The help article cites Law 53-1970 and Norma General 04-21. It does not give dated allocation tables covering all earlier series and exceptions. Keep an unfamiliar leading digit, including zero, without inferring class or assignment. Unallocated prefixes consequently pass. [DGII official answer CA3762][source-1].

- **Terminal control.** **SOURCED** as a decimal verifier. **UNSOURCED** for a universal equation (`do-rnc-control`). DGII's structure, guide, Form 608 instructions and validation alerts identify the purpose of the digit. They do not specify the weights, exceptional residues and all-period exemptions required to reject numerically. The offline parser preserves every terminal digit. Wrong verifiers can pass. The external programs' calculations or exceptions cannot establish a historical issuer rule. [DGII Form 608 instructions](https://dgii.gov.do/publicacionesOficiales/bibliotecaVirtual/contribuyentes/formatoEnvioDatos/Documents/3-Instructivo-de-llenado-y-env%C3%ADo-Formato-608.pdf), [CA3762][source-1].

Tests use the published structure illustration and synthetic mutations. Registration, business status, holder identity, cédula applicability and issuer allocation require other evidence. No taxpayer lookup was performed. The missing population-wide reality check remains open for historical and foreign-person cases. No reserved generation domain was established. String conversion and JSON return canonical text. Select the masked format for display. Both pinned `do.rnc` modules rejected 20 of the 56 independent cases that the PHP envelope accepts, including the named CA3762 illustration. An illustration is insufficient evidence of a historical exception for issued numbers.

**Native generation.**

DGII for-profit legal-person RNC with class 1, seven sequence digits and the final decimal verifier selected lexically. Append 0–9999999 padded to seven digits and then a 0–9 draw to prefix 1. The final digit follows no qualified DGII equation. Foreign-person, nonprofit and cédula routes are outside generation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="do-ncf-provenance"></a>

## Dominican Número de Comprobante Fiscal

`do.ncf` · `Stdnum\DO\Ncf`

**Encoded fields.** `getSeriesCode(): string` returns the uppercase letter. `getReceiptTypeCode(): string` reads the two type digits and `getSequenceNumber(): string` preserves all eight sequence digits, or ten on the thirteen-character electronic layout. The [DGII 2013 manual, p. 6](https://proinnova.promerica.com.do/media/rbfbhgba/10-dgii-comprobantes-fiscales-ncf.pdf) identifies “División de Negocios”, “Punto de Emisión” and “Area de Impresión”. Only the nineteen-character canonical form carries those fields. `getDivisionCode(): ?string`, `getIssuePointCode(): ?string` and `getPrintAreaCode(): ?string` return their two, three and three digits respectively, or `null` on the newer layouts.

Read the series together with the canonical layout. B and E also occur in historical records. A padded fiscal-printer B receipt normalizes to eleven characters before extraction. No field proves authorization, issue date or issuer identity.

**PARTIAL.** DGII authorises sequences to issuers. The authority names the identifier “Número de Comprobante Fiscal (NCF)” and describes it as the reference to a fiscal receipt. Its e-CF technical report, note 44, gives the same `NCFModificado` field for A/P, B and E references. One Document contract covers the three profiles. An RNC identifies a taxpayer. Distinct taxpayers can receive the same sequence, so an NCF alone cannot identify an invoice across issuers. [DGII structure and types](https://dgii.gov.do/cicloContribuyente/facturacion/comprobantesFiscales/Paginas/tiposComprobantes.aspx), [e-CF technical report v1.0, physical p. 34 n.44](https://dgii.gov.do/cicloContribuyente/facturacion/comprobantesFiscalesElectronicosE-CF/Documentacin%20sobre%20eCF/Informe%20y%20Descripci%C3%B3n%20T%C3%A9cnica/Informe%20T%C3%A9cnico%20e-CF%20v1.0.pdf), [DGII CA3827 on sequences by taxpayer](https://ayuda.dgii.gov.do/conversations/facturacin/ca3827-cmo-est-compuesta-la-nueva-estructura-de-los-nmeros-de-comprobantes-fiscales-serie-b/5f3c17a68cd858ce87a430ca)

- **Historical printed number.** **SOURCED.** DGII's March 2013 teaching manual states “El NCF posee 19 caracteres” and diagrams “A 99 999 999 99 99999999”. The fields are the series, business division, issuance location, print area, receipt type and eight-digit serial. The printed pages 6–8 reserve A–J for taxpayer requests and P–U for provisional DGII printing. The guide illustrates A and P. It lists types 01–04 and 11–15 and starts the serial at one. Preserve every field, including leading zeros. The implementation accepts the documented series ranges without asserting actual use of every letter. The DGII transition notices specifically identify A/P as valid through 30 April 2018. [DGII Cuaderno Práctico, 3rd ed., §1.2, issuer publication reproduced by Promerica](https://proinnova.promerica.com.do/media/rbfbhgba/10-dgii-comprobantes-fiscales-ncf.pdf), [DGII transition answer CA3826](https://ayuda.dgii.gov.do/conversations/facturacin/ca3826-hasta-cundo-estuvieron-vigentes-los-nmeros-de-comprobantes-fiscales-serie-a-y-serie-p/5f3c176b8cd858ce879ce72d).

- **B, ordinary.** **SOURCED.** From 1 May 2018, B, two type digits and eight serial digits. The combined DGII guide gives B01–B04 and B11–B17. B12 identifies the daily income summary. For fiscal printers the same 11-character sequence may have exactly eight padding zeros before or after it. Both illustrations occur in DGII's device instructions. Compact removes only these eight external positions, retaining the serial zeros. An unpadded historical 19-character reference retains all its fields. [DGII notice 13-18](https://dgii.gov.do/publicacionesOficiales/avisosInformativos/Documents/2018/13-18.pdf), [DGII fiscal printer layouts](https://dgii.gov.do/cicloContribuyente/facturacion/comprobantesFiscales/Documents/Formato-de-factura-para-Soluciones-Fiscales.pdf), [DGII Guía 5, structure and type tables][source-2].

- **E, electronic.** **SOURCED.** E, two type digits and ten serial digits. DGII's combined guide lists 31–34, 41 and 43–47, with export and overseas-payment types 46 and 47. The B12 income summary has no E42 counterpart in the table. The 2019 electronic programme and subsequent e-invoicing law use the electronic fiscal receipt number. Its signature, verification code, transmission track and expiration are separate fields. [DGII Guía 5][source-2], [DGII e-CF technical report, §§6–8](https://dgii.gov.do/cicloContribuyente/facturacion/comprobantesFiscalesElectronicosE-CF/Documentacin%20sobre%20eCF/Informe%20y%20Descripci%C3%B3n%20T%C3%A9cnica/Informe%20T%C3%A9cnico%20e-CF%20v1.0.pdf).

- **Allocation and controls.** **SOURCED** for type and profile positions. The guide enumerates the components without a check digit. **UNSOURCED** for complete date-specific serial allocation and rejecting a zero B/E serial across every assignment (`do-ncf-allocation`). Structurally valid unassigned serials and incorrect digits can pass. A newly authorised type outside the published tables would require an update. Case-fold ASCII series letters on entry. Restrict the remaining positions to ASCII digits. [DGII Guía 5][source-2].

Vectors use the teaching manual's worked receipts, current structure illustrations and synthetic changes. Neither the examples nor a taxpayer's authorised sequence qualify a generally usable test allocation. No invoice query was made. The number establishes no issuer, fiscal entitlement, payment, cancellation, expiration or acceptance by DGII. String conversion and JSON return canonical text. Select the masked format for display.

The SOURCE_CONSTRAINED Faker constructs B01 and an eight-digit, zero-padded serial chosen from 1–99999999. DGII identifies this as the ordinary fiscal credit receipt class from 1 May 2018. Selecting a positive serial is a library sampling choice. No historical or electronic class, fiscal-printer padding, issuer-specific authorization or invoice lookup enters generation.

<a id="do-cedula-provenance"></a>

## Dominican personal identity number

`do.cedula` · `Stdnum\DO\Cedula`

Eleven decimal digits in compact or 3–7–1 hyphenated form.

**PARTIAL.** The Junta Central Electoral (JCE) assigns the personal number printed on the Cédula de Identidad and Cédula de Identidad y Electoral. Resolution 18-2025 labels the field “Número único de identidad” and illustrates it on the new cards. The annotated model separately labels the physical card serial, security number and MRZ. DGII uses a holder’s cédula for individual tax registration under the applicable route. Its separate nine-digit RNC remains a different contract. An application receipt cannot substitute for the cédula. [JCE resolution 18-2025, pp. 4–11, reproduced with SB circular CCI-REG-2026000004](https://sb.gob.do/media/sifjo0qn/carta-circular-cci-reg-2026000004-jce-formato-nueva-c%C3%A9dula-2026-signed-y-resoluci%C3%B3n-anexo.pdf), [DGII registration guidance][source-1]

- **Personal number width and display.** **SOURCED.** JCE calls the service “certificación de cédula de 11 dígitos”. The resolution’s fictional card on p. 9 bears `001-0000000-9`. Accept eleven ASCII digits, compact or grouped 3–7–1 with two hyphens. Compact disclosure retains every zero. Incomplete groups, letters and extra separators fall outside the documented presentations. [JCE certification guidance](https://ayuda.jce.gob.do/kb/a66/cuales-son-los-requisitos-para-solicitar-certificaciones.aspx), [resolution and specimen](https://sb.gob.do/media/sifjo0qn/carta-circular-cci-reg-2026000004-jce-formato-nueva-c%C3%A9dula-2026-signed-y-resoluci%C3%B3n-anexo.pdf).

- **Card renewal and history.** **SOURCED** for continuity. Domestic renewal began on 12 April 2026. JCE says “La cédula conservará la misma numeración”. Physical replacement, expiry and electoral eligibility do not change this offline check. The certification service separately lists an archive for the cédula vieja. Earlier booklets and their historical serials are outside the eleven-digit scope. [JCE renewal FAQ](https://nuevacedula.jce.gob.do/preguntas-frecuentes), [certification services](https://ayuda.jce.gob.do/kb/a66/cuales-son-los-requisitos-para-solicitar-certificaciones.aspx).

- **Terminal digit and series.** **UNSOURCED** for a universal check equation with historical exceptions (`do-cedula-control`) or exhaustive series allocations (`do-cedula-series`). The JCE certification, renewal and specimen sources establish the numeric field. Neither the card layout nor the tax use gives weights, exceptional issued numbers or a retrospective series register. A compatible fictional specimen does not qualify rejection by Luhn. The envelope admits incorrect terminal digits, unallocated series and unassigned values. The two external comparator implementations cannot supply an issuing rule.

Independent tests use the JCE design specimen, synthetic digit substitutions, malformed groups and a nine-digit RNC boundary. The missing holder-existence and all-period population check remains open. No personal register was queried. No reserved allocation was established. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Eleven-place JCE identity field with illustrated first group 001, seven variable digits and one opaque closing digit. After 001 draw 0–9999999 padded to seven places, then 0–9. The initial group comes from the JCE’s 2025 specimen. The remaining positions are synthetic and the library makes no claim about an office, Luhn validity, renewal or electoral status. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="do-codigo-postal-provenance"></a>

## Dominican postcode

`do.codigo_postal` · `Stdnum\DO\CodigoPostal`

`do.codigo_postal` validates the Código postal postal-routing field. The UPU calls the field “Postcode” and records that “the Dominican Post has introduced a new five-digit postcode”. Its example 11903 routes to Los Minas. INPOSDOM’s current *Buscador de Códigos Postales* gives 10100 as a search example and the operator explicitly publishes “Código Postal 10101” for its own office. [UPU Dominican Republic](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/domEn.pdf) · [INPOSDOM code search](https://inposdom.gob.do/codigo-postal/index.html) · [INPOSDOM office contact](https://inposdom.gob.do/contactos/)

**SOURCED** for five contiguous decimal positions. Place, office, province and sector assignment remain directory questions. The UPU’s 2005 description and the current operator agree on width. The selector does not interpret earlier forms.

**Generation.** One inclusive uniform draw from 10100 through 10199, zero-padded to 5 digits. The 101xx subset includes the operator’s own postcode. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

<a id="do-passport-provenance"></a>

## Dominican Republic ordinary passport number, historical SC series

`do.passport` · `Stdnum\DO\Passport`

Fixed uppercase SC followed by seven ASCII digits.

**PARTIAL / FORMAT_ONLY.** `do.passport` recognises
`SC[0-9]{7}` within the historical ordinary-book series illustrated on the
2004 and 2015 models. Canonical spelling preserves the seven decimal
positions, including initial zeros.

**SOURCED for identity and authority.** Law 549 of 1970 created the
Dirección General de Pasaportes. Law 208 of 1971 covers passports and
renewals. Decree 140-99 assigns the control of ordinary passport booklets to
the DGP. The government describes the earlier red and blue models and the
black biometric booklet introduced in 2004. Its historical description places
the passport number separately from the cédula. The Dominican consulate in
Panama explains that a renewed booklet receives a new identifier.
[Government history and legal basis](https://map.gob.do/COEDOM/Home/Details/86?Ruta=1),
[Decree 140-99](https://dgii.gov.do/legislacion/decretos/Documents/1999/Decreto140-99.pdf),
[consular renewal FAQ](https://consuladordenpanama.com/preguntas-frecuentes/).

**CORROBORATED for the recurring uppercase SC and seven ASCII decimals.**
PRADO's June 2004 ordinary model labels the number “PASAPORTE N° /
PASSPORT N°”, identifies the type as REGULAR and separately labels the
identity number. Its 1 August 2015 ordinary model labels the equivalent
field “Passport No. / N° Pasaporte”, has type P and separately labels the
personal number. Both name SEDE CENTRAL as the issuing authority and print
SC followed by seven digits. All seven decimal positions differ between the
two illustrations, and the earlier illustration retains two leading zeros.
This corroborates the bounded spelling across distinct personalisations. It
does not specify a sequence of assignable values, a formal encoding of the
office, or its dates of exclusive use. Fixtures use synthetic serials.
[2004 ordinary model](https://www.consilium.europa.eu/prado/en/DOM-AO-01001/index.html),
[2004 biodata page](https://web.archive.org/web/20190330050352id_/https://www.consilium.europa.eu/prado/images/224027.JPG),
[2015 ordinary model](https://www.consilium.europa.eu/prado/en/DOM-AO-02001/index.html),
[2015 biodata page](https://web.archive.org/web/20190330050401id_/https://www.consilium.europa.eu/prado/images/261732.jpg).

**UNSOURCED for allocation and other generations.** The DGP's overseas
procedures distinguish a numbering reference for first issue or renewal
after loss or damage. They give no positions for that reference in the
printed passport number. The consular form has a single unsegmented passport
number box (6.1) separate from the cédula (7.1). The electronic-passport project evaluation
describes booklet numbering and laser perforation. It gives no rule for
forming the personalised visual number. The Presidency confirms domestic
and overseas electronic issuance in 2026. The 2026 electronic series,
earlier paper books, other office prefixes and diplomatic or official
books remain unqualified. No cédula, RNC, MRZ check, national checksum or
separator rule enters this contract.
[DGP manual, 2013, p. 84](https://sismap.gob.do/Municipal/uploads/evidencias/8811_2_170_DGP%20RESOLUCION%20Y%20MANUAL%20DE%20FUNCIONES%207%20MAYO%202013.pdf),
[consular form, p. 2](https://consulatedrwest.gob.do/wp-content/uploads/2023/05/COMO-LLENAR-FORMULARIOS-1.pdf),
[DGP 2023 functions manual, overseas passport duties](https://www.pasaportes.gob.do/transparencia/phocadownload/Organigrama/Manual%20Organizacion%20y%20Funciones%202023.pdf),
[electronic passport project evaluation](https://dgapp.gob.do/wp-content/uploads/2023/03/Informe-de-Evaluacion-de-Iniciativa-Pasaportes-Electronicos.pdf),
[Presidency, 20 September 2026](https://www.presidencia.gob.do/noticias/presidente-luis-abinader-inicia-entrega-oficial-del-pasaporte-electronico-para-dominicanos).

The bounded form can accept unassigned or unrelated serials and refuse
genuine numbers from other series. No issuer-defined constructive range or
holder-level reality test was established. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. An accepted string
establishes neither issuance, authenticity, holder identity nor travel status.

**Native generation.**

Historical Dominican SC ordinary-book visual field with seven decimal serial positions. After SC draw 0–9999999 and pad to seven places. The 2004 and 2015 ordinary models witness SC. The library selects all seven digits without inferring office allocation, the ePassport series or MRZ controls. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://ayuda.dgii.gov.do/conversations/registro-nacional-de-contribuyentes-rnc/ca3762-qu-es-el-registro-nacional-de-contribuyentes-rnc/5f3c17668cd858ce879ba489
[source-2]: https://dgii.gov.do/publicacionesOficiales/bibliotecaVirtual/contribuyentes/facturacion/Documents/Comprobantes%20Fiscales/1-Guia%205-Comprobantes%20Fiscales.pdf
