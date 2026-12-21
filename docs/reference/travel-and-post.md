# Passports and postal routing

For a passport, select the issuing jurisdiction or supply both machine-readable lines. For an address, select the postal system that serves the destination.

[National passport numbers](#national-passport-numbers) · [TD3 passport machine-readable zones](#td3-passport-machine-readable-zones) · [International postal codes](#international-postal-codes)

## National passport numbers

Use the issuing country's selector, for example `us.passport`. Each profile covers specific document families. All preserve significant letters and zeros. Accepted spelling depends on the issuer and period. For example, the historical Lao P series permits one printed space after the P.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\US\Passport;
use Stdnum\US\PassportFormat;

$passport = Passport::parse('A00000000'); // Constructed structural example
echo $passport->value(), PHP_EOL; // Explicit sensitive disclosure
echo $passport->compact(), PHP_EOL; // Same exact text
// Explicit sensitive disclosure
echo $passport->format(PassportFormat::Raw), PHP_EOL;
echo $passport->format(PassportFormat::Masked), PHP_EOL; // '*********'
echo json_encode($passport), PHP_EOL; // '"A00000000"'

var_dump(Passport::check('A00000000')); // NULL: local structure passes
var_dump(Passport::tryParse('a00000000')); // NULL
$sample = Passport::fake(seed: 42); // Synthetic structure
```

String conversion, JSON, native PHP serialization and raw formatting expose the complete number. Select the mask for display. Library exceptions redact the input. Protect any raw strings returned to the application. A structurally plausible serial can belong to a real passport and provides no evidence of document authenticity, holder identity or travel eligibility. [US passport families](us.md#us-passport-provenance) · [Romanian passport families](ro.md#ro-passport-qualification) · [Disclosure and storage](../guide/serialization.md)

## TD3 passport machine-readable zones

`Stdnum\TravelDocument\Td3` reads a full two-line ICAO passport MRZ. It checks the supported fields, date patterns and all five controls. This standalone parser is outside the identifier registry, native generation and framework adapters.

### Parse two exact lines

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\TravelDocument\Td3;

// ICAO's fictional Utopia specimen, Part 4 Appendix B Figure B-1.
$passport = Td3::parse(
    'PPUTOERIKSSON<<ANNA<MARIA<<<<<<<<<<<<<<<<<<<',
    'L898902C36UTO7408122F3404159ZE184226B<<<<<16',
);
echo $passport->getIssuingAuthority(), PHP_EOL; // UTO
```

Supply exactly 44 ASCII MRZ characters per argument without line endings. No whitespace or OCR correction is applied. The constructor and `parse()` throw a typed `Td3\InvalidTd3Exception`. Use `tryParse()`, `isValid()` or `check()` for a nullable object, boolean or first `InvalidTd3Reason`.

### Explicit field access

| Method | Returned source representation |
| --- | --- |
| `getDocumentCode()` | Two-character code, including historical filler. |
| `hasHarmonizedDocumentCode()` | Whether the code is one of the nine harmonized codes; no issuance-date compliance inference. |
| `getIssuingAuthority()` | Three-character issuing-state/organization field. |
| `getNameField()` | All 39 name positions, preserving fillers and possible truncation. |
| `getDocumentNumberField()` | All nine MRZ passport-number positions. |
| `getDocumentNumber()` | MRZ number with trailing filler padding removed; internal fillers and zeros retained. |
| `getNationality()` | Three-character nationality field. |
| `getSex()` | Exact `M`, `F` or `<` field. |
| `getOptionalData()` | All 14 optional positions, without assuming a national personal-number scheme. |
| `getBirthDate()`, `getExpiryDate()` | `Td3\MrzDate`, preserving the six source characters. |
| `rawLines()` | Both complete original lines, including their controls. |

Every getter discloses source data. Names can be truncated and code fields can refer to historical lists. A lexical field alone cannot establish a full legal name or the validity of an issuing authority or nationality.

### Dates and historical codes

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\TravelDocument\Td3;

// ICAO's fictional Utopia specimen, Part 4 Appendix B Figure B-1.
$passport = Td3::parse(
    'PPUTOERIKSSON<<ANNA<MARIA<<<<<<<<<<<<<<<<<<<',
    'L898902C36UTO7408122F3404159ZE184226B<<<<<16',
);

$birth = $passport->getBirthDate();
$sourceDate = $birth->value(); // Explicit sensitive disclosure: '740812'.
$precision = $birth->precision(); // DatePrecision::Complete.
echo $sourceDate, ' ', $precision->name, PHP_EOL; // 740812 Complete
```

`DatePrecision` distinguishes Complete, Partial and Unknown. Unknown birth positions retain `<`. A pattern must admit a Gregorian completion. A complete two-digit year still has no inferred century. Age, future birth and expiry status require external context. Expiry fillers are outside the supported representation.

Historical `P<` and P-plus-uppercase-letter document codes remain parseable. The 2026/2028 issuance changes and 2038 expiry limit require external issuance or full-date context. [ICAO TD3 editions, transition dates and unsupported long numbers](travel.md#icao-td3-mrz)

### Safe defaults

JSON yields `{}`. Debug and export views conceal source text, string conversion is unavailable and native PHP serialization is refused. The class provides neither OCR nor chip verification. It cannot verify national number allocation or whether a passport remains valid for travel.

## International postal codes

Select the country's postal system when checking an address. `Kind::PostalRouting` searches routing identifiers across systems. A short digit string can match several countries or unrelated fields. Store canonical text with leading zeros and use the country-specific separated form for labels. Assignment, locality and delivery require an address directory or operator confirmation. [Postal routing rules](routes.md#postal-routing) · [Territorial coverage and forwarding arrangements](postal-coverage.md)
