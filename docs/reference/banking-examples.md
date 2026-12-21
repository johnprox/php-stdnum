# Bank accounts and payment references

Choose the scheme specified by the payment field. Account identifiers, card numbers and payment references have different controls.

[International banking identifiers](#international-banking-identifiers) · [Payment card PAN](#payment-card-pan) · [Argentina CBU](#argentina-cbu) · [Argentina CVU](#argentina-cvu) · [Mexican CLABE](#mexican-clabe) · [US ABA Routing Transit Number](#us-aba-routing-transit-number) · [Belgian OGM/VCS](#belgian-ogmvcs) · [Swiss QR Reference](#swiss-qr-reference) · [RF Creditor Reference](#rf-creditor-reference)

## International banking identifiers

Choose `global.iban` for an international bank account number and `global.bic` for a business identifier code. Both belong to the global scheme. Their embedded country codes describe components of the identifier.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Bic;
use Stdnum\Global\Iban;
use Stdnum\Global\IbanFormat;

// Independently constructed illustration; no account/assignment claim.
$iban = Iban::parse('DE44000000010000000001');
echo $iban->compact(), PHP_EOL; // Every significant zero is retained.
// Standard print groups of four.
echo $iban->format(IbanFormat::Separated), PHP_EOL;
$bic = Bic::parse('ABCDBE22'); // ISO TC68 fictional MyBank SA example.
```

IBAN checks the international MOD 97-10 control and the national lengths and BBAN patterns in SWIFT Registry 103 (17 September 2026). Its 89 profiles span 15–33 characters and include Kosovo (`XK`). Compact and standard four-character print groups accept ASCII case folding and outer ASCII whitespace. Domestic checks and account allocation require separate evidence. [IBAN rules, editions and historical Brazilian profile](banking-and-securities.md#global-iban-provenance)

BIC accepts general ISO 9362:2022 eight- or eleven-character identifiers, including numeric party prefixes, suffixes `0` and `1`, and the optional branch `XXX`. Input width is preserved. BIC has no checksum. Acceptance of former country codes is UNSOURCED because the registration authority's complete retention decisions are unavailable. [BIC components and country policy](banking-and-securities.md#global-bic-provenance)

Both generators support uppercase `DE` (the default) and `RO`. The IBAN generator constructs the national format and international controls. The BIC generator constructs an eight-character lexical profile with a four-letter party prefix. [Generation domains](faker-quality.md#registered-generation-domains)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\Bic;
use Stdnum\Global\Iban;

$ibanTest = Iban::fake(country: 'RO', seed: 42);
$bicTest = Bic::fake(seed: 42);
echo $ibanTest->compact(), PHP_EOL; // RO82PLWR6I9MVH8VQB7IOL0G
echo $bicTest->compact(), PHP_EOL; // PLWRDE6I
```

## Payment card PAN

`global.payment_card_pan` accepts 10–19 bare ASCII digits and checks Luhn MOD 10. String conversion and JSON expose the full value. Select the last-four mask for display.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\PaymentCardPan;
use Stdnum\Global\PaymentCardPanFormat;

// Official sandbox specimen only
$pan = PaymentCardPan::parse('4111111111111111');
// '************1111'
echo $pan->format(PaymentCardPanFormat::Masked), PHP_EOL;
var_dump((string) $pan === $pan->compact()); // bool(true)
var_dump(json_decode(json_encode($pan)) === $pan->compact()); // bool(true)
// One of four specimens selected by this generator
$test = PaymentCardPan::fake(seed: 42);

// Full disclosure: transfer only through an application-controlled boundary.
$canonical = $pan->compact();
// value() and format(PaymentCardPanFormat::Raw) also disclose the complete PAN.
```

The current structure has an eight-digit issuer identification number (IIN), 1–10 account digits and a check digit. Existing six-digit IINs have no single migration date. The parser accepts both within the supported width and makes no issuer or brand inference. Historical eight- and nine-digit PANs are outside its scope. The native generator selects only four published Visa Acceptance sandbox numbers. It provides no live payment or nonassignment guarantee. [IIN registration](https://www.ansi.org/about/roles/registration-program/iin) · [Visa Acceptance sandbox specimens](https://developer.visaacceptance.com/hello-world/testing-guide.html)

Display masking keeps the original data. Use application-controlled storage and explicitly select this type when handling PANs. Broader detection can also return ordinary numeric identifiers whose default output reveals the whole value. The library provides no encryption, payment authorization or PCI compliance assessment. [PAN source, Annex B limits and privacy](banking-and-securities.md#global-payment-card-pan-provenance) · [PCI SSC on masking](https://www.pcisecuritystandards.org/faqs/1146/) · [Display and storage controls](https://www.pcisecuritystandards.org/faqs/1492/)

## Argentina CBU

`ar.cbu` identifies the Argentine bank account field. Its 22 bare ASCII digits contain an institution (3 digits), branch (4), first control, account identification (13) and second control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\AR\Cbu;
use Stdnum\AR\CbuFormat;

// BCRA's published illustrative CBU, without an account-status assertion.
$number = Cbu::parse('0110138202011100377664');
echo $number->getInstitutionCode(), PHP_EOL; // '011'
echo $number->getBranchCode(), PHP_EOL; // '0138'
echo $number->getAccountIdentification(), PHP_EOL; // '0201110037766'
echo $number->getFirstCheckDigit(), PHP_EOL; // '2'
echo $number->getSecondCheckDigit(), PHP_EOL; // '4'
echo $number->format(CbuFormat::Masked), PHP_EOL; // 22 asterisks
$synthetic = Cbu::fake(seed: 42);
```

BCRA uses repeating 9, 7, 1, 3 weights aligned from the right in both blocks. The reserved `000` institution prefix identifies CVU and fails the CBU component check. Other institution and branch codes are checked structurally. Account existence and transfer eligibility require the bank's records. [CBU field and controls](ar.md#ar-cbu-provenance)

## Argentina CVU

`ar.cvu` identifies the Argentine virtual payment account field. Its 22 bare ASCII digits contain the `000` marker, four payment-service-provider digits and a control, then a reserved `0`, twelve customer-reference digits and a second control.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\AR\Cvu;
use Stdnum\AR\CvuFormat;

// Independently constructed zero bodies and controls; no allocation is asserted.
$number = Cvu::parse('0000000000000000000000');
echo $number->getPspCode(), PHP_EOL; // '0000'
echo $number->getCustomerReference(), PHP_EOL; // '000000000000'
echo $number->getFirstCheckDigit(), PHP_EOL; // '0'
echo $number->getSecondCheckDigit(), PHP_EOL; // '0'
echo $number->format(CvuFormat::Masked), PHP_EOL; // 22 asterisks
$synthetic = Cvu::fake(seed: 42);
```

The two controls use the CBU calculation. The native generator fixes the marker and reserved digit, draws four provider and twelve customer digits, and computes both controls. Leading zeros, including all-zero components, are structurally permitted. [CVU fields and BCRA sources](ar.md#ar-cvu-provenance)

## Mexican CLABE

`mx.clabe` takes exactly 18 bare ASCII digits. It returns the institution, plaza or product code, account reference and check digit as strings.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\MX\Clabe;
use Stdnum\MX\ClabeFormat;

// Banco de México's published arithmetic illustration, not an active-account claim.
$number = Clabe::parse('002180032240946700');
echo $number->getInstitutionCode(), PHP_EOL; // '002'
echo $number->getPlazaOrProductCode(), PHP_EOL; // '180'
echo $number->getAccountReference(), PHP_EOL; // '03224094670'
echo $number->getCheckDigit(), PHP_EOL; // '0'
echo $number->format(ClabeFormat::Masked), PHP_EOL; // '******************'
$synthetic = Clabe::fake(seed: 42);
```

Banks use a plaza and electronic payment institutions use a product code under Circular 12/2018. The control applies repeating 3, 7, 1 weights to the first 17 digits and takes a decimal complement. A code is not resolved to a bank, place or current account. [CLABE specification and scope](mx.md#mx-clabe-provenance)

## US ABA Routing Transit Number

`us.rtn` validates nine bare ASCII digits, the ABA prefix and a repeating 3, 7, 1 MOD 10 check. The older fractional spelling and MICR symbols belong outside this input field.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\US\Rtn;
use Stdnum\US\RtnFormat;

$routing = Rtn::parse('076401251'); // Published worked checksum example.
echo $routing->compact(), PHP_EOL; // '076401251'
echo $routing->getBody(), PHP_EOL; // '07640125'
echo $routing->getCheckDigit(), PHP_EOL; // '1'
echo $routing->format(RtnFormat::Masked), PHP_EOL; // '*********'
$synthetic = Rtn::fake(seed: 42);
```

| Prefix | Series | Meaning of the prefix |
| --- | --- | --- |
| 00 | Government | US government checks/drafts, excluding federal banks |
| 01–12 | Regular | Ordinary series |
| 21–32 | Thrift | Existing historical series; new assignment ended in 1985 |
| 61–72 | ElectronicTransaction | Special processor address, not the settling bank |
| 80 | TravelersCheck | Special travelers check identifier |

Current policy reserves other series. The 50–59 range serves internal process controls. The former 90–91 non-par series is obsolete. Prefix classification supplies no current bank location or transaction capability. [ABA routing number rules and issuance periods](us.md#us-rtn-provenance)

## Belgian OGM/VCS

`be.ogm_vcs` checks a ten-digit structured payment reference and two control digits. The control is the reference modulo 97, with zero represented by `97`. Use the 12 compact digits or the exact printed wrapper shown below. [Belgian OGM/VCS](be.md#be-ogm-vcs-provenance)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\BE\OgmVcs;
use Stdnum\BE\OgmVcsFormat;

$ogm = OgmVcs::parse('+++010/8068/17183+++');
echo $ogm->compact(), PHP_EOL; // 010806817183
echo $ogm->getReference(), PHP_EOL; // 0108068171 (string)
echo $ogm->getCheckDigits(), PHP_EOL; // 83 (string)
echo $ogm->format(OgmVcsFormat::Separated), PHP_EOL; // +++010/8068/17183+++
echo $ogm->format(OgmVcsFormat::Masked), PHP_EOL; // ************

$synthetic = OgmVcs::fake(seed: 42);
```

## Swiss QR Reference

`ch.qr_reference` validates a 26-digit reference body and a SIX recursive MOD 10 control. The all-zero reference fails. Compact text and the printed grouping of two digits followed by five groups of five preserve every leading zero. [Swiss QR-bill reference](ch.md#ch-qr-reference-provenance)

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CH\QrReference;
use Stdnum\CH\QrReferenceFormat;

$reference = QrReference::parse('21 00000 00003 13947 14300 09017');
echo $reference->compact(), PHP_EOL; // 210000000003139471430009017
// 21000000000313947143000901 (string)
echo $reference->getReference(), PHP_EOL;
echo $reference->getCheckDigit(), PHP_EOL; // 7 (string)
// 21 00000 00003 13947 14300 09017
echo $reference->format(QrReferenceFormat::Separated), PHP_EOL;
echo $reference->format(QrReferenceFormat::Masked), PHP_EOL; // 27 asterisks

$synthetic = QrReference::fake(seed: 42);
```

## RF Creditor Reference

`global.rf_creditor_reference` validates an ISO 11649:2009 payment reference. Uppercase `RF` and two decimal control digits precede 1–21 ASCII alphanumeric characters. The body retains letter case. Use compact text or single-space groups of four from the left.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\Global\RfCreditorReference;
use Stdnum\Global\RfCreditorReferenceFormat;

$rf = RfCreditorReference::parse('RF71 2348 231');
echo $rf->compact(), PHP_EOL; // RF712348231
echo $rf->getReference(), PHP_EOL; // 2348231 (string)
echo $rf->getCheckDigits(), PHP_EOL; // 71 (string)
// RF71 2348 231
echo $rf->format(RfCreditorReferenceFormat::Separated), PHP_EOL;
echo $rf->format(RfCreditorReferenceFormat::Masked), PHP_EOL; // ***********

$synthetic = RfCreditorReference::fake(seed: 42);
```

The verifier moves the first four characters to the end, expands letters to 10–35 and requires remainder 1 modulo 97. Some bodies admit equivalent `00`, `01` or `99` control spellings. Generation uses the canonical `02`–`98` calculation. This control can miss some mixed digit/letter substitutions. [ISO 11649 rules and examples](banking-and-securities.md#global-rf-creditor-reference-provenance)
