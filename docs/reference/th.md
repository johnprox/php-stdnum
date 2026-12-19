# Thailand

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Thai civil-registration personal identification number](#th-pin-provenance)
- [Thai memorandum of association registration number, 13-digit editions](#th-moa-provenance)
- [Thai ordinary passport numbers on the 2012 model](#th-passport-provenance)
- [Thai postcode](#th-postcode-provenance)

<a id="th-pin-provenance"></a>

## Thai civil-registration personal identification number

**Register fields.** The [Bureau of Registration Administration, slide 4][source-1] labels the “เลขประจำตัวประชาชน 13 หลัก” fields “ประเภทบุคคล” and “รหัสสำนักทะเบียน”. Read the first digit via `categoryCode(): string` and the following four via `registryOfficeCode(): string`. The same diagram gives `groupCode(): string` at 6–7, `sequenceNumber(): string` at 8–12 and `checkDigit(): string` at 13. These are supplied fields, including zeros. In particular, the first digit alone cannot distinguish the special 00 series. The fields establish neither citizenship nor residence. Generation stays in the existing 1–1001 profile.

`th.pin` · `Stdnum\TH\Pin`

Thirteen decimal digits, compact or consistently separated into 1-4-5-2-1.

**PARTIAL.** `th.pin` identifies a person in the Department of Provincial Administration (DOPA) civil register. The Bureau of Registration Administration calls the field “เลขประจำตัวประชาชน 13 หลัก” (13-digit personal identification number). Under the Civil Registration Act a natural person who uses this PIN can also use it as their TIN, hence the Person and Tax facets. Other Thai tax numbers come from the Revenue Department or the Department of Business Development. The PIN is separate from the card's laser code and the passport document number. [Bureau of Registration Administration, slides 4–7][source-1], [Thailand jurisdiction TIN sheet, §§II–III][source-2].

- **Width and spelling.** **SOURCED.** Slide 4 diagrams one category digit, four registry-office digits, five and two further digits and one check digit as `X-XXXX-XXXXX-XX-X`. The Ministry of Culture explicitly calls its spaced illustration hypothetical. Accept exactly 13 ASCII digits, or those five groups separated uniformly with ASCII hyphens or single spaces. Preserve all digits and zeros. Other punctuation and local numeral glyphs are outside the supported interchange spellings. [Bureau diagram, slide 4][source-1], [Ministry of Culture explanation and specimen](https://dep.kpo.go.th/law/promote/know/no_card13.htm).

- **Issuance categories and history.** **SOURCED** for examples, **UNSOURCED** for an exhaustive all-era table (`th-pin-allocation`). Slides 5–7 describe categories 1–8, 0 and the special 00 record group. Registration includes noncitizens. The Ministry of Culture describes the 1984 mass numbering and later enrollment. No nationality, date, office-code allocation or first-digit rejection follows. A syntactically matching number from another register, an unused series or a sentinel can pass. Restricting the first digit to 1–8 would exclude documented zero-prefixed records. [Bureau, slides 3–7][source-1].

- **Closing digit.** **SOURCED** for its purpose. **UNSOURCED** for universal rejecting arithmetic (`th-pin-control`). The Health Ministry describes a mod-11 assessment for a Thai-national health data subset. A Thammasat exercise weights the twelve digits from 13 down to 2 and uses the units digit of 11 minus the remainder modulo 11. Its example passes. The Culture Ministry's fictional body ending in 29 gives 4 by that method, while its illustration prints 9. This discrepancy concerns an example and does not establish an issued exception. DOPA separately records handwritten incorrect check digits on some 1984–86 birth forms. No DOPA formula specifying applicability across categories and periods was established. The parser accepts all decimal closing digits. Wrong controls can pass. [Health Ministry quality table, CID row](https://healthkpi.moph.go.th/kpi/kpi_template/2565/068.pdf), [Thammasat exercise, p. 1](https://nawin.ece.engr.tu.ac.th/cn102/problem/a12/thai_id.pdf), [Central Registration Office correction instructions](https://fa1.naxapi.com/wichainburee.go.th/dnm_file/project/54205502_side1.pdf).

The 12 preprinted digits on the affected birth forms required the registrar to add a thirteenth digit. A 12-digit input is incomplete. Slide 4 depicts a dummy card with an all-zero identification field. This is a specimen of spelling, without an allocation claim. The archive or a surviving record might use other historical presentations. No personal register was queried. The missing issued-population reality check leaves the all-period presentation boundary open. The examples and synthetic negatives qualify the stated lexical tests only. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Thai citizen category 1 and registry-office spelling 1001, five and two variable positions and an opaque closing check. After 11001 draw 0–99999 padded to five, then 0–99 padded to two, then 0–9. The library uses the two illustrative fixed fields and selects the seven serial positions and terminal digit. The reported MOD11 approaches lack a universal civil-register guarantee. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="th-moa-provenance"></a>

## Thai memorandum of association registration number, 13-digit editions

`th.moa` · `Stdnum\TH\Moa`

**Encoded fields.** `provinceCode(): string` reads the two digits after the leading zero in both DBD notices. This does not establish a current address. `variant(): ?Stdnum\TH\MoaVariant` distinguishes the `Historical` and `Modern` layouts when the **canonical** digits fit exactly one of them. The labels describe the numbering rules. They do not date the registration. `registrationOfficeCode(): ?string` is available only in the historical layout. `registrationYearDigits(): ?string` preserves the final two or three Buddhist year digits and `sequenceNumber(): ?string` the four or five sequence digits respectively.

The [2003 notice, §2](https://lawplayer.com/th/act/pythainlp_9767df3043359b3b) and [2005 notice, §2][source-3] both assign memorandum classes 4 and 6. The two notices differ in how they encode the year and class.

- **Historical.** The predecessor applied to memoranda in B.E. 2547–2548 (2004–2005). The class must be at position six, the year pair must be `47` or `48` and the four-digit ordinal must be positive. The 2546 illustration concerns a different class.
- **Modern.** The replacement took effect in B.E. 2549 (2006). The class must be at position four and the five-digit ordinal must be positive. Only the last three year digits are present. The library assumes no millennium and imposes no lower bound of `549` on those digits.

Both layouts can fit. Among modern year codes `549`–`569`, overlap requires `564` and an ordinal starting in 7 or 8 whose last four digits are not all zero. In an overlap, `variant()`, office, year and sequence all return `null`. The library assumes no complete office list. `classCode(): ?string` returns the single applicable code or a code shared by both readings. It returns `null` if they disagree.

If neither layout fits, the parser can still accept a structurally valid number. Only the province and closing digit remain readable among these fields. `checkDigit(): string` preserves the closing position, including provisional zero. Grouping can constrain input validation but canonical storage discards spaces. The same compact value always gives the same readings after restoration.

Validation requires thirteen digits starting with zero and a memorandum class of 4 or 6 at the position selected by the grouping, or at either position for compact input.

**PARTIAL.** The Department of Business Development (DBD) registers a private- or public-company memorandum under its own registration number, “เลขทะเบียนหนังสือบริคณห์สนธิ”. The DBD numbering notice separates memoranda from incorporated companies, partnerships, chambers of commerce, trade associations and certain foreign juristic persons. The private company form บอจ.2 has a dedicated memorandum registration field. A stamp's document issue/reference number is a different field. Company is the formation facet. A registered memorandum may precede incorporation, and a company name or filing status cannot be inferred from its number. [DBD notice, 16 May 2005, §§1–5][source-3], [DBD Form บอจ.2 under the February 2023 e-registration regulations](https://www.dbd.go.th/data-storage/attachment/eb8cebf52326b9c5aa507ea1.pdf), [DBD public-company Form บมจ.001](https://s3-dga-info-production.s3.ap-southeast-7.amazonaws.com/storage/media/11560/form_bmj001.pdf).

- **Modern numbering.** **SOURCED.** §2 names the memorandum and states “ประกอบด้วยตัวเลขทั้งหมดจำนวน 13 หลัก แยกเป็น 6 ส่วน”. From 1 January 2006 the fields have widths 1/2/1/3/5/1. The first digit is zero. At position four the DBD assigns 4 to limited-company memoranda and 6 to public-company memoranda. It separately assigns 5 and 7 to the corresponding companies. The other positions cover province, the final three digits of the Buddhist registration year, an ordinal and a checking digit. Accept compact decimal text or the six fields separated by single ASCII spaces. This latter spelling transcribes the field boundaries of the issuer's diagram. [DBD notice, §2 and diagram][source-3].

- **Earlier 13-digit numbering.** **CORROBORATED** for the dated historical layout (`th-moa-historical-layout`). The predecessor notice of 26 September 2003, Royal Gazette 120, special 131 Ng, p. 43, applied to memoranda from 1 January 2004. §2 specifies 1/2/2/1/2/4/1 (DBD zero, province, registry office, class, year, ordinal, control). The memorandum classes 4 and 6 were at position six. The text examined was a reproduction; the successor's §1 confirms the identity and date of the instrument it repealed. Accept this edition compact or in its seven single-space-separated fields. Grouping selects the edition. The bare number is ambiguous: a different registration can coincidentally have a memorandum class at the other edition's position. Rejecting one edition on the basis of the other would lose legitimate historical forms. [2003 DBD notice, §§2 and 7.2, reproduced text](https://lawplayer.com/th/act/pythainlp_9767df3043359b3b), [2005 DBD notice, §§1 and 5][source-3].

- **Check digit.** **SOURCED** for the modern terminal position's purpose. The earlier notice expressly allowed a provisional zero before automated control issuance. **UNSOURCED** for an all-era MOA equation. Neither notice establishes weights or a universal mod-11 rejection. Thailand's TIN sheet cites a personal-number method for Revenue Department-issued TINs, a separate issuing register. All decimal closing digits are accepted, including wrong ones. [DBD notice, §2][source-3], [earlier notice, §2](https://lawplayer.com/th/act/pythainlp_9767df3043359b3b), [Thai jurisdiction submission, §II][source-2].

- **Office, province, year and assignment.** **UNSOURCED** for universal exclusion by either edition's allocation list or a complete set of earlier spellings. The modern notice begins serial assignment at 00001 but width alone cannot identify the edition of a compact number. Historic recoding, office/date exceptions, pre-2004 provincial references and Thai typography outside the two ASCII layouts are unresolved. Unallocated bodies, unissued series and cross-register collisions can pass. [DBD notice, §§2–4 and appendix][source-3].

The 2010 Ensco (Thailand) DBD memorandum's filed translation records a compact 13-digit number after “Registration No. BorKor.” and a separate DBD document serial. In contrast, a DBD-certified Chiang Mai memorandum filed with Maejo University (PDF p. 32) shows a provincial abbreviation and short local serial in the memorandum field. Such older filings can be rejected by this **13-digit** contract; a single local specimen supplies no all-province historical grammar. No issued historical 13-digit or public-company memorandum population was independently replayed. The statutory examples and synthetic fixtures test the available class/width boundaries. Issuance, continuing validity, company identity and tax status require the responsible register. [Ensco, SEC-filed exhibit 3.249](https://www.sec.gov/Archives/edgar/data/1866311/000110465922071007/tm2217747d2_ex3-249.htm), [Maejo University, certified form p. 32](https://goffice.mju.ac.th/documents/fy2568/cat5/5.4%20ความน่าอยู่/5.4-5%20สัญญาจ้างทำความสะอาดอาคาร%20งบ%2068.pdf).

The company's tax number can be its DBD **juristic person registration number** as shown on the certificate of incorporation. DBD's two different memorandum/incorporation class pairs prevent treating them as one issuance. The external `th.moa` modules call both “MOA” and also accept Revenue Department 099 cases. This PHP contract corresponds to their literal memorandum class only. The external `th.tin` dispatchers already map partially to `th.pin`; registration of a memorandum supplies no additional taxpayer identity. A distinct company registration or Revenue Department TIN remains outside this contract. The DBD data standard defines the juristicID separately. [Jurisdiction submission, §§I.2.2, II–III][source-2], [Ministry of Commerce, juristicID](https://std.moc.go.th/std/version/263).

Issuer-reserved numbers and an all-era control equation remain unqualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Provisional B.E. 2547 (2004) private-company memorandum under the DBD predecessor notice, using office fields 10/83, class 4, positive four-place ordinal and provisional zero. One draw from 1 through 9999, inserted as four decimal positions between 01083447 and 0. The notice permits a provisional zero before automated controls are available. The earlier notice illustrates routing 10/83 on its class-5 registration example. Its class table independently identifies private-company memoranda as class 4. These locally constructed fixtures exercise input handling and formatting. They may coincide with assigned values.

<a id="th-passport-provenance"></a>

## Thai ordinary passport numbers on the 2012 model

`th.passport` · `Stdnum\TH\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `th.passport` accepts nine
ASCII bytes matching `[A-Z]{2}[0-9]{7}`. The scope is the printed passport
number on the ordinary THA-AO-02002 biodata page. All seven decimal positions
are retained, including leading zeros. The lexical Faker fixes the two letters
to `AA` and draws each of the seven digits independently.

**Field identity and generations.**

- **2012.** Swedish document examiners identify the booklet as “O - ordinary
  document”. The “Integrated biodata card - recto (identity)” gives the
  numbering position as “top right-hand corner” and its composition as
  “AANNNNNNN”. The listed 23 November 2012 is the specimen date. PRADO
  explicitly leaves the first issue date unknown. Its page-three numbering
  has the different composition `AAN NNNNNNN`. The parser uses the biodata
  field. [PRADO THA-AO-02002](https://www.consilium.europa.eu/prado/en/THA-AO-02002/index.html).
- **Independent field witness.** The Foreign Ministry's illustrated upload
  guide shows “Passport No.” at that position on a Thai Ministry-issued book
  dated 20 April 2016. The visible letters are `AA`. The rest of the number
  is obscured. The same page separately labels Type, Country Code and
  Identification No. The Ministry's ordinary e-passport application
  instructions assign the 13-digit personal number to the supporting ID or
  household record. Its application guidance also describes a queue number.
  Neither enters the passport-number field. [MFA illustrated page](https://image.mfa.go.th/mfa/0/Svp1QKEi4u/Consular_Annoucements/PP_Upload_Example.pdf),
  [MFA application documents](https://www.mfa.go.th/en/page/e-passport),
  [MFA electronic passport](https://www.mfa.go.th/en/page/electronic-passport).
- **Earlier books.** PRADO lists the first electronic ordinary model on
  1 June 2005. The Ministry dates e-passport service to August 2005. The
  02001 record supplies no positional grammar for the displayed number.
  The preceding 2003 record describes one letter and six digits perforated
  on all pages. Its biodata numbering section supplies no composition or
  explicit mapping of that perforation to the assigned number.
  [PRADO THA-AO-02001](https://www.consilium.europa.eu/prado/en/THA-AO-02001/index.html),
  [PRADO THA-AO-01002](https://www.consilium.europa.eu/prado/en/THA-AO-01002/index.html).
- **2020 and later.** PRADO lists 29 June 2020 and qualifies the exact first
  issue date as unknown. Its biodata numbering description specifies tactile
  laser engraving. A separate inner-page entry describes fluorescent
  numbering. The Ministry dates the nationwide new-book service to 8 July
  2020. Neither source gives a positional rule for the 2020 visual number.
  An October 2026 Ministry notice concerns the award of the phase-four
  production tender. It supplies no new issuing grammar or effective date
  for an issued model. [PRADO THA-AO-06001](https://www.consilium.europa.eu/prado/en/THA-AO-06001/index.html),
  [MFA notice of 20 July 2020](https://image.mfa.go.th/mfa/0/mkKfL2iULZ/migrate_directory/news3-20200717-215158-593221.pdf),
  [MFA procurement notice of 8 October 2026](https://mfa.go.th/th/content/%E0%B8%9B%E0%B8%A3%E0%B8%B0-41).

**Grades and limits.**

- **Two letters followed by seven decimals.** CORROBORATED, `th-passport-2012-positions`. Swedish examiners expressly give the visual-field composition. The Thai ministry independently establishes field identity and a compatible prefix. The obscured tail supplies no second positional specification.

- **Uppercase ASCII and seven significant digit positions.** CORROBORATED, `th-passport-display-alphabet`. The PRADO A/N notation and the issuer's displayed uppercase series support this bare lexical envelope. There is no prefix whitelist, prohibition of zero or national check digit in these sources.

- **Fixed AA plus seven decimal draws.** CORROBORATED for LEXICAL_ONLY generation. The issuer's partial example supplies the fixed letters independently of PRADO's variable seven-position body. All-zero and leading-zero draws express the format only.

- **Universal numbering and allocated series.** UNSOURCED, `th-passport-allocation-history`. The 2005 and 2020 editions, earlier and future books, diplomatic, official and emergency documents have no allocation contract here. No holder-population oracle was available.

An unrelated number or unallocated series can match. A genuine book outside
the qualified generation can be refused. Matching the syntax gives no date,
class, issuance, assignment, nonassignment, authenticity, uniqueness, identity,
status, expiry or travel eligibility. The adjacent MRZ control is outside the
national field. The MFA illustration was inspected directly. PRADO text was
read through its indexed public record after direct retrieval returned 403.

<a id="th-postcode-provenance"></a>

## Thai postcode

`th.postcode` · `Stdnum\TH\Postcode`

The ordinary field `th.postcode` is **SOURCED**. Thailand Post’s office finder instructs users to enter a five-digit postcode, “ให้ใส่เลขรหัสไปรษณีย์ 5 หลัก”, and gives 10200. The UPU labels the field “Postcode” and specifies “5 digits below the district and province names”. Its box and poste restante examples include 10110 and 10501. Thailand Post’s own office list also shows 10002. [Thailand Post, office search](https://www.thailandpost.co.th/un/search_office) · [Thailand Post, office list](https://www.thailandpost.co.th/upload/content/m6-1-2_47078.pdf) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/thaEn.pdf)

**Contract and limits.** Accept five contiguous ASCII digits, preserved as text. Province and post-office allocations can change and are unchecked. The head-office contact line in the UPU sheet ends in 10210-0299. The cited sources do not establish a general extension grammar. The five-position selector can therefore refuse such extended addresses. Thailand Post separately describes its Digital Post ID as an address identifier. The lexical Faker draws once from 10000–99999, a nonzero-leading subset, without checking assignment. [Thailand Post, Digital Post ID](https://www.thailandpost.co.th/index.php?addon=article&group_id=11&language=th&page=article_detail&topic_id=33196)

[source-1]: https://www.bora.dopa.go.th/wp-content/uploads/2024/01/1-1.pdf
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/thailand-tin.pdf
[source-3]: https://www.dbd.go.th/data-storage/attachment/ed617ab52a4eb7e721c78a06.pdf
