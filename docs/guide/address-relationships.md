# Postal areas, delivery points and historical passport numbers

## Postal routing

Each operation returns an object of the same national type. Projecting an extended code discards its suffix. Keep that suffix if you need to restore the complete address. A `with…` method supplies or replaces the suffix on a new object. Pass exactly the ASCII digits shown, including zeros. An invalid argument raises `InvalidArgumentException`. None of these operations checks assignment or deliverability.

| Field | Projection | Construction | Scope |
| --- | --- | --- | --- |
| [`mn.postcode`](../reference/mn.md#mn-postcode-provenance) | `toZone(): Postcode` | `withBuilding($buildingCode): Postcode` | Five-digit zone and four building digits |
| [`lb.postcode`](../reference/lb.md#lb-postcode-qualification) | `toZone(): Postcode` | `withExtension($extension): Postcode` | September 2004 four-digit zone and four-digit extension |
| [`ps.postcode`](../reference/ps.md#ps-postcode-provenance) | `toArea(): Postcode` | `withDeliveryPoint($deliveryPoint): Postcode` | P plus three area digits and four delivery-point digits |
| [`np.postal_code`](../reference/np.md#np-postal-code-provenance) | `toLocalLevel(): ?PostalCode` | `withFederalWard($wardCode): PostalCode` | Federal five-digit local level and two ward digits, 01–99 |

For example, a shipping import can compare the declared area with the area encoded in a longer code. The comparison cannot verify the recipient or street.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\LB\Postcode as LebanesePostcode;
use Stdnum\MN\Postcode as MongolianPostcode;
use Stdnum\PS\Postcode as PalestinianPostcode;

$zone = new MongolianPostcode('15160');
$building = new MongolianPostcode('15160-0065');
var_dump($building->toZone()->value() === $zone->value()); // bool(true)
var_dump($zone->withBuilding('0065')->value() === $building->value()); // bool(true)

$historical = new LebanesePostcode('1107 2810');
echo $historical->toZone()->value(), PHP_EOL; // 1107
echo $historical->withExtension('0001')->value(), PHP_EOL; // 11070001

$area = new PalestinianPostcode('P610');
$point = $area->withDeliveryPoint('0154');
echo $point->value(), PHP_EOL; // P6100154
echo $point->toArea()->value(), PHP_EOL; // P610
```

- **Mongolia.** The [Communications Regulatory Commission, unified postal code](https://crc.gov.mn/shuudan/suudangiin-negdsen-kod-xaiagzuulalt-2) defines the nine-digit “Шуудангийн нэгдсэн код” by adding four digits to the zoning code. The [UPU organizational address](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mngEn.pdf) illustrates both groups.
- **Lebanon.** The [September 2004 UPU/LibanPost sheet, archived 31 January 2012](https://web.archive.org/web/20120131080013id_/http://www.upu.int/fileadmin/documentsFiles/activities/addressingUnit/lbnEn.pdf) gives the “Postcode” as “4 digits, or 8 digits” and shows the building extension separately from the box number. This **PARTIAL** historical profile makes no claim about current nationwide use. The [2018 sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/lbnEn.pdf) omits these codes.
- **Palestine.** [Instructions No. 1 of 2022, articles 4–5](https://mjr.ogb.gov.ps/Decrees/ViewText/32052) allow both area and facility postcodes. The [UPU, May 2025](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pseEn.pdf) illustrates the four additional digits in the postal administration address.

### Nepalese editions

The [federal table, Taplejung](https://giwmscdnone.gov.np/media/pages/files/UPU%20Postal%20Code%20English_rotated_s8zdbyq.pdf) pairs “Code (Local Level)” with “Code (Local Level, Including Ward Office)”. A seven-digit value projects onto its first five digits. Five digits starting with 6 or 7 already indicate the federal profile. The [older post-office system](https://giwmscdnone.gov.np/media/app/public/348/posts/1719338915_57.pdf) uses first digits 1–5. On five digits in that shared range, `toLocalLevel()` returns `null`, even when re-reading a projected code. Canonical text does not retain edition metadata.

Call `withFederalWard()` only when the local level is independently known to be federal. This supplies the missing context. There is no conversion from an old post office to a federal locality. Current ward counts remain unchecked.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\NP\PostalCode;

$level = new PostalCode('10106');
var_dump($level->toLocalLevel()); // NULL

// The import identifies this row as a federal local level.
$ward = $level->withFederalWard('01');
echo $ward->value(), PHP_EOL; // 1010601
var_dump($ward->toLocalLevel()?->value() === $level->value()); // bool(true)
```
