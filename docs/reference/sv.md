# El Salvador

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Salvadoran independently assigned Número de Identificación Tributaria](#sv-nit-provenance)
- [Salvadoran ordinary passport number, A series](#sv-passport-provenance)
- [Salvadoran postal code](#sv-codigo-postal-provenance)

<a id="sv-nit-provenance"></a>

## Salvadoran independently assigned Número de Identificación Tributaria

`sv.nit` · `Stdnum\SV\Nit`

**Encoded fields.** `placeCode(): string`, `dateCode(): string` and `sequenceNumber(): string` preserve the 4, 6 and 3 positions of the filing layout. [SSF NPB4-12 Annex 5, errors 003–006](https://ssf.gob.sv/descargas/upload/NPB4-12.pdf?v=1680542399) identifies “Posición 1-4 de NIT”, “Fecha en nit inválida” and “Correlativo no es válido” on the grouped form. Error 006 identifies the “Dígito verificador” in grouped position 17. `checkDigit(): string` reads this unverified digit at compact position 14. These positions are SOURCED for this reporting context alone. They can contain unassigned or impossible values. Neither a person’s birth date nor a company’s registration date can be established. Reporting substitutes and the separate DUI have no such guarantee.

Fourteen decimal digits, compact or in 4–6–3–1 hyphenated groups, for a separately assigned tax number.

**PARTIAL.** The Dirección General de Impuestos Internos (DGII) administers the tax register. Its 2021 guide names the “Número de Identificación Tributaria (NIT)” and distinguishes the assignment of a DUI as NIT from application for a NIT by minors, foreigners, legal persons and other entities. The independently assigned number has Tax, Company and Person facets. None of its accepted spellings proves a holder class. The VAT registration number (NRC) is a separate field. [DGII guide MH.UVI.DGII/006.004/2021, §§I–IV](https://www.mh.gob.sv/wp-content/uploads/2022/01/Gu%C3%ADa-de-Orientaci%C3%B3n-General-para-los-Tr%C3%A1mites-Inscripci%C3%B3n-Modificaci%C3%B3n-y-Reposici%C3%B3n-de-NIT.pdf)

- **Digits and grouping.** **SOURCED.** DGII's import manual instructs “Si es NIT debe digitar los 14 números sin guiones”. Its fiscal-report example for a fictional company shows “NIT 0000-000000-000-0”. Accept 14 ASCII digits or four, six, three and one separated by three hyphens. Canonicalization removes only those hyphens. All zeros are significant. A structurally plausible unassigned number can pass. [DGII electronic filing manual, column B](https://transparencia.mh.gob.sv/downloads/pdf/700-DGII-2021-MN-05033.pdf), [DGII annual financial statements guide, pp. 19–20](https://transparencia.mh.gob.sv/downloads/pdf/700-DGII-MN-2018-10062.pdf).

- **Reform and surviving numbers.** **SOURCED.** Decree 203 took effect on 24 December 2021. For adult Salvadoran individuals the RNPN-issued DUI became their NIT. Qualifying existing minors transition upon reaching adulthood and obtaining a DUI. The guide permitted interchangeable use for converted numbers through 30 June 2022. Digital issue started on 15 January 2026. DGII confirms the continuing validity of previously assigned physical NITs and repeats the adult DUI rule. Retain the historical 14 positions without asserting current usability by a particular person. A nine-digit DUI used for tax purposes is outside this independent DGII-assignment contract. [2021 guide, §§IV–VI](https://www.mh.gob.sv/wp-content/uploads/2022/01/Gu%C3%ADa-de-Orientaci%C3%B3n-General-para-los-Tr%C3%A1mites-Inscripci%C3%B3n-Modificaci%C3%B3n-y-Reposici%C3%B3n-de-NIT.pdf), [DGII January 2026 notice](https://www.mh.gob.sv/wp-content/uploads/2026/01/Emisio%CC%81n-gratuita-en-li%CC%81nea-del-nu%CC%81mero-de-identificacio%CC%81n-tributaria-digital.pdf).

- **Fields and verifier.** **SOURCED** for existence of a terminal verifier. Financial-sector reporting instructions also identify place, date and serial, while providing a separate path for constructed reporting NITs. **UNSOURCED** for issuer-wide municipal/country/serial allocations and date exceptions (`sv-nit-allocation`), or a universal verifier equation (`sv-nit-control`). In response MH-2016-0015 the ministry expressly declined to provide the procedure as confidential. The reviewed later digital-issue guidance does not supply it. No reverse-engineered computation or reporting-only date rule rejects input. A wrong terminal or invalid field combination can pass. [Ministry information decision, pp. 1–4](https://transparencia.mh.gob.sv/downloads/pdf/PMHDC10917.pdf), [SSF NPB4-12, annex 5, codes 001–006](https://ssf.gob.sv/descargas/upload/NPB4-12.pdf?v=1680542399).

The official company example supports the layout. Synthetic cases exercise all group boundaries, leading zeros and unsupported DUI input. No personal taxpayer query or historical issuance census was performed. A reserved generator domain and authoritative formation algorithm remain unqualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Salvadoran fourteen-place DGII non-DUI profile with illustrated place 0614, February 2004 DDMMYY, three sequence digits and an opaque verifier. Draw a February day, 0–999 padded to three places and 0–9 for the ending. The written reference day caps the February day and a reference before February 1 is refused before seeding. The library chooses the date and sequence. It neither reproduces the confidential verification procedure nor supplies the alternative reporting-only NIT or an adult DUI. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="sv-passport-provenance"></a>

## Salvadoran ordinary passport number, A series

`sv.passport` · `Stdnum\SV\Passport`

**PARTIAL / FORMAT_ONLY.** The supported ordinary A series has uppercase A followed by eight ASCII digits, including leading zeros. Its **LEXICAL_ONLY** Faker fixes A and draws eight decimal characters. Input uses the compact printed spelling.

**SOURCED for the issuing authority and separate fields.** The Dirección General de Migración y Extranjería issues ordinary passports and asks for a DUI to replace a lost passport. Historical Decree Law 1020 art. 24(e) identifies the ordinary passport's “Número de Pasaporte” separately from its document type. The PRADO ordinary edition introduced in December 2010 shows `A00004444` under “Pasaporte No/Passport No”. The distinct fictional “Número de Libreta/Booklet Number” reads `D9999999`. The first MRZ field repeats the A series followed by a check digit, and the booklet number occurs later in the MRZ. The barcode, passport application, proof of identity and other document classes supply no additional number spelling. [DGME ordinary passports](https://www.migracion.gob.sv/pasaportes-preguntas/), [1982 law, arts. 20–24](https://www.refworld.org/es/leg/legis/pleg/1982/es/125736), [PRADO SLV-AO-02002](https://www.consilium.europa.eu/prado/en/SLV-AO-02002/index.html), [ordinary 2010 specimen](https://web.archive.org/web/20190101id_/https://www.consilium.europa.eu/prado/images/144207.JPG).

**CORROBORATED for the bounded A family and constructive suffix** (`sv-passport-ordinary-series`). USCIS I-134A field 2.8 specifies “Provide a 9-character passport number, beginning with 1 letter followed by 8 digits” for El Salvador. A Costa Rican registry tribunal independently names a Salvadoran passport with A and eight digits in a 2014 ruling. Their agreement with the personalised field supports a lexical family with eight variable positions. The receiving form gives no allocation of letters to ordinary editions. Its wording alone cannot classify another series. [USCIS field 2.8](https://mobile.reginfo.gov/public/do/DownloadDocument?objectID=137169801), [Tribunal Registral Administrativo, case 2014-0377, p. 1](https://www.tra.go.cr/sites/default/files/2021-11/974-2014-Exp-2014-0377-TRA-PI-I-%28MegaForce%29--Revocar-Art-8-a-y-b.pdf).

**UNSOURCED for exhaustive historical or current allocations and a national checksum.** The earlier ordinary model, probably introduced in 2007, illustrates an eight-zero placeholder in the visual passport field and a different booklet number. A notarised copy of a July 2010 passport of the earlier design has nine numeric positions in the printed field. Neither establishes the width for the earlier population. A newspaper of record can report a different prefix without identifying the ordinary model on which it appeared. No six-digit, seven-digit or arbitrary-letter union, case folding, separators, DUI arithmetic or MRZ verifier is enforced. Genuine numbers from other series may fail, and unassigned A-series strings may pass. No holder-level reality check was performed. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. [PRADO SLV-AO-02001](https://www.consilium.europa.eu/prado/en/SLV-AO-02001/index.html), [2007-model visual field](https://web.archive.org/web/20190101id_/https://www.consilium.europa.eu/prado/images/121446.JPG), [notarial enclosure, PDF p. 10](https://ecuadorpapers.org/ocr/46249%20UNICOMER%20DE%20ECUADOR%20S.A./general/Poder%20otorgado%20por%20la%20Sociedad%20Extranjera%202011-12-30%2034118.pdf), [Diario Oficial, 7 January 2020](https://www.diariooficial.gob.sv/seleccion/30170).

<a id="sv-codigo-postal-provenance"></a>

## Salvadoran postal code

`sv.codigo_postal` · `Stdnum\SV\CodigoPostal`

`sv.codigo_postal` identifies the national postal-routing field. The UPU’s May 2019 “Postcode type and position” specifies “4 digits to the left of the locality name”. Its urban, rural and box examples include 1120, 2201, 2101 and 1116. El Salvador’s Ministry of Health gives its 2025 tender delivery address with the explicit field “Código postal:1101”. [UPU, May 2019](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/slvEn.pdf) · [Ministry of Health, bid delivery instructions](https://www.salud.gob.sv/archivos/pdf/UCP-UGP-PROSINT/comparacion-de-precios-ugp-prosint/PROSINT-MINSAL-CP-O-ES-L1160-P00126/PROSINT-MINSAL-CP-O-ES-L1160-P00126-sig.pdf) · [UPU, Union Postale 2/2005](https://www.upu.int/UPU/media/upu/publications/Union%20Postale/2005/union_postale_2005-2_en-fr.pdf)

**SOURCED** for the following structural domain. Four contiguous ASCII digits. Canonical text preserves every position. The UPU repeats 2201 against two locality names, so this contract makes no locality inference. The department, historical CP address label, five-position form padding and territorial or tax-office codes supply no rejection rule for this field. Union Postale 2/2005 illustrates “CP 1120” in an older address line. The 2019 sheet prints the four digits alone.

**Generation.** Generate 1100–1199, the 11xx structural subset exemplified by the published capital and delivery-area codes. One inclusive seeded draw is independent of the clock. A generated value can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.
