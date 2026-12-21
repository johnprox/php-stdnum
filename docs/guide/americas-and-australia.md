# Related identifiers in the Americas and Australia

Use these operations on known source types. A returned object passes the target parser. It cannot confirm assignment, enrolment or a common holder. Keep the original value when a projection drops fields. A nullable result means the requested representation is unavailable from this input. Malformed component arguments raise `InvalidArgumentException`. A well-formed component that produces an invalid complete number raises the target's usual exception.

## Business accounts and establishments

| Source | Operation and result | Contract |
| --- | --- | --- |
| [Canadian GST/HST account](../reference/ca.md#ca-gst-hst-provenance) | `toBusinessNumber(): BusinessNumber`, `referenceNumber(): string` | Read BN9 and the four digits after RT separately. The BN alone loses the account reference. |
| [Canadian BN](../reference/ca.md#ca-business-number-provenance) | `toGstHst(string $referenceNumber): GstHst` | Supply four ASCII digits, including any leading zeros. RT is fixed. No default, special treatment of 9999 or rejection of 0000. |
| Canadian BN | `toSlfiQst(): Qst` | Choose this only for the selected listed financial institution (SLFI) profile. All nine digits survive. |
| [Québec QST](../reference/ca.md#ca-qst-provenance) | `toBusinessNumber(): ?BusinessNumber` | The nine-digit layout round-trips. General TQ and specified NR accounts return `null`. |
| [Brazilian CNPJ](../reference/br.md#br-cnpj-provenance) | `withEstablishmentOrder(string $order): Cnpj` | Keep the root, supply four ASCII digits or uppercase letters and recompute both controls. Retain the old order to reverse. An all-zero result raises `InvalidCnpjException`. |

For ERP imports, compare the account prefix with the supplied BN, then retain the reference for reconstruction. The [CRA registration memorandum, §§52–54](https://www.canada.ca/en/revenue-agency/services/forms-publications/publications/2-1/required-registration.html) defines the programme fields. [Revenu Québec's SLFI note](https://www.revenuquebec.ca/en/online-services/tools/application-programming-interface-api-used-to-validate-a-qst-registration-number/) describes the exceptional nine-digit registration identical to the GST/HST number. It does not contain a federal account reference. Confirm SLFI eligibility independently.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CA\BusinessNumber;
use Stdnum\CA\GstHst;

$number = new BusinessNumber('012345678');
$account = new GstHst('012345678 RT 0007');
$consistent = $account->toBusinessNumber()->value() === $number->value();
$restored = $number->toGstHst(referenceNumber: $account->referenceNumber());
var_dump($consistent && $restored->value() === '012345678RT0007'); // bool(true)
```

For related Brazilian fixtures, [Receita Federal FAQ 14, 17, 23 and 25](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf) describes the eight-character root shared across establishments, the alphanumeric transition and the possibility of a later headquarters change. Existing numeric registrations persist. An order of 0001 alone cannot identify today's headquarters.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BR\Cnpj;

$first = new Cnpj('12.345.678/0001-95');
$second = $first->withEstablishmentOrder('000A');
echo $second->value(), PHP_EOL; // 12345678000A08
```

## Australian company and registered body numbers

The [Corporations Act, s 153(2)(b)](https://www.legislation.gov.au/C2004A00818/2025-12-19/2025-12-19/text/original/pdf/1#page=341) and [s 601DE(1)(b)(ii)](https://www.legislation.gov.au/C2004A00818/2025-12-19/2025-12-19/text/original/pdf/3#page=82) describe a specific overlap in the last nine digits of an ABN with an ACN or ARBN. The condition concerns how a registration can be displayed. It cannot select the company or body register from an ABN.

- `Abn::fromRegistrationNumber(Acn|Arbn $registrationNumber, ?string $checkDigits = null): ?Abn` constructs that matching form. The [ABR equation](../reference/au.md#au-abn-provenance) admits two decimal control pairs for some bodies. The factory returns `null` in that case unless given the pair explicitly. Supply two ASCII digits. A wrong pair raises `InvalidAbnException`.
- `$abn->toMatchingAcn(): ?Acn` and `$abn->toMatchingArbn(): ?Arbn` return candidates for a **known same-suffix assignment**. They return `null` when the nine digits fail the selected check. Both can succeed on the same text. Retain the ABN control pair to restore it exactly.
- `$abn->containsRegistrationNumber(Acn|Arbn $registrationNumber): bool` compares the nine digits in order. A mismatch rules out this particular overlap. Neither outcome decides legal identity or whether a substitution is permitted.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\AU\Abn;
use Stdnum\AU\Acn;

$acn = new Acn('000000019');
var_dump(Abn::fromRegistrationNumber($acn)); // NULL
$abn = Abn::fromRegistrationNumber($acn, checkDigits: '89');
var_dump($abn->containsRegistrationNumber($acn)); // bool(true)
var_dump($abn->toMatchingAcn()?->value() === $acn->value()); // bool(true)
```
