# Jamaica

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

<a id="jm-passport-provenance"></a>

## Jamaican ordinary passport number, A series

`jm.passport` · `Stdnum\JM\Passport`

Uppercase A followed by seven ASCII decimal digits in the documented ordinary machine-readable family.

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `jm.passport` recognises
`A[0-9]{7}` within the documented machine-readable series. The uppercase
letter and all seven ASCII digits, including leading zeros, are preserved.
The passport has Document and Person facets.

**SOURCED for document and issuing agency.** Jamaica's Passport, Immigration
and Citizenship Agency (PICA) issues passports to Jamaican citizens. The
Jamaican High Commission in Ottawa distinguishes the historical handwritten
blue passport from the machine-readable passports first issued in September
2001. PRADO dates its ordinary model JAM-AO-02001 to 1 September 2001. Its
identified biodata image has type P, country JAM and A followed by seven
zeros under the visual “Passport No.” label. The MRZ repeats the number with
a filler and a separate check character.
[PICA, general information](https://www.pica.gov.jm/passport/general-information),
[Ottawa, renewal guidance](https://missions.mfaft.gov.jm/jhcottawa/passport-renewal-click-to-apply/),
[PRADO model](https://www.consilium.europa.eu/prado/en/JAM-AO-02001/index.html),
[biodata image 118359](https://web.archive.org/web/20190330052256id_/https://www.consilium.europa.eu/prado/images/118359.JPG).

**CORROBORATED for the bounded A series** (`jm-passport-a-series`). In its
simplified renewal instructions, the Washington embassy identifies an “adult
machine-readable passport” and states that its “passport number begins with
the letter ‘A’”. The embassy directs applicants outside that procedure to the
regular form. Jamaica's Ministry of Health uses `A1234567` as its “Passport
Number” example. It separately asks for a TRN. Its HTML field admits between
8 and 12 characters, so the placeholder illustrates this spelling without
qualifying every accepted input as Jamaican issuance. Together with the
PRADO ordinary specimen these sources support the A and seven-decimal
family, including significant zeros. Tests use these illustrated boundaries
and synthetic serials. No other leading letter or removable separator has an
independently qualified issuing domain.
[Embassy instructions](https://www.embassyofjamaica.org/ja_citizens/passport_renewal_application_guidelines.pdf),
[current Washington guidance](https://embwashington.mfaft.gov.jm/passport),
[Ministry of Health form](https://knowyournumbers.moh.gov.jm/).

**UNSOURCED for exhaustive history, allocation and control.** PICA dates
the ePassport launch to 3 April 2023 and explains that its perforated passport
number also appears on the back cover. Its June 2025 instructions restrict
the simplified renewal route by age, validity and issue date. Neither
publication supplies a universal numeric-tail rule, an allocation schedule
or a new ePassport grammar. The handwritten series, unqualified later
allocations, diplomatic and official books remain outside the profile.
A tracking or application reference identifies a transaction. PICA's printed
passport number identifies a particular book. A generic any-letter prefix
would accept undocumented families. Rejecting other spellings can exclude
genuine books outside the documented series. No national checksum, safe
constructive domain or personal-population check was established.
[PICA FAQ](https://www.pica.gov.jm/faqs),
[PICA instructions, §1](https://www.pica.gov.jm/sites/default/files/Forms/JAMAICA%20ADULT%20RENEWAL%20PASSPORT%20APPLICATION%20Intruction%20Sheet.pdf).

String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Offline acceptance cannot establish issuance, assignment,
uniqueness, authenticity, identity, expiry or travel eligibility.

**Native generation.**

Machine-readable Jamaican ordinary-book visual field A followed by seven decimal digits. After A draw 0–9999999 and pad to seven places. The library varies the serial for the illustrated A family. Other editions, MRZ checks and issuing status are unqualified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="jm-trn-provenance"></a>

## Jamaican primary taxpayer registration number

`jm.trn` · `Stdnum\JM\Trn`

**Primary TRN series.** `getSeries(): ?TrnSeries` applies the convention
described in the [2023 jurisdiction response, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/jamaica-tin.pdf)
and illustrated in the [2007 procedures, §3.0.2][source-1].
Leading 1 returns `TrnSeries::Individual`, leading 0 returns
`TrnSeries::Organisation` and all other digits return `null`.
TAJ qualifies this distribution with “Currently”. A series match
cannot establish the issue period, the holder's status or the existence
of a branch. No all-period allocation rule is assumed.

**PARTIAL.** Tax Administration Jamaica (TAJ) issues the Taxpayer Registration Number to individuals, business enterprises and other organisations. Jamaica's jurisdiction submission states, “Jamaica issues a Taxpayer Registration Number (TRN). This is a unique nine-digit identification number”. The 1996 taxpayer registration regulations underlie the historical primary number described by the Tax Administration Directorate. The Tax registry entry has Company and Person facets. [TAJ jurisdiction response, §§I–II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/jamaica-tin.pdf) · [Tax Administration Directorate, Jamaica's Tax Requirements and Procedures, §§3.0.1–4][source-1]

- **Primary field.** **SOURCED.** Nine contiguous ASCII digits or three groups of three separated by two ASCII hyphens. The Directorate illustrates the individual and organisation primary fields as “100-200-300” and “001-400-500”. JSWIFT requests nine digits for individual registration. Canonical disclosure removes the two hyphens and preserves every zero. Other spacing and punctuation remain outside the illustrated grammar. [Directorate, §3.0.2][source-1] · [JSWIFT registration FAQ](https://www.jswift.gov.jm/faq).

- **Branch references.** **SOURCED** as contextual extensions. Section 3.0.3 documents slash plus three digits (001–999) for a specific branch in its 2007 procedures. Today's JSWIFT entity guidance requests a four-digit branch code following the nine-digit TRN. The 12- and 13-digit combined fields identify a branch in the relevant system. The primary parser rejects them, retaining their distinction from a taxpayer's own number. [Directorate, §3.0.3][source-1] · [Government DCFS, JSWIFT guidance](https://dcfs.gov.jm/GuidanceJSWIFT.html).

- **Allocation and control.** **SOURCED** for the individual's opening 1 and the organisation's opening 0 at the time of the TAJ jurisdiction response. TAJ expressly time-qualifies this observation. Its assignment system has internal restrictions. **UNSOURCED** for any all-generation prefix rejection, reserved serial range or check equation. Other prefixes, unissued numbers and erroneous digits can pass. [TAJ jurisdiction response, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/jamaica-tin.pdf).

Tests use the Directorate's illustrative numbers and synthetic boundary cases. The issuance record of a person was never queried. String conversion and JSON return canonical text. Select the masked format for display.

The SOURCE_CONSTRAINED Faker fixes the organisation prefix 0 and draws eight zero-padded digits. TAJ qualifies that prefix for the period of its jurisdiction response and describes internal assignment restrictions. The generator produces only the primary field. Branch suffixes, personal series and registration status are outside its scope.

[source-1]: https://web.archive.org/web/20241122002822id_/https://websitearchive2020.nepa.gov.jm/Development-Invest-Man/Volume%207%20-%20Finance/Section%204%20-%20Jamaica%20Tax%20Requirements%20%26%20Procedures.pdf
