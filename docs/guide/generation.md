# Generate test identifiers

Call the type's native `fake()` method for a fixture you can pass directly to your application. No FakerPHP installation is required.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;

$book = Isbn10::fake(seed: 42);
echo $book->compact(), PHP_EOL; // 064861526X
```

Without an explicit seed, each native call obtains a random starting seed. Within a package version the same seed, type options and reference clock reproduce the same value across supported PHP runtimes.

For [coherent fixtures](relationships.md#coherent-fixtures), generate one source and construct the related record using explicit additional fields. Independent seeds cannot assert a relationship.

## Reproduce a failed fixture

Pin the package to the version that produced the fixture (for example, `composer require php-stdnum/php-stdnum:0.5.0` to replay a v0.5.0 fixture). Commit the application's `composer.lock` and use `composer install` when replaying the test. A later package version can produce a different value from the same seed.

Record the selector, native options, seed and, for date-dependent generators, the reference date **with its timezone** alongside the failed assertion. The same instant can fall on different civil dates in different timezones. These two fixtures can be recreated independently of the order in which the tests run.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iban;
use Stdnum\RO\Cnp\Cnp;

$seed = 42;
$now = new DateTimeImmutable('2026-06-15T00:00:00+00:00');
$iban = Iban::fake(country: 'RO', seed: $seed);
$cnp = Cnp::fake(seed: $seed, now: $now);

echo $iban->compact(), PHP_EOL; // RO82PLWR6I9MVH8VQB7IOL0G
echo $cnp->compact(), PHP_EOL; // 2700925426704
```

With the [FakerPHP provider](../integrations/fakerphp.md) registered, `$faker->stdnumIdentifier('ro.cnp', seed: $seed, now: $now)` reproduces the CNP above. The formatter accepts the selector, seed and reference time. Choose the native IBAN method to specify Romania, since the provider uses the native default country (Germany). For a validator-only selector such as `ch.ahv`, the provider raises `InvalidArgumentException`. Use the issuer’s worked check-digit example for a positive fixture. [Swiss AHV](../reference/ch.md#ch-ahv-provenance)

## Dates and type-specific options

Romanian CNP supports `gender`, `minAge`, `maxAge`, `birthDate`, `county` and `foreignResident`. Polish PESEL supports `sex`, `minAge`, `maxAge` and `birthDate`. Both default to ages 0 through 100. An explicit `birthDate` takes precedence over age-based date selection. Supplied age bounds must still be ordered and nonnegative. Impossible date requests raise `InvalidArgumentException` before the generator draws a value. [Romanian identifiers](../reference/ro.md) · [Polish identifiers](../reference/pl.md)

For an explicit CNP county of `'47'` or `'48'`, choose a birth date or an age window that allows a birth through 3 August 1979. The requested date must also parse back exactly at the supplied reference. For county 47, the validator accepts later dates and a foreign-resident category can resolve to a more recent century. [CNP fixture compatibility](../reference/ro.md#migrating-county-code-handling-from-v010)

To select the encoded sex on a [South African identity number](../reference/za.md#za-idnr-provenance), pass the enum to the native generator. This narrows the sequence draw. The date field omits the century, so this generator has no age option.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Semantic\EncodedSex;
use Stdnum\ZA\Idnr;

$number = Idnr::fake(seed: 42, now: new DateTimeImmutable('2026-03-01 UTC'), sex: EncodedSex::Female);
var_dump($number->encodedSex() === EncodedSex::Female); // bool(true)
```

### Explicit birth dates

All 13 generators with age bounds also accept `birthDate`. Another nine accept a birth date without age bounds. Use the date range and calendar rules for the selected type. The presence of an input option does not guarantee that the identifier encodes a full, unambiguous date.

| Options on `fake()` | Selectors |
| --- | --- |
| `birthDate`, `minAge` and `maxAge` | `be.bis`, `be.rrn`, `bg.egn`, `cn.ric`, `cz.rc`, `dk.cpr`, `ee.isikukood`, `fi.hetu`, `hu.adoazonosito`, `lt.asmens_kodas`, `pl.pesel`, `ro.cnp`, `sk.rc` |
| `birthDate` only among these three options | `at.vnr`, `cz.vat`, `fr.nir`, `gr.amka`, `it.codice_fiscale`, `lu.matricule`, `se.personnummer`, `se.samordningsnummer`, `si.emso` |

### Encoded sex options

Use the native method’s named argument. The same spelling does not imply the same PHP type. Omitting the argument retains the generator’s existing distribution and draw order.

| Selectors | Argument | Accepted non-null values |
| --- | --- | --- |
| `be.bis`, `be.rrn`, `bg.egn`, `cz.rc`, `cz.vat`, `dk.cpr`, `fi.hetu`, `fr.nir`, `it.codice_fiscale`, `lt.asmens_kodas`, `se.personnummer`, `se.samordningsnummer`, `si.emso`, `sk.rc` | `sex` | Strings `'male'` or `'female'` |
| `cn.ric`, `ee.isikukood`, `za.idnr` | `sex` | `Stdnum\Semantic\EncodedSex` |
| `pl.pesel` | `sex` | `Stdnum\PL\Pesel\Enum\Sex` |
| `ro.cnp` | `gender` | `Stdnum\RO\Cnp\Enum\Gender` |

For Czech VAT, personnummer and samordningsnummer the optional sex draw precedes the optional date draw. A supplied value skips its draw. The resulting serial or suffix is then selected. These options constrain a synthetic encoding. They do not describe the identity of a person.

### Optional age bounds

`be.bis`, `be.rrn`, `bg.egn`, `cn.ric`, `cz.rc`, `dk.cpr`, `ee.isikukood`, `fi.hetu`, `hu.adoazonosito`, `lt.asmens_kodas` and `sk.rc` append nullable integer `minAge` and `maxAge` to their native signatures.
Omit both to keep the original sampling range and draw order. Supplying either activates an inclusive completed-year window with a missing lower bound of 0 or upper bound of 100.
The window intersects each scheme's supported dates. The BIS and RRN age draws require the unambiguous 2000–2099 branch. The EGN age draw excludes years before 1900 because that band leaves the century uncertain.
An explicit date takes precedence after validation of the bounds, even if its age falls outside them. Use a separate comparison when you must enforce both. A 29 February anniversary falls on 1 March in a common year.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FI\Hetu;
use Stdnum\Semantic\CivilAge;

$at = new DateTimeImmutable('2026-03-01 UTC');
$code = Hetu::fake(sex: 'female', seed: 42, now: $at, minAge: 24, maxAge: 24);
var_dump(CivilAge::years($code, $at) === 24); // bool(true)
```

For a boundary test that checks the generated reading, see [generate an age-constrained fixture](personal-requirements.md#generate-an-age-constrained-fixture).

## What a fixture guarantees

The generation catalogue identifies which selectors implement `Stdnum\Contract\Fakeable` and the construction domain for each. Some generators construct only the field's spelling. Others enforce documented components or compute specific check digits. A published specimen pool has its own permitted use, such as the four Visa Acceptance sandbox numbers selected for the payment card generator. Validator-only types offer no `fake()` method. [Generation by identifier](../reference/faker-quality.md#registered-generation-domains)

Generated values can repeat and can coincide with issued identifiers. Generating one establishes neither uniqueness nor a holder's identity, allocation, registration or nonassignment. OIB and NIP, for example, can identify natural persons as well as other entities. Keep synthetic test data out of live issuer and verification services.

For FakerPHP formatters and Laravel factories, register the optional provider. For the seed-width, call-order and clock contracts behind reproducible fixtures, see the architecture guide. [FakerPHP](../integrations/fakerphp.md) · [Deterministic generation and time](../development/architecture.md#deterministic-generation-and-time)
