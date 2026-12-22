# Türkiye

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Turkish citizen identity number](#tr-tckimlik-provenance)
- [Turkish MERSİS number](#tr-mersis-provenance)
- [Turkish ordinary passport numbers: historical lexical envelope](#tr-passport-provenance)
- [Turkish posta kodu](#tr-posta-kodu-provenance)
- [Turkish Vergi Kimlik Numarası](#tr-vkn-provenance)

<a id="tr-tckimlik-provenance"></a>

## Turkish citizen identity number

`tr.tckimlik` · `Stdnum\TR\TcKimlik`

**Encoded fields.** The [Interior Ministry’s reply to Parliament on the Turkish identity number](https://cdn.tbmm.gov.tr/KKBSPublicFile/D23/Y4/T7/WebOnergeMetni/bc7b4de3-55cf-410b-8eaf-1439c22550a4.pdf) separates the nine-digit base and two controls. `body(): string` and `checkDigits(): string` preserve both fields. Reading the pair supplies no additional control equation or registry check.

Eleven decimal positions with a nonzero first digit, even last digit and terminal decimal sum.

**Generation.** One body in 300000000–399999999, parity-compatible tenth digit and even units-sum terminal digit.

**PARTIAL, with native parser completion.** Nüfus ve Vatandaşlık İşleri Genel Müdürlüğü (NVİ) assigns the Türkiye Cumhuriyeti kimlik numarası (TCKN) through MERNİS. The Interior Minister's written answer to Parliament identifies the field as “Türkiye Cumhuriyeti kimlik numarası” and describes “9 haneli bir sayı” followed by “iki haneli sağlama alanından”. The two control positions together form an even number. This is a citizen register identity. The separately assigned foreigner identity number can also be eleven digits. A residence permit number, the ten-digit VKN, a card document number and the sixteen-digit MERSİS number have separate issuing contexts. Prefix or structural overlap cannot identify a holder's citizenship. [NVİ ministerial reply, 31 December 2009, question 7/10822][source-1], [Turkish e-Government, foreigners](https://www.turkiye.gov.tr/non-citizens), [Türkiye jurisdiction sheet, section II][source-2]

- **Person and Tax facets.** **SOURCED.** Türkiye reports that since 1 July 2006 its tax administration has matched citizens’ TINs to their National Identity Numbers. The jurisdiction cites the “legal obligation to use national ID numbers as TIN in domestic law”. Every citizen TCKN therefore carries Person and Tax under Registry and detection. The separately issued ten-digit VKN retains its own contract. [Türkiye jurisdiction sheet, section I][source-2].

- **Width, alphabet and time.** **SOURCED.** Eleven decimal digits, canonically contiguous. NVİ's withdrawn instruction defined the eleven-position citizen number in article 4. Article 14 retired the earlier 1988 instruction and excluded the numbers previously issued under it. The current Ministry of Health data dictionary names the issuing authority, citizenship scope and exact width. The formatter preserves all digits. Punctuation, labels and interior spaces fall outside this input contract. [Historical NVİ instruction](https://www.nvi.gov.tr/kurumlar/nvi.gov.tr/mevzuat/yururluktenkaldirilanlar/yonergeler/kimliknumarasiverilmesiveuygulanmasinailiskinyonerge.pdf), [Health Ministry field definition](https://tdmsvs.saglik.gov.tr/TR%2C51198/tc-kimlik-numarasi.html).

- **First digit.** **CORROBORATED.** NVİ names a nine-digit number as the body. Education Ministry mathematics material states “İlk rakam sıfır (0) olamaz.” The rule rejects zero initially and preserves zero anywhere inside. A classroom exercise using zero in an illustrative body is not an issued specimen. [Ministerial answer][source-1], [Education Ministry, question 76](https://boztepe.meb.gov.tr/meb_iys_dosyalar/2022_10/20151501_5_1_mat_1.pdf).

- **Final digit.** **SOURCED** for even parity from the Minister's statement that no odd control field exists. **CORROBORATED** for the decimal residue. Sum positions 1 through 10 and take the units digit. The Education Ministry states the equation explicitly. The Turkish Statistical Institute's slide 5 points to the identity-number field on a card marked fictional. Its first ten digits sum to 52, its final digit is 2. Both checks are enforced. A different historical algorithm, if one existed, could cause a false rejection. [Ministerial answer][source-1], [Education Ministry, question 76](https://boztepe.meb.gov.tr/meb_iys_dosyalar/2022_10/20151501_5_1_mat_1.pdf), [TÜİK, fictional specimen](https://sesricdiag.blob.core.windows.net/oicstatcom/ADM_REGISTRIES_Address_Based_Population_Registration_System_EN.pdf).

- **Tenth digit.** **UNSOURCED** as a universal rejecting equation. NVİ confirms an algorithm but does not give its coefficients in its reply. The Gebze mathematics exercise includes position one in a seven-times-odd sum. A ministry computing lesson omits position one. Neither is an issuer formation specification. The pinned comparator formula would give 4 at position ten for the official fictional display, where the printed digit is 0. Fictional artwork cannot establish that an issued number is an exception. The parser can therefore accept a wrong tenth digit when the published terminal constraints still hold. [Gebze mathematics exercise, question 10](https://gebze.meb.gov.tr/meb_iys_dosyalar/2025_02/12001708_4.sinif_2018_watermark.pdf), [Education Ministry computing lesson, printed page 41](https://orgm.meb.gov.tr/meb_iys_dosyalar/2023_03/28150047_BILSEM_BILISIM_TEKNOLOJILERI_VE_YAZILIM_ALANI.pdf).

Both pinned libraries expose `tr.tckimlik`. Their independent verdicts remain fixture observations. The package makes no citizenship, demographics, relationship, issuance, authenticity or holder inference. No real-holder verification was undertaken. The missing personal-number existence test leaves the historical and current rejection risk open. String conversion and JSON return canonical text. Select the masked format for display.

The issuer’s tenth-digit equation remains unresolved. The generation policy samples the documented parser domain for offline fixtures and reads no civil record, illustrated identity or holder data. The privacy authority names the T.C. kimlik numarası, confirms the even units-digit control and explains the purpose and proportionality requirements for processing an identifiable citizen’s number. Generated strings can collide with real identities. String conversion and JSON return canonical text. Select the masked format for display. The application controls storage and access. [KVKK, T.C. kimlik numaralarının işlenmesi hakkında rehber, pp. 11–14](https://www.kvkk.gov.tr/Icerik/7797/Turkiye-Cumhuriyeti-Kimlik-Numaralarinin-Islenmesi-Hakkinda-Rehber) · [Deterministic generation and time](../development/architecture.md#deterministic-generation-and-time)

<a id="tr-mersis-provenance"></a>

## Turkish MERSİS number

**Related fields.** [Chamber guidance from Aydın and Sakarya](../guide/asia-and-africa.md#business-records-and-fixtures) corroborates two layouts. For a company, `fromVkn()` adds a leading zero to the VKN and appends the five digits you supply. For a sole proprietor, supply the TCKN and the full five-digit suffix to `fromTcKimlik()`, including the initial `000`. The reverse methods `toVknCandidate()` and `toTcKimlikCandidate()` discard the suffix and can miss migrated records.

`tr.mersis` · `Stdnum\TR\Mersis`

Sixteen decimal digits identifying a MERSİS registration.

**Generation.** One generated VKN between a leading 0 and suffix 00001, as observed for limited companies.

**PARTIAL.** The Ministry of Trade operates Merkezi Sicil Kayıt Sistemi for registered companies and commercial enterprises. Its trade registry FAQ, question 6, names the identifier as a “16 haneli tekil ve benzersiz numara”. Question 6 distinguishes formation using a national identity number for natural persons from formation using a tax number for legal persons. The public trade register number, tax number and individual identity number each have separate roles. [Ministry of Trade, trade registry FAQ](https://www.ticaret.gov.tr/ic-ticaret/sikca-sorulan-sorular/ticaret-sicili)

- **Width and alphabet.** **SOURCED.** The ministry's sixteen decimal positions form the complete number. Preserve initial zeros and every later digit. The MKK training presentation, slide 28, illustrates a complete sixteen-position MERSİS field on an HPKS demonstration screen. It gives evidence for the spelling only. [Trade registry FAQ, question 6](https://www.ticaret.gov.tr/ic-ticaret/sikca-sorulan-sorular/ticaret-sicili), [MKK presentation hosted by TOBB](https://mobil.tobb.org.tr/HaberResimleri/11581-3.pdf).

- **Components and historical reach.** **SOURCED** for the two construction contexts. **UNSOURCED** for a universal prefix, suffix or checksum equation across branches, migrated records and legal forms. All sixteen-digit inputs pass, including impossible combinations or invented values. The ministry describes the 2010 Mersin pilot, migration and operation in all 238 trade register offices by 2014. Earlier local register numbers and application references have separate purposes. [Ministry introduction](https://ticaret.gov.tr/haberler/merkezi-sicil-kayit-sistemi-tanitildi), [ministry on the transition](https://ticaret.gov.tr/basin-merkezi/basin-aciklamalari/fatura-perakende-satis-fisi-gider-pusulasi-gibi-belgelerde-tacire-iliskin-bilgilerin-gosterilmesi-zorunlulugu-basliyor-28-kasim-2013).

An individual enterprise's MERSİS contains a personal component. No register lookup or holder corpus was used. Individual assignment, activity and historical allocation remain unverified. Illustrative placeholders and the two construction descriptions supply no reserved generator domain. The package retains only independently written tests and descriptions.

**Native generation.** For legal persons the ministry specifies a tax-number dependency. FUGA and LALGROUP publish their own corresponding “VERGİ NO” and “MERSİS NO” fields, showing one leading zero, the same ten VKN digits and 00001. These two first-party limited-company observations corroborate that narrow spelling. The generator forwards seed and clock once to the native VKN generator, then wraps the entire result. Its opaque tax verifier remains opaque here. The suffix is fixed on library authority for this profile. Other offices, natural-person businesses and migrated numbers can follow other forms. No issued examples enter the package or its fixtures. [FUGA company brochure](https://cdn.hubilo.com/brochure/332325/BROCHURE-5f69d2e38c240d6d945fb6c1-1601286315498.pdf) · [LALGROUP company information](https://www.ankastresetler.com/iletisim) · [VKN profile](tr.md#tr-vkn-provenance)

<a id="tr-passport-provenance"></a>

## Turkish ordinary passport numbers: historical lexical envelope

`tr.passport` · `Stdnum\TR\Passport`

Coverage is **PARTIAL**, **FORMAT_ONLY** historical ordinary
passport contract: `[A-Z][0-9]{8}`. The nine-character representation is exact
ASCII, keeps every zero and performs no whitespace, separator, case or Unicode
normalization. The 2010 ordinary passport's number composition is **SOURCED**
to PRADO; the exact uppercase ASCII interpretation is a **CORROBORATED** bounded
representation (`tr-passport-historical-lexical-envelope`). This is not an
exhaustive issuing allocation grammar or a current-generation certification.

The independent **LEXICAL_ONLY** Faker constructs the chosen letter `U` and
eight decimal draws. The parser does not require the generator’s `U` prefix or
check its allocation. No checksum, allocation, document class or generation can be
inferred from a successful parse or generation.

**Sources and applicable generations.**

No personal holder dataset,
status request, live existence service or document submission was used.

1. **Exact identifier and historical ordinary composition.**
   [PRADO TUR-AO-02001](https://www.consilium.europa.eu/prado/en/TUR-AO-02001/index.html)
   names `PASAPORT_PASSPORT`, classifies it as an ordinary passport and identifies
   its purpose: “Travel document issued to nationals of: TUR”. It dates first
   issue to 1 June 2010. Under biodata-page **Numbering**, composition is
   `A NNNNNNNN`; the inner-page laser-perforated serial number is explicitly
   `ANNNNNNNN`. These are number descriptions, not the separate PRADO document
   version `02001`. Their space difference is presentation: this contract is the
   contiguous nine-character representation independently described by the
   perforation entry. No optional separator is silently stripped.

2. **Notation and alphabet.** The
   [Council's 2022 PRADO glossary, printed page 100](https://www.consilium.europa.eu/prado/en/prado-glossary/prado-glossary.pdf)
   defines “A: any letter” and “N: any digit”; a compulsory literal letter is
   quoted in a composition description. Therefore `A` does not mean that every
   passport starts with literal A, and neither a specimen nor the Faker makes U
   compulsory. The library bounds the described letter/digit pattern to uppercase
   A–Z followed by ASCII 0–9. The source does not enumerate all allocated
   letters, exclusions, zero bans or exceptional number families. No I/O/Q
   exclusion, prefix whitelist, first-nonzero rule or national control is invented.
   Exact case/script and allocation completeness remain qualification gaps.

3. **Independent issuer context and historical boundary.** The Turkish Ministry
   of Foreign Affairs'
   [6 November 2010 announcement](https://www.mfa.gov.tr/duyuru-35_-6-kasim-2010.tr.mfa)
   independently dates introduction of the machine-readable biometric e-passport
   to 1 June 2010. Its
   [16 February 2011 announcement](https://www.mfa.gov.tr/no_-49_-16-subat-2011_-e-pasaport-hk_.tr.mfa)
   distinguishes the older passport family and records the end of its issuance/
   extension, abroad on 31 December 2010 and domestically on 31 January 2011.
   This supports the generation boundary, not a number allocation equation.
   Pre-2010 passport grammar has not been qualified for this contract.

4. **2018 and 2022 investigated separately.**
   [TUR-AO-03001](https://www.consilium.europa.eu/prado/en/TUR-AO-03001/index.html)
   records the ordinary 2018 generation, first issued on 1 April 2018;
   [TUR-AO-04001](https://www.consilium.europa.eu/prado/en/TUR-AO-04001/index.html)
   records the ordinary 2022 generation, first issued on 1 September 2022. Their
   acquired Numbering descriptions do not state composition. The issuing
   authority's 9 March 2018 second-generation instruction was located, but its
   linked PDF returned 404 and was not acquired. It is not treated as read.
   Consequently this reference does not transfer the 2010 grammar to either later
   generation. Matching later numbers can parse; complete 2018/2022 numbering
   remains unqualified. Special, service, diplomatic, temporary and alien
   passports are separate classes and are not certified by this ordinary scope.

5. **Actual acquisition limits.** PRADO descriptive text and the glossary's
   numbering page were read through the web extraction service. Direct PRADO
   page/PDF asset downloads returned HTTP 403. No unseen specimen image is used
   as a witness, and no raw PRADO asset digest is claimed. The two MFA HTML
   announcements were acquired directly as 37,318 and 35,067 bytes respectively;
   their SHA-256 digests are `551500c49a559e8c9ea779b54f6a855b297effaf3c83a0b82b5eb3674353ad1c`
   and `676cfa4013b30bf25804ab97604d230e39099a6fbeb70a22ad4c3ff4d9852044`.
   Exact extraction/download receipts are session evidence.

**Independent vectors, Faker and residual exposure.**

The U-plus-eight-decimals generator has 32 independently calculated signed and
boundary seed anchors; seed 42 is `U64861526`. Its eight local Mulberry32 draws
import neither PHP validation nor PHP generation. A null seed follows the
established single global seed draw, and timeless generation ignores the clock.
Generated values carry no allocated-series, issuance or nonassignment assurance.

The accepted envelope contains 2,600,000,000 strings. Unknown allocated prefixes,
serial ranges or other controls can make lexical matches unissuable. Conversely,
pre-2010, current or exceptional valid numbers outside this representation can be
rejected. These costs are explicit in the **UNSOURCED**
`tr-passport-current-allocation-history` residual. Current and exhaustive historical
formation, class boundaries and a personal issued-population reality test remain
open risks; no zero-false-negative claim is made.

String conversion and JSON return canonical text. Select the masked format for display. Successful syntax proves no
authenticity, issuance, uniqueness, assignment/nonassignment, holder identity,
status, expiry or travel eligibility.

<a id="tr-posta-kodu-provenance"></a>

## Turkish posta kodu

`tr.posta_kodu` · `Stdnum\TR\PostaKodu`

`tr.posta_kodu` represents PTT’s posta kodu. The UPU Türkiye sheet labels the field “Postcode” and requires “5 digits to the left of the locality name”. It prints 06101 for PTT’s general directorate in Ankara and 06850 for Hasanoğlan. **SOURCED** for five contiguous digits with the leading zero retained. The PTT government lookup uses province and district to find allocations. Its province menu alone does not establish a rejecting prefix table for every postal route. [UPU Türkiye](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/turEn.pdf) · [PTT, Posta Kodu Sorgulama](https://www.turkiye.gov.tr/ptt-posta-kodu-sorgulama)

**Scope and generation.** P.O. box numbers, locality names and foreign transit instructions are separate from the five digits. The selector performs no territorial or province assignment check. The civil aviation publication’s “via MERSIN 10 TÜRKİYE” is a transit instruction for a destination in northern Cyprus. A matching foreign route gains no Turkish delivery or ownership claim. [Aeronautical information publication, GEN 1.1](https://www.dhmi.gov.tr/AIPDocuments/TRNC_AMDT_2025_01_en.pdf) The Faker draws 06000–06999 and pads to five positions, restricting generation to the Ankara prefix exemplified on the country sheet. Unassigned suffixes can pass.

<a id="tr-vkn-provenance"></a>

## Turkish Vergi Kimlik Numarası

`tr.vkn` · `Stdnum\TR\Vkn`

**Registration fields.** [The jurisdiction's ten-digit TIN diagram, §II][source-2]
labels the first three digits “Alpha Group Code” and the next six
“Sequence Number”. `alphaGroupCode(): string` and
`sequenceNumber(): string` preserve all zeros. The group relates to
a name or title and cannot identify one. `checkDigit(): string`
returns the supplied last digit without validating the control.

Ten-digit Turkish VKN with a nonzero three-digit group and an opaque final check digit.

**PARTIAL, 24 November 2026.** `tr.vkn` represents the ten-digit tax registration number issued by Türkiye's Revenue Administration (GİB). Türkiye's jurisdiction sheet states “National Identity Number consists of 11 digits different than the 10 digit TIN.” It covers legal entities, ordinary partnerships and foreign nationals in the stated tax-register context. It also records the 1 July 2006 transition to the national identity number for Turkish citizens and allows foreign identity numbers in some contexts. The Tax, Company and Person facets describe possible uses of the ten-digit VKN. Identity-card numbers, including an eleven-digit TCKN used for tax, remain outside this type. [Turkish Revenue Administration jurisdiction sheet §§I–II][source-2].

- **Ten compact ASCII digits.** **SOURCED.** Section II identifies the single tax identifier and splits its ten-digit example into a three-digit alpha group, six-digit sequence and final control. The complete representation preserves leading zeros. GİB's declaration instructions distinguish the ten-digit tax field from the eleven-digit identity field. [GİB e-declaration guide](https://ebeyan.gib.gov.tr/beyan-doc/docs/kdv-beyannameleri/tevkifat-uygulamasi-kapsamindaki-islemler).

- **Three-digit alpha group 001–999.** **SOURCED.** The jurisdiction sheet expressly gives this range for individuals and for legal entities/ordinary partnerships. Its description links the group to a name or title. The parser makes no name, taxpayer-class or holder inference. It leaves the six-digit sequence opaque. False negatives remain possible for unqualified historical or special representations granting an exception.

- **Tenth digit.** **SOURCED** as a check on the first nine digits. GİB's e-Fatura application guide identifies the company's VKN field and specifies a “check-digit kontrolu”. **UNSOURCED `tr-vkn-check-digit`** for an all-issued arithmetic predicate. The jurisdiction sheet prints `1230005284`. The widely circulated per-position decimal-shift, power-of-two and modulo-nine method gives 9 for that body. The Revenue Administration's own identifier in its official e-invoicing integration guide agrees with that arithmetic. The discrepancy leaves the final control of the illustrated number unresolved. [e-Fatura application guidance](https://ebelgebasvuru.gib.gov.tr/assets/documents/e-Fatura-Ba%C5%9Fvuru-A%C3%A7%C4%B1klamalar.pdf), [GİB integration manual §3.2.1, receiver Contact](https://ebelge.gib.gov.tr/dosyalar/kilavuzlar/e-Fatura_Uygulamasi_Ozel_Entegrasyon_Kilavuzu_v1.12.pdf).

Searches covered GİB's e-declaration, public e-Fatura documentation and static application materials, the official taxpayer-register description and the jurisdiction sheet. They did not establish an issuer formula reconciling the worked structure with the ordinary control. No taxpayer query or registration request was submitted. In the published example the last digit is 4. A mistyped final digit, an unavailable sequence or an unassigned group/sequence combination may pass. All ten digits can occupy the final position of any accepted nine-digit body.

Choosing a check digit to fit an unqualified formula or a specific illustration would overstate the evidence for generated numbers. Numeric space is sensitive and may overlap issued personal or organizational values. String conversion and JSON return canonical text. Select the masked format for display. No issuance, activity, identity or nonassignment claim follows.

**Native generation.**

Three-place Turkish VKN group 001–999, six decimal sequence positions and an opaque final check. Draw 1–999 padded to three places, 0–999999 padded to six and a last digit 0–9. The library does not derive the group from a name or calculate the terminal control. No TCKN or natural-person identity is used. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://cdn.tbmm.gov.tr/KKBSPublicFile/D23/Y4/T7/WebOnergeMetni/bc7b4de3-55cf-410b-8eaf-1439c22550a4.pdf
[source-2]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/turkiye-tin.pdf
