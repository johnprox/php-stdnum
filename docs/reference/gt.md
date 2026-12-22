# Guatemala

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Guatemala Código Único de Identificación](#gt-cui-provenance)
- [Guatemalan conventional Número de Identificación Tributaria](#gt-nit-provenance)
- [Guatemalan ordinary passport number](#gt-passport-provenance)
- [Guatemalan postcode](#gt-codigo-postal-provenance)

<a id="gt-cui-provenance"></a>

## Guatemala Código Único de Identificación

`gt.cui` · `Stdnum\GT\Cui`

**Encoded fields.** Under [Decree 39-2010, art. 1](https://www.congreso.gob.gt/assets/uploads/info_legislativo/decretos/2010/039-2010.pdf), `assignedDigits(): string` returns the first eight digits and `checkDigit(): string` the ninth as supplied. `departmentCode(): string` and `municipalityCode(): string` retain the final two pairs, including leading zeros. The decree names the ordinary pair “departamento de su nacimiento” and “municipio de su nacimiento”. It provides for special assignments on consular, naturalisation and foreign-resident registrations. These codes cannot establish a birthplace or current address. Reading the verifier does not check it.

Thirteen decimal digits, compact or printed in groups of four, five and four separated by spaces.

**PARTIAL.** RENAP assigns this personal number at registration. Decree 39-2010 amended article 4 of the RENAP law. Its field rule starts “El Código Único de Identificación -CUI- a asignársele a cada persona natural, se compondrá de trece (13) dígitos”. The number remains with the person. It can appear on a birth certificate, a DPI or a passport, each of which has a distinct document identity. [Congress, Decree 39-2010, art. 1](https://www.congreso.gob.gt/assets/uploads/info_legislativo/decretos/2010/039-2010.pdf) · [RENAP explanation](https://www.renap.gob.gt/noticias/que-es-el-dpi-y-por-que-tengo-cui)

- **Width and spelling.** **SOURCED.** Eight assigned digits, one verifier, two department positions and two municipality positions. Accept thirteen ASCII digits or the printed groups of four, five and four, separated by single spaces. Preserve every digit, including initial zeros. RENAP's 2021 illustration independently shows these groups. The SAT electronic-invoice entry profile also describes a twelve-position spelling. The civil law expressly requires the thirteen positions for personal identification, so the parser never inserts a presumed first digit. [RENAP Board Agreement 99-2012, art. 3](https://www.renap.gob.gt/sites/default/files/informacion-publica/1-acuerdo-de-directorio-99-2012_0.pdf) · [RENAP bulletin 163](https://www.renap.gob.gt/sites/default/files/boletines-publicaciones/inforenap_163_-_08042021_-_que_es_el_cui.pdf).

- **Verifier and geography.** **SOURCED** for the ninth position and the two location fields. The SAT FEL annex directs a weighted sum, multiplication by ten and reduction modulo eleven, excluding the four rightmost positions. It numbers positions but does not give their coefficients or explain an unrepresentable result. **UNSOURCED** for a complete all-issue civil equation or exhaustive location ranges. The annex warns its municipality table can change. The law makes specific provision for consular registrations, naturalisation and foreigners. Neither test runs. A wrong verifier or unassigned location therefore passes. [SAT FEL annex, pp. 160–161, reproduced by a certifier][source-1] · [RENAP law](https://www.renap.gob.gt/sites/default/files/informacion-publica/1_decreto_39-2010_reformas_a_la_ley_del_registro_nacional.pdf).

- **Tax use.** **SOURCED.** From 4 October 2023 newly registered holders used the first nine CUI digits. Effective 17 March 2025, SAT-DSI-393-2025 adopted the complete CUI for eligible individuals and retained their conventional NIT. A provisional suspension ordered on 13 May 2025 was published on 15 May. On 10 September 2026 the Constitutional Court dismissed both challenges. The judgment was published on 23 September. Order IV restored the resolution on the next day, 24 September 2026. Order III limits the obligation to matters of tax significance and preserves limits on SAT access to private information. Person and Tax describe the qualifying uses. An offline parser cannot determine whether a person is registered or correlate the CUI with a previous NIT. [Conventional NIT and statutory chronology](gt.md#gt-nit-provenance) · [Constitutional Court, joined cases 2201-2025 and 2481-2025, official gazette no. 59, pp. 1–8](https://legal.dca.gob.gt/GestionDocumento/DescargarPDFDocumento?idDocumento=384228).

The issuer's illustration establishes the printed format. Synthetic fixtures exercise every position, the geographical fields and the unverified terminal of the assigned portion. No holder or tax-register lookup ran. [Decree 90-2005, original article 4, p. 3 (archived 1 December 2021)](https://web.archive.org/web/20211201184325id_/https://mingob.gob.gt/mingobsites/repeju/wp-content/uploads/sites/2/2021/06/Decreto_90-2005_Ley_Registro_Nacional_de_Personas_RENAP.pdf#page=3) specified department and municipality codes and left the remaining composition details to RENAP. The statutory thirteen-position rule is documented by the 2010 amendment. Earlier issues and unobserved presentations remain an open false-negative risk. No reserved allocation was established. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Eight assigned CUI positions, a lexical ninth verifier and the fixed Guatemala department and municipality fields 01/01. Draw 0–99999999 padded to eight places and one digit 0–9. Append 0101. The first nine positions are synthetic. A complete civil control equation, individual allocation and linked passport or tax assignment remain unqualified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="gt-nit-provenance"></a>

## Guatemalan conventional Número de Identificación Tributaria

`gt.nit` · `Stdnum\GT\Nit`

A conventional two- to twelve-position taxpayer number ending in a decimal digit or K, with SAT filing normalisation.

**PARTIAL.** The Superintendencia de Administración Tributaria (SAT) assigns the NIT through the Registro Tributario Unificado under article 120 of the Tax Code. This contract covers the conventional SAT number held by individuals and legal entities. The competent electronic-invoicing manual names its own NIT field and states “El NIT es un número seguido de un dígito verificador de 0 a 9 o una letra K mayúscula”. The receiving invoice field also serves other identification routes. [SAT RTU registration instructions](https://cdn.c.sat.gob.gt/resources/instructivos/Instructivo-RTU-Inscripci%C3%B3n.pdf), [SAT FEL Reglas y Validaciones, April 2026, annex on NIT and CUI, reproduced by a certifier][source-1], [SAT certified-publisher documentation catalogue](https://portal.sat.gob.gt/portal/documentacion-tecnica-del-regimen-fel/)

- **Width and alphabet.** **SOURCED.** The FEL annex describes 2–12 canonical positions and expressly notes that only the first nine positions had been used through 2019. Use 1–11 decimal body digits and one decimal/K terminal. Preserve every zero. A maximum of nine or a fixed seven-digit body would reject supported widths. A narrower XML participant field is insufficient grounds to remove a zero or reject it in all NITs. Twelve decimal digits can overlap an abbreviated receiving representation for the separate CUI. The spelling alone cannot resolve this overlap. [SAT FEL rules, printed p. 160][source-1].

- **Presentation.** **SOURCED.** The annex permits an issuer to clean user-entered whitespace and periods, the one high or low hyphen immediately before the verifier, and lowercase terminal k. This parser accepts ASCII space and period, ASCII hyphen or underscore in that penultimate position after removing the spaces and periods, and folds k to K. Control characters and other Unicode whitespace are outside the supported presentation. Compact preserves the resulting uppercase text and leading zeros. The optional invoice-input rewrite for `C/F` and `CONSUMIDOR FINAL` concerns the separate final-consumer marker. The marker has no taxpayer-number value. [SAT FEL rules, NIT cleaning annex][source-1].

- **Check and allocation.** **UNSOURCED** for a universal conventional NIT calculation (`gt-nit-control`). In both the January 2024 and April 2026 manuals the conventional NIT section describes the terminal and optional registry check. The subsequent equation expressly operates on the **CUI** verifier five places from the right. These pages cannot establish weights, residue handling or exceptions for the NIT. Each decimal/K ending is retained, including erroneous controls. **UNSOURCED** for series allocation or rejecting zero body ranges (`gt-nit-allocation`). Synthetic unassigned bodies can therefore pass. [2024 SAT manual, §5.1.3–4, reproduced copy](https://es.scribd.com/document/834346859/FEL-Reglas-y-Validaciones-V-1-7-9), [April 2026 SAT manual][source-1].

- **CUI tax-use route.** **SOURCED.** Beginning 4 October 2023 SAT used the first nine CUI digits for newly registered holders. Such a nine-digit NIT falls within this profile. Article 1 of SAT-DSI-393-2025 adopts the CUI digits for tax use and explicitly preserves the pre-existing NIT. Article 2 instructs progressive systems adaptation. Article 3 made the resolution effective on publication, 17 March 2025. A provisional suspension followed in May 2025. The court dismissed the challenges in its judgment of 10 September 2026, in joined cases 2201-2025 and 2481-2025. Order IV restores the resolution on the day following official publication of the judgment. The judgment appeared in the official journal on 23 September 2026. The resolution resumed effect on 24 September within the tax-related scope in order III. The full CUI remains issued by RENAP and can serve as the tax identifier for eligible persons. Parsing a conventional SAT number cannot establish that civil identifier or its linkage. The separate 13-digit CUI tax presentation is outside this parser's scope. [Implementation figures reported by the official Diario de Centro América](https://dca.gob.gt/noticias-guatemala-diario-centro-america/en-marcha-nueva-modalidad-de-nit/), [SAT resolution, arts. 1–3, facsimile](https://opconsultor.wordpress.com/wp-content/uploads/2025/03/sat-dsi-393-2025.pdf), [Constitutional Court judgment, joined cases 2201-2025 / 2481-2025](https://legal.dca.gob.gt/GestionDocumento/DescargarPDFDocumento?idDocumento=384228), [official journal's account of the ruling](https://dca.gob.gt/noticias-guatemala-diario-centro-america/cc-declara-sin-lugar-acciones-legales-y-mantiene-vigente-la-unificacion-del-dpi-como-nit/).

SAT's Declaraguate tutorial designates 22255559 as an NIT for its training form. A service-specific training account supports a fixture. It does not designate a general synthetic allocation for the library. Other fixtures are constructed from the field rules. No individual, tax registry or invoice was queried. Assignment and population-wide rejection risk remain open, especially for transition records. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. [SAT Declaraguate training instructions](https://declaraguate.sat.gob.gt/declaraguate-web/preguntasFrecuentes/IMPRIMIR_UN_FORMULARIO_EN_PDF.pdf)

**Native generation.**

Conventional eight-position SAT NIT with a seven-place body and one character from 0–9 or K. Draw 0–9999999 padded to seven places, then an offset 0–10 in 0123456789K. The library selects this width within the FEL annex’s range. It samples the terminal without a check computation and uses no training account, CUI or final-consumer marker. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="gt-passport-provenance"></a>

## Guatemalan ordinary passport number

`gt.passport` · `Stdnum\GT\Passport`

Nine ASCII digits, or the joined six-plus-nine printed form. The final nine digits are canonical.

**Generation.** First nine positions of one synthetic Guatemala City CUI.

**PARTIAL / FORMAT_ONLY.** The canonical number has nine ASCII
digits. The 15-digit visual spelling is six internal digits immediately
followed by those nine. Parsing this spelling retains the final nine, including
leading zeros. Both inputs identify the same passport for external use.

**SOURCED for the regulated identifier.** Chapter I of AMN 7-2019 identifies
the ordinary, official and diplomatic documents and assigns their issuance to
the Instituto Guatemalteco de Migración (IGM). Article 68 lists “Número de
pasaporte” and prescribes “una numeración de nueve dígitos”. In March 2023
AMN 001-2023 repealed the regulation. Its successor IGM-017-2023, approved by
AMN 002-2023, retained both provisions in art. 68. The May 2023 amendments
affect exit authorisation and validity extensions. The earlier 1999 regulation
required *at least* nine digits on the first page of ordinary books. It supplies
no fixed maximum for that period. [AMN 7-2019, arts. 64–68](https://servicios.igm.gob.gt/uip/wp-content/uploads/2021/06/ACUERDO-AMN-7-2019.pdf), [IGM's consolidated successor and amendments](https://igm.gob.gt/wp-content/uploads/2025/01/02.-ACUERDOS-DE-AUTORIDAD-MIGRATORIA-NACIONAL-001-2023002-2023.pdf), [historical regulation, art. 47(a)(5)](https://s3-sa-east-1.amazonaws.com/guatemala/eregulations/Media/reglamentodemigracion.pdf).

**SOURCED for the personalised field and its two representations.** In
communiqué 4-2024 the IGM says the first six digits refer to adulthood,
department and municipality. The next nine are the first nine digits of the
holder's CUI. It calls the two groups together a unique passport number.
The historically separate groups were joined on 20 July 2023 for the regional
traveller declaration. Separate printing resumed on 21 March 2024. The IGM
corrected its international instructions to consider only the final nine.
Its June illustration highlights the complete joined field under “Pasaporte
N. / Passport No.”, prints the final nine in bold, and labels identity number
and booklet number separately. The illustrated cover reads “PASAPORTE
ORDINARIO”. The official fictional input `123456123456789` thus yields
`123456789`. USCIS independently asks for a nine-digit Guatemalan passport
number. The IGM procurement reference to art. 68 in its specification for
blank books cannot by itself identify the personalised field. [IGM communiqué, 23 May 2024, reproduced image](https://pbs.twimg.com/media/GOSns7EWEAAJwom.jpg?name=orig), [IGM ordinary field illustration, 26 June 2024](https://pbs.twimg.com/media/GRAkdsQXYAAYmEb.jpg?name=orig), [USCIS I-134A, field 2.8](https://mobile.reginfo.gov/public/do/DownloadDocument?objectID=137169801), [IGM booklet tender 01-2021, §3.1.1(i)](https://www.soy502.com/sites/default/files/14767376bases_manifestacion_de_interes.pdf).

**UNSOURCED** for an exhaustive allocation of the internal six digits, a
passport checksum, allowable inserted separators and construction of an issued passport. The CUI is a separate personal identifier. Its own arithmetic, full
13-digit width and birthplace rules do not become passport checks. The MRZ
check digit has no place in either national input. The notices establish no
separate grammar by holder age or on renewal. Earlier formats, provisional
travel documents and diplomatic or official allocations remain unqualified.
An arbitrary nine-digit string or a wrongly combined internal code may pass.
Books outside the supported formats may fail. No holder-level, registration or
travel-status check was performed. String conversion and JSON return canonical text. Select the masked format for display.
Typed framework fields support editing and persistence.

**CUI conversion.** Use `Cui::toPassport()` and `Passport::toCui()` only for the ordinary book profile described in IGM communiqué 4-2024. The number alone cannot establish that an earlier book used this profile. Calling `toPassport()` discards the last four digits of the CUI. To restore them with `toCui()`, supply the department and municipality codes separately, each as two ASCII digits.

**Native generation.**

IGM communiqué 4-2024 identifies the ordinary passport field as containing “los primeros nueve dígitos del Código Único de Identificación”. Its instructions for international readers retain only those nine positions. Generation takes exactly that prefix of one [synthetic CUI](gt.md#gt-cui-provenance) for the caller's seed and clock. It preserves all eight serial positions, including leading zeros, and the same opaque ninth civil verifier. The four CUI geography positions stay outside the passport field. This profile does not construct six internal book digits, establish a valid civil control, link a holder to a book or indicate travel eligibility. [IGM communiqué, 23 May 2024, reproduced image](https://pbs.twimg.com/media/GOSns7EWEAAJwom.jpg?name=orig)

<a id="gt-codigo-postal-provenance"></a>

## Guatemalan postcode

`gt.codigo_postal` · `Stdnum\GT\CodigoPostal`

`gt.codigo_postal` validates the Código postal postal-routing field. The UPU’s “Postcode” specifies “5 digits to the left of the locality name (department)” and diagrams department, distribution route and delivery office. It prints 09001 in Quetzaltenango and 01001 in the capital. DGCT assigns 01000 to the Guatemala department and 01067 to Canalitos (zona 24). Its Jutiapa table gives 22000 for the department. The postcode is broader than a capital city-zone number. [UPU Guatemala, November 2025](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gtmEn.pdf) · [DGCT, Guatemala department and capital](https://correos.gob.gt/wp-content/uploads/2025/06/Guatemala.pdf) · [DGCT, Jutiapa department](https://correos.gob.gt/wp-content/uploads/2025/06/Jutiapa.pdf)

**SOURCED** for five contiguous decimal positions and significant initial zeroes. A dash may separate the postcode from the locality in the address line. The domestic profiles confirm several department prefixes; the parser does not impose a closed list of postal prefixes or treat the last positions as an arithmetic municipal or zone code. Route, locality and historical allocations remain unchecked.

**Generation.** One inclusive uniform draw from 1051 through 1068, zero-padded to 5 digits. Guatemala department 01051–01068 municipal/locality subset. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

[source-1]: https://documentacion.digifact.com/gt/documentos/100
