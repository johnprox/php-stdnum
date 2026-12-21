# Products, equipment and freight

Preserve codes as text. Leading zeros, packaging indicators and version fields can change the meaning of an identifier.

[GS1 GTIN family](#gs1-gtin-family) · [GS1 GLN and SSCC](#gs1-gln-and-sscc) · [IMEI and IMEISV](#imei-and-imeisv) · [IMO ship identification](#imo-ship-identification) · [ISO 6346 container identification](#iso-6346-container-identification)

## GS1 GTIN family

Choose the width required by the receiving field. `global.gtin8`, `global.gtin12`, `global.gtin13` and `global.gtin14` check 8, 12, 13 and 14 ASCII digits respectively, including the final GS1 MOD 10 control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Gtin12;
use Stdnum\Global\Gtin12Format;

$number = Gtin12::parse('012345000058'); // GS1 published format example.
var_dump($number->compact() === '012345000058'); // bool(true)
var_dump($number->format(Gtin12Format::Masked) === '0**********8'); // bool(true)
```

All four accept outer ASCII whitespace and preserve every leading zero. Internal spaces and other separators fail. Variable company-prefix lengths preclude a universal split into company and item. For systems requiring fourteen characters, GS1 specifies left padding with zeros.

| Original type | Original text | Fourteen-character text |
|---|---|---|
| GTIN-8 | `95200002` | `00000095200002` |
| GTIN-12 | `012345000058` | `00012345000058` |
| GTIN-13 | `9521101530001` | `09521101530001` |

Use `str_pad($number->compact(), 14, '0', STR_PAD_LEFT)` and parse the result as `Gtin14` when the receiving application needs that spelling. Trimming cannot recover significant leading digits. In a constructed GTIN-14, indicators 1–8 denote ordinary groupings, 9 has variable-measure uses, and zero can represent padding. The parser makes no packaging or quantity inference. [GTIN family sources](publications-and-products.md#global-gtin-family) · [GTIN-8](publications-and-products.md#global-gtin8-provenance) · [GTIN-12](publications-and-products.md#global-gtin12-provenance) · [GTIN-13](publications-and-products.md#global-gtin13-provenance) · [GTIN-14](publications-and-products.md#global-gtin14-provenance)

## GS1 GLN and SSCC

`global.gln` checks a 13-digit Global Location Number. `global.sscc` checks an 18-digit Serial Shipping Container Code for a logistics unit. Both require a final GS1 MOD 10 control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Gln;
use Stdnum\Global\GlnFormat;
use Stdnum\Global\Sscc;

$location = Gln::parse('9521234500018'); // GS1 structural illustration.
var_dump($location->format(GlnFormat::Masked) === '9***********8'); // bool(true)
$unit = Sscc::parse('357123450000000015'); // GS1 Denmark illustration.
var_dump(strlen($unit->compact()) === 18); // bool(true)
$synthetic = Sscc::fake(seed: 42); // Local construction; no GS1 issuance.
```

An SSCC occupies GS1 Application Identifier (AI) 00. AIs 410–417 describe GLN roles and AI 254 carries a separate physical-location extension. Bare validators expect only the code. Use the structured parser below for an AI payload. GLN and GTIN-13 can legally share a numeric value. Both can rank equally in detection. Select the location or product field by its purpose. [GLN rules](publications-and-products.md#global-gln-provenance) · [SSCC rules](publications-and-products.md#global-sscc-provenance)

### Structured element strings

`Stdnum\Gs1\ElementString` parses a sequence of AI/value pairs. Select the input representation and validation level explicitly.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Gs1\ElementString;
use Stdnum\Gs1\Representation;
use Stdnum\Gs1\Validation;

$message = ElementString::parse(
    '(01)00000095200002(10)LOT007(17)280229',
    Representation::Parenthesized,
    Validation::Qualified,
);
$scanner = $message->encode(Representation::Gs1128Scanner);
var_dump($scanner === "]C1010000009520000210LOT007\x1d17280229"); // bool(true)
$pairs = $message->elements(); // Ordered list of [string AI, string field].
$rebuilt = ElementString::fromElements($pairs, Validation::Qualified);
var_dump($rebuilt->elements() === $pairs); // bool(true)
```

| Representation | Accepted input and canonical output |
| --- | --- |
| `Parenthesized` | Adjacent `(AI)value` fields. An opening parenthesis introduces an AI. A field containing literal `(` can travel in either machine representation but cannot be encoded in this unescaped human-readable subset. A literal right parenthesis is field data where its repertoire permits it. |
| `ElementString` | Bare transmitted AI/data bytes. The separator is the actual ASCII GS byte (29). Non-predefined fields require it before a following field, even when the dictionary gives them fixed width. Terminal variable data consumes the remaining bytes. Digits in that data remain data. |
| `Gs1128Scanner` | Exact scanner identifier `]C1` followed by element-string bytes. The leading symbol FNC1 is represented by the scanner identifier. A separating FNC1 is transmitted as GS. The body has a maximum of 48 data characters including AI digits and any separators. |

The reader tolerates one optional GS after a predefined or final element. Canonical encoding emits only required separators. Order, significant zeros and permissible repetitions survive conversion. Literal `[GS]` cannot substitute for byte 29.

`Validation::Structural` checks the pinned dictionary grammar. `Validation::Qualified` also applies supported field checks and same-item exclusion and repetition rules. Of 541 recognized AIs, 537 can pass Qualified validation in this edition. Package type (7041), IBAN (8007) and the coupon grammars (8110/8112) are Structural-only. AI 8030 permits correctly placed base64url padding. Ordered pairs supplied to `fromElements()` follow the same rules.

`elements()` and `encode()` disclose the contents, which can include personal data. Debug output is redacted, JSON exposes no fields and PHP serialization is refused. Invalid input carries a typed reason and value-free message. Input, canonical element strings and requested output share the 128-byte bound. GS1-128 scanner payloads also have the 48-character capacity. [GS1 editions, supported checks and privacy](publications-and-products.md#gs1-element-strings)

## IMEI and IMEISV

`global.imei` checks the fifteen-digit decimal IMEI display form. `global.imeisv` checks a sixteen-digit IMEISV with a software version. Supply the two-digit software version explicitly when converting from IMEI.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Imei;
use Stdnum\Global\ImeiFormat;
use Stdnum\Global\Imeisv;

$imei = Imei::parse('260531793113837'); // ETSI Annex B worked example.
var_dump($imei->getTypeAllocationCode() === '26053179'); // bool(true)
var_dump($imei->getSerialNumber() === '311383'); // bool(true)
var_dump($imei->getCheckDigit() === '7'); // bool(true)
var_dump($imei->format(ImeiFormat::Masked) === '***************'); // bool(true)
// Caller supplies the SVN; it is not inferred.
$software = $imei->toImeisv('00');
var_dump($software->toImei()->value() === $imei->value()); // bool(true)
// Constructed structural example.
$reserved = Imeisv::parse('2605317931138399');
var_dump($reserved->isSoftwareVersionReserved()); // bool(true)
$synthetic = Imeisv::fake(seed: 42); // Local test data, no GSMA allocation.
```

IMEI contains eight Type Allocation Code digits, six serial digits and a Luhn control. IMEISV uses the same first fourteen digits followed by a two-digit software version, with no check digit. The parser preserves the reserved `99` and exposes `isSoftwareVersionReserved()`. Converting back to IMEI computes the display control.

Before 2003 the first eight places combined a six-digit Type Approval Code and a two-digit Final Assembly Code. The getter returns those eight positions without inferring an allocation or device manufacturer. RFC 7254's spare-zero IMEI URN and separate SVN parameter use a different representation. [IMEI structure and history](international.md#global-imei-provenance) · [IMEISV version policy](international.md#global-imeisv-provenance)

### Mobile Equipment Identifier

`global.meid` (`Stdnum\Global\Meid`) validates the separate TIA equipment identifier. Fourteen uppercase hexadecimal positions form the body. The parser accepts the qualified decimal-only multimode ranges, two-field decimal rendering and RFC 8464 URN. It verifies an optional printed control in the appropriate radix and removes it from canonical text. String conversion and JSON return canonical text. Select the masked format for display. `compact()` discloses the field. MEID is validator-only. [MEID ranges and privacy](international.md#global-meid-provenance)

For an already parsed MEID, `$meid->urnManufacturerCode()` returns the first eight hexadecimal positions and `$meid->urnSerialNumber()` returns the last six. These URN fields retain leading zeros. A segmented allocation uses a 9/5 split, so the URN split cannot identify a manufacturer. Keep these fields out of logs.

## IMO ship identification

`global.imo` checks six ship-number digits and a decimal control. It accepts an optional case-insensitive IMO label and ASCII spaces before the digits, plus outer ASCII whitespace. It returns bare digits.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Imo;
use Stdnum\Global\ImoFormat;

// Revenue's worked arithmetic illustration
$ship = Imo::parse('IMO7654329');
echo $ship->value(), PHP_EOL; // '7654329'
echo $ship->getBody(), PHP_EOL; // '765432'
echo $ship->getCheckDigit(), PHP_EOL; // '9'
echo $ship->format(ImoFormat::Printed), PHP_EOL; // 'IMO 7654329'
echo $ship->format(ImoFormat::Masked), PHP_EOL; // '*******'
// local test construction, never issued by this call
$synthetic = Imo::fake(seed: 42);
```

The control is `(7a + 6b + 5c + 4d + 3e + 2f) mod 10`. Irish Revenue's example gives 139, hence control 9. The issuer publications do not supply the equation and print `IMO8712345`, whose weighted sum of 128 would require 8. The implementation grades the equation CORROBORATED and applies it to that illustration too. [Irish Revenue BR7040, version 3.09, p. 34](https://www.revenue.ie/ga/online-services/support/software-developers/documents/ais/cci/business-rules-conditions.pdf) · [IMO Resolution A.1215(34)](https://wwwcdn.imo.org/localresources/en/KnowledgeCentre/IndexofIMOResolutions/AssemblyDocuments/A.1215%2834%29.pdf)

A.1215(34), adopted in December 2025, and Circular Letter 5096 of February 2026 specify the seven-digit ship number. An eight-digit extension requires a separately established start date. A checksum-valid leading-zero or all-zero body is accepted structurally. [IMO ship number sources and scope](international.md#global-imo-provenance)

## ISO 6346 container identification

`global.iso6346` checks three uppercase owner letters, category U/J/Z, six serial digits and a final check digit. Compact and complete 4–6–1 horizontal presentations are supported. The latter requires one or more ASCII spaces before the serial and exactly one before the control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Iso6346;
use Stdnum\Global\Iso6346Format;

$container = Iso6346::parse('ABZU 001234 3'); // Published ISO illustration.
var_dump($container->value() === 'ABZU0012343'); // bool(true)
var_dump($container->getOwnerCode() === 'ABZ'); // bool(true)
var_dump($container->getEquipmentCategory() === 'U'); // bool(true)
var_dump($container->getSerialNumber() === '001234'); // bool(true)
var_dump($container->getCheckDigit() === '3'); // bool(true)
var_dump($container->format(Iso6346Format::Masked) === '***********'); // bool(true)
$synthetic = Iso6346::fake(seed: 42); // Local structural test data.
```

U denotes a freight container, J detachable container-related equipment and Z a trailer or chassis. The encoded owner prefix has a different register from a banking BIC. An SSCC identifies a logistics unit under GS1. A structural parse cannot resolve an actual owner.

The check uses letter values A=10 to Z=38, skipping multiples of eleven, and positional weights 1 through 512 in powers of two. Remainders 0 and 10 both produce control 0. Historical guidance recommends avoiding the latter when allocating serials. [ISO 6346 format, controls and source editions](international.md#global-iso6346-provenance)
