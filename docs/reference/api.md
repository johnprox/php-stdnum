# Identifier API and algorithms

[Concepts](#concepts) · [Conversions](#conversions) · [Validation](#validation) · [Typed reasons](#typed-reasons) · [Reading a value](#reading-a-value) · [Encoded components](#discover-encoded-components) · [Personal requirements](#comparing-personal-fields) · [Registry and detection](#registry-and-detection) · [Checksum primitives](#checksum-primitives) · [Legacy CNP functions](#legacy-romanian-cnp-functions)

The compatibility promise covers registered classes and selectors, their documented constructors and named arguments, getters, formats and failure reasons, the capability interfaces, registry lookup, scoped detection, the checksum primitives below, and documented framework entry points, configuration and conversions. The dedicated Romanian CNP functions and adapters retain their documented legacy calls. Build tools, source-data records, service wiring, helpers in `Support` and `Internal` namespaces and declarations marked `@internal` are implementation details. [Release policy](../development/releasing.md)

Start with the [ISBN quick start](../../README.md#quick-start). For type-specific methods and options, see [IBAN components](banking-and-securities.md#global-iban-provenance), [Romanian CNP dates](ro.md#ro-cnp-provenance), [ISBN conversion](publication-examples.md#international-standard-book-numbers) and [Swiss AHV validation](ch.md#ch-ahv-provenance). The [quality overview](limitations.md) explains what a successful parse establishes. The [compatibility guide](../guide/compatibility.md) lists supported runtimes and integrations.

## Concepts

- A **selector** is the stable identifier for a type, such as `ro.cnp`. The registry uses the key `id` for this string. A detection candidate's `$id` is the PHP class name instead.
- A **kind** or **facet** is one purpose of a type. A personal number may also serve as a tax number. A **scope** limits which types the detector tries. A **corroboration** is a structural check contributing to a match's rank.
- **Native** means implemented by the identifier class itself. A **validator-only** type has no native test-data generator. A **specimen** is an example value. A synthetic value can still coincide with an issued number.
- `now` supplies a clock for validation or generation where supported. `at` supplies the reference date for a personal comparison.
- `asOf` selects the day of a historical record. `issuedOn` gives the issue date used by a particular transition rule. Supply the original day when repeating a conversion.
- `birthYear`, `registrationYear` and `century` supply missing or independently confirmed year information. Follow the method's exact type and width. A matching number cannot prove that context.
- A conversion ending in `Candidate` gives a possible spelling under the stated assumptions. A detection candidate is a type that accepted the input within the requested scope.
- The `allowArtificial` option for [Finnish HETU](fi.md#fi-hetu-provenance) admits a specific series of identifiers with individual numbers in the range 900–999.
- `IdentifierPresenter` formats an identifier for [output or storage](../guide/serialization.md). `ValidationMessages` renders a failure in the reader's language.

## Conversions

The [relationships catalogue](../guide/relationships.md#find-an-operation) lists methods by task. Instance methods project a validated value. Named factories on the destination accept typed sources or explicit components. For example, `Stdnum\EU\Vat::fromNational()` returns an EU VAT object and `toNational()` returns its validated national delegate. A projection with a nullable return type can be unavailable even for a valid source. Use the documented method signature and keep additional context for reverse operations. A scoped detection match does not imply a conversion.

## Validation

Select the class for the issuing register and field. Pass the input as a string to preserve significant zeros. Constructor and static method options are specific to the identifier. The [identifier inventory](../../IDENTIFIERS.md) gives selectors, classes and capabilities.

| Call on the selected class | Return on success | Return on failure |
| --- | --- | --- |
| `new Type($input)`, `Type::parse($input)` | Validated immutable object | Throws the type’s exception |
| `Type::tryParse($input)` | Validated object | `null` |
| `Type::isValid($input)` | `true` | `false` |
| `Type::check($input)` | `null` | An enum implementing `Stdnum\Contract\InvalidReason` |

Save each example separately next to `vendor/` after [installation](../../README.md#installation). This example changes a book number's final digit and prints `invalid_checksum`.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;
use Stdnum\InvalidNumberException;

try {
    Isbn10::parse('0-395-36341-2');
} catch (InvalidNumberException $failure) {
    echo $failure->reason->value, PHP_EOL;
}
```

Catch `Stdnum\InvalidNumberException` across types. For a narrower catch, use the concrete exception, such as `Stdnum\Global\InvalidIsbn10Exception`, `Stdnum\RO\Cnp\Exception\InvalidCnpException` or `Stdnum\PL\Pesel\Exception\InvalidPeselException`. Namespaces vary. The exception's `$reason` matches `check()` and identifies the first failed check in the scheme’s documented order. A `Stdnum\MissingResourceException` indicates an installation problem, such as an unreadable registry manifest. Let that error propagate separately from input failures.

Scalar validation examines at most 128 bytes of the original input, including separators and whitespace. Above that bound, `check()` returns `InputRejection::TooLarge`, `tryParse()` returns null, `isValid()` returns false, and detection returns no candidates. A resource refusal leaves the identifier’s validity undecided. Structured interfaces document their own limits.

### Typed reasons

Pass the **enum case** to `Stdnum\Localization\ValidationMessages`. Its string value can differ from the [public message ID](../guide/localization.md#display-a-typed-reason). Its constructor accepts `string $locale` and an optional `array $overrides = []`. Call `message(InvalidReason|string $reason, array $parameters = []): string`. Invalid configuration or parameters raise `InvalidArgumentException`. Only the two dedicated CNP age messages take parameters. Framework keys are separate.

The shared enums are `Stdnum\InputRejection` and `Stdnum\GenericInvalidReason`.

| Case | String value and message ID |
| --- | --- |
| `InputRejection::TooLarge` | `input_too_large` |
| `GenericInvalidReason::InvalidFormat` | `invalid_format` |
| `GenericInvalidReason::InvalidLength` | `invalid_length` |
| `GenericInvalidReason::InvalidChecksum` | `invalid_checksum` |
| `GenericInvalidReason::InvalidDate` | `invalid_date` |
| `GenericInvalidReason::InvalidComponent` | `invalid_component` |
| `GenericInvalidReason::UnsupportedIdentifierClass` | `unsupported_identifier_class` |

[Romanian CNP](ro.md#ro-cnp-provenance) uses `Stdnum\RO\Cnp\Enum\InvalidCnpReason`. For example, `DefunctCounty` means county 48 has no birth-date reading within its legacy boundary. Specific component IDs accept overrides and otherwise use the shared `invalid_component` message.

| Case | String value and message ID |
| --- | --- |
| `InvalidFormat` | `invalid_format` |
| `InvalidGender` | `invalid_gender` |
| `InvalidDate` | `invalid_date` |
| `InvalidCounty` | `invalid_county` |
| `DefunctCounty` | `defunct_county` |
| `InvalidSequence` | `invalid_sequence` |
| `InvalidChecksum` | `invalid_checksum` |

The [TD3 travel document](travel-and-post.md) uses `Stdnum\TravelDocument\Td3\InvalidTd3Reason`.

| Case | String value | Message ID |
| --- | --- | --- |
| `InvalidLength` | `invalid_length` | `invalid_length` |
| `InvalidCharacter` | `invalid_character` | `invalid_format` |
| `InvalidDocumentCode` | `invalid_document_code` | `invalid_component` |
| `InvalidIssuingAuthority` | `invalid_issuing_authority` | `invalid_component` |
| `InvalidName` | `invalid_name` | `invalid_component` |
| `InvalidNationality` | `invalid_nationality` | `invalid_component` |
| `InvalidSex` | `invalid_sex` | `invalid_component` |
| `InvalidBirthDate` | `invalid_birth_date` | `invalid_date` |
| `InvalidExpiryDate` | `invalid_expiry_date` | `invalid_date` |
| `InvalidDocumentNumberCheckDigit` | `invalid_document_number_check_digit` | `invalid_checksum` |
| `InvalidBirthDateCheckDigit` | `invalid_birth_date_check_digit` | `invalid_checksum` |
| `InvalidExpiryDateCheckDigit` | `invalid_expiry_date_check_digit` | `invalid_checksum` |
| `InvalidOptionalDataCheckDigit` | `invalid_optional_data_check_digit` | `invalid_checksum` |
| `InvalidCompositeCheckDigit` | `invalid_composite_check_digit` | `invalid_checksum` |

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

Internally, `CivilAge::fromDate(?DateTimeImmutable $birth, DateTimeImmutable $at): ?int` applies that calculation to an already decoded date. It compares each argument's own calendar fields and returns null for a missing or future birth date. Although callable in PHP, v0.4.0 marks it `@internal`. Use `years()` for the supported identifier API.

The generated PESEL below has age `20`. The first comparison prints `NULL` for a match and the second prints `Mismatch` for a higher minimum age. PESEL and codice fiscale map their own sex enums to `EncodedSex`. Romanian CNP retains `getGender()` and its own age API.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Pesel\Enum\Sex;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;

$at = new DateTimeImmutable('2026-03-01 UTC');
$value = Pesel::fake(
    sex: Sex::Female, minAge: 20, maxAge: 20, seed: 7, now: $at,
);
$policy = new PersonalRequirements(
    at: $at, minAge: 18, maxAge: 30, sex: EncodedSex::Female,
);
$older = new PersonalRequirements(at: $at, minAge: 21);

echo CivilAge::years($value, $at), PHP_EOL;
var_dump($policy->failure($value));
echo $older->failure($value)?->name, PHP_EOL;
```

The `PersonalRequirements` constructor takes a required `DateTimeImmutable $at` and optional `?int $minAge`, `?int $maxAge`, `?DateTimeImmutable $birthDate` and `?EncodedSex $sex`, in that order.
Supply at least one comparison. Empty requirements, negative or inverted bounds throw `InvalidArgumentException`.
Both bounds are inclusive. Birth-date equality compares local calendar fields, ignoring time and offset.
Call `PersonalRequirements::reference(): DateTimeImmutable` to retrieve the original `$at` object. This comparison reference leaves the native validation clock unchanged.

Call `failure(Validator $identifier): ?RequirementFailure` after native parsing. Null means all requested fields match.
A known difference gives `RequirementFailure::Mismatch`. A missing, artificial or inapplicable field otherwise gives `RequirementFailure::Unavailable`. You may apply the same policy across different types. An unsupported reading stays unavailable and a separate known mismatch still decides the result.

`EncodesBirthDateCandidates::birthDateCandidates()` lists every supported complete reading, or an empty list when the set cannot be established. For Belgian RRN and BIS the comparison evaluates the entire requested date and age condition on each date. All must pass for success. If all fail definitively the result is `Mismatch`. An empty set, unresolved outcome or disagreement gives `Unavailable`. For example, two possible years may both place the holder over an age threshold even though their ages differ. `CivilAge::years()` still requires one definitive date.

Only `be.rrn` and `be.bis` implement this candidate contract. For a Romanian CNP with an inferred century (S=7 or 8), the compatibility getter can suggest a date and `getBirthDateCandidates()` can list possibilities. The shared policy uses `encodedBirthDate()`, which returns null in this case. A Mexican CURP with a digit at position 17 also yields no complete date. For either value an age-only requirement is `Unavailable` even if all plausible readings would satisfy it. [CNP date rules](ro.md#ro-cnp-provenance) · [CURP date rules](mx.md#mx-curp-provenance)

The Italian codice fiscale supports the sex comparison but its inferred century cannot satisfy an exact date or age comparison.
Sex comparisons for [Pakistani CNIC](pk.md#pk-cnic-provenance) and both [Sri Lankan NIC](lk.md#lk-nic-provenance) layouts are unavailable. The documented fields do not establish an issuer rule across the supported variants and periods.

These results leave structural validity unchanged. They cannot establish issuance, identity or legal eligibility.
The comparison day controls civil age. Parsing and revalidating an object use the native validation clock. For deterministic parsing, supply `now` once, either as an adapter argument or as a supported native option. The two dates can differ. A temporal parser may return its native future-date failure first. Applying an age bound directly to an already parsed value before its birth date gives `Unavailable`.

Keep rules containing expected personal data private to the application. `PersonalRequirements` hides its fields from PHP’s `var_dump()` and `print_r()`. Symfony VarDumper (including `dump()`), VarExporter, `var_export()`, native serialization, array casts, reflection and framework metadata caches can expose the expected details. Protect them like the original submission. Use a request-local policy for moving references and [clear cached constraints when changing versions](../integrations/symfony.md#cached-constraints).

## Registry and detection

### List supported identifiers

Use `Stdnum\Registry\Registry` to build a type selector for a form. For example, this code lists the Finnish types that can serve as VAT numbers. It prints `fi.vat`. The filter examines every declared purpose.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Iso;
use Stdnum\Kind;
use Stdnum\Registry\Registry;

foreach (Registry::byIso(Iso::FI) as $entry) {
    $purposes = Registry::kindsOf($entry);
    if (in_array(Kind::Vat->value, $purposes, true)) {
        echo $entry['id'], PHP_EOL;
    }
}
```

`Registry::resolve(string $selector): array` returns one entry. Use a case-insensitive stable selector such as `global.isbn13` or an exact registered class name, optionally prefixed by one backslash. `Registry::idFor(string $registeredClass): string` takes an exact class name without a leading backslash and returns the stable selector. Both methods throw `InvalidArgumentException` for an unknown or malformed lookup.

| Entry key | Value |
| --- | --- |
| `id`, `class` | Stable selector and fully qualified PHP class name, both strings. |
| `iso` | Jurisdiction code string such as `DE` or `EU`, or `null` for an international scheme. |
| `scheme` | Optional. The string `global` for international schemes. |
| `kind` | Primary purpose string, such as `vat`. |
| `kinds` | Optional list of purpose strings for a multi-purpose type. `Registry::kindsOf(array $entry): array` always returns a nonempty list, falling back to `[$entry['kind']]`. |
| `name`, `localName`, `abbreviation` | Display name, local name and abbreviation as strings. The last two can be `null`. |

### Choose a scope

The following static `Registry` queries each return a list of entries. The matching `Stdnum\Detection\Scope` factories return a scope to pass to detection.

| Entries | Registry query | Detection scope |
| --- | --- | --- |
| One jurisdiction | `byIso(Iso $iso)` | `country(Iso $iso)` |
| One purpose, including secondary uses | `byKind(Kind $kind)` | `kind(Kind $kind)` |
| Jurisdictions within a region | `byRegion(Region $region)` | `region(Region $region)` |
| International schemes | `byScheme(Scheme $scheme)` | `global()` |
| Every registered type | `all()` | `everything()` |

`Scope::of(Kind $kind, Region $region)` takes the intersection of purpose and region. On a scope, `resolve()` lists the selected entries, `describe()` returns a short string, `isEverything()` flags the all-types scan and `matchedFacet()` returns the requested `Kind` or `null`.

- `Stdnum\Iso` includes jurisdiction cases such as `FI` and `EU`. `Stdnum\Scheme::Global` represents international schemes independently of any country code inside a number.
- `Stdnum\Region` has cases `EU`, `EEA` and `Schengen`. `members()` returns a list of `Iso` cases. `includes(Iso $iso): bool` tests membership and also includes `Iso::EU` in `Region::EU` so EU-wide types participate. `Iso::EU` itself is absent from every list of member countries.
- `Stdnum\Kind` cases are `Person`, `Company`, `Tax`, `Vat`, `Bank`, `Security`, `Product`, `Recording`, `MusicalWork`, `PublicIdentity`, `AudiovisualWork`, `Object`, `Customs`, `Document`, `PostalRouting` and `EconomicActivity`. Use `->value` for the registry spelling, for example `Kind::PostalRouting->value` gives `postal_routing`.

### Use a detection result

Prefer a known validator when the field's type is fixed. Otherwise, call `Stdnum\Stdnum::detect(string $value, Scope $scope, ?DateTimeImmutable $now = null): CandidateList` or the equivalent instance method on `Stdnum\Detection\Detector`. A scope is required. Detection uses default validation options, so it skips opt-in variants such as artificial HETUs.

This synthetic VAT example restricts the scan to EU VAT types. It prints `de.vat`, `135792460` and `checksum` on separate lines. The detector keeps the German validator when both it and the EU dispatcher match. The national canonical text omits the prefix, so keep the type alongside it.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Detection\Scope;
use Stdnum\Kind;
use Stdnum\Region;
use Stdnum\Registry\Registry;
use Stdnum\Stdnum;

$scope = Scope::of(Kind::Vat, Region::EU);
$matches = Stdnum::detect('DE 135 792 460', $scope);
$best = $matches->best();
if ($best === null || $best->parsed === null) {
    echo 'Review the field and jurisdiction.', PHP_EOL;
    return;
}

echo Registry::idFor($best->id), PHP_EOL;
echo $best->parsed->compact(), PHP_EOL;
foreach ($best->corroborations as $check) {
    echo $check->value, PHP_EOL;
}
```

`Stdnum\Detection\CandidateList` is iterable and countable. `count()` gives its size, `isEmpty()` tests for no matches, `all()` returns every match in ranked order and `top()` returns the list sharing the highest score. `best()` returns one `Candidate` or `null` if the list is empty or `isAmbiguous()` is true.

A tie for first place makes a result ambiguous. So does an `everything()` scan spanning more than one jurisdiction, even with a unique highest score. Use `all()` and obtain the missing context. Class-name order within a tie is for display only. [Example of a Finnish tie](../guide/usage.md#detect-possible-types)

Each `Stdnum\Detection\Candidate` describes one structural match.

| Property or method | Meaning |
| --- | --- |
| `$id`, `$name` | Registered class name and display name. Use `Registry::idFor($candidate->id)` for the selector. |
| `$iso`, `scheme(): ?Scheme` | An `Iso` case or `null` for an international scheme. `scheme()` returns `Scheme::Global` for international matches and `null` otherwise. |
| `$kind` | Primary `Kind` for display. It cannot establish the purpose of the submitted value. |
| `$kinds`, `hasKind(Kind $kind): bool` | List of `Kind` cases applying to the match, and a membership test. A particular layout can narrow the list. A merged alias can add a purpose. |
| `$matchedFacet` | Requested `Kind` for `kind()` or `of()`, otherwise `null`. |
| `$parsed` | A `Stdnum\Contract\Detectable` object when available, otherwise `null`. Reuse it to read the canonical value without parsing again. Protect it like the original input. |
| `$broadScan` | Boolean flag for an explicit `everything()` scan, where coincidental matches are especially common. |
| `$corroborations`, `confidence(): int` | List of `Stdnum\Contract\Corroboration` cases and their count. Higher counts rank first. |

`Corroboration` distinguishes `Checksum` (`checksum`), `EmbeddedDate` (`embedded_date`), `RegionTable` (`region_table`) and `CrossField` (`cross_field`). These cases represent checking a control, validating an encoded date, finding a code in a region table and confirming consistency across fields, respectively. An embedded date can describe a record’s creation.

Format and length add no points. A zero-score candidate can still satisfy every implemented rule. The score has no probabilistic interpretation. Even a unique match cannot establish issuance, ownership, authenticity or current registration.

Detection passes the same reference to every date-aware candidate, using the current UTC time when you omit `$now`. For `cn.ric`, `kr.rrn`, `mx.curp` and `tw.tax_code`, forms that check for future births use the calendar day in the reference’s time zone. A historical or future reference can therefore change which candidates match, just as it does when you call `tryParse()` directly. Only an explicit `now` can bound a [CURP date](mx.md#mx-curp-provenance). The implicit scan clock cannot establish age.

## Checksum primitives

The classes in `Stdnum\Algorithm` provide static arithmetic methods. Use the scheme’s validator for a complete identifier with its own formatting, field constraints and check order. For an application-specific numeric payload, this example appends a Luhn check digit, then tests the completed string. It prints `123455`, `0` and `bool(true)` on separate lines.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Algorithm\Luhn;

$payload = '12345';
$complete = $payload.Luhn::checkDigit($payload);
echo $complete, PHP_EOL;
echo Luhn::checksum($complete), PHP_EOL;
var_dump(Luhn::isValid($complete));
```

| Class | Static methods |
| --- | --- |
| `Luhn`, `Verhoeff`, `Iso7064Mod11_10` | `isValid(string $digits): bool` tests the full decimal string, including the control. `checkDigit(string $payload): int` computes the final digit from the preceding decimal digits. |
| `Luhn` | `checksum(string $digits): int` returns the weighted Luhn sum modulo ten. Pass decimal digits only. |
| `Iso7064Mod97_10` | `isValid(string $value): bool` checks remainder one after decimal expansion of letters. `checkDigits(string $payload): string` produces the two-character control or an empty string on an invalid character. Use ASCII letters and digits in the scheme’s calculation order. |
| `Weighted` | `sum(string $digits, array $weights): int` returns the sum over the weighted positions. Supply a list of integer weights and at least that many leading digits. The caller applies the scheme’s modulus and any exceptional rules. |

## Legacy Romanian CNP functions

Composer autoloads the functions in `Stdnum\RO\Cnp\Functions`. Each accepts the CNP as a string and an optional `?DateTimeImmutable $now = null` for validation. For resident numbers with an ambiguous century, the date and age follow the same inference as `Cnp`.

| Function | Result |
| --- | --- |
| `isValidCnp($value, $now)` | Boolean validity. |
| `extractBirthDate($value, $now)` | Birth date as a `DateTimeImmutable`, or null for invalid input. |
| `extractGender($value, $now)` | A `Stdnum\RO\Cnp\Enum\Gender` case, or null for invalid input. |
| `calculateAge($value, $now)` | Age in whole years on the local date of `$now`, or the current UTC day when omitted. Returns null for invalid input. |
| `calculateAgeAt($value, $at, $now)` | Age in whole years on the local date of the required `DateTimeImmutable $at`. Returns zero before birth and null for input invalid at `$now`. |

This seeded fixture prints `bool(true)` and `55` on separate lines.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\RO\Cnp\Cnp;
use function Stdnum\RO\Cnp\Functions\calculateAgeAt;
use function Stdnum\RO\Cnp\Functions\isValidCnp;

$now = new DateTimeImmutable('2026-06-15 UTC');
$value = Cnp::fake(seed: 42, now: $now)->value();
var_dump(isValidCnp($value, $now));
echo calculateAgeAt($value, $now, $now), PHP_EOL;
```
