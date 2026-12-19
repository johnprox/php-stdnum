# Identifier API and algorithms

[Validation](#validation) · [Reading a value](#reading-a-value) · [Encoded components](#discover-encoded-components) · [Personal requirements](#comparing-personal-fields) · [Registry and detection](#registry-and-detection) · [Checksum primitives](#checksum-primitives) · [Legacy CNP functions](#legacy-romanian-cnp-functions)

The compatibility promise covers registered classes and selectors, their documented constructors and named arguments, getters, formats and failure reasons, the capability interfaces, registry lookup, scoped detection, the checksum primitives below, and documented framework entry points, configuration and conversions. The dedicated Romanian CNP functions and adapters retain their documented legacy calls. Build tools, source-data records, service wiring, helpers in `Support` and `Internal` namespaces and declarations marked `@internal` are implementation details. [Release policy](../development/releasing.md)

Start with the [ISBN quick start](../../README.md#quick-start). For type-specific methods and options, see [IBAN components](banking-and-securities.md#global-iban-provenance), [Romanian CNP dates](ro.md#ro-cnp-provenance), [ISBN conversion](publication-examples.md#international-standard-book-numbers) and [Swiss AHV validation](ch.md#ch-ahv-provenance). The [quality overview](limitations.md) explains what a successful parse establishes. The [compatibility guide](../guide/compatibility.md) lists supported runtimes and integrations.

## Validation

Select the class for the issuing register and field. Pass the input as a string to preserve significant zeros. Constructor and static method options are specific to the identifier. The [identifier inventory](../../IDENTIFIERS.md) gives selectors, classes and capabilities.

Scalar validation examines at most 128 bytes of the original input, including separators and whitespace. Above that bound, `check()` returns `InputRejection::TooLarge` (`input_too_large`), `tryParse()` returns null, `isValid()` returns false, and detection returns no candidates. A resource refusal leaves the identifier’s validity undecided. Structured interfaces document their own limits.

| Call on the selected class | Return on success | Return on failure |
| --- | --- | --- |
| `new Type($input)`, `Type::parse($input)` | Validated immutable object | Throws the type’s exception |
| `Type::tryParse($input)` | Validated object | `null` |
| `Type::isValid($input)` | `true` | `false` |
| `Type::check($input)` | `null` | An enum implementing `Stdnum\Contract\InvalidReason` |

Catch `Stdnum\InvalidNumberException` to handle a failure across types. Its `$reason` carries the same failure classification as `check()`. The generic reasons cover format, length, checksum, date, component and a recognized identifier class outside the selected validator’s scope. Some types distinguish more cases. For example, Romanian CNP returns `DefunctCounty` when county 48 has no birth-date reading within its legacy boundary. A reason describes the first failed check in the scheme’s documented order. [Romanian CNP](ro.md#ro-cnp-provenance)

The optional [plain PHP presenter](../guide/localization.md) `Stdnum\Localization\ValidationMessages` takes a locale string and an optional `overrides` array. Call `message(InvalidReason|string $reason, array $parameters = []): string` on the instance after a failed check. The [public message IDs](../guide/localization.md#display-a-typed-reason) are independent of framework keys.

## Reading a value

| Operation | Contract |
| --- | --- |
| `value()` | Stored text for this type. Reading it can disclose a sensitive identifier. |
| `compact()` | Canonical text. Each scheme defines which separators, prefixes, case and zeros are significant. |
| `format()`, `format(TypeFormat::…)` | Default or explicitly selected presentation. The format enum belongs to the type. |
| String conversion and JSON | Canonical text for registered value objects. Select an explicit masked format or presentation when displaying sensitive data. |
| Type-specific component methods | Offer documented components such as a country prefix, date field or check digit. The source record states which facts can be inferred. |
| `fake(...)` on a `Fakeable` class | A locally valid object from that generator’s declared domain. Optional named constraints vary by type. |

For code that crosses an application boundary, select the presentation explicitly. The shared presenter and storage contracts are documented in the [serialization guide](../guide/serialization.md). For seeds, clock-sensitive types and generation guarantees, see [native generation](../guide/generation.md).

## Discover encoded components

[Look up a capability, extract a bank code or read historical registration fields](../guide/components.md).

The [inventory](../../IDENTIFIERS.md) identifies `Stdnum\Contract\SemanticExtractor` implementations. This marker signals type-specific access. Call component methods explicitly, for example `$number->dateCode()` where supported. The marker alone promises no common method names. Use the individual reference for a concrete class or check `instanceof EncodesBirthDate` and `instanceof EncodesSex` for the typed capabilities below. A class can narrow the nullable return type when every supported layout has a reading.

| Reading | Interpretation |
| --- | --- |
| `dateCode()` | A scheme-specific string that can include a substitute day or an incomplete year. The Norwegian D-number and Swedish coordination number remove their fixed day offsets of 40 and 60. The Icelandic kennitala and Indonesian NIK preserve offsets that can vary within the scheme. |
| `resolvedDate()` | The resolved Swedish register date. A short spelling can imply the century, and a nearby day may have been used. |
| `body()`, `serialNumber()`, `sequenceNumber()` | Scheme-specific components retain significant zeros. They cannot establish allocation or identify a holder. |
| `checkDigit()`, `checkDigits()`, `checkLetter()`, `controlLetter()` | Supplied positions. Reading a control does not imply the parser verified its equation. Check the scheme’s guide for the applicable layouts. |
| `birthDay()`, `birthMonth()`, `encodedYear()` | Numeric components, with null for missing fields where the signature allows it. |
| `birthYearSuffix()`, `registrationYearDigits()`, `allocationYearDigits()` | Strings retaining the supplied digits. A short year does not establish a century. |
| `issueYearSuffix()`, `yearDigits()` | The Nigerian taxpayer code supplies two digits without a century. For a Singapore UEN, the latter returns four digits from the year or its documented century prefix, or null when absent. |
| `yearCode()` | A scheme-specific field without a guaranteed calendar interpretation. |
| `countryCode()`, `jurisdictionCode()` | Use the code system of the specific register. For EU excise and EORI the jurisdiction is a two-letter prefix such as EL or XI. For OSS it consists of three digits, including 900 in the Northern Ireland import scheme. Do not treat every jurisdiction as an ISO country code. |

## Comparing personal fields

[Calculate age, compare fields and handle insufficient evidence](../guide/personal-requirements.md).

`Stdnum\Contract\EncodesBirthDate::encodedBirthDate(): ?DateTimeImmutable` exposes a complete civil birth date at midnight UTC when available.
`Stdnum\Contract\EncodesSex::encodedSex(): ?Stdnum\Semantic\EncodedSex` reads a supported binary field (`Male` or `Female`).
These 30 selectors implement at least one of the two contracts. The table shows which comparisons you can request with a supported reading. A particular value can still lack the field or a definitive interpretation. Consult the [identifier records](README.md) for branch and period limits.

| Personal fields supported by the shared contracts | Selectors |
| --- | --- |
| Birth date and encoded sex | `be.bis`, `be.rrn`, `bg.egn`, `cn.ric`, `cz.rc`, `dk.cpr`, `ee.isikukood`, `fi.hetu`, `kr.rrn`, `lt.asmens_kodas`, `mx.curp`, `pl.pesel`, `ro.cnp`, `sk.rc` |
| Birth date only | `hu.adoazonosito`, `lv.personas_kods`, `tw.tax_code` |
| Encoded sex only | `ar.dni`, `ba.jmbg`, `fr.nir`, `it.codice_fiscale`, `me.jmbg`, `mk.jmbg`, `rs.jmbg`, `se.personnummer`, `se.samordningsnummer`, `si.emso`, `tw.natid`, `tw.ui`, `za.idnr` |


`Stdnum\Semantic\CivilAge::years(EncodesBirthDate $identifier, DateTimeImmutable $at): ?int` counts completed years on the reference's local day.
It returns null before birth, on an inferred CNP century or when the date is unavailable.
The library counts a leap-day anniversary on 1 March in a common year. Local legal rules can differ.
Romanian CNP retains `getGender()` and its own age API. Its compatibility getter can return an inferred date. The shared policy excludes that reading from date and age comparisons. PESEL and codice fiscale keep their existing sex enums. These types map their own enums through `encodedSex()`. PESEL and CNP also implement `encodedBirthDate()`. The Italian candidate list cannot establish one birth date.

```php
use Stdnum\PL\Pesel\Enum\Sex;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;

$at = new DateTimeImmutable('2026-03-01 UTC');
$value = Pesel::fake(sex: Sex::Female, minAge: 20, maxAge: 20, seed: 7, now: $at);
$policy = new PersonalRequirements(at: $at, minAge: 18, maxAge: 30, sex: EncodedSex::Female);
assert($policy->failure($value) === null);
$older = new PersonalRequirements(at: $at, minAge: 21);
assert($older->failure($value) === Stdnum\Semantic\RequirementFailure::Mismatch);
```

The constructor takes a required `DateTimeImmutable $at` and optional `?int $minAge`, `?int $maxAge`, `?DateTimeImmutable $birthDate` and `?EncodedSex $sex`, in that order.
Supply at least one comparison. Empty requirements, negative or inverted bounds throw `InvalidArgumentException`.
Both bounds are inclusive. Birth-date equality compares local calendar fields, ignoring time and offset.
Call `PersonalRequirements::reference(): DateTimeImmutable` to retrieve the original `$at` object. This comparison reference leaves the native validation clock unchanged.

Call `failure(Validator $identifier): ?RequirementFailure` after native parsing. Null means all requested fields match.
A known difference gives `RequirementFailure::Mismatch`. A missing, artificial or inapplicable field otherwise gives `RequirementFailure::Unavailable`. You may apply the same policy across different types. An unsupported reading stays unavailable and a separate known mismatch still decides the result.

`EncodesBirthDateCandidates::birthDateCandidates()` lists every supported complete reading, or an empty list when the set cannot be established. For Belgian RRN and BIS the comparison evaluates the entire requested date and age condition on each date. All must pass for success. If all fail definitively the result is `Mismatch`. An empty set, unresolved outcome or disagreement gives `Unavailable`. For example, two possible years may both place the holder over an age threshold even though their ages differ. `CivilAge::years()` still requires one definitive date.

The Italian codice fiscale supports the sex comparison but its inferred century cannot satisfy an exact date or age comparison.
Sex comparisons for [Pakistani CNIC](pk.md#pk-cnic-provenance) and both [Sri Lankan NIC](lk.md#lk-nic-provenance) layouts are unavailable. The documented fields do not establish an issuer rule across the supported variants and periods.

These results leave structural validity unchanged. They cannot establish issuance, identity or legal eligibility.
The comparison day controls civil age. Parsing and revalidating an object use the native validation clock. For deterministic parsing, supply `now` once, either as an adapter argument or as a supported native option. The two dates can differ. A temporal parser may return its native future-date failure first. Applying an age bound directly to an already parsed value before its birth date gives `Unavailable`.

Keep rules containing expected personal data private to the application. `PersonalRequirements` hides its fields from PHP’s `var_dump()` and `print_r()`. Symfony VarDumper (including `dump()`), VarExporter, `var_export()`, native serialization, array casts, reflection and framework metadata caches can expose the expected details. Protect them like the original submission. Use a request-local policy for moving references and [clear cached constraints when changing versions](../integrations/symfony.md#cached-constraints).

## Registry and detection

`Stdnum\Registry\Registry::resolve($selector)` accepts a stable selector such as `global.isbn13` or the registered class name. It returns the registry entry and throws `InvalidArgumentException` for an unknown or malformed selector. `Registry::idFor($class)` returns the stable selector for an exact registered class.

`Stdnum\Detection\Detector::detect()` is also available through the static facade `Stdnum\Stdnum::detect()`. Supply the input and a `Scope`, with an optional reference instant. Use `Scope::country()`, `region()`, `kind()`, `of($kind, $region)` or `global()` when you know the context. `everything()` opts into a broad scan.

Detection passes the same reference to every date-aware candidate, using the current UTC time when you omit `$now`. For `cn.ric`, `kr.rrn`, `mx.curp` and `tw.tax_code`, forms that check for future births use the calendar day in the reference’s time zone. A historical or future reference can therefore change which candidates match, just as it does when you call `tryParse()` directly. Only an explicit `now` can bound a [CURP date](mx.md#mx-curp-provenance). The implicit scan clock cannot establish age.

The iterable `CandidateList` exposes `all()`, `top()`, `best()`, `isEmpty()` and `isAmbiguous()`. Each candidate carries its class name as `$id`, its matched purpose when applicable, and the structural checks that passed. These can include a checksum, embedded date, region table or cross-field check. Equal confidence is ordered by class name for display. A tie for first place, an empty result or a broad scan spanning jurisdictions yields `null` from `best()`. [Scoped detection example](../guide/usage.md)

## Checksum primitives

The classes in `Stdnum\Algorithm` implement arithmetic shared by several validators. Use a scheme’s validator for a complete number. Its source record identifies the issuing field, the accepted representation, the components checked and any limits on the covered issuance periods.

| Class | Operation |
| --- | --- |
| `Luhn` | `isValid()` checks a complete decimal string. `checkDigit()` computes its terminal digit from a payload. |
| `Verhoeff` | Validates or constructs a decimal control using the Verhoeff tables. |
| `Iso7064Mod11_10` | Validates or constructs the decimal ISO 7064 MOD 11,10 control. |
| `Iso7064Mod97_10` | Expands letters to decimal values and checks remainder one. `checkDigits()` produces the canonical two-character control. The caller supplies fields in the order required by the scheme. |
| `Weighted` | `sum($digits, $weights)` returns the sum over the weighted positions. The identifier determines how to reduce the sum and handle exceptional residues. |

## Legacy Romanian CNP functions

Composer autoloads the functions in `Stdnum\RO\Cnp\Functions`. Each accepts the CNP as a string and an optional `?DateTimeImmutable $now = null` for validation. For resident numbers with an ambiguous century, the date and age follow the same inference as `Cnp`.

| Function | Result |
| --- | --- |
| `isValidCnp($value, $now)` | Boolean validity. |
| `extractBirthDate($value, $now)` | Birth date as a `DateTimeImmutable`, or null for invalid input. |
| `extractGender($value, $now)` | A `Stdnum\RO\Cnp\Enum\Gender` case, or null for invalid input. |
| `calculateAge($value, $now)` | Age in whole years on the local date of `$now`, or the current UTC day when omitted. Returns null for invalid input. |
| `calculateAgeAt($value, $at, $now)` | Age in whole years on the local date of the required `DateTimeImmutable $at`. Returns zero before birth and null for input invalid at `$now`. |

```php
use Stdnum\RO\Cnp\Cnp;
use function Stdnum\RO\Cnp\Functions\calculateAgeAt;
use function Stdnum\RO\Cnp\Functions\isValidCnp;

$now = new DateTimeImmutable('2026-06-15 UTC');
$value = Cnp::fake(seed: 42, now: $now)->value();
isValidCnp($value, $now);              // true
calculateAgeAt($value, $now, $now);    // 55
```
