# Peru

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Peru Carné de Extranjería number](#pe-ce-provenance)
- [Peru domestic ordinary electronic passport number](#pe-passport-provenance)
- [Peruvian Código Postal Nacional](#pe-cpn-provenance)
- [Peruvian Código Único de Identificación](#pe-cui-provenance)
- [Peruvian Registro Único de Contribuyentes](#pe-ruc-provenance)

<a id="pe-ce-provenance"></a>

## Peru Carné de Extranjería number

`pe.ce` · `Stdnum\PE\Ce`

Nine compact decimal digits for the modern field or eleven for the documented 2003 card.

**Generation.** Use nine numeric positions for the modern resident card number illustrated in the SBS guide. The eleven-position 2003 field, N-prefixed cards and separate CUE stay outside this profile.

**PARTIAL.** MIGRACIONES issues the Carné de Extranjería to foreign residents. Its predecessor DIGEMIN issued the historical mechanised card. This Document contract accepts the complete number in two documented card families. It exposes no citizenship, holder, residence or card-validity inference. The Peruvian CUI/DNI, RUC, foreign passport and temporary permit (CPP) have separate identities. [MIGRACIONES Resolution 204-2020, recitals and art. 1](https://cdn.www.gob.pe/uploads/document/file/1499669/RS_204_2020_Migraciones.pdf) · [MIGRACIONES on the foreigner identification register](https://www.gob.pe/institucion/migraciones/noticias/1047357-migraciones-implementara-el-codigo-unico-de-identificacion-de-extranjeros)

- **Number on the card.** **SOURCED.** The SBS guide labels the printed field “Número de carné de extranjería (9 dígitos)” on an illustrated resident card. The 2003 Interior Ministry annex requires “texto CE seguido por el número de Carné de Extranjería (11 dígitos)”. Its 2010 successor repeats the eleven-digit field. Keep the nine or eleven ASCII digits including leading zeros. The adjacent CE label, reverse-side production serial, MRZ prefix and security code have separate meanings. The national payroll intake permits up to eleven digits; this limit alone does not establish the other widths as issued numbers. [SBS guide, printed p. 9](https://www.sbs.gob.pe/Portals/3/GuiaPracticaPoblacionRefugiada.pdf) · [RM 2073-2003-IN, annex, pp. 12–14](https://spij.minjus.gob.pe/Normas/textos/241103T.pdf) · [2010 replacement annex, pp. 25–27](https://spij.minjus.gob.pe/Normas/textos/050810T.pdf) · [SUNAT payroll specification](https://orientacion.sunat.gob.pe/sites/default/files/inline-files/mu-0441-pvs-T-Registro_RM_170_2023_TR_0.pdf).

- **Replacement and retention.** **SOURCED.** Article 47.3 prescribes “conservando el CUE” on duplication or update. Article 21 describes the CUE as the RIM-assigned, invariable digital identity attribute. The historical design even provided a previous-card-number field. These provisions establish persistence of the CUE. They supply no universal equivalence or automatic conversion between every printed CE and that attribute. The 2022 electronic card design maintained the validity of previously issued 2020-design cards. [DS 002-2021-IN, art. 47.3](https://busquedas.elperuano.pe/api/visor_html/1937631-1) · [DS 011-2024-IN, art. 21](https://busquedas.elperuano.pe/api/visor_html/2337115-1) · [Resolution 172-2022, art. 2](https://www.gob.pe/institucion/migraciones/normas-legales/3291973-0172-2022-migraciones).

- **Other generations and controls.** **SOURCED** for the existence of N-prefixed cards. MIGRACIONES' published notice directs their holders to its offices. **UNSOURCED** for the following alphabet, width and allocation of that series. It remains outside this specifically numeric profile. The reviewed print specifications distinguish an OCR security code but supply no all-issue checksum or forbidden range for the printed card number. A mistyped or unallocated number may pass. [Blank issuer instructions](https://sel.migraciones.gob.pe/servmig-valreg/verificarce) · [SBS guide reproducing the notice](https://www.sbs.gob.pe/Portals/3/GuiaPracticaPoblacionRefugiada.pdf).

The labelled nine-digit illustration supplies a contemporary field check. No personal issuance or immigration lookup ran. The historical eleven-digit field is specified in two successive instruments. Actual older issues, especially other spellings and N-prefixed cards, remain the open reality-test gap. All fixtures are synthetic. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Use nine numeric positions for the modern resident card number illustrated in the SBS guide. The eleven-position 2003 field, N-prefixed cards and separate CUE stay outside this profile. 2 decimal draws, 0–9999 then 0–99999, padded to four and five digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="pe-passport-provenance"></a>

## Peru domestic ordinary electronic passport number

`pe.passport` · `Stdnum\PE\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `pe.passport` accepts
`[0-9]{9}` for the nine-digit family of ordinary electronic passports
issued domestically by Migraciones. All nine ASCII positions are significant.
The LEXICAL_ONLY Faker selects 12 and draws the remaining seven digits.
The first two characters are a synthetic choice.

**Issuer, generation and field.**

- **2010 ordinary mechanised book.** PRADO dates PER-AO-01003 to 26 October
  2010. Its biodata example marked MUESTRA displays C followed by six digits
  beneath “PASAPORTE No. / PASSPORT NO.” A separate “DOCUMENTO DE IDENTIDAD
  No.” has eight digits. The MRZ adds fillers and a check digit to its
  representation. The example establishes a historical alternative. It
  supplies no series allocation or complete positional rule for that edition.
  Migraciones reports mechanised issuance ended on 7 July 2016.
  [PRADO 01003](https://www.consilium.europa.eu/prado/en/PER-AO-01003/index.html),
  [ordinary visual field](https://web.archive.org/web/20201227204444id_/https://www.consilium.europa.eu/prado/images/158122.JPG),
  [Migraciones, passport classes](https://www.gob.pe/161-tipos-de-pasaporte).
- **2016 electronic book.** PRADO dates PER-AO-02001 to 8 July 2016.
  Its type-P biodata page has nine ASCII digits with an initial zero under
  “PASAPORTE No. / PASSPORT No.”, a separate eight-digit DNI and a separate
  L-prefixed marking above the passport field. The MRZ repeats the nine
  digits before its own control. The Ministry of Foreign Affairs' electronic
  passport blocking guide, p. 2, displays another type-P visual field with
  nine zeros. The guide's CAPTCHA and eight-digit SMS secret operate the
  blocking service. Only the labelled field witnesses the number.
  [PRADO 02001](https://www.consilium.europa.eu/prado/en/PER-AO-02001/index.html),
  [biodata image](https://web.archive.org/web/20190330054518id_/https://www.consilium.europa.eu/prado/images/280574.jpg),
  [ministry guide](https://www.consulado.pe/es/Houston/Documents/INSTRUCTIVO%20%20DEL%20SISTEMA%20DE%20BLOQUEO%20DE%20PASAPORTES%20%20ELECTRONICOS%20EMITIDOS%20EN%20LOS%20CONSULADOS%20PERUANOS.pdf).
- **Scope through November 2026.** Migraciones identifies itself as the
  domestic issuer and the Ministry of Foreign Affairs as issuer abroad.
  On 7 May 2024 domestic ten-year adult issuance began. Nagoya records
  a consular validity change from 6 January 2025. Migraciones' 2026 adult
  issuance instructions require the applicant's DNI at payment. A current
  issuance service or a change in validity supplies no new serial syntax.
  Diplomatic, special, emergency and salvoconducto documents remain outside
  scope, as do the allocations of consular books.
  [Migraciones, e-passport](https://www.gob.pe/165-pasaporte-electronico),
  [domestic ten-year launch](https://www.gob.pe/institucion/migraciones/noticias/945363-migraciones-a-partir-del-martes-7-de-mayo-se-inicia-la-expedicion-de-pasaportes-con-vigencia-de-10-anos),
  [consular issuance](https://www.consulado.pe/es/Nagoya/tramite/Paginas/pasaporte.aspx),
  [adult issuance](https://www.gob.pe/174-obtener-pasaporte-electronico-para-mayores-de-edad).

**Rules and costs.**

- **Nine ASCII decimals, preserving zeros.** **CORROBORATED**, `pe-passport-electronic-positions`. Mónica Peralta's June 2024 examination names the Peruvian “National ePassport”, its issuer “Superintendencia Nacional de Migraciones” and “Numbering: nine digits”. The ministry and PRADO examples show the visual representation and its zeros. This supports a domestic electronic family. [Peralta, Peru section](https://securedocumentnews.com/news/2024/jun/28/the-evolution-of-latam-passports-tradition-meets-innovation-part-3/).

- **Fixed 12 and seven decimal draws.** **CORROBORATED** for lexical generation. Danske Bank's independent receiving specification, p. 8, names “Peruvian Passport Number” and explicitly gives “9 digits: 999999999”. Each of the nine chosen positions belongs to this domain. Neither 12 nor any other prefix is mandatory, reserved, or asserted to be allocated. [Danske Bank](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

- **Allocations, other classes and issuance history.** **UNSOURCED**, `pe-passport-allocation-history`. Contraloría's 2022 report, table 1, records nine-digit 12-series electronic booklet **stock** delivered to Migraciones in 2020–21 and lists other supplies under separate columns. The table alone cannot identify an assigned visual passport number. No allocation rule is drawn from the stock range. [Contraloría report](https://vigilante.pe/wp-content/uploads/2022/09/migraciones-contraloria.pdf), [issuer of the audit confirms the report](https://www.gob.pe/institucion/contraloria/noticias/654583-funcionarios-de-migraciones-dilataron-sin-justificacion-compra-de-700-mil-pasaportes-electronicos-ocasionando-desabastecimiento).

The eighth final provision of Legislative Decree 1130 (2012) contemplated
using the holder's DNI number upon regulation, while preserving previous
numbers until expiry. The eleventh final provision of Legislative Decree
1236 (2015) instead described a passport's own number linked to the DNI in
Migraciones' electronic records. Its repealing provision expressly names
the earlier clause. The texts do not identify which actual books, if any,
used the DNI-based scheme. Neither establishes the visual number of an
entire generation. [2012 decree](https://busquedas.elperuano.pe/dispositivo/NL/875566-4),
[2015 decree](https://elperuano.pe/normaselperuano/2015/09/26/1292707-6.html).

An earlier issued passport can fail the nine-digit rule. An unallocated
sequence, unrelated payment reference or nonordinary number can match. No
personal-population existence check was used. Offline matching and generation
establish no issuance, nonassignment, uniqueness, authenticity, holder
identity, status, expiry or travel eligibility.

<a id="pe-cpn-provenance"></a>

## Peruvian Código Postal Nacional

`pe.cpn` · `Stdnum\PE\Cpn`

`pe.cpn` represents the Ministerio de Transportes y Comunicaciones’ Código Postal Nacional (CPN). The ministry’s postal-sector bulletin states “El CPN ha quedado definido por cinco dígitos”. Its charts 31–33 identify the department or postal region (two digits), departmental routing zone (one digit) and postal district/locality (two digits). The UPU sheet lists the 25 prefixes from 01 Amazonas through 25 Ucayali and prints the ministry’s own 15082 and the 15074 example. The ministry specifies zone 0 for the regional capital and 1–8 for the other routing zones. **SOURCED** for the widths, department set and third-digit domain. [MTC bulletin, pp. 16–17](https://cdn.www.gob.pe/uploads/document/file/4776354/Bolet%C3%ADn%20Estad%C3%ADstico%20del%20Sector%20Postal%20%E2%80%93%20Segundo%20Semestre%202022.pdf?v=1688574004) · [UPU Peru, department list and examples](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/perEn.pdf)

**Presentation and generation.** Address specimens print five contiguous digits. The boundaries of 2+1+2 components do not introduce a display separator. Earlier Lima locality/district labels are outside this national field. The Faker draws the department in 1–25 and the remaining three digits in 000–899, padding each part. Region and routing zone are checked independently of the final district’s allocation. A structurally valid result supplies no address or assignment check.

<a id="pe-cui-provenance"></a>

## Peruvian Código Único de Identificación

`pe.cui` · `Stdnum\PE\Cui`

Eight decimal CUI digits, optionally followed by a historical uppercase verifier letter or a hyphen and a letter or digit. Canonical output keeps the eight CUI digits.

**Generation.** Generate the eight decimal positions of the RENIEC CUI. The historical letter and later numeric card verifier are separate from the personal field and omitted.

**PARTIAL.** RENIEC assigns the CUI to the person. Article 87 links the number on a DNI to the holder's personal record. RENIEC's birth-register directive calls it the “Código Único de Identificación (CUI)” and describes its assignment at registration of the birth. The adjacent definition of the eight- or ten-digit *número de acta* refers to the registration document. The eight-digit CUI has the Person facet. A RUC, passport, electoral booklet or card-production number identifies a different field. [Registration regulation, art. 87](https://www.reniec.gob.pe/portal/html/rrcc/DECRETO_SUPREMO_015_98_PCM.pdf), [RENIEC directive DI-031-DRC/005, §§4.3–4.4](https://cdn.www.gob.pe/uploads/document/file/6081081/5382747-directiva-di-031-drc-005-regularizacion-de-actas-de-nacimiento-con-codigo-unico-de-identificacion-cui-preimpreso-o-numeracion-preimpresa-que-no-correspondan-primera-version.pdf?v=1710884353)

- **Canonical personal field.** **SOURCED.** The DNIe ABI record specifies eight bytes for “Valor CUI” and one separate byte for “Valor Dígito de verificación”. EsSalud §6.4 independently identifies the numeric birth-record CUI and says it “consta de ocho (08) dígitos”. Preserve all eight ASCII digits, including leading zeros. Birth-record or card numbers with the same shape can pass. [RENIEC DNIe technical guide, part IV, p. 46](https://serviciosportal.reniec.gob.pe/static/portal/pdf/manual_comandos_dnie_v1.pdf), [EsSalud, Resolution 1472-GG-2013, §6.4](https://www.essalud.gob.pe/transparencia/pdf/informacion/46655ResNo1472-GG-ESSALUD-2013.pdf).

- **Visible verifier and historical change.** **SOURCED** for separate fields, letter-to-digit transition and contemporary print layout. The 1999 rule added a letter. Resolution 470-2007 replaced it with a digit on newly printed documents. In August 2007, Resolution 692 required the numeric equivalent in the database for existing documents. RENIEC explicitly says “el dígito de verificación no forma parte del número de DNI (Código Único de Identificación)”. Its public user guide shows the verifier following a hyphen. RENIEC's museum chronology shows a 2004 issue on the blue ISO ID-02 model with eight red digits immediately followed by a black uppercase letter under the CUI label. The later illustrated cards separate the extra field with a hyphen. Accept the bare CUI, the eight digits followed directly by a historical uppercase ASCII letter, or the hyphenated display with a single uppercase letter or digit. Disclosure returns the same eight digits. A ninth contiguous digit is ambiguous and falls outside these layouts, as do lowercase suffixes and other punctuation. [RENIEC illustrated chronology](https://identidad.reniec.gob.pe/documents/d/guest/cronologia-de-documentos) [RENIEC announcement, 14 August 2007](https://www.reniec.gob.pe/portal/detalleNota.htm?nota=243), [RJ 470-2007](https://spij.minjus.gob.pe/Normas/textos/250507T.pdf), [RJ 692-2007](https://spij.minjus.gob.pe/Normas/textos/150807T.pdf), [RENIEC Mesa de Partes guide, p. 11](https://apps.reniec.gob.pe/MesaPartesVirtual/recursos/pdf/PERSONA_NATURAL.pdf).

- **Verifier equation, historical alphabet and allocation.** **UNSOURCED** for an all-edition equation, complete letter table or reserved body range (`pe-cui-verifier`). Article 2 of RJ 470-2007 names technical report RE-GI-SGPIT-GI-DNI-CCDV-7.1-IT as the formation specification. The Gazette text does not reproduce that report. A search by its exact reference, the DNIe guide and the public display instructions yielded neither its coefficients nor the complete historical equivalence table. A supplied verifier with the wrong value or an unallocated letter can pass. Validation does not check it, report it, store it or infer the card edition. The eight-digit field persists across different physical designs. RENIEC's chronology separately lists seven- and eight-digit electoral booklets preceding the DNI. [RENIEC chronology](https://identidad.reniec.gob.pe/documents/d/guest/cronologia-de-documentos), [RENIEC legislation](https://spij.minjus.gob.pe/Normas/textos/150807T.pdf).

The issuer's print illustrations and chip fields provide the reality check for supported representations. No personal existence test was performed, and other historical inputs may be missed. The fixtures are synthetic. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Generate the eight decimal positions of the RENIEC CUI. The historical letter and later numeric card verifier are separate from the personal field and omitted. 1 decimal draw, 0–99999999, padded to eight digits. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="pe-ruc-provenance"></a>

## Peruvian Registro Único de Contribuyentes

`pe.ruc` · `Stdnum\PE\Ruc`

**Encoded fields.** `prefix(): string` preserves the first two digits and `checkDigit(): string` returns the verified eleventh digit. The [SUNAT guide](https://cultura.sunat.gob.pe/sites/default/files/Guia-Tributaria-Aduanera_NAF.pdf) illustrates prefixes 10, 15 and 20. [Payroll field 23](https://www.sunat.gob.pe/orientacion/pvs/registro/manual/mu-0441-pvs-T-Registro-baja-73-77.pdf) also permits 17. These examples cannot classify every holder. These getters do not reconstruct a civil identifier. For the `10` series, call `toCui()` explicitly to extract the eight civil digits.

**PASS for the current eleven-digit structure.** SUNAT administers the RUC for natural persons and legal entities. Its taxpayer guide calls the number “único, consta de once dígitos”. Legislative Decree 943, article 3, establishes its permanence. The RUC has Tax, Person and Company facets. A DNI or foreigner's document can identify an applicant. Neither document number alone is an eleven-digit RUC. Company incorporation is a separate registration. [SUNAT taxpayer guide, RUC section](https://cultura.sunat.gob.pe/sites/default/files/Guia-Tributaria-Aduanera_NAF.pdf), [Legislative Decree 943](https://www.sunat.gob.pe/legislacion/ruc/fdetalle.htm).

- **Alphabet, width and presentation.** **SOURCED.** SUNAT's electronic-receipt screen labels the field “Número de RUC del Emisor” and passes it to its eleven-digit validator. Accept eleven compact ASCII decimal digits, retaining all zeros. Spaces, grouping and signs fall outside this spelling. [SUNAT receipt form](https://ww1.sunat.gob.pe/ol-ti-itreciboelectronico/consultavalidez1.jsp), [associated validation code](https://ww1.sunat.gob.pe/a/js/js.js).

- **Control.** **SOURCED** for the issuer's RUC intake. The form calls esrucok, which checks the width and calls valruc. For the eleven-digit branch the ten body weights from left to right are 5, 4, 3, 2, 7, 6, 5, 4, 3 and 2. The last digit is (11 − weighted sum modulo 11) modulo 10. Remainders zero and one yield controls one and zero respectively. SUNAT's example electronic invoice names the issuer field and its sample passes. Synthetic tests cover every remainder and change only the final digit in paired negatives. [Validation routine](https://ww1.sunat.gob.pe/a/js/js.js), [SUNAT example, Annex VI](https://www.sunat.gob.pe/legislacion/superin/2019/anexoVI-114-2019.pdf).

- **Prefixes.** **SOURCED** for examples, **UNSOURCED** for an exhaustive allocation table (pe-ruc-allocation). The taxpayer guide illustrates 10 plus DNI plus control, 15 for a foreign natural person and 20 for a legal entity. SUNAT's payroll specification also permits 17 in its CAS worker field. The general receipt validator imposes no prefix test. Unknown or unallocated series can pass. Rejecting all other prefixes on these programme-specific lists would risk rejecting issued numbers. [Taxpayer guide](https://cultura.sunat.gob.pe/sites/default/files/Guia-Tributaria-Aduanera_NAF.pdf), [payroll field 23](https://www.sunat.gob.pe/orientacion/pvs/registro/manual/mu-0441-pvs-T-Registro-baja-73-77.pdf).

- **Generation change.** **SOURCED.** From 2 October through 31 December 2000 the eight-digit number remained mandatory. Taxpayers could also show the eleven-digit number alongside it. Specified receipts and notes printed in December had to show both. From 1 January 2001 only the eleven-digit number was valid. The historical eight-digit register is outside this current-format contract. The input function checks eleven digits before entering its arithmetic routine, which also contains a separate legacy branch. The library does not convert an old eight-digit RUC into the eleven-digit format. The separate `Ruc::fromCui()` and `toCui()` operations concern eleven-digit RUCs starting with `10`. [Resolution 091-2000, arts. 2–3](https://www.sunat.gob.pe/legislacion/superin/2000/091.htm), [SUNAT legal interpretation 122-2012](https://www.sunat.gob.pe/legislacion/oficios/2012/informe-oficios/i122-2012.pdf).

The official client manual labels the shared example a test bank. All other positive arithmetic vectors are synthetic, obtained locally from the issuer's static function. No record was queried. The structural result gives no evidence of allocation, activity or holder identity. The personal route embeds a DNI. Applications can mask the complete RUC. [SUNAT test bank illustration](https://orientacion.sunat.gob.pe/sites/default/files/inline-files/Manual_Usuario%20Aplicaci%C3%B3n%20ClienteSserif_0.pdf).

The structural Faker fixes the issuer's legal-entity prefix 20, makes one inclusive draw from 0 to 99,999,999 for the eight middle digits, pads on the left and appends the control. Its seed-42 output is `20601103754`. This profile avoids embedding a natural person's DNI. Its values may coincide with an assigned entity number.
