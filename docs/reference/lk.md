# Sri Lanka

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Sri Lankan National Identity Card number](#lk-nic-provenance)
- [Sri Lankan ordinary passport number, M and N series](#lk-passport-provenance)
- [Sri Lankan postcode](#lk-postcode-provenance)

<a id="lk-nic-provenance"></a>

## Sri Lankan National Identity Card number

**Related fields.** [The DRP replacement example](../guide/asia-and-africa.md#historical-records) inserts 19 and a zero before the last four digits on the ordinary 19xx route. Retain the voter code V or X for `toLegacyCandidate()`. Reassigned records may differ.

`lk.nic` · `Stdnum\LK\Nic`

**Encoded fields.** The [ICT Agency discussion with the Registration of Persons Department](https://life.gov.lk/index.php?Itemid=127&id=13&lang=en&option=com_content&view=article) describes the ten-position “Current National Identity Card Number (NICN)” of that period. The layout described in that paper is CORROBORATED. It gives `birthYearDigits(): ?string` (two digits), `dayCode(): ?string` (three), `serialNumber(): ?string` (three), `checkDigit(): ?string` (one) and `voterCode(): ?string` (V or X). The paper describes a day offset of 500. The library keeps the supplied code without inferring sex, century, complete date or voter eligibility. All five readings return null on the twelve-digit form. Sex comparisons remain unavailable on both layouts pending DRP confirmation of the bands, exceptional assignments and issue periods for each layout. The paper’s proposed replacement layouts cannot establish the rules for that generation.

Nine digits followed by V or X, or twelve digits in the later DRP series.

**PARTIAL**. Stable ID `lk.nic`, Person.

- **Legacy number.** **SOURCED.** DRP dates the change from the “9-digit number of the National ID card” to 2016. Its FAQ identifies “the letter v or the letter x at the end of the old National Identity card number”. The Commissioner's lost-card circular uses uppercase V and X. Accept nine ASCII digits including leading zeros and one of V, X, v, x. Normalize the suffix to uppercase. [DRP history](https://drp.gov.lk/en/history.php), [DRP FAQ](https://drp.gov.lk/en/faq.php), [Commissioner's police-report circular](https://drp.gov.lk/en/assets/formats/police%20report.pdf).

- **Current number.** **SOURCED.** The history records twelve-digit numbers from 2016 and smart cards from 2017. The circular identifies the “new 12-digit National Identity Card number”. Accept twelve ASCII digits and preserve their width. An old number can also appear on the back of a newer card. [DRP history](https://drp.gov.lk/en/history.php), [DRP FAQ](https://drp.gov.lk/en/faq.php).

- **Conversion, day and check digit.** **UNSOURCED** for a universal, bidirectional transformation, a rejecting date domain and a verifier equation across both generations (`lk-nic-formation`). In its replacement example the English FAQ omits one digit from the newly grouped presentation, while the Tamil version prints the full twelve. The grouping illustrates the transformation. An older ICT Agency discussion with DRP describes year, day/sex, serial, check digit and voter indicator for the legacy scheme. Its SLIN options were proposals for another field. Neither the draft nor the replacement example defines every issued NIC, and DRP describes a citizenship procedure that can result in a different number. [DRP Tamil FAQ](https://drp.gov.lk/ta/faq.php), [ICT Agency discussion paper](https://life.gov.lk/index.php?Itemid=127&id=13&lang=en&option=com_content&view=article).

The parser independently accepts each compact representation. Its canonicalization preserves the generation. Other punctuation, embedded spaces and lookalike characters fail. Unsupported transcriptions may therefore fail for a genuine holder. Implausible day fields and unallocated serials can pass. The day field cannot establish the holder’s sex or citizenship. The issuer’s allocation and control formation remain open.

The issuer limits its NIC verification service to registered external institutions with the relevant person's consent. No holder or registry lookup was performed. The assigned-number reality check remains open. [DRP verification service description](https://drp.gov.lk/en/nicverification.php)

**Native generation.**

Post-2016 twelve-position Sri Lankan NIC spelling, fixed 1985 and eight opaque decimal positions. After 1985 draw 0–99999999 once and pad to eight places. The year is a fixed visual profile. The generator does not encode an ordinal day, sex or a check digit. To convert a legacy NIC, pass the matching four-digit year in the 1900s to `toNic12()`. This drops the last letter. To try the reverse conversion, supply the original uppercase `V` or `X` to `toLegacyCandidate()`. It returns `null` unless the twelve digits start with `19` and have a zero in position eight. No consent-based verification is performed. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="lk-passport-provenance"></a>

## Sri Lankan ordinary passport number, M and N series

`lk.passport` · `Stdnum\LK\Passport`

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `lk.passport` accepts uppercase
`M` or `N` followed by seven ASCII digits. The parser preserves all seven
positions. An N-series **LEXICAL_ONLY** Faker uses seven independent decimal
draws.

**SOURCED for the issuing identity and the two letter series.** Sri Lanka's
Department of Immigration and Emigration distinguishes ordinary, official,
diplomatic and emergency travel documents. Its application K35A has distinct
fields for the present travel document and NMRP; the form's N label does not
define a number prefix. The historic regulations distinguish passport
applications (reg. 38, Form K) and the passport itself (reg. 41, Form N).
Parliament reported committee approval of a replacement Immigration Bill on
20 November 2026. The proposal supplies no formation rule for existing
numbers. In Canadian IRB LKA104743.E, §1, the Department and the Sri Lankan
High Commission identify ordinary M and N families: “a passport number that
begins with the letters M or N”. The High Commission dated the N introduction
to 2007. By February 2014, M books were no longer issued new. Most were
expected to expire by 2017, after an optional five-year extension. The N book
was generally valid for ten years. No date calculation enters validation.
[Department, passport classes](https://www.immigration.gov.lk/pages_e.php?id=8),
[K35A](https://www.immigration.gov.lk/content/files/applications/passport_application.pdf),
[Immigration Regulations](https://www.immigration.gov.lk/content/files/acts/regulation_with_amendments.pdf),
[Parliament, Immigration Bill](https://www.parliament.lk/en/home/parliament-news/view/5563),
[Canadian IRB, 2014](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=455146&pls=1).

**CORROBORATED for the seven-digit position rule within the named ordinary
series** (`lk-passport-ordinary-series`). The 2014 IRB account describes the
passport number as having “seven digits preceded by a letter”. IRB
LKA200299.E ties this formation to the passport model issued since 2008 and
distinguishes the personal number on the data page. The Bureau of Foreign
Employment's illustrated exam admission shows “Passport Number N1234567”
alongside separately labelled national identity and admission numbers. This
is an independent receiving example for N. Evidence for the older M suffix
comes from the 2014 receiving description of the two ordinary series. No
claim is made that every numerical sequence was allocated. The Faker fixes
N, the ordinary series supported by the issuing statement, documented
formation and illustrated input.
[Canadian IRB, 2020, §1](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=458143&pls=1),
[Bureau of Foreign Employment, p. 8](https://www.slbfe.lk/wp-content/uploads/2024/02/Instruction-paper-Engli-docx-2.pdf).

**SOURCED for the subsequent P series; UNSOURCED for its complete suffix.**
The Department's general guidance still describes N series. The February
2025 Cabinet decision records procurement of “'P' series chipless blank
passports”. The minister's February 2025 statement to Parliament also
describes P replacing N in machine-readable passports. Neither specifies the
printed number's decimal width, and the older receiving technical description
predates the P edition. The P series therefore remains outside this contract.
[Department FAQ](https://www.immigration.gov.lk/pages_e.php?id=7),
[Cabinet, 3 February 2025](https://www.cabinetoffice.gov.lk/cab/index.php?Itemid=49&dID=13022&id=16&lang=en&option=com_content&view=article),
[Hansard, 28 February 2025, printed cols. 293–294](https://www.parliament.lk/uploads/documents/hansard/1741927369029372.pdf).

**UNSOURCED** for a national checksum, separators, complete serial allocations
or the formation of earlier books and special classes. Reported diplomatic D
and official OL forms cannot broaden the ordinary contract. An unrestricted
letter or two-letter prefix could admit other document classes. A genuine P
or older passport may fail this partial profile. No personal-population reality
check was available. The Faker provides no assertion of issuance,
nonassignment, uniqueness, authenticity or travel eligibility. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

<a id="lk-postcode-provenance"></a>

## Sri Lankan postcode

`lk.postcode` · `Stdnum\LK\Postcode`

Sri Lanka Post describes a “five (5) digit number which is the Postcode” and dates its national zoning system to 1997. Its postcode book distinguishes Colombo zone 01 from postcode 00100, zone 05 from 00500 and zone 10 from 01000. The UPU corroborates the five-position field and illustrates 20000 for Kandy. **SOURCED** for five contiguous ASCII digits, including all leading zeros. [Department of Posts, postcodes](https://slpost.gov.lk/si/information/postcodes/?lang=en) · [Department of Posts, postcode book](https://slpost.gov.lk/wp-content/uploads/2022/11/POST-CODE-BOOK-.pdf) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/lkaEn.pdf)

**Contract and limits.** `lk.postcode` preserves the full routing code. A short Colombo locality label requires a separate lookup. The profile leaves delivery office, postal division, province and changes of allocation unchecked. The lexical Faker pads one draw from 0–99999. Neither generation nor a successful parse determines deliverability.
