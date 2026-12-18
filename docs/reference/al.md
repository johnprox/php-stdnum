# Albania

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Albanian passport: qualified receiving envelope](#al-passport-provenance)
- [Albanian postal code](#al-kodi-postar-provenance)
- [Albanian registered-subject NIPT / NUIS](#al-nipt-provenance)

<a id="al-passport-provenance"></a>

## Albanian passport: qualified receiving envelope

`al.passport` · `Stdnum\AL\Passport`

**PARTIAL**, **FORMAT_ONLY** receiving
representation: `al.passport` / `Stdnum\AL\Passport` accepts exactly
`[A-Z]{2}[0-9]{7}`. This is a **CORROBORATED** lexical envelope, not an
exhaustive Albanian ordinary-passport allocation grammar. Significant leading
zeros are preserved, and no case, whitespace, separator or Unicode cleanup is
performed. Other historical or exceptional forms may be genuine and refused.
Complete current-generation coverage is not established.

The independently qualified **LEXICAL_ONLY** Faker chooses fixed `AA` plus
seven decimal draws within the receiving envelope. `AA` is a construction
choice, not a sourced allocated ordinary series. No generated number is promised
assigned, unassigned, reserved, unique or suitable as an official specimen.

Public sources were inspected on 17 November 2026. No passport-holder dataset,
personal existence submission, application-status request or live validity
lookup was used.

1. **Number identity and exact receiver shape — CORROBORATED
   (`al-passport-receiving-envelope`).** Danske Bank's
   [National Identifier list](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf),
   actual PDF page 1, explicitly labels **“Albanian Passport Number”** and gives
   **“9 digits: XX9999999”**. The actual original PDF bytes and rendered text
   were read. The word *digits* is not silently treated as a nine-decimal rule:
   its printed pattern has two `X` positions and seven decimal placeholders.
   The implementation interprets that receiving notation as uppercase ASCII
   letters followed by ASCII digits. It supplies one independently published
   financial receiving witness, not Albanian issuing legislation. The document
   contains no obtained publication date establishing a particular passport
   generation. This envelope does not import other countries' bank-table rules.

2. **Independent official ordinary SPECIMEN — CORROBORATED.** Albania's
   Agjencia Kombëtare e Diasporës publishes
   [PER MOBILE APP, January 2025](https://akd.gov.al/wp-content/uploads/2025/01/PER-MOBILE-APP.pdf).
   Actual PDF page 11 was rendered and visually read. The passport illustration
   is marked SPECIMEN, titled **“PASAPORTË / PASSPORT”**, and has separate fields
   for type `P`, issuing code `ALB`, **“nr. pasaportës / passport no.”**
   `XB0003311` and the holder's personal number. Its displayed issue/expiry dates
   are 9 February 2009 and 8 February 2019. The number agrees with the receiving
   envelope and witnesses significant zeros. It proves neither a compulsory XB
   prefix nor free allocation of every two-letter pair. The same PDF's identity
   card and personal-number examples concern different identifiers and supply
   no passport rule. The independently authored fixtures include this published
   fictional passport number; they contain no actual holder data.

3. **Ordinary generations — SOURCED identities; UNSOURCED continuity.**
   [PRADO ALB-AO-02001](https://www.consilium.europa.eu/prado/en/ALB-AO-02001/index.html)
   expressly names the ordinary Albanian passport, first issued 1 May 2009.
   [PRADO ALB-AO-01001](https://www.consilium.europa.eu/prado/en/ALB-AO-01001/index.html)
   separately describes the historical ordinary model with nominal first-issue
   date 1 January 2004 while warning that its exact first date is unknown.
   The inspected descriptive text supplies no comprehensive number grammar for
   either generation. The
   [Canadian IRB report ALB103818.E, 28 September 2011](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=453594)
   distinguishes passport number from personal number and reports the transition
   to biometric documents; it does not give a serial alphabet or width.
   It is secondary attribution of Albanian authority information, not another
   independent grammar witness. Direct PRADO HTML/image downloads returned
   HTTP 403; readable official page text is not misreported as locally acquired
   specimen bytes. No unviewed PRADO number is asserted. Later/current ordinary
   designs, complete pre-2009 numbering and exceptional classes remain
   unqualified. The official 2025 instructions reproduce an older specimen;
   their publication date does not make its numbering a 2025 issuing rule.

4. **Grades, witness lineage and allocation cost.** The bank is one receiving
   lineage; the official AKD specimen is an independently published example,
   whose original specimen designer/issuing lineage is not established here.
   Their agreement is corroboration, not primary verification of all constants.
   No runtime library supplies a source rule. Complete issuer letter alphabet,
   series allocation, date applicability and special classes remain UNSOURCED
   (`al-passport-allocation-history`). The accepted envelope contains
   6,760,000,000 strings, including zero tails and unallocated letter pairs whose
   issuance is unknown. This is explicit false-positive exposure. Earlier
   one-letter or numeric number candidates were not qualified as a family;
   refusing them is a limitation of this declared receiving subset, not a claim
   that every such passport is malformed. No prefix whitelist, encoded year,
   all-zero ban or national checksum is invented.

6. **Security and open reality risk.** String conversion and JSON return canonical text. Select the masked format for display. ICAO TD3/MRZ check digits are separate; no
   check digit is appended to this national number. No personal existence
   oracle or issued-population reality test qualifies the rejecting rules.
   Published specimens do not establish zero false negatives. Syntax proves no
   issuance, authenticity, assignment/nonassignment, uniqueness, ownership,
   holder identity, physical document class, status, expiry or travel eligibility.
   Complete current and historical formation rules remain unknown.

<a id="al-kodi-postar-provenance"></a>

## Albanian postal code

`al.kodi_postar` · `Stdnum\AL\KodiPostar`

`al.kodi_postar` represents the Albanian kodi postar. The UPU names the “Postcode” and specifies “4 digits above locality name”. Its diagram distinguishes the branch and the postal office. It prints urban 1001 and rural 1041. Posta Shqiptare’s Tirana table labels the field “Kodi postar” and maps individual offices to codes including 1001, 1002, 1003 and 1010. Four contiguous ASCII positions are **SOURCED**. No branch prefix, geographic allocation or separator inside the field is inferred from that table. [UPU Albania](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/albEn.pdf) · [Posta Shqiptare, Tirana offices](https://postashqiptare.al/d/161/tirane)

**Generation.** One inclusive uniform draw from 1001 to 1010 constructs a four-digit value in the Tirana series, without checking individual assignments. The parser also accepts other regions and preserves all four digits.

<a id="al-nipt-provenance"></a>

## Albanian registered-subject NIPT / NUIS

`al.nipt` · `Stdnum\AL\Nipt`

**Shared positions.** `yearCode()`, `monthCode()`, `dayCode()`, `orderCode()` and `controlLetter()` return strings of widths 2, 2, 2, 3 and 1. The supplied letter is unverified. [The jurisdiction sheet, §II][source-1] describes both “The TIN for taxpayers” and “The TIN for individuals (National ID number NID)”. In a registration the district affects the month and order. The personal layout can instead carry birth and sex codes. The same bytes can fit both. A Person facet describes a possible use of the class. It cannot select the meaning of an input.

Keep the first two characters unchanged for every letter. The taxpayer passage gives J and K decades and later examples. Even a documented decade would require knowing which layout applies. These methods establish no issue date, birth date, district or holder type.

An uppercase Latin letter, eight decimal digits and a terminal uppercase Latin letter.

**PARTIAL, format only.** QKB and the tax administration use NUIS and NIPT for the registered taxable subject. The jurisdiction's TIN profile says “The TIN for taxpayers is issued by the National Business Center (NBC)” and illustrates that field with “J12345678N”. It identifies separate regional tax registration routes for nonprofits, tax representatives and farmers. Albania's civil-register NID can serve as an individual's TIN and has its own formation rules. QKB's 2018 register of answers confirms both names for one field, including on a deregistered sole trader. Tests use the official structure illustration and synthetic cases. [Albania's TIN sheet, §§I–III][source-1], [QKB's 2018 published register of answers](https://qkb.gov.al/wp-content/uploads/2025/04/Regjistri-i-Kerkesave-dhe-pergjigjeve-2018.pdf)

- **Width and alphabet.** **SOURCED.** Ten contiguous positions, an uppercase Latin letter, eight decimal digits and an uppercase Latin letter. Preserve case and every zero. The jurisdiction distinguishes this structure from the nearby NID field. INSTAT's historical register description independently calls the inner positions “always numeric”. Punctuation, digit substitutions for letters and non-Latin lookalikes fail. [Albania's TIN sheet, §II][source-1], [INSTAT, GNI compilation, §3.2.1.2, p. 49](https://www.instat.gov.al/media/2254/part-a-gni-compilation-albania.pdf).

- **Date, district and series.** **SOURCED** for the documented meanings and examples. **UNSOURCED** for exhaustive allocation (`al-nipt-allocation`). The initial letter codes the registration decade, with J for 1990–99 and K for 2000–09. The next digit denotes the year within the decade. The month code depends on the first registration district, followed by the day and three order digits. The field illustration has 45 in the apparent day positions. It cannot support a universal calendar check. No decade whitelist, date, district or sequence rejection. An impossible or unassigned series can pass. [Albania's TIN sheet, §II][source-1].

- **Terminal letter.** **SOURCED** as a capital letter computed from the first nine positions. **UNSOURCED** for the equation (`al-nipt-control`). The TIN sheet, QKB material and tax registration instruction do not supply a complete formation algorithm with weights, letter mapping and exceptions. Preserve any final uppercase Latin letter. Incorrect controls can pass. [Jurisdiction's control description][source-1].

- **Secondary registrations and public institutions.** **SOURCED.** Instruction 24 §§43.1.2 and 43.4.3 distinguishes closing previous NIPTs and opening secondary addresses under an active principal NIPT, as well as certificates with a distinct serial sometimes called a secondary NIPT. A November 2026 payroll instruction expressly requires a separate NIPT for specified municipal employment categories. No branch suffix, certificate serial or public-institution-specific validation rule follows. [Tax administration instruction 24](https://tatime.gov.al/wp-content/uploads/2026/10/Udhezim-Nr24-Dt-02.09.2008-perditesuar-1.pdf), [Tax administration municipal payroll instruction](https://tatime.gov.al/zgjerohen-funksionalitetet-ne-sistemet-e-filing-dhe-cts-shtohen-dy-kategori-te-reja-punesimi/).

The missing personal-registrant reality test and historical/special series leave open the extent of coverage. No registry query was made. Issuer control formation remains unqualified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

January 1, 2001 Tirana business registration layout K11301, an order in 001–009, and an opaque uppercase check letter. After K11301 draw 1–9 padded to three places, then draw an A–Z letter by offset 0–25. The library fixes the date and limits the order to the first nine. It neither reproduces the issuer’s terminal formula nor proposes an NID. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/albania-tin.pdf
