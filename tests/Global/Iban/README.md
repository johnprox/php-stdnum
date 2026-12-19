# Independent IBAN fixtures

`registry-103.json` contains minimal facts for all **89** profiles in the SWIFT
IBAN Registry, Release 103, listed 17 September 2026. Its PDF is internally
marked 103; the TXT has no release header and is tied to it by the current listing
and comparison of all dimensions, bank/branch positions and original specimens.
Both exact download URLs and content digests are in the fixture.

The public controls use independently chosen BBAN characters and computed MOD97 check digits. They may coincide with issued accounts. Release 103 permits Brazil's alphanumeric bank field.

`vectors.generated.json` combines those controls with independent length, lexical and checksum failures, leading-zero and mixed-character boundaries, and MOD97 construction seams. `faker.generated.json` pins
DE/RO outputs for seeds 0–1999 and eight signed/extreme/normalized seeds. Its Python
integer PRNG/arithmetic builder imports no PHP implementation or country table.

Rebuild/check, supplying the original public downloads held outside Git:

```sh
python3 tests/Global/Iban/build-fixtures.py \
  --registry-txt /path/to/iban-registry_2.txt \
  --registry-pdf /path/to/iban-registry_4.pdf --check
```

The builder checks source digests, internal PDF release, all 89 country keys,
country lengths/classes and original MOD97 examples. Wrong/missing/corrupt/stale
sources fail before fixtures can be accepted. For each bank and branch field, the builder compares the position rows and checks that the PDF length and TXT pattern agree with the reported width. The registry fixture retains one-based inclusive ranges. The runtime table contains the length, derived character constraints and zero-based BBAN offsets with field lengths. [Field tests](../../Semantic/BankFieldsTest.php) use independent expected values for the same synthetic controls. See
[global iban provenance](../../../docs/reference/banking-and-securities.md#global-iban-provenance) for exact source scopes,
local test-generation qualification, issuer limits and unverified domestic checks.
