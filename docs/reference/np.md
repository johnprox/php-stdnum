# Nepal

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Postal areas, delivery points and historical passport numbers](../guide/address-relationships.md)

- [Nepal national identity number](#np-nid-provenance)
- [Nepalese ordinary passport number](#np-passport-qualification)
- [Nepalese postal code](#np-postal-code-provenance)

<a id="np-nid-provenance"></a>

## Nepal national identity number

`np.nid` · `Stdnum\NP\Nid`

Ten decimal digits, compact or in the department’s three-three-three-one hyphenated presentation.

**PARTIAL.** The Department of National ID and Civil Registration issues the personal national identity number (NIN). Its FAQ defines it as “१० अंकको नदोहोरिने युनिक नम्बर” (a unique, non-repeating ten-digit number). Rule 7 of the National Identity Card and Civil Registration Regulation, 2077, provides for automatic assignment by the national identity management system. The citizenship certificate number and card-status request number are separate fields. [Department FAQ](https://donidcr.gov.np/pages/abboyed-asked-questions--rational-identity-10/) · [Regulation, rule 7](https://aaobinayak.moha.gov.np/upload/023bc9d9084599074e8303372063a9fc/files/राष्ट्रिय_परिचय_पत्र_तथा_पञ्जीकरण_नियमावली_२०७७%286%29.pdf)

- **Width and history.** **SOURCED.** Both the 2075 identity management procedure, definition 2(ङ), and rule 7 of the 2077 regulation specify ten digits. Rule 11(4) preserves the number assigned at birth when issuing a minor's card. The parser retains every position, including initial zeroes. [Earlier procedure](https://chandragirimun.gov.np/sites/chandragirimun.gov.np/files/documents/रास्ट्रिय%20परिचय%20पत्र%20कार्यविधि%20२०७५.pdf) · [Regulation](https://aaobinayak.moha.gov.np/upload/023bc9d9084599074e8303372063a9fc/files/राष्ट्रिय_परिचय_पत्र_तथा_पञ्जीकरण_नियमावली_२०७७%286%29.pdf).

- **Presentation.** **SOURCED** for the ASCII digital-entry profile. Consular instructions specify “NIN- enter only digits”. The department's labelled NIN field displays `xxx-xxx-xxx-x`, independently illustrated in the national health identifier profile. Compact text omits those three hyphens. Other rendering conventions require independent qualification. The health guide's narrative example contains eleven digits and contradicts both the issuing regulation and the guide's own field profile. [Consulate instructions](https://dls.nepalconsulate.gov.np/pages/passport-1/) · [Blank issuer form](https://citizenportal.donidcr.gov.np/en/check-nid-card-status) · [Health identifier profile](https://fhir.digitalhealth.gov.np/core/en/StructureDefinition-np-core-national-id.html) · [Narrative example](https://fhir.digitalhealth.gov.np/core/en/identifiers.html).

- **Allocation and control.** **CORROBORATED** for a check digit from interviews with national civil registration representatives. **UNSOURCED** for a universal equation, prefix restriction, reserved range or test-number pool. The reviewed regulation, department FAQ and field instructions do not specify one. A mistyped or unissued number can pass. Applying an assumed equation could reject issued numbers. [Civil registration interviews, table 2](https://getinthepicture.org/sites/default/files/resources/CIVIL%20REGISTRATION%20IN%20SOUTH%20ASIA_Regulations%2C%20relationships%20and%20the%20role%20of%20ICT_0.pdf).

Synthetic fixtures isolate width, grouping and each digit position. The reviewed sources supply no personal issuance corpus or safe generation domain. No holder lookup ran. False-negative risk remains across unobserved generations and spellings. Typed framework fields support editing and persistence. Local parsing leaves assignment, authenticity and holder identity unresolved.

**Native generation.**

Ten-place Nepali national identification number grouped as three, three, three and one for entry. Draw three 0–999 groups padded to three places and then one digit 0–9. These are presentation groups. The whole synthetic sequence, including its final digit, is chosen by the library. The check position and equation are unqualified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="np-passport-qualification"></a>

## Nepalese ordinary passport number

**BLOCKED, 25 November 2026.** The eight-digit machine-readable specimen and a later alphanumeric receiving example identify two distinct spellings. The available instructions do not establish the positions and alphabet of an ordinary issuing series.

- **Handwritten and 2010 machine-readable passports.** **SOURCED for document identity.** In Canadian IRB NPL103945.E, Nepal's deputy chief of mission identifies the Central Passport Office of the Ministry of Foreign Affairs as the issuing office for MRPs. The response distinguishes the earlier handwritten passports. PRADO dates the 2010 model to 26 December. Its type-P specimen has eight zeros under “Passport No.” and a different value under “Citizenship No.” The lower MRZ includes a filler and control after the eight zeros. **CORROBORATED for the illustrated eight-place decimal spelling.** A single all-zero illustration cannot fix the alphabet, first digit or width of all assigned MRPs. [IRB, sections 1–2](https://www.ecoi.net/en/document/1330369.html), [PRADO NPL-AO-01001](https://www.consilium.europa.eu/prado/en/NPL-AO-01001/index.html), [biodata specimen](https://web.archive.org/web/20190330054240id_/https://www.consilium.europa.eu/prado/images/219754.JPG).

- **Application and blank stock.** **SOURCED for different fields.** The Ministry's 2014 application, field 10, asks for “Old Passport or Travel Document No.” The form covers ordinary, diplomatic and official books and travel documents. Its entry capacity does not define an ordinary passport's grammar. The Department's 2020 electronic-passport procurement, §§3.6.1–3.6.4, requires “The format of the Booklet number shall be 8 (eight) numeric digits.” It describes sequencing manufactured blanks and perforating the inner pages except the data page. That requirement does not identify the assigned visual passport number. [Official MRP application](https://daoarghakhanchi.moha.gov.np/assets/22/Passport_Application_Form.pdf/file), [Department of Passports, eMRTD procurement](https://bolpatra.gov.np/egp/download?alfId=cm%3ABidding_Documentsnull%2Fcm%3AY2020%2Fcm%3AM8%40%40%40%40%40768c4471-f309-493e-9c41-860c94c65b25&docId=64602368).

- **Electronic passports and receiving systems.** **SOURCED for the edition and the receiving field.** PRADO records the ordinary e-passport in November 2021 with 34- and 66-page options. The Department's renewal instructions ask for the previous passport, including an MRP or electronic book. Its fourteen-digit rule covers the citizenship certificate or minor's identity card. Dallas consular instructions separately request the previous biodata page and national identity number. Nepal's public-health FHIR profile v1.0.0 (October 2026) names a “passport number issued by the Department of Passports” and gives the example `PA1234567`. Its Identifier.value has no passport-specific pattern or issuing period. Neither the letters PA nor a seven-decimal suffix qualify as universal restrictions. [PRADO NPL-AO-02001](https://www.consilium.europa.eu/prado/en/NPL-AO-02001/index.html), [Department, renewal guidance](https://nepalpassport.gov.np/en/process/process-40), [Consulate General, Dallas](https://dls.nepalconsulate.gov.np/pages/passport-1/), [Nepal Core FHIR profile](https://fhir.digitalhealth.gov.np/core/en/StructureDefinition-np-core-passport-id.json).

**UNSOURCED for a rejecting grammar, mandatory prefix, separators, allocation, national control and constructive Faker domain.** A decimal-only rule could exclude alphanumeric passports. Expanding a single PA example to every two-letter prefix could admit unrelated references. Reopen when an issuing or receiving specification binds a complete positional format to an ordinary generation. No personal-population existence test was available. The decision leaves both validation and generation unavailable.

**Open questions**

**SOURCE_BLOCKED.** Rule 27 and Schedule 6 of the passport regulations describe document standards and existing stock. The eight-digit 2010 visual specimen, 2020 blank-book procurement and later health FHIR example PA/seven identify different contexts. The 2026 service transition does not supply the missing field link. [Passport regulations](https://giwmscdnone.gov.np/media/app/public/275/posts/1721028745_40.pdf) · [Department of Passports](https://nepalpassport.gov.np/en/process/process-40)

Both JavaScript pins accept the cleaned field matching `[0-9]{8}`. The unchanged specs exercise 08- and 11-prefixed positives and a PA rejection. Its cited government-hosted list returned HTTP 502 on retrieval. The newspaper and Wikipedia do not define variable positions for a named ordinary edition. No test identifies a class or issuing generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/np/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/np/passport.spec.ts) · [Normalization, checksum and Python coverage](../development/research.md#comparing-implementations)

**Open evidence question.** Obtain a 2010/2021/2026 issued-number construction or document that the procurement rule also governs printed assigned numbers. Validation and native generation remain blocked.

<a id="np-postal-code-provenance"></a>

## Nepalese postal code

`np.postal_code` · `Stdnum\NP\PostalCode`

**Accepted with explicit periods.** `np.postal_code` covers the old five-digit development-region/post-office codes and the federal local-level and ward codes. The Department’s historical manual says “The Postal Code Number used by the Postal Administration of Nepal Comprises of five digits” and assigns development-region initial digits 1–5. It prints Darchula 10100. The UPU’s June 2012 sheet prints Kathmandu 44601. These examples retain their historical meaning. [Nepal Post, earlier coding manual](https://giwmscdnone.gov.np/media/app/public/348/posts/1719338915_57.pdf) · [UPU historical sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/nplEn.pdf)

The federal national table names “Code (Local Level)” and “Code (Local Level, Including Ward Office)” for 753 local levels. Taplejung has 10106 and wards 1010601–1010611. The Terhathum District Post Office explains the seven positions as province, two district digits, two local-level digits and two ward digits. The final pair numbers wards from 01. The table covers provinces 1–7. The Dadeldhura office publishes ७०५०१ and ७०५०१०१, preserving ward padding. The five- and seven-digit widths, leading geographic digit 1–7 across the two periods, and positive ward suffix on seven digits are **SOURCED**. Complete ASCII or Devanagari strings normalize to ASCII. [Ministry and Department, federal national table](https://giwmscdnone.gov.np/media/pages/files/UPU%20Postal%20Code%20English_rotated_s8zdbyq.pdf) · [Terhathum coding diagram](https://giwmscdnone.gov.np/media/pdf_upload/%E0%A4%AA%E0%A5%8B%E0%A4%B7%E0%A5%8D%E0%A4%9F%E0%A4%B2%20%E0%A4%95%E0%A5%8B%E0%A4%A1%20%E0%A4%A8%E0%A4%BF%E0%A4%95%E0%A4%BE%E0%A4%B2%E0%A5%8D%E0%A4%A8%E0%A5%87%20%E0%A4%A4%E0%A4%B0%E0%A4%BF%E0%A4%95%E0%A4%BE_fmxyzpr.pdf) · [Dadeldhura District Post Office](https://dadeldhura.nepalpost.gov.np/pages/postal-codes/)

For a five-digit value starting with 1–5, `toLocalLevel()` returns `null` because the editions overlap. For leading 6 or 7 it keeps all five digits. The ward check allows 01–99 without comparing against current ward counts. District and local-level allocations, mappings from former offices and deliverability remain outside the contract. **Generation** uses one inclusive uniform draw from 1010601–1010611 in the federal Taplejung ward series.
