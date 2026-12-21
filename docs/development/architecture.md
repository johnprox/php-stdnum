# Architecture

The core has three layers. Value objects implement a scheme's rules. Shared primitives supply arithmetic, dates and input handling. The registry describes those types for detection, generation discovery and optional integrations. [Public API](../reference/api.md)

[Validation](#validation-and-typed-failures) · [Primitives](#portability-and-shared-primitives) · [Generation](#deterministic-generation-and-time) · [Detection](#registry-and-detection) · [Privacy](#privacy-and-disclosure) · [Adapters](#framework-adapters) · [Online verification](#vat-and-online-verification) · [Authority](#authority-and-scope) · [Jurisdictions](#jurisdictions-and-catalogues) · [Relationships](#explicit-relationships)

## Validation and typed failures

Registered scalar identifiers are immutable value objects. Construction validates end to end. Preserve each type's named arguments and the first reason returned by `check()`. Reasons implement a flat `InvalidReason` interface, using a shared enum or a domain-specific enum. Romanian CNP uses one format reason for malformed width and alphabet. EU VAT propagates the routed national reason. The named factories on `InvalidCnpException` use late static binding so subclasses receive their own exception type.

The shared scalar guard checks 128 bytes before normalization. Exceeding it returns `InputRejection::TooLarge`. Structured interfaces define their own bounds. For ordinary scalar types, the character and empty-input checks generally precede length, component, date and checksum checks. Check each identifier's exact order when editing it. [Contract tests](../../tests/Contract)

A validator can report `UnsupportedIdentifierClass` when it recognises a different identifier. A declared gap without a reliable matcher still goes through ordinary validation. For example, the [Swedish personnummer validator](../reference/se.md#se-personnummer-provenance) cannot reliably distinguish a GD-nummer from other registrations.

Use `SemanticExtractor` for explicitly requested, type-specific fields. Prefer a method such as `serialNumber()` to a new getter that an object normalizer could discover automatically. Implement [shared personal capabilities](../reference/api.md#comparing-personal-fields) only for supported interpretations. Missing information must remain distinguishable from a failed comparison. Keep native validation and the civil age reference independent.

## Portability and shared primitives

The core uses 64-bit PHP, ctype and JSON. Composer autoloads the public functions with repeat-inclusion guards. Required tables live in the installed package. A missing, unreadable or malformed required resource raises `MissingResourceException`, including through a nullable parser.

Share checksum and calendar mechanisms while specifying positions, parameters, historical periods and exceptions on the individual type. For example, two authorities using Luhn may define different participating digits. Tie edition-qualified catalogues to the published edition. [Algorithm implementations](../../src/Algorithm) · [Scheme references](../reference/README.md)

## Deterministic generation and time

A `Fakeable` implementation declares its named options, seed and reference instant. Preserve the order of random draws, including across default option paths. Validate impossible requests before drawing. Resolve one reference instant per call and use it throughout date selection and validation. Keep inferred centuries distinguishable from known dates.

An explicit seed initializes a local 32-bit mulberry32 stream. Seeds wrap modulo 2³². A null or omitted seed consumes one PHP global MT draw to initialize the stream. Each successful inclusive integer draw advances mulberry32 once. For spans through 2³², its output selects the offset directly. Wider spans use an advancing 64-bit counter transformed with XXH64 and retain its lower 63 bits. Rejection sampling accepts a range whose length is divisible by the span. Retries advance the counter without advancing mulberry32 again. The first draw across seeds has only 2³² initial states. These rules also apply to unusually wide CNP and PESEL age windows. [RNG implementation](../../src/Support/Random.php) · [XXH64 specification](https://github.com/Cyan4973/xxHash/blob/v0.8.3/doc/xxhash_spec.md#xxh64-algorithm-description)

Generators can construct a lexical envelope, satisfy documented controls and components, or select from a published specimen pool. The reviewed generation record describes that domain for each selector. [Native generation](../guide/generation.md) · [Reviewed domains](../../resources/registry/faker-quality.json)

## Registry and detection

Each type declares its jurisdiction, kind and local names through an attribute. The generated registry supplies stable selectors and class mappings. Registry kinds describe possible uses of a type. The kinds and evidence for a particular value can depend on its branch or the national validator selected by the EU VAT dispatcher. Romanian CNP credits the checksum and embedded date on every branch. An authority-listed district such as 47 also earns region-table evidence. The library admits 48 for compatibility, so that branch has depth two. [Romanian CNP](../reference/ro.md#ro-cnp-provenance)

A person match does not establish a natural-person holder. Greek, Croatian, Polish, Romanian, Slovenian and Slovak VAT numbers can match a person scope even for company registrations. [Cyprus](../reference/cy.md#cy-vat-provenance) limits that possibility to initial digits 0, 6 and 9 using a TIN rule whose applicability to VAT is uncertain. [Belgian BIS](../reference/be.md#be-bis-provenance) has only the person kind because its status as a tax identifier remains unresolved. [Evidence by rule](../../PROVENANCE.md)

Detection inspects only the requested scope and ranks matches by the checks that succeeded on the actual input branch. Equal ranks and matches in unrelated schemes are possible. Preserve candidate ordering, ties and the low-confidence behavior of `Scope::everything()` across registry changes. [Usage guide](../guide/usage.md)

## Privacy and disclosure

Package validation messages omit caller input. Apply `#[\SensitiveParameter]` to input-bearing parameters, including framework callbacks. Where the type permits it, an exception retains the original input separately, with bounded length. Some types discard the supplied value and redact debug output. Canonical string, JSON and typed storage represent ordinary application data. Masking is an explicit presentation choice. India’s transient VID checker returns a validation reason without creating a value object. [Disclosure and storage](../guide/serialization.md) · [Diagnostic contract tests](../../tests/Contract/ExceptionTraceTest.php)

## Framework adapters

Adapters resolve the configured selector to a native type and translate validation outcomes into the framework's own API. Preserve canonical text and leading zeros wherever persistence is allowed. Each generated Doctrine type has a stable name bound to a single identifier class. Adapter registration, null handling and contextual presentation are documented in the [Laravel](../integrations/laravel.md), [Symfony](../integrations/symfony.md) and [Doctrine](../integrations/doctrine.md) guides.

## VAT and online verification

EU VAT routes the national portion by VAT prefix. The optional verifier receives an existence-verifiable identifier, a PSR HTTP client and request factory. Keep local parsing independent of service availability. A positive service result requires consistent affirmative evidence. A negative requires the explicit invalid service code and a false validity flag. Contradictions, service failures, timeouts and rate limits yield an undetermined result. Count optional cache read and write failures separately from the verification outcome. [Online verification](../guide/online-verification.md)

For example, the [German VAT validator](../reference/eu.md#eu-vat-provenance-and-dispatch) accepts nine digits with a valid control even when the first digit is zero. The cited format table gives no first-digit restriction. Which leading-zero numbers, if any, are assigned remains unresolved.

## Authority and scope

Each rejecting rule belongs to a named field, issuing register and period. An embedded or related identifier can have a different assignment policy. Record evidence at rule level and keep its limits visible in the reference. [Research methodology and grades](research.md) · [Residual rules](../../PROVENANCE.md)

## Jurisdictions and catalogues

The registry distinguishes ISO-assigned countries, the exceptionally reserved EU code, global schemes and the user-assigned XK code for Kosovo. An individual scheme may define different country-code rules. Economic classifications have edition-qualified selectors because identical digits across editions can denote different activities. Checking membership cannot determine a business's activity. Use the separate [NACE correspondences](../reference/eu.md#nace-correspondences) to review possible matches across editions. [ISO terminology](https://www.iso.org/glossary-for-iso-3166.html) · [EU country vocabulary](https://op.europa.eu/en/web/eu-vocabularies/countries-and-territories)

## Explicit relationships

Keep conversions on the relevant value object. Use a typed target, a nullable return for unsupported routes and a named factory when construction belongs on the destination. Check the original field's meaning before parsing any target. Reuse the target validator with explicit temporal or edition context. A successful parse alone cannot prove that a national body occurs in an international field.

Ordinary validation, detection, hydration and serialization must remain independent of conversions. Avoid getter-style names for derived identifiers. Distinguish a defined equivalence, such as comparing SEPA creditor identifiers independently of the business code, from a field overlap, such as an ACN inside an ABN or an RFC prefix shared with a CURP. [Consumer contracts and examples](../guide/relationships.md) · [Research policy](research.md)
