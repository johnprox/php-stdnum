# National registration and tax identifiers

The register and field name determine which selector to use. A taxpayer, a business and a VAT registration can have different identifiers in the same jurisdiction. Check the [conversion guide](../guide/relationships.md) for supported directions and any extra fields you need.

[Czech IČO](#czech-ičo) · [Estonian Registrikood](#estonian-registrikood) · [Finnish Business ID (Y-tunnus)](#finnish-business-id-y-tunnus) · [Indian GSTIN structural envelope](#indian-gstin-structural-envelope) · [Indian Permanent Account Number](#indian-permanent-account-number) · [Mexican RFC](#mexican-rfc) · [Polish REGON](#polish-regon) · [Slovenian matična številka](#slovenian-matična-številka) · [Swedish organisation numbers](#swedish-organisation-numbers) · [EORI](#eori)

## Czech IČO

`cz.ico` identifies Czech organisations with eight ASCII digits. Leading zeros survive. Use `hasValidChecksum()` to examine the ordinary ADDO control separately.

```php
<?php

require __DIR__.'/vendor/autoload.php';

$ico = Stdnum\CZ\Ico::parse('47117061'); // government worked example
var_dump($ico->hasValidChecksum()); // bool(true): ordinary ADDO control
$synthetic = Stdnum\CZ\Ico::fake(seed: 42); // '64861520'
```

The ROS documentation includes historical assignments that fail the ordinary checksum. The parser therefore accepts an eight-digit mismatch and detection supplies no checksum evidence. The generator constructs the ordinary ADDO subset. A mismatch alone cannot identify a historical assignment. [IČO sources and exceptions](cz.md#cz-ico-provenance)

## Estonian Registrikood

`ee.registrikood` accepts eight ASCII digits, apart from outer ASCII whitespace. Its native string and JSON output retain all eight positions.

```php
<?php

require __DIR__.'/vendor/autoload.php';

// structural example only
$code = Stdnum\EE\Registrikood::parse('00000000');
echo $code->getCode(), PHP_EOL; // '00000000'
```

The generator samples 0 through 99,999,999 and pads to eight digits. Issuer checksum, allocation rules and historical exceptions remain unverified. The §59 7-3-1 equation applies to a separate fiscal register. [Estonian business register field](ee.md#ee-registrikood-provenance)

## Finnish Business ID (Y-tunnus)

`fi.ytunnus` checks seven body digits and a MOD 11 digit. Use the compact eight digits or printed 7-1 form with optional outer ASCII whitespace. A body with weighted remainder 1 has no usable control. [Finnish Business ID sources](fi.md#fi-ytunnus-provenance)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\FI\Ytunnus;
use Stdnum\FI\YtunnusFormat;

$id = Ytunnus::parse('1234567-1'); // PRH's illustrative example
echo $id->compact(), PHP_EOL; // '12345671'
echo $id->format(YtunnusFormat::Separated), PHP_EOL; // '1234567-1'
echo $id->format(YtunnusFormat::Masked), PHP_EOL; // '********'
echo $id->getBody(), PHP_EOL; // '1234567'
echo $id->getCheckDigit(), PHP_EOL; // '1'
$synthetic = Ytunnus::fake(seed: 42); // '60110340'
```

The same digits can satisfy Finnish VAT arithmetic. Choose the business or VAT type according to the receiving field. Prefixes, EDI addresses, sub-accounting extensions and unpadded historical forms fall outside the business ID parser.

## Indian GSTIN structural envelope

`in.gstin` checks fifteen ASCII alphanumeric positions with a two-digit state field. It accepts ASCII lowercase and outer ASCII whitespace. The national-identifier and check-character getters return the submitted components. The parser can accept a malformed embedded PAN or TAN and an incorrect final control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\IN\Gstin;
use Stdnum\IN\GstinFormat;

$gstin = Gstin::parse('22AAAAA0000A1Z5'); // official field illustration
echo $gstin->getStateCode(), PHP_EOL; // 22
echo $gstin->getNationalIdentifier(), PHP_EOL; // AAAAA0000A, opaque text
echo $gstin->getEntityCode(), PHP_EOL; // 1Z
echo $gstin->getCheckCharacter(), PHP_EOL; // 5, not locally checked
echo $gstin->format(GstinFormat::Masked), PHP_EOL; // ***************
```

The generator constructs one ordinary state-22 company-PAN profile with entity `1Z` and the documented receiver control. The broader validator covers other registration classes. Recognized year/country/serial UIN and ONP structures return `UnsupportedIdentifierClass`. [GSTIN, UIN and receiver controls](in.md#in-gstin-provenance)

## Indian Permanent Account Number

`in.pan` checks ten characters, the holder-status letter and a serial in `0001`–`9999`. The issuer calculates the final letter but its equation remains unqualified. ASCII lowercase and outer ASCII whitespace are accepted.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\IN\Pan;
use Stdnum\IN\PanFormat;

$pan = Pan::parse('AAAPA0001A'); // synthetic structural example
echo $pan->value(), PHP_EOL; // AAAPA0001A
echo $pan->getSeries(), PHP_EOL; // AAA
echo $pan->getHolderTypeCode(), PHP_EOL; // P
echo $pan->getNameInitial(), PHP_EOL; // A
echo $pan->getSerial(), PHP_EOL; // 0001
echo $pan->getControlCharacter(), PHP_EOL; // A, not locally calculated
echo $pan->format(PanFormat::Masked), PHP_EOL; // **********
```

The generator constructs a company profile with holder type `C`, a synthetic name initial `A`, an in-range serial and a lexical final letter. Default native text and JSON disclose the full identifier. [Permanent Account Number rules](in.md#in-pan-provenance)

## Mexican RFC

`mx.rfc` checks the SAT's 12- or 13-character field. The initial 3 or 4 positions allow uppercase letters, Ñ or &. The six date digits admit months 01–12 and days 01–31. The final three characters are the homoclave, whose last position must be a digit or A. Only surrounding ASCII whitespace is trimmed.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\MX\Rfc;
use Stdnum\MX\RfcFormat;

// SAT's published legal-entity structure illustration, without registration proof.
$rfc = Rfc::parse('EXT990101NI4');
echo $rfc->getNameCode(), PHP_EOL; // 'EXT'
echo $rfc->getDateCode(), PHP_EOL; // '990101'
// 'NI4' (the complete three-character suffix)
echo $rfc->getHomoclave(), PHP_EOL;
// '4', without arithmetic validation
echo $rfc->getCheckCharacter(), PHP_EOL;
var_dump($rfc->isGeneric()); // bool(false)
echo $rfc->format(RfcFormat::Masked), PHP_EOL; // '************'
var_dump(Rfc::parse('XAXX010101000')->isGeneric()); // bool(true)
```

Component ranges can admit impossible calendar dates. The two-digit year supplies no century. This parser does not verify a derived homoclave or an arithmetic control. The generator follows the dated corporate procedure for LUNA COBRE SUR and five incorporation dates from 15 to 19 October 2005.

`isGeneric()` distinguishes four literal keys. `XAXX010101000` applies to the documented unknown-RFC/general-public CFDI context and `XEXX010101000` to foreign unregistered recipients. `EXT990101NI1` and `EXTF900101NI1` serve the documented foreign legal-entity and individual shareholder or associate contexts. Transaction eligibility requires separate evidence. [RFC structure, generic keys and historical generation](mx.md#mx-rfc-provenance)

## Polish REGON

`pl.regon` checks a nine-digit entity or fourteen-digit local-unit number, including the complete embedded entity control. Supply bare digits with optional outer ASCII whitespace. Both objects preserve leading zeros.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\PL\Regon;
use Stdnum\PL\RegonFormat;

$entity = Regon::parse('123456785'); // independently constructed example
$unit = Regon::parse('12345678512347');
echo $unit->getParentRegon(), PHP_EOL; // '123456785'
echo $unit->getLocalUnit(), PHP_EOL; // '1234'; null for an entity
echo $unit->getCheckDigit(), PHP_EOL; // '7'
echo $unit->format(RegonFormat::Masked), PHP_EOL; // '**************'

$sampleEntity = Regon::fake(seed: 42); // synthetic entity structure
// synthetic local-unit structure
$sampleUnit = Regon::fake(localUnit: true, seed: 42);
```

Some storage systems append five zeros to an entity number. Every fourteen-digit input is checked as a local-unit number, including an envelope that happens to pass both controls. Its components establish neither location nor legal form. [REGON fields and controls](pl.md#pl-regon-provenance)

## Slovenian matična številka

`si.maticna` combines a seven-digit entity number and a three-position unit reference. Seven-digit entity shorthand gains `000`. Uppercase and lowercase ASCII unit letters normalize to uppercase.

```php
<?php

require __DIR__.'/vendor/autoload.php';

// synthetic arithmetic example
$entity = Stdnum\SI\Maticna::parse('0000019');
echo $entity->compact(), PHP_EOL; // '0000019000'
echo $entity->getEntityNumber(), PHP_EOL; // '0000019'
echo $entity->getUnitReference(), PHP_EOL; // '000'
$unit = Stdnum\SI\Maticna::parse('0000019A01');
echo $unit->compact(), PHP_EOL; // '0000019A01', distinct from the entity
$synthetic = Stdnum\SI\Maticna::fake(seed: 42); // '2684284000'
```

Under the ordinary PRS formation, the six body digits use MOD 11 weights 7 to 2. Remainder 1 maps to control 0. A body with remainder 0 has no valid control. A letter plus two digits in the unit reference is a broad structural allowance. Some registered principals and units fall outside this checksum profile. The historical allocation method for each such number and the coverage of non-ASCII unit letters remain uncertain. [Slovenian registration number](si.md#si-maticna-provenance)

## Swedish organisation numbers

`se.orgnr` validates ten digits, a third digit in 2–9 and the Luhn control. It accepts a compact number, the 6-4 hyphen form and the separately documented `16`-prefixed storage form. A prefix cannot establish legal form. [Swedish organisationsnummer](se.md#se-orgnr-provenance)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\SE\Orgnr;
use Stdnum\SE\OrgnrFormat;

$number = Orgnr::parse('002000-0006'); // synthetic structure
echo $number->value(), PHP_EOL; // '0020000006'
echo $number->getBody(), PHP_EOL; // '002000000'
echo $number->getCheckDigit(), PHP_EOL; // '6'
echo $number->format(OrgnrFormat::Separated), PHP_EOL; // '002000-0006'
echo $number->format(OrgnrFormat::Long), PHP_EOL; // '160020000006'
echo $number->format(OrgnrFormat::Masked), PHP_EOL; // '**********'

$synthetic = Orgnr::fake(seed: 42);
```

## EORI

`eu.eori` checks the EU customs envelope and the UK `GB` and `XI` fields. The 27 EU issuing prefixes take 1–15 ASCII graphic characters (hex 21–7E). The prefix is uppercased and outer ASCII whitespace trimmed. The national body preserves case, punctuation and zeros.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Eori;
use Stdnum\EU\EoriFormat;

$number = Eori::parse('GB123456789000'); // HMRC illustration
echo $number->compact(), PHP_EOL; // GB123456789000
echo $number->format(EoriFormat::Masked), PHP_EOL; // GB************
echo Eori::check('EL123')?->name, PHP_EOL; // InvalidComponent: EORI uses GR
// synthetic 12-digit lexical subset
$sample = Eori::fake(prefix: 'XI', seed: 42);
```

GB and XI take 12–15 decimal digits. HMRC's checker specifies 12 or 15, while another publication admits the interval. The parser accepts the interval. Generation supports only the 12-digit GB and XI subset and defaults to GB. GB is a UK registration and XI has a separate Northern Ireland/EU context.

Revenue and HMRC's EORI-or-TCUIN technical fields allow a broader alphabet than the Commission's alphanumeric description. Finnish Customs illustrates `FI1234567-8`. Other accepted punctuation can produce false positives. Romanian EORI can contain fiscal, CNP, foreign or TIR components under Order 1760/2023, Article 12. Article 17's information-system IDs can overlap in shape. French SIREN, SIRET and foreign-person branches also differ. Historical HA/GD have no qualified grammar here. Use the competent register for status and movement eligibility. [EORI sources and national scope](eu.md#eu-eori-provenance)
