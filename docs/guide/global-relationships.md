# Trade, publishing and equipment identifiers

Choose a conversion from the field definition in your import or export specification. A returned object has passed its own parser. A nullable method returns `null` when the requested projection is unavailable. Invalid construction options throw `InvalidArgumentException`. These operations cannot confirm an allocation, a commercial relationship or an item's existence.

## Trade items

| Source | Operation and result | Interpretation |
| --- | --- | --- |
| `Gtin8`, `Gtin12`, `Gtin13` | `toGtin14(): Gtin14` | Pad the same key on the left with six, two or one zero for a fixed 14-position field. Retain the source width separately. |
| `Gtin14` | `toGtin8(): ?Gtin8`, `toGtin12(): ?Gtin12`, `toGtin13(): ?Gtin13` | Request the original width explicitly. All filler positions must be zero. Several widths may fit. |
| `Gtin12` | `toGtin13(): Gtin13` | A UPC-A scan with one implied zero. The product key and check digit stay the same. |
| `Gtin13` | `toGtin12(): ?Gtin12` | Undo that scanner representation only when the leading zero is present. |
| `Gtin12` | `toUpcE(): ?string` | Produce the eight printed UPC-E positions for a compressible key under the current GS1 rules. |
| UPC-E text | `Gtin12::tryFromUpcE(string $value): ?Gtin12` | Expand an ASCII zero, six decimal symbol characters and the original check digit. The expanded control must pass. Historical spellings can re-encode differently. |
| `Gtin8`, `Gtin12`, `Gtin13` | `Gtin14::forGrouping($item, int $indicator): Gtin14` | Construct a distinct fixed-measure grouping key with indicator 1–8 and a new check digit. |
| `Gtin14` | `groupingBase(): ?Gtin14` | Reconstruct the base as a zero-padded field only for indicators 1–8. Retain the indicator and the base width to round-trip. |

A distributor importing both scanner records and GS1 XML can compare the same item's digits at a fixed width. Use the scanner's symbology metadata. A printed UPC-E can also pass the GTIN-8 parser with a different meaning.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Gtin12;
use Stdnum\Global\Gtin14;
use Stdnum\Global\Gtin8;

$item = Gtin12::tryFromUpcE('01234558');
echo $item?->compact(), PHP_EOL; // 012345000058
echo $item->toUpcE(), PHP_EOL; // 01234558
var_dump($item->toGtin13()->toGtin12()->compact() === $item->compact()); // bool(true)
echo $item->toGtin14()->compact(), PHP_EOL; // 00012345000058
echo Gtin8::parse('01234558')->toGtin14()->compact(), PHP_EOL; // 00000001234558

$case = Gtin14::forGrouping($item, indicator: 1);
echo $case->compact(), PHP_EOL; // 10012345000055
var_dump($case->toGtin12()); // NULL
var_dump($case->groupingBase()?->toGtin12()?->compact() === $item->compact()); // bool(true)
```

A grouping indicator comes from the party constructing the key. It gives no quantity or packaging level. Apply the operation only to an eligible item under that grouping convention. The factory raises `InvalidArgumentException` for an indicator outside 1–8 or a restricted circulation number (RCN). GS1 tables 1-4 to 1-6 assign 02, 04, 20–29 and 0000000 in thirteen positions, 2, 4 and 000000 in twelve, and 000–099 and 200–299 in eight. Zero padding preserves these restrictions. The caller must establish that a code identifies a trade item eligible for this grouping. Coupons, refund receipts and other special uses cannot be qualified by a successful calculation. A publisher needs the applicable GS1 authorization to group books by ISBN. A grouping can reference an assortment, and healthcare packaging can retain a link to an earlier retail key. Confirm actual contents and current associations in product master data. Indicator 9 has variable-measure uses and does not encode this relationship.

**Evidence.** [GS1 General Specifications 26.0](https://ref.gs1.org/standards/genspecs/26.0.0/) §1.3.1 tables 1-8/9 and [GS1 retail guidance 1.1.0, table 4-2](https://ref.gs1.org/guidelines/2d-in-retail/1.1.0/) establish the [fixed-width representation](../reference/publications-and-products.md#global-gtin-family). Sections 5.2.2.3–4 (pp. 327–329) allow UPC-A decoding “by adding an implied leading zero to the GTIN-12” and specify UPC-E compression and table 5-7 expansion. Section 7.10 figure 7-16 accepts earlier patterns for decoding. Ordinary parsing and width conversions leave prefix allocation unchecked. For grouping, §2.1.7.2 tables 2-16/17 gives “GTIN of contained trade items (without check digit)” with indicator 1–8 and a recalculated control. See §§2.1.3.4, 2.1.7.2–3 and 2.1.10 for limits. The digit rules are **SOURCED**. The requested width and the eight-position input convention are explicit API choices.

## Books, scores and serials

| Source | Operation and result | Conditions and reverse direction |
| --- | --- | --- |
| `Isbn10` | `toIsbn13(): Isbn13` | Add 978 and recalculate the control. |
| `Isbn13` | `toIsbn10(): ?Isbn10` | Only 978 has this historical counterpart. |
| `Isbn13` | `toGtin13(): Gtin13` | Same digits. For a legacy ISBN, convert to ISBN-13 first. |
| `Gtin13` | `toIsbn13(): ?Isbn13` | 978 or 979 excluding the 9790 music range. |
| `Ismn` | `toGtin13(): Gtin13` | Same canonical 9790 digits. Use `format(IsmnFormat::Legacy)` for the older M spelling. |
| `Gtin13` | `toIsmn(): ?Ismn` | Only the 9790 music range. |
| `Issn` | `toGtin13(string $variant = '00'): Gtin13` | 977, seven ISSN body digits, two ASCII variant digits, new GS1 control. |
| `Gtin13` | `toIssn(): ?Issn`, `serialPublicationVariant(): ?string` | Only 977. Restore the MOD11 check including X. The ISSN alone loses the variant. |
| `Isbn13` | `toIsbnA(string $groupAndPublisher): Doi` | Supply the matching registration group and publisher digits together, excluding 978/979 and separators. |
| `Doi` | `toIsbn13(): ?Isbn13` | Read only ISBN-A syntax with an independently valid ISBN. Retain the prefix boundary for reconstruction. |

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Gtin13;
use Stdnum\Global\Isbn10;
use Stdnum\Global\Ismn;

$book = Isbn10::parse('0-306-40615-2')->toIsbn13();
echo $book->toGtin13()->compact(), PHP_EOL; // 9780306406157
$doi = $book->toIsbnA(groupAndPublisher: '0306');
echo $doi->compact(), PHP_EOL; // 10.978.0306/406157
var_dump($doi->toIsbn13()?->compact() === $book->compact()); // bool(true)

$score = Ismn::parse('M060115615')->toGtin13();
echo $score->toIsmn()?->compact(), PHP_EOL; // 9790060115615
var_dump($score->toIsbn13()); // NULL
$issue = Gtin13::parse('9770174736012');
echo $issue->toIssn()?->compact(), PHP_EOL; // 01747363
echo $issue->serialPublicationVariant(), PHP_EOL; // 01
var_dump($issue->toIssn()->toGtin13($issue->serialPublicationVariant())->compact() === $issue->compact()); // bool(true)
```

**Evidence.** [GS1 General Specifications 26.0, §§2.1.3.4–5 and footnote 1](https://ref.gs1.org/standards/genspecs/26.0.0/#page=84) specifies the [ISBN](../reference/publications-and-products.md#global-isbn13-provenance), [ISMN](../reference/publications-and-products.md#global-ismn-provenance) and [ISSN](../reference/publications-and-products.md#global-issn-provenance) ranges and controls. A two-digit variant is internal to the 977 key. An optional barcode add-on is a separate field. Other trade item codes can also identify publications.

The [DOI Foundation, *DOI System and the ISBN System*, 15 April 2022](https://www.doi.org/the-identifier/resources/factsheets/doi-system-and-the-isbn-system/) defines ISBN-A as “a DOI name derived from an existing ISBN”. Under *Syntax of ISBN-A*, the group plus publisher is 2–8 digits, the title enumerator at most six digits and the ISBN exactly 13 digits including the original control. Together these **SOURCED** limits require 3–8 group and publisher digits after the three-digit book prefix, leaving 1–6 title digits. See also the [ISBN element definitions](https://www.isbn-international.org/index.php/node/10). The API checks that split mechanically. Supply the actual boundary from publisher data. DOI syntax does not verify that boundary or agency registration. An ISBN can have no registered ISBN-A and other DOIs can refer to the same book.
