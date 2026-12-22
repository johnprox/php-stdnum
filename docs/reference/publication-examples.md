# Publications, contributors and works

Use the field on the publication or catalogue record. Some schemes share check-digit arithmetic, even when they identify different things.

[International Standard Book Numbers](#international-standard-book-numbers) · [International Standard Music Numbers](#international-standard-music-numbers) · [International Standard Serial Numbers](#international-standard-serial-numbers) · [Digital object identifier](#digital-object-identifier) · [International Standard Identifier for Libraries and Related Organizations](#international-standard-identifier-for-libraries-and-related-organizations) · [Open Researcher and Contributor ID](#open-researcher-and-contributor-id) · [International Standard Name Identifier](#international-standard-name-identifier) · [ISAN and V-ISAN](#isan-and-v-isan) · [International Standard Recording Code](#international-standard-recording-code) · [International Standard Musical Work Code](#international-standard-musical-work-code)

## International Standard Book Numbers

Choose the class that matches the width of the catalogue field. Both use the [shared validation methods](api.md#validation).

| Selector | Class | Exception from `parse()` |
| --- | --- | --- |
| `global.isbn10` | `Stdnum\Global\Isbn10` | `Stdnum\Global\InvalidIsbn10Exception` |
| `global.isbn13` | `Stdnum\Global\Isbn13` | `Stdnum\Global\InvalidIsbn13Exception` |

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isbn10;
use Stdnum\Global\Isbn13;

$old = Isbn10::parse('0-395-36341-1'); // RFC 3187 agency illustration.
var_dump($old->compact() === '0395363411'); // bool(true)
$current = $old->toIsbn13(); // Recalculates the MOD10 control.
var_dump($current->compact() === '9780395363416'); // bool(true)
var_dump($current->toIsbn10()->compact() === '0395363411'); // bool(true)
var_dump(Isbn13::parse('9798000000007')->toIsbn10() === null); // bool(true). Synthetic arithmetic example.
```

Each class provides `fake(?int $seed = null, ?DateTimeImmutable $now = null)`. ISBN-10 generates a group-0 body and its historical control. ISBN-13 generates a 978-0 body and its decimal control. Neither uses the clock or looks up publisher allocations.

`Stdnum\Global\Isbn10Format` and `Stdnum\Global\Isbn13Format` each provide `Raw` (default) and `Masked`. Compact output removes accepted separators. ISBN-10 preserves leading zeros and uppercases a terminal x. Display hyphenation requires the official group and publisher ranges.

ISBN-13 accepts the book prefixes 978 and 979, excluding the 9790 music-number range. Only a 978 ISBN has a mathematical ISBN-10 counterpart. ISBN-13 can also match GTIN-13. Select the expected field explicitly. [ISBN-10 rules](publications-and-products.md#global-isbn10-provenance) · [ISBN-13 rules and range-data limitations](publications-and-products.md#global-isbn13-provenance)

## International Standard Music Numbers

`global.ismn` identifies editions of notated music, including separately available scores and parts. The legacy M form and current 9790 form yield the same canonical music number.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Ismn;
use Stdnum\Global\IsmnFormat;

$number = Ismn::parse('ISMN M-2306-7118-7'); // Agency illustration.
var_dump($number->compact() === '9790230671187'); // bool(true)
var_dump($number->format(IsmnFormat::Separated) === '979-0-2306-7118-7'); // bool(true)
var_dump($number->format(IsmnFormat::Legacy) === 'M230671187'); // bool(true)
var_dump($number->toGtin13()->compact() === '9790230671187'); // bool(true)
```

The first digit of the eight-digit body selects the registrant and item widths.

| First digit | Registrant digits | Item digits |
|---|---|---|
| 0 | 3 | 5 |
| 1–3 | 4 | 4 |
| 4–6 | 5 | 3 |
| 7–8 | 6 | 2 |
| 9 | 7 | 1 |

Modern ISMN also satisfies GTIN-13. `toGtin13()` returns the identical digits as a GTIN object. Detection can report both types. The ISBN-13 parser excludes this 9790 range. [ISMN formats and sources](publications-and-products.md#global-ismn-provenance)

## International Standard Serial Numbers

`global.issn` identifies a continuing resource in a particular medium. It accepts compact text or a 4-4 hyphen form, optionally preceded by `ISSN `. Outer ASCII whitespace and final lowercase x are tolerated.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Issn;
use Stdnum\Global\IssnFormat;

$issn = Issn::parse('ISSN 0317-8471'); // Official manual illustration.
var_dump($issn->compact() === '03178471'); // bool(true)
var_dump($issn->format(IssnFormat::Separated) === '0317-8471'); // bool(true)
var_dump($issn->toGtin13()->compact() === '9770317847001'); // bool(true)
```

`toGtin13($variant)` replaces the ISSN check character with a two-digit variant, adds prefix 977 and computes a GS1 control. The default `00` is the normal title variant. Other pairs require publisher context. On a 977 GTIN-13, call `toIssn()` to recover the ISSN and `serialPublicationVariant()` to read the two digits separately. Keep both to reconstruct the retail code.

ISSN-L links media versions by designation. ISSN-H groups successive related titles and has a reserved block beginning with 9. The native ISSN parser accepts checksum-valid leading-9 values. The package does not assign linking or historical clusters. [ISSN controls, cluster limits and generation](publications-and-products.md#global-issn-provenance)

## Digital object identifier

`global.doi` checks a DOI® name as bare UTF-8 or an exact `https://doi.org/` URL. It preserves the suffix and can encode it for that proxy. DOI is a registered trademark of the DOI Foundation.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Doi;
use Stdnum\Global\DoiFormat;

// The DOI Foundation's published encoding illustration.
$id = Doi::parse('https://doi.org/10.1000/456%23789');
echo $id->compact(), PHP_EOL; // 10.1000/456#789
echo $id->getPrefix(), PHP_EOL; // 10.1000
echo $id->getSuffix(), PHP_EOL; // 456#789
// https://doi.org/10.1000/456%23789
echo $id->format(DoiFormat::Uri), PHP_EOL;
// Fully redacted, one '*' per UTF-8 byte.
echo $id->format(DoiFormat::Masked), PHP_EOL;
$sample = Doi::fake(seed: 42); // Local lexical test specimen only.
```

The numeric directory indicator can have dot-separated registrant components. Directory 10 requires at least one. The first literal slash separates the prefix from a nonempty suffix. Later slashes, punctuation and spaces can be suffix data. Canonicalization folds ASCII letters to lowercase only. Allowed Unicode 17.0 graphic characters retain their exact code points, including significant trailing spaces and distinct composed or decomposed forms.

The URI decoder processes escapes once. `%2F` in a URI represents a suffix slash, `%252F` represents literal `%2F`, and bare-name `%2F` is literal text. Plus remains plus. The proxy parser requires an unescaped numeric prefix. It refuses malformed escapes, raw suffix slashes, query or fragment syntax, foreign hosts, ports and unsupported wrappers. Browsers can normalize dot segments even when the library can round-trip them.

The 128-byte bound applies to original input before decoding. Some names can encode into URLs longer than that bound. The URI output preserves the full content, and reparsing it then returns `InputRejection::TooLarge`. Local parsing and formatting perform no resolution or assignment lookup. [DOI Foundation handbook, Unicode and representation limits](publications-and-products.md#global-doi-provenance)

## International Standard Identifier for Libraries and Related Organizations

`global.isil` (`Stdnum\Global\Isil`) identifies a library, museum, archive, related organization or unit. A hyphen separates an allocating prefix and a unit. The country-prefix form uses two letters. Non-country prefixes use one, three or four ASCII alphanumeric characters. Unit strings may contain ASCII letters, digits, slash, hyphen or colon.

Parse bare text or the uppercase display marker `ISIL `. The prefix is uppercased and every unit character, including letter case, is preserved. The ordinary envelope admits eleven unit positions and sixteen characters overall. The Korean national profile also admits fourteen decimal unit positions. The generator draws a serial from 001–999 for its extended Korean public-library area-011 profile. [ISIL scope, registration authority and Korean profile](publications-and-products.md#global-isil-provenance)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isil;

$unit = Isil::parse('ISIL kr-011001');
echo $unit->prefix(), PHP_EOL; // KR
echo $unit->unitIdentifier(), PHP_EOL; // 011001
echo $unit->koreanOrganizationTypeCode(), PHP_EOL; // 0
echo $unit->koreanAreaCode(), PHP_EOL; // 11
echo $unit->koreanSerialNumber(), PHP_EOL; // 001
```

The three Korean fields return `null` outside the six- and fourteen-digit Korean layouts. Keep these codes as strings.

## Open Researcher and Contributor ID

`global.orcid` identifies a researcher record. Parse the official grouped or URI representation and explicitly select `OrcidFormat::Uri` when you need the full URI.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Orcid;
use Stdnum\Global\OrcidFormat;

// ORCID's official checksum illustration, not an authentication observation.
$id = Orcid::parse('https://orcid.org/0000-0002-1694-233X');
echo $id->compact(), PHP_EOL; // 000000021694233X
echo $id->format(OrcidFormat::Separated), PHP_EOL; // 0000-0002-1694-233X
// https://orcid.org/0000-0002-1694-233X
echo $id->format(OrcidFormat::Uri), PHP_EOL;
echo $id->format(OrcidFormat::Masked), PHP_EOL; // 0**************X
$test = Orcid::fake(seed: 42); // Local structural test data only.
```

ORCID recommends the full HTTPS URI for storage and display. Generic Eloquent and Doctrine fields retain canonical compact text. Use an application string field when the stored spelling must be a URI. Parsing cannot authenticate the record holder or grant OAuth authorization. [ORCID display guidance](https://info.orcid.org/documentation/integration-guide/orcid-id-display-guidelines/) · [ORCID rules and scope](publications-and-products.md#global-orcid-provenance)

## International Standard Name Identifier

`global.isni` identifies public identities, which may represent individuals, organisations, groups or fictional characters. It accepts compact text or four space-separated blocks, optionally preceded by `ISNI `. Outer ASCII whitespace and a final lowercase x are tolerated.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isni;
use Stdnum\Global\IsniFormat;

// ISO's arithmetic illustration, not a verified assignment.
$number = Isni::parse('ISNI 1422 4586 3573 0476');
echo $number->compact(), PHP_EOL; // 1422458635730476
echo $number->format(IsniFormat::Separated), PHP_EOL; // 1422 4586 3573 0476
// ISNI 1422 4586 3573 0476
echo $number->format(IsniFormat::Printed), PHP_EOL;
echo $number->format(IsniFormat::Masked), PHP_EOL; // 1**************6
$test = Isni::fake(seed: 42); // Local structural construction only.
```

ISNI and ORCID share arithmetic but govern different identities, authorities and URI forms. The API excludes ORCID hyphenation and URI input, cross-registry conversions and automatic range exclusions. One party can have several public identities. Registry metadata reuse requires separate rights. [ISNI allocation and representation](publications-and-products.md#global-isni-provenance)

## ISAN and V-ISAN

`global.isan` identifies an audiovisual work. `global.visan` identifies a version using the checked work code, eight additional hex positions and a second control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\{Isan, IsanFormat, Visan, VisanVersionKind};

// Official structural illustrations; no assignment claim.
$work = Isan::parse('ISAN B159-D8FA-0124-0000-K');
echo $work->compact(), PHP_EOL; // B159D8FA01240000K
// ISAN B159-D8FA-0124-0000-K
echo $work->format(IsanFormat::Printed), PHP_EOL;
$version = Visan::parse('ISAN 0000-0000-3A8D-0000-Z-0000-0000-6');
var_dump($version->getVersionKind() === VisanVersionKind::None); // bool(true)
echo $version->getIsan()->compact(), PHP_EOL; // 000000003A8D0000Z

$synthetic = Visan::fake(seed: 42); // local test string, never registration
```

ISAN has twelve hex root positions and four episode/part positions, followed by an ISO 7064 MOD 37,36 control. Zero episode means no episode. The version control covers all 24 hex positions, excluding the first control character. Both controls can contain letters beyond F.

| Version | Kind | Interpretation |
| --- | --- | --- |
| `00000000` | None | ISAN without a version |
| `00000001`–`EFFFFFFF` | Public | Public numerical range, without proving registration |
| `F0000000`–`FFFFFFFF` | Private | Internal private numerical range |

ISO 15706-2:2023 §4.6 requires an externally encountered private version to be treated as no version. The parser preserves its digits for the creating organization. Use `getIsan()` for the external interpretation. A version segment cannot identify a work on its own. [ISAN sources](publications-and-products.md#global-isan-provenance) · [V-ISAN sources](publications-and-products.md#global-visan-provenance)

## International Standard Recording Code

`global.isrc` identifies a sound or music video recording. Its five-character prefix, two reference-year digits and five designation digits form a twelve-character identifier without a checksum. The code accepts compact or exact 2-3-2-5 grouping, optionally preceded by `ISRC `.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Isrc;
use Stdnum\Global\IsrcFormat;

// Constructed structural example; USAAA is not verified as allocated.
$code = Isrc::parse('ISRC US-AAA-20-00000');
echo $code->compact(), PHP_EOL; // USAAA2000000
echo $code->format(IsrcFormat::Separated), PHP_EOL; // US-AAA-20-00000
echo $code->format(IsrcFormat::Masked), PHP_EOL; // U**********0
$sample = Isrc::fake(seed: 42); // bounded local test construction
```

Current reference-year digits refer to the assignment year modulo 100. Earlier standards used the recording year. The code alone cannot establish the century, recording or release date, owner's nationality or recording location. Designation `00000` is structurally permitted. [ISRC source editions and recording scope](publications-and-products.md#global-isrc-provenance)

## International Standard Musical Work Code

`global.iswc` identifies a musical work. The ordinary form is T, nine work digits and one decimal control. ISO 15707:2022, edition 2, specifies positive work numbers from `000000001` to `999999999`. Use compact, exact dotted or `T-body9-control` text. The optional `ISWC ` label is uppercase.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iswc;
use Stdnum\Global\IswcFormat;

// Official structural illustration; no registered-work assertion.
$code = Iswc::parse('ISWC T-034.524.680-1');
echo $code->compact(), PHP_EOL; // T0345246801
echo $code->workIdentifier(), PHP_EOL; // 034524680
echo $code->checkDigit(), PHP_EOL; // 1
echo $code->format(IswcFormat::Separated), PHP_EOL; // T-034.524.680-1
echo $code->format(IswcFormat::Printed), PHP_EOL; // ISWC T-034.524.680-1
echo $code->format(IswcFormat::Masked), PHP_EOL; // T*********1
$sample = Iswc::fake(seed: 42); // local structural construction
```

The control completes a multiple of 10 after adding 1 to the sum of the nine digits weighted 1 to 9 from the left. Body `034524680` gives 178, then 179 with the prefix contribution, so the control is 1. The published preview stops before Annex B. The exact equation is graded CORROBORATED. A work code supplies no automatic mapping to a recording, edition or contributor. [ISWC sources and arithmetic](publications-and-products.md#global-iswc-provenance)
