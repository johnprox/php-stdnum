# What validation establishes

A successful parse means the input meets the selected field's documented structural checks. Issuance, authenticity, ownership, active registration and legal or transaction eligibility require independent evidence. A successful conversion also leaves open whether the two numbers were issued to the same holder. For eligible EU VAT numbers, VIES can check current cross-border registration. A negative VIES response supplies no rule for rejecting a spelling. [Identifiers by jurisdiction](README.md) · [VIES results](../guide/online-verification.md)

For example, the presence of a final check digit does not tell you whether the parser can calculate it. Before accepting a payment, look up the exact field and check which tests apply. [Bank accounts and payment references](banking-examples.md) illustrates the difference between account structure and allocation.

## Reading the evidence

Each rejecting rule belongs to a specific field, register and time period. A repealed instrument can document identifiers issued while it applied. An algorithm used by an embedded identifier needs separate evidence before it can justify a rejection here. Personal-number registers often offer no existence check. The individual references record where a rule's effect on issued numbers remains untested.

The grades SOURCED, CORROBORATED and UNSOURCED apply to individual rules. The provenance register lists enforced rules with incomplete evidence, what can wrongly pass or fail, and the sources behind each assessment. [Evidence grades](../development/research.md#evidence-grades) · [Residual rules](../../PROVENANCE.md)

For execution time, memory and loading behavior on specific fixtures, see the versioned release measurements and their reproduction method. [Performance and memory](../guide/performance.md)

## Examples where the distinction matters

- **French registrations.** A French VAT registration was observed with a non-Luhn body. No evidence establishes that INSEE issued that body as a SIREN. SIREN and SIRET retain the ordinary SIREN Luhn check. Examples support the numeric VAT-key calculation. Historical SIREN exceptions, alpha VAT Luhn and Monaco coverage, and the meaning of the BOFiP model remain open. The numeric VAT generator constructs a Luhn-valid SIREN subset. [French VAT](fr.md#fr-tva-provenance) · [VAT key and SIREN evidence](fr.md#fr-vat-key-width-and-siren-luhn)
- **Greek VAT.** The generator constructs the 7/8/9 entity-shaped branches. Examples support the weights and remainder calculation. AADE forward rules, periods and exceptions remain open. Other prefixes and an all-zero body can pass without an allocation claim. [Greek VAT](gr.md#gr-vat-provenance)
- **Canadian tax accounts.** The BN, GST/HST account, trust number, ITN and TTN generators construct lexical fields. Complete issuer controls and allocation remain unverified. A BN and full RT account represent different fields. SIN Luhn cannot be transferred to them, and RT0001 or RT9999 alone cannot establish registration status. [Canadian tax identifiers](ca.md)
- **Company and tax identifiers.** Estonian Registrikood and Indian company PAN generation leave opaque positions free. Indian GSTIN generation uses a particular company-PAN receiver profile. Mexican RFC generation follows five historical corporate scenarios. Their validators can accept values with unverified allocation or control fields. An RFC date can also pass component ranges without forming a real calendar date. [Registration and tax examples](national-examples.md)
- **Birth dates.** Century inference, partial or administrative dates and future-date policy are specific to the identifier. For Romanian CNP categories 7/8 the century is a library inference without an established issuance rule. Romania lists code 47 without a birth-date cutoff. Code 48 retains a legacy date limit with no established issuance basis. Both codes carry legacy geographic labels with limited authoritative evidence. [Romanian CNP](ro.md#ro-cnp-provenance)
- **Lithuanian VAT.** The historical nine-digit PVM index has a source for its issuance period. The current legal entity code has its own rules. Examples support the VAT control calculation. [Lithuanian VAT](lt.md#lt-vat-provenance)
- **Payment cards.** PAN covers 10–19 digits and Luhn. The complete final 2017 Annex B was unavailable. Historical normative Luhn and contemporary sandbox specimens support the calculation. Historical eight- and nine-digit PANs, issued-account coverage, payment authorization and PCI assessment are outside the contract. [PAN sources and privacy](banking-and-securities.md#global-payment-card-pan-provenance)

The source reference for each scheme identifies any unavailable standard text, edition-specific datasets and rights affecting redistribution. National passport families and territorial postal routes have their own coverage boundaries. [Passports and postal routing](travel-and-post.md) · [Third-party notices](../../NOTICE.md)

## Generation limits

A generated fixture can coincide with a real identifier. Its profile specifies the grammar, components, control calculation or exact specimen pool the library constructs. It establishes neither assignment nor nonassignment. Keep generated values out of live authority services. Twelve selectors offer validation only. The catalogue explains each restriction, including missing authorized specimens, linked source-identity or allocation requirements, and unresolved issuer controls. [Registered generation domains](faker-quality.md#registered-generation-domains)

For Swiss AHV, administrative guidance restricts independent formation. The ZAS catalogue of 24 original-format test numbers and Infostar's ten TEST entries have not been established as the same catalogue or as reusable package fixtures. The materials do not settle every isolated local test scenario. [AHV formation and test catalogue](ch.md#ch-ahv-provenance)
