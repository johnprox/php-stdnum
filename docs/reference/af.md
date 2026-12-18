# Afghanistan

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Afghan ordinary passport number, O series](#af-passport-provenance)
- [Afghan postcode](#af-postcode-provenance)
- [Afghan taxpayer identification number](#af-tin-provenance)

<a id="af-passport-provenance"></a>

## Afghan ordinary passport number, O series

`af.passport` · `Stdnum\AF\Passport`

Uppercase O followed by seven ASCII digits in the ordinary O series.

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `af.passport` accepts
`O[0-9]{7}` in the historical machine-readable ordinary family. The
uppercase letter O and each ASCII decimal position are significant.

**SOURCED for the register, class and series letter.** The 2015 Passport Law
(Official Gazette 1193) distinguishes ordinary, diplomatic, service and
special passports. The Justice Ministry's explanatory guide quotes articles
16–18 on ordinary passports. Domestic ordinary books are issued through
the Interior Ministry's passport offices; diplomatic missions also participate
in overseas issuance. The older handwritten generation was withdrawn in 2017.
Canada's IRB quotes UNHCR's account of O-series passports: “a passport number
preceded by the letter ‘O’”. The 2018 switch to P for domestic issuance did
not immediately end consular O issuance. The consular route and the issue date
cannot be inferred from the number. The Afghan application form separates
the previous passport number and its type. IOM separately describes the
serial given to the applicant before attending the passport office.
[Justice Ministry, legal-awareness guide](https://moj.gov.af/sites/default/files/legalawareness1398_hamal.pdf),
[Canadian IRB, AFG106043.E, §§1–3](https://irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=457384&pls=1),
[Justice Ministry, blank application](https://moj.gov.af/sites/default/files/2019-02/Afghanistan-Passport-Form.pdf),
[IOM, documentation and legal identification](https://afghanistan.iom.int/sites/g/files/tmzbdl1071/files/documents/2023-08/documentation-and-legal-identification-in-afghanistan_0_0.pdf).

**CORROBORATED for seven decimal positions after O** (`af-passport-o-series`).
The Swedish Migration Agency identifies the 2012 and 2016 ordinary models as
O series and explains that the series letter starts the passport number.
Two separate EU document-examiner records supply the visual field evidence.
The 2012 book reads “Passport No.” over `O0120186` on the page marked
SPECIMEN. The 2016 model shows a different number in the same position with
the same letter and seven-digit suffix. In both, the field headed “Type” is
PO. The lower TD3 field repeats the visual number with filler and a separate
check digit. Substituting zero for the initial O produces a different TD3
control in both examples. This corroborates the transcription and adds no
national check character. The parser recognizes the documented family
without asserting that all seven-digit tails were issuable.
[Swedish Migration Agency, 2023, §4.1](https://www.ecoi.net/en/file/local/2090548/230308700.pdf),
[2012 PRADO model](https://www.consilium.europa.eu/prado/en/AFG-AO-01001/index.html)
and [its fictional specimen](https://web.archive.org/web/20190330044306id_/https://www.consilium.europa.eu/prado/images/195085.jpg),
[2016 PRADO model](https://www.consilium.europa.eu/prado/en/AFG-AO-01002/index.html)
and [its separately numbered data page](https://web.archive.org/web/20190330044318id_/https://www.consilium.europa.eu/prado/images/280877.JPG).

**SOURCED for later series, UNSOURCED for their numeric widths.** PRADO records
the 2017 P-series ordinary model and marks the exact first issue uncertain.
The Swedish report separates the P/PO document *type* and a Tazkira-derived
“ID No.” from the passport serial. The Swiss State Secretariat for Migration,
§3, reports ordinary serials beginning with P from January 2018, occasionally
PO or PP. A PO in the type field of either O-series specimen cannot qualify
a PO-prefixed serial. These sources supply no complete P, PO or PP suffix
rule. The P model's numbering description and the ICAO field width cannot
establish that all P-series books have seven or eight digits.
[P-series PRADO model](https://www.consilium.europa.eu/prado/en/AFG-AO-04001/index.html),
[Swiss SEM, 20 May 2025, printed p. 16](https://www.sem.admin.ch/dam/en/sd-web/V9cywHeAR1kJ/afg-dokumente-d.pdf).

**UNSOURCED** for allocation, a national control, separators, handwritten
series and constructive ranges. The lexical profile may accept unissued
or unrelated numbers and refuse genuine later or exceptional passports.
No personal-population reality check was available.
String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Offline validation proves no assignment, identity, authenticity or
travel eligibility.

**Native generation.**

Historical O-series ordinary visual field, O followed by seven decimal positions. After O draw 0–9999999 and pad to seven places. The library varies only the serial within the documented ordinary O family. Later P books, MRZ controls, document validity and holder identity are unqualified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="af-postcode-provenance"></a>

## Afghan postcode

`af.postcode` · `Stdnum\AF\Postcode`

`af.postcode` represents Afghan Post’s current delivery-zone code. Its operator notice states “There is now a six-digit postcode for all addresses in Afghanistan, instead of a four-digit postcode.” The UPU dates the six-position system to 1 October 2024 and shows 100208 and 100501 in Kabul, 106401 in Paghman, 265101 in Hesarak and 385301 in Spinboldak. Afghan Post also mentions its 2011 addressing standard. The date explicitly attached to the six-digit change in the UPU sheet fixes this profile’s period. [Afghan Post, Postal code](https://afghanpost.gov.af/en/postal-code) · [UPU, Afghanistan](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/afgEn.pdf)

**SOURCED.** Three contiguous two-digit fields identify province 10–43, district 01–99 and delivery zone 01–99. Districts 01–50 denote city districts and 51–99 rural ones. Each pair retains its zeros in both canonical text and address presentation. The historical four-digit prefix, the box number and the city name are separate from the complete code. Ranges provide independent regional corroboration. Province, district and zone combinations remain unchecked.

**Generation.** Three inclusive seeded draws in field order cover the structural ranges, each printed as two digits. Synthetic combinations may coincide with assignments. Neither generation nor validation resolves an address or determines service availability.

<a id="af-tin-provenance"></a>

## Afghan taxpayer identification number

`af.tin` · `Stdnum\AF\Tin`

**PARTIAL.** The Ministry of Finance's Revenue Department administers the Taxpayer Identification Number for natural persons and legal entities. Its Guide 18, written under the 2009 Income Tax Law, states, “A Taxpayer Identification Number is a unique 10-digit number used to identify a specific taxpayer.” The Ministry's subsequent application notice requests a copy of the applicant's Tazkera or foreign passport as supporting evidence. A business licence and a TIN also have separate roles under Income Tax Law art. 86(3). Tax is the primary facet, with Person and Company facets. [MoF Guide 18, pp. 1–3](https://old.mof.gov.af/sites/default/files/2019-03/Guide%2018%20-%20Taxpayer%20Identification%20Number%20%28TIN%29-min.pdf) · [MoF application notice](https://old.mof.gov.af/index.php/en/node/2188) · [Income Tax Law 2009, art. 86](https://www.momp.gov.af/sites/default/files/2019-03/Income_Tax_Law.pdf)

- **Ten decimal positions.** **SOURCED** for the guide's registration profile. The parser accepts ten contiguous ASCII digits, including leading zeros. Width is independently described in the Ministry's corporate return guide, §2.2, line 1 (PDF p. 21). The subsequent Ministry notice confirms continuing issuance but does not restate the width. Other historical formats, punctuated inputs and local numeral scripts have not been qualified. [Guide 18](https://old.mof.gov.af/sites/default/files/2019-03/Guide%2018%20-%20Taxpayer%20Identification%20Number%20%28TIN%29-min.pdf) · [Guide 8, corporate returns](https://old.mof.gov.af/sites/default/files/2019-03/%D8%B1%D9%87%D9%86%D9%85%D9%88%D8%AF%20%D8%B4%D9%85%D8%A7%D8%B1%D9%87%208-min%281%29.pdf).

- **Issuance and control.** **UNSOURCED** for a universal prefix, reserved sequence, leading-zero prohibition or check equation. The Ministry guides and tax administration notices reviewed do not specify those rules. The validator accepts syntactically plausible unassigned or mistyped values.

No holder-existence check was performed. The fixtures construct decimal boundaries and vary the final digit independently. The number can identify a person, and no reserved synthetic issuance range was established. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical disclosure preserves all digits.

The LEXICAL_ONLY Faker emits ten ASCII digits in the Revenue Department’s Guide 18 spelling. It draws two five-digit blocks, padding each on the left. Reproducing the registration field does not require a taxpayer record. A generated value can coincide with an issued number.
