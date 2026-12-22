# Canada

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [British Columbia Personal Health Number](#ca-bc-phn-provenance)
- [British Columbia provincial sales tax registration number](#ca-bc-pst-provenance)
- [Canadian Business Number format-only validation](#ca-business-number-provenance)
- [Canadian CRA Individual Tax Number: format-only](#ca-itn-provenance)
- [Canadian CRA Temporary Tax Number: format-only](#ca-ttn-provenance)
- [Canadian CRA trust account number: lexical](#ca-trust-account-number-provenance)
- [Canadian full GST/HST program-account lexical identity](#ca-gst-hst-provenance)
- [Canadian passport numbers: current and corroborated historical families](#ca-passport-provenance)
- [Canadian postal code](#ca-postal-code-provenance)
- [Canadian Social Insurance Number structural validation](#ca-sin-provenance)
- [Québec sales tax registration number](#ca-qst-provenance)

<a id="ca-bc-phn-provenance"></a>

## British Columbia Personal Health Number

`ca.bc_phn` · `Stdnum\CA\BcPhn`

**Encoded fields.** The [BC Ministry of Health PHN check routine, §3.0][source-1] separates the final check digit from the first nine digits of the ten-digit PHN. `body(): string` and `checkDigit(): string` return those supplied fields. Neither indicates insurance coverage or eligibility.

**PARTIAL.** The provincial Ministry of Health administers the Provincial Client Registry. Its application rules say “The PHN is transmitted as a 10-digit number.” The first digit identifies the provincial series. The checked field identifies a person in health systems. This class uses the Canadian Person facet. String conversion and JSON return canonical text. Select the masked format for display. [BC Ministry of Health, Volume 4B, version 3.7, 20 February 2026, §3.0, pp. 37–38][source-1]

- **Width, alphabet and leading digit.** **SOURCED.** The ministry says the first digit is “always 9”. Keep the other nine ASCII digits, including any interior zeros. Extra digits and transcribed separators outside the documented forms fail. [Current PCR specification §3.0][source-1].

- **Card display and historical transport.** **SOURCED.** Services Card specimens label the printed field “Personal Health Number” and group digits with single spaces at 4–3–3. The April 2010 HealthNetBC catalogue uses a numeric 13-position field and shows three leading zeros before the ten-digit PHN. Accept those complete spellings and return ten canonical digits. A partly padded transport field or misplaced space loses the documented representation. Printed card mock-ups establish grouping only. [Provincial card designs, p. 10](https://docs.openinfo.gov.bc.ca/d7536014a_response_package_ctz-2013-00252.pdf), [HealthNetBC v3.3 §§3.1–3.2](https://www2.gov.bc.ca/assets/gov/health/practitioner-pro/software-development-guidelines/legacy/volume-4-hl7-message-catalog.pdf).

- **Control.** **SOURCED.** Positions 2 through 9 have respective weights 2, 4, 8, 5, 10, 9, 7 and 3. Subtract the weighted sum's remainder modulo 11 from 11. Compare the resulting integer directly with the final digit. Results ten and eleven cannot match any decimal digit. Both editions supply worked examples. Independent synthetic vectors vary each position and exercise every proposed control digit. [PCR pp. 37–38][source-1], [HealthNetBC §3.2](https://www2.gov.bc.ca/assets/gov/health/practitioner-pro/software-development-guidelines/legacy/volume-4-hl7-message-catalog.pdf).

- **Assignment, exceptions and generation.** **UNSOURCED** for allocation, eligibility, an unrestricted public test range or other historical encodings. An unassigned value with a matching control passes. The source examples demonstrate arithmetic and presentation. They do not designate a production-safe pool for creating patient identities. No patient existence or eligibility query was made. Earlier issuer-specific exceptions remain an open risk.

Python's ca.bc_phn and JavaScript's ca.bc_bhn correspond to this same provincial field. String conversion and JSON return canonical text. Select the masked format for display.

**Native test-data construction.** PCR prefix 9 and seven padded decimal positions. Use a final body digit of zero unless its residue is 0 or 1, when one makes the check representable. Append the one-digit PCR control. Under the PCR weights, changing the final body digit from 0 to 1 adds three, making the two exceptional residues representable.

<a id="ca-bc-pst-provenance"></a>

## British Columbia provincial sales tax registration number

`ca.bc_pst` · `Stdnum\CA\BcPst`

**PARTIAL, FORMAT_ONLY.** The B.C. Ministry of Finance issues the provincial sales tax (PST) number when it approves registration to collect the province's retail sales tax. A registrant can register several locations together or separately. Its federal business number is a distinct field in the application. The scheme has the Tax facet and is scoped to British Columbia within Canada. [B.C. Ministry of Finance, Register to collect PST][source-2].

- **Prefix, alphabet, width and presentation.** **SOURCED.** The Ministry states “Your PST number is 11 characters long and is in this format: PST-1234-5678.” This counts eleven significant characters. The displayed example adds two hyphens. Accept uppercase PST plus eight ASCII digits, compact or with exactly both hyphens, preserving every zero. The compact value includes PST. Explicit Separated formatting returns the Ministry’s spelling. Bare digits lack the scheme prefix. [After you register][source-2].

- **Historical boundary.** **SOURCED.** British Columbia reimplemented PST on 1 April 2013 and expressly required businesses with an old PST number to obtain a new account. The qualified contract is for this reinstated scheme. The previous numbering system and numbers from other provinces are outside its documented coverage. [B.C. Ministry of Finance, March 2013 notice](https://news.gov.bc.ca/releases/2013FIN0044-000565).

- **Control, allocations and reality.** **UNSOURCED** for a digit control, special reserved prefixes, zero exclusions or old-to-new conversion. The registration instructions and FIN 400 return identify the account without prescribing such checks. The Ministry's illustrated number independently anchors the format. Synthetic serials can match unallocated numbers or a mistyped terminal. Issuance and sole-proprietor existence were not tested. The cited material supplies no qualified fictional allocation domain for generation. [B.C. PST registration][source-2], [FIN 400 return](https://www2.gov.bc.ca/assets/gov/taxes/sales-taxes/forms/fin-400-provincial-sales-tax-return.pdf).

The registrar accepts sole proprietors. String conversion and JSON return canonical text. Select the masked format for display. Explicit raw and separated disclosure preserve the identification field. The JavaScript ca.pst comparator models this BC shape with broader separator normalization. Validation performs no account lookup and confers no authority to collect or claim an exemption.

The LEXICAL_ONLY Faker samples the reinstated scheme's PST prefix and eight zero-padded decimal digits in one draw from 0–99999999. Sampling confers no right to collect PST and cannot establish a currently registered account.

<a id="ca-business-number-provenance"></a>

## Canadian Business Number format-only validation

`ca.business_number` · `Stdnum\CA\BusinessNumber`

[0-9]{9}; bounded outer ASCII whitespace; all zeros remain parser-accepted.

**Generation.** Inclusive 1..999999999 rendered as exactly nine ASCII digits. All-zero placeholder excluded by library sampling policy.

| Rule or decision | Grade | Source and exact applicability |
| --- | --- | --- |
| BN identity, CRA issuer and numeric fixed width nine | SOURCED | GC standard §§1.2–1.3 and Appendix A, effective 2024-05-07, page 2026-03-13; exact BN field, not a SIN or program account |
| Base BN distinguished from BN9/program 2/reference 4 | SOURCED | CRA program-account page, 2026-09-03; separate BN, GST/HST and payroll examples |
| Primary Tax purpose only, without holder/status inference | Library decision | Deliberately conservative type scope; the source describes multiple business legal forms and the digits do not classify a holder |
| ASCII grammar, six outer trim bytes and exact reason precedence | Library decision | Library input contract; not a claim that CRA uses these presentation policies universally |
| Canonical text and explicit Raw/Masked presentations | Library decision | Shared presentation contract |
| Original 128-byte bound, bounded retention and sensitive trace parameters | Library decision | Validation and typed failures / Privacy and disclosure resource and privacy contract |
| Acceptance without checksum, serial or allocation restriction | UNSOURCED acceptance residual | `ca-bn-formation` in `Registry\Provenance`; complete applicable BN formation was not obtained in the recorded bounded source acquisition |

**False positives and detection ambiguity.** Ten possibilities at each of nine
positions give **1,000,000,000 canonical strings**. This is a mathematical grammar
size, not an issued BN count, allocation range or error-rate estimate. Accepted
strings may fail unknown issuer controls, be unallocated or lack a business/tax
account. Nine-digit SIN, ITN, TTN, US SSN/EIN/ITIN/ATIN, Australian company/tax
numbers and other supported national company/tax identifiers can share digits.
No lexical overlap establishes holder identity or tax jurisdiction. BN has zero
corroboration and may add candidates, ties or cross-border ambiguity to detection.
Existing candidate evidence and relative ordering remain intact; explicit type
selection is preferred for this weak lexical domain. A Company, Person or Vat
facet is not inferred from any BN value.

**Evidence from issued numbers.** The government and CRA use the nine-digit example to illustrate the lexical format. It supplies no evidence of assignment, and the library has no live CRA adapter. A bare BN carries the Tax facet and has no VIES route.

**Related identifiers.** A bare BN establishes neither registration for GST/HST nor the existence of a tax account. The separate [GST/HST validator](#ca-gst-hst-provenance) accepts a full RT account. The BN parser does not truncate program accounts to their first nine digits or convert provincial or federal incorporation numbers. Payroll RP accounts, corporate RC accounts and special accounts have separate issuing rules. SIN, ITN, TTN and trust account numbers retain their own types even where their digits overlap.

The tests use the official lexical illustration and synthetic cases for the accepted widths, characters and boundaries. A synthetic value can coincide with an issued BN. The full historical formation rules remain unknown.

`Stdnum\CA\BusinessNumber`, stable ID `ca.business_number`, represents the base
Canadian Business Number (BN), with primary `Kind::Tax` only. The Government of
Canada [Data Reference Standard on the Business Number](https://www.canada.ca/en/government/system/digital-government/digital-government-innovations/enabling-interoperability/gc-enterprise-data-reference-standards/data-reference-standard-business-number.html)
states: “The Canada Revenue Agency is the designated issuing organization for the
BN.” Section 1.2 and Appendix A identify the same nine-digit BN; Appendix A's
element name is Business number, its data type numeric, and both field-length
bounds are nine digits. The standard took effect on 7 May 2024; displayed page
details are 13 March 2026. Its departmental dataset/system scope is not a
complete issuer formation specification. Section 3.2.3's validation requirement
does not disclose an applicable checksum.

The CRA [Program accounts you may need](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html)
page, displayed date 3 September 2026, separately identifies the BN and the
fifteen-character program account: BN9, program identifier 2 and reference 4. Its
examples distinguish `123456789`, `123456789 RT 0001` and `123456789 RP 0001`.
The base illustration is a **format example**, not a worked checksum-positive
specimen or proof that CRA assigned those digits.

<a id="ca-itn-provenance"></a>

## Canadian CRA Individual Tax Number: format-only

`ca.itn` · `Stdnum\CA\Itn`

| Rule or decision | Grade | Source and exact applicability |
| --- | --- | --- |
| Nine digits beginning 08 or 09 | SOURCED | CRA T4FHSA codes 48/51/61 and TFSA codes 48/51/61, exact ITN identity above |
| Primary Person, additional Tax facets | SOURCED | CRA Starting to work: individual tax number, CRA application, income-tax-return purpose; facets describe purpose, not verified identity |
| ASCII lexical grammar, outer six-byte trim and reason precedence | Library decision | Limited input contract; no broader issuer formatting claim |
| Canonical text, string and JSON with Raw/Masked presentations | Library decision | No native grouped format is qualified |
| Original 128-byte refusal, bounded original-input retention and sensitive traces | Library decision | Validation and typed failures / Privacy and disclosure, resource/privacy policy rather than CRA formation |
| Acceptance without extra suffix/control/allocation restrictions | UNSOURCED acceptance residual | `ca-itn-formation` in `Registry\Provenance`; applicable complete formation was not obtained in the directly inspected source set |

**Broad acceptance and false positives.** The grammar contains exactly
**20,000,000 canonical strings**, calculated as two prefixes times ten to the
seventh power. This is a mathematical acceptance-domain size, not a count of
issued ITNs. Some accepted strings may fail an unknown issuer control, be
unallocated, or refer to no taxpayer. Neither a measured false-positive rate nor
assignment, identity, current status or eligibility is known from format checks.

**Open personal reality risk.** No appropriate public personal-number
existence oracle or issued ITN corpus is qualified. No real-person corpus was
collected, scraped or redistributed, and no generated identifier was submitted
to CRA. The issued-population reality gate cannot be demonstrated here; it
remains an explicit open limitation. No absence-of-false-negatives claim follows
from the official lexical description. ITN has no VAT/VIES capability or route.

**Related identifiers.** Use `ca.sin` for Service Canada's SIN, `ca.ttn` for a CRA temporary tax number, and `ca.trust_account_number` for a trust account. The base BN and the [GST/HST program account](#ca-gst-hst-provenance) also have separate validators. DIN remains a coverage gap. Nine-digit US ITINs and SSNs can fit other national lexical forms. ITN, TTN and SIN objects cannot be interchanged based on their digits.

The LEXICAL_ONLY generator selects 08 or 09 and pads a synthetic suffix to seven digits. Qualifying any further formation rule requires an ITN-specific source for the applicable period.

The issuer is the **Canada Revenue Agency (CRA)**. The [rejected T4FHSA individual
records instructions](https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html),
error code **48**, expressly name **“Individual Tax Number (ITN)”** and state:
**“An ITN is a nine (9) digit number beginning with ‘08’ or ‘09’.”** Codes 51
and 61 repeat that structure. The page identifies CRA assignment and individual
tax-return use. Its SIN field name does not make an ITN a Service Canada SIN.
The same page separately attaches Modulus 10 to the **SIN**, not to ITN formation.
It therefore establishes the ITN width/prefix, without supplying an
identifier-specific checksum equation.

The [CRA TFSA rejection help](https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/business-account/help-page-download-rejected-tfsa-individual-records.html),
codes **48, 51 and 61**, independently name ITN and give the same nine-digit
08/09 description. Reread on 2026-11-09: HTML metadata says issued
**2009-12-18**, modified **2017-02-14**; the displayed `gcds-date-modified`
page-details date is **2023-06-28**. Both version signals are retained; neither
is represented as the identifier's allocation date. TFSA eligibility and a
reporting-system rejection do not define universal ITN validity.

The [CRA Starting to work lesson][source-3],
under **What if you are not eligible for a SIN**, names the individual tax number,
CRA application and personal income-tax use. It states **“An ITN starts with
08 and 09.”** Reread on 2026-11-09: issued **2021-11-25**, modified/displayed
**2026-07-15**. The T4FHSA/TFSA alternatives resolve that wording as either
prefix, not simultaneous prefixes. The lesson's personal eligibility discussion
supports purpose metadata; it is not inferred from a syntactically accepted
number.

<a id="ca-ttn-provenance"></a>

## Canadian CRA Temporary Tax Number: format-only

`ca.ttn` · `Stdnum\CA\Ttn`

| Rule or decision | Grade | Source and exact applicability |
| --- | --- | --- |
| Exactly nine digits beginning 01 or 03 | SOURCED | CRA TFSA code 49/77 exact TTN identity above; current NETFILE and Starting to work independently name the prefixes |
| Primary Person and additional Tax facets | SOURCED | CRA Starting to work/NETFILE identify individuals and personal income-tax use; purpose facets do not establish verified identity |
| ASCII characters, outer six-byte trim and exact reason precedence | Library decision | Library input contract; no universal issuer presentation claim |
| Canonical text with Raw/Masked presentations | Library decision | No sourced internal grouping |
| Original 128-byte refusal, bounded retention and sensitive trace parameters | Library decision | Validation and typed failures / Privacy and disclosure, resource/privacy policy rather than CRA allocation |
| Broad acceptance without invented suffix, control or administrative restrictions | UNSOURCED acceptance residual | `ca-ttn-formation` in `Registry\Provenance`; no complete applicable formation/status rule was obtained from the directly inspected source set |

**Broad acceptance and false-positive consequences.** Two prefixes times ten to
the seventh power gives **20,000,000 canonical strings**. This mathematical
lexical-domain size is not an issued TTN count. Some accepted strings can fail
unknown issuer controls, be unallocated, have no holder or be administratively
inactive. No false-positive rate, allocation, identity, expiry or present status
is established. Current use of TTN prefixes is not present-status verification
of a particular value.

**Open personal reality risk.** No appropriate public personal TTN
existence oracle or real-issued corpus is qualified. The reality gate over
issued personal values therefore remains an explicit open limitation. No real
person's TTN was collected or scraped and no constructed value was submitted
to CRA. A document alone cannot prove absence of false negatives. This type
has no VAT/VIES capability or live routing.

**Neighbours.** ITN is the separate format-only `ca.itn`; Service Canada's SIN
is `ca.sin`, and a temporary SIN beginning 9 remains a SIN, not a TTN. The trust
account number is `ca.trust_account_number`. BN and GST/HST have their own validators. DIN remains a coverage gap. US SSN/ITIN
and other nine-digit identifiers can share lexical strings without sharing
their issuing register. ITN/TTN/SIN objects are not implicitly interchangeable.

The LEXICAL_ONLY generator selects 01 or 03 and pads a synthetic suffix to seven digits. Qualifying a checksum requires a TTN-specific rule and its applicable period.

The issuer is the **Canada Revenue Agency (CRA)**. The [CRA TFSA rejection
help](https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/business-account/help-page-download-rejected-tfsa-individual-records.html),
code **49**, explicitly names **“Temporary Tax Number (TTN)”** and says:
**“A TTN is a nine (9) digit number beginning with ‘01’ or ‘03’.”** It identifies
CRA delivery to an individual taxpayer; code 77 repeats the width and prefixes.
The SIN field name does not convert a TTN into Service Canada's SIN, and the
separately stated SIN Modulus 10 formula does not establish TTN arithmetic.

The current [CRA NETFILE service page](https://www.canada.ca/en/services/taxes/income-tax/personal-income-tax/how-file/tax-software/send-return/netfile.html),
under **Who can use the service**, separately names **“A temporary tax number
(TTN) starting with a 01 or 03”**. Reread on 2026-11-09: HTML issued
**2025-07-09**, modified/displayed **2026-02-23**. The stated transmission
window is 23 February 2026 through 29 January 2027. This current TTN use
description is evidence against reading retirement of old reporting errors as
abolition of TTNs. It does not supply suffix formation or certify that every
lexically accepted string is eligible for NETFILE.

The [CRA Starting to work lesson][source-3],
under **What if you are not eligible for a SIN**, names CRA application for a
temporary tax number for individuals filing a return and states **“A TTN starts
with either 01 or 03.”** Reread on 2026-11-09: issued **2021-11-25**,
modified/displayed **2026-07-15**. That context supports personal/tax purpose
metadata. Residence or entitlement cannot be determined from digits.

The [T4FHSA rejection instructions](https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html),
modified/displayed **2026-09-16**, issued **2023-12-20**, were also reread on
2026-11-09. Their ITN-specific lexical passages and SIN-specific checksum
passages are not imported as TTN control rules. No generic source audit or
exhausted BN acquisition was reopened.

<a id="ca-trust-account-number-provenance"></a>

## Canadian CRA trust account number: lexical

`ca.trust_account_number` · `Stdnum\CA\TrustAccountNumber`

T[0-9]{8}; current T##-####-## presentation/case normalization; T00000000 accepted.

**Generation.** T + inclusive 1..99999999 rendered as eight ASCII digits. T00000000 excluded by library sampling policy.

| Rule or decision | Grade | Exact source and applicability |
| --- | --- | --- |
| Fixed T and exactly eight numeric positions | SOURCED | T4013 Trust account number identity quotation; T1061 2023V1 TrustAccountNumber field; RCA corresponding custodian trust account field |
| Printed two/four/two grouping after T | SOURCED | T3APP E(25), p.1 office-use digit cells; p.3 identifies application and non-resident section 216 branch |
| Tax classification only | SOURCED | Enhanced reporting FAQ §1.4 table 1 explicitly identifies TN within tax identification numbers; no Person/Company inference |
| Administrative zero placeholder is format-positive | SOURCED | T4013 Chapter 4, recipient identification and boxes 12/14; no issuance claim |
| ASCII raw/grouped grammar, lowercase/outer trim tolerance, format-before-length precedence | Library decision | Exact representations above; no claim of universal issuer submission grammar |
| Raw canonical text, Masked and Separated output | Library decision | Tier-0 contract and Privacy and disclosure masking; printed layout independently sourced to T3APP |
| 128-byte original-input refusal and safe exception handling | Library decision | Validation and typed failures / Privacy and disclosure; these are resource/privacy policy, not CRA formation rules |
| No extra checksum, serial, leading-zero, allocation or existence restriction | UNSOURCED acceptance residual | `ca-trust-account-number-formation` in `Registry\Provenance`; no applicable complete formation rule was obtained in the inspected source set |

**Acceptance exposure.** The grammar accepts **100,000,000 canonical strings**.
Some can fail unknown issuer controls, be unallocated, or refer to absent or
closed accounts. The number is the mathematical lexical-domain size, not an
issued population or measured false-positive rate. All-zero and other leading
zeros are retained without an invented serial prohibition. Source-qualified
width does not promote this type to checksum-complete validation.

**Missing issued examples.** The FAQ supplies an official illustrative
specimen, not an issued observation. No appropriate public trust-account
existence oracle or issued trust corpus is qualified here. The untested issued
population and unknown formation remain explicit risks; no assertion of zero
false negatives is made. There is no authority call and this `Tax` type has
no relationship to VIES.

**Neighbours.** RCA employer RC accounts are separate (`ca-rc-account` coverage
gap). The CRA [non-resident property guidance](https://www.canada.ca/en/revenue-agency/services/tax/international-non-residents/information-been-moved/disposing-acquiring-certain-canadian-property.html),
modified 2023-06-27 and rechecked 2026-11-07, under Trusts says **“a special
account number will be allocated in the name of the trust”** when no trust
account number is available for that notification. Its representation and TN
relationship remain unresolved (`ca-nonresident-special-account` coverage gap);
no universal special-account coverage or invented matcher is claimed.
BN, GST/HST RT accounts, ITN, TTN and Service Canada’s SIN have separate validators. Their arithmetic does not apply to a trust account number.

A claim about assigned trust numbers or a reserved testing range would require CRA guidance specific to this field and period.

The issuer is the **Canada Revenue Agency (CRA)**. The [enhanced trust reporting
FAQ](https://www.canada.ca/en/revenue-agency/services/tax/trust-administrators/t3-return/enhanced-reporting-rules-trusts-bare-trusts-faq.html),
modified 2026-10-05 and rechecked 2026-11-07, §1.4 table 1, names **“Trust number
(TN)”**, describes **“1 letter followed by 8 numerical digits”**, and illustrates
`T12345678`. This table identifies TN as a tax identification number. It does
not identify the trust as a natural person or incorporated company.

The [T4013 T3 Trust Guide — 2025](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/t4013/t3-trust-guide.html),
modified 2026-02-27 and rechecked 2026-11-07, supplies the fixed letter in its
Trust account number section: **“A trust account number is an alphanumeric
identifier starting with the letter \"T\" and followed by an eight digit number.”**
Chapter 4's recipient instructions and boxes 12/14 explicitly permit
`T00000000` in missing/unassigned-account circumstances. These administrative
instructions justify documenting the placeholder, not treating it as an issued
number or a public generator range.

The CRA [T1061 XML specification](https://www.canada.ca/en/revenue-agency/services/e-services/filing-information-returns-electronically-t4-t5-other-types-returns-overview/t619/t1061.html),
**2023V1, updated 2022-09-27**, rechecked 2026-11-07, names
`TrustInformation/TrustAccountNumber` and says **“Required T + 8 numeric”** and
**“must correspond to the \"Trust account number\" assigned by the CRA”**.
This is exactly TN, not a BN, SIN, ITN, TTN or a different program account.
Assigned-account instructions do not provide serial or check-digit formation.

The [T3APP E(25) application](https://www.canada.ca/content/dam/cra-arc/formspubs/pbg/t3app/t3app-25e.pdf)
is titled **“Application for Trust Account Number”**. Its [landing page](https://www.canada.ca/en/revenue-agency/services/forms-publications/forms/t3app.html)
was modified 2025-11-05. The PDF was retrieved and pages **1 and 3** were rendered
and visually inspected on 2026-11-07. Page 1's office-use field has fixed T,
two digit cells, a hyphen, four digit cells, a hyphen and two digit cells.
This independently supports `T12-3456-78`; extracted text alone does not show
the digit cells. Page 3 also covers the section 216 non-resident application
branch. The applicant's trustee can be an individual or non-individual;
trustee identity is not a facet inferred from the account string.

The T4013 administrative section preserves a trust's number when residency
changes and requires separate numbers for resident/non-resident portions in
the specified section 94 election case. These are account-management rules,
not another lexical form or a date restriction. The archived [April 2013 CRA
announcement](https://www.canada.ca/en/news/archive/2013/04/what-new-trusts.html),
rechecked 2026-11-07, states **“A trust account number is an identifier starting
with the letter “T” followed by an eight-digit number.”** It supports historical
continuity; it is not treated as a current allocation specification.

The [RCA summary instructions](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/payroll/completing-filing-information-returns/t4a-rca-summary.html),
modified 2025-07-03, identify the **“Corresponding custodian trust account
number”** as **“a 9-character account number beginning with the letter T,
followed by 8 numbers”**. The [RCA guide](https://www.canada.ca/en/services/taxes/income-tax/trust-income-tax/retirement-compensation-arrangements-guide.html),
modified 2026-07-20, separately names **“the RC employer account”** and **“the T
custodian trust account”** under Applying for RC and T accounts. Both were
rechecked 2026-11-07. The custodian T branch shares this lexical domain;
the employer's RC account does not.

`TrustAccountNumber::fake()` prefixes `T` to a number from 1 to 99,999,999,
padded to eight digits. It skips the all-zero placeholder. These fixtures
match the format but can coincide with assigned numbers. The evidence does
not establish a reserved test range or a complete issuer checksum rule.

The original Canadian source survey is not repeated. The precise sources above were rechecked; the additional
[EFILE preparation](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/rc4657/chapter-1.html)
and [EFILE errors](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/rc4657/chapter-2.html)
remain recorded acquisition leads for an explicitly attached formation rule,
not newly inspected proof of absent arithmetic.

<a id="ca-gst-hst-provenance"></a>

## Canadian full GST/HST program-account lexical identity

`ca.gst_hst` · `Stdnum\CA\GstHst`

[0-9]{9}RT[0-9]{4}; bounded spacing/case normalization preserves every zero.

**Generation.** Exactly one BusinessNumber Faker call with identical seed/now, followed by fixed RT0001.

All sources below were read publicly on 9 November 2026. Short identity quotations
attach each source to the exact field it supports; no third-party validator code
or undocumented checksum is copied.

Issuer facts and formation residuals receive the three provenance grades below.
The input, presentation and privacy choices described above are explicit library
API policies, not an additional authority-evidence grade.

- **BN9 + program 2 + reference 4; GST/HST `RT`; spaced representation.** SOURCED. CRA, [Program accounts you may need](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html), page 2026-09-03: “A CRA program account number consists of”; the three-width list is followed by the exact identity illustration “123456789 RT 0001 - GST/HST program account number”.

- **Complete GST/HST identity, fifteen characters; Tax/Vat purposes.** SOURCED. CRA, [Required registration, GST/HST memorandum 2-1](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/2-1/required-registration.html), June 2026, page 2026-06-12, paragraphs 52–54 and GST/HST example 3: “The program account number for the business will have 15 characters.” The example explicitly concerns registering a partnership for a BN and GST/HST account.

- **Qualified simplified-account history.** SOURCED. CRA, [Excise and GST/HST News 115](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/news115/news115-excise-gst-hst-news-no-115.html), December 2023, page 2023-12-21, section “A new and unique ‘RT 9999’ program and reference number for simplified GST/HST account”.

- **Issued full-account corpus and observed dates.** SOURCED. CRA, [Confirming a simplified GST/HST account number](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/gst-hst-businesses/digital-economy-gsthst/confirming-simplified-gst-hst-account-number.html), list 2026-11-03/page 2026-11-04: “have been issued GST/HST numbers by the CRA”. This is a bounded issuer-positive publication, not a universal existence oracle.

- **Ordinary checker scope.** SOURCED. CRA, [Confirming a GST/HST account number](https://www.canada.ca/en/revenue-agency/services/e-services/digital-services-businesses/confirming-a-gst-hst-account-number.html), page 2025-04-11: “Enter only the first nine digits of the GST/HST account number.”

- **Broad lexical acceptance without formation or allocation proof, including `RT0000`.** UNSOURCED. The preceding identifier-specific CRA sources were inspected; none supplies a complete BN equation or reference allocation rule. They do not establish that every accepted string could be issued. Residual `ca-gst-hst-formation` records this acceptance cost.

The canonical lexical domain has `10^13` strings (one billion BN strings times
ten thousand references). That is a mathematical domain, not an issued population.
The substantial false-positive exposure includes unassigned BNs/references and
unregistered, deregistered or mismatched holders. Four issuer-positive observations
exercise the rejecting lexical rules but cannot prove the absence of false
negatives across every issued period or representation. The missing universal
full-account existence oracle and unqualified allocation remain open issued-example risks.

Unit vectors are source illustrations or explicit structural constructions.
`012345678RT0001` and `000000000RT0000` test broad lexical acceptance and prove
no issuance. Issuer observations are retained separately.
No external oracle execution or checksum corroboration is claimed.

Related identities: BN9, SIN, ITN, TTN and trust accounts have separate Canadian
types. Other CRA program accounts (including RP/RC/RR/RZ/RM), RCA and special
account identities retain their separately declared coverage gaps. Call `toBusinessNumber()` on a GST/HST account to read its nine-digit BN.
Keep the four digits from `referenceNumber()` to restore the RT account with
`toGstHst()`. Québec has a separate `ca.qst` type. Only its nine-digit SLFI
form supports extraction of a BN. Confirm the [assignment route](../guide/americas-and-australia.md#business-accounts-and-establishments)
and registration status separately.
Use explicit type selection where tax identifiers overlap.

Public regression controls are independently constructed. The issuer observations used for qualification are retained privately. [Canada.ca terms](https://www.canada.ca/en/transparency/terms.html).

<a id="ca-passport-provenance"></a>

## Canadian passport numbers: current and corroborated historical families

`ca.passport` · `Stdnum\CA\Passport`

Country coverage is **PARTIAL**. `Stdnum\CA\Passport`
accepts one uppercase ASCII letter, six decimal digits and two uppercase letters,
or two uppercase ASCII letters followed by six decimal digits. The first family
is issuer-sourced; the earlier family has the corroboration described below.
Every letter and leading zero is preserved. No issuance date is required or
inferred, and neither family is disabled by a clock or inferred expiry date.

This is a sensitive national document-number representation, with Document and
Person facets. It carries no checksum corroboration. No successful parse
establishes authenticity, ownership, holder identity, issuance, registration,
uniqueness, nonassignment, expiry, nationality or travel eligibility.

Source identity matters: an IRCC page
about a foreign passport, a citizenship certificate, UCI or application reference
does not define Canadian passport numbers.

1. **Current positional grammar — SOURCED.** IRCC,
   [Where is my status in Canada document number?](https://ircc.canada.ca/english/helpcentre/answer.asp?qnum=1446),
   modified 3 November 2026, identifies the field under **Canadian passport** as
   “Passport No. / Nᵒ de passport”. It states that new passports since 10 May
   2023 have nine characters: one letter, six numbers, then two letters. The
   [Features of Canada's new passport](https://www.canada.ca/en/immigration-refugees-citizenship/services/canadian-passports/new-passport-features.html)
   page, issued 10 May 2023 and modified 19 March 2026, repeats the sequence in
   the data-page image's title attribute. Its
   [annotated illustrative data page](https://www.canada.ca/content/dam/ircc/images/services/canadian-passports/en-passport-data-page-thumb-large.jpg)
   labels the passport number P123456AA. This is the national number printed in
   the information page, separate from the following MRZ check digit. The
   illustration's printed January 2023 date is not an issuance-date boundary.

2. **Earlier two-letter/six-digit family — CORROBORATED.** Microsoft,
   [Canada passport number](https://learn.microsoft.com/en-us/purview/sit-defn-canada-passport-number),
   metadata dated 13 September 2023, expressly describes the pattern as
   “two uppercase letters followed by six digits”. This is Microsoft's own
   data-classification documentation, not an issuing-authority formation
   specification. Independently, CBSA's
   [Transportation Company Obligations — Guide for Transporters](https://www.cbsa-asfc.gc.ca/trans/guide-eng.html),
   modified 18 September 2024, Part 10.1, names **Canada – Regular Passport**
   and calls the image a “specimen Canadian passport”. Its
   [marked SPECIMEN data page](https://www.cbsa-asfc.gc.ca/trans/images/guide-1b.png)
   shows ZE000774. The official specimen supports the historical family's
   existence; it alone would not establish its complete grammar. The Microsoft
   description supplies the independent explicit formation claim. No issuer
   text establishing the complete earlier prefix/allocation space was found in
   the reviewed IRCC features/help, CBSA guide or English/French searches.
   This provenance gap is retained, rather than grading the whole type SOURCED.

3. **Historical coexistence and dates — SOURCED context, no date guard.** The
   issuer's [Features of the passport](https://www.canada.ca/en/immigration-refugees-citizenship/services/canadian-passports/about/passport-features.html),
   modified 18 October 2024, describes ePassports from 1 July 2013, with adult
   five- or ten-year validity options. IRCC's
   [2023 design announcement](https://www.canada.ca/en/immigration-refugees-citizenship/news/2023/05/canada-unveils-new-passport-design-with-state-of-the-art-security-features.html)
   preserves older passports until expiry. Thus an older number must not be
   rejected merely because the 2023 family exists. The sources give design and
   transition dates, not a way to derive actual issue/expiry dates from a number.

4. **ASCII letters and digits — sourced representation; allocation residual.**
   The official regular-book illustrations use uppercase Latin letters and
   decimal digits, and the earlier explicit description specifies uppercase.
   All A–Z and 0–9 are admitted in their respective positions; no source here
   enumerates a reduced Canadian passport alphabet or authoritative allocation
   table. I and O are not silently banned or repaired into digits. **UNSOURCED
   residual acceptance:** all 17,576,000,000 current-family strings and all
   676,000,000 earlier-family strings remain structurally eligible, including
   zero-filled and unallocated patterns. This is a lexical envelope, not a claim
   that every prefix or combination has been or can be issued. Narrower
   allocation, all-zero bans and national control characters are not invented.

5. **Document classes — bounded scope and lexical overlap.** The qualified
   ordinary-book families do not establish an exhaustive grammar for diplomatic,
   special, temporary, emergency, refugee or certificate-of-identity documents.
   CBSA Part 10 separately names these documents; its marked specimens include
   [special ZS000276](https://www.cbsa-asfc.gc.ca/trans/images/guide-2b.png),
   [temporary TZ001039](https://www.cbsa-asfc.gc.ca/trans/images/guide-3b.png) and
   [diplomatic ZD000161](https://www.cbsa-asfc.gc.ca/trans/images/guide-12b.png).
   These overlap the accepted earlier syntax. Parsing an overlapping value
   cannot identify its class, and these examples do not qualify every class's
   allocation or history. Unsupported archival families remain an open gap;
   rejected archival text is not a declaration that it was never issued.

6. **Representation and sensitive-data policy.** Input must be the bare number:
   no trimming, separators, case conversion, Unicode folding or OCR repair.
   Resource bounds precede alphabet, length and positional checks. This is the
   same explicit input policy as the existing US/GB passport types. String conversion and JSON
   preserve all characters. Select the masked format to conceal the full number.
   Diagnostic parameters and exception properties redact its contents.

7. **Independent evidence and open issued-example risk.** The initial parser tests use
   independently constructed current and historical strings, positional boundaries,
   published specimen anchors and Python seed fixtures independent of the PHP and JS implementations.
   No real-holder passport dataset, issuance oracle, DVS or government validation
   request was used. Personal issued-population coverage cannot be established
   by these specimens or documents, so false-negative risk remains open.

**Faker and ICAO boundary.**

The Faker emits only the current LddddddLL structural subset, with nine existing
portable RNG draws in positional order. Explicit seeds leave global MT untouched;
a null seed consumes the established single global seed draw. The optional clock
has no effect. The generator guarantees no unallocated or fictional-holder
number, reserved test value, uniqueness, document authenticity or travel validity;
synthetic text can coincide with an issued number.

This type does not parse an MRZ or append its control digit. ICAO's TD3 document
number field and separate check digit are handled by the existing
[`TravelDocument\Td3`](travel-and-post.md#td3-passport-machine-readable-zones), whose implementation is unchanged.

**Pinned JS comparison.**

The inspected stdnum-js 1.16.0 module, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, accepts the same two lexical
families. It normalizes selected separators through `cleanUnicode`; this API
keeps the established exact-input passport policy. Its Microsoft/Wikipedia/
issue-tracker references do not turn the historical family into issuer-sourced
formation evidence. JS is comparison material only; it supplies no authority
for rejecting a Canadian number or declaring a passport genuine.

<a id="ca-postal-code-provenance"></a>

## Canadian postal code

`ca.postal_code` · `Stdnum\CA\PostalCode`

Canada Post names the field as a “six-character code defined and maintained by Canada Post Corporation” and gives the form ANA NAN. It excludes D/F/I/O/Q/U in every letter position and W/Z initially. Its example K1A 0T6 identifies both the letter positions and a meaningful zero. The first three characters are the Forward Sortation Area and the last three the Local Delivery Unit. Rural, urban, territorial and special codes retain this envelope. H0H 0H0 is a published seasonal service address. **SOURCED** for these rules and for the space in print. [Canada Post conversion file reference guide, p. 12](https://www.canadapost-postescanada.ca/cpc/doc/en/marketing/postal-code-conversion-file-reference-guide.pdf) · [Canada Post addressing guidelines, pp. 4, 40–42](https://www.canadapost-postescanada.ca/cpc/doc/en/support/addressing-guidelines.pdf) · [Canada Post Santa service](https://www.canadapost-postescanada.ca/cpc/en/our-company/write-letter-to-santa/letters-from-around-the-world.page)

`ca.postal_code` accepts the six compact characters or one ASCII space between the two groups. Lowercase ASCII letters normalize to uppercase. Input has no hyphens, tabs or additional whitespace. Canonical text is compact uppercase. Separated presentation restores the space. The synthetic Faker draws each of the six characters in position order from its permitted alphabet. Combinations absent from the assigned population will pass. The qualified family covers the alphanumeric system only. Canada Post offers separate postal-address data and lookup for assignment and address matching.

For a nonempty compact value entirely within the field alphabet, wrong width yields `InvalidLength`. Other malformed spellings yield `InvalidFormat`. Inputs over the common byte limit receive the library’s resource refusal first. [Validation and typed failures](../development/architecture.md#validation-and-typed-failures)

<a id="ca-sin-provenance"></a>

## Canadian Social Insurance Number structural validation

`ca.sin` · `Stdnum\CA\Sin`

**Encoded fields.** [Service Canada’s guidance on temporary residents](https://www.canada.ca/en/employment-social-development/services/sin/receiving-updating.html) says “Your SIN starts with "9"”. `usesTemporarySeries(): bool` reports that leading digit only. The number cannot establish actual expiry, residence or permission to work. A different prefix gives no guarantee of permanent status.

| Rule / facet | Source, issuer and period | Grade and limitation |
| --- | --- | --- |
| Exact SIN identity, nine digits and Service Canada issuance | Service Canada SIN page, modified 2026-10-09; SIN Code of Practice, modified 2026-03-24; CRA payroll guidance; exact SIN naming above | SOURCED identity/width. The ASCII input boundary is library policy. |
| Modulus 10 numerical check distinct from CRA-record existence | CRA rejected T4FHSA table, modified 2026-09-16, errors 3/44 versus 46 | SOURCED named numerical check, not registry verification. |
| Luhn weights 1,2,1,2,1,2,1,2, final control, fold>9 and modulo 10 complement | Explicit structural contract; python-stdnum 2.2 ca.sin/Luhn and stdnum-js corroboration | CORROBORATED exact orientation. Current CRA text does not reproduce the full equation; complete historical/current issuer applicability remains open. |
| Historical 0/8 exclusions with PCG zero exception, former 3 restriction removed | CESP bulletin 2008-282, 2008-01-04, Appendix C amendment | SOURCED historical program rule only; no universal modern prefix exclusion is inferred. |
| Broad initial 0–9 acceptance except all-zero | Deliberate structural policy after bounded current/historical review above | UNSOURCED allocation completeness; 19,999,999 accepted 0/8 strings, plus other unassigned/exceptional possibilities. |
| All-zero absence placeholder refusal | CRA T4FHSA errors 2/3 beneficiary instruction | SOURCED placeholder identity; not a holder/allocation inference. |
| Leading 9 context does not encode actual expiry or present authorization | Service Canada SIN page and CRA payroll guidance | SOURCED administrative context; no status API or clock-dependent validation. |
| 3-3-3 hyphen and space presentation | CRA T1287 identification guidance and educational SIN payroll example | SOURCED presentation examples only, not checksum-positive or issued specimens. |
| Person and Tax purpose facets | Service Canada SIN identity and Code of Practice tax-filing purpose | SOURCED purpose, not identity/citizenship/holder classification. |
| Outer ASCII whitespace,128-byte bound, exact grouping, reason order and shared mask | Explicit library policy; InputBound/Mask and Privacy and disclosure | Library normalization/privacy policy, not allocation restrictions. |
| Prefix 1–7/two-draw structural Faker subset | Explicit bounded generator policy plus corroborated forward equation | No issuance, reservation, uniqueness, fictional-holder or eligibility guarantee. |

There is no public personal existence oracle used by this project. The missing
real-number reality test is an explicit **open issued-example risk** for every rejecting
structural rule. Official identity text and synthetic arithmetic do not prove
absence of false negatives among all issued SINs. Complete historical allocation,
exceptional series, registry existence and holder association remain unverified.
The exact-orientation and broader-prefix residuals are visible per constant in
[the provenance inventory](../../PROVENANCE.md).

[Service Canada, Social Insurance Number](https://www.canada.ca/en/employment-social-development/services/sin.html)
names the subject as a “9-digit identifier known as Social Insurance Number
(SIN).” The page's metadata records modification 2026-10-09. This is the personal
identifier issued by Service Canada, rather than a Canadian Business Number
(BN), a CRA individual tax number (ITN), temporary tax number (TTN), trust account
number or US Social Security Number. The [SIN Code of Practice](https://www.canada.ca/en/employment-social-development/services/sin/reports/code-of-practice.html),
modified 2026-03-24, states: “The SIN is a unique 9-digit number.” It separately
describes Service Canada's administration and SIN use for tax filings. These
sources support primary Kind::Person and additional Kind::Tax. They do not
support Company or Vat facets, nor any holder characteristics inferred from text.

[CRA, Rejected T4FHSA individual records or annual information returns](https://www.canada.ca/en/revenue-agency/services/tax/registered-plans-administrators/first-home-savings-account/rejected-t4fhsa-individual-records-annual-information-returns.html),
modified 2026-09-16, calls error 3 “Recipient SIN does not meet numerical
verification standards” and identifies the numerical check as “Modulus 10
(Mod 10) check digit formula.” Error 46 separately concerns absence from CRA
records, including issuance/transmission delays. A passing numerical check
therefore cannot stand in for the record-existence check.

[CESP/PCEE-2008-282, 4 January 2008](https://www.canada.ca/en/employment-social-development/services/student-financial-aid/education-savings/resp/resp-promoters/bulletin/2008-282.html)
amends the March 2007 ITS 4.4 Appendix C, whose section is explicitly “SIN / BN
Validation.” The amendment removes 3 from a preceding 0/3/8 exclusion, retaining
0/8 for that program while saying “PCG SINs can begin with 0”. Its separate BN
statement prevents importing the SIN restrictions into BN. This is historical,
program-specific evidence with an explicit exception, not a demonstrated universal
modern SIN allocation exclusion. The cited bulletin describes the amendment. The underlying ITS 4.4 text was unavailable for direct inspection.

The [current CRA payroll guidance](https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/payroll/set-up-new-employee/social-insurance-number.html)
names the exact social insurance number and distinguishes temporary series
beginning with 9; it requires an employer to inspect the actual immigration
document. Service Canada's current guidance also discusses leading 9 in context.
Neither gives an expiry date in the digits, nor establishes the holder's present
authorization from a structural string. Initial 9 passes Luhn like other digits;
there is no status, expiry, geographical, nationality or citizenship getter.

[CRA T1287 identification instructions](https://www.canada.ca/en/revenue-agency/services/tax/international-non-residents/film-media-tax-credits/non-resident-actors/form-1287-application-a-non-resident-actor-a-reduction-withholding-tax-on-income-earned-canada.html)
name the “Social insurance number or Individual tax number” field and show a
nine-digit example with hyphens. This sources that presentation for the SIN
explicitly named in the field; it does not merge SIN and ITN algorithms.
[CRA, Starting to work — Learn about your taxes][source-3]
uses the illustrative payroll field “SIN (referenced as Employee ID): 123 456
789”. This sources 3-3-3 spaces. Both formatting examples are illustrations,
not an assertion of checksum validity, issuance or real identity. In particular,
the illustrative digits ending 789 are not used as a checksum-positive anchor.

[python-stdnum 2.2 documentation](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.ca.sin)
and its tagged [ca.sin implementation](https://github.com/arthurdejong/python-stdnum/blob/2.2/stdnum/ca/sin.py)
were inspected for behavior only: nine digits, Luhn, hyphen presentation and a
0/8 rejection. [stdnum-js ca/sin.ts](https://github.com/koblas/stdnum-js/blob/main/src/ca/sin.ts)
uses nine digits and Luhn with no corresponding 0/8 ban. Both accept broader
separator normalization than this library's exact grammar; JavaScript uses a
Unicode cleaner. The JavaScript project credits python-stdnum for many checksum
sources, so agreement is one lineage witness rather than independent issuer
verification. No LGPL implementation is copied, translated, vendored or linked;
only output observations and mathematical facts are used. The exact URLs,
retrieved source digests and timing are retained in delivery evidence.

<a id="ca-qst-provenance"></a>

## Québec sales tax registration number

`ca.qst` · `Stdnum\CA\Qst`

`variant(): Stdnum\CA\QstVariant` distinguishes the `General` (TQ), `Specified` (NR) and `NineDigit` layouts. The last case alone cannot establish SLFI status. `accountSuffix(): ?string` returns all four digits after TQ, including zeros, or `null` on either other layout. Neither method checks the account with Revenu Québec.

**PARTIAL, FORMAT_ONLY.** Revenu Québec identifies the general Québec sales tax (QST/TVQ) registration number, the specified registration system for certain suppliers outside Québec, and a federal administration exception. The primary facet is VAT with a Tax facet. A QST registration is distinct from a federal GST/HST program account, Québec enterprise number and federal Business Number. One limited QST branch uses the same nine digits as another registration. [Revenu Québec, QST number field][source-4], [registration systems](https://www.revenuquebec.ca/en/businesses/consumption-taxes/gsthst-and-qst/special-cases-gsthst-and-qst/suppliers-outside-quebec/qst-registration-for-suppliers-outside-quebec/).

- **General system.** **SOURCED.** The service calls for “ten digits followed by the letters TQ and four more digits”. The taxi instructions give the fictional specimen `1234567890TQ0001` and prescribe two, four and four digits spaced on the first line, with TQ and four digits on the second. Accept compact ASCII or that complete grouping with LF or CRLF. A single space can transcribe the line boundary. The on-paper TQ is uppercase. Remove only those recognized separators and keep all zeros. [QST number field][source-4], [mandatory taxi display and example](https://www.revenuquebec.ca/en/businesses/sector-specific-measures/mandatory-billing/remunerated-passenger-transportation-mandatory-billing/summary-of-obligations-mandatory-billing-taxi/qst-registration-number-taxi-mandatory-billing/).

- **Specified system.** **SOURCED** for the regime and prefix. Section 477.5 assigns the specified registration and ends it when general registration takes effect. The issuer’s joint-election guidance describes a listed registrant “whose registration number begins with” NR. **CORROBORATED** for exactly eight digits (`ca-qst-nr-width`). The issuer's 23 November 2026 “QST registration number” column displays NR followed by two groups of four digits, including leading zeros. Accept `NRdddddddd` or `NR dddd dddd` and preserve all eight digits. The regime began applying to some suppliers on 1 January 2019. The cited statute, issued examples and administrative guidance leave open the risk of a different past or future width. [Act respecting the Québec sales tax, §§415, 477.5](https://www.legisquebec.gouv.qc.ca/en/document/cs/T-0.1) · [Issuer’s prefix instruction](https://www.revenuquebec.ca/en/businesses/consumption-taxes/gsthst-and-qst/special-cases-gsthst-and-qst/principals-and-agents-mandators-and-mandataries/) · [Public registration table](https://www.revenuquebec.ca/en/businesses/consumption-taxes/gsthst-and-qst/special-cases-gsthst-and-qst/suppliers-outside-quebec/list-of-suppliers-outside-quebec-that-are-registered-for-the-qst/) · [Start of the specified regime](https://www.revenuquebec.ca/en/businesses/consumption-taxes/gsthst-and-qst/itcs-and-itrs/).

- **Selected listed financial institution (SLFI).** **SOURCED.** Revenu Québec describes a nine-digit QST registration identical to the GST/HST number, administered by the Canada Revenue Agency. Accept nine ASCII digits and preserve their zeros. This creates deliberate ambiguity with unrelated nine-digit numbers. Parsing cannot establish SLFI status or equality to a particular holder's federal account. A full RT-suffixed federal account has its own contract. [Revenu Québec, SLFI note][source-4].

- **Controls and allocation.** **UNSOURCED.** The issuer’s guide SW-340-V §2.2 describes remote status responses. It does not specify a local checksum. The inspected registration, taxi, SLFI and supplier guidance likewise do not specify a universal control equation, forbidden zero suffix, complete historical range or a fictional allocation domain. All terminal digits and zero groups remain admissible. JavaScript 1.16.0 checks a weighted equation, rejects suffix 0000 and accepts other two-letter markers on the ten-digit branch. None of those behaviors qualifies an additional issuer rule. [Revenu Québec SW-340-V](https://www.revenuquebec.ca/documents/en/formulaires/sw/SW-340-V%282019-05%29.pdf).

**Fiscal representation.** FP-2506 (2021-04), parts 1–2, records the mandator and mandatary separately. The mandatary’s account box prints TQ. The joint election concerns responsibility for collecting, reporting and remitting tax. Revenu Québec excludes a listed NR agent from that election. MR-69 uses a professional representative number assigned on enrolment in My Account for professional representatives. Bulletin TVQ. 423-1/R3 (26 March 2024), §11 identifies DQ as a charity’s partial rebate claim. These documents identify no fourth QST registration format. [FP-2506, pp. 1 and 3](https://www.revenuquebec.ca/documents/fr/formulaires/fp/FP-2506%282021-04%29.pdf) · [Principal and agent guidance](https://www.revenuquebec.ca/en/businesses/consumption-taxes/gsthst-and-qst/special-cases-gsthst-and-qst/principals-and-agents-mandators-and-mandataries/) · [MR-69-V](https://www.revenuquebec.ca/en/online-services/forms-and-publications/current-details/mr-69-v/) · [Bulletin §11](https://www.publicationsduquebec.gouv.qc.ca/fileadmin/produits_en_ligne/Fiscalite/pdf/T0_1A423T1R3BULB.pdf)

Reopen NR width on an issuer field specification covering the relevant issue periods or an issued counterexample outside the observed width. A fiscal-representation exception needs a dated instruction naming the actual QST registration field, its applicable arrangements and an independently witnessed registration. A distinct administrative identifier needs separate scope. Python 2.2 has no QST module. The pinned JavaScript tests exercise only the ten-digit branch. [JavaScript source and tests](https://github.com/koblas/stdnum-js/tree/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ca)

The offline reality corpus keeps one corporate NR registration fact, with attribution to the dated issuer publication. The ordinary branch has an issuer illustration. The SLFI rule has documentary support. Personal and branch-wide issuance remain open reality risks. String conversion and JSON return canonical text. Select the masked format for display. The sources identify no reserved fictional range.

The Faker uses the general-system lexical form. Ten decimal digits, including significant leading zeros, precede the fixed TQ0001 branch shown in the taxi illustration. The numeric body is constructed in two five-digit groups. Fields may coincide with an issued registration. The generator supplies no QST control arithmetic or active-registration claim. Specified-system NR and federal SLFI registrations remain outside this population.

[source-1]: https://www2.gov.bc.ca/assets/gov/health/practitioner-pro/software-development-guidelines/conformance-standards/vol-4b-app-rules-pcr.pdf
[source-2]: https://www2.gov.bc.ca/gov/content/taxes/sales-taxes/pst/register
[source-3]: https://www.canada.ca/en/revenue-agency/services/tax/individuals/educational-programs/starting-work.html
[source-4]: https://www.revenuquebec.ca/en/online-services/tools/application-programming-interface-api-used-to-validate-a-qst-registration-number/
