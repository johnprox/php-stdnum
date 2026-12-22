# Machine-readable travel documents

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

<a id="icao-td3-mrz"></a>

## ICAO TD3 machine-readable zone

The [national passport contracts](travel-and-post.md#national-passport-numbers) cover the serial fields of their documented issuing classes and editions.

`Stdnum\TravelDocument\Td3` is an immutable parser independent of frameworks and the
identifier registry. An MRZ is a compound personal-data record, not a national
identifier. It therefore has no NumberType attribute, identifier interface,
generic Doctrine type, automatic integration, detection candidate or Faker.
Existing identifier populations and contracts remain unchanged.

Construction and `parse()` accept two exact lines and throw a safe
`InvalidTd3Exception`; `tryParse()`, `isValid()` and `check()` offer the familiar
non-throwing views. A successful result means the supported lexical, date-pattern
and checksum checks passed. It establishes no actual document validity,
authenticity, issuance, holder identity or travel eligibility.

Keep the original lines and fixed-width sensitive fields behind explicit getters.
`MrzDate` preserves the six source characters and reports Complete, Partial or
Unknown precision. It never chooses a century or returns an inferred civil date.
Calendar-pattern checking requires at least one possible Gregorian completion;
`00` can denote a leap year without asserting that 1900 was one. Birth-date
fillers are supported; the qualified expiry representation is numeric.

Reviewed 13 November 2026 using ICAO's [Doc 9303 publication index](https://www.icao.int/publications/doc-series/doc-9303)
and the linked eighth-edition, 2021 consolidated English PDFs. The browser's PDF
text was readable. Direct HTTP downloads returning 403 were
unsuccessful acquisitions, not missing access to the passages read through the
browser. No complete ICAO publication is bundled or relicensed.

The [Part 3 PDF](https://www.icao.int/sites/default/files/publications/DocSeries/9303_p3_cons_en.pdf)
identifies its scope as “specifications that are common to TD1, TD2 and TD3 size
machine readable travel documents (MRTDs)”. Its amendment record lists No. 1,
14 November 2022, and No. 2, 20 March 2024. The
[Part 4 PDF](https://www.icao.int/sites/default/files/publications/DocSeries/9303_p4_cons_en.pdf)
specifically names “TD3 size Machine Readable Passports (MRPs)”. Its record lists
No. 1, 20 March 2024, and No. 2, 20 February 2026. These are the consolidations
actually reviewed; retrieval date is not an invented amendment date.

The [March 2026 catalogue supplement](https://www.icao.int/sites/default/files/publications/catalogue/cat_2026_sup03_en.pdf),
p. 2, independently lists order `9303P4/AMEND/02/E` dated 20 February 2026.
Its descriptive subtitle differs from the Part 4 cover; it corroborates the
amendment's identity and date, while the consolidated Part 4 supplies the rules.

| Rule | Source | Grade and implementation scope |
| --- | --- | --- |
| Two 44-character lines; fixed fields; permitted character classes | Part 4 §§4.2.1–4.2.2, printed pp. 17–21; Part 3 §§4.2, 4.6–4.7 | SOURCED. Exact ASCII input; no OCR repair, trim, folding or transliteration. |
| YYMMDD; unknown birth positions | Part 3 §4.8, p. 19 | SOURCED representation. Gregorian satisfiability is explicit library date-pattern policy, without a century, age, future-birth or expired-document decision. |
| Repeated 7, 3, 1 weights from the left; decimal values; A=10 through Z=35; filler=0 | Part 3 §4.9, p. 19 and informative Appendix A | SOURCED arithmetic. |
| Four field controls and continuous composite over 1–10, 14–20, 22–43 of line 2 | Part 4 §§4.2.2.2, 4.2.4, pp. 19–20, 24 | SOURCED. Nationality and sex are excluded from composite input. |
| Optional-data control 0 or filler only when all 14 optional positions are fillers | Part 4 §4.2.2.2, p. 20 | SOURCED. Used optional data requires its numeric control. |
| Harmonized secondary codes and transition dates | Part 4 §4.4, p. 25, as amended | SOURCED issuance rules; historical parsing policy is described below. |

**Historical representations and deliberate acceptance boundaries.**

Part 4 §4.4 harmonizes PP, PE, PD, PO, PR, PT, PS, PL and PM. From 1 January 2026 an
issued secondary code must be harmonized; from 1 January 2028 every issued MRP
must carry one. Nonharmonized documents must expire before 1 January 2038.
The parser preserves historical `P<` and `P` plus an uppercase letter. The MRZ
contains no issuance date and only a two-digit expiry year, so parsing cannot
determine compliance with those dates. No current-clock ban or guessed century
rejects a historical record. This accepts unallocated or contextually obsolete
secondary letters; it does not certify issuance compliance.

The unamended eighth-edition Part 4 was not retrievable in this review. Historical
issuer-discretion wording is corroborated by ICAO's
[Facilitation Manual, Doc 9957](https://www.icao.int/safety/CAPSCA/PublishingImages/Pages/ICAO-Manuals/9957_cons_en.pdf)
and [IATA's 2023 AIDM quotation](https://airtechzone.iata.org/aidm_model/25.1/EARoot/EA6/EA2/EA3/EA2/EA13613.htm),
rather than presented as a direct reading of that superseded text.

Issuing-authority/nationality fields are lexical A–Z/filler records. No current
country whitelist is imported: historical/special-code membership and context
remain unchecked. All lexical tuples are accepted subject to the other checks,
including potentially unassigned tuples. Names retain all 39 source positions;
name completeness, legal spelling, transliteration fidelity and separator
semantics are not independently established. The source's truncation rules
prevent reconstructing a reliable full legal name from this field alone.

The passport-number getter removes trailing MRZ padding only; internal fillers
and zeros survive. It cannot restore national-number punctuation replaced by
fillers. This bounded component does not enforce nonempty number or name content:
an all-filler number field (with correct controls) yields an empty number, and an
all-filler name remains an encoded field. These deliberately accepted forms do
not establish the mandatory identifying content of an issued document.
Part 4's qualified contract supplies nine positions and a numeric control
at position 10. No TD3 overflow mechanism was established in these provisions.
The TD1 extension discussed in Part 11 §9.7.3 explicitly references Part 5 note j;
that different form-factor rule is not imported. Filler-at-10 long-number escape
forms are unsupported, rather than guessed from optional data.

Official Utopia examples in Part 4 §4.2.3 and Appendix B Figure B-1, and the
arithmetic examples in Part 3 Appendix A, provide bounded fictional specimens.
Independent synthetic tests cover the remaining cases. No public personal
existence oracle or real-passport population is used. Broader issued/historical
coverage remains an open issued-example risk; specimens do not prove absence of false
negatives.

**Sensitive-data boundary.**

Td3 and MrzDate expose no raw default JSON or string conversion. JSON is an empty
object; debug/export views contain no raw source fields. Sensitive storage and
SensitiveParameter protect the component's own arguments and object views.
Native serialization and unserialization refuse with fixed messages; errors
carry typed reasons without retaining supplied MRZ text or unsafe previous causes.

Explicit getters, `MrzDate::value()` and `rawLines()` disclose personal data and
belong behind application access controls. Caller-owned strings, returned values,
request logs, reflection and third-party serializers remain outside this boundary.
The component performs no collection, OCR, NFC/chip verification or network call.
