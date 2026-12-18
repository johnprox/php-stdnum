# Iceland

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Iceland ordinary passport numbers: source qualification blocked](#is-passport-qualification)
- [Icelandic kennitala](#is-kennitala-provenance)
- [Icelandic postcode](#is-postnumer-provenance)
- [Icelandic virðisaukaskattsnúmer](#is-vsk-provenance)

<a id="is-passport-qualification"></a>

## Iceland ordinary passport numbers: source qualification blocked

**BLOCKED**, 2026-11-17. No `Stdnum\IS\Passport` validator or Faker is added.
The investigation identifies ordinary national passports and several generations,
but does not independently qualify an exact lexical construction or a defensible
variable Faker domain. A specimen, an MRZ field limit, or the unrelated Icelandic
kennitala does not establish the national passport-number grammar.

This is a bounded source-acquisition/research result. It is not a claim that the
issuer has no numbering rules, and it does not change any existing identifier.

Public official material was inspected on 17 November 2026. No personal passport
number dataset, holder record, live existence lookup or status submission was
used. No rejecting rule is introduced.

1. **Issuer and ordinary-document identity — SOURCED, no serial rule.**
   [Regulation 560/2009 on Icelandic passports](https://www.reglugerd.is/reglugerdir/eftir-raduneytum/dmr/nr/15658)
   distinguishes ordinary passports in Article 2, **“Almenn vegabréf, gefin út af
   Þjóðskrá.”** Articles 3–6 address book construction, security, personal-data
   fields and machine readability. The inspected text does not specify the
   national serial's exact width, ASCII alphabet, positional allocation or
   leading-zero rules. References to ICAO readability and the kennitala field
   cannot supply missing national-number rules. The current Ísland.is rendering
   was inaccessible through one read path; the official regulation collection's
   text was read directly instead. The repealed 1999 regulation was considered
   separately as historical material, not silently applied to current issues.

2. **Current and historical ordinary generations — SOURCED identities,
   grammar unqualified.**
   [PRADO's ordinary Icelandic passport catalogue](https://www.consilium.europa.eu/prado/en/prado-documents/isl/a/o/docs-per-type.html)
   separately lists
   [ISL-AO-05001](https://www.consilium.europa.eu/prado/en/ISL-AO-05001/index.html),
   first issued 1 February 2019;
   [ISL-AO-03001](https://www.consilium.europa.eu/prado/en/ISL-AO-03001/index.html),
   first issued 23 May 2006; and ISL-AO-02001, first issued 1 June 1999, plus two
   earlier ordinary records.
   [ISL-AO-01001](https://www.consilium.europa.eu/prado/en/ISL-AO-01001/index.html)
   describes an older ordinary document with no validity after 31 May 2010.
   Current 2019, historical 2006 and legacy 01001 descriptive text was read;
   1999/01002 detail reads returned no readable lines. None of those readings
   independently establishes a complete or bounded variable serial grammar.
   `05001`, `03001`, `02001` and `01001` identify PRADO document versions;
   they are not passport numbers. The catalogue is not presumed exhaustive.

3. **2019 issuer brochure — acquired, OCR reading limited.** Registers
   Iceland's [The Icelandic Passports —2019 Version](https://www.skra.is/library/Samnyttar-skrar-/Vegabref/Iceland_Passport_Brochure_2019.pdf)
   was acquired from the authority's domain:10,351,497 bytes, SHA-256
   `b131e689872b8621896ca46831caff7bdcff4ae2aff56d910499eb36abaebbeb`.
   It is image-only: ordinary text extraction yielded no substantive text.
   Both pages were rasterized and OCR-read using Tesseract 5.3.4 with
   Leptonica 1.82.0. The text addresses printing, lamination, fluorescent
   features, perforation, page notation and distinctions between ordinary
   and special books. It also mentions a preceding 2013 version. The available
   image-view route discarded image output, and OCR serial readings were not
   independently visually confirmed. A specimen's apparent shape is therefore
   not promoted into a grammar or a Faker domain. In any case, one illustrated
   serial would not establish an exhaustive allocation scheme.

4. **Bounded corroboration search.** Searches of issuer/passport guidance,
   the official regulation collection, PRADO, official receiving material and
   technical detector documentation did not yield an independently qualified
   exact national serial construction. ESMA's Iceland row explicitly concerns
   the Personal Identity Code (kennitala), not this passport number. Generic
   immigration forms, passport security descriptions, detector support lists,
   and country-independent MRZ rules are not substitutes. Public holder
   records and personal-data examples are excluded from qualification. This
   search does not prove that an authoritative technical appendix is absent.

5. **Exact evidence needed to unblock.** Obtain issuer legislation,
   personalization/numbering specifications or official instructions that name
   the ordinary passport number and define its width, characters, positions,
   significant zeros, generation/class applicability and exceptions. A bounded
   lexical subset may instead be qualified by independently credible
   corroboration with clear generation scope. Separately establish any
   checksum/allocation restrictions and the variable domain needed for Faker.
   Current 2019, preceding 2013/2006,1999 and older ordinary generations must be
   assessed separately. No assumption is made about allocation continuity
   across redesigns.

6. **Coverage limits.** Current/history/class coverage,
   source acquisition and an independently supported Faker domain remain open.
   No issuance, authenticity, assignment, ownership, holder identity, document
   status, expiry or travel-eligibility assertion follows from this research.
   Missing issued-population reality coverage remains an open risk for any
   future rejecting rules; no zero-false-negative claim is made. The ordinary numbering envelope remains unresolved.

**Open questions**

**SOURCE_BLOCKED.** The government regulation defines the ordinary passport and its issuing authority. The 2019 official brochure illustrates security features. Neither supplies an allocation to A plus seven decimal positions across the ordinary generations. [Icelandic Regulation 560/2009](https://island.is/reglugerdir/nr/0560-2009) · [Registers Iceland 2019](https://www.skra.is/library/Samnyttar-skrar-/Vegabref/Iceland_Passport_Brochure_2019.pdf)

stdnum-js 1.16.0 accepts the complete cleaned field matching `A[0-9]{7}`. The module explicitly calls its A/seven-digit rule a guess and cites Registers Iceland and Wikipedia. Its positive fixtures include leading zeros. Its B-initial negative tests a restriction the issuing material does not establish. The unchanged specs in 1.16.0 and 1.17.5 contain 2 positive and 4 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/is/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/is/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** A Þjóðskrá or competent examiner specification establishing an exact family for the 2019 or a named historical ordinary issue. Validation and native generation remain blocked.

<a id="is-kennitala-provenance"></a>

## Icelandic kennitala

`is.kennitala` · `Stdnum\IS\Kennitala`

**Encoded fields.** `dateCode(): string` preserves the six birth or registration positions including any day offset. `usesEntityDayOffset(): bool` identifies the 41–71 band subject to the entity control. A false result does not imply a person. `checkDigit(): ?string` reads the ninth digit only in this band. Outside it the method returns null even if the historical calculation matches. The 2026 transition makes the issue period material for personal numbers. [Iceland’s “Icelandic Identification Number (kennitala)” description, §II][source-1] specifies “the initial registration date” and “the number 4 is added to the first digit”. `centuryCode(): string` reads the tenth position under the [Registers Iceland kennitala layout](https://www.skra.is/folk/eg-i-thjodskra/um-kennitolur/), preserving exceptional digits without resolving a century. The fields cannot verify the date, registration class or issue period.

**PARTIAL, one Person, Company and Tax contract.** Iceland calls the shared identifier the “Icelandic Identification Number (kennitala)”. Registers Iceland issues it for people and Fyrirtækjaskrá for entities. Both use it for taxation. The tax authority separately issues VAT registration numbers. This contract does not resolve the holder, classify an individual or identify a system registration. [Iceland's TIN sheet, §§ I–II][source-1]

- **Representation.** **SOURCED.** The jurisdiction sheet states “The identification number (TIN) is composed of ten digits” and illustrates a hyphen after digit six. Both spellings yield the original ten ASCII digits, including initial zeros. [Jurisdiction sheet, § II][source-1].

- **Entity series.** **SOURCED** for the ordinary registration day offset of forty and the modulus-11 control. For a first pair 41–71 the first eight digits have weights 3, 2, 7, 6, 5, 4, 3, 2. Add the ninth digit and require divisibility by eleven. Remainder zero accepts digit zero, remainder one permits no decimal verifier. The tenth position is outside the equation. The 2026 notice addresses new personal and system registrations. Further company-register series or exceptions remain open. [Jurisdiction sheet, § II][source-1], [Registers Iceland, historical arithmetic](https://www.skra.is/folk/eg-i-thjodskra/um-kennitolur/).

- **Personal series.** **SOURCED** for the historical equation above and for the transition. Registers Iceland distributed six explicitly fictional, checksum-failing records on 18 February. Its current notice says “Sú breyting tekur gildi frá og með 14. desember 2026.” Thus 14 December 2026 is the announced production change, including new registrations of people born years earlier. Attributing the change to February would conflate test distribution with production issuance. Neither the birth code nor the displayed string establishes when the number was issued. The validator accepts every personal ninth digit. This also admits mistyped historical controls. [Registers Iceland, transition and fictional examples](https://www.skra.is/folk/eg-i-thjodskra/um-kennitolur/kennitolur-an-vartolu/).

- **Embedded fields.** **SOURCED** for the ordinary birth or registration date, historical century digits and the usual sequence starting at 20. **UNSOURCED** for a rejecting date, century or allocation table spanning all represented data. The national-register distributor documents results with an invalid embedded date or century. Other first-pair values remain lexically accepted. Implausible dates and unassigned series can pass. No demographic extraction or uniform checksum corroboration is advertised. [Register guidance](https://www.skra.is/folk/eg-i-thjodskra/um-kennitolur/), [distributor's National Registers API, date and century fields](https://gagnatorg.ja.is/docs/skra/v1/).

**Faker** selects one of the six unmodified Registers Iceland fictional test records in issuer order. One portable draw chooses the index from zero to five. Seed 42 selects the fourth. Clock input has no effect. Values repeat and have no implied registration status. Tests cover the historical arithmetic, company residues, issuer-provided transition specimens, exact punctuation, significant zeros and masked disclosure. Personal and entity existence remain untested. The Data Protection Authority explains the need for an objective purpose and secure identification in the use of personal kennitölur. [Issuer test records](https://www.skra.is/folk/eg-i-thjodskra/um-kennitolur/kennitolur-an-vartolu/), [Data Protection Authority](https://island.is/en/o/the-data-protection-authority/use-of-social-security-number)

<a id="is-postnumer-provenance"></a>

## Icelandic postcode

`is.postnumer` · `Stdnum\IS\Postnumer`

`is.postnumer` validates the Póstnúmer postal-routing field. The UPU “Postcode” is “3 digits to the left of the locality name”. The delivery and P.O. box examples are 220 and 121. Byggðastofnun, responsible for the national *póstnúmeraskrá*, describes a “þriggja stafa númeri” and dates the present system to 1976. Pósturinn’s capital-area rate table includes the three-position interval 101–116. [UPU Iceland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/islEn.pdf) · [Byggðastofnun, Póstnúmer](https://www.byggdastofnun.is/is/postthjonusta/postnumer) · [Pósturinn, delivery rate zones, p. 1](https://posturinn.is/media/1pol2r2t/verdbreytingar-1nov.pdf)

**SOURCED** for three contiguous decimal positions. Codes serve urban, rural and box destinations. Geographic boundaries can cross municipal ones. Three positions remain canonical even where the parser accepts an unused combination. The contract has no directory or earlier-system branch.

**Generation.** One inclusive uniform draw from 100 through 999, zero-padded to 3 digits. Generation uses nonzero leading digits. Generated text can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.

<a id="is-vsk-provenance"></a>

## Icelandic virðisaukaskattsnúmer

`is.vsk` · `Stdnum\IS\Vsk`

**PARTIAL, format only.** Iceland Revenue and Customs assigns a VAT registration number and confirms its registration. Individuals operating a business and legal entities can register. A single kennitala may have several VAT registration numbers. A VSK identifies the tax registration. The ten-digit kennitala identifies the person or entity and has its own `is.kennitala` contract. The VOES simplified registration scheme for certain foreign suppliers has separate enrolment rules. No separate VOES credential or registration status is inferred. [Icelandic government registration instructions](https://island.is/en/registering-with-the-employers-registry-withholding-vat), [Skatturinn VAT service specification](https://www.skatturinn.is/fagadilar/hugbunadarhus/virdisaukaskattur-vefthjonusta/), [Skatturinn, foreign suppliers and VOES](https://www.skatturinn.is/english/companies/value-added-tax/value-added-tax)

- **Width and alphabet.** **SOURCED.** The 2004 field specification describes VSK númer as “Fimm stafa virðisaukaskattsnúmer” and explicitly lists decimal digits. The 2026 specification defines “Sex stafa virðisaukaskattsnúmer” with the same alphabet. Two historical corporate extracts independently establish both issued forms. Ríkisskattstjóri’s extract dated September 2016 shows five positions including a leading zero for a registration opened in 1990. A Skatturinn extract attached to a Reykjavík council record shows six positions for a registration opened in 2013. Preserve every digit and the supplied width. An inferred sixth-position pad would alter an actual five-digit spelling. Four digits are insufficient even when removing an initial zero would leave the same integer. A registration date cannot be inferred from width. [2004 software specification, field VSK númer](https://www.skatturinn.is/media/krofulysing/rsk_0806_2004.is.pdf), [2026 software specification, field VSK númer](https://www.skatturinn.is/media/krofulysing/krofulysing_2026_samsett.pdf), [Ríkisskattstjóri historical extract](https://schmidt-export.ru/sites/default/files/pdf/egrul/register_extract_iceland.pdf), [Skatturinn extract reproduced by Reykjavík City Council, p. 3](https://fundur.reykjavik.is/sites/default/files/agenda-items/fylgiskjol_med_brefi_vordubergs_ehf.pdf).

- **Invoice presentation.** **SOURCED.** Peppol BIS Billing BR-CO-09 requires the issuing country’s alpha-2 prefix in the seller/buyer VAT field. The Icelandic invoice example applies IS to the VAT value and gives the kennitala in a different field. Accept one uppercase IS immediately before the national digits and omit that presentation prefix in canonical disclosure. The Icelandic tax software fields use the bare digits. The Peppol participant identifier has separate rules. [BR-CO-09](https://docs.peppol.eu/poacc/billing/3.0/rules/ubl-tc434/BR-CO-09/), [Icelandic Peppol invoice example, PartyTaxScheme and PartyLegalEntity](https://developer.vertexinc.com/einvoicing/docs/iceland-examples).

- **Check and allocation.** **UNSOURCED** for an arithmetic control, nonzero floor, exhaustive allocation table or precise transition year (`is-vsk-control`). Registration guidance, both software specifications and the two dated issuer extracts qualify the numeric forms. Their descriptions supply no universal check equation or reserved synthetic series. The parser accepts unassigned numbers, including all zeros at either width, and gives no checksum corroboration. Issues outside the two evidenced profiles remain an open risk. [Skatturinn VAT registration guidance](https://www.skatturinn.is/atvinnurekstur/ad-hefja-rekstur/virdisaukaskattsskra/), [Skatturinn software specification](https://www.skatturinn.is/media/krofulysing/krofulysing_2026_samsett.pdf).

Unit fixtures independently exercise both five- and six-position spellings with synthetic digits. Only the separate offline reality corpus contains the two historic corporate registration facts. No personal record, live register, or VIES query was used. String conversion and JSON return canonical text. Select the masked format for display.

The Faker uses the six-digit field in the 2026 Skatturinn specification. It draws 000000 through 999999 with every position retained and no checksum or enrolment claim. The older five-digit profile remains available for validation.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/iceland-tin.pdf
