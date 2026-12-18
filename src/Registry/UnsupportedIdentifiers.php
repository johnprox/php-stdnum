<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Registry;

use Stdnum\Algorithm\Weighted;
use Stdnum\AT\Vat as AtVat;
use Stdnum\AT\Vnr as AtVnr;
use Stdnum\BE\Bis as BeBis;
use Stdnum\BE\Vat as BeVat;
use Stdnum\BG\Egn as BgEgn;
use Stdnum\BG\Vat as BgVat;
use Stdnum\CY\Vat as CyVat;
use Stdnum\CZ\Rc as CzRc;
use Stdnum\DE\IdNr as DeIdNr;
use Stdnum\DE\Vat as DeVat;
use Stdnum\DK\Cpr as DkCpr;
use Stdnum\ES\Vat as EsVat;
use Stdnum\EU\Vat as EuVat;
use Stdnum\FI\Hetu as FiHetu;
use Stdnum\FR\Nir;
use Stdnum\GR\Amka as GrAmka;
use Stdnum\GR\Vat as GrVat;
use Stdnum\HU\Adoazonosito as HuAdoazonosito;
use Stdnum\HU\Vat as HuVat;
use Stdnum\IE\Vat as IeVat;
use Stdnum\IT\CodiceFiscale\CodiceFiscale as ItCodiceFiscale;
use Stdnum\LT\AsmensKodas;
use Stdnum\LT\Vat as LtVat;
use Stdnum\LU\LegalMatricule as LuLegalMatricule;
use Stdnum\LU\Matricule as LuMatricule;
use Stdnum\MT\IdentityCard as MtIdentityCard;
use Stdnum\NL\Bsn as NlBsn;
use Stdnum\PL\Vat as PlVat;
use Stdnum\PT\Vat as PtVat;
use Stdnum\SE\Personnummer as SePersonnummer;
use Stdnum\Support\CzechoslovakBirthNumber;
use Stdnum\Support\Mod97Complement;
use Stdnum\Support\VatSeparators;

/**
 * The curated register of **real, issued identifiers this library deliberately
 * does not validate** — the "out-of-scope ≠ invalid" declaration required by
 * docs/development/architecture.md#validation-and-typed-failures.
 *
 * A narrowing fix can correctly refuse a value that is a *different, real*
 * identifier (a foreigner code, a waiting number). Refusing it is right; leaving
 * it looking merely *malformed*, with nothing anywhere to say it is a distinct
 * unsupported identifier, is the defect this register prevents. Every such
 * identifier is listed here, rendered into the public identifier inventory by
 * {@see InventoryDoc} and gated by id: each row carries a stable `id`, and
 * `tests/Registry/InventoryDocTest.php` pins the set of declared gap ids and asserts
 * this register still equals it — so a gap cannot silently vanish from (or silently
 * appear in) the published surface without failing the suite. That pinned set is the
 * fixed reference a self-referential render check cannot supply: unlike a
 * {@see Provenance} row, a gap has no second declaration site to cross-check, so the
 * reference lives in the test and adding a real gap is a deliberate edit to it.
 *
 * This is the **single source of truth** for the gap list, the deliberate mirror
 * of {@see Registry} for supported types. An entry names the neighbouring type
 * whose scope excludes the identifier (whose docblock explains it) and the source reference
 * that records the sourcing attempt, so each gap is visible and revisitable — and
 * promotable to its own type once its algorithm is primary-sourced.
 *
 * @phpstan-type UnsupportedEntry array{
 *     id: string,
 *     iso: string|null,
 *     scheme?: string,
 *     name: string,
 *     localName: string|null,
 *     relatedType: class-string,
 *     reason: string,
 *     source_reference: string,
 *     matches?: callable(string): bool
 * }
 */
final class UnsupportedIdentifiers
{
    /**
     * @var list<UnsupportedEntry>|null
     */
    private static ?array $entries = null;

    /**
     * Every declared coverage gap, in a stable order (by ISO, then name).
     *
     * Built once per process: {@see classify()} reads it on every validator's
     * refusal path.
     *
     * @return list<UnsupportedEntry>
     */
    public static function all(): array
    {
        return self::$entries ??= self::build();
    }

    /**
     * @return list<UnsupportedEntry>
     */
    private static function build(): array
    {
        $entries = [
            [
                'id' => 'in-gst-uin',
                'iso' => 'IN',
                'name' => 'GST Unique Identity Number and notified-person form',
                'localName' => null,
                'relatedType' => \Stdnum\IN\Gstin::class,
                'reason' => 'CBIC GST Project FAQ Part2 MF-15 and the Daman&Diu Department of VAT/GST 2018 training slide78 describe the separate UIN/notified-person forms as state2/year2/country3/serial5/UIN or ONP. The matcher recognizes that published envelope only, without validating allocation, country, state, year, serial or fiscal eligibility. Other special GST registrations are not classified from an ordinary PAN/Z template. Newer or alternative UIN envelopes remain an open identity-boundary risk. Sources: https://cbic-gst.gov.in/pdf/faq-manual/faqs-registration-part2.pdf and https://ddvat.gov.in/docs/User_Manuals/GST%20User%20Manual/Taxpayer%20TDS%20%28Department%29-Presentation.pdf; in.gstin.',
                'source_reference' => 'docs/reference/in.md#in-gstin-provenance',
                'matches' => \Stdnum\IN\Internal\GstinUin::matches(...),
            ],
            [
                'id' => 'global-ismn',
                'iso' => null,
                'scheme' => 'global',
                'name' => 'International Standard Music Number (ISMN)',
                'localName' => null,
                'relatedType' => \Stdnum\Global\Isbn13::class,
                'reason' => 'ISBN-13 rejects the 9790 prefix as InvalidComponent (docs/reference/publications-and-products.md#global-isbn13-provenance). It belongs to the ISMN for editions of notated music. The global.ismn validator accepts the current thirteen-digit form and the historical M form, converts between them and preserves the check digit (docs/reference/publications-and-products.md#global-ismn-provenance). The current form also satisfies GTIN-13 structure. Publisher allocation and publication metadata lookup remain outside the ISMN contract. Source: https://ismn-international.org/ismn/the-ismn/.',
                'source_reference' => 'docs/reference/publications-and-products.md#global-isbn13-provenance',
            ],
            [
                'id' => 'gb-utr-long-presentation',
                'iso' => 'GB',
                'name' => 'Thirteen-digit UTR service presentation',
                'localName' => null,
                'relatedType' => \Stdnum\GB\Utr::class,
                'reason' => 'HMRC\'s UTR design pattern accepts thirteen-digit service input as well as the ten-digit core, with optional visual spaces and boundary K. Exact extra-component positions and semantics were not established, so gb.utr neither truncates nor declares the longer representation a malformed ten-digit UTR. The matcher recognizes only that lexical envelope, without asserting issuance or validating a hidden core. HMRC reference-checker separately publishes the ten-digit UTR equation. See https://design.tax.service.gov.uk/hmrc-design-patterns/unique-taxpayer-reference/, retrieved 2026-11-08; gb.utr.',
                'source_reference' => 'docs/reference/gb.md#gb-utr-provenance',
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    $normalized = strtr(str_replace(' ', '', trim($value, " \t\n\r\v\f")), ['k' => 'K']);

                    return preg_match('/\A(?:K?[0-9]{13}|[0-9]{13}K)\z/D', $normalized) === 1;
                },
            ],
            [
                'id' => 'gb-xi-vat-context',
                'iso' => 'GB',
                'name' => 'Northern Ireland cross-border VAT context',
                'localName' => 'XI-prefixed context excluded from national GB VAT',
                'relatedType' => \Stdnum\GB\Vat::class,
                'reason' => 'HMRC VAT Notice725 paragraphs16.15/16.18 names XI as a separate Northern Ireland goods context. National gb.vat never relabels XI as GB. This syntactic context matcher makes no checksum, assignment or registration assertion. Future explicit XI registration and VIES integration require separate qualification; the existing EU dispatcher and its own XI matcher remain unchanged. See https://www.gov.uk/guidance/vat-on-movements-of-goods-between-northern-ireland-and-the-eu, updated2026-10-01, read2026-11-08.',
                'source_reference' => 'docs/reference/gb.md#gb-vat-provenance',
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    $normalized = strtoupper(trim($value, " \t\n\r\v\f"));

                    return preg_match('/\AXI[\x20\x09\x0A\x0D\x0B\x0C]*(?:[0-9]{9}(?:[0-9]{3})?|[0-9]{3}[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{4}[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{2}(?:[\x20\x09\x0A\x0D\x0B\x0C]+[0-9]{3})?|(?:GD|HA)[0-9]{3})\z/D', $normalized) === 1;
                },
            ],
            [
                'id' => 'ca-program-account',
                'iso' => 'CA',
                'name' => 'Other CRA program accounts, including payroll and corporation tax',
                'localName' => null,
                'relatedType' => \Stdnum\CA\BusinessNumber::class,
                'reason' => 'CRA distinguishes a nine-digit BN from the complete BN9 plus program2 plus reference4 account. The RT GST/HST account now has its own format-only ca.gst_hst type; bare BN9 remains ca.business_number. Other programs such as RP payroll, RC corporation income tax, RR charities and RZ information returns remain outside both types, without stripping, conversion, a speculative matcher or registration inference. Import/export RM is now administered by CBSA. Source: https://www.canada.ca/en/revenue-agency/services/tax/businesses/topics/business-registration/business-number-program-account/need-program-accounts.html (page details 2026-09-03; reread 2026-11-09), ca.gst_hst. No live CRA service is implemented.',
                'source_reference' => 'docs/reference/ca.md#ca-gst-hst-provenance',
            ],
            [
                'id' => 'ca-rc-account',
                'iso' => 'CA',
                'name' => 'RCA employer RC account',
                'localName' => null,
                'relatedType' => \Stdnum\CA\TrustAccountNumber::class,
                'reason' => 'CRA retirement compensation arrangements guidance distinguishes the employer RC account from the T custodian trust account. RC is a separate program-account identity, not a trust number with another token. No speculative matcher or control rule is supplied. See https://www.canada.ca/en/services/taxes/income-tax/trust-income-tax/retirement-compensation-arrangements-guide.html (re-read 2026-11-07).',
                'source_reference' => 'docs/reference/ca.md#ca-trust-account-number-provenance',
            ],
            [
                'id' => 'ca-nonresident-special-account',
                'iso' => 'CA',
                'name' => 'Non-resident trust special account',
                'localName' => null,
                'relatedType' => \Stdnum\CA\TrustAccountNumber::class,
                'reason' => 'CRA disposing/acquiring certain Canadian property guidance states that a special account number is allocated in the name of a non-resident trust. Its representation and relationship to the ordinary T account are unresolved; no grammar or universal trust coverage is inferred. See https://www.canada.ca/en/revenue-agency/services/tax/international-non-residents/information-been-moved/disposing-acquiring-certain-canadian-property.html. This is a declared acquisition gap without a matcher.',
                'source_reference' => 'docs/reference/ca.md#ca-trust-account-number-provenance',
            ],
            [
                'id' => 'ch-other-registers',
                'iso' => 'CH',
                'name' => 'Historical Swiss VAT and administrative register identifiers',
                'localName' => null,
                'relatedType' => \Stdnum\CH\Uid::class,
                'reason' => 'Enterprise UID structural validation is implemented as ch.uid; explicit UID-based MWST/TVA/IVA context is separately implemented as ch.vat. Earlier VAT forms, ADM, BUR and historical CH-ID remain separate identities with unqualified complete formation or typed capacity. CHE is never silently relabelled from ADM; UID alone supplies no VAT context, registration or holder status. See ch.uid and ch.vat for exact neighbour dispositions.',
                'source_reference' => 'docs/reference/ch.md#ch-uid-provenance',
            ],
            [
                'id' => 'gb-tax-company-registers',
                'iso' => 'GB',
                'name' => 'British tax and neighbouring register identifiers',
                'localName' => null,
                'relatedType' => \Stdnum\GB\Nino::class,
                'reason' => 'The ten-digit UTR is implemented structurally as gb.utr (docs/reference/gb.md#gb-utr-provenance), separately from ordinary personal NINO; its longer service presentations remain unsupported without established component semantics. National GB VAT structural formation is implemented as gb.vat (docs/reference/gb.md#gb-vat-provenance), with historical and registration limits. Companies House registration-number representation is implemented structurally as gb.company_number (docs/reference/gb.md#gb-company-number-provenance), without assignment, legal-form or tax status. Charity references, FCA-only registration numbers and foreign home-register numbers remain distinct neighbouring identifiers; matching the broad company grammar does not identify their issuer. Historic prefixed short spellings and unqualified one-character-prefix forms are outside the eight-character parser; no conversion or complete historical prefix catalogue is asserted.',
                'source_reference' => 'docs/reference/gb.md#gb-nino-provenance',
            ],
            [
                'id' => 'no-other-person-references',
                'iso' => 'NO',
                'name' => 'Norwegian administrative personal references',
                'localName' => null,
                'relatedType' => \Stdnum\NO\Organisasjonsnummer::class,
                'reason' => 'H/FH/DUF references remain unselected neighbouring identifiers, with no borrowed organisation-number control or speculative matcher.',
                'source_reference' => 'docs/reference/no.md#no-organisasjonsnummer-provenance',
            ],
            [
                'id' => 'au-wpn',
                'iso' => 'AU',
                'name' => 'Withholding Payer Number',
                'localName' => 'Withholding Payer Number',
                'relatedType' => \Stdnum\AU\Abn::class,
                'reason' => 'Separate PAYG withholding reference, outside ABN scope; no borrowed ABN checksum.',
                'source_reference' => 'docs/reference/au.md#au-abn-provenance',
            ],
            [
                'id' => 'au-director-id',
                'iso' => 'AU',
                'name' => 'director identification number',
                'localName' => 'director ID',
                'relatedType' => \Stdnum\AU\Acn::class,
                'reason' => 'Separate director identification purpose; not an ACN or a company registration inference.',
                'source_reference' => 'docs/reference/au.md#au-acn-provenance',
            ],
            [
                'id' => 'au-arsn',
                'iso' => 'AU',
                'name' => 'Australian Registered Scheme Number',
                'localName' => 'ARSN',
                'relatedType' => \Stdnum\AU\Arbn::class,
                'reason' => 'Registered scheme identification is separate from an Australian registered body; no inferred formation.',
                'source_reference' => 'docs/reference/au.md#au-arbn-provenance',
            ],
            [
                'id' => 'au-arfn',
                'iso' => 'AU',
                'name' => 'Australian Registered Fund Number',
                'localName' => 'ARFN',
                'relatedType' => \Stdnum\AU\Arbn::class,
                'reason' => 'Registered fund identifier, outside the registered-body type. No checksum attachment assumed.',
                'source_reference' => 'docs/reference/au.md#au-arbn-provenance',
            ],
            [
                'id' => 'ch-ahv11',
                'iso' => 'CH',
                'name' => 'historical eleven-digit AHV number',
                'localName' => 'AHV11',
                'relatedType' => \Stdnum\CH\Ahv::class,
                'reason' => 'Historical demographic identifier, distinct from modern AHVN13; no automatic conversion.',
                'source_reference' => 'docs/reference/ch.md#ch-ahv-provenance',
            ],
            [
                'id' => 'gb-nino-administrative',
                'iso' => 'GB',
                'name' => 'administrative and temporary National Insurance references',
                'localName' => null,
                'relatedType' => \Stdnum\GB\Nino::class,
                'reason' => 'HMRC administrative references and TRNs are distinct from ordinary permanent NINO. No speculative matcher; PY/PZ ordinary structural prefixes remain accepted.',
                'source_reference' => 'docs/reference/gb.md#gb-nino-provenance',
            ],
            [
                'id' => 'no-mva-eight-digit',
                'iso' => 'NO',
                'name' => 'Historical eight-digit Norwegian VAT registration number',
                'localName' => 'tidligere åttesifret merverdiavgiftsnummer',
                'relatedType' => \Stdnum\NO\Vat::class,
                'reason' => 'The historical register and 1995 document transition are evidenced; exact eight-digit formation, issuance periods, grandfathering and conversion remain unqualified. Modern MVA-marked nine-digit context is implemented separately.',
                'source_reference' => 'docs/reference/no.md#no-vat-provenance',
            ],
            [
                'id' => 'us-ptin',
                'iso' => 'US',
                'name' => 'Preparer Tax Identification Number',
                'localName' => 'PTIN',
                'relatedType' => \Stdnum\US\Itin::class,
                'reason' => 'The paid preparer’s P-series identifier is implemented independently as us.ptin (docs/reference/us.md#us-ptin-provenance). This compatibility entry belongs to the ITIN neighbour and has no matcher.',
                'source_reference' => 'docs/reference/us.md#us-itin-provenance',
            ],
            [
                'id' => 'us-irsn',
                'iso' => 'US',
                'name' => 'Internal Revenue Service Number',
                'localName' => 'IRSN',
                'relatedType' => \Stdnum\US\Atin::class,
                'reason' => 'Internal processing reference, separate from an adoption taxpayer identifier; no borrowed SSN restrictions.',
                'source_reference' => 'docs/reference/us.md#us-atin-provenance',
            ],
            [
                'id' => 'be-establishment-unit',
                'iso' => 'BE',
                'name' => 'establishment-unit number (vestigingseenheidsnummer)',
                'localName' => 'vestigingseenheidsnummer / numéro d\'unité d\'établissement',
                'relatedType' => BeVat::class,
                // Sourced shape: ten digits, first digit 2..8 (RSZ DmfA zone 00042),
                // and the KBO "delen door 97" test the cookbook prescribes "on the
                // same principles as the enterprise number" — so the enterprise
                // number's literal complement 97 − (first 8 mod 97), compared as
                // BE\Vat compares it. The 2..8 range is the narrower of the two
                // authority statements: the KBO request filter admits 9, but a
                // leading 9 is only ever the unofficial branch Id (see the reason).
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as BE\Vat does before its leading-digit
                    // test (VatSeparators + leading-BE strip). Its `(0)` and 9-digit
                    // padding steps only ever yield a leading 0, never 2..8, so
                    // classify() and BeVat::check() agree without them.
                    $digits = VatSeparators::strip($value);
                    if (str_starts_with($digits, 'BE')) {
                        $digits = substr($digits, 2);
                    }

                    return preg_match('/^[2-8]\d{9}$/', $digits) === 1
                        && (int) substr($digits, 8, 2) === Mod97Complement::of(substr($digits, 0, 8));
                },
                'reason' => 'The 10-digit number the Kruispuntbank van Ondernemingen (KBO/BCE) gives each **establishment unit** of an enterprise — an identifier distinct from the enterprise number, which is the VAT number. RSZ/ONSS names it and states its shape in the *Glossaire DmfA*, zone 00042 *LocalUnitID* (complete version 2026/3, published 27/08/2026): *"Il s\'agit du numéro identifiant une unité d\'établissement (numéro attribué par la Banque-Carrefour des Entreprises)."* and *"Nombre de 10 chiffres dont : les positions 1 à 8 correspondent à un numéro d\'ordre, avec en première position un chiffre compris entre 2 et 8; les positions 9 et 10 correspondent à un nombre de contrôle."* The register operator, FOD Economie, prescribes the check in its *Cookbook KBO Public Search Webservice* (versie R011.00, §2.6.1): *"Een EstablishmentNumber bevat een vestigingsnummer. Het moet voldoen aan het formaat: [2-9][0-9]{9} en de test ‘delen door 97’ (volgens principes als Enterprisenumber, zie 2.1.1)"*. `BE\Vat` models the enterprise number (leading 0 or 1), so an establishment unit was `InvalidComponent`, indistinguishable from a typo. The matcher normalises as `BE\Vat` does (`VatSeparators`, optional `BE`) and claims ten digits with a first digit 2–8 whose last two equal `97 − (first 8 mod 97)`, the enterprise number\'s literal complement (docs/reference/be.md#be-vat-provenance) to which the cookbook refers. The 2–8 range is RSZ\'s, and the Flemish government\'s (*"Het eerste cijfer heeft telkens een waarde van 2 tot 8."*); the cookbook\'s request filter admits 9, but the only leading-9 numbers seen are foreign-branch Ids, of which the *Cookbook KBO Open Data* (versie R015.00) says *"Opgelet, het ID van een bijkantoor is geen officieel nummer."* — so a leading 9 stays an ordinary component error. Issued-number evidence: 1,113 real establishment numbers read from KBO Public Search on 2026-10-25 (the units of FOD Economie, bpost, NMBS and Colruyt) all satisfy the matcher, and none does with its last digit perturbed. RESIDUAL: (a) the complement arithmetic is stated by reference to the enterprise number, not spelled out for this one; (b) the Royal Decree that WER art. III.22 charges with the number\'s composition was not located; (c) first digits 3–8 are authority-stated, but every sampled number leads with 2; (d) the DmfA placeholder numbers RSZ publishes (`8999999…`, not KBO-issued) are claimed too.',
                'source_reference' => 'docs/reference/be.md#be-vat-provenance',
            ],
            [
                'id' => 'cz-ecp',
                'iso' => 'CZ',
                'name' => 'ČSSZ evidenční číslo pojištěnce (EČP)',
                'localName' => 'evidenční číslo pojištěnce, den +40',
                'relatedType' => CzRc::class,
                // ČSSZ tests 5 and 10–11 distinguish EČP from malformed RČ:
                // the day is raised by 40 and the month can carry the female
                // offset (+50). The RČ+ month offset (+20) is incompatible.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    $digits = preg_replace('/[\s\/]+/', '', $value) ?? $value;
                    if (! ctype_digit($digits) || (strlen($digits) !== 9 && strlen($digits) !== 10)) {
                        return false;
                    }
                    $length = strlen($digits);

                    // Day field = real day + 40, so it decodes to 41..71.
                    $dayField = (int) substr($digits, 4, 2);
                    if ($dayField < 41 || $dayField > 71) {
                        return false;
                    }
                    $day = $dayField - 40;

                    $month = (int) substr($digits, 2, 2);
                    if ($month > 50) {
                        $month -= 50;
                    }
                    if ($month < 1 || $month > 12) {
                        return false;
                    }
                    $year = CzechoslovakBirthNumber::resolveYear((int) substr($digits, 0, 2), $length);
                    if (! checkdate($month, $day, $year)) {
                        return false;
                    }

                    // ČSSZ allocation endings: ≥600 for the 9-digit serial, ≥6000 for
                    // the 10-digit serial.
                    $serial = (int) substr($digits, 6);

                    return $length === 9 ? $serial >= 600 : $serial >= 6000;
                },
                'reason' => 'ČSSZ issues the evidenční číslo pojištěnce (EČP) to insured people without a rodné číslo (RČ). Its *Standardní kontrola Rodného čísla a Evidenčního čísla pojištěnce* describes the EČP day offset: “navíc se ke dni přičítá +40 a to bez rozdílu pohlaví”. The matcher removes the day offset and the female month offset (+50) where applicable and requires a real calendar date. Test 5 rejects a simultaneous RČ+ month offset (+20) and EČP day offset (+40). Tests 10 and 11 require a serial of at least 600 for the nine-digit form and 6000 for the ten-digit form. An EČP matching these conditions is outside the RČ validator’s scope. The matcher does not use a divisibility test for EČP: test 12 describes ten-digit RČ and does not explicitly settle its application to EČP.',
                'source_reference' => 'docs/reference/cz.md#cz-rc-provenance',
            ],
            [
                'id' => 'de-widnr',
                'iso' => 'DE',
                'name' => 'Wirtschafts-Identifikationsnummer (W-IdNr.) with Unterscheidungsmerkmal',
                'localName' => 'Wirtschafts-Identifikationsnummer (DE + 9 Ziffern + Unterscheidungsmerkmal)',
                'relatedType' => DeVat::class,
                // Sourced shape: DE + nine digits (WIdV § 1(1)) + a five-digit
                // Unterscheidungsmerkmal (AO § 139c(5a)) that starts at 00001. The
                // core must pass the USt-IdNr check: WIdV § 1(1) says the number
                // "gleicht im Aufbau der Umsatzsteuer-Identifikationsnummer", and
                // § 1(2) assigns existing USt-IdNr as W-IdNr. No check exists for the
                // Unterscheidungsmerkmal, which is allocated consecutively.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as DE\Vat does (VatSeparators, which also
                    // removes the printed hyphen before the Unterscheidungsmerkmal, +
                    // leading-DE strip) so classify() and DeVat::check() agree.
                    $digits = VatSeparators::strip($value);
                    if (str_starts_with($digits, 'DE')) {
                        $digits = substr($digits, 2);
                    }

                    return preg_match('/^(\d{9})(\d{5})$/', $digits, $m) === 1
                        && $m[2] !== '00000'
                        && DeVat::isValid($m[1]);
                },
                'reason' => 'The business identification number the Bundeszentralamt für Steuern (BZSt) assigns to every economically active person or entity since 24 October 2024, extended by a five-digit Unterscheidungsmerkmal per activity, establishment or permanent establishment. Wirtschafts-Identifikationsnummer-Verordnung (WIdV) of 30.09.2024 (BGBl. 2024 I Nr. 293), § 1(1): *"Die Wirtschafts-Identifikationsnummer nach § 139c der Abgabenordnung wird am 24. Oktober 2024 eingeführt; sie setzt sich aus den Großbuchstaben „DE“ und daran anschließend neun Ziffern zusammen und gleicht im Aufbau der Umsatzsteuer-Identifikationsnummer nach § 27a des Umsatzsteuergesetzes. Die Wirtschafts-Identifikationsnummer enthält an ihrem Ende zusätzlich ein Unterscheidungsmerkmal nach Absatz 5."* Abgabenordnung § 139c(5a) makes it *"ein fünfstelliges Unterscheidungsmerkmal"* and starts it at *"das Unterscheidungsmerkmal 00001"*; WIdV § 1(2) assigns every USt-IdNr issued by 30 November 2024 *"diese als Wirtschafts-Identifikationsnummer"*. BZSt (*Die Wirtschafts-Identifikationsnummer*, Stand 10.09.2026) prints it with a hyphen: *"Zusätzlich wird die W-IdNr. um ein fünfstelliges Unterscheidungsmerkmal (-00001, -00002, usw.) ergänzt."* `DE\Vat` models the 9-digit USt-IdNr, so a W-IdNr with its Unterscheidungsmerkmal was `InvalidLength`, indistinguishable from a typo. The matcher normalises as `DE\Vat` does (`VatSeparators` removes the printed hyphen; optional `DE`) and claims nine digits passing `DE\Vat`\'s ISO 7064 MOD 11,10 check followed by five digits other than `00000`. Issued-number evidence: no existence oracle exists yet — BZSt says the machine query procedure is still to come (*"der Bereitstellung eines maschinellen Anfrageverfahrens zur W-IdNr. (MAV)"*); by WIdV § 1(2) and (5), each VIES-confirmed USt-IdNr in the DE reality corpus plus `00001` is a W-IdNr (issuance before 1 December 2024 assumed), and all three are claimed. RESIDUAL: (a) a bare `DE` + 9-digit W-IdNr of a holder without a USt-IdNr (WIdV § 1(3)/(4)) cannot be told from a USt-IdNr offline, and `DE\Vat` accepts it — only VIES can say it is not a VAT number (docs/development/architecture.md#vat-and-online-verification); (b) the core check is the USt-IdNr\'s, itself graded standard rather than authority-published (docs/reference/eu.md#eu-vat-provenance-and-dispatch), and sourced for this number by identity only for § 1(2) holders — for § 1(3)/(4) holders the regulation says only "gleicht im Aufbau"; (c) the statute begins the number with `DE`, but the prefix is optional here because `DE\Vat` strips it before its length check, so a bare 14-digit string is claimed too; (d) BZSt\'s printed illustration `DE123456789-00001` is not claimed — its placeholder core fails the check; (e) a German EORI of the same width, whose structure no source states, would be labelled this class. Each widens or narrows the reason only, never validity. The standalone W-IdNr parser is available as de.w_idnr (docs/reference/de.md#de-widnr-provenance). This matcher preserves the existing VAT-specific reason.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'lu-historical-matricule',
                'iso' => 'LU',
                'name' => 'historical 11-digit natural-person matricule (before 1 July 2014)',
                'localName' => 'numéro d\'identité, 11 chiffres (AAAA MM JJ NN C)',
                'relatedType' => LuMatricule::class,
                // Sourced shape and check (RGD 16 mars 1994, Art. 1er 1), which applied
                // to natural persons until 2013-12-06: RGD 28 novembre 2013, Art. 8):
                // eleven digits, a birth month 01..12 and day 01..31 each written 00
                // when unknown, and a mod-11 check digit with weights
                // 5,4,3,2,7,6,5,4,3,2 in either published series. No calendar-date or
                // year rule is enforced: the text states neither.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as LU\Matricule does (whitespace and `-`)
                    // so classify() and Matricule::check() agree.
                    $digits = preg_replace('/[\s\-]+/', '', $value) ?? $value;
                    if (preg_match('/^\d{11}$/', $digits) !== 1) {
                        return false;
                    }
                    if ((int) substr($digits, 4, 2) > 12 || (int) substr($digits, 6, 2) > 31) {
                        return false;
                    }

                    $remainder = Weighted::sum($digits, [5, 4, 3, 2, 7, 6, 5, 4, 3, 2]) % 11;
                    $check = (int) $digits[10];

                    // First series: 11 − r, remainder 1 never allocated, 0 gives 0.
                    $first = $remainder !== 1 && $check === ($remainder === 0 ? 0 : 11 - $remainder);

                    // Second series (natural persons, once the order numbers run out):
                    // 12 − r, remainder 2 never allocated, 0 gives 1 and 1 gives 0.
                    $second = $remainder !== 2 && $check === match ($remainder) {
                        0 => 1,
                        1 => 0,
                        default => 12 - $remainder,
                    };

                    return $first || $second;
                },
                'reason' => 'The 11-digit identity number of a **natural person** under the loi du 30 mars 1979, replaced from 1 July 2014 by the 13-digit form `LU\Matricule` models. Règlement grand-ducal du 16 mars 1994 (Mémorial A n° 32), replacing Art. 1er of the RGD of 21 December 1987, whose point 1) applied to natural persons until 2013-12-06 (Règlement grand-ducal du 28 novembre 2013, Art. 8): *"Le numéro d\'identité est représenté par un nombre à 11 chiffres qui comprend dans l\'ordre les composantes suivantes:"* — *"Pour les personnes physiques:"* — the year in four digits, *"le mois de naissance exprimé par 2 chiffres (01 à 12);"*, *"le jour de naissance exprimé par 2 chiffres (01 à 31);"*, a two-digit order number, and *"un indicatif vérificateur à une position numérique."*; *"Les composantes b) et/ou c) sont égales à zéro pour les personnes dont le mois et/ou le jour de naissance ne sont pas connus."* The check is *"L\'indicatif vérificateur correspond à la différence entre 11 et le reste de la division par 11 de la somme des produits obtenus en multipliant chacun des 10 premiers chiffres du numéro d\'identité par les facteurs respectifs 5, 4, 3, 2, 7, 6, 5, 4, 3 et 2"* (remainder 1 never allocated), and for natural persons a second series: *"Lorsque la limite supérieure pour le numéro d\'ordre est atteinte, un deuxième indicatif vérificateur est calculé."* — 12 minus the remainder, remainder 2 never allocated, and *"Un reste de division 0 constitue le chiffre de contrôle 1, un reste de division 1 constitue le chiffre de contrôle 0."* The RGDs of 7 June 1979 and 21 December 1987 carried the same structure and first series. The ACD records the change (impotsdirects.public.lu): *"La structure de cet identifiant est passée à partir du 1er juillet 2014 de 11 à 13 chiffres et reprend la date de naissance de la personne physique AAAA MMJJ XXX XX."* `LU\Matricule` accepts 13 digits only, so a historical matricule was `InvalidLength`, indistinguishable from a typo. The matcher normalises as `LU\Matricule` does (whitespace and `-`) and claims eleven digits with a month 00–12, a day 00–31 and a check digit in either series. It never overlaps `LU\LegalMatricule`, whose legal-form code 20–99 sits where the month is. RESIDUAL: (a) **collision with the ACD numéro de dossier** — the ACD gives individually taxed persons *"un numéro de dossier individuel à 11 chiffres de la forme xxxx 01xx xxx"* and jointly taxed ones *"un numéro de dossier commun à 11 chiffres de la forme xxxx 00xx xxx"*, with no published check, so a dossier number whose positions 7–8 happen to read 00–31 satisfies this matcher 2 times in 11 and is labelled a historical matricule; both are unsupported, so only the label can be wrong; (b) accepting both series doubles the false acceptance (about 18% of random 11-digit values with a valid date field, against 9% for one series), because whether an order number had reached its limit, and whether a number predates the 1994 second series, cannot be known offline; (c) numbers allocated under the unpublished alternative criteria of Art. 1er 3) (the `lu-exceptional-matricule` row) cannot be decided offline; (d) no calendar-date or year rule is enforced, as the text states neither (the year may be presumed); (e) Issued-number verification is unavailable: a personal identifier with no public existence oracle and no official specimen — an open risk.',
                'source_reference' => 'docs/reference/lu.md#lu-matricule-provenance',
            ],
            [
                'id' => 'lu-exceptional-matricule',
                'iso' => 'LU',
                'name' => 'legal matricule allocated under exceptional criteria (RGD Art. 1(3))',
                'localName' => 'numéro d\'identité attribué selon des critères alternatifs',
                'relatedType' => LuLegalMatricule::class,
                // NO `matches` predicate, deliberately. The previous entry equated
                // this class with sequence 0000 — an invention: Art. 1(3) publishes
                // no shape at all, and reality disproved the guess (both live
                // exceptions on the government roster carry ORDINARY non-zero
                // sequences, 0088 and 6044). A gap that cannot be decided offline
                // must say so rather than recognise a shape it made up.
                'reason' => 'Art. 1(3) of the Grand-Ducal Regulation of 21 December 1987 (as replaced 16 March 1994) provides that where allocation under the ordinary rules proves impossible, the Centre Informatique de l\'Etat allocates *"un numéro d\'après des critères alternatifs qu\'il détermine et qui sont à approuver par le Ministre"*. Ministerial approval is required; **publication is not** — and only once, by the Arrêté ministériel du 30 mars 2022, have such criteria been published (the second check series, sociétés à responsabilité limitée only; `LU\\LegalMatricule` implements it). The rest of the class is **undecidable offline**: it has no published shape, and the Luxembourg government\'s live e-invoicing roster proves it is populated — 2 of its 414 matricules (`19866100882`, `19906160447`, both ASBLs) satisfy neither published series. `LU\\LegalMatricule` therefore **accepts** a well-formed matricule whose check digit matches no series, reporting `series = Unverified` and corroborating no checksum, instead of calling a live registration invalid. This row exists to record that the class is real, unpublished and undecidable — not to recognise it.',
                'source_reference' => 'docs/reference/lu.md#lu-legal-matricule-check-series',
            ],
            [
                'id' => 'bg-eik-13',
                'iso' => 'BG',
                'name' => '13-digit ЕИК/BULSTAT code of a branch or subdivision',
                'localName' => 'код по БУЛСТАТ, 13-значен (клонове и поделения)',
                'relatedType' => BgVat::class,
                // Sourced shape and check: 13 digits whose first nine are the legal
                // entity's ЕИК (ЗРБ чл. 6(2)) — checked by BG\Vat's own 9-digit rule,
                // which the Registry Agency page says the ninth digit follows — and a
                // 13th digit from the page's 2,7,3,5 / 4,9,5,7 rule over digits 9-12.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as BG\Vat does (VatSeparators + leading-BG
                    // strip) so classify() and BgVat::check() agree.
                    $digits = VatSeparators::strip($value);
                    if (str_starts_with($digits, 'BG')) {
                        $digits = substr($digits, 2);
                    }
                    if (! ctype_digit($digits) || strlen($digits) !== 13 || ! BgVat::isValid(substr($digits, 0, 9))) {
                        return false;
                    }

                    // 13th digit: Σ (2,7,3,5)·a9..a12 mod 11; on 10, Σ (4,9,5,7)·a9..a12
                    // mod 11; on 10 again, 0.
                    $tail = substr($digits, 8, 4);
                    $check = Weighted::sum($tail, [2, 7, 3, 5]) % 11;
                    if ($check === 10) {
                        $check = Weighted::sum($tail, [4, 9, 5, 7]) % 11;
                    }

                    return $check % 10 === (int) $digits[12];
                },
                'reason' => 'The 13-digit unified identification code (ЕИК, "код по БУЛСТАТ") the Registry Agency (Агенция по вписванията) assigns to **branches and subdivisions**: the legal entity\'s 9-digit code followed by four more digits. Закон за регистър БУЛСТАТ (consolidated to ДВ бр. 27/2026; Registry Agency PDF of 01.08.2026), чл. 6(2): *"Кодът по БУЛСТАТ на лицата по чл. 3, ал. 1, т. 8 е 13-значен, като първите 9 цифри са кодът на юридическото лице."* The Registry Agency\'s BULSTAT technical page (bulstat.registryagency.bg/Fr-about2.html, archived 2016-01-11, the page bg.vat cites for the 9-digit check) names it — *"Тринадесетзначният Единен идентификационен код по БУЛСТАТ се присвоява на клоновете и поделенията."* — and publishes its check: the ninth digit as for the 9-digit code (*"изчислява се деветата цифра по начина, описан за деветцифровия ЕИК"*), then *"2*а9 + 7*а10 + 3*а11 +5*а12"* mod 11 as the 13th digit, or, when that remainder is 10, *"4*а9+9*а10+5*а11+7*а12"* mod 11, and *"ако остатъкът е различен от 10, се определя като тринадесета цифра, а ако е десет - за тринадесета цифра се определя “0”."* NSI\'s *Приложение 6* (2014) states the same algorithm. `BG\Vat` models the 9- and 10-digit VAT forms, so a 13-digit code was `InvalidLength`, indistinguishable from a typo. The matcher normalises as `BG\Vat` does (`VatSeparators`, optional `BG`) and claims 13 digits whose first nine pass `BG\Vat`\'s 9-digit ЕИК check and whose 13th digit is the published rule over digits 9–12. Issued-number evidence: the 29 13-digit codes of its territorial subdivisions that НОИ/NSSI publishes all satisfy the matcher, and none does with its last digit perturbed. RESIDUAL: (a) Наредба № 1 чл. 114(4) gives a Trade-Register branch a 4-digit code appended to the trader\'s 9-digit code but states no check digit, and no such branch code was obtained to test — if they carry none, they stay `InvalidLength` (the status quo, no new false negative); (b) whether a 13-digit code is itself a VAT identification number was not established; (c) two check digits still accept about 1 in 100 random 13-digit strings, so another identifier\'s 13-digit value given to `BG\Vat` (a Romanian CNP, say) is occasionally reported as this class — the reason widens, never validity.',
                'source_reference' => 'docs/reference/bg.md#bg-vat-provenance',
            ],
            [
                'id' => 'bg-lnch',
                'iso' => 'BG',
                'name' => 'ЛНЧ (foreigner\'s personal number)',
                'localName' => 'личен номер на чужденец (ЛНЧ)',
                'relatedType' => BgEgn::class,
                'reason' => 'The Ministry of Interior assigns the ЛНЧ as a distinct personal identifier under ЗБЛД art. 16(4). For the ЛНЧ field use BG\\Pnf (docs/reference/bg.md#bg-pnf-provenance). Its decimal shape can coincide with an ЕГН. This declaration records the boundary of BG\\Egn and supplies no rejecting matcher. The VAT branch has separate historical scope (docs/reference/bg.md#bg-vat-provenance).',
                'source_reference' => 'docs/reference/bg.md#bg-vat-provenance',
            ],
            [
                'id' => 'gr-personal-number',
                'iso' => 'GR',
                'name' => 'Προσωπικός Αριθμός (personal number)',
                'localName' => 'Προσωπικός Αριθμός (3 alphanumerics + 9-digit ΑΦΜ)',
                'relatedType' => GrAmka::class,
                // Sourced shape (Π.Δ. 40/2025 art. 2(2)-(3); the issuer's FAQ): two
                // characters from the digits and the Greek capitals that have Latin
                // homographs, a third that is always such a letter, then the holder's
                // 9-digit ΑΦΜ, which must pass GR\Vat's check (the decree says the nine
                // digits ARE the ΑΦΜ). The letters are written as code points because
                // Α Β Ε Ζ Η Ι Κ Μ Ν Ο Ρ Τ Υ Χ look exactly like the Latin A B E Z H I K
                // M N O P T Y X, which are not the decree's characters and are refused.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as GR\Amka does (whitespace and `-`) so
                    // classify() and Amka::check() agree.
                    $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;
                    $letters = '\x{0391}\x{0392}\x{0395}\x{0396}\x{0397}\x{0399}\x{039A}\x{039C}\x{039D}\x{039F}\x{03A1}\x{03A4}\x{03A5}\x{03A7}';
                    if (preg_match('/^[0-9'.$letters.']{2}['.$letters.']([0-9]{9})$/u', $normalized, $m) !== 1) {
                        return false;
                    }

                    return GrVat::isValid($m[1]);
                },
                'reason' => 'The 12-character Personal Number the Ministry of Digital Governance (Γ.Γ.Π.Σ.Ψ.Δ.) issues once to every natural person, built from three generated characters followed by the holder\'s 9-digit ΑΦΜ (tax registration number). Π.Δ. 40/2025 (ΦΕΚ Α\' 67/05.05.2025), art. 2 *"Προσωπικός Αριθμός (Π.Α.) - Δικαιούχοι"*, para. 2: *"Ο Π.Α. αποτελείται από δώδεκα (12) αλφαριθμητικά στοιχεία, εκ ων οποίων τουλάχιστον τα εννέα (9) είναι αριθμητικά. Για τον σχηματισμό του Π.Α. χρησιμοποιούνται τρία (3) αλφαριθμητικά στοιχεία, τα οποία δημιουργούνται με τη διαδικασία που προβλέπεται στο άρθρο 4, και ακολούθως τα εννέα (9) αριθμητικά στοιχεία του Αριθμού Φορολογικού Μητρώου (Α.Φ.Μ.) του κάθε φυσικού προσώπου κατά τη χρονική στιγμή της έκδοσης του Π.Α."*; para. 3: *"Ως αλφαριθμητικά στοιχεία που επιτρέπεται να χρησιμοποιηθούν για τον σχηματισμό του Π.Α. νοούνται μόνο τα ψηφία μηδέν (0) έως εννέα (9), καθώς και τα κεφαλαία γράμματα του ελληνικού αλφαβήτου που έχουν ομόγραφα στο λατινικό αλφάβητο."* The issuer\'s FAQ (pa.gov.gr, fetched 2026-10-25) adds that the third is always a letter: *"3 ψηφία, εκ των οποίων τα δύο πρώτα είναι αριθμοί ή κεφαλαία γράμματα του ελληνικού αλφαβήτου που έχουν ομόγραφα στο λατινικό αλφάβητο και το τρίτο είναι πάντα κεφαλαίο γράμμα του ελληνικού αλφαβήτου που έχει ομόγραφο στο λατινικό αλφάβητο"*, as does the ministry\'s release of 26 August 2025 (reproduced by the Greek Embassy in Sofia): *"Το τρίτο κατά σειρά ψηφίο είναι αλφαβητικό και παράγεται αυτόματα."* `GR\Amka` models the 11-digit numeric AMKA, so a Personal Number was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `GR\Amka` does (whitespace and `-`) and claims two characters from the digits and the fourteen Greek capitals with Latin homographs (Α Β Ε Ζ Η Ι Κ Μ Ν Ο Ρ Τ Υ Χ), a third that is one of those letters, and nine digits that pass `GR\Vat`\'s ΑΦΜ check. This replaces a declaration that said the prefix had no published structure and gave `ABC` + digits as an example: `C` is no Greek capital, so that value is not a Personal Number. RESIDUAL: (a) the prefix is generated at random (art. 4(2)(a)) or two of its characters were chosen by the holder (art. 8(1)), so no check covers it and a mistyped prefix letter inside the alphabet is undetectable; (b) the third-is-a-letter clause is the issuer\'s, not the decree\'s, which also admits a digit there — such a value would stay `InvalidFormat`, the status quo; (c) the fourteen letters are derived by applying the Unicode confusables data to the decree\'s definition, as no official list was found; (d) the Latin homograph code points are not accepted, because nothing read says how the number is keyed or exchanged, so a Latin-keyed number stays `InvalidFormat`; (e) the ΑΦΜ check is the one `GR\Vat` grades CORROBORATED (`gr-vat-checksum`); (f) the decree was read from a non-official mirror of the ΦΕΚ, matched against an aggregator\'s consolidated text but not against et.gr; (g) Issued-number verification is unavailable: a personal identifier with no public existence oracle.',
                'source_reference' => 'docs/reference/gr.md#gr-amka-provenance',
            ],
            [
                'id' => 'hu-adoszam-full',
                'iso' => 'HU',
                'name' => 'full 11-digit adószám (8-1-2 form)',
                'localName' => 'adószám, 8-1-2 (törzsszám + áfakód + megyekód)',
                'relatedType' => HuVat::class,
                // Decidable shape: exactly 11 digits whose first 8 are a valid
                // adoszam core. The core check is what makes this safe -- a bare
                // 11-digit string is not claimed, only one that actually carries a
                // valid torzsszam.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as HU\Vat does (VatSeparators + leading-HU
                    // strip) so classify() and HuVat::check() agree on every input,
                    // not only on already-normalised ones.
                    $digits = VatSeparators::strip($value);
                    if (str_starts_with($digits, 'HU')) {
                        $digits = substr($digits, 2);
                    }

                    return ctype_digit($digits)
                        && strlen($digits) === 11
                        && HuVat::isValid(substr($digits, 0, 8));
                },
                'reason' => 'The full Hungarian tax number printed on every invoice: the 8-digit core (törzsszám, whose check `HU\Vat` validates) + 1 VAT-area digit (`y`, áfakód) + 2 county digits (`zz`, megyekód) = 11 digits. `HU\Vat` models the 8-digit közösségi adószám (ANUM), so the 11-digit form is `InvalidLength`. The matcher claims a value only when its first 8 digits are a checksum-valid törzsszám, so a bare 11-digit string is not claimed. Structure is described in hu.vat; a splitter/validator for the full form is RESIDUAL (docs/development/architecture.md#vat-and-online-verification): the `y` and `zz` fields are accepted on digit-ness alone — NAV publishes the törzsszám checksum but not an enumeration of the issued áfakód or megyekód values, so constraining them would invent value sets. All 1,000 `y`/`zz` combinations of a valid core are therefore claimed, of which only the unpublished issued set is a genuine adószám: a false-positive-side acceptance, not a rejecting rule. The class also overlaps the személyi azonosító (`hu-szemelyi-azonosito`, hu.adoazonosito), which has the same width: a személyi azonosító is claimed here whenever its first eight digits pass the törzsszám check, which a check digit over eight digits does for about 1 value in 10, and a few of this class\'s own values are well-formed személyi azonosító values too. A value of both shapes cannot be assigned to one class from the value, so `HU\\Vat`, a tax-number type, keeps this label and `HU\\Adoazonosito` labels the same value a személyi azonosító; only the label differs, never validity. Closes on a NAV publication of the áfakód/megyekód enumerations.',
                'source_reference' => 'docs/reference/hu.md#hu-vat-provenance',
            ],
            [
                'id' => 'it-provisional-cf',
                'iso' => 'IT',
                'name' => 'provisional numeric codice fiscale (natural person)',
                'localName' => 'codice fiscale provvisorio numerico (11 cifre)',
                'relatedType' => ItCodiceFiscale::class,
                'reason' => 'The 11-digit all-numeric codice fiscale the Agenzia delle Entrate issues to a **natural person** when the alphabetic CF cannot be formed (its VerificaCF service verifies the "codice fiscale provvisorio numerico"). `IT\CodiceFiscale` models the 16-character alphanumeric form, so the 11-digit numeric provisional CF is `InvalidLength` — note it shares the Partita IVA\'s 11-digit shape (`IT\PartitaIva` accepts that, but as a VAT number, not a personal CF). The holder class of an eleven-digit number is unresolved offline.',
                'source_reference' => 'docs/reference/it.md#it-codice-fiscale-provenance',
            ],
            [
                'id' => 'mt-tin9',
                'iso' => 'MT',
                'name' => '9-digit non-national TIN',
                'localName' => '9-digit TIN (non-nationals and entities)',
                'relatedType' => MtIdentityCard::class,
                'reason' => 'The separate 9-digit Tax Identification Number Malta issues to **non-nationals and entities** — distinct from the national ID-card number that serves as a Maltese national\'s personal TIN ({@see \\Stdnum\\MT\\IdentityCard}, mt.identity_card). Primary sources state only its length: the Malta Tax and Customs Administration\'s *Income Tax* page for companies says *"Generally, once a company is incorporated or a place of business is registered with the Registrar of Companies in Malta, the company will be registered with the Commissioner for Tax and Customs and an income tax number (in the format of a nine-digit number) will automatically be generated."* and Malta\'s OECD TIN sheet (jurisdiction-supplied, secondary) says of the other holders *"Individuals who are not Maltese nationals, as well as entities resident in Malta for tax purposes are issued with a unique taxpayer reference number, made up of 9 digits, automatically generated by the IRD."* The Income Tax Management Act (Cap. 372) names taxpayer identification numbers without a format. DG TAXUD\'s *Functional Specifications – TIN Algorithms* v7.00, a compilation of what member states chose to share (secondary), adds in *"Table 28: MS Specific Algorithms - Malta 2"* that the first two digits are 11, 22, 33, 44, 55, 66, 77 or 88 and records the check digit as not publicly available; that table\'s identity with this TIN rests on elimination (its Table 27 is the identity card). Nine digits is therefore the whole primary shape, and a width alone cannot tell this TIN from a mistyped identity-card number, so no `matches` predicate is given (docs/development/architecture.md#validation-and-typed-failures). RESIDUAL: a canonical 9-digit instance surfaces at runtime as `InvalidLength` via `MT\\IdentityCard`, the ordinary reason for a card number of the wrong length; the FS-TIN prefix rule is not used to recognise it, being secondary. Issued-number verification is unavailable: *"No online checker is available."*',
                'source_reference' => 'docs/reference/mt.md#mt-identity-card-provenance',
            ],
            [
                'id' => 'xi-vat',
                'iso' => 'XI',
                'name' => 'Northern Ireland VAT',
                'localName' => 'XI-prefixed VAT (GB format, live in VIES)',
                'relatedType' => EuVat::class,
                // Decidable shape: the XI prefix followed by a GB-format 9- or
                // 12-digit body that passes HMRC's published mod-97 / mod-97-55
                // check. Width alone claimed any XI+digits string (a ~50×
                // over-claim); the GB body check is the same one HMRC publishes for
                // GB VAT, so an XI value is claimed only when it is a well-formed
                // Northern Ireland VAT number. The 12-digit branch form adds an
                // unchecked 3-digit suffix; the check applies to the 9-digit body.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise via VatSeparators, exactly as EU\Vat does, so
                    // classify() and EuVat::check() agree on a `:`-separated
                    // input too.
                    $normalized = VatSeparators::strip($value);
                    if (preg_match('/^XI(\d{9})(\d{3})?$/', $normalized, $m) !== 1) {
                        return false;
                    }

                    // HMRC mod-97: weights 8..2 over the first 7 digits + the last
                    // two digits as a number; valid when that sum, or that sum + 55,
                    // is divisible by 97.
                    $body = $m[1];
                    $sum = (int) substr($body, 7, 2);
                    foreach ([8, 7, 6, 5, 4, 3, 2] as $i => $weight) {
                        $sum += $weight * (int) $body[$i];
                    }

                    return $sum % 97 === 0 || ($sum + 55) % 97 === 0;
                },
                'reason' => 'Under the Windsor Framework, Northern Ireland VAT numbers keep the GB 9-/12-digit format under the `XI` country prefix and are live in VIES ("XI… Available"). The `EU\Vat` dispatcher has no `XI` route (there is no `Iso::XI`), so an `XI…` value is `InvalidComponent`, indistinguishable from a typo — unless it is a well-formed NI VAT number, which this registry recognises: the matcher applies HMRC\'s published GB **mod-97 / mod-97-55** check-digit test to the 9-digit body (the 12-digit form adds an unchecked 3-digit branch), so only a value that is actually a valid GB-format VAT number is claimed, not any `XI`+digits string. A dedicated NI validator would require XI dispatch and GB-format checking.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'eu-oss-vat',
                'iso' => 'EU',
                'name' => 'non-Union OSS VAT identification number',
                'localName' => 'One-Stop-Shop number (EU + 9 digits)',
                'relatedType' => EuVat::class,
                // Decidable shape: the Commission publishes the OSS format as
                // EUxxxyyyyyz, so EU + 9 digits is mechanically recognisable at
                // the dispatcher boundary.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise via VatSeparators, exactly as EU\Vat does.
                    $normalized = VatSeparators::strip($value);

                    return preg_match('/^EU\d{9}$/', $normalized) === 1;
                },
                'reason' => 'The national VAT dispatcher recognizes EU plus nine digits as a special-scheme reference. Select `eu.oss` for the non-Union branch, including its issuing-jurisdiction check and historical UK code 826. The terminal digit equation and registration status remain unverified. See eu.oss.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'eu-ioss-vat',
                'iso' => 'EU',
                'name' => 'IOSS VAT identification number (import scheme)',
                'localName' => 'IOSS number, IM + 10 digits',
                'relatedType' => EuVat::class,
                // Decidable shape: the Commission publishes the IOSS format as
                // IMxxxyyyyyyz and its SAF-OSS schema types it IM[0-9]{10}, so IM +
                // 10 digits is mechanically recognisable at the dispatcher. The `z`
                // check digit is named but never computed in any published text, so
                // it is not enforced (see the reason).
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise via VatSeparators, exactly as EU\Vat does.
                    return preg_match('/^IM\d{10}$/', VatSeparators::strip($value)) === 1;
                },
                'reason' => 'The national VAT dispatcher recognizes IM plus ten digits as a supplier import-scheme reference. Select `eu.oss` for the IM branch, including its issuing-jurisdiction check and Northern Ireland code 900. The terminal digit equation and assignment remain unverified. Use explicit disclosure for this confidential customs reference. See eu.oss.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'eu-ioss-intermediary',
                'iso' => 'EU',
                'name' => 'IOSS intermediary identification number',
                'localName' => 'intermediary number, IN + 10 digits',
                'relatedType' => EuVat::class,
                // Decidable shape: the Commission publishes the intermediary format
                // as INxxxyyyyyyz (OSS Guide, Annex 2, footnote 3; OSS portal), so IN
                // + 10 digits is mechanically recognisable at the dispatcher. Unlike
                // the IM form no schema pattern exists, and the `z` check digit is
                // unpublished, so it is not enforced (see the reason).
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise via VatSeparators, exactly as EU\Vat does.
                    return preg_match('/^IN\d{10}$/', VatSeparators::strip($value)) === 1;
                },
                'reason' => 'The national VAT dispatcher recognizes IN plus ten digits as an import-scheme intermediary reference. Select `eu.oss` for the IN branch and its issuing-jurisdiction check, including Northern Ireland code 900. This branch has the Tax facet only. The terminal digit equation and assignment remain unverified. See eu.oss.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'es-klm-nif',
                'iso' => 'ES',
                'name' => 'K/L/M NIF with an alphanumeric middle',
                'localName' => 'NIF (letra + siete caracteres alfanuméricos + control)',
                'relatedType' => EsVat::class,
                // Statutory shape (RD 1065/2007 art. 19.2 for K and L, art. 20.2 for
                // M): nine characters, the initial K, L or M, "siete caracteres
                // alfanuméricos" and an alphabetic check character. Only a middle that
                // carries a letter is this class — an all-digit middle is ES\Vat's own
                // K/L/M form, checked by mod 23. No check exists for a letter-bearing
                // middle, so none is invented (see the reason).
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as ES\Vat does (VatSeparators, which also
                    // upper-cases, + leading-ES strip) so classify() and
                    // EsVat::check() agree on every input.
                    $normalized = VatSeparators::strip($value);
                    if (str_starts_with($normalized, 'ES')) {
                        $normalized = substr($normalized, 2);
                    }

                    return preg_match('/^[KLM](?![0-9]{7})[0-9A-Z]{7}[A-Z]$/', $normalized) === 1;
                },
                'reason' => 'The personal NIF the Agencia Tributaria assigns, instead of a DNI or NIE, to Spaniards abroad (L), Spaniards under 14 resident in Spain (K) and foreigners without an NIE (M). Real Decreto 1065/2007 (BOE consolidated text, last update published 07/10/2026), *"Artículo 19. El número de identificación fiscal de las personas físicas de nacionalidad española."*, para. 2: *"Este último estará integrado por nueve caracteres con la siguiente composición: una letra inicial destinada a indicar la naturaleza de este número, que será la L para los españoles residentes en el extranjero y la K para los españoles que, residiendo en España, sean menores de 14 años; siete caracteres alfanuméricos y un carácter de verificación alfabético."*; *"Artículo 20. El número de identificación fiscal de las personas físicas de nacionalidad extranjera."*, para. 2: *"Dicho número estará integrado por nueve caracteres con la siguiente composición: una letra inicial, que será la M, destinada a indicar la naturaleza de este número, siete caracteres alfanuméricos y un carácter de verificación alfabético."* The AEAT confirms the middle may hold letters (*Guía práctica del modelo 036*, Anexo 01, updated 10/09/2026): *"Por ello, el nuevo Reglamento configura el NIF, además de con una letra, con siete caracteres alfanuméricos (no sólo dígitos) y un carácter de verificación alfabético, lo que resuelve los problemas de índole material que generaba la antigua configuración."* `ES\Vat` validates the all-digit middle with the mod-23 control, so a middle carrying a letter was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `ES\Vat` does (`VatSeparators`, optional `ES`) and claims nine characters: K, L or M, seven characters from 0–9 and A–Z that are not all digits, and a letter. The statute defines the shape. The check remains unpublished. RESIDUAL: (a) no check-character algorithm exists for a letter-bearing middle — every published one works on a numeric base (RD 1065/2007 arts. 18–21; the AEAT 036 manual; the AEAT D.I.T. document of 2008; DG TAXUD FS-TIN v7.00 tables 38–39; the Ministerio del Interior page) — so the shape alone decides: a typo that turns a digit of an all-digit K/L/M NIF into a letter (OCR `O` for `0`) is reported as this class, and so is any nine-character string of the shape, words included (`MALFORMED` is one); (b) the alphabet `[0-9A-Z]` is an inference, since the statute does not enumerate "alfanuméricos" (Ñ is not addressed), and the last letter is left at A–Z because restricting it to the 23-letter mod-23 table would invent a rule; (c) no issued letter-middle number was observed — the AEAT\'s 2008 configuration and FS-TIN (2024) both describe a numeric middle — so the class may be empty in practice while lawful; (d) Issued-number verification is unavailable: a personal identifier with no public existence oracle. Each widens the reason only, never validity. Closes on an AEAT publication of the check character for a letter-bearing middle.',
                'source_reference' => 'docs/reference/es.md#es-nif-provenance',
            ],
            [
                'id' => 'fr-nir-provisional',
                'iso' => 'FR',
                'name' => 'provisional health-insurance NIR (first digit 7 or 8)',
                'localName' => "NIR d'un assuré provisoire",
                'relatedType' => Nir::class,
                'reason' => 'The provisional number a health-insurance scheme assigns, for example to a foreign worker or student, while the documents that verify the identity are checked: the CNAM\'s SNDS fiche (Bénéficiaires, 2020) says *"Il existe des NIR provisoires qui sont, par exemple, attribués par un régime d’assurance maladie à un travailleur ou un étudiant étranger en attendant le contrôle des documents permettant la vérification de son identité"*, and the SNDS nomenclature IR_NIR_V gives code 04 as *"NIR D UN ASSURE PROVISOIRE (commence par 7 ou 8)"*. `FR\Nir` models the RNIPP NIR, whose first digit is the sex (`1`/`2`, INSEE), so it refuses a leading `7`/`8` as `InvalidComponent`. The class is sourced only by its first digit: no regulatory text publishes its width or key, so no `matches` predicate is added, and a matcher `FR\Nir` would not consult on its refusal path would make `classify()` and `FR\Nir::check()` disagree. Not to be confused with the Cnav NIA (numéro identifiant d\'attente), which has the NIR\'s own technical structure and is in most cases identical to the NIR later assigned (Circulaire DSS/SD4C n° 2012-213; ANS Référentiel INS v2.1 § 3.2), so `FR\Nir` accepts it and it is not a gap. Deferred.',
                'source_reference' => 'docs/reference/fr.md#fr-nir-provenance',
            ],
            [
                'id' => 'se-gd-nummer',
                'iso' => 'SE',
                'name' => 'GD-nummer (Skatteverket tax registration number)',
                'localName' => 'GD-nummer',
                'relatedType' => SePersonnummer::class,
                'reason' => 'A separate ten-digit registration number the Swedish Tax Agency assigns to people who do not live in Sweden but are taxable here — **8,375 issued during 2025** (Skatteverket, *Nationell lägesbild över befolkningen 2026*, p.3: *"8 375 personer hade under året fått ett GD-nummer, som är ett särskilt registreringsnummer för personer som inte bor i Sverige men som är begränsat skattskyldiga"*). A person can hold one **in addition to** a personnummer. Skatteverket\'s Individuppgifter API lists it beside personnummer, samordningsnummer and organisationsnummer as an accepted payee identity. **Not implemented because neither its allocation rule nor any check-digit algorithm is published** — a 2014 Skatteverket memorandum records only that it begins `302`; current guidance says `30`. Inventing a checksum is forbidden (docs/development/architecture.md#vat-and-online-verification), and it must NOT be decoded as a personnummer or samordningsnummer: read as `YYMMDD` a `302`-prefixed value gives month 20–29, which is no month at all. Note the collision this gap covers: an **organisationsnummer** requires digits 3–4 ≥ 20, so a GD number passes that structural test and shares the same API field — which is also why no `matches` predicate is given (docs/development/architecture.md#validation-and-typed-failures). RESIDUAL: a canonical GD-nummer surfaces at runtime via `SE\Personnummer` as `InvalidDate` when `302`-prefixed (the YYMMDD month decodes to 20–29, no month) and as `InvalidComponent` when a `30`-prefixed value carries an otherwise-real date — either way the "looks like a typo" outcome, for a class the register reports is real.',
                'source_reference' => 'docs/development/architecture.md#validation-and-typed-failures',
            ],
            [
                'id' => 'lt-iltu',
                'iso' => 'LT',
                'name' => 'ILTU foreigner code',
                'localName' => 'interesų Lietuvoje turinčio užsieniečio kodas',
                'relatedType' => AsmensKodas::class,
                // Sourced shape: Foreigners Register Regulations §34² fixes the
                // first digit at 9 over eleven digits, which is decidable without
                // the register. Normalise as AsmensKodas does (whitespace only, not
                // `-`) so classify() and AsmensKodas::check() agree on a
                // `-`-separated input too.
                'matches' => static fn (#[\SensitiveParameter] string $value): bool => preg_match('/^9\d{10}$/', preg_replace('/\s+/', '', $value) ?? $value) === 1,
                'reason' => 'The Foreigners Register Regulations §34² specify a leading `9`, nine generated digits and a final control digit. The calculation remains unverified. `LT\AsmensKodas` recognises this eleven-digit layout and reports `unsupported_identifier_class`.',
                'source_reference' => 'docs/reference/lt.md#lt-iltu-coverage-gap',
            ],
            [
                'id' => 'at-steuernummer',
                'iso' => 'AT',
                'name' => 'Steuernummer (tax number)',
                'localName' => 'Steuernummer, Finanzamts-/Steuernummer (FASTNR)',
                'relatedType' => AtVat::class,
                'reason' => 'Select `at.tin` for the nine-digit Finanzamts-/Steuernummer. It accepts compact and both BMF 2–3–4 layouts and checks the final double-and-sum modulo-ten digit. Historical office allocation remains unqualified. The Austrian UID uses its own validator. See at.tin.',
                'source_reference' => 'docs/reference/at.md#at-vat-provenance',
            ],
            [
                'id' => 'at-zmr-zahl',
                'iso' => 'AT',
                'name' => 'ZMR-Zahl (Central Register of Residents number)',
                'localName' => 'Melderegisterzahl (ZMR-Zahl)',
                'relatedType' => AtVnr::class,
                'reason' => 'The number the Bundesminister für Inneres gives every record of the Zentrales Melderegister. Meldegesetz 1991 § 16(4) (RIS, in force since 12.12.2023): *"Der Bundesminister für Inneres ist zur Sicherung der Unverwechselbarkeit der An- und Abgemeldeten ermächtigt, bei Führung des Zentralen Melderegisters für die Meldebehörden jedem Gesamtdatensatz eine Melderegisterzahl (ZMR-Zahl) beizugeben, die keine Informationen über den Betroffenen enthält."* The register\'s operator states its width — BMI, *Der Personenkern des ZMR* (2012): *"Sobald eine Person im Personenregister erfasst wurde, erhält diese eine eindeutige 12stellige ZMR Zahl."* — and the Stammzahlenregisterbehörde (*Veröffentlichungen*, current) writes *"Diese natürliche Personen eindeutig identifizierende Zahlen (ZMR-Zahl oder ER-Zahl) werden im Folgenden als Basiszahl bezeichnet."* and *"Ausgangsdatum ist die oben erwähnte Basiszahl (12 Dezimalstellen)."* `AT\\Vnr` models the ten-digit social-insurance number, so a ZMR-Zahl is `InvalidLength`. No `matches` predicate: twelve digits is the only published property — no check digit, and § 16(4) makes the number information-free — so every 12-digit string would be claimed, a mistyped value included, and the Ergänzungsregister\'s number has the same width: *"Bei Personen, die im Ergänzungsregister angelegt werden, ist dies eine 12stellige Ordnungszahl."* This row and `at-bpk` close the gap at.vnr recorded, where both identifiers were named in a docblock but declared nowhere.',
                'source_reference' => 'docs/reference/at.md#at-vnr-provenance',
            ],
            [
                'id' => 'at-bpk',
                'iso' => 'AT',
                'name' => 'bPK (sector-specific personal identifier)',
                'localName' => 'bereichsspezifisches Personenkennzeichen (bPK)',
                'relatedType' => AtVnr::class,
                'reason' => 'The identifier the Stammzahlenregisterbehörde derives from a person\'s Stammzahl for one sector of administration. E-Government-Gesetz § 9 (RIS, in force since 28.12.2018): *"Das bPK wird durch eine Ableitung aus der Stammzahl der betroffenen natürlichen Person gebildet."* and *"Die zur Bildung des bPK eingesetzten mathematischen Verfahren (Hash-Verfahren über die Stammzahl und die Bereichskennung) werden von der Stammzahlenregisterbehörde festgelegt und – mit Ausnahme der verwendeten kryptographischen Schlüssel – im Internet veröffentlicht."* The method it publishes (*Veröffentlichungen*, current): *"Über die entstehende Zeichenkette (den entstehenden String) wird der SHA-1 Algorithmus wie in FIPS PUB 180-1 beschrieben berechnet. Das Resultat dieser Berechnung ist eine 160-Bit-Zahl (5x32 Bit)"* and *"Diese 160-Bit-Zahl kann für programminterne Zwecke direkt verwendet werden. Ansonsten ist diese Zahl Base64 [5] zu kodieren."* — so 28 Base64 characters ending in `=`. `AT\\Vnr` accepts digits only, so a bPK is `InvalidFormat`. No `matches` predicate: a hash carries no check, and the private-sector and cross-border variants, like any other Base64-encoded SHA-1 value, have the same shape, so the shape cannot say that a value is a bPK. at.vnr called the bPK not cataloguable (one per person and sector); that is a scope argument, and the class is declared here.',
                'source_reference' => 'docs/reference/at.md#at-vnr-provenance',
            ],
            [
                'id' => 'be-ter-register-number',
                'iso' => 'BE',
                'name' => 'TER register number',
                'localName' => 'Terregisternummer',
                'relatedType' => BeBis::class,
                'reason' => 'One of the three numbers that serve as a person\'s INSZ for the social-security institutions, beside the National Register number (`BE\\Rrn`) and the Bis register number (`BE\\Bis`). The register operator, the Kruispuntbank van de Sociale Zekerheid (Datawarehouse, variable *Identificatienummer*, current page): *"Alle personen die bekend zijn bij de Belgische socialezekerheidsinstellingen beschikken over een uniek nummer: het INSZ. Voor de personen opgenomen in het rijksregister komt dit nummer overeen met het Rijksregisternummer, zoniet met een Bisregisternummer, of het Terregisternummer."* No document obtained states its width, alphabet or check, so no shape is decidable and no `matches` predicate is given; if TER numbers are INSZ-shaped, they could not be told from `BE\\Rrn` or `BE\\Bis` values without a published feature. Searched: the KSZ datawarehouse table descriptions (2022) and KSZ deliberation 02/47; not opened: the KSZ IdentifyPerson guide, the BCSS service definitions and the KSZ Act of 15 January 1990 art. 8.',
                'source_reference' => 'docs/reference/be.md#be-bis-provenance',
            ],
            [
                'id' => 'bg-ln',
                'iso' => 'BG',
                'name' => 'personal number of an EU, EEA or Swiss citizen (ЛН)',
                'localName' => 'личен номер (ЛН)',
                'relatedType' => BgEgn::class,
                'reason' => 'The personal number Bulgaria gives EU, EEA and Swiss citizens with free-movement rights and their family members — distinct from the ЕГН `BG\\Egn` models and from the ЛНЧ (`bg-lnch`). Закон за българските лични документи чл. 16, ал. 5 (lex.bg consolidation to ДВ бр. 52/2025, unofficial; the statute is in force): *"Личният номер идентифицира еднозначно гражданите на ЕС, на държавите - страни по Споразумението за ЕИП, или на Конфедерация Швейцария, които не са български граждани и се ползват с правото на свободно придвижване, и членовете на техните семейства, които не са граждани на ЕС, на държавите - страни по Споразумението за ЕИП, или на Конфедерация Швейцария."* The same paragraph delegates its structure: *"Начинът на неговото формиране се определя с акт на Министерския съвет."* That act of the Council of Ministers was not located and no primary source states the number\'s width, so no shape is decidable and no `matches` predicate is given. The rules for issuing identity documents name all three numbers side by side: *"Заявлението не се приема при установена липса или несъответствие на единен граждански номер (ЕГН), личен номер на чужденец (ЛНЧ), личен номер (ЛН), имена и/или месторождение с данните в НАИФ"* RESIDUAL: a ЛН sharing the ten-digit field of the ЕГН and ЛНЧ meets `BG\\Egn` and `BG\\Vat` as a same-shape value that nothing published sets apart from a valid ЕГН or BG VAT number.',
                'source_reference' => 'docs/reference/bg.md#bg-egn-provenance',
            ],
            [
                'id' => 'bg-nra-official-number',
                'iso' => 'BG',
                'name' => 'official number of the National Revenue Agency',
                'localName' => 'служебен номер',
                'relatedType' => BgVat::class,
                'reason' => 'The number by which the НАП identifies a registered person that has neither an ЕИК/БУЛСТАТ nor an ЕГН/ЛНЧ. ДОПК чл. 84, ал. 3 (lex.bg consolidation to ДВ бр. 85/2026, unofficial): *"(3) Лицата, които не попадат в случаите по ал. 1 или 2, се идентифицират чрез служебен номер."* No primary source states its shape; Bulgaria\'s OECD TIN sheet (supplied by the NRA, 2016; secondary) gives *"3. For other foreign citizens who are residents for tax purposes in Bulgaria – Official number from the National Revenue Agency (NRA) which consists of a block of 10 digits."* No `matches` predicate: ten digits is the width of `BG\\Vat`\'s personal branch, whose third check term may be this number\'s check, but no document that names the служебен номер states it, so the class cannot be set apart from a valid ten-digit BG VAT number.',
                'source_reference' => 'docs/reference/bg.md#bg-vat-provenance',
            ],
            [
                'id' => 'cy-identity-card-number',
                'iso' => 'CY',
                'name' => 'identity-card number',
                'localName' => 'αριθμός δελτίου ταυτότητας',
                'relatedType' => CyVat::class,
                'reason' => 'The number of the identity card the Director of the Civil Registry and Migration Department issues. Ο περί Αρχείου Πληθυσμού Νόμος 141(I)/2002 (read on cylaw.org, an unofficial consolidation including amendments to 224(I)/2025) names it, *"Ο εκλογικός κατάλογος περιέχει τον αριθμό εκλογέα, το επώνυμο, το όνομα, τον αριθμό δελτίου ταυτότητας"*, and leaves the card\'s details to the Director: *"Η μορφή, ο τύπος, τα σχέδια και οποιαδήποτε άλλα στοιχεία σχετικά με το δελτίο ταυτότητας αποφασίζονται από το Διευθυντή"* No issuer publication states its format; the only width found is the Social Insurance Services\' upload field *"Identity Card Number 8 99999999"*, numeric and zero-padded, in a specification that is not the issuer\'s. `CY\\Vat` models the nine-character TIC (eight digits and a letter), so the value is `InvalidLength`. No `matches` predicate: there is no check, the social-insurance and alien-registration numbers fill identical eight-digit fields, and an eight-digit string is also a TIC with its letter dropped.',
                'source_reference' => 'docs/reference/cy.md#cy-vat-provenance',
            ],
            [
                'id' => 'cy-social-insurance-number',
                'iso' => 'CY',
                'name' => 'social-insurance number',
                'localName' => 'Social Insurance Number',
                'relatedType' => CyVat::class,
                'reason' => 'The number the Social Insurance Services (Ministry of Labour, Welfare and Social Insurance) register an insured person by. Their e-filing specification (*Information for text file creation*, sisweb.mlsi.gov.cy, Last-Modified 18 February 2021) defines the field, *"Social Insurance Number 8 99999999 Mandatory field"*, and adds *"In numeric fields, the numbers should be inserted with zeros at the beginning until the completion of digits which are required for each field."* — so at most eight digits and no check digit. `CY\\Vat` refuses such a value as `InvalidLength`. No `matches` predicate: a zero-padded eight-digit field without a check is shared with the identity-card and alien-registration numbers of the same specification and cannot be told from a mistyped TIC.',
                'source_reference' => 'docs/reference/cy.md#cy-vat-provenance',
            ],
            [
                'id' => 'de-steuernummer-elster',
                'iso' => 'DE',
                'name' => '13-digit Steuernummer (ELSTER format)',
                'localName' => 'Steuernummer im ELSTER-Steuernummerformat',
                'relatedType' => DeIdNr::class,
                'reason' => 'The tax number a Land\'s Finanzamt assigns, in the 13-digit nationwide form ELSTER prescribes — distinct from the Steueridentifikationsnummer `DE\\IdNr` models and from the USt-IdNr. Bayerisches Landesamt für Steuern, *Prüfung der Steuer- und Steueridentifikationsnummer sowie der Ordnungskriterien bei der Grundsteuer* (Stand 02.09.2026, download.elster.de): *"Die Steuernummer im ELSTER-Steuernummerformat ist 13stellig anzugeben. • Die Steuernummer im ELSTER-Steuernummerformat darf nur aus Ziffern bestehen. • Die 5. Stelle der Steuernummer im ELSTER-Steuernummerformat muss per Definition immer 0 sein."* After the four-digit federal tax-office number and that 0 come a district number, a distinguishing number and a check digit: *"In den Bundesländern werden 3 verschiedene Verfahren zur Berechnung der Prüfziffer eingesetzt: • Modifiziertes 11er Verfahren"* `DE\\IdNr` (eleven digits) and `DE\\Vat` (nine) refuse it as `InvalidLength`. No `matches` predicate yet: the check digit needs the specification\'s Land-to-procedure table and Land factors, and its format rules also require the federal tax-office number to be on ELSTER\'s list of supported offices (*Finanzamtsdaten*), which a registry predicate does not carry; without the check, thirteen digits with a 0 in fifth place decide nothing. Select the dedicated `DE\\Steuernummer` contract for the nationwide representation (docs/reference/de.md#de-steuernummer-provenance). RESIDUAL: the Länder\'s 10- and 11-digit forms printed on tax letters are the same number without the federal prefix, and an 11-digit one has the IdNr\'s width.',
                'source_reference' => 'docs/reference/de.md#de-idnr-provenance',
            ],
            [
                'id' => 'de-versicherungsnummer',
                'iso' => 'DE',
                'name' => 'Rentenversicherungsnummer (pension insurance number)',
                'localName' => 'Versicherungsnummer (VKVV § 2)',
                'relatedType' => DeIdNr::class,
                // Sourced shape and check (VKVV § 2; Anlage 13 of the issuers' joint
                // principles): two digits from the published area-number list, six digits, a
                // capital A-Z, three digits, the last the § 2(6) check digit. Positions 3-8 are not
                // checked as a date: § 2(3) leaves their form to the issuers when the birth date is
                // not proven. It can never claim a valid IdNr: it needs a letter.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as DE\IdNr does (whitespace, - . / ,) so classify() and
                    // IdNr::check() agree.
                    $normalized = preg_replace('/[\s\-.\/,]+/', '', $value) ?? $value;
                    if (preg_match('/^(\d{2})\d{6}([A-Z])\d{3}$/', $normalized, $m) !== 1) {
                        return false;
                    }

                    // The area numbers Anlage 13 permits; 40, which the VKVV Anlage gives the ZfA's
                    // Zulagenummer (a different identifier built the same way), is not among them.
                    $area = (int) $m[1];
                    $allowed = ($area >= 2 && $area <= 4) || ($area >= 8 && $area <= 21) || ($area >= 23 && $area <= 26)
                        || in_array($area, [28, 29, 38, 39, 68, 69, 89], true)
                        || ($area >= 42 && $area <= 44) || ($area >= 48 && $area <= 61) || ($area >= 63 && $area <= 66)
                        || ($area >= 78 && $area <= 82);
                    if (! $allowed) {
                        return false;
                    }

                    // § 2(6): the letter becomes its two-digit place in the alphabet; the twelve
                    // digits are weighted 2,1,2,5,7,1,2,1,2,1,2,1; the digit sums of the products
                    // are added; the remainder mod 10 is the check digit.
                    $digits = substr($normalized, 0, 8).sprintf('%02d', ord($m[2]) - 64).substr($normalized, 9, 2);
                    $sum = 0;
                    foreach ([2, 1, 2, 5, 7, 1, 2, 1, 2, 1, 2, 1] as $i => $weight) {
                        $product = (int) $digits[$i] * $weight;
                        $sum += intdiv($product, 10) + $product % 10;
                    }

                    return $sum % 10 === (int) $normalized[11];
                },
                'reason' => 'The twelve-character number the Datenstelle der Rentenversicherung assigns to every insured person — distinct from the Steueridentifikationsnummer `DE\\IdNr` models. SGB VI § 147(2): *"(2) Die Versicherungsnummer einer Person setzt sich zusammen aus 1. der Bereichsnummer des zuständigen Trägers der Rentenversicherung, 2. dem Geburtsdatum, 3. dem Anfangsbuchstaben des Geburtsnamens, 4. der Seriennummer, die auch eine Aussage über das Geschlecht einer Person enthalten darf, und 5. der Prüfziffer."* The Versicherungsnummern-, Kontoführungs- und Versicherungsverlaufsverordnung (VKVV), last amended 12.6.2020, fixes the places — *"(2) Die Bereichsnummer des vergebenden Rentenversicherungsträgers gemäß der Anlage bildet die ersten beiden Stellen."* *"Der Geburtstag und der Geburtsmonat - jeweils zweistellig - und die beiden letzten Ziffern des Geburtsjahres der Versicherten bilden die Stellen drei bis acht."* *"(4) Der Anfangsbuchstabe des Geburtsnamens des Versicherten im Zeitpunkt der Vergabe bildet die neunte Stelle."* *"(5) Die Stellen zehn und elf enthalten die Seriennummer."* — and the check: *"(6) Die zwölfte Stelle, die Prüfziffer, wird errechnet, indem der Buchstabe in der neunten Stelle durch eine zweistellige Zahl ersetzt wird, die die Position des Buchstabens im deutschen Alphabet kennzeichnet. Die Ziffern der damit zwölfstelligen Nummer werden - an der ersten Stelle beginnend - mit den Faktoren 2, 1, 2, 5, 7, 1, 2, 1, 2, 1, 2 und 1 multipliziert. Von den Produkten werden die Quersummen gebildet. Die Quersummen werden addiert. Die Summe wird durch 10 dividiert. Der verbleibende Rest ist die Prüfziffer."* The issuers\' joint data-exchange principles (GKV- Spitzenverband, DRV and BA, *Gemeinsame Grundsätze*, Anlage 13, Stand 10.04.2024, gültig ab 01.01.2025) add *"Im numerischen Teil (Stellen 1-8 und 10-12) sind nur Ziffern und für den Anfangsbuchstaben des Namens (Stelle 9) nur ein Großbuchstabe (ohne Umlaute) zugelassen."* and list the area numbers: *"Zulässig sind die Nummern „02“ - „04“, „08“ - „21“, „23“ - „26“, „28“, „29“, „38“, „39“, „42“ - „44“, „48“ - „61“, „63“ - „66“, „68“, „69“, „78“ - „82“ oder „89“."* `DE\\IdNr` accepts digits only, so a Versicherungsnummer was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `DE\\IdNr` does (whitespace, `-`, `.`, `/`, `,`) and claims an area number from that list, six digits, a capital A–Z and three digits, the last of them the § 2(6) check digit. It cannot claim a valid IdNr, by construction: it needs a letter, and `DE\\IdNr` consults it only at its format rejection. Positions 3–8 are not checked as a date: § 2(3) leaves their form to the issuers when the birth date is not proven, and Anlage 13 says only *"Das Geburtsdatum muss grundsätzlich logisch richtig sein."* RESIDUAL: (a) area number 40, which the VKVV Anlage gives the ZfA\'s Zulagenummer, a different identifier built the same way, is not claimed (Anlage 13 omits it too); (b) Anlage 13 lists 78 and 79, which the VKVV Anlage of 2004 does not, and they are claimed; (c) the check digit lets about 1 in 10 strings of the shape through; (d) the illustration in the DRV glossary does not satisfy the published check and is not claimed; (e) Issued-number verification is unavailable: a personal identifier with no public existence oracle. For standalone validation select DE\\Svnr (docs/reference/de.md#de-svnr-provenance).',
                'source_reference' => 'docs/reference/de.md#de-idnr-provenance',
            ],
            [
                'id' => 'dk-erstatningspersonnummer',
                'iso' => 'DK',
                'name' => 'replacement personal number (erstatningspersonnummer)',
                'localName' => 'erstatningspersonnummer',
                'relatedType' => DkCpr::class,
                'reason' => 'A ten-digit number public authorities and private organisations construct themselves for people who cannot be given a CPR number; the CPR office holds no data on them. CPR-administrationen, *Erstatningspersonnummer i eksterne systemer* (cpr.dk, current): *"Der er nogle tilfælde behov, i den private sektor og hos offentlige myndigheder, for at kunne arbejde med 10-cifrede personnumre – såkaldte erstatningspersonnumre - for personer, der ikke kan tildeles et egentligt personnummer."* The structure is only recommended: *"CPR-kontoret anbefaler myndigheder og virksomheder kun at konstruere og benytte erstatningspersonnumre, som ikke kan forveksles med egentlige personnumre. Dette kan f.eks. ske ved at anvende en opbygning af erstatningspersonnummeret, hvor første ciffer i fødselsdatoen forhøjes med 6."* The office\'s table (*Skema over erstatningspersonnummerets opbygning*) gives the raised day field as 61–91, and `DK\\Cpr` refuses such a day as `InvalidDate`. No `matches` predicate: the construction is a recommendation, numbers built another way are as lawful, and there is no check digit, so a value of the recommended shape cannot be told from a CPR number whose first day digit was mistyped. The health service\'s eCPR (`dk-ecpr`) is a different construction.',
                'source_reference' => 'docs/reference/dk.md#dk-cpr-provenance',
            ],
            [
                'id' => 'dk-ecpr',
                'iso' => 'DK',
                'name' => 'eCPR replacement number (X-eCPR and D-eCPR)',
                'localName' => 'erstatnings-CPR-nummer (eCPR)',
                'relatedType' => DkCpr::class,
                // Sourced format (Sundhedsdatastyrelsen, eCPR - Formater): DDMMYYCAAG, a
                // real date in the century C gives, C one of 1/7 (X-eCPR) or 0/5/6 (D-eCPR), two
                // letters A-Z and a sex digit. No check digit exists. It can never claim a valid
                // CPR: it needs two letters.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as DK\Cpr does (whitespace and `-`) so classify() and
                    // Cpr::check() agree.
                    $normalized = preg_replace('/[\s\-]+/', '', $value) ?? $value;
                    if (preg_match('/^(\d{2})(\d{2})(\d{2})([01567])[A-Z]{2}\d$/', $normalized, $m) !== 1) {
                        return false;
                    }

                    // C: 1 (X) and 0 (D) the 1900s, 7 (X) and 6 (D) the 2000s, 5 (D) born before
                    // 1900, read as the 1800s.
                    $century = match ($m[4]) {
                        '5' => 1800,
                        '0', '1' => 1900,
                        default => 2000,
                    };

                    return checkdate((int) $m[2], (int) $m[1], $century + (int) $m[3]);
                },
                'reason' => 'The replacement number the Danish health service gives a patient who has no CPR number: X-eCPR numbers come from Sundhedsdatastyrelsen\'s national eCPR register, D-eCPR numbers are issued locally by regions and practices. Sundhedsdatastyrelsen, *eCPR - Formater (X-eCPR og D-eCPR)* (NSP wiki, v1.0 published 2023-11-02): *"Der er overordnet defineret to aftalte formater for eCPR-numre i sundhedsvæsenet: X-eCPR og D-eCPR. De to formater er begge defineret på formlen DDMMYYCAAG og differentierer kun på den tilladte værdi af C."* and *"Formatet X-eCPR: DDMMYYCAAG DDMMYY Dato, måned og år svarende til personens fødselsdato. Ved ukendt fødselsdato benyttes oprettelsesdatoen for eCPR-nummeret. C Angiver århundrede: 1 for 1900-1999 og 7 for 2000-2099 AA Bogstaver A-Z. G Køn, ulige ciffer for mænd og lige for kvinder"* For D-eCPR the century digit is 0 (born 1900–1999), 5 (born before 1900) or 6 (born after 1999). `DK\\Cpr` accepts digits only, so an eCPR was `InvalidFormat`, indistinguishable from a typo. The matcher normalises as `DK\\Cpr` does (whitespace and `-`) and claims six digits forming a real date in the century the C digit gives, a C digit 0, 1, 5, 6 or 7, two capitals A–Z and a digit; the six specimens the page prints all satisfy it. It cannot claim a valid CPR, by construction: it needs two letters, and `DK\\Cpr` consults it only at its format rejection. RESIDUAL: (a) there is no check digit, so a mistyped eCPR whose letters and date survive is still claimed; (b) born before 1900 is read as the 1800s; (c) lower-case letters and Æ, Ø, Å are not claimed, as the format says A–Z; (d) the date is checked as a calendar date only — the matcher has no reference date, so a future one is claimed; (e) Issued-number verification is unavailable: a personal identifier with no public existence oracle.',
                'source_reference' => 'docs/reference/dk.md#dk-cpr-provenance',
            ],
            [
                'id' => 'fi-satu',
                'iso' => 'FI',
                'name' => 'electronic identification number',
                'localName' => 'sähköinen asiointitunnus',
                'relatedType' => FiHetu::class,
                // Sourced shape and check (Act 661/2009 63 §; Decree 128/2010 3 §): eight
                // digits and a check character, the eight-digit number mod 31 read through the
                // remainder table of 2 § 4, the henkilötunnus's own (FI\Hetu, fi.hetu). It can never
                // claim a valid HETU: nine characters, not eleven.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as FI\Hetu does (whitespace stripped, upper-cased) so
                    // classify() and Hetu::check() agree.
                    $normalized = strtoupper(preg_replace('/\s+/', '', $value) ?? $value);
                    if (preg_match('/^(\d{8})([0-9A-Z])$/', $normalized, $m) !== 1) {
                        return false;
                    }

                    return $m[2] === '0123456789ABCDEFHJKLMNPRSTUVWXY'[(int) $m[1] % 31];
                },
                'reason' => 'The electronic identification number Digi- ja väestötietovirasto (DVV) forms from a technical identifier in the population information system — distinct from the henkilötunnus `FI\\Hetu` models. Laki väestötietojärjestelmästä ja Digi- ja väestötietoviraston varmennepalveluista (661/2009) 63 § (Finlex, in force): *"Digi- ja väestötietovirasto muuttaa teknisen tunnistetiedon yksilölliseksi sähköiseksi asiointitunnukseksi, kun:"* … *"Tekninen tunnistetieto ja sähköinen asiointitunnus muodostuvat kahdeksasta satunnaisesti valitusta numerosta sekä tarkistusmerkistä."* Valtioneuvoston asetus väestötietojärjestelmästä (128/2010) 3 § gives the check: *"tarkoitetun teknisen tunnistetiedon ja sähköisen asiointitunnuksen tarkistusmerkki on numero tai kirjain. Tarkistusmerkki saadaan jakamalla kahdeksannumeroinen luku 31:llä, jolloin tarkistusmerkki määräytyy 2 §:n 4 momentin mukaisesti."* — 2 § 4 is the henkilötunnus\'s own remainder table. `FI\\Hetu` refused nine characters as `InvalidLength`, indistinguishable from a typo. The matcher normalises as `FI\\Hetu` does (whitespace stripped, upper-cased) and claims eight digits followed by the character that table gives for their value mod 31. It cannot claim a valid HETU, by construction: nine characters against eleven, and `FI\\Hetu` consults it only at its length rejection. RESIDUAL: (a) the internal technical identifier has the same shape and is labelled this class; (b) one nine-character string of the shape in 31 passes the check; (c) Issued-number verification is unavailable: a personal identifier with no public existence oracle.',
                'source_reference' => 'docs/reference/fi.md#fi-hetu-provenance',
            ],
            [
                'id' => 'fi-kanta-temporary-identifier',
                'iso' => 'FI',
                'name' => 'temporary personal identifier (Kanta services)',
                'localName' => 'tilapäinen yksilöintitunnus',
                'relatedType' => FiHetu::class,
                'reason' => 'The identifier a health or social-care organisation gives a client whose henkilötunnus is not known; each organisation issues its own. Kela, Kanta-palvelut, *Testimateriaali* (kanta.fi, last updated 20.10.2026): *"Tilapäisten yksilöintitunnusten hallinnoinnista vastaa jokainen organisaatio itse, eikä Kela anna niitä asiakkailleen."* and *"Tilapäisten yksilöintitunnusten OID-tarkenteet ovat muotoa: 1.2.246.10.y-tunnus.22.vuosi.tilapäinen yksilöintitunnus 1.2.246.10.y-tunnus.10.toimipaikka.22.vuosi.tilapäinen yksilöintitunnus."* — an OID whose last arc the organisation defines. `FI\\Hetu` refuses a dotted OID as `InvalidFormat`. No `matches` predicate: only the OID wrapper is published, how the business ID is written in its arc is shown only by examples in the national OID guide of 2007, and the temporary identifier itself has no published shape, so a bare one cannot be recognised.',
                'source_reference' => 'docs/reference/fi.md#fi-hetu-provenance',
            ],
            [
                'id' => 'fi-veronumero',
                'iso' => 'FI',
                'name' => '12-digit tax number',
                'localName' => 'veronumero',
                'relatedType' => FiHetu::class,
                'reason' => 'Select `fi.veronumero` for the twelve-digit individual tax number used in construction and shipbuilding. Its structural check preserves all zeros. Register membership requires separate evidence. HETU identifies a distinct field. See fi.veronumero.',
                'source_reference' => 'docs/reference/fi.md#fi-hetu-provenance',
            ],
            [
                'id' => 'fr-numero-fiscal',
                'iso' => 'FR',
                'name' => 'tax number of an individual (numéro fiscal, SPI)',
                'localName' => 'numéro fiscal (SPI)',
                'relatedType' => Nir::class,
                'reason' => 'Select `fr.nif` for the personal SPI. Its thirteen digits start with 0–3, and the final three equal the first ten modulo 511. Compact and the official 2–2–3–3–3 layout preserve leading zeros. The NIR and territorial TINs have separate scopes. See fr.nif.',
                'source_reference' => 'docs/reference/fr.md#fr-nir-provenance',
            ],
            [
                'id' => 'fr-ntt',
                'iso' => 'FR',
                'name' => 'temporary technical number of the DSN (NTT)',
                'localName' => 'numéro technique temporaire',
                'relatedType' => Nir::class,
                'reason' => 'The identifier an employer creates, in the format the DSN norm prescribes, to declare an employee whose NIR or NIA it does not yet know. *NEODeS Cahier technique DSN* CT2026.1.2 (2025-12-24, written by the Cnav and published by GIP-MDS on net-entreprises.fr; unchanged in CT2027.1.2): *"Le NTT est un identifiant technique unique et invariant permettant à l\'employeur de déclarer, dans un temps limité, un individu pour lequel il n\'aurait pas connaissance du Numéro d\'Inscription au Répertoire ou du Numéro d\'Identification d\'Attente au moment de l\'émission d\'une DSN."* and *"Il est composé du code sexe de la personne physique qui doit être égal à 1 ou 2, suivi du SIREN de l\'entreprise et d\'un identifiant unique et pérenne de l\'individu dans l\'entreprise, comme le Matricule du salarié dans l\'entreprise par exemple. Il ne peut pas contenir de caractères "espace"."* The rubric\'s checks add *"CCH-13 : Le « Numéro technique temporaire - S21.G00.30.020 » est composé de la valeur déclarée dans la rubrique « SIREN - S21.G00.06.001 » de la 2ème à la 10ème position."* and type it `X [11,40]`. `FR\\Nir` refuses an NTT as `InvalidFormat`, `InvalidLength` or, at fifteen digits, `InvalidChecksum`. No `matches` predicate: a fifteen-digit NTT starts with 1 or 2 like a NIR and reaches `FR\\Nir`\'s key check, so it can coincide with a valid NIR; at the other widths the shape (a sex code, a SIREN, then 1 to 30 further characters) is broad enough to claim many mistyped values, thirteen-digit ones with the shape of the numéro fiscal among them.',
                'source_reference' => 'docs/reference/fr.md#fr-nir-provenance',
            ],
            [
                'id' => 'hu-taj',
                'iso' => 'HU',
                'name' => 'social-security identification code (TAJ number)',
                'localName' => 'Társadalombiztosítási Azonosító Jel (TAJ szám)',
                'relatedType' => HuAdoazonosito::class,
                // Sourced shape and check (1996. évi XX. törvény, 2. számú melléklet): nine
                // digits, the ninth the CDV over the first eight weighted 3 (odd places) and 7 (even
                // places), mod 10. It can never claim a valid adóazonosító jel: nine digits, not ten.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as HU\Adoazonosito does (whitespace and `-`) so classify()
                    // and Adoazonosito::check() agree.
                    $digits = preg_replace('/[\s\-]+/', '', $value) ?? $value;

                    return preg_match('/^\d{9}$/', $digits) === 1
                        && Weighted::sum($digits, [3, 7, 3, 7, 3, 7, 3, 7]) % 10 === (int) $digits[8];
                },
                'reason' => 'The identification code of the health, social-security and pension registers — one of the three codes of the act whose first, the adóazonosító jel, `HU\\Adoazonosito` models. 1996. évi XX. törvény 6. § (2) (net.jogtar.hu consolidation, unofficial; the act is in force): *"Az egészségügyi, a szociális és a társadalombiztosítási és a magánnyugdíj rendszerrel kapcsolatos nyilvántartások azonosító kódja a Társadalombiztosítási Azonosító Jel (a továbbiakban: TAJ szám), melynek képzési szabályait a törvény 2. számú melléklete tartalmazza."* Annex 2: *"A TAJ szám egy kilenc számjegyből álló szám, amelyben az első nyolc számjegy egy folyamatosan kiadott egyszerű sorszám, amely mindig az előző, utoljára kiadott sorszámból egy hozzáadásával keletkezik. A kilencedik számjegy ellenőrző ún. CDV kód, melynek képzési algoritmusa az alábbi:"* *"A TAJ szám első nyolc számjegyéből a páratlan helyen állókat hárommal, a páros helyen állókat héttel szorozzuk, és a szorzatokat összeadjuk. Az összeget tízzel elosztva a maradékot tekintjük a kilencedik, azaz CDV kódnak."* `HU\\Adoazonosito` (ten digits) refused a TAJ number as `InvalidLength`, indistinguishable from a typo. The matcher normalises as that type does (whitespace and `-`) and claims nine digits whose ninth is that CDV. It cannot claim a valid adóazonosító jel, by construction: nine digits against ten, and the type consults it only at its length rejection. RESIDUAL: (a) the CDV lets 1 in 10 nine-digit strings through, so an adóazonosító jel that lost its last digit and whose ninth digit happens to be the CDV is labelled this class — the reason widens, never validity; (b) Issued-number verification is unavailable: a personal identifier with no public existence oracle and no official specimen.',
                'source_reference' => 'docs/reference/hu.md#hu-adoazonosito-provenance',
            ],
            [
                'id' => 'hu-szemelyi-azonosito',
                'iso' => 'HU',
                'name' => 'personal identification code of the population register',
                'localName' => 'személyi azonosító',
                'relatedType' => HuAdoazonosito::class,
                // Sourced shape and check (1996. évi XX. törvény, 3. számú melléklet): eleven
                // digits; part I (born before 1997): first digit 1-8, YYMMDD, serial, check = the
                // sum of i x digit i mod 11; part II (born after 1996): first digit 1-4, the weights
                // reversed. Remainder 10 is never allocated. It can never claim a valid adóazonosító
                // jel: eleven digits, not ten.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as HU\Adoazonosito does (whitespace and `-`) so classify()
                    // and Adoazonosito::check() agree.
                    $digits = preg_replace('/[\s\-]+/', '', $value) ?? $value;
                    if (preg_match('/^([1-8])(\d{2})(\d{2})(\d{2})\d{4}$/', $digits, $m) !== 1) {
                        return false;
                    }
                    $first = (int) $m[1];
                    $yy = (int) $m[2];
                    $month = (int) $m[3];
                    $day = (int) $m[4];
                    $check = (int) $digits[10];

                    // Part I, born before 1 January 1997: 1, 2, 5, 6 born after 1 January 1900,
                    // 3, 4, 7, 8 before; weights 1..10. A remainder of 10 never equals a digit.
                    $year = in_array($first, [1, 2, 5, 6], true) ? 1900 + $yy : 1800 + $yy;
                    if ($year <= 1996 && checkdate($month, $day, $year)
                        && Weighted::sum($digits, [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]) % 11 === $check) {
                        return true;
                    }

                    // Part II, born after 31 December 1996: 1, 2 for 1997-1999, 3, 4 after 1999;
                    // the weights run 10..1.
                    if ($first > 4 || ($first <= 2 && $yy < 97)) {
                        return false;
                    }
                    $year = $first <= 2 ? 1900 + $yy : 2000 + $yy;

                    return checkdate($month, $day, $year)
                        && Weighted::sum($digits, [10, 9, 8, 7, 6, 5, 4, 3, 2, 1]) % 11 === $check;
                },
                'reason' => 'The identification code of the personal-data and address register — the third code of the same act, distinct from the adóazonosító jel and the TAJ number. 1996. évi XX. törvény 6. § (3): *"A személyiadat- és lakcímnyilvántartás azonosító kódja a személyi azonosító, melynek képzési szabályait a törvény 3. számú melléklete tartalmazza."* Annex 3, part I, for those born before 1 January 1997: *"1. A személyi azonosító tizenegy jegyű szám."* The first digit gives sex, century and nationality (1–4 Hungarian, 5–8 not; 1, 2, 5, 6 born after 1 January 1900); *"b) a 2–7. számjegyek a polgár születési évének utolsó két számjegyét, a születés hónapját és napját tartalmazzák;"* *"c) a 8–10. számjegyek az azonos napon születettek születési sorszáma;"* and *"3. A személyi azonosító 11. számjegyét úgy kell képezni, hogy a 2. a)–c) pontok szerint képzett tíz számjegy mindegyikét szorozni kell azzal a sorszámmal, ahányadik helyet foglalja el a személyi azonosítón belül."* *"Az így kapott szorzatokat össze kell adni és az összeget tizeneggyel osztani. Az osztás maradéka a 11. számjeggyel lesz egyenlő. A 2. c) pont szerinti születési sorszám nem osztható ki, ha tizeneggyel való osztás maradéka egyenlő tízzel."* Part II, for those born after 31 December 1996, has first digit 1 or 2 for 1997–1999 and 3 or 4 after, and reverses the weights: *"3. A személyi azonosító 11. számjegyét úgy kell képezni, hogy a 2. a)–c) pontok szerint képzett számjegy mindegyikét meg kell szorozni egy számmal, mégpedig a 10. helyen állót eggyel, a 9. helyen állót kettővel és így tovább. A szorzatokat össze kell adni, és az összeget tizeneggyel elosztani. A 2. c) pont szerinti születési sorszám nem osztható ki, ha a tizeneggyel való osztás maradéka egyenlő tízzel."* `HU\\Adoazonosito` (ten digits) refused it as `InvalidLength`. The matcher normalises as that type does (whitespace and `-`) and claims eleven digits that satisfy part I (first digit 1–8, a real date in the 1800s or in 1900–1996, ascending weights) or part II (first digit 1–4, a real date in 1997–1999 or the 2000s, descending weights), with the remainder as the eleventh digit. It cannot claim a valid adóazonosító jel, by construction: eleven digits against ten, consulted only at the length rejection. RESIDUAL: (a) part II does not repeat part I\'s sentence that the remainder is the eleventh digit; it is read so from its frame (it says how the eleventh digit is formed) and from its remainder-10 exclusion; (b) the date field is checked as a calendar date, which the annex implies (it holds the birth year, month and day) but does not state, and the matcher has no reference date, so a future date is claimed; (c) for first digit 3 or 4 both readings, part I in the 1800s and part II in the 2000s, are tried; (d) at `HU\\Vat`, about 1 in 10 of these codes begin with eight digits that pass the törzsszám check and are labelled `hu-adoszam-full` there; (e) Issued-number verification is unavailable: a personal identifier with no public existence oracle.',
                'source_reference' => 'docs/reference/hu.md#hu-adoazonosito-provenance',
            ],
            [
                'id' => 'ie-chy-number',
                'iso' => 'IE',
                'name' => 'charitable tax exemption number (CHY number)',
                'localName' => 'CHY number',
                'relatedType' => IeVat::class,
                'reason' => 'The reference number the Revenue Commissioners issue to a body granted charitable tax exemption — distinct from the Charities Regulator\'s registered charity number and from the VAT and PPS numbers. Revenue\'s current registration form for the Charitable Donations Scheme is for bodies that *"hold charitable tax exemption (a CHY or DCHY number)"* Only the superseded edition of Revenue\'s *Tax and Duty Manual Part 07-01-06* (last reviewed November 2021, read from a Wayback capture; the December 2025 edition drops the sentence) states a shape: *"When tax exemption is granted, the charity is issued with a reference number beginning with the letters CHY followed by a number of digits. This reference should be quoted in all correspondence with Revenue."* `IE\\Vat` requires a leading digit, so a CHY number is `InvalidFormat`. No `matches` predicate: the one shape sentence is in a superseded edition, which describes only the numbers issued while it was current and gives no length; the DCHY variant the form names has no stated shape; and no check exists. The width of 1 to 5 digits in Ireland\'s OECD sheet is secondary.',
                'source_reference' => 'docs/reference/ie.md#ie-vat-provenance',
            ],
            [
                'id' => 'lt-juridinio-asmens-kodas',
                'iso' => 'LT',
                'name' => 'legal-entity code',
                'localName' => 'juridinio asmens kodas',
                'relatedType' => LtVat::class,
                'reason' => 'The code the Register of Legal Entities (VĮ Registrų centras) assigns to a legal entity, branch or representative office — not the nine-digit PVM code `LT\\Vat` models, which embeds a legacy form of it (docs/reference/lt.md#lt-vat-provenance). Register of Legal Entities regulations, Government Resolution No. 1407 of 2003 (read from a Wayback capture of e-seimas): *"17.1. juridinio asmens kodas ir iki Juridinių asmenų registro veiklos pradžios suteiktas juridinio asmens kodas;"* and *"100. Registre registruojamam juridiniam asmeniui, filialui ir atstovybei suteikiamas kodas, kurio struktūrą nustato Registro tvarkymo taisyklės."* Those management rules were not located; the shape (nine digits, weights 1–8 mod 11, remainder 10 never issued) is published only in Lithuania\'s OECD TIN sheet, which is secondary. No `matches` predicate: a code whose eighth digit is 1 passes `LT\\Vat`\'s checks and is accepted as a nine-digit VAT code, so the class is not disjoint from valid `LT\\Vat` values, and the others could be told from malformed values only by the secondary check. This is the identifier the OECD sheet\'s remainder-10 rule is about (docs/reference/lt.md#lt-vat-provenance).',
                'source_reference' => 'docs/reference/lt.md#lt-vat-provenance',
            ],
            [
                'id' => 'lt-vmi-register-code',
                'iso' => 'LT',
                'name' => 'taxpayer code assigned by the Taxpayers\' Register',
                'localName' => 'Registro suteiktas identifikacinis numeris',
                'relatedType' => LtVat::class,
                'reason' => 'The identification number the State Tax Inspectorate\'s Taxpayers\' Register gives a taxpayer that has no legal-entity code, personal code or foreigner code. VMI order VA-95 as restated by order VA-63 of 2022-07-12, *Mokesčių mokėtojo identifikacinio kodo suteikimo ir naudojimo taisyklės* (read from a Wayback capture of e-seimas): *"6. Registre registruojamo mokesčių mokėtojo identifikaciniu kodu pagal eiliškumą yra laikomas:"* … *"6.4. kitais atvejais, kai mokesčių mokėtojui nesuteiktas 6.1–6.3 papunkčiuose nurodytas kodas, pagal Registro suteiktą identifikacinį numerį, kurį sudaro dešimties skaitmenų unikali skaičių seka."* `LT\\Vat` (nine or twelve digits) and `LT\\AsmensKodas` (eleven) refuse ten digits as `InvalidLength`. No `matches` predicate: ten digits is the only published property, with no check digit, so every ten-digit string would be claimed. RESIDUAL: VMI order VA-46 builds twelve-digit VAT codes from a ten-character sequence (docs/reference/lt.md#lt-vat-provenance); whether that sequence is this number is not stated.',
                'source_reference' => 'docs/reference/lt.md#lt-vat-provenance',
            ],
            [
                'id' => 'lu-numero-dossier',
                'iso' => 'LU',
                'name' => 'personal tax dossier number',
                'localName' => 'numéro de dossier',
                'relatedType' => LuMatricule::class,
                'reason' => 'The eleven-digit file number the Administration des contributions directes gives every taxable natural person — distinct from the thirteen-digit matricule `LU\\Matricule` models. ACD, *Numéro de dossier - Matricule - NIF ou TIN* (impotsdirects.public.lu, last updated 22/08/2022): *"Afin d\'optimiser la gestion des dossiers fiscaux et le traitement des paiements, l\'Administration des contributions directes (ACD) attribue des numéros de dossier pour toutes les personnes physiques imposables au Luxembourg."* *"Les personnes physiques imposables individuellement sont immatriculées avec un numéro de dossier individuel à 11 chiffres de la forme xxxx 01xx xxx."* and *"Les personnes imposables collectivement (conjoints ou partenaires) se voient également attribuer un numéro de dossier commun à 11 chiffres de la forme xxxx 00xx xxx"* `LU\\Matricule` refuses it as `InvalidLength`. No `matches` predicate: the 00/01 pair in positions 5–6 is the only published feature and there is no check digit, so about 2 in 100 random eleven-digit values would be claimed; a dossier number whose positions 7–8 read 00–31 already satisfies the `lu-historical-matricule` matcher 2 times in 11 and is labelled that class (its residual (a)).',
                'source_reference' => 'docs/reference/lu.md#lu-matricule-provenance',
            ],
            [
                'id' => 'mt-social-security-number',
                'iso' => 'MT',
                'name' => 'social security number',
                'localName' => 'Social Security Number (formerly N.I. Number)',
                'relatedType' => MtIdentityCard::class,
                'reason' => 'The number the Department of Social Security registers individuals by under the Social Security Act (Cap. 318). DSS, *Social Security Number* (socialsecurity.gov.mt, dated 01/02/2026): *"A Social Security Number (formerly National Insurance or N.I. Number) registers individuals under the Social Security Act (Cap. 318.) and is required for paying social security contributions."* *"Since October 2016, citizens holding a Maltese Identity Card (M, L, G, H series) are no longer issued a separate Social Security Number, but instead the person’s Identity Card number is used instead."* *"Nevertheless, employees and self-employed persons with a Maltese Residence Card ending in ‘A’, or those without a permanent Maltese Residence Card, are required to be issued a Social Security Number."* For holders of a Maltese identity card the number is the card number, which `MT\\IdentityCard` validates; for the others no shape is published. No `matches` predicate: without a published shape neither the point where `MT\\IdentityCard` would meet the number nor its disjointness from valid identity-card numbers can be argued.',
                'source_reference' => 'docs/reference/mt.md#mt-identity-card-provenance',
            ],
            [
                'id' => 'nl-a-nummer',
                'iso' => 'NL',
                'name' => 'administration number (A-nummer)',
                'localName' => 'administratienummer',
                'relatedType' => NlBsn::class,
                // Sourced shape (RvIG Logisch Ontwerp BRP, element 01.10): ten digits, a0 not
                // 0, no two equal adjacent digits, digit sum 0 or 5 mod 11, and the sum of 2^i x a_i
                // divisible by 11. It can never claim a valid BSN: ten digits, not eight or nine.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as NL\Bsn does (whitespace, `.` and `-`) so classify() and
                    // Bsn::check() agree.
                    $digits = preg_replace('/[\s.\-]+/', '', $value) ?? $value;
                    if (preg_match('/^[1-9]\d{9}$/', $digits) !== 1 || preg_match('/(\d)\1/', $digits) === 1) {
                        return false;
                    }

                    return in_array(Weighted::sum($digits, [1, 1, 1, 1, 1, 1, 1, 1, 1, 1]) % 11, [0, 5], true)
                        && Weighted::sum($digits, [1, 2, 4, 8, 16, 32, 64, 128, 256, 512]) % 11 === 0;
                },
                'reason' => 'The administration number of the basisregistratie personen — distinct from the BSN `NL\\Bsn` models, and kept until a date set by royal decree. Wet basisregistratie personen art. 4.9 (wetten.overheid.nl, in force from 01-10-2026): *"1 Naast de in artikel 2.7 bedoelde algemene gegevens worden tot een bij koninklijk besluit te bepalen datum over de op grond van hoofdstuk 2, afdeling 1, paragraaf 2 ingeschreven personen de volgende algemene gegevens opgenomen: a. het administratienummer van de ingeschrevene;"* The register\'s specification, RvIG *Logisch Ontwerp BRP* versie 2026.Q3 (1 juli 2026): *"Elementnummer 01.10 Elementnaam A‑nummer Toelichting Het administratienummer, bedoeld in artikel 4.9 van de Wet BRP. Lengte 10 Type Numeriek"* with the conditions `Indien het nummer per cijfer wordt aangeduid (a0 a1 a2 a3 a4 a5 a6 a7 a8 a9), dan zijn de volgende voorwaarden te controleren: • a0 is altijd ongelijk aan nul "0"; • 2 opeenvolgende cijfers zijn ongelijk; • a0+a1+…+a9 is deelbaar door 11, met rest 0 of 5; • (1*a0)+(2*a1)+(4*a2)+…+(512*a9) is deelbaar door 11;` `NL\\Bsn` (eight or nine digits) refused it as `InvalidLength`, indistinguishable from a typo. The matcher normalises as `NL\\Bsn` does (whitespace, `.` and `-`) and claims ten digits meeting the first four conditions, which about 6 in 1,000 random ten-digit strings do. It cannot claim a valid BSN, by construction: ten digits against at most nine, consulted only at the length rejection. RESIDUAL: (a) uniqueness, the fifth condition, cannot be checked offline; (b) a V-nummer (`nl-v-nummer`, also ten digits) that happens to meet the conditions is labelled this class; (c) Issued-number verification is unavailable: a personal identifier with no public existence oracle.',
                'source_reference' => 'docs/reference/nl.md#nl-bsn-provenance',
            ],
            [
                'id' => 'nl-v-nummer',
                'iso' => 'NL',
                'name' => 'foreign national number (V-nummer)',
                'localName' => 'V-nummer',
                'relatedType' => NlBsn::class,
                'reason' => 'The number the Immigratie- en Naturalisatiedienst gives everyone who applies for a residence permit. IND, *Uw (oude) verblijfsvergunning* (Publicatie-nr. 1320, Januari 2025): *"V-nummer: onderaan de verblijfsvergunning staan de tien cijfers van uw V-nummer. Dat nummer staat achter de letters VNR."* IND, frequently asked questions: *"What is the V-number? V-number stands for foreign national number. Anyone who applies for a residence permit will be given this number. You\'ll find the number in the letters from the IND. You will also find it on the back of your residence card, after the letters VNR at the bottom."* `NL\\Bsn` refuses ten digits as `InvalidLength`. No `matches` predicate: ten digits is the only published property, with no check digit, so every ten-digit string would be claimed, and the A-nummer (`nl-a-nummer`) has the same width.',
                'source_reference' => 'docs/reference/nl.md#nl-bsn-provenance',
            ],
            [
                'id' => 'pt-cc-document-number',
                'iso' => 'PT',
                'name' => 'Cartão de Cidadão document number',
                'localName' => 'número de documento do cartão de cidadão',
                'relatedType' => PtVat::class,
                // Sourced shape and check (Lei 7/2007 art. 17.º; AMA, Validação de Número de
                // Documento do Cartão de Cidadão v1.0): the 8-digit civil number, its check digit, a
                // two-character version A-Z/0-9 and a check digit over all twelve characters (A=10 ..
                // Z=35, every second from the right doubled, 9 subtracted above 9, sum mod 10 = 0).
                // It can never claim a valid NIF: twelve characters, not nine.
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as PT\Vat does (VatSeparators + leading-PT strip) so
                    // classify() and Vat::check() agree.
                    $normalized = VatSeparators::strip($value);
                    if (str_starts_with($normalized, 'PT')) {
                        $normalized = substr($normalized, 2);
                    }
                    if (preg_match('/^\d{9}[A-Z0-9]{2}\d$/', $normalized) !== 1) {
                        return false;
                    }

                    $sum = 0;
                    foreach (str_split(strrev($normalized)) as $i => $char) {
                        $digit = ctype_digit($char) ? (int) $char : ord($char) - 55;
                        if ($i % 2 === 1) {
                            $digit *= 2;
                            if ($digit > 9) {
                                $digit -= 9;
                            }
                        }
                        $sum += $digit;
                    }

                    return $sum % 10 === 0;
                },
                'reason' => 'The document number of a Portuguese citizen card: the holder\'s civil identification number, its check digit, a two-character version and a check digit over the whole; it changes with each card and is distinct from the NIF `PT\\Vat` models. Lei n.º 7/2007 (consolidated text on diariodarepublica.pt, latest amendment Lei n.º 19-A/2024): *"Artigo 17.º Número de documento e número de versão do cartão de cidadão 1 - A cada cartão de cidadão é atribuído um número de documento, constituído por três caracteres, sendo dois alfanuméricos e um dígito de controlo, antecedidos pelo número de identificação civil do respectivo titular."* The Agência para a Modernização Administrativa, *Validação de Número de Documento do Cartão de Cidadão* (versão 1.0, 26 January 2009), gives the format, *"O número de documento é constituído por 4 elementos distintos, sendo que se encontra visível na parte frontal do Cartão de Cidadão. Formato: DDDDDDDD C AAT Onde: D- Número de Identificação Civil [0.. 9] C – Check Digit do Número de Identificação Civil [0.. 9] A – Versão [A.. Z, 0.. 9] T – Check Digit Número de Documento [0.. 9]"*, and the check, *"1. Efectuando uma contagem da direita para a esquerda do número de documento, duplicar o valor de cada 2º elemento, sendo que as letras deverão ser substituídas de acordo com a tabela de conversão presente neste documento; 2. No caso do resultado da duplicação ser igual ou superior a 10, subtrair 9 ao seu valor; 3. Somar a totalidade dos valores obtidos; 4. Ao valor obtido, deve-se calcular o resto da sua divisão por 10, sendo que se esse valor for 0 o número de documento é válido."*, with letters converted A=10 to Z=35; its worked example, *"Como exemplo, e usando o número de documento 00000000 0 ZZ4"*, is valid by that check. `PT\\Vat` refused it as `InvalidFormat` (a letter in the version) or `InvalidLength` (an all-digit version), indistinguishable from a typo. The matcher normalises as `PT\\Vat` does (`VatSeparators`, optional `PT`) and claims nine digits, two characters from A–Z and 0–9 and a digit, the twelve passing AMA\'s check. It cannot claim a valid NIF, by construction: twelve characters against nine, consulted only at the format and length rejections. RESIDUAL: (a) the civil number\'s own check digit C is not checked, as no document read states its algorithm; (b) the whole-number check lets 1 in 10 strings of the shape through; (c) Issued-number verification is unavailable: no public existence oracle. The independent pt.citizen_card validator (docs/reference/pt.md#pt-citizen-card-provenance) covers the documented card profile. This VAT matcher retains the VAT parser’s historical separator and prefix recognition.',
                'source_reference' => 'docs/reference/pt.md#pt-vat-provenance',
            ],
            [
                'id' => 'pt-nic',
                'iso' => 'PT',
                'name' => 'civil identification number',
                'localName' => 'número de identificação civil',
                'relatedType' => PtVat::class,
                'reason' => 'The civil identification number of a Portuguese citizen — distinct from the NIF `PT\\Vat` models, and the first part of the citizen card\'s document number (`pt-cc-document-number`). Lei n.º 7/2007 art. 2.º: *"Artigo 2.º Definição O cartão de cidadão é um documento autêntico que contém os dados de cada cidadão relevantes para a sua identificação e inclui o número de identificação civil, o número de identificação fiscal, o número de utente dos serviços de saúde e o número de identificação da segurança social."* AMA\'s validation note gives its width inside the document number: *"D- Número de Identificação Civil [0.. 9] C – Check Digit do Número de Identificação Civil [0.. 9]"* `PT\\Vat` refuses eight digits as `InvalidLength`. No `matches` predicate: eight digits is the only published property, and the nine-digit form with its check digit has the NIF\'s width while that check digit\'s algorithm is not stated, so it cannot be shown disjoint from valid NIFs.',
                'source_reference' => 'docs/reference/pt.md#pt-vat-provenance',
            ],
            [
                'id' => 'pt-niss',
                'iso' => 'PT',
                'name' => 'social-security identification number (NISS)',
                'localName' => 'número de identificação da segurança social',
                'relatedType' => PtVat::class,
                'reason' => 'The number of the social-security system — distinct from the NIF `PT\\Vat` models. Portaria n.º 1483/2004 (Diário da República I-B n.º 299, 2004-12-23; in force): *"5.o O número de identificação de segurança social é constituído por 11 dígitos, sendo iniciado pelos n.os 1 ou 2, consoante se trate, respectivamente, de pessoa singular ou de pessoa colectiva."* `PT\\Vat` refuses eleven digits as `InvalidLength`. No `matches` predicate: eleven digits with a first digit of 1 or 2 is the whole of the published shape, with no check digit, so every such string would be claimed, a mistyped NIF included (a natural person\'s NIF begins with 1 to 4).',
                'source_reference' => 'docs/reference/pt.md#pt-vat-provenance',
            ],
            [
                'id' => 'pt-sns-utente',
                'iso' => 'PT',
                'name' => 'SNS user number',
                'localName' => 'número de identificação do utente',
                'relatedType' => PtVat::class,
                'reason' => 'The user number of the Serviço Nacional de Saúde. Portaria n.º 981/95 (Diário da República I-B n.º 188, 1995-08-16; in force; read on diariodarepublica.pt): *"4.º O número de identificação do utente a que se refere o n.º 2 do artigo 6.º do Decreto-Lei n.º 198/95, de 29 de Julho, é composto por nove dígitos atribuídos sequencialmente, segundo o algoritmo que considera a diferença entre o n.º 9876543 e o número de utente identificado na região de saúde, sendo que o último é um dígito de controlo, de acordo com a Norma ISO 7064 (MOD 11-2)."* No `matches` predicate: it has the NIF\'s width, and about 1 in 10 values of its shape also passes the NIF\'s own check digit, so a matcher could sit only at `PT\\Vat`\'s checksum rejection and would still leave those values accepted as NIFs; the portaria also leaves open which digit carries the regional code and what a MOD 11-2 remainder of 10 becomes.',
                'source_reference' => 'docs/reference/pt.md#pt-vat-provenance',
            ],
            [
                'id' => 'se-organisationsnummer',
                'iso' => 'SE',
                'name' => 'organisationsnummer (legal-person identity number)',
                'localName' => 'organisationsnummer',
                'relatedType' => SePersonnummer::class,
                'reason' => 'The organisation identity is distinct from SE\\Personnummer and from the VAT envelope. Native SE\\Orgnr (se.orgnr, se.orgnr) now validates its ten-digit core, third digit at least2, named Skatteverket organisation-control arithmetic and qualified16-prefixed presentation. SFS1974:174 section4 names the identity and control; current Skatteverket guidance/PISA and calculator v1.0.6 qualify exact scope. This stable declaration remains for the personal-number boundary, with no matches predicate and no changed personal-number verdict. GD purposes, allocation, exact legal form and historical/all-issued coverage remain unverified; native implementation is available.',
                'source_reference' => 'docs/reference/se.md#se-personnummer-provenance',
            ],
            [
                'id' => 'se-reservnummer',
                'iso' => 'SE',
                'name' => 'healthcare reserve number (reservnummer)',
                'localName' => 'reservnummer',
                'relatedType' => SePersonnummer::class,
                'reason' => 'A temporary person identifier regions and care providers issue to link a patient with their records when the personnummer or samordningsnummer is missing or unknown. Socialstyrelsen, *Stöd vid rapportering till patientregistret* (2025-12-18): *"Patientens personnummer ska anges vid samtliga vårdtillfällen. Om patienten inte har något personnummer får det ersättas av samordningsnummer eller reservnummer."* and *"Reservnummer är ett tillfälligt person-id som huvudsakligen används för att kunna koppla samman patient och dennes vårddokumentation när personnummer eller samordningsnummer saknas eller är okänt. Om det reservnummer som använts är längre än tolv tecken så ska det trunkeras till tolv tecken innan rapportering till patientregistret."* Socialstyrelsen holds the register but does not issue the number, and no national format is published: the formats are regional and the length varies, so no `matches` predicate is given. A letter-bearing reservnummer is `InvalidFormat` at `SE\\Personnummer`; a digits-only one gets whatever reason its digits produce.',
                'source_reference' => 'docs/reference/se.md#se-personnummer-provenance',
            ],
            [
                'id' => 'eu-sme-ex-number',
                'iso' => 'EU',
                'name' => 'cross-border SME exemption number (suffix EX)',
                'localName' => 'individual identification number with the suffix EX',
                'relatedType' => EuVat::class,
                // Decidable sub-case only (Directive 2006/112/EC art. 284(3), as replaced
                // by Directive (EU) 2020/285): the Member State may reuse the VAT number and add the
                // suffix EX, so a valid VAT number followed by EX is claimed. EU\Vat consults this
                // only after the national type refused the value, so it can never claim a valid
                // one; a suffix-only match would (IE1000000EX is a valid Irish VAT number).
                'matches' => static function (#[\SensitiveParameter] string $value): bool {
                    // Normalise exactly as EU\Vat does (VatSeparators, which also removes the
                    // hyphen of "-EX" and upper-cases) so classify() and EuVat::check() agree.
                    $normalized = VatSeparators::strip($value);
                    if (preg_match('/^([A-Z]{2}[0-9A-Z]+)EX$/', $normalized, $m) !== 1) {
                        return false;
                    }

                    // The base must be a valid VAT number of a member state. The recursion ends:
                    // each level is two characters shorter.
                    return EuVat::isValid($m[1]);
                },
                'reason' => 'The number by which the Member State of establishment identifies a small enterprise that uses the cross-border VAT exemption applying from 1 January 2025 — not a VAT number. Council Directive (EU) 2020/285 (OJ L 62, 2.3.2020), replacing art. 284 of Directive 2006/112/EC: the enterprise must *"be identified for the application of the exemption by an individual number in the Member State of establishment only."* *"Member States may use the individual VAT identification number already allocated to the taxable person in respect of that person’s obligations under the internal system or apply the structure of a VAT number or any other number for the purpose of the identification referred to in point (b) of the first subparagraph."* *"The individual identification number referred to in point (b) of the first subparagraph shall have the suffix “EX”, or the suffix “EX” shall be added to that number."* The Commission\'s explanatory notes (DG TAXUD, not legally binding) add *"EX number is not a VAT identification number as such. It is only used for the purpose of the functioning of the cross-border SME scheme."* The national VAT types and `EU\\Vat` refused a VAT number followed by EX as `InvalidFormat` or `InvalidLength`, indistinguishable from a typo. The matcher normalises as `EU\\Vat` does (`VatSeparators`, so the hyphen of `-EX` goes) and claims a value ending in EX whose remainder is a valid VAT number of a member state — the base the Directive lets a Member State reuse. `EU\\Vat` consults it only after the national type has refused the whole value, so it cannot claim a valid one; a match on the suffix alone would, because `IE\\Vat` accepts a suffix X on structure (docs/reference/ie.md#ie-vat-suffix-alphabet-and-contribution) and `IE1000000EX` is a valid Irish VAT number. Across one synthetic valid VAT number per member state, the number with EX added is never itself valid. This is the one place `EU\\Vat`\'s reason differs from its delegate\'s: the EX number is defined at Union level, as the OSS and IOSS numbers are. RESIDUAL: (a) a base other than the VAT number — the Directive also allows a number with a VAT number\'s structure or any other number, and no transposition read publishes one: Bulgaria (ЗДДС чл. 168ж) writes *"(11) За целите на регистрация за прилагане на режима за малки предприятия в Европейския съюз на лицето се издава идентификационен номер, пред който е поставен знакът "BG", а след него е поставено окончание "-EX"."* Poland (ustawa o VAT art. 113b) writes *"informuje podatnika o nadaniu indywidualnego numeru identyfikacyjnego poprzedzonego kodem PL i zawierającego kod EX, zwanego dalej „polskim numerem identyfikacyjnym EX”, na potrzeby korzystania ze zwolnienia, jeżeli:"* and Germany\'s UStG § 19a names the number without a format: *"Das Bundeszentralamt für Steuern erteilt für die Teilnahme an dem besonderen Meldeverfahren eine Kleinunternehmer-Identifikationsnummer."* — stays an ordinary malformed VAT number; (b) an EX anywhere but at the end, which Poland\'s wording (a number that contains EX) would allow, is not claimed; (c) the base is checked without the caller\'s reference date, so a personal-number VAT form whose validity depends on it is read at today\'s date; (d) DG TAXUD\'s SME-on-the-Web service is an existence oracle for EX numbers, not used (its holders are mostly natural persons).',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'eu-eori',
                'iso' => 'EU',
                'name' => 'EORI number (customs registration)',
                'localName' => 'Economic Operators Registration and Identification number',
                'relatedType' => EuVat::class,
                'reason' => 'The number a customs authority assigns to an economic operator to register it for customs purposes — not a VAT number, although a Member State may build it from one. Delegated Regulation (EU) 2015/2446 art. 1(18) (consolidated text of 2026-07-01): *"‘Economic Operators Registration and Identification number\' (EORI number) means an identification number, unique in the customs territory of the Union, assigned by a customs authority to an economic operator or to another person in order to register him for customs purposes;"* Implementing Regulation (EU) 2015/2447 art. 7: *"Only one EORI number shall be assigned in respect of each person."* *"The format and codes of the data stored in the EORI system are laid down in Annex 12-01."* Annex 12-01, Title II: *"1 EORI number The EORI number is structured as follows: Field Content Format 1 Identifier of the Member State (country code) a2 2 Unique identifier in a Member State an..15"* — a two-letter country code followed by up to 15 alphanumeric characters. The Commission\'s guidance (DG TAXUD, Ares(2023)7741322, not legally binding) leaves the composition to each state: *"Each MS has to decide whether a number already assigned (e.g., the VAT number) will be reused for composition of EORI number or a new one must be composed."* Where a state reuses its VAT number — the Commission\'s compilation of national implementations (2022) gives *"The EORI number is structured as follows: BE + the registration number of the Belgian Crossroads Bank for Enterprises (BE + 10 digits)."* and *"The EORI number for economic operators established in Portugal is ‘PT’ plus the tax identification number (NIF) already assigned by tax authorities."* — the EORI string is the VAT string and `EU\\Vat` accepts it as a VAT number; other EORI strings are refused with the national VAT type\'s reason, such as `InvalidLength` for `DE` and fifteen digits. No `matches` predicate: a reused VAT number is byte for byte a VAT number, and a country code with up to fifteen alphanumeric characters covers nearly every malformed VAT-like value, so no shape separates the class; the national sub-shapes the compilation lists (FR and a SIRET, NL and the fiscal number, BE third-country forms) rest on a secondary compilation. Native `EU\\Eori` now supplies a separate customs-envelope API (docs/reference/eu.md#eu-eori-provenance); this VAT-neighbour declaration retains the unresolved national formation and registration boundary. Issued-number evidence: the Commission\'s EORI validation service is an existence oracle; this declaration rejects nothing new. Complete national formation and registration remain deferred.',
                'source_reference' => 'docs/reference/eu.md#eu-vat-provenance-and-dispatch',
            ],
            [
                'id' => 'pl-regon',
                'iso' => 'PL',
                'name' => 'REGON statistical identification number',
                'localName' => 'numer identyfikacyjny REGON',
                'relatedType' => PlVat::class,
                'reason' => 'The GUS REGON entity/local-unit identity is distinct from the NIP this VAT neighbour models. Native PL\\Regon (pl.regon, pl.regon) now validates the separate9/14-digit forms and embedded parent under current Regulation30November2015 section12(3),(8) and GUS published BIR isRegonValid arithmetic. This stable declaration remains for the VAT boundary: PL\\Vat and EU\\Vat continue to refuse those widths as InvalidLength. It has no matches predicate, so no old verdict changes or existence inference follow. Historical/allocation and complete issued-population limits are recorded in pl.regon; native implementation is available.',
                'source_reference' => 'docs/reference/pl.md#pl-nip-vat-provenance',
            ],
        ];

        usort($entries, static fn (array $a, array $b): int => [$a['iso'], $a['name']] <=> [$b['iso'], $b['name']]);

        return $entries;
    }

    /**
     * Which declared unsupported class, if any, this input belongs to.
     *
     * A validator calls this when it is about to refuse a value, so it can say
     * *"this is a different real identifier"* instead of *"this is malformed"*
     * (see {@see \Stdnum\GenericInvalidReason::UnsupportedIdentifierClass}).
     *
     * Only entries carrying a `matches` predicate participate. That is
     * deliberate: a gap earns one only where its authority publishes a shape that
     * tells it apart — an EČP and a rodné číslo are told apart by a day offset,
     * but a Swedish GD number is indistinguishable from an organisationsnummer
     * without the register. An entry without a predicate stays a
     * documentation-only declaration, and the registry says so rather than
     * guessing.
     *
     * @param  class-string  $relatedType  The type doing the refusing.
     * @return UnsupportedEntry|null
     */
    public static function classify(string $relatedType, #[\SensitiveParameter] string $value): ?array
    {
        foreach (self::all() as $entry) {
            if ($entry['relatedType'] !== $relatedType || ! isset($entry['matches'])) {
                continue;
            }

            /** @var callable(string): bool $matches */
            $matches = $entry['matches'];
            if ($matches($value)) {
                return $entry;
            }
        }

        return null;
    }

    /**
     * True when the value is a declared unsupported class of the given type —
     * the boolean a validator's `check()` needs.
     *
     * @param  class-string  $relatedType
     */
    public static function isDeclaredClass(string $relatedType, #[\SensitiveParameter] string $value): bool
    {
        return self::classify($relatedType, $value) !== null;
    }
}
