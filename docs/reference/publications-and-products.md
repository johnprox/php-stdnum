# Publications And Products

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Digital object identifier syntax](#global-doi-provenance)
- [Four length-specific GS1 GTIN representations](#global-gtin-family)
- [Global Release Identifier](#global-grid-provenance)
- [GS1 element strings](#gs1-element-strings)
- [GS1 Global Location Number](#global-gln-provenance)
- [GS1 GTIN-12](#global-gtin12-provenance)
- [GS1 GTIN-13](#global-gtin13-provenance)
- [GS1 GTIN-14](#global-gtin14-provenance)
- [GS1 GTIN-8](#global-gtin8-provenance)
- [GS1 Serial Shipping Container Code](#global-sscc-provenance)
- [ISBN-10](#global-isbn10-provenance)
- [International Standard Audiovisual Number](#global-isan-provenance)
- [International Standard Identifier for Libraries and Related Organizations](#global-isil-provenance)
- [International Standard Name Identifier](#global-isni-provenance)
- [International Standard Recording Code](#global-isrc-provenance)
- [International Standard Serial Number (ISSN)](#global-issn-provenance)
- [ISAN version identifier](#global-visan-provenance)
- [ISBN-13](#global-isbn13-provenance)
- [ISWC musical-work identity and source](#global-iswc-provenance)
- [One International Standard Music Number, two representations](#global-ismn-provenance)
- [Open Researcher and Contributor ID](#global-orcid-provenance)
- [Research Organization Registry identifier](#global-ror-provenance)

<a id="global-doi-provenance"></a>

## Digital object identifier syntax

`global.doi` · `Stdnum\Global\Doi`

| Rule or decision | Citation and exact scope | Grade |
| --- | --- | --- |
| Graphic sequence, first solidus, unlimited standard length, opacity | ISO26324:2025 §4.1.1, public sample numbered p4; Handbook pp37–38/body 4.3.1 | SOURCED |
| Numeric directory; optional multi-component registrant; exactly 10 requires registrant | Handbook p38/body 4.3.2; protected ISO prefix clause unread | SOURCED to Foundation |
| Nonempty suffix interpretation | Prefix/suffix component structure; no independently verified numerical minimum in available source | CORROBORATED; open rejection risk |
| ASCII-only equivalence; no normalization | ISO public §4.1.1; Handbook pp38–39/body 4.3.4 | SOURCED |
| No mandatory generic checksum | Handbook p39/body 4.3.5 | SOURCED |
| UTF-8, separate component encoding and one decode | Handbook p41/body 4.6–4.7; p41 hash illustration | SOURCED |
| Exact HTTPS input subset, unsupported other representations, lowercase canonical text, full mask and 128-byte bound | Explicit library policies, not universal source requirements | Library policy |
| Graphic classification 17.0 | Unicode 17 §2.4.1/table 2-3 and pinned UCD; undated ISO10646 normative reference not fully acquired | SOURCED data; future-version limit |
| Object facet, no object/holder inference | ISO scope/§4.1.1; Handbook p11 opacity and p37 assignment principles | SOURCED |
| Fixed-prefix/suffix local 16-draw Faker | Library lexical policy; `10.1000` occurs only as illustrative context | LEXICAL_ONLY; no allocation grade |
| Acceptance of unallocated prefixes/directories/suffixes without existence check | Deliberate syntax-only boundary; no exhaustive allocation source used | UNSOURCED acceptance residual |

The six official structural illustrations exercise the rejecting rules on
competent published examples, satisfying the available specimen route of issued-example.
They are not a complete issued-population reality corpus and do not establish
absence of false negatives. Unseen historical assignments, current/future allocation,
nonempty-suffix interpretation and future Unicode updates remain explicit risks.
No live resolution or registration request is permitted in this contract, and
none is made. Crossref-only restrictions, online metadata/resolution, DOI-scheme
and URN parsing, shortDOI and registration are unimplemented. Use the
[explicit ISBN-A projection](../guide/global-relationships.md#books-scores-and-serials)
when interpreting a DOI in that profile. Ordinary parsing keeps the suffix opaque.

[ISO 26324:2025](https://www.iso.org/standard/88862.html), *Information and
documentation — Digital object identifier system*, edition 3/March 2025, replaces
2022. The catalogue gives publication 2025-03-13 and 17 numbered pages.
The public [ten-page sample](https://cdn.standards.iteh.ai/samples/88862/2f0b9b8bdcf04d88b86a193a164d1356/ISO-26324-2025.pdf)
contains the cover/preliminaries and numbered pages 1–4, ending during §4.1.1.
Its source-identity sentence states: “A DOI name shall consist of an ordered
sequence of code points of the Graphic type, as specified in ISO/IEC 10646.”
The sample verifies Graphic types, no defined maximum length, opacity and
ASCII-only equivalence without normalization. Protected §4.1.2, §4.1.3,
§4.2 and annexes were not acquired or verified. Direct anonymous catalogue/sample
HTTP returned 403; the public web reader could read the catalogue and sample.
No digest is asserted for unavailable local sample bytes.

The DOI Foundation is the identifier system's registration authority. Its
[DOI Handbook, September 2025](https://www.doi.org/doi-handbook/DOIHandbook_2025.pdf)
is the competent implementation source for the unavailable ISO clauses.
It identifies the subject: “The syntax of the DOI name is standardized as part
of ISO 26324.” Printed pages 37–41 cover Unicode, syntax, prefix/suffix,
equivalence, check digits, representations, UTF-8 and percent encoding.
The downloaded PDF is 2,109,394 bytes, 103 physical pages, SHA256
`1f6c73c12890a8bef8f30d06a7fe1de90723318e796bfff68d4a64759b4ddcf3`.
Its contents page calls this chapter 3, while the body labels it chapter 4;
references here use **printed page plus body section**, avoiding invented
consistency. The PDF says CC BY-ND; it remains an unchanged external source,
not a vendored or altered document. Minimal identifier examples are factual
syntax illustrations, not assigned-object observations.

The supplied [HTML Handbook](https://www.doi.org/doi-handbook/html/) returned an
HTML shell saying the handbook was being set up. It supplied no loaded normative
body in the HTTP/web-reader captures; the PDF supplies the actual text. Its
footer still links the 2022 ISO catalogue, which does not change the current
catalogue's edition. Its footer's website licence is not substituted for the
PDF's own licence.

[Crossref's constructing guidance](https://www.crossref.org/documentation/member-setup/constructing-your-dois)
provides narrower ASCII registration restrictions and operational advice. Its
claim that those rules are shared by agencies conflicts with the broader ISO and
Foundation Graphic syntax and its own acknowledged pre-2008 exceptions. They are
not used as universal rejection rules. Retrieved metadata has git-last-modified
2026-11-02 and og-updated 2024-02-05; neither is presented as a normative edition.
No Crossref example/source code is an independent universal grammar oracle.

The [Unicode 17.0 core specification, §2.4.1 table 2-3](https://www.unicode.org/versions/Unicode17.0.0/core-spec/chapter-2/)
defines Graphic as `L/M/N/P/S/Zs`; `Cf/Zl/Zp` are Format, not Graphic. Production
classification is derived from official [UnicodeData 17.0](https://www.unicode.org/Public/17.0.0/ucd/UnicodeData.txt).
An independent builder instead parses [DerivedGeneralCategory 17.0](https://www.unicode.org/Public/17.0.0/ucd/extracted/DerivedGeneralCategory.txt),
SHA256 `d62e5bab70ca74f099343f71224fa051cb1fdd61a1ab45c0488c44cfc0b6102e`.
All 1,114,112 code points have an independent expected bit; 159,629 are Graphic.
Pinned Unicode 17.0 avoids host-PCRE version-dependent rejection of newly assigned
letters and symbols. Future additions need an explicit data refresh. Unicode's
[data licence](https://www.unicode.org/license.txt) applies to derived data.

Handbook p38/body 4.3.2 gives an ASCII decimal directory indicator, optional
registrant code separated by a full stop, and numeric registrant segments
separated by further full stops. Its hypothetical `10.500.100` is not a hierarchical
identity or proof of allocation. Directory indicator exactly `10` requires a
registrant. It explicitly states that “other directory indicators may be used in
the future”. This passage was rechecked on 13 November 2026 against the same PDF
and digest at printed p38/body 4.3.2 (the front contents labels DOI Prefix §3.3.1).
Other numeric directory indicators are therefore admitted as syntax, without asserting current
allocation or registration. There is no fixed `10.` restriction, fixed registrant
width or current-allocation whitelist. Leading zero components are retained as
opaque strings.

<a id="global-gtin-family"></a>

## Four length-specific GS1 GTIN representations

The four type-specific records are [GTIN-8](publications-and-products.md#global-gtin8-provenance),
[GTIN-12](publications-and-products.md#global-gtin12-provenance), [GTIN-13](publications-and-products.md#global-gtin13-provenance)
and [GTIN-14](publications-and-products.md#global-gtin14-provenance). They separately record enforced
rules, generation domains and neighbouring contracts. See the [explicit width,
grouping and publication conversions](../guide/global-relationships.md). RCN
allocation, Digital Link parsing and barcode rendering are outside the scalar
parsers. Numeric detection matches alone cannot establish the issuing system.

[GS1 General Specifications 26.0.0][source-1],
GS1 AISBL, release 26.0, Ratified January 2026, is the citation of record. The
[archive][source-2] lists 26.0.0 as current;
the [catalogue](https://ref.gs1.org/standards/) dates it 27 January 2026. The actual
public 579-page PDF was obtained; its metadata names GS1, creation 23 January and
modification 27 January 2026. The relevant bounded sections were read; no claim is
made to reading unrelated barcode specifications. The standard and larger
acquisition/extraction evidence stay outside Git.

Section 1.3.1, page 35, explicitly names the identifier and its four forms:
“GTINs are numeric strings that are available in four formats GTIN-8, GTIN-12,
GTIN-13, or GTIN-14”. Tables 1-8/1-9 (pages 35–36) establish widths, final decimal
control and fourteen-character zero filler; section 7.9.1/table 7-8 (page 544)
establishes alternating 3/1 weights, rightmost body weight 3 and complement to a
multiple of ten. These formation facts are **SOURCED**. Outer-whitespace tolerance,
masking and accepting only one declared width are explicit library API policies.

The [GS1 retail implementation guideline](https://ref.gs1.org/guidelines/2d-in-retail/),
release 1.1.0, Ratified December 2025, section 4.3/table 4-2, supplies the three
published native examples and their fourteen-character representations. Its UPC-E
example is a compressed GTIN-12 representation. General Specifications section
7.10 (pages 549–550) independently confirms that UPC-E requires expansion by
barcode/application software. Use `Gtin12::tryFromUpcE()` for explicit expansion
of eight printed digits. Ordinary parsing still requires the declared width. The current [GS1 Romania calculator documentation](https://gs1.ro/calculator-cifra-control)
independently states rightmost-body weight 3. The requested
[English URL](https://www.gs1.ro/en/check-digit-calculator) failed the web reader,
but direct public HTTP succeeded after a redirect to the bare GS1 Romania host;
its actual English calculator was read too. [GS1's EDI explanation](https://support.gs1.org/support/solutions/articles/43000734355-what-is-the-required-format-of-gtin-in-gs1-edi-standards-),
modified 2 September 2024, distinguishes fixed fourteen-character XML from
variable EANCOM context. The parser never generalises EANCOM suppression to native
GTIN-12 storage.

<a id="global-grid-provenance"></a>

## Global Release Identifier

`global.grid` · `Stdnum\Global\Grid`

**Encoded fields.** `issuerCode(): string` preserves the five characters after A1. `releaseNumber(): string` returns the next ten. [IFPI GRid 2.2 §5][source-3] states “A GRid consists of 18 characters” and distinguishes “Issuer Code element (5 characters)” and “Release Number element (10 characters)”. `checkCharacter(): string` returns the “Check Character element” in position 18. Actual assignment or ownership needs separate evidence.

**PARTIAL.** IFPI’s GRid identifies a release, an abstract bundle of digital resources compiled for distribution. The Object facet describes that bundle. Different encodings or commercial products can carry the same release. ISRC identifies a recording, ISWC a musical work, ISAN an audiovisual work and ISNI a public identity. IFPI’s site links the 2007 v2.1 standard and a second document whose cover names Standard v2.2, last reviewed May 2022. Both prescribe the same formation and control. [IFPI registration authority](https://www.ifpi.org/resource/grid/), [v2.1](https://www.ifpi.org/wp-content/uploads/2020/08/GRid_Standard_v2_1.pdf), [v2.2 §§4–7, Annexes C/D][source-3].

- **Identity and fields.** **SOURCED.** Section 5 introduces the layout with “A GRid consists of 18 characters” and specifies “The GRid Identification Scheme shall be ‘A1’.” Five base-36 positions identify the issuer, ten the release, and one carries the control. The IFPI handbook §6 makes letter case insignificant. Preserve all zeros and canonicalize ASCII letters to uppercase. Annex D permits I and O even when individual issuers avoid them. Excluding either would lose permitted issuer, release and check characters. [IFPI handbook §6](https://www.ifpi.org/wp-content/uploads/2020/08/GRid_Handbook_V2_0_final.pdf).

- **Presentation.** **SOURCED.** In compact interchange the four fields are concatenated. Visual forms use three ASCII hyphens at the field boundaries. Section 6 illustrates the GRID namespace followed by a colon. Accept a bare or labelled code and apply ASCII case folding to input. Unstructured punctuation and whitespace fail. The explicit printed format includes the namespace. [IFPI §§5–6][source-3].

- **Final character.** **SOURCED.** Section 5.5 requires ISO 7064 MOD 37,36 over all preceding characters, with digits valued 0–9 and letters A–Z valued 10–35. Section 5.1 and Annex C supply a worked M control. Independent vectors exercise numeric and alphabetic controls, both ends of the alphabet and each field position. A passing control demonstrates transcription consistency only. [IFPI §5.5 and Annex C][source-3].

- **Allocation.** **UNSOURCED** for an offline issuer allocation list, registered releases and a reserved generator domain. A correctly controlled identifier can be unassigned or refer to a different release. IFPI assigns issuer codes through an application and issuers allocate release numbers. Rights and ownership cannot be inferred from the identifier. [IFPI authority](https://www.ifpi.org/resource/grid/).

The public release identifier uses ordinary string, JSON and storage contracts. The official worked specimen anchors the arithmetic. Synthetic boundary fixtures carry no assertion of registration. Python’s `grid` is a partial identity match.

The Faker fixes the A1 scheme and the five-character issuer code 2425G from the authority’s §5.1 illustration. It draws the ten release positions from the full 0–9, A–Z alphabet and constructs the ISO 7064 MOD 37,36 character over the 17-character body. The sample issuer prefix places no release in an allocated, fictional or reserved catalogue.

<a id="gs1-element-strings"></a>

## Parsing and encoding GS1 element strings

`Stdnum\Gs1\ElementString` parses and encodes an ordered sequence of AI/field pairs. An AI identifies a field in a carrier. It does not identify the complete carrier as one scalar number. The public object therefore has no scalar Registry, detection, Faker, ORM, serializer or framework registration. [Usage and representations](product-examples.md#structured-element-strings)

**Edition and evidence.**

The [GS1 General Specifications 26.0.0][source-1] (January 2026, 579 pages) name and describe the fields in §§3.2–3.9. For example §3.9.7 names the “International Bank Account Number (IBAN): AI (8007)” and links it to ISO 13616. Table 3-1 specifies its variable field. Section 4.13 covers item-level relationships, §5.4.4.3 the GS1-128 capacity and §7.8 the transmitted element boundaries. The private PDF has SHA-256 `d32eae37039bdce4931714d6eae73fd682d060c692edecc23620233b0733efe6`. Its GS1 publication rights are separate from the dictionary licence. Later change notices (including 25-306 for AI 03 and 25-423 for healthcare) belong to subsequent editions. [GS1 change notices](https://ref.gs1.org/standards/genspecs/gscn/)

The official [Barcode Syntax Dictionary dated 2026-01-27](https://github.com/gs1/gs1-syntax-dictionary/tree/2026-01-27) has SHA-256 `6461ece7c03420fb27a3f18163ef9a08694aa4bb2491dea25f63bcdf22451a99`. The distribution includes its exact text, its Apache-2.0 licence and the attributed derivative table. Run `python3 bin/generate-gs1.py --check` offline. The builder pins the input digest, expands inclusive ranges and preserves component order, optionality, widths, linters and item associations. The runtime needs only the generated table. Check the independent field summary with `python3 tests/Gs1/compare-specification.py /path/to/26.0.0.pdf`. [Licence and attribution](../../NOTICE.md)

**Qualification boundary.**

| Scope | Coverage in this edition |
| --- | --- |
| Recognition | 224 dictionary definitions expand to 541 explicit AI strings. Sixty definitions are ranges, including 59 measurement/monetary ranges and the 91–99 internal range. Other numbered series, such as 7030–7039, appear as individual definitions. There are 337 predefined-length AIs. |
| Structural | All 541 participate in prefix recognition, component boundaries, length checks, N/X/Y/Z character repertoires and wire conversion, subject to the representation limits below. This level permits structurally valid data with an incorrect check digit or a missing semantic qualifier. |
| Qualified | 537 AIs can pass the supported offline checks. Of these, 116 have an applied field-level linter or a checked embedded IMEI. For the other 421 the pinned dictionary specifies no field linter and only field grammar and applicable item-local relationships are checked. The remaining four AIs have a mandatory unsupported linter and cannot pass this mode. |
| Item context | Qualified checks enforce `ex` rules among the elements supplied, including family wildcards and the exemption for the same AI. Repeated occurrences on one item must carry identical values. An absent required companion can occur in a different carrier. Complete-item `req` checks require all carriers and remain outside this single-carrier API. Neither mode certifies complete application conformance. |

The original 22 supported dictionary linters are `csum`, `gcppos1`, `gcppos2`, `yymmd0`, `yymmdd`, `yyyymmdd`, `hh`, `mi`, `ss`, `hhmi`, `zero`, `nonzero`, `nozeroprefix`, `yesno`, `winding`, `iso5218`, `hyphen`, `pieceoftotal`, `pcenc`, `latitude`, `longitude` and `posinseqslash`. The eight checks below bring the supported count to 30 of 34. The GCP checks verify the four-digit minimum numeric prefix at the specified offset. Prefix licensing and allocation require an external authority. Percent escapes remain encoded. Measurement AIs preserve their full suffix (the implied decimal position) and the unscaled decimal digits. Qualified calendar checks use the leap cycle of the 2026 edition’s §7.12 window for two-digit years. The `yymmd0` fields admit an unspecified day when month and year are valid. Neither mode infers regulated healthcare context, returns an inferred birth date, checks lifecycle chronology, or authenticates a digital signature. [Dictionary syntax tests](https://ref.gs1.org/tools/gs1-barcode-syntax-resource/syntax-tests/)

AI 8030 carries the ISO/IEC 20248 DigSig. Section 3.9.19 specifies base64url and Table 7-22 note 1 permits removable padding. The January 2026 Digital Signatures Technical Implementation Guideline gives the binary-to-base64url mapping on p. 33 and in Appendix A.1. Accordingly, both modes accept one or two trailing `=` only when the field completes a four-character encoded quantum. They preserve the existing unpadded Z repertoire and the transmitted bytes. RFC 4648 §3.5 leaves rejection of nonzero unused pad bits optional. The field checker accepts these spellings and does no decoding or signature verification. The pinned C engine tests divisibility by three, accepts `a==` and rejects `YQ==`. PHP rejects the first with `InvalidFormat` and accepts the second. [GS1 Digital Signatures 1.1.0](https://ref.gs1.org/guidelines/digital-signatures/1.1.0/) · [RFC 4648 §§3.5, 4–5, 10](https://www.rfc-editor.org/rfc/rfc4648) · [C linter](https://github.com/gs1/gs1-syntax-dictionary/blob/2026-01-27/src/lint_cset64.c)

After exact embedded width and alphabet checks, AI 00 delegates to SSCC, 01/02/03 and the first component of 8006/8026 to GTIN-14, and 410–417 to GLN. Shorter retail keys require their 14-position representation. Other GS1 keys use the specified component checksum without borrowing another key’s identity. Sections 3.9.20–21 name the 15-digit device IMEI and second IMEI on the label. Those two fields delegate to the checked display IMEI. The C engine enforces their dictionary shape and accepts a 15-digit IMEI with the wrong control. PHP returns `InvalidChecksum`. The SIM fields 8042/8043 have dictionary digit-repertoire and width checks. The GS1 field descriptions alone do not establish that every EID/ICCID scalar rejection applies. [GTIN provenance](publications-and-products.md#global-gtin14-provenance) · [GLN](publications-and-products.md#global-gln-provenance) · [SSCC](publications-and-products.md#global-sscc-provenance) · [IMEI](international.md#global-imei-provenance)

The vectors and independent references qualify offline structure. They cannot prove issuance, ownership, clinical suitability, issuer acceptance of every possible value, or the completeness of the data on a physical item. Package resource budgets and the parenthesized spelling further limit representable messages. [Public contract and example](product-examples.md#structured-element-strings)

**Qualified field semantics.**

The two field-local checks added two AIs to the former 495 eligible AIs. The four catalog checks added 38 more, and the two model checks brought in 8013 and 8014, for 537. Padding is a representation correction for an already recognized AI and adds no entry to that count.

All section and table numbers below refer to General Specifications 26.0.0. The comparison loads the stock 1.3.0 C engine with the January 27 dictionary explicitly. The engine supplies differential evidence. The definitions, examples and arithmetic come from the identified field specifications. No C production code is distributed. [GS1 General Specifications][source-1] · [Pinned engine and tests](https://github.com/gs1/gs1-syntax-engine/tree/1.3.0/src/c-lib/syntax) · [Reproducible reference comparison](../../tests/Gs1/compare-engine.py)

- **`importeridx`.** 7040. §3.8.18 assigns the **fourth** character of AI 7040 to the importer, after the two-character UIC and Extension 1. Both engines accept exactly 64 characters there, A–Z, a–z, 0–9, hyphen and underscore. Underscore means inapplicable. The first three positions retain their separate dictionary repertoires.

- **`mediatype`.** 7241. §3.8.23 Tables 3-11/12 assign 01–10 and allow 80–99 for local/national use. Both engines accept these 30 of the 100 two-digit fields. A local-use value carries no evidence of a particular assignment.

- **`iso4217`.** 3910–3919, 3930–3939. §§3.6.7, 3.6.9 put a three-digit ISO 4217 currency or funds code before 1–15 amount digits. Preserve leading zeros and the AI decimal-position suffix. The January SIX list has 178 distinct numeric codes including XTS 963 and XXX 999. Historical BGN 975 moved to List Three on 1 January. The C engine admits 179. Bulgaria's parallel cash circulation through 31 January does not place 975 in the dated current list. [SIX code lists](https://www.six-group.com/en/products-services/financial-information/market-reference-data/data-standards.html) · [Amendment 180](https://www.six-group.com/dam/download/financial-information/data-center/iso-currrency/amendments/dl-currency-iso-amendment-180.pdf).

- **`iso3166`.** 421–426. §§3.7.14–19 require an officially assigned three-digit country code. Check just the country prefix of 421, the single country of 422/424/426 and each of up to five positions of 423/425. All 249 assignments, including 004 and 158, agree with C. Unassigned, withdrawn and aggregate codes fail.

- **`iso3166999`.** 7030–7039. §3.8.17 permits an assigned numeric processor country followed by its approval reference, or sentinel 999 followed by a 13-digit GLN. PHP checks the entire GLN using the existing scalar, including its control digit. C checks the first component but accepts malformed second components after 999. [GLN provenance](publications-and-products.md#global-gln-provenance).

- **`iso3166alpha2`.** 4307, 4317. §§3.7.28, 3.7.38 require an assigned uppercase pair for destination and return countries. Both engines accept 249 of 676 uppercase pairs. EU is exceptionally reserved and XK is user-assigned. Both fall outside this population. The public jurisdiction enum has its own independent policy. [ISO code categories](https://www.iso.org/iso-3166-country-codes.html).

- **`csumalpha`.** 8013, 8014. §§1.2.3.3, 3.9.13–14 require a numeric company prefix of at least four digits, a nonempty model/grouping reference, and two check characters within 25 positions. §7.9.5 assigns character values and right-relative prime weights. Reduce the sum modulo 1021 and encode its quotient and remainder on division by 32 with Table 7-19. Figure 7-15 yields 24521, residue 17 and pair 2K. C accepts the prefix-only body of `12349Z`. PHP enforces the required reference. Licensed prefix length and medical-device application/marking context require external evidence.

- **`hasnondigit`.** 8014. §3.9.14 requires a nondigit in the HIDRI/MUDI grouping reference. The numeric prefix cannot satisfy that condition. The two check characters never count. C accepts a digits-only body with a valid alphabetic pair. AI 8013 allows an all-numeric model reference.

The offline catalog joins the assigned ISO 3166-1 alpha-2 and numeric pairs from OMG LCC 1.2. All 249 pairs agree with the ISO columns in UNCTAD’s country transcode (PDF metadata dated 17 October 2024). The UN M49 cross-check covers 248 and explains its separate treatment of Taiwan (TW, 158). The dated OMG ontology, ISO edition confirmation and exhaustive agreement with the pinned January reference establish the edition bridge. The January 1 SIX Current Currency & Funds XML supplies the currency elements in effect on January 27. Its dated XML is preserved verbatim in the January iso4217 distribution. The later SIX current list has the same numeric membership. Amendment 180 and the historical list independently establish the withdrawal. The builder pins both originals by SHA-256 and verifies unique populations before emitting the constants. Reproduce with `python3 tests/Gs1/reproduce-iso-codes.py country.rdf currency.xml --check`; `compare-engine.py --catalogs-only` also exercises every triple and uppercase pair. Country use observes the ontology's MIT attribution. ISO permits use of its code elements. ISO/SIX publications, GS1 General Specifications and the Digital Signatures Guideline retain their separate rights. [January XML archive](https://pypi.org/project/iso4217/1.15.20260101/#files) · [Builder and source digests](../../tests/Gs1/reproduce-iso-codes.py) · [Source links and notices](../../NOTICE.md#gs1-application-identifier-syntax) · [UNCTAD transcode](https://unctadstat.unctad.org/EN/Classifications/DimCountries_Transcode_Iso3166-1_UnctadStat.pdf) · [UN M49 and Taiwan](https://unstats.un.org/unsd/methodology/m49/)

**Remaining mandatory field checks.**

These four AIs remain available in Structural mode. Qualified callers receive `UnsupportedIdentifierClass` on a structurally valid field. Each eventual field check fits the present API. No subsequent implementation session is scheduled.

- **`packagetype` · 7041.** §3.8.19 requires UN/CEFACT Recommendation 21 Annex V **and** the applicable GS1 package extensions. C has 431 entries, accepts BX, 200, APE and BGE, and refuses 08. The GS1 Germany EANCOM list includes 08 among temporary codes in a different field. A lexical match or an EANCOM example cannot substitute for the GS1 AI catalog. No scalar provides it. Identify the immutable January package-code union, reconcile Recommendation 21 revision and GS1 Navigator extensions, verify code redistribution terms and validate independent extension and near-miss specimens. Medium effort to build and compare the catalog. [UNECE Recommendation 21](https://unece.org/trade/documents/2021/06/uncefact-rec21) · [GS1 PackageTypeCode](https://navigator.gs1.org/edi/codelist-details?name=PackageTypeCode) · [EANCOM 7065](https://www.publikationen.gs1-germany.de/Complete/eancom_v9.3/profiles/codes/en/html/im146.htm).

- **`iban` · 8007.** §§2.6.6, 3.9.7 identify the ISO 13616 electronic IBAN, maximum 34. Two uppercase country letters and two decimal check positions precede the registered national BBAN. MOD97 remainder must be 1. National `a` and `c` positions have different case rules. SWIFT release 101 (December 2025) makes the eight-position Brazilian bank code numeric. Release 103 and the scalar allow alphanumerics there. C accepts a short checksum-valid German field, rejects XK and lowercase in Swiss `c` positions. The scalar also normalizes lowercase in British uppercase-only bank positions. Reconcile all release 101 profiles by country, width, character class and case against a reproducible permitted source and independent specimens. Qualify reuse of MOD97 and any exactly matching national profile without applying scalar presentation normalization. Medium effort. Use factual profiles under applicable terms and keep the separately licensed publications private. [ISO 13616-1:2020 preview](https://cdn.standards.iteh.ai/samples/81090/ab77d634b898429f99ee4b13ab8ffe8a/ISO-13616-1-2020.pdf) · [SWIFT release 101](https://www.swift.com/sites/default/files/files/iban-registry-v101.pdf) · [Scalar scope](banking-and-securities.md#global-iban-provenance).

- **`couponcode` · 8110.** §3.9.24 refers to the North American paper coupon. JICC/GS1 US R2.0 §§5.2–5.3 define length-indicated company, savings and purchase fields, offer and family fields, and dependent optional purchase, date, serial and retailer groups. The upstream source supplies 389 unit cases. The independent comparison exercised a minimal field and its truncation. No existing scalar parses these interdependent groups. Independently derive full boundary and negative vectors for every indicator, optional-group order and dependencies, reserved values and date relationships. High effort even with the published examples. A factual implementation can use the guideline privately under its own terms. [R2.0 paper-coupon guideline](https://www.gs1us.org/content/dam/gs1us/documents/industries-insights/standards/North-American-Coupon-Application-Guideline-Using-GS1-DataBar.pdf).

- **`couponposoffer` · 8112.** §§2.6.3.7, 3.9.26 identify a positive-offer-file reference with its own specification. C accepts format 0/1, a length-prefixed 6–12 digit funder, six offer digits and a length-prefixed 6–15 digit serial. It consumes the entire field. The upstream source supplies 71 unit cases. The independent comparison exercised both formats, truncation and trailing data. The format-specific normative rules still need separate evidence. Obtain authorized access to the dated AI (8112) Coupon Data Specifications and independent vectors for both formats, optional data and their dependencies. The association links the March 2020 v1.0 document via member access. Medium effort for local syntax, with no scalar or catalog substitute. Offer lookup and redemption belong to the external application. [Association specification listing](https://couponpros.org/universal/) · [Coupon Bureau](https://try.thecouponbureau.org/developer/api_docs).

**Item and carrier boundaries.**

Section 4.13 applies associations to the physical entity across its carriers. In a supplied message the object checks exclusions, family wildcards and consistent values for repetitions. An absent companion alone cannot establish an item violation. Table 4-5 requires both 415 and 8020 for 8007. The dictionary expresses the chain as 8007 requiring 415 and 415 requiring 8020. Either companion can be elsewhere on the item. Some retail carriers imply AI 01 from a trade-item key. A single structured message cannot establish those facts.

A future complete-item operation would need separate opt-in input identifying the entity, each carrier, inferred keys, relevant application context and whether the set is complete. That operation could combine known elements, check aggregate exclusions and prerequisites, and report indeterminate requirements on partial input. It would add a public model and new result semantics. It requires a separate architecture decision. The current parser, encoder and disclosure contracts continue to describe only their supplied message. [General Specifications §4.13][source-1]

<a id="global-gln-provenance"></a>

## GS1 Global Location Number

`global.gln` · `Stdnum\Global\Gln`

Citation of record: GS1 AISBL,
[General Specifications 26.0.0][source-1],
release 26.0, Ratified January 2026. The actual 579-page PDF is 12,175,796 bytes,
SHA256 `d32eae37039bdce4931714d6eae73fd682d060c692edecc23620233b0733efe6`.
The [archive][source-2] lists this release.
Section 1.4.1, p70 names the exact identifier: “For example, a Global Location
Number (GLN) is represented as a 13-character string, each character being a digit.”

- **GLN identity and thirteen decimal positions.** SOURCED. §§1.3.3–1.3.4/tables 1-11–1-12, pp49–54 explicitly name Global Location Number (GLN). Both location and party forms specify 13 digits, a variable company-prefix/reference partition and final control.

- **Final decimal MOD10; rightmost body weight 3, alternating 1/3 and complement to ten.** SOURCED. §7.9.1/table 7-8, p544 explicitly includes GLN; independent whole-code sums qualify all controls.

- **Party, physical/digital location purposes; no encoded subtype.** SOURCED purposes; library facet policy. §§1.3.3–1.3.4, pp49–54 and §4.5.1, pp288–289. Object is the library's broad facet, not an issuer's taxonomy or a holder claim.

- **Same digits may be GLN and GTIN-13.** SOURCED. §4.5.1.3, p289 explicitly permits equal values across these different keys; AI/data qualifiers/XML distinguish their use. No classification preference follows.

- **Variable company-prefix lengths and allocation context.** SOURCED context; allocation unchecked. §1.2.3.3, p27 describes 4–12 digits and distinguishes an individually licensed key from a company prefix. No prefix partition or licensing verdict follows from local arithmetic.

- **AIs 410–417, separate 254 location extension and Digital Link context.** SOURCED. §§3.7.5–3.7.12, pp229–231; §§1.3.3.1–1.3.4.2, pp50–54. Physical 414 and party 417 have distinct URI qualifiers. These representations are outside this bare API.

The [GS1 GLN landing page](https://www.gs1.org/standards/id-keys/gln) returned 403;
its inaccessible content supplies no rule. GS1 Ireland's
[calculator page](https://www.gs1ie.org/tools-services/tools/check-digit-calculator/)
is supporting evidence, not a prefix allocation service. The primary standard
and published illustrative specimens carry the rejecting grammar/control rules.
The source fixture attributes individual values separately from constructions.
There is no exhaustive issued GLN corpus or live registry test; this remains
an explicit open issued-example risk, without a no-false-negative claim.

Faker draws twelve independent decimal positions then the sourced control,
using exactly 12 shared-mulberry32 draws. Seed normalization/global MT behavior
and ignored now match existing policy; there is no retry or lookup.
Quality is CONTROL_CONSTRAINED, not an assertion of licensed formation.
No source authorizes arbitrary prefix allocation: sampling is only a local
mathematical test constructor, and allocation remains unchecked. No issuance,
nonassignment, reservation, uniqueness, existing party/location, ownership,
authorization or holder association follows; generated text may collide with
assigned GLNs. The all 10^12 checksum-compatible bodies remain admissible,
including zeroes; the unallocated fraction is unknown. This deliberate broad
acceptance and its false-positive cost are also recorded in Registry\Provenance.

GLN extension components, payment-slip references, EPC/SGLN/PGLN, AI strings,
Digital Link parsing, licensing, registers and barcode rendering are separate
contracts. Minimal attributed numeric facts do not relicense GS1's standard.

<a id="global-gtin12-provenance"></a>

## GS1 GTIN-12

`global.gtin12` · `Stdnum\Global\Gtin12`

Exactly 12 ASCII decimal digits and the final GS1 MOD10 control; significant zeroes preserved. Prefix allocation and product registration are outside this structural contract.

**Generation.** 11 successive local 0..9 digit draws and final GS1 MOD10 control; no allocated prefix domain.

- **Identifier, width 12, decimal body/final control, Product purpose.** SOURCED. GS1 AISBL [General Specifications 26.0.0][source-1], Ratified January 2026, §1.3.1/tables 1-8/1-9, pages 35–36, names “GTIN-12”; family quotation/acquisition in Four length-specific GS1 GTIN representations.

- **Alternating 3/1 with rightmost body weight 3; final decimal complement modulo 10.** SOURCED. Same standard §7.9.1/table 7-8, page 544; all four widths explicitly share the calculation. Current [GS1 Romania documentation](https://www.gs1.ro/en/check-digit-calculator) independently states the orientation.

Input bounds, outer whitespace tolerance, masking and declared-width selection
are library API policies. Sampling distribution is local construction policy;
these choices assert no issuer formation or allocation rights.

Independent Python whole-code sums and brute-force controls freeze vectors before
production, including every control digit, positional weights, all zeroes,
special-prefix shapes and seeds 0..1999 plus signed/extreme seeds. Published
numeric illustrations remain attributed separately. One small FDA GUDID
observation is retained only as a fourteen-character real-product reference;
there is no exhaustive issued corpus for every width or allocation period.
The missing universal reality test is an open issued-example limit, with no assertion
of zero false negatives. No generated value was submitted to any authority.

Allocation/prefix membership, licensing, product existence, actual ownership,
manufacturer, country of manufacture, category, barcode-symbol validity and
commercial availability are unverified. Current tables cannot prove historical
allocation invalidity, so none rejects structural input. This accepts RCN,
store-internal, demonstration, reserved, historical and reallocated shapes when
the arithmetic fits, at the cost of false positives against assigned GTINs.
Those are deliberate structural acceptance, not universal GS1 conformance.

Use `Gtin12::tryFromUpcE()` for an eight-digit UPC-E symbol.
Only compressible keys have a `toUpcE()` representation.
See [explicit GTIN conversions](../guide/global-relationships.md#trade-items).
RCNs have separate allocation and application rules. The scalar parser leaves
company prefixes, other GS1 keys, AI(01), XML/EANCOM, Digital Link and barcode
syntax to their own contracts. Minimal attributed facts do not relicense GS1's
protected standard or third-party data.

<a id="global-gtin13-provenance"></a>

## GS1 GTIN-13

`global.gtin13` · `Stdnum\Global\Gtin13`

Exactly 13 ASCII decimal digits and the final GS1 MOD10 control; significant zeroes preserved. Prefix allocation and product registration are outside this structural contract.

**Generation.** 12 successive local 0..9 digit draws and final GS1 MOD10 control; no allocated prefix domain.

- **Identifier, width 13, decimal body/final control, Product purpose.** SOURCED. GS1 AISBL [General Specifications 26.0.0][source-1], Ratified January 2026, §1.3.1/tables 1-8/1-9, pages 35–36, names “GTIN-13”; family quotation/acquisition in Four length-specific GS1 GTIN representations.

- **Alternating 3/1 with rightmost body weight 3; final decimal complement modulo 10.** SOURCED. Same standard §7.9.1/table 7-8, page 544; all four widths explicitly share the calculation. Current [GS1 Romania documentation](https://www.gs1.ro/en/check-digit-calculator) independently states the orientation.

Input bounds, outer whitespace tolerance, masking and declared-width selection
are library API policies. Sampling distribution is local construction policy;
these choices assert no issuer formation or allocation rights.

Independent Python whole-code sums and brute-force controls freeze vectors before
production, including every control digit, positional weights, all zeroes,
special-prefix shapes and seeds 0..1999 plus signed/extreme seeds. Published
numeric illustrations remain attributed separately. One small FDA GUDID
observation is retained only as a fourteen-character real-product reference;
there is no exhaustive issued corpus for every width or allocation period.
The missing universal reality test is an open issued-example limit, with no assertion
of zero false negatives. No generated value was submitted to any authority.

Allocation/prefix membership, licensing, product existence, actual ownership,
manufacturer, country of manufacture, category, barcode-symbol validity and
commercial availability are unverified. Current tables cannot prove historical
allocation invalidity, so none rejects structural input. This accepts RCN,
store-internal, demonstration, reserved, historical and reallocated shapes when
the arithmetic fits, at the cost of false positives against assigned GTINs.
Those are deliberate structural acceptance, not universal GS1 conformance.

Use the [publication methods](../guide/global-relationships.md#books-scores-and-serials)
for the applicable ISBN, ISSN or ISMN prefix.
See [explicit GTIN conversions](../guide/global-relationships.md#trade-items).
RCNs have separate allocation and application rules. The scalar parser leaves
company prefixes, other GS1 keys, AI(01), XML/EANCOM, Digital Link and barcode
syntax to their own contracts. Minimal attributed facts do not relicense GS1's
protected standard or third-party data.

<a id="global-gtin14-provenance"></a>

## GS1 GTIN-14

`global.gtin14` · `Stdnum\Global\Gtin14`

- **Identifier, width 14, decimal body/final control, Product purpose.** SOURCED. GS1 AISBL [General Specifications 26.0.0][source-1], Ratified January 2026, §1.3.1/tables 1-8/1-9, pages 35–36, names “GTIN-14”; family quotation/acquisition in Four length-specific GS1 GTIN representations.

- **Alternating 3/1 with rightmost body weight 3; final decimal complement modulo 10.** SOURCED. Same standard §7.9.1/table 7-8, page 544; all four widths explicitly share the calculation. Current [GS1 Romania documentation](https://www.gs1.ro/en/check-digit-calculator) independently states the orientation.

- **Faker indicator 1–8 fixed-grouping shape.** SOURCED. Same standard §2.1.7.2/table 2-16/page 98. Remainder and actual contained-item relationship are unqualified.

Input bounds, outer whitespace tolerance, masking and declared-width selection
are library API policies. Sampling distribution is local construction policy;
these choices assert no issuer formation or allocation rights.

Independent Python whole-code sums and brute-force controls freeze vectors before
production, including every control digit, positional weights, all zeroes,
special-prefix shapes and seeds 0..1999 plus signed/extreme seeds. Published
numeric illustrations remain attributed separately. One small FDA GUDID
observation is retained only as a fourteen-character real-product reference;
there is no exhaustive issued corpus for every width or allocation period.
The missing universal reality test is an open issued-example limit, with no assertion
of zero false negatives. No generated value was submitted to any authority.

Allocation/prefix membership, licensing, product existence, actual ownership,
manufacturer, country of manufacture, category, barcode-symbol validity and
commercial availability are unverified. Current tables cannot prove historical
allocation invalidity, so none rejects structural input. This accepts RCN,
store-internal, demonstration, reserved, historical and reallocated shapes when
the arithmetic fits, at the cost of false positives against assigned GTINs.
Those are deliberate structural acceptance, not universal GS1 conformance.

Use the original width to interpret a zero-padded field. A grouping
indicator from 1 to 8 identifies a different trade item.
See [explicit GTIN conversions](../guide/global-relationships.md#trade-items).
RCNs have separate allocation and application rules. The scalar parser leaves
company prefixes, other GS1 keys, AI(01), XML/EANCOM, Digital Link and barcode
syntax to their own contracts. Minimal attributed facts do not relicense GS1's
protected standard or third-party data.

<a id="global-gtin8-provenance"></a>

## GS1 GTIN-8

`global.gtin8` · `Stdnum\Global\Gtin8`

Exactly 8 ASCII decimal digits and the final GS1 MOD10 control; significant zeroes preserved. Prefix allocation and product registration are outside this structural contract.

**Generation.** 7 successive local 0..9 digit draws and final GS1 MOD10 control; no allocated prefix domain.

- **Identifier, width 8, decimal body/final control, Product purpose.** SOURCED. GS1 AISBL [General Specifications 26.0.0][source-1], Ratified January 2026, §1.3.1/tables 1-8/1-9, pages 35–36, names “GTIN-8”; family quotation/acquisition in Four length-specific GS1 GTIN representations.

- **Alternating 3/1 with rightmost body weight 3; final decimal complement modulo 10.** SOURCED. Same standard §7.9.1/table 7-8, page 544; all four widths explicitly share the calculation. Current [GS1 Romania documentation](https://www.gs1.ro/en/check-digit-calculator) independently states the orientation.

Input bounds, outer whitespace tolerance, masking and declared-width selection
are library API policies. Sampling distribution is local construction policy;
these choices assert no issuer formation or allocation rights.

Independent Python whole-code sums and brute-force controls freeze vectors before
production, including every control digit, positional weights, all zeroes,
special-prefix shapes and seeds 0..1999 plus signed/extreme seeds. Published
numeric illustrations remain attributed separately. One small FDA GUDID
observation is retained only as a fourteen-character real-product reference;
there is no exhaustive issued corpus for every width or allocation period.
The missing universal reality test is an open issued-example limit, with no assertion
of zero false negatives. No generated value was submitted to any authority.

Allocation/prefix membership, licensing, product existence, actual ownership,
manufacturer, country of manufacture, category, barcode-symbol validity and
commercial availability are unverified. Current tables cannot prove historical
allocation invalidity, so none rejects structural input. This accepts RCN,
store-internal, demonstration, reserved, historical and reallocated shapes when
the arithmetic fits, at the cost of false positives against assigned GTINs.
Those are deliberate structural acceptance, not universal GS1 conformance.

Keep the scanner's symbology. An eight-digit UPC-E symbol must
be expanded as a GTIN-12 even if it also passes the GTIN-8 check.
See [explicit GTIN conversions](../guide/global-relationships.md#trade-items).
RCNs have separate allocation and application rules. The scalar parser leaves
company prefixes, other GS1 keys, AI(01), XML/EANCOM, Digital Link and barcode
syntax to their own contracts. Minimal attributed facts do not relicense GS1's
protected standard or third-party data.

<a id="global-sscc-provenance"></a>

## GS1 Serial Shipping Container Code

`global.sscc` · `Stdnum\Global\Sscc`

**Encoded fields.** `extensionDigit(): string` returns the single leading digit. The [GS1 General Specifications 26.0.0, glossary and §3.3.1][source-1] identify “The first digit within the Serial Shipping Container Code (SSCC)” and explain “The extension digit ranges from 0-9.” `checkDigit(): string` returns the GS1 check digit in position 18. Separating the company prefix and serial reference requires additional information.

Citation of record: GS1 AISBL,
[General Specifications 26.0.0][source-1],
release 26.0, Ratified January 2026;579 pages/12,175,796 bytes, SHA256
`d32eae37039bdce4931714d6eae73fd682d060c692edecc23620233b0733efe6`.
The [archive][source-2] confirms publication.

- **SSCC identity,18 decimal positions, extension/prefix/serial/control.** SOURCED. §1.3.5/table 1-13, p55; §1.3.5.1, p56 explicitly names Serial Shipping Container Code (SSCC). §3.3.1, p208 names SSCC in AI00's data field.

- **Extension 0–9 and variable prefix/serial partition.** SOURCED. §3.3.1, p208 states the extension range and the prefix owner's discretion over serial content; table 1-13/p55 and the AI00 diagram preserve all 18 digits. No narrower extension domain or fixed partition is imported from GTIN.

- **Company-prefix allocation context.** SOURCED context; allocation unchecked. §1.2.3.3, p27 gives 4–12 digits; Denmark's narrower examples do not define a global interval. Individually licensed keys cannot be reused as a GS1 Company Prefix. The parser does not infer a partition or allocation.

- **Final MOD10 with rightmost body weight 3 and alternating 1/3.** SOURCED. §7.9.1/table 7-8, p544 and worked table 7-9/p545 cover fixed-length numeric GS1 structures, including 18 positions. §3.3.1 explicitly requires this check for SSCC.

- **Logistic-unit purpose, not origin, ownership or contents.** SOURCED purpose; library facet policy. §1.3.5.1, p56 and §3.3.1, p208; Object is a library facet. SSCC does not establish the unit's origin.

- **AI00 and Digital Link/EPC representations.** SOURCED. §3.3.1, p208 and §1.3.5.1, p56 list element-string00, Digital Link `/00/` and EPC encodings. Those wrappers are not native identifiers here.

[GS1 Denmark's SSCC guidance](https://www.gs1.dk/en/gs1-standarder/sscc)
provides separately named structural illustrations and competent supporting
prefix/serial guidance: “SSCC stands for Serial Shipping Container Code and is
used to uniquely identify each individual logistic unit, such as a pallet or
parcel.” Its examples are never promoted to assignment records.
[GS1 Ireland's calculator](https://www.gs1ie.org/tools-services/tools/check-digit-calculator/)
supports the final-control context. The requested
[GS1 SSCC landing page](https://www.gs1.org/standards/id-keys/sscc) returned 403;
its inaccessible text supplies nothing. Published illustrations qualify the
rejecting grammar/control rules in this bounded test set; exhaustive issued
coverage remains an explicit open issued-example limitation. No live service is required.

Faker makes 17 consecutive decimal draws 0–9, including the extension, and appends
the sourced control. There is no licensed company-prefix partition, retry,
lookup or clock inspection. Explicit uint32 seeds preserve global MT; null or
omitted seed takes one global seed draw; now is ignored. CONTROL_CONSTRAINED
records the implemented arithmetic only. The full 10^17 mathematical body domain
is locally admissible, including zeroes; the unallocated share is unknown.
Registry\Provenance declares the resulting false-positive exposure against
assigned SSCCs. Generated values can collide with real units and establish no
assignment, nonassignment, reservation, uniqueness, licence, registration,
existence, ownership, holder association or authorization. Issuer non-reuse and
uniqueness rules need operational allocation state and are not local checks.

GSIN/GINC, GS1 Company Prefixes themselves, AI00/GS1-128, Digital Link, EPC/URN,
barcode decoding and allocation services remain separate contracts. Minimal
numeric facts and independent builders do not relicense GS1 publications.

<a id="global-isbn10-provenance"></a>

## ISBN-10

`global.isbn10` · `Stdnum\Global\Isbn10`

[Parse, convert and generate ISBN-10 and ISBN-13](publication-examples.md#international-standard-book-numbers)

ISBN-10 identifies the historical ten-position International Standard Book Number issued through December 2006. The National Library of Canada's 1984 *ISBN Users' Manual* identifies the field by name and specifies the modulus-11 rule. The Library of Congress distinguishes both ten- and thirteen-digit ISBNs in MARC 21 field 020. [International ISBN Agency](https://www.isbn-international.org/index.php/node/10) · [Canadian manual, pp. 3–4 and 7–8](https://publications.gc.ca/collections/collection_2024/bac-lac/SN3-207-1984-eng.pdf) · [MARC 21 field 020, September 2013](https://www.loc.gov/marc/bibliographic/bd020.html)

**Input and checksum.** Preserve nine ASCII body digits and a final digit or `X` (ten). The parser trims surrounding ASCII whitespace and accepts single internal hyphens or spaces between groups. A terminal lowercase `x` becomes uppercase. Multiply all ten positions by the weights 10 through 1. The sum must be divisible by 11. After the input bound, the parser checks format, length and checksum in that order. Width, significant zeros, printed separators, arithmetic and the terminal-X meaning are **SOURCED**. [US ISBN Agency, terminal X](https://www.isbn.org/faqs_general_questions) · [RFC 3187, October 2001](https://www.rfc-editor.org/rfc/rfc3187.html) · [ISBN Users' Manual, 7th ed., §5](https://www.isbn-international.org/content/isbn-users-manual/29?lang=en)

**Generation and conversion.** `fake(seed: ...)` fixes registration-group digit 0, draws eight decimal digits and computes the final control. Group 0 is an attested English-language shape. Generation does not allocate a registrant or use the clock. `toIsbn13()` adds the 978 prefix to the nine-digit body and computes a new control. There is no implicit nine-digit SBN padding. [ISBN Agency prefix notice, 29 November 2019](https://www.isbn-international.org/index.php/content/changes-united-states-isbn-prefixes) · [ISBN-13](#global-isbn13-provenance)

**Allocation limits.** All one billion arithmetic bodies are accepted with their correct check character. **UNSOURCED** (`global-isbn10-allocation-unchecked`): published specimens do not exhaust historical assignments. Parsing cannot confirm publication existence, copyright, availability or publisher ownership. The Agency requires written permission to redistribute its range data. This package provides neither that table nor authoritative display hyphenation. [ISBN range documentation](https://www.isbn-international.org/range_file_generation)

<a id="global-isan-provenance"></a>

## International Standard Audiovisual Number

`global.isan` · `Stdnum\Global\Isan`

16 ASCII hexadecimal body positions with one alphanumeric ISO MOD37,36 check character; significant zeros retained.

**Generation.** 16 consecutive inclusive 0..15 hex digit draws followed by exact ISAN control.

| Rule | Source and scope | Grade |
| --- | --- | --- |
| 12 root + 4 episode hex positions; no-episode zero field | ISO 15706-1:2023 §§4.1–4.3; User Guide §2.1 pp. 7–8 | SOURCED |
| MOD 37,36; full alphanumeric control | Agency calculation v2.0 pp. 4–5, 7; ISO §4.1 refers to unread Annex B | SOURCED |
| Grouped display, ISAN marker, case equivalence | ISO §§6.3–6.5 p. 3; User Guide §2.2 p. 9 | SOURCED |
| All arithmetic bodies accepted without assignment verification | Deliberate local boundary; complete issued allocation data was not obtained | UNSOURCED |

Official structural illustrations, including nonhex controls, and independently
constructed values exercise the rejecting rules. They are not an exhaustive
issued-population census: the remaining allocation and historical-coverage risk
is open. All `16^16` bodies remain locally admissible, including zero; the unknown
unallocated share is recorded in `Registry\Provenance`. There is no registry
existence capability, VIES route, runtime network dependency, work/title/creator,
rightsholder, copyright, registration, uniqueness or reserved-test guarantee.
V-ISAN has its separate [ISAN version identifier](publications-and-products.md#global-visan-provenance). No substantial
registry dataset or protected normative remainder is redistributed.

[ISO 15706-1:2023](https://www.iso.org/standard/83123.html), edition 2,
January 2023, is Published and replaces ISO 15706-1:2002 and its amendment.
Its title names “International Standard Audiovisual Number (ISAN)”. The public
[eleven-page ISO 2023 preview](https://cdn.standards.iteh.ai/samples/83123/b36657c3c93c49f78bc4f4092bbe4591/ISO-15706-1-2023.pdf)
exposes §§4.1–4.4 on printed p. 2 and §§6.3–6.5 on p. 3. Only that accessible preview is claimed read; the
protected remainder is neither verified nor bundled.

ISAN-IA's [Check Characters Calculation](https://isan.org/docs/isan_check_digit_calculation_v2.0.pdf),
version 2.0, 23 February 2007, pp. 4–7, explicitly covers ISAN and the version
extension. Its worked `B159-D8FA-0124-0000-K` and step table independently qualify
the exact arithmetic. The [User Guide](https://www.isan.org/docs/isan_user_guide.pdf),
version 2.4, 5 September 2016, §§2.1–2.4, pp. 7–10, supplements the current
standard; it does not supersede it. <a id="global-isil-provenance"></a>

## International Standard Identifier for Libraries and Related Organizations

`global.isil` · `Stdnum\Global\Isil`

**Encoded fields.** [ISO 15511:2019 §4.1][source-4] states “An ISIL shall consist of three components” and names “a prefix” and “a unit identifier”. `prefix(): string` returns the uppercase allocation prefix. `unitIdentifier(): string` preserves everything after the first hyphen, including local case, zeros and further hyphens. The prefix alone cannot establish that an agency assigned the unit.

The [National Library of Korea](https://www.nl.go.kr/LI/contents/L10405020000.do) identifies its “8 characters ISIL code” and “16 characters ISIL code” and labels “Organization type”, “Area code” and “Serial number” in both. The following positions count only digits after `KR-`. All three methods return `null` for other prefixes and other unit shapes. These are raw codes. No local allocation, type or current address is verified.

| Method | Six-digit unit | Fourteen-digit unit |
| --- | --- | --- |
| `koreanOrganizationTypeCode(): ?string` | 1 | 2 |
| `koreanAreaCode(): ?string` | 2–3 | 3–5 |
| `koreanSerialNumber(): ?string` | 4–6 | 12–14 |

**PARTIAL.** ISO 15511 identifies a library, museum, archive, related organization or one of its units. The Danish ISIL Registration Authority registers the agencies responsible for country and non-country prefixes. A local code can distinguish two units within the same organization. ISNI identifies a public identity, and ISAN identifies an audiovisual work. This contract uses the PublicIdentity facet for the public organizational identifier. Local validation does not establish registration or continued operation. ISO confirmed the corrected 2019 fourth edition in 2024. [ISO 15511:2019](https://www.iso.org/standard/77849.html), [Registration Allocation Agencies, archived 12 March 2026](https://web.archive.org/web/20260312025613id_/https://slks.dk/english/work-areas/libraries-and-literature/library-standards/registration-allocation-agencies).

- **Syntax and display.** **SOURCED.** ISO 15511:2019 §4.1 and HAEU specify the prefix, mandatory ASCII hyphen and nonempty unit. The allocation agency says “The hyphen-minus is a mandatory character in the ISIL string.” Two ASCII letters represent the country-prefix form. Registered non-country prefixes have one, three or four ASCII letters or digits. Standard units use ASCII letters, digits, slash, hyphen and colon. Accept the code alone or preceded by uppercase ISIL and one ASCII space as prescribed for display. Raw format omits the display label. Ordinary typography outside this repertoire fails. [ISO public preview §4.1][source-4], [HAEU non-country ISIL allocation agency](https://www.eui.eu/en/academic-units/historical-archives-of-the-european-union/services-for-users/haeu-non-national-isil-allocation-agency), [ISO 15511:2011 §§4.2–4.3][source-5].

- **Case and zeros.** **SOURCED.** Prefix matching ignores letter case. Use uppercase for the canonical prefix. Keep unit case and zeros exactly. The 2011 text used case-insensitive identity. The 2019 edition specifies that local rules govern the unit and gives different Finnish codes distinguished by case. Case variants can still identify the same organization under other national policies. Global equality folding would merge distinct Finnish codes. [ISO 15511:2019 §4.1][source-4], [2011 edition §4.1][source-5].

- **Ordinary width.** **SOURCED** for ISO's total maximum of 16 characters. **CORROBORATED** for the ordinary 11-position unit maximum. Clause 4.3 of the 2011 edition and the current Austrian registration agency specify it. The available 2019 published preview ends after §4.1. With a four-position prefix and separator, an 11-position unit consumes all 16 characters. A longer local code outside the documented exception may be refused. [ISO public preview][source-4], [ISO 15511:2011 §4.3][source-5], [OBVSG Austrian allocation rules and specimen](https://www.obvsg.at/services/isil-registrierung).

- **Korean extended form.** **SOURCED.** The National Library of Korea explicitly labels and illustrates a long ISIL with the country prefix KR followed by a 14-digit unit. Its displayed spelling occupies 17 characters including the hyphen. The agency counts the prefix and digits in its description of a 16-character code. Accept this exact Korean numeric envelope in addition to the ordinary structural form. Extending that exception to all countries or all alphabets would accept unrelated long codes. The national diagram's allocation fields remain unchecked. [National Library of Korea, short and extended forms](https://www.nl.go.kr/LI/contents/L10405020000.do).

- **Allocation and controls.** **UNSOURCED** for a global historical allocation table, locally valid unit sequence or universal control. Country prefixes take their shape from ISO 3166-1 alpha-2, and the Danish authority registers non-country prefixes. The syntax also accepts unused prefix and unit combinations. No directory query, checksum inference or normalization of internal punctuation is performed. [Danish ISIL registration authority, archived 12 March 2026](https://web.archive.org/web/20260312025613id_/https://slks.dk/english/work-areas/libraries-and-literature/library-standards/registration-allocation-agencies), [HAEU EUR allocation](https://www.eui.eu/en/academic-units/historical-archives-of-the-european-union/services-for-users/haeu-non-national-isil-allocation-agency).

Examples come from standards and assigning agencies, supplemented with independent synthetics. Raw output discloses the public organizational code. An explicit masked format is available.  A generated prefix and arbitrary unit could identify an existing institution.

The SOURCE_CONSTRAINED Faker selects the extended Korean unit. The National Library’s structure diagram names the expansion, organization type, area, reserved and serial fields. It shows expansion 0, area 011 and six reserved zeros. Its accompanying table assigns type 1 to public libraries. The Faker combines those fields with a positive three-digit serial from 001 through 999, a library sampling choice. The full output starts with KR-01011000000. A generated code can coincide with an assigned identifier. The example makes no claim for other allocation agencies. [National Library of Korea, extended structure and organization types](https://www.nl.go.kr/LI/contents/L10405020000.do)

<a id="global-isni-provenance"></a>

## International Standard Name Identifier

`global.isni` · `Stdnum\Global\Isni`

| Rule | Source and scope | Grade |
| --- | --- | --- |
| Sixteen-character structure, fifteen decimal digits, final 0–9/X; opacity | ISO 27729:2024 sections 4.1, 4.2, 4.4, actual public preview | SOURCED |
| Exact MOD 11-2 weights, remainder 1, X=10 | Same edition, complete Annex A, corrected example | SOURCED |
| Four blocks of four and ISNI marker in print | Same edition, section 4.3 | SOURCED |
| PublicIdentity purpose, including groups/fictional identities | Same edition, sections 1, 3 and Annex B; Bowker FAQ | SOURCED |
| Structural acceptance without allocation verification | Deliberate local boundary; Annex B distinguishes allocation; no registry checked | UNSOURCED |

The official Annex A illustration is arithmetic evidence, not verified assignment.
All other unit/Faker vectors are independently calculated synthetic values. No
new personal corpus, issued-organisational corpus or live existence oracle was
used; the missing issued-population test remains an explicit open risk.
The old 48 authority corpora are preserved. ISNI has no VIES route. Small official
illustrations do not establish universal issued coverage or absence of false
negatives. Independent arithmetic and test constructions are not external-library
oracles or assignment evidence.

[ISO 27729:2024](https://www.iso.org/standard/87177.html), edition 2, November
2024, is Published; publication stage 60.60 is dated 2024-11-11. The 2012 edition
and its 2013 corrigendum are withdrawn. The actual
[public preview](https://cdn.standards.iteh.ai/samples/87177/3bea4cd1719644159883964978cc57fa/ISO-27729-2024.pdf)
has ten physical pages. Section 4 and complete normative Annexes A and B are
readable on physical pages 8–10. Annexes C–E and the protected remainder were
not acquired. The title names “International standard name identifier (ISNI)”.
Section 4.1 states “An ISNI shall consist of 16 digits.” These are ISNI rules,
not rules imported from another identifier.

[ISO's authority listing](https://www.iso.org/maintenance_agencies.html) names
ISNI International Agency. The registration agency's
[Bowker FAQ](https://isni.bowker.com/faqs) independently explains public identities,
organisations, groups, fictional characters and separate pseudonymous identities.
Its [technical index](https://isni.bowker.com/technical-documentation) distinguishes
submission, matching and search services. None is called by the library.

[ORCID's own documentation](https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier)
uses the same MOD 11-2 arithmetic but a distinct assigning registry, identity system
and URI representation. ORCID has its own selector, `global.orcid`. Compact arithmetic
overlap is accepted without conferring ISNI assignment; no speculative range ban,
URI/object conversion or cross-registry lookup is added. LEI, ISRC, ISWC and
publication identifiers retain their separate registered types; there is no
implicit relationship or mapping.

The [ISSN Centre's 2021-06-21 URI notice](https://www.issn.org/newsletter_issn/new-canonical-form-for-isni-uris/)
describes `https://isni.org/isni/ID`; URI parsing is outside this native contract.
The ISNI [how-it-works](https://isni.org/page/how-isni-works),
[linked-data](https://isni.org/page/linked-data/) and
[information-licence](https://isni.org/resources/pdfs/isni-information-licence.pdf)
URLs returned HTTP 403 in this acquisition. Their contents and terms are not
claimed read or nonexistent. No substantial directory, registry metadata,
identity profiles or protected standard is redistributed. Public numeric facts
and independently implemented arithmetic do not grant bulk metadata reuse rights;
that requires separately qualified terms. Extended acquisition receipts stay
outside Git.

<a id="global-isrc-provenance"></a>

## International Standard Recording Code

`global.isrc` · `Stdnum\Global\Isrc`

**Encoded fields.** `prefixCode(): string`, `referenceYearCode(): string` and `designationCode(): string` preserve the five-character prefix, two-digit assignment year and five-digit designation. [IFPI’s ISRC Handbook, fourth edition §§3.3.2–3.3.4](https://www.ifpi.org/wp-content/uploads/2021/02/ISRC_Handbook.pdf) names “Prefix Code” and “Year of Reference” and states “The Designation Code consists of five digits”. No recording date, country of origin or rights holder follows.

The twelve ASCII characters comprise two letters and three alphanumeric characters for the prefix, two digits for the reference year and five designation digits. The parser applies the October 2026 agency membership, TC26+ restriction and two illustrative-prefix exclusions. No checksum.

**Generation.** Fixed USAAA prefix, fixed reference-year 20 and one inclusive 0..99999 designation draw padded to five digits. AAA and 20 are sampling policy, not verified allocation or an assignment date.

- **Identifier and current standard.** SOURCED. [ISO3901:2019 catalogue](https://www.iso.org/standard/64817.html), edition 3, published 12 February 2019, confirmed 4 June 2024. Public catalogue only; full restricted ISO text not acquired.

- **Recording purpose, unified prefix, exact fields, leading zeros and printed form.** SOURCED. [IFPI Handbook](https://www.ifpi.org/wp-content/uploads/2021/02/ISRC_Handbook.pdf), fourth edition 2021, §§3.1/3.3/5. Identity: “ISRC is a standard identifying code that can be used to identify sound recordings and music video recordings”.

- **ASCII grammar, case folding, agency membership and two excluded illustrative prefixes.** SOURCED. [IFPI Bulletin 2015/01](https://isrc.ifpi.org/images/downloads/Bulletin_2015-01_-_Validating_ISRC_Codes.pdf), *Validating an International Standard Recording Code*, cover 3 March 2015/revision 3, footers 5 December 2019; pp1–4 and AnnexA. Replaces earlier bulletins while retaining their allocations.

- **Current/historical agency set and TC26+.** SOURCED. [IFPI Agency Code Allocations](https://isrc.ifpi.org/images/downloads/Valid-Characters-in-the-ISRC-Prefix.pdf), internally October 2026, six pages, especially p5. No wider TC ban or guessed QX restriction.

- **QT, QN and automated VV.** SOURCED. [Bulletins index](https://isrc.ifpi.org/isrc-standard/isrc-bulletins):2024/01 dated 16 February 2024;2024/02 dated 7 June 2024;2025/01 dated 4 September 2025. The 2021 handbook predates authorized automated assignment.

- **No checksum or year/ownership inference.** SOURCED. Handbook's complete 12-character construction, §§3.3.1–3.3.4/4.5/4.6; [US agency guidance](https://usisrc.org/guidance-support/), reference year and ownership warnings.

- **Acceptance without five-character allocation, designation subrange or QX anomaly validation.** UNSOURCED acceptance policy. Reviewed IFPI handbook/bulletins/current agency list describe assignments, not a complete historical registrant or recording oracle. `global-isrc-allocation-unchecked` records the cost; no all-zero/designation ban is invented.

Reuse is limited to factual two-letter interoperability values and independently
written validation code. The bulletin expressly supports automated checks
against the current list. No agency names, territories, directory layout or
expressive descriptions are redistributed. This minimal factual code predicate
is qualified for inclusion in the MIT implementation; it is not a licence to
republish IFPI's directory, database or documents. The handbook is CC BY-ND4.0;
it is neither bundled nor adapted into MIT package material. Long acquisitions,
HTTP receipts and PDF extracts stay outside Git. No protected ISO text or
third-party implementation is copied, translated, linked or vendored.

The actual handbook p7/p13 illustrates **AA6Q72000047**; the current
[structure webpage](https://isrc.ifpi.org/isrc-standard/isrc-structure) instead
shows **AA6QZ2000047**. Both are syntax illustrations, not issued positives;
AA is absent from the current agency set. No allocated-prefix claim follows.
Official illustrations and independently constructed vectors remain distinct from
one exact label-printed code, NOMPP0206001, in the [2L8/Flukt booklet](https://www.2l.no/e-book/2L008.pdf)
(Lindberg Lyd AS,2002,p2). This is a public printed-code observation, without an
individual-track mapping, registry confirmation or verified current rights.
Neither proves exhaustive
current/historical coverage: especially QX and historical/special codes retain
an open issued-example risk. No universal absence-of-false-negatives claim.

Use the separate ISWC, ISNI and ISAN validators for compositions, public
identities and audiovisual works. An ISRC cannot determine any of those codes.
[Publication and GTIN conversions](../guide/global-relationships.md#books-scores-and-serials)
apply only to the listed publication profiles. Local ISRC acceptance establishes
no actual assignment, recording existence/title/artist, nationality/location,
rights owner, registration/status, release or copyright date, availability,
uniqueness or fictional recording. No generated value is queried. ISRC has no
VIES route, existence capability or recording-registration API.

<a id="global-issn-provenance"></a>

## International Standard Serial Number (ISSN)

`global.issn` · `Stdnum\Global\Issn`

- **ISSN identity and medium-specific continuing-resource scope.** SOURCED. [ISO 3297:2022 catalogue](https://www.iso.org/standard/84536.html), edition 7, June 2022, published 2022-06-17; catalogue/abstract only, no restricted full text acquired. It names “International standard serial number (ISSN)”.

- **Eight ASCII characters, final 0..9/X, weights 8..2 MOD11.** SOURCED. [ISSN Manual, current linked PDF](https://xwiki.issn.org/wiki/manual/download/ManualDocumentation/PDFexport/marc/WebHome/manual-en-marc.pdf), edition December 2024, compiled 2026-11-04 14:40, §§2.2/2.2.2: “An ISSN shall consist of eight characters”. [Supplied May 2025 compilation](https://www.issn.org/wp-content/uploads/2025/05/Manual-ISSN_ENG-marc21_May2025.pdf), same edition, compiled 2025-05-15 16:04, §§5.1/5.1.1, agrees.

- **Official human 4-4 hyphen and ISSN marker.** SOURCED for official presentation. Same manuals; [ISSN identification page](https://www.issn.org/understanding-the-issn/what-is-an-issn/), read 2026-11-10, names “An ISSN is an 8-digit code”. Optional marker, compact acceptance, whitespace/x tolerance are library normalization policies.

- **Control endpoints and worked 03178471.** SOURCED. [US ISSN Centre, Library of Congress](https://www.loc.gov/issn/basics/basics-checkdigit.html), updated 2016-07-07, specifically “Calculating the Check Digit in an ISSN”; competent issuer corroborates the manuals.

- **Product purpose facet.** SOURCED. ISO abstract and ISSN identification page describe publication identification, matching existing ISBN Product taxonomy; no publisher/entity classification follows.

- **977, omission of ISSN control, variant 2, new GS1 control.** SOURCED. [GS1 General Specifications][source-1], release 26.0, ratified January 2026, §§1.3.1.11/2.1.3.5, specifically International Standard Serial Number; [ISSN Centre GTIN page](https://www.issn.org/understanding-the-issn/issn-uses/identification-with-the-ean-13-barcode/) independently names the same transformation.

- **Base variant 00; other variants need publisher context.** SOURCED. GS1 v26 §2.1.3.5: “Normal title takes value 00.” The helper accepts every decimal pair without inventing their meaning.

- **ISSN-L/H require record relationships/designation.** SOURCED. Current Manual §§3.6/7.1/7.2 and May 2025 §§2.6/7.1/7.2; numeric prefix is not a relationship oracle.

- **First 0..8/seven-draw Faker domain.** Library policy; no issuer allocation claim. Local finite sampling policy, informed by current Manual§7.1; controls alone qualify CONTROL_CONSTRAINED.

- **Allocation, existence and historical completeness.** Structural scope; open issued-example limitation. Sources establish format, not a complete issued-number census. Accepting every arithmetic body (10^7 strings) deliberately leaves allocation unverified; current ISSN-H allocation is not imported as a universal historical prohibition.

Five official structural specimens are independently checked: `0317-8471` and
`1050-124X` on the ISSN identification page; `1092-003X`, `21623546` and `15487180`
in both manuals. They do not establish current publication activity. Unit vectors
and seed fixtures use separate Python arithmetic, with no production imports;
constructed values are explicitly not assignment observations. No outside library
oracle or common-lineage agreement is claimed.

The [Portal FAQ](https://publishers.issn.org/faq2) distinguishes Released ISSN Data
(CC BY-NC-SA) and subscriber Complete ISSN Data. [Terms](https://publishers.issn.org/content/cgu),
last updated 2019-12-02, retain separate database/subscription restrictions. No
portal dataset, substantial record export or protected standard is redistributed;
minimal source-attributed illustrative identifier facts do not license the full
registry. Long acquisitions and hashes remain outside Git. No generated value is
queried. Faker promises neither issued/unissued status, reservation, uniqueness,
fictional publication, ownership, title, cluster membership nor current activity.

The [GS1 support article](https://support.gs1.org/support/solutions/articles/43000734320-how-is-an-issn-used-in-a-gs1-barcode-)
(modified 2024-08-28, reread 2026-11-10) prints `0174736X`. Independently,
`0*8+1*7+7*6+4*5+7*4+3*3+6*2 = 118`; remainder 8 requires control 3,
not X. `0174736X` is a negative checksum vector; constructed `01747363` is not
claimed assigned. The article's commercial illustration `9770174736005` separately
has GS1 weighted body sum 105 and correct control 5. The input error does not
invalidate its independently confirmed 977 layout rule. No source quote is corrected.

<a id="global-visan-provenance"></a>

## ISAN version identifier

`global.visan` · `Stdnum\Global\Visan`

| Rule | Source and applicability | Grade |
| --- | --- | --- |
| ISAN + 8 hex positions; both controls; exclude check 1 from check 2 | ISO 2023 §§4.1–4.3 pp. 3–4; agency v2.0 §3 p. 6 | SOURCED |
| Exact MOD 37,36 operation and 0–9/A–Z controls | Agency v2.0 pp. 4–7; current ISO §4.3 preserves coverage | SOURCED |
| Zero, public/private ranges and external-private interpretation | ISO 2023 §§4.4–4.7 p. 4 | SOURCED |
| Grouped ISAN display and ASCII case equivalence | ISO 2023 §§4.3, 6.4 pp. 3, 5 | SOURCED |
| Arithmetic acceptance without work/version registration | Local boundary, no complete issued register acquired | UNSOURCED |

Faker draws exactly 24 hex positions, then computes both controls without
retries/network/clock inspection. It does not constrain the sampled version field; no organization, assigned work/version, public registration, reservation,
uniqueness or rights are implied. `now` is ignored; explicit/null seed behavior
uses the established shared RNG contract. CONTROL_CONSTRAINED describes local
arithmetic, not registration. All `16^24` arithmetic bodies are admitted; the
unallocated fraction is unknown. Official illustrations and a separate dev oracle
cover rejection behavior but leave an explicit open issued-example issued-population risk.
No existence capability or VIES route is added. This type shares the
AudiovisualWork purpose facet with ISAN, while remaining a distinct registry ID.

[ISO 15706-2:2023](https://committee.iso.org/standard/83124.html), edition 2,
January 2023, is Published and replaces ISO 15706-2:2007. Its title names
“International Standard Audiovisual Number (ISAN) — Part 2: Version identifier”.
The [eleven-page public preview](https://cdn.standards.iteh.ai/samples/83124/272e013e46454d6ea497aedb2456770d/ISO-15706-2-2023.pdf)
exposes §§4.1–4.8 on printed pp. 3–4 and case equivalence at §6.4, p. 5.
The protected remainder, including Annex B, was not acquired. No assertion that
its unread algorithm text was inspected is made.

The agency's [Check Characters Calculation](https://isan.org/docs/isan_check_digit_calculation_v2.0.pdf),
version 2.0, 23 February 2007, §3 p. 6, expressly specifies the second control
for the full 24 hexadecimal positions, retaining the first control but excluding
it from calculation. Its pp. 4–5, 7 state the complete MOD 37,36 procedure.
The [User Guide](https://www.isan.org/docs/isan_user_guide.pdf), version 2.4,
5 September 2016, §2.2 p. 9 supplies the checked zero-version illustration
`ISAN 0000-0000-3A8D-0000-Z-0000-0000-6`. <a id="global-isbn13-provenance"></a>

## ISBN-13

`global.isbn13` · `Stdnum\Global\Isbn13`

[Parse, convert and generate ISBN-10 and ISBN-13](publication-examples.md#international-standard-book-numbers)

An International Standard Book Number identifies a publication and its edition or product form. The International ISBN Agency dates thirteen-digit assignments to 1 January 2007. ISO 2108:2017, fifth edition, names the “International Standard Book Number (ISBN)”. The operational rules below are from the registration authority's manual. [ISBN Agency](https://www.isbn-international.org/index.php/node/10) · [ISO catalogue, confirmed March 2023](https://www.iso.org/standard/65483.html)

| Rule | Contract |
| --- | --- |
| Input | Trim surrounding ASCII whitespace. Accept digit groups separated by one space or hyphen. Preserve all thirteen digits in the compact value. |
| Prefix | Accept 978 or 979 except 979-0. The 979-0 namespace identifies printed music and belongs to [ISMN](#global-ismn-provenance). |
| Control | Starting on the left, multiply the first twelve digits alternately by 1 and 3. The final digit makes the total divisible by ten. |
| Failures | After the input bound, check format, length, prefix (`InvalidComponent`), then checksum. |
| Conversion | `toIsbn10()` computes the historical counterpart for 978 and returns `null` for 979. |
| Generation | `fake(seed: ...)` starts with 9780, draws eight decimal digits and computes the control. The clock has no effect. |

The Agency's worked example is `978-92-95055-12-4`. Its manual specifies width, the registration-group and registrant elements, display separators and the 1/3 calculation. Group boundaries vary with allocated ranges. The Agency's 2019 prefix notice documents English-language groups 978-0/978-1 and explains why 979 has no ten-digit counterpart. The ISMN Agency explicitly says “The ISMN consists of 13 digits starting with 979-0”. These structural boundaries are **SOURCED**. [ISBN Users' Manual, 7th ed., 2017, §5 and Appendix A1.1](https://www.isbn-international.org/content/isbn-users-manual/29?lang=en) · [GS1 General Specifications 26.0, §7.9.1][source-1] · [Agency prefix notice](https://www.isbn-international.org/index.php/content/changes-united-states-isbn-prefixes) · [ISMN Agency](https://ismn-international.org/ismn/the-ismn/)

**Allocation limits.** The 1,900,000,000 arithmetic bodies include undefined groups and unassigned publisher ranges. Acceptance outside allocation is **UNSOURCED** (`global-isbn13-allocation-unchecked`). A small set of authority illustrations and bibliographic examples cannot establish complete issued coverage. The Agency requires written permission to redistribute its range message, including reformatted copies. The package ships no such data and supplies no publisher-range check or authoritative hyphenation. A successful parse or conversion does not establish a title, publisher, availability, ownership or assignment. Generated fixtures may coincide with real publications. [ISBN range terms](https://www.isbn-international.org/range_file_generation) · [Agency calculator](https://www.isbn-international.org/content/isbn-calculator)

<a id="global-iswc-provenance"></a>

## ISWC musical-work identity and source

`global.iswc` · `Stdnum\Global\Iswc`

**Encoded fields.** The [ISWC Registration Authority](https://www.iswc.org/iswc) describes the “International Standard Musical Work Code (ISWC)” and specifies “nine digits (the "work identifier"), and a numeric check digit.” On the ordinary T profile, `workIdentifier(): string` preserves all nine digits and `checkDigit(): string` returns the final digit. The fields cannot establish registration, rights or relationships to recordings. The existing arithmetic grade below is unchanged.

Identifier-naming quotation from ISO section 1: “The International Standard Musical
Work Code (ISWC) identifies musical works as intangible creations.”

| Rule or fact | Exact source and scope | Grade / present disposition |
|---|---|---|
| Musical-work identity; prefix + nine work digits + decimal control | ISO 15707:2022 §§1,4.1; current public preview | SOURCED |
| Ordinary T; RA discretion over any extension | ISO 15707:2022 §4.2; current RA identity page; technical T grammar | SOURCED for ordinary scheme; alternative allocation not established |
| Positive domain 000000001..999999999 | ISO 15707:2022 §4.3 | SOURCED; all-zero exclusion qualified |
| Weighted MOD10 family | ISO 15707:2022 §4.4 | SOURCED; Annex B calculation is outside acquired previews |
| Weights 1..9, prefix 1 and decimal completion | Teppo Vuori's actual ISWC technical section; measured Django Music Publisher 26.9.1; independent frozen controls | CORROBORATED; complete competent Annex B has not been read; possible shared technical ancestry remains unqualified |
| Dotted and three-component hyphen shapes; written marker | ISO §4.1 / RA identity and usage pages | SOURCED shapes; usage illustration control discrepancy remains explicit |
| ASCII folding, outer trimming, bounded exact envelope, mask | Library input/privacy policy | Separate from issuer allocation requirements; not a source-grade promotion |
| Agency/central allocation and title/creator metadata | Current RA identity/allocation pages and ISO Annex A | SOURCED facts; no runtime metadata or status inference |
| Missing pre-2020 portal records | CISAC-hosted access specification, p11, change record through 2022-12-19 | SOURCED documentary caveat, not a current completeness census |
| Public first-party work-code observations | Three exact attributed catalogue rows at dated retrieval | Narrow reality evidence only; no authority-confirmed assignment/status |

ISRC and ISMN are implemented sibling identities; ISNI creator/public identity and
ISAN audiovisual-work identity are distinct, separately scoped identifiers. No
work metadata, preferred-code consolidation or automatic relationship mapping is
implemented. Acquiring lawful competent Annex B text and resolving the RA usage
example discrepancy would strengthen the exact-control provenance; ordinary
validation and generation do not erase either limitation. Three public
composition observations cannot establish universal historical acceptance or a
complete allocation-prefix census.

The [ISO catalogue](https://www.iso.org/standard/83125.html) identifies edition 2,
December 2022, as Published (publication-stage date 2022-12-08). The supplied
[public 2022 preview](https://cdn.standards.iteh.ai/samples/83125/8adf68d27507472b892f3370f710813e/ISO-15707-2022.pdf)
contains ten physical pages, ending in Annex A, printed page 4. Its table of
contents locates Annex B on printed page 5, **outside the acquired preview**.
Sections 4.1–4.4 establish construction, positive work domain and weighted MOD10,
but do not expose the exact weights and prefix contribution.

The [2001 preview](https://cdn.standards.iteh.ai/samples/28780/c21160048cd14912b354d41471336722/ISO-15707-2001.pdf)
has nine physical pages and likewise stops before its Annex B, printed page 6.
ISO's catalogue records that edition's withdrawal on 2022-12-08. It remains a
historical source for its period, not a substitute for unread annex pages.
The 2022 foreword describes a minor revision and enumerates changes; this supports
investigating historical arithmetic, but does not make an unread equation read.

The current ISO preview and CISAC-hosted technical specifications establish the
ISWC identity, weighted-MOD10 family and Annex B requirement, but do not display
the complete equation. The exact ordinary equation is therefore **CORROBORATED**,
not SOURCED. [Teppo Vuori's authored technical ISWC section](https://tarkistusmerkit.teppovuori.fi/tarkmerk.htm#iswc)
explicitly describes the nine positional weights, T contribution and completion
to a multiple of ten. The page displays copyright 1 January 2024; no precise
revision date is inferred. Its protected prose and table are not republished.

[Django Music Publisher 26.9.1](https://pypi.org/project/django-music-publisher/26.9.1/)
was acquired from its official PyPI release and executed outside the repository
as a dev-only technical witness. Its actual `CWRFieldValidator('iswc')` path,
with Django 5.2.19, agreed on all 20,798 checks: the official structural
illustration, all ten final controls, all weighted positions, positive boundaries,
2,010 complete independently frozen Faker outputs, three first-party work
observations, wrong final digits and unsupported prefixes. Its acceptance of
arithmetic-correct body zero is an explicit domain-policy difference; the
positive domain follows ISO, not this oracle. A physical change to that external
release's prefix contribution produced 4,154 behavioral disagreements; exact
bytes and mode were restored before the clean zero-difference rerun.
`tests/Global/Iswc/verify-external-oracle.py` reproduces both measurements and
strictly rejects failed or incomplete children. No external implementation is
vendored, linked at runtime or transcribed into this library. No independent
ancestry between the technical author and implementation is asserted.

Focused attempts included both previews above, the
[ANSI 2022 preview](https://webstore.ansi.org/preview-pages/ISO/preview_ISO%2B15707-2022.pdf)
(five front-matter pages), the ANSI 2001 preview (HTTP 403), and the
[SIS historical catalogue](https://www.sis.se/en/produkter/standardization/information-sciences-publishing/information-sciences/iso15707/)
(preview behind CAPTCHA; not bypassed). The public CISAC technical specifications
cross-reference Annex B without stating the equation. An archived
[ISO/TC 46/SC 9 N 298 voting report, 2001-01-03](https://web.archive.org/web/20070317081635/http://www.collectionscanada.ca:80/iso/tc46sc9/docs/sc9n298.pdf)
was read: its own Annex B contains voting comments, not the checksum annex.
No full protected standard, private SharePoint document, credentialed service,
unknown-rights PDF mirror or LGPL implementation is used as a source of record.
This is a bounded access gap, not a claim that competent arithmetic is unpublished.

ISO section 4.1 and the [RA identity page](https://www.iswc.org/iswc) illustrate
`ISWC T-034.524.680-1`. The Raw form is `T0345246801`, Separated is
`T-034.524.680-1`, and Printed includes the literal `ISWC ` marker. The
[RA usage page](https://www.iswc.org/iswc-usage) separately qualifies the
hyphen-only three-component shape `T-345246800-1`.

The [RA allocation page](https://www.iswc.org/get-iswc) identifies CISAC as the
ISO-appointed Registration Authority. Authorized registration agencies process
requests; the central registry assigns the numbers. Creators and publishers do
not independently allocate official ISWCs. ISO Annex A permits published and
unpublished works irrespective of copyright protection. Required work metadata,
derived-work relationships and preferred/merged histories remain separate from
structural arithmetic.

The [third-party access specification](https://www.iswc.org/sites/iswc/files/files/2024-08/Specification%20-%203rd%20Party%20access.pdf)
is a 39-page document titled *Specification – 3rd Party Access to ISWC DB*,
copyright Spanish Point Technologies Ltd. 2022. Its latest change-record entry is
19 December 2022; PDF metadata creation is 11 December 2023. The URL's 2024-08
directory is not its edition date. Page 22 requires eleven characters beginning
with `T`, plus a valid Annex B control. Page 11 explains that some locally assigned
pre-July-2020 codes may remain absent pending reconciliation. A missing portal
result therefore establishes neither malformation nor nonassignment.

The [publisher Resolution Service quick guide](https://cisaciswcuat.developer.azure-api.net/content/ISWC_IRS_Quick_Guide_for_Publishers_2025.pdf)
is updated 15 December 2025, prepared by SaorServices, three pages. It distinguishes
resolution of existing works from allocation and states that UAT-returned codes
are not genuine. This project uses no credentials or UAT/production submissions.

The [Open Data licence](https://www.iswc.org/open-data), last updated 25 January
2021, conditions access and redistribution, requires CISAC attribution and makes
downstream use subject to its terms. No refresh file was accepted or downloaded;
no registry, subscriber export, score or substantial catalogue is bundled or
represented as MIT-licensed data.

Three minimal first-party composition-code observations at
[davidpentecost.com](https://davidpentecost.com/) are stored separately from ISO/RA
illustrations and synthetic tests. They retain actual displayed compact codes,
work titles, catalogue references, source attribution, UTC retrieval and source
digest only. The live HTML differs from a cached web rendering, so the builder
reads the acquired source bytes. These are publisher-displayed actual-work facts,
not authority registration, current-rights or preferred-code confirmation.
There is no universal historical issued-number census or no-false-negative claim.

<a id="global-ismn-provenance"></a>

## One International Standard Music Number, two representations

`global.ismn` · `Stdnum\Global\Ismn`

Current 9790 + eight ASCII decimal body digits + GS1 MOD10; historicalM + the same body/control normalizes to current 13.

**Generation.** 97903 + seven decimal draws + GS1 MOD10 control; four-digit registrant-shaped/four-digit item-shaped body only. Fixed 3 is library policy, not publisher allocation.

- **Identifier and current standard.** SOURCED. [ISO10957:2021 catalogue](https://www.iso.org/standard/83122.html), edition 3, December 2021, Published; public catalogue only. No complete protected ISO text acquired. The catalogue title names “International standard music number (ISMN)”; its abstract still refers to 2009.

- **Current 9790, eight-digit registrant/item body and decimal control.** SOURCED. [International ISMN Agency, The ISMN](https://ismn-international.org/ismn/the-ismn/) and [Users’ Manual](https://ismn-international.org/web_ismn_users_manual_2016/), fifth revised edition 2016, §§2.1/2.1.4. The latter names “An International Standard Music Number (ISMN)”.

- **Alternating 1/3 MOD10 and worked 34524680/control 5.** SOURCED. Same manual §2.1.4; [U.S. ISMN Agency](https://loc.gov/ismn/structure.html) independently works 26000043/control 8; [GS1 General Specifications 26.0][source-1], January 2026, §7.9.1 supplies shared GS1 arithmetic.

- **Historical M, preserved control and bidirectional replacement.** SOURCED. Manual §§1/10 and Agency identity page; [historical Latvian national-agency manual](https://ismn-international.org/LV_162646/),2006, §2.1.4 explicitly gives M=3 and weights 3/1 starting at M.

- **Variable registrant/item split and printed separators.** SOURCED. Manual §§2.1/2.2/7 and [current Agency ranges](https://ismn-international.org/ismn/ranges/), read 2026-11-10; structural table 000–099,1000–3999,40000–69999,700000–899999,9000000–9999999.

- **Identical current GTIN13 digits.** SOURCED. Manual §7.2 and GS1 General Specifications 26.0 §1.3.1.10 specifically identify ISMN compatibility with GTIN13. No assignment inference follows.

- **Archival compact/printed examples.** SOURCED. [LoC MARC024](https://loc.gov/marc/bibliographic/bd024.html), September 2013, indicator 2 explicitly identifies ISMN and retains M692006282/9790692006282; its printed example attaches M to the registrant.

- **Product purpose, no ownership inference.** SOURCED. Manual §3 names notated-music publications and denies legal rights-ownership evidence; matches the existing publication Product facet.

- **Shape/control generation and fixed 3 subset.** SOURCED rules; library sampling policy. The sourced structural table and MOD10 constrain construction; fixed 3/seven draws are transparent library policy, not allocated publisher membership.

- **Acceptance without allocation/edition verification.** UNSOURCED acceptance policy. Reviewed Agency resources/manual specify assignment but are not a complete historical membership oracle. No full directory was acquired. All 10^8 checksum-compatible bodies are structurally accepted; the unallocated share is unknown. `global-ismn-allocation-unchecked` records this acceptance residual.

Official illustrative identities and independently constructed vectors are kept
separate from a bounded first-party publication observation set. Neither set is
an exhaustive census or a live existence service; historical/issued completeness
remains an open issued-example risk. No generated number is queried. No uniqueness,
assignment/nonassignment, reserved/test range, fictional publication, active
registration, publisher association, title, availability or rights is promised.
No complete directory, protected standard, substantial catalogue or third-party
implementation is redistributed.

The [2007 conversion leaflet](https://www.ismn-international.org/files/GuidelinesGeneral.pdf)
(cached public PDF reader; direct request 404) prints `M-345-24680-5` and `979-0-345-24680-5`. Their digits/control agree, but
the grouping contradicts both the historical and current range tables. The
actual acquired Latvian 2006 manual page 8 also prints the same conflicting
M grouping, so this finding does not depend on the cached leaflet. In both tables, leading 3
requires registrant 3452/item 4680. The actual 2016 manual prints
`979-0-3452-4680-5`. Compact `M345246805` and `9790345246805` are accepted;
the conflicting grouped forms are not endorsed as component-aware presentation.

<a id="global-orcid-provenance"></a>

## Open Researcher and Contributor ID

`global.orcid` · `Stdnum\Global\Orcid`

**Encoded fields.** `body(): string` returns the first 15 digits, retaining
leading zeros. `checkCharacter(): string` returns the final digit or `X`.
[ORCID’s structure guide](https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier)
states “The last character in the ORCID iD is a checksum.” The first 15 digits carry no information about the holder. Reading them performs no registry lookup.
Neither field establishes registration or the holder’s identity.

| Rule | Source and scope | Grade |
| --- | --- | --- |
| Sixteen characters, significant zeros, opacity | ORCID structure page cited below | SOURCED |
| Fifteen decimal body positions, MOD 11-2, final 0–9/X | Same ORCID page, checksum equation and three illustrations | SOURCED |
| HTTPS production host, four hyphenated groups; recommended URI storage | Same page, expressing/storage sections; current display/integration guidance | SOURCED |
| PublicIdentity scheme for individual humans; Registry assignment and bot prohibition | ORCID Terms, 2026-10-14; Privacy Policy, October 2026 | SOURCED |
| Faker's `0000-0002` numbering context | Typical first interval on the ORCID structure page; sampling remains library policy | SOURCED |
| Acceptance without assignment/range verification | Deliberate structural boundary; typical intervals are not an exhaustive whitelist | UNSOURCED |

The three official structural illustrations pass the rejecting grammar/control
rules; other vectors are independently calculated synthetic strings. They provide
no exhaustive issued-population or authenticated-human evidence. Missing personal
reality testing remains an explicit open issued-example risk, with no universal absence
of false negatives asserted. All 48 previous corpora remain untouched. ORCID has
no VIES route or existence capability. OAuth collection, record/status APIs and
sandbox identity handling are separate out-of-scope integrations.

ORCID's [Structure of the ORCID Identifier](https://support.orcid.org/hc/en-us/articles/360006897674-Structure-of-the-ORCID-Identifier)
names the identifier: “The ORCID iD is an https URI with a 16-digit number”.
Its checksum section specifies ISO/IEC 7064:2003 MOD 11-2, decimal controls and
uppercase X for ten. These are ORCID rules. The page's three checksum examples
are used only as official structural illustrations, without profiles or an
authentication claim. No linked personal record is collected or authenticated.

The [Terms of Use](https://info.orcid.org/terms-of-use/) were updated
14 October 2026, confirmed by the [same-day announcement](https://info.orcid.org/2026-updates-to-our-terms-of-use-and-privacy-policy/).
Official IDs/records concern real individual humans; automated creation through
bots is prohibited. Only ORCID Registry assigns IDs. This implementation performs
local arithmetic over strings. It creates no account, official ID or record and
makes no registration, OAuth, existence or status request. Local construction is
a different activity from using those services; the policy is not represented as
an express grant to allocate arbitrary suffixes.

The [integration guide](https://info.orcid.org/documentation/integration-guide/getting-started-with-your-orcid-integration/)
and [Public API guide](https://info.orcid.org/what-is-orcid/services/public-api/)
describe authenticated collection and record APIs. The [sandbox guide](https://info.orcid.org/documentation/integration-guide/sandbox-testing-server/)
describes a separate testing service. No API credentials, production lookup,
sandbox registration or generated-value submission is involved here.

All requested pages were read on 2026-11-10. Most operational pages provide no
explicit edition date, so retrieval is not presented as publication. The
[Privacy Policy](https://info.orcid.org/privacy-policy/) says October 2026.
The [Public Data File Use Policy](https://info.orcid.org/public-data-file-use-policy/)
dedicates ORCID's aggregated data rights under CC0 while preserving individuals'
privacy/publicity rights and third-party linked-resource rights. No public data
file, personal profile, metadata directory or substantial protected resource is
acquired or bundled.

The native core is fifteen ASCII decimal digits plus a final digit or X, retaining
every leading zero. From total zero, ORCID doubles total plus each body digit;
control is `(12 - total % 11) % 11`, ten rendered X. Reducing modulo eleven after
each step is identical and bounded. The unchanged pure `IsniChecksum` helper
implements precisely this fifteen-digit operation, so it is reused without
changing ISNI behavior. Independent tests use weighted arithmetic and separately
check the published iteration. [ISO 27729:2024](https://www.iso.org/standard/87177.html),
edition 2, November 2024, public Annex A corroborates mathematical identity; that
ISNI standard is not used to source ORCID's allocation or human-holder policy.

ORCID recommends full HTTPS URI storage and display, with four hyphenated groups.
The [display guidelines](https://info.orcid.org/documentation/integration-guide/orcid-id-display-guidelines/)
also distinguish authenticated and unauthenticated IDs. The library keeps its
established compact `value`, `compact`, Raw, JSON and Stringable convention.
Separated emits exact `4-4-4-4`; Uri explicitly emits
`https://orcid.org/` plus those groups. Masked follows existing privacy policy.
There is one URI-output API, `format(OrcidFormat::Uri)`.

<a id="global-ror-provenance"></a>

## Research Organization Registry identifier

`global.ror` · `Stdnum\Global\Ror`

`global.ror` identifies a research organization in scholarly affiliations. ROR launched in 2019 and is operated by California Digital Library, Crossref and DataCite. The ROR record defines `id` as “The ROR ID for the organization, created and assigned by ROR.” It keeps ORCID researcher identities, ISNI name identities, DOI objects, institutional internal numbers and the historic GRID organization identifier in separate namespaces. Some ROR records carry external IDs as metadata. [ROR record schema](https://ror.readme.io/docs/ror-data-structure) · [ROR FAQs](https://ror.org/about/faqs/)

- **Field and presentation.** **SOURCED.** The issuer describes “a zero, 6 characters that can be either lower-case letters or integers, and 2 concluding integers.” Its identifier pattern and single-record guide show the bare string, exact `ror.org/` shorthand and exact lowercase `https://ror.org/` prefix. Preserve the leading zero and every zero in the six-symbol body. Other envelopes, escaping, query, fragment, trailing slash, whitespace and case folding are outside this input profile. Generic Crockford decoder aliases, optional hyphens and the literal pipe in an illustrative regex do not occur in the issuer's alphabet. No alternate historical spelling was identified in the cited issuer sources. [ROR pattern](https://ror.readme.io/docs/identifier) · [API forms and worked example](https://ror.readme.io/docs/api-single).

- **Control.** **SOURCED.** Read the six body symbols as one positional base-32 integer, using `0123456789abcdefghjkmnpqrstvwxyz` in ascending value order. For decimal integer `n`, compare the supplied pair with the zero-padded result of `98 − (100n mod 97)`. The issuer links its pinned construction from the pattern specification for compatibility with earlier ROR IDs. Reuse the library’s MOD 97-10 check-pair generator on the **decoded integer's decimal representation**. Exact comparison handles the congruent alternatives 00, 01 and 99. The largest body fits in 30 bits. Four public examples independently confirm the result, including `02k7v4d05` with zero-padded control. [Issuer construction](https://github.com/ror-community/ror-api/blob/bd040a0d2558a478c06a89118a29eeb9b6142710/rorapi/management/commands/generaterorid.py) · [Crockford numeric values](https://www.crockford.com/base32.html) · [ROR display examples](https://ror.readme.io/docs/display).

- **Disclosure and rights.** **SOURCED.** ROR dedicates its IDs and metadata to CC0 1.0. Default value, compact, raw format, string, JSON and ordinary persistence use the nine-character core. The explicit Uri format emits ROR's preferred HTTPS identifier. Masked covers all nine characters. The four issuer ID literals in tests retain their CC0 status. Site content has separate CC BY 4.0 terms, ROR software has MIT terms and logos have CC BY-ND 4.0 terms. Only identifier literals and attributed facts enter this package. [ROR terms](https://ror.org/about/terms/) · [Display guidance](https://ror.readme.io/docs/display).

**Generation.** The issuer's published generator samples an integer from 0 through 200,000,000 inclusive. The native Faker samples this same finite structural subset using one local portable draw, encodes the body in six positions and appends its calculated pair. Seed 42 produces `03jmv2e47`. An explicit seed preserves global MT state. An omitted or null seed consumes the established single global seed draw. The clock plays no role. Generation is SOURCE_CONSTRAINED and CONTROL_CONSTRAINED. ROR alone checks its index before assignment. [Issuer construction](https://github.com/ror-community/ror-api/blob/bd040a0d2558a478c06a89118a29eeb9b6142710/rorapi/management/commands/generaterorid.py)

**Allocation exposure.** The published syntax permits six symbols throughout their full alphabet. A generator’s sampling interval supplies no all-period rejecting rule. `global-ror-allocation-unchecked` is the **UNSOURCED** acceptance residual. Unallocated bodies can pass, and generated fixtures can coincide with assigned IDs. Offline arithmetic gives no organization existence, status, ownership or resolution evidence. Validation and generation use no registry catalog or network service.

[source-1]: https://ref.gs1.org/standards/genspecs/26.0.0/
[source-2]: https://ref.gs1.org/standards/genspecs/archive
[source-3]: https://www.ifpi.org/wp-content/uploads/2022/10/GRid_Standard_v2_2.pdf
[source-4]: https://cdn.standards.iteh.ai/samples/77849/84d84a08211042b4949575c360af0c3f/ISO-15511-2019.pdf
[source-5]: https://cdn.standards.iteh.ai/samples/57332/9bafd078ca0f472fba962f1c38e8c995/ISO-15511-2011.pdf
