# New Zealand

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [New Zealand domestic bank account number](#nz-bank-account-provenance)
- [New Zealand Inland Revenue number](#nz-ird-provenance)
- [New Zealand ordinary passport numbers, two-letter family](#nz-passport-provenance)
- [New Zealand postcode](#nz-postcode-provenance)

<a id="nz-bank-account-provenance"></a>

## New Zealand domestic bank account number

`nz.bank_account` · `Stdnum\NZ\BankAccount`

**Domestic fields.** `getBankCode(): string`, `getBranchCode(): string`,
`getAccountBase(): string` and `getAccountSuffix(): string` return 2/4/8/4
digits respectively. [IRD 2026/27 §7, p. 99][source-1] names “Bank account
number validation” and requires right justification with zero padding for
its processing fields. For example, `BankAccount::parse('1-10-4-12')->getAccountSuffix()`
returns `'0012'`. The same padding applies after parsing any accepted spelling,
including a 15- or 16-digit domestic number. The original widths are lost.
Unlisted bank and branch combinations also expose their fields. No routing
or checksum assurance follows from reading a field.

**PARTIAL.** The Payments NZ API Centre defines its BECS electronic credit identification field as “An identifier used to uniquely identify the account of a customer at a financial institution”. The Bank facet covers the complete domestic identifier with bank, branch, account base and suffix. It requires no IBAN prefix or international check digits. [Payments NZ, Accounts v3.0.3](https://paymentsnz.atlassian.net/wiki/spaces/PaymentsNZAPIStandards/pages/2944794976/Accounts%2Bv3.0.3)

- **Decimal representation and padding.** **SOURCED.** BECS uses 2-4-7-2, and the older Payments NZ MICR standard provides three suffix slots. BNZ describes 15/16-digit domestic numbers. For delimited input IRD §7 specifies numeric components up to 2/4/8/4, right justified and zero-padded independently. The canonical 18 digits use this IRD representation. Compact 15/16 use the seven-digit domestic base, and compact 18 uses the eight-digit base. A compact 17-digit spelling has no qualified field split. No significant field digits are discarded. [Payments NZ MICR §5.3](https://www.paymentsnz.co.nz/documents/1/MICR_Document_Design_Standards_23_November_2015.pdf), [BNZ file guide](https://www.bnz.co.nz/assets/business-banking-help-support/internet-banking/ib4b-file-format-guide.pdf), [IRD bank-account field](https://www.ird.govt.nz/managing-my-tax/updating-my-details/update-my-bank-account-details).

- **Modern controls.** **SOURCED.** IRD §7 names “Bank account number validation” and the two-stage method. Its 2026/27 A/B bank IDs are 01–06, 10–24, 27, 30, 38 and 88. A below base 00990000 includes the branch with weights 6/3/7/9. B at or above the cutoff omits the branch. Both apply 10/5/8/4/2/1 to the last six base digits, modulo 11. For 08, D uses 7/6/5/4/3/2/1 on the last seven base digits modulo 11. For 25, F uses 1/7/3/1/7/3/1 there modulo ten. A zero residue passes. Bank 31 uses X, accepting every structurally valid combination. C appears in the weight table with no assigned bank. [IRD 2026/27 §7 pp. 99–103][source-1], [IRD 2023/24 §7](https://www.ird.govt.nz/-/media/project/ir/home/documents/digital-service-providers/software-providers/payroll-calculations-business-rules-specifications/payroll-calculations-and-business-rules-specification-2024-v1-1.pdf).

- **Additional historical selectors.** **SOURCED** for the IRD 2016 table. E at 09/0000 weights the final four base digits 5/4/3/2 and last suffix digit 1 modulo 11. G at 26/2600–2699, 28/2100–2149 and 29/2150–2299 weights the last seven base digits 1/3/7/1/3/7/1 and last three suffix digits 3/7/1 modulo ten. E and G repeatedly sum each product's decimal digits to one digit before summing across positions. 33/6700–6799 uses F and 35/2400–2499 uses A/B. The current table omits these entries even though its worked example still demonstrates G. Historical checks apply within their specified branch ranges. Later unreported reassignments remain an open risk. [Archived IRD 2016 RWT/NRWT specification, §8 pp. 12–15](https://web.archive.org/web/20180203023147id_/http://www.ird.govt.nz/resources/7/9/79166d6a-7ce0-42c4-bc85-1f7cbd80491c/rwt-nrwt-spec-2016.pdf).

- **Bank and branch allocation.** **UNSOURCED** for a closed structural list valid across periods. The routing register changes monthly. An unknown combination passes the grammar without a guessed control, which admits fictitious accounts. Detection credits a checksum only for A/B/D/E/F/G. X and unlisted selectors receive format-only confidence. A registered branch, payable account or named holder requires separate evidence. [Payments NZ Bank Branch Register](https://www.paymentsnz.co.nz/resources/industry-registers/bank-branch-register/).

IRD's worked A, D and G examples anchor the independent synthetic fixtures. No bank, payee, or account-existence service was queried. The validator preserves zeros. The authority PDFs and archived original remain private.

The native Faker fixes the IRD algorithm D illustration's bank **08** and branch **6523**. One draw supplies six base digits. The seventh brings their D-weighted sum to a multiple of eleven. If ten would be required, changing the sixth digit by one within the same decade changes the sum by two and always allows a decimal completion. A separate draw supplies three MICR suffix digits. The normal IRD representation left-pads the base and suffix to eight and four positions. This exercises checked account-file formatting with no routing, payee or holder assurance. [IRD 2026/27 §7, algorithm D and worked example][source-1], [Payments NZ MICR §5.3](https://www.paymentsnz.co.nz/documents/1/MICR_Document_Design_Standards_23_November_2015.pdf)

<a id="nz-ird-provenance"></a>

## New Zealand Inland Revenue number

`nz.ird` · `Stdnum\NZ\Ird`

**PASS for the 2026–27 IRD validation specification.** The jurisdiction sheet describes “a unique number issued by Inland Revenue to customers, both individuals and non-individuals”. It serves all registered tax types. `nz.ird` has Tax, Person and Company facets. The business registration number (NZBN) is a separate field. Privacy Act 2020 principle 13 restricts requiring disclosure to the purpose of assignment or a directly related purpose and requires reasonable protection against misuse. [New Zealand jurisdiction sheet, §§I–III](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/new-zealand-tin.pdf), [Privacy Commissioner, principle 13](https://www.privacy.org.nz/privacy-principles/13/).

- **Width and spelling.** **SOURCED.** Eight or nine ASCII digits, or the printed 2-3-3 or 3-3-3 grouping with ASCII hyphens. Older eight-digit numbers survive. The national sheet documents adding one leading zero to the shorter form. Canonical output uses nine digits, including that zero. Punctuation in other positions is rejected. [Jurisdiction sheet, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/new-zealand-tin.pdf).

- **Range.** **SOURCED.** Compare the whole number including its check digit with the inclusive interval 10,000,000 to 200,000,000. The notice of 10 February 2026 raised the former 150-million ceiling. Both endpoints must still pass the control. [IRD change notice](https://www.ird.govt.nz/updates/news-folder/2026/increase-to-ird-number-validation-upper-limit), [Payday Filing File Upload Specification for 2026–27, v1.1 §5.8](https://www.ird.govt.nz/-/media/project/ir/home/documents/digital-service-providers/iir-file-upload-specification/payday-filing-file-upload-specification-2026-2027.pdf).

- **Primary and secondary controls.** **SOURCED.** Pad the body to eight digits. Multiply left to right by 3, 2, 7, 6, 5, 4, 3, 2. The digit is the additive inverse of this sum modulo 11. Only result 10 triggers a second pass with weights 7, 4, 3, 2, 5, 2, 7, 6. A second 10 is invalid. Compare the resulting decimal digit with the supplied last digit. Worked examples include 49091850 (zero), 35901981 (nonzero) and 136410132 (secondary). [Payday specification, §5.8](https://www.ird.govt.nz/-/media/project/ir/home/documents/digital-service-providers/iir-file-upload-specification/payday-filing-file-upload-specification-2026-2027.pdf).

The April payroll guide's example 3 calls 150000026 valid. It invokes the secondary calculation after a mismatched primary digit of 5, then computes 11 minus 6 as 6. Both weight sets actually give 5 for that body. The later July payday v1.1 specification and the April guide’s own normative steps agree on the equations and fallback. The implementation follows those steps. The fixtures cover the discrepancy, each secondary residue, values beyond the old ceiling and checksum failures at both numeric endpoints. A passing checksum does not verify that Inland Revenue assigned the body. No taxpayer record was requested. [Payroll calculations and business rules, §6.1, pp. 97–98][source-1].

**SOURCED finite Faker domain.** Inland Revenue explicitly designates the developer casebook's numbers as manufactured for testing. In table order the first four employee IRD fields in §3.1 are 048125360, 048125379, 048125387 and 048125395. Sample exactly those four using one inclusive 0–3 local draw. The seed-42 result is 048125387. Generation claims extend only to those supplied fictional cases. Assignment, nonassignment and holder identity are outside offline validation. String conversion and JSON return canonical text. Select the masked format for display. [Payday Software Developers' Casebook, §§1.1–1.2 and 3.1](https://www.ird.govt.nz/-/media/project/ir/home/documents/digital-service-providers/payday-software-developers-casebook-july-2024.pdf?modified=20241106034037).

<a id="nz-passport-provenance"></a>

## New Zealand ordinary passport numbers, two-letter family

`nz.passport` · `Stdnum\NZ\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `nz.passport` accepts the
eight-character ASCII family `[A-Z]{2}[0-9]{6}` found on ordinary New Zealand
passports and documented by two receiving services. Six digits retain their
positions, including leading zeros. The LEXICAL_ONLY Faker fixes the observed
EA series and draws six decimal digits.

**The assigned number and the receiving grammar.**

- New Zealand DIA's Director International, presenting at the 2025 ICAO TRIP
  symposium, illustrates a New Zealand
  “PASSPORT / URUWHENUA” biodata page dated 26 August 2005. The ordinary
  example has type P, issuing country NZL and the displayed passport number
  EA followed by six digits, three of them leading zeros. In the lower MRZ
  the number precedes a filler and a check digit. The model date on the
  illustration cannot establish the public issue date of a new edition.
  [ICAO, Chamberlain, ICBWG Update, slide 7](https://www.icao.int/sites/default/files/Meetings/TRIP-Symposium-2025/Presentations/SESSION1/CHAMBERLAIN.pdf).
- bronID's production specification names the field “Passport number” with
  a separate country of issue and defines its NZL entry as “1 or 2 letters
  followed by 6 digits”. Global Data's NZ Passport input instructions say
  “Passport number: 2 letters and 6 digits, or 1 letter and 7 digits.”
  These are two providers' own published input contracts. The shared branch
  corroborates the illustrated two-letter field. Their differing single-letter
  alternatives remain unqualified for ordinary issue. They can refer to the
  same underlying DIA records, and their examples or mock confirmations are
  not independent issuing specifications or live population checks.
  [bronID, NZL passport validation](https://v5.docs.bronid.com/kyb-api/individual-documents-nzl),
  [Global Data, staff passport check, step 3](https://www.globaldata.net.au/solutions/nz-identity-verification/).
- On 10 September 2025 the Department of Internal Affairs (DIA) answered an
  information request specifically about passport-number prefixes and checks.
  The two-uppercase-letter observation on p. 1 belongs to the requester.
  DIA explains on p. 2 that the MRZ contains “both the passport number and
  the issuing country code”. It declined the request for further details
  under section 9(2)(k). The department distinguishes a lexical match from
  a government record check. A passport application reference, the separate
  document class, NZL and an MRZ control do not enter this field.
  [DIA OIA 2526-0211, pp. 1–2](https://www.dia.govt.nz/diawebsite.nsf/Files/OIA-Releases-2025/$file/OIA-2526-0211.pdf).

**Generations and series.**

PRADO lists ordinary models dated March and November 2000, September 2005,
November 2009, January 2016 and April 2021. DIA describes general biometric
issuance in November 2005. The minister publicly released the new design in
November 2009. On 3 May 2021 DIA described a phased introduction of the
polycarbonate design. These are distinct catalogue, specimen and public
release dates. The catalogue and design announcements provide no mandatory
positions for each edition. DIA's description of the 1998 N379 issue confirms a
historical one-letter-plus-digits beginning without establishing full width.
Neither its scope nor one modern example extends the eight-position rule to
the two 2000 designs.
[PRADO ordinary catalogue](https://www.consilium.europa.eu/prado/en/prado-documents/nzl/A/O/docs-per-type.html),
[DIA historical replacement notice](https://www.dia.govt.nz/press.nsf/d77da9b523f12931cc256ac5000d19b6/4bc9600e4f1566a8cc256e85001b9d39!OpenDocument),
[DIA 2005 introduction](https://www.dia.govt.nz/press.nsf/d77da9b523f12931cc256ac5000d19b6/87b380d5390e3b1fcc2570ae00114c3f!OpenDocument),
[2009 public release](https://www.beehive.govt.nz/release/new-style-epassport-released-today),
[PRADO 04001](https://www.consilium.europa.eu/prado/en/NZL-AO-04001/index.html),
[DIA 2021 phase-in](https://www.dia.govt.nz/press.nsf/d77da9b523f12931cc256ac5000d19b6/a6ec02445c0c97bfcc2586ca0000b198!OpenDocument).

In responses dated October and December 2025, DIA lists LL, LK, LM, LT, LB,
RA and RB across partially overlapping issue intervals. LB was issued from
March 2020 to February 2022. RA was issued from August 2021 to February
2024. RB was current **at the time of the October response**. DIA's 2024
service upgrade concerned its application systems. These sources give no
complete, exclusive model-to-prefix mapping or rule for later production
through November 2026.
[DIA OIA 2526-0369](https://www.dia.govt.nz/diawebsite.nsf/Files/OIA-Releases-2025/$file/OIA-2526-0369.pdf),
[DIA OIA 2526-0543](https://www.dia.govt.nz/diawebsite.nsf/Files/OIA-Releases-2026/$file/OIA-2526-0543.pdf),
[DIA service upgrade](https://www.dia.govt.nz/Upgrades-to-the-New-Zealand-Passports-system).

**Rule grades and costs.**

- **Two uppercase ASCII letters and six significant decimal positions.** CORROBORATED, `nz-passport-two-letter-positions`. The provider specifications describe these positions for a named NZ passport field. The illustrated EA book and the issuer's uppercase series corroborate the representation. The grade applies to the two-letter family only.

- **Fixed EA and six independent decimal draws.** CORROBORATED for LEXICAL_ONLY generation. The illustrated ordinary field supplies the prefix and its leading zeros independently of the two receiving specifications.

- **All allocated prefixes, previous single-letter widths, series-specific controls and class boundaries.** UNSOURCED, `nz-passport-allocation-history`. A historical or differently numbered authentic passport can be refused. An unused prefix, a nonordinary document, a driver licence or an unrelated reference can match.

No personal-passport existence oracle was used. Neither acceptance nor
generation establishes issuance, authenticity, allocation, nonassignment,
uniqueness, identity, status, expiry or travel eligibility.

<a id="nz-postcode-provenance"></a>

## New Zealand postcode

`nz.postcode` · `Stdnum\NZ\Postcode`

`nz.postcode` represents the NZ Post field used for urban, rural and box deliveries. The operator states “Postcodes are four digits” and “If the postcode contains a leading zero, this zero must be included.” Its first digit selects one of ten sorting lines numbered 0–9. The operator rules out internal separators and prints 1112 and 8110. The UPU calls the field “Postcode” and illustrates 6011, 6149, 5045 and 7692. **SOURCED** for four contiguous decimal digits in canonical and printed form. [NZ Post, how postcodes work](https://www.nzpost.co.nz/personal/sending-in-nz/postcodes) · [UPU New Zealand](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/nzlEn.pdf)

**Scope and generation.** The UPU sheet includes the Ross Dependency in its title. A rural delivery number, private bag number and PO box number occupy separate address fields. The validator checks none of those relationships and does not infer a territorial selector from the width. The Faker draws once from 0–9999 and zero-pads to four digits. The structural envelope includes unassigned values and can generate an assigned one.

[source-1]: https://www.ird.govt.nz/-/media/project/ir/home/documents/digital-service-providers/software-providers/payroll-calculations-business-rules-specifications/payroll-calculations-and-business-rules-specification.pdf?modified=20260401012317
