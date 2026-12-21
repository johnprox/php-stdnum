# Paraguay

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Paraguay Cédula de Identidad Civil](#py-cedula-provenance)
- [Paraguay Registro Único de Contribuyentes](#py-ruc-provenance)
- [Paraguayan ordinary passport number, electronic A series](#py-passport-provenance)
- [Paraguayan postcode](#py-codigo-postal-provenance)

<a id="py-cedula-provenance"></a>

## Paraguay Cédula de Identidad Civil

`py.cedula` · `Stdnum\PY\Cedula`

**Civil fields.** `serialNumber(): string` returns the digits with all
leading zeros. `duplicateLetter(): ?string` returns the optional final
letter or `null`. For example, `Cedula::parse('000.001-B')` yields
`'000001'` and `'B'`. The letter distinguishes otherwise identical
serials under the Comptroller's duplicate convention. Keep it when
comparing identities. It carries no tax verifier.

Positive decimal serial with optional uppercase duplicate letter. Dots may group thousands and a hyphen may precede the letter.

**Generation.** Draw a positive seven-digit serial under the modern digit-only civil profile documented by the Policía Nacional. Duplicates with a letter and the taxpayer’s separate verifier stay outside the sample.

**PARTIAL.** The Departamento de Identificaciones of the Policía Nacional maintains the civil identification register and issues cédulas to residents. Its history says “El Número de la Cédula de Identidad es de orden correlativo, a partir del Nº 1”. The same page distinguishes the separate I.C. inscription reference. A civil cédula can precede taxpayer registration or continue to identify someone without a RUC. DNIT uses the civil number for qualifying persons, with a separately assigned fiscal verifier. The Person contract has no RUC verifier or taxpayer enrollment semantics. [Police history and registers](https://www.policianacional.gov.py/identificaciones/quienes-somos/) · [Tax registration and verifier](py.md#py-ruc-provenance)

- **Serial and historical editions.** **SOURCED** for a positive decimal serial. In 1924 the first series ran from one through 15,000. The police describe a change to card format in 1962 and seven-position assignments by 2017. The department reported approaching nine million in 2022. The Ministry of Interior's blank cédula field asks for numeric input and supplies no maximum width. Reject an all-zero body. **UNSOURCED** for any all-period upper bound or prohibition of zero padding. Preserve every supplied digit, even where another spelling denotes the same serial. Very long or padded unissued spellings may pass within the common input bound. [Police chronology](https://www.policianacional.gov.py/identificaciones/quienes-somos/) · [Interior Ministry blank form](https://datos.mdi.gov.py/) · [Police interview on numbering](https://mediosdelestado.gov.py/radios/2022/11/07/exhortan-a-la-ciudadania-a-retirar-documentos-de-identidad/).

- **Presentation and duplicates.** **SOURCED** for dot-separated thousands and an identifying letter after a duplicate numeric serial. The Comptroller's FAQ gives a pair of examples distinguished by the suffix on one cédula. The Judiciary also acknowledges alphanumeric cédulas. Use compact digits, or groups of three with one to three digits before the first dot. The optional single uppercase ASCII letter is preserved in compact text. A hyphen may separate it in the printed spelling. **UNSOURCED** for the exhaustive issued suffix letters. Restricting every civil duplicate to the RUC's tax-schema A–D would import another field's rules. Unsupported historical alphabets could be missed, and unassigned suffixes can pass. [Comptroller FAQ, question 7](https://www.contraloria.gov.py/index.php/noticias/44-djbr/1003-preguntas-frecuentes) · [Judiciary on alphanumeric cédulas](https://www.pj.gov.py/notas/30616-informe-estadistico-de-redam-y-ras) · [INE entry instructions](https://siepy.ine.gov.py/).

The Police and Comptroller material supplies the reality checks for short, dotted and lettered forms. Neither the cédula history nor the duplicate instructions give a checksum for the civil serial. A syntactically acceptable number may be unassigned or refer to a different person. No private register was queried, so population coverage and historic anomalies remain open. The fixtures use synthetic text. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** Draw a positive seven-digit serial under the modern digit-only civil profile documented by the Policía Nacional. Duplicates with a letter and the taxpayer’s separate verifier stay outside the sample. 1 decimal draw, 1000000–9999999. The injected clock is ignored. Local fixtures can coincide with an issued value.

<a id="py-ruc-provenance"></a>

## Paraguay Registro Único de Contribuyentes

`py.ruc` · `Stdnum\PY\Ruc`

**RUC fields.** `numericPart(): string` preserves all digits of the
body. `suffixLetter(): ?string` returns its optional A–D or `null`.
Keep the letter in the identifier. Under [RG 79/2021, art. 7][source-1],
the DV is separate. `suppliedCheckDigit(): ?string` returns that verified
digit only when supplied, including after PHP serialization.
`Ruc::parse('12C-0')` yields `'12'`, `'C'` and `'0'`.
Parsing just `'12C'` yields a `null` check even though
`format(RucFormat::Separated)` can calculate one. String conversion and JSON
preserve only the canonical body. Parsing that body again returns `null`
for the supplied DV. The digits and suffix cannot
establish holder category or a matching civil document.

**PARTIAL.** DNIT administers the RUC formerly administered by SET. RG 79/2021, articles 6–7, says “El Identificador RUC será numérico” and “El DV no forma parte del Identificador”. The taxpayer identity and its separately assigned verifier have different field boundaries. A Paraguayan civil identity number supplies the RUC for certain natural persons. The RUC also identifies legal persons and other entities. A fiscal document's 44-character CDC embeds the RUC and has its own verifier. [RG 79/2021][source-1], [SIFEN manual v150, §§10.1–10.2 and fields D101–D102](https://www.dnit.gov.py/documents/20123/420592/Manual%2BT%C3%A9cnico%2BVersi%C3%B3n%2B150.pdf/e706f7c7-6d93-21d4-b45b-5d22d07b2d22?t=1687362295907)

- **Body and representation.** **SOURCED** for SIFEN's three to eight positions and a decimal body with an exceptional terminal A–D. The schema's `tRuc` requires an initial nonzero digit, followed by digits and an optional terminal digit or A–D. D101 is the issuer's RUC and D102 its separately reported decimal verifier. The parser accepts the bare body or article 7's spelling with a hyphen and one verifier. An uninterrupted run always denotes the body, so a digit is never silently split off. Explicit canonical disclosure returns the unchanged body, including zeros. Explicit `Separated` renders the statutory spelling. This bounded parser does not process documents carrying the pre-2007 coding. [SIFEN DE_Types_v150.xsd, tRuc](https://ekuatia.set.gov.py/sifen/xsd/DE_Types_v150.xsd), [RG 79/2021, art. 7][source-1].

- **Verifier.** **SOURCED** when a verifier is supplied. SET's “CALCULO Digito verificador - RUC” converts an uppercase suffix to its decimal ASCII representation. Multiply digits from the right by 2, 3, …, 11 cyclically. A sum congruent to 0 or 1 modulo 11 gives 0, otherwise the verifier is 11 minus the remainder. The supported maximum expands to nine digits, so no weight reset occurs. All ten verifier alternatives are tested against synthetic bodies and the SIFEN §10.1 worked pair. A correct verifier alone gives no registration evidence. Detection credits the checksum only on the hyphenated branch, where the supplied verifier was checked. [SET verifier specification](https://www.dnit.gov.py/documents/20123/224893/D%C3%ADgito%2BVerificador.pdf/fb9f86c8-245d-9dad-2dc1-ac3b3dc307a7?t=1683354226554.pdf).

- **Series and leading zeros.** **SOURCED** for named assignments, **UNSOURCED** for an exhaustive allocation or general leading-zero rejection (`py-ruc-series`). Resolution 1551/2006 introduced replacement numbers, including the 50-million foreign-person and 80-million entity series. RG 133/2023 revised the qualifying holders of the 50-million series and prescribed a migration for certain prior noncitizen registrations between August 2023 and May 2024. Previously issued numbers remain structurally representable. Preserve supplied zeros, including leading zeros, rather than applying the e-invoice field's initial-digit restriction to every use of the RUC. Unassigned, padded and all-zero bodies may pass. Earlier widths outside the bounded profile may fail. [Resolution 1551/2006, arts. 6–10](https://www.dnit.gov.py/documents/20123/268757/Resoluci%C3%B3n%2BN%C2%BA%2B1551_06.pdf/b69a5282-cf3a-a1dc-5dc5-7676bb90cd0c?t=1684181482338), [RG 133/2023, arts. 1–2](https://www.dnit.gov.py/en/web/portal-institucional/w/rg-133/23).

The 2026 SIFEN testing guide requires the issuer's registered identity and real customer information for its test participant fields. No holder lookup was performed. The missing personal-number reality check leaves the scope of historical assignments open. String conversion and JSON return canonical text. Select the masked format for display. [DNIT testing guide, §2](https://www.dnit.gov.py/documents/20123/424160/Guia%2Bde%2BPruebas%2Bpara%2Be-kuatia.pdf/715a15bf-d866-afe3-49e2-c10e05242c95?t=1770659877488)

The native Faker draws a numeric entity-series body in 80000000–89999999 and appends the SET verifier. It parses this verified spelling, retaining the checksum corroboration and the canonical body. Explicit separated presentation includes the DV. Synthetic entity fixtures carry no SIFEN participant credentials and cover neither individuals nor historical recodings. [Resolution 1551/2006, arts. 6–10](https://www.dnit.gov.py/documents/20123/268757/Resoluci%C3%B3n%2BN%C2%BA%2B1551_06.pdf/b69a5282-cf3a-a1dc-5dc5-7676bb90cd0c?t=1684181482338), [RG 79/2021, arts. 6–7][source-1]

<a id="py-passport-provenance"></a>

## Paraguayan ordinary passport number, electronic A series

`py.passport` · `Stdnum\PY\Passport`

Uppercase A and six ASCII decimal digits.

**PARTIAL / FORMAT_ONLY.** `py.passport` supports uppercase A and six ASCII digits in the ordinary electronic series observed on Paraguayan books issued in 2024. All six positions, including the initial zero, survive canonicalisation.

- **Issuer and generations.** **SOURCED.** The Departamento de Identificaciones of Paraguay's Policía Nacional names and issues “El Pasaporte Paraguayo”. Paraguay announced electronic issuance of ordinary passports in July 2023. The consular manual distinguishes diplomatic and official documents and separately illustrates a provisional return document. A six-zero placeholder on a provisional form gives no ordinary production rule. [Policía Nacional service](https://www.identificaciones.gov.py/egov/pasaporte/), [government announcement, 10 July 2023](https://www.ip.gov.py/ip/2023/07/10/departamento-de-identificaciones-inicia-expedicion-de-documentos-electronicos/), [Foreign Ministry consular manual, annexes 11 and 23](https://www.mre.gov.py/wp-content/uploads/normativa-institucional/9_MANUALCONSULAR_Ultima_Version_abril_2025.pdf).

- **Bounded A family (`py-passport-ordinary-series`).** **CORROBORATED.** Two distinct printed ordinary books appear in separate Ministerio Público publications. Both show type PP, country PRY, issuing authority Policía Nacional, and a labelled “Pasaporte N° / Passport N°” beginning with A and followed by six digits. Both retain the leading zero, with different following digits, and both separately label the cédula. The February book also prints the compact national field before MRZ filler and control. The electronic family's exact allocation dates and ranges are unspecified. The November image is read directly because its web transcription can miscount positions. Tests use synthetic values. [July 2025 publication, PDF p. 62, book issued 14 February 2024](https://www.ministeriopublico.gov.py/archivos/Archivos_pdf/Transparencia/Ley_5189-14/5-Detalles_de_viajes_nacionales_e_internacionales/2025/07_Vi%C3%A1ticos_2_%5Bjulio_2025%5Dparte_3.pdf#page=62), [March 2026 publication, PDF p. 91, book issued 12 November 2024](https://ministeriopublico.gov.py/archivos/Archivos_pdf/Transparencia/Ley_5282-14/i%29_Informes_de_los_viajes_oficiales_realizados_dentro_del_territorio_de_la_Rep%C3%BAblica_o_al_extranjero._/2026/03_Vi%C3%A1ticos_1_%5Bmarzo_2026%5D.pdf#page=91).

- **Historical field relationship.** **SOURCED** for the relationship under Police Resolution 13/96 §1(c), “Unificación del número de Cédula de Identidad con el del Pasaporte.” The Argentine migration authority’s guide shows a fictional historical Paraguayan data page with a nine-digit printed passport field and a more heavily padded identity code. A single example does not establish the width of all historical numbers. In 2017 the Identificaciones director described the change to the booklet number, including K-prefixed books from 2016. No serial width or constructive K interval is qualified. [Supreme Court legal digest, printed p. 177](https://www.pj.gov.py/ebook/libros_files/Digesto_normativo_de_Extranjer%C3%ADa_Tomo_II_Vol_II.pdf), [Argentine migration examination guide, p. 9](https://www.colescba.org.ar/descarga/archivos/archivos/2011/c10n81a2011/migraciones_anexo.pdf), [Identificaciones director's interview](https://www.hoy.com.py/nacionales/numero-de-cedula-ya-no-es-el-mismo-que-el-del-pasaporte-aclaran).

**UNSOURCED** for exhaustive widths and prefixes, punctuation, allocation offices, a national control equation and an issuer-defined constructive series. Other current or historical books can fail, and unissued or unrelated A strings can pass. No cédula, application reference, MRZ verifier, actual issuance or travel eligibility can be inferred from the parse. No holder-level reality test was performed. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Paraguayan ordinary electronic A family observed in 2024, restricted to A0 followed by five decimal digits. After A0 draw 0–99999 and pad to five places. The library keeps the observed first zero. It uses no holder’s serial or historical cédula. Neither the valid issue range nor nonassignment is known. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="py-codigo-postal-provenance"></a>

## Paraguayan postcode

`py.codigo_postal` · `Stdnum\PY\CodigoPostal`

`py.codigo_postal` validates the Código postal postal-routing field. The UPU identifies the Paraguayan “Post code” as “6 digits to the left of the locality name”. Its postal-zone table enumerates 00 (Asunción) through 17 (Alto Paraguay) and shows 001218 and rural 120203. DINACOPA’s announcement, reproduced by Radio Nacional in July 2019, identifies department, district and barrio pairs and gives 001518 for Santa Rosa in Asunción. [UPU Paraguay, postal zone table](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pryEn.pdf) · [Radio Nacional, DINACOPA announcement, 17 July 2019](https://www.radionacional.gov.py/2019/07/17/correo-paraguayo-invita-a-ingresar-a-la-web-y-conocer-el-codigo-postal/)

**SOURCED** for contiguous 2+2+2 decimal positions and postal zones 00–17 inclusive. The three pairs are explanatory. They are not printed with internal separators. The 2019 announcement already calls the six-digit system new. Historical shorter codes and precise conversion or withdrawal dates remain unqualified. The district and sector pairs, including possible zeroes, have no assignment lookup.

**Generation.** One inclusive uniform draw from 0 through 179999, zero-padded to 6 digits. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

[source-1]: https://www.dnit.gov.py/documents/d/global/resolucion-general-n-79_2021_reglamentacion-inscripcion-en-el-ruc-actualizacion-de-datos-y-cancelacion
