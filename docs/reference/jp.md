# Japan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Japan qualified invoice issuer registration number](#jp-invoice-registration-number-provenance)
- [Japanese Corporate Number](#jp-corporate-number-provenance)
- [Japanese Individual Number (My Number)](#jp-individual-number-provenance)
- [Japanese passport numbers: pre-2025 and 2025 ordinary-book representation](#jp-passport-provenance)
- [Japanese postal code](#jp-postcode-provenance)

<a id="jp-invoice-registration-number-provenance"></a>

## Japan qualified invoice issuer registration number

**Related fields.** [NTA question 18](../guide/asia-and-africa.md#japan-and-indonesia) specifies T followed by the Corporate Number for a company with such a number. Other issuers also receive thirteen digits. `toCorporateNumberCandidate()` checks the digits without resolving that ambiguity.

`jp.invoice_registration_number` · `Stdnum\JP\InvoiceRegistrationNumber`

Uppercase T and thirteen decimal places. Full-width print and one hyphen after T normalize to compact ASCII.

**Generation.** The two NTA illustrated invoice and receipt values in publication order.

**Accepted, structural.** Japan's National Tax Agency (NTA) assigns a registration number to a business operator approved as a qualified invoice issuer by the competent tax office. The qualified invoice system took effect on 1 October 2023. Japan's PINT profile places this identifier in the seller tax field and uses VAT for Japanese consumption tax. `jp.invoice_registration_number` carries the Vat and Tax facets. Its Person and Company facets cover the NTA’s two registration populations. Neither facet classifies an individual value. [NTA, registration number](https://www.invoice-kohyo.nta.go.jp/about-toroku/) · [Japan PINT, ALIGNED-IBR-JP-01/03/04](https://docs.peppol.eu/poac/jp/2025-Q2/pint-jp/trn-invoice/rule/PINT-jurisdiction-aligned-rules/)

- **Field and width.** **SOURCED.** The NTA brochure labels the field “Name of the qualified invoice issuer and registration number”. Q&A 18 specifies “「Ｔ」（ローマ字）＋法人番号（数字 13 桁）” for a business with a Corporate Number and “「Ｔ」（ローマ字）＋数字 13 桁” for other businesses, including sole proprietors. Both have uppercase Roman T and thirteen decimal positions. Store every digit, including leading zeros. The city of Ishioka publishes five issued examples across its municipal accounts, all within this width and alphabet. [NTA, Japan Invoice System, sample invoices](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/0024006-039_01.pdf) · [NTA, Q&A 18, revised October 2023](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/qa/18.pdf) · [Ishioka, notice of assigned registrations](https://www.city.ishioka.lg.jp/shigoto_sangyo_machi/shikoto_sangyo/ishioka_invoice.html).

- **Presentation.** **SOURCED.** Q&A 18 illustrates compact and T-hyphen forms and says “請求書等への表記に当たり、半角・全角は問いません。” Normalize full-width uppercase T, digits and the hyphen-minus to their ASCII equivalents. Accept one optional hyphen immediately after T. Canonical text is unseparated ASCII. The Separated format prints that hyphen. Lowercase t, other punctuation, other Unicode numerals, whitespace and pasted field labels fall outside these published spellings. [NTA, Q&A 18](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/qa/18.pdf).

- **Underlying body and control.** **SOURCED** for the distinction. The NTA allocates a distinct body to a business without a Corporate Number. Its My Number (personal number) is excluded, and the assigned body will not duplicate a Corporate Number. **UNSOURCED** for a rejecting equation, series or historical exception applicable to the whole field. The NTA guidance, its worked forms and PINT establish no discriminator for choosing the Corporate Number algorithm here. The NTA's own first invoice illustration fails that algorithm. Admit the full thirteen-digit envelope with format-only evidence. Mistyped corporate controls, unassigned bodies and placeholders can pass. `toCorporateNumberCandidate()` returns a candidate if the thirteen digits pass the Corporate Number checks and `null` otherwise. It cannot classify the holder or confirm registration or cancellation. [NTA, registration number](https://www.invoice-kohyo.nta.go.jp/about-toroku/) · [Corporate Number](jp.md#jp-corporate-number-provenance).

- **Disclosure and fixtures.** **SOURCED.** NTA public-site terms identify individuals' registration numbers and names as personal information. Apply the sensitive-identifier policy to both routes. String conversion and JSON return canonical text. Select the masked format for display. Select the separated format for the grouped representation. Typed framework fields support editing and persistence. The NTA's sample invoice for B Co., Ltd. and simplified receipt for Supermarket A supply a two-value fixture domain. `fake()` uses one portable draw in brochure order and ignores the clock. Seed 42 returns `T2345678901234`. Values may repeat and carry no guarantee of nonassignment. Municipal registrations and production directories are excluded from generation. [NTA, terms of use](https://www.invoice-kohyo.nta.go.jp/terms-of-use.html) · [NTA, illustrated invoice and receipt](https://www.nta.go.jp/taxes/shiraberu/zeimokubetsu/shohi/keigenzeiritsu/pdf/0024006-039_01.pdf).

No individual registration was queried. An invoice date, actual approval, current status, holder identity and entitlement to deduct tax remain outside offline validation.

<a id="jp-corporate-number-provenance"></a>

## Japanese Corporate Number

`jp.corporate_number` · `Stdnum\JP\CorporateNumber`

**Encoded fields.** `checkDigit(): string` reads the leading control (検査用数字).
`baseNumber(): string` returns the twelve digits that follow. `category(): ?Stdnum\JP\CorporateNumberCategory`
reads the [NTA composition chart](https://www.houjin-bangou.nta.go.jp/documents/houjinbangounokousei.pdf)
(“法人番号の構成”, column “法人等の区分”) under [Ordinance 70,
art. 3](https://www.houjin-bangou.nta.go.jp/documents/bangouhou_syorei.pdf).

| Base prefix | Category in the published layout |
| --- | --- |
| 000011, 000012, 000013 | `LegislativeBody`, `AdministrativeBody`, `JudicialBody` respectively |
| 000020, 000030 | `LocalPublicBody` |
| 0100–5000 | `RegisteredCorporation` |
| 7 | `OtherOrganization`, including associations without legal personality |
| Other | null, including unused series |

Only the registered corporation layout returns a four-digit registry office
code from `registryOfficeCode(): ?string` (“登記所コード”) and a two-digit
organization classification from `organizationCode(): ?string` (“組織区分”).
Other layouts return null for both. The chart describes the number series.
It cannot establish that an office or entity exists or that the registration
is current. Avoid applying this interpretation to invoice registrations.

**PASS for the published representation and check digit.** `jp.corporate_number` (`JP\CorporateNumber`) has Company and Tax facets. The Commissioner of Japan's National Tax Agency designates a Corporate Number to government bodies, local authorities, incorporated entities and other eligible organisations. The Agency introduced it in October 2015. The statute gives the underlying twelve-digit company/legal-entity number a role only for organisations registered under incorporation law. Other organisations receive a separately allocated base. [NTA overview][source-1], [NTA history](https://www.nta.go.jp/about/introduction/torikumi/70th_html/02_1.htm), [NTA composition chart](https://www.houjin-bangou.nta.go.jp/documents/houjinbangounokousei.pdf)

- **Width and representation.** **SOURCED.** The NTA names it “The Corporate Number is a 13-digit number”. Accept thirteen compact ASCII digits and preserve zeros inside the twelve-digit base. The leading digit is the control. The twelve-digit commercial register number, individual My Number and prefixed invoicing or network identifiers are outside this spelling. [NTA overview][source-1], [NTA computation example](https://www.houjin-bangou.nta.go.jp/documents/checkdigit.pdf).

- **Check digit.** **SOURCED.** Ministry of Finance Ordinance no. 70, article 2, gives the equation. Count from the right of the base, weighting odd positions by 1 and even positions by 2. Subtract the sum's remainder modulo nine from nine. A zero remainder produces 9. The NTA's hypothetical twelve-digit base `700110005901` gives the displayed Corporate Number `8700110005901`. The NTA also publishes its own assigned Corporate Number in the footer of its overview. [Ordinance, art. 2](https://www.houjin-bangou.nta.go.jp/documents/bangouhou_syorei.pdf), [NTA worked calculation](https://www.houjin-bangou.nta.go.jp/documents/checkdigit.pdf), [NTA overview][source-1].

- **Allocation and legal-form fields.** **SOURCED** for the published category layout. The chart shows special government and local-body series, registry-office and organisation positions for incorporated entities, and a 7 followed by eleven serial digits for the indicated unincorporated category. Its 6, 8 and 9 base prefixes are marked unused. **UNSOURCED** for complete historical and current per-base allocation (`jp-corporate-number-allocation`). The contract enforces the statutory representation and control and can accept an unused category or serial. [NTA composition chart](https://www.houjin-bangou.nta.go.jp/documents/houjinbangounokousei.pdf), [Ordinance, art. 3](https://www.houjin-bangou.nta.go.jp/documents/bangouhou_syorei.pdf).

The bounded Faker selects the 7-series profile and fixes the first five serial digits to zero, drawing the last six digits in one call. It prepends the statutory control. Seed 42 yields `4700000601103`. Neither the control nor the Faker establishes assignment, availability, uniqueness, tax registration or an active company. The public documentation and the NTA's own published number provide a static reality comparison. No registry request is necessary. String conversion and JSON return canonical text. Select the masked format for display.

<a id="jp-individual-number-provenance"></a>

## Japanese Individual Number (My Number)

`jp.individual_number` · `Stdnum\JP\IndividualNumber`

Twelve digits, compact or 4-4-4 spaced, with the statutory municipal number control.

**Validation only.** No approved synthetic individual-number range was established.

**PASS for the statutory width and control, validator only.** `jp.individual_number` covers the 個人番号 assigned to a person with a resident record. The municipal mayor designates the number using the number generated by J-LIS. The Digital Agency describes it as “a single 12-digit number for each person who has a resident record.” Its purposes include social security, taxation and disaster response, supporting Person and Tax facets. The 13-digit Corporate Number, resident register code, card/certificate serial and application ID have separate identities. [Japan's TIN sheet, sections I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/japan-tin.pdf), [Digital Agency, questions 1 and 11](https://www.digital.go.jp/en/policies/mynumber_faq_01), [Cabinet Order 155, articles 5–7](https://laws.e-gov.go.jp/law/426CO0000000155)

- **Width and presentation.** **SOURCED.** Cabinet Order 155, art. 6 specifies an eleven-position body followed by one digit (“十一桁の番号及びその後に付された一桁の検査用数字”). Keep all twelve digits as text. The Agency's card illustration identifies the 個人番号 and displays three groups of four. Accept compact ASCII digits or exactly one ASCII space between these groups. [Digital Agency, business information, printed p. 7](https://www.digital.go.jp/assets/contents/node/basic_page/field_ref_resources/3f10dd8b-8c2a-4585-9cdc-674ad2112731/828c04e1/20221027_policies_mynumber_private-business_infor_01.pdf).

- **Control.** **SOURCED.** Ordinance 85, art. 5 defines the check-digit method (“検査用数字を算出する算式”). Counting from the rightmost body digit as position one, the weights are 2, 3, 4, 5, 6, 7, 2, 3, 4, 5, 6. Take the sum of digit times weight modulo 11. Remainders 0 and 1 produce control 0. All others produce 11 minus the remainder. The sum in the official XML is an embedded figure. The adjacent text defines direction, weights and the zero branch. The Agency's card drawing prints 1234 5678 9012. Its body gives sum 212 and control 8. This is a labelled illustration of presentation with an invalid control. [Ordinance 85, art. 5](https://laws.e-gov.go.jp/law/426M60000008085), [official formula figure, October 2026 revision](https://laws.e-gov.go.jp/api/2/attachment/426M60000008085_20261015_508M60004008021?src=./pict/2JH00000016997.jpg).

- **Allocation and epochs.** **SOURCED** for introduction in October 2015, administrative use from January 2016, and the non-reversible link to a resident register code. The person generally retains the number for life, with replacement possible after a risk of misuse. **UNSOURCED** for offline allocation, body-prefix or repeated-digit exclusions (`jp-individual-number-allocation`). Zero-leading and uniform bodies may pass the checksum. The specimen, introduced card editions and registry-level uniqueness supply no stricter offline rule. [Digital Agency, system overview, p. 1](https://www.digital.go.jp/assets/contents/node/basic_page/field_ref_resources/b9dd81e2-93ec-4e4e-bea7-df9718390785/9e31ef07/20231113_globalsite_mynumbercard_outline_01.pdf), [questions 2-3 and 2-4](https://www.digital.go.jp/en/policies/mynumber_faq_02).

The test corpus isolates all eleven weights, both zero-result branches, a multi-digit sum, incorrect controls and malformed spacing. Synthetic arithmetic can coincide with an issued number. Alternative transcriptions, including full-width digits, fall outside the two qualified spellings. The existence/reality test for assigned personal numbers remains open. No individual record was requested.

My Number handling is restricted to legally specified purposes. The Digital Agency describes restrictions on requesting, collecting and storing another person's number even with consent. A successful parse grants no authority to handle it. String conversion and JSON return canonical text. Select the masked format for display. The Agency’s public card illustration fails the statutory control. Its J-LIS test-card loans serve domestic corporate users in Japan for digital authentication service integration. The substitute service returns selected API test responses. Neither programme supplies permission to redistribute a stable set of individual numbers in a general-purpose package. Retain validator-only support for the first stable release. Reopen for designated fictional individual numbers with explicit open-source fixture rights and independently verified statutory controls. [Digital Agency, privacy FAQ Q5-9](https://www.digital.go.jp/en/policies/mynumber_faq_05) · [Digital Agency, test environments and card loans](https://support.aas.digital.go.jp/hc/ja/articles/46456893990809)

<a id="jp-passport-provenance"></a>

## Japanese passport numbers: pre-2025 and 2025 ordinary-book representation

`jp.passport` · `Stdnum\JP\Passport`

This profile covers **PARTIAL** country/history/class scope.
`Stdnum\JP\Passport` accepts exactly two uppercase ASCII letters followed by
seven decimal digits. The family applies to the ordinary-book representations
described below, including the 2025 generation. Letters and zeros are preserved.
This sensitive Document/Person number has FORMAT_ONLY detection and no national
checksum or series restriction.

Parsing establishes neither issuance, authenticity, identity, ownership,
nationality, uniqueness, nonassignment, expiry nor travel eligibility. No holder,
document-class, office, batch-year or validity inference is exposed.

Sources and official teaching illustrations were read on 13 November 2026.
Only isolated illustrative numbers are retained, without holder details, full
MRZs, passport-image fixtures or government number lookups.

1. **Identity, two letters and seven digits — SOURCED.** Saitama Prefecture
   Passport Center,
   [パスポートを受け取ったら](https://www.pref.saitama.lg.jp/passport/juryo/mikata.html),
   published 14 October 2026, explicitly labels the field “旅券番号/Passport
   No.” and states “英字2文字と数字7桁からなる旅券番号”. Kanagawa Prefecture
   Passport Center,
   [パスポートの読みかた等](https://www.pref.kanagawa.jp/docs/h6d/passport/aboutpass.html),
   first published 8 October 2024 and updated 24 July 2026, independently names
   “旅券番号” and states “英字2桁と数字7桁の旅券番号”. These are passport
   reception/data-page instructions, not visa numbers, residence cards, My
   Number identifiers, application receipts or travel-document class codes.

2. **2025 generation and prior ordinary books — SOURCED context and explicit
   representation.** Kanagawa separates passports applied for from 24 March
   2025 and those applied for through 23 March 2025, illustrating both before
   giving the same formation description. Its
   [2025 SPECIMEN illustration](https://www.pref.kanagawa.jp/images/114010/2025_mibunjiko.png)
   visibly prints ZZ1000001 under Passport No.; the
   [earlier cartoon illustration](https://www.pref.kanagawa.jp/images/114010/mibunjiko.png)
   prints XS1234567. Saitama's
   [teaching illustration](https://www.pref.saitama.lg.jp/images/244274/kenmenmikata.jpg)
   prints XX0000000. They support field identity and uppercase representation,
   not allocation rules. The National Printing Bureau's
   [Passports](https://www.npb.go.jp/en/products/tech/passports.html) page
   (no visible publication/update date) explains the 2025 generation's
   polycarbonate data page and centralized personalization at NPB, replacing
   local office personalization. It does not publish a new national numbering
   grammar. The code neither infers the generation from a prefix nor applies
   a date cutoff to either family's number.

3. **Exact alphabet — CORROBORATED representation; UNSOURCED allocation
   residual (`jp-passport-alphabet-allocation`).** Prefectural text explicitly says English letters and digits,
   while its official illustrations use uppercase A–Z and ASCII decimals.
   All A–Z and 0–9 are admitted in their respective positions, with no invented
   reduced alphabet, prefix/gender/validity mapping or zero ban. The accepted
   6,760,000,000 strings include unallocated or nonissued combinations. Their
   acceptance has a false-positive cost but avoids an unsupported allocation
   guard. Uppercase exact input is a representation policy, not a claim that
   an unnormalized transcription identifies a different document.

4. **Renewals receive another number — SOURCED.** Japan's Ministry of Foreign
   Affairs,
   [Passport Number upon Passport Renewal](https://www.mofa.go.jp/ca/pss/page24e_000319.html),
   12 October 2021, states: “When renewing a passport, the previous passport
   number cannot be retained for the new one.” A passport number identifies
   a document rather than its holder permanently. This supplies no separate
   checksum, series allocation or validation lookup and adds no rejection.

5. **Historical/document-class limits.** These live prefectural pages describe
   ordinary passports, not an exhaustive history or every official/diplomatic,
   emergency or return-travel document. The reviewed prefectural descriptions,
   NPB generation page, MOFA renewal guidance and focused official searches
   did not establish a defensible additional grammar for those classes or
   pre-machine-readable archival books. Their complete coverage remains
   blocked pending identifier-specific evidence. Rejecting text outside this
   bounded API is not an assertion that no historical document used it.
   No distinction between PP/P document types is inferred from the number.

6. **Exact-input and sensitive-data policy.** No trimming, separators, Unicode
   normalization, case conversion or OCR repair is performed. Resource bound
   precedes alphabet, width and positional checks. String conversion and JSON return canonical text. Select the masked format for display. Explicit `value()`,
   `compact()` and Raw formatting disclose it. Sensitive parameters protect diagnostic traces.
   Typed framework fields support editing and persistence.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

Generation is **LEXICAL_ONLY**: two uppercase ASCII letters, then seven digits,
with two letter draws and seven digit draws from the existing portable RNG.
The independent source formation statement, official illustration context and
pre-code seed anchors qualify this subset separately from the validator.
Explicit seeds leave global MT unchanged; a null seed consumes the established
single global seed draw. The optional clock is ignored. No assigned/unassigned,
fictional-holder, reserved-number, uniqueness or authenticity assurance follows;
synthetic output may coincide with an issued number. No complete finite-seed
coverage claim is made for the lexical envelope.

**Pinned comparison and MRZ boundary.**

The digest-verified stdnum-js 1.16.0 archive at commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b` contains `src/jp/passport.ts`,
accepting two uppercase letters plus seven digits. Its Microsoft, sample-data
site and Wikipedia references are comparison material only; no sample-data
collection was consulted. It normalizes selected separators; this API retains
the exact-input passport contract. Python supplies no adopted passport rule.

In the official 2025 specimen, the national number ZZ1000001 and its separate
ICAO MRZ control 2 are distinct fields. The national last digit is unrestricted;
neither that control nor any MRZ composite control is enforced here. The existing
[`TravelDocument\Td3`](travel-and-post.md#td3-passport-machine-readable-zones) parser and shared core remain unchanged.

<a id="jp-postcode-provenance"></a>

## Japanese postal code

`jp.postcode` · `Stdnum\JP\Postcode`

`jp.postcode` is Japan Post’s 郵便番号. In its postal-code manual the postal operator states “7けたとします。（3けた目と4けた目の間にハイフンを入れます。）” and specifies Arabic digits. Its UTF-8 data specification identifies the current field as seven half-width numeric characters, separate from the legacy postal number. **SOURCED** for seven digits, compact data spelling and the 3–4 postal hyphen. The UPU supplies 112-0001 and shows both area and office examples. The postal mark 〒, address text, full-width typography and alternative punctuation are outside this data profile. [Japan Post, postal-code manual](https://www.post.japanpost.jp/service/search/zipcode/zipmanual/p04.html) · [Japan Post, UTF-8 fields](https://www.post.japanpost.jp/service/search/zipcode/download/utf-readme.html) · [UPU, Japan](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/jpnEn.pdf)

**Period, exceptions and generation.** Japan Post introduced the new system in February 1998. Former three- and five-digit numbers appear in the manual’s account of the transition. Dedicated large-recipient, post-office box and building codes also use seven positions. The lexical Faker left-pads a single seven-digit draw. The parser cannot infer building, floor or assignment from the spelling and does not convert legacy numbers. [Japan Post, introduction of the new system](https://www.post.japanpost.jp/service/search/zipcode/zipmanual/p03.html) · [Japan Post, special assignments and legacy codes](https://www.post.japanpost.jp/service/search/zipcode/zipmanual/p04.html)

[source-1]: https://www.houjin-bangou.nta.go.jp/en/setsumei/
