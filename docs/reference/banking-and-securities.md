# Banking And Securities

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Payment card PAN: current structural envelope and sensitive integration boundaries](#global-payment-card-pan-provenance)
- [Bitcoin payment address](#global-bitcoin-provenance)
- [CUSIP securities identification](#global-cusip-provenance)
- [Financial Instrument Global Identifier](#global-figi-provenance)
- [Global Classification of Financial Instruments code](#global-cfi-provenance)
- [Global Legal Entity Identifier](#global-lei-provenance)
- [Global SEDOL securities identifier](#global-sedol-provenance)
- [International Business Identifier Code](#global-bic-provenance)
- [International IBAN structure and local test generation](#global-iban-provenance)
- [International Securities Identification Number](#global-isin-provenance)
- [ISO 11649 RF Creditor Reference](#global-rf-creditor-reference-provenance)
- [ISO 4914:2021 Unique Product Identifier](#global-upi-provenance)
- [Market Identifier Code](#global-mic-provenance)
- [SEPA Direct Debit Creditor Identifier](#global-sepa-creditor-identifier-provenance)
- [Swift Unique End-to-end Transaction Reference](#global-uetr-provenance)
- [Building and reading an IBAN](#building-and-reading-an-iban)
- [National securities codes and branch identifiers](#national-securities-codes-and-branch-identifiers)

<a id="global-payment-card-pan-provenance"></a>

## Payment card PAN: current structural envelope and sensitive integration boundaries

`global.payment_card_pan` · `Stdnum\Global\PaymentCardPan`

The subject is the ISO/IEC 7812 **primary account number (PAN)**, not India's
Permanent Account Number. ISO numbering also serves nonpayment applications;
`Bank` records this API's intended payment context, not a factual classification
of every accepted digit string. Local acceptance proves neither a registered
issuer nor payment-scheme membership, a card/account, activation, funds,
authorization, ownership or transaction eligibility. No network lookup occurs.

**Current edition and width — SOURCED.** [ISO 7812-1 catalogue](https://www.iso.org/standard/70484.html)
and [7812-2 catalogue](https://www.iso.org/standard/70485.html), inspected on
11 November 2026, identify fifth editions, January 2017, confirmed in 2022.
Part 1 defines numbering; Part 2 defines IIN application/registration procedures.
The final-edition [public preview](https://cdn.standards.iteh.ai/samples/70484/1b747b382337445fbbdae5584d268bcc/ISO-IEC-7812-1-2017.pdf)
was acquired and visually inspected through printed page 3. Section 4.1, page 2,
names the identifier: “The PAN of a card (see 3.9) is made up of three main components”.
Figure 1, page 3, specifies an eight-digit IIN, individual account number of
1–10 digits, and one check digit: total 10–19. Section 3.9/page 2 independently
caps PAN at 19. No arbitrary prefix rejection or issuer inference is added.

**Six-to-eight transition — SOURCED, limited compatibility.** The final
preview's foreword records the IIN change from six to eight digits and minimum
PAN width from eight to ten. [ANSI's registration-program guidance](https://www.ansi.org/about/roles/registration-program/iin)
states that new applications receive eight digits, while existing users have no
single migration date. Its registered-IIN listing requires qualifications;
it was not obtained. Existing six-digit-IIN PANs within the implemented 10–19
width remain accepted; the parser does not infer an IIN boundary from arbitrary
prefixes. Eight-/nine-digit historical PANs are outside this current-envelope
API. This is not an exhaustive historical-issuance validator or a fixed-date
ban on six-digit IINs. ANSI also distinguishes national closed numbering from
international interchange; no national registration rules are imported here.

**Luhn — SOURCED historically; CORROBORATED for current formation.** The
2017 public preview stops at page 3: sections 4.3/4.4 and Annex B's complete
current text were not acquired from that preview. Its contents identifies
Annex B as Luhn. A differently named iTeh download claiming 2017 was inspected
and is actually DIS 2016, so it is not treated as final normative evidence.
The [1993 final-edition public preview](https://cdn.standards.iteh.ai/samples/20193/46a934c02b2547ea811d329ded0fe480/ISO-IEC-7812-1-1993.pdf)
was acquired: section 4.4/printed page 2 names the check on all preceding
digits, and Annex B/page 4 was visually inspected. Double alternate payload
digits from the right, sum decimal product digits with undoubled digits, then
apply the decimal complement; zero residue gives zero. Its worked
`49927398716` has payload sum 64 and check 6.

[IMANOR's 2022 national consultation draft](https://www.imanor.gov.ma/wp-content/uploads/2022/05/17.1.105-ISO-IEC-7812-1-1.pdf)
is indexed as an identical reproduction of ISO 7812-1:2017, with section 4.4
and Annex B, including `6123451234567893` (sum 67/check 3). Only indexed excerpts
were accessible: direct downloads and browser opening timed out. This is
qualified corroboration, not a claim to have acquired the complete current
annex or an adopted Moroccan standard. [Visa Acceptance's official testing
guide](https://developer.visaacceptance.com/hello-world/testing-guide.html)
independently supplies current sandbox witnesses and identifies
`4111111111111112` as invalid Luhn MOD10. Current normative-annex acquisition
remains a provenance gap; arithmetic is not transcribed from another library.

**Input and rejection order — library policy.** The original input has the
existing 128-byte limit, checked before grammar. Only bare ASCII decimal digits
are accepted; no whitespace trimming, separators, Unicode conversion, integer
conversion or leading-zero removal occurs. Grammar precedes length, then Luhn.
Typed `InvalidPaymentCardPanException` retains only `[redacted]`, including
malformed inputs; public input parameters carry `SensitiveParameter`. Strict
bare input is the qualified canonical exchange format, not a claim that
printed cards cannot contain separators. Zero-leading/all-zero values and
nonpayment-looking prefixes remain structurally accepted. This admits every
Luhn-compatible 9–18-digit payload without testing registration or allocation;
actual false-positive population is unknown. No brand range is invented.

**Finite Faker — SOURCE_CONSTRAINED and CONTROL_CONSTRAINED.** The acquired
Visa Acceptance guide explicitly confines its listed specimens to sandbox
use and separates that sandbox from actual payment processing. The frozen
ordered set is `4111111111111111`, `5555555555554444`, `378282246310005`,
`6011111111111117`. One local mulberry32 draw selects index 0–3; no other PAN
is constructed, no IIN range is implied and no brand API is exposed. Signed
seeds normalize to uint32; explicit seeds preserve global MT; null consumes
one global seed draw. `now` is ignored without inspection. The independent
Python builder and 2,008 seeded expectations are committed with the tests.
Repeated outputs are expected. Qualification is for exact published test
specimens in the source's context, without uniqueness, universal nonassignment,
issuer/account identity, authorization or guaranteed safety in live processing.
Never present generated output as a real card or submit it to live processing.
No expiry, CVV/CVC, PIN or complete cardholder record is modelled.

**PCI/security — sourced boundaries, no compliance certification.** The
[PCI SSC document library](https://www.pcisecuritystandards.org/document_library/)
currently identifies PCI DSS v4.0.1. Its normative PDF returned HTTP 403;
requirements here are sourced to acquired official FAQs, not a claim to have
read that protected PDF. PCI SSC's [release notice](https://blog.pcisecuritystandards.org/just-published-pci-dss-v4-0-1),
11 June 2024, dates v4.0.1 and the retirement of v4.0 on 31 December 2024;
its [3 June 2026 consultation notice](https://blog.pcisecuritystandards.org/request-for-comments-pci-data-security-standard-pci-dss-v4.0.1)
still identifies v4.0.1 as current. The release notice retains the 31 March 2025
effective date for the future-dated requirements. [FAQ 1492](https://www.pcisecuritystandards.org/faqs/1492/)
(April 2024) explains display requirement 3.4.1 and storage 3.5.1; its exception
for displaying more than the BIN and last four digits requires documented business
need. Stored PAN must be unreadable using the specified storage protections;
the FAQ also identifies keyed cryptographic hashing after 31 March 2025 under
3.5.1.1. A last-four display mask supplies none of those storage protections.
[FAQ 1146](https://www.pcisecuritystandards.org/faqs/1146/)
(July 2025) names “protection of primary account number (PAN)” and distinguishes
display masking from irreversible truncation: masking retains underlying data.
[FAQ 1091](https://www.pcisecuritystandards.org/faqs/1091/) (June 2022) makes
acceptable truncation dependent on brand/length and warns about reconstructing
PAN from combined formats. This library performs display masking, not
irreversible truncation, encryption, tokenization, access control or PCI assessment.

String conversion, JSON, raw formatting and native PHP serialization expose the full PAN. The explicit masked format and the PAN debug view show the last four digits. Library errors redact the original input. Laravel Resources, the presenter and Symfony Serializer all support explicit masking. Typed database conversions and editable Forms support PAN and null. Applications must implement the access, display and storage controls appropriate to their use. [Presentation and persistence](../guide/serialization.md)

**Residual exposure and issued-example.** Caller/framework frames, raw requests,
Laravel validated data, Symfony validation roots, application-supplied exception
messages, application logs,
reflection and arbitrary third-party serializers remain outside this boundary.
Package-created Symfony violations clear their invalid value; the host's root
can still retain the submitted input. PAN factory messages are static and safe;
the inherited public exception constructor cannot protect a caller who puts PAN
into its custom message.
Detection candidates include parsed objects whose JSON can expose the full input.
Use explicit PAN selection. IMEI, GTIN, ISBN and national collisions assert no
card purpose. The published arithmetic/sandbox witnesses support the tested
rules; no customer PAN or issued-account reality service was used. Universal
issued-population coverage and absence of false negatives remain unproved.

**Acquired source identities.**

Access date: 11 November 2026. Bytes and SHA256 identify acquired bodies unless
explicitly labelled browser extraction. Copyrighted normative documents
and full card records are not distributed with the package.
Catalogue/ANSI direct HTML requests returned 403; the browser extraction was
read and its receipt is separately identified. No body digest is invented for
the unavailable IMANOR file or protected complete 2017 standard.

| Source | Bytes | SHA256 |
|---|---:|---|
| 2017 final public preview | 436084 | `6ee061e47491febd25b9bd7a865fd32e119f4816064c39c982bbaec4ed660af8` |
| 1993 final public preview | 1239740 | `9296ebd22534400db9a7efaf4bdc3d2444a994ca10674117c28cb1075ecba700` |
| 2016 DIS download, excluded as final | 329814 | `f948306e980d40d1b45a774464b9d6812e0c7b6e9015400d31ff785acae32180` |
| Visa sandbox guide HTML | 55214 | `b112d95962951b970381637402928e25ac9a77b411dd3ce7b390d53c29c55ac5` |
| PCI FAQ1492 HTML | 654260 | `a3d37003b133a16ea76cd0ffa8ce668fc1b169d25f1ad90c0d8b257b6ac8c746` |
| PCI FAQ1146 HTML | 653652 | `bf6053f9fbc819ae61c45f017c2ff28e62210d7fcc62b06000b749f8b65a5fa5` |
| PCI FAQ1091 HTML | 657706 | `7be5ad17ead53c16dfe4f5631feba3ef218d9f4adc26e82e252ec703164ab6ee` |
| PCI document library HTML | 669279 | `ec9b251af8c2b091217a6ab1d7e7c8939e5f036f5f88121734bb2971955f685a` |
| PCI v4.0.1 release notice HTML | — | `b31e74f7283312fbaf5190b3acbd321562bd81182f87295463d6f3df87fc0a03` |
| PCI 2026 consultation notice HTML | — | `716761fe69ff0eff99ae375eba435f502f69796efbf010a11bba90fac2a9549d` |
| ISO Part 1 browser-extraction receipt | — | `a7d1cfa562de48e2cfe77dd1b5fc0a08a2fd64ede3d3da039138eb0878af1dbf` |
| ISO Part 2 browser-extraction receipt | — | `50e4ab0062cb81baddc2ad8687f168471f7b331ede0465d29a819a713145ca03` |
| ANSI browser-extraction receipt | — | `46b68fb75bd0232d0308d26a5498607d8e3791d4d3cfb64596f11f351d9c6058` |

<a id="global-bitcoin-provenance"></a>

## Bitcoin payment address

`global.bitcoin` · `Stdnum\Global\Bitcoin`

Mainnet and testnet P2PKH/P2SH Base58Check, and native SegWit v0–16 with the network, program length, padding and Bech32/Bech32m rules.

**Encoded fields.** `addressProfile(): BitcoinAddressProfile` distinguishes the six supported combinations in `Stdnum\Global`. The testnet cases describe an encoding shared by multiple test chains. `witnessVersion(): ?int` returns the native witness version, including zero, or `null` on either legacy format. `witnessProgramLength(): ?int` returns the program size in bytes after removing padding, or `null` on a legacy address. For version zero, the [BIP-173 examples](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0173.mediawiki) distinguish P2WPKH (20 bytes) from P2WSH (32 bytes). This distinction applies only to version zero. These fields cannot identify the receiving party or establish spendability. In particular P2SH does not reveal the underlying script.

| Encoding | Mainnet case | Testnet case | Witness version |
| --- | --- | --- | --- |
| Base58Check P2PKH | `MainnetP2pkh` | `TestnetP2pkh` | `null` |
| Base58Check P2SH | `MainnetP2sh` | `TestnetP2sh` | `null` |
| Native SegWit | `MainnetSegwit` | `TestnetSegwit` | 0–16 |

The [Bitcoin Developer Reference](https://developer.bitcoin.org/reference/transactions.html#address-conversion) specifies “0x05 for P2SH addresses on mainnet” alongside the three other version bytes. After full validation the first Base58 character suffices. Version zero contributes a leading `1`. For version `v` above zero, the entire 25-byte integer lies between `v × 256²⁴` inclusive and `(v + 1) × 256²⁴` exclusive. In base 58 those bounds give leading `3` for 5, `m` or `n` for 111, and `2` for 196. [BIP-173, Segwit address format](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0173.mediawiki) places “the witness version” in the first data character after `bc1` or `tb1`. See the BIP-350 update below.

**Validation only.** The reviewed sources establish no independently qualified safe generation domain for this identity.

**PASS for mainnet and testnet P2PKH, P2SH and native SegWit address encodings. Validator-only.** BIP-13 describes a Bitcoin address representing the encoded hash of a script. BIP-385 specifies that the `addr(ADDR)` descriptor produces the output script for that address. The Object facet therefore covers an encoded payment destination. The canonical text retains its version and network encoding. No wallet, payee, bank, account or transaction is identified by this contract. [BIP-13, address format](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0013.mediawiki) · [BIP-385, addr()](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0385.mediawiki)

- **Legacy address.** **SOURCED.** The Bitcoin Developer Reference names “P2PKH and P2SH outputs” and specifies the address version, hash and checksum. Decode the case-sensitive Base58 alphabet. Each leading 1 represents one leading zero byte. The result must contain exactly 25 bytes. Its version is 0 or 5 for mainnet, 111 or 196 for testnet, respectively. Preserve the input text. Verify the final four bytes against the first four bytes of SHA256(SHA256(version plus 20-byte hash)). Spaces, strings in other alphabets and other version bytes fail. [Bitcoin Developer Reference, Address Conversion](https://developer.bitcoin.org/reference/transactions.html#address-conversion) · [BIP-13, Specification](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0013.mediawiki).

- **Native witness address.** **SOURCED.** BIP-173 specifies the human-readable part `bc` or `tb`, followed by 1, a witness version, the 5-bit program groups and six checksum symbols. Only its 32-symbol alphabet is accepted. A wholly uppercase spelling compacts to lowercase. Mixed case fails. The version is 0–16 and the decoded program is 2–40 octets. Any residual group contains at most four zero bits. Version 0 requires exactly 20 or 32 octets. These limits also bound the length below Bech32's general 90-character maximum. [BIP-173, Bech32 and SegWit address formats](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0173.mediawiki).

- **Pairing of version and checksum.** **SOURCED.** BIP-350 states “Bech32 remains in use for segregated witness outputs of version 0.” Versions 1–16 use Bech32m. The BCH residue over the expanded network prefix and complete data is 1 or 0x2BC830A3, respectively. Either residue on the wrong version fails. A version-1 address for a two-to-forty-octet program satisfying the encoding rules passes even when the program does not describe a recognized spend type. BIP-350's accepted and rejected vectors exercise both checksum constants, version 16, padding, lengths and the human-readable prefix. [BIP-350, Specification and Test vectors](https://github.com/bitcoin/bips/blob/0d99ffd39fdaf75209c43b1f8ec3fbbc23f10814/bip-0350.mediawiki).

- **Networks and historical scope.** **SOURCED.** Bitcoin Core's published test suite demonstrates overlapping legacy version encodings for testnet, signet and regtest. An accepted testnet spelling cannot distinguish all test chains. The `bcrt1` witness form belongs to regtest and falls outside the mainnet/testnet scope. URI schemes, descriptors, keys, Lightning invoices and other cryptocurrencies have separate purposes. The validator performs no chain or account queries. [Bitcoin Core v30.0, key I/O test vectors](https://github.com/bitcoin/bitcoin/blob/v30.0/src/test/data/key_io_valid.json).

- **Disclosure and generation.** **SOURCED** for linkability. The Bitcoin privacy guidance explains that published addresses can be linked with a person's identity and transaction history. String conversion and JSON return canonical text. Select the masked format for display. **UNSOURCED** for any guaranteed harmless, unspendable address-creation domain. Public test vectors can be valid payment destinations. No Faker is provided. Checksum success establishes neither ownership, spendability, balance nor safety for transfers. [Bitcoin privacy guidance](https://bitcoin.org/en/protect-your-privacy).

The independent tests use published addresses and invalid transcriptions. They do not use private keys, generate keys or sign transactions. The BIP-173/350 example address data is credited to Pieter Wuille and Greg Maxwell under BSD-2-Clause. The Core address test data is copyright 2009–2025 The Bitcoin Core developers and Bitcoin Developers, under MIT. The fixtures supply this project's verdicts and typed reasons. No upstream implementation is included. Python 2.2 identifies this same family, with a different validation scope. [BSD-2-Clause](../../LICENSES/BSD-2-Clause.txt) · [Bitcoin Core license](https://github.com/bitcoin/bitcoin/blob/v30.0/COPYING)

<a id="global-cusip-provenance"></a>

## CUSIP securities identification

`global.cusip` · `Stdnum\Global\Cusip`

Primary sources reviewed on 12 November 2026:

- **SOURCED — identity/current catalogue.** The ANSI store marks
  [ANSI X9.6-2020 (R2026)](https://webstore.ansi.org/standards/ascx9/ansix92020r2026)
  most recent, titled *Committee on Uniform Security Identification Procedures
  Securities Identification CUSIP*. Its catalogue describes configuration and
  portion meanings, identifies ASC X9 as provider and lists the full document as
  paid. The linked preview resolved to the store landing page. The paid current
  text was neither acquired nor reproduced, so its individual clauses are not
  claimed reviewed. The [2020 catalogue](https://webstore.ansi.org/standards/ascx9/ansix92020)
  points to R2026 and labels 2020 historical. Public current issuer documentation,
  rather than another library, supplies the implemented detailed arithmetic.
- **SOURCED — issuer/public formation.** CGS's
  [Resource Center](https://www.cusip.com/resources.html) links
  [Inside the CUSIP Identification System](https://experience.cusip.com/inside-the-cusip-system),
  whose embedded [2024 guide](https://storage.pardot.com/1012812/1724352321TRtwcVEZ/Inside_the_CGS_Identification_System.pdf)
  identifies the nine-character CUSIP on printed p5. Page 8 states: “A check digit
  based on the Modulus 10 Double Add Double technique will be assigned to each
  CUSIP security identifier.” Pages 5–9 define issuer 6, issue 2 and decimal check 1;
  pp8–9 give alternating
  character weights 1/2, decimal digit sums, A=10 through Z=35 and completion to
  MOD10. Zero is the single decimal complement when the sum is already divisible.
  Public worked `837649128` has body 42+8=50; `392690QT3` has body 47+3=50.
  The [current identifier page](https://www.cusip.com/identifiers.html) illustrates
  `303075105`, `023135106` and Canadian `008911703` embedded in an ISIN.
  For a US or Canadian ISIN, call `toCusip()` to validate the embedded CUSIP.
- **SOURCED — symbols, deliberately bounded.** The 2024 guide's printed p9 marks
  *=36,@=37,#=38 as PPN System values. The Resource Center also links CGS's
  [Private Placement Numbers factsheet](https://storage.pardot.com/1012812/1682043307qR8nsyJu/CGS_Private_Placement_Numbers_20230306.pdf),
  2023, p1: “CUSIP Global Services (CGS) was selected by NAIC to create, assign,
  and administer the PPN system (a CUSIP-like numbering system).” Its features
  place the three symbols in positions 6, 7 or 8 of the CUSIP number to identify PPNs. This explicitly
  qualifies a private-placement-compatible formation branch; no symbol at 1–5 is
  admitted and no PPN registration/type is inferred. Arbitrary symbol positions
  from broad library regexes would exceed this source. General CUSIP-alphanumeric
  wording alone would fail to preserve the qualified private-placement branch.
- **SOURCED history; bounded formation policy.** The [public ANSI 2014 preview](https://webstore.ansi.org/preview-pages/ASCX9/preview_ANSI%2BX9.6-2014.pdf),
  approved 23 December 2014, p1§3.1 describes alphanumeric issuer 6/issue 2 and numeric
  control. Its foreword records introduction in 1967, adoption in 1968 and expansion
  of issuer positions 2–5 from 1992. This historical source is used for historical
  formation, not as the unreviewed 2026 normative text. Current CGS's brief issuer
  description still singles out fifth/sixth alphabetic positions, while its
  alphanumeric overview is broader. No speculative first-position, issuer, reserved
  range or instrument-category allocation bans are imposed. In particular, I/O
  exclusions stated for debt issue allocation are not imported into all CUSIPs.
- **Related identities and acceptance cost.** CGS independently identifies CINS
  with an initial geographic letter and its own assignment purpose; its examples
  `G0052B105`/`G3165B103` share the implemented formation and control. They remain
  structural overlaps, not validated CINS allocation. Accepting the alphanumeric
  structural envelope therefore admits CINS-shaped and unallocated values. No
  allocation dataset or normative proof supports excluding all initial letters;
  no country is decoded. Full current-standard clause verification and broader
  historical/issued-population coverage remain open risks. CGS's ISIN examples
  have their own country prefix and check digit. The CUSIP parser rejects full
  ISINs. For a standard CUSIP with a known US or Canadian assignment, use
  [`Isin::fromCusip()`](#national-securities-codes-and-branch-identifiers).
  Private-use punctuation gives `null`.
- **Presentation and reality limits.** Bare uppercase ASCII is canonical; neither
  lowercase folding nor separator deletion is inferred from arithmetic spacing or
  another library. Raw is identity and Masked conceals all nine positions.
  Original-input bounds precede grammar/length/control checks; nonalphabet input
  is `InvalidFormat`, canonical-alphabet wrong width `InvalidLength`, positional
  or decimal-control grammar `InvalidFormat`, wrong control `InvalidChecksum`.
  The same issuer's published complete numerical and letter illustrations provide
  bounded specimen evidence for rejecting arithmetic/grammar rules. Symbol vectors
  are independently constructed from the explicit PPN-compatible rule. There was
  no public registration query, licensed corpus download or exhaustive reality
  test; absence of false negatives over all issued CUSIPs is not asserted.

**Generation**

**CONTROL_CONSTRAINED.** Eight existing portable RNG draws select decimal body
characters; the control completes MOD10. This deliberately narrow historical
numeric subset avoids pretending to reproduce issuer allocation or generate every
modern branch. It preserves uint32 seed normalization, explicit-seed global-MT
isolation and the single omitted-seed MT draw. `now` is accepted without inspection.
Independent Python contribution tables and complete-number enumeration supply the
fixtures, including 72 exact seed results, before PHP production code exists.
Published worked examples qualify that builder, and a changed control proves it
can reject a defect. Validator/Faker agreement alone is not accepted as evidence.

**Access, licensing and scope.**

[ABA's CUSIP page](https://www.aba.com/about-us/our-story/cusip-securities-identification)
was accessible in the initial web read but a follow-up request received 403; this
partial access is recorded and is not the source for any missing arithmetic rule.
CGS's [current licensing page](https://www.cusip.com/services/license-fees.html)
distinguishes direct/indirect access and usage of commercial CGS products/data and
separate authorized redistribution terms. Its site terms reserve proprietary
rights to data and distinguish public viewing from database access. ANSI retains
copyright in its standard. No protected standard, licensed dataset, issuer mapping,
CGS source code or complete guide is distributed; references, minimal public
numerical illustrations and independently constructed fixtures are retained.
CUSIP is an ABA trademark. This implementation provides no legal opinion or grant
of assignment, lookup, redistribution or licensing rights. Synthetic identifiers
may coincide with real numbers; no uniqueness or nonassignment promise follows.

External Python/JavaScript mappings are identity-only comparison metadata, not
normative sources or semantic-parity claims.

<a id="global-figi-provenance"></a>

## Financial Instrument Global Identifier

`global.figi` · `Stdnum\Global\Figi`

Primary material reviewed on 12 November 2026:

- **SOURCED — identity and edition.** The [OMG catalogue](https://www.omg.org/spec/FIGI/1.3)
  identifies version 1.3, September 2026, normative document `formal/26-09-09`.
  Versions 1.0/1.1/1.2 were adopted December 2015/May 2025/March 2026.
  [OMG 1.3](https://www.omg.org/spec/FIGI/1.3/PDF), §8.2.1, names the exact
  subject: “A Financial Instrument Global Identifier (FIGI) is a unique, persistent
  twelve-character string that serves to identify financial instruments.”
- **SOURCED — domain and arithmetic.** OMG 1.3 §§6.1.2/8.2.4: consonant
  prefix 2, `G`, digit/consonant body 8, decimal control. Y is allowed; AEIOU
  are not. Prefixes BS/BM/GG/GB/GH/KY/VG are forbidden. Convert characters
  with base36 values, double original positions 2/4/6/8/10, sum each product's
  decimal digits and complete the sum to a multiple of 10. A divisible sum has
  control 0. This operates on characters before decimal folding, unlike ISIN's
  expansion-first control. Worked examples are `BBG000BLNQ16` and `NRG92C84SB39`.
  Syntax/datatype lists agree on seven bans; table 2.1 and an earlier ontology
  table retain five. The [historical 1.0](https://www.omg.org/spec/FIGI/1.0/PDF)
  syntax/datatype already contain seven, so no new historical cutoff is inferred.
  The linked [normative Turtle](https://www.omg.org/spec/FIGI/20260201/GlobalInstrumentIdentifiers.ttl)
  also lists seven bans, but its prefix character class omits Y. The parser
  follows the explicit prose allowing Y; this document conflict remains visible
  without inventing a narrower rejection or a provider-allocation claim.
- **SOURCED — current providers and bounded reality evidence.** [OpenFIGI FAQ](https://www.openfigi.com/about/faq)
  identifies BB/Bloomberg and KK/Kaiko, confirms the control and supplies the
  complete IBM arithmetic. The [allocation rules](https://www.openfigi.com/about/allocation-rules)
  publish `KKG000000M81`, `BBG006FCL7J4` and `KKG000006F26` as crypto examples.
  [OpenFIGI overview](https://www.openfigi.com/about/overview) separately names
  each field and describes metadata outside the identifier. OMG§2.2 allows
  multiple certified providers: current provider membership is not a rejection
  rule. Passing an arbitrary permitted prefix asserts neither certification nor
  registration. These public specimens supply bounded issued-example evidence; exhaustive
  issued/historical coverage remains an open risk. No live lookup was performed.

**API and synthetic generation policy.**

The canonical parser accepts exactly twelve bare ASCII uppercase characters.
There is no inferred lowercase conversion, whitespace deletion or separator
grammar. The original input bound precedes parsing; non-ASCII/punctuation errors
precede length, a wrong ASCII alphanumeric width is `InvalidLength`, forbidden
syntax is `InvalidFormat`, and a wrong control is `InvalidChecksum`. Raw and
`compact()` are identity; Masked hides all twelve positions. Provider/body/control
getters disclose only source text; metadata, issuer, venue and instrument type
are not derived.

The **CONTROL_CONSTRAINED** Faker selects the ordinary `BBG` syntax subset,
draws eight characters from the 31-character digits/consonants alphabet using
the unchanged portable RNG and appends the control. This is local sampling over
`31^8` structural bodies, with no allocation or minting request. Acceptance is
broader than the generation subset and includes KK and future permitted prefixes.
Explicit seeds preserve global MT state, omitted seeds consume the existing one
MT seed draw, uint32 normalization remains unchanged and `now` is ignored without
inspection. Independent table/congruence fixtures and seed expectations precede
the implementation; Faker/validator agreement supplies no independent evidence.

**Rights and exclusions.**

The FAQ describes FIGI symbology as freely usable and redistributable and
separately identifies third-party identifier restrictions. The overview explains
the MIT declaration. OMG's document license permits software based on the
specification; its specification text, trademarks and conformance claims retain
separate terms. No complete specification, ontology, security database, proprietary
crosswalk or external implementation is redistributed here. Only minimal public
examples and independently constructed fixtures are retained. No certification
or full OMG conformance is claimed.

The local type checks structure and control. It establishes no issuance,
registration, existence, provider certification, financial instrument identity,
uniqueness, nonassignment, reservation, ownership, activity, listing, eligibility
or rights. A synthetic value can coincide with an issued identifier. Composite,
share-class and trading-venue contexts require external metadata and are not
inferred from equal syntax. A FIGI cannot supply a CUSIP, CINS, ISIN, SEDOL,
WKN or CFI. See [national securities codes](#national-securities-codes-and-branch-identifiers)
for the supported structural conversions involving an ISIN.

SHA-256 of OMG 1.3:
`3ae924fa1798836df86f3c697b08daa4faa0ab3aea7eaf3e9754d2867e7d370e`;
OMG 1.0 `7c5fd23cff6672543f473bdf86cb873a034edc685f6d2b6259585848ab5e61df`.
The source digests identify the full editions inspected.

<a id="global-cfi-provenance"></a>

## Global Classification of Financial Instruments code

`global.cfi` · `Stdnum\Global\Cfi`

Primary sources reviewed on 12 November 2026:

- **SOURCED — identity and edition.** The
  [ISO catalogue](https://www.iso.org/standard/81140.html) names
  “Classification of financial instruments (CFI) code”. ISO 10962:2021 is
  edition 5, published May 2021 and confirmed 14 October 2026. The previous
  2019 edition is withdrawn. The paid clean complete text was not obtained;
  the available Online Browsing Platform reader required JavaScript. No
  complete-clause review is claimed.
- **SOURCED — width, alphabet and positions.**
  [SIX's current standards page](https://www.six-group.com/en/products-services/financial-information/market-reference-data/data-standards.html)
  identifies the same ISO 10962 CFI and its six-letter structure. Its linked
  [current workbook](https://www.six-group.com/dam/download/financial-information/data-center/cfi/cfi-20210507-current.xlsx)
  separates Category, Group and four attributes. All six positions are letters;
  none is a check character. The ISO/TC 68
  [published ESVUFR example](https://committee.iso.org/sites/tc68/home/news/content-left-area/news-and-updates/add-a-post-5.html)
  independently resolves E/S/V/U/F/R and illustrates multiple instruments
  sharing one CFI. That article is dated 3 August 2020 and concerns the DIS
  proposal; it is specimen evidence, not the current-edition authority.
  Current SIX ESXXXX choices confirm the specimen's attributes.
- **SOURCED — accessible maintained list and its limits.**
  [ANNA's CFI section](https://anna-web.org/identifiers/) confirms that the May
  2021 revision externalized the classification list and that SIX maintains
  it. The reviewed current workbook has 94 sheets, SHA256
  `2ac905b352e6ccf8a5cfb64625cc0062c07a17f13d82aa8ef85e9b875e904449`.
  Its introduction carries ISO 2021 copyright but a stale 2019 catalogue link;
  that hyperlink does not establish the applicable edition. The
  [SIX lookup tool](https://www.six-group.com/dam/download/financial-information/data-center/cfi/cfi-tool.html)
  also contains historical versions and change/status metadata. Neither asset
  is bundled or consulted at runtime. No complete current/historical semantic
  conformance or classification coverage is inferred from their accessibility.
- **SOURCED, bounded — X and M.** SIX's attribute rows identify X as
  not applicable/undefined and provide M for miscellaneous values in specific
  contexts. Its ESXXXX, EMXXXX and MMXXXX labels distinguish those roles.
  The official ISO member
  [SIST's 2021 redline preview](https://ecommerce.sist.si/catalog/standards/iso/71b3a722-c42d-453a-9cfb-c53bafba2381/iso-10962-2021)
  describes X for unknown, unavailable or inapplicable attributes, not as a
  generic unknown Category or Group; M is available only in the provided
  parent context. That preview mixes old and revised text, so it is not a
  substitute for a clean complete normative body. The parser does not turn
  X/M into semantic labels or introduce rejecting rules from the preview.
  Accepting `XXXXXX` or `AMMMMM` is lexical acceptance only.
- **SOURCED — maintenance and historical caution.** SIX's
  [maintenance guidelines](https://www.six-group.com/dam/download/financial-information/data-center/iso-currrency/maintenance-agency-guidelines.pdf)
  are a public, non-normative operational guide. Sections 4.1.2–4.1.4 address
  backward compatibility, deprecation without automatically prohibiting use,
  and version/release/change metadata. Section 5 requires approval followed
  by publication; section 6 normally consolidates list updates no more often
  than annually, with market/regulatory exceptions. This is distinct from
  the standard's revision cycle. Current-list absence alone does not justify
  rejecting historical codes.
- **Presentation policy.** Only outer space, tab, LF, CR, VT and FF are
  trimmed. ASCII lowercase is folded after verifying the letter alphabet.
  These are explicit library conveniences, not sourced claims that the
  standard is case-insensitive. Internal whitespace, punctuation, digits,
  Unicode and NUL fail format; otherwise wrong width fails length. The
  existing raw input bound takes precedence. Raw, JSON and string conversion
  preserve the canonical value; Masked hides all six positions.
- **UNSOURCED — deliberate lexical acceptance
  (`global-cfi-combinations-unchecked`).** The parser accepts all
  `26^6 = 308,915,776` canonical letter strings, including undefined
  categories/groups and incompatible attributes. The difference from the
  complete valid current/historical population has not been established.
  This is a declared false-positive exposure, not a claim that every
  accepted tuple is a valid classification. No incomplete current snapshot
  becomes a historical rejection policy.
- **Facets and reality limit.** Global/Security follows the official
  international financial-instrument classification purpose. The three
  getters return substrings, never meanings, names, eligibility or identity.
  Detection supplies no checksum, maintained-table or semantic corroboration.
  The published ESVUFR specimen exercises rejecting lexical rules; other
  boundary/combinations are independently constructed. This is bounded
  specimen evidence. Complete real-issued and historical coverage remains
  an open issued-example risk; no universal absence of false negatives is asserted.

**Generation**

**SOURCE_CONSTRAINED.** SIX's ESXXXX sheet supplies voting `VNRE`, restrictions
`TU`, payment status `OPF` and form `BRNM`. The Faker selects the narrower
`ES[VNRE][TU][OPF][BRN]` subset: 72 combinations with four existing portable RNG
draws, no retries and no classification dataset. It avoids contextual M and
unknown X without banning them from lexical input. Explicit seeds preserve
global MT state; omitted seeds consume one MT seed draw; uint32-equivalent
seeds agree. `now` is accepted and ignored without inspection.

Independent source-first tests cover the official specimen, all 156
letter/position probes, the 72 source-qualified combinations, lexical X/M
boundaries and 11 literal independent uint32 seed expectations. Faker/validator
agreement alone is not the acceptance oracle.

**Licensing and scope.**

The maintenance guide makes the code list publicly and freely accessible for
use; the workbook and lookup tool display ISO copyright. Public availability
does not establish a permissive redistribution licence. No general MIT/CC
grant was found for those assets. The package distributes an original local
implementation, minimal attributed facts/specimens and synthetic fixtures,
without a full standard, classification list, lookup software or instrument
dataset. Parsing and generation grant no data or licensing entitlement.

Neither operation establishes allocation, registration, instrument existence,
trading status, uniqueness or unassigned status. A generated classification
may already describe many instruments. No live classification/assignment
lookup or registration request occurs.

<a id="global-lei-provenance"></a>

## Global Legal Entity Identifier

`global.lei` · `Stdnum\Global\Lei`

**Encoded fields.** `prefix(): string` reads the four leading characters.
The [Regulatory Oversight Committee](https://www.leiroc.org/lei.htm) describes
“The LEI Code” and “A four character prefix allocated uniquely to each Local
Operating Unit (LOU) issuing LEIs.” The prefix may lack this meaning before
30 November 2012. A later transfer can change the managing LOU.
`usesModernLayout(): bool` checks the reserved 00 field and control range
02–98 against the modern structure below. A match cannot establish an issue
date or issuer. A mismatch leaves the existing compatibility checks intact.
`entityCode(): ?string` returns positions 7–18, the ROC’s “Entity-specific part”,
only when `usesModernLayout()` is true. Other layouts return `null`.
`checkDigits(): string` preserves positions 19–20 in all accepted layouts,
including the compatibility pairs `00`, `01` and `99`.

- **Global identifier, entity eligibility and Company purpose facet.** [ISO catalogue](https://www.iso.org/standard/78829.html),2020 edition 1/current confirmation 2026; title “Legal entity identifier (LEI)”; public scope covers financial-transaction legal entities and eligible business individuals. SOURCED purpose; never holder classification.

- **Twenty uppercase ASCII characters, first 18 alphanumeric/final 2 decimal, no separators.** [ISO 2020 public preview](https://cdn.standards.iteh.ai/samples/78829/91dbf00ce17b4b4293a06e5e1312c6a8/ISO-17442-1-2020.pdf),§4, actual ISO17442-1:2020(E), first edition 2020-08; representation `18!c2!n`. SOURCED; lowercase/outer whitespace tolerance is library input policy.

- **Complete original-order expansion remainder 1; modern 02..98 construction domain.** Same 2020 preview,§5.1, explicitly names LEI and ISO/IEC7064 MOD97-10. SOURCED; does not expose§5.2's conversion table.

- **A10..Z35, append 00,98−remainder, append control.** [ISO 2019 public preview](https://cdn.standards.iteh.ai/samples/75998/2b77042cb3a346fda3b26dfd6bfd42ca/ISO-17442-2019.pdf), ISO17442:2019(E), second edition 2019-04,§5.2. SOURCED for its period; CORROBORATED current continuity, `global-lei-mod97-current-continuity`; primary current full procedure remains unread.

- **Modern 4+2+12+2 fields; original issuing versus managing LOU; pre-2012 prefix limit.** [ROC Global LEI System](https://www.leiroc.org/lei.htm), undated live page observed 2026-11-09; “The LEI Code is structured as follows” SOURCED modern fields/history; does not authorize universal contemporary allocation checks.

- **Non-00 body compatibility without issue-date lookup.** Same ROC qualification plus the three [GLEIF API](https://www.gleif.org/en/lei-data/gleif-api/) observations in `tests/Reality/corpora/global-lei-issued.json`. UNSOURCED broader acceptance, `global-lei-reserved-field-history`; arbitrary non-00 tuples are not proved assigned.

- **Modulo-valid00/01/99 compatibility without issue-date lookup.** [GLEIF DQ v2.0](https://www.gleif.org/_documents/blog/20171205-gleif-enhances-its-data-quality-management-program-to-maximize-transparency-on-data-quality-achieved-in-the-global-lei-system/2017-12-05_LEI-Data-Quality-Checks_v%202.0.pdf),2017-12-05,C000066: “LEI code is compliant with ISO 17442”; “Legacy codes still accepted”; [current DQ v3.5/v1.9](https://www.gleif.org/lei-data/gleif-data-quality-management/data-quality-checks/2026-04-29_dqc_rulesetting_3.5_v1.9_final.xlsx), C000066/v3.0.1, boundary 2016-07-07. Historical grandfathering SOURCED; broader undated acceptance UNSOURCED, `global-lei-control-pair-history`; no fixed issued 00/01/99 corporate specimen acquired.

- **Fixed 5067 Faker prefix and positive published anchor.** [GLEIF LEI identity](https://www.gleif.org/en/organizational-identity/lei-vlei/the-legal-entity-identifier-lei), observed 2026-11-09: “GLEIF's Legal Entity Identifier (LEI): 506700GE1G29325QX363” SOURCED literal prefix/example; no reservation or allocation promise.

- **Minimal public reference-data reuse.** [GLEIF data terms](https://www.gleif.org/en/meta/lei-data-terms-of-use), observed 2026-11-09,§II.1–II.3; LEI/data access under CC0; [Golden Copy](https://www.gleif.org/en/lei-data/gleif-golden-copy) and [supporting documents](https://www.gleif.org/en/lei-data/access-and-use-lei-data/supporting-documents) identify current reference-data formats. SOURCED data reuse, subject to service terms; no relicensing of ISO or unrelated documentation.

The bounded corpus retains three public legal organisations only: GLEIF,
JPMorgan Chase & Co., and JPMorgan Chase Bank, National Association. Exact LEI,
returned name/ELF code, retrieval UTC, API/CDF version, Golden Copy publication
time and separately observed entity/registration statuses are retained. All three
were ACTIVE entities and ISSUED registrations at observation; those are distinct
dated facts. Passing checksum certifies neither. API responses were reduced to
these facts; no addresses, officers, ownership graph or personal records are kept.

Independent fixtures freeze 42 constructed bodies,97 residues, 3 historical
residue-equivalent controls and 2,008 seeded predictions. Only the separately
attributed GLEIF publication is a published unit anchor. No generated number is
sent for lookup. Three corporate positives do not prove absence of false
negatives across every historical assignment. The unread current detailed
procedure and absent issued legacy-control specimens remain open risks.

The narrow search read the linked catalogue/previews, ROC, GLEIF identity/API/
Golden Copy/terms/supporting documents, the 2017 DQ change and the current GLEIF
DQ v3.5 download. No claim of exhaustive source absence is made. No oracle library
implementation, LGPL code, full ISO document or source archive is copied into Git.
PNI, ISO17442-2 certificates, ISO17442-3/vLEI credentials, issuance, registration,
parent graphs, BIC/ISIN mapping and live validation services remain out of scope.

<a id="global-sedol-provenance"></a>

## Global SEDOL securities identifier

`global.sedol` · `Stdnum\Global\Sedol`

Primary sources reviewed on 12 November 2026:

- **SOURCED — current edition and identity.** LSEG's
  [documentation index](https://www.lseg.com/en/data-analytics/market-data/data-analytics-pricing/data-symbology/sedol/sedol-documentation)
  links [Service & Technical Guide v8.9](https://www.lseg.com/content/dam/lseg/en_us/documents/sedol/sedol-masterfile-service-and-technical-guide.pdf),
  October 2026, published 4 November 2026. Section 9.1, printed p16, explicitly
  names the identifier: “SEDOL codes are 7-character alphanumeric codes.”
  Section 10.6 separately identifies the `SEDOLCode` field as `CHAR(7)`; the
  [product page](https://www.lseg.com/en/data-analytics/market-data/data-analytics-pricing/data-symbology/sedol)
  identifies the issuing service as SEDOL Masterfile. These sources concern
  SEDOL itself, rather than ISIN, MIC, TIDM or the issuer's other identifiers.
  Version 8.9 supersedes the earlier
  [v8.8](https://www.lseg.com/content/dam/lseg/en_us/documents/sedol/sedol-masterfile-service-and-technical-guide-v8.8.pdf),
  April 2023/effective 29 May 2023, for current formation. The latter's sections 8.1–8.5
  were reviewed independently for historical agreement. V8.9's version-control
  entry covers 27 August–29 October 2026; it is not an invented activation date for
  a different identifier format. PDF SHA256: v8.9
  `662275d7555f9f18d60abb8b492757209d6af9b210f7595d42d59bb35839fc9f`;
  v8.8 `e650fdfc2b364a5f4e36fb157961287ce995bba3d941380cb7312eac89ae8d80`.
- **SOURCED — modern and legacy domains.** V8.9 sections 9.1–9.2, p16
  (v8.8 sections 8.1–8.2), retain numeric codes created before March 2004.
  Modern position 1 is B–Z excluding vowels; positions 2–6 also admit 0–9;
  position 7 is decimal. Y is admitted. The numeric legacy branch admits all
  seven-digit values satisfying the control, without interpreting the lead digit as
  a current allocation range. The guide's exclusions concern new allocations;
  applying them to legacy structure would discard the history it preserves.
- **SOURCED — arithmetic, including zero.** V8.9 sections 9.3–9.4, pp17–18
  (v8.8 sections 8.3–8.4), publish consonant values matching base36, B=11 through
  Z=35, numeric values 0–9 and body weights 1,3,1,7,3,9. Add the decimal control
  with weight 1; the total must be divisible by 10. Equivalently the control is
  `(10 - bodySum % 10) % 10`. V8.9 explicitly specifies 0 for a divisible body
  sum. For the published `B1F3M59`, the body sum 161 plus 9 equals 170. V8.8 p18's
  claim that 161 itself is divisible by 10 is an explanation error, corrected in
  v8.9 p18. The latter also clarifies the negative `B1H54P6`: body 303 plus 6 is 309;
  control 7 gives 310 (`B1H54P7`). The derivation `B123456` has body 94 plus 6=100.
  There is no arithmetic exception for either old prose error.
- **Presentation policy.** The canonical parser accepts exactly seven bare ASCII
  uppercase characters. Neither lowercase conversion nor whitespace/separator
  deletion is inferred from an unrelated library. V8.8 prints hyphenated arithmetic
  illustrations; v8.9 renders those examples bare and gives no general separator
  grammar. Raw is identity; Masked hides all seven positions. Format/alphabet
  errors precede length for non-ASCII/non-alphanumeric input; ASCII alphanumeric
  wrong width is `InvalidLength`, a disallowed branch/alphabet is `InvalidFormat`,
  and a wrong control is `InvalidChecksum`. The original input bound comes first.
- **Facets and reality evidence.** Global/Security follows the issuing service's
  global instrument-identification purpose. The same issuer's complete positive
  and negative arithmetic illustrations exercise the rejecting rules without a
  licensed security dataset. Numeric legacy specimens are independently constructed
  from the explicitly preserved branch and identical arithmetic. This is bounded
  published-specimen evidence, not exhaustive coverage of historical issued codes.
  No public existence oracle or authenticated Masterfile access was used; broader
  real-issued and legacy-population coverage remains an open risk. Only checksum
  corroboration is advertised; getters resolve no instrument, issuer or market.

**Generation**

**CONTROL_CONSTRAINED.** One draw from 21 consonants followed by five draws from
31 digits/consonants creates the modern body; the arithmetic supplies its control.
This covers `21 × 31^5` structural bodies without retries or a dataset. Numeric
legacy values remain accepted but are not generated. Six existing portable RNG
draws retain uint32 seed normalization, explicit-seed global-MT isolation and the
single omitted-seed MT draw. `now` is accepted and ignored without inspection.
Independent expectations and a separate full-value table oracle test generation;
Faker/validator agreement alone provides no acceptance evidence.

**Licensing and scope.**

LSEG's [2026 Pricing and Policy Guidelines](https://www.lseg.com/content/dam/lseg/en_us/documents/sedol/sedol-masterfile-pricing-and-policy-guidelines-2026.pdf),
pp3–4 and 12–14, describe usage and redistribution licensing for SEDOL codes/data,
including indirect access. V8.9 sections 8.1–8.3 and 10.1–10.3 distinguish licensed
SEDOL access/creation from free UK ISIN search. The index also publishes
[2027 guidelines](https://www.lseg.com/content/dam/lseg/en_us/documents/sedol/sedol-masterfile-pricing-and-policy-guidelines-2027.pdf);
these are recorded as the next year's published policy, without backdating it or
claiming a legal determination about a particular user's obligations. The 2027
document also addresses AI-system use. Policy PDF SHA256:2026
`50b8a757736211bd49d78783d2e667bea5742396941dff04fddab7ba4a53f205`;
2027 `3942159ad9826690d46c8538095a2395eaf6646432c8ba3aaa6640d1c8ee7a01`.

This package implements local structure/control only and distributes no licensed
SEDOL database, issuer/instrument mappings or complete LSEG document. Minimal
attributed public worked examples and independently constructed fixtures are
retained. Validation or generation grants no database access, assignment rights
or licence authorization. A synthetic value may coincide with an issued code;
there is no uniqueness, nonassignment, reservation, existence, listing or active
status promise. No value is submitted to an allocation or lookup service.

The pinned Python inventory's `gb.sedol` names this same global identifier;
its PARTIAL mapping denotes identity only. Its normalization and `to_isin`
surface are not copied or asserted equivalent. The pinned JavaScript inventory
has no SEDOL module.

<a id="global-bic-provenance"></a>

## International Business Identifier Code

`global.bic` · `Stdnum\Global\Bic`

ISO BIC8/BIC11: four alphanumeric party characters, two qualified country letters, two alphanumeric suffix characters and optional three-character alphanumeric branch. No FIN or connectivity inference.

**Generation.** LEXICAL_ONLY BIC8: four A-Z prefix characters, exact DE or RO (default DE), two suffix characters from 0-9A-Z. No branch or directory allocation.

- **Scheme identity, financial and non-financial organisations.** **SOURCED**: [ISO 9362:2022](https://www.iso.org/standard/84108.html), edition 5, April 2022; names the “business identifier code (BIC), for financial and non-financial institutions”. The public catalogue was read; the protected full standard was neither acquired nor bundled.

- **Eight/eleven positions and ASCII alphabet; ISO versus messaging profile.** **SOURCED**: [SWIFT BIC Policy](https://www2.swift.com/knowledgecentre/rest/v1/publications/bic_policy/_latest/bic_policy.pdf?logDownload=true&language=en), internally **31 March 2026**, §1.2; [current BIC guidance](https://www.swift.com/standards/data-standards/bic-business-identifier-code). Earlier indexed policy text dated 8 April 2025 was superseded by the actual acquisition.

- **Allocation, publication, lifecycle, non-descriptive components and country changes.** **SOURCED**: [BIC Registration Procedures](https://www2.swift.com/knowledgecentre/rest/v1/publications/s_bic_rgston_prcds/1.0/s_bic_rgston_prcds.pdf?logDownload=true&language=en), internally **31 March 2026**, §§3–6. The listing's 19 June 2026 update is not the document's publication date.

- **Current country-code identity.** **SOURCED** ISO 3166-1 domain, through the unchanged complete `Iso` enum; [ISO country-code guidance](https://www.iso.org/iso-3166-country-codes.html) allows free use of the codes. No newly invented country enum is introduced.

- **Former-code identities.** **CORROBORATED** by [DNB's ISO 3166 table](https://wiki.dnb.de/download/attachments/90411323/02-laendercodes_2020-01-28_alph.pdf?api=v2&modificationDate=1580202434000&version=1), 28 January 2020, p8: “CODES FÜR FRÜHER GEBRÄUCHLICHE LÄNDERNAMEN NACH DIN ISO 3166-3”. The ISO OBP country/history inventory was not readable through the text acquisition route; the entire protected ISO standard is not copied.

- **Kosovo `XK` exception.** **SOURCED** to SWIFT's own [published participant BICs](https://www.swift.com/products/swift-go/banks), reviewed as minimum corporate format evidence; no account information, individual or directory copy is bundled. It qualifies the component, not arbitrary BIC assignment.

- **Retaining all 25 former codes.** **UNSOURCED** deliberate broad structural policy. RA country-retention decisions are not enumerated; acceptance costs and the open risk are stated above.

- **ASCII folding, surrounding whitespace, resource bound, masks, exact BIC8/BIC11 text and DE/RO generation subset.** Library API, privacy and construction policies; not issuer allocation or service rules.

- **Banking purpose facet; no holder-as-bank inference.** **SOURCED** to the ISO catalogue and SWIFT's stated financial/non-financial scope.

`ABCDBE22` is ISO TC68's published fictional MyBank SA example in
[What is BIC?](https://committee.iso.org/sites/tc68/home/articles/content-left-area/articles/what-is-bic.html)
(31 August 2020). All other unit/seed values are independently constructed.
Independent expectations, integer-only independent seed outputs and physical
fault controls distinguish format evidence from parser closure. There is no
external real-account oracle, and no absence-of-false-negatives claim. issued-example
uses the published specimen/authority component evidence; complete issued and
historical BIC coverage remains an open reality risk.

Related identifiers are distinct: IBAN is the sibling global account-number
scheme; domestic bank/branch/account numbers, LEI, participant IDs and FIN logical
terminal/network addresses are not converted or validated by BIC. No automatic
IBAN-to-BIC lookup, account existence/ownership, payment reachability or SWIFT
connection inference is provided. Acquisitions, digests and long receipts remain
outside Git; minimum format facts do not relicense ISO/SWIFT publications.

The current **BIC Registration Procedures, 31 March 2026**, §3, distinguish
earlier special meanings from new RA allocations. Section 4.2 states that
“neither the party prefix nor the suffix carries an inherent meaning”. Actual
registration, publication, expiry and network activation are separate procedures;
none follows from lexical acceptance. Although actual registration can allocate
the corresponding `XXX` form, that does not require a parser to rewrite input.

<a id="global-iban-provenance"></a>

## International IBAN structure and local test generation

`global.iban` · `Stdnum\Global\Iban`

Use `countryCode()` for the two-letter prefix and `bban()` for the national component, including leading zeros. Use `bankIdentifier(): string` to read the bank field in any of the 89 profiles. `branchIdentifier(): ?string` reads the branch field in the 32 profiles that give a separate range. It returns `null` in the other 57, including the Falkland Islands (`FK`) where the range is marked `N/A`. A missing range tells you nothing about whether an account has a branch. Both methods preserve significant zeros and letters. Neither performs a directory lookup.

The compact value is uppercase without spaces. `IbanFormat::Raw` is the default, `Separated` prints groups of four and `Masked` obscures the middle characters.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iban;
use Stdnum\Global\IbanFormat;

// Synthetic Romanian fixture in print format.
$iban = Iban::parse('RO82 PLWR 6I9M VH8V QB7I OL0G');
var_dump($iban->countryCode() === 'RO'); // bool(true)
var_dump($iban->bban() === 'PLWR6I9MVH8VQB7IOL0G'); // bool(true)
var_dump($iban->bankIdentifier() === 'PLWR'); // bool(true)
var_dump($iban->branchIdentifier() === null); // bool(true)
var_dump($iban->compact() === 'RO82PLWR6I9MVH8VQB7IOL0G'); // bool(true)
var_dump($iban->format(IbanFormat::Separated) === 'RO82 PLWR 6I9M VH8V QB7I OL0G'); // bool(true)
```

`parse()` throws `Stdnum\Global\InvalidIbanException`. For example, `Iban::check()` returns `Stdnum\GenericInvalidReason::InvalidComponent` for an unregistered country prefix. [Shared validation methods](api.md#validation)

`Iban::fake(string $country = 'DE', ?int $seed = null, ?DateTimeImmutable $now = null)` supports the exact country codes `DE` and `RO`. The clock has no effect. Other country codes raise `InvalidArgumentException`. Validation covers 89 SWIFT country profiles. [Banking examples](banking-examples.md#international-banking-identifiers)

| Rule or facet | Citation and exact scope | Grade |
|---|---|---|
| IBAN identity, account purpose | ISO §3.4 names “international bank account number (IBAN)”; SWIFT §1.1 identifies the same scheme. | SOURCED |
| Two letters, two check digits, ASCII BBAN | ISO §§4–5; SWIFT conventions and §1.2, about the IBAN itself. | SOURCED |
| 89 registrations, fixed lengths and BBAN patterns | SWIFT Release 103, country pages 8–96; e.g. DE `8!n10!n`, RO `4!a16!c`, BR `8!c5!n10!n1!c1!c`. | SOURCED |
| Bank and branch fields | [SWIFT Release 103, §§1.1–1.2](https://www.swift.com/sites/default/files/files/iban-registry_4.pdf#page=7) states “IBAN stands for International Bank Account Number.” The country profiles specify “Bank identifier position within the BBAN” and “Branch identifier position within the BBAN”. | SOURCED for the supplied fields only |
| International MOD97 validation and check construction | ISO §§6.2–6.3; SWIFT §1.2 identifies MOD97-10. No domestic control is inferred. | SOURCED |
| DE/RO local Faker dimensions and outer controls | The same qualified format facts and ISO construction procedure; subset/distribution and default are library policy. | SOURCED |

Positions start at one within the BBAN and include both endpoints. In Italy and San Marino the bank occupies positions 2–6 and the branch 7–11. The PDF and TXT agree on all ranges and widths. The registry gives separate illustrations that can use different values. After removing display spaces, the Monaco and Russian branch examples match their BBAN slices. Sweden’s bank example differs from its BBAN slice. Poland leaves the bank example blank and shows eight digits as a branch example without defining a branch range. For Bosnia and Herzegovina the bank and branch examples agree with the standalone BBAN, while the electronic IBAN illustrates a different bank and branch. Extraction follows the named ranges.

The fixture builder verifies a format illustration for each of the 89 profiles against the original registry downloads. Public test vectors independently construct the BBAN and check digits for each profile. The 2,008 Faker seed rows use independent Python arithmetic. These controls cover format and checksum behavior. No bank or account existence service is consulted.

National BBAN checks, historical formats absent from the current registry,
assignment, ownership, current account status, bank membership, SEPA/payment
reachability and IBAN-to-BIC correspondence are outside this contract. A passing
string or generated specimen establishes none of them and may coincide with an
issued account. The parser performs no lookup and does not produce a BIC.
A BIC is a separate identifier (`global.bic`).

The IBAN parser expects a complete IBAN. It does not add a country code or
check digits to a BBAN. A BBAN can itself match another country’s IBAN format
and checksum. Use the source field to decide which identifier you have.
To [build an IBAN](#building-and-reading-an-iban), supply the country and
complete domestic field to `Iban::fromBban()`. Confirm the account and any
domestic check digits independently.

[ISO 13616-1:2020](https://www.iso.org/standard/81090.html), second edition,
2020-09, was reviewed and confirmed in 2026. The public
[publisher preview](https://cdn.standards.iteh.ai/samples/81090/ab77d634b898429f99ee4b13ab8ffe8a/ISO-13616-1-2020.pdf)
contains normative pages 1–3, including structure and check-digit procedures;
the full standard was neither acquired nor bundled.

The [SWIFT standards listing](https://www.swift.com/standards/standards-resources)
dates **Release 103 to 17 September 2026**. The actual
[PDF](https://www.swift.com/sites/default/files/files/iban-registry_4.pdf)
internally says Release 103, September 2026; its history records Brazil's update.
The co-published
[TXT](https://www.swift.com/sites/default/files/files/iban-registry_2.txt)
has no internal version header. All 89 profiles' dimensions, component positions
and specimens were compared with that PDF. The older `iban_registry.pdf` URL
still serves Release 102 and is not the source of this inventory.

The ISO 13616 Registration Procedures identify the country code, IBAN length and BBAN structure as information supplied by each national authority (§3.3). SWIFT undertakes to make the registry available for use (§3.2) and to provide its records freely online (§5.1). Each authority retains any rights it holds and licenses third parties to use its published information without royalties (§5.2). This supports distributing a validator that implements the national formats. The source fixture records BBAN notation and identifier positions with project-generated examples. The runtime uses the length, equivalent regular expression and field offsets and widths keyed by country. [Registration Procedures, §§3.2–3.3](https://www.swift.com/sites/default/files/files/swift_standards_guidelines_ibanregitrationprocedures-1.pdf#page=2) · [§§5.1–5.2](https://www.swift.com/sites/default/files/files/swift_standards_guidelines_ibanregitrationprocedures-1.pdf#page=4)

SWIFT's general website terms permit sharing unaltered site materials within the user's organisation. Release 103 reserves rights in the publication. The registrants' licence addresses their contributions. [SWIFT website terms](https://www.swift.com/about-us/legal/online-services/swift-website-terms-use) · [Release 103 legal notices, p. 97](https://www.swift.com/sites/default/files/files/iban-registry_4.pdf#page=97)

ISO §6.1 reserves generation of an account's actual IBAN to its servicing
institution: “Only the financial institution which services (maintains) the
account is allowed to generate its IBAN (including check digits).” This Faker
creates test strings, not institution-issued account identifiers, and claims no
official authorization or reserved test range. It checks no domestic bank
allocation, account formation or domestic checksum layer.

<a id="global-isin-provenance"></a>

## International Securities Identification Number

`global.isin` · `Stdnum\Global\Isin`

**Encoded fields.** `assignmentPrefix(): string` returns the two letters, including non-national namespaces such as XS. `nsin(): string` returns the nine local positions including padding. [ANNA, The structure of an ISIN](https://anna-web.org/identifiers/) specifies “The next nine characters are taken up by the local numbering code”. `checkDigit(): string` returns position 12, which ANNA calls the “final character”. These fields establish neither issuer domicile nor assignment.

Two ASCII assignment-prefix letters, nine alphanumeric NSIN characters, one decimal international control; qualified finite prefix policy.

**Generation.** DE000 + one inclusive 0..999999 draw padded to six numeric WKN-shaped characters + international MOD10 control.

- **Identifier, international security purpose.** SOURCED. ISO 2021 catalogue; ANNA identifiers names “International Securities Identification Number”; covers financial and referential instruments. Security is purpose, not an inferred instrument class.

- **Prefix 2, NSIN 9 alphanumeric, decimal control, uppercase ASCII.** SOURCED. ANNA identifiers; v26§7p23; [Deutsche Börse listing guide](https://cashmarket.deutsche-boerse.com/cash-de/Get-Listed/List-Products/Aktien/regulierter-market/prime-standard/Listingprozess-Regulierter-Markt-Prime-Standard-4345296?frag=4345154), Aufbau der ISIN: “Die ISIN ist eine internationale Wertpapier-Identifikationsnummer”.

- **A10..Z35, digit order, body doubling from right and modulo 10 complement.** SOURCED. Same Deutsche Börse guide, Berechnung der ISIN-Prüfziffer; explicitly attached to ISO6166:2021. Published DE000BAY001 has expanded sum 33/control 7; DE000ENAG99 sum 51/control 9. The algorithm name alone is not the evidence.

- **Prefix identities and special allocation contexts.** SOURCED within their periods/contexts. The prefix list below gives the sources and clauses.

- **Complete finite boundary, undated former-prefix retention.** UNSOURCED policy; open reality risk. Bounded ANNA/ISO/member search; no full historical issuance inventory or current rights enumeration acquired. Other historic codes remain unqualified.

- **DE000+WKN6 and historical numeric shape.** SOURCED constructive shape; no current allocation entitlement. WM current FAQ plus July 2012 rules; see the source and access notes below.

- **ASCII folding, outer whitespace, input bound, masking and numeric sampling.** Library policies. Local API/privacy/test-generation policies.

Published control illustrations remain separate from 42 synthetic formation
vectors. Independent Python expansion/body control and a distinct forward
full-code sum freeze all prefix pairs, all control digits and 2008 seed outputs
before native code. The parser is only an additional closure check.
No third-party implementation was copied, translated, linked or vendored.

Four minimal attributed observations retain ISIN, instrument name/type,
source URL/version and retrievalUTC only. Source publications retain copyright;
minimal factual observations do not relicense their text or databases. There is
no bulk ANNA harvest, customer/ownership data or public-person identifier corpus.

An ISIN can pass its international check digit even if the embedded national
number is invalid. The ISIN parser does not run domestic checks. For the
[supported national profiles](#national-securities-codes-and-branch-identifiers),
call `toCusip()`, `toUkSedolCandidate()` or `toWkn()` explicitly. A successful
extraction cannot confirm that the security received that number.

UPI and CFI have their own types, `global.upi` and `global.cfi`. FISN, bare
NSINs and internal XF security references fall outside the ISIN parser. [OeNB AWBET guidance](https://wiki.oenb.at/auwi/current/publication/awbet-report-cross-border-investors-and-affiliates)
distinguishes nonunique XF references from ISO6166 ISINs; they are not declared
meaningless merely because this parser refuses them. No ISIN-to-LEI/BIC/ticker
mapping, issuer identity, existence, listing/trading, active issuance, ownership,
financial eligibility, settlement/depository reachability or live checker is added.

[ISO6166:2021](https://www.iso.org/standard/78502.html), edition 8, February 2021,
remains **Published**. Its catalogue records stage 90.92, to be revised,
2026-10-15. [ISO/AWI6166 edition 9](https://www.iso.org/standard/95494.html) is an
approved project from that date, under development; it has not replaced 2021.
The protected complete ISO text was neither acquired nor copied.

ANNA's [resources page](https://anna-web.org/additional-resources/) links
[Guidelines Version 26, June 2026](https://anna-web.org/wp-content/uploads/2026/06/ISIN-Guidelines-Version-26-Jun-2026.pdf),
28 pages, implementation 1 July 2026, referring to edition 8. The actual PDF was
read through the public web reader. Direct host HTTP returned 403 HTML; those
bytes are not a successful PDF acquisition. No member credentials or access
bypass were used. The clause claims below come from the readable document.

- **National 249.** ANNA [January 2024 prefix reference](https://anna-web.org/wp-content/uploads/2024/01/ISIN-prefixes_0124.pdf); current [member table](https://anna-web.org/anna-members/), headed 12 June 2026. National identity does not establish domestic NSIN formation or country of every issuer.

- **AN, CS, NQ, YU, ZR.** The dated 2024 table retains transitional/former codes. Undated parsing retains all five; no present assignment rights or complete issued coverage is inferred.

- **EU.** v26§2.2.9pp8–9: specified European financial/referential and ESM/EIB contexts; exceptionally reserved prefix, independent of `Iso::EU`.

- **XS.** v26§§2.2.9,2.2.11,2.2.14,2.2.17: specified ICSD/debt and other allocation contexts. It establishes no actual settlement reachability.

- **XA, XB, XC, XD.** v26§5p23: substitute-agency contexts. The original 2024 PDF lists them; the currently linked `ISIN-prefixes_0124-1.pdf` omits them. Current§5 resolves this discrepancy.

- **EZ.** ANNA [identifiers](https://anna-web.org/identifiers/) and member DSB row: OTC derivatives.

- **XT.** v26§3.10p17 and§2.2.21p12: referential cryptoassets and synthetic tokenized equity. It is not a prefix for every tokenized instrument; fungible digital twins may retain an existing ISIN.

- **XK.** Current ANNA member table's explicit ISIN Prefix field for Kosovo; not added to the `Iso` enum.

- **Other letter pairs.** Unqualified by this bounded policy. No arbitrary X-prefix wildcard. The table's QZ names UPI under ISO4914, a different identifier; it supplies no ISIN authorization.

`fake(country: 'DE', seed: null, now: null)` supports only the exact country code `DE`, its
default. WM's current [NNA WKN/ISIN FAQ](https://www.wmdatenservice.com/de/wkn-isin/)
names the DE-ISIN: “Die deutsche ISIN (DE-ISIN) enthält die Wertpapierkennnummer
(WKN)”; it specifies DE+000+WKN6+control. Its historical
[WKN rules, July 2012](https://www.wmdatenservice.com/wp-content/uploads/2022/10/Vergaberegeln_WKN.pdf)
retain numeric six-character WKN: “die ausschließlich numerischen WKN sind
weiterhin gültig”. The source supports the attested shape, not arbitrary 2026
numeric allocation rights. The current FAQ was read through source-domain
search rendering; direct page rendering exposed navigation only.

<a id="global-rf-creditor-reference-provenance"></a>

## ISO 11649 RF Creditor Reference

`global.rf_creditor_reference` · `Stdnum\Global\RfCreditorReference`

| Rule or facet | Source and scope | Grade |
|---|---|---|
| Global RF identity; Bank payment-reference purpose | ISO title, clauses 1, 3–5; EPC structured remittance field | SOURCED |
| Literal RF, two decimal controls, at most 21 reference characters; ASCII digits and both letter cases | ISO clause 5, specifically the RF Creditor Reference | SOURCED |
| Nonempty reference; total length 5–25 | Dutch Payments Association's RF formation description; ISO's nonempty worked references corroborate | SOURCED |
| Electronic compact text and printed groups of four from the left | ISO clauses 5–6 and normative Annex A.2–A.3; final group may be shorter | SOURCED |
| MOD 97-10, first-four rotation, decimal letter expansion, case-neutral arithmetic and remainder-one verification | ISO 6.2.1–6.2.5; Annex B.2 preview only through B.2.2 | SOURCED |
| Canonical generated controls 02–98, calculated as 98 minus reference+RF00 remainder | ISO 6.3 and worked Annex B.1.1–B.1.7 | SOURCED |
| Synthetic Faker characters, widths and control | Same qualified syntax/calculation; sampling distribution is library policy | SOURCED |

Body case and all zeros are retained; checksum case equivalence does not authorize
rewriting creditor-supplied reference text. Six outer ASCII whitespace characters
are trimmed as a library input convention. The literal prefix and exact grouping
are enforced. The verification algorithm has no separate 02–98 rejection rule:
congruent 00/01/99 seams pass when the complete remainder is one. Faker construction
always uses 02–98. No domestic numeric-only, national checksum, zero stripping,
assignment or uniqueness restriction is imported.

The public facsimile's Annex A displays `RF68539007547034`. Its expanded integer
has remainder **51**, whereas the independently calculated `RF18539007547034`
has remainder **1** and appears in the EPC guidelines. The literal retrieved
illustration is therefore a negative regression, not a special-case acceptance.
This observation is limited to the retrieved facsimile; no claim is made about
uninspected publisher copies. Annex B's worked `RF712348231` agrees with the
calculation and forms another positive specimen.

Independent numeric and seed fixtures supply the comparison corpus.
A reproducible Python arbitrary-integer oracle covers all 97 generated
controls, all 100 verifying control pairs, 21 widths, all 62 characters at all 21
body positions and 2,008 mulberry32 seed expectations. Published values are
illustrations, not real invoice or payment records. Same-class mutations are
checked; mixed-class collisions in the decimal expansion are explicitly retained.

issued-example uses the published-specimen route. There is no public RF assignment register
or invoice/payment existence oracle in this qualification; real issued-population
coverage remains an **open risk**, and no absence-of-false-negatives claim follows.
Syntax/control acceptance proves no bank account, invoice existence, payment status,
creditor association, allocation or uniqueness. Synthetic references may coincide
with issued ones and have no nonassignment or reserved-test guarantee.

Bare Finnish references, Belgian structured communications, Swiss QR references,
IBAN and SEPA creditor identifiers remain different identifiers. This type neither
implements nor converts them. Full ISO/EPC/banking publications are not bundled;
MIT covers the independent implementation and fixture construction, not those texts.

The [ISO catalogue](https://www.iso.org/standard/50649.html)
identifies **ISO 11649:2009**, edition 1, published 2009-03 and confirmed in 2025.
Its title names the subject. Clause 1 states: “This International Standard specifies
the elements of a structured creditor reference (RF Creditor Reference)”.
The retrieved [public facsimile preview](https://cdn.standards.iteh.ai/samples/50649/a769e57fc5a34724bac3a5d18a2b8407/ISO-11649-2009.pdf)
has cover date 2009-03-15 and contains clauses 4–6, complete normative Annex A
and informative Annex B through B.2.2. Later Annex B material and the complete
protected publication were not accessed. ISO's own online browsing endpoint
returned a JavaScript shell; the facsimile is hosted by a standards distributor,
not ISO. The official catalogue independently establishes its edition and identity.

The [current EPC SCT implementation-guidelines page](https://www.europeanpaymentscouncil.eu/document-library/implementation-guidelines/sepa-credit-transfer-customer-psp-implementation-1)
identifies the 2025 guidelines version 1.0, aligned with the rulebook version 1.2
effective 2026-09-30. The [downloaded EPC132-08 guidelines](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2025-10/EPC132-08%20SCT%20C2PSP%20IG%202025%20V1.0.pdf)
themselves are issued 2024-11-28, effective 2025-10-05, page 39, items 2.174–2.175.
They identify RF under ISO 11649 in the structured creditor-reference field;
the EPC's current rulebook alignment does not rewrite the ISO checksum. A PSP's
processing or lack of rejection is not evidence of invoice existence or validity.

[EPC069-12, QR guidelines version 3.1](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2024-03/EPC069-12%20v3.1%20Quick%20Response%20Code%20-%20Guidelines%20to%20Enable%20the%20Data%20Capture%20for%20the%20Initiation%20of%20an%20SCT.pdf),
issued/effective 2024-03-19, sections 2.2–2.3, pages 3–4, illustrates
`RF18539007547034`. [Finance Finland's RF structure guide](https://www.finanssiala.fi/wp-content/uploads/2024/04/structure-of-the-rf-creditor-reference-iso-11649.pdf),
October 2023, valid from 2024-11-18, illustrates `RF541234` and `RF98REF1234`.
It removes the requirement to build an RF from a Finnish domestic reference.
[Nordea's current support publication](https://support.nordeaopenbanking.com/hc/en-us/articles/360007574079-How-is-the-Creditor-Reference-formed-for-SEPA-payments-in-Finland)
corroborates this date and illustrates `RF81123453`. The
[Dutch Payments Association](https://www.betaalvereniging.nl/en/knowledge-base/special-accounts-and-services/payment-reference/)
expressly supplies the minimum of five and maximum of 25 total characters.
Its visual spacing is not used as the normative print layout.

<a id="global-upi-provenance"></a>

## ISO 4914:2021 Unique Product Identifier

`global.upi` · `Stdnum\Global\Upi`

`global.upi` qualifies the production **code structure** for an over-the-counter derivative product. ISO names this field “Financial services — Unique product identifier (UPI)”. A product groups instruments sharing designated reference attributes. The ANNA Derivatives Service Bureau (DSB) assigns the code and operates its reference library. In the DSB product schema the field is `Identifier.UPI`. An ISIN identifies an instrument, CFI classifies it, an LEI identifies an entity and a UTI identifies a transaction. A product can be the parent of multiple instruments. The existing Security facet places UPI alongside CFI and ISIN. No identifier conversion follows from these relationships. [ISO 4914:2021, §§1–5](https://cdn.standards.iteh.ai/samples/80506/53a253b0a71a4f118f2fff353b97916e/ISO-4914-2021.pdf) · [DSB, populating the UPI universe](https://www.anna-dsb.com/wp-content/uploads/2023/10/The-UPI_Populating-the-UPI-Universe-FINAL.pdf)

- **Edition, syntax, presentation.** **SOURCED.** ISO 4914, first edition, November 2021, §4 specifies “the two-character prefix ‘QZ’”, nine unseparated body symbols and one check character. The last ten positions use ASCII digits and uppercase consonants, excluding Y. L is permitted. All zeros are significant. Standalone compact uppercase is the sole wire presentation. Case folding, separator removal and field-label stripping lack support in this edition. No older production profile was found in the cited ISO or DSB material. [ISO §4](https://cdn.standards.iteh.ai/samples/80506/53a253b0a71a4f118f2fff353b97916e/ISO-4914-2021.pdf).

- **Check character.** **SOURCED.** ISO §4 refers to normative Annex C. The public ISO preview ends before the Annex C calculation. The People's Bank of China and China Securities Regulatory Commission publish the complete procedure for this same global identifier in JR/T 0294.1—2024, normative Appendix E. Interpret the 30 allowed characters in order, digits first and letters alphabetical. Begin at 30. For each of the eleven prefix and body characters, add its numeric value, take the remainder modulo 30 (zero denotes 30), double and take the remainder modulo 31. The final character complements this state to 1 modulo 30. Appendix E's example gives state 17, hence value 14 (G) for `QZNX2JD91QCG`. CME separately illustrates its UPI warehouse field with `QZK12RNSP6P6`. Both independently reproduce the control. [PBOC and CSRC publication, attachment 1, Appendix E](https://www.csrc.gov.cn/csrc/c106431/c7513047/content.shtml) · [CME field notice, 22 February 2024](https://www.cmegroup.com/notices/reference-data-api/2024/02/20240222.html).

- **Production and test.** **SOURCED.** The DSB opened UAT on 17 April 2023 and production on 16 October 2023. Its FAQ §3.5.18 distinguishes the codes generated in each. Its public search guide labels its worked examples as standalone UAT. The published production and UAT swaption schemas both identify `Identifier.UPI` as the ISO 4914 code and both specify the QZ alphabet on `UnderlyingInstrumentUPI`. Syntax cannot identify the environment that assigned a particular value. The contract checks the ISO production spelling and arithmetic. It neither certifies a UAT specimen as production nor recognizes an additional test prefix. The catalog and record status fields remain outside the contract. [DSB FAQ](https://www.anna-dsb.com/wp-content/uploads/2023/08/UPI-Service-and-UPI-COSP-FAQ-v10-August-2023.pdf) · [DSB illustrated guide, footnote 1](https://www.anna-dsb.com/wp-content/uploads/2023/10/The-UPI-How-to-search-for-and-create-a-UPI.pdf) · [Production schema](https://github.com/ANNA-DSB/Product-Definitions/blob/70fac9eb5665e030d77daea52cbaad9625f17c0f/PROD/OTC-Products/UPI/Rates/Rates.Option.Swaption.UPI.V1.json) · [UAT schema](https://github.com/ANNA-DSB/Product-Definitions/blob/70fac9eb5665e030d77daea52cbaad9625f17c0f/UAT/OTC-Products/UPI/Rates/Rates.Option.Swaption.UPI.V1.json).

**Disclosure and rights.** A public product code has ordinary raw formatting, string/JSON and integration persistence. Explicit Masked covers all twelve characters. The package contains independently written arithmetic, factual code literals and synthetic test vectors. ISO reserves rights in the standard. Neither its text or tables nor the regulator's publication is redistributed. The DSB distinguishes use of identifiers from entitlements to access and distribute service data. The project copies no product schema, third-party underlier data, product dataset, logos or diagrams into the package. [DSB response to US regulators, October 2024](https://www.anna-dsb.com/wp-content/uploads/2024/10/DSB-Response-to-FDTA_FINAL.pdf) · [DSB service terms by user type](https://www.anna-dsb.com/upi-/) · [DSB third-party data](https://www.anna-dsb.com/dsb-third-party-data/)

**Generation and allocation.** CONTROL_CONSTRAINED native fixtures draw nine symbols from the 30 allowed values, retain the QZ prefix and append its check character. The signed or unsigned seed follows the standard 32-bit wrap. Seed 42 produces `QZLFTN5H8LTD`. Explicit seeds preserve global MT state and omitted or null seeds consume one global seed draw. The clock plays no role. `global-upi-allocation-unchecked` is an **UNSOURCED** acceptance residual. Any body can pass with its correct check character. Generated words may coincide with issued codes. No assignment, nonassignment, uniqueness, product attributes, live status, associated transaction or production membership follows.

**Comparative oracle.** The newer LGPL python-stdnum development implementation at `2413a52f2f62d38be6ae57871d2e370015b085c7` matched 1,024 constructed words and all 29 alternative check characters per word. It additionally accepts lower case, outer whitespace and internal spaces. The PHP contract uses ISO §4's wire form. The Python comparison ran only in development and does not change the pinned release inventory. [Upstream development change](https://lists.arthurdejong.org/python-stdnum-commits/2026/msg00011.html)

<a id="global-mic-provenance"></a>

## Market Identifier Code

`global.mic` · `Stdnum\Global\Mic`

Primary sources reviewed on 12 November 2026:

- **SOURCED — identity and current edition.** The [ISO catalogue](https://www.iso.org/standard/61067.html)
  identifies ISO 10383:2012, Edition 3, October 2012, confirmed in 2023 and still
  current. Its subject is exchanges and market identification. The paid standard
  body was not acquired or read; inaccessible clauses are not represented as
  verified. The public Registration Authority documents below independently
  supply the implemented grammar.
- **SOURCED — exact subject and grammar.** The [SWIFT RA FAQ currently labelled January 2023](https://www.iso20022.org/sites/default/files/2023-01/FAQ_ISO_10383_January2023.pdf),
  p3, states: “MIC is the acronym for Market Identifier Code.” Pages 4–5 describe
  four alphanumeric characters, with the MIC and Operating MIC fields both
  expressed as `[A-Z0-9]{4,4}`. The [separately published official XSD](https://www.iso20022.org/sites/default/files/ISO10383_MIC/ISO10383_MIC.xsd)
  restricts both corresponding fields to that same uppercase ASCII grammar.
  No letter-only prefix, country encoding or check character follows from it.
- **SOURCED — Operating versus Segment MIC.** FAQ pp3/5 distinguishes the entity
  operating an exchange/market/trade-reporting facility from a particular segment.
  Both use the same four-character format. A separate OPRT/SGMT registry field
  distinguishes them; the operating relationship is separate metadata. The
  fictional `ABCD` operating MIC and `ABCO` segment MIC illustrate the relationship.
  The local type accepts both without assigning either role or deriving a parent.
- **SOURCED — maintenance and dates.** The [official MIC page](https://www.iso20022.org/market-identifier-codes)
  names SWIFT as ISO 10383 Registration Authority. The observed list was published
  **9 November 2026**, with modifications effective **23 November 2026**; the next
  scheduled publication was 14 December 2026. Publication normally occurs on the
  second Monday, or the following Belgian business day after a holiday;
  modifications become effective on the fourth Monday. Those dates serve
  different purposes. The currently linked [Registration Procedures, January 2015](https://www.iso20022.org/sites/default/files/documents/D7/MIC_Registration_Procedures.pdf)
  describe allocation, maintenance, transfer and expiry. Applicants may propose
  characters, but allocation remains the RA's decision. No application or
  maintenance operation is performed by this library.
- **SOURCED — bounded reality specimens.** The [official CSV](https://www.iso20022.org/sites/default/files/ISO10383_MIC/ISO10383_MIC.csv)
  was inspected in memory; no complete registry is retained. Eight small test
  specimens cover operating `XNAS`, its segments `XNGS`/`XNCM`, segment `XTK1`,
  digit-bearing `360T`/`24EX`/`4AXE`, and expired `PJCX`. Their acceptance supplies
  bounded issued-example evidence. Accepting `PJCX` is intentional: expiry is metadata,
  not a lexical defect. These examples do not prove every issued or historical
  MIC was tested; that coverage limit remains an open risk.

**Representation and synthetic generation policy.**

Uppercase is the authority's canonical syntax. ASCII lowercase folding and
trimming only surrounding space, tab, CR, LF, vertical tab and form feed are
explicit library conveniences, not claims that the RA assigns lowercase codes.
Internal whitespace, punctuation, Unicode letters/digits/whitespace and NUL are
rejected. The original 128-byte resource bound precedes trimming. Malformed text
returns `InvalidFormat`; a nonempty ASCII alphanumeric string of the wrong
trimmed width returns `InvalidLength`. `check()` and `tryParse()` remain
nonthrowing for invalid strings; constructors and `parse()` throw
`InvalidMicException` with safe messages and the bounded original input.

The **LEXICAL_ONLY** Faker makes four draws over
`0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ` using the unchanged portable RNG. Its
local domain has `36^4` possible strings; it does not sample an allocation list.
Explicit seeds do not consume global MT state, a null seed consumes the existing
one seed draw, uint32 normalization is unchanged and `now` is accepted and ignored
without inspection. Independent seed 42 and 123 expectations use pinned
mulberry32 PRNG vectors. Lexical validation follows the published field rules.

Four-character strings collide readily with other identifiers. Detection
requires an explicit scope, reports no checksum/registration corroboration and
retains existing ranking rules. Choosing a detected MIC does not resolve its
registration or meaning.

**Rights and exclusions.**

Registration Procedures §5 describes public, free online access to MIC records.
The [website terms](https://www.iso20022.org/terms-use) describe use/reproduction
under the ISO20022 IPR policy and warn that replicas can become stale. This is
not treated as a blanket MIT licence for every standard document or dataset.
ISO's publication copyright remains separate. The package redistributes neither
the paid standard nor a complete registry, only independently implemented
grammar, source links and minimal public test specimens.

Local acceptance establishes no allocation, registration, active/trading status,
market identity/type, Operating/Segment relationship, uniqueness, nonassignment,
existence, ownership or rights. Synthetic strings may coincide with issued MICs.
CFI, ISIN, LEI and other financial identifiers remain separate identities with no
conversion or equivalence inferred.

<a id="global-sepa-creditor-identifier-provenance"></a>

## SEPA Direct Debit Creditor Identifier

`global.sepa_creditor_identifier` · `Stdnum\Global\SepaCreditorIdentifier`

**Encoded fields.** `countryCode(): string` returns the issuing-country letters.
`checkDigits(): string` reads positions 3–4. `nationalIdentifier(): string`
returns the entire national component, including punctuation excluded from
the control calculation.

[EPC262-08 v12.0 §§3–4][source-1] specifies “Position 5-7 filled with the
Creditor Business Code, if not used then filled with ZZZ”.
`businessCode(): ?string` returns `null` for `ZZZ` and the three characters
otherwise. The code can change without changing the creditor identity.
Use `sameCreditorIdentifier($other)` to compare the country and exact national
field, which determine the check digits. The [SEPA conversion guide](../guide/sepa.md)
lists typed national extractions and the fields required for construction.
`value()` and `compact()` preserve all three business
positions, including `ZZZ`. No mandate or creditor is verified.

**PARTIAL.** The European Payments Council (EPC) names the scheme attribute “The Identifier of the Creditor” (AT-E005). It identifies a creditor independently of its PSP account. The unique mandate reference is a different field. The combination identifies a mandate. A single CI can cover multiple business units. The German issuer accepts natural persons as well as legal entities. The international scheme includes Switzerland and other countries outside the EU, so the registry uses the existing global scheme and banking purpose. [EPC262-08 v12.0 §§2–4, 8][source-1], [Bundesbank][source-2]

- **Interchange representation.** **SOURCED.** AT-E005 says “The data element is case and space insensitive.” Uppercase compact text preserves significant zeros, the three business-code characters and national punctuation. The field has two ISO country letters, two decimal check digits, three business-code positions and 1–28 national characters. Spaces in a displayed value are removed. A space never supplies a missing code position. The ordinary Latin interchange repertoire includes digits, letters and the punctuation listed in §1.4. An identifier cannot end with a slash or contain a double slash. Bilaterally extended repertoires can fall outside this contract. [Current EPC114-06 §§1.4, 1.5.2](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2026-09/EPC114-06%20SDD%20Core%20Inter-PSP%20IG%202025%20V1.0.pdf), [2021 guidelines](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2020-11/EPC114-06%20SDD%20Core%20Inter-PSP%20IG%202021%20V1.0.pdf).

- **Issuing country.** **SOURCED** for the ISO country field. **CORROBORATED** for the geographical filter. EPC409-09 v8.0 §§2–5 describes countries and dependent territories within the schemes. Its BIC and IBAN columns describe different identifiers. The validator admits the ISO codes of the listed territories, including AX for Åland. It cannot establish which participants issue CIs in those territories. Changes to geographical scope require review. [EPC geographical scope](https://www.europeanpaymentscouncil.eu/document-library/other/epc-list-sepa-scheme-countries).

- **Check digits.** **SOURCED.** Remove the business code. Remove non-alphanumerics from the national component for arithmetic only. Append the country and 00, expand letters to 10–35, and subtract the remainder modulo 97 from 98. Compare the zero-padded pair. The Maltese worked example and the Bundesbank test CI independently discriminate the calculation. The control survives a business-code change, including replacement of the default ZZZ. [EPC114-06 §1.5.2](https://www.europeanpaymentscouncil.eu/document-library/implementation-guidelines/sepa-direct-debit-core-inter-psp-implementation-1), [EPC262-08 §§4, 8.1.15][source-1].

- **National components.** **SOURCED** for the specific widths and field layouts implemented from EPC262-08 §8. AT, CH, DE, HR and LI use eleven decimal positions. AT has a fixed initial zero. The Bundesbank describes Germany's initial zero as provisional, so it is not a historical rejection rule. Other fixed decimal widths include CZ and GR (five), IE and PT (six), SI (eight), NO (nine), SE (ten), NL (twelve) and SK (eleven beginning with 7). The parser retains both Belgian and Lithuanian branches, Hungarian A/E, Luxembourg's leading zero, Estonian issuer letters, the Maltese trailing letter, British SDD and participant/SUN fields, and country-specific lengths for CY, DK, ES, FR, IT, LV, MC and SM. Germany requires an alphanumeric business code. The general scheme's variable business code remains part of the complete stored spelling. [EPC country overview §8][source-1], [Bundesbank structure and issuance][source-2].

- **National exceptions and history.** **UNSOURCED** for exhaustive historical issuance, missing communities, bilateral variants, embedded tax checks and national allocation. The EPC expressly describes its overview as available data. Finland mainly uses a business ID, Poland distinguishes NIP and NIW, Romania distinguishes personal and corporate numbers, and Bulgaria has multiple classes. The scheme envelope remains available where national restrictions were not independently qualified. Several EPC illustrations use placeholder check digits. They support the field layout only. Unissued or wrong domestic fields can pass. An old domestic-only reference falls outside the contract. [EPC overview, scope and version history][source-1].

**SOURCED Faker domain.** The Bundesbank designates DE98ZZZ09999999999 for testing and lets the creditor choose its business code. The Faker keeps that one test creditor and uses one portable 0–999 draw for a three-decimal business code. Seed 42 gives DE9860109999999999. It does not allocate creditor identities. String conversion and JSON return canonical text. Select the masked format for display. No register, mandate, collection rights, creditor authenticity or bank authorisation check is performed. Independently written numeric fixtures enter the package. The publications retain their original rights. [Bundesbank test CI][source-2]

The 2021 inter-PSP guidelines label the creditor field “AT-02 The identifier of the Creditor.” The current guidelines use AT-E005 for that same field. Python 2.2 exposes it under `eu.at_02`. On the 221 independently established PHP cases, the pinned module accepted 42 PHP negatives and rejected one PHP positive. JavaScript 1.16.0 has no creditor-identifier module. [2021 guidelines, §2.56](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2020-11/EPC114-06%20SDD%20Core%20Inter-PSP%20IG%202021%20V1.0.pdf), [current guidelines, §2.65](https://www.europeanpaymentscouncil.eu/sites/default/files/kb/file/2026-09/EPC114-06%20SDD%20Core%20Inter-PSP%20IG%202025%20V1.0.pdf).

<a id="global-uetr-provenance"></a>

## Swift Unique End-to-end Transaction Reference

`global.uetr` · `Stdnum\Global\Uetr`

`global.uetr` identifies the payment transaction referenced in Swift’s UETR field. The payment pre-validation specification defines `uetr` as a “Universally unique identifier to provide an end-to-end reference of a payment transaction.” The originating party creates the reference and intermediaries pass it unchanged. BIC identifies an institution, IBAN an account, and an RF creditor reference relates a remittance to a creditor’s records. They have distinct selectors. [Swift field definition and pattern](https://docs.developer.swift.com/apis/payments-scheme/api-references/payment-prevalidation/references/v3.1.3/verifyBeneficiaryAccount) · [Swift UETR overview](https://www.swift.com/payments/what-unique-end-end-transaction-reference-uetr)

- **Wire grammar.** **SOURCED.** Swift’s GPI guide C.2 identifies the “Unique End-to-End Transaction Reference (UETR)” and states “x = any hexadecimal character (lower case only)” and “y is one of 8, 9, a or b”. Its 36 ASCII characters consist of five lowercase hexadecimal groups of lengths 8–4–4–4–12 with literal hyphens. The third group starts with 4, the fourth with 8, 9, a or b. Leading zeros survive. The same wire spelling is canonical. Uppercase, generic UUID URNs, braces, surrounding whitespace and compact hex would admit spellings outside Swift’s field. The Swift Universal Confirmations API gives a matching example. [GPI guide, p. 9](https://www.swift.com/sites/default/files/documents/swift_brochure_gpi_mis_guide_2018.pdf) · [Swift confirmations API](https://docs.developer.swift.com/docs/api-guides/gpi-apis/gpi-universal-confirmations-api-reference).

- **Version and variant.** **SOURCED.** The profile fixes six bits. Nil and Max and other versions or variants fail these controls. A correctly marked v4 value with zero in all its random positions still has the required shape. No digit checks the remaining bits, so mutations within their alphabet can pass. [RFC 4122 §4.4](https://www.rfc-editor.org/rfc/rfc4122.html#section-4.4) · [RFC 9562 §§5.4, 5.9–10](https://www.rfc-editor.org/rfc/rfc9562.html#section-5.4).

- **Message scope.** **SOURCED.** Standards Release 2018 made FIN user-header field 121 mandatory for MT 103, 103 STP, 103 REMIT, 202, 205, 202 COV and 205 COV for gpi and other users. Cross-border FI-to-FI payment instructions completed their ISO 20022 coexistence period in November 2025. Fedwire’s ISO 20022 profile independently requires UETR on pacs.008, pacs.009 and pacs.004 and checks its format. The scalar contract checks only the field presented by the caller. [Swift SR 2018](https://www.swift.com/standard-mt-release-2018-mandatory-changes-category-1-and-category-2) · [Swift migration](https://www.swift.com/iso-20022-standards) · [Fedwire format FAQ, item 11](https://www.frbservices.org/resources/financial-services/wires/fedwire-services-frequently-asked-questions/fedwire-service-iso-20022-faq/format-faq/).

**Disclosure and generation.** The Bank facet covers the payment purpose. The reference links payment status across participants. Applications control access and can select a full mask. Explicit raw output preserves the wire spelling. The `LEXICAL_ONLY` Faker takes sixteen ordered local byte draws, sets octet 6’s high nibble to 4 and octet 8’s high two bits to binary 10, then emits lowercase hex. Explicit seeds preserve global MT, a null seed consumes the standard single seed draw and the clock is ignored. The deterministic 32-bit seed limits the reachable population. These offline fixtures give no assurance of global uniqueness, transaction existence, payment processing, ownership or tracking access. [RFC 9562 §5.4 and Appendix A.3](https://www.rfc-editor.org/rfc/rfc9562.html#section-a.3)

**Rights.** Swift reserves rights in its publications and marks. Only independently implemented field rules and an attributed API example appear in the package. The underlying publications retain their own rights. [Swift terms](https://www.swift.com/about-us/legal/online-services/swift-website-terms-use)

[source-1]: https://www.europeanpaymentscouncil.eu/document-library/guidance-documents/creditor-identifier-overview
[source-2]: https://www.bundesbank.de/en/tasks/payment-systems/services/sepa/creditor-identifier

## Building and reading an IBAN

`Iban::fromBban(string $country, string $bban): Iban` takes the exact uppercase
country and compact BBAN, including domestic controls and leading zeros.
It carries domestic controls without verifying them. Parse a supported
domestic account first if you need that check.
It throws `InvalidArgumentException` for unknown profiles, wrong widths or
wrong character classes. It generates international controls in 02–98.
Rebuilding a parsed IBAN with a congruent 00, 01 or 99 pair normalizes that
pair. Keep the original text if that distinction matters.

| Domestic source | To IBAN | From IBAN | Retained fields |
| --- | --- | --- | --- |
| [CZ BankAccount](cz.md#cz-bank-account-provenance) | `toIban()` | `toCzechBankAccount(): ?BankAccount` | Bank code first, then six prefix and ten account digits |
| [ES Ccc](es.md#es-ccc-provenance) | `toIban()` | `toCcc(): ?Ccc` | Complete 20-digit CCC |
| [NO Kontonummer](no.md#no-kontonummer-provenance) | `toIban()` | `toKontonummer(): ?Kontonummer` | Complete eleven-digit account |
| [GB SortCode](gb.md#gb-sort-code-provenance) | `toIban(string $bankCode, string $accountNumber)` | `toUkSortCode(): ?SortCode` | Only the middle six digits survive extraction |

All four constructions return `Iban`. The UK builder requires four uppercase
bank letters and eight account digits. Invalid components raise
`InvalidArgumentException`. Each reverse method returns null for another
country or an invalid domestic target. Neither a valid BBAN structure nor
a domestic control confirms account existence or routing.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CZ\BankAccount;
use Stdnum\Global\Iban;

$account = BankAccount::parse('19-123457/0710');
echo $account->toIban()->value(), PHP_EOL; // CZ3507100000190000123457
$import = Iban::parse('CZ3507100000190000123457');
$domestic = $import->toCzechBankAccount();
$consistent = $domestic === null ? null : $domestic->value() === $account->value();
var_dump($consistent); // bool(true)
```

The [SWIFT 103 profiles](#global-iban-provenance) supply the country-specific
“BBAN structure” and field positions. See also the [Czech National Bank's
IBAN description](https://www.cnb.cz/en/payments/iban/iban-international-bank-account-number-basic-information/)
and [Pay.UK §3, October 2018](https://www.wearepay.uk/wp-content/uploads/2018/10/Pay.UK-Standard-Format-of-the-IBAN-issued-in-the-UK-October18.pdf#page=9)
for the UK BBAN sequence, “A represents the bank code, X the sort code, and Y the account number”.

## National securities codes and branch identifiers

Each ISIN factory computes the international control from the complete eleven-character body. Extraction validates the national identifier independently and returns `null` outside the listed profile. For qualifying pairs, reassembly with the original prefix preserves every character. The operations produce structural candidates. Only the numbering agency can confirm the assignment.

| Profile | Construct an ISIN | Extract from an ISIN | Evidence and limits |
| --- | --- | --- | --- |
| Germany | `Isin::fromWkn(Wkn $wkn): Isin` | `toWkn(): ?Wkn` | [WM, WKN and ISIN](https://www.wmdatenservice.com/de/wkn-isin/) specifies “drei Nullen” between DE and the six-character WKN. Use only for a known DE000 assignment. WM also issues WKNs for securities with foreign ISINs. In those cases the calculation produces a different, structurally valid German number. |
| US and Canada | `Isin::fromCusip(Cusip $cusip, Iso $country): ?Isin` | `toCusip(): ?Cusip` | [CGS, ISIN structure](https://www.cusip.com/identifiers.html?section=CUSIP) places the “CUSIP or CINS identifier” in “positions 3-11 of a CGS ISIN.” Supply a known standard CUSIP and its US or CA assignment context. Other countries and private-use punctuation return `null`. The national validator alone cannot distinguish CINS-shaped input. |
| UK underlying code | `Isin::fromUkSedol(Sedol $sedol): Isin` | `toUkSedolCandidate(): ?Sedol` | **CORROBORATED** GB00 profile. The worked example supports this structure without establishing a universal assignment rule. [SEDOL construction](https://moneyterms.co.uk/sedol-code/) and [LSEG worked example, slide 24](https://www.lseg.com/content/dam/lseg/learning-centre/documents/how-to-optimise-financial-data-for-ai-presentation-slides.pdf#page=24). Use only a known underlying UK code. [LSEG's market linkage diagram](https://www.lseg.com/content/dam/lseg/en_us/documents/sedol/isin-sedol-mic-country-of-register-linkages-hsbc.pdf#page=1) illustrates why the result cannot identify a specific listing. |

For a [BIC](#global-bic-provenance), `toBic8(): Bic` discards the branch. `withBranch(string $branch): Bic` adds or replaces it and requires three uppercase ASCII letters or digits. Malformed input raises `InvalidArgumentException`. Supply even XXX explicitly. [SWIFT SEPA Plus FAQ, p. 8](https://www.swift.com/sites/default/files/documents/swift_solutions_faq_sepaplus.pdf#page=8) describes a use of XXX with BIC8. Canonical strings remain distinct.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\DE\Wkn;
use Stdnum\Global\Bic;
use Stdnum\Global\Isin;

$security = Isin::fromWkn(new Wkn('PAG911'));
echo $security->toWkn()?->value(), PHP_EOL; // PAG911
$office = (new Bic('ABCDBE22'))->withBranch('001');
echo $office->toBic8()->value(), PHP_EOL; // ABCDBE22
```
