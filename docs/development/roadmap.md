# Roadmap

The following changes need a specific source, test or design decision. Individual rule IDs and outstanding evidence belong in the [provenance register](../../PROVENANCE.md). The [inventory](../../IDENTIFIERS.md#known-unsupported-identifiers) identifies separately issued classes outside existing validators.

## Extend coverage with issuer evidence

| Area | Next evidence or change |
| --- | --- |
| VAT and personal numbers | Establish the Cypriot VAT final alphabet and standalone personal-number scope, French VAT keys and Monaco exceptions, Greek VAT coefficients, Malta VAT residues, Estonian serial and control formation, Lithuanian ILTU control and period, and Slovenian regional exceptions. |
| Company and tax accounts | Obtain dated German register court keys and locality aliases that distinguish the Landau entries `HRB 1234 LD` and `HRB 1234 GER`. Verify French SIREN Luhn exceptions and historical Czech IČO exceptions. Source Canadian BN/program-account formation, Québec NR width and a discriminating Cook Islands RMD control example. |
| Travel and postal documents | Obtain numbering rules for the June 2026 Irish passport issue and dated specifications for additional passport families and postal allocations. Distinguish sibling document classes, including British profiles, against the register. |
| Dated catalogues | Check older Belfiore foreign-state assignments against Agenzia or ISTAT editions. Update SWIFT and ISRC profiles when revised, and verify exceptional card families against the applicable standard. |
| Generation and semantics | Source constructive rules or specimen domains for validator-only types. Extend [existing field access](../reference/api.md#discover-encoded-components) where sources establish the layout and issuance period. Preserve uncertainty for partial dates, artificial codes and ambiguous centuries. |

## Application behavior

Evaluate a Symfony Flex recipe if demand warrants maintaining install, upgrade and removal tests. Bundle registration is manual. [Symfony integration](../integrations/symfony.md)
