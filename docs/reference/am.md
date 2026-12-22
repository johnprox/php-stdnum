# Armenia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Armenian passport numbers: historical A/B lexical envelope](#am-passport-provenance)
- [Armenian postcode](#am-postcode-provenance)
- [Armenian taxpayer identification number](#am-tin-provenance)

<a id="am-passport-provenance"></a>

## Armenian passport numbers: historical A/B lexical envelope

`am.passport` · `Stdnum\AM\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY**:
`am.passport` / `Stdnum\AM\Passport` accepts `[AB][A-Z][0-9]{7}` exactly.
The historical non-biometric A-series and 2012 biometric B-series are
independently sourced. Their allocation-agnostic ASCII representation is
**CORROBORATED** (`am-passport-historical-lexical-envelope`); this is not a
complete series-allocation grammar. The seven-digit B body includes a national
control character whose calculation is expressly unchecked. A following ICAO
MRZ digit is a different character and is never appended, stripped or inferred.

Significant zeros remain intact. There is no trimming, separator removal,
padding, case conversion, Unicode folding or OCR repair. The ordinary generation
introduced **1 November 2026** has been investigated separately and remains
unqualified. Matching later numbers can parse without establishing that model.

The independent **LEXICAL_ONLY** Faker chooses fixed historical `AA`, then
one inclusive integer draw `200001..700000`, padded to seven decimal places.
This follows the separately sourced AA interval; it does not generate B-family
controls or certify the new 2026 document. Seed 42 is `AA0500552`.

**Sources, identity and generation boundaries.**

Inspected 17 November 2026. No personal holder dataset, existence oracle,
document-status query, passport submission or issuer contact was used.

1. **Historical ordinary passport, A-family — SOURCED construction.**
   [Government Decision 821 of 25 December 1998, official incorporation](https://www.arlis.am/hy/acts/181289)
   identifies the document: “Հայաստանի Հանրապետության քաղաքացու սույն որոշմամբ հաստատված անձնագիրը Հայաստանի Հանրապետությունում և օտարերկրյա պետություններում նրա անձը հաստատող հիմնական փաստաթուղթ է:”.
   It explicitly states “«A» տառը դրվում է բոլոր սերիաների սկզբում:”.
   The surrounding rule uses capital Latin series, illustrates AA, AB, AC,
   AE and prescribes seven-digit numbering `0200001..0700000`, with AF and AN
   extending to `0800000` and AM to `0950000`. Those are passport-book numbers,
   printed/perforated in the booklet; the English data page separately names
   passport number and personal number.

The Justice Ministry translation centre's
   [English translation, pages 3 and 19](https://www.translation-centre.am/pdf/Translat/HH_Kar_Var/GD_N_821/GD_N_821_en.pdf)
   identifies the citizen passport as usable in Armenia and foreign states,
   independently preventing confusion with a domestic-only identity card.
   It repeats capital Latin A-series and the seven-digit intervals. This is
   the same legislative lineage, not a second independent numbering authority. The acquired Armenian incorporation is 167,659 bytes, SHA-256
   `2100eff93d18a01819c867fee56c67fac02da500b3c9ec74d3567e5a8eeb487e`.

2. **2012 biometric passport, B-family — SOURCED construction/control
   existence, unchecked calculation.**
   [Government Decision 636-N of 24 May 2012](https://www.arlis.am/hy/acts/76234)
   specifically governs biometric citizen passport numbers. Annex paragraph 1:
   “Հայաստանի Հանրապետության քաղաքացու անձնագրի (այսուհետ` անձնագիր) համարը սերիայի և թվային յոթ նիշերի համակցություն է:”.
   Paragraph 2 states “«B» տառը դրվում է բոլոր սերիաների սկզբում:”,
   and names capital Latin BA, BB, BC series. Paragraphs 3–4 establish that
   the seventh numerical character is a control formed on ISO/IEC 7501-1:1997,
   following six serial digits `000001..500000`. The official legal record
   gives commencement **7 June 2012**. A secondary explainer's 30 May claim
   is not substituted for that official date.

The national seventh digit is part of the nine-character passport number,
   rather than the tenth MRZ document-number control. The obtained act does
   not give the referenced standard's full computation or its precise input
   sequence. No recalled MRZ algorithm is silently substituted. All ten final
   decimals pass the lexical contract, including incorrect national controls;
   this is a declared acceptance cost.

3. **Independent historical context and corroboration limits.**
   [PRADO ARM-AO-01001](https://www.consilium.europa.eu/prado/en/ARM-AO-01001/index.html)
   identifies an ordinary international-travel booklet first issued
   **1 January 2008**;
   [ARM-AO-02001](https://www.consilium.europa.eu/prado/en/ARM-AO-02001/index.html)
   independently identifies the ordinary **16 July 2012** booklet. Their read
   descriptive texts do not enumerate the number composition. Direct raw
   PRADO retrieval returned 403, so no unseen specimen number is asserted.
   These catalogue dates are not automatically dates of a law's commencement.

The EEC's [officially hosted historical description, page 4](https://eec.eaeunion.org/upload/medialibrary/27a/docs_ra.pdf)
   is labelled an unofficial Russian translation. It corroborates the A-series
   capital-Latin/seven-digit shape and AA's ordinary interval. Its exceptional
   AF upper bound `0950000` differs from the Armenian act's AF/AM distinction;
   that translation is not used to prescribe exceptional bounds. It is a
   transmitted description of the same legal construction, not a new independent
   issuer rule. No library-lineage oracle supplies either accepted family.

4. **Current 2026 ordinary generation — independently researched, BLOCKED
   for exact alphabet/formation.**
   [Government Decision 1581-N of 29 October 2026](https://www.arlis.am/hy/acts/233059),
   Annex 1, expressly describes a citizen passport for leaving and returning
   to Armenia. Annex 3 paragraph 7 states
   “Անձնագրի համարը ինը նիշից բաղկացած եզակի համար է, որը ձևավորվում է փաստաթղթի տպագրման ընթացքում:”.
   It links the number's representations on the data page, MRZ and electronic
   medium, referring to ICAO 9303. This establishes nine characters but does
   not enumerate the alphabet, prefix, positions or serial progression.
   The actual Annex 1 form 3 image was acquired and visually inspected:
   its passport-number field uses X placeholders. Those placeholders are not
   an allocated prefix or a rule that the number consists of letters X.
   The public act includes a separate secret annex without establishing that
   its subject is numbering; no unseen content is inferred.

The [Interior Ministry's 29 October announcement](https://mia.gov.am/en/articles/news/a-new-biometric-system-to-be-launched-in-armenia-on-1-november-government-adopts-relevant-decisions)
   independently dates the new system to **1 November 2026** and preserves
   old documents until their expiry. Its new-format context does not transfer
   the 2012 B rule. The current act's HTML is 112,295 bytes, SHA-256
   `c85a34629410066bbf8f9fc30f29f5b22638c2134a5369b84d3c2050805c4997`;
   form 3 is 594,329 PNG bytes, SHA-256
   `5f5d80bad69459d842c8779de55f7ce0e8f4abaddd1eb06dcf3b4a6631f7d110`.

**Per-rule grades, vectors, Faker and residual costs.**

The A/B first letters, uppercase Latin series and seven numerical positions are
**SOURCED** for the separately named historical documents. Exact allocation-free
`[AB][A-Z][0-9]{7}` is **CORROBORATED**: the named source constructions are
the witnesses, with translation copies counted as the same lineage. The parser
does not interpret examples as an exhaustive allocated-series list. It accepts
**520,000,000** lexical strings, including zero bodies, serials outside the
published historical intervals, unallocated second letters and wrong B controls.
This is explicit false-positive exposure, not an assertion that those values
can be issued. Current 2026, earlier or exceptional forms outside the historical
envelope can be rejected; no complete historical or current coverage is claimed.
These limitations are the **UNSOURCED**
`am-passport-current-allocation-history` residual. Known historical intervals
and the B control's existence remain sourced facts even though unenforced;
their complete period/series/control applicability is not invented.

Faker's fixed AA plus `0200001..0700000` domain is independently sourced to the
named AA example and ordinary interval in Decision 821, without applying the
AF/AM/AN exceptions. It has 500,000 construction possibilities; no allocation,
nonassignment, unique output or exhaustive seed reachability is promised.
One local Mulberry32 draw is independently reproduced using integer arithmetic.
Explicit seed preserves global MT state, null seed uses the established single
global seed draw and generation ignores the optional clock.

No personal existence oracle or issued-population reality test was used; that
missing reality test remains an open risk for every rejecting rule. Source text
does not prove zero false negatives. Domestic identity cards, public-services
numbers, special residency passports, diplomatic/service books and return
documents are separate scopes. Parsing or generation proves no authenticity,
issuance, assignment/nonassignment, uniqueness, identity, status, expiry or travel
eligibility. String conversion and JSON return canonical text. Select the masked format for display.

<a id="am-postcode-provenance"></a>

## Armenian postcode

`am.postcode` · `Stdnum\AM\Postcode`

`am.postcode` covers the Armenian postal-routing field. Armenian Ministry of Transport and Communications order 310-N took effect on 1 April 2006 and tabulates four-position postal facility codes including 0010. Amending order 754-N, point 1.4, specifies four digits. The first two identify the postal region and the next two the service area. HayPost publishes that order and its Yerevan table including 0001 and 0002. The UPU “Postcode” field specifies “4 digits to the left of the locality name.” Its examples include 0601 for Vedi and 0010 for a box in Yerevan. [UPU Armenian addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/armEn.pdf) · [ARLIS original order 310-N](https://www.arlis.am/hy/acts/34627/download/act) · [HayPost, order 754-N and annex](https://www.haypost.am/image/Page/u/p/upload_0062b4ccd6bcb57a3e4739cf87916191.pdf)

**Scope.** SOURCED for four contiguous ASCII digits, retaining every initial zero. The older six-position system is outside the post-2006 profile. Region and delivery-area assignments are separate from width, and an office can serve several codes. No municipality, street, former office or postal route is inferred from the lexical value.

**Generation.** 0001–0099, the 00 Yerevan lexical family. The generator uses a single inclusive uniform draw and ignores the clock. Generated text can coincide with an assigned postcode. Assignment, address matching and deliverability remain unchecked.

<a id="am-tin-provenance"></a>

## Armenian taxpayer identification number

**Serial and control.** The [Tax Code, article 287(4)](https://arlis.am/en/acts/224990) states “The first seven digits of the TIN shall be the serial number”. `serialNumber(): string` preserves all seven positions. `checkDigit(): string` reads the supplied eighth digit. Reading the control cannot verify its calculation.

`am.tin` · `Stdnum\AM\Tin`

Eight compact decimal digits. The eighth is a check digit for the seven-digit serial. The parser reads it without verifying it.

**PARTIAL.** The State Revenue Committee (SRC) registers organisations and individuals by their taxpayer identification number (ՀՎՀՀ). The SRC states, “A taxpayer identification number (referred to as TIN) serves as a taxpayer’s ID code.” Its registration guidance identifies the State Register, Central Bank and tax authority as the routes for different categories. A person's social-services number is a distinct field. For VAT registration the tax authority uses the assigned TIN. Tax is primary, with Company and Person facets. [SRC taxpayer registration, questions 1–3](https://www.src.am/en/getMenusContents/110) · [SRC jurisdiction response](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/armenia-tin.pdf)

- **Width and control position.** **SOURCED.** Article 287(4) states, “The TIN shall consist of an eight-digit number.” Positions 1–7 form the serial and position 8 is calculated from the preceding seven. The SRC's jurisdiction response adds “no other symbols could be used” and its registration diagram shows eight numeric positions. The validator accepts the eight contiguous ASCII digits and retains leading zeros. Other historical widths have not been qualified. [Tax Code, art. 287](https://arlis.am/en/acts/224990) · [SRC registration diagram](https://www.src.am/en/getMenusContents/110).

- **Check equation.** **UNSOURCED** for the actual weights, modulus, remainder exceptions and a ban on terminal zero. The Code delegates the formula to the tax authority. The SRC guide, its OECD-hosted response and the ARLIS legal instruments searched establish the check position but do not supply the equation. A fit to published taxpayer numbers in the comparator cannot support universal rejection. Arbitrary last digits and unused serials therefore pass.

No individual assignment oracle or protected test range was used. The independently constructed serial and terminal-digit cases assert lexical acceptance only. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Seven decimal Armenian tax serial positions followed by an opaque eighth digit. Draw 0–9999999 padded to seven places, then one digit 0–9. Tax Code article 287(4) identifies the terminal control. The library draws it independently of the seven-place serial. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)
