# Switzerland

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Swiss VAT identifier (MWST)](#ch-vat-provenance)
- [Swiss addressing Postleitzahl](#ch-plz-provenance)
- [AHV number (AHVN13)](#ch-ahv-provenance)
- [Swiss enterprise UID structural validation and generation](#ch-uid-provenance)
- [Swiss passport numbers: eight-character envelope](#ch-passport-provenance)
- [Swiss QR Reference](#ch-qr-reference-provenance)

<a id="ch-vat-provenance"></a>

## Swiss VAT identifier (MWST)

`ch.vat` · `Stdnum\CH\Vat`

| Rule / fact | Grade | Source and bounded scope |
| --- | --- | --- |
| Exact Swiss VAT identity: UID with MWST designation; TVA/IVA alternatives; English VAT excluded | SOURCED | ESTV current UID/MWST page, reread 2026-11-08, quoted above |
| Dotted, compact and spaced marked invoice representations | SOURCED | ESTV presentation examples; illustrative numeric ending 789 is not a checksum anchor |
| VAT UID may differ from the entity UID for branches/group members | SOURCED | BFS Webservice 5 §3.2.25, printed p22, exact caveat above |
| Separate VAT identity/status/date fields and ESTV reporting competence | SOURCED | BFS Webservice 5 §3.2.25 and Annex A, printed pp21–22/46–47 |
| Three dated corporate VAT identities, active entries and official legal forms | SOURCED | Fixed BFS public records, independently acquired 2026-11-08 and retained with exact fields/UTC observations |
| UID structural formation and historical complete equation | SOURCED | ch.uid's exact UIDV/eCH identity and historical edition, within each documented domain |
| Complete equation's universal current/historical applicability in the embedded UID | CORROBORATED | ch.uid's bounded witnesses and historical qualification retained; `ch-vat-checksum-applicability` |
| Acceptance of checksum-correct leading/all-zero bodies beyond current exchange | UNSOURCED | Inherited structural acceptance policy; `ch-vat-leading-zero-domain` |

**Library policies.** Required explicit marker, MWST canonical normalization,
bounded ASCII grammar/tolerances, exact object identity, error precedence, masking,
safe exceptions, checksum-only corroboration and structural Faker composition are
API decisions. They do not turn structure into registration or holder proof.

**Facet.** Vat only, sourced to ESTV's explicitly designated tax identifier.
Company, Person and general Tax facets are not inferred from a value or holder.
No semantic extractor, NationalVatNumber, TemporalNationalVatNumber,
ExistenceVerifiable, active-status getter or production authority service is added.

**Neighbours.** Context-free enterprise UID is the unchanged sibling `ch.uid`;
AHV13 is `ch.ahv`, with generation still source-gated. Historical pre-UID VAT
numbers remain a separate declared gap without invented padding/conversion.
ADM, BUR and historical CH-ID remain outside this parser. A Swiss holder may also
possess another jurisdiction's tax identifiers; that fact does not create a CH
delegation in `EU\Vat` or a VIES route.

**Open limits.** Universal historical/current complete-checksum applicability,
global leading-zero allocation boundaries, reserved/unissued generation, historical
registration and holder-to-VAT relationships remain unverified. The parser may
accept unallocated/inactive values. A small corporate status corpus does not cover
every control residue, legal form, branch/group arrangement or historical period
and provides no population-wide false-negative guarantee. These gaps remain in the provenance inventory.

The Swiss Federal Tax Administration (ESTV) identifies the precise subject in its
current [Unternehmens-Identifikationsnummer (UID) page](https://www.estv.admin.ch/de/unternehmens-identifikationsnummer-uid),
reread 2026-11-08: “Die MWST-Nummer setzt sich zusammen aus der UID mit dem Zusatz
«MWST»”. The tax designation can also be French TVA or Italian IVA. Its explicit
English exclusion is: “Die englische Abkürzung (VAT) ist hingegen nicht erlaubt.”
These are rules about the Swiss MWST number, rather than a generic enterprise UID
or an EU VAT identifier.

The BFS [UID-register Webservice Schnittstelle 5.0 specification](https://dam-api.bfs.admin.ch/hub/api/dam/assets/24605175/master)
is dated October 2018, with revision 0.5 dated 14 November 2019. The current BFS
[UID technical-documentation route](https://www.bfs.admin.ch/de/unternehmensidentifikation-uid)
still links the [publication record](https://statistik.admin.ch/de/asset/24605175),
published 21 March 2023, supplying this edition; its date is retained
rather than relabelled as a new edition. Section 3.2.25, printed pages 21–22,
distinguishes VAT registration, VAT entry status and the separate `uidVat` field.
Its identity caveat is explicit: “Bei Nebensitzen oder Mitgliedern von MWST Gruppen
kann die uidVat aber von der UID abweichen.” The VAT-register search codes distinguish
registered versus unregistered and active versus deleted entries. Annex A maps the
VAT number and VAT status to separate VAT-register fields and reserves reporting
of VAT data to ESTV.

Dated BFS/ESTV VAT observations support the distinction between the enterprise UID and the separately reported VAT number.

<a id="ch-plz-provenance"></a>

## Swiss addressing Postleitzahl

`ch.plz` · `Stdnum\CH\Plz`

`ch.plz` covers the four-digit addressing code. The Swiss Post street-directory specification distinguishes the actual field “POSTLEITZAHL” / “Adressier-Postleitzahl” and prescribes “Gültige Werte: 1000–9999”. Its example is 3436 Zollbrück. The UPU gives four contiguous digits and prints 2544 Bettlach. **SOURCED** for decimal width and 1–9 in the first position. A zero in another position is significant. The directory’s additional indexing digits and immutable office key are separate fields. [Swiss Post, street-directory specification](https://www.post.ch/-/media/post/kundenadressen-pflegen/dokumente/Anleitung-Strassenverzeichnisse.pdf) · [UPU, Switzerland](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/cheEn.pdf)

**Territorial and historical limits.** Swiss routes include Liechtenstein and Büsingen. Campione d’Italia previously used 6911 and switched to Italian 22061 in 2020. The ability to parse 6911 does not attest current delivery there. Swiss military mail has a separate five-digit Militärleitzahl. Permanently stationed units can instead use an ordinary barracks postcode. Each remains in its own field. [Swiss Post, 60 years of postcodes, p. 31](https://www.post.ch/-/media/portal-opp/k/dokumente/prio/prio-01_2024.pdf?hash=FACA7484214B15EB74C7C4C93BA36AF0&sc_lang=en) · [Swiss Post, military addressing](https://www.post.ch/-/media/post/pk/dokumente/versenden-richtige-adressierung.pdf?la=de)

**Generation.** A single draw in 1000–9999 constructs a four-digit routing shape. The upper structural limit is distinct from the largest allocated locality code. Assignment and special-use categories require a dated directory.

<a id="ch-ahv-provenance"></a>

## AHV number (AHVN13)

`ch.ahv` · `Stdnum\CH\Ahv`

Use the modern thirteen-digit number for an AHVN13 field. The parser removes dots and whitespace and retains the fixed `756` prefix, nine random-field digits and check digit as a string. `AhvFormat::Raw` is the default. Use `Separated` for standard dotted presentation or `Masked` for display.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\CH\Ahv;
use Stdnum\CH\AhvFormat;
use Stdnum\GenericInvalidReason;

// BSV's worked check-digit illustration (Annex 7, cited below).
$ahv = Ahv::parse('756.1234.5678.97');
var_dump($ahv->compact() === '7561234567897'); // bool(true)
var_dump($ahv->format(AhvFormat::Separated) === '756.1234.5678.97'); // bool(true)
var_dump(Ahv::check('756.1234.5678.98') === GenericInvalidReason::InvalidChecksum); // bool(true)
```

`parse()` throws `Stdnum\CH\InvalidAhvException`. The [shared validation methods](api.md#validation) also support nullable parsing and a boolean check. The number encodes no birth date or sex. This type has no `fake()` method.

**Validation only.** BSV WL VA/IK Rz1203 administrative own-formation guidance and approved test catalogue/purely-local generation scope remain unqualified. ZAS assignment,24 original-format test numbers and separate 900..999 reserved test identifiers do not authorize arbitrary 756 construction.

| Rule | Grade | Source |
| --- | --- | --- |
| Thirteen decimal digits with fixed prefix 756 | SOURCED | ZAS 2026-03-05, composition; BSV Rz1201 |
| All nine random-field digits may vary, including all-zero/all-nine fields | SOURCED | ZAS specifies the complete 0–999999999 random-field range |
| Alternating left-to-right1/3 body weights and decimal complement, zero→zero | SOURCED | BSV Rz1202 and Annex 7, printed 94 |
| No demographic inference or allocation/status rejection | SOURCED | ZAS, composition and status sections; structure does not determine registration status |
| Dot/whitespace normalization, canonical scalar, native Masked and Separated | Library decision | Published BSV grouping; the compact/format contract and Privacy and disclosure govern tolerance/masking |
| Input bound, reason order and marked safe exception paths | Library decision | Validation and typed failures / Privacy and disclosure |
| No native generator until issuer test-generation guidance qualifies it | Library decision | BSV Rz1203 and the unresolved acquisition described above |

**Facets.** `Person` is SOURCED by the ZAS identity quotation above. AHV is an
administrative/social-insurance identifier; its possible use in tax administration
does not make it a separately evidenced tax-number type. No `Tax`, `Company` or
`Vat` facet is declared. The class exposes no date/sex getter.

**Neighbours.** The historical eleven-digit AHV number is a distinct coverage gap;
this class neither pads it nor invents a conversion. Swiss enterprise UID,
UID-based VAT/MWST/TVA/IVA, earlier VAT forms and ADM/BUR/CH-ID are separate
identities outside the modern personal number. They are inventory/coverage gaps,
not additional AHV forms. Deactivated and annulled AHV13 values retain their
formation and are accepted structurally; official status requires the issuer.

**Missing issued examples.** No public personal-existence oracle is available.
The issuer's specimens and exact formation are the evidence for rejection rules,
with the untested issued population recorded as an open risk. No claim of zero
false negatives, actual assignment, identity or current status is made. The
validator may accept a never-assigned random-field combination. No personal
issued corpus or hidden network check is part of this implementation.

**Reuse.** Only attributed formation facts and short source quotations are used.
No ZAS personal dataset, inactive-number list or proprietary test catalogue is
redistributed. The checksum helper is independently written over the existing
generic positional-sum mechanism.

The [Zentrale Ausgleichsstelle AHV number publication](https://www.zas.admin.ch/de/ahv-nummer-identifikator),
published 2026-03-05 and retrieved 2026-11-07, identifies its subject precisely:
“Die AHV-Nummer ist ein administrativer Identifikator für natürliche Personen.”
It specifies immutable country prefix `756`, a nine-digit random field spanning
zero through 999999999, and a final EAN-13 control digit. The number itself is
information-free; linked register demographics are not encoded fields.

The checksum citation of record is BSV's [WL VA/IK 318.106.02d](https://sozialversicherungen.admin.ch/de/d/6938/download),
effective 2024-01-01, status 2025-10-01, current version retrieved 2026-11-07.
Rz1201 names the formation: “Die AHV-Nummer setzt sich zusammen aus”.
Rz1201–1202 attach the prefix/random/control fields to Annex 7. Printed page 94
of the 104-page PDF was extracted with layout preserved and visually read.
Its explicit table multiplies the twelve body digits by alternating `1,3`
from the left. The decimal control complements the sum to a multiple of ten,
with an already divisible sum producing zero. Its worked illustration is
`7561234567897`; its display illustration is `756.3047.5009.62`.

BSV Rz1203 states: “Die Bildung von eigenen (andere als durch die ZAS vergebene)
AHV-Nummern ist nicht möglich und untersagt.” Its administrative context and
applicability to public structural test generation require careful distinction.
this reference does not extrapolate it into a legal conclusion about all local
software. It records why the project has not qualified a public AHV generator.

For the first stable release, keep `ch.ahv` validator-only. The Federal Office of Justice’s Infostar interface description v1.2 (20 February 2025), §6, identifies ten test-environment records and labels the identifier column AHVN13. All ten distinct values passed the BSV control independently and the actual validator on PHP 8.3, 8.4 and 8.5. Cases 8 and 10 exercise negative service responses despite their well-formed identifiers. The document SHA-256 is `2cc2704fa11436588493de61c673fc9222ae03be9a18b07c4538f46ae4542776`. The federal copyright notice requires prior written consent for reproduction. Reopen on a rights-holder grant permitting distribution of these bare fixture values with the package, or an expressly redistributable equivalent pool. [Infostar v1.2, §6](https://www.bj.admin.ch/dam/de/sd-web/Z6nNtobyJyGp/abrufverfahren-infostar.pdf) · [Federal copyright notice](https://www.admin.ch/en/terms-and-conditions)

The 24 previously identified UPI original-format tests also lack a verified reuse grant. The separate 900–999 test namespace is outside this validator’s 756 prefix. [ZAS UPI handbook](https://www.zas.admin.ch/dam/de/sd-web/Ivf0gI31cqvU/upi%20-%20handbook%20v3.2de.pdf) · [Federal Chancellery’s March 2024 test-data discussion](https://www.bk.admin.ch/dam/bk/de/dokumente/dti/themen/architektur/Stammdatenverwaltung/20240322%20Sounding%20Board%20Prototyp%20Linked%20Data.pdf.download.pdf/20240322%20Sounding%20Board%20Prototyp%20Linked%20Data.pdf)

<a id="ch-uid-provenance"></a>

## Swiss enterprise UID structural validation and generation

`ch.uid` · `Stdnum\CH\Uid`

| Rule / fact | Grade | Source and bounded scope |
| --- | --- | --- |
| Exact enterprise UID identity, CHE and nine numeric digits | SOURCED | BFS UID publication and UIDV article 5, named above |
| Eight random numeric positions plus a control; BFS assignment | SOURCED | UIDV articles 5–6, consolidated 15 July 2026 |
| Final modulo-11 control; current nonzero-leading exchange shape | SOURCED | eCH-0108 6.0.0 §3.1.1 and attached 7.0 schema, stated exchange domain |
| Full eight-weight equation and both exceptional cases in the historical edition | SOURCED | eCH-0097 5.2.0 §2.4.2, approved 2021, withdrawn 2024 |
| Complete equation's universal current/historical applicability | CORROBORATED | Historical formation, contemporary Swissdec full equation, HL7 warning and bounded BFS observations; no express universal BFS certification retrieved |
| Acceptance of checksum-valid leading/all-zero bodies beyond current exchange | UNSOURCED | Conservative library policy; universal historical leading-zero allocation boundary remains unresolved |
| Three observed legal-entity assignments, forms and observation times | SOURCED | Actual fixed BFS public records and minimal acquisition capture |

**Library policies.** CHE-preserving canonical spelling, strict two-form grammar,
ASCII case/outer whitespace tolerance, reasons/precedence, masking, bounded safe
exceptions, checksum-only corroboration and finite structural generation are
explicit API policies. They do not claim that transport, arithmetic, assignment
and register status are equivalent predicates.

**Facet.** Company only, on BFS's enterprise-identification purpose. Holders are
not inferred juridical persons; no Vat, Person, Tax, semantic extraction, status
getter, ExistenceVerifiable or network lookup is added. Switzerland is not an EU
VIES delegate and no EU/VIES behavior changes.

**Neighbours.** Modern AHV13 is separately supported by `ch.ahv`, with generation
still source-gated. The UID parser accepts no VAT suffix.
Use `ch.vat` for a UID with MWST, TVA or IVA. Calling `toVat()` on a UID
adds the canonical MWST label without checking VAT registration. ADM references,
BUR establishment/register numbers, historical CH-ID and former VAT identifiers
remain declared gaps in the unsupported registry. Shared numeric parts, FHIR OID
namespaces and administrative conversion do not establish identifier identity or
justify silently relabelling another prefix.

**Open limits.** Exact issuer adoption of the complete equation for every retained
historical/current UID, a universal historical leading-zero boundary, allocation
exceptions, reserved/test ranges and guaranteed unissued generation remain
unresolved. Acceptance may include unallocated, inactive and conservative
zero-leading strings. The creation placeholder `CHE-000.000.001` fails this
checksum and establishes no reserved Faker domain. Structural rejection is not an
assignment/existence verdict; a complete history or population-wide guarantee is
not claimed.

The competent issuer is the Swiss Federal Statistical Office (BFS), operating the
UID register. Its [UID publication](https://www.bfs.admin.ch/de/unternehmensidentifikation-uid)
(reread 2026-11-08) identifies the subject: “Die Unternehmens-Identifikationsnummer
(UID) kennzeichnet jedes in der Schweiz tätige Unternehmen.” Enterprises include
associations, foundations, public-law units and some natural persons carrying on
business. **Company** denotes that identification purpose, not incorporation or
the holder's legal form. Digits disclose no enterprise semantics.

[UIDV article 5](https://www.fedlex.admin.ch/filestore/fedlex.data.admin.ch/eli/cc/2011/81/20260715/de/pdf-a/fedlex-data-admin-ch-eli-cc-2011-81-20260715-de-pdf-a.pdf),
consolidated **15 July 2026**, names the composition: “Die UID besteht aus”. It
enumerates CHE, eight randomly assigned numeric positions and a control digit;
article 6 makes BFS the assigning authority. The original 2011 instrument gives
the same legal composition. Neither text supplies the eight weights. Random
assignment is not a guarantee that all mathematically usable values are assigned.

The historical, BFS-authored **eCH-0097 5.2.0**, approved and published **2 July
2021**, identifies the exact numeric subject: “Der numerische Teil der UID umfasst
insgesamt neun Stellen/Ziffern.” Sections 2.4–2.4.2 distinguish CHE and ADM, then
printed page 8 gives all eight weights and both exceptional cases. Its worked
illustration is `CHE109322551`. The [catalogue](https://www.ech.ch/de/ech/ech-0097/5.2.0)
and [withdrawal-marked document](https://www.ech.ch/sites/default/files/imce/eCH-Dossier/eCH-Dossier_PDF_Publikationen/Hauptdokument/STAN_d_NUL_2021-07-02_eCH-0097_V5.2.0_Datenstandard%20Unternehmensidentifikation.pdf)
record withdrawal on **20 March 2024**. This is **SOURCED historical formation**
for the edition's documented domain; withdrawal does not invalidate numbers formed
under it. This edition alone does not establish every earlier or later period.

The current approved **eCH-0108 6.0.0**, document date **21 December 2023**,
approved **20 March 2024**, published **4 April 2024**, identifies the field as
“UID der rechtlichen Einheit”. Section 3.1.1, printed page 15, states nine numeric
digits, a final modulo-11 control and exchange pattern `CHE[1-9][0-9]{8}`.
The [document](https://www.ech.ch/sites/default/files/imce/eCH-Dossier/eCH-Dossier_PDF_Publikationen/Hauptdokument/STAN_d_DEF_2023-12-21_eCH-0108_V6.0.0_Unternehmensstammdaten%20Unternehmensregister.pdf)
and its [attached XSD](https://www.ech.ch/sites/default/files/imce/eCH-Dossier/0091-0120/eCH-0108/6.0.0/Beilagen/eCH-0108-7-0.xsd)
(version/namespace 7.0, despite the document's 6.0.0 version) do **not** supply the
eight weights or exceptional residues. The [11 April 2024 addendum](https://www.ech.ch/sites/default/files/imce/eCH-Dossier/eCH-Dossier_PDF_Publikationen/Beilagen/Addendum_d_DEF_2024-04-11_eCH-0108_V6.0.0_Unternehmensstammdaten%20Unternehmensregister.pdf)
changes schema anchors, not checksum arithmetic. This is **SOURCED current identity,
exchange shape and modulo-11**, within the stated exchange domain.

**Swissdec KLE 2.0**, issued **6 March 2026**, repeats the complete equation in
[Figure 5.3](https://swissdec.ch/document/share/503/1e663857-6454-4bc0-b140-617bd088adde),
printed page 29, physical page 40. Its exact subject is: “Die UID-BFS-Nummer ist
9stellig, die 9. Ziffer ist die Prüfziffer”. The original raster figure was visually
checked because text extraction omits its arithmetic. It illustrates `CHE-999.999.996`.
BFS is among document-wide collaborators; that is not an express BFS adoption of
every figure. Swissdec is a contemporary complete-algorithm witness, primary for
its own integration specification, not universal issuer certification. Its preface
also gives official published schemas precedence over schematic illustrations.

[HL7 Switzerland CH Core 6.0.0](https://fhir.ch/ig/ch-core/6.0.0/StructureDefinition-ch-core-uidb-identifier.html),
active trial-use dated **16 December 2025**, independently publishes UID/IDE/IDI
Organization interchange and the same weight sequence as a warning invariant.
The displayed expression omits an explicit zero-result substitution. Its upstream
algorithm ancestry is unqualified; it is corroboration, not a second issuer
statement or an executed FHIR oracle. Python and JavaScript validators likewise
corroborate the familiar equation; their common-source ancestry is not qualified
as independent. No third-party implementation supplied this code, and no LGPL
code was copied, linked or vendored.

Public enterprise identifiers are subject to the statutory identification purpose of the register. [UIDG article 13](https://www.fedlex.admin.ch/eli/cc/2010/705/de) and [UIDV article 21](https://www.fedlex.admin.ch/eli/cc/2011/81/de).

<a id="ch-passport-provenance"></a>

## Swiss passport numbers: eight-character envelope

`ch.passport` · `Stdnum\CH\Passport`

Coverage is **PARTIAL**, FORMAT_ONLY eight-character ASCII
alphanumeric envelope excluding I and O: `[0-9A-HJ-NP-Z]{8}`. The official
eight-character width and I/O exclusions are SOURCED; the exact uppercase ASCII
representation is a CORROBORATED lexical envelope
(`ch-passport-lexical-envelope`), deliberately not claimed as a complete
issuing scheme. `Stdnum\CH\Passport` preserves significant zeros and requires exact uppercase
ASCII text, with no implicit whitespace, case or Unicode normalization.
There is no universal historical X-prefix, leading-letter or checksum rule.

The independently qualified LEXICAL_ONLY Faker deliberately constructs fixed
`X` plus seven decimal draws, a subset of that envelope. This is a construction
choice, not a sourced current/historical series-allocation claim. It guarantees
no assignment/nonassignment, reservation, uniqueness, fictional holder or usable
document.

Public government material was inspected on 13 November 2026. No real-holder
passport dataset, existence submission or status query was used.

1. **Identifier identity and 2022 width — SOURCED, acquisition limit explicit.**
   The Swiss government's *New Swiss Passport* FAQ (31 October 2022,
   p. 2, “Personalisation”)
   asks “Where is the passport number located ?”. Its answer puts that number
   on the personal-data page and in the first eight characters of MRZ line 2;
   it also describes the same number perforated through the book. The following
   question explicitly distinguishes the inside-cover booklet number. The
   document includes standard passports in the new family. This identifies the
   exact passport number, rather than a booklet reference, a Swiss personal
   insurance number, an identity-card number or an MRZ check digit.
   This reading relies on the indexed text titled *Contient les traductions
   finales*. Initial PDF requests returned HTTP 403 or an error-page redirect.
   The former address on the Swiss representation’s South Africa site
   (`https://www.eda.admin.ch/content/dam/countries/countries-content/south-africa/en/2022-rcc/New-Swiss-Passport-FAQ_EN.pdf`)
   returned HTTP 404 on 19 December 2026. The alternate `/dam/` path also
   returned HTTP 404. The original PDF remains unavailable.

2. **Letter exclusions and zero — SOURCED.** The issuing authority fedpol's
   current [passport and identity-card guidance](https://www.fedpol.admin.ch/en/passport-and-identity-card)
   says: “The letters O (Oscar) and I (India) are not used in identity card or
   Swiss passport numbers.” It separately describes a dot inside digit zero
   to distinguish it visually. Zero is permitted, and no rule converts an
   entered O to zero. The specific I/O rejection is for this same identifier;
   identity-card length or allocation rules are not transferred.

3. **Current generation, history and law.**
   [PRADO CHE-AO-04001](https://www.consilium.europa.eu/prado/en/CHE-AO-04001/index.html)
   independently identifies the ordinary Swiss citizen passport first issued
   31 October 2022; it does not publish an exhaustive positional allocation in
   its inspected descriptive text.
   [PRADO CHE-AO-03002](https://www.consilium.europa.eu/prado/en/CHE-AO-03002/index.html)
   separately identifies the ordinary 2010 generation. The current fedpol
   [German 2022 FAQ](https://www.fedpol.admin.ch/dam/de/sd-web/NTd3igePoOCZ/faq-neuer-pass.pdf)
   says earlier issued passports remain valid until their printed expiry;
   it does not supply a universal numbering prefix. Historical X plus seven
   digits is reported by secondary implementations but was not independently
   qualified as an exhaustive historical generation rule in this investigation.
   It is accepted when it fits the envelope, without being required of modern
   numbers. The supplied [official ordinance link](https://www.fedlex.admin.ch/eli/cc/2010/96/en)
   exposed a JavaScript/error shell through the available read path. No unseen
   article or appendix is cited for a positional or checksum rule. Official
   media photographs acquired from fedpol showed cover views, not a qualified
   historical number specimen; they source no allocation claim.

4. **Broad allocation/history envelope — UNSOURCED
   (`ch-passport-allocation-history`).** The implementation makes no claim
   that every position is freely allocated. It declines unsourced restrictions:
   no universal X, no leading-letter requirement, no forced numeric tail,
   no all-zero ban and no national checksum. The receiving envelope has
   1,785,793,904,896 strings. It accepts numeric-leading/all-numeric and mixed
   positions whose issuance is unknown; that is explicit false-positive
   exposure against an unqualified allocation scheme, not a claim of
   exhaustive issuance. Exact uppercase ASCII is the bounded representation;
   this does not certify every historical typographic or document-class family.
   Other Swiss identity/travel-document classes may overlap lexically, so a
   string match does not infer the physical class or holder nationality.

6. **Pinned comparison and privacy.** The inspected stdnum-js 1.16.0
   `src/ch/passport.ts`, SHA-256
   `7f4bd10ff46b0a2ee4eea23aa1f3931fb8c59ccc323a433bd92e5be1821a0157`,
   requires an initial letter and accepts I/O despite its own commentary.
   Its secondary sources do not justify either PHP rule. The identity mapping
   remains PARTIAL due to those syntax differences, Unicode/separator cleanup
   and sensitive-output contracts. String conversion and JSON return canonical text. Select the masked format for display. National passport text and ICAO TD3 remain separate.

7. **Open reality and release risks.** No personal existence oracle or
   issued-population reality test was used; this is an explicit open risk for
   the rejecting rules. No zero-false-negative claim follows from documents
   alone. Original English FAQ-byte acquisition, comprehensive historical and
   current allocation, exceptional classes and  Syntax proves no issuance, authenticity, assignment/nonassignment,
   ownership, uniqueness, status, expiry or travel eligibility.

<a id="ch-qr-reference-provenance"></a>

## Swiss QR Reference

`ch.qr_reference` · `Stdnum\CH\QrReference`

| Rule or facet | Source and scope | Grade |
|---|---|---|
| QR Reference, 26 body digits plus one control | Both editions §2.12.1, §4.2.2 line 29 and Annex B, specifically QRR | SOURCED |
| Recursive MOD10, initial carry zero, left-to-right transition and final complement column | v2.3 Annex B Figure 21 p61; v2.4 Annex B Figure 21 p60; all 100 cells visually compared | SOURCED |
| All-zero reference prohibited | Both editions §2.12.1, expressly about QR Reference | SOURCED |
| Printed first group of two, then five groups of five; leading zeros retained | Both editions §3.5.4 and §3.6.2; Annex A example 1 and Annex B worked reference | SOURCED |
| Bank purpose and checksum corroboration only | Payment-reference field and Annex B; no account or invoice attribution | SOURCED |
| Synthetic 26-digit decimal body and calculated control | Same numeric domain and Annex B; sampling and zero fallback are library policy | SOURCED |

Canonical input is exactly 27 ASCII digits or the source-qualified grouping with
single ASCII spaces. Six outer ASCII whitespace characters are trimmed as library
policy; arbitrary internal separators and Unicode numeric substitutes are refused.
The 128-byte bound, safe errors, masking and textual component getters follow
the existing library contract. Leading zeros remain significant stored text.

The Faker draws 26 digits in 0..9 with the existing mulberry32 stream. An all-zero
body maps its last digit to 1 without another draw. This preserves width and
leading-zero possibilities; the fallback adds a tiny bias and is library sampling
policy. Explicit seeds preserve global MT; null draws one global seed. `now` is
ignored without inspection. No issued, unique, reserved or unassigned guarantee
is made, and a synthetic reference may coincide with a real one.

[Python stdnum 2.2 `ch.esr`](https://arthurdejong.org/python-stdnum/doc/2.2/stdnum.ch.esr.html)
maps to this identity for standard full-width QR References only. Its documentation
also accepts shortened historical ESR/ISR forms (for example `18 78583`) and
describes omission of leading zeros. Those forms are outside this qualified
standard QR Reference scope: no historical shortened-form rule was established
from these SIX QR-bill editions. They are rejected, not silently padded or aliased.
This is an explicit mapping, not complete historical behavioral parity. The
separate RF/SCOR reference uses ISO 11649 MOD97-10 and must not be accepted here.

issued-example uses SIX's published-specimen route. No reference-allocation or
invoice/payment-existence oracle was used; issued-population coverage remains an
**open risk**. Valid syntax/control proves no account, creditor, allocation,
invoice existence, CHF applicability, payment status or QR-IBAN association.
Full SIX publications retain their own copyright and are excluded from the package.

Consulted on 2026-11-12: SIX's [QR-bill standards page](https://www.six-group.com/en/products-services/banking-services/payment-standardization/standards/qr-bill.html),
[Implementation Guidelines v2.3](https://www.six-group.com/dam/download/banking-services/standardization/qr-bill/ig-qr-bill-v2.3-en.pdf)
and [v2.4](https://www.six-group.com/dam/download/banking-services/standardization/qr-bill/ig-qr-bill-v2.4-en.pdf).
SIX Interbank Clearing issues both exact editions. Their subject is the QR-bill's
QR Reference: v2.4 Annex B states, “The QR reference consists of 27 positions and
is numerical.” Section 4.2.2 identifies QRCH/RmtInf/Ref, line 29, reference type QRR.
