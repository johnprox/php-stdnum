# EORI and national registration numbers

Use `Stdnum\EU\Eori` for the [customs envelope](../reference/eu.md#eu-eori-provenance). Parsing checks the prefix, length and permitted characters. It preserves the national body without validating it as a separate national identifier. The operations below are explicit. Choose an assignment route only when you know it applies. A customs office can issue a different number. Neither a constructed spelling nor a successful comparison confirms an assignment, VAT registration, eligibility, ownership or a common holder.

All `from…` methods are static factories on `Eori`. Other operations run on a parsed `Eori`. Factory names here often use the national type name. For example, `fromOrgnr()` and the [SEPA factory](sepa.md) `fromSwedishOrganisationNumber()` both take a Swedish `Orgnr`. Check the parameter names for each route when using named arguments. A leading `?` on a result means `null` when the profile is unavailable or target validation fails. Invalid string arguments raise `InvalidArgumentException`. Always preserve the original for audit or for reconstructing discarded fields. Treat the result as sensitive whenever it includes a personal reference. Like other identifiers it serializes to its full canonical value.

## Importing national tax data

`Eori::fromEuVat(Stdnum\EU\Vat $vat): ?Eori` constructs a domestic customs spelling for the profiles below. Other VAT profiles return `null`, even when the VAT number is valid. For example, France has separate [SIREN and SIRET factories](#business-and-personal-identifiers). If you start with a national VAT type supported by the EU wrapper, call `Vat::fromNational($national)` first. For Bulgarian, Czech and Latvian objects, including company numbers, use `Vat::fromNational($national, $day)` with a `DateTimeImmutable`. Supplying the day does not add an EORI route.

`$eori->toEuVatCandidate(DateTimeImmutable $now): ?Stdnum\EU\Vat` returns the **candidate tax spelling** on the indicated routes. The reference day governs Latvian personal data. Customs bodies must already have the exact national form. The reverse never folds case, normalizes separators or pads missing digits.

For an ERP import, compare a Romanian CUI with a customs field only on the domestic CUI route. Preserve `null` as an undetermined result.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Eori;
use Stdnum\EU\Vat;
use Stdnum\RO\Vat as Cui;

$day = new DateTimeImmutable('2026-06-15');
$cui = new Cui('11111110');
$expected = Eori::fromEuVat(Vat::fromNational($cui));
echo $expected?->value(), PHP_EOL; // RO11111110

$import = new Eori('RO11111110');
$tax = $import->toEuVatCandidate($day)?->toNational();
$consistent = $tax instanceof Cui ? $tax->value() === $cui->value() : null;
var_dump($consistent); // bool(true)

$greek = Eori::fromEuVat(new Vat('EL060000009'));
echo $greek?->value(), PHP_EOL; // GR060000009
```

The following profiles round-trip on the stated route at a common reference day.

| Customs issuer | Tax route and limits |
| --- | --- |
| [Belgian customs, 2025/C/73 §56](https://finance.belgium.be/sites/default/files/Customs/Ondernemingen/Douane/aangiften-kennisgeving-douanestatus/documentatie/circulaire-2025-c-73-eori-nl.pdf#page=19) | `BE` plus the ten-digit KBO number of an individual enterprise. Exclude global VAT references. [§138](https://finances.belgium.be/sites/default/files/Customs/Ondernemingen/Douane/aangiften-kennisgeving-douanestatus/documentatie/circulaire-2025-c-73-eori-fr.pdf#page=29) records the withdrawal of global numbers starting with `BE0796.5` or `BE0796.6` from the EORI database in 2012. Both conversions can still return a spelling in these ranges. Confirm the enterprise assignment separately. |
| [Cyprus Customs, 21 April 2021, pp.4–5 and 9–10](https://www.mof.gov.cy/mof/customs/customs.nsf/All/52A67DFA758DC2ECC22586BC0038EFE7/%24file/2021%20Ekpaidevsi%20ekteloniston%20Customs%20Registry%20EORI.pdf?OpenElement=#page=4) | The documented 2021 shared assignments for citizens (00), companies (1) and VAT-based institutions (90). No inference for partnerships, the alternative 99 series or newer 6-led numbers. The [VAT control remains corroborated](../reference/cy.md#cy-vat-provenance). |
| [Skattestyrelsen, EORI](https://skat.dk/erhverv/tjek-momsnumre-registreringer-og-bevillinger) | `DK` plus the CVR or SE number. |
| [AEAT, EORI structure and VIES](https://sede.agenciatributaria.gob.es/Sede/EORI.html) | `ES` plus the NIF at EORI registration. A later NIF change leaves the EORI unchanged, so the current NIF can produce a different spelling. The separate foreign assignment without NIF is outside this route. |
| [Finnish Customs, imports](https://valtioneuvosto.fi/en/-/2912305/eori-number-needed-when-declaring-imports?languageId=en_US) | `FI` plus the Business ID **with** its hyphen. The tax spelling omits it. |
| [AADE, EORI FAQ, p.2](https://www.aade.gr/sites/default/files/2023-03/FAQs_EORI.pdf#page=2) | Greek AFM with customs `GR` and VAT `EL`. |
| [Croatian Customs, EORI registration](https://carina.gov.hr/e-carina/eori/2486) | `HR` plus OIB. The [foreign assignment without OIB](https://carina.gov.hr/UserDocsImages/dokumenti/Procedure/Propisi/PRILOG%202%20-%20Struktura%20EORI%20broja.pdf#page=1) contains a country and a system number. |
| [Luxembourg Customs, EORI](https://douanes.public.lu/fr/commerce-international/numero-eori.html) | `LU` plus the eight VAT digits. |
| [Latvian customs registration rules, §§19–20.4](https://m.likumi.lv/ta/id/288013-noteikumi-par-registraciju-un-identifikaciju-muitas-joma) | `LV` plus the eleven-digit personal or taxpayer code, §§20.1–2. The nine-digit commercial register alternative is outside VAT. |
| [Malta Customs, Structure of EORI number](https://customs.gov.mt/mc/business/economic-operators/economic-operators-registration-identification) | `MT` plus VAT. Exclude the [private declarant placeholder](https://customs.gov.mt/electronic-systems/user-guides/nes-user-guide/declarant) `MT90000010` in both directions even though it passes a VAT checksum. |
| [Portuguese Customs, 15770/2020 p.2](https://info-aduaneiro.portaldasfinancas.gov.pt/pt/legislacao_aduaneira/oficios_circulados_doclib/Documents/Oficio_Circulado_15770_2020.pdf#page=2) | `PT` plus the Portuguese NIF of a locally established party. |
| [Romanian Customs Order 1760/2023, arts. 3, 12](https://legislatie.just.ro/Public/DetaliiDocument/273915) | Domestic CUI or qualifying fiscal number under article 12(1)(a–b). See also [Romanian Customs](https://customs.ro/e-customs/eori). A personal CNP has a separate route. |

Four further routes support **construction only**. The reverse would require knowing which assignment the authority chose.

| Authority | When to use `fromEuVat()` |
| --- | --- |
| [Czech Customs, Appendix A, EORI](https://celnisprava.gov.cz/HermesApps/CSCR.PortalCS.NWKII/Help/apa.html) | The ordinary DIČ-based spelling. Other assignments exist. |
| [Irish Revenue, EORI Registration Guide, p. 12](https://www.revenue.ie/en/tax-professionals/tdm/customs/aep/ereg-eori-guide.pdf#page=12) | Default for a VAT-registered applicant. Only alphanumeric bodies are covered. No assumption about older punctuation or non-VAT registrations. |
| [Agenzia delle Dogane, 17 June 2009, §B p.6](https://www.sistema.puglia.it/portal/pls/portal/sispuglia.ges_blob.p_retrieve?p_cname=testo&p_cname_mime=mime_type_testo&p_esito=0&p_name_allegato=&p_rowid=AAAh67AAAAAGMNBAAB&p_tname=sispuglia.documenti#page=6) | The active Partita IVA route. An eleven-digit fiscal code of an entity without active VAT can look the same. |
| [Slovak Financial Administration, EORI](https://www.financnasprava.sk/sk/podnikatelia/clo-obchodny-tovar/EORI) | The ordinary VAT-based route. For VAT groups the member's DIČ is required instead of the group's VAT number. |

### Polish and Slovenian context

`fromEuVat()` returns `null` for Poland and Slovenia. Use the factories below. `toEuVatCandidate($now)` recovers the tax spelling from either assignment, losing the suffix or individual marker.

| Factory and result | Contract |
| --- | --- |
| `fromPolishRegistration(PL\Vat $nip, PL\Regon $regon): Eori` | For a domestic entity (nine-digit REGON), use `PL` plus NIP and five zeros. The [Ministry of Finance FAQ, p. 1, Q1(a), archived 16 March 2025](https://web.archive.org/web/20250316005216id_/https://www.podatki.gov.pl/clo/informacje-dla-przedsiebiorcow/eori/najczesciej-zadawane-pytania-faq/?altTemplate=ArticlePdf&download=True#page=1) documents that spelling for checking an existing EORI. For a local unit (fourteen-digit REGON), the last five digits including the control replace the zeros. |
| `toLocalRegonCandidate(PL\Regon $parent): ?PL\Regon` | Supply the nine-digit parent independently. Requires a valid NIP, a nonzero five-digit suffix and a valid resulting local REGON. The EORI omits the parent. More than one parent can pass the checks. |
| `fromSlovenianTaxNumber(SI\Vat $taxNumber, bool $individual): Eori` | [Slovenian Customs](https://www.fu.gov.si/poslovni_dogodki_podjetja/vpis_v_eori_register_in_stevilka_eori) uses `SI` plus the tax number for economic operators. Set `individual: true` for the separate natural-person route with final letter `O`. |

The local-unit construction and reverse rely on **secondary guidance** from the [PARP/EEN webinar, 26 October 2022, slide 9, item 3](https://www.parp.gov.pl/attachments/article/83300/brexit_webinarium_26102022_www.pdf#page=9). We could not confirm that suffix rule in customs instructions. Check the assignment route and the relationship between the NIP and REGON before using it. A local suffix of `00000` produces the entity spelling and cannot be recovered.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Eori;
use Stdnum\PL\Regon;
use Stdnum\PL\Vat as Nip;

$branch = new Regon('12345678512347');
$customs = Eori::fromPolishRegistration(new Nip('2234567895'), $branch);
echo $customs->value(), PHP_EOL; // PL223456789512347
$unit = $customs->toLocalRegonCandidate(new Regon('123456785'));
var_dump($unit?->value() === $branch->value()); // bool(true)
```

## Business and personal identifiers

These operations return the named target only for its own profile. All type names in the tables are relative to `Stdnum\`. On reversible routes use the same civil day for temporal parsing and retain any external assignment context.

| Factory → result | Reverse → result | Assignment and limits |
| --- | --- | --- |
| `fromSiren(FR\Siren) → Eori` | `toSiren() → ?FR\Siren` | Prefer the French legal entity assignment, `FR` and nine digits, required for EU customs applications. [Available since April 2023](https://www.douane.gouv.fr/demarche/enregistrer-votre-entreprise-aupres-de-la-douane-numero-eori). |
| `fromSiret(FR\Siret) → Eori` | `toSiret() → ?FR\Siret` | [French establishment](https://www.douane.gouv.fr/fiche/le-numero-eori-economic-operator-registration-and-identification), `FR` and fourteen digits. Reconstruct this legacy spelling only for a known establishment assignment. Read historical records with `toSiret()` or `toSiret()?->toSiren()` for the entity. |
| `fromYtunnus(FI\Ytunnus) → Eori` | `toYtunnus() → ?FI\Ytunnus` | [Finnish company](https://valtioneuvosto.fi/en/-/2912305/eori-number-needed-when-declaring-imports?languageId=en_US), seven digits, hyphen and control digit after `FI`. |
| `fromCnp(RO\Cnp\Cnp) → Eori` | `toCnp(DateTimeImmutable $now) → ?RO\Cnp\Cnp` | [Romanian domestic CNP route](https://legislatie.just.ro/Public/DetaliiDocument/273915), article 12(1)(b). Thirteen digits with their own validator. No inference of a non-resident NIF. |
| `fromCodiceFiscale(IT\CodiceFiscale\CodiceFiscale) → Eori` | `toCodiceFiscale(DateTimeImmutable $now) → ?IT\CodiceFiscale\CodiceFiscale` | [Italian natural-person assignment](https://www.sistema.puglia.it/portal/pls/portal/sispuglia.ges_blob.p_retrieve?p_cname=testo&p_cname_mime=mime_type_testo&p_esito=0&p_name_allegato=&p_rowid=AAAh67AAAAAGMNBAAB&p_tname=sispuglia.documenti#page=6), §B, DAU boxes 14 or 50. Retain the first fifteen characters including omocodia. Recompute the final control on return. A declaration may also request that control. |
| `fromSlovakIco(SK\Ico, string $marker) → ?Eori` | `toSlovakIco() → ?SK\Ico` | Eight-digit IČO. Supply `0I` for [non-business legal persons without DIČ](https://www.financnasprava.sk/sk/podnikatelia/clo-obchodny-tovar/EORI). The [2020 FAQ, p. 7](https://www.financnasprava.sk/_img/pfsedit/Dokumenty_PFS/Podnikatelia/Clo_obchodny_tovar/Predbezne_CV/2020/2020.11.26_QaA_SK.pdf#page=7) also uses zero followed by uppercase `I`. Other markers raise `InvalidArgumentException`. A twelve-digit unit IČO returns `null`. Only `SK0I` and eight digits can yield an IČO in reverse. |

French Customs originally announced deactivation of SIRET assignments for the second half of 2026. Its [later notice of 22 April 2026, §§ I and III](https://www.edouane.com/wp-content/uploads/2026/04/2026.04.22-Note-26000045.pdf#page=2) distinguishes the end of issuance from deactivation, planned for 2027 after the final migration. Check the applicable customs procedure separately. Neither factory checks live status.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Eori;
use Stdnum\FR\Siret;
use Stdnum\SK\Ico;

$establishment = new Siret('00123456600014');
$entity = Eori::fromSiren($establishment->toSiren());
echo $entity->value(), PHP_EOL; // FR001234566

$office = Eori::parse('FR00123456600014');
var_dump($office->toSiret()?->value() === $establishment->value()); // bool(true)
var_dump($office->toSiren()); // NULL

$slovak = Eori::fromSlovakIco(new Ico('00135791'), '0I');
echo $slovak?->value(), PHP_EOL; // SK0I00135791
echo $slovak?->toSlovakIco()?->value(), PHP_EOL; // 00135791
```

The French office EORI contains a SIRET, so `toSiren()` returns `null`. Read the company number through `$office->toSiret()?->toSiren()` instead.

The next factories are **one-way**. Prefix and shape alone cannot select a holder category.

| Factory → result | Required assignment |
| --- | --- |
| `fromRegistrikood(EE\Registrikood) → Eori`, `fromIsikukood(EE\Isikukood) → Eori` | [Estonian domestic operator](https://www.emta.ee/sites/default/files/documents/2021-04/eori_ee_ettevotjale_en.pdf#page=6) with the commercial register code, or a sole proprietor or other qualifying person with a personal code. [Non-residents](https://emta.ee/sites/default/files/documents/2021-04/eori_valjaspool_eli_asuvale_ettevotjale_en.pdf#page=6) have another route. |
| `fromPersonasKods(LV\PersonasKods) → Eori` | [Latvian domestic individual](https://m.likumi.lv/ta/id/288013-noteikumi-par-registraciju-un-identifikaciju-muitas-joma), §20.1, eleven digits. Use the VAT candidate on a known tax route only. |
| `fromRsin(NL\Rsin) → Eori` | [Dutch RSIN route](https://www.douane.nl/onderwerpen/invoer-en-uitvoer/nodig-bij-aangifte/eori-nummer/eori-nummer-aanvragen/) for an eligible locally established entity filing its own declaration. Sole traders must obtain their assignment separately. |
| `fromOrgnr(SE\Orgnr) → ?Eori` | [Swedish domestic companies](https://www.tullverket.se/en/startpage/business/internationalbusiness/eorieconomicoperatorregistrationandidentification.4.7df61c5915510cfe9e7602a.html). The factory conservatively returns `null` for `5164` (includes branches linked to their foreign parent) and `444` or `502` (possible foreign assignments). Domestic [banks](https://www.swedbank.se/om-webbplatsen/anvandarvillkor.html) and [insurers](https://nyhetsrum.folksam.se/media/%C3%85rs-och%20h%C3%A5llbarhetsredovisning%20Folksam%20Sak%202024_2_tcm26-83903.pdf#page=210) also use `502`. Use `Eori::parse()` for a known EORI in these series. |
| `fromPersonnummer(SE\Personnummer) → Eori` | [Swedish sole trader](https://www.tullverket.se/foretag/ansokochdeklarera/tillstandochregistreringar/eori.4.6ac2c843157b7beb007364.html). Uses only the last ten digits, losing the century. |

### A foreign reference in a Romanian or Latvian assignment

Choose the qualifying country independently. The issuing country of a passport need not identify the place of establishment. Both factories require an established foreign assignment and a nonempty ASCII alphanumeric reference of at most 128 bytes. Both return `null` outside their supported country subset of assigned ISO alpha-2 codes other than EU member states. This subset does not decide the territorial scope of customs law. For example, the code filter admits `AX` (Åland), `RE` (Réunion) and `MC` (Monaco). Establish eligibility separately even when a spelling can be built.

- `fromRomanianForeignReference(Iso $establishment, string $reference): ?Eori` follows [article 12(1)(c–d) and (2)](https://legislatie.just.ro/Public/DetaliiDocument/273915). Supply the selected final national serial, using only the numeric series of an identification or VAT code containing the issuing country code. For a qualifying non-operator, supply the passport or travel document series and number if that is the assigned route. Over thirteen characters returns `null`. The separate `ROT` guarantee route is outside this factory.
- `fromLatvianForeignReference(Iso $country, string $reference): ?Eori` follows [§§20.3–4](https://m.likumi.lv/ta/id/288013-noteikumi-par-registraciju-un-identifikaciju-muitas-joma). Supply the document number for an individual or the business register number for a legal person. Only its last thirteen characters survive. Shorter references receive no padding.

Neither form identifies the source document class. Keep the original country, serial and category separately.

## Great Britain and Northern Ireland

[HMRC's introduction](https://www.gov.uk/guidance/economic-operators-registration-and-identification-eori/introduction) specifies the ordinary twelve-digit profile. `fromGbVat(GB\Vat $vat, string $suffix): ?Eori` requires a nine-digit numeric VAT registration and three supplied ASCII customs digits. It returns `null` for branch VAT and special GD or HA series. Unregistered traders can also receive EORI numbers, so no reverse VAT inference is offered.

`withUkPrefix(string $prefix): ?Eori` preserves the twelve digits across `GB` and `XI`. Other issuers and the longer accepted UK widths return `null`. Only those two exact uppercase arguments are supported. A change of prefix cannot establish eligibility or assignment in Northern Ireland.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\EU\Eori;
use Stdnum\GB\Vat;

$gb = Eori::fromGbVat(new Vat('GB012345620'), '007');
$xi = $gb?->withUkPrefix('XI');
echo $xi?->value(), PHP_EOL; // XI012345620007
var_dump($xi->withUkPrefix('GB')?->value() === $gb->value()); // bool(true)
```

Both calls succeed for these fixed inputs. For imported data, check that
`$gb` and `$xi` are both non-null before comparing the two numbers.
