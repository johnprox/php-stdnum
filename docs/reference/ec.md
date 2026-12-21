# Ecuador

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Ecuadorian cédula and Número Único de Identificación](#ec-ci-provenance)
- [Ecuadorian código postal](#ec-codigo-postal-provenance)
- [Ecuadorian ordinary passport number](#ec-passport-provenance)
- [Ecuadorian Registro Único de Contribuyentes](#ec-ruc-provenance)

<a id="ec-ci-provenance"></a>

## Ecuadorian cédula and Número Único de Identificación

`ec.ci` · `Stdnum\EC\Ci`

**Encoded fields.** `issuancePrefix(): ?string` and `checkDigit(): ?string` return the first two and last digits on the ten-digit NUI. The [issuer’s notice](https://www.registrocivil.gob.ec/informativo/) describes “código inicial No. 30” for consular assignments and also discusses provisional 50. Neither the series nor the last digit proves location, arithmetic validity or definitive assignment. Both methods return `null` for the historical nine-digit spelling.

Ten-digit NUI in compact or 9–1 presentation, and the separate nine-digit historical cédula spelling. Preserve width and zeros.

**PARTIAL.** Ecuador's Dirección General de Registro Civil, Identificación y Cedulación identifies the personal field with “El NUI es su número de cédula. Ingrese los 10 dígitos”. This number belongs to the person. The separately requested reverse-side fingerprint code, numbers identifying a physical document, passport and the SRI's 13-digit RUC have different meanings. The domestic and consular routes and foreign residents fall within the ten-digit format. [Registro Civil identification guidance](https://apps.registrocivil.gob.ec/portalCiudadano/index.jsf), [issuer's foreign-resident FAQ](https://www.registrocivil.gob.ec/accordion-item/preguntas-frecuentes-cedulacion/), [RUC scope](ec.md#ec-ruc-provenance)

- **Current digits and display.** **SOURCED.** The issuer requests ten digits. The Ecuadorian statistics institute INEC separately illustrates the numbered cédula field with a hyphen before its last digit. Accept compact decimal or 9–1. Every zero survives. A fingerprint code or unrelated number with the same lexical form can pass. [Registro Civil](https://apps.registrocivil.gob.ec/portalCiudadano/index.jsf), [INEC manual, printed pp. 12–13](https://anda.inec.gob.ec/anda5/index.php/catalog/546/download/8167).

- **Historical width.** **SOURCED** for compact nine-digit historical cédulas. In Constitutional Court judgment 388-16-EP/21, ¶66, Registro Civil describes its former ESIDD search for a “cédula de 9 dígitos (no vigente)”. SENESCYT's 2023 reproduction of Registro Civil citizenship statuses separately discusses activation of nine-digit cédulas. Preserve the supplied nine positions. No conversion to a current ten-digit NUI, implicit leading zero, retroactive check digit or current legal effect is established. This historical acceptance can also admit a truncated current number. [Constitutional Court judgment](https://esacc.corteconstitucional.gob.ec/storage/api/v1/10_DWL_FL/e2NhcnBldGE6J3RyYW1pdGUnLCB1dWlkOidiZjQ5OTk2Ni1jNDJmLTQ3ZTYtYWY1MC03MDhjYTAwNjBkNDcucGRmJ30%3D), [SENESCYT 2023-0010-AC](https://admision.educacion.gob.ec/media/2023/07/SENESCYT-SENESCYT-2023-0010-AC.pdf).

- **Geographic series.** **SOURCED** for observed allocation, **UNSOURCED** for a universal whitelist (`ec-ci-series`). Resolution 140 of 2012 establishes consular prefix 30 alongside 01–24. The issuer also records provisional 50 before 2010 and the need to obtain a definitive number. Foreign residents receive a number according to the place of cedulación, e.g. 17 in Quito. The court directed recognition of consular numbers. The envelope accepts numbers outside these series and infers no nationality, residence or registration status. [Issuer notice](https://www.registrocivil.gob.ec/informativo/), [foreign-resident FAQ](https://www.registrocivil.gob.ec/accordion-item/preguntas-frecuentes-cedulacion/), [court decision](https://www.corteconstitucional.gob.ec/sentencia-388-16-ep-21/).

- **Terminal digit and third position.** **SOURCED** for INEC's statistical digit-entry control, **UNSOURCED** for rejection of every issued cédula by the formula or a third-digit cutoff (`ec-ci-control`). INEC explains the alternating 2/1 decimal-product sum and completing digit. Its ENV 2022 manual instructs the operator to retain a ten-digit entry after checking transcription even when the verifier fails. This identifies an operational exception to rejection. It cannot verify issuance of an individual anomalous number. Local validation can accept wrong verifiers. The SRI's separate RUC classes cannot supply an all-period cédula rule. [INEC control manual](https://anda.inec.gob.ec/anda5/index.php/catalog/546/download/8167), [INEC ENV 2022 manual](https://anda.inec.gob.ec/anda5/index.php/catalog/983/download/20841).

Synthetic fixtures cover both lengths, 30, 50 and verifier disagreements. No holder lookup or exhaustive historic population test was performed. Unqualified earlier spellings can be missed. No reserved constructive personal-number series was established. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

**Native generation.**

Modern ten-place Ecuadorian NUI in the consular 30 family with seven variable positions and one opaque terminal digit. After 30 draw 0–9999999 padded to seven places, then 0–9. INEC describes an entry-control calculation and a reporting exception. The library samples all eight remaining positions without applying the statistical control to every civil issue. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ec-codigo-postal-provenance"></a>

## Ecuadorian código postal

`ec.codigo_postal` · `Stdnum\EC\CodigoPostal`

`ec.codigo_postal` represents the Ecuadorian código postal.

Agencia Nacional Postal Resolution 21-DE-ANP-2015, arts. 2–3, defines the field as “un esquema de seis (6) dígitos numéricos”. Province 01–24, two district digits and zone 01–99 are **SOURCED**. Article 7 and its table add the 90/00 special route for non-delimited areas, printing 900001–900004. The UPU prints 090306 and 080601. The ministry’s finder gives 010101 for Cuenca and explicitly offers non-delimited destinations. Values remain six contiguous ASCII digits. The dash before a locality is address punctuation. [Registro Oficial Suplemento 522, original enactment and article 7 table](https://esacc.corteconstitucional.gob.ec/storage/api/v1/10_DWL_FL/eyJjYXJwZXRhIjoicm8iLCJ1dWlkIjoiMzllZTdhN2UtMWU2ZS00ZmNiLWIwNWYtNjA5Nzk2OWQ4ZTk2LnBkZiJ9) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ecuEn.pdf) · [Ecuador Ministry national postcode finder and institutional examples](https://www.codigopostal.gob.ec/)

**District discrepancy.** Article 3 describes districts as 01–14, yet the issuing instrument’s own Guayas tables print 091501 and 092411. The province’s count of districts does not cap every district identifier at 14. Accept nonzero district digits in ordinary provinces, district 00 under prefix 90, and a nonzero zone in both branches. Publication of the four special allocations does not make them the entire structural suffix domain. Region-table corroboration reflects the checked province list with its special prefix. The Faker draws 010101–010199, preserving the Azuay prefix and nonzero zone. No limit by locality or district directory is enforced. [Ecuador Ministry postal code field structure](https://www.codigopostal.gob.ec/html/que_es_codigopostal.html)

<a id="ec-passport-provenance"></a>

## Ecuadorian ordinary passport number

`ec.passport` · `Stdnum\EC\Passport`

**PARTIAL / FORMAT_ONLY.** `ec.passport` covers ten ASCII digits on the 2003 ordinary machine-readable model and the eight-character A and B families documented for later ordinary issues. The latter consist of the uppercase series letter and seven ASCII digits. Canonical spelling preserves all positions. The lexical Faker uses the B interval authorised in July 2025.

**SOURCED for authority and generations.** The Registro Civil calls its service “emisión del pasaporte ordinario como documento de identidad y viaje para ciudadanos ecuatorianos”. The Foreign Ministry introduced machine-readable ordinary books in October 2003. The electronic rollout began in Quito on 14 September 2020, followed by other domestic and overseas offices. Existing books could remain in use. Issue date is outside the parser. [Registro Civil service](https://www.registrocivil.gob.ec/emision-de-pasaportes-ordinarios/), [PRADO ECU-AO-01001](https://www.consilium.europa.eu/prado/en/ECU-AO-01001/index.html), [Registro Civil rollout](https://www.registrocivil.gob.ec/registro-civil-emitio-el-primer-pasaporte-electronico-en-guayaquil/), [Foreign Ministry proceedings, pp. 3–4](https://www.cancilleria.gob.ec/wp-content/uploads/2021/08/XIX-MNMH-Relator%C3%ADa.pdf).

- **Ten digits on the 2003 model (`ec-passport-historical-decimal`).** **CORROBORATED.** PRADO's October 2003 biodata page and the former passport-office director's illustration of a March 2004 book show different ten-digit strings under “Pasaporte/Passport”. The first begins with zero. Both also show a different A-prefixed string adjacent to ECU and repeated in the MRZ. Reading the printed label resolves the ambiguity. The director describes the shared national identification number. Neither the civil identifier's geographic allocations nor its verifier were established as independent passport checks. [PRADO visual specimen](https://web.archive.org/web/20190330050432id_/https://www.consilium.europa.eu/prado/images/104473.JPG), [ICAO MRTD Report, vol. 1 no. 2, printed pp. 8–9](https://www.icao.int/sites/default/files/sp-files/publications/journalsreports/2006/ICAO%20MRTD%20Report%20Vol.%201%20No.%202%2C%202006.pdf).

- **Eight positions in the later A and B families (`ec-passport-electronic-series`).** **CORROBORATED** for the bounded lexical envelope. Ecuador's jurisdiction sheet labels the visual A-plus-seven field “Passport number”, separately from “Personal number” and the authority reference. In its 2020 implementation meeting the Foreign Ministry explicitly connected the two identifiers for biometric books: “El número del pasaporte biométrico, corresponderá al número del libretin”. A 2022 authorisation specifies seven-digit ordinary electronic stock numbers without naming their series. The 2025 authorisation expressly names series B. The printed dots in fiscal quantities group thousands. The illustrated passport field has no punctuation. [Ecuador jurisdiction sheet, pp. 4–5][source-1], [Ministry proceedings, p. 4](https://www.cancilleria.gob.ec/wp-content/uploads/2021/08/XIX-MNMH-Relator%C3%ADa.pdf), [Registro Oficial, 6 September 2022, p. 6](https://esacc.corteconstitucional.gob.ec/storage/api/v1/10_DWL_FL/eyJjYXJwZXRhIjoicm8iLCJ1dWlkIjoiZDNhNWZkYTYtMDZhZS00YzM5LTkxOTgtOWQ0NDcwMzM4NTgwLnBkZiJ9), [Registro Oficial 93, 31 July 2025, p. 60](https://esacc.corteconstitucional.gob.ec/storage/api/v1/10_DWL_FL/eyJjYXJwZXRhIjoicm8iLCJ1dWlkIjoiOWY2NjEwNTYtMTYwMy00MzM3LThlZTgtNWY1NWE3YjE0Y2EwLnBkZiJ9).

- **B-series Faker interval.** **SOURCED** for ordinary electronic production stock. Article 1, p. 60 of Registro Oficial 93 authorises one million “libretines para pasaportes ordinarios electrónicos”. The DIGERCIC table assigns B, 1,463,002 through 2,463,001 inclusive. The Faker prepends B to one integer draw in that interval. The 2020 field equivalence makes this a constructive spelling. A particular booklet may have been spoiled, lost, personalised or never assigned. Other batches can have other bounds.

- **Controls, other series and older books.** **UNSOURCED** for a national checksum, complete series allocation, definitive cutover, pre-2003 books, emergency or nonordinary classes. Andean Decision 525, annex §§2.3 and 3.6, leaves the number to the issuing country. Its nine MRZ positions, filler and verifier apply to machine reading. They cannot justify accepting arbitrary nine-character strings. [Andean Community migration rules](https://www.comunidadandina.org/StaticFiles/201832185827normasmigracion.pdf).

A ten-digit personal identifier or an unissued serial can pass. Other genuine ordinary series can fail. No holder or issuance lookup calibrated those risks. Tests use synthetic values. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

<a id="ec-ruc-provenance"></a>

## Ecuadorian Registro Único de Contribuyentes

`ec.ruc` · `Stdnum\EC\Ruc`

**Encoded fields.** `registrationPrefix(): string` reads the initial two digits across the cédula-based and SRI-assigned branches. Under article 3 these digits record the province where the cédula was obtained or the nonresident foreigner or company registered. Preserve exceptional series such as 30 without assigning a province. The prefix cannot establish residence or current location. The third position alone cannot select a holder or an applicable serial and control layout.

**PARTIAL.** The Servicio de Rentas Internas (SRI) administers the Registro Único de Contribuyentes. Article 3 of Executive Decree 2167 specifies its register number. It says “El número de registro estará compuesto por trece dígitos” and fixes the last three at “cero cero uno (001) para todos los contribuyentes”. The jurisdiction sheet illustrates the individual, private-organisation and public-entity layouts. The maximal purposes are Tax, Person and Company. [SRI regulation, arts. 1–4, consolidated February 2024](https://www.sri.gob.ec/o/sri-portlet-biblioteca-alfresco-internet/descargar/cc9751bf-9123-4219-bf2c-79daba57116a/Reglamento_Ley_RUC_ultmodificacion_09022024.pdf), [Ecuador jurisdiction sheet, § II][source-1]

- **Width and taxpayer suffix.** **SOURCED.** Accept exactly thirteen contiguous ASCII decimal digits, preserving leading zeros. Positions 11–13 are 001. The SRI's 01-A instructions require one RUC per taxpayer regardless of the number of premises. INEC's directory methodology assigns suffixes 002, 003 and onward to linked local establishments. Suffix 001 identifies the legal unit and its principal establishment. A substituted branch suffix fails the taxpayer-number contract. Coverage before the regulation published on 29 December 2006 remains unqualified. [SRI form 01-A instructions](https://www.sri.gob.ec/o/sri-portlet-biblioteca-alfresco-internet/descargar/2007f5db-cd38-48fc-9179-c6f05d9c2a99/INSTRUCTIVO%20FORMULARIO%2001-A.pdf), [INEC directory methodology, pp. 4–5](https://anda.inec.gob.ec/anda/index.php/catalog/496/download/7124).

- **Individual and assigned identities.** **SOURCED.** For nationals and foreign residents with a cédula the first ten positions reproduce their civil number. The SRI assigns a registration number to foreign individuals without a cédula and to societies. The jurisdiction sheet explains the typical third-position 9 and 6 for private and public classes and gives example control positions. The regulation describes a province of registration. These descriptions supply neither an exhaustive historical prefix list nor a safe selector for applying a civil-number verifier. [Regulation, art. 3](https://www.sri.gob.ec/o/sri-portlet-biblioteca-alfresco-internet/descargar/cc9751bf-9123-4219-bf2c-79daba57116a/Reglamento_Ley_RUC_ultmodificacion_09022024.pdf), [jurisdiction sheet][source-1].

- **Control arithmetic.** **SOURCED** for the SRI warning and **UNSOURCED** for universal arithmetic. The agency warns that private and public societies and foreign persons without cédula “no tienen una validación con un algoritmo específico”. The government's 2021 service defect records SRI-issued numbers rejected by an earlier check and an SRI explanation of a seven-digit sequential allocation. Preserve both older controlled and newer extended sequences. Fixed check-digit, tenth-position or province-table requirements would reject some numbers or require evidence beyond this contract. An unallocated body or a mistyped cédula-derived number may pass. [SRI electronic invoicing guidance](https://www.sri.gob.ec/en/web/intersri/facturacion-electronica), [2021 government defect and SRI correspondence](https://minka.gob.ec/mintel/ge/rutr/gobec_forms/-/issues/32).

The published illustrations and documented service defect provide reality evidence. The public fixtures use synthetic values. No live taxpayer lookup was used and no issuer-reserved fictional allocation was established. The source originals retain their publication rights.

**Native test-data construction.** Private society profile with province 17, class 9, a seven-digit extended sequence from 1000000–9999999 and principal-establishment suffix 001. The seventh serial position belongs to the extended allocation described in the 2021 service defect. No civil-number algorithm is applied.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/ecuador-tin.pdf
