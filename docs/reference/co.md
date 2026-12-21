# Colombia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Colombian cédula de ciudadanía and NUIP](#co-nuip-provenance)
- [Colombian código postal](#co-codigo-postal-provenance)
- [Colombian Número de Identificación Tributaria](#co-nit-provenance)
- [Colombian ordinary machine-readable passport numbers](#co-passport-provenance)

<a id="co-nuip-provenance"></a>

## Colombian cédula de ciudadanía and NUIP

`co.nuip` · `Stdnum\CO\Nuip`

**Encoded fields.** `registrationOfficeCode(): ?string` and `sequenceNumber(): ?string` return the three office characters and seven sequence digits in the historical registration layout. [RNEC Circular Única v9, §2.2.2][source-2] identifies the first three as the code for the “oficina de inscripción del nacimiento”. Letters normalize to uppercase. A letter in the prefix distinguishes the office layout. This does not verify that the office code was assigned.

Both methods return `null` on all-decimal inputs, including short cédulas and ten digits starting with zero. The latter fit the permissive historical grammar, but the available office table does not establish a decimal code. A modern numeric NUIP can resemble the old layout, and canonicalization discards thousands separators. These readings cannot establish a numeric equivalent or the place of birth.

**PARTIAL, with a structural Faker for the EIS series.** The Registraduría Nacional del Estado Civil (RNEC) administers the Número Único de Identificación Personal. Its 2004 notice says “El NUIP será el mismo en el Registro civil, tarjeta de identidad y cédula de ciudadanía.” Existing cédulas kept their numbers. The civil-record entry serial, earlier NIP, foreigner’s cédula, DIAN NIT and passport identify different records. Local syntax does not select an individual document. [RNEC introduction, 12 April 2004][source-1], [Law 962 of 2005, art. 22](https://gestornormativo.creg.gov.co/Publicac.nsf/2b8fb06f012cc9c245256b7b00789b0c/401c2495a853f4bc0525785a007a6bd5.html)

- **Existing cédulas.** **SOURCED.** RNEC describes issued cédulas “hasta de 8 dígitos” and retention of their numbers, including on replacement. The parser accepts one to eight ASCII digits and preserves the supplied width. It does not pad to ten or invent a minimum historical serial. Consequently, a zero or unused short sequence can pass. [RNEC introduction][source-1].

- **Historical alphanumeric NUIP.** **SOURCED.** From February 2000, three alphanumeric office positions preceded seven decimal serial positions from 0000001 to 9999999. The earlier office-code table includes both mixed and wholly alphabetic prefixes, such as A1A and AXA. The historical field accepts three ASCII alphanumeric positions in compact form, including all-decimal prefixes. Letters normalize to uppercase. An all-decimal ten-place spelling below one billion can pass only this historical grammar, with a nonzero seven-digit serial and no grouping. No complete historical table establishes a letter requirement. Historical civil entries received a numeric equivalent from RNEC. The library performs no such conversion. [Circular Única v9, §§2.2.2–2.3.2][source-2], [RNEC Resolution 0147, original table reproduced by vLex](https://vlex.com.co/vid/resolucion-0147-43131840).

- **Modern numeric NUIP.** **SOURCED.** Resolution 3571 of September 2003 sets ten numeric digits starting at one billion and reserves 1,000,000,000–1,009,999,999 for equivalences. RNEC reports pilots from 1 October 2003. Circular Única describes gradual assignment from 10 October 2003 through 10 March 2004. Numeric values from one billion are accepted even when the final seven positions are zero. Correctly grouped decimal thousands with periods are accepted for the modern numeric NUIP and older short cédulas. [Resolution 3571, arts. 1–4](https://www.minsalud.gov.co/Normatividad_Nuevo/RESOLUCI%C3%93N%203571%20DE%202003.pdf), [Circular Única v9, §§2.2.2–2.2.3][source-2], [RNEC pilot notice][source-1].

- **Allocation, control and generation.** The 2019 EIS assignment interval **2,000,000,000–2,999,999,999 is SOURCED**. The Faker draws one nine-digit suffix and prefixes 2. The full set of allocated office codes and serial blocks across periods, including any all-decimal historical office prefix beginning in zero, remains **UNSOURCED** here. Acceptance can include unused codes and transcription errors. A historical spelling outside these profiles can fail. The eleven-digit NIP’s date and control rules do not apply to NUIP. [Circular Única v9, §§2.2.1–2.2.3][source-2].

The Faker models only the EIS interval and may coincide with an issued value. String conversion and JSON return canonical text. Select the masked format for display. No private register was consulted. There is no local evidence about assignment, the associated birth entry, holder identity, equivalence across old and new spellings or document status.

<a id="co-codigo-postal-provenance"></a>

## Colombian código postal

`co.codigo_postal` · `Stdnum\CO\CodigoPostal`

`co.codigo_postal` represents Colombia’s Código Postal Nacional. MinTIC states “el código postal consta de 6 dígitos” and identifies department, routing zone and postal district as three pairs of digits. The UPU sheet prints the ministry’s 111711 and the operator’s 110911. A bounded query of the public postal map returned 050001, 050002 and 050003. **SOURCED** for six contiguous digits, including a leading zero. [MinTIC, ¿Qué es el Código Postal?](https://www.mintic.gov.co/portal/715/w3-propertyvalue-133035.html) · [UPU Colombia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/colEn.pdf) · [Government postal map, three Antioquia examples](https://visor.codigopostal.gov.co/arcgis/rest/services/Division_Codigo_postal/MapServer/1/query?where=Codigo_Postal+LIKE+%2705%25%27&outFields=Codigo_Postal&returnGeometry=false&resultRecordCount=3&orderByFields=Codigo_Postal&f=json)

**Prefix and zone limits.** MinTIC refers to current DANE department codes while illustrating the whole postal field with 578986. Its zone summary accounts for capitals and zones 01–89. The departmental launch description explicitly assigns 90–99 to post-office boxes. A geographic polygon layer cannot disprove these routes. The parser checks width and alphabet and leaves the department, routing zone and district allocation open, so unused combinations can pass. The Faker uses a documented subset, Bogotá department prefix 11 and routing zones 00–89. It draws a single number in 110000–118999. [MinTIC example and component definitions](https://www.mintic.gov.co/portal/715/w3-propertyvalue-133035.html) · [Gobernación del Atlántico, routing plan](https://www.atlantico.gov.co/index.php?Itemid=155&catid=38%3Arockstoriesfrontpage&id=382%3Acodigo-postal&option=com_content&view=article)

<a id="co-nit-provenance"></a>

## Colombian Número de Identificación Tributaria

`co.nit` · `Stdnum\CO\Nit`

**PARTIAL.** The Dirección de Impuestos y Aduanas Nacionales (DIAN) assigns the NIT on registration in the Registro Único Tributario (RUT). The jurisdiction sheet defines it as “the identification number assigned by the National Tax and Customs Directorate (DIAN) to taxpayers”. RUT is the register and form. The identifier is its box 5, with the verification digit (DV) separately recorded in box 6. `co.nit` is a Tax contract with Person and Company facets. [Colombia jurisdiction sheet, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/colombia-tin.pdf), [DIAN RUT quality guide IN-CAC-0237 v3, §§3–4][source-3].

- **Box 5 width and alphabet.** **SOURCED.** Section II of the jurisdiction sheet specifies the tax number body for legal persons as nine digits and for individuals as “desde 1 y hasta 13 dígitos”. The separate DV adds one digit. Accept the union of 1–13 ASCII digits. A bare string is the supplied box 5, even when its last digit could be a DV for a shorter number. No fixed-width padding, zero removal, numeric conversion or holder classification occurs. A missing separator can turn a mistyped combined field into a different acceptable body. [Jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/colombia-tin.pdf).

- **Spelling.** **SOURCED for compact digits, period-grouped thousands and a hyphen before a supplied DV.** DIAN shows grouped bodies in its order and RUT guide, including 9- and 10-digit boundaries. DIAN Resolution 16/2019 identifies box 5 before the hyphen and box 6 as the DV after it. Grouping is optional and, when supplied, aligned in complete groups of three from the right. The canonical value includes every supplied body digit and excludes punctuation and the separate DV. A checksum-free bare body receives format-only detection confidence. [DIAN Order 4/1989, annex 3](https://normograma.dian.gov.co/dian/compilacion/docs/orden_administrativa_dian_0004_1989.htm), [DIAN Resolution 16/2019, instructions to boxes 5 and 6](https://normograma.dian.gov.co/dian/compilacion/docs/resolucion_dian_0016_2019.htm).

- **Explicit DV.** **SOURCED at every supported width.** Annex 3 names the NIT, gives the nine-digit weights and works a transposition. DIAN’s public MUISCA page names both fields with “Digite su NIT y su dígito de verificación.” Its published client-side calculation uses weights **3, 7, 13, 17, 19, 23, 29, 37, 41, 43, 47, 53, 59** from right to left over the 1–13 body digits. For the weighted sum modulo 11, remainders 0 and 1 give themselves, otherwise the DV is 11 minus the remainder. Check every explicitly supplied DV. The portal also has coefficients for longer inputs; these do not establish wider issued bodies. [DIAN MUISCA, inline function `validar`](https://muisca.dian.gov.co/WebArquitectura/DefVerificarNit.faces).

- **Allocation and history.** **UNSOURCED for a universal rejecting allocation**, `co-nit-allocation`. DIAN retains numbers assigned by earlier systems. Older citizenship cards and later NUIPs can supply the tax body, while earlier civil documents, migration and duplicate documents can result in separate assignments. Former foreigner series in the 600 millions survive, the 700 millions contain other allocations, and the legal-person series begin at 800 million. Applying an entity range to natural persons or imposing present allocations on migrated cases would reject issued forms. Unknown or all-zero bodies can pass. [DIAN RUT quality guide, §§3.1–3.2][source-3], [DIAN opinion 26959/2018](https://normograma.dian.gov.co/dian/compilacion/docs/oficio_dian_26959_2018.htm).

The identified 1989 worked example and its explicitly altered transposition support regression testing. The arithmetic prose contains transcription errors in intermediate totals. Its final DV for the worked number agrees with the weighted computation and the current DIAN static client. Additional synthetic cases isolate each of the thirteen coefficients, all remainder branches, leading zeros and wrong DVs. The live service was never invoked with an identifier. The missing issuance test leaves historical allocation breadth open. String conversion and JSON return canonical text. Select the masked format for display.

The native Faker draws a nine-digit body in 800000000–899999999, a bounded part of the DIAN legal-person series. It constructs the Annex 3 verifier and submits both fields to the existing parser. Explicit canonical disclosure returns the unchanged box 5 body. These synthetic legal-person fixtures provide no RUT registration or holder evidence. [DIAN RUT quality guide, §§3.1–3.2][source-3], [DIAN Order 4/1989, Annex 3](https://normograma.dian.gov.co/dian/compilacion/docs/orden_administrativa_dian_0004_1989.htm)

<a id="co-passport-provenance"></a>

## Colombian ordinary machine-readable passport numbers

`co.passport` · `Stdnum\CO\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `co.passport` accepts two uppercase
ASCII letters followed by six ASCII decimal digits. This is a documented
historical booklet design within the ordinary 2010 machine-readable generation.
The six decimal positions retain leading zeros. The validator imposes no
series allowlist, serial floor, geographic rule or national check digit.

**Field identity and evidence.**

- **2002 conventional generation.** Decreto 2250/1996 art. 30 said “El número
  del pasaporte será el mismo del documento de identidad del solicitante.” It
  required the separate booklet code in accounting returns. PRADO dates the
  conventional ordinary model to 1 January 2002. Its ID-dependent numbering
  is outside the contract. Decreto 2465/2010 repealed that instrument.
  [1996 decree](https://cancilleria.gov.co/normograma/compilacion/docs/decreto_2250_1996.htm),
  [PRADO ordinary model register](https://www.consilium.europa.eu/prado/en/prado-documents/col/a/o/docs-per-type.html).
- **Machine-readable generation.** PRADO dates COL-AO-02001 to 1 May 2010.
  Decreto 2465/2010 separately identified the machine-readable document and
  its alphanumeric booklet number. Decreto 1514/2012 art. 22 states “El número
  del pasaporte será el mismo alfanumérico asignado a la libreta.” Current
  Decreto 1067/2015 art. 2.2.1.4.3.10 repeats that rule. The issuer locates
  this printed number at the upper right of the biodata page. National identity,
  application references, unrelated printing marks and the MRZ control fall
  outside this field. [2010 decree](https://cancilleria.gov.co/normograma/compilacion/docs/decreto_2465_2010.htm),
  [2012 decree](https://cancilleria.gov.co/normograma/compilacion/docs/decreto_1514_2012.htm),
  [current decree](https://cancilleria.gov.co/sites/default/files/Normograma/docs/pdf/decreto_1067_2015_pr003.pdf),
  [issuer FAQ](https://cancilleria.gov.co/node/7348).
- **Requested design and award.** The Fondo Rotatorio's July 2012 draft tender
  02/2012, Annex 2, includes “Pasaporte Ordinario con Zona de Lectura Mecánica
  (32 paginas)”. Section 6.11 names the perforated “número de la libreta” and
  requires “8 caracteres (dos letras y seis números)”. The contemporaneous
  decree connects this booklet number to the passport number. SECOP I record
  12-1-81076 identifies the awarded supply contract 157-2012. Its signed
  amendment confirms the supply agreement. The definitive technical annex
  and subsequent changes to §6.11 have yet to be verified. The published
  draft describes the requested design. Independent operational evidence below
  establishes use of its lexical form. [Tender, pp. 53–57](https://cancilleria.gov.co/sites/default/files/proyecto_de_pliego_de_condiciones_pasaportes_pdf.pdf),
  [official procurement record](https://datos.gov.co/resource/qddk-cgux.json?numero_de_constancia=12-1-81076),
  [signed amendment](https://cancilleria.gov.co/sites/default/files/modificacion_no_2_0.pdf).
- **Observed entries.** Cancillería's 24 August 2015 returns list labels the
  column “NÚMERO DE PASAPORTE” alongside identification and place of issue.
  Across 14 pages, 378 entries in that column have two uppercase letters and
  six digits, including 25 with a leading zero in the suffix. Two entries
  show two letters and only five digits. The list omits document class and
  model. Their printed form, potential transcription history and applicability
  to ordinary books remain unresolved. Both fall outside the qualified scope.
  The public package contains synthetic values only.
  [Issuer returns list](https://cancilleria.gov.co/sites/default/files/tramites_servicios/pasaportes_devueltos_-_24_ago_2015_v2.pdf).
- **Electronic generations.** The issuer introduced electronic ordinary books
  on 1 September 2015. PRADO identifies the 1 March 2019 ordinary book.
  Cancillería announced a new production model with transition beginning
  1 April 2026. Its August 2026 regulation and current FAQ identify the
  electronic passport and the alphanumeric field. These documents leave the
  exact positions and series of those electronic generations unqualified.
  [Canadian IRB, §§2–3 and Colombian embassy evidence](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=456467&pls=1),
  [PRADO 2019 ordinary model](https://www.consilium.europa.eu/prado/en/COL-AO-04001/index.html),
  [issuer transition announcement](https://cancilleria.gov.co/sala-de-prensa/noticias/gobierno-presenta-nuevo-pasaporte-con-modelo-de-soberania-de-datos-y-mayor-seguridad-digital),
  [Resolución 10927/2026](https://cancilleria.gov.co/normograma/compilacion/docs/resolucion_minrelaciones_10927_2026.htm).

**Grades and limits.**

- **Legal field identity.** **SOURCED** for the respective conventional and machine-readable periods.

- **Eight positions, two letters and six digits.** **SOURCED** as the requested 2012 design. **CORROBORATED** as an observed historical envelope, including the order, uppercase ASCII representation and preserved zeros. Complete generation-wide coverage and the full range of allocated prefixes remain open.

- **Allocation, class and control.** **UNSOURCED** for assignments over the full envelope. It accepts 676 million strings, including zero suffixes and unused series. Exceptional, executive, diplomatic, emergency or other document classes can overlap. The historical and electronic gaps expose callers to false negatives.

- **Faker.** **CORROBORATED / LEXICAL_ONLY.** The issuer returns list contains 149 AN entries with six decimal digits. The Faker chooses AN and six independent decimal draws. The list gives no class-specific AN allocation guarantee. A February 2021 Education Ministry receiving form also illustrates the general two-letter/six-digit shape with AV, without identifying the issuing country or generation. [Receiving instructions](https://www.mineducacion.gov.co/1759/articles-403540_recurso_7.pdf).

There is no population-wide personal-passport existence test. Neither parsing
nor generation establishes issuance, assignment, nonassignment, uniqueness,
authenticity, holder identity, status, expiry or travel eligibility. Generated
numbers can collide with real passports. The independent TD3 parser handles
MRZ controls.

[source-1]: https://www.registraduria.gov.co/Ahora-la-cedula-es-de-10-digitos.html
[source-2]: https://www.registraduria.gov.co/IMG/pdf/circular_unica_v_9.pdf
[source-3]: https://www.dian.gov.co/atencionciudadano/LMDP/Cercania-al-Ciudadano/Asistencia-al-Usuario/Instructivos/IN-CAC-0237.pdf
