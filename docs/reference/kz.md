# Kazakhstan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

<a id="kz-passport-provenance"></a>

## Kazakhstan ordinary passport numbers: a bounded lexical envelope

`kz.passport` · `Stdnum\KZ\Passport`

**PARTIAL**, **FORMAT_ONLY**: `[A-Z][0-9]{8}`.
The ordinary citizen passport has nine characters: one letter followed by eight
digits. Current and historical primary instruments separately source that
composition. Its exact uppercase ASCII interpretation is a **CORROBORATED**
bounded representation (`kz-passport-lexical-envelope`), not a complete issuing
alphabet, allocation table or assurance about all passport generations.
Significant zeros are preserved; the parser performs no case conversion,
trimming, separator removal, Unicode folding or OCR repair.

The independently supported **LEXICAL_ONLY** Faker chooses `N` and eight decimal
draws. `N` is witnessed in the actual issuer's blank model and independently
identified as part of the number by an airline receiving passports. This does
not make `N` compulsory for every historical or current allocation.

**Exact identifier, sources and generations.**

Sources were researched and read on 17 November 2026. The original publications are excluded from the MIT package. No personal holder dataset or status request
was used.

1. **Current ordinary model.** Interior Minister
   [Order 30 June 2023 No.533, registered 1 July No.33004](https://old.adilet.zan.kz/rus/docs/V2300033004)
   approves the citizen passport separately from identity cards, foreigner
   residence permits, stateless-person certificates and other travel documents.
   Annex 1 identifies the same document as “Образец паспорта гражданина Республики
   Казахстан”. Its paragraph 10 specifies “девяти буквенно-цифровых символов (один
   буквенный символ и восьмизначный цифровой номер)”: nine alphanumeric symbols,
   one letter and an eight-digit number. Annex 1 was revised by Order 491 of
   13 June 2024, effective 15 June 2024. The current obtained version continues
   this composition. The 24/48-page provisions began 1 January 2024; changing
   booklet page counts does not supply a different number grammar.

2. **Actual issuer illustration and zeros.** The same Annex 1 paragraph 6
   distinguishes `ПАСПОРТТЫҢ №/PASSPORT No.` from `ЖСН/ID No.` and the lower MRZ.
   Its actual [Figure 3 JPEG](https://old.adilet.zan.kz/files/1536/47/2.jpg) was
   acquired and visually inspected. The blank model labels the passport-number
   field `N00000000`; the ID field is separate and the MRZ area is blank.
   This independently witnesses uppercase Latin N, eight ASCII decimal places,
   ordering and significant zeros. It is a fictional blank-model placeholder,
   never an issued person's identifier. The full uppercase A–Z allocation,
   exclusions, serial progression and all-zero issuance remain unspecified.

3. **Historical 2013 model, independently checked.** Government
   [Resolution 4 July 2013 No.684, version 1 January 2021](https://old.adilet.zan.kz/rus/docs/P1300000684/01.01.2021),
   Annex 1 paragraph 10, separately prescribes the same one-letter/eight-digit
   citizen-passport number. This is the actual historical text, not its current
   repeal shell. The current record states repeal of the relevant approval by
   Resolution 758 of 1 September 2023; it must not be the sole authority for numbers
   issued later. The 2023 instrument independently qualifies the current model.

4. **Historical electronic 2008/2009 model, independently checked.** Government
   [Resolution 24 December 2008 No.1235](https://old.adilet.zan.kz/rus/docs/P080001235_)
   names the citizen passport containing an electronic carrier; its description
   paragraph 12 explicitly prescribes the same nine-character composition.
   Paragraph 7 separately labels passport number, ID number and MRZ. The act was
   repealed by Resolution 684/2013 and continues to source numbers issued during
   its period. [PRADO KAZ-AO-02001](https://www.consilium.europa.eu/prado/en/KAZ-AO-02001/index.html)
   independently identifies the ordinary citizen travel document with first
   issue 1 January 2009. Its descriptive text supplies generation/class context,
   not an exhaustive alphabet or allocation rule.

5. **Earlier model investigated separately.** Government
   [Resolution 22 April 1994 No.429](https://old.adilet.zan.kz/rus/docs/P940000429_)
   was acquired and read. Its description identifies the passport number and
   biodata layout without an exact lexical composition. The present contract
   does not transfer the 2008/2013/2023 rules to every pre-2008 passport. Earlier
   history, exceptional allocations and other classes remain unqualified.

6. **Independent receiving witness and Faker.** SCAT's
   [passport-number FAQ](https://www.scat.kz/en/faq/changing-the-data-in-the-ticket/do-I-need-to-fill-in-n-symbol-in-the-document-number-of-the-republic-of-kazakhstan-passport/)
   explicitly says the letter N must be included with a Republic of Kazakhstan
   passport number. This is an independent operational witness for preserving
   the letter, not issuer legislation or proof of a universal N allocation.
   It corroborates the issuer's blank model and supports a chosen N-plus-eight
   decimal lexical Faker. The FAQ and PRADO were read through web extraction;
   direct downloads returned 403, so no unseen image or original-byte digest is
   attributed to either. The ICAO-hosted2014/2023 issuer presentations were
   located, but direct requests returned 403/404; no unread presentation is
   required for this decision. Official PDF API downloads failed certificate
   verification; the actual official HTML and Figure 3 provide the retained
   primary bytes without bypassing TLS verification.

**Rule grades and deliberate costs.**

| Rule or residual | Grade and lineage | Accepting/rejecting cost |
| --- | --- | --- |
| Nine-character ordinary number: one letter plus eight digits | SOURCED independently in 2008 paragraph 12,2013 Annex 1 paragraph 10 and 2023 Annex 1 paragraph 10 | Applies to these ordinary models; no earlier or other-class completeness follows. |
| Exact `[A-Z][0-9]{8}` representation | CORROBORATED (`kz-passport-lexical-envelope`): primary composition and actual issuer N00000000 model, with independent SCAT N witness; no software-oracle lineage | Broad parser admits unallocated letters/serials; exact ASCII bounds may refuse an exceptional valid representation. |
| Faker fixed N plus eight ordered decimal draws | CORROBORATED lexical construction from issuer Figure 3 plus independent SCAT receiving guidance | Synthetic lexical values may coincide with assigned numbers; no nonassignment, uniqueness or full issuer formation guarantee. |
| Exhaustive allocation alphabet, serial ranges, exclusions, pre-2008 history and exceptional classes | UNSOURCED (`kz-passport-allocation-history`), not enforced | No N-only, first-nonzero, national-checksum or allocated-range rejection is invented. Complete document-class and issued-population inference is unavailable. |

The passport number is not the 12-digit IIN, the separate nine-digit domestic
identity-card number, an application-form type code or a PRADO record number.
Diplomatic/service passport descriptions are separate; their number prefixes
must not be imported into ordinary citizen numbering. No national check digit
is sourced or enforced. The following ICAO MRZ digit is a TD3 control, outside
these nine national characters.

The broad envelope contains 2,600,000,000 strings. A matching string can be
unissuable or belong to another scheme. A valid earlier or exceptional passport
outside the envelope can be rejected. **No personal issued-population existence
oracle/reality test was available**; that is an explicit open risk for every
rejecting rule. Primary documents and a blank official model do not prove zero
false negatives. Successful parsing or generation establishes no issuance,
authenticity, assignment/nonassignment, uniqueness, holder identity, status,
expiry or travel eligibility.

**Independent construction and security.**

`tests/KZ/Passport/build-expectations.py` freezes 220 vectors :
101 positives and 119 negatives. One positive is the source-attributed official
fictional placeholder; all other cases are synthetic lexical boundaries.
They exercise every chosen letter, every suffix digit at each position,
significant zeros, misplaced letters, domestic-ID/IIN and diplomatic/service
lookalikes, case, Unicode, separators, widths and 128/129-byte input limits.
No PHP implementation is imported or executed by the builder.

The 32 independently calculated signed/boundary seed anchors fix eight local
Mulberry32 draws; seed 42 is `N64861526`. A null seed follows the established
single global seed draw; explicit seeds preserve global MT state. Timeless
generation ignores the clock. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

<a id="kz-postcode-provenance"></a>

## Kazakhstani postcode

`kz.postcode` · `Stdnum\KZ\Postcode`

Kazakhstan’s ministerial Order 66, rules effective 12 July 2026, defines “почтовый индекс” in §2(3) for real property. Section 3 states “Почтовый индекс состоит из семи знаков” and specifies a Latin letter, two Arabic digits, then a letter, digit, letter and digit. Positions 2–3 identify an address block. The July 2025 UPU sheet also names a “6-digit numeric code” and says “Two postcode systems currently coexist as a transitional measure”. It shows both 010013 and Z00Y5M3 in Astana and gives the numeric parcel-locker example 910405. **SOURCED** for both branches of `kz.postcode`. [Ministry, postal index assignment rules §§2–3](https://old.adilet.zan.kz/rus/docs/V1600014158) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/kazEn.pdf)

**Contract and limits.** Preserve six digits verbatim. For the seven-position property branch use ASCII and canonical uppercase, folding lowercase on input. The comma before the locality lies outside both fields. Numeric codes serve offices and the newer series identifies addressed properties; equal locations cannot be translated between systems from syntax alone. Neither a nationwide completion date nor a time/territory-specific delivery guarantee follows from the rules. Region-letter allocation and property membership are unchecked.

**Generation.** The lexical Faker uses the modern Z series illustrated for Astana. After Z it draws one padded two-digit block, then letter/digit/letter/digit in that order. Each letter uses the basic Latin alphabet. The result may coincide with assigned property codes. The legacy branch remains parseable.
