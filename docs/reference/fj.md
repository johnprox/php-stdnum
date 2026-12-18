# Fiji

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

<a id="fj-tin-provenance"></a>

## Fiji taxpayer identification number

`fj.tin` · `Stdnum\FJ\Tin`

**Encoded fields.** `registrationPrefix(): string` returns the first two digits. `usesTposFormat(): bool` identifies the ten-digit registration format in the [FRCS April 2025 brochure][source-1]. The FRCS table on p. 2 lists historical nine-digit series for individuals (01–26), partnerships (30), shipping and insurance (40), companies (50), nonprofit organizations (60), estates (70), trusts (75), cooperatives (80) and government (90). The TPOS prefix 29 applies across groups. A nine-digit invoice illustration also starts with 29. Neither the prefix nor the width confirms registration or holder type.

**PARTIAL.** The Fiji Revenue and Customs Service (FRCS) assigns the Taxpayer Identification Number (TIN) to individuals and non-individuals. Its registration guidance calls it a “sequence of unique numbers that consists of 9 or 10 digits”. Tax is primary, with Company and Person facets. Existing taxpayers continue to use registrations issued before November 2019. TPOS issues the same tax identity under a new numbering scheme. The joint FRCS/FNPF card can display separate identifiers for the two agencies. [FRCS registration guidance](https://frcs.org.fj/our-services/taxation-section/individuals/registrations/) · [FRCS brochure, April 2025][source-1]

- **Historical width and presentation.** **SOURCED.** The old system used nine digits. FRCA's chief executive illustrated grouping as two, five, one and one digit with hyphens. The parser accepts that exact presentation and nine contiguous ASCII digits, preserving all digits in canonical output. Arbitrary spaces or punctuation can conceal transcription errors. Other local written groupings could be rejected. [FRCA interview, 2015, p. 1](https://frcs.org.fj/wp-content/uploads/2018/02/Registration-of-TIN.pdf).

- **Old allocation classes.** **SOURCED** for the classes listed in the 2025 registration table. Individuals use 01–26. The listed non-individual classes use 30, 40, 50, 60, 70, 75, 80 and 90. **UNSOURCED** as a universally rejecting table. FRCS's illustrated supermarket invoice shows the TIN `29-00000-0-5` at nine digits. It is a sample, with no evidence of assignment. Restricting the historical prefix would reject the authority's own presentation. Unlisted prefixes pass and can represent unallocated numbers. [FRCS registration brochure][source-1] · [FRCS VAT Facts, November 2023, p. 2](https://www.frcs.org.fj/wp-content/uploads/2023/11/VAT-Facts-Brochure-01.11.23-Online-Brochure.pdf).

- **Current TPOS series.** **SOURCED.** Ten contiguous digits beginning with 29 for every registration category. The 2022 company self-assessment tutorial's sample acknowledgement labels a ten-digit 29-series field “Taxpayer TIN”. Historical hyphen grouping does not specify a ten-digit presentation. [FRCS April 2025 brochure][source-1] · [FRCS company self-assessment guide](https://www.frcs.org.fj/wp-content/uploads/2023/09/Final-Company-2022-Self-Assessment-Guidelines-2023.pdf).

- **Arithmetic and generation.** **UNSOURCED** for a check equation, allocation limits within the series, or a safe fictional range in the reviewed instructions. Every terminal digit can pass. Assignment and holder identity are unknown. No existence check was performed.

Fixtures exercise both generations, the illustrative VAT invoice, the limits of the prefix evidence and misplaced separators. Default formatting, string conversion and JSON return canonical text. Select the masked format for display. Debug output redacts the identifier. Typed framework fields support editing and persistence.

The LEXICAL_ONLY Faker constructs the current ten-position TPOS profile with the documented 29 prefix and one eight-digit, zero-padded draw. Older nine-digit registrations remain valid under their separate rules. No holder, tax status, historic class or allocation rule is inferred.

<a id="fj-passport-provenance"></a>

## Fijian ordinary passport number, six- and seven-digit families

`fj.passport` · `Stdnum\FJ\Passport`

Six or seven contiguous ASCII decimal digits.

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `fj.passport` accepts
`[0-9]{6,7}`. The two widths express documented input profiles for the
printed number. All digits, including leading zeros, remain in the canonical
string. The passport is a personal travel document with Document and Person
facets. The number alone supplies no generation or travel-status decision.

**SOURCED for issuer, field and document classes.** Fiji's High Commission
identifies the Passport Division as issuer under the Passports Act 2002 and
instructs a renewing traveller to transfer the visa to the “new Passport
number”. The Ministry of Immigration distinguishes ordinary, official,
diplomatic and emergency passports. The application form separately carries
a form serial and a declaration about the previous travel document. The
ordinary passport's data page includes an MRZ. Its control digits have no
qualified role in this standalone field.
[High Commission in New Zealand](https://www.foreignaffairs.gov.fj/fiji-high-commission-new-zealand/fiji-passport/),
[Ministry of Immigration](https://www.immigration.gov.fj/fiji-passports),
[application form](https://www.foreignaffairs.gov.fj/wp-content/uploads/2024/06/PASSPORT-FORM-1.pdf),
[US Department of State, travel documents](https://travel.state.gov/content/travel/en/us-visas/Visa-Reciprocity-and-Civil-Documents-by-Country/Fiji.html).

**CORROBORATED for the bounded decimal widths** (`fj-passport-decimal-widths`).
Danske Bank's *National Identifier List*, p. 4, explicitly specifies “Fiji
Passport Number” and “6 or 7 digits”. In the April 2020 Australian online
visa guide published by Vanuatu's Department of Labour, p. 5, the illustrated
form and confirmation show the same six-digit “Passport number”, country
FIJI. The illustrated issue date is April 2019. The separate transaction
reference, grant number and identity-card question identify other fields.
The sample's six digits and the two decimal templates ground independent
fixtures, including synthetic zero and width boundaries. The seven-digit
width rests on the bank's explicit template. No universal allocation rule
or issuer-issued seven-digit specimen was obtained.
[Danske Bank, p. 4](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf),
[Australian visa guide, p. 5](https://dol.gov.vu/images/OnlineVisa.pdf).

**UNSOURCED for period boundaries and allocation.** Parliament records that
as of August 2019 the pre-electronic machine-readable books were still in
use. The Prime Minister subsequently announced the electronic passport with
a polycarbonate biodata page. The sources do not assign one decimal width
exclusively to each technology. The 2019 ICAO bulletin transmits a specimen
specifically of the emergency document. It cannot establish an ordinary
ePassport series. No national verifier, mandatory prefix, removable separator
or rule for older handwritten books was qualified. The parser can admit
unissued serials or another number of either width and reject a genuine
uncovered generation. No private issuance or holder lookup was performed.
[Parliament, 8 August 2019, p. 2807](https://www.parliament.gov.fj/wp-content/uploads/2023/05/Thursday-8th-August-2019.pdf),
[ePassport launch](https://www.pmoffice.gov.fj/hon-pm-bainimarama-at-the-launching-of-the-e-passport-solution/),
[ICAO EB 2019/10](https://www.caa.ro/uploads/pages/EB_2019_10.pdf).

No issuer-designated test domain was established.
Explicit disclosure preserves the printed digits. String conversion and JSON return canonical text. Select the masked format for display. Parsing cannot establish issuance, assignment,
uniqueness, authenticity, holder identity, expiry or travel eligibility.

**Native generation.**

Six-digit Fijian visual passport field in the receiving specification and worked transaction. Draw 0–999999 and pad to six places. The library selects all six digits. The separate seven-position input and ordinary-book allocation dates are outside the generated subset. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://frcs.org.fj/wp-content/uploads/2025/05/Brochure-Taxpayer-Identification-Number-TIN-April-2025.pdf
