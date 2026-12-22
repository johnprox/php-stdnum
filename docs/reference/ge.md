# Georgia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Georgian passport numbers: shared historical/current lexical envelope](#ge-passport-provenance)
- [Georgian personal number](#ge-nid-provenance)
- [Georgian postcode](#ge-postcode-provenance)

<a id="ge-passport-provenance"></a>

## Georgian passport numbers: shared historical/current lexical envelope

`ge.passport` · `Stdnum\GE\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY** nine-character
representation: `[0-9]{2}[A-Z]{2}[0-9]{5}`. Two decimal digits, two Latin
series letters and five decimal digits are **SOURCED** by the current technical
specification and independently corroborated for the 2005 ordinary generation
by PRADO. The precise uppercase ASCII representation is **CORROBORATED**
(`ge-passport-lexical-envelope`), rather than a claim that every possible Latin
letter representation is allocated. Leading zeros are significant. The type
does no case conversion, Unicode conversion, trimming or separator removal.

The contract certifies the shared lexical envelope. It does not enforce the
2025 specification's allocation restrictions against every historical number
with the same shape. Their complete historical applicability, year semantics
and an inconsistent printed exclusion remain a declared acceptance residual
(`ge-passport-allocation-history`). No national checksum is qualified or
substituted from the MRZ. The independent **LEXICAL_ONLY** Faker constructs
fixed `25AA`, one digit in `1..5`, then four digits in `0..5`, in that order.
Its 6,480 possible strings avoid zero serials and every proposed `666` pattern,
without certifying allocation, issuance or a document generation.

No holder data, personal existence
oracle, document-status request or passport submission was used.

1. **Current identifier identity and positions — SOURCED; exact representation
   — CORROBORATED.** The Georgian Minister of Justice's
   [Order 1068, 3 April 2025](https://matsne.gov.ge/ka/document/view/6466328),
   Annex 1 article 8, is specifically the individual number specification for
   biometric passports and travel documents. Its identity sentence is
   “პასპორტისა და სამგზავრო დოკუმენტის ინდივიდუალური ნომრის ნიმუშია 00AA00001”.
   It assigns the first two digits to the production year, the next two
   characters to a Latin-letter series and the final five digits to a serial.
   This is the number printed and perforated in the booklet, separately from
   the holder's personal number, CAN and appended MRZ control.

The issuer's [consolidated official PDF](https://sda.gov.ge/wp-content/uploads/2024/11/1068.pdf)
   was actually acquired: 126,544 bytes, SHA-256
   `a1b4cd68c6c9e618637b147c1e689ecdc9709f8f63170bfc3d5e4807332e5de5`.
   Article 8 was read in extracted text and the rendered page. The
   [initial Matsne PDF](https://new.matsne.gov.ge/ka/document/download/6466328/0/ge/pdf)
   was acquired independently: 113,930 bytes, SHA-256
   `06dc75c140dac5f7bb422a788b33e8ca9fc41316c800bad4a6e58e8e9e9a69b7`.
   The initial effective date is superseded; it is not used for the current
   generation boundary. Neither the production-year statement nor an example
   justifies a century inference, date validation or an invented allowed-year
   range in a string-only lexical contract.

2. **Current generation and transition — SOURCED.** The original June 2025
   commencement was deferred to August by
   [Order 1074, 30 May 2025](https://matsne.gov.ge/ka/document/view/6510393),
   then to **6 October 2025** by
   [Order 1098, 31 July 2025](https://matsne.gov.ge/ka/document/view/6590600).
   [Order 1104, 27 August 2025](https://matsne.gov.ge/ka/document/view/6615430)
   preserves the ordinary passport's October boundary, adds a separate
   subsidiary-protection document, and schedules repeal of Order 194/2009
   from 1 December 2025. Order 1098 permits specified old-form documents to
   continue being issued under an administrative transition no later than
   1 January 2026 and preserves their legislated validity. Date alone cannot
   therefore prove a number's physical model. All three amendment texts were
   obtained; Order 1104's PDF was also acquired and read.

[PRADO GEO-AO-04001](https://www.consilium.europa.eu/prado/en/GEO-AO-04001/index.html)
   independently identifies the ordinary Georgian national passport first
   issued **6 October 2025**. Its version identifier `04001` is not a passport
   number. The PRADO descriptive text was read; raw image acquisition was
   unavailable, so no unseen current specimen number is claimed.

3. **Historical generations are separately qualified.**
   [PRADO GEO-AO-02001](https://www.consilium.europa.eu/prado/en/GEO-AO-02001/index.html)
   explicitly identifies the ordinary 29 September 2005 generation and gives
   its numbering composition as `NNAANNNNN`. This independently supports the
   same positional envelope. It does not publish the complete series or
   serial allocation rules.
   [GEO-AO-03001](https://www.consilium.europa.eu/prado/en/GEO-AO-03001/index.html)
   identifies the approximately 26 February 2010 ordinary generation;
   [GEO-AO-03002](https://www.consilium.europa.eu/prado/en/GEO-AO-03002/index.html)
   lists 17 August 2016 and separately describes series `15BB`, while warning
   that the exact first-issue date is unknown. Those statements do not prove
   every number issued under either model. The historical shape witness and
   current specification establish continuity of the bounded representation,
   not universal continuity of allocation. The
   [2002 ordinary generation](https://www.consilium.europa.eu/prado/en/GEO-AO-01001/index.html)
   and earlier documents remain unqualified. A bounded attempt to obtain
   [Order 194/2009](https://matsne.gov.ge/ka/document/view/86470)'s original
   Word file exceeded the source-asset limit; no unseen content is relied on.

4. **Known current restrictions and deliberately unscreened historical
   applicability — UNSOURCED residual.** Article 8 permits ordinary Latin
   series except `PD`, `PO`, `PR`, `PT`, `PS`, allocating those to separate
   document classes. It describes serials `00001..99999` and excludes patterns
   `666XX`, `X666X`, `XXX666`. The last printed pattern has six characters
   although the serial has five. The acquired initial PDF, consolidated PDF
   and Matsne text agree on that spelling; this is not an OCR-only finding.
   The separate identity-card and neutral-travel-document rules cannot repair
   it because they govern different identifiers.

These rules are not made universal historical rejections. The accepted
   envelope contains **6,760,000,000** strings, including 50,000,000 with those
   five reserved pairs, zero serials, `666` patterns and any two-digit year.
   They can be unissuable for current ordinary passports. It can also match
   domestic identity documents or nonordinary travel documents. This explicit
   false-positive exposure buys no claim of class recognition. Unknown
   alternative historical families can still be rejected; there is no
   zero-false-negative claim or issued-population reality test.

The chosen Faker domain has a nonreserved ordinary series and avoids the
   known serial concerns, but it remains a lexical construction. `25` and
   `AA` are chosen constants, never a required or proven allocated prefix.
   Equal seeds remain deterministic, explicit seeds use local state, null
   seed follows the established single global seed draw, and generation
   ignores the clock. It makes no issuance or uniqueness guarantee.

6. **Privacy and open risks.** String conversion and JSON return canonical text. Select the masked format for display.
   National number parsing and TD3 are separate. The missing personal
   existence oracle and population reality test remain open risks for every
   rejecting rule. Complete historical allocation, the current pattern
   ambiguity and exceptional classes remain unresolved.
   Lexical validity proves no authenticity, issuance, assignment,
   nonassignment, reservation, uniqueness, identity, status, expiry or travel
   eligibility.

<a id="ge-nid-provenance"></a>

## Georgian personal number

**Common register fields.** The [PSDA procedure, article 14(5) and (7)](https://sda.gov.ge/wp-content/uploads/2024/11/N98.pdf) names “პირადი ნომერი” and calls the remaining six digits “ჩანაწერის რიგითი ნომერია” (the record sequence number) in the consular branch. `sequenceNumber(): string` preserves the six-digit record sequence across these and the historical layouts below. `assignmentPrefix(): string` returns the first two positions, an administrative or ministry code depending on the route. The middle three cannot be split reliably without the issuance context. A historical office digit can occupy the later control position. No office, nationality or date is inferred.

`ge.nid` · `Stdnum\GE\Nid`

**PARTIAL.** Georgia's Public Service Development Agency records the personal number (პირადი ნომერი). The Ministry of Justice civil-registration order identifies it at birth: “The territorial office shall assign a personal identity number to a person during the birth registration.” The number persists across document renewals. Identity or residence cards carry a separate card number. [Civil registration procedure, art. 23][source-1] · [PSDA registration and identity document procedure, art. 14](https://sda.gov.ge/wp-content/uploads/2024/11/N98.pdf)

- **Width and spelling.** **SOURCED.** Article 23(6) states “A personal identity number shall consist of eleven digits.” Compact ASCII decimals retain significant zeros. Documents from both generations name the same civil field. The commissioned eID specification illustrates eleven zeros under PERSONAL No, separately marking CARD No. The placeholder demonstrates field representation only. Punctuation, spaces, nine-digit entity tax numbers and card serials fall outside the grammar. [Civil registration procedure][source-1] · [Civil Registry Agency eID specification v1.4, fig. 4, p. 10](https://id.ge/kb/download/attachments/3014663/E-ID%20status%20application_%20%20V%201.4.pdf?api=v2).

- **Historical allocation.** **SOURCED.** In 1997 §4.2 specified two administrative digits, three issuing-office digits and a six-digit sequence 000001–999999. The 2005 amendment to the 2004 order specifies respective administrative and office ranges 01–99 and 001–999. A zero in position three and a sequence containing 666 are possible under the historical formation rules. A personal number ordinarily survives changes in issuing procedure. [Interior Ministry order 473, chap. IV](https://matsne.gov.ge/ka/document/view/5706980) · [2005 amendment to Justice Minister order 1398, art. 7](https://matsne.gov.ge/ka/document/view/61324).

- **Later allocation and control.** **SOURCED** by class. PSDA's later procedure uses two administrative digits, a check digit 1–9 calculated from the other ten, two office digits, and six sequence digits. The ordinary domestic sequence excludes 666 anywhere. The separate consular branch identifies the Foreign Ministry and issuing mission and also excludes the 666 patterns. The Agency chair determines the formula. **UNSOURCED** for the coefficients or an exhaustive era-independent table, consular range and third-digit rule. The parser enforces only the common envelope. Invalid controls, unallocated serials and geographically inconsistent values pass. [PSDA procedure, art. 14(5–7)](https://sda.gov.ge/wp-content/uploads/2024/11/N98.pdf) · [Civil registration procedure, art. 23(6–8)][source-1].

- **Tax use.** **SOURCED.** Georgia's jurisdiction-supplied TIN sheet equates a citizen natural person's eleven-digit TIN with the number on the identity card, including individual entrepreneurs. Tax Code art. 66 also recognises the personal number on neutral identity or travel documents and the number granted to eligible registered residents of Abkhazia and Tskhinvali. Enterprise TINs and the separately assigned noncitizen tax number use nine digits. A civil number issued to a resident noncitizen need not be their tax identity. Person and Tax describe the supported identity's uses. JavaScript ge.tin therefore has partial coverage through its citizen branch. [Georgia TIN sheet, sections I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/georgia-tin.pdf) · [Tax Code, art. 66](https://matsne.gov.ge/ka/document/view/1043717?impose=translateEn).

No holder, card or taxpayer existence lookup ran. Positive and negative fixtures exercise the historical and later shapes, without proving either generation from the input alone. Missing assignment data and personal-register reality checks remain open risks. The illustrated all-zero placeholder does not establish a generation domain for assignable personal numbers. String conversion and JSON return canonical text. Select the masked format for display.

**Native test-data construction.** Historical administrative field 01, office 001 and positive six-digit serial 000001–999999 under the 2005 formation rules. Position three belongs to the issuing office. The later PSDA verifier and 666 avoidance have a different scope.

<a id="ge-postcode-provenance"></a>

## Georgian postcode

`ge.postcode` · `Stdnum\GE\Postcode`

The UPU specifies Georgia’s “Postcode” as “4 digits to the left of the locality name” and illustrates 0160 and 0100. Georgian Post’s service-centre list labels the index “ინდექსი” and shows 0102 and 0160. **SOURCED** for the four contiguous ASCII digits of `ge.postcode`, retaining leading zeros. [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/geoEn.pdf) · [Georgian Post, service centres](https://www.gpost.ge/help/offices)

**Contract and limits.** The regional-centre and delivery-office components are unchecked. A match implies neither office assignment nor contemporary service in any particular territory. Earlier periods and alternative postal administrations are outside scope. The lexical Faker pads one draw from 0–9999.

[source-1]: https://gc-pfiles.mfa.gov.ge/DocFiles/2023/12/14/LegalAct/26/04cae0b7-7428-4b80-903b-8ef5ff7c3d40.pdf
