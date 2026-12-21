# Using identifiers

Choose the identifier for the field you received. Search the inventory by country, local name, abbreviation or purpose. For example, a historical ISBN field takes `Stdnum\Global\Isbn10` in PHP and the selector `global.isbn10` in a framework rule. An ISBN-13 field has its own class and selector. [Identifier inventory](../../IDENTIFIERS.md) · [Rules by jurisdiction and subject](../reference/README.md)

Run the PHP examples separately after [installation](compatibility.md).

## Parse and format a known type

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;
use Stdnum\Global\Isbn10Format;

$book = Isbn10::parse('0-395-36341-1');
echo $book->compact(), PHP_EOL; // 0395363411
echo $book->format(Isbn10Format::Masked), PHP_EOL; // 0********1
```

Pass a string so leading zeros survive. The scalar byte budget is 128 bytes before any trimming or normalization. Above it, the reason is `input_too_large`. Each type defines its input spelling, permitted separators and formats. An ISBN accepts separators, checks its control digit and preserves the leading zero. The mask is for display. Keep the original value or authorized canonical text when the field must round-trip. [Presentation and serialization](serialization.md)

## Read an encoded field

The [inventory](../../IDENTIFIERS.md) marks types with semantic methods. See [component extraction](components.md) for a registry lookup and worked examples. Check the identifier guide for the applicable period, variants and any missing fields. A code can describe a registration office without identifying its current holder.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FI\Hetu;
use Stdnum\Semantic\CivilAge;

$at = new DateTimeImmutable('2026-06-15 Europe/Helsinki');
$code = Hetu::fake(seed: 42, now: $at);
$birthDate = $code->encodedBirthDate();
$years = CivilAge::years($code, $at);
echo $birthDate?->format('Y-m-d'), PHP_EOL; // 1936-02-15
echo $years, PHP_EOL; // 90
```

An artificial HETU requires explicit opt-in when parsing and gives null for both readings. [Compare dates, ages and encoded sex](../reference/api.md#comparing-personal-fields) · [Constrain generated dates](generation.md)

### Account and registration fields

Keep codes as strings when joining on them. In this synthetic Czech account, padding gives a stable value and discards the original display width.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CZ\BankAccount;
use Stdnum\SG\Uen;

$account = BankAccount::parse('27/0071');
$bank = $account->paymentSystemCode(); // '0071'
$main = $account->mainAccountNumber(); // '0000000027'

$entity = Uen::fake(seed: 42); // Synthetic business UEN.
$layout = $entity->variant(); // UenVariant::Business
$year = $entity->yearDigits(); // null on the business layout
$typeCode = $entity->entityTypeCode(); // only on the other-entity layout
echo $bank, ' ', $main, PHP_EOL; // 0071 0000000027
echo $layout->name, PHP_EOL; // Business
var_dump($year, $typeCode); // NULL, NULL
```

See [Czech payment accounts](../reference/cz.md#cz-bank-account-provenance) and [Singapore UEN](../reference/sg.md#sg-uen-provenance) for field widths and the limits of classification. No directory lookup runs.

### Handle uncertain readings

Belgian RRN permits more than one historical date interpretation. Retain the candidates as alternatives when no unique date exists. A syntactically valid value can also have no complete candidate.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BE\Rrn;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\Semantic\RequirementFailure;

$day = new DateTimeImmutable('2026-03-01 Europe/Brussels');
$rrn = Rrn::fake(birthDate: new DateTimeImmutable('1984-02-29 UTC'), sex: 'female', seed: 42, now: $day);
$alternatives = $rrn->encodedBirthDate() === null ? $rrn->birthDateCandidates() : [];
$policy = new PersonalRequirements($day, minAge: 18, maxAge: 30, sex: EncodedSex::Female);
$outcome = match ($policy->failure($rrn)) {
    null => 'matches',
    RequirementFailure::Mismatch => 'different',
    RequirementFailure::Unavailable => 'insufficient information',
};
echo $outcome, PHP_EOL; // different
```

Here both possible ages exceed 30, so the outcome is `different`. [Compare an age range that splits the candidates](personal-requirements.md#handle-an-ambiguous-century). If only the date is uncertain, a known sex mismatch still gives `Mismatch`. Never choose the first candidate to force an age result. Keep raw values and candidate dates out of error messages.

## Handle invalid input

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\GenericInvalidReason;
use Stdnum\Global\Isbn10;

$input = '0-395-36341-2';
var_dump(Isbn10::tryParse($input)); // NULL
var_dump(Isbn10::isValid($input)); // bool(false)
$reason = Isbn10::check($input);
var_dump($reason === GenericInvalidReason::InvalidChecksum); // bool(true)
```

`parse()` and the constructor throw a type-specific `Stdnum\InvalidNumberException` subclass on invalid input. Its `$reason` identifies the first failing check. Prefer `check()` when an import or form needs that reason without an exception. Some types distinguish failures such as an impossible date or a defunct administrative code. A missing required data file is an installation error and propagates through the nullable and boolean APIs too. [API contracts](../reference/api.md)

For a localized error, assign `$reason = Isbn10::check($input)`. If the result is non-null, pass it to `(new Stdnum\Localization\ValidationMessages('ro'))->message($reason)`. See [localized validation messages](localization.md) for a complete example and application overrides.

## Import identifiers from a CSV

A publisher supplies a headerless `titles.csv` with two fields per record, the catalogue key and an ISBN-10. That schema selects `global.isbn10` even if another identifier could accept the same digits. Keep both columns as text from the first read through the database insert. The first ISBN below is the worked example in RFC 3187. The second changes its check digit. [ISBN example in RFC 3187](https://www.rfc-editor.org/rfc/rfc3187.html)

```csv
BK-001,0-395-36341-1
BK-002,0-395-36341-2
```

Save the two lines as `titles.csv` in the working directory. This example uses `pdo_sqlite` with an in-memory database. Replace the setup with your existing PDO connection and tables for persistent storage.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\InvalidIsbn10Exception;
use Stdnum\Global\Isbn10;

$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE titles (catalogue_key TEXT, isbn10 TEXT)');
$db->exec('CREATE TABLE import_errors (record_number INTEGER, reason TEXT)');

$stream = fopen('titles.csv', 'rb');
$save = $db->prepare('INSERT INTO titles (catalogue_key, isbn10) VALUES (?, ?)');
$reject = $db->prepare('INSERT INTO import_errors (record_number, reason) VALUES (?, ?)');
$record = 0;
while (($fields = fgetcsv($stream, escape: '')) !== false) {
    ++$record;
    if (count($fields) !== 2) {
        $reject->execute([$record, 'wrong_column_count']);
        continue;
    }

    [$key, $input] = $fields;
    try {
        $isbn = Isbn10::parse($input);
    } catch (InvalidIsbn10Exception $failure) {
        $reject->execute([$record, $failure->reason->value]);
        continue;
    }

    $save->execute([$key, $isbn->compact()]);
}
fclose($stream);

// 0395363411
echo $db->query('SELECT isbn10 FROM titles')->fetchColumn(), PHP_EOL;
// invalid_checksum
echo $db->query('SELECT reason FROM import_errors')->fetchColumn(), PHP_EOL;
```

The first row stores the ten-character string `0395363411`. The second records `invalid_checksum` for record 2. A record number and reason let an operator locate a rejected row in the controlled source file without copying an identifier into logs. If a spreadsheet has already converted a field to a number, request the original text. Padding to an assumed width can produce a different identifier. [Doctrine string storage](../integrations/doctrine.md)

## Detect possible types

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Detection\Scope;
use Stdnum\Stdnum;

$matches = Stdnum::detect('0-395-36341-1', Scope::global());
$best = $matches->best();
echo $best?->id, PHP_EOL; // Stdnum\Global\Isbn10
```

Choose `Scope::country()`, `region()`, `kind()` or `of(kind, region)` to narrow the field. Use `Scope::global()` for international schemes. `Scope::everything()` scans every type and can match unrelated jurisdictions. Candidates expose the class in `id`, their supported purposes in `kinds`, and the successful structural checks in `corroborations`. `all()` lists every match and `top()` lists those with the highest score. A shared top score, or a broad scan spanning multiple jurisdictions, leaves `best()` null. Use the field's context to resolve ambiguous results.

When both views of the same official number match, the detector can return the personal identifier with the VAT facet. This applies to Spanish DNI, Czech RČ, Bulgarian EGN and Latvian personal code. A VAT-only scope can return the VAT class itself. For a legacy Finnish field whose meaning is unknown, restrict detection to Finland. This synthetic input ties between Finnish VAT and Business ID. Queue the field mapping for review before choosing a storage column.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Detection\Scope;
use Stdnum\Iso;
use Stdnum\Stdnum;

$matches = Stdnum::detect('30000001', Scope::country(Iso::FI));
if ($matches->isAmbiguous()) {
    $classes = array_column($matches->top(), 'id');
    echo 'Review field mapping: ', implode(', ', $classes), PHP_EOL;
}
```

The example prints `Review field mapping: Stdnum\FI\Vat, Stdnum\FI\Ytunnus`. Offline checks establish the rules a value satisfies. For a question about current cross-border EU VAT registration, use the separate verification client. [Online verification](online-verification.md)

For batch imports, use the column schema to choose a validator when possible. The release benchmark measures the same input through direct validation and three detection scopes. [Warm operation costs](performance.md#warm-operations)
