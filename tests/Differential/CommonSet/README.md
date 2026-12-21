# Independent behavior comparisons

Use two source trees containing `src`, `resources` and the public test fixtures.
The preparation helper makes a copy without Git metadata and adds a local
autoloader. Each comparison verifies where the child process loaded the library.
Use an external work directory with sufficient free space. Applied controls change
only the disposable baseline copy.

```sh
export STDNUM_VERIFY_ROOT=/path/to/verification
export STDNUM_VERIFY_WORKSPACE="$STDNUM_VERIFY_ROOT/sessions/compare"
mkdir -p "$STDNUM_VERIFY_WORKSPACE/tmp"
export TMPDIR="$STDNUM_VERIFY_WORKSPACE/tmp" TMP="$STDNUM_VERIFY_WORKSPACE/tmp" TEMP="$STDNUM_VERIFY_WORKSPACE/tmp"
python3 tests/Differential/CommonSet/prepare.py /path/to/baseline "$STDNUM_VERIFY_WORKSPACE/base"
python3 tests/Differential/CommonSet/prepare.py /path/to/candidate "$STDNUM_VERIFY_WORKSPACE/candidate"
```

## Registry and per-identifier comparisons

The increment runner reads the actual registries, public signatures, native Faker
capabilities, samples, TD3 and provenance. Choose `--unchanged-registry` for two
trees with the same contract, or specify the expected new selector IDs. Add
`STDNUM_COMPARISON_PROFILE` to include source-backed checksum, length, lexical
and collision witnesses, typed exception output, and 154 seed/clock/option cases
per existing Faker. Profiles are `ar-cbu`, `ar-cvu`, `br`,
`centraleuropeancompanyidentifiers`, `eucompanyidentifiers`, `global-securities`,
`global-sedol`, `in`, `mx-clabe` and `paymentreferences`.

For new explicit methods on existing types, append `--unchanged-registry --additive-methods`.
For registered classes this mode compares public method signatures (including
parameter attributes), interface names and public property types, modifiers and
defaults. It allows typed operations and factories. Names starting with `get`,
`is`, `has` or `can` can expose automatic properties even before a lowercase
letter. The check rejects these prefixes, references, untyped arguments and
`void` or `never` results. The only permitted new magic method is the
parameterless IMEI debug hook returning an array.

For classes and interfaces directly in `src/`, `src/Contract/` and
`src/Semantic/`, the same mode requires unchanged public properties, interface
lists and method signatures, excluding parameter attributes. Review those
attributes separately, along with constants, enum cases, functions, adapters,
other unregistered types and behavior. Faker options and metadata must stay
unchanged.

For a large registry, the runner requests disjoint stripes to bound resource use.
Run every stripe for a complete comparison. The following example runs the first
of eight. Choose a fresh summary file for each stripe.

```sh
STDNUM_COMPARISON_PROFILE=ar-cbu STDNUM_INCREMENT_PARTITION=1/8 \
  php tests/Differential/passport-increment.php "$STDNUM_VERIFY_WORKSPACE/base" \
  "$STDNUM_VERIFY_WORKSPACE/candidate" "$STDNUM_VERIFY_WORKSPACE/cbu-1.json" --unchanged-registry
```

## Shared corpora

`original-population.json` identifies the fixed subset of 111 validators and 107
native generators. `base-inputs.json` contains 14,705 shared regression inputs.
Each supplemental fixture records its own sources and expected union with the
base corpus. The selection covers boundary strings, malformed values, typed
failures, country options and overlapping detector candidates. The comparison
checks candidate payloads and relative order, including ties.

```sh
php tests/Differential/CommonSet/run.php "$STDNUM_VERIFY_WORKSPACE/base" \
  "$STDNUM_VERIFY_WORKSPACE/candidate" "$STDNUM_VERIFY_WORKSPACE/format" format \
  --additional-inputs=tests/Differential/CommonSet/bank-inputs.generated.json
python3 tests/Differential/CommonSet/faker.py "$STDNUM_VERIFY_WORKSPACE/base" \
  "$STDNUM_VERIFY_WORKSPACE/candidate" "$STDNUM_VERIFY_WORKSPACE/generators" --php=php8.4
```

The native modes are `verdict`, `format`, `exception` and `detection`. The
`matrix.py` launcher accepts explicit baseline and candidate directories, a fresh
output directory, and optional per-runtime/per-mode selectors. The independent
Faker sweep exercises every declared baseline generator on pinned seeds, including
constrained profiles, refusals and reference dates. The candidate must retain every
baseline capability. Both arms check their own public inventory.

```sh
bash tests/Differential/FakerSweep/run.sh "$STDNUM_VERIFY_WORKSPACE/base" "$STDNUM_VERIFY_WORKSPACE/candidate" "$STDNUM_VERIFY_WORKSPACE/sweep" 32 4
php tests/Differential/FakerSweep/identical.php --dir="$STDNUM_VERIFY_WORKSPACE/sweep" --seeds=32 --workers=4
```

For an independent comparison of scope resolution, complete candidate payloads,
ties, best match and ambiguity across ten regional, customs, global and banking
scopes, run the following command. Pass `--added='Stdnum\Country\Number'` for
each intended registry addition.

```sh
python3 tests/Differential/CommonSet/compare-scopes.py --base="$STDNUM_VERIFY_WORKSPACE/base" --head="$STDNUM_VERIFY_WORKSPACE/candidate" --inputs=tests/Differential/CommonSet/base-inputs.json --out="$STDNUM_VERIFY_WORKSPACE/scopes"
```

For semantic additions to an unchanged registry, append `--unchanged-registry --additive-semantics` to the increment command. This explicit mode preserves every existing interface and method signature, permitting new field accessors, semantic interfaces and trailing nullable native generation options. The mode refuses new automatic getters and checks existing interfaces and signatures. Extended generators may update draw descriptions and allow a supplied date. For unchanged signatures the only metadata exceptions are the exact sex-before-date corrections on Czech VAT and both Swedish types and the clarified Tanzanian NIN postcode position. Review the exact additions and run the independent Faker sweep. The default comparison still requires identical contracts.
