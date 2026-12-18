# Tanzania

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Tanzanian national identification number](#tz-nin-provenance)
- [Tanzanian ordinary passport numbers](#tz-passport-provenance)
- [Tanzanian postcode](#tz-postcode-provenance)

<a id="tz-nin-provenance"></a>

## Tanzanian national identification number

`tz.nin` · `Stdnum\TZ\Nin`

Twenty decimal digits, compact or hyphenated in groups of eight, five, five and two.

**Generation.** February 1984 date, then Msasani postcode 14111, five sequence positions and two terminal digits. The library chooses the postcode position.

**PARTIAL.** Tanzania’s National Identification Authority (NIDA) assigns the National Identification Number (NIN) to the person. The National Audit Office describes the point in registration when the “national Identification Number (NIN) is immediately generated from the system”. Physical card production follows approval. The register covers citizens, eligible noncitizen residents and refugees. The audit documents NIN issuance before card delivery in both Mainland Tanzania and Zanzibar. An enrolment reference, card production serial and taxpayer number identify other fields. [National Audit Office, registration and issuance, §§2.2–2.3](https://www.nao.go.tz/uploads/Registration_and_Issuance_of_National_Identification_Cards_by_NIDA.pdf)

- **Width.** **SOURCED.** The national Digital Economy Strategic Framework describes a “20-digit unique identifier assigned to the individual being registered by NIDA”. The Capital Markets and Securities Authority’s blank registration form calls it the “20-digit number on the national ID card” and shows compact decimal input. The parser preserves all twenty ASCII digits and all leading zeros. The 2019 BRELA integration presentation already specifies twenty digits. Other widths and alphabets fall outside the qualified field. [National framework, Jamii Namba](https://ictc.go.tz/storage/44/01J5TJNDHDVTA3AHVQN9CR6BV7.pdf) · [CMSA blank form](https://portal.cmsa.go.tz/auth/register) · [Business Registrations and Licensing Agency presentation, NIDA integration][source-1].

- **Grouping.** **CORROBORATED.** The NIDA card displays the number in groups of 8, 5, 5 and 2. The Tanzania UN staff savings cooperative labels its input “Namba Ya Nida” and supplies exactly this hyphenated mask. Three ASCII hyphens in these positions are accepted. The canonical spelling joins the groups. Different separators and grouping remain a false-negative risk. [Published card specimen, fig. 5](https://researchictafrica.net/wp-content/uploads/2021/11/digital-identity-in-tanzania.pdf) · [UN SACCOS blank form](https://tzunsaccos.org/loan-application/).

- **Components and generation.** **CORROBORATED** for eight date-of-birth positions and a five-digit postcode in BRELA’s integration. **UNSOURCED** for universal calendar rejection, territorial allocation, sequence limits or terminal check arithmetic across NIDA generations. A postcode list does not establish NIDA’s rules for unknown birth details or historic allocations. The parser accepts impossible dates, unused postcodes and arbitrary terminal digits. No birth date, area, gender or check digit is exposed. [BRELA integration][source-1] · [NIDA registration audit](https://www.nao.go.tz/uploads/Registration_and_Issuance_of_National_Identification_Cards_by_NIDA.pdf).

Public fixtures use synthetic fields. A holder-existence check, exhaustive historical specimens and a safe allocation domain for generation are unavailable for this qualification. Input length alone cannot establish allocation, a biometric match or card validity. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.** BRELA’s 2019 NIDA integration identifies “Date of Birth” and “Postcode” in its NIN layout. The UPU identifies 14111 for Msasani. BRELA does not distinguish the two five-place positions in the cited list. The library places the postal field in the first of them and pairs it with a selected February 1984 birth day, five decimal positions 00001–99999 and two opaque positions 00–99. The written reference civil date bounds the day. Dates before 1 February 1984 fail before the global seed draw. The sequence and ending have no qualified NIDA allocation or control rule. A matching spelling can belong to a real person. [BRELA integration, 2019][source-1] · [Tanzanian postal evidence](tz.md#tz-postcode-provenance)

<a id="tz-passport-provenance"></a>

## Tanzanian ordinary passport numbers

`tz.passport` · `Stdnum\TZ\Passport`

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `tz.passport` covers the visual passport number of two historical ordinary green books and a nine-character family of the 2018 ordinary electronic book. Uppercase ASCII letters precede ASCII decimal digits, without separators or case folding. The lexical Faker fixes TZZ and draws six digits.

**Issuer and families.**

The Tanzania Passports and Travel Documents Act, Cap. 42, distinguishes the ordinary, service and diplomatic classes. Section 5 identifies the Commissioner General of Immigration Services as the competent authority. Section 6 permits delegation. Form and file numbers for a passport application, national identification numbers and blank-book controls have separate purposes. [Act, sections 5–10](https://elibrary.osg.go.tz/server/api/core/bitstreams/cadb8ab8-14b1-450e-8912-0c62a8634013/content).

- **Green five-year national passport, 36 pages.** **CORROBORATED.** The Canadian IRB's November 2015 document research, TZA105335.E §6, attributes to Keesing's examination that “the passport number itself is seven digits preceded by a letter”. Edison's examination identifies the green cover. A separate 1995 response records the Tanzanian mission's distinction between green ordinary and blue service or black diplomatic covers in that period. The sources leave exact first and last issue dates open. [IRB, §§1, 6](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=456229&wbdisable=true), [IRB, High Commission evidence](https://www.ecoi.net/en/document/1164792.html).

- **Green ten-year national passport, 48 pages, first issued in 2005.** **CORROBORATED.** The same IRB response identifies a distinct book and records “The passport number consists of six digits preceded by two letters”. The report mentions perforation separately. Danske Bank's p. 11 independently names the “Tanzanian Passport Number” and gives “XX999999 or XXX999999”. The first shape matches the historical examination. Cover colour and issue period are documented attributes, outside the standalone parser. [IRB, §§1, 6](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=456229&wbdisable=true), [Danske Bank, p. 11](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

- **Ordinary electronic passport, PRADO TZA-AO-02001, February 2018.** **SOURCED for model and assigned field; CORROBORATED for positions.** PRADO identifies the ordinary East African Community book and dates it to 1 February 2018. Its type-P visual field “Namba ya Pasipoti/Passport No/No. Passeport” shows TZZ and six digits. The country code TZA and the adjacent MRZ check digit are separate. The second Danske receiving mask matches each position. The bank gives no independent placeholder legend, so the document examination and printed field establish the interpretation of letter and decimal positions. [PRADO ordinary electronic book](https://www.consilium.europa.eu/prado/en/TZA-AO-02001/index.html), [ordinary biodata](https://web.archive.org/web/20190330060421id_/https://www.consilium.europa.eu/prado/images/299767.jpg).

**CORROBORATED for lexical construction.** The 2018 field supplies the fixed TZZ example. The independently published receiving mask supplies its six decimal positions. All three validator forms preserve leading zeros and allow other letters as a lexical envelope. String conversion and JSON return canonical text. Select the masked format for display.

**UNSOURCED for prefix allocation, national checksum, exhaustive historical coverage or future issue.** Unallocated strings, other document classes and unrelated identifiers may match. Other genuine ordinary series may be refused. The number alone establishes neither a specific model nor travel eligibility. No personal-population existence test was available. Parsing and generation make no issuance, authenticity, nonassignment, uniqueness or holder-identity claim.

<a id="tz-postcode-provenance"></a>

## Tanzanian postcode

`tz.postcode` · `Stdnum\TZ\Postcode`

`tz.postcode` covers the Tanzanian postal-routing field. Under section 41 of EPOCA the Tanzania Communications Regulatory Authority administers national postal addressing. Its 2024 National Postcode Allocation Plan, section 2, specifies “Five (5) digits numeric postcode system” nationwide. Tables 2–4 assign the first digit to zones 1–6 on the mainland and 7 in Zanzibar. Table 7 assigns the xx101–xx199 block to wards in Dar es Salaam. The UPU prints 11101 for Kivukoni and 14111 for Msasani. [UPU Tanzanian addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tzaEn.pdf) · [TCRA addressing services](https://tcra.go.tz/services/featured/national-adressing-and-postcode) · [TCRA allocation plan, §§2–5](https://tcra.go.tz/tovuti/2024/mamlaka-website/documents/communication-sector-guidbooks-and-plans/en_1719951113_National_Postcode_Allocation_Plan_June_2024_d6c7f3a587.pdf)

**Scope.** SOURCED for five contiguous ASCII digits and the seven first-digit zones. Tables 2–4 include unallocated reserves within those zones. The parser accepts their lexical form and checks no region, district, ward or service allocation. The same width covers wards, offices, big mailers, landmarks and temporary activity codes. Service categories and regional special rules preclude inferring a ward or delivery office from the number alone.

**Generation.** 11101–11199, the Dar es Salaam ward block under region 11. The generator uses a single inclusive uniform draw and ignores the clock. Generated text can coincide with an assigned postcode. Assignment, address matching and deliverability remain unchecked.

[source-1]: https://www.wipo.int/edocs/mdocs/mdocs/en/wipo_ip_dar_19/wipo_ip_dar_19_t_5.pdf
