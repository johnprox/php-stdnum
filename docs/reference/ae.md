# United Arab Emirates

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Emirates ID number](#ae-emirates-id-provenance)
- [UAE Tax Registration Number (TRN)](#ae-trn-provenance)
- [United Arab Emirates ordinary passport numbering](#ae-passport-qualification)

<a id="ae-emirates-id-provenance"></a>

## Emirates ID number

`ae.emirates_id` · `Stdnum\AE\EmiratesId`

**Encoded fields.** `yearCode(): ?string` reads four positions on the documented 784 layout. `serialNumber(): ?string` reads the seven random digits at positions 8–14 and `checkDigit(): ?string` reads the unverified final digit. All three return null for any other accepted prefix. The [issuer’s programme briefing, Smart Cards](https://icp.gov.ae/wp-content/uploads/2020/10/Breifing-on-The-UAE-National-ID-Card-Program-1.pdf) describes the “15 digit number” with “Country code (3)”, “Bdate YYYY (4)”, “Rand no. (7)” and “Chk Digit (1)”. The [2020 ICP clarification](https://icp.gov.ae/en/media-center/emirates-id-the-id-number-may-not-be-amended-and-does-not-match-the-year-of-birth-necessarily/) explicitly allows a mismatch with the birth year. Even a plausible code is unsuitable for age checks.

Fifteen ASCII digits, contiguous or grouped 3-4-7-1 with hyphens.

**PARTIAL.** The Federal Authority for Identity, Citizenship, Customs and Port Security (ICP) issues an identity number to citizens and residents registered in the population system. ICP distinguishes the permanent personal number from the card number assigned during manufacture. The FTA separately issues tax registration numbers. A compact input can match both the Emirates ID and the TRN through their fifteen-digit format. [ICP terminology, identity number and identity card number](https://icp.gov.ae/about-icp/ica-terminology/), [FTA TRN provenance](ae.md#ae-trn-provenance)

- **Width and alphabet.** **SOURCED.** ICP's Identification Number section calls this the “identity number which sticks with its holder forever” and gives its width. The UAE government portal repeats “It includes 15 digits.” The contract takes fifteen ASCII digits and preserves their individual positions and zeros. [ICP ID card features](https://icp.gov.ae/en/id-card-benefits/id-card-features/), [UAE government, Emirates ID](https://u.ae/en/information-and-services/visa-and-emirates-id/emirates-id).

- **Presentation.** **SOURCED.** TDRA's federal Design System gives the printed spelling as “784-1945-1234567-0” and permits entry without typing the dashes. Input supports compact digits and the exact 3-4-7-1 hyphen grouping. Compact text is the canonical representation. Other punctuation, misplaced separators and alternative numeral scripts fall outside these input forms. [TDRA, Emirates ID][source-1].

- **Country, year and serial.** **SOURCED for the historical design.** The issuing authority's card programme diagram shows country code 784, four year positions, seven random positions and a terminal control. The TDRA example retains that layout. **UNSOURCED** for a first-three-digit rejection across every issue period from the current permanent-number definition. The general validator accepts other prefixes, including leading zeros. ICP explicitly states that the four positions need not match the holder's year of birth. All four digits and every serial value pass. This can admit an unallocated prefix or serial. [Emirates Identity Authority, technical perspective, Smart Cards](https://icp.gov.ae/wp-content/uploads/2020/10/Breifing-on-The-UAE-National-ID-Card-Program-1.pdf), [ICP, 8 September 2020, year of birth correction](https://icp.gov.ae/en/media-center/emirates-id-the-id-number-may-not-be-amended-and-does-not-match-the-year-of-birth-necessarily/), [TDRA input guidance][source-1].

- **Terminal digit.** **SOURCED** as a check digit in the historical diagram. **UNSOURCED** for its equation and cross-period application after reviewing the ICP briefing, ID card features, terminology and TDRA guidance. Every decimal terminal passes, including transcription errors. [ICP programme briefing](https://icp.gov.ae/wp-content/uploads/2020/10/Breifing-on-The-UAE-National-ID-Card-Program-1.pdf).

**Reality.** The issuer’s allocation and control rules remain open. The published TDRA display is a formatting illustration. Synthetic fixtures exercise opaque year, serial and terminal values. The lack of a personal issuance oracle leaves historical coverage and false rejection unmeasured. No holder record was queried. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. [TDRA masking guidance][source-1]

**Native generation.**

Emirates ID structural profile with country 784, illustrated year field 1945, seven decimal positions and an opaque closing digit. After 7841945 draw 0–9999999 padded to seven places, then 0–9. 1945 is a fixed layout value, independent of birth date or reference clock. The library varies the seven positions and control without verifying allocation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ae-trn-provenance"></a>

## UAE Tax Registration Number (TRN)

`ae.trn` · `Stdnum\AE\Trn`

**PARTIAL.** The Federal Tax Authority (FTA) issues a TRN for a tax registration. The Ministry of Finance defines the field as “A unique number issued by FTA for each Person registered for Tax purposes.” The Registry uses the Tax facet. A taxpayer can have tax-type-specific registrations. A successful parse leaves the tax type, registration status, and identity of the holder unknown. [Ministry of Finance, Electronic Invoicing Guidelines v2.0, 26 October 2026, glossary and §10][source-2]

- **Complete TRN.** **SOURCED.** The FTA identifies the “15-digit TRN issued to all entities registered with FTA.” The complete field takes fifteen ASCII decimal digits in the Ministry's invoice examples. Each position, including any leading zero, survives parsing. Shorter text, letters, grouped digits and appended labels fail. A December 2017 FTA VAT certificate published by the corporate registrant also contains fifteen digits. [FTA, UAE eInvoicing FAQ, TIN and TRN](https://tax.gov.ae/en/content/uae.einvoicing.aspx), [FTA, original corporate VAT certificate](https://www.adnocdistribution.ae/-/media/adnoc-distribution-v3-images-consumer/downloads-general/adnoc-dist-trn-certificate.pdf).

- **TIN and other identifiers.** **SOURCED.** The e-invoicing TIN occupies the first ten positions of an existing Corporate Tax TRN. A tax-group member uses its own TIN as a participant. Special destinations also have separate electronic addressing rules. Emirates ID, trade licence, electronic address and full TRN occupy different fields. Only the complete TRN is exposed by this contract. [Ministry of Finance, Mandatory Fields v1.1, 28 October 2026, §§2–4](https://mof.gov.ae/wp-content/uploads/2026/10/UAE-Electronic-Invoice-Mandatory-Field-Requirements.pdf).

- **Prefix, suffix and control.** **SOURCED for VAT invoice fields.** PINT-AE IBR-132-AE specifies an initial 1 and final 03 for the designated VAT fields. The Ministry explicitly excludes Corporate Tax TRNs from seller VAT field IBT-031. **UNSOURCED** for applying these positions or any checksum to the common FTA field. The validator gives format-only evidence and accepts all digit sequences of the specified width. Mistyped digits, unused series, placeholders and unrelated fifteen-digit identifiers can pass. [PINT-AE v1.0.5, IBR-132-AE](https://docs.peppol.eu/poac/ae/v1.0.5/pint-ae/trn-creditnote/rule/PINT-jurisdiction-aligned-rules/), [Ministry of Finance, e-invoicing guidelines, seller tax identifiers][source-2].

- **History and reality.** **SOURCED** for the 2017 certificate and the current FTA definition. **UNSOURCED** for an exhaustive history of all tax-type-specific allocation domains, alternate displays or earlier exceptions. The published corporate certificate and ministry invoice are offline witnesses. The absence of a personal issued-population check remains an open risk. No taxpayer verification service was queried. [FTA certificate](https://www.adnocdistribution.ae/-/media/adnoc-distribution-v3-images-consumer/downloads-general/adnoc-dist-trn-certificate.pdf), [FTA guidance](https://tax.gov.ae/en/content/uae.einvoicing.aspx).

**Faker.** One seeded index draw selects the sample invoice's seller or buyer TRN, in that order. Both complete values come from §12.1. The sample electronic addresses printed beside them contain only the ten-digit TIN after the scheme prefix. Generation does not assert a reserved range or nonassignment. String conversion and JSON return canonical text. Select the masked format for display. [Ministry of Finance, sample electronic tax invoice][source-2]

<a id="ae-passport-qualification"></a>

## United Arab Emirates ordinary passport numbering

**BLOCKED for validation and generation**, reviewed 24 November 2026. No
`ae.passport` contract. The sources identify successive ordinary travel
documents and an actual passport-number field. They leave its construction
unqualified even within either electronic generation.

**Which document and which number.**

- **Earlier books and the 2011 ordinary ePassport.** ICP traces separate pre-Union documents, the first federal passport in 1972 and the introduction of the “electronic passport for citizens of the United Arab Emirates” in 2011. PRADO identifies ARE-AO-02001 as an ordinary passport and gives 1 January 2011 as first issue. Width and alphabet remain open for each period. [ICP history](https://icp.gov.ae/en/about-icp/new-generation-of-uae-passport/), [PRADO 02001](https://www.consilium.europa.eu/prado/en/ARE-AO-02001/index.html).

- **Issuer illustration in the earlier period.** In its citizen-category application manual, the “Replace ID” screen on p. 17 labels “Passport Type”, “Passport Number” and “Passport Issue Country”. It illustrates an ordinary UAE passport with a 2020 issue date and an eight-character entry containing an interior Latin letter. The adjacent request number belongs to the ID transaction. This is one illustrated entry in a receiving application. Its printed booklet, series inventory and possible positions cannot be determined from that screen. [ICP manual, p. 17](https://icp.gov.ae/ica_files/smart_app/pdf/5.23_user_manual_english_version_of_the_application_citizen_category.pdf).

- **New generation and later amendments.** The issuer distinguishes the June 2021 project launch from issuance on **1 September 2022**, with earlier books remaining in use. PRADO identifies ARE-AO-03001 as ordinary and distinguishes the integrated biodata card from the front-cover fluorescent serial, letterpress numbering and inner-page numbering. Its version number identifies the model. No examined clause specifies how to assign the national number or equates every physical marking to that field. The 8 July 2024 announcement changes validity for citizens aged 21 and over. The government portal updated 13 February 2026 also describes issuance and the distinct Emirates ID. None establishes continuity or a new number series. [ICP announcement, 11 August 2022](https://icp.gov.ae/en/media-center/the-federal-authority-for-identity-citizenship-customs-and-ports-security-issues-the-new-generation-of-the-uae-passport/), [PRADO 03001](https://www.consilium.europa.eu/prado/en/ARE-AO-03001/index.html), [ICP 2024 amendment](https://icp.gov.ae/media-center/identity-and-nationality-officially-begins-issuing-the-emirati-passport-with-a-validity-period-of-10-years/), [UAE government portal](https://u.ae/en/information-and-services/passports-and-traveling/the-emirati-passport).

The model and issuance dates are **SOURCED context**. The citizen-app screen
is **SOURCED as an illustration only**. The PRADO descriptions were accessible
through web text. No specimen image or
personal record was used as a population test.

**Candidate rules and costs.**

- **Exactly nine characters from digits and a restricted letter alphabet, with at least one letter.** Microsoft defines this rule for its content detector. Its documentation, updated 19 August 2024, gives no ordinary issuance period or Emirati authority for the restriction. **UNSOURCED as national-number construction**. Enforcing it would exclude the earlier issuer illustration. [Purview detector](https://learn.microsoft.com/en-us/purview/sit-defn-uae-passport-number).

- **Eight positions, an interior letter, or any compulsory prefix.** **UNSOURCED as a series rule**. One illustrated string provides no position-wise domain, digit ranges or assigned family even for the earlier generation.

- **An arbitrary alphanumeric value or a combined country code and number.** Dubai's general data dictionary allows an alphanumeric passport field for individuals. The UAE Central Bank remittance specification, §7, prefixes the passport with the holder's ISO nationality for reporting. Neither receiving field defines the domestic passport-number domain. An alphanumeric union would accept foreign documents and unrelated strings. [Digital Dubai dictionary](https://www.digitaldubai.ae/docs/default-source/publications/data-standarization.pdf), [Central Bank reporting specification](https://centralbank.ae/media/snsfdz2o/uae-remittances-reporting-system.pdf).

- **Leading-zero restrictions, national check digit or Faker.** **UNSOURCED**. Neither the Emirates ID, residence/immigration file or transaction reference nor the ICAO MRZ check digit supplies a passport-number formation rule. No independent lexical construction for generation qualified.

Reopen on a dated issuer numbering specification, or independent competent
field instructions that establish a bounded ordinary series, its width,
alphabet, positions and generation. Diplomatic, special, service and temporary
documents require separate scope. Withholding the API leaves genuine passports
unsupported. No personal issued-population oracle or issuer allocation table
was available in the materials reviewed.

**Open questions**

**SOURCE_BLOCKED.** ID06 identifies the 2011 ARE-AO-02001 electronic model. Its specimen’s printed passport field shows four A initials followed by five digits. The 2020 issuer app’s eight-position illustration with an interior letter and the 2022 redesign have different evidentiary boundaries. The nine-position Purview detector admits digits and a restricted set of letters. Its alphabet excludes the specimen’s A, and its documentation gives no ordinary issuance rule. [ID06, p. 32](https://www.id06.se/wp-content/uploads/2022/06/Referenslista-av-Pass-och-Nationella-ID-som-kan-skannas-for-ID06-2.0-kort-ver.10.2.pdf#page=32) · [PRADO 02001](https://www.consilium.europa.eu/prado/en/ARE-AO-02001/index.html)

**Open evidence question.** Obtain a series-specific description of variable letters and digits for an identified ordinary edition. Validation and native generation remain blocked.

[source-1]: https://designsystem.gov.ae/docs/patterns/emirates-id-input
[source-2]: https://mof.gov.ae/wp-content/uploads/2026/10/UAE-Electronic-Invoicing-Guidelines_En.pdf
