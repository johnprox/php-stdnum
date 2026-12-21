# Birth dates, civil age and personal requirements

Use `PersonalRequirements` to check whether an identifier agrees with facts you already have. For example, a form can compare a date entered separately with the date encoded in a Polish PESEL. A match establishes consistency only. It cannot verify a person's identity, gender, residency or entitlement.

[See all 30 supported selectors](../reference/api.md#comparing-personal-fields). Seventeen types can supply a birth date and 27 can supply an encoded sex marker, with 14 supporting both. Individual layouts can leave a reading unavailable. Each example uses synthetic data and runs separately after [installation](compatibility.md).

## Read a birth date and calculate age

Parse using the intended validation day. Pass a reference day to `CivilAge::years()` to calculate completed years. These two clocks can differ. Here the birthday falls the day after the assessment.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\CivilAge;

$at = new DateTimeImmutable('2026-03-01 Europe/Warsaw');
$code = Pesel::parse('06230260140', now: $at);
echo $code->encodedBirthDate()->format('Y-m-d'), PHP_EOL; // 2006-03-02
echo CivilAge::years($code, $at), PHP_EOL; // 19
echo CivilAge::years($code, $at->modify('+1 day')), PHP_EOL; // 20
```

A complete [PESEL](../reference/pl.md#pl-pesel-provenance) birth date is a civil date carried at midnight UTC. Format it directly. Converting that instant to a timezone west of UTC can display the previous day. The reference uses its own local day. A 29 February birthday advances on 1 March in a common year under the library convention. Age is `null` before birth or without a definitive date.

## Combine a known date, age limits and an encoded sex marker

Supply only the conditions your application needs. The minimum and maximum ages are inclusive. Date equality compares the year, month and day in each date's own timezone. Read the sex marker as a code defined by the register. It can be historical and provides no evidence of someone's current gender.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;

$day = new DateTimeImmutable('2026-03-01 UTC');
$number = Pesel::parse('06230260140', now: $day);
echo $number->encodedSex()->name, PHP_EOL; // Female

$check = new PersonalRequirements(
    at: $day,
    minAge: 18,
    maxAge: 19,
    birthDate: new DateTimeImmutable('2006-03-02 UTC'),
    sex: EncodedSex::Female,
);
var_dump($check->failure($number)); // NULL

$older = new PersonalRequirements(at: $day, minAge: 20);
echo $older->failure($number)?->value, PHP_EOL; // requirement_mismatch
```

Construct a new policy for each moving assessment date. `reference()` returns the original comparison day. Empty policies, negative ages and inverted bounds throw `InvalidArgumentException`. Handle a [failed parse](usage.md#handle-invalid-input) before attempting a comparison.

| Result of `failure()` | Meaning | Possible next step |
| --- | --- | --- |
| `null` | Every requested comparison succeeded | Continue the form |
| `RequirementFailure::Mismatch` | A known difference, even if a separate field is missing | Ask the submitter to check the entries |
| `RequirementFailure::Unavailable` | The identifier cannot settle the request | Use another source of evidence |

## Handle an ambiguous century

A complete Belgian RRN can admit two historical years. A minimum age can hold for both dates even though no exact age is available. If the dates disagree about the whole condition, the comparison is unavailable.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BE\Rrn;
use Stdnum\Semantic\CivilAge;
use Stdnum\Semantic\PersonalRequirements;

$at = new DateTimeImmutable('2026-03-01 UTC');
$number = Rrn::fake(birthDate: new DateTimeImmutable('1984-02-29 UTC'), seed: 42, now: $at);
foreach ($number->birthDateCandidates() as $date) {
    echo $date->format('Y-m-d'), PHP_EOL; // 1984-02-29 then 1884-02-29
}
var_dump(CivilAge::years($number, $at)); // NULL

$adult = new PersonalRequirements($at, minAge: 18);
$band = new PersonalRequirements($at, minAge: 18, maxAge: 65);
$young = new PersonalRequirements($at, maxAge: 30);
var_dump($adult->failure($number)); // NULL
echo $band->failure($number)?->value, PHP_EOL; // requirement_unavailable
echo $young->failure($number)?->value, PHP_EOL; // requirement_mismatch
```

Only [Belgian RRN](../reference/be.md#be-rrn-provenance) and [BIS](../reference/be.md#be-bis-provenance) implement `EncodesBirthDateCandidates`. An empty list cannot establish the date. A BIS creation date has a different meaning. Never choose the first candidate by default. For a [Romanian CNP](../reference/ro.md#ro-cnp-provenance), an inferred century can give a compatibility date through `getBirthDate()` while `encodedBirthDate()` and shared civil age remain unavailable.

A CNP in category 7 or 8 has its own `getBirthDateCandidates()` helper. The shared policy does not use it. A [Mexican CURP](../reference/mx.md#mx-curp-provenance) with a digit at position 17 also lacks a unique encoded birth date. In either case a date or age test alone returns `Unavailable`, even if you could deduce the same minimum age result for every plausible century. Ask for independent evidence when you need a decision. [Compare with an unambiguous CNP](recipes.md#check-a-romanian-cnp).

## Localize a comparison failure

For the [South African identity number](../reference/za.md#za-idnr-provenance), the six date digits omit the century. A known sex marker can still establish a mismatch. Branch on the typed outcome and pass its string value to the presenter.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Localization\ValidationMessages;
use Stdnum\Semantic\EncodedSex;
use Stdnum\Semantic\PersonalRequirements;
use Stdnum\ZA\Idnr;

$at = new DateTimeImmutable('2026-03-01 UTC');
$number = Idnr::fake(seed: 42, now: $at, sex: EncodedSex::Female);
$messages = new ValidationMessages('fr');
foreach ([EncodedSex::Female, EncodedSex::Male] as $expected) {
    $policy = new PersonalRequirements($at, minAge: 18, sex: $expected);
    $failure = $policy->failure($number);
    if ($failure !== null) {
        echo $messages->message($failure->value), PHP_EOL;
    }
}
// L’identifiant ne contient pas assez d’informations pour vérifier si la condition est remplie.
// L’identifiant ne respecte pas la condition requise.
```

Keep the input, expected fields and actual readings out of public errors. Protect the policy object itself, including framework metadata and serialized copies. [Application overrides](localization.md#application-overrides) · [Serialization and privacy](serialization.md)

## Generate an age-constrained fixture

A fixed day, seed and age window create a reproducible boundary test for the same package version. PESEL's native generator takes its own `Sex` enum. The shared policy uses `EncodedSex`.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Pesel\Enum\Sex;
use Stdnum\PL\Pesel\Pesel;
use Stdnum\Semantic\CivilAge;

$at = new DateTimeImmutable('2026-03-01 UTC');
$fixture = Pesel::fake(sex: Sex::Female, minAge: 18, maxAge: 18, seed: 7, now: $at);
echo CivilAge::years($fixture, $at), PHP_EOL; // 18
echo $fixture->encodedSex()->name, PHP_EOL; // Female
```

Supplying an explicit birth date overrides age-based **generation** after validating the bounds. A **comparison** requires every requested condition to hold. Check the [13 generators with age bounds](generation.md#dates-and-type-specific-options) and [accepted sex arguments](generation.md#encoded-sex-options) before reusing this test with another type. Keep fixtures offline. They can coincide with issued numbers.

## Apply a requirement in a form

Both [Laravel's object rule](../integrations/laravel.md#personal-requirements-in-a-form-request) and [Symfony's generic constraint](../integrations/symfony.md#compare-encoded-fields) report a violation for either failure after structural validation. Set a presence rule for missing inputs. Use an application clock for moving dates and [rebuild Symfony metadata on upgrade and rollback](../integrations/symfony.md#cached-constraints). Persistence through [Doctrine](../integrations/doctrine.md#read-derived-fields-after-hydration) or Eloquent does not apply the comparison automatically.
