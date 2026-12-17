# Uruguay

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Uruguay Número de Identificación de Extranjero](#uy-nie-provenance)
- [Uruguayan Cédula de Identidad](#uy-cedula-provenance)
- [Uruguayan ordinary passport booklet number](#uy-passport-provenance)
- [Uruguayan public código postal](#uy-codigo-postal-provenance)
- [Uruguayan Registro Único Tributario](#uy-rut-provenance)

<a id="uy-nie-provenance"></a>

## Uruguay Número de Identificación de Extranjero

`uy.nie` · `Stdnum\UY\Nie`

Nine compact decimal digits beginning with nine for the DGI foreign-person registration.

**PARTIAL.** Uruguay's competent tax authority, DGI (RUT Department), identifies a foreign individual without a current DNIC identity card or RUT through its own NIE. The jurisdiction names the field “FOREIGNERS’ IDENTIFICATION NUMBER N I E” and says “This number is formed by 9 digits”. DGI's nonresident tax return instructions distinguish the RUC, CI and NIE assigned upon registration. The Tax and Person facets describe this separate fiscal assignment. [Uruguay TIN submission, §§ I–III, 27 June 2025][source-1] · [DGI form 1201 instructions](https://www.gub.uy/direccion-general-impositiva/sites/direccion-general-impositiva/files/documentos/publicaciones/Instructivo%2Bformulario%2B1201%2Bv04%2B2023.pdf)

- **Prefix, width and representation.** **SOURCED.** The jurisdiction describes an eight-digit body starting with 9 and a final single verifier. DGI's form 6301 is illustrated in section III. A current DGI payment instruction also displays its institutional placeholder as nine contiguous digits starting with 9. Accept that compact ASCII field, retain zeros after the initial 9, and assign no private holder significance to the published placeholder. Other display conventions or generations remain unqualified. [Jurisdiction submission][source-1] · [DGI payment instructions](https://www.gub.uy/direccion-general-impositiva/comunicacion/publicaciones/instructivo-para-pago-impuesto-primaria-para-residentes).

- **Control and history.** **SOURCED** for the verifier position. **UNSOURCED** for its coefficients and exceptional allocations. The jurisdiction sheet and DGI's reporting and payment guides give no NIE equation. The DNIC modulus-ten rule belongs to the separately issued civil cédula. An erroneous verifier can therefore pass. Older DGI CRS reporting instructions already distinguish the NIE issued by DGI; RUPE retained its NIE document-type marker for backwards compatibility. DGI still publishes current NIE access instructions. These dated service conventions do not establish a change to the underlying number. [DGI CRS reporting format](https://servicios.dgi.gub.uy/files/formato-reporte-crs-v3-0--pdf-161-?es=) · [RUPE specification, provider document-type field](https://www.gub.uy/agencia-gobierno-electronico-sociedad-informacion-conocimiento/sites/agencia-gobierno-electronico-sociedad-informacion-conocimiento/files/documentos/publicaciones/RUPE-MA-01-ES-Descripcion_funcional_ConsultaProveedores-ACCE_V5.7.pdf) · [DGI access guide](https://www.gub.uy/direccion-general-impositiva/comunicacion/publicaciones/acceso-servicios-linea-dgi) · [DNIC cédula](uy.md#uy-cedula-provenance).

The form and institutional example check the shape. No personal reality or registration test ran. Historical spellings outside the compact field may be missed. Synthetic fixtures isolate every digit, prefix and verifier alternative. No general test allocation or controlled generation method was qualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Uruguayan foreign-individual tax NIE with initial 9, seven variable decimal positions and an opaque verifier. After 9 draw 0–9999999 padded to seven places and a digit 0–9. The library varies the body and verifier independently. The number implies neither foreign-person eligibility nor a real tax registration. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="uy-cedula-provenance"></a>

## Uruguayan Cédula de Identidad

`uy.cedula` · `Stdnum\UY\Cedula`

**PARTIAL.** `uy.cedula` identifies the person in the civil register. Uruguay's TIN sheet names the “Identity Card Number” and says “This number is granted by the DNIC”. DGI uses it for a natural person without an active RUT. The RUT, the foreigner's NIE and the issuance-specific card serial have separate fields and issuers or purposes. The Type has Person and Tax facets. [Uruguay's TIN sheet, §§ I–III, June 2025][source-1], [DNIC digital card specification, p. 4](https://www.gub.uy/agencia-gobierno-electronico-sociedad-informacion-conocimiento/sites/agencia-gobierno-electronico-sociedad-informacion-conocimiento/files/2020-09/serv%20informacion%20cidigital.pdf)

- **Serial and width.** **SOURCED** for a positive sequential serial. Decree 501/978 arts. 1–2 assigns civil identification to DNIC and starts the series “a partir del uno”. The current jurisdiction sheet specifies seven body digits and one verifier. **CORROBORATED** for the historical six-digit body described by Langon. Both compact widths retain every supplied digit. Very early unpadded shorter spellings and earlier systems are outside this profile. [Decree 501/978](https://www.impo.com.uy/bases/decretos/501-1978), [Universidad de la República, Matemática y Programación, p. 17](https://www.fing.edu.uy/~darosa/matyprogversionfinal.pdf).

- **Presentation.** **SOURCED** for digits alone, a hyphen before the verifier and printed decimal grouping. DGI accepts compact text for this particular field. The jurisdiction's card illustration shows `9.999.999-9`. The historical six-digit body can appear as `DDD.DDD-D`. The public registry's illustration of stripping the verifier is evidence of punctuation only. [Jurisdiction sheet, §§ II–III][source-1], [registry entry instructions](https://portal.dgr.gub.uy/criterios-de-ingreso.html).

- **Control.** **SOURCED** for the trailing modulus-ten verifier under decree art. 2. **CORROBORATED** for the exact coefficients. Langon gives the complete method for this same cédula. Right-align the body under 2, 9, 8, 7, 6, 3, 4. The weighted sum plus the verifier must be divisible by ten, including zero residue. This reproduces DGI's illustrated value. A different historical coefficient schedule could reject an actual number. [Decree, art. 2](https://www.impo.com.uy/bases/decretos/501-1978), [worked equation, p. 17](https://www.fing.edu.uy/~darosa/matyprogversionfinal.pdf).

The vectors isolate each weight, both widths, zero residue and a zero serial. A structurally correct string can coincide with an issued identifier. The personal-register reality check and an issuer specification for the complete arithmetic across generations remain open. The ordinary checksum and single card illustration do not identify a reserved range. Article 9 of Law 18.331 governs consent, including a limited exception for lists restricted to enumerated fields. String conversion and JSON return canonical text. Select the masked format for display. [Law 18.331, art. 9](https://www.impo.com.uy/bases/leyes/18331-2008/9)

**Native test-data construction.** Positive seven-digit serial 1000000–9999999 plus its decimal cédula control. The control position is SOURCED and the exact coefficients retain their CORROBORATED grade.

<a id="uy-passport-provenance"></a>

## Uruguayan ordinary passport booklet number

`uy.passport` · `Stdnum\UY\Passport`

**PARTIAL / FORMAT_ONLY.** The Dirección Nacional de Identificación Civil
(DNIC) issues the ordinary passport. The supported booklet number has one
uppercase ASCII letter followed by six ASCII decimal positions. A
**LEXICAL_ONLY** Faker constructs the D family illustrated on an ordinary model.

- **Booklet identity.** **SOURCED.** The August 2014 Decreto 232/014 changes art. 6 of the regulations for the *Pasaporte Común*. The new passport number “será el número y serie de libreta”; the personal cédula belongs in its own data field. The original May provision had expressly used the holder's cédula as the passport number. Today's DNIC FAQ says the booklet number changes at renewal. This contract covers the booklet identity. The historical cédula-based field lacks a separately qualified passport rendering. Applying cédula validation to later booklet numbers would give false rejections. [Decreto 232/014, preamble and art. 1](https://www.impo.com.uy/bases/decretos/232-2014), [Interior Ministry renewal FAQ](https://www.gub.uy/ministerio-interior/comunicacion/publicaciones/preguntas-frecuentes-pasaporte-uruguayo/preguntas-frecuentes-pasaporte-7).

- **Printed positions.** **SOURCED** for the specified biometric booklet. Interior procurement 22/2023, Annex III, p. 1 includes *Pasaporte Común*. Page 5 requires “Número de pasaporte impreso en formato alfa numérico (una letra y seis números)” and equates the perforation to the booklet/passport number. The contract was awarded in January 2025. A separately published DNIC ordinary specimen from April 2025 shows this same layout in the visual passport-number field. PP in the type field, URY in the country field, the personal number and MRZ controls each have other meanings. An award alone cannot date the first delivery of a new book. [Annex III, pp. 1, 5, 7 and 8](https://www.comprasestatales.gub.uy/Aclaraciones/aclar_llamado_1099729_1.pdf), [award](https://www.gub.uy/presidencia/institucional/normativa/resolucion-sn025-se-adjudica-licitacion-publica-n-222023), [published ordinary specimen, p. 11](https://www.uruguaygalicia.org/wp-content/uploads/2025/05/GACETILLA-INFORMATIVA-No-064-9-DE-MAYO-2025.pdf).

- **Canonical alphabet and serial.** **CORROBORATED** uppercase ASCII and six contiguous decimal positions. The April specimen uses D in the series position and six printed decimal digits. The procurement requires six positions irrespective of the numeric value. Preserve zeros and accept all 26 uppercase series letters as a structural envelope. An exhaustive assigned alphabet, minimum serial and national control equation remain **UNSOURCED**. Unallocated numbers and numbers of another document class can pass.

- **Other generations.** PRADO catalogues a 32-page ordinary model approximately from June 2014. Its catalogue identifier is a document-version identifier. Its date alone cannot assign the 2023 procurement specification to all prior passport books. The April–July 2025 changes concerned the nationality and place-of-birth fields. Exact switchover of all older printed book series and their widths remains **UNSOURCED**. The 2014 law supplied no positional grammar. Earlier valid numbers can fail. [PRADO URY-AO-01001](https://www.consilium.europa.eu/prado/en/URY-AO-01001/index.html), [Foreign Ministry reply to Parliament, 18 November 2025](https://documentos.diputados.gub.uy/docs/L50/Original/03468.pdf).

The Faker fixes D from the official ordinary specimen and makes six independent
decimal draws following the separate procurement rule. Seed 42 yields
`D648615`. The visible number is accepted exactly as printed, without
separators or a generic TD3 check digit. String conversion and JSON return canonical text. Select the masked format for display. No issued-population existence oracle was used.
Parsing and generation establish no nonassignment, issuance, uniqueness,
authenticity, identity, expiry or travel eligibility.

<a id="uy-codigo-postal-provenance"></a>

## Uruguayan public código postal

`uy.codigo_postal` · `Stdnum\UY\CodigoPostal`

`uy.codigo_postal` represents the Uruguayan public código postal.

Correo Uruguayo’s glossary defines the national “código postal (CP)” as “un número de 5 dígitos”. The UPU shows region, sub-region, distribution centre and area, along with 15600 for Pando and 11000 for the operator in Montevideo. Five contiguous ASCII digits are **SOURCED** for the public field. A dash between the code and locality belongs to the address line. [Correo Uruguayo glossary](https://www.correo.com.uy/glosario) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/uryEn.pdf)

Board resolution 395/2025 distinguishes public postal-code data from the Código Postal Ampliado. It records that the structure of the latter is reserved under resolution 358/2021. This public selector performs no extended-code conversion or delivery-polygon lookup. The Faker draws 11000–11999 around the operator’s public prefix. Validity is structural and a matching code may be unassigned. [Correo Uruguayo board resolution on extended code](https://www.correo.com.uy/documents/20182/1997866/RdeD395-2025.pdf/bc714242-07a4-448f-8391-c33503e2ef87)

<a id="uy-rut-provenance"></a>

## Uruguayan Registro Único Tributario

`uy.rut` · `Stdnum\UY\Rut`

**Encoded fields.** `getRegistrationPrefix(): string` and `getSequenceNumber(): string` read the first two and following six digits. The DGI IT annex at folio 43 states “La serie de seis dígitos es un número secuencial”. `getCheckDigit(): string` reads the final digit after the fixed `001`, without verifying its arithmetic. The [October 2024 transition](https://www.gub.uy/direccion-general-impositiva/comunicacion/noticias/nueva-numeracion-del-rut) preserves older registrations and introduces nationwide 22. The prefix alone cannot establish a registration office or date.

Twelve decimal digits with 001 in positions nine through eleven, including historic office prefixes and the nationwide 22 series.

**PARTIAL.** The Dirección General Impositiva (DGI) assigns the RUT to legal entities and certain natural persons who conduct business. Uruguay's jurisdiction sheet calls it the “Single Register of Tax Payers Number (RUT for its acronym in Spanish)”. The civil identity card and the foreign-person NIE can serve other identification purposes and have different issuing rules. Tax, Person and Company are maximal purposes. [Uruguay jurisdiction sheet, 27 June 2025, §§ I–II][source-1]

- **Registered identity.** **SOURCED.** In its April 2024 response the DGI IT division describes two prefix digits, six sequence digits, a constant of three digits and the final verifier. Uruguay's 2025 sheet specifies “the last 4 are always ‘001x’ where x is the verifying digit”. This line is visible on page 2 of the rendered publication. Accept twelve contiguous decimal digits with 001 at positions 9–11. The official sheet gives a certificate illustration in § III. Preserve all zeros. A changed constant, cédula, NIE or incomplete number fails. [DGI IT annex, folio 43](https://www.gub.uy/ministerio-economia-finanzas/sites/ministerio-economia-finanzas/files/2024-04/Expediente-2024-5-1-0002222%20Francisco%20Xavier.pdf), [Uruguay sheet][source-1].

- **Registration prefix.** **SOURCED.** Earlier registrations used the office where the taxpayer appeared. New registrations nationwide use 22 from the week of 21 October 2024. The DGI explicitly retained the numbers of registered taxpayers and the rules for the remaining ten digits. Accept either period without a date argument. The complete historical office allocation and allowable sequence range remain **UNSOURCED**. An unallocated prefix or sequence may pass. [DGI notice, 14 October 2024](https://www.gub.uy/direccion-general-impositiva/comunicacion/noticias/nueva-numeracion-del-rut).

- **Verifier.** **SOURCED** for a single decimal control position. **UNSOURCED** for the weights, modulus, exceptional residues and historical applicability of an offline rejection. The access request asks for an algorithm. The signed reply provides the IT description and directs readers to the authority's online service. DGI Resolution 836/2024 reserved part of the requested information for fifteen years. On 21 August 2024 the access authority upheld the reservation. The requester's question supplies no equation. Accept every decimal final digit with format-level evidence. A mistyped control can pass. [MEF access response](https://www.gub.uy/ministerio-economia-finanzas/institucional/informacion-gestion/informes-solicitudes-acceso-informacion-publica/respuesta-100), [UAIP Resolution 145/024](https://www.gub.uy/unidad-acceso-informacion-publica/institucional/normativa/resolucion-n-145024-sobre-reserva-informacion).

The checksum and a constructive tax-test allocation remain unqualified. The validator performs no live query. Synthetic fixtures cover old and new prefixes and every final digit. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical access preserves all twelve digits.

**Native generation.**

Nationwide post-October-2024 RUT with prefix 22, six sequence digits, constant 001 and a lexical decimal verifier. After 22 draw 0–999999 padded to six places. Append 001 then a 0–9 draw. The library assigns the serial and verifier independently. No historical office code or confidential control procedure is reproduced. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/uruguay-tin.pdf
