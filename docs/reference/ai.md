# Anguilla

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Anguillan British Overseas Territories Citizen passport number](#ai-passport-qualification)
- [Anguillan postcode](#ai-postcode-provenance)
- [Anguillan Tax Identification Number](#ai-tin-provenance)

<a id="ai-passport-qualification"></a>

## Anguillan British Overseas Territories Citizen passport number

**PARTIAL / FORMAT_ONLY through `gb.passport`.** The ordinary Anguillan BOTC book represented by PRADO AIA-AO-01001 has a corroborated nine-digit British passport-number representation. Its local issuing authority and British document family are both material. The evidence supports using the existing parser for this family and supplies no separate Anguillan number rule.

**SOURCED for the issuing office and book.** The Anguilla Passport Office identifies its product as the “British Overseas Territory Passport” and separately directs British Citizen applicants to the UK service. HM Passport Office names Anguilla as an example of a British overseas territory variant. PRADO identifies Anguilla as issuing country, classifies the book as ordinary, and dates the model to 15 August 1988. The illustrated book was issued in 2006 and names the Governor of Anguilla as authority. Anguilla's 2009 budget dates the start of its machine-readable issuance to May 2008. The earlier visual number can therefore be inspected independently of an MRZ. [Anguilla Passport Office](https://www.gov.ai/service/vital-records-anguilla-passport-office), [HMPO, British overseas territory variant passport](https://www.gov.uk/government/publications/types-of-british-passports-caseworker-guidance/types-of-british-passports-accessible), [PRADO ordinary model, biodata page](https://www.consilium.europa.eu/prado/en/AIA-AO-01001/index.html), [Anguilla budget address, p. 22](https://gov.ai/storage/documents/Budget_2009.pdf).

**CORROBORATED for this territorial number.** PRADO image 67906 shows nine digits in “Passport No./Passeport No.”. Type P and the issuing-state code are separate. Danske Bank independently names “Anguilla Passport Number” and specifies nine decimal positions. Together these establish the historical territorial field and its lexical correspondence with the British nine-digit family. Neither an initial series nor the proposed historical two-letter/six-digit alternative has an independent formation rule here. The post-2015 electronic books require their own edition evidence. [PRADO biodata image](https://www.consilium.europa.eu/prado/en/AIA-AO-01001/image-67906.html), [territory-specific receiving format](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf), [US reciprocity schedule, Anguilla](https://travel.state.gov/content/travel/en/us-visas/Visa-Reciprocity-and-Civil-Documents-by-Country/Anguilla0.html).

**Input and generation.** The GB parser accepts nine bare ASCII digits and preserves leading zeros. It performs no trimming, separator removal or national checksum verification. Its existing lexical Faker has no territorial allocation guarantee. No independent Anguillan generation contract or holder lookup was established. The pinned module receives a limited research mapping. The Registry has no `ai.passport` selector or alias. [British contract and excluded variants](gb.md#gb-passport-provenance)

<a id="ai-postcode-provenance"></a>

## Anguillan postcode

`ai.postcode` · `Stdnum\AI\Postcode`

`ai.postcode` represents the Anguilla Postal Service field. On 9 October 2007 the Postmaster General announced “the launching of Anguilla’s first postal code”. The Finance Minister described its purpose as preventing confusion with other destinations on incoming mail. The September 2017 UPU Anguilla profile identifies the field as “Postcode”, gives its coding method as “Single postcode for the whole territory”, and prints `AI-2640` below the locality and separately from the P.O. box number and country line. Both the General Post Office and Treasury publish this value in their own mailing addresses. The public field therefore has an independent administering service, a defined acceptance domain and an operational use for shippers. The historical qualification begins at launch. [Postmaster General and Finance Minister, launch speeches reported 12 October 2007](https://web.archive.org/web/20100514113153/http://www.festival.ai/article/view/5274) · [UPU Anguilla](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/aiaEn.pdf) · [General Post Office](https://www.gov.ai/index.php/ministry/ministry-of-finance-immigration-labour-home-affairs-constitutional-affairs/general-post-office) · [Treasury Department](https://www.gov.ai/index.php/ministry/ministry-of-finance-immigration-labour-home-affairs-constitutional-affairs/treasury-department)

**SOURCED.** The two ASCII letters `AI` and four digits `2640` are fixed. The mailing presentation inserts a hyphen before the digits. The package accepts compact text and ASCII lowercase as conveniences. Canonical text, string and JSON contain `AI2640`. A malformed prefix, separator or alphabet yields `InvalidFormat`. A well-spelled numeric component with the wrong width yields `InvalidLength`. Another four-digit component yields `InvalidComponent`. Oversize refusal precedes all three. Restricting the domain would miss a future reassignment or subdivision until the authority publishes it. Accepting arbitrary four-digit suffixes would admit values outside its current single allocation. There is no directory or address correspondence check. [UPU coding method and envelope](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/aiaEn.pdf)

**Generation.** The entire public domain contains one value, which the native Faker returns for every seed and clock. An explicit seed consumes zero global draws, while an omitted seed consumes one global seed under the usual Faker convention. Construction requires zero local draws. Generated text necessarily coincides with the published territory code. It cannot identify a location within Anguilla or establish delivery to an address. [Native Faker contract](../guide/generation.md)

<a id="ai-tin-provenance"></a>

## Anguillan Tax Identification Number

`ai.tin` · `Stdnum\AI\Tin`

**Encoded fields.** `getHolderTypeCode(): string` returns the current IRD prefix. Under the [Anguilla TIN submission, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/anguilla-tin.pdf), “Individual TINs start with prefix 1” and 2 marks a non-individual registration. Earlier customer and enterprise numbers are outside this reading. An encoded category cannot establish an actual holder or legal form.

Ten contiguous decimal digits starting with 1 for individuals or 2 for non-individuals.

**PARTIAL.** Anguilla's jurisdiction submission states “TINs are issued to individuals and entities registered with the Inland Revenue Department (IRD).” The TIN identifies a registered taxpayer across tax types. Earlier Customer Identification Numbers and Enterprise Numbers preceded the change of administration system. By May 2022, Customs and IRD were using the new TIN as a common identifier. IRD Form F1 lists TIN, passport, social security and driver's licence in separate fields. Tax is the primary facet with Company and Person facets. [Anguilla's TIN submission, §I](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/anguilla-tin.pdf) · [Customs notice, 25 October 2022](https://ird.gov.ai/Content/documents/Enforcing%20the%20use%20of%20Tax%20Identification%20Numbers%20CC%2025%2010%2022.pdf) · [IRD Form F1, §B](https://ird.gov.ai/Content/documents/F1%20-%20REGISTRATION%20FOR%20AN%20INDIVIDUAL.pdf)

- **Width and prefix.** **SOURCED.** Section II specifies ten digits, identifies a prefix and check digit, and states “Individual TINs start with prefix 1”. It specifies 2 for non-individuals. Validate ten contiguous ASCII digits, retain all nine digits following the prefix and accept both holder classes. [Jurisdiction submission, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/anguilla-tin.pdf).

- **Check digit.** **SOURCED** for its existence. **UNSOURCED** for its exact position and arithmetic in the submission, Form F1 and IRD/Customs guidance reviewed. An incorrect control digit may pass. The fixtures vary the terminal independently for both prefixes.

- **Other presentations and allocation.** **UNSOURCED** for the JavaScript comparator's five-plus-five hyphenation, a mandatory serial allocation or a complete earlier grammar. Validate the bare field in the current system. Earlier customer and enterprise references are outside this profile.

The fixtures use synthetic numbers. No taxpayer-existence check was performed. Prefix and width cannot establish registration or assignment, and undocumented historical presentations can fail. No reserved constructive domain was established. String conversion and JSON return canonical text. Select the masked format for display. Explicit disclosure preserves the number. Typed framework fields support editing and persistence.

**Native generation.**

Non-individual Anguillan TIN with initial 2 and nine further decimal positions. Append one draw of 0–999999999 padded to nine places to the literal 2. The remaining nine positions are library-selected. The check digit’s location and arithmetic remain unknown. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)
